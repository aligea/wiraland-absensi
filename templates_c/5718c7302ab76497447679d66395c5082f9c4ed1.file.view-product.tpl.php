<?php /* Smarty version Smarty-3.0.8, created on 2015-09-23 01:09:01
         compiled from "G:\xampp-apache\xampp-php5.4\htdocs\izystore\adminweb/modules/product/view-product.tpl" */ ?>
<?php /*%%SmartyHeaderCode:224225601993d86bc67-33224413%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5718c7302ab76497447679d66395c5082f9c4ed1' => 
    array (
      0 => 'G:\\xampp-apache\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/product/view-product.tpl',
      1 => 1441699169,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '224225601993d86bc67-33224413',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="row-fluid">
    <div class="span12">
        <h3 class="heading">PRODUCTS <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/img/loader.gif" id="loader" style="display:" /></h3>
        <div id="dt_a_wrapper" class="dataTables_wrapper form-inline" role="grid">
            <form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >
            	<div class="row-fluid">
                  <div class="span12">
                        <select id="category" name="category" class="">
                          <option value="">--All Category--</option>
                        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacategory')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
                          <option value="<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['parentcategory'];?>
<?php echo $_smarty_tpl->tpl_vars['data']->value['name'];?>
</option>
                        <?php }} ?>  
                        </select>
                  </div>
                </div>
                <div class="row-fluid">
                    <div class="span6">
                        <select name="jumlahbaris" size="1" id="jumlahbaris" class="input-small">
                            <option value="25" selected="selected">25</option>
                            <option value="50">50</option>
                            <option value="150">150</option>
                        </select>
                    </div>

                    <div class="span6" align="right">
                        <select name="pilihfilter" class="span3" id="pilihfilter">
                            <option value="" selected="selected">Pilih Filter</option>
                            <option value="A.name">Nama produk</option>

                        </select>
                        <input name="cari" type="text" id="cari" aria-controls="dt_a">
                        <button class="btn" title="Search" onclick="izydata(1);return false"><i class="splashy-zoom"></i></button>
                        <button class="btn" title="Refresh" onclick="$('#pilihfilter').val('');$('#cari').val('');izydata(1);return false;" ><i class="splashy-refresh"></i></button>
                        <button class="btn" title="Add" data-toggle='modal' data-backdrop='static'  onclick="tambahdata()" ><i class="splashy-add"></i></button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered tabelview table-hover table-condensed" id="tabeldata">
                        <thead id="head1">
                            <tr>
                                <th width="1"><input id="checkall-baris" type="checkbox" onchange="$('.check-baris').prop('checked', $(this).prop('checked'));"></th>
                                <th>Category</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th style="width:100px;" >Action</th>
                            </tr>
                        </thead>
                        <tbody id="barisnomor1"></tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="span6">Total : <span id="jumlahdata">0</span> records</div>
                    <div class="span6" align="right">
                        <button class="btn btn-gebo" name="butfirst" id="butfirst">First</button> <button name="butprev" id="butprev" class="btn btn-gebo">Previous</button>
                        Page <input type="text" name="halaman" id="halaman" class="input-mini" value="1" /> / <span class="jumlahhalaman">1</span>
                        <button class="btn btn-gebo" name="butnext" id="butnext">Next</button> <button name="butlast" id="butlast" class="btn btn-gebo">Last</button>

                    </div>
                </div>        
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
$('#category').trigger('chosen:update');
$('#category').change(izydata);
	izydata(0);
	$("#butnext").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		tambahhalaman = parseInt($("#halaman").val()) + 1;
		$("#halaman").val(tambahhalaman);

		if (jumlahhalaman == tambahhalaman) {
			$("#butnext").attr("disabled", "disabled");
			$("#butlast").attr("disabled", "disabled");
			$("#butprev").removeAttr("disabled", "disabled");
			$("#butfirst").removeAttr("disabled", "disabled");
		} else {
			$("#butprev").removeAttr("disabled", "disabled");
			$("#butfirst").removeAttr("disabled", "disabled");
		}
		izydata(1);
		return false;
	});

	$("#butprev").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		kuranghalaman = parseInt($("#halaman").val()) - 1;
		$("#halaman").val(kuranghalaman);

		if (kuranghalaman == 1) {
			$("#butprev").attr("disabled", "disabled");
			$("#butfirst").attr("disabled", "disabled");
			$("#butnext").removeAttr("disabled", "disabled");
			$("#butlast").removeAttr("disabled", "disabled");
		} else {
			$("#butnext").removeAttr("disabled", "disabled");
			$("#butlast").removeAttr("disabled", "disabled");
		}
		izydata(1);
		return false;
	});

	$("#butfirst").click(function() {
		$("#halaman").val("1");
		$("#butfirst").attr("disabled", "disabled");
		$("#butprev").attr("disabled", "disabled");
		$("#butnext").removeAttr("disabled", "disabled");
		$("#butlast").removeAttr("disabled", "disabled");
		izydata(1);
		return false;
	});

	$("#butlast").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		$("#halaman").val(jumlahhalaman);
		$("#butnext").attr("disabled", "disabled");
		$("#butlast").attr("disabled", "disabled");
		$("#butfirst").removeAttr("disabled", "disabled");
		$("#butprev").removeAttr("disabled", "disabled");
		izydata(1);
		return false;
	});

	$("#jumlahbaris").change(function() {
		no = $("#jumlahbaris").val();
		izydata(0);
		return false;
	});

});

function izydata(id) {
	var myData = $('#frmpage').serialize();
	
	$.ajax({
		type : "POST",
		url : "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/data",
		data : myData,
		datatype : "json",
		beforeSend : function(){
		  $("#loader").fadeIn("fast");
		},
		complete : function(){
		  $("#loader").fadeOut("fast");
		},
		success : function(r) {	
			

			var json = jQuery.parseJSON(r);

			// Heading -- no need heading

			// Data
			$("#tabeldata tbody").html("");
			no = 1;

			if (json.databody != null) {
				$.each(json.databody, function(m, item) {
					var action = '';
					action += ' <a title="Edit" href="javascript:editdata('+item.id+')" class="sepV_a"><i class="icon-pencil"></i></a> ';
					action += ' <a title="Hapus" href="javascript:hapusdata('+item.id+')" class="sepV_a"><i class="icon-trash"></i></a> ';

					var tr1 = '<tr id="baris_'+item.id+'">';
					var field = "";
					field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
					field += '<td>'+item.categoryname+'</td>';
					field += '<td>'+item.name+'</td>';
					field += '<td style="text-align:right;">'+numeral(item.price).format('0,0')+'</td>';
					field += '<td style="text-align:right;">'+action+'</td>';
					var tr2 = "</tr>";

					$("#tabeldata tbody").append(tr1 + field + tr2);
					no++;
				});
			}

			if (json.databody == "") {
				$("#tabeldata tbody").append('<tr><td colspan="5" style="text-align:center;">No available data.</td></tr>');
			}

			// Pagination
			$(".jumlahhalaman").html(json.datasetting.jumlahhalaman);
			$("#jumlahdata").html(json.datasetting.jumlahdata);
			if (parseInt(json.datasetting.jumlahhalaman) <= 1 || parseInt(json.datasetting.jumlahhalaman) == parseInt($("#halaman").val())) {
				$("#butnext").attr("disabled", "disabled");
				$("#butlast").attr("disabled", "disabled");
			} else {
				$("#butnext").removeAttr("disabled");
				$("#butlast").removeAttr("disabled");
			}
			if (parseInt($("#halaman").val()) == 1) {
				$("#butprev").attr("disabled", "disabled");
				$("#butfirst").attr("disabled", "disabled");
			} else {
				$("#butprev").removeAttr("disabled");
				$("#butfirst").removeAttr("disabled");
			}
		}
	});
}


function hapusdata(id) {
	var konfirm = confirm('Yakin hapus data ini?');
	if(!konfirm) return;
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/query-delete',
	  data : {
	    'id' : id
	  },
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    toastr["error"](response.statusText);
	  },
	  success: function(response){
	    var result = $.trim(response);
		if(response == 'berhasil'){
		  toastr["success"]("Berhasil di hapus.");
		  $('#baris_'+id).slideUp();
		  izydata(1);
		}else{
		  toastr["error"](response);
		}
	  }
	  
	  
	});
}

function tambahdata() {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/add', 'Add Product');
}

function editdata(id) {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/edit/'+id, 'Edit Product');
}

</script>
