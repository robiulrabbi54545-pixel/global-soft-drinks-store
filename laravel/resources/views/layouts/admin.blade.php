<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Panel') — {{ config('store.legal_name', 'Global Soft Drinks Store') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="admin-shell">
    <div class="d-flex">
        {{-- Desktop Sidebar --}}
        <aside class="admin-sidebar d-none d-lg-flex flex-column p-3 no-print">
            <a href="{{ route('admin.dashboard') }}" class="brand-wordmark text-white mb-1 px-2">{{ config('store.name', 'soif') }}<span class="text-primary">.</span></a>
            <div class="small text-secondary px-2 mb-4">Admin Console</div>

            <nav class="nav flex-column gap-1 flex-grow-1">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-cup-straw"></i>Products</a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="bi bi-grid"></i>Categories</a>
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i>Orders</a>
                <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}"><i class="bi bi-people"></i>Customers</a>
                <a class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}" href="{{ route('admin.inventory.index') }}"><i class="bi bi-boxes"></i>Inventory</a>
                <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}"><i class="bi bi-ticket-perforated"></i>Coupons</a>
                <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}"><i class="bi bi-envelope"></i>Messages</a>
                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}"><i class="bi bi-gear"></i>Settings</a>
            </nav>

            <div class="border-top border-secondary border-opacity-25 pt-3 mt-3 d-grid gap-2">
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-shop me-1"></i>View Storefront</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Sign Out</button>
                </form>
            </div>
        </aside>

        {{-- Offcanvas Mobile Sidebar --}}
        <div class="offcanvas offcanvas-start bg-dark text-white no-print" tabindex="-1" id="adminOffcanvas" aria-labelledby="adminOffcanvasLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title font-serif" id="adminOffcanvasLabel">{{ config('store.name', 'soif') }}. Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column gap-1">
                <a class="btn btn-sm text-start text-white {{ request()->routeIs('admin.dashboard') ? 'btn-primary' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="btn btn-sm text-start text-white {{ request()->routeIs('admin.products.*') ? 'btn-primary' : '' }}" href="{{ route('admin.products.index') }}">Products</a>
                <a class="btn btn-sm text-start text-white {{ request()->routeIs('admin.categories.*') ? 'btn-primary' : '' }}" href="{{ route('admin.categories.index') }}">Categories</a>
                <a class="btn btn-sm text-start text-white {{ request()->routeIs('admin.orders.*') ? 'btn-primary' : '' }}" href="{{ route('admin.orders.index') }}">Orders</a>
                <a class="btn btn-sm text-start text-white {{ request()->routeIs('admin.customers.*') ? 'btn-primary' : '' }}" href="{{ route('admin.customers.index') }}">Customers</a>
                <a class="btn btn-sm text-start text-white {{ request()->routeIs('admin.inventory.*') ? 'btn-primary' : '' }}" href="{{ route('admin.inventory.index') }}">Inventory</a>
                <a class="btn btn-sm text-start text-white {{ request()->routeIs('admin.coupons.*') ? 'btn-primary' : '' }}" href="{{ route('admin.coupons.index') }}">Coupons</a>
                <a class="btn btn-sm text-start text-white {{ request()->routeIs('admin.messages.*') ? 'btn-primary' : '' }}" href="{{ route('admin.messages.index') }}">Messages</a>
                <a class="btn btn-sm text-start text-white {{ request()->routeIs('admin.settings.*') ? 'btn-primary' : '' }}" href="{{ route('admin.settings.edit') }}">Settings</a>
                <hr class="border-secondary">
                <a class="btn btn-sm btn-outline-light" href="{{ route('home') }}">View Storefront</a>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="flex-grow-1 min-w-0">
            <header class="bg-white border-bottom px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between no-print">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-dark btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminOffcanvas" aria-controls="adminOffcanvas">
                        <i class="bi bi-list"></i>
                    </button>
                    <h1 class="h4 mb-0 font-serif fw-bold">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="small text-muted">
                    <i class="bi bi-shield-check text-success me-1"></i>{{ auth()->user()->name }}
                </div>
            </header>

            <main class="p-3 p-lg-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm no-print" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm no-print" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm no-print">
                        <div class="fw-semibold mb-1">Please fix the following errors:</div>
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
