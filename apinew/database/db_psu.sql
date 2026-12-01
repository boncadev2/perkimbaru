-- ==============================================================================
-- DATABASE KHUSUS & MANDIRI: PSU (PERMUKIMAN, SARANA & PRASARANA WILAYAH)
-- Dinas Perumahan dan Kawasan Permukiman (PERKIM) Kabupaten Kampar
-- Database: db_psu
-- Otomatis membuat database dan tabel sendiri tanpa perlu buat manual di MySQL
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `db_psu` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_psu`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `psu_sarana`;
DROP TABLE IF EXISTS `psu_kawasan`;
DROP TABLE IF EXISTS `psu_desa`;
DROP TABLE IF EXISTS `psu_kecamatan`;
DROP TABLE IF EXISTS `desa`;
DROP TABLE IF EXISTS `kecamatan`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------------------------
-- 1. TABEL PENGGUNA (USERS)
-- ------------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` VARCHAR(50) NOT NULL UNIQUE,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `role` VARCHAR(50) NOT NULL DEFAULT 'petugas',
  `foto` VARCHAR(255) DEFAULT '',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun Default:
-- 1. admin / admin123
-- 2. petugas / petugas123
INSERT INTO `users` (`id`, `user_id`, `username`, `password`, `nama`, `role`, `foto`) VALUES
(1, '1', 'admin', '$2y$10$eEZZv6Q5rF9b.9oFfC5OVe2KjQeZ3Qx5Jp0wFm5gZ4f4h8oQ2mUaK', 'Administrator PSU Perkim', 'admin', ''),
(2, '2', 'petugas', '$2y$10$eEZZv6Q5rF9b.9oFfC5OVe2KjQeZ3Qx5Jp0wFm5gZ4f4h8oQ2mUaK', 'Petugas Lapangan PSU', 'petugas', '');

