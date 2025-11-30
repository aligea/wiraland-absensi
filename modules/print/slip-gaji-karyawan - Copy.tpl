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
<title>SLIP GAJI KARYAWAN</title>
</head>
<body>
<div class="container" id="wrapper">

<div class="item-post" id="">
  <div class="row">
    <div class="col-xs-8">
      <div class="row" >
        <div class="col-xs-3" style="padding-top:20px;"><img src="{$baseurl}/image/resize?h=100&w=100&file=[baseurlroot]/images/pasphoto1.jpg" class="img-responsive" /></div>
        <div class="col-xs-9">
          <h3>ARTA MEGA BIZPARK</h3>
          <div class="baris">
          	<span class="kolom1">Kode Karyawan</span> 
            <span class="kolom2">: K122</span>
          </div>
          <div class="baris">
          	<span class="kolom1">Nama</span> 
            <span class="kolom2">: Eka Yuniar Rahayu</span>
          </div>
          <div class="baris">
          	<span class="kolom1">Jam kerja</span> 
            <span class="kolom2">: Pagi-Sore (Senin-Sabtu) [08:30 - 17:00]</span>
          </div>
        
        </div>
      </div>
    </div>
    <div class="col-xs-4">
      <h3>SLIP GAJI</h3>
          <div class="baris">
          	<span class="kolom1">Tanggal</span> 
            <span class="kolom2">: {date('d-M-y', strtotime('2016-01-16'))}<!--[tanggal keluar gaji]--></span>
          </div>
          <div class="baris">
          	<span class="kolom1">Referensi</span> 
            <span class="kolom2">: P.16/I/01 <!--[kode penggajian]--></span>
          </div>
          <div class="baris">
          	<span class="kolom1">Total</span> 
            <span class="kolom2">: Rp 362,500</span>
          </div>
    </div>
  </div>
  <div class="row">
    <div class="col-xs-12">
      <div class="clearfix">
        <hr>
      </div>
      <div class="table-responsive">
     
<table class="table table-condensed table-bordered">
<thead>
  <tr>
    <th>Hari</th>
    <th>Tanggal</th>
    <th>Masuk</th>
    <th>Pulang</th>
    <th>Durasi Lembur</th>
    <th>Upah Lembur</th>
    <th>Status</th>
    <th>Keterangan</th>
    <th>Jumlah</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td>{namahari_indo('2016-01-09')}</td>
    <td>{date('d-M-y', strtotime('2016-01-09'))}</td>
    <td class="text-right">-</td>
    <td class="text-right">-</td>
    <td class="text-right">0</td>
    <td class="text-right">0</td>
    <td>Tidak Hadir</td>
    <td>-</td>
    <td class="text-right">Rp 0</td>
  </tr>
  <tr>
    <td>{namahari_indo('2016-01-11')}</td>
    <td>{date('d-M-y', strtotime('2016-01-11'))}</td>
    <td class="text-right">08:00</td>
    <td class="text-right">17:05</td>
    <td class="text-right">0</td>
    <td class="text-right">0</td>
    <td>Hadir</td>
    <td>On time</td>
    <td class="text-right">Rp 90,000</td>
  </tr>
  <tr>
    <td>{namahari_indo('2016-01-12')}</td>
    <td>{date('d-M-y', strtotime('2016-01-12'))}</td>
    <td class="text-right">08:03</td>
    <td class="text-right">17:05</td>
    <td class="text-right">{pembilang_waktu_jam_menit(0)}</td>
    <td class="text-right">0</td>
    <td>Hadir</td>
    <td>On time</td>
    <td class="text-right">Rp 90,000</td>
  </tr>
  <tr>
    <td>{namahari_indo('2016-01-13')}</td>
    <td>{date('d-M-y', strtotime('2016-01-13'))}</td>
    <td class="text-right">08:25</td>
    <td class="text-right">19:05</td>
    <td class="text-right">{pembilang_waktu_jam_menit(65)}</td>
    <td class="text-right">32,500</td>
    <td>Hadir</td>
    <td>Lembur</td>
    <td class="text-right">Rp 122,500</td>
  </tr>
  <tr>
    <td>{namahari_indo('2016-01-14')}</td>
    <td>{date('d-M-y', strtotime('2016-01-14'))}</td>
    <td class="text-right">08:03</td>
    <td class="text-right">17:05</td>
    <td class="text-right">0</td>
    <td class="text-right">0</td>
    <td>Hadir</td>
    <td>Ontime</td>
    <td class="text-right">Rp 90,000</td>
  </tr>
  <tr>
    <td>{namahari_indo('2016-01-15')}</td>
    <td>{date('d-M-y', strtotime('2016-01-15'))}</td>
    <td class="text-right">08:25</td>
    <td class="text-right">14:00</td>
    <td class="text-right">0</td>
    <td class="text-right">0</td>
    <td>Hadir</td>
    <td>Pulang lebih awal</td>
    <td class="text-right">Rp 60,000</td>
  </tr>
</tbody>
<tfoot>
  <tr>
    <td colspan="8" class="text-right">Total</td>
    <td class="text-right">Rp. 362,500</td>
  </tr>
</tfoot>
</table>

<!-- 
upah gaji 8.30 - 17.00 = 90000


 -->    
      </div>
    
    <div class="text-right" style="font-size:9px;font-style:italic;">Dicetak pada : {date('Y-m-d H:i:s')}</div>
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
