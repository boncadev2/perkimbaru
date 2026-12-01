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

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		
		$data['roles'] = $this->db->get('roles')->result();
        $data['pilihMenu'] = $this->db->get('menus')->result();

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
            if (!$this->session->userdata('isLogin') || $this->session->userdata('role') != '1') {
                show_error('Akses ditolak', 403);
                return;
            }
        
            $this->db->trans_start(); // 🔒 TRANSACTION
        
            $dataUser = [
                'nama'     => $this->input->post('nama'),
                'email'    => $this->input->post('email'),
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'foto'     => $this->input->post('foto64')
            ];
        
            $this->db->insert('user', $dataUser);
            $user_id = $this->db->insert_id();
        
            // insert role
            $akses = $this->input->post('akses');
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
            // Proteksi akses
            if (
                !$this->session->userdata('isLogin') ||
                $this->session->userdata('role') != '1'
            ) {
                show_error('Akses ditolak', 403);
                return;
            }
        
            // Ambil ID user
            $id = $this->input->post('idUser');
        
            if (!$id) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID user tidak ditemukan'
                ]);
                return;
            }
        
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
            }
        
            // Update tabel user
            $this->db->where('user_id', $id)->update('user', $data);
        
            // Hapus role lama
            $this->db->where('user_id', $id)->delete('user_roles');
        
            // Insert role baru
            $akses = $this->input->post('akses'); // array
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
    
        $user = $this->userModel->getUserId($userid);
        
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
        
            $this->db->trans_start(); // 🔒 TRANSACTION
        
            $dataRole = [
                'role_name'     => $this->input->post('namaAkses'),

            ];
        
            $this->db->insert('roles', $dataRole);
            $role_id = $this->db->insert_id();
        
            // insert role
            $aksesMenu = $this->input->post('aksesMenu');
            if ($aksesMenu) {
                foreach ($aksesMenu as $menu_id) {
                    $this->db->insert('menu_access', [
                        'role_id' => $role_id,
                        'menu_id' => $menu_id
                    ]);
                }
            }
        
            $this->db->trans_complete(); // 🔒 END TRANSACTION
        
            echo json_encode([
                'success' => $this->db->trans_status()
            ]);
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
        // Proteksi akses
        if (
            !$this->session->userdata('isLogin') ||
            $this->session->userdata('role') != '1'
        ) {
            show_error('Akses ditolak', 403);
            return;
        }
    
        // Ambil ID role
        $role_id = $this->input->post('idRole');
        $aksesMenu = $this->input->post('aksesMenu'); // array

        $this->db->query(
        "DELETE FROM menu_access WHERE role_id = ?",
        [$role_id]  
        );

        if ($role_id) {
            foreach ($aksesMenu as $menu_id) {
                $this->db->insert('menu_access', [
                    'role_id' => $role_id,
                    'menu_id' => $menu_id
                ]);
            }
        }
        echo json_encode([
            'success' => true,
            'message' => 'Akses berhasil diupdate'
        ]);
        
    }

    public function hapusMenuAkses($roleId)
    {
        
        $this->db->query("DELETE FROM roles WHERE id = ?", [$roleId]);
        echo json_encode([
            'success' => true,
            'message' => 'Akses berhasil dihapus'
        ]);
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
    $roleId = $this->input->post('role_id');
    $menuId = $this->input->post('menu_id');
    $field  = $this->input->post('field');
    $value  = $this->input->post('value');

    if (!in_array($field, [
        'is_view',
        'is_create',
        'is_update'
    ])) {
        echo json_encode([
            'success' => false
        ]);
        return;
    }

    $this->db
        ->where('role_id', $roleId)
        ->where('menu_id', $menuId)
        ->update('menu_access', [
            $field => $value
        ]);

    echo json_encode([
        'success' => true
    ]);
}
        
}
