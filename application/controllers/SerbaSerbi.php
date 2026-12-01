<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class SerbaSerbi extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('SerbaModel');
          $this->load->model('menuModel');

    }

	public function index()
	{

		$this->load->library('pagination');

		$config['base_url'] = site_url('/serbaSerbi');
		$config['page_query_string'] = TRUE;
		$config['total_rows'] = $this->SerbaModel->getDataPokjaCount();
		$config['per_page'] = 1;
		
		$config['prev_link'] = '&laquo;';   // panah kiri
        $config['next_link'] = '&raquo;';   // panah kanan


		$config['full_tag_open'] = '<div class="pagination">';
		$config['full_tag_close'] = '</div>';
	
		$this->pagination->initialize($config);
		$limit = $config['per_page'];
		$offset = html_escape($this->input->get('per_page'));

		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
	$data['menus'] = $this->menuModel->getMenuByUser($userId);
	
		$data['rumah'] = $this->SerbaModel->getDataPokja($limit, $offset)->result();
	
			$this->load->view('_partials/header');
			$this->load->view('_partials/navbar',$data);
			$this->load->view('_partials/sidebar',$data);
			$this->load->view('admin/serbaserbi',$data);
			$this->load->view('_partials/footer');

	}


	public function serbaserbiAdd()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
	$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/serbaserbiadd',$data);
		$this->load->view('_partials/footer');

	}

	public function multiple_files(){
		$this->load->helper('url');
		$this->load->library('form_validation');

		$jenis = $this->input->post('jenis');

		// $this->form_validation->set_rules('images[]', 'images', 'required');

	
		$this->form_validation->set_rules('tema_kegiatan', 'filed', 'required');
		$this->form_validation->set_rules('deskripsi', 'filed', 'required');
		$this->form_validation->set_rules('tahun', 'tahun', 'required');
	
		
		if ($this->form_validation->run() == FALSE)
		{

	
			$userId=  $this->session->userdata('userid');
			$data['user'] = $this->userModel->getDataSession($userId)->result();
				$data['menus'] = $this->menuModel->getMenuByUser($userId);
		
			$this->load->view('_partials/header');
			$this->load->view('_partials/navbar',$data);
			$this->load->view('_partials/sidebar',$data);
			$this->load->view('admin/serbaserbiadd',$data);
			$this->load->view('_partials/footer');
			

		} else {


			$tema_kegiatan = $this->input->post('tema_kegiatan');
			$deskripsi = $this->input->post('deskripsi');
			$tahun = $this->input->post('tahun');
			$tema_kegiatan = $this->input->post('tema_kegiatan');
	
			$data = array(
				'tema_kegiatan' => $this->input->post('tema_kegiatan'),
				'deskripsi' => $this->input->post('deskripsi'),
				'tahun' => $this->input->post('tahun'),
				'tema_kegiatan' => $this->input->post('tema_kegiatan')
			);

			if($jenis==1) {
				$result = $this->SerbaModel->simpanPokja($data);

				$id_serba = $this->SerbaModel->cariIdPokja()->result(); 
				if($id_serba!=null) {
					$idnya=$id_serba[0]->id_serba;
				} else {
					$idnya=1;
				}


			} else {
				$idnya     = $this->input->post('id_serba');
				$result = $this->SerbaModel->updatePokja($data,$idnya);

			}


			if($result) {
	

				//proses gambar
	
				$count_uploaded_files = count( $_FILES['images']['name'] );

					$F = array();
					$files = $_FILES;
					for( $i = 0; $i < $count_uploaded_files; $i++ )
					{
						$_FILES['userfile'] = [
							'name'     => $files['images']['name'][$i],
							'type'     => $files['images']['type'][$i],
							'tmp_name' => $files['images']['tmp_name'][$i],
							'error'    => $files['images']['error'][$i],
							'size'     => $files['images']['size'][$i]
						];
				
						$F[] = $_FILES['userfile'];
						$uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
						$config['upload_path'] = $uploadPath;
						$config['allowed_types'] = 'jpg|jpeg|png|gif';
			
						// Load and initialize upload library
						$this->load->library('upload', $config);
						$this->upload->initialize($config);
			
						// Upload file to server
						if($this->upload->do_upload('userfile')){
							// Uploaded file data
							$imageData = $this->upload->data();
							 $uploadImgData[$i]['image_name'] = $imageData['file_name'];
			
						}
			
						$summary = $this->upload->data();

						if($summary['file_size']!=NULL) {

							$data = array(
								'id_serba'  => $idnya,
								'gambar' => $summary['file_name'], 
							);
				
							$this->SerbaModel->insertGambar($data);
						}

		
			
					}
					// var_dump($summary['file_name']);

					redirect('serbaSerbi');

			}

		}

       
        

     
	

	}

	public function serbaserbiEdit()
	{
		$id = $this->uri->segment(3);
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['serba'] = $this->SerbaModel->serbaEdit($id)->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);

		if($data['serba']!=null) {
			$this->load->view('_partials/header');
			$this->load->view('_partials/navbar',$data);
			$this->load->view('_partials/sidebar',$data);
			$this->load->view('admin/serbaserbiedit',$data);
			$this->load->view('_partials/footer');
		} else {
			$this->load->view('_partials/header');
			$this->load->view('_partials/navbar',$data);
			$this->load->view('_partials/sidebar',$data);
			$this->load->view('admin/notfound',$data);
			$this->load->view('_partials/footer');
		}


	}

	public function hapusData()
	{
		$id = $this->input->post('id');
        $result = $this->SerbaModel->hapusData($id);

        if($result) {
            $response = array(
                'success'     => true,
				'redirect' => base_url('serbaSerbi')
               
            );

        } else {

            $response = array(
                'success'     => false
            );
        }
		// var_dump($id);
        echo json_encode($response);
	}


	
        
}