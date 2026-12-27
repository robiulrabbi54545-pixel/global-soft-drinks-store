<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'store_name', 'value' => config('store.name', 'soif'), 'group' => 'general', 'type' => 'string'],
            ['key' => 'store_legal_name', 'value' => config('store.legal_name', 'Global Soft Drinks Store'), 'group' => 'general', 'type' => 'string'],
            ['key' => 'store_tagline', 'value' => config('store.tagline', 'We bottled the world.'), 'group' => 'general', 'type' => 'string'],
            ['key' => 'support_email', 'value' => config('store.support_email', 'support@example.com'), 'group' => 'contact', 'type' => 'string'],
            ['key' => 'support_phone', 'value' => config('store.support_phone', ''), 'group' => 'contact', 'type' => 'string'],
            ['key' => 'store_address', 'value' => config('store.address', ''), 'group' => 'contact', 'type' => 'string'],
            ['key' => 'currency_code', 'value' => config('store.currency.code', 'INR'), 'group' => 'commerce', 'type' => 'string'],
            ['key' => 'currency_symbol', 'value' => config('store.currency.symbol', '₹'), 'group' => 'commerce', 'type' => 'string'],
            ['key' => 'delivery_fee', 'value' => (string) config('store.shipping.delivery_fee', 49.00), 'group' => 'shipping', 'type' => 'float'],
            ['key' => 'free_delivery_threshold', 'value' => (string) config('store.shipping.free_delivery_threshold', 999.00), 'group' => 'shipping', 'type' => 'float'],
            ['key' => 'tax_rate', 'value' => (string) config('store.tax.rate', 0.0), 'group' => 'tax', 'type' => 'float'],
            ['key' => 'tax_label', 'value' => config('store.tax.label', 'GST'), 'group' => 'tax', 'type' => 'string'],
            ['key' => 'low_stock_threshold', 'value' => (string) config('store.inventory.low_stock_threshold', 10), 'group' => 'inventory', 'type' => 'integer'],
        ];

        foreach ($defaults as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        $this->command?->info('Default store settings ready.');
    }
}
