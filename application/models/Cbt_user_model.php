<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
* ZYA CBT
* Achmad Lutfi
* achmdlutfi@gmail.com
* achmadlutfi.wordpress.com
*/
class Cbt_user_model extends CI_Model{
	public $table = 'cbt_user';
	
    function save($data){
        $this->db->insert($this->table, $data);
    }
    
    function delete($kolom, $isi){
        $this->db->where($kolom, $isi)
                 ->delete($this->table);
    }
    
    function update($kolom, $isi, $data){
        $this->db->where($kolom, $isi)
                 ->update($this->table, $data);
    }
    
    function count_by_kolom($kolom, $isi){
        $this->db->select('COUNT(*) AS hasil')
                 ->where($kolom, $isi)
                 ->from($this->table);
        return $this->db->get();
    }
	
	function count_by_login($username){
        $this->db->select('COUNT(*) AS hasil')
                 ->where('(user_name="'.$username.'" AND user_login=1 AND user_login_date=DATE(NOW()))')
                 ->from($this->table);
        return $this->db->get();
    }
	
	function get_by_kolom($kolom, $isi){
        $this->db->select('user_id,user_grup_id,user_name,user_password,user_email,user_firstname,user_detail,user_regdate')
                 ->where($kolom, $isi)
                 ->from($this->table);
        return $this->db->get();
    }
	
	function get_by_kolom_limit($kolom, $isi, $limit){
        $this->db->select('user_id,user_grup_id,user_name,user_password,user_email,user_firstname,user_detail,user_regdate')
                 ->where($kolom, $isi)
                 ->from($this->table)
				 ->limit($limit);
        return $this->db->get();
    }

    function count_by_username_password($username, $password){
        $this->db->select('COUNT(*) AS hasil')
                 ->where('user_name', (string)$username)
                 ->where('user_password', (string)$password)
                 ->from($this->table);
        return $this->db->get()->row()->hasil;  
    }

    function get_by_username($username){
        $this->db->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
                 ->where('user_name',$username)
                 ->limit(1);
        $query = $this->db->get($this->table);
        return ($query->num_rows() > 0) ? $query->row() : FALSE;
    }
	
	function get_datatable($start, $rows, $kolom, $isi, $group){
        if($group!='semua'){
            $this->db->where('user_grup_id', (int)$group);
        }
		$this->db->like($kolom, $isi)
                 ->from($this->table)
				 ->order_by($kolom, 'ASC')
                 ->limit((int)$rows, (int)$start);
        return $this->db->get();
	}
    
    function get_datatable_count($kolom, $isi, $group){
        if($group!='semua'){
            $this->db->where('user_grup_id', (int)$group);
        }
		$this->db->select('COUNT(*) AS hasil')
                 ->like($kolom, $isi)
                 ->from($this->table);
        return $this->db->get();
	}
	
	function get_datatable_resetlogin($start, $rows, $kolom, $isi, $group){
        if($group!='semua'){
            $this->db->where('user_grup_id', (int)$group);
        }
		$this->db->like($kolom, $isi)
                 ->where('user_login', 1)
                 ->where('DATE(user_login_date)=DATE(NOW())', null, false)
                 ->from($this->table)
				 ->order_by($kolom, 'ASC')
                 ->limit((int)$rows, (int)$start);
        return $this->db->get();
	}
    
    function get_datatable_resetlogin_count($kolom, $isi, $group){
        if($group!='semua'){
            $this->db->where('user_grup_id', (int)$group);
        }
		$this->db->select('COUNT(*) AS hasil')
                 ->like($kolom, $isi)
                 ->where('user_login', 1)
                 ->where('DATE(user_login_date)=DATE(NOW())', null, false)
                 ->from($this->table);
        return $this->db->get();
	}
	
