<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label small fw-semibold text-uppercase">Drink Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="slug" class="form-label small fw-semibold text-uppercase">Slug (Optional)</label>
        <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="auto-generated" class="form-control font-monospace @error('slug') is-invalid @enderror">
        @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="category_id" class="form-label small fw-semibold text-uppercase">Category</label>
        <select id="category_id" name="category_id" required class="form-select @error('category_id') is-invalid @enderror">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="origin_country" class="form-label small fw-semibold text-uppercase">Origin Country</label>
        <input id="origin_country" type="text" name="origin_country" value="{{ old('origin_country', $product->origin_country) }}" required class="form-control @error('origin_country') is-invalid @enderror">
        @error('origin_country') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-2">
        <label for="origin_code" class="form-label small fw-semibold text-uppercase">Code</label>
        <input id="origin_code" type="text" name="origin_code" maxlength="4" value="{{ old('origin_code', $product->origin_code) }}" placeholder="JP" required class="form-control text-uppercase @error('origin_code') is-invalid @enderror">
        @error('origin_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="region" class="form-label small fw-semibold text-uppercase">Region</label>
        <input id="region" type="text" name="region" value="{{ old('region', $product->region) }}" placeholder="East Asia" required class="form-control @error('region') is-invalid @enderror">
        @error('region') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="container_type" class="form-label small fw-semibold text-uppercase">Container</label>
        <select id="container_type" name="container_type" required class="form-select @error('container_type') is-invalid @enderror">
            <option value="can" @selected(old('container_type', $product->container_type) === 'can')>Can</option>
            <option value="glass_bottle" @selected(old('container_type', $product->container_type) === 'glass_bottle')>Glass Bottle</option>
            <option value="bottle" @selected(old('container_type', $product->container_type) === 'bottle')>Bottle</option>
        </select>
        @error('container_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="volume_ml" class="form-label small fw-semibold text-uppercase">Volume (ml)</label>
        <input id="volume_ml" type="number" name="volume_ml" value="{{ old('volume_ml', $product->volume_ml) }}" min="50" max="5000" required class="form-control tabular-figures @error('volume_ml') is-invalid @enderror">
        @error('volume_ml') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="price" class="form-label small fw-semibold text-uppercase">Price ({{ config('store.currency.code', 'INR') }})</label>
        <input id="price" type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" min="0.01" required class="form-control tabular-figures @error('price') is-invalid @enderror">
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="stock_quantity" class="form-label small fw-semibold text-uppercase">Stock Quantity</label>
        <input id="stock_quantity" type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required class="form-control tabular-figures @error('stock_quantity') is-invalid @enderror">
        @error('stock_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 d-flex align-items-end gap-3 pb-2">
        <div class="form-check form-switch mb-0">
            <input id="is_active" type="checkbox" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $product->is_active))>
            <label for="is_active" class="form-check-label small fw-semibold">Active</label>
        </div>
        <div class="form-check form-switch mb-0">
            <input id="is_featured" type="checkbox" name="is_featured" value="1" class="form-check-input" @checked(old('is_featured', $product->is_featured))>
            <label for="is_featured" class="form-check-label small fw-semibold">Featured</label>
        </div>
    </div>

    <div class="col-md-6">
        <label for="flavor_subtitle" class="form-label small fw-semibold text-uppercase">Flavor Subtitle</label>
        <input id="flavor_subtitle" type="text" name="flavor_subtitle" value="{{ old('flavor_subtitle', $product->flavor_subtitle) }}" required class="form-control @error('flavor_subtitle') is-invalid @enderror">
        @error('flavor_subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="short_tagline" class="form-label small fw-semibold text-uppercase">Short Poetic Tagline</label>
        <input id="short_tagline" type="text" name="short_tagline" value="{{ old('short_tagline', $product->short_tagline) }}" required class="form-control @error('short_tagline') is-invalid @enderror">
        @error('short_tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label small fw-semibold text-uppercase">Description</label>
        <textarea id="description" name="description" rows="3" required class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-7">
        <label for="ingredients" class="form-label small fw-semibold text-uppercase">Ingredients</label>
        <textarea id="ingredients" name="ingredients" rows="2" required class="form-control @error('ingredients') is-invalid @enderror">{{ old('ingredients', $product->ingredients) }}</textarea>
        @error('ingredients') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-5">
        <label for="flavor_notes" class="form-label small fw-semibold text-uppercase">Tasting Notes (comma-separated)</label>
        <input id="flavor_notes" type="text" name="flavor_notes" value="{{ old('flavor_notes', $product->flavor_notes) }}" required class="form-control @error('flavor_notes') is-invalid @enderror">
        @error('flavor_notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="accent_hex" class="form-label small fw-semibold text-uppercase">Primary Accent Hex</label>
        <input id="accent_hex" type="text" name="accent_hex" value="{{ old('accent_hex', $product->accent_hex) }}" pattern="^#[0-9A-Fa-f]{6}$" required class="form-control font-monospace @error('accent_hex') is-invalid @enderror">
        @error('accent_hex') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="accent_secondary_hex" class="form-label small fw-semibold text-uppercase">Lower Gradient Tint Hex</label>
        <input id="accent_secondary_hex" type="text" name="accent_secondary_hex" value="{{ old('accent_secondary_hex', $product->accent_secondary_hex) }}" pattern="^#[0-9A-Fa-f]{6}$" required class="form-control font-monospace @error('accent_secondary_hex') is-invalid @enderror">
        @error('accent_secondary_hex') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="label_accent_hex" class="form-label small fw-semibold text-uppercase">Label Block Hex</label>
        <input id="label_accent_hex" type="text" name="label_accent_hex" value="{{ old('label_accent_hex', $product->label_accent_hex) }}" pattern="^#[0-9A-Fa-f]{6}$" required class="form-control font-monospace @error('label_accent_hex') is-invalid @enderror">
        @error('label_accent_hex') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 pt-3 border-top">
        <label for="image" class="form-label small fw-semibold text-uppercase">Product Image Upload (Optional — JPG/PNG/WebP, max 4MB)</label>
        <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp" class="form-control @error('image') is-invalid @enderror">
        <div class="form-text">If no image is uploaded, the store automatically uses <code>public/images/drinks/{{ $product->slug ?: '{slug}' }}.png</code> or the bespoke SVG fallback.</div>
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

        @if ($product->image_path)
            <div class="mt-3 d-flex align-items-center gap-3">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded border bg-light p-1" style="width: 64px; height: 64px; object-fit: contain;">
                <div class="form-check mb-0">
                    <input id="remove_image" type="checkbox" name="remove_image" value="1" class="form-check-input">
                    <label for="remove_image" class="form-check-label small text-danger">Remove uploaded image</label>
                </div>
            </div>
        @endif
    </div>
</div>
