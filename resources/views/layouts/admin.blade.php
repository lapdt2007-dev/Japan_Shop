<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị') - Japan Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}">
    @stack('styles')
</head>
<body>
@php
    // Menu bên trái dùng chung cho mọi trang admin: [route, các route khớp, icon, nhãn]
    $adminNav = [
        ['admin.stats.index',    ['admin.stats.*'],                                  'fa-chart-column',     'Thống kê'],
        ['admin.orders.index',   ['admin.orders.*'],                                 'fa-receipt',          'Q.lý đơn hàng'],
        ['admin.products.index', ['admin.products.index', 'admin.products.edit'],    'fa-boxes-stacked',    'Q.lý sản phẩm'],
        ['admin.products.create',['admin.products.create'],                          'fa-circle-plus',      'Thêm sản phẩm'],
        ['admin.banners.index',  ['admin.banners.*'],                                'fa-images',           'Banner & video'],
        ['admin.feedback.index', ['admin.feedback.*'],                               'fa-comment-dots',     'Phản hồi khách hàng'],
    ];
@endphp

<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ route('admin.stats.index') }}" class="brand">Japan Shop</a>

        @hasSection('search')
            @yield('search')
        @else
            <div class="topbar-spacer"></div>
        @endif

        <nav class="top-links">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i>Xem website</a>
            <a href="{{ route('admin.stats.index') }}" class="{{ request()->routeIs('admin.stats.*') ? 'active' : '' }}"><i class="fa-solid fa-chart-column"></i>Thống kê</a>
            <a href="{{ route('admin.feedback.index') }}" class="{{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}"><i class="fa-solid fa-comment-dots"></i>Phản hồi</a>
            <div class="account dropdown">
                <button type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-circle-user"></i>{{ \Illuminate\Support\Str::limit(auth()->user()->name ?? 'Admin', 14) }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item" href="{{ route('home') }}"><i class="fa-solid fa-house me-2"></i>Xem website</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger fw-semibold">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<div class="shell">
    <aside class="side">
        <h2>Kênh người bán</h2>
        @foreach($adminNav as [$route, $patterns, $icon, $label])
            <a href="{{ route($route) }}" class="{{ request()->routeIs(...$patterns) ? 'active' : '' }}">
                <i class="fa-solid {{ $icon }}"></i>{{ $label }}
            </a>
        @endforeach
        <div class="side-sep"></div>
        <a href="{{ route('home') }}"><i class="fa-solid fa-arrow-up-right-from-square"></i>Xem website</a>
    </aside>

    <main class="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif
        @include('partials.flash-errors')

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