-- ------------------------------------------------------------------------------
-- 2. TABEL MASTER KECAMATAN (Kabupaten Kampar)
-- ------------------------------------------------------------------------------
CREATE TABLE `kecamatan` (
  `id_kec` INT PRIMARY KEY,
  `nama_kecamatan` VARCHAR(150) NOT NULL,
  `kode_kecamatan` VARCHAR(50) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kecamatan` (`id_kec`, `nama_kecamatan`, `kode_kecamatan`) VALUES
(1, 'Bangkinang Kota', '140101'),
(2, 'Bangkinang', '140102'),
(3, 'Kampar', '140103'),
(4, 'Kampar Kiri', '140104'),
(5, 'Kampar Kiri Hilir', '140105'),
(6, 'Kampar Kiri Hulu', '140106'),
(7, 'Kampar Timur (Kampa)', '140107'),
(8, 'Kampar Utara', '140108'),
(9, 'Tambang', '140109'),
(10, 'Siak Hulu', '140110'),
(11, 'Rumbio Jaya', '140111'),
(12, 'Tapung', '140112'),
(13, 'Tapung Hilir', '140113'),
(14, 'Tapung Hulu', '140114'),
(15, 'Kuok', '140115'),
(16, 'Salo', '140116'),
(17, 'XIII Koto Kampar', '140117'),
(18, 'Koto Kampar Hulu', '140118'),
(19, 'Gunung Sahilan', '140119'),
(20, 'Perhentian Raja', '140120'),
(21, 'Kampar Kiri Tengah', '140121');

-- ------------------------------------------------------------------------------
-- 3. TABEL MASTER DESA (Kabupaten Kampar)
-- ------------------------------------------------------------------------------
CREATE TABLE `desa` (
  `id_desa` INT PRIMARY KEY,
  `id_kec` INT NOT NULL,
  `nama_desa` VARCHAR(150) NOT NULL,
  `kode_desa` VARCHAR(50) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_desa_kec` (`id_kec`),
  FOREIGN KEY (`id_kec`) REFERENCES `kecamatan`(`id_kec`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `desa` (`id_desa`, `id_kec`, `nama_desa`, `kode_desa`) VALUES
(101, 1, 'Langgin', '1401011001'),
(102, 1, 'Bangkinang Kota', '1401011002'),
(103, 1, 'Rimbo Panjang', '1401011003'),
(104, 1, 'Kumantan', '1401011004'),
(201, 2, 'Pasir Sialang', '1401021001'),
(202, 2, 'Muara Uwai', '1401021002'),
(203, 2, 'Binuang', '1401022003'),
(301, 3, 'Air Tiris', '1401031001'),
(302, 3, 'Batu Belah', '1401032002'),
(303, 3, 'Tanjung Rambutan', '1401032003'),
(901, 9, 'Tarai Bangun', '1401092001'),
(902, 9, 'Kualu', '1401092002'),
(903, 9, 'Teluk Kenidai', '1401092003'),
(1001, 10, 'Pandau Jaya', '1401102001'),
(1002, 10, 'Kubang Jaya', '1401102002'),
(1003, 10, 'Tanah Merah', '1401102003'),
(1201, 12, 'Petapahan', '1401122001'),
(1202, 12, 'Pantai Cermin', '1401122002');

-- ------------------------------------------------------------------------------
-- 4. TABEL PSU KECAMATAN (Delineasi Batas Wilayah Kecamatan)
-- ------------------------------------------------------------------------------
CREATE TABLE `psu_kecamatan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_kec` INT NOT NULL UNIQUE,
  `nama_kecamatan` VARCHAR(150) NOT NULL,
  `polygon_coordinates` LONGTEXT DEFAULT NULL,
  `luas_m2` DOUBLE DEFAULT 0,
  `deskripsi` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`id_kec`) REFERENCES `kecamatan`(`id_kec`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `psu_kecamatan` (`id`, `id_kec`, `nama_kecamatan`, `polygon_coordinates`, `luas_m2`, `deskripsi`) VALUES
(1, 1, 'Bangkinang Kota', '[[0.3341,101.0256],[0.3345,101.0310],[0.3298,101.0335],[0.3275,101.0270]]', 2850000.0, 'Wilayah Ibu Kota Kabupaten Kampar'),
(2, 9, 'Tambang', '[[0.3950,101.3200],[0.4050,101.3400],[0.3850,101.3600],[0.3750,101.3300]]', 8500000.0, 'Wilayah Penyangga Kota Pekanbaru'),
(3, 10, 'Siak Hulu', '[[0.4350,101.4200],[0.4500,101.4500],[0.4200,101.4700],[0.4100,101.4300]]', 9200000.0, 'Wilayah Industri dan Permukiman Padat');

-- ------------------------------------------------------------------------------
-- 5. TABEL PSU DESA (Delineasi Batas Wilayah Desa)
-- ------------------------------------------------------------------------------
CREATE TABLE `psu_desa` (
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
  INDEX `idx_psu_desa_kec` (`id_kec`),
  FOREIGN KEY (`id_kec`) REFERENCES `kecamatan`(`id_kec`) ON DELETE CASCADE,
  FOREIGN KEY (`id_desa`) REFERENCES `desa`(`id_desa`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `psu_desa` (`id`, `id_kec`, `nama_kecamatan`, `id_desa`, `nama_desa`, `polygon_coordinates`, `luas_m2`, `deskripsi`) VALUES
(1, 1, 'Bangkinang Kota', 101, 'Langgin', '[[0.3341,101.0256],[0.3365,101.0290],[0.3320,101.0310],[0.3300,101.0265]]', 450000.0, 'Pusat pemerintahan dan komersial kelurahan'),
(2, 9, 'Tambang', 901, 'Tarai Bangun', '[[0.3950,101.3200],[0.4010,101.3350],[0.3900,101.3400],[0.3870,101.3220]]', 1250000.0, 'Kawasan perumahan berkembang pesat'),
(3, 10, 'Siak Hulu', 1001, 'Pandau Jaya', '[[0.4350,101.4200],[0.4420,101.4380],[0.4280,101.4420],[0.4240,101.4250]]', 1850000.0, 'Permukiman padat batas Pekanbaru-Kampar');

-- ------------------------------------------------------------------------------
-- 6. TABEL PSU KAWASAN (PSU Permukiman)
-- ------------------------------------------------------------------------------
CREATE TABLE `psu_kawasan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` VARCHAR(50) DEFAULT '1',
  `nama_kawasan` VARCHAR(255) NOT NULL,
  `id_kec` INT NOT NULL,
  `nama_kecamatan` VARCHAR(150) NOT NULL,
  `id_desa` INT NOT NULL,
  `nama_desa` VARCHAR(150) NOT NULL,
  `latitude` DECIMAL(11,8) DEFAULT 0,
  `longitude` DECIMAL(11,8) DEFAULT 0,
  `polygon_coordinates` LONGTEXT DEFAULT NULL,
  `luas_kawasan` DOUBLE DEFAULT 0,
  `jumlah_unit` INT DEFAULT 0,
  `pengembang` VARCHAR(255) DEFAULT '',
  `deskripsi` TEXT DEFAULT NULL,
  `foto` TEXT DEFAULT NULL,
  `status` VARCHAR(50) DEFAULT 'AKTIF',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_kawasan_kec` (`id_kec`),
  INDEX `idx_kawasan_desa` (`id_desa`),
  INDEX `idx_kawasan_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `psu_kawasan` (`id`, `user_id`, `nama_kawasan`, `id_kec`, `nama_kecamatan`, `id_desa`, `nama_desa`, `latitude`, `longitude`, `polygon_coordinates`, `luas_kawasan`, `jumlah_unit`, `pengembang`, `deskripsi`, `status`) VALUES
(1, '1', 'Perumahan Graha Bangkinang Asri', 1, 'Bangkinang Kota', 101, 'Langgin', 0.33410000, 101.02560000, '[[0.3341,101.0256],[0.3355,101.0280],[0.3330,101.0295],[0.3325,101.0260]]', 15500.0, 120, 'PT. Graha Kampar Mandiri', 'Kawasan permukiman tertata di pusat kota', 'AKTIF'),
(2, '1', 'Perumahan Tarai Permai Indah', 9, 'Tambang', 901, 'Tarai Bangun', 0.39550000, 101.32100000, '[[0.3955,101.3210],[0.3970,101.3250],[0.3940,101.3260],[0.3935,101.3220]]', 22000.0, 180, 'PT. Tarai Bangun Sejahtera', 'Kawasan perumahan subsidi dan komersil', 'AKTIF');

-- ------------------------------------------------------------------------------
-- 7. TABEL PSU SARANA (Jalan Kawasan & Saluran Drainase)
-- Dilengkapi Alamat, RT, RW, Kondisi Eksisting, & Subform Pembangunan
-- ------------------------------------------------------------------------------
CREATE TABLE `psu_sarana` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kawasan_id` INT NOT NULL,
  `jenis_sarana` ENUM('JALAN','DRAINASE') NOT NULL,
  `nama_sarana` VARCHAR(255) NOT NULL, -- Berisi Alamat sesuai instruksi form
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
  INDEX `idx_sarana_kawasan` (`kawasan_id`),
  FOREIGN KEY (`kawasan_id`) REFERENCES `psu_kawasan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `psu_sarana` (`id`, `kawasan_id`, `jenis_sarana`, `nama_sarana`, `rt`, `rw`, `panjang_meter`, `lebar_meter`, `luas_m2`, `koordinat_polyline`, `kondisi_eksisting`, `tahun_bangun`, `sumber_dana`, `jumlah_dana`, `jenis_saluran`, `jenis_jalan`, `kondisi`, `keterangan`) VALUES
(1, 1, 'JALAN', 'Jl. Flamboyan Blok A1', '01', '02', 280.0, 5.0, 1400.0, '[[0.3341,101.0256],[0.3345,101.0268],[0.3348,101.0278]]', 'Paving block', '2022', 'APBD Kabupaten', '175.000.000', '', 'Segi 6', 'Baik', 'Akses utama menuju cluster Blok A'),
(2, 1, 'DRAINASE', 'Jl. Flamboyan Sisi Kiri', '01', '02', 280.0, 0.8, 224.0, '[[0.33412,101.02562],[0.33452,101.02682],[0.33482,101.02782]]', 'Terbangun', '2022', 'APBD Kabupaten', '85.000.000', 'U-Ditch Bertulang', '', 'Baik', 'Saluran air bersih dan lancar'),
(3, 2, 'JALAN', 'Jl. Tarai Utama No. 12', '03', '01', 450.0, 6.0, 2700.0, '[[0.3955,101.3210],[0.3960,101.3235],[0.3965,101.3250]]', 'Beton', '2023', 'DAK', '320.000.000', '', 'Beton fc 20', 'Baik', 'Jalan penghubung desa'),
(4, 2, 'DRAINASE', 'Jl. Tarai Utama Kanan', '03', '01', 450.0, 1.0, 450.0, '[[0.39552,101.32102],[0.39602,101.32352],[0.39652,101.32502]]', 'Terbangun', '2023', 'DAK', '110.000.000', 'Pasangan Batu Kali', '', 'Baik', 'Pembuangan mengarah ke parit primer');
