<?php
require "../../../version.php";
require '../../functions/apicalls.php';
require "../../functions/apiserver.php";
$token = 'b632a7c2ae4c74bd1cb4e9e145dd13d5';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$SECCIONES = get_secciones($token);

$opts_post = [
    "http" => [
        "method" => "GET",
        "header" =>
        "token: " . $token . " \r\n"
    ]
];

$context_post = stream_context_create($opts_post);

$ref_rel = "./";
if ($_REQUEST["view"] == "producto") {
    $ref_rel = "../";
}
?>

<!DOCTYPE html>
<html lang="es" class="scheme_original">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="format-detection" content="telephone=no">

    <title>Vista al Bosque</title>

    <?php
    if ($_REQUEST["view"] == "reservaciones") {
        echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" integrity="sha512-mSYUmp1HYZDFaVKK//63EcZq4iFWFjxSL+Z3T/aCt4IO9Cejm03q3NKKYN6pFQzY0SBOr8h+eCIAZHPXcpZaNw==" crossorigin="anonymous" referrerpolicy="no-referrer" />';
    }
    ?>

    <script src="<?php echo $ref_rel; ?>assets/js/qrcode.min.js"></script>

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/css.css?family=Lato:100,100i,300,300i,400,400i,700,700i" type="text/css" media="all">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/js/vendor/revslider/css/settings.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/rev-slider.min.css" type="text/css" media="all">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/woocommerce/woocommerce-layout.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/woocommerce/woocommerce-smallscreen.css" type="text/css" media="only screen and (max-width: 768px)">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/woocommerce/woocommerce.css" type="text/css" media="all">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/fontello/css/fontello.css" type="text/css" media="all">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/style.min.css?version=<?php echo VERSION ?>" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/core.animation.min.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/shortcodes.min.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/plugin.woocommerce.min.css" type="text/css" media="all">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/skin.min.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/responsive.min.css" type="text/css" media="all">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/core.messages.min.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/js/vendor/magnific/magnific-popup.min.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/core.portfolio.min.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/js/vendor/swiper/swiper.min.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/toastr.css?version=<?php echo VERSION ?>" />
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/golfhub.css?version=<?php echo VERSION ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Afacad+Flux:wght@100..1000&display=swap" rel="stylesheet">
   

<!--Boton de Whatsapp -->

    <!-- <div class="fixed-whatsapp">
        <a class="icon-fixed" href="<?php echo json_decode($SECCIONES["INICIO"]["Boton-Whatsapp"][0], true)["link"]; ?>
" target="_blank" rel="noopener noreferrer">                  
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-whatsapp" width="43" height="43" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" />
                <path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" />
            </svg>
         <i class='bx bxl-whatsapp'></i>
        </a>
    </div> -->
<!--Fin de boton de Whatsapp -->

    <link rel="icon" size="16x16" href="<?php echo $ref_rel; ?>assets/images/Favicon(1).png" >
    <script>
        <?php echo 'const global_token = "' . $token . '";'; ?>
        <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
    </script>

    <?php 
        $domain_to_track = 'vistaalbosque.com'; 
        $owa_site_id = 'eb2d4a411b7cb56168b977a28bd8ed47'; 
        $matomo_site_id = '12'; 
        include "../../functions/clever-analytics-tags.php"; 
    ?>

</head>


<!-- Las clases del body varian segun la landing page -->

<?php
if ($_REQUEST["view"] == "") {
    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
} else if (file_exists("modules/" . $_REQUEST["view"] . ".php")) {
    require "modules/" . $_REQUEST["view"] . ".php";
} else {
    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
}
?>

<script src="<?php echo $ref_rel; ?>assets/js/qrcode.min.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>

<script src="<?php echo $ref_rel; ?>assets/js/header.js"></script>

<?php
if ($_REQUEST["view"] == "") {
    echo '<script type="text/javascript" src="modules/inicio.js?version='.VERSION.'"></script>';
} else if (file_exists("modules/" . $_REQUEST["view"] . ".js")) {
    echo '<script type="text/javascript" src="modules/' . $_REQUEST["view"] . '.js?version='.VERSION.'"></script>';
} else {
    echo '<script type="text/javascript" src="modules/inicio.js"></script>';
}
?>
<script>
    if (document.querySelector("body").classList.contains("scheme_dark")) {
        document.getElementById("logo_golfhub_main").src = "<?php echo $ref_rel;?>assets/images/golfhub-blanco-logo.png";
        document.getElementById("logo_golfhub_fx").src = "<?php echo $ref_rel;?>assets/images/golfhub-blanco-logo.png";
        document.getElementById("logo_golfhub_mob").src = "<?php echo $ref_rel;?>assets/images/golfhub-blanco-logo.png";
    } else {
        document.getElementById("logo_golfhub_main").src = "<?php echo $ref_rel;?>assets/images/golfhub-negro.png";
        document.getElementById("logo_golfhub_fx").src = "<?php echo $ref_rel;?>assets/images/golfhub-negro.png";
        document.getElementById("logo_golfhub_mob").src = "<?php echo $ref_rel;?>assets/images/golfhub-negro.png";
    }
</script>
</body>

</html>