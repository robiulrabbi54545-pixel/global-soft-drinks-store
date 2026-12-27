@props(['product'])

<div class="card product-card h-100 p-2">
    <a href="{{ route('shop.show', $product->slug) }}" class="text-decoration-none">
        <div class="product-stage drink-svg-stage" style="background: linear-gradient(155deg, {{ $product->accent_secondary_hex ?: '#FBE3D6' }} 0%, #FFFFFF 100%);">
            @if($product->is_on_sale)
                <span class="badge bg-primary position-absolute top-0 start-0 m-2">SALE</span>
            @endif
            @if($product->stock_quantity <= 0)
                <span class="badge bg-dark position-absolute top-0 end-0 m-2">Sold Out</span>
            @elseif($product->isLowStock())
                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">Low Stock</span>
            @endif
            <x-drink-visual :product="$product" variant="card" />
        </div>
    </a>

    <div class="card-body d-flex flex-column px-2 pb-2 pt-3">
        <div class="d-flex justify-content-between align-items-center small text-muted mb-1">
            <span>{{ $product->origin_country }} &middot; {{ $product->volume_ml }}ml</span>
            <span class="badge bg-light text-dark border">{{ $product->origin_code }}</span>
        </div>

        <h3 class="h6 fw-bold mb-1">
            <a href="{{ route('shop.show', $product->slug) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
        </h3>
        <p class="small text-muted mb-3 flex-grow-1">{{ $product->short_tagline }}</p>

        <div class="d-flex align-items-center justify-content-between gap-2 mt-auto">
            <div>
                <span class="fw-bold fs-6">{{ $product->formatted_effective_price }}</span>
                @if($product->is_on_sale)
                    <span class="price-strike ms-1">{{ $product->formatted_price }}</span>
                @endif
            </div>

            @if($product->stock_quantity > 0)
                <form action="{{ route('cart.add', $product->slug) }}" method="POST">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-sm btn-soif-dark px-3">
                        <i class="bi bi-bag-plus me-1"></i>Add
                    </button>
                </form>
            @else
                <button type="button" class="btn btn-sm btn-outline-secondary" disabled>Out of Stock</button>
            @endif
        </div>
    </div>
</div>
