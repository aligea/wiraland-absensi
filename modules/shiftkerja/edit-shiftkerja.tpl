<div class="page-header">
  <h3>Edit Data Shift Kerja</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/shiftkerja/validate">
<input type="hidden" id="id" name="id" value="{$data.id}" />
  <div class="row">
    <div class="col-md-6">
      <!--
      <div class="form-group">
        <label class="control-label col-md-4" for="id_company">Pilih Company <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <select id="id_company" name="id_company" class="form-control validate[required]">
          {foreach from=$datacompany item=company}
          	<option value="{$company.id}">{$company.kode}-{$company.nama}</option>
          {/foreach}  
          </select>
        </div>
      </div>
      -->
      <div class="form-group">
        <label class="control-label col-md-4" for="namashift">Nama Shift  <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="namashift" id="namashift" placeholder="" class="validate[required, maxSize[50]] form-control" maxlength="50" value="{$data.namashift}" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="jam_masuk">Jam Masuk-Pulang<span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <div class="row">
          <div class="col-xs-6">
          <input type="text" name="jam_masuk" id="jam_masuk" placeholder="Jam Masuk" title="Jam Masuk" class="validate[required] form-control tpicker" value="{$data.jam_masuk}" />
          </div>
          <div class="col-xs-6">
           <input type="text" name="jam_pulang" id="jam_pulang" placeholder="Jam Pulang" title="Jam Pulang" class="validate[required] form-control tpicker" value="{$data.jam_pulang}" />
          </div>
          </div>
        </div>
      </div>
          
      <div class="form-group">
        <label class="control-label col-md-4" for="spantime_masuk_akhir">Span time Masuk <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
        <div class="row">
          <div class="col-xs-6">
          <input type="text" name="spantime_masuk_awal" id="spantime_masuk_awal" placeholder="Awal Jam Masuk" title="Awal Jam Masuk" class="validate[required] form-control tpicker" value="{$data.spantime_masuk_awal}"  />
          </div>
          
          <div class="col-xs-6">
          <input type="text" name="spantime_masuk_akhir" id="spantime_masuk_akhir" placeholder="Akhir Jam Masuk" title="Akhir Jam Masuk" class="validate[required] form-control tpicker" value="{$data.spantime_masuk_akhir}" />
          </div>
        </div>
        </div>
      </div>
    
      <div class="form-group">
        <label class="control-label col-md-4" for="">Span time Pulang <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
        <div class="row">
          <div class="col-xs-6">
            <input type="text" name="spantime_pulang_awal" id="spantime_pulang_awal" placeholder="Awal Jam Pulang" title="Awal Jam Pulang" class="validate[required] form-control tpicker" value="{$data.spantime_pulang_awal}" />
          </div>
          
          <div class="col-xs-6">
            <input type="text" name="spantime_pulang_akhir" id="spantime_pulang_akhir" placeholder="Akhir Jam Pulang" title="Akhir Jam Pulang" class="validate[required] form-control tpicker" value="{$data.spantime_pulang_akhir}" />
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
          <input type="text" name="total_istirahat" id="total_istirahat" class="validate[required] form-control angka" value="{$data.total_istirahat}" />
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
            <input type="text" name="spantime_istirahat_awal" id="spantime_istirahat_awal" placeholder="Awal Jam Istirahat" title="Awal Jam Istirahat" class="validate[required] form-control tpicker" value="{$data.spantime_istirahat_awal}" />
          </div>
          
          <div class="col-xs-6">
            <input type="text" name="spantime_istirahat_akhir" id="spantime_istirahat_akhir" placeholder="Akhir Jam Istirahat" title="Akhir Jam Istirahat" class="validate[required] form-control tpicker" value="{$data.spantime_istirahat_akhir}" />
          </div>
        </div>
        </div>
      </div>
     
      <div class="form-group">
        <label class="control-label col-md-4" for="hari_kerja">Hari Kerja</label>
        <div class="col-md-8">
            <div class="checkbox">
            {$hari_kerja = json_decode($data.hari_kerja, true)}
              <label title="Senin">
                <input type="checkbox" name="hari_kerja[]" id="monday" value="monday" {if in_array("monday", $hari_kerja)} checked="checked" {/if}>
                Senin
              </label>
              <label title="Selasa">
                <input type="checkbox" name="hari_kerja[]" id="tuesday" value="tuesday" {if in_array("tuesday", $hari_kerja)} checked="checked" {/if}>
                Selasa
              </label>
              <label title="Rabu">
                <input type="checkbox" name="hari_kerja[]" id="wednesday" value="wednesday" {if in_array("wednesday", $hari_kerja)} checked="checked" {/if}>
                Rabu
              </label>
              <label title="Kamis">
                <input type="checkbox" name="hari_kerja[]" id="thursday" value="thursday" {if in_array("thursday", $hari_kerja)} checked="checked" {/if}>
                Kamis
              </label>
              <label title="Jumat">
                <input type="checkbox" name="hari_kerja[]" id="friday" value="friday" {if in_array("friday", $hari_kerja)} checked="checked" {/if}>
                Jumat
              </label>
              <label title="Sabtu">
                <input type="checkbox" name="hari_kerja[]" id="saturday" value="saturday" {if in_array("saturday", $hari_kerja)} checked="checked" {/if}>
                Sabtu
              </label>
              <label title="Minggu">
                <input type="checkbox" name="hari_kerja[]" id="sunday" value="sunday" {if in_array("sunday", $hari_kerja)} checked="checked" {/if}>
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
            <input type="radio" name="shift_gantihari" id="shift_gantihari1" value="1" {if $data.shift_gantihari == 1} checked="checked"{/if}>
            Ya
          </label>
          |
          <label>
            <input type="radio" name="shift_gantihari" id="shift_gantihari2" value="0" {if $data.shift_gantihari == 0} checked="checked"{/if}>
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
            <input type="radio" name="is_lembur" id="is_lembur" value="1" {if $data.is_lembur == 1} checked="checked"{/if} />
            Ya
          </label>
          |
          <label>
            <input type="radio" name="is_lembur" id="is_lembur" value="0" {if $data.is_lembur == 0} checked="checked"{/if} />
            Tidak
          </label>
        </div>
        </div>
      </div>

      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/shiftkerja', 'Data Shift Kerja')" title="View Data"><i class="fa fa-list"></i></button>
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
    {$insertby = json_decode($data.insertby, true)}
    {$updateby = json_decode($data.updateby, true)}
    <div class="text-info">Insert by : {$insertby['by']} on {$insertby['on']} </div>
    <div class="text-info">Update by : {$updateby['by']} on {$updateby['on']} </div>
  </div>
</form>
<script src="{$baseurl}/assets/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<link href="{$baseurl}/assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css" />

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
    url : '{$baseurl}/shiftkerja/query-update',	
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
