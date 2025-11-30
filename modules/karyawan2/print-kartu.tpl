<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Smart Attend - ID Card</title>

<link rel="stylesheet" type="text/css" href="{$baseurl}/modules/karyawan/css/style.css" media="screen"/>
<link rel="stylesheet" type="text/css" href="{$baseurl}/modules/karyawan/css/style.css" media="print"/>
</head>

<body>

<table cellpadding="0" cellspacing="0" border="0" align="center" class="tablemain">

   {foreach from=$data_karyawan item=karyawan} 
	<tr class="rowmain">
    	<td class="colmain">
        	<div class="depan">
                <div class="wrapper">
                    <div class="header">
                        <div class="lobang"></div>
                        <div class="logo">
                            {$karyawan.company}
                            <div class="tagline-logo">Matrix - Construction &amp; Infrastruktur</div>
                        </div>
                    </div>
                    <div class="photo"><img src="{str_replace('[baseurlroot]', $baseurl, $karyawan.images)}" /></div>
                    <table cellpadding="0" cellspacing="0" class="nama"><tr><td>{$karyawan.nama}</td></tr></table>
                    <div class="kode-karyawan">{$karyawan.kodekaryawan}-{$karyawan.kode_jabatan}</div>
                </div>
            </div>
        </td>
    	<td class="colmain">
        	<div class="belakang">
                <div class="wrapper">
                    <div class="header">
                        <div class="lobang"></div>
                    </div>
                    <div class="ketentuan">
                        <h2>KETENTUAN</h2>
                        <ol>
                            <li>Kartu ini milik MATRIX dan hanya dapat digunakan oleh karyawan sebagaimana yang tercantum pada kartu ini.</li>
                            <li>Kartu ini wajib dipakai setiap selama berada di areal kerja</li>
                            <li>Kehilangan atau kerusakan kartu pengenal harap segera melaporkan ke personalia MATRIX dan biaya penggantian kartu menjadi tanggung jawab pengekang kartu</li>
                            <li>Kartu harus dikembalikan bila karyawan berhenti bekerja</li>
                            <li>Jika pemegang kartu sedang menjalani sanksi atas pelanggaran peraturan perusahaan maka kartu ini akan ditarik sementara dalam jangka waktu tertentu</li>
                            <li>Dilarang meminjamkan atau memindahtangankan kartu ini ke pihak lain</li>
                            <li>Jika kartu ini ditemukan harap dikembalikan</li>
                        </ol>
                    </div>  
                    <div class="barcode" align="center"><img src="{$karyawan.qrcode}" /></div>
                </div>        
            </div>
        </td>
    </tr>
    {/foreach}
</table>

</body>
</html>
