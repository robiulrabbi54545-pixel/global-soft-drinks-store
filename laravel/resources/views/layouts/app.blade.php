<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $storeName = config('store.name', 'soif');
        $legalName = config('store.legal_name', 'Global Soft Drinks Store');
        $tagline = config('store.tagline', 'We bottled the world.');
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle !== '' ? "{$pageTitle} — {$legalName}" : "{$legalName} ({$storeName}) — {$tagline}";
        $metaDescription = trim($__env->yieldContent('meta_description', "Discover 25+ iconic and craft soft drinks from around the world. Shop colas, citrus sodas, cream sodas, and botanical refreshments at {$legalName}."));
        $canonicalUrl = trim($__env->yieldContent('canonical', url()->current()));
        $ogImage = trim($__env->yieldContent('og_image', asset('favicon.ico')));
        $faviconPath = config('store.favicon_path');
        $logoPath = config('store.logo_path');
    @endphp

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ $legalName }}">
    @if($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    @if($faviconPath)
        <link rel="icon" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($faviconPath) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('head')

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $legalName,
            'alternateName' => $storeName,
            'url' => url('/'),
            'email' => config('store.support_email'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
</head>
<body class="d-flex flex-column min-vh-100">
    {{-- Top announcement bar --}}
    <div class="bg-soif-ink text-white py-2 small text-center no-print">
        <div class="container">
            <span>Free delivery on orders over {{ config('store.currency.symbol', '₹') }}{{ number_format((float) config('store.shipping.free_delivery_threshold', 999), 0) }} &middot; Cash on Delivery available</span>
        </div>
    </div>

    {{-- Main Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-soif sticky-top no-print py-2">
        <div class="container">
            <a class="brand-wordmark d-flex align-items-center gap-2" href="{{ route('home') }}">
                @if($logoPath)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) }}" alt="{{ $storeName }}" style="height: 36px; width: auto;">
                @else
                    {{ $storeName }}<span class="text-dark">.</span>
                @endif
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-3">
                <a href="{{ route('cart.index') }}" class="btn btn-sm btn-outline-dark position-relative px-3" aria-label="Shopping bag">
                    <i class="bi bi-bag"></i>
                    <span class="d-none d-sm-inline ms-1">Bag</span>
                    @if(($globalCartCount ?? 0) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                            {{ $globalCartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    <div class="dropdown">
                        <button class="btn btn-sm btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            <span class="d-none d-md-inline">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item" href="{{ route('account.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>My Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('account.orders') }}"><i class="bi bi-box-seam me-2"></i>My Orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('account.profile') }}"><i class="bi bi-person-gear me-2"></i>Profile &amp; Addresses</a></li>
                            @if(auth()->user()->isAdmin())
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-primary fw-semibold" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-lock me-2"></i>Admin Panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-dark px-3">Sign In</a>
                @endauth

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('home') ? 'text-primary fw-semibold' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('shop.*') ? 'text-primary fw-semibold' : '' }}" href="{{ route('shop.index') }}">Shop All</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('orders.track') ? 'text-primary fw-semibold' : '' }}" href="{{ route('orders.track') }}">Track Order</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('pages.about') ? 'text-primary fw-semibold' : '' }}" href="{{ route('pages.about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('pages.contact') ? 'text-primary fw-semibold' : '' }}" href="{{ route('pages.contact') }}">Contact</a>
                    </li>
                </ul>

                <form action="{{ route('shop.index') }}" method="GET" class="d-flex me-lg-3 my-2 my-lg-0" role="search">
                    <div class="input-group input-group-sm">
                        <input class="form-control bg-white" type="search" name="q" value="{{ request('q') }}" placeholder="Search drinks..." aria-label="Search drinks">
                        <button class="btn btn-outline-secondary" type="submit" aria-label="Submit search"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="container mt-3 no-print">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('status'))
            <div class="alert alert-info alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i>{{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="site-footer mt-5 pt-5 pb-4 no-print">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4">
                    <div class="brand-wordmark text-white mb-2">{{ $storeName }}<span class="text-primary">.</span></div>
                    <p class="small text-secondary mb-3">{{ $legalName }} — {{ $tagline }} Curated iconic sodas and craft refreshments shipped chilled and protected.</p>
                    <div class="small text-secondary">
                        @if(config('store.support_email'))
                            <div><i class="bi bi-envelope me-2"></i>{{ config('store.support_email') }}</div>
                        @endif
                        @if(config('store.support_phone'))
                            <div class="mt-1"><i class="bi bi-telephone me-2"></i>{{ config('store.support_phone') }}</div>
                        @endif
                        @if(config('store.address'))
                            <div class="mt-1"><i class="bi bi-geo-alt me-2"></i>{{ config('store.address') }}</div>
                        @endif
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-white text-uppercase small fw-bold mb-3">Shop</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('shop.index') }}">All Drinks</a></li>
                        <li><a href="{{ route('shop.index', ['sort' => 'bestsellers']) }}">Best Sellers</a></li>
                        <li><a href="{{ route('shop.index', ['sort' => 'newest']) }}">Latest Arrivals</a></li>
                        <li><a href="{{ route('shop.index', ['on_sale' => 1]) }}">Offers &amp; Sale</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white text-uppercase small fw-bold mb-3">Customer Care</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('orders.track') }}">Track Order</a></li>
                        <li><a href="{{ route('pages.faq') }}">FAQ</a></li>
                        <li><a href="{{ route('pages.contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('pages.about') }}">About Us</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white text-uppercase small fw-bold mb-3">Policies</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('pages.shipping') }}">Shipping Policy</a></li>
                        <li><a href="{{ route('pages.refunds') }}">Refund &amp; Cancellation</a></li>
                        <li><a href="{{ route('pages.privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.terms') }}">Terms &amp; Conditions</a></li>
                    </ul>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small text-secondary gap-2">
                <div>&copy; {{ date('Y') }} {{ $legalName }}. All rights reserved.</div>
                <div>Laravel 13 &middot; Secure Server-Verified Checkout</div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
