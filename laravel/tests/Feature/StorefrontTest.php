<?php

namespace Tests\Feature;

use Database\Seeders\CategorySeeder;
use Database\Seeders\SoftDrinkSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_responds(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_home_and_shop_render_seeded_catalog(): void
    {
        $this->seed([CategorySeeder::class, SoftDrinkSeeder::class]);

        $this->get('/')->assertOk()->assertSee('JARRITOS');
        $this->get('/shop')->assertOk()->assertSee('Melon Cream Soda');
        $this->get('/drinks/melon-cream-soda')->assertOk()->assertSee('Melon Cream Soda');
    }

    public function test_admin_dashboard_redirects_guests_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }
}
