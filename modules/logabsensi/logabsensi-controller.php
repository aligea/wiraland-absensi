<?php
//-- router
$app->get('/logabsensi', 'getview')->name('logabsensi-view');
$app->post('/logabsensi', 'postview')->name('logabsensi-view');

$app->get('/logabsensi/add', 'getadd')->name('logabsensi-insert');
$app->post('/logabsensi/add', 'postadd')->name('logabsensi-insert');
$app->post('/logabsensi/add/view-modal', 'postadd_modal')->name('logabsensi-insert');

$app->get('/logabsensi/export', 'exportdata')->name('logabsensi-view');
$app->map('/logabsensi/detail/:id', 'viewdetail')->via('POST', 'GET')->name('logabsensi-view');

//$app->get('/logabsensi/edit/:id', 'getedit')->name('logabsensi-update');
//$app->post('/logabsensi/edit/:id', 'postedit')->name('logabsensi-update');

$app->post('/logabsensi/data', 'fetchdata')->name('logabsensi-view-query');
$app->post('/logabsensi/validate', 'validate')->name('novalidate');
$app->post('/logabsensi/query-insert', 'insertdata')->name('logabsensi-insert-query');
//$app->post('/logabsensi/query-update', 'updatedata')->name('logabsensi-update-query');
$app->post('/logabsensi/query-delete', 'deletedata')->name('logabsensi-delete-query');
$app->post('/logabsensi/query-delete-selected-items', 'deleteSelectedItems')->name('logabsensi-delete-query');

