<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class InventoryController extends Controller
{
    public function __construct(private InventoryService $inventory) {}

    public function index(Request $request): View
    {
        $filter = (string) $request->query('filter', 'all');

        $query = Product::with('category')->orderBy('stock_quantity');
        if ($filter === 'low') {
            $query->lowStock();
        } elseif ($filter === 'out') {
            $query->where('stock_quantity', '<=', 0);
        }

        $products = $query->paginate(20)->withQueryString();
        $movements = InventoryMovement::with(['product', 'user', 'order'])
            ->latest()
            ->take(30)
            ->get();

        $lowStockCount = Product::lowStock()->count();
        $outOfStockCount = Product::where('stock_quantity', '<=', 0)->count();

        return view('admin.inventory.index', compact(
            'products',
            'movements',
            'filter',
            'lowStockCount',
            'outOfStockCount'
        ));
    }

    public function adjust(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity_change' => ['required', 'integer', 'not_in:0', 'min:-10000', 'max:10000'],
            'reason' => ['required', 'string', 'in:restock,manual_adjustment'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->inventory->adjust(
                $product,
                (int) $validated['quantity_change'],
                $validated['reason'],
                Auth::id(),
                null,
                $validated['notes'] ?? null
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Stock updated for {$product->name}.");
    }
}
