<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart';

    /**
     * Add a product quantity to the session cart (stores only product_id & quantity).
     * Never stores client-supplied prices.
     */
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

        session([self::SESSION_KEY => $cart]);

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
            session([self::SESSION_KEY => $cart]);

            return [
                'ok' => true,
                'message' => "Removed {$product->name} from your bag.",
            ];
        }

        if (! $product->is_active || $product->stock_quantity < 1) {
            unset($cart[$product->id]);
            session([self::SESSION_KEY => $cart]);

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

        session([self::SESSION_KEY => $cart]);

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
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Hydrate cart items directly from authoritative database records and compute
     * subtotal, delivery fee, and grand total strictly on the server.
     */
    public function summary(): array
    {
        $raw = $this->raw();

        if (empty($raw)) {
            return [
                'items' => collect(),
                'item_count' => 0,
                'subtotal' => 0.00,
                'delivery_fee' => 0.00,
                'free_delivery_threshold' => (float) config('store.shipping.free_delivery_threshold', 40.00),
                'free_delivery_remaining' => (float) config('store.shipping.free_delivery_threshold', 40.00),
                'total' => 0.00,
                'adjustments' => [],
            ];
        }

        $productIds = array_map('intval', array_keys($raw));
        $products = Product::active()
            ->with('category')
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

            $unitPrice = round((float) $product->price, 2);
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
            session([self::SESSION_KEY => $cleaned]);
        }

        $subtotal = round($subtotal, 2);
        $threshold = (float) config('store.shipping.free_delivery_threshold', 40.00);
        $baseFee = (float) config('store.shipping.delivery_fee', 4.99);
        $deliveryFee = ($itemCount === 0 || $subtotal >= $threshold) ? 0.00 : round($baseFee, 2);
        $remaining = max(0.00, round($threshold - $subtotal, 2));
        $total = round($subtotal + $deliveryFee, 2);

        return [
            'items' => $items,
            'item_count' => $itemCount,
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'free_delivery_threshold' => $threshold,
            'free_delivery_remaining' => $remaining,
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
        $raw = session(self::SESSION_KEY, []);

        return is_array($raw) ? $raw : [];
    }
}
