<?php
        include "koneksi.php";
        header('Content-Type: application/json');
        define('UPLOAD_DIR', 'images/');
        date_default_timezone_set('Asia/Jakarta');
        $succes=false;

        $userid = $_POST['userid'];
        $foto = $_POST['foto'];



        $response = array();

        $sql = "UPDATE user SET foto='$foto' WHERE user_id='$userid'";
        $stmt = mysqli_query($conn,$sql);



         if($stmt){
            $response['status'] = 200;
            $response['message'] = "sukses";
            $succes=true;
            save_log($foto1);
        
        } else{

            $response['status'] = 400 ;
            $response['message'] = "gagal";
        }

        
       
        echo json_encode($response); 

    

?>