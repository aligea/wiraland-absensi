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
<title>DETAIL PENGGAJIAN {$data.header.kode}</title>
</head>
<body>
<div class="container" id="wrapper">

<div class="page-header">
	<h3>DETAIL PENGGAJIAN {$data.header.kode}</h3>
</div>

<div class="row">
<div class="col-xs-6">
<div class="baris">
  <span class="kolom1">Proyek</span>
  <span class="kolom2">: {$data.header.nama_company}</span>
</div>
<div class="baris">
  <span class="kolom1">Tanggal</span>
  <span class="kolom2">: {date('d-M-y', strtotime($data.header.tanggal))} <!--[tanggal keluar gaji]--></span>
</div>
</div>
<div class="col-xs-6">
<div class="baris">
  <span class="kolom1">Ref.Penggajian</span>
  <span class="kolom2">: {$data.header.kode}<!--[kode penggajian]--> </span>
</div>
<div class="baris">
  <span class="kolom1">Periode</span>
  <span class="kolom2">: {$data.header.range_tanggal_mulai} - {$data.header.range_tanggal_akhir} <!--[range tanggal karyawan digaji]--></span>
</div>
</div>
</div>

<br>

<div class="table-responsive">
<table class="table table-condensed table-bordered">
<thead>
          <tr>
            <th width="10">No.</th>
            <th>Divisi</th>
            <th>Jabatan</th>
            <th>Karyawan</th>
            <th title="Upah kerja per hari">U.K.P.H</th>
            <th title="Upah Lembur per jam">U.L.P.J</th>
            <th title="Total Durasi Kerja">T.D.K</th>
            <th title="Total Durasi Lembur">T.D.L</th>
            <th title="Total Upah Lembur">T.U.L</th>
            <th title="Total Gaji Take Home">T.G.T.H</th>
          </tr>
</thead>
<tbody>
{$no = 1}
{$total = 0}
{foreach from=$data.detail item=detail}
<tr>
  <td>{$no}</td>
  <td>{$detail.nama_divisi}</td>
  <td>{$detail.nama_jabatan}</td>
  <td>{$detail.nama_karyawan}</td>
  <td class="text-right">{number_format($detail.ukph)}</td>
  <td class="text-right">{number_format($detail.ulpj)}</td>
  <td class="text-right">{number_format($detail.tdk)}</td>
  <td class="text-right">{number_format($detail.tdl)}</td>
  <td class="text-right">{number_format($detail.tul)}</td>
  <td class="text-right">{number_format($detail.tgth)}</td>
</tr>
{$no = $no + 1}
{$total = $detail.tgth + $total}
{/foreach}
</tbody>
<tfoot>
<tr>
  <td class="text-right" colspan="9">Total</td>
  <td class="text-right">{number_format($total)}</td>
</tr>
</tfoot>
</table>
</div>





</div>
</body>
</html>
