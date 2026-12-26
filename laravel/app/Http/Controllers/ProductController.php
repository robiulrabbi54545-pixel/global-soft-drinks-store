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
        $query = Product::active()->with('category');

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', '%' . $search . '%')
                    ->orWhere('origin_country', 'like', '%' . $search . '%')
                    ->orWhere('flavor_subtitle', 'like', '%' . $search . '%')
                    ->orWhere('flavor_notes', 'like', '%' . $search . '%');
            });
        }

        $activeCategory = trim((string) $request->query('category', ''));
        if ($activeCategory !== '') {
            $query->whereHas('category', fn ($cat) => $cat->where('slug', $activeCategory));
        }

        $activeRegion = trim((string) $request->query('region', ''));
        if ($activeRegion !== '') {
            $query->where('region', $activeRegion);
        }

        $activeSort = (string) $request->query('sort', 'featured');
        match ($activeSort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('is_featured')->orderBy('name', 'asc'),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $regions = Product::active()
            ->select('region')
            ->distinct()
            ->orderBy('region')
            ->pluck('region');

        $totalMatching = $products->total();

        return view('shop.index', compact(
            'products',
            'categories',
            'regions',
            'search',
            'activeCategory',
            'activeRegion',
            'activeSort',
            'totalMatching'
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::active()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->with('category')
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($product) {
                $query->where('category_id', $product->category_id)
                    ->orWhere('region', $product->region);
            })
            ->take(3)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
