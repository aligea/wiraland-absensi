<?php /* Smarty version Smarty-3.0.8, created on 2015-11-14 18:23:53
         compiled from "E:\xampp-php5.4\htdocs\chinhuat\app/modules/dashboard/post-dashboard.tpl" */ ?>
<?php /*%%SmartyHeaderCode:31215564719c9aba1b8-02655879%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'aa2bbea1a5bf372a6bd44aede42774c517c53d0e' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\chinhuat\\app/modules/dashboard/post-dashboard.tpl',
      1 => 1447500226,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '31215564719c9aba1b8-02655879',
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

<div class="row">
  <div class="col-lg-3 col-xs-6">
    <!-- small box -->
    <div class="small-box bg-aqua">
      <div class="inner">
        <h4>Rp. <?php echo number_format($_smarty_tpl->getVariable('setting')->value['saldo']);?>
</h4>
        <p>Saldo saat ini</p>
      </div>
      <div class="icon"> <i class="ion ion-bag"></i> </div>
      <a class="small-box-footer" href="#">More info <i class="fa fa-arrow-circle-right"></i></a> </div>
  </div>
  <!-- ./col -->
  <div class="col-lg-3 col-xs-6">
    <!-- small box -->
    <div class="small-box bg-green">
      <div class="inner">
        <h4><?php echo number_format($_smarty_tpl->getVariable('transaksi_info')->value['jumlahtransaksi']);?>
 transaksi</h4>
        <p>Transaksi jurnal bulan ini.</p>
      </div>
      <div class="icon"> <i class="ion ion-stats-bars"></i> </div>
      <a class="small-box-footer" href="#">More info <i class="fa fa-arrow-circle-right"></i></a> </div>
  </div>
  <!-- ./col -->
  <div class="col-lg-3 col-xs-6">
    <!-- small box -->
    <div class="small-box bg-yellow">
      <div class="inner">
        <h4>Rp. <?php echo number_format($_smarty_tpl->getVariable('transaksi_info')->value['jumlahdebit']);?>
</h4>
        <p>Total debet bulan ini.</p>
      </div>
      <div class="icon"> <i class="ion ion-person-add"></i> </div>
      <a class="small-box-footer" href="#">More info <i class="fa fa-arrow-circle-right"></i></a> </div>
  </div>
  <!-- ./col -->
  <div class="col-lg-3 col-xs-6">
    <!-- small box -->
    <div class="small-box bg-red">
      <div class="inner">
        <h4>Rp. <?php echo number_format($_smarty_tpl->getVariable('transaksi_info')->value['jumlahkredit']);?>
</h4>
        <p>Total kredit bulan ini.</p>
      </div>
      <div class="icon"> <i class="ion ion-pie-graph"></i> </div>
      <a class="small-box-footer" href="#">More info <i class="fa fa-arrow-circle-right"></i></a> </div>
  </div>
  <!-- ./col -->
</div>

<div class="row">
<div class="col-xs-12">
<form class="form-inline" id="frmlaporan" name="frmlaporan" method="post" action="javascript:return;">
<div class="input-group">
<select name="bulan" id="bulan" title="Pilih bulan" class="form-control">
<?php $_smarty_tpl->tpl_vars['x'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['x']->step = 1;$_smarty_tpl->tpl_vars['x']->total = (int)ceil(($_smarty_tpl->tpl_vars['x']->step > 0 ? 12+1 - (1) : 1-(12)+1)/abs($_smarty_tpl->tpl_vars['x']->step));
if ($_smarty_tpl->tpl_vars['x']->total > 0){
for ($_smarty_tpl->tpl_vars['x']->value = 1, $_smarty_tpl->tpl_vars['x']->iteration = 1;$_smarty_tpl->tpl_vars['x']->iteration <= $_smarty_tpl->tpl_vars['x']->total;$_smarty_tpl->tpl_vars['x']->value += $_smarty_tpl->tpl_vars['x']->step, $_smarty_tpl->tpl_vars['x']->iteration++){
$_smarty_tpl->tpl_vars['x']->first = $_smarty_tpl->tpl_vars['x']->iteration == 1;$_smarty_tpl->tpl_vars['x']->last = $_smarty_tpl->tpl_vars['x']->iteration == $_smarty_tpl->tpl_vars['x']->total;?>
	<option value="<?php echo $_smarty_tpl->tpl_vars['x']->value;?>
" <?php if ($_smarty_tpl->tpl_vars['x']->value==date('m')){?> selected="selected" <?php }?>><?php echo date('F',strtotime("01-".($_smarty_tpl->tpl_vars['x']->value)."-2015"));?>
</option>
<?php }} ?>
</select>
</div>
<div class="input-group">
<select name="tahun" id="tahun" title="Pilih tahun" class="form-control">
	<?php $_smarty_tpl->tpl_vars['tahun'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['tahun']->step = 1;$_smarty_tpl->tpl_vars['tahun']->total = (int)ceil(($_smarty_tpl->tpl_vars['tahun']->step > 0 ? (2015+5)+1 - (2015) : 2015-((2015+5))+1)/abs($_smarty_tpl->tpl_vars['tahun']->step));
if ($_smarty_tpl->tpl_vars['tahun']->total > 0){
for ($_smarty_tpl->tpl_vars['tahun']->value = 2015, $_smarty_tpl->tpl_vars['tahun']->iteration = 1;$_smarty_tpl->tpl_vars['tahun']->iteration <= $_smarty_tpl->tpl_vars['tahun']->total;$_smarty_tpl->tpl_vars['tahun']->value += $_smarty_tpl->tpl_vars['tahun']->step, $_smarty_tpl->tpl_vars['tahun']->iteration++){
$_smarty_tpl->tpl_vars['tahun']->first = $_smarty_tpl->tpl_vars['tahun']->iteration == 1;$_smarty_tpl->tpl_vars['tahun']->last = $_smarty_tpl->tpl_vars['tahun']->iteration == $_smarty_tpl->tpl_vars['tahun']->total;?>
	<option value="<?php echo $_smarty_tpl->tpl_vars['tahun']->value;?>
" <?php if ($_smarty_tpl->tpl_vars['tahun']->value==date('Y')){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['tahun']->value;?>
</option>
    <?php }} ?>
</select>
</div>

<button type="button" class="btn" title="Tutup bulan" onclick="tutupbulan()"><i class="fa fa-check"></i> Tutup Bulan / Penyesuaian Saldo</button>
</form>
<script>
function tutupbulan(){
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/dashboard/tutupbulan',
	  data : $('#frmlaporan').serialize(),
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    toastr["error"](response.statusText);
	  },
	  success: function(response){
	    var result = $.trim(response);
		if(result == 'berhasil'){
		  toastr["success"]("Berhasil di update.");
		  loadSaldo();
		}else{
		  toastr["error"](response);
		}
	  }	
	});
}
</script>
</div>
</div>

<!--
<div class="row" align="right"><button type="button" class="btn btn-default" onclick="$('#developer-info').slideToggle();">Informasi pengembang software</button></div>

<div class="row" id="developer-info" style="display:none;">
  <div class="col-xs-12">
    <div class="page-header">
      <h3><a href="http://izywebstore.com" target="_blank">Mitra Jaya Solusindo</a></h3>
    </div>
    <dl>
      <dt>Address.</dt>
      <dd>Lantai 2 Blok SS 36 No.7-8 Paladium Mall.</dd>
      <dt>Phone.</dt>
      <dd>+62 821 6864 5151</dd>
      <dt>Email.</dt>
      <dd><a href="mailto:it@mjsolusindo.com">it@mjsolusindo.com</a>, <a href="mailto:support@mjsolusindo.com">support@mjsolusindo.com</a>, <a href="mailto:cs@mjsolusindo.com">cs@mjsolusindo.com</a></dd>
      <dt>Yahoo Messanger.</dt>
      <dd><a href="ymsgr:sendim?izystore01" title="Izy Satu">izystore01</a>, <a href="ymsgr:sendim?izystore02" title="Izy Dua">izystore02</a>, <a href="ymsgr:sendim?izystore03" title="Izy Tiga">izystore03</a></dd>
    </dl>
  </div>
</div>
-->