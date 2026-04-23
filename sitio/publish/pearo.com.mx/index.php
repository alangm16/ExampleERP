<?php

require '../../functions/apicalls.php';
$token = '0D5BA707B1DC07F5C71CB4FBAF7D750223F'; 
/* $dos_niveles = array(""); */
$ref_rel = "./";
session_start();
/* if (in_array($_REQUEST["view"], $dos_niveles)) {
    $ref_rel = "../";
} */

?>
<html lang="en">
    <head>
        <title>Monst - Tailwind CSS Saas Landing Page</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="Tailwind CSS Saas Landing Page">
        <meta name="author" content="alithemes.com">
        <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $ref_rel; ?>assets/imgs/logos/favicon.svg">
        <!-- Vendor CSS -->
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/plugins.bundle.css">
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/pearo.css">
         <!--====== Bootstrap css ======-->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
        <link href='https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css'rel='stylesheet'>
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/animate.min.css?v=2.0">
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/slick.css?v=2.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Template CSS -->
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/tailwind-built.css?v=2.0">
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/plugins.bundle.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/jquery-3.6.0.min.js"></script>
        <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/bootstrap.min.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script>
            <?php echo 'var global_token = "'.$token.'";'; ?>
        </script>  
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
        <link rel="stylesheet" href="https://cdn.datatables.net/v/bs4/dt-1.11.4/r-2.2.9/datatables.min.css"/>        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js" integrity="sha512-6PM0qYu5KExuNcKt5bURAoT6KCThUmHRewN3zUFNaoI6Di7XJPTMoT6K0nsagZKk2OB4L7E3q1uQKHNHd4stIQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>        
    </head>
    <body>
         <!-- Preloader Start -->
        <!-- <div id="preloader-active">
             <div class="preloader flex-1 content-center">
                <div class="logo absolute inset-y-2/4 jump">
                     <img src="<?php echo $ref_rel; ?>assets/imgs/logos/favicon.svg" alt="">
                    <h1 class="text-lg font-semibold">Monst</h1>
                 </div>
            </div>
        </div> -->
        <?php
            require "header.php";
        ?>
    <?php
        //poner en este array las vistas que no requieran de la plantilla principal
        $array_vistas=["login","inicio","team","validar_sesion","solicitud-vacante", "empleados"];
        if (in_array($_REQUEST["view"], $array_vistas)) {
            if ($_REQUEST["view"] == "") {
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            }
            else if (file_exists("modules/".$_REQUEST["view"].".php")){
                include "modules/".$_REQUEST["view"].".php";
            } else {
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';    
            }
            if (file_exists("modules/".$_REQUEST["view"].".js")){
                ?>
                    <script type="text/javascript" src="<?=$ref_rel;?>modules/<?=$_REQUEST["view"]?>.js"></script>
                <?php
            }
            ?>
            <?php
        }
        else{
            require "slide-bar.php";
        }
        require "footer.php";
        ?>
         <script src="<?php echo $ref_rel; ?>assets/js/vendor/modernizr-3.6.0.min.js"></script>

        <script src="<?php echo $ref_rel; ?>assets/js/vendor/plugins.bundle.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/waypoints.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/counterup.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/slick.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/wow.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/scrollup.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/smooth.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/textType.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/vendor/mobile-menu.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/main.js?v=2.0"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/moment-weekday-calc.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/print.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/print.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js" integrity="sha512-yFjZbTYRCJodnuyGlsKamNE/LlEaEAxSUDe5+u61mV8zzqJVFOH7TnULE2/PP/l5vKWpUNnF4VGVkXh3MjgLsg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdn.datatables.net/v/bs4/dt-1.11.4/r-2.2.9/datatables.min.js"></script>        
    </body>
</html>
