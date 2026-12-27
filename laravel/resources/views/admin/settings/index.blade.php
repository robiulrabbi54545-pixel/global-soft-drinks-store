@extends('layouts.admin')

@section('title', 'Store Settings')
@section('page_title', 'Store Settings')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-uppercase fw-semibold text-muted">Razorpay Gateway</div>
                <div class="small text-muted">Configured via server environment keys</div>
            </div>
            @if ($razorpayConfigured)
                <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">Configured</span>
            @else
                <span class="badge status-badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Not Configured</span>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-uppercase fw-semibold text-muted">Outbound Email ({{ $mailDriver }})</div>
                <div class="small text-muted">Order confirmations &amp; status updates</div>
            </div>
            @if ($mailConfigured)
                <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">Ready</span>
            @else
                <span class="badge status-badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Log / Unset</span>
            @endif
        </div>
    </div>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="card border rounded-4 bg-white p-4 p-lg-5">
    @csrf
    @method('PUT')

    <h2 class="h5 font-serif fw-bold mb-3">Brand &amp; Contact</h2>
    <div class="row g-3 mb-4 pb-4 border-bottom">
        <div class="col-md-4">
            <label for="store_name" class="form-label small fw-semibold text-uppercase">Store Name</label>
            <input id="store_name" type="text" name="store_name" value="{{ old('store_name', $values['store_name'] ?? config('store.name', 'soif')) }}" required class="form-control">
        </div>
        <div class="col-md-4">
            <label for="store_legal_name" class="form-label small fw-semibold text-uppercase">Legal Name</label>
            <input id="store_legal_name" type="text" name="store_legal_name" value="{{ old('store_legal_name', $values['store_legal_name'] ?? config('store.legal_name', 'Global Soft Drinks Store')) }}" required class="form-control">
        </div>
        <div class="col-md-4">
            <label for="store_tagline" class="form-label small fw-semibold text-uppercase">Tagline</label>
            <input id="store_tagline" type="text" name="store_tagline" value="{{ old('store_tagline', $values['store_tagline'] ?? config('store.tagline', 'We bottled the world.')) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="support_email" class="form-label small fw-semibold text-uppercase">Support Email</label>
            <input id="support_email" type="email" name="support_email" value="{{ old('support_email', $values['support_email'] ?? config('store.support_email')) }}" required class="form-control">
        </div>
        <div class="col-md-6">
            <label for="support_phone" class="form-label small fw-semibold text-uppercase">Support Phone</label>
            <input id="support_phone" type="text" name="support_phone" value="{{ old('support_phone', $values['support_phone'] ?? config('store.support_phone')) }}" class="form-control">
        </div>
        <div class="col-12">
            <label for="store_address" class="form-label small fw-semibold text-uppercase">Business Address</label>
            <textarea id="store_address" name="store_address" rows="2" class="form-control">{{ old('store_address', $values['store_address'] ?? config('store.address')) }}</textarea>
        </div>
    </div>

    <h2 class="h5 font-serif fw-bold mb-3">Currency, Shipping, Tax &amp; Inventory</h2>
    <div class="row g-3 mb-4 pb-4 border-bottom">
        <div class="col-md-2">
            <label for="currency_code" class="form-label small fw-semibold text-uppercase">Currency Code</label>
            <input id="currency_code" type="text" name="currency_code" maxlength="3" value="{{ old('currency_code', $values['currency_code'] ?? config('store.currency.code', 'INR')) }}" required class="form-control text-uppercase">
        </div>
        <div class="col-md-2">
            <label for="currency_symbol" class="form-label small fw-semibold text-uppercase">Symbol</label>
            <input id="currency_symbol" type="text" name="currency_symbol" maxlength="6" value="{{ old('currency_symbol', $values['currency_symbol'] ?? config('store.currency.symbol', '₹')) }}" required class="form-control">
        </div>
        <div class="col-md-4">
            <label for="delivery_fee" class="form-label small fw-semibold text-uppercase">Delivery Fee</label>
            <input id="delivery_fee" type="number" step="0.01" min="0" name="delivery_fee" value="{{ old('delivery_fee', $values['delivery_fee'] ?? config('store.shipping.delivery_fee', 49)) }}" required class="form-control">
        </div>
        <div class="col-md-4">
            <label for="free_delivery_threshold" class="form-label small fw-semibold text-uppercase">Free Delivery Threshold</label>
            <input id="free_delivery_threshold" type="number" step="0.01" min="0" name="free_delivery_threshold" value="{{ old('free_delivery_threshold', $values['free_delivery_threshold'] ?? config('store.shipping.free_delivery_threshold', 999)) }}" required class="form-control">
        </div>
        <div class="col-md-4">
            <label for="tax_rate" class="form-label small fw-semibold text-uppercase">Tax Rate (%)</label>
            <input id="tax_rate" type="number" step="0.01" min="0" max="100" name="tax_rate" value="{{ old('tax_rate', $values['tax_rate'] ?? config('store.tax.rate', 0)) }}" required class="form-control">
        </div>
        <div class="col-md-4">
            <label for="tax_label" class="form-label small fw-semibold text-uppercase">Tax Label</label>
            <input id="tax_label" type="text" name="tax_label" value="{{ old('tax_label', $values['tax_label'] ?? config('store.tax.label', 'GST')) }}" required class="form-control">
        </div>
        <div class="col-md-4">
            <label for="low_stock_threshold" class="form-label small fw-semibold text-uppercase">Low Stock Alert Threshold</label>
            <input id="low_stock_threshold" type="number" min="1" max="1000" name="low_stock_threshold" value="{{ old('low_stock_threshold', $values['low_stock_threshold'] ?? config('store.inventory.low_stock_threshold', 10)) }}" required class="form-control">
        </div>
    </div>

    <h2 class="h5 font-serif fw-bold mb-3">Branding Uploads</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label for="logo" class="form-label small fw-semibold text-uppercase">Store Logo (PNG/JPG/WebP, max 2MB)</label>
            <input id="logo" type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="favicon" class="form-label small fw-semibold text-uppercase">Favicon (ICO/PNG, max 512KB)</label>
            <input id="favicon" type="file" name="favicon" accept=".ico,image/png" class="form-control">
        </div>
    </div>

    <button type="submit" class="btn btn-soif rounded-pill px-5">Save Settings</button>
</form>
@endsection
