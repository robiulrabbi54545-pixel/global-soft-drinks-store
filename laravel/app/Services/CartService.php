<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CartService
{
    private const SESSION_KEY = 'cart';
    private const COUPON_SESSION_KEY = 'cart_coupon';

    public function add(Product $product, int $quantity = 1): array
    {
        if (! $product->is_active || $product->stock_quantity < 1) {
            return [
                'ok' => false,
                'message' => "{$product->name} is currently unavailable.",
            ];
        }

        $quantity = max(1, min(24, $quantity));
        $cart = $this->raw();
        $current = (int) ($cart[$product->id]['quantity'] ?? 0);
        $next = min($product->stock_quantity, min(24, $current + $quantity));

        $cart[$product->id] = [
            'product_id' => $product->id,
            'quantity' => $next,
        ];

        $this->persist($cart);

        return [
            'ok' => true,
            'clamped' => $next < ($current + $quantity),
            'quantity' => $next,
            'message' => $next < ($current + $quantity)
                ? "Added {$product->name} (maximum available stock reached: {$next})."
                : "Added {$product->name} to your bag.",
        ];
    }

    public function update(Product $product, int $quantity): array
    {
        $cart = $this->raw();

        if ($quantity <= 0) {
            unset($cart[$product->id]);
            $this->persist($cart);

            return [
                'ok' => true,
                'message' => "Removed {$product->name} from your bag.",
            ];
        }

        if (! $product->is_active || $product->stock_quantity < 1) {
            unset($cart[$product->id]);
            $this->persist($cart);

            return [
                'ok' => false,
                'message' => "{$product->name} is no longer available and was removed.",
            ];
        }

        $clamped = min($product->stock_quantity, min(24, $quantity));
        $cart[$product->id] = [
            'product_id' => $product->id,
            'quantity' => $clamped,
        ];

        $this->persist($cart);

        return [
            'ok' => true,
            'message' => $clamped < $quantity
                ? "Quantity updated to available stock ({$clamped}) for {$product->name}."
                : "Updated quantity for {$product->name}.",
        ];
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        $this->persist($cart);
    }

    public function clear(): void
    {
        session()->forget([self::SESSION_KEY, self::COUPON_SESSION_KEY]);

        if ($dbCart = $this->userCart()) {
            $dbCart->items()->delete();
            $dbCart->update(['coupon_code' => null]);
        }
    }

    public function applyCoupon(string $code): array
    {
        $normalized = strtoupper(trim($code));
        if ($normalized === '') {
            return ['ok' => false, 'message' => 'Please enter a coupon code.'];
        }

        $coupon = Coupon::whereRaw('UPPER(code) = ?', [$normalized])->first();
        if (! $coupon) {
            return ['ok' => false, 'message' => 'Coupon code not found.'];
        }

        $summary = $this->summaryWithoutCoupon();
        if ($summary['item_count'] === 0) {
            return ['ok' => false, 'message' => 'Add drinks to your bag before applying a coupon.'];
        }

        $check = $coupon->isValidFor($summary['subtotal'], Auth::id(), Auth::user()?->email);
        if (! $check['ok']) {
            return $check;
        }

        session([self::COUPON_SESSION_KEY => $coupon->code]);
        if ($dbCart = $this->userCart()) {
            $dbCart->update(['coupon_code' => $coupon->code]);
        }

        return ['ok' => true, 'message' => "Coupon {$coupon->code} applied."];
    }

    public function removeCoupon(): void
    {
        session()->forget(self::COUPON_SESSION_KEY);
        if ($dbCart = $this->userCart()) {
            $dbCart->update(['coupon_code' => null]);
        }
    }

    public function mergeSessionIntoUserCart(int $userId): void
    {
        try {
            if (! Schema::hasTable('carts') || ! Schema::hasTable('cart_items')) {
                return;
            }

            $sessionItems = session(self::SESSION_KEY, []);
            $cart = Cart::firstOrCreate(['user_id' => $userId]);

            if (is_array($sessionItems)) {
                foreach ($sessionItems as $productId => $entry) {
                    $qty = max(1, min(24, (int) ($entry['quantity'] ?? 1)));
                    $existing = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', (int) $productId)
                        ->first();
                    if ($existing) {
                        $existing->update(['quantity' => min(24, $existing->quantity + $qty)]);
                    } else {
                        CartItem::create([
                            'cart_id' => $cart->id,
                            'product_id' => (int) $productId,
                            'quantity' => $qty,
                        ]);
                    }
                }
            }

            $coupon = session(self::COUPON_SESSION_KEY);
            if ($coupon && ! $cart->coupon_code) {
                $cart->update(['coupon_code' => $coupon]);
            }

            $merged = [];
            foreach ($cart->items()->get() as $item) {
                $merged[$item->product_id] = [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                ];
            }
            session([self::SESSION_KEY => $merged]);
            if ($cart->coupon_code) {
                session([self::COUPON_SESSION_KEY => $cart->coupon_code]);
            }
        } catch (Throwable) {
            // Gracefully stay on session cart if tables not yet migrated
        }
    }

    /**
     * Authoritative server-side summary with coupon, delivery fee, tax, and grand total.
     */
    public function summary(): array
    {
        $base = $this->summaryWithoutCoupon();
        $subtotal = $base['subtotal'];
        $itemCount = $base['item_count'];

        $couponCode = $this->currentCouponCode();
        $coupon = null;
        $discountAmount = 0.00;
        $adjustments = $base['adjustments'];

        if ($couponCode && $itemCount > 0) {
            $candidate = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($couponCode)])->first();
            if ($candidate) {
                $check = $candidate->isValidFor($subtotal, Auth::id(), Auth::user()?->email);
                if ($check['ok']) {
                    $coupon = $candidate;
                    $discountAmount = $candidate->calculateDiscount($subtotal);
                } else {
                    $adjustments[] = "Coupon {$couponCode} removed: {$check['message']}";
                    $this->removeCoupon();
                }
            } else {
                $this->removeCoupon();
            }
        }

        $afterDiscount = max(0.00, round($subtotal - $discountAmount, 2));
        $threshold = (float) config('store.shipping.free_delivery_threshold', 999.00);
        $baseFee = (float) config('store.shipping.delivery_fee', 49.00);
        $deliveryFee = ($itemCount === 0 || $afterDiscount >= $threshold) ? 0.00 : round($baseFee, 2);
        $remaining = max(0.00, round($threshold - $afterDiscount, 2));

        $taxRate = max(0.0, min(100.0, (float) config('store.tax.rate', 0.0)));
        $taxLabel = (string) config('store.tax.label', 'GST');
        $taxAmount = $itemCount === 0 ? 0.00 : round($afterDiscount * ($taxRate / 100), 2);
        $total = round($afterDiscount + $deliveryFee + $taxAmount, 2);

        return [
            'items' => $base['items'],
            'item_count' => $itemCount,
            'subtotal' => $subtotal,
            'coupon' => $coupon,
            'coupon_code' => $coupon?->code,
            'discount_amount' => $discountAmount,
            'delivery_fee' => $deliveryFee,
            'free_delivery_threshold' => $threshold,
            'free_delivery_remaining' => $remaining,
            'tax_rate' => $taxRate,
            'tax_label' => $taxLabel,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'adjustments' => $adjustments,
        ];
    }

    public function count(): int
    {
        return (int) collect($this->raw())->sum('quantity');
    }

    /**
     * @return array<int, array{product_id: int, quantity: int}>
     */
    public function raw(): array
    {
        if (Auth::check()) {
            try {
                if ($dbCart = $this->userCart()) {
                    $items = $dbCart->items()->get();
                    if ($items->isNotEmpty()) {
                        $map = [];
                        foreach ($items as $item) {
                            $map[$item->product_id] = [
                                'product_id' => $item->product_id,
                                'quantity' => $item->quantity,
                            ];
                        }
                        session([self::SESSION_KEY => $map]);
                        return $map;
                    }
                }
            } catch (Throwable) {
                // Fallback to session
            }
        }

        $raw = session(self::SESSION_KEY, []);

        return is_array($raw) ? $raw : [];
    }

    private function summaryWithoutCoupon(): array
    {
        $raw = $this->raw();

        if (empty($raw)) {
            return [
                'items' => collect(),
                'item_count' => 0,
                'subtotal' => 0.00,
                'adjustments' => [],
            ];
        }

        $productIds = array_map('intval', array_keys($raw));
        $products = Product::active()
            ->with(['category', 'images'])
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $items = collect();
        $cleaned = [];
        $adjustments = [];
        $subtotal = 0.0;
        $itemCount = 0;

        foreach ($raw as $productId => $entry) {
            $id = (int) $productId;
            $requestedQty = max(1, (int) ($entry['quantity'] ?? 1));
            $product = $products->get($id);

            if (! $product || $product->stock_quantity < 1) {
                $adjustments[] = 'An unavailable drink was removed from your bag.';
                continue;
            }

            $qty = min($requestedQty, $product->stock_quantity);
            if ($qty < $requestedQty) {
                $adjustments[] = "{$product->name} was adjusted to {$qty} based on available stock.";
            }

            $unitPrice = round((float) $product->effective_price, 2);
            $lineTotal = round($unitPrice * $qty, 2);

            $subtotal += $lineTotal;
            $itemCount += $qty;

            $cleaned[$id] = [
                'product_id' => $id,
                'quantity' => $qty,
            ];

            $items->push([
                'product' => $product,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ]);
        }

        if ($cleaned !== $raw) {
            $this->persist($cleaned);
        }

        return [
            'items' => $items,
            'item_count' => $itemCount,
            'subtotal' => round($subtotal, 2),
            'adjustments' => $adjustments,
        ];
    }

    private function persist(array $cart): void
    {
        session([self::SESSION_KEY => $cart]);

        if ($dbCart = $this->userCart(true)) {
            $dbCart->items()->delete();
            foreach ($cart as $productId => $entry) {
                $dbCart->items()->create([
                    'product_id' => (int) $productId,
                    'quantity' => max(1, (int) ($entry['quantity'] ?? 1)),
                ]);
            }
        }
    }

    private function currentCouponCode(): ?string
    {
        $code = session(self::COUPON_SESSION_KEY);
        if (! $code && ($dbCart = $this->userCart())) {
            $code = $dbCart->coupon_code;
            if ($code) {
                session([self::COUPON_SESSION_KEY => $code]);
            }
        }

        return $code ?: null;
    }

    private function userCart(bool $create = false): ?Cart
    {
        if (! Auth::check()) {
            return null;
        }

        try {
            if (! Schema::hasTable('carts') || ! Schema::hasTable('cart_items')) {
                return null;
            }

            return $create
                ? Cart::firstOrCreate(['user_id' => Auth::id()])
                : Cart::where('user_id', Auth::id())->first();
        } catch (Throwable) {
            return null;
        }
    }
}
