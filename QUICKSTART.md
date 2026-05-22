## 🚀 QUICK START GUIDE

### Langkah Cepat Menjalankan Aplikasi

#### Step 1: Navigate ke Folder Project
```powershell
cd c:\laragon\www\perpuspranata
```

#### Step 2: Jalankan Development Server
```powershell
php artisan serve --port=3000
```

#### Step 3: Buka Browser
Pergi ke: **http://localhost:3000**

#### Step 4: Login
- Email: `test@example.com`
- Password: `password`

---

### Apa yang Bisa Anda Lakukan?

✅ **Melihat Katalog Buku**
- Klik menu "Katalog Buku" di navbar
- Lihat daftar 12 buku yang tersedia
- Cari buku berdasarkan judul, pengarang, atau ISBN
- Filter berdasarkan kategori

✅ **Meminjam Buku**
- Klik tombol "Pinjam" pada buku pilihan
- Buku otomatis ditambahkan ke peminjaman Anda
- Batas pengembalian otomatis 14 hari

✅ **Melihat Riwayat Peminjaman**
- Klik menu "Riwayat Peminjaman"
- Lihat semua buku yang sudah dipinjam
- Lihat status: Aktif, Terlambat, atau Dikembalikan
- Kembalikan buku dengan klik tombol "Kembalikan"

✅ **Melihat Denda**
- Klik menu "Denda"
- Lihat total denda yang belum lunas
- Jika meminjam terlambat, denda Rp 5.000 per hari
- Bayar denda dengan klik tombol "Bayar"

✅ **Melihat Dashboard**
- Dashboard otomatis menampilkan statistik
- Total buku tersedia
- Jumlah buku yang sedang dipinjam
- Jumlah buku yang terlambat
- Total denda yang belum lunas

---

### Verifikasi Database di phpMyAdmin

1. Buka: **http://localhost/phpmyadmin**
2. Login dengan:
   - Username: `root`
   - Password: (kosong)
3. Pilih database: `perpustakaan_db`
4. Lihat tabel-tabel:
   - `books` (12 buku)
   - `borrowings` (riwayat peminjaman)
   - `penalties` (daftar denda)
   - `users` (data user)

---

### Troubleshooting

**❌ Halaman tidak muncul?**
- Pastikan server sedang running: `php artisan serve --port=3000`
- Akses ulang: http://localhost:3000

**❌ Login gagal?**
- Pastikan email dan password benar
- Coba register akun baru

**❌ Database error?**
- Pastikan MySQL sudah running
- Jalankan: `php artisan migrate`

**❌ Port 3000 sudah digunakan?**
- Gunakan port lain: `php artisan serve --port=8000`

---

### Informasi Berguna

📍 **Folder Project**: `c:\laragon\www\perpuspranata`
📍 **Database**: `perpustakaan_db` (MySQL)
📍 **Admin Panel**: phpMyAdmin di `http://localhost/phpmyadmin`

🎯 **Test User**
- Email: test@example.com
- Password: password

📊 **Tabel Database**
- users (2+ records)
- books (12 records)
- borrowings (records after borrowing)
- penalties (records if overdue)

---

Selamat menggunakan Sistem Perpustakaan Modern! 📚

Jika ada pertanyaan atau masalah, silakan check file README_PERPUSTAKAAN.md
