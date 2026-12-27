@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
    $user = auth()->user();
    $defaultAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();
    $items = $summary['items'];
    $itemCount = $summary['item_count'];
    $subtotal = $summary['subtotal'];
    $discountAmount = $summary['discount_amount'];
    $couponCode = $summary['coupon_code'];
    $deliveryFee = $summary['delivery_fee'];
    $taxAmount = $summary['tax_amount'];
    $taxLabel = $summary['tax_label'];
    $total = $summary['total'];
@endphp

<section class="container py-5">
    <div class="pb-4 mb-4 border-bottom">
        <a href="{{ route('cart.index') }}" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Return to bag</a>
        <h1 class="editorial-section-title mb-0 mt-2">Checkout</h1>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" data-disable-on-submit>
        @csrf
        <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">

        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-7">
                <div class="card border rounded-4 bg-white p-4 p-md-5 mb-4">
                    <h2 class="h4 font-serif fw-bold mb-1">Contact &amp; Delivery</h2>
                    <p class="small text-muted mb-4">Prices and availability are verified on our server when you place your order.</p>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="customer_name" class="form-label small fw-semibold text-uppercase">Full Name</label>
                            <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', $defaultAddress?->recipient_name ?? $user?->name) }}" required class="form-control @error('customer_name') is-invalid @enderror">
                            @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="customer_email" class="form-label small fw-semibold text-uppercase">Email Address</label>
                            <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email', $user?->email) }}" required class="form-control @error('customer_email') is-invalid @enderror">
                            @error('customer_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="customer_phone" class="form-label small fw-semibold text-uppercase">Phone Number</label>
                            <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone', $defaultAddress?->phone ?? $user?->phone) }}" required class="form-control @error('customer_phone') is-invalid @enderror">
                            @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="shipping_address" class="form-label small fw-semibold text-uppercase">Street Address</label>
                            <input id="shipping_address" type="text" name="shipping_address" value="{{ old('shipping_address', $defaultAddress?->address_line) }}" required class="form-control @error('shipping_address') is-invalid @enderror">
                            @error('shipping_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="city" class="form-label small fw-semibold text-uppercase">City</label>
                            <input id="city" type="text" name="city" value="{{ old('city', $defaultAddress?->city) }}" required class="form-control @error('city') is-invalid @enderror">
                            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="state" class="form-label small fw-semibold text-uppercase">State / Region</label>
                            <input id="state" type="text" name="state" value="{{ old('state', $defaultAddress?->state) }}" class="form-control @error('state') is-invalid @enderror">
                            @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="postal_code" class="form-label small fw-semibold text-uppercase">Postal Code</label>
                            <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $defaultAddress?->postal_code) }}" required class="form-control @error('postal_code') is-invalid @enderror">
                            @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="country" class="form-label small fw-semibold text-uppercase">Country</label>
                            <input id="country" type="text" name="country" value="{{ old('country', $defaultAddress?->country ?? 'India') }}" required class="form-control @error('country') is-invalid @enderror">
                            @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label small fw-semibold text-uppercase">Delivery Notes (Optional)</label>
                            <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Gate code, preferred drop-off instructions…">{{ old('notes') }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="card border rounded-4 bg-white p-4 p-md-5">
                    <h2 class="h4 font-serif fw-bold mb-3">Payment Method</h2>

                    <div class="d-grid gap-3">
                        <label class="border rounded-3 p-3 d-flex align-items-start gap-3 bg-soif-cream" style="cursor: pointer;">
                            <input type="radio" name="payment_method" value="{{ \App\Models\Order::PAYMENT_METHOD_COD }}" class="form-check-input mt-1" @checked(old('payment_method', \App\Models\Order::PAYMENT_METHOD_COD) === \App\Models\Order::PAYMENT_METHOD_COD)>
                            <span>
                                <span class="d-block fw-semibold small">Cash on Delivery (COD)</span>
                                <span class="d-block small text-muted mt-1">Pay directly when your drinks arrive at your doorstep. No upfront card details required.</span>
                            </span>
                        </label>

                        @if ($razorpayEnabled)
                            <label class="border rounded-3 p-3 d-flex align-items-start gap-3 bg-white" style="cursor: pointer;">
                                <input type="radio" name="payment_method" value="{{ \App\Models\Order::PAYMENT_METHOD_RAZORPAY }}" class="form-check-input mt-1" @checked(old('payment_method') === \App\Models\Order::PAYMENT_METHOD_RAZORPAY)>
                                <span>
                                    <span class="d-block fw-semibold small">Razorpay Online (UPI / Cards / Netbanking)</span>
                                    <span class="d-block small text-muted mt-1">You will be redirected to our secure server-verified Razorpay payment page after order creation.</span>
                                </span>
                            </label>
                        @endif
                    </div>

                    @error('payment_method')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Sticky Server-Calculated Summary --}}
            <aside class="col-lg-5">
                <div class="card border rounded-4 bg-white p-4 sticky-lg-top" style="top: 90px;">
                    <h2 class="small text-uppercase fw-bold tracking-editorial mb-3">Your Order ({{ $itemCount }})</h2>

                    <ul class="list-group list-group-flush border-top border-bottom mb-3">
                        @foreach ($items as $entry)
                            <li class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center gap-3">
                                <div>
                                    <div class="fw-semibold small">{{ $entry['product']->name }}</div>
                                    <div class="small text-muted tabular-figures">Qty {{ $entry['quantity'] }} &times; {{ $symbol }}{{ number_format($entry['unit_price'], 2) }}</div>
                                </div>
                                <span class="fw-semibold small tabular-figures flex-shrink-0">{{ $symbol }}{{ number_format($entry['line_total'], 2) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="row small mb-3">
                        <dt class="col-7 text-muted fw-normal mb-2">Subtotal</dt>
                        <dd class="col-5 text-end fw-semibold tabular-figures mb-2">{{ $symbol }}{{ number_format($subtotal, 2) }}</dd>

                        @if ($discountAmount > 0)
                            <dt class="col-7 text-success fw-normal mb-2">Discount {{ $couponCode ? '(' . $couponCode . ')' : '' }}</dt>
                            <dd class="col-5 text-end text-success fw-semibold tabular-figures mb-2">-{{ $symbol }}{{ number_format($discountAmount, 2) }}</dd>
                        @endif

                        <dt class="col-7 text-muted fw-normal mb-2">Delivery</dt>
                        <dd class="col-5 text-end fw-semibold tabular-figures mb-2">{{ $deliveryFee == 0.0 ? 'Free' : $symbol . number_format($deliveryFee, 2) }}</dd>

                        @if ($taxAmount > 0)
                            <dt class="col-7 text-muted fw-normal mb-2">{{ $taxLabel }}</dt>
                            <dd class="col-5 text-end fw-semibold tabular-figures mb-2">{{ $symbol }}{{ number_format($taxAmount, 2) }}</dd>
                        @endif

                        <dt class="col-7 border-top pt-3 fw-bold fs-6 mb-0">Total</dt>
                        <dd class="col-5 border-top pt-3 text-end fw-bold fs-6 tabular-figures mb-0">{{ $symbol }}{{ number_format($total, 2) }}</dd>
                    </dl>

                    <button type="submit" data-loading-text="Placing Order..." class="btn btn-soif w-100 rounded-pill py-2">
                        Place Order
                    </button>
                </div>
            </aside>
        </div>
    </form>
</section>
@endsection
