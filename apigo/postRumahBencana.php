<?php
        include "koneksi.php";
        header('Content-Type: application/json');
        define('UPLOAD_DIR', 'images/');
        date_default_timezone_set('Asia/Jakarta');
        $succes=false;
        $timestamp = time();
        $response = array();
        
        $uploadDir = "../apigis/images/";

        $tahunKejadian = $_POST['tahunKejadian'];
        $rencanaPemenuhan = $_POST['rencanaPemenuhan'];
        $jenisBencana = $_POST['jenisBencana'];
        $kondisiEkonomi = $_POST['kondisiEkonomi'];
        $tingkatKerusakan = $_POST['tingkatKerusakan'];
        $pelayananDiberikan = $_POST['pelayananDiberikan'];
        $statusLayanan = $_POST['statusLayanan'];
        $userid=$_POST['userid'];
        $tanggal = date("Y/m/d H:i:s");
        $idRumah = $_POST['idRumah'];
        $nik = $_POST['nik'];
        
        //tambahan untuk foto baru
        
        $photos = [];
        $nama_photo = [];
        $allPhotosUploaded = true;
        
        for ($i = 1; $i <= 4; $i++) {
            $fileKey = 'photo' . $i;
            if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] == 0) {
                $fileTmp  = $_FILES[$fileKey]['tmp_name'];
                $fileName = basename($_FILES[$fileKey]['name']);
                $target   = $uploadDir . time() . "_$fileName";
                
                if (move_uploaded_file($fileTmp, $target)) {
                    $photos[$fileKey] = $target;
                   
                } else {
                    $photos[$fileKey] = null; // gagal upload
                    $response['status'] = 400 ;
                    $response['message'] = "gagal";
                }
            } else {
                $response['status'] = 400 ;
                $response['message'] = "gagal";
                $photos[$fileKey] = null; // tidak ada file
            }
        }
        
        foreach ($photos as $key => $val) {
            if ($val === null) {
                $response['status'] = 400 ;
                $response['message'] = "gagal";
                $allPhotosUploaded = false;
                break;
            }
        }
        
        if ($allPhotosUploaded) {
            
            $photo1 = str_replace('../apigis/images/', '', $photos['photo1']);
            $photo2 = str_replace('../apigis/images/', '', $photos['photo2']);
            $photo3 = str_replace('../apigis/images/', '', $photos['photo3']);
            $photo4 = str_replace('../apigis/images/', '', $photos['photo4']);
            
            $sql = "INSERT INTO rumah_bencana (id_rumah,jenis_bencana,tahun_kejadian,kondisi_ekonomi,tingkat_kerusakan,pelayanan_diberikan,status_pelayanan,rencana_tahun_spm,photo_bencana1,photo_bencana2,photo_bencana3,photo_bencana4,user_id
        ) VALUES ('$idRumah','$jenisBencana','$tahunKejadian','$kondisiEkonomi','$tingkatKerusakan','$pelayananDiberikan','$statusLayanan','$rencanaPemenuhan','$photo1','$photo2','$photo3','$photo4','$userid')";
        $stmt = mysqli_query($conn,$sql);



             if($stmt){
    
                $sql2 = "UPDATE rumah SET terdampak_bencana='1' WHERE id='$idRumah'";
                $stmt2 = mysqli_query($conn,$sql2);
    
                if($stmt2){
                    $response['status'] = 200;
                    $response['message'] = "sukses";
                      
                
                }
    
    
            } else{
    
                $response['status'] = 400 ;
                $response['message'] = "gagal";
            }
            
           
            
        }
        
 echo json_encode($response); 
        
        
    

?>