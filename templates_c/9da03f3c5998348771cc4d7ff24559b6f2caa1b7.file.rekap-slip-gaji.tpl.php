<?php /* Smarty version Smarty-3.0.8, created on 2016-04-15 18:18:52
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/payroll/rekap-slip-gaji.tpl" */ ?>
<?php /*%%SmartyHeaderCode:268255710ce1cc82f66-53448688%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9da03f3c5998348771cc4d7ff24559b6f2caa1b7' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/payroll/rekap-slip-gaji.tpl',
      1 => 1460719123,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '268255710ce1cc82f66-53448688',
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

<link rel="icon" type="image/png" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
'/>
<link rel="icon" href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
' type="image/x-icon" />
<link rel="shortcut icon" href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
' type="image/x-icon" />

<!--<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />-->
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap.min.css">

<title>REKAPITULASI SLIP GAJI <?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
</title>

<style>
/*-- hanya di chrome */
@page {
  size: A4;
margin-left: 0px;
margin-right: 0px;
margin-top: 0px;
margin-bottom: 0px;
}
/*-- */

.container{
	size: A4;
	border: 1px solid #ccc;
	page-break-after: always;
	min-height:100%;
}

#tabel_judul tr td:last-child{
	font-weight:bold;
}
.tglcetak{
	font-size:9px;
	font-style:italic;
	margin-top:10px;
	position:relative;
	bottom:0;
	right:0;
}
.header_laporan{
border-bottom:1px solid #ccc;
margin-bottom:10px;
padding-bottom:10px;
}
h4{
text-transform:uppercase;
}

</style>
</head>
<body>
<div class="container">
    <div class="header_laporan">
      <div class="row">
        <div class="col-xs-6">
              <h4><?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
</h4>
              <div><em><?php echo $_smarty_tpl->getVariable('allsettings')->value['alamat'];?>
</em></div>
              <div><em>Telp. <?php echo $_smarty_tpl->getVariable('allsettings')->value['telpon'];?>
</em></div>
              <div><em>Email. <?php echo $_smarty_tpl->getVariable('allsettings')->value['email'];?>
</em></div>
        </div>
        <div class="col-xs-6" align="center">
          <h4>PENGGAJIAN</h4>
          <table border="0" cellpadding="1" cellspacing="1" width="100%" id="tabel_judul">
          <tr>
            <td>Proyek</td>
            <td width="10">:</td>
            <td><?php echo $_smarty_tpl->getVariable('data')->value['header']['nama_company'];?>
</td>
          </tr>
          <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td><?php echo date('d-M-y',strtotime($_smarty_tpl->getVariable('data')->value['header']['tanggal']));?>
</td>
          </tr>
          <tr>
            <td>Ref.Penggajian</td>
            <td>:</td>
            <td><?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
</td>
          </tr>
          <tr>
            <td>Periode</td>
            <td>:</td>
            <td><?php echo date('Y/m/d',strtotime($_smarty_tpl->getVariable('data')->value['header']['range_tanggal_mulai']));?>
 - <?php echo date('Y/m/d',strtotime($_smarty_tpl->getVariable('data')->value['header']['range_tanggal_akhir']));?>
</td>
          </tr>
          </table>
        </div>
      </div>
    </div>
    <div class="body_laporan">
    <h4>Slip Gaji Karyawan</h4>
    <table class="table table-condensed table-bordered" style="margin-bottom:0;">
    <thead>
      <tr>
        <th width="1">No.</th>
        <th>Karyawan</th>
        <th>Jabatan</th>
        <th>TDK</th>
        <th>TDL</th>
        <th>TUL</th>
        <th>TGTH</th>
        <th width="50">Paraf</th>
      </tr>
    </thead>
    <tbody>
    <?php $_smarty_tpl->tpl_vars['totalgaji'] = new Smarty_variable(0, null, null);?>
    <?php $_smarty_tpl->tpl_vars['nomor'] = new Smarty_variable(1, null, null);?>
    <?php  $_smarty_tpl->tpl_vars['detail'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data')->value['detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['detail']->key => $_smarty_tpl->tpl_vars['detail']->value){
?>
      <tr>
        <td><?php echo $_smarty_tpl->getVariable('nomor')->value;?>
.</td>
        <td><?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_karyawan'];?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_jabatan'];?>
</td>
        <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['tdk']);?>
 hari</td>
        <td class="text-right"><?php echo pembilang_waktu_jam_menit($_smarty_tpl->tpl_vars['detail']->value['tdl']);?>
</td>
        <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['tul']);?>
</td>
        <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['tgth']);?>
</td>
        <td>&nbsp;</td>
      </tr>
      <?php $_smarty_tpl->tpl_vars['nomor'] = new Smarty_variable($_smarty_tpl->getVariable('nomor')->value+1, null, null);?>
      <?php $_smarty_tpl->tpl_vars['totalgaji'] = new Smarty_variable($_smarty_tpl->getVariable('totalgaji')->value+$_smarty_tpl->tpl_vars['detail']->value['tgth'], null, null);?>
    <?php }} ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="6" class="text-right">Total</td>
        <td class="text-right">Rp.<?php echo number_format($_smarty_tpl->getVariable('totalgaji')->value);?>
