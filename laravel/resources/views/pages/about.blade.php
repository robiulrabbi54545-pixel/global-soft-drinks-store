@extends('layouts.app')

@section('title', 'About Us — ' . config('store.name', 'soif'))
@section('meta_description', 'How we curate twenty-five iconic global craft and heritage soft drinks under one roof.')

@section('content')
    <section class="mx-auto max-w-[1040px] px-6 py-20 lg:px-12 lg:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Our Story</p>
        <h1 class="mt-3 font-serif text-[clamp(2.75rem,5vw,4.5rem)] font-light leading-[1.02] text-[#1A1A1A]">
            Bottled nostalgia from twelve countries.
        </h1>

        <div class="mt-10 space-y-6 text-[15px] leading-relaxed text-[#5C5552] max-w-2xl">
            <p>
                {{ ucfirst(config('store.name', 'soif')) }} began with a simple curiosity: why are the most memorable drinks in the world rarely on the same shelf? A spicy bottle of Thums Up in India, crisp Clemon and Mojo from Bangladesh, marble-sealed Ramune in Japan, bittersweet Italian chinotto, fiery Australian ginger beer, and alpine Almdudler each carry a distinct sense of place.
            </p>
            <p>
                We built this single-vendor specialty store to bring twenty-five iconic soft drinks together with clear origin labels, transparent ingredient lists, chilled-delivery care, and straightforward Cash on Delivery ordering.
            </p>
        </div>

        <div class="mt-16 grid gap-10 border-t border-[#E8E2DE] pt-12 md:grid-cols-3">
            <div>
                <h2 class="font-serif text-2xl font-light text-[#1A1A1A]">Authentic Origins</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#5C5552]">Every product page notes the exact origin country, format, volume in milliliters, and tasting profile.</p>
            </div>
            <div>
                <h2 class="font-serif text-2xl font-light text-[#1A1A1A]">Transparent Pricing</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#5C5552]">All cart subtotals, shipping fees, and order totals are calculated strictly on our server at checkout.</p>
            </div>
            <div>
                <h2 class="font-serif text-2xl font-light text-[#1A1A1A]">Packed for Fizz</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#5C5552]">Glass bottles and aluminum cans are cushioned upright to protect carbonation from doorstep to glass.</p>
            </div>
        </div>

        <div class="mt-14">
            <a href="{{ route('shop.index') }}" class="oval-cta border-[#1A1A1A] text-[#1A1A1A] hover:bg-[#1A1A1A] hover:text-white">
                Explore the 25 Drinks
            </a>
        </div>
    </section>
@endsection
