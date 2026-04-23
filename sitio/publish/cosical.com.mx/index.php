<?php

// error_reporting(E_ALL);
// ini_set("display_errors",1);
require '../../functions/apicalls.php';
require "../../functions/apiserver.php";    
$token = '9246a74dbd2d313504a11fcc7f035a81';

/*function checkDevice() {
    // checkDevice() : checks if user device is phone, tablet, or desktop
    // RETURNS 0 for desktop, 1 for mobile, 2 for tablets
  if (is_numeric(strpos(strtolower($_SERVER['HTTP_USER_AGENT']), "mobile"))) {
    return is_numeric(strpos(strtolower($_SERVER['HTTP_USER_AGENT']), "tablet")) ? 2 : 1 ;
  } else {
    return 0;
  }
}

function getClientType(){
    $deviceType = checkDevice();
    if ($deviceType==0) {
      return "DESKTOP";
    } else if ($deviceType==1) {
      return "MOBILE";
    } else {
      return "TABLET";
    }
}

function getRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

function getUrl(){
    // return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    return $_SERVER[REQUEST_URI];
} */

$data = array(
    "URL" => getUrl(),
    "MOVIL_PC" => getClientType(),
    "IP" => getRealIpAddr()
);
$opts = [
    "http" => [
        "method" => "POST",
        "header" => 
            "token: ".$token." \r\n",
        'content' => json_encode($data) 
    ]
];
$context = stream_context_create($opts);
$r = file_get_contents($global_apiserver.'/public/website/visita/', false, $context);
// var_dump($r);
// die();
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
// var_dump($CONTENT);

$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$token." \r\n"
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver.'/public/website/instagram/', false, $context);
$INSTAGRAM = json_decode($response)->data;



    // CARRUSEL
    $titulo_carrusel = [];
    $text_carrusel = [];
    $imagen_carrusel = [];
    $link_carrusel = [];
    foreach($CONTENT->CARRUSEL as $element) {
        if ("titulo-carrusel" == $element->KEY) {
            array_push($titulo_carrusel, $element->VALOR);
        }
        else if ("texto-carrusel" == $element->KEY) {
            array_push($text_carrusel, $element->VALOR);
        }
        else if ("imagen-carrusel" == $element->KEY) {
            array_push($imagen_carrusel, $element->VALOR);
        } 
        else if ("link-carrusel" == $element->KEY) {
            array_push($link_carrusel, json_decode($element->VALOR));
        }
    }

    // GENERAL
    $link_externo_navbar = [];
    $link_principal = [];
    foreach($CONTENT->GENERAL as $element) {
        if ("link-externo" == $element->KEY) {
            array_push($link_externo_navbar, $element->VALOR);
        }
        if ("link-principal" == $element->KEY) {
            array_push($link_principal, json_decode($element->VALOR));
        }
        else if ("texto-horarios" == $element->KEY){
            $texto_horarios = $element->VALOR;
        }
        else if ("texto-telefono" == $element->KEY){
            $texto_telefono = $element->VALOR;
        }
        else if ("texto-whatsapp" == $element->KEY){
            $texto_whatsapp = $element->VALOR;
        }
        else if ("link-facebook" == $element->KEY){
            $link_facebook = $element->VALOR;
        }
        else if ("link-twitter" == $element->KEY){
            $link_twitter = $element->VALOR;
        }
        else if ("link-instagram" == $element->KEY){
            $link_instagram = $element->VALOR;
        }
        else if ("link-youtube" == $element->KEY){
            $link_youtube = $element->VALOR;
        }
    }

    // NOSOTROS
    $nosotros_slogan = "";
    $nosotros_titulos = [];
    $nosotros_textos = [];
    $nosotros_imagenes = [];
    $nosotros_links = [];
    foreach($CONTENT->NOSOTROS as $element) {
        if ("subtitulo-nosotros" == $element->KEY) {
            $nosotros_slogan = $element->VALOR;
        }
        else if ("titulo-pilar-nosotros" == $element->KEY){
            array_push($nosotros_titulos, $element->VALOR);
        }
        else if ("texto-pilar-nosotros" == $element->KEY){
            array_push($nosotros_textos, $element->VALOR);
        }
        else if ("imagen-pilar-nosotros" == $element->KEY){
            array_push($nosotros_imagenes, $element->VALOR);
        }
        else if ("link-pilar-nosotros" == $element->KEY){
            array_push($nosotros_links, json_decode($element->VALOR));
        }
    }


    // SERVICIOS
    $servicios_slogan = "";
    $servicios_titulos = [];
    $servicios_links = [];
    foreach($CONTENT->SERVICIOS as $element) {
        if ("subtitulo-servicios" == $element->KEY) {
            $servicios_slogan = $element->VALOR;
        }
        else if ("text-servicios" == $element->KEY){
            array_push($servicios_titulos, $element->VALOR);
        }
        else if ("link-servicios" == $element->KEY){
            array_push($servicios_links, $element->VALOR);
        }
    }


    // NOTICIAS
    foreach($CONTENT->NOTICIAS as $element) {
        if ("noticias-principal" == $element->KEY) {
            $noticias_principal = $element->VALOR;
        }
        else if ("noticias-secundario" == $element->KEY) {
            $noticias_secundario = $element->VALOR;
        }
        else if ("noticias-infografia" == $element->KEY) {
            $noticias_infografia = $element->VALOR;
        }
        else if ("link-noticias" == $element->KEY) {
            $noticias_link = json_decode($element->VALOR);
        }
        
    }


    // NUMERALIA
    $numeralia_textos = [];
    foreach($CONTENT->NUMERALIA as $element) {
        if ("texto-numeralia" == $element->KEY) {
            array_push($numeralia_textos, $element->VALOR);
        }
        
    }


    // VENTAJAS
    $ventajas_textos = [];
    $ventajas_imagenes = [];
    foreach($CONTENT->VENTAJAS as $element) {
        if ("texto-ventajas" == $element->KEY) {
            array_push($ventajas_textos, $element->VALOR);
        }
        else if ("imagen-ventajas" == $element->KEY) {
            array_push($ventajas_imagenes, $element->VALOR);
        }
        
    }


    // PARTNERS
    $partner_imagenes = [];
    $partner_links = [];
    foreach($CONTENT->PARTNERS as $element) {
        if ("imagen-partner" == $element->KEY) {
            array_push($partner_imagenes, $element->VALOR);
        }
        else if ("link-partner" == $element->KEY) {
            array_push($partner_links, $element->VALOR);
        }
    }
    




    // var_dump($titulo_carrusel);
    // print_r("<br>");
