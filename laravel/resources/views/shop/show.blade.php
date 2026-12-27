@extends('layouts.app')

@section('title', $product->name . ' (' . $product->origin_country . ')')
@section('meta_description', $product->description)
@section('og_type', 'product')
@if ($product->image_url)
    @section('og_image', $product->image_url)
@endif

@section('content')
@php
    $words = explode(' ', strtoupper($product->name));
    $lineOne = $words[0] ?? strtoupper($product->name);
    $lineTwo = implode(' ', array_slice($words, 1));
    $maxQty = max(1, min(24, (int) $product->stock_quantity));
@endphp

{{-- Dynamic Flavor-Themed Hero Canvas --}}
<section
    class="editorial-hero-canvas py-5"
    style="--hero-accent: {{ $product->accent_hex ?: '#FF3B00' }}; --hero-secondary: {{ $product->accent_secondary_hex ?: '#FBE3D6' }};"
>
    <div class="container editorial-hero-content py-3 py-lg-5">
        <div class="row align-items-center g-4 g-lg-5">
            {{-- Left Column: Breadcrumb + Title + Subtitle --}}
            <div class="col-lg-4 order-2 order-lg-1">
                <a href="{{ route('shop.index') }}" class="d-inline-flex align-items-center gap-2 small fw-semibold text-white text-decoration-none mb-4">
                    <i class="bi bi-arrow-left"></i>Back to Shop
                </a>

                <h1 class="editorial-display-title text-uppercase mb-3" style="color: #FDEEE8;">
                    <span class="d-block">{{ $lineOne }}</span>
                    @if ($lineTwo !== '')
                        <span class="d-block">{{ $lineTwo }}</span>
                    @endif
                </h1>

                <p class="small fw-bold text-uppercase text-white mb-3" style="letter-spacing: 0.1em;">
                    {{ $product->flavor_subtitle }}
                </p>

                <p class="small text-white text-opacity-75 mb-0">
                    {{ $product->origin_country }} &middot; {{ $product->region }} &middot; {{ $product->volume_ml }} ml {{ $product->container_label }}
                </p>
            </div>

            {{-- Center Column: Main Visual + Gallery Thumbnails --}}
            <div class="col-lg-4 order-1 order-lg-2 text-center">
                <x-drink-visual :product="$product" variant="hero" />

                @if ($product->images->count() > 1)
                    <div class="d-flex justify-content-center flex-wrap gap-2 mt-3">
                        @foreach ($product->images as $img)
                            <button
                                type="button"
                                data-gallery-src="{{ $img->image_url }}"
                                class="btn p-1 bg-white rounded border {{ $loop->first ? 'border-primary border-2' : '' }}"
                                aria-label="Show image {{ $loop->iteration }} for {{ $product->name }}"
                            >
                                <img src="{{ $img->image_url }}" alt="{{ $img->alt_text ?: $product->name }}" style="width: 48px; height: 48px; object-fit: contain;">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right Column: Purchase Module --}}
            <div class="col-lg-4 order-3">
                <div class="card border-0 shadow-lg rounded-4 bg-white p-4 p-lg-5">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">{{ $product->category?->name }}</span>
                        @if ($product->sku)
                            <span class="small font-monospace text-muted">{{ $product->sku }}</span>
                        @endif
                    </div>

                    <div class="d-flex align-items-baseline justify-content-between gap-3 mb-3">
                        <div>
                            <span class="font-serif display-6 fw-bold tabular-figures">{{ $product->formatted_effective_price }}</span>
                            @if ($product->is_on_sale)
                                <span class="price-strike ms-2">{{ $product->formatted_price }}</span>
                            @endif
                        </div>

                        @if ($product->stock_quantity <= 0)
                            <span class="badge status-badge bg-danger-subtle text-danger border border-danger-subtle">Out of stock</span>
                        @elseif ($product->isLowStock())
                            <span class="badge status-badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">{{ $product->stock_quantity }} left</span>
                        @else
                            <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">In stock ({{ $product->stock_quantity }})</span>
                        @endif
                    </div>

                    <p class="small text-muted fst-italic mb-4">“{{ $product->short_tagline }}”</p>

                    <form action="{{ route('cart.add', $product->slug) }}" method="POST">
                        @csrf
                        <div class="d-flex align-items-center justify-content-between border rounded-pill px-2 py-1 mb-3" data-qty-control>
                            <button type="button" data-qty-step="-1" class="btn btn-sm btn-light rounded-circle" style="width: 34px; height: 34px;" aria-label="Decrease quantity">&minus;</button>
                            <input
                                type="number"
                                name="quantity"
                                value="1"
                                min="1"
                                max="{{ $maxQty }}"
                                class="form-control border-0 bg-transparent text-center fw-semibold tabular-figures shadow-none"
                                style="width: 72px;"
                                aria-label="Quantity"
                            >
                            <button type="button" data-qty-step="1" class="btn btn-sm btn-light rounded-circle" style="width: 34px; height: 34px;" aria-label="Increase quantity">&plus;</button>
                        </div>

                        <button
                            type="submit"
                            @disabled($product->stock_quantity <= 0)
                            class="btn w-100 rounded-pill py-2 fw-semibold text-uppercase tracking-editorial text-white"
                            style="background-color: {{ $product->accent_hex ?: '#FF3B00' }};"
                        >
                            {{ $product->stock_quantity <= 0 ? 'Currently Sold Out' : 'Add to Bag' }}
                        </button>
                    </form>

                    <p class="text-center text-muted mb-0 mt-3" style="font-size: 0.78rem;">
                        Cash on Delivery available &middot; Free delivery over {{ config('store.currency.symbol', '₹') }}{{ number_format((float) config('store.shipping.free_delivery_threshold', 999), 0) }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Tasting Ledger & Ingredients --}}
