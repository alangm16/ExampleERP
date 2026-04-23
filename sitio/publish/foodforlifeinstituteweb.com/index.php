<?php
require "../../../version.php";
require '../../functions/apicalls.php';
require "../../functions/apiserver.php";
$token = '8878cbce19174eec416685e1fbb147cb';
$SECCIONES = get_secciones($token);
session_start();
$opts_post = [
    "http" => [
        "method" => "GET",
        "header" =>
            "token: " . $token . " \r\n"
    ]
];
$dos_niveles = array("articulo");
$ref_rel = "./";
$ref_ext = "../";
if (in_array($_REQUEST["view"], $dos_niveles)) {
    $ref_rel = "../";
     $ref_ext = "../../";  // Retroceder 3 niveles si la condición se cumple
}

$host = $_SERVER['HTTP_HOST'];

if ($host === 'foodforlifeinstitute.com') {
     $ref_ext = 'https://alumnas.foodforlifeinstitute.com';
} else {
    $ref_ext = "../foodforlifeinstitute.com";
}

// =========================================================================
// OBTENER METADATOS
// =========================================================================

$current_view = $_REQUEST["view"] ?? "inicio";
$current_permalink = $_REQUEST["permalink"] ?? null;

$seo_data = null;
$api_url = $global_apiserver . "/public/website/metadatos/?pagina=" . urlencode($current_view);

if($current_permalink && $current_permalink !== '') {
    $api_url .= "&permalink=" . urlencode($current_permalink);
}

$options = [
    "http" => [
        "method" => "GET",
        "header" => "token: " . $token . " \r\n" . "seston: " . ($_SESSION["sesion"] ?? "") . "\r\n"
    ]
];
$context = stream_context_create($options);

$api_response = @file_get_contents($api_url, false, $context);
$response_data = json_decode($api_response, true);

if ($response_data && $response_data['response'] === 'success' && !empty($response_data['data'])) {
    $seo_data = $response_data['data'];
}

// =========================================================================
// OBTENER DATOS DEL POPUP
// =========================================================================

$popup_data = null;
$entidad = "public/website";

$identificador_pagina = (!empty($current_permalink)) ? $current_permalink : $current_view;
$popup_api_url = $global_apiserver . "/{$entidad}/popup-pagina/?identificador=" . urlencode($identificador_pagina);
$popup_api_response = @file_get_contents($popup_api_url, false, $context);
$popup_response_data = json_decode($popup_api_response, true);

if ($popup_response_data && $popup_response_data['response'] === 'success' && !empty($popup_response_data['data'])) {
    $popup_data = $popup_response_data['data'];
}

$BASE_URL = 'https://' . $_SERVER['HTTP_HOST'];
$default_title = 'Food For Life Institute | Salud, Nutrición y Bienestar Integral';
$default_description = 'Food for Life Institute transforma vidas con diplomados en nutrición integral y psiconutrición, avalados por CONOCER. Aprende, conecta y crece en comunidad.';
$default_image = $BASE_URL . '/assets/images/logo_og.jpg';

