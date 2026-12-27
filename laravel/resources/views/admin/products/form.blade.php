@extends('layouts.admin')

@php
    $isEdit = $product->exists;
@endphp

@section('title', $isEdit ? 'Edit ' . $product->name : 'Add Drink')
@section('page_title', $isEdit ? 'Edit Product' : 'Add New Product')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
    <a href="{{ route('admin.products.index') }}" class="small text-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Back to Products
    </a>
    @if ($isEdit)
        <a href="{{ route('shop.show', $product->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i>View on Storefront
        </a>
    @endif
</div>

<form
    action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="card border rounded-4 bg-white p-4 p-lg-5 mb-4"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label small fw-semibold text-uppercase">Drink Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
            <label for="slug" class="form-label small fw-semibold text-uppercase">Slug (Optional)</label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="auto-generated" class="form-control font-monospace @error('slug') is-invalid @enderror">
            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
            <label for="sku" class="form-label small fw-semibold text-uppercase">SKU (Optional)</label>
            <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="SOIF-001" class="form-control font-monospace @error('sku') is-invalid @enderror">
            @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label for="category_id" class="form-label small fw-semibold text-uppercase">Category</label>
            <select id="category_id" name="category_id" required class="form-select @error('category_id') is-invalid @enderror">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
            <label for="origin_country" class="form-label small fw-semibold text-uppercase">Origin Country</label>
            <input id="origin_country" type="text" name="origin_country" value="{{ old('origin_country', $product->origin_country) }}" required class="form-control @error('origin_country') is-invalid @enderror">
            @error('origin_country') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-2">
            <label for="origin_code" class="form-label small fw-semibold text-uppercase">Code</label>
            <input id="origin_code" type="text" name="origin_code" maxlength="4" value="{{ old('origin_code', $product->origin_code) }}" placeholder="JP" required class="form-control text-uppercase @error('origin_code') is-invalid @enderror">
            @error('origin_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
            <label for="region" class="form-label small fw-semibold text-uppercase">Region</label>
            <input id="region" type="text" name="region" value="{{ old('region', $product->region) }}" placeholder="East Asia" required class="form-control @error('region') is-invalid @enderror">
            @error('region') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
            <label for="container_type" class="form-label small fw-semibold text-uppercase">Container</label>
            <select id="container_type" name="container_type" required class="form-select @error('container_type') is-invalid @enderror">
                <option value="{{ \App\Models\Product::CONTAINER_CAN }}" @selected(old('container_type', $product->container_type) === \App\Models\Product::CONTAINER_CAN)>Can</option>
                <option value="{{ \App\Models\Product::CONTAINER_GLASS_BOTTLE }}" @selected(old('container_type', $product->container_type) === \App\Models\Product::CONTAINER_GLASS_BOTTLE)>Glass Bottle</option>
                <option value="{{ \App\Models\Product::CONTAINER_BOTTLE }}" @selected(old('container_type', $product->container_type) === \App\Models\Product::CONTAINER_BOTTLE)>Bottle</option>
            </select>
            @error('container_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-2">
            <label for="volume_ml" class="form-label small fw-semibold text-uppercase">Volume (ml)</label>
            <input id="volume_ml" type="number" name="volume_ml" min="50" max="5000" value="{{ old('volume_ml', $product->volume_ml) }}" required class="form-control @error('volume_ml') is-invalid @enderror">
            @error('volume_ml') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-2">
            <label for="price" class="form-label small fw-semibold text-uppercase">Price ({{ config('store.currency.code', 'INR') }})</label>
            <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required class="form-control @error('price') is-invalid @enderror">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-2">
            <label for="sale_price" class="form-label small fw-semibold text-uppercase">Sale Price</label>
            <input id="sale_price" type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="form-control @error('sale_price') is-invalid @enderror" placeholder="Optional">
            @error('sale_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
            <label for="stock_quantity" class="form-label small fw-semibold text-uppercase">Stock Quantity</label>
            <input id="stock_quantity" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required class="form-control @error('stock_quantity') is-invalid @enderror">
            @error('stock_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label for="flavor_subtitle" class="form-label small fw-semibold text-uppercase">Flavor Subtitle</label>
            <input id="flavor_subtitle" type="text" name="flavor_subtitle" value="{{ old('flavor_subtitle', $product->flavor_subtitle) }}" required class="form-control @error('flavor_subtitle') is-invalid @enderror">
            @error('flavor_subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label for="short_tagline" class="form-label small fw-semibold text-uppercase">Short Tagline</label>
            <input id="short_tagline" type="text" name="short_tagline" value="{{ old('short_tagline', $product->short_tagline) }}" required class="form-control @error('short_tagline') is-invalid @enderror">
            @error('short_tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label small fw-semibold text-uppercase">Description</label>
            <textarea id="description" name="description" rows="3" required class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-7">
            <label for="ingredients" class="form-label small fw-semibold text-uppercase">Ingredients</label>
            <textarea id="ingredients" name="ingredients" rows="2" required class="form-control @error('ingredients') is-invalid @enderror">{{ old('ingredients', $product->ingredients) }}</textarea>
            @error('ingredients') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-5">
            <label for="flavor_notes" class="form-label small fw-semibold text-uppercase">Tasting Notes (Comma-Separated)</label>
            <input id="flavor_notes" type="text" name="flavor_notes" value="{{ old('flavor_notes', $product->flavor_notes) }}" required class="form-control @error('flavor_notes') is-invalid @enderror">
            @error('flavor_notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label for="accent_hex" class="form-label small fw-semibold text-uppercase">Primary Accent Hex</label>
            <input id="accent_hex" type="text" name="accent_hex" value="{{ old('accent_hex', $product->accent_hex) }}" pattern="^#[0-9A-Fa-f]{6}$" required class="form-control font-monospace @error('accent_hex') is-invalid @enderror">
            @error('accent_hex') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label for="accent_secondary_hex" class="form-label small fw-semibold text-uppercase">Secondary Gradient Hex</label>
            <input id="accent_secondary_hex" type="text" name="accent_secondary_hex" value="{{ old('accent_secondary_hex', $product->accent_secondary_hex) }}" pattern="^#[0-9A-Fa-f]{6}$" required class="form-control font-monospace @error('accent_secondary_hex') is-invalid @enderror">
            @error('accent_secondary_hex') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label for="label_accent_hex" class="form-label small fw-semibold text-uppercase">Label Block Hex</label>
            <input id="label_accent_hex" type="text" name="label_accent_hex" value="{{ old('label_accent_hex', $product->label_accent_hex) }}" pattern="^#[0-9A-Fa-f]{6}$" required class="form-control font-monospace @error('label_accent_hex') is-invalid @enderror">
            @error('label_accent_hex') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 d-flex flex-wrap gap-4 pt-2">
            <div class="form-check form-switch">
                <input id="is_active" type="checkbox" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $product->is_active))>
                <label for="is_active" class="form-check-label small fw-semibold">Active in Storefront</label>
            </div>
            <div class="form-check form-switch">
                <input id="is_featured" type="checkbox" name="is_featured" value="1" class="form-check-input" @checked(old('is_featured', $product->is_featured))>
                <label for="is_featured" class="form-check-label small fw-semibold">Featured Drink</label>
            </div>
        </div>

        <div class="col-md-6 pt-3 border-top">
            <label for="image" class="form-label small fw-semibold text-uppercase">Primary Image (JPG/PNG/WebP, max 4MB)</label>
            <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp" class="form-control @error('image') is-invalid @enderror">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if ($product->image_url)
                <div class="mt-3 d-flex align-items-center gap-3">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded border bg-light p-1" style="width: 68px; height: 68px; object-fit: contain;">
                    <span class="small text-muted">Current image preview</span>
                </div>
            @endif
        </div>

        <div class="col-md-6 pt-3 border-top">
            <label for="gallery" class="form-label small fw-semibold text-uppercase">Additional Gallery Images</label>
            <input id="gallery" type="file" name="gallery[]" multiple accept="image/png,image/jpeg,image/webp" class="form-control @error('gallery.*') is-invalid @enderror">
            <div class="form-text">Upload one or more extra photos for the product gallery.</div>
            @error('gallery.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="d-flex align-items-center gap-3 mt-4 pt-4 border-top">
        <button type="submit" class="btn btn-soif rounded-pill px-4">
            {{ $isEdit ? 'Save Changes' : 'Create Product' }}
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
    </div>
</form>

@if ($isEdit && $product->images->isNotEmpty())
    <div class="card border rounded-4 bg-white p-4">
        <h2 class="h5 font-serif fw-bold mb-3">Gallery Images</h2>
        <div class="row g-3">
            @foreach ($product->images as $img)
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="border rounded-3 p-2 text-center h-100 d-flex flex-column justify-content-between">
                        <img src="{{ $img->image_url }}" alt="{{ $img->alt_text ?: $product->name }}" class="img-fluid rounded mb-2" style="height: 110px; object-fit: contain;">
                        <div class="d-grid gap-1">
                            @if ($img->is_primary)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Primary</span>
                            @else
                                <form action="{{ route('admin.products.images.primary', [$product, $img]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-dark w-100">Set Primary</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.products.images.destroy', [$product, $img]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