<section class="container py-5">
    <div class="row g-5">
        <div class="col-lg-7">
            <p class="small text-uppercase fw-bold tracking-editorial mb-1" style="color: {{ $product->accent_hex ?: '#FF3B00' }};">Tasting Note</p>
            <h2 class="editorial-section-title mb-3">About {{ $product->name }}</h2>
            <p class="text-muted mb-4">{{ $product->description }}</p>

            <div class="pt-4 border-top">
                <h3 class="small text-uppercase fw-bold tracking-editorial mb-2">Ingredients</h3>
                <p class="small text-muted mb-0">{{ $product->ingredients }}</p>
            </div>
        </div>

        <div class="col-lg-5 ps-lg-5 specs-col">
            <h3 class="small text-uppercase fw-bold tracking-editorial mb-3">Bottle Specifications</h3>
            <dl class="row small mb-0 border-top">
                <dt class="col-5 py-3 border-bottom text-muted fw-normal">Origin</dt>
                <dd class="col-7 py-3 border-bottom fw-semibold text-end mb-0">{{ $product->origin_country }}</dd>

                <dt class="col-5 py-3 border-bottom text-muted fw-normal">Region</dt>
                <dd class="col-7 py-3 border-bottom fw-semibold text-end mb-0">{{ $product->region }}</dd>

                <dt class="col-5 py-3 border-bottom text-muted fw-normal">Category</dt>
                <dd class="col-7 py-3 border-bottom fw-semibold text-end mb-0">{{ $product->category?->name }}</dd>

                <dt class="col-5 py-3 border-bottom text-muted fw-normal">Volume</dt>
                <dd class="col-7 py-3 border-bottom fw-semibold text-end tabular-figures mb-0">{{ $product->volume_ml }} ml</dd>

                <dt class="col-5 py-3 border-bottom text-muted fw-normal">Format</dt>
                <dd class="col-7 py-3 border-bottom fw-semibold text-end mb-0">{{ $product->container_label }}</dd>

                <dt class="col-5 py-3 border-bottom text-muted fw-normal">Notes</dt>
                <dd class="col-7 py-3 border-bottom fw-semibold text-end mb-0">{{ implode(' · ', $product->flavor_notes_array) }}</dd>
            </dl>
        </div>
    </div>
</section>

{{-- Related Drinks --}}
@if (isset($related) && $related->isNotEmpty())
    <section class="bg-white border-top py-5">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 pb-3 mb-4 border-bottom">
                <h2 class="font-serif fs-2 mb-0">You might also like</h2>
                <a href="{{ route('shop.index') }}" class="small fw-semibold text-uppercase text-decoration-none text-dark tracking-editorial">View all</a>
            </div>
            <div class="row g-4">
                @foreach ($related as $relatedItem)
                    <div class="col-12 col-sm-6 col-lg-3">
                        <x-product-card :product="$relatedItem" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
