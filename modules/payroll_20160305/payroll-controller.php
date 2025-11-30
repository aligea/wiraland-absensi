<?php
//-- router
$app->map('/payroll', 'PayrollCtrl::view')->via('POST', 'GET')->name('payroll-view');
$app->map('/payroll/detail/:id', 'PayrollCtrl::viewdetail')->via('POST', 'GET')->name('payroll-view');
$app->map('/payroll/add', 'PayrollCtrl::add')->via('POST', 'GET')->name('payroll-insert');
$app->post('/payroll/data', 'PayrollCtrl::fetchdata')->name('payroll-view-query');
$app->post('/payroll/generate-kode', 'PayrollCtrl::generateCode')->name('payroll-insert');
$app->post('/payroll/step2', 'PayrollCtrl::step2')->name('payroll-insert');
$app->post('/payroll/step3', 'PayrollCtrl::step3')->name('payroll-insert');
$app->post('/payroll/submit', 'PayrollCtrl::insert_to_db')->name('payroll-insert');
$app->post('/payroll/query-delete', 'PayrollCtrl::deletedata')->name('payroll-delete');
$app->post('/payroll/query-delete-selected-items', 'PayrollCtrl::deleteSelectedItems')->name('payroll-delete');

$app->map('/payroll/print/rekap/:id', 'PayrollCtrl::printrekap')->via('POST', 'GET')->name('payroll-view');
$app->map('/payroll/print/slipgaji/:id', 'PayrollCtrl::printslipgaji')->via('POST', 'GET')->name('payroll-view');

$app->get('/payroll/export', 'PayrollCtrl::exportdata')->name('payroll-view');

