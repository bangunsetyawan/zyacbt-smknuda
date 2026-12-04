<!-- Content Header (Page header) -->
<section class="content-header">
	<h1>
		Hasil Tes
		<small>Hasil tes, menghapus hasil tes, mengunci tes, membuka kunci, dan menambah waktu tes</small>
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
            <div class="box">
                <div class="box-header with-border">
                    <div class="box-title">Filter Hasil</div>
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
								<span class="help-block" id="info-waktu">Rentang waktu peserta saat memulai Tes</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
						<div class="form-group">
                            <label class="col-sm-4 control-label">Status Peserta</label>
                            <div class="col-sm-8">
                                <select name="pilih-status" id="pilih-status" class="form-control input-sm">
                                    <option value="mengerjakan">Peserta Mengerjakan Tes</option>
									<option value="tidak">Peserta Belum Mengerjakan Tes</option>
                                </select>
                            </div>
                        </div>
						<div class="form-group">
                            <label class="col-sm-4 control-label">Keterangan Peserta</label>
                            <div class="col-sm-8">
                                <input type="text" name="pilih-keterangan" id="pilih-keterangan" placeholder="Keterangan Peserta Tes" class="form-control input-sm" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Urutkan</label>
                            <div class="col-sm-8">
                                <select name="pilih-urutkan" id="pilih-urutkan" class="form-control input-sm">
                                    <option value="tertinggi">Nilai Tertinggi</option>  
                                    <option value="terendah">Nilai Terendah</option>
                                    <option value="waktu">Waktu Tes</option>
                                    <option value="nama">Nama User</option>
                                    <option value="tes">Tes</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="button" id="btn-pilih" class="btn btn-primary pull-right"><span>Pilih</span></button>
                </div>
            </div>
        </div>
    </div>
	<div class="row">
        <?php echo form_open($url.'/edit_tes','id="form-edit"'); ?>
        <div class="col-xs-12">
			<div class="box">
				<div class="box-header with-border">
					<div class="box-title">Daftar Hasil Tes</div>
                    <div class="box-tools pull-right">
                        <button type="button" id="btn-refresh-hasil" class="btn btn-default btn-xs" onclick="refresh_table()" title="Muat ulang data tabel tanpa reload halaman"><i class="fa fa-refresh"></i> Refresh Tabel</button>
                        <button type="button" class="btn btn-success btn-xs" onclick="export_excel()" style="margin-left:4px;"><i class="fa fa-file-excel-o"></i> Export ke Excel</button>
                    </div>
				</div><!-- /.box-header -->

                <div class="box-body">
                    <input type="hidden" name="edit-pilihan" id="edit-pilihan">
					<table id="table-hasil" class="table table-bordered table-hover">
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
                        <tbody>
                            <tr>
                                <td> </td>
                                <td> </td>
                                <td> </td>
                                <td> </td>
                                <td> </td>
                                <td> </td>
                                <td> </td>
                                <td> </td>
                                <td> </td>
                            </tr>
                        </tbody>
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
</section><!-- /.content -->



