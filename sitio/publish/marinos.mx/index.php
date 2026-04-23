<?php
    require '../../functions/apicalls.php';
	require "../../functions/apiserver.php";
    $token = '03322a85cea45aaadde8f052f8171ab6df3';

    $SECCIONES = get_secciones($token);


    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];

    $context_post = stream_context_create($opts_post);

    $ref_rel = "./";
    if ($_REQUEST["view"] == "producto") {
        $ref_rel = "../";
    }

?>
<!DOCTYPE html>
<html lang="en">
<script>
    var ref_rel = "<?php echo $ref_rel ?>"
</script>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">

    <title>Marinos.mx</title>

    <meta name="keywords" content="accesorios náuticos generadores motobombas refacciones toldos marinos recreación acuática visores banderas tapicería balsas inflables" />
    <meta name="description" content="Compra en línea artículos marinos como refacciones de barcos, generadores, artículos de limpieza y mas. Contáctanos para cualquier duda y empezemos a navegar juntos.">
    <meta name="author" content="Crown Clever Company">

    <meta property="og:type" content="article" />
    <meta property="og:title" content="Marinos MX" />
    <meta property="og:description" content="Compra en línea artículos marinos como refacciones de barcos, generadores, artículos de limpieza y mas. Contáctanos para cualquier duda y empezemos a navegar juntos." />
    <meta property="og:image" content="https://marinos.com.mx/assets/images/marinos.svg" />
    <meta property="og:url" content="<?php echo 'https://'.$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"]; ?>" />
    <meta property="og:site_name" content="Marinos MX" />



    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo $ref_rel;?>assets/images/icons/favicon.png">

    <!-- Vendor CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel;?>assets/vendor/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel;?>assets/vendor/animate/animate.min.css">

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/vendor/swiper/swiper-bundle.min.css">
    
    
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel;?>assets/vendor/magnific-popup/magnific-popup.min.css">
    

    <!-- Default CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel;?>assets/css/style.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel;?>assets/css/demo10.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel;?>assets/css/marinos.css">
    
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
    <script>
        <?php echo 'const global_token = "' . $token . '";'; ?>
        <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
        const bus = new Vue();
        var ref_rel = '<?=$ref_rel?>';
    </script>
    <?php 
        $domain_to_track = 'marinos.com.mx'; 
        $owa_site_id = '53af04808711ba6633f19d97434f9fc7'; 
        $matomo_site_id = '14'; 
        include "../../functions/clever-analytics-tags.php"; 
    ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-YB7PTMKRM2"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-YB7PTMKRM2');
    </script>
    
    </head>
    
    <body>
    <div id="whatsapp" class="whatsapp-fixed">
 		  <a class="whatsapp-fixed-a" href="https://wa.me/+5219982010290" target="_blank"><i class="fa fa-whatsapp"></i></a>
 	  </div>
    <script src="./modules/whatsapp.js"></script>

    <div class="main-wrapper">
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

    </body>
</html>    
