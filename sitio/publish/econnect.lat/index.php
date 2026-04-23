<!doctype html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>eCONNECT - Centro de formación en tecnología</title>
    <meta name="author" content="themeholy">
    <meta name="description" content="eCONNECT - Centro de formación en tecnologí">
    <meta name="keywords" content="eCONNECT - Centro de formación en tecnologí">
    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <link rel="icon" type="image/png" href="assets/img/econnect/eCONNECT-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/econnect/eCONNECT-icon.png">
    <link rel="icon" type="image/png" sizes="96x96" href="assets/img/econnect/eCONNECT-icon.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/econnect/eCONNECT-icon.png">
    <link rel="manifest" href="assets/img/favicons/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="assets/img/favicons/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="../../../css2.css?family=Baloo+2:wght@400;500;600;700;800&family=Jost:wght@300;400;500;600;700;800;900&family=Roboto:wght@100;300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/app.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
  </head>
  <body>    
 
    <?php
    require_once("preloader.php");
    ?>

    <?php
    require_once("header-mobile.php");
    ?>

    <?php
    require_once("header.php");
    ?>

    <?php
        if ($_REQUEST["view"] == "")
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        else if (file_exists("modules/".$_REQUEST["view"].".php"))
            include_once "modules/".$_REQUEST["view"].".php";
        else
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
    ?>

    <?php
    require_once("proximos-cursos.php");
    ?>

    <?php
    require_once("articulos-blog.php");
    ?>

    <?php
    require_once("contactanos.php");
    ?>

    <?php
    require_once("footer.php");
    ?>

    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="assets/js/app.min.js"></script>
    <script src="assets/js/main.js"></script>
  </body>
</html>