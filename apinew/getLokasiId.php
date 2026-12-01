<?php
    include "koneksi.php";

    $response = array();
    $id = $_POST['id'];
    $lokasi = $_POST['lokasi'];

    if($id==1) {
        $tabel = 'dapil';
    } else if($id==2) {
        $tabel = 'kecamatan';
    } else if($id==3) {
        $tabel = 'desa';
    } else if($id==4) {
        $tabel = 'tps';
    }

    $sql = "SELECT * from $tabel  WHERE parent='$lokasi' ";
        $stmt = mysqli_query($conn,$sql);

        if(mysqli_num_rows($stmt)>0) {

            $response['data'] = array();
            while($data = mysqli_fetch_array($stmt)){
                $result = array(
                    'id' => $data['0'],
                    'nama' => $data['1']
                ); 
                array_push($response['data'],$result); 
    
            }

            $response['message'] = "sukses";

        } else {
            $response['message'] = "tidak ada data";
        }

 



        echo json_encode($response); 

    ?>