@extends('layouts.app')

@section('title', 'Terms & Conditions')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-2">Legal</p>
            <h1 class="font-serif display-5 fw-bold mb-2">Terms &amp; Conditions</h1>
            <p class="small text-muted mb-5">Last updated {{ now()->format('F Y') }}</p>

            <div class="card border rounded-4 bg-white p-4 p-md-5">
                <h2 class="h4 font-serif fw-bold">Pricing &amp; availability</h2>
                <p class="text-muted">All prices are displayed in {{ config('store.currency.code', 'INR') }} and verified directly against our database during checkout. Stock quantities are reserved inside atomic database transactions at the moment an order is placed.</p>

                <h2 class="h4 font-serif fw-bold mt-4">Orders &amp; cancellations</h2>
                <p class="text-muted">Orders remain cancellable while in pending or confirmed status. Once cancelled, reserved inventory is automatically restored to stock.</p>

                <h2 class="h4 font-serif fw-bold mt-4">Ingredients &amp; allergens</h2>
                <p class="text-muted">Ingredients listed on product pages reflect the primary recipe summary for reference. Always inspect the physical bottle or can label upon delivery if you have specific dietary allergies or sensitivities (for example, milk serum in Rivella Red or trace milk in certain cream sodas).</p>

                <h2 class="h4 font-serif fw-bold mt-4">Questions</h2>
                <p class="text-muted mb-0">Contact our support inbox at <a href="mailto:{{ config('store.support_email') }}" class="text-soif fw-semibold text-decoration-none">{{ config('store.support_email') }}</a> regarding any order or policy question.</p>
            </div>
        </div>
    </div>
</section>
@endsection
