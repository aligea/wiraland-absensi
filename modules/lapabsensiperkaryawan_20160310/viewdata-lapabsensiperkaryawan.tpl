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
      <td>{date('H:i', strtotime($laporan.shift_masuk))} - {date('H:i', strtotime($laporan.shift_pulang))}</td>
      <td>{$laporan.jam_masuk}</td>
      <td>{$laporan.jam_pulang}</td>
      <td class="text-right">{$laporan.durasi_lembur}</td>

      {if ($laporan.status == 1)}
        {$keterangan = 'Ontime'}
      {/if}

      <td>{$keterangan}</td>
    </tr>
    {counter}
  {/foreach}  
  </tbody>
</table>

