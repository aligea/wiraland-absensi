<?php /* Smarty version Smarty-3.0.8, created on 2016-04-01 18:52:38
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/payroll/detail-gaji-karyawan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1402356fe6106f400a9-99182371%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '574ca13b67cbe1fe2d81422f8a4ae1454f153bb1' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/payroll/detail-gaji-karyawan.tpl',
      1 => 1459511551,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1402356fe6106f400a9-99182371',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="item-post" id="">
  <div class="row">
    <div class="col-xs-8">
      <div class="row" >
        <div class="col-xs-3" style="padding-top:20px;"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/image/resize?h=100&w=100&file=<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('data')->value['header']['images']);?>
" class="img-responsive" /></div>
        <div class="col-xs-9">
          <h3><?php echo $_smarty_tpl->getVariable('data')->value['header']['company'];?>
</h3>
          <div class="baris"> <span class="kolom1">Nama</span> <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['header']['nama'];?>
 / <?php echo $_smarty_tpl->getVariable('data')->value['header']['kodekaryawan'];?>
 </span> </div>
          <div class="baris"> <span class="kolom1">Jam kerja</span> <span class="kolom2">: 
          	<?php echo $_smarty_tpl->getVariable('data')->value['header']['namashift'];?>
 [<?php echo date('H:i',strtotime($_smarty_tpl->getVariable('data')->value['header']['jam_masuk']));?>
 - <?php echo date('H:i',strtotime($_smarty_tpl->getVariable('data')->value['header']['jam_pulang']));?>
]</span> </div>
          <div class="baris"> <span class="kolom1">Upah per hari</span> <span class="kolom2">: 
          	Rp.<?php echo number_format($_smarty_tpl->getVariable('data')->value['header']['upah_perhari']);?>
</span> </div>
        </div>
      </div>
    </div>
    <div class="col-xs-4">
      <h3>SLIP GAJI</h3>
      <div class="baris"> <span class="kolom1">Tanggal :</span> <span class="header_tanggal"><?php echo date('d-M-y',strtotime($_smarty_tpl->getVariable('data')->value['header']['tanggal']));?>
<!--[tanggal keluar gaji]--></span> </div>
      <div class="baris"> <span class="kolom1">Referensi :</span> <span class="header_kode"><?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
 <!--[kode penggajian]--></span> </div>
      <div class="baris"> <span class="kolom1">Total :</span> <span class="kolom2">Rp.<?php echo number_format($_smarty_tpl->getVariable('data')->value['detail']['total']);?>
</span> </div>
    </div>
  </div>
  <div class="row">
    <div class="col-xs-12">
      <div class="clearfix">
        <hr>
      </div>
      <div class="table-responsive">
        <table class="table table-condensed table-bordered">
          <thead>
            <tr>
              <th>Hari</th>
              <th>Tanggal</th>
              <th>Divisi</th>
              <th>Masuk</th>
              <th>Pulang</th>
              <th>D.L</th>
              <th>U.L</th>
              <th>Status</th>
              <th>Keterangan</th>
              <th>Jumlah</th>
            </tr>
          </thead>
          <tbody>
            <?php  $_smarty_tpl->tpl_vars['detail'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data')->value['detail']['info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['detail']->key => $_smarty_tpl->tpl_vars['detail']->value){
?>
            <tr>
              <td><?php echo namahari_indo($_smarty_tpl->tpl_vars['detail']->value['tanggal']);?>
</td>
              <td><?php echo date('d-M-y',strtotime($_smarty_tpl->tpl_vars['detail']->value['tanggal']));?>
</td>
              <td><?php echo $_smarty_tpl->tpl_vars['detail']->value['divisi'];?>
</td>
              <td class="text-right"><?php echo $_smarty_tpl->tpl_vars['detail']->value['masuk'];?>
</td>
              <td class="text-right"><?php echo $_smarty_tpl->tpl_vars['detail']->value['pulang'];?>
</td>
              <td class="text-right"><?php echo pembilang_waktu_jam_menit($_smarty_tpl->tpl_vars['detail']->value['durasi_lembur']);?>
</td>
              <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['upah_lembur']);?>
</td>
              <td><?php echo $_smarty_tpl->tpl_vars['detail']->value['status'];?>
</td>
              <td><?php echo $_smarty_tpl->tpl_vars['detail']->value['keterangan'];?>
</td>
              <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['jumlahdata']);?>
</td>
            </tr>
            <?php }} ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="9" class="text-right">Total</td>
              <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->getVariable('data')->value['detail']['total']);?>
</td>
            </tr>
          </tfoot>
        </table>
<div style="padding:0;margin:0;font-style:italic;font-size:x-small;">
DL = Durasi Lembut;
UL = Upah Lembur;
</div>
      </div>
    </div>
  </div>
</div>
