<?php /* Smarty version Smarty-3.0.8, created on 2015-11-19 17:03:27
         compiled from "E:\xampp-php5.4\htdocs\chinhuat\app/modules/laptransperkategori/print-laptransperkategori.tpl" */ ?>
<?php /*%%SmartyHeaderCode:32279564d9e6f9c9f29-10028192%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4166f5e82a5d595cf155cecf2023a546cb10a452' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\chinhuat\\app/modules/laptransperkategori/print-laptransperkategori.tpl',
      1 => 1447927402,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '32279564d9e6f9c9f29-10028192',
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
<title>Laporan Transaksi Jurnal</title>
</head>
<body>
<div class="container">
  <div class="row">
    <div class="col-xs-8">
      <div class="row">
        <div class="col-xs-3" style="padding-top:20px;"><img src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['logo']);?>
" class="img-responsive" /></div>
        <div class="col-xs-9">
          <h3><?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
</h3>
          <div><em><?php echo $_smarty_tpl->getVariable('allsettings')->value['alamat'];?>
</em></div>
          <div><em>Telp. <?php echo $_smarty_tpl->getVariable('allsettings')->value['telpon'];?>
</em></div>
          <div><em>Email. <?php echo $_smarty_tpl->getVariable('allsettings')->value['email'];?>
</em></div>
        </div>
      </div>
    </div>
    <div class="col-xs-4" align="center">
      <h4>Lap. Transaksi Per Kategori</h4>
      <strong>Periode : </strong><?php echo $_smarty_tpl->getVariable('tglmulai')->value;?>
 / <?php echo $_smarty_tpl->getVariable('tglakhir')->value;?>
 </div>
  </div>
  <div class="row">
    <div class="col-xs-12">
      <div class="clearfix">
        <hr>
      </div>
      <div class="table-responsive"> <?php $_template = new Smarty_Internal_Template("modules/laptransperkategori/viewdata-laptransperkategori.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?> </div>
    </div>
  </div>
</div>
</body>
</html>
