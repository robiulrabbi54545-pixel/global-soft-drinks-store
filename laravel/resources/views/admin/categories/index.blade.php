@extends('layouts.admin')

@section('title', 'Categories')
@section('page_title', 'Categories')

@section('content')
<div class="row g-4 align-items-start">
    <div class="col-lg-5">
        <div class="card border rounded-4 bg-white p-4">
            <h2 class="h5 font-serif fw-bold mb-3">Create Category</h2>

            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="cat-name" class="form-label small fw-semibold text-uppercase">Name</label>
                    <input id="cat-name" type="text" name="name" value="{{ old('name') }}" required class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="cat-slug" class="form-label small fw-semibold text-uppercase">Slug (Optional)</label>
                    <input id="cat-slug" type="text" name="slug" value="{{ old('slug') }}" placeholder="auto-generated" class="form-control font-monospace @error('slug') is-invalid @enderror">
                    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="cat-desc" class="form-label small fw-semibold text-uppercase">Description</label>
                    <textarea id="cat-desc" name="description" rows="2" class="form-control">{{ old('description') }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="cat-accent" class="form-label small fw-semibold text-uppercase">Accent Hex</label>
                        <input id="cat-accent" type="text" name="accent_hex" value="{{ old('accent_hex', '#FF3B00') }}" pattern="^#[0-9A-Fa-f]{6}$" required class="form-control font-monospace">
                    </div>
                    <div class="col-6">
                        <label for="cat-order" class="form-label small fw-semibold text-uppercase">Sort Order</label>
                        <input id="cat-order" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-control tabular-figures">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="cat-image" class="form-label small fw-semibold text-uppercase">Image (Optional)</label>
                    <input id="cat-image" type="file" name="image" accept="image/png,image/jpeg,image/webp" class="form-control">
                </div>

                <div class="form-check form-switch mb-4">
                    <input id="cat-active" type="checkbox" name="is_active" value="1" checked class="form-check-input">
                    <label for="cat-active" class="form-check-label small fw-semibold">Active in Storefront</label>
                </div>

                <button type="submit" class="btn btn-soif w-100 rounded-pill">Add Category</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border rounded-4 bg-white overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="px-4 py-3">Category</th>
                            <th class="py-3 text-end">Drinks</th>
                            <th class="py-3 text-end">Order</th>
                            <th class="py-3">Status</th>
                            <th class="px-4 py-3 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle border flex-shrink-0" style="width: 14px; height: 14px; background-color: {{ $category->accent_hex ?: '#FF3B00' }};"></span>
                                        <div>
                                            <div class="fw-semibold">{{ $category->name }}</div>
                                            <div class="small font-monospace text-muted">{{ $category->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 text-end small text-muted tabular-figures">{{ $category->products_count }}</td>
                                <td class="py-3 text-end small text-muted tabular-figures">{{ $category->sort_order }}</td>
                                <td class="py-3">
                                    @if ($category->is_active ?? true)
                                        <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                    @else
                                        <span class="badge status-badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">Hidden</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end text-nowrap">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-dark rounded-pill px-3"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#edit-cat-{{ $category->id }}"
                                        aria-expanded="false"
                                        aria-controls="edit-cat-{{ $category->id }}"
                                    >
                                        Edit
                                    </button>
                                    <form
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST"
                                        class="d-inline"
                                        data-confirm="Delete {{ $category->name }}?"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <tr class="collapse bg-light" id="edit-cat-{{ $category->id }}">
                                <td colspan="5" class="p-3">
                                    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-md-3">
                                            <label class="form-label small fw-semibold mb-1">Name</label>
                                            <input type="text" name="name" value="{{ $category->name }}" required class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-semibold mb-1">Slug</label>
                                            <input type="text" name="slug" value="{{ $category->slug }}" required class="form-control form-control-sm font-monospace">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small fw-semibold mb-1">Hex</label>
                                            <input type="text" name="accent_hex" value="{{ $category->accent_hex }}" pattern="^#[0-9A-Fa-f]{6}$" required class="form-control form-control-sm font-monospace">
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label small fw-semibold mb-1">Order</label>
                                            <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" required class="form-control form-control-sm tabular-figures">
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-check mb-1">
                                                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="cat-act-{{ $category->id }}" @checked($category->is_active ?? true)>
                                                <label class="form-check-label small" for="cat-act-{{ $category->id }}">On</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="submit" class="btn btn-sm btn-soif-dark rounded-pill">Save</button>
                                        </div>
                                        <input type="hidden" name="description" value="{{ $category->description }}">
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-5 text-center text-muted small">No categories created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
