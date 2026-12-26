<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use App\Services\Payment\PaymentGatewayInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly PaymentGatewayInterface $paymentGateway,
    ) {
    }

    public function index(): View|RedirectResponse
    {
        $summary = $this->cart->summary();

        if ($summary['items']->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Add at least one drink to your bag before checking out.');
        }

        return view('checkout.index', [
            'items' => $summary['items'],
            'itemCount' => $summary['item_count'],
            'subtotal' => $summary['subtotal'],
            'deliveryFee' => $summary['delivery_fee'],
            'freeDeliveryThreshold' => $summary['free_delivery_threshold'],
            'total' => $summary['total'],
            'adjustments' => $summary['adjustments'],
            'user' => auth()->user(),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $rawCart = $this->cart->raw();

        if (empty($rawCart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your bag is empty.');
        }

        $validated = $request->validated();

        try {
            $order = DB::transaction(function () use ($rawCart, $validated) {
                $productIds = array_map('intval', array_keys($rawCart));

                // Lock rows inside transaction to prevent concurrent overselling
                $lockedProducts = Product::whereIn('id', $productIds)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $lineItems = [];
                $subtotal = 0.0;

                foreach ($rawCart as $productId => $entry) {
                    $id = (int) $productId;
                    $quantity = max(1, min(24, (int) ($entry['quantity'] ?? 0)));
                    $product = $lockedProducts->get($id);

                    if (! $product) {
                        throw new RuntimeException('One of the drinks in your bag is no longer available.');
                    }

                    if ($product->stock_quantity < $quantity) {
                        throw new RuntimeException(
                            "Insufficient stock for {$product->name}. Only {$product->stock_quantity} left."
                        );
                    }

                    $unitPrice = round((float) $product->price, 2);
                    $lineTotal = round($unitPrice * $quantity, 2);
                    $subtotal += $lineTotal;

                    $lineItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'line_total' => $lineTotal,
                    ];
                }

                if (empty($lineItems)) {
                    throw new RuntimeException('Your bag has no available items.');
                }

                $subtotal = round($subtotal, 2);
                $threshold = (float) config('store.shipping.free_delivery_threshold', 40.00);
                $baseFee = (float) config('store.shipping.delivery_fee', 4.99);
                $deliveryFee = $subtotal >= $threshold ? 0.00 : round($baseFee, 2);
                $total = round($subtotal + $deliveryFee, 2);

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => auth()->id(),
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => strtolower($validated['customer_email']),
                    'customer_phone' => $validated['customer_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'city' => $validated['city'],
                    'postal_code' => $validated['postal_code'],
                    'country' => $validated['country'],
                    'payment_method' => $this->paymentGateway->method(),
                    'payment_status' => Order::PAYMENT_UNPAID,
                    'status' => Order::STATUS_PENDING,
                    'subtotal' => $subtotal,
                    'delivery_fee' => $deliveryFee,
                    'total' => $total,
                    'stock_deducted' => true,
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($lineItems as $line) {
                    /** @var Product $product */
                    $product = $line['product'];

                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_slug' => $product->slug,
                        'unit_price' => $line['unit_price'],
                        'quantity' => $line['quantity'],
                        'line_total' => $line['line_total'],
                    ]);

                    $product->decrement('stock_quantity', $line['quantity']);
                }

                $paymentResult = $this->paymentGateway->process($order);
                $order->update(['payment_status' => $paymentResult['payment_status']]);

                return $order->load('items');
            });
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('cart.index')
                ->with('error', $exception->getMessage());
        }

        $this->cart->clear();

        // Authorize confirmation view for this session
        $recentOrders = session('recent_orders', []);
        $recentOrders[] = $order->order_number;
        session(['recent_orders' => array_values(array_unique(array_slice($recentOrders, -10)))]);

        return redirect()
            ->route('checkout.confirmation', $order->order_number)
            ->with('success', "Order {$order->order_number} placed successfully.");
    }

    public function confirmation(string $orderNumber): View
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        $allowedInSession = in_array($order->order_number, session('recent_orders', []), true);
        $user = auth()->user();
        $isOwner = $user && $order->user_id !== null && $order->user_id === $user->id;
        $isAdmin = $user && $user->isAdmin();

        if (! $allowedInSession && ! $isOwner && ! $isAdmin) {
            abort(403, 'Please use Order Tracking with your order number and email to view this order.');
        }

        return view('checkout.confirmation', compact('order'));
    }
}
