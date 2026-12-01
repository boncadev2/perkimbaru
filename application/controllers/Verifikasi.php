<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class Verifikasi extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('verifikasiModel');
        $this->load->model('menuModel');
    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['tahunList'] = $this->verifikasiModel->getTahunList();
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/verifikasi',$data);
		$this->load->view('_partials/footer');

	}
	
	public function progresUser()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/verifikasiProgres',$data);
		$this->load->view('_partials/footer');

	}

    public function getProgresSurveyor()
    {
        // POST data
        $startDate = $this->input->post('startDate');
        $endDate = $this->input->post('endDate');
        $postData = $this->input->post();
        // Get data
        $response = $this->verifikasiModel->getProgresSurveyor($postData);
        echo json_encode($response);	
    }

	public function getDataVerifikasi()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->verifikasiModel->getDataVerifikasi($postData);
        echo json_encode($response);	
	}

    public function getVerifikasiId()
	{
		$kategori = $this->uri->segment(3);
        $id = $this->uri->segment(4);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->verifikasiModel->getVerifikasiId($id,$kategori)->result();



        $data['menus'] = $this->menuModel->getMenuByUser($userId);



		if($data['rumah']!=null) {

        
			if($kategori=='rumahumum') {
				$this->load->view('_partials/header');
				$this->load->view('_partials/navbar',$data);
				$this->load->view('_partials/sidebar',$data);
				$this->load->view('admin/verifikasiUmumDetail',$data);
				$this->load->view('_partials/footer');

			} else  if($kategori=='rumahtradisional') {
				$this->load->view('_partials/header');
				$this->load->view('_partials/navbar',$data);
				$this->load->view('_partials/sidebar',$data);
				$this->load->view('admin/verifikasiTradisionalDetail',$data);
				$this->load->view('_partials/footer');
			} else  if($kategori=='rumahsusun') {
				$this->load->view('_partials/header');
				$this->load->view('_partials/navbar',$data);
				$this->load->view('_partials/sidebar',$data);
				$this->load->view('admin/verifikasiSusunDetail',$data);
				$this->load->view('_partials/footer');
			} else  if($kategori=='rumahkhusus') {
				$this->load->view('_partials/header');
				$this->load->view('_partials/navbar',$data);
				$this->load->view('_partials/sidebar',$data);
				$this->load->view('admin/verifikasiKhususDetail',$data);
				$this->load->view('_partials/footer');

			} else  if($kategori=='rumahkomersil') {
				$this->load->view('_partials/header');
				$this->load->view('_partials/navbar',$data);
				$this->load->view('_partials/sidebar',$data);
				$this->load->view('admin/verifikasiKomersilDetail',$data);
				$this->load->view('_partials/footer');
			}
		} else {
			$this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');
		}


	}

	public function verifikasidata()
	{
		$id = $this->input->post('id');
		$kat = $this->input->post('kat');
		$userId=  $this->session->userdata('userid');

		$kategori = str_replace(' ', '',$kat);

		    // Proteksi akses
            if (!$this->session->userdata('isLogin') || !cekAkses(6, 'is_update')) 
            
            {
                show_error('Akses ditolak', 403);
                return;
            }

    	$result = $this->verifikasiModel->updateVerifikasi($id,$kategori,$userId);

		if($result) {
            $response = array(
                'success'     => true,
                'data'        => $result,
				'redirect'  => base_url('verifikasi'),
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);

	}
	
	public function exportData() {
        if ($this->session->userdata('isLogin') != TRUE) {
            redirect('web');
            return;
        }

        $tahun = $this->input->get('tahun') ?: $this->input->post('tahun');
        
        $rumah = $this->verifikasiModel->getExportDataByTahun($tahun)->result();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Style header kolom tabel
        $style_col = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '243447']
            ],
            'borders' => [
                'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']],
                'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']],
                'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']],
                'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']]
            ]
        ];

        // Style baris data tabel
        $style_row = [
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']],
                'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']],
                'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']],
                'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']]
            ]
        ];

        // Style baris total tabel
        $style_total = [
            'font' => ['bold' => true],
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F3F4F6']
            ],
            'borders' => [
                'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => '9CA3AF']],
                'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => '9CA3AF']],
                'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE, 'color' => ['rgb' => '9CA3AF']],
                'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => '9CA3AF']]
            ]
        ];

        $judulTahun = (!empty($tahun) && $tahun != 'all') ? "TAHUN " . $tahun : "TAHUN 2024 - " . date('Y');

        // Judul Laporan
        $sheet->setCellValue('A1', "REKAPITULASI DATA RUMAH");
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', "DINAS PERUMAHAN DAN KAWASAN PERMUKIMAN (" . $judulTahun . ")");
        $sheet->mergeCells('A2:D2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Header tabel pada baris 4
        $sheet->setCellValue('A4', "NO");
        $sheet->setCellValue('B4', "KECAMATAN");
        $sheet->setCellValue('C4', "DESA / KELURAHAN");
        $sheet->setCellValue('D4', "JUMLAH RUMAH");

        $sheet->getStyle('A4')->applyFromArray($style_col);
        $sheet->getStyle('B4')->applyFromArray($style_col);
        $sheet->getStyle('C4')->applyFromArray($style_col);
        $sheet->getStyle('D4')->applyFromArray($style_col);

        $sheet->getRowDimension(4)->setRowHeight(28);

        $no = 1;
        $numrow = 5;
        $totalRumah = 0;

        if (!empty($rumah)) {
            foreach ($rumah as $row) {
                $sheet->setCellValue('A' . $numrow, $no);
                $sheet->setCellValue('B' . $numrow, $row->nama_kecamatan);
                $sheet->setCellValue('C' . $numrow, $row->nama_desa);
                $sheet->setCellValue('D' . $numrow, (int)$row->jumlah_rumah);

                $sheet->getStyle('A' . $numrow)->applyFromArray($style_row);
                $sheet->getStyle('A' . $numrow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle('B' . $numrow)->applyFromArray($style_row);
                $sheet->getStyle('C' . $numrow)->applyFromArray($style_row);

                $sheet->getStyle('D' . $numrow)->applyFromArray($style_row);
                $sheet->getStyle('D' . $numrow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle('D' . $numrow)->getNumberFormat()->setFormatCode('#,##0');

                $sheet->getRowDimension($numrow)->setRowHeight(22);

                $totalRumah += (int)$row->jumlah_rumah;
                $no++;
                $numrow++;
            }
        } else {
            $sheet->setCellValue('A' . $numrow, "Tidak ada data untuk tahun yang dipilih");
            $sheet->mergeCells('A' . $numrow . ':D' . $numrow);
            $sheet->getStyle('A' . $numrow . ':D' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('A' . $numrow . ':D' . $numrow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($numrow)->setRowHeight(24);
            $numrow++;
        }

        // Total Row
        $sheet->setCellValue('A' . $numrow, "TOTAL");
        $sheet->mergeCells('A' . $numrow . ':C' . $numrow);
        $sheet->setCellValue('D' . $numrow, $totalRumah);

        $sheet->getStyle('A' . $numrow . ':C' . $numrow)->applyFromArray($style_total);
        $sheet->getStyle('A' . $numrow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('D' . $numrow)->applyFromArray($style_total);
        $sheet->getStyle('D' . $numrow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('D' . $numrow)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getRowDimension($numrow)->setRowHeight(26);

        // Lebar Kolom
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(26);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(18);

        // Page setup
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT);
        $sheet->setTitle("Data Rumah");

        $namaFile = "Data Rumah " . ((!empty($tahun) && $tahun != 'all') ? $tahun : "Semua") . ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $namaFile . '"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
	}

	// public function getRumahId()
	// {
	// 	$id = $this->input->post('id');
    //     $result = $this->rumahModel->getRumahId($id);

	// 	if($result) {
    //         $response = array(
    //             'success'     => true,
    //             'data'        => $result
    //         );

    //     } else {

    //         $response = array(
    //             'success'     => false
    //         );
    //     }

    //     echo json_encode($response);

	// }

        
}
