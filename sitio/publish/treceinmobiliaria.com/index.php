<?php 
    require "../../../version.php";
    require '../../functions/apicalls.php';
    $token = '51b6464ad461b9ac9ad283ce5ac56434';

    $SECCIONES = get_secciones($token);
    // if($_REQUEST["view"]=="propiedades"){
    //     $id=$_REQUEST["id"];
    //     $PROPIEDAD=get_ecommerce_producto($token,$id);
    // }

$PRODUCTOS_DESTACADOS = $SECCIONES["INICIO"]["productos-producto"];
$dos_niveles = array("propiedades");
$ref_rel = "./";
if (in_array($_REQUEST["view"], $dos_niveles)) {
    $ref_rel = "../";
}

$opts_post = [
    "http" => [
        "method" => "GET",
        "header" =>
            "token: ".$token." \r\n"
    ]
];
$context_post = stream_context_create($opts_post);
$propiedades_preventa = file_get_contents($global_apiserver . '/public/bienes-raices/propiedades/preventa/', false, $context_post);
$prop_prev = json_decode($propiedades_preventa, true); 
for ($i = 0; $i < count($prop_prev); $i++) {
    $PRODUCTOS_DESTACADOS_DICT[$i] = get_bienes_propiedad($token, $prop_prev[$i]);
}
?>



<!DOCTYPE html>
<html lang="en">
<style>
    .color {
        background-color: #B79F5B !important;
        color: #B79F5B !important;
    }
    </style>

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-699894116"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'AW-699894116');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">    
    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/jquery-ui.css">
    <!--====== Favicon Icon ======-->
    <link rel="icon" href="<?=$ref_rel;?>assets/images/FAVICON-LOGO.png" sizes="32x32" />
    <link rel="icon" href="<?=$ref_rel;?>assets/images/FAVICON-LOGO.png" sizes="192x192" />
    <link rel="apple-touch-icon" href="<?=$ref_rel;?>assets/images/FAVICON-LOGO.png" />
    <script src="<?=$ref_rel;?>assets/js/jquery-3.5.1.min.js"></script>
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/font/flaticon.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/fontawesome-all.min.css">
    <!-- <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/fontawesome-5-all.min.css"> -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/font-awesome.min.css">
     <!-- LEAFLET MAP -->
    <!-- <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/leaflet.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/leaflet-gesture-handling.min.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/leaflet.markercluster.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/leaflet.markercluster.default.css"> -->

    <!-- ARCHIVES CSS -->
    <!-- <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/timedropper.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/datedropper.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/swiper.min.css"> -->

    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/search.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animate.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/aos.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/aos2.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/lightcase.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/menu.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/slick.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/styles.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/maps.css">
    <!-- <link rel="stylesheet" id="color" href="<?=$ref_rel;?>assets/css/default.css"> -->
    <link rel="stylesheet" id="color" href="<?=$ref_rel;?>assets/css/colors/pink.css">
    <!-- <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/search-form.css"> -->
    <!-- Variables Clever -->
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
    <script>

      <?php echo 'var global_token = "'.$token.'";'; ?>

    </script>    
    <?php if ($_REQUEST["view"] != "propiedades"):?>    
    <title>Trece inmobiliaria</title>
    <meta name="description" content="Somos la agencia inmobiliaria número uno en la zona conurbada Veracruz - Boca del Río. Contáctanos y asesórate con los mejores. Venta y renta de casas, departamentos, terrenos y oficinas.">
    <meta name="keywords" content="casas en venta en veracruz, inmobiliaria veracruz, inmobiliarias en veracruz, casas venta, casas renta, casas en boca del río, casas en riviera veracruzana">
    <meta property="og:title" content="Trece Inmobiliaria"/>
    <meta property="og:description" content="Somos la agencia inmobiliaria número uno en la zona conurbada Veracruz - Boca del Río. Contáctanos y asesórate con los mejores. Venta y renta de casas, departamentos, terrenos y oficinas."/>
    <meta property="og:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI];?>"/>
    <meta property="og:site_name" content="Trece Inmobiliaria"/>
    <?php endif; ?>
    <?php
        $domain_to_track = 'treceinmobiliaria.com';
        $owa_site_id = '';
        $matomo_site_id = '18';
        include "../../functions/clever-analytics-tags.php";
    ?>
</head>
<body>
     <!-- Wrapper -->
    <div id="wrapper">
        <!-- START SECTION HEADINGS -->
        <?php
                    require_once ("header.php");
                    if ($_REQUEST["view"] == "")
                        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
                    else if (file_exists("modules/".$_REQUEST["view"].".php")) 
                        include_once "modules/".$_REQUEST["view"].".php";
                    else
                        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';

                    if (file_exists("modules/".$_REQUEST["view"].".js"))
                        echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';

                    require_once ("footer.php");
                ?>
    </div>
    <!-- Wrapper / End -->
</body>

</html>


