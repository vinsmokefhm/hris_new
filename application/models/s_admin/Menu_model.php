<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Menu_model extends CI_Model 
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

    public function get_menu_by_user($user_id)
    {
        $akses_kryn = $this->data_karyawan($user_id);

        if($akses_kryn->akses_level == '0')
        {
            $this->db->select('m.*');
            $this->db->from('vd_func m');
            $this->db->order_by('m.mstr_app_urut', 'ASC');
            $this->db->order_by('m.mstr_title_urut', 'ASC');
            // $this->db->order_by('m.urutan', 'ASC');
            $this->db->order_by('mstr_app_urut, mstr_title_urut, urutan', 'asc');
        }
        else
        {
            $this->db->select('a.*, b.app_nm, b.app_icon, b.main_title, b.sub_title, b.func_sts, b.link_title');
            $this->db->from('t_akses a');
            $this->db->join('vd_func b', 'b.num_func = a.num_func', 'right');
            $this->db->where('a.num_kryn', $user_id);
            $this->db->or_like('b.app_nm','All', 'BOTH');
            $this->db->where('b.func_sts', '1');
            // $this->db->order_by('app_nm, main_title, urutan, sub_title', 'asc'); 
            $this->db->order_by('mstr_app_urut, mstr_title_urut, urutan', 'asc');            
        }

        $menu = $this->db->get(); 
        return $menu->result_array();
    }

    public function get_menu_by_role($user_id)
    {
        $menus = $this->get_menu_by_user($user_id);

        $items = [];
        foreach ($menus as $row) 
        {
            $row['children'] = [];
            $items[$row['id']] = $row;
        }

        $tree = [];
        foreach ($items as $id => $item) 
        {
            if ($item['parent_id'] == null) 
            {
                $tree[] = &$items[$id];
            } 
            else 
            {
                // pastikan parentnya ada dalam akses
                if (isset($items[$item['parent_id']])) 
                {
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