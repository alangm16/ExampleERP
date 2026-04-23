<?php

$dominios_antiguos = array(
    'alumnas.foodforlifeinstitute.com',
    'www.alumnas.foodforlifeinstitute.com',
    'alumnas.foodforlifeinstitute.com',
    'http://alumnas.foodforlifeinstitute.com',
    'https://alumnas.foodforlifeinstitute.com'
);

$host_actual = isset($_SERVER['HTTP_HOST']) ? strtolower(trim($_SERVER['HTTP_HOST'])) : '';
$host_actual_sin_www = preg_replace('/^www\./', '', $host_actual);

if(in_array($host_actual, $dominios_antiguos) || $host_actual_sin_www === 'alumnas.foodforlifeinstitute.com')
{
    $request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
    if(strpos($request_uri, '?') === false && isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'])
    {
        $request_uri .= '?' . $_SERVER['QUERY_STRING'];
    }
    $redirect_url = 'https://foodforlifeinstitute.com/aula' . $request_uri;
    
    if(!headers_sent())
    {
        header('HTTP/1.1 301 Moved Permanently');
        header('Location: ' . $redirect_url, true, 301);
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
    
    echo '<!DOCTYPE html><html><head><meta http-equiv="refresh" content="0;url=' . htmlspecialchars($redirect_url, ENT_QUOTES, 'UTF-8') . '"><script>window.location.replace("' . htmlspecialchars($redirect_url, ENT_QUOTES, 'UTF-8') . '");</script></head><body><p>Redirigiendo... Si no eres redirigido automáticamente, <a href="' . htmlspecialchars($redirect_url, ENT_QUOTES, 'UTF-8') . '">haz clic aquí</a>.</p></body></html>';
    exit();
}

require '../../functions/apicalls.php';
$token = '8878cbce19174eec416685e1fbb147cb';

$POPUP = get_popup($token);
$SECCIONES = get_secciones($token);
session_start();
$dos_niveles = array("curso", "compra-taller", "pagar", "online", "clase", "curso-linea", "compra-curso", "pagar-curso", "diplomado");
$ref_rel = "./";
$ref_ext = "../";
if (in_array($_REQUEST["view"], $dos_niveles)) {
    $ref_rel = "../";
    $ref_ext = "../../";
}


?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <!-- Meta Pixel Code -->
    <?php if ($_SERVER['HTTP_HOST'] === 'alumnas.foodforlifeinstitute.com') : ?>
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1482148716093261');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1482148716093261&ev=PageView&noscript=1"
    /></noscript>
    <?php endif; ?>
    <!-- End Meta Pixel Code -->


    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="description" content="Conoce nuestros diplomados y talleres sobre nutrición consciente">
    <meta name="keywords" content="Eduhash,education,lms,seo,course,online,learning,caoch,training,tutor">
    <meta name="clever" content="https://clevercloud.mx/login">

    <title>Food for Life Institute</title>


    <meta property="og:type" content="article" />
    <meta property="og:title" content="Food for Life Institute" />
    <meta property="og:description" content="<?php echo $PROYECTO->DESCRIPCION_PROYECTO; ?>" />
    <meta property="og:image" content="<?php echo $global_public_repo . '/' . $PROYECTO->IMAGEN_PRINCIPAL; ?>" />
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>" />
    <meta property="og:site_name" content="Fundación Tortilla" />
    
    <script>
        if(window.location.hostname === 'alumnas.foodforlifeinstitute.com' || window.location.hostname === 'www.alumnas.foodforlifeinstitute.com')
        {
            var redirect_url = 'https://foodforlifeinstitute.com/aula' + window.location.pathname + window.location.search;
            window.location.replace(redirect_url);
        }
    </script>




    <!-- Mobile Specific Meta-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- bootstrap.min css -->
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/js/vendor/magnific/magnific-popup.min.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/vendors/bootstrap/bootstrap.css">
    <!-- Iconfont Css -->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/vendors/fontawesome/css/all.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/vendors/flaticon/flaticon.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css"
        integrity="sha512-vebUliqxrVkBy3gucMhClmyQP9On/HAWQdKDXRaAlb/FKuTbxkjPKUyqVOxAcGwFDka79eTF+YXwfke1h3/wfg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- animate.css -->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/vendors/animate-css/animate.css">
    <!-- <link rel="stylesheet" href="<?= $ref_rel; ?>assets/vendors/owl/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/vendors/owl/assets/owl.theme.default.min.css"> -->

    <link href="https://fonts.googleapis.com/css2?family=Raleway&display=swap" rel="stylesheet">
    <link href="<?= $ref_rel; ?>assets/fonts/MontserratR.otf" rel="stylesheet">

    <!-- Include Foundation CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/foundation/6.7.3/css/foundation.min.css">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/ffl.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/ffl2.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/activos.css">
    <!-- <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/responsive.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/foodforlifeinstitute.css"> -->
    <link rel="shortcut icon" href="<?= $ref_rel; ?>assets/images/foodforlife/icon.png">
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>

    <script>

        <?php echo 'var global_token = "' . $token . '";'; ?>

    </script> 

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-175449031-3">
    </script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'UA-175449031-3');
    </script>

    <!-- Hotjar Tracking Code for https://foodforlifeinstitute.com/inicio -->
    <script>
        (function (h, o, t, j, a, r) {
            h.hj = h.hj || function () { (h.hj.q = h.hj.q || []).push(arguments) };
            h._hjSettings = { hjid: 2661420, hjsv: 6 };
            a = o.getElementsByTagName('head')[0];
            r = o.createElement('script'); r.async = 1;
            r.src = t + h._hjSettings.hjid + j + h._hjSettings.hjsv;
            a.appendChild(r);
        })(window, document, 'https://static.hotjar.com/c/hotjar-', '.js?sv=');
    </script>
    <?php include "../../functions/clever-analytics-tags.php"; ?>
    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js%27');
        fbq('init', '677207983159010');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=677207983159010&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
</head>

<script>var ref_rel = '<?= $ref_rel ?>';</script>

<body id="top-header" ng-app="angular-app">

    <!--View is inside header.php  -->
    <?php
    require "header.php";
    /* require "popuplogin.php"; */
    ?>

    <?php
    require "footer.php";
    ?>

    <!--  <div class="fixed-btm-top">
        <a href="https://wa.me/525582320550" class="js-scroll-trigger scroll-to-top whatsapp" target="_blank"><i class="lab la-whatsapp"></i></a>
        <a href="#top-header" class="js-scroll-trigger scroll-to-top"><i class="fa fa-angle-up"></i></a>
    </div> -->

    <!-- 
    Essential Scripts
    =====================================-->

    <!-- Main jQuery -->
    <script data-cfasync="false"
        src="<?= $ref_rel; ?>../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/vendors/jquery/jquery.js"></script>

    <!--NOTA: popper cargado aqui-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.10.2/umd/popper.min.js"></script>

    <!-- Bootstrap JS with bundled Popper.js and full jQuery (Minified) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>


    <!-- Bootstrap 4.5 -->
    <script src="<?= $ref_rel; ?>assets/vendors/bootstrap/bootstrap.js"></script>
    <!-- Counterup -->
    <script src="<?= $ref_rel; ?>assets/vendors/counterup/waypoint.js"></script>
    <script src="<?= $ref_rel; ?>assets/vendors/counterup/jquery.counterup.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/vendors/jquery.isotope.js"></script>
    <script src="<?= $ref_rel; ?>assets/vendors/imagesloaded.js"></script>
    <script src="<?= $ref_rel; ?>assets/vendors/owl/owl.carousel.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/vendors/google-map/map.js"></script>
    <script src="<?= $ref_rel; ?>assets/vendors/moment/moment.js"></script>
    <script
        src="<?= $ref_rel; ?>../../../maps/api/js?key=AIzaSyAkeLMlsiwzp6b3Gnaxd86lvakimwGA6UA&callback=initMap"></script>
    <script src="<?= $ref_rel; ?>assets/js/script.js"></script>

    <script src="<?= $ref_rel; ?>assets/js2/jquery.js"></script>
    <!--script src="<?= $ref_rel; ?>assets/js2/foundation.min.js"></script-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/foundation/6.7.3/js/foundation.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js2/owl.carousel.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js2/webful.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/jquery.themepunch.tools.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/jquery.themepunch.revolution.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.actions.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.carousel.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.migration.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.navigation.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.parallax.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/extensions/revolution.extension.video.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const toggleButton = document.getElementById("toggleMenu");
            const dropdownMenu = document.querySelector(".dropdown2");

            if (toggleButton && dropdownMenu) { 
                toggleButton.addEventListener("click", function(event) {
                    event.preventDefault(); 
                    dropdownMenu.style.display = (dropdownMenu.style.display === "block") ? "none" : "block";
                });

                document.addEventListener("click", function(event) {
                    const isClickInsideMenu = dropdownMenu.contains(event.target);
                    const isClickOnButton = toggleButton.contains(event.target);

                    if (!isClickInsideMenu && !isClickOnButton) {
                        dropdownMenu.style.display = "none";
                    }
                });

                dropdownMenu.addEventListener("click", function(event) {
                    if (event.target.tagName === 'A') {
                        event.stopPropagation(); 
                    }
                });
            }
        });
