<?php
require "../../functions/apiserver.php";
require "../../../version.php";
require '../../functions/apicalls.php';
session_start();
// $token = 'c8d5dd6467049ebb4c8d6e66826b992d';
$token = '8356ef18e071d8d1ab1eee83bfbb8f321d1';//100
// $token = 'e7993fea0272f0cbf803434690e63d2d310'; //78

$opts_get_info = [
	"http" => [
		"method" => "GET",
		"header" => 
			"token: ".$token." \r\n"
	]
];

$SECCIONES = get_secciones($token);

    $dos_niveles = array("categorias", "articulos", "proyectos", "blog", "libreria", "producto", "talleres-y-cursos");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }

    if ($_REQUEST["view"] == "producto") {
		$permalink = $_REQUEST["permalink"];
		$ECOMMERCE_PRODUCTO = get_ecommerce_producto($token, $permalink);
		//var_dump($ECOMMERCE_PRODUCTO);
	}
	if ($_REQUEST["view"] == "talleres-y-cursos"){
		$permalink = $_REQUEST["permalink"];
		$curso = get_webinars_webinar($token, $permalink);

	}
//==================== GET ARTICULOS FOR BLOG AND ARTICULOS ====================
	if ($_REQUEST["view"] == "blog" || $_REQUEST["view"] == "articulos" || $_REQUEST["view"] == "resultados") {
		$context_info = stream_context_create($opts_get_info);
		$get_data = file_get_contents($global_apiserver.'/public/blog/articulos/activos/', false, $context_info);
		$articulos = json_decode($get_data,true)["data"]; 
		$articulos = array_reverse($articulos);
		$articulos_destacados = array_slice($articulos, 0, 3);
	}
$productos_principales = $SECCIONES["PRINCIPAL"]["productos-inicio"];
for ($i=0; $i < count($productos_principales); $i++) { 
	$producto_principal_dict[$i] = get_ecommerce_producto($token, $productos_principales[$i]);
}

// if (($_SERVER["SERVER_NAME"] == "www.libreriaeldesastre.mx" || $_SERVER["SERVER_NAME"] == "libreriaeldesastre.mx") && $_REQUEST["view"] != "menu") {
// 	echo "<script> location.href='https://www.libreriaeldesastre.mx/menu'; </script>";
// 	exit;
// }

?>

<html lang="zxx">

<head>

	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>Librería | El Desastre</title>
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	

	<!-- Favicons -->
	<link rel="shortcut icon" href="<?php echo $ref_rel; ?>assets/images/logos_ed/Monstruo 1.png" type="image/x-icon">
	<link rel="icon" href="<?php echo $ref_rel; ?>assets/images/logos_ed/Monstruo 1.png" type="image/x-icon">
	
	<!-- Google font (font-family: 'Roboto', sans-serif; Poppins ; Satisfy) -->
	<link href="<?php echo $ref_rel; ?>assets/css.css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
	<link href="<?php echo $ref_rel; ?>assets/css-1.css?family=Poppins:300,300i,400,400i,500,600,600i,700,700i,800" rel="stylesheet">
	<link href="<?php echo $ref_rel; ?>assets/css-2.css?family=Roboto:100,300,400,500,700,900" rel="stylesheet">

	<!-- Stylesheets -->
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/plugins.css">
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/style.css">
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/eldesastresCSS.css">
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/demo10.min.css">
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/style.min.css">   
	<link rel="stylesheet" href="<?php echo $ref_rel;?>assets/marinos.css">
	<link rel="stylesheet" href="<?php echo $ref_rel;?>assets/sante-core.min.css">


	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<!-- Cusom css -->
	<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/custom.css">

	<!-- Modernizer js -->
	<script src="<?php echo $ref_rel; ?>assets/js/vendor/modernizr-3.5.0.min.js"></script>

	<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>

	<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>

	<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 

	<script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
	
	<script src="<?php echo $ref_rel; ?>assets/js/jspdf.debug.js"></script>

	
	

	<script type="text/javascript">
		const GLOBAL_ID = '<?php echo($_SESSION["id_usuario"])?>';
	</script>

	<script>
		<?php echo 'var global_token = "'.$token.'";'; ?>
		<?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
	</script>

	<?php 
        $domain_to_track = 'libreriaeldesastre.mx'; 
        $owa_site_id = '1e78c895ffcc8c5d4b25a2caf6cd496a'; 
        $matomo_site_id = '11'; 
        include "../../functions/clever-analytics-tags.php"; 
    ?>

	<style>
	.loader_first{
		position: fixed;
		z-index: 999999;
		background: #fff;
		width: 100%;
		height: 100%;
	}
	.loader{
		border: 0 soild transparent;
		border-radius: 50%;
		width: 150px;
		height: 150px;
		position: absolute;
		top: calc(50vh - 75px);
		left: calc(50vw - 75px);
	}
	.loader:before, .loader:after{
		content: '';
		border: 1em solid #b3fff4;
		border-radius: 50%;
		width: inherit;
		height: inherit;
		position: absolute;
		top: 0;
		left: 0;
		animation: loader 2s linear infinite;
		opacity: 0;
	}
	.loader:before{
		animation-delay: .5s;
	}
	@keyframes loader{
		0%{
			transform: scale(0);
			opacity: 0;
		}
		50%{
			opacity: 1;
		}
		100%{
			transform: scale(1);
			opacity: 0;
		}
	}
	</style>
	<?php include "../../functions/clever-analytics-tags.php"; ?>
	<script src="<?php echo $global_sitio_server; ?>/functions/nodum.js"></script>
