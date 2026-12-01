<?php
class RumahKhususModel extends CI_Model {

    function getDataRumahKhusus($postData)
    {
        $response = array();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
        $searchValue = $postData['search']['value']; // Search value

        ## Search 
        $searchQuery = "";
        if($searchValue != ''){
            $searchQuery = " (nama like '%".$searchValue."%')";


        }


        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('khusus')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $records = $this->db->get('khusus')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('khusus LEFT JOIN kecamatan ON(khusus.id_kec=kecamatan.id_kec) LEFT JOIN desa ON (khusus.id_desa=desa.id_desa) WHERE verif=1')->result();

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
        $query=$this->db->query("SELECT *,(SELECT username FROM user u WHEre u.user_id=khusus.user_id) as surveyor FROM khusus,kecamatan,desa WHERE kecamatan.id_kec=khusus.id_kec AND desa.id_desa=khusus.id_desa AND id='$id'");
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