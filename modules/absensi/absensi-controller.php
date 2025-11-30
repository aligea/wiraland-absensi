<?php

//-- router
$app->get('/absensi', 'AbsensiCtrl::view')->name('absensi-view');
$app->post('/absensi', 'AbsensiCtrl::view')->name('absensi-view');
$app->post('/absensi/data', 'AbsensiCtrl::fetchdata')->name('absensi-view-query');

$app->post('/absensi/query-delete', 'AbsensiCtrl::deletedata')->name('absensi-delete-query');
$app->post('/absensi/query-delete-selected-items', 'AbsensiCtrl::deleteSelectedItems')->name('absensi-delete-query');
$app->post('/absensi/eksekusi', 'AbsensiCtrl::eksekusi_absensi')->name('absensi-insert-query');

$app->get('/absensi/export', 'AbsensiCtrl::exportdata')->name('absensi-view');

//-- controller
class AbsensiCtrl{
	static function eksekusi_absensi(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		/* codingan
			//-- cek hari libur di tiap shift karyawan
	        //-- cek hari libur
	        //-- cek jika data sudah ada belum ?
	        //-- ambil data shift kerja
	        //-- ambil data log absensinya
	        //-- filter karyawan blacklist dan nonaktif
	        //-- cek gmna kalo jam kerja nya berganti hari ?
	        //-- filter hari libur kerja
	        //-- tingkatkan performance, minimalkan query double

	        durasi jam kerja :
	        - start variabel diambil dari jam masuk, kalo telat ya di ambil dari jam masuk nya
	        - finish variabel dihitung dari jam pulang, jika lembur maka dihitung sampai jam lembur nya.


	        Lembur :
	        - Jika sudah melebihi 1 jam dari jadwal pulang yg dijadwalkan.
	        - jika sudah satu jam maka di hitung lembur,
	        - jika jam pulang melebih jam pulang yang di jadwalkan, tapi belum sampai 1 jam maka gak dihitung lembur.

	    */    

		//-- deklarasi variable umum
		$tglmulai = $tanggal = date('Y-m-d', strtotime($request->params('tglmulai')));
		$tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
		$id_company = $request->params('id_company');
		$dataabsensi = $datashiftkerja = array();
		$datakaryawan = izy::getAll("SELECT A.* 
			FROM tb_company_karyawan A
			INNER JOIN tb_karyawan B ON A.id_karyawan = B.id
			WHERE A.id_company='$id_company' AND B.status =1 AND B.blacklist=0");

		while ($tanggal <= $tglakhir) {
			foreach ($datakaryawan as $karyawan) {
				//-- ambil data shiftkerja
				$shiftkerja = new stdClass;
				if($datashiftkerja[$karyawan['id_shift']]){
					$shiftkerja = $datashiftkerja[$karyawan['id_shift']];
				}else{
					$shiftkerja = izy::load('tb_absensi_shift', $karyawan['id_shift']);
					$datashiftkerja[$shiftkerja->id] = $shiftkerja;
				}

				//-- filter hanya hari kerjanya saja yang di absen
				$hari_kerja = json_decode($shiftkerja->hari_kerja, true);
				$dayname = strtolower(date('l', strtotime($tanggal)));
				if(!in_array($dayname, $hari_kerja)){
					continue;
				}

				//-- ambil data checkin - checkout di tgl ini
				$log_checkin = izy::findOne('tb_absensi_log', 
					'log_tanggal=? AND log_tipe=? AND id_karyawan=? ORDER BY log_waktu ASC', 
					array($tanggal, 'checkin', $karyawan['id_karyawan']));
				$log_checkout = izy::findOne('tb_absensi_log', 
					'log_tanggal=? AND log_tipe=? AND id_karyawan=? ORDER BY log_waktu DESC', 
					array($tanggal, 'checkout', $karyawan['id_karyawan']));

				$kode = $tanggal.'_'.$karyawan['id_karyawan'];
	        	$row_absensi = izy::getRow("SELECT id FROM tb_absensi WHERE kode=?", array($kode));
		        
	        	/* 
	        	ambil variable divisi dan jabatan tidak lagi dari karyawan untuk absensi. karna pada saat gajian
				di ctak slip gajinya kemungkinan ada penggantian divisi . maka data divisi diambil dari data log checkout (kondisi ketika data ada)
				- benyamin
				**/
		        $absensi = izy::load('tb_absensi', $row_absensi['id']);
		        $absensi->kode = $kode;
		        $absensi->tanggal = $tanggal;
		        $absensi->id_karyawan = $karyawan['id_karyawan'];
		        $absensi->id_company = $karyawan['id_company'];
		        $absensi->id_divisi = ($log_checkout->id_divisi=="")? $karyawan['id_divisi'] : $log_checkout->id_divisi ;
		        $absensi->id_jabatan = ($log_checkout->id_jabatan=="")? $karyawan['id_jabatan'] : $log_checkout->id_jabatan ;
		        $absensi->id_shift = $karyawan['id_shift'];
		        	

		        $absensi->checkin = $log_checkin->log_waktu;
		        $absensi->checkout = $log_checkout->log_waktu;

		        $absensi->jam_masuk = $shiftkerja->jam_masuk;
		        $absensi->jam_pulang = $shiftkerja->jam_pulang;        
		        $absensi->spantime_masuk_awal = $shiftkerja->spantime_masuk_awal;
		        $absensi->spantime_masuk_akhir = $shiftkerja->spantime_masuk_akhir;
		        $absensi->spantime_pulang_awal = $shiftkerja->spantime_pulang_awal;
		        $absensi->spantime_pulang_akhir = $shiftkerja->spantime_pulang_akhir;
		        $absensi->shift_gantihari = $shiftkerja->shift_gantihari;

		        //-- proses status nya hadir atau tidak.
		        //-- dianggap hadir jika jam_kerja nya diatas setengah hari jam kerja
		        //-- formula = ((checkin - checkout) - durasi istirahat) >= (shiftkerja(totaljam kerja seharusnya) / 2)
		        $durasi_kerja = selisih_menit(
		        	$jam_awal = date('H:i', strtotime($absensi->checkin)), 
		        	$jam_akhir = date('H:i', strtotime($absensi->checkout)), 
		        	$ganti_hari = $absensi->shift_gantihari
		        	);
		        $min_durasi_kerja = ($shiftkerja->jumlah_jamkerja / 2) - $shiftkerja->total_istirahat;
		        $absensi->status = ($durasi_kerja > $min_durasi_kerja)? true : false;

		        //-- proses berapa durasi jam kerja karyawan di tgl ini, lalu kategori kan sebagai satu hari atau setengah hari
		        $absensi->durasi_jamkerja = $durasi_kerja - $shiftkerja->total_istirahat;
		        if($absensi->status){
		        	$absensi->durasi_harikerja = ($durasi_kerja > $min_durasi_kerja)? 1 : 0.5;
		        }else{
		        	$absensi->durasi_harikerja = 0;
		        }      

		        //-- proses perhitungan jam lembur, di sebut lembur jika pulangnya diatas spantime_pulang_akhir.
		        if($shiftkerja->is_lembur && strtotime($absensi->checkout) > strtotime(date($tanggal.' ').$absensi->spantime_pulang_akhir) ){
		        	$absensi->durasi_lembur = $absensi->durasi_jamkerja - $shiftkerja->jumlah_jamkerja;
		        	$absensi->is_lembur = 1;
		        }else{
		        	$absensi->durasi_lembur = 0;
		        	$absensi->is_lembur = 0;
		        }
		        
		        /* ga usah di pake
		        $absensi->keterangan = '';
		        $absensi->is_izin = 0;
		        $absensi->is_sakit = 0;
		        $absensi->is_cuti = 0;
		        */

		        //-- proses identifikasi absensi nya pakai manual input atau pakai device
		        $manual = $device = array();
		        if($log_checkin->is_by_device == 0 || $log_checkout->is_by_device == 0){
		        	$absensi->is_by_manual = true;
		        	$absensi->manual_info = ($log_checkout->is_by_device == 0)? $log_checkout->manual_info : $log_checkin->manual_info;
		        	$absensi->device_info = json_encode(array());
		        }else{
		        	$absensi->is_by_manual = true;
		        	$absensi->manual_info = json_encode(array());
		        	$absensi->device_info = $log_checkout->device_info;
		        }

		        $absensi->image_checkin = $log_checkin->image;
		        $absensi->image_checkout = $log_checkout->image;
		        $absensi->checkin_info = json_encode($log_checkin);
		        $absensi->checkout_info = json_encode($log_checkout);
		        $absensi->keterangan = '';

		        //-- penyesuaian perhitungan (biar nimpa bug kesalahan diatas) 2016-03-08
		        $absensi->durasi_jamkerja = self::hitung_durasi_kerja($absensi);
		        $absensi->durasi_lembur = self::hitung_durasi_lembur($absensi);
		        $absensi->is_lembur = ($absensi->durasi_lembur > 0)? true : false;

		        //-- penyesuaian jika data rusak (gak ada checkin atau checkout)
		        $datarusak = false;
		        if($absensi->checkin && !$absensi->checkout){
		        	$datarusak = true;
		        }
		        if(!$absensi->checkin && $absensi->checkout){
		        	$datarusak = true;
		        }

		        if($datarusak){
		        	$keterangan = (!$absensi->checkin)? 'checkin':'checkout';
		        	$absensi->is_lembur = 0;
		        	$absensi->keterangan = "Tidak $keterangan ";
		        	$absensi->durasi_lembur = 0;
		        	$absensi->durasi_harikerja = 0;
		        	$absensi->durasi_jamkerja = 0;
		        	$absensi->status = 0;
		        }


		        $absensi->execute_info = json_encode(
		        	array(
		        		'by'=>$_SESSION['login_admin']['username'], 
		        		'on'=>date('Y-m-d H:i:s')
		        		)
		        	
		        	);

		        $dataabsensi[] = $absensi;
			}
	        
	        $tanggal = date('Y-m-d', strtotime($tanggal . " +1 day"));
	    }


		$result = "";
		izy::begin();
		try {
			foreach ($dataabsensi as $absensi) {
				izy::store($absensi);
			}
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function hitung_durasi_kerja($absensi){
		#-- Anggapan durasi waktu istirahat di tiadakan :(
		# max lembur sampai jam 22.00

		//-- deklarasi variabel
		$jam_checkin = $absensi->checkin;
		$jam_checkout = $absensi->checkout;
		$shift_masuk = date('Y-m-d H:i:s', strtotime($absensi->tanggal . ' ' . $absensi->jam_masuk));
		$shift_pulang = date('Y-m-d H:i:s', strtotime($absensi->tanggal . ' ' . $absensi->jam_pulang));
		$total_waktu_istirahat = 60;//-- satuan menit
		$min_durasi_overtime = 3600;//-- minimal durasi over time baru bisa di katakan lembur
		$max_lembur = date('Y-m-d H:i:s', strtotime($absensi->tanggal . ' 22:00'));
		
		if(!$absensi->jam_masuk || !$absensi->jam_pulang){
			return 0;
		}

		//-- proses perhitungan :
		$jam_awal = $shift_masuk;
		if(strtotime($jam_checkin) > strtotime($shift_masuk)){
			$jam_awal = $jam_checkin;
		}else{
			$jam_awal = $shift_masuk;
		}

		$jam_akhir = $jam_checkout;
		if(strtotime($jam_checkout) > strtotime($shift_pulang) && 
			strtotime($jam_checkout) < (strtotime($shift_pulang) + $min_durasi_overtime) ){
			$jam_akhir = $shift_pulang;
		}
		if(strtotime($jam_checkout) > strtotime($max_lembur)){
			$jam_akhir = $max_lembur;
		}

		$durasi_jam_kerja = selisih_menit(
			date('H:i', strtotime($jam_awal)), 
			date('H:i', strtotime($jam_akhir)), 
			$absensi->shift_gantihari
		);


		return $durasi_jam_kerja;
	}

	static function hitung_durasi_lembur($absensi){
		#-- Anggapan durasi waktu istirahat di tiadakan :(
		# max lembur sampai jam 22.00

		//-- deklarasi variabel
		$jam_checkin = $absensi->checkin;
		$jam_checkout = $absensi->checkout;
		$shift_masuk = date('Y-m-d H:i:s', strtotime($absensi->tanggal . ' ' . $absensi->jam_masuk));
		$shift_pulang = date('Y-m-d H:i:s', strtotime($absensi->tanggal . ' ' . $absensi->jam_pulang));
		$total_waktu_istirahat = 60;//-- satuan menit
		$min_durasi_overtime = 3600;//-- minimal durasi over time baru bisa di katakan lembur
		$max_lembur = date('Y-m-d H:i:s', strtotime($absensi->tanggal . ' 22:00'));
		$durasi_lembur = 0;

		if(!$absensi->jam_masuk || !$absensi->jam_pulang){
			return 0;
		}

		//-- cek apakah di kategorikan lembur ?
		$durasi_lama_waktu_kerja_sehari = selisih_menit(
			date('H:i', strtotime($absensi->jam_masuk)), 
			date('H:i', strtotime($absensi->jam_pulang)),
			$ganti_hari = $absensi->shift_gantihari
		);
		$durasi_jam_kerja = self::hitung_durasi_kerja($absensi);
		if( $durasi_jam_kerja > $durasi_lama_waktu_kerja_sehari && 
			strtotime($jam_checkout) > (strtotime($shift_pulang) + $min_durasi_overtime) ){
			$is_lembur = true;
			$durasi_lembur = $durasi_jam_kerja - $durasi_lama_waktu_kerja_sehari;
		}

		return $durasi_lembur;
	}

	static function fetchdata(){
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

		//-- filter company
		$id_company = $request->params('id_company');
		$filter_company = ($id_company == "")? "" : " AND A.id_company = '$id_company' ";

		//-- filter log_tipe
		$log_tipe = $request->params('log_tipe');
		$filter_log_tipe = ($log_tipe == "")? "" : " AND A.log_tipe = '$log_tipe' ";

		//-- filter kehadiran
		$durasi_harikerja = $request->params('durasi_harikerja');
		$filter_durasikerja = ($durasi_harikerja == "")? "" : " AND A.durasi_harikerja = '$durasi_harikerja' ";
		if($durasi_harikerja == 'rusak'){
			$filter_durasikerja = " AND A.keterangan != '' ";
		}

		$db = mysqliConnection();
		$sql = "SELECT A.id, A.tanggal, A.checkin, A.checkout, A.status, A.durasi_jamkerja, 
		A.jam_masuk, A.jam_pulang, A.durasi_harikerja, A.durasi_lembur, A.keterangan,
		B.nama as namakaryawan, B.kodekaryawan
		FROM tb_absensi A 
		LEFT JOIN tb_karyawan B ON A.id_karyawan = B.id
		LEFT JOIN tb_company C ON A.id_company = C.id
		WHERE A.id IS NOT NULL $filter_query $filter_tanggal $filter_company $filter_log_tipe $filter_durasikerja
		ORDER BY A.tanggal DESC, B.nama ASC
		";
		$rs = $db->query($sql) or die($db->error);

		$jumlahdata = $rs->num_rows;
		$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

		$databody = izy::getAll($sql.$limit_query);
		$datasetting["jumlahdata"] = $jumlahdata;
		$datasetting["jumlahhalaman"] = $jumlahhalaman;

		//-- penyesuaian 
		foreach ($databody as $key => $value) {
			$databody[$key]['tanggal'] = date('d-m-Y', strtotime($value['tanggal']));
			$databody[$key]['checkin'] = ($value['checkin'])? date('H:i', strtotime($value['checkin'])) : '-';
			$databody[$key]['checkout'] = ($value['checkout'])? date('H:i', strtotime($value['checkout'])) : '-';
			$databody[$key]['jam_pulang'] = date('H:i', strtotime($value['jam_pulang']));
			$databody[$key]['jam_masuk'] = date('H:i', strtotime($value['jam_masuk']));
			$databody[$key]['tanggal'] = date('d-m-Y', strtotime($value['tanggal']));
			$databody[$key]['hari'] = namahari_indo(date('Y-m-d', strtotime($value['tanggal'])));
			if($databody[$key]['durasi_lembur'] > 0){
				$databody[$key]['durasi_lembur2'] = pembilang_waktu_jam_menit($databody[$key]['durasi_lembur']);
			}else{
				$databody[$key]['durasi_lembur2'] = '-';
			}
			
		}

		$result = array();
		$result['datahead'] = array();
		$result['databody'] = $databody;
		$result['datasetting'] = $datasetting;
		echo json_encode($result);
	}
	
	static function view($method = 'get'){
		require_once basepath.'/libraries/smarty/Smarty.class.php';
		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		$method = strtolower($request->getMethod());

		$smarty = newSmarty();
		$filter_autorisasi = query_autorisasi();
		$smarty->assign('datacompany', izy::getAll("SELECT * 
			FROM tb_company WHERE kode IS NOT NULL $filter_autorisasi ORDER BY kode ASC, nama ASC"));

		if($method == 'get'){
			$smarty->assign('content', basepath.'/modules/absensi/view-absensi.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}else{
			$smarty->display(basepath.'/modules/absensi/view-absensi.tpl');
		}	
	}

	static function deletedata(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$dataid = $request->params('id');
		
		$result = "";
		izy::begin();
		try {
			//-- move to trash sebelum hapus
			moveto_trash('tb_absensi', 'delete', izy::load('tb_absensi', $dataid));

			izy::exec('delete from tb_absensi where id=?', array($dataid));	
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function deleteSelectedItems(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		izy::begin();
		try {
			$dataid = $request->params('dataid');
			foreach ($dataid as $key => $value) {
				//-- move to trash sebelum hapus
				moveto_trash('tb_absensi', 'delete', izy::load('tb_absensi', $value));

				izy::exec('delete from tb_absensi where id=?', array($value));
			}
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function exportdata(){
		require_once basepath.'/libraries/class/export-xls.class.php';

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

		//-- filter company
		$id_company = $request->params('id_company');
		$filter_company = ($id_company == "")? "" : " AND A.id_company = '$id_company' ";

		//-- filter log_tipe
		$log_tipe = $request->params('log_tipe');
		$filter_log_tipe = ($log_tipe == "")? "" : " AND A.log_tipe = '$log_tipe' ";

		//-- filter kehadiran
		$durasi_harikerja = $request->params('durasi_harikerja');
		$filter_durasikerja = ($durasi_harikerja == "")? "" : " AND A.durasi_harikerja = '$durasi_harikerja' ";
		if($durasi_harikerja == 'rusak'){
			$filter_durasikerja = " AND A.keterangan != '' ";
		}

	    //-- konfigurasikan header 

	    //-- konfigurasikan thead tabel data 
	    $kolom = array(
	    	'Hari', 
	    	'Tanggal', 
	    	'Jam Kerja', 
	    	'Karyawan', 
	    	'Masuk', 
	    	'Pulang', 
	    	'Lembur',
	    	'Status'
	    	);

		$db = mysqliConnection();
	    //-- isi tbody tabel data
		$sql = "SELECT A.id, A.tanggal, A.checkin, A.checkout, A.status, A.durasi_jamkerja, A.jam_masuk, A.jam_pulang, A.durasi_harikerja, A.durasi_lembur,
				B.nama as namakaryawan, B.kodekaryawan
				FROM tb_absensi A 
				LEFT JOIN tb_karyawan B ON A.id_karyawan = B.id
				LEFT JOIN tb_company C ON A.id_company = C.id
				WHERE A.id IS NOT NULL $filter_query $filter_tanggal $filter_company $filter_log_tipe $filter_durasikerja
				ORDER BY A.tanggal DESC, B.nama ASC";

		$rs = $db->query($sql) or die($db->error);

	   
		$filename = $_REQUEST['namafile'];
		$filename = ($filename == "") ? "export.xls" : $filename.'.xls';
		$xls = new ExportXLS($filename);

		//-- head
		$xls -> addHeader($kolom);

		//-- body/data
		$data_all = izy::getAll($sql);
		$i = $j = 0;
		foreach ($data_all as $key => $value ) {

			$data[$key]['hari'] = namahari_indo(date('Y-m-d', strtotime($value['tanggal'])));
			$data[$key]['tanggal'] = date('d-m-Y', strtotime($value['tanggal']));
			$data[$key]['masuk_pulang'] = $value['jam_masuk'].' - '.$value['jam_pulang'];
			$data[$key]['karyawan'] = $value['kodekaryawan'].' - '.$value['namakaryawan'];
			$data[$key]['checkin'] = ($value['checkin'] == "") ? "-" : $value['checkin'];
			$data[$key]['checkout'] = ($value['checkout'] == "") ? "-" : $value['checkout'];

			$durasi_lembur = '';
			if ($value['durasi_lembur'] > 0) {
				$durasi_lembur = $value['durasi_lembur'];
			}else{
				$durasi_lembur = '-';
			}
			
			$status_hadir = 'Hadir';
			if ($value['durasi_harikerja'] == 0.5) {
				$statusHadir = '1/2 hari';
			}else{
				$statusHadir = '-';
			}

			$data[$key]['durasi_lembur'] = $durasi_lembur;
			$data[$key]['status_hadir'] = $statusHadir;

			$xls-> addRow($data[$key]);
		}

		$db = $rs = null;

	    //-- output file
	    $xls -> sendFile();
	}

}

?>