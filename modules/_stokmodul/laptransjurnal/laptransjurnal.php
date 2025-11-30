<?php

//-- router
$app->get('/laptransjurnal', 'get_laptransjurnal')->name('laptransjurnal-view');
$app->post('/laptransjurnal', 'post_laptransjurnal')->name('laptransjurnal-view');
$app->post('/laptransjurnal/view-data', 'viewdata')->name('laptransjurnal-view');
$app->get('/laptransjurnal/print', 'printlaptransjurnal')->name('laptransjurnal-view');
$app->get('/laptransjurnal/export', 'exportdata')->name('laptransjurnal-view');

//-- controller
function post_laptransjurnal() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->display(basepath . '/modules/laptransjurnal/view-laptransjurnal.tpl');
}

function get_laptransjurnal() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('content', basepath . '/modules/laptransjurnal/view-laptransjurnal.tpl');
    $smarty->display(basepath . "/modules/main.tpl");
}

function viewdata() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());


    $smarty->display(basepath . '/modules/laptransjurnal/viewdata-laptransjurnal.tpl');
}

function printlaptransjurnal() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
    
    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());
    $smarty->assign('tglmulai', $tglmulai);
    $smarty->assign('tglakhir', $tglakhir);
    $smarty->display(basepath . '/modules/laptransjurnal/print-laptransjurnal.tpl');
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
    $datalaporan = fetchdata();
    $nomor = 1;
    $totaldebit = $totalkredit = $saldo = 0;
    foreach ($datalaporan as $laporan) {
        $row = array();
        $row[0] = $nomor;
        $row[1] = $laporan['tanggal'];
        $row[2] = $laporan['kodetransaksi'].' - '.$laporan['kodekategori'].' - '.$laporan['nama_item'].' ('.$laporan['keterangan'].')';
        if($laporan['jenis'] == 0){
            $totaldebit += $laporan['jumlah'];
            $saldo += $laporan['jumlah'];

            $row[3] = $laporan['jumlah'];
            $row[4] = '';
            $row[5] = $saldo;
        }else{
            $totalkredit += $laporan['jumlah'];
            $saldo -= $laporan['jumlah'];

            $row[3] = '';
            $row[4] = $laporan['jumlah'];
            $row[5] = $saldo;
        }
        $xls-> addRow($row);

        $nomor++;
    }

    //-- konfigurasikan tfoot tabel laporan
    $xls->addRow(array('', '', 'Total saldo', $totaldebit, $totalkredit, $saldo));

    //-- output file
    $xls -> sendFile();
}

/*
function exportdata(){
    require_once basepath.'/libraries/class/export-xls.class.php';
    require_once basepath.'/libraries/smarty/Smarty.class.php';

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

    $smarty = newSmarty();
    $db = mysqliConnection();
    $sql = "SELECT A.tanggal, A.kodetransaksi, A.jenis, A.jumlah, B.nama_item, B.kodekategori
    FROM tb_jurnal_transaksi A INNER JOIN tb_jurnal_item B ON A.kode_item = B.kode_item
    WHERE A.tanggal >= '$tglmulai' AND A.tanggal <= '$tglakhir'
    ORDER BY A.tanggal ASC, A.jenis ASC";

    $rs = $db->query($sql) or die($db->error);

    $filename = $request->params('namafile');
    $filename = ($filename == "") ? "export.xls" : $filename.'.xls';
    $xls = new ExportXLS($filename);
    $kolom = array();

    $kolom_baru = array('No','Tanggal','Transaksi','Debit','Kredit','Saldo');
    $i = 0;
    while ($rowfield = $rs->fetch_field()) {
        $kolom[$i] = $rowfield->name;
        $i++;
    }
    //-- head
    $xls -> addHeader($kolom_baru);

    //-- body/data
    $data = array();
    $i = $j = 0;
    while ($rowdata = $rs->fetch_assoc()) {
        for ($i = 0; $i < count($kolom); $i++) {
            $data[$j][$kolom[$i]] = $rowdata[$kolom[$i]];
        }
        $j++;
    }

    $k = 1;
    foreach ($data as $key => $value) {
        // disini tempat edit semua - benyamin
        $data[$key]['No'] = $k;
        $data[$key]['Tanggal'] = $value['tanggal'];
        
        $debit = '-';
        $kredit = '-';

        if ($value['jenis'] == 0){
          $debit = number_format($value['jumlah']);
          $kredit = '-';
          $saldo = $saldo + $value['jumlah'];
          $totaldebit = $totaldebit + $value['jumlah'];
        }else{  
          $debit = '-';  
          $kredit = number_format($value['jumlah']);
          $saldo = $saldo - $value['jumlah'];
          $totalkredit = $totalkredit + $value['jumlah'];
        }

        $data[$key]['Transaksi'] = $value['kodetransaksi'].' - '.$value['kodekategori'].' - '.$value['nama_item'];
        $data[$key]['Debit'] = $debit;
        $data[$key]['Kredit'] = $kredit;
        $data[$key]['Saldo'] = number_format($saldo);
        $k++;
    }

    // data dimasukan kedalam excel
    $masukan_data = array();
    $i = $j = 0;
    foreach ($data as $key => $value) {
        for ($i = 0; $i < count($kolom_baru); $i++) {
            $masukan_data[$j][$kolom_baru[$i]] = $value[$kolom_baru[$i]];
        }
        
        $xls-> addRow($masukan_data[$j]);
        $j++;
    }

    $j++;
    $xls -> addRow(array('','','Total Saldo Akhir',
        number_format($totaldebit),
        number_format($totalkredit),
        number_format($saldo)));

    $db = $rs = null;

    //-- output
    $xls -> sendFile();
}
*/
?>