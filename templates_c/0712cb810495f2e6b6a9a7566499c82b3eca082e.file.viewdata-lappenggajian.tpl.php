<?php /* Smarty version Smarty-3.0.8, created on 2016-03-19 15:14:32
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/lappenggajian/viewdata-lappenggajian.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1740756ed0a6845e269-28698025%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0712cb810495f2e6b6a9a7566499c82b3eca082e' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/lappenggajian/viewdata-lappenggajian.tpl',
      1 => 1458375268,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1740756ed0a6845e269-28698025',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table class="table table-bordered table-hover table-detail table-condensed" id="table-data" width="100%">
<thead>
  <tr>
    <th>Tanggal</th>
    <th>Ref.</th>
    <th>Jlh.Divisi</th>
    <th>Jlh.Karyawan</th>
    <th>Total Penggajian</th>
  </tr>
</thead>
<tbody>
<?php $_smarty_tpl->tpl_vars['total_karyawan'] = new Smarty_variable(0, null, null);?>
<?php $_smarty_tpl->tpl_vars['total_penggajian'] = new Smarty_variable(0, null, null);?>
<?php  $_smarty_tpl->tpl_vars['laporan'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value['summary']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['laporan']->key => $_smarty_tpl->tpl_vars['laporan']->value){
?>
  <tr>
    <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['tanggal'];?>
</td>
    <td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payroll/detail/<?php echo $_smarty_tpl->tpl_vars['laporan']->value['id'];?>
<?php echo $_smarty_tpl->getVariable('datalaporan')->value['params'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['laporan']->value['kode'];?>
</a></td>
    <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['laporan']->value['jlhdivisi']);?>
</td>
    <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['laporan']->value['jlhkaryawan']);?>
</td>
    <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['laporan']->value['total']);?>
</td>
  </tr>
  <?php $_smarty_tpl->tpl_vars['total_penggajian'] = new Smarty_variable($_smarty_tpl->getVariable('total_penggajian')->value+$_smarty_tpl->tpl_vars['laporan']->value['total'], null, null);?>
<?php }} ?>  
</tbody>
<tfoot>
  <tr class="warning" style="font-weight:bolder;">
    <td colspan="4" class="text-right">Total</td>
    <td class="text-right"><?php echo number_format($_smarty_tpl->getVariable('total_penggajian')->value);?>
</td>
  </tr>
</tfoot>
</table>

<hr />

<?php  $_smarty_tpl->tpl_vars['lapdetail'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value['detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['lapdetail']->key => $_smarty_tpl->tpl_vars['lapdetail']->value){
?>
<div class="col-md-6">
<h4><?php echo $_smarty_tpl->tpl_vars['lapdetail']->value['nama_company'];?>
-<?php echo $_smarty_tpl->tpl_vars['lapdetail']->value['nama_divisi'];?>
</h4>
    <table class="table table-bordered table-condensed">
    <thead>
      <tr>
        <th>Tanggal</th>
        <th>Ref</th>
        <th>Jlh.Karyawan</th>
        <th>Total.Penggajian</th>
      </tr>
    </thead>
    <tbody>
    <?php $_smarty_tpl->tpl_vars['total'] = new Smarty_variable(0, null, null);?>
    <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['lapdetail']->value['data']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
      <tr>
        <td><?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['data']->value['kode'];?>
</td>
        <td class="text-right"><?php echo $_smarty_tpl->tpl_vars['data']->value['jlhkaryawan'];?>
</td>
        <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['data']->value['totalgaji']);?>
</td>
      </tr>
      <?php $_smarty_tpl->tpl_vars['total'] = new Smarty_variable($_smarty_tpl->getVariable('total')->value+$_smarty_tpl->tpl_vars['data']->value['totalgaji'], null, null);?>
    <?php }} ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="3" class="text-right">Total <?php echo $_smarty_tpl->tpl_vars['lapdetail']->value['nama_company'];?>
-<?php echo $_smarty_tpl->tpl_vars['lapdetail']->value['nama_divisi'];?>
</td>
        <td class="text-right"><?php echo number_format($_smarty_tpl->getVariable('total')->value);?>
</td>
      </tr>
    </tfoot>
    </table>
</div>
<?php }} ?>