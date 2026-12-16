<?php
class rumahKomersilModel extends CI_Model {

   public function getDataRumahKomersil($postData)
    {
        $draw        = (int)($postData['draw'] ?? 0);
        $start       = max(0, (int)($postData['start'] ?? 0));
        $rowperpage  = max(1, min(500, (int)($postData['length'] ?? 25)));
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';
        $filterKec   = $postData['filter_kec'] ?? null;
        $filterDesa  = $postData['filter_desa'] ?? null;

        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';

        // Mapping kolom untuk sorting
        $columns = [
            0 => 'nama_perumahan',
            1 => 'alamat',
            2 => 'nama_develover',
            3 => 'tahun_dibangaun',
            4 => 'luas_lahan',
            5 => 'jumlah_kavling_keseluruhan',
            6 => 'jumlah_rumah_keseluruhan'
        ];

        $columnName = $columns[$columnIndex] ?? 'id';

        /*
        |--------------------------------------------------------------------------
        | Total Records
        |--------------------------------------------------------------------------
        */
        $this->db->where('verif', 1);
        if ($filterKec !== null && $filterKec !== '') {
            $this->db->where('id_kec', $filterKec);
        }
        if ($filterDesa !== null && $filterDesa !== '') {
            $this->db->where('id_desa', $filterDesa);
        }
        $totalRecords = $this->db->count_all_results('komersil');

        /*
        |--------------------------------------------------------------------------
        | Query utama
        |--------------------------------------------------------------------------
        */
        $this->db->select("
            komersil.*,
            kecamatan.nama_kecamatan,
            desa.nama_desa,
            (masjid + mushalla + gareja) as ibadah,
            (tk+paud) as tk_paud
        ");

        $this->db->from('komersil');
        $this->db->join(
            'kecamatan',
            'komersil.id_kec = kecamatan.id_kec'
        );
        $this->db->join(
            'desa',
            'komersil.id_desa = desa.id_desa'
        );

        $this->db->where('komersil.verif', 1);
        if ($filterKec !== null && $filterKec !== '') {
            $this->db->where('komersil.id_kec', $filterKec);
        }
        if ($filterDesa !== null && $filterDesa !== '') {
            $this->db->where('komersil.id_desa', $filterDesa);
        }

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */
        if (!empty($searchValue)) {

            $this->db->group_start();
            $this->db->like('nama_perumahan', $searchValue);
            $this->db->or_like('alamat', $searchValue);
            $this->db->or_like('nama_develover', $searchValue);
            $this->db->or_like('nama_kecamatan', $searchValue);
            $this->db->or_like('nama_desa', $searchValue);
            $this->db->group_end();
        }

        /*
        |--------------------------------------------------------------------------
        | Total setelah filter
        |--------------------------------------------------------------------------
        */
        $queryClone = clone $this->db;
        $totalRecordwithFilter = $queryClone->count_all_results();

        /*
        |--------------------------------------------------------------------------
        | Sorting & Paging
        |--------------------------------------------------------------------------
        */
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);

        $records = $this->db->get()->result();

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */
        return [
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $records
        ];
    }


public function getDataRumahKomersilRekap($postData)
{
    $draw = (int)($postData['draw'] ?? 0);
    $start = max(0, (int)($postData['start'] ?? 0));
    $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
    $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
    $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa'];
    $requested = $postData['columns'][$columnIndex]['data'] ?? '';
    $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
    $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
    $searchValue = $postData['search']['value'] ?? '';
    $searchValue = is_string($searchValue) ? trim($searchValue) : '';

    $this->scopeRumahKomersilRekap($searchValue);
    $ringkasan = $this->db->select("
        COUNT(DISTINCT komersil.id_kec, komersil.id_desa) AS total_wilayah,
        COUNT(*) AS jumlah_komplek,
        SUM(komersil.type36) AS rumah_subsidi,
        SUM(
            COALESCE(komersil.type45, 0) + COALESCE(komersil.type54, 0) +
            COALESCE(komersil.type48, 0) + COALESCE(komersil.type38, 0) +
            COALESCE(komersil.type_lain, 0)
        ) AS rumah_komersial,
        COUNT(CASE WHEN komersil.status_serah_terima = 'Disetujui' THEN 1 END) AS rekom_diterbitkan,
        COUNT(CASE WHEN komersil.status_serah_terima_psu = 'Sudah Serah Terima' THEN 1 END) AS psu_sudah,
        COUNT(CASE WHEN komersil.status_serah_terima_psu = 'Belum Serah Terima' THEN 1 END) AS psu_belum,
        SUM(
            COALESCE(komersil.luas_masjid, 0) + COALESCE(komersil.luas_musholla, 0) +
            COALESCE(komersil.luas_gareja, 0) + COALESCE(komersil.luas_paud, 0) +
            COALESCE(komersil.luas_tk, 0) + COALESCE(komersil.luas_sd, 0) +
            COALESCE(komersil.luas_smu, 0) + COALESCE(komersil.luas_tpa, 0) +
            COALESCE(komersil.luas_mda, 0) + COALESCE(komersil.luas_smp, 0) +
            COALESCE(komersil.luas_sekolah_lain, 0) + COALESCE(komersil.luas_posyandu, 0) +
            COALESCE(komersil.luas_klinik, 0) + COALESCE(komersil.luas_balai, 0) +
            COALESCE(komersil.luas_poskamling, 0) + COALESCE(komersil.luas_sanggar, 0) +

            COALESCE(komersil.luas_taman, 0) + COALESCE(komersil.luas_lapangan, 0) +
            COALESCE(komersil.luas_fasumlain, 0) + COALESCE(komersil.taman_ekologis_luas, 0) +
            COALESCE(komersil.taman_bermain_luas, 0) + COALESCE(komersil.lap_olahraga_luas, 0) +
            COALESCE(komersil.lap_multifungsi_luas, 0) + COALESCE(komersil.aspal_luas, 0) +
            COALESCE(komersil.beton_luas, 0) + COALESCE(komersil.paving_blok_luas, 0) +
            COALESCE(komersil.tanah_luas, 0) + COALESCE(komersil.drainase_beton_luas, 0) +
            COALESCE(komersil.drainase_alami_luas, 0) + COALESCE(komersil.wilayah_tergenang_luas, 0)
        ) AS luas_fasum_fasos
    ", false)->get()->row();

    /*
    |--------------------------------------------------------------------------
    | DATA
    |--------------------------------------------------------------------------
    */
    $this->db->select("
        komersil.id_kec,
        komersil.id_desa,
        kecamatan.nama_kecamatan,
        desa.nama_desa,
        GROUP_CONCAT(DISTINCT komersil.dusun SEPARATOR ', ') as dusun,

        COUNT(*) as jml_komplek,
        SUM(komersil.jumlah_rumah_keseluruhan) as jml_rumah,

        SUM(
            komersil.sumur_gali +
            komersil.sumur_bor +
            komersil.pdam +
            komersil.airlainya
        ) as air,

        SUM(
            komersil.limbah_septiktenk +
            komersil.limbah_ipal +
            komersil.limbah_lainnya
        ) as limbah,

        SUM(
            komersil.aspal +
            komersil.beton +
            komersil.paving_blok +
            komersil.tanah
        ) as jalin,

        SUM(
            komersil.drainase_beton +
            komersil.drainase_alami +
            komersil.wilayah_tergenang
        ) as dralin,

        SUM(
            komersil.bak_sampah +
            komersil.tps3 +
            komersil.sampah_lain
        ) as sampah,

        SUM(
            komersil.hidrant_apar +
            komersil.proteksi_hydrant_jumlah +
            komersil.proteksi_apar_jumlah +
            komersil.proteksi_siamese_jumlah
        ) as hidrant_apar,

        SUM(
            komersil.masjid +
            komersil.mushalla +
            komersil.gareja
        ) as ibadah,

        SUM(
            komersil.paud +
            komersil.tk +
            komersil.sd +
            komersil.smp +
            komersil.smu +
            komersil.tpa +
            komersil.mda +
            komersil.sekolah_lain
        ) as sekolah,

        SUM(komersil.lap_olah_raga + komersil.lap_olahraga_jumlah) as olga,
        SUM(komersil.posyandu) as yandu,

        SUM(
            komersil.ruko +
            komersil.toko
        ) as kmrsl
    ");

    $this->scopeRumahKomersilRekap($searchValue);

    $this->db->group_by([
        'komersil.id_kec',
        'komersil.id_desa'
    ]);

    /*
    |--------------------------------------------------------------------------
    | ORDER
    |--------------------------------------------------------------------------
    */

    $allowedColumns = [
        'nama_kecamatan',
        'nama_desa',
        'dusun',
        'jml_komplek',
        'jml_rumah'
    ];

    if (in_array($columnName, $allowedColumns)) {
        $this->db->order_by($columnName, $columnSortOrder);
    } else {
        $this->db->order_by('kecamatan.nama_kecamatan', 'ASC');
    }

    /*
    |--------------------------------------------------------------------------
    | LIMIT
    |--------------------------------------------------------------------------
    */
    if ($rowperpage != -1) {
        $this->db->limit($rowperpage, $start);
    }

    $records = $this->db->get()->result();

    /*
    |--------------------------------------------------------------------------
    | DATA TABLE
    |--------------------------------------------------------------------------
    */
    $data = [];

    foreach ($records as $r) {

        $data[] = [
            "id_kec"         => $r->id_kec,
            "id_desa"        => $r->id_desa,
            "nama_kecamatan" => $r->nama_kecamatan,
            "nama_desa"      => $r->nama_desa,
            "dusun"          => $r->dusun,
            "jml_komplek"    => $r->jml_komplek,
            "jml_rumah"      => $r->jml_rumah,
            "air"            => $r->air,
            "limbah"         => $r->limbah,
            "jalin"          => $r->jalin,
            "dralin"         => $r->dralin,
            "sampah"         => $r->sampah,
            "hidrant_apar"   => $r->hidrant_apar,
            "ibadah"         => $r->ibadah,
            "sekolah"        => $r->sekolah,
            "olga"           => $r->olga,
            "yandu"          => $r->yandu,
            "kmrsl"          => $r->kmrsl
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | TOTAL RECORD
    |--------------------------------------------------------------------------
    */
    $totalRecords = $this->db
        ->select('COUNT(DISTINCT CONCAT(id_kec,"-",id_desa)) as total')
        ->where('verif',1)
        ->get('komersil')
        ->row()
        ->total;

    return [
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecords,
        "iTotalDisplayRecords" => (int) $ringkasan->total_wilayah,
        "aaData" => $data,
        "ringkasan" => [
            "jumlah_komplek" => (int) $ringkasan->jumlah_komplek,
            "jumlah_rumah" => (int) $ringkasan->rumah_subsidi + (int) $ringkasan->rumah_komersial,
            "rumah_subsidi" => (int) $ringkasan->rumah_subsidi,
            "rumah_komersial" => (int) $ringkasan->rumah_komersial,
            "rekom_diterbitkan" => (int) $ringkasan->rekom_diterbitkan,
            "psu_sudah" => (int) $ringkasan->psu_sudah,
            "psu_belum" => (int) $ringkasan->psu_belum,
            "luas_fasum_fasos" => (float) $ringkasan->luas_fasum_fasos,
        ],
    ];
}

    private function scopeRumahKomersilRekap($searchValue)
    {
        $this->db->from('komersil')
            ->join('kecamatan', 'komersil.id_kec = kecamatan.id_kec')
            ->join('desa', 'komersil.id_desa = desa.id_desa')
            ->where('komersil.verif', 1);

        if ($searchValue !== '') {
            $this->db->group_start()
                ->like('kecamatan.nama_kecamatan', $searchValue)
                ->or_like('desa.nama_desa', $searchValue)
                ->or_like('komersil.dusun', $searchValue)
                ->group_end();
        }
    }


    public function getWilayahDesa($idKec, $idDesa)
    {
        return $this->db
            ->select('kecamatan.nama_kecamatan, desa.nama_desa')
            ->from('kecamatan')
            ->join('desa', 'desa.id_kec = kecamatan.id_kec')
            ->where('kecamatan.id_kec', $idKec)
            ->where('desa.id_desa', $idDesa)
            ->get()
            ->row();
    }

    function getRumahKomersilId($id)
    {
        $query=$this->db->query("SELECT * FROM komersil,user,kecamatan,desa WHERE  user.user_id=komersil.user_id AND user.user_id=komersil.verifikator_id AND kecamatan.id_kec=komersil.id_kec AND desa.id_desa=komersil.id_desa AND id=?", [$id]);
        return $query;
    }
    

    function updateRumahKomersil($data,$id)
    {

        $query = $this->db->update('komersil', $data, array('id'=> $id));
        return $query;
    }

    function idRumahTerkahir() {
        $query = $this->db->query('SELECT id FROM komersil ORDER BY id_rumah DESC LIMIT 1');
        return $query;
    }


    function insertRumahKomersil($data)
    {
        $query = $this->db->insert('komersil', $data);
        return $query;
    }

    function getRumahKomersilEksport()
    {
        $query=$this->db->query("SELECT kecamatan.nama_kecamatan,desa.nama_desa,komersil.dusun,(SELECT COUNT(*) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as jml_komplek,
        (SELECT SUM(jumlah_rumah_keseluruhan) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as jml_rumah,
        (SELECT SUM(sumur_gali+sumur_bor+pdam+airlainya) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as air,
        (SELECT SUM(limbah_septiktenk+limbah_ipal+limbah_lainnya) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as limbah,
        (SELECT SUM(aspal+beton+paving_blok+tanah) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as jalin,
        (SELECT SUM(drainase_beton+drainase_alami+wilayah_tergenang) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as dralin,
        (SELECT SUM(bak_sampah+tps3+sampah_lain) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as sampah,
         (SELECT SUM(hidrant_apar + proteksi_hydrant_jumlah + proteksi_apar_jumlah + proteksi_siamese_jumlah)
          FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as hidrant_apar,
         (SELECT SUM(masjid+mushalla+gareja) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as ibadah,
         (SELECT SUM(paud+tk+sd+smu+tpa+mda+smp+sekolah_lain) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as sekolah,
          (SELECT SUM(lap_olah_raga + lap_olahraga_jumlah) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as olga,
         (SELECT SUM(posyandu) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as yandu,
                 (SELECT SUM(ruko+toko) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as kmrsl
        FROM komersil, kecamatan, desa  WHERE  komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND verif=1
        ");
        return $query;
    }

    function getRumahKomersilRincianEksport()
    {
        $query=$this->db->query("SELECT *,(tk+paud) as tk_paud,(masjid+mushalla+gareja) as ibadah FROM komersil JOIN kecamatan ON(komersil.id_kec=kecamatan.id_kec) JOIN desa ON (komersil.id_desa=desa.id_desa) AND verif=1
        ");
        return $query;
    }

}
