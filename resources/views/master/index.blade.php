@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Master Aset Pallet, Kapasitas & SKU — Gudang P2</h1>
        <p class="text-sm text-slate-500">Halaman khusus Supervisor/Admin untuk sinkronisasi fisik pallet P2, kapasitas
            ruang, import SKU, dan kelola akun.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Form Update Aset Pallet & Kapasitas P2 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 h-fit">
            <h2 class="text-base font-extrabold text-slate-800 mb-4">🏭 Pengaturan Fisik Pallet & Kapasitas Gudang P2</h2>
            <form action="{{ route('master.status.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Nama Gudang</label>
                    <input type="text" name="warehouse_name" value="{{ old('warehouse_name', $status->warehouse_name) }}"
                        required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Total Aset Fisik Pallet P2 *</label>
                        <input type="number" name="total_pallets"
                            value="{{ old('total_pallets', $status->total_pallets) }}" min="1" required
                            class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm font-bold">
                        <p class="text-[11px] text-slate-400 mt-1">Ubah angka ini jika ada penambahan/pengurangan aset
                            pallet P2.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Kapasitas Maksimal Slot P2 *</label>
                        <input type="number" name="max_capacity_slots"
                            value="{{ old('max_capacity_slots', $status->max_capacity_slots) }}" min="1" required
                            class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm font-bold">
                        <p class="text-[11px] text-slate-400 mt-1">Daya tampung maksimal ruang Gudang P2.</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 pt-2 border-t">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Pallet Terpakai</label>
                        <input type="number" name="used_pallets" value="{{ old('used_pallets', $status->used_pallets) }}"
                            min="0" required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Pallet Rusak (Bad)</label>
                        <input type="number" name="damaged_pallets"
                            value="{{ old('damaged_pallets', $status->damaged_pallets) }}" min="0" required
                            class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm text-rose-600 font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Slot P2 Terisi</label>
                        <input type="number" name="used_slots" value="{{ old('used_slots', $status->used_slots) }}"
                            min="0" required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-sm transition">
                    Simpan Perubahan Data P2
                </button>
            </form>
        </div>

        <!-- Master Kode SKU Gudang P2 + Import CSV -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h2 class="text-base font-extrabold text-slate-800">📦 Daftar Kode SKU Gudang P2</h2>
                <a href="{{ route('master.products.template') }}" class="text-xs font-bold text-blue-600 hover:underline">
                    ⬇️ Download Template CSV
                </a>
            </div>

            <!-- Form Import Massal CSV -->
            <form action="{{ route('master.products.import') }}" method="POST" enctype="multipart/form-data"
                class="bg-slate-50 border border-dashed border-slate-300 rounded-xl p-3 mb-4 flex flex-col sm:flex-row items-center gap-2">
                @csrf
                <input type="file" name="csv_file" accept=".csv,.txt" required
                    class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-200 file:text-slate-800 hover:file:bg-slate-300 w-full">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-xs whitespace-nowrap w-full sm:w-auto">
                    📤 Import CSV
                </button>
            </form>

            <!-- Form Tambah Satuan -->
            <form action="{{ route('master.products.store') }}" method="POST"
                class="grid grid-cols-1 sm:grid-cols-12 gap-2 mb-5 pb-5 border-b">
                @csrf
                <input type="text" name="sku_code" placeholder="Kode SKU" required
                    class="sm:col-span-3 border border-slate-300 rounded-xl px-3 py-2 text-xs font-mono">
                <input type="text" name="name" placeholder="Nama Produk / Varian" required
                    class="sm:col-span-5 border border-slate-300 rounded-xl px-3 py-2 text-xs">
                <input type="number" name="cartons_per_pallet" placeholder="Ktn/Pallet" min="1" required
                    class="sm:col-span-2 border border-slate-300 rounded-xl px-3 py-2 text-xs">
                <button type="submit"
                    class="sm:col-span-2 bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 rounded-xl text-xs">
                    + Tambah
                </button>
            </form>

            <div class="overflow-x-auto max-h-80">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase">
                            <th class="py-2 px-2">Kode SKU</th>
                            <th class="py-2 px-2">Nama Produk</th>
                            <th class="py-2 px-2 text-right">Isi / Pallet</th>
                            <th class="py-2 px-2 text-center">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($products as $product)
                            <tr>
                                <td class="py-2.5 px-2 font-mono font-bold text-slate-700">{{ $product->sku_code }}</td>
                                <td class="py-2.5 px-2">{{ $product->name }}</td>
                                <td class="py-2.5 px-2 text-right font-semibold">{{ $product->cartons_per_pallet }} ktn
                                </td>
                                <td class="py-2.5 px-2 text-center">
                                    <form action="{{ route('master.products.destroy', $product) }}" method="POST"
                                        onsubmit="return confirm('Hapus SKU ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-rose-600 hover:underline font-semibold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">Belum ada data SKU.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kelola Akun Petugas & Supervisor -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <h2 class="text-base font-extrabold text-slate-800 mb-4">👥 Kelola Akun Pengguna Gudang P2</h2>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <form action="{{ route('master.users.store') }}" method="POST" class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Nama Lengkap Petugas" required
                    class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
                <input type="email" name="email" placeholder="Email Login" required
                    class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
                <div class="grid grid-cols-2 gap-2">
                    <select name="role" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                        <option value="petugas">Petugas Lapangan</option>
                        <option value="admin">Supervisor / Admin</option>
                    </select>
                    <input type="password" name="password" placeholder="Password (min 6)" required
                        class="border border-slate-300 rounded-xl px-3 py-2 text-xs">
                </div>
                <button type="submit"
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 rounded-xl text-xs">
                    + Buat Akun Baru
                </button>
            </form>

            <div class="lg:col-span-2 overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase">
                            <th class="py-2 px-2">Nama</th>
                            <th class="py-2 px-2">Email</th>
                            <th class="py-2 px-2">Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $u)
                            <tr>
                                <td class="py-2.5 px-2 font-semibold">{{ $u->name }}</td>
                                <td class="py-2.5 px-2 font-mono text-slate-600">{{ $u->email }}</td>
                                <td class="py-2.5 px-2 uppercase">
                                    <span
                                        class="px-2 py-0.5 rounded font-bold {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $u->role }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
