# PANDUAN DEPLOY BACKEND API & DATABASE PSU / SIPKP PERKIM KABUPATEN KAMPAR

Dokumen ini berisi panduan lengkap untuk memasang database MySQL dan REST API PHP di server lokal (XAMPP / Laragon / Docker) atau server hosting / VPS (cPanel / Apache / Nginx) sesuai konfigurasi pada file `BaseString.java`.

---

## ⚡ Fitur Utama: Pembuatan Database Otomatis (Self-Creating Database)

Anda **tidak perlu repot membuat database secara manual di phpMyAdmin**. Sistem backend telah dilengkapi mekanisme **Auto-Create Database & Tables**:

1. **Cara Paling Cepat (Web Installer 1-Klik)**:
   - Buka browser Anda dan akses:
     `http://localhost:8030/apinew/install.php` (Lokal)
     atau
     `https://sipkpocurahman.perkim.kamparkab.go.id/apinew/install.php` (Server)
   - Klik tombol **"⚡ Buat Database Sekarang"**.
   - Sistem akan langsung membuat database, tabel, dan data master secara otomatis!

2. **Otomatis Saat API Dipanggil (`auto-migrate` di `config/database.php`)**:
   - Jika database `db_psu` belum ada di MySQL server Anda, skrip koneksi PDO di `config/database.php` akan otomatis mengeksekusi `CREATE DATABASE IF NOT EXISTS db_psu` dan membuat tabel-tabelnya sendiri saat ada panggilan request pertama dari aplikasi Android.

---

## 1. Pilihan File Database SQL

Tersedia 2 pilihan file database di folder `apinew/database/`:

1. **`db_psu.sql` (Database Khusus & Mandiri untuk PSU)**:
   - Database: `db_psu`
   - Berisi tabel-tabel khusus PSU Permukiman:
     - `psu_kawasan`: Kawasan permukiman perumahan
     - `psu_sarana`: Sarana Jalan Kawasan & Saluran Drainase (dilengkapi Alamat, RT, RW, Kondisi Eksisting, Subform Pembangunan)
     - `psu_kecamatan`: Delineasi batas poligon wilayah kecamatan
     - `psu_desa`: Delineasi batas poligon wilayah desa
     - `kecamatan`: Master data 21 kecamatan se-Kabupaten Kampar
     - `desa`: Master data desa/kelurahan se-Kabupaten Kampar
     - `users`: Otentikasi login admin dan petugas lapangan

2. **`db_sipkp_psu.sql` (Database Lengkap Seluruh Modul)**:
   - Database: `db_sipkp`
   - Berisi gabungan modul PSU + seluruh tabel pendataan perumahan SIPKP (Rumah Umum, Tradisional, Susun, Khusus, Komersil, Bencana, Delineasi GPS).

---

## 2. Struktur File Backend (`apinew/`)
```
apinew/
├── config/
│   ├── database.php             # Koneksi PDO dengan Auto-Create Database & Tabel
│   ├── response.php             # Standarisasi respon JSON Android
│   └── upload.php               # Handler unggah foto ke folder images/
├── database/
│   ├── sipz1328_gis_psu_tables.sql # Skrip tabel PSU untuk database sipz1328_gis
│   ├── db_psu.sql               # Database mandiri khusus PSU Permukiman
│   └── db_sipkp_psu.sql         # Database lengkap gabungan SIPKP & PSU
├── images/                      # Direktori upload foto (chmod 777)
│   └── .gitkeep
├── psu/                         # Modul PSU (Permukiman, Sarana Jalan & Drainase, Wilayah)
│   ├── list.php                 # List kawasan permukiman
│   ├── create.php               # Simpan / update kawasan permukiman
│   ├── detail.php               # Detail kawasan + data sarana jalan/drainase
│   ├── delete.php               # Hapus kawasan permukiman
│   ├── sarana_list.php          # List sarana per kawasan
│   ├── sarana_create.php        # Simpan sarana (Alamat, RT, RW, Eksisting, Pembangunan)
│   ├── sarana_delete.php        # Hapus sarana
│   ├── kecamatan.php            # Delineasi batas wilayah kecamatan
│   ├── desa.php                 # Delineasi batas wilayah desa
│   ├── upload_foto.php          # Unggah foto sarana / kawasan
│   └── sync.php                 # Sinkronisasi massal data offline SQLite ke server
├── install.php                  # Web Installer visual 1-klik
├── setup_database.php           # Alias installer
├── loginUser.php                # Autentikasi pengguna (Bcrypt, MD5, Plaintext)
├── getDataKec.php               # Master kecamatan Kabupaten Kampar
├── getDataDesa.php              # Master desa Kabupaten Kampar
├── getCountDataKec.php / getCountDataDesa.php
├── getTotalJumlah*.php          # Statistik data
├── getProfilInput*.php
├── getMarker.php / getLitLng.php
├── getRumah.php / getDataRumahAll.php / getDetailRumahID.php
├── postDataRumah*.php           # CRUD pendataan perumahan
├── .htaccess                    # Pengaturan upload foto resolusi tinggi (max 20MB)
└── README.md                    # Dokumentasi ini
```

