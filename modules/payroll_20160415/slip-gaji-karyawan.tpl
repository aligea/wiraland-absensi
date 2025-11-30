<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" />
<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" media="print" />
<link rel="shortcut icon" href="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}" />
<!--<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />-->
<link rel="icon" type="image/png" href="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}'/>
<link rel="icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />
<link rel="shortcut icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />
<link rel="stylesheet" href="{$baseurl}/assets/bootstrap/css/bootstrap.min.css">
<title>SLIP GAJI KARYAWAN</title>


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
	
</style>


</head>
<body>

{$k = 1}
{foreach from=$data.detail item=detail}
	{if ($k%2 == 1)} 	
	<div class="container" id="wrapper">
	{/if}

    <div class="item-post" id="detail_{$detail}">
      <div class="row">
        <div class="col-xs-8">
          <div class="row" >
            <div class="col-xs-3" style="padding-top:20px;"><img src="{$baseurl}/image/resize?h=100&w=100&file={$detail.images}" class="img-responsive" /></div>
            <div class="col-xs-9">
              <h3>{$data.header.nama_company}</h3>
              <div class="baris">
                <span class="kolom1">Kode Karyawan</span> 
                <span class="kolom2">: {$detail.kodekaryawan}</span>
              </div>
              <div class="baris">
                <span class="kolom1">Nama</span> 
                <span class="kolom2">: {$detail.nama_karyawan}</span>
              </div>
              
            
            </div>
          </div>
        </div>
        <div class="col-xs-4">
          <h3>SLIP GAJI</h3>
              <div class="baris">
                <span class="kolom1">Tanggal</span> 
                <span class="kolom2">: {date('d-M-y', strtotime($data.header.tanggal))}</span>
              </div>
              <div class="baris">
                <span class="kolom1">Referensi</span> 
                <span class="kolom2">: {$data.header.kode}</span>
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
    {foreach from=$detail.detailgaji.info item=detailgaji}
      <tr>
        <td>{$detailgaji.hari}</td>
        <td>{date('d-M-y', strtotime($detailgaji.tanggal))}</td>
        <td>{$detailgaji.divisi}</td>
        <td class="text-right">{$detailgaji.masuk}</td>
        <td class="text-right">{$detailgaji.pulang}</td>
        <td class="text-right">{$detailgaji.durasi_lembur}</td>
        <td class="text-right">{$detailgaji.upah_lembur}</td>
        <td>{$detailgaji.status}</td>
        <td>{$detailgaji.keterangan}</td>
        <td class="text-right">{number_format($detailgaji.jumlahdata)}</td>
      </tr>
    {/foreach}
    </tbody>
    <tfoot>
      <tr>
        <td colspan="9" class="text-right">Total</td>
        <td class="text-right">Rp. {number_format($detail.detailgaji.total)}</td>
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
            	<div class="text-right" style="font-size:9px;font-style:italic;">Dicetak pada : {date('Y-m-d H:i:s')}</div>
            </div>
        </div>
        
        </div>
      </div>
    </div>

      <div class="gunting">
      	<hr>
      </div>  

		{if ($k%2 == 0)} 
		
	</div>
		{/if}

		{$k = $k + 1}
{/foreach}
</div>

<script src="{$baseurl}/assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script>
$(document).ready(function(){
	console.log($('#item1').height());
});
</script>

</body>
</html>