$app->map('/logabsensi/browse-karyawan', 'browsekaryawan_controller')->name('logabsensi-insert')->via("POST", "GET");
$app->map('/logabsensi/divisi', 'fetch_divisi')->name('logabsensi-view')->via("POST", "GET");

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_company_logabsensi', $id);
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/logabsensi/edit-logabsensi.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_company_logabsensi', $id);
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/logabsensi/edit-logabsensi.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		//-- move to trash sebelum hapus
		moveto_trash('tb_absensi_log', 'delete', izy::load('tb_absensi_log', $dataid));

		izy::exec('delete from tb_absensi_log where id=?', array($dataid));	
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}
function deleteSelectedItems(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	izy::begin();
	try {
		$dataid = $request->params('dataid');
		foreach ($dataid as $key => $value) {
			//-- move to trash sebelum hapus
			moveto_trash('tb_absensi_log', 'delete', izy::load('tb_absensi_log', $value));

			izy::exec('delete from tb_absensi_log where id=?', array($value));
		}
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}
function insertdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$karyawan = izy::findOne('tb_karyawan', 'kodekaryawan=?', array($request->params('kodekaryawan')));
	$companykaryawan = izy::findOne('tb_company_karyawan', 'id_karyawan=?', array($karyawan->id));
	
	$obj = izy::dispense('tb_absensi_log');
	$obj->id_karyawan = $companykaryawan->id_karyawan;
	$obj->id_jabatan = $companykaryawan->id_jabatan;
	$obj->id_divisi = $companykaryawan->id_divisi;
	$obj->id_company = $companykaryawan->id_company;
	$obj->id_shift = $companykaryawan->id_shift;
	$obj->log_tanggal = date('Y-m-d', strtotime($request->params('log_tanggal')));
	$obj->log_waktu = date('Y-m-d H:i:s', strtotime($obj->log_tanggal." ".$request->params('log_waktu')));
	$obj->log_tipe = $request->params('log_tipe');
	$obj->is_by_device = false;
	$obj->device_info = json_encode(array());
	$obj->manual_info = json_encode(array('by'=>$_SESSION['login_admin']['username'], 'on'=>date('Y-m-d G:i:s')));
	$obj->kode = $obj->id_karyawan.'_'.$obj->log_tanggal.'_'.$obj->log_tipe;
	
	//-- cek ontime gak ?
	$shiftkerja = izy::load('tb_absensi_shift', $companykaryawan->id_shift);
	if($obj->log_tipe == 'checkin'){
		$logmasuk = strtotime($obj->log_waktu);
		$jadwalmasuk = strtotime($obj->log_tanggal . " ".  $shiftkerja->jam_masuk);
		$obj->is_ontime = ($logmasuk <= $jadwalmasuk)? true : false;
	}else{
		$logpulang = strtotime($obj->log_waktu);
		$jadwalpulang = strtotime($obj->log_tanggal . " ".  $shiftkerja->jam_pulang);
		$obj->is_ontime = ($logpulang >= $jadwalpulang)? true : false;
	}

	$result = "";
	izy::begin();
	try {
		izy::store($obj);
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function updatedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::load('tb_company_logabsensi', $request->params('id'));
	$obj->id_company = $request->params('id_company');
	$obj->kode = $request->params('kode');
	$obj->nama = $request->params('nama');
	$obj->keterangan = $request->params('keterangan');
	$obj->updateby = json_encode(array('by'=>$_SESSION['login_admin']['username'], 'on'=>date('Y-m-d G:i:s')));

	
	$result = "";
	izy::begin();
	try {
		izy::store($obj);
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function validate(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$id = $request->params('id');

	//-- tidak bisa edit log, kalau mau hapus lalu add baru saja.
	//-- cek kode absensi log valid gak.
	//-- cek kodekaryawan valid gak.
	
	$arrayToJs = array();
	$i = 0;

	$row_karyawan = izy::getRow("SELECT id FROM tb_karyawan WHERE kodekaryawan=?", 
		array($request->params('kodekaryawan')));

	if($row_karyawan['id'] > 0){
		$arrayToJs[$i][0] = 'kodekaryawan';
		$arrayToJs[$i][1] = true;
	}else{
		$arrayToJs[$i][0] = 'kodekaryawan';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "Karyawan ini tidak ada.";
	}
	$i++;

	$log_tipe = $request->params('log_tipe');
	$log_tanggal = date('Y-m-d', strtotime($request->params('log_tanggal')));
	$kode = $row_karyawan['id'].'_'.$log_tanggal.'_'.$log_tipe;
	$row_logabsensi = izy::findOne('tb_absensi_log', 'kode=?', array($kode));
	if($row_logabsensi->id >0 && $row_logabsensi->id != $id){
		$arrayToJs[$i][0] = $log_tipe;
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "Karyawan tsb sudah $log_tipe di tanggal ini.";
	}else{
		$arrayToJs[$i][0] = $log_tipe;
		$arrayToJs[$i][1] = true;
	}

	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany', fetchCompany());
	$smarty->display(basepath.'/modules/logabsensi/add-logabsensi.tpl');
}
function postadd_modal(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany', fetchCompany());
	$smarty->display(basepath.'/modules/logabsensi/add-logabsensi-modal.tpl');
}
function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('content', basepath.'/modules/logabsensi/add-logabsensi.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	//--filter tanggal, yang di kirim pake format dd-mm-yyyy sehingga di ubah jadi format sql yyyy-mm-dd
	$filter_tanggal = "";
	$tglmulai  = date('Y-m-d', strtotime($request->params('tglmulai')));
	$tglakhir  = date('Y-m-d', strtotime($request->params('tglakhir')));
	if($_REQUEST['tglmulai'] != "" && $_REQUEST['tglakhir'] != ""){
		$filter_tanggal = " AND A.log_tanggal >='$tglmulai' AND A.log_tanggal <='$tglakhir' ";
	}

	//-- filter company
	$id_company = $request->params('id_company');
	$filter_company = ($id_company == "")? "" : " AND A.id_company = '$id_company' ";

	//-- filter log_tipe
	$log_tipe = $request->params('log_tipe');
	$filter_log_tipe = ($log_tipe == "")? "" : " AND A.log_tipe = '$log_tipe' ";


	$db = mysqliConnection();
	$sql = "SELECT A.id, A.log_waktu, A.log_tipe, A.is_by_device, A.is_ontime,
	B.nama as namakaryawan, B.kodekaryawan,
	C.nama as company,
	D.jam_masuk, D.jam_pulang
	FROM tb_absensi_log A 
	LEFT JOIN tb_karyawan B ON A.id_karyawan = B.id
	LEFT JOIN tb_company C ON A.id_company = C.id
	LEFT JOIN tb_absensi_shift D ON A.id_shift = D.id
	WHERE A.id IS NOT NULL $filter_query $filter_tanggal $filter_company $filter_log_tipe 
	ORDER BY A.log_waktu DESC
	";
	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;

	//-- penyesuaian 
	foreach ($databody as $key => $value) {
		$databody[$key]['tanggal'] = date('d-m-Y', strtotime($value['log_waktu']));
		$databody[$key]['hari'] = namahari_indo(date('Y-m-d', strtotime($value['log_waktu'])));
		$databody[$key]['jam'] = date('H:i', strtotime($value['log_waktu']));
		$databody[$key]['jam_masuk'] = date('H:i', strtotime($value['jam_masuk']));
		$databody[$key]['jam_pulang'] = date('H:i', strtotime($value['jam_pulang']));
	}

	$result = array();
	$result['datahead'] = array();
	$result['databody'] = $databody;
	$result['datasetting'] = $datasetting;
	echo json_encode($result);
}

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany', fetchCompany());
	$smarty->display(basepath.'/modules/logabsensi/view-logabsensi.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('content', basepath.'/modules/logabsensi/view-logabsensi.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchCompany(){
	$filter_autorisasi = query_autorisasi();
	return izy::getAll("SELECT * FROM tb_company WHERE kode IS NOT NULL $filter_autorisasi ORDER BY kode ASC, nama ASC");
}
function browsekaryawan_controller(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany',fetchCompany());
	$smarty->display(basepath.'/modules/logabsensi/browse-karyawan.tpl');
}
function fetch_divisi(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$result =  izy::getAll("SELECT id, kode, nama, id_company
		FROM tb_company_divisi 
		ORDER BY id_company ASC, kode ASC, nama ASC");
	echo json_encode(($result)? $result : array());
}
function exportdata(){
    require_once basepath.'/libraries/class/export-xls.class.php';

    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $filename = $request->params('namafile');
    $filename = ($filename == "") ? "export.xls" : $filename.'.xls';

    $xls = new ExportXLS($filename);

    $cari = $request->params('cari');
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	//--filter tanggal, yang di kirim pake format dd-mm-yyyy sehingga di ubah jadi format sql yyyy-mm-dd
	$filter_tanggal = "";
	$tglmulai  = date('Y-m-d', strtotime($request->params('tglmulai')));
	$tglakhir  = date('Y-m-d', strtotime($request->params('tglakhir')));
	if($_REQUEST['tglmulai'] != "" && $_REQUEST['tglakhir'] != ""){
		$filter_tanggal = " AND A.log_tanggal >='$tglmulai' AND A.log_tanggal <='$tglakhir' ";
	}

	//-- filter company
	$id_company = $request->params('id_company');
	$filter_company = ($id_company == "")? "" : " AND A.id_company = '$id_company' ";

	//-- filter log_tipe
	$log_tipe = $request->params('log_tipe');
	$filter_log_tipe = ($log_tipe == "")? "" : " AND A.log_tipe = '$log_tipe' ";

    //-- konfigurasikan thead tabel data 
    $kolom = array(
    	'Tanggal', 
    	'Hari', 
    	'Jam', 
    	'Shift', 
    	'Perusahaan', 
    	'Kode Karyawan', 
    	'Nama Karyawan',
    	'Keterangan',
    	'is Device',
    	'is Ontime'
    	);

	$db = mysqliConnection();
    //-- isi tbody tabel data
	$sql = "SELECT 
	A.log_waktu, 
	CONCAT('(',D.jam_masuk,' - ', D.jam_pulang,')') as shift ,
	C.nama as company,
	B.kodekaryawan,
	B.nama as namakaryawan, 
	A.log_tipe, 
	A.is_by_device, 
	A.is_ontime
	FROM tb_absensi_log A 
	LEFT JOIN tb_karyawan B ON A.id_karyawan = B.id
	LEFT JOIN tb_company C ON A.id_company = C.id
	LEFT JOIN tb_absensi_shift D ON A.id_shift = D.id
	WHERE A.id IS NOT NULL $filter_query $filter_tanggal $filter_company $filter_log_tipe
	ORDER BY A.log_waktu DESC
	";

	$rs = $db->query($sql) or die($db->error);

   
	$filename = $_REQUEST['namafile'];
	$filename = ($filename == "") ? "export.xls" : $filename.'.xls';
	$xls = new ExportXLS($filename);

	//-- head
	$xls -> addHeader($kolom);

	//-- body/data
	$data_all = izy::getAll($sql);
	$i = $j = 0;
	foreach ($data_all as $key => $value ) {

		$data[$key]['tanggal'] = date('d-m-Y', strtotime($value['log_waktu']));
		$data[$key]['hari'] = namahari_indo(date('Y-m-d', strtotime($value['log_waktu'])));
		$data[$key]['jam'] = date('H:i', strtotime($value['log_waktu']));
		unset($value['log_waktu']);
		$data[$key] = array_merge($data[$key],$value);

		$xls-> addRow($data[$key]);
	}

	$db = $rs = null;

    //-- output file
    $xls -> sendFile();
}
function viewdetail($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();

	$detail = izy::getRow("SELECT A.*, 
		E.kode as kode_divisi,
		E.nama as nama_divisi, 
		F.nama as nama_jabatan, F.kode as kode_jabatan,  
		B.nama as namakaryawan, B.kodekaryawan, B.images as imagekaryawan,
		C.nama as company, 
		D.jam_masuk, D.jam_pulang, D.namashift
							FROM tb_absensi_log A 
							INNER JOIN tb_karyawan B ON A.id_karyawan = B.id
							INNER JOIN tb_company C ON A.id_company = C.id
							INNER JOIN tb_absensi_shift D ON A.id_shift = D.id
							INNER JOIN tb_company_divisi E ON E.id = A.id_divisi 
							INNER JOIN tb_company_jabatan F ON F.id = A.id_jabatan 
							WHERE A.id IS NOT NULL $filter_query $filter_tanggal $filter_company $filter_log_tipe AND A.id = ?
							ORDER BY A.log_waktu DESC",array($id));
	if(!empty($detail)){
		$detail['insertby'] = ($detail['is_by_device'] == 1) ? 'device' : 'manual';
		$detail['log_tipeClass'] = ($detail['log_tipe'] == 'checkin') ? 'primary' : 'danger';
		$detail['insertbyClass'] = ($detail['insertby'] == 'device') ? 'default' : 'warning';
		$detail['jam'] = date('H:i', strtotime($detail['log_waktu']));
		$detail['jam_masuk'] = date('H:i', strtotime($detail['jam_masuk']));
		$detail['jam_pulang'] = date('H:i', strtotime($detail['jam_pulang']));
		$detail['image'] = fix_url($detail['image']);
	}


	// d($detail);
	$smarty->assign('data',$detail);
	$smarty->display(basepath.'/modules/logabsensi/detail-logabsensi_modal.tpl');
}


?>