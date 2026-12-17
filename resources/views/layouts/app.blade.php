<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WMS Pallet Monitor — Gudang P2</title>
    <link rel="icon" type="image/png" href="{{ asset('images/indofood-logo.svg') }}">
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
                    <span class="v14-brand-badge">GUDANG P2</span>
                </div>
            </a>

            <!-- Tengah: Center Pill Navigation (Desktop) -->
            <nav class="v14-nav-center">
                <a href="{{ route('dashboard') }}"
                    class="v14-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Ringkasan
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
                        Master Data
                    </a>
                @endif
            </nav>

            <!-- Kanan: Tombol SOP + Profile Pill + Logout -->
            <div class="v14-profile-group">
                <button type="button" onclick="openSopModal()" class="v14-btn v14-btn-soft"
                    style="padding: 8px 13px; font-size: 12px; color: var(--v1-blue);"
                    title="Buka Panduan Operasional Gudang P2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    Panduan
                </button>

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
                            {{ auth()->user()->isAdmin() ? 'Supervisor' : 'Petugas' }} • WIB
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

    <!-- Main Shell: Floating Left Icon Dock (Desktop) + Workspace -->
    <div class="v14-shell">
        <aside class="v14-left-dock" title="Navigasi Halaman">
            <!-- 1. Ringkasan Dashboard -->
            <a href="{{ route('dashboard') }}"
                class="v14-dock-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Ringkasan Dashboard">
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

            <!-- 5. Master Data P2 (Admin / Supervisor Only) -->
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

            <!-- 6. Tombol Bantuan / Panduan Operasional -->
            <button type="button" onclick="openSopModal()" class="v14-dock-btn"
                title="Panduan Operasional Gudang P2" style="border: none; cursor: pointer;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            </button>
        </aside>

        <!-- Workspace Utama -->
        <main class="v14-workspace">
            <!-- Greeting Header -->
            <div class="v14-greeting-row">
                <div>
                    <h1 class="v14-greeting-title">@yield('page_title', 'Selamat Datang, ' . auth()->user()->name)</h1>
                    <p class="v14-greeting-sub">@yield('page_subtitle', 'Pantau ketersediaan fisik pallet dan kapasitas ruang Gudang Finished Goods P2 secara langsung.')</p>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <span
                        style="background: var(--glass-surface-strong); backdrop-filter: blur(12px); border: 1px solid var(--glass-border); padding: 8px 14px; border-radius: 999px; font-size: 12.5px; font-weight: 600; color: var(--text-secondary);">
                        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                    @yield('header_actions')
                </div>
            </div>

            @if (session('success'))
                <div class="v14-alert success auto-dismiss-alert"
                    style="display: flex; align-items: center; justify-content: space-between; cursor: pointer;"
                    onclick="this.remove()">
                    <span>{{ session('success') }}</span>
                    <span style="font-size: 11px; opacity: 0.7; margin-left: 12px;">✕</span>
                </div>
            @endif

            @if (session('error'))
                <div class="v14-alert error"
                    style="display: flex; align-items: center; justify-content: space-between; cursor: pointer;"
                    onclick="this.remove()">
                    <span>{{ session('error') }}</span>
                    <span style="font-size: 11px; opacity: 0.7; margin-left: 12px;">✕</span>
                </div>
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

    <!-- ======================================================================
         FLOATING BOTTOM NAVIGATION BAR (Khusus Layar HP & Tablet <= 900px)
         ====================================================================== -->
    <nav class="v14-mobile-bottom-dock no-print" aria-label="Navigasi Mobile">
        <a href="{{ route('dashboard') }}"
            class="v14-mob-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
            </svg>
            <span>Ringkasan</span>
        </a>

        <a href="{{ route('simulasi') }}" class="v14-mob-item {{ request()->routeIs('simulasi') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
            </svg>
            <span>Simulasi</span>
        </a>

        <a href="{{ route('aktivitas') }}"
            class="v14-mob-item {{ request()->routeIs('aktivitas') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
            </svg>
            <span>Input</span>
        </a>

        <a href="{{ route('reports.index') }}"
            class="v14-mob-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
            </svg>
            <span>Laporan</span>
        </a>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('master.index') }}"
                class="v14-mob-item {{ request()->routeIs('master.*') ? 'active' : '' }}">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path
                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z">
                    </path>
                </svg>
                <span>Master</span>
            </a>
        @endif
    </nav>

    <!-- ======================================================================
         MODAL PANDUAN OPERASIONAL GUDANG P2
         ====================================================================== -->
    <div id="sop_modal" onclick="if(event.target === this) closeSopModal()"
        style="display: none; position: fixed; inset: 0; z-index: 999; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(6px); align-items: center; justify-content: center; padding: 20px;">
        <div
            style="background: rgba(255, 255, 255, 0.96); border: 1.5px solid #ffffff; border-radius: 24px; max-width: 720px; width: 100%; max-height: 88vh; overflow-y: auto; padding: 26px 28px; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);">
            <div
                style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(15, 23, 42, 0.08); padding-bottom: 14px; margin-bottom: 18px;">
                <div>
                    <span
                        style="font-size: 11px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; color: var(--v1-blue);">Standar
                        Operasional Sistem</span>
                    <h2 style="font-size: 20px; font-weight: 800; color: var(--text-primary); margin-top: 2px;">Panduan
                        Operasional Gudang P2</h2>
                </div>
                <button type="button" onclick="closeSopModal()"
                    style="background: rgba(15, 23, 42, 0.06); border: none; width: 32px; height: 32px; border-radius: 50%; font-weight: 800; color: var(--text-secondary); cursor: pointer;">✕</button>
            </div>

            <!-- 1. Prinsip Pengecekan Ganda -->
            <div
                style="background: rgba(0, 84, 166, 0.06); border: 1px solid rgba(0, 84, 166, 0.16); border-radius: 16px; padding: 14px 16px; margin-bottom: 16px;">
                <div style="font-size: 13.5px; font-weight: 800; color: var(--v1-blue); margin-bottom: 4px;">1. Prinsip
                    Pengecekan Ganda (Fisik & Ruang)</div>
                <p style="font-size: 12.8px; color: var(--text-secondary); line-height: 1.55;">
                    Barang masuk hanya dapat diterima apabila <strong>keduanya terpenuhi</strong>: (a) <strong>Fisik
                        Pallet Kosong</strong> siap pakai mencukupi, DAN (b) <strong>Sisa Slot Ruang P2</strong> masih
                    tersedia. Apabila salah satu menipis di bawah 25%, peringatan dini otomatis aktif di halaman
                    Ringkasan.
                </p>
            </div>

            <!-- 2. Kode Aktivitas -->
            <div style="margin-bottom: 16px;">
                <div style="font-size: 13.5px; font-weight: 800; color: var(--text-primary); margin-bottom: 8px;">2.
                    Jenis Aktivitas & Dampak ke Stok</div>
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 8px; font-size: 12.5px;">
                    <div
                        style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px;">
                        <span class="v14-pill in">BARANG MASUK</span>
                        <div style="color: var(--text-secondary); margin-top: 5px;">Penerimaan barang dari produksi ke
                            Gudang P2. Mengurangi pallet kosong & slot kosong.</div>
                    </div>
                    <div
                        style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px;">
                        <span class="v14-pill out">BARANG KELUAR</span>
                        <div style="color: var(--text-secondary); margin-top: 5px;">Pengiriman / DO keluar Gudang P2.
                            Mengembalikan pallet kosong & slot kosong.</div>
                    </div>
                    <div
                        style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px;">
                        <span class="v14-pill add">+ PALLET BARU</span>
                        <div style="color: var(--text-secondary); margin-top: 5px;">Penambahan suplai fisik pallet baru
                            ke total aset Gudang P2.</div>
                    </div>
                    <div
                        style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px;">
                        <span class="v14-pill damaged">PALLET RUSAK</span>
                        <div style="color: var(--text-secondary); margin-top: 5px;">Karantina pallet patah/rusak agar
                            tidak terhitung sebagai stok siap pakai.</div>
                    </div>
                    <div
                        style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px;">
                        <span class="v14-pill repair">PERBAIKAN</span>
                        <div style="color: var(--text-secondary); margin-top: 5px;">Pallet selesai diperbaiki dan
                            kembali masuk ke stok kosong siap pakai.</div>
                    </div>
                    <div
                        style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px;">
                        <span class="v14-pill dispose">AFKIR</span>
                        <div style="color: var(--text-secondary); margin-top: 5px;">Penghapusan permanen pallet rusak
                            berat (mengurangi total aset P2).</div>
                    </div>
                </div>
            </div>

            <!-- 3. Alur Kerja Harian 3 Shift -->
            <div
                style="background: rgba(5, 150, 105, 0.06); border: 1px solid rgba(5, 150, 105, 0.18); border-radius: 16px; padding: 14px 16px;">
                <div style="font-size: 13.5px; font-weight: 800; color: var(--v1-emerald); margin-bottom: 4px;">3. Alur
                    Kerja Harian & Serah Terima Shift</div>
                <ol
                    style="font-size: 12.8px; color: var(--text-secondary); line-height: 1.6; padding-left: 18px; margin: 0;">
                    <li>Gunakan menu <strong>Simulasi</strong> sebelum menerima kiriman besar untuk mengecek konversi
                        karton ke pallet.</li>
                    <li>Catat setiap transaksi pada menu <strong>Catat Aktivitas</strong> (Shift 1/2/3 otomatis
                        menyesuaikan jam WIB).</li>
                    <li>Di akhir shift, buka menu <strong>Rekap & Laporan</strong> lalu pilih <strong>Cetak
                            Laporan</strong> untuk berita acara serah terima.</li>
                </ol>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 18px;">
                <button type="button" onclick="closeSopModal()" class="v14-btn v14-btn-dark"
                    style="padding: 9px 20px; font-size: 13px;">
                    Tutup Panduan
                </button>
            </div>
        </div>
    </div>

    <script>
        function openSopModal() {
            document.getElementById('sop_modal').style.display = 'flex';
        }

        function closeSopModal() {
            document.getElementById('sop_modal').style.display = 'none';
        }

        // Auto-hide toast sukses setelah 4.5 detik
        document.querySelectorAll('.auto-dismiss-alert').forEach(el => {
            setTimeout(() => {
                el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-6px)';
                setTimeout(() => el.remove(), 400);
            }, 4500);
        });
    </script>
</body>

</html>
