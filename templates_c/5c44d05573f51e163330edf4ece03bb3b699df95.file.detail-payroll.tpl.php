<?php /* Smarty version Smarty-3.0.8, created on 2016-02-06 15:32:10
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/payroll/detail-payroll.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1313756b5af8a6e8cf7-88055158%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5c44d05573f51e163330edf4ece03bb3b699df95' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/payroll/detail-payroll.tpl',
      1 => 1454747525,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1313756b5af8a6e8cf7-88055158',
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
<title>DETAIL PENGGAJIAN <?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
</title>
</head>
<body>
<div class="container" id="wrapper">

<div class="page-header">
	<h3>DETAIL PENGGAJIAN <?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
</h3>
</div>

<div class="row">
<div class="col-xs-6">
<div class="baris">
  <span class="kolom1">Proyek</span>
  <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['header']['nama_company'];?>
</span>
</div>
<div class="baris">
  <span class="kolom1">Tanggal</span>
  <span class="kolom2">: <?php echo date('d-M-y',strtotime($_smarty_tpl->getVariable('data')->value['header']['tanggal']));?>
 <!--[tanggal keluar gaji]--></span>
</div>
</div>
<div class="col-xs-6">
<div class="baris">
  <span class="kolom1">Ref.Penggajian</span>
  <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
<!--[kode penggajian]--> </span>
</div>
<div class="baris">
  <span class="kolom1">Periode</span>
  <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['header']['range_tanggal_mulai'];?>
 - <?php echo $_smarty_tpl->getVariable('data')->value['header']['range_tanggal_akhir'];?>
 <!--[range tanggal karyawan digaji]--></span>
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
<?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable(1, null, null);?>
<?php $_smarty_tpl->tpl_vars['total'] = new Smarty_variable(0, null, null);?>
<?php  $_smarty_tpl->tpl_vars['detail'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data')->value['detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['detail']->key => $_smarty_tpl->tpl_vars['detail']->value){
?>
<tr>
  <td><?php echo $_smarty_tpl->getVariable('no')->value;?>
</td>
  <td><?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_divisi'];?>
</td>
  <td><?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_jabatan'];?>
</td>
  <td><?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_karyawan'];?>
</td>
  <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['ukph']);?>
</td>
  <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['ulpj']);?>
</td>
  <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['tdk']);?>
</td>
  <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['tdl']);?>
</td>
  <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['tul']);?>
</td>
  <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['tgth']);?>
</td>
</tr>
<?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable($_smarty_tpl->getVariable('no')->value+1, null, null);?>
<?php $_smarty_tpl->tpl_vars['total'] = new Smarty_variable($_smarty_tpl->tpl_vars['detail']->value['tgth']+$_smarty_tpl->getVariable('total')->value, null, null);?>
<?php }} ?>
</tbody>
<tfoot>
<tr>
  <td class="text-right" colspan="9">Total</td>
  <td class="text-right"><?php echo number_format($_smarty_tpl->getVariable('total')->value);?>
</td>
</tr>
</tfoot>
</table>
</div>





</div>
</body>
</html>
