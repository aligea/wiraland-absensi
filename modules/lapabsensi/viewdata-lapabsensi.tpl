<table class="table table-bordered table-hover table-detail" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Hari</th>
    <th>Tanggal</th>
    {if ($datalaporan.type_view == 'summary')}
      <th>Jml.Karyawan</th>
      <th>Hadir</th>
      <th>Tidak Hadir</th>
      <!--<th>Jam Lembur</th>-->
    {else}  
      <th>Karyawan</th>
      <th>Divisi</th>
      <th>Jabatan</th>
      <th>Datang</th>
      <th>Pulang</th>
      <th>Lembur</th>
    {/if}

  </tr>
</thead>
<tbody>
{$saldo = 0}
{counter assign=i start=1 print=false}
{foreach from=$datalaporan.data item=laporan}
  <tr>
    <td>{$i}</td>
    <td>{$laporan.hari}</td>
    <td>{$laporan.tanggal}</td>

    {if ($datalaporan.type_view == 'summary')}
      <td>{$laporan.jml_karyawan}</td>
      <td>{$laporan.hadir}</td>
      <td>{$laporan.tidak_hadir}</td>
      <!--<td>{$laporan.jml_durasi_lembur}</td>-->
    {else}
      <td>{$laporan.namakaryawan} / {$laporan.kodekaryawan}</td>
      <td>{$laporan.divisi}</td>
      <td>{$laporan.nama_jabatan}</td>
      <td>{$laporan.checkin}</td>
      <td>{$laporan.checkout}</td>
      <td>
      	{if $laporan.jml_durasi_lembur > 0}
        	{pembilang_waktu_jam_menit($laporan.jml_durasi_lembur)}
        {else}
        	-    
        {/if}
      </td>
    {/if}
  </tr>
  {counter}
{/foreach}  
</tbody>
<tfoot>
</tfoot>
</table>

