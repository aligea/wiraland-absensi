<?php /* Smarty version Smarty-3.0.8, created on 2015-11-25 15:47:47
         compiled from "E:\xampp-php5.4\htdocs\absensi-app/modules/divisi/add-divisi.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16822565575b38ea4a3-12809614%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9e3ea1114f060dec8d817aafa66b26f1dcd0035c' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app/modules/divisi/add-divisi.tpl',
      1 => 1448440537,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '16822565575b38ea4a3-12809614',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Tambah Data Divisi</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/divisi/validate">
  <div class="row">
    <div class="col-md-6">
      
      <div class="form-group">
        <label class="control-label col-md-4" for="id_company">Pilih Proyek <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <select id="id_company" name="id_company" class="form-control validate[required]">
          <?php  $_smarty_tpl->tpl_vars['company'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacompany')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['company']->key => $_smarty_tpl->tpl_vars['company']->value){
?>
          	<option value="<?php echo $_smarty_tpl->tpl_vars['company']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['company']->value['kode'];?>
-<?php echo $_smarty_tpl->tpl_vars['company']->value['nama'];?>
</option>
          <?php }} ?>  
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="kode">Kode <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="kode" id="kode" placeholder="" class="validate[required, maxSize[10]] form-control" maxlength="10" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="nama">Nama Divisi <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="nama" id="nama" placeholder="" class="validate[required] form-control" />
        </div>
      </div>
     
      <div class="form-group">
        <label class="control-label col-md-4" for="keterangan">Keterangan</label>
        <div class="col-md-8">
          <textarea id="keterangan" name="keterangan" class="form-control"></textarea>
        </div>
      </div>
      
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/divisi', 'Data Divisi / Sub Proyek')" title="View Data"><i class="fa fa-list"></i></button>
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
/divisi/query-insert',	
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
		var temp = $('#id_company').val();
		$(formElm)[0].reset();
		$('#id_company').val(temp);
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
