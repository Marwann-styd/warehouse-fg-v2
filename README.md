# WMS Pallet Monitor v2 — Gudang Finished Goods P2

Sistem Monitoring Ketersediaan Fisik Pallet dan Kapasitas Ruang Penyimpanan berbasis web yang dibangun menggunakan **Laravel** dan **PostgreSQL**, dirancang khusus untuk menyederhanakan alur operasional harian **Gudang Finished Goods P2**.

---

## Latar Belakang Pengembangan (v1 → v2)

Pada versi awal (`warehouse-fg`), sistem dirancang dengan cakupan multi-gudang dan pemetaan slot rak yang kompleks sehingga kurang praktis untuk kebutuhan operasional harian di **Gudang P2**. Berdasarkan hasil evaluasi dan masukan dari *Project Supervisor*, **v2** dibangun ulang secara fokus dan ramping untuk menjawab kebutuhan utama lapangan:

1. **Dual-Check Kecukupan Harian:** Memastikan dua syarat utama sebelum barang masuk — ketersediaan **fisik papan pallet kosong** dan **sisa kapasitas slot ruang Gudang P2**.
2. **Kalkulator Simulasi Otomatis:** Menghitung kebutuhan pallet secara instan baik dari jumlah pallet langsung maupun konversi otomatis dari jumlah karton/dus berdasarkan standar masing-masing Kode SKU.
3. **Manajemen Aset Dinamis:** Memudahkan Supervisor menyesuaikan total aset fisik pallet P2 saat terjadi pengadaan baru, kerusakan (*bad stock*), perbaikan (*repair*), maupun pemusnahan (*afkir*).
4. **Serah Terima Shift & Laporan:** Pencatatan transaksi berbasis shift kerja (**Shift 1, Shift 2, Shift 3**) lengkap dengan ringkasan serah terima, cetak laporan, dan ekspor ke format **CSV/Excel**.

---

## Fitur Utama

- **Dashboard Monitoring Real-Time:** Menampilkan sisa fisik pallet siap pakai, sisa kapasitas ruang P2 (beserta persentase okupansi), serta akumulasi barang masuk dan keluar hari ini.
- **Simulasi Cek Kecukupan & Auto-Convert SKU:** Indikator status **AMAN (Hijau)** atau **TIDAK CUKUP (Merah)** secara *real-time* sebelum barang masuk dicatat.
- **Pencatatan Aktivitas Gudang P2:** Mendukung pencatatan Barang Masuk (`IN`), Barang Keluar (`OUT`), Tambah Aset Pallet Baru (`ADD_PALLET`), Pallet Rusak (`DAMAGED`), Perbaikan (`REPAIR`), dan Afkir (`DISPOSE`) dengan fitur *auto-rollback* jika log dibatalkan.
- **Role-Based Access Control (RBAC):** Pemisahan hak akses antara **Petugas Lapangan** (operasional harian & laporan) dan **Supervisor / Admin** (pengaturan aset pallet, kapasitas maksimal, impor massal SKU CSV, dan manajemen akun).
- **Rekap & Ekspor Laporan:** Filter per rentang tanggal dan shift kerja, ringkasan serah terima antar shift, rekap pergerakan per SKU, serta ekspor langsung ke file `.csv`.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+ / Laravel Framework
- **Database:** PostgreSQL
- **Frontend:** Blade Template + Tailwind CSS + Vanilla JavaScript

---

## Instalasi Lokal

1. **Clone repository:**
   ```bash
   git clone [https://github.com/Marwann-styd/warehouse-fg-v2.git](https://github.com/Marwann-styd/warehouse-fg-v2.git)
   cd warehouse-fg-v2

2. **Install dependency PHP:**
    composer install

3. **Konfigurasi environment:**
    cp .env.example .env
    php artisan key:generate

 Sesuaikan konfigurasi database PostgreSQL (DB_DATABASE=warehouse_fg_v2) dan zona waktu (APP_TIMEZONE=Asia/Jakarta) di file .env.

4. **Migrasi database & seeder awal:**
    php artisan migrate --seed

5. **jalankan server pengembangan:**
    php artisan serve

Akses aplikasi melalui browser di http://127.0.0.1:8000.

**Akun Demo Default**
Role,Email,Password
Supervisor / Admin,admin@p2.local,password
Petugas Lapangan,petugas@p2.local,password

---

### Step 2: Set Zona Waktu WIB di `.env`
Buka file **`.env`** di root proyek lu, cari baris `APP_TIMEZONE=UTC` (atau kalau belum ada, tambahin tepat di bawah `APP_URL=http://localhost`), dan ubah jadi:
```env
APP_TIMEZONE=Asia/Jakarta

Jadi setiap transaksi masuk/keluar yang dicatat dan di-export ke CSV langsung pakai jam WIB akurat, bukan mundur 7 jam ke UTC lagi.
