<?php
//-- router
$app->get('/company', 'getview')->name('company-view');
$app->post('/company', 'postview')->name('company-view');

$app->get('/company/add', 'getadd')->name('company-insert');
$app->post('/company/add', 'postadd')->name('company-insert');

$app->get('/company/edit/:id', 'getedit')->name('company-update');
$app->post('/company/edit/:id', 'postedit')->name('company-update');

$app->post('/company/data', 'fetchdata')->name('company-view-query');
$app->post('/company/validate', 'validate')->name('novalidate');
$app->post('/company/query-insert', 'insertdata')->name('company-insert-query');
$app->post('/company/query-update', 'updatedata')->name('company-update-query');
$app->post('/company/query-delete', 'deletedata')->name('company-delete-query');
$app->post('/company/query-delete-selected-items', 'deleteSelectedItems')->name('company-delete-query');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_company', $id);

	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/company/edit-company.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_company', $id);
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/company/edit-company.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_company where id=?', array($dataid));	
		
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
			izy::exec('delete from tb_company where id=?', array($value));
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

	$obj = izy::dispense('tb_company');
	$obj->kode = $request->params('kode');
	$obj->nama = $request->params('nama');
	$obj->telp = $request->params('telp');
	$obj->alamat = $request->params('alamat');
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

	$obj = izy::load('tb_company', $request->params('id'));
	$obj->kode = $request->params('kode');
	$obj->nama = $request->params('nama');
	$obj->telp = $request->params('telp');
	$obj->alamat = $request->params('alamat');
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
	
	$row = izy::findOne('tb_company', 'kode=?', array($request->params('kode')));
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
	
	$smarty->display(basepath.'/modules/company/add-company.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	

	$smarty->assign('content', basepath.'/modules/company/add-company.tpl');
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
	$sql = "SELECT *, (SELECT COUNT(Z.id) FROM tb_company_divisi Z WHERE A.id = Z.id_company) as jumlahsub
	FROM tb_company A 
	WHERE A.id IS NOT NULL $filter_query
	ORDER BY A.kode ASC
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
	$smarty->display(basepath.'/modules/company/view-company.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/company/view-company.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}


?>