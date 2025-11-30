<?php /* Smarty version Smarty-3.0.8, created on 2015-11-19 12:15:56
         compiled from "E:\xampp-php5.4\htdocs\chinhuat\app/modules/laptransperkategori/viewdata-laptransperkategori.tpl" */ ?>
<?php /*%%SmartyHeaderCode:17948564d5b0cecb877-08007186%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0cb8159e125b5c248e285177c58cfc0d573a8935' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\chinhuat\\app/modules/laptransperkategori/viewdata-laptransperkategori.tpl',
      1 => 1447910153,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '17948564d5b0cecb877-08007186',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<h4>Rekapitulasi <?php echo $_smarty_tpl->getVariable('datalaporan')->value['header']['kodekategori'];?>
 - <?php echo $_smarty_tpl->getVariable('datalaporan')->value['header']['namakategori'];?>
</h4>
<table class="table table-bordered table-hover table-detail" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Transaksi</th>
    <th>Total Debit</th>
    <th>Total Kredit</th>
  </tr>
</thead>
<tbody>
<!--
  <tr>
    <td>1.</td>
    <td>Pemasukan Dana (1 transaksi)</td>
    <td style="text-align:right;">2,500,000</td>
    <td style="text-align:right;">-</td>
  </tr>
-->
<?php $_smarty_tpl->tpl_vars['nomor'] = new Smarty_variable(1, null, null);?>
<?php $_smarty_tpl->tpl_vars['totaldebit'] = new Smarty_variable(0, null, null);?>
<?php $_smarty_tpl->tpl_vars['totalkredit'] = new Smarty_variable(0, null, null);?>
<?php  $_smarty_tpl->tpl_vars['laporan'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value['data']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['laporan']->key => $_smarty_tpl->tpl_vars['laporan']->value){
?>  
  <tr>
    <td><?php echo $_smarty_tpl->getVariable('nomor')->value;?>
.</td>
    <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['nama_item'];?>
 (<?php echo $_smarty_tpl->tpl_vars['laporan']->value['frekuensi'];?>
 transaksi)</td>
    <td style="text-align:right;">
    <?php if ($_smarty_tpl->tpl_vars['laporan']->value['jumlahdebit']>0){?>
    	<?php echo number_format($_smarty_tpl->tpl_vars['laporan']->value['jumlahdebit']);?>

        <?php $_smarty_tpl->tpl_vars['totaldebit'] = new Smarty_variable($_smarty_tpl->getVariable('totaldebit')->value+$_smarty_tpl->tpl_vars['laporan']->value['jumlahdebit'], null, null);?>
    <?php }else{ ?>
    	-
    <?php }?>    
    </td>
    <td style="text-align:right;">
    <?php if ($_smarty_tpl->tpl_vars['laporan']->value['jumlahkredit']>0){?>
    	<?php echo number_format($_smarty_tpl->tpl_vars['laporan']->value['jumlahkredit']);?>

        <?php $_smarty_tpl->tpl_vars['totalkredit'] = new Smarty_variable($_smarty_tpl->getVariable('totalkredit')->value+$_smarty_tpl->tpl_vars['laporan']->value['jumlahkredit'], null, null);?>
    <?php }else{ ?>
    	-
    <?php }?>        
    </td>
  </tr>
  <?php $_smarty_tpl->tpl_vars['nomor'] = new Smarty_variable($_smarty_tpl->getVariable('nomor')->value+1, null, null);?>
<?php }} ?>
</tbody>
<tfoot>
  <tr class="warning">
    <td colspan="2">Total</td>
    <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('totaldebit')->value);?>
</td>
    <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('totalkredit')->value);?>
</td>
  </tr>
</tfoot>
</table>
