@extends('layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp
<section class="container py-5">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 pb-3 border-bottom">
        <div>
            <a href="{{ route('account.orders') }}" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Back to Orders</a>
            <h1 class="font-serif display-5 fw-bold mb-1 mt-1">Order <span class="font-monospace fs-2">{{ $order->order_number }}</span></h1>
            <p class="text-muted small mb-0">Placed {{ $order->created_at?->format('d M Y, h:i A') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
            <a href="{{ route('account.orders.invoice', $order) }}" class="btn btn-soif-outline btn-sm rounded-pill px-3">
                <i class="bi bi-printer me-1"></i>Invoice
            </a>
            @if ($order->payment_method === \App\Models\Order::PAYMENT_METHOD_RAZORPAY && $order->payment_status !== \App\Models\Order::PAYMENT_PAID && $order->status !== \App\Models\Order::STATUS_CANCELLED)
                <a href="{{ route('checkout.razorpay', $order->order_number) }}" class="btn btn-soif btn-sm rounded-pill px-3">
                    Complete Payment
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border rounded-4 bg-white overflow-hidden mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h2 class="h5 font-serif fw-bold mb-0">Order Items</h2>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small text-uppercase text-muted">
                            <tr>
                                <th class="px-4 py-3">Drink</th>
                                <th class="py-3 text-end">Price</th>
                                <th class="py-3 text-center">Qty</th>
                                <th class="px-4 py-3 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-semibold">{{ $item->product_name }}</div>
                                        @if ($item->product_sku)
                                            <div class="small text-muted font-monospace">SKU: {{ $item->product_sku }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 text-end small">{{ $symbol }}{{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="py-3 text-center small">{{ $item->quantity }}</td>
                                    <td class="px-4 py-3 text-end fw-semibold small">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($order->canCancel())
                <div class="card border border-danger-subtle rounded-4 bg-white p-4">
                    <h2 class="h5 font-serif fw-bold text-danger mb-2">Cancel Order</h2>
                    <p class="small text-muted mb-3">Since this order has not shipped yet, you can cancel it and reserved stock will be restored automatically.</p>
                    <form action="{{ route('account.orders.cancel', $order) }}" method="POST" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-md-8">
                            <label for="cancel-reason" class="form-label small fw-semibold">Reason (Optional)</label>
                            <input id="cancel-reason" type="text" name="reason" maxlength="255" class="form-control" placeholder="Changed mind, ordered wrong item...">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill">Cancel Order</button>
                        </div>
                    </form>
                </div>
            @elseif ($order->status === \App\Models\Order::STATUS_CANCELLED)
                <div class="alert alert-danger border-0 rounded-4">
                    <div class="fw-semibold">Order Cancelled</div>
                    @if ($order->cancellation_reason)
                        <div class="small mt-1">Reason: {{ $order->cancellation_reason }}</div>
                    @endif
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border rounded-4 bg-white p-4 mb-4">
                <h2 class="h5 font-serif fw-bold mb-3">Summary</h2>
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span>Subtotal</span>
                    <span>{{ $symbol }}{{ number_format((float) $order->subtotal, 2) }}</span>
                </div>
                @if ((float) $order->discount_amount > 0)
                    <div class="d-flex justify-content-between small text-success mb-2">
                        <span>Discount {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</span>
                        <span>-{{ $symbol }}{{ number_format((float) $order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span>Delivery</span>
                    <span>{{ (float) $order->delivery_fee > 0 ? $symbol . number_format((float) $order->delivery_fee, 2) : 'Free' }}</span>
                </div>
                @if ((float) $order->tax_amount > 0)
                    <div class="d-flex justify-content-between small text-muted mb-2">
                        <span>{{ config('store.tax.label', 'GST') }}</span>
                        <span>{{ $symbol }}{{ number_format((float) $order->tax_amount, 2) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between fw-bold border-top pt-2 mt-2">
                    <span>Total</span>
                    <span>{{ $symbol }}{{ number_format((float) $order->total, 2) }}</span>
                </div>
                <hr>
                <div class="small">
                    <div class="text-muted">Payment Method</div>
                    <div class="fw-semibold">{{ $order->payment_method_label }}</div>
                    <div class="text-muted mt-2">Payment Status</div>
                    <div class="fw-semibold text-capitalize">{{ $order->payment_status }}</div>
                </div>
            </div>

            <div class="card border rounded-4 bg-white p-4">
                <h2 class="h5 font-serif fw-bold mb-2">Delivery Address</h2>
                <div class="small fw-semibold">{{ $order->customer_name }}</div>
                <div class="small text-muted">{{ $order->shipping_address }}</div>
                <div class="small text-muted">{{ $order->city }}{{ $order->state ? ', ' . $order->state : '' }} {{ $order->postal_code }}</div>
                <div class="small text-muted">{{ $order->country }}</div>
                <div class="small text-muted mt-2">{{ $order->customer_phone }}</div>
                <div class="small text-muted">{{ $order->customer_email }}</div>
                @if ($order->notes)
                    <div class="small text-muted mt-3 pt-2 border-top"><strong>Notes:</strong> {{ $order->notes }}</div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
