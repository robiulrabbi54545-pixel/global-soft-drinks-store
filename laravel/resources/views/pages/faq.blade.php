@extends('layouts.app')

@section('title', 'FAQ')
@section('meta_description', 'Answers about shipping, Cash on Delivery, glass bottle packaging, and order tracking.')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
    $faqs = [
        [
            'question' => 'How do shipping fees work?',
            'answer' => 'A flat delivery fee of ' . $symbol . number_format((float) config('store.shipping.delivery_fee', 49), 2) . ' applies to standard orders. Orders reaching ' . $symbol . number_format((float) config('store.shipping.free_delivery_threshold', 999), 2) . ' or more qualify for free delivery automatically.',
        ],
        [
            'question' => 'Which payment methods do you accept?',
            'answer' => 'We support Cash on Delivery (COD) and secure server-verified Razorpay online payments (when configured) so you can pay comfortably on arrival or upfront.',
        ],
        [
            'question' => 'How are glass bottles protected in transit?',
            'answer' => 'Glass bottles such as Ramune, Jarritos, Chinotto, Almdudler, Thums Up, and Bundaberg Ginger Beer are cushioned individually to prevent breakage and preserve carbonation.',
        ],
        [
            'question' => 'Can I track my order after checkout?',
            'answer' => 'Yes. Every order receives a unique tracking number (e.g., SOIF-20261226-XXXXXX) on the confirmation screen so you can inspect live fulfillment status anytime using your order number and email address.',
        ],
        [
            'question' => 'How should I store specialty sodas before serving?',
            'answer' => 'Keep bottles and cans upright in a cool, dark place away from direct sunlight. Chill for at least two hours before serving; for Bundaberg Ginger Beer, gently invert once to suspend natural ginger cloud.',
        ],
    ];
@endphp

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-2">Help</p>
            <h1 class="editorial-section-title mb-4">Frequently asked questions</h1>

            <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
                @foreach ($faqs as $index => $faq)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-{{ $index }}">
                            <button
                                class="accordion-button {{ $index === 0 ? '' : 'collapsed' }} font-serif fs-5 fw-semibold"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq-collapse-{{ $index }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-controls="faq-collapse-{{ $index }}"
                            >
                                {{ $faq['question'] }}
                            </button>
                        </h2>
                        <div
                            id="faq-collapse-{{ $index }}"
                            class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                            aria-labelledby="faq-heading-{{ $index }}"
                            data-bs-parent="#faqAccordion"
                        >
                            <div class="accordion-body small text-muted">
                                {{ $faq['answer'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
