<?php
        include "koneksi.php";
        header('Content-Type: application/json');
        define('UPLOAD_DIR', 'images/');
        $succes=false;
        date_default_timezone_set('Asia/Jakarta');
        $timestamp = time();
        $response = array();
        
        $uploadDir = "../apigis/images/";

        $idnya =0;
        $kategori = $_POST['kategori'];
        $lokasi = $_POST['lokasi'];
        $lat = $_POST['lat'];
        $longi = $_POST['longi'];
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $nik = $_POST['nik'];
        $alamat = $_POST['alamat'];
        $rt = $_POST['rt'];
        $rw = $_POST['rw'];
        $desa = $_POST['desa'];
        $kecamatan = $_POST['kecamatan'];
        $imb = $_POST['imb'];
        $slf = $_POST['slf'];
        $jenisRUmah = $_POST['jenisRUmah'];
        $jenisKontruksi = $_POST['jenisKontruksi'];
        $jenisHunian = $_POST['jenisHunian'];
        $perkiraanLuas = $_POST['perkiraanLuas'];
        $kondisiRumah = $_POST['kondisiRumah'];
        $letakLahan = $_POST['letakLahan'];
        $jumlahKK = $_POST['jumlahKK'];
        $jumlahJiwa = $_POST['jumlahJiwa'];
        $kepemilikan = $_POST['kepemilikan'];
        $atap = $_POST['atap'];
        $lantai = $_POST['lantai'];
        $dinding = $_POST['dinding'];
        $totalNilai = $_POST['totalNilai'];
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

        //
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
            "SELECT id FROM rumah ORDER BY id desc limit 1";
    
            $stmt = mysqli_query($conn,$sql);
    
            if(mysqli_num_rows($stmt)>0) {
                while($data = mysqli_fetch_array($stmt)){
                    $idnya =$data['id']+1;
                }
    
            } else {
                $idnya=1;
            }
            $idRumah = $idRumah.".".$idnya;
            
        
            
            if($jenis=='add') {
                $sql = "INSERT INTO rumah (kategori,id_rumah,litlang,foto1,foto2,foto3,foto4,nama,nik,alamat,rt,rw,id_desa,id_kec,imb,slf,jenis,kontruksi,hunian,luas,kondisi,letak_lahan,jumlah_kk,jumlah_jiwa,kepemilikan,hitung_atap,hitung_lantai,hitung_dinding,hitung_luas,hitung_sanitasi,hitung_airminun,total_nilai,status,verif,lat,longi,user_id,date_create,nilai_atap,nilai_lantai,nilai_dinding,kondisi_atap,kondisi_lantai,kondisi_dinding,pondasi,tiang,balok,nilai_pondasi,nilai_tiang,nilai_balok,nilai_letak_lahan,no_kk,catatan,dtks
                ) VALUES ('$kategori','$idRumah','$lokasi','$photo1','$photo2','$photo3','$photo4','$nama','$nik','$alamat','$rt','$rw','$desa','$kecamatan','$imb','$slf','$jenisRUmah','$jenisKontruksi','$jenisHunian','$perkiraanLuas','$kondisiRumah','$letakLahan','$jumlahKK','$jumlahJiwa','$kepemilikan','$atap','$lantai','$dinding','$luasBangunan','$sinitasi','$airMinum','$totalNilai','$status','0','$lat','$longi','$userid','$tanggal','$nilai_atap','$nilai_lantai','$nilai_dinding','$kondisi_atap','$kondisi_lantai','$kondisi_dinding','$pondasi','$tiang','$balok','$nilai_pondasi','$nilai_tiang','$nilai_balok','$nilai_letak_lahan','$no_kk','$catatan','$dtks')";
                $stmt = mysqli_query($conn,$sql);
            } else {
                $sql = "UPDATE rumah SET kategori='$kategori',id_rumah='$idRumah',litlang='$lokasi',foto1='$photo1',foto2='$photo2',
                foto3='$photo3',foto4='$photo4',nama='$nama',nik='$nik',alamat='$alamat',rt='$rt',rw='$rw',id_desa='$desa',id_kec='$kecamatan',
                imb='$imb',slf='$slf',jenis='$jenisRUmah',kontruksi='$jenisKontruksi',hunian='$jenisHunian',luas='$perkiraanLuas',
                kondisi='$kondisiRumah',letak_lahan='$letakLahan',jumlah_kk='$jumlahKK',jumlah_jiwa='$jumlahJiwa',kepemilikan='$kepemilikan',
                hitung_atap='$atap',hitung_lantai='$lantai',hitung_dinding='$dinding',hitung_luas='$luasBangunan',hitung_sanitasi='$sinitasi',
                hitung_airminun='$airMinum',total_nilai='$totalNilai',status='$status',verif='0',lat='$lat',longi='$longi',user_id='$userid',
                date_create='$tanggal',nilai_atap='$nilai_atap',nilai_lantai='$nilai_lantai',nilai_dinding='$nilai_dinding',kondisi_atap='$kondisi_atap',
                kondisi_lantai='$kondisi_lantai',kondisi_dinding='$kondisi_dinding',pondasi='$pondasi',tiang='$tiang',balok='$balok',nilai_pondasi='$nilai_pondasi',
                nilai_tiang='$nilai_tiang',nilai_balok='$nilai_balok',nilai_letak_lahan='$nilai_letak_lahan',no_kk='$no_kk',catatan='$catatan',dtks='$dtks'
                 WHERE id='$id'";
                $stmt = mysqli_query($conn,$sql);
            }

        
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