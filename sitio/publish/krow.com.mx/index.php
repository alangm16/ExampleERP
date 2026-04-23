<?php 
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = 'd40a2db59881a0debbbbfff3eee8b1c67b0';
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
        <!--<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css"> -->
       
        <!-- Toastr -->
        <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet" />
        <!-- LINK INCLUIDOS EN EL TEMA -->
        <link href="<?=$ref_rel;?>assets/css/bootstrap.css" rel="stylesheet">
        <link href="<?=$ref_rel;?>assets/plugins/revolution/css/settings.css" rel="stylesheet" type="text/css"><!-- REVOLUTION SETTINGS STYLES -->
        <link href="<?=$ref_rel;?>assets/plugins/revolution/css/layers.css" rel="stylesheet" type="text/css"><!-- REVOLUTION LAYERS STYLES -->
        <link href="<?=$ref_rel;?>assets/plugins/revolution/css/navigation.css" rel="stylesheet" type="text/css"><!-- REVOLUTION NAVIGATION STYLES -->

        <link href="<?=$ref_rel;?>assets/css/style.css"<?=$ref_rel;?>assets/" rel="stylesheet">
        <link href="<?=$ref_rel;?>assets/css/responsive.css" rel="stylesheet">

        <link rel="shortcut icon" href="<?=$ref_rel;?>assets/images/favicon.png" type="image/x-icon">
        <link rel="icon" href="<?=$ref_rel;?>assets/images/favicon.png" type="image/x-icon">

        <!--   FIN DE LINK DEL TEMA -->

        <!-- Responsive -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

        
		<meta name="CleverCloud" content="Krow">
        <meta name="description" content="Krow | Espacios colaborativos diseñados para impulsar la creatividad y la productividad.">
        <meta name="keywords" content="coworking, oficinas compartidas, espacios colaborativos, comunidad de trabajo, flexibilidad laboral, espacios creativos, networking, oficinas para emprendedores, ambiente profesional, coworking Querétaro, oficinas flexibles, productividad, freelancers, espacios de trabajo, coworking para startups">
        
        <!-- Title -->
        <title>Krow</title>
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
            $domain_to_track = ''; 
            $owa_site_id = ''; 
            $matomo_site_id = '22'; 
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
        

        <!---------------------WHATSAPP ------------------------------->
        <style>
    .whatsapp-fixed {
    position: fixed;
    bottom: 90px;
    right: 27px;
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
    background: #f7dc67;;
      /*background: rgb(34, 206, 90);*/
} 
</style>    
    <div class="whatsapp-fixed">
      <a class="whatsapp-fixed-a" href="https://wa.me/524425868538" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
    </div> 
        <!-- Jquery Slim JS -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/popper.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/bootstrap.min.js"></script>

<!--Revolution Slider-->
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/jquery.themepunch.revolution.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/jquery.themepunch.tools.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/extensions/revolution.extension.actions.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/extensions/revolution.extension.carousel.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/extensions/revolution.extension.migration.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/extensions/revolution.extension.navigation.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/extensions/revolution.extension.parallax.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/plugins/revolution/js/extensions/revolution.extension.video.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/main-slider-script.js"></script>

        <script src="<?php echo $ref_rel;?>assets/js/jquery.scrollTo.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/appear.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/isotope.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.fancybox.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/owl.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/wow.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery-ui.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/paroller.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/script.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/current.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/explotion.js"></script>
        <!-- Toastr -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    </body>
</html>