@extends('layouts.admin')

@section('title', 'Inventory Management')
@section('page_title', 'Inventory')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card p-3">
            <div class="small text-uppercase fw-semibold text-muted">Low Stock Drinks</div>
            <div class="h2 font-serif fw-bold text-warning mb-0 mt-1">{{ $lowStockCount }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card p-3">
            <div class="small text-uppercase fw-semibold text-muted">Out of Stock</div>
            <div class="h2 font-serif fw-bold text-danger mb-0 mt-1">{{ $outOfStockCount }}</div>
        </div>
    </div>
    <div class="col-md-4 d-flex align-items-center justify-content-md-end gap-2">
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-sm {{ $filter === 'all' ? 'btn-soif-dark' : 'btn-outline-dark' }} rounded-pill px-3">All</a>
        <a href="{{ route('admin.inventory.index', ['filter' => 'low']) }}" class="btn btn-sm {{ $filter === 'low' ? 'btn-warning' : 'btn-outline-warning' }} rounded-pill px-3">Low Stock</a>
        <a href="{{ route('admin.inventory.index', ['filter' => 'out']) }}" class="btn btn-sm {{ $filter === 'out' ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill px-3">Out of Stock</a>
    </div>
</div>

<div class="card border rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white py-3 px-4 border-bottom">
        <h2 class="h5 font-serif fw-bold mb-0">Stock Levels &amp; Quick Adjustments</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th class="px-4 py-3">Product</th>
                    <th class="py-3">SKU</th>
                    <th class="py-3 text-center">On Hand</th>
                    <th class="px-4 py-3">Adjust Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <div class="small text-muted">{{ $product->category?->name }} &middot; {{ $product->volume_ml }}ml</div>
                        </td>
                        <td class="py-3 small font-monospace text-muted">{{ $product->sku ?: '—' }}</td>
                        <td class="py-3 text-center">
                            @if ($product->stock_quantity <= 0)
                                <span class="badge status-badge bg-danger-subtle text-danger border border-danger-subtle">{{ $product->stock_quantity }}</span>
                            @elseif ($product->isLowStock())
                                <span class="badge status-badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">{{ $product->stock_quantity }}</span>
                            @else
                                <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">{{ $product->stock_quantity }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form action="{{ route('admin.inventory.adjust', $product) }}" method="POST" class="row g-2 align-items-center">
                                @csrf
                                <div class="col-4 col-md-2">
                                    <input type="number" name="quantity_change" required placeholder="+10" class="form-control form-control-sm">
                                </div>
                                <div class="col-8 col-md-3">
                                    <select name="reason" required class="form-select form-select-sm">
                                        <option value="restock">Restock</option>
                                        <option value="manual_adjustment">Manual Adj.</option>
                                    </select>
                                </div>
                                <div class="col-8 col-md-4">
                                    <input type="text" name="notes" maxlength="255" placeholder="Note (optional)" class="form-control form-control-sm">
                                </div>
                                <div class="col-4 col-md-3">
                                    <button type="submit" class="btn btn-sm btn-soif-dark w-100 rounded-pill">Update</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-5 text-center text-muted small">No products match this filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($products->hasPages())
        <div class="p-3 border-top">
            {{ $products->links() }}
        </div>
    @endif
</div>

<div class="card border rounded-4 bg-white overflow-hidden">
    <div class="card-header bg-white py-3 px-4 border-bottom">
        <h2 class="h5 font-serif fw-bold mb-0">Recent Stock Movements</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th class="px-4 py-2">When</th>
                    <th class="py-2">Product</th>
                    <th class="py-2">Reason</th>
                    <th class="py-2 text-center">Change</th>
                    <th class="py-2 text-center">Before &rarr; After</th>
                    <th class="py-2">By / Order</th>
                    <th class="px-4 py-2">Notes</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($movements as $move)
                    <tr>
                        <td class="px-4 py-2 text-muted text-nowrap">{{ $move->created_at?->format('d M, H:i') }}</td>
                        <td class="py-2 fw-semibold">{{ $move->product?->name ?? 'Deleted product' }}</td>
                        <td class="py-2 text-capitalize">{{ str_replace('_', ' ', $move->reason) }}</td>
                        <td class="py-2 text-center fw-bold {{ $move->quantity_change > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $move->quantity_change > 0 ? '+' . $move->quantity_change : $move->quantity_change }}
                        </td>
                        <td class="py-2 text-center text-muted">{{ $move->stock_before }} &rarr; {{ $move->stock_after }}</td>
                        <td class="py-2">
                            @if ($move->order)
                                <a href="{{ route('admin.orders.show', $move->order) }}" class="font-monospace text-decoration-none">{{ $move->order->order_number }}</a>
                            @else
                                {{ $move->user?->name ?? 'System' }}
                            @endif
                        </td>
                        <td class="px-4 py-2 text-muted">{{ $move->notes ?: '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-muted">No stock movement records yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
