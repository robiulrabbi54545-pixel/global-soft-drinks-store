<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Services\InventoryService;
use App\Services\MailNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private InventoryService $inventory,
        private MailNotificationService $mailer
    ) {}

    public function index(Request $request): View
    {
        $query = Order::with(['items', 'latestPayment'])->latest();

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $status = trim((string) $request->query('status', ''));
        if ($status !== '' && in_array($status, Order::STATUSES, true)) {
            $query->where('status', $status);
        }

        $paymentStatus = trim((string) $request->query('payment_status', ''));
        if ($paymentStatus !== '') {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders', 'search', 'status', 'paymentStatus'));
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'payments', 'user', 'inventoryMovements']);

        return view('admin.orders.show', compact('order'));
    }

    public function invoice(Order $order): View
    {
        $order->load(['items', 'latestPayment']);

        return view('orders.invoice', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
            'payment_status' => ['nullable', Rule::in([
                Order::PAYMENT_UNPAID,
                Order::PAYMENT_PENDING,
                Order::PAYMENT_PAID,
                Order::PAYMENT_FAILED,
                Order::PAYMENT_REFUNDED,
            ])],
            'cancellation_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $previousStatus = $order->status;
        $nextStatus = $validated['status'];

        DB::transaction(function () use ($order, $validated, $nextStatus): void {
            /** @var Order $locked */
            $locked = Order::with('items')->where('id', $order->id)->lockForUpdate()->firstOrFail();

            // Restore stock safely when transitioning into cancelled
            if ($nextStatus === Order::STATUS_CANCELLED && $locked->stock_deducted) {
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
                                "Admin cancelled {$locked->order_number}"
                            );
                        }
                    }
                }
                $locked->stock_deducted = false;
                $locked->cancelled_at = now();
                $locked->cancellation_reason = $validated['cancellation_reason'] ?? 'Cancelled by administrator';
            }

            $locked->status = $nextStatus;

            if (! empty($validated['payment_status'])) {
                $locked->payment_status = $validated['payment_status'];
            }

            $locked->save();
        });

        $updated = $order->fresh('items');
        $emailNote = '';
        if ($previousStatus !== $nextStatus) {
            $sent = $this->mailer->sendOrderStatusUpdated($updated, $previousStatus);
            $emailNote = $sent ? ' Customer notified via email.' : ' (Status email skipped — check SMTP configuration.)';
        }

        return back()->with('success', "Order {$order->order_number} updated to " . ucfirst($nextStatus) . ".{$emailNote}");
    }
}
