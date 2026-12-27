@extends('layouts.app')

@section('title', 'Shop All Soft Drinks')
@section('meta_description', 'Browse and filter global craft and iconic soft drinks by region, flavor category, container type, search term, or price.')

@section('content')
<section class="bg-white border-bottom py-5">
    <div class="container">
        <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-1">The Catalog</p>
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-4">
            <h1 class="editorial-section-title mb-0">
                {{ $activeCategory ? $activeCategory->name : 'Global Soft Drinks' }}
            </h1>
            <p class="small text-muted mb-0 tabular-figures">
                Showing {{ $products->total() }} {{ $products->total() === 1 ? 'drink' : 'drinks' }}
            </p>
        </div>

        {{-- Filter Toolbar --}}
        <form action="{{ route('shop.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="catalog-search" class="visually-hidden">Search drinks</label>
                <input
                    id="catalog-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Search drink, country, SKU, or note…"
                    class="form-control rounded-pill px-4"
                >
            </div>

            <div class="col-6 col-md-2">
                <label for="catalog-region" class="visually-hidden">Filter by region</label>
                <select id="catalog-region" name="region" class="form-select rounded-pill" onchange="this.form.submit()">
                    <option value="">All regions</option>
                    @foreach ($regions as $regionOption)
                        <option value="{{ $regionOption }}" @selected($region === $regionOption)>{{ $regionOption }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="catalog-container" class="visually-hidden">Filter by container</label>
                <select id="catalog-container" name="container" class="form-select rounded-pill" onchange="this.form.submit()">
                    <option value="">All formats</option>
                    <option value="{{ \App\Models\Product::CONTAINER_CAN }}" @selected($container === \App\Models\Product::CONTAINER_CAN)>Can</option>
                    <option value="{{ \App\Models\Product::CONTAINER_GLASS_BOTTLE }}" @selected($container === \App\Models\Product::CONTAINER_GLASS_BOTTLE)>Glass Bottle</option>
                    <option value="{{ \App\Models\Product::CONTAINER_BOTTLE }}" @selected($container === \App\Models\Product::CONTAINER_BOTTLE)>Bottle</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="catalog-sort" class="visually-hidden">Sort drinks</label>
                <select id="catalog-sort" name="sort" class="form-select rounded-pill" onchange="this.form.submit()">
                    <option value="featured" @selected($sort === 'featured')>Featured</option>
                    <option value="bestsellers" @selected($sort === 'bestsellers')>Best Sellers</option>
                    <option value="name_asc" @selected($sort === 'name_asc')>Name (A–Z)</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                    <option value="newest" @selected($sort === 'newest')>Newest</option>
                </select>
            </div>

            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-soif-dark rounded-pill flex-grow-1">Apply</button>
                @if ($search !== '' || $categorySlug !== '' || $region !== '' || $container !== '' || $sort !== 'featured' || request()->boolean('in_stock') || request()->boolean('on_sale'))
                    <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary rounded-pill">Reset</a>
                @endif
            </div>

            @if ($categorySlug !== '')
                <input type="hidden" name="category" value="{{ $categorySlug }}">
            @endif

            {{-- Category filter links + quick toggles --}}
            <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2">
                <div class="d-flex flex-wrap gap-2" role="navigation" aria-label="Filter by flavor category">
                    <a
                        href="{{ route('shop.index', array_filter(['q' => $search, 'region' => $region, 'container' => $container, 'sort' => $sort])) }}"
                        class="btn btn-sm rounded-pill px-3 {{ $categorySlug === '' ? 'btn-soif-dark' : 'btn-outline-dark' }}"
                    >
                        All flavors
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('shop.index', array_filter(['category' => $category->slug, 'q' => $search, 'region' => $region, 'container' => $container, 'sort' => $sort])) }}"
                            class="btn btn-sm rounded-pill px-3 {{ $categorySlug === $category->slug ? 'btn-soif-dark' : 'btn-outline-dark' }}"
                        >
                            {{ $category->name }}
                            <span class="opacity-75 ms-1">({{ $category->active_products_count }})</span>
                        </a>
                    @endforeach
                </div>

                <div class="d-flex flex-wrap gap-3 small">
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" id="filter-in-stock" name="in_stock" value="1" @checked(request()->boolean('in_stock')) onchange="this.form.submit()">
                        <label class="form-check-label" for="filter-in-stock">In stock only</label>
                    </div>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" id="filter-on-sale" name="on_sale" value="1" @checked(request()->boolean('on_sale')) onchange="this.form.submit()">
                        <label class="form-check-label" for="filter-on-sale">On sale</label>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="container py-5">
    @if ($products->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-search fs-1 text-muted"></i>
            <h2 class="font-serif fs-2 mt-3">No drinks matched those filters</h2>
            <p class="text-muted small mb-4">Try clearing your search or choosing another region or flavor category.</p>
            <a href="{{ route('shop.index') }}" class="oval-cta text-dark">View all drinks</a>
        </div>
    @else
        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-12 col-sm-6 col-lg-3">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>

        @if ($products->hasPages())
            <div class="mt-5 pt-4 border-top d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @endif
    @endif
</section>
@endsection
