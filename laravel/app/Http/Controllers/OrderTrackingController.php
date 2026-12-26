<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function index(Request $request): View
    {
        $orderNumber = trim((string) $request->query('order_number', ''));

        return view('orders.track', [
            'order' => null,
            'orderNumber' => $orderNumber,
            'email' => '',
            'notFound' => false,
        ]);
    }

    public function lookup(Request $request): View
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:180'],
        ]);

        $orderNumber = strtoupper(trim($validated['order_number']));
        $email = strtolower(trim($validated['email']));

        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->whereRaw('LOWER(customer_email) = ?', [$email])
            ->first();

        return view('orders.track', [
            'order' => $order,
            'orderNumber' => $orderNumber,
            'email' => $validated['email'],
            'notFound' => $order === null,
        ]);
    }
}
