<div align="center">

  <h1>📦 WMS Pallet Monitor v2 — Gudang Finished Goods P2</h1>
  <p>
    <strong>Sistem Monitoring Ketersediaan Fisik Pallet & Kapasitas Ruang Gudang Real-Time</strong><br />
    Dirancang ramping, cepat, dan akurat untuk operasional harian <strong>Gudang Finished Goods P2</strong>.
  </p>

  <p>
    <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
    <img src="https://img.shields.io/badge/PostgreSQL-Database-336791?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL" />
    <img src="https://img.shields.io/badge/Tailwind_CSS-UI-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS" />
    <img src="https://img.shields.io/badge/Timezone-WIB_(Asia%2FJakarta)-10B981?style=for-the-badge" alt="Timezone" />
  </p>

</div>

---

## 🎯 Latar Belakang Pengembangan (`v1` ➔ `v2`)

Pada versi awal (`warehouse-fg`), sistem dirancang dengan cakupan multi-gudang dan pemetaan slot rak yang kompleks sehingga kurang praktis untuk alur kerja cepat di **Gudang P2**. Berdasarkan hasil evaluasi dan masukan dari **Project Supervisor**, **v2** dibangun ulang secara fokus untuk menjawab kebutuhan inti lapangan:

| Aspek | Versi Awal (`v1`) | WMS Pallet Monitor (`v2` — Gudang P2) |
| :--- | :--- | :--- |
| **Fokus Gudang** | Multi-gudang umum | **Spesifik Gudang Finished Goods P2** |
| **Validasi Stok** | Hanya cek slot rak | **Dual-Check (Fisik Pallet Kosong + Sisa Slot Ruang P2)** |
| **Kalkulasi Masuk** | Input manual | **Kalkulator Simulasi & Auto-Convert Karton ➔ Pallet per SKU** |
| **Manajemen Aset** | Statis | **Dinamis (Pengadaan Baru, Bad Stock, Repair, Afkir)** |
| **Operasional Shift** | Belum terpisah | **Terintegrasi Shift 1, 2, 3 + Ringkasan Serah Terima & Export CSV** |

---

## ✨ Fitur Utama

- **📊 Dashboard Monitoring Real-Time**
  Memantau sisa fisik pallet siap pakai, sisa kapasitas slot ruang P2 (lengkap dengan *progress bar* okupansi), serta akumulasi barang masuk dan keluar harian.
- **🔍 Simulasi Kecukupan & Auto-Convert SKU**
  Indikator status **🟢 AMAN** atau **🔴 TIDAK CUKUP** secara instan sebelum barang masuk dicatat, baik melalui input jumlah pallet langsung maupun konversi otomatis dari jumlah dus/karton SKU.
- **⚡ Pencatatan Aktivitas & Auto-Rollback**
  Mendukung transaksi `IN` (Masuk), `OUT` (Keluar), `ADD_PALLET` (Pengadaan Baru), `DAMAGED` (Pallet Rusak), `REPAIR` (Perbaikan), dan `DISPOSE` (Afkir) dengan pengembalian stok otomatis jika log dibatalkan.
- **🔐 Role-Based Access Control (RBAC)**
  - **Petugas Lapangan:** Input pergerakan harian per shift, simulasi kecukupan, dan cetak/ekspor laporan.
  - **Supervisor / Admin:** Pengaturan kapasitas gudang, *stock opname* aset pallet, impor massal SKU via CSV, dan manajemen akun pengguna.
- **📑 Rekap Laporan, Serah Terima Shift & Export CSV**
  Filter berdasarkan rentang tanggal dan shift kerja (`Shift 1`, `Shift 2`, `Shift 3`), ringkasan pergerakan per Kode SKU, cetak laporan siap print, dan unduh data dalam format `.csv`.

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8.2+ & Laravel Framework
- **Database:** PostgreSQL
- **Frontend:** Blade Templating, Tailwind CSS, & Vanilla JavaScript

---

## 🚀 Panduan Instalasi Lokal

1. **Clone repository ini**
   <pre><code>git clone https://github.com/Marwann-styd/warehouse-fg-v2.git
cd warehouse-fg-v2</code></pre>

2. **Install dependency PHP**
   <pre><code>composer install</code></pre>

3. **Salin file environment & generate application key**
   <pre><code>cp .env.example .env
php artisan key:generate</code></pre>

4. **Atur koneksi database & zona waktu di file `.env`**
   <pre><code>DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=warehouse_fg_v2
DB_USERNAME=postgres
DB_PASSWORD=password_anda

APP_TIMEZONE=Asia/Jakarta</code></pre>

5. **Jalankan migrasi database beserta data awal (Seeder)**
   <pre><code>php artisan migrate --seed</code></pre>

6. **Nyalakan server lokal**
   <pre><code>php artisan serve</code></pre>
   Buka browser dan akses **`http://127.0.0.1:8000`**.

---

## 🔑 Akun Demo Default

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Supervisor / Admin** | `admin@p2.local` | `password` | Akses penuh (Dashboard, Laporan, Master Aset & SKU, Kelola Akun) |
| **Petugas Lapangan** | `petugas@p2.local` | `password` | Operasional harian (Dashboard, Kalkulator, Input Log, Laporan) |

---

<div align="center">
  <sub>Dikembangkan oleh <strong>Marwan Setyadi (Kupeng)</strong> — Proyek Kerja Praktik (KP) Sistem Informasi Gudang Finished Goods P2</sub>
</div>
