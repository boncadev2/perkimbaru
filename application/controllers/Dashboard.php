<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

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
		$this->load->view('admin/dashboard',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataDashboard()
	{
		$result= $this->rumahModel->geDataDashboard();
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

	public function getNotifikasi()
	{
		$role=  $this->session->userdata('role');
		$userId=  $this->session->userdata('userid');

		if($role==3) {
			$response = array(
                'success'     => false
            );
		} else {

			$result= $this->rumahModel->getNotifikasi();
			$result2= $this->rumahModel->getCountNotifikasi();
			if($result) {
				$response = array(
					'success'     => true,
					'data'        => $result,
					'data2'        => $result2
				);
	
			} else {
	
				$response = array(
					'success'     => false
				);
			}
		}



        echo json_encode($response);

	}

	public function getPemetaan()
	{
	
        $result = $this->rumahModel->getRumahAll();
        $result2 = $this->rumahModel->getWilayahAll();

		if($result) {
            $response = array(
                'success'     => true,
                'data'        => $result,
                'wilayah'        => $result2,

            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);

	}

}
