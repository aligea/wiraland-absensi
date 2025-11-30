<?php
//-- router
$app->get('/page', 'get_view_page')->name('page-view');
$app->post('/page', 'post_view_page')->name('page-view');

$app->get('/page/add', 'get_add_page')->name('page-insert');
$app->post('/page/add', 'post_add_page')->name('page-insert');

$app->get('/page/edit/:id', 'get_edit_page')->name('page-update');
$app->post('/page/edit/:id', 'post_edit_page')->name('page-update');

$app->post('/page/datapage', 'datapage')->name('page-view-query');
$app->post('/page/validate', 'validate')->name('novalidate');
$app->post('/page/query-insert', 'insertPage')->name('page-insert-query');
$app->post('/page/query-update', 'updatePage')->name('page-update-query');
$app->post('/page/query-delete', 'deletepage')->name('page-delete-query');

//-- controller
function post_edit_page($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$page = izy::load('tb_pages', $id);
	$smarty->assign('data', $page);
	$smarty->display(basepath.'/modules/page/edit-page.tpl');
}

function get_edit_page($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$page = izy::load('tb_pages', $id);
	$smarty->assign('data', $page);
	
	$smarty->assign('content', basepath.'/modules/page/edit-page.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
function deletepage(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$pageid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_pages where id=?', array($pageid));	
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function insertPage(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$page = izy::dispense('tb_pages');
	$page->content = str_replace(baseurlroot, '[baseurlroot]', $request->params('content'));
	$page->description = $request->params('description');
	$page->keyword = $request->params('keyword');
	$page->title = $request->params('title');
	$page->page = $request->params('page');
	$page->status = 1;

	$result = "";
	izy::begin();
	try {
		izy::store($page);
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}
function updatePage(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$id = $request->params('id');

	$page = izy::load('tb_pages', $id);
	$page->content = str_replace(baseurlroot, '[baseurlroot]', $request->params('content'));
	$page->description = $request->params('description');
	$page->keyword = $request->params('keyword');
	$page->title = $request->params('title');
	$page->page = $request->params('page');
	$page->status = 1;

	$result = "";
	izy::begin();
	try {
		izy::store($page);
		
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
	$page = $request->params('page');

	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_pages', 'page=?', array($page));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'page';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'page';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function post_add_page(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/page/add-page.tpl');
}

function get_add_page(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('content', basepath.'/modules/page/add-page.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function datapage(){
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
	$sql = "SELECT * FROM tb_pages WHERE id IS NOT NULL $filter_query ";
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

function post_view_page(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/page/view-page.tpl');
}

function get_view_page(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('content', basepath.'/modules/page/view-page.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
?>