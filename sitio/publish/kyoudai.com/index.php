<?php 

    require "../../../version.php";
    require '../../functions/apicalls.php';
    $token = 'f9ec5dc8caae7d792930a99b59f20136923';
    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];
    $ref_rel = "./";
     
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Start Google Tag -->
        <?php if ($_SERVER['HTTP_HOST'] === 'kyoudaiarquitectos.com') : ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=AW-16741963746"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'AW-16741963746');
        </script>
        <?php endif; ?>
        <!-- End Google Tag -->

        <!-- Mirrored from tunatheme.com/tf/html/quarter-preview/quarter/index-9.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 09 Dec 2022 00:23:38 GMT -->
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Kyoudai</title>
        <meta name="robots" content="noindex, follow" />
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Place favicon.png in the root directory -->
        <link rel="shortcut icon" href="<?=$ref_rel;?>assets/img/favicon3.png" type="image/x-icon" />
        <!-- Font Icons css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/font-icons.css">
        <!-- plugins css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/plugins.css">
        <!-- Main Stylesheet -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">
        <!-- Custom Stylesheet -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/clever-style.css">
        <!-- Responsive css -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/responsive.css">
        <!-- Estilos -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/stylescustoms.css">
        <!-- Iconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glider-js@1.7.8/glider.min.css">

          <!-- Variables Clever -->
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script><?php echo 'var global_token = "'.$token.'";'; ?></script>  
    </head>

    <body id="wrapper">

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




        <script src="<?php echo $ref_rel;?>assets/js/plugins.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/glider-js@1.7.8/glider.min.js"></script>

        <!-- Clever JS functions -->
        <script src="<?php echo $ref_rel;?>assets/js/clever-main.js"></script>
            <!-- Main JS -->
        <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>
    </body>
        <!-- All JS Plugins -->
       
        

</html>