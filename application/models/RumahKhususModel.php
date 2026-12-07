<?php
class RumahKhususModel extends CI_Model {

    function getDataRumahKhusus($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['alamat' => 'alamat', 'nama_kecamatan' => 'nama_kecamatan', 'nama_desa' => 'nama_desa', 'id_rumah' => 'id_rumah', 'nama' => 'nama', 'nik' => 'nik', 'tahun' => 'tahun_bangun', 'sumber_dana' => 'sumber_dana'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'alamat') : 'alamat';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('khusus')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $records = $this->db->get('khusus')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('nama', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $this->db->where('verif=1', null, false);
        $records = $this->db->get('khusus LEFT JOIN kecamatan ON(khusus.id_kec=kecamatan.id_kec) LEFT JOIN desa ON (khusus.id_desa=desa.id_desa)')->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){


            $data[] = array( 
                
               
               
                "alamat"=>$record->alamat,
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,  
                "id_rumah"=>$record->id_rumah,
                "nama"=>$record->nama,
                "nik"=>$record->nik,

                "alamat"=>$record->alamat,
                "tahun"=>$record->tahun_bangun,
                "sumber_dana"=>$record->sumber_dana,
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

    
    function getRumahKhususId($id)
    {
        $query=$this->db->query("SELECT *,(SELECT username FROM user u WHEre u.user_id=khusus.user_id) as surveyor FROM khusus,kecamatan,desa WHERE kecamatan.id_kec=khusus.id_kec AND desa.id_desa=khusus.id_desa AND id=?", [$id]);
        return $query;
    }
    

    function updateRumahKhusus($data,$id)
    {

        $query = $this->db->update('khusus', $data, array('id'=> $id));
        return $query;
    }

    function idRumahTerkahir() {
        $query = $this->db->query('SELECT id FROM khusus ORDER BY id_rumah DESC LIMIT 1');
        return $query;
    }


    function insertRumahKhusus($data)
    {
        $query = $this->db->insert('khusus', $data);
        return $query;
    }

    function getRumaKhususExport()
    {
        $query=$this->db->query("SELECT * FROM khusus LEFT JOIN kecamatan ON(khusus.id_kec=kecamatan.id_kec) LEFT JOIN desa ON (khusus.id_desa=desa.id_desa) WHERE verif=1");
        return $query;
    }

}