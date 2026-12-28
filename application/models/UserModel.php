<?php
class userModel extends CI_Model {
    
    
    public function getResetAccount($email)
    {
        $rows = $this->db->select('user_id, email')->where('email', $email)
            ->where('is_active', 1)->limit(2)->get('user')->result();
        return count($rows) === 1 ? $rows[0] : null;
    }

    public function saveResetToken($userId, $token)
    {
        $reset = (time() + 1800) . ':' . hash('sha256', $token);
        return $this->db->where('user_id', $userId)->where('is_active', 1)
            ->update('user', ['reset_token' => $reset]);
    }

    public function getValidResetToken($userId, $token)
    {
        if (!is_string($userId) || !preg_match('/^[1-9][0-9]{0,9}$/D', $userId)
            || !is_string($token) || !preg_match('/^[0-9a-f]{64}$/D', $token)) {
            return null;
        }
        $user = $this->db->select('reset_token')->where('user_id', $userId)
            ->where('is_active', 1)->get('user')->row();
        $stored = $user->reset_token ?? '';
        if (!preg_match('/^(\d+):([0-9a-f]{64})$/D', $stored, $parts)
            || (int)$parts[1] <= time() || !hash_equals($parts[2], hash('sha256', $token))) {
            return null;
        }
        return $stored;
    }

    public function resetPassword($userId, $token, $password)
    {
        $stored = $this->getValidResetToken($userId, $token);
        if (!$stored) {
            return false;
        }
        return $this->db->where('user_id', $userId)->where('is_active', 1)
            ->where('reset_token', $stored)
            ->update('user', ['password' => password_hash($password, PASSWORD_DEFAULT), 'reset_token' => ''])
            && $this->db->affected_rows() === 1;
    }

    function auth($username,$password) {
        $query=$this->db->query("SELECT * FROM user WHERE username=? AND password=?", [$username, $password]);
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
        $query=$this->db->query("SELECT * FROM user WHERE user_id=?", [$userId]);
        return $query;
    }

