# BLUEPRINT AI & ENGINEERING STANDARD (Baca Terlebih Dahulu)

Dokumen ini berisi blueprint kerja dan standar AI yang **wajib dibaca** sebelum melakukan perubahan pada aplikasi perpustakaan `perpuspranata` ini.

---

## 1) Tujuan Dokumen
1. Menjamin setiap perubahan dilakukan dengan langkah yang terstruktur.
2. Menyeragamkan cara AI/engineer melakukan analisis, penggunaan tool, dan penyusunan rencana (plan).
3. Mengurangi bug performa, keamanan, dan integrasi.

---

## 2) Aturan Kerja (Blueprint) — Wajib Diikuti
Setiap tugas (task) harus mengikuti urutan berikut:

### Langkah 0 — Pahami tugas dari user
- Ringkas kebutuhan user: output apa yang diinginkan, file mana yang kemungkinan tersentuh, dan batasan perubahan.

### Langkah 1 — Lakukan pencarian konteks (search_files) jika repo besar
- Jika jumlah file relevan kemungkinan banyak: gunakan `search_files` untuk menemukan pola kode yang terkait.
- Jika file yang relevan sedikit (≈ < 10): tidak perlu `search_files`.

### Langkah 2 — Baca file kandidat yang ditemukan
- Gunakan `read_file` pada file yang paling dekat dengan kebutuhan.
- Catat: alur data, titik integrasi, dan dependensi.

### Langkah 3 — Susun rencana komprehensif (edit plan) 
- Buat rencana yang mencakup:
  - **Information Gathered**: ringkasan temuan.
  - **Plan**: detail perubahan per file.
  - **Dependent Files to be edited**: daftar file yang akan ikut berubah.
  - **Followup steps**: testing/validasi setelah perubahan.
  - Sertakan bagian persetujuan user.

> Edit plan **must-have**: tidak boleh langsung mengubah kode sebelum rencana disetujui.

### Langkah 4 — Minta persetujuan user sebelum edit
- Jika user memilih opsi tertentu, gunakan opsi itu.

### Langkah 5 — Buat/ubah file sesuai rencana
- Gunakan `create_file` untuk membuat dokumen baru.
- Gunakan `edit_file` hanya untuk penggantian string yang **match persis** dan unik.

### Langkah 6 — Validasi cepat
- Jalankan langkah pengecekan statis yang relevan (mis. pastikan route/view/controller saling cocok).
- Jika perlu, gunakan `execute_command` untuk running test/lint/build (tergantung stack).

---

## 3) Standar AI (Kualitas Jawaban & Perubahan)

### 3.1 Gaya jawaban
- Jawaban harus teknis, ringkas, dan bisa ditindaklanjuti.
- Hindari asumsi liar: jika detail diperlukan, gunakan follow-up question.

### 3.2 Checklist keamanan baseline
- Hindari SQL raw; gunakan query builder/Eloquent.
- Pastikan validasi input ada di controller.
- Pastikan endpoint sensitif memiliki auth middleware yang tepat.

### 3.3 Checklist performa baseline
- Hindari operasi IO yang mahal di dalam loop view (mis. `file_exists()` berulang).
- Hindari inline asset/JS/CSS berlebihan di Blade jika bisa dipindah ke asset pipeline.
- Gunakan timeout pada request eksternal.

---

## 4) Standar Khusus untuk Fitur AI/Chatbot (Aplikasi Ini)

### 4.1 Kontrak endpoint
- Endpoint AI: `POST /chatbot/message` (di `routes/web.php`).
- Controller: `app/Http/Controllers/ChatbotController.php`.

### 4.2 Praktik yang wajib diterapkan
1. **Timeout request eksternal**
   - Tambahkan timeout agar tidak menggantung.
2. **Tangani format error dari provider**
   - Saat gagal, fallback harus aman terhadap variasi response.
3. **System prompt harus spesifik dan konsisten**
   - Pastikan role dan instruksi bahasa jelas.
4. **Fallback rules harus tidak bentrok konteks**
   - Jika menggunakan substring keyword, pastikan tidak terlalu “over-broad”.
5. **Logging minimal saat error**
   - Jika memungkinkan, catat error provider (tanpa membocorkan secret).

---

## 5) Standar Laravel/Blade Coding
- Validasi request menggunakan `$request->validate([...])`.
- Gunakan route helper `route('name', $param)`.
- Di Blade: jaga agar logika berat (mis. mapping/cek file system) tidak dieksekusi berulang per item jika bisa dioptimalkan.

---

## 6) Contoh temuan performa yang menjadi perhatian (berdasarkan repo saat ini)
- **Katalog**: `file_exists(public_path(...))` di dalam loop `@foreach` berpotensi memperlambat.
- **Chatbot**: request OpenAI tanpa timeout berpotensi menggantung.

---

## 7) Definisi “Selesai” untuk tugas implementasi
Task dianggap selesai ketika:
1. Perubahan sesuai kebutuhan user.
2. Tidak ada error logika pada route/controller/view terkait.
3. Performa dan keamanan baseline tidak mundur.
4. (Jika ada) UI/feature terverifikasi alur test manual singkat.

---

## 8) Catatan kepatuhan tool
- Bila tool tertentu tidak tersedia (mis. binary pencarian), gunakan alternatif (manual read_file pada path yang paling mungkin) dan dokumentasikan keterbatasannya di output.

