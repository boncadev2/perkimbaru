<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DashboardDetail extends CI_Controller {

	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
		$this->load->model('rumahModel');
		$this->load->model('menuModel');


    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/dashboard_detail',$data);
		$this->load->view('_partials/footer');

	}
	
		public function perumahan()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/dashboard_perumahan',$data);
		$this->load->view('_partials/footer');

	}
	
		public function permukiman()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
        $data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/dashboard_permukiman',$data);
		$this->load->view('_partials/footer');

	}
	
	public function getDataDashboardPerumahan()
	{
		$result= $this->rumahModel->getDataDashboardPerumahan();
		if($result) {
            $response = array(
                'success'     => true,
                'data'        => $result
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);

	}

	public function getDataDashboardPermukiman()
	{
		$result= $this->rumahModel->getDataDashboardPermukiman();
		if($result) {
            $response = array(
                'success'     => true,
                'data'        => $result
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);

	}


}
