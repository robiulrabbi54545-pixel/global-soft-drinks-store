@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-2">Legal</p>
            <h1 class="font-serif display-5 fw-bold mb-2">Privacy Policy</h1>
            <p class="small text-muted mb-5">Last updated {{ now()->format('F Y') }}</p>

            <div class="card border rounded-4 bg-white p-4 p-md-5">
                <h2 class="h4 font-serif fw-bold">Information we collect</h2>
                <p class="text-muted">When you place an order, create an account, or submit a contact inquiry, we collect only the details needed to fulfill and support your request: name, email address, phone number, and delivery address.</p>

                <h2 class="h4 font-serif fw-bold mt-4">How we use your data</h2>
                <p class="text-muted">Your details are used strictly to process orders, calculate delivery fees, provide order tracking verification, and reply to support messages. We never sell personal data to third parties.</p>

                <h2 class="h4 font-serif fw-bold mt-4">Security &amp; sessions</h2>
                <p class="text-muted">Passwords are stored exclusively using strong one-way hashing, forms are protected by CSRF verification, and cart/session cookies are managed securely through Laravel.</p>

                <h2 class="h4 font-serif fw-bold mt-4">Data requests</h2>
                <p class="text-muted mb-0">To update or delete your personal information, email <a href="mailto:{{ config('store.support_email') }}" class="text-soif fw-semibold text-decoration-none">{{ config('store.support_email') }}</a>.</p>
            </div>
        </div>
    </div>
</section>
@endsection
