<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalSales = (float) Order::where('status', '!=', Order::STATUS_CANCELLED)->sum('total');
        $paidSales = (float) Order::where('payment_status', Order::PAYMENT_PAID)->sum('total');
        $totalOrders = Order::count();
        $pendingOrders = Order::whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])->count();
        $completedOrders = Order::where('status', Order::STATUS_DELIVERED)->count();
        $totalCustomers = User::where('role', User::ROLE_CUSTOMER)->count();
        $totalProducts = Product::count();
        $lowStockCount = Product::lowStock()->count();
        $newMessagesCount = ContactMessage::where('status', ContactMessage::STATUS_NEW)->count();

        $lowStockProducts = Product::with('category')
            ->lowStock()
            ->orderBy('stock_quantity')
            ->take(8)
            ->get();

        $recentOrders = Order::with('items')
            ->latest()
            ->take(8)
            ->get();

        // 14-day revenue series using portable Eloquent/SQL date grouping
        $startDate = now()->subDays(13)->startOfDay();
        $rawOrders = Order::where('status', '!=', Order::STATUS_CANCELLED)
            ->where('created_at', '>=', $startDate)
            ->get(['created_at', 'total']);

        $salesByDate = [];
        for ($i = 13; $i >= 0; $i--) {
            $key = now()->subDays($i)->format('Y-m-d');
            $salesByDate[$key] = ['label' => now()->subDays($i)->format('d M'), 'total' => 0.0, 'orders' => 0];
        }
        foreach ($rawOrders as $ord) {
            $key = $ord->created_at->format('Y-m-d');
            if (isset($salesByDate[$key])) {
                $salesByDate[$key]['total'] += (float) $ord->total;
                $salesByDate[$key]['orders'] += 1;
            }
        }
        $maxDailyRevenue = max(1.0, (float) collect($salesByDate)->max('total'));

        $topProducts = Product::active()
            ->orderByDesc('sales_count')
            ->take(5)
            ->get(['name', 'sku', 'sales_count', 'stock_quantity', 'price']);

        return view('admin.dashboard', compact(
            'totalSales',
            'paidSales',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalCustomers',
            'totalProducts',
            'lowStockCount',
            'newMessagesCount',
            'lowStockProducts',
            'recentOrders',
            'salesByDate',
            'maxDailyRevenue',
            'topProducts'
        ));
    }
}
