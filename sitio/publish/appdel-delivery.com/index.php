<?php
  require "../../../version.php";
  require '../../functions/apicalls.php';    
    
  $token = '9d7d42da1e4029328f1e74996491ae4b9a0';
  // $SECCIONES = get_secciones($token);

  session_start(); 
  // $dos_niveles = array("inicio");
  $ref_rel = "./";
?>

<!DOCTYPE html>
<html lang="zxx">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delicheck</title>
  <link rel="icon" href="<?= $ref_rel; ?>assets/img/fav-icon.png">
	<!-- CSS only -->
	<link href="<?= $ref_rel; ?>assets/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
	<!-- owl carousel -->
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/owl.carousel.min.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/owl.theme.default.min.css">
  <!-- nice-select -->
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/nice-select.css">
  <!-- aos -->
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/aos.css">
  <!-- style -->
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/style.css">
  <!-- responsive -->
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/responsive.css">
	<!-- color -->
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/color.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/custom.css">

	<!-- Font Awesome 5 -->
	<script src="<?= $ref_rel; ?>assets/27a041baf1.js" crossorigin="anonymous"></script>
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
<body class="menu-layer">
  <?php 
    require "header.php";
    if ($_REQUEST["view"] == "") {
      ?><script type="text/javascript">window.location.replace("<?=$ref_rel;?>inicio");</script><?php
    }else if (file_exists("modules/".$_REQUEST["view"].".php")){
      require "modules/".$_REQUEST["view"].".php";
    } else {
    ?><script type="text/javascript">window.location.replace("<?=$ref_rel;?>inicio");</script><?php
    }
    require "footer.php";
    ?>

	<!-- bootstrap -->
	<script src="<?= $ref_rel; ?>assets/js/bootstrap.bundle.min.js" integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2" crossorigin="anonymous"></script>
	<!-- jQuery -->
	<script src="<?= $ref_rel; ?>assets/js/jquery-3.6.0.min.js"></script>
	<script src="<?= $ref_rel; ?>assets/js/jquery.nice-select.min.js"></script>
	<!-- owl.carousel -->
	<script src="<?= $ref_rel; ?>assets/js/owl.carousel.min.js"></script>
	<!-- aos -->
	<script src="<?= $ref_rel; ?>assets/js/aos.js"></script>
	<!-- custom -->
	<script src="<?= $ref_rel; ?>assets/js/custom.js"></script>

</body>
</html>