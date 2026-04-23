<?php

// error_reporting(E_ALL);
// ini_set("display_errors",1);

require "../../functions/apicalls.php";
$token = '9617cd395653f9263eee0587877bd53d';


insert_visita($token);
$CATEGORIAS = get_categorias_ecommerce($token);
$SECCIONES = get_secciones($token);

$PRINCIPAL_PRODUCTO = $SECCIONES["PRINCIPAL"]["producto"];
for ($i=0; $i < count($PRINCIPAL_PRODUCTO); $i++) { 
   $PRINCIPAL_PRODUCTO_DICT[$i] = get_ecommerce_producto($token, $PRINCIPAL_PRODUCTO[$i]);
}

$INSTAGRAM = get_instagram($token);
$CATEGORIAS = get_categorias_ecommerce($token);
$PRECIO_MAX_MIN = get_precio_max_min_ecommerce($token);
// var_dump($INSTAGRAM);

if ($_REQUEST["view"] == "producto") {
   $id = $_REQUEST["id"];
   $ECOMMERCE_PRODUCTO = get_ecommerce_producto($token, $id, 1);
   $CATEGORIAS = get_categorias_ecommerce($token);
   // var_dump($ECOMMERCE_PRODUCTO);
}


$dos_niveles = array("producto");
   $ref_rel = "./";
   if (in_array($_REQUEST["view"], $dos_niveles)) {
      $ref_rel = "../";
}

?>


<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Plegacity</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="icon" href="<?php echo $ref_rel; ?>assets/img/favicon.ico">

    <!--=============================================
    =            CSS  files       =
    =============================================-->

    <!-- Vendor CSS -->
    <link href="<?php echo $ref_rel; ?>assets/css/vendors.css" rel="stylesheet">
    <!-- Main CSS -->
    <link href="<?php echo $ref_rel; ?>assets/css/style.css" rel="stylesheet">
    <link href="<?php echo $ref_rel; ?>assets/css/plegacity.css" rel="stylesheet">


    <!-- Revolution Slider CSS -->
    <link href="<?php echo $ref_rel; ?>assets/revolution/css/settings.css" rel="stylesheet">
    <link href="<?php echo $ref_rel; ?>assets/revolution/css/navigation.css" rel="stylesheet">
    <link href="<?php echo $ref_rel; ?>assets/revolution/custom-setting.css" rel="stylesheet">
    <script><?php echo 'var global_token="'.$token.'";';?></script>

    <!-- hice inclusiones con cdn para las pruebas ya que global_sitio_server me arrojaba errores-->
    
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 

    <!-- angular -->
    <script src="https://demo.clevercloudapp.com/sitio/functions/angular.min.js"></script> 
    <script src="https://demo.clevercloudapp.com/sitio/functions/angular-app.js"></script>
    <script src="<?php echo $ref_rel; ?>common/apiserver.js"></script>
    <script src="<?php echo $ref_rel; ?>assets/js/jquery-1.12.4.min.js"></script>

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4BK0D0RD70"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-4BK0D0RD70');
    </script>

    <!-- Facebook Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '488498805684213');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=488498805684213&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Facebook Pixel Code -->

    <?php include "../../functions/clever-analytics-tags.php"; ?>

</head>

<body ng-app="angular-app" id="vue-content">

    <?php include "header.php" ?>


    <?php
        if ($_REQUEST["view"] == "") {
            echo '<script type="text/javascript" src="modules/inicio.js"></script>';
        }
        else if (file_exists("modules/".$_REQUEST["view"].".js")){
            echo '<script type="text/javascript" src="modules/'.$_REQUEST["view"].'.js"></script>';
        } else {
           echo '<script type="text/javascript" src="modules/inicio.js"></script>';
        }
    ?>  

    <?php
        if ($_REQUEST["view"] == "") {
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        }
        else if (file_exists("modules/".$_REQUEST["view"].".php")){
            require "modules/".$_REQUEST["view"].".php";
        } else {
           echo '<script type="text/javascript">window.location.replace("./inicio");</script>';    
        }
    ?>

    <?php include "footer.php" ?>

    <?php include "offcanvas.php" ?>




    <!--=============================================
    =            JS files        =
    =============================================-->

    <!-- Vendor JS -->
    <script src="<?php echo $ref_rel; ?>assets/js/vendors.js"></script>

    <!-- Active JS -->
    <script src="<?php echo $ref_rel; ?>assets/js/active.js"></script>

    <!--=====  End of JS files ======-->


    <!-- Revolution Slider JS -->
    <script src="<?php echo $ref_rel; ?>assets/revolution/js/jquery.themepunch.revolution.min.js"></script>
    <script src="<?php echo $ref_rel; ?>assets/revolution/js/jquery.themepunch.tools.min.js"></script>
    <script src="<?php echo $ref_rel; ?>assets/revolution/revolution-active.js"></script>

    <!-- SLIDER REVOLUTION 5.0 EXTENSIONS  (Load Extensions only on Local File Systems !  The following part can be removed on Server for On Demand Loading) -->
    <script type="text/javascript" src="<?php echo $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
    <script type="text/javascript" src="<?php echo $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
    <script type="text/javascript" src="<?php echo $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.actions.min.js"></script>
    <script type="text/javascript" src="<?php echo $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
    <script type="text/javascript" src="<?php echo $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.navigation.min.js"></script>
    <script type="text/javascript" src="<?php echo $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.parallax.min.js"></script>

</body>

</html>