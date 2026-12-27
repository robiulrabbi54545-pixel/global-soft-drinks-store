@extends('layouts.admin')

@section('title', 'Coupons')
@section('page_title', 'Coupons & Promotions')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp

<div class="card border rounded-4 bg-white p-4 mb-4">
    <h2 class="h5 font-serif fw-bold mb-3">Create New Coupon</h2>
    <form action="{{ route('admin.coupons.store') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-3">
            <label for="code" class="form-label small fw-semibold text-uppercase">Code</label>
            <input id="code" type="text" name="code" value="{{ old('code') }}" required placeholder="WELCOME10" class="form-control text-uppercase font-monospace">
        </div>
        <div class="col-md-3">
            <label for="type" class="form-label small fw-semibold text-uppercase">Discount Type</label>
            <select id="type" name="type" required class="form-select">
                <option value="{{ \App\Models\Coupon::TYPE_PERCENT }}" @selected(old('type') === \App\Models\Coupon::TYPE_PERCENT)>Percentage (%)</option>
                <option value="{{ \App\Models\Coupon::TYPE_FIXED }}" @selected(old('type') === \App\Models\Coupon::TYPE_FIXED)>Fixed Amount ({{ $symbol }})</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="value" class="form-label small fw-semibold text-uppercase">Value</label>
            <input id="value" type="number" step="0.01" min="0.01" name="value" value="{{ old('value') }}" required class="form-control">
        </div>
        <div class="col-md-2">
            <label for="min_order_amount" class="form-label small fw-semibold text-uppercase">Min Order</label>
            <input id="min_order_amount" type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount', 0) }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label for="max_discount_amount" class="form-label small fw-semibold text-uppercase">Max Discount</label>
            <input id="max_discount_amount" type="number" step="0.01" min="0" name="max_discount_amount" value="{{ old('max_discount_amount') }}" placeholder="Optional" class="form-control">
        </div>
        <div class="col-md-4">
            <label for="description" class="form-label small fw-semibold text-uppercase">Description</label>
            <input id="description" type="text" name="description" value="{{ old('description') }}" placeholder="10% off your first crate" class="form-control">
        </div>
        <div class="col-md-2">
            <label for="usage_limit" class="form-label small fw-semibold text-uppercase">Total Limit</label>
            <input id="usage_limit" type="number" min="1" name="usage_limit" value="{{ old('usage_limit') }}" placeholder="Unlimited" class="form-control">
        </div>
        <div class="col-md-2">
            <label for="per_user_limit" class="form-label small fw-semibold text-uppercase">Per User</label>
            <input id="per_user_limit" type="number" min="1" name="per_user_limit" value="{{ old('per_user_limit') }}" placeholder="Unlimited" class="form-control">
        </div>
        <div class="col-md-2">
            <label for="expires_at" class="form-label small fw-semibold text-uppercase">Expires At</label>
            <input id="expires_at" type="date" name="expires_at" value="{{ old('expires_at') }}" class="form-control">
        </div>
        <div class="col-md-2 d-flex flex-column justify-content-end">
            <div class="form-check mb-2">
                <input id="coupon_active" type="checkbox" name="is_active" value="1" checked class="form-check-input">
                <label for="coupon_active" class="form-check-label small">Active</label>
            </div>
            <button type="submit" class="btn btn-soif rounded-pill w-100">Create</button>
        </div>
    </form>
</div>

<div class="card border rounded-4 bg-white overflow-hidden">
    @if ($coupons->isEmpty())
        <div class="p-5 text-center text-muted small">No coupons created yet.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="px-4 py-3">Code</th>
                        <th class="py-3">Discount</th>
                        <th class="py-3">Rules</th>
                        <th class="py-3 text-center">Used</th>
                        <th class="py-3">Status</th>
                        <th class="px-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-monospace fw-bold">{{ $coupon->code }}</div>
                                @if ($coupon->description)
                                    <div class="small text-muted">{{ $coupon->description }}</div>
                                @endif
                            </td>
                            <td class="py-3 small fw-semibold">
                                @if ($coupon->type === \App\Models\Coupon::TYPE_PERCENT)
                                    {{ number_format((float) $coupon->value, 0) }}% off
                                @else
                                    {{ $symbol }}{{ number_format((float) $coupon->value, 2) }} off
                                @endif
                            </td>
                            <td class="py-3 small text-muted">
                                <div>Min: {{ $symbol }}{{ number_format((float) $coupon->min_order_amount, 2) }}</div>
                                @if ($coupon->expires_at)
                                    <div>Expires: {{ $coupon->expires_at->format('d M Y') }}</div>
                                @endif
                            </td>
                            <td class="py-3 text-center small">
                                {{ $coupon->usages_count }}{{ $coupon->usage_limit ? ' / ' . $coupon->usage_limit : '' }}
                            </td>
                            <td class="py-3">
                                @if ($coupon->is_active)
                                    <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                @else
                                    <span class="badge status-badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">Paused</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-end text-nowrap">
                                <form action="{{ route('admin.coupons.toggle', $coupon) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        {{ $coupon->is_active ? 'Pause' : 'Activate' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($coupons->hasPages())
            <div class="p-3 border-top">
                {{ $coupons->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
