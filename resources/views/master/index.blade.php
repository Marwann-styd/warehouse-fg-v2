@extends('layouts.app')

@section('page_title', 'Master Data Aset, Kapasitas & SKU')
@section('page_subtitle', 'Pengaturan total fisik pallet, kapasitas maksimal ruang, impor massal SKU, dan pengelolaan
    akun pengguna.')

@section('content')
    <!-- Grid Atas: Pengaturan Aset & Daftar Kode SKU -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(430px, 1fr)); gap: 20px; align-items: start; margin-bottom: 20px;">
        <!-- Form Pengaturan Aset Pallet & Kapasitas Ruang -->
        <div class="v14-card">
            <div class="v14-card-header">
                <h2 class="v14-card-title">Pengaturan Fisik Pallet & Kapasitas Ruang</h2>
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
                        <label class="v14-label">Total Aset Fisik Pallet *</label>
                        <input type="number" name="total_pallets"
                            value="{{ old('total_pallets', $status->total_pallets) }}" min="1" required
                            class="v14-input mono" style="font-weight: 700;">
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Sesuaikan angka ini jika
                            ada penambahan atau pengurangan aset pallet.</div>
                    </div>

                    <div>
                        <label class="v14-label">Kapasitas Maksimal Slot *</label>
                        <input type="number" name="max_capacity_slots"
                            value="{{ old('max_capacity_slots', $status->max_capacity_slots) }}" min="1" required
                            class="v14-input mono" style="font-weight: 700;">
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Daya tampung maksimal
                            ruang penyimpanan Gudang P2.</div>
                    </div>
                </div>

                <div
                    style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; padding-top: 14px; border-top: 1px solid rgba(15, 23, 42, 0.08);">
                    <div>
                        <label class="v14-label">Pallet Terpakai</label>
                        <input type="number" name="used_pallets" value="{{ old('used_pallets', $status->used_pallets) }}"
                            min="0" required class="v14-input mono">
                    </div>
                    <div>
                        <label class="v14-label">Pallet Rusak</label>
                        <input type="number" name="damaged_pallets"
                            value="{{ old('damaged_pallets', $status->damaged_pallets) }}" min="0" required
                            class="v14-input mono" style="color: var(--v1-rose); font-weight: 700;">
                    </div>
                    <div>
                        <label class="v14-label">Slot Ruang Terisi</label>
                        <input type="number" name="used_slots" value="{{ old('used_slots', $status->used_slots) }}"
                            min="0" required class="v14-input mono">
                    </div>
                </div>

                <button type="submit" class="v14-btn v14-btn-emerald" style="width: 100%; padding: 11px; margin-top: 4px;">
                    Simpan Perubahan Data Gudang
                </button>
            </form>
        </div>

        <!-- Daftar Kode SKU + Impor CSV + Edit + Pencarian Cepat -->
        <div class="v14-card">
            <div class="v14-card-header">
                <h2 class="v14-card-title">Daftar Kode SKU ({{ $products->count() }})</h2>
                <a href="{{ route('master.products.template') }}" class="v14-btn v14-btn-soft"
                    style="padding: 6px 12px; font-size: 12px; color: var(--v1-blue);">
                    Template CSV
                </a>
            </div>

            <!-- Form Impor Massal CSV -->
            <form action="{{ route('master.products.import') }}" method="POST" enctype="multipart/form-data"
                style="background: rgba(255, 255, 255, 0.55); border: 1.5px dashed rgba(0, 84, 166, 0.3); border-radius: 14px; padding: 12px 14px; margin-bottom: 14px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;">
                @csrf
                <input type="file" name="csv_file" accept=".csv,.txt" required
                    style="font-size: 12.5px; color: var(--text-secondary); flex: 1; min-width: 180px;">
                <button type="submit" class="v14-btn v14-btn-blue" style="padding: 8px 14px; font-size: 12px;">
                    Impor CSV
                </button>
            </form>

            <!-- Form Tambah Satuan -->
            <form action="{{ route('master.products.store') }}" method="POST"
                style="display: grid; grid-template-columns: 1.2fr 2fr 0.9fr auto; gap: 8px; margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px solid rgba(15, 23, 42, 0.08);">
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

            <!-- Panel Ubah SKU (Muncul saat tombol Ubah diklik) -->
            <div id="edit_sku_panel"
                style="display: none; background: rgba(255, 255, 255, 0.9); border: 1.5px solid var(--v1-blue); border-radius: 14px; padding: 12px 14px; margin-bottom: 14px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                    <strong style="font-size: 13px; color: var(--v1-blue);">Ubah Data Kode SKU</strong>
                    <button type="button" onclick="closeEditSku()"
                        style="background: none; border: none; font-size: 11.5px; font-weight: 700; color: var(--text-muted); cursor: pointer;">✕
                        Tutup</button>
                </div>
                <form id="edit_sku_form" method="POST"
                    style="display: grid; grid-template-columns: 1.1fr 1.8fr 0.8fr auto; gap: 8px; align-items: center;">
                    @csrf
                    @method('PUT')
                    <input type="text" name="sku_code" id="edit_sku_code" required class="v14-input mono"
                        style="font-size: 12.5px; padding: 7px 10px;">
                    <input type="text" name="name" id="edit_sku_name" required class="v14-input"
                        style="font-size: 12.5px; padding: 7px 10px;">
                    <input type="number" name="cartons_per_pallet" id="edit_sku_cpp" min="1" required
                        class="v14-input mono" style="font-size: 12.5px; padding: 7px 10px;">
                    <button type="submit" class="v14-btn v14-btn-blue"
                        style="padding: 7px 13px; font-size: 12px;">Simpan</button>
                </form>
            </div>

            <!-- Pencarian Cepat SKU -->
            <div style="margin-bottom: 12px;">
                <input type="text" id="sku_live_search" placeholder="Cari cepat kode SKU atau nama produk..."
                    class="v14-input" style="font-size: 12.5px; padding: 8px 12px;">
            </div>

            <div class="v14-table-wrap" style="max-height: 290px; overflow-y: auto;">
                <table class="v14-table" id="sku_master_table">
                    <thead>
                        <tr>
                            <th>Kode SKU</th>
                            <th>Nama Produk</th>
                            <th style="text-align: right;">Isi / Pallet</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr class="sku-row">
                                <td class="mono" style="font-weight: 700; font-size: 12.5px;">{{ $product->sku_code }}
                                </td>
                                <td style="font-size: 13px;">{{ $product->name }}</td>
                                <td class="mono" style="text-align: right; font-weight: 700; font-size: 13px;">
                                    {{ $product->cartons_per_pallet }} ktn</td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <button type="button"
                                        onclick="openEditSku({{ $product->id }}, {{ Js::from($product->sku_code) }}, {{ Js::from($product->name) }}, {{ $product->cartons_per_pallet }})"
                                        style="background: rgba(0, 84, 166, 0.1); border: none; color: var(--v1-blue); padding: 4px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 700; cursor: pointer; margin-right: 4px;">
                                        Ubah
                                    </button>
                                    <form action="{{ route('master.products.destroy', $product) }}" method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Hapus kode SKU {{ $product->sku_code }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background: none; border: none; color: var(--v1-rose); font-size: 12px; font-weight: 700; cursor: pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 24px; text-align: center; color: var(--text-muted);">
                                    Belum ada data kode SKU.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pengelolaan Akun Petugas & Supervisor -->
    <div class="v14-card">
        <div class="v14-card-header">
            <div>
                <h2 class="v14-card-title">Pengelolaan Akun Pengguna Gudang P2</h2>
                <p style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">Tambah akun baru, ubah peran akses,
                    atur ulang kata sandi petugas, atau hapus akun nonaktif.</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 22px; align-items: start;" class="v14-users-grid">
            <!-- Form Buat Akun Baru -->
            <form action="{{ route('master.users.store') }}" method="POST"
                style="display: flex; flex-direction: column; gap: 11px;">
                @csrf
                <div>
                    <label class="v14-label">Nama Lengkap *</label>
                    <input type="text" name="name" placeholder="Nama Lengkap Petugas" required class="v14-input"
                        style="font-size: 13.5px;">
                </div>
                <div>
                    <label class="v14-label">Email Masuk *</label>
                    <input type="email" name="email" placeholder="nama@p2.local" required class="v14-input"
                        style="font-size: 13.5px;">
                </div>
                <div>
                    <label class="v14-label">Peran Akses *</label>
                    <select name="role" class="v14-select" style="font-size: 13px; font-weight: 600;">
                        <option value="petugas">Petugas Lapangan</option>
                        <option value="admin">Supervisor / Admin</option>
                    </select>
                </div>
                <div>
                    <label class="v14-label">Kata Sandi Baru (Min. 6 Karakter) *</label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <input type="password" name="password" id="create_user_pw" placeholder="Masukkan kata sandi..."
                            required class="v14-input" style="font-size: 13px; padding-right: 40px;">
                        <button type="button" onclick="togglePasswordVisibility('create_user_pw', this)"
                            title="Lihat / Sembunyikan Kata Sandi"
                            style="position: absolute; right: 10px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; padding: 4px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="v14-btn v14-btn-dark"
                    style="width: 100%; padding: 11px; font-size: 13px; margin-top: 2px;">
                    + Buat Akun Baru
                </button>
            </form>

            <!-- Kolom Kanan: Panel Ubah Akun & Reset Sandi + Tabel Pengguna -->
            <div>
                <div id="edit_user_panel"
                    style="display: none; background: rgba(255, 255, 255, 0.88); border: 1.5px solid var(--v1-blue); border-radius: 16px; padding: 16px 18px; margin-bottom: 16px; box-shadow: 0 8px 24px rgba(0, 84, 166, 0.12);">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                        <strong style="font-size: 14px; color: var(--v1-blue);">Ubah Akun & Atur Ulang Kata Sandi</strong>
                        <button type="button" onclick="closeEditUser()"
                            style="background: none; border: none; font-size: 12px; font-weight: 700; color: var(--text-muted); cursor: pointer;">
                            ✕ Tutup
                        </button>
                    </div>

                    <form id="edit_user_form" method="POST"
                        style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="v14-label">Nama Lengkap</label>
                            <input type="text" name="name" id="edit_user_name" required class="v14-input"
                                style="font-size: 13px;">
                        </div>
                        <div>
                            <label class="v14-label">Email Masuk</label>
                            <input type="email" name="email" id="edit_user_email" required class="v14-input"
                                style="font-size: 13px;">
                        </div>
                        <div>
                            <label class="v14-label">Peran Akses</label>
                            <select name="role" id="edit_user_role" class="v14-select"
                                style="font-size: 13px; font-weight: 600;">
                                <option value="petugas">Petugas Lapangan</option>
                                <option value="admin">Supervisor / Admin</option>
                            </select>
                        </div>
                        <div>
                            <label class="v14-label">Kata Sandi Baru (Kosongkan jika tetap)</label>
                            <div style="position: relative; display: flex; align-items: center;">
                                <input type="password" name="password" id="edit_user_pw"
                                    placeholder="Isi sandi baru jika lupa..." class="v14-input"
                                    style="font-size: 13px; padding-right: 40px;">
                                <button type="button" onclick="togglePasswordVisibility('edit_user_pw', this)"
                                    title="Lihat / Sembunyikan Kata Sandi"
                                    style="position: absolute; right: 10px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; padding: 4px;">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div
                            style="grid-column: 1 / -1; display: flex; justify-content: flex-end; gap: 8px; margin-top: 4px;">
                            <button type="button" onclick="closeEditUser()" class="v14-btn v14-btn-soft"
                                style="padding: 8px 14px; font-size: 12.5px;">Batal</button>
                            <button type="submit" class="v14-btn v14-btn-blue"
                                style="padding: 8px 18px; font-size: 12.5px;">Simpan Perubahan Akun</button>
                        </div>
                    </form>
                </div>

                <div class="v14-table-wrap">
                    <table class="v14-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $u)
                                <tr>
                                    <td style="font-weight: 700;">
                                        {{ $u->name }}
                                        @if ($u->id === auth()->id())
                                            <span
                                                style="font-size: 10.5px; color: var(--v1-emerald); font-weight: 700;">(Anda)</span>
                                        @endif
                                    </td>
                                    <td class="mono" style="font-size: 13px; color: var(--text-secondary);">
                                        {{ $u->email }}</td>
                                    <td>
                                        <span class="v14-pill {{ $u->role === 'admin' ? 'repair' : 'dispose' }}"
                                            style="text-transform: uppercase;">
                                            {{ $u->role === 'admin' ? 'SUPERVISOR' : 'PETUGAS' }}
                                        </span>
                                    </td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button"
                                            onclick="openEditUser({{ $u->id }}, {{ Js::from($u->name) }}, {{ Js::from($u->email) }}, {{ Js::from($u->role) }})"
                                            style="background: rgba(0, 84, 166, 0.1); border: none; color: var(--v1-blue); padding: 5px 11px; border-radius: 999px; font-size: 12px; font-weight: 700; cursor: pointer; margin-right: 4px;">
                                            Ubah / Reset Sandi
                                        </button>

                                        @if ($u->id !== auth()->id())
                                            <form action="{{ route('master.users.destroy', $u) }}" method="POST"
                                                style="display: inline;"
                                                onsubmit="return confirm('Yakin ingin menghapus akun {{ $u->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="background: rgba(225, 29, 72, 0.1); border: none; color: var(--v1-rose); padding: 5px 11px; border-radius: 999px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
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

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.style.color = isHidden ? 'var(--v1-blue)' : 'var(--text-muted)';
        }

        function openEditSku(id, code, name, cpp) {
            const panel = document.getElementById('edit_sku_panel');
            const form = document.getElementById('edit_sku_form');
            form.action = `/master-p2/products/${id}`;
            document.getElementById('edit_sku_code').value = code;
            document.getElementById('edit_sku_name').value = name;
            document.getElementById('edit_sku_cpp').value = cpp;
            panel.style.display = 'block';
        }

        function closeEditSku() {
            document.getElementById('edit_sku_panel').style.display = 'none';
        }

        // Pencarian Cepat Tabel SKU
        const skuSearchInput = document.getElementById('sku_live_search');
        if (skuSearchInput) {
            skuSearchInput.addEventListener('input', function() {
                const keyword = this.value.toLowerCase();
                document.querySelectorAll('#sku_master_table tbody tr.sku-row').forEach(row => {
                    row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        }

        function openEditUser(id, name, email, role) {
            const panel = document.getElementById('edit_user_panel');
            const form = document.getElementById('edit_user_form');
            form.action = `/master-p2/users/${id}`;
            document.getElementById('edit_user_name').value = name;
            document.getElementById('edit_user_email').value = email;
            document.getElementById('edit_user_role').value = role;
            document.getElementById('edit_user_pw').value = '';
            document.getElementById('edit_user_pw').type = 'password';
            panel.style.display = 'block';
            panel.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }

        function closeEditUser() {
            document.getElementById('edit_user_panel').style.display = 'none';
        }
    </script>
@endsection
