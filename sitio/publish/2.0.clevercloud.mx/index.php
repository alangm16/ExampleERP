<?php
	require '../../functions/apicalls.php';
	require "../../functions/apiserver.php";
	$token = '66a6f375fc43833bcbc53c6783a183bf550';



	$SECCIONES = get_secciones($token);

	$opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];

    $context_post = stream_context_create($opts_post);

    $id_articulo = $_REQUEST["permalink"]; 
    $response = file_get_contents($global_apiserver.'/public/blog/articulo/?articulo='.$id_articulo, false, $context_post);
    $ARTICULO = json_decode($response)->data;
    
    $dos_niveles = array("articulo");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }

    $languages = [
        "es" => 0,
        "en" => 1
    ];

    $lang = $languages["es"];

    if (isset($_GET['lang'])) {
        $option = $_GET['lang'];
        if ($option == "en") {
            $lang = $languages["en"];
        }
    }

    function translate($str) {
        global $lang;
        $arr = explode('###', $str);
        if(count($arr) == 1) return $arr[0];
        return $arr[$lang];
    }
?>

<!DOCTYPE html>
<html lang="<?php echo array_keys($languages)[$lang]; ?>">

<head>
    <!-- Required Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    

    <?php if ($_REQUEST["view"] == "articulo"): ?>
        <title><?php echo $ARTICULO->TITULO_ARTICULO; ?></title>
        <meta name="description" content="<?php echo $ARTICULO->RESUMEN; ?>">
        <meta name="keywords" content="<?php echo $ARTICULO->ETIQUETAS; ?>">
        <meta name="author" content="<?php echo $ARTICULO->AUTOR_ARTICULO; ?>" />
        <meta name="date" content="<?php echo $fecha_con_formato; ?>" />


        <meta property="og:type" content="article" />
        <meta property="og:title" content="<?php echo $ARTICULO->TITULO_ARTICULO; ?>" />
        <meta property="og:description" content="<?php echo $ARTICULO->RESUMEN; ?>" />
        <meta property="og:image" content="<?php echo $global_public_repo . '/' . $ARTICULO->IMAGEN; ?>" />
        <meta property="og:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>" />
        <meta property="og:site_name" content="Clever Cloud" />

        <meta name="twitter:card" content="photo">
        <meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>">
        <meta name="twitter:title" content="<?php echo $ARTICULO->TITULO_ARTICULO; ?>">
        <meta name="twitter:description" content="<?php echo $ARTICULO->RESUMEN; ?>">
        <meta name="twitter:image" content="<?php echo $global_public_repo . '/' . $ARTICULO->IMAGEN; ?>">
    <?php endif; ?>

    <?php if ($_REQUEST["view"] != "articulo"): ?>
        <title>Clever Cloud - Tecnología para tu negocio</title>
        <meta name="description" content="Aprovecha la tecnología cómo motor de cambio para hacer crecer tu empresa, incrementar ingresos y reducir costos.">

        <meta property="og:type" content="article" />
        <meta property="og:title" content="Clever Cloud MX" />
        <meta property="og:description" content="Aprovecha la tecnología digita cómo motor de cambio para hacer crecer tu empresa, incrementar ingresos y reducir costos." />
        <meta property="og:image" content="<?php echo $ref_rel;?>assets/img/clever/clever-logo.png" />
        <meta property="og:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>" />
        <meta property="og:site_name" content="Clever Cloud MX" />

        <meta name="twitter:card" content="photo">
        <meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>   ">
        <meta name="twitter:title" content="Clever Cloud MX">
        <meta name="twitter:description" content="Aprovecha la tecnología digita cómo motor de cambio para hacer crecer tu empresa, incrementar ingresos y reducir costos.">
        <meta name="twitter:image" content="<?php echo $ref_rel;?>assets/img/clever/clever-logo.png">
    <?php endif; ?>

    <link rel="icon" type="image/png" href="<?php echo $ref_rel;?>assets/img/clever/clever-logo.png">

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/app.css">
    <!-- Theme CSS -->
    <!-- <link id="theme-sheet" rel="stylesheet" href="assets/css/core.css"> -->
    <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/orange.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $ref_rel;?>assets/css/custom.css">
    

    <script src="<?php echo $global_sitio_server;?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.min.js"></script>
    <script src="<?php echo $global_sitio_server;?>/functions/sweetalert2.all.min.js"></script>

    <script async src="//www.instagram.com/embed.js"></script>

    <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>

    <script async src="https://www.tiktok.com/embed.js"></script>

    <script>
        <?php echo 'const global_token = "' . $token . '";'; ?>
        <?php echo 'const global_public_repo = "' . $global_public_repo . '";'; ?>
        <?php echo 'var global_apiserver = "' . $global_apiserver . '";'; ?>
    </script>
    <!-- Meta Pixel Code -->
        <script>
            ! function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '582046848810425');
            fbq('track', 'PageView');
            <?php if ($_REQUEST["view"] == "gracias-por-tu-mensaje"): ?>
                fbq('track', 'CompleteRegistration');
            <?php endif; ?>
        </script>
        <noscript>
            <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=582046848810425&ev=PageView&noscript=1" />
        </noscript>
    <!-- End Meta Pixel Code -->

    <?php 
        $domain_to_track = 'clevercloud.mx'; 
        $owa_site_id = 'fb473b0e499c3c4f63f2909416efab5d'; 
        $matomo_site_id = '6'; 
        include "../../functions/clever-analytics-tags.php"; 
    ?>

</head>

<body class="is-theme-core">
    <div class="pageloader"></div>
    <div class="infraloader is-active"></div>
    <?php
        if ($_REQUEST["view"] == "")
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        else if (file_exists("modules/".$_REQUEST["view"].".php"))
            include_once "modules/".$_REQUEST["view"].".php";
        else
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
    ?>
    <script src="<?php echo $ref_rel;?>assets/js/app.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/core.js"></script>
    <script src="<?php echo $ref_rel;?>modules/inicio.js"></script>
    <!--<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>-->
    <script src="https://cdn.rawgit.com/mburakerman/prognroll/master/src/prognroll.js"></script>

</body>

<script>
    $("body").prognroll({
        //Altura de la barra de progreso
        height: 8,        
        //Color de la barra de progreso
        color: "#e89632",
        // Si queremos añadir una barra de progreso a una capa ponemos el valor true
        custom: false     
    });
    </script>

</html>