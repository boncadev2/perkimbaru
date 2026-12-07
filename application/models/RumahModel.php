<?php
class rumahModel extends CI_Model {

    function getDataRumah($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama' => 'nama', 'alamat' => 'alamat', 'kelurahan' => 'kelurahan', 'kecamatan' => 'kecamatan'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama') : 'nama';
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
        $records = $this->db->get('rumah')->result();

        $data = array();

        foreach($records as $record ){
            
            $data[] = array( 
                
                "nama"=>$record->nama,
                "alamat"=>$record->alamat,
                "kelurahan"=>$record->kelurahan,
                "kecamatan"=>$record->kecamatan,
                "aksi" =>'<a class="btn btn-outline-secondary btn-xs viewRumah" title="Edit" id="'.$record->id.'">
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

    function getRumahId($id)
    {
        $query=$this->db->query("SELECT * FROM rumah LEFT JOIN user ON (user.user_id=rumah.user_id) WHERE id=?", [$id]);
        return $query->row_array();
    }


    // tambahan
    public function getRumahArea(
    $north,
    $south,
    $east,
    $west
)
{
    $sql = "
        SELECT
            id,
            kategori,
            lat,
            longi,
            nama,
            alamat,
            nama_desa,
            nama_kecamatan,
            foto1,
            status
        FROM rumah_map
        WHERE lat BETWEEN ? AND ?
        AND longi BETWEEN ? AND ?
        LIMIT 3000
    ";

    return $this->db
        ->query(
            $sql,
            [
                $south,
                $north,
                $west,
                $east
            ]
        )
        ->result();
}
    function getRumahAll()
    {
        $sql = "
            SELECT
                r.status,
                r.id,
                r.kategori,
                r.lat,
                r.longi,
                r.nama,
                r.alamat,
                d.nama_desa,
                k.nama_kecamatan,
                r.foto1
            FROM rumah r
            JOIN kecamatan k
                ON k.id_kec = r.id_kec
            JOIN desa d
                ON d.id_desa = r.id_desa
            WHERE r.verif = 1

            UNION ALL

            SELECT
                t.status,
                t.id,
                t.kategori,
                t.lat,
                t.longi,
                t.nama,
                t.alamat,
                d.nama_desa,
                k.nama_kecamatan,
                t.foto1
            FROM tradisional t
            JOIN kecamatan k
                ON k.id_kec = t.id_kec
            JOIN desa d
                ON d.id_desa = t.id_desa
            WHERE t.verif = 1

            UNION ALL

            SELECT
                1,
                s.id,
                s.kategori,
                s.lat,
                s.longi,
                s.nama_lembaga,
                s.alamat,
                d.nama_desa,
                k.nama_kecamatan,
                s.foto1
            FROM susun s
            JOIN kecamatan k
                ON k.id_kec = s.id_kec
            JOIN desa d
                ON d.id_desa = s.id_desa
            WHERE s.verif = 1

            UNION ALL

            SELECT
                1,
                kh.id,
                kh.kategori,
                kh.lat,
                kh.longi,
                kh.nama,
                kh.alamat,
                d.nama_desa,
                k.nama_kecamatan,
                kh.foto1
            FROM khusus kh
            JOIN kecamatan k
                ON k.id_kec = kh.id_kec
            JOIN desa d
                ON d.id_desa = kh.id_desa
            WHERE kh.verif = 1

            UNION ALL

            SELECT
                1,
                ko.id,
                ko.kategori,
                ko.lat,
                ko.longi,
                ko.nama_perumahan,
                ko.alamat,
                d.nama_desa,
                k.nama_kecamatan,
                ko.foto1
            FROM komersil ko
            JOIN kecamatan k
                ON k.id_kec = ko.id_kec
            JOIN desa d
                ON d.id_desa = ko.id_desa
            WHERE ko.verif = 1
        ";

        return $this->db->query($sql)->result();
    }

    //wilayah
    function simpanPolygon($data)
    {
        $query=$this->db->insert('wilayah', $data);
        return $query;
    }

    function getWilayahAll()
    {
        $query=$this->db->query("SELECT * FROM wilayah");
        return $query->result();
    }

    function delWilayahId($id)
    {

        $query = $this->db->delete('wilayah', array('id'=> $id));
        return $query;
    }


    function getWilayahId($id) 
    {
        $query=$this->db->query("SELECT * FROM wilayah WHERE id=?", [$id]);
        return $query->row_array();
    }

    function postWilayahId($data,$id)
    {

        $query = $this->db->update('wilayah', $data, array('id'=> $id));
        return $query;
    }

    //dashboard

    function geDataDashboard()
    {
        $query=$this->db->query(
            
            "SELECT SUM(umum) AS umum,SUM(tradisional) as tradisional, SUM(susun) as rusun, SUM(khusus) as khusus, SUM(komersil) as komersil,SUM(jumlah) AS jumlah FROM (
            
            SELECT COUNT(*) as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as jumlah FROM `rumah` where  verif=1
            UNION ALL
            SELECT 0 as umum,COUNT(*) as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as jumlah FROM `tradisional` where verif=1
            UNION ALL
            SELECT 0 as umum, 0 as tradisional, COUNT(*) as susun, 0 as khusus, 0 as komersil, 0 as jumlah FROM `susun` where  verif=1
            UNION ALL
            SELECT 0 as umum,0 as tradisional, 0 as susun, COUNT(*) as khusus, 0 as komersil, 0 as jumlah FROM `khusus` where  verif=1
            UNION ALL
            SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, COUNT(*) as komersil, 0 as jumlah FROM `komersil` where  verif=1 
            UNION ALL 
            SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 komersil, SUM(umum) as jumlah FROM 
            
            (SELECT SUM(umum) AS umum FROM (
            
            SELECT COUNT(*) as umum FROM `rumah` where  verif=1
            UNION ALL
            SELECT COUNT(*) as umum FROM `tradisional` where verif=1
            UNION ALL
            SELECT COUNT(*) as umum FROM `susun` where  verif=1
            UNION ALL
            SELECT COUNT(*) as umum FROM `khusus` where  verif=1
            UNION ALL
            SELECT COUNT(*) as umum  FROM `komersil` where  verif=1 ) as jml) as jmlh2


            ) AS total");
        return $query->row_array();
    }
    
   function getDataDashboardPerumahan() 
    {
        $query=$this->db->query(
            
            "SELECT SUM(umum) AS umum,SUM(tradisional) as tradisional, SUM(susun) as rusun, SUM(khusus) as khusus, SUM(komersil) as komersil,SUM(jumlah) AS jumlah,SUM(lontiok) AS lontiok,SUM(pabung) AS pabung,SUM(rlth) AS rlth,SUM(rlh) AS rlh,SUM(komersilkeseluruhan) as komersilkeseluruhan,SUM(rutena) AS rutena,SUM(rutenaterlayani) AS rutenaterlayani,SUM(swadaya) AS swadaya ,SUM(swadayabaru) AS swadayabaru ,SUM(swadayatingkat) AS swadayatingkat  FROM (
            
            SELECT COUNT(*) as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `rumah` where  verif=1
            UNION ALL
            SELECT 0 as umum,COUNT(*) as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `tradisional` where verif=1
            UNION ALL
            SELECT 0 as umum, 0 as tradisional, COUNT(*) as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `susun` where  verif=1
            UNION ALL
            SELECT 0 as umum,0 as tradisional, 0 as susun, COUNT(*) as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `khusus` where  verif=1
            UNION ALL
            SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, COUNT(*) as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `komersil` where  verif=1 
            UNION ALL
            SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, COUNT(*) as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `tradisional` where verif=1 AND jenis like '%Lontiok%'
             UNION ALL
            SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, COUNT(*) as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `tradisional` where verif=1 AND jenis like '%Pabung%'
            UNION ALL 
            SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,COUNT(*) as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `rumah` where  verif=1 AND status=0
            UNION ALL
            SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, COUNT(*) as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `rumah` where  verif=1 AND status=1
            UNION ALL
            SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, SUM(jumlah_rumah_keseluruhan) as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `komersil` where  verif=1 

            UNION ALL 
                        SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, COUNT(*) as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `rumah_bencana`
            UNION ALL
                        SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,COUNT(*) as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `rumah_bencana` where  status_pelayanan = 'Terlayani'
            UNION ALL
                             SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, COUNT(*) as swadaya,0 as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `swadaya` 
            UNION ALL
                             SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,COUNT(*) as swadayabaru, 0 as swadayatingkat, 0 as jumlah FROM `swadaya` where  jenis = 'Pembangunan Baru'
            UNION ALL
                             SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 as komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, COUNT(*) as swadayatingkat, 0 as jumlah FROM `swadaya` where  jenis = 'Peningkatan Kualitas'
            UNION ALL
            SELECT 0 as umum,0 as tradisional, 0 as susun, 0 as khusus, 0 komersil, 0 as lontiok, 0 as pabung, 0 as rlh,0 as rlth, 0 as komersilkeseluruhan, 0 as rutena,0 as rutenaterlayani, 0 as swadaya,0 as swadayabaru, 0 as swadayatingkat, SUM(umum) as jumlah FROM 
            
            (SELECT SUM(umum) AS umum FROM (
            
            SELECT COUNT(*) as umum FROM `rumah` where  verif=1
            UNION ALL
            SELECT COUNT(*) as umum FROM `tradisional` where verif=1
            UNION ALL
            SELECT COUNT(*) as umum FROM `susun` where  verif=1
            UNION ALL
            SELECT COUNT(*) as umum FROM `khusus` where  verif=1
            UNION ALL
            SELECT COUNT(*) as umum  FROM `komersil` where  verif=1 ) as jml) as jmlh2


            ) AS total");
        return $query->row_array();
    }

    function getDataDashboardPermukiman() 
    {
        $query=$this->db->query(
            
            "SELECT SUM(jumlahkawasankumuh) AS jumlahkawasankumuh,SUM(luaskawasankumuh) as luaskawasankumuh, SUM(jumlahskkawasan) as jumlahskkawasan, SUM(jumlahdesabersk) as jumlahdesabersk, SUM(pisew) as pisew,SUM(jumlahsanitasi) AS jumlahsanitasi,SUM(ipalkomunal) AS ipalkomunal,SUM(septitankindividual) AS septitankindividual  FROM (
            
            SELECT COUNT(*) as jumlahkawasankumuh,0 as luaskawasankumuh, 0 as jumlahskkawasan, 0 as jumlahdesabersk, 0 as pisew, 0 as jumlahsanitasi, 0 as ipalkomunal, 0 as septitankindividual FROM `kawasan_kumuh_profil` 
            UNION ALL
            SELECT 0 as jumlahkawasankumuh,SUM(luas) as luaskawasankumuh, 0 as jumlahskkawasan, 0 as jumlahdesabersk, 0 as pisew, 0 as jumlahsanitasi, 0 as ipalkomunal, 0 as septitankindividual FROM `kawasan_kumuh` 
            UNION ALL
            SELECT 0 as jumlahkawasankumuh,0 as luaskawasankumuh, 0 as jumlahskkawasan, 0 as jumlahdesabersk, COUNT(*) as pisew, 0 as jumlahsanitasi, 0 as ipalkomunal, 0 as septitankindividual FROM `pisew` 
            UNION ALL
            SELECT 0 as jumlahkawasankumuh,0 as luaskawasankumuh, 0 as jumlahskkawasan, 0 as jumlahdesabersk, 0 as pisew, COUNT(*) as jumlahsanitasi, 0 as ipalkomunal, 0 as septitankindividual FROM `sanitasi` 
             UNION ALL
            SELECT 0 as jumlahkawasankumuh,0 as luaskawasankumuh, 0 as jumlahskkawasan, 0 as jumlahdesabersk, 0 as pisew, 0 as jumlahsanitasi, COUNT(*) as ipalkomunal, 0 as septitankindividual FROM `sanitasi` WHERE jenis_kegiatan like '%Komunal%'
             UNION ALL
            SELECT 0 as jumlahkawasankumuh,0 as luaskawasankumuh, 0 as jumlahskkawasan, 0 as jumlahdesabersk, 0 as pisew, 0 as jumlahsanitasi, 0 as ipalkomunal, COUNT(*) as septitankindividual FROM `sanitasi` WHERE jenis_kegiatan not like '%Komunal%'
            UNION ALL
            SELECT 0 as jumlahkawasankumuh,0 as luaskawasankumuh, COUNT(*) as jumlahskkawasan, 0 as jumlahdesabersk, 0 as pisew, 0 as jumlahsanitasi, 0 as ipalkomunal, 0 as septitankindividual FROM `perencanaan_perkim`  WHERE jenis_dokumen ='SK Kawasan'
            UNION ALL
            SELECT 0 as jumlahkawasankumuh,0 as luaskawasankumuh,0 as jumlahskkawasan, COUNT(*)  as jumlahdesabersk, 0 as pisew, 0 as jumlahsanitasi, 0 as ipalkomunal, 0 as septitankindividual FROM `perencanaan_perkim`  WHERE jenis_dokumen ='SK Kawasan' GROUP BY nama_desa
            ) AS total");
        return $query->row_array();
    }

    //notifiaksi
    function getNotifikasi()
    {
        $query=$this->db->query("SELECT * FROM (
        SELECT username,date_create FROM rumah,user WHERE user.user_id=rumah.user_id and verif=0
        UNION ALL
        SELECT username,date_create FROM tradisional,user WHERE user.user_id=tradisional.user_id and verif=0
        UNION ALL
        SELECT username,date_create FROM susun,user WHERE user.user_id=susun.user_id and verif=0
        UNION ALL
        SELECT username,date_create FROM khusus,user WHERE user.user_id=khusus.user_id and verif=0
        UNION ALL
        SELECT username,date_create FROM komersil,user WHERE user.user_id=komersil.user_id and verif=0) notif ORDER BY date_create DESC limit 4");
        return $query->result();
    }

    function getCountNotifikasi()
    {
        $query=$this->db->query("SELECT SUM(jumlah) AS jumlah FROM (SELECT COUNT(*) AS jumlah  FROM rumah,user WHERE user.user_id=rumah.user_id and verif=0
        UNION ALL
        SELECT COUNT(*) AS jumlah FROM tradisional,user WHERE user.user_id=tradisional.user_id and verif=0
        UNION ALL
        SELECT COUNT(*) AS jumlah FROM susun,user WHERE user.user_id=susun.user_id and verif=0
        UNION ALL
        SELECT COUNT(*) AS jumlah FROM khusus,user WHERE user.user_id=khusus.user_id and verif=0
        UNION ALL
        SELECT COUNT(*) AS jumlah FROM komersil,user WHERE user.user_id=komersil.user_id and verif=0) X");
        return $query->row_array();
    }

    //verifikasirumah

    function getDataRumahVerifikasi($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama' => 'nama', 'alamat' => 'alamat', 'kelurahan' => 'kelurahan', 'kecamatan' => 'kecamatan', 'surveyor' => 'username'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama') : 'nama';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 

        $tt = "verif=0";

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
        $this->db->select('rumah.nama,alamat,kelurahan,kecamatan,rumah.user_id,id,user.username');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->where($tt);
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('rumah left join user on(user.user_id = rumah.user_id)')->result();

        $data = array();

        foreach($records as $record ){
            
            $data[] = array( 
                
                "nama"=>$record->nama,
                "alamat"=>$record->alamat,
                "kelurahan"=>$record->kelurahan,
                "kecamatan"=>$record->kecamatan,
                "surveyor"=>$record->username,
                "aksi" =>'<a class="btn btn-outline-secondary btn-xs viewRumah" title="Edit" id="'.$record->id.'">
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

    function postValidasi($id)
    {
        $tanggal= date("Y-m-d H:i:s");

        $query = $this->db->update('rumah', array('verif'=> 1,'date_update'=>$tanggal), array('id'=> $id));
        return $query;
    }



    

}
