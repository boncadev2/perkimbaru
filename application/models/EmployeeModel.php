<?php
class employeeModel extends CI_Model {


    function getEmployeeIdSelect($keyword)
    {
        return $this->db->select('employee_id, name')
            ->like('name', is_string($keyword) ? $keyword : '')->get('employees');
    }

    
    function getDataEmployee($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['nip' => 'nip', 'name' => 'name', 'address' => 'address', 'phone_number' => 'phone_number', 'email' => 'email', 'position' => 'position', 'active' => 'active'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'nip') : 'nip';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('employees')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if ($searchValue !== '') {
            $this->db->like('name', $searchValue);
        }
        $records = $this->db->get('employees')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if ($searchValue !== '') {
            $this->db->like('name', $searchValue);
        }
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('employees')->result();

        $data = array();

        foreach($records as $record ){
            
            $data[] = array( 
                "nip"=>$record->nip,
                "name"=>$record->name,
                "address"=>$record->address,     
                "phone_number"=>$record->phone_number,
                "email"=>$record->email,   
                "position"=>$record->position,  
                "active"=>$record->active,
                "foto"=>'<img src="'.$record->foto.'" width="24" height="24">',
                "aksi" =>'<a class="btn btn-outline-secondary btn-sm editPegawai" title="Edit" id="'.$record->employee_id.'">
                            <i class="fas fa-pencil-alt"></i>
                            </a>
                            <a class="btn btn-outline-secondary btn-sm deletePegawai" id="'.$record->employee_id.'" title="delete">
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

    function getPegawaiId($employee_id) 
    {
        $query=$this->db->query("SELECT * FROM  employees WHERE employee_id='$employee_id'");
        return $query->row_array();
    }

    function postPegawai($data)
    {
        $query=$this->db->insert('employees', $data);
        return $query;
    }

    function postPegawaiId($data,$id)
    {

        $query = $this->db->update('employees', $data, array('employee_id'=> $id));
        return $query;
    }

    function delPegawai($id)
    {

        $query = $this->db->delete('employees', array('employee_id'=> $id));
        return $query;
    }


}