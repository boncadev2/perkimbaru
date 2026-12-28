<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Each row maps a menu to its read, form, and write routes.
// Endpoints shared between menus check the record type before allowing a write.
$config['menu_routes'] = [
    'web' => [
        [1, 'view' => 'getNotifikasi getPemetaan'],
    ],
    'dashboard' => [
        [1, 'view' => 'index getDataDashboard getNotifikasi getPemetaan'],
    ],
    'dashboarddetail' => [
        [1, 'view' => 'index perumahan permukiman getDataDashboardPerumahan getDataDashboardPermukiman'],
    ],
    'masterdata' => [
        [2, 'view' => 'index getDataMaster showRlH showRumahUmum showRumahTradisional getDetailMasterRLHRTLH getDetailMasterRumahUmum getDetailMasterRumahTradisional exportExcel exportExcelRLHRTLH exportMasterDetailExcel cetakMasterPDF'],
    ],
    'rekap' => [
        [2, 'view' => 'index getKecamatan getDesa getDataRekap getHalamanRekap'],
    ],
    'user' => [
        [4, 'view' => 'index getDataUser getUserId getDetail detailDesa cetakUserPDF getMenuByRole getDataRoles getDetailMenuRole',
            'create' => 'simpanUser simpanMenu', 'update' => 'editUser delUserId updateMenu hapusMenuAkses updateMenuAccessSingle'],
    ],
    'pemetaan' => [
        [5, 'view' => 'index getRumahArea getRumahAll'],
    ],
    'wilayah' => [
        [5, 'view' => 'index getWilayah', 'create' => 'simpanPolygon', 'update' => 'delWilayahId'],
    ],
    'verifikasi' => [
        [6, 'view' => 'index progresUser getProgresSurveyor getDataVerifikasi getVerifikasiId exportData', 'update' => 'verifikasidata'],
    ],
    'rumah' => [
        [8, 'view' => 'index getDataRumah getRumahId'],
        [6, 'view' => 'getDataRumahVerifikasi', 'update' => 'postValidasi'],
    ],
    'rumahumum' => [
        [8, 'view' => 'index getDataRumahUmum getRumahUmumId cetakPDF cetak exportExcel', 'create_form' => 'addrumahumum',
            'create' => 'postRumahUmum', 'update' => 'updateRumahUmum'],
    ],
    'rumahtradisional' => [
        [10, 'view' => 'index getDataRumahTradisional exportExcelTradisional'],
        [11, 'view' => 'rumahLontiok getDataRumahLontiok exportExcelLontiok'],
        [[12, 16], 'view' => 'rumahPabung getDataRumahPabung exportExcelPabung'],
        [[10, 11, 12, 16], 'view' => 'getRumahLontiokId getRumahPabungId cetak cetakTradisionalPDF',
            'create_form' => 'addrumahtradisional', 'create' => 'postRumahTradisional', 'update' => 'updateRumahTradisional'],
    ],
    'rumahkomersil' => [
        [14, 'view' => 'rekap rekapDesa getDataRumahKomersilRekap exportExcelKomersilRekap cetakKomersilRekapPDF'],
        [15, 'view' => 'index getDataRumahKomersil getrumahkomersilid exportExcelKomersilRincian cetakKomersilPDF cetak unduhDokumen',
            'create_form' => 'addrumahkomersil', 'update_form' => 'edit', 'create' => 'postRumahKomersil', 'update' => 'updateRumahKomersil'],
    ],
    'swadaya' => [
        [18, 'view' => 'index'],
        [20, 'view' => 'pembangunanbaru getDataPembangunanBaru getPembangunanBaruId exportExcelPembangunanBaru cetakPembangunanBaruPDF',
            'create_form' => 'addRumahPembangunanBaru'],
        [21, 'view' => 'peningkatankualitas getDataPeningkatanKualitas getPeningkatanKualitasId exportExcelPeningkatan cetakPeningkatanPDF',
            'create_form' => 'addPeningkatanKualitas'],
        [22, 'view' => 'rtlh getDataRTLH getrtlhid exportExcelRTLH cetakRtlhPDF', 'create' => 'postSwadaya'],
        [[20, 21], 'create' => 'postSwadayaPB', 'update' => 'updateRumahPembangunanBaru'],
    ],
    'rumahsusun' => [
        [23, 'view' => 'index getDataRumahSusun getRumahSusunId exportExcel cetakSusunPDF cetak',
            'create_form' => 'addrumahsusun', 'create' => 'postRumahSusun', 'update' => 'updateRumahSusun'],
    ],
    'rumahkhusus' => [
        [24, 'view' => 'index getDataRumahKhusus getRumahKhususId exportExcel cetakKhususPDF cetak',
            'create_form' => 'addrumahkhusus', 'create' => 'postRumahKhusus', 'update' => 'updateRumahKhusus'],
    ],
    'rumahterdampakbencana' => [
        [26, 'view' => 'rekap getDataRumaBencanaRekap exportExcelRekap cetakRekapPDF'],
        [27, 'view' => 'index getDataRumaBencana exportExcelRincian cetakRincianPDF',
            'create_form' => 'addrumahumum', 'create' => 'postRumahUmum'],
        [28, 'view' => 'tangani getDataRumaBencanaTangani exportExcelDitangani cetakDitanganiPDF'],
        [[27, 28], 'view' => 'getrumahterdampakbencanaid cetakPDF', 'update' => 'updateterdampakbencana'],
    ],
    'permukiman' => [
        [[31, 32, 33, 35, 36], 'view' => 'getWilayah getWilayahid getWilayahidDetail'],
        [31, 'view' => 'perencanaan getperencanaan getperencanaandetail getkawasankumuhdetail getkawasankumuhid getkawasankumuhdetailprofil viewPerencanaan exportExcelPerencanaan exportExcelPerencanaanDetail cetakPerencanaanPDF cetakPerencanaanDetailPDF cetakKawasan cetakPerencanaanView',
            'create_form' => 'addPerencanaanProfil addPerencanaan', 'create' => 'simpanPerencanaan simpanPerencanaanProfil',
            'update' => 'updateperencanaan updatePerencanaanProfil hapusDataKawasan hapusDataKawasanProfil'],
        [32, 'view' => 'penanganan penanganandetail penangananrekap exportExcelPenangananDetail cetakPenangananDetailPDF',
            'create' => 'simpanPenanganan', 'update' => 'updatepenanganan hapusDataPenanganan'],
        [33, 'view' => 'pisew getDataRekap getPisewId exportExcelPisew cetakPisewPDF cetakPisew',
            'create_form' => 'pisewadd', 'create' => 'postPisew', 'update' => 'updatePisew hapusDataPisew'],
        [35, 'view' => 'sanitasicapain'],
        [36, 'view' => 'sanitasimanfaat getDataSanitasiManfaat getSanitasimanfaatid exportExcelSanitasi cetakSanitasiPDF cetakSanitasi',
            'create_form' => 'sanitasimanfaatadd', 'create' => 'postSinitasiManfaat', 'update' => 'updateSanitasiManfaat hapusSanitasi'],
    ],
    'perencanaanperkim' => [
        [37, 'view' => 'index getPerencanaanDetail getPolygon getRekapKawasan getPerencanaanRekapDetail exportExcelPerencanaanPerkim exportExcelPerencanaanPerkimRekap',
            'create_form' => 'perencanaanPerkimAdd', 'create' => 'simpanPerencanaan', 'update' => 'updateperencanaan hapusLampiran hapusData'],
    ],
    'pokja' => [
        [38, 'view' => 'index pokjaEdit', 'create_form' => 'pokjaAdd', 'create' => 'multiple_files', 'update' => 'hapusData'],
    ],
    'publikasi' => [
        [39, 'view' => 'index getPublikasiId', 'create_form' => 'publikasiAdd', 'create' => 'simpanPublikasi', 'update' => 'updatepublikasi hapuspublikasidata'],
    ],
    'perizinan' => [
        [40, 'view' => 'index getperizinanaid', 'create_form' => 'perizinanAdd', 'create' => 'simpanPerizinan',
            'update' => 'updateperizinan hapuspeizinandata', 'upload' => 'uploadGambarIzin'],
    ],
    'bankdata' => [
        [41, 'view' => 'index bankdatapdf', 'create_form' => 'bankDataAdd', 'create' => 'simpanBankData', 'update' => 'updatebankdata hapusbankdata'],
    ],
    'serbaserbi' => [
        [42, 'view' => 'index serbaserbiEdit', 'create_form' => 'serbaserbiAdd', 'create' => 'multiple_files', 'update' => 'hapusData'],
    ],
    'psu' => [
        [[44, 45, 46, 47, 48], 'view' => 'index getDesaByKecamatan'],
        [44, 'view' => 'wilayah desa export_wilayah export_sarana_desa getMasterKecamatan getMasterDesa',
            'update' => 'hapusKecamatan hapusDesa', 'record' => 'simpanKecamatan simpanDesa'],
        [45, 'view' => 'jalan'],
        [46, 'view' => 'drainase'],
        [[44, 47], 'view' => 'getMapData'],
        [47, 'view' => 'peta'],
        [48, 'view' => 'paket getDetailPaket', 'create' => 'simpanPaket'],
        [[44, 45, 46], 'view' => 'getDetailSarana get_riwayat get_candidate_sarana_relation get_riwayat_paket'],
        [[45, 46], 'record' => 'simpanSarana hapusSarana toggleValidasi simpan_riwayat hapus_riwayat'],
        [48, 'view' => 'export_paket'],
    ],
];

// Guest routes follow the public navigation. Record management keeps its menu permissions.
$config['public_menu_routes'] = [
    'dashboarddetail' => ['index', 'perumahan', 'permukiman', 'getdatadashboardperumahan', 'getdatadashboardpermukiman'],
    'masterdata' => ['index', 'getdatamaster'],
    'rumahtradisional' => ['index', 'rumahlontiok', 'rumahpabung'],
    'rumahkomersil' => ['index', 'rekap', 'rekapdesa', 'getdatarumahkomersil', 'getdatarumahkomersilrekap'],
    'swadaya' => ['index', 'rtlh'],
    'rumahsusun' => ['index', 'getdatarumahsusun'],
    'rumahterdampakbencana' => ['index', 'rekap', 'getdatarumabencanarekap'],
    'permukiman' => ['perencanaan', 'getperencanaan', 'penanganan', 'penangananrekap', 'pisew', 'getdatarekap', 'sanitasicapain'],
    'pokja' => ['index'],
    'publikasi' => ['index', 'getpublikasiid'],
    'perizinan' => ['index', 'getperizinanaid'],
    'serbaserbi' => ['index'],
    'psu' => ['index', 'peta', 'getmapdata', 'getdesabykecamatan'],
];
