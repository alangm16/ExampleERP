<?php

// error_reporting(E_ALL);
// ini_set("display_errors",1);

include "../version.php";

$session_lifetime = 3600 * 1; // 1 hour
// ini_set('session.gc_maxlifetime', $session_lifetime);

session_start();
include "common/apiserver.php";

// Lifetime validation
if(isset($_SESSION['usuario']) && isset($_SESSION['token'])) {
	$opts = [
		"http" => [
			"method" => "GET",
			"header" =>
				"token: ".$_SESSION["token"]." \r\n" .
				"sesion: ".$_SESSION["sesion"]."\r\n"
		]
	];

	$context = stream_context_create($opts);
    $response = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/timeout_session/?id='.$_SESSION['usuario']->ID_INSTANCIA, false, $context);
	$response = json_decode($response)[0]->TIMEOUT_SESSION;

    $session_lifetime = is_numeric($response) && $response > 0 ? intval($response) : $session_lifetime;
}

// echo "Lifetime: " . $session_lifetime . "\n";
// echo "LAST_ACTIVITY: " . $_SESSION['LAST_ACTIVITY'] . "\n";
// echo "Time: " . time() . "\n";
// echo "Time-LAST_ACTIVITY: " . strval(time() - $_SESSION['LAST_ACTIVITY']) . "\n";


// ------ Verifica que el usuario haya iniciado sesión -------

if ($_SESSION["logged_in"] != "true") {
    $custom = $_SESSION['usuario']->CSS;
    header("location: ./login/?custom=$custom&nosession");
}

// -----------------------------------------------------------

// ------ Establece un tiempo límite para la sesión -------

if (isset($_SESSION['LAST_ACTIVITY']) && ((time() - $_SESSION['LAST_ACTIVITY']) > $session_lifetime)) { // 3600 * 24 * 2
    // last request was more than 30 minutes ago
    session_unset();     // unset $_SESSION variable for the run-time 
    session_destroy();   // destroy session data in storage
    $custom = $_SESSION['usuario']->CSS;
    header("location: ./login/?custom=$custom&timelimit");
}
$_SESSION['LAST_ACTIVITY'] = time(); // update last activity time stamp

// -----------------------------------------------------------

// ------ Regenera la sesión para evitar ataques de sesión fija -------

if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} else if ((time() - $_SESSION['CREATED']) > 1440) {
    // session started more than 10 minutes ago
    session_regenerate_id(true);    // change session ID for the current session and invalidate old session ID
    $_SESSION['CREATED'] = time();  // update creation time
}

// -----------------------------------------------------------
// $_SESSION["token"] = "7da9ce0ae714de9dc96b0a740aee1cef";

if (isset($_GET["new_token"])){
     $_SESSION["token"] = $_GET["new_token"];
     $opts = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$_SESSION["token"]." \r\n" .
                "sesion: ".$_SESSION["sesion"]."\r\n"
        ]
    ];
    $email = $_SESSION["usuario"]->EMAIL;
    $context = stream_context_create($opts);
    $reponse = file_get_contents(GLOBAL_APISERVER.'/private/usuarios/getbyemail/?email='.$email, false, $context);
    $_SESSION["usuario"] = json_decode($reponse)->data;
    header("location: .");
}

$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$_SESSION["token"]."\r\n"
    ]
];
$email = $_SESSION["usuario"]->EMAIL;
$context = stream_context_create($opts);
$reponse = file_get_contents(GLOBAL_APISERVER.'/public/usuarios/instanciasbyemail/?email='.$email, false, $context);
$INSTANCIAS = json_decode($reponse)->data;

$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$_SESSION["token"]." \r\n" .
            "sesion: ".$_SESSION["sesion"]."\r\n"
    ]
];
$context = stream_context_create($opts);
$reponse = file_get_contents(GLOBAL_APISERVER.'/private/usuarios/permisos/', false, $context);
$MODULOS_VISTAS = json_decode($reponse)->data;

if (isset($_GET["new_sucursal"])){
	if ($_GET["new_sucursal"] == 0) {
		$_SESSION["ubicacion"] = "";	
	} else {	
	    $opts = [
	        "http" => [
	            "method" => "GET",
	            "header" => 
	                "token: ".$_SESSION["token"]." \r\n" .
	                "sesion: ".$_SESSION["sesion"]."\r\n"
	        ]
	    ];
	    $context = stream_context_create($opts);
	    $reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/get_ubicacion/?ubi='.$_GET["new_sucursal"], false, $context);
	    $_SESSION["ubicacion"] = json_decode($reponse)->data[0];
	}
}

