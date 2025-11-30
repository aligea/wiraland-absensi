<div class="page-header">
  <h3>Tambah data pembayaran gaji</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/divisi/validate">
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="id_company">Pilih Company <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <select id="id_company" name="id_company" class="form-control validate[required] ">
          {foreach from=$datacompany item=company}
            <option value="{$company.id}">{$company.kode}-{$company.nama}</option>
          {/foreach}  
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="tanggal">Tanggal</label>
        <div class="col-md-8">
          <div class="input-group">
            <input type="text" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" class="validate[required] form-control datepicker" value="{date('d-m-Y')}"  />
            <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tanggal').focus();"><i class="fa fa-calendar"></i></button>
            </span> </div>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="kode">Kode transaksi</label>
        <div class="col-md-8">
          <input type="text" name="kode" id="kode" class="validate[required] form-control "  />
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="keterangan">Keterangan</label>
        <div class="col-md-8">
          <textarea id="keterangan" name="keterangan" class="form-control"></textarea>
        </div>
      </div>
      <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/divisi', 'Data Divisi / Sub Proyek')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
  
    
  <div class="table-responsive">
  <button class="btn btn-info" type="button"><i class="fa fa-plus"></i> detail penggajian karyawan</button>
  <button class="btn btn-warning" type="button" onclick="setting_payroll()"><i class="fa fa-cog"></i> setting penggajian</button>  
    <table class="table table-hover table-bordered table-condensed">
      <thead>
        <tr>
          <th width="10">No.</th>
          <th>Karyawan</th>
          <th>Periode Kerja</th>
          <th>Total Hari</th>
          <th>Total lembur</th>
          <th>Upah  @hari</th>
          <th>Total Upah lembur</th>
          <th>Total upah take home</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1.</td>
          <td>E-001 Ali Bangun Gea</td>
          <td>2015/11/23 - 2015/11/28</td>
          <td class="text-right">5.5</td>
          <td class="text-right">2 jam 32 menit</td>
          <td class="text-right">80,000</td>
          <td class="text-right">60,000</td>
          <td class="text-right">500,000</td>
          <td>
          	<button class="btn btn-xs btn-warning" type="button" title="Edit"><i class="fa fa-pencil"></i></button>
          	<button class="btn btn-xs btn-danger" type="button" title="Hapus"><i class="fa fa-close"></i></button>
          </td>
        </tr>
        <tr>
          <td>2.</td>
          <td>E-002 Hj. Sulaiman</td>
          <td>2015/11/23 - 2015/11/28</td>
          <td class="text-right">5.5</td>
          <td class="text-right">2 jam 32 menit</td>
          <td class="text-right">80,000</td>
          <td class="text-right">60,000</td>
          <td class="text-right">500,000</td>
          <td>
          	<button class="btn btn-xs btn-warning" type="button" title="Edit"><i class="fa fa-pencil"></i></button>
          	<button class="btn btn-xs btn-danger" type="button" title="Hapus"><i class="fa fa-close"></i></button>
          </td>
        </tr>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="7" class="text-right">Total :</td>
          <td class="text-right">1,000,000</td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
</form>

<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content box">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Setting upah</h4>
      </div>
      <div class="modal-body">
<form class="form-horizontal" id="inputform_setting" name="inputform_setting" method="post" action="javascript:return false;">
<table class="">

</table>
</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="eksekusiForm()">Submit</button>
      </div>
    
    <div class="overlay" id="loader-modal" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
    </div>
  </div>

</div>
<script>
function setting_payroll(){
	$('#myModal').modal('show');
}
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
    url : '{$baseurl}/logabsensi/query-insert',	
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
		var temp = $('input[name=status]:checked', '#inputform').val()
		$(formElm)[0].reset();
		$('#'+temp).attr('checked',true);
		
		//-- sesuaikan dengan jam sekarang	
		var waktu_server = $('#waktu_server').html();
		var jammenitdetik = waktu_server.substring(waktu_server.length -8);
		var jammenit = jammenitdetik.substring(0,5);
		$('#log_waktu').val(jammenit);
		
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