<script lang="javascript">
    function refresh_table(){
        $('#table-hasil').dataTable().fnReloadAjax();
    }

    function detail_tes(tesuser_id){
        window.open("<?php echo site_url().'/manager/tes_hasil_detail'; ?>/index/"+tesuser_id);
    }

    function export_excel(){
        var tes = $('#pilih-tes').val();
        var group = $('#pilih-group').val();
        var waktu = $('#pilih-rentang-waktu').val();
        var urutkan = $('#pilih-urutkan').val();
		var status = $('#pilih-status').val();
		var keterangan = $('#pilih-keterangan').val();

        window.open("<?php echo site_url().'/'.$url; ?>/export/"+tes+"/"+group+"/"+waktu+"/"+urutkan+"/"+status+"/"+keterangan, "_self");
    }

    var TES_LIST_DATA = <?php echo !empty($tes_list_json) ? $tes_list_json : '[]'; ?>;
    var RENTANG_SEMUA = "<?php echo !empty($rentang_semua) ? htmlspecialchars($rentang_semua, ENT_QUOTES, 'UTF-8') : ''; ?>";
    var isUpdatingFilter = false;

    function rebuild_tes_dropdown(hari, keepSelectedId){
        var $sel = $('#pilih-tes');
        var prevVal = (typeof keepSelectedId !== 'undefined' && keepSelectedId !== null) ? String(keepSelectedId) : 'semua';
        $sel.empty();
        $sel.append($('<option>', { value: 'semua', text: 'Semua Tes' }));

        var grouped = {};
        var groupOrder = [];
        var foundPrev = (prevVal === 'semua');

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
                $og.append($('<option>', {
                    value: it.id,
                    text: it.nama + ' (' + it.jml + ' peserta)'
                }));
            }
            $sel.append($og);
        }

        $sel.val(foundPrev ? prevVal : 'semua').trigger('change.select2');
    }

    $(function(){
        if($.fn.select2){
            $('#pilih-tes').select2({ width: '100%', placeholder: 'Pilih atau ketik nama mapel...' });
            $('#pilih-group').select2({ width: '100%', placeholder: 'Pilih atau ketik nama kelas...' });
        }

        $('#pilih-rentang-waktu').daterangepicker({timePicker: true, timePickerIncrement: 10, format: 'YYYY-MM-DD H:mm'});

        $('#pilih-rentang-waktu').on('apply.daterangepicker', function(){
            $('.btn-hari-filter').removeClass('btn-primary active').addClass('btn-default');
            $('#check').val('0');
            refresh_table();
        });

        $('.btn-hari-filter').click(function(){
            var hari = $(this).data('hari');
            $('.btn-hari-filter').removeClass('btn-primary active').addClass('btn-default');
            $(this).removeClass('btn-default').addClass('btn-primary active');

            isUpdatingFilter = true;
            if(hari === 'semua'){
                if(RENTANG_SEMUA){
                    $('#pilih-rentang-waktu').val(RENTANG_SEMUA);
                }
            }else{
                $('#pilih-rentang-waktu').val(hari + ' 00:00 - ' + hari + ' 23:59');
            }
            rebuild_tes_dropdown(hari, 'semua');
            isUpdatingFilter = false;

            $('#check').val('0');
            refresh_table();
        });

		$("#pilih-status").change(function(){
            if($('#pilih-status').val()=='mengerjakan'){
				$('#info-waktu').html('Rentang waktu peserta saat memulai Tes');
			}else{
				$('#info-waktu').html('Rentang waktu Tes dilaksanakan sesuai di Daftar Tes');
			}
            if(!isUpdatingFilter){
                $('#check').val('0');
                refresh_table();
            }
        });

        $('#pilih-tes, #pilih-group, #pilih-urutkan').change(function(){
            if(!isUpdatingFilter){
                $('#check').val('0');
                refresh_table();
            }
        });

        $('#pilih-keterangan').keypress(function(e){
            if(e.which == 13){
                e.preventDefault();
                $('#check').val('0');
                refresh_table();
            }
        });
		
        $('#btn-pilih').click(function(){
            $('#check').val('0');
            refresh_table();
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
                $(':checkbox').each(function() {
                    this.checked = true;
                });
                $('#check').val('1');
            }else{
                $(':checkbox').each(function() {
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
                            refresh_table();
                            $("#modal-proses").modal('hide');
                            $("#modal-waktu").modal('hide');
                            notify_success(obj.pesan);
                        }else{
                            $("#modal-proses").modal('hide');
                            notify_error(obj.pesan);
                        }
                    }
            });
            return false;
        });

        $('#table-hasil').DataTable({
                  "paging": true,
                  "iDisplayLength":50,
                  "bProcessing": true,
                  "bServerSide": true, 
                  "searching": true,
                  "oLanguage": {
                      "sProcessing": "Memuat data hasil tes...",
                      "sSearch": "Cari (Siswa / Mapel / Kelas):"
                  },
                  "aoColumns": [
    					{"bSearchable": false, "bSortable": false, "sWidth":"20px"},
    					{"bSearchable": false, "bSortable": false},
                        {"bSearchable": false, "bSortable": false},
                        {"bSearchable": false, "bSortable": false},
                        {"bSearchable": false, "bSortable": false},
                        {"bSearchable": false, "bSortable": false},
                        {"bSearchable": false, "bSortable": false},
    					{"bSearchable": false, "bSortable": false, "sWidth":"150px"},
                        {"bSearchable": false, "bSortable": false, "sWidth":"20px"}],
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
                  }
         });          
    });
</script>