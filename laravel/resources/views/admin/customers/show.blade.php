@extends('layouts.admin')

@section('title', 'Customer — ' . $customer->name)
@section('page_title', $customer->name)

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
    <a href="{{ route('admin.customers.index') }}" class="small text-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Back to Customers
    </a>
    <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-sm {{ ($customer->is_active ?? true) ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3">
            {{ ($customer->is_active ?? true) ? 'Deactivate Account' : 'Reactivate Account' }}
        </button>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border rounded-4 bg-white p-4 mb-4">
            <h2 class="h5 font-serif fw-bold mb-3">Account Details</h2>
            <dl class="row small mb-0">
                <dt class="col-5 text-muted">Email</dt>
                <dd class="col-7">{{ $customer->email }}</dd>
                <dt class="col-5 text-muted">Phone</dt>
                <dd class="col-7">{{ $customer->phone ?: '—' }}</dd>
                <dt class="col-5 text-muted">Status</dt>
                <dd class="col-7">
                    @if ($customer->is_active ?? true)
                        <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">Active</span>
                    @else
                        <span class="badge status-badge bg-danger-subtle text-danger border border-danger-subtle">Inactive</span>
                    @endif
                </dd>
                <dt class="col-5 text-muted">Verified</dt>
                <dd class="col-7">{{ $customer->email_verified_at ? $customer->email_verified_at->format('d M Y') : 'Pending' }}</dd>
                <dt class="col-5 text-muted">Joined</dt>
                <dd class="col-7 mb-0">{{ $customer->created_at?->format('d M Y') }}</dd>
            </dl>
        </div>

        <div class="card border rounded-4 bg-white p-4">
            <h2 class="h5 font-serif fw-bold mb-3">Saved Addresses ({{ $customer->addresses->count() }})</h2>
            @forelse ($customer->addresses as $address)
                <div class="border rounded-3 p-3 bg-light mb-2 small">
                    <div class="fw-bold">{{ $address->label }} @if($address->is_default)<span class="badge bg-dark ms-1">Default</span>@endif</div>
                    <div>{{ $address->recipient_name }}</div>
                    <div class="text-muted">{{ $address->address_line }}, {{ $address->city }}{{ $address->state ? ', ' . $address->state : '' }} {{ $address->postal_code }}</div>
                    <div class="text-muted">{{ $address->country }} &middot; {{ $address->phone }}</div>
                </div>
            @empty
                <p class="small text-muted mb-0">No addresses saved.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border rounded-4 bg-white overflow-hidden">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h2 class="h5 font-serif fw-bold mb-0">Order History ({{ $customer->orders->count() }})</h2>
            </div>

            @if ($customer->orders->isEmpty())
                <div class="p-5 text-center text-muted small">This customer has not placed any orders yet.</div>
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
                            @foreach ($customer->orders as $order)
                                <tr>
                                    <td class="px-4 py-3 font-monospace small fw-semibold">{{ $order->order_number }}</td>
                                    <td class="py-3 small text-muted">{{ $order->created_at?->format('d M Y') }}</td>
                                    <td class="py-3 small">{{ $order->items->sum('quantity') }}</td>
                                    <td class="py-3">
                                        <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                                    </td>
                                    <td class="py-3 text-end small fw-semibold">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</td>
                                    <td class="px-4 py-3 text-end">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
