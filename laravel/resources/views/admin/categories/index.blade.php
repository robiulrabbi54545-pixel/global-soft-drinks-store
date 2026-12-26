@extends('layouts.admin')

@section('title', 'Categories — Admin')

@section('content')
    <div class="pb-6 border-b border-[#E8E2DE]">
        <h1 class="font-serif text-4xl font-light text-[#1A1A1A]">Categories</h1>
        <p class="mt-1 text-sm text-[#5C5552]">Organize your drinks into editorial flavor families.</p>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12 items-start">
        <section class="lg:col-span-5 rounded-sm border border-[#E8E2DE] bg-white p-6">
            <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Create Category</h2>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="cat-name" class="block text-xs font-semibold uppercase tracking-[0.08em]">Name</label>
                    <input id="cat-name" type="text" name="name" value="{{ old('name') }}" required class="mt-1.5 w-full rounded-sm border border-[#D4CCC6] px-3.5 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">
                    @error('name') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="cat-slug" class="block text-xs font-semibold uppercase tracking-[0.08em]">Slug (Optional)</label>
                    <input id="cat-slug" type="text" name="slug" value="{{ old('slug') }}" placeholder="auto-generated" class="mt-1.5 w-full rounded-sm border border-[#D4CCC6] px-3.5 py-2.5 font-mono text-xs focus:border-[#1A1A1A] focus:outline-none">
                    @error('slug') <p class="mt-1 text-xs text-[#991B1B]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="cat-desc" class="block text-xs font-semibold uppercase tracking-[0.08em]">Description</label>
                    <textarea id="cat-desc" name="description" rows="2" class="mt-1.5 w-full rounded-sm border border-[#D4CCC6] px-3.5 py-2.5 text-sm focus:border-[#1A1A1A] focus:outline-none">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="cat-accent" class="block text-xs font-semibold uppercase tracking-[0.08em]">Accent Hex</label>
                        <input id="cat-accent" type="text" name="accent_hex" value="{{ old('accent_hex', '#FF3B00') }}" pattern="^#[0-9A-Fa-f]{6}$" required class="mt-1.5 w-full rounded-sm border border-[#D4CCC6] px-3.5 py-2.5 font-mono text-xs focus:border-[#1A1A1A] focus:outline-none">
                    </div>
                    <div>
                        <label for="cat-order" class="block text-xs font-semibold uppercase tracking-[0.08em]">Sort Order</label>
                        <input id="cat-order" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="mt-1.5 w-full rounded-sm border border-[#D4CCC6] px-3.5 py-2.5 text-sm tabular-nums focus:border-[#1A1A1A] focus:outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full rounded-full bg-[#1A1A1A] py-2.5 text-xs font-semibold uppercase tracking-[0.12em] text-white hover:bg-[#FF3B00] transition-colors">
                    Add Category
                </button>
            </form>
        </section>

        <section class="lg:col-span-7 overflow-x-auto rounded-sm border border-[#E8E2DE] bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#E8E2DE] text-[11px] uppercase tracking-[0.08em] text-[#5C5552]">
                    <tr>
                        <th class="px-5 py-3 font-medium">Category</th>
                        <th class="px-5 py-3 font-medium text-right">Drinks</th>
                        <th class="px-5 py-3 font-medium text-right">Order</th>
                        <th class="px-5 py-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E2DE]" x-data="{ editingId: null }">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="h-3.5 w-3.5 rounded-full border border-black/10 shrink-0" style="background-color: {{ $category->accent_hex }};"></span>
                                    <div>
                                        <p class="font-medium text-[#1A1A1A]">{{ $category->name }}</p>
                                        <p class="font-mono text-[11px] text-[#5C5552]">{{ $category->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-right tabular-nums text-[#5C5552]">{{ $category->products_count }}</td>
                            <td class="px-5 py-4 text-right tabular-nums text-[#5C5552]">{{ $category->sort_order }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    @click="editingId = editingId === {{ $category->id }} ? null : {{ $category->id }}"
                                    class="text-xs font-semibold text-[#1A1A1A] hover:text-[#FF3B00]"
                                >
                                    Edit
                                </button>
                                <form
                                    action="{{ route('admin.categories.destroy', $category) }}"
                                    method="POST"
                                    class="inline ml-3"
                                    data-name="{{ $category->name }}"
                                    onsubmit="return confirm('Delete ' + this.dataset.name + '?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-[#991B1B] hover:underline">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <tr x-show="editingId === {{ $category->id }}" x-cloak class="bg-[#FAF8F6]">
                            <td colspan="4" class="px-5 py-4">
                                <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="grid gap-3 sm:grid-cols-12 items-end">
                                    @csrf
                                    @method('PUT')
                                    <div class="sm:col-span-4">
                                        <label class="block text-[10px] font-semibold uppercase tracking-[0.08em]">Name</label>
                                        <input type="text" name="name" value="{{ $category->name }}" required class="mt-1 w-full rounded-sm border border-[#D4CCC6] bg-white px-3 py-1.5 text-xs">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label class="block text-[10px] font-semibold uppercase tracking-[0.08em]">Slug</label>
                                        <input type="text" name="slug" value="{{ $category->slug }}" required class="mt-1 w-full rounded-sm border border-[#D4CCC6] bg-white px-3 py-1.5 font-mono text-xs">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-[10px] font-semibold uppercase tracking-[0.08em]">Hex</label>
                                        <input type="text" name="accent_hex" value="{{ $category->accent_hex }}" pattern="^#[0-9A-Fa-f]{6}$" required class="mt-1 w-full rounded-sm border border-[#D4CCC6] bg-white px-3 py-1.5 font-mono text-xs">
                                    </div>
                                    <div class="sm:col-span-1">
                                        <label class="block text-[10px] font-semibold uppercase tracking-[0.08em]">Order</label>
                                        <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" required class="mt-1 w-full rounded-sm border border-[#D4CCC6] bg-white px-2 py-1.5 text-xs tabular-nums">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <button type="submit" class="w-full rounded-sm bg-[#1A1A1A] px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-white hover:bg-[#FF3B00]">
                                            Save
                                        </button>
                                    </div>
                                    <input type="hidden" name="description" value="{{ $category->description }}">
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
@endsection
