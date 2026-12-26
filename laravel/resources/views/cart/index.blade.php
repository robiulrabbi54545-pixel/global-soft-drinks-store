@extends('layouts.app')

@section('title', 'Your Bag — ' . config('store.name', 'soif'))

@section('content')
    @php
        $symbol = (string) config('store.currency.symbol', '$');
    @endphp

    <section class="mx-auto max-w-[1240px] px-6 py-16 lg:px-12 lg:py-24">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between pb-8 border-b border-[#E8E2DE]">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Shopping Bag</p>
                <h1 class="mt-2 font-serif text-[clamp(2.4rem,4.5vw,3.6rem)] font-light leading-none text-[#1A1A1A]">
                    Your selection
                </h1>
            </div>

            @if ($items->isNotEmpty())
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="text-xs font-medium text-[#5C5552] underline underline-offset-4 hover:text-[#991B1B] transition-colors"
                    >
                        Clear bag
                    </button>
                </form>
            @endif
        </div>

        @if (! empty($adjustments))
            <div class="mt-6 rounded-sm border border-[#B45309]/25 bg-[#FFFBEB] px-5 py-3.5 text-sm text-[#92400E]">
                @foreach ($adjustments as $note)
                    <p>{{ $note }}</p>
                @endforeach
            </div>
        @endif

        @if ($items->isEmpty())
            <div class="py-24 text-center">
                <h2 class="font-serif text-3xl font-light text-[#1A1A1A]">Your bag is empty</h2>
                <p class="mt-3 text-sm text-[#5C5552]">Explore twenty-five iconic drinks from around the world and pick your chilled favorites.</p>
                <a
                    href="{{ route('shop.index') }}"
                    class="oval-cta mt-8 border-[#1A1A1A] bg-[#1A1A1A] text-white hover:bg-[#FF3B00] hover:border-[#FF3B00]"
                >
                    Browse the Catalog
                </a>
            </div>
        @else
            <div class="mt-10 grid gap-12 lg:grid-cols-12 items-start">
                {{-- Itemized List --}}
                <div class="lg:col-span-8 divide-y divide-[#E8E2DE] border-b border-[#E8E2DE]">
                    @foreach ($items as $entry)
                        @php
                            /** @var \App\Models\Product $product */
                            $product = $entry['product'];
                            $qty = $entry['quantity'];
                        @endphp
                        <div class="py-6 flex gap-5 sm:gap-6 items-start">
                            <a
                                href="{{ route('shop.show', $product->slug) }}"
                                class="shrink-0 flex h-28 w-22 sm:h-32 sm:w-24 items-center justify-center overflow-hidden rounded-sm"
                                style="background: radial-gradient(ellipse 80% 75% at 50% 60%, {{ $product->accent_secondary_hex }} 0%, #F8F6F4 100%);"
                            >
                                <x-drink-visual :product="$product" variant="card" />
                            </a>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="text-xs text-[#5C5552]">
                                            {{ $product->origin_country }} · {{ $product->volume_ml }} ml {{ $product->container_label }}
                                        </p>
                                        <h2 class="mt-1 font-serif text-2xl font-medium leading-tight text-[#1A1A1A]">
                                            <a href="{{ route('shop.show', $product->slug) }}" class="hover:underline underline-offset-4">
                                                {{ $product->name }}
                                            </a>
                                        </h2>
                                        <p class="mt-1 text-xs text-[#5C5552] tabular-nums">
                                            {{ $symbol }}{{ number_format($entry['unit_price'], 2) }} each
                                        </p>
                                    </div>

                                    <p class="text-sm font-semibold tabular-nums text-[#1A1A1A] shrink-0">
                                        {{ $symbol }}{{ number_format($entry['line_total'], 2) }}
                                    </p>
                                </div>

                                <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                                    <form action="{{ route('cart.update', $product->slug) }}" method="POST" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="qty-{{ $product->slug }}" class="sr-only">Quantity for {{ $product->name }}</label>
                                        <div class="inline-flex items-center rounded-full border border-[#D4CCC6] px-1.5 py-1">
                                            <button
                                                type="submit"
                                                name="quantity"
                                                value="{{ $qty - 1 }}"
                                                class="h-7 w-7 rounded-full text-sm hover:bg-[#F5F2EF] transition-colors"
                                                aria-label="Decrease quantity for {{ $product->name }}"
                                            >&minus;</button>
                                            <span id="qty-{{ $product->slug }}" class="w-8 text-center text-xs font-semibold tabular-nums">{{ $qty }}</span>
                                            <button
                                                type="submit"
                                                name="quantity"
                                                value="{{ min($product->stock_quantity, min(24, $qty + 1)) }}"
                                                @disabled($qty >= min($product->stock_quantity, 24))
                                                class="h-7 w-7 rounded-full text-sm hover:bg-[#F5F2EF] transition-colors disabled:opacity-35"
                                                aria-label="Increase quantity for {{ $product->name }}"
                                            >&plus;</button>
                                        </div>
                                        <span class="text-[11px] text-[#5C5552] tabular-nums">{{ $product->stock_quantity }} in stock</span>
                                    </form>

                                    <form action="{{ route('cart.remove', $product->slug) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="text-xs font-medium text-[#5C5552] hover:text-[#991B1B] transition-colors"
                                        >
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Authoritative Server-Computed Summary --}}
                <aside class="lg:col-span-4 rounded-sm border border-[#E8E2DE] bg-[#FAF8F6] p-7">
                    <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Order Summary</h2>

                    @if ($freeDeliveryRemaining > 0)
                        <div class="mt-4">
                            <p class="text-xs text-[#5C5552]">
                                Add <span class="font-semibold text-[#1A1A1A] tabular-nums">{{ $symbol }}{{ number_format($freeDeliveryRemaining, 2) }}</span> more for free delivery.
                            </p>
                            <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#E8E2DE]">
                                <div
                                    class="h-full bg-[#FF3B00]"
                                    style="width: {{ min(100, (int) round(($subtotal / max(1, $freeDeliveryThreshold)) * 100)) }}%;"
                                ></div>
                            </div>
                        </div>
                    @else
                        <p class="mt-4 text-xs font-medium text-[#15803D]">
                            Your order qualifies for free delivery.
                        </p>
                    @endif

                    <dl class="mt-6 space-y-3 border-t border-[#E8E2DE] pt-5 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-[#5C5552]">Subtotal ({{ $itemCount }})</dt>
                            <dd class="font-medium tabular-nums text-[#1A1A1A]">{{ $symbol }}{{ number_format($subtotal, 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[#5C5552]">Delivery</dt>
                            <dd class="font-medium tabular-nums text-[#1A1A1A]">
                                {{ $deliveryFee == 0.0 ? 'Free' : $symbol . number_format($deliveryFee, 2) }}
                            </dd>
                        </div>
                        <div class="flex justify-between border-t border-[#E8E2DE] pt-4 text-base">
                            <dt class="font-semibold text-[#1A1A1A]">Total</dt>
                            <dd class="font-semibold tabular-nums text-[#1A1A1A]">{{ $symbol }}{{ number_format($total, 2) }}</dd>
                        </div>
                    </dl>

                    <a
                        href="{{ route('checkout.index') }}"
                        class="mt-6 flex w-full items-center justify-center rounded-full bg-[#1A1A1A] py-3.5 text-xs font-semibold uppercase tracking-[0.14em] text-white transition-colors hover:bg-[#FF3B00]"
                    >
                        Proceed to Checkout
                    </a>

                    <a
                        href="{{ route('shop.index') }}"
                        class="mt-3 flex w-full items-center justify-center py-2 text-xs font-medium text-[#5C5552] hover:text-[#1A1A1A]"
                    >
                        Continue shopping
                    </a>
                </aside>
            </div>
        @endif
    </section>
@endsection
