<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
* ZYA CBT
* Achmad Lutfi
* achmdlutfi@gmail.com
* achmadlutfi.wordpress.com
*/
class Tes_hasil extends Member_Controller {
	private $kode_menu = 'tes-hasil';
	private $kelompok = 'tes';
	private $url = 'manager/tes_hasil';
	
    function __construct(){
		parent:: __construct();
		$this->load->model('cbt_user_model');
		$this->load->model('cbt_user_grup_model');
		$this->load->model('cbt_tes_model');
		$this->load->model('cbt_tes_token_model');
		$this->load->model('cbt_tes_topik_set_model');
		$this->load->model('cbt_tes_user_model');
		$this->load->model('cbt_tesgrup_model');
		$this->load->model('cbt_soal_model');
		$this->load->model('cbt_jawaban_model');
		$this->load->model('cbt_tes_soal_model');
		$this->load->model('cbt_tes_soal_jawaban_model');

        parent::cek_akses($this->kode_menu);
	}
	
    private function _format_tanggal_id($ymd){
        if(empty($ymd)) return '-';
        $ts = strtotime($ymd);
        if(!$ts) return $ymd;
        $hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
        $bulan = array(1=>'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
        return $hari[date('w', $ts)].', '.date('d', $ts).' '.$bulan[(int)date('n', $ts)].' '.date('Y', $ts);
    }

    public function index($page=null, $id=null){
        $data['kode_menu'] = $this->kode_menu;
        $data['url'] = $this->url;

        $tanggal_awal = date('Y-m-d H:i', strtotime('- 1 days'));
        $tanggal_akhir = date('Y-m-d H:i', strtotime('+ 1 days'));

        $query_group = $this->cbt_user_grup_model->get_group();
        $select = '<option value="semua">Semua Group</option>';
        if($query_group->num_rows()>0){
        	$query_group = $query_group->result();
        	foreach ($query_group as $temp) {
        		$select = $select.'<option value="'.$temp->grup_id.'">'.$temp->grup_nama.'</option>';
        	}

        }else{
        	$select = '<option value="0">Tidak Ada Group</option>';
        }
        $data['select_group'] = $select;

        $selected_tes_id = $this->input->get('tes_id', TRUE);
        $query_tes = $this->cbt_tes_user_model->get_by_group_with_date();
        $tes_list = array();
        $daftar_hari = array();
        $tgl_min = null;
        $tgl_max = null;
        $selected_tes_tgl = null;

        if($query_tes->num_rows()>0){
        	foreach ($query_tes->result() as $temp) {
        		$tgl = !empty($temp->tgl_tes) ? $temp->tgl_tes : date('Y-m-d');
        		$tgl_label = $this->_format_tanggal_id($tgl);
        		$berjalan = isset($temp->jml_berjalan) ? (int)$temp->jml_berjalan : 0;
        		$tes_list[] = array(
        			'id' => (string)$temp->tes_id,
        			'nama' => (string)$temp->tes_nama,
        			'tgl' => $tgl,
        			'tgl_label' => $tgl_label,
        			'jml' => (int)$temp->jml_peserta,
        			'berjalan' => $berjalan
        		);
        		if(!isset($daftar_hari[$tgl])){
        			$daftar_hari[$tgl] = array(
        				'tgl' => $tgl,
        				'label' => $tgl_label,
        				'jml_tes' => 0,
        				'jml_peserta' => 0,
        				'jml_berjalan' => 0
        			);
        		}
        		$daftar_hari[$tgl]['jml_tes']++;
        		$daftar_hari[$tgl]['jml_peserta'] += (int)$temp->jml_peserta;
        		$daftar_hari[$tgl]['jml_berjalan'] += $berjalan;

        		if($tgl_min === null || $tgl < $tgl_min) $tgl_min = $tgl;
        		if($tgl_max === null || $tgl > $tgl_max) $tgl_max = $tgl;
        		if(!empty($selected_tes_id) && $selected_tes_id == $temp->tes_id){
        			$selected_tes_tgl = $tgl;
        		}
        	}
        }

        // Default hari aktif: hari dari tes_id yang dipilih, atau hari terbaru yang ada hasil tesnya
        $default_hari = 'semua';
        if(!empty($selected_tes_tgl)){
        	$default_hari = $selected_tes_tgl;
        	$tanggal_awal = $selected_tes_tgl.' 00:00';
        	$tanggal_akhir = $selected_tes_tgl.' 23:59';
        }else if(!empty($tgl_max)){
        	$default_hari = $tgl_max;
        	$tanggal_awal = $tgl_max.' 00:00';
        	$tanggal_akhir = $tgl_max.' 23:59';
        }

        $rentang_semua_awal = !empty($tgl_min) ? $tgl_min.' 00:00' : date('Y-m-d 00:00', strtotime('- 7 days'));
        $rentang_semua_akhir = date('Y-m-d 23:59', strtotime('+ 1 days'));

        $data['rentang_waktu'] = $tanggal_awal.' - '.$tanggal_akhir;
        $data['rentang_semua'] = $rentang_semua_awal.' - '.$rentang_semua_akhir;
        $data['default_hari'] = $default_hari;
        $data['daftar_hari'] = array_values($daftar_hari);
        $data['selected_tes_id'] = !empty($selected_tes_id) ? (string)$selected_tes_id : '';
        $data['tes_list_json'] = json_encode($tes_list);

        // Build initial select_tes grouped by date (default kosong agar bisa pantau satu per satu tes, tapi opsi Semua Tes tetap tersedia)
        $select = '<option value=""'.(empty($selected_tes_id) ? ' selected="selected"' : '').'>-- Pilih Tes / Mapel --</option>';
        $select .= '<option value="semua">Semua Tes (Hari Dipilih)</option>';
        $grouped = array();
        foreach ($tes_list as $item) {
        	if($default_hari !== 'semua' && $item['tgl'] !== $default_hari){
        		continue;
        	}
        	$grouped[$item['tgl_label']][] = $item;
        }
        foreach ($grouped as $lbl => $items) {
        	$select .= '<optgroup label="'.htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8').'">';
        	foreach ($items as $it) {
        		$selected = (!empty($selected_tes_id) && $selected_tes_id == $it['id']) ? ' selected="selected"' : '';
        		$tag_jln = ($it['berjalan'] > 0) ? ' • '.$it['berjalan'].' berjalan' : '';
        		$select .= '<option value="'.$it['id'].'"'.$selected.'>'.htmlspecialchars($it['nama'], ENT_QUOTES, 'UTF-8').' ('.$it['jml'].' peserta'.$tag_jln.')</option>';
        	}
        	$select .= '</optgroup>';
        }
        $data['select_tes'] = $select;
        
        $this->template->display_admin($this->kelompok.'/tes_hasil_view', 'Hasil Tes', $data);
    }

    /**
     * Melakukan perubahan pada tes yang diseleksi
     */
    function edit_tes(){
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('edit-testuser-id[]', 'Hasil Tes','required|strip_tags');
        $this->form_validation->set_rules('edit-pilihan', 'Pilihan','required|strip_tags');
        
        if($this->form_validation->run() == TRUE){
            $pilihan = $this->input->post('edit-pilihan', true);
            $tesuser_id = $this->input->post('edit-testuser-id', TRUE);

            if($pilihan=='hapus'){
                foreach( $tesuser_id as $kunci => $isi ) {
                    if($isi=="on"){
                        $this->cbt_tes_user_model->delete('tesuser_id', $kunci);
                    }
                }
            	$status['status'] = 1;
            	$status['pesan'] = 'Hasil tes berhasil dihapus';
            }else if($pilihan=='hentikan'){
            	foreach( $tesuser_id as $kunci => $isi ) {
                    if($isi=="on"){
                    	$data_tes['tesuser_status']=4;
            			$this->cbt_tes_user_model->update('tesuser_id', $kunci, $data_tes);
                    }
                }
            	$status['status'] = 1;
            	$status['pesan'] = 'Tes berhasil dihentikan';
            }else if($pilihan=='buka'){
            	foreach( $tesuser_id as $kunci => $isi ) {
                    if($isi=="on"){
                    	$data_tes['tesuser_status']=1;
            			$this->cbt_tes_user_model->update('tesuser_id', $kunci, $data_tes);
                    }
                }
            	$status['status'] = 1;
            	$status['pesan'] = 'Tes berhasil dibuka, user bisa mengerjakan kembali';
            }else if($pilihan=='waktu'){
            	$waktu = intval($this->input->post('waktu-menit', TRUE));
            	if($waktu <= 0){
            		$status['status'] = 0;
            		$status['pesan'] = 'Jumlah tambahan waktu harus lebih dari 0 menit.';
            		echo json_encode($status);
            		return;
            	}
            	foreach( $tesuser_id as $kunci => $isi ) {
                    if($isi=="on"){
            			$this->cbt_tes_user_model->update_menit($kunci, $waktu);
                    }
                }
            	$status['status'] = 1;
            	$status['pesan'] = 'Waktu Tes berhasil ditambah (+'.$waktu.' menit) dan sesi peserta dibuka kembali';
            }

        }else{
            $status['status'] = 0;
            $status['pesan'] = validation_errors();
        }
        
        echo json_encode($status);
    }

    function get_summary(){
        if(session_status() === PHP_SESSION_ACTIVE){
            session_write_close();
        }
        $tes_id = trim((string)$this->input->get('tes', TRUE));
        $grup_id = trim((string)$this->input->get('group', TRUE));
        $waktu = trim((string)$this->input->get('waktu', TRUE));
        $keterangan = trim((string)$this->input->get('keterangan', TRUE));
        $tanggal = explode(" - ", $waktu);

        if($tes_id === '' || count($tanggal) < 2){
            echo json_encode(array(
                'status' => 1,
                'mengerjakan' => 0,
                'berjalan' => 0,
                'selesai' => 0,
                'belum_mulai' => 0,
                'grup_list' => array()
            ));
            return;
        }

        $sum = $this->cbt_tes_user_model->get_hasil_summary($tes_id, $grup_id, $tanggal, $keterangan);
        $sum['status'] = 1;
        echo json_encode($sum);
    }

    function export($tes_id=null, $grup_id=null, $waktu=null, $urutkan=null, $status=null, $keterangan=null){
        if(session_status() === PHP_SESSION_ACTIVE){
            session_write_close();
        }
        if(!empty($tes_id) AND !empty($grup_id) AND !empty($waktu) AND !empty($urutkan) AND !empty($status)){
            $this->load->library('excel');
            $waktu =  urldecode($waktu);
            $tanggal = explode(" - ", $waktu);
			if(!empty($keterangan)){
				$keterangan =  urldecode($keterangan);
			}

			if($status=='mengerjakan' || $status=='berjalan' || $status=='selesai'){
				$query = $this->cbt_tes_user_model->get_by_tes_group_urut_tanggal($tes_id, $grup_id, $urutkan, $tanggal, $keterangan);
			}else{
				$query = $this->cbt_user_model->get_by_tes_group_urut_tanggal($tes_id, $grup_id, $urutkan, $tanggal, $keterangan);
			}
            $inputFileName = './public/form/form-data-hasil-tes.xlsx';
            $excel = PHPExcel_IOFactory::load($inputFileName);
            $worksheet = $excel->getSheet(0);

            if($query->num_rows()>0){
                $query = $query->result();
                $row = 2;
                foreach ($query as $temp) {
                    $worksheet->setCellValueByColumnAndRow(0, $row, ($row-1));
                    $worksheet->setCellValueByColumnAndRow(1, $row, $temp->tesuser_creation_time);
                    $worksheet->setCellValueByColumnAndRow(2, $row, $temp->tes_nama);
                    $worksheet->setCellValueByColumnAndRow(3, $row, $temp->user_name);
                    $worksheet->setCellValueByColumnAndRow(4, $row, stripslashes((string)$temp->user_firstname));
                    $worksheet->setCellValueByColumnAndRow(5, $row, $temp->grup_nama);
                    $worksheet->setCellValueByColumnAndRow(6, $row, $temp->nilai);

                    $row++;
                }
            }
            if(ob_get_length()){
                ob_end_clean();
            }
            $filename='Data Hasil Tes - '.date('Y-m-d H-i').'.xlsx'; //save our workbook as this file name
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); //mime type
            header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
            header('Cache-Control: max-age=0'); //no cache
                 
            //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
            //if you want to save it as .XLSX Excel 2007 format
            $objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
            //force user to download the Excel file without writing it to server's HD
            $objWriter->save('php://output');
        }
    }
    
