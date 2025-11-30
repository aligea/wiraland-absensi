<?php
//-- router
$app->get('/divisi', 'getview')->name('divisi-view');
$app->post('/divisi', 'postview')->name('divisi-view');

$app->get('/divisi/add', 'getadd')->name('divisi-insert');
$app->post('/divisi/add', 'postadd')->name('divisi-insert');

$app->get('/divisi/edit/:id', 'getedit')->name('divisi-update');
$app->post('/divisi/edit/:id', 'postedit')->name('divisi-update');

$app->post('/divisi/data', 'fetchdata')->name('divisi-view-query');
$app->post('/divisi/validate', 'validate')->name('novalidate');
$app->post('/divisi/query-insert', 'insertdata')->name('divisi-insert-query');
$app->post('/divisi/query-update', 'updatedata')->name('divisi-update-query');
$app->post('/divisi/query-delete', 'deletedata')->name('divisi-delete-query');
$app->post('/divisi/query-delete-selected-items', 'deleteSelectedItems')->name('divisi-delete-query');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_company_divisi', $id);
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/divisi/edit-divisi.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_company_divisi', $id);
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/divisi/edit-divisi.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_company_divisi where id=?', array($dataid));	
		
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
			izy::exec('delete from tb_company_divisi where id=?', array($value));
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

	$obj = izy::dispense('tb_company_divisi');
	$obj->id_company = $request->params('id_company');
	$obj->kode = $request->params('kode');
	$obj->nama = $request->params('nama');
	$obj->keterangan = $request->params('keterangan');
	$obj->insertby = json_encode(array('by'=>$_SESSION['login_admin']['username'], 'on'=>date('Y-m-d G:i:s')));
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

	$obj = izy::load('tb_company_divisi', $request->params('id'));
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

	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_company_divisi', 'kode=?', array($request->params('kode')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'kode';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'kode';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany', fetchCompany());
	$smarty->display(basepath.'/modules/divisi/add-divisi.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('content', basepath.'/modules/divisi/add-divisi.tpl');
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

	$id_company = $request->params('id_company');
	$filter_company = ($id_company == "")? "" : " AND B.id = '$id_company' ";

	$db = mysqliConnection();
	$sql = "SELECT A.*, B.nama as company
	FROM tb_company_divisi A LEFT JOIN tb_company B ON A.id_company = B.id
	WHERE A.id IS NOT NULL $filter_query $filter_company
	ORDER BY B.kode ASC, A.nama ASC
	";

	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;

	$result = array();
	$result['datahead'] = array();
	$result['databody'] = $databody;
	$result['datasetting'] = $datasetting;
	echo json_encode($result);
}

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany',fetchCompany());
	$smarty->display(basepath.'/modules/divisi/view-divisi.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany',fetchCompany());
	$smarty->assign('content', basepath.'/modules/divisi/view-divisi.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchCompany(){
	$filter_autorisasi = query_autorisasi();
	return izy::getAll("SELECT * FROM tb_company 
		WHERE kode IS NOT NULL $filter_autorisasi ORDER BY kode ASC, nama ASC");
}
?>