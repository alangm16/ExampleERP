<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    $token = '1a6940b793fa0c35c2c9a81c2b70a1b41fe';
    $SECCIONES = get_secciones($token);
    // var_dump($SECCIONES);
    session_start(); 
    $dos_niveles = array("aerogeneradores","actividades","checklist");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }
?>

<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js">
<!--<![endif]-->

<head>
	<title>Energy</title>
	<meta charset="utf-8">
	<!--[if IE]>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<![endif]-->
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
	<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.8/pdfmake.min.js" integrity="sha512-uVTNNXu6Z1rrgpMLuErTMferac7mGwfA7/oXfuGbpSmBqcopa8jCURWE1rBF3LMg7Zir+avOX807eGwHaL7akA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.8/vfs_fonts.min.js" integrity="sha512-EFlschXPq/G5zunGPRSYqazR1CMKj0cQc8v6eMrQwybxgIbhsfoO5NAMQX3xFDQIbFlViv53o7Hy+yCWw6iZxA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/main.css" id="color-switcher-link">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.v5..3.styles.css" id="color-switcher-link">
	<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animations.css">
	<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/fonts.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/vindgroup.css?version=<?= VERSION ?>">
    <!--Dropify library-->
    <link href="<?=$ref_rel;?>assets/css/dropify.css" rel="stylesheet" type="text/css">
    <!-- Intro JS library -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/introjs.min.css">
	<script src="<?=$ref_rel;?>assets/js/vendor/modernizr-2.6.2.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/vingroup.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.all.min.js" integrity="sha256-+0Qf8IHMJWuYlZ2lQDBrF1+2aigIRZXEdSvegtELo2I=" crossorigin="anonymous"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>

    <script src="<?=$ref_rel;?>assets/js/moment.min.js"></script>
    <!--ApexCharts Library -->
    <script src="<?=$ref_rel;?>assets/js/charts/apexcharts.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script> -->
    <script src="<?=$ref_rel;?>assets/js/moment.min.js"></script>
    <script>
        <?php echo 'var global_token = "'.$token.'";'; ?>
    </script>
</head>
<body>
    <div class="preloader">
        <div class="preloader_image"></div>
    </div>
    <div id="canvas">
		<div id="box_wrapper">
            <?php
                require "header.php";
            ?>
            <?php
                if ($_REQUEST["view"] == "") {
                ?>
                    <script type="text/javascript">window.location.replace("<?=$ref_rel;?>inicio");</script>
                <?php
                }else if (file_exists("modules/".$_REQUEST["view"].".php")){
                    require "modules/".$_REQUEST["view"].".php";
                } else {
                ?>
                    <script type="text/javascript">window.location.replace("<?=$ref_rel;?>inicio");</script>
                <?php
                }
                ?>
            <?php
                require "footer.php";
            ?>
        </div>
		<!-- eof #box_wrapper -->
	</div>
	<script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="<?=$ref_rel;?>assets/js/compressed.js"></script>
    <script src="<?=$ref_rel;?>assets/js/print.js"></script> 
	<script src="<?=$ref_rel;?>assets/js/main.js"></script>
    <!-- Intro JS library -->
    <script src="<?=$ref_rel;?>assets/js/intro.min.js"></script>
    <!--Dropify library-->
    <script src="<?=$ref_rel;?>assets/js/dropify.min.js"></script>
    <?php
    if ($_REQUEST["view"] == "") {
    ?>
        <script type="text/javascript" src="<?=$ref_rel;?>modules/inicio.js?version=<?= VERSION ?>"></script>
    <?php
    }else if (file_exists("modules/".$_REQUEST["view"].".js")){
    ?>
        <script type="text/javascript" src="<?=$ref_rel;?>modules/<?=$_REQUEST["view"]?>.js?version=<?= VERSION ?>"></script>
    <?php
    } else {
    ?>
        <script type="text/javascript" src="<?=$ref_rel;?>modules/inicio.js?version=<?= VERSION ?>"></script>
    <?php
    }
    ?>  
	<!-- <script src="assets/js/switcher.js"></script> -->

</body>

    