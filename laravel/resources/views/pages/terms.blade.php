@extends('layouts.app')

@section('title', 'Terms & Conditions — ' . config('store.name', 'soif'))

@section('content')
    <section class="mx-auto max-w-[760px] px-6 py-20 lg:px-12 lg:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Legal</p>
        <h1 class="mt-3 font-serif text-5xl font-light text-[#1A1A1A]">Terms &amp; Conditions</h1>
        <p class="mt-3 text-xs text-[#5C5552]">Last updated {{ now()->format('F Y') }}</p>

        <div class="mt-10 space-y-8 text-sm leading-relaxed text-[#5C5552]">
            <div>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">Pricing &amp; availability</h2>
                <p class="mt-2">All prices are displayed in {{ config('store.currency.code') }} and verified directly against our database during checkout. Stock quantities are reserved inside atomic database transactions at the moment an order is placed.</p>
            </div>
            <div>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">Orders &amp; cancellations</h2>
                <p class="mt-2">Orders remain cancellable while in pending or confirmed status. Once cancelled, reserved inventory is automatically restored to stock.</p>
            </div>
            <div>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">Ingredients &amp; allergens</h2>
                <p class="mt-2">Ingredients listed on product pages reflect the primary recipe summary for reference. Always inspect the physical bottle or can label upon delivery if you have specific dietary allergies or sensitivities (for example, milk serum in Rivella Red or trace milk in certain cream sodas).</p>
            </div>
            <div>
                <h2 class="font-serif text-2xl font-normal text-[#1A1A1A]">Questions</h2>
                <p class="mt-2">Contact our support inbox at <a href="mailto:{{ config('store.support_email') }}" class="text-[#1A1A1A] underline underline-offset-4">{{ config('store.support_email') }}</a> regarding any order or policy question.</p>
            </div>
        </div>
    </section>
@endsection
