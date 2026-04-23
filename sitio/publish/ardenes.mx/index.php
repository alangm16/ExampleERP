<?php

// error_reporting(E_ALL);
// ini_set("display_errors",1);

require "../../functions/apicalls.php";
require "../../functions/apiserver.php";
$token = '718677e8690d4ed850267d4b2f42854d';


insert_visita($token);
$POPUP = get_popup($token);
$SECCIONES = get_secciones($token);

// $PRODUCTO_NUEVO = $SECCIONES["LANDING"]["producto-nuevo"];
// for ($i=0; $i < count($PRODUCTO_NUEVO); $i++) { 
//    $PRODUCTO_NUEVO_DICT[$i] = get_ecommerce_producto($token, $PRODUCTO_NUEVO[$i]);
// }
// var_dumps($PRODUCTO_NUEVO_DICT);
// var_dump($PRODUCTO_NUEVO_DICT[0]["DATOS_GENERALES_PRODUCTO"]);

// if ($_REQUEST["view"] == "busqueda") {
//    $id = $_REQUEST["id"];
//    $ECOMMERCE_PRODUCTO = get_ecommerce_producto($token, $id);
//    // var_dump($ECOMMERCE_PRODUCTO);
// }


$dos_niveles = array("busqueda");
   $ref_rel = "./";
   if (in_array($_REQUEST["view"], $dos_niveles)) {
      $ref_rel = "../";
}

?>

<!DOCTYPE html>
<html lang="en">
	
<head>
		<meta charset="UTF-8"/>
		<meta name="description" content="description"/>
		<meta name="keywords" content="keywords"/>
		<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
		<meta http-equiv="X-UA-Compatible" content="ie=edge"/>
		<link rel="shortcut icon" href="<?php echo $ref_rel; ?>assets/img/favicon-1.ico"/>
		<title>Ardenes - Soluciones en logística</title>
		<!-- styles-->
		<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/styles.min.css"/>
		<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/bootstrap.css">
		<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/ardenes.css">

		<?php echo '<script type="text/javascript" > var global_token = "'.$token.'";</script>';?>
		<!-- web-font loader-->
		<script>
			WebFontConfig = {
				google: {

					families: ['Inter:300,400,500,700', 'Open+Sans:700'],

				}
			}

			function font() {

				var wf = document.createElement('script')

				wf.src = ('https:' == document.location.protocol ? 'https' : 'http') + '://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js'
				wf.type = 'text/javascript'
				wf.async = 'true'

				var s = document.getElementsByTagName('script')[0]

				s.parentNode.insertBefore(wf, s)

			}

			font()
		</script>
		<script src="https://demo.clevercloudapp.com/sitio/functions/angular.min.js"></script>
		<script src="https://demo.clevercloudapp.com/sitio/functions/angular-app.js"></script>
    	<script src="<?php echo $ref_rel; ?>common/apiserver.js"></script>
    	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
		<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
		<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
		<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
		<script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    	
		<?php 
			$domain_to_track = 'ardenes.mx'; 
			$owa_site_id = '45046bbf6783038301e24ebd50fc8cee'; 
			$matomo_site_id = '8'; 
			include "../../functions/clever-analytics-tags.php"; 
		?>
		
	</head>
	<body ng-app="angular-app">
		<div class="page-wrapper">
			

			<?php
				require "top.php";
			?>


		    <?php
			    if ($_REQUEST["view"] == "") {
			        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
			    }
			    else if (file_exists("modules/".$_REQUEST["view"].".php")){
			        include "modules/".$_REQUEST["view"].".php";
			    } else {
			       echo '<script type="text/javascript">window.location.replace("./inicio");</script>';    
			    }

		    ?>



			<?php
				require "footer.php";
			?>


		    <?php
		        if ($_REQUEST["view"] == "") {
		            echo '<script type="text/javascript" src="modules/inicio.js"></script>';
		        }
		        else if (file_exists($ref_rel."modules/".$_REQUEST["view"].".js")){
		            echo '<script type="text/javascript" src="modules/'.$_REQUEST["view"].'.js"></script>';
		        } else {
		           echo '<script type="text/javascript">console.log("Controller not found");</script>';
		        }
		    ?>			
			
		</div>
		<!-- libs-->
		<?php
		if ($_REQUEST["view"] = "") {
		?>
		<script type="text/javascript" src="<?php echo $ref_rel; ?>footer.js"></script>'
		<?php
		}
		?>
		<script src="<?php echo $ref_rel; ?>assets/js/jquery.min.js"></script>
		<script src="<?php echo $ref_rel; ?>assets/js/bootstrap.js"></script>
		<script src="<?php echo $ref_rel; ?>assets/js/libs.min.js"></script>
		

		<!-- scripts-->
		<script src="<?php echo $ref_rel; ?>assets/js/common.min.js"></script>

		

		<?php
			require "popup.php";
		?>


	</body>

</html>