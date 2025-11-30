<?php
function initApp(){
	$app = \Slim\Slim::getInstance();
	$rooturi = $app->request->getRootUri();

		//-- batasi penggunaan index.php
		if (in_array('index.php', explode('/', $_SERVER['REQUEST_URI']))) {
			$app->redirect(baseurl.'/');
		}

		//-- cek halaman root jika sudah/belum login
		$pathinfo = $app->request()->getResourceUri();
		if ($pathinfo == '/') {
			if (!isset($_SESSION['login_admin'])) {
				$app->redirect(baseurl . '/login');
			} else {
				$app->redirect(baseurl . '/dashboard');
			}
		}

		//-- cek hanya modul login yang bisa diakses jika belum login
		if (!in_array('login', explode('/', $pathinfo))) {
			if (!isset($_SESSION['login_admin'])) {
				$app->redirect(baseurl . '/login');
			}else{
				cekSessionLoginUser();
			}
			
		}

}

function authLoginUser(){
	$app = \Slim\Slim::getInstance();
	$modulePack = $app->router->getCurrentRoute()->name;
	$modulename = explode('-', $modulePack)[0];
	$moduleType = explode('-', $modulePack)[1];
	$moduleQuery = (explode('-', $modulePack)[2] == 'query')? true : false;


	if($modulename == 'novalidate' || $_SESSION['mode'] == 'development'){
		return;
	}

	//var_dump($app->request->getMethod());

	$otorisasiModul = izy::getRow("SELECT A.*, B.single_module
		FROM tb_otorisasi_admin A INNER JOIN tb_otorisasi_module_item B ON A.idmodul = B.id
		WHERE B.module = ? AND A.idgrupuser = ? ",
		array($modulename, $_SESSION['login_admin']['idgrupuser']));

	if(!$modulename){
		//die('Unknown module');
		$app->halt(500, 'Unknown module. <a href="'.$app->request->getRootUri().'">Visit the Home Page</a>');
	}

	if(!$otorisasiModul && $modulename != 'novalidate'){
		//die('Module not registered.');
		$app->halt(500, 'Module not registered. <a href="'.$app->request->getRootUri().'">Visit the Home Page</a>');
	}

	if($otorisasiModul['single_module'] == 1){
		$moduleType = 'view';
	}

	if($otorisasiModul['is_can_'.$moduleType] == 0){
		if(strtolower($app->request->getMethod()) == 'get'){
			showAccessDenied1();
		}else{
			showAccessDenied2();
		}
		
		$app->stop();
	}
}

function showAccessDenied2(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->display(basepath.'/modules/denied-template1.tpl');
}

function showAccessDenied1(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/denied-template1.tpl');
	$smarty->display(basepath.'/modules/main.tpl');
}

function getMenuAdmin(){
	$datamenu = array();
	$db = mysqliConnection();
	$sql = "SELECT A.id, B.groupmenu, C.icon, B.menu, B.module
FROM tb_otorisasi_admin A INNER JOIN tb_otorisasi_module_item B ON A.idmodul = B.id INNER JOIN tb_otorisasi_groupmenu C ON B.groupmenu = C.nama
WHERE B.is_menu = 1 AND A.idgrupuser = ? AND A.is_can_view =1
ORDER BY C.urut ASC, B.urut ASC";

	$dataresult = izy::getAll($sql, array($_SESSION['login_admin']['idgrupuser']));

	foreach ($dataresult as $row) {
		//-- jika modul folder tidak ada maka gak usah di tampilkan, walau terdaftar di database.
		$modulefolder = basepath.'/modules/'.$row['module'];
		if(!is_dir($modulefolder)){
			continue;
		}

		$datamenu[$row['groupmenu']]['nama'] = $row['groupmenu'];
		$datamenu[$row['groupmenu']]['icon'] = $row['icon'];
		$datamenu[$row['groupmenu']]['datamodul'][$row['id']]['menu'] = $row['menu'];
		$datamenu[$row['groupmenu']]['datamodul'][$row['id']]['module'] = $row['module'];
	}
	
	$dataresult = null;
	return $datamenu;
}

function cekSessionLoginUser(){
	$loginuser = izy::load('tb_user', $_SESSION['login_admin']['id']);
	if($loginuser->sessid != $_SESSION['login_admin']['sessid']){
		unset($_SESSION['login_admin']);
		$app = \Slim\Slim::getInstance();
		$app->redirect(baseurl . '/login');
	}
}

function validatesessionform($sessionform){
	if($sessionform != $_SESSION['sessionform']){
		exit('No direct access allowed');
	}
}

function createsessionform(){
	$string = str_replace('==', '', base64_encode(session_id()));
	$_SESSION['sessionform'] = substr($string, strlen($string)-4);
	return $sessionform  = $_SESSION['sessionform'];
}

