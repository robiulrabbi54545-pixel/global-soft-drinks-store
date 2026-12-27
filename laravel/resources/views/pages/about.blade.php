@extends('layouts.app')

@section('title', 'About Us')
@section('meta_description', 'How we curate iconic global craft and heritage soft drinks under one roof.')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-2">Our Story</p>
            <h1 class="hero-display mb-4" style="font-size: clamp(2.5rem, 5vw, 4.25rem);">
                Bottled nostalgia from around the world.
            </h1>

            <div class="text-muted mb-5" style="max-width: 720px; line-height: 1.75;">
                <p>
                    {{ ucfirst(config('store.name', 'soif')) }} began with a simple curiosity: why are the most memorable drinks in the world rarely on the same shelf? A spicy bottle of Thums Up in India, crisp Clemon and Mojo from Bangladesh, marble-sealed Ramune in Japan, bittersweet Italian chinotto, fiery Australian ginger beer, and alpine Almdudler each carry a distinct sense of place.
                </p>
                <p class="mb-0">
                    We built this single-vendor specialty store to bring iconic soft drinks together with clear origin labels, transparent ingredient lists, chilled-delivery care, and straightforward Cash on Delivery and online ordering.
                </p>
            </div>

            <div class="row g-4 border-top pt-4 mb-5">
                <div class="col-md-4">
                    <div class="card border rounded-4 bg-white p-4 h-100">
                        <i class="bi bi-geo-alt fs-3 text-soif mb-2"></i>
                        <h2 class="h4 font-serif fw-bold">Authentic Origins</h2>
                        <p class="small text-muted mb-0">Every product page notes the exact origin country, format, volume in milliliters, and tasting profile.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border rounded-4 bg-white p-4 h-100">
                        <i class="bi bi-shield-check fs-3 text-soif mb-2"></i>
                        <h2 class="h4 font-serif fw-bold">Transparent Pricing</h2>
                        <p class="small text-muted mb-0">All cart subtotals, coupons, shipping fees, and order totals are calculated strictly on our server at checkout.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border rounded-4 bg-white p-4 h-100">
                        <i class="bi bi-box-seam fs-3 text-soif mb-2"></i>
                        <h2 class="h4 font-serif fw-bold">Packed for Fizz</h2>
                        <p class="small text-muted mb-0">Glass bottles and aluminum cans are cushioned upright to protect carbonation from doorstep to glass.</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('shop.index') }}" class="oval-cta text-dark">Explore the Drinks</a>
        </div>
    </div>
</section>
@endsection
