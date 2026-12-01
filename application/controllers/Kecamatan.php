<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kecamatan extends CI_Controller {

	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
		$this->load->model('KecamatanModel');


    }

    public function pilihKecamatan()
    {
        $keyword = $this->input->post('searchTerm');
        $data = $this->KecamatanModel->getKecamatan($keyword)->result();
        echo json_encode($data);
    }


    public function pilihDesa($idKec)
    {

        $keyword = $this->input->post('searchTerm');
        $data = $this->KecamatanModel->getDesa($keyword,$idKec)->result();
        echo json_encode($data);
    }

}