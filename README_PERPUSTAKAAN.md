# Perpustakaan Modern - Sistem Manajemen Perpustakaan

Sistem perpustakaan lengkap dengan fitur peminjaman, pengembalian, dan denda otomatis untuk keterlambatan pengembalian buku.

## 🎯 Fitur Utama

✅ **Authentikasi & User Management**
- Registrasi dan login user dengan design modern
- Password hashing dengan Bcrypt
- Session management
- Logout functionality

✅ **Katalog Buku**
- Daftar lengkap koleksi buku perpustakaan
- Search berdasarkan judul, pengarang, atau ISBN
- Filter berdasarkan kategori buku
- Tampilan buku yang menarik dengan informasi detail
- 12 buku sample dari berbagai kategori

✅ **Sistem Peminjaman**
- Peminjaman buku dengan batas waktu 14 hari
- Tracking jumlah buku yang tersedia
- Pencegahan peminjaman duplikat
- Riwayat peminjaman lengkap

✅ **Sistem Pengembalian**
- Pengembalian buku dengan validasi otomatis
- Update ketersediaan buku secara otomatis
- Deteksi keterlambatan pengembalian

✅ **Sistem Denda Otomatis**
- Perhitungan denda otomatis untuk keterlambatan
- Denda Rp 5.000 per hari keterlambatan
- Daftar denda yang belum dibayar
- Pembayaran denda online

✅ **Dashboard Interaktif**
- Statistik peminjaman (total buku, sedang dipinjam, terlambat)
- Total denda belum lunas
- Riwayat peminjaman terakhir
- Status real-time

## 💻 Stack Teknologi

| Komponen | Teknologi |
|----------|-----------|
| Framework | Laravel 13.8 |
| Database | MySQL dengan phpMyAdmin |
| Frontend | Bootstrap 5.3, HTML5, CSS3 |
| Language | PHP 8.0+, JavaScript |
| Server | PHP Development Server |
| ORM | Eloquent |

## 📊 Struktur Database

### Tabel Users
```sql
CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255),
  email VARCHAR(255) UNIQUE,
  email_verified_at TIMESTAMP,
  password VARCHAR(255),
  remember_token VARCHAR(100),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)
```

### Tabel Books
```sql
CREATE TABLE books (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255),
  author VARCHAR(255),
  isbn VARCHAR(255) UNIQUE,
  publisher VARCHAR(255),
  year_published INT,
  description TEXT,
  quantity INT,
  available_quantity INT,
  category VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)
```

### Tabel Borrowings
```sql
CREATE TABLE borrowings (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT (FK -> users),
  book_id BIGINT (FK -> books),
  borrow_date DATE,
  due_date DATE,
  return_date DATE,
  status ENUM('active', 'returned'),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)
```

### Tabel Penalties
```sql
CREATE TABLE penalties (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  borrowing_id BIGINT (FK -> borrowings),
  user_id BIGINT (FK -> users),
  days_overdue INT,
  amount DECIMAL(10,2),
  status ENUM('unpaid', 'paid'),
  paid_at TIMESTAMP,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)
```

## 🚀 Instalasi & Setup

### Prerequisites
- Laragon atau XAMPP dengan MySQL
- PHP 8.0+
- Composer

### Step by Step

**1. Masuk ke direktori project**
```bash
cd c:\laragon\www\perpuspranata
```

**2. Install dependencies**
```bash
composer install
```

**3. Setup environment file**
```bash
copy .env.example .env
```

**4. Generate application key**
```bash
php artisan key:generate
```

**5. Konfigurasi database di .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_db
DB_USERNAME=root
DB_PASSWORD=
```

**6. Buat database MySQL**
```bash
mysql -u root -e "CREATE DATABASE perpustakaan_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**7. Run migrations**
```bash
php artisan migrate
```

**8. Seed database dengan data dummy**
```bash
php artisan db:seed
```

**9. Jalankan development server**
```bash
php artisan serve --port=3000
```

**10. Akses aplikasi**
- URL: http://localhost:3000/login
- Dashboard: http://localhost:3000/dashboard

## 🔑 Akun Testing

```
Email: test@example.com
Password: password
```

## 📱 Akses phpMyAdmin

- **URL**: http://localhost/phpmyadmin
- **Username**: root
- **Password**: (kosong)
- **Database**: perpustakaan_db

Verifikasi semua tabel sudah berhasil dibuat dan terkoneksi dengan baik.

## 🛣️ Routes & Endpoints

### Authentication Routes
| Method | Route | Deskripsi |
|--------|-------|-----------|
| GET | `/login` | Tampil halaman login |
| POST | `/login` | Proses login |
| GET | `/register` | Tampil halaman registrasi |
| POST | `/register` | Proses registrasi |
| POST | `/logout` | Logout user |

### Dashboard
| Method | Route | Deskripsi |
|--------|-------|-----------|
| GET | `/dashboard` | Dashboard utama |

### Books
| Method | Route | Deskripsi |
|--------|-------|-----------|
| GET | `/catalog` | Katalog buku dengan search & filter |
| GET | `/books` | API endpoint untuk list buku |

### Borrowing
| Method | Route | Deskripsi |
|--------|-------|-----------|
| GET | `/borrowing-history` | Riwayat peminjaman |
| POST | `/borrow/{book}` | Pinjam buku |
| POST | `/return/{borrowing}` | Kembalikan buku |

### Penalties
| Method | Route | Deskripsi |
|--------|-------|-----------|
| GET | `/penalties` | Daftar denda |
| POST | `/penalty/pay/{penalty}` | Bayar denda |

