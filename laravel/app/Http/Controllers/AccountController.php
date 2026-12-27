<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Services\InventoryService;
use App\Services\MailNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(
        private InventoryService $inventory,
        private MailNotificationService $mailer
    ) {}

    public function dashboard(): View
    {
        $user = Auth::user();
        $recentOrders = $user->orders()->with('items')->latest()->take(5)->get();
        $orderCount = $user->orders()->count();
        $totalSpent = (float) $user->orders()->where('status', '!=', Order::STATUS_CANCELLED)->sum('total');
        $addressCount = $user->addresses()->count();

        return view('account.dashboard', compact('user', 'recentOrders', 'orderCount', 'totalSpent', 'addressCount'));
    }

    public function profile(): View
    {
        $user = Auth::user();
        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();

        return view('account.profile', compact('user', 'addresses'));
    }

    public function orders(): View
    {
        $orders = Auth::user()->orders()->with(['items', 'latestPayment'])->latest()->paginate(10);

        return view('account.orders', compact('orders'));
    }

    public function showOrder(Order $order): View
    {
        Gate::authorize('view', $order);
        $order->load(['items.product', 'payments']);

        return view('account.order-show', compact('order'));
    }

    public function invoice(Order $order): View
    {
        Gate::authorize('view', $order);
        $order->load(['items', 'latestPayment']);

        return view('orders.invoice', compact('order'));
    }

    public function cancelOrder(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $previousStatus = $order->status;

        DB::transaction(function () use ($order, $data): void {
            /** @var Order $locked */
            $locked = Order::with('items')->where('id', $order->id)->lockForUpdate()->firstOrFail();

            if (! $locked->canCancel()) {
                return;
            }

            if ($locked->stock_deducted) {
                foreach ($locked->items as $item) {
                    if ($item->product_id) {
                        $product = Product::find($item->product_id);
                        if ($product) {
                            $this->inventory->adjust(
                                $product,
                                $item->quantity,
                                InventoryMovement::REASON_ORDER_CANCELLATION,
                                Auth::id(),
                                $locked,
                                "Customer cancelled {$locked->order_number}"
                            );
                        }
                    }
                }
            }

            $locked->update([
                'status' => Order::STATUS_CANCELLED,
                'stock_deducted' => false,
                'cancelled_at' => now(),
                'cancellation_reason' => isset($data['reason']) ? trim((string) $data['reason']) : 'Cancelled by customer',
            ]);
        });

        $this->mailer->sendOrderStatusUpdated($order->fresh('items'), $previousStatus);

        return back()->with('success', "Order {$order->order_number} has been cancelled.");
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'recipient_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:40'],
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        $makeDefault = $request->boolean('is_default') || $user->addresses()->count() === 0;

        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create(array_merge($validated, [
            'is_default' => $makeDefault,
        ]));

        return back()->with('success', 'Delivery address saved.');
    }

    public function deleteAddress(Address $address): RedirectResponse
    {
        Gate::authorize('delete', $address);
        $address->delete();

        return back()->with('success', 'Address removed.');
    }
}
