<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Menu_model_bc extends CI_Model 
{
    public function get_all()
    {
        $this->db->order_by('sort', 'ASC');
        $query = $this->db->get('menus');
        return $query->result_array();
    }    

    // Bangun tree (nested array) dari data flat
    public function get_menu_tree()
    {
        $menus = $this->get_all();

        $items = [];
        // index by id
        foreach ($menus as $row) {
            $row['children'] = [];
            $items[$row['id']] = $row;
        }

        $tree = [];
        foreach ($items as $id => $item) {
            if ($item['parent_id'] == null) {
                $tree[] = &$items[$id];
            } else {
                $items[$item['parent_id']]['children'][] = &$items[$id];
            }
        }

        return $tree;
    }

    public function data_karyawan($num_kryn='')
    {
        $this->db->select('a.akses_level');
        $this->db->from('t_karyawan a');
        $this->db->where('a.num_kryn', $num_kryn);

        $rs_karyawan = $this->db->get();
        return $rs_karyawan->row();
    }

    public function get_menu_by_user($num_kryn)
    {
        $akses_kryn = $this->data_karyawan($num_kryn);

        if($akses_kryn->akses_level == '0')
        {
            $this->db->select('m.*');
            $this->db->from('menus m');
            $this->db->order_by('m.sort', 'ASC');
        }
        else
        {
            $this->db->select('m.*');
            $this->db->from('menus m');
            $this->db->join('menu_akses a', 'a.id = m.id');
            $this->db->where('a.num_kryn', $num_kryn);
            $this->db->order_by('m.sort', 'ASC');            
        }

        return $this->db->get()->result_array();
    }

    public function get_menu_by_role($num_kryn)
    {
        $menus = $this->get_menu_by_user($num_kryn);

        $items = [];
        foreach ($menus as $row) {
            $row['children'] = [];
            $items[$row['id']] = $row;
        }

        $tree = [];
        foreach ($items as $id => $item) {
            if ($item['parent_id'] == null) {
                $tree[] = &$items[$id];
            } else {
                // pastikan parentnya ada dalam akses
                if (isset($items[$item['parent_id']])) {
                    $items[$item['parent_id']]['children'][] = &$items[$id];
                }
            }
        }

        return $tree;
    }

    public function listing()
    {
        $this->db->select('a.*');
        $this->db->from('vd_menus a');


        $rs_menu = $this->db->get();
        return $rs_menu->result();
    }
}

/* End of file Menu_model.php */
/* Location: ./application/models/Menu_model.php */