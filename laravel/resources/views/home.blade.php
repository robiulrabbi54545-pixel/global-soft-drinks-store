@extends('layouts.app')

@section('title', config('store.name', 'soif') . ' — Global Craft & Iconic Soft Drinks')
@section('meta_description', 'Discover 25 iconic and craft soft drinks from Japan, Bangladesh, India, Peru, Brazil, Italy, Mexico, Australia, and beyond.')
@section('header_transparent', 'true')

@section('content')
    {{-- =====================================================================
         EDITORIAL HERO — Faithful to accentboissons.com screenshot
         Radial citrus #FF3B00 → warm peach-blush #FBE3D6 → crisp #FFFFFF
    ====================================================================== --}}
    @if ($heroProduct)
        @php
            $heroAccent = $heroProduct->accent_hex ?: '#FF3B00';
            $heroSecondary = $heroProduct->accent_secondary_hex ?: '#FBE3D6';
            $heroWords = explode(' ', strtoupper($heroProduct->name));
            $heroLineOne = $heroWords[0] ?? 'GLOBAL';
            $heroLineTwo = implode(' ', array_slice($heroWords, 1)) ?: 'SODA';
        @endphp

        <section
            class="editorial-hero-canvas min-h-[92svh] flex flex-col justify-between pt-28 pb-12 lg:pt-32 lg:pb-16"
            style="--hero-accent: {{ $heroAccent }}; --hero-secondary: {{ $heroSecondary }};"
        >
            <div class="editorial-hero-content mx-auto w-full max-w-[1380px] flex-1 px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 items-center gap-8 lg:gap-4">
                {{-- Left Zone: Large editorial serif display title + uppercase flavor subtitle --}}
                <div class="lg:col-span-4 order-2 lg:order-1 text-left">
                    <h1 class="font-serif text-[clamp(3.25rem,6.2vw,5.75rem)] font-light uppercase leading-[0.94] tracking-[-0.02em] text-[#FDEEE8]">
                        <span class="block">{{ $heroLineOne }}</span>
                        <span class="block">{{ $heroLineTwo }}</span>
                    </h1>

                    <p class="mt-5 text-[13px] font-bold uppercase tracking-[0.08em] leading-snug text-[#FDEEE8]/95">
                        {{ $heroProduct->flavor_subtitle }}
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-5">
                        <a
                            href="{{ route('shop.show', $heroProduct->slug) }}"
                            class="inline-flex items-center gap-2 rounded-full border border-white/85 px-6 py-2.5 text-[11px] font-semibold uppercase tracking-[0.12em] text-white transition-colors hover:bg-white hover:text-[#1A1A1A] whitespace-nowrap"
                        >
                            View Drink
                        </a>
                        <a
                            href="{{ route('shop.index') }}"
                            class="text-xs font-semibold uppercase tracking-[0.1em] text-white/95 underline underline-offset-4 hover:opacity-75 transition-opacity whitespace-nowrap"
                        >
                            Explore all {{ $totalDrinks }}
                        </a>
                    </div>
                </div>

                {{-- Center Zone: Floating vertical bottle/can centerpiece --}}
                <div class="lg:col-span-4 order-1 lg:order-2 flex items-center justify-center py-4 lg:py-0">
                    <a
                        href="{{ route('shop.show', $heroProduct->slug) }}"
                        class="block focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        aria-label="Inspect {{ $heroProduct->name }}"
                    >
                        <x-drink-visual :product="$heroProduct" variant="hero" />
                    </a>
                </div>

                {{-- Right Zone: Poetic short tagline echoing "On a mis le Sud en bouteille" --}}
                <div class="lg:col-span-4 order-3 lg:pl-10 flex lg:justify-start">
                    <p class="max-w-[260px] text-[clamp(1.25rem,2vw,1.65rem)] font-medium leading-[1.28] tracking-[-0.015em] text-white drop-shadow-[0_1px_12px_rgba(0,0,0,0.08)]">
                        We bottled the <em class="font-serif italic font-normal text-[1.18em]">World</em> in glass &amp; chilled steel.
                    </p>
                </div>
            </div>

            {{-- Bottom-Left Ingredients Micro-Block + Compact Green Origin Seal (switches to #FF3B00 ink on #FBE3D6 blush base) --}}
            <div class="editorial-hero-content mx-auto w-full max-w-[1380px] px-6 lg:px-12 mt-10 lg:mt-4">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                    <div class="flex items-end gap-5 max-w-md">
                        <div>
                            <h2 class="font-sans text-[11px] font-bold uppercase tracking-[0.09em]" style="color: {{ $heroAccent }};">
                                Ingredients
                            </h2>
                            <p class="mt-1.5 text-[11px] leading-[1.48] font-medium" style="color: {{ $heroAccent }};">
                                {{ $heroProduct->ingredients }}
                            </p>
                        </div>

                        <div
                            class="shrink-0 flex flex-col items-center justify-center rounded-[2px] bg-[#00843D] px-2.5 py-2 text-white leading-none"
                            aria-label="Origin {{ $heroProduct->origin_country }}"
                        >
                            <span class="text-[7px] font-semibold uppercase tracking-[0.12em] opacity-90">Origin</span>
                            <span class="mt-0.5 font-serif text-xl font-semibold tracking-tight">{{ $heroProduct->origin_code }}</span>
                            <span class="mt-0.5 text-[6.5px] font-semibold uppercase tracking-[0.08em] opacity-90">{{ $heroProduct->volume_ml }}ml</span>
                        </div>
                    </div>

                    <div class="text-xs font-medium text-[#5C5552] sm:text-right">
                        <span>Now pouring: {{ $heroProduct->name }}</span>
                        <span aria-hidden="true" class="mx-2">·</span>
                        <span class="tabular-nums">{{ $heroProduct->formatted_price }}</span>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         SECTION 2: FEATURED GLOBAL COLLECTION (3-Column Uniform Grid)
    ====================================================================== --}}
    <section class="mx-auto max-w-[1380px] px-6 py-20 lg:px-12 lg:py-28">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between pb-10 border-b border-[#E8E2DE]">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Curated Selection</p>
                <h2 class="mt-2 font-serif text-[clamp(2.2rem,3.6vw,3.1rem)] font-light leading-tight text-[#1A1A1A]">
                    Featured pours from around the globe
                </h2>
            </div>

            <a
                href="{{ route('shop.index') }}"
                class="oval-cta border-[#1A1A1A] text-[#1A1A1A] hover:bg-[#1A1A1A] hover:text-white self-start sm:self-auto"
            >
                Shop All {{ $totalDrinks }}
            </a>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         SECTION 3: EXPLORE BY REGION (Clean Typographic Index)
    ====================================================================== --}}
    <section id="origins" class="border-t border-[#E8E2DE] bg-[#FAF8F6]">
        <div class="mx-auto max-w-[1380px] px-6 py-20 lg:px-12 lg:py-24">
            <div class="grid gap-12 lg:grid-cols-12 items-start">
                <div class="lg:col-span-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Atlas of Fizz</p>
                    <h2 class="mt-2 font-serif text-[clamp(2rem,3.2vw,2.75rem)] font-light leading-tight text-[#1A1A1A]">
                        Browse by region
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-[#5C5552]">
                        From Codd-neck marble sodas in Japan and spicy thunder colas in South Asia to alpine herbs across Europe and cane-sugar citrus in Mexico.
                    </p>
                </div>

                <div class="lg:col-span-8 divide-y divide-[#E8E2DE] border-y border-[#E8E2DE]">
                    @foreach ($regions as $region)
                        <a
                            href="{{ route('shop.index', ['region' => $region->region]) }}"
                            class="group flex items-center justify-between py-5 text-[#1A1A1A] transition-colors hover:text-[#FF3B00]"
                        >
                            <span class="font-serif text-2xl font-light">{{ $region->region }}</span>
                            <span class="flex items-center gap-4 text-xs font-medium text-[#5C5552] group-hover:text-[#FF3B00]">
                                <span class="tabular-nums">{{ $region->drinks_count }} {{ $region->drinks_count === 1 ? 'drink' : 'drinks' }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         SECTION 4: EDITORIAL STORY
    ====================================================================== --}}
    <section class="mx-auto max-w-[1380px] px-6 py-20 lg:px-12 lg:py-28">
        <div class="grid gap-12 lg:grid-cols-12 items-center">
            <div class="lg:col-span-7">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Our Cellar</p>
                <h2 class="mt-3 font-serif text-[clamp(2.25rem,4vw,3.4rem)] font-light leading-[1.08] text-[#1A1A1A]">
                    Every country has a signature bottle worth keeping cold.
                </h2>
                <p class="mt-6 max-w-2xl text-[15px] leading-relaxed text-[#5C5552]">
                    Soft drinks are miniature postcards of local climate, spice, and nostalgia—bitter Sicilian chinotto for warm evenings, crisp Bangladeshi Clemon and bold Mojo, Japanese melon cream sodas, and fiery Australian ginger beer brewed for three days. We gather twenty-five classics under one roof with transparent ingredients and honest pricing.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-6">
                    <a
                        href="{{ route('shop.index') }}"
                        class="oval-cta border-[#1A1A1A] bg-[#1A1A1A] text-white hover:bg-[#FF3B00] hover:border-[#FF3B00]"
                    >
                        Explore the Catalog
                    </a>
                    <a
                        href="{{ route('pages.about') }}"
                        class="text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A] underline underline-offset-4 hover:text-[#FF3B00]"
                    >
                        Read our story
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 grid grid-cols-2 gap-6 border-t lg:border-t-0 lg:border-l border-[#E8E2DE] pt-8 lg:pt-0 lg:pl-12">
                <div>
                    <p class="font-serif text-5xl font-light tabular-nums text-[#1A1A1A]">{{ $totalDrinks }}</p>
                    <p class="mt-1 text-xs text-[#5C5552]">Iconic global drinks</p>
                </div>
                <div>
                    <p class="font-serif text-5xl font-light tabular-nums text-[#1A1A1A]">{{ $regions->count() }}</p>
                    <p class="mt-1 text-xs text-[#5C5552]">World regions</p>
                </div>
                <div>
                    <p class="font-serif text-5xl font-light tabular-nums text-[#1A1A1A]">{{ $categories->count() }}</p>
                    <p class="mt-1 text-xs text-[#5C5552]">Flavor families</p>
                </div>
                <div>
                    <p class="font-serif text-5xl font-light text-[#1A1A1A]">COD</p>
                    <p class="mt-1 text-xs text-[#5C5552]">Cash on Delivery ready</p>
                </div>
            </div>
        </div>
    </section>
@endsection
