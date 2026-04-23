<?php

// error_reporting(E_ALL);
// ini_set("display_errors",1);

require "../../../version.php";

function checkDevice() {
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
}


require "../../functions/apiserver.php";

$token = 'b08e7da607b0e355d466ec948bbdfafb';
$MOVIL_PC = getClientType();

    $data = array(
        "URL" => getUrl(),
        "MOVIL_PC" => $MOVIL_PC,
        "IP" => getRealIpAddr()
    );


    // INSERTAR VISITA
    $opts_post = [
        "http" => [
            "method" => "POST",
            "header" => 
                "token: ".$token." \r\n",
            'content' => json_encode($data) 
        ]
    ];
    $context_post = stream_context_create($opts_post);
    $r = file_get_contents($global_apiserver.'/public/website/visita/', false, $context_post);


// ========== GET INSTAGRAM PICTURES =================

    $opts_get = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$token." \r\n"
        ]
    ];
    $context = stream_context_create($opts_get);

    $response = file_get_contents($global_apiserver.'/public/website/instagram/', false, $context);
    $INSTAGRAM = json_decode($response)->data;


// ========== GET YOUTUBE VIDEOS =================

    $response = file_get_contents($global_apiserver.'/public/website/youtube/', false, $context);
    $YOUTUBE = json_decode($response)->data;

// ========== GET CONTENT AND SECCIONES =================


    $response = file_get_contents($global_apiserver.'/public/website/', false, $context);
    $CONTENT = json_decode($response)->data;

    $SECCIONES = [];
    foreach ($CONTENT as $key => $value) {
        // print_r($key);
        $aux_row = [];
        foreach($CONTENT->$key as $element) {
            if (array_key_exists($element->KEY, $aux_row)) {
                array_push($aux_row[$element->KEY], $element->VALOR);
            }
            else{
                $aux_row[$element->KEY] = [$element->VALOR];
            }
            
        }
        if (array_key_exists($key, $SECCIONES)) {
            array_push($SECCIONES[$key], $aux_row);
        }
        else {
            $SECCIONES[$key] = $aux_row;
        }
    }

// ========== GET ARTICULOS =================

    $response = file_get_contents($global_apiserver.'/public/blog/articulos/', false, $context);
    $ARTICULOS = json_decode($response)->data;


    if ($_REQUEST["view"] == "articulos") {
        $id_articulo = $_REQUEST["id"]; 

// ========== GET SECCIONES =================

        $opts = [
            "http" => [
                "method" => "GET",
                "header" => 
                    "token: ".$token." \r\n"
            ]
        ];
        $context = stream_context_create($opts);
        $response = file_get_contents($global_apiserver.'/public/blog/articulo/secciones/?articulo='.$id_articulo, false, $context);
        $SECCIONES_ARTICULO = json_decode($response)->data;
        // var_dump($global_apiserver.'/public/blog/articulo/secciones/?articulo='.$id_articulo);

        $response = file_get_contents($global_apiserver.'/public/blog/articulo/?articulo='.$id_articulo, false, $context);
        $ARTICULO = json_decode($response)->data;
        $fecha_con_formato =  str_replace('/', '-', date("d/m/Y", strtotime($ARTICULO->FECHA_CREACION)));
        $url = "https://".$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"];
        //$url = preg_split("/[0-9]{1,2,3,4}/", $url);
        $url = preg_split("/id=/", $url);
        $url[0] .= "id=".$id;
        //echo "<script>alert('".$url[0]."');</script>";
    }

// ========== GET PROYECTOS =================

    $response = file_get_contents($global_apiserver.'/public/directorio-maiz/proyectos/', false, $context);
    $PROYECTOS = json_decode($response)->data;



    if ($_REQUEST["view"] == "proyectos") {
        $id_proyecto = $_REQUEST["art"]; 

        // ========== GET SECCIONES =================

        $opts = [
            "http" => [
                "method" => "GET",
                "header" => 
                    "token: ".$token." \r\n"
            ]
        ];
        $context = stream_context_create($opts);
        $response = file_get_contents($global_apiserver.'/public/directorio-maiz/proyecto/?proyecto='.$id_proyecto, false, $context);
        $PROYECTO = json_decode($response)->data;
        

        $url = "https://".$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"];
        //$url = preg_split("/[0-9]{1,2,3,4}/", $url);
        $url = preg_split("/id=/", $url);
        $url[0] .= "id=".$id;
        //echo "<script>alert('".$url[0]."');</script>";
    }

?>

