<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_user_model extends CI_Model 
{

	public function listing()
	{
		$this->db->select('a.num_kryn, a.nik, a.nama, a.akses_level, a.user_sts, a.status_pekerjaan, a.nm_dept, a.nm_section');
		$this->db->from('vd_karyawan01 a');
		$this->db->order_by('a.nama', 'asc');

		$rs_user = $this->db->get();
		return $rs_user->result();
	}

	public function detail($num_kryn='')
	{
		$this->db->select('a.*');
		$this->db->from('vd_karyawan01 a');
		$this->db->where('substr(sha1(a.num_kryn),6,6)', $num_kryn);


		$rs_detail = $this->db->get();
		return $rs_detail->row();
	}

}

/* End of file data_user_model.php */
/* Location: ./application/models/data_user_model.php */