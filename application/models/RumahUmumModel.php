<?php
class rumahUmumModel extends CI_Model {

    function getDataRumahUmum($postData)
    {
        $draw = isset($postData['draw']) ? (int) $postData['draw'] : 0;
        $start = isset($postData['start']) ? max((int) $postData['start'], 0) : 0;
        $rowperpage = isset($postData['length']) ? (int) $postData['length'] : 20;
        $rowperpage = $rowperpage > 0 ? min($rowperpage, 100) : 20;
        $columnIndex = isset($postData['order'][0]['column']) ? (int) $postData['order'][0]['column'] : 0;
        $columnSortOrder = isset($postData['order'][0]['dir']) && strtolower($postData['order'][0]['dir']) === 'desc' ? 'desc' : 'asc';
        $searchValue = isset($postData['search']['value']) ? trim($postData['search']['value']) : '';

        $orderColumns = array(
            'nama_kecamatan' => 'k.nama_kecamatan',
            'nama_desa' => 'd.nama_desa',
            'id_rumah' => 'r.id_rumah',
            'nama' => 'r.nama',
            'alamat' => 'r.alamat',
            'status' => 'r.status',
            'id' => 'r.id',
        );

        $requestedColumn = isset($postData['columns'][$columnIndex]['data']) ? $postData['columns'][$columnIndex]['data'] : 'nama_kecamatan';
        $columnName = isset($orderColumns[$requestedColumn]) ? $orderColumns[$requestedColumn] : 'k.nama_kecamatan';

        $applyBaseQuery = function() {
            $this->db->from('rumah r');
            $this->db->join('kecamatan k', 'r.id_kec = k.id_kec', 'inner');
            $this->db->join('desa d', 'r.id_desa = d.id_desa', 'inner');
            $this->db->where('r.verif', 1);
        };

        $applySearch = function($searchValue) {
            if ($searchValue === '') {
                return;
            }

            $this->db->group_start();
            $this->db->like('k.nama_kecamatan', $searchValue);
            $this->db->or_like('d.nama_desa', $searchValue);
            $this->db->or_like('r.id_rumah', $searchValue);
            $this->db->or_like('r.nama', $searchValue);
            $this->db->or_like('r.alamat', $searchValue);
            $this->db->group_end();
        };

        ## Total number of records without filtering
        $this->db->from('rumah r');
        $this->db->where('r.verif', 1);
        $totalRecords = $this->db->count_all_results();

        ## Total number of record with filtering
        $this->db->select('COUNT(r.id) as allcount', false);
        $applyBaseQuery();
        $applySearch($searchValue);
        $records = $this->db->get()->result();
        $totalRecordwithFilter = isset($records[0]) ? (int) $records[0]->allcount : 0;

        ## Fetch records
        $this->db->select('r.id, r.id_rumah, r.nama, r.alamat, r.status, k.nama_kecamatan, d.nama_desa');
        $applyBaseQuery();
        $applySearch($searchValue);
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get()->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){

            if($record->status=='1') {
                $statusnya='RLH';
            } else {
                $statusnya='RTLH';
            }


            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "id_rumah"=>$record->id_rumah,
                "nama"=>$record->nama,
                "alamat"=>$record->alamat,
                "status"=>$statusnya,
                "id" =>$record->id
            ); 
        }

        ## Response
        $response = array(
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalRecordwithFilter,
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "data" => $data,
            "aaData" => $data
        );

        return $response; 
    }

    

    function getRumahUmumExprot()
    {
        $query=$this->db->query("SELECT * FROM rumah,kecamatan,desa WHERE  kecamatan.id_kec=rumah.id_kec AND desa.id_desa=rumah.id_desa AND verif=1");
        return $query;
    }


    function getRumahUmumId($id)
    {
        $this->db->select('r.*, k.nama_kecamatan, d.nama_desa, surveyor.username as surveyor, verifikator.username as verifikator');
        $this->db->from('rumah r');
        $this->db->join('kecamatan k', 'r.id_kec = k.id_kec', 'inner');
        $this->db->join('desa d', 'r.id_desa = d.id_desa', 'inner');
        $this->db->join('user surveyor', 'surveyor.user_id = r.user_id', 'left');
        $this->db->join('user verifikator', 'verifikator.user_id = r.verifikator_id', 'left');
        $this->db->where('r.id', $id);
        $this->db->where('r.verif', 1);
        $this->db->limit(1);
        return $this->db->get();
    }
    

    function updateRumahUmum($data,$id)
    {

        $query = $this->db->update('rumah', $data, array('id'=> $id));
        return $query;
    }

    function idRumahTerkahir() {
        $query = $this->db->query('SELECT id FROM rumah ORDER BY id DESC LIMIT 1');
        return $query;
    }


    function insertRumahUmum($data)
    {
        $query = $this->db->insert('rumah', $data);
        return $query;
    }

    //swadaya
    function getTahun() {
        $query = $this->db->query('SELECT tahun FROM swadaya  GROUP BY tahun ORDER BY tahun ASC');
        return $query;
    }

    // function getTahunData($x) {
    //     $query = $this->db->query("SELECT id, rumah.id_desa,rumah.id_kec,nama_kecamatan,
    //                                 nama_desa, swadaya.tahun,
    //                                  (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBD Kab' AND jenis='Pembangunan Baru' ) as APBDKABPB,
    //                                 (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBD Kab' AND jenis='Peningkatan Kualitas' ) as APBDKABPK,
    //                                  (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBD Prov' AND jenis='Pembangunan Baru' AND program='Reguler' ) as APBDPROVRPB,
    //                                   (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBD Prov' AND jenis='Peningkatan Kualitas' AND program='Reguler' ) as APBDPROVRPK,
    //                                    (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBD Prov' AND jenis='Pembangunan Baru' AND program='Bankeu' ) as APBDPROVBPB,
    //                                     (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBD Prov' AND jenis='Peningkatan Kualitas' AND program='Bankeu' ) as APBDPROVBPK,

    //                                      (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBN' AND jenis='Pembangunan Baru' AND program='Reguler' ) as APBNRPB,
    //                                       (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBN' AND jenis='Peningkatan Kualitas' AND program='Reguler' ) as APBNRPK,
    //                                        (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBN' AND jenis='Pembangunan Baru' AND program='DAK' ) as APBNDPB,
    //                                         (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBN' AND jenis='Peningkatan Kualitas' AND program='DAK' ) as APBNDPK,
    //                                          (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBN' AND jenis='Pembangunan Baru' AND program='LOAN BSPS' ) as APBNPPB,
    //                                           (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBN' AND jenis='Peningkatan Kualitas' AND program='LOAN BSPS' ) as APBNPPK,
    //                                            (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBN' AND jenis='Pembangunan Baru' AND program='LOAN BPPS' ) as APBNSPB,
    //                                             (SELECT COUNT(*) FROM swadaya r1 WHERE r1.id_rumah=rumah.id AND r1.sumber_dana='APBN' AND jenis='Peningkatan Kualitas' AND program='LOAN BPPS' ) as APBNSPK
    //                                 FROM  rumah, kecamatan,desa,swadaya WHERE  (rumah.id_kec=kecamatan.id_kec) AND rumah.id_desa=desa.id_desa AND swadaya.id_rumah=rumah.id AND  swadaya.tahun=?", [$x]);
    //     return $query;
    // }
    
    function getTahunData($x)
    {
        $sql = "
        SELECT
            r.id_desa,
            r.id_kec,
            k.nama_kecamatan,
            d.nama_desa,
            s.tahun,

            SUM(CASE WHEN s.sumber_dana='APBD Kab'
                    AND s.jenis='Pembangunan Baru'
                    THEN 1 ELSE 0 END) AS APBDKABPB,

            SUM(CASE WHEN s.sumber_dana='APBD Kab'
                    AND s.jenis='Peningkatan Kualitas'
                    THEN 1 ELSE 0 END) AS APBDKABPK,

            SUM(CASE WHEN s.sumber_dana='APBD Prov'
                    AND s.program='Reguler'
                    AND s.jenis='Pembangunan Baru'
                    THEN 1 ELSE 0 END) AS APBDPROVRPB,

            SUM(CASE WHEN s.sumber_dana='APBD Prov'
                    AND s.program='Reguler'
                    AND s.jenis='Peningkatan Kualitas'
                    THEN 1 ELSE 0 END) AS APBDPROVRPK,

            SUM(CASE WHEN s.sumber_dana='APBD Prov'
                    AND s.program='Bankeu'
                    AND s.jenis='Pembangunan Baru'
                    THEN 1 ELSE 0 END) AS APBDPROVBPB,

            SUM(CASE WHEN s.sumber_dana='APBD Prov'
                    AND s.program='Bankeu'
                    AND s.jenis='Peningkatan Kualitas'
                    THEN 1 ELSE 0 END) AS APBDPROVBPK,

            SUM(CASE WHEN s.sumber_dana='APBN'
                    AND s.program='Reguler'
                    AND s.jenis='Pembangunan Baru'
                    THEN 1 ELSE 0 END) AS APBNRPB,

            SUM(CASE WHEN s.sumber_dana='APBN'
                    AND s.program='Reguler'
                    AND s.jenis='Peningkatan Kualitas'
                    THEN 1 ELSE 0 END) AS APBNRPK,

            SUM(CASE WHEN s.sumber_dana='APBN'
                    AND s.program='DAK'
                    AND s.jenis='Pembangunan Baru'
                    THEN 1 ELSE 0 END) AS APBNDPB,

            SUM(CASE WHEN s.sumber_dana='APBN'
                    AND s.program='DAK'
                    AND s.jenis='Peningkatan Kualitas'
                    THEN 1 ELSE 0 END) AS APBNDPK,

            SUM(CASE WHEN s.sumber_dana='APBN'
                    AND s.program='LOAN BSPS'
                    AND s.jenis='Pembangunan Baru'
                    THEN 1 ELSE 0 END) AS APBNPPB,

            SUM(CASE WHEN s.sumber_dana='APBN'
                    AND s.program='LOAN BSPS'
                    AND s.jenis='Peningkatan Kualitas'
                    THEN 1 ELSE 0 END) AS APBNPPK,

            SUM(CASE WHEN s.sumber_dana='APBN'
                    AND s.program='LOAN BPPS'
                    AND s.jenis='Pembangunan Baru'
                    THEN 1 ELSE 0 END) AS APBNSPB,

            SUM(CASE WHEN s.sumber_dana='APBN'
                    AND s.program='LOAN BPPS'
                    AND s.jenis='Peningkatan Kualitas'
                    THEN 1 ELSE 0 END) AS APBNSPK

        FROM rumah r
        JOIN kecamatan k ON r.id_kec = k.id_kec
        JOIN desa d ON r.id_desa = d.id_desa
        JOIN swadaya s ON s.id_rumah = r.id

        WHERE s.tahun = ?

        GROUP BY
            r.id_desa,
            r.id_kec,
            k.nama_kecamatan,
            d.nama_desa,
            s.tahun
        ";

        return $this->db->query($sql, array($x));
    }

    function getDataRTLH($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'nik' => 'nik', 'alamat' => 'alamat'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) AND rumah.status=0 AND verif=1')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $records = $this->db->get('rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) AND rumah.status=0 AND verif=1')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) AND rumah.status=0 AND verif=1')->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){


            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "id_rumah"=>$record->id_rumah,
                "nama"=>$record->nama,
                "nik"=>$record->nik,
                "alamat"=>$record->alamat,
                "id" =>$record->id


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

    function getrtlhid($id)
    {
        $query=$this->db->query("SELECT * FROM rumah,kecamatan,desa WHERE  kecamatan.id_kec=rumah.id_kec AND desa.id_desa=rumah.id_desa AND id=? AND status=0 ", [$id]);
        return $query;
    }
    
    function updateSwadaya($idRumah)
    {

        $query = $this->db->query("UPDATE rumah SET status=1,swadaya=1 WHERE id=?", [$idRumah]);
        return $query;
    }

    function insertSwadaya($data)
    {

        $query = $this->db->insert('swadaya', $data);
        return  $query;
    }
    function exportExcelPembangunanBaru()
    {
        $query=$this->db->query("SELECT * FROM rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) JOIN swadaya ON (rumah.id=swadaya.id_rumah) AND rumah.swadaya=1 AND swadaya.jenis Like '%Pembangunan%'");
        return $query;
    }
    function exportExcelPeningkatan()
    {
        $query=$this->db->query("SELECT * FROM rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) JOIN swadaya ON (rumah.id=swadaya.id_rumah) AND rumah.swadaya=1 AND swadaya.jenis Like '%Peningkatan%'");
        return $query;
    }

    function exportExcelRTLH()
    {
        $query=$this->db->query("SELECT * FROM  rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) AND rumah.status=0 AND rumah.verif=1");
        return $query;
    }
    
        function exportExcelMasterData()
    {
        $baseQuery = $this->masterDataBaseQuery();
        return $this->db->query("
            SELECT *
            FROM ({$baseQuery}) master_data
            ORDER BY nama_kecamatan ASC, nama_desa ASC
        ");

        $query=$this->db->query("SELECT id_desa,id_kec,nama_kecamatan,
                                    nama_desa, 
                                    SUM(total_rumah) as total_rumah, 
                                    SUM(total_imb) as total_imb, 
                                    SUM(jumlah_rumah_umum) as jumlah_rumah_umum, 
                                    SUM(rumah_rlh) as rumah_rlh,
                                    SUM(rumah_rtlh) as rumah_rtlh, 
                                    SUM(rumah_lontiok) as rumah_lontiok, 
                                    SUM(rumah_pabung) as rumah_pabung, 
                                    SUM(jumlah_komplek_komersil) as jumlah_komplek_komersil, 
                                    SUM(rumah_rumah_komersil) as rumah_rumah_komersil, 
                                    SUM(swadaya_rlh) as swadaya_rlh, 
                                    SUM(swadaya_bedah) as swadaya_bedah, 
                                    SUM(rumah_susun) as rumah_susun, 
                                    SUM(rumah_khusus) as rumah_khusus, 
                                    SUM(rumah_bencana) as rumah_bencana  FROM (
                                    SELECT id, rumah.id_desa,rumah.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    (SELECT COUNT(*) FROM rumah r1 WHERE r1.id_kec=kecamatan.id_kec AND r1.id_desa=desa.id_desa AND r1.verif=1 ) as total_rumah , 
                                    (SELECT COUNT(*) FROM rumah r2 WHERE r2.id_kec=kecamatan.id_kec AND r2.id_desa=desa.id_desa AND r2.imb is not null AND r2.verif=1 ) as total_imb, 
                                    (SELECT COUNT(*) FROM rumah r3 WHERE r3.id_kec=kecamatan.id_kec AND r3.id_desa=desa.id_desa AND r3.verif=1 ) as jumlah_rumah_umum, 
                                    (SELECT COUNT(*) FROM rumah r4 WHERE r4.id_kec=kecamatan.id_kec AND r4.id_desa=desa.id_desa AND r4.status=1 AND r4.verif=1 )as rumah_rlh,
                                    (SELECT COUNT(*) FROM rumah r5 WHERE r5.id_kec=kecamatan.id_kec AND r5.id_desa=desa.id_desa AND r5.status=0 AND r5.verif=1 ) as rumah_rtlh, 
                                    0 as rumah_lontiok, 
                                    0 as rumah_pabung, 
                                    0 as jumlah_komplek_komersil, 
                                    0 as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  rumah, kecamatan,desa WHERE  (rumah.id_kec=kecamatan.id_kec) AND rumah.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 

                                    UNION ALL 
                                    SELECT id,tradisional.id_desa,tradisional.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0 as total_rumah, 
                                    0 as total_imb, 
                                    0 as jumlah_rumah_umum, 
                                    0 as rumah_rlh, 
                                    0 as rumah_rtlh, 
                                    (SELECT COUNT(*) FROM tradisional  WHERE tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND jenis like '%lontiok%' ) as rumah_lontiok , 
                                    (SELECT COUNT(*) FROM tradisional  WHERE tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND  jenis like '%pabung 5%' ) as rumah_pabung , 
                                    0 as jumlah_komplek_komersil, 
                                    0 as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  tradisional, kecamatan,desa WHERE  (tradisional.id_kec=kecamatan.id_kec) AND tradisional.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                    
                                    UNION ALL 
                                    SELECT id,komersil.id_desa,komersil.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0 as total_rumah, 
                                    0 as total_imb, 
                                    0 as jumlah_rumah_umum, 
                                    0 as rumah_rlh, 
                                    0 as rumah_rtlh, 
                                    0 as rumah_lontiok , 
                                    0 as rumah_pabung , 
                                     (SELECT COUNT(*) FROM komersil  WHERE komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa ) as jumlah_komplek_komersil , 
                                    (SELECT SUM(jumlah_rumah_keseluruhan) FROM komersil  WHERE komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa ) as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  komersil, kecamatan,desa WHERE  (komersil.id_kec=kecamatan.id_kec) AND komersil.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                    UNION ALL
                                    SELECT id, rumah.id_desa,rumah.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0  as total_rumah , 
                                    0  as total_imb, 
                                    0  as jumlah_rumah_umum, 
                                    0 as rumah_rlh,
                                    0  as rumah_rtlh, 
                                    0 as rumah_lontiok, 
                                    0 as rumah_pabung, 
                                    0 as jumlah_komplek_komersil, 
                                    0 as rumah_rumah_komersil, 
                                    (SELECT COUNT(*) FROM rumah r10, swadaya s WHERE  s.id_rumah= r10.id AND r10.id_kec=kecamatan.id_kec AND r10.id_desa=desa.id_desa AND r10.verif=1 AND swadaya=1 AND s.jenis like '%Pembangunan%' ) as  swadaya_rlh, 
                                     (SELECT COUNT(*) FROM rumah r11, swadaya s WHERE  s.id_rumah= r11.id AND r11.id_kec=kecamatan.id_kec AND r11.id_desa=desa.id_desa AND r11.verif=1 AND swadaya=1 AND s.jenis like '%peningkatan%') as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  rumah, kecamatan,desa WHERE  (rumah.id_kec=kecamatan.id_kec) AND rumah.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                  
                                    UNION ALL 
                                    SELECT id,susun.id_desa,susun.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0 as total_rumah, 
                                    0 as total_imb, 
                                    0 as jumlah_rumah_umum, 
                                    0 as rumah_rlh, 
                                    0 as rumah_rtlh, 
                                    0 as rumah_lontiok , 
                                    0 as rumah_pabung , 
                                    0 as jumlah_komplek_komersil , 
                                    0 as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                       (SELECT COUNT(*) FROM susun  WHERE susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa ) as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  susun, kecamatan,desa WHERE  (susun.id_kec=kecamatan.id_kec) AND susun.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                    UNION ALL 
                                    SELECT id,khusus.id_desa,khusus.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0 as total_rumah, 
                                    0 as total_imb, 
                                    0 as jumlah_rumah_umum, 
                                    0 as rumah_rlh, 
                                    0 as rumah_rtlh, 
                                    0 as rumah_lontiok , 
                                    0 as rumah_pabung , 
                                    0 as jumlah_komplek_komersil , 
                                    0 as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                       (SELECT COUNT(*) FROM khusus  WHERE khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa )  as rumah_khusus, 
                                    0 as rumah_bencana FROM  khusus, kecamatan,desa WHERE  (khusus.id_kec=kecamatan.id_kec) AND khusus.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 

                                    UNION ALL
                                    SELECT id, rumah.id_desa,rumah.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0  as total_rumah , 
                                    0  as total_imb, 
                                    0  as jumlah_rumah_umum, 
                                    0 as rumah_rlh,
                                    0  as rumah_rtlh, 
                                    0 as rumah_lontiok, 
                                    0 as rumah_pabung, 
                                    0 as jumlah_komplek_komersil, 
                                    0 as rumah_rumah_komersil, 
                                    0 as  swadaya_rlh, 
                                     0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    (SELECT COUNT(*) FROM rumah r10, rumah_bencana s WHERE  s.id_rumah= r10.id AND r10.id_kec=kecamatan.id_kec AND r10.id_desa=desa.id_desa AND r10.verif=1 ) as rumah_bencana 
                                    FROM  rumah, kecamatan,desa WHERE  (rumah.id_kec=kecamatan.id_kec) AND rumah.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                    
                                    )  AS total GROUP BY nama_kecamatan,nama_desa");
        return $query;


                                    
    }



    //swadaya pembangunan baru
    function getDataPembangunanBaru($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'nik' => 'nik', 'alamat' => 'alamat', 'tahun' => 'tahun', 'sumber_dana' => 'sumber_dana'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) JOIN swadaya ON (rumah.id=swadaya.id_rumah) AND rumah.swadaya=1 AND swadaya.jenis Like "%Pembangunan%"')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $records = $this->db->get('rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) JOIN swadaya ON (rumah.id=swadaya.id_rumah) AND rumah.swadaya=1 AND swadaya.jenis Like "%Pembangunan%"')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) JOIN swadaya ON (rumah.id=swadaya.id_rumah) AND rumah.swadaya=1 AND swadaya.jenis Like "%Pembangunan%"')->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){

            if($record->status_swadaya=='0') {
                $statusnya='<p style="color:red;">Proses</p>';
            } else {
                $statusnya='<p style="color:green;">Selesai</p>';
            }

            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "id_rumah"=>$record->id_rumah,
                "nama"=>$record->nama,
                "nik"=>$record->nik,
                "alamat"=>$record->alamat,
                "tahun"=>$record->tahun,
                "jumlah_dana"=>number_format($record->jumlah_dana,0, ',', '.'),
                "sumber_dana"=>$record->sumber_dana,
                "status_swadaya"=>$statusnya,
                "id" =>$record->id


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
    function getPembangunanBaruId($id)
    {
        $query=$this->db->query("SELECT rumah.*,swadaya.id_detail,swadaya.jenis,swadaya.jumlah_dana,swadaya.tahun,swadaya.sumber_dana,swadaya.program,swadaya.fotobaru1, swadaya.fotobaru2, swadaya.fotobaru3, swadaya.fotobaru4,swadaya.status_swadaya,desa.nama_desa,kecamatan.nama_kecamatan FROM rumah,kecamatan,desa,swadaya WHERE  kecamatan.id_kec=rumah.id_kec AND desa.id_desa=rumah.id_desa AND swadaya.id_rumah=rumah.id AND rumah.id = ? AND LOWER(TRIM(swadaya.jenis)) = LOWER(?)", [$id, "Pembangunan Baru"]);
        return $query;
    }

    function UpdatePembangananBaruProses($data,$id)
    {
        $query = $this->db->update('swadaya', $data, array('id_rumah'=> $id));
        return $query;  
    }


    //swadaya peningkatan kualitas
    
     function getDataPeningkatanKualitas($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'nik' => 'nik', 'alamat' => 'alamat', 'tahun' => 'tahun', 'sumber_dana' => 'sumber_dana'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) JOIN swadaya ON (rumah.id=swadaya.id_rumah) AND rumah.swadaya=1 AND swadaya.jenis LIKE "%Peningkatan%"')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $records = $this->db->get('rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) JOIN swadaya ON (rumah.id=swadaya.id_rumah) AND rumah.swadaya=1 AND swadaya.jenis LIKE "%Peningkatan%"')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('rumah  JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec)  JOIN desa ON (rumah.id_desa=desa.id_desa) JOIN swadaya ON (rumah.id=swadaya.id_rumah) AND rumah.swadaya=1 AND swadaya.jenis LIKE "%Peningkatan%"')->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){

            if($record->status_swadaya=='0') {
                $statusnya='<p style="color:red;">Proses</p>';
            } else {
                $statusnya='<p style="color:green;">Selesai</p>';
            }

            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "id_rumah"=>$record->id_rumah,
                "nama"=>$record->nama,
                "nik"=>$record->nik,
                "alamat"=>$record->alamat,
                "tahun"=>$record->tahun,
                "jumlah_dana"=>number_format($record->jumlah_dana,0, ',', '.'),
                "sumber_dana"=>$record->sumber_dana,
                "status_swadaya"=>$statusnya,
                "id" =>$record->id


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
    function getPeningkatanKualitasId($id)
    {
        $query=$this->db->query("SELECT rumah.*,swadaya.id_detail,swadaya.jenis,swadaya.jumlah_dana,swadaya.tahun,swadaya.sumber_dana,swadaya.program,swadaya.fotobaru1, swadaya.fotobaru2, swadaya.fotobaru3, swadaya.fotobaru4,swadaya.status_swadaya,desa.nama_desa,kecamatan.nama_kecamatan FROM rumah,kecamatan,desa,swadaya WHERE  kecamatan.id_kec=rumah.id_kec AND desa.id_desa=rumah.id_desa AND swadaya.id_rumah=rumah.id AND rumah.id = ? AND LOWER(TRIM(swadaya.jenis)) = LOWER(?)", [$id, "Peningkatan Kualitas"]);
        return $query;
    }

    //terdampakbencana
    function getDataRumahBencana($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['jenis_bencana' => 'jenis_bencana', 'tahun_kejadian' => 'tahun_kejadian', 'nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'rw' => 'rw', 'rt' => 'rt', 'alamat' => 'alamat', 'nama' => 'nama', 'nik' => 'nik', 'aksi' => 'id_bencana'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'jenis_bencana') : 'jenis_bencana';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');

        $this->db->where('(rumah.id=rumah_bencana.id_rumah) AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND verif=1', null, false);
        $records = $this->db->get('rumah,rumah_bencana, kecamatan,desa')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->where('(rumah.id=rumah_bencana.id_rumah) AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND verif=1', null, false);
        $records = $this->db->get('rumah,rumah_bencana, kecamatan,desa')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $this->db->where("(rumah.id=rumah_bencana.id_rumah) AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND verif=1", null, false);
        $records = $this->db->get("rumah,rumah_bencana, kecamatan,desa")->result();

        $data = array();
        $mbr='-';
        $nonmbr='-';

        $milik='-';
        $sewa='-';
        $lain='-';
        $ringan='-';
        $sedang='-';
        $berat='-';

        foreach($records as $record ){
            
            if($record->kondisi_ekonomi=='MBR') {
                $mbr='YA';
            } else {
                $nonmbr='YA';
            }

            if($record->kepemilikan=='Sendiri') {
                $milik='YA';
            } else if ($record->kepemilikan=='Sewa') {
                $sewa='YA';
            } else {
                $lain='YA';
            }

            if($record->tingkat_kerusakan=='Rusak Ringan') {
                $ringan='YA';
                $sedang='-';
                $berat='-';
            } else if ($record->tingkat_kerusakan=='Rusak Sedang') {
                $ringan='-';
                $sedang='YA';
                $berat='-';
            } else  if  ($record->tingkat_kerusakan=='Rusak Berat') {
                $ringan='-';
                $sedang='-';
                $berat='YA';
            }



            $data[] = array( 
                "jenis_bencana"=>$record->jenis_bencana,
                "tahun_kejadian"=>$record->tahun_kejadian,
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "rw"=>$record->rw,
                "rt"=>$record->rt,
                "alamat"=>$record->alamat,
                "nama"=>$record->nama,
                "nik"=>$record->nik,
                "jumlahKK"=>$record->jumlah_kk,
                "mbr"=>$mbr,
                "non_mbr"=>$nonmbr,

                "rusak_ringan"=>$ringan,
                "rusak_sedang"=>$sedang,
                "rusak_berat"=>$berat,
                "milik"=>$milik,
                "sewa"=>$sewa,
                "lain"=>$lain,

                "aksi" =>$record->id_bencana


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

    function getDataRumahBencanaRekap($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'jenis_bencana' => 'jenis_bencana', 'tahun_kejadian' => 'tahun_kejadian', 'rusak_sedang' => 'rusak_sedang', 'rusak_ringan' => 'rusak_ringan', 'rusak_berat' => 'rusak_berat', 'rencana_penanganan' => 'pelayanan_diberikan'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        $grouped = function () {
            $this->db->select("k.nama_kecamatan, d.nama_desa, b.jenis_bencana, b.tahun_kejadian, b.pelayanan_diberikan,
                SUM(CASE WHEN b.tingkat_kerusakan = 'Rusak Berat' THEN 1 ELSE 0 END) AS rusak_berat,
                SUM(CASE WHEN b.tingkat_kerusakan = 'Rusak Sedang' THEN 1 ELSE 0 END) AS rusak_sedang,
                SUM(CASE WHEN b.tingkat_kerusakan = 'Rusak Ringan' THEN 1 ELSE 0 END) AS rusak_ringan", false);
            $this->db->from('rumah r');
            $this->db->join('kecamatan k', 'r.id_kec = k.id_kec');
            $this->db->join('desa d', 'r.id_desa = d.id_desa');
            $this->db->join('rumah_bencana b', 'b.id_rumah = r.id');
            $this->db->where('r.verif', 1);
            $this->db->group_by(['k.id_kec', 'd.id_desa', 'k.nama_kecamatan', 'd.nama_desa',
                'b.jenis_bencana', 'b.tahun_kejadian', 'b.pelayanan_diberikan']);
            return $this->db->get_compiled_select();
        };
        $sql = $grouped();
        $from = '(' . $sql . ') AS rekap';
        $totalRecords = $this->db->count_all_results($from);

        $filter = function () use ($searchValue) {
            if ($searchValue !== '') {
                $this->db->group_start();
                $this->db->like('nama_kecamatan', $searchValue);
                $this->db->or_like('nama_desa', $searchValue);
                $this->db->or_like('jenis_bencana', $searchValue);
                $this->db->or_like('pelayanan_diberikan', $searchValue);
                $this->db->group_end();
            }
        };
        $filter();
        $totalRecordwithFilter = $this->db->count_all_results($from);
        $filter();
        $records = $this->db->order_by($columnName, $columnSortOrder)
            ->limit($rowperpage, $start)->get($from)->result();

        $data = array();


        foreach($records as $record ){
            


            $data[] = array( 
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "jenis_bencana"=>$record->jenis_bencana,
                "tahun_kejadian"=>$record->tahun_kejadian,
                "rusak_sedang"=>$record->rusak_sedang,
                "rusak_ringan"=>$record->rusak_ringan,
                "rusak_berat"=>$record->rusak_berat,
                "rencana_penanganan"=>$record->pelayanan_diberikan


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

    function getDataRumaBencanaTangani($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'nik' => 'nik', 'alamat' => 'alamat', 'tahun_terlayani' => 'tahun_terlayani', 'jumlah_dana' => 'jumlah_dana', 'sumber_dana' => 'sumber_dana', 'id_bencana' => 'id_bencana'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('rumah')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $records = $this->db->get('rumah')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $this->db->where("(rumah.id=rumah_bencana.id_rumah) AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND verif=1 AND status_pelayanan='Terlayani'", null, false);
        $records = $this->db->get("rumah,rumah_bencana, kecamatan,desa")->result();

        $data = array();
        $mbr='';
        $nonmbr='';

        $milik='-';
        $sewa='-';
        $lain='-';
        $ringan='-';
        $sedang='-';
        $berat='-';

        foreach($records as $record ){
            


            $data[] = array( 
            
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "id_rumah"=>$record->id_rumah,
                "nama"=>$record->nama,
                "nik"=>$record->nik,
                "alamat"=>$record->alamat,
                "tahun_terlayani"=>$record->tahun_terlayani,
                "jumlah_dana"=>$record->jumlah_dana,
                "sumber_dana"=>$record->sumber_dana,
                "id_bencana"=>$record->id_bencana,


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



    function getrumahterdampakbencanaid($id)
    {
        $query=$this->db->query("SELECT * FROM rumah,rumah_bencana,kecamatan,desa WHERE  kecamatan.id_kec=rumah.id_kec AND desa.id_desa=rumah.id_desa AND rumah_bencana.id_rumah=rumah.id AND id_bencana=? AND verif=1", [$id]);
        return $query;
    }

    function updateterdampakbencana($data,$id)
    {
        $query = $this->db->update('rumah_bencana', $data, array('id_bencana'=> $id));
        return $query;  
    }

    //masterData
    private function masterDataBaseQuery()
    {
        return "
        SELECT
            d.id_desa,
            k.id_kec,
            k.nama_kecamatan,
            d.nama_desa,

            COALESCE(r.total_rumah,0) total_rumah,
            COALESCE(r.total_imb,0) total_imb,
            COALESCE(r.jumlah_rumah_umum,0) jumlah_rumah_umum,
            COALESCE(r.rumah_rlh,0) rumah_rlh,
            COALESCE(r.rumah_rtlh,0) rumah_rtlh,

            COALESCE(t.rumah_lontiok,0) rumah_lontiok,
            COALESCE(t.rumah_pabung,0) rumah_pabung,

            COALESCE(c.jumlah_komplek_komersil,0) jumlah_komplek_komersil,
            COALESCE(c.rumah_rumah_komersil,0) rumah_rumah_komersil,

            COALESCE(s.swadaya_rlh,0) swadaya_rlh,
            COALESCE(s.swadaya_bedah,0) swadaya_bedah,

            COALESCE(rs.rumah_susun,0) rumah_susun,
            COALESCE(kh.rumah_khusus,0) rumah_khusus,
            COALESCE(rb.rumah_bencana,0) rumah_bencana

        FROM desa d
        JOIN kecamatan k
            ON k.id_kec = d.id_kec

        LEFT JOIN (
            SELECT
                id_kec,
                id_desa,
                COUNT(*) total_rumah,
                SUM(CASE WHEN imb IS NOT NULL AND imb <> '' THEN 1 ELSE 0 END) total_imb,
                COUNT(*) jumlah_rumah_umum,
                SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) rumah_rlh,
                SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) rumah_rtlh
            FROM rumah
            WHERE verif = 1
            GROUP BY id_kec,id_desa
        ) r
            ON r.id_kec = k.id_kec
            AND r.id_desa = d.id_desa

        LEFT JOIN (
            SELECT
                id_kec,
                id_desa,
                SUM(CASE WHEN jenis LIKE '%lontiok%' THEN 1 ELSE 0 END) rumah_lontiok,
                SUM(CASE WHEN jenis LIKE '%pabung%' THEN 1 ELSE 0 END) rumah_pabung
            FROM tradisional
            WHERE verif = 1
            GROUP BY id_kec,id_desa
        ) t
            ON t.id_kec = k.id_kec
            AND t.id_desa = d.id_desa

        LEFT JOIN (
            SELECT
                id_kec,
                id_desa,
                COUNT(*) jumlah_komplek_komersil,
                SUM(jumlah_rumah_keseluruhan) rumah_rumah_komersil
            FROM komersil
            WHERE verif = 1
            GROUP BY id_kec,id_desa
        ) c
            ON c.id_kec = k.id_kec
            AND c.id_desa = d.id_desa

        LEFT JOIN (
            SELECT
                r.id_kec,
                r.id_desa,
                SUM(CASE WHEN s.jenis LIKE '%Pembangunan%' THEN 1 ELSE 0 END) swadaya_rlh,
                SUM(CASE WHEN s.jenis LIKE '%peningkatan%' THEN 1 ELSE 0 END) swadaya_bedah
            FROM rumah r
            JOIN swadaya s
                ON s.id_rumah = r.id
            WHERE r.verif = 1
            GROUP BY r.id_kec,r.id_desa
        ) s
            ON s.id_kec = k.id_kec
            AND s.id_desa = d.id_desa

        LEFT JOIN (
            SELECT
                id_kec,
                id_desa,
                COUNT(*) rumah_susun
            FROM susun
            WHERE verif = 1
            GROUP BY id_kec,id_desa
        ) rs
            ON rs.id_kec = k.id_kec
            AND rs.id_desa = d.id_desa

        LEFT JOIN (
            SELECT
                id_kec,
                id_desa,
                COUNT(*) rumah_khusus
            FROM khusus
            WHERE verif = 1
            GROUP BY id_kec,id_desa
        ) kh
            ON kh.id_kec = k.id_kec
            AND kh.id_desa = d.id_desa

        LEFT JOIN (
            SELECT
                r.id_kec,
                r.id_desa,
                COUNT(*) rumah_bencana
            FROM rumah r
            JOIN rumah_bencana b
                ON b.id_rumah = r.id
            WHERE r.verif = 1
            GROUP BY r.id_kec,r.id_desa
        ) rb
            ON rb.id_kec = k.id_kec
            AND rb.id_desa = d.id_desa
    ";
    }

    private function masterDataSearchWhere($searchValue, $useSourceAlias = true)
    {
        if ($searchValue === '') {
            return '';
        }

        $searchValue = $this->db->escape_like_str($searchValue);
        $kecamatanColumn = $useSourceAlias ? 'k.nama_kecamatan' : 'nama_kecamatan';
        $desaColumn = $useSourceAlias ? 'd.nama_desa' : 'nama_desa';

        return "
            WHERE
            {$kecamatanColumn} LIKE '%{$searchValue}%' ESCAPE '!'
            OR {$desaColumn} LIKE '%{$searchValue}%' ESCAPE '!'
        ";
    }

    function getMasterDataSummary()
    {
        $baseQuery = $this->masterDataBaseQuery();
        $query = $this->db->query("
            SELECT
                COUNT(*) total_wilayah,
                COALESCE(SUM(total_rumah),0) total_rumah,
                COALESCE(SUM(total_imb),0) total_imb,
                COALESCE(SUM(jumlah_rumah_umum),0) jumlah_rumah_umum,
                COALESCE(SUM(rumah_rlh),0) rumah_rlh,
                COALESCE(SUM(rumah_rtlh),0) rumah_rtlh,
                COALESCE(SUM(rumah_lontiok),0) rumah_lontiok,
                COALESCE(SUM(rumah_pabung),0) rumah_pabung,
                COALESCE(SUM(rumah_lontiok + rumah_pabung),0) rumah_tradisional,
                COALESCE(SUM(jumlah_komplek_komersil),0) jumlah_komplek_komersil,
                COALESCE(SUM(rumah_rumah_komersil),0) rumah_komersil,
                COALESCE(SUM(swadaya_rlh),0) swadaya_rlh,
                COALESCE(SUM(swadaya_bedah),0) swadaya_bedah,
                COALESCE(SUM(swadaya_rlh + swadaya_bedah),0) rumah_swadaya,
                COALESCE(SUM(rumah_susun),0) rumah_susun,
                COALESCE(SUM(rumah_khusus),0) rumah_khusus,
                COALESCE(SUM(rumah_bencana),0) rumah_bencana
            FROM ({$baseQuery}) master_data
        ");

        return $query->row();
    }

    function getDataMaster($postData)
    {
        $draw = isset($postData['draw']) ? (int) $postData['draw'] : 0;
        $start = isset($postData['start']) ? max((int) $postData['start'], 0) : 0;
        $rowperpage = isset($postData['length']) ? (int) $postData['length'] : 20;
        $rowperpage = $rowperpage > 0 ? min($rowperpage, 100) : 20;
        $columnIndex = isset($postData['order'][0]['column']) ? (int) $postData['order'][0]['column'] : 0;
        $columnSortOrder = isset($postData['order'][0]['dir']) && strtolower($postData['order'][0]['dir']) === 'desc' ? 'desc' : 'asc';
        $searchValue = isset($postData['search']['value']) ? trim($postData['search']['value']) : '';

        $orderColumns = array(
            'nama_kecamatan' => 'nama_kecamatan',
            'nama_desa' => 'nama_desa',
            'total_rumah' => 'total_rumah',
            'total_imb' => 'total_imb',
            'jumlah_rumah_umum' => 'jumlah_rumah_umum',
            'rumah_rlh' => 'rumah_rlh',
            'rumah_rtlh' => 'rumah_rtlh',
            'rumah_lontiok' => 'rumah_lontiok',
            'rumah_pabung' => 'rumah_pabung',
            'jumlah_komplek_komersil' => 'jumlah_komplek_komersil',
            'rumah_rumah_komersil' => 'rumah_rumah_komersil',
            'swadaya_rlh' => 'swadaya_rlh',
            'swadaya_bedah' => 'swadaya_bedah',
            'rumah_susun' => 'rumah_susun',
            'rumah_khusus' => 'rumah_khusus',
            'rumah_bencana' => 'rumah_bencana',
        );

        $requestedColumn = isset($postData['columns'][$columnIndex]['data']) ? $postData['columns'][$columnIndex]['data'] : 'nama_kecamatan';
        $columnName = isset($orderColumns[$requestedColumn]) ? $orderColumns[$requestedColumn] : 'nama_kecamatan';
        $baseQuery = $this->masterDataBaseQuery();
        $sourceWhere = $this->masterDataSearchWhere($searchValue, true);
        $resultWhere = $this->masterDataSearchWhere($searchValue, false);

        $totalRecords = (int) $this->db
            ->query("SELECT COUNT(*) total FROM desa d JOIN kecamatan k ON k.id_kec = d.id_kec")
            ->row()->total;

        $totalRecordwithFilter = (int) $this->db
            ->query("SELECT COUNT(*) total FROM desa d JOIN kecamatan k ON k.id_kec = d.id_kec {$sourceWhere}")
            ->row()->total;

        $records = $this->db->query("
            SELECT *
            FROM ({$baseQuery}) master_data
            {$resultWhere}
            ORDER BY {$columnName} {$columnSortOrder}
            LIMIT {$start}, {$rowperpage}
        ")->result();

        $data = [];

        foreach ($records as $record) {
            $data[] = [
                "id_kec" => $record->id_kec,
                "id_desa" => $record->id_desa,
                "nama_kecamatan" => $record->nama_kecamatan,
                "nama_desa" => $record->nama_desa,
                "total_rumah" => $record->total_rumah,
                "total_imb" => $record->total_imb,
                "jumlah_rumah_umum" => $record->jumlah_rumah_umum,
                "rumah_rlh" => $record->rumah_rlh,
                "rumah_rtlh" => $record->rumah_rtlh,
                "rumah_lontiok" => $record->rumah_lontiok,
                "rumah_pabung" => $record->rumah_pabung,
                "jumlah_komplek_komersil" => $record->jumlah_komplek_komersil,
                "rumah_rumah_komersil" => $record->rumah_rumah_komersil,
                "swadaya_rlh" => $record->swadaya_rlh,
                "swadaya_bedah" => $record->swadaya_bedah,
                "rumah_susun" => $record->rumah_susun,
                "rumah_khusus" => $record->rumah_khusus,
                "rumah_bencana" => $record->rumah_bencana,
            ];
        }

        return [
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalRecordwithFilter,
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "data" => $data,
            "aaData" => $data
        ];
    }

    function getDataMasterDetailRLHRLTH($postData,$kat,$desa,$kec)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'alamat' => 'alamat'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('rumah')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $records = $this->db->get('rumah')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $this->db->where('status', $kat);
        $this->db->where('rumah.id_desa', $desa);
        $this->db->where('rumah.id_kec', $kec);
        $records = $this->db->get("rumah JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec) JOIN desa ON (rumah.id_desa=desa.id_desa) AND verif=1")->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){

            if($record->status=='1') {
                $statusnya='RLH';
            } else {
                $statusnya='RTLH';
            }


            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "id_rumah"=>$record->id_rumah,
                "nama"=>$record->nama,
                "alamat"=>$record->alamat,
                "status"=>$statusnya,
                "aksi" =>'<a class="btn btn-outline-secondary btn-xs viewRumah" title="Detail" id="'.$record->id.'">
                            <i class="la la-eye"></i>
                            </a>'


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

    function getDataMasterDetailRumahUmum($postData,$desa,$kec)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'alamat' => 'alamat'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('rumah')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $records = $this->db->get('rumah')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $this->db->where('rumah.id_desa', $desa);
        $this->db->where('rumah.id_kec', $kec);
        $records = $this->db->get("rumah JOIN kecamatan ON(rumah.id_kec=kecamatan.id_kec) JOIN desa ON (rumah.id_desa=desa.id_desa) AND verif=1")->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){

            if($record->status=='1') {
                $statusnya='RLH';
            } else {
                $statusnya='RTLH';
            }


            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "id_rumah"=>$record->id_rumah,
                "nama"=>$record->nama,
                "alamat"=>$record->alamat,
                "status"=>$statusnya,
                "aksi" =>'<a class="btn btn-outline-secondary btn-xs viewRumah" title="Detail" id="'.$record->id.'">
                            <i class="la la-eye"></i>
                            </a>'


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

    function getDataMasterDetailTradisional($postData,$kat,$desa,$kec)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'alamat' => 'alamat'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('rumah')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $records = $this->db->get('rumah')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $this->db->where('tradisional.id_desa', $desa);
        $this->db->where('tradisional.id_kec', $kec);
        $this->db->like('tradisional.jenis', $kat);
        $records = $this->db->get('tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec) JOIN desa ON (tradisional.id_desa=desa.id_desa) AND verif=1')->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){

            if($record->status=='1') {
                $statusnya='RLH';
            } else {
                $statusnya='RTLH';
            }


            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "id_rumah"=>$record->id_rumah,
                "nama"=>$record->nama,
                "alamat"=>$record->alamat,
                "status"=>$statusnya,
                "aksi" =>'<a class="btn btn-outline-secondary btn-xs viewRumah" title="Detail" id="'.$record->id.'">
                            <i class="la la-eye"></i>
                            </a>'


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
    
    
    function getMasterData()
    {
        $baseQuery = $this->masterDataBaseQuery();
        return $this->db->query("
            SELECT *
            FROM ({$baseQuery}) master_data
            ORDER BY nama_kecamatan ASC, nama_desa ASC
        ");

        $query=$this->db->query("SELECT id_desa,id_kec,nama_kecamatan,
                                    nama_desa, 
                                    SUM(total_rumah) as total_rumah, 
                                    SUM(total_imb) as total_imb, 
                                    SUM(jumlah_rumah_umum) as jumlah_rumah_umum, 
                                    SUM(rumah_rlh) as rumah_rlh,
                                    SUM(rumah_rtlh) as rumah_rtlh, 
                                    SUM(rumah_lontiok) as rumah_lontiok, 
                                    SUM(rumah_pabung) as rumah_pabung, 
                                    SUM(jumlah_komplek_komersil) as jumlah_komplek_komersil, 
                                    SUM(rumah_rumah_komersil) as rumah_rumah_komersil, 
                                    SUM(swadaya_rlh) as swadaya_rlh, 
                                    SUM(swadaya_bedah) as swadaya_bedah, 
                                    SUM(rumah_susun) as rumah_susun, 
                                    SUM(rumah_khusus) as rumah_khusus, 
                                    SUM(rumah_bencana) as rumah_bencana  FROM (
                                    SELECT id, rumah.id_desa,rumah.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    (SELECT COUNT(*) FROM rumah r1 WHERE r1.id_kec=kecamatan.id_kec AND r1.id_desa=desa.id_desa AND r1.verif=1 ) as total_rumah , 
                                    (SELECT COUNT(*) FROM rumah r2 WHERE r2.id_kec=kecamatan.id_kec AND r2.id_desa=desa.id_desa AND r2.imb is not null AND r2.verif=1 ) as total_imb, 
                                    (SELECT COUNT(*) FROM rumah r3 WHERE r3.id_kec=kecamatan.id_kec AND r3.id_desa=desa.id_desa AND r3.verif=1 ) as jumlah_rumah_umum, 
                                    (SELECT COUNT(*) FROM rumah r4 WHERE r4.id_kec=kecamatan.id_kec AND r4.id_desa=desa.id_desa AND r4.status=1 AND r4.verif=1 )as rumah_rlh,
                                    (SELECT COUNT(*) FROM rumah r5 WHERE r5.id_kec=kecamatan.id_kec AND r5.id_desa=desa.id_desa AND r5.status=0 AND r5.verif=1 ) as rumah_rtlh, 
                                    0 as rumah_lontiok, 
                                    0 as rumah_pabung, 
                                    0 as jumlah_komplek_komersil, 
                                    0 as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  rumah, kecamatan,desa WHERE  (rumah.id_kec=kecamatan.id_kec) AND rumah.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 

                                    UNION ALL 
                                    SELECT id,tradisional.id_desa,tradisional.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0 as total_rumah, 
                                    0 as total_imb, 
                                    0 as jumlah_rumah_umum, 
                                    0 as rumah_rlh, 
                                    0 as rumah_rtlh, 
                                    (SELECT COUNT(*) FROM tradisional  WHERE tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND jenis like '%lontiok%' ) as rumah_lontiok , 
                                    (SELECT COUNT(*) FROM tradisional  WHERE tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND  jenis like '%pabung 5%' ) as rumah_pabung , 
                                    0 as jumlah_komplek_komersil, 
                                    0 as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  tradisional, kecamatan,desa WHERE  (tradisional.id_kec=kecamatan.id_kec) AND tradisional.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                    
                                    UNION ALL 
                                    SELECT id,komersil.id_desa,komersil.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0 as total_rumah, 
                                    0 as total_imb, 
                                    0 as jumlah_rumah_umum, 
                                    0 as rumah_rlh, 
                                    0 as rumah_rtlh, 
                                    0 as rumah_lontiok , 
                                    0 as rumah_pabung , 
                                     (SELECT COUNT(*) FROM komersil  WHERE komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa ) as jumlah_komplek_komersil , 
                                    (SELECT SUM(jumlah_rumah_keseluruhan) FROM komersil  WHERE komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa ) as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  komersil, kecamatan,desa WHERE  (komersil.id_kec=kecamatan.id_kec) AND komersil.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                    UNION ALL
                                    SELECT id, rumah.id_desa,rumah.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0  as total_rumah , 
                                    0  as total_imb, 
                                    0  as jumlah_rumah_umum, 
                                    0 as rumah_rlh,
                                    0  as rumah_rtlh, 
                                    0 as rumah_lontiok, 
                                    0 as rumah_pabung, 
                                    0 as jumlah_komplek_komersil, 
                                    0 as rumah_rumah_komersil, 
                                    (SELECT COUNT(*) FROM rumah r10, swadaya s WHERE  s.id_rumah= r10.id AND r10.id_kec=kecamatan.id_kec AND r10.id_desa=desa.id_desa AND r10.verif=1 AND swadaya=1 AND s.jenis like '%Pembangunan%' ) as  swadaya_rlh, 
                                     (SELECT COUNT(*) FROM rumah r11, swadaya s WHERE  s.id_rumah= r11.id AND r11.id_kec=kecamatan.id_kec AND r11.id_desa=desa.id_desa AND r11.verif=1 AND swadaya=1 AND s.jenis like '%peningkatan%') as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  rumah, kecamatan,desa WHERE  (rumah.id_kec=kecamatan.id_kec) AND rumah.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                  
                                    UNION ALL 
                                    SELECT id,susun.id_desa,susun.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0 as total_rumah, 
                                    0 as total_imb, 
                                    0 as jumlah_rumah_umum, 
                                    0 as rumah_rlh, 
                                    0 as rumah_rtlh, 
                                    0 as rumah_lontiok , 
                                    0 as rumah_pabung , 
                                    0 as jumlah_komplek_komersil , 
                                    0 as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                       (SELECT COUNT(*) FROM susun  WHERE susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa ) as rumah_susun, 
                                    0 as rumah_khusus, 
                                    0 as rumah_bencana FROM  susun, kecamatan,desa WHERE  (susun.id_kec=kecamatan.id_kec) AND susun.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                    UNION ALL 
                                    SELECT id,khusus.id_desa,khusus.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0 as total_rumah, 
                                    0 as total_imb, 
                                    0 as jumlah_rumah_umum, 
                                    0 as rumah_rlh, 
                                    0 as rumah_rtlh, 
                                    0 as rumah_lontiok , 
                                    0 as rumah_pabung , 
                                    0 as jumlah_komplek_komersil , 
                                    0 as rumah_rumah_komersil, 
                                    0 as swadaya_rlh, 
                                    0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                       (SELECT COUNT(*) FROM khusus  WHERE khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa )  as rumah_khusus, 
                                    0 as rumah_bencana FROM  khusus, kecamatan,desa WHERE  (khusus.id_kec=kecamatan.id_kec) AND khusus.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 

                                    UNION ALL
                                    SELECT id, rumah.id_desa,rumah.id_kec,nama_kecamatan,
                                    nama_desa, 
                                    0  as total_rumah , 
                                    0  as total_imb, 
                                    0  as jumlah_rumah_umum, 
                                    0 as rumah_rlh,
                                    0  as rumah_rtlh, 
                                    0 as rumah_lontiok, 
                                    0 as rumah_pabung, 
                                    0 as jumlah_komplek_komersil, 
                                    0 as rumah_rumah_komersil, 
                                    0 as  swadaya_rlh, 
                                     0 as swadaya_bedah, 
                                    0 as rumah_susun, 
                                    0 as rumah_khusus, 
                                    (SELECT COUNT(*) FROM rumah r10, rumah_bencana s WHERE  s.id_rumah= r10.id AND r10.id_kec=kecamatan.id_kec AND r10.id_desa=desa.id_desa AND r10.verif=1 ) as rumah_bencana 
                                    FROM  rumah, kecamatan,desa WHERE  (rumah.id_kec=kecamatan.id_kec) AND rumah.id_desa=desa.id_desa AND verif=1
                                    GROUP BY nama_kecamatan, nama_desa 
                                    
                                    )  AS total GROUP BY nama_kecamatan,nama_desa;
                                    ");
        return $query;
    }
    
    function getRumaTerdampakBencanaExportRincian()
    {
        $query=$this->db->query("SELECT *,IF(rumah_bencana.kondisi_ekonomi='MBR','YA','-') as mbr,IF(rumah_bencana.kondisi_ekonomi<>'MBR','YA','-') as non_mbr,IF(rumah_bencana.tingkat_kerusakan = 'Rusak Ringan','YA','-') as rusak_ringan,IF(rumah_bencana.tingkat_kerusakan = 'Rusak Sedang','YA','-') as rusak_sedang,IF(rumah_bencana.tingkat_kerusakan = 'Rusak Berat','YA','-') as rusak_berat, 
        IF(rumah.kepemilikan = 'Sendiri','YA','-') as milik, IF(rumah.kepemilikan = 'Sewa','YA','-') as sewa,IF(rumah.kepemilikan = 'Lain - lain','YA','-') as lain FROM rumah,rumah_bencana, kecamatan,desa WHERE (rumah.id=rumah_bencana.id_rumah) AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND verif=1 AND terdampak_bencana=1");
        return $query;
    }

    function getRumaTerdampakBencanaExportDitangani()
    {
        $query=$this->db->query("SELECT * FROM rumah,rumah_bencana, kecamatan,desa WHERE (rumah.id=rumah_bencana.id_rumah) AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND verif=1 AND terdampak_bencana=1 AND status_pelayanan='Terlayani'");
        return $query;
    }



    

}
