@extends('layouts.admin')

@section('title', $order->order_number . ' — Admin Orders')

@section('content')
    @php
        $symbol = (string) config('store.currency.symbol', '$');
    @endphp

    <div class="pb-6 border-b border-[#E8E2DE]">
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-[#5C5552] hover:text-[#1A1A1A]">&larr; Back to Orders</a>
        <div class="mt-2 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <h1 class="font-mono text-2xl font-semibold text-[#1A1A1A]">{{ $order->order_number }}</h1>
            <p class="text-xs text-[#5C5552]">Placed {{ $order->created_at->format('M j, Y · g:i A') }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12 items-start">
        <div class="lg:col-span-8 space-y-6">
            <section class="rounded-sm border border-[#E8E2DE] bg-white">
                <div class="px-6 py-4 border-b border-[#E8E2DE]">
                    <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.12em]">Order Items</h2>
                </div>
                <ul class="divide-y divide-[#E8E2DE] px-6 text-sm">
                    @foreach ($order->items as $item)
                        <li class="flex items-center justify-between gap-4 py-4">
                            <div>
                                <p class="font-medium text-[#1A1A1A]">{{ $item->product_name }}</p>
                                <p class="text-xs text-[#5C5552] tabular-nums">Qty {{ $item->quantity }} × {{ $symbol }}{{ number_format((float) $item->unit_price, 2) }}</p>
                            </div>
                            <span class="font-medium tabular-nums">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="border-t border-[#E8E2DE] px-6 py-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-[#5C5552]">Subtotal</dt>
                        <dd class="tabular-nums">{{ $symbol }}{{ number_format((float) $order->subtotal, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-[#5C5552]">Delivery</dt>
                        <dd class="tabular-nums">{{ $symbol }}{{ number_format((float) $order->delivery_fee, 2) }}</dd>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-[#E8E2DE] font-semibold">
                        <dt>Total</dt>
                        <dd class="tabular-nums">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-sm border border-[#E8E2DE] bg-white p-6 text-sm">
                <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Customer &amp; Shipping</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2 text-[#5C5552]">
                    <div>
                        <p class="font-medium text-[#1A1A1A]">{{ $order->customer_name }}</p>
                        <p>{{ $order->customer_email }}</p>
                        <p>{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <p>{{ $order->shipping_address }}</p>
                        <p>{{ $order->city }} {{ $order->postal_code }}</p>
                        <p>{{ $order->country }}</p>
                    </div>
                </div>
                @if ($order->notes)
                    <div class="mt-4 pt-4 border-t border-[#E8E2DE]">
                        <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#1A1A1A]">Delivery Note</p>
                        <p class="mt-1 text-[#5C5552]">{{ $order->notes }}</p>
                    </div>
                @endif
            </section>
        </div>

        <aside class="lg:col-span-4 rounded-sm border border-[#E8E2DE] bg-white p-6">
            <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Update Fulfillment</h2>
            <p class="mt-2 text-xs leading-relaxed text-[#5C5552]">
                Cancelling restores reserved stock automatically. Reopening re-deducts stock inside a database transaction.
            </p>

            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-[0.08em]">Order Status</label>
                    <select id="status" name="status" class="mt-1.5 w-full rounded-sm border border-[#D4CCC6] bg-white px-3.5 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
                        @foreach (\App\Models\Order::STATUSES as $st)
                            <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="payment_status" class="block text-xs font-semibold uppercase tracking-[0.08em]">Payment Status</label>
                    <select id="payment_status" name="payment_status" class="mt-1.5 w-full rounded-sm border border-[#D4CCC6] bg-white px-3.5 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
                        <option value="unpaid" @selected($order->payment_status === 'unpaid')>Unpaid</option>
                        <option value="paid" @selected($order->payment_status === 'paid')>Paid</option>
                        <option value="refunded" @selected($order->payment_status === 'refunded')>Refunded</option>
                    </select>
                </div>

                <button type="submit" class="w-full rounded-full bg-[#1A1A1A] py-3 text-xs font-semibold uppercase tracking-[0.12em] text-white hover:bg-[#FF3B00] transition-colors">
                    Save Status
                </button>
            </form>

            <p class="mt-4 text-[11px] text-[#5C5552]">
                Inventory state: {{ $order->stock_deducted ? 'Reserved / Deducted' : 'Restored / Not deducted' }}
            </p>
        </aside>
    </div>
@endsection
