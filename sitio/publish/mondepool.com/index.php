<?php
require '../../functions/apicalls.php';
require "../../functions/apiserver.php";
$token = 'ef2f448a146d7a62686d869cb36d1320068';

$SECCIONES = get_secciones($token);

$data = array(
    "b" => $_GET['b'],
    "c" => $_GET['c'],
);

$opts_post = [
    "http" => [
        "method" => "GET",
        "header" =>
            "token: ".$token." \r\n"
    ]
];
$context_post = stream_context_create($opts_post);
$PRODUCTOS = file_get_contents($global_apiserver.'/public/ecommerce/buscar/?b='.$data['b'].'&c='.$data['c'], false, $context_post);
$PRODUCTOS = json_decode($PRODUCTOS, true)["data"];

$ref_rel = "./";
if ($_REQUEST["sub"] == "accesorios") {
	$ref_rel = "../";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

	<title>Albercas prefabricadas - MONDE POOL</title>

	<link rel="icon" href="<?php echo $ref_rel;?>assets/images/favicon.ico" type="image/x-icon">

	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Spartan:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="<?php echo $ref_rel;?>assets/css/jquery.bootstrap-touchspin.css" rel="stylesheet">
	<link href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" rel="stylesheet">
    <link href="<?php echo $ref_rel;?>assets/css/font-awesome-all.css" rel="stylesheet">
	<link href="<?php echo $ref_rel;?>assets/css/flaticon.css" rel="stylesheet">
	<link href="<?php echo $ref_rel;?>assets/css/owl.css" rel="stylesheet">
	<link href="<?php echo $ref_rel;?>assets/css/bootstrap.css" rel="stylesheet">
	<link href="<?php echo $ref_rel;?>assets/css/jquery.fancybox.min.css" rel="stylesheet">
	<link href="<?php echo $ref_rel;?>assets/css/animate.css" rel="stylesheet">
	<link href="<?php echo $ref_rel;?>assets/css/jquery-ui.css" rel="stylesheet">
	<link href="<?php echo $ref_rel;?>assets/css/color.css" rel="stylesheet">
	<link href="<?php echo $ref_rel;?>assets/css/style.css" rel="stylesheet">
	<link href="<?php echo $ref_rel;?>assets/css/responsive.css" rel="stylesheet">
    <link href="<?php echo $ref_rel;?>assets/css/mondepool.css" rel="stylesheet">
    <link href="<?php echo $ref_rel;?>assets/css/swiper-bundle.min.css" rel="stylesheet">
    <link href="<?php echo $ref_rel;?>assets/css/swiper-carousel-cube.css" rel="stylesheet">
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <?php include "../../functions/clever-analytics-tags.php"; ?>
</head>

<body>
	<?php
        require_once ("header.php");
        if ($_REQUEST["sub"] == "accesorios" && $_REQUEST['view'] != '')
            include_once ("modules/accesorios_.php");
        else if ($_REQUEST["view"] == "")
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        else if (file_exists("modules/".$_REQUEST["view"].".php"))
            include_once "modules/".$_REQUEST["view"].".php";
		else
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        require_once ("footer.php");
	?>
    <script src="<?php echo $ref_rel;?>assets/js/jquery.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/popper.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/bootstrap.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/owl.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/wow.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/validation.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/jquery.fancybox.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/appear.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/scrollbar.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/jquery-ui.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/jquery.nice-select.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/script.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/isotope.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/swiper-bundle.min.js"></script>
    <div class="whatsapp-fixed">
        <a class="whatsapp-fixed-a" href="https://wa.link/pe80pd" target="_blank"><i class="fab fa-whatsapp"></i> </a>
    </div>
	<?php
        if ($_REQUEST["view"] == "" && file_exists("modules/".$_REQUEST["view"].".js"))
            echo '<script type="text/javascript" src="modules/inicio.js"></script>';
        else if (file_exists("modules/".$_REQUEST["view"].".js"))
            echo '<script type="text/javascript" src="modules/'.$_REQUEST["view"].'.js"></script>';
    ?>
</body>
</html>
