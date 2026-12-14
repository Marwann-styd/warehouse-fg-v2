@extends('layouts.app')

@section('page_title', 'Master Aset Pallet, Kapasitas & SKU — Gudang P2')
@section('page_subtitle', 'Pengaturan fisik pallet P2, kapasitas maksimal ruang, import massal SKU, dan manajemen akun
    petugas.')

@section('content')
    <!-- Grid Atas: Pengaturan Aset P2 & Master Kode SKU -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(430px, 1fr)); gap: 20px; align-items: start; margin-bottom: 20px;">
        <!-- Form Update Aset Pallet & Kapasitas P2 -->
        <div class="v14-card">
            <div class="v14-card-header">
                <h2 class="v14-card-title">🏭 Pengaturan Fisik Pallet & Kapasitas Gudang P2</h2>
            </div>
            <form action="{{ route('master.status.update') }}" method="POST"
                style="display: flex; flex-direction: column; gap: 14px;">
                @csrf
                @method('PUT')

                <div>
                    <label class="v14-label">Nama Gudang</label>
                    <input type="text" name="warehouse_name" value="{{ old('warehouse_name', $status->warehouse_name) }}"
                        required class="v14-input">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label class="v14-label">Total Aset Fisik Pallet P2 *</label>
                        <input type="number" name="total_pallets"
                            value="{{ old('total_pallets', $status->total_pallets) }}" min="1" required
                            class="v14-input mono" style="font-weight: 700;">
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Ubah angka ini jika ada
                            penambahan/pengurangan aset pallet P2.</div>
                    </div>

                    <div>
                        <label class="v14-label">Kapasitas Maksimal Slot P2 *</label>
                        <input type="number" name="max_capacity_slots"
                            value="{{ old('max_capacity_slots', $status->max_capacity_slots) }}" min="1" required
                            class="v14-input mono" style="font-weight: 700;">
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Daya tampung maksimal
                            ruang Gudang P2.</div>
                    </div>
                </div>

                <div
                    style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; padding-top: 14px; border-top: 1px solid var(--border-subtle);">
                    <div>
                        <label class="v14-label">Pallet Terpakai</label>
                        <input type="number" name="used_pallets" value="{{ old('used_pallets', $status->used_pallets) }}"
                            min="0" required class="v14-input mono">
                    </div>
                    <div>
                        <label class="v14-label">Pallet Rusak (Bad)</label>
                        <input type="number" name="damaged_pallets"
                            value="{{ old('damaged_pallets', $status->damaged_pallets) }}" min="0" required
                            class="v14-input mono" style="color: var(--v1-rose); font-weight: 700;">
                    </div>
                    <div>
                        <label class="v14-label">Slot P2 Terisi</label>
                        <input type="number" name="used_slots" value="{{ old('used_slots', $status->used_slots) }}"
                            min="0" required class="v14-input mono">
                    </div>
                </div>

                <button type="submit" class="v14-btn v14-btn-emerald" style="width: 100%; padding: 11px; margin-top: 4px;">
                    Simpan Perubahan Data P2
                </button>
            </form>
        </div>

        <!-- Master Kode SKU Gudang P2 + Import CSV -->
        <div class="v14-card">
            <div class="v14-card-header">
                <h2 class="v14-card-title">📦 Daftar Kode SKU Gudang P2</h2>
                <a href="{{ route('master.products.template') }}" class="v14-btn v14-btn-soft"
                    style="padding: 6px 12px; font-size: 12px; color: var(--v1-blue);">
                    ⬇️ Template CSV
                </a>
            </div>

            <!-- Form Import Massal CSV -->
            <form action="{{ route('master.products.import') }}" method="POST" enctype="multipart/form-data"
                style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 14px; padding: 12px 14px; margin-bottom: 14px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;">
                @csrf
                <input type="file" name="csv_file" accept=".csv,.txt" required
                    style="font-size: 12.5px; color: var(--text-secondary); flex: 1; min-width: 180px;">
                <button type="submit" class="v14-btn v14-btn-blue" style="padding: 8px 14px; font-size: 12px;">
                    📤 Import CSV
                </button>
            </form>

            <!-- Form Tambah Satuan -->
            <form action="{{ route('master.products.store') }}" method="POST"
                style="display: grid; grid-template-columns: 1.2fr 2fr 0.9fr auto; gap: 8px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--border-subtle);">
                @csrf
                <input type="text" name="sku_code" placeholder="Kode SKU" required class="v14-input mono"
                    style="font-size: 12.5px; padding: 8px 10px;">
                <input type="text" name="name" placeholder="Nama Produk / Varian" required class="v14-input"
                    style="font-size: 12.5px; padding: 8px 10px;">
                <input type="number" name="cartons_per_pallet" placeholder="Ktn/Plt" min="1" required
                    class="v14-input mono" style="font-size: 12.5px; padding: 8px 10px;">
                <button type="submit" class="v14-btn v14-btn-dark" style="padding: 8px 14px; font-size: 12px;">
                    + Tambah
                </button>
            </form>

            <div class="v14-table-wrap" style="max-height: 310px; overflow-y: auto;">
                <table class="v14-table">
                    <thead>
                        <tr>
                            <th>Kode SKU</th>
                            <th>Nama Produk</th>
                            <th style="text-align: right;">Isi / Pallet</th>
                            <th style="text-align: center;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td class="mono" style="font-weight: 700; font-size: 12.5px;">{{ $product->sku_code }}
                                </td>
                                <td style="font-size: 13px;">{{ $product->name }}</td>
                                <td class="mono" style="text-align: right; font-weight: 700; font-size: 13px;">
                                    {{ $product->cartons_per_pallet }} ktn</td>
                                <td style="text-align: center;">
                                    <form action="{{ route('master.products.destroy', $product) }}" method="POST"
                                        onsubmit="return confirm('Hapus SKU ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background: none; border: none; color: var(--v1-rose); font-size: 12.5px; font-weight: 700; cursor: pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 24px; text-align: center; color: var(--text-muted);">
                                    Belum ada data SKU.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kelola Akun Petugas & Supervisor -->
    <div class="v14-card">
        <div class="v14-card-header">
            <h2 class="v14-card-title">👥 Kelola Akun Pengguna Gudang P2</h2>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 22px; align-items: start;" class="v14-users-grid">
            <form action="{{ route('master.users.store') }}" method="POST"
                style="display: flex; flex-direction: column; gap: 11px;">
                @csrf
                <input type="text" name="name" placeholder="Nama Lengkap Petugas" required class="v14-input"
                    style="font-size: 13.5px;">
                <input type="email" name="email" placeholder="Email Login" required class="v14-input"
                    style="font-size: 13.5px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                    <select name="role" class="v14-select" style="font-size: 13px; font-weight: 600;">
                        <option value="petugas">Petugas Lapangan</option>
                        <option value="admin">Supervisor / Admin</option>
                    </select>
                    <input type="password" name="password" placeholder="Password (min 6)" required class="v14-input"
                        style="font-size: 13px;">
                </div>
                <button type="submit" class="v14-btn v14-btn-dark" style="width: 100%; padding: 10px; font-size: 13px;">
                    + Buat Akun Baru
                </button>
            </form>

            <div class="v14-table-wrap">
                <table class="v14-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                            <tr>
                                <td style="font-weight: 700;">{{ $u->name }}</td>
                                <td class="mono" style="font-size: 13px; color: var(--text-secondary);">
                                    {{ $u->email }}</td>
                                <td>
                                    <span class="v14-pill {{ $u->role === 'admin' ? 'repair' : 'dispose' }}"
                                        style="text-transform: uppercase;">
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

    <style>
        @media (max-width: 900px) {
            .v14-users-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
@endsection
