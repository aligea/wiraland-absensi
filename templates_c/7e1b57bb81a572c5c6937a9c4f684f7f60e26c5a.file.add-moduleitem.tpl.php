<?php /* Smarty version Smarty-3.0.8, created on 2015-09-09 15:08:48
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/moduleitem/add-moduleitem.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3115755efe9104f0339-12876738%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7e1b57bb81a572c5c6937a9c4f684f7f60e26c5a' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/moduleitem/add-moduleitem.tpl',
      1 => 1441369989,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3115755efe9104f0339-12876738',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/moduleitem/validate">
  <fieldset class="well">
  <p class="f_legend">Add Modulte Item</p>
  <div class="row-fluid">
    <div class="span6">
    
      <div class="control-group">
        <label class="control-label" for="groupmenu">Group Menu</label>
        <div class="controls">
          <select id="groupmenu" name="groupmenu">
          <?php  $_smarty_tpl->tpl_vars['obj'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datagroupmenu')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['obj']->key => $_smarty_tpl->tpl_vars['obj']->value){
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['obj']->value['nama'];?>
"><?php echo $_smarty_tpl->tpl_vars['obj']->value['nama'];?>
</option>
          <?php }} ?>  
          </select>
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="module">Module</label>
        <div class="controls">
          <input type="text" name="module" id="module" placeholder="" class="validate[required]" />
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="menu">Nama Menu</label>
        <div class="controls">
          <input type="text" name="menu" id="menu" placeholder="" class="validate[required]" />
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="single_module">Modul Tunggal ?</label>
        <div class="controls">
          <select name="single_module" id="single_module">
            <option value="1" <?php if ($_smarty_tpl->getVariable('data')->value['single_module']==0){?> selected="selected" <?php }?>>Ya</option>
            <option value="0" <?php if ($_smarty_tpl->getVariable('data')->value['single_module']==0){?> selected="selected" <?php }?>>Tidak, ada sub (view-add-edit-delete)</option>
          </select>
        </div>
      </div>
    </div>
    
    
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="is_menu">Tampilkan sbg menu</label>
        <div class="controls">
          <select name="is_menu" id="is_menu">
            <option value="1">Ya</option>	
            <option value="0">Tidak</option>
          </select>
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="urut">Urutan</label>
        <div class="controls">
          <input type="text" name="urut" id="urut" placeholder="" class="validate[required] angka" />
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="deskripsi">Deskripsi</label>
        <div class="controls">
          <textarea id="deskripsi" name="deskripsi"></textarea>
        </div>
      </div>
      
      
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/moduleitem', 'Data Module Item')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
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
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/moduleitem/query-insert',	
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

