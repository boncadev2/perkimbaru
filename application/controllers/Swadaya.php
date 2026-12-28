<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class Swadaya extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('rumahUmumModel');
        $this->load->model('menuModel');

    }

	public function index()
	{
	    $hasil= null;
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
      
		$tahun = $this->rumahUmumModel->getTahun()->result();
        $options_value = [];
        foreach ($tahun as $x) {
            $hasil = $this->rumahUmumModel->getTahunData($x->tahun)->result();
            $options_value[] = [
                "tahun" => $x->tahun, // some_value
                "data" =>  $hasil // some_value
              ];
          }
          
          if($hasil!=null) {
         $data['tahun'] = $options_value;
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/swadayaRekap',$data);
		$this->load->view('_partials/footer');

          } else {
              
        $data['tahun'] = $options_value;
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/swadayaRekapKosong',$data);
		$this->load->view('_partials/footer');

          }



	}

    public function rtlh()
	{
        if (!$this->session->userdata('isLogin')) {
            $this->load->helper('public_housing');
            render_public_housing_summary('Rekap Rumah Tidak Layak Huni', 'rumah', ['r.status' => 0]);
            return;
        }

		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/swadayaRtlh',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataRTLH()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahUmumModel->getDataRTLH($postData);
        echo json_encode($response);	
	}

    public function getrtlhid()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['rumah'] = $this->rumahUmumModel->getrtlhid($id)->result();
        if (!$data['rumah']) {
            show_404();
        }

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/swadayaDetail',$data);
		$this->load->view('_partials/footer');

	}


	public function postSwadaya() {

		$idRumah = $this->input->post('idRumah');
        $data = array(
            
			'id_rumah'     => $this->input->post('idRumah'),
            'kategori'   => $this->input->post('idKategori'),
            'jenis' => $this->input->post('idJenisSwadaya'),
            'jumlah_dana' => str_replace('.', '', (string)$this->input->post('jumlahDana')),
            'tahun' => $this->input->post('idTahun'),
            'sumber_dana' => $this->input->post('idSumberDana'),
            'program' => $this->input->post('idProgram'),
			

        );

        $response = $this->saveSwadaya(function () use ($idRumah, $data) {
            $rumah = $this->db->query('SELECT id FROM rumah WHERE id = ? AND status = 0 FOR UPDATE', [$idRumah])->row();
            if (!$rumah) {
                throw new DomainException('Data RTLH tidak ditemukan atau sudah diproses.');
            }
            if (!$this->rumahUmumModel->updateSwadaya($idRumah) || !$this->rumahUmumModel->insertSwadaya($data)) {
                throw new RuntimeException('Kesalahan penyimpanan peningkatan kualitas.');
            }
            return ['success' => true, 'data' => $data, 'redirect' => base_url('swadaya/rtlh')];
        });
        echo json_encode($response);	
    }
    
	public function postSwadayaPB() {

        $this->output->set_content_type('application/json');
        if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            echo json_encode(['success' => false, 'message' => 'Kiriman foto tidak dapat diterima. Coba pilih foto yang lebih kecil.']);
            return;
        }

        $lat = $this->input->post('lat');
        $longi = $this->input->post('lng');
        $litlang = $lat . ',' . $longi;
        $no_kk = $this->input->post('no_kk');
        $dtks = $this->input->post('dtks');

        //format idrumah
        $id_kec = $this->input->post('idKec');
        $rt     = $this->input->post('idRt');
        $rw     = $this->input->post('idRw');
        $id_desa = $this->input->post('idDesa');
        $prefix = $id_kec . '.' . $id_desa . '.' . $rt . '.' . $rw . '.';

        $response = $this->saveSwadaya(function (&$newFiles) use ($prefix, $litlang, $no_kk, $dtks) {
			$data = array(

				'kategori' =>'rumah umum',
				'id_rumah' => $prefix . bin2hex(random_bytes(6)),
				'nama'   => $this->input->post('idNamaPemilik'),
				'nik' => $this->input->post('idNik'),
				'alamat' => $this->input->post('idAlamat'),
				'id_kec' => $this->input->post('idKec'),
				'id_desa' => $this->input->post('idDesa'),
				
				'rt'     => $this->input->post('idRt'),
				'rw'     => $this->input->post('idRw'),
				'imb'   => $this->input->post('idImb'),
				'slf' => $this->input->post('idSlf'),
				'jenis' => $this->input->post('idJenisRumah'),
				'kontruksi' => $this->input->post('idKontruksi'),
				'hunian' => $this->input->post('idHunian'),
		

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
			
		

				'status' => 1,


				'user_id' => $this->session->userdata('userid'),
				'verifikator_id' => $this->session->userdata('userid'),
				'verif' => 1,
				'date_create'  =>date("Y-m-d H:i:s"),
				'litlang'  =>$litlang,
				


				//tambahah
				'no_kk'  => $no_kk,
				'dtks'  => $dtks,
				'swadaya'  =>1,
				

		
			);


				
            if (!$this->rumahUmumModel->insertRumahUmum($data)) {
                throw new RuntimeException('Gagal menyimpan data rumah.');
            }
            $id = $this->db->insert_id();
            if (!$this->db->where('id', $id)->update('rumah', ['id_rumah' => $prefix . $id])) {
                throw new RuntimeException('Gagal menetapkan nomor rumah.');
            }

            $detail = [
                'id_rumah' => $id,
                'kategori' => 'rumah umum',
                'jenis' => $this->input->post('idJenisSwadaya'),
                'jumlah_dana' => str_replace('.', '', (string)$this->input->post('jumlahDana')),
                'tahun' => $this->input->post('idTahun'),
                'sumber_dana' => $this->input->post('idSumberDana'),
                'program' => $this->input->post('idProgram'),
                'status_swadaya' => 1,
            ];
            for ($i = 1; $i <= 4; $i++) {
                $detail['fotobaru' . $i] = $this->uploadSwadayaPhoto('foto' . $i, $newFiles, 'Gambar ' . $i);
            }
            if (!$this->rumahUmumModel->insertSwadaya($detail)) {
                throw new RuntimeException('Gagal menyimpan detail Swadaya.');
            }
            return ['success' => true, 'message' => 'Data berhasil disimpan'];
        });
        echo json_encode($response);
    }

    private function uploadSwadayaPhoto($field, array &$newFiles, $requiredLabel = null)
    {
        $error = $_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) {
            if ($requiredLabel !== null) {
                throw new DomainException($requiredLabel . ' belum diunggah.');
            }
            return '';
        }
        if ($requiredLabel !== null && in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            throw new DomainException($requiredLabel . ' melebihi batas ukuran unggahan server.');
        }
        $config = [
            'upload_path' => FCPATH . 'apigis/images/',
            'allowed_types' => 'jpg|jpeg|png|webp',
            'encrypt_name' => true,
            'file_ext_tolower' => true,
            'max_size' => 5120,
        ];
        $this->load->library('upload');
        $this->upload->initialize($config);
        if (!$this->upload->do_upload($field)) {
            $message = $this->upload->display_errors('', '');
            throw new DomainException($requiredLabel === null ? $message : $requiredLabel . ' gagal diunggah. ' . $message);
        }
        $photo = $this->upload->data();
        $newFiles[] = $photo['full_path'];
        return $photo['file_name'];
    }

    private function saveSwadaya(callable $write)
    {
        $newFiles = [];
        $debug = $this->db->db_debug;
        $this->db->db_debug = false;
        try {
            if (!$this->db->trans_begin()) {
                throw new RuntimeException('Gagal memulai transaksi Swadaya.');
            }
            $response = $write($newFiles);
            if (!$this->db->trans_status() || !$this->db->trans_commit()) {
                throw new RuntimeException('Gagal menyimpan transaksi Swadaya.');
            }
            return $response;
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            foreach ($newFiles as $path) {
                if (is_file($path)) {
                    unlink($path);
                }
            }
            if (!($e instanceof DomainException)) {
                log_message('error', $e->getMessage());
            }
            return ['success' => false, 'message' => $e instanceof DomainException
                ? $e->getMessage() : 'Gagal menyimpan data Swadaya.'];
        } finally {
            $this->db->db_debug = $debug;
        }
    }


    public function pembangunanbaru()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/swadayaPembangunanBaru',$data);
		$this->load->view('_partials/footer');

	}
	
	public function addRumahPembangunanBaru()
	{
	    $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['jenis'] ='Pembangunan Baru';
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/swadayaAdd',$data);
		$this->load->view('_partials/footer');
	}
	
	

    public function getDataPembangunanBaru()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahUmumModel->getDataPembangunanBaru($postData);
        echo json_encode($response);	
	}

    public function getPembangunanBaruId()
    {
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['rumah'] = $this->rumahUmumModel->getPembangunanBaruId($id)->result();

        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/swadayaDetailPembangunanBaru',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');
        }


    }

    public function updateRumahPembangunanBaru() {

		
			$id = $this->input->post('idData');
			$status = $this->input->post('idStatus');
		

            $data = array(
                //
                'jumlah_dana' =>  str_replace('.','',$this->input->post('idjumlahDana')),
                'tahun' => $this->input->post('idTahunDibangun'),
                'sumber_dana' => $this->input->post('idSumberDana'),
                'program' => $this->input->post('idProgram'),
                'status_swadaya' => $status,
    
            );


            $oldFiles = [];
            $response = $this->saveSwadaya(function (&$newFiles) use ($id, $data, &$oldFiles) {
                $row = $this->db->query('SELECT * FROM swadaya WHERE id_detail = ? FOR UPDATE', [$id])->row();
                if (!$row) {
                    throw new DomainException('Data Swadaya tidak ditemukan.');
                }
                for ($i = 1; $i <= 4; $i++) {
                    $field = 'fotobaru' . $i;
                    $photo = $this->uploadSwadayaPhoto($field, $newFiles);
                    if ($photo !== '') {
                        $data[$field] = $photo;
                        $oldFiles[] = (string)$row->$field;
                    }
                }
                if (!$this->db->where('id_detail', $id)->update('swadaya', $data)) {
                    throw new RuntimeException('Gagal memperbarui detail Swadaya.');
                }
                return ['success' => true, 'message' => 'Data berhasil diperbarui.'];
            });
            if ($response['success']) {
                foreach ($oldFiles as $file) {
                    if ($file !== '' && $file === basename($file) && $file !== 'noimage.jpeg') {
                        $path = FCPATH . 'apigis/images/' . $file;
                        if (is_file($path)) {
                            unlink($path);
                        }
                    }
                }
            }
            echo json_encode($response);
    }


    public function peningkatankualitas()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/swadayaPeningkatanKualitas',$data);
		$this->load->view('_partials/footer');

	}
	
		public function addPeningkatanKualitas()
    	{
    	    $userId=  $this->session->userdata('userid');
    		$data['user'] = $this->userModel->getDataSession($userId)->result();
            $data['jenis'] = 'Peningkatan Kualitas';
            $data['menus'] = $this->menuModel->getMenuByUser($userId);
            
    		$this->load->view('_partials/header');
    		$this->load->view('_partials/navbar',$data);
    		$this->load->view('_partials/sidebar',$data);
    		$this->load->view('admin/swadayaAdd',$data);
    		$this->load->view('_partials/footer');
    	}
	

    public function getDataPeningkatanKualitas()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahUmumModel->getDataPeningkatanKualitas($postData);
        echo json_encode($response);	
	}

    public function getPeningkatanKualitasId()
    {
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['rumah'] = $this->rumahUmumModel->getPeningkatanKualitasId($id)->result();

        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/swadayaDetailPeningkatanKualitas',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');
        }



    }

    public function exportExcelPembangunanBaru() 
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
		$sheet->setCellValue('A1', "DATA RUMAH PEMBANGUNAN BARU"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Desa"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('D3', "Nama Pemilik"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('E3', "NIK"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('F3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G3', "Tahun"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('H3', "Dana"); // Set kolom E3 dengan tulisan "ALAMAT"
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


        $rumah = $this->rumahUmumModel->exportExcelPembangunanBaru()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_desa);
		$sheet->setCellValue('C'.$numrow, $data->nama);
		$sheet->setCellValue('D'.$numrow, $data->nik);
		$sheet->setCellValue('E'.$numrow, $data->alamat);
		$sheet->setCellValue('F'.$numrow, $data->tahun);
		$sheet->setCellValue('G'.$numrow, $data->jumlah_dana);
		$sheet->setCellValue('H'.$numrow, $data->sumber_dana);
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
		$sheet->setTitle("Pembangunan Baru ");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Pembangunan Baru.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	
	public function exportExcelPeningkatan() 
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
		$sheet->setCellValue('A1', "DATA RUMAH PENINGKATAN KUALITAS"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Desa"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Nama Pemilik"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "NIK"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('F3', "Tahun"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('G3', "Dana"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('H3', "Sumber Dana"); // Set kolom E3 dengan tulisan "ALAMAT"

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


        $rumah = $this->rumahUmumModel->exportExcelPeningkatan()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_desa);
		$sheet->setCellValue('C'.$numrow, $data->nama);
		$sheet->setCellValue('D'.$numrow, $data->nik);
		$sheet->setCellValue('E'.$numrow, $data->alamat);
		$sheet->setCellValue('F'.$numrow, $data->tahun);
		$sheet->setCellValue('G'.$numrow, $data->jumlah_dana);
		$sheet->setCellValue('H'.$numrow, $data->sumber_dana);
     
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
		$sheet->setTitle("Peningkatan Kualitas ");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Peningkatan Kualitas.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	
	
	public function exportExcelRTLH() 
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
		$sheet->setCellValue('A1', "DATA RTLH"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "ID"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Nama pemilik"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('F3', "NIK"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"


		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
        $sheet->getStyle('G3')->applyFromArray($style_col);

		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->rumahUmumModel->exportExcelRTLH()->result();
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
		$sheet->setTitle("Data RTLH ");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="RTLH.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	

    public function cetakPembangunanBaruPDF() 
    {

        $jenis = 'Pembangunan';
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahUmumModel->exportExcelPembangunanBaru()->result();
		$data['jenis'] = $jenis;
        $html = $this->load->view('admin/swadayapembangunanbarupdf',$data,true);

        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }

    public function cetakPeningkatanPDF() 
    {

        $jenis = 'Peningkatan';
        $data['jenis'] = $jenis;
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahUmumModel->exportExcelPeningkatan()->result();

        $html = $this->load->view('admin/swadayapembangunanbarupdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }

	public function cetakRtlhPDF() 
    {

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahUmumModel->exportExcelRTLH()->result();

        $html = $this->load->view('admin/swadayartlhpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }
	







        
}