$context = stream_context_create($opts);
$reponse = file_get_contents(GLOBAL_APISERVER.'/private/website/sitio/', false, $context);
$WEBSITE = json_decode($reponse)->data;

$context = stream_context_create($opts);
$reponse = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/notificaciones/bytokeninstancia/?hash_instancia='.$_SESSION["token"], false, $context);
$NOTIFICACIONES = json_decode($reponse)->data;

if(!isset($_SESSION["notificaciones"]["campana"][$_SESSION["token"]]) && $NOTIFICACIONES->campana->response === "success") {
	$_SESSION["notificaciones"]["campana"][$_SESSION["token"]] = true;
}

$CONFIGS = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/instancia_config/', false, $context);
$CONFIGS = json_decode($CONFIGS);

$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
$UBICACIONES_USER = count(json_decode($reponse)->data);

//Obtener ID del Módulo
$reponse = file_get_contents(GLOBAL_APISERVER.'/private/usuarios/get_id_modulo/?vistascript='.$_REQUEST["view"], false, $context);
$moduloVisitado = json_decode($reponse)->data[0];

//Módulos de TopNav SUPERSOYA
$reponse = file_get_contents(GLOBAL_APISERVER.'/private/usuarios/modulo_topnav/?idModulo='.$moduloVisitado->ID_MODULO, false, $context);
$topnav = json_decode($reponse)->data;

?>


