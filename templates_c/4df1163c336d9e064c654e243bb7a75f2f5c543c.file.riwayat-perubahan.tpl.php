<?php /* Smarty version Smarty-3.0.8, created on 2016-04-15 16:45:37
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/dashboard/riwayat-perubahan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:319045710b841092b74-07431252%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4df1163c336d9e064c654e243bb7a75f2f5c543c' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/dashboard/riwayat-perubahan.tpl',
      1 => 1460709146,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '319045710b841092b74-07431252',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table class="table table-striped table-bordered table-hover">
  <thead>
    <tr>
      <th>Tanggal</th>
      <th>Modul</th>
      <th>Keterangan</th>
    </tr>
  </thead>
  <tbody><!-- row teratas yang paling terbaru -->
    <tr>
      <td>2016-04-15</td>
      <td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payroll">Penggajian</a></td>
      <td>Perubahan cetak rekap penggajian, hasil print di buatkan per lembar untuk tiap divisi berikut juga dengan tanda tangan pihak yang berkepentingan.</td>
    </tr>
    <tr>
      <td>2016-04-11</td>
      <td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payroll">Penggajian</a></td>
      <td>Perubahan di halaman lihat listing penggajian (cetak rekap), menampilkan lebih detail karyawan yang digaji per divisi.</td>
    </tr>
    <tr>
      <td>2016-03-31</td>
      <td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payroll">Penggajian</a></td>
      <td>Perubahan di halaman lihat listing penggajian (cetak rekap), hanya menampilkan karyawan yang ada nilai gajinya saja dan mengelompokkannya per divisi.</td>
    </tr>
    <tr>
      <td>2016-03-31</td>
      <td>Database</td>
      <td>Penambahan struktur database, untuk menyesuaikan sistem agar dapat mereview penggajian per karyawan sampai per divisi.</td>
    </tr>
    <tr>
      <td>2016-03-30</td>
      <td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/dashboard">Dashboard</a></td>
      <td>Penambahan tombol - tambah fitur lihat riwayat perubahan aplikasi.</td>
    </tr>
  </tbody>
</table>
