<style type="text/css">
	.cbt-confirm-wrap {
		max-width: 540px;
		margin: 0 auto 30px auto;
		padding: 18px 12px 0 12px;
	}
	.cbt-confirm-card {
		background: #ffffff;
		border-radius: 12px;
		border-top: 4px solid #f59e0b;
		box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
		padding: 22px 20px;
	}
	.cbt-confirm-header {
		text-align: center;
		margin-bottom: 18px;
		padding-bottom: 14px;
		border-bottom: 1px solid #e2e8f0;
	}
	.cbt-confirm-icon {
		width: 54px;
		height: 54px;
		border-radius: 50%;
		background: #fffbeb;
		color: #d97706;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 24px;
		margin: 0 auto 10px auto;
	}
	.cbt-confirm-title {
		font-size: 21px;
		font-weight: 800;
		color: #1f2d3d;
		margin: 0 0 4px 0;
	}
	.cbt-confirm-sub {
		font-size: 14.5px;
		color: #64748b;
		margin: 0;
	}
	.cbt-confirm-list {
		background: #f8fafc;
		border: 1px solid #e2e8f0;
		border-radius: 10px;
		padding: 6px 16px;
		margin-bottom: 18px;
	}
	.cbt-confirm-row {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 12px 0;
		border-bottom: 1px dashed #e2e8f0;
		gap: 12px;
	}
	.cbt-confirm-row:last-child {
		border-bottom: none;
	}
	.cbt-confirm-label {
		font-size: 14.5px;
		font-weight: 600;
		color: #64748b;
		flex-shrink: 0;
	}
	.cbt-confirm-val {
		font-size: 16px;
		font-weight: 800;
		color: #1e293b;
		text-align: right;
		word-break: break-word;
	}
	.cbt-token-box {
		background: #fffbeb;
		border: 1.5px solid #fcd34d;
		border-radius: 10px;
		padding: 14px 16px;
		margin-bottom: 18px;
		text-align: center;
	}
	.cbt-token-box label {
		display: block;
		font-size: 13.5px;
		font-weight: 800;
		color: #b45309;
		letter-spacing: 0.6px;
		margin-bottom: 8px;
	}
	.cbt-token-input {
		height: 50px;
		font-size: 19px;
		font-weight: 800;
		text-align: center;
		letter-spacing: 2px;
		border-radius: 8px;
		border: 1.5px solid #f59e0b;
	}
	.cbt-confirm-actions {
		display: flex;
		flex-direction: column;
		gap: 10px;
	}
	.cbt-btn-start {
		height: 54px;
		font-size: 17.5px;
		font-weight: 800;
		letter-spacing: 0.5px;
		border-radius: 10px !important;
		display: flex;
		align-items: center;
		justify-content: center;
		gap: 8px;
	}
	.cbt-btn-back {
		height: 46px;
		font-size: 15px;
		font-weight: 700;
		border-radius: 10px !important;
		display: flex;
		align-items: center;
		justify-content: center;
		gap: 6px;
		color: #475569;
	}
	@media (max-width: 600px) {
		.cbt-confirm-wrap {
			padding: 10px 0 0 0;
			margin-bottom: 18px;
		}
		.cbt-confirm-card {
			padding: 14px 12px;
			border-radius: 10px;
		}
		.cbt-confirm-header {
			margin-bottom: 12px;
			padding-bottom: 10px;
		}
		.cbt-confirm-icon {
			width: 40px;
			height: 40px;
			font-size: 18px;
			margin-bottom: 7px;
		}
		.cbt-confirm-title {
			font-size: 16.5px;
		}
		.cbt-confirm-sub {
			font-size: 12px;
		}
		.cbt-confirm-list {
			padding: 4px 11px;
			margin-bottom: 12px;
			border-radius: 8px;
		}
		.cbt-confirm-row {
			padding: 8px 0;
			gap: 8px;
		}
		.cbt-confirm-label {
			font-size: 12px;
		}
		.cbt-confirm-val {
			font-size: 13px;
		}
		.cbt-token-box {
			padding: 10px 12px;
			margin-bottom: 14px;
		}
		.cbt-token-box label {
			font-size: 12px;
			margin-bottom: 6px;
		}
		.cbt-token-input {
			height: 42px;
			font-size: 16px;
		}
		.cbt-btn-start {
			height: 44px;
			font-size: 14.5px;
			border-radius: 8px !important;
		}
		.cbt-btn-start i {
			font-size: 17px !important;
		}
		.cbt-btn-back {
			height: 38px;
			font-size: 13px;
			border-radius: 8px !important;
		}
	}
