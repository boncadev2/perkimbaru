<?php
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'service'     => 'SIPKP PERKIM KABUPATEN KAMPAR - REST API',
    'status'      => 'ONLINE',
    'version'     => '2.0.0',
    'base_url'    => '/apinew/',
    'image_url'   => '/apigis/images/',
    'psu_image_url' => '/apinew/images/psu/',
    'modules'     => [
        'auth'       => ['loginUser.php', 'getPhotoProfil.php', 'setPhotoProfil.php'],
        'wilayah'    => ['getDataKec.php', 'getDataDesa.php', 'getCountDataKec.php', 'getCountDataDesa.php'],
        'psu'        => [
            'psu/list.php',
            'psu/create.php',
            'psu/detail.php',
            'psu/delete.php',
            'psu/sarana_list.php',
            'psu/sarana_create.php',
            'psu/sarana_delete.php',
            'psu/kecamatan.php',
            'psu/desa.php',
            'psu/upload_foto.php',
            'psu/sync.php'
        ],
        'perumahan'  => [
            'getRumah.php',
            'getDataRumahAll.php',
            'getDetailRumahID.php',
            'getMarker.php',
            'getLitLng.php',
            'postDataRumahUmum.php',
            'postDataRumahTradisional.php',
            'postDataRumahSusun.php',
            'postDataRumahKhusus.php',
            'postDataRumahKomersil.php',
            'postRumahBencana.php'
        ],
        'statistik'  => [
            'getTotalJumlah.php',
            'getTotalJumlahUmum.php',
            'getTotalJumlahKhusus.php',
            'getTotalJumlahTradisional.php',
            'getTotalJumlahSusun.php',
            'getTotalJumlahRLH.php',
            'getTotalJumlahRTLH.php',
            'getTotalJumlahKomersil.php',
            'getTotalJumlahBencana.php',
            'getProfilInputTotal.php',
            'getProfilInputValid.php',
            'getProfilInputProses.php'
        ]
    ]
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