?>

<!DOCTYPE html>
<html lang=zxx>
<title>COSICAL</title>
<meta charset=UTF-8>
<link href="" rel="shortcut icon">
<meta content="width=device-width,initial-scale=1,maximum-scale=1" name=viewport>
<link href=css/bootstrap.min.css rel=stylesheet>
<link href=css/font-awesome.css rel=stylesheet>
<link href=css/icomoon.css rel=stylesheet>
<link href=css/pogo-slider.min.css rel=stylesheet>
<link href=css/slider.css rel=stylesheet>
<link href=css/animate.css rel=stylesheet>
<link href=css/owl.carousel.css rel=stylesheet>
<link href=css/default.css rel=stylesheet>
<link href=css/styles.css rel=stylesheet>
<link href=css/custom.css rel=stylesheet>
<link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900&amp;subset=latin-ext,vietnamese" rel=stylesheet>
<script src="<?php echo $global_sitio_server; ?>/functions/angular.min.js"></script>

<script src="<?php echo $global_sitio_server; ?>/functions/angular-app.js"></script>

<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 

<?php include "../../functions/clever-analytics-tags.php"; ?>

<div id=preloader>
    <div class="row loader">
        <div class=loader-icon></div>
    </div>
</div>

<body ng-app="angular-app">
    <!-- Return to Top -->
    <!-- <a href="javascript:" id="return-to-top"><i class="fa fa-arrow-up"></i></a> -->


    <div class=hidden-xs id=top-bar>
        <div class=container>
            <div class=row>
                <div class="col-xs-12 col-md-10">
                    <ul class=top-bar-info>
                        <li><i class="fa fa-clock-o"></i><?php echo $texto_horarios; ?></li>
                        <li><i class="fa fa-phone"></i> <?php echo $texto_telefono; ?></li>
                        <li><i class="fa fa-whatsapp"></i><?php echo $texto_whatsapp; ?></li>
                        <li><a href="#googtrans(en|en)" class="lang-en lang-select" data-lang="en" style="color: white;">ENG</a></li>
                        <li><a href="#googtrans(es|es)" class="lang-en lang-select" data-lang="es" style="color: white;">ESP</a></li>
                    </ul>
                </div>
                <div class="col-xs-12 col-md-2  hidden-sm right-holder"><a href="<?php echo $link_principal[0]->link; ?>" class=top-appoinment><?php echo $link_principal[0]->texto; ?></a></div>
            </div>
        </div>
    </div>

    <header>
        <nav class="navbar navbar-custom navbar-default" data-offset-top=50 data-spy=affix>
            <div class=container>
                <div class=row>
                    <div id="google_translate_element" style="display: none;"></div>
                    <script> 
                    function googleTranslateElementInit() {
                    new google.translate.TranslateElement({
                        pageLanguage: 'es'
                        }, 'google_translate_element');
                    }
                    </script>
                    <script src="http://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script> 
                    <div class="navbar-header navbar-header-custom" style="padding: 5px 0;">
                        <button class="collapsed menu-icon navbar-toggle" type=button aria-expanded=false data-target=#bs-example-navbar-collapse-1 data-toggle=collapse><span class=icon-bar></span> <span class=icon-bar></span> <span class=icon-bar></span></button>
                        <a href="." class=navbar-logo><img alt=logo src=img/cosical-logo.png style="max-height: 460px; width: 210px;"></a>
                    </div>
                    <div class="collapse navbar-collapse" id=bs-example-navbar-collapse-1>
                        <ul class="nav navbar-links-custom navbar-nav navbar-right">
                            <li><a href=#overview>Nosotros</a></li>
                            <li><a href=#services>Servicios</a></li>
                            <li><a href=#about>Breaking news</a></li>
                            <!-- <li><a href=#features>¿Por qué elegirnos?</a></li> -->
                            <!-- <li><a href=#equipo>Equipo</a></li> -->
                            <!-- <li><a href=#galeria>Galeria</a></li> -->
                            <!-- <li><a href=#contacto>Contáctanos</a></li> -->
                            <?php
                                for ($i=0; $i < count($link_externo_navbar) ; $i++) {
                                    $obj_link = json_decode($link_externo_navbar[$i]);
                                    echo '<li><a target="_blank" href="'.$obj_link->link.'">'.$obj_link->texto.'</a></li>';
                                }
                            ?>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>


    <!-- <div class=pogoSlider id=js-main-slider> -->
        <!-- <?php 
            for ($i=0; $i < count($titulo_carrusel) ; $i++) { 
                if ($titulo_carrusel[$i] != "" and $imagen_carrusel[$i] != "") {
                    echo '<div class=pogoSlider-slide style=background-image:url('.$global_public_repo.'/'.$imagen_carrusel[$i].') data-duration=1000 data-transition=fade>';
                    echo '    <div class=container>';
                    echo '        <div class=slider-content>';
                    echo '            <div class=row>';
                    echo '                <div class="col-xs-12 col-sm-12 col-md-8">';
                    echo '                    <h2 class=pogoSlider-slide-element data-delay=500 data-duration=750 data-in=slideDown data-out=slideUp>'.$titulo_carrusel[$i].'</h2>';
                    echo '                    <p class="pogoSlider-slide-element hidde" data-delay=900 data-duration=750 data-in=slideRight data-out=slideUp>'.$text_carrusel[$i].'</p><a target="_blank" href="'.$link_carrusel[$i]->link.'" class="pogoSlider-slide-element button-lg button-primary mt-30" data-delay=500 data-duration=1150 data-in=slideRight data-out=slideDown>'.$link_carrusel[$i]->texto.'</a></div>';
                    echo '            </div>';
                    echo '        </div>';
                    echo '    </div>';
                    echo '</div>';
                }
            }
        
        ?> -->

    <!--     <div class=pogoSlider-slide style=background-image:url(img/slider/slide-3.jpg) data-duration=1000 data-transition=fade>
            <div class=container>
                <div class=slider-content>
                    <div class=row>
                        <div class="col-xs-12 col-sm-12 col-md-8">
                            <h2 class=pogoSlider-slide-element data-delay=500 data-duration=750 data-in=slideDown data-out=slideUp>COSICAL CONSULTORES</h2>
                            <p class=pogoSlider-slide-element data-delay=900 data-duration=750 data-in=slideRight data-out=slideUp>Somos una organización mexicana que comenzó asesorando laboratorios clínicos en el año 2007 para que alcanzaran la acreditación y/o certificación en normas ISO.</p><a href=# class="pogoSlider-slide-element button-lg button-primary mt-30" data-delay=500 data-duration=1150 data-in=slideRight data-out=slideDown>Leer más</a></div>
                    </div>
                </div>
            </div>
        </div> -->
    <!-- </div> -->
    <div class=section-block id=overview>
        <div class=container>



            <div class="center-holder section-heading">
                <h2>NOSOTROS</h2>
                <p><?php echo $nosotros_slogan; ?></p>
                    <div class="row" style="text-align: center;">
                            <a target="_blank" href="<?php echo $link_facebook; ?>"><i class="fa fa-facebook" style="font-size: 25px; padding: 15px;"></i></a> 
                            <a target="_blank" href="<?php echo $link_twitter; ?>"><i class="fa fa-twitter" style="font-size: 25px; padding: 15px;"></i></a> 
                            <a target="_blank" href="<?php echo $link_instagram; ?>"><i class="fa fa-instagram" style="font-size: 25px; padding: 15px;"></i></a> 
                            <a target="_blank" href="<?php echo $link_youtube; ?>"><i class="fa fa-youtube" style="font-size: 25px; padding: 15px;"></i></a>
                            <a target="_blank" href="<?php echo $link_spotify; ?>"><i class="fa fa-spotify" style="font-size: 25px; padding: 15px;"></i></a>
                            <!-- <a target="_blank" href="<?php echo $link_tiktok; ?>"><i class="fa fa-youtube" style="font-size: 25px; padding: 15px;"></i></a> -->
                    </div>
            </div>
    <!--         <div class="center-holder section-heading">
                <h2>Visión</h2>
                <p>Ser referencia de implementación en sistemas de calidad a nivel internacional en el sector salud.</p>
                    $nosotros_slogan = "";
        $nosotros_titulos = [];
        $nosotros_textos = [];
        $nosotros_imagenes = [];
        $nosotros_links = [];

            </div> -->

            <div class=row>
                <div class="col-xs-12 wow col-md-6 col-sm-6 fadeInUpSm" data-wow-delay=.1s>
                    <article class="clearfix service-article">
                        <div class=article-icon><img src="<?php echo $global_public_repo.'/'.$nosotros_imagenes[0]; ?>" style="width: 50px;"/></div>
                        <div class=article-text>
                            <h3><?php echo $nosotros_titulos[0]; ?></h3>
                            <p><?php echo $nosotros_textos[0]; ?></p><a target="_blank" href="<?php echo $nosotros_links[0]->link; ?>"><?php echo $nosotros_links[0]->texto; ?></a></div>
                    </article>
                </div>
                <div class="col-xs-12 wow col-md-6 col-sm-6 fadeInUpSm" data-wow-delay=.3s>
                    <article class="clearfix service-article">
                        <div class=article-icon><img src="<?php echo $global_public_repo.'/'.$nosotros_imagenes[1]; ?>" style="width: 50px;"/></div>
                        <div class=article-text>
                            <h3><?php echo $nosotros_titulos[1]; ?></h3>
                            <p><?php echo $nosotros_textos[1]; ?></p><a target="_blank" href="<?php echo $nosotros_links[1]->link; ?>"><?php echo $nosotros_links[1]->texto; ?></a></div>
                    </article>
                </div>
                <div class="col-xs-12 wow col-md-6 col-sm-6 fadeInUpSm" data-wow-delay=.5s>
                    <article class="clearfix service-article">
                        <div class=article-icon><img src="<?php echo $global_public_repo.'/'.$nosotros_imagenes[2]; ?>" style="width: 50px;"/></div>
                        <div class=article-text>
                            <h3><?php echo $nosotros_titulos[2]; ?></h3>
                            <p><?php echo $nosotros_textos[2]; ?></p><a target="_blank" href="<?php echo $nosotros_links[2]->link; ?>"><?php echo $nosotros_links[2]->texto; ?></a></div>
                    </article>
                </div>
                <div class="col-xs-12 wow col-md-6 col-sm-6 fadeInUpSm" data-wow-delay=.5s>
                    <article class="clearfix service-article">
                        <div class=article-icon><img src="<?php echo $global_public_repo.'/'.$nosotros_imagenes[3]; ?>" style="width: 50px;"/></div>
                        <div class=article-text>
                            <h3><?php echo $nosotros_titulos[3]; ?></h3>
                            <p><?php echo $nosotros_textos[3]; ?></p><a target="_blank" href="<?php echo $nosotros_links[3]->link; ?>"><?php echo $nosotros_links[3]->texto; ?></a></div>
                    </article>
                </div>
            </div>
        </div>
    </div>

    <div class=section-block-grey id=services>
        <div class=container>
            <div class="center-holder section-heading">
                <h2>Servicios</h2>
                <p><?php echo $servicios_slogan; ?></div>
            <div class=row>
                
                <?php
                    for ($i=0; $i < count($servicios_titulos) ; $i++) { 
                        echo '<div class="col-xs-12 wow col-md-6 col-sm-6 fadeIn" data-wow-delay=.1s>';
                        echo '    <div class=service-block>';
                        echo '        <!-- <img alt=service-image src=img/content/services/serv-17.jpg> -->';
                        echo '        <div class="clearfix inner-padd">';
                        echo '            <div class=service-block-content>';
                        echo '                <h4>'.$servicios_titulos[$i].'</h4>';
                        echo '                <!-- <p>Lorem ipsum dolor sit amet.</p> -->';
                        echo '            </div>';
                        echo '            <div class=service-block-icon><a href="'.$servicios_links[$i].'" target="_blank"><i class="fa fa-angle-right"aria-hidden=true></i></a></div>';
                        echo '        </div>';
                        echo '    </div>';
                        echo '</div>';
                    }
                ?>

            </div>
        </div>
    </div>
    <div id=about>
        <div class=section-block>
            <div class=container>
                <div class=row>
                    <div class="col-xs-12 wow col-md-3 fadeIn col-sm-12" data-wow-delay=.4s>
                        <div class="section-heading left-holder mt-20">
                            <h2>NOTICIAS</h2>
                            <p><?php echo $noticias_principal ?></div>
                    </div>
                    <div class="col-xs-12 wow col-md-4 col-sm-6 col-md-offset-1 fadeInUpSm" data-wow-delay=.1s><img alt=about-img src="<?php echo $global_public_repo.'/'.$noticias_infografia; ?>" class="border-round img-shadow"></div>
                    <div class="col-xs-12 wow col-sm-6 col-md-3 col-md-offset-1 fadeIn" data-wow-delay=.4s>
                        <div class="mt-30 text-content">
                            <p><?php echo $noticias_secundario ?></p><a href="<?php echo $noticias_link->link ?>" class="mt-30 button-primary"><?php echo $noticias_link->texto ?></a></div>
                    </div>
                </div>
            </div>
        </div>
        <div class=section-block-parallax style=background-image:url(img/numeralia-background.jpg)>
            <div class=container>
                <div class=row>
                    <div class="col-xs-12 wow col-sm-6 col-md-3 fadeInDownSm" data-wow-delay=.1s>
                        <div class=countup-box>
                            <h4 class=countup><?php echo explode(" ", $numeralia_textos[0], 2)[0]; ?></h4>
                            <h5><?php echo explode(" ", $numeralia_textos[0], 2)[1]; ?></h5></div>
                    </div>
                    <div class="col-xs-12 wow col-sm-6 col-md-3 fadeInDownSm" data-wow-delay=.3s>
                        <div class=countup-box>
                            <h4 class=countup><?php echo explode(" ", $numeralia_textos[1], 2)[0]; ?></h4>
                            <h5><?php echo explode(" ", $numeralia_textos[1], 2)[1]; ?></h5></div>
                    </div>
                    <div class="col-xs-12 wow col-sm-6 col-md-3 fadeInDownSm" data-wow-delay=.5s>
                        <div class=countup-box>
                            <h4 class=countup><?php echo explode(" ", $numeralia_textos[2], 2)[0]; ?></h4>
                            <h5><?php echo explode(" ", $numeralia_textos[2], 2)[1]; ?></h5></div>
                    </div>
                    <div class="col-xs-12 wow col-sm-6 col-md-3 fadeInDownSm" data-wow-delay=.7s>
                        <div class=countup-box>
                            <h4 class=countup><?php echo explode(" ", $numeralia_textos[3], 2)[0]; ?></h4>
                            <h5><?php echo explode(" ", $numeralia_textos[3], 2)[1]; ?></h5></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id=features>
        <div class=section-block-grey>
            <div class=container>
                <div class="center-holder section-heading">
                    <h2>¿Por qué elegirnos?</h2>
                    <p>Conoce las ventajas que le ofrecemos a todos nuestros clientes</div>
                <div class=row>
                    <div class="col-xs-12 wow col-md-6 fadeIn col-sm-6" data-wow-delay=.3s>
                        <div class="clearfix service-box">
                            <div class=box-icon><img src="<?php echo $global_public_repo.'/'.$ventajas_imagenes[0]; ?>" style="width: 65px;"/></div>
                            <div class=box-content>
                                <p><?php echo $ventajas_textos[0] ?></p></div>
                        </div>
                    </div>
                    <div class="col-xs-12 wow col-md-6 fadeIn col-sm-6" data-wow-delay=.5s>
                        <div class="clearfix service-box">
                            <div class=box-icon><img src="<?php echo $global_public_repo.'/'.$ventajas_imagenes[1]; ?>" style="width: 65px;"/></div>
                            <div class=box-content>
                                <p><?php echo $ventajas_textos[1] ?></p></div>
                        </div>
                    </div>
                    <div class="col-xs-12 wow col-md-6 fadeIn col-sm-6" data-wow-delay=.7s>
                        <div class="clearfix service-box">
                            <div class=box-icon><img src="<?php echo $global_public_repo.'/'.$ventajas_imagenes[2]; ?>" style="width: 65px;"/></div>
                            <div class=box-content>
                                <p><?php echo $ventajas_textos[2] ?></p></div>
                        </div>
                    </div>
                    <div class="col-xs-12 wow col-md-6 fadeIn col-sm-6" data-wow-delay=.9s>
                        <div class="clearfix service-box">
                            <div class=box-icon><img src="<?php echo $global_public_repo.'/'.$ventajas_imagenes[3]; ?>" style="width: 65px;"/></div>
                            <div class=box-content>
                                <p><?php echo $ventajas_textos[3] ?></p></div>
                        </div>
                    </div>
                        <div class="col-xs-12 wow col-md-6 fadeIn col-sm-6" data-wow-delay=.9s>
                        <div class="clearfix service-box">
                            <div class=box-icon><img src="<?php echo $global_public_repo.'/'.$ventajas_imagenes[4]; ?>" style="width: 65px;"/></div>
                            <div class=box-content>
                                <p><?php echo $ventajas_textos[4] ?></p></div>
                        </div>
                    </div>
                        <div class="col-xs-12 wow col-md-6 fadeIn col-sm-6" data-wow-delay=.9s>
                        <div class="clearfix service-box">
                            <div class=box-icon><img src="<?php echo $global_public_repo.'/'.$ventajas_imagenes[5]; ?>" style="width: 65px;"/></div>
                            <div class=box-content>
                                <p><?php echo $ventajas_textos[5] ?></p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!--     <div class=section-block id="equipo">
            <div class=container>
                <div class="center-holder section-heading">
                    <h2>Nuestro equipo</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                        <br>incididunt ut labore et dolore magna aliqua.</div>
                <div class=row>
                    <div class="col-xs-12 wow col-sm-4 col-md-4 fadeInUpSm" data-wow-delay=.1s>
                        <div class=team-member>
                            <div class=team-member-image><img alt=member src=img/content/team/t3.jpg>
                                <div class=team-member-overlay>
                                    <div class=team-member-content><a href=#><i class="fa fa-facebook-official"></i></a> <a href=#><i class="fa fa-twitter"></i></a> <a href=#><i class="fa fa-instagram"></i></a></div>
                                </div>
                            </div>
                            <div class=team-member-name>
                                <h4>Irvingh H. Alvarado González</h4>
                                <h6>Dirección Ejecutiva</h6></div>
                        </div>
                    </div>
                    <div class="col-xs-12 wow col-sm-4 col-md-4 fadeInUpSm" data-wow-delay=.3s>
                        <div class=team-member>
                            <div class=team-member-image><img alt=member src=img/content/team/t6.jpg>
                                <div class=team-member-overlay>
                                    <div class=team-member-content><a href=#><i class="fa fa-facebook-official"></i></a> <a href=#><i class="fa fa-twitter"></i></a> <a href=#><i class="fa fa-instagram"></i></a></div>
                                </div>
                            </div>
                            <div class=team-member-name>
                                <h4>Virginia Armendariz Carmona</h4>
                                <h6>Dirección Administrativa</h6></div>
                        </div>
                    </div>
                    <div class="col-xs-12 wow col-sm-4 col-md-4 fadeInUpSm" data-wow-delay=.5s>
                        <div class=team-member>
                            <div class=team-member-image><img alt=member src=img/content/team/t2.jpg>
                                <div class=team-member-overlay>
                                    <div class=team-member-content><a href=#><i class="fa fa-facebook-official"></i></a> <a href=#><i class="fa fa-twitter"></i></a> <a href=#><i class="fa fa-instagram"></i></a></div>
                                </div>
                            </div>
                            <div class=team-member-name>
                                <h4>Gisela Velasco Uribe</h4>
                                <h6>Coordinación de Proyectos</h6></div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
    <!-- <div id=galeria ng-controller="home_controller" ng-init="init();">
        <div class=section-block>
            <div class=container>
                <div class="center-holder section-heading">
                    <h2>Galería</h2>
                    <p>Visítanos en instagram @cosicalconsultores</div>
                <div class=latest-projects>
                    <div class=row>
                        <div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a target="_blank" href="{{instagram[0].INSTAGRAM_LINK}}">
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src="{{instagram[0].INSTAGRAM_IMG}}">
                                            <div class=project-item-overlay>
                                                <p style="font-size: 70px;"><i class="fa fa-instagram"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a target="_blank" href="{{instagram[1].INSTAGRAM_LINK}}">
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src="{{instagram[1].INSTAGRAM_IMG}}">
                                            <div class=project-item-overlay>
                                                <p style="font-size: 70px;"><i class="fa fa-instagram"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a target="_blank" href="{{instagram[2].INSTAGRAM_LINK}}">
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src="{{instagram[2].INSTAGRAM_IMG}}">
                                            <div class=project-item-overlay>
                                                <p style="font-size: 70px;"><i class="fa fa-instagram"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a target="_blank" href="{{instagram[3].INSTAGRAM_LINK}}">
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src="{{instagram[3].INSTAGRAM_IMG}}">
                                            <div class=project-item-overlay>
                                                <p style="font-size: 70px;"><i class="fa fa-instagram"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a target="_blank" href="{{instagram[4].INSTAGRAM_LINK}}">
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src="{{instagram[4].INSTAGRAM_IMG}}">
                                            <div class=project-item-overlay>
                                                <p style="font-size: 70px;"><i class="fa fa-instagram"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a target="_blank" href="{{instagram[5].INSTAGRAM_LINK}}">
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src="{{instagram[5].INSTAGRAM_IMG}}">
                                            <div class=project-item-overlay>
                                                <p style="font-size: 70px;"><i class="fa fa-instagram"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div> -->

    <!--                         <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a href=#>
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src=img/content/projects/pr1.jpg>
                                            <div class=project-item-overlay>
                                                <h4>Designing</h4>
                                                <p>Lorem ipsum dolor sit amet</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a href=#>
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src=img/content/projects/pr2.jpg>
                                            <div class=project-item-overlay>
                                                <h4>Development</h4>
                                                <p>Lorem ipsum dolor sit amet</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a href=#>
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src=img/content/projects/pr3.jpg>
                                            <div class=project-item-overlay>
                                                <h4>Making Money</h4>
                                                <p>Lorem ipsum dolor sit amet</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a href=#>
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src=img/content/projects/pr4.jpg>
                                            <div class=project-item-overlay>
                                                <h4>Programming</h4>
                                                <p>Lorem ipsum dolor sit amet</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a href=#>
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src=img/content/projects/pr5.jpg>
                                            <div class=project-item-overlay>
                                                <h4>Amazing</h4>
                                                <p>Lorem ipsum dolor sit amet</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-xs-12 col-md-4 col-sm-6 isotope-item">
                                <a href=#>
                                    <div class=project-item>
                                        <div class=overlay-container><img alt=project-img src=img/content/projects/pr8.jpg>
                                            <div class=project-item-overlay>
                                                <h4>Fashion</h4>
                                                <p>Lorem ipsum dolor sit amet</div>
                                        </div>
                                    </div>
                                </a>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- </div> -->
    <!-- <div class="section-block-grey" id="contacto">
        <div class="container">
            <div class="center-holder section-heading">
                <h2>Contáctanos</h2>
                <p>Si quieres cotizar algún servicio, o tienes dudas, sugerencias y/o comentarios, escríbenos</p>
            </div>
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-8 col-md-offset-2">
                    <form class="primary-form" action="javascript:void(0);">
                        <div class="col-xs-6">
                            <input placeholder="Nombre" name="name" id="txt-nombre">
                        </div>
                        <div class="col-xs-6">
                            <input placeholder="Apellidos" name="lastname" id="txt-apellidos">
                        </div>
                        <div class="col-xs-6">
                            <input placeholder="E-mail" name="email" type="email" id="txt-email">
                        </div>
                        <div class="col-xs-6">
                            <input placeholder="Celular" name="phone" id="txt-celular">
                        </div>
                        <div class="col-xs-12">
                            <textarea name="message" placeholder="Escribe tu mensaje" id="txt-mensaje"></textarea>
                        </div>
                        <div class="center-holder">
                            <button class="button button-primary mt-30" id="btn-enviar" type="button">Enviar mensaje</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div> -->

    <div class=container-fluid>
        <div class=row>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.50647383713!2d-99.63340068599284!3d19.260328986982454!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85cd8bd6804905e1%3A0xaf9ecd7aabd17c46!2sACREDITACI%C3%93N%20Y%20CERTIFICACION%20COSICAL%20CONSULTORES!5e0!3m2!1ses!2smx!4v1588885746184!5m2!1ses!2smx" width="100%" height="400" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
        </div>
    </div>

    <div class=partner-section>
        <div class=container>
            <div class="wow fadeInLeft owl-carousel owl-theme partners" id=our-partners>
                <?php 
                for ($i=0; $i < count($partner_imagenes); $i++) { 
                    echo '<div class=item><a target="_blank" href="'.$partner_links[$i].'"><img alt=partner-image src="'.$global_public_repo.'/'.$partner_imagenes[$i].'"></a></div>';
                }
                ?>
            </div>
        </div>
    </div>

    <div class="whatsapp-fixed">
      <a class="whatsapp-fixed-a" href="https://wa.me/525560708905" target="_blank"><i class="fa fa-whatsapp"></i> </a>
    </div>