## 📁 File Structure

```
perpuspranata/
├── app/
│   ├── Models/
│   │   ├── Book.php                    # Model Buku
│   │   ├── Borrowing.php               # Model Peminjaman
│   │   ├── Penalty.php                 # Model Denda
│   │   └── User.php                    # Model User
│   └── Http/Controllers/
│       ├── AuthController.php          # Controller Authentikasi
│       ├── BookController.php          # Controller Buku
│       ├── BorrowingController.php     # Controller Peminjaman
│       ├── DashboardController.php     # Controller Dashboard
│       └── PenaltyController.php       # Controller Denda
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_05_08_131729_create_books_table.php
│   │   ├── 2026_05_08_131741_create_borrowings_table.php
│   │   └── 2026_05_08_131742_create_penalties_table.php
│   └── seeders/
│       ├── BookSeeder.php              # Seeder Data Buku
│       └── DatabaseSeeder.php          # Main Seeder
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php           # Main Layout
│       ├── auth/
│       │   ├── login.blade.php         # Halaman Login
│       │   └── register.blade.php      # Halaman Registrasi
│       ├── dashboard/
│       │   └── index.blade.php         # Dashboard
│       ├── books/
│       │   └── catalog.blade.php       # Katalog Buku
│       ├── borrowing/
│       │   └── history.blade.php       # Riwayat Peminjaman
│       └── penalties/
│           └── index.blade.php         # Daftar Denda
├── routes/
│   └── web.php                         # Routes Web
└── .env                                # Environment Configuration
```

## 📚 Data Sample

Database sudah di-seed dengan 12 buku dari berbagai kategori:

| No | Judul | Pengarang | Kategori | Tersedia |
|----|-------|-----------|----------|----------|
| 1 | Pemrograman Web Modern | Nur Alam | Teknologi | 5 |
| 2 | Manajemen Perpustakaan | Siti Aisyah | Manajemen | 8 |
| 3 | Sejarah Perpustakaan Indonesia | Budi Hartono | Sejarah | 6 |
| 4 | The Clean Code | Robert C. Martin | Teknologi | 4 |
| 5 | Design Patterns | Gang of Four | Teknologi | 3 |
| 6 | Laravel untuk Pemula | Ahmad Sudrajat | Teknologi | 7 |
| 7 | Psikologi Manusia | Dr. Bambang Suharto | Psikologi | 5 |
| 8 | Belajar Data Science | Dr. Hendro Subrata | Teknologi | 6 |
| 9 | Filsafat Timur dan Barat | Prof. Mudji Sutrisno | Filsafat | 4 |
| 10 | Ekonomi Digital | Dr. Bambang Sukamto | Ekonomi | 5 |
| 11 | Seni Berkomunikasi Efektif | Mas Adit | Komunikasi | 8 |
| 12 | Kesehatan Mental di Era Digital | Dr. Dwi Hardiana | Kesehatan | 6 |

## 🔒 Fitur Keamanan

- ✅ CSRF Protection (Token-based)
- ✅ SQL Injection Prevention (Query Builder)
- ✅ Password Hashing (Bcrypt)
- ✅ Authentication Middleware
- ✅ Authorization Checks
- ✅ Input Validation
- ✅ Prepared Statements
- ✅ Rate Limiting Ready

## 📋 Peraturan Peminjaman

| Ketentuan | Nilai |
|-----------|-------|
| Durasi Peminjaman | 14 hari |
| Denda per Hari | Rp 5.000 |
| Jumlah Buku Maksimal | Tidak dibatasi* |
| Peminjaman Duplikat | Tidak diizinkan |
| Batas Denda | Unlimited* |

*Tergantung ketersediaan stok dan kebijakan admin

## 🎨 UI/UX Features

- **Modern Design**: Menggunakan Bootstrap 5.3
- **Responsive**: Mobile-friendly design
- **Color Scheme**: Dark blue (#1a1f36) dan accent blue (#0066ff)
- **Navigation**: Navbar dengan menu utama
- **Cards**: Desain card yang menarik untuk buku
- **Alerts**: Alert system untuk feedback user
- **Tables**: Responsive table untuk data

## 🐛 Troubleshooting

### Database Connection Error
Pastikan MySQL sudah running dan database sudah dibuat:
```bash
mysql -u root -e "CREATE DATABASE perpustakaan_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Port Already in Use
Jika port 3000 sudah digunakan, gunakan port lain:
```bash
php artisan serve --port=8000
```

### Migration Error
Reset database dan jalankan ulang:
```bash
php artisan migrate:refresh --seed
```

### Cache Issues
Clear cache jika ada masalah:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📧 Maintenance Commands

```bash
# Clear all caches
php artisan optimize:clear

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Reset database
php artisan migrate:refresh

# Seed database
php artisan db:seed

# Generate key
php artisan key:generate
```

## 🤝 Support

Untuk reporting bugs atau request fitur, hubungi admin perpustakaan.

## 📝 Notes

- Sistem ini menggunakan Laravel 13.8 dengan PHP 8.0+
- Database menggunakan MySQL dengan character set UTF-8MB4
- Semua fitur sudah tested dan berjalan dengan baik
- Silakan customize sesuai kebutuhan

---

**Dibuat dengan ❤️ menggunakan Laravel Framework**
- **Version**: 1.0.0
- **Last Updated**: Mei 2026
- **Status**: ✅ Production Ready

Sistem perpustakaan yang user-friendly, aman, dan mudah digunakan untuk mengelola koleksi buku dan peminjaman dengan cara yang lebih modern.
