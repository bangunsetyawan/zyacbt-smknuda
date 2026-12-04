<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
* ZYA CBT
* Achmad Lutfi
* achmdlutfi@gmail.com
* achmadlutfi.wordpress.com
*/
class Cbt_tes_user_model extends CI_Model{
	public $table = 'cbt_tes_user';
	
	
    function save($data){
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    function delete($kolom, $isi){
        $this->db->where($kolom, $isi)
                 ->delete($this->table);
    }
    
    function update($kolom, $isi, $data){
        $this->db->where($kolom, $isi)
                 ->update($this->table, $data);
    }

    function update_menit($tesuser_id, $waktu){
        $sql = 'UPDATE cbt_tes_user SET tesuser_creation_time=TIMESTAMPADD(MINUTE, ?, tesuser_creation_time), tesuser_status=1 WHERE tesuser_id=?';
        $this->db->query($sql, array((int)$waktu, (int)$tesuser_id));
    }
    
    function count_by_kolom($kolom, $isi){
        $this->db->select('COUNT(*) AS hasil')
                 ->where($kolom, $isi)
                 ->from($this->table);
        return $this->db->get();
    }

    /**
     * menghitung testuser yang masih aktif dengan status==1 dan waktu masih belum habis
     *
     * @param      string  $tesuser_id  The tesuser identifier
     *
     * @return     <type>  Number of by status waktu.
     */
    function count_by_status_waktu($tesuser_id){
		$now = date('Y-m-d H:i:s');
        $this->db->select('COUNT(tesuser_id) AS hasil')
                 ->where('tesuser_id', (int)$tesuser_id)
                 ->where('tesuser_status', 1)
                 ->where('TIMESTAMPADD(MINUTE, tes_duration_time, tesuser_creation_time)>'.$this->db->escape($now), null, false)
                 ->from($this->table)
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id');
        return $this->db->get();
    }

    /**
     * menghitung testuser yang masih aktif dengan status==1 dan waktu masih belum habis
     * berdasarkan waktu yang php, bukan waktu mysql
     * revisi 2018-11-15
     * @param      string  $tesuser_id  The tesuser identifier
     *
     * @return     <type>  Number of by status waktu.
     */
    function count_by_status_waktuuser($tesuser_id, $waktuuser){
        $this->db->select('COUNT(tesuser_id) AS hasil')
                 ->where('tesuser_id', (int)$tesuser_id)
                 ->where('tesuser_status', 1)
                 ->where('TIMESTAMPADD(MINUTE, tes_duration_time, tesuser_creation_time)>'.$this->db->escape((string)$waktuuser), null, false)
                 ->from($this->table)
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id');
        return $this->db->get();
    }

    function get_by_user_status($user_id){
        $this->db->where('tesuser_user_id', (int)$user_id)
                 ->where('tesuser_status !=', 4)
                 ->from($this->table)
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id');
        return $this->db->get();
    }

    function get_by_user_tes_limit($user_id, $tes_id){
        $this->db->where('tesuser_user_id', (int)$user_id)
                 ->where('tesuser_tes_id', (int)$tes_id)
                 ->where('tesuser_status', 1)
                 ->from($this->table)
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id')
                 ->limit(1);
        return $this->db->get();
    }

    function count_by_user_tes($user_id, $tes_id){
        $this->db->select('COUNT(*) AS hasil')
                 ->where('tesuser_user_id', (int)$user_id)
                 ->where('tesuser_tes_id', (int)$tes_id)
                 ->from($this->table);
        return $this->db->get();
    }

    function count_by_user_tes_selesai($user_id, $tes_id){
        $this->db->select('COUNT(*) AS hasil')
                 ->where('tesuser_user_id', (int)$user_id)
                 ->where('tesuser_tes_id', (int)$tes_id)
                 ->where('tesuser_status', 4)
                 ->from($this->table);
        return $this->db->get();
    }
	
    function get_by_user_tes($user_id, $tes_id){
        $this->db->where('tesuser_user_id', (int)$user_id)
                 ->where('tesuser_tes_id', (int)$tes_id)
                 ->from($this->table)
                 ->limit(1);
        return $this->db->get();
    }

	function get_by_kolom($kolom, $isi){
        $this->db->where($kolom, $isi)
                 ->from($this->table);
        return $this->db->get();
    }

    function get_by_group(){
        $this->db->from($this->table)
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id')
                 ->order_by('tes_id', 'DESC')
                 ->group_by('tesuser_tes_id');
        return $this->db->get();
    }

    function get_by_group_with_date(){
        $this->db->select('cbt_tes.tes_id, cbt_tes.tes_nama, DATE(MIN(cbt_tes_user.tesuser_creation_time)) AS tgl_tes, COUNT(cbt_tes_user.tesuser_id) AS jml_peserta', FALSE)
                 ->from($this->table)
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id')
                 ->group_by('cbt_tes_user.tesuser_tes_id')
                 ->order_by('tgl_tes', 'DESC')
                 ->order_by('cbt_tes.tes_nama', 'ASC');
        return $this->db->get();
    }
	
	function get_by_kolom_limit($kolom, $isi, $limit){
        $this->db->where($kolom, $isi)
                 ->from($this->table)
				 ->limit($limit);
        return $this->db->get();
    }

    /**
     * Ekspresi SQL perhitungan nilai akhir:
     * Jika sesi hanya berisi Pilihan Ganda (soal_tipe = 1), otomatis Skala 100: (jumlah benar / jumlah soal) * 100.
     * Jika terdapat Esai / Isian Singkat, tetap memakai SUM(tessoal_nilai) agar koreksi manual guru tidak berubah.
     */
    private function _nilai_sql_expr(){
        return 'CASE '
             . 'WHEN COUNT(`cbt_tes_soal`.`tessoal_id`) > 0 '
             . 'AND SUM(CASE WHEN `cbt_soal`.`soal_tipe` != 1 THEN 1 ELSE 0 END) = 0 '
             . 'THEN ROUND((COUNT(CASE WHEN `cbt_tes_soal`.`tessoal_nilai` > 0 THEN 1 END) * 100.0) / COUNT(`cbt_tes_soal`.`tessoal_id`), 2) '
             . 'ELSE ROUND(COALESCE(SUM(`cbt_tes_soal`.`tessoal_nilai`), 0), 2) '
             . 'END AS nilai';
    }

    function get_by_tes_group_urut_tanggal($tes_id, $grup_id, $urutkan, $tanggal, $keterangan){
        $t0 = $this->db->escape((string)$tanggal[0]);
        $t1 = $this->db->escape((string)$tanggal[1]);
        $sql = 'tesuser_creation_time>='.$t0.' AND tesuser_creation_time<='.$t1;
		
        if($tes_id!='semua'){
            $sql = $sql.' AND tes_id='.(int)$tes_id;
        }
        if($grup_id!='semua'){
            $sql = $sql.' AND user_grup_id='.(int)$grup_id;
        }
        $order = '';
        if($urutkan=='tertinggi'){
            $order = 'nilai DESC';
        }else if($urutkan=='terendah'){
            $order = 'nilai ASC';
        }else if($urutkan=='nama'){
            $order = 'user_firstname ASC';
        }else if($urutkan=='waktu'){
            $order = 'tesuser_creation_time DESC';
        }else{
            $order = 'tesuser_tes_id ASC';
        }
		
		if(!empty($keterangan)){
			$sql = $sql.' AND user_detail LIKE "%'.$this->db->escape_like_str((string)$keterangan).'%"';
		}

        $this->db->select('cbt_tes_user.*, cbt_tes.*, cbt_user.*, cbt_user_grup.grup_nama, '.$this->_nilai_sql_expr(), FALSE)
                 ->where('( '.$sql.' )')
                 ->from($this->table)
                 ->join('cbt_user', 'cbt_tes_user.tesuser_user_id = cbt_user.user_id', 'right')
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id', 'left')
                 ->join('cbt_tes_soal', 'cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id', 'left')
                 ->join('cbt_soal', 'cbt_soal.soal_id = cbt_tes_soal.tessoal_soal_id', 'left')
                 ->group_by('cbt_tes_user.tesuser_id')
                 ->order_by($order);
        return $this->db->get();
    }
	
	function get_by_tes_group($tes_id, $grup_id){
        $this->db->select('cbt_tes_user.*, cbt_tes.tes_nama, cbt_user.*, cbt_user_grup.grup_nama')
                 ->where('tesuser_tes_id', (int)$tes_id)
                 ->where('user_grup_id', (int)$grup_id)
                 ->from($this->table)
                 ->join('cbt_user', 'cbt_tes_user.tesuser_user_id = cbt_user.user_id')
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id')
                 ->order_by('cbt_user.user_firstname', 'ASC');
        return $this->db->get();
    }

    function get_nilai_by_tes_user($tes_id, $user_id){
        $this->db->select($this->_nilai_sql_expr(), FALSE)
                 ->where('tesuser_tes_id', (int)$tes_id)
                 ->where('tesuser_user_id', (int)$user_id)
                 ->from($this->table)
                 ->join('cbt_tes_soal', 'cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id')
                 ->join('cbt_soal', 'cbt_soal.soal_id = cbt_tes_soal.tessoal_soal_id');
        return $this->db->get();
    }
	
	/**
	* datatable untuk hasil tes yang sudah mengerjakan
	*
	*/
	function get_datatable($start, $rows, $tes_id, $grup_id, $urutkan, $tanggal, $keterangan, $search){
        $t0 = $this->db->escape((string)$tanggal[0]);
        $t1 = $this->db->escape((string)$tanggal[1]);
        $sql = 'tesuser_creation_time>='.$t0.' AND tesuser_creation_time<='.$t1;
        if($search !== ''){
            $s_like = $this->db->escape_like_str((string)$search);
            $sql = $sql.' AND (user_firstname LIKE "%'.$s_like.'%" OR user_name LIKE "%'.$s_like.'%" OR tes_nama LIKE "%'.$s_like.'%" OR grup_nama LIKE "%'.$s_like.'%")';
        }
		
        if($tes_id!='semua'){
            $sql = $sql.' AND tesuser_tes_id='.(int)$tes_id;
        }
        if($grup_id!='semua'){
            $sql = $sql.' AND user_grup_id='.(int)$grup_id;
        }
        $order = '';
        if($urutkan=='tertinggi'){
            $order = 'nilai DESC';
        }else if($urutkan=='terendah'){
            $order = 'nilai ASC';
        }else if($urutkan=='nama'){
            $order = 'user_firstname ASC';
        }else if($urutkan=='waktu'){
            $order = 'tesuser_creation_time DESC';
        }else{
            $order = 'tesuser_tes_id ASC';
        }
		
		if(!empty($keterangan)){
			$sql = $sql.' AND user_detail LIKE "%'.$this->db->escape_like_str((string)$keterangan).'%"';
		}

		$this->db->select('cbt_tes_user.*,cbt_user_grup.grup_nama, cbt_tes.*, cbt_user.*, '.$this->_nilai_sql_expr(), FALSE)
                 ->where('( '.$sql.' )')
                 ->from($this->table)
                 ->join('cbt_user', 'cbt_tes_user.tesuser_user_id = cbt_user.user_id')
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id')
                 ->join('cbt_tes_soal', 'cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id')
                 ->join('cbt_soal', 'cbt_soal.soal_id = cbt_tes_soal.tessoal_soal_id')
                 ->group_by('cbt_tes_user.tesuser_id')
				 ->order_by($order)
                 ->limit((int)$rows, (int)$start);
        return $this->db->get();
	}
    
    function get_datatable_count($tes_id, $grup_id, $urutkan, $tanggal, $keterangan, $search){
        $t0 = $this->db->escape((string)$tanggal[0]);
        $t1 = $this->db->escape((string)$tanggal[1]);
        $sql = 'tesuser_creation_time>='.$t0.' AND tesuser_creation_time<='.$t1;
        if($search !== ''){
            $s_like = $this->db->escape_like_str((string)$search);
            $sql = $sql.' AND (user_firstname LIKE "%'.$s_like.'%" OR user_name LIKE "%'.$s_like.'%" OR tes_nama LIKE "%'.$s_like.'%" OR grup_nama LIKE "%'.$s_like.'%")';
        }
		
        if($tes_id!='semua'){
            $sql = $sql.' AND tesuser_tes_id='.(int)$tes_id;
        }
        if($grup_id!='semua'){
            $sql = $sql.' AND user_grup_id='.(int)$grup_id;
        }
		
		if(!empty($keterangan)){
			$sql = $sql.' AND user_detail LIKE "%'.$this->db->escape_like_str((string)$keterangan).'%"';
		}

		$this->db->select('COUNT(*) AS hasil')
                 ->where('( '.$sql.' )')
                 ->join('cbt_user', 'cbt_tes_user.tesuser_user_id = cbt_user.user_id')
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id')
                 ->from($this->table);
        return $this->db->get();
	}

    /**
     * Question Type
     * 1 = ganda
     * 2 = essay
     *
     * @param      <type>  $start   The start
     * @param      <type>  $rows    The rows
     * @param      string  $tes_id  The tes identifier
     * @param      string  $order   The order
     *
     * @return     <type>  The datatable evaluasi.
     */
    function get_datatable_evaluasi($start, $rows, $tes_id, $urutkan){
        $sql = '';
        if(!empty($tes_id)){
            $sql = ' AND tesuser_tes_id='.(int)$tes_id;
        }
        $order = '';
        if($urutkan=='soal'){
            $order = 'tessoal_soal_id ASC';
        }else{
            $order = 'tesuser_id ASC';
        }

        $this->db->select('cbt_tes_soal.tessoal_id, cbt_tes_soal.tessoal_jawaban_text, cbt_tes.*, cbt_soal.*')
                 ->where('(soal_tipe="2" AND tessoal_jawaban_text IS NOT NULL AND tessoal_comment IS NULL '.$sql.' )')
                 ->from($this->table)
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id')
                 ->join('cbt_tes_soal', 'cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id')
                 ->join('cbt_soal', 'cbt_tes_soal.tessoal_soal_id = cbt_soal.soal_id')
                 ->order_by($order)
                 ->limit((int)$rows, (int)$start);
        return $this->db->get();
    }
    
    function get_datatable_evaluasi_count($tes_id, $order){
        $sql = '';
        if(!empty($tes_id)){
            $sql = ' AND tesuser_tes_id='.(int)$tes_id;
        }

        $this->db->select('COUNT(*) AS hasil')
                 ->where('(soal_tipe="2" AND tessoal_jawaban_text IS NOT NULL AND tessoal_comment IS NULL '.$sql.' )')
                 ->join('cbt_tes_soal', 'cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id')
                 ->join('cbt_soal', 'cbt_tes_soal.tessoal_soal_id = cbt_soal.soal_id')
                 ->from($this->table);
        return $this->db->get();
    }

    /**
     * Datatable untuk hasil tes operator
     *
     * @param      <type>  $start  The start
     * @param      <type>  $rows   The rows
     * @param      <type>  $token  The token
     *
     * @return     <type>  The datatable.
     */
    private function _parse_token_in_list($token){
        $raw = (string)$token;
        // Token dapat berupa "'ABC','DEF'" dari GROUP_CONCAT atau string tunggal
        $parts = explode(',', $raw);
        $clean = array();
        foreach($parts as $p){
            $val = trim($p, " \t\n\r\0\x0B'\"");
            if($val !== ''){
                $clean[] = $val;
            }
        }
        if(empty($clean)){
            $clean[] = '';
        }
        return $clean;
    }

    function get_datatable_operator($start, $rows, $token){
        $token_list = $this->_parse_token_in_list($token);
        $this->db->select('cbt_tes_user.*,cbt_user_grup.grup_nama, cbt_tes.*, cbt_user.*, SUM(`cbt_tes_soal`.`tessoal_nilai`) AS nilai ')
                 ->where_in('tesuser_token', $token_list)
                 ->from($this->table)
                 ->join('cbt_user', 'cbt_tes_user.tesuser_user_id = cbt_user.user_id')
                 ->join('cbt_user_grup', 'cbt_user.user_grup_id = cbt_user_grup.grup_id')
                 ->join('cbt_tes', 'cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id')
                 ->join('cbt_tes_soal', 'cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id')
                 ->group_by('cbt_tes_user.tesuser_id')
                 ->order_by('tesuser_creation_time DESC')
                 ->limit((int)$rows, (int)$start);
        return $this->db->get();
    }
    
    function get_datatable_operator_count($token){
        $token_list = $this->_parse_token_in_list($token);
        $this->db->select('COUNT(*) AS hasil')
                 ->where_in('tesuser_token', $token_list)
                 ->from($this->table);
        return $this->db->get();
    }
}