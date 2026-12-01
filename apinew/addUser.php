<?php
    include "koneksi.php";

    if($_POST['username'] && $_POST['password']) {
        
        $username = $_POST['username'];
        $password = $_POST['password'];

        $password = password_hash($password,PASSWORD_DEFAULT);

        $response = array();
  
        $sql = "INSERT INTO user (username,password) VALUES ('$username','$password')";
        $stmt = mysqli_query($conn,$sql);
        
        if($stmt){
            // if the script is executed successfully we are
            // passing data to our response object
            // with a success message.
            $response['status'] = 200;
            $response['message'] = "success";
        } else{
            // if we get any error we are passing error to our object.
            $response['status'] = 200;
            $response['message'] = "g";
        }
    } else{
        // this method is called when user
        // donot enter sufficient parameters.
        $response['status'] = 200;
        $response['message'] = "h";
    }
    // at last we are printing our response which we get.
    echo json_encode($response); 
    

?>

<!-- 
    include "koneksi.php";



    $json = json_decode(file_get_contents('php://input'),true);
    
    $username = $json['username'];
    $password = $json['password'];

    $response = array();

    

    if($json) {

        // $password = password_hash($password,PASSWORD_DEFAULT);


        $sql = "INSERT INTO user (username,password) VALUES ('$username','$password')";
        $stmt = mysqli_query($conn,$sql);
        
        if($stmt){
            $response['status'] = 200;
            $response['message'] = "success";
        
        } else{

            $response['status'] = 400 ;
            $response['message'] = "failed";
        }
    } else{

        $response['error'] = 400 ;
        $response['message'] = "input parameters";
    }

    echo json_encode($response,true); 
    
 -->

