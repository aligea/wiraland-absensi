<?php /* Smarty version Smarty-3.0.8, created on 2015-11-25 15:24:42
         compiled from "E:\xampp-php5.4\htdocs\absensi-app/modules/company/edit-company.tpl" */ ?>
<?php /*%%SmartyHeaderCode:104635655704a015ae3-00870273%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0324e797312d3c203ce80a3c0d4eb3818469b3bb' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app/modules/company/edit-company.tpl',
      1 => 1448439726,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '104635655704a015ae3-00870273',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Data Company</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/company/validate">
<input type="hidden" name="id" id="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />

  <div class="row">
    <div class="col-md-6">
      
      <div class="form-group">
        <label class="control-label col-md-4" for="kode">Kode Company <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="kode" id="kode" placeholder="" maxlength="10" class="validate[required, maxSize[10]] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['kode'];?>
" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="nama">Nama Company <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="nama" id="nama" placeholder="" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="telp">Telp</label>
        <div class="col-md-8">
          <input type="text" name="telp" id="telp" placeholder="" class="validate[] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['telp'];?>
" />
        </div>
      </div>
     
     
      <div class="form-group">
        <label class="control-label col-md-4" for="alamat">Alamat</label>
        <div class="col-md-8">
          <textarea id="alamat" name="alamat" class="form-control"><?php echo $_smarty_tpl->getVariable('data')->value['alamat'];?>
</textarea>
        </div>
      </div>
      
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/company', 'Data Company')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
    <div class="col-md-6">
      
      
      
    </div>
  </div>
  
  <div>
    <?php $_smarty_tpl->tpl_vars['insertby'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['insertby'],true), null, null);?>
    <?php $_smarty_tpl->tpl_vars['updateby'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['updateby'],true), null, null);?>
    <div class="text-info">Insert by : <?php echo $_smarty_tpl->getVariable('insertby')->value['by'];?>
 on <?php echo $_smarty_tpl->getVariable('insertby')->value['on'];?>
 </div>
    <div class="text-info">Update by : <?php echo $_smarty_tpl->getVariable('updateby')->value['by'];?>
 on <?php echo $_smarty_tpl->getVariable('updateby')->value['on'];?>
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
/company/query-update',	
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
