<?php

//-- router
$app->get('/print/slip-gaji-karyawan', 'PrintCtrl::slipgaji')->name('novalidate');
$app->get('/print/rekap-slip-gaji', 'PrintCtrl::rekapslipgaji')->name('novalidate');
$app->get('/print/lappenggajian', 'PrintCtrl::lappenggajian')->name('novalidate');

//-- controller
class PrintCtrl{
    static function slipgaji(){
        require_once basepath . '/libraries/smarty/Smarty.class.php';

        $smarty = newSmarty();
        $smarty->display(basepath . '/modules/print/slip-gaji-karyawan.tpl');
    }
    static function rekapslipgaji(){
        require_once basepath . '/libraries/smarty/Smarty.class.php';

        $smarty = newSmarty();
        $smarty->display(basepath . '/modules/print/rekap-slip-gaji.tpl');
    }
    static function lappenggajian(){
        require_once basepath . '/libraries/smarty/Smarty.class.php';

        $smarty = newSmarty();
        $smarty->display(basepath . '/modules/print/lap-penggajian.tpl');
    }
}


?>