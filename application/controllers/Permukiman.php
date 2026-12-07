<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class Permukiman extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('permukimanModel');
       $this->load->model('menuModel');

    }


    public function getWilayah()
    {

        $result = $this->permukimanModel->getWilayahAll();
        if($result) {
            $response = array(
                'success'     => true,
                'data'        => $result
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);
    }

    public function getWilayahid()
    {
        $id = $this->input->post('id');
        $result = $this->permukimanModel->getWilayahid($id);
        if($result) {
            $response = array(
                'success'     => true,
                'data'        => $result
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);
    }

    public function getWilayahidDetail()
    {
        $id = $this->input->post('id');
        $result = $this->permukimanModel->getWilayahidDetail($id);
        if($result) {
            $response = array(
                'success'     => true,
                'data'        => $result
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);
    }


    //kawasan kumuh perencanaan


    public function perencanaan()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/kawasankumuhperencanaan',$data);
		$this->load->view('_partials/footer');

	}
    public function getperencanaan()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->permukimanModel->getperencanaan($postData, !$this->session->userdata('isLogin'));
        echo json_encode($response);	
	}

    public function getperencanaandetail()
    {
        // POST data
        $postData = $this->input->post();
        $id = $this->input->post('id');
        // Get data
        $response = $this->permukimanModel->getperencanaandetail($postData,$id);
        echo json_encode($response);	
	}
 
    public function getkawasankumuhdetail()
	{
        $id = $this->uri->segment(3);
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->getkawasankumuhdetail($id)->result();
		$data['id'] = $id;
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
       
        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/kawasankumuhperencanaandetail',$data);
            $this->load->view('_partials/footer');

        } else {
            $data['rumah'] = $this->permukimanModel->getkawasankumuhdetailkosong($id)->result();
            $data['id'] = $id;
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/kawasankumuhperencanaandetailkosong',$data);
            $this->load->view('_partials/footer');
        }



	}

    public function addPerencanaanProfil()
	{
		
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/kawasankumuhperencanaanprofiladd',$data);
		$this->load->view('_partials/footer');

	}

    public function addPerencanaan()
	{
		
        $id = $this->uri->segment(3);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->getkawasankumuhdetailkosong($id)->result();
         $data['menus'] = $this->menuModel->getMenuByUser($userId);
    
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/kawasankumuhperencanaanadd',$data);
		$this->load->view('_partials/footer');

	}

    public function simpanPerencanaan()
    
    {


        $id_kawasan     = $this->input->post('id_kawasan');
        
        $lat     = $this->input->post('lat');
        $longi     = $this->input->post('longi');
        $litlang =  $lat.",".$longi;


        
        
        //rumus ketidakteraturanbanungan
        
        $ketidakteraturanbanungan = $this->input->post('bangunan_tidak_teratur');
        $jumlahbangunan = $this->input->post('jumlah_bangunan');
        
        $prosenketidakberaturan = ($ketidakteraturanbanungan/$jumlahbangunan)*100;
        
        if ($jumlahbangunan == 0) {
            $nilaiketidakberaturan = "";
        } elseif ($prosenketidakberaturan >= 24.995 && $prosenketidakberaturan < 50.995) {
            $nilaiketidakberaturan = 1;
        } elseif ($prosenketidakberaturan >= 50.995 && $prosenketidakberaturan < 75.995) {
            $nilaiketidakberaturan = 3;
        } elseif ($prosenketidakberaturan >= 75.995) {
            $nilaiketidakberaturan = 5;
        } else {
            $nilaiketidakberaturan = 0;
        }
        
        
        //rumus kepadatan bangunan
        
        $luas = $this->input->post('luas');
        $kepadatanbangunan = $this->input->post('kepadatan_bangunan');
        
        $prosenkepadatanbangunan = ($kepadatanbangunan/$luas)*100;
        
        if ($luas == 0) {
            $nilaikepadatanbangunan = "";
        } elseif ($prosenkepadatanbangunan >= 24.995 && $prosenkepadatanbangunan < 50.995) {
            $nilaikepadatanbangunan = 1;
        } elseif ($prosenkepadatanbangunan >= 50.995 && $prosenkepadatanbangunan < 75.995) {
            $nilaikepadatanbangunan = 3;
        } elseif ($prosenkepadatanbangunan >= 75.995) {
            $nilaikepadatanbangunan = 5;
        } else {
            $nilaikepadatanbangunan = 0;
        }
        
        
       
        //rumus kesesuain bangunan
        
        $luas = $this->input->post('luas');
        $ketidaksesuaianbangunan =  $this->input->post('bangunan_tidak_sesuai_teknik');
        
        $prosenketidaksesuaianbangunan = ($ketidaksesuaianbangunan/$jumlahbangunan)*100;
        
        if ($luas == 0) {
            $nilaiketidaksesuaianbangunan = "";
        } elseif ($prosenketidaksesuaianbangunan >= 24.995 && $prosenketidaksesuaianbangunan < 50.995) {
            $nilaiketidaksesuaianbangunan = 1;
        } elseif ($prosenketidaksesuaianbangunan >= 50.995 && $prosenketidaksesuaianbangunan < 75.995) {
            $nilaiketidaksesuaianbangunan = 3;
        } elseif ($prosenketidaksesuaianbangunan >= 75.995) {
            $nilaiketidaksesuaianbangunan = 5;
        } else {
            $nilaiketidaksesuaianbangunan = 0;
        }
        
        
        $tingkatkumuh = 2;
        
        
        
        
        // BATAS AMBANG NILAI TINGKAT KEKUMUHAN
        // 60 - 80 : KUMUH BERAT
        // 38 - 59 : KUMUH SEDANG
        // 16 - 37 KUMUH RINGAN
        //  < 16, DINYATAKAN TIDAK KUMUH
 
 
        
        try {
            $data = array(
                'id_kawasan'     => $this->input->post('id_kawasan'),
                'deliniasi_kumuh'     => $this->input->post('deliniasi_kumuh'),
                'luas'     => $luas,
                'jumlah_jiwa'     => $this->input->post('jumlah_jiwa'),
                'jumlah_kk'     => $this->input->post('jumlah_kk'),
                'jumlah_mbr'     => $this->input->post('jumlah_mbr'),
                'tingkat_kumuh'     => $this->input->post('tingkat_kumuh'),
                
                // 'warna'     => $this->input->post('idgaris'),
                'polygon'     => $this->input->post('vertices'),
                'lat'     => $this->input->post('lat'),
                'longi'     => $this->input->post('lng'),

                //tambahan
                'jumlah_bangunan' => $jumlahbangunan,
                'jumlah_rtlh' => $this->input->post('jumlah_rtlh'),
                'bangunan_tidak_teratur' => $ketidakteraturanbanungan,
                
                'kepadatan_bangunan' => $kepadatanbangunan,
                'bangunan_tidak_sesuai_teknik' => $ketidaksesuaianbangunan,
                
                
                'panjang_jalan' => $this->input->post('panjang_jalan'),
                'jalan_ideal' => $this->input->post('jalan_ideal'),
                'jalan_takterlayani' => $this->input->post('jalan_takterlayani'),
                'jalan_rusak' => $this->input->post('jalan_rusak'),
                'akses_aman_air_minum' => $this->input->post('akses_aman_air_minum'),
                'kebutuhan_air_minum' => $this->input->post('kebutuhan_air_minum'),
                'panjang_drainase' => $this->input->post('panjang_drainase'),
                'drainase_ideal' => $this->input->post('drainase_ideal'),
                'drainase_tidak_terlanyani' => $this->input->post('drainase_tidak_terlanyani'),
                'drainase_rusak' => $this->input->post('drainase_rusak'),
                'luas_genangan' => $this->input->post('luas_genangan'),
                'sapras_pengolahan_sampah' => $this->input->post('sapras_pengolahan_sampah'),
                'tidak_terakses_pengolahan_sampah' => $this->input->post('tidak_terakses_pengolahan_sampah'),
                'air_limbah_tidak_standar' => $this->input->post('air_limbah_tidak_standar'),
                'sapras_air_limbah_tidak_sesai' => $this->input->post('sapras_air_limbah_tidak_sesai'),
                'sarana_proteksi_kebakaran' => $this->input->post('sarana_proteksi_kebakaran'),
                'prasarana_proteksi_kebakaran' => $this->input->post('prasarana_proteksi_kebakaran'),
                
                
                //rumus
                "prosenketidakberaturan" => $prosenketidakberaturan,
                "nilaiketidakberaturan" => $nilaiketidakberaturan,
                
                
                "prosenkepadatanbangunan" => $prosenkepadatanbangunan,
                "nilaikepadatanbangunan" => $nilaikepadatanbangunan,
                
                "prosenketidaksesuaianbangunan" => $prosenketidaksesuaianbangunan,
                "nilaiketidaksesuaianbangunan" => $nilaiketidaksesuaianbangunan,
                "tingkat_kumuh" => 0,
                    
            );

             for ($i = 1; $i <= 4; $i++) {
                $field = 'foto'.$i;

                if (!empty($_FILES[$field]['name'])) {

                    $config['upload_path'] = './apigis/images/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['encrypt_name'] = true;
                    $config['max_size'] = 5120;

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload($field)) {
                        $upload = $this->upload->data();
                        $data[$field] = $upload['file_name'];

                    } else {

                        echo json_encode([
                            'success' => false,
                            'message' => $this->upload->display_errors('', '')
                        ]);
                        return;
                    }
                }
             }

         
             $insert = $this->db->insert('kawasan_kumuh', $data);

            if ($insert) {

                echo json_encode([
                    'success' => true,
                    'message' => 'Data berhasil disimpan.'
                ]);

            } else {

                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal menyimpan data.'
                ]);
            }



        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }


 
        
        

        

       
        
    }


       public function updateperencanaan() {

      
    //     $id_kawasan     = $this->input->post('id_kawasan');

        if (!$this->input->is_ajax_request()) {
            show_404();
        }


        $id = $this->input->post('id');

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak ditemukan.'
            ]);
            return;
        }

  
            $data = array(
            'id_kawasan'     => $this->input->post('id_kawasan'),
			'deliniasi_kumuh'     => $this->input->post('deliniasi_kumuh'),
            'luas'     => $this->input->post('luas'),
			'jumlah_jiwa'     => $this->input->post('jumlah_jiwa'),
            'jumlah_kk'     => $this->input->post('jumlah_kk'),
			'jumlah_mbr'     => $this->input->post('jumlah_mbr'),
            'tingkat_kumuh'     => $this->input->post('tingkat_kumuh'),
            
            'warna'     => $this->input->post('idgaris'),
            'polygon'     => $this->input->post('vertices'),

            //tambahan
            'jumlah_bangunan' => $this->input->post('jumlah_bangunan'),
            'jumlah_rtlh' => $this->input->post('jumlah_rtlh'),
            'bangunan_tidak_teratur' => $this->input->post('bangunan_tidak_teratur'),
            'kepadatan_bangunan' => $this->input->post('kepadatan_bangunan'),
            'bangunan_tidak_sesuai_teknik' => $this->input->post('bangunan_tidak_sesuai_teknik'),
            'panjang_jalan' => $this->input->post('panjang_jalan'),
            'jalan_ideal' => $this->input->post('jalan_ideal'),
            'jalan_takterlayani' => $this->input->post('jalan_takterlayani'),
            'jalan_rusak' => $this->input->post('jalan_rusak'),
            'akses_aman_air_minum' => $this->input->post('akses_aman_air_minum'),
            'kebutuhan_air_minum' => $this->input->post('kebutuhan_air_minum'),
            'panjang_drainase' => $this->input->post('panjang_drainase'),
            'drainase_ideal' => $this->input->post('drainase_ideal'),
            'drainase_tidak_terlanyani' => $this->input->post('drainase_tidak_terlanyani'),
            'drainase_rusak' => $this->input->post('drainase_rusak'),
            'luas_genangan' => $this->input->post('luas_genangan'),
            'sapras_pengolahan_sampah' => $this->input->post('sapras_pengolahan_sampah'),
            'tidak_terakses_pengolahan_sampah' => $this->input->post('tidak_terakses_pengolahan_sampah'),
            'air_limbah_tidak_standar' => $this->input->post('air_limbah_tidak_standar'),
            'sapras_air_limbah_tidak_sesai' => $this->input->post('sapras_air_limbah_tidak_sesai'),
            'sarana_proteksi_kebakaran' => $this->input->post('sarana_proteksi_kebakaran'),
            'prasarana_proteksi_kebakaran' => $this->input->post('prasarana_proteksi_kebakaran')
            
        );



        try {

            // upload foto

            $lama = $this->db
                    ->where('id', $id)
                    ->get('kawasan_kumuh')
                    ->row();



            for ($i = 1; $i <= 4; $i++) {

                $field = 'foto'.$i;

                if (!empty($_FILES[$field]['name'])) {

                    $config['upload_path'] = './apigis/images/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['encrypt_name'] = true;
                    $config['max_size'] = 5120;

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload($field)) {

                            if ($lama && !empty($lama->$field)) {

                                $path = FCPATH.'apigis/images/'.$lama->$field;

                                if (
                                    file_exists($path) &&
                                    $lama->$field != 'noimage.jpeg'
                                ) {
                                    unlink($path);
                                }
                            }


                        $upload = $this->upload->data();
                        $data[$field] = $upload['file_name'];

                    } else {

                        echo json_encode([
                            'success' => false,
                            'message' => $this->upload->display_errors('', '')
                        ]);
                        return;
                    }
                }
            }


            $this->db->where('id', $id);
            $update = $this->db->update('kawasan_kumuh', $data);

            if ($update) {

                echo json_encode([
                    'success' => true,
                    'message' => 'Data berhasil diperbarui.'
                ]);

            } else {

                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal memperbarui data.'
                ]);
            }

        } catch (Exception $e) {

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }  
    }

    // public function updateperencanaan()
    
    // {
    //     $id     = $this->input->post('id');
    //     $id_kawasan     = $this->input->post('id_kawasan');
       
       
    //     $uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
    //     $config['upload_path'] = $uploadPath;
    //     $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';

    //     // Load and initialize upload library
    //     $this->load->library('upload', $config);
    //     // $this->upload->initialize($config);

    //     // Upload file to server
    //     $fotowoyy = $this->upload->do_upload("foto1");
    //     if($this->upload->do_upload("foto1")) {
            
    //     $data1 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
    //     $namafoto1= $data1['upload_data']['file_name']; //set file name ke variable image
            
    //     } else {
    //         $namafoto1= $this->input->post('fotolama1'); 
    //     }
    
       
    //      if($this->upload->do_upload("foto2")) {
    //     $data2 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
    //     $namafoto2= $data2['upload_data']['file_name']; //set file name ke variable image
    //      } else {
    //         $namafoto2= $this->input->post('fotolama2'); 
    //     }
        
    //     if($this->upload->do_upload("foto3")) {
    //     $data3 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
    //     $namafoto3= $data3['upload_data']['file_name']; //set file name ke variable image
    //      } else {
    //         $namafoto3= $this->input->post('fotolama3'); 
    //     }
        
    //     if($this->upload->do_upload("foto4")) {
    //     $data4 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
    //     $namafoto4= $data4['upload_data']['file_name']; //set file name ke variable image
    //     } else {
    //         $namafoto4= $this->input->post('fotolama4'); 
    //     }
        

    //     $data = array(
    //         'id_kawasan'     => $this->input->post('id_kawasan'),
	// 		'deliniasi_kumuh'     => $this->input->post('deliniasi_kumuh'),
    //         'luas'     => $this->input->post('luas'),
	// 		'jumlah_jiwa'     => $this->input->post('jumlah_jiwa'),
    //         'jumlah_kk'     => $this->input->post('jumlah_kk'),
	// 		'jumlah_mbr'     => $this->input->post('jumlah_mbr'),
    //         'tingkat_kumuh'     => $this->input->post('tingkat_kumuh'),
            
    //         'warna'     => $this->input->post('idgaris'),
    //         'polygon'     => $this->input->post('vertices'),
    //         "foto1" => $namafoto1,
	// 		"foto2" => $namafoto2,
	// 		"foto3" => $namafoto3,
	// 		"foto4" => $namafoto4,

    //         //tambahan
    //         'jumlah_bangunan' => $this->input->post('jumlah_bangunan'),
    //         'jumlah_rtlh' => $this->input->post('jumlah_rtlh'),
    //         'bangunan_tidak_teratur' => $this->input->post('bangunan_tidak_teratur'),
    //         'kepadatan_bangunan' => $this->input->post('kepadatan_bangunan'),
    //         'bangunan_tidak_sesuai_teknik' => $this->input->post('bangunan_tidak_sesuai_teknik'),
    //         'panjang_jalan' => $this->input->post('panjang_jalan'),
    //         'jalan_ideal' => $this->input->post('jalan_ideal'),
    //         'jalan_takterlayani' => $this->input->post('jalan_takterlayani'),
    //         'jalan_rusak' => $this->input->post('jalan_rusak'),
    //         'akses_aman_air_minum' => $this->input->post('akses_aman_air_minum'),
    //         'kebutuhan_air_minum' => $this->input->post('kebutuhan_air_minum'),
    //         'panjang_drainase' => $this->input->post('panjang_drainase'),
    //         'drainase_ideal' => $this->input->post('drainase_ideal'),
    //         'drainase_tidak_terlanyani' => $this->input->post('drainase_tidak_terlanyani'),
    //         'drainase_rusak' => $this->input->post('drainase_rusak'),
    //         'luas_genangan' => $this->input->post('luas_genangan'),
    //         'sapras_pengolahan_sampah' => $this->input->post('sapras_pengolahan_sampah'),
    //         'tidak_terakses_pengolahan_sampah' => $this->input->post('tidak_terakses_pengolahan_sampah'),
    //         'air_limbah_tidak_standar' => $this->input->post('air_limbah_tidak_standar'),
    //         'sapras_air_limbah_tidak_sesai' => $this->input->post('sapras_air_limbah_tidak_sesai'),
    //         'sarana_proteksi_kebakaran' => $this->input->post('sarana_proteksi_kebakaran'),
    //         'prasarana_proteksi_kebakaran' => $this->input->post('prasarana_proteksi_kebakaran')
            
    //     );
        

    //     $result = $this->permukimanModel->updateperencanaan($data,$id);

    //     if($result) {
    //         $response = array(
    //             'success'     => true,
    //             'redirect' =>base_url('Permukiman/getkawasankumuhdetail/').$id_kawasan
    //         );

    //     } else {

    //         $response = array(
    //             'success'     => false
    //         );
                   
    //     }

    //     echo json_encode($response);	
    // }
    

    public function getkawasankumuhid()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->getkawasankumuhid($id)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        
        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/kawasankumuhperencanaandetail',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');

        }



	}

    public function getkawasankumuhdetailprofil()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->getkawasankumuhdetailprofil($id)->result();
        $data['sebaran']= $this->permukimanModel->getsebarandetail($id)->result();
        $data['fotosebaran']= $this->permukimanModel->getsebaranGambar($id);
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        
        
        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/kawasankumuhperencanaandetailprofil',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');

        }



	}


    public function viewPerencanaan()
	{
		
        $id = $this->uri->segment(3);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->viewPerencanaan($id)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        
        if($data['rumah']!=null) {
            //add
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/kawasankumuhperencanaanviewedit',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');

        }
        



	}

    public function simpanPerencanaanProfil() {



        $data = array(

            'id_kec' => $this->input->post('idKec'),
            'id_desa' => $this->input->post('idDesa'),
            'kategori_kumuh' => $this->input->post('kategori_kumuh'),
            'nama_kawasan' => $this->input->post('nama_kawasan'),
            'luas_kelurahan'=> $this->input->post('luas_kelurahan'),
            'jumlah_penduduk' => $this->input->post('jumlah_penduduk'),
            'tipologi_kumuh' => $this->input->post('tipologi_kumuh'),
            'karakteristik'=> $this->input->post('karakteristik'),
            'permasalahan_utama' => $this->input->post('permasalahan_utama'),
            'pertimbangan_lain' => $this->input->post('pertimbangan_lain'),
            'lat' => $this->input->post('lat'),
            'lng' => $this->input->post('lng')
        );
        

        $result = $this->permukimanModel->simpanPerencanaanProfil($data);

        if($result) {
            $response = array(
                'success'     => true,
                'redirect'  => base_url('Permukiman/perencanaan')
            );

        } else {

            $response = array(
                'success'     => false
            );
                   
        }

        echo json_encode($response);	
    }

    public function updatePerencanaanProfil() {
        $id= $this->input->post('id_kawasan');
        $data = array(

            'nama_kawasan' => $this->input->post('nama_kawasan'),
            'id_kec' => $this->input->post('idKec'),
            'id_desa' => $this->input->post('idDesa'),
            'luas_kelurahan'  => $this->input->post('luas_kelurahan'),
            'jumlah_penduduk' => $this->input->post('jumlah_penduduk'),
            'kategori_kumuh' => $this->input->post('kategori_kumuh'),
            'tipologi_kumuh' => $this->input->post('tipologi_kumuh'),
            'karakteristik' => $this->input->post('karakteristik'),
            'permasalahan_utama' => $this->input->post('permasalahan_utama'),
            'pertimbangan_lain' => $this->input->post('pertimbangan_lain'),
            'lat' => $this->input->post('lat'),
            'lng' => $this->input->post('lng')

        );

        $result = $this->permukimanModel->updatePerencanaanProfil($data,$id);

        if($result) {
            $response = array(
                'success'     => true
            );

        } else {

            $response = array(
                'success'     => false
            );
                   
        }

        echo json_encode($response);	
    }

    
    public function hapusDataKawasan()
	{
        $id_kawasan = $this->input->post('id_kawasan');
		$id = $this->input->post('id');
        $result = $this->permukimanModel->hapusDataKawasan($id);

        if($result) {
            $response = array(
                'success'     => true,

                'redirect'  => base_url('permukiman/perencanaan/')
               
            );

        } else {

            $response = array(
                'success'     => false
            );
        }
		// var_dump($id);
        echo json_encode($response);
	}

    public function hapusDataKawasanProfil()
	{
 
		$id = $this->input->post('id');
        $result = $this->permukimanModel->hapusDataKawasanProfil($id);

        if($result) {
            $response = array(
                'success'     => true,

                'redirect'  => base_url('permukiman/perencanaan')
               
            );

        } else {

            $response = array(
                'success'     => false
            );
        }
		// var_dump($id);
        echo json_encode($response);
	}

    public function exportExcelPerencanaan() 
    {


        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();


		$spreadsheet = new Spreadsheet();
	
		$sheet = $spreadsheet->getActiveSheet();
    	// Buat sebuah variabel untuk menampung pengaturan style dari header tabel
		$style_col = [
		'font' => ['bold' => true], // Set font nya jadi bold
		'alignment' => [
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		// Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
		$style_row = [
		'alignment' => [
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		$sheet->setCellValue('A1', "Rekap Data Kawasan Kumuh Kabupaten Kampar"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
        $sheet->setCellValue('B3', "Nama Kawasan"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('C3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('D3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('E3', "Jumlah RT"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('F3', "Total Luas Wilayah"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G3', "Total Luas Kawasan Kumuh"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('H3', "Tingak Kumuh"); // Set kolom E3 dengan tulisan "ALAMAT"


		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
        $sheet->getStyle('G3')->applyFromArray($style_col);
        $sheet->getStyle('H3')->applyFromArray($style_col);
    
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->permukimanModel->getPerencanaanExport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kawasan);
		$sheet->setCellValue('C'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('D'.$numrow, $data->nama_desa);
		$sheet->setCellValue('E'.$numrow, $data->jumlahrt);
        $sheet->setCellValue('F'.$numrow, $data->luas_kelurahan);
		$sheet->setCellValue('G'.$numrow, $data->total_luas);
		$sheet->setCellValue('H'.$numrow, $data->kategori_kumuh);
	

		// Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
		$sheet->getStyle('A'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('B'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('C'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('D'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('E'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('F'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('G'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('H'.$numrow)->applyFromArray($style_row);
   

		$no++; // Tambah 1 setiap kali looping
		$numrow++; // Tambah 1 setiap kali looping
		}

		//Set width kolom
		$sheet->getColumnDimension('A')->setWidth(5); // Set width kolom A
		$sheet->getColumnDimension('B')->setWidth(15); // Set width kolom B
		$sheet->getColumnDimension('C')->setWidth(25); // Set width kolom C
		$sheet->getColumnDimension('D')->setWidth(20); // Set width kolom D
		$sheet->getColumnDimension('E')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('F')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('G')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('H')->setWidth(30); // Set width kolom E
  

		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Rekap Kawasan Kumuh");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rekap Kawaasan Kumuh.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	


    
    public function exportExcelPerencanaanDetail() 
    {

        $id = $this->uri->segment(3);
        $nama_kawasan = $this->uri->segment(4);
        $nama_kawasan = str_replace('%20',' ',$nama_kawasan);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();


		$spreadsheet = new Spreadsheet();
	
		$sheet = $spreadsheet->getActiveSheet();
    	// Buat sebuah variabel untuk menampung pengaturan style dari header tabel
		$style_col = [
		'font' => ['bold' => true], // Set font nya jadi bold
		'alignment' => [
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		// Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
		$style_row = [
		'alignment' => [
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		$sheet->setCellValue('A1', "Detail Kawasan Kumuh ".$nama_kawasan); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
        $sheet->setCellValue('B3', "Deliniase Kumuh"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('C3', "Luas Deliniasi"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('D3', "Jumlah Penduduk"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('E3', "Jumlah KK"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('F3', "Jumlah MBR"); // Set kolom E3 dengan tulisan "ALAMAT"



		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);

    
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->permukimanModel->getPerencanaanExportDetail($id)->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->deliniasi_kumuh);
		$sheet->setCellValue('C'.$numrow, $data->luas);
		$sheet->setCellValue('D'.$numrow, $data->jumlah_jiwa);
		$sheet->setCellValue('E'.$numrow, $data->jumlah_kk);
        $sheet->setCellValue('F'.$numrow, $data->jumlah_mbr);
	
	

		// Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
		$sheet->getStyle('A'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('B'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('C'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('D'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('E'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('F'.$numrow)->applyFromArray($style_row);

   

		$no++; // Tambah 1 setiap kali looping
		$numrow++; // Tambah 1 setiap kali looping
		}

		//Set width kolom
		$sheet->getColumnDimension('A')->setWidth(5); // Set width kolom A
		$sheet->getColumnDimension('B')->setWidth(15); // Set width kolom B
		$sheet->getColumnDimension('C')->setWidth(25); // Set width kolom C
		$sheet->getColumnDimension('D')->setWidth(20); // Set width kolom D
		$sheet->getColumnDimension('E')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('F')->setWidth(30); // Set width kolom E

  

		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Detail Kawasan Kumuh");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Detail Kawaasan Kumuh.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	


    
    //kawasan kumuh penanganan

    public function simpanPenanganan()
    {
        $id = $this->input->post('id');

        $data = array(

            'id_kawasan_kumuh' => $id,
            'jenis_kegiatan' => $this->input->post('jenisKegiatan'),
            'pengurangan_kumuh' => $this->input->post('penguranganKumuh'),
            'tahun_bangun' => $this->input->post('tahunBangun'),
            'biaya_pembangunan'=> str_replace('.', '', $this->input->post('biayaPembangunan')),
            'sumber_dana' => $this->input->post('sumberDana'),
            'program' => $this->input->post('program'),
            'alamat' => $this->input->post('alamat'),
            'luas_sk' => $this->input->post('luas_sk'),
            'realisasi' => $this->input->post('realisasi'),
            'rt' => $this->input->post('rt'),
            'rw' => $this->input->post('rw'),
        );
        

        $result = $this->permukimanModel->simpanPenanganan($data);

        if($result) {
            $response = array(
                'success'     => true,
                'redirect'     => base_url('permukiman/penanganan')
            );

        } else {

            $response = array(
                'success'     => false
            );
                   
        }

        echo json_encode($response);	
        
    }


    public function penanganan() 
    {
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
      
		$tahun = $this->permukimanModel->getTahunPenanganan()->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
        $options_value = [];
        foreach ($tahun as $x) {
            $hasil = $this->permukimanModel->getTahunDataPenanganan($x->tahun)->result();
            $options_value[] = [
                "tahun" => $x->tahun, // some_value
                "data" =>  $hasil // some_value
              ];
          }


         $data['tahun'] = $options_value;
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/kawasankumuhpenanganan',$data);
		$this->load->view('_partials/footer');
    }

    public function penanganandetail() {
        $id = $this->uri->segment(3);
            
            $userId=  $this->session->userdata('userid');
            $data['user'] = $this->userModel->getDataSession($userId)->result();
            $data['rumah'] = $this->permukimanModel->penanganandetail($id)->result();
            $data['menus'] = $this->menuModel->getMenuByUser($userId);
            if($data['rumah']!=null) {
                $this->load->view('_partials/header');
                $this->load->view('_partials/navbar',$data);
                $this->load->view('_partials/sidebar',$data);
                $this->load->view('admin/kawasankumuhpenanganandetail',$data);
                $this->load->view('_partials/footer');
            } else {
                $this->load->view('_partials/header');
                $this->load->view('_partials/navbar',$data);
                $this->load->view('_partials/sidebar',$data);
                $this->load->view('admin/notfound',$data);
                $this->load->view('_partials/footer');

            }
    }

    public function penangananrekap() {
        $desa = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);
        $userId=  $this->session->userdata('userid');
        $data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->penanganandetailrekap($desa,$tahun)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);

        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/kawasankumuhpenangananrekap',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');

        }

    }

    
    public function updatepenanganan() 
    {

        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $id = $this->input->post('id_penanganan');

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak ditemukan.'
            ]);
            return;
        }

        $data = array(


            'alamat' => $this->input->post('alamat'),
            'rt' => $this->input->post('rt'),
            'rw' => $this->input->post('rw'),
            'tahun_bangun' => $this->input->post('tahun_bangun'),
            'biaya_pembangunan' => $this->input->post('biaya_pembangunan'),
            'jenis_kegiatan' => $this->input->post('jenis_kegiatan'),
            'luas_sk'     => $this->input->post('luas_sk'),
            'pengurangan_kumuh'     => $this->input->post('pengurangan_kumuh'),
            'sumber_dana'   => $this->input->post('sumber_dana'),
            'program' => $this->input->post('program'),

        );

    


        try {

            // upload foto

            $lama = $this->db
                    ->where('id_penanganan', $id)
                    ->get('kawasan_kumuh_penanganan')
                    ->row();



            for ($i = 1; $i <= 4; $i++) {

                $field = 'fotobaru'.$i;

                if (!empty($_FILES[$field]['name'])) {

                    $config['upload_path'] = './apigis/images/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['encrypt_name'] = true;
                    $config['max_size'] = 5120;

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload($field)) {

                            if ($lama && !empty($lama->$field)) {

                                $path = FCPATH.'apigis/images/'.$lama->$field;

                                if (
                                    file_exists($path) &&
                                    $lama->$field != 'noimage.jpeg'
                                ) {
                                    unlink($path);
                                }
                            }


                        $upload = $this->upload->data();
                        $data[$field] = $upload['file_name'];

                    } else {

                        echo json_encode([
                            'success' => false,
                            'message' => $this->upload->display_errors('', '')
                        ]);
                        return;
                    }
                }
            }




            $this->db->where('id_penanganan', $id);
            $update = $this->db->update('kawasan_kumuh_penanganan', $data);

            if ($update) {

                echo json_encode([
                    'success' => true,
                    'message' => 'Data berhasil diperbarui.'
                ]);

            } else {

                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal memperbarui data.'
                ]);
            }

        } catch (Exception $e) {

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }  
    
    // 

    }


    
    public function hapusDataPenanganan()
	{
  
		$id = $this->input->post('id');
        $desa = $this->input->post('desa');
        $tahun = $this->input->post('tahun');
        $result = $this->permukimanModel->hapusDataPenanganan($id);

        if($result) {
            $response = array(
                'success'     => true,
                'redirect'  => base_url('permukiman/penangananrekap/').$desa.'/'.$tahun,
               
            );

        } else {

            $response = array(
                'success'     => false
            );
        }
		// var_dump($id);
        echo json_encode($response);
	}

    public function exportExcelPenangananDetail() 
    {

        $id = $this->uri->segment(3);
        $nama_kawasan = $this->uri->segment(4);
        $nama_kawasan = str_replace('%20',' ',$nama_kawasan);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();


		$spreadsheet = new Spreadsheet();
	
		$sheet = $spreadsheet->getActiveSheet();
    	// Buat sebuah variabel untuk menampung pengaturan style dari header tabel
		$style_col = [
		'font' => ['bold' => true], // Set font nya jadi bold
		'alignment' => [
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		// Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
		$style_row = [
		'alignment' => [
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		$sheet->setCellValue('A1', "Rincian Data Penanganan ".$nama_kawasan); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
        $sheet->setCellValue('B3', "Kecamatan"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('C3', "Desa/Kelurahan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('D3', "Total Luas Kawasan"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('E3', "Jenis Kegiatan"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('F3', "Lokasi/Delineasi"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G3', "Biaya Pembangunan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('H3', "Sumber Dana"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('I3', "Program"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('J3', "Tahun"); // Set kolom E3 dengan tulisan "ALAMAT"


		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
        $sheet->getStyle('G3')->applyFromArray($style_col);
        $sheet->getStyle('H3')->applyFromArray($style_col);
        $sheet->getStyle('I3')->applyFromArray($style_col);
        $sheet->getStyle('J3')->applyFromArray($style_col);
    
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->permukimanModel->getPenangananExportDetail($id)->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kawasan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->luas_kelurahan);
		$sheet->setCellValue('E'.$numrow, $data->jenis_kegiatan);
        $sheet->setCellValue('F'.$numrow, $data->deliniasi_kumuh);
        $sheet->setCellValue('G'.$numrow, $data->biaya_pembangunan==null?'0':number_format($data->biaya_pembangunan,0, ',', '.'));
		$sheet->setCellValue('H'.$numrow, $data->sumber_dana);
        $sheet->setCellValue('I'.$numrow, $data->program);
        $sheet->setCellValue('J'.$numrow, $data->tahun_bangun);
	
	

		// Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
		$sheet->getStyle('A'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('B'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('C'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('D'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('E'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('F'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('G'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('H'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('I'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('J'.$numrow)->applyFromArray($style_row);
   

		$no++; // Tambah 1 setiap kali looping
		$numrow++; // Tambah 1 setiap kali looping
		}

		//Set width kolom
		$sheet->getColumnDimension('A')->setWidth(5); // Set width kolom A
		$sheet->getColumnDimension('B')->setWidth(15); // Set width kolom B
		$sheet->getColumnDimension('C')->setWidth(25); // Set width kolom C
		$sheet->getColumnDimension('D')->setWidth(20); // Set width kolom D
		$sheet->getColumnDimension('E')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('F')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('G')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('H')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('I')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('J')->setWidth(30); // Set width kolom E

  

		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Penanganan Kawasan Kumuh");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Penangangan Kumuh.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	

    
    public function cetakPenangananDetailPDF() 
    {
        $id = $this->uri->segment(3);
        $nama_kawasan = $this->uri->segment(4);
        $nama_kawasan = str_replace('%20',' ',$nama_kawasan);

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['kawasan'] = $nama_kawasan;
        $data['rumah'] = $this->permukimanModel->getPenangananExportDetail($id)->result();

        $html = $this->load->view('admin/kawasankumuhpenanganandetailpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }
    public function cetakPerencanaanPDF() 
    {

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->permukimanModel->getPerencanaanExport()->result();

        $html = $this->load->view('admin/kawasankumuhperencanaanpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }

    public function cetakPerencanaanDetailPDF() 
    {
        $id = $this->uri->segment(3);
        $namakawasan = $this->uri->segment(4);
        $namakawasan = str_replace('%20',' ',$namakawasan);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['kawasan'] =$namakawasan;
        $data['rumah'] = $this->permukimanModel->getPerencanaanExportDetail($id)->result();

        $html = $this->load->view('admin/kawasankumuhperencanaandetailpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }


    public function cetakKawasan() 
    {

        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->getkawasankumuhdetailprofil($id)->result();
        $data['sebaran']= $this->permukimanModel->getsebarandetail($id)->result();
        $data['fotosebaran']= $this->permukimanModel->getsebaranGambar($id)->result();
        $this->load->view('admin/kawasankumuhperencanaandetailprofilcetak',$data);


    }


    //pisew 
    public function pisew()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/pisew',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataRekap()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->permukimanModel->getDataRekap($postData);
        echo json_encode($response);	
	}

	public function getPisewId()
        {

            $id = $this->uri->segment(3);
            
            $userId=  $this->session->userdata('userid');
            $data['user'] = $this->userModel->getDataSession($userId)->result();
            $data['rumah'] = $this->permukimanModel->getPisewId($id)->result();
            $data['menus'] = $this->menuModel->getMenuByUser($userId);
            
            if($data['rumah']!=null) {
                $this->load->view('_partials/header');
                $this->load->view('_partials/navbar',$data);
                $this->load->view('_partials/sidebar',$data);
                $this->load->view('admin/pisewDetail',$data);
                $this->load->view('_partials/footer');
            } else {
                $this->load->view('_partials/header');
                $this->load->view('_partials/navbar',$data);
                $this->load->view('_partials/sidebar',$data);
                $this->load->view('admin/notfound',$data);
                $this->load->view('_partials/footer');

            }



            // $id = $this->input->post('id');
            // $result = $this->pisewModel->getPisewId($id);

            // if($result) {
            //     $response = array(
            //         'success'     => true,
            //         'data'        => $result
            //     );

            // } else {

            //     $response = array(
            //         'success'     => false
            //     );
            // }

            // echo json_encode($response);

        }

    public function pisewadd() 
    {
        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
       
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/pisewAdd',$data);
            $this->load->view('_partials/footer');
    }

    public function postPisew() {
        $lat     = $this->input->post('lat');
        $longi     = $this->input->post('longi');
        $litlang =  $lat.",".$longi;



        $uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
        $config['upload_path'] = $uploadPath;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
    
    
        // Load and initialize upload library
        $this->load->library('upload', $config);
        // $this->upload->initialize($config);

        // Upload file to server
    
        $this->upload->do_upload("foto1"); //upload file
        $data1 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
        $namafoto1= $data1['upload_data']['file_name']; //set file name ke variable image
        
        $this->upload->do_upload("foto2"); //upload file
        $data2 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
        $namafoto2= $data2['upload_data']['file_name']; //set file name ke variable image
        
        $this->upload->do_upload("foto3"); //upload file
        $data3 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
        $namafoto3= $data3['upload_data']['file_name']; //set file name ke variable image
        
        $this->upload->do_upload("foto4"); //upload file
        $data4 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
        $namafoto4= $data4['upload_data']['file_name']; //set file name ke variable image
        
        //BARU
        
        $this->upload->do_upload("fotobaru1"); //upload file
        $data5 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
        $namafotobaru1= $data5['upload_data']['file_name']; //set file name ke variable image
        
        $this->upload->do_upload("fotobaru2"); //upload file
        $data6 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
        $namafotobaru2= $data6['upload_data']['file_name']; //set file name ke variable image
        
        $this->upload->do_upload("fotobaru3"); //upload file
        $data7 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
        $namafotobaru3= $data7['upload_data']['file_name']; //set file name ke variable image
        
        $this->upload->do_upload("fotobaru4"); //upload file
        $data8 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
        $namafotobaru4= $data8['upload_data']['file_name']; //set file name ke variable image

        $data = array(


           'nama_kawasan'   => $this->input->post('nama_kawasan'),
           'alamat'     => $this->input->post('alamat'),
           'id_kec' => $this->input->post('idKec'),
           'id_desa' => $this->input->post('idDesa'),
           'lat'     => $this->input->post('lat'),
           'longi'     => $this->input->post('longi'),

           'tahun_bangun' => $this->input->post('tahun_bangun'),
           'biaya_pembangunan' => str_replace('.', '', $this->input->post('biaya_pembangunan')),
           'jenis_kegiatan' => $this->input->post('jenis_kegiatan'),
           'output'     => $this->input->post('output'),
           'outcome'     => $this->input->post('outcome'),

           //www

           'sumber_dana'   => $this->input->post('sumber_dana'),
           'program' => $this->input->post('program'),
           'serah_terima' => $this->input->post('serah_terima'),

           'user_id' => $this->session->userdata('userid'),
           'date_create'  =>date("Y-m-d H:i:s"),
           'litlang'   =>  $litlang,
           
           "foto1" => $namafoto1,
            "foto2" => $namafoto2,
            "foto3" => $namafoto3,
            "foto4" => $namafoto4,
            "fotobaru1" => $namafotobaru1,
            "fotobaru2" => $namafotobaru2,
            "fotobaru3" => $namafotobaru3,
            "fotobaru4" => $namafotobaru4,
                            
       );

    

       $result = $this->permukimanModel->insertPisew($data);
       
       if($result){


        $response = array(
            'success'     => true,
            'redirect' =>base_url('Permukiman/pisew')
        );

        } else {
    
            $response = array(
                'success'     => false
            );
                   
        }

    echo json_encode($response);	
  
    }


    public function updatePisew() 
    {

        $lat     = $this->input->post('lat');
        $longi     = $this->input->post('longi');
        $litlang =  $lat.",".$longi;
        $id = $this->input->post('id_pisew');

        if (!$this->input->is_ajax_request()) {
            show_404();
        }


        $id = $this->input->post('id_pisew');
        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak ditemukan.'
            ]);
            return;
        }

  
        $data = array(


            'nama_kawasan'   => $this->input->post('nama_kawasan'),
            'alamat'     => $this->input->post('alamat'),
            'id_kec' => $this->input->post('idKec'),
            'id_desa' => $this->input->post('idDesa'),
            'lat'     => $this->input->post('lat'),
            'longi'     => $this->input->post('longi'),

            'tahun_bangun' => $this->input->post('tahun_bangun'),
            'biaya_pembangunan' => str_replace('.', '', $this->input->post('biaya_pembangunan')),
            'jenis_kegiatan' => $this->input->post('jenis_kegiatan'),
            'output'     => $this->input->post('output'),
            'outcome'     => $this->input->post('outcome'),

            //

            'sumber_dana'   => $this->input->post('sumber_dana'),
            'program' => $this->input->post('program'),
            'serah_terima' => $this->input->post('serah_terima'),

            'litlang'   =>  $litlang
        );



        try {

            // upload foto

            $lama = $this->db
                    ->where('id_pisew', $id)
                    ->get('pisew')
                    ->row();



            for ($i = 1; $i <= 4; $i++) {

                $field = 'foto'.$i;

                if (!empty($_FILES[$field]['name'])) {

                    $config['upload_path'] = './apigis/images/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['encrypt_name'] = true;
                    $config['max_size'] = 5120;

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload($field)) {

                            if ($lama && !empty($lama->$field)) {

                                $path = FCPATH.'apigis/images/'.$lama->$field;

                                if (file_exists($path) && $lama->$field != 'noimage.jpeg') {
                                    unlink($path);
                                }
                            }


                        $upload = $this->upload->data();
                        $data[$field] = $upload['file_name'];

                    } else {

                        echo json_encode([
                            'success' => false,
                            'message' => $this->upload->display_errors('', '')
                        ]);
                        return;
                    }
                }
            }

            for ($i = 1; $i <= 4; $i++) {

                $field = 'fotobaru'.$i;

                if (!empty($_FILES[$field]['name'])) {

                    $config['upload_path'] = './apigis/images/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['encrypt_name'] = true;
                    $config['max_size'] = 5120;

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload($field)) {

                            if ($lama && !empty($lama->$field)) {

                                $path = FCPATH.'apigis/images/'.$lama->$field;

                                if (
                                    file_exists($path) &&
                                    $lama->$field != 'noimage.jpeg'
                                ) {
                                    unlink($path);
                                }
                            }


                        $upload = $this->upload->data();
                        $data[$field] = $upload['file_name'];

                    } else {

                        echo json_encode([
                            'success' => false,
                            'message' => $this->upload->display_errors('', '')
                        ]);
                        return;
                    }
                }
            }


            $this->db->where('id_pisew', $id);
            $update = $this->db->update('pisew', $data);

            if ($update) {

                echo json_encode([
                    'success' => true,
                    'message' => 'Data berhasil diperbarui.'
                ]);

            } else {

                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal memperbarui data.'
                ]);
            }

        } catch (Exception $e) {

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }  
    }

    

    public function hapusDataPisew()
	{
  
		$id = $this->input->post('id');
        $result = $this->permukimanModel->hapusDataPisew($id);

        if($result) {
            $response = array(
                'success'     => true,

                'redirect'  => base_url('permukiman/pisew'),
               
            );

        } else {

            $response = array(
                'success'     => false
            );
        }
		// var_dump($id);
        echo json_encode($response);
	}

    public function exportExcelPisew() 
    {


        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();


		$spreadsheet = new Spreadsheet();
	
		$sheet = $spreadsheet->getActiveSheet();
    	// Buat sebuah variabel untuk menampung pengaturan style dari header tabel
		$style_col = [
		'font' => ['bold' => true], // Set font nya jadi bold
		'alignment' => [
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		// Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
		$style_row = [
		'alignment' => [
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		$sheet->setCellValue('A1', "Rekap Pelaksanaan PISEW Kabupaten Kampar"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
        $sheet->setCellValue('B3', "Kecamatan"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('C3', "Desa"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('D3', "Jenis Pekerjaan"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('E3', "Rincian Lokasi / ALamat"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('F3', "Biaya Pembangunan"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G3', "Serah Terima"); // Set kolom E3 dengan tulisan "ALAMAT"
      


		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
        $sheet->getStyle('G3')->applyFromArray($style_col);
   
    
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->permukimanModel->getPisewExport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->jenis_kegiatan);
		$sheet->setCellValue('E'.$numrow, $data->alamat);
        $sheet->setCellValue('F'.$numrow, number_format($data->biaya_pembangunan,0, ',', '.'));
		$sheet->setCellValue('G'.$numrow, $data->serah_terima);

	

		// Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
		$sheet->getStyle('A'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('B'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('C'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('D'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('E'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('F'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('G'.$numrow)->applyFromArray($style_row);
       
   

		$no++; // Tambah 1 setiap kali looping
		$numrow++; // Tambah 1 setiap kali looping
		}

		//Set width kolom
		$sheet->getColumnDimension('A')->setWidth(5); // Set width kolom A
		$sheet->getColumnDimension('B')->setWidth(15); // Set width kolom B
		$sheet->getColumnDimension('C')->setWidth(25); // Set width kolom C
		$sheet->getColumnDimension('D')->setWidth(20); // Set width kolom D
		$sheet->getColumnDimension('E')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('F')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('G')->setWidth(30); // Set width kolom E
    
  

		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Rekap PISEW kab Kampar");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rekap Pisew.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}
    public function cetakPisewPDF() 
    {
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->getPisewExport()->result();

        $html = $this->load->view('admin/pisewpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }	

    //sanitasi
    public function sanitasimanfaat()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/sanitasi',$data);
		$this->load->view('_partials/footer');

	}

    public function sanitasicapain()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();


        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
      
		$tahun = $this->permukimanModel->getTahunSanitasi()->result();
        $options_value = [];
        foreach ($tahun as $x) {
            $hasil = $this->permukimanModel->getTahunDataSanitasi($x->tahun)->result();
            $options_value[] = [
                "tahun" => $x->tahun, // some_value
                "data" =>  $hasil // some_value
              ];
          }


         $data['tahun'] = $options_value;
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/sanitasicapain',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataSanitasiManfaat()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->permukimanModel->getDataSanitasiManfaat($postData);
        echo json_encode($response);	
	}

    public function sanitasimanfaatadd()
	{
		
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/sanitasimanfaatadd',$data);
		$this->load->view('_partials/footer');

	}

    public function postSinitasiManfaat()
    {

        $idnya = $this->input->post('nik');
        $lat     = $this->input->post('lat');
        $longi     = $this->input->post('lng');
        $litlang =  $lat.",".$longi;

        
                $uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
                        $config['upload_path'] = $uploadPath;
                        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
    
                // Load and initialize upload library
                $this->load->library('upload', $config);
                // $this->upload->initialize($config);
    
                // Upload file to server
            
                $this->upload->do_upload("foto1"); //upload file
                $data1 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
                $namafoto1= $data1['upload_data']['file_name']; //set file name ke variable image
                
                                $this->upload->do_upload("foto2"); //upload file
                $data2 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
                $namafoto2= $data2['upload_data']['file_name']; //set file name ke variable image
                
                                $this->upload->do_upload("foto3"); //upload file
                $data3 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
                $namafoto3= $data3['upload_data']['file_name']; //set file name ke variable image
                
                                $this->upload->do_upload("foto4"); //upload file
                $data4 = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
                $namafoto4= $data4['upload_data']['file_name']; //set file name ke variable image
                
                


        $data = array(

            'nama'   => $this->input->post('nama'),
            'nik'     => $this->input->post('nik'),
            'jumlah_jiwa'     => $this->input->post('jumlah_jiwa'),
            'id_kec' => $this->input->post('idKec'),
            'id_desa' => $this->input->post('idDesa'),
            'alamat' => $this->input->post('alamat'),
            
            'rw' => $this->input->post('rw'),
            'rt' => $this->input->post('rt'),
            'lat'     => $this->input->post('lat'),
            'longi'     => $this->input->post('lng'),

            'tahun_bangun' => $this->input->post('tahun_bangun'),
            'jenis_kegiatan' => $this->input->post('jenis_kegiatan'),
            'sumber_dana' => $this->input->post('sumber_dana'),
            'program'     => $this->input->post('program'),
            'biaya'     => $this->input->post('biaya'),

            //

            'sumber_dana'   => $this->input->post('sumber_dana'),
            'program' => $this->input->post('program'),
            'litlang'   =>  $litlang,

            //foto
            'foto1' => $namafoto1,
            'foto2' => $namafoto2,
            'foto3' => $namafoto3,
            'foto4' => $namafoto4,
            'user_id' => $this->session->userdata('userid'),
            'date_create'  =>date("Y-m-d h:i")
        );

      

        $result = $this->permukimanModel->insertDanitaSanitasi($data);

        if($result !== false){
            $response = array(
                'success'     => true,
                'redirect'  => base_url('permukiman/sanitasimanfaat')
            );

        }else{
            $response = array(
                'success'     => false,

            );
        }


        echo json_encode($response);	

    }

    public function getSanitasimanfaatid()
    {

        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
        $data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->getSanitasiManfaatId($id)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        
        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/sanitasimanfaatdetail',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');

        }


    }

    public function updateSanitasiManfaat() 
    {

        if (!$this->input->is_ajax_request()) {
            show_404();
        }


        $id = $this->input->post('id_sanitasi');
        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak ditemukan.'
            ]);
            return;
        }


        $lat     = $this->input->post('lat');
        $longi     = $this->input->post('lng');
        $litlang =  $lat.",".$longi;
       

        

        $data = array(

            'nama'   => $this->input->post('nama'),
            'nik'     => $this->input->post('nik'),
            'jumlah_jiwa'     => $this->input->post('jumlah_jiwa'),
            'id_kec' => $this->input->post('idKec'),
            'id_desa' => $this->input->post('idDesa'),
            'alamat' => $this->input->post('alamat'),
            
            'rw' => $this->input->post('rw'),
            'rt' => $this->input->post('rt'),
            'lat'     => $this->input->post('lat'),
            'longi'     => $this->input->post('lng'),

            'tahun_bangun' => $this->input->post('tahun_bangun'),
            'jenis_kegiatan' => $this->input->post('jenis_kegiatan'),
            'sumber_dana' => $this->input->post('sumber_dana'),
            'program'     => $this->input->post('program'),
            'biaya'     => str_replace(".", "", $this->input->post('biaya')),

            //

            'sumber_dana'   => $this->input->post('sumber_dana'),
            'program' => $this->input->post('program'),

            'litlang'   =>  $litlang,

            'user_id' => $this->session->userdata('userid'),
            'date_create'  =>date("Y-m-d h:i")
        );


        try {

            // upload foto

            $lama = $this->db
                    ->where('id_sanitasi', $id)
                    ->get('sanitasi')
                    ->row();



            for ($i = 1; $i <= 4; $i++) {

                $field = 'foto'.$i;

                if (!empty($_FILES[$field]['name'])) {

                    $config['upload_path'] = './apigis/images/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['encrypt_name'] = true;
                    $config['max_size'] = 5120;

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload($field)) {

                            if ($lama && !empty($lama->$field)) {

                                $path = FCPATH.'apigis/images/'.$lama->$field;

                                if (
                                    file_exists($path) &&
                                    $lama->$field != 'noimage.jpeg'
                                ) {
                                    unlink($path);
                                }
                            }


                        $upload = $this->upload->data();
                        $data[$field] = $upload['file_name'];

                    } else {

                        echo json_encode([
                            'success' => false,
                            'message' => $this->upload->display_errors('', '')
                        ]);
                        return;
                    }
                }
            }

            $this->db->where('id_sanitasi', $id);
            $update = $this->db->update('sanitasi', $data);

            if ($update) {

                echo json_encode([
                    'success' => true,
                    'message' => 'Data berhasil diperbarui.'
                ]);

            } else {

                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal memperbarui data.'
                ]);
            }

        } catch (Exception $e) {

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }


    

    //    $result = $this->permukimanModel->updateSanitasiManfaat($data,$id_sanitasi);

    //    if($result !== false){
    //        $response = array(
    //            'success'     => true,
    //            'data' =>$result
    //        );
   
    //    }else{
    //        $response = array(
    //            'success'     => false,
    
    //        );
    //    }


    //    echo json_encode($response);	    
    }

    public function hapusSanitasi()
	{
 
		$id = $this->input->post('id');
        $result = $this->permukimanModel->hapusSanitasi($id);

        if($result) {
            $response = array(
                'success'     => true,

                'redirect'  => base_url('permukiman/sanitasimanfaat')
               
            );

        } else {

            $response = array(
                'success'     => false
            );
        }
		// var_dump($id);
        echo json_encode($response);
	}

    public function exportExcelSanitasi() 
    {


        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();


		$spreadsheet = new Spreadsheet();
	
		$sheet = $spreadsheet->getActiveSheet();
    	// Buat sebuah variabel untuk menampung pengaturan style dari header tabel
		$style_col = [
		'font' => ['bold' => true], // Set font nya jadi bold
		'alignment' => [
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		// Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
		$style_row = [
		'alignment' => [
			'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
		],
		'borders' => [
			'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
			'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
			'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
			'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
		]
		];
		$sheet->setCellValue('A1', "Rekap Data Penerima Manfaat Program Air Limbah"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
        $sheet->setCellValue('B3', "Kecamatan"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('C3', "Desa"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('D3', "Program"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('E3', "Jenis Kegiatan"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('F3', "Kode"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G3', "Nama Pemilik"); // Set kolom E3 dengan tulisan "ALAMAT"
      
        $sheet->setCellValue('H3', "NIK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('I3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('J3', "Tahun"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('K3', "Dana"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('L3', "Sumber Dana"); // Set kolom E3 dengan tulisan "ALAMAT"


		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
        $sheet->getStyle('G3')->applyFromArray($style_col);
        $sheet->getStyle('H3')->applyFromArray($style_col);
        $sheet->getStyle('I3')->applyFromArray($style_col);
        $sheet->getStyle('J3')->applyFromArray($style_col);
        $sheet->getStyle('K3')->applyFromArray($style_col);
        $sheet->getStyle('L3')->applyFromArray($style_col);
    
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->permukimanModel->getSanitasiExport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->program);
		$sheet->setCellValue('E'.$numrow, $data->jenis_kegiatan);
        $sheet->setCellValue('F'.$numrow, $data->id_sanitasi);
		$sheet->setCellValue('G'.$numrow, $data->nama);
        $sheet->setCellValue('H'.$numrow, $data->nik);
        $sheet->setCellValue('I'.$numrow, $data->alamat);
        $sheet->setCellValue('J'.$numrow, $data->tahun_bangun);
        $sheet->setCellValue('K'.$numrow, $data->biaya);
        $sheet->setCellValue('L'.$numrow, $data->sumber_dana);
  
	

		// Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
		$sheet->getStyle('A'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('B'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('C'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('D'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('E'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('F'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('G'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('H'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('I'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('J'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('K'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('L'.$numrow)->applyFromArray($style_row);
   

		$no++; // Tambah 1 setiap kali looping
		$numrow++; // Tambah 1 setiap kali looping
		}

		//Set width kolom
		$sheet->getColumnDimension('A')->setWidth(5); // Set width kolom A
		$sheet->getColumnDimension('B')->setWidth(15); // Set width kolom B
		$sheet->getColumnDimension('C')->setWidth(25); // Set width kolom C
		$sheet->getColumnDimension('D')->setWidth(20); // Set width kolom D
		$sheet->getColumnDimension('E')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('F')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('G')->setWidth(30); // Set width kolom E
    
  

		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Program Air Limbah");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rekap Sanitasi.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	

    public function cetakSanitasiPDF() 
    {

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->permukimanModel->getSanitasiExport()->result();

        $html = $this->load->view('admin/sanitasipdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }

    
    public function cetakSanitasi() 
    {

        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->getSanitasiManfaatId($id)->result();
        $this->load->view('admin/sanitasimanfaatcetak',$data);


    }

    public function cetakPisew() 
    {

        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->permukimanModel->getPisewId($id)->result();
        $this->load->view('admin/pisewcetak',$data);


    }


    
    public function cetakPerencanaanView() 
    {

        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
        $data['rumah'] = $this->permukimanModel->viewPerencanaan($id)->result();
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $this->load->view('admin/kawasankumuhperencanaanvieweditcetak',$data);


    }



    
        
}
