<div class="page-header">
  <h3>PEMBAYARAN GAJI <!--<span id="wizard-title">(Step 1 of 3)</span>--></h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/divisi/validate">
<div class="wizard-form" id="step-1">  
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="id_company">Pilih Company <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <select id="id_company" name="id_company" class="form-control validate[required] ">
          {foreach from=$companyuser item=company}
            <option value="{$company.id}">{$company.kode}-{$company.nama}</option>
          {/foreach}  
          </select>
        </div>
      </div>
   
        <div class="form-group">
            <label for="id_divisi" class="control-label col-md-4">Rentang tanggal <span class="text-danger">(*)</span></label>
            <div class="col-md-8">
              <div class="row">
                <div class="col-xs-6">
                  <div class="input-group">
                  <input type="text" class="form-control datepicker" name="tglmulai" id="tglmulai" title="Tanggal mulai" placeholder="Tgl.Mulai (dd-mm-yyyy)" data-prompt-position="topLeft">
                  <span class="input-group-btn">
                    <button onclick="$('#tglmulai').focus();" class="btn btn-default btn-flat" type="button"><i class="fa fa-calendar"></i></button>
                  </span>
                  </div>
                </div>
                <div class="col-xs-6">
                  <div class="input-group">
                  <input type="text" class="form-control datepicker " name="tglakhir" id="tglakhir" title="Tanggal akhir" placeholder="Tgl.Akhir (dd-mm-yyyy)" data-prompt-position="topLeft">
                  <span class="input-group-btn">
                    <button onclick="$('#tglakhir').focus();" class="btn btn-default btn-flat" type="button"><i class="fa fa-calendar"></i></button>
                  </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="keterangan">Keterangan</label>
        <div class="col-md-8">
          <textarea id="keterangan" name="keterangan" class="form-control"></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="tanggal">Tanggal <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <div class="input-group">
            <input type="text" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" class="validate[required] form-control datepicker" value="{date('d-m-Y')}"  />
            <span class="input-group-btn">
            <button type="button" class="btn btn-default btn-flat" onclick="$('#tanggal').focus();"><i class="fa fa-calendar"></i></button>
            </span> </div>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="kode">Kode transaksi <span class="text-danger">(*)</span></label>
        <div class="col-md-8">
          <input type="text" name="kode" id="kode" class="validate[required] form-control " readonly="readonly"  />
        </div>
      </div>
      
      
      <div class="box-footer" align="right">
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/payroll', 'Data Penggajian')" title="View Data"><i class="fa fa-arrow-left"></i> Kembali ke data penggajian</button>
        <button type="button" class="btn btn-default" onclick="goto_step3()">Selanjutnya <i class="fa fa-arrow-right"></i></button>
      </div>
      
    </div>
  </div>
</div>

<!--
<div class="wizard-form" id="step-2">
	<div class="row">
    	<div class="col-xs-6">
        	<dl class="dl-horizontal">
              <dt>Proyek :</dt>
              <dd class="header_proyek">AMB</dd>
              
              <dt>Periode Penggajian :</dt>
              <dd class="header_periode">12-01-2015 sampai 12-01-2015</dd>
            </dl>
        </div>
        <div class="col-xs-6">
        	<dl class="dl-horizontal">
              <dt>Tanggal :</dt>
              <dd class="header_tanggal">AMB</dd>
              
              <dt>Kode referensi :</dt>
              <dd class="header_kode">P.AMB/16/01/01</dd>
            </dl>        
        </div>
    </div>
    
  <div class="table-responsive">
  	<table class="table table-bordered table-hover">
  	<thead>
      <tr>
    	<th width="10">No.</th>
        <th>Divisi</th>
        <th>Jabatan</th>
        <th>Jumlah Karyawan</th>
        <th>Upah kerja per hari</th>
        <th>Upah Lembur per jam</th>
      </tr>
    </thead>
    <tbody>
      <tr>
      	<td>1.</td>
        <td>Kanstin Jalan Masuk</td>
        <td>Tukang Kayu</td>
        <td class="text-right">2</td>
        <td><input type="text" class="validate[required] form-control angka" name="upahkerja[][]" id="upahkerja_1_2" placeholder="Upah kerja Kanstin Jalan Masuk-Tukang Kayu" title="Upah kerja Kanstin Jalan Masuk-Tukang Kayu"  /></td>
        <td><input type="text" class="validate[required] form-control angka" name="updahlembur[][]" id="upahlembur_1_3" placeholder="Upah lembur Kanstin Jalan Masuk-Tukang Kayu" title="Upah lembur Kanstin Jalan Masuk-Tukang Kayu"   /></td>
      </tr>
    </tbody>
    <tfoot>
      <tr>
    	<td colspan="3" class="text-right">Total Karyawan</td>
        <td class="text-right" id="total_karyawan">20</td>
        <td colspan="2">&nbsp;</td>
      </tr>
    </tfoot>
  </table>
  </div>
      
      <div class="box-footer" align="right">
      	<button type="button" class="btn btn-default" onclick="goto_step1()"><i class="fa fa-arrow-left"></i> Proses sebelumnya</button>
        <button type="button" class="btn btn-default" onclick="goto_step3()">Selanjutnya <i class="fa fa-arrow-right"></i></button>
      </div>
