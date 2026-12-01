<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Wilayah extends CI_Controller {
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
		$this->load->view('admin/wilayah',$data);
		$this->load->view('_partials/footer');

	}

	public function simpanPolygon() {
		$data = array(
            'nama'     => $this->input->post('namawilayah'),
			'polygon'     => $this->input->post('polygon'),
            'warna'     => $this->input->post('warna'),
        );
        

        $result = $this->rumahModel->simpanPolygon($data);

        if($result) {
            $response = array(
                'success'     => true
            );

        } else {

            $response = array(
                'success'     => false
            );
                   
        }

        echo json_encode($response);	
	}

    public function getWilayah()
    {

        $result = $this->rumahModel->getWilayahAll();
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

    public function delWilayahId(){

        $id = $this->input->post('id');
        $result = $this->rumahModel->delWilayahId($id);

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