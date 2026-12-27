<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', User::ROLE_CUSTOMER)
            ->withCount('orders')
            ->withSum('orders as total_spent', 'total')
            ->latest();

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(20)->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }

    public function show(User $customer): View
    {
        if ($customer->role === User::ROLE_ADMIN) {
            abort(404);
        }

        $customer->load(['addresses', 'orders' => fn ($q) => $q->with('items')->latest()]);

        return view('admin.customers.show', compact('customer'));
    }

    public function toggleStatus(User $customer): RedirectResponse
    {
        if ($customer->role === User::ROLE_ADMIN) {
            return back()->with('error', 'Administrator accounts cannot be toggled here.');
        }

        $customer->is_active = ! ($customer->is_active ?? true);
        $customer->save();

        return back()->with('success', $customer->is_active
            ? "Customer {$customer->name} reactivated."
            : "Customer {$customer->name} deactivated.");
    }
}
