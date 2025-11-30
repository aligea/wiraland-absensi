<?php /* Smarty version Smarty-3.0.8, created on 2015-11-03 11:32:56
         compiled from "E:\xampp-php5.4\htdocs\chinhuat\app/modules/itemjurnal/edit-itemjurnal.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15649563838f82c2527-60989313%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0b0a6372597afd37a83ae49245285fd3c714c82b' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\chinhuat\\app/modules/itemjurnal/edit-itemjurnal.tpl',
      1 => 1446525165,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '15649563838f82c2527-60989313',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Item Jurnal</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/itemjurnal/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="row">
    <div class="col-md-6">
      
      <div class="form-group">
        <label class="control-label col-md-4" for="kodekategori">Kategori</label>
        <div class="col-md-8">
          <select id="kodekategori" name="kodekategori" class="form-control">
          <?php  $_smarty_tpl->tpl_vars['kat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datakategori')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['kat']->key => $_smarty_tpl->tpl_vars['kat']->value){
?>  
             <option value="<?php echo $_smarty_tpl->tpl_vars['kat']->value['kodekategori'];?>
" <?php if ($_smarty_tpl->getVariable('data')->value['kodekategori']==$_smarty_tpl->tpl_vars['kat']->value['kodekategori']){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['kat']->value['kodekategori'];?>
 - <?php echo $_smarty_tpl->tpl_vars['kat']->value['namakategori'];?>
</option>
          <?php }} ?>
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="kode_item">Kode</label>
        <div class="col-md-8">
          <input type="text" name="kode_item" id="kode_item" placeholder="" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['kode_item'];?>
" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="nama_item">Nama</label>
        <div class="col-md-8">
          <input type="text" name="nama_item" id="nama_item" placeholder="" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama_item'];?>
" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="nama_item">Jenis item jurnal</label>
        <div class="col-md-8">
          <select id="jenis" name="jenis" class="form-control">
            <option value="0" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=='0'){?>selected="selected"<?php }?>>Debit</option>
            <option value="1" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=='1'){?>selected="selected"<?php }?>>Kredit</option>
          </select>
        </div>
      </div>
      
      
      <div class="form-group">
        <label class="control-label col-md-4" for="keterangan">Keterangan</label>
        <div class="col-md-8">
          <textarea id="keterangan" name="keterangan" class="form-control"><?php echo $_smarty_tpl->getVariable('data')->value['keterangan'];?>
</textarea>
        </div>
      </div>
      
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/itemjurnal', 'Data Kategori Item Jurnal')" title="View Data"><i class="fa fa-list"></i></button>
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
/itemjurnal/query-update',	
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
