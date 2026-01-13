<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_parent_model extends CI_Model 
{

	public function listing()
	{
		$this->db->select('a.*');
		$this->db->from('vd_mstr_title a');
		$this->db->order_by('mstr_app_urut', 'asc');
		$this->db->order_by('mstr_title_urut', 'asc');

		$rs_app = $this->db->get();
		return $rs_app->result();
	}

	public function simpan_data($data='')
	{
		$this->db->set('created_by', $this->session->userdata('nik_hris'));
		$this->db->set('created_at', 'now()', false);

		$this->db->insert('t_mstr_title', $data);
	}

	public function update_data($id='', $data='')
	{
		$this->db->where('substr(sha1(id_mstr_title),6,6)', $id);

		$this->db->set('updated_by', $this->session->userdata('nik_hris'));
		$this->db->set('updated_at', 'now()', false);

		$this->db->update('t_mstr_title', $data);
	}

	public function delete_data($id='')
	{
		$this->db->where('substr(sha1(id_mstr_title),6,6)', $id);
		$this->db->delete('t_mstr_title');
	}

	public function get_parent_by_header($header_id='')
	{
		$this->db->select('a.*');
		$this->db->from('t_mstr_title a');
		$this->db->where('a.id_mstr_app', $header_id);

		$rs_get_parent = $this->db->get();
		return $rs_get_parent->result();
	}


}

/* End of file menu_parent_model.php */
/* Location: ./application/models/menu_parent_model.php */