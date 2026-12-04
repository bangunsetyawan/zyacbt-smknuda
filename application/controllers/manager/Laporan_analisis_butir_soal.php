<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_analisis_butir_soal extends Member_Controller {
	private $kode_menu = 'laporan-analisis-butir-soal';
	private $kelompok = 'laporan';
	private $url = 'manager/laporan_analisis_butir_soal';

	function __construct(){
		parent::__construct();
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
		if(empty($ymd)){
			return '-';
		}
		$ts = strtotime($ymd);
		if(!$ts){
			return $ymd;
		}
		$bulan = array(
			1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
			5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
			9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
		);
		$hari = array('Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab');
		$h = $hari[(int)date('w', $ts)];
		$d = date('d', $ts);
		$m = $bulan[(int)date('n', $ts)];
		$y = date('Y', $ts);
		return $h.', '.$d.' '.$m.' '.$y;
	}

	private function _get_pg_tests(){
		$sql = 'SELECT
					t.tes_id,
					t.tes_nama,
					t.tes_begin_time,
					DATE(t.tes_begin_time) AS tgl_tes,
					COUNT(DISTINCT tu.tesuser_id) AS jml_peserta,
					COUNT(DISTINCT u.user_grup_id) AS jml_kelas,
					COUNT(DISTINCT s.soal_id) AS jml_soal_pg
				FROM cbt_tes t
				JOIN cbt_tes_user tu ON tu.tesuser_tes_id = t.tes_id
				JOIN cbt_user u ON u.user_id = tu.tesuser_user_id
				JOIN cbt_tes_soal ts ON ts.tessoal_tesuser_id = tu.tesuser_id
				JOIN cbt_soal s ON s.soal_id = ts.tessoal_soal_id AND s.soal_tipe = 1
				GROUP BY t.tes_id, t.tes_nama, t.tes_begin_time
				ORDER BY t.tes_begin_time DESC, t.tes_nama ASC';
		return $this->db->query($sql)->result();
	}

	private function _get_grup_by_tes($tes_id){
		$sql = 'SELECT
					g.grup_id,
					g.grup_nama,
					COUNT(DISTINCT tu.tesuser_id) AS jml_peserta
				FROM cbt_tes_user tu
				JOIN cbt_user u ON u.user_id = tu.tesuser_user_id
				JOIN cbt_user_grup g ON g.grup_id = u.user_grup_id
				WHERE tu.tesuser_tes_id = ?
				GROUP BY g.grup_id, g.grup_nama
				ORDER BY g.grup_nama ASC';
		return $this->db->query($sql, array((int)$tes_id))->result();
	}

	public function index(){
		$data['kode_menu'] = $this->kode_menu;
		$data['url'] = $this->url;

		$pg_tests = $this->_get_pg_tests();
		$exam_dates = array();
		$select_tes = '<option value="">-- Pilih Tes Pilihan Ganda --</option>';

		foreach($pg_tests as $row){
			$tgl = (string)$row->tgl_tes;
			if(!isset($exam_dates[$tgl])){
				$exam_dates[$tgl] = array(
					'tgl' => $tgl,
					'label' => $this->_format_tanggal_id($tgl),
					'jml_tes' => 0,
					'jml_peserta' => 0
				);
			}
			$exam_dates[$tgl]['jml_tes']++;
			$exam_dates[$tgl]['jml_peserta'] += (int)$row->jml_peserta;

			$label = html_escape($row->tes_nama).' ('.(int)$row->jml_peserta.' peserta • '.(int)$row->jml_soal_pg.' soal PG)';
			$select_tes .= '<option value="'.(int)$row->tes_id.'" data-tgl="'.html_escape($tgl).'" data-peserta="'.(int)$row->jml_peserta.'" data-soal="'.(int)$row->jml_soal_pg.'">'.$label.'</option>';
		}

		$data['select_tes'] = $select_tes;
		$data['exam_dates'] = array_values($exam_dates);
		$data['total_pg_tests'] = count($pg_tests);
		$data['prefill_tes_id'] = (int)$this->input->get('tes_id', true);
		$data['prefill_grup_id'] = (string)$this->input->get('grup_id', true);

		$this->template->display_admin($this->kelompok.'/laporan_analisis_butir_soal_view', 'Analisis Butir Soal', $data);
	}

	public function get_grup_by_tes(){
		if(session_status() === PHP_SESSION_ACTIVE){
			session_write_close();
		}
		$tes_id = (int)$this->input->get_post('tes_id', true);
		$result = array(
			'status' => 0,
			'grup_list' => array(),
			'total_peserta' => 0
		);

		if($tes_id > 0){
			$rows = $this->_get_grup_by_tes($tes_id);
			$total = 0;
			$list = array();
			foreach($rows as $r){
				$jml = (int)$r->jml_peserta;
				$total += $jml;
				$list[] = array(
					'grup_id' => (int)$r->grup_id,
					'grup_nama' => (string)$r->grup_nama,
					'jml_peserta' => $jml
				);
			}
			$result['status'] = 1;
			$result['grup_list'] = $list;
			$result['total_peserta'] = $total;
		}

		header('Content-Type: application/json');
		echo json_encode($result);
	}

	private function _kategori_kesulitan($p){
		if($p <= 30){
			return array('label' => 'Sukar', 'code' => 'sukar', 'badge' => 'danger');
		}
		if($p <= 70){
			return array('label' => 'Sedang', 'code' => 'sedang', 'badge' => 'warning');
		}
		return array('label' => 'Mudah', 'code' => 'mudah', 'badge' => 'success');
	}

	private function _kategori_daya_beda($d){
		if($d >= 0.40){
			return array('label' => 'Baik', 'code' => 'baik', 'badge' => 'success');
		}
		if($d >= 0.20){
			return array('label' => 'Cukup', 'code' => 'cukup', 'badge' => 'info');
		}
		if($d >= 0.00){
			return array('label' => 'Buruk', 'code' => 'buruk', 'badge' => 'warning');
		}
		return array('label' => 'Soal bermasalah', 'code' => 'masalah', 'badge' => 'danger');
	}

	private function _rekomendasi_soal($p, $d, $n_siswa){
		if($n_siswa < 2){
			return array(
				'code' => 'revisi',
				'label' => 'Sampel Terlalu Kecil',
				'badge' => 'warning',
				'alasan' => 'Minimal 2 peserta untuk menghitung daya beda.'
			);
		}
		if($d < 0){
			return array(
				'code' => 'buang',
				'label' => 'Cek Kunci / Dibuang',
				'badge' => 'danger',
				'alasan' => 'Daya beda negatif (kelompok bawah lebih banyak benar). Periksa kunci jawaban atau redaksi soal.'
			);
		}
		if($d >= 0.20){
			if($p > 30 && $p <= 70){
				return array(
					'code' => 'layak',
					'label' => 'Layak / Pertahankan',
					'badge' => 'success',
					'alasan' => 'Tingkat kesulitan ideal (Sedang) dan daya beda baik/cukup.'
				);
			}
			if($d >= 0.40 && $p >= 15 && $p <= 85){
				return array(
					'code' => 'layak',
					'label' => 'Layak / Pertahankan',
					'badge' => 'success',
					'alasan' => 'Daya beda sangat baik dalam membedakan kemampuan siswa.'
				);
			}
			return array(
				'code' => 'layak',
				'label' => 'Layak (Catatan)',
				'badge' => 'info',
				'alasan' => ($p <= 30) ? 'Daya beda cukup/baik namun tergolong Sukar.' : 'Daya beda cukup/baik namun tergolong Mudah.'
			);
		}
		if($p >= 95){
			return array(
				'code' => 'revisi',
				'label' => 'Terlalu Mudah / Revisi',
				'badge' => 'warning',
				'alasan' => 'Hampir semua peserta benar sehingga daya beda mendekati nol.'
			);
		}
		if($p <= 5){
			return array(
				'code' => 'revisi',
				'label' => 'Terlalu Sukar / Cek Kunci',
				'badge' => 'warning',
				'alasan' => 'Hampir semua peserta salah. Cek kunci jawaban atau kesesuaian materi.'
			);
		}
		return array(
			'code' => 'revisi',
			'label' => 'Perlu Revisi',
			'badge' => 'warning',
			'alasan' => 'Daya beda rendah (<0,20). Perbaiki pengecoh atau kejelasan redaksi soal.'
		);
	}

	private function _resolve_media_html($html){
		$html = (string)$html;
		return str_replace('[base_url]', base_url(), $html);
	}

	private function _extract_snippet($html, $max_len = 130){
		$raw = (string)$html;
		$has_img = (stripos($raw, '<img') !== false);
		$text = html_entity_decode(strip_tags($raw), ENT_QUOTES, 'UTF-8');
		$text = trim(preg_replace('/\s+/u', ' ', $text));
		if($text === ''){
			return $has_img ? '[Soal Bergambar]' : '(Teks soal kosong)';
		}
		if(function_exists('mb_strlen') && function_exists('mb_substr')){
			if(mb_strlen($text, 'UTF-8') > $max_len){
				$text = mb_substr($text, 0, $max_len, 'UTF-8').'...';
			}
		}else{
			if(strlen($text) > $max_len){
				$text = substr($text, 0, $max_len).'...';
			}
		}
		if($has_img){
			$text .= ' [Gambar]';
		}
		return $text;
	}

	private function _build_analisis_data($tes_id, $grup_id){
		$tes_id = (int)$tes_id;
		$is_all_grup = ($grup_id === 'semua' || $grup_id === '' || $grup_id === null);

		// Query 1: Peserta tes (bulk)
		$params = array($tes_id);
		$sql_users = 'SELECT
						tu.tesuser_id,
						tu.tesuser_user_id,
						u.user_name,
						u.user_firstname,
						g.grup_id,
						g.grup_nama
					FROM cbt_tes_user tu
					JOIN cbt_user u ON u.user_id = tu.tesuser_user_id
					JOIN cbt_user_grup g ON g.grup_id = u.user_grup_id
					WHERE tu.tesuser_tes_id = ?';
		if(!$is_all_grup){
			$sql_users .= ' AND u.user_grup_id = ?';
			$params[] = (int)$grup_id;
		}
		$sql_users .= ' ORDER BY g.grup_nama ASC, u.user_firstname ASC';
		$users = $this->db->query($sql_users, $params)->result();

		$empty_res = array(
			'soal_ids' => array(),
			'students' => array(),
			'kelas_groups' => array(),
			'is_multi_class' => false,
			'items' => array(),
			'kesulitan' => array(),
			'daya_beda' => array(),
			'ringkasan' => array(
				'jml_siswa' => 0,
				'jml_soal' => 0,
				'jml_kelas' => 0,
				'rata_rata' => 0,
				'tertinggi' => 0,
				'terendah' => 0,
				'std_dev' => 0,
				'k_kelompok' => 0,
				'count_sukar' => 0,
				'count_sedang' => 0,
				'count_mudah' => 0,
				'count_db_baik' => 0,
				'count_db_cukup' => 0,
				'count_db_buruk' => 0,
				'count_db_masalah' => 0,
				'count_layak' => 0,
				'count_revisi' => 0,
				'count_buang' => 0
			)
		);

		if(empty($users)){
			return $empty_res;
		}

		$tesuser_ids = array();
		$student_by_tuid = array();
		$kelas_set = array();
		$no = 1;
		foreach($users as $u){
			$tuid = (int)$u->tesuser_id;
			$tesuser_ids[] = $tuid;
			$gid = (int)$u->grup_id;
			$kelas_set[$gid] = (string)$u->grup_nama;
			$student_by_tuid[$tuid] = array(
				'no' => $no++,
				'tesuser_id' => $tuid,
				'username' => (string)$u->user_name,
				'nama' => stripslashes((string)$u->user_firstname),
				'grup_id' => $gid,
				'grup_nama' => (string)$u->grup_nama,
				'benar_count' => 0,
				'kosong_count' => 0,
				'skor_pg' => 0.0,
				'jawaban_map' => array(),
				'kosong_map' => array()
			);
		}

		// Query 2: Semua jawaban PG (soal_tipe = 1) secara bulk
		$tuid_in = implode(',', $tesuser_ids);
		$sql_ts = 'SELECT
					ts.tessoal_tesuser_id,
					s.soal_id,
					ts.tessoal_nilai,
					ts.tessoal_change_time
				FROM cbt_tes_soal ts
				JOIN cbt_soal s ON s.soal_id = ts.tessoal_soal_id
				WHERE ts.tessoal_tesuser_id IN ('.$tuid_in.')
				  AND s.soal_tipe = 1
				ORDER BY s.soal_id ASC';
		$ts_rows = $this->db->query($sql_ts)->result();

		$soal_id_map = array();
		foreach($ts_rows as $r){
			$tuid = (int)$r->tessoal_tesuser_id;
			$sid = (int)$r->soal_id;
			$soal_id_map[$sid] = $sid;
			if(isset($student_by_tuid[$tuid])){
				$is_benar = ((float)$r->tessoal_nilai > 0) ? 1 : 0;
				$is_kosong = ($r->tessoal_change_time === null || $r->tessoal_change_time === '') ? 1 : 0;
				$student_by_tuid[$tuid]['jawaban_map'][$sid] = $is_benar;
				$student_by_tuid[$tuid]['kosong_map'][$sid] = $is_kosong;
			}
		}

		ksort($soal_id_map, SORT_NUMERIC);
		$soal_ids = array_values($soal_id_map);
		$n_soal = count($soal_ids);

		if($n_soal === 0){
			return $empty_res;
		}

		// Normalisasi jawaban per siswa mengikuti urutan soal_ids (seragam 1..N meski saat tes diacak)
		$students = array();
		$scores = array();
		$kosong_per_soal = array_fill(0, $n_soal, 0);

		foreach($student_by_tuid as $st){
			$row_jawaban = array();
			$benar_cnt = 0;
			$kosong_cnt = 0;
			foreach($soal_ids as $s_idx => $sid){
				$val = isset($st['jawaban_map'][$sid]) ? $st['jawaban_map'][$sid] : 0;
				$kos = isset($st['kosong_map'][$sid]) ? $st['kosong_map'][$sid] : 1;
				$row_jawaban[] = $val;
				$benar_cnt += $val;
				if($kos){
					$kosong_cnt++;
					$kosong_per_soal[$s_idx]++;
				}
			}
			$skor_pg = round(($benar_cnt / $n_soal) * 100, 1);
			$scores[] = $skor_pg;

			$students[] = array(
				'no' => $st['no'],
				'username' => $st['username'],
				'nama' => $st['nama'],
				'grup_id' => $st['grup_id'],
				'grup_nama' => $st['grup_nama'],
				'benar' => $benar_cnt,
				'kosong' => $kosong_cnt,
				'skor_pg' => $skor_pg,
				'jawaban' => $row_jawaban
			);
		}

		$n_siswa = count($students);
		$sid_in = implode(',', $soal_ids);

		// Query 3: Detail teks soal & daftar opsi jawaban (A, B, C, D, E)
		$soal_rows = $this->db->query(
			'SELECT soal_id, soal_detail FROM cbt_soal WHERE soal_id IN ('.$sid_in.') ORDER BY soal_id ASC'
		)->result();
		$soal_detail_map = array();
		foreach($soal_rows as $sr){
			$soal_detail_map[(int)$sr->soal_id] = (string)$sr->soal_detail;
		}

		$opsi_rows = $this->db->query(
			'SELECT jawaban_id, jawaban_soal_id, jawaban_detail, jawaban_benar
			 FROM cbt_jawaban
			 WHERE jawaban_soal_id IN ('.$sid_in.')
			 ORDER BY jawaban_soal_id ASC, jawaban_id ASC'
		)->result();
		$opsi_by_soal = array();
		foreach($opsi_rows as $or){
			$sid = (int)$or->jawaban_soal_id;
			if(!isset($opsi_by_soal[$sid])){
				$opsi_by_soal[$sid] = array();
			}
			$opsi_by_soal[$sid][] = $or;
		}

		// Query 4: Sebaran pilihan pengecoh (bulk GROUP BY)
		$dist_rows = $this->db->query(
			'SELECT
				ts.tessoal_soal_id AS soal_id,
				tsj.soaljawaban_jawaban_id AS jawaban_id,
				COUNT(*) AS jml_pilih
			 FROM cbt_tes_soal ts
			 JOIN cbt_tes_soal_jawaban tsj ON tsj.soaljawaban_tessoal_id = ts.tessoal_id
			 WHERE ts.tessoal_tesuser_id IN ('.$tuid_in.')
			   AND ts.tessoal_soal_id IN ('.$sid_in.')
			   AND tsj.soaljawaban_selected = 1
			 GROUP BY ts.tessoal_soal_id, tsj.soaljawaban_jawaban_id'
		)->result();
		$dist_map = array();
		foreach($dist_rows as $dr){
			$dist_map[(int)$dr->soal_id][(int)$dr->jawaban_id] = (int)$dr->jml_pilih;
		}

		// Urutkan indeks siswa berdasarkan jumlah benar PG DESC untuk kelompok atas/bawah 27%
		$sorted_indices = range(0, $n_siswa - 1);
		usort($sorted_indices, function($a, $b) use ($students){
			if($students[$a]['benar'] === $students[$b]['benar']){
				return $students[$a]['no'] - $students[$b]['no'];
			}
			return ($students[$a]['benar'] < $students[$b]['benar']) ? 1 : -1;
		});

		$k = ($n_siswa >= 2) ? max(1, (int)round($n_siswa * 0.27)) : 0;
		$atas_indices = ($k > 0) ? array_slice($sorted_indices, 0, $k) : array();
		$bawah_indices = ($k > 0) ? array_slice($sorted_indices, -$k) : array();

		$kesulitan = array();
		$daya_beda = array();
		$items = array();
		$letters = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H');

		$ringkasan = $empty_res['ringkasan'];
		$ringkasan['jml_siswa'] = $n_siswa;
		$ringkasan['jml_soal'] = $n_soal;
		$ringkasan['jml_kelas'] = count($kelas_set);
		$ringkasan['k_kelompok'] = $k;
		$mean = array_sum($scores) / $n_siswa;
		$ringkasan['rata_rata'] = round($mean, 1);
		$ringkasan['tertinggi'] = round(max($scores), 1);
		$ringkasan['terendah'] = round(min($scores), 1);
		$variance = 0.0;
		foreach($scores as $sc){
			$variance += pow($sc - $mean, 2);
		}
		$ringkasan['std_dev'] = round(sqrt($variance / $n_siswa), 1);

		for($s = 0; $s < $n_soal; $s++){
			$sid = $soal_ids[$s];
			$benar_total = 0;
			for($i = 0; $i < $n_siswa; $i++){
				$benar_total += $students[$i]['jawaban'][$s];
			}
			$kosong_total = $kosong_per_soal[$s];
			$salah_total = max(0, $n_siswa - $benar_total - $kosong_total);

			$p = round(($benar_total / $n_siswa) * 100, 1);
			$kat_p = $this->_kategori_kesulitan($p);
			if($kat_p['code'] === 'sukar'){ $ringkasan['count_sukar']++; }
			elseif($kat_p['code'] === 'sedang'){ $ringkasan['count_sedang']++; }
			else { $ringkasan['count_mudah']++; }

			$kesulitan[] = array(
				'nilai' => $p,
				'kategori' => $kat_p['label'],
				'code' => $kat_p['code'],
				'badge' => $kat_p['badge'],
				'text' => number_format($p, 1).'% ('.$kat_p['label'].')'
			);

			$benar_atas = 0;
			$benar_bawah = 0;
			if($k > 0){
				foreach($atas_indices as $idx){
					$benar_atas += $students[$idx]['jawaban'][$s];
				}
				foreach($bawah_indices as $idx){
					$benar_bawah += $students[$idx]['jawaban'][$s];
				}
				$d = round(($benar_atas / $k) - ($benar_bawah / $k), 2);
			}else{
				$d = 0.00;
			}
			$kat_d = $this->_kategori_daya_beda($d);
			if($kat_d['code'] === 'baik'){ $ringkasan['count_db_baik']++; }
			elseif($kat_d['code'] === 'cukup'){ $ringkasan['count_db_cukup']++; }
			elseif($kat_d['code'] === 'buruk'){ $ringkasan['count_db_buruk']++; }
			else { $ringkasan['count_db_masalah']++; }

			$daya_beda[] = array(
				'nilai' => $d,
				'kategori' => $kat_d['label'],
				'code' => $kat_d['code'],
				'badge' => $kat_d['badge'],
				'text' => number_format($d, 2).' ('.$kat_d['label'].')'
			);

			$rekom = $this->_rekomendasi_soal($p, $d, $n_siswa);
			if($rekom['code'] === 'layak'){ $ringkasan['count_layak']++; }
			elseif($rekom['code'] === 'buang'){ $ringkasan['count_buang']++; }
			else { $ringkasan['count_revisi']++; }

			// Distraktor / sebaran opsi
			$opsi_list = array();
			$kunci_huruf = '-';
			$pengecoh_aktif = 0;
			$pengecoh_total = 0;
			$dist_text_parts = array();

			if(isset($opsi_by_soal[$sid])){
				foreach($opsi_by_soal[$sid] as $o_idx => $or){
					$huruf = isset($letters[$o_idx]) ? $letters[$o_idx] : (string)($o_idx + 1);
					$jid = (int)$or->jawaban_id;
					$is_kunci = ((int)$or->jawaban_benar === 1);
					$cnt = isset($dist_map[$sid][$jid]) ? $dist_map[$sid][$jid] : 0;
					$pct = round(($cnt / $n_siswa) * 100, 1);

					if($is_kunci){
						$kunci_huruf = $huruf;
					}else{
						$pengecoh_total++;
						if($cnt > 0 && ($pct >= 5.0 || $n_siswa < 20)){
							$pengecoh_aktif++;
						}
					}

					$dist_text_parts[] = $huruf.($is_kunci ? '*' : '').':'.$cnt;
					$opsi_list[] = array(
						'huruf' => $huruf,
						'is_kunci' => $is_kunci,
						'count' => $cnt,
						'pct' => $pct,
						'html' => $this->_resolve_media_html($or->jawaban_detail),
						'snippet' => $this->_extract_snippet($or->jawaban_detail, 90)
					);
				}
			}

			$raw_soal = isset($soal_detail_map[$sid]) ? $soal_detail_map[$sid] : '';
			$items[] = array(
				'no' => $s + 1,
				'soal_id' => $sid,
				'snippet' => $this->_extract_snippet($raw_soal, 130),
				'soal_html' => $this->_resolve_media_html($raw_soal),
				'kunci' => $kunci_huruf,
				'benar' => $benar_total,
				'salah' => $salah_total,
				'kosong' => $kosong_total,
				'benar_atas' => $benar_atas,
				'benar_bawah' => $benar_bawah,
				'p' => $p,
				'p_kat' => $kat_p['label'],
				'p_code' => $kat_p['code'],
				'p_badge' => $kat_p['badge'],
				'd' => $d,
				'd_kat' => $kat_d['label'],
				'd_code' => $kat_d['code'],
				'd_badge' => $kat_d['badge'],
				'rekom_code' => $rekom['code'],
				'rekom_label' => $rekom['label'],
				'rekom_badge' => $rekom['badge'],
				'rekom_alasan' => $rekom['alasan'],
				'pengecoh_aktif' => $pengecoh_aktif,
				'pengecoh_total' => $pengecoh_total,
				'dist_text' => implode(' | ', $dist_text_parts),
				'opsi' => $opsi_list
			);
		}

		// Kelompokkan siswa per kelas (untuk tampilan cetak terpisah per kelas bila gabungan)
		$kelas_groups = array();
		foreach($students as $st){
			$gid = $st['grup_id'];
			if(!isset($kelas_groups[$gid])){
				$kelas_groups[$gid] = array(
					'grup_id' => $gid,
					'grup_nama' => $st['grup_nama'],
					'students' => array(),
					'rata_rata' => 0
				);
			}
			$kelas_groups[$gid]['students'][] = $st;
		}
		foreach($kelas_groups as $gid => $kg){
			$sum_k = 0;
			foreach($kg['students'] as $ks){
				$sum_k += $ks['skor_pg'];
			}
			$kelas_groups[$gid]['rata_rata'] = count($kg['students']) > 0 ? round($sum_k / count($kg['students']), 1) : 0;
		}

		return array(
			'soal_ids' => $soal_ids,
			'students' => $students,
			'kelas_groups' => array_values($kelas_groups),
			'is_multi_class' => (count($kelas_groups) > 1),
			'items' => $items,
			'kesulitan' => $kesulitan,
			'daya_beda' => $daya_beda,
			'ringkasan' => $ringkasan
		);
	}

	private function _resolve_labels($tes_id, $grup_id){
		$tes_row = $this->db->select('tes_id, tes_nama, tes_begin_time')->where('tes_id', (int)$tes_id)->get('cbt_tes')->row();
		$nama_tes = $tes_row ? (string)$tes_row->tes_nama : 'Tes #'.$tes_id;
		$tgl_tes = ($tes_row && !empty($tes_row->tes_begin_time)) ? $this->_format_tanggal_id(substr($tes_row->tes_begin_time, 0, 10)) : '-';

		if($grup_id === 'semua' || $grup_id === '' || $grup_id === null){
			$nama_grup = 'Semua Kelas (Gabungan)';
		}else{
			$grup_row = $this->db->select('grup_nama')->where('grup_id', (int)$grup_id)->get('cbt_user_grup')->row();
			$nama_grup = $grup_row ? (string)$grup_row->grup_nama : 'Grup #'.$grup_id;
		}
		return array(
			'nama_tes' => $nama_tes,
			'tgl_tes' => $tgl_tes,
			'nama_grup' => $nama_grup
		);
	}

	public function preview(){
		if(session_status() === PHP_SESSION_ACTIVE){
			session_write_close();
		}

		$tes_id = (int)$this->input->post('pilih-tes', true);
		$grup_id = (string)$this->input->post('pilih-grup', true);

		if($tes_id <= 0){
			header('Content-Type: application/json');
			echo json_encode(array('status' => 0, 'pesan' => 'Pilih Tes Pilihan Ganda terlebih dahulu.'));
			return;
		}
		if($grup_id === ''){
			$grup_id = 'semua';
		}

		$labels = $this->_resolve_labels($tes_id, $grup_id);
		$analisis = $this->_build_analisis_data($tes_id, $grup_id);

		$status = array(
			'status' => 1,
			'tes_id' => $tes_id,
			'grup_id' => $grup_id,
			'nama_grup' => $labels['nama_grup'],
			'nama_tes' => $labels['nama_tes'],
			'tgl_tes' => $labels['tgl_tes'],
			'is_multi_class' => $analisis['is_multi_class'],
			'jumlah_siswa' => count($analisis['students']),
			'jumlah_soal' => count($analisis['soal_ids']),
			'ringkasan' => $analisis['ringkasan'],
			'items' => $analisis['items'],
			'students' => $analisis['students'],
			'kesulitan' => $analisis['kesulitan'],
			'daya_beda' => $analisis['daya_beda']
		);

		header('Content-Type: application/json');
		echo json_encode($status);
	}

	public function cetak(){
		if(session_status() === PHP_SESSION_ACTIVE){
			session_write_close();
		}

		$tes_id = (int)$this->input->get('tes_id', true);
		$grup_id = (string)$this->input->get('grup_id', true);
		$mode = (string)$this->input->get('mode', true);
		if(!in_array($mode, array('ringkasan', 'matriks', 'lengkap'), true)){
			$mode = 'lengkap';
		}
		if($grup_id === ''){
			$grup_id = 'semua';
		}
		if($tes_id <= 0){
			show_error('Parameter tes_id tidak valid. Silakan pilih tes terlebih dahulu dari halaman Analisis Butir Soal.', 400);
			return;
		}

		$labels = $this->_resolve_labels($tes_id, $grup_id);
		$analisis = $this->_build_analisis_data($tes_id, $grup_id);

		$data = array(
			'url' => $this->url,
			'tes_id' => $tes_id,
			'grup_id' => $grup_id,
			'mode' => $mode,
			'nama_tes' => $labels['nama_tes'],
			'tgl_tes' => $labels['tgl_tes'],
			'nama_grup' => $labels['nama_grup'],
			'dicetak_pada' => $this->_format_tanggal_id(date('Y-m-d')).' • '.date('H:i').' WIB',
			'analisis' => $analisis
		);

		$this->load->view($this->kelompok.'/laporan_analisis_butir_soal_cetak_view', $data);
	}

	private function _badge_rgb($badge){
		$map = array(
			'success' => '00A65A',
			'info'    => '00C0EF',
			'warning' => 'F39C12',
			'danger'  => 'DD4B39'
		);
		return isset($map[$badge]) ? $map[$badge] : '777777';
	}

	private function _apply_excel_badge_style($worksheet, $col, $row, $badge, $font_size = 8){
		$rgb = $this->_badge_rgb($badge);
		$style = $worksheet->getStyleByColumnAndRow($col, $row);
		$style->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB($rgb);
		$style->getFont()->setBold(true)->setSize($font_size)->getColor()->setRGB('FFFFFF');
		$style->getAlignment()
			  ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
			  ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER)
			  ->setWrapText(true);
		$style->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('DDDDDD');
	}

	public function export(){
		if(session_status() === PHP_SESSION_ACTIVE){
			session_write_close();
		}

		$tes_id = (int)$this->input->get_post('pilih-tes', true);
		$grup_id = (string)$this->input->get_post('pilih-grup', true);
		if($tes_id <= 0){
			show_error('Pilih Tes Pilihan Ganda terlebih dahulu sebelum Export Excel.', 400);
			return;
		}
		if($grup_id === ''){
			$grup_id = 'semua';
		}

		$labels = $this->_resolve_labels($tes_id, $grup_id);
		$analisis = $this->_build_analisis_data($tes_id, $grup_id);

		$this->load->library('excel');
		$inputFileName = './public/form/form-data-analisis-butir-soal.xlsx';
		$excel = PHPExcel_IOFactory::load($inputFileName);
		$worksheet = $excel->getSheet(0);
		$worksheet->setTitle('Matriks Jawaban');

		$worksheet->setCellValueByColumnAndRow(2, 3, $labels['nama_grup']);
		$worksheet->setCellValueByColumnAndRow(2, 4, $labels['nama_tes']);

		$n_soal = count($analisis['soal_ids']);
		$is_multi = $analisis['is_multi_class'];

		if(!empty($analisis['students']) && $n_soal > 0){
			// Bersihkan header nomor soal template lama (kolom D..BA = index 3..52) lalu tulis dinamis 1..n_soal + Benar + Nilai (+ Kelas)
			$max_clear = max(52, 3 + $n_soal + 4);
			for($c = 3; $c <= $max_clear; $c++){
				$worksheet->setCellValueByColumnAndRow($c, 7, '');
			}
			for($s = 0; $s < $n_soal; $s++){
				$col_idx = 3 + $s;
				$worksheet->setCellValueByColumnAndRow($col_idx, 7, $s + 1);
				$worksheet->getStyleByColumnAndRow($col_idx, 7)->getFont()->setBold(true);
				$worksheet->getStyleByColumnAndRow($col_idx, 7)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			}
			$col_benar = 3 + $n_soal;
			$col_nilai = $col_benar + 1;
			$col_kelas = $col_nilai + 1;

			$worksheet->setCellValueByColumnAndRow($col_benar, 7, 'Benar');
			$worksheet->setCellValueByColumnAndRow($col_nilai, 7, 'Nilai');
			$worksheet->getStyleByColumnAndRow($col_benar, 7)->getFont()->setBold(true);
			$worksheet->getStyleByColumnAndRow($col_nilai, 7)->getFont()->setBold(true);
			$worksheet->getColumnDimension(PHPExcel_Cell::stringFromColumnIndex($col_benar))->setWidth(8);
			$worksheet->getColumnDimension(PHPExcel_Cell::stringFromColumnIndex($col_nilai))->setWidth(8);
			if($is_multi){
				$worksheet->setCellValueByColumnAndRow($col_kelas, 7, 'Kelas');
				$worksheet->getStyleByColumnAndRow($col_kelas, 7)->getFont()->setBold(true);
				$worksheet->getColumnDimension(PHPExcel_Cell::stringFromColumnIndex($col_kelas))->setWidth(14);
			}

			$row = 8;
			foreach($analisis['students'] as $st){
				$worksheet->setCellValueByColumnAndRow(0, $row, $st['no']);
				$worksheet->setCellValueExplicitByColumnAndRow(1, $row, $st['username'], PHPExcel_Cell_DataType::TYPE_STRING);
				$worksheet->setCellValueByColumnAndRow(2, $row, $st['nama']);

				$kolom = 3;
				foreach($st['jawaban'] as $val){
					$worksheet->setCellValueByColumnAndRow($kolom, $row, (int)$val);
					$cell_style = $worksheet->getStyleByColumnAndRow($kolom, $row);
					$cell_style->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$cell_style->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
							   ->getStartColor()->setRGB($val ? 'EAFAF1' : 'FDF2F2');
					$kolom++;
				}
				$worksheet->setCellValueByColumnAndRow($col_benar, $row, $st['benar']);
				$worksheet->setCellValueByColumnAndRow($col_nilai, $row, $st['skor_pg']);
				$worksheet->getStyleByColumnAndRow($col_benar, $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				$worksheet->getStyleByColumnAndRow($col_nilai, $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				$worksheet->getStyleByColumnAndRow($col_nilai, $row)->getFont()->setBold(true);
				if($is_multi){
					$worksheet->setCellValueByColumnAndRow($col_kelas, $row, $st['grup_nama']);
				}
				$row++;
			}

			// 2 baris ringkasan di bawah matriks: Tingkat Kesulitan dan Daya Beda
			$worksheet->setCellValueByColumnAndRow(2, $row, 'Tingkat Kesulitan (P)');
			$worksheet->getStyleByColumnAndRow(2, $row)->getFont()->setBold(true);
			$worksheet->getStyleByColumnAndRow(2, $row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$worksheet->getRowDimension($row)->setRowHeight(30);
			$kolom = 3;
			foreach($analisis['kesulitan'] as $item){
				$cell_val = number_format($item['nilai'], 1)."%\n".$item['kategori'];
				$worksheet->setCellValueByColumnAndRow($kolom, $row, $cell_val);
				$this->_apply_excel_badge_style($worksheet, $kolom, $row, $item['badge'], 7);
				$kolom++;
			}
			$worksheet->setCellValueByColumnAndRow($col_nilai, $row, $analisis['ringkasan']['rata_rata']);
			$worksheet->getStyleByColumnAndRow($col_nilai, $row)->getFont()->setBold(true);

			$row++;
			$worksheet->setCellValueByColumnAndRow(2, $row, 'Daya Beda (D)');
			$worksheet->getStyleByColumnAndRow(2, $row)->getFont()->setBold(true);
			$worksheet->getStyleByColumnAndRow(2, $row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$worksheet->getRowDimension($row)->setRowHeight(30);
			$kolom = 3;
			foreach($analisis['daya_beda'] as $item){
				$kat_short = ($item['kategori'] === 'Soal bermasalah') ? 'Bermasalah' : $item['kategori'];
				$cell_val = number_format($item['nilai'], 2)."\n".$kat_short;
				$worksheet->setCellValueByColumnAndRow($kolom, $row, $cell_val);
				$this->_apply_excel_badge_style($worksheet, $kolom, $row, $item['badge'], 7);
				$kolom++;
			}

			// Baris legenda di bawah ringkasan
			$row += 2;
			$worksheet->setCellValueByColumnAndRow(2, $row, 'Keterangan Matriks');
			$worksheet->getStyleByColumnAndRow(2, $row)->getFont()->setBold(true);
			$worksheet->mergeCellsByColumnAndRow(3, $row, 8, $row);
			$worksheet->setCellValueByColumnAndRow(3, $row, '1 = Benar, 0 = Salah | Rata-rata Nilai: '.$analisis['ringkasan']['rata_rata']);
			$worksheet->getStyleByColumnAndRow(3, $row)->getFont()->setBold(true);
			$worksheet->getRowDimension($row)->setRowHeight(18);

			$row++;
			$worksheet->setCellValueByColumnAndRow(2, $row, 'Kategori Tingkat Kesulitan');
			$worksheet->getStyleByColumnAndRow(2, $row)->getFont()->setBold(true);
			$worksheet->getRowDimension($row)->setRowHeight(20);
			$leg_kesulitan = array(
				array('0-30% Sukar', 'danger'),
				array('31-70% Sedang', 'warning'),
				array('71-100% Mudah', 'success')
			);
			$c_start = 3;
			foreach($leg_kesulitan as $lk){
				$worksheet->mergeCellsByColumnAndRow($c_start, $row, $c_start + 3, $row);
				$worksheet->setCellValueByColumnAndRow($c_start, $row, $lk[0]);
				for($mc = $c_start; $mc <= $c_start + 3; $mc++){
					$this->_apply_excel_badge_style($worksheet, $mc, $row, $lk[1], 9);
				}
				$c_start += 4;
			}

			$row++;
			$worksheet->setCellValueByColumnAndRow(2, $row, 'Kategori Daya Beda');
			$worksheet->getStyleByColumnAndRow(2, $row)->getFont()->setBold(true);
			$worksheet->getRowDimension($row)->setRowHeight(20);
			$leg_daya_beda = array(
				array('>=0,40 Baik', 'success'),
				array('0,20-0,39 Cukup', 'info'),
				array('0,00-0,19 Buruk', 'warning'),
				array('<0 Soal bermasalah', 'danger')
			);
			$c_start = 3;
			foreach($leg_daya_beda as $ld){
				$worksheet->mergeCellsByColumnAndRow($c_start, $row, $c_start + 3, $row);
				$worksheet->setCellValueByColumnAndRow($c_start, $row, $ld[0]);
				for($mc = $c_start; $mc <= $c_start + 3; $mc++){
					$this->_apply_excel_badge_style($worksheet, $mc, $row, $ld[1], 9);
				}
				$c_start += 4;
			}

			// Sheet 2: Ringkasan Kualitas Per Butir Soal
			$sheet2 = $excel->createSheet(1);
			$sheet2->setTitle('Ringkasan Butir Soal');
			$sheet2->setCellValue('A1', 'RINGKASAN ANALISIS KUALITAS BUTIR SOAL (PILIHAN GANDA)');
			$sheet2->getStyle('A1')->getFont()->setBold(true)->setSize(13);
			$sheet2->setCellValue('A2', 'Nama Tes: '.$labels['nama_tes'].' | Kelas: '.$labels['nama_grup'].' | Peserta: '.$analisis['ringkasan']['jml_siswa'].' | Rata-rata: '.$analisis['ringkasan']['rata_rata']);
			$sheet2->getStyle('A2')->getFont()->setItalic(true)->setSize(10);

			$headers2 = array(
				'No', 'Cuplikan Soal', 'Kunci', 'Benar', 'Salah', 'Kosong',
				'P (%)', 'Tingkat Kesulitan', 'Daya Beda (D)', 'Kategori D',
				'Sebaran Opsi (*=Kunci)', 'Rekomendasi'
			);
			$widths2 = array(6, 48, 8, 8, 8, 9, 9, 16, 13, 17, 30, 24);
			foreach($headers2 as $ci => $h){
				$col_letter = PHPExcel_Cell::stringFromColumnIndex($ci);
				$sheet2->setCellValueByColumnAndRow($ci, 4, $h);
				$sheet2->getColumnDimension($col_letter)->setWidth($widths2[$ci]);
				$st_h = $sheet2->getStyleByColumnAndRow($ci, 4);
				$st_h->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('1F4E78');
				$st_h->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('FFFFFF');
				$st_h->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			}
			$sheet2->getRowDimension(4)->setRowHeight(24);

			$r2 = 5;
			foreach($analisis['items'] as $it){
				$sheet2->setCellValueByColumnAndRow(0, $r2, $it['no']);
				$sheet2->setCellValueByColumnAndRow(1, $r2, $it['snippet']);
				$sheet2->setCellValueByColumnAndRow(2, $r2, $it['kunci']);
				$sheet2->setCellValueByColumnAndRow(3, $r2, $it['benar']);
				$sheet2->setCellValueByColumnAndRow(4, $r2, $it['salah']);
				$sheet2->setCellValueByColumnAndRow(5, $r2, $it['kosong']);
				$sheet2->setCellValueByColumnAndRow(6, $r2, $it['p']);
				$sheet2->setCellValueByColumnAndRow(7, $r2, $it['p_kat']);
				$sheet2->setCellValueByColumnAndRow(8, $r2, $it['d']);
				$sheet2->setCellValueByColumnAndRow(9, $r2, $it['d_kat']);
				$sheet2->setCellValueByColumnAndRow(10, $r2, $it['dist_text']);
				$sheet2->setCellValueByColumnAndRow(11, $r2, $it['rekom_label']);

				$sheet2->getStyle('A'.$r2.':L'.$r2)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('D9E1EC');
				$sheet2->getStyle('A'.$r2.':L'.$r2)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				$sheet2->getStyle('B'.$r2)->getAlignment()->setWrapText(true);
				foreach(array(0, 2, 3, 4, 5, 6, 8) as $cc){
					$sheet2->getStyleByColumnAndRow($cc, $r2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				}
				$this->_apply_excel_badge_style($sheet2, 7, $r2, $it['p_badge'], 8);
				$this->_apply_excel_badge_style($sheet2, 9, $r2, $it['d_badge'], 8);
				$this->_apply_excel_badge_style($sheet2, 11, $r2, $it['rekom_badge'], 8);
				$sheet2->getRowDimension($r2)->setRowHeight(24);
				$r2++;
			}

			$excel->setActiveSheetIndex(0);
		}

		if(ob_get_length()){
			ob_end_clean();
		}
		$safe_tes = trim(preg_replace('/[\\\\\/:\*\?"<>\|]+/', '-', $labels['nama_tes']));
		$safe_grup = trim(preg_replace('/[\\\\\/:\*\?"<>\|]+/', '-', $labels['nama_grup']));
		$filename = 'Analisis Butir Soal - '.$safe_tes.' - '.$safe_grup.'.xlsx';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$objWriter->save('php://output');
	}
}
