<?php 

    require "../../../../version.php";
    require '../../../functions/apicalls.php';
    require "../../../functions/apiserver.php";
    $token = '25ef915be13206015302354bf61604fbe2b';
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
<html lang="en" data-theme="dark">
    <!-- dark para activar el tema oscuro del template -->
    <head>
        <!-- Start Google Tag -->
        <?php if ($_SERVER['HTTP_HOST'] === 'kyoudaiarquitectos.com') : ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=AW-16741963746"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'AW-16741963746');
        </script>
        <?php endif; ?>
        <!-- End Google Tag -->

        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
        
        <!-- LINKS AGREGADOS DEL TEMA-->

        <!-- Favicon img -->
        <link rel="shortcut icon" href="<?=$ref_rel;?>assets/images/favicon.png" type="image/x-icon">
        <link rel="icon" href="<?=$ref_rel;?>assets/images/favicon.png" type="image/x-icon">
        <!-- Bootstarp min css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
        <!-- Mean menu css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/meanmenu.css">
        <!-- All min css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/all.min.css">
        <!-- Swiper bundle min css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/swiper-bundle.min.css">
        <!-- Magnigic popup css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.css">
        <!-- Animate css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animate.css">
        <!-- Splitting css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/splitting.css">
        <!-- Nice select css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/nice-select.css">
        <!-- Style css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">
        
        <!--FIN DE LOS LINKS AGREGADOS -->
        
        <meta name="CleverCloud" content="">
        <meta name="description" content="">
        <meta name="keywords" content="">
        
        <!-- Title -->
        <title>Palenque 272</title>
        <link rel="shortcut icon" href="" type="image/x-icon">
        
        <!-- Iconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <!-- Variables Clever -->
        <!-- <script src="<?php echo $ref_rel;?>assets/js/day.min.js"></script> -->
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script><?php echo 'let global_token = "'.$token.'";'; ?></script>

        <script async src="https://www.googletagmanager.com/gtag/js?id=AW-16741963746"></script> 
        <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'AW-16741963746'); </script>
        <script> gtag('event', 'conversion', {'send_to': 'AW-16741963746/D9esCLeSl-QZEOKvmK8-'}); </script>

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
        <?php
            require_once ( "header.php" );

            if ($_REQUEST["view"] == ""){
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';}
            else if (file_exists("modules/".$_REQUEST["view"].".php")){
                include_once "modules/".$_REQUEST["view"].".php";}
            else{
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';}
            if (file_exists("modules/".$_REQUEST["view"].".js")){
                echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
                echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';}
 
            require_once ( "footer.php" );
        ?>

        <!---------------------WHATSAPP ------------------------------->
        <style>
            .whatsapp-fixed {
                position: fixed;
                bottom: 90px;
                right: 20px;
                z-index: 999;
                opacity: 1;
                visibility: visible;
            }

            .whatsapp-fixed-a{
                display: block;
                height: 60px;
                width: 60px;
                line-height: 60px;
                text-align: center;
                border-radius: 30px;
                -webkit-box-shadow: 0 0 15px 6px rgba(0,0,0,0.1);
                -moz-box-shadow: 0 0 15px 6px rgba(0,0,0,0.1);
                box-shadow: 0 0 15px 6px rgba(0,0,0,0.1);
                -webkit-transition: all 0.3s ease-in-out;
                transition: all 0.3s ease-in-out;
                font-size: 46px;
                color: #ffffff;
                background: #bb9a65;;
                /*background: rgb(34, 206, 90);*/
            } 
        </style>   

        <div class="whatsapp-fixed">
            <a class="whatsapp-fixed-a" href="https://wa.me/5545207114" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
        </div> 
        
        <!-- EXTERNAL SCRIPTS
        ============================================= -->   
        
        <!-- Jquery 3.7.0 Min Js -->
        <script data-cfasync="false" src="<?php echo $ref_rel;?>assets/js/cloudflare-static/email-decode.min.js"></script><script src="assets/js/jquery-3.7.1.min.js"></script>
        <!-- Bootstrap min Js -->
        <script src="<?php echo $ref_rel;?>assets/js/bootstrap.min.js"></script>
        <!-- Mean menu Js -->
        <script src="<?php echo $ref_rel;?>assets/js/meanmenu.js"></script>
        <!-- Swiper bundle min Js -->
        <script src="<?php echo $ref_rel;?>assets/js/swiper-bundle.min.js"></script>
        <!-- Counterup min Js -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.counterup.min.js"></script>
        <!-- Wow min Js -->
        <script src="<?php echo $ref_rel;?>assets/js/wow.min.js"></script>
        <!-- Magnific popup min Js -->
        <script src="<?php echo $ref_rel;?>assets/js/magnific-popup.min.js"></script>
        <!-- Nice select min Js -->
        <script src="<?php echo $ref_rel;?>assets/js/nice-select.min.js"></script>
        <!-- Isotope pkgd min Js -->
        <script src="<?php echo $ref_rel;?>assets/js/isotope.pkgd.min.js"></script>
        <!-- Parallax Js -->
        <script src="<?php echo $ref_rel;?>assets/js/parallax.js"></script>
        <!-- Splitting Js -->
        <script src="<?php echo $ref_rel;?>assets/js/splitting.js"></script>
        <!-- Waypoints Js -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.waypoints.js"></script>
        <!-- Gsap -->
        <script src="<?php echo $ref_rel;?>assets/js/gsap/gsap.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/gsap/ScrollTrigger.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/gsap/ScrollSmoother.min.js"></script>
        <!-- Script Js -->
        <script src="<?php echo $ref_rel;?>assets/js/script.js"></script>
    
    </body>
</html>