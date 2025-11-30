<?php /* Smarty version Smarty-3.0.8, created on 2015-12-01 16:20:02
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/logabsensi/add-logabsensi-modal.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13595565d6642bbb1a8-64158025%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '820f806afccfb839975f29f72ed7f7cc5de4fdf4' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/logabsensi/add-logabsensi-modal.tpl',
      1 => 1448947058,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13595565d6642bbb1a8-64158025',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="modal fade" id="myModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog" role="document">
    <div class="modal-content box" id="modalFormContent">
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/validate">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    <h4 class="modal-title" id="myModalLabel">Tambah Log Absensi </h4>
  </div>
  <div class="modal-body">
    <div class="form-group">
      <label class="control-label col-md-4" for="log_tipe">Pilih tipe</label>
      <div class="col-md-8">
        <div class="radio">
          <label>
          <input type="radio" name="log_tipe" id="checkin" value="checkin" checked="checked">
          Check In </label>
          |
          <label>
          <input type="radio" name="log_tipe" id="checkout" value="checkout">
          Check Out </label>
        </div>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-4" for="kodekaryawan">Kode Karyawan <span class="text-danger">(*)</span></label>
      <div class="col-md-8">
        <div class="input-group">
          <input type="text" name="kodekaryawan" id="kodekaryawan" class="validate[required] form-control" placeholder="Tulis kode karyawan / tekan tombol disebelah" />
          <span class="input-group-btn">
          <button type="button" class="btn btn-default btn-flat" onclick="browseKaryawan()"><i class="fa fa-folder-open"></i></button>
          </span> </div>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-4" for="log_tanggal">Tanggal - Jam</label>
      <div class="col-md-8">
        <div class="row">
          <div class="col-xs-8">
            <div class="input-group">
              <input type="text" name="log_tanggal" id="log_tanggal" placeholder="Format : dd-mm-yyyy" class="validate[required] form-control datepicker" value="<?php echo date('d-m-Y');?>
"  />
              <span class="input-group-btn">
              <button type="button" class="btn btn-default btn-flat" onclick="$('#log_tanggal').focus();"><i class="fa fa-calendar"></i></button>
              </span> </div>
          </div>
          <div class="col-xs-4">
            <input type="text" name="log_waktu" id="log_waktu" placeholder="Jam" title="Jam" class="validate[required] form-control tpicker" value="<?php echo date('H:i');?>
" />
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="modal-footer">
    <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
    <button type="button" class="btn btn-default" onclick="$('.modal').modal('hide')">Close</button>
  </div>
  <div class="overlay" id="loader-modal" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
</form>
    
    </div>
</div>    
</div>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css" />
<script>
$(document).ready(function(){
	$('.tpicker').timepicker({
	  defaultTime : false,
	  showMeridian : false,
	  template : false
	});  
});
</script>
<!-- proses form -->
<script>
function browseKaryawan() {
	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/browse-karyawan';
	var title = 'Cetak Order';
	var w = 900;
	var h = 500;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	popupWindow.selectedObj = function(kodekaryawan){
	  $('#kodekaryawan').val(kodekaryawan);
	  popupWindow.close();
	}
	popupWindow.focus();
}

</script>
<script>
$(document).ready(function(){
  $("#inputform").validationEngine({
    ajaxFormValidation : true,
	onBeforeAjaxFormValidation : function(formElm){
	  disableThisForm(formElm);
	},
	onAjaxFormComplete : function(status, form, json, options){
	  activateThisForm(form);
	  if(status === true){
	    submitForm(form);
	  }
	}
  });
  initApp();
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logabsensi/query-insert',	
    type:'POST',
	data : $(formElm).serialize(),
	beforeSend : function(){
	  disableThisForm(formElm);
	},
	complete : function(){
	  activateThisForm(formElm);
	},
	error : function(response){
	  toastr["error"](response.statusText);
	},
	success: function(response){
	  var result = $.trim(response);
	  if(result == 'berhasil'){
	    toastr["success"]("Berhasil disimpan.");
		/*
		var temp = $('input[name=status]:checked', '#inputform').val();
		$(formElm)[0].reset();
		$('#'+temp).attr('checked',true);
		*/
		
		//-- sesuaikan dengan jam sekarang	
		var waktu_server = $('#waktu_server').html();
		var jammenitdetik = waktu_server.substring(waktu_server.length -8);
		var jammenit = jammenitdetik.substring(0,5);
		$('#log_waktu').val(jammenit);
		
		$('#kodekaryawan').val('');
		izydata(0);
	  }else{
	  	toastr["error"](response);
	  }
	}
  });
}
function disableThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.attr('disabled', 'disabled');
	$('#loader-form').show();
}
function activateThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.removeAttr('disabled', 'disabled');
	$('#loader-form').hide();
}
</script>
