@extends('layouts.app')

@section('title', 'Privacy Policy — ' . config('store.name', 'soif'))

@section('content')
    <section class="mx-auto max-w-[760px] px-6 py-20 lg:px-12 lg:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Legal</p>
        <h1 class="mt-3 font-serif text-5xl font-light text-[#1A1A1A]">Privacy Policy</h1>
        <p class="mt-3 text-xs text-[#5C5552]">Last updated {{ now()->format('F Y') }}</p>

        <div class="mt-10 space-y-8 text-sm leading-relaxed text-[#5C5552]">
            <div>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">Information we collect</h2>
                <p class="mt-2">When you place an order, create an account, or submit a contact inquiry, we collect only the details needed to fulfill and support your request: name, email address, phone number, and delivery address.</p>
            </div>
            <div>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">How we use your data</h2>
                <p class="mt-2">Your details are used strictly to process orders, calculate delivery fees, provide order tracking verification, and reply to support messages. We never sell personal data to third parties.</p>
            </div>
            <div>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">Security &amp; sessions</h2>
                <p class="mt-2">Passwords are stored exclusively using strong one-way hashing, forms are protected by CSRF verification, and cart/session cookies are managed securely through Laravel.</p>
            </div>
            <div>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">Data requests</h2>
                <p class="mt-2">To update or delete your personal information, email <a href="mailto:{{ config('store.support_email') }}" class="text-[#1A1A1A] underline underline-offset-4">{{ config('store.support_email') }}</a>.</p>
            </div>
        </div>
    </section>
@endsection
