# Deploy ke Wasmer — Dunia19Tahun

> Alur: **laptop → GitHub (public) → Wasmer (Import from Git + MySQL) → import data → selesai.**

## A. Persiapan di laptop (wajib, sekali saja)

1. Timpa/tambahkan file dari `update-wasmer.zip` ke folder project (strukturnya sudah sama).
2. Jalankan di Terminal, di folder project:

   ```bash
   composer update
   ```

   `composer update` diperlukan karena `composer.json` sekarang dikunci ke PHP 8.3
   (agar cocok dengan PHP di Wasmer) dan sudah memuat package DomPDF. Setelah itu cek lokal masih jalan:
   `php artisan optimize:clear && php artisan serve`.

3. Push ke GitHub (repo **Public**):

   ```bash
   git add .
   git commit -m "Siap deploy Wasmer"
   git push
   ```

## B. Buat aplikasi di Wasmer

1. Login/daftar di **wasmer.io** (bisa pakai akun GitHub).
2. Klik **Deploy / New app → Import from Git** → hubungkan GitHub → pilih repo project.
3. Wasmer otomatis mendeteksi **Laravel**.
4. Nama aplikasi, contoh: `03sife003-syahril` → URL jadi `https://03sife003-syahril.wasmer.app`.
5. Nyalakan **Enable Database** → pilih **MySQL**.
6. Isi **Environment Variables / Secrets** berikut:

| Nama | Nilai |
|---|---|
| `APP_NAME` | `Dunia19Tahun` |
| `APP_ENV` | `production` |
| `APP_KEY` | salin persis dari baris `APP_KEY=` di file `.env` laptop Anda |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://NAMA-APP.wasmer.app` |
| `APP_LOCALE` | `id` |
| `DB_CONNECTION` | `mysql` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `LOG_CHANNEL` | `stderr` |

`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, `DB_PASSWORD` **tidak perlu diisi** — Wasmer mengisinya otomatis,
dan project ini sudah disesuaikan untuk membaca `DB_NAME`.

7. Klik **Deploy** dan tunggu build selesai.

## C. Isi database

1. Di dashboard app → kartu **Database** → **Go to DB Explorer** (Adminer).
2. Menu **Import** → pilih file `database/affiliate_hub_wasmer.sql` → **Execute**.
3. Buka `https://NAMA-APP.wasmer.app` dan login di `/login`
   (`syahriladmin@dunia19tahun.com` / `12345678`).

## D. Kalau ada error

| Gejala | Solusi |
|---|---|
| Build gagal: *requires php >= 8.4* | Pastikan langkah A.2 (`composer update`) sudah dijalankan dan `composer.lock` ikut ter-push. |
| Halaman "500 Server Error" | Sementara ubah `APP_DEBUG` = `true`, redeploy, baca pesan errornya, lalu kembalikan ke `false`. |
| Error koneksi database / SSL | Tambah variabel `DB_SSL_NO_VERIFY` = `true`, redeploy. |
| Error tulis file `storage/framework/views` | Tambah variabel `VIEW_COMPILED_PATH` = `/tmp`, redeploy. |
| Tabel tidak ditemukan | Ulangi langkah C (import SQL). |

**Catatan:** hosting Wasmer bersifat serverless, jadi gambar yang di-*upload* lewat admin di versi online
bisa hilang saat redeploy. Untuk video demo CRUD + upload, gunakan versi lokal (laptop).

Terakhir, salin URL Wasmer ke **Lembar Identitas** bagian *Link Hosting Wasmer*.
