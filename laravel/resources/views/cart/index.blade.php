@extends('layouts.app')

@section('title', 'Your Bag')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
    $items = $summary['items'];
    $itemCount = $summary['item_count'];
    $subtotal = $summary['subtotal'];
    $discountAmount = $summary['discount_amount'];
    $couponCode = $summary['coupon_code'];
    $deliveryFee = $summary['delivery_fee'];
    $freeDeliveryThreshold = $summary['free_delivery_threshold'];
    $freeDeliveryRemaining = $summary['free_delivery_remaining'];
    $taxAmount = $summary['tax_amount'];
    $taxLabel = $summary['tax_label'];
    $total = $summary['total'];
    $adjustments = $summary['adjustments'];
@endphp

<section class="container py-5">
    <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 pb-4 mb-4 border-bottom">
        <div>
            <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-1">Shopping Bag</p>
            <h1 class="editorial-section-title mb-0">Your selection</h1>
        </div>
        @if ($items->isNotEmpty())
            <form action="{{ route('cart.clear') }}" method="POST" data-confirm="Remove all items from your bag?">
                @csrf
                <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-underline p-0">Clear bag</button>
            </form>
        @endif
    </div>

    @if (! empty($adjustments))
        <div class="alert alert-warning small border-0 mb-4" role="alert">
            @foreach ($adjustments as $note)
                <div>{{ $note }}</div>
            @endforeach
        </div>
    @endif

    @if ($items->isEmpty())
        <div class="card border rounded-4 bg-white p-5 text-center">
            <i class="bi bi-bag fs-1 text-muted"></i>
            <h2 class="font-serif fs-2 mt-3">Your bag is empty</h2>
            <p class="text-muted small mb-4">Explore iconic drinks from around the world and pick your chilled favorites.</p>
            <div>
                <a href="{{ route('shop.index') }}" class="btn btn-soif-dark rounded-pill px-5 py-2">Browse the Catalog</a>
            </div>
        </div>
    @else
        <div class="row g-4 g-lg-5 align-items-start">
            {{-- Itemized List --}}
            <div class="col-lg-8">
                <div class="card border rounded-4 bg-white overflow-hidden">
                    <div class="list-group list-group-flush">
                        @foreach ($items as $entry)
                            @php
                                /** @var \App\Models\Product $product */
                                $product = $entry['product'];
                                $qty = $entry['quantity'];
                                $maxQty = min($product->stock_quantity, 24);
                            @endphp
                            <div class="list-group-item p-3 p-md-4">
                                <div class="d-flex gap-3 gap-md-4 align-items-start">
                                    <a
                                        href="{{ route('shop.show', $product->slug) }}"
                                        class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 overflow-hidden"
                                        style="width: 92px; height: 112px; background: radial-gradient(ellipse 80% 75% at 50% 60%, {{ $product->accent_secondary_hex ?: '#FBE3D6' }} 0%, #F8F6F4 100%);"
                                    >
                                        <x-drink-visual :product="$product" variant="card" />
                                    </a>

                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div>
                                                <div class="small text-muted">{{ $product->origin_country }} &middot; {{ $product->volume_ml }} ml {{ $product->container_label }}</div>
                                                <h2 class="h5 font-serif fw-bold mb-1">
                                                    <a href="{{ route('shop.show', $product->slug) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
                                                </h2>
                                                <div class="small text-muted tabular-figures">{{ $symbol }}{{ number_format($entry['unit_price'], 2) }} each</div>
                                            </div>
                                            <div class="fw-bold small tabular-figures flex-shrink-0">
                                                {{ $symbol }}{{ number_format($entry['line_total'], 2) }}
                                            </div>
                                        </div>

                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3">
                                            <form action="{{ route('cart.update', $product->slug) }}" method="POST" class="d-inline-flex align-items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <div class="d-inline-flex align-items-center border rounded-pill px-1">
                                                    <button type="submit" name="quantity" value="{{ $qty - 1 }}" class="btn btn-sm btn-link text-dark text-decoration-none px-2" aria-label="Decrease quantity for {{ $product->name }}">&minus;</button>
                                                    <span class="px-2 small fw-semibold tabular-figures">{{ $qty }}</span>
                                                    <button type="submit" name="quantity" value="{{ min($maxQty, $qty + 1) }}" @disabled($qty >= $maxQty) class="btn btn-sm btn-link text-dark text-decoration-none px-2" aria-label="Increase quantity for {{ $product->name }}">&plus;</button>
                                                </div>
                                                <span class="small text-muted tabular-figures">{{ $product->stock_quantity }} in stock</span>
                                            </form>

                                            <form action="{{ route('cart.remove', $product->slug) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none p-0">
                                                    <i class="bi bi-trash3 me-1"></i>Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Authoritative Server-Computed Summary --}}
            <aside class="col-lg-4">
                <div class="card border rounded-4 bg-white p-4">
                    <h2 class="small text-uppercase fw-bold tracking-editorial mb-3">Order Summary</h2>

                    @if ($freeDeliveryRemaining > 0)
                        @php $pct = min(100, (int) round(($subtotal / max(1, $freeDeliveryThreshold)) * 100)); @endphp
                        <p class="small text-muted mb-2">
                            Add <strong class="text-dark tabular-figures">{{ $symbol }}{{ number_format($freeDeliveryRemaining, 2) }}</strong> more for free delivery.
                        </p>
                        <div class="progress mb-3" style="height: 6px;" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-primary" style="width: {{ $pct }}%;"></div>
                        </div>
                    @else
                        <div class="alert alert-success small border-0 py-2 px-3 mb-3">
                            <i class="bi bi-check-circle-fill me-1"></i>Your order qualifies for free delivery.
                        </div>
                    @endif

                    {{-- Coupon Code --}}
                    <div class="border-top border-bottom py-3 mb-3">
                        @if ($couponCode)
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="small">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">{{ $couponCode }}</span>
                                    <span class="text-muted ms-1">applied</span>
                                </div>
                                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none p-0">Remove</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('cart.coupon.apply') }}" method="POST" class="input-group input-group-sm">
                                @csrf
                                <label for="coupon_code" class="visually-hidden">Coupon code</label>
                                <input id="coupon_code" type="text" name="coupon_code" placeholder="Coupon code" class="form-control text-uppercase font-monospace">
                                <button type="submit" class="btn btn-outline-dark">Apply</button>
                            </form>
                        @endif
                    </div>

                    <dl class="row small mb-3">
                        <dt class="col-7 text-muted fw-normal mb-2">Subtotal ({{ $itemCount }})</dt>
                        <dd class="col-5 text-end fw-semibold tabular-figures mb-2">{{ $symbol }}{{ number_format($subtotal, 2) }}</dd>

                        @if ($discountAmount > 0)
                            <dt class="col-7 text-success fw-normal mb-2">Discount</dt>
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

                    <div class="d-grid gap-2">
                        <a href="{{ route('checkout.index') }}" class="btn btn-soif rounded-pill py-2">Proceed to Checkout</a>
                        <a href="{{ route('shop.index') }}" class="btn btn-link btn-sm text-muted text-decoration-none">Continue shopping</a>
                    </div>
                </div>
            </aside>
        </div>
    @endif
</section>
@endsection
