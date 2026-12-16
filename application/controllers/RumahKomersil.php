<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RumahKomersil extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('rumahKomersilModel');
        $this->config->load('komersil_dokumen');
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
		$this->load->view('admin/rumahKomersil',$data);
		$this->load->view('_partials/footer');

	}

    public function rekapDesa()
    {
        $idKec = $this->uri->segment(3);
        $idDesa = $this->uri->segment(4);
        $wilayah = $this->rumahKomersilModel->getWilayahDesa($idKec, $idDesa);

        if (!$wilayah) {
            show_404();
        }

        $userId = $this->session->userdata('userid');
        $data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['filterKec'] = $idKec;
        $data['filterDesa'] = $idDesa;
        $data['detailWilayah'] = $wilayah;

        $this->load->view('_partials/header');
        $this->load->view('_partials/navbar', $data);
        $this->load->view('_partials/sidebar', $data);
        $this->load->view('admin/rumahKomersil', $data);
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
		$this->load->view('admin/rumahKomersilRekap',$data);
		$this->load->view('_partials/footer');

	}

    public function edit()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $id = $this->uri->segment(3);
         $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['rumah'] = $this->rumahKomersilModel->getRumahKomersilId($id)->result();
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahKomersilEdit',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataRumahKomersil()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahKomersilModel->getDataRumahKomersil($postData);
        if (!$this->session->userdata('isLogin')) {
            $columns = [
                'nama_perumahan', 'alamat', 'nama_develover', 'tahun_dibangaun', 'luas_lahan', 'jumlah_kavling_keseluruhan',
                'jumlah_rumah_keseluruhan', 'type36', 'type45', 'type54', 'type48', 'type38',
                'jumlah_jiwa', 'ibadah', 'tk_paud', 'sd', 'smp', 'smu',
                'sekolah_lain', 'pos_kamling', 'posyandu', 'fasos_lain', 'taman', 'sanggar',
                'balai_gedung', 'lap_olah_raga', 'fasum_lain', 'toko', 'ruko', 'pergudangan',
                'sumur_gali', 'sumur_bor', 'pdam', 'airlainya', 'limbah_septiktenk', 'limbah_ipal',
                'limbah_lainnya', 'bak_sampah', 'tps3', 'sampah_lain', 'aspal', 'beton',
                'paving_blok', 'tanah', 'drainase_beton', 'drainase_alami', 'wilayah_tergenang', 'id',
            ];
            $public = array_fill_keys($columns, null);
            $response['aaData'] = array_map(static function ($row) use ($public) {
                return array_intersect_key((array)$row, $public) + $public;
            }, $response['aaData']);
        }
        echo json_encode($response);	
	}
    public function getDataRumahKomersilRekap()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahKomersilModel->getDataRumahKomersilRekap($postData);
        echo json_encode($response);	
	}

    public function getrumahkomersilid()
	{
		$id = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
         $data['menus'] = $this->menuModel->getMenuByUser($userId);
        $data['rumah'] = $this->rumahKomersilModel->getRumahKomersilId($id)->result();

        if($data['rumah']!=null) {
            $psuJalanRows = $this->db->select('kondisi_eksisting, panjang_meter')
                                     ->from('psu_sarana')
                                     ->where('komersil_id', (int)$id)
                                     ->where('komersil_id IS NOT NULL')
                                     ->where('jenis_sarana', 'JALAN')
                                     ->get()
                                     ->result();
            if (!empty($psuJalanRows)) {
                $sumAspal = 0; $sumBeton = 0; $sumPaving = 0;
                foreach ($psuJalanRows as $pj) {
                    $ke = strtolower((string)($pj->kondisi_eksisting ?? ''));
                    $len = (float)($pj->panjang_meter ?? 0);
                    if (strpos($ke, 'aspal') !== false) $sumAspal += $len;
                    elseif (strpos($ke, 'beton') !== false) $sumBeton += $len;
                    elseif (strpos($ke, 'paving') !== false) $sumPaving += $len;
                }
                $data['rumah'][0]->aspal = round($sumAspal);
                $data['rumah'][0]->beton = round($sumBeton);
                $data['rumah'][0]->paving_blok = round($sumPaving);
            }

            $psuDrainaseRows = $this->db->select('panjang_meter')
                                        ->from('psu_sarana')
                                        ->where('komersil_id', (int)$id)
                                        ->where('komersil_id IS NOT NULL')
                                        ->where('jenis_sarana', 'DRAINASE')
                                        ->where('kondisi_eksisting', 'Terbangun')
                                        ->where('jenis_saluran IS NOT NULL')
                                        ->where("jenis_saluran != ''")
                                        ->get()
                                        ->result();
            if (!empty($psuDrainaseRows)) {
                $sumDrainBeton = 0;
                foreach ($psuDrainaseRows as $pd) {
                    $sumDrainBeton += (float)($pd->panjang_meter ?? 0);
                }
                $data['rumah'][0]->drainase_beton = round($sumDrainBeton);
            }

            $psuDrainaseAlamiRows = $this->db->select('panjang_meter')
                                             ->from('psu_sarana')
                                             ->where('komersil_id', (int)$id)
                                             ->where('komersil_id IS NOT NULL')
                                             ->where('jenis_sarana', 'DRAINASE')
                                             ->where('kondisi_eksisting', 'Saluran tanah')
                                             ->where('jenis_saluran IS NOT NULL')
                                             ->where("jenis_saluran != ''")
                                             ->get()
                                             ->result();
            if (!empty($psuDrainaseAlamiRows)) {
                $sumDrainAlami = 0;
                foreach ($psuDrainaseAlamiRows as $pda) {
                    $sumDrainAlami += (float)($pda->panjang_meter ?? 0);
                }
                $data['rumah'][0]->drainase_alami = round($sumDrainAlami);
            }

            $psuTanahRows = $this->db->select('panjang_meter')
                                     ->from('psu_sarana')
                                     ->where('komersil_id', (int)$id)
                                     ->where('komersil_id IS NOT NULL')
                                     ->where('jenis_sarana', 'JALAN')
                                     ->where('kondisi_eksisting', 'Belum ada jalan / tanah')
                                     ->where('jenis_jalan', 'Tanah')
                                     ->get()
                                     ->result();
            if (!empty($psuTanahRows)) {
                $sumTanah = 0;
                foreach ($psuTanahRows as $pt) {
                    $sumTanah += (float)($pt->panjang_meter ?? 0);
                }
                $data['rumah'][0]->tanah = round($sumTanah);
            }

            $data['psu_sarana_list'] = $this->db->select('id, jenis_sarana, nama_sarana, panjang_meter, kondisi_eksisting, jenis_jalan, jenis_saluran, tipe_saluran, kondisi, status_asset, koordinat_polyline')
                                                ->from('psu_sarana')
                                                ->where('komersil_id', (int)$id)
                                                ->where('koordinat_polyline IS NOT NULL')
                                                ->where("koordinat_polyline != ''")
                                                ->get()
                                                ->result();
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/rumahKomersilDetail',$data);
            $this->load->view('_partials/footer');
    
        } else {

            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/notfound',$data);
            $this->load->view('_partials/footer');
    
        }

	}


    private function dataFasilitasKesehatan()
    {
        $data = [];
        foreach (['posyandu', 'klinik'] as $field) {
            $jumlah = $this->input->post($field);
            if ($jumlah !== null) {
                if (!is_string($jumlah) || ($jumlah !== '' && (!ctype_digit($jumlah) || $jumlah > 2147483647))) {
                    return null;
                }
                $data[$field] = (int) $jumlah;
            }

            $luas = $this->input->post('luas_' . $field);
            if ($luas !== null) {
                if (!is_string($luas) || ($luas !== '' && !preg_match('/\A(?:[0-9]{1,10}(?:\.[0-9]{1,2})?|\.[0-9]{1,2})\z/', $luas))) {
                    return null;
                }
                $data['luas_' . $field] = $luas === '' ? null : $luas;
            }
        }

        return $data;
    }

    private function dataKondisiFasos()
    {
        $data = [];
        $kolomKeterangan = [
            'posyanduket' => 'posyandu_ket',
            'balaiket' => 'balai_gedung_ket',
            'poskamlingket' => 'pos_kamling_ket',
            'sanggarket' => 'sanggar_ket',
        ];
        foreach ($kolomKeterangan as $field => $column) {
            $keterangan = $this->input->post($field);
            if ($keterangan === null) {
                continue;
            }
            if (!is_string($keterangan) || !preg_match('/\A.{0,111}\z/su', $keterangan)) {
                return null;
            }
            $data[$column] = $keterangan;
        }

        $kondisi = $this->input->post('kondisi_fasos');
        if ($kondisi === null) {
            return $data;
        }
        $fasilitas = ['masjid', 'musholla', 'gareja', 'paud', 'tk', 'sd', 'smu', 'tpa', 'mda', 'smp', 'sekolah_lain', 'klinik'];
        if (!is_array($kondisi) || array_diff(array_keys($kondisi), $fasilitas)) {
            return null;
        }
        foreach ($kondisi as $keterangan) {
            if (!is_string($keterangan) || !preg_match('/\A.{0,111}\z/su', $keterangan)) {
                return null;
            }
        }
        if ($kondisi) {
            $data['kondisi_fasos'] = json_encode($kondisi);
        }

        return $data;
    }

    private function dataPrasaranaTambahan()
    {
        $data = [];
        $kolomJumlah = [
            'hidrant_apar' => 'hidrant_apar_kondisi',
            'proteksi_hydrant_jumlah' => 'proteksi_hydrant_kondisi',
            'proteksi_apar_jumlah' => 'proteksi_apar_kondisi',
            'proteksi_siamese_jumlah' => 'proteksi_siamese_kondisi',
            'lampu_jalan' => 'lampu_jalan_kondisi',
            'lampu_pln_jumlah' => 'lampu_pln_kondisi',
            'lampu_solar_cell_jumlah' => 'lampu_solar_cell_kondisi',
            'taman_ekologis_jumlah' => 'taman_ekologis_kondisi',
            'taman_bermain_jumlah' => 'taman_bermain_kondisi',
            'lap_olahraga_jumlah' => 'lap_olahraga_kondisi',
            'lap_multifungsi_jumlah' => 'lap_multifungsi_kondisi',
        ];
        foreach ($kolomJumlah as $kolom => $kolomKondisi) {
            $jumlah = $this->input->post($kolom);
            if ($jumlah !== null) {
                if (!is_string($jumlah) || ($jumlah !== '' && (!ctype_digit($jumlah) || $jumlah > 2147483647))) {
                    return null;
                }
                $data[$kolom] = (int) $jumlah;
            }

            $kondisi = $this->input->post($kolomKondisi);
            if ($kondisi !== null) {
                if (!is_string($kondisi) || !preg_match('/\A.{0,111}\z/su', $kondisi)) {
                    return null;
                }
                $data[$kolomKondisi] = $kondisi === '' ? null : $kondisi;
            }
        }

        $kolomLuasPrasarana = [
            'taman_ekologis_luas', 'taman_bermain_luas', 'lap_olahraga_luas', 'lap_multifungsi_luas',
            'aspal_luas', 'beton_luas', 'paving_blok_luas', 'tanah_luas',
            'drainase_beton_luas', 'drainase_alami_luas', 'wilayah_tergenang_luas',
            'luas_masjid', 'luas_musholla', 'luas_gareja', 'luas_paud', 'luas_tk', 'luas_sd', 'luas_smu', 'luas_tpa',
            'luas_mda', 'luas_smp', 'luas_sekolah_lain', 'luas_balai', 'luas_poskamling', 'luas_sanggar',
            'luas_taman', 'luas_lapangan', 'luas_fasumlain',
        ];
        foreach ($kolomLuasPrasarana as $kolomLuas) {
            $luas = $this->input->post($kolomLuas);
            if ($luas !== null) {
                if (!is_string($luas) || ($luas !== '' && !preg_match('/\A(?:[0-9]{1,10}(?:\.[0-9]{1,2})?|\.[0-9]{1,2})\z/', $luas))) {
                    return null;
                }
                $data[$kolomLuas] = $luas === '' ? null : $luas;
            }
        }

        return $data;
    }

    private function dataSatuanPrasarana()
    {
        $satuan = [];
        $jenis = [
            'sumur_gali', 'sumur_bor', 'pdam', 'airlainya', 'sungai', 'danau',
            'limbah_septiktenk', 'limbah_ipal', 'limbah_lainnya', 'bak_sampah', 'tps3', 'sampah_lain',
        ];
        foreach ($jenis as $field) {
            $nilai = $this->input->post($field . '_satuan');
            if ($nilai === null) {
                continue;
            }
            if (!is_string($nilai) || !preg_match('/\A.{0,111}\z/su', $nilai)) {
                return null;
            }
            $satuan[$field] = trim($nilai);
        }

        return $satuan ? ['satuan_prasarana' => json_encode($satuan)] : [];
    }

    private function dataPerizinan()
    {
        $fields = ['status_serah_terima_psu' => ['idStatusSerahTerimaPsu', 50]];
        foreach ($this->config->item('komersil_perizinan') as $key => $labelDanInput) {
            $suffix = $labelDanInput[1];
            $fields['tgl_' . $key] = ['idTgl' . $suffix, 10];
            $fields['no_' . $key] = ['idNo' . $suffix, 255];
        }

        $data = [];
        foreach ($fields as $kolom => [$input, $max]) {
            $nilai = $this->input->post($input);
            if ($nilai === null) {
                continue;
            }
            if (!is_string($nilai) || !preg_match('/\A.{0,' . $max . '}\z/su', $nilai)) {
                return null;
            }
            $nilai = trim($nilai);
            if ($nilai !== '' && strpos($kolom, 'tgl_') === 0) {
                if (!preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $nilai, $bagian)
                    || (int) $bagian[1] < 1000 || !checkdate((int) $bagian[2], (int) $bagian[3], (int) $bagian[1])) {
                    return null;
                }
            }
            $data[$kolom] = $nilai === '' ? null : $nilai;
        }
        return $data;
    }

    private function kolomDokumen()
    {
        $fields = [];
        foreach ($this->config->item('komersil_perizinan') as $key => $labelDanInput) {
            $fields['idFile' . $labelDanInput[1]] = 'file_' . $key;
        }
        foreach ($this->config->item('komersil_dokumen') as $key => $label) {
            $fields[$key] = $key;
        }
        return $fields;
    }

    private function direktoriDokumen()
    {
        $konfigurasi = $this->config->item('komersil_direktori_dokumen');
        return $konfigurasi ? rtrim($konfigurasi, '/\\') . DIRECTORY_SEPARATOR : APPPATH . 'storage/komersil/';
    }

    private function siapkanDirektoriDokumen()
    {
        $path = $this->direktoriDokumen();
        $default = APPPATH . 'storage/komersil/';
        $petunjuk = $path === $default ? 'application/storage/komersil/' : 'PERKIM_KOMERSIL_DOCUMENT_DIR';
        if ($path !== $default && preg_match('~^(?:/|[a-z]:[/\\\\])~i', $path) !== 1) {
            throw new RuntimeException('PERKIM_KOMERSIL_DOCUMENT_DIR harus berisi jalur absolut.');
        }

        // Check the nearest existing directory so a configured path cannot create public storage.
        $induk = rtrim($path, '/\\');
        while (!file_exists($induk) && dirname($induk) !== $induk) {
            $induk = dirname($induk);
        }
        $lokasi = realpath($induk);
        if ($lokasi !== false && !$this->direktoriDokumenPrivat($lokasi, $path)) {
            throw new RuntimeException('Folder dokumen harus berada di penyimpanan privat.');
        }

        if (!is_dir($path) && !@mkdir($path, 0750, true) && !is_dir($path)) {
            log_message('error', 'Tidak dapat membuat folder dokumen Rumah Komersil di ' . $path);
            throw new RuntimeException('Folder dokumen belum tersedia. Buat ' . $petunjuk . ' dan beri izin tulis untuk proses PHP.');
        }
        $lokasi = realpath($path);
        if ($lokasi === false || !$this->direktoriDokumenPrivat($lokasi, $path) || !is_writable($lokasi)) {
            log_message('error', 'Folder dokumen Rumah Komersil tidak dapat ditulisi: ' . $path);
            throw new RuntimeException('Folder dokumen belum dapat ditulisi. Periksa izin proses PHP untuk ' . $petunjuk . '.');
        }
        return $lokasi . DIRECTORY_SEPARATOR;
    }

    private function direktoriDokumenPrivat($lokasi, $path)
    {
        $webRoot = rtrim(realpath(FCPATH) ?: FCPATH, '/\\') . DIRECTORY_SEPARATOR;
        $lokasi .= DIRECTORY_SEPARATOR;
        if (strpos($lokasi, $webRoot) !== 0) {
            return true;
        }

        $appRoot = rtrim(realpath(APPPATH) ?: APPPATH, '/\\') . DIRECTORY_SEPARATOR;
        return $path === APPPATH . 'storage/komersil/' && strpos($lokasi, $appRoot) === 0;
    }

    private function lokasiDokumenTersimpan($nama)
    {
        if (!preg_match('/\A[a-f0-9]{32}\.(?:pdf|jpe?g|png|webp)\z/i', $nama)) {
            return null;
        }
        foreach (array_unique([$this->direktoriDokumen(), APPPATH . 'storage/komersil/']) as $path) {
            $lokasi = realpath($path);
            if ($lokasi !== false && $this->direktoriDokumenPrivat($lokasi, $path) && is_file($lokasi . DIRECTORY_SEPARATOR . $nama)) {
                return $lokasi . DIRECTORY_SEPARATOR . $nama;
            }
        }
        return null;
    }

    private function uploadBerkasKomersil(array &$uploads)
    {
        $foto = [];
        for ($i = 1; $i <= 8; $i++) {
            $foto['foto' . $i] = 'foto' . $i;
        }
        $dokumen = $this->kolomDokumen();
        $this->load->library('upload');
        $data = [];
        $pathDokumen = null;
        foreach ($foto + $dokumen as $input => $kolom) {
            $error = $_FILES[$input]['error'] ?? UPLOAD_ERR_NO_FILE;
            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($error !== UPLOAD_ERR_OK) {
                throw new RuntimeException($input . '. Unggahan tidak lengkap atau melebihi batas ukuran server.');
            }

            $isDocument = isset($dokumen[$input]);
            if ($isDocument && $pathDokumen === null) {
                $pathDokumen = $this->siapkanDirektoriDokumen();
            }
            $path = $isDocument ? $pathDokumen : FCPATH . 'apigis/images/';
            $this->upload->initialize([
                'upload_path' => $path,
                'allowed_types' => $isDocument ? 'pdf|jpg|jpeg|png|webp' : 'jpg|jpeg|png|webp',
                'encrypt_name' => true,
                'max_size' => 5120,
            ]);
            if (!$this->upload->do_upload($input)) {
                throw new RuntimeException($input . '. ' . $this->upload->display_errors('', ''));
            }

            $data[$kolom] = $this->upload->data('file_name');
            $uploads[$kolom] = $path . $data[$kolom];
        }
        return $data;
    }

    public function unduhDokumen($id = '', $kolom = '', $mode = '')
    {
        if (!cekAkses(15, 'is_update') || !ctype_digit((string) $id) || !in_array($kolom, $this->kolomDokumen(), true)) {
            show_404();
        }

        $rumah = $this->db->select($kolom)->where('id', $id)->get('komersil')->row();
        $nama = $rumah->$kolom ?? '';
        $path = $this->lokasiDokumenTersimpan($nama);
        if ($path === null) {
            show_404();
        }
        if ($mode === 'lihat') {
            $mime = [
                'pdf' => 'application/pdf',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
            ];
            $isi = file_get_contents($path);
            if ($isi === false) {
                show_404();
            }
            $this->output->parse_exec_vars = false;
            return $this->output
                ->set_header('Content-Type: ' . $mime[strtolower(pathinfo($nama, PATHINFO_EXTENSION))])
                ->set_header('Content-Disposition: inline; filename="' . $nama . '"')
                ->set_header('Cache-Control: private, no-store')
                ->set_header('X-Content-Type-Options: nosniff')
                ->set_output($isi);
        }
        $this->load->helper('download');
        force_download($path, null, true);
    }

    public function updateRumahKomersil()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $id = $this->input->post('idData');

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak ditemukan.'
            ]);
            return;
        }

        $fasilitasKesehatan = $this->dataFasilitasKesehatan();
        if ($fasilitasKesehatan === null) {
            echo json_encode(['success' => false, 'message' => 'Data fasilitas kesehatan tidak valid.']);
            return;
        }
        $kondisiFasos = $this->dataKondisiFasos();
        if ($kondisiFasos === null) {
            echo json_encode(['success' => false, 'message' => 'Keterangan FASOS maksimal 111 karakter.']);
            return;
        }
        $prasaranaTambahan = $this->dataPrasaranaTambahan();
        if ($prasaranaTambahan === null) {
            echo json_encode(['success' => false, 'message' => 'Jumlah, luas, atau kondisi prasarana tidak valid.']);
            return;
        }
        $satuanPrasarana = $this->dataSatuanPrasarana();
        if ($satuanPrasarana === null) {
            echo json_encode(['success' => false, 'message' => 'Kondisi atau keterangan prasarana maksimal 111 karakter.']);
            return;
        }
        $perizinan = $this->dataPerizinan();
        if ($perizinan === null) {
            echo json_encode(['success' => false, 'message' => 'Tanggal, nomor, atau status perizinan tidak valid.']);
            return;
        }

        $data = [
            'kategori' =>'rumah komersil',
            'user_id' => $this->session->userdata('userid'),
            'verifikator_id' => $this->session->userdata('userid'),
            'verif' => 1,
            'date_create'  =>date("Y-m-d h:i"),
            'dusun'=> $this->input->post('dusun'),
            'nama_perumahan'=> $this->input->post('idNamaPerumahan'),
            'nama_develover'=> $this->input->post('idDeveloper'),
            'tahun_dibangaun'=> $this->input->post('idTahun'),
            'alamat'=> $this->input->post('idAlamat'),
            'id_kec'=> $this->input->post('idKec'),
            'id_desa'=> $this->input->post('idDesa'),
            'lat'=> $this->input->post('lat'),
            'longi'=> $this->input->post('lng'),
            'delineasi'=> $this->input->post('koordinat_polygon') ?: null,
            'status_serah_terima'=> $this->input->post('idSerahTerima'),
            'luas_lahan'=> $this->input->post('idLuasLahan'),
            'jumlah_kavling_keseluruhan'=> $this->input->post('idJumlahKavling'),
            'jumlah_rumah_keseluruhan'=> $this->input->post('idJumlahRumah'),
            'type36'=> $this->input->post('type36'),
            'type45'=> $this->input->post('type45'),
            'type54'=> $this->input->post('type54'),
            'type48'=> $this->input->post('type48'),
            'type38'=> $this->input->post('type38'), 
            'type_lain'=> $this->input->post('typelain'),
            'jumlah_jiwa'=> $this->input->post('idJumlahJiwa'),
            'taman'=> $this->input->post('taman'),
            'taman_kondisi'=> $this->input->post('tamanket'),
            'masjid'=>  $this->input->post('masjid'),
            'sanggar'=> $this->input->post('sanggar'),
            'mushalla'=> $this->input->post('musholla'),
            'balai_gedung'=> $this->input->post('balai'),
            'gareja'=> $this->input->post('gareja'),
            'lap_olah_raga'=> $this->input->post('lapangan'),
            'lap_olah_raga_ket'=> $this->input->post('lapanganket'),
            'ruko'=> $this->input->post('ruko'),
            'ruko_ket'=> $this->input->post('rukoket'),
            'toko'=> $this->input->post('toko'),
            'toko_ket'=> $this->input->post('tokoket'),
            'paud'=> $this->input->post('paud'),
            'tpa'=> $this->input->post('tpa'),
            'pos_kamling'=> $this->input->post('poskamling'),
            'tk'=> $this->input->post('tk'),
            'mda'=> $this->input->post('mda'),
            'sd'=> $this->input->post('sd'),
            'smp'=> $this->input->post('smp'),
            'fasum_lain'=> $this->input->post('fasumlain'),
            'fasum_lain_ket'=> $this->input->post('fasumlainket'),
            'smu'=> $this->input->post('smu'),
            'sekolah_lain'=> $this->input->post('sekolah_lain'),
            'sumur_gali'=> $this->input->post('sumur_gali'),
            'aspal'=> $this->input->post('aspal'),
            'aspal_kondisi'=> $this->input->post('aspalkondisi'),
            'sumur_bor'=> $this->input->post('sumur_bor'),
            'beton'=> $this->input->post('beton'),
            'beton_kondisi'=> $this->input->post('betonkondisi'),
            'pdam'=> $this->input->post('pdam'),
            'paving_blok'=> $this->input->post('paving_blok'),
            'paving_blok_kondisi'=> $this->input->post('paving_blok_kondisi'),
            'airlainya'=> $this->input->post('airlainya'),
            'tanah'=> $this->input->post('tanah'),
            'tanah_kondisi'=>  $this->input->post('tanahkondisi'),
            'sungai'=> $this->input->post('sungai'),
            'danau'=> $this->input->post('danau'),
            'limbah_septiktenk'=> $this->input->post('limbah_septiktenk'),
            'drainase_beton'=> $this->input->post('drainase_beton'),
            'drainase_beton_kondisi'=> $this->input->post('drainase_beton_kondisi'),
            'limbah_ipal'=> $this->input->post('limbah_ipal'),
            'drainase_alami'=> $this->input->post('drainase_alami'),
            'drainase_alami_kondisi'=> $this->input->post('drainase_alami_kondisi'),
            'limbah_lainnya'=> $this->input->post('limbah_lainnya'),
            'wilayah_tergenang'=> $this->input->post('wilayah_tergenang'),
            'wilayah_tergenang_kondisi'=> $this->input->post('wilayah_tergenang_kondisi'),
            'bak_sampah'=> $this->input->post('bak_sampah'),
            'tps3'=> $this->input->post('tps3'),
            'sampah_lain'=> $this->input->post('sampah_lain'),


        ];

        $uploads = [];
        $tersimpan = false;
        try {
            $lama = $this->db->where('id', $id)->get('komersil')->row();
            if (!$lama) {
                throw new RuntimeException('Data Rumah Komersil tidak ditemukan.');
            }
            $data += $perizinan + $this->uploadBerkasKomersil($uploads);

            $data += $fasilitasKesehatan + $kondisiFasos + $prasaranaTambahan + $satuanPrasarana;
            foreach (['kondisi_fasos', 'satuan_prasarana'] as $kolomJson) {
                if (isset($data[$kolomJson])) {
                    $nilai = $this->db->escape($data[$kolomJson]);
                    $this->db->set($kolomJson, "JSON_MERGE_PATCH(COALESCE($kolomJson, '{}'), $nilai)", false);
                    unset($data[$kolomJson]);
                }
            }
            $this->db->where('id', $id);
            $update = $this->db->update('komersil', $data);

            if ($update) {
                $tersimpan = true;
                foreach ($uploads as $kolom => $pathBaru) {
                    $sebelumnya = $lama->$kolom ?? '';
                    if ($sebelumnya !== '' && $sebelumnya !== 'noimage.jpeg' && basename($sebelumnya) === $sebelumnya) {
                        $pathLama = strpos($kolom, 'foto') === 0
                            ? dirname($pathBaru) . '/' . $sebelumnya
                            : $this->lokasiDokumenTersimpan($sebelumnya);
                        if ($pathLama !== null && $pathLama !== $pathBaru && is_file($pathLama)) {
                            @unlink($pathLama);
                        }
                    }
                }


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
        } finally {
            if (!$tersimpan) {
                foreach ($uploads as $path) {
                    @unlink($path);
                }
            }
        }
    }

    public function addrumahkomersil()
	{
		
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
         $data['menus'] = $this->menuModel->getMenuByUser($userId);

		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumahKomersilAdd',$data);
		$this->load->view('_partials/footer');

	}

    public function postRumahKomersil() 
    {
        $fasilitasKesehatan = $this->dataFasilitasKesehatan();
        if ($fasilitasKesehatan === null) {
            echo json_encode(['success' => false, 'message' => 'Data fasilitas kesehatan tidak valid.']);
            return;
        }
        $kondisiFasos = $this->dataKondisiFasos();
        if ($kondisiFasos === null) {
            echo json_encode(['success' => false, 'message' => 'Keterangan FASOS maksimal 111 karakter.']);
            return;
        }
        $prasaranaTambahan = $this->dataPrasaranaTambahan();
        if ($prasaranaTambahan === null) {
            echo json_encode(['success' => false, 'message' => 'Jumlah, luas, atau kondisi prasarana tidak valid.']);
            return;
        }
        $satuanPrasarana = $this->dataSatuanPrasarana();
        if ($satuanPrasarana === null) {
            echo json_encode(['success' => false, 'message' => 'Kondisi atau keterangan prasarana maksimal 111 karakter.']);
            return;
        }
        $perizinan = $this->dataPerizinan();
        if ($perizinan === null) {
            echo json_encode(['success' => false, 'message' => 'Tanggal, nomor, atau status perizinan tidak valid.']);
            return;
        }

        //idterakhir
        $idRumahTerakhir = $this->rumahKomersilModel->idRumahTerkahir()->result(); 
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
        $idRumah = $id_kec.".".$id_desa.".".$rt.".".$idnya;



            

        $data = array(

            'kategori' =>'rumah komersil',
			'id_rumah'     => $idRumah,
            'user_id' => $this->session->userdata('userid'),
            'verifikator_id' => $this->session->userdata('userid'),
            'verif' => 1,
            'date_create'  =>date("Y-m-d h:i"),
            
            'dusun'=> $this->input->post('dusun'),
            'nama_perumahan'=> $this->input->post('idNamaPerumahan'),
            'nama_develover'=> $this->input->post('idDeveloper'),
            'tahun_dibangaun'=> $this->input->post('idTahun'),
            'alamat'=> $this->input->post('idAlamat'),
            'id_kec'=> $this->input->post('idKec'),
            'id_desa'=> $this->input->post('idDesa'),
            'lat'=> $this->input->post('lat'),
            'longi'=> $this->input->post('lng'),
            'delineasi'=> $this->input->post('koordinat_polygon') ?: null,
            'status_serah_terima'=> $this->input->post('idSerahTerima'),
            'luas_lahan'=> $this->input->post('idLuasLahan'),
            'jumlah_kavling_keseluruhan'=> $this->input->post('idJumlahKavling'),
            'jumlah_rumah_keseluruhan' => (int) $this->input->post('type36')
                + (int) $this->input->post('type45')
                + (int) $this->input->post('type54')
                + (int) $this->input->post('type48')
                + (int) $this->input->post('type38')
                + (int) $this->input->post('typelain')
                + (int) $this->input->post('toko')
                + (int) $this->input->post('ruko'),
            'type36'=> $this->input->post('type36'),
            'type45'=> $this->input->post('type45'),
            'type54'=> $this->input->post('type54'),
            'type48'=> $this->input->post('type48'),
            'type38'=> $this->input->post('type38'), 
            'type_lain'=> $this->input->post('typelain'),
            'jumlah_jiwa'=> $this->input->post('idJumlahJiwa'),
            'taman'=> $this->input->post('taman'),
            'taman_kondisi'=> $this->input->post('tamanket'),
            'masjid'=>  $this->input->post('masjid'),
            'sanggar'=> $this->input->post('sanggar'),
            'mushalla'=> $this->input->post('musholla'),
            'balai_gedung'=> $this->input->post('balai'),
            'gareja'=> $this->input->post('gareja'),
            'lap_olah_raga'=> $this->input->post('lapangan'),
            'lap_olah_raga_ket'=> $this->input->post('lapanganket'),
            'ruko'=> $this->input->post('ruko'),
            'ruko_ket'=> $this->input->post('rukoket'),
            'toko'=> $this->input->post('toko'),
            'toko_ket'=> $this->input->post('tokoket'),
            'paud'=> $this->input->post('paud'),
            'tpa'=> $this->input->post('tpa'),
            'pos_kamling'=> $this->input->post('poskamling'),
            'tk'=> $this->input->post('tk'),
            'mda'=> $this->input->post('mda'),
            'sd'=> $this->input->post('sd'),
            'smp'=> $this->input->post('smp'),
            'fasum_lain'=> $this->input->post('fasumlain'),
            'fasum_lain_ket'=> $this->input->post('fasumlainket'),
            'smu'=> $this->input->post('smu'),
            'sekolah_lain'=> $this->input->post('sekolah_lain'),
            'sumur_gali'=> $this->input->post('sumur_gali'),
            'aspal'=> $this->input->post('aspal'),
            'aspal_kondisi'=> $this->input->post('aspalkondisi'),
            'sumur_bor'=> $this->input->post('sumur_bor'),
            'beton'=> $this->input->post('beton'),
            'beton_kondisi'=> $this->input->post('betonkondisi'),
            'pdam'=> $this->input->post('pdam'),
            'paving_blok'=> $this->input->post('paving_blok'),
            'paving_blok_kondisi'=> $this->input->post('paving_blok_kondisi'),
            'airlainya'=> $this->input->post('airlainya'),
            'tanah'=> $this->input->post('tanah'),
            'tanah_kondisi'=>  $this->input->post('tanahkondisi'),
            'sungai'=> $this->input->post('sungai'),
            'danau'=> $this->input->post('danau'),
            'limbah_septiktenk'=> $this->input->post('limbah_septiktenk'),
            'drainase_beton'=> $this->input->post('drainase_beton'),
            'drainase_beton_kondisi'=> $this->input->post('drainase_beton_kondisi'),
            'limbah_ipal'=> $this->input->post('limbah_ipal'),
            'drainase_alami'=> $this->input->post('drainase_alami'),
            'drainase_alami_kondisi'=> $this->input->post('drainase_alami_kondisi'),
            'limbah_lainnya'=> $this->input->post('limbah_lainnya'),
            'wilayah_tergenang'=> $this->input->post('wilayah_tergenang'),
            'wilayah_tergenang_kondisi'=> $this->input->post('wilayah_tergenang_kondisi'),
            'bak_sampah'=> $this->input->post('bak_sampah'),
            'tps3'=> $this->input->post('tps3'),
            'sampah_lain'=> $this->input->post('sampah_lain'),
            'delineasi'=> $this->input->post('koordinat_polygon') ?: null,
        );

     

        $uploads = [];
        $tersimpan = false;
        try {
            $data += $perizinan + $this->uploadBerkasKomersil($uploads);

            $insertData = $this->db->insert('komersil', $data + $fasilitasKesehatan + $kondisiFasos + $prasaranaTambahan + $satuanPrasarana);

            if ($insertData) {
                $tersimpan = true;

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
        } finally {
            if (!$tersimpan) {
                foreach ($uploads as $path) {
                    @unlink($path);
                }
            }
        }

    }

    public function exportExcelKomersilRekap() 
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
		$sheet->setCellValue('A1', "REKAP RUMAH KOMERSIL"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:G1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
        $sheet->mergeCells('A3:A4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('B3', "Kecamatan"); // Set kolom B3 dengan tulisan "NIS"
        $sheet->mergeCells('B3:B4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('C3', "Desa"); // Set kolom C3 dengan tulisan "NAMA"
        $sheet->mergeCells('C3:C4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('D3', "Dusun"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
        $sheet->mergeCells('D3:D4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('E3', "Jumlah Komplek"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('E3:E4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('F3', "Jumlah Rumah"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('F3:F4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('G3', "Air Minum"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('G3:G4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('H3', "Air Limbah"); // Set kolom C3 dengan tulisan "NAMA"
        $sheet->mergeCells('H3:H4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('I3', "Jalin"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
        $sheet->mergeCells('I3:I4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('J3', "Dralin"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('J3:J4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('K3', "Bak Sampah"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('K3:K4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('L3', "Proteksi Kebakaran"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('L3:L4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('M3', "Jumlah Fasum"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('M3:N3'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('O3', "Jumlah Fasum"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('O3:Q3'); // Set Merge Cell pada kolom A1 sampai E1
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
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya

        $sheet->setCellValue('M4', "OLGA"); 
        $sheet->setCellValue('N4', "KMRSL"); 

        $sheet->setCellValue('O4', "IBADAH"); 
        $sheet->setCellValue('P4', "YANDU"); 
        $sheet->setCellValue('Q4', "SEKOLAH"); 
        $sheet->getStyle('M4')->applyFromArray($style_col);
        $sheet->getStyle('N4')->applyFromArray($style_col);
        $sheet->getStyle('O4')->applyFromArray($style_col);
        $sheet->getStyle('P4')->applyFromArray($style_col);
        $sheet->getStyle('Q4')->applyFromArray($style_col);

        $rumah = $this->rumahKomersilModel->getRumahKomersilEksport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 5; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa


		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_kecamatan);
		$sheet->setCellValue('C'.$numrow, $data->nama_desa);
		$sheet->setCellValue('D'.$numrow, $data->dusun);
		$sheet->setCellValue('E'.$numrow, $data->jml_komplek);
		$sheet->setCellValue('F'.$numrow, $data->jml_rumah);
        $sheet->setCellValue('G'.$numrow, $data->air);
        $sheet->setCellValue('H'.$numrow, $data->limbah);
        $sheet->setCellValue('I'.$numrow, $data->jalin);
        $sheet->setCellValue('J'.$numrow, $data->dralin);
        $sheet->setCellValue('K'.$numrow, $data->sampah);
        $sheet->setCellValue('L'.$numrow, $data->hidrant_apar);
        $sheet->setCellValue('M'.$numrow, $data->olga);
        $sheet->setCellValue('N'.$numrow, $data->kmrsl);
        $sheet->setCellValue('O'.$numrow, $data->ibadah);
        $sheet->setCellValue('P'.$numrow, $data->yandu);
        $sheet->setCellValue('Q'.$numrow, $data->sekolah);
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
        
		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Laporan Data Rumah Komersil");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rumah Komersil.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}	

    public function exportExcelKomersilRincian() 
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
		$sheet->setCellValue('A1', "Rincian Data Perumahan Kabupaten Kampar"); // Set kolom A1 dengan tulisan "DATA SISWA"
		$sheet->mergeCells('A1:AW1'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
		// Buat header tabel nya pada baris ke 3
		$sheet->setCellValue('A3', "No"); // Set kolom A3 dengan tulisan "NO"
        $sheet->mergeCells('A3:A4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('B3', "Data Umum"); // Set kolom B3 dengan tulisan "NIS"
        $sheet->mergeCells('B3:E3'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('F3', "Luas Lahan"); // Set kolom C3 dengan tulisan "NAMA"
        $sheet->mergeCells('F3:F4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('G3', "Jumlah Kapling"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
        $sheet->mergeCells('G3:G4'); // Set Merge Cell pada kolom A1 sampai E1
		$sheet->setCellValue('H3', "Jumlah Keseluruhan"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('H3:H4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('I3', "Topologi"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('I3:M3'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('N3', "Jumlah KK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('N3:N4'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('O3', "Fasilitas Sosial"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('O3:W3'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('X3', "Fasilitas Umum"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('X3:AB3'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('AC3', "Komersial"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('AC3:AE3'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('AF3', "Air Bersih"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('AF3:AI3'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->setCellValue('AJ3', "Air Limbah"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('AJ3:AL3'); // Set Merge Cell pada kolom A1 sampai E1

        $sheet->setCellValue('AM3', "Persampahan"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('AM3:AO3'); // Set Merge Cell pada kolom A1 sampai E1

        $sheet->setCellValue('AP3', "Jalan Lingkungan"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('AP3:AS3'); // Set Merge Cell pada kolom A1 sampai E1

        $sheet->setCellValue('AT3', "Drainase"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->mergeCells('AT3:AV3'); // Set Merge Cell pada kolom A1 sampai E1


        $sheet->setCellValue('B4', "Nama Kawasan Perumahan"); 
        $sheet->setCellValue('C4', "Alamat"); 
        $sheet->setCellValue('D4', "Nama Developer"); 
        $sheet->setCellValue('E4', "tahun Awal Pembangunan"); 


        //fasilitas sosail
        $sheet->setCellValue('I4', "Type 36"); 
        $sheet->setCellValue('J4', "Type 45"); 
        $sheet->setCellValue('K4', "Type 54"); 
        $sheet->setCellValue('L4', "Type 48"); 
        $sheet->setCellValue('M4', "type 38"); 


        $sheet->setCellValue('O4', "Ibadah"); 
        $sheet->setCellValue('P4', "TK/Paud"); 
        $sheet->setCellValue('Q4', "SD"); 
        $sheet->setCellValue('R4', "SMP"); 
        $sheet->setCellValue('S4', "SMA/K"); 
        $sheet->setCellValue('T4', "Lainnya");
        $sheet->setCellValue('U4', "Pos Kamling"); 
        $sheet->setCellValue('V4', "Posyandu"); 
        $sheet->setCellValue('W4', "Lainnya"); 

        //faislitas umum
        $sheet->setCellValue('X4', "Tanaman/RTH"); 
        $sheet->setCellValue('Y4', "Sanggar"); 
        $sheet->setCellValue('Z4', "Balai Pertemuan"); 
        $sheet->setCellValue('AA4', "Lap Olahraga"); 
        $sheet->setCellValue('AB4', "Lainnya"); 

        //faislitas KOMERSIL
        $sheet->setCellValue('AC4', "Tanaman/RTH"); 
        $sheet->setCellValue('AD4', "Sanggar"); 
        $sheet->setCellValue('AE4', "Balai Pertemuan"); 


        //air besih
        $sheet->setCellValue('AF4', "Sumur Gali"); 
        $sheet->setCellValue('AG4', "Sumur Bor"); 
        $sheet->setCellValue('AH4', "PDAM"); 
        $sheet->setCellValue('AI4', "Lainnya"); 

        // limbah
        $sheet->setCellValue('AJ4', "Tangki Septik Individu"); 
        $sheet->setCellValue('AK4', "Ipal Komunal"); 
        $sheet->setCellValue('AL4', "Lainnya"); 


        // sampah
        $sheet->setCellValue('AM4', "Bak Sampah"); 
        $sheet->setCellValue('AN4', "TPS3R"); 
        $sheet->setCellValue('AO4', "Lainnya"); 


        // jalan
        $sheet->setCellValue('AP4', "Aspal"); 
        $sheet->setCellValue('AQ4', "Beton"); 
        $sheet->setCellValue('AR4', "Paving Blok"); 
        $sheet->setCellValue('AS4', "Tanah"); 


        // drainase
        $sheet->setCellValue('AT4', "Beton"); 
        $sheet->setCellValue('AU4', "Alami"); 
        $sheet->setCellValue('AV4', "Genangan"); 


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
        $sheet->getStyle('T3')->applyFromArray($style_col);
        $sheet->getStyle('U3')->applyFromArray($style_col);
        $sheet->getStyle('V3')->applyFromArray($style_col);
        $sheet->getStyle('W3')->applyFromArray($style_col);

        //sosial
        $sheet->getStyle('X3')->applyFromArray($style_col);
        $sheet->getStyle('Y3')->applyFromArray($style_col);
        $sheet->getStyle('Z3')->applyFromArray($style_col);
        $sheet->getStyle('AA3')->applyFromArray($style_col);
        $sheet->getStyle('AB3')->applyFromArray($style_col);
        
        //KOMERSILA
        $sheet->getStyle('AC3')->applyFromArray($style_col);
        $sheet->getStyle('AD3')->applyFromArray($style_col);
        $sheet->getStyle('AE3')->applyFromArray($style_col);

        //air bersih
        $sheet->getStyle('AF3')->applyFromArray($style_col);
        $sheet->getStyle('AG3')->applyFromArray($style_col);
        $sheet->getStyle('AH3')->applyFromArray($style_col);
        $sheet->getStyle('AI3')->applyFromArray($style_col);

        //arilmibah
        $sheet->getStyle('AJ3')->applyFromArray($style_col);
        $sheet->getStyle('AK3')->applyFromArray($style_col);
        $sheet->getStyle('AL3')->applyFromArray($style_col);

        //sampah
        $sheet->getStyle('AM3')->applyFromArray($style_col);
        $sheet->getStyle('AN3')->applyFromArray($style_col);
        $sheet->getStyle('AO3')->applyFromArray($style_col);

            //jalan
        $sheet->getStyle('AP3')->applyFromArray($style_col);
        $sheet->getStyle('AQ3')->applyFromArray($style_col);
        $sheet->getStyle('AR3')->applyFromArray($style_col);
        $sheet->getStyle('AS3')->applyFromArray($style_col);
        //drainase
        $sheet->getStyle('AT3')->applyFromArray($style_col);
        $sheet->getStyle('AU3')->applyFromArray($style_col);
        $sheet->getStyle('AV3')->applyFromArray($style_col);


        // $sheet->getStyle('O3')->applyFromArray($style_col);
        // $sheet->getStyle('P3')->applyFromArray($style_col);
        // $sheet->getStyle('Q3')->applyFromArray($style_col);
		// Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya

 


        $sheet->getStyle('B4')->applyFromArray($style_col);
        $sheet->getStyle('C4')->applyFromArray($style_col);
        $sheet->getStyle('D4')->applyFromArray($style_col);
        $sheet->getStyle('E4')->applyFromArray($style_col);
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
        $sheet->getStyle('T4')->applyFromArray($style_col);
        $sheet->getStyle('U4')->applyFromArray($style_col);
        $sheet->getStyle('V4')->applyFromArray($style_col);
        $sheet->getStyle('W4')->applyFromArray($style_col);

        $sheet->getStyle('X4')->applyFromArray($style_col);
        $sheet->getStyle('Y4')->applyFromArray($style_col);
        $sheet->getStyle('Z4')->applyFromArray($style_col);
        $sheet->getStyle('AA4')->applyFromArray($style_col);
        $sheet->getStyle('AB4')->applyFromArray($style_col);

        $sheet->getStyle('AC4')->applyFromArray($style_col);
        $sheet->getStyle('AD4')->applyFromArray($style_col);
        $sheet->getStyle('AE4')->applyFromArray($style_col);

        $sheet->getStyle('AF4')->applyFromArray($style_col);
        $sheet->getStyle('AG4')->applyFromArray($style_col);
        $sheet->getStyle('AH4')->applyFromArray($style_col);
        $sheet->getStyle('AI4')->applyFromArray($style_col);

        $sheet->getStyle('AJ4')->applyFromArray($style_col);
        $sheet->getStyle('AK4')->applyFromArray($style_col);
        $sheet->getStyle('AL4')->applyFromArray($style_col);

        $sheet->getStyle('AM4')->applyFromArray($style_col);
        $sheet->getStyle('AN4')->applyFromArray($style_col);
        $sheet->getStyle('AO4')->applyFromArray($style_col);

        $sheet->getStyle('AP4')->applyFromArray($style_col);
        $sheet->getStyle('AQ4')->applyFromArray($style_col);
        $sheet->getStyle('AR4')->applyFromArray($style_col);
        $sheet->getStyle('AS4')->applyFromArray($style_col);

        $sheet->getStyle('AT4')->applyFromArray($style_col);
        $sheet->getStyle('AU4')->applyFromArray($style_col);
        $sheet->getStyle('AV4')->applyFromArray($style_col);

        $rumah = $this->rumahKomersilModel->getRumahKomersilRincianEksport()->result();
		$no = 1; // Untuk penomoran tabel, di awal set dengan 1
		$numrow = 5; // Set baris pertama untuk isi tabel adalah baris ke 4
		foreach($rumah as $data){ // Lakukan looping pada variabel siswa


		$sheet->setCellValue('A'.$numrow, $no);
		$sheet->setCellValue('B'.$numrow, $data->nama_perumahan);
		$sheet->setCellValue('C'.$numrow, $data->alamat);
		$sheet->setCellValue('D'.$numrow, $data->nama_develover);
		$sheet->setCellValue('E'.$numrow, $data->tahun_dibangaun);
		$sheet->setCellValue('F'.$numrow, $data->luas_lahan);
        $sheet->setCellValue('G'.$numrow, $data->jumlah_kavling_keseluruhan);
        $sheet->setCellValue('H'.$numrow, $data->jumlah_rumah_keseluruhan);
        $sheet->setCellValue('I'.$numrow, $data->type36);
        $sheet->setCellValue('J'.$numrow, $data->type45);
        $sheet->setCellValue('K'.$numrow, $data->type54);
        $sheet->setCellValue('L'.$numrow, $data->type48);
        $sheet->setCellValue('M'.$numrow, $data->type38);
        $sheet->setCellValue('N'.$numrow, $data->jumlah_jiwa);
        $sheet->setCellValue('O'.$numrow, $data->ibadah);
        $sheet->setCellValue('P'.$numrow, $data->tk_paud);

 
        $sheet->setCellValue('Q'.$numrow, $data->sd);
        $sheet->setCellValue('R'.$numrow, $data->smp);
		$sheet->setCellValue('S'.$numrow, $data->smu);
		$sheet->setCellValue('T'.$numrow, $data->sekolah_lain);
		$sheet->setCellValue('U'.$numrow, $data->pos_kamling);
		$sheet->setCellValue('V'.$numrow, $data->posyandu);
		$sheet->setCellValue('W'.$numrow, $data->fasos_lain);
        $sheet->setCellValue('X'.$numrow, $data->taman);
        $sheet->setCellValue('Y'.$numrow, $data->sanggar);
        $sheet->setCellValue('Z'.$numrow, $data->balai_gedung);
        $sheet->setCellValue('AA'.$numrow, $data->lap_olah_raga);
        $sheet->setCellValue('AB'.$numrow, $data->fasum_lain);
        $sheet->setCellValue('AC'.$numrow, $data->ruko);
        $sheet->setCellValue('AD'.$numrow, $data->toko);
        $sheet->setCellValue('AE'.$numrow, $data->pergudangan);
        $sheet->setCellValue('AF'.$numrow, $data->sumur_gali);
        $sheet->setCellValue('AG'.$numrow, $data->sumur_bor);
        $sheet->setCellValue('AH'.$numrow, $data->pdam);
        $sheet->setCellValue('AI'.$numrow, $data->airlainya);
		$sheet->setCellValue('AJ'.$numrow, $data->limbah_septiktenk);
		$sheet->setCellValue('AK'.$numrow, $data->limbah_ipal);
		$sheet->setCellValue('AL'.$numrow, $data->limbah_lainnya);
		$sheet->setCellValue('AM'.$numrow, $data->bak_sampah);
		$sheet->setCellValue('AN'.$numrow, $data->tps3);
        $sheet->setCellValue('AO'.$numrow, $data->sampah_lain);
        $sheet->setCellValue('AP'.$numrow, $data->aspal);
        $sheet->setCellValue('AQ'.$numrow, $data->beton);

        $sheet->setCellValue('AR'.$numrow, $data->paving_blok);
        $sheet->setCellValue('AS'.$numrow, $data->tanah);
        $sheet->setCellValue('AT'.$numrow, $data->drainase_beton);
        $sheet->setCellValue('AU'.$numrow, $data->drainase_alami);
        $sheet->setCellValue('AV'.$numrow, $data->wilayah_tergenang);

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

        $sheet->getStyle('R'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('S'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('T'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('U'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('V'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('W'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('X'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('Y'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('Z'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AA'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AB'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AC'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AD'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AE'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AF'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AG'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AH'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AI'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AJ'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AK'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AL'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AM'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AN'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AO'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AP'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AQ'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AR'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AS'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AT'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AU'.$numrow)->applyFromArray($style_row);
        $sheet->getStyle('AV'.$numrow)->applyFromArray($style_row);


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
        $sheet->getColumnDimension('T')->setWidth(30); // Set width kolom E
     
        $sheet->getColumnDimension('U')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('V')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('W')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('X')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('Y')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('Z')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('AA')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('AB')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('AA')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('AB')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('AC')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('AD')->setWidth(30); // Set width kolom E
        $sheet->getColumnDimension('AE')->setWidth(30); // Set width kolom E

        $sheet->getColumnDimension('AF')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AG')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AH')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AI')->setWidth(20); // Set width kolom E

        $sheet->getColumnDimension('AJ')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AK')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AL')->setWidth(20); // Set width kolom E

        $sheet->getColumnDimension('AM')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AN')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AO')->setWidth(20); // Set width kolom E

        $sheet->getColumnDimension('AP')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AQ')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AR')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AS')->setWidth(20); // Set width kolom E

        $sheet->getColumnDimension('AT')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AU')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AV')->setWidth(20); // Set width kolom E

        
		// Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
		$sheet->getDefaultRowDimension()->setRowHeight(-1);
		// Set orientasi kertas jadi LANDSCAPE
		$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
		// Set judul file excel nya
		$sheet->setTitle("Laporan Data Rumah Komersil");


			// $writer = new Xlsx($spreadsheet);
			// $writer->save('hello world.xlsx');

			// Proses file excel
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="Rincian Rumah Komersil.xlsx"'); // Set nama file excel nya
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');

			

	}		


    
    public function cetakKomersilPDF() 
    {

        $jenis = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahKomersilModel->getRumahKomersilRincianEksport()->result();

        $html = $this->load->view('admin/rumahkomersilpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }

    public function cetakKomersilRekapPDF() 
    {

        $jenis = $this->uri->segment(3);
        
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

        $data['rumah'] = $this->rumahKomersilModel->getRumahKomersilEksport()->result();

        $html = $this->load->view('admin/rumahkomersilrekappdf',$data,true);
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
        $data['rumah'] = $this->rumahKomersilModel->getRumahKomersilId($id)->result();

        $this->load->view('admin/rumahkomersilcetak',$data);


    }


    
}
