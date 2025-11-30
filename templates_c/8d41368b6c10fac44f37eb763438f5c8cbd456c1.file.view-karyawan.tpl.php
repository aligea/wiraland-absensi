<?php /* Smarty version Smarty-3.0.8, created on 2016-03-10 16:51:44
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/karyawan/view-karyawan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2177056e143b0880248-94782119%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8d41368b6c10fac44f37eb763438f5c8cbd456c1' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/karyawan/view-karyawan.tpl',
      1 => 1457603501,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2177056e143b0880248-94782119',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<div class="page-header">
  <h3>DATA KARYAWAN</h3>
</div>
<form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >

<div class="row">
<div class="col-md-6">
	<div class="row">
    <div class="col-sm-4">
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
    <div class="col-sm-4">
		<select id="id_divisi" name="id_divisi" class="form-control">
			<option value="">-- Pilih Divisi --</option>
			<?php  $_smarty_tpl->tpl_vars['company'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacompany')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['company']->key => $_smarty_tpl->tpl_vars['company']->value){
?>
			  	<option value=""></option>
			<?php }} ?>  
		</select>
    </div>
    <div class="col-sm-4">
		<select id="id_jabatan" name="id_jabatan" class="form-control">
			<option value="">-- Pilih Jabatan --</option>
			<?php  $_smarty_tpl->tpl_vars['company'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacompany')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['company']->key => $_smarty_tpl->tpl_vars['company']->value){
?>
			  	<option value=""></option>
			<?php }} ?>  
		</select>
    </div>
    
	</div>
</div>
<div class="col-md-6" align="right">  
      <button type="button" class="btn btn-success" title="Add - Klik untuk tambah data ini." onclick="tambahdata()" ><i class="fa fa-plus"></i></button>
      <button type="button" onclick="editSelectedItems()" class="btn btn-warning" title="Edit - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-pencil"></i></button>
      <button type="button" onclick="deleteSelectedItems()" class="btn btn-danger" title="Hapus - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-trash-o"></i></button>

</div>
</div>

  <div class="row">
    <div class="col-md-4">
		      <select name="jumlahbaris" id="jumlahbaris" class="form-control input-100">
		        <option value="25" selected="selected">25</option>
		        <option value="50">50</option>
		        <option value="150">150</option>
		      </select>
              
		<button type="button" onclick="downloadSelectedItem()" class="btn btn-default" title="Download QR Code" ><i class="fa fa-cloud-download"></i>QRCode</button>
		<button type="button" onclick="print_kartu()" class="btn btn-default" title="Print Kartu - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-print"></i> Cetak Kartu</button>
    </div>
    <div class="col-md-8">
      <div class="row">
        <div class="col-md-4">
      <select name="pilihfilter" class="form-control" id="pilihfilter">
        <option value="" selected="selected">--Pilih Filter--</option>
        <option value="A.kodekaryawan">Kode Karyawan</option>
        <option value="A.nama">Nama</option>
        <option value="A.noktp">No.KTP</option>
        <option value="A.telp">Telp</option>
        <option value="A.alamat">Alamat</option>
      </select>
        </div>
        <div class="col-md-8">
      <div class="input-group">
      <input name="cari" type="text" id="cari" class="form-control" placeholder="Pilih lalu ketik disini...">
      <span class="input-group-btn">
      	<button type="submit" class="btn btn-default" title="Search" onclick="izydata(1);return false"><i class="fa fa-search"></i></button>
        <button type="button" class="btn btn-info" title="Refresh" onclick="$('#pilihfilter').val('');$('#cari').val('');izydata(1);return false;" ><i class="fa fa-refresh"></i></button>
        <button type="button" class="btn" title="Export" onclick="exportdata();"><i class="fa fa-download"></i> Export xls</button>
        <button type="button" class="btn " title="Cetak data karyawan" onclick="printdata();"><i class="fa fa-print"></i> Print</button>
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
          <th>Company</th>
          <th>Divisi</th>
          <th>Kode Karyawan</th>
          <th>Nama</th>
          <th>Jabatan</th>
          <th>Shift kerja</th>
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
<script type="text/javascript">
$(document).ready(function() {
	//izydata(0);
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

	var id_company = $('#id_company').val(); 
	$('#id_divisi').empty().append('<option value="">-- Pilih Divisi --</option>');
	$('#id_jabatan').empty().append('<option value="">-- Pilih Jabatan --</option>');
	
	$('#id_company').change(getreturn);
	$('#id_divisi').change(izydata);
	$('#id_jabatan').change(izydata);
	
	
	getreturn();
});

function izydata(id) {
	var myData = $('#frmpage').serialize();
	
	$.ajax({
		type : "POST",
		url : "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/karyawan/data",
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
					action += ' <a title="Edit" href="javascript:editdata('+item.id+')" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a> ';
					action += ' <a title="Hapus" href="javascript:hapusdata('+item.id+')" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a> ';

					var tr1 = '<tr id="baris_'+item.id+'">';
					var field = "";
					field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
					field += '<td>'+item.company+'</td>';
					field += '<td>'+item.divisi+'</td>';
					field += '<td>'+item.kodekaryawan+'</td>';
					field += '<td>'+item.nama+'</td>';
					field += '<td>'+item.jabatan+'</td>';
					field += '<td>'+item.namashift+'</td>';
					field += '<td style="text-align:right;">'+action+'</td>';
					var tr2 = "</tr>";

					$("#tabeldata tbody").append(tr1 + field + tr2);
					no++;
				});
			}

			if (json.databody == "") {
				$("#tabeldata tbody").append('<tr><td colspan="8" style="text-align:center;">No available data.</td></tr>');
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
/karyawan/edit/'+items[key].value);
	  }
	  
	});
}
function downloadSelectedItem(){
	var items = $('.check-baris:checked');
	if(items.length == 0){
	  alert("Pilih/centang salah satu data pada checkbox terlebih dahulu.");
	  return;
	}
	var itemToDownload = [];
	$.each(items, function(key, value){
	  itemToDownload.push(items[key].value);
	});
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/karyawan/query-download-selected-items',
	  data : {
	    'dataid' : itemToDownload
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
	  	location.href = response;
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
/karyawan/query-delete-selected-items',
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
/karyawan/query-delete',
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
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/karyawan/add', 'Tambah Karyawan');
}

function editdata(id) {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/karyawan/edit/'+id, 'Edit Karyawan');
}


function print_kartu(){

	var items = $('.check-baris:checked');
	if(items.length == 0){
	  alert("Pilih/centang salah satu data pada checkbox terlebih dahulu.");
	  return;
	}
	var konfirm = confirm('Yakin Print data yg dicentang?');
	if(!konfirm){
	  return;
	}
	
	var itemToPrint = [];
	$.each(items, function(key, value){
	  itemToPrint.push(items[key].value);
	});


	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/karyawan/print-kartu?id='+JSON.stringify(itemToPrint);
	var title = title;
	var w = 841;
	var h = 1189;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, '', 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	popupWindow.addEventListener('load', this.print);
	popupWindow.focus();
}

function exportdata(){
  var namafile = prompt('Masukkan nama file : ');
  if(namafile != null){
    window.location = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/karyawan/export?" + $('#frmpage').serialize() + "&namafile=" + namafile;
  }
}

function getreturn(){
	var id_company = $('#id_company').val(); 
	$('#id_divisi').empty().append('<option value="">-- Pilih Divisi --</option>');
	$('#id_jabatan').empty().append('<option value="">-- Pilih Jabatan --</option>');
	if (id_company != "") {
		$.ajax({
		  type : 'POST',
		  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/karyawan/data-divisi-jabatan',
		  data : {
		  	"id_company" : id_company 
		  },
		  beforeSend : function(){
		    $('#loader').show();
		  },
		  complete : function(){
		    $('#loader').hide();
			izydata(0);
		  },
		  error : function(r){
		    //toastr["error"](response.statusText);
		  },
		  success: function(r){
		    var json = jQuery.parseJSON(r);
		    if (json != null) {
				$.each(json.data_divisi, function(m, item) {
					$('#id_divisi').append('<option value="'+item.id+'">'+item.kode+'-'+item.nama+'</option>');
				});
				$.each(json.data_jabatan, function(m, item) {
					$('#id_jabatan').append('<option value="'+item.id+'">'+item.kode+'-'+item.nama+'</option>');
				});
			}

		  }	
		});
	};
};
function printdata(){
	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/karyawan/print?'+$('#frmpage').serialize();
	var title = title;
	var w = 841;
	var h = 1189;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, '', 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	popupWindow.addEventListener('load', this.print);
	popupWindow.focus();
}

</script> 
