@extends('layouts.admin')

@section('title', $order->order_number)
@section('page_title', 'Order ' . $order->order_number)

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp

<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
    <a href="{{ route('admin.orders.index') }}" class="small text-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Back to Orders
    </a>
    <div class="d-flex align-items-center gap-2">
        <span class="small text-muted">Placed {{ $order->created_at?->format('M j, Y · g:i A') }}</span>
        <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
            <i class="bi bi-printer me-1"></i>Invoice
        </a>
    </div>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-8 d-flex flex-column gap-4">
        <div class="card border rounded-4 bg-white overflow-hidden">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h5 font-serif fw-bold mb-0">Order Items</h2>
                <span class="badge status-badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="px-4 py-2">Product</th>
                            <th class="py-2 text-end">Unit Price</th>
                            <th class="py-2 text-center">Qty</th>
                            <th class="px-4 py-2 text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-semibold small">{{ $item->product_name }}</div>
                                    @if ($item->product_sku)
                                        <div class="small font-monospace text-muted">{{ $item->product_sku }}</div>
                                    @endif
                                </td>
                                <td class="py-3 text-end small tabular-figures">{{ $symbol }}{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="py-3 text-center small tabular-figures">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-end small fw-semibold tabular-figures">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body border-top bg-light">
                <div class="row justify-content-end">
                    <div class="col-md-6 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Subtotal</span>
                            <span class="tabular-figures">{{ $symbol }}{{ number_format((float) $order->subtotal, 2) }}</span>
                        </div>
                        @if ((float) $order->discount_amount > 0)
                            <div class="d-flex justify-content-between text-success mb-1">
                                <span>Discount {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</span>
                                <span class="tabular-figures">-{{ $symbol }}{{ number_format((float) $order->discount_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Delivery</span>
                            <span class="tabular-figures">{{ $symbol }}{{ number_format((float) $order->delivery_fee, 2) }}</span>
                        </div>
                        @if ((float) $order->tax_amount > 0)
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">{{ config('store.tax.label', 'GST') }}</span>
                                <span class="tabular-figures">{{ $symbol }}{{ number_format((float) $order->tax_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between fw-bold border-top pt-2 mt-2">
                            <span>Total</span>
                            <span class="tabular-figures">{{ $symbol }}{{ number_format((float) $order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border rounded-4 bg-white p-4">
            <h2 class="h5 font-serif fw-bold mb-3">Customer &amp; Shipping</h2>
            <div class="row g-3 small text-muted">
                <div class="col-sm-6">
                    <div class="fw-semibold text-dark">{{ $order->customer_name }}</div>
                    <div>{{ $order->customer_email }}</div>
                    <div>{{ $order->customer_phone }}</div>
                </div>
                <div class="col-sm-6">
                    <div>{{ $order->shipping_address }}</div>
                    <div>{{ $order->city }}{{ $order->state ? ', ' . $order->state : '' }} {{ $order->postal_code }}</div>
                    <div>{{ $order->country }}</div>
                </div>
            </div>
            @if ($order->notes)
                <div class="mt-3 pt-3 border-top small">
                    <div class="text-uppercase fw-bold text-dark mb-1">Delivery Note</div>
                    <div class="text-muted">{{ $order->notes }}</div>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border rounded-4 bg-white p-4">
            <h2 class="h5 font-serif fw-bold mb-2">Update Fulfillment</h2>
            <p class="small text-muted mb-3">Cancelling restores reserved stock automatically inside a database transaction.</p>

            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="status" class="form-label small fw-semibold text-uppercase">Order Status</label>
                    <select id="status" name="status" class="form-select">
                        @foreach (\App\Models\Order::STATUSES as $st)
                            <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="payment_status" class="form-label small fw-semibold text-uppercase">Payment Status</label>
                    <select id="payment_status" name="payment_status" class="form-select">
                        <option value="unpaid" @selected($order->payment_status === 'unpaid')>Unpaid</option>
                        <option value="pending" @selected($order->payment_status === 'pending')>Pending</option>
                        <option value="paid" @selected($order->payment_status === 'paid')>Paid</option>
                        <option value="failed" @selected($order->payment_status === 'failed')>Failed</option>
                        <option value="refunded" @selected($order->payment_status === 'refunded')>Refunded</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="cancellation_reason" class="form-label small fw-semibold text-uppercase">Cancellation Reason (Optional)</label>
                    <input id="cancellation_reason" type="text" name="cancellation_reason" value="{{ old('cancellation_reason', $order->cancellation_reason) }}" class="form-control" placeholder="If cancelling...">
                </div>

                <button type="submit" class="btn btn-soif-dark w-100 rounded-pill py-2">Save Status</button>
            </form>

            <div class="small text-muted mt-3 pt-3 border-top">
                <div><strong>Payment Method:</strong> {{ $order->payment_method_label }}</div>
                <div><strong>Inventory State:</strong> {{ $order->stock_deducted ? 'Reserved / Deducted' : 'Restored / Not deducted' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
