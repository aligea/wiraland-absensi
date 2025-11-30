<?php /* Smarty version Smarty-3.0.8, created on 2016-02-11 11:20:11
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/logabsensi/detail-logabsensi.tpl" */ ?>
<?php /*%%SmartyHeaderCode:94256bc0bfb2723a1-80272091%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6fdb65153d86b650006ed112be13c19bb443eb07' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/logabsensi/detail-logabsensi.tpl',
      1 => 1455164409,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '94256bc0bfb2723a1-80272091',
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
<title>LOG ABSENSI KARYAWAN</title>
</head>
<body>
<div class="container" id="wrapper">

<div class="item-post" id="">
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
      <img src="<?php echo fix_url($_smarty_tpl->getVariable('data')->value['image']);?>
" class="img-responsive img-thumbnail" />
    </div>

  </div>
  <div class="row">
    <div class="col-xs-12">
      <div class="row" >
        <div class="col-xs-12">
         
        </div>
      </div>
      <div class="clearfix"><hr></div>
    
    
    </div>
  </div>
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
