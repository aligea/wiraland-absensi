<?php
require 'config.php';
require 'libraries/class/izyredbean.php';

$jam_awal = '08:00';
$jam_akhir = '17:00';

//-- total jam kerja = (selisih jam_pulang dan jam_masuk) lalu di kurangi durasi jam istirahat [dalam satuan menit]

list($hari, $bulan, $tahun) = explode('-', date('d-m-Y'));

list($jam, $menit, $detik) = explode(':', $jam_awal);
$dt_awal = mktime($jam, $menit, $detik, $bulan, $hari, $tahun);

list($jam, $menit, $detik) = explode(':', $jam_akhir);
$dt_akhir = mktime($jam, $menit, $detik, $bulan, $hari, $tahun);

//-- satuan detik
$dt_selisih = $dt_akhir - $dt_awal;

//echo $dt_selisih / 60;

$satu = izy::findOne('tb_setting');
//$dua = izy::findOne('tb_setting');
//$dua = izy::dup($satu);

//$satu->email = 'satu@gmail.com';


$tiga[1]['s'] = 'l';

//echo gettype($tiga);

//echo $satu->email .'<br>'. $dua->email;

$satu->nama = $satu->id.'_'.$satu->password;
$satu->password = 'abcd1234';

//echo json_encode($satu->nama);

$jumlahmenit = 2400;
//echo pembilang_waktu_jam_menit($jumlahmenit);

function pembilang_waktu_jam_menit($jumlahmenit){
	$jumlahjam = floor($jumlahmenit / 60);
	$sisamenit = $jumlahmenit % 60;
	if($jumlahmenit < 60){
		return $jumlahmenit.' menit';
	}
	if($sisamenit == 0){
		return $jumlahjam.' jam';
	}else{
		return $jumlahjam." jam, ".$sisamenit." menit";
	}
}

echo strlen(time());
echo '<br>';
echo strlen(date("YmdHis"));

?>