@extends('layouts.admin')

@section('title', 'Edit ' . $product->name . ' — Admin')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between pb-6 border-b border-[#E8E2DE]">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-medium text-[#5C5552] hover:text-[#1A1A1A]">&larr; Back to Products</a>
            <h1 class="mt-2 font-serif text-4xl font-light text-[#1A1A1A]">Edit {{ $product->name }}</h1>
        </div>
        <a href="{{ route('shop.show', $product->slug) }}" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-[#5C5552] underline underline-offset-4 hover:text-[#1A1A1A]">
            View on storefront
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="mt-8 rounded-sm border border-[#E8E2DE] bg-white p-6 lg:p-8">
        @csrf
        @method('PUT')

        @include('admin.products._form')

        <div class="mt-8 pt-6 border-t border-[#E8E2DE] flex items-center gap-4">
            <button type="submit" class="rounded-full bg-[#1A1A1A] px-7 py-3 text-xs font-semibold uppercase tracking-[0.12em] text-white hover:bg-[#FF3B00] transition-colors">
                Save Changes
            </button>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-medium text-[#5C5552] hover:text-[#1A1A1A]">Cancel</a>
        </div>
    </form>
@endsection
