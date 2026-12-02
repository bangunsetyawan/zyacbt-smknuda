<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
* ZYA CBT — Halaman Pantau Ruang & Pengawas (Read-Only, Mobile-First)
*/
class Tes_hasil_operator extends Member_Controller {
	private $kode_menu = 'tes-hasil-operator';
	private $kelompok = 'tes';
	private $url = 'manager/tes_hasil_operator';
	
    function __construct(){
		parent:: __construct();
		$this->load->model('users_model');
		$this->load->model('cbt_user_model');
		$this->load->model('cbt_user_grup_model');
		$this->load->model('cbt_tes_model');
		$this->load->model('cbt_tes_user_model');
		$this->load->model('cbt_tes_soal_model');

		parent::cek_akses($this->kode_menu);
	}

    /**
     * Format tanggal+jam singkat Indonesia untuk Pantau Ruang.
     * Contoh: "1 Des 06:48:07". Dipakai agar pengawas tahu tanggal
     * kejadian, bukan hanya jam (1 Des 2026, perintah Beng).
     */
    private function tgl_jam_indo($ts_int){
        $bulan = array(1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des');
        $m = (int)date('n', $ts_int);
        return date('j', $ts_int).' '.$bulan[$m].' '.date('H:i:s', $ts_int);
    }
	
    public function index($page=null, $id=null){
        $data['kode_menu'] = $this->kode_menu;
        $data['url'] = $this->url;

        $is_admin = (strtolower(trim((string)$this->access->get_level())) === 'admin');

        // 1. Daftar Ruang untuk Kartu Ruang (dari cbt_user.user_detail / Keterangan)
        $ruang_list = array();
        $q_ruang = $this->db->select('u.user_detail, COUNT(*) AS jml')
                            ->from('cbt_user u')
                            ->join('cbt_user_grup g', 'g.grup_id = u.user_grup_id', 'left')
                            ->where("UPPER(TRIM(COALESCE(g.grup_nama, ''))) !=", 'PROKTOR')
                            ->where('u.user_detail IS NOT NULL', null, false)
                            ->where("TRIM(u.user_detail) !=", '')
                            ->group_by('u.user_detail')
                            ->get();
        if($q_ruang->num_rows() > 0){
            $raw_rooms = $q_ruang->result();
            usort($raw_rooms, function($a, $b){
                return strnatcasecmp(trim((string)$a->user_detail), trim((string)$b->user_detail));
            });
            foreach($raw_rooms as $r){
                $r_val = trim((string)$r->user_detail);
                if($r_val !== ''){
                    $ruang_list[] = array(
                        'kode'   => $r_val,
                        'label'  => $r_val,
                        'jumlah' => (int)$r->jml
                    );
                }
            }
        }
        $jml_tanpa_ruang = (int)$this->db->from('cbt_user u')
                                         ->join('cbt_user_grup g', 'g.grup_id = u.user_grup_id', 'left')
                                         ->where("UPPER(TRIM(COALESCE(g.grup_nama, ''))) !=", 'PROKTOR')
                                         ->where("(u.user_detail IS NULL OR TRIM(u.user_detail) = '')", null, false)
                                         ->count_all_results();
        if($jml_tanpa_ruang > 0){
            $ruang_list[] = array(
                'kode'   => '__tanpa_ruang__',
                'label'  => 'Belum Diatur Ruang',
                'jumlah' => $jml_tanpa_ruang
            );
        }

        $data['is_admin'] = $is_admin;
        $data['ruang_list'] = $ruang_list;
        
        $this->template->display_admin($this->kelompok.'/tes_hasil_operator_view', 'Pantau Ruang Pengawas', $data);
    }

    /**
     * Endpoint JSON ringan untuk polling auto-refresh tiap 10 detik dari HP Pengawas
     * Read-only: Tanpa skor/nilai dan tanpa aksi proktor.
     */
    public function get_pantau_data(){
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');

        $ruang  = trim((string)$this->input->get('ruang', TRUE));
        $group  = trim((string)$this->input->get('group', TRUE));
        $tes_id = trim((string)$this->input->get('tes', TRUE));
        $filter_warna = trim((string)$this->input->get('warna', TRUE)); // semua | masalah | merah | kuning | hijau | belum
        if($filter_warna === ''){
            // (1 Des 2026, perintah Beng) Default: tampilkan SEMUA siswa saat
            // ruang diklik (merah/kuning otomatis paling atas lewat sort).
            $filter_warna = 'semua';
        }
        $search = trim((string)$this->input->get('q', TRUE));

        // Jika ruang belum dipilih, jangan muat/tampilkan data siswa
        if($ruang === ''){
            echo json_encode(array(
                'status' => 1,
                'empty_room' => true,
                'waktu_server' => date('H:i:s'),
                'summary' => array('total' => 0, 'merah' => 0, 'kuning' => 0, 'hijau' => 0, 'belum' => 0, 'masalah' => 0),
                'items' => array()
            ));
            return;
        }

        $is_admin = (strtolower(trim((string)$this->access->get_level())) === 'admin');
        if($ruang === 'semua_masalah'){
            if(!$is_admin){
                echo json_encode(array(
                    'status' => 1,
                    'empty_room' => true,
                    'waktu_server' => date('H:i:s'),
                    'summary' => array('total' => 0, 'merah' => 0, 'kuning' => 0, 'hijau' => 0, 'belum' => 0, 'masalah' => 0),
                    'items' => array()
                ));
                return;
            }
            // Mode lintas-ruang admin: izinkan filter 'masalah' (Merah+Kuning), 'merah', atau 'kuning' saja
            if(!in_array($filter_warna, array('masalah', 'merah', 'kuning'), true)){
                $filter_warna = 'masalah';
            }
        }

        // Ambil daftar siswa sesuai filter ruang
        $this->db->select('u.user_id, u.user_name, u.user_firstname, u.user_detail, u.user_ip, u.user_login, u.user_login_date, g.grup_nama')
                 ->from('cbt_user u')
                 ->join('cbt_user_grup g', 'g.grup_id = u.user_grup_id', 'left')
                 ->where("UPPER(TRIM(COALESCE(g.grup_nama, ''))) !=", 'PROKTOR');

        if($ruang === '__tanpa_ruang__'){
            $this->db->where("(u.user_detail IS NULL OR TRIM(u.user_detail) = '')", null, false);
        }elseif($ruang !== 'semua' && $ruang !== 'semua_masalah'){
            $this->db->where('u.user_detail', $ruang);
        }
        if($group !== '' && $group !== 'semua' && is_numeric($group)){
            $this->db->where('u.user_grup_id', (int)$group);
        }
        if($search !== ''){
            $s_like = $this->db->escape_like_str($search);
            $this->db->where("(u.user_firstname LIKE '%{$s_like}%' ESCAPE '!' OR u.user_name LIKE '%{$s_like}%' ESCAPE '!' OR u.user_detail LIKE '%{$s_like}%' ESCAPE '!')", null, false);
        }

        $this->db->order_by('u.user_firstname', 'ASC')
                 ->limit(500);
        $users = $this->db->get()->result();

        if(empty($users)){
            echo json_encode(array(
                'status' => 1,
                'waktu_server' => date('H:i:s'),
                'summary' => array('total' => 0, 'merah' => 0, 'kuning' => 0, 'hijau' => 0, 'belum' => 0),
                'items' => array()
            ));
            return;
        }

        $user_ids = array();
        $usernames = array();
        foreach($users as $u){
            $user_ids[] = (int)$u->user_id;
            $usernames[] = (string)$u->user_name;
        }

        $today_date = date('Y-m-d');

        // Ambil sesi ujian HARI INI saja per siswa (beserta progres soal terjawab / total soal & IP soal terakhir)
        $tes_cond = '';
        if($tes_id !== '' && $tes_id !== 'semua' && is_numeric($tes_id)){
            $tes_cond = ' AND tu.tesuser_tes_id = '.(int)$tes_id;
        }

        $ids_csv = implode(',', $user_ids);
        $sql_sesi = "
            SELECT 
                tu.tesuser_id,
                tu.tesuser_user_id,
                tu.tesuser_tes_id,
                tu.tesuser_status,
                tu.tesuser_creation_time,
                tu.tesuser_last_ping,
                tu.tesuser_last_mode,
                t.tes_nama,
                t.tes_duration_time,
                COUNT(ts.tessoal_id) AS total_soal,
                SUM(CASE WHEN ts.tessoal_change_time IS NOT NULL THEN 1 ELSE 0 END) AS terjawab,
                MAX(ts.tessoal_change_time) AS last_answer_time,
                SUBSTRING_INDEX(
                    GROUP_CONCAT(
                        CASE WHEN ts.tessoal_user_ip IS NOT NULL AND ts.tessoal_user_ip != '' THEN ts.tessoal_user_ip ELSE NULL END
                        ORDER BY COALESCE(ts.tessoal_change_time, ts.tessoal_creation_time) DESC, ts.tessoal_id DESC
                        SEPARATOR ';;'
                    ),
                    ';;', 1
                ) AS last_soal_ip,
                SUM(CASE WHEN ts.tessoal_user_ip LIKE 'PUB|%' THEN 1 ELSE 0 END) AS soal_pub_count
            FROM cbt_tes_user tu
            INNER JOIN cbt_tes t ON t.tes_id = tu.tesuser_tes_id
            LEFT JOIN cbt_tes_soal ts ON ts.tessoal_tesuser_id = tu.tesuser_id
            WHERE tu.tesuser_user_id IN ({$ids_csv})
              AND DATE(tu.tesuser_creation_time) = ".$this->db->escape($today_date)." {$tes_cond}
            GROUP BY tu.tesuser_id
            ORDER BY tu.tesuser_id ASC
        ";
        $sesi_rows = $this->db->query($sql_sesi)->result();
        $sesi_by_user = array();
        foreach($sesi_rows as $sr){
            // Simpan sesi paling baru untuk tiap user_id hari ini
            $sesi_by_user[(int)$sr->tesuser_user_id] = $sr;
        }

        // Ambil riwayat pelanggaran / pindah jaringan di user_log HARI INI saja
        $log_by_username = array();
        if(!empty($usernames)){
            $this->db->select('username, log, ts')
                     ->from('user_log')
                     ->where_in('username', $usernames)
                     ->where('DATE(ts)', $today_date)
                     ->order_by('id', 'DESC');
            $q_logs = $this->db->get();
            if($q_logs && $q_logs->num_rows() > 0){
                foreach($q_logs->result() as $lg){
                    $uname = (string)$lg->username;
                    if(!isset($log_by_username[$uname])){
                        $log_by_username[$uname] = array(
                            'count' => 0,
                            'pub_count' => 0,
                            'kembali_count' => 0,
                            'has_pub' => false,
                            'terputus_count' => 0,
                            'terputus_max' => 0,
                            'selesai_ts' => null,
                            'last_log' => $lg->log,
                            'last_ts' => $this->tgl_jam_indo(strtotime($lg->ts)),
                            'last_ts_raw' => $lg->ts
                        );
                    }
                    $log_by_username[$uname]['count']++;
                    if(strpos($lg->log, 'TERPUTUS ') === 0){
                        // Format log heartbeat: TERPUTUS {gap} detik - sinyal hilang ...
                        if(preg_match('/^TERPUTUS (\d+) detik/', (string)$lg->log, $m_putus)){
                            $gap_putus = (int)$m_putus[1];
                            $log_by_username[$uname]['terputus_count']++;
                            if($gap_putus > (int)$log_by_username[$uname]['terputus_max']){
                                $log_by_username[$uname]['terputus_max'] = $gap_putus;
                            }
                        }
                    }elseif(strpos($lg->log, 'KEMBALI KE LAN') === 0){
                        $log_by_username[$uname]['kembali_count']++;
                    }elseif(strpos($lg->log, 'PAKET DATA') !== false || strpos($lg->log, 'PUB|') !== false){
                        $log_by_username[$uname]['has_pub'] = true;
                        $log_by_username[$uname]['pub_count']++;
                    }
                    // Jam tekan tombol Selesai (aksi [SELESAI] di log; log diurut DESC jadi yang pertama = terbaru)
                    if($log_by_username[$uname]['selesai_ts'] === null && preg_match('/\[SELESAI\]/', (string)$lg->log)){
                        $log_by_username[$uname]['selesai_ts'] = $lg->ts;
                    }
                }
            }
        }

        $now_dt = new DateTime();
        $items = array();
        $summary = array('total' => 0, 'merah' => 0, 'kuning' => 0, 'hijau' => 0, 'belum' => 0, 'masalah' => 0, 'terputus' => 0);

        foreach($users as $u){
            $uid = (int)$u->user_id;
            $uname = (string)$u->user_name;
            $sesi = isset($sesi_by_user[$uid]) ? $sesi_by_user[$uid] : null;
            $ulog = isset($log_by_username[$uname]) ? $log_by_username[$uname] : null;

            // (1 Des 2026) IP/jalur tidak lagi dipakai: warna kartu kini dari
            // riwayat putus, dan kartu tidak menampilkan IP. Blok lama dihapus.

            // Status & Durasi Ujian (Tanpa menampilkan Nilai/Skor)
            // Selesai = siswa menekan tombol "tes selesai" (tesuser_status 4).
            $status_ujian = 'Belum Mulai';
            $status_kode = 'belum'; // berjalan | selesai | belum | terputus
            $selesai = false;
            $durasi_menit = null;
            $sisa_mnt = null;
            $tes_nama = '-';
            $progres_teks = 'Belum membuka soal';
            $waktu_mulai = '-';
            $waktu_aktivitas = '-';

            if($sesi){
                $tes_nama = (string)$sesi->tes_nama;
                $terjawab = (int)$sesi->terjawab;
                $total_soal = (int)$sesi->total_soal;
                $waktu_mulai = date('H:i', strtotime($sesi->tesuser_creation_time));
                $waktu_aktivitas = !empty($sesi->last_answer_time)
                    ? $this->tgl_jam_indo(strtotime($sesi->last_answer_time))
                    : $this->tgl_jam_indo(strtotime($sesi->tesuser_creation_time));

                $batas_dt = new DateTime($sesi->tesuser_creation_time);
                $batas_dt->modify('+'.(int)$sesi->tes_duration_time.' minutes');
                $mulai_int = strtotime($sesi->tesuser_creation_time);

                if((int)$sesi->tesuser_status === 4){
                    // Sudah tekan tombol Selesai: durasi = mulai s.d. jam selesai.
                    $status_ujian = 'Selesai';
                    $status_kode = 'selesai';
                    $selesai = true;
                    $akhir_int = $mulai_int;
                    if($ulog && !empty($ulog['selesai_ts'])){
                        $akhir_int = strtotime($ulog['selesai_ts']);
                    }elseif(!empty($sesi->last_answer_time)){
                        $akhir_int = strtotime($sesi->last_answer_time);
                    }
                    $durasi_menit = max(0, (int)floor(($akhir_int - $mulai_int) / 60));
                }elseif((int)$sesi->tesuser_status === 1 && $now_dt < $batas_dt){
                    $diff = $batas_dt->diff($now_dt);
                    $sisa_mnt = ($diff->h * 60) + $diff->i;
                    $status_ujian = 'Berjalan (Sisa '.$sisa_mnt.' mnt)';
                    $status_kode = 'berjalan';
                    $durasi_menit = max(0, (int)floor((time() - $mulai_int) / 60));
                }else{
                    // Waktu habis tanpa tekan Selesai: tampil Selesai (Waktu Habis),
                    // durasi dihitung sampai batas waktu.
                    $status_ujian = 'Selesai (Waktu Habis)';
                    $status_kode = 'selesai';
                    $durasi_menit = max(0, (int)floor((strtotime($batas_dt->format('Y-m-d H:i:s')) - $mulai_int) / 60));
                }
                $progres_teks = 'Terjawab '.$terjawab.' / '.$total_soal.' soal';
            }elseif($ulog){
                $waktu_aktivitas = $ulog['last_ts'];
            }

            // Tentukan Warna Indikator dari RIWAYAT PUTUS (1 Des 2026, keputusan Beng).
            // Warna lama (merah = link publik, kuning = pernah pindah jaringan) DIHAPUS:
            // siswa hanya tahu 10.10.10.10 sehingga tidak pernah merah lewat jalur itu.
            // Putus dihitung HANYA setelah siswa masuk halaman kerja soal (ada sesi hari
            // ini); sebelum mulai (belum login) = ABU-ABU, log kosong.
            // HIJAU: 0x putus. KUNING: putus 1-2x (tiap putus <= 30 dtk).
            // MERAH: satu putus > 30 dtk, ATAU putus >= 3x.
            // ABU-ABU: belum login (tanpa sesi hari ini).
            // Prioritas pengurutan: 1 = MERAH, 2 = KUNING, 3 = HIJAU (Berjalan),
            // 4 = HIJAU (Selesai), 5 = ABU-ABU (Belum Login)
            $putus_count = $ulog ? (int)$ulog['terputus_count'] : 0;
            $putus_max_detik = $ulog ? (int)$ulog['terputus_max'] : 0;
            $terputus = 0;
            $terputus_sejak = '-';
            $ping_umur_detik = null;
            if($sesi && $status_kode === 'berjalan' && !empty($sesi->tesuser_last_ping)){
                $ping_umur_detik = time() - strtotime($sesi->tesuser_last_ping);
                if($ping_umur_detik > 15){
                    $terputus = 1;
                    $terputus_sejak = $this->tgl_jam_indo(strtotime($sesi->tesuser_last_ping));
                    // Putus sedang berjalan (belum ada log TERPUTUS karena belum nyambung lagi)
                    $putus_count += 1;
                    if($ping_umur_detik > $putus_max_detik){
                        $putus_max_detik = $ping_umur_detik;
                    }
                }
            }

            // (1 Des 2026, perintah Beng) Kalau siswa sedang TERPUTUS (tidak ada
            // heartbeat >15 dtk), jangan tampilkan "Berjalan" seolah masih
            // mengerjakan. Status jadi "Terputus" dan durasi dihitung sampai
            // heartbeat terakhir (waktu kerja sebenarnya), bukan sampai sekarang.
            if($terputus && $status_kode === 'berjalan'){
                $status_ujian = 'Terputus' . ($sisa_mnt !== null ? ' (Sisa '.$sisa_mnt.' mnt)' : '');
                $status_kode = 'terputus';
                if(!empty($sesi->tesuser_last_ping)){
                    $durasi_menit = max(0, (int)floor((strtotime($sesi->tesuser_last_ping) - $mulai_int) / 60));
                }
            }

            if(!$sesi){
                // (1 Des 2026, perintah Beng) Belum login = kartu ABU-ABU.
                $warna = 'belum';
                $badge_label = 'BELUM LOGIN';
                $sort_priority = 5;
            }elseif($putus_count >= 3 || $putus_max_detik > 30){
                $warna = 'merah';
                $badge_label = 'PUTUS '.$putus_count.'x';
                $sort_priority = 1;
            }elseif($putus_count >= 1){
                $warna = 'kuning';
                $badge_label = 'PUTUS '.$putus_count.'x';
                $sort_priority = 2;
            }else{
                $warna = 'hijau';
                $badge_label = 'AMAN';
                $sort_priority = ($status_kode === 'berjalan') ? 3 : 4;
            }

            $summary['total']++;
            if(isset($summary[$warna])){
                $summary[$warna]++;
            }
            // (1 Des 2026) 'belum' JANGAN dihitung dua kali: siswa tanpa sesi
            // sudah berwarna 'belum', jadi $summary[$warna]++ di atas sudah
            // menghitungnya tepat sekali. Blok if(status_kode==='belum') lama
            // dihapus karena akan menggandakan angka BELUM LOGIN.
            if($warna === 'merah' || $warna === 'kuning'){
                $summary['masalah']++;
            }
            if($terputus){
                $summary['terputus']++;
            }

            // Default (1 Des 2026, perintah Beng): tampilkan SEMUA siswa saat ruang
            // diklik; merah & kuning otomatis paling atas lewat sort_priority.
            // Jika pengawas sedang mengetik pencarian nama/NISN, tampilkan siswa yang dicari.
            if($filter_warna === 'masalah'){
                if($search === '' && $warna !== 'merah' && $warna !== 'kuning' && !$terputus){
                    continue;
                }
            }elseif($filter_warna === 'belum'){
                // Belum login = warna abu-abu (tanpa sesi); status_kode 'belum' = tanpa sesi.
                if($status_kode !== 'belum'){
                    continue;
                }
            }elseif($filter_warna !== '' && $filter_warna !== 'semua' && $filter_warna !== $warna){
                continue;
            }

            // Tentukan Jam Kejadian Besar & Aksi Terakhir yang Jelas (Login / Mulai Tes / Simpan Jawaban / Selesai / Logout)
            $latest_ts_int = 0;
            $jam_kejadian = '-';
            $aksi_terakhir = 'Belum ada aktivitas tercatat';

            if($sesi){
                $t_mulai_int = strtotime($sesi->tesuser_creation_time);
                if($t_mulai_int > $latest_ts_int){
                    $latest_ts_int = $t_mulai_int;
                    $jam_kejadian = $this->tgl_jam_indo($t_mulai_int);
                    $aksi_terakhir = 'Mulai Tes ('.$tes_nama.')';
                }
                if(!empty($sesi->last_answer_time)){
                    $t_ans_int = strtotime($sesi->last_answer_time);
                    if($t_ans_int >= $latest_ts_int){
                        $latest_ts_int = $t_ans_int;
                        $jam_kejadian = $this->tgl_jam_indo($t_ans_int);
                        $aksi_terakhir = ($status_kode === 'selesai')
                            ? 'Selesai / Kirim Jawaban Terakhir ('.$terjawab.'/'.$total_soal.' soal)'
                            : 'Simpan Jawaban ('.$terjawab.'/'.$total_soal.' soal terjawab)';
                    }
                }
                if((int)$sesi->tesuser_status === 4 && strpos($aksi_terakhir, 'Selesai') === false){
                    $aksi_terakhir .= ' • Status: Selesai Dikerjakan';
                }
            }

            if($ulog && !empty($ulog['last_ts_raw'])){
                $t_log_int = strtotime($ulog['last_ts_raw']);
                if($t_log_int >= $latest_ts_int){
                    $latest_ts_int = $t_log_int;
                    $jam_kejadian = $this->tgl_jam_indo($t_log_int);
                    $log_str = (string)$ulog['last_log'];
                    $aksi_kode = '';
                    if(preg_match('/\[([A-Z_]+)\]/', $log_str, $m_aksi)){
                        $aksi_kode = $m_aksi[1];
                    }
                    if($aksi_kode === 'LOGIN'){
                        $aksi_terakhir = 'Login';
                    }elseif($aksi_kode === 'MULAI_TES'){
                        $aksi_terakhir = 'Mulai Tes';
                    }elseif($aksi_kode === 'JAWAB'){
                        $aksi_terakhir = 'Simpan Jawaban';
                    }elseif($aksi_kode === 'SELESAI'){
                        $aksi_terakhir = 'Klik Selesai Ujian';
                    }elseif($aksi_kode === 'LOGOUT'){
                        $aksi_terakhir = 'Logout';
                    }elseif(strpos($log_str, 'TERPUTUS ') === 0){
                        $aksi_terakhir = 'Sinyal Terputus';
                    }elseif(strpos($log_str, 'KEMBALI KE LAN') === 0){
                        $aksi_terakhir = 'Kembali Terhubung';
                    }else{
                        $aksi_terakhir = 'Aktivitas Terakhir';
                    }
                    if($sesi && $status_kode === 'selesai' && $aksi_kode !== 'SELESAI'){
                        $aksi_terakhir .= ' • Sesi Selesai';
                    }
                }
            }

            // (1 Des 2026) Normalisasi nama ruang: user_detail di DB sudah
            // "Ruang 1", jadi jangan tambah awalan "Ruang " lagi di view.
            $ruang_teks = trim((string)$u->user_detail);
            if($ruang_teks === ''){
                $ruang_teks = '-';
            }elseif(stripos($ruang_teks, 'ruang') !== 0){
                $ruang_teks = 'Ruang '.$ruang_teks;
            }

            $items[] = array(
                'user_id'         => $uid,
                'username'        => $uname,
                'nama'            => stripslashes((string)$u->user_firstname),
                'kelas'           => !empty($u->grup_nama) ? (string)$u->grup_nama : '-',
                'ruang'           => $ruang_teks,
                'warna'           => $warna,
                'badge_label'     => $badge_label,
                'status_ujian'    => $status_ujian,
                'status_kode'     => $status_kode,
                'selesai'         => $selesai ? 1 : 0,
                'tes_nama'        => $tes_nama,
                'durasi_menit'    => $durasi_menit,
                'putus_count'     => $putus_count,
                'putus_max_detik' => $putus_max_detik,
                'waktu_mulai'     => $waktu_mulai,
                'waktu_aktivitas' => $waktu_aktivitas,
                'jam_kejadian'    => $jam_kejadian,
                'aksi_terakhir'   => $aksi_terakhir,
                'sort_priority'   => $sort_priority,
                'terputus'        => $terputus,
                'terputus_sejak'  => $terputus_sejak,
                'ping_umur_detik' => $ping_umur_detik
            );
        }

        // Urutkan: Merah (1) -> Kuning (2) -> Hijau Berjalan (3) -> Hijau Selesai (4) -> Abu-abu Belum Login (5), lalu Abjad Nama
        usort($items, function($a, $b){
            if($a['sort_priority'] !== $b['sort_priority']){
                return $a['sort_priority'] - $b['sort_priority'];
            }
            return strcasecmp($a['nama'], $b['nama']);
        });

        echo json_encode(array(
            'status'       => 1,
            'waktu_server' => date('H:i:s'),
            'summary'      => $summary,
            'items'        => $items
        ));
    }
}