---

## 3. Langkah Pemasangan di Server

### Langkah A: Salin Folder API ke Web Server
1. Salin seluruh isi folder `apinew` ke direktori web server Anda:
   - **XAMPP Windows**: `C:\xampp\htdocs\apinew`
   - **Laragon**: `C:\laragon\www\apinew`
   - **cPanel Hosting**: `public_html/apinew`
   - **Linux VPS (Ubuntu / Debian)**: `/var/www/html/apinew`
2. Berikan izin folder foto writeable:
   ```bash
   chmod -R 777 apinew/images
   ```

### Langkah B: Jalankan Installer / Otomatisasi
- Buka browser ke alamat `http://localhost:8030/apinew/install.php` (sesuaikan port web server Anda).
- Pilih target database (`db_psu` atau `db_sipkp`).
- Klik **"⚡ Buat Database Sekarang"**. Database dan seluruh tabel beserta data awal otomatis dibuat!

### Alternatif Manual (Jika lewat phpMyAdmin):
1. Buka phpMyAdmin.
2. Pilih tab **Import**.
3. Pilih file `apinew/database/db_psu.sql` (atau `db_sipkp_psu.sql`).
4. Klik **Go / Kirim**. Skrip sudah memuat perintah `CREATE DATABASE IF NOT EXISTS`, sehingga database langsung terbuat sendiri.

---

## 4. Akun Pengguna Bawaan (Default Login)
Anda dapat langsung login ke aplikasi Android menggunakan akun:
- **Admin**:
  - Username: `admin`
  - Password: `admin123`
- **Petugas Lapangan**:
  - Username: `petugas`
  - Password: `petugas123`

---

## 5. Hubungan dengan `BaseString.java`
Pada aplikasi Android, konfigurasi URL diatur pada file:
[BaseString.java](file:///Users/gadstudio/AndroidStudioProjects/perkim%20android/app/src/main/java/com/ocurahman/sipkp/Network/BaseString.java)

- **Untuk pengujian Lokal (Android Emulator)**:
  ```java
  public static final String BASE_URL = "http://10.0.2.2:8030/apinew/";
  public static final String BASE_URL_IMAGE = "http://10.0.2.2:8030/apinew/images/";
  ```

- **Untuk Server Production Online**:
  ```java
  public static final String BASE_URL = "https://sipkpocurahman.perkim.kamparkab.go.id/apinew/";
  public static final String BASE_URL_IMAGE = "https://sipkpocurahman.perkim.kamparkab.go.id/apinew/images/";
  ```

---

## 6. Struktur Kolom Tabel Sarana (`psu_sarana`)
Menjawab seluruh alur penambahan sarana:
- `jenis_sarana`: `JALAN` atau `DRAINASE`
- `nama_sarana`: Menyimpan alamat ruas/sarana
- `rt` & `rw`: RT dan RW
- `kondisi_eksisting`:
  - **Jalan**: Belum ada jalan / tanah, Paving block, Beton, Aspal, Lapen
  - **Drainase**: Belum ada, Saluran tanah, Terbangun
- **Form Pembangunan**:
  - `tahun_bangun`: Tahun pembuatan
  - `sumber_dana`: Asal anggaran (APBD, DAK, APBN, dll.)
  - `jumlah_dana`: Jumlah dana pembangunan
  - `jenis_jalan`: Paving Segi 6, Segi 8, Beton FC-16/FC-20, Aspal AC-WC, Makadam, dll.
  - `jenis_saluran`: U-Ditch, Pasangan Batu Kali, Pipa Beton, Alami
  - `kondisi`: Baik, Rusak Ringan, Rusak Sedang, Rusak Berat
- `koordinat_polyline`: Koordinat tracking GPS atau polygon visual peta
- `foto`: Jalur berkas foto hasil pemotretan kamera / galeri
