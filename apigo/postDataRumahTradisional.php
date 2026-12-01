<?php
        include "koneksi.php";
        header('Content-Type: application/json');
        define('UPLOAD_DIR', 'images/');
        $succes=false;
        
        $uploadDir = "../apigis/images/";

        $kategori = $_POST['kategori'];
        $lokasi = $_POST['lokasi'];
        $lat = $_POST['lat'];
        $longi = $_POST['longi'];
        $nama = $_POST['nama'];
        $nik = $_POST['nik'];
        $alamat = $_POST['alamat'];
        $rt = $_POST['rt'];
        $rw = $_POST['rw'];
        $desa = $_POST['desa'];
        $kecamatan = $_POST['kecamatan'];
        $noCagar = $_POST['noCagar'];
        $tahun = $_POST['tahun'];
        $jenisRUmah = $_POST['jenisRUmah'];
        $jenisKontruksi = $_POST['jenisKontruksi'];
        $keaslian = $_POST['keaslian'];
        $perkiraanLuas = $_POST['perkiraanLuas'];
        $kondisiRumah = $_POST['kondisiRumah'];
        $letakLahan = $_POST['letakLahan'];
        $jumlahKK = $_POST['jumlahKK'];
        $jumlahJiwa = $_POST['jumlahJiwa'];
        $kepemilikan = $_POST['kepemilikan'];
        $atap = $_POST['atap'];
        $lantai = $_POST['lantai'];
        $dinding = $_POST['dinding'];
        $nilaiAladin = $_POST['nilaiAladin'];
        $luasBangunan = $_POST['luasBangunan'];
        $sinitasi = $_POST['sinitasi'];
        $airMinum = $_POST['airMinum'];
        $status = $_POST['status'];
        $foto1 = $_POST['photo1'];
        $foto2 = $_POST['photo2'];
        $foto3 = $_POST['photo3'];
        $foto4 = $_POST['photo4'];
        $userid=$_POST['userid'];
        $tanggal = date("Y/m/d H:i:s");
        $idRumah = $_POST['idRumah'];

        $nilai_atap = $_POST['nilai_atap'];
        $nilai_lantai = $_POST['nilai_lantai'];
        $nilai_dinding = $_POST['nilai_dinding'];
        $kondisi_atap = $_POST['kondisi_atap'];
        $kondisi_lantai = $_POST['kondisi_lantai'];
        $kondisi_dinding = $_POST['kondisi_dinding'];
        $pondasi = $_POST['pondasi'];
        $tiang = $_POST['tiang'];
        $balok = $_POST['balok'];
        $nilai_pondasi = $_POST['nilai_pondasi'];
        $nilai_tiang = $_POST['nilai_tiang'];
        $nilai_balok = $_POST['nilai_balok'];
        $nilai_letak_lahan = $_POST['nilai_letak_lahan'];
    
    
        $no_kk = $_POST['no_kk'];
        $catatan = $_POST['catatan'];
        $dtks = $_POST['dtks'];
        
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
            "SELECT id FROM tradisional ORDER BY id desc limit 1";
    
            $stmt = mysqli_query($conn,$sql);
    
                if(mysqli_num_rows($stmt)>0) {
                    while($data = mysqli_fetch_array($stmt)){
                        $idnya =$data['id']+1;
                    }
        
                } else {
                    $idnya=1;
                }


            $idRumah = $idRumah.".".$idnya;        

            $response = array();
            
        $sql = "INSERT INTO tradisional (kategori,id_rumah,litlang,foto1,foto2,foto3,foto4,nama,nik,alamat,rt,rw,id_desa,id_kec,no_cagar,tahun,jenis,kontruksi,keaslian,luas,kondisi,letak_lahan,jumlah_kk,jumlah_jiwa,kepemilikan,hitung_atap,hitung_lantai,hitung_dinding,hitung_luas,hitung_sanitasi,hitung_airminun,total_nilai,status,verif,lat,longi,user_id,date_create,nilai_atap,nilai_lantai,nilai_dinding,kondisi_atap,kondisi_lantai,kondisi_dinding,pondasi,tiang,balok,nilai_pondasi,nilai_tiang,nilai_balok,nilai_letak_lahan,no_kk,catatan,dtks
        ) VALUES ('$kategori','$idRumah','$lokasi','$photo1','$photo2','$photo3','$photo4','$nama','$nik','$alamat','$rt','$rw','$desa','$kecamatan','$noCagar','$tahun','$jenisRUmah','$jenisKontruksi','$keaslian','$perkiraanLuas','$kondisiRumah','$letakLahan','$jumlahKK','$jumlahJiwa','$kepemilikan','$atap','$lantai','$dinding','$luasBangunan','$sinitasi','$airMinum','$nilaiAladin','$status','0','$lat','$longi','$userid','$tanggal','$nilai_atap','$nilai_lantai','$nilai_dinding','$kondisi_atap','$kondisi_lantai','$kondisi_dinding','$pondasi','$tiang','$balok','$nilai_pondasi','$nilai_tiang','$nilai_balok','$nilai_letak_lahan','$no_kk','$catatan','$dtks')";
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