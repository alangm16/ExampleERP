<?php

require '../../functions/apicalls.php';
require "../../functions/apiserver.php";    
$token = '9246a74dbd2d313504a11fcc7f035a81';

$data = array(
    "URL" => getUrl(),
    "MOVIL_PC" => getClientType(),
    "IP" => getRealIpAddr()
);

$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$token." \r\n"
    ]
];

$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver.'/public/website/', false, $context);
$CONTENT = json_decode($response)->data;

    // INICIO
    $texto_inicial = "";
    $nombre_sitio = [];
    $texto = [];
    $titulo = [];
    $mision = "";
    $vision = "";
    $vision_mision_imagenes = [];
        
    foreach($CONTENT->INICIO as $element) {
         // Imprimir el valor del elemento actual
        if ("nombre-sitio" == $element->KEY) {
            array_push($nombre_sitio, $element->VALOR);
        }
        else if ("texto" == $element->KEY) {
            array_push($texto, $element->VALOR);
        }
        else if ("titulo" == $element->KEY) {
            array_push($titulo, $element->VALOR);
        }
        else if ("imagen" == $element->KEY) {
            array_push($vision_mision_imagenes, $element->VALOR);
        }
        else if ("texto-inicial" == $element->KEY) {
            $texto_inicial = $element->VALOR;
        }
        else if ("mision" == $element->KEY) {
            $mision = $element->VALOR;
        }
        else if ("vision" == $element->KEY) {
            $vision = $element->VALOR;
        }
        else if ("boton-parte-I" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_boton_parteI = $link_array['texto'];
            $link_boton_parteI = $link_array['link'];
        }
    }

    //NUESTROS SERVICIOS
    $titulo_servicio = [];
    $descripcion = [];
    $leer_mas = [];
    $iconos = [];

    foreach($CONTENT->SERVICIOS as $element) {
        // Imprimir el valor del elemento actual
        /*
        echo '<pre>';
        print_r($element);
        echo '</pre>';*/
       if ("titulo-servicio" == $element->KEY) {
           array_push($titulo_servicio, $element->VALOR);
       }
       else if ("descripcion" == $element->KEY) {
           array_push($descripcion, $element->VALOR);
       }
       else if ("leer-mas" == $element->KEY) {
           array_push($leer_mas, $element->VALOR);
       }
       else if ("icono" == $element->KEY) {
           array_push($iconos, $element->VALOR);
       }
       else if ("boton-servicios" == $element->KEY) {
        $link = $element->VALOR;
        $link_array = json_decode($link, true);
        $texto_boton_servicios = $link_array['texto'];
        $link_boton_servicios = $link_array['link'];
    }
    }

    //Sistema IPS COSICAL®
    foreach($CONTENT->SISTEMA as $element) {
       if ("sistema-ips" == $element->KEY) {
           $sistema_ips = $element->VALOR;
       }
       else if ("imagen-ips" == $element->KEY) {
           $imagen_ips = $element->VALOR;
       }
    }

    //ESTÁNDARES Y NORMAS
    $imagen_norma = [];
    $texto_norma = [];

    foreach($CONTENT->NORMAS as $element) {
        // Imprimir el valor del elemento actual
        /*
        echo '<pre>';
        print_r($element);
        echo '</pre>';*/
       if ("imagen-norma" == $element->KEY) {
           array_push($imagen_norma, $element->VALOR);
       }
       else if ("texto-norma" == $element->KEY) {
           array_push($texto_norma, $element->VALOR);
       }
       else if ("link-norma" == $element->KEY) {
        $link = $element->VALOR;
        $link_array = json_decode($link, true);
        $link_norma = $link_array['link'];
        }
        else if ("boton-norma" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_boton_normas = $link_array['texto'];
            $link_boton_normas = $link_array['link'];
        }
    }

    //DATOS DE EXPERIENCIA
    $titulo_datos = [];
    $numero_datos = [];

    foreach($CONTENT->EXPERIENCIA as $element) {
       if ("titulo-datos" == $element->KEY) {
           array_push($titulo_datos, $element->VALOR);
       }
       else if ("numero-datos" == $element->KEY) {
           array_push($numero_datos, $element->VALOR);
       }
        else if ("texto-territorio" == $element->KEY) {
            $texto_territorio = $element->VALOR;
        }
        else if ("mapa-territorio" == $element->KEY) {
            $mapa_territorio = $element->VALOR;
        }
    }

    //VENTAJAS DEL SERVICIO
    $titulo_ventajas = [];
    $texto_ventajas = [];
    $texto_mas_ventajas = [];
    $imagen_fondo = [];

    foreach($CONTENT->VENTAJAS as $element) {
       if ("titulo-ventajas" == $element->KEY) {
           array_push($titulo_ventajas, $element->VALOR);
       }
       else if ("texto-ventajas" == $element->KEY) {
           array_push($texto_ventajas, $element->VALOR);
       }
       else if ("texto-mas-ventajas" == $element->KEY) {
           array_push($texto_mas_ventajas, $element->VALOR);
       }
       else if ("imagen-fondo" == $element->KEY) {
        array_push($imagen_fondo, $element->VALOR);
    }
    }

    //CARACTERISTICAS FUNDAMENTALES
    $titulo_caracteristicas = [];
    $texto_caracteristicas = [];
    $icono_caracteristicas = [];

    foreach($CONTENT->CARACTERISTICAS as $element) {
       if ("titulo-caracteristicas" == $element->KEY) {
           array_push($titulo_caracteristicas, $element->VALOR);
       }
       else if ("texto-caracteristicas" == $element->KEY) {
           array_push($texto_caracteristicas, $element->VALOR);
       }
       else if ("icono-caracteristicas" == $element->KEY) {
           array_push($icono_caracteristicas, $element->VALOR);
       }
    }

    //APORTACIONES
    $descripcion_aportaciones = [];
    $leer_mas_aportaciones = [];
    $icono_aportaciones = [];

    foreach($CONTENT->APORTACIONES as $element) {
       if ("descripcion-aportaciones" == $element->KEY) {
           array_push($descripcion_aportaciones, $element->VALOR);
       }
       else if ("leer-mas-aportaciones" == $element->KEY) {
           array_push($leer_mas_aportaciones, $element->VALOR);
       }
       else if ("icono-aportaciones" == $element->KEY) {
           array_push($icono_aportaciones, $element->VALOR);
       }
    }

    //COSICAL TRAINING
    foreach($CONTENT->TRAINING as $element) {
       if ("imagen-training" == $element->KEY) {
           $imagen_training = $element->VALOR;
       }
       else if ("boton-training" == $element->KEY) {
           $link = $element->VALOR;
           $link_array = json_decode($link, true);
           $texto_training = $link_array['texto'];
           $link_training = $link_array['link'];
       }
    }

    //CONTACTANOS
    foreach($CONTENT->CONTACTANOS as $element) {
        if ("texto-eslogan" == $element->KEY) {
            $texto_eslogan = $element->VALOR;
        }
        else if ("link-facebook" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $link_facebook = $link_array['link'];
        }
        else if ("link-twitter" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $link_twitter = $link_array['link'];
        }
        else if ("link-blog" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $link_blog = $link_array['link'];
        }
        else if ("link-youtube" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $link_youtube = $link_array['link'];
        }
        else if ("link-instagram" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $link_instagram = $link_array['link'];
        }
        else if ("link-whatsapp" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $link_whatsapp = $link_array['link'];
        }
        else if ("link-historia" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_historia = $link_array['texto'];
            $link_historia = $link_array['link'];
        }
        else if ("link-servicios" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_servicios = $link_array['texto'];
            $link_servicios = $link_array['link'];
        }
        else if ("link-covid" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_covid = $link_array['texto'];
            $link_covid = $link_array['link'];
        }
        else if ("link-privacidad" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_privacidad = $link_array['texto'];
            $link_privacidad = $link_array['link'];
        }
        else if ("link-email" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_email = $link_array['texto'];
            $link_email = $link_array['link'];
        }
        else if ("link-direccion" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_direccion = $link_array['texto'];
            $link_direccion = $link_array['link'];
        }
        else if ("link-telefono-1" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_telefono_1 = $link_array['texto'];
            $link_telefono_1 = $link_array['link'];
        }
        else if ("link-telefono-2" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_telefono_2 = $link_array['texto'];
            $link_telefono_2 = $link_array['link'];
        }
     }

     //MENÚ
     foreach($CONTENT->INICIO as $element) {
        if ("imagen-logo" == $element->KEY) {
            $imagen_logo = $element->VALOR;
        }
        else if ("link-logo" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $link_logo = $link_array['link'];
        }
        else if ("novedades" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_novedades = $link_array['texto'];
            $link_novedades = $link_array['link'];
        }
        else if ("nuestros-servicios" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_nuestros_servicios = $link_array['texto'];
            $link_nuestros_servicios = $link_array['link'];
        }
        else if ("contactanos" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_contactanos = $link_array['texto'];
            $link_contactanos = $link_array['link'];
        }
        else if ("train" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_train = $link_array['texto'];
            $link_train = $link_array['link'];
        }
        else if ("mipymes" == $element->KEY) {
            $link = $element->VALOR;
            $link_array = json_decode($link, true);
            $texto_mipymes = $link_array['texto'];
            $link_mipymes = $link_array['link'];
        }
    }

