<?php

namespace App\Services\Payment;

use App\Models\Order;

class CashOnDeliveryGateway implements PaymentGatewayInterface
{
    public function method(): string
    {
        return Order::PAYMENT_METHOD_COD;
    }

    public function process(Order $order): array
    {
        return [
            'payment_status' => Order::PAYMENT_UNPAID,
            'message' => 'Cash on Delivery selected — please pay upon arrival.',
        ];
    }
}
