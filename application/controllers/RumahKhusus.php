<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class RumahKhusus extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('rumahKhususModel');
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
		$this->load->view('admin/rumahKhusus',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataRumahKhusus()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahKhususModel->getDataRumahKhusus($postData);
        echo json_encode($response);	
	}

    

    public function getRumahKhususId()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['rumah'] = $this->rumahKhususModel->getRumahKhususId($id)->result();

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahKhususDetail',$data);
		$this->load->view('_partials/footer');

	}


	public function updateRumahKhusus() {

		$id = $this->input->post('idData');

       try {

            $data = array(
                
                'id_rumah'     => $this->input->post('idRumah'),
                'nama'   => $this->input->post('idNama'),
                'alamat' => $this->input->post('idAlamat'),
                'id_kec' => $this->input->post('idKec'),
                'id_desa' => $this->input->post('idDesa'),
                'rt'     => $this->input->post('idRt'),
                'rw'     => $this->input->post('idRw'),
                'nik'   => $this->input->post('idNik'),
        

                'tahun_bangun' => $this->input->post('idTahunBangun'),
                'sumber_dana'     => $this->input->post('idSumberDana'),
                'program'     => $this->input->post('idProgram'),

                'lat'     => $this->input->post('lat'),
                'longi'     => $this->input->post('lng'),

            );

             $lama = $this->db
                        ->where('id', $id)
                        ->get('khusus')
                        ->row();



            for($i=1;$i <=4 ; $i++) {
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
            $update = $this->db->update('khusus', $data);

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

       }


        

        
    }

    public function addrumahkhusus()
	{
		
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahKhususAdd',$data);
		$this->load->view('_partials/footer');

	}



    public function postRumahKhusus()
    {
        $this->db->trans_begin();

             //generate id terakhir
            $idRumahTerakhir = $this->rumahKhususModel->idRumahTerkahir()->result(); 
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
            
        try {

            $data = [
                 'kategori' =>'rumah khusus',    
                'id_rumah'     => $idRumah,
                'nama'   => $this->input->post('idNama'),
                'alamat' => $this->input->post('idAlamat'),
                'id_kec' => $this->input->post('idKec'),
                'id_desa' => $this->input->post('idDesa'),
                'rt'     => $this->input->post('idRt'),
                'rw'     => $this->input->post('idRw'),
                'nik'   => $this->input->post('idNik'),
                'tahun_bangun' => $this->input->post('idTahunBangun'),
                'sumber_dana'     => $this->input->post('idSumberDana'),
                'program'     => $this->input->post('idProgram'),
                'lat'     => $this->input->post('lat'),
                'longi'     => $this->input->post('lng'),
                'user_id' => $this->session->userdata('userid'),
                'verifikator_id' => $this->session->userdata('userid'),
                'verif' => 1,
                'date_create'  =>date("Y-m-d h:i")
            ];

 

            $uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
            $config['upload_path'] = $uploadPath;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 5120;
            $config['encrypt_name'] = true;

            $this->load->library('upload');

            // daftar field file
            $fileFields = [
                'foto1',
                'foto2',
                'foto3',
                'foto4'
            ];

            foreach ($fileFields as $field) {

                if (!empty($_FILES[$field]['name'])) {

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload($field)) {

                        $upload = $this->upload->data();
                        $data[$field] = $upload['file_name'];

                    } else {

                        throw new Exception($this->upload->display_errors('', ''));
                    }
                }
            }

            $this->db->insert('khusus', $data);

            if ($this->db->trans_status() === false) {
                throw new Exception('Gagal menyimpan data.');
            }

            $this->db->trans_commit();

            echo json_encode([
                'success' => true,
                'message' => 'Data berhasil disimpan.',
                'redirect' => base_url('rumahKhusus')
            ]);

        } catch (Exception $e) {

            $this->db->trans_rollback();

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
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
		$sheet->setCellValue('A1', "DATA RUMAH KHUSUS"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "ID"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Nama Pemilik"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('F3', "NIK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('G3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('H3', "Tahun"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('I3', "Sumber Dana"); // Set kolom E3 dengan tulisan "ALAMAT"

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
    
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->rumahKhususModel->getRumaKhususExport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->id_rumah);
		$sheet->setCellValue('E'.$numrow, $data->nama);
		$sheet->setCellValue('F'.$numrow, $data->nik);
        $sheet->setCellValue('G'.$numrow, $data->alamat);
		$sheet->setCellValue('H'.$numrow, $data->tahun_bangun);
		$sheet->setCellValue('I'.$numrow, $data->sumber_dana);
	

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

		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Rumah Khusus");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah Khusus.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	

    public function cetakKhususPDF() 
    {

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahKhususModel->getRumaKhususExport()->result();

        $html = $this->load->view('admin/rumahkhususpdf',$data,true);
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
        $data['rumah'] = $this->rumahKhususModel->getRumahKhususId($id)->result();
        $this->load->view('admin/rumahkhususcetak',$data);


    }

        
}
