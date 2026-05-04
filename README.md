# 📚 Sistem Peminjaman Barang Perpustakaan

Sistem manajemen perpustakaan modern berbasis web yang dibangun dengan Laravel. Aplikasi ini dirancang untuk memudahkan petugas perpustakaan dalam mengelola data buku, siswa, serta transaksi peminjaman dan pengembalian barang secara efisien.

## ✨ Fitur Utama

- **Dashboard Informatif**: Ringkasan data total buku, siswa, dan status peminjaman aktif.
- **Manajemen Buku (CRUD)**: Pengelolaan data buku lengkap dengan pelacakan stok otomatis.
- **Manajemen Siswa**: Data 90 siswa yang terbagi dalam 3 kelas (X, XI, XII).
- **Sistem Peminjaman & Pengembalian**:
    - Maksimal peminjaman 5 buku per siswa.
    - Batas waktu peminjaman otomatis 5 hari.
    - Pembaruan stok buku secara otomatis saat transaksi.
- **Role-based Access Control**:
    - **Admin**: Akses penuh ke semua fitur manajemen.
    - **Siswa**: Melihat daftar buku dan status peminjaman pribadi.
- **Antarmuka Premium**: Menggunakan template **Soft UI Dashboard** (Bootstrap 5) yang responsif dan modern.

## 🛠️ Teknologi yang Digunakan

- **Framework**: [Laravel 12+](https://laravel.com)
- **UI Framework**: [Bootstrap 5](https://getbootstrap.com)
- **Template**: Soft UI Dashboard / AdminLTE 3
- **Database**: MySQL / MariaDB
- **Library Tambahan**:
    - **Laravel Breeze/UI**: Untuk sistem autentikasi.
    - **DataTables**: Untuk tabel data yang interaktif.
    - **Select2**: Pencarian dropdown yang mudah.
    - **SweetAlert2**: Notifikasi dan konfirmasi yang cantik.
    - **Carbon**: Manipulasi tanggal dan waktu.

## 🚀 Cara Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di lingkungan lokal Anda:

### 1. Prasyarat
Pastikan Anda sudah menginstal:
- PHP >= 8.2
- Composer
- Node.js & NPM
- XAMPP / MySQL Server

### 2. Klon Repositori
```bash
git clone https://github.com/Ahmad-Fadhil257/laravel-pinjam-barang-perpustakaan.git
cd laravel-pinjam-barang-perpustakaan
```

### 3. Instal Dependensi
```bash
composer install
npm install
```

### 4. Konfigurasi Environment
Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database Anda.
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Setup Database
Jalankan migrasi dan isi data awal (seeders):
```bash
php artisan migrate:fresh --seed
```

### 6. Build Assets
```bash
npm run dev
# atau untuk produksi
npm run build
```

### 7. Jalankan Server
```bash
php artisan serve
```

## 🔐 Akun Default (Seeder)

Anda dapat masuk menggunakan akun berikut setelah menjalankan seeder:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@perpustakaan.com` | `password` |
| **Siswa** | `siswa1@perpustakaan.com` (sd 90) | `password` |

---

**Dibuat oleh:** [Ahmad Fadhil](https://github.com/Ahmad-Fadhil257)  
**Tahun:** 2026
