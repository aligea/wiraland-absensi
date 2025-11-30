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
<title>Laporan Absensi Perkaryawan</title>
</head>
<body>
<div class="container">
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
      <h3>Lap. Absensi Perkaryawan</h3>
      <strong>Periode : </strong>{$tglmulai} / {$tglakhir} </div>

  </div>
  <div class="row">
    <div class="col-xs-12">
    
    </div>
  </div>
  <div class="row">
    <div class="col-xs-12">
      <div class="clearfix">
        <hr>
      </div>
      <div class="table-responsive"> {include file= "modules/lapabsensiperkaryawan/viewdata-lapabsensiperkaryawan.tpl"} </div>
    </div>
  </div>
</div>
</body>
</html>
