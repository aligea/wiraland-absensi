<?php /* Smarty version Smarty-3.0.8, created on 2016-03-19 16:06:58
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/lapabsensi/view-lapabsensi.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1824456ed16b2ab6c39-82542144%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '70a586c2dd358e992e765c607ff7c2aa72adc058' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/lapabsensi/view-lapabsensi.tpl',
      1 => 1458378414,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1824456ed16b2ab6c39-82542144',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h1>Laporan Absensi</h1>
</div>
<form class="form-inline" id="frmlaporan" name="frmlaporan" method="post" action="javascript:return;">
<div class="container-fluid">
<div class="row">
	<select id="id_company" name="id_company" class="form-control">
		<?php  $_smarty_tpl->tpl_vars['company'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacompany')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['company']->key => $_smarty_tpl->tpl_vars['company']->value){
?>
		  	<option value="<?php echo $_smarty_tpl->tpl_vars['company']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['company']->value['kode'];?>
-<?php echo $_smarty_tpl->tpl_vars['company']->value['nama'];?>
</option>
		<?php }} ?>  
	</select>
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
<div class="row">
  <div class="input-group">
    <input type="text" placeholder="Tgl.Mulai (dd-mm-yyyy)" title="Tanggal mulai" id="tglmulai" name="tglmulai" class="form-control datepicker " value="01-<?php echo date('m-Y');?>
" />
    <span class="input-group-btn">
    <button type="button" class="btn btn-default btn-flat" onclick="$('#tglmulai').focus();"><i class="fa fa-calendar"></i></button>
    </span> </div>
  <div class="input-group">
    <input type="text" placeholder="Tgl.Akhir (dd-mm-yyyy)" title="Tanggal akhir" id="tglakhir" name="tglakhir" class="form-control datepicker " value="<?php echo date('t-m-Y');?>
"  />
    <span class="input-group-btn">
    <button type="button" class="btn btn-default btn-flat" onclick="$('#tglakhir').focus();"><i class="fa fa-calendar"></i></button>
    </span> </div>
	<select id="type_view" name="type_view" class="form-control">
		<option value="summary">-- Data Summary --</option>
		<option value="detail">-- Data Detail --</option>
	</select>

  <button type="button" class="btn" title="Search" onclick="fetchLaporan();"><i class="fa fa-search"></i> Lihat</button>
  <button type="button" class="btn" title="Print" onclick="printLaporan();"><i class="fa fa-print"></i> Print</button>
  <button type="button" class="btn" title="Export" onclick="exportdata();"><i class="fa fa-download"></i> Export xls</button>
</div>


</div>
</form>
<div class="table-responsive" id="viewdata"></div>

<style>
	tr.sub{
	display:none;
	}
	tr.main{
	cursor:pointer;
	}
	.sub .table thead th {
	    background-color: #fff !important;
	}
</style>

<script>
$(document).ready(function(){
	var id_company = $('#id_company').val(); 
	$('#id_divisi').empty().append('<option value="">-- Pilih Divisi --</option>');
	$('#id_jabatan').empty().append('<option value="">-- Pilih Jabatan --</option>');
	
	$('#id_company').change(getreturn);	
	getreturn();
})
$('.lap').hide();
function viewlap(id){
	$('.lap').hide();
	$('#lap_'+id).toggle();
}
function fetchLaporan(){
var res = $('#tglmulai').val().split('-');
var tgl = parseInt(res[0]);
if(tgl != 1){
  alert('Tanggal mulai harus diisi dengan awal bulan');
  return false;
}
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lapabsensi/view-data',
	  data : $('#frmlaporan').serialize(),
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    //toastr["error"](response.statusText);
	  },
	  success: function(response){
	    $('#viewdata').html(response);
	  }	
	});
}
function printLaporan() {
	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lapabsensi/print?'+$('#frmlaporan').serialize();
	var title = 'Cetak Order';
	var w = 841;
	var h = 1189;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	popupWindow.addEventListener('load', this.print);
	popupWindow.focus();
}
function exportdata(){
  var namafile = prompt('Masukkan nama file : ');
  if(namafile != null){
    window.location = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lapabsensi/export?" + $('#frmlaporan').serialize() + "&namafile=" + namafile;
  }
}



var getreturn = function getreturn(){
	var id_company = $('#id_company').val(); 
	$('#id_divisi').empty().append('<option value="">-- Pilih Divisi --</option>');
	$('#id_jabatan').empty().append('<option value="">-- Pilih Jabatan --</option>');
	if (id_company != "") {
		$.ajax({
		  type : 'POST',
		  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lapabsensi/data-divisi-jabatan',
		  data : {
		  	"id_company" : id_company 
		  },
		  beforeSend : function(){
		    $('#loader').show();
		  },
		  complete : function(){
		    $('#loader').hide();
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

$('#id_company').change(getreturn);

</script>
