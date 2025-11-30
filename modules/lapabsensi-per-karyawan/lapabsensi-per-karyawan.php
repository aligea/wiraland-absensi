<?php

//-- router
$app->get('/lapabsensi', 'get_lapabsensi')->name('lapabsensi-view');
$app->post('/lapabsensi', 'post_lapabsensi')->name('lapabsensi-view');
$app->post('/lapabsensi/view-data', 'viewdata')->name('lapabsensi-view');
$app->get('/lapabsensi/print', 'printlapabsensi')->name('lapabsensi-view');
$app->get('/lapabsensi/export', 'exportdata')->name('lapabsensi-view');

//-- controller
function post_lapabsensi() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->display(basepath . '/modules/lapabsensi/view-lapabsensi.tpl');
}

function get_lapabsensi() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('content', basepath . '/modules/lapabsensi/view-lapabsensi.tpl');
    $smarty->display(basepath . "/modules/main.tpl");
}

function viewdata() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());


    $smarty->display(basepath . '/modules/lapabsensi/viewdata-lapabsensi.tpl');
}

function printlapabsensi() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
    
    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());
    $smarty->assign('tglmulai', $tglmulai);
    $smarty->assign('tglakhir', $tglakhir);
    $smarty->display(basepath . '/modules/lapabsensi/print-lapabsensi.tpl');
}

function fetchdata() {
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));

    $datalaporan = array();

    //-- ambil saldo akhir
    $saldoawal = izy::findOne("tb_jurnal_saldo", "tanggal=?", array(date('Y-m', strtotime($tglmulai)) . '-01'));
    $laporan['tanggal'] = $saldoawal->tanggal;
    $laporan['kodetransaksi'] = '';
    $laporan['jenis'] = '0';
    $laporan['jumlah'] = $saldoawal->total;
    $laporan['nama_item'] = 'Saldo awal periode';
    $laporan['kodekategori'] = '';
    $datalaporan[] = $laporan;


    $sql = "SELECT A.tanggal, A.kodetransaksi, A.jenis, A.jumlah, A.keterangan,
    B.nama_item, B.kodekategori
	FROM tb_jurnal_transaksi A INNER JOIN tb_jurnal_item B ON A.kode_item = B.kode_item
	WHERE A.tanggal >= '$tglmulai' AND A.tanggal <= '$tglakhir'
	ORDER BY A.tanggal ASC, A.jenis ASC";
    $datatrans = izy::getAll($sql);

    foreach ($datatrans as $key => $value) {
        $datalaporan[] = $value;
    }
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

    $xls = new ExportXLS($filename);

    //-- konfigurasikan header laporan
    $xls -> addHeader(array('Laporan Transaksi Jurnal'));
    $xls -> addHeader(array('Periode : ', $tglmulai.' / '. $tglakhir));
    $xls -> addHeader(array('Printed on : ', date('Y-m-d')));
    $xls->addHeader(array());

    //-- konfigurasikan thead tabel data laporan
    $xls -> addHeader(array('No', 'Tanggal', 'Transaksi', 'Debit', 'Kredit', 'Saldo'));

    //-- isi tbody tabel data laporan
    

    //-- konfigurasikan tfoot tabel laporan

    //-- output file
    $xls -> sendFile();
}

?>