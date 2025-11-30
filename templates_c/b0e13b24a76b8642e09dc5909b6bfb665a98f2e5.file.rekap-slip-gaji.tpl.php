<?php /* Smarty version Smarty-3.0.8, created on 2016-01-05 18:07:44
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/print/rekap-slip-gaji.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12820568ba400c71cc1-27653129%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b0e13b24a76b8642e09dc5909b6bfb665a98f2e5' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/print/rekap-slip-gaji.tpl',
      1 => 1451992060,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '12820568ba400c71cc1-27653129',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" media="print" />
<link rel="shortcut icon" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
" />
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
<link rel="icon" type="image/png" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
'/>
<link rel="icon" href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
' type="image/x-icon" />
<link rel="shortcut icon" href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
' type="image/x-icon" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap.min.css">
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
  <span class="kolom2">: <?php echo date('d-M-y',strtotime('2016-01-16'));?>
 <!--[tanggal keluar gaji]--></span>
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
<div class="text-right" style="font-size:9px;font-style:italic;">Dicetak pada : <?php echo date('Y-m-d H:i:s');?>
</div>
</div>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script>
$(document).ready(function(){
	console.log($('#item1').height());
});
</script>

</body>
</html>