</head>


<body>
      <body>
	  <div class="main-wrapper">
			  <?php
				  require_once ("header.php");
				  if ($_REQUEST["view"] == "")
					  echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
				  else if (file_exists("modules/".$_REQUEST["view"].".php")){
					  include_once "modules/".$_REQUEST["view"].".php";

					  if (file_exists("modules/".$_REQUEST["view"].".js")){
						  echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';
					  }

				  }
					  
				  else
					  echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
				  require_once ("footer.php");
			  ?>
	  </div>         

  </body>  
		
		<!-- <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/jquery.min.js"></script> -->

		
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
		
		<script src="<?php echo $ref_rel; ?>assets/js/bootstrap.bundle.min.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/meanmenu.min.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/nice-select.min.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/wow.min.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/owl.carousel.min.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/magnific-popup.min.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/form-validator.min.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/contact-form-script.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/ajaxchimp.min.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/custom.js"></script>

		<script src="<?php echo $ref_rel; ?>assets/js/qrcode.min.js"></script>
		<script src="<?php echo $ref_rel; ?>assets/js/easy.qrcode.min.js"></script>
		

		<!-- Nuevas librerías agregadas -->
		<script> src="/functions/qrcode.min.js"</script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
		<!-- generate zip files -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
		<script src="https://unpkg.com/jspdf-autotable@3.5.25/dist/jspdf.plugin.autotable.js"></script>
		
		<script>const { jsPDF } = window.jspdf;</script>
		<!-- Fin de las nuevas librerías -->

		<script src="<?php echo $ref_rel; ?>assets/js/popper.min.js"></script>
		<script src="<?php echo $ref_rel; ?>assets/js/bootstrap.min.js"></script>
		<script src="<?php echo $ref_rel; ?>assets/js/plugins.js"></script>
		<script src="<?php echo $ref_rel; ?>assets/js/active.js"></script>
		<script src="<?php echo $ref_rel; ?>assets/js/scripts.bundle.js"></script>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

		<script src="<?php echo $ref_rel; ?>modules/inicio.js"></script>

		<script type="text/javascript">;
		</script>

	 	<script> 
			setTimeout(function(){
	 			$('.loader_first').fadeToggle();
	 		}, 1000);
	 	</script>

	<script data-cfasync="false" src="<?php echo $ref_rel;?>cdn-cgi/scripts/jquery.blockUI.js"></script>

	</body>

	</html>