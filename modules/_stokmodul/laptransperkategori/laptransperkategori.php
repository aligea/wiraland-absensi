<?php
//-- router
$app->get('/laptransperkategori', 'get_laptransperkategori')->name('laptransperkategori-view');
$app->post('/laptransperkategori', 'post_laptransperkategori')->name('laptransperkategori-view');
$app->post('/laptransperkategori/view-data', 'viewdata')->name('laptransperkategori-view');
$app->get('/laptransperkategori/print', 'printlaptransperkategori')->name('laptransperkategori-view');
$app->get('/laptransperkategori/export', 'exportdata')->name('laptransperkategori-view');


//-- controller
function viewdata(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('datalaporan', fetchdata());
	$smarty->display(basepath.'/modules/laptransperkategori/viewdata-laptransperkategori.tpl');
}
function printlaptransperkategori(){
	require_once basepath . '/libraries/smarty/Smarty.class.php';
    
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
    
    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());
    $smarty->assign('tglmulai', $tglmulai);
    $smarty->assign('tglakhir', $tglakhir);
    $smarty->display(basepath . '/modules/laptransperkategori/print-laptransperkategori.tpl');
}
function post_laptransperkategori(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('datakategori', getKategoriJurnal());
	$smarty->display(basepath.'/modules/laptransperkategori/view-laptransperkategori.tpl');
}
function get_laptransperkategori(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datakategori', getKategoriJurnal());
	$smarty->assign('content', basepath.'/modules/laptransperkategori/view-laptransperkategori.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function getKategoriJurnal(){
	return izy::getAll("SELECT kodekategori, namakategori 
		FROM tb_jurnal_kategori_item 
		ORDER BY kodekategori ASC");
}
function fetchdata() {
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
    $kodekategori = $request->params('kodekategori');

    $datalaporan = array();

    $sql = "SELECT DISTINCT B.nama_item, 
	(SELECT COUNT(Z.kode_item) FROM tb_jurnal_transaksi Z WHERE Z.kode_item = B.kode_item) as frekuensi,
	(SELECT IFNULL(SUM(Z.jumlah), 0) FROM tb_jurnal_transaksi Z WHERE Z.kode_item = B.kode_item AND Z.jenis = 0) as jumlahdebit,
	(SELECT IFNULL(SUM(Z.jumlah), 0) FROM tb_jurnal_transaksi Z WHERE Z.kode_item = B.kode_item AND Z.jenis = 1) as jumlahkredit
	FROM tb_jurnal_transaksi A INNER JOIN tb_jurnal_item B ON A.kode_item = B.kode_item
	WHERE B.kodekategori = '$kodekategori' AND A.tanggal >= '$tglmulai' AND A.tanggal <= '$tglakhir'
	ORDER BY A.tanggal ASC, A.jenis ASC
	";
    $datalaporan['data'] = izy::getAll($sql);
    $datalaporan['header'] = izy::findOne('tb_jurnal_kategori_item', 'kodekategori=?', array($kodekategori));

    return $datalaporan;
}
function exportdata(){
    require_once basepath.'/libraries/class/export-xls.class.php';

    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));

    $filename = $request->params('namafile');
    $filename = ($filename == "") ? "export.xls" : $filename.'.xls';

    $datalaporan = fetchdata();
    $xls = new ExportXLS($filename);

    //-- konfigurasikan header laporan
    $xls -> addHeader(array('Laporan Transaksi Per Kategori'));
    $xls -> addHeader(array('Periode : ', $tglmulai.' / '. $tglakhir));
    $xls -> addHeader(array('Printed on : ', date('Y-m-d')));
    $xls->addHeader(array());

    //-- konfigurasikan thead tabel data laporan
    $xls->addHeader('Rekapitulasi '.$datalaporan['header']['kodekategori'].' - '.$datalaporan['header']['namakategori']);
    $xls -> addHeader(array('No', 'Transaksi', 'Frekuensi Transaksi', 'Total Debit', 'Total Kredit'));

    //-- isi tbody tabel data laporan
    $nomor = 1;
    $totaldebit = $totalkredit = $saldo = 0;
    foreach ($datalaporan['data'] as $laporan) {
        $row = array();
        $row[0] = $nomor;
        $row[1] = $laporan['nama_item'];
        $row[2] = $laporan['frekuensi'];
        if($laporan['jenis'] == 0){
            $totaldebit += $laporan['jumlahdebit'];

            $row[3] = $laporan['jumlahdebit'];
            $row[4] = '';
        }else{
            $totalkredit += $laporan['jumlahkredit'];

            $row[3] = '';
            $row[4] = $laporan['jumlahkredit'];
        }
        $totalfrekuensi += $laporan['frekuensi'];
        $xls-> addRow($row);

        $nomor++;
    }

    //-- konfigurasikan tfoot tabel laporan
    $xls->addRow(array('', 'Total', $totalfrekuensi, $totaldebit, $totalkredit));

    //-- output file
    $xls -> sendFile();
}
?>