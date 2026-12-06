# Aplikasi Web Inventaris, Transaksi, dan Pelaporan Toko Sinar Mart

Aplikasi web dinamis berbasis **Laravel 11** dan **Tailwind CSS** (antarmuka minimalis *Black & White* dengan indikator semantik dan grafik **Chart.js**) yang terintegrasi dengan database **MySQL (`sinar_mart`)**. Aplikasi ini mencakup pengelolaan stok dan pengadaan barang, pencatatan transaksi kasir (POS), portal khusus pemasok, verifikasi pemilik, serta pelaporan laba kotor secara *real-time*.

---

## 1. ARSITEKTUR MVC & HAK AKSES

Aplikasi dibangun mengikuti pola **Model-View-Controller (MVC)** dengan proteksi rute berbasis peran (*Role-Based Access Control*):

- **Models (`app/Models/`)**:
  Terdiri dari 11 model Eloquent yang terhubung langsung ke tabel di `sinar_mart.sql`: `Pengguna` (`Authenticatable`), `Barang`, `Pemasok`, `PesananRestok`, `Penerimaan`, `DetailPenerimaan`, `Shift`, `Transaksi`, `DetailTransaksi`, `Retur`, dan `JejakPerubahan`.
- **Middleware (`app/Http/Middleware/RoleMiddleware.php`)**:
  Didaftarkan dengan alias `role` pada `bootstrap/app.php`. Memeriksa sesi login serta hak akses peran (`pemilik`, `admin_gudang`, `kasir`, `pemasok`). Akses ke modul di luar wewenang akan ditolak dengan halaman **403 Akses Ditolak**.
- **Controllers (`app/Http/Controllers/`)**:
  - **`AuthController`**: Autentikasi username & password (hash SHA-256), regenerasi sesi aman, pengalihan otomatis sesuai peran, dan logout aman (`invalidate` + `regenerateToken`).
  - **`Gudang\BarangController`**: CRUD barang dengan validasi kode barcode unik, penonaktifan barang (*soft delete*), validasi `harga_jual >= harga_beli` untuk non-pemilik, dan daftar peringatan stok menipis (`stok <= stok_minimum`).
  - **`Gudang\PesananRestokController`**: Penerbitan pesanan restok (PO) ke pemasok dengan nomor otomatis `PO-YYYYMMDD-XXX`.
  - **`Gudang\PenerimaanController`**: Pencatatan barang masuk berdasarkan faktur (jumlah baik, jumlah rusak, catatan kondisi) dengan status awal `menunggu` (belum menambah stok jual) serta pencatatan pembayaran `tunai` atau `utang` + tanggal jatuh tempo.
  - **`Pemilik\PemilikController`**: Dashboard analitik beserta grafik **Chart.js** (tren penjualan 7 hari & barang terlaris), verifikasi penerimaan (`sp_verifikasi_penerimaan`), penandaan transaksi `diduga_duplikat` wajib alasan, persetujuan retur (pemisahan barang layak jual vs rusak), ringkasan tutup shift, laporan penjualan harian/mingguan/bulanan & laba kotor per barang, pelunasan utang pemasok, serta log `jejak_perubahan`.
  - **`Pemasok\PortalPemasokController`**: Portal khusus pemasok yang membatasi seluruh query berdasarkan `pemasok_id` akun aktif, mencakup daftar pesanan restok (beserta konfirmasi pengiriman), status penerimaan barang, dan status pembayaran utang/lunas.
  - **`Kasir\KasirController`**: Buka/tutup shift (`sp_tutup_shift`, maksimal 1 shift terbuka per kasir), keranjang transaksi POS dengan validasi stok, penomoran otomatis `TRX-YYYYMMDD-XXXX`, diskon otomatis 5% untuk belanja `> Rp100.000`, pembayaran Tunai/QRIS/Transfer, cetak struk, serta pengajuan retur (maksimal 2 hari setelah pembelian).

---

## 2. DAFTAR HALAMAN PER PERAN

1. **Pemilik (`pemilik`)**: Dashboard & Grafik (`/pemilik/dashboard`), Data Barang & Harga (`/gudang/barang`), Pesanan Restok (`/gudang/pesanan`), Verifikasi Penerimaan (`/pemilik/verifikasi`), Status Transaksi (`/pemilik/transaksi`), Persetujuan Retur (`/pemilik/retur`), Ringkasan Shift (`/pemilik/shift`), Laporan & Laba (`/pemilik/laporan`), Utang Pemasok (`/pemilik/utang`), dan Jejak Perubahan (`/pemilik/jejak`).
2. **Admin Gudang (`admin_gudang`)**: Data Barang (`/gudang/barang`), Stok Menipis (`/gudang/stok-menipis`), Pesanan Restok (`/gudang/pesanan`), dan Penerimaan Barang (`/gudang/penerimaan`).
3. **Kasir (`kasir`)**: Transaksi Kasir & Cetak Struk (`/kasir/transaksi`), Buka / Tutup Shift (`/kasir/shift`), dan Pengajuan Retur (`/kasir/retur`).
4. **Pemasok (`pemasok`)**: Pesanan Restok (`/pemasok/pesanan`), Status Penerimaan (`/pemasok/penerimaan`), dan Status Pembayaran (`/pemasok/pembayaran`).

