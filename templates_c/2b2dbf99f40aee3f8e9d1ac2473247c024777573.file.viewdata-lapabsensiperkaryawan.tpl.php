<?php /* Smarty version Smarty-3.0.8, created on 2016-03-11 16:56:39
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/lapabsensiperkaryawan/viewdata-lapabsensiperkaryawan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:735556e29658025672-42968082%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2b2dbf99f40aee3f8e9d1ac2473247c024777573' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/lapabsensiperkaryawan/viewdata-lapabsensiperkaryawan.tpl',
      1 => 1457690194,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '735556e29658025672-42968082',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_function_counter')) include 'E:\xampp-php5.4\htdocs\absensi-app-wiraland\libraries\smarty\plugins\function.counter.php';
?><table class="table table-bordered table-hover table-detail" id="table-data" width="100%">
  <thead>
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Nama</th>
      <th>Divisi</th>
      <th>Jabatan</th>
      <th>Jam Kerja</th>
      <th>Masuk</th>
      <th>Pulang</th>
      <th>Durasi Lembur</th>
      <th>Keterangan</th>
    </tr>
  </thead>
  <tbody>
    <tr>
    <?php $_smarty_tpl->tpl_vars['keterangan'] = new Smarty_variable('-', null, null);?>
    <?php echo smarty_function_counter(array('assign'=>'i','start'=>1,'print'=>false),$_smarty_tpl);?>

    <?php  $_smarty_tpl->tpl_vars['laporan'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['laporan']->key => $_smarty_tpl->tpl_vars['laporan']->value){
?>
      <td><?php echo $_smarty_tpl->getVariable('i')->value;?>
.</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['tanggal'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['namakaryawan'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['divisi'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['nama_jabatan'];?>
</td>
      <td><?php echo date('H:i',strtotime($_smarty_tpl->tpl_vars['laporan']->value['jam_masuk']));?>
 - <?php echo date('H:i',strtotime($_smarty_tpl->tpl_vars['laporan']->value['jam_pulang']));?>
</td>
      <td>
      	<?php if ($_smarty_tpl->tpl_vars['laporan']->value['checkin']){?>
          <?php echo date('H:i',strtotime($_smarty_tpl->tpl_vars['laporan']->value['checkin']));?>

        <?php }else{ ?>
        	-
        <?php }?>
      </td>
      <td>
      	<?php if ($_smarty_tpl->tpl_vars['laporan']->value['checkout']){?>
          <?php echo date('H:i',strtotime($_smarty_tpl->tpl_vars['laporan']->value['checkout']));?>

        <?php }else{ ?>
        	-
        <?php }?>
      </td>
      <td class="text-right">
      	<?php if ($_smarty_tpl->tpl_vars['laporan']->value['durasi_lembur']>0){?>
        	<?php echo pembilang_waktu_jam_menit($_smarty_tpl->tpl_vars['laporan']->value['durasi_lembur']);?>

        <?php }else{ ?>
        	-    
        <?php }?>
      
      </td>
      <td><?php echo $_smarty_tpl->tpl_vars['laporan']->value['keterangan'];?>
</td>
    </tr>
    <?php echo smarty_function_counter(array(),$_smarty_tpl);?>

  <?php }} ?>  
  </tbody>
</table>

