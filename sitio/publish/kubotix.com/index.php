<?php 
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = '35b4d9384fc0d7f959b07271bcf84b2ad4f';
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

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
        
        <!-- Bootstrap CSS --> 
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
        <!-- Animate CSS --> 
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animate.min.css">
        <!-- Meanmenu CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/meanmenu.min.css">
        <!-- Boxicons CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/boxicons.min.css">
        <!-- Flaticon CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/flaticon.css">
        <!-- Odometer CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/odometer.min.css">
        <!-- Slick Min CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/slick.min.css">
        <!-- Nice Select CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/nice-select.min.css">
        <!-- Carousel CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.carousel.min.css">
        <!-- Carousel Default CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.theme.default.min.css">
        <!-- Magnific Popup CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.min.css">
        <!-- Fancybox CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/fancybox.min.css">

        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/css2.css">
        <!-- Style CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">

        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/main.css">
        <!-- Dark Theme CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/dark-theme.css">
        <!-- Responsive CSS -->
		<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/responsive.css">
        <!-- Toastr -->
        <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet" />
        <!-- Fontawesome Icon CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/fonts/fontawesome/css/all.min.css">

        
		<meta name="CleverCloud" content="Kubotix">
        <meta name="description" content="Kubotix | El poder de la nube, data e inteligencia artificial en un ERP. Afianza tu negocio hacia el futuro.">
        <meta name="keywords" content="RP, Software en la nube, CRM, Sistemas empresariales, Nube empresarial, Aplicaciones empresariales, Automatización de procesos, Software, Plataforma para tu negocio">
        
        <!-- Title -->
        <title>Kubotix</title>
        <link rel="shortcut icon" href="<?php echo $global_public_repo . '/' . $SECCIONES["Header"]["favicon-kubotix"][0]; ?>" type="image/x-icon">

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
            $domain_to_track = 'kubotix.com'; 
            $owa_site_id = '91a553ec5e652ce0677807a713451f0c'; 
            $matomo_site_id = '13'; 
            include "../../functions/clever-analytics-tags.php"; 
        ?>
    </head>

    <body>

        <?php
            require_once ( "header.php" );

            if ($_REQUEST["view"] == "")
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            else if (file_exists("modules/".$_REQUEST["view"].".php"))
                include_once "modules/".$_REQUEST["view"].".php";
            else
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            if (file_exists("modules/".$_REQUEST["view"].".js"))
                    echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
                    echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';

            require_once ("footer.php");
        ?>
        
        <!-- Jquery Slim JS -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.min.js"></script>
        <!-- Bootstrap Bundle JS -->
        <script src="<?php echo $ref_rel;?>assets/js/bootstrap.bundle.min.js"></script>
        <!-- Meanmenu JS -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.meanmenu.js"></script>
        <!-- Owl Carousel JS -->
        <script src="<?php echo $ref_rel;?>assets/js/owl.carousel.min.js"></script>
        <!-- Jquery Appear JS -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.appear.js"></script>
        <!-- Odometer JS -->
        <script src="<?php echo $ref_rel;?>assets/js/odometer.min.js"></script>
        <!-- Slick Min JS -->
        <script src="<?php echo $ref_rel;?>assets/js/slick.min.js"></script>
        <!-- Nice Select JS -->
        <script src="<?php echo $ref_rel;?>assets/js/nice-select.min.js"></script>
        <!-- Magnific Popup JS -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.magnific-popup.min.js"></script>
        <!-- Fancybox JS -->
        <script src="<?php echo $ref_rel;?>assets/js/fancybox.min.js"></script>
        <!-- Ajaxchimp JS -->
		<script src="<?php echo $ref_rel;?>assets/js/jquery.ajaxchimp.min.js"></script>
		<!-- Form Validator JS -->
		<script src="<?php echo $ref_rel;?>assets/js/form-validator.min.js"></script>
		<!-- Contact JS -->
        <script src="<?php echo $ref_rel;?>assets/js/contact-form-script.js"></script>
        <!-- Wow JS -->
        <script src="<?php echo $ref_rel;?>assets/js/wow.min.js"></script>

        <!-- <div class="go-top"><i class="fal fa-angle-up"></i></div> -->
        <!-- End Go to Top -->
        
        <!-- Jquery JS -->
        <script src="<?=$ref_rel;?>assets/js/jquery.min.js"></script>
        <!-- Popper JS -->
        <script src="<?=$ref_rel;?>assets/js/popper.min.js"></script>
        <!-- Bootstrap JS -->
        <script src="<?=$ref_rel;?>assets/js/bootstrap.min.js"></script>
        <!-- Waypoint JS -->
        <script src="<?=$ref_rel;?>assets/js/jquery.waypoints.js"></script>
        <!-- Magnific Popup JS -->
        <script src="<?=$ref_rel;?>assets/js/jquery.magnific-popup.min.js"></script>
        <!-- CounterUp JS -->
        <script src="<?=$ref_rel;?>assets/js/jquery.counterup.min.js"></script>
        <!-- Meanmenu JS -->
        <script src="<?=$ref_rel;?>assets/js/jquery.meanmenu.min.js"></script>
        <!-- Owl-Carousel JS -->
        <script src="<?=$ref_rel;?>assets/js/owl.carousel.min.js"></script>
        <!-- Lazysizes -->
        <script src="<?=$ref_rel;?>assets/js/lazysizes.min.js"></script>
        <!-- Main script JS -->
        <script src="<?=$ref_rel;?>assets/js/script.js"></script>

        <script src="<?=$ref_rel;?>assets/js/owl.carousel.min.js"></script>
        <!-- Custom JS -->
        <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>
        <!-- <script src="<?php echo $ref_rel;?>assets/js/day.min.js"></script> -->
        <!-- Toastr -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    </body>
</html>