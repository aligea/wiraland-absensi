<h4>Rekapitulasi {$datalaporan.header.kodekategori} - {$datalaporan.header.namakategori}</h4>
<table class="table table-bordered table-hover table-detail" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Transaksi</th>
    <th>Total Debit</th>
    <th>Total Kredit</th>
  </tr>
</thead>
<tbody>
<!--
  <tr>
    <td>1.</td>
    <td>Pemasukan Dana (1 transaksi)</td>
    <td style="text-align:right;">2,500,000</td>
    <td style="text-align:right;">-</td>
  </tr>
-->
{$nomor = 1}
{$totaldebit = 0}
{$totalkredit = 0}
{foreach from=$datalaporan.data item=laporan}  
  <tr>
    <td>{$nomor}.</td>
    <td>{$laporan.nama_item} ({$laporan.frekuensi} transaksi)</td>
    <td style="text-align:right;">
    {if $laporan.jumlahdebit > 0}
    	{number_format($laporan.jumlahdebit)}
        {$totaldebit = $totaldebit + $laporan.jumlahdebit}
    {else}
    	-
    {/if}    
    </td>
    <td style="text-align:right;">
    {if $laporan.jumlahkredit > 0}
    	{number_format($laporan.jumlahkredit)}
        {$totalkredit = $totalkredit + $laporan.jumlahkredit}
    {else}
    	-
    {/if}        
    </td>
  </tr>
  {$nomor = $nomor + 1}
{/foreach}
</tbody>
<tfoot>
  <tr class="warning">
    <td colspan="2">Total</td>
    <td style="text-align:right;">Rp. {number_format($totaldebit)}</td>
    <td style="text-align:right;">Rp. {number_format($totalkredit)}</td>
  </tr>
</tfoot>
</table>
