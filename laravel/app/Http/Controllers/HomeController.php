<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $heroProduct = Product::active()
            ->with('category')
            ->where('slug', 'jarritos-mandarin')
            ->first()
            ?? Product::active()->with('category')->where('slug', 'san-pellegrino-aranciata-rossa')->first()
            ?? Product::active()->with('category')->featured()->first()
            ?? Product::active()->with('category')->first();

        $featuredProducts = Product::active()
            ->with('category')
            ->featured()
            ->when($heroProduct, fn ($query) => $query->where('id', '!=', $heroProduct->id))
            ->take(6)
            ->get();

        $categories = Category::withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $regions = Product::active()
            ->select('region')
            ->selectRaw('COUNT(*) as drinks_count')
            ->groupBy('region')
            ->orderBy('region')
            ->get();

        $totalDrinks = Product::active()->count();

        return view('home', compact(
            'heroProduct',
            'featuredProducts',
            'categories',
            'regions',
            'totalDrinks'
        ));
    }
}
