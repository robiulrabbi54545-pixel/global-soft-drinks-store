<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Order Confirmed</title></head>
<body style="font-family: Arial, sans-serif; color: #1A1A1A; background: #FAF8F6; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #E8E1DC; border-radius: 12px; padding: 28px;">
        <h1 style="color: #FF3B00; margin-top: 0;">{{ config('store.name', 'soif') }}.</h1>
        <h2>Thank you for your order, {{ $order->customer_name }}!</h2>
        <p>Your order <strong>{{ $order->order_number }}</strong> has been received.</p>
        <p><strong>Payment Method:</strong> {{ $order->payment_method_label }}<br>
           <strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}<br>
           <strong>Order Status:</strong> {{ ucfirst($order->status) }}</p>
        <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; margin: 16px 0;">
            <thead>
                <tr style="border-bottom: 1px solid #E8E1DC; text-align: left;">
                    <th>Item</th><th>Qty</th><th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr style="border-bottom: 1px solid #F2ECE8;">
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td style="text-align: right;">{{ config('store.currency.symbol', '₹') }}{{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p style="text-align: right; font-size: 16px;"><strong>Grand Total: {{ $order->formatted_total }}</strong></p>
        <p>You can track your order anytime at <a href="{{ route('orders.track') }}">{{ route('orders.track') }}</a>.</p>
    </div>
</body>
</html>
