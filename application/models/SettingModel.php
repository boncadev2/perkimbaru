<?php

class settingModel extends CI_Model {

    function getDataSetting($postData)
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
            $searchQuery = " (username like '%".$searchValue."%')";


        }


        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('user LEFT JOIN employees ON (user.employee_id=employees.employee_id)')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $records = $this->db->get('user LEFT JOIN employees ON (user.employee_id=employees.employee_id)')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('user LEFT JOIN employees ON (user.employee_id=employees.employee_id)')->result();

        $data = array();

        foreach($records as $record ){
            
            $data[] = array( 
                "school_name"=>$record->school_name,
                "logo"=>$record->logo,
                "head_leader"=>$record->head_leader,
                "image"=>$record->image,
                "aksi" =>'<a class="btn btn-outline-secondary btn-sm editUser" title="Edit" id="'.$record->id_setting.'">
                            <i class="fas fa-pencil-alt"></i>
                            </a>
                            <a class="btn btn-outline-secondary btn-sm deletUser" id="'.$record->id_setting.'" title="delete">
                            <i class="fas fa-trash-alt"></i>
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

}