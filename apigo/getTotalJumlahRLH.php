<?php
    include "koneksi.php";
    header('Content-Type: application/json');
    $response = array();
    $userid = $_POST['userid'];

    $sql = "SELECT SUM(jumlah) as jumlah, 'Total RLH' AS nama FROM (
            SELECT COUNT(*) as jumlah,user_id FROM `rumah` where  verif=1 AND status=1
            UNION ALL
            SELECT COUNT(*) as jumlah,user_id FROM `tradisional` where verif=1 AND status=1) as RLH";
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