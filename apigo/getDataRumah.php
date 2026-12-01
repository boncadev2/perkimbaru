<?php
    include "koneksi.php";
    header('Content-Type: application/json');
    $response = array();
    $idrumah = $_POST['idrumah'];
    $kategori = $_POST['kategori'];

    $sql = "SELECT rumah.*,nama_kecamatan,nama_desa FROM `rumah`,kecamatan,desa WHERE kecamatan.id_kec=rumah.id_kec AND desa.id_desa=rumah.id_desa and id='$idrumah' AND kategori='$kategori' ";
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