//-- controller
class PayrollCtrl{
	static function step2(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		
		$id_company = $request->params('id_company');
		$tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
		$tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));

		$sql = "SELECT DISTINCT A.id_jabatan, A.id_divisi, A.id_company, 
		B.nama as nama_company, C.nama as nama_divisi, D.nama as nama_jabatan,
		(
			SELECT COUNT(DISTINCT(z.id_karyawan)) 
			FROM tb_absensi z
			WHERE z.id_company = A.id_company AND z.id_divisi = A.id_divisi AND z.id_jabatan = A.id_jabatan  AND z.tanggal >= '$tglmulai' AND z.tanggal <= '$tglakhir'
		) as total_karyawan
			
		FROM tb_absensi A 
		LEFT JOIN tb_company B ON A.id_company = B.id
		LEFT JOIN tb_company_divisi C ON A.id_divisi = C.id
		LEFT JOIN tb_company_jabatan D ON A.id_jabatan = D.id
		WHERE A.id_company = '$id_company' AND A.tanggal >= '$tglmulai' AND A.tanggal <= '$tglakhir'
		ORDER BY B.id ASC, C.nama ASC, D.nama ASC";

		$data = izy::getAll($sql);
		echo json_encode($data);
	}

	static function step3(){
		$datagajikaryawan = self::proses_penggajian();
		echo json_encode($datagajikaryawan);
	}
	
	static function proses_penggajian(){
		//-- simulasikan gaji karyawan
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$params = new stdClass;
		$params->id_company = $request->params('id_company');
		$params->tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
		$params->tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
		$params->upahkerja = $request->params('upahkerja');
		$params->upahlembur = $request->params('upahlembur');

		$datakaryawan = self::fetch_karyawan($params);
		foreach ($datakaryawan as $key => $value) {
			$karyawan = (object)$value;

			//-- karna gaji di ubah perkaryawan bukan per jabatan lagi. (2016-02-25)-ali
			$params->upahkerja = $karyawan->upah_perhari;
			$params->upahlembur = $karyawan->upah_lemburperjam;



			$penggajian = self::hitung_gaji($params, $karyawan);
			$detail = self::detailgaji($params, $karyawan);
			$datakaryawan[$key]['detail'] = $detail;
			$datakaryawan[$key] = array_merge($datakaryawan[$key], $penggajian);
		}

		return $datakaryawan;
	}
	
	static function fetch_karyawan($params){
		$sql = "SELECT DISTINCT A.id_jabatan, A.id_divisi, A.id_company, 
		B.nama as nama_company, C.nama as nama_divisi, D.nama as nama_jabatan,
		A.id_karyawan, 
		E.nama as nama_karyawan, E.images as poto_karyawan, E.kodekaryawan, E.upah_lemburperjam, E.upah_perhari,
		G.namashift, G.jam_masuk, G.jam_pulang 
		FROM tb_absensi A 
		LEFT JOIN tb_company B ON A.id_company = B.id
		LEFT JOIN tb_company_divisi C ON A.id_divisi = C.id
		LEFT JOIN tb_company_jabatan D ON A.id_jabatan = D.id
		LEFT JOIN tb_karyawan E ON A.id_karyawan = E.id
		LEFT JOIN tb_company_karyawan F ON A.id_karyawan = F.id_karyawan
		LEFT JOIN tb_absensi_shift G ON F.id_shift = G.id
		WHERE A.id_company = ? AND A.tanggal >= ? AND A.tanggal <= ?
		ORDER BY C.nama ASC, E.nama ASC
		";

		return izy::getAll($sql, array($params->id_company, $params->tglmulai, $params->tglakhir));
	}

	static function detailgaji($params, $karyawan){
		$sql = "SELECT A.* 
		FROM tb_absensi A 
		WHERE A.id_karyawan = ? AND A.tanggal >= ? AND A.tanggal <= ?
		ORDER BY tanggal ASC
		";	
		$data_absensi = izy::getAll($sql, array($karyawan->id_karyawan, $params->tglmulai, $params->tglakhir));
				
		//-- karna gaji di ubah perkaryawan bukan per jabatan lagi. (2016-02-25)-ali
		$infogaji = array();
		$infogaji['ukph'] = $params->upahkerja;
		$infogaji['ulpj'] = $params->upahlembur;

		$detailgaji = array();
		$totaljumlah = 0;
		$keterangan = "";

		foreach ($data_absensi as $key => $value) {
			$absensi = (object)$data_absensi[$key];
			$gajiharian = 0;

			$detailgaji[$key]['hari'] = namahari_indo($absensi->tanggal);
			$detailgaji[$key]['tanggal'] = $absensi->tanggal;


			if($absensi->status == 0){
				//-- gak hadir 
				$detailgaji[$key]['masuk'] = '-';
				$detailgaji[$key]['pulang'] = "-";
				$detailgaji[$key]['gaji_harian'] = 0;
				$detailgaji[$key]['durasi_lembur'] = 0;
				$detailgaji[$key]['upah_lembur'] = $infogaji['ulpj'] * (int)$absensi->durasi_lembur / 60;
				$detailgaji[$key]['status'] = "Tidak Hadir";
				$detailgaji[$key]['keterangan'] = "-";
				$detailgaji[$key]['jumlahdata'] = 0;
				continue;
			}

			if((int)$absensi->durasi_harikerja == 1){
				$gajiharian = $infogaji['ukph'];
			}else{
				$durasi_shiftkerja_perhari = selisih_menit(
		        	$jam_awal = date('H:i', strtotime($absensi->jam_masuk)), 
		        	$jam_akhir = date('H:i', strtotime($absensi->jam_pulang)), 
		        	$ganti_hari = $absensi->shift_gantihari
		        );
				$upahpermenit = $infogaji['ukph'] / $durasi_shiftkerja_perhari;
				$durasikerja = selisih_menit(
		        	$jam_awal = date('H:i', strtotime($absensi->jam_masuk)), 
		        	$jam_akhir = date('H:i', strtotime($absensi->checkout)), 
		        	$ganti_hari = $absensi->shift_gantihari
		        );

		        $gajiharian = $durasikerja * $upahpermenit;
			}

			$is_ontime = selisih_menit(
	        	$jam_awal = date('H:i', strtotime($absensi->jam_masuk)), 
	        	$jam_akhir = date('H:i', strtotime($absensi->checkin)), 
	        	$ganti_hari = $absensi->shift_gantihari
	        );

			if($is_ontime <= 0) $keterangan = "On time";
			if((int)$absensi->durasi_lembur >= 1) $keterangan = "Lembur";
			if((int)$absensi->durasi_harikerja != 1) $keterangan = "Pulang lebih awal";

			
			$detailgaji[$key]['masuk'] = date('H:i', strtotime($absensi->checkin));
			$detailgaji[$key]['pulang'] = date('H:i', strtotime($absensi->checkout));
			$detailgaji[$key]['gaji_harian'] = $gajiharian;
			$detailgaji[$key]['durasi_lembur'] = ($absensi->durasi_lembur>=1) ? pembilang_waktu_jam_menit($absensi->durasi_lembur) : 0;
			$detailgaji[$key]['upah_lembur'] = $infogaji['ulpj'] * (int)$absensi->durasi_lembur / 60;
			$detailgaji[$key]['status'] = ($absensi->status == 0) ? "Tidak Hadir" : "Hadir";
			$detailgaji[$key]['keterangan'] = $keterangan;
			$detailgaji[$key]['jumlahdata'] = $gajiharian + $detailgaji[$key]['upah_lembur'];

			$totaljumlah += $detailgaji[$key]['jumlahdata'];
		}
		
		$infodetailgaji['info'] = $detailgaji;
		$infodetailgaji['total'] = pembulatan1000($totaljumlah);

		return $infodetailgaji;
	}

	static function hitung_gaji($params, $karyawan){
		$sql = "SELECT A.* 
		FROM tb_absensi A 
		WHERE A.id_karyawan = ? AND A.tanggal >= ? AND A.tanggal <= ?
		ORDER BY tanggal ASC
		";	
		$data_absensi = izy::getAll($sql, array($karyawan->id_karyawan, $params->tglmulai, $params->tglakhir));
		
		//-- karna gaji di ubah perkaryawan bukan per jabatan lagi. (2016-02-25)-ali
		$infogaji = array();
		$infogaji['ukph'] = $params->upahkerja;
		$infogaji['ulpj'] = $params->upahlembur;

		$tdk = $tdl = $tgth = 0;

		$total_gajiharian = 0;
		foreach ($data_absensi as $key => $value) {
			$absensi = (object)$data_absensi[$key];
			$gajiharian = 0;

			$tdk += $absensi->durasi_harikerja;
			$tdl += $absensi->durasi_lembur;

			if($absensi->status == 0){
				//-- gak hadir 
				continue;
			}

			if((int)$absensi->durasi_harikerja == 1){
				$gajiharian = $infogaji['ukph'];
			}else{
				$durasi_shiftkerja_perhari = selisih_menit(
		        	$jam_awal = date('H:i', strtotime($absensi->jam_masuk)), 
		        	$jam_akhir = date('H:i', strtotime($absensi->jam_pulang)), 
		        	$ganti_hari = $absensi->shift_gantihari
		        );
				$upahpermenit = $infogaji['ukph'] / $durasi_shiftkerja_perhari;
				$durasikerja = selisih_menit(
		        	$jam_awal = date('H:i', strtotime($absensi->jam_masuk)), 
		        	$jam_akhir = date('H:i', strtotime($absensi->checkout)), 
		        	$ganti_hari = $absensi->shift_gantihari
		        );

		        $gajiharian = $durasikerja * $upahpermenit;
			}

			$total_gajiharian += $gajiharian;
		}
		
		$infogaji['tdk'] = $tdk;
		$infogaji['tdl_value'] = $tdl;
		$infogaji['tdl'] = pembilang_waktu_jam_menit($tdl); 
		$infogaji['tul'] = $infogaji['ulpj'] * $infogaji['tdl'] / 60;
		$infogaji['tgh'] = $total_gajiharian;
		$infogaji['tgth'] = pembulatan1000($infogaji['tul'] + $infogaji['tgh']);

		return $infogaji;
	}

	static function insert_to_db(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$datagajikaryawan = self::proses_penggajian();
		$data_penggajian_detail = array();

		$penggajian = izy::dispense('tb_transaksi_penggajian');
		$penggajian->id_company = $request->params('id_company');
		$penggajian->kode = $request->params('kode');
		$penggajian->tanggal = date('Y-m-d', strtotime($request->params('tanggal')));
		$penggajian->range_tanggal_mulai = date('Y-m-d', strtotime($request->params('tglmulai')));
		$penggajian->range_tanggal_akhir = date('Y-m-d', strtotime($request->params('tglakhir')));
		$penggajian->total = 0;
		$penggajian->jlhkaryawan = 0;
		$penggajian->keterangan = $request->params('keterangan');

		$counter = 1;
		foreach ($datagajikaryawan as $key => $value) {
			$gajikaryawan = (object)$value;
			$detail = izy::dispense('tb_transaksi_penggajian_detail');
			$detail->tanggal = $penggajian->tanggal;
			$detail->id_penggajian = $penggajian->id;
			$detail->kode = $penggajian->kode;
			$detail->kode_alias = $penggajian->kode.'/'.$counter;
			$detail->id_company = $gajikaryawan->id_company;
			$detail->id_divisi = $gajikaryawan->id_divisi;
			$detail->id_jabatan = $gajikaryawan->id_jabatan;
			$detail->id_karyawan = $gajikaryawan->id_karyawan;
			$detail->ukph = $gajikaryawan->ukph;
			$detail->ulpj = $gajikaryawan->ulpj;
			$detail->tdk = $gajikaryawan->tdk;
			$detail->tdl = $gajikaryawan->tdl_value;
			$detail->tul = $gajikaryawan->tul;
			$detail->tgh = $gajikaryawan->tgh;
			$detail->tgth = $gajikaryawan->tgth;
			$detail->info = json_encode(
				self::get_info_penggajian(
					$detail->id_karyawan, 
					$penggajian->range_tanggal_mulai, 
					$penggajian->range_tanggal_akhir
					)
				);

			$penggajian->total += $detail->tgth;
			$penggajian->jlhkaryawan += 1;
			$data_penggajian_detail[] = $detail;
			$counter++;
		}



		izy::begin();
		try {
			$id_penggajian = izy::store($penggajian);
			foreach ($data_penggajian_detail as $detail) {
				$detail->id_penggajian = $id_penggajian;
				izy::store($detail);
			}
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function get_info_penggajian($id_karyawan, $tglmulai, $tglakhir){
		$sql = "SELECT A.* 
		FROM tb_absensi A 
		WHERE A.id_karyawan = ? AND A.tanggal >= ? AND A.tanggal <= ?
		ORDER BY tanggal ASC
		";	
		return izy::getAll($sql, array($id_karyawan, $tglmulai, $tglakhir));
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


		$db = mysqliConnection();
		$sql = "SELECT A.*, B.nama as nama_company
		FROM tb_transaksi_penggajian A 
		LEFT JOIN tb_company B ON A.id_company = B.id
		WHERE A.id IS NOT NULL $filter_query $filter_tanggal $filter_company
		ORDER BY A.tanggal DESC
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

	static function view(){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		$method = strtolower($request->getMethod());

		$smarty = newSmarty();
		$filter_autorisasi = query_autorisasi();
		$smarty->assign('datacompany', izy::getAll("SELECT * 
			FROM tb_company WHERE kode IS NOT NULL $filter_autorisasi ORDER BY kode ASC, nama ASC"));

		if($method == 'get'){
			$smarty->assign('content', basepath.'/modules/payroll/view-payroll.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}else{
			$smarty->display(basepath.'/modules/payroll/view-payroll.tpl');
		}	
	}

	static function viewdetail($id){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		$method = strtolower($request->getMethod());

		$smarty = newSmarty();

		$data = array();
		$data['header'] = izy::getRow("SELECT A.* , B.nama as nama_company
			FROM tb_transaksi_penggajian A 
			INNER JOIN tb_company B ON A.id_company = B.id
			WHERE A.id=?", array($id));

		$data['detail'] = izy::getAll("SELECT A.*, B.nama as nama_divisi, C.nama as nama_jabatan, D.nama as nama_karyawan
			FROM tb_transaksi_penggajian_detail A
			LEFT JOIN tb_company_divisi B ON A.id_divisi = B.id
			LEFT JOIN tb_company_jabatan C ON A.id_jabatan = C.id
			LEFT JOIN tb_karyawan D ON A.id_karyawan = D.id
			WHERE A.id_penggajian =?
			ORDER BY A.id_company ASC, A.id_divisi ASC", array($data['header']['id']));


		$smarty->assign('data', $data);
		$smarty->display(basepath.'/modules/payroll/detail-payroll.tpl');
	}

	static function add(){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		$method = strtolower($request->getMethod());

		$smarty = newSmarty();
		$filter_autorisasi = query_autorisasi();
		$smarty->assign('datacompany', izy::getAll("SELECT * 
			FROM tb_company WHERE kode IS NOT NULL $filter_autorisasi ORDER BY kode ASC, nama ASC"));

		if($method == 'get'){
			$smarty->assign('content', basepath.'/modules/payroll/add-payroll.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}else{
			$smarty->display(basepath.'/modules/payroll/add-payroll.tpl');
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
			moveto_trash('tb_transaksi_penggajian', 'delete', izy::load('tb_transaksi_penggajian', $dataid));
			$datadetail = izy::find('tb_transaksi_penggajian_detail', 'id_penggajian=?', array($dataid));
			foreach ($datadetail as $detail) {
				moveto_trash('tb_transaksi_penggajian', 'delete', $detail);
			}

			izy::exec('delete from tb_transaksi_penggajian where id=?', array($dataid));	
			izy::exec('delete from tb_transaksi_penggajian_detail where id_penggajian=?', array($dataid));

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
				moveto_trash('tb_transaksi_penggajian', 'delete', izy::load('tb_transaksi_penggajian', $value));
				$datadetail = izy::find('tb_transaksi_penggajian_detail', 'id_penggajian=?', array($value));
				foreach ($datadetail as $detail) {
					moveto_trash('tb_transaksi_penggajian', 'delete', $detail);
				}

				izy::exec('delete from tb_transaksi_penggajian where id=?', array($value));	
				izy::exec('delete from tb_transaksi_penggajian_detail where id_penggajian=?', array($value));
			}
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function generateCode(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		if($_REQUEST['tanggal'] =="" || (int)strtotime($request->params('tanggal')) == 0){
			die();
		}

		$row_company = izy::getRow("SELECT kode 
			FROM tb_company 
			WHERE id=?", array($request->params('id_company')));

		$kodeproyek = $row_company['kode'];
		$bulan = date('m', strtotime($request->params('tanggal')));
		$tahun = date('Y', strtotime($request->params('tanggal')));

		$row_penggajian = izy::getRow("SELECT CONVERT(SUBSTRING_INDEX(kode,'/',-1),UNSIGNED INTEGER) as last_counter 
			FROM tb_transaksi_penggajian
			WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ? AND id_company = ?
			ORDER BY last_counter DESC
			LIMIT 1", array($tahun, $bulan, $request->params('id_company')));

		//$format = 'P.AMB/16/01/01';

		$kode = sprintf("P.%s/%02d/%s/%02d", $kodeproyek, date('y', strtotime($request->params('tanggal'))), $bulan, (int)$row_penggajian['last_counter'] + 1);
		echo $kode;
	}
	static function printrekap($id){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		$method = strtolower($request->getMethod());

		$smarty = newSmarty();

		$data = array();
		$data['header'] = izy::getRow("SELECT A.* , B.nama as nama_company
			FROM tb_transaksi_penggajian A 
			INNER JOIN tb_company B ON A.id_company = B.id
			WHERE A.id=?", array($id));

		$data['detail'] = izy::getAll("SELECT A.*, B.nama as nama_divisi, B.id as id_divisi, C.nama as nama_jabatan, D.nama as nama_karyawan
			FROM tb_transaksi_penggajian_detail A
			LEFT JOIN tb_company_divisi B ON A.id_divisi = B.id
			LEFT JOIN tb_company_jabatan C ON A.id_jabatan = C.id
			LEFT JOIN tb_karyawan D ON A.id_karyawan = D.id
			WHERE A.id_penggajian =?
			ORDER BY A.id_company ASC, A.id_divisi ASC", array($data['header']['id']));

		$data['summary'] = array();
		foreach ($data['detail'] as $key => $value) {
			$detail = (object)$value;
			$data['summary'][$detail->id_divisi]['nama_divisi'] = $detail->nama_divisi;
			$data['summary'][$detail->id_divisi]['jlhkaryawan'] += 1;
			$data['summary'][$detail->id_divisi]['total'] += $detail->tgth;
		}



		$smarty->assign('data', $data);
		$smarty->display(basepath.'/modules/payroll/rekap-slip-gaji.tpl');
	}
	static function printslipgaji($id){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		$method = strtolower($request->getMethod());

		$smarty = newSmarty();

		$data = array();
		$data['header'] = izy::getRow("SELECT A.* , B.nama as nama_company
			FROM tb_transaksi_penggajian A 
			INNER JOIN tb_company B ON A.id_company = B.id
			WHERE A.id=?", array($id));

		$data['detail'] = izy::getAll("SELECT A.*, B.nama as nama_divisi, B.id as id_divisi, C.nama as nama_jabatan, 
			D.nama as nama_karyawan, D.kodekaryawan, D.images
			FROM tb_transaksi_penggajian_detail A
			LEFT JOIN tb_company_divisi B ON A.id_divisi = B.id
			LEFT JOIN tb_company_jabatan C ON A.id_jabatan = C.id
			LEFT JOIN tb_karyawan D ON A.id_karyawan = D.id
			WHERE A.id_penggajian =?
			ORDER BY A.id_company ASC, A.id_divisi ASC", array($data['header']['id']));

		$data['summary'] = array();
		$upahlembur = $upahkerja = array();
		foreach ($data['detail'] as $key => $value) {
			$detail = (object)$value;
			$data['summary'][$detail->id_divisi]['nama_divisi'] = $detail->nama_divisi;
			$data['summary'][$detail->id_divisi]['jlhkaryawan'] += 1;
			$data['summary'][$detail->id_divisi]['total'] += $detail->tgth;

			$params = new StdClass;
			$karyawan = $detail;

			/*$karyawan->id_karyawan;
			$karyawan->id_divisi;
			$karyawan->id_jabatan;*/

			//-- karna gaji di ubah perkaryawan bukan per jabatan lagi. (2016-02-25)-ali
			
			$params->tglmulai = $data['header']['range_tanggal_mulai'];
			$params->tglakhir = $data['header']['range_tanggal_akhir'];
			$params->upahkerja = $detail->ukph;
			$params->upahlembur = $detail->ulpj;

			$data['detail'][$key]['detailgaji'] = self::detailgaji($params, $karyawan);
		}


		$smarty->assign('data', $data);
		$smarty->display(basepath.'/modules/payroll/slip-gaji-karyawan.tpl');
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

	    //-- konfigurasikan thead tabel data 
	    $kolom = array(
	    	'Tanggal', 
	    	'Perusahaan', 
	    	'Kode Ref.', 
	    	'Jumlah Karyawan', 
	    	'Total Penggajian'
	    	);

		$db = mysqliConnection();
	    //-- isi tbody tabel data
		$sql = "SELECT A.*, B.nama as nama_company
				FROM tb_transaksi_penggajian A 
				LEFT JOIN tb_company B ON A.id_company = B.id
				WHERE A.id IS NOT NULL $filter_query $filter_tanggal $filter_company
				ORDER BY A.tanggal DESC";

		$rs = $db->query($sql) or die($db->error);

	   
		$filename = $_REQUEST['namafile'];
		$filename = ($filename == "") ? "export.xls" : $filename.'.xls';
		$xls = new ExportXLS($filename);

		//-- head
		$xls -> addHeader($kolom);

		//-- body/data
		$data_all = izy::getAll($sql);
		$data = array();
		$i = $j = 0;
		foreach ($data_all as $key => $value ) {
			$data[$key]['tanggal'] = $value['tanggal'];
			$data[$key]['nama_company'] = $value['nama_company'];
			$data[$key]['kode'] = $value['kode'];
			$data[$key]['jlhkaryawan'] = $value['jlhkaryawan'];
			$data[$key]['total'] = $value['total'];

			$xls-> addRow($data[$key]);
		}

		$db = $rs = null;

	    //-- output file
	    $xls -> sendFile();
	}
}
?>