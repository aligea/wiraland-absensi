<?php
//-- router
$app->get('/karyawan', 'getview')->name('karyawan-view');
$app->post('/karyawan', 'postview')->name('karyawan-view');

$app->map('/karyawan/generate-kode', 'show_generatekode')->via('POST')->name('novalidate');
$app->get('/karyawan/add', 'getadd')->name('karyawan-insert');
$app->post('/karyawan/add', 'postadd')->name('karyawan-insert');

$app->get('/karyawan/export', 'exportdata')->name('karyawan-view');

$app->get('/karyawan/edit/:id', 'getedit')->name('karyawan-update');
$app->post('/karyawan/edit/:id', 'postedit')->name('karyawan-update');

$app->post('/karyawan/data', 'fetchdata')->name('karyawan-view-query');
$app->post('/karyawan/validate', 'validate')->name('novalidate');
$app->post('/karyawan/query-insert', 'insertdata')->name('karyawan-insert-query');
$app->post('/karyawan/query-update', 'updatedata')->name('karyawan-update-query');
$app->post('/karyawan/query-delete', 'deletedata')->name('karyawan-delete-query');
$app->post('/karyawan/query-delete-selected-items', 'deleteSelectedItems')->name('karyawan-delete-query');
$app->post('/karyawan/query-download-selected-items', 'downloadSelectedItems')->name('karyawan-view-query');

//-- browse - json data
$app->post('/karyawan/all-divisi', 'get_all_divisi')->name('karyawan-view-query');
$app->post('/karyawan/all-jabatan', 'get_all_jabatan')->name('karyawan-view-query');

$app->map('/karyawan/print-kartu', 'printkartu')->via('POST','GET')->name('novalidate');
$app->map('/karyawan/print', 'printkaryawan')->via('POST','GET')->name('novalidate');
$app->post('/karyawan/data-divisi-jabatan', 'get_divisi_jabatan')->name('lapabsensi-view');

//-- controller
function printkaryawan(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$cari = $request->params('cari');
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	//-- filter company
	$id_company = $request->params('id_company');
	$filter_company = ($id_company == "")? "" : " AND C.id = '$id_company' ";

	$id_divisi = $request->params('id_divisi');
	$filter_company .= ($id_divisi == "")? "" : " AND D.id = '$id_divisi' ";

	$id_jabatan = $request->params('id_jabatan');
	$filter_company .= ($id_jabatan == "")? "" : " AND F.id = '$id_jabatan' ";

	$sql = "SELECT A.id, A.nama, A.kodekaryawan,  
	C.kode as company, 
	D.nama as divisi, 
	E.namashift, E.jam_masuk, E.jam_pulang, 
	F.nama as jabatan
	FROM tb_karyawan A 
	LEFT JOIN tb_company_karyawan B ON A.id = B.id_karyawan
	LEFT JOIN tb_company C ON B.id_company = C.id 
	LEFT JOIN tb_company_divisi D ON B.id_divisi = D.id 
	LEFT JOIN tb_absensi_shift E ON B.id_shift = E.id
	LEFT JOIN tb_company_jabatan F ON B.id_jabatan = F.id
	WHERE A.id IS NOT NULL $filter_query $filter_company 
	ORDER BY C.kode ASC, D.nama ASC, F.nama ASC, A.nama ASC 
	";
	$datakaryawan = izy::getAll($sql);

	$smarty = newSmarty();
	$smarty->assign('data_karyawan',$datakaryawan);
	$smarty->display(basepath."/modules/karyawan/print-karyawan.tpl");
}
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_karyawan', $id);
	$companykaryawan = izy::findOne('tb_company_karyawan', 'id_karyawan=?', array($data->id));
	$datadivisi = fetch_divisi_company($companykaryawan->id_company);
	$datajabatan = fetch_jabatan_company($companykaryawan->id_company);

	$smarty->assign('data_agama', data_agama());
	$smarty->assign('datajabatan', $datajabatan);
	$smarty->assign('datadivisi', $datadivisi);
	$smarty->assign('companykaryawan', $companykaryawan);
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('datashiftkerja', fetch_shiftkerja());
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/karyawan/edit-karyawan.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';

	$smarty = newSmarty();
	$data = izy::load('tb_karyawan', $id);
	$companykaryawan = izy::findOne('tb_company_karyawan', 'id_karyawan=?', array($data->id));
	$smarty->assign('companykaryawan', $companykaryawan);
	$datadivisi = fetch_divisi_company($companykaryawan->id_company);
	$datajabatan = fetch_jabatan_company($companykaryawan->id_company);

	$smarty->assign('data_agama', data_agama());
	$smarty->assign('datajabatan', $datajabatan);
	$smarty->assign('datadivisi', $datadivisi);
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('datashiftkerja', fetch_shiftkerja());
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/karyawan/edit-karyawan.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function show_generatekode(){
	echo generate_kode();
}

