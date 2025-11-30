<?php

//-- router
$app->get('/lapabsensiperkaryawan', 'get_lapabsensiperkaryawan')->name('lapabsensiperkaryawan-view');
$app->post('/lapabsensiperkaryawan', 'post_lapabsensiperkaryawan')->name('lapabsensiperkaryawan-view');
$app->post('/lapabsensiperkaryawan/view-data', 'viewdata')->name('lapabsensiperkaryawan-view');
$app->get('/lapabsensiperkaryawan/print', 'printlapabsensiperkaryawan')->name('lapabsensiperkaryawan-view');
$app->get('/lapabsensiperkaryawan/export', 'exportdata')->name('lapabsensiperkaryawan-view');

//-- controller
function post_lapabsensiperkaryawan() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->display(basepath . '/modules/lapabsensiperkaryawan/view-lapabsensiperkaryawan.tpl');
}

function get_lapabsensiperkaryawan() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('content', basepath . '/modules/lapabsensiperkaryawan/view-lapabsensiperkaryawan.tpl');
    $smarty->display(basepath . "/modules/main.tpl");
}

function viewdata() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());


    $smarty->display(basepath . '/modules/lapabsensiperkaryawan/viewdata-lapabsensiperkaryawan.tpl');
}

function printlapabsensiperkaryawan() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
    
    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());
    $smarty->assign('tglmulai', $tglmulai);
    $smarty->assign('tglakhir', $tglakhir);
    $smarty->display(basepath . '/modules/lapabsensiperkaryawan/print-lapabsensiperkaryawan.tpl');
}

function fetchdata() {
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));


    $kodekaryawan = $request->params('kodekaryawan');
    $filter_karyawan = "";
    if($kodekaryawan != ''){
        $filter_karyawan = " AND B.kodekaryawan = '$kodekaryawan' ";
    }

    $filter_range = "";
    if ($tglmulai != "" && $tglakhir !="") {
        $filter_range = " AND A.tanggal BETWEEN '$tglmulai' AND '$tglakhir' ";
    }

    $sql = "SELECT A.id, A.tanggal, A.checkin, A.checkout, A.status, A.durasi_jamkerja, A.jam_masuk, A.jam_pulang, A.durasi_harikerja, A.durasi_lembur,
            B.nama as namakaryawan, B.kodekaryawan, CONCAT(E.kode,'-',E.nama) as divisi, F.nama as nama_jabatan, D.jam_masuk as shift_masuk, D.jam_pulang as shift_pulang
            FROM tb_absensi A 
            LEFT JOIN tb_karyawan B ON A.id_karyawan = B.id
            LEFT JOIN tb_company C ON A.id_company = C.id
            LEFT JOIN tb_absensi_shift D ON A.id_shift = D.id
            INNER JOIN tb_company_divisi E ON E.id = A.id_divisi 
            INNER JOIN tb_company_jabatan F ON F.id = A.id_jabatan 
            WHERE A.id IS NOT NULL $filter_range $filter_karyawan
            ORDER BY A.tanggal DESC, B.nama ASC";
    $datalaporan = izy::getAll($sql);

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
    $xls -> addHeader(array('Laporan Absensi Per-Karyawan'));
    $xls -> addHeader(array('Periode : ', $tglmulai.' / '. $tglakhir));
    $xls -> addHeader(array('Printed on : ', date('Y-m-d H:i:s')));
    $xls->addHeader(array());

    //-- konfigurasikan thead tabel data laporan

    $xls -> addHeader(
        array(
        'No',
        'Tanggal',
        'Nama',
        'Divisi',
        'Jabatan',
        'Jam Kerja',
        'Masuk',
        'Pulang',
        'Durasi Lembur',
        'Keterangan'
        )
    );

    //-- isi tbody tabel data laporan
    $datalaporan = fetchdata();
    $nomor = 1;
    foreach ($datalaporan as $laporan) {
        $row = array();
        $row[] = $nomor;
        $row[] = $laporan['tanggal'];
        $row[] = $laporan['namakaryawan'];
        $row[] = $laporan['divisi'];
        $row[] = $laporan['nama_jabatan'];
        $row[] = date('H:i',strtotime($laporan['shift_masuk'])).'-'.date('H:i',strtotime($laporan['shift_pulang']));
        $row[] = $laporan['jam_masuk'];
        $row[] = $laporan['jam_pulang'];
        $row[] = $laporan['durasi_lembur'];
        $xls-> addRow($row);

        $nomor++;
    }

    //-- output file
    $xls -> sendFile();
}

?>