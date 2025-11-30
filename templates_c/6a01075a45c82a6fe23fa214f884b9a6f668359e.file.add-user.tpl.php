<?php /* Smarty version Smarty-3.0.8, created on 2016-02-18 17:44:07
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/user/add-user.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1335656c5a0775be4c4-76331781%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6a01075a45c82a6fe23fa214f884b9a6f668359e' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/user/add-user.tpl',
      1 => 1447399532,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1335656c5a0775be4c4-76331781',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add User</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/user/validate">

<div class="row">

  <div class="col-md-6">
    
    <div class="form-group">
      <label class="control-label col-md-4" for="grupuser">Grup user</label>
      <div class="col-md-8">
        <select name="grupuser" id="grupuser" class="validate[required] form-control">
          <option value="">--Pilih Grup user</option>
          <?php  $_smarty_tpl->tpl_vars['grup'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datagrupuser')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['grup']->key => $_smarty_tpl->tpl_vars['grup']->value){
?>  
            <option value="<?php echo $_smarty_tpl->tpl_vars['grup']->value['grupuser'];?>
"><?php echo $_smarty_tpl->tpl_vars['grup']->value['grupuser'];?>
</option>
          <?php }} ?>
        </select>
      </div>
    </div>
    
    <div class="form-group">
      <label class="control-label col-md-4" for="username">Username</label>
      <div class="col-md-8">
        <input type="text" id="username" name="username" class="validate[required] form-control" />
      </div>
    </div>
    
    <div class="form-group">
      <label class="control-label col-md-4" for="password">Password</label>
      <div class="col-md-8">
        <input type="password" id="password" name="password" class="validate[required, minSize[6]] form-control"/>
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="password2">Re-type Password</label>
      <div class="col-md-8">
        <input type="password" id="password2" name="password2" class="validate[required, equals[password]] form-control"/>
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="nama">Nama</label>
      <div class="col-md-8">
        <input type="text" id="nama" name="nama" class="validate[] form-control"/>
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="telp">Telp</label>
      <div class="col-md-8">
        <input type="text" id="telp" name="telp" class="validate[] form-control"/>
      </div>
    </div>
    
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/user', 'Data User')" title="View Data"><i class="fa fa-list"></i></button>
    </div>

  </div>

  <div class="col-md-6">
     
  </div>

</div>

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
/user/query-insert', 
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
    //$(formElm)[0].reset();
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

<!-- ============================================================================================================= -->