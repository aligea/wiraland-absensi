<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/banner/validate">
  <fieldset class="well">
  <p class="f_legend">Add Banner</p>
  <div class="row-fluid">
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="jenis">Jenis/Posisi Banner</label>
        <div class="controls">
          <select name="jenis" id="jenis">
            <option value="atas" selected="selected">Atas (banner utama)</option>
            <option value="bawah">Bawah</option>
            <option value="kiri">Kiri</option>
            <option value="kanan">Kanan</option>
            <option value="tangah">Tengah</option>
          </select>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="title">Nama Banner</label>
        <div class="controls">
          <input type="text" name="title" id="title" placeholder="Tulis nama banner" class="validate[required]" />
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="banner">Gambar banner</label>
        <div class="controls">
          <input type="text" class="form-control validate[required]" id="banner" placeholder="url banner" name="banner" onchange="document.getElementById('view-banner').src = this.value;">
          <a class="btn btn-small" href="javascript:browseImage('banner')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
          <span class="help-block">Ukuran banner yang disarankan adalah: 960x339 pixel</span>
          <a class="cbox_single thumbnail cboxElement"  style="width:320px;height:113px;">
            <img id="view-banner" class="img-responsive img-thumbnail" src="http://www.placehold.it/960x339/EFEFEF/AAAAAA" style="width:320px;height:113px;" />
          </a>
        </div>
      </div>
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('{$baseurl}/banner', 'Data Banner')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
    </div>
    <div class="span6">
    
    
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
    url : '{$baseurl}/banner/query-insert',	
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
		$('#view-banner').attr('src', '');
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

