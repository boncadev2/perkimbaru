<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Rekap extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('rumahModel');
        $this->load->model('kecamatan');

    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();

		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/rekap',$data);
		$this->load->view('_partials/footer');

	}

    public function getKecamatan()
    {
        $keyword = $this->input->post('searchTerm');
		$data = $this->kecamatan->getKecamatan($keyword)->result();
		echo json_encode($data);
    }

    public function getDesa()
    {
        $keyword = $this->input->post('searchTerm');
        $idkec = $this->input->post('idkec');
		$data = $this->kecamatan->getDesa($keyword,$idkec)->result();
		echo json_encode($data);
    }

    public function getDataRekap()
    {
        $iddesa = $this->input->post('iddesa');
        $idkec = $this->input->post('idkec');

        if($iddesa=='') {
            $data = $this->kecamatan->getRekapKecamatan($idkec)->result(); 
        } else {
            $data = $this->kecamatan->getRekapDesa($iddesa)->result();
        }

		
        if($data) {
            $response = array(
                'success'     => true,
                'data'        => $data
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

		echo json_encode($response);
    }

    public function getHalamanRekap() 
    {   
        $id = $this->input->get('id');
        $data['rekap'] = $this->kecamatan->getRekapKecamatan($id)->result(); 

		$this->load->view('admin/detailRekap',$data);

    }
        
}