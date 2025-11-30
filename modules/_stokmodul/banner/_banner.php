<?php
//-- router
$app->get('/banner', 'get_view_banner')->name('banner-view');
$app->post('/banner', 'post_view_banner')->name('banner-view');

$app->get('/banner/add', 'get_add_banner')->name('banner-insert');
$app->post('/banner/add', 'post_add_banner')->name('banner-insert');

$app->get('/banner/edit/:id', 'get_edit_banner')->name('banner-update');
$app->post('/banner/edit/:id', 'post_edit_banner')->name('banner-update');

$app->post('/banner/databanner', 'databanner')->name('banner-view-query');
$app->post('/banner/validate', 'validate')->name('novalidate');
$app->post('/banner/query-insert', 'insertdata')->name('banner-insert-query');
$app->post('/banner/query-update', 'updatedata')->name('banner-update-query');
$app->post('/banner/query-delete', 'deletebanner')->name('banner-delete-query');

//-- controller
function post_edit_banner($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_banner', $id);
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/banner/edit-banner.tpl');
}

function get_edit_banner($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_banner', $id);
	$smarty->assign('data', $data);
	
	$smarty->assign('content', basepath.'/modules/banner/edit-banner.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
function deletebanner(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_banner where id=?', array($dataid));	
		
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

	$obj = izy::dispense('tb_banner');
	$obj->title = $request->params('title');
	$obj->jenis = $request->params('jenis');
	$obj->banner = str_replace(baseurlroot, '[baseurlroot]', $request->params('banner'));
	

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

	$obj = izy::load('tb_banner', $request->params('id'));
	$obj->title = $request->params('title');
	$obj->jenis = $request->params('jenis');
	$obj->banner = str_replace(baseurlroot, '[baseurlroot]', $request->params('banner'));
	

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
	$title = $request->params('title');

	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_banner', 'title=?', array($title));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'title';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'title';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function post_add_banner(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/banner/add-banner.tpl');
}

function get_add_banner(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('content', basepath.'/modules/banner/add-banner.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function databanner(){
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
	$sql = "SELECT * FROM tb_banner WHERE id IS NOT NULL $filter_query 
	 ORDER BY id DESC ";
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

function post_view_banner(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/banner/view-banner.tpl');
}

function get_view_banner(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('content', basepath.'/modules/banner/view-banner.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
?>