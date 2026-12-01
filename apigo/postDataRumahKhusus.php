<?php
        include "koneksi.php";
        header('Content-Type: application/json');
        define('UPLOAD_DIR', 'images/');
        $succes=false;


        $response = array();
        $uploadDir = "../apigis/images/";

        $kategori = $_POST['kategori'];
        $lokasi = $_POST['lokasi'];
        $lat = $_POST['lat'];
        $longi = $_POST['longi'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $rt = $_POST['rt'];
        $rw = $_POST['rw'];
        $desa = $_POST['desa'];
        $kecamatan = $_POST['kecamatan'];
        $nik = $_POST['nik'];
        $tahunBangun = $_POST['tahunBangun'];
        $sumberDana = $_POST['sumberDana'];
        $program = $_POST['program'];
        $foto1 = $_POST['photo1'];
        $foto2 = $_POST['photo2'];
        $foto3 = $_POST['photo3'];
        $foto4 = $_POST['photo4'];
        $userid=$_POST['userid'];
        $tanggal = date("Y/m/d H:i:s");
        $idRumah = $_POST['idRumah'];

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
            $jenis = $_POST['jenis'];
            $id = $_POST['id'];
    
        //cari id terakhir
            $sql = 
            "SELECT id FROM khusus ORDER BY id desc limit 1";
    
            $stmt = mysqli_query($conn,$sql);
    
            if(mysqli_num_rows($stmt)>0) {
                while($data = mysqli_fetch_array($stmt)){
                    $idnya =$data['id']+1;
                }
    
            } else {
                $idnya=1;
            }
            $idRumah = $idRumah.".".$idnya;    
            

            $sql = "INSERT INTO khusus (kategori,id_rumah,litlang,foto1,foto2,foto3,foto4,nama,alamat,rt,rw,id_desa,id_kec,nik,tahun_bangun,sumber_dana,program,verif,lat,longi,user_id,date_create
            ) VALUES ('$kategori','$idRumah','$lokasi','$photo1','$photo2','$photo3','$photo4','$nama','$alamat','$rt','$rw','$desa','$kecamatan','$nik','$tahunBangun','$sumberDana','$program','0','$lat','$longi','$userid','$tanggal')";
            $stmt = mysqli_query($conn,$sql);
    
    
    
            if($stmt){
                    $response['status'] = 200;
                    $response['message'] = "sukses";
                    save_log($response);
                } else {
                    $response['status'] = 400;
                    $response['message'] = "gagal";
                }
        } else {
            $response['status'] = 400;
            $response['message'] = "gagal";
        }


        echo json_encode($response); 


function save_log($text)
{
    //SAVE LOG
    $file = 'log.txt';
    $current = file_get_contents($file);
    $current .= $text;
    file_put_contents($file, $current);
    //<<<
}
    

?>