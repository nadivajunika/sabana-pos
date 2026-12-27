<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · SABANA POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            @include('partials.sabana-logo', ['size' => 'md', 'showSubtext' => true])
        </a>

        <div class="nav-scroll">
            <div class="nav-label">MENU UTAMA</div>
            <nav class="nav-list">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </a>

                <a class="nav-link {{ request()->routeIs('transactions.pos') ? 'active' : '' }}" href="{{ route('transactions.pos') }}">
                    <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M6 20h12"/><path d="M12 18v2"/><path d="M7 9h4m-4 3h2m6-3h2m-2 3h2"/></svg>
                    <span>Kasir / Transaksi</span>
                </a>

                <a class="nav-link {{ request()->routeIs('transactions.*') && !request()->routeIs('transactions.pos') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                    <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>Riwayat Transaksi</span>
                </a>
            </nav>

            @if(auth()->user()->isOwner())
                <div class="nav-label">MANAJEMEN</div>
                <nav class="nav-list">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                        <span>Manajemen Produk</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                        <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                        <span>Manajemen Kategori</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                        <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                        <span>Laporan Keuangan</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">
                        <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        <span>Pengeluaran</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Manajemen Pengguna</span>
                    </a>
                </nav>
            @endif
        </div>

        <div class="sidebar-bottom">
            <div class="user-mini">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                <div class="user-mini-info">
                    <b>{{ auth()->user()->name }}</b>
                    <small>{{ auth()->user()->role === 'owner' ? 'Owner' : 'Cashier' }}</small>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-link logout" type="submit">
                    <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" type="button" onclick="toggleSidebar()" aria-label="Buka menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div>
                    <span class="eyebrow">SABANA FRIED CHICKEN</span>
                    <h2>@yield('heading', 'Dashboard')</h2>
                </div>
            </div>

            <div class="top-user">
                <div class="notif-wrap">
                    <button type="button" class="icon-btn notif-btn" onclick="toggleNotif()" aria-label="Notifikasi stok">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        @if(($lowStockCount ?? 0) > 0)
                            <span class="notif-dot">{{ $lowStockCount }}</span>
                        @endif
                    </button>
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-head">
                            <b>Peringatan Stok</b>
                            <span>{{ $lowStockCount ?? 0 }} item</span>
                        </div>
                        @forelse($lowStockAlerts ?? [] as $alertItem)
                            <a href="{{ auth()->user()->isOwner() ? route('products.edit', $alertItem) : route('transactions.pos') }}" class="notif-item">
                                <span>{{ $alertItem->name }}</span>
                                <strong class="text-danger">{{ $alertItem->stock }} pcs</strong>
                            </a>
                        @empty
                            <div class="notif-empty">Semua stok menu aman.</div>
                        @endforelse
                        @if(auth()->user()->isOwner() && ($lowStockCount ?? 0) > 0)
                            <a href="{{ route('products.index', ['stock' => 'low']) }}" class="notif-footer">Lihat semua stok menipis →</a>
                        @endif
                    </div>
                </div>

                <span class="date-pill">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    {{ now()->translatedFormat('D, d M Y') }}
                </span>

                <div class="user-pill">
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                    <div>
                        <b>{{ auth()->user()->name }}</b>
                        <small>{{ auth()->user()->role === 'owner' ? 'Owner' : 'Cashier' }}</small>
                    </div>
                </div>
            </div>
        </header>

        <section class="content">
            @if(session('success'))
                <div class="alert success">
                    <span>✓ {{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="alert error">
                    <span>! {{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="alert error">
                    <span>! Periksa kembali input: {{ $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
        </section>
    </main>
</div>

<script>
    function toggleSidebar(force) {
        const sb = document.getElementById('sidebar');
        const bd = document.getElementById('sidebarBackdrop');
        const show = typeof force === 'boolean' ? force : !sb.classList.contains('show');
        sb.classList.toggle('show', show);
        bd.classList.toggle('show', show);
    }

    function toggleNotif() {
        const dd = document.getElementById('notifDropdown');
        dd.classList.toggle('show');
    }

    document.addEventListener('click', function (e) {
        const wrap = document.querySelector('.notif-wrap');
        const dd = document.getElementById('notifDropdown');
        if (wrap && dd && !wrap.contains(e.target)) {
            dd.classList.remove('show');
        }
    });

    function confirmDelete() {
        return confirm('Yakin ingin menghapus data ini?');
    }
</script>
@stack('scripts')
</body>
</html>
