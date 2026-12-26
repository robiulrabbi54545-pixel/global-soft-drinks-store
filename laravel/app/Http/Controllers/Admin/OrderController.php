<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::withCount('items')->latest();

        $status = trim((string) $request->query('status', ''));
        if ($status !== '' && in_array($status, Order::STATUSES, true)) {
            $query->where('status', $status);
        }

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('order_number', 'like', '%' . $search . '%')
                    ->orWhere('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('customer_email', 'like', '%' . $search . '%');
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load('items.product', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $validated = $request->validated();
        $newStatus = $validated['status'];

        try {
            DB::transaction(function () use ($order, $newStatus, $validated) {
                /** @var Order $lockedOrder */
                $lockedOrder = Order::with('items')
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $stockDeducted = $lockedOrder->stock_deducted;

                // Restore reserved stock once when cancelling an order
                if ($newStatus === Order::STATUS_CANCELLED && $stockDeducted) {
                    foreach ($lockedOrder->items as $item) {
                        if ($item->product_id) {
                            Product::whereKey($item->product_id)
                                ->lockForUpdate()
                                ->increment('stock_quantity', $item->quantity);
                        }
                    }
                    $stockDeducted = false;
                }

                // Re-deduct stock atomically if reopening a previously cancelled order
                if ($newStatus !== Order::STATUS_CANCELLED && ! $stockDeducted) {
                    foreach ($lockedOrder->items as $item) {
                        if (! $item->product_id) {
                            continue;
                        }

                        $product = Product::whereKey($item->product_id)
                            ->lockForUpdate()
                            ->first();

                        if (! $product) {
                            continue;
                        }

                        if ($product->stock_quantity < $item->quantity) {
                            throw new RuntimeException(
                                "Cannot reopen order: insufficient stock for {$product->name} ({$product->stock_quantity} available)."
                            );
                        }

                        $product->decrement('stock_quantity', $item->quantity);
                    }
                    $stockDeducted = true;
                }

                $updates = [
                    'status' => $newStatus,
                    'stock_deducted' => $stockDeducted,
                ];

                if (! empty($validated['payment_status'])) {
                    $updates['payment_status'] = $validated['payment_status'];
                } elseif ($newStatus === Order::STATUS_DELIVERED && $lockedOrder->payment_status === Order::PAYMENT_UNPAID) {
                    $updates['payment_status'] = Order::PAYMENT_PAID;
                }

                $lockedOrder->update($updates);
            });
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', "Order {$order->order_number} updated to " . ucfirst($newStatus) . '.');
    }
}
