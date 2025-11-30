<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<link rel="icon" type="image/png" href="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}'/>
<link rel="icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />
<link rel="shortcut icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />

<!--<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />-->
<link rel="stylesheet" href="{$baseurl}/assets/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" />
<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" media="print" />

<title>REKAPITULASI SLIP GAJI {$data.header.kode}</title>
</head>
<body>
<div class="container" id="wrapper">
  <div class="row">
    <div class="col-xs-8">
          <h3>{$allsettings.nama}</h3>
          <div><em>{$allsettings.alamat}</em></div>
          <div><em>Telp. {$allsettings.telpon}</em></div>
          <div><em>Email. {$allsettings.email}</em></div>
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
    <th>Jabatan</th>
    <!--<th>UKPH</th>-->
    <th>TDK</th>
    <th>TDL</th>
    <th>TUL</th>
    <th>TGTH</th>
  </tr>
</thead>
<tbody>
{$totalgaji = 0}
{foreach from=$data.detail item=detail}
  <tr>
    <td>&nbsp;</td>
    <td>{$detail.nama_karyawan}</td>
    <td>{$detail.nama_jabatan}</td>
    <!--<td class="text-right">{number_format($detail.ukph)}</td>-->
    <td class="text-right">{number_format($detail.tdk)} hari</td>
    <td class="text-right">{pembilang_waktu_jam_menit($detail.tdl)}</td>
    <td class="text-right">{number_format($detail.tul)}</td>
    <td class="text-right">{number_format($detail.tgth)}</td>
  </tr>
  {$totalgaji = $totalgaji + $detail.tgth}
{/foreach}
</tbody>
<tfoot>
  <tr>
    <td colspan="6" class="text-right">Total</td>
    <td class="text-right">Rp.{number_format($totalgaji)}</td>
  </tr>
</tfoot>
</table>
<div style="padding:0;margin:0;font-style:italic;font-size:x-small;">
<!--UKPH = Upah Kerja Per Hari;-->
TDK = Total Durasi Kerja;
TDL = Total Durasi Lembur;
TUL = Total Upah Lembur;
TGTH = Total Gaji Take Home;
</div>
</div>
</div>


<div class="row">
{foreach from=$data.perdivisi item=summary} 
<div class="col-xs-12">
	<div class="page-header">
    	<h4>{$summary.nama_divisi}</h4>
    </div>
    <div class="table-responsive">
    	<table class="table table-bordered">
        	<thead>
            	<tr>
                	<th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Jabatan</th>
                    <th>Jumlah Gaji</th>
                </tr>
            </thead>
            <tbody>
            {$gajiperdivisi = 0}
            {foreach from=$summary.datasub item=datasub}
            	<tr>
                	<td>{$datasub.tanggal}</td>
                    <td>{$datasub.karyawan} ({$datasub.kodekaryawan})</td>
                    <td>{$datasub.jabatan}</td>
                    <td class="text-right">{number_format($datasub.total_gaji)}</td>
                </tr>
                {$gajiperdivisi = $gajiperdivisi + $datasub.total_gaji}
             {/foreach}   
            </tbody>
            <tfoot>
            	<tr>
                	<td colspan="3" class="text-right">Total Penggajian : </td>
                    <td class="text-right">{number_format($gajiperdivisi)}</td>
                </tr>
            	<!--<tr>
                	<td colspan="3" class="text-right">Jumlah karyawan : </td>
                    <td class="text-right">{number_format($summary.jlhkaryawan)}</td>
                </tr>-->
            </tfoot>
        </table>
    </div>
</div>
{/foreach}

<div class="col-xs-12">
<div class="page-header">
	<h3>Rekapitulasi Slip Gaji Karyawan</h3>
</div>

<div class="table-responsive">
<table class="table table-condensed table-bordered">
<thead>
  <tr>
    <th width="1">No</th>
    <th>Divisi</th>
    <!--<th>Jlh.Karyawan</th>-->
    <th>Total.Penggajian</th>
  </tr>
</thead>

<tbody>
{$no = 1}
{$totalsum = 0}
{$totalkar = 0}
{foreach from=$data.perdivisi item=summary}  
  <tr>
    <td>{$no}</td>
    <td>{$summary.nama_divisi}</td>
    <!--<td class="text-right">{number_format($summary.jlhkaryawan)}</td>-->
    <td class="text-right">{number_format($summary.total)}</td>
  </tr>
  {$totalsum = $totalsum + $summary.total}
  {$totalkar = $totalkar + $summary.jlhkaryawan}
  {$no = $no + 1}
{/foreach}
</tbody>
<tfoot>
  <tr>
    <td colspan="2" class="text-right">Total penggajian per divisi :</td>
    <!--<td class="text-right">{number_format($totalkar)}</td>-->
    <td class="text-right">Rp.{number_format($totalsum)} </td>
  </tr>
  <tr>
    <td colspan="2" class="text-right">Total Penggajian yang dikeluarkan :</td>
    <td class="text-right">Rp.{number_format($totalgaji)} </td>
  </tr>
  <tr>
    <td colspan="2" class="text-right">Selisih Pembulatan : </td>
    <td class="text-right">Rp.{number_format($totalsum - $totalgaji)} </td>
  </tr>
</tfoot>
</table>


</div>


</div>

</div>




<div class="row">
<div class="col-xs-4" align="center">
  <div>Admin,</div>
     <br><br>
    <div>(_________________)</div>
</div>
<div class="col-xs-4" align="center">
  <div>Mandor,</div>
     <br><br>
    <div>(_________________)</div>
</div>
<div class="col-xs-4" align="center">
  <div>SM Proyek,</div>
     <br><br>
    <div>(_________________)</div>
</div>
</div>
<br><br>

<div class="row" style="margin-top:20px;">
<div class="col-xs-6" align="center">
  <div>HR Recuitment,</div>
     <br><br>
    <div>(_________________)</div>
</div>
<div class="col-xs-6" align="center">
  <div>Direktur,</div>
     <br><br>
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
