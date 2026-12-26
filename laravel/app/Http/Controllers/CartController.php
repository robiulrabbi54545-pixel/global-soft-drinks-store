<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function index(): View
    {
        $summary = $this->cart->summary();

        return view('cart.index', [
            'items' => $summary['items'],
            'itemCount' => $summary['item_count'],
            'subtotal' => $summary['subtotal'],
            'deliveryFee' => $summary['delivery_fee'],
            'freeDeliveryThreshold' => $summary['free_delivery_threshold'],
            'freeDeliveryRemaining' => $summary['free_delivery_remaining'],
            'total' => $summary['total'],
            'adjustments' => $summary['adjustments'],
        ]);
    }

    public function add(Request $request, string $slug): RedirectResponse
    {
        $product = Product::active()->where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:24'],
        ]);

        $result = $this->cart->add($product, (int) ($validated['quantity'] ?? 1));

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:24'],
        ]);

        $result = $this->cart->update($product, (int) $validated['quantity']);

        return redirect()
            ->route('cart.index')
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function remove(string $slug): RedirectResponse
    {
        $product = Product::where('slug', $slug)->first();

        if ($product) {
            $this->cart->remove($product->id);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item removed from your bag.');
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Your bag has been cleared.');
    }
}
