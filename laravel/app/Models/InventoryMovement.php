<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    use HasFactory;

    public const REASON_ORDER_DEDUCTION = 'order_deduction';
    public const REASON_ORDER_CANCELLATION = 'order_cancellation';
    public const REASON_MANUAL_ADJUSTMENT = 'manual_adjustment';
    public const REASON_RESTOCK = 'restock';
    public const REASON_INITIAL = 'initial';

    protected $fillable = [
        'product_id',
        'user_id',
        'order_id',
        'quantity_change',
        'stock_before',
        'stock_after',
        'reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity_change' => 'integer',
            'stock_before' => 'integer',
            'stock_after' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