</body>


<footer>

    <div class=bottom-bar>
        <div class=container>
            <div class=row>
                <div class="col-xs-12 col-md-6 col-sm-6">
                    <div class="white-color bottom-icons">
                        <a target="_blank" href="<?php echo $link_facebook; ?>"><i class="fa fa-facebook"></i></a> 
                        <a target="_blank" href="<?php echo $link_twitter; ?>"><i class="fa fa-twitter"></i></a> 
                        <a target="_blank" href="<?php echo $link_instagram; ?>"><i class="fa fa-instagram"></i></a> 
                        <a target="_blank" href="<?php echo $link_youtube; ?>"><i class="fa fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-xs-12 col-md-6 col-sm-6">
                    <div class="grey-color mt-10 right-holder">
                        <p>© Copyright 2020 COSICAL CONSULTORES. Todos los derechos reservados.</div>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src=js/jquery.min.js></script>
<script src=js/bootstrap.min.js></script>
<script src=js/jquery.pogo-slider.min.js></script>
<script src=js/pogo-main.js></script>
<script src=js/owl.carousel.js></script>
<script src=js/wow.min.js></script>
<script src=js/jquery.counterup.min.js></script>
<script src=./js/cloudflare/ajax/libs/waypoints/2.0.3/waypoints.min.js></script>
<script src=js/isotope.pkgd.min.js></script>
<script src=js/tabs.min.js></script>
<script src=js/modernizr.js></script>
<script src=js/map.js></script>
<script src=js/main.js></script>

