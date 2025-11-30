<table class="table table-bordered table-hover table-detail table-condensed" id="table-data" width="100%">
<thead>
  <tr>
    <th>Tanggal</th>
    <th>Ref.</th>
    <th>Jlh.Divisi</th>
    <th>Jlh.Karyawan</th>
    <th>Total Penggajian</th>
  </tr>
</thead>
<tbody>
{$total_karyawan = 0}
{$total_penggajian = 0}
{foreach from=$datalaporan.summary item=laporan}
  <tr>
    <td>{$laporan.tanggal}</td>
    <td><a href="{$baseurl}/payroll/detail/{$laporan.id}{$datalaporan.params}" target="_blank">{$laporan.kode}</a></td>
    <td class="text-right">{number_format($laporan.jlhdivisi)}</td>
    <td class="text-right">{number_format($laporan.jlhkaryawan)}</td>
    <td class="text-right">{number_format($laporan.total)}</td>
  </tr>
  {$total_penggajian = $total_penggajian + $laporan.total}
{/foreach}  
</tbody>
<tfoot>
  <tr class="warning" style="font-weight:bolder;">
    <td colspan="4" class="text-right">Total</td>
    <td class="text-right">{number_format($total_penggajian)}</td>
  </tr>
</tfoot>
</table>

<hr />

{foreach from=$datalaporan.detail item=lapdetail}
<div class="col-md-6">
<h4>{$lapdetail.nama_company}-{$lapdetail.nama_divisi}</h4>
    <table class="table table-bordered table-condensed">
    <thead>
      <tr>
        <th>Tanggal</th>
        <th>Ref</th>
        <th>Jlh.Karyawan</th>
        <th>Total.Penggajian</th>
      </tr>
    </thead>
    <tbody>
    {$total = 0}
    {foreach from=$lapdetail.data item=data}
      <tr>
        <td>{$data.tanggal}</td>
        <td>{$data.kode}</td>
        <td class="text-right">{$data.jlhkaryawan}</td>
        <td class="text-right">{number_format($data.totalgaji)}</td>
      </tr>
      {$total = $total + $data.totalgaji}
    {/foreach}
    </tbody>
    <tfoot>
      <tr>
        <td colspan="3" class="text-right">Total {$lapdetail.nama_company}-{$lapdetail.nama_divisi}</td>
        <td class="text-right">{number_format($total)}</td>
      </tr>
    </tfoot>
    </table>
</div>
{/foreach}