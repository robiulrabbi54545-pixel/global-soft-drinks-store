<?php

namespace App\Providers;

use App\Services\Payment\CashOnDeliveryGateway;
use App\Services\Payment\PaymentGatewayInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGatewayInterface::class, CashOnDeliveryGateway::class);
    }

    public function boot(): void
    {
        //
    }
}
