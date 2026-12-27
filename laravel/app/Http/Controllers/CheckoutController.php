<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Services\CartService;
use App\Services\InventoryService;
use App\Services\MailNotificationService;
use App\Services\Payment\CashOnDeliveryGateway;
use App\Services\Payment\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private InventoryService $inventory,
        private CashOnDeliveryGateway $codGateway,
        private RazorpayService $razorpay,
        private MailNotificationService $mailer
    ) {}

    public function index(): View|RedirectResponse
    {
        $summary = $this->cart->summary();

        if ($summary['item_count'] === 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Your bag is empty. Add a drink before checking out.');
        }

        $idempotencyKey = (string) Str::uuid();
        $addresses = Auth::check() ? Auth::user()->addresses()->orderByDesc('is_default')->get() : collect();
        $razorpayEnabled = $this->razorpay->isConfigured();

        return view('checkout.index', compact('summary', 'idempotencyKey', 'addresses', 'razorpayEnabled'));
    }

    public function store(Request $request): RedirectResponse
    {
        $summary = $this->cart->summary();
        if ($summary['item_count'] === 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Your bag is empty.');
        }

        $allowedMethods = $this->razorpay->isConfigured()
            ? [Order::PAYMENT_METHOD_COD, Order::PAYMENT_METHOD_RAZORPAY]
            : [Order::PAYMENT_METHOD_COD];

        $validated = $request->validate([
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_email' => ['required', 'email', 'max:180'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:600'],
            'payment_method' => ['required', 'string', 'in:' . implode(',', $allowedMethods)],
        ]);

        // Prevent duplicate order creation on double-submit
        $idempotencyKey = $validated['idempotency_key'] ?? null;
        if ($idempotencyKey) {
            $existing = Order::where('idempotency_key', $idempotencyKey)->first();
            if ($existing) {
                return redirect()->route('checkout.confirmation', $existing->order_number);
            }
        }

        try {
            $order = DB::transaction(function () use ($validated, $summary, $idempotencyKey): Order {
                $subtotal = 0.00;
                $linePayloads = [];

                // Lock every product row and recalculate authoritative prices from DB
                foreach ($summary['items'] as $entry) {
                    /** @var Product $product */
                    $product = Product::where('id', $entry['product']->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $qty = (int) $entry['quantity'];
                    if (! $product->is_active || $product->stock_quantity < $qty) {
                        throw new RuntimeException(
                            "Sorry, {$product->name} only has {$product->stock_quantity} left in stock."
                        );
                    }

                    $unitPrice = round((float) $product->effective_price, 2);
                    $lineTotal = round($unitPrice * $qty, 2);
                    $subtotal += $lineTotal;

                    $linePayloads[] = [
                        'product' => $product,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                        'line_total' => $lineTotal,
                    ];
                }

                $subtotal = round($subtotal, 2);
                $discountAmount = 0.00;
                $appliedCoupon = null;

                if (! empty($summary['coupon_code'])) {
                    $appliedCoupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($summary['coupon_code'])])
                        ->lockForUpdate()
                        ->first();
                    if ($appliedCoupon) {
                        $check = $appliedCoupon->isValidFor($subtotal, Auth::id(), $validated['customer_email']);
                        if ($check['ok']) {
                            $discountAmount = $appliedCoupon->calculateDiscount($subtotal);
                        } else {
                            $appliedCoupon = null;
                        }
                    }
                }

                $afterDiscount = max(0.00, round($subtotal - $discountAmount, 2));
                $threshold = (float) config('store.shipping.free_delivery_threshold', 999.00);
                $baseFee = (float) config('store.shipping.delivery_fee', 49.00);
                $deliveryFee = $afterDiscount >= $threshold ? 0.00 : round($baseFee, 2);

                $taxRate = max(0.0, min(100.0, (float) config('store.tax.rate', 0.0)));
                $taxAmount = round($afterDiscount * ($taxRate / 100), 2);
                $total = round($afterDiscount + $deliveryFee + $taxAmount, 2);

                $paymentMethod = $validated['payment_method'];

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'idempotency_key' => $idempotencyKey ?: (string) Str::uuid(),
                    'user_id' => Auth::id(),
                    'customer_name' => trim($validated['customer_name']),
                    'customer_email' => strtolower(trim($validated['customer_email'])),
                    'customer_phone' => trim($validated['customer_phone']),
                    'shipping_address' => trim($validated['shipping_address']),
                    'city' => trim($validated['city']),
                    'state' => isset($validated['state']) ? trim((string) $validated['state']) : null,
                    'postal_code' => trim($validated['postal_code']),
                    'country' => trim($validated['country']),
                    'payment_method' => $paymentMethod,
                    'payment_status' => $paymentMethod === Order::PAYMENT_METHOD_RAZORPAY
                        ? Order::PAYMENT_PENDING
                        : Order::PAYMENT_UNPAID,
                    'status' => Order::STATUS_PENDING,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'delivery_fee' => $deliveryFee,
                    'tax_amount' => $taxAmount,
                    'coupon_code' => $appliedCoupon?->code,
                    'total' => $total,
                    'currency_code' => (string) config('store.currency.code', 'INR'),
                    'stock_deducted' => true,
                    'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
                ]);

                foreach ($linePayloads as $line) {
                    /** @var Product $product */
                    $product = $line['product'];
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_slug' => $product->slug,
                        'product_sku' => $product->sku,
                        'unit_price' => $line['unit_price'],
                        'quantity' => $line['quantity'],
                        'line_total' => $line['line_total'],
                    ]);

                    $this->inventory->adjust(
                        $product,
                        -$line['quantity'],
                        InventoryMovement::REASON_ORDER_DEDUCTION,
                        Auth::id(),
                        $order,
                        "Order {$order->order_number}"
                    );

                    $product->increment('sales_count', $line['quantity']);
                }

                if ($appliedCoupon && $discountAmount > 0) {
                    $appliedCoupon->increment('used_count');
                    CouponUsage::create([
                        'coupon_id' => $appliedCoupon->id,
                        'user_id' => Auth::id(),
                        'order_id' => $order->id,
                        'customer_email' => strtolower(trim($validated['customer_email'])),
                        'discount_amount' => $discountAmount,
                    ]);
                }

                if ($paymentMethod === Order::PAYMENT_METHOD_COD) {
                    $this->codGateway->process($order);
                    Payment::create([
                        'order_id' => $order->id,
                        'provider' => Order::PAYMENT_METHOD_COD,
                        'amount' => $order->total,
                        'currency' => $order->currency_code,
                        'status' => Payment::STATUS_PENDING,
                    ]);
                }

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('checkout.index')->withInput()->with('error', $e->getMessage());
        }

        // Clear cart only after order transaction commits safely
        $this->cart->clear();

        if ($order->payment_method === Order::PAYMENT_METHOD_RAZORPAY) {
            try {
                $this->razorpay->createOrder($order);
            } catch (RuntimeException $e) {
                Log::error('Razorpay initialization failed after order creation', [
                    'order_number' => $order->order_number,
                    'error' => $e->getMessage(),
                ]);

                return redirect()->route('checkout.razorpay', $order->order_number)
                    ->with('error', $e->getMessage());
            }

            session(['last_order_number' => $order->order_number]);

            return redirect()->route('checkout.razorpay', $order->order_number);
        }

        session(['last_order_number' => $order->order_number]);
        $mailSent = $this->mailer->sendOrderConfirmed($order);

        return redirect()->route('checkout.confirmation', $order->order_number)
            ->with('success', $mailSent
                ? 'Your order has been placed and a confirmation email was sent.'
                : 'Your order has been placed! (Email notification could not be sent — SMTP is not configured.)');
    }

    public function razorpayPay(string $orderNumber): View|RedirectResponse
    {
        $order = Order::with(['items', 'latestPayment'])->where('order_number', $orderNumber)->firstOrFail();

        if (! $this->canAccessOrder($order)) {
            abort(403);
        }

        if ($order->payment_status === Order::PAYMENT_PAID) {
            return redirect()->route('checkout.confirmation', $order->order_number);
        }

        if (! $this->razorpay->isConfigured()) {
            return redirect()->route('checkout.confirmation', $order->order_number)
                ->with('error', 'Online payment is currently unavailable. Please contact support to complete payment.');
        }

        $payment = $order->latestPayment;
        if (! $payment || ! $payment->provider_order_id) {
            try {
                $payment = $this->razorpay->createOrder($order);
            } catch (RuntimeException $e) {
                return redirect()->route('checkout.confirmation', $order->order_number)
                    ->with('error', $e->getMessage());
            }
        }

        return view('checkout.razorpay', [
            'order' => $order,
            'payment' => $payment,
            'razorpayKeyId' => $this->razorpay->keyId(),
            'razorpayCurrency' => $this->razorpay->currency(),
        ]);
    }

    public function razorpayVerify(Request $request, string $orderNumber): JsonResponse|RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if (! $this->canAccessOrder($order)) {
            abort(403);
        }

        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string', 'max:120'],
            'razorpay_payment_id' => ['required', 'string', 'max:120'],
            'razorpay_signature' => ['required', 'string', 'max:255'],
        ]);

        $result = $this->razorpay->verifyAndCapture(
            $order,
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature']
        );

        if ($result['ok'] && empty($result['duplicate'])) {
            $this->mailer->sendOrderConfirmed($order->fresh('items'));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $result['ok'],
                'message' => $result['message'],
                'redirect' => route('checkout.confirmation', $order->order_number),
            ], $result['ok'] ? 200 : 422);
        }

        return redirect()->route('checkout.confirmation', $order->order_number)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function confirmation(string $orderNumber): View
    {
        $order = Order::with(['items.product', 'latestPayment'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if (! $this->canAccessOrder($order)) {
            abort(403, 'You do not have permission to view this order.');
        }

        return view('checkout.confirmation', compact('order'));
    }

    private function canAccessOrder(Order $order): bool
    {
        if (Auth::check() && (Auth::user()->isAdmin() || (int) $order->user_id === (int) Auth::id())) {
            return true;
        }

        return session('last_order_number') === $order->order_number;
    }
}