</div>
-->

<div class="wizard-form" id="step-3">
	<div class="row">
    	<div class="col-xs-6">
        	<dl class="dl-horizontal">
              <dt>Proyek :</dt>
              <dd class="header_proyek">AMB</dd>
              
              <dt>Periode Penggajian :</dt>
              <dd class="header_periode">12-01-2015 sampai 12-01-2015</dd>
            </dl>
        </div>
        <div class="col-xs-6">
        	<dl class="dl-horizontal">
              <dt>Tanggal :</dt>
              <dd class="header_tanggal">AMB</dd>
              
              <dt>Kode referensi :</dt>
              <dd class="header_kode">P.AMB/16/01/01</dd>
            </dl>        
        </div>
    </div>
  <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th width="10">No.</th>
            <th>Divisi</th>
            <th>Jabatan</th>
            <th>Karyawan</th>
            <th title="Upah kerja per hari">U.K.P.H</th>
            <th title="Upah Lembur per jam">U.L.P.J</th>
            <th title="Total Durasi Kerja">T.D.K</th>
            <th title="Total Durasi Lembur">T.D.L</th>
            <th title="Total Upah Lembur">T.U.L</th>
            <th title="Total Gaji Take Home">T.G.T.H</th>
          </tr>
        </thead>
        <tbody>
          <tr class="clickable_detail" id_karyawan="2" title="Klik untuk melihat detail penggajian karyawan ini.">
            <td>1.</td>
            <td>Kanstin Jalan Masuk</td>
            <td>Tukang Kayu</td>
            <td>K112-Ruphita Ruth Mamiuri</td>
            <td class="text-right">90,000</td>
            <td class="text-right">35,000</td>
            <td class="text-right">6 hari</td>
            <td class="text-right">1 jam, 5 menit</td>
            <td class="text-right">32,500</td>
            <td class="text-right">362,500</td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="9" class="text-right">Total penggajian</td>
            <td class="text-right" id="total_penggajian">80,000,000</td>
          </tr>
        </tfoot>
      </table>
  </div>    
      <div class="box-footer" align="right">
        <button type="button" class="btn btn-default" onclick="goto_step1()"><i class="fa fa-arrow-left"></i> Proses sebelumnya</button>
        <button type="button" class="btn btn-primary" onclick="submitPenggajian()"><i class="fa fa-check"></i> Eksekusi penggajian ini.</button>
      </div>
</div>

</form>

<style>
.clickable_detail{
cursor:pointer;
}
</style>

<!-- Modal -->
<div id="tempatmodal"></div>

