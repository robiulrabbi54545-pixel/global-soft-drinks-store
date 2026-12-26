@php
    $storeName = strtolower((string) config('store.name', 'soif'));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin — ' . config('store.name', 'soif'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F6] text-[#1A1A1A] antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:flex">
        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-40 w-64 border-r border-[#E8E2DE] bg-white flex flex-col transition-transform duration-200 lg:static lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="px-6 py-6 border-b border-[#E8E2DE] flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="font-serif text-3xl font-medium leading-none tracking-[-0.04em] text-[#1A1A1A]">
                    {{ $storeName }}
                </a>
                <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Admin</span>
            </div>

            <nav aria-label="Admin" class="flex-1 px-4 py-6 space-y-1 text-sm font-medium">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="block rounded-sm px-3 py-2.5 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#1A1A1A] text-white' : 'text-[#5C5552] hover:bg-[#F5F2EF] hover:text-[#1A1A1A]' }}"
                >
                    Dashboard
                </a>
                <a
                    href="{{ route('admin.products.index') }}"
                    class="block rounded-sm px-3 py-2.5 transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-[#1A1A1A] text-white' : 'text-[#5C5552] hover:bg-[#F5F2EF] hover:text-[#1A1A1A]' }}"
                >
                    Products
                </a>
                <a
                    href="{{ route('admin.categories.index') }}"
                    class="block rounded-sm px-3 py-2.5 transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#1A1A1A] text-white' : 'text-[#5C5552] hover:bg-[#F5F2EF] hover:text-[#1A1A1A]' }}"
                >
                    Categories
                </a>
                <a
                    href="{{ route('admin.orders.index') }}"
                    class="block rounded-sm px-3 py-2.5 transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-[#1A1A1A] text-white' : 'text-[#5C5552] hover:bg-[#F5F2EF] hover:text-[#1A1A1A]' }}"
                >
                    Orders
                </a>
            </nav>

            <div class="border-t border-[#E8E2DE] px-6 py-5 space-y-3 text-xs">
                <a href="{{ route('home') }}" class="block text-[#5C5552] hover:text-[#1A1A1A]">
                    &larr; View Storefront
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[#5C5552] hover:text-[#991B1B]">
                        Sign out ({{ auth()->user()->name }})
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            {{-- Mobile Topbar --}}
            <header class="lg:hidden sticky top-0 z-30 flex items-center justify-between border-b border-[#E8E2DE] bg-white px-5 py-4">
                <a href="{{ route('admin.dashboard') }}" class="font-serif text-2xl font-medium tracking-[-0.04em]">{{ $storeName }}</a>
                <button
                    type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    class="rounded-sm border border-[#D4CCC6] px-3 py-1.5 text-xs font-medium"
                >
                    Menu
                </button>
            </header>

            <main class="flex-1 px-6 py-8 lg:px-10 lg:py-10 max-w-[1280px] w-full mx-auto">
                @if (session('success'))
                    <div role="status" class="mb-6 rounded-sm border border-[#15803D]/25 bg-[#F0FDF4] px-4 py-3 text-sm text-[#166534]">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-6 rounded-sm border border-[#991B1B]/25 bg-[#FEF2F2] px-4 py-3 text-sm text-[#991B1B]">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile Backdrop --}}
    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-black/30 lg:hidden"
    ></div>
</body>
</html>
