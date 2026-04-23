 <?php
	require '../../functions/apicalls.php';
	require "../../functions/apiserver.php";
	$token = '8263B9B8E7E34E92D43592A9DF17D43555A';

	$SECCIONES = get_secciones($token);
	$POPUP = get_popup($token);
	if ($_REQUEST["view"] == "producto") {
		$id = $_REQUEST["id"];
		$ECOMMERCE_PRODUCTO = get_ecommerce_producto($token, $id);
		// var_dump($ECOMMERCE_PRODUCTO);
	}

	$PRODUCTOS_PRINCIPALES = $SECCIONES["LANDING"]["productos-producto"];

	for ($i = 0; $i < count($PRODUCTOS_PRINCIPALES); $i++) {
		$PRODUCTO_PRINCIPAL_DICT[$i] = get_ecommerce_producto($token, $PRODUCTOS_PRINCIPALES[$i]);
	}

	$CATEGORIAS = get_categorias_ecommerce($token);
	$PRECIO_MAX_MIN = get_precio_max_min_ecommerce($token);

	$dos_niveles = ["producto"];
	$ref_rel = "./";
	if (in_array($_REQUEST["view"], $dos_niveles)) {
		$ref_rel = "../../";
	}
	

	$vinos_menu = [
		'VINO BLANCO',
		'VINO ESPUMOSO',
		'VINO ROSADO',
		'VINO TINTO'
	];

	$mezcladores_menu = [
		'JARABE',
		'REFRESCO',
		'ENERGIZANTE',
		'AGUA',
		'JUGO'
	];

	$abarrotes_menu = [
		'ABARROTES',
		'QUESOS'
	];

	$licores_menu = [
		'ANIS',
		'BRANDY',
		'COGNAC',
		'GINEBRA',
		'JARABE',
		'JEREZ',
		'OPORTO',
		'SIDRA',
		'MEZCAL',
		'LICOR',
		'WHISKY',
		'RON',
		'ROMPOPE',
		'TEQUILA',
		'VODKA',
		'COOLER',
		'CHAMPAGNE',
		'APERITIVO',
		'DESTILADO',
		'CERVEZA',
		'AGUARDIENTE',
		'SANGRITA'
	];
					
	?>


 <!doctype html>
 <html lang="zxx">

 <head>
 <link href="style.css" rel="stylesheet"/>


 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/bootstrap.min.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/owl.theme.default.min.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/owl.carousel.min.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/animate.min.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/flaticon.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/font-awesome.min.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/nice-select.min.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/magnific-popup.min.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/meanmenu.min.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/style.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/menguz.css">
 	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/responsive.css">
 	<link rel="icon" type="image/png" href="assets/img/favicon.png">

	 <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
	 <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>

 	<script src="https://demo.clevercloudapp.com/sitio/functions/angular.min.js"></script>
 	<script src="https://demo.clevercloudapp.com/sitio/functions/angular-app.js"></script>
	<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
 	<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
	 <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 

	<?php
		$domain_to_track = 'menguz.com.mx';
        $owa_site_id = '860f8400dc0da76b2bc2cab2dd7432fb';
        $matomo_site_id = '4';
		include "../../functions/clever-analytics-tags.php";
	?>

	<script async src="https://www.googletagmanager.com/gtag/js?id=G-H7YWFE836Q"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'G-H7YWFE836Q');
	</script>
	<script>function loadScript(a){var b=document.getElementsByTagName("head")[0],c=document.createElement("script");c.type="text/javascript",c.src="https://tracker.metricool.com/resources/be.js",c.onreadystatechange=a,c.onload=a,b.appendChild(c)}loadScript(function(){beTracker.t({hash:"abc8d3a6b080e84805c6f363fcc67b5e"})});</script>
	<script type="text/javascript">
		//angular
		let token = '<?= $token ?>';
		//vue
		var global_token = '<?= $token ?>';
		var global_public_repo = '<?= $global_public_repo ?>';
		var bus = new Vue();
		var ref_rel = '<?=$ref_rel?>';
	</script>

 	<title>Vinos y licores Menguz</title>
 </head>
<div class="whatsapp-fixed">
	<a class="whatsapp-fixed-a" href="https://wa.me/525534836109" target="_blank"><i class="fa fa-whatsapp"></i> </a>
</div>

 <body ng-app="angular-app">


 	<?php
		require "header.php";
		?>


 	<?php
		if (file_exists("modules/" . $_REQUEST["view"] . ".php")) {
			include "modules/" . $_REQUEST["view"] . ".php";
		} else {
			echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
		}

		?>


 	<?php
		require "footer.php";
	?>


 	<script src="//code.jquery.com/jquery-1.11.0.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/bootstrap.bundle.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/meanmenu.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/nice-select.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/wow.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/owl.carousel.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/magnific-popup.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/form-validator.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/contact-form-script.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/ajaxchimp.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>../../functions/sweetalert2.all.min.js"></script>

 	<script src="<?php echo $ref_rel; ?>assets/js/custom.js"></script>
 	<script src="<?php echo $ref_rel; ?>modules/main-slider.js"></script>
	

 	<?php
		if (file_exists("modules/" . $_REQUEST["view"] . ".js")) {
			echo '<script type="application/javascript" src="'.$ref_rel.'modules/' . $_REQUEST["view"] . '.js"></script>';
		} else {
			echo '<script type="application/javascript" src="'.$ref_rel.'modules/inicio.js"></script>';

		}
		?>

		

 	<?php
		require "popup.php";
		?>
 	<script>
 		app.controller("busqueda_controller", ['$scope', '$compile', '$window', '$http', '$document', function($scope, $compile, $window, $http, $document) {


 			// Inicializa GUI
 			$scope.init = function() {
 				console.log("AngularJS OK en busqueda");
 				console.log("Yeah " + categoria_select);
 				if (categoria_select != "") {
 					$("#categoria-select").text(categoria_select);
 				}
 			}

 			$scope.cambiar_categoria = function(categoria, actual) {
 				if (categoria == actual) {

 				} else {
 					var params = {
 						b: $("#txt-busqueda").val(),
 						c: categoria,
 					};
 					var str = jQuery.param(params);
 					location.href = "./catalogo?" + str;
 				}
 			}

 			$scope.reelanzar_busqueda = function(categoria) {
 				var params = {
 					b: $("#txt-busqueda").val(),
 					c: categoria,
 				};
 				var str = jQuery.param(params);

 				location.href = "./catalogo?" + str;
 			}

 		}]);
 	</script>


 </body>
 <style>

.container-load{   
	background-color: #83313F;
	display: grid;
	place-content: center;
	min-height: 100%;
  	min-width: 100%;
}
.gif-load{
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
  	margin: 0 auto; 
}

 </style>

<div class="container-load" id="loader">
  <div class="gif-load">
  	<img src="assets/img/about/LoaderBottle.gif" alt="" width="100%"/>
  </div>
</div>

<script type="text/javascript">
	var loader = document.getElementById("loader");
	window.addEventListener("load",function(){
		loader.style.height="113%";
		loader.style.width="113%";
		loader.style.borderRadius="50%";
		loader.style.visibility="hidden";
	});
</script>

 </html>