function Smarty(){
	$smarty = new Smarty;
	$smarty->caching = FALSE;
	
	if(isset($_SESSION['login_admin'])){
		$smarty->assign('login_admin', $_SESSION['login_admin']);
	}
	$setting = izy::getRow('SELECT * FROM tb_setting');
	$allsettings = json_decode($setting['allsettings'], true);

	$allsettings['inisial_karyawan'] = 'E';
	$_SESSION['allsettings'] = $allsettings;

	$smarty->assign("allsettings", $allsettings);
	$smarty->assign("setting", $setting);	
	$smarty->assign('sessionform', createsessionform());
	$smarty->assign('waktu_server', date("F d, Y H:i:s", time()));
	$smarty->assign('basepath', basepath);
	$smarty->assign('baseurl', baseurl);
	$smarty->assign('baseurlroot', baseurlroot);
	$smarty->assign('datamenu', $_SESSION[session_id()]['datamenu']);
	$smarty->assign('companyuser', $_SESSION['login_admin']['companyuser']);

	return $smarty;
}

function newSmarty(){
	return smarty();
}

function friendlyString($str){
    $alias = preg_replace('/[^A-Za-z0-9\']/', '-', $str);
    $alias = str_replace(' ', '-', $alias);
    $alias = str_replace('---', '-', $alias);
    $alias = str_replace('--', '-', $alias);

    return $alias;
}
function romanic_number($integer, $upcase = true) { 
    $table = array('M'=>1000, 'CM'=>900, 'D'=>500, 'CD'=>400, 'C'=>100, 'XC'=>90, 'L'=>50, 'XL'=>40, 'X'=>10, 'IX'=>9, 'V'=>5, 'IV'=>4, 'I'=>1); 
    $return = ''; 
    while($integer > 0) 
    { 
        foreach($table as $rom=>$arb) 
        { 
            if($integer >= $arb) 
            { 
                $integer -= $arb; 
                $return .= $rom; 
                break; 
            } 
        } 
    } 

    return $return; 
}
function toNum($data) {
    $alphabet = array( 'a', 'b', 'c', 'd', 'e',
                       'f', 'g', 'h', 'i', 'j',
                       'k', 'l', 'm', 'n', 'o',
                       'p', 'q', 'r', 's', 't',
                       'u', 'v', 'w', 'x', 'y',
                       'z'
                       );
    $alpha_flip = array_flip($alphabet);
    $return_value = -1;
    $length = strlen($data);
    for ($i = 0; $i < $length; $i++) {
        $return_value +=
            ($alpha_flip[$data[$i]] + 1) * pow(26, ($length - $i - 1));
    }
    return $return_value;
}

