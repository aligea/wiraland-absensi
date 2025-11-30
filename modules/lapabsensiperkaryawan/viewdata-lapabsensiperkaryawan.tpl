<table class="table table-bordered table-hover table-detail" id="table-data" width="100%">
  <thead>
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Nama</th>
      <th>Divisi</th>
      <th>Jabatan</th>
      <th>Jam Kerja</th>
      <th>Masuk</th>
      <th>Pulang</th>
      <th>Durasi Lembur</th>
      <th>Keterangan</th>
    </tr>
  </thead>
  <tbody>
    <tr>
    {$keterangan = '-'}
    {counter assign=i start=1 print=false}
    {foreach from=$datalaporan item=laporan }
      <td>{$i}.</td>
      <td>{$laporan.tanggal}</td>
      <td>{$laporan.namakaryawan}</td>
      <td>{$laporan.divisi}</td>
      <td>{$laporan.nama_jabatan}</td>
      <td>{date('H:i', strtotime($laporan.jam_masuk))} - {date('H:i', strtotime($laporan.jam_pulang))}</td>
      <td>
      	{if $laporan.checkin}
          {date('H:i', strtotime($laporan.checkin))}
        {else}
        	-
        {/if}
      </td>
      <td>
      	{if $laporan.checkout}
          {date('H:i', strtotime($laporan.checkout))}
        {else}
        	-
        {/if}
      </td>
      <td class="text-right">
      	{if $laporan.durasi_lembur > 0}
        	{pembilang_waktu_jam_menit($laporan.durasi_lembur)}
        {else}
        	-    
        {/if}
      
      </td>
      <td>{$laporan.keterangan}</td>
    </tr>
    {counter}
  {/foreach}  
  </tbody>
</table>

