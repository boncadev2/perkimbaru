-- ==============================================================================
-- PENAMBAHAN TABEL-TABEL PSU KE DATABASE SERVER: sipz1328_gis
-- Dinas Perumahan dan Kawasan Permukiman (PERKIM) Kabupaten Kampar
-- Target Database: sipz1328_gis
-- Sifat: AMAN (CREATE TABLE IF NOT EXISTS, TIDAK menghapus data lama)
-- ==============================================================================

USE `sipz1328_gis`;

-- ------------------------------------------------------------------------------
-- 1. TABEL PSU KECAMATAN (Delineasi Batas Wilayah Kecamatan)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `psu_kecamatan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_kec` INT NOT NULL UNIQUE,
  `nama_kecamatan` VARCHAR(150) NOT NULL,
  `polygon_coordinates` LONGTEXT DEFAULT NULL,
  `luas_m2` DOUBLE DEFAULT 0,
  `deskripsi` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------------------------
-- 2. TABEL PSU DESA (Delineasi Batas Wilayah Desa)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `psu_desa` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_kec` INT NOT NULL,
  `nama_kecamatan` VARCHAR(150) DEFAULT NULL,
  `id_desa` INT NOT NULL UNIQUE,
  `nama_desa` VARCHAR(150) NOT NULL,
  `polygon_coordinates` LONGTEXT DEFAULT NULL,
  `luas_m2` DOUBLE DEFAULT 0,
  `deskripsi` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_psu_desa_kec` (`id_kec`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------------------------
-- 3. HAPUS TABEL PSU KAWASAN (Sesuai Struktur Baru: Sarana Berelasi ke Desa)
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `psu_kawasan`;

-- ------------------------------------------------------------------------------
-- 4. TABEL PSU SARANA (Jalan & Saluran Drainase - Berelasi Langsung ke psu_desa.id)
-- Memuat Alamat, RT, RW, Kondisi Eksisting, & Subform Pembangunan
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `psu_sarana` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `desa_id` INT NOT NULL,              -- Relasi langsung dengan id di tabel psu_desa
  `jenis_sarana` ENUM('JALAN','DRAINASE') NOT NULL,
  `nama_sarana` VARCHAR(255) NOT NULL, -- Merupakan field Alamat ruas/sarana
  `rt` VARCHAR(20) DEFAULT '',
  `rw` VARCHAR(20) DEFAULT '',
  `panjang_meter` DOUBLE DEFAULT 0,
  `lebar_meter` DOUBLE DEFAULT 0,
  `luas_m2` DOUBLE DEFAULT 0,
  `koordinat_polyline` LONGTEXT NOT NULL,
  `kondisi_eksisting` VARCHAR(150) DEFAULT '', -- Jalan: Belum ada jalan/tanah, Paving block, Beton, Aspal, Lapen | Drainase: Belum ada, Saluran tanah, Terbangun
  `tahun_bangun` VARCHAR(10) DEFAULT '',
  `sumber_dana` VARCHAR(150) DEFAULT '',
  `jumlah_dana` VARCHAR(100) DEFAULT '',
  `jenis_saluran` VARCHAR(150) DEFAULT '', -- U-Ditch, Pasangan Batu Kali, Pipa Beton, Alami
  `jenis_jalan` VARCHAR(150) DEFAULT '',   -- Paving Segi 6, Segi 8, Beton FC-16/FC-20, Aspal AC-WC, Makadam, dll.
  `kondisi` VARCHAR(50) DEFAULT 'Baik',    -- Baik, Rusak Ringan, Rusak Sedang, Rusak Berat
  `keterangan` TEXT DEFAULT NULL,
  `foto` LONGTEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_sarana_desa` (`desa_id`),
  CONSTRAINT `fk_psu_sarana_desa` FOREIGN KEY (`desa_id`) REFERENCES `psu_desa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
