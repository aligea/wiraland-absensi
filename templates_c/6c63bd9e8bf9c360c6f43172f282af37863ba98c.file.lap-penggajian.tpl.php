<?php /* Smarty version Smarty-3.0.8, created on 2016-01-12 16:03:27
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/print/lap-penggajian.tpl" */ ?>
<?php /*%%SmartyHeaderCode:180225694c15f7d3ef9-51699079%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6c63bd9e8bf9c360c6f43172f282af37863ba98c' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/print/lap-penggajian.tpl',
      1 => 1452589405,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '180225694c15f7d3ef9-51699079',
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
<title>LAPORAN PENGGAJIAN</title>
</head>
<body>
<div class="container" id="wrapper">
<div class="page-header">
	<h3>LAPORAN PENGGAJIAN</h3>
</div>

<div class="row">
<div class="col-xs-6">

<div class="baris">
  <span class="kolom1">Proyek</span>
  <span class="kolom2">: Arta Mega Bizpark</span>
</div>
<div class="baris">
  <span class="kolom1">Total</span>
  <span class="kolom2">: Rp. 500,000,000</span>
</div>
</div>
<div class="col-xs-6">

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
    <th width="10">No</th>
    <th>Tanggal</th>
    <th>No.Ref</th>
    <th>Jumlah</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td>1.</td>
    <td>2015-01-09</td>
    <td>P.16/I/01</td>
    <td class="text-right">25,000,000</td>
  </tr>
  <tr>
    <td>2.</td>
    <td>2015-01-16</td>
    <td>P.16/I/02</td>
    <td class="text-right">25,000,000</td>
  </tr>
  <tr>
    <td>3.</td>
    <td>2015-01-23</td>
    <td>P.16/I/03</td>
    <td class="text-right">25,000,000</td>
  </tr>
  <tr>
    <td>4.</td>
    <td>2015-01-30</td>
    <td>P.16/I/04</td>
    <td class="text-right">25,000,000</td>
  </tr>
</tbody>
<tfoot>
  <tr>
    <td colspan="3" class="text-right">Total :</td>
    <td class="text-right">100,000,000</td>
  </tr>
</tfoot>
</table>

<h3>Per divisi</h3>
<table class="table table-condensed table-bordered">
<thead>
  <tr>
    <th width="10">No</th>
    <th>Divisi</th>
    <th>Tanggal</th>
    <th>No.Ref</th>
    <th>Jumlah</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td>1.</td>
    <td>Jalan Kompleks Beton & Pavling</td>
    <td>2015-01-09</td>
    <td>P.16/I/01</td>
    <td class="text-right">10,000,000</td>
  </tr>
</tbody>
<tfoot>
  <tr>
    <td colspan="3" class="text-right">Total :</td>
    <td class="text-right">100,000,000</td>
  </tr>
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
