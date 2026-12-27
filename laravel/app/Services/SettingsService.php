<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SettingsService
{
    private const CACHE_KEY = 'store_settings_all';

    public function all(): array
    {
        try {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return Cache::remember(self::CACHE_KEY, 3600, function (): array {
                return Setting::query()->pluck('value', 'key')->all();
            });
        } catch (Throwable) {
            return [];
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== ''
            ? $all[$key]
            : $default;
    }

    public function set(string $key, mixed $value, string $group = 'general', string $type = 'string'): void
    {
        Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value,
                'group' => $group,
                'type' => $type,
            ]
        );

        $this->forgetCache();
    }

    public function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Overlay safe DB settings onto runtime config('store.*').
     */
    public function applyToConfig(): void
    {
        $map = [
            'store_name' => 'store.name',
            'store_legal_name' => 'store.legal_name',
            'store_tagline' => 'store.tagline',
            'support_email' => 'store.support_email',
            'support_phone' => 'store.support_phone',
            'store_address' => 'store.address',
            'currency_code' => 'store.currency.code',
            'currency_symbol' => 'store.currency.symbol',
            'store_logo_path' => 'store.logo_path',
            'store_favicon_path' => 'store.favicon_path',
        ];

        $all = $this->all();
        if (empty($all)) {
            return;
        }

        foreach ($map as $settingKey => $configKey) {
            if (isset($all[$settingKey]) && $all[$settingKey] !== '') {
                config([$configKey => $all[$settingKey]]);
            }
        }

        if (isset($all['delivery_fee']) && is_numeric($all['delivery_fee'])) {
            config(['store.shipping.delivery_fee' => (float) $all['delivery_fee']]);
        }
        if (isset($all['free_delivery_threshold']) && is_numeric($all['free_delivery_threshold'])) {
            config(['store.shipping.free_delivery_threshold' => (float) $all['free_delivery_threshold']]);
        }
        if (isset($all['tax_rate']) && is_numeric($all['tax_rate'])) {
            config(['store.tax.rate' => max(0.0, min(100.0, (float) $all['tax_rate']))]);
        }
        if (! empty($all['tax_label'])) {
            config(['store.tax.label' => $all['tax_label']]);
        }
        if (isset($all['low_stock_threshold']) && is_numeric($all['low_stock_threshold'])) {
            config(['store.inventory.low_stock_threshold' => max(1, (int) $all['low_stock_threshold'])]);
        }
    }
}
