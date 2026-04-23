<?php

require "../../functions/apicalls.php";
$token = '3bc12641be13c769f9098f6951a8aaec';
$SECCIONES = get_secciones($token);
session_start();
insert_visita($token);
?>

<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<link rel="shortcut icon" href="./assets/images/clever/clever-logo.png">
	<!--=========================================Css files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min-1.css">
	<link rel="stylesheet" href="assets/css/owl.carousel.min-1.css">
	<link rel="stylesheet" href="assets/css/slick-1.css">
	<link rel="stylesheet" href="assets/css/slick-theme-1.css">
	<link rel="stylesheet" media="screen and (min-width: 600px)" href="assets/css/aos-1.css">
	<link rel="stylesheet" href="assets/css/style-1.css">
	<link rel="stylesheet" href="assets/uicons/css/uicons-regular-rounded.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<!--=========================================Css file Custom Clever -->
	<link rel="stylesheet" href="assets/css/custome_clever.css">
	<link rel="stylesheet" type="text/css" href="assets/css/clever.css">
	<title>Clever Cloud</title>

	 <meta name="description" content="Empresas increíbles merecen software increíble">   
	 <?php include "../../functions/clever-analytics-tags.php"; ?>
</head>
<script>

	<?php echo 'var global_token = "'.$token.'";'; ?>

</script>

<body>


	<?php
	if ($_REQUEST["view"] == "") {
		echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
	}
	else if (file_exists("modules/".$_REQUEST["view"].".php")){
		require "modules/".$_REQUEST["view"].".php";
	} else {
		echo '<script type="text/javascript">window.location.replace("./inicio");</script>';    
	}
	?>


	<!-- ====================================== js files  -->
	<script src="assets/js/plugins/jQuery.min-1.js"></script>
	<script src="assets/js/plugins/bootstrap.min-1.js"></script>
	<script src="assets/js/plugins/feather-icons-1.js"></script>
	<script src="assets/js/plugins/slick.min-1.js"></script>
	<script src="assets/js/plugins/owl.carousel.min-1.js"></script>
	<script src="assets/js/plugins/aos-1.js"></script>
	<script src="assets/js/plugins/typed-1.js"></script>
	<script src="assets/js/plugins/all.min-1.js"></script>
	<script src="assets/js/plugins/jquery.waypoints.min-1.js"></script>
	<script src="assets/js/plugins/jquery.counterup.min-1.js"></script>
	<script src="assets/ionicons@5.0.0/dist/ionicons-1.js"></script>
	<script src="assets/js/main-1.js"></script>
	<script src="assets/js/stripe-gradient.js"></script>

	<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
	<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
	<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
	<script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 

	<?php
	if ($_REQUEST["view"] == "") {
		echo '<script type="text/javascript" src="modules/inicio.js"></script>';
	}
	else if (file_exists("modules/".$_REQUEST["view"].".js")){
		echo '<script type="text/javascript" src="modules/'.$_REQUEST["view"].'.js"></script>';
	} else if(file_exists("modules/inicio.js")){
		echo '<script type="text/javascript" src="modules/inicio.js"></script>';
	}
	?>  
</body>  

</html>