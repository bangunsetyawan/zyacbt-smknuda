<style>
.analisis-filter-box {
	border-top: 3px solid #3c8dbc;
}
.day-filter-bar {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	gap: 6px;
	margin-bottom: 14px;
	padding-bottom: 10px;
	border-bottom: 1px solid #eef2f7;
}
.day-filter-label {
	font-size: 12px;
	font-weight: 700;
	color: #475569;
	margin-right: 4px;
}
.btn-day-pill {
	border-radius: 16px;
	font-size: 12px;
	padding: 4px 12px;
	border: 1px solid #cbd5e1;
	background: #fff;
	color: #334155;
	transition: all 0.15s ease;
}
.btn-day-pill:hover {
	background: #f1f5f9;
	border-color: #94a3b8;
}
.btn-day-pill.active {
	background: #3c8dbc;
	border-color: #357ca5;
	color: #fff;
	font-weight: 600;
}
.btn-day-pill .badge {
	margin-left: 4px;
	background: rgba(15, 23, 42, 0.12);
	color: inherit;
	font-weight: 600;
}
.btn-day-pill.active .badge {
	background: rgba(255, 255, 255, 0.25);
	color: #fff;
}

/* KPI Summary Cards */
.kpi-grid {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	gap: 12px;
	margin-bottom: 15px;
}
@media (max-width: 991px) {
	.kpi-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 575px) {
	.kpi-grid { grid-template-columns: 1fr; }
}
.kpi-card {
	background: #fff;
	border-radius: 6px;
	border: 1px solid #e2e8f0;
	border-left: 4px solid #3c8dbc;
	padding: 12px 14px;
	box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
	transition: transform 0.12s ease, box-shadow 0.12s ease, border-color 0.12s ease;
}
.kpi-card.clickable {
	cursor: pointer;
}
.kpi-card.clickable:hover {
	transform: translateY(-1px);
	box-shadow: 0 4px 10px rgba(15, 23, 42, 0.09);
}
.kpi-card.active-card {
	box-shadow: 0 0 0 2px #3c8dbc;
}
.kpi-card.kpi-info    { border-left-color: #3c8dbc; }
.kpi-card.kpi-success { border-left-color: #00a65a; }
.kpi-card.kpi-warning { border-left-color: #f39c12; }
.kpi-card.kpi-danger  { border-left-color: #dd4b39; }
.kpi-title {
	font-size: 11px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.4px;
	color: #64748b;
	margin-bottom: 4px;
}
.kpi-value {
	font-size: 24px;
	font-weight: 700;
	line-height: 1.15;
	color: #1e293b;
}
.kpi-sub {
	font-size: 11.5px;
	color: #64748b;
	margin-top: 4px;
}

/* Placeholder empty state */
.empty-placeholder {
	background: #fff;
	border: 1px dashed #cbd5e1;
	border-radius: 6px;
	padding: 36px 20px;
	text-align: center;
	color: #64748b;
}
.empty-placeholder .fa {
	font-size: 38px;
	color: #94a3b8;
	margin-bottom: 10px;
}

/* Filter bar inside Tab 1 */
.item-filter-bar {
	display: flex;
	flex-wrap: wrap;
	justify-content: space-between;
	align-items: center;
	gap: 8px;
	margin-bottom: 12px;
}
.item-filter-pills {
	display: flex;
	flex-wrap: wrap;
	gap: 5px;
}
.btn-item-filter {
	border-radius: 14px;
	font-size: 11.5px;
	padding: 4px 10px;
	border: 1px solid #d2d6de;
	background: #fff;
	color: #334155;
}
.btn-item-filter:hover { background: #f4f6f9; }
.btn-item-filter.active {
	background: #1f4e78;
	border-color: #1f4e78;
	color: #fff;
	font-weight: 600;
}

/* Badges */
.badge-kat {
	display: inline-block;
	padding: 2px 6px;
	border-radius: 3px;
	font-size: 10.5px;
	font-weight: 700;
	white-space: nowrap;
}
.kat-success { background-color: #00a65a !important; color: #fff !important; }
.kat-info    { background-color: #00c0ef !important; color: #fff !important; }
.kat-warning { background-color: #f39c12 !important; color: #fff !important; }
.kat-danger  { background-color: #dd4b39 !important; color: #fff !important; }

/* Ringkasan Table */
.table-ringkasan th {
	background: #f8fafc;
	color: #334155;
	font-size: 12px;
	vertical-align: middle !important;
	border-bottom: 2px solid #cbd5e1 !important;
}
.table-ringkasan td {
	vertical-align: middle !important;
	font-size: 12px;
}
.soal-snippet-text {
	color: #1e293b;
	line-height: 1.35;
	margin-bottom: 4px;
}
.opsi-chip-wrap {
	display: flex;
	flex-wrap: wrap;
	gap: 3px;
}
.opsi-chip {
	display: inline-block;
	padding: 1px 5px;
	border-radius: 3px;
	font-size: 10.5px;
	border: 1px solid #cbd5e1;
	background: #f8fafc;
	color: #334155;
}
.opsi-chip.is-kunci {
	background: #dcfce7;
	border-color: #22c55e;
	color: #166534;
	font-weight: 700;
}
.opsi-chip.is-dead {
	background: #fff;
	border: 1px dashed #cbd5e1;
	color: #94a3b8;
}
.mini-progress {
	height: 5px;
	background: #e2e8f0;
	border-radius: 3px;
	overflow: hidden;
	margin: 3px auto;
	width: 66px;
}
.mini-progress-bar {
	height: 100%;
}

/* Matriks Table */
.matrix-scroll-wrap {
	overflow-x: auto;
	max-height: 620px;
	overflow-y: auto;
	border: 1px solid #dce3ec;
	border-radius: 4px;
}
.table-analisis {
	margin-bottom: 0;
}
.table-analisis th, .table-analisis td {
	text-align: center;
	vertical-align: middle !important;
	font-size: 11.5px;
	padding: 4px 5px !important;
}
.table-analisis thead th {
	position: sticky;
	top: 0;
	z-index: 3;
	background: #1f4e78;
	color: #fff;
	border-color: #173a59 !important;
}
.table-analisis td.text-left-col, .table-analisis th.text-left-col {
	text-align: left;
	white-space: nowrap;
}
.table-analisis th.sticky-col-1, .table-analisis td.sticky-col-1 {
	position: sticky;
	left: 0;
	z-index: 2;
	min-width: 36px;
}
.table-analisis th.sticky-col-2, .table-analisis td.sticky-col-2 {
	position: sticky;
	left: 36px;
	z-index: 2;
	min-width: 155px;
	max-width: 210px;
	overflow: hidden;
	text-overflow: ellipsis;
}
.table-analisis thead th.sticky-col-1,
.table-analisis thead th.sticky-col-2 {
	z-index: 4;
	background: #173a59;
}
.table-analisis tbody td.sticky-col-1,
.table-analisis tbody td.sticky-col-2 {
	background: #fff;
}
.table-analisis tbody tr:nth-child(even) td.sticky-col-1,
.table-analisis tbody tr:nth-child(even) td.sticky-col-2 {
	background: #f8fafc;
}
.cell-benar {
	background-color: #eafaf1 !important;
	color: #1e8449;
	font-weight: 700;
}
.cell-salah {
	background-color: #fdf2f2 !important;
	color: #922b21;
}
.summary-row th, .summary-row td {
	background-color: #f1f5f9 !important;
	font-weight: 600;
	border-top: 2px solid #94a3b8 !important;
}

/* Modal Detail Soal */
.modal-soal-body img {
	max-width: 100%;
	height: auto;
	border-radius: 4px;
	margin: 4px 0;
}
.modal-opsi-row {
	border: 1px solid #e2e8f0;
	border-radius: 5px;
	padding: 8px 10px;
	margin-bottom: 8px;
	background: #fff;
}
.modal-opsi-row.is-kunci {
	border-color: #22c55e;
	background: #f0fdf4;
}
.modal-opsi-bar-bg {
	height: 7px;
	background: #e2e8f0;
	border-radius: 4px;
	overflow: hidden;
	margin-top: 5px;
}
.modal-opsi-bar-fill {
	height: 100%;
	background: #3c8dbc;
}
.modal-opsi-row.is-kunci .modal-opsi-bar-fill {
	background: #00a65a;
}
</style>

<!-- Content Header -->
<section class="content-header">
	<h1>
		Analisis Butir Soal
		<small>Tingkat kesulitan, daya beda, efektivitas pengecoh &amp; matriks jawaban Pilihan Ganda</small>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?php echo site_url(); ?>/"><i class="fa fa-dashboard"></i> Home</a></li>
		<li class="active">Analisis Butir Soal</li>
	</ol>
</section>

<!-- Main content -->
<section class="content">
	<!-- Filter Box -->
	<?php echo form_open($url.'/export', 'id="form-export" method="post"'); ?>
	<div class="box analisis-filter-box">
		<div class="box-header with-border">
			<h3 class="box-title"><i class="fa fa-filter"></i> Filter Tes &amp; Kelas (Khusus Pilihan Ganda)</h3>
			<div class="box-tools pull-right">
				<span class="label label-primary"><?php echo (int)$total_pg_tests; ?> Tes PG Tersedia</span>
			</div>
		</div>
		<div class="box-body">
			<?php if(!empty($exam_dates)){ ?>
			<div class="day-filter-bar">
				<span class="day-filter-label"><i class="fa fa-calendar"></i> Hari Ujian:</span>
				<button type="button" class="btn btn-xs btn-day-pill active" data-tgl="">
					Semua Hari <span class="badge"><?php echo (int)$total_pg_tests; ?></span>
				</button>
				<?php foreach($exam_dates as $ed){ ?>
				<button type="button" class="btn btn-xs btn-day-pill" data-tgl="<?php echo html_escape($ed['tgl']); ?>">
					<?php echo html_escape($ed['label']); ?> <span class="badge"><?php echo (int)$ed['jml_tes']; ?></span>
				</button>
				<?php } ?>
			</div>
			<?php } ?>

			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label for="pilih-tes">1. Pilih Tes Pilihan Ganda</label>
						<select name="pilih-tes" id="pilih-tes" class="form-control" style="width:100%;">
							<?php echo $select_tes; ?>
						</select>
						<span class="help-block" style="margin-bottom:0;">Hanya menampilkan tes yang memiliki jawaban Pilihan Ganda. Urutan nomor soal disamakan sesuai Bank Soal (seragam meski saat ujian diacak).</span>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label for="pilih-grup">2. Filter Kelas / Grup</label>
						<select name="pilih-grup" id="pilih-grup" class="form-control" style="width:100%;" disabled>
							<option value="">-- Pilih Tes Terlebih Dahulu --</option>
						</select>
						<span class="help-block" style="margin-bottom:0;" id="grup-help-text">Pilih <strong>Semua Kelas</strong> pada ujian lintas jurusan agar analisis daya beda lebih akurat.</span>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<label>&nbsp;</label>
						<button type="button" class="btn btn-primary btn-block" id="btn-preview" disabled>
							<i class="fa fa-bar-chart"></i> Tampilkan
						</button>
					</div>
				</div>
			</div>
		</div>
		<div class="box-footer clearfix" id="action-bar" style="display:none; background:#f8fafc;">
			<div class="pull-left" style="padding-top:5px; font-size:12.5px; color:#334155;">
				<i class="fa fa-check-circle text-green"></i>
				<strong id="bar-nama-tes">-</strong> &nbsp;&bull;&nbsp;
				<span id="bar-nama-grup" class="label label-default">-</span> &nbsp;&bull;&nbsp;
				<span id="bar-tgl-tes" class="text-muted">-</span>
			</div>
			<div class="pull-right">
				<div class="btn-group">
					<button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
						<i class="fa fa-print"></i> Cetak / Simpan PDF <span class="caret"></span>
					</button>
					<ul class="dropdown-menu dropdown-menu-right" role="menu">
						<li><a href="#" class="btn-cetak-mode" data-mode="lengkap"><i class="fa fa-file-pdf-o text-red"></i> Lengkap (Ringkasan + Matriks)</a></li>
						<li><a href="#" class="btn-cetak-mode" data-mode="ringkasan"><i class="fa fa-list-alt text-blue"></i> Ringkasan Kualitas Butir Soal (Portrait)</a></li>
						<li><a href="#" class="btn-cetak-mode" data-mode="matriks"><i class="fa fa-th text-green"></i> Matriks Jawaban 0/1 (Landscape)</a></li>
					</ul>
				</div>
				<button type="submit" class="btn btn-success btn-sm" id="btn-export">
					<i class="fa fa-file-excel-o"></i> Export Excel (.xlsx)
				</button>
			</div>
		</div>
	</div>
	</form>

	<!-- Empty State Placeholder -->
	<div id="empty-state-box" class="empty-placeholder">
		<i class="fa fa-line-chart"></i>
		<h4 style="margin-top:0; font-weight:700; color:#334155;">Belum Ada Tes Dipilih</h4>
		<p style="max-width:540px; margin:0 auto;">
			Pilih jadwal <strong>Tes Pilihan Ganda</strong> dan <strong>Kelas / Gabungan</strong> di atas, lalu klik tombol <strong>Tampilkan</strong> untuk melihat kualitas butir soal (Tingkat Kesulitan, Daya Beda, Pengecoh) beserta Matriks Jawaban Siswa.
		</p>
	</div>

	<!-- Loading State -->
	<div id="pv-loading" class="box" style="display:none;">
		<div class="box-body text-center" style="padding:36px 15px;">
			<i class="fa fa-spinner fa-spin fa-2x text-light-blue"></i>
			<p class="text-muted" style="margin-top:10px;">Menghitung tingkat kesulitan, daya beda, dan distribusi pengecoh...</p>
		</div>
	</div>

	<!-- Error / Empty Result -->
	<div id="pv-empty" class="alert alert-warning" style="display:none;"></div>

	<!-- KPI Cards -->
	<div id="summary-cards" class="kpi-grid" style="display:none;">
		<div class="kpi-card kpi-info">
			<div class="kpi-title"><i class="fa fa-users"></i> Peserta &amp; Nilai PG</div>
			<div class="kpi-value"><span id="kpi-rata">0</span> <small style="font-size:13px; color:#64748b; font-weight:600;">rata-rata</small></div>
			<div class="kpi-sub" id="kpi-peserta-sub">0 peserta • 0 soal PG</div>
		</div>
		<div class="kpi-card kpi-success clickable" data-kpi-filter="layak" title="Klik untuk filter soal layak">
			<div class="kpi-title"><i class="fa fa-check-circle"></i> Soal Layak / Pertahankan</div>
			<div class="kpi-value text-green" id="kpi-layak">0</div>
			<div class="kpi-sub" id="kpi-layak-sub">Daya beda &ge; 0,20</div>
		</div>
		<div class="kpi-card kpi-warning clickable" data-kpi-filter="revisi" title="Klik untuk filter soal perlu revisi">
			<div class="kpi-title"><i class="fa fa-wrench"></i> Perlu Revisi</div>
			<div class="kpi-value text-yellow" id="kpi-revisi">0</div>
			<div class="kpi-sub" id="kpi-revisi-sub">Daya beda rendah (0,00–0,19)</div>
		</div>
		<div class="kpi-card kpi-danger clickable" data-kpi-filter="buang" title="Klik untuk filter soal bermasalah / cek kunci">
			<div class="kpi-title"><i class="fa fa-exclamation-triangle"></i> Cek Kunci / Bermasalah</div>
			<div class="kpi-value text-red" id="kpi-buang">0</div>
			<div class="kpi-sub" id="kpi-buang-sub">Daya beda negatif (&lt; 0)</div>
		</div>
	</div>

	<!-- Tabbed Preview Content -->
	<div id="preview-wrapper" style="display:none;">
		<div class="nav-tabs-custom">
			<ul class="nav nav-tabs" id="analisis-tabs">
				<li class="active">
					<a href="#tab-ringkasan" data-toggle="tab">
						<i class="fa fa-list-alt"></i> Ringkasan &amp; Kualitas Per Butir Soal
						<span class="label label-primary" id="badge-tab-soal" style="margin-left:4px;">0</span>
					</a>
				</li>
				<li>
					<a href="#tab-matriks" data-toggle="tab">
						<i class="fa fa-th"></i> Matriks Jawaban Siswa (0 / 1)
						<span class="label label-default" id="badge-tab-siswa" style="margin-left:4px;">0</span>
					</a>
				</li>
			</ul>
			<div class="tab-content">
				<!-- TAB 1: Ringkasan Butir Soal -->
				<div class="tab-pane active" id="tab-ringkasan">
					<div class="item-filter-bar">
						<div class="item-filter-pills" id="item-filter-pills">
							<button type="button" class="btn btn-xs btn-item-filter active" data-filter="all">Semua Soal</button>
							<button type="button" class="btn btn-xs btn-item-filter" data-filter="buang"><i class="fa fa-warning text-red"></i> Bermasalah / Cek Kunci</button>
							<button type="button" class="btn btn-xs btn-item-filter" data-filter="revisi">Perlu Revisi</button>
							<button type="button" class="btn btn-xs btn-item-filter" data-filter="layak">Layak</button>
							<button type="button" class="btn btn-xs btn-item-filter" data-filter="sukar">Sukar</button>
							<button type="button" class="btn btn-xs btn-item-filter" data-filter="sedang">Sedang</button>
							<button type="button" class="btn btn-xs btn-item-filter" data-filter="mudah">Mudah</button>
						</div>
						<div style="min-width:220px;">
							<div class="input-group input-group-sm">
								<span class="input-group-addon"><i class="fa fa-search"></i></span>
								<input type="text" class="form-control" id="search-item-input" placeholder="Cari no. soal / kata kunci...">
							</div>
						</div>
					</div>

					<div class="table-responsive">
						<table class="table table-bordered table-hover table-condensed table-ringkasan" id="table-ringkasan-soal">
							<thead>
								<tr>
									<th style="width:44px; text-align:center;">No</th>
									<th style="min-width:250px;">Cuplikan Soal &amp; Kunci</th>
									<th style="width:92px; text-align:center;">Benar / Salah</th>
									<th style="width:118px; text-align:center;">Tingkat Kesulitan (P)</th>
									<th style="width:118px; text-align:center;">Daya Beda (D)</th>
									<th style="min-width:190px;">Sebaran Pengecoh (* = Kunci)</th>
									<th style="width:150px; text-align:center;">Rekomendasi</th>
								</tr>
							</thead>
							<tbody id="ringkasan-tbody"></tbody>
						</table>
					</div>

					<div class="small text-muted" style="margin-top:8px; line-height:1.7;">
						<strong>Keterangan:</strong>
						<span class="badge-kat kat-danger">0–30% Sukar</span>
						<span class="badge-kat kat-warning">31–70% Sedang</span>
						<span class="badge-kat kat-success">71–100% Mudah</span>
						&nbsp;&bull;&nbsp;
						<strong>Daya Beda (27% Atas vs 27% Bawah):</strong>
						<span class="badge-kat kat-success">&ge;0,40 Baik</span>
						<span class="badge-kat kat-info">0,20–0,39 Cukup</span>
						<span class="badge-kat kat-warning">0,00–0,19 Buruk</span>
						<span class="badge-kat kat-danger">&lt;0 Soal bermasalah</span>
						&nbsp;&bull;&nbsp;
						<strong>Pengecoh:</strong> chip garis putus-putus menandakan opsi <code>0</code> pemilih (pengecoh tidak berfungsi).
					</div>
				</div>

				<!-- TAB 2: Matriks 0/1 -->
				<div class="tab-pane" id="tab-matriks">
					<div class="row" style="margin-bottom:10px;">
						<div class="col-sm-6">
							<div class="input-group input-group-sm" style="max-width:300px;">
								<span class="input-group-addon"><i class="fa fa-search"></i></span>
								<input type="text" class="form-control" id="search-student-input" placeholder="Cari nama siswa / username / kelas...">
							</div>
						</div>
						<div class="col-sm-6 text-right" style="padding-top:5px;">
							<span class="badge-kat cell-benar" style="border:1px solid #b7e4c7;">1 = Benar</span>
							<span class="badge-kat cell-salah" style="border:1px solid #f5c6cb;">0 = Salah</span>
							<span class="text-muted small" style="margin-left:8px;">Klik nomor soal pada header untuk melihat teks soal</span>
						</div>
					</div>

					<div class="matrix-scroll-wrap">
						<table class="table table-bordered table-condensed table-analisis" id="table-preview-analisis">
							<thead id="pv-thead"></thead>
							<tbody id="pv-tbody"></tbody>
							<tfoot id="pv-tfoot"></tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Modal Detail Soal & Pengecoh -->
<div class="modal fade" id="modal-detail-soal" tabindex="-1" role="dialog" aria-labelledby="modalSoalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header" style="background:#1f4e78; color:#fff;">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:0.85;"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="modalSoalLabel"><i class="fa fa-file-text-o"></i> Detail Butir Soal #<span id="md-soal-no">1</span></h4>
			</div>
			<div class="modal-body modal-soal-body">
				<div id="md-metrics" style="margin-bottom:12px; display:flex; flex-wrap:wrap; gap:6px; align-items:center;"></div>
				<div id="md-alasan" class="alert" style="padding:8px 12px; margin-bottom:12px; font-size:12.5px;"></div>
				<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:5px; padding:12px 14px; margin-bottom:14px;">
					<div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:6px;">Teks Butir Soal</div>
					<div id="md-soal-html" style="font-size:13.5px; color:#0f172a;"></div>
				</div>
				<div style="font-size:11.5px; font-weight:700; color:#475569; text-transform:uppercase; margin-bottom:8px;">Distribusi Pilihan Jawaban Siswa (Analisis Pengecoh)</div>
				<div id="md-opsi-list"></div>
			</div>
			<div class="modal-footer">
				<div class="pull-left">
					<button type="button" class="btn btn-default btn-sm" id="btn-md-prev"><i class="fa fa-chevron-left"></i> Soal Sebelumnya</button>
					<button type="button" class="btn btn-default btn-sm" id="btn-md-next">Soal Berikutnya <i class="fa fa-chevron-right"></i></button>
				</div>
				<button type="button" class="btn btn-primary btn-sm" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
$(function(){
	var currentData = null;
	var currentItemFilter = 'all';
	var currentModalIndex = 0;
	var allTesOptions = [];
	var grupXhr = null;
	var previewXhr = null;
	var prefillTesId = <?php echo (int)$prefill_tes_id; ?>;
	var prefillGrupId = <?php echo json_encode((string)$prefill_grup_id); ?>;

	// Simpan semua opsi tes asli untuk filter cepat hari ujian
	$('#pilih-tes option').each(function(){
		allTesOptions.push({
			val: $(this).val(),
			text: $(this).text(),
			tgl: $(this).attr('data-tgl') || ''
		});
	});

	function escapeHtml(str) {
		return String(str === null || str === undefined ? '' : str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;')
			.replace(/'/g, '&#39;');
	}

	function initSelect2() {
		if($.fn.select2){
			$('#pilih-tes').select2({
				placeholder: '-- Pilih Tes Pilihan Ganda --',
				allowClear: true,
				width: '100%'
			});
			$('#pilih-grup').select2({
				width: '100%'
			});
		}
	}
	initSelect2();

	// Filter hari ujian
	$('.btn-day-pill').on('click', function(){
		var tgl = $(this).attr('data-tgl') || '';
		$('.btn-day-pill').removeClass('active');
		$(this).addClass('active');

		var currentVal = $('#pilih-tes').val();
		var html = '';
		var stillExists = false;
		for(var i = 0; i < allTesOptions.length; i++){
			var o = allTesOptions[i];
			if(o.val === '' || tgl === '' || o.tgl === tgl){
				html += '<option value="' + escapeHtml(o.val) + '" data-tgl="' + escapeHtml(o.tgl) + '">' + escapeHtml(o.text) + '</option>';
				if(o.val === currentVal && o.val !== ''){
					stillExists = true;
				}
			}
		}
		$('#pilih-tes').html(html);
		if(stillExists){
			$('#pilih-tes').val(currentVal).trigger('change.select2');
		}else{
			$('#pilih-tes').val('').trigger('change');
		}
	});

	// Muat daftar kelas secara dinamis saat tes dipilih
	function loadGrupForTes(tesId, autoPreview, targetGrupId) {
		if(grupXhr && grupXhr.readyState !== 4){
			grupXhr.abort();
		}
		var $grup = $('#pilih-grup');
		if(!tesId){
			$grup.html('<option value="">-- Pilih Tes Terlebih Dahulu --</option>').prop('disabled', true);
			if($.fn.select2){ $grup.trigger('change.select2'); }
			$('#btn-preview').prop('disabled', true);
			return;
		}

		$grup.html('<option value="">Memuat daftar kelas...</option>').prop('disabled', true);
		if($.fn.select2){ $grup.trigger('change.select2'); }
		$('#btn-preview').prop('disabled', true);

		grupXhr = $.ajax({
			url: '<?php echo site_url($url."/get_grup_by_tes"); ?>',
			type: 'GET',
			dataType: 'json',
			data: { tes_id: tesId },
			success: function(res){
				var opts = '';
				if(res && res.status == 1 && res.grup_list && res.grup_list.length > 0){
					if(res.grup_list.length > 1){
						opts += '<option value="semua">Semua Kelas (Gabungan • ' + res.total_peserta + ' peserta)</option>';
					}
					for(var i = 0; i < res.grup_list.length; i++){
						var g = res.grup_list[i];
						opts += '<option value="' + g.grup_id + '">' + escapeHtml(g.grup_nama) + ' (' + g.jml_peserta + ' peserta)</option>';
					}
					$grup.html(opts).prop('disabled', false);
					if(targetGrupId && $grup.find('option[value="' + targetGrupId + '"]').length > 0){
						$grup.val(targetGrupId);
					}
					if($.fn.select2){ $grup.trigger('change.select2'); }
					$('#btn-preview').prop('disabled', false);
					if(autoPreview){
						runPreview();
					}
				}else{
					$grup.html('<option value="">Belum ada peserta pada tes ini</option>').prop('disabled', true);
					if($.fn.select2){ $grup.trigger('change.select2'); }
					$('#btn-preview').prop('disabled', true);
				}
			},
			error: function(xhr, status){
				if(status === 'abort') return;
				$grup.html('<option value="">Gagal memuat kelas</option>').prop('disabled', true);
				if($.fn.select2){ $grup.trigger('change.select2'); }
			}
		});
	}

	$('#pilih-tes').on('change', function(){
		var tesId = $(this).val();
		loadGrupForTes(tesId, false, '');
	});

	// Render Ringkasan Butir Soal (Tab 1)
	function renderRingkasanTable() {
		if(!currentData || !currentData.items) return;
		var items = currentData.items;
		var q = $.trim($('#search-item-input').val()).toLowerCase();
		var nSiswa = currentData.jumlah_siswa || 1;
		var html = '';
		var shown = 0;

		for(var i = 0; i < items.length; i++){
			var it = items[i];
			if(currentItemFilter === 'layak' && it.rekom_code !== 'layak') continue;
			if(currentItemFilter === 'revisi' && it.rekom_code !== 'revisi') continue;
			if(currentItemFilter === 'buang' && it.rekom_code !== 'buang') continue;
			if(currentItemFilter === 'sukar' && it.p_code !== 'sukar') continue;
			if(currentItemFilter === 'sedang' && it.p_code !== 'sedang') continue;
			if(currentItemFilter === 'mudah' && it.p_code !== 'mudah') continue;

			if(q !== ''){
				var hay = (it.no + ' ' + it.snippet + ' ' + it.rekom_label + ' ' + it.p_kat + ' ' + it.d_kat).toLowerCase();
				if(hay.indexOf(q) === -1) continue;
			}

			shown++;
			var pColor = (it.p_badge === 'danger') ? '#dd4b39' : (it.p_badge === 'warning' ? '#f39c12' : '#00a65a');
			var rowCls = (it.rekom_code === 'buang') ? ' style="background:#fff5f5;"' : '';

			var opsiHtml = '<div class="opsi-chip-wrap">';
			for(var oi = 0; oi < it.opsi.length; oi++){
				var op = it.opsi[oi];
				var chipCls = 'opsi-chip';
				if(op.is_kunci){
					chipCls += ' is-kunci';
				}else if(op.count === 0){
					chipCls += ' is-dead';
				}
				opsiHtml += '<span class="' + chipCls + '" title="' + escapeHtml(op.huruf + ': ' + op.count + ' siswa (' + op.pct + '%)') + '">'
					+ escapeHtml(op.huruf) + (op.is_kunci ? '*' : '') + ': ' + op.count + '</span>';
			}
			opsiHtml += '</div>';

			var kosongTag = it.kosong > 0 ? '<div class="text-muted" style="font-size:10.5px;">Kosong: ' + it.kosong + '</div>' : '';

			html += '<tr' + rowCls + '>';
			html += '<td style="text-align:center; font-weight:700; font-size:13px;">' + it.no + '</td>';
			html += '<td>'
				+ '<div class="soal-snippet-text">' + escapeHtml(it.snippet) + '</div>'
				+ '<span class="label label-success" style="font-size:10.5px;">Kunci: ' + escapeHtml(it.kunci) + '</span> '
				+ '<button type="button" class="btn btn-xs btn-default btn-lihat-soal" data-idx="' + i + '" style="margin-left:4px;"><i class="fa fa-eye"></i> Lihat Soal &amp; Opsi</button>'
				+ '</td>';
			html += '<td style="text-align:center;">'
				+ '<span class="text-green" style="font-weight:700;">' + it.benar + '</span> / '
				+ '<span class="text-red">' + it.salah + '</span>'
				+ kosongTag
				+ '</td>';
			html += '<td style="text-align:center;">'
				+ '<div style="font-weight:700;">' + Number(it.p).toFixed(1) + '%</div>'
				+ '<div class="mini-progress"><div class="mini-progress-bar" style="width:' + Math.min(100, it.p) + '%; background:' + pColor + ';"></div></div>'
				+ '<span class="badge-kat kat-' + escapeHtml(it.p_badge) + '">' + escapeHtml(it.p_kat) + '</span>'
				+ '</td>';
			html += '<td style="text-align:center;" title="Kelompok Atas benar: ' + it.benar_atas + ', Kelompok Bawah benar: ' + it.benar_bawah + '">'
				+ '<div style="font-weight:700;">' + Number(it.d).toFixed(2) + '</div>'
				+ '<span class="badge-kat kat-' + escapeHtml(it.d_badge) + '">' + escapeHtml(it.d_kat) + '</span>'
				+ '<div class="text-muted" style="font-size:10px; margin-top:2px;">Atas:' + it.benar_atas + ' | Bawah:' + it.benar_bawah + '</div>'
				+ '</td>';
			html += '<td>' + opsiHtml + '</td>';
			html += '<td style="text-align:center;">'
				+ '<span class="badge-kat kat-' + escapeHtml(it.rekom_badge) + '">' + escapeHtml(it.rekom_label) + '</span>'
				+ '</td>';
			html += '</tr>';
		}

		if(shown === 0){
			html = '<tr><td colspan="7" class="text-center text-muted" style="padding:20px;">Tidak ada butir soal yang cocok dengan filter ini.</td></tr>';
		}
		$('#ringkasan-tbody').html(html);
	}

	// Render Matriks 0/1 (Tab 2)
	function renderMatriksTable() {
		if(!currentData) return;
		var res = currentData;
		var isMulti = !!res.is_multi_class;
		var q = $.trim($('#search-student-input').val()).toLowerCase();

		var thead = '<tr>'
			+ '<th class="sticky-col-1">No</th>'
			+ '<th class="text-left-col sticky-col-2">Nama Siswa</th>'
			+ '<th class="text-left-col">Username</th>';
		if(isMulti){
			thead += '<th class="text-left-col">Kelas</th>';
		}
		for(var s = 1; s <= res.jumlah_soal; s++){
			thead += '<th><a href="#" class="btn-lihat-soal" data-idx="' + (s - 1) + '" style="color:#fff; text-decoration:underline;" title="Klik untuk lihat soal #' + s + '">' + s + '</a></th>';
		}
		thead += '<th>Benar</th><th>Nilai</th></tr>';
		$('#pv-thead').html(thead);

		var tbody = '';
		var shown = 0;
		for(var i = 0; i < res.students.length; i++){
			var st = res.students[i];
			if(q !== ''){
				var hay = (st.nama + ' ' + st.username + ' ' + st.grup_nama).toLowerCase();
				if(hay.indexOf(q) === -1) continue;
			}
			shown++;
			tbody += '<tr>';
			tbody += '<td class="sticky-col-1">' + st.no + '</td>';
			tbody += '<td class="text-left-col sticky-col-2" title="' + escapeHtml(st.nama) + '">' + escapeHtml(st.nama) + '</td>';
			tbody += '<td class="text-left-col">' + escapeHtml(st.username) + '</td>';
			if(isMulti){
				tbody += '<td class="text-left-col"><span class="label label-default">' + escapeHtml(st.grup_nama) + '</span></td>';
			}
			for(var j = 0; j < st.jawaban.length; j++){
				var val = st.jawaban[j];
				var cls = (val == 1) ? 'cell-benar' : 'cell-salah';
				tbody += '<td class="' + cls + '">' + val + '</td>';
			}
			tbody += '<td style="font-weight:700;">' + st.benar + '</td>';
			tbody += '<td style="font-weight:700; color:#1f4e78;">' + Number(st.skor_pg).toFixed(1) + '</td>';
			tbody += '</tr>';
		}
		if(shown === 0){
			var totalCols = (isMulti ? 4 : 3) + res.jumlah_soal + 2;
			tbody = '<tr><td colspan="' + totalCols + '" class="text-center text-muted" style="padding:18px;">Tidak ada siswa yang cocok dengan pencarian.</td></tr>';
		}
		$('#pv-tbody').html(tbody);

		var labelColspan = isMulti ? 4 : 3;
		var rowKesulitan = '<tr class="summary-row"><th colspan="' + labelColspan + '" class="text-left-col">Tingkat Kesulitan (P)</th>';
		for(var k = 0; k < res.kesulitan.length; k++){
			var itemK = res.kesulitan[k];
			rowKesulitan += '<td><div>' + Number(itemK.nilai).toFixed(1) + '%</div><span class="badge-kat kat-' + escapeHtml(itemK.badge) + '">' + escapeHtml(itemK.kategori) + '</span></td>';
		}
		rowKesulitan += '<td colspan="2" style="font-weight:700;">Rata-rata:<br>' + Number(res.ringkasan.rata_rata).toFixed(1) + '</td></tr>';

		var rowDayaBeda = '<tr class="summary-row"><th colspan="' + labelColspan + '" class="text-left-col">Daya Beda (D)</th>';
		for(var d = 0; d < res.daya_beda.length; d++){
			var itemD = res.daya_beda[d];
			rowDayaBeda += '<td><div>' + Number(itemD.nilai).toFixed(2) + '</div><span class="badge-kat kat-' + escapeHtml(itemD.badge) + '">' + escapeHtml(itemD.kategori) + '</span></td>';
		}
		rowDayaBeda += '<td colspan="2" class="text-muted" style="font-size:10.5px;">27% (k=' + res.ringkasan.k_kelompok + ')</td></tr>';

		$('#pv-tfoot').html(rowKesulitan + rowDayaBeda);
	}

	// Jalankan Preview Analisis
	function runPreview() {
		var tesId = $('#pilih-tes').val();
		var grupId = $('#pilih-grup').val();
		if(!tesId){
			return;
		}
		if(previewXhr && previewXhr.readyState !== 4){
			previewXhr.abort();
		}

		$('#empty-state-box').hide();
		$('#pv-empty').hide();
		$('#summary-cards').hide();
		$('#preview-wrapper').hide();
		$('#action-bar').hide();
		$('#pv-loading').show();

		previewXhr = $.ajax({
			url: '<?php echo site_url($url."/preview"); ?>',
			type: 'POST',
			dataType: 'json',
			data: {
				'pilih-tes': tesId,
				'pilih-grup': grupId
			},
			success: function(res){
				$('#pv-loading').hide();
				if(!res || res.status != 1){
					$('#pv-empty').html(res && res.pesan ? res.pesan : 'Gagal memuat analisis butir soal.').show();
					return;
				}
				if(!res.students || res.students.length === 0 || res.jumlah_soal === 0){
					$('#pv-empty').text('Belum ada data peserta atau soal Pilihan Ganda untuk kombinasi tes dan kelas ini.').show();
					return;
				}

				currentData = res;
				currentItemFilter = 'all';
				$('#search-item-input').val('');
				$('#search-student-input').val('');
				$('.btn-item-filter').removeClass('active');
				$('.btn-item-filter[data-filter="all"]').addClass('active');
				$('.kpi-card').removeClass('active-card');

				var r = res.ringkasan;
				$('#bar-nama-tes').text(res.nama_tes);
				$('#bar-nama-grup').text(res.nama_grup);
				$('#bar-tgl-tes').text(res.tgl_tes);
				$('#action-bar').show();

				$('#kpi-rata').text(Number(r.rata_rata).toFixed(1));
				$('#kpi-peserta-sub').text(r.jml_siswa + ' peserta • ' + r.jml_soal + ' soal PG • Min ' + r.terendah + ' / Maks ' + r.tertinggi);
				$('#kpi-layak').text(r.count_layak);
				$('#kpi-layak-sub').text('Dari ' + r.jml_soal + ' soal (' + Math.round((r.count_layak / r.jml_soal) * 100) + '%) • Sedang: ' + r.count_sedang);
				$('#kpi-revisi').text(r.count_revisi);
				$('#kpi-revisi-sub').text('Sukar: ' + r.count_sukar + ' • Mudah: ' + r.count_mudah);
				$('#kpi-buang').text(r.count_buang);
				$('#kpi-buang-sub').text(r.count_buang > 0 ? 'Klik kartu ini untuk periksa kunci/soal!' : 'Tidak ada soal berdaya beda negatif');

				$('#badge-tab-soal').text(r.jml_soal);
				$('#badge-tab-siswa').text(r.jml_siswa);

				$('#summary-cards').show();
				$('#preview-wrapper').show();

				renderRingkasanTable();
				renderMatriksTable();
			},
			error: function(xhr, status){
				if(status === 'abort') return;
				$('#pv-loading').hide();
				$('#pv-empty').text('Terjadi kesalahan jaringan saat memuat analisis butir soal.').show();
			}
		});
	}

	$('#btn-preview').on('click', function(){
		runPreview();
	});

	// Filter pills di Tab 1
	$(document).on('click', '.btn-item-filter', function(){
		currentItemFilter = $(this).attr('data-filter') || 'all';
		$('.btn-item-filter').removeClass('active');
		$(this).addClass('active');
		$('.kpi-card').removeClass('active-card');
		$('.kpi-card[data-kpi-filter="' + currentItemFilter + '"]').addClass('active-card');
		renderRingkasanTable();
	});

	// Klik KPI card langsung filter Tab 1
	$(document).on('click', '.kpi-card.clickable', function(){
		var f = $(this).attr('data-kpi-filter');
		if(currentItemFilter === f){
			f = 'all';
		}
		currentItemFilter = f;
		$('#analisis-tabs a[href="#tab-ringkasan"]').tab('show');
		$('.btn-item-filter').removeClass('active');
		$('.btn-item-filter[data-filter="' + f + '"]').addClass('active');
		$('.kpi-card').removeClass('active-card');
		if(f !== 'all'){
			$(this).addClass('active-card');
		}
		renderRingkasanTable();
	});

	$('#search-item-input').on('input', function(){
		renderRingkasanTable();
	});
	$('#search-student-input').on('input', function(){
		renderMatriksTable();
	});

	// Modal Detail Soal
	function openSoalModal(idx) {
		if(!currentData || !currentData.items || !currentData.items[idx]) return;
		currentModalIndex = idx;
		var it = currentData.items[idx];
		var total = currentData.items.length;

		$('#md-soal-no').text(it.no + ' / ' + total);
		$('#md-metrics').html(
			'<span class="badge-kat kat-' + escapeHtml(it.p_badge) + '">Tingkat Kesulitan: ' + Number(it.p).toFixed(1) + '% (' + escapeHtml(it.p_kat) + ')</span>'
			+ '<span class="badge-kat kat-' + escapeHtml(it.d_badge) + '">Daya Beda: ' + Number(it.d).toFixed(2) + ' (' + escapeHtml(it.d_kat) + ')</span>'
			+ '<span class="badge-kat kat-' + escapeHtml(it.rekom_badge) + '">' + escapeHtml(it.rekom_label) + '</span>'
			+ '<span class="label label-default">Benar: ' + it.benar + ' | Salah: ' + it.salah + (it.kosong > 0 ? ' | Kosong: ' + it.kosong : '') + '</span>'
		);

		var alertCls = (it.rekom_badge === 'danger') ? 'alert-danger' : (it.rekom_badge === 'warning' ? 'alert-warning' : (it.rekom_badge === 'info' ? 'alert-info' : 'alert-success'));
		$('#md-alasan')
			.removeClass('alert-danger alert-warning alert-info alert-success')
			.addClass(alertCls)
			.html('<strong>Catatan Analisis:</strong> ' + escapeHtml(it.rekom_alasan) + ' <span style="opacity:0.85;">(Kelompok Atas 27% benar: ' + it.benar_atas + ', Kelompok Bawah 27% benar: ' + it.benar_bawah + ')</span>');

		$('#md-soal-html').html(it.soal_html || '<em>(Teks soal kosong)</em>');

		var opsiHtml = '';
		for(var i = 0; i < it.opsi.length; i++){
			var op = it.opsi[i];
			var cls = 'modal-opsi-row' + (op.is_kunci ? ' is-kunci' : '');
			var kunciBadge = op.is_kunci ? ' <span class="label label-success">KUNCI JAWABAN</span>' : (op.count === 0 ? ' <span class="label label-default">Pengecoh 0%</span>' : '');
			opsiHtml += '<div class="' + cls + '">'
				+ '<div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px;">'
				+ '<div><strong>' + escapeHtml(op.huruf) + '.</strong> ' + (op.html || '<em>(kosong)</em>') + kunciBadge + '</div>'
				+ '<div style="white-space:nowrap; font-weight:700; font-size:12px;">' + op.count + ' siswa (' + Number(op.pct).toFixed(1) + '%)</div>'
				+ '</div>'
				+ '<div class="modal-opsi-bar-bg"><div class="modal-opsi-bar-fill" style="width:' + Math.min(100, op.pct) + '%;"></div></div>'
				+ '</div>';
		}
		$('#md-opsi-list').html(opsiHtml || '<p class="text-muted">Opsi jawaban tidak tersedia.</p>');

		$('#btn-md-prev').prop('disabled', idx <= 0);
		$('#btn-md-next').prop('disabled', idx >= total - 1);
		$('#modal-detail-soal').modal('show');
	}

	$(document).on('click', '.btn-lihat-soal', function(e){
		e.preventDefault();
		var idx = parseInt($(this).attr('data-idx'), 10);
		openSoalModal(idx);
	});

	$('#btn-md-prev').on('click', function(){
		if(currentModalIndex > 0) openSoalModal(currentModalIndex - 1);
	});
	$('#btn-md-next').on('click', function(){
		if(currentData && currentModalIndex < currentData.items.length - 1) openSoalModal(currentModalIndex + 1);
	});

	// Cetak PDF di tab baru
	$(document).on('click', '.btn-cetak-mode', function(e){
		e.preventDefault();
		if(!currentData) return;
		var mode = $(this).attr('data-mode') || 'lengkap';
		var url = '<?php echo site_url($url."/cetak"); ?>?tes_id=' + encodeURIComponent(currentData.tes_id)
			+ '&grup_id=' + encodeURIComponent(currentData.grup_id)
			+ '&mode=' + encodeURIComponent(mode);
		window.open(url, '_blank');
	});

	// Validasi Export Excel
	$('#form-export').on('submit', function(e){
		if(!$('#pilih-tes').val()){
			e.preventDefault();
			alert('Pilih Tes Pilihan Ganda terlebih dahulu.');
		}
	});

	// Prefill jika ada ?tes_id= di URL
	if(prefillTesId > 0 && $('#pilih-tes option[value="' + prefillTesId + '"]').length > 0){
		$('#pilih-tes').val(String(prefillTesId)).trigger('change.select2');
		loadGrupForTes(String(prefillTesId), true, prefillGrupId);
	}
});
</script>
