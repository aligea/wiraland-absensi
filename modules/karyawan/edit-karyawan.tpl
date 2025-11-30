<div class="page-header">
  <h3>Edit Data Karyawan</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/karyawan/validate">
<input type="hidden" id="id" name="id" value="{$data.id}" />
  <div class="nav-tabs-custom">  
    <ul class="nav nav-tabs" id="myTab">
      <li class="active"><a href="#tab-utama">Umum</a></li>
      <li><a href="#tab-pribadi">Personal</a></li>
      <li><a href="#tab-lainnya">Lainnya</a></li>
    </ul>
    
    <div class="tab-content">
      <div class="tab-pane active" id="tab-utama">
        <div class="row">
          <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="kodekaryawan">Kode Karyawan <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="kodekaryawan" id="kodekaryawan" placeholder="" class="validate[required, maxSize[10]] form-control" maxlength="10" value="{$data.kodekaryawan}" readonly="readonly" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="nama">Nama <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="nama" id="nama" placeholder="" class="validate[required] form-control" value="{$data.nama}" />
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-md-4" for="jkelamin">Jenis Kelamin</label>
        <div class="col-md-8">

        <div class="radio">
          <label>
            <input type="radio" name="jkelamin" value="1" {if $data.jkelamin == 1 }checked{/if}>
            Pria
          </label>
          |
          <label>
            <input type="radio" name="jkelamin" value="0" {if $data.jkelamin == 0 }checked{/if}>
            Wanita
          </label>
        </div>
        </div>
      </div>
  
      <div class="form-group">
        <label class="control-label col-md-4" for="tgl_lahir">Tgl. Lahir <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
        <div class="row">
          <div class="col-xs-8">
          <div class="input-group">
          <input type="text" name="tgl_lahir" id="tgl_lahir" placeholder="Format : dd-mm-yyyy" class="validate[required] form-control datepicker" value="{date('d-m-Y', strtotime($data.tgl_lahir))}" />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tgl_lahir').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>
          </div>
          <div class="col-xs-4"><div class="form-control"><b id="umur"></b></div></div>
        </div>
        </div>
      </div>
     
      <div class="form-group">
        <label class="control-label col-md-4" for="telp">Telp. <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="telp" id="telp" placeholder="" class="validate[required] form-control" value="{$data.telp}" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="alamat">Alamat <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <textarea id="alamat" name="alamat" class="form-control validate[required]">{$data.alamat}</textarea>
        </div>
      </div>
          </div>
          <div class="col-md-6">

      <div class="form-group">
        <label class="control-label col-md-4" for="id_company">Pilih Company <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <select id="id_company" name="id_company" class="form-control validate[required] ">
          {foreach from=$companyuser item=company}
          	<option value="{$company.id}" {if $company.id == $companykaryawan.id_company} selected="selected"{/if}>{$company.kode}-{$company.nama}</option>
          {/foreach}  
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="id_company">Pilih Divisi <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <select id="id_divisi" name="id_divisi" class="form-control validate[required] select_chosen">
          {foreach from=$datadivisi item=divisi}
          	<option value="{$divisi.id}" {if $divisi.id == $companykaryawan.id_divisi} selected="selected"{/if}>{$divisi.kode}-{$divisi.nama}</option>
          {/foreach}  
          </select>
        </div>
      </div>
    
      <div class="form-group">
        <label class="control-label col-md-4" for="id_jabatan">Pilih Jabatan <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <select id="id_jabatan" name="id_jabatan" class="form-control validate[required] select_chosen">
          {foreach from=$datajabatan item=jabatan}
          	<option value="{$jabatan.id}" {if $jabatan.id == $companykaryawan.id_jabatan} selected="selected"{/if}>{$jabatan.kode}-{$jabatan.nama}</option>
          {/foreach}  
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="id_shift">Pilih Shift Kerja <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <select id="id_shift" name="id_shift" class="form-control validate[required] select_chosen">
          {foreach from=$datashiftkerja item=shiftkerja}  
            <option value="{$shiftkerja.id}" {if $shiftkerja.id == $companykaryawan.id_shift}selected="selected"{/if}>{$shiftkerja.namashift} / {date('H:i', strtotime($shiftkerja.jam_masuk))} - {date('H:i', strtotime($shiftkerja.jam_pulang))}</option>
          {/foreach}  
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="upah_perhari">Upah Per Hari <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="upah_perhari" id="upah_perhari" value="{$data.upah_perhari}" class="validate[required] form-control angka" />
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="upah_lemburperjam">Upah Lembur per Jam <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="upah_lemburperjam" id="upah_lemburperjam" value="{$data.upah_lemburperjam}" class="validate[required] form-control angka" />
          </select>
        </div>
      </div>


          </div>
        </div>
      </div>

      <div class="tab-pane" id="tab-pribadi">
        <div class="row">
          <div class="col-md-6">

      <div class="form-group">
        <label class="control-label col-md-4" for="noktp">No KTP</label>
        <div class="col-md-8">
          <input type="text" name="noktp" id="noktp" placeholder="" value="{$data.noktp}" class="form-control" />
        </div>
      </div>


      <div class="form-group">
        <label class="control-label col-md-4" for="agama">Agama</label>
        <div class="col-md-8">
          <select id="agama" name="agama" class="form-control">
            <option value="">-Pilih-</option>
            {foreach from=$data_agama item=agama}
              <option value="{$agama}" {if $data.agama == $agama } selected="selected" {/if}>{$agama}</option>
            {/foreach}
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-md-4" for="status_menikah">Status</label>
        <div class="col-md-8">
          <select id="status_menikah" name="status_menikah" class="form-control">
            <option value="">-Pilih-</option>
            <option value="1" {if $data.status_menikah == 1} selected="selected"{/if}>Sudah Menikah</option>
            <option value="0" {if $data.status_menikah == 0} selected="selected"{/if}>Belum Menikah</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-md-4" for="jml_tanggungan">Jumlah Tanggungan</label>
        <div class="col-md-8">
          <input type="text" name="jml_tanggungan" id="jml_tanggungan" placeholder="" value="{$data.jml_tanggungan}" class="form-control angka" />
        </div>
      </div>
          </div>
          <div class="col-md-6">


      <div class="form-group">
        <label class="control-label col-md-4" for="imgktp">Scan KTP</label>
        <div class="col-md-8">
          <div class="input-group">
          <input type="text" name="imgktp" id="imgktp" class="form-control" placeholder="Url Gambar" value="{str_replace('[baseurlroot]', $baseurl, $data.imagektp)}"  onchange="document.getElementById('view-imgktp').src = this.value;"/>
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="browseImage('imgktp')"><i class="fa fa-folder-open"></i></button>
          </span>
          </div>
          <img id="view-imgktp" src="{str_replace('[baseurlroot]', $baseurl, $data.imagektp)}" class="img-responsive img-thumbnail thumbnail" style="width:170px;height:120px;" />
        </div>
      </div>


          </div>


        </div>
      </div>




      
      <div class="tab-pane" id="tab-lainnya">
        <div class="row">
          <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="tgl_masuk">Tgl. mulai kerja <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
        <div class="row">
          <div class="col-xs-8">
          <div class="input-group">
          <input type="text" name="tgl_masuk" id="tgl_masuk" placeholder="Format : dd-mm-yyyy" class="validate[required] form-control datepicker" value="{date('d-m-Y', strtotime($data.tgl_masuk))}" />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tgl_masuk').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>
          </div>
          <div class="col-xs-4"></div>
        </div>
        </div>
      </div>
      
      <div class="form-group">
        <label class="control-label col-md-4" for="status">Status</label>
        <div class="col-md-8">

        <div class="radio">
          <label>
            <input type="radio" name="status" id="status1" value="1" {if $data.status == 1} checked="checked"{/if}>
            Aktif
          </label>
          |
          <label>
            <input type="radio" name="status" id="status2" value="0" {if $data.status == 0} checked="checked"{/if}>
            Non Aktif
          </label>
        </div>

        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="tgl_berhenti">Tgl. berhenti kerja</label>
        <div class="col-md-8">
        <div class="row">
          <div class="col-xs-8">
          <div class="input-group">
          <input type="text" name="tgl_berhenti" id="tgl_berhenti" placeholder="Format : dd-mm-yyyy" class="validate[required] form-control datepicker"  value="{if $data.tgl_berhenti != ''} {date('d-m-Y', strtotime($data.tgl_berhenti))} {/if}" />
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tgl_berhenti').focus();"><i class="fa fa-calendar"></i></button>
          </span>
          </div>
          </div>
          <div class="col-xs-4"></div>
        </div>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="blacklist">BlackList</label>
        <div class="col-md-8">

        <div class="radio">
          <label>
            <input type="radio" name="blacklist" id="blacklist1" value="1" {if $data.blacklist == 1} checked="checked"{/if}>
            Ya
          </label>
          |
          <label>
            <input type="radio" name="blacklist" id="blacklist2" value="0"  {if $data.blacklist == 0} checked="checked"{/if}>
            Tidak
          </label>
        </div>

        </div>
      </div>
     
      <div class="form-group">
        <label class="control-label col-md-4" for="keterangan">Keterangan</label>
        <div class="col-md-8">
          <textarea id="keterangan" name="keterangan" class="form-control">{$data.keterangan}</textarea>
        </div>
      </div>
          </div>
          
          <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="images">Foto <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <div class="input-group">
          <input type="text" name="images" id="images" class="validate[required] form-control" placeholder="Url Gambar"  onchange="document.getElementById('view-images').src = this.value;" value="{str_replace('[baseurlroot]', $baseurl, $data.images)}"/>
          <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="browseImage('images')"><i class="fa fa-folder-open"></i></button>
          </span>
          </div>
          <img id="view-images" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" src="{str_replace('[baseurlroot]', $baseurl, $data.images)}" />
        </div>
      </div>
          </div>
        </div>
      </div>
    
    </div>
  </div>  
 
   <div class="box-footer">
    <div class="form-group" align="right">
      <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/karyawan', 'Data Karyawan')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>        
   </div>
  <div>
    {$insertby = json_decode($data.insertby, true)}
    {$updateby = json_decode($data.updateby, true)}
    <div class="text-info">Insert by : {$insertby['by']} on {$insertby['on']} </div>
    <div class="text-info">Update by : {$updateby['by']} on {$updateby['on']} </div>
  </div>
