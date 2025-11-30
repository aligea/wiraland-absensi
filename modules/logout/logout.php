<?php
$app->get('/logout', function() use ($app){
	if(!$_SESSION['login_admin'] && !$_SESSION['login_status']){
		$app->redirect(baseurl);
	}
	//-- (25-11-2015) inject log_user
	$loguser = izy::dispense('tb_log_user');
	$loguser->username = $_SESSION['login_admin']['username'];
	$loguser->tanggal = date('Y-m-d G:i:s');
	$loguser->remote_info = json_encode($_SERVER);
	$loguser->status = 'logout';
	izy::store($loguser);

	unset($_COOKIE);
	unset($_SESSION['login_admin']);
	unset($_SESSION['login_status']);
	session_regenerate_id();
	echo 'please wait...';
	
	$app->redirect(baseurl.'/login');
})->name('novalidate');

?>