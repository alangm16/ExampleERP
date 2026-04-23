<?php
    require "../../../version.php";
    require "../../functions/apiserver.php";
    require '../../functions/apicalls.php';
    $token = 'e0138f6b36f74690e4acf6e672c52118bf9';
    $opts_get = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$token." \r\n"
        ]
    ];
    $context = stream_context_create($opts_get);

    $dos_niveles = array("articulo");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }
    setlocale(LC_TIME, 'es_MX.UTF-8');
    date_default_timezone_set('America/Mexico_City');
// ========== GET CONTENT AND SECCIONES =================
    $response = file_get_contents($global_apiserver.'/public/website/secciones_nuevo/', false, $context);
    $CONTENT = json_decode($response)->data;
    // var_dump($CONTENT);
    $SECCIONES = [];
    foreach ($CONTENT as $key => $value) {
        // print_r($key);
        $aux_row = [];
        foreach($CONTENT->$key as $element) {
            if (array_key_exists($element->KEY, $aux_row)) {
                array_push($aux_row[$element->KEY], $element->VALOR);
                if(isset($element->TIPO)) {
                    if(!isset($aux_row[$element->KEY."_TIPO"])) {
                        $aux_row[$element->KEY."_TIPO"] = [];
                    }
                    array_push($aux_row[$element->KEY."_TIPO"], $element->TIPO);
                }
                if(isset($element->TAMANO)) {
                    if(!isset($aux_row[$element->KEY."_TAMANO"])) {
                        $aux_row[$element->KEY."_TAMANO"] = [];
                    }
                    array_push($aux_row[$element->KEY."_TAMANO"], $element->TAMANO);
                }
                if(isset($element->COLOR)) {
                    if(!isset($aux_row[$element->KEY."_COLOR"])) {
                        $aux_row[$element->KEY."_COLOR"] = [];
                    }
                    array_push($aux_row[$element->KEY."_COLOR"], $element->COLOR);
                }
            }
            else{
                $aux_row[$element->KEY] = [$element->VALOR];
                if(isset($element->TIPO)) {
                    $aux_row[$element->KEY."_TIPO"] = [$element->TIPO];
                }
                if(isset($element->TAMANO)) {
                    $aux_row[$element->KEY."_TAMANO"] = [$element->TAMANO];
                }
                if(isset($element->COLOR)) {
                    $aux_row[$element->KEY."_COLOR"] = [$element->COLOR];
                }
            } 
        }
        if (array_key_exists($key, $SECCIONES)) {
            array_push($SECCIONES[$key], $aux_row);
        }
        else {
            $SECCIONES[$key] = $aux_row;
        }
    }

// ========== GET ARTICULOS CON SECCIONES =================
    $response = file_get_contents($global_apiserver.'/public/blog/articulos/', false, $context);
    $ARTICULOS = json_decode($response)->data;
    if ($_REQUEST["view"] == "articulo") {
        $id_articulo = $_REQUEST["id"]; 
        $response = file_get_contents($global_apiserver.'/public/blog/articulo/secciones/?articulo='.$id_articulo, false, $context);
        $SECCIONES_ARTICULO = json_decode($response)->data;
        // var_dump($global_apiserver.'/public/blog/articulo/secciones/?articulo='.$id_articulo);
        $response = file_get_contents($global_apiserver.'/public/blog/articulo/?articulo='.$id_articulo, false, $context);
        $ARTICULO = json_decode($response)->data;
        $fecha_con_formato = date("d/m/Y", strtotime($ARTICULO->FECHA_CREACION));
        $url = "https://".$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"];
        //$url = preg_split("/[0-9]{1,2,3,4}/", $url);
        $url = preg_split("/id=/", $url);
        $url[0] .= "id=".$id;
        //echo "<script>alert('".$url[0]."');</script>";
    }

    $domain_to_track = 'mndquality.com';
    $owa_site_id = 'e4fc754fafe6788273c2591e06eea052';
    $matomo_site_id = '4';
    include "../../functions/clever-analytics-tags.php";
?>

