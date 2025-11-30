<?php /* Smarty version Smarty-3.0.8, created on 2015-09-22 22:54:44
         compiled from "G:\xampp-apache\xampp-php5.4\htdocs\izystore\adminweb/modules/side-menu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:23159560179c4bc8459-82848780%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5f5641cc72e02d98a167a7c87f34d13945af7806' => 
    array (
      0 => 'G:\\xampp-apache\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/side-menu.tpl',
      1 => 1440409366,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '23159560179c4bc8459-82848780',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="sidebar">
  <div class="antiScroll2">
    <div class="antiscroll-inner2">
      <div class="antiscroll-content">
        <div class="sidebar_inner">
          <form action="index.php?uid=1&amp;page=search_page" class="input-append" method="post" >
            <input autocomplete="off" name="query" class="search_query input-medium" size="16" type="text" placeholder="Search..." />
            <button type="submit" class="btn"><i class="icon-search"></i></button>
          </form>
          <div id="side_accordion" class="accordion">
          <?php  $_smarty_tpl->tpl_vars['menumodule'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datamenu')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menumodule']->key => $_smarty_tpl->tpl_vars['menumodule']->value){
?>
            <div class="accordion-group">
              <div class="accordion-heading"> <a href="#collapse<?php echo friendlyString($_smarty_tpl->tpl_vars['menumodule']->value['nama']);?>
" data-parent="#side_accordion" data-toggle="collapse" class="accordion-toggle"> <i class="<?php echo $_smarty_tpl->tpl_vars['menumodule']->value['icon'];?>
"></i> <?php echo $_smarty_tpl->tpl_vars['menumodule']->value['nama'];?>
 </a> </div>
              <div class="accordion-body collapse" id="collapse<?php echo friendlyString($_smarty_tpl->tpl_vars['menumodule']->value['nama']);?>
">
                <div class="accordion-inner">
                  <ul class="nav nav-list">
                  <?php  $_smarty_tpl->tpl_vars['datamodul'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['menumodule']->value['datamodul']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['datamodul']->key => $_smarty_tpl->tpl_vars['datamodul']->value){
?>
                    <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['datamodul']->value['module'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['datamodul']->value['menu'];?>
" class="ajaxpage"><?php echo $_smarty_tpl->tpl_vars['datamodul']->value['menu'];?>
</a></li>
                  <?php }} ?>  
                  </ul>
                </div>
              </div>
            </div>
          <?php }} ?>
          </div>
          <div class="push"></div>
        </div>
      </div>
    </div>
  </div>
</div>
<style>
.ajaxpage.external_link{
background:none;
}
</style>
<script>
  var jqxhr = null;
  $(document).ready(function(){
    $('.ajaxpage').click(function(){
	  if($(this).parent().hasClass('active')){
	    return false;
	  }
	  $('.ajaxpage').parent().removeClass('active');
	  $(this).parent().addClass('active');
	  
	  var titlePage = $(this).attr('title') + ' - IZYSTORE';
	  var urlPage = $(this).attr('href');
	  
	  ajaxpage(urlPage, titlePage)
	  
	  return false;
	});
	
	activateCurrentMenu();
	
  });
  function activateCurrentMenu(){
	//-- reset active page then activate current
	$.each($('.ajaxpage'), function(key, value){
	   $(this).parent().removeClass('active');
	   if($(this).attr('href') == document.location.href){
	     $(this).parent().addClass('active');
	   }
	});
  }
  function ajaxpage(urlPage, titlePage){
    if(jqxhr != null){
	  jqxhr.abort();
	}
	$('.formError').remove();
	  jqxhr = $.ajax({
	    type : 'POST',
		url : urlPage,
		beforeSend: function(){
		  $('#contentpage').html('<div class="row-fluid" align="center"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/img/ajax_loader.gif" alt="Loading" /></div>');
		},
		success: function(response){
		  window.document.title = titlePage;
		  window.history.pushState(response, titlePage, urlPage);
		  $('#contentpage').html(response);
		  activateCurrentMenu();
		  initApp();
		},
		error: function(){
		  $('#contentpage').html('Error when loading page.');
		}
	  });
  }
  
window.addEventListener('popstate', function(event) {
  console.log('popstate fired!');
  window.location.reload();
  //updateContent(event.state);
});
</script>