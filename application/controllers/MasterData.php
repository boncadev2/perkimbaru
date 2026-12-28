<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MasterData extends CI_Controller {

	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
		$this->load->model('rumahUmumModel');
        $this->load->model('menuModel');

    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		$data['summary'] = $this->rumahUmumModel->getMasterDataSummary();

		if($data['user']==NULL) {
			$this->load->view('_partials/header');
			$this->load->view('_partials/navbar',$data);
			$this->load->view('_partials/sidebar',$data);
			$this->load->view('web/masterData',$data);
			$this->load->view('_partials/footer');
		} else {
			$data['wilayah'] = $this->rumahUmumModel->getMasterDataRegions();
			$this->load->view('_partials/header');
			$this->load->view('_partials/navbar',$data);
			$this->load->view('_partials/sidebar',$data);
			$this->load->view('admin/masterdata',$data);
			$this->load->view('_partials/footer');
		}
		


	}

	public function getDataMaster()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahUmumModel->getDataMaster($postData);
        echo json_encode($response);	
	}



	public function showRlH()
    {
		$kat = $this->uri->segment(3);
		$this->renderMasterHousingList(4, [
			'title' => $kat === '1' ? 'Rumah RLH' : 'Rumah RTLH',
			'endpoint' => 'masterData/getDetailMasterRLHRTLH',
			'filters' => ['kat' => $kat],
			'type' => 'rlh',
		]);
	}

	public function showRUmahUmum()
    {
		$this->renderMasterHousingList(3, [
			'title' => 'Rumah Umum',
			'endpoint' => 'masterData/getDetailMasterRumahUmum',
			'type' => 'umum',
		]);
	}

	public function showRUmahTradisional()
    {
		$kat = strtolower((string) $this->uri->segment(3));
		$titles = ['lontiok' => 'Rumah Lontiok', 'pabung' => 'Rumah Pabung 5'];
		$this->renderMasterHousingList(4, [
			'title' => $titles[$kat] ?? 'Rumah Tradisional',
			'endpoint' => 'masterData/getDetailMasterRumahTradisional',
			'filters' => ['kat' => $kat],
			'type' => 'tradisional',
			'detail' => $kat === 'lontiok'
				? 'rumahTradisional/getRumahLontiokId/'
				: 'rumahTradisional/getRumahPabungId/',
		]);
	}

	private function renderMasterHousingList($desaSegment, array $list)
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$desa = (int) $this->uri->segment($desaSegment);
		$kec = (int) $this->uri->segment($desaSegment + 1);
		$regions = $this->rumahUmumModel->getMasterDataRegions($desa, $kec);
		$data['masterRegion'] = $regions[0] ?? ['id_desa' => $desa, 'id_kec' => $kec];
		$data['masterList'] = $list;

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/masterDataRumahUmum',$data);
		$this->load->view('_partials/footer');
	}

	public function getDetailMasterRLHRTLH() {
        $postData = $this->input->post();
		$kat = $this->input->post('kat');
		$desa = $this->input->post('desa');
		$kec = $this->input->post('kec');
        // Get data
        $response = $this->rumahUmumModel->getDataMasterDetailRLHRLTH($postData,$kat,$desa,$kec);
        echo json_encode($response);	

	}

	public function getDetailMasterRumahUmum() {
        $postData = $this->input->post();
		$desa = $this->input->post('desa');
		$kec = $this->input->post('kec');
        // Get data
        $response = $this->rumahUmumModel->getDataMasterDetailRumahUmum($postData,$desa,$kec);
        echo json_encode($response);	

	}

	

	public function getDetailMasterRumahTradisional() {
        $postData = $this->input->post();
		$kat = $this->input->post('kat');
		$desa = $this->input->post('desa');
		$kec = $this->input->post('kec');
        // Get data
        $response = $this->rumahUmumModel->getDataMasterDetailTradisional($postData,$kat,$desa,$kec);
        echo json_encode($response);	

	}

	public function exportMasterDetailExcel()
	{
		$postData = $this->input->post();
		$type = $postData['type'] ?? '';
		$kat = $postData['kat'] ?? '';
		$desa = filter_var($postData['desa'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
		$kec = filter_var($postData['kec'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
		$titles = [
			'umum' => ['' => 'Rumah Umum'],
			'rlh' => ['1' => 'Rumah RLH', '0' => 'Rumah RTLH'],
			'tradisional' => ['lontiok' => 'Rumah Lontiok', 'pabung' => 'Rumah Pabung 5'],
		];
		if (!is_string($type) || !is_string($kat) || !isset($titles[$type][$kat]) || $desa === false || $kec === false) {
			show_error('Wilayah atau kategori ekspor tidak valid.', 400);
		}

		$rows = $this->rumahUmumModel->getMasterDetailExport($postData, $type, $desa, $kec, $kat);
		$title = $titles[$type][$kat];
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle($title);
		$sheet->fromArray(['No', 'Kecamatan', 'Desa', 'ID Rumah', 'Nama Pemilik', 'Alamat', 'RLH/RTLH'], null, 'A1');
		$sheet->getStyle('A1:G1')->getFont()->setBold(true);
		$sheet->freezePane('A2');

		$rowNumber = 2;
		foreach ($rows as $row) {
			$sheet->setCellValue('A'.$rowNumber, $rowNumber - 1);
			$cells = [
				'B' => $row->nama_kecamatan,
				'C' => $row->nama_desa,
				'D' => $row->id_rumah,
				'E' => $row->nama,
				'F' => $row->alamat,
				'G' => $row->status == '1' ? 'RLH' : 'RTLH',
			];
			foreach ($cells as $column => $value) {
				$sheet->setCellValueExplicit($column.$rowNumber, (string) $value, DataType::TYPE_STRING);
			}
			$rowNumber++;
		}
		$sheet->setAutoFilter('A1:G'.($rowNumber - 1));
		foreach (['A' => 7, 'B' => 24, 'C' => 24, 'D' => 20, 'E' => 32, 'F' => 44, 'G' => 14] as $column => $width) {
			$sheet->getColumnDimension($column)->setWidth($width);
		}

		$filename = "{$title} - Desa {$desa} - Kecamatan {$kec}.xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="'.$filename.'"');
		header('Cache-Control: no-store');
		(new Xlsx($spreadsheet))->save('php://output');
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
		$sheet->setCellValue('A1', "Master Data"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:H1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "NO"); // Set kolom A3 dengan tulisan "NO"
		$sheet->mergeCells('A3:A4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->mergeCells('B3:B4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('C3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->mergeCells('C3:C4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('D3', "Total Rumah"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->mergeCells('D3:D4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('E3', "Jumlah Rumah Ber IMB/PBG"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('E3:E4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('F3', "Rumah Umum"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('F3:H3'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('F4', "Jumlah"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G4', "RLH"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('H4', "RLTH"); // Set kolom E3 dengan tulisan "ALAMAT"

		$sheet->setCellValue('I3', "Rumah Tradisional"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('I3:J3'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('I4', "Uma Lontiok"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('J4', "Uma Pabung 5"); // Set kolom E3 dengan tulisan "ALAMAT"
		//komresil
		$sheet->setCellValue('K3', "Rumah Subsidi dan Komersil"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('K3:L3'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('K4', "Uma Lontiok"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('L4', "Uma Pabung 5"); // Set kolom E3 dengan tulisan "ALAMAT"
		//swasdaya ditangain
		$sheet->setCellValue('M3', "Swadaya yang ditangani"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('M3:N3'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('M4', "RLH"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('N4', "Bedah Rumah"); // Set kolom E3 dengan tulisan "ALAMAT"
		//rumah susun
		$sheet->setCellValue('O3', "Rumah Susun"); // Set kolom A3 dengan tulisan "NO"
		$sheet->mergeCells('O3:O4'); // Set Merge Cell pada kolom A1 sampai E1
		// rumah khusus
		$sheet->setCellValue('P3', "Rumah Khusus"); // Set kolom A3 dengan tulisan "NO"
		$sheet->mergeCells('P3:P4'); // Set Merge Cell pada kolom A1 sampai E1
		//ruham bncana
		$sheet->setCellValue('Q3', "Rumah Terdampak Bencana"); // Set kolom A3 dengan tulisan "NO"
		$sheet->mergeCells('Q3:Q4'); // Set Merge Cell pada kolom A1 sampai E1


		
		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('A4')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('B4')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('C4')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('D4')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
		//
		$sheet->getStyle('F3')->applyFromArray($style_col);
		$sheet->getStyle('F4')->applyFromArray($style_col);
		$sheet->getStyle('G3')->applyFromArray($style_col);
		$sheet->getStyle('G4')->applyFromArray($style_col);
		$sheet->getStyle('H3')->applyFromArray($style_col);
		$sheet->getStyle('H4')->applyFromArray($style_col);
		//tradisional
		$sheet->getStyle('I3')->applyFromArray($style_col);
		$sheet->getStyle('I4')->applyFromArray($style_col);
		$sheet->getStyle('J3')->applyFromArray($style_col);
		$sheet->getStyle('J4')->applyFromArray($style_col);
		//rumah komersil 
		$sheet->getStyle('K3')->applyFromArray($style_col);
		$sheet->getStyle('K4')->applyFromArray($style_col);
		$sheet->getStyle('L3')->applyFromArray($style_col);
		$sheet->getStyle('L4')->applyFromArray($style_col);
		
		//rumah Swadaya ditangani  
		$sheet->getStyle('M3')->applyFromArray($style_col);
		$sheet->getStyle('M4')->applyFromArray($style_col);
		$sheet->getStyle('N3')->applyFromArray($style_col);
		$sheet->getStyle('N4')->applyFromArray($style_col);
		//lain
		$sheet->getStyle('O3')->applyFromArray($style_col);
		$sheet->getStyle('O4')->applyFromArray($style_col);
		$sheet->getStyle('P3')->applyFromArray($style_col);
		$sheet->getStyle('P4')->applyFromArray($style_col);
		$sheet->getStyle('Q3')->applyFromArray($style_col);
		$sheet->getStyle('Q4')->applyFromArray($style_col);




		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya

		$rumah = $this->rumahUmumModel->exportExcelMasterData()->result();

		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 5; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->total_rumah);
		$sheet->setCellValue('E'.$numrow, $data->total_imb);
		$sheet->setCellValue('F'.$numrow, $data->jumlah_rumah_umum);
		$sheet->setCellValue('G'.$numrow, $data->rumah_rlh);
		$sheet->setCellValue('H'.$numrow, $data->rumah_rtlh);
		$sheet->setCellValue('I'.$numrow, $data->rumah_lontiok);
		$sheet->setCellValue('J'.$numrow, $data->rumah_pabung);
		$sheet->setCellValue('K'.$numrow, $data->jumlah_komplek_komersil);
		$sheet->setCellValue('L'.$numrow, $data->rumah_rumah_komersil);
		$sheet->setCellValue('M'.$numrow, $data->swadaya_rlh);
		$sheet->setCellValue('N'.$numrow, $data->swadaya_bedah);
		$sheet->setCellValue('O'.$numrow, $data->rumah_susun);
		$sheet->setCellValue('P'.$numrow, $data->rumah_khusus);
		$sheet->setCellValue('Q'.$numrow, $data->rumah_bencana);
		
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
		$sheet->getStyle('M'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('N'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('O'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('P'.$numrow)->applyFromArray($style_row);
		$sheet->getStyle('Q'.$numrow)->applyFromArray($style_row);
		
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
		$sheet->getColumnDimension('L')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('M')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('N')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('O')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('P')->setWidth(30); // Set width kolom E
		$sheet->getColumnDimension('Q')->setWidth(30); // Set width kolom E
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
			header('Content-Disposition: attachment; filename="Master Data.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	


	public function exportExcelRLHRTLH() 
    {

		$kat = $this->uri->segment(3);
		if($kat==1) {
			$kat="RLH";
		} else {
			$kat="RTLH";
		}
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
		$sheet->setCellValue('A1', "DATA RUMAH ".$kat); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "NO"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "NIS"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "NAMA"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "JENIS KELAMIN"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "ALAMAT"); // Set kolom E3 dengan tulisan "ALAMAT"
		// Apply style header yang telah kita buat tadi ke masing-masing kolom header
		$sheet->getStyle('A3')->applyFromArray($style_col);
		$sheet->getStyle('B3')->applyFromArray($style_col);
		$sheet->getStyle('C3')->applyFromArray($style_col);
		$sheet->getStyle('D3')->applyFromArray($style_col);
		$sheet->getStyle('E3')->applyFromArray($style_col);
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya

		$rumah = $this->rumahUmumModel->getMasterData()->result();

		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('D'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('E'.$numrow, $data->nama_kecamatan);
		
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
		$sheet->setTitle("Laporan Rumah".$kat);


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah '.$kat.'.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}

	public function cetakMasterPDF() 
    {

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahUmumModel->getMasterData()->result();

        $html = $this->load->view('admin/masterdatapdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }



		
}
