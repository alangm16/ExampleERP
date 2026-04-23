<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = '0c3b0a43424a7743d79c327dae028f9209f';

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
    
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/fonts/fontawesome/css/all.min.css">
        <!--LINKS AGREGADOS DEL TEMA-->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.1/css/all.css" crossorigin="anonymous">
        <meta name="author" content="Loxicat">
	    <meta name="viewport" content="width=device-width, initial-scale=1">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="description" content="Mondepool tratamiento y bombeo de agua">
	    <meta name="keywords" content="equipo contra incencios, plantas de tratamiento, bombeo de agua, industrial, tratamiento de agua, blog, equipos hidroneumaticos, presurizadores" />
        <meta name="author" content="Crown Clever Company">
	    <link href="<?=$ref_rel;?>assets/images/logob.png" rel="shortcut icon" type="image/png">
	    <!-- REVOLUTION LAYERS STYLES -->
	    <link rel="stylesheet" type="text/css" href="<?=$ref_rel;?>assets/revolution/css/layers.css">
	    <link rel="stylesheet" type="text/css" href="<?=$ref_rel;?>assets/revolution/css/settings.css">
	    <link rel="stylesheet" type="text/css" href="<?=$ref_rel;?>assets/revolution/css/navigation.css">
	    <!-- Main Stylesheet -->
	    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">
	    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/responsive.css">

        <!-- Variables Clever -->
        <!-- Variables Clever -->
      <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
      <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
      <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
      <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
      <script>
        <?php echo 'const global_token = "' . $token . '";'; ?>
        <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
      </script>

        <!-- Integrated important scripts here -->
	      <script src="<?=$ref_rel;?>assets/js/jquery.v1.12.4.min.js"></script>
	      <script src="<?=$ref_rel;?>assets/js/bootstrap.min.js"></script>
	      <script src="<?=$ref_rel;?>assets/js/jquery-core-plugins.js"></script>
	      <script src="<?=$ref_rel;?>assets/js/main.js"></script>
	      <!-- Revolution Slider -->
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/jquery.themepunch.tools.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/jquery.themepunch.revolution.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/slider_v1.js"></script>
	      <!-- SLIDER REVOLUTION 5.0 EXTENSIONS  (Load Extensions only on Local File Systems !  The following part can be removed on Server for On Demand Loading) -->
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/extensions/revolution.extension.actions.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/extensions/revolution.extension.carousel.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/extensions/revolution.extension.migration.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/extensions/revolution.extension.navigation.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/extensions/revolution.extension.parallax.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
	      <script type="text/javascript" src="<?php echo $global_sitio_server; ?>/assets/revolution/js/extensions/revolution.extension.video.min.js"></script>
        <!--FIN DE LINKS AGREGADOS DEL TEMA-->

        
		<meta name="Mondepool" content="Mondepool">
        <meta name="description" content="">
        <meta name="keywords" content="">
        
        <!-- Title -->
        <title>Mondepool</title>
        <link rel="shortcut icon" href="<?=$ref_rel;?>assets/images/logob.png"; type="image/x-icon">

        <!-- Iconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <!-- ---------------- DATE PICKER ------------------   -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js" defer></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;700;900&display=swap" rel="stylesheet">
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

            require_once ("calltoaction.php");
            require_once ("footer.php");
        ?>

<!---------------WHATSAPP------------>
<style>
    .whatsapp-fixed {
    position: fixed;
    bottom: 90px;
    right: 27px;
    z-index: 999;
    opacity: 1;
    visibility: visible;
    }

    .whatsapp-fixed-a{
        display: block;
        height: 60px;
        width: 60px;
        line-height: 60px;
        text-align: center;
       border-radius: 30px;
       -webkit-box-shadow: 0 0 15px 6px rgba(0,0,0,0.1);
      -moz-box-shadow: 0 0 15px 6px rgba(0,0,0,0.1);
     box-shadow: 0 0 15px 6px rgba(0,0,0,0.1);
     -webkit-transition: all 0.3s ease-in-out;
     transition: all 0.3s ease-in-out;
     font-size: 46px;
      color: #ffffff;
     background: #5791C4;
      /*background: rgb(34, 206, 90);*/
} 
</style>    
    <div class="whatsapp-fixed">
      <a class="whatsapp-fixed-a" href="https://wa.me/525511969147" target="_blank"><i class="fa fa-whatsapp"></i> </a>
    </div> 

    </body>
</html>