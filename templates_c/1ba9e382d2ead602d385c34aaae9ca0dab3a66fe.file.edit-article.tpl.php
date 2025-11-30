<?php /* Smarty version Smarty-3.0.8, created on 2015-09-12 15:21:35
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/article/edit-article.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3177955f3e08f749b86-52232868%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1ba9e382d2ead602d385c34aaae9ca0dab3a66fe' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/article/edit-article.tpl',
      1 => 1440670199,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3177955f3e08f749b86-52232868',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/article/validate">
<input type="hidden" name="id" id="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <fieldset class="well">
  <p class="f_legend">Edit Article</p>
  <div class="row-fluid">
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="tanggal">Tanggal</label>
        <div class="controls">
          <input type="text" class="validate[] datepicker" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" value="<?php echo date('d-m-Y',strtotime($_smarty_tpl->getVariable('data')->value['tanggal']));?>
"  />
          <a class="btn btn-small" onclick="$('#tanggal').focus();"><i class="splashy-calendar_day"></i></a>
        </div>
      </div>
    
      <div class="control-group">
        <label class="control-label" for="category">Category</label>
        <div class="controls">
          <select name="category_id" id="category_id" class="select_chosen">
          <?php  $_smarty_tpl->tpl_vars['category'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacategory')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['category']->key => $_smarty_tpl->tpl_vars['category']->value){
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['category']->value['id']==$_smarty_tpl->getVariable('category_id')->value){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['category']->value['parentcategory'];?>
<?php echo $_smarty_tpl->tpl_vars['category']->value['name'];?>
</option>
          <?php }} ?>
          </select>
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="name">Judul Artikel</label>
        <div class="controls">
          <input type="text" name="name" id="name" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['name'];?>
" />
        </div>
      </div>    

      <div class="control-group">
        <label class="control-label" for="simple">Ringkasan</label>
        <div class="controls">
          <textarea id="simple" name="simple" class=""><?php echo $_smarty_tpl->getVariable('data')->value['simple'];?>
</textarea>
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="keyword">Seo Meta Keyword</label>
        <div class="controls">
          <textarea id="keyword" name="keyword" class=""><?php echo $_smarty_tpl->getVariable('data')->value['keyword'];?>
</textarea>
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="metadesc">SEO Meta Description</label>
        <div class="controls">
          <textarea id="metadesc" name="metadesc" class=""><?php echo $_smarty_tpl->getVariable('data')->value['metadesc'];?>
</textarea>
        </div>
      </div>
      
      
    </div>
    <div class="span6">
        <div class="control-group">
          <label for="setadd" class="control-label">Status</label>
          <div class="controls">
            <select name="status" id="status">
              <option value="1" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='1'){?> selected="selected" <?php }?>>Publikasikan</option>
              <option value="0" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='0'){?> selected="selected" <?php }?>>Jangan dipublikasi</option>
            </select>
          </div>
        </div>
    
        
      <div class="control-group">
        <label class="control-label" for="images">Gambar</label>
        <div class="controls">
          <input type="text" class="form-control validate[required]" id="images" placeholder="url gambar" name="images" onchange="document.getElementById('view-images').src = this.value;" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['images']);?>
">
          <a class="btn btn-small" href="javascript:browseImage('images')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
          <img id="view-images" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['images']);?>
" />
        </div>
      </div>
      
    
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/article', 'Data Artikel')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>

    </div>
  </div>
  
  <div class="row-fluid">
    <p><span class="label label-inverse">Tulis deskripsi disini : </span></p>
    <textarea name="description" id="description" cols="30" rows="10" class="summernote"><?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['description']);?>
</textarea>
  </div>
  </fieldset>
</form>

<script>
$(document).ready(function(){
  initEditor();
});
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
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/article/query-update',	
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

