<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Order Status Updated</title></head>
<body style="font-family: Arial, sans-serif; color: #1A1A1A; background: #FAF8F6; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #E8E1DC; border-radius: 12px; padding: 28px;">
        <h1 style="color: #FF3B00; margin-top: 0;">{{ config('store.name', 'soif') }}.</h1>
        <h2>Your order status changed</h2>
        <p>Hello {{ $order->customer_name }},</p>
        <p>Your order <strong>{{ $order->order_number }}</strong> has moved from <strong>{{ ucfirst($previousStatus) }}</strong> to <strong>{{ ucfirst($order->status) }}</strong>.</p>
        <p>Total: <strong>{{ $order->formatted_total }}</strong> &middot; Payment: {{ ucfirst($order->payment_status) }}</p>
        <p><a href="{{ route('orders.track') }}">Track your order</a></p>
    </div>
</body>
</html>
