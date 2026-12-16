ALTER TABLE komersil
    ADD COLUMN taman_ekologis_jumlah INT NOT NULL DEFAULT 0,
    ADD COLUMN taman_ekologis_luas DECIMAL(12,2) NULL DEFAULT NULL,
    ADD COLUMN taman_ekologis_kondisi VARCHAR(111) NULL DEFAULT NULL,
    ADD COLUMN taman_bermain_jumlah INT NOT NULL DEFAULT 0,
    ADD COLUMN taman_bermain_luas DECIMAL(12,2) NULL DEFAULT NULL,
    ADD COLUMN taman_bermain_kondisi VARCHAR(111) NULL DEFAULT NULL,
    ADD COLUMN lap_olahraga_jumlah INT NOT NULL DEFAULT 0,
    ADD COLUMN lap_olahraga_luas DECIMAL(12,2) NULL DEFAULT NULL,
    ADD COLUMN lap_olahraga_kondisi VARCHAR(111) NULL DEFAULT NULL,
    ADD COLUMN lap_multifungsi_jumlah INT NOT NULL DEFAULT 0,
    ADD COLUMN lap_multifungsi_luas DECIMAL(12,2) NULL DEFAULT NULL,
    ADD COLUMN lap_multifungsi_kondisi VARCHAR(111) NULL DEFAULT NULL;