    function get_datatable(){
		if(session_status() === PHP_SESSION_ACTIVE){
			session_write_close();
		}
		// variable initialization
		$tes_id = trim((string)$this->input->get('tes', TRUE));
		$grup_id = trim((string)$this->input->get('group', TRUE));
		$urutkan = trim((string)$this->input->get('urutkan', TRUE));
		$waktu = trim((string)$this->input->get('waktu', TRUE));
		$keterangan = trim((string)$this->input->get('keterangan', TRUE));
		$status = trim((string)$this->input->get('status', TRUE));
		$use_col_sort = intval($this->input->get('use_col_sort', TRUE));
		$tanggal = explode(" - ", $waktu);

		if($tes_id === '' || count($tanggal) < 2){
			echo json_encode(array(
				"sEcho" => isset($_GET['sEcho']) ? intval($_GET['sEcho']) : 1,
				"iTotalRecords" => 0,
				"iTotalDisplayRecords" => 0,
				"aaData" => array()
			));
			return;
		}

		$search = "";
		$start = 0;
		$rows = 10;

		// get search value (if any)
		if (isset($_GET['sSearch']) && $_GET['sSearch'] != "" ) {
			$search = $_GET['sSearch'];
		}

		// limit
		$start = $this->get_start();
		$rows = $this->get_rows();

		// Sorting dinamis ketika user klik header kolom tabel
		$col_order = null;
		if($use_col_sort === 1 && isset($_GET['iSortCol_0'])){
			$col_idx = intval($_GET['iSortCol_0']);
			$dir = $this->get_sort_dir(); // ASC / DESC
			if($status === 'tidak'){
				$col_map = array(
					1 => 'tes_begin_time '.$dir,
					2 => 'tes_duration_time '.$dir,
					3 => 'tes_nama '.$dir,
					4 => 'grup_nama '.$dir.', user_firstname ASC',
					5 => 'user_firstname '.$dir
				);
			}else{
				$col_map = array(
					1 => 'tesuser_creation_time '.$dir,
					2 => 'tes_duration_time '.$dir,
					3 => 'tes_nama '.$dir.', user_firstname ASC',
					4 => 'grup_nama '.$dir.', user_firstname ASC',
					5 => 'user_firstname '.$dir,
					6 => 'nilai '.$dir.', user_firstname ASC',
					7 => '__STATUS_RANK__ '.$dir.', tesuser_creation_time DESC'
				);
			}
			if(isset($col_map[$col_idx])){
				$col_order = $col_map[$col_idx];
			}
		}

		// run query to get user listing
		if($status=='mengerjakan' || $status=='berjalan' || $status=='selesai'){
			$status_detail = ($status === 'berjalan' || $status === 'selesai') ? $status : 'semua';
			$query = $this->cbt_tes_user_model->get_datatable($start, $rows, $tes_id, $grup_id, $urutkan, $tanggal, $keterangan, $search, $status_detail, $col_order);
			$iTotal= $this->cbt_tes_user_model->get_datatable_count($tes_id, $grup_id, $urutkan, $tanggal, $keterangan, $search, $status_detail)->row()->hasil;
		}else{
			$query = $this->cbt_user_model->get_datatable_hasiltes($start, $rows, $tes_id, $grup_id, $urutkan, $tanggal, $keterangan, $search, $col_order);
			$iTotal= $this->cbt_user_model->get_datatable_hasiltes_count($tes_id, $grup_id, $urutkan, $tanggal, $keterangan, $search)->row()->hasil;
		}
		
		$iFilteredTotal = $query->num_rows();
	    
		$output = array(
			"sEcho" => isset($_GET['sEcho']) ? intval($_GET['sEcho']) : 1,
	        "iTotalRecords" => $iTotal,
	        "iTotalDisplayRecords" => $iTotal,
	        "aaData" => array()
	    );

	    // get result after running query and put it in array
		$i=$start;
		$query = $query->result();
	    foreach ($query as $temp) {			
			$record = array();
            
			$record[] = ++$i;
			if(empty($temp->tesuser_creation_time)){
				$record[] = 'Belum memulai tes';
				$record[] = '0';
			}else{
				$record[] = $temp->tesuser_creation_time;
				$record[] = $temp->tes_duration_time.' menit';
			}
			$record[] = $temp->tes_nama;
            $record[] = $temp->grup_nama;
			if(empty($temp->tesuser_id)){
				$record[] = '<b>'.stripslashes($temp->user_firstname).'</b>';
			}else{
				$record[] = '<a href="#" title="Klik untuk mengetahui Detail Tes" onclick="detail_tes(\''.$temp->tesuser_id.'\')"><b>'.stripslashes($temp->user_firstname).'</b></a>';
			}
			if(empty($temp->nilai)){
				$record[] = '0';
			}else{
				$record[] = $temp->nilai;
			}
			
			if(empty($temp->tesuser_status)){
				$record[] = '<span class="label label-default">Belum memulai</span>';
			}else{
				if($temp->tesuser_status==1){
					$tanggal = new DateTime();
					// Cek apakah tes sudah melebihi batas waktu
					$tanggal_tes = new DateTime($temp->tesuser_creation_time);
					$tanggal_tes->modify('+'.$temp->tes_duration_time.' minutes');
					if($tanggal>$tanggal_tes){
						$record[] = '<span class="label label-success"><i class="fa fa-check"></i> Selesai (Waktu Habis)</span>';
					}else{
						$tanggal = $tanggal_tes->diff($tanggal);
						$menit_sisa = ($tanggal->h*60)+($tanggal->i);
						$record[] = '<span class="label label-warning"><i class="fa fa-clock-o"></i> Berjalan (Sisa '.$menit_sisa.' mnt)</span>';
					}
				}else{
					$record[] = '<span class="label label-success"><i class="fa fa-check"></i> Selesai</span>';
				}
			}
			
			// menampilkan pilihan edit untuk data yang sudah mengerjakan
			if(empty($temp->tesuser_id)){
				$record[] = '';
			}else{
				$record[] = '<input type="checkbox" name="edit-testuser-id['.$temp->tesuser_id.']" >';
			}

			$output['aaData'][] = $record;
		}
		// format it to JSON, this output will be displayed in datatable
        
		echo json_encode($output);
	}
	
	/**
	* funsi tambahan 
	* 
	* 
*/
	
	function get_start() {
		$start = 0;
		if (isset($_GET['iDisplayStart'])) {
			$start = intval($_GET['iDisplayStart']);

			if ($start < 0)
				$start = 0;
		}

		return $start;
	}

	function get_rows() {
		$rows = 10;
		if (isset($_GET['iDisplayLength'])) {
			$rows = intval($_GET['iDisplayLength']);
			if ($rows < 5 || $rows > 500) {
				$rows = 10;
			}
		}

		return $rows;
	}

	function get_sort_dir() {
		$sort_dir = "ASC";
		if (isset($_GET['sSortDir_0'])) {
			$sdir = strip_tags($_GET['sSortDir_0']);
			if ($sdir != "asc" ) {
				$sort_dir = "DESC";
			}
		}

		return $sort_dir;
	}
}