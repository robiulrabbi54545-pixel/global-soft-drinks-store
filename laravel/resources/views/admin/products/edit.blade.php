@extends('layouts.admin')

@section('title', 'Edit ' . $product->name)
@section('page_title', 'Edit ' . $product->name)

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
    <a href="{{ route('admin.products.index') }}" class="small text-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Back to Products
    </a>
    <a href="{{ route('shop.show', $product->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark rounded-pill px-3">
        <i class="bi bi-box-arrow-up-right me-1"></i>View on Storefront
    </a>
</div>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="card border rounded-4 bg-white p-4 p-lg-5">
    @csrf
    @method('PUT')

    @include('admin.products._form')

    <div class="mt-4 pt-4 border-top d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-soif rounded-pill px-4">Save Changes</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
    </div>
</form>
@endsection
