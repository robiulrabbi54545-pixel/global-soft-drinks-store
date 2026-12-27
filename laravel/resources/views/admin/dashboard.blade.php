@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp

<div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 mb-4">
    <div>
        <p class="small text-muted mb-0">Live inventory, customer, and order figures from your database.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-soif rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i>Add Drink
    </a>
</div>

{{-- Metrics Grid --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card p-4 h-100">
            <div class="small text-uppercase fw-semibold text-muted">Total Sales</div>
            <div class="display-6 font-serif fw-bold tabular-figures mt-2">{{ $symbol }}{{ number_format($totalSales, 2) }}</div>
            <div class="small text-muted tabular-figures mt-1">Paid: {{ $symbol }}{{ number_format($paidSales, 2) }}</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card p-4 h-100">
            <div class="small text-uppercase fw-semibold text-muted">Total Orders</div>
            <div class="display-6 font-serif fw-bold tabular-figures mt-2">{{ $totalOrders }}</div>
            <div class="small text-soif tabular-figures mt-1">{{ $pendingOrders }} pending &middot; {{ $completedOrders }} delivered</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card p-4 h-100">
            <div class="small text-uppercase fw-semibold text-muted">Customers &amp; Catalog</div>
            <div class="display-6 font-serif fw-bold tabular-figures mt-2">{{ $totalCustomers }}</div>
            <div class="small text-muted tabular-figures mt-1">{{ $totalProducts }} products &middot; {{ $newMessagesCount }} new messages</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card p-4 h-100">
            <div class="small text-uppercase fw-semibold text-muted">Low-Stock Alerts</div>
            <div class="display-6 font-serif fw-bold tabular-figures mt-2 {{ $lowStockCount > 0 ? 'text-warning' : 'text-success' }}">
                {{ $lowStockCount }}
            </div>
            <div class="small text-muted tabular-figures mt-1">Threshold &le; {{ config('store.inventory.low_stock_threshold', 10) }} units</div>
        </div>
    </div>
</div>

{{-- 14-Day Revenue Chart --}}
<div class="card border rounded-4 bg-white p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 font-serif fw-bold mb-0">14-Day Revenue</h2>
        <span class="small text-muted">Excluding cancelled orders</span>
    </div>
    <div class="row g-2 align-items-end text-center" style="min-height: 150px;">
        @foreach ($salesByDate as $day)
            @php
                $heightPct = max(4, (int) round(($day['total'] / max(1, $maxDailyRevenue)) * 100));
            @endphp
            <div class="col" title="{{ $day['label'] }}: {{ $symbol }}{{ number_format($day['total'], 2) }} ({{ $day['orders'] }} orders)">
                <div class="d-flex flex-column justify-content-end align-items-center" style="height: 120px;">
                    <div
                        class="w-100 rounded-top {{ $day['total'] > 0 ? 'bg-primary' : 'bg-secondary bg-opacity-25' }}"
                        style="height: {{ $heightPct }}%; max-width: 28px;"
                    ></div>
                </div>
                <div class="text-muted mt-1" style="font-size: 0.65rem;">{{ $day['label'] }}</div>
            </div>
        @endforeach
    </div>
</div>

<div class="row g-4">
    {{-- Recent Orders --}}
    <div class="col-xl-7">
        <div class="card border rounded-4 bg-white overflow-hidden h-100">
            <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between border-bottom">
                <h2 class="h5 font-serif fw-bold mb-0">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="small fw-semibold text-soif text-decoration-none">View all</a>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="p-5 text-center text-muted small">No orders have been placed yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase text-muted">
                            <tr>
                                <th class="px-4 py-3">Order</th>
                                <th class="py-3">Customer</th>
                                <th class="py-3">Status</th>
                                <th class="px-4 py-3 text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td class="px-4 py-3 font-monospace small fw-semibold">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none text-dark">{{ $order->order_number }}</a>
                                    </td>
                                    <td class="py-3 small text-muted">{{ $order->customer_name }}</td>
                                    <td class="py-3">
                                        <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-end small fw-semibold tabular-figures">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Low-Stock Drinks + Top Products --}}
    <div class="col-xl-5 d-flex flex-column gap-4">
        <div class="card border rounded-4 bg-white overflow-hidden">
            <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between border-bottom">
                <h2 class="h5 font-serif fw-bold mb-0">Low-Stock Drinks</h2>
                <a href="{{ route('admin.inventory.index', ['filter' => 'low']) }}" class="small fw-semibold text-soif text-decoration-none">Manage</a>
            </div>

            @if ($lowStockProducts->isEmpty())
                <div class="p-4 small text-success">All drinks are comfortably stocked.</div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach ($lowStockProducts as $drink)
                        <li class="list-group-item px-4 py-3 d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <a href="{{ route('admin.products.edit', $drink) }}" class="fw-semibold small text-decoration-none text-dark d-block">{{ $drink->name }}</a>
                                <span class="small text-muted">{{ $drink->origin_country }} &middot; {{ $drink->category?->name }}</span>
                            </div>
                            <span class="badge status-badge {{ $drink->stock_quantity <= 0 ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' }} tabular-figures">
                                {{ $drink->stock_quantity }} left
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        @if ($topProducts->isNotEmpty())
            <div class="card border rounded-4 bg-white overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h2 class="h5 font-serif fw-bold mb-0">Top Selling Drinks</h2>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($topProducts as $tp)
                        <li class="list-group-item px-4 py-3 d-flex align-items-center justify-content-between gap-3 small">
                            <div>
                                <div class="fw-semibold">{{ $tp->name }}</div>
                                <div class="text-muted font-monospace" style="font-size: 0.72rem;">{{ $tp->sku ?: '—' }} &middot; {{ $symbol }}{{ number_format((float) $tp->price, 2) }}</div>
                            </div>
                            <span class="badge bg-light text-dark border tabular-figures">{{ $tp->sales_count }} sold</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection
