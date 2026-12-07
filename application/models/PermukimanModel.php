<?php
class PermukimanModel extends CI_Model {


    // kawasan kumuh

    public function multiple_images($image = array())
    {
        return $this->db->insert_batch('profile_images',$image);
     }
    function getperencanaan($postData, $public = false)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kawasan' => 'nama_kawasan', 'nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'jumlahrt' => 'jumlahrt', 'luas_kelurahan' => 'luas_kelurahan', 'total_luas' => 'total_luas', 'kategori_kumuh' => 'kategori_kumuh', 'id' => 'id_kawasan'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kawasan') : 'nama_kawasan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $applyRegion = function () {
            $this->db->from('kawasan_kumuh_profil');
            $this->db->join('kecamatan', 'kawasan_kumuh_profil.id_kec = kecamatan.id_kec');
            $this->db->join('desa', 'kawasan_kumuh_profil.id_desa = desa.id_desa');
        };
        $totalRecords = $this->db->count_all('kawasan_kumuh_profil');
        $this->db->select('COUNT(*) AS allcount');
        $applyRegion();
        if ($searchValue !== '') {
            $this->db->group_start();
            $this->db->like('nama_kecamatan', $searchValue);
            $this->db->or_like('nama_desa', $searchValue);
            $this->db->group_end();
        }
        $totalRecordwithFilter = $this->db->get()->row()->allcount;

        $base = base_url('permukiman/viewPerencanaan/'); // contoh

        $applyRegion();
        $subareas = $public
            ? 'COUNT(*)'
            : "GROUP_CONCAT(CONCAT('<a href=\"{$base}', kk.id, '\" target=\"_blank\">', kk.deliniasi_kumuh, '</a>') SEPARATOR '<br>')";
        $this->db->select("kawasan_kumuh_profil.*, nama_kecamatan, nama_desa, (
            SELECT {$subareas}
            FROM kawasan_kumuh kk
            WHERE kk.id_kawasan = kawasan_kumuh_profil.id_kawasan
        ) AS jumlahrt, (
            SELECT SUM(luas)
            FROM kawasan_kumuh
            WHERE kawasan_kumuh.id_kawasan = kawasan_kumuh_profil.id_kawasan
        ) AS total_luas", false);
        if ($searchValue !== '') {
            $this->db->group_start();
            $this->db->like('nama_kecamatan', $searchValue);
            $this->db->or_like('nama_desa', $searchValue);
            $this->db->group_end();
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get()->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){

            $data[] = array( 
                "nama_kawasan"=>$record->nama_kawasan,
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "jumlahrt"=>$record->jumlahrt,
                "luas_kelurahan"=>$record->luas_kelurahan,
                "total_luas"=>$record->total_luas,
                "kategori_kumuh"=>$record->kategori_kumuh,
                "aksi" => $public ? '' : '<a class="btn btn-outline-secondary btn-xs viewRumah" title="Detail" id="'.$record->id_kawasan.'">
                <i class="la la-eye"></i>
                </a>',
                "id"=>$record->id_kawasan,

            ); 
        }

        ## Response
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        );

        return $response; 
    }

    function getperencanaandetail($postData,$id)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['deliniasi_kumuh' => 'deliniasi_kumuh', 'luas' => 'luas', 'jumlah_jiwa' => 'jumlah_jiwa', 'jumlah_kk' => 'jumlah_kk', 'jumlah_mbr' => 'jumlah_mbr'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'deliniasi_kumuh') : 'deliniasi_kumuh';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select("count(*) as allcount ");
        $records = $this->db->get_where('kawasan_kumuh', ['id_kawasan' => $id])->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('deliniasi_kumuh', $searchValue);
        }
        $records = $this->db->get_where('kawasan_kumuh', ['id_kawasan' => $id])->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('deliniasi_kumuh', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get_where('kawasan_kumuh', ['id_kawasan' => $id])->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){

            $data[] = array( 
                "deliniasi_kumuh"=>$record->deliniasi_kumuh,
                "luas"=>$record->luas,
                "jumlah_jiwa"=>$record->jumlah_jiwa,
                "jumlah_kk"=>$record->jumlah_kk,
                "jumlah_mbr"=>$record->jumlah_mbr,
                
                "id"=>$record->id


            ); 
        }

        ## Response
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        );

        return $response; 
    }

    function getWilayahAll()
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh");
        return $query->result();
    }
    function getWilayahId($id)
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh WHERE id_kawasan=?", [$id]);
        return $query->result();
    }

    function getWilayahidDetail($id)
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh WHERE id=?", [$id]);
        return $query->result();
    }

    function simpanPerencanaan($data)
    {
        $query = $this->db->insert('kawasan_kumuh', $data);
        return $query;
    }

    function getIdPerencanaanTerakhir()
    {
        $query = $this->db->query('SELECT id FROM kawasan_kumuh ORDER BY id DESC LIMIT 1');
        return $query;
    }

    

    function updateperencanaan($data,$id)
    {
        $query = $this->db->update('kawasan_kumuh', $data, array('id'=> $id));
        return $query;
    }
    

    function getkawasankumuhid($id)
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh,kecamatan,desa WHERE  kecamatan.id_kec=kawasan_kumuh.id_kec AND desa.id_desa=kawasan_kumuh.id_desa AND id=?", [$id]);
        return $query;
    }

    function getkawasankumuhdetail($id)
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh_profil,kecamatan,desa,kawasan_kumuh WHERE kawasan_kumuh.id_kawasan=kawasan_kumuh_profil.id_kawasan AND kecamatan.id_kec=kawasan_kumuh_profil.id_kec AND desa.id_desa=kawasan_kumuh_profil.id_desa AND kawasan_kumuh_profil.id_kawasan=?", [$id]);
        return $query;
    }
    function getkawasankumuhdetailkosong($id)
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh_profil,kecamatan,desa WHERE kecamatan.id_kec=kawasan_kumuh_profil.id_kec AND desa.id_desa=kawasan_kumuh_profil.id_desa AND kawasan_kumuh_profil.id_kawasan=?", [$id]);
        return $query;
    }

    function viewPerencanaan($id)
    {
        $query=$this->db->query("SELECT kawasan_kumuh_profil.*,kawasan_kumuh_profil.lat as lati,kawasan_kumuh_profil.lng as longi,kecamatan.nama_kecamatan,desa.nama_desa,kawasan_kumuh.*,
        (SELECT SUM(realisasi) FROM kawasan_kumuh_penanganan pk,kawasan_kumuh kk WHERE pk.id_kawasan_kumuh=kk.id AND kk.id_kawasan=kawasan_kumuh.id_kawasan AND pk.jenis_kegiatan in ( 'Pembangunan Baru (PB)','Peningkatan Kualitas (PK)')) as rumah,
        (SELECT SUM(realisasi) FROM kawasan_kumuh_penanganan pk,kawasan_kumuh kk WHERE pk.id_kawasan_kumuh=kk.id AND kk.id_kawasan=kawasan_kumuh.id_kawasan AND pk.jenis_kegiatan in ( 'Jalan Beton/Semenisasi','Jalan Paving Blok')) as jalan,
        (SELECT SUM(realisasi) FROM kawasan_kumuh_penanganan pk,kawasan_kumuh kk WHERE pk.id_kawasan_kumuh=kk.id AND kk.id_kawasan=kawasan_kumuh.id_kawasan AND pk.jenis_kegiatan in ( 'Drainase Beton','Biopori/Resapan')) as drainase,
        (SELECT SUM(realisasi) FROM kawasan_kumuh_penanganan pk,kawasan_kumuh kk WHERE pk.id_kawasan_kumuh=kk.id AND kk.id_kawasan=kawasan_kumuh.id_kawasan AND pk.jenis_kegiatan in ( 'WC Individual','Ipal Komunal')) as limbah,
        (SELECT SUM(realisasi) FROM kawasan_kumuh_penanganan pk,kawasan_kumuh kk WHERE pk.id_kawasan_kumuh=kk.id AND kk.id_kawasan=kawasan_kumuh.id_kawasan AND pk.jenis_kegiatan in ( 'Pamsimas','Spam Perkotaan','Sumur')) as airminum,
        (SELECT SUM(realisasi) FROM kawasan_kumuh_penanganan pk,kawasan_kumuh kk WHERE pk.id_kawasan_kumuh=kk.id AND kk.id_kawasan=kawasan_kumuh.id_kawasan AND pk.jenis_kegiatan in ( 'Bak Sampah','Tps 3R')) as sampah,
                 (SELECT SUM(realisasi) FROM kawasan_kumuh_penanganan pk,kawasan_kumuh kk WHERE pk.id_kawasan_kumuh=kk.id AND kk.id_kawasan=kawasan_kumuh.id_kawasan AND pk.jenis_kegiatan in ( '⁠Proteksi Kebakaran Prasarana','⁠Proteksi Kebakaran Sarana')) as kebakaran
        FROM kawasan_kumuh_profil,kecamatan,desa,kawasan_kumuh WHERE kawasan_kumuh.id_kawasan=kawasan_kumuh_profil.id_kawasan AND kecamatan.id_kec=kawasan_kumuh_profil.id_kec AND desa.id_desa=kawasan_kumuh_profil.id_desa AND kawasan_kumuh.id=?", [$id]);
        return $query;
    }

    function getkawasankumuhdetailprofil($id)
    {
        $query=$this->db->query("SELECT id_kawasan,kkp.id_kec,kkp.id_desa, nama_kawasan,nama_kecamatan,nama_desa,luas_kelurahan,
        (SELECT SUM(luas) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as kawasan_kumuh,
        
        jumlah_penduduk,
        (SELECT SUM(jumlah_jiwa) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as jumlah_penduduk_kumuh,
        (SELECT SUM(jumlah_kk) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as jumlahkk,
        (SELECT SUM(jumlah_mbr) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as jumlahmbr,
        kategori_kumuh,tipologi_kumuh,karakteristik,permasalahan_utama,pertimbangan_lain,lat,lng,
        (SELECT SUM(jumlah_bangunan) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as jumlah_bangunan,
        (SELECT SUM(jumlah_rtlh) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as jumlah_rtlh,
        (SELECT SUM(bangunan_tidak_teratur) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as bangunan_tidak_teratur,
        (SELECT SUM(kepadatan_bangunan) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as kepadatan_bangunan,
        (SELECT SUM(bangunan_tidak_sesuai_teknik) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as bangunan_tidak_sesuai_teknik,
        (SELECT SUM(panjang_jalan) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as panjang_jalan,
        (SELECT SUM(jalan_ideal) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as jalan_ideal,
        (SELECT SUM(jalan_takterlayani) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as jalan_takterlayani,
        (SELECT SUM(jalan_rusak) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as jalan_rusak,
        (SELECT SUM(akses_aman_air_minum) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as akses_aman_air_minum,
        (SELECT SUM(kebutuhan_air_minum) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as kebutuhan_air_minum,
        (SELECT SUM(panjang_drainase) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as panjang_drainase,
        (SELECT SUM(drainase_ideal) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as drainase_ideal,
        (SELECT SUM(drainase_tidak_terlanyani) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as drainase_tidak_terlanyani,
        (SELECT SUM(drainase_rusak) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as drainase_rusak,
        (SELECT SUM(luas_genangan) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as luas_genangan,
        (SELECT SUM(sapras_pengolahan_sampah) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as sapras_pengolahan_sampah,
        (SELECT SUM(tidak_terakses_pengolahan_sampah) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as tidak_terakses_pengolahan_sampah,
        (SELECT SUM(air_limbah_tidak_standar) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as air_limbah_tidak_standar,
        (SELECT SUM(sapras_air_limbah_tidak_sesai) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as sapras_air_limbah_tidak_sesai,
        (SELECT SUM(sarana_proteksi_kebakaran) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as sarana_proteksi_kebakaran,
        (SELECT SUM(prasarana_proteksi_kebakaran) from kawasan_kumuh k where k.id_kawasan=kkp.id_kawasan) as prasarana_proteksi_kebakaran
         FROM kawasan_kumuh_profil kkp,kecamatan k,desa d WHERE k.id_kec=kkp.id_kec AND d.id_desa=kkp.id_desa AND kkp.id_kawasan=?", [$id]);
        return $query;
    }

    function simpanPerencanaanProfil($data)
    {
        $query = $this->db->insert('kawasan_kumuh_profil', $data);
        return $query;
    }

    function updatePerencanaanProfil($data,$id)
    {
        $query = $this->db->update('kawasan_kumuh_profil', $data, array('id_kawasan'=> $id));
        return $query;

    }

    function getsebarandetail($id)
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh WHERE id_kawasan=?", [$id]);
        return $query;
    }

    function getsebaranGambar($id)
    {
        // $query=$this->db->query("SELECT GROUP_CONCAT( foto1, ',', foto2,',', foto3,',', foto4 ) AS fotosebaran FROM kawasan_kumuh WHERE id_kawasan=? ", [$id]);
        // return $query;

        $this->db->select('foto1, foto2, foto3, foto4');
        $query = $this->db->get('kawasan_kumuh');

        $semua_foto = [];

        foreach ($query->result_array() as $row) {
            // Kumpulkan foto dari baris yang sedang di-loop
            $foto_baris = [$row['foto1'], $row['foto2'], $row['foto3'], $row['foto4']];
            
            // Gabungkan ke array utama dan buang data yang kosong
            $semua_foto = array_merge($semua_foto, array_filter($foto_baris));
        }

        // Reset index array biar rapi
        $semua_foto = array_values($semua_foto);

        return $semua_foto;


    }

    function simpanPenanganan($data)
    {
        $query = $this->db->insert('kawasan_kumuh_penanganan', $data);
        return $query;
    }

    function getTahunPenanganan() {
        $query = $this->db->query('SELECT tahun_bangun as tahun FROM kawasan_kumuh_penanganan  GROUP BY tahun_bangun ORDER BY tahun_bangun ASC');
        return $query;
    }
    
    function getTahunDataPenanganan($x) {
        $query = $this->db->query(" SELECT id_desa,nama_kecamatan,nama_desa,luas_kelurahan,luas,SUM(apbd) as apbd,SUM(apbdprov) as apbdprov,SUM(apbn) as apbn,SUM(loan) as loan FROM (SELECT desa.id_desa,id_penanganan,nama_kecamatan,nama_desa,luas_kelurahan,luas,
        (select SUM(biaya_pembangunan) from kawasan_kumuh_penanganan k WHERE k.id_penanganan=kawasan_kumuh_penanganan.id_penanganan AND sumber_dana in ('APBD Kab')  ) as apbd,
        (select SUM(biaya_pembangunan) from kawasan_kumuh_penanganan k WHERE k.id_penanganan=kawasan_kumuh_penanganan.id_penanganan AND sumber_dana in ('APBD Prov') ) as apbdprov, 
        (select SUM(biaya_pembangunan) from kawasan_kumuh_penanganan k WHERE k.id_penanganan=kawasan_kumuh_penanganan.id_penanganan AND sumber_dana in ('APBN') ) as apbn, 
        (select SUM(biaya_pembangunan) from kawasan_kumuh_penanganan k WHERE k.id_penanganan=kawasan_kumuh_penanganan.id_penanganan AND sumber_dana in ('LOAN') ) as loan 
        FROM kawasan_kumuh_penanganan,kawasan_kumuh_profil,kecamatan,desa,kawasan_kumuh WHERE kawasan_kumuh_penanganan.id_kawasan_kumuh=kawasan_kumuh.id AND kawasan_kumuh.id_kawasan=kawasan_kumuh_profil.id_kawasan AND kecamatan.id_kec=kawasan_kumuh_profil.id_kec AND desa.id_desa=kawasan_kumuh_profil.id_desa  AND tahun_bangun=?
        ORDER BY tahun_bangun ASC) AS TOTAL  GROUP BY nama_kecamatan,nama_desa,luas_kelurahan,luas,id_desa", [$x]);
        return $query;
    }


    function penanganandetail($id)
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh_penanganan,kawasan_kumuh,kawasan_kumuh_profil,kecamatan,desa WHERE kawasan_kumuh_penanganan.id_kawasan_kumuh=kawasan_kumuh.id AND kawasan_kumuh_profil.id_kawasan=kawasan_kumuh.id_kawasan AND kecamatan.id_kec=kawasan_kumuh_profil.id_kec AND desa.id_desa=kawasan_kumuh_profil.id_desa AND id_penanganan=?", [$id]);
        return $query;
    }

    function penanganandetailrekap($desa,$tahun) {
        $query = $this->db->query(" SELECT * 
        FROM kawasan_kumuh_penanganan,kawasan_kumuh_profil,kecamatan,desa,kawasan_kumuh WHERE kawasan_kumuh_penanganan.id_kawasan_kumuh=kawasan_kumuh.id AND kawasan_kumuh.id_kawasan=kawasan_kumuh_profil.id_kawasan AND kecamatan.id_kec=kawasan_kumuh_profil.id_kec AND desa.id_desa=kawasan_kumuh_profil.id_desa  AND tahun_bangun=? AND desa.id_desa=?
        ORDER BY tahun_bangun ASC", [$tahun, $desa]);
        return $query;
    }

    //ghais

    function updatePenanganan($data,$id)
    {
        $query = $this->db->update('kawasan_kumuh_penanganan', $data, array('id_penanganan'=> $id));
        return $query;
    }

    function hapusDataKawasan($id) {
        $query = $this->db->delete('kawasan_kumuh', array('id'=> $id));
        return $query;
    }

    function hapusDataKawasanProfil($id) {
        $query = $this->db->delete('kawasan_kumuh_profil', array('id_kawasan'=> $id));
        return $query;
    }

    function hapusDataPenanganan($id) {
        $query = $this->db->delete('kawasan_kumuh_penanganan', array('id_penanganan'=> $id));
        return $query;
    }

    function getPerencanaanExport()
    {
        $query=$this->db->query("SELECT *,(SELECT COUNT(*) FROM kawasan_kumuh WHERE kawasan_kumuh.id_kawasan=kawasan_kumuh_profil.id_kawasan) as jumlahrt,(SELECT SUM(luas) FROM kawasan_kumuh WHERE kawasan_kumuh.id_kawasan=kawasan_kumuh_profil.id_kawasan) as total_luas FROM kawasan_kumuh_profil JOIN kecamatan ON(kawasan_kumuh_profil.id_kec=kecamatan.id_kec) JOIN desa ON (kawasan_kumuh_profil.id_desa=desa.id_desa)");
        return $query;
    }

    
    function getPerencanaanExportDetail($id)
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh kk,kawasan_kumuh_profil kkp,kecamatan kec, desa d WHERE kk.id_kawasan=kkp.id_kawasan AND
        kkp.id_kec=kec.id_kec AND kkp.id_desa=d.id_desa AND kk.id_kawasan=?", [$id]);
        return $query;
    }

    function getPenangananExportDetail($id)
    {
        $query=$this->db->query("SELECT * FROM kawasan_kumuh_penanganan,kawasan_kumuh_profil,kecamatan,desa,kawasan_kumuh WHERE kawasan_kumuh_penanganan.id_kawasan_kumuh=kawasan_kumuh.id AND kawasan_kumuh.id_kawasan=kawasan_kumuh_profil.id_kawasan AND kecamatan.id_kec=kawasan_kumuh_profil.id_kec AND desa.id_desa=kawasan_kumuh_profil.id_desa  AND kawasan_kumuh_profil.id_kawasan=?", [$id]);
        return $query;
    }


    //pisew
    function getDataRekap($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'jenis_kegiatan' => 'jenis_kegiatan', 'alamat' => 'alamat', 'serah_terima' => 'serah_terima', 'tahun_bangun' => 'tahun_bangun', 'id' => 'id_pisew'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('pisew')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('jenis_kegiatan', $searchValue);
        }
        $records = $this->db->get('pisew')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('jenis_kegiatan', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('pisew JOIN kecamatan ON(pisew.id_kec=kecamatan.id_kec) JOIN desa ON (pisew.id_desa=desa.id_desa)')->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){


            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "jenis_kegiatan"=>$record->jenis_kegiatan,
                "alamat"=>$record->alamat,
                "biaya_pembangunan"=>number_format($record->biaya_pembangunan,0, ',', '.'),
                "serah_terima"=>$record->serah_terima,
                 "tahun_bangun"=>$record->tahun_bangun,
                "id"=>$record->id_pisew,
    


            ); 
        }

        ## Response
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        );

        return $response; 
    }

    function getPisewId($id)
    {
        $query=$this->db->query("SELECT * FROM pisew,kecamatan,desa WHERE kecamatan.id_kec=pisew.id_kec AND desa.id_desa=pisew.id_desa AND id_pisew=?", [$id]);
        return $query;
    }
    function insertPisew($data)
    {
        $query = $this->db->insert('pisew', $data);
        return $query; 
    }

    function updatePisew($data,$id)
    {
        $query = $this->db->update('pisew', $data, array('id_pisew'=> $id));
        return $query;
    }
    function getIdPisewTerakhir()
    {
        $query = $this->db->query('SELECT id_pisew FROM pisew ORDER BY id_pisew DESC LIMIT 1');
        return $query;
    }

    function hapusDataPisew($id) {
        $query = $this->db->delete('pisew', array('id_pisew'=> $id));
        return $query;
    }

    function getPisewExport()
    {
        $query=$this->db->query("SELECT * FROM pisew JOIN kecamatan ON(pisew.id_kec=kecamatan.id_kec) JOIN desa ON (pisew.id_desa=desa.id_desa)");
        return $query;
    }




    
    

    //sanitasi
    function getDataSanitasiManfaat($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'program' => 'program', 'jenis_kegiatan' => 'jenis_kegiatan', 'id' => 'id_sanitasi', 'nama' => 'nama', 'nik' => 'nik', 'alamat' => 'alamat', 'tahun_bangun' => 'tahun_bangun', 'sumber_dana' => 'sumber_dana'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('sanitasi')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $records = $this->db->get('sanitasi')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('sanitasi JOIN kecamatan ON(sanitasi.id_kec=kecamatan.id_kec) JOIN desa ON (sanitasi.id_desa=desa.id_desa)')->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){

            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "program"=>$record->program,
                "jenis_kegiatan"=>$record->jenis_kegiatan,
                "id"=>$record->id_sanitasi,
                "nama"=>$record->nama,
                "nik"=>$record->nik,
                "alamat"=>$record->alamat,
                "tahun_bangun"=>$record->tahun_bangun,
                "biaya"=>number_format($record->biaya,0, ',', '.'),$record->biaya,
                "sumber_dana"=>$record->sumber_dana,


            ); 
        }

        ## Response
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        );

        return $response; 
    }

    public function insertDanitaSanitasi($data)
    {
        $query = $this->db->insert('sanitasi', $data);
        return $query;
    }


    public function getSanitasiManfaatId($id)
    {
        $query=$this->db->query("SELECT * FROM sanitasi,kecamatan,desa WHERE kecamatan.id_kec=sanitasi.id_kec AND desa.id_desa=sanitasi.id_desa AND id_sanitasi=?", [$id]);
        return $query;
    }

    function updateSanitasiManfaat($data,$id)
    {
        $query = $this->db->update('sanitasi', $data, array('id_sanitasi'=> $id));
        return $query;
    }


    function getTahunSanitasi() {
        $query = $this->db->query('SELECT tahun_bangun as tahun FROM sanitasi  GROUP BY tahun_bangun ORDER BY tahun_bangun ASC');
        return $query;
    }
    
    function getTahunDataSanitasi($x) {
        $query = $this->db->query("SELECT k.nama_kecamatan, d.nama_desa, s.jenis_kegiatan,
            s.tahun_bangun, s.sumber_dana, SUM(CAST(s.biaya AS UNSIGNED)) AS biaya,
            COUNT(*) AS volume, SUM(s.jumlah_jiwa) AS jumlah_pengguna
            FROM sanitasi s
            JOIN kecamatan k ON k.id_kec = s.id_kec
            JOIN desa d ON d.id_desa = s.id_desa
            WHERE s.tahun_bangun = ?
            GROUP BY s.id_kec, s.id_desa, k.nama_kecamatan, d.nama_desa, s.jenis_kegiatan, s.tahun_bangun, s.sumber_dana
            ORDER BY k.nama_kecamatan, d.nama_desa, s.jenis_kegiatan", [$x]);
        return $query;
    }

    
    function hapusSanitasi($id) {
        $query = $this->db->delete('sanitasi', array('id_sanitasi'=> $id));
        return $query;
    }

    function getSanitasiExport()
    {
        $query=$this->db->query("SELECT * FROM sanitasi JOIN kecamatan ON(sanitasi.id_kec=kecamatan.id_kec) JOIN desa ON (sanitasi.id_desa=desa.id_desa)");
        return $query;
    }







}
