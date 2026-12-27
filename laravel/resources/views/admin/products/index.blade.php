@extends('layouts.admin')

@section('title', 'Products')
@section('page_title', 'Products')

@section('content')
@php
    $symbol = (string) config('store.currency.symbol', '₹');
@endphp

<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
    <p class="small text-muted mb-0 tabular-figures">{{ $products->total() }} drinks matching current filter</p>
    <a href="{{ route('admin.products.create') }}" class="btn btn-soif rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i>Add Drink
    </a>
</div>

<div class="card border rounded-4 bg-white p-3 mb-4">
    <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5 col-lg-4">
            <label for="admin-product-search" class="visually-hidden">Search drinks</label>
            <input id="admin-product-search" type="search" name="q" value="{{ $search }}" placeholder="Search name, SKU, or origin…" class="form-control">
        </div>
        <div class="col-md-4 col-lg-3">
            <label for="admin-product-cat" class="visually-hidden">Filter by category</label>
            <select id="admin-product-cat" name="category" class="form-select" onchange="this.form.submit()">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) request('category') === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-soif-dark rounded-pill px-4">Search</button>
            @if ($search !== '' || request('category'))
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card border rounded-4 bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th class="px-4 py-3">Drink</th>
                    <th class="py-3">Category</th>
                    <th class="py-3">Origin</th>
                    <th class="py-3 text-end">Price</th>
                    <th class="py-3 text-end">Stock</th>
                    <th class="py-3">Status</th>
                    <th class="px-4 py-3 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle border flex-shrink-0" style="width: 16px; height: 16px; background-color: {{ $product->accent_hex ?: '#FF3B00' }};"></span>
                                <div>
                                    <div class="fw-semibold small">{{ $product->name }}</div>
                                    <div class="small font-monospace text-muted">{{ $product->sku ?: $product->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 small text-muted">{{ $product->category?->name }}</td>
                        <td class="py-3 small text-muted">{{ $product->origin_country }} &middot; {{ $product->volume_ml }}ml</td>
                        <td class="py-3 text-end small fw-semibold tabular-figures">
                            {{ $product->formatted_effective_price }}
                            @if ($product->is_on_sale)
                                <div class="price-strike">{{ $product->formatted_price }}</div>
                            @endif
                        </td>
                        <td class="py-3 text-end small fw-bold tabular-figures {{ $product->stock_quantity <= 0 ? 'text-danger' : ($product->isLowStock() ? 'text-warning' : 'text-dark') }}">
                            {{ $product->stock_quantity }}
                        </td>
                        <td class="py-3">
                            @if ($product->is_active)
                                <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">Active</span>
                            @else
                                <span class="badge status-badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">Hidden</span>
                            @endif
                            @if ($product->is_featured)
                                <span class="badge status-badge bg-primary-subtle text-primary border border-primary-subtle ms-1">Featured</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-end text-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Edit</a>
                            <form
                                action="{{ route('admin.products.destroy', $product) }}"
                                method="POST"
                                class="d-inline"
                                data-confirm="Delete {{ $product->name }}?"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-5 text-center text-muted small">No drinks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())
        <div class="p-3 border-top">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
