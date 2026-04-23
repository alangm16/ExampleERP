<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    $token = '79e9f88b3e011e791d357b7a51809bfbc04';
    session_start(); 
    $dos_niveles = array("proyecto","crear-acta","acta","crear-formato");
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
	<title>Le Consultoría</title>
	<meta charset="utf-8">
	<!--[if IE]>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<![endif]-->
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">

     <!-- Favicons-->
     <link rel="shortcut icon" href="<?=$ref_rel;?>assets/images/LOGOLEConsultores.svg" type="<?=$ref_rel;?>assets/images/x-icon">
    <link rel="apple-touch-icon" type="<?=$ref_rel;?>assets/image/x-icon" href="<?=$ref_rel;?>assets/img/apple-touch-icon-57x57-precomposed.png">
    <link rel="apple-touch-icon" type="<?=$ref_rel;?>assets/image/x-icon" sizes="72x72" href="<?=$ref_rel;?>assets/img/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon" type="<?=$ref_rel;?>assets/image/x-icon" sizes="114x114" href="<?=$ref_rel;?>assets/img/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon" type="<?=$ref_rel;?>assets/image/x-icon" sizes="144x144" href="<?=$ref_rel;?>assets/img/apple-touch-icon-144x144-precomposed.png">

    <!-- GOOGLE WEB FONT -->
	<link href="0-original/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="<?=$ref_rel;?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?=$ref_rel;?>assets/css/style.css" rel="stylesheet">
	<link href="<?=$ref_rel;?>assets/css/menu.css" rel="stylesheet">
	<link href="<?=$ref_rel;?>assets/css/vendors.min.css" rel="stylesheet">
	<link href="<?=$ref_rel;?>assets/css/icon_fonts/css/all_icons.min.css" rel="stylesheet">
	<link href="<?=$ref_rel;?>assets/css/skins/square/grey.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" rel="stylesheet">

    <!-- YOUR CUSTOM CSS -->
    <link href="<?=$ref_rel;?>assets/css/custom.css" rel="stylesheet">
	
	<script src="<?=$ref_rel;?>assets/js/modernizr.js"></script>
	<!-- Modernizr -->
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.js"></script>
    <script src="<?=$ref_rel;?>assets/js/jquery-3.5.1.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/print.js"></script> 
    <script>
        <?php echo 'var global_token = "'.$token.'";'; ?>
    </script>
</head>
<body>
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
       
	<!-- /main -->
            <?php
                require "footer.php";
            ?>
                <!-- COMMON SCRIPTS -->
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
    <script src="<?=$ref_rel;?>assets/js/common_scripts.min.js"></script>
	<script src="<?=$ref_rel;?>assets/js/menu.js"></script>
	<script src="<?=$ref_rel;?>assets/js/main.js"></script>
	<script src="<?=$ref_rel;?>assets/js/wizard_func_multiple_branch.js"></script>
</body>

    