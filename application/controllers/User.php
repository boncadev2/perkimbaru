<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class User extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('menuModel');

    }

    private function actorRoles()
    {
        return array_map('intval', array_column(roleAkun($this->session->userdata('userid')), 'id'));
    }

    private function requireRoleAdministrator()
    {
        if (!in_array(1, $this->actorRoles(), true)) {
            show_error('Pengaturan hak akses hanya dapat diubah oleh Administrator.', 403);
        }
    }

    private function requireManageUser($id)
    {
        if (!is_scalar($id) || trim((string)$id) === '') {
            show_error('ID pengguna wajib diisi.', 400);
        }
        $actorRoles = $this->actorRoles();
        if (!in_array(1, $actorRoles, true)
            && array_diff(array_column(roleAkun($id), 'id'), $actorRoles)) {
            show_error('Anda tidak dapat mengelola pengguna dengan hak akses di luar kewenangan Anda.', 403);
        }
    }

    private function assignableRoles($roles)
    {
        if ($roles === null) {
            return [];
        }
        if (!is_array($roles)) {
            show_error('Daftar role tidak valid.', 400);
        }
        $selected = [];
        foreach ($roles as $role) {
            if (!is_scalar($role) || !ctype_digit((string)$role) || (int)$role < 1) {
                show_error('Role tidak valid.', 400);
            }
            $selected[(int)$role] = (int)$role;
        }
        if (!$selected) {
            return [];
        }
        $known = $this->db->where_in('id', $selected)->count_all_results('roles');
        if ($known !== count($selected)) {
            show_error('Salah satu role tidak ditemukan.', 400);
        }
        $actorRoles = $this->actorRoles();
        if (!in_array(1, $actorRoles, true) && array_diff($selected, $actorRoles)) {
            show_error('Anda hanya dapat memberikan role yang Anda miliki.', 403);
        }
        return array_values($selected);
    }

    private function saveRoleMenus($roleId, $menus)
    {
        $selected = [];
        foreach ((array)$menus as $menu) {
            if (!is_scalar($menu) || !ctype_digit((string)$menu) || (int)$menu < 1) {
                show_error('Menu tidak valid.', 400);
            }
            $selected[(int)$menu] = (int)$menu;
        }
        if ($selected && $this->db->where_in('id', $selected)->count_all_results('menus') !== count($selected)) {
            show_error('Salah satu menu tidak ditemukan.', 400);
        }

        $current = array_column($this->db->select('menu_id')->where('role_id', $roleId)
            ->get('menu_access')->result_array(), 'menu_id');
        $removed = array_diff($current, $selected);
        if ($removed) {
            $this->db->where('role_id', $roleId)->where_in('menu_id', $removed)->delete('menu_access');
        }
        foreach (array_diff($selected, $current) as $menuId) {
            $this->db->insert('menu_access', [
                'role_id' => $roleId, 'menu_id' => $menuId,
                'is_view' => 1, 'is_create' => 0, 'is_update' => 0
            ]);
        }
    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		
		$data['roles'] = $this->db->get('roles')->result();
        $data['pilihMenu'] = $this->db->get('menus')->result();

        $actorRoles = $this->actorRoles();
        $isRoleAdministrator = in_array(1, $actorRoles, true);
        $data['assignableUserRoles'] = $isRoleAdministrator
            ? $data['roles']
            : array_filter($data['roles'], function ($role) use ($actorRoles) {
                return in_array((int) $role->id, $actorRoles, true);
            });
        $data['canViewRoleSettings'] = $isRoleAdministrator;
        $data['canCreateRole'] = $isRoleAdministrator && cekAkses(4, 'is_create');
        $data['canUpdateRole'] = $isRoleAdministrator && cekAkses(4, 'is_update');

        $data['menuAkses'] = $this->db
            ->select('r.id, r.role_name, GROUP_CONCAT(m.menu_name ORDER BY m.menu_name SEPARATOR ", ") AS menu_names')
            ->from('roles r')
            ->join('menu_access ma', 'r.id = ma.role_id', 'left')
            ->join('menus m', 'm.id = ma.menu_id', 'left')
            ->group_by('r.id, r.role_name')
            ->get()
            ->result();
         


		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/datauser',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataUser()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->userModel->getDataUser($postData);
        echo json_encode($response);	
	}
	

    

    public function simpanUser()
        {
            $akses = $this->assignableRoles($this->input->post('akses'));
            $this->db->trans_start(); // 🔒 TRANSACTION
        
            $dataUser = [
                'nama'     => $this->input->post('nama'),
                'email'    => $this->input->post('email'),
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'reset_token' => '',
                'foto'     => $this->input->post('foto64')
            ];
        
            $this->db->insert('user', $dataUser);
            $user_id = $this->db->insert_id();
        
            // insert role
            if ($akses) {
                foreach ($akses as $role_id) {
                    $this->db->insert('user_roles', [
                        'user_id' => $user_id,
                        'role_id' => $role_id
                    ]);
                }
            }
        
            $this->db->trans_complete(); // 🔒 END TRANSACTION
        
            echo json_encode([
                'success' => $this->db->trans_status()
            ]);
        }

        public function editUser()
        {
            $id = $this->input->post('idUser');
        
            if (!$id) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID user tidak ditemukan'
                ]);
                return;
            }
        
            $this->requireManageUser($id);
            $akses = $this->assignableRoles($this->input->post('akses'));
            $this->db->trans_start(); // 🔒 TRANSACTION
        
            // Data user
            $data = [
                'nama'     => $this->input->post('nama'),
                'email'    => $this->input->post('email'),
                'username' => $this->input->post('username'),
                'foto'     => $this->input->post('foto64')
            ];
        
            // Update password hanya jika diisi
            if (!empty($this->input->post('password'))) {
                $data['password'] = password_hash(
                    $this->input->post('password'),
                    PASSWORD_DEFAULT
                );
                $data['reset_token'] = '';
            }
        
            // Update tabel user
            $this->db->where('user_id', $id)->update('user', $data);
        
            // Hapus role lama
            $this->db->where('user_id', $id)->delete('user_roles');
        
            // Insert role baru
            if ($akses) {
                foreach ($akses as $role_id) {
                    $this->db->insert('user_roles', [
                        'user_id' => $id,
                        'role_id' => $role_id
                    ]);
                }
            }
        
            $this->db->trans_complete(); // 🔒 END TRANSACTION
        
            // Response
            if ($this->db->trans_status() === FALSE) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal update user'
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'message' => 'User berhasil diupdate'
                ]);
            }
        }



	public function delUserId(){

        $userid = $this->input->post('userid');
        $this->requireManageUser($userid);
        $status = $this->input->post('status');
        $delUser = $this->userModel->delUserId($userid,$status);

        if($delUser) {
            $response = array(
                'success'     => true,
                'data'        => $status
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);
    }
    
    
    public function getUserId()
    {
        $userid = $this->input->post('userid');
    
        $this->requireManageUser($userid);
        $user = $this->userModel->getUserId($userid);
        if ($user) {
            unset($user['password'], $user['reset_token'], $user['reset_expires'], $user['role']);
        }
        
        echo json_encode([
            'success' => $user ? true : false,
            'data'    => $user
        ]);
    }




    public function getDetail(){

        $user = $this->uri->segment(3);
        $tanggalAwal = $this->uri->segment(4);
        $tanggalAkhir = $this->uri->segment(5);
        $desa = $this->uri->segment(6);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		
        $data['rumah'] = $this->userModel->getUserRumah($user,$tanggalAwal,$tanggalAkhir,$desa)->result();
       $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/dataUserDetail',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/nodata',$data);
            $this->load->view('_partials/footer');
        }



    }
    
       public function detailDesa(){

        $desa = $this->uri->segment(3);
        $desa = str_replace('%20', ' ', $desa); 
        
        $tanggalAwal = $this->uri->segment(4);
        $tanggalAkhir = $this->uri->segment(5);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->userModel->getUserRumahDesa($desa,$tanggalAwal,$tanggalAkhir)->result();
        // var_dump($tanggalAwal,$desa,$tanggalAkhir,$data['user'], ); 
		
        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/dataUserDetailDesa',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/nodata',$data);
            $this->load->view('_partials/footer');
        }



    }
    

    public function cetakUserPDF() 
    {

        $user = $this->uri->segment(3);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->userModel->getUserRumah($user)->result();
        $html = $this->load->view('admin/datauserpdf',$data,true);
        $mpdf = new Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output();    

    }
    
     public function getProfil(){

        $user = $this->uri->segment(3);
        $userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['rumah'] = $this->userModel->getUserProfil($userId)->result();
          $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
        if($data['rumah']!=null) {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/dataUserDetail',$data);
            $this->load->view('_partials/footer');
        } else {
            $this->load->view('_partials/header');
            $this->load->view('_partials/navbar',$data);
            $this->load->view('_partials/sidebar',$data);
            $this->load->view('admin/nodata',$data);
            $this->load->view('_partials/footer');
        }



    }

    //tambah menu

    public function simpanMenu()
    {
        $this->requireRoleAdministrator();
        $this->db->trans_start();
        if ($this->db->insert('roles', ['role_name' => $this->input->post('namaAkses')])) {
            $this->saveRoleMenus($this->db->insert_id(), $this->input->post('aksesMenu'));
        }
        $this->db->trans_complete();
        echo json_encode(['success' => $this->db->trans_status()]);
    }

    public function getMenuByRole()
        {
        
            $role_id = $this->input->post('roleId');
            $roles = $this->menuModel->getMenuByRole($role_id);
        
            echo json_encode([
                'success' => $roles ? true : false,
                'data'    => $roles
            ]);
        }

    public function updateMenu()
    {
        $this->requireRoleAdministrator();
        $roleId = $this->input->post('idRole');
        if (!is_scalar($roleId) || !ctype_digit((string)$roleId)
            || !$this->db->where('id', $roleId)->count_all_results('roles')) {
            show_error('Role tidak ditemukan.', 404);
        }

        $this->db->trans_start();
        $namaAkses = trim((string)$this->input->post('namaAkses'));
        if ($namaAkses !== '') {
            $this->db->where('id', $roleId)->update('roles', ['role_name' => $namaAkses]);
        }
        $this->saveRoleMenus($roleId, $this->input->post('aksesMenu'));
        $this->db->trans_complete();
        echo json_encode(['success' => $this->db->trans_status()]);
    }

    public function hapusMenuAkses($roleId)
    {
        $this->requireRoleAdministrator();
        if ((int)$roleId === 1) {
            show_error('Role Administrator tidak dapat dihapus.', 403);
        }
        $this->db->trans_start();
        $this->db->where('role_id', $roleId)->delete('menu_access');
        $this->db->where('role_id', $roleId)->delete('user_roles');
        $this->db->where('id', $roleId)->delete('roles');
        $this->db->trans_complete();
        echo json_encode(['success' => $this->db->trans_status()]);
    }

    public function getDataRoles() {
    
        $dataRules = $this->db->query("SELECT * FROM roles")->result();
        echo json_encode([
            'success' => $dataRules ? true : false,
            'data'    => $dataRules
        ]);
    }

    public function getDetailMenuRole()
    {
        $roleId = $this->input->post('roleId');

        $data = $this->db
            ->select('
                ma.menu_id,
                m.menu_name,
                ma.is_view,
                ma.is_create,
                ma.is_update
            ')
            ->from('menu_access ma')
            ->join('menus m', 'm.id = ma.menu_id')
            ->where('ma.role_id', $roleId)
            ->order_by('m.menu_name', 'ASC')
            ->get()
            ->result();

        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    public function updateMenuAccessSingle()
{
    $this->requireRoleAdministrator();
    $roleId = $this->input->post('role_id');
    $menuId = $this->input->post('menu_id');
    $field  = $this->input->post('field');
    $value  = $this->input->post('value');

    if (!in_array($field, ['is_view', 'is_create', 'is_update', 'is_delete'], true)
        || !is_scalar($value) || !in_array((string)$value, ['0', '1'], true)
        || !is_scalar($roleId) || !is_scalar($menuId)) {
        show_error('Izin menu tidak valid.', 400);
    }

    $exists = $this->db
        ->where('role_id', $roleId)
        ->where('menu_id', $menuId)
        ->get('menu_access')
        ->row();

    if ($exists) {
        $saved = $this->db
            ->where('role_id', $roleId)
            ->where('menu_id', $menuId)
            ->update('menu_access', [
                $field => (int)$value
            ]);
    } else {
        $saved = $this->db->insert('menu_access', [
            'role_id' => (int)$roleId,
            'menu_id' => (int)$menuId,
            $field    => (int)$value
        ]);
    }

    echo json_encode([
        'success' => $saved
    ]);
}
        
}
