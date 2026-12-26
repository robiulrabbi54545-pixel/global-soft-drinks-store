@extends('layouts.admin')

@section('title', 'Orders — Admin')

@section('content')
    @php
        $symbol = (string) config('store.currency.symbol', '$');
    @endphp

    <div class="pb-6 border-b border-[#E8E2DE]">
        <h1 class="font-serif text-4xl font-light text-[#1A1A1A]">Orders</h1>
        <p class="mt-1 text-sm text-[#5C5552] tabular-nums">{{ $orders->total() }} total matching orders</p>
    </div>

    <form action="{{ route('admin.orders.index') }}" method="GET" class="mt-6 flex flex-wrap items-center gap-3">
        <label for="order-search" class="sr-only">Search orders</label>
        <input
            id="order-search"
            type="search"
            name="search"
            value="{{ $search }}"
            placeholder="Order #, name, or email…"
            class="w-full sm:w-72 rounded-sm border border-[#D4CCC6] bg-white px-4 py-2 text-sm focus:border-[#1A1A1A] focus:outline-none"
        >

        <label for="order-status" class="sr-only">Filter status</label>
        <select
            id="order-status"
            name="status"
            onchange="this.form.submit()"
            class="rounded-sm border border-[#D4CCC6] bg-white px-4 py-2 text-sm focus:border-[#1A1A1A] focus:outline-none"
        >
            <option value="">All statuses</option>
            @foreach (\App\Models\Order::STATUSES as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-sm bg-[#1A1A1A] px-4 py-2 text-xs font-semibold uppercase tracking-[0.08em] text-white hover:bg-[#FF3B00]">
            Filter
        </button>

        @if ($search !== '' || $status !== '')
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-[#5C5552] underline underline-offset-4">Reset</a>
        @endif
    </form>

    <div class="mt-6 overflow-x-auto rounded-sm border border-[#E8E2DE] bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#E8E2DE] text-[11px] uppercase tracking-[0.08em] text-[#5C5552]">
                <tr>
                    <th class="px-5 py-3 font-medium">Order #</th>
                    <th class="px-5 py-3 font-medium">Customer</th>
                    <th class="px-5 py-3 font-medium">Items</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3 font-medium">Payment</th>
                    <th class="px-5 py-3 font-medium text-right">Total</th>
                    <th class="px-5 py-3 font-medium text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8E2DE]">
                @forelse ($orders as $order)
                    <tr class="hover:bg-[#FAF8F6]">
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold">{{ $order->order_number }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-[#1A1A1A]">{{ $order->customer_name }}</p>
                            <p class="text-xs text-[#5C5552]">{{ $order->customer_email }}</p>
                        </td>
                        <td class="px-5 py-3.5 tabular-nums text-[#5C5552]">{{ $order->items_count }}</td>
                        <td class="px-5 py-3.5 text-xs font-semibold {{ $order->status === 'cancelled' ? 'text-[#991B1B]' : 'text-[#1A1A1A]' }}">
                            {{ $order->status_label }}
                        </td>
                        <td class="px-5 py-3.5 text-xs text-[#5C5552]">{{ ucfirst($order->payment_status) }}</td>
                        <td class="px-5 py-3.5 text-right font-medium tabular-nums">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-[#1A1A1A] hover:text-[#FF3B00]">
                                Manage
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-sm text-[#5C5552]">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endsection
