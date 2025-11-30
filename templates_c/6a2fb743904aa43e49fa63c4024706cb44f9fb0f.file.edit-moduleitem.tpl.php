<?php /* Smarty version Smarty-3.0.8, created on 2015-11-04 18:11:56
         compiled from "E:\xampp-php5.4\htdocs\chinhuat\app/modules/moduleitem/edit-moduleitem.tpl" */ ?>
<?php /*%%SmartyHeaderCode:7395639e7fc23e700-07624836%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6a2fb743904aa43e49fa63c4024706cb44f9fb0f' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\chinhuat\\app/modules/moduleitem/edit-moduleitem.tpl',
      1 => 1446635512,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '7395639e7fc23e700-07624836',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Modulte Item</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/moduleitem/validate">
  <input type="hidden" name="id" id="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="control-label col-md-4" for="groupmenu">Group Menu</label>
        <div class="col-md-8">
          <select id="groupmenu" name="groupmenu" class="form-control">
          <?php  $_smarty_tpl->tpl_vars['obj'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datagroupmenu')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['obj']->key => $_smarty_tpl->tpl_vars['obj']->value){
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['obj']->value['nama'];?>
" <?php if ($_smarty_tpl->tpl_vars['obj']->value['nama']==$_smarty_tpl->getVariable('data')->value['groupmenu']){?> selected="selected" <?php }?> ><?php echo $_smarty_tpl->tpl_vars['obj']->value['nama'];?>
</option>
          <?php }} ?>  
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-md-4" for="module">Module</label>
        <div class="col-md-8">
          <input type="text" name="module" id="module" placeholder="" value="<?php echo $_smarty_tpl->getVariable('data')->value['module'];?>
" class="validate[required] form-control" />
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-md-4" for="menu">Nama Menu</label>
        <div class="col-md-8">
          <input type="text" name="menu" id="menu" placeholder="" value="<?php echo $_smarty_tpl->getVariable('data')->value['menu'];?>
" class="validate[required] form-control" />
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-md-4" for="single_module">Modul Tunggal</label>
        <div class="col-md-8">
          <select name="single_module" id="single_module" class="form-control">
            <option value="1" <?php if ($_smarty_tpl->getVariable('data')->value['single_module']==0){?> selected="selected" <?php }?>>Ya</option>
            <option value="0" <?php if ($_smarty_tpl->getVariable('data')->value['single_module']==0){?> selected="selected" <?php }?>>Tidak, ada sub (view-add-edit-delete)</option>
          </select>
        </div>
      </div>

      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/moduleitem', 'Data Module Item')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
    <div class="col-md-6">

      <div class="form-group">
        <label class="control-label col-md-4" for="is_menu">Tampilkan sbg menu</label>
        <div class="col-md-8">
          <select name="is_menu" id="is_menu" class="form-control">
            <option value="1" <?php if ($_smarty_tpl->getVariable('data')->value['is_menu']==1){?> selected="selected" <?php }?> >Ya</option>  
            <option value="0" <?php if ($_smarty_tpl->getVariable('data')->value['is_menu']==0){?> selected="selected" <?php }?> >Tidak</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-md-4" for="urut">Urutan</label>
        <div class="col-md-8">
          <input type="text" name="urut" id="urut" placeholder=""  value="<?php echo $_smarty_tpl->getVariable('data')->value['urut'];?>
" class="validate[required] form-control" />
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-md-4" for="deskripsi">Deskripsi</label>
        <div class="col-md-8">
          <textarea id="deskripsi" name="deskripsi" class="form-control"><?php echo $_smarty_tpl->getVariable('data')->value['deskripsi'];?>
</textarea>
        </div>
      </div>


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
/moduleitem/query-update', 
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