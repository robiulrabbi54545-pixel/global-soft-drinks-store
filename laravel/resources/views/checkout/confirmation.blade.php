@extends('layouts.app')

@section('title', 'Order Confirmed ' . $order->order_number . ' — ' . config('store.name', 'soif'))

@section('content')
    @php
        $symbol = (string) config('store.currency.symbol', '$');
    @endphp

    <section class="mx-auto max-w-[820px] px-6 py-20 lg:px-12 lg:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#15803D]">Order Confirmed</p>
        <h1 class="mt-3 font-serif text-[clamp(2.5rem,4.5vw,3.75rem)] font-light leading-tight text-[#1A1A1A]">
            Thank you, {{ $order->customer_name }}.
        </h1>
        <p class="mt-3 text-sm leading-relaxed text-[#5C5552]">
            Your order has been saved and inventory reserved. Save your order number below to track fulfillment anytime.
        </p>

        <div class="mt-8 rounded-sm border border-[#E8E2DE] bg-[#FAF8F6] p-7">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between pb-6 border-b border-[#E8E2DE]">
                <div>
                    <p class="text-xs uppercase tracking-[0.1em] text-[#5C5552]">Order Number</p>
                    <p class="mt-1 font-mono text-lg font-semibold tracking-wider text-[#1A1A1A]">{{ $order->order_number }}</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs uppercase tracking-[0.1em] text-[#5C5552]">Status</p>
                    <p class="mt-1 text-sm font-semibold text-[#1A1A1A]">{{ $order->status_label }} · Cash on Delivery</p>
                </div>
            </div>

            <ul class="mt-6 divide-y divide-[#E8E2DE] text-sm">
                @foreach ($order->items as $item)
                    <li class="flex items-center justify-between gap-4 py-3.5">
                        <div>
                            <p class="font-medium text-[#1A1A1A]">{{ $item->product_name }}</p>
                            <p class="text-xs text-[#5C5552] tabular-nums">Qty {{ $item->quantity }} × {{ $symbol }}{{ number_format((float) $item->unit_price, 2) }}</p>
                        </div>
                        <span class="font-medium tabular-nums text-[#1A1A1A]">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</span>
                    </li>
                @endforeach
            </ul>

            <dl class="mt-6 space-y-2 border-t border-[#E8E2DE] pt-5 text-sm">
                <div class="flex justify-between">
                    <dt class="text-[#5C5552]">Subtotal</dt>
                    <dd class="tabular-nums text-[#1A1A1A]">{{ $symbol }}{{ number_format((float) $order->subtotal, 2) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-[#5C5552]">Delivery</dt>
                    <dd class="tabular-nums text-[#1A1A1A]">{{ (float) $order->delivery_fee == 0.0 ? 'Free' : $symbol . number_format((float) $order->delivery_fee, 2) }}</dd>
                </div>
                <div class="flex justify-between pt-3 border-t border-[#E8E2DE] text-base font-semibold">
                    <dt class="text-[#1A1A1A]">Total due on delivery</dt>
                    <dd class="tabular-nums text-[#1A1A1A]">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</dd>
                </div>
            </dl>

            <div class="mt-6 pt-5 border-t border-[#E8E2DE] text-xs text-[#5C5552]">
                <p class="font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Shipping to</p>
                <p class="mt-1">{{ $order->shipping_address }}, {{ $order->city }} {{ $order->postal_code }}, {{ $order->country }}</p>
                <p class="mt-0.5">{{ $order->customer_email }} · {{ $order->customer_phone }}</p>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-4">
            <a
                href="{{ route('orders.track', ['order_number' => $order->order_number]) }}"
                class="oval-cta border-[#1A1A1A] bg-[#1A1A1A] text-white hover:bg-[#FF3B00] hover:border-[#FF3B00]"
            >
                Track Order
            </a>
            <a
                href="{{ route('shop.index') }}"
                class="oval-cta border-[#1A1A1A] text-[#1A1A1A] hover:bg-[#1A1A1A] hover:text-white"
            >
                Continue Shopping
            </a>
        </div>
    </section>
@endsection
