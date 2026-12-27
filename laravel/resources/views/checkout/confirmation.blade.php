@extends('layouts.app')

@section('title', 'Order Confirmed ' . $order->order_number)

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <p class="small text-uppercase fw-bold text-success tracking-editorial mb-2">
                <i class="bi bi-check-circle-fill me-1"></i>Order Confirmed
            </p>
            <h1 class="editorial-section-title mb-2">Thank you, {{ $order->customer_name }}.</h1>
            <p class="text-muted small mb-4">Your order has been saved and inventory reserved. Save your order number below to track fulfillment anytime.</p>

            <div class="card border rounded-4 bg-white p-4 p-md-5 mb-4">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pb-4 mb-4 border-bottom">
                    <div>
                        <div class="small text-uppercase text-muted">Order Number</div>
                        <div class="h5 font-monospace fw-bold mb-0 mt-1">{{ $order->order_number }}</div>
                    </div>
                    <div class="text-sm-end">
                        <div class="small text-uppercase text-muted">Status</div>
                        <div class="mt-1">
                            <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                            <span class="small fw-semibold ms-1">{{ $order->payment_method_label }}</span>
                        </div>
                    </div>
                </div>

                <ul class="list-group list-group-flush mb-4">
                    @foreach ($order->items as $item)
                        <li class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center gap-3">
                            <div>
                                <div class="fw-semibold">{{ $item->product_name }}</div>
                                <div class="small text-muted tabular-figures">Qty {{ $item->quantity }} &times; {{ $symbol }}{{ number_format((float) $item->unit_price, 2) }}</div>
                            </div>
                            <span class="fw-semibold tabular-figures">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</span>
                        </li>
                    @endforeach
                </ul>

                <dl class="row small border-top pt-3 mb-4">
                    <dt class="col-7 text-muted fw-normal mb-2">Subtotal</dt>
                    <dd class="col-5 text-end tabular-figures mb-2">{{ $symbol }}{{ number_format((float) $order->subtotal, 2) }}</dd>

                    @if ((float) $order->discount_amount > 0)
                        <dt class="col-7 text-success fw-normal mb-2">Discount {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</dt>
                        <dd class="col-5 text-end text-success tabular-figures mb-2">-{{ $symbol }}{{ number_format((float) $order->discount_amount, 2) }}</dd>
                    @endif

                    <dt class="col-7 text-muted fw-normal mb-2">Delivery</dt>
                    <dd class="col-5 text-end tabular-figures mb-2">{{ (float) $order->delivery_fee == 0.0 ? 'Free' : $symbol . number_format((float) $order->delivery_fee, 2) }}</dd>

                    @if ((float) $order->tax_amount > 0)
                        <dt class="col-7 text-muted fw-normal mb-2">{{ config('store.tax.label', 'GST') }}</dt>
                        <dd class="col-5 text-end tabular-figures mb-2">{{ $symbol }}{{ number_format((float) $order->tax_amount, 2) }}</dd>
                    @endif

                    <dt class="col-7 border-top pt-3 fw-bold fs-6 mb-0">Total</dt>
                    <dd class="col-5 border-top pt-3 text-end fw-bold fs-6 tabular-figures mb-0">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</dd>
                </dl>

                <div class="border-top pt-3 small text-muted">
                    <div class="fw-bold text-uppercase text-dark mb-1">Shipping to</div>
                    <div>{{ $order->shipping_address }}, {{ $order->city }}{{ $order->state ? ', ' . $order->state : '' }} {{ $order->postal_code }}, {{ $order->country }}</div>
                    <div>{{ $order->customer_email }} &middot; {{ $order->customer_phone }}</div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" class="btn btn-soif-dark rounded-pill px-4 py-2">Track Order</a>
                <a href="{{ route('shop.index') }}" class="btn btn-soif-outline rounded-pill px-4 py-2">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>
@endsection