<?php 

    $dos_niveles = array("categorias", "articulos", "proyectos");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }

    // ========== GET CATEGORIAS ORDENADAS =================

    $response = file_get_contents($global_apiserver.'/public/blog/articulos/categorias_ordenadas/', false, $context);
    $CATEGORIAS_ORDENADAS = json_decode($response)->data;

?>

<?php define('SITE_KEY','6LeHq18aAAAAAEJNqtix1T-X9QCS_aQaXXCkYGDX');?>
<script src="https://www.google.com/recaptcha/api.js?render=<?php echo SITE_KEY; ?>"></script>



<!DOCTYPE html>
<html lang="es">
    <head>
    	<!-- Document Settings -->
    	<meta charset="utf-8">
    	<meta name="viewport" content="width=device-width, initial-scale=1,user-scalable=no">
    	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="robots" content="index, follow"> 
        <meta name='copyright' content='Fundación Tortilla'>
        <meta name='publisher' content='Fundación Tortilla'>
        <meta name='language' content='ES'>
        <meta property="fb:app_id" content="754242365389568"/>
        <link rel="canonical" href="http://fundaciontortilla.org/" />

        <!-- Page Title -->

        <?php if ($_REQUEST["view"] == "proyectos"): ?>

            <title><?php echo $PROYECTO->NOMBRE_PROYECTO; ?></title>
            <meta name="description" content="<?php echo $PROYECTO->DESCRIPCION_PROYECTO; ?>">
            
            <meta property="og:type" content="article" />
            <meta property="og:title" content="<?php echo $PROYECTO->NOMBRE_PROYECTO; ?>" />
            <meta property="og:description" content="<?php echo $PROYECTO->DESCRIPCION_PROYECTO; ?>" />
            <meta property="og:image" content="<?php echo $global_public_repo . '/' . $PROYECTO->IMAGEN_PRINCIPAL; ?>" />
            <meta property="og:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>" />
            <meta property="og:site_name" content="Fundación Tortilla" />

            <meta name="twitter:card" content="photo">
            <meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>">
            <meta name="twitter:title" content="<?php echo $PROYECTO->NOMBRE_PROYECTO; ?>">
            <meta name="twitter:description" content="<?php echo $PROYECTO->DESCRIPCION_PROYECTO; ?>">
            <meta name="twitter:image" content="<?php echo $global_public_repo . '/' . $PROYECTO->IMAGEN_PRINCIPAL; ?>">

        <?php endif; ?>

        <?php if ($_REQUEST["view"] == "articulos"): ?>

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
            <meta property="og:site_name" content="Fundación Tortilla" />

            <meta name="twitter:card" content="photo">
            <meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>">
            <meta name="twitter:title" content="<?php echo $ARTICULO->TITULO_ARTICULO; ?>">
            <meta name="twitter:description" content="<?php echo $ARTICULO->RESUMEN; ?>">
            <meta name="twitter:image" content="<?php echo $global_public_repo . '/' . $ARTICULO->IMAGEN; ?>">

        <?php endif; ?>
         <?php if ($_REQUEST["view"] != "articulos" && $_REQUEST["view"] != "proyectos"): ?>

            <title>Fundación Tortilla</title>
            <meta name="description" content="Fundación Tortilla es una asociación civil dedicada a promover la cultura y consumo del maíz">

            <meta property="og:type" content="article" />
            <meta property="og:title" content="Fundación Tortilla" />
            <meta property="og:description" content="Fundación Tortilla es una asociación civil dedicada a promover la cultura y consumo del maíz" />
            <meta property="og:image" content="https://fundaciontortilla.org/assets/images/nosotros/Mazorcas_Nosotros200x300.jpg" />
            <meta property="og:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>" />
            <meta property="og:site_name" content="Fundación Tortilla" />

            <meta name="twitter:card" content="photo">
            <meta name="twitter:url" content="<?php echo 'https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>">
            <meta name="twitter:title" content="Fundación Tortilla">
            <meta name="twitter:description" content="Fundación Tortilla es una asociación civil dedicada a promover la cultura y consumo del maíz">
            <meta name="twitter:image" content="https://fundaciontortilla.org/assets/images/nosotros/Mazorcas_Nosotros200x300.jpg">
        <?php endif; ?>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,700;0,900;1,400;1,700&family=Oswald:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
        <!-- Normalize -->
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/normalize.css">
        <!-- Styles -->
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/slick-theme.css">
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/slick.css">
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/bootstrap-select.css">
        <!--
        <link rel="stylesheet" type="text/css" href="normalize.css">
    -->
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>style.css?version=<?php echo VERSION ?>">
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>tortilla.css?version=<?php echo VERSION ?>">
        <link rel="stylesheet" href="<?php echo $ref_rel; ?>responsiveness.css?version=<?php echo VERSION ?>">
        <script src="<?php echo $ref_rel; ?>common/apiserver.js?version=<?php echo VERSION ?>"></script>
        <script src="https://cdn.jsdelivr.net/npm/lazyload@2.0.0-rc.2/lazyload.js"></script>

        <?php include $ref_rel."common/apiserver.php"; ?>

        <?php

            echo '<script> global_token = "' . $token . '";</script>';

        ?>

        <script src="<?php echo $ref_rel; ?>assets/js/angular.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/angular-app.js?version=<?php echo VERSION ?>"></script>

        <script src="<?php echo $ref_rel; ?>assets/js/jquery.min.js"></script>

        <?php 
        if ($_REQUEST["view"] == "articulos"){
            $string = $_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"];
            $array = explode("&id=", $string);
            $id = $array[1];
            if(preg_match('/[0-9]+/', $id)){
                $fichero = file_get_contents($global_apiserver.'/articulos/get_article_by_id/?id='.$id);
                $articulo = json_decode($fichero);
                $meta_title = $articulo[0]->titulo;
                $meta_image = $global_apiserver."/img/articulos/".$articulo[0]->img;
                $meta_url = $string;

                $fichero_t = file_get_contents($global_apiserver.'/secciones/get_all/?id='.$id);
                $object_secciones_meta = json_decode($fichero_t);
                $meta_description = $object_secciones_meta[0]->HTML;
            }else{  
                $meta_title = "Fundación Tortilla de Maíz";
                $meta_description = "Fundación Tortilla es una iniciativa de la sociedad civil que busca promover al maíz y a la tortilla como elementos clave para la cultura, la alimentación y el desarrollo de nuestro país.";
                $meta_image = $global_apiserver."/img/articulos/maiz1.png";
                
            }
        }

        ?>

        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-170350993-1"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', 'UA-170350993-1');
        </script>

        <!-- Global site tag (gtag.js) - Google Ads: 603713645 --> 
        <script async src="https://www.googletagmanager.com/gtag/js?id=3DAW-603713645"></script>
        <script> 
            window.dataLayer = window.dataLayer || []; 
            function gtag(){dataLayer.push(arguments);} 
            gtag('js', new Date()); gtag('config', 'AW-603713645='); 
        </script>

        <!-- Facebook Pixel Code -->
        <script>
            !function(f,b,e,v,n,t,s)
            {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)}(window,document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '550772189681403'); 
            fbq('track', 'PageView');
        </script>

        <noscript>

        <img height="1" width="1"

        src="https://www.facebook.com/tr?id=550772189681403&ev=PageView

        &noscript=1"/>

        </noscript>

        <!-- End Facebook Pixel Code -->

        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v8.0&appId=754242365389568&autoLogAppEvents=1" nonce="Hjy7K2Wn"></script>
        
        <script type="text/javascript">
            $(window).scrollTop(0);
            $( document ).ready(function() {
                $(".main-content").css("visibility", "visible");
                $(".preloader").css("display", "none");
            });
        </script>
        <?php 
            $domain_to_track = 'fundaciontortilla.org'; 
            $owa_site_id = '3d181fda6471d2aca0087cb95d83f613'; 
            $matomo_site_id = '3'; 
            
            include "../../functions/clever-analytics-tags.php"; 
        ?>
    </head>
    <body class="fixed-left" ng-app="angular-app">
        <div id="fb-root"></div>
        <div style=" background-color: #bb2b5b;" >
        <div class="preloader" style="height: 100vh; display: flex; align-items: center; justify-content: center; flex-wrap:">
            <img id="preloader-desktop" src="<?= $ref_rel; ?>assets/images/maiz/loading.gif" >
            <img id="preloader-movil" src="<?= $ref_rel; ?>assets/images/maiz/loading-movil.gif">
        </div>
        </div>
        <div class="main-content">
            <?php include "top.php"; ?>

            <?php 
                 if ($_REQUEST["view"] == "") {
                     include "views/principal.php";
                    } else if (file_exists("views/".$_REQUEST["view"].".php")){
                        if ($_REQUEST["view"] !== "contacto")
                            if ($_REQUEST["view"] !== "principal") 
                                include "aside.php";
                            include "views/".$_REQUEST["view"].".php";
                            // if($_REQUEST["view"] == "nosotros")
                            //     include "personas.php";
                        } else {
                            include "views/404.php";
                    }
             ?>
            <?php include "instagram.php"; ?>
            <?php include "footer.php"; ?>
        </div>

        <!-- jQuery  -->
        <!-- <script type="text/javascript" src="<?php echo $ref_rel; ?>instagram.js"></script> -->
        <script src="<?php echo $ref_rel; ?>assets/js/bootstrap.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/detect.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/fastclick.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/jquery.slimscroll.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/jquery.blockUI.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/waves.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/wow.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/jquery.nicescroll.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/jquery.scrollTo.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/bootstrap-select.min.js"></script>

        <!-- Notify  -->
        <script src="<?php echo $ref_rel; ?>assets/plugins/notifyjs/js/notify.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/plugins/notifications/notify-metro.js"></script>

        <!-- Sweet-Alert  -->
        <script src="<?php echo $ref_rel; ?>assets/plugins/sweet-alert2/sweetalert2.min.js"></script>

        <!-- Pickers -->
