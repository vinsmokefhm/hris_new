<?php

if ($this->session->userdata('login_id_hris')) 
{
	require_once('head.php');
	require_once('navbar.php');
	require_once('content.php');
	// require_once('all.php');
	require_once('footer.php');
}else
{
	$this->session->set_flashdata('warning', 'Session Anda Telah Berakhir, Silahkan Login Kembali...');
	redirect('login');
}
