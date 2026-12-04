<?php
$r = $analisis['ringkasan'];
$items = $analisis['items'];
$students = $analisis['students'];
$kelas_groups = $analisis['kelas_groups'];
$kesulitan = $analisis['kesulitan'];
$daya_beda = $analisis['daya_beda'];
$n_soal = count($analisis['soal_ids']);
$is_portrait = ($mode === 'ringkasan');
$show_ringkasan = ($mode === 'ringkasan' || $mode === 'lengkap');
$show_matriks = ($mode === 'matriks' || $mode === 'lengkap');
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Analisis Butir Soal - <?php echo html_escape($nama_tes); ?> (<?php echo html_escape($nama_grup); ?>)</title>
	<style>
		* { box-sizing: border-box; }
		body {
			margin: 0;
			padding: 0;
			background: #e2e8f0;
			color: #1e293b;
			font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
			font-size: 10.5px;
			line-height: 1.38;
		}
		.toolbar {
			position: sticky;
			top: 0;
			z-index: 100;
			background: #0f2942;
			color: #fff;
			padding: 10px 20px;
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
			align-items: center;
			gap: 10px;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.25);
		}
		.toolbar-title { font-weight: 700; font-size: 13.5px; }
		.toolbar-sub { font-size: 11px; color: #cbd5e1; margin-top: 2px; }
		.toolbar-actions { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
		.btn {
			display: inline-block;
			text-decoration: none;
			border: none;
			border-radius: 5px;
			padding: 6px 12px;
			font-size: 12px;
			font-weight: 600;
			cursor: pointer;
		}
		.btn-mode { background: rgba(255,255,255,0.12); color: #e2e8f0; }
		.btn-mode:hover { background: rgba(255,255,255,0.22); color: #fff; }
		.btn-mode.active { background: #38bdf8; color: #0f172a; }
		.btn-print { background: #10b981; color: #fff; }
		.btn-print:hover { background: #059669; }
		.btn-close { background: rgba(255,255,255,0.18); color: #fff; }
		.btn-close:hover { background: rgba(255,255,255,0.3); }

		.sheet {
			max-width: <?php echo $is_portrait ? '210mm' : '297mm'; ?>;
			margin: 16px auto;
			background: #fff;
			padding: <?php echo $is_portrait ? '11mm 11mm' : '9mm 8mm'; ?>;
			box-shadow: 0 4px 18px rgba(15, 23, 42, 0.12);
			border-radius: 4px;
		}

		/* Kop Laporan */
		.report-header {
			border-bottom: 3px double #1e3a5f;
			padding-bottom: 8px;
			margin-bottom: 10px;
			display: flex;
			justify-content: space-between;
			align-items: flex-end;
			gap: 12px;
		}
		.school-name {
			font-size: 10px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.7px;
			color: #0369a1;
			margin-bottom: 2px;
		}
		.report-title {
			font-size: 15px;
			font-weight: 800;
			color: #0f2942;
			margin: 0;
			letter-spacing: 0.3px;
		}
		.report-print-meta {
			text-align: right;
			font-size: 9.5px;
			color: #64748b;
		}

		/* Meta Grid */
		.meta-grid {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 6px 10px;
			background: #f8fafc;
			border: 1px solid #cbd5e1;
			border-radius: 4px;
			padding: 7px 10px;
			margin-bottom: 10px;
		}
		.meta-item { font-size: 9.5px; }
		.meta-label { color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 8.5px; }
		.meta-val { color: #0f172a; font-weight: 700; font-size: 10.5px; margin-top: 1px; }

		/* KPI Strip */
		.kpi-strip {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 6px;
			margin-bottom: 10px;
		}
		.kpi-pill {
			border: 1px solid #cbd5e1;
			border-left: 3px solid #1e3a5f;
			border-radius: 4px;
			padding: 5px 8px;
			background: #fff;
		}
		.kpi-pill.p-green { border-left-color: #16a34a; }
		.kpi-pill.p-amber { border-left-color: #d97706; }
		.kpi-pill.p-red   { border-left-color: #dc2626; }
		.kpi-pill-label { font-size: 8.5px; color: #64748b; font-weight: 700; text-transform: uppercase; }
		.kpi-pill-val { font-size: 12px; font-weight: 800; color: #0f172a; margin-top: 1px; }

		.section-banner {
			background: #1e3a5f;
			color: #fff;
			padding: 5px 10px;
			border-radius: 4px 4px 0 0;
			display: flex;
			justify-content: space-between;
			align-items: center;
			font-weight: 700;
			font-size: 10.5px;
		}
		.section-banner-sub {
			font-weight: 500;
			font-size: 9.5px;
			color: #cbd5e1;
		}

		/* Badges */
		.badge {
			display: inline-block;
			padding: 1.5px 5px;
			border-radius: 3px;
			font-size: 8.5px;
			font-weight: 700;
			white-space: nowrap;
		}
		.b-success { background: #16a34a; color: #fff; }
		.b-info    { background: #0284c7; color: #fff; }
		.b-warning { background: #d97706; color: #fff; }
		.b-danger  { background: #dc2626; color: #fff; }

		/* Ringkasan Table */
		table.tbl-ringkasan {
			width: 100%;
			border-collapse: collapse;
			margin-bottom: 10px;
		}
		table.tbl-ringkasan th, table.tbl-ringkasan td {
			border: 1px solid #cbd5e1;
			padding: 3.5px 5px;
			font-size: 9px;
			vertical-align: middle;
		}
		table.tbl-ringkasan thead th {
			background: #f1f5f9;
			color: #0f172a;
			font-weight: 700;
			text-align: center;
		}
		table.tbl-ringkasan tbody tr:nth-child(even) {
			background: #f8fafc;
		}
		table.tbl-ringkasan tbody tr.row-masalah {
			background: #fef2f2 !important;
		}

		/* Matriks Table */
		table.tbl-matriks {
			width: 100%;
			border-collapse: collapse;
			margin-bottom: 8px;
			table-layout: auto;
		}
		table.tbl-matriks th, table.tbl-matriks td {
			border: 1px solid #cbd5e1;
			padding: 2px 2px;
			font-size: 7.5px;
			text-align: center;
			vertical-align: middle;
			line-height: 1.15;
		}
		table.tbl-matriks thead th {
			background: #1e3a5f;
			color: #fff;
			border-color: #16304f;
			font-weight: 700;
		}
		table.tbl-matriks td.col-left, table.tbl-matriks th.col-left {
			text-align: left;
			white-space: nowrap;
			padding: 2px 4px;
		}
		table.tbl-matriks td.c1 {
			background: #eafaf1;
			color: #166534;
			font-weight: 700;
		}
		table.tbl-matriks td.c0 {
			background: #fef2f2;
			color: #991b1b;
		}
		table.tbl-matriks tr.sum-row th, table.tbl-matriks tr.sum-row td {
			background: #eef3f8;
			font-weight: 700;
			border-top: 1.5px solid #1e3a5f;
		}
		.mini-badge {
			display: block;
			font-size: 6px;
			line-height: 1.05;
			padding: 1px 1.5px;
			margin-top: 1px;
			border-radius: 2px;
			font-weight: 700;
			word-break: break-word;
		}

		.legend-box {
			background: #f8fafc;
			border: 1px solid #cbd5e1;
			border-radius: 4px;
			padding: 5px 8px;
			font-size: 8.5px;
			color: #334155;
			margin-top: 6px;
			line-height: 1.5;
		}
		.sig-row {
			margin-top: 14px;
			display: flex;
			justify-content: flex-end;
			page-break-inside: avoid;
			break-inside: avoid;
		}
		.sig-box {
			width: 220px;
			text-align: center;
			font-size: 10px;
		}
		.sig-space { height: 48px; }
		.sig-line {
			border-top: 1px solid #334155;
			padding-top: 3px;
			font-weight: 700;
		}
		.page-break {
			page-break-before: always;
			break-before: page;
		}
		.kelas-block + .kelas-block {
			margin-top: 12px;
		}

		@media print {
			@page {
				size: A4 <?php echo $is_portrait ? 'portrait' : 'landscape'; ?>;
				margin: <?php echo $is_portrait ? '9mm 9mm' : '6mm 6mm'; ?>;
			}
			body {
				background: #fff !important;
				-webkit-print-color-adjust: exact !important;
				print-color-adjust: exact !important;
			}
			.toolbar { display: none !important; }
			.sheet {
				max-width: none !important;
				margin: 0 !important;
				padding: 0 !important;
				box-shadow: none !important;
				border-radius: 0 !important;
			}
			table thead { display: table-header-group; }
			table tfoot { display: table-row-group; }
			table tr { page-break-inside: avoid; break-inside: avoid; }
		}
	</style>
</head>
<body>
	<div class="toolbar">
		<div>
			<div class="toolbar-title">Pratinjau Cetak / PDF — Analisis Butir Soal (Pilihan Ganda)</div>
			<div class="toolbar-sub"><?php echo html_escape($nama_tes); ?> &bull; <?php echo html_escape($nama_grup); ?> &bull; <?php echo (int)$r['jml_siswa']; ?> Peserta &bull; <?php echo (int)$n_soal; ?> Soal PG</div>
		</div>
		<div class="toolbar-actions">
			<a class="btn btn-mode <?php echo ($mode === 'lengkap') ? 'active' : ''; ?>" href="<?php echo site_url($url.'/cetak?tes_id='.$tes_id.'&grup_id='.urlencode($grup_id).'&mode=lengkap'); ?>">Lengkap</a>
			<a class="btn btn-mode <?php echo ($mode === 'ringkasan') ? 'active' : ''; ?>" href="<?php echo site_url($url.'/cetak?tes_id='.$tes_id.'&grup_id='.urlencode($grup_id).'&mode=ringkasan'); ?>">Ringkasan (Portrait)</a>
			<a class="btn btn-mode <?php echo ($mode === 'matriks') ? 'active' : ''; ?>" href="<?php echo site_url($url.'/cetak?tes_id='.$tes_id.'&grup_id='.urlencode($grup_id).'&mode=matriks'); ?>">Matriks 0/1 (Landscape)</a>
			<button type="button" class="btn btn-print" onclick="window.print();">Cetak / Simpan PDF</button>
			<button type="button" class="btn btn-close" onclick="window.close();">Tutup</button>
		</div>
	</div>

	<div class="sheet">
		<!-- Kop -->
		<div class="report-header">
			<div>
				<div class="school-name">SMK NU Darussalam Srono &bull; Sistem Ujian CBT</div>
				<h1 class="report-title">LAPORAN ANALISIS BUTIR SOAL (PILIHAN GANDA)</h1>
			</div>
			<div class="report-print-meta">
				<div><strong>Dicetak:</strong> <?php echo html_escape($dicetak_pada); ?></div>
				<div>Mode: <?php echo ($mode === 'ringkasan') ? 'Ringkasan Kualitas Soal' : (($mode === 'matriks') ? 'Matriks Jawaban 0/1' : 'Lengkap (Ringkasan + Matriks)'); ?></div>
			</div>
		</div>

		<!-- Metadata -->
		<div class="meta-grid">
			<div class="meta-item">
				<div class="meta-label">Mata Pelajaran / Nama Tes</div>
				<div class="meta-val"><?php echo html_escape($nama_tes); ?></div>
			</div>
			<div class="meta-item">
				<div class="meta-label">Kelas / Kelompok Peserta</div>
				<div class="meta-val"><?php echo html_escape($nama_grup); ?></div>
			</div>
			<div class="meta-item">
				<div class="meta-label">Tanggal Jadwal Ujian</div>
				<div class="meta-val"><?php echo html_escape($tgl_tes); ?></div>
			</div>
			<div class="meta-item">
				<div class="meta-label">Jumlah Peserta / Butir Soal</div>
				<div class="meta-val"><?php echo (int)$r['jml_siswa']; ?> Peserta &bull; <?php echo (int)$n_soal; ?> Soal PG</div>
			</div>
			<div class="meta-item">
				<div class="meta-label">Nilai Rata-rata (Min – Maks)</div>
				<div class="meta-val"><?php echo number_format($r['rata_rata'], 1); ?> (<?php echo number_format($r['terendah'], 1); ?> – <?php echo number_format($r['tertinggi'], 1); ?>)</div>
			</div>
			<div class="meta-item">
				<div class="meta-label">Kelompok Atas / Bawah (27%)</div>
				<div class="meta-val">k = <?php echo (int)$r['k_kelompok']; ?> siswa per kelompok &bull; SD: <?php echo number_format($r['std_dev'], 1); ?></div>
			</div>
		</div>

		<!-- KPI Summary -->
		<div class="kpi-strip">
			<div class="kpi-pill">
				<div class="kpi-pill-label">Tingkat Kesulitan (P)</div>
				<div class="kpi-pill-val">Sukar: <?php echo (int)$r['count_sukar']; ?> &bull; Sedang: <?php echo (int)$r['count_sedang']; ?> &bull; Mudah: <?php echo (int)$r['count_mudah']; ?></div>
			</div>
			<div class="kpi-pill p-green">
				<div class="kpi-pill-label">Soal Layak / Pertahankan</div>
				<div class="kpi-pill-val"><?php echo (int)$r['count_layak']; ?> soal (<?php echo $n_soal > 0 ? round(($r['count_layak']/$n_soal)*100) : 0; ?>%)</div>
			</div>
			<div class="kpi-pill p-amber">
				<div class="kpi-pill-label">Perlu Revisi</div>
				<div class="kpi-pill-val"><?php echo (int)$r['count_revisi']; ?> soal</div>
			</div>
			<div class="kpi-pill p-red">
				<div class="kpi-pill-label">Cek Kunci / Bermasalah (D&lt;0)</div>
				<div class="kpi-pill-val"><?php echo (int)$r['count_buang']; ?> soal</div>
			</div>
		</div>

		<?php if(empty($students) || $n_soal === 0){ ?>
			<div style="padding:24px; text-align:center; border:1px dashed #cbd5e1; color:#64748b;">
				Belum ada data peserta atau soal Pilihan Ganda untuk kombinasi tes dan kelas ini.
			</div>
		<?php } else { ?>

			<?php if($show_ringkasan){ ?>
				<div class="section-banner">
					<span>BAGIAN 1 — RINGKASAN KUALITAS &amp; SEBARAN PENGECOH PER BUTIR SOAL</span>
					<span class="section-banner-sub">Urutan soal seragam mengikuti Bank Soal (No. 1–<?php echo (int)$n_soal; ?>)</span>
				</div>
				<table class="tbl-ringkasan">
					<thead>
						<tr>
							<th style="width:28px;">No</th>
							<th style="text-align:left;">Cuplikan Soal</th>
							<th style="width:34px;">Kunci</th>
							<th style="width:58px;">Benar / Salah</th>
							<th style="width:74px;">Kesulitan (P)</th>
							<th style="width:78px;">Daya Beda (D)</th>
							<th style="width:140px;">Sebaran Opsi (*=Kunci)</th>
							<th style="width:98px;">Rekomendasi</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($items as $it){ ?>
						<tr class="<?php echo ($it['rekom_code'] === 'buang') ? 'row-masalah' : ''; ?>">
							<td style="text-align:center; font-weight:700;"><?php echo (int)$it['no']; ?></td>
							<td><?php echo html_escape($it['snippet']); ?></td>
							<td style="text-align:center; font-weight:800; color:#166534;"><?php echo html_escape($it['kunci']); ?></td>
							<td style="text-align:center;">
								<strong><?php echo (int)$it['benar']; ?></strong> / <?php echo (int)$it['salah']; ?>
								<?php if($it['kosong'] > 0){ ?><br><span style="color:#64748b; font-size:8px;">(Ksg: <?php echo (int)$it['kosong']; ?>)</span><?php } ?>
							</td>
							<td style="text-align:center;">
								<strong><?php echo number_format($it['p'], 1); ?>%</strong><br>
								<span class="badge b-<?php echo html_escape($it['p_badge']); ?>"><?php echo html_escape($it['p_kat']); ?></span>
							</td>
							<td style="text-align:center;">
								<strong><?php echo number_format($it['d'], 2); ?></strong><br>
								<span class="badge b-<?php echo html_escape($it['d_badge']); ?>"><?php echo html_escape($it['d_kat']); ?></span>
							</td>
							<td style="font-size:8px; color:#334155;"><?php echo html_escape($it['dist_text']); ?></td>
							<td style="text-align:center;">
								<span class="badge b-<?php echo html_escape($it['rekom_badge']); ?>"><?php echo html_escape($it['rekom_label']); ?></span>
							</td>
						</tr>
						<?php } ?>
					</tbody>
				</table>
			<?php } ?>

			<?php if($show_matriks){ ?>
				<?php if($show_ringkasan){ ?><div class="page-break"></div><?php } ?>
				<?php foreach($kelas_groups as $kg_idx => $kg){ ?>
					<div class="kelas-block <?php echo ($kg_idx > 0) ? 'page-break' : ''; ?>">
						<div class="section-banner">
							<span><?php echo $show_ringkasan ? 'BAGIAN 2 — ' : ''; ?>MATRIKS JAWABAN SISWA (0 / 1) — KELAS <?php echo html_escape($kg['grup_nama']); ?></span>
							<span class="section-banner-sub"><?php echo count($kg['students']); ?> Peserta &bull; Rata-rata Kelas: <?php echo number_format($kg['rata_rata'], 1); ?></span>
						</div>
						<table class="tbl-matriks">
							<thead>
								<tr>
									<th style="width:20px;">No</th>
									<th class="col-left">Username</th>
									<th class="col-left">Nama Siswa</th>
									<?php for($s = 1; $s <= $n_soal; $s++){ ?>
										<th><?php echo $s; ?></th>
									<?php } ?>
									<th style="width:26px;">Bnr</th>
									<th style="width:30px;">Nilai</th>
								</tr>
							</thead>
							<tbody>
								<?php $no_k = 1; foreach($kg['students'] as $st){ ?>
								<tr>
									<td><?php echo $no_k++; ?></td>
									<td class="col-left"><?php echo html_escape($st['username']); ?></td>
									<td class="col-left"><?php echo html_escape($st['nama']); ?></td>
									<?php foreach($st['jawaban'] as $val){ ?>
										<td class="<?php echo $val ? 'c1' : 'c0'; ?>"><?php echo (int)$val; ?></td>
									<?php } ?>
									<td style="font-weight:700;"><?php echo (int)$st['benar']; ?></td>
									<td style="font-weight:700; color:#1e3a5f;"><?php echo number_format($st['skor_pg'], 1); ?></td>
								</tr>
								<?php } ?>
							</tbody>
							<?php if($kg_idx === count($kelas_groups) - 1){ ?>
							<tfoot>
								<tr class="sum-row">
									<th colspan="3" class="col-left">Tingkat Kesulitan (P)<?php echo (count($kelas_groups) > 1) ? ' [Gabungan]' : ''; ?></th>
									<?php foreach($kesulitan as $k_item){ ?>
										<td>
											<?php echo number_format($k_item['nilai'], 0); ?>%
											<span class="mini-badge b-<?php echo html_escape($k_item['badge']); ?>"><?php echo html_escape($k_item['kategori']); ?></span>
										</td>
									<?php } ?>
									<td colspan="2"><?php echo number_format($r['rata_rata'], 1); ?></td>
								</tr>
								<tr class="sum-row">
									<th colspan="3" class="col-left">Daya Beda (D)<?php echo (count($kelas_groups) > 1) ? ' [Gabungan]' : ''; ?></th>
									<?php foreach($daya_beda as $d_item){ ?>
										<?php $d_short = ($d_item['kategori'] === 'Soal bermasalah') ? 'Masalah' : $d_item['kategori']; ?>
										<td>
											<?php echo number_format($d_item['nilai'], 2); ?>
											<span class="mini-badge b-<?php echo html_escape($d_item['badge']); ?>"><?php echo html_escape($d_short); ?></span>
										</td>
									<?php } ?>
									<td colspan="2">k=<?php echo (int)$r['k_kelompok']; ?></td>
								</tr>
							</tfoot>
							<?php } ?>
						</table>
					</div>
				<?php } ?>
			<?php } ?>

			<div class="legend-box">
				<strong>Keterangan:</strong>
				<strong>1</strong> = Benar, <strong>0</strong> = Salah &nbsp;|&nbsp;
				<strong>Tingkat Kesulitan (P):</strong>
				<span class="badge b-danger">0–30% Sukar</span>
				<span class="badge b-warning">31–70% Sedang</span>
				<span class="badge b-success">71–100% Mudah</span> &nbsp;|&nbsp;
				<strong>Daya Beda (D, 27% Atas vs Bawah):</strong>
				<span class="badge b-success">&ge;0,40 Baik</span>
				<span class="badge b-info">0,20–0,39 Cukup</span>
				<span class="badge b-warning">0,00–0,19 Buruk</span>
				<span class="badge b-danger">&lt;0 Soal bermasalah</span>
			</div>

			<div class="sig-row">
				<div class="sig-box">
					<div>Srono, <?php echo html_escape(substr($dicetak_pada, 0, strpos($dicetak_pada, '•') ?: strlen($dicetak_pada))); ?></div>
					<div>Guru Mata Pelajaran,</div>
					<div class="sig-space"></div>
					<div class="sig-line">..................................................</div>
				</div>
			</div>
		<?php } ?>
	</div>
</body>
</html>
