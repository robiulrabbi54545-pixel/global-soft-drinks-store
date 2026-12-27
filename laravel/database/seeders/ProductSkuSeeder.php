<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSkuSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::orderBy('id')->get();
        $updated = 0;

        foreach ($products as $product) {
            if (! $product->sku) {
                $code = Str::upper(Str::substr(preg_replace('/[^A-Za-z]/', '', (string) $product->origin_code), 0, 2) ?: 'GL');
                $candidate = sprintf('SOIF-%s-%03d', $code, $product->id);

                if (! Product::where('sku', $candidate)->exists()) {
                    $product->sku = $candidate;
                    $product->save();
                    $updated++;
                }
            }
        }

        $this->command?->info("Backfilled SKUs for {$updated} product(s).");
    }
}