</script>


<script>
    function showTab(tab) {
        
        document.getElementById("documentos").style.display = "none";
        document.getElementById("tareas").style.display = "none";
             
        document.getElementById("tabDocumentos").classList.remove("active");
        document.getElementById("tabTareas").classList.remove("active");

        document.getElementById(tab).style.display = "block";
        document.getElementById("tab" + tab.charAt(0).toUpperCase() + tab.slice(1)).classList.add("active");
    }

    function guardarEvidencia() {
        document.getElementById("subido").style.display = "block";
    }
</script>



    <?php
    if ($_REQUEST["view"] == "") {
        ?>
        <script type="text/javascript" src="<?= $ref_rel; ?>modules/inicio.js"></script>
        <?php
    } else if (file_exists("modules/" . $_REQUEST["view"] . ".js")) {
        ?>
            <script type="text/javascript" src="<?= $ref_rel; ?>modules/<?= $_REQUEST["view"] ?>.js"></script>
        <?php
    } else {
        ?>
            <script type="text/javascript" src="<?= $ref_rel; ?>modules/inicio.js"></script>
        <?php
    }
    ?>
    <!-- Start of style HubSpot Embed Code -->
    <style>
        #hubspot-messages-iframe-container.widget-align-right {
            right: initial !important;
            bottom: 23px !important;
        }
    </style>
    <!-- End of style HubSpot Embed Code -->
    <!-- Start of HubSpot Embed Code -->
    <script type="text/javascript" id="hs-script-loader" async defer src="//js-na1.hs-scripts.com/7742689.js"></script>
    <!-- End of HubSpot Embed Code -->
</body>
<?php
require "popup.php";
?>

</html>