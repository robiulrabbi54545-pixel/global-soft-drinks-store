@extends('layouts.admin')

@section('title', 'Orders')
@section('page_title', 'Orders')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp

<div class="card border rounded-4 bg-white p-3 mb-4">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5 col-lg-4">
            <label for="order-search" class="visually-hidden">Search orders</label>
            <input id="order-search" type="search" name="q" value="{{ $search }}" placeholder="Order #, name, or email…" class="form-control">
        </div>

        <div class="col-6 col-md-3 col-lg-2">
            <label for="order-status" class="visually-hidden">Filter status</label>
            <select id="order-status" name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All statuses</option>
                @foreach (\App\Models\Order::STATUSES as $st)
                    <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2 col-lg-2">
            <label for="order-payment-status" class="visually-hidden">Filter payment</label>
            <select id="order-payment-status" name="payment_status" class="form-select" onchange="this.form.submit()">
                <option value="">All payments</option>
                <option value="unpaid" @selected(($paymentStatus ?? '') === 'unpaid')>Unpaid</option>
                <option value="pending" @selected(($paymentStatus ?? '') === 'pending')>Pending</option>
                <option value="paid" @selected(($paymentStatus ?? '') === 'paid')>Paid</option>
                <option value="failed" @selected(($paymentStatus ?? '') === 'failed')>Failed</option>
                <option value="refunded" @selected(($paymentStatus ?? '') === 'refunded')>Refunded</option>
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-soif-dark rounded-pill px-4">Filter</button>
            @if ($search !== '' || $status !== '' || ($paymentStatus ?? '') !== '')
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card border rounded-4 bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th class="px-4 py-3">Order #</th>
                    <th class="py-3">Customer</th>
                    <th class="py-3 text-center">Items</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Payment</th>
                    <th class="py-3 text-end">Total</th>
                    <th class="px-4 py-3 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-4 py-3 font-monospace small fw-semibold">{{ $order->order_number }}</td>
                        <td class="py-3">
                            <div class="fw-semibold small">{{ $order->customer_name }}</div>
                            <div class="small text-muted">{{ $order->customer_email }}</div>
                        </td>
                        <td class="py-3 text-center small tabular-figures">{{ $order->items->sum('quantity') }}</td>
                        <td class="py-3">
                            <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                        </td>
                        <td class="py-3 small text-muted text-capitalize">
                            <div>{{ $order->payment_method_label }}</div>
                            <div>{{ $order->payment_status }}</div>
                        </td>
                        <td class="py-3 text-end small fw-semibold tabular-figures">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</td>
                        <td class="px-4 py-3 text-end text-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Manage</a>
                            <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Invoice</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-5 text-center text-muted small">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($orders->hasPages())
        <div class="p-3 border-top">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