    function getDataUser($postData)
    {
        $response = array();

        ## Read value
        $draw = (int)($postData['draw'] ?? 0);
        $start = max(0, (int)($postData['start'] ?? 0));
        $rowperpage = max(1, min(500, (int)($postData['length'] ?? 25)));
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $sortable = ['username' => 'u.username', 'nama' => 'u.nama'];
        $requested = $postData['columns'][$columnIndex]['data'] ?? '';
        $columnName = is_string($requested) ? ($sortable[$requested] ?? 'u.username') : 'u.username';
        $columnSortOrder = ($postData['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $searchValue = $postData['search']['value'] ?? '';
        $searchValue = is_string($searchValue) ? trim($searchValue) : '';

        ## Search 



        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $this->db->where('user_id !=', 1);
        $records = $this->db->get('user')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('COUNT(*) as allcount');
        $this->db->where('user_id !=', 1);

        if ($searchValue !== '') {
            $this->filterUserDirectory($searchValue);
        }

        $records = $this->db->get('user')->result();
        $totalRecordwithFilter = $records[0]->allcount;

    
        
        $this->db->select('
            u.user_id, u.nama, u.username, u.email, u.is_active,
            GROUP_CONCAT(ur.role_id ORDER BY ur.role_id SEPARATOR ",") AS roles
        ');
        $this->db->from('user u');
        $this->db->join('user_roles ur', 'ur.user_id = u.user_id', 'left');
        $this->db->where('u.user_id !=', 1);
        
        if ($searchValue !== '') {
            $this->filterUserDirectory($searchValue);
        }
        
        $this->db->group_by('u.user_id');
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        
        $records = $this->db->get()->result();




        $data = array();

        foreach($records as $record ){
            $id = (int) $record->user_id;
            $isActive = (int) $record->is_active === 1;
            $statusAction = $isActive ? 'Nonaktifkan pengguna' : 'Aktifkan pengguna';
            $data[] = array( 
                "nama" => '<a class="viewUser" href="'.html_escape(base_url('user/getDetail/'.$id)).'">'.html_escape($record->nama ?: $record->username).'</a>',
                "username"=>$record->username,
                "email"=>$record->email,
                "role"=>$record->roles,
                "is_active" => (int) $isActive,
                "aksi" => '<div class="user-row-actions">'
                    . '<button type="button" class="user-icon-button editUser" data-user-id="'.$id.'" title="Ubah pengguna" aria-label="Ubah pengguna">'
                    . 'Ubah</button>'
                    . '<button type="button" class="user-icon-button deletUser" data-user-id="'.$id.'" data-active="'.(int) $isActive.'" title="'.$statusAction.'" aria-label="'.$statusAction.'">'
                    . ($isActive ? 'Nonaktifkan' : 'Aktifkan').'</button></div>'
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

    private function filterUserDirectory($searchValue)
    {
        $this->db->group_start()
            ->like('nama', $searchValue)
            ->or_like('username', $searchValue)
            ->or_like('email', $searchValue)
            ->group_end();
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
        SELECT user.nama as nama_user, rumah.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,rumah.nama,date_create,verif,rumah.id,'rumahumum' AS jenis_verifikasi FROM rumah,user,kecamatan,desa WHERE user.user_id=rumah.user_id AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND rumah.user_id=?
        UNION ALL
        SELECT user.nama as nama_user, tradisional.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,tradisional.nama,date_create,verif,tradisional.id,'rumahtradisional' AS jenis_verifikasi FROM tradisional,user,kecamatan,desa WHERE user.user_id=tradisional.user_id AND tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND tradisional.user_id=?
        UNION ALL
        SELECT user.nama as nama_user, susun.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,susun.nama_lembaga as nama,date_create,verif,susun.id,'rumahsusun' AS jenis_verifikasi FROM susun,user,kecamatan,desa WHERE user.user_id=susun.user_id AND susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa AND susun.user_id=?
        UNION ALL
        SELECT user.nama as nama_user, khusus.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,khusus.nama,date_create,verif,khusus.id,'rumahkhusus' AS jenis_verifikasi FROM khusus,user,kecamatan,desa WHERE user.user_id=khusus.user_id AND khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa AND khusus.user_id=?
        UNION ALL
        SELECT user.nama as nama_user, komersil.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,komersil.nama_perumahan as nama,date_create,verif,komersil.id,'rumahkomersil' AS jenis_verifikasi FROM komersil,user,kecamatan,desa WHERE user.user_id=komersil.user_id AND komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND komersil.user_id=? ORDER BY date_create DESC", [$userid, $userid, $userid, $userid, $userid]);
            return $query;  
        
    }
    

    function getUserRumah($userid,$tanggalAwal,$tanggalAkhir,$desa) 
    {
        // var_dump($tanggal);
        
        if($tanggalAwal==null) {
            
        $query=$this->db->query("
        SELECT user.nama as nama_user, rumah.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,rumah.nama,date_create FROM rumah,user,kecamatan,desa WHERE user.user_id=rumah.user_id AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND rumah.user_id=?  AND rumah.id_desa=?
        UNION ALL
        SELECT user.nama as nama_user, tradisional.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,tradisional.nama,date_create FROM tradisional,user,kecamatan,desa WHERE user.user_id=tradisional.user_id AND tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND tradisional.user_id=? AND tradisional.id_desa=?
        UNION ALL
        SELECT user.nama as nama_user, susun.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,susun.nama_lembaga as nama,date_create FROM susun,user,kecamatan,desa WHERE user.user_id=susun.user_id AND susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa AND susun.user_id=? AND susun.id_desa=?
        UNION ALL
        SELECT user.nama as nama_user, khusus.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,khusus.nama,date_create FROM khusus,user,kecamatan,desa WHERE user.user_id=khusus.user_id AND khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa AND khusus.user_id=? AND khusus.id_desa=?
        UNION ALL
        SELECT user.nama as nama_user, komersil.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,komersil.nama_perumahan as nama,date_create FROM komersil,user,kecamatan,desa WHERE user.user_id=komersil.user_id AND komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND komersil.user_id=? AND komersil.id_desa=?", [$userid, $desa, $userid, $desa, $userid, $desa, $userid, $desa, $userid, $desa]);
            return $query;
        } else {
            
        $query=$this->db->query("
        SELECT id,verif, user.nama as nama_user, rumah.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,rumah.nama,date_create FROM rumah,user,kecamatan,desa WHERE user.user_id=rumah.user_id AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND rumah.user_id=? AND rumah.id_desa=?  AND DATE(date_create) BETWEEN ? AND ?
        UNION ALL
        SELECT id,verif, user.nama as nama_user, tradisional.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,tradisional.nama,date_create FROM tradisional,user,kecamatan,desa WHERE user.user_id=tradisional.user_id AND tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND tradisional.user_id=? AND tradisional.id_desa=?  AND DATE(date_create) BETWEEN ? AND ?
        UNION ALL
        SELECT id,verif, user.nama as nama_user, susun.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,susun.nama_lembaga as nama,date_create FROM susun,user,kecamatan,desa WHERE user.user_id=susun.user_id AND susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa AND susun.user_id=? AND susun.id_desa=?  AND DATE(date_create) BETWEEN ? AND ?
        UNION ALL
        SELECT id,verif, user.nama as nama_user, khusus.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,khusus.nama,date_create FROM khusus,user,kecamatan,desa WHERE user.user_id=khusus.user_id AND khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa AND khusus.user_id=? AND khusus.id_desa=?  AND DATE(date_create) BETWEEN ? AND ?
        UNION ALL
        SELECT id,verif, user.nama as nama_user, komersil.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,komersil.nama_perumahan as nama,date_create FROM komersil,user,kecamatan,desa WHERE user.user_id=komersil.user_id AND komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND komersil.user_id=? AND komersil.id_desa=?  AND DATE(date_create) BETWEEN ? AND ?", [$userid, $desa, $tanggalAwal, $tanggalAkhir, $userid, $desa, $tanggalAwal, $tanggalAkhir, $userid, $desa, $tanggalAwal, $tanggalAkhir, $userid, $desa, $tanggalAwal, $tanggalAkhir, $userid, $desa, $tanggalAwal, $tanggalAkhir]);
        return $query;
        }
    
     
        
    }
    
     function getUserRumahDesa($desa,$tanggalAwal,$tanggalAkhir) 
    {
     
        $query=$this->db->query("
        SELECT id,verif, user.nama as nama_user, rumah.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,rumah.nama,date_create FROM rumah,user,kecamatan,desa WHERE user.user_id=rumah.user_id AND rumah.id_kec=kecamatan.id_kec AND rumah.id_desa=desa.id_desa AND nama_desa like ? AND DATE(date_create) BETWEEN ? AND ?
        UNION ALL
        SELECT id,verif, user.nama as nama_user, tradisional.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,tradisional.nama,date_create FROM tradisional,user,kecamatan,desa WHERE user.user_id=tradisional.user_id AND tradisional.id_kec=kecamatan.id_kec AND tradisional.id_desa=desa.id_desa AND nama_desa=? AND DATE(date_create) BETWEEN ? AND ?
        UNION ALL
        SELECT id,verif, user.nama as nama_user, susun.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,susun.nama_lembaga as nama,date_create FROM susun,user,kecamatan,desa WHERE user.user_id=susun.user_id AND susun.id_kec=kecamatan.id_kec AND susun.id_desa=desa.id_desa AND nama_desa=? AND DATE(date_create) BETWEEN ? AND ?
        UNION ALL
        SELECT id,verif, user.nama as nama_user, khusus.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,khusus.nama,date_create FROM khusus,user,kecamatan,desa WHERE user.user_id=khusus.user_id AND khusus.id_kec=kecamatan.id_kec AND khusus.id_desa=desa.id_desa AND nama_desa=? AND DATE(date_create) BETWEEN ? AND ?
        UNION ALL
        SELECT id,verif, user.nama as nama_user, komersil.user_id,kategori,username,nama_kecamatan,nama_desa,alamat,komersil.nama_perumahan as nama,date_create FROM komersil,user,kecamatan,desa WHERE user.user_id=komersil.user_id AND komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND nama_desa=? AND DATE(date_create) BETWEEN ? AND ?", [$desa, $tanggalAwal, $tanggalAkhir, $desa, $tanggalAwal, $tanggalAkhir, $desa, $tanggalAwal, $tanggalAkhir, $desa, $tanggalAwal, $tanggalAkhir, $desa, $tanggalAwal, $tanggalAkhir]);
        return $query;

    }



}
