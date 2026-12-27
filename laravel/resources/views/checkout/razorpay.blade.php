@extends('layouts.app')

@section('title', 'Complete Payment — ' . $order->order_number)

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
    $amountSubunits = (int) round((float) $order->total * 100);
@endphp
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border shadow-sm rounded-4 bg-white p-4 p-md-5">
                <p class="small text-uppercase fw-bold text-soif mb-2" style="letter-spacing: 0.12em;">Secure Online Payment</p>
                <h1 class="font-serif display-6 fw-bold mb-1">Complete your order</h1>
                <p class="text-muted small mb-4">Order <span class="font-monospace fw-semibold text-dark">{{ $order->order_number }}</span> is reserved and waiting for payment verification.</p>

                <div class="bg-soif-cream rounded-3 p-3 mb-4">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Items ({{ $order->items->sum('quantity') }})</span>
                        <span>{{ $symbol }}{{ number_format((float) $order->subtotal, 2) }}</span>
                    </div>
                    @if ((float) $order->discount_amount > 0)
                        <div class="d-flex justify-content-between small text-success mb-1">
                            <span>Discount {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</span>
                            <span>-{{ $symbol }}{{ number_format((float) $order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Delivery</span>
                        <span>{{ (float) $order->delivery_fee > 0 ? $symbol . number_format((float) $order->delivery_fee, 2) : 'Free' }}</span>
                    </div>
                    @if ((float) $order->tax_amount > 0)
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>{{ config('store.tax.label', 'GST') }}</span>
                            <span>{{ $symbol }}{{ number_format((float) $order->tax_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between fw-bold border-top pt-2 mt-2">
                        <span>Amount Due</span>
                        <span class="text-soif">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</span>
                    </div>
                </div>

                <div id="rzp-status" class="alert d-none small border-0 mb-3" role="alert"></div>

                <button id="rzp-pay-button" type="button" class="btn btn-soif w-100 py-3 rounded-pill fw-semibold">
                    <i class="bi bi-lock-fill me-2"></i>Pay {{ $symbol }}{{ number_format((float) $order->total, 2) }} with Razorpay
                </button>

                <form id="rzp-verify-form" action="{{ route('checkout.razorpay.verify', $order->order_number) }}" method="POST" class="d-none">
                    @csrf
                    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                </form>

                <div class="text-center mt-4 pt-3 border-top d-flex flex-column gap-2">
                    <span class="small text-muted"><i class="bi bi-shield-check text-success me-1"></i>Signatures are verified server-side before marking your order paid.</span>
                    <a href="{{ route('checkout.confirmation', $order->order_number) }}" class="small text-decoration-none">
                        View order summary instead
                    </a>
                </div>

                <noscript>
                    <div class="alert alert-warning small mt-3 mb-0">
                        JavaScript is required to open the Razorpay payment popup. Please enable JavaScript and reload this page.
                    </div>
                </noscript>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    (function () {
        const payBtn = document.getElementById('rzp-pay-button');
        const statusEl = document.getElementById('rzp-status');
        const form = document.getElementById('rzp-verify-form');

        if (!payBtn || !form || typeof Razorpay === 'undefined') {
            return;
        }

        function showStatus(type, message) {
            statusEl.className = 'alert small border-0 mb-3 alert-' + type;
            statusEl.textContent = message;
        }

        const options = {
            key: @json($razorpayKeyId),
            amount: @json($amountSubunits),
            currency: @json($razorpayCurrency),
            name: @json(config('store.legal_name', 'Global Soft Drinks Store')),
            description: @json('Order ' . $order->order_number),
            order_id: @json($payment->provider_order_id),
            prefill: {
                name: @json($order->customer_name),
                email: @json($order->customer_email),
                contact: @json($order->customer_phone)
            },
            theme: {
                color: '#FF3B00'
            },
            modal: {
                ondismiss: function () {
                    payBtn.disabled = false;
                    showStatus('warning', 'Payment window closed. You can try again whenever you are ready.');
                }
            },
            handler: function (response) {
                payBtn.disabled = true;
                showStatus('info', 'Verifying your payment securely with the server...');
                document.getElementById('razorpay_order_id').value = response.razorpay_order_id || '';
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id || '';
                document.getElementById('razorpay_signature').value = response.razorpay_signature || '';
                form.submit();
            }
        };

        const rzp = new Razorpay(options);
        rzp.on('payment.failed', function (response) {
            payBtn.disabled = false;
            const reason = (response && response.error && response.error.description)
                ? response.error.description
                : 'Payment failed. Please try again.';
            showStatus('danger', reason);
        });

        payBtn.addEventListener('click', function () {
            payBtn.disabled = true;
            statusEl.className = 'alert d-none small border-0 mb-3';
            rzp.open();
        });
    })();
</script>
@endpush
