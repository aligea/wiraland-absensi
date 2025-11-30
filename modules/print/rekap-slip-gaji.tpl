<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" />
<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" media="print" />
<link rel="shortcut icon" href="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}" />
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
<link rel="icon" type="image/png" href="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}'/>
<link rel="icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />
<link rel="shortcut icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />
<link rel="stylesheet" href="{$baseurl}/assets/bootstrap/css/bootstrap.min.css">
<title>REKAPITULASI SLIP GAJI</title>
</head>
<body>
<div class="container" id="wrapper">
<div class="page-header">
	<h3>Rekapitulasi Slip Gaji Karyawan</h3>
</div>

<div class="row">
<div class="col-xs-6">
<div class="baris">
  <span class="kolom1">Proyek</span>
  <span class="kolom2">: Arta Mega Bizpark</span>
</div>
<div class="baris">
  <span class="kolom1">Tanggal</span>
  <span class="kolom2">: {date('d-M-y', strtotime('2016-01-16'))} <!--[tanggal keluar gaji]--></span>
</div>
</div>
<div class="col-xs-6">
<div class="baris">
  <span class="kolom1">Ref.Penggajian</span>
  <span class="kolom2">: P.16/I/01<!--[kode penggajian]--> </span>
</div>
<div class="baris">
  <span class="kolom1">Periode</span>
  <span class="kolom2">: 2016/01/09 - 2016/01/15 <!--[range tanggal karyawan digaji]--></span>
</div>
</div>
</div>

<br>

<div class="table-responsive">
<table class="table table-condensed table-bordered">
<thead>
  <tr>
    <th width="10">Paraf</th>
    <th>Karyawan</th>
    <th>Divisi</th>
    <th>Jabatan</th>
    <th>Upah per hari</th>
    <th>Durasi Kerja</th>
    <th>Total Durasi Lembur</th>
    <th>Total Upah Lembur</th>
    <th>Total Gaji</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td>&nbsp;</td>
    <td>Eka Yuniar Rahayu</td>
    <td>Jalan Kompleks Beton & Pavling</td>
    <td>Tukang Kaco Semen</td>
    <td>Rp.90,000</td>
    <td>6 hari</td>
    <td>1 jam, 5 menit</td>
    <td>Rp.32,500</td>
    <td>Rp.362,500</td>
  </tr>
</tbody>
<tfoot>
</tfoot>
</table>
</div>

<div class="row">
<div class="col-xs-4" align="center">
	<div>Paraf 1,</div>
     <br><br><br>
    <div>(_________________)</div>
</div>
<div class="col-xs-4" align="center">
	<div>Paraf 2,</div>
     <br><br><br>
    <div>(_________________)</div>
</div>
<div class="col-xs-4" align="center">
	<div>Paraf 3,</div>
     <br><br><br>
    <div>(_________________)</div>
</div>
</div>


<br>
<div class="text-right" style="font-size:9px;font-style:italic;">Dicetak pada : {date('Y-m-d H:i:s')}</div>
</div>

<script src="{$baseurl}/assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script>
$(document).ready(function(){
	console.log($('#item1').height());
});
</script>

</body>
</html>
