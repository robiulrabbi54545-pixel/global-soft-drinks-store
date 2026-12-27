<?php

namespace App\Providers;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Policies\AddressPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Services\CartService;
use App\Services\Payment\CashOnDeliveryGateway;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\SettingsService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGatewayInterface::class, CashOnDeliveryGateway::class);
        $this->app->singleton(SettingsService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Address::class, AddressPolicy::class);

        try {
            $this->app->make(SettingsService::class)->applyToConfig();
        } catch (Throwable) {
            // Safe no-op during initial install/migrate
        }

        View::composer(['layouts.app', 'layouts.admin'], function ($view): void {
            $cartCount = 0;
            try {
                $cartCount = app(CartService::class)->count();
            } catch (Throwable) {
                $cartCount = 0;
            }
            $view->with('globalCartCount', $cartCount);
        });
    }
}
