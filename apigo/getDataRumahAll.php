<?php
    include "koneksi.php";
    header('Content-Type: application/json');
    $response = array();
    $jenis = $_POST['jenis'];

    if($jenis=='rlh') {
        $sql = 
        "SELECT rumah.id,rumah.kategori,rumah.id_rumah,rumah.nik,rumah.nama,rumah.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM rumah, desa,kecamatan where  desa.id_desa=rumah.id_desa AND  kecamatan.id_kec=rumah.id_kec AND status=1 AND verif=1
        UNION ALL 
        SELECT tradisional.id,tradisional.kategori,tradisional.id_rumah,tradisional.nik,tradisional.nama,tradisional.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM tradisional, desa,kecamatan where  desa.id_desa=tradisional.id_desa AND  kecamatan.id_kec=tradisional.id_kec AND status=1 AND verif=1
        ";
    } else if($jenis=='rtlh') {
        $sql = 
        "SELECT rumah.id,rumah.kategori,rumah.id_rumah,rumah.nik,rumah.nama,rumah.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM rumah, desa,kecamatan where  desa.id_desa=rumah.id_desa AND  kecamatan.id_kec=rumah.id_kec AND status=0 AND verif=1
        UNION ALL 
        SELECT tradisional.id,tradisional.kategori,tradisional.id_rumah,tradisional.nik,tradisional.nama,tradisional.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM tradisional, desa,kecamatan where  desa.id_desa=tradisional.id_desa AND  kecamatan.id_kec=tradisional.id_kec AND status=0 AND verif=1
        ";
    } else if($jenis=='umum') {
        $sql = 
        "SELECT rumah.id,rumah.kategori,rumah.id_rumah,rumah.nik,rumah.nama,rumah.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM rumah, desa,kecamatan where  desa.id_desa=rumah.id_desa AND  kecamatan.id_kec=rumah.id_kec  AND verif=1 ";
    } else if($jenis=='tradisional') {
        $sql = 
        "SELECT tradisional.id,tradisional.kategori,tradisional.id_rumah,tradisional.nik,tradisional.nama,tradisional.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM tradisional, desa,kecamatan where  desa.id_desa=tradisional.id_desa AND  kecamatan.id_kec=tradisional.id_kec  AND verif=1";
    
    } else if($jenis=='susun') {
        $sql = 
        "SELECT susun.id, susun.kategori,susun.id_rumah,'-'AS nik,susun.nama_lembaga AS nama,susun.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM susun, desa,kecamatan where  desa.id_desa=susun.id_desa AND  kecamatan.id_kec=susun.id_kec  AND verif=1";
    } else if($jenis=='khusus') {
        $sql = 
        "SELECT khusus.id,khusus.kategori,khusus.id_rumah,nik,khusus.nama,khusus.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM khusus, desa,kecamatan where  desa.id_desa=khusus.id_desa AND  kecamatan.id_kec=khusus.id_kec  AND verif=1";
    } else if($jenis=='komersil') {
        $sql = 
        "SELECT komersil.id,komersil.kategori,komersil.id_rumah,'-'AS nik,komersil.nama_perumahan AS nama,komersil.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM komersil, desa,kecamatan where  desa.id_desa=komersil.id_desa AND  kecamatan.id_kec=komersil.id_kec  AND verif=1";
    } else if($jenis=='terdampakBencana') {
        $sql = 
        "SELECT r.id,r.kategori,r.id_rumah,nik,r.nama,r.alamat,desa.nama_desa,kecamatan.nama_kecamatan FROM rumah r  join rumah_bencana on (rumah_bencana.id_rumah=r.id), desa,kecamatan  where  desa.id_desa=r.id_desa AND  kecamatan.id_kec=r.id_kec  AND verif=1";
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