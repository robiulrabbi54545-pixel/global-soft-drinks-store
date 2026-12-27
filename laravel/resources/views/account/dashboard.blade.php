@extends('layouts.app')

@section('title', 'My Account')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp
<section class="container py-5">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 pb-3 border-bottom">
        <div>
            <p class="small text-uppercase fw-bold text-soif mb-1" style="letter-spacing: 0.14em;">Account</p>
            <h1 class="font-serif display-5 fw-bold mb-1">Welcome, {{ $user->name }}</h1>
            <p class="text-muted small mb-0">Manage your orders, delivery addresses, and account security.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('account.orders') }}" class="btn btn-soif-outline btn-sm rounded-pill px-3">All Orders</a>
            <a href="{{ route('account.profile') }}" class="btn btn-soif-dark btn-sm rounded-pill px-3">Profile &amp; Addresses</a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card p-4 h-100">
                <div class="small text-uppercase fw-semibold text-muted">Total Orders</div>
                <div class="display-5 font-serif fw-bold mt-2 mb-1">{{ $orderCount }}</div>
                <a href="{{ route('account.orders') }}" class="small text-soif text-decoration-none fw-semibold">View history &rarr;</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 h-100">
                <div class="small text-uppercase fw-semibold text-muted">Total Spent</div>
                <div class="display-5 font-serif fw-bold mt-2 mb-1">{{ $symbol }}{{ number_format($totalSpent, 2) }}</div>
                <span class="small text-muted">Excluding cancelled orders</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 h-100">
                <div class="small text-uppercase fw-semibold text-muted">Saved Addresses</div>
                <div class="display-5 font-serif fw-bold mt-2 mb-1">{{ $addressCount }}</div>
                <a href="{{ route('account.profile') }}#addresses" class="small text-soif text-decoration-none fw-semibold">Manage addresses &rarr;</a>
            </div>
        </div>
    </div>

    <div class="card border rounded-4 bg-white overflow-hidden">
        <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between border-bottom">
            <h2 class="h5 font-serif fw-bold mb-0">Recent Orders</h2>
            <a href="{{ route('shop.index') }}" class="small fw-semibold text-soif text-decoration-none">Browse Drinks</a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="p-5 text-center">
                <i class="bi bi-bag fs-2 text-muted"></i>
                <p class="text-muted mt-2 mb-3">You have not placed any orders yet.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-soif rounded-pill px-4">Start Shopping</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="px-4 py-3">Order</th>
                            <th class="py-3">Date</th>
                            <th class="py-3">Items</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-end">Total</th>
                            <th class="px-4 py-3 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td class="px-4 py-3 font-monospace small fw-semibold">{{ $order->order_number }}</td>
                                <td class="py-3 small text-muted">{{ $order->created_at?->format('d M Y') }}</td>
                                <td class="py-3 small">{{ $order->items->sum('quantity') }}</td>
                                <td class="py-3">
                                    <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                                </td>
                                <td class="py-3 text-end fw-semibold small">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</td>
                                <td class="px-4 py-3 text-end">
                                    <a href="{{ route('account.orders.show', $order) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
@endsection