<!-- <script src="js/vanta/vendor/three.r95.min.js"></script>
<script src="js/vanta/dist/vanta.cells.min.js"></script>
 -->
<script type="text/javascript" src="../../functions/apiserver.js"></script>
<script src="main.js"></script>

<script type="text/javascript">
    // ===== Scroll to Top ==== 
    $(window).scroll(function() {
        if ($(this).scrollTop() >= 50) {        // If page is scrolled more than 50px
            $('#return-to-top').fadeIn(200);    // Fade in the arrow
        } else {
            $('#return-to-top').fadeOut(200);   // Else fade out the arrow
        }
    });
    $('#return-to-top').click(function() {      // When arrow is clicked
        $('body,html').animate({
            scrollTop : 0                       // Scroll to top of body
        }, 500);
    });

    $('.lang-select').click(function() {
      var theLang = $(this).attr('data-lang');
      $('.goog-te-combo').val(theLang);

      //alert($(this).attr('href'));
      window.location = $(this).attr('href');
      location.reload();

    });

    $( "#btn-enviar" ).click(function() {
        var params = "?";
        if ($("#txt-nombre").val() == "") { return; }
        if ($("#txt-apellidos").val() == "") { return; }
        if ($("#txt-email").val() == "") { return; }
        if ($("#txt-celular").val() == "") { return; }
        if ($("#txt-mensaje").val() == "") { return; }
        params = params + "nombre=" + $("#txt-nombre").val();
        params = params + "&apellidos=" + $("#txt-apellidos").val();
        params = params + "&correo=" + $("#txt-email").val();
        params = params + "&celular=" + $("#txt-celular").val();
        params = params + "&mensaje=" + $("#txt-mensaje").val();
        $.ajax({
            type: "GET",
            url: global_apiserver + "/public/website/sendmail/"+params,
            dataType: 'json',
            beforeSend: function (xhr) {
                xhr.setRequestHeader ("token", "9246a74dbd2d313504a11fcc7f035a81");
            },
            success: function (data){
                console.log(data);
                alert(data.message);
                $("#txt-nombre").val("");
                $("#txt-apellidos").val("");
                $("#txt-email").val("");
                $("#txt-celular").val("");
                $("#txt-mensaje").val("");
            }
        });
    });


</script>
</script>