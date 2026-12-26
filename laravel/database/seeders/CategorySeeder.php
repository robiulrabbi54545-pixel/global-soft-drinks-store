<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Classic Colas',
                'slug' => 'classic-colas',
                'description' => 'Caramel-spiced icons and bold regional colas crafted across continents.',
                'accent_hex' => '#5C1E0E',
                'sort_order' => 1,
            ],
            [
                'name' => 'Citrus & Lemon-Lime',
                'slug' => 'citrus-lemon-lime',
                'description' => 'Sun-drenched blood orange, mandarin, nimbu-pani lime, and bittersweet chinotto.',
                'accent_hex' => '#FF3B00',
                'sort_order' => 2,
            ],
            [
                'name' => 'Cream & Milk Sodas',
                'slug' => 'cream-milk-sodas',
                'description' => 'Velvety Japanese melon cream, tangy cultured milk fizz, and classic vanilla root beer.',
                'accent_hex' => '#0B8F5A',
                'sort_order' => 3,
            ],
            [
                'name' => 'Botanical & Herbal',
                'slug' => 'botanical-herbal',
                'description' => 'Alpine herbs, Swiss milk-serum sparkling blends, and Scottish secret-recipe citrus ginger.',
                'accent_hex' => '#C2410C',
                'sort_order' => 4,
            ],
            [
                'name' => 'Tropical & Fruit',
                'slug' => 'tropical-fruit',
                'description' => 'Amazonian guaraná, golden lemon verbena, tamarind, Nordic passionfruit, and sparkling apple.',
                'accent_hex' => '#D97706',
                'sort_order' => 5,
            ],
            [
                'name' => 'Energy & Spiced',
                'slug' => 'energy-spiced',
                'description' => 'High-sparkle refreshment and craft-brewed ginger beer with real heat.',
                'accent_hex' => '#9A3412',
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
