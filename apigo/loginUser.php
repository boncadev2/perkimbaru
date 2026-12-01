<?php
    include "koneksi.php";
    header('Content-Type: application/json');
    if($_POST['username'] && $_POST['password']) {
        
        $username = $_POST['username'];
        $password = $_POST['password'];

        $response = array();
     
        $sql_hash = "SELECT password FROM user WHERE username='$username'";
        $stmt = mysqli_query($conn,$sql_hash);
        
        while($data = mysqli_fetch_object($stmt)){
            $password_hash = $data->password;
        }
        
        if (password_verify($password, $password_hash)) {
            $sql_hash = "SELECT * FROM user WHERE username='$username'";
            $stmt = mysqli_query($conn,$sql_hash);
            
            while($data = mysqli_fetch_object($stmt)){
    
                $password_hash = $data->password;
                $response['data'] = array();
                array_push($response['data'],$data);   
        
            }
                
            $response['message'] = "sukses";
            
        } else {
            
            $response['message'] = "tidak ada data";
            
        }
            
    } else{
        // this method is called when user
        // donot enter sufficient parameters.
        $response['error'] = 0;
        $response['message'] = "Insufficient parameters";
    }
    // at last we are printing our response which we get.
    echo json_encode($response); 
    

?>