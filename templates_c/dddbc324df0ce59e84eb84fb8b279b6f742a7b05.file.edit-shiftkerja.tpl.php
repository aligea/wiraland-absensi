<?php /* Smarty version Smarty-3.0.8, created on 2016-03-04 12:08:17
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/shiftkerja/edit-shiftkerja.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2212056d91841d97353-59289032%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'dddbc324df0ce59e84eb84fb8b279b6f742a7b05' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/shiftkerja/edit-shiftkerja.tpl',
      1 => 1448943279,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2212056d91841d97353-59289032',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Data Shift Kerja</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/shiftkerja/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="row">
    <div class="col-md-6">
      <!--
      <div class="form-group">
        <label class="control-label col-md-4" for="id_company">Pilih Company <span class="text-danger">(*)</span></label>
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
      -->
      <div class="form-group">
        <label class="control-label col-md-4" for="namashift">Nama Shift  <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="namashift" id="namashift" placeholder="" class="validate[required, maxSize[50]] form-control" maxlength="50" value="<?php echo $_smarty_tpl->getVariable('data')->value['namashift'];?>
" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="jam_masuk">Jam Masuk-Pulang<span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <div class="row">
          <div class="col-xs-6">
          <input type="text" name="jam_masuk" id="jam_masuk" placeholder="Jam Masuk" title="Jam Masuk" class="validate[required] form-control tpicker" value="<?php echo $_smarty_tpl->getVariable('data')->value['jam_masuk'];?>
" />
          </div>
          <div class="col-xs-6">
           <input type="text" name="jam_pulang" id="jam_pulang" placeholder="Jam Pulang" title="Jam Pulang" class="validate[required] form-control tpicker" value="<?php echo $_smarty_tpl->getVariable('data')->value['jam_pulang'];?>
" />
          </div>
          </div>
        </div>
      </div>
          
      <div class="form-group">
        <label class="control-label col-md-4" for="spantime_masuk_akhir">Span time Masuk <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
        <div class="row">
          <div class="col-xs-6">
          <input type="text" name="spantime_masuk_awal" id="spantime_masuk_awal" placeholder="Awal Jam Masuk" title="Awal Jam Masuk" class="validate[required] form-control tpicker" value="<?php echo $_smarty_tpl->getVariable('data')->value['spantime_masuk_awal'];?>
"  />
          </div>
          
          <div class="col-xs-6">
          <input type="text" name="spantime_masuk_akhir" id="spantime_masuk_akhir" placeholder="Akhir Jam Masuk" title="Akhir Jam Masuk" class="validate[required] form-control tpicker" value="<?php echo $_smarty_tpl->getVariable('data')->value['spantime_masuk_akhir'];?>
" />
          </div>
        </div>
        </div>
      </div>
    
      <div class="form-group">
        <label class="control-label col-md-4" for="">Span time Pulang <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
        <div class="row">
          <div class="col-xs-6">
            <input type="text" name="spantime_pulang_awal" id="spantime_pulang_awal" placeholder="Awal Jam Pulang" title="Awal Jam Pulang" class="validate[required] form-control tpicker" value="<?php echo $_smarty_tpl->getVariable('data')->value['spantime_pulang_awal'];?>
" />
          </div>
          
          <div class="col-xs-6">
            <input type="text" name="spantime_pulang_akhir" id="spantime_pulang_akhir" placeholder="Akhir Jam Pulang" title="Akhir Jam Pulang" class="validate[required] form-control tpicker" value="<?php echo $_smarty_tpl->getVariable('data')->value['spantime_pulang_akhir'];?>
" />
          </div>
        </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="total_istirahat">Total Waktu Istirahat<span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <div class="input-group">
          <input type="text" name="total_istirahat" id="total_istirahat" class="validate[required] form-control angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['total_istirahat'];?>
" />
          <div class="input-group-addon">
            menit
          </div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="">Span time Istirahat<span class="text-danger">(*)</span></label>
        <div class="col-md-8">
        <div class="row">
          <div class="col-xs-6">
            <input type="text" name="spantime_istirahat_awal" id="spantime_istirahat_awal" placeholder="Awal Jam Istirahat" title="Awal Jam Istirahat" class="validate[required] form-control tpicker" value="<?php echo $_smarty_tpl->getVariable('data')->value['spantime_istirahat_awal'];?>
" />
          </div>
          
          <div class="col-xs-6">
            <input type="text" name="spantime_istirahat_akhir" id="spantime_istirahat_akhir" placeholder="Akhir Jam Istirahat" title="Akhir Jam Istirahat" class="validate[required] form-control tpicker" value="<?php echo $_smarty_tpl->getVariable('data')->value['spantime_istirahat_akhir'];?>
" />
          </div>
        </div>
        </div>
      </div>
     
      <div class="form-group">
        <label class="control-label col-md-4" for="hari_kerja">Hari Kerja</label>
        <div class="col-md-8">
            <div class="checkbox">
            <?php $_smarty_tpl->tpl_vars['hari_kerja'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['hari_kerja'],true), null, null);?>
              <label title="Senin">
                <input type="checkbox" name="hari_kerja[]" id="monday" value="monday" <?php if (in_array("monday",$_smarty_tpl->getVariable('hari_kerja')->value)){?> checked="checked" <?php }?>>
                Senin
              </label>
              <label title="Selasa">
                <input type="checkbox" name="hari_kerja[]" id="tuesday" value="tuesday" <?php if (in_array("tuesday",$_smarty_tpl->getVariable('hari_kerja')->value)){?> checked="checked" <?php }?>>
                Selasa
              </label>
              <label title="Rabu">
                <input type="checkbox" name="hari_kerja[]" id="wednesday" value="wednesday" <?php if (in_array("wednesday",$_smarty_tpl->getVariable('hari_kerja')->value)){?> checked="checked" <?php }?>>
                Rabu
              </label>
              <label title="Kamis">
                <input type="checkbox" name="hari_kerja[]" id="thursday" value="thursday" <?php if (in_array("thursday",$_smarty_tpl->getVariable('hari_kerja')->value)){?> checked="checked" <?php }?>>
                Kamis
              </label>
              <label title="Jumat">
                <input type="checkbox" name="hari_kerja[]" id="friday" value="friday" <?php if (in_array("friday",$_smarty_tpl->getVariable('hari_kerja')->value)){?> checked="checked" <?php }?>>
                Jumat
              </label>
              <label title="Sabtu">
                <input type="checkbox" name="hari_kerja[]" id="saturday" value="saturday" <?php if (in_array("saturday",$_smarty_tpl->getVariable('hari_kerja')->value)){?> checked="checked" <?php }?>>
                Sabtu
              </label>
              <label title="Minggu">
                <input type="checkbox" name="hari_kerja[]" id="sunday" value="sunday" <?php if (in_array("sunday",$_smarty_tpl->getVariable('hari_kerja')->value)){?> checked="checked" <?php }?>>
                Minggu
              </label>
            </div>        
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="shift_gantihari">Shift kerja berganti hari ? </label>
        <div class="col-md-8">
        <div class="radio">
          <label>
            <input type="radio" name="shift_gantihari" id="shift_gantihari1" value="1" <?php if ($_smarty_tpl->getVariable('data')->value['shift_gantihari']==1){?> checked="checked"<?php }?>>
            Ya
          </label>
          |
          <label>
            <input type="radio" name="shift_gantihari" id="shift_gantihari2" value="0" <?php if ($_smarty_tpl->getVariable('data')->value['shift_gantihari']==0){?> checked="checked"<?php }?>>
            Tidak
          </label>
        </div>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="is_lembur">Ada jam lembur ? </label>
        <div class="col-md-8">
        <div class="radio">
          <label>
            <input type="radio" name="is_lembur" id="is_lembur" value="1" <?php if ($_smarty_tpl->getVariable('data')->value['is_lembur']==1){?> checked="checked"<?php }?> />
            Ya
          </label>
          |
          <label>
            <input type="radio" name="is_lembur" id="is_lembur" value="0" <?php if ($_smarty_tpl->getVariable('data')->value['is_lembur']==0){?> checked="checked"<?php }?> />
            Tidak
          </label>
        </div>
        </div>
      </div>

      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/shiftkerja', 'Data Shift Kerja')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
      
    </div>
  </div>
  <div class="pull-right">
  <ul>
    <li>(*) Dianggap lembur jika pulang kantor melebihi spantime akhir pulang kantor.</li>
    <li>(*) Durasi lembur dihitung mulai dari jadwal pulang kerja sampai jam checkout.</li>
  </ul>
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
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css" />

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
  
$('.tpicker').timepicker({
  defaultTime : false,
  showMeridian : false,
  template : false
});  

});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/shiftkerja/query-update',	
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
