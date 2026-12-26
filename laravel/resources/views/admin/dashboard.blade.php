@extends('layouts.admin')

@section('title', 'Dashboard — Admin')

@section('content')
    @php
        $symbol = (string) config('store.currency.symbol', '$');
    @endphp

    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between pb-6 border-b border-[#E8E2DE]">
        <div>
            <h1 class="font-serif text-4xl font-light text-[#1A1A1A]">Dashboard</h1>
            <p class="mt-1 text-sm text-[#5C5552]">Live inventory and order figures from your database.</p>
        </div>

        <a
            href="{{ route('admin.products.create') }}"
            class="rounded-full bg-[#1A1A1A] px-6 py-2.5 text-xs font-semibold uppercase tracking-[0.1em] text-white hover:bg-[#FF3B00] transition-colors self-start sm:self-auto"
        >
            Add Drink
        </a>
    </div>

    {{-- Metrics Grid --}}
    <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-sm border border-[#E8E2DE] bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-[#5C5552]">Gross Revenue</p>
            <p class="mt-3 font-serif text-4xl font-light tabular-nums text-[#1A1A1A]">
                {{ $symbol }}{{ number_format($totalRevenue, 2) }}
            </p>
            <p class="mt-2 text-xs text-[#5C5552] tabular-nums">
                Paid: {{ $symbol }}{{ number_format($paidRevenue, 2) }}
            </p>
        </div>

        <div class="rounded-sm border border-[#E8E2DE] bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-[#5C5552]">Total Orders</p>
            <p class="mt-3 font-serif text-4xl font-light tabular-nums text-[#1A1A1A]">{{ $ordersCount }}</p>
            <p class="mt-2 text-xs text-[#FF3B00] tabular-nums">{{ $pendingOrdersCount }} pending review</p>
        </div>

        <div class="rounded-sm border border-[#E8E2DE] bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-[#5C5552]">Catalog Drinks</p>
            <p class="mt-3 font-serif text-4xl font-light tabular-nums text-[#1A1A1A]">{{ $productsCount }}</p>
            <p class="mt-2 text-xs text-[#5C5552] tabular-nums">{{ $activeProductsCount }} active · {{ $categoriesCount }} categories</p>
        </div>

        <div class="rounded-sm border border-[#E8E2DE] bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-[#5C5552]">Low-Stock Alerts</p>
            <p class="mt-3 font-serif text-4xl font-light tabular-nums {{ $lowStockProducts->isNotEmpty() ? 'text-[#B45309]' : 'text-[#15803D]' }}">
                {{ $lowStockProducts->count() }}
            </p>
            <p class="mt-2 text-xs text-[#5C5552] tabular-nums">
                Threshold &le; {{ config('store.inventory.low_stock_threshold') }} units
            </p>
        </div>
    </div>

    <div class="mt-10 grid gap-8 xl:grid-cols-12">
        {{-- Recent Orders --}}
        <section class="xl:col-span-7 rounded-sm border border-[#E8E2DE] bg-white">
            <div class="flex items-center justify-between px-6 py-4 border-b border-[#E8E2DE]">
                <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-[#5C5552] hover:text-[#1A1A1A]">View all</a>
            </div>

            @if ($recentOrders->isEmpty())
                <p class="px-6 py-10 text-sm text-[#5C5552]">No orders have been placed yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[#E8E2DE] text-[11px] uppercase tracking-[0.08em] text-[#5C5552]">
                            <tr>
                                <th class="px-6 py-3 font-medium">Order</th>
                                <th class="px-6 py-3 font-medium">Customer</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8E2DE]">
                            @foreach ($recentOrders as $order)
                                <tr class="hover:bg-[#FAF8F6]">
                                    <td class="px-6 py-3.5 font-mono text-xs font-semibold">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="hover:text-[#FF3B00]">
                                            {{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-3.5 text-[#5C5552]">{{ $order->customer_name }}</td>
                                    <td class="px-6 py-3.5 text-xs font-medium {{ $order->status === 'cancelled' ? 'text-[#991B1B]' : 'text-[#1A1A1A]' }}">
                                        {{ $order->status_label }}
                                    </td>
                                    <td class="px-6 py-3.5 text-right font-medium tabular-nums">
                                        {{ $symbol }}{{ number_format((float) $order->total, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Low-Stock Alerts --}}
        <section class="xl:col-span-5 rounded-sm border border-[#E8E2DE] bg-white">
            <div class="flex items-center justify-between px-6 py-4 border-b border-[#E8E2DE]">
                <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Low-Stock Drinks</h2>
                <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="text-xs font-medium text-[#5C5552] hover:text-[#1A1A1A]">Manage</a>
            </div>

            @if ($lowStockProducts->isEmpty())
                <p class="px-6 py-10 text-sm text-[#15803D]">All drinks are comfortably stocked.</p>
            @else
                <ul class="divide-y divide-[#E8E2DE]">
                    @foreach ($lowStockProducts as $drink)
                        <li class="flex items-center justify-between gap-4 px-6 py-3.5 text-sm">
                            <div class="min-w-0">
                                <a href="{{ route('admin.products.edit', $drink) }}" class="font-medium text-[#1A1A1A] hover:text-[#FF3B00] truncate block">
                                    {{ $drink->name }}
                                </a>
                                <span class="text-xs text-[#5C5552]">{{ $drink->origin_country }} · {{ $drink->category?->name }}</span>
                            </div>
                            <span class="shrink-0 text-xs font-semibold tabular-nums {{ $drink->stock_quantity === 0 ? 'text-[#991B1B]' : 'text-[#B45309]' }}">
                                {{ $drink->stock_quantity }} left
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
