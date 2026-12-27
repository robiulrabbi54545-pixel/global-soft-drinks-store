@extends('layouts.app')

@section('title', 'Shipping Policy')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
    $fee = (float) config('store.shipping.delivery_fee', 49);
    $threshold = (float) config('store.shipping.free_delivery_threshold', 999);
@endphp
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <p class="small text-uppercase fw-bold text-soif mb-2" style="letter-spacing: 0.14em;">Policies</p>
            <h1 class="font-serif display-5 fw-bold mb-2">Shipping Policy</h1>
            <p class="text-muted small mb-5">Last updated {{ now()->format('F Y') }}</p>

            <div class="card border rounded-4 bg-white p-4 p-md-5">
                <div class="row g-3 mb-4 pb-4 border-bottom">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-soif-cream h-100">
                            <div class="small text-muted text-uppercase fw-semibold">Standard Fee</div>
                            <div class="h5 font-serif fw-bold mb-0 mt-1">{{ $symbol }}{{ number_format($fee, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-soif-peach h-100">
                            <div class="small text-muted text-uppercase fw-semibold">Free Delivery</div>
                            <div class="h5 font-serif fw-bold mb-0 mt-1">Over {{ $symbol }}{{ number_format($threshold, 0) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-soif-cream h-100">
                            <div class="small text-muted text-uppercase fw-semibold">Dispatch Time</div>
                            <div class="h5 font-serif fw-bold mb-0 mt-1">1–2 Business Days</div>
                        </div>
                    </div>
                </div>

                <h2 class="h4 font-serif fw-bold">Order Processing &amp; Packaging</h2>
                <p class="text-muted">Every can and glass bottle is individually cushioned in recyclable shock-absorbent sleeves to protect carbonation and prevent breakage during transit. Orders placed before 2:00 PM on business days are usually queued for dispatch the same or next business day.</p>

                <h2 class="h4 font-serif fw-bold mt-4">Delivery Timelines</h2>
                <ul class="text-muted">
                    <li>Metro cities: typically 2–4 business days after dispatch.</li>
                    <li>Regional towns &amp; other pin codes: typically 4–7 business days after dispatch.</li>
                    <li>Public holidays and severe weather may add 1–2 extra days.</li>
                </ul>

                <h2 class="h4 font-serif fw-bold mt-4">Cash on Delivery &amp; Online Orders</h2>
                <p class="text-muted">Both Cash on Delivery (COD) and verified online payments qualify for the same free-delivery threshold of {{ $symbol }}{{ number_format($threshold, 2) }} after any coupon discount.</p>

                <h2 class="h4 font-serif fw-bold mt-4">Order Tracking</h2>
                <p class="text-muted mb-0">
                    Track your order status anytime on our
                    <a href="{{ route('orders.track') }}" class="text-soif fw-semibold text-decoration-none">Order Tracking</a>
                    page using your order number and email address. For delivery questions, reach us at
                    <a href="mailto:{{ config('store.support_email') }}" class="fw-semibold text-decoration-none">{{ config('store.support_email') }}</a>.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
