<?php /* Smarty version Smarty-3.0.8, created on 2016-01-05 17:44:00
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/print/slip-gaji-karyawan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3367568b9e70c24d69-74783906%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0bca6ae54f170a16190ab1feddbd577ad4631028' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/print/slip-gaji-karyawan.tpl',
      1 => 1451988440,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3367568b9e70c24d69-74783906',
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
<title>SLIP GAJI KARYAWAN</title>
</head>
<body>
<div class="container" id="wrapper">

<div class="item-post" id="">
  <div class="row">
    <div class="col-xs-8">
      <div class="row" >
        <div class="col-xs-3" style="padding-top:20px;"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/image/resize?h=100&w=100&file=[baseurlroot]/images/pasphoto1.jpg" class="img-responsive" /></div>
        <div class="col-xs-9">
          <h3>ARTA MEGA BIZPARK</h3>
          <div class="baris">
          	<span class="kolom1">Kode Karyawan</span> 
            <span class="kolom2">: K122</span>
          </div>
          <div class="baris">
          	<span class="kolom1">Nama</span> 
            <span class="kolom2">: Eka Yuniar Rahayu</span>
          </div>
          <div class="baris">
          	<span class="kolom1">Jam kerja</span> 
            <span class="kolom2">: Pagi-Sore (Senin-Sabtu) [08:30 - 17:00]</span>
          </div>
        
        </div>
      </div>
    </div>
    <div class="col-xs-4">
      <h3>SLIP GAJI</h3>
          <div class="baris">
          	<span class="kolom1">Tanggal</span> 
            <span class="kolom2">: <?php echo date('d-M-y',strtotime('2016-01-16'));?>
<!--[tanggal keluar gaji]--></span>
          </div>
          <div class="baris">
          	<span class="kolom1">Referensi</span> 
            <span class="kolom2">: P.16/I/01 <!--[kode penggajian]--></span>
          </div>
          <div class="baris">
          	<span class="kolom1">Total</span> 
            <span class="kolom2">: Rp 362,500</span>
          </div>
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
    <th>Masuk</th>
    <th>Pulang</th>
    <th>Durasi Lembur</th>
    <th>Upah Lembur</th>
    <th>Status</th>
    <th>Keterangan</th>
    <th>Jumlah</th>
  </tr>
</thead>
<tbody>
  <tr>
    <td><?php echo namahari_indo('2016-01-09');?>
</td>
    <td><?php echo date('d-M-y',strtotime('2016-01-09'));?>
</td>
    <td class="text-right">-</td>
    <td class="text-right">-</td>
    <td class="text-right">0</td>
    <td class="text-right">0</td>
    <td>Tidak Hadir</td>
    <td>-</td>
    <td class="text-right">Rp 0</td>
  </tr>
  <tr>
    <td><?php echo namahari_indo('2016-01-11');?>
</td>
    <td><?php echo date('d-M-y',strtotime('2016-01-11'));?>
</td>
    <td class="text-right">08:00</td>
    <td class="text-right">17:05</td>
    <td class="text-right">0</td>
    <td class="text-right">0</td>
    <td>Hadir</td>
    <td>On time</td>
    <td class="text-right">Rp 90,000</td>
  </tr>
  <tr>
    <td><?php echo namahari_indo('2016-01-12');?>
</td>
    <td><?php echo date('d-M-y',strtotime('2016-01-12'));?>
</td>
    <td class="text-right">08:03</td>
    <td class="text-right">17:05</td>
    <td class="text-right"><?php echo pembilang_waktu_jam_menit(0);?>
</td>
    <td class="text-right">0</td>
    <td>Hadir</td>
    <td>On time</td>
    <td class="text-right">Rp 90,000</td>
  </tr>
  <tr>
    <td><?php echo namahari_indo('2016-01-13');?>
</td>
    <td><?php echo date('d-M-y',strtotime('2016-01-13'));?>
</td>
    <td class="text-right">08:25</td>
    <td class="text-right">19:05</td>
    <td class="text-right"><?php echo pembilang_waktu_jam_menit(65);?>
</td>
    <td class="text-right">32,500</td>
    <td>Hadir</td>
    <td>Lembur</td>
    <td class="text-right">Rp 122,500</td>
  </tr>
  <tr>
    <td><?php echo namahari_indo('2016-01-14');?>
</td>
    <td><?php echo date('d-M-y',strtotime('2016-01-14'));?>
</td>
    <td class="text-right">08:03</td>
    <td class="text-right">17:05</td>
    <td class="text-right">0</td>
    <td class="text-right">0</td>
    <td>Hadir</td>
    <td>Ontime</td>
    <td class="text-right">Rp 90,000</td>
  </tr>
  <tr>
    <td><?php echo namahari_indo('2016-01-15');?>
</td>
    <td><?php echo date('d-M-y',strtotime('2016-01-15'));?>
</td>
    <td class="text-right">08:25</td>
    <td class="text-right">14:00</td>
    <td class="text-right">0</td>
    <td class="text-right">0</td>
    <td>Hadir</td>
    <td>Pulang lebih awal</td>
    <td class="text-right">Rp 60,000</td>
  </tr>
</tbody>
<tfoot>
  <tr>
    <td colspan="8" class="text-right">Total</td>
    <td class="text-right">Rp. 362,500</td>
  </tr>
</tfoot>
</table>

<!-- 
upah gaji 8.30 - 17.00 = 90000


 -->    
      </div>
    
    <div class="text-right" style="font-size:9px;font-style:italic;">Dicetak pada : <?php echo date('Y-m-d H:i:s');?>
</div>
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
