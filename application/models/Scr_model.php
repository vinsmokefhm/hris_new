<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Scr_model extends CI_Model 
{

	public function cek_akses($user_id, $app_link)
	{
		$xakses_level = $this->session->userdata('akses_level');
		
		if($xakses_level == 0)
		{
			$this->db->select('*');
			$this->db->from('vd_func');
			$this->db->where('link_title', $app_link);
		}
		else
		{
			$this->db->select('t_akses.*, vd_func.app_nm, vd_func.main_title, vd_func.sub_title, vd_func.func_sts, vd_func.link_title');
			$this->db->from('t_akses');
			$this->db->join('vd_func', 'vd_func.num_func = t_akses.num_func', 'left');
			$this->db->where('t_akses.nik', $user_id);
			$this->db->where('vd_func.link_title', $app_link);
		}

		$query = $this->db->get();
		//var_dump($query->result_array());
		// var_dump($app_link);
		// die();
		return $query->num_rows();
	}	

}

/* End of file scr_model.php */
/* Location: ./application/models/scr_model.php */