<!--         <script src="<?php echo $ref_rel; ?>assets/plugins/moment/moment.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/plugins/timepicker/bootstrap-timepicker.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/plugins/clockpicker/js/bootstrap-clockpicker.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script> -->

        <!-- jQuery  -->
<!--         <script src="<?php echo $ref_rel; ?>assets/plugins/waypoints/lib/jquery.waypoints.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/plugins/counterup/jquery.counterup.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/plugins/raphael/raphael-min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/plugins/jquery-knob/jquery.knob.js"></script>
 -->

        <!-- AREA DE PLUGINS -->
<!--         <script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="assets/plugins/datatables/dataTables.bootstrap.js"></script>
        <script src="assets/plugins/datatables/dataTables.buttons.min.js"></script>
        <script src="assets/plugins/datatables/buttons.bootstrap.min.js"></script>
        <script src="assets/plugins/datatables/jszip.min.js"></script>
        <script src="assets/plugins/datatables/pdfmake.min.js"></script>
        <script src="assets/plugins/datatables/vfs_fonts.js"></script>
        <script src="assets/plugins/datatables/buttons.html5.min.js"></script>
        <script src="assets/plugins/datatables/buttons.print.min.js"></script>
        <script src="assets/plugins/datatables/dataTables.fixedHeader.min.js"></script>
        <script src="assets/plugins/datatables/dataTables.keyTable.min.js"></script>
        <script src="assets/plugins/datatables/dataTables.responsive.min.js"></script>
        <script src="assets/plugins/datatables/responsive.bootstrap.min.js"></script>
        <script src="assets/plugins/datatables/dataTables.scroller.min.js"></script>
        <script src="assets/plugins/datatables/dataTables.colVis.js"></script>
        <script src="assets/plugins/datatables/dataTables.fixedColumns.min.js"></script>

        <script src="assets/plugins/jquery.lazy-master/jquery.lazy.plugins.min.js"></script>
        <script src="assets/plugins/jquery.lazy-master/jquery.lazy.js"></script>
        <script src="assets/plugins/jquery.lazy-master/jquery.lazy.plugins.js"></script>
        <script src="assets/plugins/jquery.lazy-master/jquery.lazy.plugins.min.js"></script> -->
        <!-- FIN DE AREA DE PLUGINS -->


        <!--//Script//--> 	
        <script src="<?php echo $ref_rel; ?>assets/js/slick.min.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/main.js?version=<?php echo VERSION ?>"></script>


        <script src="<?php echo $ref_rel; ?>assets/js/jquery.core.js"></script>
