<?php
    include "koneksi.php";
    header('Content-Type: application/json');
    $response = array();
    $userid = $_POST['userid'];

    $sql = "SELECT foto as nama FROM user where user_id='$userid'";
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