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

<title>REKAPITULASI SLIP GAJI {$data.header.kode}</title>

<style>
/*-- hanya di chrome */
@page {
  size: A4;
margin-left: 0px;
margin-right: 0px;
margin-top: 0px;
margin-bottom: 0px;
}
/*-- */

.container{
	size: A4;
	border: 1px solid #ccc;
	page-break-after: always;
	min-height:100%;
}

#tabel_judul tr td:last-child{
	font-weight:bold;
}
.tglcetak{
	font-size:9px;
	font-style:italic;
	margin-top:10px;
	position:relative;
	bottom:0;
	right:0;
}
.header_laporan{
border-bottom:1px solid #ccc;
margin-bottom:10px;
padding-bottom:10px;
}
h4{
text-transform:uppercase;
}

</style>
</head>
<body>
<div class="container">
    <div class="header_laporan">
      <div class="row">
        <div class="col-xs-6">
              <h4>{$allsettings.nama}</h4>
              <div><em>{$allsettings.alamat}</em></div>
              <div><em>Telp. {$allsettings.telpon}</em></div>
              <div><em>Email. {$allsettings.email}</em></div>
        </div>
        <div class="col-xs-6" align="center">
          <h4>PENGGAJIAN</h4>
          <table border="0" cellpadding="1" cellspacing="1" width="100%" id="tabel_judul">
          <tr>
            <td>Proyek</td>
            <td width="10">:</td>
            <td>{$data.header.nama_company}</td>
          </tr>
          <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{date('d-M-y', strtotime($data.header.tanggal))}</td>
          </tr>
          <tr>
            <td>Ref.Penggajian</td>
            <td>:</td>
            <td>{$data.header.kode}</td>
          </tr>
          <tr>
            <td>Periode</td>
            <td>:</td>
            <td>{date('Y/m/d', strtotime($data.header.range_tanggal_mulai))} - {date('Y/m/d', strtotime($data.header.range_tanggal_akhir))}</td>
          </tr>
          </table>
        </div>
      </div>
    </div>
    <div class="body_laporan">
    <h4>Slip Gaji Karyawan</h4>
    <table class="table table-condensed table-bordered" style="margin-bottom:0;">
    <thead>
      <tr>
        <th width="1">No.</th>
        <th>Karyawan</th>
        <th>Jabatan</th>
        <th>TDK</th>
        <th>TDL</th>
        <th>TUL</th>
        <th>TGTH</th>
        <th width="50">Paraf</th>
      </tr>
    </thead>
    <tbody>
    {$totalgaji = 0}
    {$nomor = 1}
    {foreach from=$data.detail item=detail}
      <tr>
        <td>{$nomor}.</td>
        <td>{$detail.nama_karyawan}</td>
        <td>{$detail.nama_jabatan}</td>
        <td class="text-right">{number_format($detail.tdk)} hari</td>
        <td class="text-right">{pembilang_waktu_jam_menit($detail.tdl)}</td>
        <td class="text-right">{number_format($detail.tul)}</td>
        <td class="text-right">{number_format($detail.tgth)}</td>
        <td>&nbsp;</td>
      </tr>
      {$nomor = $nomor + 1}
      {$totalgaji = $totalgaji + $detail.tgth}
    {/foreach}
    </tbody>
    <tfoot>
      <tr>
        <td colspan="6" class="text-right">Total</td>
        <td class="text-right">Rp.{number_format($totalgaji)}</td>
        <td>&nbsp;</td>
      </tr>
    </tfoot>
    </table>
    <div style="padding:0;margin:0;font-style:italic;font-size:x-small;margin-bottom:20px;">
    <!--UKPH = Upah Kerja Per Hari;-->
    TDK = Total Durasi Kerja;
    TDL = Total Durasi Lembur;
    TUL = Total Upah Lembur;
    TGTH = Total Gaji Take Home;
    </div>
    </div>
    <div class="footer_laporan">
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
    <div class="text-right tglcetak" >Dicetak pada : {date('Y-m-d H:i:s')}</div>
    </div>
</div>

<div class="container">
    <div class="header_laporan">
      <div class="row">
        <div class="col-xs-6">
              <h4>{$allsettings.nama}</h4>
              <div><em>{$allsettings.alamat}</em></div>
              <div><em>Telp. {$allsettings.telpon}</em></div>
              <div><em>Email. {$allsettings.email}</em></div>
        </div>
        <div class="col-xs-6" align="center">
          <h4>PENGGAJIAN</h4>
          <table border="0" cellpadding="1" cellspacing="1" width="100%" id="tabel_judul">
          <tr>
            <td>Proyek</td>
            <td width="10">:</td>
            <td>{$data.header.nama_company}</td>
          </tr>
          <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{date('d-M-y', strtotime($data.header.tanggal))}</td>
          </tr>
          <tr>
            <td>Ref.Penggajian</td>
            <td>:</td>
            <td>{$data.header.kode}</td>
          </tr>
          <tr>
            <td>Periode</td>
            <td>:</td>
            <td>{date('Y/m/d', strtotime($data.header.range_tanggal_mulai))} - {date('Y/m/d', strtotime($data.header.range_tanggal_akhir))}</td>
          </tr>
          </table>
        </div>
      </div>
    </div>
    <div class="body_laporan">
    <h4>Rekapitulasi Slip Gaji Karyawan</h4>
<table class="table table-condensed table-bordered">
<thead>
  <tr>
    <th width="1">No</th>
    <th>Divisi</th>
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
    <div class="footer_laporan">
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
    <div class="text-right tglcetak" >Dicetak pada : {date('Y-m-d H:i:s')}</div>
    </div>
</div>

{foreach from=$data.perdivisi item=summary}
<div class="container">
    <div class="header_laporan">
      <div class="row">
        <div class="col-xs-6">
              <h4>{$allsettings.nama}</h4>
              <div><em>{$allsettings.alamat}</em></div>
              <div><em>Telp. {$allsettings.telpon}</em></div>
              <div><em>Email. {$allsettings.email}</em></div>
        </div>
        <div class="col-xs-6" align="center">
          <h4>PENGGAJIAN</h4>
          <table border="0" cellpadding="1" cellspacing="1" width="100%" id="tabel_judul">
          <tr>
            <td>Proyek</td>
            <td width="10">:</td>
            <td>{$data.header.nama_company}</td>
          </tr>
          <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{date('d-M-y', strtotime($data.header.tanggal))}</td>
          </tr>
          <tr>
            <td>Ref.Penggajian</td>
            <td>:</td>
            <td>{$data.header.kode}</td>
          </tr>
          <tr>
            <td>Periode</td>
            <td>:</td>
            <td>{date('Y/m/d', strtotime($data.header.range_tanggal_mulai))} - {date('Y/m/d', strtotime($data.header.range_tanggal_akhir))}</td>
          </tr>
          </table>
        </div>
      </div>
    </div>
    <div class="body_laporan">
    <h4>{$summary.nama_divisi}</h4>
    	<table class="table table-bordered table-condensed">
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
            </tfoot>
        </table>
    </div>
    <div class="footer_laporan">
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
    <div class="text-right tglcetak" >Dicetak pada : {date('Y-m-d H:i:s')}</div>
    </div>
</div>
{/foreach}

</body>
</html>
