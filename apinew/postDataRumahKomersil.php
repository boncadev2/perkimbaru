<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';
require_once __DIR__ . '/config/upload.php';

try {
    $p1 = handleUploadPhoto('photo1', 'komersil1');
    $p2 = handleUploadPhoto('photo2', 'komersil2');
    $p3 = handleUploadPhoto('photo3', 'komersil3');
    $p4 = handleUploadPhoto('photo4', 'komersil4');

    $sql = "INSERT INTO rumah_komersil (
        idRumah, kategori, lokasi, lat, longi, namaPerumahan, namaDevelover, tahunBangun,
        alamat, kecamatan, desa, serahTerima, luasLahan, jumlahKavling, jumlahJiwa, userid,
        photo1, photo2, photo3, photo4,
        type36, type45, type54, type48, type38, type_lain, dusun,
        masjid, mushalla, gareja, sumur_gali, sumur_bor, pdam, airlainya, sungai, danau,
        limbah_septiktenk, limbah_ipal, limbah_lainnya, aspal, beton, paving_blok, tanah,
        aspal_kondisi, beton_kondisi, paving_blok_kondisi, tanah_kondisi,
        drainase_beton, drainase_alami, wilayah_tergenang,
        drainase_beton_kondisi, drainase_alami_kondisi, wilayah_tergenang_kondisi,
        bak_sampah, tps3, sampah_lain, hidrant_apar, hidrant_apar_kondisi,
        lampu_jalan, lampu_jalan_kondisi, paud, tk, sd, smu, tpa, mda, smp, sekolah_lain,
        taman, sanggar, balai_gedung, lap_olah_raga, toko, ruko, pergudangan, pos_kamling, posyandu,
        taman_kondisi, sanggar_ket, balai_gedung_ket, lap_olah_raga_ket, ruko_ket, toko_ket,
        pos_kamling_ket, posyandu_ket, fasum_lain_ket, fasum_lain, fasos_lain
    ) VALUES (
        :idRumah, :kategori, :lokasi, :lat, :longi, :namaPerumahan, :namaDevelover, :tahunBangun,
        :alamat, :kecamatan, :desa, :serahTerima, :luasLahan, :jumlahKavling, :jumlahJiwa, :userid,
        :photo1, :photo2, :photo3, :photo4,
        :type36, :type45, :type54, :type48, :type38, :type_lain, :dusun,
        :masjid, :mushalla, :gareja, :sumur_gali, :sumur_bor, :pdam, :airlainya, :sungai, :danau,
        :limbah_septiktenk, :limbah_ipal, :limbah_lainnya, :aspal, :beton, :paving_blok, :tanah,
        :aspal_kondisi, :beton_kondisi, :paving_blok_kondisi, :tanah_kondisi,
        :drainase_beton, :drainase_alami, :wilayah_tergenang,
        :drainase_beton_kondisi, :drainase_alami_kondisi, :wilayah_tergenang_kondisi,
        :bak_sampah, :tps3, :sampah_lain, :hidrant_apar, :hidrant_apar_kondisi,
        :lampu_jalan, :lampu_jalan_kondisi, :paud, :tk, :sd, :smu, :tpa, :mda, :smp, :sekolah_lain,
        :taman, :sanggar, :balai_gedung, :lap_olah_raga, :toko, :ruko, :pergudangan, :pos_kamling, :posyandu,
        :taman_kondisi, :sanggar_ket, :balai_gedung_ket, :lap_olah_raga_ket, :ruko_ket, :toko_ket,
        :pos_kamling_ket, :posyandu_ket, :fasum_lain_ket, :fasum_lain, :fasos_lain
    )";

    $stmt = $pdo->prepare($sql);
    
    $params = [
        ':idRumah'                  => $_POST['idRumah'] ?? uniqid('KMR_'),
        ':kategori'                 => $_POST['kategori'] ?? 'komersil',
        ':lokasi'                   => $_POST['lokasi'] ?? '',
        ':lat'                      => $_POST['lat'] ?? '0',
        ':longi'                    => $_POST['longi'] ?? '0',
        ':namaPerumahan'            => $_POST['namaPerumahan'] ?? '',
        ':namaDevelover'            => $_POST['namaDevelover'] ?? '',
        ':tahunBangun'              => $_POST['tahunBangun'] ?? '',
        ':alamat'                   => $_POST['alamat'] ?? '',
        ':kecamatan'                => $_POST['kecamatan'] ?? '',
        ':desa'                     => $_POST['desa'] ?? '',
        ':serahTerima'              => $_POST['serahTerima'] ?? '',
        ':luasLahan'                => $_POST['luasLahan'] ?? '0',
        ':jumlahKavling'            => $_POST['jumlahKavling'] ?? '0',
        ':jumlahJiwa'               => $_POST['jumlahJiwa'] ?? '0',
        ':userid'                   => $_POST['userid'] ?? '1',
        ':photo1'                   => $p1,
        ':photo2'                   => $p2,
        ':photo3'                   => $p3,
        ':photo4'                   => $p4,
        ':type36'                   => $_POST['type36'] ?? '0',
        ':type45'                   => $_POST['type45'] ?? '0',
        ':type54'                   => $_POST['type54'] ?? '0',
        ':type48'                   => $_POST['type48'] ?? '0',
        ':type38'                   => $_POST['type38'] ?? '0',
        ':type_lain'                => $_POST['type_lain'] ?? '0',
        ':dusun'                    => $_POST['dusun'] ?? '',
        ':masjid'                   => $_POST['masjid'] ?? '0',
        ':mushalla'                 => $_POST['mushalla'] ?? '0',
        ':gareja'                   => $_POST['gareja'] ?? '0',
        ':sumur_gali'               => $_POST['sumur_gali'] ?? '0',
        ':sumur_bor'                => $_POST['sumur_bor'] ?? '0',
        ':pdam'                     => $_POST['pdam'] ?? '0',
        ':airlainya'                => $_POST['airlainya'] ?? '',
        ':sungai'                   => $_POST['sungai'] ?? '0',
        ':danau'                    => $_POST['danau'] ?? '0',
        ':limbah_septiktenk'        => $_POST['limbah_septiktenk'] ?? '0',
        ':limbah_ipal'              => $_POST['limbah_ipal'] ?? '0',
        ':limbah_lainnya'           => $_POST['limbah_lainnya'] ?? '',
        ':aspal'                    => $_POST['aspal'] ?? '0',
        ':beton'                    => $_POST['beton'] ?? '0',
        ':paving_blok'              => $_POST['paving_blok'] ?? '0',
        ':tanah'                    => $_POST['tanah'] ?? '0',
        ':aspal_kondisi'            => $_POST['aspal_kondisi'] ?? '',
        ':beton_kondisi'            => $_POST['beton_kondisi'] ?? '',
        ':paving_blok_kondisi'      => $_POST['paving_blok_kondisi'] ?? '',
        ':tanah_kondisi'            => $_POST['tanah_kondisi'] ?? '',
        ':drainase_beton'           => $_POST['drainase_beton'] ?? '0',
        ':drainase_alami'           => $_POST['drainase_alami'] ?? '0',
        ':wilayah_tergenang'        => $_POST['wilayah_tergenang'] ?? '0',
        ':drainase_beton_kondisi'   => $_POST['drainase_beton_kondisi'] ?? '',
        ':drainase_alami_kondisi'   => $_POST['drainase_alami_kondisi'] ?? '',
        ':wilayah_tergenang_kondisi'=> $_POST['wilayah_tergenang_kondisi'] ?? '',
        ':bak_sampah'               => $_POST['bak_sampah'] ?? '0',
        ':tps3'                     => $_POST['tps3'] ?? '0',
        ':sampah_lain'              => $_POST['sampah_lain'] ?? '',
        ':hidrant_apar'             => $_POST['hidrant_apar'] ?? '0',
        ':hidrant_apar_kondisi'     => $_POST['hidrant_apar_kondisi'] ?? '',
        ':lampu_jalan'              => $_POST['lampu_jalan'] ?? '0',
        ':lampu_jalan_kondisi'      => $_POST['lampu_jalan_kondisi'] ?? '',
        ':paud'                     => $_POST['paud'] ?? '0',
        ':tk'                       => $_POST['tk'] ?? '0',
        ':sd'                       => $_POST['sd'] ?? '0',
        ':smu'                      => $_POST['smu'] ?? '0',
        ':tpa'                      => $_POST['tpa'] ?? '0',
        ':mda'                      => $_POST['mda'] ?? '0',
        ':smp'                      => $_POST['smp'] ?? '0',
        ':sekolah_lain'             => $_POST['sekolah_lain'] ?? '',
        ':taman'                    => $_POST['taman'] ?? '0',
        ':sanggar'                  => $_POST['sanggar'] ?? '0',
        ':balai_gedung'             => $_POST['balai_gedung'] ?? '0',
        ':lap_olah_raga'            => $_POST['lap_olah_raga'] ?? '0',
        ':toko'                     => $_POST['toko'] ?? '0',
        ':ruko'                     => $_POST['ruko'] ?? '0',
        ':pergudangan'              => $_POST['pergudangan'] ?? '0',
        ':pos_kamling'              => $_POST['pos_kamling'] ?? '0',
        ':posyandu'                 => $_POST['posyandu'] ?? '0',
        ':taman_kondisi'            => $_POST['taman_kondisi'] ?? '',
        ':sanggar_ket'              => $_POST['sanggar_ket'] ?? '',
        ':balai_gedung_ket'         => $_POST['balai_gedung_ket'] ?? '',
        ':lap_olah_raga_ket'        => $_POST['lap_olah_raga_ket'] ?? '',
        ':ruko_ket'                 => $_POST['ruko_ket'] ?? '',
        ':toko_ket'                 => $_POST['toko_ket'] ?? '',
        ':pos_kamling_ket'          => $_POST['pos_kamling_ket'] ?? '',
        ':posyandu_ket'             => $_POST['posyandu_ket'] ?? '',
        ':fasum_lain_ket'           => $_POST['fasum_lain_ket'] ?? '',
        ':fasum_lain'               => $_POST['fasum_lain'] ?? '',
        ':fasos_lain'               => $_POST['fasos_lain'] ?? ''
    ];

    $stmt->execute($params);
    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), []);
}
