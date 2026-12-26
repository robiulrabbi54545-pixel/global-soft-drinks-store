@extends('layouts.app')

@section('title', 'Checkout — ' . config('store.name', 'soif'))

@section('content')
    @php
        $symbol = (string) config('store.currency.symbol', '$');
    @endphp

    <section class="mx-auto max-w-[1240px] px-6 py-16 lg:px-12 lg:py-24">
        <div class="pb-8 border-b border-[#E8E2DE]">
            <a href="{{ route('cart.index') }}" class="text-xs font-medium text-[#5C5552] hover:text-[#1A1A1A]">
                &larr; Return to bag
            </a>
            <h1 class="mt-3 font-serif text-[clamp(2.4rem,4.5vw,3.6rem)] font-light leading-none text-[#1A1A1A]">
                Checkout
            </h1>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="mt-10 grid gap-12 lg:grid-cols-12 items-start">
            @csrf

            <div class="lg:col-span-7 space-y-10">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">Contact &amp; Delivery</h2>
                    <p class="mt-1 text-xs text-[#5C5552]">Prices and availability are verified on our server when you place your order.</p>

                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="customer_name" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Full Name</label>
                            <input
                                id="customer_name"
                                type="text"
                                name="customer_name"
                                value="{{ old('customer_name', $user?->name) }}"
                                required
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                            >
                            @error('customer_name')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_email" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Email Address</label>
                            <input
                                id="customer_email"
                                type="email"
                                name="customer_email"
                                value="{{ old('customer_email', $user?->email) }}"
                                required
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                            >
                            @error('customer_email')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Phone Number</label>
                            <input
                                id="customer_phone"
                                type="tel"
                                name="customer_phone"
                                value="{{ old('customer_phone', $user?->phone) }}"
                                required
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                            >
                            @error('customer_phone')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="shipping_address" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Street Address</label>
                            <input
                                id="shipping_address"
                                type="text"
                                name="shipping_address"
                                value="{{ old('shipping_address') }}"
                                required
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                            >
                            @error('shipping_address')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="city" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">City</label>
                            <input
                                id="city"
                                type="text"
                                name="city"
                                value="{{ old('city') }}"
                                required
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                            >
                            @error('city')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="postal_code" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Postal Code</label>
                            <input
                                id="postal_code"
                                type="text"
                                name="postal_code"
                                value="{{ old('postal_code') }}"
                                required
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                            >
                            @error('postal_code')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="country" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Country</label>
                            <input
                                id="country"
                                type="text"
                                name="country"
                                value="{{ old('country') }}"
                                required
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                            >
                            @error('country')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Delivery Notes (Optional)</label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="3"
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                                placeholder="Gate code, preferred drop-off instructions…"
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="border-t border-[#E8E2DE] pt-8">
                    <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">Payment Method</h2>

                    <label class="mt-4 flex items-start gap-4 rounded-sm border border-[#1A1A1A] bg-[#FAF8F6] p-5 cursor-pointer">
                        <input
                            type="radio"
                            name="payment_method"
                            value="cod"
                            checked
                            class="mt-1 h-4 w-4 accent-[#FF3B00]"
                        >
                        <div>
                            <span class="block text-sm font-semibold text-[#1A1A1A]">Cash on Delivery (COD)</span>
                            <span class="mt-1 block text-xs leading-relaxed text-[#5C5552]">
                                Pay directly when your drinks arrive at your doorstep. No upfront card details required.
                            </span>
                        </div>
                    </label>
                    @error('payment_method')
                        <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Sticky Server-Calculated Summary --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-28 rounded-sm border border-[#E8E2DE] bg-[#FAF8F6] p-7">
                <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">
                    Your Order ({{ $itemCount }})
                </h2>

                <ul class="mt-5 divide-y divide-[#E8E2DE] border-y border-[#E8E2DE] text-sm">
                    @foreach ($items as $entry)
                        <li class="flex items-center justify-between gap-4 py-3.5">
                            <div class="min-w-0">
                                <p class="font-medium text-[#1A1A1A] truncate">{{ $entry['product']->name }}</p>
                                <p class="text-xs text-[#5C5552] tabular-nums">Qty {{ $entry['quantity'] }} × {{ $symbol }}{{ number_format($entry['unit_price'], 2) }}</p>
                            </div>
                            <span class="shrink-0 font-medium tabular-nums text-[#1A1A1A]">
                                {{ $symbol }}{{ number_format($entry['line_total'], 2) }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-5 space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-[#5C5552]">Subtotal</dt>
                        <dd class="font-medium tabular-nums text-[#1A1A1A]">{{ $symbol }}{{ number_format($subtotal, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-[#5C5552]">Delivery</dt>
                        <dd class="font-medium tabular-nums text-[#1A1A1A]">
                            {{ $deliveryFee == 0.0 ? 'Free' : $symbol . number_format($deliveryFee, 2) }}
                        </dd>
                    </div>
                    <div class="flex justify-between border-t border-[#E8E2DE] pt-4 text-base">
                        <dt class="font-semibold text-[#1A1A1A]">Total due on delivery</dt>
                        <dd class="font-semibold tabular-nums text-[#1A1A1A]">{{ $symbol }}{{ number_format($total, 2) }}</dd>
                    </div>
                </dl>

                <button
                    type="submit"
                    class="mt-7 w-full rounded-full bg-[#FF3B00] py-3.5 text-xs font-semibold uppercase tracking-[0.14em] text-white transition-colors hover:bg-[#E03400]"
                >
                    Place Order
                </button>
            </aside>
        </form>
    </section>
@endsection
