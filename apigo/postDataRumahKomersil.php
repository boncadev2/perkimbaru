<?php
        include "koneksi.php";
        header('Content-Type: application/json');
        define('UPLOAD_DIR', 'images/');
        date_default_timezone_set('Asia/Jakarta');
        $succes=false;

        $uploadDir = "../apigis/images/";
        $response = array();

        $kategori = $_POST['kategori'];
        $lokasi = $_POST['lokasi'];
        $lat = $_POST['lat'];
        $longi = $_POST['longi'];
        $namaPerumahan = $_POST['namaPerumahan'];
        $namaDevelover = $_POST['namaDevelover'];
        $tahunBangun = $_POST['tahunBangun']==null?0:$_POST['tahunBangun'];
        $alamat = $_POST['alamat'];
        $desa = $_POST['desa'];
        $kecamatan = $_POST['kecamatan'];
        $serahTerima = $_POST['serahTerima'];
        $luasLahan = $_POST['luasLahan']==null?0:$_POST['luasLahan'];
        $jumlahKavling = $_POST['jumlahKavling']==null?0:$_POST['jumlahKavling'];

        //tambahan
        $type36 = $_POST['type36'];
        $type45 = $_POST['type45'];
        $type54 = $_POST['type54'];
        $type48 = $_POST['type48'];
        $type38 = $_POST['type38'];
        $edttype_lain = $_POST['edttype_lain'];

        $rumahSeluruh = $type36+$type45+$type54+$type48+$type38+$edttype_lain;
        
     
        $jumlahJiwa = $_POST['jumlahJiwa']==null?0:$_POST['jumlahJiwa'];


        $foto1 = $_POST['photo1'];
        $foto2 = $_POST['photo2'];
        $foto3 = $_POST['photo3'];
        $foto4 = $_POST['photo4'];
        $foto5 = $_POST['photo5'];
        $foto6 = $_POST['photo6'];
        $foto7 = $_POST['photo7'];
        $foto8 = $_POST['photo8'];


        $userid=$_POST['userid'];
        $tanggal = date("Y/m/d H:i:s");
        $idRumah = $_POST['idRumah'];

        $type36 = $_POST['type36']==null?0:$_POST['type36'];
        $type45 = $_POST['type45']==null?0:$_POST['type45'];
        $type54= $_POST['type54']==null?0:$_POST['type54'];
        $type48= $_POST['type48']==null?0:$_POST['type48'];
        $type38= $_POST['type38']==null?0:$_POST['type38'];
        $type_lain= $_POST['type_lain']==null?0:$_POST['type_lain'];
        $dusun= $_POST['dusun']==null?0:$_POST['dusun'];
        $masjid= $_POST['masjid']==null?0:$_POST['masjid'];
        $mushalla= $_POST['mushalla']==null?0:$_POST['mushalla'];
        $gareja= $_POST['gareja']==null?0:$_POST['gareja'];
        $sumur_gali= $_POST['sumur_gali']==null?0:$_POST['sumur_gali'];
        $sumur_bor= $_POST['sumur_bor']==null?0:$_POST['sumur_bor'];
        $pdam= $_POST['pdam']==null?0:$_POST['pdam'];
        $airlainya= $_POST['airlainya']==null?0:$_POST['airlainya'];
        $sungai= $_POST['sungai']==null?0:$_POST['sungai'];
        $danau= $_POST['danau']==null?0:$_POST['danau'];
        $limbah_septiktenk= $_POST['limbah_septiktenk']==null?0:$_POST['limbah_septiktenk'];
        $limbah_ipal= $_POST['limbah_ipal']==null?0:$_POST['limbah_ipal'];
        $limbah_lainnya= $_POST['limbah_lainnya']==null?0:$_POST['limbah_lainnya'];
        $aspal= $_POST['aspal']==null?0:$_POST['aspal'];
        $beton= $_POST['beton']==null?0:$_POST['beton'];
        $paving_blok= $_POST['paving_blok']==null?0:$_POST['paving_blok'];
        $tanah= $_POST['tanah']==null?0:$_POST['tanah'];
        $aspal_kondisi= $_POST['aspal_kondisi'];
        $beton_kondisi= $_POST['beton_kondisi'];
        $paving_blok_kondisi= $_POST['paving_blok_kondisi'];
        $tanah_kondisi= $_POST['tanah_kondisi'];
        $drainase_beton= $_POST['drainase_beton']==null?0:$_POST['drainase_beton'];
        $drainase_alami= $_POST['drainase_alami']==null?0:$_POST['drainase_alami'];
        $wilayah_tergenang= $_POST['wilayah_tergenang']==null?0:$_POST['wilayah_tergenang'];
        $drainase_beton_kondisi= $_POST['drainase_beton_kondisi'];
        $drainase_alami_kondisi= $_POST['drainase_alami_kondisi'];
        $wilayah_tergenang_kondisi= $_POST['wilayah_tergenang_kondisi'];
        $bak_sampah= $_POST['bak_sampah']==null?0:$_POST['bak_sampah'];
        $tps3= $_POST['tps3']==null?0:$_POST['tps3'];
        $sampah_lain= $_POST['sampah_lain']==null?0:$_POST['sampah_lain'];
        $hidrant_apar= $_POST['hidrant_apar']==null?0:$_POST['hidrant_apar'];
        $hidrant_apar_kondisi= $_POST['hidrant_apar_kondisi'];
        $lampu_jalan= $_POST['lampu_jalan']==null?0:$_POST['lampu_jalan'];
        $lampu_jalan_kondisi= $_POST['lampu_jalan_kondisi'];
        $paud= $_POST['paud']==null?0:$_POST['paud'];
        $tk= $_POST['tk']==null?0:$_POST['tk'];
        $sd= $_POST['sd']==null?0:$_POST['sd'];
        $smu= $_POST['smu']==null?0:$_POST['smu'];
        $tpa= $_POST['tpa']==null?0:$_POST['tpa'];
        $mda= $_POST['mda']==null?0:$_POST['mda'];
        $smp= $_POST['smp']==null?0:$_POST['smp'];
        $sekolah_lain= $_POST['sekolah_lain']==null?0:$_POST['sekolah_lain'];
        $taman= $_POST['taman']==null?0:$_POST['taman'];
        $sanggar= $_POST['sanggar']==null?0:$_POST['sanggar'];
        $balai_gedung= $_POST['balai_gedung']==null?0:$_POST['balai_gedung'];
        $lap_olah_raga= $_POST['lap_olah_raga']==null?0:$_POST['lap_olah_raga'];
        $toko= $_POST['toko']==null?0:$_POST['toko'];
        $ruko= $_POST['ruko']==null?0:$_POST['ruko'];
        $pergudangan= $_POST['pergudangan']==null?0:$_POST['pergudangan'];
        $pos_kamling= $_POST['pos_kamling']==null?0:$_POST['pos_kamling'];
        $posyandu= $_POST['posyandu']==null?0:$_POST['posyandu'];
        $taman_kondisi= $_POST['taman_kondisi'];
        $sanggar_ket= $_POST['sanggar_ket'];
        $balai_gedung_ket= $_POST['balai_gedung_ket'];
        $lap_olah_raga_ket= $_POST['lap_olah_raga_ket'];
        $ruko_ket= $_POST['ruko_ket'];
        $toko_ket= $_POST['toko_ket'];
        $pos_kamling_ket= $_POST['pos_kamling_ket'];
        $posyandu_ket= $_POST['posyandu_ket'];
        $fasum_lain_ket= $_POST['fasum_lain_ket'];
        $fasum_lain= $_POST['fasum_lain']==null?0:$_POST['fasum_lain'];
        $fasos_lain= $_POST['fasos_lain']==null?0:$_POST['fasos_lain'];
        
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
            "SELECT id FROM komersil ORDER BY id desc limit 1";
    
            $stmt = mysqli_query($conn,$sql);
    
            if(mysqli_num_rows($stmt)>0) {
                while($data = mysqli_fetch_array($stmt)){
                    $idnya =$data['id']+1;
                }
    
            } else {
                $idnya=1;
            }
            $idRumah = $idRumah.".".$idnya;   


            $sql = "INSERT INTO komersil (kategori,id_rumah,litlang,foto1,foto2,foto3,foto4,nama_perumahan,nama_develover,alamat,tahun_dibangaun,id_desa,id_kec,status_serah_terima,luas_lahan,jumlah_kavling_keseluruhan,jumlah_rumah_keseluruhan,jumlah_jiwa,verif,lat,longi,user_id,date_create, type36, type45, type54, type48, type38, type_lain, dusun, masjid, mushalla, gareja, sumur_gali, sumur_bor, pdam, airlainya, sungai, danau, limbah_septiktenk, limbah_ipal, limbah_lainnya, aspal, beton, paving_blok, tanah, aspal_kondisi, beton_kondisi, paving_blok_kondisi, tanah_kondisi, drainase_beton, drainase_alami, wilayah_tergenang, drainase_beton_kondisi, drainase_alami_kondisi, wilayah_tergenang_kondisi, bak_sampah, tps3, sampah_lain, hidrant_apar, hidrant_apar_kondisi, lampu_jalan, lampu_jalan_kondisi, paud, tk, sd, smu, tpa, mda, smp, sekolah_lain, taman, sanggar, balai_gedung, lap_olah_raga, toko, ruko, pergudangan, pos_kamling, posyandu, taman_kondisi, sanggar_ket, balai_gedung_ket, lap_olah_raga_ket, ruko_ket, toko_ket, pos_kamling_ket, posyandu_ket, fasum_lain_ket, fasum_lain, fasos_lain
            ) VALUES ('$kategori','$idRumah','$lokasi','$photo1','$photo2','$photo3','$photo4','$namaPerumahan','$namaDevelover','$alamat','$tahunBangun','$desa','$kecamatan','$serahTerima','$luasLahan ','$jumlahKavling','$rumahSeluruh','$jumlahJiwa','0','$lat','$longi','$userid','$tanggal','$type36', '$type45', '$type54', '$type48', '$type38', '$type_lain', '$dusun', '$masjid', '$mushalla', '$gareja', '$sumur_gali', '$sumur_bor', '$pdam', '$airlainya', '$sungai', '$danau', '$limbah_septiktenk', '$limbah_ipal', '$limbah_lainnya', '$aspal', '$beton', '$paving_blok', '$tanah', '$aspal_kondisi', '$beton_kondisi', '$paving_blok_kondisi', '$tanah_kondisi', '$drainase_beton', '$drainase_alami', '$wilayah_tergenang', '$drainase_beton_kondisi', '$drainase_alami_kondisi', '$wilayah_tergenang_kondisi', '$bak_sampah', '$tps3', '$sampah_lain', '$hidrant_apar', '$hidrant_apar_kondisi', '$lampu_jalan', '$lampu_jalan_kondisi', '$paud', '$tk', '$sd', '$smu', '$tpa', '$mda', '$smp', '$sekolah_lain', '$taman', '$sanggar', '$balai_gedung', '$lap_olah_raga', '$toko', '$ruko', '$pergudangan', '$pos_kamling', '$posyandu', '$taman_kondisi', '$sanggar_ket', '$balai_gedung_ket', '$lap_olah_raga_ket', '$ruko_ket', '$toko_ket', '$pos_kamling_ket', '$posyandu_ket', '$fasum_lain_ket', '$fasum_lain', '$fasos_lain')";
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