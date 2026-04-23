<?php
    require '../../functions/apicalls.php';
	require "../../functions/apiserver.php";
    $token = 'a05fc849b12ef8752a23323a59c09516dd3';

    $SECCIONES = get_secciones($token);
    $POPUP = get_popup($token);

    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];

    $context_post = stream_context_create($opts_post);

    $ref_rel = "./";
    if ($_REQUEST["view"] == "categoria" || $_REQUEST["view"] == "producto") {
        $ref_rel = "../";
    }
?>

<!DOCTYPE html>
<html class="no-js" lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <title>Mobarak y Compañía</title>
        <meta name="robots" content="noindex, follow" />
        <meta name="description" content="" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />
        <!-- Favicon -->
        <link
            rel="shortcut icon"
            type="image/x-icon"
            href="<?php echo $ref_rel;?>assets/images/favicon.png"
        />

        <!-- CSS
	============================================ -->

        <!-- Icon Font CSS -->
        <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/plugins/all.min.css" />
        <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/plugins/flaticon.css" />

        <!-- Plugins CSS -->
        <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/plugins/bootstrap.min.css" />
        <link
            rel="stylesheet"
            href="<?php echo $ref_rel;?>assets/css/plugins/swiper-bundle.min.css"
        />
        <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/plugins/aos.css" />
        <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/plugins/magnific-popup.css" />

        <!-- Main Style CSS -->
        <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/style.css" />
        <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/mbk.css" />
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
        <script>
	        <?php echo 'var global_token = "'.$token.'";'; ?>
            <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
        </script>

        <script src="<?php echo $global_sitio_server;?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server;?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>

        <?php 
            $domain_to_track = 'mobarak.com.mx'; 
            $owa_site_id = '467e12a928c4d74c773259119a779742'; 
            $matomo_site_id = '5'; 
            include "../../functions/clever-analytics-tags.php"; 
        ?>

        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-G8QMQ41ND9"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-G8QMQ41ND9');
        </script>
    </head>

    <body>
        <div class="main-wrapper">
            <?php
                require_once ("header.php");
                if ($_REQUEST["view"] == "")
                    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
                else if (file_exists("modules/".$_REQUEST["view"].".php"))
                    include_once "modules/".$_REQUEST["view"].".php";
                else
                    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
                require_once ("footer.php");
            ?>
        </div>

        <!-- JS
    ============================================ -->
        <script src="<?php echo $ref_rel;?>assets/js/vendor/jquery-1.12.4.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/modernizr-3.11.2.min.js"></script>

        <!-- Bootstrap JS -->
        <script src="<?php echo $ref_rel;?>assets/js/plugins/popper.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins/bootstrap.min.js"></script>

        <!-- Plugins JS -->
        <script src="<?php echo $ref_rel;?>assets/js/plugins/swiper-bundle.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins/aos.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins/waypoints.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins/back-to-top.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins/jquery.counterup.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins/appear.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins/jquery.magnific-popup.min.js"></script>

        <!-- Main JS -->
        <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>

    <?php
		require "popup.php";
    ?>
    </body>
</html>
