@extends('layouts.app')

@section('title', 'Invoice ' . $order->order_number)

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-soif rounded-pill px-4">
            <i class="bi bi-printer me-1"></i>Print / Save PDF
        </button>
    </div>

    <div class="invoice-sheet card border shadow-sm rounded-4 bg-white p-4 p-md-5 mx-auto" style="max-width: 820px;">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-4 pb-4 border-bottom">
            <div>
                <div class="brand-wordmark">{{ config('store.name', 'soif') }}<span class="text-dark">.</span></div>
                <div class="fw-semibold mt-2">{{ config('store.legal_name', 'Global Soft Drinks Store') }}</div>
                @if (config('store.address'))
                    <div class="small text-muted">{{ config('store.address') }}</div>
                @endif
                <div class="small text-muted">{{ config('store.support_email') }}</div>
                @if (config('store.support_phone'))
                    <div class="small text-muted">{{ config('store.support_phone') }}</div>
                @endif
            </div>
            <div class="text-md-end">
                <div class="small text-uppercase fw-bold text-muted" style="letter-spacing: 0.12em;">Invoice</div>
                <div class="h4 font-monospace fw-bold mb-1">{{ $order->order_number }}</div>
                <div class="small text-muted">Date: {{ $order->created_at?->format('d M Y') }}</div>
                <div class="small text-muted">Status: <strong class="text-dark">{{ $order->status_label }}</strong></div>
                <div class="small text-muted">Payment: <strong class="text-dark text-capitalize">{{ $order->payment_method_label }} ({{ $order->payment_status }})</strong></div>
            </div>
        </div>

        <div class="row g-4 py-4 border-bottom">
            <div class="col-md-6">
                <div class="small text-uppercase fw-bold text-muted mb-1">Billed &amp; Shipped To</div>
                <div class="fw-semibold">{{ $order->customer_name }}</div>
                <div class="small text-muted">{{ $order->shipping_address }}</div>
                <div class="small text-muted">{{ $order->city }}{{ $order->state ? ', ' . $order->state : '' }} {{ $order->postal_code }}</div>
                <div class="small text-muted">{{ $order->country }}</div>
                <div class="small text-muted mt-1">{{ $order->customer_email }} &middot; {{ $order->customer_phone }}</div>
            </div>
            <div class="col-md-6 text-md-end">
                @if ($order->latestPayment && $order->latestPayment->provider_payment_id)
                    <div class="small text-uppercase fw-bold text-muted mb-1">Payment Reference</div>
                    <div class="small font-monospace">{{ $order->latestPayment->provider_payment_id }}</div>
                @endif
                <div class="small text-uppercase fw-bold text-muted mb-1 mt-3">Currency</div>
                <div class="small fw-semibold">{{ $order->currency_code ?: config('store.currency.code', 'INR') }}</div>
            </div>
        </div>

        <div class="table-responsive my-4">
            <table class="table align-middle">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="py-2">Item</th>
                        <th class="py-2">SKU</th>
                        <th class="py-2 text-end">Unit Price</th>
                        <th class="py-2 text-center">Qty</th>
                        <th class="py-2 text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="py-3 fw-semibold">{{ $item->product_name }}</td>
                            <td class="py-3 small font-monospace text-muted">{{ $item->product_sku ?: '—' }}</td>
                            <td class="py-3 text-end small">{{ $symbol }}{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="py-3 text-center small">{{ $item->quantity }}</td>
                            <td class="py-3 text-end fw-semibold small">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-5">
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
                    <span>Delivery Fee</span>
                    <span>{{ (float) $order->delivery_fee > 0 ? $symbol . number_format((float) $order->delivery_fee, 2) : 'Free' }}</span>
                </div>
                @if ((float) $order->tax_amount > 0)
                    <div class="d-flex justify-content-between small text-muted mb-2">
                        <span>{{ config('store.tax.label', 'GST') }}</span>
                        <span>{{ $symbol }}{{ number_format((float) $order->tax_amount, 2) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-3 mt-2">
                    <span>Grand Total</span>
                    <span>{{ $symbol }}{{ number_format((float) $order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-4 border-top text-center small text-muted">
            Thank you for shopping with {{ config('store.legal_name', 'Global Soft Drinks Store') }}. This is a computer-generated invoice.
        </div>
    </div>
</section>
@endsection
