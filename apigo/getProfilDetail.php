<?php
    include "koneksi.php";
    header('Content-Type: application/json');
    $response = array();
    $userid = $_POST['userid'];
    $jenis = $_POST['jenis'];

    if($jenis=='total') {
        $sql = 
        "SELECT rumah.id,rumah.kategori,rumah.id_rumah,rumah.nik,rumah.nama,rumah.alamat,desa.nama_desa,kecamatan.nama_kecamatan,IF(status=1,'RLH','RTLH') AS status FROM rumah, desa,kecamatan where  desa.id_desa=rumah.id_desa AND  kecamatan.id_kec=rumah.id_kec AND user_id='$userid'
        UNION ALL 
        SELECT tradisional.id,tradisional.kategori,tradisional.id_rumah,tradisional.nik,tradisional.nama,tradisional.alamat,desa.nama_desa,kecamatan.nama_kecamatan, '' as status FROM tradisional, desa,kecamatan where  desa.id_desa=tradisional.id_desa AND  kecamatan.id_kec=tradisional.id_kec AND user_id='$userid'
         UNION ALL
         SELECT susun.id,susun.kategori,susun.id_rumah,'0' as nik,susun.nama_lembaga,susun.alamat,desa.nama_desa,kecamatan.nama_kecamatan, '' as status FROM susun, desa,kecamatan where  desa.id_desa=susun.id_desa AND  kecamatan.id_kec=susun.id_kec AND user_id='$userid'
         UNION ALL
         SELECT khusus.id,khusus.kategori,khusus.id_rumah,nik,khusus.nama,khusus.alamat,desa.nama_desa,kecamatan.nama_kecamatan, '' as status FROM khusus, desa,kecamatan where  desa.id_desa=khusus.id_desa AND  kecamatan.id_kec=khusus.id_kec AND user_id='$userid'
        UNION ALL
         SELECT komersil.id,komersil.kategori,komersil.id_rumah,'0' as nik,komersil.nama_perumahan,komersil.alamat,desa.nama_desa,kecamatan.nama_kecamatan, '' as status FROM komersil, desa,kecamatan where  desa.id_desa=komersil.id_desa AND  kecamatan.id_kec=komersil.id_kec AND user_id='$userid'

        ";
    } else if($jenis=='valid') {
        $sql = 
        "SELECT rumah.id,rumah.kategori,rumah.id_rumah,rumah.nik,rumah.nama,rumah.alamat,desa.nama_desa,kecamatan.nama_kecamatan, IF(status=1,'RLH','RTLH') AS status FROM rumah, desa,kecamatan where  desa.id_desa=rumah.id_desa AND  kecamatan.id_kec=rumah.id_kec AND user_id='$userid' AND verif=1
        UNION ALL 
        SELECT tradisional.id,tradisional.kategori,tradisional.id_rumah,tradisional.nik,tradisional.nama,tradisional.alamat,desa.nama_desa,kecamatan.nama_kecamatan, '' as status FROM tradisional, desa,kecamatan where  desa.id_desa=tradisional.id_desa AND  kecamatan.id_kec=tradisional.id_kec AND user_id='$userid' AND verif=1
        UNION ALL
        SELECT susun.id,susun.kategori,susun.id_rumah,'0' as nik,susun.nama_lembaga,susun.alamat,desa.nama_desa,kecamatan.nama_kecamatan,'' as status FROM susun, desa,kecamatan where  desa.id_desa=susun.id_desa AND  kecamatan.id_kec=susun.id_kec AND user_id='$userid' AND verif=1
         UNION ALL
         SELECT khusus.id,khusus.kategori,khusus.id_rumah,nik,khusus.nama,khusus.alamat,desa.nama_desa,kecamatan.nama_kecamatan,'' as status FROM khusus, desa,kecamatan where  desa.id_desa=khusus.id_desa AND  kecamatan.id_kec=khusus.id_kec AND user_id='$userid' AND verif=1
        UNION ALL
         SELECT komersil.id,komersil.kategori,komersil.id_rumah,'0' as nik,komersil.nama_perumahan,komersil.alamat,desa.nama_desa,kecamatan.nama_kecamatan,'' as status FROM komersil, desa,kecamatan where  desa.id_desa=komersil.id_desa AND  kecamatan.id_kec=komersil.id_kec AND user_id='$userid' AND verif=1
        ";
    } else if($jenis=='proses') {
        $sql = 
        "SELECT * FROM (
        SELECT rumah.id,rumah.kategori,rumah.id_rumah,rumah.nik,rumah.nama,rumah.alamat,desa.nama_desa,kecamatan.nama_kecamatan,litlang,lat,longi,IF(status=1,'RLH','RTLH') AS status FROM rumah, desa,kecamatan where  desa.id_desa=rumah.id_desa AND  kecamatan.id_kec=rumah.id_kec AND user_id='$userid' AND verif=0
        UNION ALL 
        SELECT tradisional.id,tradisional.kategori,tradisional.id_rumah,tradisional.nik,tradisional.nama,tradisional.alamat,desa.nama_desa,kecamatan.nama_kecamatan,litlang,lat,longi,'' as status FROM tradisional, desa,kecamatan where  desa.id_desa=tradisional.id_desa AND  kecamatan.id_kec=tradisional.id_kec AND user_id='$userid' AND verif=0
        UNION ALL
        SELECT susun.id,susun.kategori,susun.id_rumah,'0' as nik,susun.nama_lembaga,susun.alamat,desa.nama_desa,kecamatan.nama_kecamatan,litlang,lat,longi,'' as status FROM susun, desa,kecamatan where  desa.id_desa=susun.id_desa AND  kecamatan.id_kec=susun.id_kec AND user_id='$userid' AND verif=0
         UNION ALL
         SELECT khusus.id,khusus.kategori,khusus.id_rumah,nik,khusus.nama,khusus.alamat,desa.nama_desa,kecamatan.nama_kecamatan,litlang,lat,longi,'' as status FROM khusus, desa,kecamatan where  desa.id_desa=khusus.id_desa AND  kecamatan.id_kec=khusus.id_kec AND user_id='$userid' AND verif=0
        UNION ALL
         SELECT komersil.id,komersil.kategori,komersil.id_rumah,'0' as nik,komersil.nama_perumahan,komersil.alamat,desa.nama_desa,kecamatan.nama_kecamatan,litlang,lat,longi,'' as status FROM komersil, desa,kecamatan where  desa.id_desa=komersil.id_desa AND  kecamatan.id_kec=komersil.id_kec AND user_id='$userid' AND verif=0
        ) AS data order by id DESC";
    }


        $stmt = mysqli_query($conn,$sql);

        if(mysqli_num_rows($stmt)>0) {

            $response['data'] = array();
            while($data = mysqli_fetch_object($stmt)){

                array_push($response['data'],$data); 
    
            }

            $response['message'] = "sukses";

        } else {
            $response['message'] = "tidak ada data";
        }

        echo json_encode($response); 

    ?>