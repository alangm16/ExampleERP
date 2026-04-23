<?php
require "../../../version.php";
require '../../functions/apicalls.php';
$token = 'c35cdf748af9a64b6e55f59976c2ba8b446';

$SECCIONES = get_secciones($token);

$opts_post = [
  "http" => [
    "method" => "GET",
    "header" =>
    "token: " . $token . " \r\n"
  ]
];
$ref_rel = "./";

?>
<!doctype html>
<html lang="zxx">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/owl.theme.default.min.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/owl.carousel.min.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/fonts/flaticon.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/boxicons.min.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/animate.min.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/meanmenu.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/magnific-popup.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/nice-select.min.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/style.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/responsive.css">
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/theme-dark.css">
  <!-- -------- ESTILOS CUSTOM PARA HEADER, FOOTER E INICIO ------------- -->
  <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/main.css">
  <title>Mondepool</title>
  <link rel="icon" type="image/png" href="<?= $ref_rel; ?>assets/img/favicon.png">
  <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
  <!-- Variables Clever -->
</head>

<body style="margin: 0; padding: 0; overflow-x: hidden; width: 100%; height: 100%;">
  <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
  <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
  <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
  <?php
  require_once("header.php");
  if ($_REQUEST["view"] == "")
    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
  else if (file_exists("modules/" . $_REQUEST["view"] . ".php"))
    include_once "modules/" . $_REQUEST["view"] . ".php";
  else
    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
  if (file_exists("modules/" . $_REQUEST["view"] . ".js"))
    echo '<script type="text/javascript" src="' . $ref_rel . 'modules/' . $_REQUEST["view"] . '.js"></script>';
  require_once("footer.php");
  ?>
  <div class="fixed-whatsapp">
    <a class="icon-fixed" href="<?php echo json_decode($SECCIONES["LANDING"]["no-whatsapp"][0], true)["link"]; ?>" target="_blank" rel="noopener noreferrer">
      <i class='bx bxl-whatsapp'></i>
    </a>
  </div>
  <script src="<?php echo $ref_rel; ?>assets/js/jquery.min.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/bootstrap.bundle.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/owl.carousel.min.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/wow.min.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/meanmenu.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/jquery.magnific-popup.min.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/jquery.nice-select.min.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/jquery.ajaxchimp.min.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/form-validator.min.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/contact-form-script.js"></script>
  <script src="<?php echo $ref_rel; ?>assets/js/custom.js"></script>
  <script>
    //scroll smoth
    $(document).ready(function() {
      var ir_a = $(".desplazar");
      ir_a.click(function(event) {
        event.preventDefault();
        $("body, html").animate({
          scrollTop: $(this.hash).offset().top - 50,
        }, 1000);
      })
    })
  </script>
</body>

</html>