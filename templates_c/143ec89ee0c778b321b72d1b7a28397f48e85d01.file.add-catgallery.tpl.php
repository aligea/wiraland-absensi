<?php /* Smarty version Smarty-3.0.8, created on 2015-09-09 15:23:48
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/catgallery/add-catgallery.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1246155efec9450ea40-99638045%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '143ec89ee0c778b321b72d1b7a28397f48e85d01' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/catgallery/add-catgallery.tpl',
      1 => 1441786848,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1246155efec9450ea40-99638045',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/catgallery/validate">
  <fieldset class="well">
  <p class="f_legend">Add Category Gallery</p>
  <div class="row-fluid">
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="jenis">Subkategory dari</label>
        <div class="controls">
          <select name="parent" id="parent">
			<option value="0" selected="selected">-</option>
          <?php  $_smarty_tpl->tpl_vars['parent'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('parentdata')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['parent']->key => $_smarty_tpl->tpl_vars['parent']->value){
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['parent']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['parent']->value['name'];?>
</option>
          <?php }} ?>
          </select>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="name">Nama Kategori</label>
        <div class="controls">
          <input type="text" name="name" id="name" placeholder="" class="validate[required]" />
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="description">Deskripsi</label>
        <div class="controls">
          <textarea id="description" name="description" class=""></textarea>
        </div>
      </div>
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/catgallery', 'Data Kategori Produk')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
    </div>
    <div class="span6">
      <div class="control-group">
        <label for="images" class="control-label">Gambar</label>
        <div class="controls">
          <input type="text" onchange="document.getElementById('view-images').src = this.value;" name="images" placeholder="url gambar" id="images" class="form-control validate[]">
          <a title="Browse Image" href="javascript:browseImage('images')" class="btn btn-small"><i class="splashy-image_cultured"></i></a>
          <img style="width:150px;height:120px;" class="img-responsive img-thumbnail thumbnail" id="view-images">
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
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/catgallery/query-insert',	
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

