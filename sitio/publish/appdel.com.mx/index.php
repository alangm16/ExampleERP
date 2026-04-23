<?php 
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = '7131431737da0a0be460586af2f23cc3cb9';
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
        
        <!-- LINKS AGREGADOS DEL TEMA-->
            <!-- Favicon img -->
            <link rel="shortcut icon" href="<?=$ref_rel;?>assets/images/favicon.png">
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
            <!-- Nice select css -->
            <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/nice-select.css">
            <!-- Style css -->
            <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">
        <!--FIN DE LOS LINKS AGREGADOS -->
        
        <meta name="CleverCloud" content="">
        <meta name="description" content="">
        <meta name="keywords" content="">
        
        <!-- Title -->
        <title></title>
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

        <!-- EXTERNAL SCRIPTS
        ============================================= -->   
            <!-- Jquery 3.7.0 Min Js -->
            <script src="<?php echo $ref_rel;?>assets/js/jquery-3.7.1.min.js"></script>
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
            <!-- Waypoints Js -->
            <script src="<?php echo $ref_rel;?>assets/js/jquery.waypoints.js"></script>
            <!-- Waypoints Js -->
            <script src="<?php echo $ref_rel;?>assets/js/contact.form.js"></script>
            <!-- Script Js -->
            <script src="<?php echo $ref_rel;?>assets/js/script.js"></script>


    </body>
</html>