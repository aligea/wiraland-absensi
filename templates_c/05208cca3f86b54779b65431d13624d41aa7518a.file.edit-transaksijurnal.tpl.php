<?php /* Smarty version Smarty-3.0.8, created on 2015-11-11 15:03:29
         compiled from "E:\xampp-php5.4\htdocs\chinhuat\app/modules/transaksijurnal/edit-transaksijurnal.tpl" */ ?>
<?php /*%%SmartyHeaderCode:187725642f651c61634-74756611%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '05208cca3f86b54779b65431d13624d41aa7518a' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\chinhuat\\app/modules/transaksijurnal/edit-transaksijurnal.tpl',
      1 => 1447221390,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '187725642f651c61634-74756611',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Transaksi Jurnal</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaksijurnal/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="tanggal">Tanggal</label>
        <div class="col-md-8">
          <div class="input-group">
          <input type="text" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" class="validate[required] form-control datepicker" value="<?php echo date('d-m-Y',strtotime($_smarty_tpl->getVariable('data')->value['tanggal']));?>
"  />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tanggal').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-md-4" for="kodetransaksi">Kode Transaksi</label>
        <div class="col-md-8">
          <input type="text" name="kodetransaksi" id="kodetransaksi" placeholder="" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['kodetransaksi'];?>
" />
        </div>
      </div>
      
      
      <div class="form-group">
        <label class="control-label col-md-4" for="kodekategori">Kategori</label>
        <div class="col-md-8">
          <select id="kodekategori" name="kodekategori" class="form-control select_chosen">
          <?php  $_smarty_tpl->tpl_vars['kat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datakategori')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['kat']->key => $_smarty_tpl->tpl_vars['kat']->value){
?>  
             <option value="<?php echo $_smarty_tpl->tpl_vars['kat']->value['kodekategori'];?>
" <?php if ($_smarty_tpl->getVariable('data')->value['kodekategori']==$_smarty_tpl->tpl_vars['kat']->value['kodekategori']){?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['kat']->value['kodekategori'];?>
 - <?php echo $_smarty_tpl->tpl_vars['kat']->value['namakategori'];?>
</option>
          <?php }} ?>
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="kode_item">Item transaksi</label>
        <div class="col-md-8">
          <select id="kode_item" name="kode_item" class="form-control select_chosen">
          <?php  $_smarty_tpl->tpl_vars['jurnalitem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datajurnalitem')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['jurnalitem']->key => $_smarty_tpl->tpl_vars['jurnalitem']->value){
?>  
            <option value="<?php echo $_smarty_tpl->tpl_vars['jurnalitem']->value['kode_item'];?>
" <?php if ($_smarty_tpl->tpl_vars['jurnalitem']->value['kode_item']==$_smarty_tpl->getVariable('data')->value['kode_item']){?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['jurnalitem']->value['kode_item'];?>
 - <?php echo $_smarty_tpl->tpl_vars['jurnalitem']->value['nama_item'];?>
</option>
          <?php }} ?>  
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="jumlah">Jumlah <span id="jenis">Debit</span></label>
        <div class="col-md-8">
          <input type="text" id="jumlah" name="jumlah" class="form-control angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['jumlah'];?>
" />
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
/transaksijurnal', 'Data Transaksi Jurnal')" title="View Data"><i class="fa fa-list"></i></button>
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
  $('#kodekategori').change(function(){
  	loadItemJurnal();
  });
  $("#kode_item").chosen().change(loadJenis);
  //$('#tanggal').change(generateKodetransaksi);
  initItemJurnal(1);
  //generateKodetransaksi();
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaksijurnal/query-update',	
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
	  	loadSaldo();
	    toastr["success"]("Berhasil disimpan.");
		
		generateKodetransaksi();
		
		var kode_item = $('#kode_item').val();
		var kodekategori = $('#kodekategori').val();
		
		//$(formElm)[0].reset();
		
		$('#kode_item').val(kode_item);
		$('#kodekategori').val(kodekategori);
		
	    $('.select_chosen').trigger('chosen:updated');
	    $('.select_chosen').trigger('chzn:updated');
		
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

function loadItemJurnal(){
  var kodekategori = $('#kodekategori').val();
  var itemjurnal = JSON.parse(sessionStorage['itemjurnal']);
  var kodeitemOption = "";
  $.each(itemjurnal, function(key, value){
  	if(value.kodekategori == kodekategori){
	  kodeitemOption += '<option value="'+value.kode_item+'">'+value.kode_item+' - '+value.nama_item+'</option>';
	}
  });
  $('#kode_item').html(kodeitemOption);
  $('#kode_item').chosen({
  	search_contains : true
  });
  $('#kode_item').trigger('chosen:updated');
  $('#kode_item').trigger('chzn:updated');
  loadJenis();	
}

function loadJenis(){
  var kode_item = $('#kode_item').val();
  var itemjurnal = JSON.parse(sessionStorage['itemjurnal']);
  var kodeitemOption = "";
  $.each(itemjurnal, function(key, value){
  	if(value.kode_item == kode_item){
	  var jenis = (value.jenis == 0)? 'Debit' : 'Kredit';
	  $('#jenis').html(jenis);
	}
  });
}

function initItemJurnal(id=0){
  var formElm = $("#inputform");
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaksijurnal/all-item-jurnal',	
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
	  var result = $.parseJSON(response);
	  var itemOnKategori = [];
	  $.each(result, function(k, ijurnal){
	    sessionStorage['itemjurnal_'+ijurnal.id] = JSON.stringify(ijurnal);
	  });
	  sessionStorage['itemjurnal'] = JSON.stringify(result);
	  if(id=0){
	    loadItemJurnal();
	  }
	}
  });
}

function generateKodetransaksi(){
  var formElm = $("#inputform");
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaksijurnal/generate-kodetransaksi',	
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
	  $('#kodetransaksi').val(result);
	}
  });
}

</script>
