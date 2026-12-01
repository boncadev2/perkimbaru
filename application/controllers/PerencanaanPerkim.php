<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class PerencanaanPerkim extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('PerencanaanPerkimModel');
        $this->load->model('menuModel');
    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['rumah'] = $this->PerencanaanPerkimModel->getDataPerencanaan()->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/perencanaanPerkim',$data);
		$this->load->view('_partials/footer');

	}

	public function perencanaanPerkimAdd()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);

		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/perencanaanPerkimAdd',$data);
		$this->load->view('_partials/footer');

	}
	// public function simpanPerencanaan(){
	    
	//     $uploadPath = $_SERVER['DOCUMENT_ROOT'] . "/apigis/images/";
    //     $config = [
    //         'upload_path'   => $uploadPath,
    //         'allowed_types' => 'jpg|jpeg|png|gif',
    //         'encrypt_name'  => true
    //     ];
        
    //     $this->load->library('upload');
        
    //     // FOTO 1
    //     $namafoto1 = null;
    //     if (!empty($_FILES['foto1']['name'])) {
    //         $this->upload->initialize($config);
    //         if ($this->upload->do_upload('foto1')) {
    //             $namafoto1 = $this->upload->data('file_name');
    //         }
    //     }
        
    //     // FOTO 2
    //     $namafoto2 = null;
    //     if (!empty($_FILES['foto2']['name'])) {
    //         $this->upload->initialize($config);
    //         if ($this->upload->do_upload('foto2')) {
    //             $namafoto2 = $this->upload->data('file_name');
    //         }
    //     }
        
    //     // FOTO 3
    //     $namafoto3 = null;
    //     if (!empty($_FILES['foto3']['name'])) {
    //         $this->upload->initialize($config);
    //         if ($this->upload->do_upload('foto3')) {
    //             $namafoto3 = $this->upload->data('file_name');
    //         }
    //     }
        
    //     // FOTO 4
    //     $namafoto4 = null;
    //     if (!empty($_FILES['foto4']['name'])) {
    //         $this->upload->initialize($config);
    //         if ($this->upload->do_upload('foto4')) {
    //             $namafoto4 = $this->upload->data('file_name');
    //         }
    //     }

        
        
    //     $data = [
    //         'polygon'       => $this->input->post('vertices'),
    //         'nama_dokumen'  => $this->input->post('nama_dokumen'),
    //         'jenis_dokumen' => $this->input->post('jenis_dokumen'),
    //         'tahun'         => $this->input->post('tahun'),
    //         'deskripsi'     => $this->input->post('deskripsi'),
    //         'nama_desa'     => $this->input->post('nama_desa'),
    //         'luas'          => $this->input->post('luas'),
    //         'nama_kawasan'  => $this->input->post('nama_kawasan'),
    //         'potensi'       => $this->input->post('potensi'),
    //         'no_sk'         => $this->input->post('no_sk'),
    //         'foto1'         => $namafoto1,
    //         'foto2'         => $namafoto2,
    //         'foto3'         => $namafoto3,
    //         'foto4'         => $namafoto4,
    //     ];
        
    //     $result = $this->PerencanaanPerkimModel->simpanPerencanaan($data);


      
    //    if ($result) {

    //         $idnya = $this->PerencanaanPerkimModel
    //                       ->getIdPerencanaan()
    //                       ->row()
    //                       ->id_perencanaan;
        
    //         $namaberkas = $this->input->post('namaberkas');
        
    //         $configPdf = [
    //             'upload_path'   => $uploadPath,
    //             'allowed_types' => 'pdf',
    //             'encrypt_name'  => true
    //         ];
        
    //         $i = 0;
    //         foreach ($namaberkas as $nama) {
        
    //             if (!empty($_FILES['berkaspdf_'.$i]['name'])) {
        
    //                 $this->upload->initialize($configPdf);
        
    //                 if ($this->upload->do_upload('berkaspdf_'.$i)) {
        
    //                     $file = $this->upload->data();
        
    //                     $dataBerkas = [
    //                         'nama_berkas'     => $nama,
    //                         'id_perencanaan' => $idnya,
    //                         'file_berkas'    => $file['file_name']
    //                     ];
        
    //                     $this->PerencanaanPerkimModel
    //                          ->simpanPerencanaanberkas($dataBerkas);
    //                 }
    //             }
        
    //             $i++;
    //         }
        
    //         echo json_encode([
    //             'success'  => true,
    //             'redirect' => base_url('PerencanaanPerkim')
    //         ]);
    //         return;
    //     }


	// }


	public function simpanPerencanaan()
	{

		
		$uploadPath = $_SERVER['DOCUMENT_ROOT'] . "/apigis/images/";

		$configImage = [
			'upload_path'   => $uploadPath,
			'allowed_types' => 'jpg|jpeg|png|gif',
			'encrypt_name'  => true
		];

		$configPdf = [
			'upload_path'   => $uploadPath,
			'allowed_types' => 'pdf',
			'encrypt_name'  => true
		];

		$this->load->library('upload');

		// ==========================
		// UPLOAD FOTO 1 - 4
		// ==========================

		$foto = [];

		for ($i = 1; $i <= 4; $i++) {

			$foto['foto' . $i] = null;

			if (!empty($_FILES['foto' . $i]['name'])) {

				$this->upload->initialize($configImage);

				if ($this->upload->do_upload('foto' . $i)) {

					$foto['foto' . $i] =
						$this->upload->data('file_name');

				} else {

					echo json_encode([
						'success' => false,
						'message' => strip_tags(
							$this->upload->display_errors()
						)
					]);
					return;
				}
			}
		}

		// ==========================
		// DATA PERENCANAAN
		// ==========================

		$data = [
			'polygon'       => $this->input->post('vertices'),
			'nama_dokumen'  => $this->input->post('nama_dokumen'),
			'jenis_dokumen' => $this->input->post('jenis_dokumen'),
			'tahun'         => $this->input->post('tahun'),
			'deskripsi'     => $this->input->post('deskripsi'),
			'nama_desa'     => $this->input->post('nama_desa'),
			'luas'          => $this->input->post('luas'),
			'nama_kawasan'  => $this->input->post('nama_kawasan'),
			'potensi'       => $this->input->post('potensi'),
			'no_sk'         => $this->input->post('no_sk'),
			'foto1'         => $foto['foto1'],
			'foto2'         => $foto['foto2'],
			'foto3'         => $foto['foto3'],
			'foto4'         => $foto['foto4'],
		
		];

		// ==========================
		// TRANSACTION
		// ==========================

		$this->db->trans_begin();

		$this->db->insert('perencanaan_perkim', $data);

		$idPerencanaan = $this->db->insert_id();

		if (!$idPerencanaan) {

			$this->db->trans_rollback();

			echo json_encode([
				'success' => false,
				'message' => 'Gagal menyimpan data perencanaan'
			]);
			return;
		}

		// ==========================
		// UPLOAD PDF DINAMIS
		// ==========================

		$namaberkas = $this->input->post('namaberkas');

		if (!empty($_FILES['berkaspdf']['name'])) {

			$jumlahFile = count($_FILES['berkaspdf']['name']);

			for ($i = 0; $i < $jumlahFile; $i++) {

				if (empty($_FILES['berkaspdf']['name'][$i])) {
					continue;
				}

				$_FILES['file']['name']     = $_FILES['berkaspdf']['name'][$i];
				$_FILES['file']['type']     = $_FILES['berkaspdf']['type'][$i];
				$_FILES['file']['tmp_name'] = $_FILES['berkaspdf']['tmp_name'][$i];
				$_FILES['file']['error']    = $_FILES['berkaspdf']['error'][$i];
				$_FILES['file']['size']     = $_FILES['berkaspdf']['size'][$i];

				$this->upload->initialize($configPdf);

				if ($this->upload->do_upload('file')) {

					$file = $this->upload->data();

					$dataBerkas = [
						'id_perencanaan' => $idPerencanaan,
						'nama_berkas'    => $namaberkas[$i] ?? '',
						'file_berkas'    => $file['file_name']
					];

					$this->db->insert(
						'lampiran_perencanaan',
						$dataBerkas
					);

				} else {

					$this->db->trans_rollback();

					echo json_encode([
						'success' => false,
						'message' => strip_tags(
							$this->upload->display_errors()
						)
					]);
					return;
				}
			}
		}

		// ==========================
		// COMMIT / ROLLBACK
		// ==========================

		if ($this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			echo json_encode([
				'success' => false,
				'message' => 'Gagal menyimpan data'
			]);

		} else {

			$this->db->trans_commit();

			echo json_encode([
				'success'  => true,
				'message'  => 'Data berhasil disimpan',
				'redirect' => base_url('PerencanaanPerkim')
			]);
		}
	}


	//update
	// public function updatePerencanaan(){

		
	// 	$id = $this->input->post('id_perencanaan');
        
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
        


	// 	$data = array(
	// 		'polygon' => $this->input->post('vertices'),
	// 		'nama_dokumen' => $this->input->post('nama_dokumen'),
	// 		'jenis_dokumen' => $this->input->post('jenis_dokumen'),
	// 		'tahun' => $this->input->post('tahun'),
	// 		'deskripsi' => $this->input->post('deskripsi'),
	// 		'nama_desa' => $this->input->post('nama_desa'),
	// 		'luas' => $this->input->post('luas'),
	// 		'nama_kawasan' => $this->input->post('nama_kawasan'),
	// 		'potensi' => $this->input->post('potensi'),
	// 		'no_sk' => $this->input->post('no_sk'),
	// 		"foto1" => $namafoto1,
	// 		"foto2" => $namafoto2,
	// 		"foto3" => $namafoto3,
	// 		"foto4" => $namafoto4,
	// 	);
			
			


	// 	$result = $this->PerencanaanPerkimModel->updatePerencanaan($data,$id);

    //     if($result) {
        
	// 		$data2 = array();
	// 		$i=0;
			
			
    // 		$namaberkas = $this->input->post('namaberkas');
    
	// 	    $jml_lampiran = count($namaberkas);
		    
	// 	   if (!empty($namaberkas)){
		        
    // 		         // Upload file to server
    //             $uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
    //             $config['upload_path'] = $uploadPath;
    //             $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        
    //             // Load and initialize upload library
    //             $this->load->library('upload', $config);
    //             $this->upload->initialize($config);
                
    //             foreach ($namaberkas as $i => $nama) {

    //                 if (!empty($_FILES['berkaspdf_'.$i]['name'])) {
                
    //                     if ($this->upload->do_upload('berkaspdf_'.$i)) {
                
    //                         $file = $this->upload->data();
                
    //                         if ($nama != "") {
    //                             $data2 = [
    //                                 'nama_berkas'     => $nama,
    //                                 'id_perencanaan' => $id,
    //                                 'file_berkas'    => $file['file_name']
    //                             ];
    //                             $this->PerencanaanPerkimModel->simpanPerencanaanberkas($data2);
    //                         }
    //                     }
    //                 }
    //             }


        
    //             // foreach($namaberkas as $x) 
    //             // {
                    
    //             //     $this->upload->do_upload('berkaspdf_'.$i); //upload file
    //             //     $data5 = array('upload_data2' => $this->upload->data()); //ambil file name yang diupload
    //             //     $berkaspdf= $data5['upload_data2']['file_name']; //set file name ke variable image
                
    //             //         if(!$x=="") {
    //             //                     	$data2 = array("nama_berkas" => $namaberkas[$i],
    //     								// "id_perencanaan" => $id,
    //     								//  "file_berkas" => $berkaspdf);
    //     								//  $result2 = $this->PerencanaanPerkimModel->simpanPerencanaanberkas($data2);
    //             //         }

        
    //             //     $i++;
                        
                    
    //             // }
		        
	// 	    }
			

    //         $response = array(
    //             'success'     => true,
	// 			'redirect'  => base_url('PerencanaanPerkim/getPerencanaanDetail/').$id,
	// 			);

    //     } else {

    //         $response = array(
    //             'success'     => false
    //         );
                   
    //     }
       

    //     echo json_encode($response);	


	// }

	public function updateperencanaan()
{
    $id = $this->input->post('id_perencanaan');

    $uploadPath = $_SERVER['DOCUMENT_ROOT']."/apigis/images/";

    $config = [
        'upload_path'   => $uploadPath,
        'allowed_types' => 'jpg|jpeg|png|gif|pdf',
        'encrypt_name'  => true
    ];

    $this->load->library('upload');

    $data = [

        'nama_dokumen'  => $this->input->post('nama_dokumen'),
        'jenis_dokumen' => $this->input->post('jenis_dokumen'),
        'tahun'         => $this->input->post('tahun'),
        'deskripsi'     => $this->input->post('deskripsi'),
        'nama_desa'     => $this->input->post('nama_desa'),
        'luas'          => $this->input->post('luas'),
        'polygon'       => $this->input->post('vertices'),
        'nama_kawasan'  => $this->input->post('nama_kawasan'),
        'potensi'       => $this->input->post('potensi'),
        'no_sk'         => $this->input->post('no_sk')
    ];

    // upload foto 1-4
    for($i=1;$i<=4;$i++){

        if(!empty($_FILES['foto'.$i]['name'])){

            $this->upload->initialize($config);

            if($this->upload->do_upload('foto'.$i)){

                $upload = $this->upload->data();

                $data['foto'.$i] = $upload['file_name'];
            }
        }
    }

    $this->db->where('id_perencanaan',$id);
    $update = $this->db->update('perencanaan_perkim',$data);

    // upload lampiran baru
    if(isset($_FILES['berkaspdf'])){

        $jumlah = count($_FILES['berkaspdf']['name']);

        for($i=0;$i<$jumlah;$i++){

            if($_FILES['berkaspdf']['name'][$i] != ''){

                $_FILES['file']['name'] =
                    $_FILES['berkaspdf']['name'][$i];

                $_FILES['file']['type'] =
                    $_FILES['berkaspdf']['type'][$i];

                $_FILES['file']['tmp_name'] =
                    $_FILES['berkaspdf']['tmp_name'][$i];

                $_FILES['file']['error'] =
                    $_FILES['berkaspdf']['error'][$i];

                $_FILES['file']['size'] =
                    $_FILES['berkaspdf']['size'][$i];

                $configPdf = [
                    'upload_path'   => $uploadPath,
                    'allowed_types' => 'pdf',
                    'encrypt_name'  => true
                ];

                $this->upload->initialize($configPdf);

                if($this->upload->do_upload('file')){

                    $file = $this->upload->data();

                    $this->db->insert(
                        'lampiran_perencanaan',
                        [
                            'id_perencanaan'=>$id,
                            'nama_berkas'=>$this->input->post('namaberkas')[$i],
                            'file_berkas'=>$file['file_name']
                        ]
                    );
                }
            }
        }
    }

    echo json_encode([
        'success'=>$update
    ]);
}

	public function getPerencanaanDetail()
	{
		$id = $this->uri->segment(3);
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['rumah'] = $this->PerencanaanPerkimModel->getDataPerencanaanId($id)->result();
		$data['lampiran'] = $this->PerencanaanPerkimModel->getPerencanaanLampiran($id)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/perencanaanPerkimDetail',$data);
		$this->load->view('_partials/footer');
	}


	public function getPolygon()
	{
        $id = $this->input->post('id');
        $result = $this->PerencanaanPerkimModel->getpolygon($id)->result();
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
	

	public function getRekapKawasan()
	{
		$jenis = $this->uri->segment(3);
		$jenis = str_replace('%20',' ',$jenis);
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['rumah'] = $this->PerencanaanPerkimModel->getDataPerencanaanJenis($jenis)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/perencanaanPerkimRekap',$data);
		$this->load->view('_partials/footer');
	}
	


	public function getPerencanaanRekapDetail()
	{
		$id = $this->uri->segment(3);
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['rumah'] = $this->PerencanaanPerkimModel->getDataPerencanaanId($id)->result();
		$data['lampiran'] = $this->PerencanaanPerkimModel->getPerencanaanLampiran($id)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/perencanaanPerkimRekapDetail',$data);
		$this->load->view('_partials/footer');
	}


	public function hapusLampiran()
	{
		$id = $this->input->post('id');
        $result = $this->PerencanaanPerkimModel->hapusLampiran($id);

        if($result) {
            $response = array(
                'success'     => true,
               
            );

        } else {

            $response = array(
                'success'     => false
            );
        }
		// var_dump($id);
        echo json_encode($response);
    }

	public function hapusData()
	{
		$id = $this->input->post('id');
        $result = $this->PerencanaanPerkimModel->hapusData($id);

        if($result) {
            $response = array(
                'success'     => true,
				'redirect' => base_url('PerencanaanPerkim')
               
            );

        } else {

            $response = array(
                'success'     => false
            );
        }
		// var_dump($id);
        echo json_encode($response);
    }


	
	public function exportExcelPerencanaanPerkim() 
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
		$sheet->setCellValue('A1', "PERENCANAAN DAN STUDI / KAJIAN"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Jenis Dokument"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Nama Dokumen"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "Deskripsi"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Tahun"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('F3', "Lampiran"); // Set kolom E3 dengan tulisan "ALAMAT"
      
		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
      
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->PerencanaanPerkimModel->getDataPerencanaan()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->jenis_dokumen);
		$sheet->setCellValue('C'.$numrow, $data->nama_dokumen);
		$sheet->setCellValue('D'.$numrow, $data->deskripsi);
		$sheet->setCellValue('E'.$numrow, $data->tahun);
		$sheet->setCellValue('F'.$numrow, $data->lampiranall);
      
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
		$sheet->setTitle("Perencaan Perkin");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Perencanaan Perkim.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	

	
	public function exportExcelPerencanaanPerkimRekap() 
    {


        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$jenis = $this->uri->segment(3);
		$jenis = str_replace('%20',' ',$jenis);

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
		$sheet->setCellValue('A1', "Rekapitulasi Kawasan Prioritas Pembangunan"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Nama SK"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Lokasi"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "Tahun"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Lampiran"); // Set kolom E3 dengan tulisan "ALAMAT"

      
		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        
      
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya

		
        $rumah = $this->PerencanaanPerkimModel->getDataPerencanaanJenis($jenis)->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_dokumen);
		$sheet->setCellValue('C'.$numrow, $data->nama_kawasan);
		$sheet->setCellValue('D'.$numrow, $data->tahun);
		$sheet->setCellValue('E'.$numrow, $data->lampiranall);
		
      
		// Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
		$sheet->getStyle('A'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('B'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('C'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('D'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('E'.$numrow)->applyFromArray($style_row);
	
    
		$no++; // Tambah 1 setiap kali looping
		$numrow++; // Tambah 1 setiap kali looping
		}

		//Set width kolom
		$sheet->getColumnDimension('A')->setWidth(5); // Set width kolom A
		$sheet->getColumnDimension('B')->setWidth(15); // Set width kolom B
		$sheet->getColumnDimension('C')->setWidth(25); // Set width kolom C
		$sheet->getColumnDimension('D')->setWidth(20); // Set width kolom D
		$sheet->getColumnDimension('E')->setWidth(30); // Set width kolom E
		
    
		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Rekap Perencaan Perkin");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rekap Perencanaan Perkim.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	
	
        
}
