<?php 
require "../../../version.php";
require '../../functions/apicalls.php';
$token = '06a7c39017ad3e7b0f2d36231fb4c4cda80';

$opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
?>

<!DOCTYPE html>
    <html lang="en">
        <style>
        .color {
            background-color: #5b7bb7 !important;
            color: #5b7bb7 !important;
        }
        </style>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta name="description" content="html 5 template">
        <meta name="author" content="">
        <title>Domtech</title>
        <!-- GOOGLE FONTS -->
        <style>
        @import url('https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;1,300;1,400&family=Montserrat:wght@600;800&display=swap');
        </style>
        <!-- FONT AWESOME -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/font/flaticon.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/fontawesome-all.min.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/fontawesome-5-all.min.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/font-awesome.min.css?v=<?php echo time(); ?>">
        <!-- LEAFLET MAP -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/leaflet.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/leaflet-gesture-handling.min.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/leaflet.markercluster.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/leaflet.markercluster.default.css?v=<?php echo time(); ?>">
        
        <!-- ARCHIVES CSS -->

        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/timedropper.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/datedropper.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/swiper.min.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/search.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animate.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/aos.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/aos2.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/lightcase.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.carousel.min.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/menu.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/slick.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/styles.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/maps.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" id="color" href="<?=$ref_rel;?>assets/css/default.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" id="color" href="<?=$ref_rel;?>assets/css/colors/light-purple.css?v=<?php echo time(); ?>">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/search-form.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <!-- Variables Clever -->
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script>

        <?php echo 'var global_token = "'.$token.'";'; ?>

        </script>

        <script src="../../../admin-v2/assets/js/easy.qrcode.min.js" type="text/javascript" charset="utf-8"></script>
    </head>
    <body>
        <!-- Wrapper -->
        <div id="wrapper">
            <!-- START SECTION HEADINGS -->
            <?php
                if ($_REQUEST["view"] == "")
                    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
                else if (file_exists("modules/".$_REQUEST["view"].".php")) 
                    include_once "modules/".$_REQUEST["view"].".php";
                else
                    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';

                if (file_exists("modules/".$_REQUEST["view"].".js"))
                    echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';
            ?>
        </div>
        <!-- Wrapper / End -->
        </div>
        <!-- Wrapper / End -->
    </body>
</html>