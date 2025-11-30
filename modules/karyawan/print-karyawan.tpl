<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" />
<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" media="print" />

<link rel="shortcut icon" href="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}" />
<link rel="icon" type="image/png" href="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}'/>
<link rel="icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />
<link rel="shortcut icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />

<link rel="stylesheet" href="{$baseurl}/assets/bootstrap/css/bootstrap.min.css">
<title>Data Karyawan</title>
</head>
<body>
<div class="container">
  <div class="row">
    <div class="col-xs-8">
          <h3>{$allsettings.nama}</h3>
          <div><em>{$allsettings.alamat}</em></div>
          <div><em>Telp. {$allsettings.telpon}</em></div>
          <div><em>Email. {$allsettings.email}</em></div>
    </div>
    <div class="col-xs-4" align="center">
      <h3>Data Karyawan</h3>
  </div>
  <div class="row">
    <div class="col-xs-12">
      <div class="clearfix">
        <hr>
      </div>
      <div class="table-responsive">

<table class="table table-bordered">
  <thead>
    <tr>
    	<th width="1">No.</th>
        <th>Company</th>
        <th>Divisi</th>
        <th>Jabatan</th>
        <!--<th>Shift-Kerja</th>-->
        <th>Karyawan</th>
    </tr>
  </thead>
  <tbody>
  {$no = 1}
  {foreach from=$data_karyawan item=karyawan}
  	<tr>
    	<td>{$no}</td>
        <td>{$karyawan.company}</td>
        <td>{$karyawan.divisi}</td>
        <td>{$karyawan.jabatan}</td>
        <!--<td>{$karyawan.namashift} {$karyawan.jam_masuk} - {$karyawan.jam_pulang}</td>-->
        <td>{$karyawan.nama} / {$karyawan.kodekaryawan}</td>
    </tr>
    {$no =  $no + 1}
  {/foreach}  
  </tbody>
  <tfoot></tfoot>
</table>


      <div class="text-right" style="font-size:9px;font-style:italic;">Dicetak pada : {date('Y-m-d H:i:s')}</div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
