@props(['product'])

<article class="group flex flex-col">
    <a
        href="{{ route('shop.show', $product->slug) }}"
        class="relative flex aspect-[3/4] w-full items-center justify-center overflow-hidden rounded-sm transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1A1A1A]"
        style="background: radial-gradient(ellipse 80% 75% at 50% 62%, {{ $product->accent_secondary_hex }} 0%, color-mix(in srgb, {{ $product->accent_secondary_hex }} 65%, #FFFFFF) 65%, #F8F6F4 100%);"
        aria-label="View {{ $product->name }} from {{ $product->origin_country }}"
    >
        <x-drink-visual :product="$product" variant="card" />
    </a>

    <div class="mt-4 flex flex-1 flex-col">
        <div class="flex items-center justify-between gap-2 text-xs text-[#5C5552]">
            <span class="truncate">{{ $product->origin_country }} · {{ $product->volume_ml }} ml · {{ $product->container_label }}</span>
            @if ($product->stock_quantity === 0)
                <span class="shrink-0 font-medium text-[#991B1B]">Sold out</span>
            @elseif ($product->isLowStock())
                <span class="shrink-0 font-medium text-[#B45309]">Low stock</span>
            @endif
        </div>

        <div class="mt-1.5 flex items-baseline justify-between gap-3">
            <h3 class="font-serif text-[1.45rem] font-medium leading-tight text-[#1A1A1A]">
                <a href="{{ route('shop.show', $product->slug) }}" class="hover:underline underline-offset-4">
                    {{ $product->name }}
                </a>
            </h3>
            <span class="shrink-0 text-sm font-semibold tabular-nums text-[#1A1A1A]">
                {{ $product->formatted_price }}
            </span>
        </div>

        <p class="mt-1 line-clamp-1 text-xs text-[#5C5552]">
            {{ ucfirst(strtolower($product->flavor_subtitle)) }}
        </p>

        <div class="mt-4 pt-3 border-t border-[#E8E2DE] flex items-center justify-between gap-3">
            <a
                href="{{ route('shop.show', $product->slug) }}"
                class="text-xs font-medium text-[#1A1A1A] hover:text-[#FF3B00] transition-colors whitespace-nowrap"
            >
                Tasting notes
            </a>

            <form action="{{ route('cart.add', $product->slug) }}" method="POST" class="shrink-0">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button
                    type="submit"
                    @disabled($product->stock_quantity === 0)
                    class="rounded-full border border-[#1A1A1A] px-4 py-1.5 text-[11px] font-semibold tracking-[0.08em] uppercase text-[#1A1A1A] transition-colors duration-150 hover:bg-[#1A1A1A] hover:text-white disabled:cursor-not-allowed disabled:opacity-40 whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF3B00]"
                    aria-label="Add {{ $product->name }} to bag"
                >
                    {{ $product->stock_quantity === 0 ? 'Unavailable' : 'Add' }}
                </button>
            </form>
        </div>
    </div>
</article>
