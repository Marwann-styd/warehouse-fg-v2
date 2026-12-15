@extends('layouts.app')

@section('page_title', 'Selamat Datang, ' . auth()->user()->name)
@section('page_subtitle', 'Gudang Finished Goods P2 — Monitoring Fisik Pallet & Kapasitas Ruang')

@section('header_actions')
    <a href="{{ route('simulasi') }}" class="v14-btn v14-btn-soft" style="padding: 8px 15px; font-size: 12.5px;">
        Simulasi Stok
    </a>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('master.index') }}" class="v14-btn v14-btn-dark" style="padding: 8px 15px; font-size: 12.5px;">
            Master Data
        </a>
    @endif
@endsection

@section('content')
    @php
        // Hitung persentase ketersediaan fisik pallet & slot ruang P2
        $palletAvailPct =
            $status->total_pallets > 0 ? round(($status->available_pallets / $status->total_pallets) * 100, 1) : 0;
        $slotAvailPct =
            $status->max_capacity_slots > 0
                ? round(($status->available_slots / $status->max_capacity_slots) * 100, 1)
                : 0;

        // Status level: 'critical' (< 15%), 'warning' (< 25%), 'safe' (>= 25%)
        $palletLevel = $palletAvailPct < 15 ? 'critical' : ($palletAvailPct < 25 ? 'warning' : 'safe');
        $slotLevel = $slotAvailPct < 15 ? 'critical' : ($slotAvailPct < 25 ? 'warning' : 'safe');

        $hasAlert = $palletLevel !== 'safe' || $slotLevel !== 'safe';
        $isCritical = $palletLevel === 'critical' || $slotLevel === 'critical';

        // Terjemahan singkatan hari grafik mingguan ke Bahasa Indonesia
        $dayMapId = [
            'Sun' => 'Min',
            'Mon' => 'Sen',
            'Tue' => 'Sel',
            'Wed' => 'Rab',
            'Thu' => 'Kam',
            'Fri' => 'Jum',
            'Sat' => 'Sab',
        ];
    @endphp

    <!-- ======================================================================
             PERINGATAN DINI KAPASITAS GUDANG P2 (Muncul Jika Pallet / Slot < 25%)
             ====================================================================== -->
    @if ($hasAlert)
        <div
            style="
        background: {{ $isCritical ? 'rgba(255, 241, 242, 0.92)' : 'rgba(255, 251, 235, 0.92)' }};
        backdrop-filter: blur(14px);
        border: 1.5px solid {{ $isCritical ? '#fb7185' : '#fbbf24' }};
        border-radius: 18px;
        padding: 14px 20px;
        margin-bottom: 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 8px 24px {{ $isCritical ? 'rgba(225, 29, 72, 0.12)' : 'rgba(217, 119, 6, 0.12)' }};
    ">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span
                    style="
                width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
                background: {{ $isCritical ? 'rgba(225, 29, 72, 0.15)' : 'rgba(217, 119, 6, 0.16)' }};
                color: {{ $isCritical ? '#be123c' : '#b45309' }};
                display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px;
            ">!</span>
                <div>
                    <div style="font-size: 13.5px; font-weight: 800; color: {{ $isCritical ? '#9f1239' : '#92400e' }};">
                        {{ $isCritical ? 'PERINGATAN KRITIS KAPASITAS GUDANG P2' : 'PERINGATAN DINI: KAPASITAS MULAI MENIPIS' }}
                    </div>
                    <div style="font-size: 12.5px; color: {{ $isCritical ? '#be123c' : '#b45309' }}; margin-top: 2px;">
                        @if ($palletLevel !== 'safe')
                            • Sisa fisik pallet kosong tinggal <strong class="mono">{{ $status->available_pallets }} plt
                                ({{ $palletAvailPct }}%)</strong>.
                        @endif
                        @if ($slotLevel !== 'safe')
                            • Sisa slot ruang P2 tinggal <strong class="mono">{{ $status->available_slots }} slot
                                ({{ $slotAvailPct }}%)</strong>.
                        @endif
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('simulasi') }}" class="v14-btn v14-btn-soft" style="padding: 7px 13px; font-size: 12px;">
                    Cek Simulasi Masuk
                </a>
                @if ($palletLevel !== 'safe' && $status->damaged_pallets > 0)
                    <a href="{{ route('aktivitas', ['type' => 'REPAIR']) }}" class="v14-btn v14-btn-dark"
                        style="padding: 7px 13px; font-size: 12px;">
                        Catat Perbaikan ({{ $status->damaged_pallets }} Rusak)
                    </a>
                @endif
            </div>
        </div>
    @endif

    <!-- ======================================================================
             BENTO GRID 3 KOLOM (Ringkasan Stok & Kapasitas Gudang P2)
             ====================================================================== -->
    <div class="v14-bento-3col">
        <!-- KOLOM 1 (KIRI): Sisa Fisik Pallet Kosong -->
        <div class="v14-card"
            style="display: flex; flex-direction: column; justify-content: space-between; {{ $palletLevel === 'critical' ? 'border-color: rgba(244, 63, 94, 0.55);' : '' }}">
            <div>
                <div class="v14-card-header">
                    <span class="v14-card-title">Sisa Fisik Pallet Kosong</span>
                    @if ($palletLevel === 'critical')
                        <span class="v14-pill damaged">Kritis ({{ $palletAvailPct }}%)</span>
                    @elseif($palletLevel === 'warning')
                        <span class="v14-pill out">Menipis ({{ $palletAvailPct }}%)</span>
                    @else
                        <span class="v14-pill in">Siap Pakai</span>
                    @endif
                </div>

                <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 4px;">
                    <span class="mono"
                        style="font-size: 40px; font-weight: 800; color: {{ $palletLevel === 'critical' ? 'var(--v1-rose)' : 'var(--text-primary)' }}; letter-spacing: -0.03em; line-height: 1.05;">
                        {{ number_format($status->available_pallets) }}
                    </span>
                    <span style="font-size: 14px; font-weight: 600; color: var(--text-muted);">Pallet</span>
                </div>

                <div style="font-size: 12.5px; color: var(--text-secondary); margin-top: 6px;">
                    Dari total aset <strong class="mono">{{ $status->total_pallets }}</strong> pallet terdaftar
                </div>

                <!-- 2 Tombol Aksi Cepat -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 18px;">
                    <a href="{{ route('aktivitas', ['type' => 'IN']) }}" class="v14-btn v14-btn-dark"
                        style="padding: 10px 12px;">
                        ↓ Barang Masuk
                    </a>
                    <a href="{{ route('aktivitas', ['type' => 'OUT']) }}" class="v14-btn v14-btn-soft"
                        style="padding: 10px 12px;">
                        ↑ Barang Keluar
                    </a>
                </div>
            </div>

            <!-- Progress Bar Kapasitas Ruang P2 -->
            <div style="margin-top: 20px; padding-top: 14px; border-top: 1px solid rgba(15, 23, 42, 0.08);">
                <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 6px;">
                    <span style="font-weight: 600; color: var(--text-secondary);">Okupansi Ruang Penyimpanan</span>
                    <strong class="mono"
                        style="color: {{ $slotLevel === 'critical' ? 'var(--v1-rose)' : ($slotLevel === 'warning' ? 'var(--v1-amber)' : 'var(--v1-blue)') }};">
                        {{ $status->used_slots }}/{{ $status->max_capacity_slots }}
                        ({{ $status->occupancy_percentage }}%)
                    </strong>
                </div>
                <div
                    style="width: 100%; height: 8px; background: rgba(15, 23, 42, 0.08); border-radius: 999px; overflow: hidden;">
                    <div
                        style="
                    height: 8px; border-radius: 999px;
                    background: {{ $slotLevel === 'critical' ? 'linear-gradient(90deg, #be123c, #fb7185)' : ($slotLevel === 'warning' ? 'linear-gradient(90deg, #b45309, #fbbf24)' : 'linear-gradient(90deg, var(--v1-navy), var(--v1-cyan))') }};
                    width: {{ min(100, $status->occupancy_percentage) }}%;
                ">
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM 2 (TENGAH): Grid 2x2 Metrik Harian -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <!-- Kartu Highlight Sisa Slot Ruang -->
            <div class="v14-highlight-card"
                style="{{ $slotLevel === 'critical' ? 'background: linear-gradient(145deg, #881337 0%, #e11d48 100%); box-shadow: 0 12px 26px rgba(225, 29, 72, 0.3);' : ($slotLevel === 'warning' ? 'background: linear-gradient(145deg, #78350f 0%, #d97706 100%); box-shadow: 0 12px 26px rgba(217, 119, 6, 0.28);' : '') }}">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span
                        style="font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; opacity: 0.85;">
                        Sisa Slot Ruang
                    </span>
                    <span
                        style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 800;">
                        {{ $slotLevel === 'critical' ? 'PENUH' : ($slotLevel === 'warning' ? 'MENIPIS' : 'TERSEDIA') }}
                    </span>
                </div>
                <div style="margin: 10px 0;">
                    <div class="mono" style="font-size: 30px; font-weight: 800; line-height: 1.1;">
                        {{ number_format($status->available_slots) }}
                    </div>
                    <div style="font-size: 12px; opacity: 0.88; margin-top: 2px;">Slot Kosong Tersedia</div>
                </div>
                <div
                    style="font-size: 11px; opacity: 0.85; border-top: 1px solid rgba(255,255,255,0.18); padding-top: 8px;">
                    Kapasitas Maksimal: <strong class="mono">{{ $status->max_capacity_slots }}</strong> Slot
                </div>
            </div>

            <!-- Mini Card 2: Masuk Hari Ini -->
            <div class="v14-mini-metric">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 12px; font-weight: 700; color: var(--text-secondary);">Masuk Hari Ini</span>
                    <span
                        style="width: 28px; height: 28px; border-radius: 50%; background: var(--v1-emerald-soft); color: var(--v1-emerald); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">↓</span>
                </div>
                <div style="margin: 8px 0;">
                    <span class="mono"
                        style="font-size: 26px; font-weight: 800; color: var(--v1-emerald);">+{{ $todayIn }}</span>
                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">plt</span>
                </div>
                <div style="font-size: 11.5px; color: var(--text-muted);">Shift aktif: <strong>{{ $currentShift }}</strong>
                </div>
            </div>

            <!-- Mini Card 3: Keluar Hari Ini -->
            <div class="v14-mini-metric">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 12px; font-weight: 700; color: var(--text-secondary);">Keluar Hari Ini</span>
                    <span
                        style="width: 28px; height: 28px; border-radius: 50%; background: rgba(217, 119, 6, 0.14); color: var(--v1-amber); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">↑</span>
                </div>
                <div style="margin: 8px 0;">
                    <span class="mono"
                        style="font-size: 26px; font-weight: 800; color: var(--v1-amber);">-{{ $todayOut }}</span>
                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">plt</span>
                </div>
                <div style="font-size: 11.5px; color: var(--text-muted);">Pengiriman / DO hari ini</div>
            </div>

            <!-- Mini Card 4: Pallet Terpakai & Rusak -->
            <div class="v14-mini-metric">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 12px; font-weight: 700; color: var(--text-secondary);">Pallet Terpakai</span>
                    <span
                        style="width: 28px; height: 28px; border-radius: 50%; background: var(--v1-rose-soft); color: var(--v1-rose); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">!</span>
                </div>
                <div style="margin: 8px 0;">
                    <span class="mono"
                        style="font-size: 26px; font-weight: 800; color: var(--text-primary);">{{ $status->used_pallets }}</span>
                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">plt</span>
                </div>
                <div style="font-size: 11.5px; color: var(--v1-rose); font-weight: 600;">Pallet Rusak: <span
                        class="mono">{{ $status->damaged_pallets }}</span> plt</div>
            </div>
        </div>

        <!-- KOLOM 3 (KANAN): Grafik Batang Pergerakan 7 Hari Terakhir -->
        <div class="v14-card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div class="v14-card-header" style="margin-bottom: 4px;">
                    <span class="v14-card-title">Aktivitas 7 Hari Terakhir</span>
                    <span style="font-size: 11.5px; font-weight: 700; color: var(--v1-blue);">MASUK + KELUAR</span>
                </div>
                <p style="font-size: 12px; color: var(--text-muted);">Total volume pergerakan pallet mingguan</p>
            </div>

            <div class="v14-chart-bars">
                @foreach ($weeklyStats as $dayStat)
                    @php
                        $pct = $dayStat['total'] > 0 ? max(14, round(($dayStat['total'] / $maxWeeklyVolume) * 100)) : 6;
                        $hariId = $dayMapId[$dayStat['day']] ?? $dayStat['day'];
                    @endphp
                    <div class="v14-bar-col"
                        title="{{ $dayStat['date'] }}: Masuk +{{ $dayStat['in'] }} | Keluar -{{ $dayStat['out'] }}">
                        <span class="mono"
                            style="font-size: 10.5px; font-weight: 700; color: {{ $dayStat['is_today'] ? 'var(--v1-blue)' : 'var(--text-muted)' }};">
                            {{ $dayStat['total'] }}
                        </span>
                        <div class="v14-bar-track">
                            <div class="v14-bar-fill {{ $dayStat['is_today'] ? 'today' : '' }}"
                                style="height: {{ $pct }}%;"></div>
                        </div>
                        <span
                            style="font-size: 11px; font-weight: {{ $dayStat['is_today'] ? '800' : '600' }}; color: {{ $dayStat['is_today'] ? 'var(--text-primary)' : 'var(--text-muted)' }};">
                            {{ $hariId }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ======================================================================
             AKTIVITAS HARI INI (Tabel Log Transaksi Terbaru)
             ====================================================================== -->
    <div class="v14-card">
        <div class="v14-card-header">
            <div>
                <h2 class="v14-card-title">Aktivitas Hari Ini ({{ now()->locale('id')->translatedFormat('d M Y') }})</h2>
                <p style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">Catatan transaksi terbaru yang
                    terekam pada hari ini</p>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('aktivitas') }}" class="v14-btn v14-btn-blue"
                    style="padding: 7px 14px; font-size: 12px;">
                    + Catat Baru
                </a>
                <a href="{{ route('reports.index') }}" class="v14-btn v14-btn-soft"
                    style="padding: 7px 14px; font-size: 12px;">
                    Semua Rekap →
                </a>
            </div>
        </div>

        <div class="v14-table-wrap">
            <table class="v14-table">
                <thead>
                    <tr>
                        <th>Jam / Shift</th>
                        <th>Aktivitas</th>
                        <th>Kode SKU</th>
                        <th style="text-align: right;">Pallet</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($todayLogs as $log)
                        <tr>
                            <td>
                                <strong class="mono"
                                    style="font-size: 13px;">{{ $log->created_at->format('H:i') }}</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $log->shift }}</div>
                            </td>
                            <td>
                                @switch($log->type)
                                    @case('IN')
                                        <span class="v14-pill in">MASUK</span>
                                    @break

                                    @case('OUT')
                                        <span class="v14-pill out">KELUAR</span>
                                    @break

                                    @case('ADD_PALLET')
                                        <span class="v14-pill add">+ PALLET</span>
                                    @break

                                    @case('DAMAGED')
                                        <span class="v14-pill damaged">RUSAK</span>
                                    @break

                                    @case('REPAIR')
                                        <span class="v14-pill repair">PERBAIKAN</span>
                                    @break

                                    @case('DISPOSE')
                                        <span class="v14-pill dispose">AFKIR</span>
                                    @break
                                @endswitch
                            </td>
                            <td class="mono" style="font-size: 12.5px; font-weight: 600;">
                                {{ $log->product->sku_code ?? '-' }}</td>
                            <td class="mono" style="text-align: right; font-weight: 800; font-size: 14px;">
                                {{ $log->pallet_qty }}</td>
                            <td style="font-size: 13px; font-weight: 500;">{{ $log->user->name }}</td>
                            <td style="font-size: 12.5px; color: var(--text-secondary);">{{ $log->notes ?? '-' }}</td>
                            <td style="text-align: center;">
                                <form action="{{ route('logs.destroy', $log) }}" method="POST"
                                    onsubmit="return confirm('Batalkan catatan transaksi ini dan kembalikan stok?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="background: none; border: none; color: var(--v1-rose); font-size: 12px; font-weight: 700; cursor: pointer;">
                                        Batal
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding: 36px; text-align: center; color: var(--text-muted);">
                                    Belum ada aktivitas tercatat hari ini di Gudang P2.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endsection
