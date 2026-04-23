<?php
	require "../../functions/apicalls.php";
	//$token = '';
	//insert_visita($token);
	require "../../functions/apiserver.php";
	$token = 'b8760f9a7edf0294b81db4e92fa8fa01a07';

	$SECCIONES = get_secciones($token);

	// var_dump($SECCIONES);
?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Marina freight</title>
		<link href="assets/css/bootstrap.min.css" rel="stylesheet">
		<link href="assets/css/template.css" rel="stylesheet">
		<link href="assets/css/icomoon.css" rel="stylesheet">
		<link href="assets/css/marina.css" rel="stylesheet">
		<link href="assets/modules/slick/slick.css" rel="stylesheet">
		<link href="assets/modules/slick/slick-theme.css" rel="stylesheet">
		<link href="assets/modules/Magnific-Popup/magnific-popup.css" rel="stylesheet">
		<link href="assets/modules/vertical-timeline/css/style.css" rel="stylesheet">
		<link href="assets/modules/vertical-timeline/css/style.css?family=Montserrat:400,700%7COpen+Sans:100,300,400,700" rel="stylesheet">
		<link href="assets/modules/revolution/fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css" rel="stylesheet" type="text/css">
		<link href="assets/modules/revolution/fonts/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css">
		<link href="assets/modules/revolution/css/settings.css" rel="stylesheet" type="text/css">
		<script src="https://kit.fontawesome.com/8d394b2ee0.js" crossorigin="anonymous"></script>

		<div class="whatsapp-fixed">
	 		<a style="color: white;" class="whatsapp-fixed-a" href="https://wa.me/15629390161" target="_blank"><i class="fa fa-whatsapp"></i> </a>
	 	</div>
		<?php include "../../functions/clever-analytics-tags.php"; ?>
	</head>
	<body>


	<!-- Page preloader start -->
	<div id="cg__page-loading" class="cg__pageLoading cg__preloaderBreath">
		<div class="cg__pageLoading-inner">
			<img src="assets/img-assets/loader.gif" alt="">
		</div>
	</div><!--/.sh__page-loading-->
	<!-- Page preloader end -->

	<div id="page_wrapper">
	<?php
        require "header.php";
    ?>
	<?php
	if ($_REQUEST["view"] == "") {
		echo '<script type="text/javascript">window.location.replace("./home");</script>';
	}
	else if (file_exists("modules/".$_REQUEST["view"].".php")){
		require "modules/".$_REQUEST["view"].".php";
	} else {
		echo '<script type="text/javascript">window.location.replace("./home");</script>';    
	}
	?>
	<?php
        require "footer.php";
    ?>
	</div><!-- /.#page_wrapper -->
	
	<a href="#" class="totop">TOP</a> <!--/.totop -->

	<script src="assets/js/src/plugins/jquery-1.11.1.min.js"></script>
	<script src="assets/js/src/plugins/bootstrap.min.js"></script>
	<script src="assets/modules/slick/slick.js"></script>
	<script src="assets/modules/Magnific-Popup/jquery.magnific-popup.js"></script>
	<script src="assets/js/src/plugins/jquery.countTo.js"></script>
	<script src="assets/modules/vertical-timeline/js/modernizr.js"></script>
	<script src="assets/modules/vertical-timeline/js/main.js"></script>
	<script src="assets/modules/revolution/js/jquery.themepunch.tools.min.js"></script>
	<script src="assets/modules/revolution/js/jquery.themepunch.revolution.min.js"></script>
	<script type="text/javascript" src="assets/modules/revolution/js/extensions/revolution.extension.actions.min.js"></script>
	<script type="text/javascript" src="assets/modules/revolution/js/extensions/revolution.extension.carousel.min.js"></script>
	<script type="text/javascript" src="assets/modules/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
	<script type="text/javascript" src="assets/modules/revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
	<script type="text/javascript" src="assets/modules/revolution/js/extensions/revolution.extension.migration.min.js"></script>
	<script type="text/javascript" src="assets/modules/revolution/js/extensions/revolution.extension.navigation.min.js"></script>
	<script type="text/javascript" src="assets/modules/revolution/js/extensions/revolution.extension.parallax.min.js"></script>
	<script type="text/javascript" src="assets/modules/revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
	<script type="text/javascript" src="assets/modules/revolution/js/extensions/revolution.extension.video.min.js"></script>
	<script type="text/javascript">function setREVStartSize(e){
			try{ var i=jQuery(window).width(),t=9999,r=0,n=0,l=0,f=0,s=0,h=0;
				if(e.responsiveLevels&&(jQuery.each(e.responsiveLevels,function(e,f){f>i&&(t=r=f,l=e),i>f&&f>r&&(r=f,n=e)}),t>r&&(l=n)),f=e.gridheight[l]||e.gridheight[0]||e.gridheight,s=e.gridwidth[l]||e.gridwidth[0]||e.gridwidth,h=i/s,h=h>1?1:h,f=Math.round(h*f),"fullscreen"==e.sliderLayout){var u=(e.c.width(),jQuery(window).height());if(void 0!=e.fullScreenOffsetContainer){var c=e.fullScreenOffsetContainer.split(",");if (c) jQuery.each(c,function(e,i){u=jQuery(i).length>0?u-jQuery(i).outerHeight(!0):u}),e.fullScreenOffset.split("%").length>1&&void 0!=e.fullScreenOffset&&e.fullScreenOffset.length>0?u-=jQuery(window).height()*parseInt(e.fullScreenOffset,0)/100:void 0!=e.fullScreenOffset&&e.fullScreenOffset.length>0&&(u-=parseInt(e.fullScreenOffset,0))}f=u}else void 0!=e.minHeight&&f<e.minHeight&&(f=e.minHeight);e.c.closest(".rev_slider_wrapper").css({height:f})
			}catch(d){console.log("Failure at Presize of Slider:"+d)}
		};
	</script>
	<?php
	if ($_REQUEST["view"] == "about") {
		echo '<script src="assets/modules/AnimatedSkillsDiagram/js/init.js"></script>';
		echo '<script src="assets/modules/AnimatedSkillsDiagram/js/raphael.js"></script>';
	}
	?>
	<script src="assets/js/src/script.js"></script>

	<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
	<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
	<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
	<script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 

	<?php
	if ($_REQUEST["view"] == "") {
		echo '<script type="text/javascript" src="modules/inicio.js"></script>';
	}
	else if (file_exists("modules/".$_REQUEST["view"].".js")){
		echo '<script type="text/javascript" src="modules/'.$_REQUEST["view"].'.js"></script>';
	} else {
		echo '<script type="text/javascript" src="modules/inicio.js"></script>';
	}
	?>  
	</body>
</html>