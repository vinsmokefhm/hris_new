<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_header extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();

		if (!$this->session->userdata('login_id_hris')) 
        {
            $this->session->set_flashdata('danger', 'Session Telah Berakhir, Silahkan Login Kembali...');
            redirect(base_url(''));
        }

        // if($this->auth->cek_akses('menu_header', $this->session->userdata('id_karyawan_hris')) == false)
        if($this->session->userdata('akses_level_hris') != '0')
        {
        	$this->session->set_flashdata('danger', 'Anda Tidak Mempunyai Hak Membuka Menu Ini...');
            redirect(base_url('404'));
        }

		$this->load->model('s_admin/menu_header_model');
	}

	public function index()
	{		        
		$data_menu_header = $this->menu_header_model->listing();

		$data = 
		[
			'title'				=> 'Menu Header',		
			'menu_parent'		=> 'Super Admin',		
			'data_menu_header'	=> $data_menu_header,
			'content'			=> 's_admin/menu_header/index'
		];
		
		$this->load->view('s_admin/layouts/wrapper', $data, FALSE);
	}

	public function simpan()
	{
		$data = 
		[
			'mstr_app_urut'	=> $this->input->post('cmb_urut', true),
			'mstr_app_nm'	=> $this->input->post('txt_header', true)
		];

		$this->menu_header_model->simpan_data($data);
		$this->session->set_flashdata('success', 'Data Telah Berhasil Disimpan....');
		redirect(base_url('menu_header'));
	}

	public function update($id='')
	{
		$data = 
		[
			'mstr_app_urut'	=> $this->input->post('cmb_urut', true),
			'mstr_app_nm'	=> $this->input->post('txt_header', true)
		];

		$this->menu_header_model->update_data($id, $data);
		$this->session->set_flashdata('success', 'Data Telah Berhasil Diupdate....');
		redirect(base_url('menu_header'));
	}

	public function delete($id='')
	{
		$this->menu_header_model->delete_data($id);
		$this->session->set_flashdata('success', 'Data Telah Berhasil Dihapus....');
		redirect(base_url('menu_header'));
	}

}

/* End of file menu_header.php */
/* Location: ./application/controllers/menu_header.php */