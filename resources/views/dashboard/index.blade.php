@extends('layouts.app')

@section('page_title', 'Selamat Datang, ' . auth()->user()->name)
@section('page_subtitle', $status->warehouse_name . ' (' . $status->warehouse_code . ') — Monitoring Fisik Pallet &
    Kapasitas Ruang Real-Time')

@section('header_actions')
    @if (auth()->user()->isAdmin())
        <a href="{{ route('master.index') }}" class="v14-btn v14-btn-dark" style="padding: 8px 15px; font-size: 12.5px;">
            ⚙️ Master P2
        </a>
    @endif
@endsection

@section('content')
    <!-- ======================================================================
         BENTO GRID 3 KOLOM (Gaya Referensi V14 + Warna Korporat V1)
         ====================================================================== -->
    <div class="v14-bento-3col">
        <!-- KOLOM 1 (KIRI): Hero Card Sisa Fisik Pallet + Quick Actions -->
        <div class="v14-card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div class="v14-card-header">
                    <span class="v14-card-title">Sisa Fisik Pallet Kosong</span>
                    <span class="v14-pill in">Siap Pakai</span>
                </div>

                <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 4px;">
                    <span class="mono"
                        style="font-size: 40px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.03em; line-height: 1.05;">
                        {{ number_format($status->available_pallets) }}
                    </span>
                    <span style="font-size: 14px; font-weight: 600; color: var(--text-muted);">Pallet</span>
                </div>

                <div style="font-size: 12.5px; color: var(--text-secondary); margin-top: 6px;">
                    Dari total aset <strong class="mono">{{ $status->total_pallets }}</strong> pallet terdaftar di P2
                </div>

                <!-- 2 Tombol Aksi Cepat ala V14 -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 18px;">
                    <button type="button" onclick="quickSelectAction('IN')" class="v14-btn v14-btn-dark"
                        style="padding: 10px 12px;">
                        ↓ Barang Masuk
                    </button>
                    <button type="button" onclick="quickSelectAction('OUT')" class="v14-btn v14-btn-soft"
                        style="padding: 10px 12px;">
                        ↑ Barang Keluar
                    </button>
                </div>
            </div>

            <!-- Progress Bar Kapasitas Ruang P2 -->
            <div style="margin-top: 20px; padding-top: 14px; border-top: 1px solid var(--border-subtle);">
                <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 6px;">
                    <span style="font-weight: 600; color: var(--text-secondary);">Okupansi Ruang P2</span>
                    <strong class="mono"
                        style="color: var(--v1-blue);">{{ $status->used_slots }}/{{ $status->max_capacity_slots }}
                        ({{ $status->occupancy_percentage }}%)</strong>
                </div>
                <div style="width: 100%; height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                    <div
                        style="height: 8px; border-radius: 999px; background: linear-gradient(90deg, var(--v1-navy), var(--v1-blue-bright)); width: {{ min(100, $status->occupancy_percentage) }}%;">
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM 2 (TENGAH): Grid 2x2 (1 Highlight Card Navy-Blue + 3 Metric Cards) -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <!-- Kartu Highlight Gradient V1 -->
            <div class="v14-highlight-card">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span
                        style="font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; opacity: 0.85;">
                        Sisa Slot Ruang
                    </span>
                    <span
                        style="background: rgba(255,255,255,0.18); padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 800;">
                        {{ $status->warehouse_code }}
                    </span>
                </div>
                <div style="margin: 10px 0;">
                    <div class="mono" style="font-size: 30px; font-weight: 800; line-height: 1.1;">
                        {{ number_format($status->available_slots) }}
                    </div>
                    <div style="font-size: 12px; opacity: 0.85; margin-top: 2px;">Slot Kosong Tersedia</div>
                </div>
                <div style="font-size: 11px; opacity: 0.8; border-top: 1px solid rgba(255,255,255,0.15); padding-top: 8px;">
                    Kapasitas Max: <strong class="mono">{{ $status->max_capacity_slots }}</strong> Slot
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
                        style="width: 28px; height: 28px; border-radius: 50%; background: #fef3c7; color: var(--v1-amber); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">↑</span>
                </div>
                <div style="margin: 8px 0;">
                    <span class="mono"
                        style="font-size: 26px; font-weight: 800; color: var(--v1-amber);">-{{ $todayOut }}</span>
                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">plt</span>
                </div>
                <div style="font-size: 11.5px; color: var(--text-muted);">Pengiriman / DO hari ini</div>
            </div>

            <!-- Mini Card 4: Terpakai & Rusak -->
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
                <div style="font-size: 11.5px; color: var(--v1-rose); font-weight: 600;">Rusak (Bad): <span
                        class="mono">{{ $status->damaged_pallets }}</span> plt</div>
            </div>
        </div>

        <!-- KOLOM 3 (KANAN): Grafik Batang Pergerakan 7 Hari Terakhir -->
        <div class="v14-card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div class="v14-card-header" style="margin-bottom: 4px;">
                    <span class="v14-card-title">Aktivitas 7 Hari Terakhir</span>
                    <span style="font-size: 11.5px; font-weight: 700; color: var(--v1-blue);">IN + OUT</span>
                </div>
                <p style="font-size: 12px; color: var(--text-muted);">Total volume pergerakan pallet mingguan</p>
            </div>

            <div class="v14-chart-bars">
                @foreach ($weeklyStats as $dayStat)
                    @php
                        $pct = $dayStat['total'] > 0 ? max(14, round(($dayStat['total'] / $maxWeeklyVolume) * 100)) : 6;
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
                            {{ $dayStat['day'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ======================================================================
         SIMULASI KECUKUPAN HARIAN (Full Width Clean Bento Bar)
         ====================================================================== -->
    <div class="v14-card" id="simulasi-section" style="margin-bottom: 20px;">
        <div
            style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 14px;">
            <div>
                <h2 class="v14-card-title">🔍 Simulasi Cepat: Cukup Nggak Buat Barang Masuk Hari Ini?</h2>
                <p style="font-size: 12.5px; color: var(--text-secondary);">Hitung otomatis kecukupan fisik pallet & slot
                    Gudang P2 dari jumlah pallet atau dus/karton SKU.</p>
            </div>
        </div>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 14px; align-items: end;">
            <div>
                <label class="v14-label">Pilih SKU (Opsional - Jika Hitung Karton)</label>
                <select id="calc_sku" class="v14-select">
                    <option value="0">-- Input Langsung Jumlah Pallet --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->cartons_per_pallet }}">
                            {{ $product->sku_code }} - {{ $product->name }} ({{ $product->cartons_per_pallet }} ktn/plt)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label id="calc_input_label" class="v14-label">Estimasi Barang Masuk (Pallet)</label>
                <input type="number" id="calc_qty" min="1" placeholder="Contoh: 50" class="v14-input mono"
                    style="font-weight: 700;">
            </div>

            <div id="calc_result_box"
                style="border-radius: 12px; padding: 10px 14px; border: 1.5px solid var(--border-subtle); background: #f8fafc; font-size: 13px; min-height: 44px;">
                <span style="color: var(--text-muted);">Ketik angka estimasi di samping untuk cek kecukupan
                    otomatis...</span>
            </div>
        </div>
    </div>

    <!-- ======================================================================
         GRID BAWAH: FORM INPUT CEPAT & RECENT ACTIVITIES
         ====================================================================== -->
    <div style="display: grid; grid-template-columns: 1fr 1.85fr; gap: 20px; align-items: start;" class="v14-bottom-grid"
        id="input-section">
        <!-- Form Input Aktivitas -->
        <div class="v14-card">
            <h3 class="v14-card-title" style="margin-bottom: 14px;">⚡ Catat Aktivitas Gudang P2</h3>
            <form action="{{ route('logs.store') }}" method="POST"
                style="display: flex; flex-direction: column; gap: 12px;">
                @csrf
                <div style="display: grid; grid-template-columns: 1.8fr 1fr; gap: 10px;">
                    <div>
                        <label class="v14-label">Jenis Aktivitas</label>
                        <select name="type" id="form_type" required class="v14-select" style="font-weight: 600;">
                            <option value="IN">🟢 Barang Masuk</option>
                            <option value="OUT">🟠 Barang Keluar / Kirim</option>
                            <option value="ADD_PALLET">🔵 + Pallet Baru (Aset)</option>
                            <option value="DAMAGED">🔴 Pallet Rusak (Bad)</option>
                            <option value="REPAIR">🟣 Pallet Repair</option>
                            <option value="DISPOSE">⚫ Afkir Permanen</option>
                        </select>
                    </div>
                    <div>
                        <label class="v14-label">Shift Kerja</label>
                        <select name="shift" required class="v14-select" style="font-weight: 700;">
                            <option value="Shift 1" {{ $currentShift === 'Shift 1' ? 'selected' : '' }}>Shift 1</option>
                            <option value="Shift 2" {{ $currentShift === 'Shift 2' ? 'selected' : '' }}>Shift 2</option>
                            <option value="Shift 3" {{ $currentShift === 'Shift 3' ? 'selected' : '' }}>Shift 3</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="v14-label">Kode SKU (Opsional)</label>
                    <select name="product_id" id="form_sku" class="v14-select">
                        <option value="" data-cpp="0">-- Tanpa SKU Spesifik --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-cpp="{{ $product->cartons_per_pallet }}">
                                {{ $product->sku_code }} - {{ $product->name }} ({{ $product->cartons_per_pallet }}
                                ktn/plt)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div>
                        <label class="v14-label">Jumlah Karton</label>
                        <input type="number" name="carton_qty" id="form_carton" min="0" placeholder="0"
                            class="v14-input mono">
                    </div>
                    <div>
                        <label class="v14-label">Jumlah Pallet *</label>
                        <input type="number" name="pallet_qty" id="form_pallet" min="1" required
                            placeholder="0" class="v14-input mono" style="font-weight: 700;">
                    </div>
                </div>

                <div>
                    <label class="v14-label">Keterangan / No. DO / Line</label>
                    <input type="text" name="notes" placeholder="Contoh: Line Produksi 2 / DO-8812"
                        class="v14-input">
                </div>

                <button type="submit" class="v14-btn v14-btn-blue" style="width: 100%; padding: 11px; margin-top: 2px;">
                    Simpan & Update Stok P2
                </button>
            </form>
        </div>

        <!-- Recent Activities Table -->
        <div class="v14-card">
            <div class="v14-card-header">
                <h3 class="v14-card-title">📋 Recent Activities ({{ now()->format('d M Y') }})</h3>
                <a href="{{ route('reports.index') }}" class="v14-btn v14-btn-soft"
                    style="padding: 6px 13px; font-size: 12px;">
                    Lihat Semua Rekap →
                </a>
            </div>

            <div class="v14-table-wrap">
                <table class="v14-table">
                    <thead>
                        <tr>
                            <th>Jam / Shift</th>
                            <th>Aktivitas</th>
                            <th>SKU</th>
                            <th style="text-align: right;">Pallet</th>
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
                                            <span class="v14-pill repair">REPAIR</span>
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
                                <td style="font-size: 12.5px; color: var(--text-secondary);">{{ $log->notes ?? '-' }}</td>
                                <td style="text-align: center;">
                                    <form action="{{ route('logs.destroy', $log) }}" method="POST"
                                        onsubmit="return confirm('Batalkan log ini dan kembalikan stok?')">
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
                                    <td colspan="6" style="padding: 36px; text-align: center; color: var(--text-muted);">
                                        Belum ada aktivitas tercatat hari ini di Gudang P2.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <style>
            @media (max-width: 1024px) {
                .v14-bottom-grid {
                    grid-template-columns: 1fr !important;
                }
            }
        </style>

        <script>
            function quickSelectAction(type) {
                const select = document.getElementById('form_type');
                const palletInput = document.getElementById('form_pallet');
                if (select) {
                    select.value = type;
                    document.getElementById('input-section').scrollIntoView({
                        behavior: 'smooth'
                    });
                    setTimeout(() => palletInput && palletInput.focus(), 350);
                }
            }

            const availablePallets = {{ $status->available_pallets }};
            const availableSlots = {{ $status->available_slots }};

            const skuSelect = document.getElementById('calc_sku');
            const qtyInput = document.getElementById('calc_qty');
            const inputLabel = document.getElementById('calc_input_label');
            const resultBox = document.getElementById('calc_result_box');

            function calculateSufficiency() {
                const cartonsPerPallet = parseInt(skuSelect.value);
                const rawQty = parseInt(qtyInput.value);

                if (!rawQty || rawQty <= 0) {
                    resultBox.style.background = '#f8fafc';
                    resultBox.style.borderColor = 'var(--border-subtle)';
                    resultBox.style.color = 'var(--text-muted)';
                    resultBox.innerHTML = '<span>Ketik angka estimasi di samping untuk cek kecukupan otomatis...</span>';
                    return;
                }

                let neededPallets = rawQty;
                let conversionNote = '';

                if (cartonsPerPallet > 0) {
                    neededPallets = Math.ceil(rawQty / cartonsPerPallet);
                    conversionNote =
                        `<div style="font-size: 12px; margin-bottom: 2px;"><span class="mono">${rawQty}</span> karton ÷ <span class="mono">${cartonsPerPallet}</span> = butuh <b class="mono">${neededPallets} pallet</b></div>`;
                }

                const palletEnough = availablePallets >= neededPallets;
                const slotEnough = availableSlots >= neededPallets;

                if (palletEnough && slotEnough) {
                    const remPallets = availablePallets - neededPallets;
                    const remSlots = availableSlots - neededPallets;
                    resultBox.style.background = '#ecfdf5';
                    resultBox.style.borderColor = '#34d399';
                    resultBox.style.color = '#064e3b';
                    resultBox.innerHTML = `
                ${conversionNote}
                <div style="font-weight: 800; color: #047857;">🟢 STATUS: CUKUP / AMAN</div>
                <div style="font-size: 12px; margin-top: 2px;">Sisa setelah masuk: <b class="mono">${remPallets} pallet kosong</b> & <b class="mono">${remSlots} slot P2</b>.</div>
            `;
                } else {
                    let reasons = [];
                    if (!palletEnough) reasons.push(
                        `Fisik pallet kurang <b class="mono">${neededPallets - availablePallets}</b>`);
                    if (!slotEnough) reasons.push(
                    `Slot Gudang P2 kurang <b class="mono">${neededPallets - availableSlots}</b>`);

                    resultBox.style.background = '#fff1f2';
                    resultBox.style.borderColor = '#fb7185';
                    resultBox.style.color = '#881337';
                    resultBox.innerHTML = `
                ${conversionNote}
                <div style="font-weight: 800; color: #be123c;">🔴 STATUS: TIDAK CUKUP!</div>
                <div style="font-size: 12px; margin-top: 2px;">${reasons.join(' & ')}.</div>
            `;
                }
            }

            skuSelect.addEventListener('change', () => {
                inputLabel.textContent = parseInt(skuSelect.value) > 0 ?
                    'Estimasi Barang Masuk (Karton/Dus)' :
                    'Estimasi Barang Masuk (Pallet)';
                calculateSufficiency();
            });

            qtyInput.addEventListener('input', calculateSufficiency);

            const formSku = document.getElementById('form_sku');
            const formCarton = document.getElementById('form_carton');
            const formPallet = document.getElementById('form_pallet');

            function autoCalculateFormPallet() {
                const selectedOption = formSku.options[formSku.selectedIndex];
                const cpp = parseInt(selectedOption.getAttribute('data-cpp')) || 0;
                const cartons = parseInt(formCarton.value) || 0;

                if (cpp > 0 && cartons > 0) {
                    formPallet.value = Math.ceil(cartons / cpp);
                }
            }

            formSku.addEventListener('change', autoCalculateFormPallet);
            formCarton.addEventListener('input', autoCalculateFormPallet);
        </script>
    @endsection
