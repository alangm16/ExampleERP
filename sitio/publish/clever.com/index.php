<?php 
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = '';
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

        <!-- Meta Pixel Code -->
        <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '582046848810425');
        fbq('track', 'PageView');
        fbq('track', 'Lead');
        </script>
        <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id=582046848810425&ev=PageView&noscript=1"
        /></noscript>
        <!-- End Meta Pixel Code -->

        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
        

        <!-- FAVICON AND TOUCH ICONS -->
		<link rel="shortcut icon" href="<?=$ref_rel;?>assets/images/favicon.png" type="image/x-icon">
		<link rel="icon" href="<?=$ref_rel;?>assets/images/favicon.png" type="image/x-icon">
		<link rel="apple-touch-icon" sizes="152x152" href="<?=$ref_rel;?>assets/images/favicon152.png">
		<link rel="apple-touch-icon" sizes="120x120" href="<?=$ref_rel;?>assets/images/favicon120.png">
		<link rel="apple-touch-icon" sizes="76x76" href="<?=$ref_rel;?>assets/images/favicon75.png">
		<link rel="apple-touch-icon" href="<?=$ref_rel;?>assets/images/favicon75.png">
		<link rel="icon" href="<?=$ref_rel;?>assets/images/favicon75.png" type="image/x-icon">

		<!-- GOOGLE FONTS -->
		<link href="<?=$ref_rel;?>assets/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
		<link href="<?=$ref_rel;?>assets/css2-1?family=Plus+Jakarta+Sans:wght@500;600;700&amp;display=swap" rel="stylesheet">

		<!-- BOOTSTRAP CSS -->
		<link href="<?=$ref_rel;?>assets/css/bootstrap.min.css" rel="stylesheet">
				
		<!-- FONT ICONS -->
		<link href="<?=$ref_rel;?>assets/css/flaticon.css" rel="stylesheet">

		<!-- PLUGINS STYLESHEET -->
		<link href="<?=$ref_rel;?>assets/css/menu.css" rel="stylesheet">	
		<link id="effect" href="<?=$ref_rel;?>assets/css/dropdown-effects/fade-down.css" media="all" rel="stylesheet">
		<link href="<?=$ref_rel;?>assets/css/magnific-popup.css" rel="stylesheet">	
		<link href="<?=$ref_rel;?>assets/css/owl.carousel.min.css" rel="stylesheet">
		<link href="<?=$ref_rel;?>assets/css/owl.theme.default.min.css" rel="stylesheet">
		<link href="<?=$ref_rel;?>assets/css/lunar.css" rel="stylesheet">

		<!-- ON SCROLL ANIMATION -->
		<link href="<?=$ref_rel;?>assets/css/animate.css" rel="stylesheet">

        <link href="<?=$ref_rel;?>assets/css/clever.css" rel="stylesheet">

		<!-- TEMPLATE CSS -->
		<link href="<?=$ref_rel;?>assets/css/blue-theme.css" rel="stylesheet">

		<!-- Style Switcher CSS -->	
		<link href="<?=$ref_rel;?>assets/css/darkblue-theme.css" rel="alternate stylesheet" title="darkblue-theme">	
		<link href="<?=$ref_rel;?>assets/css/indigo-theme.css" rel="alternate stylesheet" title="indigo-theme">	
		<link href="<?=$ref_rel;?>assets/css/pink-theme.css" rel="alternate stylesheet" title="pink-theme">	
		<link href="<?=$ref_rel;?>assets/css/purple-theme.css" rel="alternate stylesheet" title="purple-theme">
		<link href="<?=$ref_rel;?>assets/css/skyblue-theme.css" rel="alternate stylesheet" title="skyblue-theme">
		<link href="<?=$ref_rel;?>assets/css/violet-theme.css" rel="alternate stylesheet" title="violet-theme">
		
		<!-- RESPONSIVE CSS -->
		<link href="<?=$ref_rel;?>assets/css/responsive.css" rel="stylesheet">


        <!--FIN DE LOS LINKS AGREGADOS -->
        
		<meta name="CleverCloud" content="CleverCloud">
        <meta name="description" content="Clever Cloud | Ten un equipo de programadores que desarrolle todas las ideas de software que tienes para tu negocio.">
        <meta name="keywords" content="Desarrollo Software, Equipo de programadores, Sistemas ERP/ CRM, Páginas Web, E-commerce, Sistemas de Inteligencia Artificial, Sistemas en la Nube, Desarrollo de Apps Móviles, Consultoría en TI, Capacitación del Área de TI y Directores, Transformación Digital, Proyectos de Software, Software a la medida, desarrollo de aplicaciones moviles, programador de software, empresas de desarrollo de software">
        
        <!-- Title -->
        <title>Clever cloud</title>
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
            $domain_to_track = 'desarrollo-de-software.clevercloud.mx'; 
            $owa_site_id = ''; 
            $matomo_site_id = '16'; 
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
		<script src="<?php echo $ref_rel;?>assets/js/jquery-3.7.1.min.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/bootstrap.min.js"></script>	
		<script src="<?php echo $ref_rel;?>assets/js/modernizr.custom.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/jquery.easing.min.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/jquery.appear.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/menu.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/owl.carousel.min.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/imagesloaded.pkgd.min.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/isotope.pkgd.min.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/jquery.magnific-popup.min.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/request-form.js"></script>	
		<script src="<?php echo $ref_rel;?>assets/js/jquery.validate.min.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/jquery.ajaxchimp.min.js"></script>	
		<script src="<?php echo $ref_rel;?>assets/js/popper.min.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/lunar.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/wow.js"></script>
		<script src="<?php echo $ref_rel;?>assets/js/cookies-message.js"></script>
		
		<!-- Custom Script -->		
		<script src="<?php echo $ref_rel;?>assets/js/custom.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/changer.js"></script>
		<script defer="" src="<?php echo $ref_rel;?>assets/js/styleswitch.js"></script>	




    </body>
</html>