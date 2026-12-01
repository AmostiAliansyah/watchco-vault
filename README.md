# WATCHCO VAULT

**WATCHCO VAULT** adalah aplikasi web *e-commerce* eksklusif untuk koleksi jam tangan mewah yang dibangun menggunakan **Laravel** dan **Blade Template Engine**. Proyek ini dirancang dengan antarmuka bertema *dark-luxury* (hitam & emas) serta dilengkapi manajemen inventaris, autentikasi berbasis peran (*role-based access*), dan alur transaksi otomatis.

---

## Fitur Utama

- **Autentikasi & Otorisasi Eksklusif**
  - Sistem login menggunakan `member_id` dan *passcode* dengan perlindungan token `@csrf`.
  - Pemisahan hak akses antara **Admin** (manajemen inventaris & otorisasi kolektor baru) dan **Member** (eksplorasi katalog, pembelian, dan riwayat transaksi).
- **Manajemen Inventaris (CRUD)**
  - Tambah, lihat, edit, dan hapus data jam tangan lengkap dengan unggah foto produk serta *fallback* tampilan otomatis jika foto belum tersedia.
  - Fitur **Export CSV** untuk mengunduh laporan inventaris dan total valuasi stok.
- **Eksplorasi Katalog (Searching, Filtering, Sorting & Pagination)**
  - Pencarian jam tangan berdasarkan merk maupun model.
  - Filter dinamis berdasarkan **Brand** dan **Movement Type** (Automatic, Quartz, dll.).
  - Pengurutan berdasarkan produk terbaru, harga (termurah/termahal), stok, dan abjad (A–Z).
  - Pembagian halaman (*pagination*) berbasis Bootstrap 5.
- **Alur Transaksi & Riwayat Akuisisi**
  - Pengurangan stok otomatis (`decrement`) setiap kali transaksi berhasil dikonfirmasi.
  - Penerbitan kode *invoice* unik pada halaman konfirmasi dan pencatatan riwayat pembelian di halaman profil kolektor.

---

## Tech Stack

- **Backend:** PHP, Laravel Framework
- **Frontend:** Blade Template Engine, HTML5, CSS3, Bootstrap 5, Iconify
- **Database:** SQLite (dilengkapi custom Seeder dataset jam tangan)

---

## Cara Menjalankan Proyek Secara Lokal

1. **Clone repositori ini**
   ```bash
   git clone [https://github.com/AmostiAliansyah/watchco-vault.git](https://github.com/AmostiAliansyah/watchco-vault.git)
   cd watchco-vault
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi `.env` dan generate application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Siapkan database SQLite dan jalankan migrasi beserta Seeder**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## Author

**Amosti Aliansyah**  
Program Studi Informatika — Universitas Pembangunan Nasional “Veteran” Jawa Timur