</td>
        <td>&nbsp;</td>
      </tr>
    </tfoot>
    </table>
    <div style="padding:0;margin:0;font-style:italic;font-size:x-small;margin-bottom:20px;">
    <!--UKPH = Upah Kerja Per Hari;-->
    TDK = Total Durasi Kerja;
    TDL = Total Durasi Lembur;
    TUL = Total Upah Lembur;
    TGTH = Total Gaji Take Home;
    </div>
    </div>
    <div class="footer_laporan">
    <div class="row">
    <div class="col-xs-4" align="center">
      <div>Admin,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    <div class="col-xs-4" align="center">
      <div>Mandor,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    <div class="col-xs-4" align="center">
      <div>SM Proyek,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    </div>
    <div class="row" style="margin-top:20px;">
    <div class="col-xs-6" align="center">
      <div>HR Recuitment,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    <div class="col-xs-6" align="center">
      <div>Direktur,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    </div>
    <div class="text-right tglcetak" >Dicetak pada : <?php echo date('Y-m-d H:i:s');?>
</div>
    </div>
</div>

<div class="container">
    <div class="header_laporan">
      <div class="row">
        <div class="col-xs-6">
              <h4><?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
</h4>
              <div><em><?php echo $_smarty_tpl->getVariable('allsettings')->value['alamat'];?>
</em></div>
              <div><em>Telp. <?php echo $_smarty_tpl->getVariable('allsettings')->value['telpon'];?>
</em></div>
              <div><em>Email. <?php echo $_smarty_tpl->getVariable('allsettings')->value['email'];?>
</em></div>
        </div>
        <div class="col-xs-6" align="center">
          <h4>PENGGAJIAN</h4>
          <table border="0" cellpadding="1" cellspacing="1" width="100%" id="tabel_judul">
          <tr>
            <td>Proyek</td>
            <td width="10">:</td>
            <td><?php echo $_smarty_tpl->getVariable('data')->value['header']['nama_company'];?>
</td>
          </tr>
          <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td><?php echo date('d-M-y',strtotime($_smarty_tpl->getVariable('data')->value['header']['tanggal']));?>
</td>
          </tr>
          <tr>
            <td>Ref.Penggajian</td>
            <td>:</td>
            <td><?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
</td>
          </tr>
          <tr>
            <td>Periode</td>
            <td>:</td>
            <td><?php echo date('Y/m/d',strtotime($_smarty_tpl->getVariable('data')->value['header']['range_tanggal_mulai']));?>
 - <?php echo date('Y/m/d',strtotime($_smarty_tpl->getVariable('data')->value['header']['range_tanggal_akhir']));?>
</td>
          </tr>
          </table>
        </div>
      </div>
    </div>
    <div class="body_laporan">
    <h4>Rekapitulasi Slip Gaji Karyawan</h4>
<table class="table table-condensed table-bordered">
<thead>
  <tr>
    <th width="1">No</th>
    <th>Divisi</th>
    <th>Total.Penggajian</th>
  </tr>
</thead>

<tbody>
<?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable(1, null, null);?>
<?php $_smarty_tpl->tpl_vars['totalsum'] = new Smarty_variable(0, null, null);?>
<?php $_smarty_tpl->tpl_vars['totalkar'] = new Smarty_variable(0, null, null);?>
<?php  $_smarty_tpl->tpl_vars['summary'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data')->value['perdivisi']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['summary']->key => $_smarty_tpl->tpl_vars['summary']->value){
?>  
  <tr>
    <td><?php echo $_smarty_tpl->getVariable('no')->value;?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['summary']->value['nama_divisi'];?>
</td>
    <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['summary']->value['total']);?>
</td>
  </tr>
  <?php $_smarty_tpl->tpl_vars['totalsum'] = new Smarty_variable($_smarty_tpl->getVariable('totalsum')->value+$_smarty_tpl->tpl_vars['summary']->value['total'], null, null);?>
  <?php $_smarty_tpl->tpl_vars['totalkar'] = new Smarty_variable($_smarty_tpl->getVariable('totalkar')->value+$_smarty_tpl->tpl_vars['summary']->value['jlhkaryawan'], null, null);?>
  <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable($_smarty_tpl->getVariable('no')->value+1, null, null);?>
<?php }} ?>
</tbody>
<tfoot>
  <tr>
    <td colspan="2" class="text-right">Total penggajian per divisi :</td>
    <td class="text-right">Rp.<?php echo number_format($_smarty_tpl->getVariable('totalsum')->value);?>
 </td>
  </tr>
  <tr>
    <td colspan="2" class="text-right">Total Penggajian yang dikeluarkan :</td>
    <td class="text-right">Rp.<?php echo number_format($_smarty_tpl->getVariable('totalgaji')->value);?>
 </td>
  </tr>
  <tr>
    <td colspan="2" class="text-right">Selisih Pembulatan : </td>
    <td class="text-right">Rp.<?php echo number_format($_smarty_tpl->getVariable('totalsum')->value-$_smarty_tpl->getVariable('totalgaji')->value);?>
 </td>
  </tr>