</form>
<style>
.tab-content{
overflow:hidden;
}
.nav-tabs{
border:1px thin #000;;
}
</style>
<script>
  $('#myTab a').click(function(e) {
	e.preventDefault();
	$(this).tab('show');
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
  $('#id_company').change(function(){
  	loadDivisi();
	loadJabatan();
  });
  $('#tgl_lahir').change(function(){
    hitungUmur();
  });
  $('input[type=radio][name=status]').change(cekStatusKerja);
  hitungUmur();
  initDivisi(1);
  cekStatusKerja();
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '{$baseurl}/karyawan/query-update',	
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

function loadDivisi(){
  var id_company = $('#id_company').val();
  var divisi = JSON.parse(sessionStorage['divisi']);
  var kodeitemOption = "";
  $.each(divisi, function(key, value){
  	if(value.id_company == id_company){
	  kodeitemOption += '<option value="'+value.id+'">'+value.kode+' - '+value.nama+'</option>';
	}
  });
  $('#id_divisi').html(kodeitemOption);
  $('#id_divisi').chosen({
  	search_contains : true
  });
  $('#id_divisi').trigger('chosen:updated');
  $('#id_divisi').trigger('chzn:updated');
}
function loadJabatan(){
  var id_company = $('#id_company').val();
  var divisi = JSON.parse(sessionStorage['jabatan']);
  var kodeitemOption = "";
  $.each(divisi, function(key, value){
  	if(value.id_company == id_company){
	  kodeitemOption += '<option value="'+value.id+'">'+value.kode+' - '+value.nama+'</option>';
	}
  });
  $('#id_jabatan').html(kodeitemOption);
  $('#id_jabatan').chosen({
  	search_contains : true
  });
  $('#id_jabatan').trigger('chosen:updated');
  $('#id_jabatan').trigger('chzn:updated');
}
function initDivisi(id){
	id = parseInt(id);
  var formElm = $("#inputform");
  $.ajax({
    url : '{$baseurl}/karyawan/all-divisi',	
    type:'POST',
	data : $(formElm).serialize(),
	beforeSend : function(){
	  disableThisForm(formElm);
	},
	complete : function(){
	  activateThisForm(formElm);
	  initJabatan(1);
	},
	error : function(response){
	  toastr["error"](response.statusText);
	},
	success: function(response){
	  var result = $.parseJSON(response);
	  sessionStorage['divisi'] = JSON.stringify(result);
	  if(id ==0){
	    loadDivisi();
	  }
	  
	}
  });
}

function initJabatan(id){
id = parseInt(id);
			
  var formElm = $("#inputform");
  $.ajax({
    url : '{$baseurl}/karyawan/all-jabatan',	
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
	  sessionStorage['jabatan'] = JSON.stringify(result);
	  if(id==0){
	    loadJabatan();
	  }
	}
  });
}
function hitungUmur() {
	var a = $('#tgl_lahir').val().split("-");
	//var b = todate.split("-");

	var fromdate = a[2] + "/" + a[1] + "/" + a[0];
	//var todate = b[0] + "/" + b[1] + "/" + b[2];

	var todate = new Date();

	var age = [], 
	fromdate = new Date(fromdate), 
	y = [todate.getFullYear(), fromdate.getFullYear()], 
	ydiff = y[0] - y[1], 
	m = [todate.getMonth(), 
	fromdate.getMonth()], 
	mdiff = m[0] - m[1], 
	d = [todate.getDate(), 
	fromdate.getDate()], 
	ddiff = d[0] - d[1];

	if (mdiff < 0 || (mdiff === 0 && ddiff < 0)){
		--ydiff;
	}
		
	if (mdiff < 0){
		mdiff += 11;
	}
		
	if (ddiff < 0) {
		fromdate.setMonth(m[1] + 1, 0);
		ddiff = fromdate.getDate() - d[1] + d[0]; --mdiff;
	}
	if (ydiff > 0){
		age.push(ydiff + ' year' + (ydiff > 1 ? 's ' : ' '));
	}
	if (mdiff > 0){
		age.push(mdiff + ' month' + (mdiff > 1 ? 's' : ''));
	}	
	if (ddiff > 0){
		age.push(ddiff + ' day' + (ddiff > 1 ? 's' : ''));
	}	
	if (age.length > 1){
		age.splice(age.length - 1, 0, ' and ');
	}	
	
	
	$('#umur').html(ydiff+' tahun');
}
function cekStatusKerja(){
	var cek = $('input[name=status]:checked', '#inputform').val()
	if(cek == 1){
	  $('#tgl_berhenti').attr('disabled', 'disabled');
	  $('#tgl_berhenti').val('');
	}else{
	  $('#tgl_berhenti').removeAttr('disabled', 'disabled');
	}
	//console.log($('input[name=status]:checked', '#inputform').val());
}
</script>
