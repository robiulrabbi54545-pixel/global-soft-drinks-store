@extends('layouts.admin')

@section('title', 'Add Drink')
@section('page_title', 'Add New Drink')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.products.index') }}" class="small text-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Back to Products
    </a>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="card border rounded-4 bg-white p-4 p-lg-5">
    @csrf

    @include('admin.products._form')

    <div class="mt-4 pt-4 border-top d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-soif rounded-pill px-4">Create Drink</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
    </div>
</form>
@endsection
