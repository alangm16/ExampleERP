<?php

// error_reporting(E_ALL);
// ini_set("display_errors",1);

require "../../functions/apicalls.php";
$token = 'febf223057560049f278c5666b4a01a4';


insert_visita($token);
$POPUP = get_popup($token);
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
   $ECOMMERCE_PRODUCTO = get_ecommerce_producto($token, $id);
   // var_dump($ECOMMERCE_PRODUCTO);
}


$dos_niveles = array("producto");
   $ref_rel = "./";
   if (in_array($_REQUEST["view"], $dos_niveles)) {
      $ref_rel = "../";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $ref_rel; ?>assets/images/favicon.png"/>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/animate.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/chosen.min.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/font-awesome.min.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/pe-icon-7-stroke.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/jquery.scrollbar.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/lightbox.min.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/magnific-popup.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/slick.min.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/fonts/flaticon.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/megamenu.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/dreaming-attribute.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/style.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/lillas.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $ref_rel; ?>assets/css/responsive.css"/>
    <script src="https://demo.clevercloudapp.com/sitio/functions/angular.min.js"></script>
    <script src="https://demo.clevercloudapp.com/sitio/functions/angular-app.js"></script>
    <script src="<?php echo $ref_rel; ?>common/apiserver.js"></script>

    <title>Lillas Farvel - Tienda en Línea</title>
    <meta name="description" content="Tienda en línea de productos y servicios conscientes, que buscan acercarte a generar un autocuidado de nuestros principales pilares; mente, cuerpo y alma.">
    <meta name='author' content='Lillas Farvel'>
    <meta name="robots" content="index, follow"> 
    <meta name='copyright' content='Lillas Farvel'>
    <meta name='publisher' content='Lillas Farvel'>
    <meta name='language' content='ES'>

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
    fbq('init', '411566336868300');
    fbq('track', 'PageView');
    </script>

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-J0TZSBYG61"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-J0TZSBYG61');
    </script>
    
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=411566336868300&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Facebook Pixel Code -->
    <?php include "../../functions/clever-analytics-tags.php"; ?>
</head>

<body ng-app="angular-app">

    <script type="text/javascript">var ref_rel = '<?php echo $ref_rel; ?>';</script>

    <div class="preloader"><span>Cargando...</span></div>

    <?php
        require "header.php";
    ?>


    <?php
        if ($_REQUEST["view"] == "") {
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        }
        else if (file_exists("modules/".$_REQUEST["view"].".php")){
            include "modules/".$_REQUEST["view"].".php";
        } else {
           echo '<script type="text/javascript">window.location.replace("./inicio");</script>';    
        }

    ?>


    <?php
        require "footer.php";
    ?>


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


<!-- <a href="#" class="backtotop active">
    <i class="fa fa-angle-up"></i>
</a> -->
<div class="whatsapp-fixed">
  <a class="whatsapp-fixed-a" href="https://wa.me/525568663672" target="_blank"><i class="fa fa-whatsapp"></i> </a>
</div>

<script type="text/javascript" src="<?php echo $ref_rel; ?>carrito.js"></script>
<script type="text/javascript" src="<?php echo $ref_rel; ?>contacto.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/jquery-1.12.4.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/bootstrap.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/chosen.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/countdown.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/jquery.scrollbar.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/lightbox.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/magnific-popup.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/slick.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/jquery.zoom.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/threesixty.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/jquery-ui.min.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/mobilemenu.js"></script>
<script src="<?php echo $ref_rel; ?>assets/js/functions.js"></script>

<script type="text/javascript">
    $( document ).ready(function() {
        $(".preloader").hide();
    });
</script>

</body>

</html>