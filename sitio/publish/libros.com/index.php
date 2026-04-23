<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = '950950e465b432a1f2af915051f65262cef';
    $sesion = '053b8437979ffbe6d916a60496e0f34d';
    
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
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
        <!--
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/bootstrap/css/bootstrap.min.css">
        
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animate.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/aos.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/icofont.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/slick.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/swiper-bundle.min.css">
        -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css?version=<?php echo VERSION ?>">
        
        <meta name="CleverCloud" content="">
        <meta name="description" content="Libros Que Te Llegan - Suscripción mensual de libros físicos seleccionados con criterio. Sin apps, sin reuniones, solo lectura.">
        <meta name="keywords" content="suscripción libros, libros mensuales, lectura, libros físicos">
        
        <title>Libros Que Te Llegan - Suscripción de libros</title>
        <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script><?php echo 'let global_token = "'.$token.'";'; ?></script>
        <script><?php echo 'let global_sesion = "'.$sesion.'";'; ?></script>
        <script><?php echo 'let global_sitio_server = "'.$global_sitio_server.'";'; ?></script>
        <script><?php echo 'let VERSION = "'.VERSION.'";'; ?></script>
        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js" defer></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <?php
            $domain_to_track = '';
            $owa_site_id = '';
            $matomo_site_id = '';
            include "../../functions/clever-analytics-tags.php";
        ?>

        <!-- Meta Pixel Code -->
        <?php if ($_SERVER['HTTP_HOST'] === 'https://librosquetellegan.mx/') : ?>
            <script>
                !function(f,b,e,v,n,t,s)
                {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
                n.callMethod.apply(n,arguments):n.queue.push(arguments)};
                if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
                n.queue=[];t=b.createElement(e);t.async=!0;
                t.src=v;s=b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t,s)}(window, document,'script',
                'https://connect.facebook.net/en_US/fbevents.js');
                fbq('init', '803289122320549');
                fbq('track', 'PageView');
            </script>
            <noscript><img height="1" width="1" style="display:none"
                src="https://www.facebook.com/tr?id=803289122320549&ev=PageView&noscript=1"/>
            </noscript>
        <?php endif; ?>
        <!-- End Meta Pixel Code -->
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
            require_once ("footer.php");
            if (file_exists("modules/".$_REQUEST["view"].".js"))
            {
                echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
                echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js?version='.VERSION.'"></script>';
            }
        ?>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.min.js"></script>
        <!--
        <script src="https://cdnjs.cloudflare.com/ajax/libs/isotope/3.0.6/isotope.pkgd.min.js"></script>
        -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
        <!--
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-meanmenu/2.0.8/jquery.meanmenu.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.2.2/wow.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-scrollUp/2.4.1/jquery.scrollUp.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/imagesloaded/4.1.4/imagesloaded.pkgd.min.js"></script>
        -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/6.8.4/swiper-bundle.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/ajax-form.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>
    </body>
</html>