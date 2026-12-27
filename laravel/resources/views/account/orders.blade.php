@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp
<section class="container py-5">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 pb-3 border-bottom">
        <div>
            <a href="{{ route('account.dashboard') }}" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Back to Account</a>
            <h1 class="font-serif display-5 fw-bold mb-0 mt-1">My Orders</h1>
        </div>
        <a href="{{ route('shop.index') }}" class="btn btn-soif btn-sm rounded-pill px-4">Shop More Drinks</a>
    </div>

    <div class="card border rounded-4 bg-white overflow-hidden">
        @if ($orders->isEmpty())
            <div class="p-5 text-center">
                <i class="bi bi-receipt fs-2 text-muted"></i>
                <p class="text-muted mt-2 mb-3">No orders found in your account yet.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-soif rounded-pill px-4">Explore Catalog</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="px-4 py-3">Order Number</th>
                            <th class="py-3">Placed On</th>
                            <th class="py-3">Items</th>
                            <th class="py-3">Payment</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-end">Total</th>
                            <th class="px-4 py-3 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="px-4 py-3 font-monospace small fw-semibold">{{ $order->order_number }}</td>
                                <td class="py-3 small text-muted">{{ $order->created_at?->format('d M Y, h:i A') }}</td>
                                <td class="py-3 small">{{ $order->items->sum('quantity') }}</td>
                                <td class="py-3 small">
                                    <div>{{ $order->payment_method_label }}</div>
                                    <span class="text-muted text-capitalize">{{ $order->payment_status }}</span>
                                </td>
                                <td class="py-3">
                                    <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                                </td>
                                <td class="py-3 text-end fw-semibold small">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</td>
                                <td class="px-4 py-3 text-end text-nowrap">
                                    <a href="{{ route('account.orders.show', $order) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Details</a>
                                    <a href="{{ route('account.orders.invoice', $order) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Invoice</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="p-3 border-top">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
</section>
@endsection
