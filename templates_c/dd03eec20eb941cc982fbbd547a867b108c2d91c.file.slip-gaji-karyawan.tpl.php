<?php /* Smarty version Smarty-3.0.8, created on 2016-04-15 17:51:50
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/payroll/slip-gaji-karyawan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:221515710c7c6d8c963-70272321%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'dd03eec20eb941cc982fbbd547a867b108c2d91c' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/payroll/slip-gaji-karyawan.tpl',
      1 => 1460717500,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '221515710c7c6d8c963-70272321',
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
/assets/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" media="print" />

<title>SLIP GAJI KARYAWAN <?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
 </title>


<style type="text/css">
  @page { 
    size: A4;
    margin: 0;
  }
  @media print {
	    .container {
	        margin: 0;
	        border: initial;
	        border-radius: initial;
	        width: initial;
	        min-height: initial;
	        box-shadow: initial;
	        background: initial;
	        page-break-after: always;
	    }
	}
	body, .container{
	border:none;	
	}
	.item_invoice{
	border:2px dotted #000;
	padding:2px 5px;
	}
	.gunting{
	margin-bottom:20px;
	margin-top:20px;
	}
.table{
margin-top:10px;
margin-bottom:0px;
}
</style>


</head>
<body>

<?php $_smarty_tpl->tpl_vars['k'] = new Smarty_variable(1, null, null);?>
<?php  $_smarty_tpl->tpl_vars['detail'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data')->value['detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['detail']->key => $_smarty_tpl->tpl_vars['detail']->value){
?>
	<?php if (($_smarty_tpl->getVariable('k')->value%2==1)){?> 	
	<div class="container">
	<?php }?>

    <div class="item-post" id="detail_<?php echo $_smarty_tpl->tpl_vars['detail']->value['id'];?>
">
      <div class="row">
        <div class="col-xs-8">
          <div class="row" >
            <div class="col-xs-3"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/image/resize?h=100&w=100&file=<?php echo $_smarty_tpl->tpl_vars['detail']->value['images'];?>
" class="img-responsive" /></div>
            <div class="col-xs-9">
              <h4><?php echo $_smarty_tpl->getVariable('data')->value['header']['nama_company'];?>
</h4>
              <div class="baris">
                <span class="kolom1">Kode Karyawan</span> 
                <span class="kolom2">: <?php echo $_smarty_tpl->tpl_vars['detail']->value['kodekaryawan'];?>
</span>
              </div>
              <div class="baris">
                <span class="kolom1">Nama</span> 
                <span class="kolom2">: <?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_karyawan'];?>
</span>
              </div>
              <div class="baris">
                <span class="kolom1">Jabatan</span> 
                <span class="kolom2">: <?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_jabatan'];?>
</span>
              </div>
            
            </div>
          </div>
        </div>
        <div class="col-xs-4">
          <h4>SLIP GAJI</h4>
              <div class="baris">
                <span class="kolom1">Tanggal</span> 
                <span class="kolom2">: <?php echo date('d-M-y',strtotime($_smarty_tpl->getVariable('data')->value['header']['tanggal']));?>
</span>
              </div>
              <div class="baris">
                <span class="kolom1">Referensi</span> 
                <span class="kolom2">: <?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
</span>
              </div>
              <div class="baris">
                <span class="kolom1">Total</span> 
                <span class="kolom2">: Rp.<?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['detailgaji']['total']);?>
</span>
              </div>
        </div>
      </div>
      <div class="row">
        <div class="col-xs-12">
          
          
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
        <th>Ket.</th>
        <th>Jumlah</th>
      </tr>
    </thead>
    <tbody>
    <?php  $_smarty_tpl->tpl_vars['detailgaji'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['detail']->value['detailgaji']['info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['detailgaji']->key => $_smarty_tpl->tpl_vars['detailgaji']->value){
?>
      <tr>
        <td><?php echo $_smarty_tpl->tpl_vars['detailgaji']->value['hari'];?>
</td>
        <td><?php echo date('d-M-y',strtotime($_smarty_tpl->tpl_vars['detailgaji']->value['tanggal']));?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['detailgaji']->value['divisi'];?>
</td>
        <td class="text-right"><?php echo $_smarty_tpl->tpl_vars['detailgaji']->value['masuk'];?>
</td>
        <td class="text-right"><?php echo $_smarty_tpl->tpl_vars['detailgaji']->value['pulang'];?>
</td>
        <td class="text-right"><?php echo $_smarty_tpl->tpl_vars['detailgaji']->value['durasi_lembur'];?>
</td>
        <td class="text-right"><?php echo $_smarty_tpl->tpl_vars['detailgaji']->value['upah_lembur'];?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['detailgaji']->value['status'];?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['detailgaji']->value['keterangan'];?>
</td>
        <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detailgaji']->value['jumlahdata']);?>
</td>
      </tr>
    <?php }} ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="9" class="text-right">Total</td>
        <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['detailgaji']['total']);?>
</td>
      </tr>
    </tfoot>
    </table>
          </div>
        
        <div class="row">
        	<div class="col-xs-6">
<div style="padding:0;margin:0;font-style:italic;font-size:x-small;">
D.L = Durasi Lembur;
U.L = Upah Lembur;
Ket. = Keterangan;
</div>
            </div>
            <div class="col-xs-6">
            	<div class="text-right" style="font-size:9px;font-style:italic;">Dicetak pada : <?php echo date('Y-m-d H:i:s');?>
</div>
            </div>
        </div>
        
        </div>
      </div>
    </div>

      <div class="gunting">
      	<hr>
      </div>  

		<?php if (($_smarty_tpl->getVariable('k')->value%2==0)){?> 
		
	</div>
		<?php }?>

		<?php $_smarty_tpl->tpl_vars['k'] = new Smarty_variable($_smarty_tpl->getVariable('k')->value+1, null, null);?>
<?php }} ?>
</div>


</body>
</html>
