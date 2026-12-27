<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function index(): View
    {
        return view('orders.track');
    }

    public function lookup(Request $request): View
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:180'],
        ]);

        $order = Order::with(['items.product', 'latestPayment'])
            ->where('order_number', strtoupper(trim($validated['order_number'])))
            ->whereRaw('LOWER(customer_email) = ?', [strtolower(trim($validated['email']))])
            ->first();

        return view('orders.track', [
            'order' => $order,
            'searched' => true,
            'lookupNumber' => $validated['order_number'],
            'lookupEmail' => $validated['email'],
        ]);
    }
}
