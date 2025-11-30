<?php /* Smarty version Smarty-3.0.8, created on 2015-09-12 13:49:01
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/main.tpl" */ ?>
<?php /*%%SmartyHeaderCode:516655f3caddc20aa5-45447303%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ba0fce26955f42362288c0c220ec45b3b00feba9' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/main.tpl',
      1 => 1442040532,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '516655f3caddc20aa5-45447303',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
    <head>
        
        <meta charset="utf-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>IZYSTORE | ADMIN PAGE</title>
    
        <!-- Bootstrap framework -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap.min.css?" />
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap-responsive.min.css" />
        <!-- blue theme-->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/eastern_blue.css" id="link_theme" />
        <!-- breadcrumbs-->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/jBreadcrumbs/css/BreadCrumb.css" />
        <!-- tooltips-->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/qtip2/jquery.qtip.min.css" />
        <!-- code prettify -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/google-code-prettify/prettify.css" />    
        <!-- notifications -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/sticky/sticky.css" />    
        <!-- splashy icons -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/img/splashy/splashy.css" />
		
        <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/jquery-ui/css/Aristo/Aristo.css" />
        
        <!-- colorbox -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/colorbox/colorbox.css" />
        
        <!-- main styles -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/style.css" />
			
            <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
	
        <!-- Favicon -->
            <link rel="shortcut icon" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/favicon.ico" />
            
        <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery-1.10.2.min.js"></script>
        
        <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery-migrate-1.2.1.min.js"></script>
<!-- smart resize event -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery.debouncedresize.min.js"></script>
<!-- hidden elements width/height -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery.actual.min.js"></script>
<!-- js cookie plugin -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery.roti.min.js"></script>
<!-- main bootstrap js -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/js/bootstrap.min.js"></script>
<!-- lightbox -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/colorbox/jquery.colorbox.min.js"></script>
<!-- fix for ios orientation change -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/ios-orientationchange-fix.js"></script>
<!-- scrollbar -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/antiscroll/antiscroll.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/antiscroll/jquery-mousewheel.js"></script>
<!-- common functions -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/gebo_common.js"></script>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/jquery-ui/jquery-ui-1.8.20.custom.min.js"></script>
<!-- touch events for jquery ui-->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/forms/jquery.ui.touch-punch.min.js"></script>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/qtip2/jquery.qtip.min.js"></script>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/validate/languages/jquery.validationEngine-en.js" type="text/javascript" charset="utf-8"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/validate/jquery.validationEngine.js" type="text/javascript" charset="utf-8"></script>
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/validate/validationEngine.jquery.css" type="text/css"/>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery.number.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/numeral.min.js"></script>

<!-- notification -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/toastr/toastr.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/toastr/toastr.min.css" />

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/autocomplete/jquery.autocomplete.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/autocomplete/jquery.autocomplete.css" />

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/chosen/chosen.jquery.min.js"></script>
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/chosen/chosen.css" type="text/css"/>


        <!--[if lte IE 8]>
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/ie.css" />
            <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/ie/html5.js"></script>
			<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/ie/respond.min.js"></script>
			<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/flot/excanvas.min.js"></script>
        <![endif]-->
		
		<script>
			//* hide all elements & show preloader
			document.documentElement.className += 'js';
		</script>

    </head>
<body>
<div id="loading_layer" style="display:none"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/img/ajax_loader.gif" alt="" /></div>
<div id="maincontainer" class="clearfix">
  <!-- header -->
  <header>
    <div class="navbar navbar-fixed-top">
      <div class="navbar-inner">
        <div class="container-fluid"> <a class="brand" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/"><i class="icon-home icon-white"></i> IZYSTORE </a>
          <ul class="nav user_menu pull-right">
            <li>
              <div class="nb_boxes clearfix pesanmasuk"></div>
            </li>
            <li class="hidden-phone hidden-tablet">
              <div class="nb_boxes clearfix"> <a href="#" class="label "> <i class="splashy-calendar_week"></i> Server date : <span id="waktu_server"> </span> </a> </div>
            </li>
            <li class="divider-vertical hidden-phone hidden-tablet"></li>
            <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown">Hello, <?php echo $_smarty_tpl->getVariable('login_admin')->value['nama'];?>
 <b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/profile" class="ajaxpage">My Profile</a></li>
                <li class="divider"></li>
                <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/logout">Log Out</a></li>
              </ul>
            </li>
          </ul>
          <a data-target=".nav-collapse" data-toggle="collapse" class="btn_menu"> <span class="icon-align-justify icon-white"></span> </a> 
<nav>
  <div class="nav-collapse">
    <ul class="nav">
      <?php  $_smarty_tpl->tpl_vars['menumodule'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datamenu')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menumodule']->key => $_smarty_tpl->tpl_vars['menumodule']->value){
?>
      <li class="dropdown"> <a data-toggle="dropdown" class="dropdown-toggle" href="#"> <i class="<?php echo $_smarty_tpl->tpl_vars['menumodule']->value['icon'];?>
 icon-white"></i> <?php echo $_smarty_tpl->tpl_vars['menumodule']->value['nama'];?>
 <b class="caret"></b> </a>
        <ul class="dropdown-menu">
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
      </li>
      <?php }} ?>
    </ul>
  </div>
</nav>
        
        </div>
      </div>
    </div>
  </header>
  <input type="hidden" id="timestamp" name="timestamp" value="<?php echo $_smarty_tpl->getVariable('waktu_server')->value;?>
" />
  <script type="text/javascript">
	var currenttime = $('#timestamp').val();
	var montharray = new Array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des');
	var serverdate = new Date(currenttime);
	var dayarray = new Array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

	function padlength(what) {
		var output = (what.toString().length == 1) ? "0" + what : what;
		return output;
	}

	function displaytime() {
		serverdate.setSeconds(serverdate.getSeconds() + 1);
		var hari = dayarray[serverdate.getDay()];
		var tanggal = padlength(serverdate.getDate());
		var bulan = montharray[serverdate.getMonth()];
		var tahun = serverdate.getFullYear();

		//var datestring = montharray[serverdate.getMonth()] + " " + padlength(serverdate.getDate()) + ", " + serverdate.getFullYear();

		var format = 'Selasa, 12-Feb-2014 16:22:20';
		var datestring = hari + ', ' + tanggal + '-' + bulan + '-' + tahun + ' ';
		var timestring = padlength(serverdate.getHours()) + ":" + padlength(serverdate.getMinutes()) + ":" + padlength(serverdate.getSeconds());
		document.getElementById("waktu_server").innerHTML = datestring + " " + timestring;
	}

	$(function() {
		setInterval("displaytime()", 1000);
	});

</script>
  <!-- main content -->
  <div id="contentwrapper">
    <div class="main_content" id="contentpage">
    <?php $_template = new Smarty_Internal_Template(($_smarty_tpl->getVariable('content')->value), $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
    </div>
  </div>
  <!-- header -->
  <!-- sidebar -->
  <a href="javascript:void(0)" class="sidebar_switch on_switch ttip_r" title="Hide Sidebar">Sidebar switch</a>
  <?php $_template = new Smarty_Internal_Template(($_smarty_tpl->getVariable('basepath')->value)."/modules/side-menu.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
 
</div>

 
  <!-- fix modalpopup -->
<style>
.modal, #popup{
margin-bottom:20px; 
max-height:500px; 
overflow:auto;
}
</style>

<!-- fix input form-->
<style>
textarea{
  resize:both;
}

.chzn-container{
width:220px !important;
}
.angka, .angkakoma{
text-align:right;
}
input:focus{
text-align:left;
}
.table-responsive{
overflow-y:auto;	
}

.note-toolbar{
    background-color: #f5f5f5;
    border-color: #ddd;
    color: #333;
}

.note-toolbar .fix-height{
  height:200px !important;
}
.note-toolbar .full-height{
  height:1000px;
}
</style>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/summernote-master/dist/summernote.custom.js"></script>
<link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/summernote-master/dist/summernote.css" type="text/css" rel="stylesheet" />
<link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/font-awesome-4.4.0/css/font-awesome.min.css" type="text/css" rel="stylesheet" />
<script>
var activeEditor = null;
$(document).ready(function(){
	initEditor();
});

function initEditor(){
  $('.summernote').summernote({
	  height: 200,
  	  maxHeight: document.body.clientHeight,
	  onImageUpload: function(files) {
        sendFile(files[0], $(this));
      },
	  onFocus: function(event){
	    activeEditor = $(this);
	  }
  });
  $('[data-event="fullscreen"]').click(function(){
    $('.note-editable').css({
		//'height' : document.body.clientHeight+'px'  
	});
  });

}

function browseImage(field_id){
	var url = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/responsive_filemanager/filemanager/dialog.php?type=1&popup=1&field_id=" + field_id;
	var browseWindow = window.open(url, 'Browse Gambar','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=900,height=500');
	browseWindow.focus();
}
function responsive_filemanager_callback(field_id){
	var url = $('#'+field_id).val();	
	if(activeEditor == null){
	  return;
	}
	if($('.note-image-dialog').hasClass('in')){
		$(activeEditor).summernote("insertImage", url, 'filename');
		$('.modal').modal('hide');
	}
}
function sendFile(file, editor) {
    data = new FormData();
    data.append("file", file);
    $.ajax({
        data: data,
        type: "POST",
        url: "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/uploadimage",
        cache: false,
        contentType: false,
        processData: false,
        success: function(url) {
		  $(editor).summernote("insertImage", url, 'filename');
        }
    });
}  
</script>

<script>
$(document).ready(function() {
  //* show all elements & remove preloader
  setTimeout('$("html").removeClass("js")',1000);
  initApp();
});
function initApp(){
  $('.datepicker').datepicker({
    dateFormat : "dd-mm-yy"
  });
  $('.select_chosen').chosen({
	search_contains : true
  });
  $('.select_chosen').trigger('chosen:updated');
  $('.select_chosen').trigger('chzn:updated');	
  $('.angka').number(true, 0);
  $('.angkakoma').number(true, 2);
  $('input').on('click', function(){
    //$(this).select();
  });
  $('.cboxElement img').on('load', function(){
    $(this).parent().attr('title', $(this).attr('src')); 
	$(this).parent().attr('href', $(this).attr('src'));        
  });
}
				
</script>

</body>
</html>
