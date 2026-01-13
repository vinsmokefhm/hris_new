<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {


	public function index()
	{
		$data = 
		[
			'title'			=> 'Dashboard',
			'content'		=> 'dashboard/index',
		];
		
		$this->load->view('s_admin/layouts/wrapper', $data, FALSE);
	}
}
