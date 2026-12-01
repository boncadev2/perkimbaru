<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class BankData extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('PerizinanModel');
          $this->load->model('menuModel');

    }

	public function index()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['rumah'] = $this->PerizinanModel->getBankData()->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/bankdata',$data);
		$this->load->view('_partials/footer');

	}
	public function bankDataAdd()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
	$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/bankdataadd',$data);
		$this->load->view('_partials/footer');

	}

	public function bankdatapdf()
	{
		$id= $this->uri->segment(3);
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['bank'] = $this->PerizinanModel->getBankDataId($id)->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/bankdatapdf',$data);
		$this->load->view('_partials/footer');

	}
	public function simpanBankData(){
	    
	    	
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
                'nama' => $this->input->post('nama_data'),
    			'deskripsi' => $this->input->post('deskripsi'),
    			'sumber' => $this->input->post('sumber'),
    			'tahun' => $this->input->post('tahun'),
    			'file' => $imageFile


                );
                
            
                $result = $this->PerizinanModel->simpanBankData($data);
            
                if($result) {
                    $response = array(
                        'success'     => true,
        				'redirect'  => base_url('bankData')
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

	public function updatebankdata() {
	    
	    

		$id = $this->input->post('id_bank');
        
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

			'nama' => $this->input->post('nama'),
			'deskripsi' => $this->input->post('deskripsi'),
			'sumber' => $this->input->post('sumber'),
			'tahun' => $this->input->post('tahun'),
			'file' => $imageFile

		);

        $result = $this->PerizinanModel->updateBankData($data,$id);

        if($result) {
            $response = array(
                'success'     => true,
                'redirect'  => base_url('bankdata/bankdatapdf/').$id,
            );

        } else {

            $response = array(
                'success'     => false
            );
                   
        }

        echo json_encode($response);	
        
    }

	public function hapusbankdata()
	{
		$id = $this->input->post('id');
        $result = $this->PerizinanModel->hapusBankData($id);

        if($result) {
            $response = array(
                'success'     => true,
                'redirect'  => base_url('bankData')
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);
    }
	

	
        
}