<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $product = $this->route('product');
        $productId = $product instanceof Product ? $product->id : $product;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:160',
                'alpha_dash',
                Rule::unique('products', 'slug')->ignore($productId),
            ],
            'origin_country' => ['required', 'string', 'max:100'],
            'origin_code' => ['required', 'string', 'max:4'],
            'region' => ['required', 'string', 'max:80'],
            'volume_ml' => ['required', 'integer', 'min:50', 'max:5000'],
            'container_type' => ['required', Rule::in([
                Product::CONTAINER_CAN,
                Product::CONTAINER_GLASS_BOTTLE,
                Product::CONTAINER_BOTTLE,
            ])],
            'flavor_subtitle' => ['required', 'string', 'max:160'],
            'short_tagline' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:3000'],
            'ingredients' => ['required', 'string', 'max:2000'],
            'flavor_notes' => ['required', 'string', 'max:255'],
            'accent_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_secondary_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'label_accent_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
