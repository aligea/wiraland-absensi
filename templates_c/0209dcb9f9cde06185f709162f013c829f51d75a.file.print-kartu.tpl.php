<?php /* Smarty version Smarty-3.0.8, created on 2016-02-19 10:29:59
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/karyawan/print-kartu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1911056c68c379edbd9-45609221%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0209dcb9f9cde06185f709162f013c829f51d75a' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/karyawan/print-kartu.tpl',
      1 => 1455852591,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1911056c68c379edbd9-45609221',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Smart Attend - ID Card</title>

<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/modules/karyawan/css/style.css" media="screen"/>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/modules/karyawan/css/style.css" media="print"/>
</head>

<body>

<table cellpadding="0" cellspacing="0" border="0" align="center" class="tablemain">

   <?php  $_smarty_tpl->tpl_vars['karyawan'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data_karyawan')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['karyawan']->key => $_smarty_tpl->tpl_vars['karyawan']->value){
?> 
	<tr class="rowmain">
    	<td class="colmain">
        	<div class="depan">
                <div class="wrapper">
                    <div class="header">
                        <div class="lobang"></div>
                        <div class="logo">
                            <?php echo $_smarty_tpl->tpl_vars['karyawan']->value['company'];?>

                            <div class="tagline-logo">Matrix - Construction &amp; Infrastruktur</div>
                        </div>
                    </div>
                    <div class="photo"><img src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['karyawan']->value['images']);?>
" /></div>
                    <table cellpadding="0" cellspacing="0" class="nama"><tr><td><?php echo $_smarty_tpl->tpl_vars['karyawan']->value['nama'];?>
</td></tr></table>
                    <div class="kode-karyawan"><?php echo $_smarty_tpl->tpl_vars['karyawan']->value['kodekaryawan'];?>
-<?php echo $_smarty_tpl->tpl_vars['karyawan']->value['kode_jabatan'];?>
</div>
                </div>
            </div>
        </td>
    	<td class="colmain">
        	<div class="belakang">
                <div class="wrapper">
                    <div class="header">
                        <div class="lobang"></div>
                    </div>
                    <div class="ketentuan">
                        <h2>KETENTUAN</h2>
                        <ol>
                            <li>Kartu ini milik MATRIX dan hanya dapat digunakan oleh karyawan sebagaimana yang tercantum pada kartu ini.</li>
                            <li>Kartu ini wajib dipakai setiap selama berada di areal kerja</li>
                            <li>Kehilangan atau kerusakan kartu pengenal harap segera melaporkan ke personalia MATRIX dan biaya penggantian kartu menjadi tanggung jawab pengekang kartu</li>
                            <li>Kartu harus dikembalikan bila karyawan berhenti bekerja</li>
                            <li>Jika pemegang kartu sedang menjalani sanksi atas pelanggaran peraturan perusahaan maka kartu ini akan ditarik sementara dalam jangka waktu tertentu</li>
                            <li>Dilarang meminjamkan atau memindahtangankan kartu ini ke pihak lain</li>
                            <li>Jika kartu ini ditemukan harap dikembalikan</li>
                        </ol>
                    </div>  
                    <div class="barcode" align="center"><img src="<?php echo $_smarty_tpl->tpl_vars['karyawan']->value['qrcode'];?>
" /></div>
                </div>        
            </div>
        </td>
    </tr>
    <?php }} ?>
</table>

</body>
</html>
