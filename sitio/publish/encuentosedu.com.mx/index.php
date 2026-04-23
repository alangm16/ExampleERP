<?php
require "../../../version.php";
require '../../functions/apicalls.php';
require "../../functions/apiserver.php";
$token = 'c1e9832c62e1704cf7ea7c408e633efd367';
session_start();


if (isset($_REQUEST["logout"]) && $_REQUEST["logout"] == "true") {
    session_unset();
    session_destroy();
    echo '<script> window.location = "./inicio";</script>';
    exit();
}
//Agregar vistas segun se requiera login o no
$vistaRequiereLogin =["start", "vista-curso"];
$vistaNoRequiereLogin=["inicio"];
if (!isset($_SESSION["logged_in"]) && !$_SESSION["logged_in"] == "true") {
    foreach($vistaRequiereLogin as $view){
        if($_REQUEST["view"] == $view){
            echo '<script> window.location = "./inicio";</script>';
            exit();
        }
    }
}else{
    foreach($vistaNoRequiereLogin as $view){
        if($_REQUEST["view"] == $view){
            echo '<script> window.location = "./start";</script>';
            exit();
        }
    }
}




if (isset($_REQUEST["login"])) {
    if (isset($_POST['recordar_usuario'])) {
        // Configura el tiempo de expiración de la cookie (por ejemplo, 30 días)
        $tiempo_expiracion = time() + (30 * 24 * 60 * 60);
        // Crea una cookie para recordar el nombre de usuario
        setcookie('nombre_usuario', $_POST['email'], $tiempo_expiracion, "/");
        setcookie('contraseña_usuario', $_POST['password'], $tiempo_expiracion, "/");
    } else {
        // Elimina las cookies estableciendo un tiempo de expiración pasado
        setcookie('nombre_usuario', '', time() - 3600, "/");
        setcookie('contraseña_usuario', '', time() - 3600, "/");
    }

    $email = $_REQUEST["email"];
    $password = $_REQUEST["pass"];
    $mensaje_error = "";
    $_SESSION["token"] = $token;

    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "token: " . $_SESSION["token"] . " \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver . '/public/usuarios/login/usuarios/publicos/fundacion-en-cuentos/?email=' . $email . '&pass=' . $password, false, $context);
    $usuario = json_decode($response);

    if ($usuario != null) {
        if ($usuario->response == "success") {
            $_SESSION["logged_in"] = "true";
            $_SESSION["usuario"] = $usuario->data->EMAIL;
            $_SESSION["nombre_usuario"] = ($usuario->data->APELLIDOS == "") ? $usuario->data->NOMBRE : $usuario->data->NOMBRE + ' ' + $usuario->data->APELLIDOS;
            $_SESSION["sesion"] = $usuario->data->HASH;
            $_SESSION["id_usuario"] = $usuario->data->ID_USUARIO;
            $email = $usuario->data->EMAIL;
            echo '<script> window.location = "./start";</script>';
            exit();
        } else {
            $mensaje_error = $usuario->message;
        }
    } else {
        $mensaje_error = "Acceso incorrecto, error no controlado";
    }
}

    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];

    $context = stream_context_create($opts_post);
    $dos_niveles = array("articulo");
    $ref_rel = "./";
    if(in_array($_REQUEST["view"], $dos_niveles))
    {
        $ref_rel = "../";
    }

    $SECCIONES = get_secciones($token);

    // =========================================================================
    // OBTENER DATOS DEL POPUP
    // =========================================================================

    $popup_data = null;
    $entidad = "public/website";

    $identificador_pagina = (!empty($_REQUEST['id'])) ? $_REQUEST['id'] : ($_REQUEST['view'] ?? 'inicio');
    $popup_api_url = $global_apiserver . "/{$entidad}/popup-pagina/?identificador=" . urlencode($identificador_pagina);

    if (!empty($_REQUEST['ID_CURSO']))
    {
        $popup_api_url .= "&ID_CURSO=" . urlencode($_REQUEST['ID_CURSO']);
    }
    if (!empty($_REQUEST['ARTICULO']))
    {
        $popup_api_url .= "&ARTICULO=" . urlencode($_REQUEST['ARTICULO']);
    }

    $popup_api_response = @file_get_contents($popup_api_url, false, $context);
    $popup_response_data = json_decode($popup_api_response, true);

    if($popup_response_data && $popup_response_data['response'] === 'success' && !empty($popup_response_data['data']))
    {
        $popup_data = $popup_response_data['data'];
    }

	if(!empty($popup_data))
	{
		$imagen_url = (!empty($popup_data['IMAGEN'])) ? "{$global_public_repo}/{$popup_data['IMAGEN']}" : '';
		$titulo = (!empty($popup_data['TITULO']) && $popup_data['TITULO'] !== null) ? $popup_data['TITULO'] : '';
		$subtitulo = (!empty($popup_data['SUBTITULO']) && $popup_data['SUBTITULO'] !== null) ? $popup_data['SUBTITULO'] : '';
		$texto = (!empty($popup_data['TEXTO']) && $popup_data['TEXTO'] !== null) ? $popup_data['TEXTO'] : '';
		$descripcion_larga = (!empty($popup_data['DESCRIPCION_LARGA']) && $popup_data['DESCRIPCION_LARGA'] !== null) ? $popup_data['DESCRIPCION_LARGA'] : '';
		$texto_destacado = (!empty($popup_data['TEXTO_DESTACADO']) && $popup_data['TEXTO_DESTACADO'] !== null) ? $popup_data['TEXTO_DESTACADO'] : '';
		$boton_texto = (!empty($popup_data['BOTON_TEXTO']) && $popup_data['BOTON_TEXTO'] !== null) ? $popup_data['BOTON_TEXTO'] : '';
		$boton_link = (!empty($popup_data['BOTON_LINK']) && $popup_data['BOTON_LINK'] !== null) ? $popup_data['BOTON_LINK'] : '#';
		?>
		<div id="popup-modal" class="popup-modal-overlay popup-cloak" style="display: none !important;">
			<div class="popup-modal-content">
				<?php if(!empty($titulo)): ?>
				<div class="popup-modal-header">
					<button type="button" class="popup-modal-close" aria-label="Cerrar" onclick="document.getElementById('popup-modal').style.display='none';">✕</button>
					<div class="popup-modal-icon">
						<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" fill="#F89D35"/>
						</svg>
					</div>
					<h2 class="popup-modal-header-title"><?= htmlspecialchars($titulo); ?></h2>
					<?php if(!empty($subtitulo)): ?>
					<p class="popup-modal-header-subtitle"><?= htmlspecialchars($subtitulo); ?></p>
					<?php endif; ?>
				</div>
				<?php endif; ?>
				<div class="popup-modal-body">
					<?php if(!empty($imagen_url)): ?>
					<div class="popup-modal-image" style="background-image: url('<?= htmlspecialchars($imagen_url); ?>');"></div>
					<?php endif; ?>
					<div class="popup-modal-content-section">
						<?php if(!empty($descripcion_larga)): ?>
						<div class="popup-info-block">
							<div class="popup-info-icon">
								<i class="fas fa-info-circle"></i>
							</div>
							<div class="popup-info-text">
								<span class="popup-info-value"><?= htmlspecialchars($descripcion_larga); ?></span>
							</div>
						</div>
						<?php endif; ?>
						<?php if(!empty($texto)): ?>
						<div class="popup-info-block">
							<div class="popup-info-icon">
								<i class="fas fa-chart-bar"></i>
							</div>
							<div class="popup-info-text">
								<span class="popup-info-value"><?= htmlspecialchars($texto); ?></span>
							</div>
						</div>
						<?php endif; ?>
						<?php if(!empty($texto_destacado)): ?>
						<div class="popup-results-box">
							<div class="popup-results-dots">
								<span></span><span></span><span></span>
							</div>
							<p class="popup-results-text"><?= htmlspecialchars($texto_destacado); ?></p>
						</div>
						<?php endif; ?>
						<?php if(!empty($boton_texto)): ?>
						<a href="<?= htmlspecialchars($boton_link); ?>" class="popup-modal-button" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($boton_texto); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
		<script>
			(function(){
				var popupKey = 'popup_start_shown';
				var modalShown = false;
				var checkCount = 0;
				var maxChecks = 20;
				
				if(localStorage.getItem(popupKey) === 'true'){
					return;
				}
				
				function showModal(){
					if(modalShown) return;
					checkCount++;
					
					var modal = document.getElementById('popup-modal');
					if(!modal) return;
					
					var testDiv = document.createElement('div');
					testDiv.className = 'popup-modal-overlay';
					testDiv.style.cssText = 'position: absolute; visibility: hidden; top: -9999px;';
					document.body.appendChild(testDiv);
					var computedStyle = window.getComputedStyle(testDiv);
					var hasPosition = computedStyle && computedStyle.position === 'fixed';
					document.body.removeChild(testDiv);
					
					if(hasPosition || checkCount >= maxChecks){
						modalShown = true;
						modal.classList.remove('popup-cloak');
						modal.style.removeProperty('display');
						modal.style.setProperty('display', 'flex', 'important');
						modal.style.setProperty('visibility', 'visible', 'important');
						modal.style.setProperty('opacity', '1', 'important');
						
						localStorage.setItem(popupKey, 'true');
						
						var closeButton = modal.querySelector('.popup-modal-close');
						if(closeButton){
							closeButton.addEventListener('click', function(){
								localStorage.setItem(popupKey, 'true');
							});
						}
					}
					else{
						setTimeout(showModal, 50);
					}
				}
				
				function initModal(){
					setTimeout(showModal, 1);
				}
				
				if(document.readyState === 'complete'){
					initModal();
				}
				else{
					window.addEventListener('load', initModal);
				}
			})();
		</script>
		<?php
	}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">

        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="<?=$ref_rel;?>assets/images/favicon/en-cuentos.ico">
        <link rel="shortcut icon" href="<?=$ref_rel;?>assets/images/favicon/en-cuentos.ico">
        <link rel="apple-touch-icon" sizes="180x180" href="<?=$ref_rel;?>assets/images/favicon/en-cuentos.ico">
        <meta name="msapplication-TileImage" content="<?=$ref_rel;?>assets/images/favicon/en-cuentos.ico">
        <meta name="msapplication-TileColor" content="#F89D35">
        <meta name="theme-color" content="#F89D35">

        <!-- SEO Meta Tags -->
        <meta name="author" content="Fundación en Cuentos te Encuentro">
        <meta name="robots" content="index, follow">
        <meta name="googlebot" content="index, follow">
        <meta name="bingbot" content="index, follow">
        
        <!-- Open Graph Meta Tags -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Fundación en Cuentos te Encuentro">
        <meta property="og:title" content="Fundación en Cuentos te Encuentro - Educación Emocional y Desarrollo Personal">
        <meta property="og:description" content="Plataforma educativa especializada en educación emocional, desarrollo personal y bienestar. Cursos, recursos y herramientas para el crecimiento personal y profesional.">
        <meta property="og:url" content="https://encuentosedu.com.mx">
        <meta property="og:image" content="https://encuentosedu.com.mx/assets/images/logo/logo1.jpeg">
        <meta property="og:image:secure_url" content="https://encuentosedu.com.mx/assets/images/logo/logo1.jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Fundación en Cuentos te Encuentro - Logo">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:locale" content="es_MX">
        
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Fundación en Cuentos te Encuentro - Educación Emocional y Desarrollo Personal">
        <meta name="twitter:description" content="Plataforma educativa especializada en educación emocional, desarrollo personal y bienestar.">
        <meta name="twitter:image" content="https://encuentosedu.com.mx/assets/images/logo/logo1.jpeg">
        <meta name="twitter:image:alt" content="Fundación en Cuentos te Encuentro - Logo">
        
        <!-- Canonical URL -->
        <link rel="canonical" href="https://encuentosedu.com.mx">
        
        <!-- Language Alternates -->
        <link rel="alternate" hreflang="es" href="https://encuentosedu.com.mx?lang=es">
        <link rel="alternate" hreflang="x-default" href="https://encuentosedu.com.mx">
        
        <!-- Sitemap and Robots -->
        <link rel="sitemap" type="application/xml" title="Sitemap" href="<?=$ref_rel;?>sitemap.xml">
        <link rel="sitemap" type="application/xml" title="Sitemap" href="https://encuentosedu.com.mx/sitemap.xml">
        <link rel="robots" href="<?=$ref_rel;?>robots.txt">
        <link rel="robots" href="https://encuentosedu.com.mx/robots.txt">
        
        <!-- Structured Data -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "EducationalOrganization",
            "name": "Fundación en Cuentos te Encuentro",
            "url": "https://encuentosedu.com.mx",
            "logo": "https://encuentosedu.com.mx/assets/images/logo/logo1.jpeg",
            "description": "Plataforma educativa especializada en educación emocional, desarrollo personal y bienestar.",
            "address": {
                "@type": "PostalAddress",
                "addressCountry": "MX"
            },
            "contactPoint": {
                "@type": "ContactPoint",
                "email": "contacto@encuentosedu.com.mx",
                "contactType": "customer service"
            },
            "foundingDate": "2020",
            "founder": {
                "@type": "Person",
                "name": "Fundación en Cuentos te Encuentro Team"
            },
            "sameAs": [
                "https://www.facebook.com/fundacionencuentos",
                "https://www.youtube.com/channel/UCTWZbhAYuel7pqvKQlWBxWA",
                "https://www.instagram.com/encuentosteencuentro/",
                "https://encuentos.com.mx/"
            ],
            "service": [
                {
                    "@type": "Service",
                    "name": "Educación Emocional",
                    "description": "Cursos y recursos para el desarrollo de inteligencia emocional"
                },
                {
                    "@type": "Service", 
                    "name": "Desarrollo Personal",
                    "description": "Herramientas y metodologías para el crecimiento personal"
                },
                {
                    "@type": "Service",
                    "name": "Bienestar Integral", 
                    "description": "Programas para el bienestar físico, mental y emocional"
                },
                {
                    "@type": "Service",
                    "name": "Formación Docente",
                    "description": "Capacitación especializada para educadores"
                }
            ]
        }
        </script>

        <!-- Basic Meta Tags -->
        <meta name="description" content="Fundación en Cuentos te Encuentro - Plataforma educativa especializada en educación emocional, desarrollo personal y bienestar. Cursos, recursos y herramientas para el crecimiento personal y profesional.">
        <meta name="keywords" content="educación emocional, desarrollo personal, bienestar, cursos online, formación docente, inteligencia emocional, crecimiento personal, educación, México, plataforma educativa, fundación en cuentos">
        
        <!-- Title -->
        <title>Fundación en Cuentos te Encuentro - Educación Emocional y Desarrollo Personal | México</title>

        <!-- CSS
        ============================================ -->
        
        <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">  -->  
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/dropzone.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/vendor/bootstrap.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/encuentos.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/styles.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/estilos.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/vendor/slick.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/vendor/slick-theme.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/sal.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/feather.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/fontawesome.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/euclid-circulara.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/swiper.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/odometer.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/animation.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/bootstrap-select.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/jquery-ui.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/magnigy-popup.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/plyr.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins/jodit.min.css" />   

        <!-- Iconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Variables Clever -->
        <!-- <script src="<?php echo $ref_rel;?>assets/js/day.min.js"></script> -->
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
        <script><?php echo 'let global_token = "'.$token.'";'; ?></script>
        <!-- ---------------- DATE PICKER ------------------   -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js" defer></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;700;900&display=swap" rel="stylesheet">
        <?php 
            $domain_to_track = 'encuentosedu.com.mx'; 
            $owa_site_id = ''; 
            $matomo_site_id = '25'; 
            include "../../functions/clever-analytics-tags.php"; 
        ?>
        <script type="text/javascript">
	        const GLOBAL_TOKEN = '<?php echo($_SESSION["token"])?>';
            const GLOBAL_SESION = '<?php echo($_SESSION["sesion"])?>';
            const GLOBAL_ID = '<?php echo($_SESSION["id_usuario"])?>';
            <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
	    </script>
    </head>

    <body>

        <?php
            // PERMITIR robots.txt y sitemap.xml
            $request_uri = $_SERVER['REQUEST_URI'];

            if (preg_match('/robots\.txt$/i', $request_uri)) {
                header('Content-Type: text/plain; charset=utf-8');
                header('Cache-Control: public, max-age=3600');
                readfile("robots.txt");
                exit;
            }

            if (preg_match('/sitemap\.xml$/i', $request_uri)) {
                header('Content-Type: application/xml; charset=utf-8');
                header('Cache-Control: public, max-age=3600');
                readfile("sitemap.xml");
                exit;
            }

            if ($_REQUEST['view'] != 'vista-curso') {
                require_once("header.php");
            }

            if ($_REQUEST["view"] == "")
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            else if (file_exists("modules/".$_REQUEST["view"].".php"))
                include_once "modules/".$_REQUEST["view"].".php";
            else
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            if (file_exists("modules/".$_REQUEST["view"].".js"))
                    echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';

            if ($_REQUEST['view'] != 'vista-curso') {
                        require_once("footer.php");
                    }
        ?>
        
        <!-- JS
    ============================================ -->
        <!-- Modernizer JS -->
        <script src="<?php echo $ref_rel;?>assets/js/vendor/modernizr.min.js"></script>
        <!-- jQuery JS -->
        <script src="<?php echo $ref_rel;?>assets/js/vendor/jquery.js"></script>
        <!-- Bootstrap JS -->
        <script src="<?php echo $ref_rel;?>assets/js/vendor/bootstrap.min.js"></script>
        <!-- sal.js -->
        <script src="<?php echo $ref_rel;?>assets/js/vendor/sal.js"></script>
        <!-- Dark Mode Switcher -->
        <script src="<?php echo $ref_rel;?>assets/js/vendor/js.cookie.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/jquery.style.switcher.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/swiper.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/jquery-appear.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/odometer.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/backtotop.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/isotop.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/imageloaded.js"></script>
    
        <script src="<?php echo $ref_rel;?>assets/js/vendor/wow.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/waypoint.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/easypie.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/text-type.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/jquery-one-page-nav.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/bootstrap-select.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/jquery-ui.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/magnify-popup.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/paralax-scroll.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/paralax.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/countdown.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/plyr.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/jodit.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/Sortable.min.js"></script>
        <!-- Main JS -->
        <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>
        
        <!-- Toastr -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    </body>
</html>