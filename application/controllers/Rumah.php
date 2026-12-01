<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Rumah extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('rumahModel');

    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rumah',$data);
		$this->load->view('_partials/footer');

	}

	public function getDataRumah()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahModel->getDataRumah($postData);
        echo json_encode($response);	
	}

	public function getRumahId()
	{
		$id = $this->input->post('id');
        $result = $this->rumahModel->getRumahId($id);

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

    //verifikasi
    public function getDataRumahVerifikasi()
    {
        // POST data
        $postData = $this->input->post();
        // Get data
        $response = $this->rumahModel->getDataRumahVerifikasi($postData);
        echo json_encode($response);	
	}

    //verifikasi post
    public function postValidasi()
    {
        // POST data
        $id = $this->input->post('userid');
        $response = $this->rumahModel->postValidasi($id);
        echo json_encode($response);	
	}

    

        
}