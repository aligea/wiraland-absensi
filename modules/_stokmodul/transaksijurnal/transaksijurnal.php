<?php
//-- router
$app->get('/transaksijurnal', 'getview')->name('transaksijurnal-view');
$app->post('/transaksijurnal', 'postview')->name('transaksijurnal-view');

$app->get('/transaksijurnal/add', 'getadd')->name('transaksijurnal-insert');
$app->post('/transaksijurnal/add', 'postadd')->name('transaksijurnal-insert');

$app->get('/transaksijurnal/edit/:id', 'getedit')->name('transaksijurnal-update');
$app->post('/transaksijurnal/edit/:id', 'postedit')->name('transaksijurnal-update');

$app->post('/transaksijurnal/data', 'fetchdata')->name('transaksijurnal-view-query');
$app->post('/transaksijurnal/validate', 'validate')->name('novalidate');
$app->post('/transaksijurnal/query-insert', 'insertdata')->name('transaksijurnal-insert-query');
$app->post('/transaksijurnal/query-update', 'updatedata')->name('transaksijurnal-update-query');
$app->post('/transaksijurnal/query-delete', 'deletedata')->name('transaksijurnal-delete-query');
$app->post('/transaksijurnal/query-delete-selected-items', 'deleteSelectedItems')->name('transaksijurnal-delete-query');
$app->map('/transaksijurnal/all-item-jurnal', 'get_all_item_jurnal')->name('transaksijurnal-view-query')->via("POST", "GET");
$app->map('/transaksijurnal/generate-kodetransaksi', 'generateKodeTransaksi')->name('transaksijurnal-view-query')->via("POST", "GET");


