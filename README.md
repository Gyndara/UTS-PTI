# Booking LAB UNIKOM

Aplikasi web **Booking LAB UNIKOM** (`UNIKOM LAB BOOKING`) adalah sistem simulasi pemesanan laboratorium komputer kampus berbasis **Laravel**, **Blade**, **Bootstrap 5**, dan **MySQL/MariaDB**.


## Deskripsi Aplikasi

Pemesanan laboratorium komputer secara manual berpotensi menyulitkan mahasiswa dalam mengetahui informasi laboratorium yang aktif, ketersediaan fasilitas, jadwal yang sudah terpakai, serta status pengajuan mereka. **Booking LAB UNIKOM** menyediakan alur terpusat agar:
- **Mahasiswa** dapat melihat daftar laboratorium aktif beserta fasilitasnya, mengajukan booking waktu penggunaan, memantau status pengajuan (`menunggu`, `disetujui`, `ditolak`, `dibatalkan`), dan membatalkan pengajuan yang masih menunggu persetujuan.
- **Admin** dapat mengelola data laboratorium, fasilitas laboratorium, serta meninjau, menyetujui, menolak (dengan catatan alasan), atau membatalkan pengajuan booking dari mahasiswa.


## Fitur Utama

1. **Autentikasi & Hak Akses Berbasis Role**
   - Halaman login (`/login`), registrasi mahasiswa (`/register`), dan logout (`POST /logout`) berbasis session Laravel.
   - Password di-hash dengan `Hash::make()`.
   - Registrasi publik otomatis menetapkan role `mahasiswa`; akses halaman diproteksi dengan middleware `auth` dan `role:admin` / `role:mahasiswa`.
2. **Dashboard Berdasarkan Role**
   - **Dashboard Mahasiswa:** menampilkan statistik total booking pribadi, booking menunggu, booking disetujui, jumlah lab aktif, serta daftar booking terbaru dari database.
   - **Dashboard Admin:** menampilkan jumlah laboratorium, jumlah fasilitas, total booking, booking menunggu persetujuan, total mahasiswa, dan daftar booking terbaru.
3. **Katalog & CRUD Laboratorium**
   - Tampilan kartu identitas kode lab berbasis teks (`LAB.1`, `LAB.2`, dst.) beserta pencarian kode/nama lab.
   - Mahasiswa hanya melihat laboratorium berstatus aktif.
   - Admin dapat menambah, melihat detail, mengubah, dan menghapus laboratorium secara aman (penghapusan ditolak jika masih memiliki riwayat/booking aktif).
4. **CRUD Fasilitas Laboratorium**
   - Admin dapat mengelola fasilitas per laboratorium (nama, jumlah, dan keterangan) dengan filter lab dan pencarian.
   - Ringkasan fasilitas tampil pada halaman detail laboratorium.
5. **Booking Laboratorium & Persetujuan Admin**
   - Mahasiswa dapat mengajukan booking dengan validasi backend untuk tanggal (tidak di masa lalu), jam selesai > jam mulai, status aktif lab, kapasitas peserta, dan pemeriksaan bentrok jadwal (overlap interval) terhadap booking `menunggu` atau `disetujui` dalam transaksi database (`DB::transaction` + `lockForUpdate()`).
   - Mahasiswa dapat melihat daftar & detail booking miliknya sendiri serta membatalkan booking saat berstatus `menunggu`.
   - Admin dapat melihat seluruh booking (filter status, lab, tanggal, dan kata kunci), melihat peringatan bentrok jadwal, menyetujui booking (dengan pemeriksaan ulang bentrok jadwal), atau menolak booking beserta catatan penolakan (`admin_note` wajib).


## Teknologi yang Digunakan

- **Backend:** PHP `^8.1` & Laravel Framework `^10.0`
- **Frontend:** Blade Template Engine, HTML5, CSS, Bootstrap `5.3.3` (CDN)
- **Database:** MySQL / MariaDB (SQLite `:memory:` untuk automated testing PHPUnit)
- **Testing & Tooling:** PHPUnit `^10.0`, Composer, Git & GitHub


## Cara Menjalankan Aplikasi

### Persyaratan Software
- PHP `>= 8.1` (beserta ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`)
- Composer
- MySQL / MariaDB (misalnya melalui Laragon atau XAMPP)
- Git

### Langkah Instalasi & Menjalankan

1. **Clone repository**
   ```bash
   git clone https://github.com/Gyndara/UTS-PTI.git
   cd UTS-PTI
   ```

2. **Install dependency Composer**
   ```bash
   composer install
   ```

3. **Salin file `.env` dari `.env.example`**
   ```bash
   cp .env.example .env
   ```

4. **Buat database & atur konfigurasi `.env`**
   Buat database baru di MySQL/MariaDB dengan nama `unikom_lab_booking`, lalu sesuaikan bagian database dan akun admin demo pada `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=unikom_lab_booking
   DB_USERNAME=root
   DB_PASSWORD=

   ADMIN_DEMO_NAME="Administrator UNIKOM"
   ADMIN_DEMO_EMAIL=admin@unikom.ac.id
   ADMIN_DEMO_PASSWORD=GantiDenganPasswordDemoAnda
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Jalankan migration dan seeder**
   ```bash
   php artisan migrate --seed
   ```
   Perintah ini akan membuat tabel `users`, `labs`, `lab_facilities`, dan `bookings` beserta data awal admin, laboratorium (`LAB.1`, `LAB.2`, `LAB.3`, `LAB.5`), dan fasilitasnya.

7. **Jalankan aplikasi**
   - Menggunakan server bawaan Laravel:
     ```bash
     php artisan serve
     ```
     Lalu buka `http://127.0.0.1:8000` di browser.
   - Atau menggunakan Virtual Host Laragon (pastikan Apache/Nginx dan MySQL berjalan), lalu buka `http://uts-pti.test`.



## Daftar Anggota Kelompok

| Nama | NIM |
|---|---|
| [Isi Nama Anggota 1 - Daffa Putra Yunarso] | [10124174] |
| [Isi Nama Anggota 2 - Bisma Gyndara Mages Jayalangit] | [10124185] |

### Pembagian Kontribusi
- **Bisma:** Setup awal Laravel, autentikasi (login, register mahasiswa, logout), middleware role, seeder admin/lab/fasilitas, layout `layouts.app` & navbar, dashboard statistik, katalog laboratorium, serta CRUD laboratorium dan fasilitas laboratorium.
- **Daffa:** Migration & model `Booking`, relasi `user()` dan `lab()`, form pengajuan booking mahasiswa, daftar & detail booking mahasiswa, validasi kapasitas dan bentrok jadwal, pembatalan booking, pengelolaan & approval/rejection booking admin, integrasi route booking ke `routes/web.php`.
