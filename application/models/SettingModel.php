<?php

class settingModel extends CI_Model {

    function getDataSetting($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['username' => 'username', 'nama' => 'nama'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'username') : 'username';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('user LEFT JOIN employees ON (user.employee_id=employees.employee_id)')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('username', $searchValue);
        }
        $records = $this->db->get('user LEFT JOIN employees ON (user.employee_id=employees.employee_id)')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('username', $searchValue);
        }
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