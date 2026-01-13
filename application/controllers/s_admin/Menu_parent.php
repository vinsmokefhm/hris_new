<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_parent extends CI_Controller 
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

        $this->load->model('s_admin/menu_header_model');
		$this->load->model('s_admin/menu_parent_model');
	}

	public function index()
	{		        
		$data_menu_header = $this->menu_header_model->listing();
		$data_menu_parent = $this->menu_parent_model->listing();

		$data = 
		[
			'title'				=> 'Menu Parent',		
			'menu_parent'		=> 'Super Admin',	
			'data_menu_header'	=> $data_menu_header,	
			'data_menu_parent'	=> $data_menu_parent,
			'content'			=> 's_admin/menu_parent/index'
		];
		
		$this->load->view('s_admin/layouts/wrapper', $data, FALSE);
	}

	public function simpan()
	{
		$data = 
		[
			'id_mstr_app'		=> $this->input->post('cmb_header', true),
			'mstr_title_urut'	=> $this->input->post('cmb_urut', true),
			'mstr_title_nm'		=> $this->input->post('txt_parent', true),
			'icon'				=> $this->input->post('txt_icon', true)
			
		];

		$this->menu_parent_model->simpan_data($data);
		$this->session->set_flashdata('success', 'Data Telah Berhasil Disimpan....');
		redirect(base_url('menu_parent'));
	}

	public function update($id='')
	{
		$data = 
		[
			'id_mstr_app'		=> $this->input->post('cmb_header', true),
			'mstr_title_urut'	=> $this->input->post('cmb_urut', true),
			'mstr_title_nm'		=> $this->input->post('txt_parent', true)
		];

		$this->menu_parent_model->update_data($id, $data);
		$this->session->set_flashdata('success', 'Data Telah Berhasil Diupdate....');
		redirect(base_url('menu_parent'));
	}

	public function delete($id='')
	{
		$this->menu_parent_model->delete_data($id);
		$this->session->set_flashdata('success', 'Data Telah Berhasil Dihapus....');
		redirect(base_url('menu_parent'));
	}

	public function get_parent_by_header()
	{
	    $header_id = $this->input->post('header_id', true);

	    $data = $this->menu_parent_model->get_parent_by_header($header_id);

	    echo json_encode($data);
	}


}

/* End of file menu_parent.php */
/* Location: ./application/controllers/menu_parent.php */