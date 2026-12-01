-- ============================================================================
-- SQL Schema: Tabel PSU Kawasan (Prasarana, Sarana, dan Utilitas Kawasan)
-- Database: sipz1328_gis
-- ============================================================================

CREATE TABLE IF NOT EXISTS `psu_kawasan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` VARCHAR(50) DEFAULT NULL,
  `nama_kawasan` VARCHAR(255) NOT NULL,
  `id_kec` INT NOT NULL,
  `nama_kecamatan` VARCHAR(100) NOT NULL,
  `id_desa` INT NOT NULL,
  `nama_desa` VARCHAR(100) NOT NULL,
  `latitude` DECIMAL(10, 7) DEFAULT NULL,
  `longitude` DECIMAL(10, 7) DEFAULT NULL,
  `polygon_coordinates` LONGTEXT DEFAULT NULL,
  `luas_kawasan` DOUBLE DEFAULT 0,
  `jumlah_unit` INT DEFAULT 0,
  `pengembang` VARCHAR(255) DEFAULT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `foto` VARCHAR(255) DEFAULT NULL,
  `status` VARCHAR(50) DEFAULT 'AKTIF',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_psu_kec_desa` (`id_kec`, `id_desa`),
  INDEX `idx_psu_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Sarana PSU (Jalan, Drainase, dll)
CREATE TABLE IF NOT EXISTS `psu_sarana` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `desa_id` INT NOT NULL DEFAULT 1,
  `jenis_sarana` VARCHAR(50) NOT NULL,
  `nama_sarana` VARCHAR(255) NOT NULL,
  `rt` VARCHAR(20) DEFAULT '',
  `rw` VARCHAR(20) DEFAULT '',
  `panjang_meter` DOUBLE DEFAULT 0,
  `panjang_penanganan` DOUBLE DEFAULT NULL,
  `lebar_meter` DOUBLE DEFAULT 0,
  `lebar_penanganan` DOUBLE DEFAULT NULL,
  `luas_m2` DOUBLE DEFAULT 0,
  `koordinat_polyline` LONGTEXT NOT NULL,
  `kondisi_eksisting` VARCHAR(150) DEFAULT '',
  `tahun_bangun` VARCHAR(10) DEFAULT '',
  `sumber_dana` VARCHAR(150) DEFAULT '',
  `status_asset` VARCHAR(50) DEFAULT 'Perencanaan',
  `jumlah_dana` BIGINT DEFAULT 0,
  `jenis_saluran` VARCHAR(150) DEFAULT '',
  `tipe_saluran` VARCHAR(100) DEFAULT '',
  `jenis_jalan` VARCHAR(150) DEFAULT '',
  `ketebalan` VARCHAR(100) DEFAULT '',
  `kondisi` VARCHAR(50) DEFAULT 'Baik',
  `kode_paket` VARCHAR(100) DEFAULT NULL,
  `nama_paket` VARCHAR(255) DEFAULT NULL,
  `keterangan` TEXT DEFAULT NULL,
  `foto` LONGTEXT DEFAULT NULL,
  `validasi` TINYINT(1) NOT NULL DEFAULT 0,
  `user_id` VARCHAR(50) DEFAULT '',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_psu_sarana_desa` (`desa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Riwayat Penanganan / Intervensi Sarana PSU (Road & Drain Lifecycle History)
CREATE TABLE IF NOT EXISTS `psu_sarana_riwayat` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sarana_id` INT NOT NULL,
  `tanggal_penanganan` DATE DEFAULT NULL,
  `tahun` VARCHAR(10) NOT NULL,
  `kegiatan` VARCHAR(150) NOT NULL,
  `kondisi_eksisting` VARCHAR(150) DEFAULT '',
  `jenis_jalan` VARCHAR(150) DEFAULT '',
  `ketebalan` VARCHAR(100) DEFAULT '',
  `tipe_saluran` VARCHAR(100) DEFAULT '',
  `jenis_saluran` VARCHAR(150) DEFAULT '',
  `kondisi` VARCHAR(50) DEFAULT 'Baik',
  `panjang_penanganan` DOUBLE DEFAULT NULL,
  `lebar_penanganan` DOUBLE DEFAULT NULL,
  `titik_segmen` VARCHAR(255) DEFAULT NULL,
  `sumber_dana` VARCHAR(150) DEFAULT '',
  `status_asset` VARCHAR(50) DEFAULT 'Perencanaan',
  `jumlah_dana` BIGINT DEFAULT 0,
  `kode_paket` VARCHAR(100) DEFAULT NULL,
  `nama_paket` VARCHAR(255) DEFAULT NULL,
  `total_dana_paket` BIGINT DEFAULT 0,
  `is_multi_aset` TINYINT(1) DEFAULT 0,
  `related_sarana_id` TEXT DEFAULT NULL,
  `keterangan` TEXT DEFAULT NULL,
  `foto` LONGTEXT DEFAULT NULL,
  `user_id` VARCHAR(50) DEFAULT '',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_riwayat_sarana` (`sarana_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Paket Kegiatan & DPA Kontrak
CREATE TABLE IF NOT EXISTS `psu_paket` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_paket` VARCHAR(100) NOT NULL UNIQUE,
  `nama_paket` VARCHAR(255) NOT NULL,
  `kegiatan` VARCHAR(150) DEFAULT NULL,
  `tahun` VARCHAR(10) NOT NULL,
  `sumber_dana` VARCHAR(150) DEFAULT NULL,
  `status_tahap` ENUM('perencanaan', 'realisasi') NOT NULL DEFAULT 'realisasi',
  `pagu_anggaran` BIGINT DEFAULT 0,
  `nilai_kontrak` BIGINT DEFAULT 0,
  `nomor_kontrak` VARCHAR(150) DEFAULT NULL,
  `tanggal_kontrak` DATE DEFAULT NULL,
  `penyedia_jasa` VARCHAR(255) DEFAULT NULL,
  `waktu_pelaksanaan` INT DEFAULT NULL,
  `tanggal_mulai` DATE DEFAULT NULL,
  `tanggal_selesai` DATE DEFAULT NULL,
  `konsultan_pengawas` VARCHAR(255) DEFAULT NULL,
  `is_multi_aset` TINYINT(1) DEFAULT 0,
  `keterangan` TEXT DEFAULT NULL,
  `created_by` VARCHAR(50) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_psu_paket_tahun` (`tahun`),
  INDEX `idx_psu_paket_tahap` (`status_tahap`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Menu Rekap Kegiatan di Sidebar
UPDATE menus SET urutan = 5 WHERE id = 47;
INSERT INTO menus (id, menu_name, url, icon, parent_id, is_active, urutan)
VALUES (48, 'Rekap Kegiatan', 'psu/paket', 'la la-cubes', 43, 1, 4)
ON DUPLICATE KEY UPDATE menu_name = VALUES(menu_name), url = VALUES(url), icon = VALUES(icon), parent_id = VALUES(parent_id), is_active = VALUES(is_active), urutan = VALUES(urutan);

INSERT IGNORE INTO menu_access (role_id, menu_id, is_view, is_create, is_update)
SELECT role_id, 48, 1, 1, 1 FROM menu_access WHERE menu_id = 43;
