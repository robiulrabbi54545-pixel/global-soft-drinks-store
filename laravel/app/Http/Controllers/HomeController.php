<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::active()
            ->featured()
            ->with(['category', 'images'])
            ->orderByDesc('updated_at')
            ->take(8)
            ->get();

        $bestSellers = Product::active()
            ->with(['category', 'images'])
            ->orderByDesc('sales_count')
            ->orderByDesc('is_featured')
            ->take(4)
            ->get();

        $latestProducts = Product::active()
            ->with(['category', 'images'])
            ->latest()
            ->take(4)
            ->get();

        $categories = Category::active()
            ->withCount(['activeProducts'])
            ->orderBy('sort_order')
            ->get();

        $totalDrinks = Product::active()->count();
        $totalCountries = Product::active()->distinct('origin_country')->count('origin_country');

        return view('home', compact(
            'featuredProducts',
            'bestSellers',
            'latestProducts',
            'categories',
            'totalDrinks',
            'totalCountries'
        ));
    }
}
