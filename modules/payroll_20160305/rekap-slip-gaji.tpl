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
<title>REKAPITULASI SLIP GAJI {$data.header.kode}</title>
</head>
<body>
<div class="container" id="wrapper">
  <div class="row">
    <div class="col-xs-8">
      <div class="row">
        <div class="col-xs-3" style="padding-top:20px;"><img src="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.logo)}" class="img-responsive" /></div>
        <div class="col-xs-9">
          <h3>{$allsettings.nama}</h3>
          <div><em>{$allsettings.alamat}</em></div>
          <div><em>Telp. {$allsettings.telpon}</em></div>
          <div><em>Email. {$allsettings.email}</em></div>
        </div>
      </div>
    </div>
    <div class="col-xs-4" align="center">
      <h3>PENGGAJIAN</h3>
      </div>
  </div>
  <hr>
<div class="row">
<div class="col-xs-6">
<div class="baris">
  <span class="kolom1">Proyek</span>
  <span class="kolom2">: {$data.header.nama_company}</span>
</div>
<div class="baris">
  <span class="kolom1">Tanggal</span>
  <span class="kolom2">: {date('d-M-y', strtotime($data.header.tanggal))}</span>
</div>
</div>
<div class="col-xs-6">
<div class="baris">
  <span class="kolom1">Ref.Penggajian</span>
  <span class="kolom2">: {$data.header.kode}</span>
</div>
<div class="baris">
  <span class="kolom1">Periode</span>
  <span class="kolom2">: {date('Y/m/d', strtotime($data.header.range_tanggal_mulai))} - {date('Y/m/d', strtotime($data.header.range_tanggal_akhir))}</span>
</div>
</div>
</div>

<br>

<div class="row">
<div class="col-xs-12">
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
{$totalgaji = 0}
{foreach from=$data.detail item=detail}
  <tr>
    <td>&nbsp;</td>
    <td>{$detail.nama_karyawan}</td>
    <td>{$detail.nama_divisi}</td>
    <td>{$detail.nama_jabatan}</td>
    <td class="text-right">Rp.{number_format($detail.ukph)}</td>
    <td class="text-right">{number_format($detail.tdk)} hari</td>
    <td class="text-right">{pembilang_waktu_jam_menit($detail.tdl)}</td>
    <td class="text-right">Rp.{number_format($detail.tul)}</td>
    <td class="text-right">Rp.{number_format($detail.tgth)}</td>
  </tr>
  {$totalgaji = $totalgaji + $detail.tgth}
{/foreach}
</tbody>
<tfoot>
  <tr>
    <td colspan="8" class="text-right">Total</td>
    <td class="text-right">Rp.{number_format($totalgaji)}</td>
  </tr>
</tfoot>
</table>
</div>
</div>


<div class="page-header">
	<h3>Rekapitulasi Slip Gaji Karyawan</h3>
</div>
<div class="row">
<div class="col-xs-8">
<table class="table table-condensed table-bordered">
<thead>
  <tr>
    <th width="1">No</th>
    <th>Divisi</th>
    <th>Jlh.Karyawan</th>
    <th>Total.Penggajian</th>
  </tr>
</thead>

<tbody>
  <!--<tr>
    <td>1</td>
    <td>Dinding Batas Lahan</td>
    <td class="text-right">2</td>
    <td class="text-right">Rp.580,000</td>
  </tr>-->
{$no = 1}
{$totalsum = 0}
{$totalkar = 0}
{foreach from=$data.summary item=summary}  
  <tr>
    <td>{$no}</td>
    <td>{$summary.nama_divisi}</td>
    <td class="text-right">{number_format($summary.jlhkaryawan)}</td>
    <td class="text-right">{number_format($summary.total)}</td>
  </tr>
  {$totalsum = $totalsum + $summary.total}
  {$totalkar = $totalkar + $summary.jlhkaryawan}
  {$no = $no + 1}
{/foreach}
</tbody>
<tfoot>
  <tr>
    <td colspan="2" class="text-right">Total</td>
    <td class="text-right">{number_format($totalkar)}</td>
    <td class="text-right">Rp.{number_format($totalsum)}</td>
  </tr>
</tfoot>
</table>
</div>
</div>


<div class="row">
<div class="col-xs-4" align="center">
  <div>Paraf 1,</div>
     <br><br><br>
    <div>(_________________)</div>
    <div>Admin</div>
</div>
<div class="col-xs-4" align="center">
  <div>Paraf 2,</div>
     <br><br><br>
    <div>(_________________)</div>
    <div>Mandor</div>
</div>
<div class="col-xs-4" align="center">
  <div>Paraf 3,</div>
     <br><br><br>
    <div>(_________________)</div>
    <div>HR Recuitment</div>
</div>
</div>

<div class="row" style="margin-top:20px;">
<div class="col-xs-4" align="center">
  <div>Paraf 4,</div>
     <br><br><br>
    <div>(_________________)</div>
    <div>SM Proyek</div>
</div>
<div class="col-xs-4" align="center">
  <div>Paraf 5,</div>
     <br><br><br>
    <div>(_________________)</div>
    <div>Direktur</div>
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
