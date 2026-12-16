ALTER TABLE komersil
    ADD COLUMN drainase_beton_luas DECIMAL(12,2) NULL DEFAULT NULL,
    ADD COLUMN drainase_alami_luas DECIMAL(12,2) NULL DEFAULT NULL,
    ADD COLUMN wilayah_tergenang_luas DECIMAL(12,2) NULL DEFAULT NULL;
