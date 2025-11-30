<?php /* Smarty version Smarty-3.0.8, created on 2016-03-31 16:04:33
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/dashboard/post-dashboard.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3134156fce8217aa4e9-61369740%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b22a729f46bb6454f6575c40da16c1aad1dfe494' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/dashboard/post-dashboard.tpl',
      1 => 1459415069,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3134156fce8217aa4e9-61369740',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
<h1><?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
 - <?php echo $_smarty_tpl->getVariable('allsettings')->value['metatitle'];?>
</h1>
</div>

<h1><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/client.apk">Download android app </a></h1>


<br />
<div class="row">
	<div class="col-xs-12">
<button type="button" class="btn btn-default" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-info"></i> Riwayat Perubahan Aplikasi</button>

<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Riwayat Perubahan Aplikasi</h4>
      </div>
      <div class="modal-body">
      	<div class="table-responsive">
      	  <?php $_template = new Smarty_Internal_Template(($_smarty_tpl->getVariable('basepath')->value)."/modules/dashboard/riwayat-perubahan.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
        </div>
        
<div class="row" id="developer-info">
  <div class="col-xs-12">
    <div class="page-header">
      <h3><a href="http://izywebstore.com" target="_blank">Mitra Jaya Solusindo</a></h3>
    </div>
    <dl>
      <dt>Alamat.</dt>
      <dd>Lantai 2 Blok SS 36 No.7-8 Paladium Mall. Medan.</dd>
      <dt>Telp.</dt>
      <dd>+62 821 6864 5151</dd>
      <dt>Email.</dt>
      <dd><a href="mailto:it@mjsolusindo.com">it@mjsolusindo.com</a>, <a href="mailto:support@mjsolusindo.com">support@mjsolusindo.com</a>, <a href="mailto:cs@mjsolusindo.com">cs@mjsolusindo.com</a></dd>
      <dt>Yahoo Messanger.</dt>
      <dd><a href="ymsgr:sendim?izystore01" title="Izy Satu">izystore01</a>, <a href="ymsgr:sendim?izystore02" title="Izy Dua">izystore02</a>, <a href="ymsgr:sendim?izystore03" title="Izy Tiga">izystore03</a></dd>
    </dl>
  </div>
</div>
      
      </div>
    </div>
  </div>
</div>

    </div>
</div>
