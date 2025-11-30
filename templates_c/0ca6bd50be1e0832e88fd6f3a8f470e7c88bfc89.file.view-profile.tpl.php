<?php /* Smarty version Smarty-3.0.8, created on 2015-09-23 00:54:20
         compiled from "G:\xampp-apache\xampp-php5.4\htdocs\izystore\adminweb/modules/profile/view-profile.tpl" */ ?>
<?php /*%%SmartyHeaderCode:26956560195ccc6eb43-66287837%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0ca6bd50be1e0832e88fd6f3a8f470e7c88bfc89' => 
    array (
      0 => 'G:\\xampp-apache\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/profile/view-profile.tpl',
      1 => 1438574025,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '26956560195ccc6eb43-66287837',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/user/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <fieldset class="well">
  <p class="f_legend">Edit Profile</p>
  <div class="row-fluid">
    <div class="span6">
        
        <div class="control-group">
          <label for="username" class="control-label">Username</label>
          <div class="controls">
            <input type="text" id="username" name="username" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['username'];?>
" />
          </div>
        </div>

        <div class="control-group">
          <label for="password" class="control-label">Password</label>
          <div class="controls">
            <input type="password" id="password" name="password" class="validate[required, minSize[6]]" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" />
          </div>
        </div>
        
        <div class="control-group">
          <label for="password2" class="control-label">Re-type Password</label>
          <div class="controls">
            <input type="password" id="password2" name="password2" class="validate[required, equals[password]]" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" />
          </div>
        </div>

        <div class="control-group">
          <label for="nama" class="control-label">Nama</label>
          <div class="controls">
            <input type="text" id="nama" name="nama" class="validate[]" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" />
          </div>
        </div>
        
        <div class="control-group">
          <label for="telp" class="control-label">Telp</label>
          <div class="controls">
            <input type="text" id="telp" name="telp" class="validate[]" value="<?php echo $_smarty_tpl->getVariable('data')->value['telp'];?>
" />
          </div>
        </div>

      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
   
    </div>
    <div class="span6">
    
    </div>
  </div>
  
  </fieldset>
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
  //$('#berat').number(true, 2);
  //$('#disc').number(true, 2);
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/profile/query-update',	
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

