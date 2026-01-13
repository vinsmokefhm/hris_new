<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_user extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		
		if (!$this->session->userdata('login_id_hris')) 
        {
            $this->session->set_flashdata('danger', 'Session Telah Berakhir, Silahkan Login Kembali...');
            redirect(base_url(''));
        }

        // if($this->auth->cek_akses('menu_parent', $this->session->userdata('id_karyawan_hris')) == false)
        if($this->session->userdata('akses_level_hris') != '0')
        {
        	$this->session->set_flashdata('danger', 'Anda Tidak Mempunyai Hak Membuka Menu Ini...');
            redirect(base_url('404'));
        }

        $this->load->model('s_admin/data_user_model');
	}

	public function index()
	{
		$data = 
		[
			'title'				=> 'Data User',	
			'data_user'			=> $this->data_user_model->listing(),		
			'content'			=> 's_admin/data_user/index'
		];
		
		$this->load->view('s_admin/layouts/wrapper', $data, FALSE);
	}

	public function edit($num_kryn='')
	{
		$data = 
		[
			'title'				=> 'Data User - Edit',	
			'data_user'			=> $this->data_user_model->detail($num_kryn),		
			'content'			=> 's_admin/data_user/edit'
		];
		
		$this->load->view('s_admin/layouts/wrapper', $data, FALSE);
	}

}

/* End of file data_user.php */
/* Location: ./application/controllers/data_user.php */