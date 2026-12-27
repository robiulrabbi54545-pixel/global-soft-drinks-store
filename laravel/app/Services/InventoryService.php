<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryService
{
    /**
     * Atomically adjust product stock and write an immutable inventory_movements record.
     * Always prevents negative inventory.
     */
    public function adjust(
        Product $product,
        int $quantityChange,
        string $reason,
        ?int $userId = null,
        ?Order $order = null,
        ?string $notes = null
    ): InventoryMovement {
        return DB::transaction(function () use ($product, $quantityChange, $reason, $userId, $order, $notes): InventoryMovement {
            /** @var Product $locked */
            $locked = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

            $before = (int) $locked->stock_quantity;
            $after = $before + $quantityChange;

            if ($after < 0) {
                throw new RuntimeException(
                    "Insufficient stock for {$locked->name}. Available: {$before}, requested change: {$quantityChange}."
                );
            }

            $locked->stock_quantity = $after;
            $locked->save();

            return InventoryMovement::create([
                'product_id' => $locked->id,
                'user_id' => $userId,
                'order_id' => $order?->id,
                'quantity_change' => $quantityChange,
                'stock_before' => $before,
                'stock_after' => $after,
                'reason' => $reason,
                'notes' => $notes,
            ]);
        });
    }

    /**
     * Set exact non-negative stock level and record the delta.
     */
    public function setExactStock(
        Product $product,
        int $newQuantity,
        string $reason = InventoryMovement::REASON_MANUAL_ADJUSTMENT,
        ?int $userId = null,
        ?string $notes = null
    ): InventoryMovement {
        if ($newQuantity < 0) {
            throw new RuntimeException('Stock quantity cannot be negative.');
        }

        return DB::transaction(function () use ($product, $newQuantity, $reason, $userId, $notes): InventoryMovement {
            /** @var Product $locked */
            $locked = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
            $before = (int) $locked->stock_quantity;
            $delta = $newQuantity - $before;

            $locked->stock_quantity = $newQuantity;
            $locked->save();

            return InventoryMovement::create([
                'product_id' => $locked->id,
                'user_id' => $userId,
                'quantity_change' => $delta,
                'stock_before' => $before,
                'stock_after' => $newQuantity,
                'reason' => $reason,
                'notes' => $notes,
            ]);
        });
    }
}
