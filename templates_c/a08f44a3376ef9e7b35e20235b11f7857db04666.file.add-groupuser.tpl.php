<?php /* Smarty version Smarty-3.0.8, created on 2015-11-27 14:54:06
         compiled from "E:\xampp-php5.4\htdocs\absensi-app/modules/groupuser/add-groupuser.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1043556580c1e800590-22393676%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a08f44a3376ef9e7b35e20235b11f7857db04666' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app/modules/groupuser/add-groupuser.tpl',
      1 => 1447401852,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1043556580c1e800590-22393676',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Group User</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/groupuser/validate">
  <div class="row">

    <div class="col-md-6">
      
      <div class="form-group">
        <label class="control-label col-md-4" for="grupuser">Grup user</label>
        <div class="col-md-8">
          <input type="text" name="grupuser" id="grupuser" class="validate[required] form-control" />
        </div>
      </div>
      
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/groupuser', 'Data group user')" title="View Data"><i class="fa fa-list"></i></button>
      </div>

    </div>

    <div class="col-md-6">
      
    </div>

  </div>
  
</form>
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
  
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/groupuser/query-insert',	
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
		$(formElm)[0].reset();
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

