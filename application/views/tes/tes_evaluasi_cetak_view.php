<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Cetak Jawaban Esai - <?php echo html_escape($nama_tes); ?></title>
	<style>
		* {
			box-sizing: border-box;
		}
		body {
			margin: 0;
			padding: 0;
			background: #e2e8f0;
			color: #1e293b;
			font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
			font-size: 11.5px;
			line-height: 1.45;
		}
		.toolbar {
			position: sticky;
			top: 0;
			z-index: 100;
			background: #0f2942;
			color: #fff;
			padding: 10px 22px;
			display: flex;
			justify-content: space-between;
			align-items: center;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.25);
		}
		.toolbar-title {
			font-weight: 700;
			font-size: 13.5px;
		}
		.toolbar-sub {
			font-size: 11.5px;
			color: #cbd5e1;
			margin-top: 2px;
		}
		.toolbar-actions {
			display: flex;
			gap: 8px;
		}
		.btn {
			border: none;
			border-radius: 5px;
			padding: 7px 14px;
			font-size: 12.5px;
			font-weight: 600;
			cursor: pointer;
		}
		.btn-print {
			background: #10b981;
			color: #fff;
		}
		.btn-print:hover {
			background: #059669;
		}
		.btn-close {
			background: rgba(255,255,255,0.16);
			color: #fff;
		}
		.btn-close:hover {
			background: rgba(255,255,255,0.28);
		}

		.sheet {
			max-width: 210mm;
			margin: 18px auto;
			background: #fff;
			padding: 13mm 12mm;
			box-shadow: 0 4px 18px rgba(15, 23, 42, 0.12);
			border-radius: 4px;
		}

		/* Kop Laporan */
		.report-header {
			border-bottom: 3px double #1e3a5f;
			padding-bottom: 10px;
			margin-bottom: 12px;
		}
		.school-name {
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1px;
			color: #475569;
			text-transform: uppercase;
		}
		.report-header h1 {
			margin: 2px 0 8px 0;
			font-size: 17px;
			font-weight: 800;
			color: #0f2942;
			letter-spacing: 0.3px;
		}
		.meta-grid {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 6px 14px;
			background: #f8fafc;
			border: 1px solid #cbd5e1;
			border-left: 4px solid #1e3a5f;
			border-radius: 4px;
			padding: 8px 12px;
			font-size: 10.5px;
		}
		.meta-item strong {
			color: #334155;
		}
		.meta-pill {
			display: inline-block;
			padding: 1px 6px;
			border-radius: 99px;
			font-size: 9.5px;
			font-weight: 700;
		}
		.pill-green { background: #dcfce7; color: #166534; }
		.pill-red { background: #fee2e2; color: #991b1b; }
		.pill-blue { background: #dbeafe; color: #1e40af; }

		/* Kotak Daftar Naskah Soal */
		.soal-box {
			background: #f8fafc;
			border: 1px solid #cbd5e1;
			border-radius: 5px;
			padding: 9px 12px;
			margin-bottom: 14px;
		}
		.soal-box-label {
			font-weight: 800;
			color: #0f2942;
			margin-bottom: 6px;
			font-size: 11px;
			text-transform: uppercase;
			letter-spacing: 0.4px;
			border-bottom: 1px solid #e2e8f0;
			padding-bottom: 4px;
		}
		.soal-ref-item {
			display: flex;
			gap: 8px;
			align-items: flex-start;
			padding: 4px 0;
			border-bottom: 1px dashed #e2e8f0;
			font-size: 10.5px;
		}
		.soal-ref-item:last-child {
			border-bottom: none;
			padding-bottom: 0;
		}
		.soal-badge-num {
			flex-shrink: 0;
			width: 18px;
			height: 18px;
			line-height: 18px;
			text-align: center;
			border-radius: 50%;
			background: #1e3a5f;
			color: #fff;
			font-size: 9.5px;
			font-weight: 700;
			margin-top: 1px;
		}
		.soal-ref-body {
			flex: 1;
		}
		.soal-ref-body p {
			margin: 0;
		}
		.soal-ref-body img {
			max-width: 100%;
			height: auto;
			margin-top: 4px;
		}

		/* Bagian Per Kelas / Jurusan */
		.kelas-section {
			margin-top: 14px;
		}
		.kelas-section.page-break-kelas {
			page-break-before: always;
			break-before: page;
			margin-top: 0;
		}
		.kelas-banner {
			display: flex;
			justify-content: space-between;
			align-items: center;
			background: #1e3a5f;
			color: #fff;
			padding: 7px 12px;
			border-radius: 5px 5px 0 0;
		}
		.kelas-banner-title {
			font-size: 12.5px;
			font-weight: 800;
			letter-spacing: 0.4px;
		}
		.kelas-banner-sub {
			font-size: 10px;
			color: #e2e8f0;
		}
		.kelas-banner-stats {
			display: flex;
			gap: 6px;
			font-size: 10px;
			font-weight: 600;
		}
		.kb-chip {
			padding: 2px 8px;
			border-radius: 99px;
			background: rgba(255,255,255,0.16);
			color: #fff;
		}
		.kb-chip.warn {
			background: #dc2626;
			color: #fff;
		}

		/* Tabel Siswa */
		table {
			width: 100%;
			border-collapse: collapse;
			margin-bottom: 8px;
		}
		thead {
			display: table-header-group;
		}
		tr {
			page-break-inside: avoid;
			break-inside: avoid;
		}
		th, td {
			border: 1px solid #cbd5e1;
			padding: 6px 7px;
			vertical-align: top;
			font-size: 10.5px;
		}
		th {
			background: #e2e8f0;
			color: #0f2942;
			font-weight: 700;
			text-align: left;
			font-size: 10px;
			text-transform: uppercase;
			letter-spacing: 0.25px;
		}
		tbody tr:nth-child(even) {
			background: #f8fafc;
		}
		tbody tr.row-absent {
			background: #fff5f5 !important;
		}
		th.center, td.center {
			text-align: center;
		}
		.col-username {
			font-family: "Consolas", "Courier New", monospace;
			font-size: 10px;
			color: #334155;
		}
		.student-name {
			font-weight: 700;
			color: #0f172a;
			font-size: 10.5px;
		}
		.student-class-tag {
			display: inline-block;
			margin-top: 3px;
			padding: 1px 5px;
			background: #e2e8f0;
			color: #334155;
			border-radius: 3px;
			font-size: 9px;
			font-weight: 600;
		}

		/* Jawaban Esai */
		.ans-list {
			display: flex;
			flex-direction: column;
			gap: 5px;
		}
		.ans-item {
			display: flex;
			gap: 6px;
			align-items: flex-start;
			padding-bottom: 5px;
			border-bottom: 1px dashed #e2e8f0;
		}
		.ans-item:last-child {
			padding-bottom: 0;
			border-bottom: none;
		}
		.ans-no {
			flex-shrink: 0;
			display: inline-block;
			font-weight: 800;
			color: #1e3a5f;
			min-width: 16px;
		}
		.ans-content {
			flex: 1;
		}
		.jawaban-text {
			white-space: pre-wrap;
			word-break: break-word;
			color: #1e293b;
		}
		.jawaban-kosong {
			color: #94a3b8;
			font-style: italic;
		}
		.ans-score-tag {
			display: inline-block;
			margin-left: 6px;
			padding: 0 5px;
			background: #ecfdf5;
			border: 1px solid #a7f3d0;
			color: #065f46;
			border-radius: 3px;
			font-size: 9px;
			font-weight: 700;
		}

		/* Status Tidak Hadir */
		.absent-box {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 4px 10px;
			background: #fee2e2;
			border: 1px solid #fecaca;
			border-radius: 4px;
			color: #991b1b;
			font-weight: 700;
			font-size: 10px;
		}
		.absent-note {
			font-weight: 400;
			color: #b91c1c;
			font-size: 9.5px;
			margin-left: 6px;
		}

		/* Footer per Kelas */
		.kelas-footer {
			display: flex;
			justify-content: space-between;
			align-items: flex-end;
			margin-top: 8px;
			margin-bottom: 14px;
			padding-top: 6px;
			font-size: 10px;
			color: #475569;
			page-break-inside: avoid;
			break-inside: avoid;
		}
		.sign-box {
			text-align: center;
			min-width: 170px;
		}
		.sign-space {
			height: 36px;
		}
		.sign-line {
			border-top: 1px solid #475569;
			padding-top: 3px;
			font-weight: 600;
			color: #1e293b;
		}

		.empty-state {
			text-align: center;
			padding: 34px;
			color: #64748b;
			border: 1px dashed #cbd5e1;
			border-radius: 5px;
		}

		@media print {
			@page {
				size: A4 portrait;
				margin: 10mm 9mm;
			}
			body {
				background: #fff !important;
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}
			.no-print {
				display: none !important;
			}
			.sheet {
				max-width: none;
				margin: 0;
				padding: 0;
				box-shadow: none;
				border-radius: 0;
			}
			.report-header h1 {
				font-size: 15px;
			}
			.meta-grid {
				font-size: 9.5px;
				padding: 6px 10px;
			}
			.soal-box {
				padding: 7px 10px;
				page-break-inside: avoid;
				break-inside: avoid;
			}
			th, td {
				font-size: 9.5px;
				padding: 4.5px 5.5px;
			}
			.col-username {
				font-size: 9px;
			}
			.student-name {
				font-size: 9.5px;
			}
		}
	</style>
</head>
<body>
	<div class="toolbar no-print">
		<div>
			<div class="toolbar-title">Pratinjau Cetak / PDF Jawaban Esai &mdash; <?php echo html_escape($nama_tes); ?></div>
			<div class="toolbar-sub">
				<?php echo count($kelas_groups); ?> Kelas &bull; <?php echo (int)$total_terdaftar; ?> Siswa Terdaftar (<?php echo (int)$jumlah_hadir; ?> Mengerjakan, <?php echo (int)$jumlah_tidak_hadir; ?> Tidak Hadir)
			</div>
		</div>
		<div class="toolbar-actions">
			<button type="button" class="btn btn-print" onclick="window.print()">Cetak / Simpan PDF (Ctrl+P)</button>
			<button type="button" class="btn btn-close" onclick="window.close()">Tutup</button>
		</div>
	</div>

	<div class="sheet">
		<div class="report-header">
			<div class="school-name">SMK NU Darussalam Srono &bull; Sistem Ujian CBT</div>
			<h1>LEMBAR REKAP JAWABAN ESAI PESERTA</h1>
			<div class="meta-grid">
				<div class="meta-item"><strong>Tes / Mapel:</strong><br><?php echo html_escape($nama_tes); ?></div>
				<div class="meta-item"><strong>Cakupan Kelas:</strong><br><?php echo html_escape($nama_grup); ?> (<?php echo count($kelas_groups); ?> tabel kelas)</div>
				<div class="meta-item"><strong>Tanggal Cetak:</strong><br><?php echo date('d/m/Y H:i'); ?> WIB</div>
				<div class="meta-item">
					<strong>Total Terdaftar:</strong>
					<span class="meta-pill pill-blue"><?php echo (int)$total_terdaftar; ?> Siswa</span>
				</div>
				<div class="meta-item">
					<strong>Mengerjakan:</strong>
					<span class="meta-pill pill-green"><?php echo (int)$jumlah_hadir; ?> Siswa</span>
				</div>
				<div class="meta-item">
					<strong>Tidak Hadir / Login:</strong>
					<span class="meta-pill pill-red"><?php echo (int)$jumlah_tidak_hadir; ?> Siswa</span>
				</div>
			</div>
		</div>

		<?php if(empty($kelas_groups)){ ?>
			<div class="empty-state">
				Tidak ada data peserta atau jawaban esai untuk filter yang dipilih.
			</div>
		<?php } else { ?>
			<?php if(!empty($soal_list)){ ?>
				<div class="soal-box">
					<div class="soal-box-label">Daftar Naskah Soal Esai (Urut Tetap No. 1 &ndash; <?php echo count($soal_list); ?>)</div>
					<?php foreach($soal_list as $s){ ?>
						<div class="soal-ref-item">
							<span class="soal-badge-num"><?php echo (int)$s['nomor']; ?></span>
							<div class="soal-ref-body"><?php echo $s['soal_detail']; ?></div>
						</div>
					<?php } ?>
				</div>
			<?php } ?>

			<?php
			$jml_soal = count($soal_list);
			foreach($kelas_groups as $k_idx => $kg){
				$break_cls = ($k_idx > 0) ? ' page-break-kelas' : '';
			?>
				<div class="kelas-section<?php echo $break_cls; ?>">
					<div class="kelas-banner">
						<div>
							<div class="kelas-banner-title">KELAS / JURUSAN: <?php echo html_escape($kg['grup_nama']); ?></div>
							<div class="kelas-banner-sub"><?php echo html_escape($nama_tes); ?></div>
						</div>
						<div class="kelas-banner-stats">
							<span class="kb-chip">Terdaftar: <?php echo (int)$kg['total_terdaftar']; ?></span>
							<span class="kb-chip">Mengerjakan: <?php echo (int)$kg['jumlah_hadir']; ?></span>
							<span class="kb-chip<?php echo ((int)$kg['jumlah_tidak_hadir'] > 0) ? ' warn' : ''; ?>">Tidak Hadir: <?php echo (int)$kg['jumlah_tidak_hadir']; ?></span>
						</div>
					</div>

					<table>
						<thead>
							<tr>
								<th class="center" style="width:28px;">No</th>
								<th style="width:82px;">Username</th>
								<th style="width:136px;">Nama Siswa</th>
								<th>Jawaban Esai Siswa <?php echo ($jml_soal > 0) ? '(Urut No. 1 &ndash; '.$jml_soal.')' : ''; ?></th>
								<th class="center" style="width:48px;">Nilai</th>
							</tr>
						</thead>
						<tbody>
							<?php $no = 1; foreach($kg['siswa'] as $sg){
								$is_absent = !$sg['hadir'];
								$total_str = $sg['ada_nilai'] ? rtrim(rtrim(number_format((float)$sg['total_nilai'], 2, '.', ''), '0'), '.') : '';
							?>
								<tr class="<?php echo $is_absent ? 'row-absent' : ''; ?>">
									<td class="center"><?php echo $no++; ?></td>
									<td class="col-username"><?php echo html_escape($sg['user_name']); ?></td>
									<td>
										<div class="student-name"><?php echo html_escape($sg['user_firstname']); ?></div>
										<span class="student-class-tag"><?php echo html_escape($sg['grup_nama']); ?></span>
									</td>
									<td>
										<?php if($is_absent){ ?>
											<div class="absent-box">
												<span>TIDAK HADIR / TIDAK MENGERJAKAN</span>
											</div>
											<span class="absent-note">(Siswa belum login / belum mengikuti sesi ujian ini)</span>
										<?php } else { ?>
											<div class="ans-list">
												<?php foreach($sg['answers'] as $ans){
													$n_str = $ans['sudah_koreksi'] ? rtrim(rtrim(number_format((float)$ans['nilai'], 2, '.', ''), '0'), '.') : '';
												?>
													<div class="ans-item">
														<span class="ans-no"><?php echo (int)$ans['nomor']; ?>.</span>
														<div class="ans-content">
															<?php if($ans['jawaban'] !== ''){ ?>
																<span class="jawaban-text"><?php echo html_escape($ans['jawaban']); ?></span>
															<?php } else { ?>
																<span class="jawaban-kosong">(Tidak dijawab)</span>
															<?php } ?>
															<?php if($n_str !== ''){ ?>
																<span class="ans-score-tag">Skor: <?php echo html_escape($n_str); ?></span>
															<?php } ?>
														</div>
													</div>
												<?php } ?>
											</div>
										<?php } ?>
									</td>
									<td class="center">
										<?php if($is_absent){ ?>
											<span style="color:#991b1b; font-weight:700;">&ndash;</span>
										<?php } else { ?>
											<strong><?php echo html_escape($total_str); ?></strong>
										<?php } ?>
									</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>

					<div class="kelas-footer">
						<div>
							<strong>Rekap <?php echo html_escape($kg['grup_nama']); ?>:</strong>
							<?php echo (int)$kg['total_terdaftar']; ?> Terdaftar &bull;
							<?php echo (int)$kg['jumlah_hadir']; ?> Mengerjakan &bull;
							<?php echo (int)$kg['jumlah_tidak_hadir']; ?> Tidak Hadir
						</div>
						<div class="sign-box">
							<div>Guru Mapel / Korektor,</div>
							<div class="sign-space"></div>
							<div class="sign-line">( ............................................ )</div>
						</div>
					</div>
				</div>
			<?php } ?>
		<?php } ?>
	</div>
</body>
</html>
