<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = 'a4c1dd03141fe620dfeb9896994a3e6605d';

    $SECCIONES = get_secciones($token);
    
  $opts_post = [
      "http" => [
          "method" => "GET",
          "header" =>
          "token: " . $token . " \r\n"
      ]
  ];

  $context_post = stream_context_create($opts_post);
    $ref_rel = "./";
    $inicio = ($_REQUEST["view"] == "inicio") ? true : false;
    if(isset($_GET["p"])) $ref_rel = "../";
    if(isset($_GET["permalink"])) $ref_rel = "../";
    if(isset($_GET["filtro"])) $ref_rel = "../";
    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"  
        ]
    ];
              
    $inicio = ($_REQUEST["view"] == "inicio") ? true : false;
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="description" content="FoodKa - Food Ordering, Delivery & Restuarent Template">
    <meta name="keywords" content="FoodKa - Food Ordering, Delivery & Restuarent Template">
    <meta name="author" content="themefie">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--fivicon icon-->
    <link rel="icon" href="<?=$ref_rel;?>assets/img/Tago.png">
    <title>Tago</title>

    <!-- Stylesheet -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/animate.min.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/magnific.min.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/jquery-ui.min.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/nice-select.min.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/owl.min.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/slick-slide.min.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/remixicon/remixicon.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/custom.css">
    <!--Google Fonts-->
    <link href="<?php echo $ref_rel; ?>demo-landing/css2-1?family=Barlow:wght@300;400;500;600;700;800&family=Bebas+Neue&family=Satisfy&family=Quattrocento:wght@400;700&display=swap" rel="stylesheet">
    <!-- Variables Clever -->
      <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
      <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
      <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
      <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
      <script>
        <?php echo 'const global_token = "' . $token . '";'; ?>
        <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
    </script>
 
</head>
<body id="page-top" data-spy="scroll" data-target=".navbar-fixed-top">
   
    <!-- navbar start start -->
    <?php 
    require_once "header.php";
    ?>
    <!-- navbar start end -->

    <!-- all plugins here -->
   <script src="<?php echo $ref_rel;?>assets/js/jquery.3.6.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/bootstrap.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/imageloded.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/counterup.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/waypoint.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/magnific.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/isotope.pkgd.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/jquery-ui.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/nice-select.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/fontawesome.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/owl.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/slick-slider.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/wow.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/tweenmax.min.js"></script>
    <!-- main js  -->
    <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>
    

    
    <?php 
      if ($_REQUEST["view"] == "") 
        echo "<script type='text/javascript'>window.location.replace('{$ref_rel}inicio');</script>";
      else if (file_exists("modules/".$_REQUEST["view"].".php"))
        require_once "modules/".$_REQUEST["view"].".php";
      else 
        echo "<script type='text/javascript'>window.location.replace('{$ref_rel}inicio');</script>";
      if (file_exists("modules/".$_REQUEST["view"].".js"))
        echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';
    ?>
    <!-- footer area start -->
    <?php 
    require_once "footer.php";
    ?>
    <!-- footer area end -->

    <!-- back-to-top end -->
    <div class="back-to-top">
        <span class="back-top"><i class="fas fa-angle-double-up"></i></span>
    </div>

  

</body>
</html>
