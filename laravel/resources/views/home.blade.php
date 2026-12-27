@extends('layouts.app')

@section('title', 'Global Craft & Iconic Soft Drinks')
@section('meta_description', 'Discover iconic and craft soft drinks from Japan, Bangladesh, India, Peru, Brazil, Italy, Mexico, Australia, and beyond.')

@section('content')
@php
    $heroProduct = $featuredProducts->first() ?? $bestSellers->first() ?? $latestProducts->first();
    $heroAccent = $heroProduct?->accent_hex ?: '#FF3B00';
    $heroSecondary = $heroProduct?->accent_secondary_hex ?: '#FBE3D6';
    $heroWords = $heroProduct ? explode(' ', strtoupper($heroProduct->name)) : ['GLOBAL', 'SODA'];
    $heroLineOne = $heroWords[0] ?? 'GLOBAL';
    $heroLineTwo = implode(' ', array_slice($heroWords, 1)) ?: 'SODA';
@endphp

{{-- =====================================================================
     EDITORIAL HERO — Bootstrap 5.3 + Atmospheric Citrus Canvas
====================================================================== --}}
@if ($heroProduct)
    <section
        class="editorial-hero-canvas py-5"
        style="--hero-accent: {{ $heroAccent }}; --hero-secondary: {{ $heroSecondary }}; min-height: 78vh; display: flex; flex-direction: column; justify-content: space-between;"
    >
        <div class="container editorial-hero-content my-auto py-4 py-lg-5">
            <div class="row align-items-center g-4 g-lg-5">
                {{-- Left Zone: Display Title & CTA --}}
                <div class="col-lg-4 order-2 order-lg-1">
                    <p class="small text-uppercase fw-bold text-white text-opacity-75 tracking-editorial mb-2">
                        Now Pouring &middot; {{ $heroProduct->origin_country }}
                    </p>
                    <h1 class="editorial-display-title text-uppercase mb-3" style="color: #FDEEE8;">
                        <span class="d-block">{{ $heroLineOne }}</span>
                        <span class="d-block">{{ $heroLineTwo }}</span>
                    </h1>
                    <p class="small fw-bold text-uppercase mb-4" style="color: rgba(253, 238, 232, 0.95); letter-spacing: 0.08em;">
                        {{ $heroProduct->flavor_subtitle }}
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="{{ route('shop.show', $heroProduct->slug) }}" class="btn btn-outline-light rounded-pill px-4 py-2 small fw-semibold text-uppercase tracking-editorial">
                            View Drink
                        </a>
                        <a href="{{ route('shop.index') }}" class="text-white small fw-semibold text-uppercase text-decoration-underline tracking-editorial">
                            Explore all {{ $totalDrinks }}
                        </a>
                    </div>
                </div>

                {{-- Center Zone: Bottle/Can Visual --}}
                <div class="col-lg-4 order-1 order-lg-2 text-center">
                    <a href="{{ route('shop.show', $heroProduct->slug) }}" class="d-inline-block text-decoration-none" aria-label="Inspect {{ $heroProduct->name }}">
                        <x-drink-visual :product="$heroProduct" variant="hero" />
                    </a>
                </div>

                {{-- Right Zone: Editorial Tagline --}}
                <div class="col-lg-4 order-3 ps-lg-4">
                    <p class="fs-4 fw-medium text-white mb-0" style="max-width: 280px; line-height: 1.32;">
                        We bottled the <em class="font-serif fst-italic fw-normal fs-3">World</em> in glass &amp; chilled steel.
                    </p>
                </div>
            </div>
        </div>

        {{-- Bottom Ingredients & Origin Seal --}}
        <div class="container editorial-hero-content pt-3">
            <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3">
                <div class="d-flex align-items-end gap-3" style="max-width: 480px;">
                    <div>
                        <div class="small fw-bold text-uppercase" style="color: {{ $heroAccent }}; letter-spacing: 0.09em;">Ingredients</div>
                        <p class="small mb-0 mt-1 fw-medium" style="color: {{ $heroAccent }}; font-size: 0.78rem;">
                            {{ $heroProduct->ingredients }}
                        </p>
                    </div>
                    <div class="origin-seal flex-shrink-0" aria-label="Origin {{ $heroProduct->origin_country }}">
                        <div class="text-uppercase fw-semibold" style="font-size: 0.5rem; letter-spacing: 0.12em;">Origin</div>
                        <div class="font-serif fs-5 fw-bold my-1">{{ $heroProduct->origin_code }}</div>
                        <div class="text-uppercase fw-semibold" style="font-size: 0.48rem;">{{ $heroProduct->volume_ml }}ml</div>
                    </div>
                </div>
                <div class="small fw-medium text-dark text-opacity-75 text-sm-end tabular-figures">
                    <span>{{ $heroProduct->name }}</span>
                    <span class="mx-2">&middot;</span>
                    <span>{{ $heroProduct->formatted_effective_price }}</span>
                </div>
            </div>
        </div>
    </section>
@else
    <section class="container py-5">
        <div class="hero-editorial p-4 p-md-5 text-center">
            <h1 class="hero-display mb-3">{{ config('store.tagline', 'We bottled the world.') }}</h1>
            <p class="text-muted mb-4">Curated iconic sodas and craft refreshments from around the globe.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-soif rounded-pill px-5 py-2">Explore the Shop</a>
        </div>
    </section>
@endif

