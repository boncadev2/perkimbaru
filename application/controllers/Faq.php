<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Faq extends CI_Controller {

	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
		$this->load->model('menuModel');
    }

	public function index()
	{
		$data['user'] = null;
		$data['menus'] = array();

		if($this->session->userdata('isLogin') == TRUE) {  
			$userId = $this->session->userdata('userid');
			$data['user'] = $this->userModel->getDataSession($userId)->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);
		}
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar', $data);
		$this->load->view('_partials/sidebar', $data);
		$this->load->view('admin/faq', $data);
		$this->load->view('_partials/footer');
	}
}