</style>

<div class="container">
	<div class="cbt-confirm-wrap">
		<?php echo form_open($url.'/lanjutkan_tes','id="form-lanjutkan-tes"'); ?>
		<input type="hidden" name="tes-id" id="tes-id" value="<?php if(!empty($tes_id)){ echo $tes_id; } ?>">
		<div class="cbt-confirm-card">
			<div class="cbt-confirm-header">
				<div class="cbt-confirm-icon">
					<i class="fa fa-key"></i>
				</div>
				<h1 class="cbt-confirm-title">Lanjutkan Ujian</h1>
				<p class="cbt-confirm-sub">Masukkan Token Ujian untuk melanjutkan sesi pengerjaan Anda</p>
			</div>

			<div id="form-pesan"></div>

			<div class="cbt-confirm-list">
				<div class="cbt-confirm-row">
					<span class="cbt-confirm-label">Nama Peserta</span>
					<span class="cbt-confirm-val"><?php if(!empty($nama)){ echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); } ?></span>
				</div>
				<div class="cbt-confirm-row">
					<span class="cbt-confirm-label">Mata Uji / Tes</span>
					<span class="cbt-confirm-val" style="color: #00733e;"><?php if(!empty($tes_nama)){ echo htmlspecialchars($tes_nama, ENT_QUOTES, 'UTF-8'); } ?></span>
				</div>
				<?php if(!empty($tes_detail)){ ?>
				<div class="cbt-confirm-row">
					<span class="cbt-confirm-label">Deskripsi</span>
					<span class="cbt-confirm-val"><?php echo htmlspecialchars($tes_detail, ENT_QUOTES, 'UTF-8'); ?></span>
				</div>
				<?php } ?>
			</div>

			<div class="cbt-token-box">
				<label for="token">MASUKKAN TOKEN UJIAN</label>
				<input type="text" name="token" id="token" class="form-control cbt-token-input" placeholder="Ketik Token dari Pengawas" autocomplete="off" style="text-transform: uppercase;">
			</div>

			<div class="cbt-confirm-actions">
				<button type="submit" id="btn-tambah-simpan" class="btn btn-warning btn-block btn-flat cbt-btn-start">
					<i class="fa fa-play-circle" style="font-size: 20px;"></i> LANJUTKAN KERJAKAN
				</button>
				<a href="<?php echo site_url('tes_dashboard'); ?>" class="btn btn-default btn-block btn-flat cbt-btn-back">
					<i class="fa fa-arrow-left"></i> Kembali ke Daftar Ujian
				</a>
			</div>
		</div>
		</form>
	</div>
</div><!-- /.container -->

<script type="text/javascript">
    $(function () {
        $('#form-lanjutkan-tes').submit(function(){
            $("#modal-proses").modal('show');
            $.ajax({
                    url:"<?php echo site_url().'/'.$url; ?>/lanjutkan_tes",
                    type:"POST",
                    data:$('#form-lanjutkan-tes').serialize(),
                    cache: false,
                    timeout: 10000,
                    success:function(respon){
                        var obj = $.parseJSON(respon);
                        if(obj.status==1){
                            $("#modal-proses").modal('hide');
                            $('#form-pesan').html('');
                            window.location.reload();
                        }else{
                            $("#modal-proses").modal('hide');
                            $('#form-pesan').html(pesan_err(obj.pesan));
                        }
                    },
                    statusCode: {
                        500: function(respon) {
                            $("#modal-proses").modal('hide');
                            $('#form-pesan').html(pesan_err('Terjadi kesalahan pada Tes. Silahkan hubungi petugas.'));
                        }
                    },
                    error: function(xmlhttprequest, textstatus, message) {
                        if(textstatus==="timeout") {
                            $("#modal-proses").modal('hide');
                            notify_error("Gagal melanjutkan Tes, Halaman akan di Refresh !");
                            setInterval(function() {
                                window.location.reload();
                            }, 4000);
                        }else{
                            $("#modal-proses").modal('hide');
                            notify_error(textstatus);
							setInterval(function() {
                                window.location.reload();
                            }, 1000);
                        }
                    }
            });
            return false;
        });
    });
</script>