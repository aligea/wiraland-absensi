<?php
//-- router
$app->get('/article', 'getview')->name('article-view');
$app->post('/article', 'postview')->name('article-view');

$app->get('/article/add', 'getadd')->name('article-insert');
$app->post('/article/add', 'postadd')->name('article-insert');

$app->get('/article/edit/:id', 'getedit')->name('article-update');
$app->post('/article/edit/:id', 'postedit')->name('article-update');

$app->post('/article/data', 'fetchdata')->name('article-view-query');
$app->post('/article/validate', 'validate')->name('novalidate');
$app->post('/article/query-insert', 'insertdata')->name('article-insert-query');
$app->post('/article/query-update', 'updatedata')->name('article-update-query');
$app->post('/article/query-delete', 'deletedata')->name('article-delete-query');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_content', $id);
	$row = izy::getRow('SELECT category_id FROM tb_content_catcontent WHERE product_id=?', array($data->id));
	
	$smarty->assign('category_id', $row['category_id']);
	$smarty->assign('data', $data);
	$smarty->assign('datacategory', fetchCategory());
	$smarty->display(basepath.'/modules/article/edit-article.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_content', $id);
	$row = izy::getRow('SELECT category_id FROM tb_content_catcontent WHERE product_id=?', array($data->id));
	
	$smarty->assign('category_id', $row['category_id']);
	$smarty->assign('data', $data);
	$smarty->assign('datacategory', fetchCategory());
	$smarty->assign('content', basepath.'/modules/article/edit-article.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('datacategory', fetchCategory());
	$smarty->display(basepath.'/modules/article/add-article.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacategory', fetchCategory());
	$smarty->assign('content', basepath.'/modules/article/add-article.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_content where id=?', array($dataid));	
		izy::exec('delete from tb_content_catcontent where product_id=?', array($dataid));
		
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

	$obj = izy::dispense('tb_content');
	$obj->description =  str_replace(baseurlroot, '[baseurlroot]', $request->params('description'));
	$obj->images = str_replace(baseurlroot, '[baseurlroot]', $request->params('images'));
	$obj->keyword = $request->params('keyword');
	$obj->metadesc = $request->params('metadesc');
	$obj->name = $request->params('name');
	$obj->simple = $request->params('simple');
	$obj->status = $request->params('status');
	$obj->tanggal =  date('Y-m-d', strtotime($request->params('tanggal')));
	$obj->alias = friendlyString($obj->name);

	$result = "";
	izy::begin();
	try {
		$content_id = izy::store($obj);

		izy::exec("INSERT INTO tb_content_catcontent(product_id, category_id) VALUES (:product_id, :category_id)", 
			array('product_id'=>$obj->id, 'category_id'=>$request->params('category_id')));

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

	$obj = izy::load('tb_content', $request->params('id'));
	$obj->description =  str_replace(baseurlroot, '[baseurlroot]', $request->params('description'));
	$obj->images = str_replace(baseurlroot, '[baseurlroot]', $request->params('images'));
	$obj->keyword = $request->params('keyword');
	$obj->metadesc = $request->params('metadesc');
	$obj->name = $request->params('name');
	$obj->simple = $request->params('simple');
	$obj->status = $request->params('status');
	$obj->tanggal =  date('Y-m-d', strtotime($request->params('tanggal')));
	$obj->alias = friendlyString($obj->name);

	$result = "";
	izy::begin();
	try {
		$content_id = izy::store($obj);

		izy::exec("DELETE FROM tb_content_catcontent WHERE product_id=?", array($content_id));
		izy::exec("INSERT INTO tb_content_catcontent(product_id, category_id) VALUES (:product_id, :category_id)", 
			array('product_id'=>$obj->id, 'category_id'=>$request->params('category_id')));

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
	
	$row = izy::findOne('tb_content', 'name=?', array($request->params('name')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'name';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'name';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');

	$catid = $request->params('category');
	$filter_kategory = "";
	if($catid != ''){
		$filter_kategory = " AND C.id = '$catid' ";
	}

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$db = mysqliConnection();
	$sql = "SELECT A.id, A.name, A.tanggal, C.name as categoryname
	FROM tb_content A LEFT JOIN tb_content_catcontent B ON A.id = B.product_id LEFT JOIN tb_catcontent C ON B.category_id = C.id
	WHERE A.id IS NOT NULL $filter_query $filter_kategory
	ORDER BY C.tanggal DESC, A.id DESC ";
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

	$datacategory = fetchCategory();
	$smarty->assign('datacategory', $datacategory);
	$smarty->display(basepath.'/modules/article/view-article.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$datacategory = fetchCategory();
	$smarty->assign('datacategory', $datacategory);

	$smarty->assign('content', basepath.'/modules/article/view-article.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchCategory(){
	return izy::getAll("SELECT A.id, A.name 
		FROM tb_catcontent A ORDER BY A.name ASC");
}
?>