$seo_title = $seo_data['META_TITULO'] ?? $default_title;
$seo_description = $seo_data['META_DESCRIPCION'] ?? $default_description;
$seo_robots = $seo_data['META_ROBOTS'] ?? 'index, follow';
$seo_keywords = $seo_data['META_KEYWORDS'] ?? 'test';
$seo_url_canonica = str_replace('{{BASE_URL}}', $BASE_URL, $seo_data['URL_CANONICA'] ?? $BASE_URL . '/' . $current_view);
$seo_og_title = $seo_data['OG_TITULO'] ?? $seo_title;
$seo_og_description = $seo_data['OG_DESCRIPCION'] ?? $seo_description;
$seo_og_image = str_replace('{{BASE_URL}}', $BASE_URL, $seo_data['OG_IMAGEN_URL'] ?? $default_image);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Pixel Code -->
    <?php if ($_SERVER['HTTP_HOST'] === 'foodforlifeinstitute.com') : ?>
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1482148716093261');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1482148716093261&ev=PageView&noscript=1"
    /></noscript>
    <?php endif; ?>
    <!-- End Meta Pixel Code -->

    <!-- Google tag (gtag.js) -->
    <?php if ($_SERVER['HTTP_HOST'] === 'foodforlifeinstitute.com') : ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-X603K9YQVP"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-X603K9YQVP');
    </script>
    <?php endif; ?>
    <!-- End Google tag (gtag.js) -->

    <!-- Google Tag Manager -->
    <?php if ($_SERVER['HTTP_HOST'] === 'foodforlifeinstitute.com') : ?>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-NTF4VHQ7');</script>
    <?php endif; ?>
    <!-- End Google Tag Manager -->

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">

    <!-- SEO Dinámico -->
    <title><?= htmlspecialchars($seo_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($seo_description) ?>">
    <meta name="robots" content="<?= htmlspecialchars($seo_robots) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($seo_keywords) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($seo_url_canonica) ?>">
    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars($seo_og_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($seo_og_description) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($seo_og_image) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($seo_url_canonica) ?>">
    <meta property="og:type" content="website">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="<?=$ref_rel?>assets/images/favicon.png">

    <!-- LINKS AGREGADOS DEL TEMA-->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.1/css/all.css" crossorigin="anonymous">
    <!-- Icon Font CSS -->
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/plugins/icofont.min.css">
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/plugins/flaticon.css">
    <link href="https://fonts.googleapis.com/css?family=GFS+Didot" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/plugins/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">


    <!-- Plugins CSS -->
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/plugins/bootstrap.min.css">
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/plugins/animate.min.css">
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/plugins/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/plugins/magnific-popup.css">
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/plugins/nice-select.css">

    <!-- Main Style CSS -->
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/style.css?version=<?= VERSION ?>">
    <link rel="stylesheet" href="<?=$ref_rel?>assets/css/estilos.css?version=<?= VERSION ?>">

    <!-- Iconos lucide -->
    <link rel="stylesheet" href="<?=$ref_rel?>aula/assets/css/iconos/lucide.css">
    <!--FIN DE LOS LINKS AGREGADOS -->

    <meta name="CleverCloud" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Title -->
    <title></title>
    <link rel="shortcut icon" href="" type="image/x-icon">
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Variables Clever -->
    <!-- <script src="<?php echo $ref_rel; ?>assets/js/day.min.js"></script> -->
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script><?php echo 'let global_token = "' . $token . '";'; ?></script>
    <!-- ---------------- DATE PICKER ------------------   -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <?php
        $domain_to_track = 'foodforlifeinstitute.com';
        $owa_site_id = '';
        $matomo_site_id = '23';
        include "../../functions/clever-analytics-tags.php";
    ?>
    <script src="/click-tracker.js"></script>
    <script src="/heatmap-viewer.js"></script>
    <script type="text/javascript">
        const GLOBAL_TOKEN = '<?php echo($_SESSION["token"])?>';
        const GLOBAL_SESION = '<?php echo($_SESSION["sesion"])?>';
        const GLOBAL_ID = '<?php echo($_SESSION["id_usuario"])?>';
        const GLOBAL_LOGGED_IN = '<?php echo($_SESSION["logged_in"])?>';
        <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
    </script>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <?php if ($_SERVER['HTTP_HOST'] === 'foodforlifeinstitute.com') : ?>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NTF4VHQ7"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <?php endif; ?>
    <!-- End Google Tag Manager (noscript) -->

    <?php

    // PERMITIR robots.txt Y sitemap.xml
    $request_uri = $_SERVER['REQUEST_URI'];

    if (preg_match('/robots\.txt$/i',$request_uri)){
        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        readfile("robots.txt");
        exit;
    }

    if (preg_match('/sitemap\.xml$/i',$request_uri)){
        header('Content-Type: application/xml; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        readfile("sitemap.xml");
        exit;
    }

    require_once("header.php");
    if ($_REQUEST["view"] == "")
        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
    else if (file_exists("modules/" . $_REQUEST["view"] . ".php"))
        include_once "modules/" . $_REQUEST["view"] . ".php";
    else
        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
    if (file_exists("modules/" . $_REQUEST["view"] . ".js"))
        echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
    echo '<script type="text/javascript" src="' . $ref_rel . 'modules/' . $_REQUEST["view"] . '.js?version=' . VERSION . '"></script>';

    require_once("footer.php");
    ?>

    <!-- EXTERNAL SCRIPTS -->
    <!-- Modernizer & jQuery JS -->
    <script src="<?=$ref_rel?>assets/js/vendor/modernizr-3.11.2.min.js"></script>
    <script src="<?=$ref_rel?>assets/js/vendor/jquery-3.5.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="<?=$ref_rel?>assets/js/plugins/popper.min.js"></script>
    <script src="<?=$ref_rel?>assets/js/plugins/bootstrap.min.js"></script>

    <!-- Plugins JS -->
    <script src="<?=$ref_rel?>assets/js/plugins/swiper-bundle.min.js"></script>
    <script src="<?=$ref_rel?>assets/js/plugins/jquery.magnific-popup.min.js"></script>
    <script src="<?=$ref_rel?>assets/js/plugins/jquery.nice-select.min.js"></script>
    <script src="<?=$ref_rel?>assets/js/plugins/video-playlist.js"></script>
    <script src="<?=$ref_rel?>assets/js/plugins/ajax-contact.js"></script>


    <!-- Main JS -->
    <script src="<?=$ref_rel?>assets/js/main.js"></script>
    <!-- ============================================= -->

    <div class="whatsapp-fixed">
      <a class="whatsapp-fixed-a" href="https://wa.me/525538999297" target="_blank"><i class="fab fa-whatsapp"></i> </a>
    </div> 

    <div class="boton-fixed">
      <a class="boton-fixed-a" href="./contacto"><i class="fas fa-seedling"></i> Más información</a>
    </div> 

    <div data-click-tracker="auto" data-visual-feedback="true" data-show-status="true"></div>

</body>

</html>