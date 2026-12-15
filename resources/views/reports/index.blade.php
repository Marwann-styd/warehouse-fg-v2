@extends('layouts.app')

@section('page_title', 'Rekap Pergerakan Pallet — Gudang P2')
@section('page_subtitle', 'Ringkasan serah terima per shift, rekap per kode SKU, dan ekspor laporan resmi Gudang P2.')

@section('header_actions')
    <a href="{{ route('reports.export', ['start_date' => $startDate, 'end_date' => $endDate, 'shift' => $shift]) }}"
        class="v14-btn v14-btn-blue no-print" style="padding: 8px 15px; font-size: 12.5px;">
        Unduh CSV
    </a>
    <button type="button" onclick="window.print()" class="v14-btn v14-btn-emerald no-print"
        style="padding: 8px 15px; font-size: 12.5px;">
        Cetak Laporan
    </button>
@endsection

@section('content')
    <!-- KOP BERITA ACARA RESMI (Hanya Muncul Saat Dicetak / Print) -->
    <div class="print-only-header">
        <div
            style="display: flex; align-items: center; justify-content: space-between; border-bottom: 2.5px solid #0f172a; padding-bottom: 12px; margin-bottom: 14px;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <img src="{{ asset('images/indofood-logo.svg') }}" alt="Indofood" style="height: 32px; width: auto;"
                    onerror="this.style.display='none';">
                <div>
                    <div
                        style="font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: #475569;">
                        Gudang Finished Goods P2
                    </div>
                    <h1 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 2px 0 0;">
                        BERITA ACARA & REKAP SERAH TERIMA PALLET
                    </h1>
                </div>
            </div>
            <div style="text-align: right; font-size: 11px; color: #334155; line-height: 1.5;">
                <div><strong>Periode:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d
                    {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>
                <div><strong>Filter Shift:</strong> {{ $shift === 'ALL' ? 'Semua Shift (1, 2, 3)' : $shift }}</div>
                <div><strong>Dicetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB</div>
            </div>
        </div>

        @if ($status)
            <div
                style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 14px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 10px; background: #f8fafc; font-size: 11px;">
                <div>
                    <div style="color: #64748b;">Total Aset Pallet</div>
                    <strong class="mono" style="font-size: 13px;">{{ number_format($status->total_pallets) }} plt</strong>
                </div>
                <div>
                    <div style="color: #64748b;">Pallet Kosong</div>
                    <strong class="mono"
                        style="font-size: 13px; color: #059669;">{{ number_format($status->available_pallets) }}
                        plt</strong>
                </div>
                <div>
                    <div style="color: #64748b;">Pallet Terpakai</div>
                    <strong class="mono" style="font-size: 13px;">{{ number_format($status->used_pallets) }} plt</strong>
                </div>
                <div>
                    <div style="color: #64748b;">Pallet Rusak</div>
                    <strong class="mono"
                        style="font-size: 13px; color: #e11d48;">{{ number_format($status->damaged_pallets) }} plt</strong>
                </div>
                <div>
                    <div style="color: #64748b;">Sisa Slot Ruang</div>
                    <strong class="mono"
                        style="font-size: 13px; color: #0054a6;">{{ number_format($status->available_slots) }} /
                        {{ number_format($status->max_capacity_slots) }}</strong>
                </div>
            </div>
        @endif
    </div>

    <!-- Bar Filter Tanggal & Shift -->
    <div class="v14-card no-print" style="padding: 16px 22px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('reports.index') }}"
            style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
            <div style="font-size: 13.5px; font-weight: 700; color: var(--text-primary);">
                Filter Periode & Shift Kerja
            </div>
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                <input type="date" name="start_date" value="{{ $startDate }}" class="v14-input mono"
                    style="width: auto; padding: 8px 12px; font-size: 13px;">
                <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">s/d</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="v14-input mono"
                    style="width: auto; padding: 8px 12px; font-size: 13px;">

                <select name="shift" class="v14-select"
                    style="width: auto; padding: 8px 14px; font-size: 13px; font-weight: 700;">
                    <option value="ALL" {{ $shift === 'ALL' ? 'selected' : '' }}>Semua Shift</option>
                    <option value="Shift 1" {{ $shift === 'Shift 1' ? 'selected' : '' }}>Shift 1</option>
                    <option value="Shift 2" {{ $shift === 'Shift 2' ? 'selected' : '' }}>Shift 2</option>
                    <option value="Shift 3" {{ $shift === 'Shift 3' ? 'selected' : '' }}>Shift 3</option>
                </select>

                <button type="submit" class="v14-btn v14-btn-dark" style="padding: 9px 18px;">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Ringkasan Serah Terima per Shift (Bento 3 Kolom) -->
    <div class="print-shift-grid"
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin-bottom: 20px;">
        @foreach ($shiftSummary as $shiftName => $data)
            <div class="v14-card" style="padding: 20px 22px;">
                <div class="v14-card-header" style="margin-bottom: 12px;">
                    <span class="v14-card-title">{{ $shiftName }}</span>
                    <span class="v14-pill dispose">Serah Terima</span>
                </div>
                <div
                    style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; text-align: center; padding-top: 12px; border-top: 1px solid rgba(15, 23, 42, 0.08);">
                    <div>
                        <div style="font-size: 11.5px; font-weight: 600; color: var(--text-muted);">Masuk</div>
                        <div class="mono"
                            style="font-size: 20px; font-weight: 800; color: var(--v1-emerald); margin-top: 2px;">
                            +{{ $data['in'] }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11.5px; font-weight: 600; color: var(--text-muted);">Keluar</div>
                        <div class="mono"
                            style="font-size: 20px; font-weight: 800; color: var(--v1-amber); margin-top: 2px;">
                            -{{ $data['out'] }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11.5px; font-weight: 600; color: var(--text-muted);">Rusak</div>
                        <div class="mono"
                            style="font-size: 20px; font-weight: 800; color: var(--v1-rose); margin-top: 2px;">
                            {{ $data['bad'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Rekap per Kode SKU -->
    @if ($skuSummary->isNotEmpty())
        <div class="v14-card" style="margin-bottom: 20px;">
            <div class="v14-card-header">
                <h2 class="v14-card-title">Ringkasan Pergerakan per Kode SKU</h2>
            </div>
            <div class="v14-table-wrap">
                <table class="v14-table">
                    <thead>
                        <tr>
                            <th>Kode SKU</th>
                            <th>Nama Produk</th>
                            <th style="text-align: right;">Masuk (Pallet / Ktn)</th>
                            <th style="text-align: right;">Keluar (Pallet / Ktn)</th>
                            <th style="text-align: right;">Selisih Bersih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($skuSummary as $item)
                            @php $net = $item['in_pallets'] - $item['out_pallets']; @endphp
                            <tr>
                                <td class="mono" style="font-weight: 700; font-size: 12.5px;">{{ $item['sku_code'] }}
                                </td>
                                <td style="font-size: 13.5px; font-weight: 500;">{{ $item['name'] }}</td>
                                <td class="mono" style="text-align: right; color: var(--v1-emerald); font-weight: 700;">
                                    +{{ $item['in_pallets'] }} plt <span
                                        style="color: var(--text-muted); font-weight: 400; font-size: 12px;">({{ $item['in_cartons'] }}
                                        ktn)</span>
                                </td>
                                <td class="mono" style="text-align: right; color: var(--v1-amber); font-weight: 700;">
                                    -{{ $item['out_pallets'] }} plt <span
                                        style="color: var(--text-muted); font-weight: 400; font-size: 12px;">({{ $item['out_cartons'] }}
                                        ktn)</span>
                                </td>
                                <td class="mono"
                                    style="text-align: right; font-weight: 800; color: {{ $net >= 0 ? 'var(--text-primary)' : 'var(--v1-rose)' }};">
                                    {{ $net >= 0 ? '+' . $net : $net }} plt
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Tabel Rincian Riwayat + Pencarian Cepat -->
    <div class="v14-card">
        <div class="v14-card-header" style="flex-wrap: wrap; gap: 10px;">
            <h2 class="v14-card-title">Rincian Riwayat Pergerakan ({{ $logs->count() }} Transaksi)</h2>
            <input type="text" id="log_live_search" placeholder="Cari kode SKU, petugas, atau keterangan..."
                class="v14-input no-print" style="width: 270px; font-size: 12.5px; padding: 7px 12px;">
        </div>
        <div class="v14-table-wrap">
            <table class="v14-table" id="report_logs_table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>Aktivitas</th>
                        <th>Kode SKU</th>
                        <th style="text-align: right;">Jumlah Pallet</th>
                        <th style="text-align: right;">Jumlah Karton</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr class="log-row">
                            <td class="mono" style="font-size: 13px;">{{ $log->log_date->format('d/m/Y') }}</td>
                            <td style="font-weight: 700; font-size: 12.5px;">{{ $log->shift }}</td>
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
                            <td class="mono" style="text-align: right; font-size: 13px;">{{ $log->carton_qty ?? '-' }}
                            </td>
                            <td style="font-size: 13px; font-weight: 500;">{{ $log->user->name }}</td>
                            <td style="font-size: 12.5px; color: var(--text-secondary);">{{ $log->notes ?? '-' }}</td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="padding: 36px; text-align: center; color: var(--text-muted);">
                                    Tidak ada data transaksi pada rentang tanggal dan shift ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KOLOM TANDA TANGAN BASAH SERAH TERIMA (Hanya Muncul Saat Dicetak) -->
        <div class="print-only-signatures">
            <div
                style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; text-align: center; margin-top: 28px; font-size: 11.5px; color: #1e293b; break-inside: avoid;">
                <div>
                    <div style="font-weight: 700;">Diserahkan Oleh,</div>
                    <div style="font-size: 10.5px; color: #64748b;">Petugas Gudang P2 (Shift Berjalan)</div>
                    <div style="height: 58px;"></div>
                    <div
                        style="border-top: 1px solid #334155; width: 78%; margin: 0 auto; padding-top: 4px; font-weight: 700;">
                        {{ auth()->user()->name }}
                    </div>
                </div>

                <div>
                    <div style="font-weight: 700;">Diterima Oleh,</div>
                    <div style="font-size: 10.5px; color: #64748b;">Petugas Gudang P2 (Shift Berikutnya)</div>
                    <div style="height: 58px;"></div>
                    <div style="border-top: 1px solid #334155; width: 78%; margin: 0 auto; padding-top: 4px; color: #64748b;">
                        ( ........................................ )
                    </div>
                </div>

                <div>
                    <div style="font-weight: 700;">Diketahui & Disetujui,</div>
                    <div style="font-size: 10.5px; color: #64748b;">Supervisor / Kepala Gudang P2</div>
                    <div style="height: 58px;"></div>
                    <div style="border-top: 1px solid #334155; width: 78%; margin: 0 auto; padding-top: 4px; color: #64748b;">
                        ( ........................................ )
                    </div>
                </div>
            </div>
        </div>

        <style>
            .print-only-header,
            .print-only-signatures {
                display: none;
            }

            @media print {
                body.wms-body {
                    background: #ffffff !important;
                }

                body.wms-body::before {
                    display: none !important;
                }

                .v14-topbar,
                .v14-left-dock,
                .v14-greeting-row,
                .no-print {
                    display: none !important;
                }

                .print-only-header,
                .print-only-signatures {
                    display: block !important;
                }

                .v14-shell {
                    padding: 0 !important;
                    max-width: 100% !important;
                    display: block !important;
                }

                .print-shift-grid {
                    grid-template-columns: repeat(3, 1fr) !important;
                    gap: 10px !important;
                    margin-bottom: 14px !important;
                }

                .v14-card {
                    background: #ffffff !important;
                    backdrop-filter: none !important;
                    box-shadow: none !important;
                    border: 1px solid #cbd5e1 !important;
                    border-radius: 6px !important;
                    padding: 12px 14px !important;
                    margin-bottom: 14px !important;
                    break-inside: avoid;
                }

                .v14-table th,
                .v14-table td {
                    padding: 6px 8px !important;
                    font-size: 11px !important;
                }
            }
        </style>

        <script>
            const logSearchInput = document.getElementById('log_live_search');
            if (logSearchInput) {
                logSearchInput.addEventListener('input', function() {
                    const keyword = this.value.toLowerCase();
                    document.querySelectorAll('#report_logs_table tbody tr.log-row').forEach(row => {
                        row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
                    });
                });
            }
        </script>
    @endsection
