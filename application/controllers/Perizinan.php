<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Perizinan extends CI_Controller {
	public function __construct(){ 
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('PerizinanModel');
         $this->load->model('menuModel');

    }

	public function index()
	{
		$this->load->library('pagination');

		$config['base_url'] = site_url('/perizinan');
		$config['page_query_string'] = TRUE;
		$config['total_rows'] = $this->PerizinanModel->getDataPerizinanCount();
		$config['per_page'] = 3;

		$config['full_tag_open'] = '<div class="pagination">';
		$config['full_tag_close'] = '</div>';
	
		$this->pagination->initialize($config);
		$limit = $config['per_page'];
		$offset = html_escape($this->input->get('per_page'));

		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['rumah'] = $this->PerizinanModel->getDataPerizinan($limit, $offset)->result();
		$data['informasi'] = $this->PerizinanModel->getdataInformasi()->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);
			
			
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/perizinan',$data);
		$this->load->view('_partials/footer');

	}
	public function perizinanAdd()
	{
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);
			
			
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/perizinanAdd',$data);
		$this->load->view('_partials/footer');

	}

	public function getperizinanaid()
	{
		$id = $this->uri->segment(3);
		$userId=  $this->session->userdata('userid');
		$data['user'] = $this->userModel->getDataSession($userId)->result();
		$data['izin'] = $this->PerizinanModel->getperizinanaid($id)->result();
			$data['menus'] = $this->menuModel->getMenuByUser($userId);
			
		
		$this->load->view('_partials/header');
		$this->load->view('_partials/navbar',$data);
		$this->load->view('_partials/sidebar',$data);
		$this->load->view('admin/perizinandetail',$data);
		$this->load->view('_partials/footer');

	}

	
	public function simpanPerizinan()
	{
	    
	     $uploadPath = $_SERVER['DOCUMENT_ROOT'] ."/apigis/images/";
            $config['upload_path'] = $uploadPath;
            $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';

            // Load and initialize upload library
            $this->load->library('upload', $config);
            // $this->upload->initialize($config);

            // Upload file to server
            
            if($this->upload->do_upload("file")){ //upload file
                $data = array('upload_data' => $this->upload->data()); //ambil file name yang diupload
 
                $judul= $this->input->post('judul'); //get judul image
                $imageFile= $data['upload_data']['file_name']; //set file name ke variable image
                
                 $data = array(
        			'tema_kegiatan' => $this->input->post('tema_kegiatan'),
        			'penulis' => $this->input->post('penulis'),
        			'tahun' => $this->input->post('tahun'),
        			'deskripsi' => $this->input->post('deskripsi'),
        			'file' => $imageFile


                );
                
            
                $result = $this->PerizinanModel->simpanPerizinan($data);
            
                if($result) {
                    $response = array(
                        'success'     => true,
        				'redirect'  => base_url('perizinan')
                    );
                   echo json_encode($response);
        
                } else {
        
                    $response = array(
                        'success'     => false
                    );
                   echo json_encode($response);
                           
                }
            }


// 		$file = $this->input->post('filepdf');

//       //gambar1
//         $file = trim($file);
//         $file = str_replace('data:application/pdf;base64,', '', $file);
//         $file = base64_decode($file);
//         $namafile = uniqid().".pdf";
//         file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafile, $file);

// 		$data = array(
// 			'tema_kegiatan' => $this->input->post('tema_kegiatan'),
// 			'penulis' => $this->input->post('penulis'),
// 			'tahun' => $this->input->post('tahun'),
// 			'deskripsi' => $this->input->post('deskripsi'),
// 			'file' => $namafile
			
// 		);


// 		$result = $this->PerizinanModel->simpanPerizinan($data);

//         if($result) {
//             $response = array(
//                 'success'     => true,
// 				'redirect'  => base_url('perizinan')
//             );

//         } else {

//             $response = array(
//                 'success'     => false
//             );
                   
//         }

//         echo json_encode($response);	


	}

    public function updateperizinan()
    {
        $id = $this->input->post('id_perizinan');

        $data = [
            'tema_kegiatan' => $this->input->post('tema_kegiatan'),
            'deskripsi'     => $this->input->post('deskripsi'),
            'penulis'       => $this->input->post('penulis'),
            'tahun'         => $this->input->post('tahun')
        ];

        if(!empty($_FILES['lampiran']['name']))
        {
            $config['upload_path']   = './apigis/images/';
            $config['allowed_types'] = 'pdf';
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if($this->upload->do_upload('lampiran'))
                {
                    $upload = $this->upload->data();

                    $data['file'] = $upload['file_name'];
                }
            else
                {
                    echo json_encode([
                        'success'=>false,
                        'message'=>$this->upload->display_errors()
                    ]);

                    return;
                }
        }

        $this->db->where('id_perizinan',$id);
        $this->db->update('perizinan',$data);

        echo json_encode([
            'success'=>true,
            'message'=>'Data berhasil diperbarui'
        ]);
    }



	// public function updateperizinan() {

	// 	$id = $this->input->post('id_perizinan');
    //     $base641 = $this->input->post('filelampiran');


    //    //gambar1
    //     $base641 = trim($base641);
    //     $base641 = str_replace('data:application/pdf;base64,', '', $base641);
    //     $image1 = base64_decode($base641);
    //     $namafile = uniqid().".pdf";
    //     file_put_contents($_SERVER['DOCUMENT_ROOT'] ."/apigis/images/".$namafile, $image1);

	// 	$data = array(

	// 		'tema_kegiatan' => $this->input->post('tema_kegiatan'),
	// 		'penulis' => $this->input->post('penulis'),
	// 		'tahun' => $this->input->post('tahun'),
	// 		'deskripsi' => $this->input->post('deskripsi'),
	// 		'file' => $namafile


	// 	);

    //     $result = $this->PerizinanModel->updatePerizinanData($data,$id);

    //     if($result) {
    //         $response = array(
    //             'success'     => true,
    //             'redirect'  => base_url('perizinan/getperizinanaid/').$id,
    //         );

    //     } else {

    //         $response = array(
    //             'success'     => false
    //         );
                   
    //     }

    //     echo json_encode($response);	
    // }

	public function hapuspeizinandata()
	{
		$id = $this->input->post('id');
        $result = $this->PerizinanModel->hapusPerizinanData($id);

        if($result) {
            $response = array(
                'success'     => true,
                'redirect'  => base_url('perizinan')
            );

        } else {

            $response = array(
                'success'     => false
            );
        }

        echo json_encode($response);
    }

	public function uploadGambarIzin(){

        $F = array();
        $count_uploaded_files = count( $_FILES['images']['name'] );
    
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
            $data = array(
                'gambar' => $summary['file_name'], 
            );

            $this->PerizinanModel->insertGambar($data);

        }
 
        redirect('perizinan');
	}


	
        
}
