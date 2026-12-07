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
	
    public function forgotPassword()
    {
        $email = $this->input->post('email_forgot');
        $publicUrl = getenv('PERKIM_PUBLIC_URL');
        $sender = getenv('PERKIM_SMTP_USER');
        if ($publicUrl && $sender && is_string($email) && filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            $user = $this->userModel->getResetAccount(trim($email));
            if ($user) {
                $token = bin2hex(random_bytes(32));
                if ($this->userModel->saveResetToken($user->user_id, $token)) {
                    $url = rtrim($publicUrl, '/') . '/login/reset_password' . '?' . http_build_query([
                        'user_id' => $user->user_id, 'token' => $token
                    ]);
                    $this->email->from($sender, 'PERKIM');
                    $this->email->to($user->email);
                    $this->email->subject('Reset kata sandi');
                    $this->email->message('Buka <a href="' . html_escape($url) . '">tautan reset kata sandi</a>. Tautan berlaku 30 menit.');
                    if (!$this->email->send()) {
                        log_message('error', 'Pengiriman email reset kata sandi gagal.');
                    }
                }
            }
        }
        $this->resetResponse(true, 'Jika email terdaftar untuk satu akun aktif, tautan reset akan dikirim.');
    }

    public function reset_password()
    {
        $userId = $this->input->get('user_id');
        $token = $this->input->get('token');
        $this->output->set_header('Referrer-Policy: no-referrer')
            ->set_header('Cache-Control: no-store');
        if (!$this->userModel->getValidResetToken($userId, $token)) {
            show_error('Tautan reset tidak valid atau sudah kedaluwarsa.', 400);
        }
        $this->load->view('web/lupa_password.php', ['userId' => $userId, 'token' => $token]);
    }

    public function change_password()
    {
        $password = $this->input->post('password_baru');
        if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72
            || strpos($password, "\0") !== false) {
            $this->resetResponse(false, 'Kata sandi harus berisi 8–72 byte.');
            return;
        }
        $saved = $this->userModel->resetPassword(
            $this->input->post('user_id'), $this->input->post('token'), $password
        );
        $this->resetResponse($saved, $saved ? 'Kata sandi diperbarui. Silakan masuk kembali.'
            : 'Tautan reset tidak valid atau sudah kedaluwarsa.');
    }

    private function resetResponse($success, $message)
    {
        $this->output->set_content_type('application/json')
            ->set_output(json_encode(['success' => $success, 'message' => $message]));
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
        $password = $this->input->post('password');
    
    	$user = $this->userModel->getByUsername($username); // ganti auth() jadi ambil user berdasarkan username

        if ($user && is_string($password) && password_verify($password, $user['password'])) {


		$roles = array_map('intval', array_column(roleAkun($user['user_id']), 'id'));


    		if ($user['is_active'] != 1) {
    			echo json_encode([
    				'success' => false,
    				'message' => 'Akun belum aktif'
    			]);
    			return;
    		}
    		
    		$this->userModel->clearFailedAttempts($ip);
    
            $this->session->sess_regenerate(true);
    		$this->session->set_userdata([
    			'username' => $user['username'],
    			'userid' => $user['user_id'],
    			'isLogin' => true,
                    'role_ids' => $roles,
    		]);
    
            $this->session->unset_userdata(['role', 'role_id']);
            $target = '';
            if (cekAkses(1, 'is_view')) {
                $target = 'dashboard';
            } else {
                $this->load->model('menuModel');
                foreach ($this->menuModel->getMenuByUser($user['user_id']) as $menu) {
                    if (preg_match('~^[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*$~D', (string)$menu->url)
                        && cekAkses($menu->id, 'is_view')) {
                        $target = $menu->url;
                        break;
                    }
                }
            }

    		echo json_encode([
    			'success' => true,
    			'message' => 'Login berhasil',
                'redirect' => base_url($target),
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
