@extends('layouts.app')

@section('title', 'Shop All Soft Drinks — ' . config('store.name', 'soif'))
@section('meta_description', 'Browse and filter all 25 global craft and iconic soft drinks by region, flavor category, search term, or price.')

@section('content')
    <section class="border-b border-[#E8E2DE] bg-[#FAF8F6]">
        <div class="mx-auto max-w-[1380px] px-6 py-14 lg:px-12 lg:py-20">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">The Catalog</p>
            <div class="mt-2 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <h1 class="font-serif text-[clamp(2.5rem,4.6vw,4rem)] font-light leading-none text-[#1A1A1A]">
                    Global Soft Drinks
                </h1>
                <p class="text-sm text-[#5C5552] tabular-nums">
                    Showing {{ $totalMatching }} {{ $totalMatching === 1 ? 'drink' : 'drinks' }}
                </p>
            </div>

            {{-- Filter Toolbar --}}
            <form action="{{ route('shop.index') }}" method="GET" class="mt-10 space-y-6">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-5">
                        <label for="catalog-search" class="sr-only">Search drinks</label>
                        <input
                            id="catalog-search"
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search by drink, country, or tasting note…"
                            class="w-full rounded-full border border-[#D4CCC6] bg-white px-5 py-3 text-sm text-[#1A1A1A] placeholder:text-[#8C837D] focus:border-[#1A1A1A] focus:outline-none"
                        >
                    </div>

                    <div class="md:col-span-3">
                        <label for="catalog-region" class="sr-only">Filter by region</label>
                        <select
                            id="catalog-region"
                            name="region"
                            onchange="this.form.submit()"
                            class="w-full rounded-full border border-[#D4CCC6] bg-white px-5 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                        >
                            <option value="">All regions</option>
                            @foreach ($regions as $region)
                                <option value="{{ $region }}" @selected($activeRegion === $region)>
                                    {{ $region }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="catalog-sort" class="sr-only">Sort drinks</label>
                        <select
                            id="catalog-sort"
                            name="sort"
                            onchange="this.form.submit()"
                            class="w-full rounded-full border border-[#D4CCC6] bg-white px-5 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                        >
                            <option value="featured" @selected($activeSort === 'featured')>Featured</option>
                            <option value="name_asc" @selected($activeSort === 'name_asc')>Name (A–Z)</option>
                            <option value="price_asc" @selected($activeSort === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected($activeSort === 'price_desc')>Price: High to Low</option>
                            <option value="newest" @selected($activeSort === 'newest')>Newest</option>
                        </select>
                    </div>

                    <div class="md:col-span-2 flex gap-2">
                        <button
                            type="submit"
                            class="flex-1 rounded-full bg-[#1A1A1A] px-5 py-3 text-xs font-semibold uppercase tracking-[0.1em] text-white transition-colors hover:bg-[#FF3B00] whitespace-nowrap"
                        >
                            Apply
                        </button>
                        @if ($search !== '' || $activeCategory !== '' || $activeRegion !== '' || $activeSort !== 'featured')
                            <a
                                href="{{ route('shop.index') }}"
                                class="inline-flex items-center justify-center rounded-full border border-[#D4CCC6] bg-white px-4 py-3 text-xs font-medium text-[#5C5552] hover:border-[#1A1A1A] hover:text-[#1A1A1A] whitespace-nowrap"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </div>

                @if ($activeCategory !== '')
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif

                {{-- Interactive Flavor Category Filter Controls --}}
                <div class="flex flex-wrap items-center gap-2 pt-2" role="tablist" aria-label="Filter by flavor category">
                    <a
                        href="{{ route('shop.index', array_filter(['search' => $search, 'region' => $activeRegion, 'sort' => $activeSort])) }}"
                        class="rounded-full border px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap {{ $activeCategory === '' ? 'border-[#1A1A1A] bg-[#1A1A1A] text-white' : 'border-[#D4CCC6] bg-white text-[#5C5552] hover:border-[#1A1A1A] hover:text-[#1A1A1A]' }}"
                    >
                        All flavors
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('shop.index', array_filter(['category' => $category->slug, 'search' => $search, 'region' => $activeRegion, 'sort' => $activeSort])) }}"
                            class="rounded-full border px-4 py-2 text-xs font-medium transition-colors whitespace-nowrap {{ $activeCategory === $category->slug ? 'border-[#1A1A1A] bg-[#1A1A1A] text-white' : 'border-[#D4CCC6] bg-white text-[#5C5552] hover:border-[#1A1A1A] hover:text-[#1A1A1A]' }}"
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-[1380px] px-6 py-16 lg:px-12 lg:py-20">
        @if ($products->isEmpty())
            <div class="py-24 text-center">
                <h2 class="font-serif text-3xl font-light text-[#1A1A1A]">No drinks matched those filters</h2>
                <p class="mt-3 text-sm text-[#5C5552]">Try clearing your search or choosing another region or flavor category.</p>
                <a
                    href="{{ route('shop.index') }}"
                    class="oval-cta mt-8 border-[#1A1A1A] text-[#1A1A1A] hover:bg-[#1A1A1A] hover:text-white"
                >
                    View all drinks
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-16 pt-8 border-t border-[#E8E2DE]">
                {{ $products->links() }}
            </div>
        @endif
    </section>
@endsection
