<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Publikasi extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('PublikasiModel');
        $this->load->model('menuModel');

    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['rumah'] = $this->PublikasiModel->getDataPublikasi()->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);
			
			
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/publikasi',$data);
		$this->load->view('_partials/footer');

	}
	public function publikasiAdd()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['rumah'] = $this->PublikasiModel->getDataPublikasi()->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);
			
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/publikasiAdd',$data);
		$this->load->view('_partials/footer');

	}


	public function getPublikasiId()
	{
		$id = $this->uri->segment(3);
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['publikasi'] = $this->PublikasiModel->getPublikasiId($id)->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);
			
			
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/publikasidetail',$data);
		$this->load->view('_partials/footer');
	}
	


	
	public function simpanPublikasi() {
	
           $uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
            $config['upload_path'] = $uploadPath;
            $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|docx|doc|docx|xlsx|xls';

            // Load and initialize upload library
            $this->load->library('upload', $config);
            // $this->upload->initialize($config);

            // Upload file to server
            
            if($this->upload->do_upload("file")){ //upload file
                $data = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
 
                $judul= $this->input->post('judul'); //get judul image
                $imageFile= $data['upload_data']['file_name']; //set file name ke variable image
                
                
            		$data = array(
            			'judul' => $this->input->post('judul'),
            			'penulis' => $this->input->post('penulis'),
            			'tahun' => $this->input->post('tahun'),
            			'deskripsi' => $this->input->post('deskripsi'),
            			'file' => $imageFile
            			
            		);
                
            
                $result = $this->PublikasiModel->simpanPublikasi($data);
            
                if($result) {
                    $response = array(
                        'success'     => true,
        				'redirect'  => base_url('publikasi')
                    );
                  echo json_encode($response);
        
                } else {
        
                    $response = array(
                        'success'     => false
                    );
                  echo json_encode($response);
                           
                }
            
                   

            }
            
	     
	      
        }
 


	public function updatepublikasi() {

		$id = $this->input->post('id_publikasi');
   
        $uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
        $config['upload_path'] = $uploadPath;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|docx|doc|docx|xlsx|xls';

        // Load and initialize upload library
        $this->load->library('upload', $config);
        // $this->upload->initialize($config);
        
        
        if($this->upload->do_upload("lampiran")){//upload file
                $data = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
 
                $judul= $this->input->post('judul'); //get judul image
                $imageFile= $data['upload_data']['file_name']; //set file name ke variable image
        } else {
            
            $imageFile = $this->input->post('filelama');
        }
        
        

		$data = array(
		    
		    'judul' => $this->input->post('judul'),
			'penulis' => $this->input->post('penulis'),
			'tahun' => $this->input->post('tahun'),
			'deskripsi' => $this->input->post('deskripsi'),
			'file' => $imageFile



		);

        $result = $this->PublikasiModel->updatePublikasiData($data,$id);

        if($result) {
            $response = array(
                'success'     => true,
                'redirect'  => base_url('publikasi/getPublikasiId/').$id,
            );

        } else {

            $response = array(
                'success'     => false
            );
                   
        }

            

        echo json_encode($response);	
    }

	public function hapuspublikasidata()
	{
		$id = $this->input->post('id');
        $result = $this->PublikasiModel->hapusPublikasiData($id);

        if($result) {
            $response = array(
                'success'     => true,
                'redirect'  => base_url('publikasi')
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);
    }
        
}