<!--         <script src="<?php echo $ref_rel; ?>assets/js/jquery.app.js"></script>

 -->
        <!-- <script src="<?php echo $ref_rel; ?>assets/pages/jquery.form-pickers.init.js"></script> -->

        <script src="<?php echo $ref_rel; ?>common/functions.js"></script>

        <!-- <script src="https://hayageek.github.io/jQuery-Upload-File/4.0.10/jquery.uploadfile.min.js"></script> -->
        <!-- Latest compiled and minified JavaScript -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script> -->

        <!--jsPDF-->
<!--         <script src="<?php echo $ref_rel; ?>assets/js/jspdf.js"></script>
        <script src="<?php echo $ref_rel; ?>assets/js/pdfFromHTML.js"></script> -->
        <script src="<?php echo $ref_rel; ?>controllers/aside.js?version=<?php echo VERSION ?>"></script>

        <script type="text/javascript">
            $( window ).load(function() {
                $(".grecaptcha-badge").css("display", "none");
            });
        </script>

        <?php
            if ($_REQUEST["view"] == "") {
                echo '<script src="'.$ref_rel.'controllers/principal.js?version='.VERSION.'"></script>';
            }
            else{
                echo '<script src="'.$ref_rel.'controllers/'.$_REQUEST["view"].'.js?version='.VERSION.'"></script>';
            }
        ?>

    </body>
</html>
