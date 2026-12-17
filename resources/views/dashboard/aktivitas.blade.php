@extends('layouts.app')

@section('page_title', 'Catat Aktivitas Gudang P2')
@section('page_subtitle', 'Pencatatan pergerakan barang masuk, pengiriman/DO, penambahan pallet baru, kerusakan,
    perbaikan, dan afkir.')

@section('header_actions')
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <span class="v14-pill in" style="padding: 6px 12px; font-size: 12px;">Pallet Kosong: <strong
                class="mono">{{ $status->available_pallets }}</strong></span>
        <span class="v14-pill add" style="padding: 6px 12px; font-size: 12px;">Slot Kosong: <strong
                class="mono">{{ $status->available_slots }}</strong></span>
    </div>
@endsection

@section('content')
    <div style="display: grid; grid-template-columns: 1fr 1.65fr; gap: 20px; align-items: start;" class="v14-aktivitas-grid">
        <!-- Formulir Pencatatan Aktivitas -->
        <div class="v14-card">
            <div class="v14-card-header">
                <h2 class="v14-card-title">Formulir Pencatatan Aktivitas</h2>
            </div>

            <form action="{{ route('logs.store') }}" method="POST"
                style="display: flex; flex-direction: column; gap: 13px;">
                @csrf
                <div style="display: grid; grid-template-columns: 1.7fr 1fr; gap: 10px;">
                    <div>
                        <label class="v14-label">Jenis Aktivitas *</label>
                        <select name="type" id="form_type" required class="v14-select" style="font-weight: 700;">
                            <option value="IN" {{ $selectedType === 'IN' ? 'selected' : '' }}>Barang Masuk</option>
                            <option value="OUT" {{ $selectedType === 'OUT' ? 'selected' : '' }}>Barang Keluar /
                                Pengiriman</option>
                            <option value="ADD_PALLET" {{ $selectedType === 'ADD_PALLET' ? 'selected' : '' }}>+ Tambah
                                Pallet Baru</option>
                            <option value="DAMAGED" {{ $selectedType === 'DAMAGED' ? 'selected' : '' }}>Pallet Rusak
                            </option>
                            <option value="REPAIR" {{ $selectedType === 'REPAIR' ? 'selected' : '' }}>Pallet Selesai
                                Perbaikan</option>
                            <option value="DISPOSE" {{ $selectedType === 'DISPOSE' ? 'selected' : '' }}>Afkir / Penghapusan
                                Pallet</option>
                        </select>
                    </div>
                    <div>
                        <label class="v14-label">Shift Kerja *</label>
                        <select name="shift" required class="v14-select" style="font-weight: 700;">
                            <option value="Shift 1" {{ $currentShift === 'Shift 1' ? 'selected' : '' }}>Shift 1</option>
                            <option value="Shift 2" {{ $currentShift === 'Shift 2' ? 'selected' : '' }}>Shift 2</option>
                            <option value="Shift 3" {{ $currentShift === 'Shift 3' ? 'selected' : '' }}>Shift 3</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="v14-label">Kode SKU (Opsional — Hitung Otomatis dari Karton)</label>
                    <select name="product_id" id="form_sku" class="v14-select">
                        <option value="" data-cpp="0">-- Tanpa Kode SKU Spesifik --</option>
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
                        <label class="v14-label">Jumlah Karton (Dus)</label>
                        <input type="number" name="carton_qty" id="form_carton" min="0" placeholder="0"
                            class="v14-input mono">
                    </div>
                    <div>
                        <label class="v14-label">Jumlah Pallet *</label>
                        <input type="number" name="pallet_qty" id="form_pallet" min="1" required placeholder="0"
                            class="v14-input mono" style="font-weight: 800;" autofocus>
                    </div>
                </div>

                <div>
                    <label class="v14-label">Keterangan / No. DO / Jalur Produksi</label>
                    <input type="text" name="notes" placeholder="Contoh: Jalur Produksi 2 / DO-8812" class="v14-input">
                </div>

                <button type="submit" class="v14-btn v14-btn-blue"
                    style="width: 100%; padding: 12px; margin-top: 4px; font-size: 13.5px;">
                    Simpan & Perbarui Stok
                </button>
            </form>
        </div>

        <!-- Riwayat Pencatatan Hari Ini -->
        <div class="v14-card">
            <div class="v14-card-header">
                <h2 class="v14-card-title">Catatan Aktivitas Hari Ini
                    ({{ now()->locale('id')->translatedFormat('d M Y') }})</h2>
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
                            <th>Kode SKU</th>
                            <th style="text-align: right;">Pallet</th>
                            <th>Keterangan</th>
                            @if (auth()->user()->isAdmin())
                                <th style="text-align: center;">Aksi</th>
                            @endif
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
                                <td style="font-size: 12.5px; color: var(--text-secondary);">{{ $log->notes ?? '-' }}</td>
                                @if (auth()->user()->isAdmin())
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
                                @endif
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}"
                                        style="padding: 36px; text-align: center; color: var(--text-muted);">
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
                .v14-aktivitas-grid {
                    grid-template-columns: 1fr !important;
                }
            }
        </style>

        <script>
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
