<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    require_once "includes/config.php";
    require_once CALER_INCLUDES . "/session-manager.php";
    $token = 'b17a9d1cc6e9e68c9b34f3394c1d0af9f9f';
    $sesion = '053b8437979ffbe6d916a60496e0f34d';

    $userData = CalerSessionManager::getUserSession();
    echo "<script>console.log('Datos de usuario desde index:', " . json_encode($userData) . ");</script>";

    if (isset($_GET['logout'])) {
        CalerSessionManager::logout();
        header("Location: ./index");
        exit;
    }
    
    $SECCIONES = get_secciones($token);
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
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">

        <!-- ================== LINKS AGREGADOS DEL TEMA ==================-->
        <!-- ========== Favicon Icon ========== -->
        
        <!-- ========== Start Stylesheet ========== -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animate.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/aos.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/icofont.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/slick.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/swiper-bundle.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css?version=<?php echo VERSION ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/caler.css?version=<?php echo VERSION ?>">
        <!-- ================== END LINKS AGREGADOS ================== -->
        
        <meta name="CleverCloud" content="">
        <meta name="description" content="">
        <meta name="keywords" content="">
        
        <!-- Title -->
        <title>CALER</title>
        <link rel="icon" type="image/x-icon" href="assets/img/Calerfavicon.ico">
        <!-- Iconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Variables Clever -->
        <!-- <script src="<?php echo $ref_rel;?>assets/js/day.min.js"></script> -->
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script><?php echo 'let global_token = "'.$token.'";'; ?></script>
        <script><?php echo 'let global_sesion = "'.$sesion.'";'; ?></script>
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
    </head>
    <body>
        <!-- WhatsApp pendiente de información para reemplazar
        <a href="https://wa.me/525651264714?text=Hola%2C%20estoy%20interesado%20en%20m%C3%A1s%20informaci%C3%B3n%20sobre%20sus%20servicios."
            class="whatsapp-float"
            target="_blank"
            aria-label="Chatea con nosotros por WhatsApp">
            <img src="./assets/img/logowsp.png" alt="WhatsApp">
        </a>
        -->
        <?php
            if ($_REQUEST["view"] == "login") {
                include_once "modules/login.php";
            } 
            else if ($_REQUEST["view"] == "registro") {
                include_once "modules/registro.php";
            }
            else if ($_REQUEST["view"] == "recuperar") {  
                include_once "modules/recuperar.php";
            }
            else {
                require_once ( "header.php" );
                if ($_REQUEST["view"] == "")
                    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
                else if (file_exists("modules/".$_REQUEST["view"].".php"))
                    include_once "modules/".$_REQUEST["view"].".php";
                else
                    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
                if (file_exists("modules/".$_REQUEST["view"].".js"))
                        echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
                        echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js?version='.VERSION.'"></script>';
                require_once ("footer.php");
            }
        ?>
        <!-- ================== EXTERNAL SCRIPTS ================= -->
        <script src="<?php echo $ref_rel;?>assets/js/vendor/modernizr-3.5.0.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/jquery-3.6.0.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/popper.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/bootstrap.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/isotope.pkgd.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/slick.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.meanmenu.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/ajax-form.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/wow.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.scrollUp.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/imagesloaded.pkgd.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.magnific-popup.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/waypoints.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.counterup.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/swiper-bundle.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>
        <!-- ================== END EXTERNAL SCRIPTS ================= -->
    </body>
</html>