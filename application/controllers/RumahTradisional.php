<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class RumahTradisional extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('rumahTradisionalModel');
       	$this->load->model('menuModel');

    }


    public function index()
	{
        if (!$this->session->userdata('isLogin')) {
            $this->load->helper('public_housing');
            render_public_housing_summary('Rekap Rumah Tradisional', 'tradisional', []);
            return;
        }

		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahTradisional',$data);
		$this->load->view('_partials/footer');

	}
    

	public function getDataRumahTradisional()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahTradisionalModel->getDataRumahTradisional($postData);
        echo json_encode($response);	
	}


	public function rumahLontiok()
	{
        if (!$this->session->userdata('isLogin')) {
            $this->load->helper('public_housing');
            render_public_housing_summary('Rekap Uma Lontiok', 'tradisional', ['r.jenis' => 'Lontiok']);
            return;
        }

		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		$data['traditionalTitle'] = 'Rumah Lontiok';
		$data['traditionalDescription'] = 'Data rumah Lontiok di Kabupaten Kampar.';
		$data['traditionalDataUrl'] = 'rumahTradisional/getDataRumahLontiok';
		$data['traditionalDetailUrl'] = 'rumahTradisional/getRumahLontiokId/';
		$data['traditionalExportUrl'] = 'rumahTradisional/exportExcelLontiok/';
		$data['traditionalPrintUrl'] = 'rumahTradisional/cetakTradisionalPDF/lontiok';
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahTradisional',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataRumahLontiok()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahTradisionalModel->getDataRumahLontiok($postData);
        echo json_encode($response);	
	}

    public function getRumahLontiokId()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        
        $data['rumah'] = $this->rumahTradisionalModel->getRumahTradisionalId($id)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahTradisionalDetail',$data);
		$this->load->view('_partials/footer');

	}


	public function rumahPabung()
	{
        if (!$this->session->userdata('isLogin')) {
            $this->load->helper('public_housing');
            render_public_housing_summary('Rekap Uma Pabung 5', 'tradisional', ['r.jenis' => 'Pabung 5']);
            return;
        }

		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		$data['traditionalTitle'] = 'Rumah Pabung 5';
		$data['traditionalDescription'] = 'Data rumah Pabung 5 di Kabupaten Kampar.';
		$data['traditionalDataUrl'] = 'rumahTradisional/getDataRumahPabung';
		$data['traditionalDetailUrl'] = 'rumahTradisional/getRumahPabungId/';
		$data['traditionalExportUrl'] = 'rumahTradisional/exportExcelPabung/';
		$data['traditionalPrintUrl'] = 'rumahTradisional/cetakTradisionalPDF/pabung';
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahTradisional',$data);
		$this->load->view('_partials/footer');

	}

    public function getDataRumahPabung()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahTradisionalModel->getDataRumahPabung($postData);
        echo json_encode($response);	
	}

    public function getRumahPabungId()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        
        $data['rumah'] = $this->rumahTradisionalModel->getRumahTradisionalId($id)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahTradisionalDetail',$data);
		$this->load->view('_partials/footer');

	}
    


	public function updateRumahTradisional() {

        $nik = $this->input->post('idNik');

         //aladin
         $atap   = $this->input->post('idAtap');
         $lantai = $this->input->post('idLantai');
         $dinding = $this->input->post('idDinding');

         $kondisiAtap = $this->input->post('idKondisiAtap');
         $kondisiLantai = $this->input->post('idKondisiLantai');
         $kondisiDinding = $this->input->post('idKondisiDinding');

        //tinag
        $pondasi   = $this->input->post('idPondasi');
        $tiang = $this->input->post('idTiang');
        $balok = $this->input->post('idBalok');
 
         //rlth
         $hitung_luas = $this->input->post('idHitungLuas');
         $hitung_sanitasi     = $this->input->post('idHitungSinitasi');
         $hitung_airminun    = $this->input->post('idAirMinum');
         $letakLahan = $this->input->post('idLahan');

        //litlang
        $lat     = $this->input->post('lat');
        $longi     = $this->input->post('lng');
        $litlang = $lat.",".$longi;
 
         //tbambahan
         $no_kk   = $this->input->post('no_kk');
         $dtks   = $this->input->post('dtks');
         $catatan   = $this->input->post('catatan');
 
         //  hitung nilai
  

          //atap
          if($atap=="Sirap" ||$atap=="Asbes" || $atap=="Bambu" || $atap=="rumbia" || $atap=="Ijuk" ) {
            $nilaiAtap = 1;
        } else {
              if($kondisiAtap=="Baik" || $kondisiAtap=="Rusak Ringan"){
                  $nilaiAtap = 0;
              } else {
                  $nilaiAtap = 1;
              }
        }

        //lantai
        if($lantai=="Bambu" || $lantai=="Tanah") {
          $nilaiLantai = 1;
        } else {
            if($kondisiLantai=="Baik" || $kondisiLantai=="Rusak Ringan"){
                $nilaiLantai = 0;
            } else {
                $nilaiLantai = 1;
            }
        }


        //dinding
        if($dinding=="Sasak" ||$dinding=="Anyaman Bambu" || $dinding=="Triplek/Sejenisnya" ) {
          $nilaiDinding = 1;
          } else {
              if($kondisiDinding=="Baik" || $kondisiDinding=="Rusak Ringan"){
                  $nilaiDinding = 0;
              } else {
                  $nilaiDinding = 1;
              }
          }

           //nilai pondasi
        if($pondasi=="Patah" || $pondasi=="Amblas" ) {
            $nilaiPondasi = 1;
        } else {
            $nilaiPondasi = 0;
        }

        if($tiang=="Patah" || $tiang=="Keropos" ) {
            $nilaiTiang = 1;
        } else {
            $nilaiTiang = 0;
        }

        if($balok=="Patah" || $balok=="Keropos" ) {
            $nilaiBalok = 1;
        } else {
            $nilaiBalok = 0;
        }


        //nilai letak lahan
        if($letakLahan=="Kawasan Kumuh" || $letakLahan=="Rawan Bencana" ) {
            $nilaiLetakLahan = 1;
        } else {
            $nilaiLetakLahan = 0;
        }

        $rlh = $hitung_luas+$hitung_sanitasi+$hitung_airminun+$nilaiAtap+$nilaiLantai+$nilaiDinding+$nilaiPondasi+$nilaiTiang+$nilaiBalok+$nilaiLetakLahan;


          
        if($rlh >=6) {
            $status=0;
        } else {
            $status=1;
        }
                

		$id = $this->input->post('idData');
        $data = array(
            
			'id_rumah'     => $this->input->post('idRumah'),
            'nama'   => $this->input->post('idNamaPemilik'),
            'nik' => $this->input->post('idNik'),
            'alamat' => $this->input->post('idAlamat'),
            'id_kec' => $this->input->post('idKec'),
			'id_desa' => $this->input->post('idDesa'),

			'rt'     => $this->input->post('idRt'),
			'rw'     => $this->input->post('idRw'),
            'no_cagar'   => $this->input->post('idCagar'),
            'tahun' => $this->input->post('idTahun'),
			'jenis' => $this->input->post('idJenisRumah'),
            'kontruksi' => $this->input->post('idKontruksi'),
            'keaslian' => $this->input->post('idKeaslian'),

			'luas'     => $this->input->post('idLuas'),
			'kondisi'     => $this->input->post('idKondisi'),

			//

            'letak_lahan'   => $this->input->post('idLahan'),
            'kepemilikan' => $this->input->post('idKepemilikan'),
            'jumlah_kk' => $this->input->post('idJumlahKK'),
            'jumlah_jiwa' => $this->input->post('idJumlahJiwa'),

			'lat'     => $this->input->post('lat'),
			'longi'     => $this->input->post('lng'),
            'hitung_atap'   => $this->input->post('idAtap'),
            'hitung_lantai' => $this->input->post('idLantai'),
            'hitung_dinding' => $this->input->post('idDinding'),
            'hitung_luas' => $this->input->post('idHitungLuas'),

			'hitung_sanitasi'     => $this->input->post('idHitungSinitasi'),
			'hitung_airminun'     => $this->input->post('idAirMinum'),

            'status' => $status,
    
            'date_update'  =>date("Y-m-d h:i"),
            'litlang'  =>$litlang,
            //update
            'nilai_atap' =>$nilaiAtap,
            'nilai_lantai' =>$nilaiLantai,
            'nilai_dinding' => $nilaiDinding,
            'nilai_letak_lahan' => $nilaiLetakLahan,
            'nilai_pondasi' => $nilaiPondasi,
            'nilai_tiang' => $nilaiTiang,
            'nilai_balok' => $nilaiBalok,
            'kondisi_atap'  => $kondisiAtap,
            'kondisi_lantai'  => $kondisiLantai,
            'kondisi_dinding'  => $kondisiDinding,
            'pondasi'     => $this->input->post('idPondasi'),
            'tiang'     => $this->input->post('idTiang'),
            'balok'     => $this->input->post('idBalok'),
            'total_nilai' =>$rlh,

            'no_kk'  => $no_kk,
            'dtks'  => $dtks,
            'catatan'  => $catatan



        );

        try {

            // upload foto

            $lama = $this->db
                    ->where('id', $id)
                    ->get('tradisional')
                    ->row();



            for ($i = 1; $i <= 4; $i++) {

                $field = 'foto'.$i;

                if (!empty($_FILES[$field]['name'])) {

                    $config['upload_path'] = './apigis/images/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['encrypt_name'] = true;
                    $config['max_size'] = 5120;
                    $config['file_name'] = $field . '_' . time() . '_' . uniqid();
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
            $update = $this->db->update('tradisional', $data);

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

    public function addrumahtradisional()
	{
		
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahTradisionalAdd',$data);
		$this->load->view('_partials/footer');

	}

    public function postRumahTradisional() 
    {


        //idterakhir
        $idRumahTerakhir = $this->rumahTradisionalModel->idRumahTerkahir()->result(); 
        if($idRumahTerakhir!=null) {
            $idnya=$idRumahTerakhir[0]->id+1;
        } else {
            $idnya=1;
        }

        $nik =  $this->input->post('idNik');



          //aladin
          $atap   = $this->input->post('idAtap');
          $lantai = $this->input->post('idLantai');
          $dinding = $this->input->post('idDinding');
 
          $kondisiAtap = $this->input->post('idKondisiAtap');
          $kondisiLantai = $this->input->post('idKondisiLantai');
          $kondisiDinding = $this->input->post('idKondisiDinding');
 
         //tinag
         $pondasi   = $this->input->post('idPondasi');
         $tiang = $this->input->post('idTiang');
         $balok = $this->input->post('idBalok');
  
          //rlth
          $hitung_luas = $this->input->post('idHitungLuas');
          $hitung_sanitasi     = $this->input->post('idHitungSinitasi');
          $hitung_airminun    = $this->input->post('idAirMinum');
          $letakLahan = $this->input->post('idLahan');
 
         //litlang
         $lat     = $this->input->post('lat');
         $longi     = $this->input->post('lng');
         $litlang = $lat.",".$longi;
         
        //tbambahan
        $no_kk   = $this->input->post('no_kk');
        $dtks   = $this->input->post('dtks');
        $catatan   = $this->input->post('catatan');


        //format idrumah
        $id_kec = $this->input->post('idKec');
        $rt     = $this->input->post('idRt');
        $rw     = $this->input->post('idRw');
        $id_desa = $this->input->post('idDesa');
        $idRumah = $id_kec.".".$id_desa.".".$rt.".".$rw.".".$idnya;


       //  hitung nilai
  

          //atap
          if($atap=="Sirap" ||$atap=="Asbes" || $atap=="Bambu" || $atap=="rumbia" || $atap=="Ijuk" ) {
            $nilaiAtap = 1;
        } else {
              if($kondisiAtap=="Baik" || $kondisiAtap=="Rusak Ringan"){
                  $nilaiAtap = 0;
              } else {
                  $nilaiAtap = 1;
              }
        }

        //lantai
        if($lantai=="Bambu" || $lantai=="Tanah") {
          $nilaiLantai = 1;
        } else {
            if($kondisiLantai=="Baik" || $kondisiLantai=="Rusak Ringan"){
                $nilaiLantai = 0;
            } else {
                $nilaiLantai = 1;
            }
        }


        //dinding
        if($dinding=="Sasak" ||$dinding=="Anyaman Bambu" || $dinding=="Triplek/Sejenisnya" ) {
          $nilaiDinding = 1;
          } else {
              if($kondisiDinding=="Baik" || $kondisiDinding=="Rusak Ringan"){
                  $nilaiDinding = 0;
              } else {
                  $nilaiDinding = 1;
              }
          }

           //nilai pondasi
        if($pondasi=="Patah" || $pondasi=="Amblas" ) {
            $nilaiPondasi = 1;
        } else {
            $nilaiPondasi = 0;
        }

        if($tiang=="Patah" || $tiang=="Keropos" ) {
            $nilaiTiang = 1;
        } else {
            $nilaiTiang = 0;
        }

        if($balok=="Patah" || $balok=="Keropos" ) {
            $nilaiBalok = 1;
        } else {
            $nilaiBalok = 0;
        }


        //nilai letak lahan
        if($letakLahan=="Kawasan Kumuh" || $letakLahan=="Rawan Bencana" ) {
            $nilaiLetakLahan = 1;
        } else {
            $nilaiLetakLahan = 0;
        }

        $rlh = $hitung_luas+$hitung_sanitasi+$hitung_airminun+$nilaiAtap+$nilaiLantai+$nilaiDinding+$nilaiPondasi+$nilaiTiang+$nilaiBalok+$nilaiLetakLahan;


          
        if($rlh >=6) {
            $status=0;
        } else {
            $status=1;
        }
        
        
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
                
                
    //              $data = array(
    //             'judul' => $this->input->post('judul'),
				// 'penulis' => $this->input->post('penulis'),
				// 'tahun' => $this->input->post('tahun'),
				// 'deskripsi' => $this->input->post('deskripsi'),
    //             'file' => $imageFile
    //             );
    
     $data = array(

                    'kategori' =>'rumah tradisional',
                    
        			'id_rumah'     => $idRumah,
                    'nama'   => $this->input->post('idNamaPemilik'),
                    'nik' => $this->input->post('idNik'),
                    'alamat' => $this->input->post('idAlamat'),
                    'id_kec' => $this->input->post('idKec'),
        			'id_desa' => $this->input->post('idDesa'),
        
        			'rt'     => $this->input->post('idRt'),
        			'rw'     => $this->input->post('idRw'),
                    'no_cagar'   => $this->input->post('idCagar'),
                    'tahun' => $this->input->post('idTahun'),
        			'jenis' => $this->input->post('idJenisRumah'),
                    'kontruksi' => $this->input->post('idKontruksi'),
                    'keaslian' => $this->input->post('idKeaslian'),
        
        			'luas'     => $this->input->post('idLuas'),
        			'kondisi'     => $this->input->post('idKondisi'),
        
        			//
        
                    'letak_lahan'   => $this->input->post('idLahan'),
                    'kepemilikan' => $this->input->post('idKepemilikan'),
                    'jumlah_kk' => $this->input->post('idJumlahKK'),
                    'jumlah_jiwa' => $this->input->post('idJumlahJiwa'),
        
        			'lat'     => $this->input->post('lat'),
        			'longi'     => $this->input->post('lng'),
                    'hitung_atap'   => $this->input->post('idAtap'),
                    'hitung_lantai' => $this->input->post('idLantai'),
                    'hitung_dinding' => $this->input->post('idDinding'),
                    'hitung_luas' => $this->input->post('idHitungLuas'),
        
        			'hitung_sanitasi'     => $this->input->post('idHitungSinitasi'),
        			'hitung_airminun'     => $this->input->post('idAirMinum'),
             
         
        
                    'status' => $status,
        
                    //foto
                    'foto1' => $namafoto1,
                    'foto2' => $namafoto2,
                    'foto3' => $namafoto3,
                    'foto4' => $namafoto4,
                    'user_id' => $this->session->userdata('userid'),
                    'verifikator_id' => $this->session->userdata('userid'),
                    'verif' => 1,
                    'date_create'  =>date("Y-m-d H:i:s"),
                    'litlang'  =>$litlang,
                    //update
                    'nilai_atap' =>$nilaiAtap,
                    'nilai_lantai' =>$nilaiLantai,
                    'nilai_dinding' => $nilaiDinding,
                    'nilai_letak_lahan' => $nilaiLetakLahan,
                    'nilai_pondasi' => $nilaiPondasi,
                    'nilai_tiang' => $nilaiTiang,
                    'nilai_balok' => $nilaiBalok,
                    'kondisi_atap'  => $kondisiAtap,
                    'kondisi_lantai'  => $kondisiLantai,
                    'kondisi_dinding'  => $kondisiDinding,
                    'pondasi'     => $this->input->post('idPondasi'),
                    'tiang'     => $this->input->post('idTiang'),
                    'balok'     => $this->input->post('idBalok'),
                    'total_nilai' =>$rlh,
        
                    //tambahah
                    'no_kk'  => $no_kk,
                    'dtks'  => $dtks,
                    'catatan'  => $catatan
                );
        
        
                
        
            $result = $this->rumahTradisionalModel->insertRumahTradisional($data);
        
            if($result) {
                $response = array(
                    'success'     => true,
    				'redirect'  => base_url('publikasi')
                );
               echo json_encode($response);
    
            } else {
    
                $response = array(
                    'success'     => false
                );
               echo json_encode($response);
                       
            }



    }

    public function cetakTradisionalPDF() 
    {

        $jenis = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        
        if($jenis=='all') {
            $data['rumah'] = $this->rumahTradisionalModel->getRumahTradisionalExprot()->result();

            // var_dump($data['rumah']);
            if($data['rumah'] != null ) {
                $html = $this->load->view('admin/rumahtradisionalpdf',$data,true);
                $mpdf = new Mpdf\Mpdf;
                $mpdf->WriteHTML($html);
                $mpdf->Output();    
            }

        } else if ($jenis=='lontiok')  {
            $data['rumah'] = $this->rumahTradisionalModel->getRumahTradisionalLontiokEksport()->result();
            
            // var_dump($data['rumah']);
            if($data['rumah'] != null ) {
                $html = $this->load->view('admin/rumahlontiokpdf',$data,true);
                $mpdf = new Mpdf\Mpdf;
                $mpdf->WriteHTML($html);
                $mpdf->Output();    
            }
           


        } else {

            
            $data['rumah'] = $this->rumahTradisionalModel->getRumahTradisionalPabungEksport()->result();
            
            if($data['rumah'] != null ) {
                // var_dump($data['rumah']);
                $html = $this->load->view('admin/rumahpabungpdf',$data,true);
                $mpdf = new Mpdf\Mpdf;
                $mpdf->WriteHTML($html);
                $mpdf->Output();    
            }

        }


    }


    public function cetak() 
    {

        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] =  $this->rumahTradisionalModel->getRumahTradisionalId($id)->result();

        $this->load->view('admin/rumahtradisionalcetak',$data);


    }
    

    public function exportExcelTradisional() 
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
		$sheet->setCellValue('A1', "DATA RUMAH TRADISIONAL"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:H1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "ID Rumah"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Nama Pemilik"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('F3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G3', "Jenis"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('H3', "RLTH/RTLH"); // Set kolom E3 dengan tulisan "ALAMAT"
		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
        $sheet->getStyle('A1')->applyFromArray($style_col);
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
        $sheet->getStyle('G3')->applyFromArray($style_col);
        $sheet->getStyle('H3')->applyFromArray($style_col);
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->rumahTradisionalModel->getRumahTradisionalExprot()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->id_rumah);
		$sheet->setCellValue('E'.$numrow, $data->nama);
		$sheet->setCellValue('F'.$numrow, $data->alamat);
        $sheet->setCellValue('G'.$numrow, $data->jenis);
        $sheet->setCellValue('H'.$numrow, $data->status=='1'?'RLH':'RTLH');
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
		$sheet->setTitle("Data Rumah Tradisional");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah Tradisional.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	
    public function exportExcelLontiok() 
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
		$sheet->setCellValue('A1', "DATA RUMAH LONTIOK"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:G1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "ID Rumah"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Nama Pemilik"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('F3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G3', "RLTH/RTLH"); // Set kolom E3 dengan tulisan "ALAMAT"
  
		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
        $sheet->getStyle('G3')->applyFromArray($style_col);
  
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->rumahTradisionalModel->getRumahTradisionalLontiokEksport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->id_rumah);
		$sheet->setCellValue('E'.$numrow, $data->nama);
		$sheet->setCellValue('F'.$numrow, $data->alamat);
        $sheet->setCellValue('G'.$numrow, $data->status=='1'?'RLH':'RTLH');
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
		$sheet->setTitle("Laporan Data Master");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah Lontiok.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	
    public function exportExcelPabung() 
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
		$sheet->setCellValue('A1', "DATA RUMAH PABUNG 5"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:G1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "ID Rumah"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Nama Pemilik"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('F3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('G3', "RLTH/RTLH"); // Set kolom E3 dengan tulisan "ALAMAT"
		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
        $sheet->getStyle('G3')->applyFromArray($style_col);
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->rumahTradisionalModel->getRumahTradisionalPabungEksport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->id_rumah);
		$sheet->setCellValue('E'.$numrow, $data->nama);
		$sheet->setCellValue('F'.$numrow, $data->alamat);
        $sheet->setCellValue('G'.$numrow, $data->status=='1'?'RLH':'RTLH');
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
		$sheet->setTitle("Laporan Data Rumah Pabung 5");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah pabung 5.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	





        
}
