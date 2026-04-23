<?php 
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    require "functions/seo_helper.php";
    $token = 'd9128e713b6cf4702c5528e903b77396dbc';
    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];
    $dos_niveles = array("articulo");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }

    $SECCIONES = get_secciones($token);
    
    // Lista de páginas válidas en la carpeta modules
    $paginasValidas = ['inicio', 'directors', 'about-us', 'umbral', 'contact', 'directors-new', 'umbral-new'];

    $current_view = $_REQUEST["view"] ?? "inicio";
    $current_director = $_REQUEST["director"] ?? null;

    $seo_data = get_seo_data($token, $current_view, $current_director);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
        <!-- LINKS AGREGADOS DEL TEMA-->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/icofont.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/meanmenu.min.css">
		<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/shortcode/shortcodes.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css?version=<?= VERSION ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/responsive.css?version=<?= VERSION ?>">
		
        <!--FIN DE LOS LINKS AGREGADOS -->
        
        <!-- SEO Dinámico -->
        <?php render_seo_tags($seo_data); ?>
        
        <!-- Schema.org -->
        <?php 
            $lang = detect_user_language();
            render_schema_org($lang); 
        ?>
        
        <meta name="CleverCloud" content="">
        <link rel="shortcut icon" href="<?=$ref_rel;?>00_Cicatriz/05_BrandSign/300ppi/CIC_BS00.png" type="image/png">
        <link rel="icon" type="image/png" sizes="32x32" href="<?=$ref_rel;?>00_Cicatriz/05_BrandSign/300ppi/CIC_BS00.png">
        <meta name="theme-color" content="#000000">
        <!-- Iconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Variables Clever -->
        <!-- <script src="<?php echo $ref_rel;?>assets/js/day.min.js"></script> -->
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script><?php echo 'let global_token = "'.$token.'";'; ?></script>
        <!-- ---------------- DATE PICKER ------------------   -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js" defer></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;700;900&display=swap" rel="stylesheet">
        <?php 
            $domain_to_track = ''; 
            $owa_site_id = ''; 
            $matomo_site_id = ''; 
            include "../../functions/clever-analytics-tags.php"; 
        ?>
        <script type="text/javascript">
	        const GLOBAL_TOKEN = '<?php echo($_SESSION["token"])?>';
            const GLOBAL_SESION = '<?php echo($_SESSION["sesion"])?>';
            const GLOBAL_ID = '<?php echo($_SESSION["id_usuario"])?>';
            <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
	    </script>
        <script src="<?php echo $global_sitio_server; ?>/functions/nodum.js"></script>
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

            require_once("header.php");
            
            // MODIFICACIÓN PRINCIPAL: Nueva lógica de redirección
            if ($_REQUEST["view"] == "") {
                // Si no se especifica vista, redirige a inicio por defecto
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            } else if (file_exists("modules/".$_REQUEST["view"].".php") && in_array($_REQUEST["view"], $paginasValidas)) {
                // Si existe el archivo y está en la lista de páginas válidas, lo incluye
                include_once "modules/".$_REQUEST["view"].".php";
            } else {
                // Si no es una página válida, redirige a inicio
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            }
            
            // Carga el JS específico de la página si existe y es una página válida
            if (file_exists("modules/".$_REQUEST["view"].".js") && in_array($_REQUEST["view"], $paginasValidas)) {
                echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
                // Cargar HLS.js solo para páginas que usan videos
                if (in_array($_REQUEST["view"], ['inicio', 'directors-new', 'umbral', 'directors', 'contact', 'about-us'])) {
                    echo '<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>';
                }
                echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js?version=' . VERSION . '"></script>';
            }

            $sinFooter = ['directors-new', 'umbral-new'];

            if (!in_array($_REQUEST["view"], $sinFooter)) {
                require_once("footer.php");
            }
        ?>

        <!-- EXTERNAL SCRIPTS
        ============================================= -->   

        <script src="<?=$ref_rel;?>assets/js/main.js?version=<?= VERSION ?>"></script>
        <script src="<?= $ref_rel; ?>lang/idiomas.js?version=<?= VERSION ?>"></script>
    </body>
</html>