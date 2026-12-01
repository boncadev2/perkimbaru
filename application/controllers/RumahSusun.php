<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class RumahSusun extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('rumahSusunModel');
        $this->load->model('menuModel');
    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahSusun',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataRumahSusun()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahSusunModel->getDataRumahSusun($postData);
        echo json_encode($response);	
	}

    

    public function getRumahSusunId()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['rumah'] = $this->rumahSusunModel->getRumahSusunId($id)->result();

        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/rumahSusunDetail',$data);
            $this->load->view('_partials/footer');
    
        } else {

            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');
    
        }


	}


	public function updateRumahSusun() {

		$id = $this->input->post('idData');


        

        $data = array(
            
			'id_rumah'     => $this->input->post('idRumah'),
            'nama_lembaga'   => $this->input->post('idLembaga'),
            'alamat' => $this->input->post('idAlamat'),
            'id_kec' => $this->input->post('idKec'),
			'id_desa' => $this->input->post('idDesa'),
			'rt'     => $this->input->post('idRt'),
			'rw'     => $this->input->post('idRw'),
            'imb'   => $this->input->post('idImb'),
            'slf' => $this->input->post('idSlf'),

			'tahun_bangun' => $this->input->post('idTahunBangun'),
            'biaya_pembangunan' => str_replace('.', '', $this->input->post('idBiaya')),
            'serah_terima' => $this->input->post('idSerahTerima'),
			'sumber_dana'     => $this->input->post('idSumberDana'),
			'program'     => $this->input->post('idProgram'),

			//

            'jumlah_lantai'   => $this->input->post('idJumlahLantai'),
            'luas' => $this->input->post('idLuas'),
            'jumlah_kamar' => $this->input->post('idJumlahKamar'),

			'lat'     => $this->input->post('lat'),
			'longi'     => $this->input->post('lng'),
            'kapasitas'   => $this->input->post('idKapasitas'),
            'jenis_rusun'   => $this->input->post('idJenisRusun'),
            'pengguna'   => $this->input->post('idPengguna'),

        );

        try {

            $lama = $this->db
                        ->where('id', $id)
                        ->get('susun')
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
            $update = $this->db->update('susun', $data);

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



        }catch(Exception $e) {

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

        
    }

    public function addrumahsusun()
	{
		
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahSusunAdd',$data);
		$this->load->view('_partials/footer');

	}


    public function postRumahSusun() 
    {


        //idterakhir
        $idRumahTerakhir = $this->rumahSusunModel->idRumahTerkahir()->result(); 
        if($idRumahTerakhir!=null) {
            $idnya=$idRumahTerakhir[0]->id+1;
        } else {
            $idnya=1;
        }



        //format idrumah
        $id_kec = $this->input->post('idKec');
        $rt     = $this->input->post('idRt');
        $rw     = $this->input->post('idRw');
        $id_desa = $this->input->post('idDesa');
        
        $idRumah = $id_kec.".".$id_desa.".".$rt.".".$rw.".".$idnya;


        $uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
        $config['upload_path'] = $uploadPath;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';

        // Load and initialize upload library
        $this->load->library('upload', $config);
        // $this->upload->initialize($config);

        // Upload file to server
    
        $this->upload->do_upload("foto1"); 
        $data1 = array('upload_data' => $this->upload->data()); 
        $namafoto1= $data1['upload_data']['file_name'];
        
        $this->upload->do_upload("foto2"); 
        $data2 = array('upload_data' => $this->upload->data()); 
        $namafoto2= $data2['upload_data']['file_name']; 
        
        $this->upload->do_upload("foto3"); 
        $data3 = array('upload_data' => $this->upload->data()); 
        $namafoto3= $data3['upload_data']['file_name']; 
        
        $this->upload->do_upload("foto4"); 
        $data4 = array('upload_data' => $this->upload->data()); 
        $namafoto4= $data4['upload_data']['file_name']; 
        
                
                




      

        $data = array(

            'kategori' =>'rumah susun',
            
			'id_rumah'     => $idRumah,
            'nama_lembaga'   => $this->input->post('idLembaga'),
            'alamat' => $this->input->post('idAlamat'),
            'id_kec' => $this->input->post('idKec'),
			'id_desa' => $this->input->post('idDesa'),
			'rt'     => $this->input->post('idRt'),
			'rw'     => $this->input->post('idRw'),
            'imb'   => $this->input->post('idImb'),
            'slf' => $this->input->post('idSlf'),

			'tahun_bangun' => $this->input->post('idTahunBangun'),
            'biaya_pembangunan' => str_replace('.', '', $this->input->post('idBiaya')),
            
            'serah_terima' => $this->input->post('idSerahTerima'),
			'sumber_dana'     => $this->input->post('idSumberDana'),
			'program'     => $this->input->post('idProgram'),

			//

            'jumlah_lantai'   => $this->input->post('idJumlahLantai'),
            'luas' => $this->input->post('idLuas'),
            'jumlah_kamar' => $this->input->post('idJumlahKamar'),

			'lat'     => $this->input->post('lat'),
			'longi'     => $this->input->post('lng'),
            'kapasitas'   => $this->input->post('idKapasitas'),

            'pengguna'   => $this->input->post('idPengguna'),
            'jenis_rusun'   => $this->input->post('idJenisRusun'),



            //foto
            'foto1' => $namafoto1,
            'foto2' => $namafoto2,
            'foto3' => $namafoto3,
            'foto4' => $namafoto4,
            'user_id' => $this->session->userdata('userid'),
            'verifikator_id' => $this->session->userdata('userid'),
            'verif' => 1,
            'date_create'  =>date("Y-m-d H:i:s")
        );

     

        $result = $this->rumahSusunModel->insertRumahSusun($data);

        if($result !== false){
            $response = array(
                'success'     => true,
                'data' =>$result
            );
    
        }else{
            $response = array(
                'success'     => false,
     
            );
        }



        echo json_encode($response);	

    }


    public function exportExcel() 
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
		$sheet->setCellValue('A1', "DATA RUMAH SUSUN"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Lembaga Penerima"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Pengguna"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "Alamat"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Jenis Rusun"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('F3', "Jumlah Lantai"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('G3', "Jumlah Kamar"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('H3', "Kapasitas"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('I3', "Biaya Pembangunan"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('J3', "Tahun Pembangunan"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('K3', "Serah Terima Aset"); // Set kolom E3 dengan tulisan "ALAMAT"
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
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->rumahSusunModel->getRumaSusunExport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_lembaga);
		$sheet->setCellValue('C'.$numrow, $data->pengguna);
		$sheet->setCellValue('D'.$numrow, $data->alamat);
		$sheet->setCellValue('E'.$numrow, $data->jenis_rusun);
		$sheet->setCellValue('F'.$numrow, $data->jumlah_lantai);
        $sheet->setCellValue('G'.$numrow, $data->jumlah_kamar);
		$sheet->setCellValue('H'.$numrow, $data->kapasitas);
		$sheet->setCellValue('I'.$numrow, $data->biaya_pembangunan);
		$sheet->setCellValue('J'.$numrow, $data->tahun_bangun);
		$sheet->setCellValue('K'.$numrow, $data->serah_terima);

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
        $sheet->getColumnDimension('K')->setWidth(30); // Set width kolom E
		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Rumah Susun");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah Susun.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	

    
	public function cetakSusunPDF() 
    {

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahSusunModel->getRumaSusunExport()->result();;

        $html = $this->load->view('admin/rumahsusunpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }

    public function cetak() 
    {

        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->rumahSusunModel->getRumahSusunId($id)->result();

        $this->load->view('admin/rumahsusuncetak',$data);


    }

        
}
