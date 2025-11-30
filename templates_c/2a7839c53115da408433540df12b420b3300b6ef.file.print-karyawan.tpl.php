<?php /* Smarty version Smarty-3.0.8, created on 2016-03-10 15:09:24
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/karyawan/print-karyawan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:714656e12bb45350f3-52025661%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2a7839c53115da408433540df12b420b3300b6ef' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/karyawan/print-karyawan.tpl',
      1 => 1457597352,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '714656e12bb45350f3-52025661',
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
<title>Data Karyawan</title>
</head>
<body>
<div class="container">
  <div class="row">
    <div class="col-xs-8">
          <h3><?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
</h3>
          <div><em><?php echo $_smarty_tpl->getVariable('allsettings')->value['alamat'];?>
</em></div>
          <div><em>Telp. <?php echo $_smarty_tpl->getVariable('allsettings')->value['telpon'];?>
</em></div>
          <div><em>Email. <?php echo $_smarty_tpl->getVariable('allsettings')->value['email'];?>
</em></div>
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
  <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable(1, null, null);?>
  <?php  $_smarty_tpl->tpl_vars['karyawan'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data_karyawan')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['karyawan']->key => $_smarty_tpl->tpl_vars['karyawan']->value){
?>
  	<tr>
    	<td><?php echo $_smarty_tpl->getVariable('no')->value;?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['karyawan']->value['company'];?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['karyawan']->value['divisi'];?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['karyawan']->value['jabatan'];?>
</td>
        <!--<td><?php echo $_smarty_tpl->tpl_vars['karyawan']->value['namashift'];?>
 <?php echo $_smarty_tpl->tpl_vars['karyawan']->value['jam_masuk'];?>
 - <?php echo $_smarty_tpl->tpl_vars['karyawan']->value['jam_pulang'];?>
</td>-->
        <td><?php echo $_smarty_tpl->tpl_vars['karyawan']->value['nama'];?>
 / <?php echo $_smarty_tpl->tpl_vars['karyawan']->value['kodekaryawan'];?>
</td>
    </tr>
    <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable($_smarty_tpl->getVariable('no')->value+1, null, null);?>
  <?php }} ?>  
  </tbody>
  <tfoot></tfoot>
</table>


      <div class="text-right" style="font-size:9px;font-style:italic;">Dicetak pada : <?php echo date('Y-m-d H:i:s');?>
</div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
