<?php
class userModel extends CI_Model {
    
    
    //lupa password
    public function get_user_by_email($email) {
        return $this->db->get_where('user', ['email' => $email])->row();
    }
    
    public function save_token($email, $token) {
        $this->db->where('email', $email);
        $this->db->update('user', ['reset_token' => $token]);
    }
    
   public function get_user_by_token($email, $token) {
        return $this->db->get_where('user', ['email' => $email, 'reset_token' => $token])->row();
    }
    
    
    public function update_password($email, $password) {
        $this->db->where('email', $email);
        return $this->db->update('user', [
            'password' => $password,
            'reset_token' => null
        ]);
    }

    

    function auth($username,$password) {
        $query=$this->db->query("SELECT * FROM user WHERE username='$username' AND password='$password'");
        return $query->row_array();
            
    }
    
    // Cek jumlah login gagal dari IP dalam 10 menit terakhir
    public function countFailedAttempts($ip)
    {
        $tenMinutesAgo = date('Y-m-d H:i:s', strtotime('-10 minutes'));
    
        return $this->db->where('ip_address', $ip)
                        ->where('attempt_time >=', $tenMinutesAgo)
                        ->count_all_results('login_attempts');
    }
    
    // Catat 1 login gagal
    public function logFailedAttempt($ip, $user_agent)
    {
        $this->db->insert('login_attempts', [
            'ip_address' => $ip,
            'user_agent' => $user_agent
        ]);
    }
    
    // Hapus log gagal login (jika login berhasil)
    public function clearFailedAttempts($ip)
    {
        $this->db->delete('login_attempts', ['ip_address' => $ip]);
    }



    
    public function getByUsername($username)
    {
        return $this->db->get_where('user', ['username' => $username], 1)->row_array();
    }

    function getDataSession($userId) {
        $query=$this->db->query("SELECT * FROM user WHERE user_id='$userId'");
        return $query;
    }

    function getDataUser($postData)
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
        $this->db->where('user_id !=', 1);
        $records = $this->db->get('user')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('COUNT(*) as allcount');
        $this->db->where('user_id !=', 1);

        if ($searchQuery != '') {
            $this->db->where($searchQuery);
        }

        $records = $this->db->get('user')->result();
        $totalRecordwithFilter = $records[0]->allcount;

    
        
