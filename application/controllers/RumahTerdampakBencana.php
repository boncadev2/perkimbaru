<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class RumahTerdampakBencana extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('rumahUmumModel');
        $this->load->model('menuModel');
    }

	public function index()
	{
        if (!$this->session->userdata('isLogin')) {
            $this->rekap();
            return;
        }

		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahTerdampakBencana',$data);
		$this->load->view('_partials/footer');

	}


    public function tangani()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahTerdampakBencanaTangani',$data);
		$this->load->view('_partials/footer');

	}

    public function rekap()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahTerdampakBencanaRekap',$data);
		$this->load->view('_partials/footer');

	}

    public function getDataRumaBencana()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahUmumModel->getDataRumahBencana($postData);
        echo json_encode($response);	
	}
    
	public function getDataRumaBencanaRekap()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahUmumModel->getDataRumahBencanaRekap($postData);
        echo json_encode($response);	
	}

    public function getDataRumaBencanaTangani()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahUmumModel->getDataRumaBencanaTangani($postData);
        echo json_encode($response);	
	}

    public function getrumahterdampakbencanaid()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->rumahUmumModel->getrumahterdampakbencanaid($id)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        		
        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/rumahterdampakbencanadetail',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');

        }



	}


	public function updateterdampakbencana() {

            $id = $this->input->post('idData');

            $base641 = $this->input->post('foto641');
            $base642 = $this->input->post('foto642');
            $base643 = $this->input->post('foto643');
            $base644 = $this->input->post('foto644');
    
    
            $base64baru1 = $this->input->post('fotobaru641');
            $base64baru2 = $this->input->post('fotobaru642');
            $base64baru3 = $this->input->post('fotobaru643');
            $base64baru4 = $this->input->post('fotobaru644');
            
    
            //gambar1
            $base641 = trim($base641);
            $base641 = str_replace('data:image/png;base64,', '', $base641);
            $base641 = str_replace('data:image/jpg;base64,', '', $base641);
            $base641 = str_replace('data:image/jpeg;base64,', '', $base641);
            $image1 = base64_decode($base641);
            $namafoto1 = $id.date('mdY')."bencana_1.jpeg";
            file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafoto1, $image1);
    
            //gambar2
            $base642 = trim($base642);
            $base642 = str_replace('data:image/png;base64,', '', $base642);
            $base642 = str_replace('data:image/jpg;base64,', '', $base642);
            $base642 = str_replace('data:image/jpeg;base64,', '', $base642);
            $image2 = base64_decode($base642);
            $namafoto2 = $id.date('mdY')."bencana_2.jpeg";
            file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafoto2, $image2);
    
    
            //gambar3
            $base643 = trim($base643);
            $base643 = str_replace('data:image/png;base64,', '', $base643);
            $base643 = str_replace('data:image/jpg;base64,', '', $base643);
            $base643 = str_replace('data:image/jpeg;base64,', '', $base643);
            $image3 = base64_decode($base643);
            $namafoto3 = $id.date('mdY')."bencana_3.jpeg";
            file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafoto3, $image3);
    
            //gambar4
            $base644 = trim($base644);
            $base644 = str_replace('data:image/png;base64,', '', $base644);
            $base644 = str_replace('data:image/jpg;base64,', '', $base644);
            $base644 = str_replace('data:image/jpeg;base64,', '', $base644);
            $image4 = base64_decode($base644);
            $namafoto4 = $id.date('mdY')."bencana_4.jpeg";
            file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafoto4, $image4);
    
            //baru
            //gambar1
            $base64baru1 = trim($base64baru1);
            $base64baru1 = str_replace('data:image/png;base64,', '', $base64baru1);
            $base64baru1 = str_replace('data:image/jpg;base64,', '', $base64baru1);
            $base64baru1 = str_replace('data:image/jpeg;base64,', '', $base64baru1);
            $imagebaru1 = base64_decode($base64baru1);
            $namafotobaru1 = $id.date('mdY')."bencanaselesai_1.jpeg";
            file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafotobaru1, $imagebaru1);
    
            //gambar2
            $base64baru2 = trim($base64baru2);
            $base64baru2 = str_replace('data:image/png;base64,', '', $base64baru2);
            $base64baru2 = str_replace('data:image/jpg;base64,', '', $base64baru2);
            $base64baru2 = str_replace('data:image/jpeg;base64,', '', $base64baru2);
            $imagebaru2 = base64_decode($base64baru2);
            $namafotobaru2 = $id.date('mdY')."bencanaselesai_2.jpeg";
            file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafotobaru2, $imagebaru2);
    
    
            //gambar3
            $base64baru3 = trim($base64baru3);
            $base64baru3 = str_replace('data:image/png;base64,', '', $base64baru3);
            $base64baru3 = str_replace('data:image/jpg;base64,', '', $base64baru3);
            $base64baru3 = str_replace('data:image/jpeg;base64,', '', $base64baru3);
            $imagebaru3 = base64_decode($base64baru3);
            $namafotobaru3 = $id.date('mdY')."bencanaselesai_3.jpeg";
            file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafotobaru3, $imagebaru3);
    
            //gambar4
            $base64baru4 = trim($base64baru4);
            $base64baru4 = str_replace('data:image/png;base64,', '', $base64baru4);
            $base64baru4 = str_replace('data:image/jpg;base64,', '', $base64baru4);
            $base64baru4 = str_replace('data:image/jpeg;base64,', '', $base64baru4);
            $imagebaru4 = base64_decode($base64baru4);
            $namafotobaru4 = $id.date('mdY')."bencanaselesai_4.jpeg";
            file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafotobaru4, $imagebaru4);

            

            $data = array(

                
                'jenis_bencana'     => $this->input->post('idJenisBencana'),
                'kondisi_ekonomi'   => $this->input->post('idKondisiEkonomi'),
                'pelayanan_diberikan' => $this->input->post('idPelayanan'),
                'tingkat_kerusakan'     => $this->input->post('idTingkatKerusakan'),
                'rencana_tahun_spm' => $this->input->post('idRencanTahunSpm'),
                'tahun_kejadian' => $this->input->post('idTahunKejadian'),
                'status_pelayanan' => $this->input->post('idStatus'),

                'sumber_dana' => $this->input->post('idSumberDana'),
                'jumlah_dana' => str_replace('.', '', $this->input->post('idJumlahDana')),
                'tahun_terlayani' => $this->input->post('idTahunTerlayani'),
                'jenis_penanganan' => $this->input->post('idJenisPenanganan'),
                "photo_bencana1" => $namafoto1,
                "photo_bencana2" => $namafoto2,
                "photo_bencana3" => $namafoto3,
                "photo_bencana4" => $namafoto4,
                "photo_selesai1" => $namafotobaru1,
                "photo_selesai2" => $namafotobaru2,
                "photo_selesai3" => $namafotobaru3,
                "photo_selesai4" => $namafotobaru4,

    
            );
    
            $result = $this->rumahUmumModel->updateterdampakbencana($data,$id);
    
            if($result) {
                $response = array(
                    'success'     => true,
                    'data' =>$id
                );
    
            } else {
    
                $response = array(
                    'success'     => false
                );
                       
            }
    
            echo json_encode($response);	
        
    }

    public function addrumahumum()
	{
		
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);        

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahUmumAdd',$data);
		$this->load->view('_partials/footer');

	}


    public function postRumahUmum() 
    {

        //idterakhir
        $idRumahTerakhir = $this->rumahUmumModel->idRumahTerkahir()->result(); 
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

        //rlth
        $hitung_luas = $this->input->post('idHitungLuas');
        $hitung_sanitasi     = $this->input->post('idHitungSinitasi');
        $hitung_airminun    = $this->input->post('idAirMinum');
        $hitung_keamanan   = $this->input->post('idKeamanan');

        //format idrumah
        $id_kec = $this->input->post('idKec');
        $rt     = $this->input->post('idRt');
        $rw     = $this->input->post('idRw');
        $id_desa = $this->input->post('idDesa');
        $idRumah = $id_kec."-".$id_desa."-".$rt."-".$rw."-".$idnya;


        if($atap=="Beton" ||$atap=="Genteng" || $atap=="Seng"  ) {
            $nilaiAtap = 1;
        } else {
            $nilaiAtap  = 0;
        }
        if($lantai=="Granit" || $lantai=="Keramik" || $lantai=="Ubin" || $lantai=="Semen"  ) {
            $nilaiLantai = 1;
        } else {
            $nilaiLantai = 0;
        }
        if($dinding=="Tembok Bata" || $dinding=="Cor" ) {
            $nilaiDinding = 1;
        } else {
            $nilaiDinding = 0;
        }


        $totalNilai = $nilaiAtap+$nilaiLantai+$nilaiDinding;
        if($totalNilai >= 2) {
            $nilaiAladin=1;
        } else {
            $nilaiAladin=0;
        }

        $rlh = $nilaiAladin+$hitung_luas+$hitung_sanitasi+$hitung_airminun+$hitung_keamanan;
        
        if($rlh >=3) {
            $status=1;
        } else {
            $status=0;
        }





        $base641 = $this->input->post('foto641');
        $base642 = $this->input->post('foto642');
        $base643 = $this->input->post('foto643');
        $base644 = $this->input->post('foto644');


       //gambar1
        $base641 = trim($base641);
        $base641 = str_replace('data:image/png;base64,', '', $base641);
        $base641 = str_replace('data:image/jpg;base64,', '', $base641);
        $base641 = str_replace('data:image/jpeg;base64,', '', $base641);
        $image1 = base64_decode($base641);
        $namafoto1 = $nik.date('mdY')."_1.jpeg";
        file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafoto1, $image1);

        //gambar2
        $base642 = trim($base642);
        $base642 = str_replace('data:image/png;base64,', '', $base642);
        $base642 = str_replace('data:image/jpg;base64,', '', $base642);
        $base642 = str_replace('data:image/jpeg;base64,', '', $base642);
        $image2 = base64_decode($base642);
        $namafoto2 = $nik.date('mdY')."_2.jpeg";
        file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafoto2, $image2);


        //gambar3
        $base643 = trim($base643);
        $base643 = str_replace('data:image/png;base64,', '', $base643);
        $base643 = str_replace('data:image/jpg;base64,', '', $base643);
        $base643 = str_replace('data:image/jpeg;base64,', '', $base643);
        $image3 = base64_decode($base643);
        $namafoto3 = $nik.date('mdY')."_3.jpeg";
        file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafoto3, $image3);

        //gambar4
        $base644 = trim($base644);
        $base644 = str_replace('data:image/png;base64,', '', $base644);
        $base644 = str_replace('data:image/jpg;base64,', '', $base644);
        $base644 = str_replace('data:image/jpeg;base64,', '', $base644);
        $image4 = base64_decode($base644);
        $namafoto4 = $nik.date('mdY')."_4.jpeg";
        file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafoto4, $image4);

        //litlang
        $lat     = $this->input->post('lat');
		$longi     = $this->input->post('lng');
        $litlang = $lat.",".$longi;


        $data = array(

            'kategori' =>'rumah umum',
            
			'id_rumah'     => $idRumah,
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
            'hitung_luas' => $this->input->post('idHitungLuas'),

			'hitung_sanitasi'     => $this->input->post('idHitungSinitasi'),
			'hitung_airminun'     => $this->input->post('idAirMinum'),
            'hitung_keamanan'   => $this->input->post('idKeamanan'),
            'status' => $status,

            //foto
            'foto1' => $namafoto1,
            'foto2' => $namafoto2,
            'foto3' => $namafoto3,
            'foto4' => $namafoto4,
            'user_id' => $this->session->userdata('userid'),
            'verifikator_id' => $this->session->userdata('userid'),
            'verif' => 1,
            'nilai_aladin'=> $nilaiAladin,
            'date_create'  =>date("Y-m-d h:i"),
            'litlang'  =>$litlang
        );

     

        $result = $this->rumahUmumModel->insertRumahUmum($data);

        if($result !== false){
            $response = array(
                'success'     => true,
                'data' =>$idRumah
            );
    
        }else{
            $response = array(
                'success'     => false,
     
            );
        }


        echo json_encode($response);	

    }

    public function cetakPDF() 
    {

        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        
        $data['rumah'] = $this->rumahUmumModel->getRumahUmumId($id)->result();

        // var_dump($data['rumah']);
        $html = $this->load->view('admin/rumahumumpdf',$data,true);
        $mpdf = new Mpdf\Mpdf;
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }

    public function exportExcelRekap() 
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
		$sheet->setCellValue('A1', "Rekap Data / Inventarisasi Rumah Terdampak Bencana"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:H1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "NO"); // Set kolom A3 dengan tulisan "NO"
		$sheet->mergeCells('A3:A4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->mergeCells('B3:B4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('C3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->mergeCells('C3:C4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('D3', "Jenis Bencana"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->mergeCells('D3:D4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('E3', "Tanggal Kejadian"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('E3:E4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('F3', "Kondisi Kerusakan Rumah Terdampak(UNIT)"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('F3:H3'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('F4', "Rusak Berat"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('G4', "Rusak Sedang"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('H4', "Rusak Ringan"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('I3', "Rencana Penanganan"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('I3:I4'); // Set Merge Cell pada kolom A1 sampai E1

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

        $sheet->getStyle('A4')->applyFromArray($style_col);
        $sheet->getStyle('B4')->applyFromArray($style_col);
        $sheet->getStyle('C4')->applyFromArray($style_col);
        $sheet->getStyle('D4')->applyFromArray($style_col);
        $sheet->getStyle('E4')->applyFromArray($style_col);
        $sheet->getStyle('F4')->applyFromArray($style_col);
        $sheet->getStyle('G4')->applyFromArray($style_col);
        $sheet->getStyle('H4')->applyFromArray($style_col);
        $sheet->getStyle('I4')->applyFromArray($style_col);

		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->rumahUmumModel->getRumaTerdampakBencanaExport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 5; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa
		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->jenis_bencana);
		$sheet->setCellValue('E'.$numrow, $data->tahun_kejadian);
		$sheet->setCellValue('F'.$numrow, $data->rusak_berat);
        $sheet->setCellValue('G'.$numrow, $data->rusak_ringan);
		$sheet->setCellValue('H'.$numrow, $data->rusak_sedang);
		$sheet->setCellValue('I'.$numrow, $data->pelayanan_diberikan);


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
		$sheet->setTitle(" Rekap Rumah Terdampak Bencana");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rekap Terdampak Bencana.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	

    public function exportExcelRincian() 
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
		$sheet->setCellValue('A1', "Rumah Terdampak Bencana"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:H1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "NO"); // Set kolom A3 dengan tulisan "NO"
		$sheet->mergeCells('A3:A4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('B3', "Jenis Bencana"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->mergeCells('B3:B4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('C3', "Tahun Kejadian"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->mergeCells('C3:C4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('D3', "Kecamatan"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->mergeCells('D3:D4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('E3', "Desa"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('E3:E4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('F3', "RW"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('F3:F4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('G3', "RT"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('G3:G4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('H3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('H3:H4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('I3', "Kepala Keluarga"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('I3:I4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('J3', "NIK"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('J3:J4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('K3', "Jumlah Anggota Keluarga"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('K3:K4'); // Set Merge Cell pada kolom A1 sampai E1

        $sheet->setCellValue('L3', "Kondisi Ekonomi"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('L3:M3'); // Set Merge Cell pada kolom A1 sampai E1
        
		$sheet->setCellValue('L4', "MBR"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('M4', "Non MBR"); // Set kolom E3 dengan tulisan "ALAMAT"


        $sheet->setCellValue('N3', "Tingkat Kerusakan"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('N3:P3'); // Set Merge Cell pada kolom A1 sampai E1
        
		$sheet->setCellValue('N4', "Rusak Ringan"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('O4', "Rusak Sedang"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('P4', "Rusak Berat"); // Set kolom E3 dengan tulisan "ALAMAT"

        $sheet->setCellValue('Q3', "Kondisi Ekonomi"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->mergeCells('Q3:S3'); // Set Merge Cell pada kolom A1 sampai E1
        
		$sheet->setCellValue('Q4', "Milik"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('R4', "Sewa"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('S4', "Lainnya"); // Set kolom E3 dengan tulisan "ALAMAT"

        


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
        $sheet->getStyle('M3')->applyFromArray($style_col);
        $sheet->getStyle('N3')->applyFromArray($style_col);
        $sheet->getStyle('O3')->applyFromArray($style_col);
        $sheet->getStyle('P3')->applyFromArray($style_col);
        $sheet->getStyle('Q3')->applyFromArray($style_col);
        $sheet->getStyle('R3')->applyFromArray($style_col);
        $sheet->getStyle('S3')->applyFromArray($style_col);

        $sheet->getStyle('A4')->applyFromArray($style_col);
        $sheet->getStyle('B4')->applyFromArray($style_col);
        $sheet->getStyle('C4')->applyFromArray($style_col);
        $sheet->getStyle('D4')->applyFromArray($style_col);
        $sheet->getStyle('E4')->applyFromArray($style_col);
        $sheet->getStyle('F4')->applyFromArray($style_col);
        $sheet->getStyle('G4')->applyFromArray($style_col);
        $sheet->getStyle('H4')->applyFromArray($style_col);
        $sheet->getStyle('I4')->applyFromArray($style_col);
        $sheet->getStyle('J4')->applyFromArray($style_col);
        $sheet->getStyle('K4')->applyFromArray($style_col);
        $sheet->getStyle('L4')->applyFromArray($style_col);
        $sheet->getStyle('M4')->applyFromArray($style_col);
        $sheet->getStyle('N4')->applyFromArray($style_col);
        $sheet->getStyle('O4')->applyFromArray($style_col);
        $sheet->getStyle('P4')->applyFromArray($style_col);
        $sheet->getStyle('Q4')->applyFromArray($style_col);
        $sheet->getStyle('R4')->applyFromArray($style_col);
        $sheet->getStyle('S4')->applyFromArray($style_col);

		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya


        $rumah = $this->rumahUmumModel->getRumaTerdampakBencanaExportRincian()->result();
        
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 5; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa

		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->jenis_bencana);
		$sheet->setCellValue('C'.$numrow, $data->tahun_kejadian);
		$sheet->setCellValue('D'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('E'.$numrow, $data->nama_desa);
		$sheet->setCellValue('F'.$numrow, $data->rw);
        $sheet->setCellValue('G'.$numrow, $data->rt);
		$sheet->setCellValue('H'.$numrow, $data->alamat);
		$sheet->setCellValue('I'.$numrow, $data->nama);


        $sheet->setCellValue('J'.$numrow, $data->nik);
        $sheet->setCellValue('K'.$numrow, $data->jumlah_kk);
        $sheet->setCellValue('L'.$numrow, $data->mbr);
        $sheet->setCellValue('M'.$numrow, $data->non_mbr);

        $sheet->setCellValue('N'.$numrow, $data->rusak_ringan);
        $sheet->setCellValue('O'.$numrow, $data->rusak_sedang);
        $sheet->setCellValue('P'.$numrow, $data->rusak_berat);

        $sheet->setCellValue('Q'.$numrow, $data->milik);
        $sheet->setCellValue('R'.$numrow, $data->sewa);
        $sheet->setCellValue('S'.$numrow, $data->lain);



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
        $sheet->getColumnDimension('J')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('K')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('L')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('M')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('N')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('O')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('P')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('Q')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('R')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('S')->setWidth(30); // Set width kolom E

		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Rumah Terdampak Bencana");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah Terdampak Bencana.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}


    public function exportExcelDitangani() 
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
		$sheet->setCellValue('A1', "Rekap Data e-Tek Ruhana / rutena yg diTangani"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
		$sheet->setCellValue('C3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
		$sheet->setCellValue('D3', "Kode"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('E3', "Nama Pemilik"); // Set kolom E3 dengan tulisan "ALAMAT"
		$sheet->setCellValue('F3', "NIK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('G3', "Alamat"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('H3', "Tahun"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
		$sheet->setCellValue('I3', "Dana"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('J3', "Sumber Dana"); // Set kolom E3 dengan tulisan "ALAMAT"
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


        $rumah = $this->rumahUmumModel->getRumaTerdampakBencanaExportDitangani()->result();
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
		$sheet->setCellValue('H'.$numrow, $data->tahun_terlayani);
		$sheet->setCellValue('I'.$numrow, $data->jumlah_dana);
	    $sheet->setCellValue('J'.$numrow, $data->sumber_dana);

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
		$sheet->setTitle("Rumah Bencana ditangani");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah Bencana ditangani.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}

    
    public function cetakRincianPDF() 
    {

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahUmumModel->getRumaTerdampakBencanaExportRincian()->result();

        $html = $this->load->view('admin/rumahterdampakbencanarincianpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }

    
    public function cetakRekapPDF() 
    {

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahUmumModel->getRumaTerdampakBencanaExport()->result();

        $html = $this->load->view('admin/rumahterdampakbencanarekappdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }

    public function cetakDitanganiPDF() 
    {

        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahUmumModel->getRumaTerdampakBencanaExportDitangani()->result();

        $html = $this->load->view('admin/rumahterdampakbencanatanganinpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }
    


        
}
