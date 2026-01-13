<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_func_model extends CI_Model 
{
	public function listing()
	{
		$this->db->select('a.*');
		$this->db->from('vd_func a');
		$this->db->order_by('a.mstr_app_urut', 'asc');
		$this->db->order_by('a.mstr_title_urut', 'asc');
		$this->db->order_by('a.urutan', 'asc');
		$this->db->order_by('a.sub_title', 'asc');

		$rs_func = $this->db->get();
		return $rs_func->result();
	}

	public function simpan_func($data='')
	{
		$this->db->set('created_at', 'now()', false);
		$this->db->set('created_by', $this->session->userdata('nik_hris'));
		
		$this->db->insert('t_func', $data);
	}

	public function update_func($id_func='', $data='')
	{
		$this->db->where('num_func', $id_func);
		$this->db->update('t_func', $data);
	}

	public function delete_func($id_func='')
	{
		$this->db->where('substr(sha1(num_func),6,6)', $id_func);
		$this->db->delete('t_func');
	}
}

/* End of file menu_func.php */
/* Location: ./application/models/menu_func.php */