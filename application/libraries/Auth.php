<?php
defined('BASEPATH') OR exit('No direct script access allowed');

ob_start();

class Auth
{
	protected $CI;

	public function __construct()
	{
        $this->CI =& get_instance();
	}

	public function entry_login($userid='', $password='')
	{
		// Melakukan query untuk mencari data sesuai dengan parameter ( $userid dan $password)
		$query = $this->CI->db->get_where('vd_karyawan01', 
			array( 
					'nik' 			=> $userid, 
					'password' 		=> sha1($password)
				  ));

		// Jika data ditemukan
		if($query->num_rows() == 1)
		{
			$data_karyawan = $query->row();

			if($data_karyawan->user_sts == "1")
			{
				// Mengambil satu baris data berdasarkan parameter ($userid dan $password)
				$this->CI->db->select('a.*');
				$this->CI->db->from('vd_karyawan01 a');
				$this->CI->db->where(array('nik' => $userid, 'password' => sha1($password), 'user_sts' => '1'));
				$query = $this->CI->db->get();


				// Menghasilkan baris data dalam bentuk array
				$result = $query->row_array();
				// print_r($result);die();

				// Membuat variabel untuk menampung data
				$login_id_hris				= uniqid(rand());
				$id_karyawan_hris			= $result['num_kryn'];
				$nik_hris					= $result['nik'];
				$nama_section_hris			= $result['nm_section'];
				$foto_hris					= $result['foto_path'];
				$username_hris				= $result['nama'];
				$akses_level_hris			= $result['akses_level'];
				$email_hris					= $result['email'];
				$nama_hris					= $result['nama'];
				$my_ip_hris					= $this->CI->input->ip_address();

				$data_session = array(
					'login_id_hris'		=> $login_id_hris,
					'id_karyawan_hris'	=> $id_karyawan_hris,
					'nik_hris'			=> $nik_hris,
					'nama_section_hris'	=> $nama_section_hris,
					'foto_hris'			=> $foto_hris,
					'username_hris'		=> $username_hris,
					'akses_level_hris'	=> $akses_level_hris,
					'email_hris'		=> $email_hris,
					'nama_hris'			=> $nama_hris,
					'my_ip_hris'		=> $my_ip_hris,
				);
				// Melakukan penyimpanan data kedalam session
				$this->CI->session->set_userdata($data_session);

				redirect(base_url('dashboard'));
			}
			else
			{
				$this->CI->session->set_flashdata('danger', 'User Anda Sudah Tidak Aktif, Silahkan Hubungi HRD.');

				// Dialirkan ke halaman login
				redirect(base_url('login'));
			}
		}
		else
		{
			// Jika data tidak ditemukan, membuat pesan error
			$this->CI->session->set_flashdata('warning', 'Username / password yang anda masukkan salah.');

			// Dialirkan ke halaman login
			redirect(base_url('login'));
		}
		return false;
	}

	public function cek_akses($link_title='', $id_user='')
	{		
		$this->CI->db->select('a.akses_level');
		$this->CI->db->from('t_karyawan a');		
		$this->CI->db->where('a.num_kryn', $id_user);

		$rs_karyawan = $this->CI->db->get()->row();

		if($rs_karyawan->akses_level == '0')
		{
			return true;
		}
		else
		{
			$this->CI->db->select('a.*, b.link_title');
			$this->CI->db->from('t_akses a');
			$this->CI->db->join('t_func b', 'a.num_func = b.num_func', 'left');
			$this->CI->db->where('a.num_kryn', $id_user);
			$this->CI->db->where('b.link_title', $link_title);

			$rs_cek = $this->CI->db->get();
			$result = $rs_cek->row_array();

			if($result > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
	}

	public function get_akses($userid='',$link_title='')
	{
		if($this->session->userdata('akses_level_hris') == '0')
		{
			$this->db->select('*');
			$this->db->from('t_func');
			$this->db->where('t_func.func_sts', '1');
			$this->db->where('t_func.link_title', $link_title);
		}
		else
		{
			$this->db->select('t_akses.*, t_karyawan.nik, t_karyawan.nama, t_func.main_title, t_func.sub_title, t_func.link_title');
			$this->db->from('t_akses');
			$this->db->join('t_karyawan', 't_karyawan.nik = t_akses.nik', 'right');
			$this->db->join('t_func', 't_func.num_func = t_akses.num_func', 'right');
			$this->db->where('t_karyawan.nik', $user_id);
			$this->db->where('t_karyawan.user_sts', '1');
			$this->db->where('t_func.func_sts', '1');
			$this->db->where('t_func.link_title', $link_title);
		}

		$query = $this->db->get();
		//return $query->result();
		return $query->num_rows();
	}

	public function cek_user($data='')
	{
		$this->db->select('*');
		$this->db->from('t_user');
		$this->db->where('user_id', $data['user_id']);
		$this->db->where('user_pwd', md5($data['user_pwd']));

		$query = $this->db->get();
		// $xxx = $query->result_array();
		$hasil_query = $query->row();

		if($hasil_query==null)
		{
			$hasil = 0;
		}
		else
		{
			$hasil = 1;

			$data_kirim = [
				'user_id' 	=> $hasil_query->user_id,
				'user_nm' 	=> $hasil_query->user_nm,
			];
			
			$this->session->set_userdata( $data_kirim );
		}
		return $hasil;
	}

	// Fungsi cek login user
	public function cek_login()
	{
		// Melakukan pengecekan data email dan akses_level didalam session
		if($this->CI->session->userdata('nik_hris') == "" && $this->CI->session->userdata('login_id_hris') == "")
		{
			// Mengambil data login pada session
			$data_session = array('login_id_hris', 'id_karyawan_hris', 'nik_hris', 'nama_section_hris', 'foto_hris', 'username_hris', 'akses_level_hris', 'email_hris', 'nama_hris');

			// Melakukan penghapusan pada session
			$this->CI->session->unset_userdata($data_session);
		
			// Jika data tidak ditemukan, membuat pesan error
			$this->CI->session->set_flashdata('danger', 'Opsss......!!!<br> Anda Belum Login / Masa Sesi Berakhir, Silahkan Login Untuk Mengakses Halaman Admin.');
			// Dialihkan ke halaman login
			redirect(base_url('login'));
		}
	}

	public function keluar()
	{
		$data_session = array('login_id_hris', 'id_karyawan_hris', 'nik_hris', 'nama_section_hris', 'foto_hris', 'username_hris', 'akses_level_hris', 'email_hris', 'nama_hris');

		// Melakukan penghapusan pada session
		$this->CI->session->unset_userdata($data_session);
		$this->CI->session->sess_destroy();

		// Menampilkan pesan setelah proses penghapusan data session berhasil
		$this->CI->session->set_flashdata('success', 'Terima kasih, Anda berhasil keluar dari halaman admin.');

		// Dialihkan ke halaman login
		redirect(base_url('login'));
	}

	public function logout()
	{
	    $data_session = array(
	        'login_id_hris',
	        'id_karyawan_hris',
	        'nik_hris',
	        'nama_section_hris',
	        'foto_hris',
	        'username_hris',
	        'akses_level_hris',
	        'email_hris',
	        'nama_hris',
	        'my_ip_hris'
	    );

	    $this->session->unset_userdata($data_session);
	    $this->session->sess_destroy(); // pastikan cookie/session beneran mati

	    redirect('login');
	}


}

/* End of file Auth.php */
/* Location: ./application/libraries/Auth.php */
