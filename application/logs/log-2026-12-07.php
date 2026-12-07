<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-12-07 11:46:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 11:49:22 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:49:22 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:49:25 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:49:25 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:49:27 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:49:27 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:50:08 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:50:08 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:50:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/admin/kawasankumuhpenanganan.php 22
ERROR - 2026-12-07 11:50:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/admin/kawasankumuhpenanganan.php 22
ERROR - 2026-12-07 11:50:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/admin/kawasankumuhpenanganan.php 22
ERROR - 2026-12-07 11:50:08 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'INT) as biaya ,
        (SELECT COUNT(*) FROM sanitasi s WHERE s.tahun_bangun=sa' at line 1 - Invalid query: SELECT sanitasi.id_sanitasi,nama_kecamatan,nama_desa,jenis_kegiatan,tahun_bangun,sumber_dana,CONVERT(biaya, INT) as biaya ,
        (SELECT COUNT(*) FROM sanitasi s WHERE s.tahun_bangun=sanitasi.tahun_bangun AND s.jenis_kegiatan=sanitasi.jenis_kegiatan) AS volume,
        (SELECT SUM(jumlah_jiwa) FROM sanitasi s WHERE s.tahun_bangun=sanitasi.tahun_bangun AND s.jenis_kegiatan=sanitasi.jenis_kegiatan) AS jumlah_pengguna
        FROM sanitasi,kecamatan,desa WHERE kecamatan.id_kec=sanitasi.id_kec AND desa.id_desa=sanitasi.id_desa  AND tahun_bangun='2016'
        GROUP BY sanitasi.id_kec,sanitasi.id_desa,jenis_kegiatan ORDER BY tahun_bangun ASC
ERROR - 2026-12-07 11:50:08 --> Severity: error --> Exception: Call to a member function result() on false /var/www/html/application/controllers/Permukiman.php 2164
ERROR - 2026-12-07 11:50:09 --> Severity: Warning --> Undefined array key "search" /var/www/html/application/models/RumahKomersilModel.php 9
ERROR - 2026-12-07 11:50:09 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/models/RumahKomersilModel.php 9
ERROR - 2026-12-07 11:50:09 --> Severity: Warning --> Undefined array key "order" /var/www/html/application/models/RumahKomersilModel.php 13
ERROR - 2026-12-07 11:50:09 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/models/RumahKomersilModel.php 13
ERROR - 2026-12-07 11:50:09 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/models/RumahKomersilModel.php 13
ERROR - 2026-12-07 11:50:09 --> Severity: Warning --> Undefined array key "order" /var/www/html/application/models/RumahKomersilModel.php 14
ERROR - 2026-12-07 11:50:09 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/models/RumahKomersilModel.php 14
ERROR - 2026-12-07 11:50:09 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/models/RumahKomersilModel.php 14
ERROR - 2026-12-07 11:50:10 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:50:10 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:50:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/admin/kawasankumuhpenanganan.php 22
ERROR - 2026-12-07 11:50:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/admin/kawasankumuhpenanganan.php 22
ERROR - 2026-12-07 11:50:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/admin/kawasankumuhpenanganan.php 22
ERROR - 2026-12-07 11:50:15 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'INT) as biaya ,
        (SELECT COUNT(*) FROM sanitasi s WHERE s.tahun_bangun=sa' at line 1 - Invalid query: SELECT sanitasi.id_sanitasi,nama_kecamatan,nama_desa,jenis_kegiatan,tahun_bangun,sumber_dana,CONVERT(biaya, INT) as biaya ,
        (SELECT COUNT(*) FROM sanitasi s WHERE s.tahun_bangun=sanitasi.tahun_bangun AND s.jenis_kegiatan=sanitasi.jenis_kegiatan) AS volume,
        (SELECT SUM(jumlah_jiwa) FROM sanitasi s WHERE s.tahun_bangun=sanitasi.tahun_bangun AND s.jenis_kegiatan=sanitasi.jenis_kegiatan) AS jumlah_pengguna
        FROM sanitasi,kecamatan,desa WHERE kecamatan.id_kec=sanitasi.id_kec AND desa.id_desa=sanitasi.id_desa  AND tahun_bangun='2016'
        GROUP BY sanitasi.id_kec,sanitasi.id_desa,jenis_kegiatan ORDER BY tahun_bangun ASC
ERROR - 2026-12-07 11:50:15 --> Severity: error --> Exception: Call to a member function result() on false /var/www/html/application/controllers/Permukiman.php 2164
ERROR - 2026-12-07 11:50:35 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:50:35 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:21 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:21 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:29 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:29 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:41 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:41 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:42 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:42 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:42 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:42 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:43 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:43 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:48 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:52:48 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:53:26 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:53:26 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:53:29 --> Severity: Warning --> Undefined property: CI_Loader::$menuModel /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 11:53:29 --> Severity: error --> Exception: Call to a member function getMenuByUser() on null /var/www/html/application/views/_partials/sidebar.php 308
ERROR - 2026-12-07 12:02:09 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:02:09 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:02:09 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:02:09 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:02:09 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:02:09 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:04:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 12:04:53 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:04:53 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:04:53 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:04:53 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:04:53 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:04:53 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 12:05:03 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:03 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:03 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:03 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:03 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:03 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:21 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:21 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:21 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:21 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:21 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:05:21 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 337
ERROR - 2026-12-07 12:07:27 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:27 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:27 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:27 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:27 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:27 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:38 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:38 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:38 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:38 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:38 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:07:38 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahTradisionalAdd.php 83
ERROR - 2026-12-07 12:13:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 12:13:10 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:10 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:10 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:10 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:10 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:10 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 12:13:46 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:46 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:46 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:46 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:46 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:13:46 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:14:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 12:14:12 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:14:12 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:14:12 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:14:12 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:14:12 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:14:12 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:15:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 12:15:49 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:15:49 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:15:49 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:15:49 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:15:49 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:15:49 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 12:16:10 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/jalan.php 553
ERROR - 2026-12-07 12:16:12 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 12:16:20 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 12:37:08 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 12:47:49 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/jalan.php 553
ERROR - 2026-12-07 12:47:51 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 12:47:54 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 12:47:54 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/jalan.php 553
ERROR - 2026-12-07 12:48:00 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/jalan.php 553
ERROR - 2026-12-07 12:48:01 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 12:48:27 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/jalan.php 553
ERROR - 2026-12-07 12:50:12 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/jalan.php 553
ERROR - 2026-12-07 12:50:23 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/jalan.php 553
ERROR - 2026-12-07 12:50:24 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 12:50:25 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/jalan.php 553
ERROR - 2026-12-07 12:51:12 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/desa_inventaris.php 752
ERROR - 2026-12-07 12:51:43 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/desa_inventaris.php 752
ERROR - 2026-12-07 12:56:08 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/desa_inventaris.php 752
ERROR - 2026-12-07 12:57:31 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/desa_inventaris.php 752
ERROR - 2026-12-07 13:03:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 13:03:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 13:16:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 13:17:14 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 13:17:20 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 13:35:38 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 13:35:56 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 13:36:17 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/desa_inventaris.php 752
ERROR - 2026-12-07 13:38:58 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/desa_inventaris.php 752
ERROR - 2026-12-07 13:39:01 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 13:39:35 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 13:39:39 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 13:39:41 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 558
ERROR - 2026-12-07 14:37:01 --> Query error: Incorrect DATETIME value: '' - Invalid query: 
            SELECT DISTINCT tahun FROM (
                SELECT YEAR(date_create) AS tahun FROM rumah WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
                UNION
                SELECT YEAR(date_create) AS tahun FROM tradisional WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
                UNION
                SELECT YEAR(date_create) AS tahun FROM susun WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
                UNION
                SELECT YEAR(date_create) AS tahun FROM khusus WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
                UNION
                SELECT YEAR(date_create) AS tahun FROM komersil WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
            ) AS t 
            WHERE tahun IS NOT NULL AND tahun >= 2024 
            ORDER BY tahun DESC
        
ERROR - 2026-12-07 14:37:01 --> Severity: error --> Exception: Call to a member function result() on false /var/www/html/application/models/VerifikasiModel.php 296
ERROR - 2026-12-07 16:15:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 16:22:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 16:23:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 16:24:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 16:24:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 16:25:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 16:25:26 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 561
ERROR - 2026-12-07 16:25:28 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/desa_inventaris.php 752
ERROR - 2026-12-07 16:27:44 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 561
ERROR - 2026-12-07 16:28:27 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:28:27 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:28:27 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:28:27 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:28:27 --> 404 Page Not Found: Assets/css
ERROR - 2026-12-07 16:28:37 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 561
ERROR - 2026-12-07 16:28:38 --> 404 Page Not Found: Assets/css
ERROR - 2026-12-07 16:28:38 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:28:38 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:28:38 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:28:38 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:41:24 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:41:24 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:41:24 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:41:24 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:41:25 --> 404 Page Not Found: Assets/css
ERROR - 2026-12-07 16:41:29 --> 404 Page Not Found: Assets/css
ERROR - 2026-12-07 16:41:29 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:41:29 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:41:29 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 16:41:29 --> 404 Page Not Found: Assets/js
ERROR - 2026-12-07 17:42:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 17:42:51 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:42:51 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:42:51 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:42:51 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:42:51 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:42:51 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:43:22 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:43:22 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:43:22 --> Severity: Warning --> Attempt to read property "id_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:43:22 --> Severity: Warning --> Undefined variable $rumah /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:43:22 --> Severity: Warning --> Trying to access array offset on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:43:22 --> Severity: Warning --> Attempt to read property "nama_desa" on null /var/www/html/application/views/admin/rumahUmumAdd.php 336
ERROR - 2026-12-07 17:43:26 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/drainase.php 562
ERROR - 2026-12-07 17:43:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2026-12-07 19:27:36 --> Severity: Warning --> Undefined variable $canDelete /var/www/html/application/views/admin/psu/desa_inventaris.php 753
