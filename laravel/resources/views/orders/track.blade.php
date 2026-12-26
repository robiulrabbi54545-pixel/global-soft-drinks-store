@extends('layouts.app')

@section('title', 'Track Order — ' . config('store.name', 'soif'))

@section('content')
    @php
        $symbol = (string) config('store.currency.symbol', '$');
        $steps = [
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'processing' => 'Preparing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
        ];
        $stepKeys = array_keys($steps);
        $currentIndex = $order ? array_search($order->status, $stepKeys, true) : false;
    @endphp

    <section class="mx-auto max-w-[900px] px-6 py-16 lg:px-12 lg:py-24">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Order Tracking</p>
        <h1 class="mt-2 font-serif text-[clamp(2.4rem,4.5vw,3.6rem)] font-light leading-tight text-[#1A1A1A]">
            Follow your delivery
        </h1>
        <p class="mt-3 text-sm text-[#5C5552]">
            Enter both your order number and checkout email address to inspect current fulfillment status.
        </p>

        <form action="{{ route('orders.lookup') }}" method="POST" class="mt-8 grid gap-4 sm:grid-cols-12 items-end">
            @csrf

            <div class="sm:col-span-5">
                <label for="track-order-number" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Order Number</label>
                <input
                    id="track-order-number"
                    type="text"
                    name="order_number"
                    value="{{ old('order_number', $orderNumber) }}"
                    placeholder="SODA-2026-XXXXXX"
                    required
                    class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 font-mono text-sm uppercase text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                >
                @error('order_number')
                    <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-5">
                <label for="track-email" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Email Address</label>
                <input
                    id="track-email"
                    type="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    placeholder="you@example.com"
                    required
                    class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <button
                    type="submit"
                    class="w-full rounded-full bg-[#1A1A1A] px-5 py-3.5 text-xs font-semibold uppercase tracking-[0.12em] text-white transition-colors hover:bg-[#FF3B00]"
                >
                    Track
                </button>
            </div>
        </form>

        @if ($notFound)
            <div class="mt-10 rounded-sm border border-[#991B1B]/20 bg-[#FEF2F2] px-5 py-4 text-sm text-[#991B1B]">
                No order matched that order number and email combination. Please double-check both fields and try again.
            </div>
        @endif

        @if ($order)
            <div class="mt-12 rounded-sm border border-[#E8E2DE] bg-[#FAF8F6] p-7 lg:p-9">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between pb-6 border-b border-[#E8E2DE]">
                    <div>
                        <p class="font-mono text-lg font-semibold text-[#1A1A1A]">{{ $order->order_number }}</p>
                        <p class="mt-0.5 text-xs text-[#5C5552]">Placed {{ $order->created_at->format('M j, Y · g:i A') }}</p>
                    </div>
                    <p class="text-sm font-semibold text-[#1A1A1A]">
                        Status: <span class="{{ $order->status === 'cancelled' ? 'text-[#991B1B]' : 'text-[#FF3B00]' }}">{{ $order->status_label }}</span>
                    </p>
                </div>

                @if ($order->status === 'cancelled')
                    <div class="mt-6 rounded-sm border border-[#991B1B]/20 bg-[#FEF2F2] p-4 text-sm text-[#991B1B]">
                        This order has been cancelled. If reserved stock was deducted, it has been restored to inventory.
                    </div>
                @else
                    <ol class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-5">
                        @foreach ($steps as $key => $label)
                            @php
                                $idx = array_search($key, $stepKeys, true);
                                $reached = $currentIndex !== false && $idx <= $currentIndex;
                            @endphp
                            <li class="flex flex-col gap-2">
                                <div class="h-1.5 w-full rounded-full {{ $reached ? 'bg-[#FF3B00]' : 'bg-[#E8E2DE]' }}"></div>
                                <span class="text-xs font-medium {{ $reached ? 'text-[#1A1A1A]' : 'text-[#8C837D]' }}">
                                    {{ $idx + 1 }}. {{ $label }}
                                </span>
                            </li>
                        @endforeach
                    </ol>
                @endif

                <div class="mt-8 pt-6 border-t border-[#E8E2DE]">
                    <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Items</h2>
                    <ul class="mt-3 divide-y divide-[#E8E2DE] text-sm">
                        @foreach ($order->items as $item)
                            <li class="flex justify-between gap-4 py-3">
                                <span class="text-[#1A1A1A]">{{ $item->product_name }} <span class="text-[#5C5552] tabular-nums">× {{ $item->quantity }}</span></span>
                                <span class="font-medium tabular-nums text-[#1A1A1A]">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-4 pt-4 border-t border-[#E8E2DE] flex justify-between text-sm font-semibold">
                        <span>Total ({{ strtoupper($order->payment_method) }} · {{ ucfirst($order->payment_status) }})</span>
                        <span class="tabular-nums">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection
