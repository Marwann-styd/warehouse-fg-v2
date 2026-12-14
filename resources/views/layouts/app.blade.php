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

    <!-- Main Shell: Floating Left Icon Dock + Workspace -->
    <div class="v14-shell">
        <!-- Floating Mini Icon Dock -->
        <aside class="v14-left-dock" title="Navigasi Cepat">
            <a href="{{ route('dashboard') }}"
                class="v14-dock-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard Overview">
                📊
            </a>
            <a href="{{ route('dashboard') }}#simulasi-section" class="v14-dock-btn" title="Kalkulator Simulasi">
                🔍
            </a>
            <a href="{{ route('dashboard') }}#input-section" class="v14-dock-btn" title="Catat Aktivitas">
                ⚡
            </a>
            <a href="{{ route('reports.index') }}"
                class="v14-dock-btn {{ request()->routeIs('reports.*') ? 'active' : '' }}" title="Rekap & Laporan">
                📑
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('master.index') }}"
                    class="v14-dock-btn {{ request()->routeIs('master.*') ? 'active' : '' }}"
                    title="Master Aset & SKU">
                    ⚙️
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
                        style="background: var(--surface); border: 1px solid var(--border-subtle); padding: 8px 14px; border-radius: 999px; font-size: 12.5px; font-weight: 600; color: var(--text-secondary);">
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
