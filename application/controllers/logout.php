<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Logout extends CI_Controller 
{

	public function index()
	{
		$data_session = array('login_id_hris', 'id_karyawan_hris', 'nik_hris', 'nama_section_hris', 'foto_hris', 'username_hris', 'akses_level_hris', 'email_hris', 'nama_hris');
		$this->session->unset_userdata($data_session);

		$this->session->set_flashdata('success', 'Anda Telah Berhasil Logout...');
		// $data = array('title'	=> 'User Login');
		// $this->load->view('login_view', $data, FALSE);

		redirect('login');
	}

}

/* End of file logout.php */
/* Location: ./application/controllers/logout.php */