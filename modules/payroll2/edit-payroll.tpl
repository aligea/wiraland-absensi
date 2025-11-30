<div class="page-header">
  <h3>Edit Data Divisi</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/divisi/validate">
<input type="hidden" name="id" id="id" value="{$data.id}" />
  <div class="row">
    <div class="col-md-6">
      
      <div class="form-group">
        <label class="control-label col-md-4" for="id_company">Pilih Company <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <select id="id_company" name="id_company" class="form-control validate[required]">
          {foreach from=$datacompany item=company}
          	<option value="{$company.id}" {if $company.id == $data.id_company}selected="selected"{/if}>{$company.kode}-{$company.nama}</option>
          {/foreach}  
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="kode">Kode <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="kode" id="kode" placeholder="" class="validate[required, maxSize[10]] form-control" maxlength="10" value="{$data.kode}" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="nama">Nama Divisi <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="nama" id="nama" placeholder="" class="validate[required] form-control" value="{$data.nama}" />
        </div>
      </div>
     
      <div class="form-group">
        <label class="control-label col-md-4" for="keterangan">Keterangan</label>
        <div class="col-md-8">
          <textarea id="keterangan" name="keterangan" class="form-control">{$data.keterangan}</textarea>
        </div>
      </div>
      
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/divisi', 'Data Divisi / Sub Proyek')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
    <div class="col-md-6">
      
      
      
    </div>
  </div>
  <div>
    {$insertby = json_decode($data.insertby, true)}
    {$updateby = json_decode($data.updateby, true)}
    <div class="text-info">Insert by : {$insertby['by']} on {$insertby['on']} </div>
    <div class="text-info">Update by : {$updateby['by']} on {$updateby['on']} </div>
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
    url : '{$baseurl}/divisi/query-update',	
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
