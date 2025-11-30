<?php /* Smarty version Smarty-3.0.8, created on 2016-02-19 12:14:58
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/lapabsensiperkaryawan/view-lapabsensiperkaryawan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:505656c6a4d2c74941-73198787%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '24652c798640634131a32c378788bf213862461f' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/lapabsensiperkaryawan/view-lapabsensiperkaryawan.tpl',
      1 => 1455854259,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '505656c6a4d2c74941-73198787',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h1>Laporan Absensi per Karyawan</h1>
</div>
<form class="form-inline" id="frmlaporan" name="frmlaporan" method="post" action="javascript:return;">
<div class="container-fluid">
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
  <div class="input-group">
              <input type="text" placeholder="Tulis kode karyawan / tekan tombol disebelah" class="validate[required] form-control" id="kodekaryawan" name="kodekaryawan" data-prompt-position="topLeft">
              <span class="input-group-btn">
                <button onclick="browseKaryawan()" class="btn btn-default btn-flat" type="button"><i class="fa fa-folder-open"></i> browse</button>
              </span>
              </div>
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
/lapabsensiperkaryawan/view-data',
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
function browseKaryawan() {
	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/browse-karyawan';
	var title = 'Cetak Order';
	var w = 900;
	var h = 500;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	popupWindow.selectedObj = function(kodekaryawan){
	  $('#kodekaryawan').val(kodekaryawan);
	  popupWindow.close();
	}
	popupWindow.focus();
}
function printLaporan() {
	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lapabsensiperkaryawan/print?'+$('#frmlaporan').serialize();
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
/lapabsensiperkaryawan/export?" + $('#frmlaporan').serialize() + "&namafile=" + namafile;
  }
}

</script>
