<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    public const CONTAINER_CAN = 'can';
    public const CONTAINER_GLASS_BOTTLE = 'glass_bottle';
    public const CONTAINER_BOTTLE = 'bottle';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'origin_country',
        'origin_code',
        'region',
        'volume_ml',
        'container_type',
        'flavor_subtitle',
        'short_tagline',
        'description',
        'ingredients',
        'flavor_notes',
        'accent_hex',
        'accent_secondary_hex',
        'label_accent_hex',
        'price',
        'sale_price',
        'stock_quantity',
        'sales_count',
        'image_path',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'volume_ml' => 'integer',
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'sales_count' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class)->latest();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        $threshold = (int) config('store.inventory.low_stock_threshold', 10);

        return $query->where('stock_quantity', '<=', $threshold);
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return Storage::disk('public')->url($this->image_path);
        }

        if ($this->relationLoaded('images')) {
            $primary = $this->images->first();
            if ($primary && $primary->image_url) {
                return $primary->image_url;
            }
        }

        $relativePath = 'images/drinks/' . $this->slug . '.png';
        if (file_exists(public_path($relativePath))) {
            return asset($relativePath);
        }

        return null;
    }

    public function getIsOnSaleAttribute(): bool
    {
        return $this->sale_price !== null
            && (float) $this->sale_price > 0
            && (float) $this->sale_price < (float) $this->price;
    }

    public function getEffectivePriceAttribute(): float
    {
        return $this->is_on_sale ? (float) $this->sale_price : (float) $this->price;
    }

    public function getFormattedPriceAttribute(): string
    {
        $symbol = (string) config('store.currency.symbol', '₹');

        return $symbol . number_format((float) $this->price, 2);
    }

    public function getFormattedEffectivePriceAttribute(): string
    {
        $symbol = (string) config('store.currency.symbol', '₹');

        return $symbol . number_format($this->effective_price, 2);
    }

    public function getContainerLabelAttribute(): string
    {
        return match ($this->container_type) {
            self::CONTAINER_GLASS_BOTTLE => 'Glass Bottle',
            self::CONTAINER_BOTTLE => 'Bottle',
            default => 'Can',
        };
    }

    public function getFlavorNotesArrayAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->flavor_notes))));
    }

    public function isLowStock(): bool
    {
        $threshold = (int) config('store.inventory.low_stock_threshold', 10);

        return $this->stock_quantity > 0 && $this->stock_quantity <= $threshold;
    }
}
