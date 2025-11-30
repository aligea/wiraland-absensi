<?php /* Smarty version Smarty-3.0.8, created on 2016-02-18 17:07:38
         compiled from "E:\xampp-php5.4\htdocs\absensi-app-wiraland/modules/user/autorisasiproyek.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1181456c597ea1f9af3-90352921%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b9932b0f42d9d78b1cc7ce8e65e96b0250277898' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\absensi-app-wiraland/modules/user/autorisasiproyek.tpl',
      1 => 1455790023,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1181456c597ea1f9af3-90352921',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
  <form class="form-horizontal" id="inputform_popup" name="inputform" method="post" onsubmit="submitForm_popup()">
    <div class="row">

      <div class="col-md-12">
        
        <div class="form-group">
            <label class="col-md-4">Username</label>
            <div class="col-md-8">
              <?php echo $_smarty_tpl->getVariable('user')->value['username'];?>

              <input type="hidden" name="id" value="<?php echo $_smarty_tpl->getVariable('user')->value['id'];?>
">
            </div>
        </div>
      </div>

    </div>

    <div class="row">
      <div class="col-md-12" align="center">
        <div class="box-footer" align="center">
            <button type="submit" class="btn btn-primary" >Submit</button>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        
        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead>
                <tr>
                  <th>Kode Company</th>
                  <th>Nama Company</th>
                  <th><input id="checkall-proyek" type="checkbox" onchange="$('.check-proyek').prop('checked', $(this).prop('checked'));"></th>
                  </tr>
              </thead>
              <tbody>
              <?php  $_smarty_tpl->tpl_vars['dataproyek'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['dataproyek']->key => $_smarty_tpl->tpl_vars['dataproyek']->value){
?>
                <tr id="baris_<?php echo $_smarty_tpl->getVariable('proyek')->value['id'];?>
">
                  <td><?php echo $_smarty_tpl->tpl_vars['dataproyek']->value['kode'];?>
</td>
                  <td><?php echo $_smarty_tpl->tpl_vars['dataproyek']->value['nama'];?>
</td>
                  <td>
                    <input type="checkbox" class="check-proyek" name="proyek[<?php echo $_smarty_tpl->tpl_vars['dataproyek']->value['id'];?>
]" id="proyek_<?php echo $_smarty_tpl->tpl_vars['dataproyek']->value['id'];?>
" value="<?php echo $_smarty_tpl->tpl_vars['dataproyek']->value['kode'];?>
"
                    <?php  $_smarty_tpl->tpl_vars['proyekuser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('proyek')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['proyekuser']->key => $_smarty_tpl->tpl_vars['proyekuser']->value){
?>
                        <?php if ($_smarty_tpl->tpl_vars['proyekuser']->value==$_smarty_tpl->tpl_vars['dataproyek']->value['kode']){?> checked="checked" <?php }?>
                    <?php }} ?>/>
                  </td>
                </tr>
              <?php }} ?>    
              </tbody>
          </table>

        </div>

      </div>

    </div>

  </form>


<script>
$(document).ready(function(){
  $("#inputform_popup").validationEngine({
    ajaxFormValidation : true,
  onBeforeAjaxFormValidation : function(formElm){
    disableThisForm(formElm);
  },
  onAjaxFormComplete : function(status, form, json, options){
    activateThisForm(form);
    if(status === true){
      submitForm_popup(form);
    }
  }
  });
});

function submitForm_popup(){
  var formElm = $('#inputform_popup');
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/user/setautorisasi', 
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
      //pesan di pop up
      toastr["success"]("berhasil di update");

    }else{
      toastr["error"](response);
    }
    $("#modal").modal("hide");
    izydata(0);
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
