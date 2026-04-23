<?php
	require '../../functions/apicalls.php';
	require "../../functions/apiserver.php";
	$token = '65bfb2709793d0f259a96bf3227b822db69';

	$SECCIONES = get_secciones($token);

	// var_dump($SECCIONES);

	$opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];

    $context_post = stream_context_create($opts_post);

    $ref_rel = "./";
	if ($_REQUEST["view"] == "producto") {
        $ref_rel = "../";
    }
?>

<!DOCTYPE html>
<html class="wide wow-animation" lang="es">
	<head>
		<title>SMART ENERGY & LIGHTING SOLUTIONS</title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<script src="../../cdn-cgi/apps/head/3ts2ksMwXvKRuG480KNifJ2_JNM.js"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
		<link rel="icon" href="<?php echo $ref_rel;?>images/favicon.svg" type="image/x-icon">
		<link rel="stylesheet" type="text/css" href="../../css2.css?family=Gothic+A1:wght@300;400;500;700&amp;family=Trispace:wght@300&amp;display=swap">
		<link rel="stylesheet" href="<?php echo $ref_rel;?>css/bootstrap.css">
		<link rel="stylesheet" href="<?php echo $ref_rel;?>css/fonts.css">
		<link rel="stylesheet" href="<?php echo $ref_rel;?>css/style.css">
		<link rel="stylesheet" href="<?php echo $ref_rel;?>css/selssa.css">
		<style>.ie-panel{display: none;background: #212121;padding: 10px 0;box-shadow: 3px 3px 5px 0 rgba(0,0,0,.3);clear: both;text-align:center;position: relative;z-index: 1;} html.ie-10 .ie-panel, html.lt-ie-10 .ie-panel {display: block;}</style>
		<?php include "../../functions/clever-analytics-tags.php"; ?>
		<script>
			<?php echo 'var global_token = "' . $token . '";'; ?>
            <?php echo 'var global_public_repo = "' . $global_public_repo . '";'; ?>
        </script>
		<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
		<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
		<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
		<script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
	</head>
	<body>

		<?php
            require_once ("header.php");
            if ($_REQUEST["view"] == "")
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            else if (file_exists("modules/".$_REQUEST["view"].".php"))
                include_once "modules/".$_REQUEST["view"].".php";
            else
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            require_once ("footer.php");
        ?>

		<script src="<?php echo $ref_rel;?>js/core.min.js"></script>
		<script src="<?php echo $ref_rel;?>js/script.js"></script>
		<?php
			if ($_REQUEST["view"] != "" && file_exists("modules/".$_REQUEST["view"].".js"))
				echo '<script src="modules/'.$_REQUEST["view"].'.js"></script>';
		?>
	</body>
</html>