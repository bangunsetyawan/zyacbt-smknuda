<style type="text/css">
    .ht-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 14px;
    }
    @media (max-width: 991px) {
        .ht-stat-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 480px) {
        .ht-stat-grid { grid-template-columns: 1fr; }
    }
    .ht-stat-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #64748b;
        border-radius: 6px;
        padding: 10px 14px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    }
    .ht-stat-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.08);
    }
    .ht-stat-card.is-active {
        background: #f8fafc;
        box-shadow: 0 0 0 2px #3c8dbc;
    }
    .ht-stat-card.card-berjalan { border-left-color: #f39c12; }
    .ht-stat-card.card-selesai  { border-left-color: #00a65a; }
    .ht-stat-card.card-all      { border-left-color: #3c8dbc; }
    .ht-stat-card.card-belum    { border-left-color: #dd4b39; }
    .ht-stat-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.3px;
    }
    .ht-stat-num {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
        margin-top: 2px;
    }
    .ht-stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    #table-hasil thead th.sorting,
    #table-hasil thead th.sorting_asc,
    #table-hasil thead th.sorting_desc {
        cursor: pointer;
    }
</style>

<!-- Content Header (Page header) -->
<section class="content-header">
	<h1>
		Hasil Tes
		<small>Pantau status pengerjaan, durasi, hasil tes, kunci/buka sesi, dan tambah waktu tes</small>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?php echo site_url(); ?>/"><i class="fa fa-dashboard"></i> Home</a></li>
		<li class="active">Hasil Tes</li>
	</ol>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <div class="box-title"><i class="fa fa-filter"></i> Filter Hasil &amp; Pemantauan Tes</div>
                </div><!-- /.box-header -->
                <div class="box-body form-horizontal">
                    <?php if(!empty($daftar_hari)){ ?>
                    <div class="col-sm-12" style="margin-bottom:12px; padding-bottom:10px; border-bottom:1px solid #f4f4f4;">
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="col-sm-2 col-md-1 control-label" style="text-align:left; padding-top:6px;">Hari Ujian</label>
                            <div class="col-sm-10 col-md-11">
                                <div id="filter-hari-group" style="display:flex; flex-wrap:wrap; gap:6px;">
                                    <button type="button" class="btn btn-sm btn-hari-filter <?php echo ($default_hari==='semua') ? 'btn-primary active' : 'btn-default'; ?>" data-hari="semua">
                                        <i class="fa fa-calendar"></i> Semua Hari
                                    </button>
                                    <?php foreach($daftar_hari as $h){ ?>
                                    <button type="button" class="btn btn-sm btn-hari-filter <?php echo ($default_hari===$h['tgl']) ? 'btn-primary active' : 'btn-default'; ?>" data-hari="<?php echo htmlspecialchars($h['tgl'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <i class="fa fa-calendar-check-o"></i> <?php echo htmlspecialchars($h['label'], ENT_QUOTES, 'UTF-8'); ?>
                                        <span class="badge" style="margin-left:4px; background:rgba(0,0,0,0.18);"><?php echo (int)$h['jml_tes']; ?> tes</span>
                                        <?php if(!empty($h['jml_berjalan']) && (int)$h['jml_berjalan'] > 0){ ?>
                                            <span class="badge bg-yellow" style="margin-left:3px;"><?php echo (int)$h['jml_berjalan']; ?> berjalan</span>
                                        <?php } ?>
                                    </button>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                    <div class="col-sm-6">
						<div class="form-group">
                            <label class="col-sm-3 control-label">Tes / Mapel</label>
                            <div class="col-sm-9">
                                <input type="hidden" name="check" id="check" value="0">
                                <select name="pilih-tes" id="pilih-tes" class="form-control input-sm" style="width:100%;">
                                    <?php if(!empty($select_tes)){ echo $select_tes; } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Group / Kelas</label>
                            <div class="col-sm-9">
                                <select name="pilih-group" id="pilih-group" class="form-control input-sm" style="width:100%;">
                                    <?php if(!empty($select_group)){ echo $select_group; } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Waktu Tes</label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <i class="fa fa-clock-o"></i>
                                    </div>
                                    <input type="text" name="pilih-rentang-waktu" id="pilih-rentang-waktu" class="form-control input-sm" value="<?php if(!empty($rentang_waktu)){ echo $rentang_waktu; } ?>" readonly />
                                </div>
								<span class="help-block" id="info-waktu" style="margin-bottom:0;">Rentang waktu peserta saat memulai Tes</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
						<div class="form-group">
                            <label class="col-sm-4 control-label">Status Peserta</label>
                            <div class="col-sm-8">
                                <select name="pilih-status" id="pilih-status" class="form-control input-sm">
                                    <option value="mengerjakan">Semua Mengerjakan (Berjalan + Selesai)</option>
                                    <option value="berjalan">Sedang Berjalan / Belum Selesai</option>
                                    <option value="selesai">Sudah Selesai</option>
									<option value="tidak">Belum Memulai / Belum Login</option>
                                </select>
                            </div>
                        </div>
						<div class="form-group">
                            <label class="col-sm-4 control-label">Keterangan Peserta</label>
                            <div class="col-sm-8">
                                <input type="text" name="pilih-keterangan" id="pilih-keterangan" placeholder="Ruang / Keterangan Peserta Tes" class="form-control input-sm" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Urutkan</label>
                            <div class="col-sm-8">
                                <select name="pilih-urutkan" id="pilih-urutkan" class="form-control input-sm">
                                    <option value="status_belum" selected>Belum Selesai Dulu (Berjalan &rarr; Selesai)</option>
                                    <option value="status_selesai">Selesai Dulu (Selesai &rarr; Berjalan)</option>
                                    <option value="tertinggi">Nilai Tertinggi</option>  
                                    <option value="terendah">Nilai Terendah</option>
                                    <option value="waktu">Waktu Mulai Terbaru</option>
                                    <option value="kelas">Kelas &rarr; Nama User</option>
                                    <option value="nama">Nama User (A&ndash;Z)</option>
                                    <option value="tes">Nama Tes</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <span class="text-muted" style="font-size:12px; line-height:30px;">
                        <i class="fa fa-info-circle"></i> Pilih <b>Tes / Mapel</b> lalu klik <b>Tampilkan</b>. Anda juga dapat mengklik <b>Kartu Status</b> atau <b>Header Kolom Tabel</b> untuk menyaring &amp; mengurutkan cepat.
                    </span>
                    <button type="button" id="btn-pilih" class="btn btn-primary pull-right" style="font-weight:700; min-width:120px;">
                        <i class="fa fa-eye"></i> Tampilkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Placeholder Awal (Sebelum memilih tes) -->
    <div id="ht-empty-placeholder" class="box box-default" style="text-align:center; padding:34px 20px; color:#64748b;">
        <i class="fa fa-list-alt" style="font-size:36px; color:#cbd5e1; margin-bottom:8px;"></i>
        <h4 style="margin:6px 0; color:#334155; font-weight:700;">Pilih Tes / Mapel untuk Memantau Hasil</h4>
        <p style="margin:0; font-size:13px;">Silakan pilih <b>Hari Ujian</b> dan salah satu <b>Tes / Mapel</b> (atau <b>Semua Tes</b>) di atas, lalu klik <b>Tampilkan</b>.</p>
    </div>

    <!-- Area Statistik Cepat + Tabel Hasil -->
    <div id="ht-content-area" style="display:none;">
        <!-- 4 Kartu Status Cepat (Klik 1x untuk langsung filter status) -->
        <div class="ht-stat-grid">
            <div class="ht-stat-card card-berjalan" id="card-st-berjalan" onclick="pilihStatusCepat('berjalan')" title="Klik untuk melihat khusus siswa yang masih mengerjakan / belum selesai">
                <div>
                    <div class="ht-stat-label">Belum Selesai / Berjalan</div>
                    <div class="ht-stat-num" id="stat-berjalan">0</div>
                </div>
                <div class="ht-stat-icon" style="background:#fef3c7; color:#d97706;">
                    <i class="fa fa-clock-o"></i>
                </div>
            </div>
            <div class="ht-stat-card card-selesai" id="card-st-selesai" onclick="pilihStatusCepat('selesai')" title="Klik untuk melihat siswa yang sudah selesai">
                <div>
                    <div class="ht-stat-label">Sudah Selesai</div>
                    <div class="ht-stat-num" id="stat-selesai">0</div>
                </div>
                <div class="ht-stat-icon" style="background:#d1fae5; color:#059669;">
                    <i class="fa fa-check-circle"></i>
                </div>
            </div>
            <div class="ht-stat-card card-all is-active" id="card-st-mengerjakan" onclick="pilihStatusCepat('mengerjakan')" title="Klik untuk melihat semua peserta yang sudah memulai tes">
                <div>
                    <div class="ht-stat-label">Semua Mengerjakan</div>
                    <div class="ht-stat-num" id="stat-mengerjakan">0</div>
                </div>
                <div class="ht-stat-icon" style="background:#dbeafe; color:#1d4ed8;">
                    <i class="fa fa-users"></i>
                </div>
            </div>
            <div class="ht-stat-card card-belum" id="card-st-tidak" onclick="pilihStatusCepat('tidak')" title="Klik untuk melihat siswa yang belum login / belum memulai tes">
                <div>
                    <div class="ht-stat-label">Belum Memulai</div>
                    <div class="ht-stat-num" id="stat-belum-mulai">0</div>
                </div>
                <div class="ht-stat-icon" style="background:#fee2e2; color:#b91c1c;">
                    <i class="fa fa-user-times"></i>
                </div>
            </div>
        </div>

        <div class="row">
            <?php echo form_open($url.'/edit_tes','id="form-edit"'); ?>
            <div class="col-xs-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <div class="box-title"><i class="fa fa-table"></i> Daftar Hasil Tes <small id="label-filter-aktif" class="text-muted" style="margin-left:6px;"></small></div>
                        <div class="box-tools pull-right">
                            <button type="button" id="btn-refresh-hasil" class="btn btn-default btn-xs" onclick="tampilkanHasil(false)" title="Muat ulang data tabel tanpa reload halaman"><i class="fa fa-refresh"></i> Refresh Tabel</button>
                            <button type="button" class="btn btn-success btn-xs" onclick="export_excel()" style="margin-left:4px;"><i class="fa fa-file-excel-o"></i> Export ke Excel</button>
                        </div>
                    </div><!-- /.box-header -->

                    <div class="box-body">
                        <input type="hidden" name="edit-pilihan" id="edit-pilihan">
                        <table id="table-hasil" class="table table-bordered table-hover" style="width:100%;">
                            <thead>
                                <tr>
                                    <th class="all">No.</th>
                                    <th>Waktu Mulai</th>
                                    <th>Waktu</th>
                                    <th>Nama Tes</th>
                                    <th>Group</th>
                                    <th class="all">Nama User</th>
                                    <th>Poin</th>
                                    <th>Status</th>
                                    <th class="all"></th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>                        
                    </div>
                    <div class="box-footer">
                        <button type="button" id="btn-edit-pilih" title="Pilih Hasil Tes" class="btn btn-default pull-right"><i class="fa fa-check-square-o"></i> Pilih Semua</button>
                        <button type="button" id="btn-edit-waktu" class="btn btn-success" title="Tambah durasi waktu ujian peserta terpilih"><i class="fa fa-clock-o"></i> Tambah Waktu</button>
                        <button type="button" id="btn-edit-buka-tes" class="btn btn-info" title="Buka kembali tes yang sudah terkunci/selesai"><i class="fa fa-unlock"></i> Buka Tes</button>
                        <button type="button" id="btn-edit-hentikan" class="btn btn-warning" title="Hentikan &amp; kunci tes peserta terpilih"><i class="fa fa-stop"></i> Hentikan</button>
                        <button type="button" id="btn-edit-hapus" title="Hapus Hasil Tes (Permanen)" class="btn btn-danger" style="margin-left:20px;"><i class="fa fa-trash"></i> Hapus</button>
                    </div>
                </div>
            </div>

            <div class="modal" id="modal-waktu" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal">&times;</button>
                            <div id="trx-judul">Tambah Waktu</div>
                        </div>
                        <div class="modal-body">
                            <div class="row-fluid">
                                <div class="box-body">
                                    <div id="form-pesan-waktu"></div>
                                    <div class="form-group">
                                        <label>Jumlah Waktu</label>
                                        <input type="text" class="form-control" id="waktu-menit" name="waktu-menit" value="10">
                                        <p class="help-block">Waktu dalam satuan MENIT</p>
                                    </div>
                                    <p class="">Menambah Waktu Tes melalui Penambahan "Waktu Mulai" pada user tes yang sudah dicentang sebelumnya.</p>
                                    <p class="">Waktu Mulai pengerjaan Tes hasil penambahan tidak boleh melebihi waktu saat ini.</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="btn-edit-waktu-simpan" class="btn btn-primary">Simpan</button>
                            <a href="#" class="btn btn-default" data-dismiss="modal">Batal</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal" id="modal-konfirmasi-aksi" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="konfirmasiModal" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal">&times;</button>
                            <div id="konfirmasi-aksi-judul" style="font-weight:bold;">Konfirmasi Aksi</div>
                        </div>
                        <div class="modal-body">
                            <div class="box-body">
                                <div id="konfirmasi-aksi-pesan" style="font-size:14px; line-height:1.6;"></div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="btn-konfirmasi-aksi-ya" class="btn btn-danger"><i class="fa fa-check"></i> Ya, Lanjutkan</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        </div>
                    </div>
                </div>
            </div>

            </form>
        </div>
    </div>
</section><!-- /.content -->

<script lang="javascript">
    var TES_LIST_DATA = <?php echo !empty($tes_list_json) ? $tes_list_json : '[]'; ?>;
    var RENTANG_SEMUA = "<?php echo !empty($rentang_semua) ? htmlspecialchars($rentang_semua, ENT_QUOTES, 'UTF-8') : ''; ?>";
    var DEFAULT_GROUP_OPTIONS_HTML = $('#pilih-group').html();
    var summaryXhr = null;
    var summarySeq = 0;
    var isHasilTableInit = false;
    var useColumnSort = 0;
    var lastTesForGroup = '';

    function detail_tes(tesuser_id){
        window.open("<?php echo site_url().'/manager/tes_hasil_detail'; ?>/index/"+tesuser_id);
    }

    function export_excel(){
        var tes = $('#pilih-tes').val();
        if(!tes){
            notify_error('Silakan pilih Tes / Mapel terlebih dahulu.');
            return;
        }
        var group = $('#pilih-group').val();
        var waktu = $('#pilih-rentang-waktu').val();
        var urutkan = $('#pilih-urutkan').val();
		var status = $('#pilih-status').val();
		var keterangan = $('#pilih-keterangan').val();

        window.open("<?php echo site_url().'/'.$url; ?>/export/"+tes+"/"+group+"/"+waktu+"/"+urutkan+"/"+status+"/"+keterangan, "_self");
    }

    function syncActiveStatusCards(){
        var st = $('#pilih-status').val();
        $('.ht-stat-card').removeClass('is-active');
        if(st === 'berjalan') $('#card-st-berjalan').addClass('is-active');
        else if(st === 'selesai') $('#card-st-selesai').addClass('is-active');
        else if(st === 'tidak') $('#card-st-tidak').addClass('is-active');
        else $('#card-st-mengerjakan').addClass('is-active');

        if(st === 'tidak'){
            $('#info-waktu').html('Rentang waktu Tes dilaksanakan sesuai di Daftar Tes');
        }else{
            $('#info-waktu').html('Rentang waktu peserta saat memulai Tes');
        }
    }

    function pilihStatusCepat(statusVal){
        if(!$('#pilih-tes').val()) return;
        $('#pilih-status').val(statusVal);
        useColumnSort = 0;
        tampilkanHasil(false);
    }

    function rebuild_tes_dropdown(hari, keepSelectedId){
        var $sel = $('#pilih-tes');
        var prevVal = (typeof keepSelectedId !== 'undefined' && keepSelectedId !== null) ? String(keepSelectedId) : '';
        $sel.empty();
        $sel.append($('<option>', { value: '', text: '-- Pilih Tes / Mapel --' }));
        $sel.append($('<option>', { value: 'semua', text: 'Semua Tes (Hari Dipilih)' }));

        var grouped = {};
        var groupOrder = [];
        var foundPrev = (prevVal === '' || prevVal === 'semua');

        for(var i = 0; i < TES_LIST_DATA.length; i++){
            var item = TES_LIST_DATA[i];
            if(hari !== 'semua' && item.tgl !== hari){
                continue;
            }
            if(!grouped[item.tgl_label]){
                grouped[item.tgl_label] = [];
                groupOrder.push(item.tgl_label);
            }
            grouped[item.tgl_label].push(item);
            if(String(item.id) === prevVal){
                foundPrev = true;
            }
        }

        for(var g = 0; g < groupOrder.length; g++){
            var lbl = groupOrder[g];
            var $og = $('<optgroup>', { label: lbl });
            var items = grouped[lbl];
            for(var j = 0; j < items.length; j++){
                var it = items[j];
                var tagJln = (it.berjalan && it.berjalan > 0) ? (' • ' + it.berjalan + ' berjalan') : '';
                $og.append($('<option>', {
                    value: it.id,
                    text: it.nama + ' (' + it.jml + ' peserta' + tagJln + ')'
                }));
            }
            $sel.append($og);
        }

        $sel.val(foundPrev ? prevVal : '').trigger('change.select2');
    }

    function rebuildGroupDropdown(grupList, resetVal){
        var $g = $('#pilih-group');
        var prev = resetVal ? 'semua' : $g.val();
        var opts = '<option value="semua">Semua Group / Kelas</option>';
        if(grupList && grupList.length > 0){
            for(var i = 0; i < grupList.length; i++){
                var gi = grupList[i];
                opts += '<option value="' + gi.grup_id + '">' + $('<div>').text(gi.grup_nama).html() + ' (' + gi.jml_siswa + ' siswa)</option>';
            }
            $g.html(opts);
        }else{
            $g.html(DEFAULT_GROUP_OPTIONS_HTML);
        }
        if(prev && $g.find('option[value="' + prev + '"]').length > 0){
            $g.val(prev);
        }else{
            $g.val('semua');
        }
        if($.fn.select2){
            $g.trigger('change.select2');
        }
    }

    function loadHasilSummary(rebuildGroup, resetGroupVal, onDone){
        var tes = $('#pilih-tes').val();
        var group = resetGroupVal ? 'semua' : $('#pilih-group').val();
        var waktu = $('#pilih-rentang-waktu').val();
        var keterangan = $('#pilih-keterangan').val();

        if(!tes){
            if(typeof onDone === 'function') onDone();
            return;
        }

        if(summaryXhr && summaryXhr.readyState !== 4){
            summaryXhr.abort();
        }
        var mySeq = ++summarySeq;

        summaryXhr = $.getJSON("<?php echo site_url().'/'.$url; ?>/get_summary", {
            tes: tes,
            group: group,
            waktu: waktu,
            keterangan: keterangan
        })
        .done(function(res){
            if(mySeq !== summarySeq) return;
            if(!res || res.status != 1) return;
            $('#stat-berjalan').text(res.berjalan || 0);
            $('#stat-selesai').text(res.selesai || 0);
            $('#stat-mengerjakan').text(res.mengerjakan || 0);
            $('#stat-belum-mulai').text(res.belum_mulai || 0);

            if(rebuildGroup || lastTesForGroup !== tes){
                var changed = (lastTesForGroup !== tes);
                lastTesForGroup = tes;
                rebuildGroupDropdown(res.grup_list || [], resetGroupVal || changed);
            }
        })
        .always(function(){
            if(mySeq === summarySeq && typeof onDone === 'function'){
                onDone();
            }
        });
    }

    function initOrReloadHasilTable(){
        if(!isHasilTableInit){
            $('#table-hasil').DataTable({
                "paging": true,
                "iDisplayLength": 50,
                "bProcessing": true,
                "bServerSide": true,
                "searching": true,
                "aaSorting": [],
                "oLanguage": {
                    "sProcessing": "Memuat data hasil tes...",
                    "sSearch": "Cari (Siswa / Mapel / Kelas):",
                    "sEmptyTable": "Tidak ada data peserta untuk filter yang dipilih."
                },
                "aoColumns": [
                    {"bSearchable": false, "bSortable": false, "sWidth":"28px"},
                    {"bSearchable": false, "bSortable": true},
                    {"bSearchable": false, "bSortable": true},
                    {"bSearchable": false, "bSortable": true},
                    {"bSearchable": false, "bSortable": true},
                    {"bSearchable": false, "bSortable": true},
                    {"bSearchable": false, "bSortable": true, "sWidth":"60px"},
                    {"bSearchable": false, "bSortable": true, "sWidth":"165px"},
                    {"bSearchable": false, "bSortable": false, "sWidth":"24px"}
                ],
                "sAjaxSource": "<?php echo site_url().'/'.$url; ?>/get_datatable/",
                "autoWidth": false,
                "responsive": true,
                "aLengthMenu": [[10, 25, 50, 100, 200, 500], [10, 25, 50, 100, 200, 500]],
                "fnServerParams": function ( aoData ) {
                    aoData.push( { "name": "tes", "value": $('#pilih-tes').val()} );
                    aoData.push( { "name": "group", "value": $('#pilih-group').val()} );
                    aoData.push( { "name": "waktu", "value": $('#pilih-rentang-waktu').val()} );
                    aoData.push( { "name": "urutkan", "value": $('#pilih-urutkan').val()} );
                    aoData.push( { "name": "status", "value": $('#pilih-status').val()} );
                    aoData.push( { "name": "keterangan", "value": $('#pilih-keterangan').val()} );
                    aoData.push( { "name": "use_col_sort", "value": useColumnSort } );
                }
            });

            // Aktifkan sort kolom saat header tabel diklik user
            $('#table-hasil thead').on('click', 'th', function(){
                if($(this).hasClass('sorting') || $(this).hasClass('sorting_asc') || $(this).hasClass('sorting_desc')){
                    useColumnSort = 1;
                }
            });

            isHasilTableInit = true;
        }else{
            $('#table-hasil').dataTable().fnReloadAjax();
        }
    }

    function tampilkanHasil(resetColSort){
        var tes = $('#pilih-tes').val();
        if(!tes){
            notify_error('Silakan pilih Tes / Mapel (atau Semua Tes) terlebih dahulu.');
            return;
        }
        if(resetColSort){
            useColumnSort = 0;
        }
        syncActiveStatusCards();
        $('#check').val('0');
        $('#ht-empty-placeholder').hide();
        $('#ht-content-area').show();

        var namaTesTxt = $('#pilih-tes option:selected').text();
        $('#label-filter-aktif').text('— ' + namaTesTxt);

        var $btn = $('#btn-pilih');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memuat...');

        var needRebuildGroup = (lastTesForGroup !== tes);
        loadHasilSummary(needRebuildGroup, false, function(){
            initOrReloadHasilTable();
            $btn.prop('disabled', false).html('<i class="fa fa-eye"></i> Tampilkan');
        });
    }

    function refresh_table(){
        if($('#pilih-tes').val()){
            tampilkanHasil(false);
        }
    }

    $(function(){
        if($.fn.select2){
            $('#pilih-tes').select2({ width: '100%', placeholder: '-- Pilih Tes / Mapel --' });
            $('#pilih-group').select2({ width: '100%', placeholder: 'Semua Group / Kelas' });
        }

        $('#pilih-rentang-waktu').daterangepicker({timePicker: true, timePickerIncrement: 10, format: 'YYYY-MM-DD H:mm'});

        $('#pilih-rentang-waktu').on('apply.daterangepicker', function(){
            $('.btn-hari-filter').removeClass('btn-primary active').addClass('btn-default');
        });

        $('.btn-hari-filter').click(function(){
            var hari = $(this).data('hari');
            $('.btn-hari-filter').removeClass('btn-primary active').addClass('btn-default');
            $(this).removeClass('btn-default').addClass('btn-primary active');

            if(hari === 'semua'){
                if(RENTANG_SEMUA){
                    $('#pilih-rentang-waktu').val(RENTANG_SEMUA);
                }
            }else{
                $('#pilih-rentang-waktu').val(hari + ' 00:00 - ' + hari + ' 23:59');
            }
            rebuild_tes_dropdown(hari, '');
            lastTesForGroup = '';
            rebuildGroupDropdown([], true);
            $('#ht-content-area').hide();
            $('#ht-empty-placeholder').show();
        });

        // Saat memilih Tes / Mapel: sesuaikan dropdown Group/Kelas (tanpa memantul)
        $('#pilih-tes').on('change', function(){
            var tes = $(this).val();
            lastTesForGroup = '';
            if(!tes){
                rebuildGroupDropdown([], true);
                $('#ht-content-area').hide();
                $('#ht-empty-placeholder').show();
                return;
            }
            // Jika 1 tes spesifik dipilih dan tgl tes tsb diketahui, pastikan rentang waktu mencakup hari tes itu
            for(var i = 0; i < TES_LIST_DATA.length; i++){
                if(String(TES_LIST_DATA[i].id) === String(tes) && TES_LIST_DATA[i].tgl){
                    $('#pilih-rentang-waktu').val(TES_LIST_DATA[i].tgl + ' 00:00 - ' + TES_LIST_DATA[i].tgl + ' 23:59');
                    break;
                }
            }
            loadHasilSummary(true, true);
        });

		$("#pilih-status").change(function(){
            syncActiveStatusCards();
        });

        $('#pilih-urutkan').change(function(){
            useColumnSort = 0;
        });

        $('#pilih-keterangan').keypress(function(e){
            if(e.which == 13){
                e.preventDefault();
                tampilkanHasil(true);
            }
        });
		
        $('#btn-pilih').click(function(){
            tampilkanHasil(true);
        });

        function count_checked_peserta(){
            return $('#table-hasil tbody input[type="checkbox"]:checked').length;
        }

        function buka_modal_konfirmasi(pilihan, judul, pesanHtml, btnClass, btnLabel){
            $('#edit-pilihan').val(pilihan);
            $('#konfirmasi-aksi-judul').html(judul);
            $('#konfirmasi-aksi-pesan').html(pesanHtml);
            $('#btn-konfirmasi-aksi-ya')
                .removeClass('btn-danger btn-warning btn-info btn-primary btn-success')
                .addClass(btnClass)
                .html(btnLabel);
            $('#modal-konfirmasi-aksi').modal('show');
        }

        $('#btn-konfirmasi-aksi-ya').click(function(){
            $('#modal-konfirmasi-aksi').modal('hide');
            $('#form-edit').submit();
        });

        $('#btn-edit-hapus').click(function(){
            var jml = count_checked_peserta();
            if(jml === 0){
                notify_error('Silahkan centang minimal 1 peserta terlebih dahulu.');
                return;
            }
            buka_modal_konfirmasi(
                'hapus',
                '<i class="fa fa-trash text-danger"></i> Konfirmasi Hapus Hasil Tes',
                '<p>Yakin ingin <b>MENGHAPUS PERMANEN</b> hasil tes untuk <b>' + jml + ' peserta</b> yang dipilih?</p>' +
                '<div class="callout callout-danger" style="margin-bottom:0; padding:10px 14px;">Data nilai &amp; jawaban yang dihapus tidak dapat dikembalikan (peserta dapat mengulang ujian dari awal).</div>',
                'btn-danger',
                '<i class="fa fa-trash"></i> Ya, Hapus Permanen (' + jml + ' Peserta)'
            );
        });

        $('#btn-edit-hentikan').click(function(){
            var jml = count_checked_peserta();
            if(jml === 0){
                notify_error('Silahkan centang minimal 1 peserta terlebih dahulu.');
                return;
            }
            buka_modal_konfirmasi(
                'hentikan',
                '<i class="fa fa-stop text-yellow"></i> Konfirmasi Hentikan Sesi Ujian',
                '<p>Hentikan dan kunci sesi ujian untuk <b>' + jml + ' peserta</b> yang dipilih?</p>' +
                '<p class="text-muted" style="margin-bottom:0;">Status ujian peserta tersebut akan diubah menjadi <b>Selesai</b>.</p>',
                'btn-warning',
                '<i class="fa fa-stop"></i> Ya, Hentikan (' + jml + ' Peserta)'
            );
        });

        $('#btn-edit-buka-tes').click(function(){
            var jml = count_checked_peserta();
            if(jml === 0){
                notify_error('Silahkan centang minimal 1 peserta terlebih dahulu.');
                return;
            }
            buka_modal_konfirmasi(
                'buka',
                '<i class="fa fa-unlock text-aqua"></i> Konfirmasi Buka Kembali Sesi Ujian',
                '<p>Buka kembali sesi ujian untuk <b>' + jml + ' peserta</b> yang dipilih agar bisa melanjutkan pengerjaan?</p>' +
                '<p class="text-muted" style="margin-bottom:0;">Status ujian peserta akan kembali menjadi <b>Berjalan</b> selama sisa durasi waktu masih tersedia.</p>',
                'btn-info',
                '<i class="fa fa-unlock"></i> Ya, Buka Tes (' + jml + ' Peserta)'
            );
        });

        $('#btn-edit-waktu').click(function(){
            var jml = count_checked_peserta();
            if(jml === 0){
                notify_error('Silahkan centang minimal 1 peserta terlebih dahulu.');
                return;
            }
            $('#edit-pilihan').val('waktu');
            $('#waktu-menit').val('10');
            $("#modal-waktu").modal('show');
        });

        $('#btn-edit-waktu-simpan').click(function(){
            $('#form-edit').submit();
        });

        $('#btn-edit-pilih').click(function(event) {
            if($('#check').val()==0) {
                $('#table-hasil tbody :checkbox').each(function() {
                    this.checked = true;
                });
                $('#check').val('1');
            }else{
                $('#table-hasil tbody :checkbox').each(function() {
                    this.checked = false;
                });
                $('#check').val('0');
            }
        });

        $('#form-edit').submit(function(){
            $("#modal-proses").modal('show');
            $.ajax({
                    url:"<?php echo site_url().'/'.$url; ?>/edit_tes",
                    type:"POST",
                    data:$('#form-edit').serialize(),
                    cache: false,
                    success:function(respon){
                        var obj = $.parseJSON(respon);
                        if(obj.status==1){
                            $("#modal-proses").modal('hide');
                            $("#modal-waktu").modal('hide');
                            notify_success(obj.pesan);
                            tampilkanHasil(false);
                        }else{
                            $("#modal-proses").modal('hide');
                            notify_error(obj.pesan);
                        }
                    }
            });
            return false;
        });

        // Jika halaman dibuka langsung dengan ?tes_id=... di URL, otomatis tampilkan
        if($('#pilih-tes').val()){
            tampilkanHasil(true);
        }
    });
</script>