        $this->db->select('
            u.*,
            GROUP_CONCAT(ur.role_id ORDER BY ur.role_id SEPARATOR ",") AS roles
        ');
        $this->db->from('user u');
        $this->db->join('user_roles ur', 'ur.user_id = u.user_id', 'left');
        $this->db->where('u.user_id !=', 1);
        
        if ($searchQuery != '') {
            $this->db->where($searchQuery);
        }
        
        $this->db->group_by('u.user_id');
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        
        $records = $this->db->get()->result();




        $data = array();

        foreach($records as $record ){
           
            

            $data[] = array( 
                "nama" =>'<a href='.base_url('user/getDetail/'.$record->user_id).' class="viewUser" title="view" id="'.$record->user_id.'">
                            '.$record->nama.'
                            </a>',
                "username"=>$record->username,
                "email"=>$record->email,
                "role"=>$record->roles,
                "aksi" =>'<a class="btn btn-outline-secondary btn-xs editUser" title="Edit" id="'.$record->user_id.'">
                            <i class="la la-pencil-square-o"></i>
                            </a>
                            <a class="btn btn-outline-secondary btn-xs deletUser" id="'.$record->user_id.'" title="delete" name="'.$record->is_active.'">'.
                                ($record->is_active == 1 
                                      ? '<i class="la la-check text-success"></i>' 
                                      : '<i class="la la-ban text-danger"></i>'
                                  ) .
                            '</a>'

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

    function simpanUser($data)
    {
        $query=$this->db->insert('user', $data);
        return $query;
    }


    function delUserId($id,$status)
    {

        // $query = $this->db->delete('user', array('user_id'=> $id));
        // return $query;
        $newStatus = ($status == 1) ? 0 : 1;
        return $this->db->update('user', ['is_active' => $newStatus], ['user_id' => $id]);
    }


    function getUserId($userid) 
    {
       $user = $this->db->get_where('user', ['user_id' => $userid])->row_array();
       
        if (!$user) return false;
    
        $roles = $this->db
            ->select('role_id')
            ->from('user_roles')
            ->where('user_id', $userid)
            ->get()
            ->result_array();
    
        $user['akses'] = array_column($roles, 'role_id');
        return $user;
    }

    function postUserId($data,$id)
    {

        $query = $this->db->update('user', $data, array('user_id'=> $id));
        return $query;
    }

    function getUserProfil($userid) {
      $query=$this->db->query("
        SELECT user.nama as nama_user, rumah.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,rumah.nama,date_create,verif FROM rumah,user,kecamatan,desa WHERE user.user_id=rumah.user_id AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND rumah.user_id='$userid'   
        UNION ALL
        SELECT user.nama as nama_user, tradisional.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,tradisional.nama,date_create,verif FROM tradisional,user,kecamatan,desa WHERE user.user_id=tradisional.user_id AND tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND tradisional.user_id='$userid' 
        UNION ALL
        SELECT user.nama as nama_user, susun.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,susun.nama_lembaga as nama,date_create,verif FROM susun,user,kecamatan,desa WHERE user.user_id=susun.user_id AND susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa AND susun.user_id='$userid' 
        UNION ALL
        SELECT user.nama as nama_user, khusus.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,khusus.nama,date_create,verif FROM khusus,user,kecamatan,desa WHERE user.user_id=khusus.user_id AND khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa AND khusus.user_id='$userid' 
        UNION ALL
        SELECT user.nama as nama_user, komersil.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,komersil.nama_perumahan as nama,date_create,verif FROM komersil,user,kecamatan,desa WHERE user.user_id=komersil.user_id AND komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND komersil.user_id='$userid'"  );
            return $query;  
        
    }
    

    function getUserRumah($userid,$tanggalAwal,$tanggalAkhir,$desa) 
    {
        // var_dump($tanggal);
        
        if($tanggalAwal==null) {
            
        $query=$this->db->query("
        SELECT user.nama as nama_user, rumah.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,rumah.nama,date_create FROM rumah,user,kecamatan,desa WHERE user.user_id=rumah.user_id AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND rumah.user_id='$userid'  AND rumah.id_desa='$desa' 
        UNION ALL
        SELECT user.nama as nama_user, tradisional.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,tradisional.nama,date_create FROM tradisional,user,kecamatan,desa WHERE user.user_id=tradisional.user_id AND tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND tradisional.user_id='$userid' AND tradisional.id_desa='$desa' 
        UNION ALL
        SELECT user.nama as nama_user, susun.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,susun.nama_lembaga as nama,date_create FROM susun,user,kecamatan,desa WHERE user.user_id=susun.user_id AND susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa AND susun.user_id='$userid' AND susun.id_desa='$desa' 
        UNION ALL
        SELECT user.nama as nama_user, khusus.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,khusus.nama,date_create FROM khusus,user,kecamatan,desa WHERE user.user_id=khusus.user_id AND khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa AND khusus.user_id='$userid' AND khusus.id_desa='$desa' 
        UNION ALL
        SELECT user.nama as nama_user, komersil.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,komersil.nama_perumahan as nama,date_create FROM komersil,user,kecamatan,desa WHERE user.user_id=komersil.user_id AND komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND komersil.user_id='$userid' AND komersil.id_desa='$desa'"  );
            return $query;
        } else {
            
        $query=$this->db->query("
        SELECT id,verif, user.nama as nama_user, rumah.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,rumah.nama,date_create FROM rumah,user,kecamatan,desa WHERE user.user_id=rumah.user_id AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND rumah.user_id='$userid' AND rumah.id_desa='$desa'  AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        UNION ALL
        SELECT id,verif, user.nama as nama_user, tradisional.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,tradisional.nama,date_create FROM tradisional,user,kecamatan,desa WHERE user.user_id=tradisional.user_id AND tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND tradisional.user_id='$userid' AND tradisional.id_desa='$desa'  AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        UNION ALL
        SELECT id,verif, user.nama as nama_user, susun.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,susun.nama_lembaga as nama,date_create FROM susun,user,kecamatan,desa WHERE user.user_id=susun.user_id AND susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa AND susun.user_id='$userid' AND susun.id_desa='$desa'  AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        UNION ALL
        SELECT id,verif, user.nama as nama_user, khusus.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,khusus.nama,date_create FROM khusus,user,kecamatan,desa WHERE user.user_id=khusus.user_id AND khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa AND khusus.user_id='$userid' AND khusus.id_desa='$desa'  AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        UNION ALL
        SELECT id,verif, user.nama as nama_user, komersil.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,komersil.nama_perumahan as nama,date_create FROM komersil,user,kecamatan,desa WHERE user.user_id=komersil.user_id AND komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND komersil.user_id='$userid' AND komersil.id_desa='$desa'  AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'");
        return $query;
        }
    
     
        
    }
    
     function getUserRumahDesa($desa,$tanggalAwal,$tanggalAkhir) 
    {
     
        $query=$this->db->query("
        SELECT id,verif, user.nama as nama_user, rumah.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,rumah.nama,date_create FROM rumah,user,kecamatan,desa WHERE user.user_id=rumah.user_id AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND nama_desa like '$desa' AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        UNION ALL
        SELECT id,verif, user.nama as nama_user, tradisional.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,tradisional.nama,date_create FROM tradisional,user,kecamatan,desa WHERE user.user_id=tradisional.user_id AND tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND nama_desa='$desa' AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        UNION ALL
        SELECT id,verif, user.nama as nama_user, susun.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,susun.nama_lembaga as nama,date_create FROM susun,user,kecamatan,desa WHERE user.user_id=susun.user_id AND susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa AND nama_desa='$desa' AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        UNION ALL
        SELECT id,verif, user.nama as nama_user, khusus.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,khusus.nama,date_create FROM khusus,user,kecamatan,desa WHERE user.user_id=khusus.user_id AND khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa AND nama_desa='$desa' AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        UNION ALL
        SELECT id,verif, user.nama as nama_user, komersil.user_id,kategori,username,role,nama_kecamatan,nama_desa,alamat,komersil.nama_perumahan as nama,date_create FROM komersil,user,kecamatan,desa WHERE user.user_id=komersil.user_id AND komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND nama_desa='$desa' AND DATE(date_create) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'");
        return $query;

    }



}
