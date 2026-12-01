<?php
    include "koneksi.php";
    header('Content-Type: application/json');
    $response = array();
    $userid = $_POST['userid'];

    $sql = "SELECT SUM(jumlah) as jumlah, 'jumlah input' AS nama FROM (
            SELECT COUNT(*) as jumlah,user_id FROM `rumah` where user_id='$userid' AND verif=0
            UNION ALL
            SELECT COUNT(*) as jumlah,user_id FROM `tradisional` where user_id='$userid' AND verif=0
            UNION ALL
            SELECT COUNT(*) as jumlah,user_id FROM `susun` where user_id='$userid' AND verif=0
            UNION ALL
            SELECT COUNT(*) as jumlah,user_id FROM `khusus` where user_id='$userid' AND verif=0
            UNION ALL
            SELECT COUNT(*) as jumlah,user_id FROM `komersil` where user_id='$userid' AND verif=0) as totalinput";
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