<!DOCTYPE html>
<html dir="ltr" lang="es">

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/bootstrap.css" type="text/css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/style.css" type="text/css">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/dark.css" type="text/css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/font-icons.css" type="text/css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/animate.css" type="text/css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" type="text/css">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/components/bs-switches.css" type="text/css">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/custom.css" type="text/css">
    <meta name='viewport' content='initial-scale=1, viewport-fit=cover'>

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/colors.php.css?color=FE9603" type="text/css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/demos/seo/css/fonts.css" type="text/css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/demos/seo/seo.css" type="text/css">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/owl.theme.default.min.css" type="text/css">

    <link rel="stylesheet" href="<?php echo $ref_rel; ?>/css/mndquality.css?version=<?= VERSION ?>" type="text/css">
    <!-- Google tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-159301718-1">
    </script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-159301718-1');
    </script>
        

    <script>
        <?php echo 'const global_token = "'.$token.'";'; ?>
    </script>
    <?php include "../../functions/clever-analytics-tags.php"; ?>
</head>

<body class="stretched">
    <?php
        //var_dump($global_apiserver);
        require_once ("header.php");
        if ($_REQUEST["view"] == "")
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        else if (file_exists("modules/".$_REQUEST["view"].".php"))
            include_once "modules/".$_REQUEST["view"].".php";
        else
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        require_once ("footer.php");
    ?>

    <script src="<?php echo $ref_rel; ?>/js/jquery.js"></script>
    <script src="<?php echo $ref_rel; ?>/js/plugins.min.js"></script>
    <script src="<?php echo $ref_rel; ?>/js/owl.carousel.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>


    <?php
    if ($_REQUEST["view"] == "") {
    ?>
        <script type="text/javascript" src="<?=$ref_rel;?>modules/inicio.js"></script>
    <?php
    } else if (file_exists("modules/".$_REQUEST["view"].".js")){
    ?>
        <script type="text/javascript" src="<?=$ref_rel;?>modules/<?=$_REQUEST["view"]?>.js?version=<?= VERSION ?>"></script>
    <?php
    } else if (file_exists("modules/".$_REQUEST["view"]."-module.js")){
    ?>
        <script type="module" src="<?=$ref_rel;?>modules/<?=$_REQUEST["view"]?>-module.js?version=<?= VERSION ?>"></script>
    <?php
    } else {
    ?>
        <script type="text/javascript" src="<?=$ref_rel;?>modules/inicio.js?version=<?= VERSION ?>"></script>
    <?php
    }
    ?>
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
        <meta property="og:site_name" content="MND Quality" />

        <meta name="twitter:card" content="photo">
        <meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>">
        <meta name="twitter:title" content="<?php echo $ARTICULO->TITULO_ARTICULO; ?>">
        <meta name="twitter:description" content="<?php echo $ARTICULO->RESUMEN; ?>">
        <meta name="twitter:image" content="<?php echo $global_public_repo . '/' . $ARTICULO->IMAGEN; ?>">

        <?php endif; ?>
        <?php if ($_REQUEST["view"] != "articulo"): ?>
            <title>MND QS S. de R.L. de C.V. | MND Quality Sorting Services</title>
            <meta property="og:type" content="article" />
            <meta property="og:title" content="MND Quality Sorting Services" />
            <meta property="og:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>" />
            <meta property="og:site_name" content="MND Quality Sorting Services" />
            <meta name="twitter:card" content="photo">
            <meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>">
        <?php endif; ?>
    <div id="gotoTop" class="icon-angle-up"></div>
    <!-- Main Particles Js
    ============================================= -->
    <script src="js/particles/particles.min.js"></script>
    <script src="js/particles/particles-line.js"></script><!-- Particles Line -->
    <script src="js/components/moment.js"></script>
    <div class="whatsapp-fixed">
        <a class="whatsapp-fixed-a" href="https://wa.me/528126889387" target="_blank">
            <i class="icon-whatsapp"></i>
        </a>
    </div>
    <script>
        $('#gotoTop').on("click",function() {
            $('html, body').animate({scrollTop:0}, 'slow');
        });
    </script>
    
</body>
</html>