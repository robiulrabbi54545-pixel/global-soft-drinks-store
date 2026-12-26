<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = (float) Order::where('status', '!=', Order::STATUS_CANCELLED)->sum('total');
        $paidRevenue = (float) Order::where('payment_status', Order::PAYMENT_PAID)->sum('total');
        $ordersCount = Order::count();
        $pendingOrdersCount = Order::where('status', Order::STATUS_PENDING)->count();
        $productsCount = Product::count();
        $activeProductsCount = Product::active()->count();
        $categoriesCount = Category::count();

        $lowStockProducts = Product::with('category')
            ->lowStock()
            ->orderBy('stock_quantity', 'asc')
            ->take(10)
            ->get();

        $recentOrders = Order::withCount('items')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'paidRevenue',
            'ordersCount',
            'pendingOrdersCount',
            'productsCount',
            'activeProductsCount',
            'categoriesCount',
            'lowStockProducts',
            'recentOrders'
        ));
    }
}
