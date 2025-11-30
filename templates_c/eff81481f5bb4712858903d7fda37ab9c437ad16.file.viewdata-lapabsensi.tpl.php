<?php /* Smarty version Smarty-3.0.8, created on 2016-03-11 16:20:43
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/lapabsensi/viewdata-lapabsensi.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2679156e28deb59bf25-88709927%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'eff81481f5bb4712858903d7fda37ab9c437ad16' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/lapabsensi/viewdata-lapabsensi.tpl',
      1 => 1457688040,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2679156e28deb59bf25-88709927',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_function_counter')) include 'E:\xampp-php5.4\htdocs\absensi-app-wiraland\libraries\smarty\plugins\function.counter.php';
?><table class="table table-bordered table-hover table-detail" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Hari</th>
    <th>Tanggal</th>
    <?php if (($_smarty_tpl->getVariable('datalaporan')->value['type_view']=='summary')){?>
      <th>Jml.Karyawan</th>
      <th>Hadir</th>
      <th>Tidak Hadir</th>
      <!--<th>Jam Lembur</th>-->
    <?php }else{ ?>  
      <th>Karyawan</th>
      <th>Divisi</th>
      <th>Jabatan</th>
      <th>Datang</th>
      <th>Pulang</th>
      <th>Lembur</th>
    <?php }?>

  </tr>
</thead>
<tbody>
<?php $_smarty_tpl->tpl_vars['saldo'] = new Smarty_variable(0, null, null);?>
<?php echo smarty_function_counter(array('assign'=>'i','start'=>1,'print'=>false),$_smarty_tpl);?>

<?php  $_smarty_tpl->tpl_vars['laporan'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value['data']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['laporan']->key => $_smarty_tpl->tpl_vars['laporan']->value){
?>
  <tr>
    <td><?php echo $_smarty_tpl->getVariable('i')->value;?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['hari'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['tanggal'];?>
</td>

    <?php if (($_smarty_tpl->getVariable('datalaporan')->value['type_view']=='summary')){?>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['jml_karyawan'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['hadir'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['tidak_hadir'];?>
</td>
      <!--<td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['jml_durasi_lembur'];?>
</td>-->
    <?php }else{ ?>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['namakaryawan'];?>
 / <?php echo $_smarty_tpl->tpl_vars['laporan']->value['kodekaryawan'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['divisi'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['nama_jabatan'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['checkin'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['checkout'];?>
</td>
      <td>
      	<?php if ($_smarty_tpl->tpl_vars['laporan']->value['jml_durasi_lembur']>0){?>
        	<?php echo pembilang_waktu_jam_menit($_smarty_tpl->tpl_vars['laporan']->value['jml_durasi_lembur']);?>

        <?php }else{ ?>
        	-    
        <?php }?>
      </td>
    <?php }?>
  </tr>
  <?php echo smarty_function_counter(array(),$_smarty_tpl);?>

<?php }} ?>  
</tbody>
<tfoot>
</tfoot>
</table>

