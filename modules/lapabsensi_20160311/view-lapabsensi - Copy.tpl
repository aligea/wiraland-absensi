<div class="page-header">
  <h1>Laporan Absensi</h1>
</div>
<form class="form-inline" id="frmlaporan" name="frmlaporan" method="post" action="javascript:return;">
<div class="container-fluid">
<div class="row">
  <div class="input-group">
    <input type="text" placeholder="Tgl.Mulai (dd-mm-yyyy)" title="Tanggal mulai" id="tglmulai" name="tglmulai" class="form-control datepicker " value="01-{date('m-Y')}" />
    <span class="input-group-btn">
    <button type="button" class="btn btn-default btn-flat" onclick="$('#tglmulai').focus();"><i class="fa fa-calendar"></i></button>
    </span> </div>
  <div class="input-group">
    <input type="text" placeholder="Tgl.Akhir (dd-mm-yyyy)" title="Tanggal akhir" id="tglakhir" name="tglakhir" class="form-control datepicker " value="{date('t-m-Y')}"  />
    <span class="input-group-btn">
    <button type="button" class="btn btn-default btn-flat" onclick="$('#tglakhir').focus();"><i class="fa fa-calendar"></i></button>
    </span> </div>
  <button type="button" class="btn" title="Search" onclick="fetchLaporan();"><i class="fa fa-search"></i> Lihat</button>
  <button type="button" class="btn" title="Print" onclick="printLaporan();"><i class="fa fa-print"></i> Print</button>
  <button type="button" class="btn" title="Export" onclick="exportdata();"><i class="fa fa-download"></i> Export xls</button>
</div>
<div class="row">
<button type="button" class="btn btn-default" onclick="viewlap('1')">Lap 1</button>
</div>
</div>
</form>
<div class="table-responsive" id="viewdata">
  <hr />
  <div class="lap" id="lap_1">
  <!--<span>Hanya preview saja</span>-->
  <h3>Parameter : range tgl(dari-sampai), proyek</h3>
  <div>Proyek : GPT</div>
  <div>Tgl : 01-12-2015 / 06-12-2015</div>
  <table class="table table-bordered" id="tabeldata">
    <thead>
      <tr>
        <th width="10">No.</th>
        <th>Karyawan</th>
        <th>Shift / Jam Kerja</th>
        <th>Total Durasi Jam Kerja</th>
        <th>Total Durasi Jam Lembur</th>
        <th>Total Durasi Hari Kerja</th>
      </tr>
    </thead>
    <tbody>
      <tr class="main" onclick="$('#submain_1').toggle()" title="Click to see detail">
        <td>1.</td>
        <td>E-001 - Ali Bangun Gea</td>
        <td>Senin-Sabtu(Pagi-Sore) (08:00 - 17:00)</td>
        <td style="text-align:right;">40 jam</td>
        <td style="text-align:right;">0 menit</td>
        <td style="text-align:right;">5 hari</td>
      </tr>
      <tr class="sub" id="submain_1">
        <td>&nbsp;</td>
        <td colspan="5">
        	<table class="table table-hover table-bordered">
            <thead>
                <tr>
                  <th>Tgl.</th>
                  <th>Checkin</th>
                  <th>Checkout</th>
                  <th>Durasi Jam Kerja</th>
                  <th>Durasi Jam Lembur</th>
                  <th>Durasi Hari Lembur</th>
                </tr>
            </thead>
            <tbody>
              <tr>
                <td>2015-12-01</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
              <tr>
                <td>2015-12-02</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
              <tr>
                <td>2015-12-03</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
              <tr>
                <td>2015-12-04</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
              <tr>
                <td>2015-12-05</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
            </tbody>
            </table>
        </td>
      </tr>
    
      <tr class="main" onclick="$('#submain_2').toggle()" title="Click to see detail">
        <td>2.</td>
        <td>E-002 - Anji Drive</td>
        <td>Senin-Sabtu(Pagi-Sore) (08:00 - 17:00)</td>
        <td style="text-align:right;">40 jam</td>
        <td style="text-align:right;">0 menit</td>
        <td style="text-align:right;">5 hari</td>
      </tr>
      <tr class="sub" id="submain_2">
        <td>&nbsp;</td>
        <td colspan="5">
        	<table class="table table-hover table-bordered">
            <thead>
                <tr>
                  <th>Tgl.</th>
                  <th>Checkin</th>
                  <th>Checkout</th>
                  <th>Durasi Jam Kerja</th>
                  <th>Durasi Jam Lembur</th>
                  <th>Durasi Hari Lembur</th>
                </tr>
            </thead>
            <tbody>
              <tr>
                <td>2015-12-01</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
              <tr>
                <td>2015-12-02</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
              <tr>
                <td>2015-12-03</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
              <tr>
                <td>2015-12-04</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
              <tr>
                <td>2015-12-05</td>
                <td>08:15</td>
                <td>17:43</td>
                <td style="text-align:right;">8 jam</td>
                <td style="text-align:right;">0 menit</td>
                <td style="text-align:right;">1 hari</td>
              </tr>
            </tbody>
            </table>
        </td>
      </tr>
    </tbody>
    <tfoot>
    </tfoot>
  </table>
  </div>
</div>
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
	  url : '{$baseurl}/laptransjurnal/view-data',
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
	var pageURL = '{$baseurl}/laptransjurnal/print?'+$('#frmlaporan').serialize();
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
    window.location = "{$baseurl}/laptransjurnal/export?" + $('#frmlaporan').serialize() + "&namafile=" + namafile;
  }
}

</script>