</tfoot>
</table>
    </div>
    <div class="footer_laporan">
    <div class="row">
    <div class="col-xs-4" align="center">
      <div>Admin,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    <div class="col-xs-4" align="center">
      <div>Mandor,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    <div class="col-xs-4" align="center">
      <div>SM Proyek,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    </div>
    <div class="row" style="margin-top:20px;">
    <div class="col-xs-6" align="center">
      <div>HR Recuitment,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    <div class="col-xs-6" align="center">
      <div>Direktur,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    </div>
    <div class="text-right tglcetak" >Dicetak pada : <?php echo date('Y-m-d H:i:s');?>
</div>
    </div>
</div>

<?php  $_smarty_tpl->tpl_vars['summary'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data')->value['perdivisi']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['summary']->key => $_smarty_tpl->tpl_vars['summary']->value){
?>
<div class="container">
    <div class="header_laporan">
      <div class="row">
        <div class="col-xs-6">
              <h4><?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
</h4>
              <div><em><?php echo $_smarty_tpl->getVariable('allsettings')->value['alamat'];?>
</em></div>
              <div><em>Telp. <?php echo $_smarty_tpl->getVariable('allsettings')->value['telpon'];?>
</em></div>
              <div><em>Email. <?php echo $_smarty_tpl->getVariable('allsettings')->value['email'];?>
</em></div>
        </div>
        <div class="col-xs-6" align="center">
          <h4>PENGGAJIAN</h4>
          <table border="0" cellpadding="1" cellspacing="1" width="100%" id="tabel_judul">
          <tr>
            <td>Proyek</td>
            <td width="10">:</td>
            <td><?php echo $_smarty_tpl->getVariable('data')->value['header']['nama_company'];?>
</td>
          </tr>
          <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td><?php echo date('d-M-y',strtotime($_smarty_tpl->getVariable('data')->value['header']['tanggal']));?>
</td>
          </tr>
          <tr>
            <td>Ref.Penggajian</td>
            <td>:</td>
            <td><?php echo $_smarty_tpl->getVariable('data')->value['header']['kode'];?>
</td>
          </tr>
          <tr>
            <td>Periode</td>
            <td>:</td>
            <td><?php echo date('Y/m/d',strtotime($_smarty_tpl->getVariable('data')->value['header']['range_tanggal_mulai']));?>
 - <?php echo date('Y/m/d',strtotime($_smarty_tpl->getVariable('data')->value['header']['range_tanggal_akhir']));?>
</td>
          </tr>
          </table>
        </div>
      </div>
    </div>
    <div class="body_laporan">
    <h4><?php echo $_smarty_tpl->tpl_vars['summary']->value['nama_divisi'];?>
</h4>
    	<table class="table table-bordered table-condensed">
        	<thead>
            	<tr>
                	<th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Jabatan</th>
                    <th>Jumlah Gaji</th>
                </tr>
            </thead>
            <tbody>
            <?php $_smarty_tpl->tpl_vars['gajiperdivisi'] = new Smarty_variable(0, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['datasub'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['summary']->value['datasub']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['datasub']->key => $_smarty_tpl->tpl_vars['datasub']->value){
?>
            	<tr>
                	<td><?php echo $_smarty_tpl->tpl_vars['datasub']->value['tanggal'];?>
</td>
                    <td><?php echo $_smarty_tpl->tpl_vars['datasub']->value['karyawan'];?>
 (<?php echo $_smarty_tpl->tpl_vars['datasub']->value['kodekaryawan'];?>
)</td>
                    <td><?php echo $_smarty_tpl->tpl_vars['datasub']->value['jabatan'];?>
</td>
                    <td class="text-right"><?php echo number_format($_smarty_tpl->tpl_vars['datasub']->value['total_gaji']);?>
</td>
                </tr>
                <?php $_smarty_tpl->tpl_vars['gajiperdivisi'] = new Smarty_variable($_smarty_tpl->getVariable('gajiperdivisi')->value+$_smarty_tpl->tpl_vars['datasub']->value['total_gaji'], null, null);?>
             <?php }} ?>   
            </tbody>
            <tfoot>
            	<tr>
                	<td colspan="3" class="text-right">Total Penggajian : </td>
                    <td class="text-right"><?php echo number_format($_smarty_tpl->getVariable('gajiperdivisi')->value);?>
</td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="footer_laporan">
    <div class="row">
    <div class="col-xs-4" align="center">
      <div>Admin,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    <div class="col-xs-4" align="center">
      <div>Mandor,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    <div class="col-xs-4" align="center">
      <div>SM Proyek,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    </div>
    <div class="row" style="margin-top:20px;">
    <div class="col-xs-6" align="center">
      <div>HR Recuitment,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    <div class="col-xs-6" align="center">
      <div>Direktur,</div>
         <br><br>
        <div>(_________________)</div>
    </div>
    </div>
    <div class="text-right tglcetak" >Dicetak pada : <?php echo date('Y-m-d H:i:s');?>
</div>
    </div>
</div>
<?php }} ?>

</body>
</html>
