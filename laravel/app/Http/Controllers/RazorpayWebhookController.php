<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\MailNotificationService;
use App\Services\Payment\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RazorpayWebhookController extends Controller
{
    public function __construct(
        private RazorpayService $razorpay,
        private MailNotificationService $mailer
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $rawBody = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');

        if (! $this->razorpay->verifyWebhookSignature($rawBody, $signature)) {
            Log::warning('Rejected Razorpay webhook with invalid signature');

            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $payload = json_decode($rawBody, true);
        if (! is_array($payload)) {
            return response()->json(['error' => 'Malformed JSON payload'], 400);
        }

        $event = (string) ($payload['event'] ?? '');
        $entity = $payload['payload']['payment']['entity'] ?? [];
        $providerOrderId = (string) ($entity['order_id'] ?? '');
        $providerPaymentId = (string) ($entity['id'] ?? '');
        $amountPaise = (int) ($entity['amount'] ?? 0);

        if ($providerOrderId === '' || $providerPaymentId === '') {
            return response()->json(['status' => 'ignored'], 200);
        }

        DB::transaction(function () use ($event, $entity, $providerOrderId, $providerPaymentId, $amountPaise): void {
            /** @var Payment|null $payment */
            $payment = Payment::where('provider_order_id', $providerOrderId)
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                return;
            }

            /** @var Order $order */
            $order = Order::where('id', $payment->order_id)->lockForUpdate()->firstOrFail();

            if ($event === 'payment.captured') {
                // Prevent duplicate processing & validate amount matches authoritative order total
                $expectedPaise = (int) round(((float) $order->total) * 100);
                if ($amountPaise !== $expectedPaise) {
                    Log::warning('Razorpay webhook amount mismatch', [
                        'order_number' => $order->order_number,
                        'expected' => $expectedPaise,
                        'received' => $amountPaise,
                    ]);
                    return;
                }

                if ($payment->status === Payment::STATUS_PAID && $payment->provider_payment_id === $providerPaymentId) {
                    return;
                }

                $payment->update([
                    'provider_payment_id' => $providerPaymentId,
                    'status' => Payment::STATUS_PAID,
                    'payload' => $entity,
                    'paid_at' => now(),
                ]);

                if ($order->payment_status !== Order::PAYMENT_PAID) {
                    $order->update([
                        'payment_status' => Order::PAYMENT_PAID,
                        'status' => $order->status === Order::STATUS_PENDING
                            ? Order::STATUS_CONFIRMED
                            : $order->status,
                    ]);
                    $this->mailer->sendOrderConfirmed($order->fresh('items'));
                }
            } elseif ($event === 'payment.failed') {
                if ($payment->status !== Payment::STATUS_PAID) {
                    $payment->update([
                        'provider_payment_id' => $providerPaymentId,
                        'status' => Payment::STATUS_FAILED,
                        'payload' => $entity,
                    ]);
                    $order->update(['payment_status' => Order::PAYMENT_FAILED]);
                }
            } elseif ($event === 'refund.processed') {
                $payment->update([
                    'status' => Payment::STATUS_REFUNDED,
                    'payload' => $entity,
                ]);
                $order->update(['payment_status' => Order::PAYMENT_REFUNDED]);
            }
        });

        return response()->json(['status' => 'ok'], 200);
    }
}
