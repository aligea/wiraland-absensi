<?php

//-- router
$app->get('/lapabsensi', 'get_lapabsensi')->name('lapabsensi-view');
$app->post('/lapabsensi', 'post_lapabsensi')->name('lapabsensi-view');
$app->post('/lapabsensi/view-data', 'viewdata')->name('lapabsensi-view');
$app->get('/lapabsensi/print', 'printlapabsensi')->name('lapabsensi-view');
$app->get('/lapabsensi/export', 'exportdata')->name('lapabsensi-view');

$app->post('/lapabsensi/data-divisi-jabatan', 'get_divisi_jabatan')->name('lapabsensi-view');


//-- controller
function post_lapabsensi() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $filter_autorisasi = query_autorisasi();
    $smarty->assign('datacompany', izy::getAll("SELECT * 
            FROM tb_company WHERE kode IS NOT NULL $filter_autorisasi ORDER BY kode ASC, nama ASC"));

    $smarty->display(basepath . '/modules/lapabsensi/view-lapabsensi.tpl');
}

function get_lapabsensi() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();

    $filter_autorisasi = query_autorisasi();
    $smarty->assign('datacompany', izy::getAll("SELECT * 
            FROM tb_company WHERE kode IS NOT NULL $filter_autorisasi ORDER BY kode ASC, nama ASC"));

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

    $groupby = '';
    //-- filter

    $typeview = $request->params('type_view');
    $groupby .= ($typeview == "summary")? "" : " ,A.id_karyawan  ";

    $id_company = $request->params('id_company');
    $filter .= ($id_company == "")? "" : " AND A.id_company = '$id_company' ";
    $groupby .= ($id_company == "")? "" : " ,A.id_company  ";
    
    $id_divisi = $request->params('id_divisi');
    $filter .= ($id_divisi == "")? "" : " AND A.id_divisi = '$id_divisi' ";
    $groupby .= ($id_divisi == "")? "" : " ,A.id_divisi ";

    $id_jabatan = $request->params('id_jabatan');
    $filter .= ($id_jabatan == "")? "" : " AND A.id_jabatan = '$id_jabatan' ";
    $groupby .= ($id_jabatan == "")? "" : " ,A.id_jabatan  ";
    
    $filter_range = "";
    if ($tglmulai != "" && $tglakhir !="") {
        $filter_range = " AND A.tanggal BETWEEN '$tglmulai' AND '$tglakhir' ";
    }


    $sql = "SELECT A.id, C.id, A.tanggal, A.checkin, A.checkout, A.jam_masuk, A.jam_pulang,A.status,
            COUNT(A.id_karyawan) as jml_karyawan,
            SUM(case when A.status = 1 then 1 else 0 end) as hadir, 
            SUM(case when A.status = 0 then 1 else 0 end) as tidak_hadir, 
            SUM(A.durasi_jamkerja) as jml_durasi_jam, SUM(A.durasi_harikerja) as jml_durasi_hari, SUM(A.durasi_lembur) as jml_durasi_lembur ,
            B.nama as namakaryawan, B.kodekaryawan,  CONCAT(E.kode,'-',E.nama) as divisi, F.nama as nama_jabatan, D.jam_masuk as shift_masuk, D.jam_pulang as shift_pulang

            FROM tb_absensi A 
            LEFT JOIN tb_karyawan B ON A.id_karyawan = B.id
            LEFT JOIN tb_company C ON A.id_company = C.id
            LEFT JOIN tb_absensi_shift D ON A.id_shift = D.id
            INNER JOIN tb_company_divisi E ON E.id = A.id_divisi 
            INNER JOIN tb_company_jabatan F ON F.id = A.id_jabatan 
            WHERE A.id IS NOT NULL $filter_range $filter
            GROUP BY A.tanggal $groupby
            ORDER BY A.tanggal DESC, B.nama ASC";

    $datalaporan = izy::getAll($sql);

    foreach ($datalaporan as $key => $value) {
        $datalaporan[$key]['tanggal'] = date('d-m-Y', strtotime($value['tanggal']));
        $datalaporan[$key]['checkin'] = ($value['checkout'])? date('H:i', strtotime($value['checkin'])) : '-';
        $datalaporan[$key]['checkout'] = ($value['checkout'])? date('H:i', strtotime($value['checkout'])) : '-';
        $datalaporan[$key]['jam_pulang'] = date('H:i', strtotime($value['jam_pulang']));
        $datalaporan[$key]['jam_masuk'] = date('H:i', strtotime($value['jam_masuk']));
        $datalaporan[$key]['shift_masuk'] = date('H:i', strtotime($value['shift_masuk']));
        $datalaporan[$key]['shift_pulang'] = date('H:i', strtotime($value['shift_pulang']));
        $datalaporan[$key]['hari'] = namahari_indo(date('Y-m-d', strtotime($value['tanggal'])));
    }

    // d($datalaporan);
    $data['type_view'] = $typeview;
    $data['data'] = $datalaporan;

    return $data;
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
    $xls -> addHeader(array('Laporan Absensi'));
    $xls -> addHeader(array('Periode : ', $tglmulai.' / '. $tglakhir));
    $xls -> addHeader(array('Printed on : ', date('Y-m-d H:i:s')));
    $xls->addHeader(array());

    //-- konfigurasikan thead tabel data laporan

    //-- isi tbody tabel data laporan
    $datalaporan = fetchdata();

    if ($datalaporan['type_view'] == 'summary') {
        $tr = array("No.","Hari","Tanggal","Jml.Karyawan","Hadir","Tidak Hadir","Jam Lembur");
    }else{
        $tr = array("No.","Hari","Tanggal","Karyawan","Divisi","Jabatan","Datang","Pulang","Lembur");
    }

    $xls -> addHeader($tr);

    $nomor = 1;
    foreach ($datalaporan['data'] as $laporan) {
        $row = array();
        $row[] = $nomor;
        $row[] = $laporan['hari'];
        $row[] = $laporan['tanggal'];

        if($datalaporan['type_view'] == 'summary') {
            $row[] = $laporan['jml_karyawan'];
            $row[] = $laporan['hadir'];
            $row[] = $laporan['tidak_hadir'];
            $row[] = $laporan['jml_durasi_lembur'];
        }else{
            $row[] = $laporan['kodekaryawan'];
            $row[] = $laporan['divisi'];
            $row[] = $laporan['nama_jabatan'];
            $row[] = $laporan['checkin'];
            $row[] = $laporan['checkout'];
            $row[] = $laporan['jml_durasi_lembur'];
        }

        $xls-> addRow($row);

        $nomor++;
    }

    //-- output file
    $xls -> sendFile();
}

function get_divisi_jabatan(){
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $id_company = $request->params('id_company');

    $data['data_divisi'] = izy::getAll("SELECT id,kode,nama 
        FROM tb_company_divisi 
        WHERE id_company = ? 
        ORDER BY nama ASC ",array($id_company));
    $data['data_jabatan'] = izy::getAll("SELECT id,kode,nama 
        FROM tb_company_jabatan 
        WHERE id_company = ? 
        ORDER BY nama ASC ",array($id_company));

    echo json_encode($data);
}

?>