<div class="modal fade" id="modalGaji" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content box">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Detail Gaji</h4>
      </div>
      <div class="modal-body">
        <!-- detail gaji -->


        <div class="item-post" id="">
          <div class="row">
            <div class="col-xs-8">
              <div class="row" >


                <div class="col-xs-3" style="padding-top:20px;"><img src="{$baseurl}/image/resize?h=100&w=100&file=[baseurlroot]/images/pasphoto1.jpg" class="img-responsive" /></div>
                <div class="col-xs-9">
                  <h3>ARTA MEGA BIZPARK</h3>
                  <div class="baris">
                    <span class="kolom1">Kode Karyawan</span> 
                    <span class="kolom2">: K122</span>
                  </div>
                  <div class="baris">
                    <span class="kolom1">Nama</span> 
                    <span class="kolom2">: Eka Yuniar Rahayu</span>
                  </div>
                  <div class="baris">
                    <span class="kolom1">Jam kerja</span> 
                    <span class="kolom2">: Pagi-Sore (Senin-Sabtu) [08:30 - 17:00]</span>
                  </div>
                
                </div>
              </div>
            </div>
            <div class="col-xs-4">
              <h3>SLIP GAJI</h3>
                  <div class="baris">
                    <span class="kolom1">Tanggal :</span> 
                    <span class="header_tanggal">{date('d-M-y', strtotime('2016-01-16'))}<!--[tanggal keluar gaji]--></span>
                  </div>
                  <div class="baris">
                    <span class="kolom1">Referensi :</span> 
                    <span class="header_kode">P.16/I/01 <!--[kode penggajian]--></span>
                  </div>
                  <div class="baris">
                    <span class="kolom1">Total :</span> 
                    <span class="kolom2">Rp 362,500</span>
                  </div>
            </div>
          </div>
          <div class="row">
            <div class="col-xs-12">
              <div class="clearfix">
                <hr>
              </div>
              <div class="table-responsive">
             

                <table class="table table-condensed table-bordered">
                <thead>
                  <tr>
                    <th>Hari</th>
                    <th>Tanggal</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Durasi Lembur</th>
                    <th>Upah Lembur</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>{namahari_indo('2016-01-09')}</td>
                    <td>{date('d-M-y', strtotime('2016-01-09'))}</td>
                    <td class="text-right">-</td>
                    <td class="text-right">-</td>
                    <td class="text-right">0</td>
                    <td class="text-right">0</td>
                    <td>Tidak Hadir</td>
                    <td>-</td>
                    <td class="text-right">Rp 0</td>
                  </tr>
                  <tr>
                    <td>{namahari_indo('2016-01-15')}</td>
                    <td>{date('d-M-y', strtotime('2016-01-15'))}</td>
                    <td class="text-right">08:25</td>
                    <td class="text-right">14:00</td>
                    <td class="text-right">0</td>
                    <td class="text-right">0</td>
                    <td>Hadir</td>
                    <td>Pulang lebih awal</td>
                    <td class="text-right">Rp 60,000</td>
                  </tr>
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="8" class="text-right">Total</td>
                    <td class="text-right">Rp. 362,500</td>
                  </tr>
                </tfoot>
                </table>


              </div>
              <div class="text-right" style="font-size:9px;font-style:italic;">Dicetak pada : {date('Y-m-d H:i:s')}</div>
            </div>
          </div>
        </div>





      </div>    
      <div class="overlay" id="loader-modal" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
    </div>
  </div>
</div>

<script>
function detailgaji(id){
	$('#modalGaji'+id).modal('show');
}

</script>


<script>
function init_header(){
	$('.header_proyek').html($('#id_company option:selected').text());
	$('.header_tanggal').html($('#tanggal').val());
	$('.header_kode').html($('#kode').val());
	$('.header_periode').html($('#tglmulai').val()+' sampai '+$('#tglakhir').val());
}
function goto_step1(){
	$('.wizard-form').slideUp('fast');
	$('#loader-form').show();
	$('#wizard-title').html('(Step 1 of 3)');
	$('#step-1').slideDown('fast');
	$('#loader-form').hide();
	$('html, body').animate({
		  	scrollTop:0
		  }, 'fast');
}
function validate_input(){
	var elmData = $('.validate[required]');
	$.each(elmData, function(elm){
		if($(elm).val() == ''){
			return false;
		}
	});
	return true;
}
function validate_step1(){
	if($('#tanggal').val() == ''){
		toastr["error"]("Harap isi tanggal.");
		return false;
	}
	if($('#kode').val() == ''){
		toastr["error"]("Harap isi kode transaksi.");
		return false;
	}
	if($('#tglmulai').val() == ''){
		toastr["error"]("Harap isi range tanggal.");
		return false;
	}
	if($('#tglakhir').val() == ''){
		toastr["error"]("Harap isi range tanggal.");
		return false;
	}
	return true;
}

