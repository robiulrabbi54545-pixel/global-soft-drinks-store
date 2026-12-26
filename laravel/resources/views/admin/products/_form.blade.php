<div class="grid gap-6 md:grid-cols-12">
    <div class="md:col-span-6">
        <label for="name" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Drink Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
        @error('name') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3">
        <label for="slug" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Slug (Optional)</label>
        <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="auto-generated" class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 font-mono text-xs focus:border-[#1A1A1A] focus:outline-none">
        @error('slug') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3">
        <label for="category_id" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Category</label>
        <select id="category_id" name="category_id" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-4">
        <label for="origin_country" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Origin Country</label>
        <input id="origin_country" type="text" name="origin_country" value="{{ old('origin_country', $product->origin_country) }}" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
        @error('origin_country') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="origin_code" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Code</label>
        <input id="origin_code" type="text" name="origin_code" maxlength="4" value="{{ old('origin_code', $product->origin_code) }}" placeholder="JP" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 uppercase text-sm focus:border-[#1A1A1A] focus:outline-none">
        @error('origin_code') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3">
        <label for="region" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Region</label>
        <input id="region" type="text" name="region" value="{{ old('region', $product->region) }}" placeholder="East Asia" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
        @error('region') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3">
        <label for="container_type" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Container</label>
        <select id="container_type" name="container_type" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
            <option value="can" @selected(old('container_type', $product->container_type) === 'can')>Can</option>
            <option value="glass_bottle" @selected(old('container_type', $product->container_type) === 'glass_bottle')>Glass Bottle</option>
            <option value="bottle" @selected(old('container_type', $product->container_type) === 'bottle')>Bottle</option>
        </select>
        @error('container_type') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3">
        <label for="volume_ml" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Volume (ml)</label>
        <input id="volume_ml" type="number" name="volume_ml" value="{{ old('volume_ml', $product->volume_ml) }}" min="50" max="5000" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm tabular-nums focus:border-[#1A1A1A] focus:outline-none">
        @error('volume_ml') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3">
        <label for="price" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Price ({{ config('store.currency.code') }})</label>
        <input id="price" type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" min="0.01" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm tabular-nums focus:border-[#1A1A1A] focus:outline-none">
        @error('price') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3">
        <label for="stock_quantity" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Stock Quantity</label>
        <input id="stock_quantity" type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm tabular-nums focus:border-[#1A1A1A] focus:outline-none">
        @error('stock_quantity') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3 flex items-end gap-5 pb-2">
        <label class="inline-flex items-center gap-2 text-xs font-medium cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="h-4 w-4 accent-[#FF3B00]">
            <span>Active</span>
        </label>
        <label class="inline-flex items-center gap-2 text-xs font-medium cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="h-4 w-4 accent-[#FF3B00]">
            <span>Featured</span>
        </label>
    </div>

    <div class="md:col-span-6">
        <label for="flavor_subtitle" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Flavor Subtitle</label>
        <input id="flavor_subtitle" type="text" name="flavor_subtitle" value="{{ old('flavor_subtitle', $product->flavor_subtitle) }}" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
        @error('flavor_subtitle') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-6">
        <label for="short_tagline" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Short Poetic Tagline</label>
        <input id="short_tagline" type="text" name="short_tagline" value="{{ old('short_tagline', $product->short_tagline) }}" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
        @error('short_tagline') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-12">
        <label for="description" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Description</label>
        <textarea id="description" name="description" rows="3" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">{{ old('description', $product->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-7">
        <label for="ingredients" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Ingredients</label>
        <textarea id="ingredients" name="ingredients" rows="2" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">{{ old('ingredients', $product->ingredients) }}</textarea>
        @error('ingredients') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-5">
        <label for="flavor_notes" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Tasting Notes (comma-separated)</label>
        <input id="flavor_notes" type="text" name="flavor_notes" value="{{ old('flavor_notes', $product->flavor_notes) }}" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
        @error('flavor_notes') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    {{-- Dynamic Theme Colors --}}
    <div class="md:col-span-4">
        <label for="accent_hex" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Primary Accent Hex</label>
        <input id="accent_hex" type="text" name="accent_hex" value="{{ old('accent_hex', $product->accent_hex) }}" pattern="^#[0-9A-Fa-f]{6}$" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 font-mono text-xs focus:border-[#1A1A1A] focus:outline-none">
        @error('accent_hex') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-4">
        <label for="accent_secondary_hex" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Lower Gradient Tint Hex</label>
        <input id="accent_secondary_hex" type="text" name="accent_secondary_hex" value="{{ old('accent_secondary_hex', $product->accent_secondary_hex) }}" pattern="^#[0-9A-Fa-f]{6}$" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 font-mono text-xs focus:border-[#1A1A1A] focus:outline-none">
        @error('accent_secondary_hex') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-4">
        <label for="label_accent_hex" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Label Block Hex</label>
        <input id="label_accent_hex" type="text" name="label_accent_hex" value="{{ old('label_accent_hex', $product->label_accent_hex) }}" pattern="^#[0-9A-Fa-f]{6}$" required class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-2.5 font-mono text-xs focus:border-[#1A1A1A] focus:outline-none">
        @error('label_accent_hex') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
    </div>

    {{-- Optional Uploaded Image --}}
    <div class="md:col-span-12 pt-4 border-t border-[#E8E2DE]">
        <label for="image" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Product Image Upload (Optional — JPG/PNG/WebP, max 4MB)</label>
        <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp" class="mt-2 block w-full text-sm text-[#5C5552] file:mr-4 file:rounded-full file:border file:border-[#1A1A1A] file:bg-white file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-[#1A1A1A] hover:file:bg-[#1A1A1A] hover:file:text-white">
        <p class="mt-1.5 text-xs text-[#5C5552]">If no image is uploaded, the store automatically uses <code class="font-mono">public/images/drinks/{{ $product->slug ?: '{slug}' }}.png</code> or the bespoke SVG fallback.</p>
        @error('image') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror

        @if ($product->image_path)
            <div class="mt-4 flex items-center gap-4">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-sm border border-[#E8E2DE] object-contain bg-[#FAF8F6] p-1">
                <label class="inline-flex items-center gap-2 text-xs text-[#991B1B] cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 accent-[#991B1B]">
                    <span>Remove uploaded image</span>
                </label>
            </div>
        @endif
    </div>
</div>
