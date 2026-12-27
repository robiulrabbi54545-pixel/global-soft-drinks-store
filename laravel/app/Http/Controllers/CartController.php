<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(): View
    {
        $summary = $this->cart->summary();

        return view('cart.index', compact('summary'));
    }

    public function add(Request $request, string $slug): RedirectResponse
    {
        $product = Product::active()->where('slug', $slug)->firstOrFail();
        $quantity = max(1, min(24, (int) $request->input('quantity', 1)));

        $result = $this->cart->add($product, $quantity);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $quantity = (int) $request->input('quantity', 0);

        $result = $this->cart->update($product, $quantity);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function remove(string $slug): RedirectResponse
    {
        $product = Product::where('slug', $slug)->first();
        if ($product) {
            $this->cart->remove($product->id);
        }

        return back()->with('success', 'Item removed from your bag.');
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return back()->with('success', 'Your bag has been cleared.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'coupon_code' => ['required', 'string', 'max:40'],
        ]);

        $result = $this->cart->applyCoupon($data['coupon_code']);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->cart->removeCoupon();

        return back()->with('success', 'Coupon removed.');
    }
}