//-- controller
function get_all_item_jurnal(){
	echo json_encode(fetch_item_jurnal());
}
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_jurnal_transaksi', $id);
	$smarty->assign('datakategori', fetchKategori());
	$smarty->assign('datajurnalitem', fetchJurnalItem($data->kodekategori));
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/transaksijurnal/edit-transaksijurnal.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_jurnal_transaksi', $id);
	$smarty->assign('datakategori', fetchKategori());
	$smarty->assign('datajurnalitem', fetchJurnalItem($data->kodekategori));
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/transaksijurnal/edit-transaksijurnal.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		$datatrans = izy::load('tb_jurnal_transaksi', $dataid);
		$setting = izy::findOne('tb_setting');

		//--kembalikan saldo
		if($datatrans->jenis == 0){
			$setting->saldo = $setting->saldo - $datatrans->jumlah;
		}else{
			$setting->saldo = $setting->saldo + $datatrans->jumlah;
		}
		izy::store($setting);
		izy::trash($datatrans);
		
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
			izy::exec('delete from tb_jurnal_item where id=?', array($value));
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

	//-- masukkan transaksi lalu hitung saldo akhir
	$itemjurnal = izy::findOne('tb_jurnal_item', 'kode_item=?',  array($request->params('kode_item')));

	$obj = izy::dispense('tb_jurnal_transaksi');
	$obj->tanggal = date('Y-m-d', strtotime($request->params('tanggal')));
	$obj->kodetransaksi = $request->params('kodetransaksi');
	$obj->kode_item = $itemjurnal->kode_item;
	$obj->kodekategori = $itemjurnal->kodekategori;
	$obj->namatransaksi = $itemjurnal->nama_item;
	$obj->jenis = $itemjurnal->jenis;
	$obj->keterangan = $request->params('keterangan');
	$obj->jumlah = $request->params('jumlah');
	$obj->insertby = json_encode(array('by'=>$_SESSION['login_admin']['username'], 'on'=>date('Y-m-d G:i:s')));
	$obj->updateby = $obj->insertby;

	$result = "";
	izy::begin();
	try {
		izy::store($obj);

		//-- akumulasi saldo
		$setting = izy::findOne('tb_setting');
		if($obj->jenis == 0){
			$setting->saldo = $setting->saldo + $obj->jumlah;
		}else{
			$setting->saldo = $setting->saldo - $obj->jumlah;
		}
		izy::store($setting);
		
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

	$itemjurnal = izy::findOne('tb_jurnal_item', 'kode_item=?',  array($request->params('kode_item')));

	$obj = izy::load('tb_jurnal_transaksi', $request->params('id'));
	$obj->tanggal = date('Y-m-d', strtotime($request->params('tanggal')));
	$obj->kodetransaksi = $request->params('kodetransaksi');
	$obj->kode_item = $itemjurnal->kode_item;
	$obj->kodekategori = $itemjurnal->kodekategori;
	$obj->namatransaksi = $itemjurnal->nama_item;
	$obj->jenis = $itemjurnal->jenis;
	$obj->keterangan = $request->params('keterangan');
	$obj->jumlah = $request->params('jumlah');
	$obj->updateby = json_encode(array('by'=>$_SESSION['login_admin']['username'], 'on'=>date('Y-m-d G:i:s')));

	
	$result = "";
	izy::begin();
	try {
		$objLama = izy::load('tb_jurnal_transaksi', $request->params('id'));
		$setting = izy::findOne('tb_setting');
		if($objLama->jenis == 0){
			$setting->saldo = $setting->saldo - $objLama->jumlah;
		}else{
			$setting->saldo = $setting->saldo + $objLama->jumlah;
		}
		izy::store($setting);

		
		izy::store($obj);

		//-- akumulasi saldo
		$setting = izy::findOne('tb_setting');
		if($obj->jenis == 0){
			$setting->saldo = $setting->saldo + $obj->jumlah;
		}else{
			$setting->saldo = $setting->saldo - $obj->jumlah;
		}
		izy::store($setting);
		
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
	
	$row = izy::findOne('tb_jurnal_transaksi', 'kodetransaksi=?', array($request->params('kodetransaksi')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'kodetransaksi';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'kodetransaksi';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('datakategori', fetchKategori());

	
	$smarty->display(basepath.'/modules/transaksijurnal/add-transaksijurnal.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('datakategori', fetchKategori());	

	$smarty->assign('content', basepath.'/modules/transaksijurnal/add-transaksijurnal.tpl');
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
		$filter_tanggal = " AND A.tanggal >='$tglmulai' AND A.tanggal <='$tglakhir' ";
	}


	$db = mysqliConnection();
	$sql = "SELECT *
	FROM tb_jurnal_transaksi A 
	WHERE A.id IS NOT NULL $filter_query  $filter_tanggal
	ORDER BY A.tanggal DESC, A.id DESC
	";
	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$jumlahdebit = $jumlahkredit = 0;
	foreach ($databody as $key => $value) {
		if($value['jenis'] == 0){
			$jumlahdebit += $value['jumlah'];
		}else{
			$jumlahkredit += $value['jumlah'];
		}
	}




	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;
	$datasetting["jumlahkredit"] = $jumlahkredit;
	$datasetting["jumlahdebit"] = $jumlahdebit;

	$result = array();
	$result['datahead'] = array();
	$result['databody'] = $databody;
	$result['datasetting'] = $datasetting;
	echo json_encode($result);
}

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->display(basepath.'/modules/transaksijurnal/view-transaksijurnal.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/transaksijurnal/view-transaksijurnal.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchKategori(){
	return izy::getAll("SELECT kodekategori, namakategori FROM tb_jurnal_kategori_item ORDER BY kodekategori ASC");
}

function fetch_item_jurnal(){
	$data = izy::getAll("SELECT * FROM tb_jurnal_item ORDER BY kodekategori ASC, kode_item ASC");
	return $data;
}

function generateKodeTransaksi(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$tanggal = date('Y-m-d', strtotime($request->params('tanggal')));
	$bulan = intval(date('m', strtotime($tanggal)));
	$tahun = intval(date('Y', strtotime($tanggal)));
	$tahun_dua = intval(date('y', strtotime($tanggal)));

	$row = izy::getRow("SELECT kodetransaksi FROM tb_jurnal_transaksi 
	WHERE MONTH(tanggal)=? AND YEAR(tanggal)=? ORDER BY kodetransaksi DESC LIMIT 1",
	array($bulan, $tahun));
	$kodetransaksi_sebelumnya = $row['kodetransaksi'];
	$kombinasi = explode('/', $kodetransaksi_sebelumnya);
	$nomor_terakhir = intval($kombinasi[0]);
	$no_urut = $nomor_terakhir + 1;

	$kodetransaksi = sprintf("%03d", $no_urut).'/'.romanic_number($bulan, true).'/'.$tahun_dua;
	echo $kodetransaksi;
}
function fetchJurnalItem ($kodekategori){
	return izy::getAll("SELECT * FROM tb_jurnal_item WHERE kodekategori=? ORDER BY kodekategori ASC", array($kodekategori));
}
?>