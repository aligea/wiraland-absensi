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
<title>LOG ABSENSI KARYAWAN</title>
</head>
<body>
<div class="container" id="wrapper">

<div class="item-post" id="">
  <div class="row">
    <div class="col-xs-8">
      <div class="row" >
        
        <div class="col-xs-12">
          <h3>{$data.company}</h3>
          <div class="baris">
          	<span class="kolom1">Kode Karyawan</span> 
            <span class="kolom2">: {$data.kodekaryawan}</span>
          </div>
          <div class="baris">
            <span class="kolom1">Nama</span> 
            <span class="kolom2">: {$data.namakaryawan}</span>
          </div>
          <div class="baris">
            <span class="kolom1">Divisi</span> 
            <span class="kolom2">: {$data.kode_divisi} - {$data.nama_divisi}</span>
          </div>
          <div class="baris">
            <span class="kolom1">Jabatan</span> 
            <span class="kolom2">: {$data.kode_jabatan} - {$data.nama_jabatan}</span>
          </div>
          <div class="baris">
          	<span class="kolom1">Jam kerja</span> 
            <span class="kolom2">: {$data.namashift} [{$data.jam_masuk} - {$data.jam_pulang}]</span>
          </div>

           <h3>LOG ABSENSI</h3>
          <div class="baris">
            <span class="kolom1">Tanggal</span> 
            <span class="kolom2">: {date('d-M-y', strtotime({$data.log_tanggal}))}<!--[tanggal keluar gaji]--></span>
          </div>
          <div class="baris">
            <span class="kolom1">Jenis Log</span> 
            <span class="kolom2">: <span class="label label-{$data.log_tipeClass}">{$data.log_tipe}</span> <span class="label label-{$data.insertbyClass}">{$data.insertby}</span></span>
          </div>
          <div class="baris">
            <span class="kolom1">Jam</span> 
            <span class="kolom2">: {$data.jam}</span>
          </div>
          <div class="baris">
            <span class="kolom1">Status</span> 
            <span class="kolom2">: {if ($data.is_ontime == 1)} <span class="label label-primary">Ontime</span> {else} <span class="label label-danger">Terlambat</span> {/if}</span>
          </div>
        
        </div>
      </div>
    </div>
    <div class="col-xs-4" align="center">
      <div><img src="{fix_url($data.imagekaryawan)}" class="img-responsive img-thumbnail" /> Pas photo</div>
      <div><img src="{fix_url($data.image)}" class="img-responsive img-thumbnail" /> Foto log absensi</div>
    </div>

  </div>
  <div class="row">
    <div class="col-xs-12">
      <div class="row" >
        <div class="col-xs-12">
         
        </div>
      </div>
      <div class="clearfix"><hr></div>
    
    
    </div>
  </div>
</div>

</div>

<script src="{$baseurl}/assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script>
$(document).ready(function(){
	console.log($('#item1').height());
});
</script>

</body>
</html>