{{-- =====================================================================
     VALUE STRIP
====================================================================== --}}
<section class="container py-5">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="benefit-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                <i class="bi bi-globe2 fs-3 text-soif"></i>
                <div>
                    <div class="fw-bold small">{{ $totalCountries }} Countries</div>
                    <div class="text-muted small">Authentic origins</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="benefit-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                <i class="bi bi-cup-straw fs-3 text-soif"></i>
                <div>
                    <div class="fw-bold small">{{ $totalDrinks }} Drinks</div>
                    <div class="text-muted small">Curated cellar</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="benefit-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                <i class="bi bi-truck fs-3 text-soif"></i>
                <div>
                    <div class="fw-bold small">Free Over {{ config('store.currency.symbol', '₹') }}{{ number_format((float) config('store.shipping.free_delivery_threshold', 999), 0) }}</div>
                    <div class="text-muted small">Protective sleeves</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="benefit-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                <i class="bi bi-shield-check fs-3 text-soif"></i>
                <div>
                    <div class="fw-bold small">COD &amp; Online</div>
                    <div class="text-muted small">Server-verified total</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     FEATURED COLLECTION
====================================================================== --}}
@if ($featuredProducts->isNotEmpty())
    <section class="container py-5">
        <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 pb-4 mb-4 border-bottom">
            <div>
                <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-1">Curated Selection</p>
                <h2 class="editorial-section-title mb-0">Featured pours from around the globe</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="oval-cta text-dark">
                Shop All {{ $totalDrinks }}
            </a>
        </div>

        <div class="row g-4">
            @foreach ($featuredProducts as $product)
                <div class="col-12 col-sm-6 col-lg-3">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </section>
@endif

{{-- =====================================================================
     CATEGORIES INDEX
====================================================================== --}}
@if ($categories->isNotEmpty())
    <section id="origins" class="bg-white border-top border-bottom py-5 my-4">
        <div class="container py-4">
            <div class="row g-5 align-items-start">
                <div class="col-lg-4">
                    <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-1">Atlas of Fizz</p>
                    <h2 class="editorial-section-title mb-3">Browse by flavor family</h2>
                    <p class="text-muted small mb-0">
                        From Codd-neck marble sodas in Japan and spicy thunder colas in South Asia to alpine herbs across Europe and cane-sugar citrus in Mexico.
                    </p>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        @foreach ($categories as $category)
                            <div class="col-sm-6">
                                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="category-tile d-flex align-items-center justify-content-between p-4 h-100">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="rounded-circle d-inline-block flex-shrink-0" style="width: 10px; height: 10px; background-color: {{ $category->accent_hex ?: '#FF3B00' }};"></span>
                                            <span class="font-serif fs-4 fw-semibold">{{ $category->name }}</span>
                                        </div>
                                        <div class="small text-muted tabular-figures">{{ $category->active_products_count }} {{ $category->active_products_count === 1 ? 'drink' : 'drinks' }}</div>
                                    </div>
                                    <i class="bi bi-arrow-right text-muted"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

{{-- =====================================================================
     BEST SELLERS
====================================================================== --}}
@if ($bestSellers->isNotEmpty())
    <section class="container py-5">
        <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 pb-4 mb-4 border-bottom">
            <div>
                <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-1">Crowd Favorites</p>
                <h2 class="editorial-section-title mb-0">Best sellers</h2>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'bestsellers']) }}" class="small fw-semibold text-uppercase text-decoration-none text-dark tracking-editorial">
                View all <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach ($bestSellers as $product)
                <div class="col-12 col-sm-6 col-lg-3">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </section>
@endif

{{-- =====================================================================
     LATEST ARRIVALS
====================================================================== --}}
@if ($latestProducts->isNotEmpty())
    <section class="container py-5">
        <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 pb-4 mb-4 border-bottom">
            <div>
                <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-1">Freshly Chilled</p>
                <h2 class="editorial-section-title mb-0">Latest arrivals</h2>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'newest']) }}" class="small fw-semibold text-uppercase text-decoration-none text-dark tracking-editorial">
                See newest <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach ($latestProducts as $product)
                <div class="col-12 col-sm-6 col-lg-3">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </section>
@endif

{{-- =====================================================================
     EDITORIAL STORY & PROMO BAND
====================================================================== --}}
<section class="container py-5">
    <div class="promo-band p-4 p-md-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-2">Our Cellar</p>
                <h2 class="editorial-section-title text-white mb-3">
                    Every country has a signature bottle worth keeping cold.
                </h2>
                <p class="text-white text-opacity-75 mb-4" style="max-width: 600px;">
                    Soft drinks are miniature postcards of local climate, spice, and nostalgia—bitter Sicilian chinotto for warm evenings, crisp Bangladeshi Clemon and bold Mojo, Japanese melon cream sodas, and fiery Australian ginger beer brewed for three days.
                </p>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="{{ route('shop.index') }}" class="btn btn-soif rounded-pill px-4 py-2">Explore the Catalog</a>
                    <a href="{{ route('pages.about') }}" class="btn btn-outline-light rounded-pill px-4 py-2">Read Our Story</a>
                </div>
            </div>
            <div class="col-lg-5 border-top border-secondary border-opacity-25 pt-4 pt-lg-0 ps-lg-5 promo-stats-col">
                <div class="row g-4">
                    <div class="col-6">
                        <div class="display-5 font-serif text-white tabular-figures">{{ $totalDrinks }}</div>
                        <div class="small text-white text-opacity-50">Iconic global drinks</div>
                    </div>
                    <div class="col-6">
                        <div class="display-5 font-serif text-white tabular-figures">{{ $totalCountries }}</div>
                        <div class="small text-white text-opacity-50">Origin countries</div>
                    </div>
                    <div class="col-6">
                        <div class="display-5 font-serif text-white tabular-figures">{{ $categories->count() }}</div>
                        <div class="small text-white text-opacity-50">Flavor families</div>
                    </div>
                    <div class="col-6">
                        <div class="display-5 font-serif text-white">COD</div>
                        <div class="small text-white text-opacity-50">Cash on Delivery ready</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
