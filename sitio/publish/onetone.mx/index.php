<?php

// error_reporting(E_ALL);
// ini_set("display_errors",1);
require '../../functions/apicalls.php';
require "../../functions/apiserver.php";    
$token = 'e2bf1ec26fd48fca797d110f7a6665ed';

$SECCIONES = get_secciones($token);

$PRINCIPAL_PRODUCTO = $SECCIONES["PRINCIPAL"]["producto"];
for ($i=0; $i < count($PRINCIPAL_PRODUCTO); $i++) { 
   $PRINCIPAL_PRODUCTO_DICT[$i] = get_ecommerce_producto($token, $PRINCIPAL_PRODUCTO[$i]);
}

$INSTAGRAM = get_instagram($token);
$CATEGORIAS = get_categorias_ecommerce($token);
$PRECIO_MAX_MIN = get_precio_max_min_ecommerce($token);

if ($_REQUEST["view"] == "producto") {
   $id = $_REQUEST["id"];
   $ECOMMERCE_PRODUCTO = get_ecommerce_producto($token, $id);
    //var_dump($ECOMMERCE_PRODUCTO);
}

$dos_niveles = array("producto");
$ref_rel = "./";
if (in_array($_REQUEST["view"], $dos_niveles)) {
    $ref_rel = "../";
}
//var_dump($PRINCIPAL_PRODUCTO_DICT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ONETONE</title>
     <!-- favicon -->
     <link rel="icon" href="favicon.png" sizes="20x20" type="image/png">
    <!-- animate -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/animate.css">
    <!-- bootstrap -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/bootstrap.min.css">
    <!-- magnific popup -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/magnific-popup.css">
    <!-- owl carousel -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/owl.carousel.min.css">
    <!-- fontawesome -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/font-awesome.min.css">
    <!-- flaticon -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/linearicons.css">
    <!-- Themify icon -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/themify-icons.css">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/jquery.datetimepicker.min.css">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/slick.css">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/style.css">
     <!-- responsive Stylesheet -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/responsive.css">
    
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/fhat.css">
    <!--Codingeek -->
    <!-- <link rel="stylesheet" href="https://codingeek.net/codingeek-js/codingeek.css">   -->

    <?php echo '<script type="text/javascript" > var global_token = "'.$token.'";</script>';?>

    <script src="<?php echo $global_sitio_server; ?>/functions/angular.min.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/angular-app.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 

    <?php include "../../functions/clever-analytics-tags.php"; ?>

</head>
<body class="common-typography" ng-app="angular-app" ng-controller="carrito_controller" ng-init="draw_span_agregados();">
    <script type="text/javascript">var ref_rel = '<?php echo $ref_rel; ?>';</script>
    <!-- preloader area start -->
<div class="preloader" id="preloader">
    <div class="preloader-inner">
        <div class="spinner">
            <div class="dot1"></div>
            <div class="dot2"></div>
        </div>
    </div>
</div>
<!-- preloader area end -->

    <?php
        require "header.php";
    ?>
    
    <?php
        if (file_exists("modules/".$_REQUEST["view"].".php")){
            include "modules/".$_REQUEST["view"].".php";
        } else {
           echo '<script type="text/javascript">window.location.replace("./inicio");</script>';    
        }

    ?>


    <?php
        require "footer.php";
    ?>


    <?php
        if (file_exists("modules/".$_REQUEST["view"].".js")){
            echo '<script type="text/javascript" src="modules/'.$_REQUEST["view"].'.js"></script>';
        } else {
           echo '<script type="text/javascript" src="modules/inicio.js"></script>';
        }
    ?>  

<!-- back to top area start -->
<!-- <div class="back-to-top">
    <span>Back to top</span>
</div> -->
<!-- back to top area end -->

    <script type="text/javascript" src="<?php echo $ref_rel; ?>carrito.js"></script>
    <!-- jquery -->
    <script src="<?php echo $ref_rel; ?>assets/js/jquery-2.2.4.min.js"></script>
    <!-- popper -->
    <script src="<?php echo $ref_rel; ?>assets/js/popper.min.js"></script>
    <!-- bootstrap -->
    <script src="<?php echo $ref_rel; ?>assets/js/bootstrap.min.js"></script>
    <!-- magnific popup -->
    <script src="<?php echo $ref_rel; ?>assets/js/jquery.magnific-popup.js"></script>
    <!-- wow -->
    <script src="<?php echo $ref_rel; ?>assets/js/wow.min.js"></script>
    <!-- owl carousel -->
    <script src="<?php echo $ref_rel; ?>assets/js/owl.carousel.min.js"></script>
    <!-- waypoint -->
    <script src="<?php echo $ref_rel; ?>assets/js/waypoints.min.js"></script>
    <!-- counterup -->
    <script src="<?php echo $ref_rel; ?>assets/js/jquery.counterup.min.js"></script>
    <!-- imageloaded -->
    <script src="<?php echo $ref_rel; ?>assets/js/imagesloaded.pkgd.min.js"></script>
    <!-- isotope -->
    <script src="<?php echo $ref_rel; ?>assets/js/isotope.pkgd.min.js"></script>

    <script src="<?php echo $ref_rel; ?>assets/js/jquery.datetimepicker.full.min.js"></script>

    <script src="<?php echo $ref_rel; ?>assets/js/countdown.js"></script>
    <!-- slick -->
    <script src="<?php echo $ref_rel; ?>assets/js/slick.min.js"></script>
     
    <!-- Datepicker -->
    <script src="<?php echo $ref_rel; ?>assets/js/datepicker.min.js"></script>
    <script src="<?php echo $ref_rel; ?>assets/js/datepicker-en.js"></script>

    <!-- main js -->
    <script src="<?php echo $ref_rel; ?>assets/js/main.js"></script>
    <script src="<?php echo $ref_rel; ?>home.js"></script>
    <script src="<?php echo $ref_rel; ?>modules/producto.js"></script>
    <!-- codingeek -->
    <!-- <script src="https://codingeek.net/codingeek-js/codingeek.js"></script> -->

    <script type="text/javascript">
        $( window ).load(function() {
            $(".preloader").hide();
        });
    </script>
    
</body>
</html>