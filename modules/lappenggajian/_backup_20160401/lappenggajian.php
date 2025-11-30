<?php
//-- router
$app->map('/lappenggajian', 'LappenggajianCtrl::view')->via('GET', 'POST')->name('lappenggajian-view');
$app->post('/lappenggajian/view-data', 'LappenggajianCtrl::viewdata')->name('lappenggajian-view');
$app->get('/lappenggajian/print', 'LappenggajianCtrl::printlappenggajian')->name('lappenggajian-view');
$app->get('/lappenggajian/export', 'LappenggajianCtrl::exportdata')->name('lappenggajian-view');

//-- controller
class LappenggajianCtrl{
    static function view(){
        require_once basepath.'/libraries/smarty/Smarty.class.php';

        $app = \Slim\Slim::getInstance();
        $smarty = newSmarty();
        $filter_autorisasi = query_autorisasi();
        $smarty->assign('datacompany', izy::getAll("SELECT * 
            FROM tb_company WHERE kode IS NOT NULL $filter_autorisasi ORDER BY kode ASC, nama ASC"));
    
        if($app->request->isAjax()){
            $smarty->display(basepath . '/modules/lappenggajian/view-lappenggajian.tpl');
        }else{
            $smarty->assign('content', basepath . '/modules/lappenggajian/view-lappenggajian.tpl');
            $smarty->display(basepath."/modules/main.tpl");
        }
    }

    static function viewdata() {
        require_once basepath . '/libraries/smarty/Smarty.class.php';

        $smarty = newSmarty();

        $app = \Slim\Slim::getInstance();
        $request = $app->request();



        $smarty->assign('datalaporan', self::fetchdata());
        $smarty->display(basepath . '/modules/lappenggajian/viewdata-lappenggajian.tpl');
    }

    static function fetchdata() {
        $app = \Slim\Slim::getInstance();
        $request = $app->request();

        $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));//--03-11-2015
        $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));//--03-11-2015

        //--filter tanggal, yang di kirim pake format dd-mm-yyyy sehingga di ubah jadi format sql yyyy-mm-dd
        $filter_tanggal = "";
        $tglmulai  = date('Y-m-d', strtotime($request->params('tglmulai')));
        $tglakhir  = date('Y-m-d', strtotime($request->params('tglakhir')));
        if($_REQUEST['tglmulai'] != "" && $_REQUEST['tglakhir'] != ""){
            $filter_tanggal = " AND A.tanggal >='$tglmulai' AND A.tanggal <='$tglakhir' ";
        }

        //-- filter company
        $id_company = $request->params('id_company');
        $id_divisi = $request->params('id_divisi');
        $id_jabatan = $request->params('id_jabatan');

        $filter_company = ($id_company == "")? "" : " AND A.id_company = '$id_company' ";
        $filter_divisi = ($id_divisi == "")? "" : " AND A.id_divisi = '$id_divisi' ";
        $filter_divisi_z = ($id_divisi == "")? "" : " AND z.id_divisi = '$id_divisi' ";
        $filter_jabatan = ($id_jabatan == "")? "" : " AND A.id_jabatan = '$id_jabatan' ";
        $filter_jabatan_z = ($id_jabatan == "")? "" : " AND z.id_jabatan = '$id_jabatan' ";

        $params = "?id_company=$id_company&id_divisi=$id_divisi&id_jabatan=$id_jabatan";
        
        $datalaporan = array();
        $datalaporan['param']['tglmulai'] = $tglmulai;
        $datalaporan['param']['tglakhir'] = $tglakhir;


        $sql = "SELECT A.*,

        (SELECT COUNT(DISTINCT z.id_divisi)
            FROM tb_transaksi_penggajian_detail z
            WHERE z.id_penggajian = A.id $filter_divisi_z $filter_jabatan_z
            )as jlhdivisi,

        (SELECT COUNT(DISTINCT z.id_karyawan)
            FROM tb_transaksi_penggajian_detail z
            WHERE z.id_penggajian = A.id $filter_divisi_z $filter_jabatan_z
            )as jlhkaryawan,

        (SELECT SUM(z.tgth)
            FROM tb_transaksi_penggajian_detail z
            WHERE z.id_penggajian = A.id $filter_divisi_z $filter_jabatan_z
            )as total

        FROM tb_transaksi_penggajian A
        WHERE A.id IS NOT NULL $filter_tanggal  $filter_company
        ORDER BY A.tanggal ASC
        ";
        $datalaporan['summary'] = izy::getAll($sql);


        $datalaporan['detail'] = izy::getAll("SELECT DISTINCT A.id_divisi, B.kode as nama_company, C.nama as nama_divisi
        FROM tb_transaksi_penggajian_detail A
        LEFT JOIN tb_company B ON A.id_company = B.id
        LEFT JOIN tb_company_divisi C ON A.id_divisi = C.id
        WHERE A.id IS NOT NULL $filter_tanggal  $filter_company $filter_divisi $filter_jabatan
        ORDER BY A.id_company ASC, C.nama ASC");

        foreach ($datalaporan['detail'] as $key => $value) {
            $prm = (object) $value;
            $datalaporan['detail'][$key]['data'] = izy::getAll("SELECT DISTINCT A.tanggal, A.kode,
                (SELECT COUNT(z.id_karyawan)
                    FROM tb_transaksi_penggajian_detail z
                    WHERE z.kode = A.kode AND z.id_divisi = A.id_divisi $filter_jabatan_z ) as jlhkaryawan,
                (SELECT SUM(z.tgth)
                    FROM tb_transaksi_penggajian_detail z
                    WHERE z.kode = A.kode AND z.id_divisi = A.id_divisi $filter_jabatan_z ) as totalgaji
                FROM tb_transaksi_penggajian_detail A 
                WHERE A.id_divisi = '$prm->id_divisi' $filter_tanggal  $filter_company
                ORDER BY A.tanggal ASC");
        }

        $datalaporan['params'] = $params; 
       

        // d($datalaporan['params']);

        return $datalaporan;
    }

    static function printlappenggajian() {
        require_once basepath . '/libraries/smarty/Smarty.class.php';
        
        $app = \Slim\Slim::getInstance();
        $request = $app->request();

        $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
        $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
        
        $smarty = newSmarty();
        $smarty->assign('datalaporan', LappenggajianCtrl::fetchdata());
        $smarty->assign('tglmulai', $tglmulai);
        $smarty->assign('tglakhir', $tglakhir);
        $smarty->display(basepath . '/modules/lappenggajian/print-lappenggajian.tpl');
    }
    
    static function exportdata(){
        require_once basepath.'/libraries/class/export-xls.class.php';

        $app = \Slim\Slim::getInstance();
        $request = $app->request();

        $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
        $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));

        $filename = $request->params('namafile');
        $filename = ($filename == "") ? "export.xls" : $filename.'.xls';

        $xls = new ExportXLS($filename);

        //-- konfigurasikan header laporan
        $xls -> addHeader(array('Laporan Penggajian'));
        $xls -> addHeader(array('Periode : ', $tglmulai.' / '. $tglakhir));
        $xls -> addHeader(array('Printed on : ', date('Y-m-d H:i:s')));
        $xls->addHeader(array());

        //-- konfigurasikan thead tabel data laporan

        $th1 = array('Tanggal','Ref.','Jlh.Divisi','Jlh.Karyawan','Total Penggajian');
        $th2 = array('Tanggal','Ref.','Jlh.Karyawan','Total Penggajian');


        $xls -> addHeader($th1);

        //-- isi tbody tabel data laporan
        $datalaporan = LappenggajianCtrl::fetchdata();
        $total = 0;
        foreach ($datalaporan['summary'] as $laporan) {
            $row = array();
            $row[] = $laporan['tanggal'];
            $row[] = $laporan['kode'];
            $row[] = $laporan['jlhdivisi'];
            $row[] = $laporan['jlhkaryawan'];
            $row[] = $laporan['total'];
            
            $total += $laporan['total'];
            $xls-> addRow($row);

        }

        //-- konfigurasikan tfoot tabel laporan
        $xls->addRow(
            array(
            '', 
            '',
            '',
            'Total', 
            $total
            )
        );


        $xls->addRow(array());
        $xls->addRow(array());


        // Penggabungan data
        $baris = 0;
        $data_detail = array();
            $i = 0;
            foreach ($datalaporan['detail'] as $key => $value) {
                if ($i%2 == 0){
                    $baris++;
                    $data_detail[$baris] = $value;
                } else{
                    $data_detail[$baris]['id_divisi2'] = $value['id_divisi']; 
                    $data_detail[$baris]['nama_company2'] = $value['nama_company']; 
                    $data_detail[$baris]['nama_divisi2'] = $value['nama_divisi']; 
                    $data_detail[$baris]['data2'] = $value['data'];    
                }
                $i++;
            }

        // d($data_detail);
        //tampilkan
        $total = 0;
        foreach ($data_detail as $key => $laporan) {
            if($laporan['id_divisi']!="" && $laporan['id_divisi2']!=""){
                $xls->addRow(array($laporan['nama_company'].'-'.$laporan['nama_divisi'],'','','','',$laporan['nama_company2'].'-'.$laporan['nama_divisi']));
                $th_double = array_merge($th2,array(' '),$th2);
                $xls->addRow($th_double);

                $total1 = $total2 = 0;
                for ($i=0; $i < count($laporan['data']) ; $i++) { 
                    $row = array();
                    $row[] = $laporan['data'][$i]['tanggal'];
                    $row[] = $laporan['data'][$i]['kode'];
                    $row[] = $laporan['data'][$i]['jlhkaryawan'];
                    $row[] = $laporan['data'][$i]['totalgaji'];
                    $row[] = '';
                    $row[] = $laporan['data2'][$i]['tanggal'];
                    $row[] = $laporan['data2'][$i]['kode'];
                    $row[] = $laporan['data2'][$i]['jlhkaryawan'];
                    $row[] = $laporan['data2'][$i]['totalgaji'];

                    $total1 += $laporan['data'][$i]['totalgaji'];
                    $total2 += $laporan['data2'][$i]['totalgaji'];
                    $xls-> addRow($row);
                }
                $xls->addRow(array('','','Total', $total1,'','','','Total',$total2));
            }else{
                $xls->addRow(array($laporan['nama_company'].'-'.$laporan['nama_divisi']));
                $xls->addRow($th2);

                $total1 = 0;
                for ($i=0; $i < count($laporan['data']) ; $i++) { 
                    $row = array();
                    $row[] = $laporan['data'][$i]['tanggal'];
                    $row[] = $laporan['data'][$i]['kode'];
                    $row[] = $laporan['data'][$i]['jlhkaryawan'];
                    $row[] = $laporan['data'][$i]['totalgaji'];

                    $total1 += $laporan['data'][$i]['totalgaji'];
                    $xls-> addRow($row);
                }
                $xls->addRow(array('','','Total', $total1));
            }
            
            $xls->addRow(array());
            $xls->addRow(array());

        }

        //-- konfigurasikan tfoot tabel laporan


        //-- output file
        $xls -> sendFile();
    }

}







?>