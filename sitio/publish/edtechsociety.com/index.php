<?php

// error_reporting(E_ALL);
// ini_set("display_errors",1);

require "../../functions/apicalls.php";
$token = '99e060813655a41254753b0d7d1c992a';


insert_visita($token);
$POPUP = get_popup($token);
$SECCIONES = get_secciones($token);


$dos_niveles = array("busqueda");
   $ref_rel = "./";
   if (in_array($_REQUEST["view"], $dos_niveles)) {
      $ref_rel = "../";
}


$opts = [
    "http" => [
        "method" => "GET",
    ]
];
$context = stream_context_create($opts);
$reponse = file_get_contents('https://learning.edtechsociety.com.mx/api/public/badges/one_badge_full/?ID='.$_REQUEST["id"], false, $context);
$full_badge = json_decode($reponse)->data;

if ($full_badge->IMAGEN == "") { 
    $img_insignia = "./public/images/edtech/sinimagen.jpg"; 
}
else { 
    $img_insignia = "https://learning.edtechsociety.com.mx/repo/insignias/" . $full_badge->IMAGEN; 
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Edtech Society</title>
	<!-- Stylesheets -->
	<link href="assets/css/bootstrap.css" rel="stylesheet">
	<link href="assets/css/main.css" rel="stylesheet">
	<link href="assets/css/responsive.css" rel="stylesheet">
	<link href="assets/css/edtech.css" rel="stylesheet">
	<link href="assets/css/edtech-responsive.css" rel="stylesheet">

	<link rel="shortcut icon" href="assets/images/edtech/edtech-logo-2.png" type="image/x-icon">
	<link rel="icon" href="assets/images/edtech/edtech-logo-2.png" type="image/x-icon">

	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&amp;family=Roboto+Condensed:wght@300;400;700&amp;display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<script src="assets/js/angular.min.js"></script>
	<script src="assets/js/angular-app.js"></script>
	<script src="common/apiserver.js"></script>

	<!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-QDSBFWYP0Q"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-QDSBFWYP0Q');
    </script>

	<!-- Responsive -->
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

	<?php if ($_REQUEST["view"] == "insignia"): ?>

        <title><?php echo $full_badge->NOMBRE; ?></title>
        <meta name="description" content="<?php echo $full_badge->DESCRIPCION; ?>">
        
        <meta property="og:type" content="article" />
        <meta property="og:title" content="<?php echo $full_badge->NOMBRE; ?>" />
        <meta property="og:description" content="<?php echo $full_badge->DESCRIPCION; ?>" />
        <meta property="og:image" content="<?php echo $img_insignia ?>" />
        <meta property="og:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>" />
        <meta property="og:site_name" content="EdTech Society" />

        <meta name="twitter:card" content="photo">
        <meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>">
        <meta name="twitter:title" content="<?php echo $full_badge->NOMBRE; ?>">
        <meta name="twitter:description" content="<?php echo $full_badge->DESCRIPCION; ?>">
        <meta name="twitter:image" content="<?php echo $img_insignia ?>">

    <?php endif; ?>

	<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
	<!--[if lt IE 9]><script src="assets/js/respond.js"></script><![endif]-->
	<?php include "../../functions/clever-analytics-tags.php"; ?>
</head>

<body ng-app="angular-app">

<div class="page-wrapper">
 	
    <?php
		if ($_REQUEST["view"] != "gracias-por-tu-mensaje" && $_REQUEST["view"] != "gracias-por-suscribirte") {
			require "header.php";
		}
	?>
	
	<?php
	    if ($_REQUEST["view"] == "") {
	        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
	    }
	    else if (file_exists("modules/".$_REQUEST["view"].".php")){
	        include "modules/".$_REQUEST["view"].".php";
	    } else {
	       echo '<script type="text/javascript">window.location.replace("./inicio");</script>';    
	    }
	?>

	<?php
		if ($_REQUEST["view"] != "gracias-por-tu-mensaje" && $_REQUEST["view"] != "gracias-por-suscribirte" && $_REQUEST["view"] != "beyond-hybrid") {
			require "footer.php";
		}
	?>


	<?php
	    if ($_REQUEST["view"] == "") {
	        echo '<script type="text/javascript" src="modules/inicio.js"></script>';
	    }
	    else if (file_exists("modules/".$_REQUEST["view"].".js")){
	        echo '<script type="text/javascript" src="modules/'.$_REQUEST["view"].'.js"></script>';
	    } else {
	       echo '<script type="text/javascript" src="modules/inicio.js"></script>';
	    }
	?>			
	
</div>
<!--End pagewrapper-->

<!--Scroll to top-->
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-arrow-circle-up"></span></div>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/jquery.scrollTo.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="assets/js/jquery.fancybox.js"></script>
<script src="assets/js/appear.js"></script>
<script src="assets/js/swiper.min.js"></script>
<script src="assets/js/element-in-view.js"></script>
<script src="assets/js/jquery.paroller.min.js"></script>
<script src="assets/js/parallax.min.js"></script>
<script src="assets/js/tilt.jquery.min.js"></script>
<!--Master Slider-->
<script src="assets/js/jquery.easing.min.js"></script>
<script src="assets/js/owl.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/jquery-ui.js"></script>
<script src="assets/js/script.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>