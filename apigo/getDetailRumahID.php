<?php
    include "koneksi.php";
    header('Content-Type: application/json');
    $response = array();
    $idrumah = $_POST['idrumah'];
    $kategori = $_POST['kategori'];
    if($kategori=='rumah umum')
    {
        $sql = "SELECT kategori,lat,longi,foto1,foto2,foto3,foto4,nama,nik,alamat,rt,rw,nama_desa,nama_kecamatan,imb,slf,jenis,kontruksi,hunian,luas,kondisi,letak_lahan,jumlah_kk,jumlah_jiwa,kepemilikan,IF(status=1,'RLH','RTLH') AS status FROM rumah,desa,kecamatan WHERE rumah.id_desa=desa.id_desa AND rumah.id_kec=kecamatan.id_kec AND id='$idrumah' ";
    } else if($kategori=='rumah tradisional') {
        $sql = "SELECT kategori,lat,longi,foto1,foto2,foto3,foto4,nama,nik,alamat,rt,rw,nama_desa,nama_kecamatan,no_cagar,tahun,jenis,kontruksi,keaslian,luas,kondisi,letak_lahan,jumlah_kk,jumlah_jiwa,kepemilikan, '' as status FROM tradisional,desa,kecamatan WHERE tradisional.id_desa=desa.id_desa AND tradisional.id_kec=kecamatan.id_kec AND id='$idrumah' ";
    } else if($kategori=='rumah susun') {
        $sql = "SELECT kategori,lat,longi,foto1,foto2,foto3,foto4,nama_lembaga as nama,alamat,rt,rw,nama_desa,nama_kecamatan,imb,slf,sumber_dana,tahun_bangun as tahun,biaya_pembangunan,serah_terima,program,jumlah_lantai,luas,jumlah_kamar,kapasitas'' as status FROM susun,desa,kecamatan WHERE susun.id_desa=desa.id_desa AND susun.id_kec=kecamatan.id_kec AND id='$idrumah' ";
    } else if($kategori=='rumah khusus') {
        $sql = "SELECT kategori,lat,longi,foto1,foto2,foto3,foto4,nama,alamat,nik,rt,rw,nama_desa,nama_kecamatan,sumber_dana,tahun_bangun as tahun,program,'' as status FROM khusus,desa,kecamatan WHERE khusus.id_desa=desa.id_desa AND khusus.id_kec=kecamatan.id_kec AND id='$idrumah' ";
    } else if($kategori=='rumah komersil') {
        $sql = "SELECT kategori,lat,longi,foto1,foto2,foto3,foto4,nama_perumahan as nama,alamat,nama_desa,nama_kecamatan,nama_develover,tahun_dibangaun as tahun,status_serah_terima as serah_terima,luas_lahan as luas,jumlah_kavling_keseluruhan,jumlah_rumah_keseluruhan,jumlah_jiwa FROM komersil,desa,kecamatan WHERE komersil.id_desa=desa.id_desa AND komersil.id_kec=kecamatan.id_kec AND id='$idrumah' ";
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