@extends('layouts.admin')

@section('title', 'Customers')
@section('page_title', 'Customers')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp

<div class="card border rounded-4 bg-white p-3 mb-4">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-8 col-lg-5">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search by name, email, or phone...">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-soif-dark rounded-pill px-4">Search</button>
            @if ($search !== '')
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Clear</a>
            @endif
        </div>
    </form>
</div>

<div class="card border rounded-4 bg-white overflow-hidden">
    @if ($customers->isEmpty())
        <div class="p-5 text-center text-muted">No customer accounts found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="px-4 py-3">Customer</th>
                        <th class="py-3">Phone</th>
                        <th class="py-3 text-center">Orders</th>
                        <th class="py-3 text-end">Total Spent</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Joined</th>
                        <th class="px-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="fw-semibold">{{ $customer->name }}</div>
                                <div class="small text-muted">{{ $customer->email }}</div>
                            </td>
                            <td class="py-3 small text-muted">{{ $customer->phone ?: '—' }}</td>
                            <td class="py-3 text-center small fw-semibold">{{ $customer->orders_count }}</td>
                            <td class="py-3 text-end small fw-semibold">{{ $symbol }}{{ number_format((float) ($customer->total_spent ?? 0), 2) }}</td>
                            <td class="py-3">
                                @if ($customer->is_active ?? true)
                                    <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                @else
                                    <span class="badge status-badge bg-danger-subtle text-danger border border-danger-subtle">Inactive</span>
                                @endif
                            </td>
                            <td class="py-3 small text-muted">{{ $customer->created_at?->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-end text-nowrap">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">View</a>
                                <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ ($customer->is_active ?? true) ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3">
                                        {{ ($customer->is_active ?? true) ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="p-3 border-top">
                {{ $customers->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
