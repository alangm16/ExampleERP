<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';    
    
    $token = 'ce03dbafa54256b750852127713aeb3d756';
    $SECCIONES = get_secciones($token);

    session_start(); 
    $dos_niveles = array("inicio");
    $ref_rel = "./";
    // if (in_array($_REQUEST["view"], $dos_niveles)) {
    //     $ref_rel = "../";
    // }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    <!-- TITLE -->
    <title>Ana Polanco</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="shortcut icon" href="./assets/images/favicon.png">
    <meta name="description" content="Departamentos Amueblados en la zona de Polanco, Ciudad de México">
    <meta name="keywords" content="Ana Polanco, Ana, Departamentos Amueblados, Renta, AirBnb, Booking, Expedia, Suites, Departamentos de Lujo, Polanco, CDMX, Ciudad de México, México, Reservas, Bedroom, Apartment, Hospedaje, Coworking, Coworking Polanco, Gym, Gym Polanco, Terraza, Terrazas, Terrace, Polanquito, Chapultepec, Lomas, Lomas de Chapultepec, Renta, Ejecutivo, Book, Book Now, Centro Historico, Angel de la Independencia, Paseo de la Reforma, Auditorio Nacional, Hotel, Hotel de Lujo, Hotel México, Hotel Polanco, Renta de Cuartos, Cuartos en Renta, Habitaciones, Habitación de Lujo, Hotel Price, Negocios, Downtown, Travel Mexico, Best Hotel, Best Airbnb" />

    <!-- INICIA: GOOGLE META TAG -->
    <script type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "scshh0u0ym");
    </script>
    <!-- TERMINA: GOOGLE META TAG -->

    <!-- GOOGLE FONT -->
    <link href="../../../css.css?family=Hind:400,300,500,600%7cMontserrat:400,700" rel='stylesheet' type='text/css'>
    <link href="../../../css-1.css?family=Hind:300,400,500,600,700" rel="stylesheet">

    <!-- CSS LIBRARY -->
    <link rel="stylesheet" type="text/css" href="./assets/css/lib/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/lib/font-lotusicon.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/lib/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/lib/owl.carousel.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/lib/jquery-ui.min.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/lib/magnific-popup.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/lib/settings.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/lib/bootstrap-select.min.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/helper.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/custom.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/responsive.css">

    <!-- MAIN STYLE -->
    <link rel="stylesheet" type="text/css" href="./assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/inicio-2.css">

    <!--[if lt IE 9]>
    <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></>
    <script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
    <![endif]-->

    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 

    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 

    <script>

        <?php echo 'var global_token = "'.$global_token.'";'; ?>

    </script>

    <?php 
        $domain_to_track = 'ana-polanco.com'; 
        $owa_site_id = '106876aa2b5369ee8ad20b59ef129e0a'; 
        $matomo_site_id = '7'; 
        include "../../functions/clever-analytics-tags.php"; 
    ?>
</head>

<div id="page-wrap" class="bg-white-2">
    <?php
        require "header.php";
    ?>
    <?php if ($_REQUEST["view"] == "") {?>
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
    <div class="icon-fixed">
      <a class="fixed-whatsapp" href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["whatsapp-contacto"][0], true)["link"]; ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-whatsapp"></i></a>
    </div>
    <?php require "footer.php";?>
</div>

<!-- LOAD JQUERY -->
<script data-cfasync="false" src="../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="text/javascript" src="./assets/js/lib/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="./assets/js/lib/jquery-ui.min.js"></script>
<script type="text/javascript" src="./assets/js/lib/bootstrap.min.js"></script>
<script type="text/javascript" src="./assets/js/lib/bootstrap-select.js"></script>
<script src="../../../maps/api/js?key=AIzaSyAb2lfsiytHD7rMhBaAvJz2CKhk05uiIuE"></script>
<script type="text/javascript" src="./assets/js/lib/jquery.themepunch.revolution.min.js"></script>
<script type="text/javascript" src="./assets/js/lib/jquery.themepunch.tools.min.js"></script>
<script type="text/javascript" src="./assets/js/lib/owl.carousel.js"></script>
<script type="text/javascript" src="./assets/js/lib/jquery.appear.min.js"></script>
<script type="text/javascript" src="./assets/js/lib/jquery.countTo.js"></script>
<script type="text/javascript" src="./assets/js/lib/jquery.countdown.min.js"></script>
<script type="text/javascript" src="./assets/js/lib/jquery.parallax-1.1.3.js"></script>
<script type="text/javascript" src="./assets/js/lib/jquery.magnific-popup.min.js"></script>
<script type="text/javascript" src="./assets/js/lib/SmoothScroll.js"></script>
<!-- validate -->
<script type="text/javascript" src="./assets/js/lib/jquery.form.min.js"></script>
<script type="text/javascript" src="./assets/js/lib/jquery.validate.min.js"></script>
<!-- Custom jQuery -->
<script type="text/javascript" src="./assets/js/scripts.js"></script>
<script>
	new SmoothScroll('a[href*="#room"]',{
    speed: 800,
	  speedAsDuration: true
  });
	new SmoothScroll('a[href*="#blog"]',{
    speed: 800,
	  speedAsDuration: true
  });
	new SmoothScroll('a[href*="#amenitie"]',{
    speed: 800,
	  speedAsDuration: true
  });
	new SmoothScroll('a[href*="#contact"]',{
    speed: 800,
	  speedAsDuration: true
  });
</script>

</html>