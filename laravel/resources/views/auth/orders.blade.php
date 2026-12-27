@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 pb-4 mb-4 border-bottom">
                <div>
                    <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-1">Account</p>
                    <h1 class="editorial-section-title mb-1">Order history</h1>
                    <p class="small text-muted mb-0">Signed in as {{ auth()->user()->email }}</p>
                </div>

                <div class="d-flex align-items-center gap-3">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-soif-outline rounded-pill px-3">Admin Panel</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-underline p-0">Sign out</button>
                    </form>
                </div>
            </div>

            @if ($orders->isEmpty())
                <div class="card border rounded-4 bg-white p-5 text-center">
                    <h2 class="font-serif fs-2">No orders yet</h2>
                    <p class="text-muted small mb-4">Once you place an order while signed in, it will appear right here.</p>
                    <div>
                        <a href="{{ route('shop.index') }}" class="oval-cta text-dark">Explore the Catalog</a>
                    </div>
                </div>
            @else
                <div class="card border rounded-4 bg-white overflow-hidden">
                    <div class="list-group list-group-flush">
                        @foreach ($orders as $order)
                            <div class="list-group-item p-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="font-monospace small fw-bold">{{ $order->order_number }}</span>
                                        <span class="small text-muted">&middot; {{ $order->created_at?->format('M j, Y') }}</span>
                                        <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                                    </div>
                                    <div class="small text-muted">{{ $order->items->pluck('product_name')->implode(', ') }}</div>
                                </div>
                                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                    <span class="fw-bold small tabular-figures">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</span>
                                    <a href="{{ route('checkout.confirmation', $order->order_number) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Receipt</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($orders->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $orders->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</section>
@endsection
