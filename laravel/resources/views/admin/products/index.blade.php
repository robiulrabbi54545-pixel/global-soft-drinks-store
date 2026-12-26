@extends('layouts.admin')

@section('title', 'Products — Admin')

@section('content')
    @php
        $symbol = (string) config('store.currency.symbol', '$');
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between pb-6 border-b border-[#E8E2DE]">
        <div>
            <h1 class="font-serif text-4xl font-light text-[#1A1A1A]">Products</h1>
            <p class="mt-1 text-sm text-[#5C5552] tabular-nums">{{ $products->total() }} drinks matching current filter</p>
        </div>

        <a
            href="{{ route('admin.products.create') }}"
            class="rounded-full bg-[#1A1A1A] px-6 py-2.5 text-xs font-semibold uppercase tracking-[0.1em] text-white hover:bg-[#FF3B00] transition-colors self-start sm:self-auto"
        >
            Add Drink
        </a>
    </div>

    <form action="{{ route('admin.products.index') }}" method="GET" class="mt-6 flex flex-wrap items-center gap-3">
        <label for="admin-product-search" class="sr-only">Search drinks</label>
        <input
            id="admin-product-search"
            type="search"
            name="search"
            value="{{ $search }}"
            placeholder="Search name, origin, or slug…"
            class="w-full sm:w-80 rounded-sm border border-[#D4CCC6] bg-white px-4 py-2 text-sm focus:border-[#1A1A1A] focus:outline-none"
        >
        <button type="submit" class="rounded-sm bg-[#1A1A1A] px-4 py-2 text-xs font-semibold uppercase tracking-[0.08em] text-white hover:bg-[#FF3B00]">
            Search
        </button>
        <a
            href="{{ route('admin.products.index', ['stock' => 'low']) }}"
            class="rounded-sm border border-[#D4CCC6] bg-white px-4 py-2 text-xs font-medium text-[#5C5552] hover:border-[#1A1A1A] hover:text-[#1A1A1A]"
        >
            Low stock only
        </a>
        @if ($search !== '' || request('stock') === 'low')
            <a href="{{ route('admin.products.index') }}" class="text-xs text-[#5C5552] underline underline-offset-4">Reset</a>
        @endif
    </form>

    <div class="mt-6 overflow-x-auto rounded-sm border border-[#E8E2DE] bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#E8E2DE] text-[11px] uppercase tracking-[0.08em] text-[#5C5552]">
                <tr>
                    <th class="px-5 py-3 font-medium">Drink</th>
                    <th class="px-5 py-3 font-medium">Category</th>
                    <th class="px-5 py-3 font-medium">Origin</th>
                    <th class="px-5 py-3 font-medium text-right">Price</th>
                    <th class="px-5 py-3 font-medium text-right">Stock</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8E2DE]">
                @forelse ($products as $product)
                    <tr class="hover:bg-[#FAF8F6]">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <span
                                    class="h-4 w-4 shrink-0 rounded-full border border-black/10"
                                    style="background-color: {{ $product->accent_hex }};"
                                    aria-hidden="true"
                                ></span>
                                <div>
                                    <p class="font-medium text-[#1A1A1A]">{{ $product->name }}</p>
                                    <p class="font-mono text-[11px] text-[#5C5552]">{{ $product->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-[#5C5552]">{{ $product->category?->name }}</td>
                        <td class="px-5 py-3.5 text-[#5C5552]">{{ $product->origin_country }} · {{ $product->volume_ml }}ml</td>
                        <td class="px-5 py-3.5 text-right tabular-nums font-medium">{{ $symbol }}{{ number_format((float) $product->price, 2) }}</td>
                        <td class="px-5 py-3.5 text-right tabular-nums font-semibold {{ $product->stock_quantity === 0 ? 'text-[#991B1B]' : ($product->isLowStock() ? 'text-[#B45309]' : 'text-[#1A1A1A]') }}">
                            {{ $product->stock_quantity }}
                        </td>
                        <td class="px-5 py-3.5 text-xs text-[#5C5552]">
                            {{ $product->is_active ? 'Active' : 'Hidden' }}
                            @if ($product->is_featured)
                                · Featured
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold text-[#1A1A1A] hover:text-[#FF3B00]">
                                Edit
                            </a>
                            <form
                                action="{{ route('admin.products.destroy', $product) }}"
                                method="POST"
                                class="inline ml-3"
                                data-name="{{ $product->name }}"
                                onsubmit="return confirm('Delete ' + this.dataset.name + '?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-[#991B1B] hover:underline">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-sm text-[#5C5552]">No drinks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection
