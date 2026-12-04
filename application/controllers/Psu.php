<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Psu extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('menuModel');
        $this->load->model('PsuModel');

        if ($this->session->userdata('isLogin') != TRUE) {
            redirect('login');
        }
    }

    /**
     * Flatten multi-segment koordinat_polyline ke flat array [[lng,lat],...]
     * Jika sudah flat, dikembalikan apa adanya.
     */
    private function flattenPsuCoords($coords) {
        if (is_array($coords) && count($coords) > 0
            && is_array($coords[0]) && isset($coords[0][0]) && is_array($coords[0][0])
        ) {
            $flat = [];
            foreach ($coords as $segment) {
                foreach ($segment as $pt) {
                    $flat[] = $pt;
                }
            }
            return $flat;
        }
        return $coords;
    }

    private function isAdmin() {
        $userId   = $this->session->userdata('userid');
        $roleId   = $this->session->userdata('role_id');
        $username = $this->session->userdata('username');

        if ($username === 'administrator' || (int)$roleId === 1) {
            return true;
        }
        if ($userId) {
            $hasAdmin = $this->db->where('user_id', $userId)->where('role_id', 1)->count_all_results('user_roles') > 0;
            if ($hasAdmin) {
                return true;
            }
        }
        return false;
    }

    public static function determineStatusAsset($sumberDana) {
        $sDana = trim((string)$sumberDana);
        if ($sDana === '' || $sDana === '-' || stripos($sDana, 'belum') !== false) {
            return 'Perencanaan';
        }
        $upper = strtoupper($sDana);
        if (
            strpos($upper, 'APBD KABUPATEN') !== false ||
            strpos($upper, 'APBD KABUPAEN') !== false ||
            strpos($upper, 'APBD PROVINSI') !== false ||
            strpos($upper, 'APBN') !== false ||
            strpos($upper, 'DAK') !== false ||
            strpos($upper, 'DANA ALOKASI KHUSUS') !== false
        ) {
            return 'Aset Pemda';
        }
        return 'Aset Lainnya';
    }

    private function isVerifikator() {
        $userId = $this->session->userdata('userid');
        $roleId = $this->session->userdata('role_id');

        if ((int)$roleId === 2) {
            return true;
        }
        if ($userId) {
            $hasVerifikator = $this->db->where('user_id', $userId)->where('role_id', 2)->count_all_results('user_roles') > 0;
            if ($hasVerifikator) {
                return true;
            }
        }
        return false;
    }

    private function getCommonData() {
        $userId = $this->session->userdata('userid');
        $data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['summary'] = $this->PsuModel->getSummaryStats();
        $data['kecamatan_list'] = $this->PsuModel->getKecamatanList();
        $data['is_admin'] = $this->isAdmin();
        $data['is_verifikator'] = $this->isVerifikator();
        $data['current_user_id'] = $userId;
        return $data;
    }

    public function index() {
        redirect('psu/peta');
    }

    /**
     * Menu 1: Delineasi Wilayah (Kecamatan & Desa)
     */
    public function wilayah() {
        $data = $this->getCommonData();
        $data['title'] = 'Delineasi Wilayah PSU (Kecamatan & Desa)';
        $data['desa_list'] = $this->PsuModel->getDesaList();
        $data['master_kecamatan'] = $this->PsuModel->getMasterKecamatanList();
        $data['master_desa'] = $this->PsuModel->getMasterDesaList();

        $this->load->view('_partials/header');
        $this->load->view('_partials/navbar', $data);
        $this->load->view('_partials/sidebar', $data);
        $this->load->view('admin/psu/wilayah', $data);
        $this->load->view('_partials/footer');
    }

    /**
     * Export Data Wilayah (Kecamatan / Desa) dengan Pilihan Kolom Dinamis
     */
    public function export_wilayah() {
        $tipe = strtolower(trim((string)$this->input->post('tipe_wilayah') ?: 'kecamatan'));
        $selectedColumns = $this->input->post('kolom');
        $format = strtolower(trim((string)$this->input->post('format') ?: 'xlsx'));
        $filterIdKec = $this->input->post('filter_id_kec');

        if (!is_array($selectedColumns) || empty($selectedColumns)) {
            if ($tipe === 'kecamatan') {
                $selectedColumns = ['no', 'nama_kecamatan', 'luas_wilayah', 'total_desa', 'total_sarana', 'status_delineasi'];
            } else {
                $selectedColumns = ['no', 'nama_desa', 'nama_kecamatan', 'luas_delineasi', 'total_jalan', 'total_drainase', 'total_sarana'];
            }
        }

        // Header mapping sesuai tampilan DataTables
        $colHeaderMap = [
            'no'               => 'NO',
            'nama_kecamatan'   => 'NAMA KECAMATAN',
            'nama_desa'        => 'NAMA DESA / KELURAHAN',
            'luas_wilayah'     => 'LUAS WILAYAH',
            'luas_delineasi'   => 'LUAS DELINEASI',
            'luas_m2'          => 'LUAS (M²)',
            'luas_ha'          => 'LUAS (HA)',
            'total_desa'       => 'JUMLAH DESA',
            'total_jalan'      => 'RUAS JALAN',
            'total_drainase'   => 'SALURAN DRAINASE',
            'total_sarana'     => ($tipe === 'kecamatan' ? 'TOTAL SARANA PSU' : 'TOTAL PSU'),
            'status_delineasi' => 'STATUS DELINEASI',
            'deskripsi'        => 'KETERANGAN'
        ];

        $kecObj = null;
        if ($tipe === 'kecamatan') {
            $rows = $this->PsuModel->getKecamatanList();
            $titleReport = "DATA DELINEASI WILAYAH KECAMATAN PSU KABUPATEN KAMPAR";
            $fileName = "Data_Wilayah_Kecamatan_PSU_Kampar_" . date('Ymd_His');

            $stats = [
                'total_luas_m2'    => 0,
                'total_desa'       => 0,
                'total_sarana'     => 0,
                'total_terpetakan' => 0
            ];
            foreach ($rows as $r) {
                $stats['total_luas_m2'] += (float)($r->luas_m2 ?? 0);
                $stats['total_desa']    += (int)($r->total_desa ?? 0);
                $stats['total_sarana']  += (int)($r->total_sarana ?? 0);
                if (!empty($r->polygon_coordinates) && strlen($r->polygon_coordinates) > 10) {
                    $stats['total_terpetakan']++;
                }
            }
        } else {
            $rows = $this->PsuModel->getDesaList($filterIdKec);
            $namaFilterKec = '';
            if (!empty($filterIdKec)) {
                $kecObj = $this->PsuModel->getKecamatanById($filterIdKec);
                if ($kecObj) {
                    $namaFilterKec = ' - KECAMATAN ' . strtoupper($kecObj->nama_kecamatan);
                }
            }
            $titleReport = "DATA DELINEASI WILAYAH DESA / KELURAHAN PSU KABUPATEN KAMPAR" . $namaFilterKec;
            $fileName = "Data_Wilayah_Desa_PSU_Kampar_" . date('Ymd_His');

            $stats = [
                'total_luas_m2'    => 0,
                'total_jalan'      => 0,
                'total_drainase'   => 0,
                'total_sarana'     => 0,
                'total_terpetakan' => 0
            ];
            foreach ($rows as $r) {
                $stats['total_luas_m2']  += (float)($r->luas_m2 ?? 0);
                $stats['total_jalan']    += (int)($r->total_jalan ?? 0);
                $stats['total_drainase'] += (int)($r->total_drainase ?? 0);
                $stats['total_sarana']   += (int)($r->total_sarana ?? 0);
                if (!empty($r->polygon_coordinates) && strlen($r->polygon_coordinates) > 10) {
                    $stats['total_terpetakan']++;
                }
            }
        }

        // ==========================================
        // 1. EXPORT KE DOKUMEN PDF
        // ==========================================
        if ($format === 'pdf') {
            $dataPdf = [
                'tipe'            => $tipe,
                'rows'            => $rows,
                'selectedColumns' => $selectedColumns,
                'colHeaderMap'    => $colHeaderMap,
                'filter_id_kec'   => $filterIdKec,
                'filter_kec_nama' => !empty($kecObj) ? $kecObj->nama_kecamatan : '',
                'titleReport'     => $titleReport,
                'stats'           => $stats
            ];

            $html = $this->load->view('admin/psu/wilayah_pdf', $dataPdf, true);

            $mpdf = new \Mpdf\Mpdf([
                'mode'          => 'utf-8',
                'format'        => 'A4-L',
                'orientation'   => 'L',
                'tempDir'       => sys_get_temp_dir(),
                'margin_left'   => 10,
                'margin_right'  => 10,
                'margin_top'    => 10,
                'margin_bottom' => 12
            ]);

            $mpdf->SetHTMLFooter('<div style="text-align: right; font-size: 7pt; color: #64748b;">Halaman {PAGENO} dari {nbpg}</div>');
            $mpdf->WriteHTML($html);
            $mpdf->Output($fileName . '.pdf', 'I');
            exit;
        }

        // ==========================================
        // 2. EXPORT KE CSV
        // ==========================================
        if ($format === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $fileName . '.csv"');
            header('Cache-Control: max-age=0');

            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

            $csvHeaders = [];
            foreach ($selectedColumns as $colKey) {
                $csvHeaders[] = $colHeaderMap[$colKey] ?? strtoupper($colKey);
            }
            fputcsv($output, $csvHeaders);

            $no = 1;
            foreach ($rows as $r) {
                $csvRow = [];
                $hasPoly = !empty($r->polygon_coordinates) && strlen($r->polygon_coordinates) > 10;
                $luasM2 = (float)($r->luas_m2 ?? 0);
                $luasHaStr = $luasM2 > 0 ? number_format($luasM2 / 10000, 2, ',', '.') . ' Ha' : '-';

                foreach ($selectedColumns as $colKey) {
                    switch ($colKey) {
                        case 'no':
                            $csvRow[] = $no;
                            break;
                        case 'nama_kecamatan':
                            $csvRow[] = $r->nama_kecamatan ?? '-';
                            break;
                        case 'nama_desa':
                            $csvRow[] = $r->nama_desa ?? '-';
                            break;
                        case 'luas_wilayah':
                            $csvRow[] = number_format($luasM2, 0, ',', '.') . ' m²' . ($luasHaStr !== '-' ? ' (' . $luasHaStr . ')' : '');
                            break;
                        case 'luas_delineasi':
                            $csvRow[] = $hasPoly ? (number_format($luasM2, 0, ',', '.') . ' m² (' . $luasHaStr . ') - Terpetakan') : 'Belum Terpetakan';
                            break;
                        case 'luas_m2':
                            $csvRow[] = $luasM2;
                            break;
                        case 'luas_ha':
                            $csvRow[] = $luasM2 > 0 ? round($luasM2 / 10000, 2) : 0;
                            break;
                        case 'total_desa':
                            $csvRow[] = (int)($r->total_desa ?? 0) . ' Desa';
                            break;
                        case 'total_jalan':
                            $csvRow[] = (int)($r->total_jalan ?? 0);
                            break;
                        case 'total_drainase':
                            $csvRow[] = (int)($r->total_drainase ?? 0);
                            break;
                        case 'total_sarana':
                            $csvRow[] = $tipe === 'kecamatan' ? ((int)($r->total_sarana ?? 0) . ' Lokasi') : (int)($r->total_sarana ?? 0);
                            break;
                        case 'status_delineasi':
                            $csvRow[] = $hasPoly ? 'Terpetakan' : 'Belum Terpetakan';
                            break;
                        case 'deskripsi':
                            $csvRow[] = $r->deskripsi ?? '';
                            break;
                        default:
                            $csvRow[] = '';
                            break;
                    }
                }
                fputcsv($output, $csvRow);
                $no++;
            }
            fclose($output);
            exit;
        }

        // ==========================================
        // 3. EXPORT KE EXCEL (.XLSX)
        // ==========================================
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(substr($tipe === 'kecamatan' ? 'Wilayah Kecamatan' : 'Wilayah Desa', 0, 31));

        $totalCols = count($selectedColumns);
        $lastColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);

        // Judul Laporan (Baris 1)
        $sheet->setCellValue('A1', $titleReport);
        $sheet->mergeCells("A1:{$lastColLetter}1");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E293B'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Subjudul Tanggal Export (Baris 2)
        $sheet->setCellValue('A2', "Tanggal Unduh: " . date('d/m/Y H:i:s') . " WIB | Sumber: Sistem Informasi PSU Permukiman Kabupaten Kampar");
        $sheet->mergeCells("A2:{$lastColLetter}2");
        $sheet->getStyle('A2')->getFont()->setSize(10)->setItalic(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Table Header (Baris 4)
        $headerRow = 4;
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        $styleHeader = [
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 10
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => ($tipe === 'kecamatan' ? '1D4ED8' : '059669')]
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'CBD5E1']
                ]
            ]
        ];

        $styleDataRow = [
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'E2E8F0']
                ]
            ],
            'font' => [
                'size' => 10
            ]
        ];

        $colIdx = 1;
        foreach ($selectedColumns as $colKey) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
            $sheet->setCellValue("{$colLetter}{$headerRow}", $colHeaderMap[$colKey] ?? strtoupper($colKey));
            $colIdx++;
        }
        $sheet->getStyle("A{$headerRow}:{$lastColLetter}{$headerRow}")->applyFromArray($styleHeader);

        // Isi Data
        $startRow = 5;
        $currentRow = $startRow;
        $no = 1;

        foreach ($rows as $r) {
            $hasPoly = !empty($r->polygon_coordinates) && strlen($r->polygon_coordinates) > 10;
            $luasM2 = (float)($r->luas_m2 ?? 0);
            $luasHaStr = $luasM2 > 0 ? number_format($luasM2 / 10000, 2, ',', '.') . ' Ha' : '-';

            $sheet->getRowDimension($currentRow)->setRowHeight(22);
            $colIdx = 1;

            foreach ($selectedColumns as $colKey) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
                $cellCoord = "{$colLetter}{$currentRow}";

                switch ($colKey) {
                    case 'no':
                        $sheet->setCellValue($cellCoord, $no);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    case 'nama_kecamatan':
                        $sheet->setCellValue($cellCoord, $r->nama_kecamatan ?? '-');
                        $sheet->getStyle($cellCoord)->getFont()->setBold(true);
                        break;
                    case 'nama_desa':
                        $sheet->setCellValue($cellCoord, $r->nama_desa ?? '-');
                        $sheet->getStyle($cellCoord)->getFont()->setBold(true);
                        break;
                    case 'luas_wilayah':
                        $valStr = number_format($luasM2, 0, ',', '.') . ' m²' . ($luasHaStr !== '-' ? ' (' . $luasHaStr . ')' : '');
                        $sheet->setCellValue($cellCoord, $valStr);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                        break;
                    case 'luas_delineasi':
                        if ($hasPoly) {
                            $valStr = number_format($luasM2, 0, ',', '.') . ' m² (' . $luasHaStr . ') - Terpetakan';
                        } else {
                            $valStr = 'Belum Terpetakan';
                        }
                        $sheet->setCellValue($cellCoord, $valStr);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                        break;
                    case 'luas_m2':
                        $sheet->setCellValue($cellCoord, $luasM2);
                        $sheet->getStyle($cellCoord)->getNumberFormat()->setFormatCode('#,##0');
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        break;
                    case 'luas_ha':
                        $sheet->setCellValue($cellCoord, $luasM2 > 0 ? round($luasM2 / 10000, 2) : 0);
                        $sheet->getStyle($cellCoord)->getNumberFormat()->setFormatCode('#,##0.00');
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        break;
                    case 'total_desa':
                        $sheet->setCellValue($cellCoord, (int)($r->total_desa ?? 0) . ' Desa');
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    case 'total_jalan':
                        $sheet->setCellValue($cellCoord, (int)($r->total_jalan ?? 0));
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    case 'total_drainase':
                        $sheet->setCellValue($cellCoord, (int)($r->total_drainase ?? 0));
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    case 'total_sarana':
                        if ($tipe === 'kecamatan') {
                            $sheet->setCellValue($cellCoord, (int)($r->total_sarana ?? 0) . ' Lokasi');
                        } else {
                            $sheet->setCellValue($cellCoord, (int)($r->total_sarana ?? 0));
                            $sheet->getStyle($cellCoord)->getFont()->setBold(true);
                        }
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    case 'status_delineasi':
                        $sheet->setCellValue($cellCoord, $hasPoly ? 'Terpetakan' : 'Belum Terpetakan');
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        if ($hasPoly) {
                            $sheet->getStyle($cellCoord)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF16A34A'))->setBold(true);
                        } else {
                            $sheet->getStyle($cellCoord)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
                        }
                        break;
                    case 'deskripsi':
                        $sheet->setCellValue($cellCoord, $r->deskripsi ?? '');
                        break;
                }
                $colIdx++;
            }

            $sheet->getStyle("A{$currentRow}:{$lastColLetter}{$currentRow}")->applyFromArray($styleDataRow);

            if ($no % 2 === 0) {
                $sheet->getStyle("A{$currentRow}:{$lastColLetter}{$currentRow}")->getFill()
                      ->setFillType(Fill::FILL_SOLID)
                      ->getStartColor()->setRGB('F8FAFC');
            }

            $currentRow++;
            $no++;
        }

        // Auto width
        for ($i = 1; $i <= $totalCols; $i++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Export Data Inventarisasi Sarana PSU Desa (Excel / PDF)
     */
    public function export_sarana_desa($id = null) {
        if (empty($id)) {
            $id = $this->input->post('desa_id');
        }
        if (empty($id)) {
            redirect('psu/wilayah');
        }

        $desa = $this->PsuModel->getDesaById($id);
        if (!$desa) {
            show_404();
        }

        $filterJenis = trim((string)$this->input->post('filter_jenis') ?: '');
        $filterStatusAsset = trim((string)$this->input->post('filter_status_asset') ?: '');
        $format = strtolower(trim((string)$this->input->post('format') ?: 'xlsx'));
        $selectedColumns = $this->input->post('kolom');

        if (!is_array($selectedColumns) || empty($selectedColumns)) {
            $selectedColumns = [
                'no', 'jenis_sarana', 'alamat', 'dimensi_fisik', 'koordinat',
                'kondisi_eksisting', 'kondisi', 'sumber_dana', 'status'
            ];
        }

        $colHeaderMap = [
            'no'                => 'No',
            'jenis_sarana'      => 'Jenis PSU',
            'alamat'            => 'Alamat',
            'dimensi_fisik'     => 'Dimensi Fisik',
            'koordinat'         => 'Koordinat',
            'kondisi_eksisting' => 'Kondisi Eksisting',
            'kondisi'           => 'Kondisi',
            'sumber_dana'       => 'Sumber Dana',
            'status'            => 'Status'
        ];

        // Ambil data sarana
        $saranaRaw = $this->PsuModel->getSaranaByDesa($desa->id ?: $desa->id_desa, $filterJenis ?: null);
        
        // Filter status aset jika dipilih
        $saranaList = [];
        foreach ($saranaRaw as $s) {
            if (!empty($filterStatusAsset)) {
                $st = trim($s->status_asset ?? '');
                if (empty($st)) $st = 'Aset Pemda';
                if (strcasecmp($st, $filterStatusAsset) !== 0) {
                    continue;
                }
            }
            $saranaList[] = $s;
        }

        $cleanDesaName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $desa->nama_desa);
        $fileName = "Inventaris_PSU_Desa_{$cleanDesaName}_" . date('Ymd_His');

        // ==========================================
        // 1. EXPORT KE DOKUMEN PDF
        // ==========================================
        if ($format === 'pdf') {
            $dataPdf = [
                'desa'                => $desa,
                'sarana_list'         => $saranaList,
                'selectedColumns'     => $selectedColumns,
                'colHeaderMap'        => $colHeaderMap,
                'filter_jenis'        => $filterJenis,
                'filter_status_asset' => $filterStatusAsset
            ];

            $html = $this->load->view('admin/psu/sarana_desa_pdf', $dataPdf, true);

            $mpdf = new \Mpdf\Mpdf([
                'mode'          => 'utf-8',
                'format'        => 'A4-L',
                'orientation'   => 'L',
                'tempDir'       => sys_get_temp_dir(),
                'margin_left'   => 10,
                'margin_right'  => 10,
                'margin_top'    => 10,
                'margin_bottom' => 12
            ]);

            $mpdf->SetHTMLFooter('<div style="text-align: right; font-size: 7pt; color: #64748b;">Halaman {PAGENO} dari {nbpg}</div>');
            $mpdf->WriteHTML($html);
            $mpdf->Output($fileName . '.pdf', 'I');
            exit;
        }

        // ==========================================
        // 2. EXPORT KE EXCEL (.XLSX)
        // ==========================================
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(substr('PSU ' . $desa->nama_desa, 0, 31));

        $totalCols = count($selectedColumns);
        $lastColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);

        // Header Dokumen
        $sheet->setCellValue('A1', 'PEMERINTAH KABUPATEN KAMPAR - DINAS PERUMAHAN DAN KAWASAN PERMUKIMAN');
        $sheet->mergeCells("A1:{$lastColLetter}1");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(11)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF475569'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'DATA INVENTARISASI PRASARANA, SARANA, DAN UTILITAS (PSU) PERMUKIMAN');
        $sheet->mergeCells("A2:{$lastColLetter}2");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E293B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', 'DESA ' . strtoupper($desa->nama_desa) . ' - KECAMATAN ' . strtoupper($desa->nama_kecamatan));
        $sheet->mergeCells("A3:{$lastColLetter}3");
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(12)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF2563EB'));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $filterText = 'Filter: ';
        $filterText .= !empty($filterJenis) ? ($filterJenis === 'JALAN' ? 'Hanya Jalan Permukiman' : 'Hanya Saluran Drainase') : 'Semua Jenis';
        $filterText .= !empty($filterStatusAsset) ? ' | Status: ' . $filterStatusAsset : '';
        $filterText .= ' | Tanggal Unduh: ' . date('d/m/Y H:i') . ' WIB | Total: ' . count($saranaList) . ' Sarana';

        $sheet->setCellValue('A4', $filterText);
        $sheet->mergeCells("A4:{$lastColLetter}4");
        $sheet->getStyle('A4')->getFont()->setItalic(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Tabel (Baris 6)
        $headerRow = 6;
        $colIdx = 1;
        foreach ($selectedColumns as $colKey) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
            $sheet->setCellValue($colLetter . $headerRow, $colHeaderMap[$colKey] ?? strtoupper($colKey));
            $colIdx++;
        }

        $styleHeader = [
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 10,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E40AF'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => '1E3A8A'],
                ],
            ],
        ];
        $sheet->getStyle("A{$headerRow}:{$lastColLetter}{$headerRow}")->applyFromArray($styleHeader);
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        // Data Rows
        $currentRow = 7;
        $no = 1;
        $styleDataRow = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'E2E8F0'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'font' => [
                'size' => 9.5,
            ]
        ];

        foreach ($saranaList as $s) {
            $isJalan = ($s->jenis_sarana == 'JALAN');

            // Koordinat
            $coordAwalText = '-';
            $coordAkhirText = '-';
            if (!empty($s->koordinat_polyline)) {
                $cList = json_decode($s->koordinat_polyline, true);
                if (is_array($cList) && count($cList) > 0) {
                    $isMulti = (is_array($cList[0]) && count($cList[0]) > 0 && is_array($cList[0][0]));
                    $ptAwal = $isMulti ? $cList[0][0] : $cList[0];
                    $lastSeg = $isMulti ? end($cList) : $cList;
                    $ptAkhir = is_array($lastSeg) ? end($lastSeg) : null;
                    if (isset($ptAwal[0]) && isset($ptAwal[1])) {
                        $coordAwalText = number_format((float)$ptAwal[1], 3, '.', '') . ', ' . number_format((float)$ptAwal[0], 3, '.', '');
                    }
                    if (isset($ptAkhir[0]) && isset($ptAkhir[1])) {
                        $coordAkhirText = number_format((float)$ptAkhir[1], 3, '.', '') . ', ' . number_format((float)$ptAkhir[0], 3, '.', '');
                    }
                }
            }

            // Konstruksi
            $konstruksiText = $isJalan 
                ? ($s->kondisi_eksisting ?: ($s->jenis_jalan ?: '-'))
                : ($s->kondisi_eksisting ?: '-');

            $extraEksisting = '';
            if ($isJalan && !empty($s->jenis_jalan) && $s->jenis_jalan != $s->kondisi_eksisting) {
                $extraEksisting = $s->jenis_jalan;
            } elseif (!$isJalan && (!empty($s->jenis_saluran) || !empty($s->tipe_saluran))) {
                $jnsS = trim($s->jenis_saluran ?? '');
                $tipS = trim($s->tipe_saluran ?? '');
                $extraEksisting = ($jnsS && $tipS && strcasecmp($jnsS, $tipS) !== 0) ? ($jnsS . ' (' . $tipS . ')') : ($jnsS ?: $tipS);
            }
            if ($isJalan && !empty($s->ketebalan)) {
                $extraEksisting .= ($extraEksisting ? "\n" : "") . "Tebal: " . $s->ketebalan;
            }

            // Status Aset
            $stAsset = !empty($s->status_asset) ? $s->status_asset : self::determineStatusAsset($s->sumber_dana);
            $rtRwText = (!empty($s->rt) || !empty($s->rw)) ? 'RT ' . ($s->rt ?: '-') . ' / RW ' . ($s->rw ?: '-') : 'RT/RW -';

            $colIdx = 1;
            foreach ($selectedColumns as $colKey) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
                $cellCoord = $colLetter . $currentRow;

                switch ($colKey) {
                    case 'no':
                        $sheet->setCellValue($cellCoord, $no);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    case 'jenis_sarana':
                        $sheet->setCellValue($cellCoord, $isJalan ? 'Jalan' : 'Drainase');
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle($cellCoord)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($isJalan ? 'FFD97706' : 'FF0284C7'));
                        break;
                    case 'alamat':
                        $sheet->setCellValue($cellCoord, ($s->nama_sarana ?: '-') . "\n" . $rtRwText);
                        $sheet->getStyle($cellCoord)->getAlignment()->setWrapText(true);
                        break;
                    case 'dimensi_fisik':
                        $dimLines = ['P: ' . number_format((float)$s->panjang_meter, 1) . ' m'];
                        if ($isJalan) {
                            $dimLines[] = 'L: ' . ($s->lebar_meter > 0 ? number_format((float)$s->lebar_meter, 1) . ' m' : '-');
                            $dimLines[] = 'Luas: ' . ($s->luas_m2 > 0 ? number_format((float)$s->luas_m2, 1) . ' m²' : '-');
                        }
                        $sheet->setCellValue($cellCoord, implode("\n", $dimLines));
                        $sheet->getStyle($cellCoord)->getAlignment()->setWrapText(true);
                        break;
                    case 'koordinat':
                        if ($coordAwalText !== '-' || $coordAkhirText !== '-') {
                            $sheet->setCellValue($cellCoord, "Awal: " . $coordAwalText . "\nAkhir: " . $coordAkhirText);
                        } else {
                            $sheet->setCellValue($cellCoord, '-');
                        }
                        $sheet->getStyle($cellCoord)->getAlignment()->setWrapText(true);
                        $sheet->getStyle($cellCoord)->getFont()->setSize(8.5);
                        break;
                    case 'kondisi_eksisting':
                        $eksVal = $konstruksiText . ($extraEksisting ? "\n" . $extraEksisting : '');
                        $sheet->setCellValue($cellCoord, $eksVal);
                        $sheet->getStyle($cellCoord)->getAlignment()->setWrapText(true);
                        break;
                    case 'kondisi':
                        $valText = ((int)$s->validasi === 1) ? 'Valid' : 'Pending';
                        $sheet->setCellValue($cellCoord, ($s->kondisi ?: 'Baik') . "\n(" . $valText . ")");
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
                        break;
                    case 'sumber_dana':
                        $sdVal = ($s->sumber_dana ?: '-');
                        $sub = [];
                        if (!empty($s->tahun_bangun)) $sub[] = 'Th. ' . $s->tahun_bangun;
                        if (!empty($s->jumlah_dana) && (float)$s->jumlah_dana > 0) $sub[] = '(Rp ' . number_format((float)$s->jumlah_dana, 0, ',', '.') . ')';
                        if (!empty($sub)) $sdVal .= "\n" . implode(' ', $sub);
                        $sheet->setCellValue($cellCoord, $sdVal);
                        $sheet->getStyle($cellCoord)->getAlignment()->setWrapText(true);
                        break;
                    case 'status':
                        $sheet->setCellValue($cellCoord, $stAsset);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle($cellCoord)->getFont()->setBold(true);
                        if (trim($stAsset) === 'Aset Pemda') {
                            $sheet->getStyle($cellCoord)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF16A34A'));
                        } elseif (trim($stAsset) === 'Perencanaan') {
                            $sheet->getStyle($cellCoord)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF2563EB'));
                        }
                        break;
                }
                $colIdx++;
            }

            $sheet->getStyle("A{$currentRow}:{$lastColLetter}{$currentRow}")->applyFromArray($styleDataRow);

            if ($no % 2 === 0) {
                $sheet->getStyle("A{$currentRow}:{$lastColLetter}{$currentRow}")->getFill()
                      ->setFillType(Fill::FILL_SOLID)
                      ->getStartColor()->setRGB('F8FAFC');
            }

            $currentRow++;
            $no++;
        }

        // Auto width
        for ($i = 1; $i <= $totalCols; $i++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Export Data Rekap Kegiatan & Kontrak PSU (Excel / PDF)
     */
    public function export_paket() {
        $rawStatusTahap = strtolower(trim((string)($this->input->post('status_tahap') ?: $this->input->get('status_tahap', true))));
        $statusTahap = ($rawStatusTahap === 'keduanya' || $rawStatusTahap === 'semua') ? '' : $rawStatusTahap;

        $filters = [
            'tahun'        => $this->input->post('tahun') ?: $this->input->get('tahun', true),
            'sumber_dana'  => $this->input->post('sumber_dana') ?: $this->input->get('sumber_dana', true),
            'status_tahap' => $statusTahap,
            'id_kec'       => $this->input->post('id_kec') ?: $this->input->get('id_kec', true),
            'id_desa'      => $this->input->post('id_desa') ?: $this->input->get('id_desa', true)
        ];

        $format = strtolower(trim((string)$this->input->post('format') ?: $this->input->get('format') ?: 'xlsx'));
        $selectedColumns = $this->input->post('kolom');

        if (!is_array($selectedColumns) || empty($selectedColumns)) {
            $selectedColumns = [
                'no', 'nama_kegiatan', 'penyedia_jasa', 'tanggal_kontrak',
                'nomor_kontrak', 'pagu', 'jalan_panjang', 'jalan_lebar',
                'jalan_ketebalan', 'drainase_panjang', 'drainase_tipe', 'titik_koordinat'
            ];
        }

        $colHeaderMap = [
            'no'               => 'No',
            'kode_paket'       => 'Kode Paket',
            'nama_kegiatan'    => 'Nama Kegiatan & Pekerjaan',
            'tahun'            => 'Tahun',
            'wilayah'          => 'Lokasi Wilayah',
            'penyedia_jasa'    => 'Pengelola Jasa',
            'tanggal_kontrak'  => 'Tanggal Kontrak',
            'nomor_kontrak'    => 'Nomor Kontrak',
            'pagu'             => 'Pagu / Nilai (Rp)',
            'jalan_panjang'    => 'Panjang Jalan (m)',
            'jalan_lebar'      => 'Lebar Jalan (m)',
            'jalan_ketebalan'  => 'Ketebalan (cm)',
            'drainase_panjang' => 'Panjang Drainase (m)',
            'drainase_tipe'    => 'Tipe Saluran',
            'titik_koordinat'  => 'Titik Koordinat Awal',
            'status_tahap'     => 'Status Tahap'
        ];

        $paketList = $this->PsuModel->getPaketList($filters);

        // Petakan baris data
        $rows = [];
        $no = 1;
        foreach ($paketList as $p) {
            $kegiatanText = trim($p->kegiatan ?: 'Pekerjaan Fisik');
            $namaPaketText = trim($p->nama_paket ?: '-');

            $paguNilai = (float)($p->total_dana_paket > 0 ? $p->total_dana_paket : ($p->pagu_anggaran > 0 ? $p->pagu_anggaran : $p->nilai_kontrak));

            $tglKontrakText = '-';
            if (!empty($p->tanggal_kontrak) && $p->tanggal_kontrak !== '0000-00-00') {
                $tglKontrakText = date('d/m/Y', strtotime($p->tanggal_kontrak));
            }

            $items = !empty($p->items) ? $p->items : [];

            if (empty($items)) {
                $rows[] = [
                    'no'              => $no++,
                    'kode_paket'      => $p->kode_paket,
                    'nama_kegiatan'   => ($kegiatanText !== '' && strcasecmp($kegiatanText, $namaPaketText) !== 0) ? ($kegiatanText . ' - ' . $namaPaketText) : $namaPaketText,
                    'tahun'           => $p->tahun ?: '-',
                    'wilayah'         => (!empty($p->desa_names) ? implode(', ', $p->desa_names) : '-') . (!empty($p->kecamatan_names) ? ' (Kec. ' . implode(', ', $p->kecamatan_names) . ')' : ''),
                    'penyedia_jasa'   => $p->penyedia_jasa ?: '-',
                    'tanggal_kontrak' => $tglKontrakText,
                    'nomor_kontrak'   => $p->nomor_kontrak ?: '-',
                    'pagu'            => $paguNilai,
                    'jalan_panjang'   => '-',
                    'jalan_lebar'     => '-',
                    'jalan_ketebalan' => '-',
                    'drainase_panjang'=> '-',
                    'drainase_tipe'   => '-',
                    'titik_koordinat' => '-',
                    'status_tahap'    => ucfirst($p->status_tahap ?: 'Realisasi')
                ];
            } else {
                $isMulti = count($items) > 1;
                foreach ($items as $idx => $it) {
                    $isJalan = (strtoupper($it->jenis_sarana ?? '') === 'JALAN');

                    $displayNama = ($kegiatanText !== '' && strcasecmp($kegiatanText, $namaPaketText) !== 0) ? ($kegiatanText . ' - ' . $namaPaketText) : $namaPaketText;
                    if ($isMulti && !empty($it->nama_sarana)) {
                        $displayNama .= " (" . $it->nama_sarana . ")";
                    }

                    // Koordinat Titik Awal
                    $coordAwal = '-';
                    if (!empty($it->koordinat_polyline)) {
                        $poly = json_decode($it->koordinat_polyline, true);
                        if (is_array($poly) && count($poly) > 0 && isset($poly[0][0]) && isset($poly[0][1])) {
                            // index 0: Lng, index 1: Lat
                            $coordAwal = number_format((float)$poly[0][1], 6, '.', '') . ', ' . number_format((float)$poly[0][0], 6, '.', '');
                        }
                    }

                    $pjg = (float)($it->panjang_penanganan > 0 ? $it->panjang_penanganan : $it->panjang_asli);
                    $lbr = (float)($it->lebar_penanganan > 0 ? $it->lebar_penanganan : $it->lebar_asli);

                    $tebalVal = trim($it->ketebalan ?? '');
                    if ($tebalVal !== '' && is_numeric($tebalVal)) {
                        $tebalVal .= ' cm';
                    }

                    $tipeSaluranVal = trim($it->tipe_saluran ?? '');
                    if (empty($tipeSaluranVal)) {
                        $tipeSaluranVal = trim($it->riwayat_jenis_saluran ?? ($it->jenis_saluran ?? ''));
                    }

                    $wilayahStr = ($it->nama_desa ?: '-') . ($it->nama_kecamatan ? ' (Kec. ' . $it->nama_kecamatan . ')' : '');

                    $rows[] = [
                        'no'              => $no++,
                        'kode_paket'      => $p->kode_paket,
                        'nama_kegiatan'   => $displayNama,
                        'tahun'           => $p->tahun ?: '-',
                        'wilayah'         => $wilayahStr,
                        'penyedia_jasa'   => $p->penyedia_jasa ?: '-',
                        'tanggal_kontrak' => $tglKontrakText,
                        'nomor_kontrak'   => $p->nomor_kontrak ?: '-',
                        'pagu'            => ($idx === 0 || !$isMulti) ? $paguNilai : 0,
                        'jalan_panjang'   => $isJalan ? ($pjg > 0 ? $pjg : '-') : '-',
                        'jalan_lebar'     => $isJalan ? ($lbr > 0 ? $lbr : '-') : '-',
                        'jalan_ketebalan' => $isJalan ? ($tebalVal ?: '-') : '-',
                        'drainase_panjang'=> !$isJalan ? ($pjg > 0 ? $pjg : '-') : '-',
                        'drainase_tipe'   => !$isJalan ? ($tipeSaluranVal ?: '-') : '-',
                        'titik_koordinat' => $coordAwal,
                        'status_tahap'    => ucfirst($p->status_tahap ?: 'Realisasi')
                    ];
                }
            }
        }

        $fileName = "Rekap_Kegiatan_PSU_" . date('Ymd_His');

        // ==========================================
        // 1. EXPORT KE DOKUMEN PDF
        // ==========================================
        if ($format === 'pdf') {
            $dataPdf = [
                'rows'            => $rows,
                'selectedColumns' => $selectedColumns,
                'colHeaderMap'    => $colHeaderMap,
                'filters'         => $filters
            ];

            $html = $this->load->view('admin/psu/paket_export_pdf', $dataPdf, true);

            $mpdf = new \Mpdf\Mpdf([
                'mode'          => 'utf-8',
                'format'        => 'A4-L',
                'orientation'   => 'L',
                'tempDir'       => sys_get_temp_dir(),
                'margin_left'   => 8,
                'margin_right'  => 8,
                'margin_top'    => 8,
                'margin_bottom' => 10
            ]);

            $mpdf->SetHTMLFooter('<div style="text-align: right; font-size: 7pt; color: #64748b;">Halaman {PAGENO} dari {nbpg}</div>');
            $mpdf->WriteHTML($html);
            $mpdf->Output($fileName . '.pdf', 'I');
            exit;
        }

        // ==========================================
        // 2. EXPORT KE EXCEL (.XLSX)
        // ==========================================
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Kegiatan PSU');

        $totalCols = count($selectedColumns);
        $lastColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);

        // Header Dokumen
        $sheet->setCellValue('A1', 'PEMERINTAH KABUPATEN KAMPAR - DINAS PERUMAHAN DAN KAWASAN PERMUKIMAN');
        $sheet->mergeCells("A1:{$lastColLetter}1");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(11)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF475569'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'REKAPITULASI PAKET KEGIATAN & DPA PRASARANA, SARANA, DAN UTILITAS (PSU)');
        $sheet->mergeCells("A2:{$lastColLetter}2");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E293B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $filterText = 'Filter: ';
        $filterText .= !empty($filters['status_tahap']) ? ('Tahap ' . ucfirst($filters['status_tahap'])) : 'Tahap Keduanya (Perencanaan & Realisasi)';
        $filterText .= !empty($filters['tahun']) ? ' | Tahun: ' . $filters['tahun'] : '';
        $filterText .= !empty($filters['sumber_dana']) ? ' | Sumber Dana: ' . $filters['sumber_dana'] : '';
        $filterText .= ' | Tanggal Unduh: ' . date('d/m/Y H:i') . ' WIB | Total: ' . count($rows) . ' Data';

        $sheet->setCellValue('A3', $filterText);
        $sheet->mergeCells("A3:{$lastColLetter}3");
        $sheet->getStyle('A3')->getFont()->setItalic(true)->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Tabel (Baris 5)
        $headerRow = 5;
        $colIdx = 1;
        foreach ($selectedColumns as $colKey) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
            $sheet->setCellValue("{$colLetter}{$headerRow}", $colHeaderMap[$colKey] ?? $colKey);
            $colIdx++;
        }

        $styleHeader = [
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 10
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E40AF']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => '1E3A8A']
                ]
            ]
        ];
        $sheet->getStyle("A{$headerRow}:{$lastColLetter}{$headerRow}")->applyFromArray($styleHeader);
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        // Isi Data Tabel
        $currentRow = 6;
        $styleDataRow = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'CBD5E1']
                ]
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'font' => [
                'size' => 9.5
            ]
        ];

        foreach ($rows as $r) {
            $colIdx = 1;
            foreach ($selectedColumns as $colKey) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
                $cellCoord = "{$colLetter}{$currentRow}";
                $val = $r[$colKey] ?? '-';

                switch ($colKey) {
                    case 'no':
                        $sheet->setCellValue($cellCoord, $val);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    case 'kode_paket':
                    case 'tahun':
                    case 'tanggal_kontrak':
                    case 'nomor_kontrak':
                    case 'status_tahap':
                        $sheet->setCellValueExplicit($cellCoord, (string)$val, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    case 'titik_koordinat':
                        $sheet->setCellValueExplicit($cellCoord, (string)$val, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    case 'pagu':
                        if ($val > 0) {
                            $sheet->setCellValue($cellCoord, (float)$val);
                            $sheet->getStyle($cellCoord)->getNumberFormat()->setFormatCode('#,##0');
                        } else {
                            $sheet->setCellValue($cellCoord, '-');
                            $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        }
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($cellCoord)->getFont()->setBold(true);
                        break;
                    case 'jalan_panjang':
                    case 'jalan_lebar':
                    case 'drainase_panjang':
                        if (is_numeric($val) && $val > 0) {
                            $sheet->setCellValue($cellCoord, (float)$val);
                            $sheet->getStyle($cellCoord)->getNumberFormat()->setFormatCode('#,##0.0');
                            $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        } else {
                            $sheet->setCellValue($cellCoord, '-');
                            $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        }
                        break;
                    case 'jalan_ketebalan':
                    case 'drainase_tipe':
                        $sheet->setCellValue($cellCoord, $val);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        break;
                    default:
                        $sheet->setCellValue($cellCoord, $val);
                        $sheet->getStyle($cellCoord)->getAlignment()->setWrapText(true);
                        break;
                }
                $colIdx++;
            }

            $sheet->getStyle("A{$currentRow}:{$lastColLetter}{$currentRow}")->applyFromArray($styleDataRow);

            if (($currentRow - 5) % 2 === 0) {
                $sheet->getStyle("A{$currentRow}:{$lastColLetter}{$currentRow}")->getFill()
                      ->setFillType(Fill::FILL_SOLID)
                      ->getStartColor()->setRGB('F8FAFC');
            }

            $currentRow++;
        }

        // Auto width
        for ($i = 1; $i <= $totalCols; $i++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Detail Inventarisasi Sarana PSU per Desa (Jalan & Drainase)
     */
    public function desa($id = null) {
        if (empty($id)) {
            redirect('psu/wilayah');
        }

        $desa = $this->PsuModel->getDesaById($id);
        if (!$desa) {
            show_404();
        }

        $data = $this->getCommonData();
        $data['desa'] = $desa;
        $data['title'] = 'Daftar Inventarisasi PSU Desa ' . $desa->nama_desa;
        $data['sarana_list'] = $this->PsuModel->getSaranaByDesa($desa->id_desa ?: $desa->id);
        $data['desa_summary'] = $this->PsuModel->getSummaryStatsByDesa($desa->id_desa ?: $desa->id);
        $data['desa_list'] = $this->PsuModel->getDesaList();
        $data['komersil_list'] = $this->PsuModel->getKomersilWithDelineasi($desa->id_desa ?: $desa->id);

        $this->load->view('_partials/header');
        $this->load->view('_partials/navbar', $data);
        $this->load->view('_partials/sidebar', $data);
        $this->load->view('admin/psu/desa_inventaris', $data);
        $this->load->view('_partials/footer');
    }

    /**
     * Menu 2: Sarana Jalan Permukiman
     */
    public function jalan() {
        $data = $this->getCommonData();
        $data['title'] = 'Data Sarana Jalan Permukiman';
        $data['sarana_list'] = $this->PsuModel->getSaranaList('JALAN');
        $data['desa_list'] = $this->PsuModel->getDesaList();
        $data['komersil_list'] = $this->PsuModel->getKomersilWithDelineasi();
        $data['jenis_aktif'] = 'JALAN';

        $this->load->view('_partials/header');
        $this->load->view('_partials/navbar', $data);
        $this->load->view('_partials/sidebar', $data);
        $this->load->view('admin/psu/jalan', $data);
        $this->load->view('_partials/footer');
    }

    /**
     * Menu 3: Sarana Drainase Lingkungan
     */
    public function drainase() {
        $data = $this->getCommonData();
        $data['title'] = 'Data Sarana Drainase Lingkungan';
        $data['sarana_list'] = $this->PsuModel->getSaranaList('DRAINASE');
        $data['desa_list'] = $this->PsuModel->getDesaList();
        $data['komersil_list'] = $this->PsuModel->getKomersilWithDelineasi();
        $data['jenis_aktif'] = 'DRAINASE';

        $this->load->view('_partials/header');
        $this->load->view('_partials/navbar', $data);
        $this->load->view('_partials/sidebar', $data);
        $this->load->view('admin/psu/drainase', $data);
        $this->load->view('_partials/footer');
    }

    /**
     * Menu 4: Paket DPA & Kegiatan Perkim (Perencanaan & Realisasi per Tahun Anggaran)
     */
    public function paket() {
        $filters = [
            'tahun'        => $this->input->get('tahun', true),
            'sumber_dana'  => $this->input->get('sumber_dana', true),
            'status_tahap' => $this->input->get('status_tahap', true),
            'id_kec'       => $this->input->get('id_kec', true),
            'id_desa'      => $this->input->get('id_desa', true)
        ];

        $data = $this->getCommonData();
        $data['title'] = 'Rekap Kegiatan & DPA';
        $data['summary_paket'] = $this->PsuModel->getPaketSummaryStats($filters);
        $data['paket_list'] = $this->PsuModel->getPaketList($filters);
        $data['filters'] = $filters;
        $data['desa_list'] = $this->PsuModel->getDesaList($filters['id_kec'] ?? null);

        $this->load->view('_partials/header');
        $this->load->view('_partials/navbar', $data);
        $this->load->view('_partials/sidebar', $data);
        $this->load->view('admin/psu/paket', $data);
        $this->load->view('_partials/footer');
    }

    /**
     * AJAX: Detail Paket Pekerjaan untuk Modal & Peta GIS Spasial
     */
    public function getDetailPaket($kodePaket = null) {
        if ($kodePaket === null) {
            $kodePaket = $this->input->get_post('kode_paket');
        }
        $detail = $this->PsuModel->getPaketDetail($kodePaket);
        if ($detail) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => true,
                     'data'    => $detail
                 ]));
        } else {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Data paket tidak ditemukan.'
                 ]));
        }
    }

    /**
     * Menu 5: Peta GIS PSU (WebGIS Interaktif)
     */
    public function peta() {
        $data = $this->getCommonData();
        $data['title'] = 'Peta GIS PSU Permukiman';

        $this->load->view('_partials/header');
        $this->load->view('_partials/navbar', $data);
        $this->load->view('_partials/sidebar', $data);
        $this->load->view('admin/psu/peta', $data);
        $this->load->view('_partials/footer');
    }

    // =========================================================================
    // AJAX & API ENDPOINTS
    // =========================================================================

    public function getMapData() {
        $idKec  = $this->input->get_post('id_kec');
        $idDesa = $this->input->get_post('id_desa');
        $jenis  = $this->input->get_post('jenis');

        $mapData = $this->PsuModel->getMapData($idKec, $idDesa, $jenis);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => true,
                 'data' => $mapData
             ]));
    }

    public function getDesaByKecamatan($idKec = null) {
        if ($idKec === null) {
            $idKec = $this->input->get_post('id_kec');
        }
        $list = $this->PsuModel->getDesaList($idKec);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => true,
                 'data' => $list
             ]));
    }

    public function getDetailSarana($id) {
        $detail = $this->PsuModel->getSaranaById($id);
        if ($detail) {
            $isAdmin = $this->isAdmin();
            $currentUserId = $this->session->userdata('userid');

            $canEdit = false;
            $canDelete = false;
            if ((int)$detail->validasi === 1) {
                if ($isAdmin) {
                    $canEdit = true;
                    $canDelete = true;
                }
            } else {
                if ($isAdmin || (!empty($detail->user_id) && (string)$detail->user_id === (string)$currentUserId)) {
                    $canEdit = true;
                    $canDelete = true;
                }
            }

            $detail->can_edit = $canEdit;
            $detail->can_delete = $canDelete;
            $detail->can_validate = $isAdmin || $this->isVerifikator();

            $fotos = [];
            if (!empty($detail->foto)) {
                $decoded = json_decode($detail->foto, true);
                if (is_array($decoded)) {
                    foreach ($decoded as $f) {
                        $fotos[] = base_url('apinew/images/' . ltrim($f, '/'));
                    }
                } else {
                    $fotos[] = base_url('apinew/images/' . ltrim($detail->foto, '/'));
                }
            }
            $detail->fotos_url = $fotos;
            $detail->latest_perencanaan = $this->PsuModel->getLatestRiwayatPerencanaan($id);
            $detail->active_riwayat = $this->PsuModel->getActiveRiwayat($id);

            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => true,
                     'data' => $detail
                 ]));
        } else {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Data sarana tidak ditemukan'
                 ]));
        }
    }

    public function toggleValidasi() {
        if (!$this->isAdmin() && !$this->isVerifikator()) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Hanya Administrator atau Verifikator yang berhak mengubah status validasi data.'
                 ]));
            return;
        }

        $id = (int)$this->input->post('id');
        $validasi = (int)$this->input->post('validasi');

        $updated = $this->PsuModel->validateSarana($id, $validasi);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => (bool)$updated,
                 'message' => $updated ? 'Status validasi berhasil diperbarui' : 'Gagal memperbarui validasi'
             ]));
    }

    public function hapusSarana() {
        $id = (int)$this->input->post('id');
        $sarana = $this->PsuModel->getSaranaById($id);
        if (!$sarana) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Data sarana tidak ditemukan'
                 ]));
            return;
        }

        $isAdmin = $this->isAdmin();
        $currentUserId = $this->session->userdata('userid');

        if ((int)$sarana->validasi === 1) {
            if (!$isAdmin) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false,
                         'message' => 'Data sarana telah divalidasi. Hanya Administrator yang dapat menghapus data ini.'
                     ]));
                return;
            }
        } else {
            if (!$isAdmin && (string)$sarana->user_id !== (string)$currentUserId) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false,
                         'message' => 'Data ini hanya dapat dihapus oleh Administrator atau user yang menginputnya.'
                     ]));
                return;
            }
        }

        $deleted = $this->PsuModel->deleteSarana($id);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => (bool)$deleted,
                 'message' => $deleted ? 'Sarana berhasil dihapus' : 'Gagal menghapus data sarana'
             ]));
    }

    public function getMasterKecamatan() {
        $list = $this->PsuModel->getMasterKecamatanList();
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode(['success' => true, 'data' => $list]));
    }

    public function getMasterDesa() {
        $idKec = $this->input->get_post('id_kec');
        $excludeExisting = $this->input->get_post('exclude_existing');
        // Default mengecualikan desa yang sudah terdaftar di psu_desa
        $shouldExclude = ($excludeExisting === null || $excludeExisting === '' || $excludeExisting == '1' || $excludeExisting === true || $excludeExisting === 'true');
        $list = $this->PsuModel->getMasterDesaList($idKec, $shouldExclude);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode(['success' => true, 'data' => $list]));
    }

    public function simpanKecamatan() {
        $idKec = (int)$this->input->post('id_kec');
        $namaKec = trim((string)$this->input->post('nama_kecamatan'));
        $polygon = trim((string)$this->input->post('polygon_coordinates'));
        $luasM2 = (float)$this->input->post('luas_m2');
        $deskripsi = trim((string)$this->input->post('deskripsi'));

        if (empty($idKec) || empty($namaKec)) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode(['success' => false, 'message' => 'Kecamatan wajib dipilih / diisi']));
            return;
        }

        $data = [
            'id_kec'              => $idKec,
            'nama_kecamatan'      => $namaKec,
            'polygon_coordinates' => !empty($polygon) ? $polygon : null,
            'luas_m2'             => $luasM2,
            'deskripsi'           => $deskripsi
        ];

        $saved = $this->PsuModel->saveKecamatan($data);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => (bool)$saved,
                 'message' => $saved ? 'Data delineasi kecamatan berhasil disimpan' : 'Gagal menyimpan data kecamatan'
             ]));
    }

    public function hapusKecamatan() {
        $idKec = (int)$this->input->post('id_kec');
        $deleted = $this->PsuModel->deleteKecamatan($idKec);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => (bool)$deleted,
                 'message' => $deleted ? 'Kecamatan berhasil dihapus' : 'Kecamatan tidak dapat dihapus karena masih memiliki data desa terkait'
             ]));
    }

    public function simpanDesa() {
        $idKec = (int)$this->input->post('id_kec');
        $namaKec = trim((string)$this->input->post('nama_kecamatan'));
        $idDesa = (int)$this->input->post('id_desa');
        $namaDesa = trim((string)$this->input->post('nama_desa'));
        $polygon = trim((string)$this->input->post('polygon_coordinates'));
        $luasM2 = (float)$this->input->post('luas_m2');
        $deskripsi = trim((string)$this->input->post('deskripsi'));

        if (empty($idDesa) || empty($namaDesa)) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode(['success' => false, 'message' => 'Desa wajib dipilih / diisi']));
            return;
        }

        $data = [
            'id_kec'              => $idKec,
            'nama_kecamatan'      => $namaKec,
            'id_desa'             => $idDesa,
            'nama_desa'           => $namaDesa,
            'polygon_coordinates' => !empty($polygon) ? $polygon : null,
            'luas_m2'             => $luasM2,
            'deskripsi'           => $deskripsi
        ];

        $saved = $this->PsuModel->saveDesa($data);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => (bool)$saved,
                 'message' => $saved ? 'Data delineasi desa berhasil disimpan' : 'Gagal menyimpan data desa'
             ]));
    }

    public function hapusDesa() {
        $idDesa = (int)$this->input->post('id_desa');
        $deleted = $this->PsuModel->deleteDesa($idDesa);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => (bool)$deleted,
                 'message' => $deleted ? 'Desa berhasil dihapus' : 'Desa tidak dapat dihapus karena masih memiliki data sarana terkait'
             ]));
    }

    private function doUploadFotos($prefix = 'sarana') {
        $uploaded = [];
        if (!isset($_FILES['foto'])) {
            return $uploaded;
        }

        $targetDir = FCPATH . 'apinew/images/psu/';
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0777, true);
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (is_array($_FILES['foto']['name'])) {
            $totalFiles = count($_FILES['foto']['name']);
            for ($i = 0; $i < $totalFiles; $i++) {
                if ($_FILES['foto']['error'][$i] === UPLOAD_ERR_OK && $_FILES['foto']['size'][$i] > 0) {
                    $ext = strtolower(pathinfo($_FILES['foto']['name'][$i], PATHINFO_EXTENSION));
                    if (!in_array($ext, $allowedExt)) {
                        $ext = 'jpg';
                    }
                    $fileName = $prefix . '_' . date('Ymd_His') . '_' . uniqid() . '_' . $i . '.' . $ext;
                    $targetPath = $targetDir . $fileName;
                    if (move_uploaded_file($_FILES['foto']['tmp_name'][$i], $targetPath)) {
                        $uploaded[] = 'psu/' . $fileName;
                    }
                }
            }
        } else {
            if ($_FILES['foto']['error'] === UPLOAD_ERR_OK && $_FILES['foto']['size'] > 0) {
                $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowedExt)) {
                    $ext = 'jpg';
                }
                $fileName = $prefix . '_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
                $targetPath = $targetDir . $fileName;
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetPath)) {
                    $uploaded[] = 'psu/' . $fileName;
                }
            }
        }

        return $uploaded;
    }

    public function simpanSarana() {
        $id          = (int)$this->input->post('id');
        $desaId      = (int)$this->input->post('desa_id');
        $jenisSarana = strtoupper(trim((string)$this->input->post('jenis_sarana')));
        $namaSarana  = trim((string)$this->input->post('nama_sarana'));
        $polyline    = trim((string)$this->input->post('koordinat_polyline'));
        $rt          = trim((string)$this->input->post('rt'));
        $rw          = trim((string)$this->input->post('rw'));

        $komersilId  = (int)$this->input->post('komersil_id') ?: null;
        if ($komersilId) {
            $kRow = $this->db->where('id', $komersilId)->get('komersil')->row();
            if ($kRow) {
                if (!empty($kRow->id_desa)) {
                    $desaId = (int)$kRow->id_desa;
                }
                if (empty($namaSarana)) {
                    $namaSarana = !empty($kRow->alamat) ? $kRow->alamat : ('Perumahan ' . ($kRow->nama_perumahan ?? ''));
                }
                if (empty($rt) && !empty($kRow->rt)) {
                    $rt = $kRow->rt;
                }
                if (empty($rw) && !empty($kRow->rw)) {
                    $rw = $kRow->rw;
                }
            }
        }

        if ($komersilId && empty($desaId)) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Data Desa (id_desa) pada Perumahan ini belum terisi di tabel komersil!'
                 ]));
            return;
        }

        if (empty($desaId) || empty($jenisSarana) || empty($polyline)) {
            $missing = [];
            if (empty($desaId)) $missing[] = 'Desa';
            if (empty($jenisSarana)) $missing[] = 'Jenis Sarana';
            if (empty($polyline)) $missing[] = 'Gambar Garis Koordinat';
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false, 
                     'message' => implode(', ', $missing) . ' wajib diisi!'
                 ]));
            return;
        }

        if (empty($this->input->post('komersil_id'))) {
            if (empty($rt)) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'RT wajib diisi!'
                     ]));
                return;
            }

            if (empty($rw)) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'RW wajib diisi!'
                     ]));
                return;
            }
        }

        $isAdmin = $this->isAdmin();
        $currentUserId = $this->session->userdata('userid') ?: '1';
        $existing = null;

        if ($id > 0) {
            $existing = $this->PsuModel->getSaranaById($id);
            if (!$existing) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false,
                         'message' => 'Data sarana tidak ditemukan'
                     ]));
                return;
            }

            if ((int)$existing->validasi === 1) {
                if (!$isAdmin) {
                    $this->output
                         ->set_content_type('application/json')
                         ->set_output(json_encode([
                             'success' => false,
                             'message' => 'Data sarana telah divalidasi. Hanya Administrator yang dapat mengubah data ini.'
                         ]));
                    return;
                }
            } else {
                if (!$isAdmin && (string)$existing->user_id !== (string)$currentUserId) {
                    $this->output
                         ->set_content_type('application/json')
                         ->set_output(json_encode([
                             'success' => false,
                             'message' => 'Data ini hanya dapat diubah oleh Administrator atau user yang menginputnya.'
                         ]));
                    return;
                }
            }
        }

        $panjangMeter = (float)$this->input->post('panjang_meter');
        $lebarMeter   = (float)$this->input->post('lebar_meter');
        $luasM2       = (float)$this->input->post('luas_m2');

        if ($jenisSarana == 'JALAN') {
            if ($luasM2 <= 0 && $panjangMeter > 0 && $lebarMeter > 0) {
                $luasM2 = $panjangMeter * $lebarMeter;
            }

            if ($lebarMeter <= 0) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'Lebar ruas jalan (m) wajib diisi!'
                     ]));
                return;
            }
        } else {
            // DRAINASE: lebar dan luas dihilangkan
            $lebarMeter = 0;
            $luasM2     = 0;
        }

        $kondisiEksisting = trim((string)$this->input->post('kondisi_eksisting'));
        if (empty($kondisiEksisting)) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false, 
                     'message' => 'Kondisi eksisting wajib dipilih!'
                 ]));
            return;
        }

        $jenisJalan = $jenisSarana == 'JALAN' ? trim((string)$this->input->post('jenis_jalan')) : '';
        $ketebalan  = $jenisSarana == 'JALAN' ? trim((string)$this->input->post('ketebalan')) : '';
        if ($jenisSarana == 'JALAN' && stripos($kondisiEksisting, 'belum') === false) {
            if (empty($jenisJalan)) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'Jenis jalan wajib dipilih!'
                     ]));
                return;
            }
            if (empty($ketebalan)) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'Ketebalan jalan wajib diisi!'
                     ]));
                return;
            }
        }

        $jenisSaluran = $jenisSarana == 'DRAINASE' ? trim((string)$this->input->post('jenis_saluran')) : '';
        $klasifikasiSaluran = $jenisSarana == 'DRAINASE' ? trim((string)$this->input->post('klasifikasi_saluran')) : '';
        if ($jenisSarana == 'DRAINASE' && $kondisiEksisting == 'Terbangun' && empty($jenisSaluran)) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false, 
                     'message' => 'Jenis saluran wajib dipilih!'
                 ]));
            return;
        }

        $tahunBangun      = trim((string)$this->input->post('tahun_bangun'));
        $sumberDana       = trim((string)$this->input->post('sumber_dana'));
        $jumlahDana       = trim((string)$this->input->post('jumlah_dana'));

        $isBelumJalan = ($jenisSarana == 'JALAN' && stripos($kondisiEksisting, 'belum') !== false);
        $isBelumDrainase = ($jenisSarana == 'DRAINASE' && (stripos($kondisiEksisting, 'belum') !== false || stripos($kondisiEksisting, 'tanah') !== false));
        if (!$isBelumJalan && !$isBelumDrainase) {
            if (empty($tahunBangun) || (int)$tahunBangun <= 0) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'Tahun pembangunan wajib diisi!'
                     ]));
                return;
            }
            if (empty($sumberDana)) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'Sumber dana wajib dipilih!'
                     ]));
                return;
            }
            $cleanDanaStr = preg_replace('/[^0-9]/', '', (string)$jumlahDana);
            if ($cleanDanaStr === '') {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'Jumlah dana / biaya wajib diisi (boleh Rp 0)!'
                     ]));
                return;
            }
            $cleanDana = (int)$cleanDanaStr;
        }

        $cleanDana = (int)preg_replace('/[^0-9]/', '', (string)$jumlahDana);
        $jumlahDanaInt = (!$isBelumJalan && !$isBelumDrainase) ? $cleanDana : 0;
        $kondisi          = trim((string)$this->input->post('kondisi') ?: 'Baik');
        $jenisJalan       = $jenisSarana == 'JALAN' ? trim((string)$this->input->post('jenis_jalan')) : '';
        $ketebalan        = $jenisSarana == 'JALAN' ? trim((string)$this->input->post('ketebalan')) : '';
        $tipeSaluran      = $jenisSarana == 'DRAINASE' ? trim((string)$this->input->post('tipe_saluran')) : '';

        if ($jenisSarana == 'JALAN' && stripos($kondisiEksisting, 'belum') !== false) {
            $tahunBangun   = '';
            $sumberDana    = '';
            $jumlahDanaInt = 0;
            $kondisi       = 'Belum Ada';
            $jenisJalan    = 'Tanah';
            $ketebalan     = '';
        } elseif ($jenisSarana == 'DRAINASE') {
            $jenisJalan = '';
            $ketebalan  = '';
            $jenisSaluran = trim((string)$this->input->post('jenis_saluran')) ?: $tipeSaluran;
            if (stripos($kondisiEksisting, 'belum') !== false) {
                $tahunBangun   = '';
                $sumberDana    = '';
                $jumlahDanaInt = 0;
                $kondisi       = 'Belum Ada';
                $tipeSaluran   = '';
                $jenisSaluran  = '';
            } elseif (stripos($kondisiEksisting, 'tanah') !== false) {
                $tahunBangun   = '';
                $sumberDana    = '';
                $jumlahDanaInt = 0;
                $kondisi       = 'Belum Ada';
                $tipeSaluran   = '';
                $jenisSaluran  = 'Saluran tanah';
            } else {
                // Jika Pasangan batu, tipe_saluran selalu dikosongkan (di-hide)
                if (stripos($jenisSaluran, 'pasangan batu') !== false) {
                    $tipeSaluran = '';
                }
            }
        }

        $finalSumberDana = (!$isBelumJalan && !$isBelumDrainase) ? $sumberDana : '';
        $statusAsset     = self::determineStatusAsset($finalSumberDana);

        $komersilId = (int)$this->input->post('komersil_id') ?: null;
        if ($komersilId) {
            $kRow = $this->db->where('id', $komersilId)->get('komersil')->row();
            if ($kRow) {
                if (!empty($kRow->id_desa)) {
                    $desaId = (int)$kRow->id_desa;
                }
                if (empty($namaSarana)) {
                    $namaSarana = !empty($kRow->alamat) ? $kRow->alamat : ('Perumahan ' . ($kRow->nama_perumahan ?? ''));
                }
                if (empty($rt) && !empty($kRow->rt)) {
                    $rt = $kRow->rt;
                }
                if (empty($rw) && !empty($kRow->rw)) {
                    $rw = $kRow->rw;
                }
            }
        }
        $data = [
            'desa_id'            => $desaId,
            'komersil_id'        => $komersilId,
            'jenis_sarana'       => $jenisSarana,
            'nama_sarana'        => $namaSarana,
            'rt'                 => $rt,
            'rw'                 => $rw,
            'nama_sarana'        => !empty($namaSarana) ? $namaSarana : ($jenisSarana == 'JALAN' ? 'Ruas Jalan' : 'Saluran Drainase'),
            'rt'                 => trim((string)$this->input->post('rt')),
            'rw'                 => trim((string)$this->input->post('rw')),
            'panjang_meter'      => $panjangMeter,
            'lebar_meter'        => $lebarMeter,
            'luas_m2'            => $luasM2,
            'koordinat_polyline' => $polyline,
            'kondisi_eksisting'  => $kondisiEksisting,
            'tahun_bangun'       => $tahunBangun,
            'sumber_dana'        => $finalSumberDana,
            'status_asset'       => $statusAsset,
            'jumlah_dana'        => $jumlahDanaInt,
            'jenis_jalan'        => $jenisJalan,
            'ketebalan'          => $ketebalan,
            'tipe_saluran'       => $tipeSaluran,
            'jenis_saluran'      => $jenisSarana == 'DRAINASE' ? ($jenisSaluran ?: $tipeSaluran) : '',
            'klasifikasi_saluran' => $jenisSarana == 'DRAINASE' ? $klasifikasiSaluran : '',
            'kondisi'            => $kondisi,
            'keterangan'         => trim((string)$this->input->post('keterangan')),
            'user_id'            => ($id > 0 && $existing && !empty($existing->user_id)) ? $existing->user_id : $currentUserId
        ];

        // Handle foto upload jika ada (bisa multi foto)
        $uploadedFotos = $this->doUploadFotos('sarana_' . strtolower($jenisSarana));
        if (!empty($uploadedFotos)) {
            if ($id > 0) {
                $curSarana = $this->PsuModel->getSaranaById($id);
                if ($curSarana && !empty($curSarana->foto)) {
                    $dec = json_decode($curSarana->foto, true);
                    if (is_array($dec)) {
                        $uploadedFotos = array_merge($dec, $uploadedFotos);
                    } else {
                        $uploadedFotos = array_merge([$curSarana->foto], $uploadedFotos);
                    }
                }
            }
            $data['foto'] = json_encode($uploadedFotos);
        }

        if ($id > 0) {
            $data['id'] = $id;
        }

        if ($id > 0 && $existing) {
            // Jika ada perubahan jenis/kondisi/tahun, pastikan riwayat baseline tercatat sebelum ditimpa
            $isChanged = ($existing->kondisi_eksisting !== $kondisiEksisting || 
                          $existing->kondisi !== $kondisi || 
                          $existing->jenis_jalan !== $jenisJalan ||
                          $existing->tahun_bangun !== $tahunBangun);
            if ($isChanged) {
                $this->PsuModel->autoSeedInitialRiwayat($id);
            }
        }

        $savedId = $this->PsuModel->saveSarana($data);

        // Jika edit (bukan insert baru) → sync kondisi ke riwayat aktif
        if ($savedId && $id > 0) {
            $kondisiSync = [
                'kondisi_eksisting' => $kondisiEksisting,
                'jenis_jalan'       => $jenisJalan,
                'ketebalan'         => $ketebalan,
                'tipe_saluran'      => $tipeSaluran,
                'jenis_saluran'     => $jenisSarana == 'DRAINASE' ? ($jenisSaluran ?: $tipeSaluran) : '',
                'klasifikasi_saluran' => $jenisSarana == 'DRAINASE' ? $klasifikasiSaluran : '',
                'kondisi'           => $kondisi,
                'keterangan'        => trim((string)$this->input->post('keterangan')),
            ];
            $this->PsuModel->syncKondisiToActiveRiwayat($id, $kondisiSync);
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => (bool)$savedId,
                 'message' => $savedId ? ($id > 0 ? 'Data Sarana ' . ucfirst(strtolower($jenisSarana)) . ' berhasil diperbarui' : 'Data Sarana ' . ucfirst(strtolower($jenisSarana)) . ' berhasil disimpan') : 'Gagal menyimpan sarana'
             ]));
    }

    // =========================================================================
    // RIWAYAT PENANGANAN SARANA (ROAD & DRAIN LIFECYCLE)
    // =========================================================================

    /**
     * Mengambil daftar riwayat penanganan untuk sarana
     */
    public function get_riwayat($saranaId) {
        $saranaId = (int)$saranaId;
        $sarana = $this->PsuModel->getSaranaById($saranaId);
        if (!$sarana) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Data sarana tidak ditemukan'
                 ]));
            return;
        }

        $riwayat = $this->PsuModel->getRiwayatBySarana($saranaId);
        $isAdmin = $this->isAdmin();
        $currentUserId = $this->session->userdata('userid') ?: '1';
        $canEdit = ($isAdmin || (string)$sarana->user_id === (string)$currentUserId);

        // Format foto URL untuk setiap riwayat
        $formattedRiwayat = [];
        foreach ($riwayat as $r) {
            $fotoList = [];
            if (!empty($r->foto)) {
                $dec = json_decode($r->foto, true);
                if (is_array($dec)) {
                    foreach ($dec as $f) {
                        $fotoList[] = base_url('apinew/images/' . ltrim($f, '/'));
                    }
                } elseif (is_string($r->foto)) {
                    $fotoList[] = base_url('apinew/images/' . ltrim($r->foto, '/'));
                }
            }
            $item = (array)$r;
            $item['fotos'] = $fotoList;
            $formattedRiwayat[] = $item;
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success'            => true,
                 'sarana'             => $sarana,
                 'can_edit'           => $canEdit,
                 'data'               => $formattedRiwayat,
                 'latest_perencanaan' => $this->PsuModel->getLatestRiwayatPerencanaan($saranaId),
                 'active_riwayat'     => $this->PsuModel->getActiveRiwayat($saranaId)
             ]));
    }

    /**
     * Mengambil daftar kandidat sarana pasangan untuk paket bersama (Multi-Aset 1 DPA)
     */
    public function get_candidate_sarana_relation($saranaId = null) {
        if (empty($saranaId)) {
            $saranaId = $this->input->get('sarana_id');
        }
        $candidates = $this->PsuModel->getSaranaCandidatesForRelation((int)$saranaId);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success'    => true,
                 'candidates' => $candidates
             ]));
    }

    /**
     * Mengambil data detail paket bersama (Multi-Aset 1 DPA) untuk seluruh sarana yang terikat
     */
    public function get_riwayat_paket($kodePaket = '') {
        if (empty($kodePaket)) {
            $kodePaket = $this->input->get('kode_paket');
        }
        $kodePaket = trim(urldecode((string)$kodePaket));
        if (empty($kodePaket)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'package_map' => [], 'sarana_ids' => []]));
            return;
        }

        $list = $this->PsuModel->getRiwayatByKodePaket($kodePaket);
        $map = [];
        $saranaIds = [];
        foreach ($list as $r) {
            $sId = (int)$r->sarana_id;
            $saranaIds[] = $sId;
            if (!isset($map[$sId]) || (empty($map[$sId]['panjang_penanganan']) && !empty($r->panjang_penanganan))) {
                $map[$sId] = [
                    'sarana_id'          => $sId,
                    'panjang_penanganan' => $r->panjang_penanganan ? (double)$r->panjang_penanganan : 0,
                    'lebar_penanganan'   => $r->lebar_penanganan ? (double)$r->lebar_penanganan : 0,
                    'titik_segmen'       => $r->titik_segmen,
                    'status_asset'       => $r->status_asset,
                    'kegiatan'           => $r->kegiatan,
                    'kode_paket'         => $r->kode_paket,
                    'nama_paket'         => $r->nama_paket
                ];
            }
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success'     => true,
                 'kode_paket'  => $kodePaket,
                 'package_map' => $map,
                 'sarana_ids'  => array_values(array_unique($saranaIds))
             ]));
    }

    /**
     * Menyimpan data riwayat penanganan baru atau update riwayat
     */
    public function simpan_riwayat() {
        $saranaId = (int)$this->input->post('sarana_id');
        $riwayatId = (int)$this->input->post('riwayat_id');
        $kegiatan = trim((string)$this->input->post('kegiatan'));
        $tahun = trim((string)$this->input->post('tahun'));

        if ($saranaId <= 0 || empty($kegiatan) || empty($tahun)) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Ruas sarana, jenis kegiatan penanganan, dan tahun wajib diisi!'
                 ]));
            return;
        }

        $sarana = $this->PsuModel->getSaranaById($saranaId);
        if (!$sarana) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Data sarana induk tidak ditemukan'
                 ]));
            return;
        }

        $isAdmin = $this->isAdmin();
        $currentUserId = $this->session->userdata('userid') ?: '1';
        if (!$isAdmin && (string)$sarana->user_id !== (string)$currentUserId) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Anda tidak memiliki hak akses untuk mencatat riwayat pada sarana ini.'
                 ]));
            return;
        }

        $tahapPenanganan  = strtolower(trim((string)$this->input->post('tahap_penanganan') ?: 'realisasi'));
        $kondisiEksisting = trim((string)$this->input->post('kondisi_eksisting'));
        $jenisJalan       = trim((string)$this->input->post('jenis_jalan'));
        $ketebalan        = trim((string)$this->input->post('ketebalan'));
        $tipeSaluran      = trim((string)$this->input->post('tipe_saluran'));
        $jenisSaluran     = trim((string)$this->input->post('jenis_saluran'));

        if ($sarana->jenis_sarana == 'JALAN') {
            if (empty($jenisJalan)) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'Jenis jalan wajib dipilih!'
                     ]));
                return;
            }
            if (empty($ketebalan)) {
                $this->output
                     ->set_content_type('application/json')
                     ->set_output(json_encode([
                         'success' => false, 
                         'message' => 'Ketebalan jalan wajib diisi!'
                     ]));
                return;
            }
        }
        $kondisi          = trim((string)$this->input->post('kondisi') ?: 'Baik');
        $sumberDana       = trim((string)$this->input->post('sumber_dana'));
        if (empty($sumberDana) && !empty($sarana->sumber_dana)) {
            $sumberDana = $sarana->sumber_dana;
        }
        $cleanDana        = (int)preg_replace('/[^0-9]/', '', (string)$this->input->post('jumlah_dana'));
        $keterangan       = trim((string)$this->input->post('keterangan'));
        $tanggalPenanganan= trim((string)$this->input->post('tanggal_penanganan')) ?: null;
        $updateSaranaUtama= (int)$this->input->post('update_sarana_utama');

        // Status aset sebelum penanganan / sebelum dipecah
        $statusAssetSebelumPecah = $sarana->status_asset;
        if (empty($statusAssetSebelumPecah) || $statusAssetSebelumPecah === 'Perencanaan') {
            $prevR = $this->db->where('sarana_id', $saranaId)
                              ->where('status_asset !=', 'Perencanaan')
                              ->where('status_asset IS NOT NULL')
                              ->where('status_asset !=', '')
                              ->order_by('id', 'DESC')
                              ->get('psu_sarana_riwayat')
                              ->row();
            if ($prevR && !empty($prevR->status_asset)) {
                $statusAssetSebelumPecah = $prevR->status_asset;
            } else {
                $statusAssetSebelumPecah = !empty($sumberDana) ? self::determineStatusAsset($sumberDana) : (!empty($sarana->sumber_dana) ? self::determineStatusAsset($sarana->sumber_dana) : 'Aset Pemda');
                if ($statusAssetSebelumPecah === 'Perencanaan') {
                    $statusAssetSebelumPecah = 'Aset Pemda';
                }
            }
        }

        // Volume Target / Penanganan Parsial vs Penuh
        $rawPanjangPenanganan = $this->input->post('panjang_penanganan');
        $panjangPenanganan    = (is_numeric($rawPanjangPenanganan) && (double)$rawPanjangPenanganan > 0)
                                    ? (double)$rawPanjangPenanganan
                                    : (double)$sarana->panjang_meter;

        $rawLebarPenanganan   = $this->input->post('lebar_penanganan');
        $lebarPenanganan      = (is_numeric($rawLebarPenanganan) && (double)$rawLebarPenanganan > 0)
                                    ? (double)$rawLebarPenanganan
                                    : (double)$sarana->lebar_meter;

        $titikSegmen          = trim((string)$this->input->post('titik_segmen'));

        // Pemecahan Ruas Otomatis pada Realisasi Parsial (Auto-Split Polyline)
        $isSplitParsial       = (int)$this->input->post('is_split_parsial');
        $splitArah            = trim((string)$this->input->post('split_arah')) ?: 'pangkal';
        $splitStart           = (double)$this->input->post('split_start');
        $splitSegmentIndex    = (int)$this->input->post('split_segment_index');

        // Multi-aset 1 Paket DPA
        $isMultiAset      = (int)$this->input->post('is_multi_aset');
        $kodePaket        = trim((string)$this->input->post('kode_paket'));
        $namaPaket        = trim((string)$this->input->post('nama_paket'));
        $rawRelatedIds    = $this->input->post('related_sarana_ids');

        $relatedIds = [];
        if (!empty($rawRelatedIds)) {
            if (is_array($rawRelatedIds)) {
                $relatedIds = array_filter(array_map('intval', $rawRelatedIds));
            } else {
                $relatedIds = array_filter(array_map('intval', explode(',', (string)$rawRelatedIds)));
            }
            $relatedIds = array_values(array_diff($relatedIds, [$saranaId]));
        }

        $isPerencanaan = ($tahapPenanganan === 'perencanaan');
        if ($isPerencanaan) {
            $statusAsset = 'Perencanaan';
        } else {
            $statusAsset = self::determineStatusAsset($sumberDana);
            if ($statusAsset === 'Perencanaan') {
                $statusAsset = !empty($statusAssetSebelumPecah) ? $statusAssetSebelumPecah : 'Aset Pemda';
            }
        }

        if (empty($kodePaket)) {
            $prefix = $isPerencanaan ? 'RENC-' : 'PKT-';
            $kodePaket = $prefix . ($tahun ?: date('Y')) . '-' . strtoupper(substr(md5(uniqid((string)rand(), true)), 0, 5));
        }
        if (empty($namaPaket)) {
            $namaPaket = ($isPerencanaan ? 'Usulan ' : 'Pekerjaan ') . ($sarana->nama_sarana ?: 'Ruas Jalan') . ' (' . ($tahun ?: date('Y')) . ')';
        }

        $finalKegiatan = $kegiatan;
        if ($isPerencanaan && stripos($kegiatan, 'rencana') === false) {
            $finalKegiatan = '[PERENCANAAN] ' . $kegiatan;
        }

        // Data Kontrak & Penyedia Jasa (Realisasi)
        $penyediaJasa      = trim((string)$this->input->post('penyedia_jasa'));
        $nomorKontrak      = trim((string)$this->input->post('nomor_kontrak'));
        $tanggalKontrak    = trim((string)$this->input->post('tanggal_kontrak')) ?: null;
        $rawNilaiKontrak   = $this->input->post('nilai_kontrak');
        $cleanNilaiKontrak = ($rawNilaiKontrak !== null && $rawNilaiKontrak !== '') 
                                ? (int)preg_replace('/[^0-9]/', '', (string)$rawNilaiKontrak) 
                                : (!$isPerencanaan ? $cleanDana : 0);
        $waktuPelaksanaan  = (int)$this->input->post('waktu_pelaksanaan') ?: null;
        $konsultanPengawas = trim((string)$this->input->post('konsultan_pengawas'));

        // Sinkronisasi Entitas Induk Paket (psu_paket)
        $existingPaket = $this->db->where('kode_paket', $kodePaket)->get('psu_paket')->row();
        $paketData = [
            'kode_paket'        => $kodePaket,
            'nama_paket'        => $namaPaket,
            'kegiatan'          => $finalKegiatan,
            'tahun'             => $tahun,
            'sumber_dana'       => $sumberDana,
            'status_tahap'      => $isPerencanaan ? 'perencanaan' : 'realisasi',
            'pagu_anggaran'     => $cleanDana,
            'nilai_kontrak'     => $cleanNilaiKontrak,
            'nomor_kontrak'     => !empty($nomorKontrak) ? $nomorKontrak : ($existingPaket->nomor_kontrak ?? null),
            'tanggal_kontrak'   => !empty($tanggalKontrak) ? $tanggalKontrak : ($existingPaket->tanggal_kontrak ?? null),
            'penyedia_jasa'     => !empty($penyediaJasa) ? $penyediaJasa : ($existingPaket->penyedia_jasa ?? null),
            'waktu_pelaksanaan' => $waktuPelaksanaan ?: ($existingPaket->waktu_pelaksanaan ?? null),
            'konsultan_pengawas'=> !empty($konsultanPengawas) ? $konsultanPengawas : ($existingPaket->konsultan_pengawas ?? null),
            'is_multi_aset'     => $isMultiAset ? 1 : 0,
            'keterangan'        => $keterangan,
            'created_by'        => $currentUserId
        ];

        if ($existingPaket) {
            $this->db->where('id', $existingPaket->id)->update('psu_paket', $paketData);
            $finalPaketId = (int)$existingPaket->id;
        } else {
            $this->db->insert('psu_paket', $paketData);
            $finalPaketId = (int)$this->db->insert_id();
        }

        $danaUtama = $cleanDana;
        $danaRelMap = [];
        if ($isMultiAset === 1 && !empty($relatedIds)) {
            $totalAsetPaket = 1 + count($relatedIds);
            $defaultPersen = 100.0 / $totalAsetPaket;
            $rawPersenUtama = $this->input->post('persentase_utama');
            $rawRelatedPersen = $this->input->post('related_persentase');
            $persenUtama = ($rawPersenUtama !== null && $rawPersenUtama !== '' && is_numeric($rawPersenUtama))
                ? (float)$rawPersenUtama
                : $defaultPersen;
            $danaUtama = (int)round($cleanDana * ($persenUtama / 100.0));
            foreach ($relatedIds as $rId) {
                $pRel = (is_array($rawRelatedPersen) && isset($rawRelatedPersen[$rId]) && $rawRelatedPersen[$rId] !== '' && is_numeric($rawRelatedPersen[$rId]))
                    ? (float)$rawRelatedPersen[$rId]
                    : $defaultPersen;
                $danaRelMap[$rId] = (int)round($cleanDana * ($pRel / 100.0));
            }
        }

        $riwayatData = [
            'sarana_id'          => $saranaId,
            'paket_id'           => $finalPaketId,
            'tanggal_penanganan' => $tanggalPenanganan,
            'tahun'              => $tahun,
            'kegiatan'           => $finalKegiatan,
            'kondisi_eksisting'  => $kondisiEksisting,
            'jenis_jalan'        => $jenisJalan,
            'ketebalan'          => $ketebalan,
            'tipe_saluran'       => $tipeSaluran,
            'jenis_saluran'      => $jenisSaluran,
            'kondisi'            => $kondisi,
            'panjang_penanganan' => $panjangPenanganan,
            'lebar_penanganan'   => $lebarPenanganan,
            'titik_segmen'       => !empty($titikSegmen) ? $titikSegmen : null,
            'sumber_dana'        => $sumberDana,
            'status_asset'       => $statusAsset,
            'jumlah_dana'        => $danaUtama,
            'kode_paket'         => !empty($kodePaket) ? $kodePaket : null,
            'nama_paket'         => !empty($namaPaket) ? $namaPaket : null,
            'total_dana_paket'   => $isMultiAset ? $cleanDana : 0,
            'is_multi_aset'      => $isMultiAset ? 1 : 0,
            'related_sarana_id'  => ($isMultiAset && !empty($relatedIds)) ? implode(',', $relatedIds) : null,
            'keterangan'         => $keterangan,
            'user_id'            => $currentUserId
        ];

        // Upload foto riwayat jika ada
        $uploadedFotos = $this->doUploadFotos('riwayat');
        if (!empty($uploadedFotos)) {
            if ($riwayatId > 0) {
                $curR = $this->PsuModel->getRiwayatById($riwayatId);
                if ($curR && !empty($curR->foto)) {
                    $dec = json_decode($curR->foto, true);
                    if (is_array($dec)) {
                        $uploadedFotos = array_merge($dec, $uploadedFotos);
                    } else {
                        $uploadedFotos = array_merge([$curR->foto], $uploadedFotos);
                    }
                }
            }
            $riwayatData['foto'] = json_encode($uploadedFotos);
        }

        if ($riwayatId > 0) {
            $this->PsuModel->updateRiwayat($riwayatId, $riwayatData);
            $savedRiwayatId = $riwayatId;
        } else {
            $savedRiwayatId = $this->PsuModel->addRiwayat($riwayatData);
        }

        // Multi-aset 1 Paket DPA: Simpan riwayat berelasi untuk sarana pasangan
        $splitRelCount = 0;
        if ($isMultiAset === 1 && !empty($relatedIds)) {
            $rawRelatedPanjang   = $this->input->post('related_panjang');
            $rawRelatedLebar     = $this->input->post('related_lebar');
            $rawRelatedSegmen    = $this->input->post('related_segmen');
            $rawRelatedIsSplit   = $this->input->post('related_is_split');
            $rawRelatedSplitArah = $this->input->post('related_split_arah');
            $rawRelatedSplitStart= $this->input->post('related_split_start');

            foreach ($relatedIds as $relId) {
                $relSarana = $this->PsuModel->getSaranaById($relId);
                if (!$relSarana) continue;

                $relStatusAssetSebelumPecah = $relSarana->status_asset;
                if (empty($relStatusAssetSebelumPecah) || $relStatusAssetSebelumPecah === 'Perencanaan') {
                    $prevRelR = $this->db->where('sarana_id', $relId)
                                         ->where('status_asset !=', 'Perencanaan')
                                         ->where('status_asset IS NOT NULL')
                                         ->where('status_asset !=', '')
                                         ->order_by('id', 'DESC')
                                         ->get('psu_sarana_riwayat')
                                         ->row();
                    if ($prevRelR && !empty($prevRelR->status_asset)) {
                        $relStatusAssetSebelumPecah = $prevRelR->status_asset;
                    } else {
                        $relStatusAssetSebelumPecah = !empty($relSarana->sumber_dana) ? self::determineStatusAsset($relSarana->sumber_dana) : 'Aset Pemda';
                        if ($relStatusAssetSebelumPecah === 'Perencanaan') {
                            $relStatusAssetSebelumPecah = 'Aset Pemda';
                        }
                    }
                }

                $relPanjang = (isset($rawRelatedPanjang[$relId]) && is_numeric($rawRelatedPanjang[$relId]) && (double)$rawRelatedPanjang[$relId] > 0)
                                ? (double)$rawRelatedPanjang[$relId]
                                : (double)$relSarana->panjang_meter;

                $relLebar   = (isset($rawRelatedLebar[$relId]) && is_numeric($rawRelatedLebar[$relId]) && (double)$rawRelatedLebar[$relId] > 0)
                                ? (double)$rawRelatedLebar[$relId]
                                : (double)$relSarana->lebar_meter;

                $relSegmen  = !empty($rawRelatedSegmen[$relId]) ? trim($rawRelatedSegmen[$relId]) : null;

                $siblingIds = array_values(array_diff(array_merge([$saranaId], $relatedIds), [$relId]));

                $existingRiwayat = $this->db->where('sarana_id', $relId)
                                            ->where('kode_paket', $kodePaket)
                                            ->get('psu_sarana_riwayat')
                                            ->row();

                $relRiwayatData = [
                    'sarana_id'          => $relId,
                    'paket_id'           => $finalPaketId,
                    'tanggal_penanganan' => $tanggalPenanganan,
                    'tahun'              => $tahun,
                    'kegiatan'           => $finalKegiatan,
                    'kondisi_eksisting'  => $kondisiEksisting ?: $relSarana->kondisi_eksisting,
                    'jenis_jalan'        => $jenisJalan ?: $relSarana->jenis_jalan,
                    'ketebalan'          => $ketebalan ?: $relSarana->ketebalan,
                    'tipe_saluran'       => $tipeSaluran ?: $relSarana->tipe_saluran,
                    'jenis_saluran'      => $jenisSaluran ?: $relSarana->jenis_saluran,
                    'kondisi'            => $kondisi,
                    'panjang_penanganan' => $relPanjang,
                    'lebar_penanganan'   => $relLebar,
                    'titik_segmen'       => $relSegmen,
                    'sumber_dana'        => $sumberDana,
                    'status_asset'       => $statusAsset,
                    'jumlah_dana'        => isset($danaRelMap[$relId]) ? $danaRelMap[$relId] : $cleanDana,
                    'kode_paket'         => $kodePaket,
                    'nama_paket'         => $namaPaket,
                    'total_dana_paket'   => $cleanDana,
                    'is_multi_aset'      => 1,
                    'related_sarana_id'  => implode(',', $siblingIds),
                    'keterangan'         => $keterangan ?: ("Diusulkan 1 paket bersama " . $sarana->nama_sarana),
                    'user_id'            => $currentUserId
                ];

                if ($existingRiwayat) {
                    $this->PsuModel->updateRiwayat($existingRiwayat->id, $relRiwayatData);
                } else {
                    $this->PsuModel->addRiwayat($relRiwayatData);
                }

                if ($updateSaranaUtama === 1) {
                    $updateRel = [
                        'paket_id'           => $finalPaketId,
                        'status_asset'       => $statusAsset,
                        'panjang_penanganan' => $isPerencanaan ? $relPanjang : null,
                        'lebar_penanganan'   => $isPerencanaan ? $relLebar : null,
                        'kode_paket'         => $kodePaket,
                        'nama_paket'         => $namaPaket
                    ];
                    if (!empty($sumberDana)) {
                        $updateRel['sumber_dana'] = $sumberDana;
                    }
                    if (!$isPerencanaan) {
                        $updateRel['kondisi'] = $kondisi;
                        $updateRel['kondisi_eksisting'] = $kondisiEksisting ?: $relSarana->kondisi_eksisting;
                        $updateRel['tahun_bangun'] = $tahun;
                        if ($relLebar > 0) {
                            $updateRel['lebar_meter'] = $relLebar;
                        }

                        // Cek pemecahan ruas otomatis untuk aset pasangan (Auto-Split Polyline Multi-Aset)
                        $relIsSplit = isset($rawRelatedIsSplit[$relId]) ? (int)$rawRelatedIsSplit[$relId] : 1;
                        $relSplitArah = isset($rawRelatedSplitArah[$relId]) ? trim($rawRelatedSplitArah[$relId]) : 'pangkal';
                        $relSplitStart = isset($rawRelatedSplitStart[$relId]) ? (double)$rawRelatedSplitStart[$relId] : 0;
                        $relHasPolyline = !empty($relSarana->koordinat_polyline);
                        $relIsPartial = ($relPanjang > 0 && $relPanjang < (double)$relSarana->panjang_meter);

                        if ($relIsSplit === 1 && $relIsPartial && $relHasPolyline) {
                            $relRawCoords = json_decode($relSarana->koordinat_polyline, true);
                            $relRawCoords = $this->flattenPsuCoords($relRawCoords);
                            if (is_array($relRawCoords) && count($relRawCoords) >= 2) {
                                if ($relSplitArah === 'tengah') {
                                    $relSplitRes = PsuModel::splitPolylineMiddleGeodesic($relRawCoords, $relSplitStart, $relPanjang);
                                    if (!empty($relSplitRes['tertangani'])) {
                                        $splitRelCount++;
                                        $relLenTertangani = $relSplitRes['length_tertangani'];

                                        // 1. Modifikasi Ruas Pasangan menjadi Segmen Tertangani (Fisik Baru)
                                        $updateRel['panjang_meter'] = $relLenTertangani;
                                        $updateRel['luas_m2'] = round($relLenTertangani * ($relLebar > 0 ? $relLebar : (double)$relSarana->lebar_meter), 2);
                                        $updateRel['koordinat_polyline'] = json_encode($relSplitRes['tertangani']);
                                        if (stripos($relSarana->nama_sarana, 'segmen') === false) {
                                            $updateRel['nama_sarana'] = $relSarana->nama_sarana . ' (Segmen 2 - Selesai)';
                                        }

                                        // 2. Jika ada Sisa Awal (Segmen 1 - Sisa Pangkal)
                                        if (!empty($relSplitRes['sisa_awal']) && $relSplitRes['length_sisa_awal'] > 0) {
                                            $sisaAwalNama = (stripos($relSarana->nama_sarana, 'segmen') === false)
                                                ? ($relSarana->nama_sarana . ' (Segmen 1 - Sisa Pangkal)')
                                                : ($relSarana->nama_sarana . ' - Sisa Pangkal');
                                            $sisaAwalData = [
                                                'desa_id'            => $relSarana->desa_id,
                                                'jenis_sarana'       => $relSarana->jenis_sarana,
                                                'nama_sarana'        => $sisaAwalNama,
                                                'rt'                 => $relSarana->rt,
                                                'rw'                 => $relSarana->rw,
                                                'panjang_meter'      => $relSplitRes['length_sisa_awal'],
                                                'lebar_meter'        => $relSarana->lebar_meter,
                                                'luas_m2'            => round($relSplitRes['length_sisa_awal'] * (double)$relSarana->lebar_meter, 2),
                                                'koordinat_polyline' => json_encode($relSplitRes['sisa_awal']),
                                                'kondisi_eksisting'  => $relSarana->kondisi_eksisting,
                                                'jenis_jalan'        => $relSarana->jenis_jalan,
                                                'ketebalan'          => $relSarana->ketebalan,
                                                'tipe_saluran'       => $relSarana->tipe_saluran,
                                                'jenis_saluran'      => $relSarana->jenis_saluran,
                                                'kondisi'            => $relSarana->kondisi,
                                                'sumber_dana'        => $relSarana->sumber_dana,
                                                'status_asset'       => $relStatusAssetSebelumPecah,
                                                'tahun_bangun'       => $relSarana->tahun_bangun,
                                                'keterangan'         => 'Sisa pangkal belum tertangani dari pemecahan paket ' . $namaPaket,
                                                'validasi'           => 1,
                                                'user_id'            => $currentUserId
                                            ];
                                            $newRelAwalId = $this->PsuModel->saveSarana($sisaAwalData);
                                            if ($newRelAwalId) $this->PsuModel->autoSeedInitialRiwayat($newRelAwalId);
                                        }

                                        // 3. Jika ada Sisa Akhir (Segmen 3 - Sisa Ujung)
                                        if (!empty($relSplitRes['sisa_akhir']) && $relSplitRes['length_sisa_akhir'] > 0) {
                                            $sisaAkhirNama = (stripos($relSarana->nama_sarana, 'segmen') === false)
                                                ? ($relSarana->nama_sarana . ' (Segmen 3 - Sisa Ujung)')
                                                : ($relSarana->nama_sarana . ' - Sisa Ujung');
                                            $sisaAkhirData = [
                                                'desa_id'            => $relSarana->desa_id,
                                                'jenis_sarana'       => $relSarana->jenis_sarana,
                                                'nama_sarana'        => $sisaAkhirNama,
                                                'rt'                 => $relSarana->rt,
                                                'rw'                 => $relSarana->rw,
                                                'panjang_meter'      => $relSplitRes['length_sisa_akhir'],
                                                'lebar_meter'        => $relSarana->lebar_meter,
                                                'luas_m2'            => round($relSplitRes['length_sisa_akhir'] * (double)$relSarana->lebar_meter, 2),
                                                'koordinat_polyline' => json_encode($relSplitRes['sisa_akhir']),
                                                'kondisi_eksisting'  => $relSarana->kondisi_eksisting,
                                                'jenis_jalan'        => $relSarana->jenis_jalan,
                                                'ketebalan'          => $relSarana->ketebalan,
                                                'tipe_saluran'       => $relSarana->tipe_saluran,
                                                'jenis_saluran'      => $relSarana->jenis_saluran,
                                                'kondisi'            => $relSarana->kondisi,
                                                'sumber_dana'        => $relSarana->sumber_dana,
                                                'status_asset'       => $relStatusAssetSebelumPecah,
                                                'tahun_bangun'       => $relSarana->tahun_bangun,
                                                'keterangan'         => 'Sisa ujung belum tertangani dari pemecahan paket ' . $namaPaket,
                                                'validasi'           => 1,
                                                'user_id'            => $currentUserId
                                            ];
                                            $newRelAkhirId = $this->PsuModel->saveSarana($sisaAkhirData);
                                            if ($newRelAkhirId) $this->PsuModel->autoSeedInitialRiwayat($newRelAkhirId);
                                        }
                                    }
                                } else {
                                    $relSplitRes = PsuModel::splitPolylineGeodesic($relRawCoords, $relPanjang, $relSplitArah);
                                    if (!empty($relSplitRes['tertangani']) && !empty($relSplitRes['sisa'])) {
                                        $splitRelCount++;
                                        $relLenTertangani = $relSplitRes['length_tertangani'];
                                        $relLenSisa       = $relSplitRes['length_sisa'];

                                        // 1. Modifikasi Ruas Pasangan menjadi Segmen 1
                                        $updateRel['panjang_meter'] = $relLenTertangani;
                                        $updateRel['luas_m2'] = round($relLenTertangani * ($relLebar > 0 ? $relLebar : (double)$relSarana->lebar_meter), 2);
                                        $updateRel['koordinat_polyline'] = json_encode($relSplitRes['tertangani']);
                                        if (stripos($relSarana->nama_sarana, 'segmen') === false) {
                                            $updateRel['nama_sarana'] = $relSarana->nama_sarana . ' (Segmen 1)';
                                        }

                                        // 2. Buat Ruas Baru untuk Segmen 2 (Sisa Belum Ditangani)
                                        $sisaRelNama = (stripos($relSarana->nama_sarana, 'segmen') === false)
                                            ? ($relSarana->nama_sarana . ' (Segmen 2 - Sisa Belum Ditangani)')
                                            : ($relSarana->nama_sarana . ' - Sisa');
                                        $sisaRelData = [
                                            'desa_id'            => $relSarana->desa_id,
                                            'jenis_sarana'       => $relSarana->jenis_sarana,
                                            'nama_sarana'        => $sisaRelNama,
                                            'rt'                 => $relSarana->rt,
                                            'rw'                 => $relSarana->rw,
                                            'panjang_meter'      => $relLenSisa,
                                            'lebar_meter'        => $relSarana->lebar_meter,
                                            'luas_m2'            => round($relLenSisa * (double)$relSarana->lebar_meter, 2),
                                            'koordinat_polyline' => json_encode($relSplitRes['sisa']),
                                            'kondisi_eksisting'  => $relSarana->kondisi_eksisting,
                                            'jenis_jalan'        => $relSarana->jenis_jalan,
                                            'ketebalan'          => $relSarana->ketebalan,
                                            'tipe_saluran'       => $relSarana->tipe_saluran,
                                            'jenis_saluran'      => $relSarana->jenis_saluran,
                                            'kondisi'            => $relSarana->kondisi,
                                            'sumber_dana'        => $relSarana->sumber_dana,
                                            'status_asset'       => $relStatusAssetSebelumPecah,
                                            'tahun_bangun'       => $relSarana->tahun_bangun,
                                            'keterangan'         => 'Sisa ruas belum tertangani dari pemecahan paket ' . $namaPaket . ' (' . $relLenTertangani . ' m selesai)',
                                            'validasi'           => 1,
                                            'user_id'            => $currentUserId
                                        ];
                                        $newRelSisaId = $this->PsuModel->saveSarana($sisaRelData);
                                        if ($newRelSisaId) {
                                            $this->PsuModel->autoSeedInitialRiwayat($newRelSisaId);
                                        }
                                    }
                                }
                            }
                        }
                    }
                    $this->PsuModel->updateSarana($relId, $updateRel);
                }
            }
        }

        // Jika user memilih untuk otomatis memperbarui kondisi terkini sarana utama
        if ($updateSaranaUtama === 1 && $savedRiwayatId) {
            if ($isPerencanaan) {
                // TAHAP PERENCANAAN:
                // Status aset berubah menjadi 'Perencanaan'.
                // Kondisi fisik jalan (misal: Paving rusak) TETAP dipertahankan sesuai fakta lapangan.
                // Sumber dana & pagu indikatif rencana dicatat pada sarana.
                $updateSarana = [
                    'paket_id'           => $finalPaketId,
                    'status_asset'       => 'Perencanaan',
                    'panjang_penanganan' => $panjangPenanganan,
                    'lebar_penanganan'   => $lebarPenanganan,
                    'kode_paket'         => !empty($kodePaket) ? $kodePaket : $sarana->kode_paket,
                    'nama_paket'         => !empty($namaPaket) ? $namaPaket : $sarana->nama_paket,
                    'sumber_dana'        => $sumberDana ?: $sarana->sumber_dana,
                    'jumlah_dana'        => $danaUtama > 0 ? $danaUtama : $sarana->jumlah_dana
                ];
            } else {
                // TAHAP REALISASI SELESAI:
                // Kondisi fisik jalan resmi berganti menjadi konstruksi baru (Aspal, Baik).
                // Status aset menjadi Aset Pemda / Aset Lainnya.
                $updateSarana = [
                    'paket_id'           => $finalPaketId,
                    'panjang_penanganan' => null,
                    'lebar_penanganan'   => null,
                    'lebar_meter'        => $lebarPenanganan > 0 ? $lebarPenanganan : $sarana->lebar_meter,
                    'kondisi_eksisting' => $kondisiEksisting ?: $sarana->kondisi_eksisting,
                    'jenis_jalan'       => $jenisJalan ?: $sarana->jenis_jalan,
                    'ketebalan'         => $ketebalan ?: $sarana->ketebalan,
                    'tipe_saluran'      => $tipeSaluran ?: $sarana->tipe_saluran,
                    'jenis_saluran'     => $jenisSaluran ?: $sarana->jenis_saluran,
                    'kondisi'           => $kondisi,
                    'tahun_bangun'      => $tahun,
                    'sumber_dana'       => $sumberDana ?: $sarana->sumber_dana,
                    'status_asset'      => $statusAsset,
                    'kode_paket'        => !empty($kodePaket) ? $kodePaket : $sarana->kode_paket,
                    'nama_paket'        => !empty($namaPaket) ? $namaPaket : $sarana->nama_paket,
                    'jumlah_dana'       => $danaUtama > 0 ? $danaUtama : $sarana->jumlah_dana
                ];
                if (!empty($uploadedFotos)) {
                    $curSaranaFotos = [];
                    if (!empty($sarana->foto)) {
                        $dec = json_decode($sarana->foto, true);
                        if (is_array($dec)) {
                            $curSaranaFotos = $dec;
                        } else {
                            $curSaranaFotos = [$sarana->foto];
                        }
                    }
                    $updateSarana['foto'] = json_encode(array_merge($curSaranaFotos, $uploadedFotos));
                }

                // Cek pemecahan ruas otomatis jika realisasi bersifat parsial (Auto-Split Polyline)
                $hasPolyline = !empty($sarana->koordinat_polyline);
                $isPartialRealization = ($panjangPenanganan > 0 && $panjangPenanganan < (double)$sarana->panjang_meter);
                $splitExecuted = false;
                $newSisaId = null;
                $lenTertangani = $panjangPenanganan;
                $lenSisa = 0;

                if ($isSplitParsial === 1 && $isPartialRealization && $hasPolyline) {
                    $rawPoly = json_decode($sarana->koordinat_polyline, true);
                    $isMultiSegment = (is_array($rawPoly) && count($rawPoly) > 0 && is_array($rawPoly[0]) && isset($rawPoly[0][0]) && is_array($rawPoly[0][0]));

                    if ($isMultiSegment) {
                        $allSegments = $rawPoly;
                        if ($splitSegmentIndex < 0 || $splitSegmentIndex >= count($allSegments)) {
                            $splitSegmentIndex = 0;
                        }
                        $rawCoords = $allSegments[$splitSegmentIndex];
                        $otherSegments = [];
                        foreach ($allSegments as $sIdx => $seg) {
                            if ($sIdx !== $splitSegmentIndex) {
                                $otherSegments[] = $seg;
                            }
                        }
                    } else {
                        $rawCoords = $this->flattenPsuCoords($rawPoly);
                        $otherSegments = [];
                    }

                    if (is_array($rawCoords) && count($rawCoords) >= 2) {
                        if ($splitArah === 'tengah') {
                            $splitRes = PsuModel::splitPolylineMiddleGeodesic($rawCoords, $splitStart, $panjangPenanganan);
                            if (!empty($splitRes['tertangani'])) {
                                $splitExecuted = true;
                                $lenTertangani = $splitRes['length_tertangani'];

                                // 1. Modifikasi Ruas Asli menjadi Segmen Tertangani (Fisik Baru)
                                $updateSarana['panjang_meter'] = $lenTertangani;
                                $updateSarana['luas_m2'] = round($lenTertangani * ($lebarPenanganan > 0 ? $lebarPenanganan : (double)$sarana->lebar_meter), 2);
                                $updateSarana['koordinat_polyline'] = json_encode($splitRes['tertangani']);
                                if (stripos($sarana->nama_sarana, 'segmen') === false) {
                                    $updateSarana['nama_sarana'] = $sarana->nama_sarana . ' (Segmen 2 - Selesai)';
                                }

                                // 2. Jika ada Sisa Awal (Segmen 1 - Sisa Pangkal)
                                if (!empty($splitRes['sisa_awal']) && $splitRes['length_sisa_awal'] > 0) {
                                    $sisaAwalNama = (stripos($sarana->nama_sarana, 'segmen') === false)
                                        ? ($sarana->nama_sarana . ' (Segmen 1 - Sisa Pangkal)')
                                        : ($sarana->nama_sarana . ' - Sisa Pangkal');
                                    $sisaAwalData = [
                                        'desa_id'            => $sarana->desa_id,
                                        'jenis_sarana'       => $sarana->jenis_sarana,
                                        'nama_sarana'        => $sisaAwalNama,
                                        'rt'                 => $sarana->rt,
                                        'rw'                 => $sarana->rw,
                                        'panjang_meter'      => $splitRes['length_sisa_awal'],
                                        'lebar_meter'        => $sarana->lebar_meter,
                                        'luas_m2'            => round($splitRes['length_sisa_awal'] * (double)$sarana->lebar_meter, 2),
                                        'koordinat_polyline' => json_encode($splitRes['sisa_awal']),
                                        'kondisi_eksisting'  => $sarana->kondisi_eksisting,
                                        'jenis_jalan'        => $sarana->jenis_jalan,
                                        'ketebalan'          => $sarana->ketebalan,
                                        'tipe_saluran'       => $sarana->tipe_saluran,
                                        'jenis_saluran'      => $sarana->jenis_saluran,
                                        'kondisi'            => $sarana->kondisi,
                                        'sumber_dana'        => $sarana->sumber_dana,
                                        'status_asset'       => $statusAssetSebelumPecah,
                                        'tahun_bangun'       => $sarana->tahun_bangun,
                                        'keterangan'         => 'Sisa pangkal belum tertangani dari pemecahan ' . $sarana->nama_sarana,
                                        'validasi'           => 1,
                                        'user_id'            => $currentUserId
                                    ];
                                    $newAwalId = $this->PsuModel->saveSarana($sisaAwalData);
                                    if ($newAwalId) $this->PsuModel->autoSeedInitialRiwayat($newAwalId);
                                }

                                // 3. Jika ada Sisa Akhir (Segmen 3 - Sisa Ujung)
                                $sisaAkhirSegs = [];
                                if (!empty($splitRes['sisa_akhir']) && $splitRes['length_sisa_akhir'] > 0) {
                                    $sisaAkhirSegs[] = $splitRes['sisa_akhir'];
                                }
                                foreach ($otherSegments as $oSeg) {
                                    $sisaAkhirSegs[] = $oSeg;
                                }

                                if (!empty($sisaAkhirSegs)) {
                                    $sisaAkhirNama = (stripos($sarana->nama_sarana, 'segmen') === false)
                                        ? ($sarana->nama_sarana . ' (Segmen 3 - Sisa Ujung)')
                                        : ($sarana->nama_sarana . ' - Sisa Ujung');
                                    $lenAkhir = round(max(0, (double)$sarana->panjang_meter - $lenTertangani - ($splitRes['length_sisa_awal'] ?? 0)), 1);
                                    $sisaAkhirPoly = (count($sisaAkhirSegs) > 1) ? $sisaAkhirSegs : $sisaAkhirSegs[0];
                                    $sisaAkhirData = [
                                        'desa_id'            => $sarana->desa_id,
                                        'jenis_sarana'       => $sarana->jenis_sarana,
                                        'nama_sarana'        => $sisaAkhirNama,
                                        'rt'                 => $sarana->rt,
                                        'rw'                 => $sarana->rw,
                                        'panjang_meter'      => $lenAkhir,
                                        'lebar_meter'        => $sarana->lebar_meter,
                                        'luas_m2'            => round($lenAkhir * (double)$sarana->lebar_meter, 2),
                                        'koordinat_polyline' => json_encode($sisaAkhirPoly),
                                        'kondisi_eksisting'  => $sarana->kondisi_eksisting,
                                        'jenis_jalan'        => $sarana->jenis_jalan,
                                        'ketebalan'          => $sarana->ketebalan,
                                        'tipe_saluran'       => $sarana->tipe_saluran,
                                        'jenis_saluran'      => $sarana->jenis_saluran,
                                        'kondisi'            => $sarana->kondisi,
                                        'sumber_dana'        => $sarana->sumber_dana,
                                        'status_asset'       => $statusAssetSebelumPecah,
                                        'tahun_bangun'       => $sarana->tahun_bangun,
                                        'keterangan'         => 'Sisa ujung belum tertangani dari pemecahan ' . $sarana->nama_sarana,
                                        'validasi'           => 1,
                                        'user_id'            => $currentUserId
                                    ];
                                    $newAkhirId = $this->PsuModel->saveSarana($sisaAkhirData);
                                    if ($newAkhirId) $this->PsuModel->autoSeedInitialRiwayat($newAkhirId);
                                }
                            }
                        } else {
                            $splitRes = PsuModel::splitPolylineGeodesic($rawCoords, $panjangPenanganan, $splitArah);
                            if (!empty($splitRes['tertangani'])) {
                                $splitExecuted = true;
                                $lenTertangani = $splitRes['length_tertangani'];
                                $lenSisa = round(max(0, (double)$sarana->panjang_meter - $lenTertangani), 1);

                                // Gabungkan sisa segmen aktif dengan segmen-segmen lain yang tidak dipilih
                                $sisaSegments = [];
                                if (!empty($splitRes['sisa'])) {
                                    $sisaSegments[] = $splitRes['sisa'];
                                }
                                foreach ($otherSegments as $oSeg) {
                                    $sisaSegments[] = $oSeg;
                                }

                                // 1. Modifikasi Ruas Asli menjadi Segmen 1 (Tertangani)
                                $updateSarana['panjang_meter'] = $lenTertangani;
                                $updateSarana['luas_m2'] = round($lenTertangani * ($lebarPenanganan > 0 ? $lebarPenanganan : (double)$sarana->lebar_meter), 2);
                                $updateSarana['koordinat_polyline'] = json_encode($splitRes['tertangani']);
                                if (stripos($sarana->nama_sarana, 'segmen') === false) {
                                    $updateSarana['nama_sarana'] = $sarana->nama_sarana . ' (Segmen 1)';
                                }

                                // 2. Buat Ruas Baru untuk Segmen 2 (Sisa Belum Ditangani) jika masih ada sisa
                                if (!empty($sisaSegments)) {
                                    $sisaPoly = (count($sisaSegments) > 1) ? $sisaSegments : $sisaSegments[0];
                                    $sisaNama = (stripos($sarana->nama_sarana, 'segmen') === false)
                                        ? ($sarana->nama_sarana . ' (Segmen 2 - Sisa Belum Ditangani)')
                                        : ($sarana->nama_sarana . ' - Sisa');
                                    $sisaData = [
                                        'desa_id'            => $sarana->desa_id,
                                        'jenis_sarana'       => $sarana->jenis_sarana,
                                        'nama_sarana'        => $sisaNama,
                                        'rt'                 => $sarana->rt,
                                        'rw'                 => $sarana->rw,
                                        'panjang_meter'      => $lenSisa,
                                        'lebar_meter'        => $sarana->lebar_meter,
                                        'luas_m2'            => round($lenSisa * (double)$sarana->lebar_meter, 2),
                                        'koordinat_polyline' => json_encode($sisaPoly),
                                        'kondisi_eksisting'  => $sarana->kondisi_eksisting,
                                        'jenis_jalan'        => $sarana->jenis_jalan,
                                        'ketebalan'          => $sarana->ketebalan,
                                        'tipe_saluran'       => $sarana->tipe_saluran,
                                        'jenis_saluran'      => $sarana->jenis_saluran,
                                        'kondisi'            => $sarana->kondisi,
                                        'sumber_dana'        => $sarana->sumber_dana,
                                        'status_asset'       => $statusAssetSebelumPecah,
                                        'tahun_bangun'       => $sarana->tahun_bangun,
                                        'keterangan'         => 'Sisa ruas belum tertangani dari pemecahan ' . $sarana->nama_sarana . ' (' . $lenTertangani . ' m selesai)',
                                        'validasi'           => 1,
                                        'user_id'            => $currentUserId
                                    ];
                                    $newSisaId = $this->PsuModel->saveSarana($sisaData);
                                    if ($newSisaId) {
                                        $this->PsuModel->autoSeedInitialRiwayat($newSisaId);
                                    }
                                }
                            }
                        }
                    }
                }
            }
            $this->PsuModel->updateSarana($saranaId, $updateSarana);
        }

        $successMsg = $isPerencanaan 
            ? 'Rencana penanganan berhasil disimpan. Status aset ruas jalan kini menjadi PERENCANAAN (pekerjaan fisik belum dikerjakan).'
            : 'Realisasi penanganan berhasil disimpan. Kondisi fisik jalan telah resmi diperbarui menjadi ' . ($kondisiEksisting ?: 'Aspal') . ' (' . $kondisi . ') dan status aset menjadi ' . $statusAsset . '.';

        if (!empty($splitExecuted) || !empty($splitRelCount)) {
            $splitList = [];
            if (!empty($splitExecuted)) {
                $splitList[] = 'ruas utama (' . $lenTertangani . ' m)';
            }
            if (!empty($splitRelCount)) {
                $splitList[] = $splitRelCount . ' ruas pasangan';
            }
            $successMsg = 'Realisasi parsial berhasil disimpan! Otomatis memecah ' . implode(' dan ', $splitList) . ' di peta menjadi Segmen 1 (Tertangani) dan Segmen 2 (Sisa Belum Ditangani).';
        }

        if ($isMultiAset === 1 && !empty($relatedIds)) {
            $successMsg .= ' Paket Usulan Bersama (' . $kodePaket . ') berhasil dihubungkan dengan ' . count($relatedIds) . ' aset pasangan terkait.';
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success'      => true,
                 'message'      => $successMsg,
                 'status_asset' => $statusAsset,
                 'riwayat_id'   => $savedRiwayatId
             ]));
    }

    /**
     * Menghapus riwayat penanganan
     */
    public function hapus_riwayat($id) {
        $id = (int)$id;
        $riwayat = $this->PsuModel->getRiwayatById($id);
        if (!$riwayat) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Data riwayat tidak ditemukan'
                 ]));
            return;
        }

        $sarana = $this->PsuModel->getSaranaById($riwayat->sarana_id);
        $isAdmin = $this->isAdmin();
        $currentUserId = $this->session->userdata('userid') ?: '1';
        if (!$isAdmin && (string)$sarana->user_id !== (string)$currentUserId && (string)$riwayat->user_id !== (string)$currentUserId) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode([
                     'success' => false,
                     'message' => 'Anda tidak memiliki hak akses untuk menghapus riwayat ini.'
                 ]));
            return;
        }

        $saranaId = (int)$riwayat->sarana_id;
        $deleted = $this->PsuModel->deleteRiwayat($id);
        if ($deleted) {
            // Jika yang dihapus adalah Perencanaan dan sarana saat ini berstatus Perencanaan,
            // cek apakah masih ada riwayat perencanaan lain. Jika tidak ada, kembalikan status aset ke default.
            if ($sarana && $sarana->status_asset === 'Perencanaan') {
                $remRiwayat = $this->PsuModel->getRiwayatBySarana($saranaId);
                $stillPlanning = false;
                foreach ($remRiwayat as $rr) {
                    if ($rr->status_asset === 'Perencanaan' || stripos($rr->kegiatan, 'PERENCANAAN') !== false) {
                        $stillPlanning = true;
                        break;
                    }
                }
                if (!$stillPlanning) {
                    $newSt = self::determineStatusAsset($sarana->sumber_dana);
                    $this->PsuModel->updateSarana($saranaId, ['status_asset' => $newSt]);
                }
            }
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'success' => (bool)$deleted,
                 'message' => $deleted ? 'Riwayat penanganan berhasil dihapus' : 'Gagal menghapus riwayat'
             ]));
    }
}
