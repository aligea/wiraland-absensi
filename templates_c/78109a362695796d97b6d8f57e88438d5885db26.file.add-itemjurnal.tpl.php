<?php /* Smarty version Smarty-3.0.8, created on 2015-11-06 15:53:33
         compiled from "E:\xampp-php5.4\htdocs\chinhuat\app/modules/itemjurnal/add-itemjurnal.tpl" */ ?>
<?php /*%%SmartyHeaderCode:31700563c6a8d305063-54426779%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '78109a362695796d97b6d8f57e88438d5885db26' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\chinhuat\\app/modules/itemjurnal/add-itemjurnal.tpl',
      1 => 1446544984,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '31700563c6a8d305063-54426779',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Tambah Item Jurnal</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/itemjurnal/validate">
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
"><?php echo $_smarty_tpl->tpl_vars['kat']->value['kodekategori'];?>
 - <?php echo $_smarty_tpl->tpl_vars['kat']->value['namakategori'];?>
</option>
          <?php }} ?>
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="kode_item">Kode</label>
        <div class="col-md-8">
          <input type="text" name="kode_item" id="kode_item" placeholder="" class="validate[required] form-control" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="nama_item">Nama</label>
        <div class="col-md-8">
          <input type="text" name="nama_item" id="nama_item" placeholder="" class="validate[required] form-control" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="nama_item">Jenis item jurnal</label>
        <div class="col-md-8">
          <select id="jenis" name="jenis" class="form-control">
            <option value="0">Debit</option>
            <option value="1">Kredit</option>
          </select>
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
/itemjurnal/query-insert',	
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
		var temp_kategori = $('#kodekategori').val();
		$(formElm)[0].reset();
		$('#kodekategori').val(temp_kategori);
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
