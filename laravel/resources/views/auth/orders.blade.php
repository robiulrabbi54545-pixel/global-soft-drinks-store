@extends('layouts.app')

@section('title', 'My Orders — ' . config('store.name', 'soif'))

@section('content')
    @php
        $symbol = (string) config('store.currency.symbol', '$');
    @endphp

    <section class="mx-auto max-w-[1040px] px-6 py-16 lg:px-12 lg:py-24">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between pb-8 border-b border-[#E8E2DE]">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Account</p>
                <h1 class="mt-2 font-serif text-[clamp(2.4rem,4.5vw,3.4rem)] font-light leading-none text-[#1A1A1A]">
                    Order history
                </h1>
                <p class="mt-2 text-sm text-[#5C5552]">Signed in as {{ auth()->user()->email }}</p>
            </div>

            <div class="flex items-center gap-4">
                @if (auth()->user()->isAdmin())
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="rounded-full border border-[#1A1A1A] px-5 py-2 text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A] hover:bg-[#1A1A1A] hover:text-white transition-colors"
                    >
                        Admin Panel
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="text-xs font-medium text-[#5C5552] underline underline-offset-4 hover:text-[#991B1B]"
                    >
                        Sign out
                    </button>
                </form>
            </div>
        </div>

        @if ($orders->isEmpty())
            <div class="py-20 text-center">
                <h2 class="font-serif text-3xl font-light text-[#1A1A1A]">No orders yet</h2>
                <p class="mt-3 text-sm text-[#5C5552]">Once you place an order while signed in, it will appear right here.</p>
                <a href="{{ route('shop.index') }}" class="oval-cta mt-8 border-[#1A1A1A] text-[#1A1A1A] hover:bg-[#1A1A1A] hover:text-white">
                    Explore the Catalog
                </a>
            </div>
        @else
            <div class="mt-8 divide-y divide-[#E8E2DE] border-b border-[#E8E2DE]">
                @foreach ($orders as $order)
                    <div class="py-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-mono text-sm font-semibold text-[#1A1A1A]">{{ $order->order_number }}</span>
                                <span class="text-xs text-[#5C5552]">· {{ $order->created_at->format('M j, Y') }}</span>
                                <span class="text-xs font-semibold {{ $order->status === 'cancelled' ? 'text-[#991B1B]' : 'text-[#FF3B00]' }}">
                                    {{ $order->status_label }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-[#5C5552]">
                                {{ $order->items->pluck('product_name')->implode(', ') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-5 shrink-0">
                            <span class="text-sm font-semibold tabular-nums text-[#1A1A1A]">
                                {{ $symbol }}{{ number_format((float) $order->total, 2) }}
                            </span>
                            <a
                                href="{{ route('checkout.confirmation', $order->order_number) }}"
                                class="rounded-full border border-[#1A1A1A] px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] hover:bg-[#1A1A1A] hover:text-white transition-colors"
                            >
                                Receipt
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $orders->links() }}
            </div>
        @endif
    </section>
@endsection
