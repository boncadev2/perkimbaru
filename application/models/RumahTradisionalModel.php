<?php
class rumahTradisionalModel extends CI_Model {

    
    private function renderListPhoto($filename)
    {
        $filename = basename(trim((string) $filename));
        $url = $filename !== ''
            ? base_url('apigis/images/' . rawurlencode($filename))
            : base_url('assets/img/rumah/noimage.jpeg');

        return '<img class="rumah-tradisional-photo" src="' . html_escape($url)
            . '" width="360" height="240" loading="lazy" alt="Foto rumah tradisional">';
    }

    function getDataRumahTradisional($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'jenis' => 'jenis', 'tahun' => 'tahun'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';
        
        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->group_start();
            $this->db->like('nama', $searchValue);
            $this->db->or_like('nama_kecamatan', $searchValue);
            $this->db->or_like('nama_desa', $searchValue);
            $this->db->group_end();
        }
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->group_start();
            $this->db->like('nama', $searchValue);
            $this->db->or_like('nama_kecamatan', $searchValue);
            $this->db->or_like('nama_desa', $searchValue);
            $this->db->group_end();
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa) ")->result();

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
                "foto1"=>$this->renderListPhoto($record->foto1),
                "jenis"=>$record->jenis,
                "tahun"=>$record->tahun,
                "status"=>$statusnya,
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

    function getDataRumahLontiok($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'jenis' => 'jenis', 'tahun' => 'tahun'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';
        
        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $this->db->where('jenis','Lontiok');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->group_start();
            $this->db->like('nama', $searchValue);
            $this->db->or_like('nama_kecamatan', $searchValue);
            $this->db->or_like('nama_desa', $searchValue);
            $this->db->group_end();
        }
        $this->db->where('jenis','Lontiok');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->group_start();
            $this->db->like('nama', $searchValue);
            $this->db->or_like('nama_kecamatan', $searchValue);
            $this->db->or_like('nama_desa', $searchValue);
            $this->db->group_end();
        }
        $this->db->where('jenis','Lontiok');
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa) ")->result();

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
                 "foto1"=>$this->renderListPhoto($record->foto1),
                "jenis"=>$record->jenis,
                "tahun"=>$record->tahun,
                "status"=>$statusnya,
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


    function getDataRumahPabung($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'jenis' => 'jenis', 'tahun' => 'tahun'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nama_kecamatan') : 'nama_kecamatan';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';
        
        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $this->db->where('jenis','Pabung 5');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->group_start();
            $this->db->like('nama', $searchValue);
            $this->db->or_like('nama_kecamatan', $searchValue);
            $this->db->or_like('nama_desa', $searchValue);
            $this->db->group_end();
        }
        $this->db->where('jenis','Pabung 5');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->group_start();
            $this->db->like('nama', $searchValue);
            $this->db->or_like('nama_kecamatan', $searchValue);
            $this->db->or_like('nama_desa', $searchValue);
            $this->db->group_end();
        }
        $this->db->where('jenis','Pabung 5');
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa) ")->result();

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
                "foto1"=>$this->renderListPhoto($record->foto1),
                "jenis"=>$record->jenis,
                "tahun"=>$record->tahun,
                "status"=>$statusnya,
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

    function getRumahTradisionalId($id)
    {
        $query=$this->db->query("SELECT *,(SELECT username FROM user u WHEre u.user_id=tradisional.user_id) as surveyor FROM tradisional,kecamatan,desa WHERE  kecamatan.id_kec=tradisional.id_kec AND desa.id_desa=tradisional.id_desa AND id=?", [$id]);
        return $query;
    }

    function idRumahTerkahir() {
        $query = $this->db->query('SELECT id FROM tradisional ORDER BY id_rumah DESC LIMIT 1');
        return $query;
    }

    function insertRumahTradisional($data)
    {
        $query = $this->db->insert('tradisional', $data);
        return $query;
    }

    function updateRumahTradisional($data,$id)
    {

        $query = $this->db->update('tradisional', $data, array('id'=> $id));
        return $query;
    }

    
    function getRumahTradisionalExprot()
    {
        $query=$this->db->query("SELECT * FROM tradisional,kecamatan,desa WHERE  kecamatan.id_kec=tradisional.id_kec AND desa.id_desa=tradisional.id_desa AND verif=1");
        return $query;
    }
    function getRumahTradisionalLontiokEksport()
    {
        $query=$this->db->query("SELECT * FROM tradisional,kecamatan,desa WHERE  kecamatan.id_kec=tradisional.id_kec AND desa.id_desa=tradisional.id_desa  AND verif=1 AND jenis like '%Lontiok%'");
        return $query;
    }
    function getRumahTradisionalPabungEksport()
    {
        $query=$this->db->query("SELECT * FROM tradisional,kecamatan,desa WHERE  kecamatan.id_kec=tradisional.id_kec AND desa.id_desa=tradisional.id_desa  AND verif=1 AND jenis like '%Pabung%'");
        return $query;
    }
    

}
