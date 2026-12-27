<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    use HasFactory;

    public const TYPE_PERCENT = 'percent';
    public const TYPE_FIXED = 'fixed';

    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'min_order_amount',
        'max_discount_amount',
        'usage_limit',
        'per_user_limit',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount_amount' => 'decimal:2',
            'usage_limit' => 'integer',
            'per_user_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal < (float) $this->min_order_amount) {
            return 0.0;
        }

        $discount = $this->type === self::TYPE_PERCENT
            ? round($subtotal * ((float) $this->value / 100), 2)
            : round((float) $this->value, 2);

        if ($this->max_discount_amount !== null) {
            $discount = min($discount, (float) $this->max_discount_amount);
        }

        return round(min($discount, $subtotal), 2);
    }

    public function isValidFor(float $subtotal, ?int $userId = null, ?string $email = null): array
    {
        if (! $this->is_active) {
            return ['ok' => false, 'message' => 'This coupon is no longer active.'];
        }

        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return ['ok' => false, 'message' => 'This coupon is not active yet.'];
        }

        if ($this->expires_at && $now->gt($this->expires_at)) {
            return ['ok' => false, 'message' => 'This coupon has expired.'];
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return ['ok' => false, 'message' => 'This coupon has reached its usage limit.'];
        }

        if ($subtotal < (float) $this->min_order_amount) {
            $symbol = (string) config('store.currency.symbol', '₹');
            return [
                'ok' => false,
                'message' => "Minimum order amount of {$symbol}" . number_format((float) $this->min_order_amount, 2) . ' required.',
            ];
        }

        if ($this->per_user_limit !== null && ($userId || $email)) {
            $usedByCustomer = $this->usages()
                ->where(function ($q) use ($userId, $email) {
                    if ($userId) {
                        $q->orWhere('user_id', $userId);
                    }
                    if ($email) {
                        $q->orWhere('customer_email', strtolower($email));
                    }
                })
                ->count();

            if ($usedByCustomer >= $this->per_user_limit) {
                return ['ok' => false, 'message' => 'You have already used this coupon the maximum number of times.'];
            }
        }

        return ['ok' => true, 'message' => 'Coupon applied.'];
    }
}
