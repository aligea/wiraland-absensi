<?php
require basepath.'/libraries/class/classimage.php';

$app->get('/image/resize', 'ImageCtrl::resize')->name('novalidate');

class ImageCtrl {
	static function product($id){
		$app = \Slim\Slim::getInstance();
		$app->response->headers->set('Content-Type', 'image/jpg');

	    $setting = izy::getRow('SELECT * FROM tb_setting');
	    $allsettings = json_decode($setting['allsettings'], true);

	    $width = (intval($allsettings['image_product_width']) > 0)? $allsettings['image_product_width'] : 300;
	    $height = (intval($allsettings['image_product_height']) > 0)? $allsettings['image_product_height'] : 250;

	    $obj = izy::getRow('SELECT images FROM tb_products WHERE id=?', array($id));

		//$source = urldecode($_REQUEST['file']);
		$source = $obj['images'];
		$source = str_replace('[baseurlroot]', basepath, $source);
		$source = str_replace('..', basepath, $source);
		$source = str_replace(baseurlroot, basepath, $source);

		if(!is_file($source)){
			$source =  str_replace('[baseurlroot]', basepath, $allsettings['logo']);
		}

		$img = new SimpleImage;
		$img->load($source);
		$img->resize($width, $height);
		$img->output();
	}
	static function banner($id){
		$app = \Slim\Slim::getInstance();
		$app->response->headers->set('Content-Type', 'image/jpg');

	    $setting = izy::getRow('SELECT * FROM tb_setting');
	    $allsettings = json_decode($setting['allsettings'], true);

	    $width = (intval($allsettings['image_banner_width']) > 0)? $allsettings['image_banner_width'] : 500;
	    $height = (intval($allsettings['image_banner_height']) > 0)? $allsettings['image_banner_height'] : 500;

	    $obj = izy::getRow('SELECT banner FROM tb_banner WHERE id=?', array($id));

		//$source = urldecode($_REQUEST['file']);
		$source = $obj['banner'];
		$source = str_replace('[baseurlroot]', basepath, $source);
		$source = str_replace('..', basepath, $source);
		$source = str_replace(baseurlroot, basepath, $source);

		if(!is_file($source)){
			$source =  str_replace('[baseurlroot]', basepath, $allsettings['logo']);
		}

		$img = new SimpleImage;
		$img->load($source);
		$img->resize($width, $height);
		$img->output();
	}
	static function resize(){
		$app = \Slim\Slim::getInstance();
		$app->response->headers->set('Content-Type', 'image/jpg');
	   
	    $width = $_REQUEST['w'];
	    $height = $_REQUEST['h'];

		$source = urldecode($_REQUEST['file']);
		$source = str_replace('[baseurlroot]', basepath, $source);
		$source = str_replace('..', basepath, $source);
		$source = str_replace(baseurlroot, basepath, $source);

		$img = new SimpleImage;
		$img->load($source);
		$img->resize($width, $height);
		$img->output();
	}

}

?>