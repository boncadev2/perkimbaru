<?php
class rumahTradisionalModel extends CI_Model {

    
    function getDataRumahTradisional($postData)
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
            $searchQuery = " (nama like '%".$searchValue."%' || nama_kecamatan like '%".$searchValue."%' || nama_desa like '%".$searchValue."%')";


        }


        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if($searchQuery != '')
        $this->db->where($searchQuery);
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
                "foto1"=>'<img class="rumah-tradisional-photo" src="'.base_url("/apigis/images/").$record->foto1.'" width="300" height="200" alt="Foto rumah tradisional">',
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
            $searchQuery = " (nama like '%".$searchValue."%' || nama_kecamatan like '%".$searchValue."%' || nama_desa like '%".$searchValue."%')";


        }


        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $this->db->where('jenis','Lontiok');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $this->db->where('jenis','Lontiok');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if($searchQuery != '')
        $this->db->where($searchQuery);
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
                 "foto1"=>'<img class="rumah-tradisional-photo" src="'.base_url("/apigis/images/").$record->foto1.'" width="300" height="200" alt="Foto rumah tradisional">',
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
            $searchQuery = " (nama like '%".$searchValue."%' || nama_kecamatan like '%".$searchValue."%' || nama_desa like '%".$searchValue."%')";


        }


        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $this->db->where('jenis','Pabung 5');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $this->db->where('jenis','Pabung 5');
        $records = $this->db->get("tradisional JOIN kecamatan ON(tradisional.id_kec=kecamatan.id_kec)  JOIN desa ON (tradisional.id_desa=desa.id_desa)")->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if($searchQuery != '')
        $this->db->where($searchQuery);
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
                "foto1"=>'<img class="rumah-tradisional-photo" src="'.base_url("/apigis/images/").$record->foto1.'" width="300" height="200" alt="Foto rumah tradisional">',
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
        $query=$this->db->query("SELECT *,(SELECT username FROM user u WHEre u.user_id=tradisional.user_id) as surveyor FROM tradisional,kecamatan,desa WHERE  kecamatan.id_kec=tradisional.id_kec AND desa.id_desa=tradisional.id_desa AND id='$id'");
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
