<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['komersil_direktori_dokumen'] = trim((string) getenv('PERKIM_KOMERSIL_DOCUMENT_DIR'));

$config['komersil_perizinan'] = [
    'rekom' => ['Rekom', 'Rekom'],
    'pbg' => ['PBG', 'Pbg'],
    'serah_terima' => ['Serah Terima', 'SerahTerima'],
    'slf' => ['SLF', 'Slf'],
    'bast' => ['BAST', 'Bast'],
];

$config['komersil_dokumen'] = [
    'dok_surat_tanah' => 'Surat Tanah',
    'dok_ktp' => 'KTP',
    'dok_legalitas_perusahaan' => 'Legalitas Perusahaan',
    'dok_nib' => 'NIB',
    'dok_suket_sempadan' => 'Suket Sempadan',
    'dok_status_sengketa' => 'Status Sengketa',
    'dok_rekom_desa' => 'Rekom Desa',
    'dok_rekom_camat' => 'Rekom Camat',
    'dok_pbb' => 'PBB',
    'dok_siteplan' => 'Siteplan',
    'dok_krk' => 'KRK',
    'dok_npwp' => 'NPWP Perusahaan',
    'dok_sppl' => 'SPPL / UKL-UPL',
    'dok_peil_banjir' => 'Rekomendasi Peil Banjir / Drainase',
    'dok_sertifikat_psu' => 'Bukti / Sertifikat Lahan PSU',
];