function submitPenggajian(){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }
  var formElm = $('#inputform');
  $.ajax({
    url : '{$baseurl}/payroll/submit',	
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
	    alert('Penggajian berhasil di eksekusi.');
		ajaxpage('{$baseurl}/payroll', 'Data Penggajian');		
	  }else{
	  	toastr["error"](response);
	  }
	  
	}
  });
}
function goto_step2(){
  if(!validate_step1()){
  	return;
  }
  init_header();

  $.ajax({
    url : '{$baseurl}/payroll/step2',	
    type:'POST',
	data : $('#inputform').serialize(),
	beforeSend : function(){
	  $('.wizard-form').slideUp('fast');
	  $('#loader-form').show();
	},
	error : function(response){
	  toastr["error"](response.statusText);
	  goto_step1();
	},
	success: function(response){
	  var result = $.parseJSON(response);
	  var tbody = $('#step-2 table tbody');
	  var nomor = 1;
	  var jumlah_karyawan = 0;
	  tbody.html(''); 
	  $.each(result, function(key, value){
	  	var tr = document.createElement('tr');
		tr.id = 'row_'+value.id_divisi+'_'+value.id_jabatan;
		
		tr.innerHTML += '<td>'+nomor+'.</td>';
		tr.innerHTML += '<td>'+value.nama_divisi+'</td>';
		tr.innerHTML += '<td>'+value.nama_jabatan+'</td>';
		tr.innerHTML += '<td class="text-right">'+value.total_karyawan+'</td>';
		tr.innerHTML += '<td><input type="text" class="validate[required] form-control angka" name="upahkerja['+value.id_divisi+']['+value.id_jabatan+']" id="upahkerja_'+value.id_divisi+'_'+value.id_jabatan+'" placeholder="Upah kerja '+value.nama_divisi+'-'+value.nama_jabatan+'" title="Upah kerja '+value.nama_divisi+'-'+value.nama_jabatan+'"  /></td>';
		tr.innerHTML += '<td><input type="text" class="validate[required] form-control angka" name="upahlembur['+value.id_divisi+']['+value.id_jabatan+']" id="upahlembur_'+value.id_divisi+'_'+value.id_jabatan+'" placeholder="Upah lembur '+value.nama_divisi+'-'+value.nama_jabatan+'" title="Upah lembur '+value.nama_divisi+'-'+value.nama_jabatan+'"   /></td>';
		jumlah_karyawan += parseInt(value.total_karyawan);
		nomor += 1;
		tbody.append(tr);
		initApp();
	  });
	  $('#total_karyawan').html(jumlah_karyawan);
	  
	  $('#wizard-title').html('(Step 2 of 3)');
	  $('#step-2').slideDown('fast');
	  $('#loader-form').hide();
	}
  });
}