<!DOCTYPE html>
<html lang="en">
	<!--begin::Head-->
	<head>
		<base href="">
		<meta charset="utf-8" />
		<title>Clever Cloud</title>
		<meta name="description" content="Clever Cloud. Administra todas las operaciones de tu negocio desde un solo lugar" />
		<!-- <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" /> -->
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="canonical" href="https://clevercloudapp.com/" />
		<!--begin::Fonts-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
		<!--end::Fonts-->
		<!--begin::Page Vendors Styles(used by this page)-->
		<link href="assets/plugins/custom/fullcalendar/main.min.css" rel="stylesheet" type="text/css" />
		<link href="assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
		<!--end::Page Vendors Styles-->
		<!--begin::Global Theme Styles(used by all pages)-->
		<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" type="text/css" href="assets/css/fixedHeader.dataTables.min.css">
		<link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
		<link href="assets/plugins/custom/prismjs/prismjs.bundle.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
		<!--end::Global Theme Styles-->
		<!--begin::Layout Themes(used by all pages)-->
		<link href="assets/css/themes/layout/header/base/light.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/themes/layout/header/menu/light.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/themes/layout/brand/dark.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/themes/layout/aside/dark.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/clever.css?version=<?php echo VERSION ?>" rel="stylesheet" type="text/css" />
		<!--end::Layout Themes-->
		<link rel="shortcut icon" href="assets/media/clever/clever-logo.png" />
		<link rel="stylesheet" type="text/css" href="assets/css/jquery.ccpicker.css">
		<script src="common/apiserver.js?version=<?php echo VERSION ?>"></script>
	    <script type="text/javascript">
	        const GLOBAL_TOKEN = '<?php echo($_SESSION["token"])?>';
	        const GLOBAL_SESION = '<?php echo($_SESSION["sesion"])?>';
	        <?php
			echo "var num_ubicaciones_user = '" . $UBICACIONES_USER . "'; ";
			?>
	    </script>
	    <script src="https://js.stripe.com/v3/"></script>
		<?php if($_SERVER['SERVER_NAME'] == 'clevercloudapp.com'): ?>
	    	<!-- Start Open Web Analytics Tracker -->
			<script type="text/javascript">
			//<![CDATA[
			var owa_baseUrl = 'https://dev.clevertechnology.com.mx/owa/';
			var owa_cmds = owa_cmds || [];
			owa_cmds.push(['setSiteId', '00373e41ffb5a13e99bfb09a7aa8723f']);
			owa_cmds.push(['trackPageView']);
			owa_cmds.push(['trackClicks']);

			(function() {
				var _owa = document.createElement('script'); _owa.type = 'text/javascript'; _owa.async = true;
				owa_baseUrl = ('https:' == document.location.protocol ? window.owa_baseSecUrl || owa_baseUrl.replace(/http:/, 'https:') : owa_baseUrl );
				_owa.src = owa_baseUrl + 'modules/base/js/owa.tracker-combined-min.js';
				var _owa_s = document.getElementsByTagName('script')[0]; _owa_s.parentNode.insertBefore(_owa, _owa_s);
			}());
			//]]>
			</script>
			<!-- End Open Web Analytics Code -->
			<!-- Matomo -->
			<script>
			  var _paq = window._paq = window._paq || [];
			  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
			  _paq.push(['trackPageView']);
			  _paq.push(['enableLinkTracking']);
			  (function() {
			    var u="//dev.clevertechnology.com.mx/matomo/";
			    _paq.push(['setTrackerUrl', u+'matomo.php']);
			    _paq.push(['setSiteId', '2']);
			    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
			    g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
			  })();
			</script>
			<!-- End Matomo Code -->
	    <?php endif; ?>
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<?php 
		$toggle_minimized = ""; 
		if ($_REQUEST["view"] == "pos-nueva-venta" || strpos($_REQUEST["view"],"supersoya") !== false) {
			$toggle_minimized = "kt-primary--minimize aside-minimize";  
		}
	?>
	<body id="kt_body" ng-app="angular-app" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading <?php echo $toggle_minimized; ?>">
		
		
		<?php include "top-mobile.php"; ?>

		<!--begin::Main-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Page-->
			<div class="d-flex flex-row flex-column-fluid page">
				
				<?php include "leftnav.php"; ?>

				<!--begin::Wrapper-->
				<div class="d-flex flex-column flex-row-fluid wrapper" id="kt_wrapper">

					<?php include "topnav.php"; ?>
					
					<?php

					    $module = explode("-", $_REQUEST["view"])[0];
						$_SESSION["notificaciones"]["sweetalertred"] = true;
					    if ($_REQUEST["view"] == "") {
					    	$_SESSION["notificaciones"]["sweetalert"] = true;
					        include "modules/0-main.php";
					    }
					    else if($_REQUEST["view"] == "not-permitted") {
					        include "modules/0-not-permitted.php";
					    }
					    else if($_REQUEST["view"] == "template") {
					        include "modules/0-template.php";
					    }
					    else if($_REQUEST["view"] == "terminos-y-condiciones") {
					        include "modules/0-terminos-y-condiciones.php";
					    }
					    else if($_REQUEST["view"] == "aviso-de-privacidad") {
					        include "modules/0-aviso-de-privacidad.php";
					    }
					    else if (file_exists("modules/".$module."/".$_REQUEST["view"].".php")){
					        include "modules/".$module."/".$_REQUEST["view"].".php";
							if($_REQUEST["view"]=="pos-nueva-venta"){
								$_SESSION["notificaciones"]["sweetalert"] = true;
							}
							else if($_REQUEST["view"] == "perfil-suscripciones") {
								$_SESSION["notificaciones"]["sweetalertred"] = false;
							}
					    } else {
					        include "modules/0-file-not-found.php";       
					    }
				    
				    ?>
					
					<?php include "footer.php"; ?>

				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
		</div>
		<!--end::Main-->

		<?php include "offcanvas.php"; ?>

		<!--begin::Global Config(global config for global JS scripts)-->
		<script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#3699FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#E4E6EF", "dark": "#181C32" }, "light": { "white": "#ffffff", "primary": "#E1F0FF", "secondary": "#EBEDF3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#3F4254", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" } }, "font-family": "Poppins" };</script>
		<!--end::Global Config-->
		<!--begin::Global Theme Bundle(used by all pages)-->
	    <script src="assets/plugins/global/plugins.bundle.js"></script>
		<script src="assets/plugins/custom/prismjs/prismjs.bundle.js"></script>
		<script src="assets/js/scripts.bundle.js"></script>
		<!--end::Global Theme Bundle-->
		<!--begin::Page Vendors(used by this page)-->
		<script src="assets/plugins/custom/fullcalendar/fullcalendar.bundle.js"></script>
		<script src="assets/plugins/custom/fullcalendar/main.min.js"></script>
		<script src="assets/plugins/custom/fullcalendar/locales-all.min.js"></script>
		<!--end::Page Vendors-->
		<!--begin::Page Scripts(used by this page)-->
		<script src="assets/js/pages/widgets.js"></script>
		<!--end::Page Scripts-->

		<script src="assets/js/angular.min.js"></script>
    	<script src="assets/js/angular-app.js"></script>
    	<script src="assets/js/vue.js"></script>
    	<script src="assets/js/axios.min.js"></script>
    	<script src="assets/js/qrcode.min.js"></script>
    	<script src="assets/js/JsBarcode.all.min.js"></script>
		<script src="assets/js/print.js"></script>
    	<script type="text/javascript" src="assets/js/jquery/jquery.ccpicker.min.js"></script>
		<script src="assets/js/easy.qrcode.min.js"></script>
		<script src="assets/js/print.min.js"></script>
		<!--Compressorjs-->
		<script src="assets/js/compressor.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js" integrity="sha512-dw+7hmxlGiOvY3mCnzrPT5yoUwN/MRjVgYV7HGXqsiXnZeqsw1H9n9lsnnPu4kL2nx2bnrjFcuWK+P3lshekwQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"></script>

    	<!--begin::Page Vendors(used by pages with datatable)-->
		<script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>
		<script type="text/javascript" src="assets/js/dataTables.fixedHeader.min.js"></script>
		<!--end::Page Vendors-->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
		<script src="https://unpkg.com/jspdf-autotable@3.5.25/dist/jspdf.plugin.autotable.js"></script>
		<script>const { jsPDF } = window.jspdf;</script>
		<!--begin::Page Ckeditor-->
		<?php
		if($_REQUEST["view"] == "blog-secciones-articulo" || $_REQUEST["view"] == "supersoya-producto" || $_REQUEST["view"] == "pearo-vacantes-solicitudes-fase6") {
			echo '<script src="assets/plugins/custom/ckeditor/ckeditor-classic.bundle.js"></script>';
		}else {
			echo '<script src="assets/plugins/custom/ckeditor/ckeditor-balloon.bundle.js"></script>';
		}
		?>
		<!--end::Page Ckeditor-->
		<script src="https://hayageek.github.io/jQuery-Upload-File/4.0.11/jquery.uploadfile.min.js"></script>
    	<?php
		    if ($_REQUEST["view"] == "") {
		        echo '<script src="modules/main.js?version='.VERSION.'"></script>';
		    }
		    else{
		        $module = explode("-", $_REQUEST["view"])[0];
		        echo '<script src="modules/'.$module."/".$_REQUEST["view"].'.js?version='.VERSION.'"></script>';
		    }
		 ?>
		 <script>var HOST_URL = "https://preview.keenthemes.com/metronic/theme/html/tools/preview";</script>
		 <script src="assets/js/pages/custom/user/list-datatable.js"></script>
		 <script src="assets/js/pages/features/charts/apexcharts.js"></script>
		 <script src="https://cdn.jsdelivr.net/npm/@linways/table-to-excel@1.0.4/dist/tableToExcel.min.js"></script>
		 <!-- exceljs -->
		 <?php if($module == "supersoya"): ?>
		 <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js" integrity="sha512-UnrKxsCMN9hFk7M56t4I4ckB4N/2HHi0w/7+B/1JsXIX3DmyBcsGpT3/BsuZMZf+6mAr0vP81syWtfynHJ69JA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
		 <?php endif; ?>
		 <!-- moment-weekday-calc -->
		 <script src="assets/js/moment-weekday-calc.min.js"></script>
		<?php
		if($_SESSION["notificaciones"]["sweetalert"] && $NOTIFICACIONES->sweetalert->response === "success") {

			
				echo "<script>Swal.fire('". $NOTIFICACIONES->sweetalert->data->TITULO ."','". $NOTIFICACIONES->sweetalert->data->DESCRIPCION."','warning')</script>";
            
			
			$_SESSION["notificaciones"]["sweetalert"] = false;
		}
		if($_SESSION["notificaciones"]["sweetalertred"] && $NOTIFICACIONES->sweetalertred->response === "success") {

			echo"<script>Swal.fire({
				title: '". $NOTIFICACIONES->sweetalertred->data->TITULO ."',
				text:'". $NOTIFICACIONES->sweetalertred->data->DESCRIPCION."',
				icon: 'error',
				allowOutsideClick: false,
				allowEscapeKey: false
			  }).then((result) => {
				
				if (result.isConfirmed) {
					location.href='./?view=perfil-suscripciones&menu=perfil-suscripciones';
				} 
			  })
			  </script>";
		//	echo "<script>Swal.fire('". $NOTIFICACIONES->sweetalertred->data->TITULO ."','". $NOTIFICACIONES->sweetalertred->data->DESCRIPCION."','error')</script>";
		
		
		$_SESSION["notificaciones"]["sweetalertred"] = false;
	}
    	?>
    	<script type="text/javascript">
    		$("#div-not").click(function() {    			
    			$("#span-not").hide(); 
    			axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
				axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
				axios.get( './notifications/notificacion-campana.php/?token=' + GLOBAL_TOKEN )
				     .then(response => {
				     	console.log(response);
				     })
				     .catch(error => {
				     	console.log(error);
				     })
    		});
    	</script>
	</body>
	<!--end::Body-->
</html>