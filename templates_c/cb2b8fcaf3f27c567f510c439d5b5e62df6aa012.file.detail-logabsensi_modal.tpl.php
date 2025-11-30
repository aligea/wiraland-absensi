<?php /* Smarty version Smarty-3.0.8, created on 2016-02-19 13:30:31
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/logabsensi/detail-logabsensi_modal.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2112956c6b68772f276-09685297%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cb2b8fcaf3f27c567f510c439d5b5e62df6aa012' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/logabsensi/detail-logabsensi_modal.tpl',
      1 => 1455863421,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2112956c6b68772f276-09685297',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="row">
  <div class="col-xs-8">
    <div class="row" >
      
      <div class="col-xs-12">
        <h3><?php echo $_smarty_tpl->getVariable('data')->value['company'];?>
</h3>
        <div class="baris">
        	<span class="kolom1">Kode Karyawan</span> 
          <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['kodekaryawan'];?>
</span>
        </div>
        <div class="baris">
          <span class="kolom1">Nama</span> 
          <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['namakaryawan'];?>
</span>
        </div>
        <div class="baris">
          <span class="kolom1">Divisi</span> 
          <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['kode_divisi'];?>
 - <?php echo $_smarty_tpl->getVariable('data')->value['nama_divisi'];?>
</span>
        </div>
        <div class="baris">
          <span class="kolom1">Jabatan</span> 
          <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['kode_jabatan'];?>
 - <?php echo $_smarty_tpl->getVariable('data')->value['nama_jabatan'];?>
</span>
        </div>
        <div class="baris">
        	<span class="kolom1">Jam kerja</span> 
          <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['namashift'];?>
 [<?php echo $_smarty_tpl->getVariable('data')->value['jam_masuk'];?>
 - <?php echo $_smarty_tpl->getVariable('data')->value['jam_pulang'];?>
]</span>
        </div>

         <h3>LOG ABSENSI</h3>
        <div class="baris">
          <span class="kolom1">Tanggal</span> 
          <span class="kolom2">: <?php ob_start();?><?php echo $_smarty_tpl->getVariable('data')->value['log_tanggal'];?>
<?php $_tmp1=ob_get_clean();?><?php echo date('d-M-y',strtotime($_tmp1));?>
<!--[tanggal keluar gaji]--></span>
        </div>
        <div class="baris">
          <span class="kolom1">Jenis Log</span> 
          <span class="kolom2">: <span class="label label-<?php echo $_smarty_tpl->getVariable('data')->value['log_tipeClass'];?>
"><?php echo $_smarty_tpl->getVariable('data')->value['log_tipe'];?>
</span> <span class="label label-<?php echo $_smarty_tpl->getVariable('data')->value['insertbyClass'];?>
"><?php echo $_smarty_tpl->getVariable('data')->value['insertby'];?>
</span></span>
        </div>
        <div class="baris">
          <span class="kolom1">Jam</span> 
          <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['jam'];?>
</span>
        </div>
        <div class="baris">
          <span class="kolom1">Status</span> 
          <span class="kolom2">: <?php if (($_smarty_tpl->getVariable('data')->value['is_ontime']==1)){?> <span class="label label-primary">Ontime</span> <?php }else{ ?> <span class="label label-danger">Terlambat</span> <?php }?></span>
        </div>
      
      </div>
    </div>
  </div>
  <div class="col-xs-4" align="center">
    <div><img src="<?php echo fix_url($_smarty_tpl->getVariable('data')->value['imagekaryawan']);?>
" class="img-responsive img-thumbnail" /> <br /> Pas photo</div>
    <div><img src="<?php echo fix_url($_smarty_tpl->getVariable('data')->value['image']);?>
" class="img-responsive img-thumbnail" /> <br />Foto log absensi</div>
  </div>
</div>