function backto_step2(){
	$('.wizard-form').slideUp('fast');
	$('#loader-form').show();
	$('#wizard-title').html('(Step 2 of 3)');
	$('#step-2').slideDown('fast');
	$('#loader-form').hide();
}
function goto_step3(){
  if(!validate_step1()){
  	return;
  }
  init_header();

  $.ajax({
    url : '{$baseurl}/payroll/step3',	
    type:'POST',
	data : $('#inputform').serialize(),
	beforeSend : function(){
	  $('.wizard-form').slideUp('fast');
	  $('#loader-form').show();
	},
	error : function(response){
	  toastr["error"](response.statusText);
	  goto_step2();
	},
	success: function(response){
	  var result = $.parseJSON(response);
	  var tbody = $('#step-3 table tbody');
	  var nomor = 1;
	  var total_penggajian = 0;

	  tbody.html(''); 
	  $.each(result, function(key, value){
	  	var tr = document.createElement('tr');
  		tr.id = 'row_'+value.id_divisi+'_'+value.id_jabatan;
  		tr.setAttribute('class', 'clickable_detail');
      tr.setAttribute('id_karyawan', value.id_karyawan);
  		tr.setAttribute('onclick', 'detailgaji('+value.id_karyawan+');');
  		tr.setAttribute('title', 'Klik untuk melihat detail penggajian karyawan ini.');
  		
  		tr.innerHTML += '<td>'+nomor+'.</td>';
  		tr.innerHTML += '<td>'+value.nama_divisi+'</td>';
  		tr.innerHTML += '<td>'+value.nama_jabatan+'</td>';
  		tr.innerHTML += '<td>'+value.kodekaryawan+'-'+value.nama_karyawan+'</td>';
  		tr.innerHTML += '<td class="text-right">'+numeral(value.ukph).format('0,0')+'</td>';
  		tr.innerHTML += '<td class="text-right">'+numeral(value.ulpj).format('0,0')+'</td>';
  		tr.innerHTML += '<td class="text-right">'+numeral(value.tdk).format('0,0')+'</td>';
  		tr.innerHTML += '<td class="text-right">'+numeral(value.tdl).format('0,0')+'</td>';
  		tr.innerHTML += '<td class="text-right">'+numeral(value.tul).format('0,0')+'</td>';
  		tr.innerHTML += '<td class="text-right">'+numeral(value.tgth).format('0,0')+'</td>';

  		nomor += 1;
  		total_penggajian += value.tgth;
  		tbody.append(tr);
  		initApp();
		
	  });

    var modal = $('#tempatmodal');
    var modal_content = '';
    var no_referensi = document.getElementById("kode").value;
    var company = $('#id_company option:selected').text();
    nomor = 1;

    modal.html('');
    $.each(result, function(key, value){
      modal_content += '<div class="modal fade" id="modalGaji'+value.id_karyawan+'" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"><div class="modal-dialog modal-lg" role="document"><div class="modal-content box"><div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button><h4 class="modal-title" id="myModalLabel">Detail Gaji</h4></div><div class="modal-body"><div class="item-post" id=""><div class="row"><div class="col-xs-8"><div class="row" >';

      modal_content += '<div class="col-xs-3" style="padding-top:20px;"><img src="{$baseurl}/image/resize?h=100&w=100&file='+value.poto_karyawan+'" class="img-responsive" /></div><div class="col-xs-9"><h3>'+company+'</h3><div class="baris"><span class="kolom1">Kode Karyawan</span><span class="kolom2">: '+value.kodekaryawan+'</span></div><div class="baris"><span class="kolom1">Nama</span><span class="kolom2">: '+value.nama_karyawan+'</span></div><div class="baris"><span class="kolom1">Jam kerja</span><span class="kolom2">: '+value.namashift+' ['+value.jam_masuk+' - '+value.jam_pulang+']</span></div></div></div></div><div class="col-xs-4"><h3>SLIP GAJI</h3><div class="baris"><span class="kolom1">Tanggal :</span><span class="header_tanggal">{date('Y-m-d')}</span></div><div class="baris"><span class="kolom1">Referensi :</span><span class="header_kode">'+no_referensi+'</span></div><div class="baris"><span class="kolom1">Total :</span><span class="kolom2">Rp '+numeral(value.detail.total).format('0,0')+'</span></div></div></div><div class="row"><div class="col-xs-12"><div class="clearfix"><hr></div><div class="table-responsive"><table class="table table-condensed table-bordered"><thead><tr><th>Hari</th><th>Tanggal</th><th>Masuk</th><th>Pulang</th><th>Durasi Lembur</th><th>Upah Lembur</th><th>Status</th><th>Keterangan</th><th>Jumlah</th></tr></thead><tbody>';

                $.each(value.detail.info, function(keydetail, isidetail){
                  var tr = '<tr>';                
                  tr += '<td>'+isidetail.hari+'</td>';
                  tr += '<td>'+isidetail.tanggal+'</td>';
                  tr += '<td class="text-right">'+isidetail.masuk +'</td>';
                  tr += '<td class="text-right">'+isidetail.pulang +'</td>';
                  tr += '<td class="text-right">'+isidetail.durasi_lembur +'</td>';
                  tr += '<td class="text-right">'+numeral(isidetail.upah_lembur).format('0,0') +'</td>';
                  tr += '<td>'+isidetail.status +'</td>';
                  tr += '<td>'+isidetail.keterangan +'</td>';
                  tr += '<td class="text-right">Rp '+numeral(isidetail.jumlahdata).format('0,0') +'</td>';
                  tr += '</td>';

                  modal_content += tr;
                });

      modal_content += '</tbody><tfoot><tr><td colspan="8" class="text-right">Total</td><td class="text-right">Rp.'+numeral(value.detail.total).format('0,0')+'</td></tr></tfoot></table></div></div></div></div></div><div class="overlay" id="loader-modal" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div></div></div></div>';

        modal.append(modal_content);
        initApp();
    })
    
	  $('#total_penggajian').html(numeral(total_penggajian).format('0,0'));
	  
	  $('#wizard-title').html('(Step 3 of 3)');
	  $('#step-3').slideDown('fast');
	  $('#loader-form').hide();
	}
  });
}
$(document).ready(function(){
  goto_step1();
  genKode();
  $('#id_company').change(genKode);
  $('#tanggal').change(genKode);
  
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

function genKode(){
var formElm = $('#inputform');
  $.ajax({
    url : '{$baseurl}/payroll/generate-kode',	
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
	  $('#kode').val(result);
	}
  });
}

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '{$baseurl}/payroll/query-insert',	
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
