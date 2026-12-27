@extends('layouts.app')

@section('title', 'Refund & Cancellation Policy')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <p class="small text-uppercase fw-bold text-soif mb-2" style="letter-spacing: 0.14em;">Policies</p>
            <h1 class="font-serif display-5 fw-bold mb-2">Refund &amp; Cancellation Policy</h1>
            <p class="text-muted small mb-5">Last updated {{ now()->format('F Y') }}</p>

            <div class="card border rounded-4 bg-white p-4 p-md-5">
                <h2 class="h4 font-serif fw-bold">Order Cancellations</h2>
                <p class="text-muted">You can cancel an order directly from your <a href="{{ route('account.orders') }}" class="text-soif fw-semibold text-decoration-none">Account Orders</a> page while its status is still <strong>Pending</strong> or <strong>Confirmed</strong>. Once an order moves into processing or dispatch, cancellation is no longer available online.</p>

                <h2 class="h4 font-serif fw-bold mt-4">Damaged, Leaking, or Wrong Items</h2>
                <p class="text-muted">Because beverages are perishable and shipped in sealed cans or glass bottles, we do not accept returns for opened or taste-preference items. However, if any drink arrives leaking, shattered, expired, or incorrect, please notify us within <strong>48 hours of delivery</strong> with your order number and clear photos so we can issue a replacement or full refund for the affected items.</p>

                <h2 class="h4 font-serif fw-bold mt-4">Refund Processing</h2>
                <ul class="text-muted">
                    <li><strong>Online payments (Razorpay):</strong> Approved refunds are initiated back to the original payment method within 3–5 business days; banks typically settle funds in 5–7 business days.</li>
                    <li><strong>Cash on Delivery orders:</strong> Approved refunds are issued via bank transfer or UPI after confirmation with our support team.</li>
                    <li><strong>Stock restoration:</strong> When an order is cancelled prior to shipment, reserved inventory is automatically restored.</li>
                </ul>

                <h2 class="h4 font-serif fw-bold mt-4">Need Help?</h2>
                <p class="text-muted mb-0">
                    Submit a request through our <a href="{{ route('pages.contact') }}" class="text-soif fw-semibold text-decoration-none">Contact page</a>
                    or email <a href="mailto:{{ config('store.support_email') }}" class="fw-semibold text-decoration-none">{{ config('store.support_email') }}</a>
                    with your <code>SOIF-...</code> order number.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
