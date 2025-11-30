<?php /* Smarty version Smarty-3.0.8, created on 2016-02-19 13:20:10
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/logabsensi/view-logabsensi.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2290656c6b41a6dbc49-34058679%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1ab44806e7740a04a25610711e9268050385b503' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/logabsensi/view-logabsensi.tpl',
      1 => 1455862799,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2290656c6b41a6dbc49-34058679',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<div class="page-header">
  <h3>LOG ABSENSI KARYAWAN</h3>
</div>
<form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >
<div class="row">
<div class="col-md-6" align="right">   
<div class="row">
  <div class="col-xs-8"> 
      <div class="row">
        <div class="col-xs-6">
          <div class="input-group">
          <input type="text" placeholder="Tgl.Mulai (dd-mm-yyyy)" title="Tanggal mulai" id="tglmulai" name="tglmulai" class="form-control datepicker " value="<?php echo date('d-m-Y');?>
"  />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tglmulai').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>
        </div>
        <div class="col-xs-6">
          <div class="input-group">
          <input type="text" placeholder="Tgl.Akhir (dd-mm-yyyy)" title="Tanggal akhir" id="tglakhir" name="tglakhir" class="form-control datepicker " value="<?php echo date('d-m-Y');?>
"  />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tglakhir').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>
        </div>
      </div>
  </div>        
  <div class="col-xs-4">
    <select id="log_tipe" name="log_tipe" class="form-control">
      <option value="">-- Semua --</option>
      <option value="checkin">CheckIn</option>
      <option value="checkout">CheckOut</option>
    </select>
  </div>
</div>

</div>
<div class="col-md-6" align="right">
      <button type="button" class="btn btn-success" title="Add - Klik untuk tambah data ini." onclick="tambahdata()" ><i class="fa fa-plus"></i></button>
      <button type="button" onclick="deleteSelectedItems()" class="btn btn-danger" title="Hapus - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-trash-o"></i></button>

</div>
</div>

  <div class="row">
    <div class="col-md-6">
    <div class="row">
      <div class="col-xs-3">
      <select name="jumlahbaris" id="jumlahbaris" class="form-control">
        <option value="25" selected="selected">25</option>
        <option value="50">50</option>
        <option value="150">150</option>
      </select>
      </div>
      <div class="col-xs-9">
	      <select id="id_company" name="id_company" class="form-control ">
		      <?php  $_smarty_tpl->tpl_vars['company'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('companyuser')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['company']->key => $_smarty_tpl->tpl_vars['company']->value){
?>
		      	<option value="<?php echo $_smarty_tpl->tpl_vars['company']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['company']->value['kode'];?>
-<?php echo $_smarty_tpl->tpl_vars['company']->value['nama'];?>
</option>
		      <?php }} ?>  
	      </select>
      </div>
    </div>
    </div>
    <div class="col-md-6">
      <div class="row">
        <div class="col-md-4">
      <select name="pilihfilter" class="form-control" id="pilihfilter">
        <option value="" selected="selected">--Pilih Filter--</option>
        <option value="B.nama">Nama Karyawan</option>
        <option value="B.kodekaryawan">Kode Karyawan</option>
      </select>
        </div>
        <div class="col-md-8">
      <div class="input-group">
      <input name="cari" type="text" id="cari" class="form-control" placeholder="Pilih lalu ketik disini...">
      <span class="input-group-btn">
      	<button type="submit" class="btn btn-default" title="Search" onclick="izydata(1);return false"><i class="fa fa-search"></i></button>
        <button type="button" class="btn btn-info" title="Refresh" onclick="$('#pilihfilter').val('');$('#cari').val('');izydata(1);return false;" ><i class="fa fa-refresh"></i></button>
        <button type="button" class="btn" title="Export" onclick="exportdata();"><i class="fa fa-download"></i> Export xls</button>

      </span>
      </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="table-responsive">
    <table class="table table-striped table-bordered tabelview table-hover table-condensed" id="tabeldata">
      <thead id="head1">
        <tr>
          <th width="1"><input id="checkall-baris" type="checkbox" onchange="$('.check-baris').prop('checked', $(this).prop('checked'));"></th>
          <th colspan="2">Tanggal</th>
          <th>Jam</th>
          <th>Shift Kerja</th>
          <th>Company</th>
          <th>Kode</th>
          <th>Nama</th>
          <th>Ket.</th>
          <th style="width:100px;" >Action</th>
        </tr>
      </thead>
      <tbody id="barisnomor1">
      </tbody>
    </table>
  </div>
  <div class="row">
    <div class="col-md-6"><div class="form-control">Total : <span id="jumlahdata">0</span> records</div></div>
    <div class="col-md-6" align="right">
      <button class="btn btn-gebo" name="butfirst" id="butfirst">First</button>
      <button name="butprev" id="butprev" class="btn btn-gebo">Previous</button>
      Page
      <input type="text" name="halaman" id="halaman" class="input-100 form-control" value="1" />
      / <span class="jumlahhalaman">1</span>
      <button class="btn btn-gebo" name="butnext" id="butnext">Next</button>
      <button name="butlast" id="butlast" class="btn btn-gebo">Last</button>
    </div>
  </div>
</form>

<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content box">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirm</h4>
      </div>
      <div class="modal-body">

      </div>    
      <div class="overlay" id="loader-modal" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
    </div>
  </div>
</div>

<!-- Modal -->
<?php $_template = new Smarty_Internal_Template(($_smarty_tpl->getVariable('basepath')->value)."/modules/logabsensi/add-logabsensi-modal.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<script type="text/javascript">
$(document).ready(function() {
	izydata(0);
	$("#butnext").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		tambahhalaman = parseInt($("#halaman").val()) + 1;
		$("#halaman").val(tambahhalaman);

		if (jumlahhalaman == tambahhalaman) {
			$("#butnext").attr("disabled", "disabled");
			$("#butlast").attr("disabled", "disabled");
			$("#butprev").removeAttr("disabled", "disabled");
			$("#butfirst").removeAttr("disabled", "disabled");
		} else {
			$("#butprev").removeAttr("disabled", "disabled");
			$("#butfirst").removeAttr("disabled", "disabled");
		}
		izydata(1);
		return false;
	});

	$("#butprev").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		kuranghalaman = parseInt($("#halaman").val()) - 1;
		$("#halaman").val(kuranghalaman);

		if (kuranghalaman == 1) {
			$("#butprev").attr("disabled", "disabled");
			$("#butfirst").attr("disabled", "disabled");
			$("#butnext").removeAttr("disabled", "disabled");
			$("#butlast").removeAttr("disabled", "disabled");
		} else {
			$("#butnext").removeAttr("disabled", "disabled");
			$("#butlast").removeAttr("disabled", "disabled");
		}
		izydata(1);
		return false;
	});

	$("#butfirst").click(function() {
		$("#halaman").val("1");
		$("#butfirst").attr("disabled", "disabled");
		$("#butprev").attr("disabled", "disabled");
		$("#butnext").removeAttr("disabled", "disabled");
		$("#butlast").removeAttr("disabled", "disabled");
		izydata(1);
		return false;
	});

	$("#butlast").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		$("#halaman").val(jumlahhalaman);
		$("#butnext").attr("disabled", "disabled");
		$("#butlast").attr("disabled", "disabled");
		$("#butfirst").removeAttr("disabled", "disabled");
		$("#butprev").removeAttr("disabled", "disabled");
		izydata(1);
		return false;
	});

	$("#jumlahbaris").change(function() {
		no = $("#jumlahbaris").val();
		izydata(0);
		return false;
	});
	
});

function izydata(id) {
	var myData = $('#frmpage').serialize();
	
	$.ajax({
		type : "POST",
		url : "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/data",
		data : myData,
		datatype : "json",
		beforeSend : function(){
		  $("#loader").fadeIn("fast");
		},
		complete : function(){
		  $("#loader").fadeOut("fast");
		},
		success : function(r) {	
			

			var json = jQuery.parseJSON(r);

			// Heading -- no need heading

			// Data
			$("#tabeldata tbody").html("");
			no = 1;

			if (json.databody != null) {
				$.each(json.databody, function(m, item) {
					var action = '';
					action += ' <a title="Lihat Detail" href="javascript:detail_modal('+item.id+')" class="btn btn-default btn-xs"><i class="fa fa-eye"></i></a> ';
					//action += ' <a title="Edit" href="javascript:editdata('+item.id+')" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a> ';
					action += ' <a title="Hapus" href="javascript:hapusdata('+item.id+')" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a> ';
					
					
					var keterangan, classKeterangan;
					if(item.log_tipe == 'checkin'){
						if(item.is_ontime == 1){
							keterangan = 'Masuk ontime';
							classKeterangan = '';
						}else{
							keterangan = 'Telat Masuk';
							classKeterangan = 'danger';
						}
					}else{
						if(item.is_ontime == 1){
							keterangan = 'Pulang ontime';
							classKeterangan = '';
						}else{
							keterangan = 'Pulang lebih awal';
							classKeterangan = 'danger';
						}
					}
					

					var tr1 = '<tr id="baris_'+item.id+'" class="text-'+classKeterangan+'" title="'+keterangan+'" >';
					var field = "";
					var insertBy = (item.is_by_device == 1)? 'device' : 'manual';
					var log_tipeClass = (item.log_tipe == 'checkin')? 'primary' : 'danger';
					var insertbyClass = (insertBy == 'device')? 'default' : 'warning';
					
					field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
					field += '<td>'+item.hari+'</td>';
					field += '<td>'+item.tanggal+'</td>';
					field += '<td>'+item.jam+'</td>';
					field += '<td>('+item.jam_masuk+' - '+item.jam_pulang+')</td>';
					field += '<td>'+item.company+'</td>';
					field += '<td>'+item.kodekaryawan+'</td>';
					field += '<td>'+item.namakaryawan+'</td>';
					field += '<td><span class="label label-'+log_tipeClass+'">'+item.log_tipe+'</span> <span class="label label-'+insertbyClass+'">'+insertBy+'</span></td>';
					field += '<td style="text-align:right;">'+action+'</td>';
					var tr2 = "</tr>";

					$("#tabeldata tbody").append(tr1 + field + tr2);
					no++;
				});
			}

			if (json.databody == "") {
				$("#tabeldata tbody").append('<tr><td colspan="10" style="text-align:center;">No available data.</td></tr>');
			}

			// Pagination
			$(".jumlahhalaman").html(json.datasetting.jumlahhalaman);
			$("#jumlahdata").html(json.datasetting.jumlahdata);
			if (parseInt(json.datasetting.jumlahhalaman) <= 1 || parseInt(json.datasetting.jumlahhalaman) == parseInt($("#halaman").val())) {
				$("#butnext").attr("disabled", "disabled");
				$("#butlast").attr("disabled", "disabled");
			} else {
				$("#butnext").removeAttr("disabled");
				$("#butlast").removeAttr("disabled");
			}
			if (parseInt($("#halaman").val()) == 1) {
				$("#butprev").attr("disabled", "disabled");
				$("#butfirst").attr("disabled", "disabled");
			} else {
				$("#butprev").removeAttr("disabled");
				$("#butfirst").removeAttr("disabled");
			}
		}
	});
}

function editSelectedItems(){
	var items = $('.check-baris:checked');
	if(items.length == 0){
	  alert("Pilih/centang salah satu data pada checkbox terlebih dahulu.");
	  return;
	}
	var konfirm = confirm('Edit di tab baru ?');	
	$.each(items, function(key, value){
	  if(!konfirm){
	    editdata(items[key].value);
	  }else{
	    window.open('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/edit/'+items[key].value);
	  }
	  
	});
}
function deleteSelectedItems(){
	var items = $('.check-baris:checked');
	if(items.length == 0){
	  alert("Pilih/centang salah satu data pada checkbox terlebih dahulu.");
	  return;
	}
	var konfirm = confirm('Yakin hapus data yg dicentang?');
	if(!konfirm){
	  return;
	}
	
	var itemToDelete = [];
	$.each(items, function(key, value){
	  itemToDelete.push(items[key].value);
	});

	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/query-delete-selected-items',
	  data : {
	    'dataid' : itemToDelete
	  },
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    toastr["error"](response.statusText);
	  },
	  success: function(response){
	    var result = $.trim(response);
		if(response == 'berhasil'){
		  toastr["success"]("Berhasil di hapus.");
		  
		  $.each(itemToDelete, function(k,v){
		  	$('#baris_'+v).slideUp();
		  });
		  izydata(1);
		}else{
		  toastr["error"](response);
		}
	  }
	});	
}
function hapusdata(id) {
	var konfirm = confirm('Yakin hapus data ini?');
	if(!konfirm) return;
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/query-delete',
	  data : {
	    'id' : id
	  },
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    toastr["error"](response.statusText);
	  },
	  success: function(response){
	    var result = $.trim(response);
		if(response == 'berhasil'){
		  toastr["success"]("Berhasil di hapus.");
		  $('#baris_'+id).slideUp();
		  izydata(1);
		}else{
		  toastr["error"](response);
		}
	  }
	});
}

function tambahdata() {
	$('#myModalForm').modal({
		show : true,
		backdrop : false
	});
	return;
	//ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/add', 'Tambah Log Absensi');
}

function editdata(id) {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/edit/'+id, 'Edit Log Absensi');
}

function exportdata(){
  var namafile = prompt('Masukkan nama file : ');
  if(namafile != null){
    window.location = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/export?" + $('#frmpage').serialize() + "&namafile=" + namafile;
  }
}

// function detail(id){
// 	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/detail/'+id;
// 	var title = 'Cetak Order';
// 	var w = 841;
// 	var h = 1189;
// 	var left = (screen.width / 2) - (w / 2);
// 	var top = (screen.height / 2) - (h / 2);
// 	var popupWindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
// 	// popupWindow.addEventListener('load', this.print);
// 	popupWindow.focus();
// }

function detail_modal(id){
	$("#modal").modal("show");
	$("#modal .modal-title").text("Detail log absensi");
	$('#modal .modal-body').load("<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/detail/" + id);
}

</script> 
