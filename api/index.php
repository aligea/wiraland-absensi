<?php
session_start();

require 'config.php';
require 'libraries/class/izyredbean.php';
require 'libraries/Slim-2.6.2/Slim/Slim.php';

define('client_name', $_SERVER['HTTP_X_REQUESTED_WITH']);
define('absensi_device', json_encode(izy::getRow("SELECT * 
    FROM tb_absensi_device 
    WHERE id_device=?", array($_REQUEST['uuid'])) ));

function base64_to_jpeg($base64_string, $output_file) {
    $ifp = fopen($output_file, "wb"); 

    $data = explode(',', $base64_string);

    fwrite($ifp, base64_decode($data[1])); 
    fclose($ifp); 

    return $output_file; 
}

function process_image($base64_string, $log){
    $root_folder = basepathroot.'/images-log';
    $folder = $root_folder.'/'.date('Y-m', strtotime($log->log_waktu));
    $image_name = $log->kode.'_'.strtotime($log->log_waktu).'.jpg';
    $output_file = $folder.'/'.$image_name;

    if(!is_dir($root_folder)){
        mkdir($root_folder);
    }

    if(!is_dir($folder)){
        mkdir($folder);
    }

    $image = base64_to_jpeg($base64_string, $output_file);

    return str_replace(basepathroot, '[baseurlroot]', $image);
}

$app = new \Slim\Slim();

$app->hook('slim.before', function() use($app){
    if($_SESSION['mode'] == 'development'){
        return true;
    }
    if($client_name != $_SERVER['HTTP_X_REQUESTED_WITH']){
        $app->halt('500', 'Rejected request by :  ' . $_SERVER['HTTP_X_REQUESTED_WITH']);
        $app->stop();
    }

    $absensi_device = json_decode(absensi_device);
    if(!$absensi_device->id){
        $app->halt('500', 'Rejected client by : ' . $_REQUEST['uuid']);
        $app->stop();
    }
});

$app->map('/init-device', function() use($app){
    $uuid = $app->request()->params('uuid');
    $sql = "SELECT B.nama
        FROM tb_absensi_device A
        INNER JOIN tb_company B ON A.id_company = B.id
        WHERE A.id_device =  ?";
    $device = izy::getRow($sql, array($uuid));

    $row = izy::getRow("SELECT pengumuman FROM tb_setting ");
    $pengumuman = $row['pengumuman'];

    echo json_encode(array(
        'result'=> ($device)? 'OK' : 'Perangkat ini tidak diperbolehkan untuk mengakses ke server.',
        'registered_device'=> $device['nama'],
        'serverdate'=> date("F d, Y H:i:s"),
        'pengumuman'=>$pengumuman
        ));
})->via('POST', 'GET');

$app->map('/sync', function(){
    $absensi_device = json_decode(absensi_device);
    echo json_encode(
        array(
        'tb_karyawan'=>izy::getAll("SELECT A.* FROM tb_karyawan A 
            INNER JOIN tb_company_karyawan B ON A.id = B.id_karyawan
            WHERE B.id_company = ?", array($absensi_device->id_company)),
        'tb_company'=>izy::load('tb_company', $absensi_device->id_company)->export(),
        'tb_company_divisi'=>izy::getAll('SELECT * FROM tb_company_divisi WHERE id_company=?', array($absensi_device->id_company)),
        'tb_company_jabatan'=>izy::getAll('SELECT * FROM tb_company_jabatan WHERE id_company=?', array($absensi_device->id_company)),
        'tb_company_karyawan'=>izy::getAll('SELECT * FROM tb_company_karyawan WHERE id_company=?', array($absensi_device->id_company)),
        'tb_absensi_shift'=>izy::getAll('SELECT * FROM tb_absensi_shift')
        )
    );
})->via('POST', 'GET');

$app->map('/insert-log', function() use($app){
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $karyawan = izy::findOne('tb_karyawan', 'kodekaryawan=?', array($request->params('kodekaryawan')));
    $companykaryawan = izy::findOne('tb_company_karyawan', 'id_karyawan=?', array($karyawan->id));
    
    $obj = izy::dispense('tb_absensi_log');
    $obj->id_karyawan = $companykaryawan->id_karyawan;
    $obj->id_jabatan = $companykaryawan->id_jabatan;
    $obj->id_divisi = $companykaryawan->id_divisi;
    $obj->id_company = $companykaryawan->id_company;
    $obj->id_shift = $companykaryawan->id_shift;
    $obj->log_tanggal = date('Y-m-d', strtotime($request->params('log_tanggal')));
    $obj->log_waktu = date('Y-m-d H:i:s', strtotime($request->params('log_waktu')));
    $obj->log_tipe = $request->params('log_tipe');
    $obj->is_by_device = true;
    $obj->device_info = json_encode(array(
        'uuid'=>$request->params('uuid'),
        'on'=>date('Y-m-d H:i:s')
        ));
    $obj->manual_info = json_encode(array());
    $obj->kode = $obj->id_karyawan.'_'.$obj->log_tanggal.'_'.$obj->log_tipe;
    $obj->image = process_image($request->params('image'), $obj);
    
    //-- cek ontime gak ?
    $shiftkerja = izy::load('tb_absensi_shift', $companykaryawan->id_shift);
    if($obj->log_tipe == 'checkin'){
        $logmasuk = strtotime($obj->log_waktu);
        $jadwalmasuk = strtotime($obj->log_tanggal . " ".  $shiftkerja->jam_masuk);
        $obj->is_ontime = ($logmasuk <= $jadwalmasuk)? true : false;
    }else{
        $logpulang = strtotime($obj->log_waktu);
        $jadwalpulang = strtotime($obj->log_tanggal . " ".  $shiftkerja->jam_pulang);
        $obj->is_ontime = ($logpulang >= $jadwalpulang)? true : false;
    }

    $result = "";
    izy::begin();
    try {
        izy::store($obj);
        
        izy::commit();
        $result = 'berhasil';
    } catch(Exception $e) {
        izy::rollback();
        $result = $e->getMessage();
    }
    echo $result;
})->via('POST', 'GET');

$app->map('/test', function(){
    echo basepathroot;
})->via('POST', 'GET')->name('novalidate');


$app->run();
?>