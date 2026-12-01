-- =============================================================================
-- Migration: GPS Delineation Module Tables
-- Target: MySQL 8.0+ / 8.4+ with SRID 4326 Spatial Support
-- =============================================================================

CREATE TABLE IF NOT EXISTS delineasi (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    nama VARCHAR(150) NOT NULL,
    lokasi VARCHAR(255) NULL,
    deskripsi TEXT NULL,
    jenis_geometri VARCHAR(20) NOT NULL DEFAULT 'LINESTRING',
    status VARCHAR(20) NOT NULL DEFAULT 'RECORDING',
    total_titik INT NOT NULL DEFAULT 0,
    panjang_meter DOUBLE NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    finished_at DATETIME NULL,
    INDEX idx_delineasi_user (user_id),
    CONSTRAINT fk_delineasi_user FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS delineasi_points (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    delineasi_id BIGINT NOT NULL,
    urutan INT NOT NULL,
    latitude DECIMAL(10,7) NOT NULL,
    longitude DECIMAL(10,7) NOT NULL,
    accuracy FLOAT NULL,
    altitude FLOAT NULL,
    timestamp_gps DATETIME(3) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_delineasi_urutan (delineasi_id, urutan),
    INDEX idx_delineasi_id (delineasi_id),
    CONSTRAINT fk_points_delineasi FOREIGN KEY (delineasi_id) REFERENCES delineasi(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS delineasi_geometry (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    delineasi_id BIGINT NOT NULL UNIQUE,
    geometry LINESTRING NOT NULL SRID 4326,
    SPATIAL INDEX (geometry),
    CONSTRAINT fk_geom_delineasi FOREIGN KEY (delineasi_id) REFERENCES delineasi(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
