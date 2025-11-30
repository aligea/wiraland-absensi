<?php /* Smarty version Smarty-3.0.8, created on 2015-11-21 10:13:03
         compiled from "E:\xampp-php5.4\htdocs\chinhuat\app/modules/laptransjurnal/view-laptransjurnal.tpl" */ ?>
<?php /*%%SmartyHeaderCode:23068564fe13f84c772-50879119%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd954710a4b31f1dec377fae5db3e2cb852a46468' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\chinhuat\\app/modules/laptransjurnal/view-laptransjurnal.tpl',
      1 => 1448075564,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '23068564fe13f84c772-50879119',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
<h1>Laporan Transaksi Jurnal</h1>
</div>

<form class="form-inline" id="frmlaporan" name="frmlaporan" method="post" action="javascript:return;">
          <div class="input-group">
          <input type="text" placeholder="Tgl.Mulai (dd-mm-yyyy)" title="Tanggal mulai" id="tglmulai" name="tglmulai" class="form-control datepicker " value="01-<?php echo date('m-Y');?>
" />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tglmulai').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>

          <div class="input-group">
          <input type="text" placeholder="Tgl.Akhir (dd-mm-yyyy)" title="Tanggal akhir" id="tglakhir" name="tglakhir" class="form-control datepicker " value="<?php echo date('t-m-Y');?>
"  />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tglakhir').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>

<button type="button" class="btn" title="Search" onclick="fetchLaporan();"><i class="fa fa-search"></i> Lihat</button>
<button type="button" class="btn" title="Print" onclick="printLaporan();"><i class="fa fa-print"></i> Print</button>
<button type="button" class="btn" title="Export" onclick="exportdata();"><i class="fa fa-download"></i> Export xls</button>

</form>

<div class="table-responsive" id="viewdata">
<hr /> <!--<span>Hanya preview saja</span>-->
<table class="table table-bordered table-hover" id="tabeldata">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Tanggal</th>
    <th>Transaksi</th>
    <th>Debit</th>
    <th>Kredit</th>
    <th>Saldo</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td>1.</td>
    <td>2015-11-01</td>
    <td>Saldo awal</td>
    <td style="text-align:right;">0</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">0</td>
  </tr>
  <tr>
    <td>2.</td>
    <td>2015-11-06</td>
    <td>001/XI/15 - A003 - Pemasukan Dana</td>
    <td style="text-align:right;">2,500,000</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">2,500,000</td>
  </tr>
  <tr>
    <td>3.</td>
    <td>2015-11-07</td>
    <td>002/XI/15 - A003 - Pulsa HP Kantor</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">200,000</td>
    <td style="text-align:right;">2,300,000</td>
  </tr>
  <tr>
    <td>4.</td>
    <td>2015-11-07</td>
    <td>003/XI/15 - A001 - Bayar Parkir</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">100,000</td>
    <td style="text-align:right;">2,200,000</td>
  </tr>
  <tr>
    <td>5.</td>
    <td>2015-11-09</td>
    <td>004/XI/15 - A001 - Bayar Parkir</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">50,000</td>
    <td style="text-align:right;">2,150,000</td>
  </tr>
  <tr>
    <td>6.</td>
    <td>2015-11-11</td>
    <td>005/XI/15 - A001 - Pembayaran Invoice</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">50,000</td>
    <td style="text-align:right;">2,100,000</td>
  </tr>
  <tr>
    <td>7.</td>
    <td>2015-11-11</td>
    <td>006/XI/15 - A001 - Pembayaran Invoice</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">150,000</td>
    <td style="text-align:right;">1,950,000</td>
  </tr>
  <tr>
    <td>8.</td>
    <td>2015-11-11</td>
    <td>007/XI/15 - A001 - Pembayaran Invoice</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">100,000</td>
    <td style="text-align:right;">1,850,000</td>
  </tr>
  <tr>
    <td>9.</td>
    <td>2015-11-12</td>
    <td>008/XI/15 - A002 - Bayar Parkir B</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">25,000</td>
    <td style="text-align:right;">1,825,000</td>
  </tr>
  <tr>
    <td>10.</td>
    <td>2015-11-12</td>
    <td>009/XI/15 - A002 - Bayar Parkir B</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">75,000</td>
    <td style="text-align:right;">1,750,000</td>
  </tr>
  <tr>
    <td>11.</td>
    <td>2015-11-20</td>
    <td>010/XI/15 - A002 - Penerimaan Uang Jasa Pengiriman Barang</td>
    <td style="text-align:right;">1,500,000</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">3,250,000</td>
  </tr>
  <tr>
    <td>12.</td>
    <td>2015-11-20</td>
    <td>011/XI/15 - A002 - Penerimaan Uang Jasa Pengiriman Barang</td>
    <td style="text-align:right;">1,000,000</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">4,250,000</td>
  </tr>
  <tr>
    <td>13.</td>
    <td>2015-11-21</td>
    <td>012/XI/15 - A002 - Penerimaan Uang Jasa Pengiriman Barang</td>
    <td style="text-align:right;">500,000</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">4,750,000</td>
  </tr>
</tbody>
<tfoot>
  <tr class="warning">
    <td colspan="3">Total / Saldo Akhir</td>
    <td style="text-align:right;">Rp. 5,500,000</td>
    <td style="text-align:right;">Rp. 750,000</td>
    <td style="text-align:right;">Rp. 4,750,000</td>
  </tr>
</tfoot>
</table>
</div>

<script>
$(document).ready(function(){
  $('#tabeldata').hide();
});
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
/laptransjurnal/view-data',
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
/laptransjurnal/print?'+$('#frmlaporan').serialize();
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
/laptransjurnal/export?" + $('#frmlaporan').serialize() + "&namafile=" + namafile;
  }
}

</script>