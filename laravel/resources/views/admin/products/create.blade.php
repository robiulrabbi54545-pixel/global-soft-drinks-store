@extends('layouts.admin')

@section('title', 'Add Drink — Admin')

@section('content')
    <div class="pb-6 border-b border-[#E8E2DE]">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-medium text-[#5C5552] hover:text-[#1A1A1A]">&larr; Back to Products</a>
        <h1 class="mt-2 font-serif text-4xl font-light text-[#1A1A1A]">Add new drink</h1>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="mt-8 rounded-sm border border-[#E8E2DE] bg-white p-6 lg:p-8">
        @csrf

        @include('admin.products._form')

        <div class="mt-8 pt-6 border-t border-[#E8E2DE] flex items-center gap-4">
            <button type="submit" class="rounded-full bg-[#1A1A1A] px-7 py-3 text-xs font-semibold uppercase tracking-[0.12em] text-white hover:bg-[#FF3B00] transition-colors">
                Create Drink
            </button>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-medium text-[#5C5552] hover:text-[#1A1A1A]">Cancel</a>
        </div>
    </form>
@endsection
