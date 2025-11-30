<div class="page-header">
<h1>Laporan Transaksi Per Kategori</h1>
</div>

<form class="form-inline" id="frmlaporan" name="frmlaporan" method="post" action="javascript:return;">
          <div class="input-group">
          <input type="text" placeholder="Tgl.Mulai (dd-mm-yyyy)" title="Tanggal mulai" id="tglmulai" name="tglmulai" class="form-control datepicker " value="01-{date('m-Y')}" />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tglmulai').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>

          <div class="input-group">
          <input type="text" placeholder="Tgl.Akhir (dd-mm-yyyy)" title="Tanggal akhir" id="tglakhir" name="tglakhir" class="form-control datepicker " value="{date('t-m-Y')}"  />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tglakhir').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>

<select id="kodekategori" name="kodekategori" class="form-control">
{foreach from=$datakategori item=data}
  <option value="{$data.kodekategori}">{$data.kodekategori} - {$data.namakategori}</option>
{/foreach}  
</select>

<button type="button" class="btn" title="Search" onclick="fetchLaporan(1);"><i class="fa fa-search"></i> Lihat</button>
<button type="button" class="btn" title="Print" onclick="printLaporan(1);"><i class="fa fa-print"></i> Print</button>
<button type="button" class="btn" title="Export" onclick="exportdata(1);"><i class="fa fa-download"></i> Export xls</button>

</form>

<div class="table-responsive" id="viewdata">
<hr />
<div class="">
<div class="lap" id="A001">
<h4>Rekapitulasi A001 - Kategori Truk</h4>
<table class="table table-bordered table-hover">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Transaksi</th>
    <th>Total Debit</th>
    <th>Total Kredit</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td>1.</td>
    <td>Bayar Parkir (2 transaksi)</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">150,000</td>
  </tr>
  <tr>
    <td>2.</td>
    <td>Pembayaran Invoice (3 transaksi)</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">300,000</td>
  </tr>
</tbody>
<tfoot>
  <tr class="warning">
    <td colspan="2">Total A001 - Kategori Truk</td>
    <td style="text-align:right;">Rp. 0</td>
    <td style="text-align:right;">Rp. 450,000</td>
  </tr>
</tfoot>
</table>

</div>

<div class="lap" id="A002">
<h4>Rekapitulasi A002 - Kategori Kontainer</h4>
<table class="table table-bordered table-hover">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Transaksi</th>
    <th>Total Debit</th>
    <th>Total Kredit</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td>1.</td>
    <td>Bayar Parkir B (2 transaksi)</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">100,000</td>
  </tr>
  <tr>
    <td>2.</td>
    <td>Penerimaan Uang Jasa Pengiriman Barang (3 transaksi)</td>
    <td style="text-align:right;">3,000,000</td>
    <td style="text-align:right;">-</td>
  </tr>

</tbody>
<tfoot>
  <tr class="warning">
    <td colspan="2">Total A002 - Kategori Kontainer</td>
    <td style="text-align:right;">Rp. 3,000,000</td>
    <td style="text-align:right;">Rp. 100,000</td>
  </tr>
</tfoot>
</table>

</div>

<div class="lap" id="A003">
<h4>Rekapitulasi A003 - Kategori operasional kantor</h4>
<table class="table table-bordered table-hover">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Transaksi</th>
    <th>Total Debit</th>
    <th>Total Kredit</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td>1.</td>
    <td>Pemasukan Dana (1 transaksi)</td>
    <td style="text-align:right;">2,500,000</td>
    <td style="text-align:right;">-</td>
  </tr>
  <tr>
    <td>2.</td>
    <td>Pulsa HP Kantor (1 transaksi)</td>
    <td style="text-align:right;">-</td>
    <td style="text-align:right;">200,000</td>
  </tr>

</tbody>
<tfoot>
  <tr class="warning">
    <td colspan="2">Total A003 - Kategori operasinal kantor</td>
    <td style="text-align:right;">Rp. 2,500,000</td>
    <td style="text-align:right;">Rp. 200,000</td>
  </tr>
</tfoot>
</table>

</div>

</div>
</div>

<script>
$(document).ready(function(){
  $('.lap').hide();
  var kod = $("#kodekategori option:selected").text();

});
function exportdata(){
  var namafile = prompt('Masukkan nama file : ');
  if(namafile != null){
    window.location = "{$baseurl}/laptransperkategori/export?" + $('#frmlaporan').serialize() + "&namafile=" + namafile;
  }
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
	  url : '{$baseurl}/laptransperkategori/view-data',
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
	var pageURL = '{$baseurl}/laptransperkategori/print?'+$('#frmlaporan').serialize();
	var title = 'Cetak Order';
	var w = 841;
	var h = 1189;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	popupWindow.addEventListener('load', this.print);
	popupWindow.focus();
}

</script>