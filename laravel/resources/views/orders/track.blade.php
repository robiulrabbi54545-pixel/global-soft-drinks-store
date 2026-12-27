@extends('layouts.app')

@section('title', 'Track Order')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
    $order = $order ?? null;
    $searched = $searched ?? false;
    $lookupNumber = $lookupNumber ?? request('order_number', '');
    $lookupEmail = $lookupEmail ?? '';
    $steps = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Preparing',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
    ];
    $stepKeys = array_keys($steps);
    $currentIndex = $order ? array_search($order->status, $stepKeys, true) : false;
@endphp

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-1">Order Tracking</p>
            <h1 class="editorial-section-title mb-2">Follow your delivery</h1>
            <p class="text-muted small mb-4">Enter both your order number and checkout email address to inspect current fulfillment status.</p>

            <div class="card border rounded-4 bg-white p-4 mb-4">
                <form action="{{ route('orders.lookup') }}" method="POST" class="row g-3 align-items-end">
                    @csrf

                    <div class="col-sm-5">
                        <label for="track-order-number" class="form-label small fw-semibold text-uppercase">Order Number</label>
                        <input
                            id="track-order-number"
                            type="text"
                            name="order_number"
                            value="{{ old('order_number', $lookupNumber) }}"
                            placeholder="SOIF-20261226-XXXXXX"
                            required
                            class="form-control font-monospace text-uppercase @error('order_number') is-invalid @enderror"
                        >
                        @error('order_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-sm-5">
                        <label for="track-email" class="form-label small fw-semibold text-uppercase">Email Address</label>
                        <input
                            id="track-email"
                            type="email"
                            name="email"
                            value="{{ old('email', $lookupEmail) }}"
                            placeholder="you@example.com"
                            required
                            class="form-control @error('email') is-invalid @enderror"
                        >
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-sm-2 d-grid">
                        <button type="submit" class="btn btn-soif-dark rounded-pill">Track</button>
                    </div>
                </form>
            </div>

            @if ($searched && ! $order)
                <div class="alert alert-danger border-0 rounded-4 small">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>No order matched that order number and email combination. Please double-check both fields and try again.
                </div>
            @endif

            @if ($order)
                <div class="card border rounded-4 bg-white p-4 p-md-5">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pb-4 mb-4 border-bottom">
                        <div>
                            <div class="h5 font-monospace fw-bold mb-1">{{ $order->order_number }}</div>
                            <div class="small text-muted">Placed {{ $order->created_at?->format('M j, Y · g:i A') }}</div>
                        </div>
                        <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                    </div>

                    @if ($order->status === \App\Models\Order::STATUS_CANCELLED)
                        <div class="alert alert-danger border-0 small mb-4">
                            This order has been cancelled. If reserved stock was deducted, it has been restored to inventory.
                        </div>
                    @else
                        <div class="row g-2 mb-4">
                            @foreach ($steps as $key => $label)
                                @php
                                    $idx = array_search($key, $stepKeys, true);
                                    $reached = $currentIndex !== false && $idx <= $currentIndex;
                                @endphp
                                <div class="col-6 col-sm">
                                    <div class="progress mb-2" style="height: 6px;">
                                        <div class="progress-bar {{ $reached ? 'bg-primary' : 'bg-secondary bg-opacity-25' }}" style="width: 100%;"></div>
                                    </div>
                                    <div class="small {{ $reached ? 'fw-bold text-dark' : 'text-muted' }}">{{ $idx + 1 }}. {{ $label }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="border-top pt-3">
                        <h2 class="small text-uppercase fw-bold tracking-editorial mb-3">Items</h2>
                        <ul class="list-group list-group-flush mb-3">
                            @foreach ($order->items as $item)
                                <li class="list-group-item px-0 py-2 d-flex justify-content-between gap-3 small">
                                    <span>{{ $item->product_name }} <span class="text-muted tabular-figures">&times; {{ $item->quantity }}</span></span>
                                    <span class="fw-semibold tabular-figures">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="d-flex justify-content-between border-top pt-3 small fw-bold">
                            <span>Total ({{ $order->payment_method_label }} &middot; {{ ucfirst($order->payment_status) }})</span>
                            <span class="tabular-figures">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
