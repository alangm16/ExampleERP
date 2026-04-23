<?php 
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = '32a0f40488d46bc8d2dfd4cd03ea773f6e9';
    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];
    $ref_rel = "./";
    $SECCIONES = get_secciones($token);

    session_start();

    if ($_REQUEST["logout"] == "true") {
        session_unset();
        session_destroy();
        echo '<script> window.location = "./login";</script>';
    }

    if (isset($_REQUEST["login"])) {
        $email = $_REQUEST["email"];
        $password = $_REQUEST["password"];
        $mensaje_error = "";

        $context = stream_context_create($opts_post);
        $response = file_get_contents($global_apiserver.'/public/usuarios/login/usuarios/publicos/?email='.$email.'&pass='.$password, false, $context);
        $usuario = json_decode($response);

        if($usuario!=null){
            if( $usuario->response == "success" ){
                $_SESSION["logged_in"] = "true";
                $_SESSION["usuario"] = $usuario->data;
                $_SESSION["sesion"] = $usuario->data->HASH;
                echo '<script> window.location = "./mis-consultas";</script>';
            } else {
                $mensaje_error = $usuario->message;
            }
        } else {
            $mensaje_error = "Acceso incorrecto, error no controlado";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">

        <!-- Bootstrap CSS --> 
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
        <!-- Animate CSS --> 
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animate.min.css">
        <!-- Meanmenu CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/meanmenu.css">
        <!-- Boxicons CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/boxicons.min.css">
        <!-- Flaticon CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/flaticon.css">
        <!-- Odometer CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/odometer.min.css">
        <!-- Slick Min CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/slick.min.css">
        <!-- Nice Select CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/nice-select.min.css">
        <!-- Carousel CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.carousel.min.css">
        <!-- Carousel Default CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.theme.default.min.css">
        <!-- Magnific Popup CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.min.css">
        <!-- Fancybox CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/fancybox.min.css">
        <!-- Style CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/main.css">
        <!-- Dark CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/dark.css">
        <!-- Responsive CSS -->
		<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/responsive.css">
        <!-- Toastr -->
		
		<title>El Fitness Con Ciencia | Soy.NutriFit</title>

        <link rel="icon" type="image/png" href="<?=$ref_rel;?>assets/images/favicon-32x32.png">

        <!-- Iconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

          <!-- Variables Clever -->
          <script src="<?php echo $ref_rel;?>assets/js/day.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script><?php echo 'let global_token = "'.$token.'";'; ?></script>
        <!-- ---------------- DATE PICKER ------------------   -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js" defer></script>
        <!-- ---------------------- GOOGLE CALENDAR ---------------------------------- -->
        <script src="https://apis.google.com/js/api.js"></script>
        <script src="https://accounts.google.com/gsi/client"></script>
        <!-- <script src="https://apis.google.com/js/client.js"></script> -->
        <link href="//cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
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
        <!-- Jquery Slim JS -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.min.js"></script>
        <script src="//cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
        <!-- Bootstrap Bundle JS -->
        <script src="<?php echo $ref_rel;?>assets/js/bootstrap.bundle.min.js"></script>
        <!-- Meanmenu JS -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.meanmenu.js"></script>
        <!-- Owl Carousel JS -->
        <script src="<?php echo $ref_rel;?>assets/js/owl.carousel.min.js"></script>
        <!-- Jquery Appear JS -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.appear.js"></script>
        <!-- Odometer JS -->
        <script src="<?php echo $ref_rel;?>assets/js/odometer.min.js"></script>
        <!-- Slick Min JS -->
        <script src="<?php echo $ref_rel;?>assets/js/slick.min.js"></script>
        <!-- Nice Select JS -->
        <script src="<?php echo $ref_rel;?>assets/js/nice-select.min.js"></script>
        <!-- Magnific Popup JS -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.magnific-popup.min.js"></script>
        <!-- Fancybox JS -->
        <script src="<?php echo $ref_rel;?>assets/js/fancybox.min.js"></script>
        <!-- Ajaxchimp JS -->
		<script src="<?php echo $ref_rel;?>assets/js/jquery.ajaxchimp.min.js"></script>
		<!-- Form Validator JS -->
		<script src="<?php echo $ref_rel;?>assets/js/form-validator.min.js"></script>
		<!-- Contact JS -->
        <script src="<?php echo $ref_rel;?>assets/js/contact-form-script.js"></script>
        <!-- Wow JS -->
        <script src="<?php echo $ref_rel;?>assets/js/wow.min.js"></script>
        <!-- Custom JS -->
        <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>
        <!-- <script src="<?php echo $ref_rel;?>assets/js/day.min.js"></script> -->
        <!-- Toastr -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    </body>
</html>