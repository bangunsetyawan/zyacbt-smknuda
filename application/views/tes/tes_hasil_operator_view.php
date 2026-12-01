<!-- Content Header (Page header) -->
<section class="content-header">
	<h1>
		<i class="fa fa-shield"></i> Pantau Ruang Pengawas
		<small>Pemantauan jaringan &amp; progres peserta ujian secara real-time (Read-Only)</small>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?php echo site_url(); ?>/manager"><i class="fa fa-dashboard"></i> Home</a></li>
		<li class="active">Pantau Ruang Pengawas</li>
	</ol>
</section>

<style type="text/css">
    .btn-segarkan-besar {
        font-size: 15px;
        font-weight: 700;
        padding: 10px 16px;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.12);
    }

    /* Grid Kartu Ruang 1-Tap (Mobile-First, selalu tampil agar pindah ruang 1x ketuk) */
    .ruang-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
    }
    @media (min-width: 768px) {
        .ruang-grid {
            grid-template-columns: repeat(5, 1fr);
        }
    }
    .ruang-card-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 9px 6px;
        background: #f8fafc;
        border: 2px solid #cbd5e1;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.12s ease;
        min-height: 52px;
        user-select: none;
    }
    .ruang-card-btn:active, .ruang-card-btn:hover {
        border-color: #16a34a;
        background: #f0fdf4;
    }
    .ruang-card-btn.is-active {
        background: #16a34a;
        border-color: #15803d;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(22, 163, 74, 0.35);
    }
    .ruang-card-title {
        font-size: 13.5px;
        font-weight: 800;
        line-height: 1.2;
    }
    .ruang-card-count {
        font-size: 11px;
        font-weight: 600;
        opacity: 0.85;
        margin-top: 2px;
    }
    .ruang-card-btn.is-admin-all {
        grid-column: 1 / -1;
        flex-direction: row;
        gap: 8px;
        min-height: 42px;
        padding: 8px 12px;
        background: #fef2f2;
        border-color: #fca5a5;
        color: #991b1b;
    }
    .ruang-card-btn.is-admin-all.is-active {
        background: #16a34a;
        border-color: #15803d;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(22, 163, 74, 0.35);
    }

    .pengawas-summary-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .pengawas-stat-card {
        flex: 1 1 calc(25% - 8px);
        min-width: 130px;
        background: #fff;
        border-radius: 6px;
        padding: 10px 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        border-left: 5px solid #ccc;
        cursor: pointer;
        transition: transform 0.1s ease, box-shadow 0.1s ease;
    }
    .pengawas-stat-card:hover, .pengawas-stat-card.active-filter {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }
    .pengawas-stat-card.stat-merah { border-left-color: #dc2626; background: #fef2f2; }
    .pengawas-stat-card.stat-kuning { border-left-color: #d97706; background: #fffbeb; }
    .pengawas-stat-card.stat-hijau { border-left-color: #16a34a; background: #f0fdf4; }
    .pengawas-stat-card.stat-belum { border-left-color: #6b7280; background: #f9fafb; }
    .pengawas-stat-num {
        font-size: 22px;
        font-weight: 800;
        line-height: 1.1;
    }
    .pengawas-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #374151;
        margin-top: 2px;
    }

    .siswa-card {
        background: #ffffff;
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 10px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        border-left: 6px solid #9ca3af;
        transition: background-color 0.2s ease;
    }
    .siswa-card.warna-merah {
        border-left-color: #dc2626;
        background: #fef2f2;
        border-top: 1px solid #fecaca;
        border-right: 1px solid #fecaca;
        border-bottom: 1px solid #fecaca;
    }
    .siswa-card.warna-kuning {
        border-left-color: #d97706;
        background: #fffbeb;
        border-top: 1px solid #fde68a;
        border-right: 1px solid #fde68a;
        border-bottom: 1px solid #fde68a;
    }
    .siswa-card.warna-hijau {
        border-left-color: #16a34a;
        background: #ffffff;
        border-top: 1px solid #bbf7d0;
        border-right: 1px solid #bbf7d0;
        border-bottom: 1px solid #bbf7d0;
    }
    .siswa-card.warna-belum {
        border-left-color: #9ca3af;
        background: #f9fafb;
    }
    .siswa-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        flex-wrap: wrap;
    }
    .siswa-nama {
        font-size: 15.5px;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }
    .siswa-identitas {
        font-size: 12.5px;
        color: #4b5563;
        margin-top: 2px;
    }
    .badge-net {
        display: inline-block;
        padding: 4px 9px;
        font-size: 11.5px;
        font-weight: 700;
        border-radius: 4px;
        color: #fff;
        white-space: nowrap;
    }
    .badge-net.net-merah { background-color: #dc2626; }
    .badge-net.net-kuning { background-color: #d97706; }
    .badge-net.net-hijau { background-color: #16a34a; }
    .badge-net.net-belum { background-color: #6b7280; }
    .badge-anomali {
        display: inline-block;
        margin-top: 4px;
        padding: 3px 8px;
        font-size: 11.5px;
        font-weight: 700;
        border-radius: 4px;
        background-color: #1f2937;
        color: #fff;
        white-space: nowrap;
    }

    /* Kotak Sorotan Jam Kejadian & Aksi Terakhir Besar (Bagian D #1) */
    .siswa-waktu-highlight {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px 12px;
        margin-top: 10px;
        padding: 8px 12px;
        border-radius: 6px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
    }
    .siswa-card.warna-merah .siswa-waktu-highlight {
        background: #fff5f5;
        border-color: #fca5a5;
    }
    .siswa-card.warna-kuning .siswa-waktu-highlight {
        background: #fffdf0;
        border-color: #fcd34d;
    }
    .waktu-jam-besar {
        font-size: 19px;
        font-weight: 800;
        letter-spacing: 0.3px;
        color: #111827;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .siswa-card.warna-merah .waktu-jam-besar { color: #b91c1c; }
    .siswa-card.warna-kuning .waktu-jam-besar { color: #b45309; }
    .waktu-aksi-label {
        font-size: 13.5px;
        font-weight: 600;
        color: #1f2937;
    }

    .siswa-meta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 16px;
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px dashed rgba(0,0,0,0.12);
        font-size: 12.5px;
        color: #1f2937;
    }
    .siswa-log-alert {
        margin-top: 8px;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        background: rgba(220, 38, 38, 0.1);
        color: #991b1b;
    }
    .siswa-card.warna-kuning .siswa-log-alert {
        background: rgba(217, 119, 6, 0.14);
        color: #92400e;
    }
    @media (max-width: 576px) {
        .pengawas-stat-card {
            flex: 1 1 calc(50% - 8px);
        }
        .siswa-nama {
            font-size: 15px;
        }
        .waktu-jam-besar {
            font-size: 18px;
        }
    }
</style>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-success" style="margin-bottom: 12px;">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-map-marker"></i> Pilih Ruang Ujian (1-Tap)</h3>
                    <div class="box-tools pull-right">
                        <span id="indikator-live" class="label label-default" style="font-size:11.5px; padding:4px 8px;">
                            <i class="fa fa-circle-o"></i> Pilih Ruang (<span id="jam-update">-</span>)
                        </span>
                    </div>
                </div>
                <div class="box-body">
                    <!-- Grid Kartu Ruang (Selalu Tampil — Ketuk 1x langsung memantau/pindah ruang) -->
                    <div id="wadah-grid-ruang" class="ruang-grid" style="margin-bottom: 10px;">
                        <?php if(!empty($is_admin)): ?>
                        <button type="button" class="ruang-card-btn is-admin-all" data-ruang="semua_masalah" onclick="pilih_ruang(this)">
                            <span class="ruang-card-title"><i class="fa fa-globe"></i> Semua Ruang (Khusus Merah &amp; Kuning)</span>
                        </button>
                        <?php endif; ?>
                        <?php if(!empty($ruang_list)): foreach($ruang_list as $rl): ?>
                        <button type="button" class="ruang-card-btn" data-ruang="<?php echo html_escape($rl['kode']); ?>" onclick="pilih_ruang(this)">
                            <span class="ruang-card-title"><?php echo html_escape($rl['label']); ?></span>
                            <span class="ruang-card-count"><?php echo (int)$rl['jumlah']; ?> siswa</span>
                        </button>
                        <?php endforeach; else: ?>
                        <div class="text-muted" style="grid-column: 1 / -1; padding:8px 0;">Belum ada daftar ruang terisi di data peserta.</div>
                        <?php endif; ?>
                    </div>

                    <!-- Tombol Segarkan Besar & Jelas (Muncul setelah ruang dipilih) -->
                    <div class="row" id="wadah-tombol-segarkan" style="display:none;">
                        <div class="col-xs-12">
                            <button type="button" id="btn-refresh-manual" class="btn btn-success btn-block btn-segarkan-besar">
                                <i class="fa fa-refresh" id="ikon-segarkan"></i> <span id="teks-segarkan">Segarkan Data Sekarang</span>
                            </button>
                        </div>
                    </div>

                    <input type="hidden" id="filter-ruang" value="">
                    <input type="hidden" id="filter-warna" value="semua">
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan 4 Kartu Warna (Tersembunyi sebelum pilih ruang; klik kartu = filter warna, klik lagi = kembali tampil semua) -->
    <div id="wadah-ringkasan" style="display:none;">
        <div class="pengawas-summary-grid">
            <div class="pengawas-stat-card stat-merah" onclick="set_filter_warna('merah')" id="card-stat-merah" title="Klik untuk menampilkan siswa yang putus >30 detik atau putus 3x+">
                <div class="pengawas-stat-num text-danger" id="jml-merah">0</div>
                <div class="pengawas-stat-label"><i class="fa fa-warning text-danger"></i> MERAH (Putus &gt;30 dtk / 3x+)</div>
            </div>
            <div class="pengawas-stat-card stat-kuning" onclick="set_filter_warna('kuning')" id="card-stat-kuning" title="Klik untuk menampilkan siswa yang putus 1-2x (tiap putus di bawah 30 detik)">
                <div class="pengawas-stat-num text-yellow" id="jml-kuning">0</div>
                <div class="pengawas-stat-label"><i class="fa fa-exchange text-yellow"></i> KUNING (Putus 1-2x)</div>
            </div>
            <div class="pengawas-stat-card stat-hijau" onclick="set_filter_warna('hijau')" id="card-stat-hijau" title="Angka siswa aman, sinyal tidak pernah putus (klik bila ingin melihat daftar)">
                <div class="pengawas-stat-num text-success" id="jml-hijau">0</div>
                <div class="pengawas-stat-label"><i class="fa fa-check-circle text-success"></i> HIJAU (Aman)</div>
            </div>
            <div class="pengawas-stat-card stat-belum" onclick="set_filter_warna('belum')" id="card-stat-belum" title="Angka siswa yang belum login di ruang ini">
                <div class="pengawas-stat-num text-muted" id="jml-belum">0</div>
                <div class="pengawas-stat-label"><i class="fa fa-clock-o text-muted"></i> BELUM LOGIN (<span id="jml-total">0</span> Total)</div>
            </div>
        </div>
        <div id="bar-mode-pantau" style="margin-bottom:10px; font-size:12.5px; color:#374151; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px;">
            <span id="teks-mode-pantau"><i class="fa fa-eye text-success"></i> Menampilkan <b>Semua Siswa</b> (merah &amp; kuning paling atas).</span>
            <button type="button" id="btn-reset-mode" class="btn btn-xs btn-default" onclick="set_filter_warna('semua')" style="display:none;">
                <i class="fa fa-undo"></i> Tampilkan Semua Siswa
            </button>
        </div>
    </div>

    <!-- Daftar Kartu Siswa (Kosong sebelum pilih ruang) -->
    <div class="row">
        <div class="col-xs-12">
            <div id="wadah-daftar-siswa"></div>
        </div>
    </div>
</section>

<script type="text/javascript">
    var timerPantau = null;
    var sedangMemuat = false;
    var retryAwalDone = false;

    function esc_html(str){
        if(str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Format lama putus: detik kalau < 60 dtk, menit kalau >= 60 dtk (1 Des 2026).
    function format_lama_putus(detik){
        detik = parseInt(detik, 10) || 0;
        if(detik < 60) return detik + ' detik';
        return Math.floor(detik / 60) + ' mnt';
    }

    function pilih_ruang(btnEl){
        var $btn = $(btnEl);
        var ruang = $btn.data('ruang') || '';

        $('.ruang-card-btn').removeClass('is-active');
        $btn.addClass('is-active');

        $('#filter-ruang').val(ruang);
        $('#wadah-tombol-segarkan').show();

        retryAwalDone = false;
        // (1 Des 2026, perintah Beng) Saat ruang diklik, tampilkan SEMUA siswa.
        $('#filter-warna').val('semua');
        update_mode_banner();
        muat_data_pantau(true);
    }

    function update_mode_banner(){
        var aktif = $('#filter-warna').val();
        $('.pengawas-stat-card').removeClass('active-filter');
        if(aktif === 'semua'){
            $('#teks-mode-pantau').html('<i class="fa fa-eye text-success"></i> Menampilkan <b>Semua Siswa</b> (merah &amp; kuning paling atas, abu-abu paling bawah).');
            $('#btn-reset-mode').hide();
        }else if(aktif === 'masalah'){
            $('#teks-mode-pantau').html('<i class="fa fa-eye text-danger"></i> Menampilkan <b>Kuning &amp; Merah saja</b> (Hijau &amp; Belum Login ditampilkan sebagai angka ringkasan).');
            $('#btn-reset-mode').hide();
        }else if(aktif === 'merah'){
            $('#card-stat-merah').addClass('active-filter');
            $('#teks-mode-pantau').html('<i class="fa fa-filter text-danger"></i> Filter aktif: <b>MERAH saja</b> (putus &gt;30 detik / 3x+).');
            $('#btn-reset-mode').show();
        }else if(aktif === 'kuning'){
            $('#card-stat-kuning').addClass('active-filter');
            $('#teks-mode-pantau').html('<i class="fa fa-filter text-yellow"></i> Filter aktif: <b>KUNING saja</b> (putus 1-2x).');
            $('#btn-reset-mode').show();
        }else if(aktif === 'hijau'){
            $('#card-stat-hijau').addClass('active-filter');
            $('#teks-mode-pantau').html('<i class="fa fa-filter text-success"></i> Filter aktif: <b>HIJAU saja</b> (aman, tidak pernah putus).');
            $('#btn-reset-mode').show();
        }else if(aktif === 'belum'){
            $('#card-stat-belum').addClass('active-filter');
            $('#teks-mode-pantau').html('<i class="fa fa-filter text-muted"></i> Filter aktif: <b>BELUM LOGIN saja</b>.');
            $('#btn-reset-mode').show();
        }
    }

    function set_filter_warna(warna){
        var ruang = $('#filter-ruang').val();
        if(ruang === ''){
            return;
        }
        // (1 Des 2026) Mode lintas-ruang admin: hanya Merah & Kuning. 'semua'
        // di mode ini artinya 'masalah' (semua yang bermasalah).
        if(ruang === 'semua_masalah' && warna === 'semua'){
            warna = 'masalah';
        }
        if(ruang === 'semua_masalah' && (warna === 'hijau' || warna === 'belum')){
            if(typeof notify_info === 'function'){
                notify_info('Mode "Semua Ruang" hanya menampilkan kartu Merah & Kuning agar ringan. Ketuk Ganti Ruang untuk melihat Hijau/Belum per ruang.');
            }
            return;
        }
        // Klik kartu filter yang sedang aktif = kembali ke tampilan default
        // (semua siswa per ruang; 'masalah' di mode lintas-ruang).
        var cur = $('#filter-warna').val();
        var kembali = (ruang === 'semua_masalah') ? 'masalah' : 'semua';
        if(cur === warna && warna !== kembali){
            $('#filter-warna').val(kembali);
        }else{
            $('#filter-warna').val(warna);
        }
        update_mode_banner();
        muat_data_pantau(true);
    }

    function set_tombol_loading(isLoading){
        if(isLoading){
            $('#ikon-segarkan').addClass('fa-spin');
            $('#teks-segarkan').text('Menyegarkan Data...');
        }else{
            $('#ikon-segarkan').removeClass('fa-spin');
            $('#teks-segarkan').text('Segarkan Data Sekarang');
        }
    }

    function reset_tampilan_kosong(){
        $('#wadah-ringkasan').hide();
        $('#wadah-tombol-segarkan').hide();
        $('#wadah-daftar-siswa').html('');
        $('#indikator-live')
            .removeClass('label-success')
            .addClass('label-default')
            .html('<i class="fa fa-circle-o"></i> Pilih Ruang (<span id="jam-update">-</span>)');
    }

    function muat_data_pantau(isManual){
        var ruang = $('#filter-ruang').val();
        if(!ruang || ruang === ''){
            reset_tampilan_kosong();
            return;
        }
        if(sedangMemuat) return;
        sedangMemuat = true;
        if(isManual){
            set_tombol_loading(true);
        }

        $.ajax({
            url: "<?php echo site_url().'/'.$url; ?>/get_pantau_data",
            type: "GET",
            dataType: "json",
            cache: false,
            timeout: 8000,
            data: {
                ruang: ruang,
                warna: $('#filter-warna').val(),
                _t:    new Date().getTime()
            },
            success: function(res){
                sedangMemuat = false;
                set_tombol_loading(false);
                if(typeof res === 'string'){
                    try { res = $.parseJSON(res); } catch(e) { res = null; }
                }
                if(!res || res.status != 1) return;

                if(res.empty_room){
                    reset_tampilan_kosong();
                    return;
                }

                $('#wadah-ringkasan').show();
                $('#indikator-live')
                    .removeClass('label-default')
                    .addClass('label-success')
                    .html('<i class="fa fa-circle"></i> Live 10d (<span id="jam-update">' + esc_html(res.waktu_server || '-') + '</span>)');

                $('#jml-merah').text(res.summary.merah || 0);
                $('#jml-kuning').text(res.summary.kuning || 0);
                $('#jml-hijau').text(res.summary.hijau || 0);
                $('#jml-belum').text(res.summary.belum || 0);
                $('#jml-total').text(res.summary.total || 0);

                var items = res.items || [];
                var modeWarna = $('#filter-warna').val();

                if(items.length === 0){
                    if(modeWarna === 'semua'){
                        $('#wadah-daftar-siswa').html(
                            '<div class="box box-solid"><div class="box-body text-center text-muted" style="padding:20px;">' +
                            '<i class="fa fa-info-circle"></i> Tidak ada peserta di ruang ini.' +
                            '</div></div>'
                        );
                    }else if(modeWarna === 'masalah'){
                        $('#wadah-daftar-siswa').html(
                            '<div class="callout callout-success" style="margin-bottom:0;">' +
                            '<i class="fa fa-check-circle"></i> <b>Ruang Aman (0 Merah, 0 Kuning):</b> Tidak ada siswa yang sinyalnya putus di ruang ini. ' +
                            'Tercatat <b>' + (res.summary.hijau || 0) + ' siswa aman</b> dan <b>' + (res.summary.belum || 0) + ' belum mulai</b>.' +
                            '</div>'
                        );
                    }else{
                        $('#wadah-daftar-siswa').html(
                            '<div class="box box-solid"><div class="box-body text-center text-muted" style="padding:20px;">' +
                            '<i class="fa fa-info-circle"></i> Tidak ada peserta dengan status <b>' + esc_html(modeWarna.toUpperCase()) + '</b> di ruang ini.' +
                            '</div></div>'
                        );
                    }
                    return;
                }

                // Kartu siswa SIMPEL (1 Des 2026): hanya warna, tes, selesai/belum,
                // dan waktu (durasi + jam terakhir). Tanpa IP/jalur/progres/log.
                var html = '';
                for(var i = 0; i < items.length; i++){
                    var it = items[i];
                    var badgeClass = 'net-hijau';
                    var badgeIcon = 'fa-check-circle';
                    if(it.warna === 'merah'){
                        badgeClass = 'net-merah';
                        badgeIcon = 'fa-exclamation-triangle';
                    }else if(it.warna === 'kuning'){
                        badgeClass = 'net-kuning';
                        badgeIcon = 'fa-exchange';
                    }else if(it.status_kode === 'belum'){
                        badgeClass = 'net-belum';
                        badgeIcon = 'fa-clock-o';
                    }

                    var statusBadge = '<span class="label label-default">' + esc_html(it.status_ujian) + '</span>';
                    if(it.status_kode === 'berjalan'){
                        statusBadge = '<span class="label label-warning"><i class="fa fa-clock-o"></i> ' + esc_html(it.status_ujian) + '</span>';
                    }else if(it.status_kode === 'terputus'){
                        statusBadge = '<span class="label label-danger"><i class="fa fa-unlink"></i> ' + esc_html(it.status_ujian) + '</span>';
                    }else if(it.status_kode === 'selesai'){
                        statusBadge = '<span class="label label-success"><i class="fa fa-check"></i> ' + esc_html(it.status_ujian) + '</span>';
                    }

                    var durasiTeks = (it.durasi_menit === null || it.durasi_menit === undefined)
                        ? '-'
                        : it.durasi_menit + ' mnt';
                    var jamTerakhir = esc_html(it.jam_kejadian || it.waktu_aktivitas || '-');

                    html += '<div class="siswa-card warna-' + esc_html(it.warna) + '">'
                        + '<div class="siswa-card-header">'
                            + '<div>'
                                + '<div class="siswa-nama">' + (i + 1) + '. ' + esc_html(it.nama) + '</div>'
                                + '<div class="siswa-identitas">'
                                    + esc_html(it.username)
                                    + ' &bull; ' + esc_html(it.kelas)
                                    + ' &bull; ' + esc_html(it.ruang)
                                + '</div>'
                            + '</div>'
                            + '<div style="text-align:right;">'
                                + '<span class="badge-net ' + badgeClass + '"><i class="fa ' + badgeIcon + '"></i> ' + esc_html(it.badge_label) + '</span>'
                                + (it.terputus == 1 ? '<br><span class="badge-net" style="background-color:#ea580c;"><i class="fa fa-unlink"></i> TERPUTUS sejak ' + esc_html(it.terputus_sejak || '-') + '</span>' : '')
                            + '</div>'
                        + '</div>';

                    html += '<div class="siswa-meta-row">'
                            + '<div><i class="fa fa-book text-muted"></i> <b>Tes:</b> ' + esc_html(it.tes_nama) + '</div>'
                        + '</div>';

                    html += '<div class="siswa-meta-row">'
                            + '<div>' + statusBadge + '</div>'
                            + '<div><i class="fa fa-hourglass-half text-muted"></i> <b>Durasi:</b> ' + durasiTeks + '</div>'
                            + '<div><i class="fa fa-clock-o text-muted"></i> <b>Terakhir:</b> ' + jamTerakhir + ' WIB</div>'
                        + '</div>';

                    if(it.putus_count > 0){
                        html += '<div class="siswa-log-alert"><i class="fa fa-unlink"></i> Putus ' + esc_html(it.putus_count) + 'x, terlama ' + format_lama_putus(it.putus_max_detik) + '.</div>';
                    }

                    html += '</div>';
                }

                $('#wadah-daftar-siswa').html(html);
            },
            error: function(){
                sedangMemuat = false;
                set_tombol_loading(false);
                if(!retryAwalDone && $('#filter-ruang').val() !== ''){
                    retryAwalDone = true;
                    setTimeout(function(){
                        muat_data_pantau(false);
                    }, 1200);
                }
            }
        });
    }

    $(function(){
        update_mode_banner();
        reset_tampilan_kosong();

        $('#btn-refresh-manual').click(function(){
            muat_data_pantau(true);
        });

        // Auto-refresh tiap 10 detik HANYA bila ruang sudah dipilih
        timerPantau = setInterval(function(){
            if($('#filter-ruang').val() !== ''){
                muat_data_pantau(false);
            }
        }, 10000);
    });
</script>
