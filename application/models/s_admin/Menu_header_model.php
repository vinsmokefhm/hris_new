<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_header_model extends CI_Model 
{

	public function listing()
	{
		$this->db->select('a.*');
		$this->db->from('t_mstr_app a');
		$this->db->order_by('mstr_app_urut', 'asc');

		$rs_app = $this->db->get();
		return $rs_app->result();
	}

	public function simpan_data($data='')
	{
		$this->db->set('created_by', $this->session->userdata('id_karyawan_hris'));
		$this->db->set('created_at', 'now()', false);

		$this->db->insert('t_mstr_app', $data);
	}

	public function update_data($id='', $data='')
	{
		$this->db->where('substr(sha1(id_mstr_app),6,6)', $id);
		$this->db->update('t_mstr_app', $data);
	}

	public function delete_data($id='')
	{
		$this->db->where('substr(sha1(id_mstr_app),6,6)', $id);
		$this->db->delete('t_mstr_app');
	}

}

/* End of file menu_header_model.php */
/* Location: ./application/models/menu_header_model.php */