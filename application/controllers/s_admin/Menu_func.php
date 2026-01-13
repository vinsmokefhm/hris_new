<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_func extends CI_Controller 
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
		$this->load->model('s_admin/menu_func_model');
	}

	public function index()
	{						
		$data = 
		[
			'title'				=> 'Master Function',	
			'menu_header'		=> $this->menu_header_model->listing(),
			'menu_parent'		=> $this->menu_parent_model->listing(),
			'data_func'			=> $this->menu_func_model->listing(),			
			'content'			=> 's_admin/menu_func/index'
		];
		
		$this->load->view('s_admin/layouts/wrapper', $data, FALSE);

	}

	public function tambah_data()
	{
		$data_func = $this->menu_func_model->listing();

		$data = 
		[
			'title'			=> 'Master Function',				
			'data_func'		=> $data_func,
			'content'		=> 's_admin/menu_func/index'
		];
		
		$this->load->view('s_admin/layouts/wrapper', $data, FALSE);
	}

	public function simpan_func()
	{
		$data = 
		[
			'id_mstr_title'		=> $this->input->post('cmb_parent', true),
			'urutan'			=> $this->input->post('cmb_urutan', true),
			'sub_title'			=> $this->input->post('txt_title', true),
			'link_title'		=> $this->input->post('txt_url', true),
			'func_sts'			=> $this->input->post('cmb_status', true),
			'func_icon'			=> $this->input->post('cmb_icon', true)
		];

		$this->menu_func_model->simpan_func($data);
		$this->session->set_flashdata('success', 'Data Menu Telah Berhasil Disimpan....');
		redirect(base_url('menu_func'));
	}

	public function edit_func($id_func='')
	{	

		$data_func = $this->menu_func_model->listing();
		$data_func_detail = $this->menu_func_model->get_func($id_func);

		$data = 
		[
			'title'			=> 'Master Function - Edit',				
			'data_func'		=> $data_func_detail,
			'menu_parent'	=> $data_func,
			'content'		=> 's_admin/menu_func/edit'
		];
		
		$this->load->view('s_admin/layouts/wrapper', $data, FALSE);
	}

	public function update_func()
	{
		$id_func = $this->input->post('txt_id_func');

		$data = 
		[
			'id_mstr_title'		=> $this->input->post('cmb_parent', true),
			'urutan'			=> $this->input->post('cmb_urutan', true),
			'sub_title'			=> $this->input->post('txt_title', true),
			'link_title'		=> $this->input->post('txt_url', true),
			'func_sts'			=> $this->input->post('cmb_status', true),
			'func_icon'			=> $this->input->post('cmb_icon', true)
		];

		$this->menu_func_model->update_func($id_func, $data);
		$this->session->set_flashdata('success', 'Data Menu Telah Berhasil Diupdate....');
		redirect(base_url('menu_func'));
		
	}

	public function delete_func()
	{

		$id_func = $this->input->post('id');	

		$app_delete = $this->menu_func_model->delete_func($id_func);
		$this->session->set_flashdata('success', 'Data Menu Telah Berhasil Dihapus....');


		redirect(base_url('menu_func'));

	}

}

/* End of file menu_func.php */
/* Location: ./application/controllers/menu_func.php */