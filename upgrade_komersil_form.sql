-- Jalankan pada database yang sudah memiliki tabel komersil.
-- Kolom yang sudah ada dilewati. Tipe kolom lama dan isi data tetap dipertahankan.
-- Total luas dihitung dari isian masing-masing fasilitas.
-- Penyimpanan berkas dan metadata perizinan ditangani oleh aplikasi.

CREATE TEMPORARY TABLE perkim_kolom_komersil (
    urutan INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(64) NOT NULL,
    definisi VARCHAR(255) NOT NULL
);

INSERT INTO perkim_kolom_komersil (nama, definisi) VALUES
    -- Klinik dan Posyandu
    ('klinik', 'INT NOT NULL DEFAULT 0'),
    ('luas_klinik', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_posyandu', 'DECIMAL(12,2) NULL DEFAULT NULL'),

    -- Kondisi FASOS
    ('kondisi_fasos', 'JSON NULL'),

    -- Panjang jalan dan drainase menggunakan kolom lama. Bagian ini menambahkan luas.
    ('aspal_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('beton_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('paving_blok_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('tanah_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('drainase_beton_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('drainase_alami_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('wilayah_tergenang_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),

    -- Proteksi Kebakaran dan Penerangan Jalan Umum
    ('proteksi_hydrant_jumlah', 'INT NOT NULL DEFAULT 0'),
    ('proteksi_hydrant_kondisi', 'VARCHAR(111) NULL DEFAULT NULL'),
    ('proteksi_apar_jumlah', 'INT NOT NULL DEFAULT 0'),
    ('proteksi_apar_kondisi', 'VARCHAR(111) NULL DEFAULT NULL'),
    ('proteksi_siamese_jumlah', 'INT NOT NULL DEFAULT 0'),
    ('proteksi_siamese_kondisi', 'VARCHAR(111) NULL DEFAULT NULL'),
    ('lampu_pln_jumlah', 'INT NOT NULL DEFAULT 0'),
    ('lampu_pln_kondisi', 'VARCHAR(111) NULL DEFAULT NULL'),
    ('lampu_solar_cell_jumlah', 'INT NOT NULL DEFAULT 0'),
    ('lampu_solar_cell_kondisi', 'VARCHAR(111) NULL DEFAULT NULL'),

    -- RTH/RTP dan Lapangan Terbuka
    ('taman_ekologis_jumlah', 'INT NOT NULL DEFAULT 0'),
    ('taman_ekologis_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('taman_ekologis_kondisi', 'VARCHAR(111) NULL DEFAULT NULL'),
    ('taman_bermain_jumlah', 'INT NOT NULL DEFAULT 0'),
    ('taman_bermain_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('taman_bermain_kondisi', 'VARCHAR(111) NULL DEFAULT NULL'),
    ('lap_olahraga_jumlah', 'INT NOT NULL DEFAULT 0'),
    ('lap_olahraga_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('lap_olahraga_kondisi', 'VARCHAR(111) NULL DEFAULT NULL'),
    ('lap_multifungsi_jumlah', 'INT NOT NULL DEFAULT 0'),
    ('lap_multifungsi_luas', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('lap_multifungsi_kondisi', 'VARCHAR(111) NULL DEFAULT NULL'),

    -- Kondisi Air Bersih, Air Limbah, dan Persampahan
    ('satuan_prasarana', 'JSON NULL'),

    -- Luas per fasilitas yang ada di formulir.
    ('luas_masjid', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_musholla', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_gareja', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_paud', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_tk', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_sd', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_smu', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_tpa', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_mda', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_smp', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_sekolah_lain', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_balai', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_poskamling', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_sanggar', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_taman', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_lapangan', 'DECIMAL(12,2) NULL DEFAULT NULL'),
    ('luas_fasumlain', 'DECIMAL(12,2) NULL DEFAULT NULL'),

    -- Perizinan dan serah terima PSU.
    ('status_serah_terima_psu', 'VARCHAR(50) NULL DEFAULT NULL'),
    ('tgl_rekom', 'DATE NULL DEFAULT NULL'),
    ('no_rekom', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('file_rekom', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('tgl_pbg', 'DATE NULL DEFAULT NULL'),
    ('no_pbg', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('file_pbg', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('tgl_slf', 'DATE NULL DEFAULT NULL'),
    ('no_slf', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('file_slf', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('tgl_serah_terima', 'DATE NULL DEFAULT NULL'),
    ('no_serah_terima', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('file_serah_terima', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('tgl_bast', 'DATE NULL DEFAULT NULL'),
    ('no_bast', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('file_bast', 'VARCHAR(255) NULL DEFAULT NULL'),

    -- Nama atau path berkas dokumen pendukung.
    ('dok_surat_tanah', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_ktp', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_legalitas_perusahaan', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_nib', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_suket_sempadan', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_status_sengketa', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_rekom_desa', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_rekom_camat', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_pbb', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_siteplan', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_krk', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_npwp', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_sppl', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_peil_banjir', 'VARCHAR(255) NULL DEFAULT NULL'),
    ('dok_sertifikat_psu', 'VARCHAR(255) NULL DEFAULT NULL');

SET @perkim_group_concat_sebelumnya = @@SESSION.group_concat_max_len;
SET SESSION group_concat_max_len = 65535;

SELECT GROUP_CONCAT(
    CONCAT('ADD COLUMN `', daftar.nama, '` ', daftar.definisi)
    ORDER BY daftar.urutan SEPARATOR ', '
) INTO @perkim_kolom_baru
FROM perkim_kolom_komersil AS daftar
LEFT JOIN INFORMATION_SCHEMA.COLUMNS AS kolom
    ON kolom.TABLE_SCHEMA = DATABASE()
   AND kolom.TABLE_NAME = 'komersil'
   AND kolom.COLUMN_NAME = daftar.nama
WHERE kolom.COLUMN_NAME IS NULL;

SET @perkim_sql_komersil = IF(
    @perkim_kolom_baru IS NULL,
    'SELECT ''Semua kolom Rumah Komersil sudah tersedia.'' AS hasil',
    CONCAT('ALTER TABLE `komersil` ', @perkim_kolom_baru)
);
PREPARE perkim_stmt_komersil FROM @perkim_sql_komersil;
EXECUTE perkim_stmt_komersil;
DEALLOCATE PREPARE perkim_stmt_komersil;

SET SESSION group_concat_max_len = @perkim_group_concat_sebelumnya;
DROP TEMPORARY TABLE perkim_kolom_komersil;
