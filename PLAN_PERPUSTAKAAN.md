# 📚 PLAN APLIKASI PERPUSTAKAAN - LARAVEL

## 📋 DAFTAR ISI

1. [Ringkasan Proyek](#ringkasan-proyek)
2. [Analisis Kebutuhan](#analisis-kebutuhan)
3. [Struktur Database](#struktur-database)
4. [Struktur File Proyek](#struktur-file-proyek)
5. [Teknologi & Library Tambahan](#teknologi--library-tambahan)
6. [Rencana Implementasi](#rencana-implementasi)
7. [Command Berguna](#command-berguna)
8. [Catatan Penting](#catatan-penting)

---

## 🎯 RINGKASAN PROYEK

**Nama Aplikasi:** Sistem Peminjaman Perpustakaan  
**Framework:** Laravel 12  
**UI Framework:** Bootstrap 5 (Soft UI Dashboard)  
**Database:** MySQL (XAMPP)  
**Authentication:** Laravel Breeze (Bootstrap)

### Fitur Utama:

- ✅ Login/Logout untuk Admin dan Siswa
- ✅ Dashboard dengan ringkasan data
- ✅ Manajemen Buku (CRUD)
- ✅ Manajemen Peminjaman
- ✅ Sistem Pengembalian Buku
- ✅ Role-based Access (Admin & Siswa)
- ✅ Data Siswa (90 siswa: 3 kelas × 30 siswa)

---

## 📊 ANALISIS KEBUTUHAN

### 1. **Role & User**

#### Admin (Petugas Perpustakaan)

- Bisa login/logout
- Bisa menambah siswa (CRUD)
- Bisa mengelola buku
- Bisa mengelola peminjaman
- Bisa melihat dashboard

#### Siswa

- Bisa login/logout
- Bisa melihat daftar buku
- Bisa melihat status peminjaman sendiri
- TIDAK bisa menambah/edit/hapus data

### 2. **Data Siswa**

```
- Nama
- Kelas (X, XI, XII)
- Jenis Kelamin (L/P)
- Email
- Password
```

### 3. **Data Buku**

```
- No (ID)
- Nama Buku
- Stok
- Ketersediaan (otomatis: Tersedia/Tidak Tersedia)
```

### 4. **Data Peminjaman**

```
- Siswa yang meminjam
- Buku yang dipinjam (maksimal 5 buku, masing-masing 1)
- Tanggal Peminjaman (otomatis)
- Tanggal Jatuh Tempo (otomatis +5 hari)
- Status (Pending/Returned/Overdue)
```

### 5. **Business Rules**

- ✅ 1 siswa maksimal pinjam 5 buku
- ✅ 1 buku hanya bisa dipinjam 1x oleh siswa yang sama
- ✅ Buku dengan stok 0 tidak bisa dipinjam
- ✅ Tanggal jatuh tempo otomatis +5 hari
- ✅ Saat pengembalian, stok buku otomatis bertambah
- ✅ Saat peminjaman, stok buku otomatis berkurang

---

## 🗄️ STRUKTUR DATABASE

### Tabel Users

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'siswa') DEFAULT 'siswa',
    kelas VARCHAR(10) NULL,
    jenis_kelamin ENUM('L', 'P') NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL -- Soft Deletes
);
```

### Tabel Items (Buku)

```sql
CREATE TABLE items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL -- Soft Deletes
);
```

### Tabel Loans (Peminjaman)

```sql
CREATE TABLE loans (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    loan_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('pending', 'returned', 'overdue') DEFAULT 'pending',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL, -- Soft Deletes
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Tabel Loan Details (Pivot Table)

```sql
CREATE TABLE loan_details (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    loan_id BIGINT UNSIGNED NOT NULL,
    item_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (loan_id) REFERENCES loans(id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    UNIQUE KEY unique_loan_item (loan_id, item_id) -- 1 buku per peminjaman
);
```

### Tabel Cache (Laravel Default)

```sql
CREATE TABLE cache (
    `key` VARCHAR(255) PRIMARY KEY,
    value MEDIUMTEXT NOT NULL,
    expiration INT NOT NULL
);
```

### Tabel Sessions (Laravel Default)

```sql
CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL
);
```

---

## 📁 STRUKTUR FILE PROYEK

```
template_bu_sarah/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   └── RegisteredUserController.php
│   │   │   ├── DashboardController.php (BARU)
│   │   │   ├── ItemController.php (UPDATE)
│   │   │   ├── LoanController.php (UPDATE)
│   │   │   └── UserController.php (UPDATE)
│   │   └── Middleware/
│   │       └── AdminMiddleware.php (BARU)
│   └── Models/
│       ├── Item.php (UPDATE)
│       ├── Loan.php (UPDATE)
│       ├── LoanDetail.php (BARU)
│       └── User.php (UPDATE)
├── database/
│   ├── migrations/
│   │   ├── 2026_01_21_072054_create_items_table.php (UPDATE)
│   │   ├── 2026_01_21_072123_create_loans_table.php (UPDATE)
│   │   ├── 2026_01_21_072200_create_loan_details_table.php (BARU)
│   │   └── 2026_01_21_072300_add_role_to_users_table.php (BARU)
│   └── seeders/
│       ├── DatabaseSeeder.php (UPDATE)
│       ├── UserSeeder.php (UPDATE - 90 siswa)
│       └── ItemSeeder.php (UPDATE - buku perpustakaan)
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php (UPDATE - gunakan AdminLTE/SB Admin)
│       ├── dashboard/
│       │   └── index.blade.php (UPDATE)
│       ├── items/
│       │   ├── index.blade.php (UPDATE)
│       │   ├── create.blade.php (UPDATE)
│       │   ├── edit.blade.php (UPDATE)
│       │   └── show.blade.php (BARU)
│       ├── loans/
│       │   ├── index.blade.php (UPDATE)
│       │   ├── create.blade.php (UPDATE)
│       │   └── show.blade.php (BARU)
│       └── users/
│           ├── index.blade.php (BARU)
│           ├── create.blade.php (BARU)
│           └── edit.blade.php (BARU)
├── routes/
│   └── web.php (UPDATE)
└── PLAN_PERPUSTAKAAN.md (FILE INI)
```

---

## 🛠️ TEKNOLOGI & LIBRARY TAMBAHAN

### 1. **Laravel UI (Bootstrap Auth)**

```bash
composer require laravel/ui
php artisan ui bootstrap --auth
npm install && npm run build
```

**Link:** [github.com/laravel/ui](https://github.com/laravel/ui)

### 2. **AdminLTE 3 (Template Dashboard)**

```bash
# Download dari adminlte.io
# Copy ke public/ atau gunakan CDN
```

**Link:** [adminlte.io](https://adminlte.io/themes/v3/)

### 3. **Select2 (Searchable Dropdown)**

```html
<!-- CDN -->
<link
    href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
    rel="stylesheet"
/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
```

**Link:** [select2.org](https://select2.org/)

### 4. **Yajra DataTables (Server-side DataTables)**

```bash
composer require yajra/laravel-datatables-oracle
```

**Link:** [yajrabox.com/docs/laravel-datatables](https://yajrabox.com/docs/laravel-datatables)

### 5. **SweetAlert2 (Beautiful Alerts)**

```html
<!-- CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
```

**Link:** [sweetalert2.github.io](https://sweetalert2.github.io/)

### 6. **Carbon (Date Manipulation)**

```php
// Sudah include di Laravel
use Carbon\Carbon;
$dueDate = Carbon::now()->addDays(5);
```

---

## 📅 RENCANA IMPLEMENTASI

### **Phase 1: Setup & Konfigurasi**

- [ ] Install Laravel UI dengan Bootstrap
- [ ] Setup AdminLTE template
- [ ] Konfigurasi database MySQL
- [ ] Update migration untuk role & soft deletes
- [ ] Buat middleware untuk role-based access

### **Phase 2: Database & Model**

- [ ] Update migration users (tambah role, kelas, jenis_kelamin)
- [ ] Update migration items (tambah soft deletes)
- [ ] Update migration loans (tambah user_id, due_date, return_date)
- [ ] Buat migration loan_details (pivot table)
- [ ] Update model User, Item, Loan
- [ ] Buat model LoanDetail
- [ ] Buat seeder untuk 90 siswa (3 kelas × 30)
- [ ] Buat seeder untuk buku perpustakaan

### **Phase 3: Authentication & Authorization**

- [ ] Setup login dengan role checking
- [ ] Buat middleware AdminMiddleware
- [ ] Matikan route register default
- [ ] Buat fitur CRUD User untuk Admin

### **Phase 4: Dashboard**

- [ ] Buat controller DashboardController
- [ ] Tampilkan total buku
- [ ] Tampilkan total siswa
- [ ] Tampilkan total peminjaman aktif
- [ ] Tampilkan peminjaman jatuh tempo

### **Phase 5: Manajemen Buku**

- [ ] Update ItemController dengan search
- [ ] Tambah fitur show (detail buku + peminjam)
- [ ] Implementasi DataTables untuk list buku
- [ ] Tambah validasi stok saat peminjaman

### **Phase 6: Manajemen Peminjaman**

- [ ] Update LoanController dengan logic baru
- [ ] Buat form peminjaman dengan Select2
- [ ] Validasi maksimal 5 buku per siswa
- [ ] Validasi stok buku tersedia
- [ ] Auto-set tanggal jatuh tempo (+5 hari)
- [ ] Auto-update stok saat peminjaman
- [ ] Fitur pengembalian dengan SweetAlert

### **Phase 7: Manajemen Siswa**

- [ ] Buat UserController untuk Admin
- [ ] Fitur CRUD siswa
- [ ] Tampilkan data siswa dengan DataTables
- [ ] Filter berdasarkan kelas

### **Phase 8: Testing & Refinement**

- [ ] Test semua fitur
- [ ] Fix bugs
- [ ] Optimize queries
- [ ] Add loading states

---

## 💻 COMMAND BERGUNA

### Setup Awal

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate
php artisan db:seed

# Build assets
npm run build
```

### Laravel UI

```bash
# Install Laravel UI dengan Bootstrap
composer require laravel/ui
php artisan ui bootstrap --auth
npm install && npm run build
```

### Database

```bash
# Fresh migration
php artisan migrate:fresh

# Seed database
php artisan db:seed

# Fresh migration + seed
php artisan migrate:fresh --seed

# Rollback migration
php artisan migrate:rollback

# Check migration status
php artisan migrate:status
```

### Cache

```bash
# Clear all cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Optimize
php artisan optimize
```

### Development

```bash
# Start development server
php artisan serve

# Start with queue & vite
composer dev

# Run tests
php artisan test
```

### Artisan Make

```bash
# Buat controller
php artisan make:controller DashboardController

# Buat model dengan migration
php artisan make:model LoanDetail -m

# Buat middleware
php artisan make:middleware AdminMiddleware

# Buat seeder
php artisan make:seeder SiswaSeeder

# Buat factory
php artisan make:factory ItemFactory
```

---

## ⚠️ CATATAN PENTING

### 1. **Soft Deletes**

Gunakan soft deletes untuk:

- Users (siswa yang lulus)
- Items (buku yang rusak/hilang)
- Loans (riwayat transaksi)

```php
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use SoftDeletes;
    protected $dates = ['deleted_at'];
}
```

### 2. **Security**

- Matikan route register default Laravel
- Gunakan middleware untuk proteksi route
- Validasi input di semua form
- Gunakan CSRF protection

### 3. **Performance**

- Gunakan eager loading untuk relasi
- Implementasi pagination untuk data besar
- Gunakan cache untuk query yang sering dijalankan
- Gunakan DataTables untuk list data

### 4. **Business Logic**

- Validasi stok sebelum peminjaman
- Validasi maksimal 5 buku per siswa
- Auto-update status overdue
- Auto-update stok saat peminjaman/pengembalian

### 5. **UI/UX**

- Gunakan SweetAlert untuk konfirmasi
- Tampilkan loading state saat proses
- Berikan feedback yang jelas untuk setiap aksi
- Gunakan responsive design

---

## 🔗 LINK REFERENSI

1. **Laravel Documentation:** [laravel.com/docs](https://laravel.com/docs/12.x)
2. **Laravel UI:** [github.com/laravel/ui](https://github.com/laravel/ui)
3. **AdminLTE:** [adminlte.io](https://adminlte.io/themes/v3/)
4. **Select2:** [select2.org](https://select2.org/)
5. **DataTables:** [yajrabox.com/docs/laravel-datatables](https://yajrabox.com/docs/laravel-datatables)
6. **SweetAlert2:** [sweetalert2.github.io](https://sweetalert2.github.io/)
7. **Bootstrap 5:** [getbootstrap.com](https://getbootstrap.com/docs/5.3/)
8. **Carbon:** [carbon.nesbot.com](https://carbon.nesbot.com/docs/)

---

## 📝 CHECKLIST IMPLEMENTASI

- [ ] Setup Laravel UI dengan Bootstrap
- [ ] Update database migrations
- [ ] Update models dengan relasi
- [ ] Buat middleware untuk role
- [ ] Setup AdminLTE template
- [ ] Implementasi Dashboard
- [ ] Implementasi CRUD Buku
- [ ] Implementasi CRUD Peminjaman
- [ ] Implementasi CRUD Siswa
- [ ] Implementasi Search & DataTables
- [ ] Implementasi SweetAlert
- [ ] Test semua fitur

---

**Dibuat oleh:** Kilo Code  
**Tanggal:** 2026-03-31  
**Versi:** 1.0
