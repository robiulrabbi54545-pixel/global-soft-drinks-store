@extends('layouts.app')

@section('title', $product->name . ' (' . $product->origin_country . ') — ' . config('store.name', 'soif'))
@section('meta_description', $product->description)
@section('header_transparent', 'true')

@section('content')
    @php
        $words = explode(' ', strtoupper($product->name));
        $lineOne = $words[0] ?? strtoupper($product->name);
        $lineTwo = implode(' ', array_slice($words, 1));
    @endphp

    {{-- Dynamic Flavor-Themed Hero Canvas --}}
    <section
        class="editorial-hero-canvas min-h-[82svh] flex flex-col justify-between pt-28 pb-12 lg:pt-32 lg:pb-16"
        style="--hero-accent: {{ $product->accent_hex }}; --hero-secondary: {{ $product->accent_secondary_hex }};"
    >
        <div class="editorial-hero-content mx-auto w-full max-w-[1380px] flex-1 px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 items-center gap-10">
            {{-- Left Column: Breadcrumb + Title + Subtitle --}}
            <div class="lg:col-span-4 order-2 lg:order-1">
                <a
                    href="{{ route('shop.index') }}"
                    class="inline-flex items-center gap-2 text-xs font-medium text-white/90 hover:opacity-75 transition-opacity"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>Back to Shop</span>
                </a>

                <h1 class="mt-5 font-serif text-[clamp(2.85rem,5vw,4.75rem)] font-light uppercase leading-[0.95] tracking-[-0.02em] text-[#FDEEE8]">
                    <span class="block">{{ $lineOne }}</span>
                    @if ($lineTwo !== '')
                        <span class="block">{{ $lineTwo }}</span>
                    @endif
                </h1>

                <p class="mt-4 text-xs font-bold uppercase tracking-[0.1em] text-white/95">
                    {{ $product->flavor_subtitle }}
                </p>

                <p class="mt-4 text-sm text-white/90">
                    {{ $product->origin_country }} · {{ $product->region }} · {{ $product->volume_ml }} ml {{ $product->container_label }}
                </p>
            </div>

            {{-- Center Column: Floating Drink Visual --}}
            <div class="lg:col-span-4 order-1 lg:order-2 flex items-center justify-center">
                <x-drink-visual :product="$product" variant="hero" />
            </div>

            {{-- Right Column: Contiguous Purchase Module --}}
            <div class="lg:col-span-4 order-3">
                <div class="rounded-sm bg-white/95 backdrop-blur p-7 lg:p-8 text-[#1A1A1A] shadow-[0_24px_48px_rgba(26,26,26,0.12)]">
                    <p class="text-xs font-medium text-[#5C5552]">{{ $product->category?->name }}</p>

                    <div class="mt-2 flex items-baseline justify-between gap-4">
                        <span class="font-serif text-4xl font-normal tabular-nums text-[#1A1A1A]">
                            {{ $product->formatted_price }}
                        </span>
                        @if ($product->stock_quantity === 0)
                            <span class="text-xs font-semibold text-[#991B1B]">Out of stock</span>
                        @elseif ($product->isLowStock())
                            <span class="text-xs font-semibold text-[#B45309] tabular-nums">Only {{ $product->stock_quantity }} left</span>
                        @else
                            <span class="text-xs font-medium text-[#15803D] tabular-nums">In stock ({{ $product->stock_quantity }})</span>
                        @endif
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-[#5C5552] italic">
                        “{{ $product->short_tagline }}”
                    </p>

                    <form
                        action="{{ route('cart.add', $product->slug) }}"
                        method="POST"
                        class="mt-6 space-y-4"
                        x-data="{ qty: 1, maxQty: {{ max(1, min(24, $product->stock_quantity)) }} }"
                    >
                        @csrf
                        <div class="flex items-center justify-between border border-[#D4CCC6] rounded-full px-2 py-1.5">
                            <button
                                type="button"
                                @click="qty = Math.max(1, qty - 1)"
                                class="h-9 w-9 rounded-full text-base font-medium hover:bg-[#F5F2EF] transition-colors"
                                aria-label="Decrease quantity"
                            >&minus;</button>

                            <input
                                type="number"
                                name="quantity"
                                x-model.number="qty"
                                min="1"
                                max="{{ max(1, min(24, $product->stock_quantity)) }}"
                                class="w-16 bg-transparent text-center text-sm font-semibold tabular-nums focus:outline-none"
                                aria-label="Quantity"
                            >

                            <button
                                type="button"
                                @click="qty = Math.min(maxQty, qty + 1)"
                                class="h-9 w-9 rounded-full text-base font-medium hover:bg-[#F5F2EF] transition-colors"
                                aria-label="Increase quantity"
                            >&plus;</button>
                        </div>

                        <button
                            type="submit"
                            @disabled($product->stock_quantity === 0)
                            class="w-full rounded-full py-3.5 text-xs font-semibold uppercase tracking-[0.14em] text-white transition-opacity hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-40"
                            style="background-color: {{ $product->accent_hex }};"
                        >
                            {{ $product->stock_quantity === 0 ? 'Currently Sold Out' : 'Add to Bag' }}
                        </button>
                    </form>

                    <p class="mt-4 text-center text-[11px] text-[#5C5552]">
                        Cash on Delivery available · Free delivery over {{ config('store.currency.symbol') }}{{ number_format((float) config('store.shipping.free_delivery_threshold'), 2) }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Tasting Ledger & Ingredients --}}
    <section class="mx-auto max-w-[1380px] px-6 py-20 lg:px-12">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <p class="text-xs font-semibold uppercase tracking-[0.14em]" style="color: {{ $product->accent_hex }};">
                    Tasting Note
                </p>
                <h2 class="mt-3 font-serif text-4xl font-light text-[#1A1A1A]">
                    About {{ $product->name }}
                </h2>
                <p class="mt-5 text-[15px] leading-relaxed text-[#5C5552]">
                    {{ $product->description }}
                </p>

                <div class="mt-10 pt-8 border-t border-[#E8E2DE]">
                    <h3 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Ingredients</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#5C5552]">
                        {{ $product->ingredients }}
                    </p>
                </div>
            </div>

            <div class="lg:col-span-5 lg:pl-12 lg:border-l border-[#E8E2DE]">
                <h3 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Bottle Specifications</h3>
                <dl class="mt-5 divide-y divide-[#E8E2DE] border-y border-[#E8E2DE] text-sm">
                    <div class="flex justify-between py-3.5 gap-4">
                        <dt class="text-[#5C5552]">Origin</dt>
                        <dd class="font-medium text-[#1A1A1A]">{{ $product->origin_country }}</dd>
                    </div>
                    <div class="flex justify-between py-3.5 gap-4">
                        <dt class="text-[#5C5552]">Region</dt>
                        <dd class="font-medium text-[#1A1A1A]">{{ $product->region }}</dd>
                    </div>
                    <div class="flex justify-between py-3.5 gap-4">
                        <dt class="text-[#5C5552]">Category</dt>
                        <dd class="font-medium text-[#1A1A1A]">{{ $product->category?->name }}</dd>
                    </div>
                    <div class="flex justify-between py-3.5 gap-4">
                        <dt class="text-[#5C5552]">Volume</dt>
                        <dd class="font-medium tabular-nums text-[#1A1A1A]">{{ $product->volume_ml }} ml</dd>
                    </div>
                    <div class="flex justify-between py-3.5 gap-4">
                        <dt class="text-[#5C5552]">Format</dt>
                        <dd class="font-medium text-[#1A1A1A]">{{ $product->container_label }}</dd>
                    </div>
                    <div class="flex justify-between py-3.5 gap-4">
                        <dt class="text-[#5C5552]">Notes</dt>
                        <dd class="font-medium text-right text-[#1A1A1A]">{{ implode(' · ', $product->flavor_notes_array) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- Related Drinks --}}
    @if ($relatedProducts->isNotEmpty())
        <section class="border-t border-[#E8E2DE] bg-[#FAF8F6]">
            <div class="mx-auto max-w-[1380px] px-6 py-20 lg:px-12">
                <div class="flex items-end justify-between gap-4 pb-8 border-b border-[#E8E2DE]">
                    <h2 class="font-serif text-3xl font-light text-[#1A1A1A]">You might also like</h2>
                    <a href="{{ route('shop.index') }}" class="text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A] hover:text-[#FF3B00]">
                        View all
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
