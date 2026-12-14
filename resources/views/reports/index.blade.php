@extends('layouts.app')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Rekap Pergerakan Pallet — Gudang P2</h1>
            <p class="text-sm text-slate-500">Ringkasan serah terima per shift & export laporan (siap disesuaikan dengan
                template resmi Gudang P2).</p>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="date" name="start_date" value="{{ $startDate }}"
                class="border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white">
            <span class="text-slate-400">s/d</span>
            <input type="date" name="end_date" value="{{ $endDate }}"
                class="border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white">

            <select name="shift" class="border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white font-semibold">
                <option value="ALL" {{ $shift === 'ALL' ? 'selected' : '' }}>Semua Shift</option>
                <option value="Shift 1" {{ $shift === 'Shift 1' ? 'selected' : '' }}>Shift 1</option>
                <option value="Shift 2" {{ $shift === 'Shift 2' ? 'selected' : '' }}>Shift 2</option>
                <option value="Shift 3" {{ $shift === 'Shift 3' ? 'selected' : '' }}>Shift 3</option>
            </select>

            <button type="submit"
                class="bg-slate-900 text-white px-4 py-2 rounded-xl text-sm font-semibold">Filter</button>

            <a href="{{ route('reports.export', ['start_date' => $startDate, 'end_date' => $endDate, 'shift' => $shift]) }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">
                📥 Export CSV
            </a>

            <button type="button" onclick="window.print()"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">
                🖨️ Cetak
            </button>
        </form>
    </div>

    <!-- Ringkasan Serah Terima per Shift -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @foreach ($shiftSummary as $shiftName => $data)
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-extrabold text-slate-800">{{ $shiftName }}</span>
                    <span class="text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-semibold">Serah
                        Terima</span>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center pt-2 border-t text-xs">
                    <div>
                        <p class="text-slate-400">Masuk</p>
                        <p class="font-extrabold text-emerald-600 text-base">+{{ $data['in'] }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Keluar</p>
                        <p class="font-extrabold text-amber-600 text-base">-{{ $data['out'] }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Rusak</p>
                        <p class="font-extrabold text-rose-600 text-base">{{ $data['bad'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Rekap per Kode SKU -->
    @if ($skuSummary->isNotEmpty())
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 mb-6 overflow-x-auto">
            <h2 class="text-base font-extrabold text-slate-800 mb-3">📦 Ringkasan Pergerakan per Kode SKU</h2>
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b-2 border-slate-200 text-xs uppercase text-slate-500">
                        <th class="py-2.5 px-3">Kode SKU</th>
                        <th class="py-2.5 px-3">Nama Produk</th>
                        <th class="py-2.5 px-3 text-right">Masuk (Pallet / Ktn)</th>
                        <th class="py-2.5 px-3 text-right">Keluar (Pallet / Ktn)</th>
                        <th class="py-2.5 px-3 text-right">Selisih Bersih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($skuSummary as $item)
                        @php $net = $item['in_pallets'] - $item['out_pallets']; @endphp
                        <tr>
                            <td class="py-2.5 px-3 font-mono font-bold text-xs">{{ $item['sku_code'] }}</td>
                            <td class="py-2.5 px-3 text-xs">{{ $item['name'] }}</td>
                            <td class="py-2.5 px-3 text-right text-emerald-600 font-bold">
                                +{{ $item['in_pallets'] }} plt <span
                                    class="text-slate-400 font-normal text-xs">({{ $item['in_cartons'] }} ktn)</span>
                            </td>
                            <td class="py-2.5 px-3 text-right text-amber-600 font-bold">
                                -{{ $item['out_pallets'] }} plt <span
                                    class="text-slate-400 font-normal text-xs">({{ $item['out_cartons'] }} ktn)</span>
                            </td>
                            <td
                                class="py-2.5 px-3 text-right font-extrabold {{ $net >= 0 ? 'text-slate-800' : 'text-rose-600' }}">
                                {{ $net >= 0 ? '+' . $net : $net }} plt
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Tabel Detail Log -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b-2 border-slate-200 text-xs uppercase text-slate-500">
                    <th class="py-3 px-3">Tanggal</th>
                    <th class="py-3 px-3">Shift</th>
                    <th class="py-3 px-3">Jenis</th>
                    <th class="py-3 px-3">Kode SKU</th>
                    <th class="py-3 px-3 text-right">Jumlah Pallet</th>
                    <th class="py-3 px-3 text-right">Jumlah Karton</th>
                    <th class="py-3 px-3">Petugas</th>
                    <th class="py-3 px-3">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr>
                        <td class="py-2.5 px-3">{{ $log->log_date->format('d/m/Y') }}</td>
                        <td class="py-2.5 px-3 text-xs font-bold text-slate-700">{{ $log->shift }}</td>
                        <td class="py-2.5 px-3 font-bold text-xs">{{ $log->type }}</td>
                        <td class="py-2.5 px-3 font-mono text-xs">{{ $log->product->sku_code ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-right font-bold">{{ $log->pallet_qty }}</td>
                        <td class="py-2.5 px-3 text-right">{{ $log->carton_qty ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-xs">{{ $log->user->name }}</td>
                        <td class="py-2.5 px-3 text-xs text-slate-600">{{ $log->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-400">Tidak ada data pada rentang tanggal/shift
                            ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
