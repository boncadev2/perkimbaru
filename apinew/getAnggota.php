<?php
    include "koneksi.php";

    $response = array();
    $id = $_POST['id'];

    $sql = "SELECT * from user  WHERE user.leader='$id' ";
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