	/**
	* export data user yang belum mengerjakan
	*/
	function get_by_tes_group_urut_tanggal($tes_id, $grup_id, $urutkan, $tanggal, $keterangan){
        $t0 = $this->db->escape((string)$tanggal[0]);
        $t1 = $this->db->escape((string)$tanggal[1]);
        $sql = 'tes_begin_time>='.$t0.' AND tes_end_time<='.$t1.' AND tesuser_id IS NULL';
		
        if($tes_id!='semua'){
            $sql = $sql.' AND tes_id='.(int)$tes_id;
        }
        if($grup_id!='semua'){
            $sql = $sql.' AND user_grup_id='.(int)$grup_id;
        }
        $order = '';
        if($urutkan=='nama'){
            $order = 'user_firstname ASC';
        }else if($urutkan=='waktu'){
            $order = 'tes_begin_time DESC';
        }else{
            $order = 'tes_id ASC';
        }
		
		if(!empty($keterangan)){
			$sql = $sql.' AND user_detail LIKE "%'.$this->db->escape_like_str((string)$keterangan).'%"';
		}
				 
		$this->db->select('cbt_tes.*,cbt_user_grup.grup_nama, cbt_tes.*, cbt_user.*, "0" AS nilai, "Belum mengerjakan" AS tesuser_creation_time')
                 ->where('( '.$sql.' )')
                 ->from($this->table)
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
				 ->join('cbt_tesgrup', 'cbt_tesgrup.tstgrp_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tesgrup.tstgrp_tes_id = cbt_tes.tes_id')
				 ->join('cbt_tes_user', '(cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id) AND (cbt_tes_user.tesuser_user_id = cbt_user.user_id)', 'left')
				 ->order_by($order);
        return $this->db->get();
    }
	
	/**
	* datatable untuk hasil tes yang belum mengerjakan
	*
	*/
	function get_datatable_hasiltes($start, $rows, $tes_id, $grup_id, $urutkan, $tanggal, $keterangan, $search, $col_order=null){
        $t0 = $this->db->escape((string)$tanggal[0]);
        $t1 = $this->db->escape((string)$tanggal[1]);
        $sql = 'tesuser_id IS NULL';
        if($tes_id!='semua'){
            $sql = $sql.' AND tes_id='.(int)$tes_id;
        }else{
            $sql = $sql.' AND tes_begin_time>='.$t0.' AND tes_begin_time<='.$t1;
        }
        if($search !== ''){
            $s_like = $this->db->escape_like_str((string)$search);
            $sql = $sql.' AND (user_firstname LIKE "%'.$s_like.'%" OR user_name LIKE "%'.$s_like.'%" OR tes_nama LIKE "%'.$s_like.'%" OR grup_nama LIKE "%'.$s_like.'%")';
        }
        if($grup_id!='semua'){
            $sql = $sql.' AND user_grup_id='.(int)$grup_id;
        }
        if(!empty($col_order)){
            $order = $col_order;
        }else if($urutkan=='nama'){
            $order = 'user_firstname ASC';
        }else if($urutkan=='kelas'){
            $order = 'grup_nama ASC, user_firstname ASC';
        }else if($urutkan=='waktu'){
            $order = 'tes_begin_time DESC';
        }else{
            $order = 'tes_id ASC, grup_nama ASC, user_firstname ASC';
        }
		
		if(!empty($keterangan)){
			$sql = $sql.' AND user_detail LIKE "%'.$this->db->escape_like_str((string)$keterangan).'%"';
		}

		$this->db->select('cbt_tes.*,cbt_user_grup.grup_nama, cbt_tes.*, cbt_user.*, "0" AS nilai')
                 ->where('( '.$sql.' )')
                 ->from($this->table)
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
				 ->join('cbt_tesgrup', 'cbt_tesgrup.tstgrp_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tesgrup.tstgrp_tes_id = cbt_tes.tes_id')
				 ->join('cbt_tes_user', '(cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id) AND (cbt_tes_user.tesuser_user_id = cbt_user.user_id)', 'left')
				 ->order_by($order, '', FALSE)
                 ->limit((int)$rows, (int)$start);
        return $this->db->get();
	}
    
