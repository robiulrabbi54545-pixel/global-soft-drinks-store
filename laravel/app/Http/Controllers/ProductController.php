<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::active()->with(['category', 'images']);

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('origin_country', 'like', "%{$search}%")
                    ->orWhere('flavor_notes', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categorySlug = trim((string) $request->query('category', ''));
        $activeCategory = null;
        if ($categorySlug !== '') {
            $activeCategory = Category::where('slug', $categorySlug)->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        $region = trim((string) $request->query('region', ''));
        if ($region !== '') {
            $query->where('region', $region);
        }

        $container = trim((string) $request->query('container', ''));
        if (in_array($container, [Product::CONTAINER_CAN, Product::CONTAINER_GLASS_BOTTLE, Product::CONTAINER_BOTTLE], true)) {
            $query->where('container_type', $container);
        }

        $minPrice = $request->query('min_price');
        if ($minPrice !== null && is_numeric($minPrice)) {
            $query->where('price', '>=', max(0, (float) $minPrice));
        }

        $maxPrice = $request->query('max_price');
        if ($maxPrice !== null && is_numeric($maxPrice)) {
            $query->where('price', '<=', max(0, (float) $maxPrice));
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock_quantity', '>', 0);
        }

        if ($request->boolean('on_sale')) {
            $query->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price');
        }

        $sort = (string) $request->query('sort', 'featured');
        match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'name_asc' => $query->orderBy('name', 'asc'),
            'newest' => $query->latest(),
            'bestsellers' => $query->orderByDesc('sales_count')->orderByDesc('is_featured'),
            default => $query->orderByDesc('is_featured')->orderBy('name', 'asc'),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->withCount('activeProducts')->orderBy('sort_order')->get();
        $regions = Product::active()->distinct()->orderBy('region')->pluck('region');

        return view('shop.index', compact(
            'products',
            'categories',
            'activeCategory',
            'regions',
            'search',
            'categorySlug',
            'region',
            'container',
            'sort',
            'minPrice',
            'maxPrice'
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::active()
            ->with(['category', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Product::active()
            ->with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderByDesc('is_featured')
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}
