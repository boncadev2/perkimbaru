# API SIPKP Perkim Kabupaten Kampar

API menggunakan database web yang sudah berisi master wilayah, `user`, `user_roles`, `roles`, `menus`, dan `menu_access`. Siapkan PHP 8.4 dan MySQL 8.4. Untuk Docker, isi `.env` dari `.env.example` dan jalankan `docker compose up -d`. Gunakan kredensial database yang sesuai dengan instalasi yang sudah ada. Buat nilai acak terpisah minimal 32 karakter untuk `PERKIM_ENCRYPTION_KEY` dan `PERKIM_API_KEY`. Untuk reset kata sandi, atur `PERKIM_PUBLIC_URL` ke URL resmi dan isi pengaturan SMTP.

## Migrasi

Jalankan skrip berikut melalui klien MySQL pada database yang didukung.

1. `apinew/database/upgrade_mobile.sql` menambah tabel kompatibilitas pendataan dan wilayah yang belum ada tanpa data contoh.
2. `create_delineasi_tables.sql` menambah tabel delineasi bila diperlukan.
3. `apinew/database/archive_orphan_menu_access.sql` mengarsipkan izin dari role atau menu yang sudah hilang ke `menu_access_orphan_archive` sebelum mengeluarkannya dari daftar izin aktif.

CRUD pendataan Android memakai skema historis `rumah_umum`, `rumah_tradisional`, `rumah_susun`, `rumah_khusus`, `rumah_komersil`, dan `mobile_rumah_bencana`. Tabel bencana mobile memakai nama berbeda karena susunan kolomnya berbeda dari tabel web. Data lama di skema mobile terpisah perlu dimigrasikan dengan pemetaan yang sesuai. Jika memakai `PERKIM_MOBILE_DB_NAME`, sediakan tabel pendataan di database tersebut. Autentikasi dan PSU tetap memakai database web.

## Autentikasi dan foto

Kirim `POST /apinew/loginUser.php` untuk menerima `access_token` yang berlaku satu jam. Kirim header `Authorization: Bearer <access_token>` pada permintaan selanjutnya. Saat mendapat 401, masuk kembali. Akun dinonaktifkan atau kata sandi diubah akan membatalkan token sebelumnya. Path lama `/apigo/` meneruskan endpoint yang ekuivalen ke logika yang sama.

Foto baru modul lama ditulis ke `apigis/images/`. Foto baru PSU ditulis ke `apinew/images/psu/`. Berikan izin tulis untuk user PHP pada kedua direktori. Foto JPEG, PNG, dan WebP dibatasi 5 MB per file untuk API. URL foto lama tetap dilayani dari direktori asal, dan server dapat mencari cadangannya ketika Android memakai URL baru.
