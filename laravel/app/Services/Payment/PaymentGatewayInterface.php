<?php

namespace App\Services\Payment;

use App\Models\Order;

interface PaymentGatewayInterface
{
    /**
     * Unique payment method slug stored on orders.payment_method.
     */
    public function method(): string;

    /**
     * Process or initialize payment for an order created inside checkout.
     *
     * @return array{payment_status: string, message: string}
     */
    public function process(Order $order): array;
}