function toAlpha($data){
    $alphabet =   array('a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z');
    $alpha_flip = array_flip($alphabet);
        if($data <= 25){
          return $alphabet[$data];
        }
        elseif($data > 25){
          $dividend = ($data + 1);
          $alpha = '';
          $modulo;
          while ($dividend > 0){
            $modulo = ($dividend - 1) % 26;
            $alpha = $alphabet[$modulo] . $alpha;
            $dividend = floor((($dividend - $modulo) / 26));
          } 
          return $alpha;
        }

}
function selisih_menit($jam_awal, $jam_akhir, $ganti_hari = 0){
	$jam_awal = ($jam_awal)? $jam_awal : 0;
	$jam_akhir = ($jam_akhir)? $jam_akhir : 0;
	
	list($hari, $bulan, $tahun) = explode('-', date('d-m-Y'));

	list($jam, $menit, $detik) = explode(':', $jam_awal);
	$dt_awal = mktime($jam, $menit, $detik, $bulan, $hari, $tahun);

	if($ganti_hari != 0){
		list($hari, $bulan, $tahun) =  explode('-', date('d-m-Y', strtotime(date("Y-m-d") . " +1 day")));
	}

	list($jam, $menit, $detik) = explode(':', $jam_akhir);
	$dt_akhir = mktime($jam, $menit, $detik, $bulan, $hari, $tahun);

	//-- satuan detik
	$dt_selisih = $dt_akhir - $dt_awal;

	return  ($dt_selisih) / 60;
}
function moveto_trash($table_name, $action_type, $data){
	$row_value = $data;
	if(gettype($data) == 'object'){
		$row_value = $data->export();
	}
	$trash = izy::dispense('tb_trash');
	$trash->by_user = $_SESSION['login_admin']['username'];
	$trash->log_datetime = date('Y-m-d H:i:s');
	$trash->table_name = $table_name;
	$trash->row_value = json_encode($row_value);
	$trash->action_type = $action_type;
	izy::store($trash);
}
function namahari_indo($yyyymmdd){
	$hari = array();
	$hari[0] = 'Unknown';
	$hari[1] = 'Senin';
	$hari[2] = 'Selasa';
	$hari[3] = 'Rabu';
	$hari[4] = 'Kamis';
	$hari[5] = 'Jumat';
	$hari[6] = 'Sabtu';
	$hari[7] = 'Minggu';

	return $hari[date('N', strtotime($yyyymmdd))];
}
function namabulan_indo($yyyymmdd){
	$bulan = array();
	$bulan[0] = 'Unknown';
	$bulan[1] = 'Januari';
	$bulan[2] = 'Februari';
	$bulan[3] = 'Maret';
	$bulan[4] = 'April';
	$bulan[5] = 'Mei';
	$bulan[6] = 'Juni';
	$bulan[7] = 'Juli';
	$bulan[8] = 'Agustus';
	$bulan[9] = 'September';
	$bulan[10] = 'Oktober';
	$bulan[11] = 'November';
	$bulan[12] = 'Desember';
	return $bulan[date('n', strtotime($yyyymmdd))];
}
function pembilang_waktu_jam_menit($jumlahmenit){
	if(intval($jumlahmenit) == 0){
		return 0;
	}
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
function pembulatan100($harga){
	$str = (int) $harga;
	$ekor_ratusan = substr($str, strlen($str)-2, 2);
	$ratusan = (int) $ekor_ratusan;
	$hasil = 0;
	if($ratusan > 0){
		$hasil = 100 - $ratusan;
	}
	return $str + $hasil;
}

function pembulatan1000($harga){
	$str = (int) $harga;
	$ekor_ribuan = substr($str, strlen($str)-3, 3);
	$ribuan = (int) $ekor_ribuan;
	$hasil = 0;

	if($ribuan > 500){
		$hasil = 1000 - $ribuan;
	}elseif ($ribuan < 500 && $str > 1000) {
		$hasil = -1 * $ribuan; //minus
	}

	return pembulatan100($str + $hasil);
}

function file_get_contents_curl($url) {
	$ch = curl_init();
 
	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); //Set curl to return the data instead of printing it to the browser.
	curl_setopt($ch, CURLOPT_URL, $url);
 
	$data = curl_exec($ch);
	curl_close($ch);
 
	return $data;
}//file_get_contents_curl('http://scorpionmonitor.org');
function fix_url($url){
	/*
	* ../images/bla..bla..bla
	* [baseurlroot]/../imasdf
	* images/asd
	* http://
	*/
	$url = urldecode($url);
	$url = str_replace('../', '', $url);
	$url = str_replace('[baseurlroot]/', '',$url);
	$url = str_replace('[baseurl]/', '',$url);

	$urlpath = $url;
	if (strpos($url,'http') == false) {
	   //return $url;
	}else{
		//return baseurl.'/'.$url;
		$urlpath = baseurl.'/'.$url;
	}

	if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
    	$urlpath = baseurl .'/'. $url;
	}


	return fix_filename_url($urlpath);
}

function fix_content_url($content){
	$content = str_replace('../', baseurl.'/', $content);
	$content = str_replace('[baseurlroot]/', baseurl.'/', $content);
	$content = str_replace('[baseurl]/', baseurl.'/', $content);
	$content = html_entity_decode($content);

	return $content;
}

function fix_filename_url($urlpath){
	$file = basename($urlpath);
	$newfilename = rawurlencode($file);
	return str_replace($file, $newfilename, $urlpath);
}

function query_autorisasi($inisial = ""){
	$inisial = ($inisial == "") ? "" : $inisial.".";
	$proyek = $_SESSION['login_admin']['proyek'];

	$and = "SELECT  AND ( $inisial.kode = $value OR  )";

	$query = " AND ".$inisial."kode = ''";

	if (count($proyek) > 0) {
		$subquery = "";
		foreach ($proyek as $key => $value) {
			if (end($proyek) != $value) {
				$subquery .= $inisial."kode = '$value' OR ";
			}else{
				$subquery .= $inisial."kode = '$value'";
			}
		}
		$query = " AND ( $subquery ) ";
	}

	return $query;
}

function set_company_user(){
	//-- sesuaikan data proyek si user
	$proyekuser = $_SESSION['login_admin']['proyek'];
	$datacompanyuser = array();
	foreach($proyekuser as $kodeproyek){
		$sql = "SELECT id, kode, nama FROM tb_company WHERE kode = '$kodeproyek' ";
		$rowcompany = izy::getRow($sql);
		$datacompanyuser[] = $rowcompany;	
	}
	$_SESSION['login_admin']['companyuser'] = $datacompanyuser;
}


?>