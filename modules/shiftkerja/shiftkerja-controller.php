<?php
//-- router
$app->get('/shiftkerja', 'getview')->name('shiftkerja-view');
$app->post('/shiftkerja', 'postview')->name('shiftkerja-view');

$app->get('/shiftkerja/add', 'getadd')->name('shiftkerja-insert');
$app->post('/shiftkerja/add', 'postadd')->name('shiftkerja-insert');

$app->get('/shiftkerja/edit/:id', 'getedit')->name('shiftkerja-update');
$app->post('/shiftkerja/edit/:id', 'postedit')->name('shiftkerja-update');

$app->post('/shiftkerja/data', 'fetchdata')->name('shiftkerja-view-query');
$app->post('/shiftkerja/validate', 'validate')->name('novalidate');
$app->post('/shiftkerja/query-insert', 'insertdata')->name('shiftkerja-insert-query');
$app->post('/shiftkerja/query-update', 'updatedata')->name('shiftkerja-update-query');
$app->post('/shiftkerja/query-delete', 'deletedata')->name('shiftkerja-delete-query');
$app->post('/shiftkerja/query-delete-selected-items', 'deleteSelectedItems')->name('shiftkerja-delete-query');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_absensi_shift', $id);
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/shiftkerja/edit-shiftkerja.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_absensi_shift', $id);
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/shiftkerja/edit-shiftkerja.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_absensi_shift where id=?', array($dataid));	
		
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
			izy::exec('delete from tb_absensi_shift where id=?', array($value));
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

	$obj = izy::dispense('tb_absensi_shift');
	$obj->namashift = $request->params('namashift');
	$obj->jam_masuk = $request->params('jam_masuk');
	$obj->jam_pulang = $request->params('jam_pulang');
	$obj->spantime_masuk_awal = $request->params('spantime_masuk_awal');
	$obj->spantime_masuk_akhir = $request->params('spantime_masuk_akhir');
	$obj->spantime_pulang_awal = $request->params('spantime_pulang_awal');
	$obj->spantime_pulang_akhir = $request->params('spantime_pulang_akhir');
	$obj->total_istirahat = $request->params('total_istirahat');
	$obj->spantime_istirahat_awal = $request->params('spantime_istirahat_awal');
	$obj->spantime_istirahat_akhir = $request->params('spantime_istirahat_akhir');
	$obj->shift_gantihari = $request->params('shift_gantihari');
	$obj->is_lembur = $request->params('is_lembur');
	$obj->hari_kerja = json_encode($request->params('hari_kerja'));
	$obj->jumlah_jamkerja = selisih_menit($obj->jam_masuk, $obj->jam_pulang, $obj->shift_gantihari) - $obj->total_istirahat;
	$obj->min_jamkerja_perhari = $obj->jumlah_jamkerja;
	$obj->insertby = json_encode(array('by'=>$_SESSION['login_admin']['username'], 'on'=>date('Y-m-d H:i:s')));
	$obj->updateby = $obj->insertby;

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

	$obj = izy::load('tb_absensi_shift', $request->params('id'));
	$obj->namashift = $request->params('namashift');
	$obj->jam_masuk = $request->params('jam_masuk');
	$obj->jam_pulang = $request->params('jam_pulang');
	$obj->spantime_masuk_awal = $request->params('spantime_masuk_awal');
	$obj->spantime_masuk_akhir = $request->params('spantime_masuk_akhir');
	$obj->spantime_pulang_awal = $request->params('spantime_pulang_awal');
	$obj->spantime_pulang_akhir = $request->params('spantime_pulang_akhir');
	$obj->total_istirahat = $request->params('total_istirahat');
	$obj->spantime_istirahat_awal = $request->params('spantime_istirahat_awal');
	$obj->spantime_istirahat_akhir = $request->params('spantime_istirahat_akhir');
	$obj->shift_gantihari = $request->params('shift_gantihari');
	$obj->is_lembur = $request->params('is_lembur');
	$obj->hari_kerja = json_encode($request->params('hari_kerja'));
	$obj->jumlah_jamkerja = selisih_menit($obj->jam_masuk, $obj->jam_pulang, $obj->shift_gantihari) - $obj->total_istirahat;
	$obj->min_jamkerja_perhari = $obj->jumlah_jamkerja;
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

	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_absensi_shift', 'namashift=?', array($request->params('namashift')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'namashift';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'namashift';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany', fetchCompany());
	$smarty->display(basepath.'/modules/shiftkerja/add-shiftkerja.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('content', basepath.'/modules/shiftkerja/add-shiftkerja.tpl');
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

	$db = mysqliConnection();
	$sql = "SELECT A.id, A.namashift, A.jam_masuk, A.jam_pulang, A.spantime_masuk_awal, 
	A.spantime_masuk_akhir, A.spantime_pulang_awal, A.spantime_pulang_akhir, A.jumlah_jamkerja, A.hari_kerja
	FROM tb_absensi_shift A 
	WHERE A.id IS NOT NULL $filter_query
	ORDER BY  A.namashift ASC
	";
	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;

	//-- inject penyesuaian databody 
	foreach ($databody as $key => $value) {
		$databody[$key]['jam_masuk2'] = date('H:i', strtotime($databody[$key]['jam_masuk']));
		$databody[$key]['jam_pulang2'] = date('H:i', strtotime($databody[$key]['jam_pulang']));
		$databody[$key]['spantime_masuk_awal2'] = date('H:i', strtotime($databody[$key]['spantime_masuk_awal']));
		$databody[$key]['spantime_masuk_akhir2'] = date('H:i', strtotime($databody[$key]['spantime_masuk_akhir']));
		$databody[$key]['spantime_pulang_awal2'] = date('H:i', strtotime($databody[$key]['spantime_pulang_awal']));
		$databody[$key]['spantime_pulang_akhir2'] = date('H:i', strtotime($databody[$key]['spantime_pulang_akhir']));
		$databody[$key]['total_jamkerja'] = $databody[$key]['jumlah_jamkerja'] / 60;//--satuan jam 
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
	$smarty->display(basepath.'/modules/shiftkerja/view-shiftkerja.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/shiftkerja/view-shiftkerja.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchCompany(){
	return izy::getAll("SELECT * FROM tb_company ORDER BY kode ASC, nama ASC");
}
?>