---

## 3. DATABASE (`sinar_mart.sql`)

Struktur database tersedia pada berkas [sinar\_mart.sql](https://www.google.com/search?q=sinar_mart.sql) untuk diimpor ke MySQL / MariaDB (nama database: `sinar_mart`):
- **Tabel Utama**: `pengguna`, `barang`, `pemasok`, `pesanan_restok`, `penerimaan`, `detail_penerimaan`, `shift`, `transaksi`, `detail_transaksi`, `retur`, dan `jejak_perubahan`.
- **Stored Procedure & Function**: `sp_simpan_transaksi`, `sp_tutup_shift`, `sp_verifikasi_penerimaan`, dan `fn_hitung_diskon`.
- **Triggers**: `tg_barang_au` (audit perubahan harga), `tg_detail_transaksi_bi` (validasi stok), `tg_detail_transaksi_ai` (pengurangan stok otomatis), serta `tg_transaksi_bd` & `tg_transaksi_bu` (penguncian transaksi lunas).

---

## 4. AKUN PENGGUNA DEFAULT

| Username | Password | Nama Lengkap | Peran (*Role*) | Hak Akses |
| :--- | :--- | :--- | :--- | :--- |
| `owner` | `owner123` | Pemilik Sinar Mart | `pemilik` | Akses penuh (Dashboard, Harga, Verifikasi, Retur, Shift, Laporan Laba, Utang, Jejak) |
| `gudang1` | `gudang123` | Admin Gudang 1 | `admin_gudang` | Data Barang, Stok Menipis, Pesanan Restok (PO), Penerimaan Barang |
| `kasir1` | `kasir123` | Kasir 1 | `kasir` | Buka/Tutup Shift, Transaksi POS, Cetak Struk, Pengajuan Retur |
| `pemasok1` | `pemasok123` | CV Tirta Makmur | `pemasok` | Pesanan Restok, Status Penerimaan, & Status Pembayaran milik sendiri |
| `pemasok2` | `pemasok223` | PT Sumber Segar | `pemasok` | Pesanan Restok, Status Penerimaan, & Status Pembayaran milik sendiri |

---

## 5. CAKUPAN PENGUJIAN (`LKPD TESTING.xlsx`)

Pengujian manual dilakukan terhadap **31 skenario uji** yang tercatat pada `LKPD TESTING.xlsx` dan didokumentasikan pada `LKPD_SAS_Pemrograman_Web_2-2.docx` (**B10–B77**):
- **Autentikasi & Hak Akses (Uji 1–4, 29, 31)**: Login multi-peran, penolakan password salah, proteksi URL antar-peran (`403 Akses Ditolak`), isolasi data antar-pemasok, serta logout & proteksi sesi.
- **P1. Pengelolaan Barang & Harga (Uji 5–8)**: Tambah barang baru, tolak duplikasi kode barcode, penetapan harga jual `>= harga_beli` & stok minimum oleh Pemilik, serta penonaktifan barang (*soft delete*).
- **P2. Pengadaan Barang Masuk (Uji 9–13, 30)**: Peringatan stok menipis, penerbitan PO otomatis, pencatatan barang masuk baik/rusak tanpa menambah stok sebelum diverifikasi, verifikasi Pemilik, pembayaran tunai/utang jatuh tempo, serta pemantauan oleh Pemasok.
- **P3–P6. Transaksi, Retur, Shift, & Pelaporan (Uji 14–28)**: Buka/tutup shift, validasi stok & diskon 5% (`> Rp100.000`), pembayaran Tunai & QRIS/Transfer, penguncian transaksi lunas & penandaan diduga duplikat, syarat retur maksimal 2 hari & pemisahan barang rusak, rekonsiliasi selisih shift, serta laporan omzet dan laba kotor per barang.

---

## 6. CARA MENJALANKAN APLIKASI

1. Nyalakan **Apache** dan **MySQL** di **XAMPP** (atau Laragon), buat database `sinar_mart` di `http://localhost/phpmyadmin`, lalu impor **`sinar_mart.sql`**.
2. Buka folder project **`SinarMart`** di **Visual Studio Code**.
3. Pastikan file `.env` sudah dikonfigurasi untuk MySQL dan sesi file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sinar_mart
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   ```
4. Jalankan perintah berikut di terminal VS Code:
   ```bash
   composer install
   php artisan key:generate
   php artisan config:clear
   npm install
   npm run build
   php artisan serve
   ```
5. Buka browser dan akses **`http://127.0.0.1:8000`**.

---

### Pengembang
Proyek ini dikerjakan oleh **Akmal Alfarizqi** (XI RPL — SMK Bina Informatika) sebagai proyek Sumatif Akhir Semester (SAS) Pemrograman Web 2.