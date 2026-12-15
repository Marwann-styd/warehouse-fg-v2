<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WMS Pallet Monitor v2 — Gudang P2</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/wms-p2.css') }}">
</head>

<body class="wms-body">
    <!-- Top Pill Navigation Bar -->
    <header class="v14-topbar">
        <div class="v14-topbar-inner">
            <!-- Kiri: Logo Indofood + Badge P2 -->
            <a href="{{ route('dashboard') }}" class="v14-brand">
                <div class="v14-logo-pill">
                    <img src="{{ asset('images/indofood-logo.svg') }}" alt="Indofood"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                    <span
                        style="display: none; font-weight: 800; font-size: 14px; color: var(--v1-blue); letter-spacing: 0.04em;">INDOFOOD</span>
                    <span class="v14-brand-badge">WMS P2</span>
                </div>
            </a>

            <!-- Tengah: Center Pill Navigation -->
            <nav class="v14-nav-center">
                <a href="{{ route('dashboard') }}"
                    class="v14-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Overview
                </a>
                <a href="{{ route('simulasi') }}"
                    class="v14-nav-link {{ request()->routeIs('simulasi') ? 'active' : '' }}">
                    Simulasi
                </a>
                <a href="{{ route('aktivitas') }}"
                    class="v14-nav-link {{ request()->routeIs('aktivitas') ? 'active' : '' }}">
                    Catat Aktivitas
                </a>
                <a href="{{ route('reports.index') }}"
                    class="v14-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    Rekap & Laporan
                </a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('master.index') }}"
                        class="v14-nav-link {{ request()->routeIs('master.*') ? 'active' : '' }}">
                        Master P2
                    </a>
                @endif
            </nav>

            <!-- Kanan: Profile Pill + Logout -->
            <div class="v14-profile-group">
                <div class="v14-profile-pill">
                    <div class="v14-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div>
                        <div style="font-size: 13px; font-weight: 700; color: var(--text-primary); line-height: 1.2;">
                            {{ auth()->user()->name }}
                        </div>
                        <div
                            style="font-size: 10.5px; font-weight: 700; color: var(--v1-emerald); text-transform: uppercase;">
                            {{ auth()->user()->role }} • WIB
                        </div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="v14-btn v14-btn-danger" style="padding: 9px 14px; font-size: 12.5px;">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Shell: Floating Left Icon Dock (SVG Clean) + Workspace -->
    <div class="v14-shell">
        <aside class="v14-left-dock" title="Navigasi Halaman">
            <!-- 1. Overview Dashboard -->
            <a href="{{ route('dashboard') }}"
                class="v14-dock-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Overview Dashboard">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
            </a>

            <!-- 2. Simulasi Kecukupan -->
            <a href="{{ route('simulasi') }}"
                class="v14-dock-btn {{ request()->routeIs('simulasi') ? 'active' : '' }}"
                title="Simulasi Kecukupan Pallet">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
                </svg>
            </a>

            <!-- 3. Catat Aktivitas Gudang -->
            <a href="{{ route('aktivitas') }}"
                class="v14-dock-btn {{ request()->routeIs('aktivitas') ? 'active' : '' }}"
                title="Catat Aktivitas Gudang P2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                </svg>
            </a>

            <!-- 4. Rekap & Laporan -->
            <a href="{{ route('reports.index') }}"
                class="v14-dock-btn {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                title="Rekap & Laporan Shift">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="8" y1="13" x2="16" y2="13"></line>
                    <line x1="8" y1="17" x2="13" y2="17"></line>
                </svg>
            </a>

            <!-- 5. Master P2 (Admin / Supervisor Only) -->
            @if (auth()->user()->isAdmin())
                <a href="{{ route('master.index') }}"
                    class="v14-dock-btn {{ request()->routeIs('master.*') ? 'active' : '' }}"
                    title="Master Aset & SKU P2">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path
                            d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z">
                        </path>
                    </svg>
                </a>
            @endif
        </aside>

        <!-- Workspace Utama -->
        <main class="v14-workspace">
            <!-- Greeting Header -->
            <div class="v14-greeting-row">
                <div>
                    <h1 class="v14-greeting-title">@yield('page_title', 'Selamat Datang, ' . auth()->user()->name)</h1>
                    <p class="v14-greeting-sub">@yield('page_subtitle', 'Pantau ketersediaan fisik pallet dan kapasitas ruang Gudang Finished Goods P2 secara real-time.')</p>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span
                        style="background: var(--glass-surface-strong); backdrop-filter: blur(12px); border: 1px solid var(--glass-border); padding: 8px 14px; border-radius: 999px; font-size: 12.5px; font-weight: 600; color: var(--text-secondary);">
                        📅 {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                    @yield('header_actions')
                </div>
            </div>

            @if (session('success'))
                <div class="v14-alert success">✅ {{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="v14-alert error">⚠️ {{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="v14-alert error">
                    <ul style="padding-left: 18px; margin: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>

</html>
