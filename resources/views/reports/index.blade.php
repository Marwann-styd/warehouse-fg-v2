@extends('layouts.app')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Rekap Pergerakan Pallet — Gudang P2</h1>
            <p class="text-sm text-slate-500">Kerangka sementara (siap disesuaikan dengan format laporan resmi Gudang P2).
            </p>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="date" name="start_date" value="{{ $startDate }}"
                class="border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white">
            <span class="text-slate-400">s/d</span>
            <input type="date" name="end_date" value="{{ $endDate }}"
                class="border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white">
            <button type="submit"
                class="bg-slate-900 text-white px-4 py-2 rounded-xl text-sm font-semibold">Filter</button>
            <button type="button" onclick="window.print()"
                class="bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-semibold">🖨️ Cetak</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b-2 border-slate-200 text-xs uppercase text-slate-500">
                    <th class="py-3 px-3">Tanggal</th>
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
                        <td class="py-2.5 px-3 font-bold text-xs">{{ $log->type }}</td>
                        <td class="py-2.5 px-3 font-mono text-xs">{{ $log->product->sku_code ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-right font-bold">{{ $log->pallet_qty }}</td>
                        <td class="py-2.5 px-3 text-right">{{ $log->carton_qty ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-xs">{{ $log->user->name }}</td>
                        <td class="py-2.5 px-3 text-xs text-slate-600">{{ $log->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada data pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
