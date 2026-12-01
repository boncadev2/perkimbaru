<?php 
        $dbname = 'sipz1328_gis';
        $dbuser = 'root';
        $dbpass = 'Ghaisan2019';
        $dbhost = 'localhost';

        $conn =mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
        if (mysqli_connect_errno()){
                echo "Koneksi database gagal : " . mysqli_connect_error();
        }
?>
