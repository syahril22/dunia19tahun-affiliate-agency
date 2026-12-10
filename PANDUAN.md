# Panduan Project UAS — Dunia19Tahun (Laravel)

**Nama:** Syahril Sobirin · **NIM:** 251011700247 · **Kelas:** 03SIFE003
**Judul:** Website Company Profile Dunia19Tahun (Agensi Affiliate) dengan Panel Admin Berbasis Laravel

---

## 1. Akun Login Admin

| URL | Email | Password |
|---|---|---|
| `http://localhost:8000/login` | `syahriladmin@dunia19tahun.com` | `12345678` |

---

## 2. Cara Menjalankan di Laptop (sekali saja)

> Jalankan semua perintah di Terminal, di dalam folder project `affiliate-hub`.

**Langkah 1 — Pasang package PDF (DomPDF).** Wajib, karena fitur Report PDF memakai package ini:

```bash
composer require barryvdh/laravel-dompdf
```

**Langkah 2 — Siapkan database MySQL.** Nyalakan MySQL (XAMPP/Laragon/DBngin/MAMP), lalu pilih salah satu:

- **Cara A (import file .sql):** buka phpMyAdmin → tab *Import* → pilih `database/affiliate_hub.sql` → *Go*.
  File ini otomatis membuat database `affiliate_hub` lengkap dengan data.
- **Cara B (lewat artisan):** buat database kosong bernama `affiliate_hub`, lalu jalankan
  ```bash
  php artisan migrate:fresh --seed
  ```

Pastikan isi `.env` sesuai MySQL di laptop Anda:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=affiliate_hub
DB_USERNAME=root
DB_PASSWORD=
```

**Langkah 3 — Bersihkan cache & jalankan server:**

```bash
php artisan optimize:clear
php artisan serve
```

Buka `http://localhost:8000` (website) dan `http://localhost:8000/login` (admin).

> Upload gambar disimpan langsung ke `public/uploads/`, jadi **tidak perlu** `php artisan storage:link`.

---

## 3. Pemenuhan Ketentuan Dosen

| Ketentuan | Implementasi | File utama |
|---|---|---|
| Login & Logout manual (tanpa Breeze/UI/Jetstream/Fortify) | Controller login buatan sendiri | `app/Http/Controllers/Auth/LoginController.php` |
| Memakai Session Laravel | `session()->regenerate()` + `session()->put('admin_id', …)`; logout `invalidate()` | `LoginController.php` |
| Password di-Hash | `Hash::make()` saat seeding/ganti password, `Hash::check()` saat login | `database/seeders/UserSeeder.php`, `Admin/AccountController.php` |
| Halaman admin dilindungi Middleware | Middleware `admin.auth` (dan `admin.guest` untuk halaman login) | `app/Http/Middleware/AdminAuthenticate.php`, `bootstrap/app.php`, `routes/web.php` |
| CRUD Artikel/Berita | Tambah, lihat (cari/filter), ubah, hapus | `Admin/ArticleController.php` |
| CRUD Profil Perusahaan | Buat, lihat, ubah (+logo), hapus | `Admin/CompanyProfileController.php` |
| CRUD Produk/Layanan | Tambah, lihat, ubah, hapus | `Admin/ServiceController.php` |
| CRUD Galeri | Tambah, lihat, ubah, hapus | `Admin/GalleryController.php` |
| CRUD data lain sesuai studi kasus | Akun Affiliate & Anggota Tim | `Admin/AffiliateAccountController.php`, `Admin/EmployeeController.php` |
| Report PDF (DomPDF) | 5 laporan + filter, tombol *Lihat PDF* & *Download* | `Admin/ReportController.php`, `resources/views/admin/reports/pdf.blade.php` |
| Dashboard admin | Ringkasan jumlah data + menu pengelolaan sistem | `Admin/DashboardController.php`, `resources/views/admin/dashboard.blade.php` |
| Validasi form | `$request->validate()` di semua form, pesan Bahasa Indonesia | semua controller admin, `lang/id/validation.php` |
| Upload file/gambar | Artikel, Layanan, Galeri, Akun Affiliate, Anggota Tim, Logo (+preview) | `app/Support/ImageUpload.php` |

Halaman publik baru (desain mengikuti tampilan UTS): **Layanan**, **Artikel** (+detail), **Galeri** (+lightbox). Halaman **Tentang Kami** kini mengambil data dari Profil Perusahaan. Halaman **Tim** yang sebelumnya error juga sudah diperbaiki.

---

## 4. Skrip Video Screen Recording (± 5–7 menit)

1. **Website publik** — tunjukkan Dashboard, Layanan, Artikel, Galeri, Tentang Kami.
2. **Proteksi middleware** — ketik `localhost:8000/admin/dashboard` tanpa login → otomatis dilempar ke halaman login.
3. **Login** — coba password salah (muncul pesan error), lalu login benar.
4. **Dashboard** — tunjukkan ringkasan jumlah data & menu pengelolaan.
5. **Tambah data + upload gambar** — Artikel → *Tambah Artikel*; kosongkan form lalu simpan untuk memperlihatkan **validasi**, kemudian isi lengkap + pilih gambar (preview muncul) → simpan. Buka di website publik.
6. **Ubah data** — edit artikel tadi (ganti judul / gambar) → simpan.
7. **Hapus data** — klik ikon hapus → konfirmasi → data terhapus.
8. (Opsional) tunjukkan CRUD singkat di Galeri, Layanan, Profil Perusahaan.
9. **Cetak Report PDF** — menu Report PDF → pilih filter → *Lihat PDF* dan *Download*.
10. **Logout** — lalu tekan tombol Back / buka `/admin` lagi → kembali ke login.

---

## 5. Upload ke GitHub

```bash
git init
git add .
git commit -m "Project UAS Rekayasa Web - Dunia19Tahun"
git branch -M main
git remote add origin https://github.com/USERNAME/affiliate-hub.git
git push -u origin main
```

Repository dibuat **Public** agar dosen bisa mengakses (dan syarat bonus Wasmer). File `.env` dan folder `vendor` otomatis tidak ikut ter-upload (sudah di `.gitignore`).

Jangan lupa isi link GitHub, Google Drive, dan Wasmer di **Lembar Identitas** sebelum dikumpulkan.

---

## 6. Catatan

- Gambar konten bawaan (artikel, layanan, galeri) adalah ilustrasi di `public/images/seed/`. Silakan ganti dengan foto asli lewat panel admin.
- Alamat, nomor WhatsApp, email, dan akun sosial media di Profil Perusahaan masih contoh — ubah lewat menu **Profil Perusahaan**.
- Password admin dapat diganti di menu **Pengaturan Akun**.

---

## 7. Deploy ke Wasmer (bonus)

Ikuti langkah lengkap di **`DEPLOY_WASMER.md`**. File database khusus hosting: `database/affiliate_hub_wasmer.sql`.