function generate_kode(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	$smarty = newSmarty();

	$inisial = $_SESSION['allsettings']['inisial_karyawan'];

	$row_karyawan = izy::getRow("SELECT CONVERT(SUBSTRING_INDEX(kodekaryawan,'-',-1),UNSIGNED INTEGER) as last_counter 
		FROM tb_karyawan
		ORDER BY last_counter DESC
		LIMIT 1");

	//$format = 'E-001';

	$kode = sprintf("%s-%03d", 
		$inisial,
		(int)$row_karyawan['last_counter'] + 1);
	return $kode;
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		//-- move to trash sebelum hapus
		moveto_trash('tb_karyawan', 'delete', izy::load('tb_karyawan', $dataid));
		moveto_trash('tb_company_karyawan', 'delete', izy::findOne('tb_company_karyawan', 'id_karyawan=?', array($dataid)));

		izy::exec('delete from tb_karyawan where id=?', array($dataid));	
		izy::exec('delete from tb_company_karyawan where id_karyawan=?', array($dataid));	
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
			moveto_trash('tb_karyawan', 'delete', izy::load('tb_karyawan', $value));
			moveto_trash('tb_company_karyawan', 'delete', izy::findOne('tb_company_karyawan', 'id_karyawan=?', array($value)));

			izy::exec('delete from tb_karyawan where id=?', array($value));	
			izy::exec('delete from tb_company_karyawan where id_karyawan=?', array($value));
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

	$obj = izy::dispense('tb_karyawan');
	$obj->kodekaryawan = $request->params('kodekaryawan');
	$obj->nama = $request->params('nama');
	$obj->telp = $request->params('telp');
	$obj->alamat = $request->params('alamat');
	$obj->tgl_lahir = date('Y-m-d', strtotime($request->params('tgl_lahir')));
	$obj->tgl_masuk = date('Y-m-d', strtotime($request->params('tgl_masuk')));
	$obj->blacklist = $request->params('blacklist');
	$obj->images = str_replace(baseurl, '[baseurlroot]', $request->params('images'));

	$obj->imagektp = str_replace(baseurl, '[baseurlroot]', $request->params('imgktp'));
	$obj->jml_tanggungan = $request->params('jml_tanggungan');
	$obj->noktp = $request->params('noktp');
	$obj->status_menikah = $request->params('status_menikah');
	$obj->jkelamin = $request->params('jkelamin');
	$obj->agama = $request->params('agama');

	$obj->upah_perhari = $request->params('upah_perhari');
	$obj->upah_lemburperjam = $request->params('upah_lemburperjam');

	$obj->status = $request->params('status');
	if($obj->status == 0){
		$obj->tgl_berhenti = date('Y-m-d', strtotime($request->params('tgl_berhenti')));
	}else{
		$obj->tgl_berhenti = null;
	}
	$obj->keterangan = $request->params('keterangan');
	$obj->insertby = json_encode(array('by'=>$_SESSION['login_admin']['username'], 'on'=>date('Y-m-d G:i:s')));
	$obj->updateby = $obj->insertby;

	$result = "";
	izy::begin();
	try {
		$data_id = izy::store($obj);
		$bridge = izy::dispense('tb_company_karyawan');
		$bridge->id_karyawan = $data_id;
		$bridge->id_company = $request->params('id_company');
		$bridge->id_jabatan = $request->params('id_jabatan');
		$bridge->id_divisi = $request->params('id_divisi');
		$bridge->id_shift = $request->params('id_shift');
		izy::store($bridge);
		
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

	$obj = izy::load('tb_karyawan', $request->params('id'));
	$obj->kodekaryawan = $request->params('kodekaryawan');
	$obj->nama = $request->params('nama');
	$obj->telp = $request->params('telp');
	$obj->alamat = $request->params('alamat');
	$obj->tgl_lahir = date('Y-m-d', strtotime($request->params('tgl_lahir')));
	$obj->tgl_masuk = date('Y-m-d', strtotime($request->params('tgl_masuk')));
	$obj->blacklist = $request->params('blacklist');
	$obj->images = str_replace(baseurl, '[baseurlroot]', $request->params('images'));

	$obj->imagektp = str_replace(baseurl, '[baseurlroot]', $request->params('imgktp'));
	$obj->jml_tanggungan = $request->params('jml_tanggungan');
	$obj->noktp = $request->params('noktp');
	$obj->status_menikah = $request->params('status_menikah');
	$obj->jkelamin = $request->params('jkelamin');
	$obj->agama = $request->params('agama');

	$obj->upah_perhari = $request->params('upah_perhari');
	$obj->upah_lemburperjam = $request->params('upah_lemburperjam');

	
	$obj->status = $request->params('status');
	if($obj->status == 0){
		$obj->tgl_berhenti = date('Y-m-d', strtotime($request->params('tgl_berhenti')));
	}else{
		$obj->tgl_berhenti = null;
	}
	$obj->keterangan = $request->params('keterangan');
	$obj->updateby = json_encode(array('by'=>$_SESSION['login_admin']['username'], 'on'=>date('Y-m-d H:i:s')));

	
	$result = "";
	izy::begin();
	try {
		//-- move to trash sebelum update (data lama)
		moveto_trash('tb_karyawan', 'update', izy::load('tb_karyawan', $request->params('id')));
		moveto_trash('tb_company_karyawan', 'update', izy::findOne('tb_company_karyawan', 'id_karyawan=?', array($request->params('id'))));

		//-- simpan/update data baru
		$data_id = izy::store($obj);
		$bridge = izy::findOne('tb_company_karyawan', 'id_karyawan=?', array($obj->id));
		if(!$bridge->id){
			$bridge = izy::dispense('tb_company_karyawan');
		}	
		$bridge->id_karyawan = $data_id;
		$bridge->id_company = $request->params('id_company');
		$bridge->id_jabatan = $request->params('id_jabatan');
		$bridge->id_divisi = $request->params('id_divisi');
		$bridge->id_shift = $request->params('id_shift');
		izy::store($bridge);
		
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
	
	$row = izy::findOne('tb_karyawan', 'kodekaryawan=?', array($request->params('kodekaryawan')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'kodekaryawan';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'kodekaryawan';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('data_agama', data_agama());
	$smarty->assign('datashiftkerja', fetch_shiftkerja());
	$smarty->assign('datacompany', fetchCompany());
	$smarty->display(basepath.'/modules/karyawan/add-karyawan.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('data_agama', data_agama());
	$smarty->assign('datacompany', fetchCompany());
	$smarty->assign('datashiftkerja', fetch_shiftkerja());
	$smarty->assign('content', basepath.'/modules/karyawan/add-karyawan.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');
	$id_divisi = $request->params('id_divisi');
	$id_jabatan = $request->params('id_jabatan');

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$id_company = $request->params('id_company');
	$filter_company = ($id_company == "")? "" : " AND C.id = '$id_company' ";

	$filter_company .= ($id_jabatan == "")? "" : " AND F.id = '$id_jabatan' ";
	$filter_company .= ($id_divisi == "")? "" : " AND D.id = '$id_divisi' ";


	$db = mysqliConnection();
	$sql = "SELECT A.id, A.kodekaryawan, A.nama,  C.kode as company, D.kode as divisi, E.namashift, F.nama as jabatan
	FROM tb_karyawan A 
	LEFT JOIN tb_company_karyawan B ON A.id = B.id_karyawan
	LEFT JOIN tb_company C ON B.id_company = C.id 
	LEFT JOIN tb_company_divisi D ON B.id_divisi = D.id 
	LEFT JOIN tb_absensi_shift E ON B.id_shift = E.id
	LEFT JOIN tb_company_jabatan F ON B.id_jabatan = F.id
	WHERE A.id IS NOT NULL $filter_query $filter_company 
	ORDER BY C.kode ASC, A.nama ASC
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

function exportdata(){
    require_once basepath.'/libraries/class/export-xls.class.php';

    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $filename = $request->params('namafile');
    $filename = ($filename == "") ? "export.xls" : $filename.'.xls';

    $xls = new ExportXLS($filename);

    $cari = $request->params('cari');
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	//-- filter company
	$id_company = $request->params('id_company');
	$filter_company = ($id_company == "")? "" : " AND C.id = '$id_company' ";

	$id_divisi = $request->params('id_divisi');
	$filter_company .= ($id_divisi == "")? "" : " AND D.id = '$id_divisi' ";

	$id_jabatan = $request->params('id_jabatan');
	$filter_company .= ($id_jabatan == "")? "" : " AND F.id = '$id_jabatan' ";
	

    //-- konfigurasikan thead tabel data 
    $kolom = array(
    	'kode Karyawan', 
    	'Nama', 
    	'Jenis Kelamin', 
    	'Tanggal Lahir', 
    	'Telp', 
    	'Alamat', 
    	'No KTP',
    	'Status',
    	'Agama',
    	'Jumlah Tanggungan',
    	'Pas Photo',
    	'Scan KTP',
    	'Status Karyawan',
    	'tgl Masuk',
    	'Perusahaan',
    	'Divisi',
    	'Jabatan',
    	'Shift',
    	'Keterangan'
    	);

	$db = mysqliConnection();
    //-- isi tbody tabel data
	$sql = "SELECT A.*,  C.kode as company, D.kode as divisi, E.namashift, F.nama as jabatan
	FROM tb_karyawan A 
	LEFT JOIN tb_company_karyawan B ON A.id = B.id_karyawan
	LEFT JOIN tb_company C ON B.id_company = C.id 
	LEFT JOIN tb_company_divisi D ON B.id_divisi = D.id 
	LEFT JOIN tb_absensi_shift E ON B.id_shift = E.id
	LEFT JOIN tb_company_jabatan F ON B.id_jabatan = F.id
	WHERE A.id IS NOT NULL $filter_query $filter_company 
	ORDER BY C.kode ASC, D.nama ASC, F.nama ASC, A.nama ASC 

	";

	$rs = $db->query($sql) or die($db->error);

   
	$filename = $_REQUEST['namafile'];
	$filename = ($filename == "") ? "export.xls" : $filename.'.xls';

	//-- head
	$xls -> addHeader($kolom);

	//-- body/data
	$data_all = izy::getAll($sql);

	$i = $j = 0;
	foreach ($data_all as $key => $value ) {

		$data[$key][] = $value['kodekaryawan'];
		$data[$key][] = $value['nama'];
		$data[$key][] = ($value['jkelamin']==1) ? "Pria" : "Wanita" ;
		$data[$key][] = date('d-m-Y', strtotime($value['tgl_lahir']));
		$data[$key][] = (substr($value['telp'],0,1) == "0" ) ? "'".$value['telp'] : $value['telp'] ;
		$data[$key][] = $value['alamat'];
		$data[$key][] = (substr($value['noktp'],0,1) == "0" ) ? "'".$value['noktp'] : $value['noktp'];
		$data[$key][] = ($value['status_menikah']==1) ? "Sudah Menikah" : "Belum Menikah" ;
		$data[$key][] = $value['agama'];
		$data[$key][] = $value['jml_tanggungan'];
		$data[$key][] = str_replace('[baseurlroot]', baseurl, $value['images']);
		$data[$key][] = str_replace('[baseurlroot]', baseurl, $value['imagektp']);
		$data[$key][] = ($value['status']==1) ? "Bekerja" : "Tidak Bekerja" ;
		$data[$key][] = date('d-m-Y', strtotime($value['tgl_masuk']));
		$data[$key][] = $value['company'];
		$data[$key][] = $value['divisi'];
		$data[$key][] = $value['jabatan'];
		$data[$key][] = $value['namashift'];
		$data[$key][] = $value['keterangan'];

		$xls-> addRow($data[$key]);
	}

	$db = $rs = null;

    //-- output file
    $xls -> sendFile();
}

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany',fetchCompany());
	$smarty->display(basepath.'/modules/karyawan/view-karyawan.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacompany',fetchCompany());
	$smarty->assign('content', basepath.'/modules/karyawan/view-karyawan.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function printkartu(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	include_once basepath.'/libraries/phpqrcode/qrlib.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$data_id = $request->params('id');
	$data = json_decode($data_id,true);

	//-- create_folder_output
	$output_directory = basepath.'/images/qrcode';
	if(!is_dir($output_directory)){
		mkdir($output_directory);
	}


	$data_karyawan = array();
	foreach ($data as $value) {
		$karyawanArray = izy::getRow("SELECT A.id, A.kodekaryawan, A.nama, C.nama as nama_company, images,  C.kode as company, D.kode as divisi, F.nama as jabatan ,F.kode as kode_jabatan
									FROM tb_karyawan A 
									LEFT JOIN tb_company_karyawan B ON A.id = B.id_karyawan
									LEFT JOIN tb_company C ON B.id_company = C.id 
									LEFT JOIN tb_company_divisi D ON B.id_divisi = D.id
									LEFT JOIN tb_company_jabatan F ON B.id_jabatan = F.id
									WHERE A.id = ? 
									ORDER BY C.kode ASC, D.nama ASC, F.nama ASC, A.nama ASC 

									",array($value));
		$karyawan = (object)$karyawanArray;

		//-- create file output
		$outputfile_path = '';
		$filename = "";
		
		$filename = friendlyString($karyawan->kodekaryawan).'_'.friendlyString($karyawan->nama).'.png';
		$outputfile_path = $output_directory.'/'.$filename;
		if(!is_file($outputfile_path)){
			//QRcode::png($text, $outfilename, $errorCorrectionLevel, $matrixPointSize, $margin);
			QRcode::png($karyawan->kodekaryawan, $outputfile_path, 'H', 5, 1);
		}

		$karyawanArray['qrcode'] = str_replace(basepath, baseurl, $outputfile_path);
		//$karyawan['qrcode'] = "http://mjs/absensi-app-wiraland/modules/karyawan/images/K132_Mellysa-Dian-Suparwanti.png";
		$datakaryawan[] = $karyawanArray;
	}

	// d($datakaryawan);

	$smarty = newSmarty();
	$smarty->assign('data_karyawan',$datakaryawan);
	$smarty->display(basepath."/modules/karyawan/print-kartu.tpl");
}


function fetchCompany(){
	$filter_autorisasi = query_autorisasi();
	return izy::getAll("SELECT * FROM tb_company WHERE kode IS NOT NULL $filter_autorisasi ORDER BY kode ASC, nama ASC");
}
function fetch_shiftkerja(){
	return izy::getAll("SELECT id, namashift, jam_masuk, jam_pulang 
		FROM tb_absensi_shift ORDER BY namashift ASC ");
}
function get_all_divisi(){
	echo json_encode(fetch_all_divisi());
}
function fetch_divisi_company($id_company){
	return izy::getAll("SELECT id, kode, nama, id_company
		FROM tb_company_divisi
		WHERE id_company = ? 
		ORDER BY id_company ASC, kode ASC, nama ASC", array($id_company));
}
function fetch_jabatan_company($id_company){
	return izy::getAll("SELECT id, kode, nama, id_company
		FROM tb_company_jabatan
		WHERE id_company = ?
		ORDER BY id_company ASC, kode ASC, nama ASC", array($id_company));
}
function fetch_all_divisi(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	return izy::getAll("SELECT id, kode, nama, id_company
		FROM tb_company_divisi 
		ORDER BY id_company ASC, kode ASC, nama ASC");
}

function get_all_jabatan(){
	echo json_encode(fetch_all_jabatan());
}
function fetch_all_jabatan(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	return izy::getAll("SELECT id, kode, nama, id_company
		FROM tb_company_jabatan
		ORDER BY id_company ASC, kode ASC, nama ASC");
}

function downloadSelectedItems(){
	include_once basepath.'/libraries/phpqrcode/qrlib.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('dataid');

	//-- ambil data karyawan
	$datakaryawan = array();
	foreach ($dataid as $key => $id) {
		$row = izy::getRow("SELECT id, nama, kodekaryawan
			FROM tb_karyawan WHERE id=?", array($id));
		$datakaryawan[] = $row;
		unset($row);
	}

	//-- create_folder_output
	$output_directory = basepath.'/images/qrcode';
	if(!is_dir($output_directory)){
		mkdir($output_directory);
	}

	//-- create file output
	$outputfile_path = '';
	$filename = "";
	foreach ($datakaryawan as $key => $value) {
		$karyawan = (object)$value;
		$filename = friendlyString($karyawan->kodekaryawan).'_'.friendlyString($karyawan->nama).'.png';
		$outputfile_path = $output_directory.'/'.$filename;
		if(!is_file($outputfile_path)){
			//QRcode::png($text, $outfilename, $errorCorrectionLevel, $matrixPointSize, $margin);
			QRcode::png($karyawan->kodekaryawan, $outputfile_path, 'H', 5, 2);
		}
		$datakaryawan[$key]['outputfile_path'] = $outputfile_path;
		$datakaryawan[$key]['filename'] = $filename;
	}

	//-- create output zip
	$zip = new ZipArchive();
	$zipfilename = basepath."/download-qrcode.zip";
	if(is_file($zipfilename)){
		unlink($zipfilename);
	}
	if ($zip->open($zipfilename, ZipArchive::CREATE)!==TRUE) {
    	exit("cannot open <$zipfilename>\n");
	}
	foreach ($datakaryawan as $key => $value) {
		$karyawan = (object)$value;
		$zip->addFile($karyawan->outputfile_path, $karyawan->filename);
	}
	$zip->close();
	echo str_replace(basepath, baseurl, $zipfilename);
}

function data_agama(){
	return array('Islam','Kristen','Katolik','Budha','Hindu');
}

function get_divisi_jabatan(){
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $id_company = $request->params('id_company');

    $data['data_divisi'] = izy::getAll("SELECT DISTINCT a.id_divisi, b.id, b.kode, b.nama 
        FROM tb_company_karyawan a INNER JOIN tb_company_divisi b ON a.id_divisi = b.id
        WHERE a.id_company = ? 
        ORDER BY b.nama ASC ",array($id_company));

    $data['data_jabatan'] = izy::getAll("SELECT DISTINCT a.id_jabatan, b.id, b.kode, b.nama 
        FROM tb_company_karyawan a INNER JOIN tb_company_jabatan b ON a.id_jabatan = b.id
        WHERE a.id_company = ? 
        ORDER BY b.nama ASC ",array($id_company));

    echo json_encode($data);
}
?>