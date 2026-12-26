@extends('layouts.app')

@section('title', 'FAQ — ' . config('store.name', 'soif'))
@section('meta_description', 'Answers about shipping, Cash on Delivery, glass bottle packaging, and order tracking.')

@section('content')
    @php
        $faqs = [
            [
                'question' => 'How do shipping fees work?',
                'answer' => 'A flat delivery fee of ' . config('store.currency.symbol') . number_format((float) config('store.shipping.delivery_fee'), 2) . ' applies to standard orders. Orders reaching ' . config('store.currency.symbol') . number_format((float) config('store.shipping.free_delivery_threshold'), 2) . ' or more qualify for free delivery automatically.',
            ],
            [
                'question' => 'Which payment methods do you accept?',
                'answer' => 'We currently support Cash on Delivery (COD) so you pay securely upon arrival. Our checkout service is structured for additional payment gateways to be added cleanly as your store expands.',
            ],
            [
                'question' => 'How are glass bottles protected in transit?',
                'answer' => 'Glass bottles such as Ramune, Jarritos, Chinotto, Almdudler, Thums Up, and Bundaberg Ginger Beer are cushioned individually to prevent breakage and preserve carbonation.',
            ],
            [
                'question' => 'Can I track my order after checkout?',
                'answer' => 'Yes. Every order receives a unique tracking number (e.g., SODA-2026-XXXXXX) on the confirmation screen so you can inspect live fulfillment status anytime using your order number and email address.',
            ],
            [
                'question' => 'How should I store specialty sodas before serving?',
                'answer' => 'Keep bottles and cans upright in a cool, dark place away from direct sunlight. Chill for at least two hours before serving; for Bundaberg Ginger Beer, gently invert once to suspend natural ginger cloud.',
            ],
        ];
    @endphp

    <section class="mx-auto max-w-[820px] px-6 py-20 lg:px-12 lg:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Help</p>
        <h1 class="mt-3 font-serif text-[clamp(2.5rem,4.5vw,3.75rem)] font-light leading-tight text-[#1A1A1A]">
            Frequently asked questions
        </h1>

        <div class="mt-12 divide-y divide-[#E8E2DE] border-y border-[#E8E2DE]" x-data="{ open: 0 }">
            @foreach ($faqs as $index => $faq)
                <div>
                    <button
                        type="button"
                        @click="open = open === {{ $index }} ? null : {{ $index }}"
                        class="flex w-full items-center justify-between gap-6 py-6 text-left"
                        :aria-expanded="(open === {{ $index }}).toString()"
                    >
                        <span class="font-serif text-2xl font-normal text-[#1A1A1A]">{{ $faq['question'] }}</span>
                        <span class="shrink-0 text-lg text-[#5C5552]" x-text="open === {{ $index }} ? '−' : '+'">+</span>
                    </button>

                    <div x-show="open === {{ $index }}" x-cloak class="pb-6 pr-8 text-sm leading-relaxed text-[#5C5552]">
                        {{ $faq['answer'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
