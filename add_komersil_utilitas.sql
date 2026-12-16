ALTER TABLE komersil
    ADD COLUMN proteksi_hydrant_jumlah INT NOT NULL DEFAULT 0,
    ADD COLUMN proteksi_hydrant_kondisi VARCHAR(111) NULL DEFAULT NULL,
    ADD COLUMN proteksi_apar_jumlah INT NOT NULL DEFAULT 0,
    ADD COLUMN proteksi_apar_kondisi VARCHAR(111) NULL DEFAULT NULL,
    ADD COLUMN proteksi_siamese_jumlah INT NOT NULL DEFAULT 0,
    ADD COLUMN proteksi_siamese_kondisi VARCHAR(111) NULL DEFAULT NULL,
    ADD COLUMN lampu_pln_jumlah INT NOT NULL DEFAULT 0,
    ADD COLUMN lampu_pln_kondisi VARCHAR(111) NULL DEFAULT NULL,
    ADD COLUMN lampu_solar_cell_jumlah INT NOT NULL DEFAULT 0,
    ADD COLUMN lampu_solar_cell_kondisi VARCHAR(111) NULL DEFAULT NULL;