    function get_datatable_hasiltes_count($tes_id, $grup_id, $urutkan, $tanggal, $keterangan, $search){
        $t0 = $this->db->escape((string)$tanggal[0]);
        $t1 = $this->db->escape((string)$tanggal[1]);
        $sql = 'tesuser_id IS NULL';
        if($tes_id!='semua'){
            $sql = $sql.' AND tes_id='.(int)$tes_id;
        }else{
            $sql = $sql.' AND tes_begin_time>='.$t0.' AND tes_begin_time<='.$t1;
        }
        if($search !== ''){
            $s_like = $this->db->escape_like_str((string)$search);
            $sql = $sql.' AND (user_firstname LIKE "%'.$s_like.'%" OR user_name LIKE "%'.$s_like.'%" OR tes_nama LIKE "%'.$s_like.'%" OR grup_nama LIKE "%'.$s_like.'%")';
        }
        if($grup_id!='semua'){
            $sql = $sql.' AND user_grup_id='.(int)$grup_id;
        }
		
		if(!empty($keterangan)){
			$sql = $sql.' AND user_detail LIKE "%'.$this->db->escape_like_str((string)$keterangan).'%"';
		}

		$this->db->select('COUNT(*) AS hasil')
                 ->where('( '.$sql.' )')
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
				 ->join('cbt_tesgrup', 'cbt_tesgrup.tstgrp_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tesgrup.tstgrp_tes_id = cbt_tes.tes_id')
				 ->join('cbt_tes_user', '(cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id) AND (cbt_tes_user.tesuser_user_id = cbt_user.user_id)', 'left')
                 ->from($this->table);
        return $this->db->get();
	}
	
	/**
	* datatable untuk cek_peserta yang belum mengerjakan
	*
	*/
	function get_datatable_cekpeserta($start, $rows, $tes_id, $grup_id, $search){
        $s_like = $this->db->escape_like_str((string)$search);
        $sql = 'tesuser_id IS NULL AND user_firstname LIKE "%'.$s_like.'%"';
		
        $sql = $sql.' AND tes_id='.(int)$tes_id.' AND user_grup_id='.(int)$grup_id;
        $order = 'user_firstname ASC';
		

		$this->db->select('cbt_tes.*,cbt_user_grup.grup_nama, cbt_tes.*, cbt_user.*')
                 ->where('( '.$sql.' )')
                 ->from($this->table)
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
				 ->join('cbt_tesgrup', 'cbt_tesgrup.tstgrp_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tesgrup.tstgrp_tes_id = cbt_tes.tes_id')
				 ->join('cbt_tes_user', '(cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id) AND (cbt_tes_user.tesuser_user_id = cbt_user.user_id)', 'left')
				 ->order_by($order)
                 ->limit((int)$rows, (int)$start);
        return $this->db->get();
	}
    
    function get_datatable_cekpeserta_count($tes_id, $grup_id, $search){
        $s_like = $this->db->escape_like_str((string)$search);
        $sql = 'tesuser_id IS NULL AND user_firstname LIKE "%'.$s_like.'%"';
		
        $sql = $sql.' AND tes_id='.(int)$tes_id.' AND user_grup_id='.(int)$grup_id;
        $order = 'user_firstname ASC';

		$this->db->select('COUNT(*) AS hasil')
                 ->where('( '.$sql.' )')
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
				 ->join('cbt_tesgrup', 'cbt_tesgrup.tstgrp_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tesgrup.tstgrp_tes_id = cbt_tes.tes_id')
				 ->join('cbt_tes_user', '(cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id) AND (cbt_tes_user.tesuser_user_id = cbt_user.user_id)', 'left')
                 ->from($this->table);
        return $this->db->get();
	}
}