?>


<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.min.js"></script>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.1/css/all.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="preload" href="assets/media/07a54048a9278940-s.p.woff2" as="font" crossorigin="" type="font/woff2">
    <link rel="preload" href="assets/media/21ed5661b47f7f6d-s.p.woff2" as="font" crossorigin="" type="font/woff2">
    <link rel="preload" href="assets/media/5b883641122c40da-s.p.woff2" as="font" crossorigin="" type="font/woff2">
    <link rel="preload" href="assets/media/de8143f568375974-s.p.woff2" as="font" crossorigin="" type="font/woff2">
    <link rel="preload" as="image" href="assets/images/logo/logo3.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo4.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo7.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo2.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo8.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo1.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo5.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo3.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo6.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo9.png">
    <link rel="stylesheet" href="assets/css/d831cf3e30695f05.css">
    <!-- <link rel="stylesheet" href="assets/css/vista-movil.css"> -->
    <link rel="preload" as="image" href="assets/images/alldemo/demo11.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo10.png">
    <link rel="preload" as="image" href="assets/images/alldemo/demo12.png">
    <link rel="preload" as="image" href="assets/images/icons/phone2.svg">
    <link rel="preload" as="image" href="assets/images/logo/logo7.png">
    <link rel="preload" as="image" href="assets/images/icons/phone5.svg">
    <link rel="preload" as="image" href="assets/images/icons/email4.svg">
    <link rel="preload" as="image" href="assets/images/icons/location2.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/welcome-img-2.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/ecommers-img.png">
    <link rel="preload" as="image" href="assets/images/elementor/elementor7.png">
    <link rel="preload" as="image" href="assets/images/elementor/elementor8.png">
    <link rel="preload" as="image" href="assets/images/elementor/elementor8.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/about3-img.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/about4-img.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/about5-img.png">
    <link rel="preload" as="image" href="assets/images/elementor/elementor9.png">
    <link rel="preload" as="image" href="assets/images/icons/icon2.svg">
    <link rel="preload" as="image" href="assets/images/icons/icon1.svg">
    <link rel="preload" as="image" href="assets/images/icons/icon3.svg">
    <link rel="preload" as="image" href="assets/images/icons/icon4.png">
    <link rel="preload" as="image" href="assets/images/icons/icon5.png">
    <link rel="preload" as="image" href="assets/images/icons/icon6.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/company-img1.png">
    <link rel="preload" as="image" href="assets/images/elementor/elementor10.png">
    <link rel="preload" as="image" href="assets/images/icons/client1.svg">
    <link rel="preload" as="image" href="assets/images/icons/client2.svg">
    <link rel="preload" as="image" href="assets/images/icons/client3.svg">
    <link rel="preload" as="image" href="assets/images/sectionimg/case-img1.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/case-img2.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/case-img3.png">
    <link rel="preload" as="image" href="assets/images/elementor/elementor11.png">
    <link rel="preload" as="image" href="assets/images/icons/quito1.svg">
    <link rel="preload" as="image" href="assets/images/sectionimg/testomonial1.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/testimonial2.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/testimonial3.png">
    <link rel="preload" as="image" href="assets/images/sectionimg/blog2-img.png">
    <link rel="preload" as="image" href="assets/images/icons/daterange1.png">
    <link rel="preload" as="image" href="assets/images/icons/daterane.png">
    <link rel="preload" as="image" href="assets/images/icons/clock1.svg">
    <link rel="preload" as="image" href="assets/images/icons/phone4.svg">
    <link rel="preload" as="image" href="assets/images/icons/email3.svg">
    <link rel="preload" as="image" href="assets/images/elementor/elementor12.png">
    <link rel="preload" as="image" href="assets/images/elementor/elementor13.png">
    <link rel="preload" as="image" href="assets/images/logo/logo4.png">
    <link rel="preload" as="image" href="assets/images/icons/location3.svg">
    <link rel="preload" as="image" href="assets/images/elementor/elementor14.png">
    <link rel="preload" as="image" href="assets/images/logo/logos11.png">
    <title>Cosical</title>
    <meta name="description" content="Acompañamiento de confianza, con visión global de negocio">
    <link rel="icon" href="/favicon.ico" type="image/x-icon" sizes="16x16">
    <meta name="next-size-adjust">
    <script src="assets/chunks/polyfills-c67a75d1b6f99dc8.js" crossorigin="" nomodule=""></script>
    <link rel="preload" href="assets/css/0f9f4fd29e0d7902.css" as="style" crossorigin="">

    <link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>

    <?php 
        $domain_to_track = 'cosical.com.mx'; 
        $owa_site_id = ''; 
        $matomo_site_id = '27'; 
        include "../../functions/clever-analytics-tags.php"; 
    ?>
</head>

<body>
    <?php
    require_once("./header.php");
    ?>

    <?php
    require_once("./header-mobile.php");
    ?>

    <?php
    if ($_REQUEST["view"] == "")
        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
    else if (file_exists("modules/" . $_REQUEST["view"] . ".php"))
        include_once "modules/" . $_REQUEST["view"] . ".php";
    else
        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
    ?>

    <?php
    require_once("./footer.php");
    ?>
</body>

</html>