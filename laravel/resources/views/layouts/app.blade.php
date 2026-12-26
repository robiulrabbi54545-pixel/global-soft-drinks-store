@php
    $transparent = \Illuminate\Support\Facades\View::hasSection('header_transparent');
    $storeName = strtolower((string) config('store.name', 'soif'));
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('store.name', 'soif') . ' — Global Craft Soft Drinks')</title>
    <meta name="description" content="@yield('meta_description', 'Curated global & iconic soft drinks from 12+ countries — shipped chilled.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-[#1A1A1A] antialiased" x-data="{ mobileNav: false }">

    {{-- Top Navigation Bar — Exact minimalist framing inspired by accentboissons.com --}}
    <header class="{{ $transparent ? 'absolute inset-x-0 top-0 z-30 text-white' : 'sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-[#E8E2DE] text-[#1A1A1A]' }}">
        <div class="mx-auto flex max-w-[1380px] items-center justify-between gap-8 px-6 py-5 lg:px-12">
            {{-- Zone 1: Single lowercase serif brand wordmark --}}
            <a
                href="{{ route('home') }}"
                class="font-serif text-[2rem] font-medium leading-none tracking-[-0.04em] whitespace-nowrap shrink-0 focus-visible:outline-2 focus-visible:outline-offset-4 {{ $transparent ? 'focus-visible:outline-white' : 'focus-visible:outline-[#1A1A1A]' }}"
            >
                {{ $storeName }}
            </a>

            {{-- Zone 2: Minimalist single-line text nav (4 concise links) --}}
            <nav aria-label="Primary" class="hidden md:flex items-center gap-8 text-[13px] font-medium tracking-[0.02em]">
                <a href="{{ route('shop.index') }}" class="whitespace-nowrap shrink-0 hover:opacity-70 transition-opacity">Shop</a>
                <a href="{{ route('shop.index', ['sort' => 'featured']) }}#origins" class="whitespace-nowrap shrink-0 hover:opacity-70 transition-opacity">Origins</a>
                <a href="{{ route('orders.track') }}" class="whitespace-nowrap shrink-0 hover:opacity-70 transition-opacity">Track Order</a>
                <a href="{{ route('pages.about') }}" class="whitespace-nowrap shrink-0 hover:opacity-70 transition-opacity">About</a>
            </nav>

            {{-- Zone 3: Single signature oval outlined pill action --}}
            <div class="flex items-center gap-4 shrink-0">
                <a
                    href="{{ route('cart.index') }}"
                    class="oval-cta {{ $transparent ? 'border-white/85 text-white hover:bg-white hover:text-[#1A1A1A]' : 'border-[#1A1A1A] text-[#1A1A1A] hover:bg-[#1A1A1A] hover:text-white' }}"
                    aria-label="Open bag with {{ $cartCount }} items"
                >
                    <span>Order Now</span>
                    @if ($cartCount > 0)
                        <span class="tabular-nums opacity-85">({{ $cartCount }})</span>
                    @endif
                </a>

                <button
                    type="button"
                    @click="mobileNav = !mobileNav"
                    class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-full border {{ $transparent ? 'border-white/70 text-white' : 'border-[#1A1A1A]/30 text-[#1A1A1A]' }}"
                    :aria-expanded="mobileNav.toString()"
                    aria-label="Toggle navigation menu"
                >
                    <svg x-show="!mobileNav" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 17h16"/>
                    </svg>
                    <svg x-show="mobileNav" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Drawer --}}
        <div
            x-show="mobileNav"
            x-cloak
            x-transition.opacity.duration.150ms
            class="md:hidden border-t {{ $transparent ? 'border-white/20 bg-[#1A1A1A]/95 text-white backdrop-blur' : 'border-[#E8E2DE] bg-white text-[#1A1A1A]' }}"
        >
            <nav aria-label="Mobile" class="flex flex-col gap-1 px-6 py-4 text-sm font-medium">
                <a href="{{ route('shop.index') }}" class="py-2.5 border-b border-current/10">Shop All Drinks</a>
                <a href="{{ route('orders.track') }}" class="py-2.5 border-b border-current/10">Track Order</a>
                <a href="{{ route('pages.about') }}" class="py-2.5 border-b border-current/10">About</a>
                <a href="{{ route('pages.faq') }}" class="py-2.5 border-b border-current/10">FAQ</a>
                <a href="{{ route('pages.contact') }}" class="py-2.5 border-b border-current/10">Contact</a>
                @auth
                    <a href="{{ route('auth.orders') }}" class="py-2.5 border-b border-current/10">My Orders</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="py-2.5">Admin Panel</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="py-2.5">Sign In</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Flash Feedback Banner --}}
    @if (session('success') || session('error'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 4500)"
            role="status"
            class="fixed bottom-6 right-6 z-50 max-w-sm rounded-sm border px-5 py-3.5 text-sm shadow-lg {{ session('error') ? 'border-[#991B1B]/20 bg-[#FEF2F2] text-[#991B1B]' : 'border-[#1A1A1A]/15 bg-[#1A1A1A] text-white' }}"
        >
            <div class="flex items-start justify-between gap-4">
                <span>{{ session('error') ?? session('success') }}</span>
                <button type="button" @click="show = false" class="opacity-70 hover:opacity-100 text-xs" aria-label="Dismiss notice">Close</button>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Minimalist Editorial Footer (no fabricated addresses/phone numbers) --}}
    <footer class="border-t border-[#E8E2DE] bg-white">
        <div class="mx-auto max-w-[1380px] px-6 py-16 lg:px-12">
            <div class="grid gap-12 md:grid-cols-12">
                <div class="md:col-span-5">
                    <a href="{{ route('home') }}" class="font-serif text-[2.25rem] font-medium leading-none tracking-[-0.04em] text-[#1A1A1A]">
                        {{ $storeName }}
                    </a>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-[#5C5552]">
                        A single-vendor specialty cellar dedicated to iconic regional sodas—sourced from Japan, South Asia, Latin America, Europe, Australia, and North America.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Shop</h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#5C5552]">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-[#1A1A1A] transition-colors">All 25 Drinks</a></li>
                        <li><a href="{{ route('shop.index', ['region' => 'East Asia']) }}" class="hover:text-[#1A1A1A] transition-colors">East Asia</a></li>
                        <li><a href="{{ route('shop.index', ['region' => 'South Asia']) }}" class="hover:text-[#1A1A1A] transition-colors">South Asia</a></li>
                        <li><a href="{{ route('shop.index', ['region' => 'Europe']) }}" class="hover:text-[#1A1A1A] transition-colors">Europe</a></li>
                        <li><a href="{{ route('shop.index', ['region' => 'Americas']) }}" class="hover:text-[#1A1A1A] transition-colors">Americas</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Information</h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#5C5552]">
                        <li><a href="{{ route('orders.track') }}" class="hover:text-[#1A1A1A] transition-colors">Track Order</a></li>
                        <li><a href="{{ route('pages.about') }}" class="hover:text-[#1A1A1A] transition-colors">About Us</a></li>
                        <li><a href="{{ route('pages.faq') }}" class="hover:text-[#1A1A1A] transition-colors">FAQ</a></li>
                        <li><a href="{{ route('pages.contact') }}" class="hover:text-[#1A1A1A] transition-colors">Contact Us</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Account &amp; Legal</h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#5C5552]">
                        @auth
                            <li><a href="{{ route('auth.orders') }}" class="hover:text-[#1A1A1A] transition-colors">My Orders</a></li>
                            @if (auth()->user()->isAdmin())
                                <li><a href="{{ route('admin.dashboard') }}" class="hover:text-[#1A1A1A] transition-colors">Admin Panel</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-[#1A1A1A] transition-colors">Sign In</a></li>
                        @endauth
                        <li><a href="{{ route('pages.privacy') }}" class="hover:text-[#1A1A1A] transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.terms') }}" class="hover:text-[#1A1A1A] transition-colors">Terms &amp; Conditions</a></li>
                        <li><a href="mailto:{{ config('store.support_email') }}" class="hover:text-[#1A1A1A] transition-colors">{{ config('store.support_email') }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-14 pt-6 border-t border-[#E8E2DE] flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between text-xs text-[#5C5552]">
                <p>&copy; {{ now()->year }} {{ ucfirst($storeName) }}. All rights reserved.</p>
                <p>Cash on Delivery available · Free shipping over {{ config('store.currency.symbol') }}{{ number_format((float) config('store.shipping.free_delivery_threshold'), 2) }}</p>
            </div>
        </div>
    </footer>
</body>
</html>
