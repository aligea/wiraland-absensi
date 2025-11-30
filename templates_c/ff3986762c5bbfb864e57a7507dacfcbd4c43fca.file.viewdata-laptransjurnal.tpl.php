<?php /* Smarty version Smarty-3.0.8, created on 2015-11-19 16:58:19
         compiled from "E:\xampp-php5.4\htdocs\chinhuat\app/modules/laptransjurnal/viewdata-laptransjurnal.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9533564d9d3b668950-34853118%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ff3986762c5bbfb864e57a7507dacfcbd4c43fca' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\chinhuat\\app/modules/laptransjurnal/viewdata-laptransjurnal.tpl',
      1 => 1447927096,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '9533564d9d3b668950-34853118',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table class="table table-bordered table-hover table-detail" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Tanggal</th>
    <th>Transaksi</th>
    <th>Debit</th>
    <th>Kredit</th>
    <th>Saldo</th>
  </tr>
</thead>
<tbody>
<?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable(1, null, null);?>
<?php $_smarty_tpl->tpl_vars['saldo'] = new Smarty_variable(0, null, null);?>
<?php $_smarty_tpl->tpl_vars['totaldebit'] = new Smarty_variable(0, null, null);?>
<?php $_smarty_tpl->tpl_vars['totalkredit'] = new Smarty_variable(0, null, null);?>
<?php  $_smarty_tpl->tpl_vars['laporan'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['laporan']->key => $_smarty_tpl->tpl_vars['laporan']->value){
?>
	<?php $_smarty_tpl->tpl_vars['debit'] = new Smarty_variable('-', null, null);?>
    <?php $_smarty_tpl->tpl_vars['kredit'] = new Smarty_variable('-', null, null);?>
    <?php if ($_smarty_tpl->tpl_vars['laporan']->value['jenis']==0){?>
      <?php $_smarty_tpl->tpl_vars['debit'] = new Smarty_variable(number_format($_smarty_tpl->tpl_vars['laporan']->value['jumlah']), null, null);?>
      <?php $_smarty_tpl->tpl_vars['kredit'] = new Smarty_variable('-', null, null);?>
      <?php $_smarty_tpl->tpl_vars['saldo'] = new Smarty_variable($_smarty_tpl->getVariable('saldo')->value+$_smarty_tpl->tpl_vars['laporan']->value['jumlah'], null, null);?>
      <?php $_smarty_tpl->tpl_vars['totaldebit'] = new Smarty_variable($_smarty_tpl->getVariable('totaldebit')->value+$_smarty_tpl->tpl_vars['laporan']->value['jumlah'], null, null);?>  
    <?php }else{ ?>
      <?php $_smarty_tpl->tpl_vars['debit'] = new Smarty_variable('-', null, null);?>  
      <?php $_smarty_tpl->tpl_vars['kredit'] = new Smarty_variable(number_format($_smarty_tpl->tpl_vars['laporan']->value['jumlah']), null, null);?>
      <?php $_smarty_tpl->tpl_vars['saldo'] = new Smarty_variable($_smarty_tpl->getVariable('saldo')->value-$_smarty_tpl->tpl_vars['laporan']->value['jumlah'], null, null);?>
      <?php $_smarty_tpl->tpl_vars['totalkredit'] = new Smarty_variable($_smarty_tpl->getVariable('totalkredit')->value+$_smarty_tpl->tpl_vars['laporan']->value['jumlah'], null, null);?>
    <?php }?>
  <tr>
    <td><?php echo $_smarty_tpl->getVariable('no')->value;?>
.</td>
    <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['tanggal'];?>
</td>
    <td style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['laporan']->value['kodetransaksi'];?>
 - <?php echo $_smarty_tpl->tpl_vars['laporan']->value['kodekategori'];?>
 - <?php echo $_smarty_tpl->tpl_vars['laporan']->value['nama_item'];?>
</td>
    <td class="text-right text-success"><?php echo $_smarty_tpl->getVariable('debit')->value;?>
</td>
    <td class="text-right text-danger"><?php echo $_smarty_tpl->getVariable('kredit')->value;?>
</td>
    <td style="text-align:right;"><?php echo number_format($_smarty_tpl->getVariable('saldo')->value);?>
</td>
  </tr>
  <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable($_smarty_tpl->getVariable('no')->value+1, null, null);?>
<?php }} ?>  
</tbody>
<tfoot>
  <tr class="warning" style="font-weight:bolder;">
    <td colspan="3">Total / Saldo Akhir</td>
    <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('totaldebit')->value);?>
</td>
    <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('totalkredit')->value);?>
</td>
    <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('saldo')->value);?>
</td>
  </tr>
</tfoot>
</table>

