<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'images']);

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('origin_country', 'like', "%{$search}%");
            });
        }

        if ($cat = $request->query('category')) {
            $query->where('category_id', (int) $cat);
        }

        $products = $query->orderBy('name')->paginate(15)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories', 'search'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $product = new Product([
            'accent_hex' => '#FF3B00',
            'accent_secondary_hex' => '#FBE3D6',
            'label_accent_hex' => '#1B3BF5',
            'container_type' => Product::CONTAINER_CAN,
            'is_active' => true,
            'volume_ml' => 330,
            'stock_quantity' => 0,
        ]);

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        if ($product->stock_quantity > 0) {
            InventoryMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'quantity_change' => $product->stock_quantity,
                'stock_before' => 0,
                'stock_after' => $product->stock_quantity,
                'reason' => InventoryMovement::REASON_INITIAL,
                'notes' => 'Initial stock on product creation',
            ]);
        }

        $this->storeGalleryUploads($request, $product);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', "Product '{$product->name}' created.");
    }

    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name'], $product->id);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $previousStock = (int) $product->stock_quantity;

        if ($request->hasFile('image')) {
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        if ((int) $product->stock_quantity !== $previousStock) {
            InventoryMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'quantity_change' => (int) $product->stock_quantity - $previousStock,
                'stock_before' => $previousStock,
                'stock_after' => (int) $product->stock_quantity,
                'reason' => InventoryMovement::REASON_MANUAL_ADJUSTMENT,
                'notes' => 'Updated from product edit screen',
            ]);
        }

        $this->storeGalleryUploads($request, $product);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', "Product '{$product->name}' updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->load('images');
        foreach ($product->images as $img) {
            if ($img->image_path && Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }
        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Product '{$name}' deleted.");
    }

    public function deleteImage(Product $product, ProductImage $image): RedirectResponse
    {
        if ((int) $image->product_id !== (int) $product->id) {
            abort(404);
        }

        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();

        return back()->with('success', 'Gallery image removed.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image): RedirectResponse
    {
        if ((int) $image->product_id !== (int) $product->id) {
            abort(404);
        }

        $product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        $product->update(['image_path' => $image->image_path]);

        return back()->with('success', 'Primary product image updated.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160'],
            'sku' => [
                'nullable',
                'string',
                'max:64',
                Rule::unique('products', 'sku')->ignore($product?->id),
            ],
            'origin_country' => ['required', 'string', 'max:100'],
            'origin_code' => ['required', 'string', 'max:4'],
            'region' => ['required', 'string', 'max:80'],
            'volume_ml' => ['required', 'integer', 'min:50', 'max:5000'],
            'container_type' => ['required', Rule::in([Product::CONTAINER_CAN, Product::CONTAINER_GLASS_BOTTLE, Product::CONTAINER_BOTTLE])],
            'flavor_subtitle' => ['required', 'string', 'max:160'],
            'short_tagline' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:4000'],
            'ingredients' => ['required', 'string', 'max:2000'],
            'flavor_notes' => ['required', 'string', 'max:255'],
            'accent_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_secondary_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'label_accent_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function storeGalleryUploads(Request $request, Product $product): void
    {
        if (! $request->hasFile('gallery')) {
            return;
        }

        $nextOrder = (int) $product->images()->max('sort_order') + 1;
        foreach ($request->file('gallery') as $file) {
            if (! $file) {
                continue;
            }
            $path = $file->store('products/gallery', 'public');
            $product->images()->create([
                'image_path' => $path,
                'alt_text' => $product->name,
                'sort_order' => $nextOrder++,
                'is_primary' => false,
            ]);
        }
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'drink';
        $slug = $base;
        $counter = 2;

        while (Product::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
