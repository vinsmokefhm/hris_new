<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller 
{

	public function __construct()
	{
		parent::__construct();
		$this->CI =& get_instance();
		$this->load->helper('string');

		$this->_no_cache();
	}

	// Fungsi Login
	public function index()
	{
		// Mengambil data login pada session
		// $data_session = array('login_id', 'nik', 'username', 'akses_level', 'email', 'nama');
		$data_session = array(
		    'login_id_hris',
		    'id_karyawan_hris',
		    'nik_hris',
		    'nama_section_hris',
		    'foto_hris',
		    'username_hris',
		    'akses_level_hris',
		    'email_hris',
		    'nama_hris'
		);

		// Hapus session lama
		$this->CI->session->unset_userdata($data_session);


		$username = trim($this->input->post('username'));
		$password = trim($this->input->post('password'));

		if ($username === '' || $password === '') 
		{
		    // $data = array('title' => 'User Login');
		    // $this->load->view('login_view', $data, FALSE);
		    $this->load->view('login_view', FALSE);		    
		} 
		else 
		{
		    $this->auth->entry_login($username, $password);
		}

	}

	private function _no_cache()
    {
        $this->output
            ->set_header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0")
            ->set_header("Cache-Control: post-check=0, pre-check=0", false)
            ->set_header("Pragma: no-cache");
    }


}

/* End of file login.php */
/* Location: ./application/controllers/login.php */