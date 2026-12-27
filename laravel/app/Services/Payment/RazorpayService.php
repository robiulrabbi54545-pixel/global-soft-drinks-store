<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class RazorpayService
{
    public function isConfigured(): bool
    {
        $keyId = trim((string) config('services.razorpay.key_id', ''));
        $keySecret = trim((string) config('services.razorpay.key_secret', ''));

        return $keyId !== '' && $keySecret !== '';
    }

    public function keyId(): string
    {
        return (string) config('services.razorpay.key_id', '');
    }

    public function currency(): string
    {
        return strtoupper((string) config('services.razorpay.currency', 'INR'));
    }

    /**
     * Create a real Razorpay order server-side via REST API.
     * Amount is converted to paise (smallest currency unit) from the authoritative order total.
     */
    public function createOrder(Order $order): Payment
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Online payment via Razorpay is not configured on this server.');
        }

        $keyId = $this->keyId();
        $keySecret = (string) config('services.razorpay.key_secret');
        $baseUrl = rtrim((string) config('services.razorpay.base_url', 'https://api.razorpay.com/v1'), '/');
        $amountPaise = (int) round(((float) $order->total) * 100);

        $response = Http::withBasicAuth($keyId, $keySecret)
            ->timeout(15)
            ->acceptJson()
            ->post("{$baseUrl}/orders", [
                'amount' => $amountPaise,
                'currency' => $this->currency(),
                'receipt' => $order->order_number,
                'notes' => [
                    'order_number' => $order->order_number,
                    'customer_email' => $order->customer_email,
                ],
            ]);

        if (! $response->successful()) {
            Log::error('Razorpay order creation failed', [
                'order_number' => $order->order_number,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException('Could not initialize online payment with Razorpay. Please try again or choose Cash on Delivery.');
        }

        $data = $response->json();
        $providerOrderId = (string) ($data['id'] ?? '');
        if ($providerOrderId === '') {
            throw new RuntimeException('Invalid response received from Razorpay.');
        }

        return Payment::create([
            'order_id' => $order->id,
            'provider' => Order::PAYMENT_METHOD_RAZORPAY,
            'provider_order_id' => $providerOrderId,
            'amount' => $order->total,
            'currency' => $this->currency(),
            'status' => Payment::STATUS_PENDING,
            'payload' => $data,
        ]);
    }

    /**
     * Verify Checkout HMAC SHA-256 signature using constant-time hash_equals.
     */
    public function verifyCheckoutSignature(string $razorpayOrderId, string $razorpayPaymentId, string $signature): bool
    {
        $secret = (string) config('services.razorpay.key_secret', '');
        if ($secret === '' || $razorpayOrderId === '' || $razorpayPaymentId === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', "{$razorpayOrderId}|{$razorpayPaymentId}", $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Verify Webhook X-Razorpay-Signature against raw HTTP body.
     */
    public function verifyWebhookSignature(string $rawPayload, string $signature): bool
    {
        $webhookSecret = (string) config('services.razorpay.webhook_secret', '');
        if ($webhookSecret === '' || $rawPayload === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $webhookSecret);

        return hash_equals($expected, $signature);
    }

    /**
     * Confirm payment status server-side by querying Razorpay API and mark order paid idempotently.
     */
    public function verifyAndCapture(Order $order, string $razorpayOrderId, string $razorpayPaymentId, string $signature): array
    {
        if (! $this->verifyCheckoutSignature($razorpayOrderId, $razorpayPaymentId, $signature)) {
            Log::warning('Razorpay signature mismatch', ['order_number' => $order->order_number]);

            return ['ok' => false, 'message' => 'Payment signature verification failed.'];
        }

        // Fetch authoritative payment state directly from Razorpay API
        $baseUrl = rtrim((string) config('services.razorpay.base_url', 'https://api.razorpay.com/v1'), '/');
        $response = Http::withBasicAuth($this->keyId(), (string) config('services.razorpay.key_secret'))
            ->timeout(15)
            ->acceptJson()
            ->get("{$baseUrl}/payments/{$razorpayPaymentId}");

        if (! $response->successful()) {
            Log::error('Razorpay payment lookup failed', [
                'order_number' => $order->order_number,
                'payment_id' => $razorpayPaymentId,
                'status' => $response->status(),
            ]);

            return ['ok' => false, 'message' => 'Unable to confirm payment status with Razorpay.'];
        }

        $remote = $response->json();
        $expectedPaise = (int) round(((float) $order->total) * 100);
        $remoteAmount = (int) ($remote['amount'] ?? 0);
        $remoteOrderId = (string) ($remote['order_id'] ?? '');
        $remoteStatus = (string) ($remote['status'] ?? '');

        if ($remoteOrderId !== $razorpayOrderId || $remoteAmount !== $expectedPaise) {
            Log::warning('Razorpay order/amount mismatch', [
                'order_number' => $order->order_number,
                'expected_amount' => $expectedPaise,
                'remote_amount' => $remoteAmount,
            ]);

            return ['ok' => false, 'message' => 'Payment details do not match this order.'];
        }

        if (! in_array($remoteStatus, ['captured', 'authorized'], true)) {
            return ['ok' => false, 'message' => "Payment status is '{$remoteStatus}'. Order remains unpaid."];
        }

        return DB::transaction(function () use ($order, $razorpayOrderId, $razorpayPaymentId, $signature, $remote, $remoteStatus): array {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            // Prevent duplicate payment processing
            $existingByPid = Payment::where('provider_payment_id', $razorpayPaymentId)->first();
            if ($existingByPid && $existingByPid->status === Payment::STATUS_PAID) {
                return ['ok' => true, 'duplicate' => true, 'message' => 'Payment already verified.'];
            }

            $payment = Payment::where('order_id', $lockedOrder->id)
                ->where('provider_order_id', $razorpayOrderId)
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                return ['ok' => false, 'message' => 'Matching payment record not found.'];
            }

            $isCaptured = $remoteStatus === 'captured';
            $payment->update([
                'provider_payment_id' => $razorpayPaymentId,
                'provider_signature' => $signature,
                'status' => $isCaptured ? Payment::STATUS_PAID : Payment::STATUS_AUTHORIZED,
                'payload' => $remote,
                'paid_at' => $isCaptured ? now() : null,
            ]);

            if ($isCaptured && $lockedOrder->payment_status !== Order::PAYMENT_PAID) {
                $lockedOrder->update([
                    'payment_status' => Order::PAYMENT_PAID,
                    'status' => $lockedOrder->status === Order::STATUS_PENDING
                        ? Order::STATUS_CONFIRMED
                        : $lockedOrder->status,
                ]);
            }

            return [
                'ok' => true,
                'duplicate' => false,
                'captured' => $isCaptured,
                'message' => $isCaptured
                    ? 'Payment verified and order confirmed.'
                    : 'Payment authorized. Final confirmation pending capture.',
            ];
        });
    }
}
