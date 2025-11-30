<table class="table table-bordered table-hover table-detail" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Tanggal</th>
    <th>Transaksi</th>
    <th>Debit</th>
    <th>Kredit</th>
    <th>Saldo</th>
  </tr>
</thead>
<tbody>
{$no = 1}
{$saldo = 0}
{$totaldebit = 0}
{$totalkredit = 0}
{foreach from=$datalaporan item=laporan}
	{$debit = '-'}
    {$kredit = '-'}
    {if $laporan.jenis == 0}
      {$debit = number_format($laporan.jumlah)}
      {$kredit = '-'}
      {$saldo = $saldo + $laporan.jumlah}
      {$totaldebit = $totaldebit + $laporan.jumlah}  
    {else}
      {$debit = '-'}  
      {$kredit = number_format($laporan.jumlah)}
      {$saldo = $saldo - $laporan.jumlah}
      {$totalkredit = $totalkredit + $laporan.jumlah}
    {/if}
  <tr>
    <td>{$no}.</td>
    <td>{$laporan.tanggal}</td>
    <td style="text-align:left;">{$laporan.kodetransaksi} - {$laporan.kodekategori} - {$laporan.nama_item}</td>
    <td class="text-right text-success">{$debit}</td>
    <td class="text-right text-danger">{$kredit}</td>
    <td style="text-align:right;">{number_format($saldo)}</td>
  </tr>
  {$no = $no + 1}
{/foreach}  
</tbody>
<tfoot>
  <tr class="warning" style="font-weight:bolder;">
    <td colspan="3">Total / Saldo Akhir</td>
    <td style="text-align:right;">Rp. {number_format($totaldebit)}</td>
    <td style="text-align:right;">Rp. {number_format($totalkredit)}</td>
    <td style="text-align:right;">Rp. {number_format($saldo)}</td>
  </tr>
</tfoot>
</table>

