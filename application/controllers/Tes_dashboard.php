<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
* ZYA CBT
* Achmad Lutfi
* achmdlutfi@gmail.com
* achmadlutfi.wordpress.com
*/
class Tes_dashboard extends Tes_Controller {
	private $kelompok = 'ujian';
	private $url = 'tes_dashboard';
	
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
	}
    
    public function index(){
        $this->load->helper('form');
        $data['nama'] = $this->access_tes->get_nama();
        $data['group'] = $this->access_tes->get_group();
        $data['url'] = $this->url;
        $data['timestamp'] = strtotime(date('Y-m-d H:i:s'));

        $username = $this->access_tes->get_username();
        $data['username'] = $username;
        $user_id = 0;
        $data['user_detail'] = '';
		$query_user = $this->cbt_user_model->get_by_kolom_limit('user_name', $username, 1);
		if($query_user->num_rows()>0){
			$user_row = $query_user->row();
			$user_id = $user_row->user_id;
			$data['user_detail'] = $user_row->user_detail;
			$query_tes = $this->cbt_tes_user_model->get_by_user_status($user_id);
			if($query_tes->num_rows()>0){
				$query_tes = $query_tes->result();
				$tanggal = new DateTime();
				foreach ($query_tes as $tes) {
					// Cek apakah tes sudah melebihi batas waktu
					$tanggal_tes = new DateTime($tes->tesuser_creation_time);
					$tanggal_tes->modify('+'.$tes->tes_duration_time.' minutes');
					if($tanggal>$tanggal_tes){
						// jika waktu sudah melebihi waktu ketentuan, maka status tes diubah menjadi 4
						$data_tes['tesuser_status']=4;
						$this->cbt_tes_user_model->update('tesuser_id', $tes->tesuser_id, $data_tes);
					}
				}
			}
		}

		// Ambil seluruh daftar jadwal tes hari ini untuk grup siswa (untuk tampilan Card Mobile / PWA)
		$grup_id = 0;
		$query_grup = $this->cbt_user_grup_model->get_by_kolom_limit('grup_nama', $data['group'], 1);
		if($query_grup->num_rows()>0){
			$grup_id = $query_grup->row()->grup_id;
		}
		$daftar_tes = array();
		$query_daftar = $this->cbt_tesgrup_model->get_jadwal_hari_ini($grup_id);
		if($query_daftar->num_rows()>0){
			$now_dt = new DateTime();
			foreach($query_daftar->result() as $temp){
				$meta = $this->classify_tes_meta($temp->tes_id, $temp->tes_nama);
				if($meta['has_rows']){
					$item = new stdClass();
					$item->tes_id = $temp->tes_id;
					$item->tes_nama = $temp->tes_nama;
					$item->tes_detail = $temp->tes_detail;
					$item->tes_begin_time = $temp->tes_begin_time;
					$item->tes_end_time = $temp->tes_end_time;
					$item->tes_duration_time = $temp->tes_duration_time;
					$item->total_soal = $meta['total_soal'];
					$item->base_mapel = $this->extract_base_mapel($temp->tes_nama);
					$item->exam_category = $meta['category'];

					if($item->exam_category === 'essay'){
						$item->category_label = 'SOAL ESAI / URAIAN';
						$item->category_icon = 'fa-pencil-square-o';
					}elseif($item->exam_category === 'mixed'){
						$item->category_label = 'PILIHAN GANDA & ESAI';
						$item->category_icon = 'fa-files-o';
					}else{
						$item->category_label = 'PILIHAN GANDA';
						$item->category_icon = 'fa-list-ul';
					}

					$begin_dt = new DateTime($temp->tes_begin_time);
					$end_dt = new DateTime($temp->tes_end_time);

					$item->nilai = '';
					$item->action_url = '';
					$item->action_text = '';

					if($this->cbt_tes_user_model->count_by_user_tes($user_id, $temp->tes_id)->row()->hasil > 0){
						$query_test_user = $this->cbt_tes_user_model->get_by_user_tes($user_id, $temp->tes_id)->row();
						$tanggal_tes = new DateTime($query_test_user->tesuser_creation_time);
						$tanggal_tes->modify('+'.$temp->tes_duration_time.' minutes');

						if($now_dt < $tanggal_tes && $query_test_user->tesuser_status != 4){
							$item->status_label = 'Sedang Dikerjakan';
							$item->status_type = 'ongoing';
							$item->action_url = site_url().'/tes_kerjakan/index/'.$temp->tes_id;
							$item->action_text = 'LANJUTKAN UJIAN';
						}else{
							$item->status_label = 'Selesai Dikerjakan';
							$item->status_type = 'done';
							if($temp->tes_results_to_users == 1){
								$item->nilai = $this->cbt_tes_soal_model->get_nilai($query_test_user->tesuser_id)->row()->hasil;
							}
							if($temp->tes_detail_to_users == 1){
								$item->action_url = site_url().'/tes_hasil_detail/index/'.$query_test_user->tesuser_id;
								$item->action_text = 'LIHAT DETAIL HASIL';
							}else{
								$item->action_url = '';
								$item->action_text = 'UJIAN TELAH SELESAI DIKERJAKAN';
							}
						}
					}else{
						if($now_dt < $begin_dt){
							$item->status_label = 'Menunggu Jadwal';
							$item->status_type = 'upcoming';
							$item->action_url = '';
							$item->action_text = 'BELUM DIBUKA — MULAI PUKUL ' . date('H:i', strtotime($temp->tes_begin_time)) . ' WIB';
						}elseif($now_dt > $end_dt){
							$item->status_label = 'Waktu Sesi Berakhir';
							$item->status_type = 'expired';
							$item->action_url = '';
							$item->action_text = 'WAKTU SESI BERAKHIR (Hubungi Pengawas)';
						}else{
							$item->status_label = 'Belum Dikerjakan';
							$item->status_type = 'ready';
							$item->action_url = site_url().'/'.$this->url.'/konfirmasi_test/'.$temp->tes_id;
							$item->action_text = ($item->exam_category === 'essay') ? 'KERJAKAN SOAL ESAI' : 'KERJAKAN PILIHAN GANDA';
						}
					}
					$daftar_tes[] = $item;
				}
			}

			// Kunci otomatis Esai jika pasangan PG untuk mapel yang sama belum selesai (kecuali GURU-REVIEW)
			if(!$this->is_review_group($data['group'])){
				$pg_status_by_base = array();
				foreach($daftar_tes as $it){
					if($it->exam_category === 'pg' && $it->base_mapel !== ''){
						$pg_status_by_base[$it->base_mapel] = $it->status_type;
					}
				}
				foreach($daftar_tes as $it){
					if($it->exam_category === 'essay' && $it->status_type === 'ready' && $it->base_mapel !== ''){
						if(isset($pg_status_by_base[$it->base_mapel]) && $pg_status_by_base[$it->base_mapel] !== 'done'){
							$it->status_type = 'locked_pg';
							$it->status_label = 'Selesaikan PG Dulu';
							$it->action_url = '';
							$it->action_text = 'SELESAIKAN PILIHAN GANDA TERLEBIH DAHULU';
						}
					}
				}
			}

			// Urutkan kartu: aktif di atas, terkunci/upcoming di tengah, selesai/berakhir di bawah; PG selalu di atas Esai
			usort($daftar_tes, function($a, $b){
				$prio = array(
					'ongoing'   => 1,
					'ready'     => 2,
					'locked_pg' => 3,
					'upcoming'  => 4,
					'done'      => 5,
					'expired'   => 6
				);
				$pa = isset($prio[$a->status_type]) ? $prio[$a->status_type] : 9;
				$pb = isset($prio[$b->status_type]) ? $prio[$b->status_type] : 9;
				if($pa !== $pb){
					return ($pa < $pb) ? -1 : 1;
				}
				$cmp_time = strcmp((string)$a->tes_begin_time, (string)$b->tes_begin_time);
				if($cmp_time !== 0){
					return $cmp_time;
				}
				$cmp_base = strcmp((string)$a->base_mapel, (string)$b->base_mapel);
				if($cmp_base !== 0){
					return $cmp_base;
				}
				$cat_prio = array('pg' => 1, 'mixed' => 2, 'essay' => 3);
				$ca = isset($cat_prio[$a->exam_category]) ? $cat_prio[$a->exam_category] : 9;
				$cb = isset($cat_prio[$b->exam_category]) ? $cat_prio[$b->exam_category] : 9;
				if($ca !== $cb){
					return ($ca < $cb) ? -1 : 1;
				}
				return strcmp((string)$a->tes_nama, (string)$b->tes_nama);
			});
		}
		$data['daftar_tes'] = $daftar_tes;
		
		$query_info = $this->cbt_konfigurasi_model->get_by_kolom_limit('konfigurasi_kode', 'cbt_informasi', 1);
		if($query_info->num_rows()>0){
			$query_info = $query_info->row();
			$data['informasi'] = $query_info->konfigurasi_isi;
		}
		
		// Menghapus token tes jika terisi
		if($this->access_tes->is_token()){
			$this->access_tes->remove_token();
		}

        $this->template->display_tes($this->kelompok.'/tes_dashboard_view', 'Dashboard', $data);
    }

    /**
     * Konfirmasi tes yang akan dilakukan
     *
     * @param      <type>  $tes_id  The tes identifier
     */
    function konfirmasi_test($tes_id=null){
    	if(!empty($tes_id)){
    		$tes_id = (int)$tes_id;
    		$query_tes = $this->cbt_tes_model->get_by_kolom_limit('tes_id', $tes_id, 1);
    		if($query_tes->num_rows()>0){
    			$query_tes = $query_tes->row();

    			$tanggal = new DateTime();
    			$tanggal_begin = new DateTime($query_tes->tes_begin_time);
    			$tanggal_tes = new DateTime($query_tes->tes_end_time);
    			if($tanggal >= $tanggal_begin && $tanggal <= $tanggal_tes){
    				// Cek terlebih dahulu, apakah sudah pernah memulai tes & apakah tes memang untuk kelas siswa ini
    				$username = $this->access_tes->get_username();
        			$user_row = $this->cbt_user_model->get_by_kolom_limit('user_name', $username, 1)->row();
        			$user_id = $user_row->user_id;
        			$user_grup_id = (int)$user_row->user_grup_id;

        			if($this->cbt_tesgrup_model->count_by_tes_and_group($query_tes->tes_id, $user_grup_id)->row()->hasil == 0){
        				redirect('tes_dashboard');
        			}
        			if($this->is_essay_locked_by_pg($user_id, $user_grup_id, $this->access_tes->get_group(), $query_tes)){
        				redirect('tes_dashboard');
        				return;
        			}

    				if($this->cbt_tes_user_model->count_by_user_tes($user_id, $query_tes->tes_id)->row()->hasil==0){
    					// Menampilkan konfirmasi Tes
    					$data['tes_id'] = $query_tes->tes_id;
	    				$data['nama'] = $this->access_tes->get_nama();
				        $data['group'] = $this->access_tes->get_group();
				        $data['timestamp'] = strtotime(date('Y-m-d H:i:s'));
				        $data['url'] = $this->url;
				        $data['tes_nama'] = $query_tes->tes_nama;
				        $data['tes_waktu'] = $query_tes->tes_duration_time.' menit';
				        $tset_rows = $this->cbt_tes_topik_set_model->get_by_kolom('tset_tes_id', $query_tes->tes_id)->result();
				        $is_pg_only = !empty($tset_rows);
				        $pg_total = 0;
				        foreach($tset_rows as $tsr){
				        	if((int)$tsr->tset_tipe !== 1){
				        		$is_pg_only = false;
				        		break;
				        	}
				        	$pg_total += (int)$tsr->tset_jumlah;
				        }
				        if($is_pg_only && $pg_total > 0){
				        	$data['tes_poin'] = round(100 / $pg_total, 2);
				        	$data['tes_max_score'] = 100;
				        }else{
				        	$data['tes_poin'] = $query_tes->tes_score_right;
				        	$data['tes_max_score'] = $query_tes->tes_max_score;
				        }
				        if($query_tes->tes_token==1){
				        	$data['tes_token'] = '
				        		<div class="cbt-token-box">
				        			<label for="token">MASUKKAN TOKEN UJIAN</label>
				        			<input type="text" name="token" id="token" class="form-control cbt-token-input" placeholder="Ketik Token dari Pengawas" autocomplete="off" style="text-transform: uppercase;">
				        		</div>
				        	';
				        }else{
				        	$data['tes_token'] = '<input type="hidden" name="token" id="token">';
				        }

				        if($data['tes_max_score']>0){
				        	$this->template->display_tes($this->kelompok.'/tes_start_view', 'Mulai Tes', $data);	
				        }else{
				        	redirect('tes_dashboard');
				        }
		            }else{
		            	redirect('tes_dashboard');	
		            }
    			}else{
    				redirect('tes_dashboard');	
    			}
    		}else{
    			redirect('tes_dashboard');
    		}
    	}else{
    		redirect('tes_dashboard');
    	}
    }

    /**
     * Memulai tes
     * nilai status
     * 		0 = gagal
     * 		1 = sukses
     * 		2 = gagal, halaman dikembalikan ke dashboard
     */
    function mulai_tes(){
    	$this->load->library('form_validation');
        
		$this->form_validation->set_rules('tes-id', 'Tes','required|strip_tags');
        
        if($this->form_validation->run() == TRUE){
			$tes_id = (int)$this->input->post('tes-id', TRUE);
			$token = strtoupper(trim((string)$this->input->post('token', TRUE)));
			$ikrar_setuju = (int)$this->input->post('ikrar-setuju', TRUE);
			$ikrar_raw = strtolower(trim((string)$this->input->post('ikrar-teks', TRUE)));
			$ikrar_clean = trim((string)preg_replace('/[^a-z\s]+/', ' ', $ikrar_raw));
			$ikrar_teks = preg_replace('/\s+/', ' ', $ikrar_clean);

			if($ikrar_setuju !== 1 || $ikrar_teks !== 'saya berjanji'){
				$status['status'] = 0;
				$status['pesan'] = 'Silahkan centang persetujuan Ikrar Asesmen dan ketik "Saya berjanji" dengan benar.';
				echo json_encode($status);
				return;
			}
			
			$username = $this->access_tes->get_username();
			$user_row = $this->cbt_user_model->get_by_kolom_limit('user_name', $username, 1)->row();
			$user_id = $user_row->user_id;
			$user_grup_id = (int)$user_row->user_grup_id;

			$query_tes = $this->cbt_tes_model->get_by_kolom_limit('tes_id', $tes_id, 1);
			if($query_tes->num_rows()>0){
				$query_tes = $query_tes->row();
				$now_dt = new DateTime();
				$begin_dt = new DateTime($query_tes->tes_begin_time);
				$end_dt = new DateTime($query_tes->tes_end_time);

				// Pastikan tes adalah untuk kelas siswa ini dan sedang dalam rentang jadwal aktif
				if($this->cbt_tesgrup_model->count_by_tes_and_group($tes_id, $user_grup_id)->row()->hasil == 0 || $now_dt < $begin_dt || $now_dt > $end_dt){
					$status['status'] = 2;
					$status['pesan'] = '';
					echo json_encode($status);
					return;
				}
				// Guard server: blokir mulai Esai jika pasangan PG belum selesai (kecuali GURU-REVIEW)
				if($this->is_essay_locked_by_pg($user_id, $user_grup_id, $this->access_tes->get_group(), $query_tes)){
					$status['status'] = 0;
					$status['pesan'] = 'Silahkan selesaikan ujian Pilihan Ganda terlebih dahulu sebelum mengerjakan Soal Esai.';
					echo json_encode($status);
					return;
				}
				// Cek apakah tes sudah pernah dilakukan
				if($this->cbt_tes_user_model->count_by_user_tes($user_id, $tes_id)->row()->hasil==0){
					// Mengecek apakah token di isi sesuai ketentuan tes
					$is_ok = 1;
					if($query_tes->tes_token==1){
						if(empty($token)){
							$is_ok = 0;
						}else{
							// pengecekan token apakah sesuai dengan yang dibuat operator
							$query_token = $this->cbt_tes_token_model->get_by_token_now_limit($token, 1);
							if($query_token->num_rows()>0){
								$query_token = $query_token->row();
								
								// Mengecek token apakah dapat digunakan oleh semua TES
								if($query_token->token_tes_id==0){
									// Jika token dapat digunakan oleh semua TES
									// token_aktif==1 maka berarti token aktif 1 hari
									if($query_token->token_aktif==1){
										$data_tes['tesuser_token'] = $token;
									}else{
										if($this->cbt_tes_token_model->count_by_token_lifetime($token, $query_token->token_aktif)->row()->hasil>0){
											$data_tes['tesuser_token'] = $token;
										}else{
											$is_ok = 0;
										}
									}
								}else{
									// Jika token hanya spesifik untuk salah satu Tes
									// token_aktif==1 maka berarti token aktif 1 hari
									if($query_token->token_tes_id==$tes_id){
										if($query_token->token_aktif==1){
											$data_tes['tesuser_token'] = $token;
										}else{
											if($this->cbt_tes_token_model->count_by_token_lifetime($token, $query_token->token_aktif)->row()->hasil>0){
												$data_tes['tesuser_token'] = $token;
											}else{
												$is_ok = 0;
											}
										}
									}else{
										$is_ok = 0;									
									}
								}
							}else{
								$is_ok = 0;
							}
						}
					}
					if($is_ok==1){
						// Memasukkan token ke session
						$this->session->set_userdata('cbt_tes_token', $token);
							
						// Mengecek apakah test mempunyai data soal
						if($this->cbt_tes_topik_set_model->count_by_kolom('tset_tes_id', $query_tes->tes_id)->row()->hasil>0){
							// Memulai transaction mysql
							$this->db->trans_start();

							// 1. Memasukkan data ke test_user
							$net_mulai = $this->access_tes->record_activity_network($username, 'MULAI_TES', 'Tes ID '.$tes_id);
							$data_tes['tesuser_tes_id'] = $tes_id;
							$data_tes['tesuser_user_id'] = $user_id;
							$data_tes['tesuser_status'] = 1;
							$data_tes['tesuser_creation_time'] = date('Y-m-d H:i:s');

							$tests_users_id = $this->cbt_tes_user_model->save($data_tes);

							// Mengambil data topik yang ada pada tes
							$query_subject_set = $this->cbt_tes_topik_set_model->get_by_kolom('tset_tes_id', $tes_id)->result();
							$i_soal = 0;
							// Mengambil data topik berdasarkan tes
							foreach ($query_subject_set as $subject_set) {
								// Mengambil data soal sesuai jumlah berdasarkan topik, tipe, dan kesulitan
								// Mengecek apakah soal diacak atau tidak
								// Soal yang tidak diacak, diurutkan berdasarkan soal_id
								if($subject_set->tset_acak_soal==1){
									$query_soal = $this->cbt_soal_model->get_by_topik_tipe_kesulitan_select_limit($subject_set->tset_topik_id, $subject_set->tset_tipe, $subject_set->tset_difficulty, 'soal_id,soal_topik_id,soal_tipe,soal_audio', $subject_set->tset_jumlah);
								}else{
									$query_soal = $this->cbt_soal_model->get_by_topik_tipe_kesulitan_select_limit_tanpa_acak($subject_set->tset_topik_id, $subject_set->tset_tipe, $subject_set->tset_difficulty, 'soal_id,soal_topik_id,soal_tipe,soal_audio', $subject_set->tset_jumlah);
								}
								if($query_soal->num_rows()>0){
									$query_soal = $query_soal->result();
									$insert_soal = array();
									foreach ($query_soal as $soal) {
										// Memasukkan data soal ke table tests_logs
										$data_soal['tessoal_tesuser_id'] = $tests_users_id;
										$data_soal['tessoal_user_ip'] = isset($net_mulai['tag']) ? $net_mulai['tag'] : null;
										$data_soal['tessoal_soal_id'] = $soal->soal_id;
										//$data_soal['tessoal_nilai'] = 0;
										$data_soal['tessoal_nilai'] = $query_tes->tes_score_unanswered;
										$data_soal['tessoal_creation_time'] = date('Y-m-d H:i:s');
										$data_soal['tessoal_order'] = ++$i_soal;

										$insert_soal[] = $data_soal;
									}
									// menggunakan batch query langsung untuk mengehemat waktu dan memory
									$this->cbt_tes_soal_model->save_batch($insert_soal);

									// Mengambil data soal pada test_log 
									// PERBAIKAN 2026-11-25: hanya snapshot jawaban untuk soal yang BARU
									// dimasukkan pada tset ini. Sebelumnya semua soal di topik diambil
									// ulang tiap tset, sehingga bila beberapa tset memakai topik yang
									// sama (mis. Mapel Campuran: PG+Esai+Isian), jawaban PG disimpan
									// berulang dan menabrak PRIMARY KEY -> transaksi rollback diam-diam.
									$soal_ids_tset = array();
									foreach ($query_soal as $soal) {
										$soal_ids_tset[] = $soal->soal_id;
									}
									$query_test_log = $this->cbt_tes_soal_model->get_by_testuser_select($tests_users_id, $subject_set->tset_topik_id, 'tessoal_id, soal_id, soal_tipe')->result();
									$insert_jawaban_all = array();
									foreach ($query_test_log as $test_log) {
										if(!in_array($test_log->soal_id, $soal_ids_tset)){
											continue;
										}
										// Jika tipe soal pilihan ganda
										if($test_log->soal_tipe==1){
											// Jika jawaban diacak 
											if($subject_set->tset_acak_jawaban==1){
												// mendapatkan jawaban dari soal yang ada dengan diacak terlebih dahulu
												$query_jawaban = $this->cbt_jawaban_model->get_by_soal_limit($test_log->soal_id, $subject_set->tset_jawaban);
												// Jika jumlah jawaban lebih dari 0
												if($query_jawaban->num_rows()>0){
													$query_jawaban = $query_jawaban->result();
													$i_jawaban = 0;
													foreach ($query_jawaban as $jawaban) {
														// Menyimpan data soal
														$data_jawaban['soaljawaban_jawaban_id'] = $jawaban->jawaban_id;
														$data_jawaban['soaljawaban_order'] = ++$i_jawaban;
														$data_jawaban['soaljawaban_selected'] = 0;
														$data_jawaban['soaljawaban_tessoal_id'] = $test_log->tessoal_id;

														$insert_jawaban_all[] = $data_jawaban;
													}
												}
											}else{
												// Mendapatkan jawaban yang tidak diacak
												$query_jawaban = $this->cbt_jawaban_model->get_by_soal_tanpa_acak($test_log->soal_id);
												// Jika jumlah jawaban lebih dari 0
												if($query_jawaban->num_rows()>0){
													$query_jawaban = $query_jawaban->result();
													$i_jawaban = 0;
													foreach ($query_jawaban as $jawaban) {
														// Menyimpan data soal
														$data_jawaban['soaljawaban_jawaban_id'] = $jawaban->jawaban_id;
														$data_jawaban['soaljawaban_order'] = ++$i_jawaban;
														$data_jawaban['soaljawaban_selected'] = 0;
														$data_jawaban['soaljawaban_tessoal_id'] = $test_log->tessoal_id;

														$insert_jawaban_all[] = $data_jawaban;
													}
												}
											}
										}
									}
									if(!empty($insert_jawaban_all)){
										$this->cbt_tes_soal_jawaban_model->save_batch($insert_jawaban_all);
									}
								}
							}
							// Menutup transaction mysql
							$this->db->trans_complete();
							// PERBAIKAN 2026-11-25: laporkan gagal bila transaksi rollback,
							// jangan klaim berhasil padahal tidak ada data tersimpan.
							if($this->db->trans_status() === FALSE){
								$status['status'] = 0;
								$status['pesan'] = 'Gagal membuat sesi tes, silahkan coba lagi.';
								echo json_encode($status);
								return;
							}


							$status['status'] = 1;
							$status['tes_id'] = $tes_id;
            				$status['pesan'] = 'Pembuatan tes untuk user berhasil';
						}else{
							$status['status'] = 2;
            				$status['pesan'] = '';
						}
					}else{
						$status['status'] = 0;
            			$status['pesan'] = 'Silahkan cek Token yang dimasukkan !';
					}
				}else{
					$status['status'] = 2;
            		$status['pesan'] = '';
				}
			}else{
				$status['status'] = 2;
            	$status['pesan'] = '';
			}
        }else{
            $status['status'] = 0;
            $status['pesan'] = validation_errors();
        }
        
        echo json_encode($status);
    }


	/**
	 * Merubah password user tes
	 */
	function password(){
        $this->load->library('form_validation');
        
		$this->form_validation->set_rules('password-old', 'Password Lama','required|strip_tags');
		$this->form_validation->set_rules('password-new', 'Password Baru','required|strip_tags');
        $this->form_validation->set_rules('password-confirm', 'Confirm Password','required|strip_tags');
        
        if($this->form_validation->run() == TRUE){
			$old = $this->input->post('password-old', TRUE);
			$new = $this->input->post('password-new', TRUE);
			$confirm = $this->input->post('password-confirm', TRUE);
			
			$username = $this->access_tes->get_username();
			
			if($this->cbt_user_model->count_by_username_password($username, $old)>0){
				if($new==$confirm){
					$data['user_password'] = $new;

					$this->cbt_user_model->update('user_name', $username, $data);
					$status['status'] = 1;
					$status['error'] = '';
				}else{
					$status['status'] = 0;
					$status['error'] = 'Kedua password baru tidak sama';
				}
			}else{
				$status['status'] = 0;
				$status['error'] = 'Password Lama tidak Sesuai';
			}
        }else{
            $status['status'] = 0;
            $status['error'] = validation_errors();
        }
        
        echo json_encode($status);
    }

    /**
     * Mendapatkan daftar tes yang dapat diikuti
     */
    function get_datatable(){
		// variable initialization
		$search = "";
		$start = 0;
		$rows = 10;

		$group = $this->access_tes->get_group();
		$query_grup = $this->cbt_user_grup_model->get_by_kolom_limit('grup_nama', $group, 1);
		$grup_id = 0;
		if($query_grup->num_rows()>0){
			$grup_id = $query_grup->row()->grup_id;
		}
		
		$username = $this->access_tes->get_username();
		$query_user = $this->cbt_user_model->get_by_kolom_limit('user_name', $username, 1);
		$user_id = 0;
		if($query_user->num_rows()>0){
			$user_id = $query_user->row()->user_id;
		}

		// get search value (if any)
		if (isset($_GET['sSearch']) && $_GET['sSearch'] != "" ) {
			$search = $_GET['sSearch'];
		}

		// limit
		$start = $this->get_start();
		$rows = $this->get_rows();

		// run query to get user listing
		$query = $this->cbt_tesgrup_model->get_datatable($start, $rows, $grup_id);
		$iFilteredTotal = $query->num_rows();
		
		$iTotal= $this->cbt_tesgrup_model->get_datatable_count($grup_id)->row()->hasil;
	    
		$output = array(
			"sEcho" => intval($_GET['sEcho']),
	        "iTotalRecords" => $iTotal,
	        "iTotalDisplayRecords" => $iTotal,
	        "aaData" => array()
	    );

	    // get result after running query and put it in array
		$i=$start;
		$query = $query->result();
	    foreach ($query as $temp) {			
			$record = array();

			// Cek apakah tes yang terdaftar pada group memiliki soal sesuai topik yang ada
			if($this->cbt_tes_topik_set_model->count_by_kolom('tset_tes_id', $temp->tes_id)->row()->hasil>0){
				$record[] = ++$i;
	            $record[] = $temp->tes_nama;
	            $record[] = $temp->tes_begin_time;
	            $record[] = $temp->tes_end_time;

	            // Cek apakah sudah mengikuti tes tetapi belum selesai
	            if($this->cbt_tes_user_model->count_by_user_tes($user_id, $temp->tes_id)->row()->hasil>0){
	            	// Cek apakah sudah selesai atau belum, jika blum selesai maka tes bisa dilanjutkan
	            	$tanggal = new DateTime();
	            	$query_test_user = $this->cbt_tes_user_model->get_by_user_tes($user_id, $temp->tes_id)->row();
	            	$tanggal_tes = new DateTime($query_test_user->tesuser_creation_time);
	            	$tanggal_tes->modify('+'.$temp->tes_duration_time.' minutes');

	            	if($tanggal<$tanggal_tes AND $query_test_user->tesuser_status!=4){
	            		// nilai kosong karena masih dalam pengerjaan
	            		$record[] = '';
	            		// Jika masih dalam waktu pengerjaan, maka tes dilanjutkan
	            		$record[] = '<a href="'.site_url().'/tes_kerjakan/index/'.$temp->tes_id.'" style="cursor: pointer;" class="btn btn-default btn-xs">Lanjutkan</a>';
	            	}else{
	            		// menampilkan nilai
	            		// Cek apakah tes yang selesai ditampilkan nilainya
		            	if($temp->tes_results_to_users==1){
		            		$record[] = $this->cbt_tes_soal_model->get_nilai($query_test_user->tesuser_id)->row()->hasil;
		            	}else{
		            		$record[] = '';
		            	}

	            		// mengecek apakah detail tes ditampilkan
	            		if($temp->tes_detail_to_users==1){
	            			$record[] = '<a href="'.site_url().'/tes_hasil_detail/index/'.$query_test_user->tesuser_id.'" style="cursor: pointer;" class="btn btn-default btn-xs">Lihat Detail</a>';
	            		}else{
	            			$record[] = '';
	            		}
	            	}
	            }else{
	            	$record[] = '';
	            	$record[] = '<a href="'.site_url().'/'.$this->url.'/konfirmasi_test/'.$temp->tes_id.'" style="cursor: pointer;" class="btn btn-success btn-xs">Kerjakan</a>';
	            }

				$output['aaData'][] = $record;
			}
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
		$sdir = strip_tags($_GET['sSortDir_0']);
		if (isset($sdir)) {
			if ($sdir != "asc" ) {
				$sort_dir = "DESC";
			}
		}

		return $sort_dir;
	}

	private function extract_base_mapel($tes_nama){
		return strtolower(trim((string)preg_replace('/\s*\((pg|pilihan\s*ganda|esai|essay|uraian)\)\s*$/i', '', (string)$tes_nama)));
	}

	private function is_review_group($grup_nama){
		return (strtoupper(trim((string)$grup_nama)) === 'GURU-REVIEW');
	}

	private function classify_tes_meta($tes_id, $tes_nama){
		$query_topik_set = $this->cbt_tes_topik_set_model->get_by_kolom('tset_tes_id', $tes_id);
		if($query_topik_set->num_rows() <= 0){
			return array('has_rows' => false, 'total_soal' => 0, 'category' => 'pg');
		}
		$total_soal = 0;
		$has_pg = false;
		$has_essay = false;
		foreach($query_topik_set->result() as $tset){
			$total_soal += (int)$tset->tset_jumlah;
			if((int)$tset->tset_tipe === 1){
				$has_pg = true;
			}elseif((int)$tset->tset_tipe === 2 || (int)$tset->tset_tipe === 3){
				$has_essay = true;
			}else{
				if(preg_match('/\b(esai|essay|uraian)\b/i', (string)$tes_nama)){
					$has_essay = true;
				}else{
					$has_pg = true;
				}
			}
		}
		if($has_essay && !$has_pg){
			$category = 'essay';
		}elseif($has_essay && $has_pg){
			$category = 'mixed';
		}else{
			$category = 'pg';
		}
		return array('has_rows' => true, 'total_soal' => $total_soal, 'category' => $category);
	}

	private function is_essay_locked_by_pg($user_id, $grup_id, $grup_nama, $tes_row){
		if($this->is_review_group($grup_nama)){
			return false;
		}
		$meta = $this->classify_tes_meta($tes_row->tes_id, $tes_row->tes_nama);
		if(!$meta['has_rows'] || $meta['category'] !== 'essay'){
			return false;
		}
		$base = $this->extract_base_mapel($tes_row->tes_nama);
		if($base === ''){
			return false;
		}
		$query_daftar = $this->cbt_tesgrup_model->get_jadwal_hari_ini($grup_id);
		if($query_daftar->num_rows() <= 0){
			return false;
		}
		$now_dt = new DateTime();
		foreach($query_daftar->result() as $other){
			if((int)$other->tes_id === (int)$tes_row->tes_id){
				continue;
			}
			if($this->extract_base_mapel($other->tes_nama) !== $base){
				continue;
			}
			$other_meta = $this->classify_tes_meta($other->tes_id, $other->tes_nama);
			if(!$other_meta['has_rows'] || $other_meta['category'] !== 'pg'){
				continue;
			}
			if($this->cbt_tes_user_model->count_by_user_tes($user_id, $other->tes_id)->row()->hasil == 0){
				return true;
			}
			$tu = $this->cbt_tes_user_model->get_by_user_tes($user_id, $other->tes_id)->row();
			$tanggal_tes = new DateTime($tu->tesuser_creation_time);
			$tanggal_tes->modify('+'.$other->tes_duration_time.' minutes');
			if($now_dt < $tanggal_tes && (int)$tu->tesuser_status !== 4){
				return true;
			}
		}
		return false;
	}
}