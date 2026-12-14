<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Psu extends CI_Controller {

    private $uploadedPsuPhotos = [];

    public function __construct() {
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('menuModel');
        $this->load->model('PsuModel');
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
        return $this->hasPsuRole(1);
    }

    private function hasPsuRole($roleId) {
        $userId = $this->session->userdata('userid');
        return $userId && $this->db->where('user_id', $userId)->where('role_id', $roleId)
            ->count_all_results('user_roles') > 0;
    }

    public static function determineStatusAsset($sumberDana) {
        $sDana = trim((string)$sumberDana);
        if ($sDana === '' || $sDana === '-' || stripos($sDana, 'belum') !== false) {
            return 'Rencana';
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
        return $this->hasPsuRole(2);
    }

    private function psuResult($success, $message, array $data = []) {
        $this->output->set_content_type('application/json')
            ->set_output(json_encode(['success' => $success, 'message' => $message] + $data));
    }

    private function saranaMenu($jenis) {
        return ['JALAN' => 45, 'DRAINASE' => 46][$jenis] ?? 0;
    }

    private function canEditSarana($sarana, $isAdmin) {
        return $sarana && cekAkses($this->saranaMenu($sarana->jenis_sarana), 'is_update')
            && ($isAdmin || (int)$sarana->validasi === 0);
    }

    private function requirePsuPermission($menu, $permission) {
        if (!cekAkses($menu, $permission)) {
            throw new DomainException('Anda tidak memiliki hak akses untuk melakukan tindakan ini pada menu PSU.');
        }
    }

    private function runPsuWrite(callable $action) {
        if ($this->input->method() !== 'post') {
            $this->output->set_header('Allow: POST')->set_status_header(405);
            $this->psuResult(false, 'Metode permintaan harus POST.');
            return;
        }

        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        $committed = false;
        try {
            if (!$this->db->trans_begin()) {
                throw new RuntimeException('Gagal memulai transaksi PSU.');
            }
            $action();
            if (!$this->db->trans_status() || !$this->db->trans_commit()) {
                throw new RuntimeException('Gagal menyelesaikan transaksi PSU.');
            }
            $committed = true;
        } catch (DomainException $e) {
            $this->psuResult(false, $e->getMessage());
        } catch (Throwable $e) {
            log_message('error', 'PSU: ' . $e->getMessage());
            $this->psuResult(false, 'Perubahan gagal disimpan. Silakan coba lagi.');
        } finally {
            if (!$committed) {
                if ($this->db->trans_active()) {
                    $this->db->trans_rollback();
                }
                foreach ($this->uploadedPsuPhotos as $path) {
                    if (is_file($path) && !unlink($path)) {
                        log_message('error', 'PSU: gagal membersihkan foto sementara ' . basename($path));
                    }
                }
            }
            $this->uploadedPsuPhotos = [];
            $this->db->db_debug = $dbDebug;
        }
    }

    private function positivePsuId($value) {
        $id = is_scalar($value) ? filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647]
        ]) : false;
        return $id ?: null;
    }

    private function psuPostText($key) {
        $value = $this->input->post($key);
        if ($value !== null && !is_string($value)) {
            throw new DomainException('Format kolom ' . str_replace('_', ' ', $key) . ' tidak valid.');
        }
        return trim($value ?? '');
    }

    private function psuFlag($value, $label, $default = 0) {
        if ($value === null || $value === '') {
            return $default;
        }
        if (!in_array($value, ['0', '1'], true)) {
            throw new DomainException('Pilihan ' . $label . ' tidak valid.');
        }
        return (int)$value;
    }

    private function psuNumber($value, $label, $mustBePositive = false) {
        if (!is_numeric($value) || !is_finite((float)$value)
            || ($mustBePositive ? (float)$value <= 0 : (float)$value < 0)) {
            throw new DomainException($label . ($mustBePositive ? ' harus lebih dari 0.' : ' harus berupa angka minimal 0.'));
        }
        return (float)$value;
    }

    private function validatePsuYear($year, $label) {
        if (!preg_match('/^[1-9][0-9]{3}$/D', $year)) {
            throw new DomainException($label . ' harus berupa tahun 4 digit.');
        }
    }

    private function psuDate($value, $label) {
        if ($value === '') {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value || (int)$date->format('Y') < 1000) {
            throw new DomainException($label . ' tidak valid.');
        }
        return $value;
    }

    private function psuAmount($value) {
        $value = trim($value);
        if ($value === '') {
            return 0;
        }
        if (!preg_match('/^(?:Rp[ ]*)?(?:[0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)$/iD', $value)) {
            throw new DomainException('Jumlah dana harus berupa rupiah bulat minimal 0.');
        }
        $digits = ltrim(preg_replace('/[^0-9]/', '', $value), '0');
        $max = (string)PHP_INT_MAX;
        if (strlen($digits) > strlen($max) || (strlen($digits) === strlen($max) && strcmp($digits, $max) > 0)) {
            throw new DomainException('Jumlah dana melebihi batas penyimpanan.');
        }
        return (int)$digits;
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
        if (!$this->session->userdata('isLogin')) {
            redirect('psu/peta');
            return;
        }
        foreach ([47 => 'peta', 44 => 'wilayah', 45 => 'jalan', 46 => 'drainase', 48 => 'paket'] as $menu => $page) {
            if (cekAkses($menu, 'is_view')) {
                redirect('psu/' . $page);
                return;
            }
        }
        show_error('Anda tidak memiliki akses ke PSU.', 403);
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
        $saranaRaw = $this->PsuModel->getSaranaByDesa($desa->id_desa ?: $desa->id, $filterJenis ?: null);
        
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
                        $poly = $this->flattenPsuCoords(json_decode($it->koordinat_polyline, true));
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
        $data['komersil_list'] = $this->PsuModel->getKomersilWithDelineasi($desa->id_desa);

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
        $data['sarana_list'] = $this->PsuModel->getSaranaListForPaket();

        $this->load->view('_partials/header');
        $this->load->view('_partials/navbar', $data);
        $this->load->view('_partials/sidebar', $data);
        $this->load->view('admin/psu/paket', $data);
        $this->load->view('_partials/footer');
    }

    /**
     * AJAX: Simpan Tambah Kegiatan PSU / Paket (Multi-Sarana, Realisasi Fisik)
     */
    public function simpanPaket() {
        $this->output->set_content_type('application/json');

        $kegiatan         = trim((string)$this->input->post('kegiatan', true));
        $tahun            = trim((string)$this->input->post('tahun', true));
        $namaPaket        = trim((string)$this->input->post('nama_paket', true));
        $kodePaket        = trim((string)$this->input->post('kode_paket', true));
        $penyediaJasa     = trim((string)$this->input->post('penyedia_jasa', true));
        $nomorKontrak     = trim((string)$this->input->post('nomor_kontrak', true));
        $tanggalKontrak   = trim((string)$this->input->post('tanggal_kontrak', true));
        $waktuPelaksanaan = (int)$this->input->post('waktu_pelaksanaan');
        $rawNilaiKontrak  = preg_replace('/[^0-9]/', '', (string)$this->input->post('nilai_kontrak'));

        $saranaIdsRaw = $this->input->post('sarana_ids');
        if (!is_array($saranaIdsRaw)) {
            $saranaIdsRaw = $saranaIdsRaw ? explode(',', (string)$saranaIdsRaw) : [];
        }
        $saranaIds = array_values(array_unique(array_filter(array_map('intval', $saranaIdsRaw), function ($id) {
            return $id > 0;
        })));

        if ($namaPaket === '') {
            echo json_encode(['success' => false, 'message' => 'Nama Pekerjaan wajib diisi.']);
            return;
        }
        if ($tahun === '') {
            $tahun = date('Y');
        }
        if (empty($saranaIds)) {
            echo json_encode(['success' => false, 'message' => 'Pilih minimal 1 sarana PSU.']);
            return;
        }
        if ($kodePaket === '') {
            $kodePaket = 'PKT-' . $tahun . '-' . strtoupper(substr(uniqid(), -5));
        }

        // Cek duplikat kode_paket
        $exists = $this->db->where('kode_paket', $kodePaket)->get('psu_paket')->row();
        if ($exists) {
            echo json_encode(['success' => false, 'message' => 'Kode / No. Rekening DPA sudah terdaftar. Gunakan kode lain.']);
            return;
        }

        // Ambil data sarana terpilih & hitung jumlah_dana dari tabel psu_sarana
        $saranaRows = $this->db->where_in('id', $saranaIds)->get('psu_sarana')->result();
        if (empty($saranaRows)) {
            echo json_encode(['success' => false, 'message' => 'Data sarana terpilih tidak ditemukan.']);
            return;
        }

        $totalJumlahDana = 0;
        $sumberDanaUtama = null;
        foreach ($saranaRows as $sr) {
            $totalJumlahDana += (int)($sr->jumlah_dana ?? 0);
            if ($sumberDanaUtama === null && !empty($sr->sumber_dana)) {
                $sumberDanaUtama = $sr->sumber_dana;
            }
        }

        $nilaiKontrak = $rawNilaiKontrak !== '' ? (int)$rawNilaiKontrak : $totalJumlahDana;
        if ($nilaiKontrak <= 0) {
            $nilaiKontrak = $totalJumlahDana;
        }

        // Upload foto dokumentasi (opsional, multi-file)
        $uploadedFotos = [];
        if (!empty($_FILES['foto']['name']) && is_array($_FILES['foto']['name'])) {
            $uploadDir = FCPATH . 'uploads/psu/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0775, true);
            }
            $this->load->library('upload');
            $fileCount = count($_FILES['foto']['name']);
            for ($i = 0; $i < $fileCount; $i++) {
                if (empty($_FILES['foto']['name'][$i]) || $_FILES['foto']['error'][$i] !== UPLOAD_ERR_OK) {
                    continue;
                }
                $_FILES['foto_single']['name']     = $_FILES['foto']['name'][$i];
                $_FILES['foto_single']['type']     = $_FILES['foto']['type'][$i];
                $_FILES['foto_single']['tmp_name'] = $_FILES['foto']['tmp_name'][$i];
                $_FILES['foto_single']['error']    = $_FILES['foto']['error'][$i];
                $_FILES['foto_single']['size']     = $_FILES['foto']['size'][$i];

                $config = [
                    'upload_path'   => $uploadDir,
                    'allowed_types' => 'jpg|jpeg|png|webp',
                    'max_size'      => 10240,
                    'encrypt_name'  => true
                ];
                $this->upload->initialize($config);
                if ($this->upload->do_upload('foto_single')) {
                    $upData = $this->upload->data();
                    $uploadedFotos[] = $upData['file_name'];
                }
            }
        }

        $currentUserId = $this->session->userdata('id_user') ?? $this->session->userdata('user_id') ?? null;
        $isMultiAset = count($saranaIds) > 1 ? 1 : 0;

        $this->db->trans_begin();

        $paketData = [
            'kode_paket'        => $kodePaket,
            'nama_paket'        => $namaPaket,
            'kegiatan'          => $kegiatan !== '' ? $kegiatan : null,
            'tahun'             => $tahun,
            'sumber_dana'       => $sumberDanaUtama,
            'status_tahap'      => 'realisasi',
            'pagu_anggaran'     => $totalJumlahDana,
            'nilai_kontrak'     => $nilaiKontrak,
            'nomor_kontrak'     => $nomorKontrak !== '' ? $nomorKontrak : null,
            'tanggal_kontrak'   => $tanggalKontrak !== '' ? $tanggalKontrak : null,
            'penyedia_jasa'     => $penyediaJasa !== '' ? $penyediaJasa : null,
            'waktu_pelaksanaan' => $waktuPelaksanaan > 0 ? $waktuPelaksanaan : null,
            'is_multi_aset'     => $isMultiAset,
            'created_by'        => $currentUserId
        ];

        $this->db->insert('psu_paket', $paketData);
        $paketId = (int)$this->db->insert_id();

        if ($paketId > 0 && !empty($saranaIds)) {
            $this->db->where_in('id', $saranaIds)->update('psu_sarana', ['paket_id' => $paketId]);
            $this->db->where_in('sarana_id', $saranaIds)->update('psu_sarana_riwayat', [
                'paket_id'   => $paketId,
                'kode_paket' => $kodePaket,
                'nama_paket' => $namaPaket
            ]);
        }

        if ($this->db->trans_status() === false) {
            $dbError = $this->db->error();
            $this->db->trans_rollback();
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan data kegiatan PSU / paket: ' . ($dbError['message'] ?? 'Unknown DB error')
            ]);
            return;
        }

        $this->db->trans_commit();
        echo json_encode([
            'success'  => true,
            'message'  => 'Kegiatan PSU / Paket berhasil disimpan.',
            'paket_id' => $paketId
        ]);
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
        $idDesa = $this->positivePsuId($this->input->get('id_desa'));
        $idKec = $this->positivePsuId($this->input->get('id_kec'));
        $desa = $idDesa ? $this->PsuModel->getDesaById($idDesa) : null;
        $data['map_desa_id'] = $desa->id_desa ?? null;
        $data['map_kec_id'] = $desa->id_kec ?? $idKec;
        $data['map_desa_list'] = $data['map_kec_id'] !== null
            ? $this->PsuModel->getDesaList($data['map_kec_id']) : [];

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
        $filters = [];
        foreach (['id_kec', 'id_desa'] as $key) {
            $raw = $this->input->get_post($key);
            $filters[$key] = $this->positivePsuId($raw);
            if (!$filters[$key] && $raw !== null && $raw !== '') {
                $this->psuResult(false, 'Filter wilayah tidak valid.');
                return;
            }
        }
        $idKec = $filters['id_kec'];
        $idDesa = $filters['id_desa'];
        if (!$idDesa && $this->session->userdata('isLogin') && !cekAkses(47, 'is_view')) {
            show_error('Peta seluruh wilayah memerlukan akses Peta GIS PSU.', 403);
        }
        $jenis = $this->input->get_post('jenis');
        if (!in_array($jenis, [null, '', 'JALAN', 'DRAINASE'], true)) {
            $this->psuResult(false, 'Kategori sarana tidak valid.');
            return;
        }

        if ($idDesa) {
            $desa = $this->PsuModel->getDesaById($idDesa);
            if (!$desa || ($idKec && (int)$desa->id_kec !== $idKec)) {
                $this->psuResult(false, 'Desa tidak ditemukan pada wilayah yang dipilih.');
                return;
            }
            $idKec = (int)$desa->id_kec ?: null;
        }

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
            if (!cekAkses([44, $this->saranaMenu($detail->jenis_sarana)], 'is_view')) {
                show_error('Anda tidak memiliki akses untuk melihat sarana ini.', 403);
            }
            $isAdmin = $this->isAdmin();
            $canEdit = $this->canEditSarana($detail, $isAdmin);
            $detail->can_edit = $canEdit;
            $detail->can_delete = $canEdit;
            $detail->can_create_history = (int)$detail->validasi === 1
                && cekAkses($this->saranaMenu($detail->jenis_sarana), 'is_create');
            $detail->can_validate = cekAkses($this->saranaMenu($detail->jenis_sarana), 'is_update')
                && ($isAdmin || $this->isVerifikator());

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
        $this->runPsuWrite(function () {
            if (!$this->isAdmin() && !$this->isVerifikator()) {
                throw new DomainException('Hanya Administrator atau Verifikator yang berhak mengubah status validasi data.');
            }
            $id = $this->positivePsuId($this->input->post('id'));
            $status = $this->input->post('validasi');
            if (!$id || !in_array($status, ['0', '1'], true)) {
                throw new DomainException('ID sarana dan status validasi (0 atau 1) wajib diisi dengan benar.');
            }
            $sarana = $this->PsuModel->lockSarana([$id])[$id] ?? null;
            if (!$sarana) {
                throw new DomainException('Data sarana tidak ditemukan.');
            }
            $this->requirePsuPermission($this->saranaMenu($sarana->jenis_sarana), 'is_update');
            if (!$this->PsuModel->validateSarana($id, (int)$status)) {
                throw new RuntimeException('Gagal memperbarui status validasi.');
            }
            $this->psuResult(true, 'Status validasi berhasil diperbarui.');
        });
    }

    public function hapusSarana() {
        $this->runPsuWrite(function () {
            $id = $this->positivePsuId($this->input->post('id'));
            if (!$id) {
                throw new DomainException('ID sarana tidak valid.');
            }
            $sarana = $this->PsuModel->lockSarana([$id])[$id] ?? null;
            if (!$sarana) {
                throw new DomainException('Data sarana tidak ditemukan.');
            }
            if (!$this->canEditSarana($sarana, $this->isAdmin())) {
                throw new DomainException('Anda tidak memiliki hak untuk menghapus sarana ini.');
            }
            $references = $this->db->select('paket_id, kode_paket')
                ->distinct()->where('sarana_id', $id)
                ->order_by('paket_id')->order_by('kode_paket')->get('psu_sarana_riwayat')->result();
            $packages = [];
            foreach ($references as $reference) {
                $paket = $this->PsuModel->lockPaket($reference->paket_id, $reference->kode_paket);
                if ($paket) {
                    $packages[$paket->id] = $paket;
                }
            }
            if (!$this->PsuModel->deleteSarana($id)) {
                throw new RuntimeException('Gagal menghapus sarana.');
            }
            foreach ($packages as $paket) {
                $this->syncPaketAfterRemovingHistory($paket);
            }
            $this->psuResult(true, 'Data sarana berhasil dihapus.');
        });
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
        $this->runPsuWrite(function () {
            $idKec = $this->positivePsuId($this->input->post('id_kec'));
            $namaKec = $this->psuPostText('nama_kecamatan');
            if (!$idKec || $namaKec === '') {
                throw new DomainException('Kecamatan wajib dipilih atau diisi.');
            }

            $existing = $this->PsuModel->getKecamatanById($idKec, true);
            $this->requirePsuPermission(44, $existing ? 'is_update' : 'is_create');
            $master = $this->db->where('id_kec', $idKec)->get('kecamatan')->row();
            $data = [
                'id_kec' => $idKec,
                'nama_kecamatan' => $master->nama_kecamatan ?? $namaKec
            ] + $this->psuDelineasiData();
            $saved = $existing ? $this->PsuModel->updateKecamatan($idKec, $data) : $this->PsuModel->insertKecamatan($data);
            if (!$saved) {
                throw new RuntimeException('Gagal menyimpan delineasi kecamatan.');
            }
            $this->psuResult(true, 'Data delineasi kecamatan berhasil disimpan.');
        });
    }

    public function hapusKecamatan() {
        $this->runPsuWrite(function () {
            $this->requirePsuPermission(44, 'is_update');
            $idKec = $this->positivePsuId($this->input->post('id_kec'));
            if (!$idKec || !$this->PsuModel->getKecamatanById($idKec, true)) {
                throw new DomainException('Data kecamatan PSU tidak ditemukan.');
            }
            if (!$this->PsuModel->deleteKecamatan($idKec)) {
                throw new DomainException('Kecamatan tidak dapat dihapus. Periksa data desa yang terkait.');
            }
            $this->psuResult(true, 'Kecamatan berhasil dihapus.');
        });
    }

    public function simpanDesa() {
        $this->runPsuWrite(function () {
            $idKec = $this->positivePsuId($this->input->post('id_kec'));
            $idDesa = $this->positivePsuId($this->input->post('id_desa'));
            $namaDesa = $this->psuPostText('nama_desa');
            if (!$idKec || !$idDesa || $namaDesa === '') {
                throw new DomainException('Kecamatan dan desa wajib dipilih atau diisi.');
            }

            $kecamatan = $this->PsuModel->getKecamatanById($idKec, true)
                ?: $this->db->where('id_kec', $idKec)->get('kecamatan')->row();
            if (!$kecamatan) {
                throw new DomainException('Kecamatan yang dipilih tidak ditemukan.');
            }
            $existing = $this->PsuModel->getDesaById($idDesa, true);
            $this->requirePsuPermission(44, $existing ? 'is_update' : 'is_create');
            $master = $this->db->where('id_desa', $idDesa)->get('desa')->row();
            if ($master && (int)$master->id_kec > 0 && (int)$master->id_kec !== $idKec) {
                throw new DomainException('Desa yang dipilih tidak berada di kecamatan tersebut.');
            }
            $data = [
                'id_kec' => $idKec,
                'nama_kecamatan' => $kecamatan->nama_kecamatan,
                'id_desa' => $idDesa,
                'nama_desa' => $master->nama_desa ?? $namaDesa
            ] + $this->psuDelineasiData();
            $saved = $existing ? $this->PsuModel->updateDesa($idDesa, $data) : $this->PsuModel->insertDesa($data);
            if (!$saved) {
                throw new RuntimeException('Gagal menyimpan delineasi desa.');
            }
            $this->psuResult(true, 'Data delineasi desa berhasil disimpan.');
        });
    }

    public function hapusDesa() {
        $this->runPsuWrite(function () {
            $this->requirePsuPermission(44, 'is_update');
            $idDesa = $this->positivePsuId($this->input->post('id_desa'));
            if (!$idDesa || !$this->PsuModel->getDesaById($idDesa, true)) {
                throw new DomainException('Data desa PSU tidak ditemukan.');
            }
            if (!$this->PsuModel->deleteDesa($idDesa)) {
                throw new DomainException('Desa tidak dapat dihapus. Periksa data sarana yang terkait.');
            }
            $this->psuResult(true, 'Desa berhasil dihapus.');
        });
    }

    private function psuDelineasiData() {
        $polygon = $this->psuPostText('polygon_coordinates');
        $luasM2 = $this->psuNumber($this->input->post('luas_m2') ?: '0', 'Luas delineasi');
        if ($polygon !== '' && !PsuModel::validPsuPolygon(json_decode($polygon, true))) {
            throw new DomainException('Delineasi harus berupa poligon dengan minimal tiga titik koordinat yang valid.');
        }
        return [
            'polygon_coordinates' => $polygon !== '' ? $polygon : null,
            'luas_m2' => $polygon !== '' ? $luasM2 : 0,
            'deskripsi' => $this->psuPostText('deskripsi')
        ];
    }

    private function doUploadFotos($prefix) {
        if (!isset($_FILES['foto'])) {
            return [];
        }
        $files = $_FILES['foto'];
        $targetDir = FCPATH . 'apinew/images/psu/';
        $types = [
            IMAGETYPE_JPEG => ['jpg', 'jpeg'],
            IMAGETYPE_PNG => ['png'],
            IMAGETYPE_WEBP => ['webp'],
            IMAGETYPE_GIF => ['gif']
        ];
        $uploaded = [];
        foreach ((array)$files['error'] as $index => $error) {
            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($error !== UPLOAD_ERR_OK) {
                throw new DomainException('Foto gagal diunggah. Periksa ukuran berkas, lalu coba lagi.');
            }

            $source = ((array)$files['tmp_name'])[$index];
            $name = ((array)$files['name'])[$index];
            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $image = is_uploaded_file($source) ? @getimagesize($source) : false;
            $mime = $image ? (new finfo(FILEINFO_MIME_TYPE))->file($source) : false;
            if (!$image || !in_array($extension, $types[$image[2]] ?? [], true) || $mime !== $image['mime']) {
                throw new DomainException('Foto harus berupa gambar JPEG, PNG, WebP, atau GIF yang valid.');
            }
            if (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
                throw new RuntimeException('Folder unggahan foto PSU tidak dapat dibuat.');
            }
            $fileName = $prefix . '_' . bin2hex(random_bytes(16)) . '.' . $types[$image[2]][0];
            $path = $targetDir . $fileName;
            if (!move_uploaded_file($source, $path)) {
                throw new DomainException('Foto gagal disimpan. Silakan coba lagi.');
            }
            $this->uploadedPsuPhotos[] = $path;
            $uploaded[] = 'psu/' . $fileName;
        }
        return $uploaded;
    }

    public function simpanSarana() {
        $this->runPsuWrite([$this, 'savePsuSarana']);
    }

    private function savePsuSarana() {
        $rawId       = $this->input->post('id');
        $id          = $this->positivePsuId($rawId);
        $desaId      = $this->positivePsuId($this->input->post('desa_id'));
        $desaFormId  = $desaId;
        $jenisSarana = strtoupper($this->psuPostText('jenis_sarana'));
        $namaSarana  = $this->psuPostText('nama_sarana');
        $polyline    = $this->psuPostText('koordinat_polyline');
        $rt          = $this->psuPostText('rt');
        $rw          = $this->psuPostText('rw');

        if (!$id && !in_array($rawId, [null, '', '0'], true)) {
            throw new DomainException('ID sarana tidak valid.');
        }
        if (!in_array($jenisSarana, ['JALAN', 'DRAINASE'], true)) {
            throw new DomainException('Jenis sarana harus Jalan atau Drainase.');
        }
        $this->requirePsuPermission($this->saranaMenu($jenisSarana), $id ? 'is_update' : 'is_create');
        if (!PsuModel::psuPolylineType(json_decode($polyline, true))) {
            throw new DomainException('Garis sarana harus berisi minimal dua titik koordinat yang berbeda pada setiap segmen.');
        }

        $currentUserId = $this->session->userdata('userid');
        if (!$currentUserId) {
            throw new DomainException('Sesi pengguna tidak valid. Silakan masuk kembali.');
        }
        $rawKomersilId = $this->input->post('komersil_id');
        $komersilId = $this->positivePsuId($rawKomersilId);
        if ($komersilId) {
            $perumahan = $this->db->where('id', $komersilId)->get('komersil')->row();
            if (!$perumahan) {
                throw new DomainException('Perumahan yang dipilih tidak ditemukan.');
            }
            $desaId = $this->positivePsuId($perumahan->id_desa);
            if (!$desaId) {
                throw new DomainException('Data desa pada perumahan ini belum terisi.');
            }
            if ($this->input->post('lingkup_desa') === '1' && $desaFormId !== $desaId) {
                throw new DomainException('Perumahan yang dipilih berada di luar desa inventarisasi.');
            }
            $namaSarana = $namaSarana ?: ($perumahan->alamat ?: 'Perumahan ' . $perumahan->nama_perumahan);
            $rt = $rt ?: (string)($perumahan->rt ?? '');
            $rw = $rw ?: (string)($perumahan->rw ?? '');
        } elseif (!in_array($rawKomersilId, [null, '', '0'], true)) {
            throw new DomainException('ID perumahan tidak valid.');
        }

        if (!$desaId || !$this->PsuModel->getDesaById($desaId, true)) {
            throw new DomainException('Desa lokasi sarana belum terdaftar pada Delineasi Wilayah PSU.');
        }
        if (!$komersilId && ($rt === '' || $rw === '')) {
            throw new DomainException('RT dan RW wajib diisi.');
        }

        $existing = null;
        if ($id) {
            $existing = $this->PsuModel->lockSarana([$id])[$id] ?? null;
            if (!$existing) {
                throw new DomainException('Data sarana tidak ditemukan.');
            }
            if (!$this->canEditSarana($existing, $this->isAdmin())) {
                throw new DomainException('Anda tidak memiliki hak untuk mengubah sarana ini.');
            }
            if ($komersilId && $komersilId === (int)$existing->komersil_id) {
                $rt = $rt ?: (string)$existing->rt;
                $rw = $rw ?: (string)$existing->rw;
            }
        }

        $panjangMeter = $this->psuNumber($this->input->post('panjang_meter'), 'Panjang sarana', true);
        $lebarMeter = 0;
        $luasM2 = 0;

        if ($jenisSarana === 'JALAN') {
            $lebarMeter = $this->psuNumber($this->input->post('lebar_meter'), 'Lebar ruas jalan', true);
            $luasM2 = $this->psuNumber($panjangMeter * $lebarMeter, 'Luas ruas jalan', true);
        }

        $kondisiEksisting = $this->psuPostText('kondisi_eksisting');
        if (empty($kondisiEksisting)) {
            throw new DomainException('Kondisi eksisting wajib dipilih!');
        }

        $jenisJalan = $jenisSarana == 'JALAN' ? $this->psuPostText('jenis_jalan') : '';
        $ketebalan  = $jenisSarana == 'JALAN' ? $this->psuPostText('ketebalan') : '';
        if ($jenisSarana == 'JALAN' && stripos($kondisiEksisting, 'belum') === false) {
            if (empty($jenisJalan)) {
                throw new DomainException('Jenis jalan wajib dipilih!');
            }
            if (empty($ketebalan)) {
                throw new DomainException('Ketebalan jalan wajib diisi!');
            }
        }

        $jenisSaluran = $jenisSarana == 'DRAINASE' ? $this->psuPostText('jenis_saluran') : '';
        $klasifikasiSaluran = $jenisSarana == 'DRAINASE' ? $this->psuPostText('klasifikasi_saluran') : '';
        if ($jenisSarana == 'DRAINASE' && $kondisiEksisting == 'Terbangun' && empty($jenisSaluran)) {
            throw new DomainException('Jenis saluran wajib dipilih!');
        }

        $tahunBangun      = $this->psuPostText('tahun_bangun');
        $sumberDana       = $this->psuPostText('sumber_dana');
        $jumlahDana       = $this->psuPostText('jumlah_dana');

        $isBelumJalan = ($jenisSarana == 'JALAN' && stripos($kondisiEksisting, 'belum') !== false);
        $isBelumDrainase = ($jenisSarana == 'DRAINASE' && (stripos($kondisiEksisting, 'belum') !== false || stripos($kondisiEksisting, 'tanah') !== false));
        if (!$isBelumJalan && !$isBelumDrainase) {
            $this->validatePsuYear($tahunBangun, 'Tahun pembangunan');
            if ($sumberDana === '' || $jumlahDana === '') {
                throw new DomainException('Sumber dana dan jumlah dana wajib diisi. Jumlah dana boleh Rp 0.');
            }
        }

        $jumlahDanaInt = (!$isBelumJalan && !$isBelumDrainase) ? $this->psuAmount($jumlahDana) : 0;
        $kondisi          = $this->psuPostText('kondisi') ?: 'Baik';
        $tipeSaluran      = $jenisSarana == 'DRAINASE' ? $this->psuPostText('tipe_saluran') : '';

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
            $jenisSaluran = $jenisSaluran ?: $tipeSaluran;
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

        $data = [
            'desa_id'            => $desaId,
            'komersil_id'        => $komersilId,
            'jenis_sarana'       => $jenisSarana,
            'nama_sarana'        => $namaSarana ?: ($jenisSarana === 'JALAN' ? 'Ruas Jalan' : 'Saluran Drainase'),
            'rt'                 => $rt,
            'rw'                 => $rw,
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
            'keterangan'         => $this->psuPostText('keterangan'),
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

        if ($existing) {
            $this->PsuModel->autoSeedInitialRiwayat($id);
        }

        $savedId = $this->PsuModel->saveSarana($data);
        if (!$savedId) {
            throw new RuntimeException('Gagal menyimpan sarana.');
        }

        $this->PsuModel->autoSeedInitialRiwayat($savedId);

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
                'keterangan'        => $this->psuPostText('keterangan'),
            ];
            if (!$this->PsuModel->syncKondisiToActiveRiwayat($id, $kondisiSync)) {
                throw new RuntimeException('Gagal menyelaraskan kondisi sarana dengan riwayat aktif.');
            }
        }

        $label = $jenisSarana === 'JALAN' ? 'jalan' : 'drainase';
        $this->psuResult(true, 'Data sarana ' . $label . ($id ? ' berhasil diperbarui.' : ' berhasil disimpan.'));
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
            $this->psuResult(false, 'Data sarana tidak ditemukan.');
            return;
        }

        if (!cekAkses([44, $this->saranaMenu($sarana->jenis_sarana)], 'is_view')) {
            show_error('Anda tidak memiliki akses untuk melihat riwayat sarana ini.', 403);
        }
        $riwayat = $this->PsuModel->getRiwayatBySarana($saranaId);
        $canEdit = $this->canEditSarana($sarana, $this->isAdmin());

        $sarana->can_edit = $canEdit;
        $sarana->can_create_history = (int)$sarana->validasi === 1
            && cekAkses($this->saranaMenu($sarana->jenis_sarana), 'is_create');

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

        $data = [
            'success' => true,
            'sarana' => $sarana,
            'can_edit' => $canEdit,
            'data' => $formattedRiwayat,
            'latest_perencanaan' => $this->PsuModel->getLatestRiwayatPerencanaan($saranaId),
            'active_riwayat' => $this->PsuModel->getActiveRiwayat($saranaId),
        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    /**
     * Mengambil daftar kandidat sarana pasangan untuk paket bersama (Multi-Aset 1 DPA)
     */
    public function get_candidate_sarana_relation($saranaId = null) {
        if (empty($saranaId)) {
            $saranaId = $this->input->get('sarana_id');
        }
        $isAdmin = $this->isAdmin();
        $candidates = array_values(array_filter(
            $this->PsuModel->getSaranaCandidatesForRelation((int)$saranaId),
            function ($sarana) use ($isAdmin) {
                return $this->canEditSarana($sarana, $isAdmin)
                    || cekAkses($this->saranaMenu($sarana->jenis_sarana), 'is_create');
            }
        ));
        foreach ($candidates as $candidate) {
            unset($candidate->user_id, $candidate->validasi);
        }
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

    private function psuTreatmentLength($value, $asset) {
        $assetLength = (float)$asset->panjang_meter;
        $length = $this->psuNumber($value ?? $assetLength, 'Panjang penanganan', true);
        // Formulir menampilkan panjang ruas dengan presisi 0,1 meter.
        if (abs($length - $assetLength) <= 0.05 + 1e-9) {
            return $assetLength;
        }
        if ($length > $assetLength) {
            throw new DomainException('Panjang penanganan tidak boleh melebihi panjang ruas.');
        }
        return $length;
    }

    private function psuAllocateBudget($amount, $saranaId, $relatedIds) {
        if (!$relatedIds) {
            return [$saranaId => $amount];
        }

        $ids = array_merge([$saranaId], $relatedIds);
        $primary = $this->input->post('persentase_utama');
        $related = $this->input->post('related_persentase');
        $shares = [];
        if ($primary === null && $related === null) {
            $share = intdiv(10000, count($ids));
            $shares = array_fill_keys($ids, $share);
            $shares[$saranaId] += 10000 - $share * count($ids);
        } else {
            if (!is_array($related) || count($related) !== count($relatedIds)) {
                throw new DomainException('Persentase pembagian dana wajib diisi untuk semua aset.');
            }
            foreach ($ids as $id) {
                $value = $id === $saranaId ? $primary : ($related[$id] ?? null);
                if (!is_scalar($value) || !preg_match('/^[0-9]{1,3}(?:\.[0-9]{1,2})?$/D', (string)$value) || (float)$value > 100) {
                    throw new DomainException('Persentase per aset harus 0–100 dengan maksimal dua angka desimal.');
                }
                $shares[$id] = (int)round((float)$value * 100);
            }
            if (array_sum($shares) !== 10000) {
                throw new DomainException('Total persentase pembagian dana harus tepat 100%.');
            }
        }

        // Bagikan sisa pembulatan ke pecahan terbesar agar total rupiah tetap sama.
        $allocations = [];
        $remainders = [];
        $unallocated = $amount;
        foreach ($shares as $id => $share) {
            $remainder = ($amount % 10000) * $share;
            $allocations[$id] = intdiv($amount, 10000) * $share + intdiv($remainder, 10000);
            $remainders[$id] = $remainder % 10000;
            $unallocated -= $allocations[$id];
        }
        arsort($remainders);
        foreach (array_slice(array_keys($remainders), 0, $unallocated) as $id) {
            $allocations[$id]++;
        }
        return $allocations;
    }

    /**
     * Menyimpan data riwayat penanganan baru atau update riwayat
     */
    public function simpan_riwayat() {
        $this->runPsuWrite([$this, 'savePsuRiwayat']);
    }

    private function savePsuRiwayat() {
        $saranaId = $this->positivePsuId($this->input->post('sarana_id'));
        $rawRiwayatId = $this->input->post('riwayat_id');
        $riwayatId = $this->positivePsuId($rawRiwayatId);
        $kegiatan = $this->psuPostText('kegiatan');
        $tahun = $this->psuPostText('tahun');
        if (!$saranaId || $kegiatan === '') {
            throw new DomainException('Ruas sarana dan jenis kegiatan penanganan wajib diisi.');
        }
        if (!$riwayatId && !in_array($rawRiwayatId, [null, '', '0'], true)) {
            throw new DomainException('ID riwayat tidak valid.');
        }
        $this->validatePsuYear($tahun, 'Tahun penanganan');

        $tahapPenanganan = $this->input->post('tahap_penanganan') ?: 'realisasi';
        if (!in_array($tahapPenanganan, ['perencanaan', 'realisasi'], true)) {
            throw new DomainException('Tahap penanganan harus Perencanaan atau Realisasi.');
        }
        $isPerencanaan = $tahapPenanganan === 'perencanaan';
        $rawRelatedIds = $this->input->post('related_sarana_ids');
        $relatedIds = [];
        if ($rawRelatedIds !== null && $rawRelatedIds !== '') {
            $ids = is_array($rawRelatedIds) ? $rawRelatedIds : explode(',', $rawRelatedIds);
            foreach ($ids as $rawId) {
                $relatedId = $this->positivePsuId($rawId);
                if (!$relatedId || $relatedId === $saranaId || isset($relatedIds[$relatedId])) {
                    throw new DomainException('Aset pasangan harus berbeda, valid, dan dipilih satu kali.');
                }
                $relatedIds[$relatedId] = $relatedId;
            }
        }
        $isMultiAset = $this->psuFlag($this->input->post('is_multi_aset'), 'multi-aset');
        if ((bool)$isMultiAset !== (bool)$relatedIds) {
            throw new DomainException('Paket multi-aset wajib memiliki minimal satu aset pasangan.');
        }

        $lockedAssets = $this->PsuModel->lockSarana(array_merge([$saranaId], $relatedIds));
        $sarana = $lockedAssets[$saranaId] ?? null;
        if (!$sarana) {
            throw new DomainException('Data sarana induk tidak ditemukan.');
        }
        $isAdmin = $this->isAdmin();
        $currentUserId = $this->session->userdata('userid');
        $updateSaranaUtama = $this->psuFlag($this->input->post('update_sarana_utama'), 'perbarui sarana');
        if (!$currentUserId) {
            throw new DomainException('Sesi pengguna tidak valid.');
        }

        $historyPermission = $riwayatId ? 'is_update' : 'is_create';
        $this->requirePsuPermission($this->saranaMenu($sarana->jenis_sarana), $historyPermission);
        if (!$riwayatId && (int)$sarana->validasi !== 1) {
            throw new DomainException('Riwayat baru hanya dapat dicatat untuk sarana yang sudah divalidasi.');
        }
        foreach ($lockedAssets as $asset) {
            $this->requirePsuPermission($this->saranaMenu($asset->jenis_sarana), $historyPermission);
            if (($riwayatId || $updateSaranaUtama === 1) && !$this->canEditSarana($asset, $isAdmin)) {
                throw new DomainException('Anda tidak memiliki hak untuk mengubah data salah satu aset.');
            }
        }
        if (count($lockedAssets) !== 1 + count($relatedIds)) {
            throw new DomainException('Salah satu aset pasangan tidak ditemukan.');
        }
        $riwayat = $riwayatId ? $this->PsuModel->getRiwayatById($riwayatId, true) : null;
        if ($riwayatId && (!$riwayat || (int)$riwayat->sarana_id !== $saranaId)) {
            throw new DomainException('Riwayat yang dipilih tidak ditemukan pada sarana ini.');
        }

        $kondisiEksisting = $this->psuPostText('kondisi_eksisting');
        $jenisJalan       = $this->psuPostText('jenis_jalan');
        $ketebalan        = $this->psuPostText('ketebalan');
        $tipeSaluran      = $this->psuPostText('tipe_saluran');
        $jenisSaluran     = $this->psuPostText('jenis_saluran');

        if ($sarana->jenis_sarana == 'JALAN') {
            if (empty($jenisJalan)) {
                throw new DomainException('Jenis jalan wajib dipilih!');
            }
            if (empty($ketebalan)) {
                throw new DomainException('Ketebalan jalan wajib diisi!');
            }
        }
        $kondisi          = $this->psuPostText('kondisi') ?: 'Baik';
        $sumberDana       = $this->psuPostText('sumber_dana');
        if (empty($sumberDana) && !empty($sarana->sumber_dana)) {
            $sumberDana = $sarana->sumber_dana;
        }
        $cleanDana         = $this->psuAmount($this->psuPostText('jumlah_dana'));
        $keterangan        = $this->psuPostText('keterangan');
        $tanggalPenanganan = $this->psuDate($this->psuPostText('tanggal_penanganan'), 'Tanggal penanganan');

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
        $panjangPenanganan = $this->psuTreatmentLength($this->input->post('panjang_penanganan'), $sarana);
        $lebarPenanganan = $this->psuNumber($this->input->post('lebar_penanganan') ?: ($sarana->lebar_meter ?? 0), 'Lebar penanganan');
        $titikSegmen = $this->psuPostText('titik_segmen');

        $isSplitParsial = $this->psuFlag($this->input->post('is_split_parsial'), 'pemecahan ruas');
        $splitArah = (string)($this->input->post('split_arah') ?: 'pangkal');
        $splitStart = $this->psuNumber($this->input->post('split_start') ?: '0', 'Titik awal segmen');
        $splitSegmentIndex = (int)$this->input->post('split_segment_index');
        if (!in_array($splitArah, ['pangkal', 'ujung', 'tengah'], true) || $splitSegmentIndex < 0) {
            throw new DomainException('Posisi pemecahan ruas tidak valid.');
        }

        $kodePaket = $this->psuPostText('kode_paket');
        $namaPaket = $this->psuPostText('nama_paket');
        $alokasiDana = $this->psuAllocateBudget($cleanDana, $saranaId, $relatedIds);
        $danaUtama = $alokasiDana[$saranaId];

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
        $penyediaJasa      = $this->psuPostText('penyedia_jasa');
        $nomorKontrak      = $this->psuPostText('nomor_kontrak');
        $tanggalKontrak    = $this->psuDate($this->psuPostText('tanggal_kontrak'), 'Tanggal kontrak');
        $rawNilaiKontrak   = $this->psuPostText('nilai_kontrak');
        if (!$isPerencanaan && ($penyediaJasa === '' || $nomorKontrak === ''
            || $tanggalKontrak === null || $rawNilaiKontrak === '')) {
            throw new DomainException('Penyedia jasa, nomor SPK, tanggal kontrak, dan nilai kontrak wajib diisi untuk realisasi.');
        }
        $cleanNilaiKontrak = $isPerencanaan ? 0 : $this->psuAmount($rawNilaiKontrak);
        $rawWaktu = $this->psuPostText('waktu_pelaksanaan');
        $waktuPelaksanaan = $this->positivePsuId($rawWaktu);
        if (!$waktuPelaksanaan && !in_array($rawWaktu, ['', '0'], true)) {
            throw new DomainException('Waktu pelaksanaan harus berupa jumlah hari yang valid.');
        }
        $konsultanPengawas = $this->psuPostText('konsultan_pengawas');

        // Sinkronisasi Entitas Induk Paket (psu_paket)
        $existingPaket = $this->PsuModel->lockPaket($riwayat->paket_id ?? null, $riwayat->kode_paket ?? null);
        if ($existingPaket && $existingPaket->kode_paket !== $kodePaket) {
            $conflict = $this->PsuModel->lockPaket(null, $kodePaket);
            if ($conflict && (int)$conflict->id !== (int)$existingPaket->id) {
                throw new DomainException('Kode paket sudah digunakan pada paket lain.');
            }
        }
        $existingPaket = $existingPaket ?: $this->PsuModel->lockPaket(null, $kodePaket);
        if ($existingPaket && !$isAdmin && (string)$existingPaket->created_by !== (string)$currentUserId) {
            throw new DomainException('Anda tidak memiliki hak untuk mengubah paket tersebut.');
        }

        $previousMembers = [];
        $removedMembers = [];
        $removedAssets = [];
        if ($existingPaket) {
            foreach ($this->PsuModel->getPaketMembersForUpdate($existingPaket) as $member) {
                $memberId = (int)$member->sarana_id;
                $previousMembers[$memberId] = $previousMembers[$memberId] ?? $member;
                if ($memberId !== $saranaId && !isset($relatedIds[$memberId])) {
                    $removedMembers[] = $member;
                }
            }
            foreach ($previousMembers as $memberId => $member) {
                if (isset($lockedAssets[$memberId]) && !$this->canEditSarana($lockedAssets[$memberId], $isAdmin)) {
                    throw new DomainException('Mengubah paket yang sudah ada memerlukan izin Update pada asetnya.');
                }
            }
            if ($removedMembers && !isset($previousMembers[$saranaId])) {
                throw new DomainException('Kode paket sudah dipakai. Pilih seluruh aset yang terikat atau gunakan kode lain.');
            }
            if ($removedMembers) {
                $removedAssets = $this->PsuModel->lockSarana(array_unique(array_column($removedMembers, 'sarana_id')));
                foreach ($removedAssets as $removedAsset) {
                    if (!$this->canEditSarana($removedAsset, $isAdmin)) {
                        throw new DomainException('Anda tidak memiliki hak untuk melepas salah satu aset dari paket.');
                    }
                }
            }
        }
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
            'created_by'        => $existingPaket->created_by ?? $currentUserId
        ];

        if ($existingPaket) {
            if (!$this->db->where('id', $existingPaket->id)->update('psu_paket', $paketData)) {
                throw new RuntimeException('Gagal memperbarui paket.');
            }
            $finalPaketId = (int)$existingPaket->id;
        } else {
            if (!$this->db->insert('psu_paket', $paketData)) {
                throw new RuntimeException('Gagal membuat paket.');
            }
            $finalPaketId = (int)$this->db->insert_id();
        }

        if (!$riwayat) {
            $riwayat = $previousMembers[$saranaId] ?? null;
            $riwayatId = $riwayat->id ?? null;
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
            'user_id'            => $riwayat->user_id ?? $currentUserId
        ];

        // Upload foto riwayat jika ada
        $uploadedFotos = $this->doUploadFotos('riwayat');
        if (!empty($uploadedFotos)) {
            if ($riwayatId > 0) {
                $curR = $riwayat;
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
            $savedRiwayatId = $this->PsuModel->updateRiwayat($riwayatId, $riwayatData) ? $riwayatId : false;
        } else {
            $savedRiwayatId = $this->PsuModel->addRiwayat($riwayatData);
        }

        if (!$savedRiwayatId) {
            throw new RuntimeException('Gagal menyimpan riwayat utama.');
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
                $relSarana = $lockedAssets[$relId];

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

                $relPanjang = $this->psuTreatmentLength($rawRelatedPanjang[$relId] ?? null, $relSarana);
                $relLebar = $this->psuNumber($rawRelatedLebar[$relId] ?? $relSarana->lebar_meter ?? 0, 'Lebar penanganan aset pasangan');

                $relSegmen  = !empty($rawRelatedSegmen[$relId]) ? trim($rawRelatedSegmen[$relId]) : null;

                $siblingIds = array_values(array_diff(array_merge([$saranaId], $relatedIds), [$relId]));

                $existingRiwayat = $previousMembers[$relId] ?? null;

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
                    'jumlah_dana'        => $alokasiDana[$relId],
                    'kode_paket'         => $kodePaket,
                    'nama_paket'         => $namaPaket,
                    'total_dana_paket'   => $cleanDana,
                    'is_multi_aset'      => 1,
                    'related_sarana_id'  => implode(',', $siblingIds),
                    'keterangan'         => $keterangan ?: ("Diusulkan 1 paket bersama " . $sarana->nama_sarana),
                    'user_id'            => $currentUserId
                ];

                if ($existingRiwayat) {
                    $relRiwayatData['user_id'] = $existingRiwayat->user_id;
                    $saved = $this->PsuModel->updateRiwayat($existingRiwayat->id, $relRiwayatData);
                } else {
                    $saved = $this->PsuModel->addRiwayat($relRiwayatData);
                }
                if (!$saved) {
                    throw new RuntimeException('Gagal menyimpan riwayat aset pasangan.');
                }

                if ($updateSaranaUtama === 1) {
                    $updateRel = [
                        'paket_id'           => $finalPaketId,
                        'status_asset'       => $isPerencanaan ? ($relSarana->status_asset ?: 'Rencana') : $statusAsset,
                        'is_perencanaan'     => (int)$isPerencanaan,
                        'jumlah_dana'        => $alokasiDana[$relId],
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
                            if ($relSarana->jenis_sarana === 'JALAN') {
                                $updateRel['luas_m2'] = round((float)$relSarana->panjang_meter * $relLebar, 2);
                            }
                        }

                        // Cek pemecahan ruas otomatis untuk aset pasangan (Auto-Split Polyline Multi-Aset)
                        $relIsSplit = $this->psuFlag($rawRelatedIsSplit[$relId] ?? null, 'pemecahan ruas pasangan');
                        $relSplitArah = isset($rawRelatedSplitArah[$relId]) ? trim($rawRelatedSplitArah[$relId]) : 'pangkal';
                        $relSplitStart = $this->psuNumber($rawRelatedSplitStart[$relId] ?? 0, 'Titik awal segmen aset pasangan');
                        if (!in_array($relSplitArah, ['pangkal', 'ujung', 'tengah'], true)) {
                            throw new DomainException('Posisi pemecahan ruas pasangan tidak valid.');
                        }
                        $relIsPartial = ($relPanjang > 0 && $relPanjang < (double)$relSarana->panjang_meter);

                        if ($relIsSplit === 1 && $relIsPartial) {
                            $relRawCoords = json_decode($relSarana->koordinat_polyline, true);
                            if (!PsuModel::psuPolylineType($relRawCoords)) {
                                throw new DomainException('Garis salah satu aset pasangan tidak valid untuk pemecahan.');
                            }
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
                                                'komersil_id'        => $relSarana->komersil_id,
                                                'klasifikasi_saluran' => $relSarana->klasifikasi_saluran,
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
                                                'validasi'           => (int)$relSarana->validasi,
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
                                                'komersil_id'        => $relSarana->komersil_id,
                                                'klasifikasi_saluran' => $relSarana->klasifikasi_saluran,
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
                                                'validasi'           => (int)$relSarana->validasi,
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
                                            'komersil_id'        => $relSarana->komersil_id,
                                            'klasifikasi_saluran' => $relSarana->klasifikasi_saluran,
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
                                            'validasi'           => (int)$relSarana->validasi,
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
                    if (!$this->PsuModel->updateSarana($relId, $updateRel)) {
                        throw new RuntimeException('Gagal memperbarui sarana pasangan.');
                    }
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
                    'status_asset'       => $sarana->status_asset ?: 'Rencana',
                    'is_perencanaan'     => 1,
                    'panjang_penanganan' => $panjangPenanganan,
                    'lebar_penanganan'   => $lebarPenanganan,
                    'kode_paket'         => !empty($kodePaket) ? $kodePaket : $sarana->kode_paket,
                    'nama_paket'         => !empty($namaPaket) ? $namaPaket : $sarana->nama_paket,
                    'sumber_dana'        => $sumberDana ?: $sarana->sumber_dana,
                    'jumlah_dana'        => $danaUtama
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
                    'is_perencanaan'    => 0,
                    'kode_paket'        => !empty($kodePaket) ? $kodePaket : $sarana->kode_paket,
                    'nama_paket'        => !empty($namaPaket) ? $namaPaket : $sarana->nama_paket,
                    'jumlah_dana'       => $danaUtama > 0 ? $danaUtama : $sarana->jumlah_dana
                ];
                if ($sarana->jenis_sarana === 'JALAN') {
                    $updateSarana['luas_m2'] = round((float)$sarana->panjang_meter * $updateSarana['lebar_meter'], 2);
                }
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
                $isPartialRealization = ($panjangPenanganan > 0 && $panjangPenanganan < (double)$sarana->panjang_meter);
                $splitExecuted = false;
                $newSisaId = null;
                $lenTertangani = $panjangPenanganan;
                $lenSisa = 0;

                if ($isSplitParsial === 1 && $isPartialRealization) {
                    $rawPoly = json_decode($sarana->koordinat_polyline, true);
                    if (!PsuModel::psuPolylineType($rawPoly)) {
                        throw new DomainException('Garis ruas utama tidak valid untuk pemecahan.');
                    }
                    $isMultiSegment = (is_array($rawPoly) && count($rawPoly) > 0 && is_array($rawPoly[0]) && isset($rawPoly[0][0]) && is_array($rawPoly[0][0]));

                    if ($isMultiSegment) {
                        $allSegments = $rawPoly;
                        if ($splitSegmentIndex >= count($allSegments)) {
                            throw new DomainException('Segmen yang dipilih tidak ditemukan pada ruas utama.');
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
                                        'komersil_id'        => $sarana->komersil_id,
                                        'klasifikasi_saluran' => $sarana->klasifikasi_saluran,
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
                                        'validasi'           => (int)$sarana->validasi,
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
                                        'komersil_id'        => $sarana->komersil_id,
                                        'klasifikasi_saluran' => $sarana->klasifikasi_saluran,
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
                                        'validasi'           => (int)$sarana->validasi,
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
                                        'komersil_id'        => $sarana->komersil_id,
                                        'klasifikasi_saluran' => $sarana->klasifikasi_saluran,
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
                                        'validasi'           => (int)$sarana->validasi,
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
            if (!$this->PsuModel->updateSarana($saranaId, $updateSarana)) {
                throw new RuntimeException('Gagal memperbarui sarana utama.');
            }
        }

        if ($existingPaket && $updateSaranaUtama !== 1
            && ($existingPaket->kode_paket !== $kodePaket || $existingPaket->nama_paket !== $namaPaket)) {
            $packageLabel = ['paket_id' => $finalPaketId, 'kode_paket' => $kodePaket, 'nama_paket' => $namaPaket];
            foreach ($lockedAssets as $asset) {
                if ($this->saranaUsesPaket($asset, $existingPaket)
                    && !$this->PsuModel->updateSarana($asset->id, $packageLabel)) {
                    throw new RuntimeException('Gagal menyelaraskan kode dan nama paket pada sarana.');
                }
            }
        }

        foreach ($removedMembers as $removedMember) {
            if (!$this->PsuModel->deleteRiwayat($removedMember->id)) {
                throw new RuntimeException('Gagal melepas anggota lama dari paket.');
            }
        }
        foreach ($removedAssets as $removedAsset) {
            $this->syncSaranaAfterLeavingPaket($removedAsset, $existingPaket);
        }

        $successMsg = $isPerencanaan 
            ? 'Rencana penanganan berhasil disimpan.'
            : 'Realisasi penanganan berhasil disimpan.';
        if ($updateSaranaUtama === 1) {
            $successMsg .= ' Data sarana telah diperbarui.';
        }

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

    private function saranaUsesPaket($sarana, $paket) {
        return $sarana->paket_id
            ? (int)$sarana->paket_id === (int)$paket->id
            : $sarana->kode_paket === $paket->kode_paket;
    }

    private function syncSaranaAfterLeavingPaket($sarana, $paket) {
        if (!$this->saranaUsesPaket($sarana, $paket)) {
            return;
        }

        $latest = $this->PsuModel->getCurrentPaketForSarana($sarana->id);
        $isPlanning = ($latest->current_tahap ?? null) === 'perencanaan';
        $data = [
            'paket_id' => $latest->current_paket_id ?? null,
            'kode_paket' => $latest->current_kode_paket ?? null,
            'nama_paket' => $latest->current_nama_paket ?? null,
            'is_perencanaan' => (int)$isPlanning,
            'panjang_penanganan' => $isPlanning ? $latest->panjang_penanganan : null,
            'lebar_penanganan' => $isPlanning ? $latest->lebar_penanganan : null,
            'jumlah_dana' => $latest->jumlah_dana ?? 0,
            'sumber_dana' => $latest->sumber_dana ?? ''
        ];
        if (!$isPlanning && $sarana->status_asset === 'Perencanaan') {
            $data['status_asset'] = self::determineStatusAsset($data['sumber_dana']);
        }
        if (!$this->PsuModel->updateSarana($sarana->id, $data)) {
            throw new RuntimeException('Gagal memperbarui hubungan paket pada sarana.');
        }
    }

    private function syncPaketAfterRemovingHistory($paket) {
        $members = $this->PsuModel->getPaketMembersForUpdate($paket);
        if (!$members) {
            if (!$this->db->where('id', $paket->id)->delete('psu_paket')) {
                throw new RuntimeException('Gagal menghapus paket yang sudah kosong.');
            }
            return;
        }

        $memberIds = array_unique(array_map('intval', array_column($members, 'sarana_id')));
        $isMulti = count($memberIds) > 1;
        if (!$this->db->where('id', $paket->id)->update('psu_paket', ['is_multi_aset' => (int)$isMulti])) {
            throw new RuntimeException('Gagal memperbarui paket setelah riwayat dihapus.');
        }
        foreach ($members as $member) {
            $siblings = array_diff($memberIds, [(int)$member->sarana_id]);
            $data = [
                'is_multi_aset' => (int)$isMulti,
                'related_sarana_id' => $siblings ? implode(',', $siblings) : null,
                'total_dana_paket' => $isMulti ? $paket->pagu_anggaran : 0
            ];
            if (!$this->PsuModel->updateRiwayat($member->id, $data)) {
                throw new RuntimeException('Gagal memperbarui relasi anggota paket.');
            }
        }
    }

    /**
     * Menghapus riwayat penanganan
     */
    public function hapus_riwayat($id = null) {
        $this->runPsuWrite(function () use ($id) {
            $id = $this->positivePsuId($id);
            $riwayat = $id ? $this->PsuModel->getRiwayatById($id) : null;
            if (!$riwayat) {
                throw new DomainException('Data riwayat tidak ditemukan.');
            }
            $saranaId = (int)$riwayat->sarana_id;
            $sarana = $this->PsuModel->lockSarana([$saranaId])[$saranaId] ?? null;
            $riwayat = $this->PsuModel->getRiwayatById($id, true);
            if (!$sarana || !$riwayat || (int)$riwayat->sarana_id !== $saranaId) {
                throw new DomainException('Data riwayat tidak ditemukan pada sarana ini.');
            }
            if (!$this->canEditSarana($sarana, $this->isAdmin())) {
                throw new DomainException('Anda tidak memiliki hak untuk menghapus riwayat ini.');
            }
            $paket = $this->PsuModel->lockPaket($riwayat->paket_id, $riwayat->kode_paket);
            if (!$this->PsuModel->deleteRiwayat($id)) {
                throw new RuntimeException('Gagal menghapus riwayat.');
            }

            if ($paket) {
                $this->syncSaranaAfterLeavingPaket($sarana, $paket);
                $this->syncPaketAfterRemovingHistory($paket);
            } elseif (((int)$sarana->is_perencanaan === 1 || $sarana->status_asset === 'Perencanaan')
                && !$this->PsuModel->getLatestRiwayatPerencanaan($saranaId)) {
                $data = ['is_perencanaan' => 0, 'panjang_penanganan' => null, 'lebar_penanganan' => null];
                if ($sarana->status_asset === 'Perencanaan') {
                    $data['status_asset'] = self::determineStatusAsset($sarana->sumber_dana);
                }
                if (!$this->PsuModel->updateSarana($saranaId, $data)) {
                    throw new RuntimeException('Gagal menyelaraskan status sarana setelah riwayat dihapus.');
                }
            }
            $this->psuResult(true, 'Riwayat penanganan berhasil dihapus.');
        });
    }
}
