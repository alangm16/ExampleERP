<?php

// error_reporting(E_ALL);
// ini_set("display_errors",1);

require "../../functions/apicalls.php";
$token = 'b94de417c1b1875d5b01fb2633514563';


insert_visita($token);
$POPUP = get_popup($token);
$SECCIONES = get_secciones($token);
$INSTAGRAM = get_instagram($token);


$PRODUCTO_NUEVO = $SECCIONES["LANDING"]["producto-nuevo"];

for ($i=0; $i < count($PRODUCTO_NUEVO); $i++) { 
   $PRODUCTO_NUEVO_DICT[$i] = get_ecommerce_producto($token, $PRODUCTO_NUEVO[$i]);
}
// var_dump($PRODUCTO_NUEVO_DICT);
// var_dump($PRODUCTO_NUEVO_DICT[0]["DATOS_GENERALES_PRODUCTO"]);

if ($_REQUEST["view"] == "propiedad") {
   $id = $_REQUEST["id"];
   $ECOMMERCE_PRODUCTO = get_ecommerce_producto($token, $id, 1);
   $nombre_propiedad = $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["NOMBRE"];
//    var_dump($ECOMMERCE_PRODUCTO);
}


$dos_niveles = array("propiedad");
   $ref_rel = "./";
   if (in_array($_REQUEST["view"], $dos_niveles)) {
      $ref_rel = "../";
}

?>




<!DOCTYPE html>

<head>

	<!-- Basic Page Needs
	================================================== -->
	<title>Terra Firme Grupo Inmobiliario</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	
	<link rel="icon" type="image/png" href="<?php echo $ref_rel; ?>assets/images/terrafirme/logo-llave-ico.png">


	<!--LINKS PARA CARRUSEL -->
    <!--<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>-->
    <!--<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
	<link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@300;400;500&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">

	<script>
        // Script para identificar elementos que se desbordan
        Array.from(document.querySelectorAll('*')).forEach(el => {
            if (el.offsetWidth > document.documentElement.clientWidth) {
                console.log(el);
            }
        });

        // Aplicar max-width automáticamente
        document.querySelectorAll('img, iframe, video, .some-class').forEach(el => {
            el.style.maxWidth = '100%';
        });
    </script>


  

	<!-- CSS
	================================================== -->

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/style.css">
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/color.css">
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/terrafirme.css">

	<link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
	<!-- <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/bootstrap.css"> -->

	<script src="<?php echo $global_sitio_server; ?>/functions/angular.min.js"></script>
	<script src="<?php echo $global_sitio_server; ?>/functions/angular-app.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>

    <script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/jquery-3.4.1.min.js"></script>

    <!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-159601989-1"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'UA-159601989-1');
	</script>

	<?php 
        $domain_to_track = 'terrafirme.com.mx'; 
        $owa_site_id = 'a9c0002732aab8d25c755584e28c2ec6'; 
        $matomo_site_id = '10'; 
        include "../../functions/clever-analytics-tags.php"; 
    ?>
	
</head>

<body ng-app="angular-app">

	<div class="preloader">
		<img src="<?php echo $ref_rel; ?>assets/images/loader.svg" alt="Loading...">
	</div>

	<!-- Wrapper -->
	<div id="wrapper">

	<?php
		require "right-bar.php";
	?>

	<?php
		require "top.php";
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



	<!-- Scripts
	================================================== -->
	<!-- <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script> -->
	
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/jquery-migrate-3.1.0.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/bootstrap.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/chosen.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/magnific-popup.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/owl.carousel.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/rangeSlider.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/sticky-kit.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/slick.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/masonry.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/mmenu.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/tooltips.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel; ?>assets/scripts/custom.js"></script>

	<script type="text/javascript">
	    $( window ).load(function() {
	        $(".preloader").hide();
	    });
	</script>

	<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
	<script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
	<script src="<?=$global_sitio_server;?>/functions/vue.js"></script>

    <?php
		if ($_REQUEST["view"] == "") {
		    echo '<script type="text/javascript" src="modules/home.js"></script>';
		}
		else if (file_exists("modules/".$_REQUEST["view"].".js")){
		    echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';
		} else {
		   echo '<script type="text/javascript" src="modules/home.js"></script>';
		}
    ?>

    <script type="text/javascript" src="<?php echo $ref_rel; ?>right-bar.js"></script>
    <script type="text/javascript" src="<?php echo $ref_rel; ?>form-wizard.js"></script>

	<div class="whatsapp-fixed">
      <a class="whatsapp-fixed-a" href="https://wa.me/524424562510" target="_blank"><i class="fa fa-whatsapp"></i> </a>
    </div>

	<?php
		require "popup.php";
	?>

	<script type="text/javascript">
		$(document).ready(function(){
		    $('iframe').contents().find('.jx-knightlab').hide();
		});
	</script>

	</div>
	<!-- Wrapper / End -->


</body>

</html>