<?php

require "../../../version.php";
require '../../functions/apicalls.php';
$token = '0ed8a28a042ae5221e1590f8a40c67d0f48';

// $idiomas_disponibles_seleccion = file_get_contents($global_apiserver.'/public/intermodal/idiomas/',false,$context_post);
// $idiomas_disponibles_seleccion =json_decode($idiomas_disponibles_seleccion,true)["idiomas"];
$idioma= $_REQUEST['idiomasec'] ? $idioma = $_REQUEST['idiomasec'] : $_REQUEST['idiomasec'];
$SECCIONES = get_secciones_by_idioma($token,$idioma);
$DATOS_SITIO=get_link_home($token);
$link_home= $DATOS_SITIO[LINK_HOME];

$opts_post = [
    "http" => [
        "method" => "GET",
        "header" =>
            "token: ".$token." \r\n"
    ]
];
$ref_rel = "./";
if ($_REQUEST["view"] == "single-product") {
    $ref_rel = "../";
}

$context_post = stream_context_create($opts_post);


?>
<!DOCTYPE html>
<html lang="en">

<head>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link href="<?=$ref_rel;?>assets/images/favicon/favicon.png" rel="icon">
  <title>JPC Intermodal Chassis</title>
  <link rel="stylesheet" href="<?php echo $ref_rel;?>../../css?family=Roboto:400,700%7cWork+Sans:400,600,700&display=swap">
  <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/libraries.css">
  <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/style.css">
  <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.carousel.min.css">

  <link rel='stylesheet' id='swiper-css' href='<?php echo $ref_rel;?>/assets/swiper/swiper.min.css?ver=5.5.9' type='text/css' media='all'>
    <!-- VARIABLES CLEVER  -->
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
    <script>
    <?php echo 'const global_token = "' . $token . '";'; ?>
    <?php echo 'var global_idioma = "' . $idioma . '";'; ?>
    <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
    <?php echo 'var global_link_home ="'.$link_home.'";';?>
    </script>



<?php 
if($idioma == "ENG"){
if ($_REQUEST["view"] == "inicio"): ?>

<meta name="description" content="Services for the handling of maritime, cross-border and domestic containers. And domestic containers. Primary maneuvers (rail-to-floor and vice versa).">
<meta name="keywords" content="Chassis, Trailers, 40ft chassis, 20ft chassis, Tri axle">

<meta property="og:type" content="article" />
<meta property="og:title" content="JPC Intermodal Chassis" />
<meta property="og:description" content="Services for the handling of maritime, cross-border and domestic containers. And domestic containers. Primary maneuvers (rail-to-floor and vice versa)." />
<meta property="og:keywords" content="Chassis, Trailers, 40ft chassis, 20ft chassis, Tri axle">

<meta property="og:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>" />
<meta property="og:site_name" content="JPC Intermodal Chassis" />

<meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>">
<meta name="twitter:title" content="JPC Intermodal Chassis">
<meta name="twitter:description" content="Services for the handling of maritime, cross-border and domestic containers. And domestic containers. Primary maneuvers (rail-to-floor and vice versa).">
<meta name="twitter:keywords" content="Chassis, Trailers, 40ft chassis, 20ft chassis, Tri axle">

<?php endif; }else 

    if ($_REQUEST["view"] == "inicio"): ?>
    
    <meta name="description" content="Servicios para el manejo de contenedores marítimos, transfronterizos y domésticos. Maniobras primarias (de tren a piso y viceversa).">
    <meta name="keywords" content="Chassis, Trailers, 40ft chassis, 20ft chassis, Tri axle">
    
    <meta property="og:type" content="article" />
    <meta property="og:title" content="JPC Intermodal Chassis" />
    <meta property="og:description" content="Servicios para el manejo de contenedores marítimos, transfronterizos 
                                              y domésticos. Maniobras primarias (de tren a piso y viceversa)." />
    <meta property="og:keywords" content="Chassis, Trailers, 40ft chassis, 20ft chassis, Tri axle">
    
    <meta property="og:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>" />
    <meta property="og:site_name" content="JPC Intermodal Chassis" />
    
    <meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>">
    <meta name="twitter:title" content="JPC Intermodal Chassis">
    <meta name="twitter:description" content="Servicios para el manejo de contenedores marítimos, transfronterizos 
                                               y domésticos. Maniobras primarias (de tren a piso y viceversa).">
    <meta name="twitter:keywords" content="Chassis, Trailers, 40ft chassis, 20ft chassis, Tri axle">
    
    <?php endif;
?>



</head>

<body>

 <!-- Wrapper -->
 <div id="wrapper">
    <!-- START SECTION HEADINGS -->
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
</div>
<!-- Wrapper / End -->

</body>

</html>