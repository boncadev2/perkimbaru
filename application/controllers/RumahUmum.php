<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Atur waktu eksekusi jadi 5 menit
ini_set('max_execution_time', 300);

// Kalau perlu juga memory limit
ini_set('memory_limit', '512M');

require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class RumahUmum extends CI_Controller {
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
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahUmum',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataRumahUmum()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahUmumModel->getDataRumahUmum($postData);
        echo json_encode($response);	
	}

    public function getRumahUmumId()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->rumahUmumModel->getRumahUmumId($id)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        
        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/rumahUmumDetail',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');

        }



	}


	public function updateRumahUmum() {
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
          //tbambahan
          $no_kk   = $this->input->post('no_kk');
          $dtks   = $this->input->post('dtks');
          $catatan   = $this->input->post('catatan');

          
  
          //rlth
          $hitung_luas = $this->input->post('idHitungLuas');
          $hitung_sanitasi     = $this->input->post('idHitungSinitasi');
          $hitung_airminun    = $this->input->post('idAirMinum');
          $letakLahan = $this->input->post('idLahan');
  
  
          //litlang
            $lat     = $this->input->post('lat');
            $longi     = $this->input->post('lng');
            $litlang = $lat.",".$longi;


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


          $rlh = (int)$hitung_luas+(int)$hitung_sanitasi+(int)$hitung_airminun+$nilaiAtap+$nilaiLantai+$nilaiDinding+$nilaiPondasi+$nilaiTiang+$nilaiBalok+$nilaiLetakLahan;


          
          if($rlh >=6) {
              $status=0;
          } else {
              $status=1;
          }

               
        $id = $this->input->post('idData');
        $data = array(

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
            'status' => $status,

            //foto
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
            //tambahah
            'no_kk'  => $no_kk,
            'dtks'  => $dtks,
            'catatan'  => $catatan

        );

         try {

            // upload foto

            $lama = $this->db
                    ->where('id', $id)
                    ->get('rumah')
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
            $update = $this->db->update('rumah', $data);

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

        $kondisiAtap = $this->input->post('idKondisiAtap');
        $kondisiLantai = $this->input->post('idKondisiLantai');
        $kondisiDinding = $this->input->post('idKondisiDinding');

        //tinag
        $pondasi   = $this->input->post('idPondasi');
        $tiang = $this->input->post('idTiang');
        $balok = $this->input->post('idBalok');

        //tbambahan
        $no_kk   = $this->input->post('no_kk');
        $dtks   = $this->input->post('dtks');
        $catatan   = $this->input->post('catatan');

        //rlth
        $hitung_luas = $this->input->post('idHitungLuas');
        $hitung_sanitasi     = $this->input->post('idHitungSinitasi');
        $hitung_airminun    = $this->input->post('idAirMinum');
        $letakLahan = $this->input->post('idLahan');


        //format idrumah
        $id_kec = $this->input->post('idKec');
        $rt     = $this->input->post('idRt');
        $rw     = $this->input->post('idRw');
        $id_desa = $this->input->post('idDesa');
        $idRumah = $id_kec.".".$id_desa.".".$rt.".".$rw.".".$idnya;


        // hitung nilai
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


        //litlang
        $lat     = $this->input->post('lat');
		$longi     = $this->input->post('lng');
        $litlang = $lat.",".$longi;


        try {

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
                'status' => $status,

                'user_id' => $this->session->userdata('userid'),
                'verifikator_id' => $this->session->userdata('userid'),
                'verif' => 1,
                'date_create'  =>date("Y-m-d h:i"),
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

            $this->db->insert('rumah', $data);

            echo json_encode([
                'success' => true,
                'message' => 'Data berhasil disimpan'
            ]);


        }
        catch (Exception $e) {

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
     



    }

    public function cetakPDF() 
    {

    $id_kec  = $this->input->get('id_kec');
    $id_desa = $this->input->get('id_desa');

    $this->db->select("
        rumah.nama,
        rumah.alamat,
        rumah.id_rumah,
        kecamatan.nama_kecamatan,
        desa.nama_desa,
        CASE 
            WHEN rumah.status = 0 THEN 'RTLH'
            ELSE 'RLH'
        END AS status_text
    ");

    $this->db->from('rumah');
    $this->db->join('kecamatan', 'kecamatan.id_kec = rumah.id_kec');
    $this->db->join('desa', 'desa.id_desa = rumah.id_desa');
    $this->db->where('rumah.verif', 1);

    if (!empty($id_kec)) {
        $this->db->where('rumah.id_kec', $id_kec);
    }

    if (!empty($id_desa)) {
        $this->db->where('rumah.id_desa', $id_desa);
    }

    $data['rumah'] = $this->db->get()->result();


        $html = $this->load->view('admin/rumahumumpdf',$data,true);
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'tempDir' => sys_get_temp_dir()
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

        

    }
    public function cetak() 
    {

        $id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->rumahUmumModel->getRumahUmumId($id)->result();

        $this->load->view('admin/rumahumumcetak',$data);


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
		$sheet->setCellValue('A1', "DATA RUMAH UMUM"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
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


        $rumah = $this->rumahUmumModel->getRumahUmumExprot()->result();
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
		$sheet->setTitle("Rumah Umum");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah Umum.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	


        
}
