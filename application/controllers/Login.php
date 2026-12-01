<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct(){ 
        parent::__construct();
		$this->load->model('userModel');
    }


	public function index()
	{
		// $this->load->view('_partials/header');
		// $this->load->view('_partials/navbar');
		// $this->load->view('_partials/sidebar');
		$this->load->view('web/login.php');
		// $this->load->view('_partials/footer');

		
	}
	
	public function forgotPassword() {
	    $email = $this->input->post('email_forgot');
	    $user = $this->userModel->get_user_by_email($email);
	    
	    if ($user) {
                $token = bin2hex(random_bytes(16));
                $this->userModel->save_token($email, $token);

                $reset_link = base_url('login/reset_password?email=' . urlencode($email) . '&token=' . $token);

                // Konfigurasi Email
                $this->email->from('bonca.dev2@gmail.com', 'Ocu Rahman');
                $this->email->to($email);
                $this->email->subject('Reset Password');
                $this->email->message("Klik link untuk reset password: <a href='$reset_link'>$reset_link</a>");

                if ($this->email->send()) {
                    	    
            	    echo json_encode([
                			'success' => true,
                			'message' => 'Link reset password telah dikirim ke email.',
                		]);
                } else {
                   echo json_encode([
                			'success' => false,
                			'message' => 'gagal mengirimkan email.',
                		]);
                		show_error($this->email->print_debugger());
                }
            } else {
                    echo json_encode([
                    			'success' => false,
                    			'message' => 'Email tidak ditemukan.',
                    		]);
            }
            

	}
	
	public function reset_password() {
	    
        $email = $this->input->get('email');
        $token = $this->input->get('token');

        $user = $this->userModel->get_user_by_token($email, $token);
        if ($user) {
            $this->load->view('web/lupa_password.php', ['email' => $email]);
        } else {
            echo "Link reset tidak valid atau sudah digunakan.";
        }
    }
    
    public function change_password() {
    	$email = $this->input->post('email');
        $password = password_hash($this->input->post('password_baru'), PASSWORD_DEFAULT);

        $upd = $this->userModel->update_password($email, $password);
        if ($upd) {
             echo json_encode([
                'success' => true,
                'message' => 'Password berhasil diubah. Silakan login kembali'
            ]);
        } else {
             echo json_encode([
                'success' => false,
                'message' => 'Password Gagal diubah. Silakan hubungi administrator'
             ]);
        }
      
    }
    
    
    

    public function auth()
    {
    	if (!$this->input->is_ajax_request()) {
    		show_error('No direct script access allowed');
    		return;
    	}
    	
    	$ip = $this->input->ip_address();
        $userAgent = $this->input->user_agent();
        
        // Cek apakah IP ini sudah terlalu banyak gagal login
        $attempts = $this->userModel->countFailedAttempts($ip);
        
        if ($attempts >= 5) {
            echo json_encode([
                'success' => false,
                'message' => 'Terlalu banyak percobaan login. Coba lagi dalam 10 menit.'
            ]);
            return;
        }


    
    	$username = $this->input->post('username', true); // TRUE = XSS Filtering
    	$password = $this->input->post('password', true);
    
    	$user = $this->userModel->getByUsername($username); // ganti auth() jadi ambil user berdasarkan username

    	if ($user && password_verify($password, $user['password'])) {


		$role = $this->db->select('role_id')->where('user_id', $user['user_id'])->get('user_roles')->row();


    		if ($user['is_active'] != 1) {
    			echo json_encode([
    				'success' => false,
    				'message' => 'Akun belum aktif'
    			]);
    			return;
    		}
    		
    		$this->userModel->clearFailedAttempts($ip);
    
    		$this->session->set_userdata([
    			'username' => $user['username'],
    			'role' => $user['role'],
    			'userid' => $user['user_id'],
    			'isLogin' => true,
				'role_id' => isset($role->role_id) ? $role->role_id : null,
    		]);
    
    		echo json_encode([
    			'success' => true,
    			'message' => 'Login berhasil',
    			'redirect' => base_url('dashboard'),
    			'username' => $user['username'],
    		]);
    	} else {
    	    $this->userModel->logFailedAttempt($ip, $userAgent);
    		echo json_encode([
    			'success' => false,
    			'message' => 'Username atau password salah'
    		]);
    	}
    }




	public function logout() {    
		$this->session->sess_destroy();
		$url=base_url('login');
		redirect($url);
    }
}
