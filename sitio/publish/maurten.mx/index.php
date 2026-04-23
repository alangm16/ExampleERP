<?php

    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    session_start();
    $token = '28d4041e633d904b28492257b3feb9c03e9';

    $opts_post = [
                    "http" => [
                                "method" => "GET",
                                "header" =>
                                    "token: " . $token . " \r\n"
                            ]
                ];

    $dos_niveles = array("articulo", "producto");
    $ref_rel = "./";
    if(in_array($_REQUEST["view"], $dos_niveles))
    {
        $ref_rel = "../";
    }

    $context_post = stream_context_create($opts_post);

    // =========================================================================
    // OBTENER METADATOS
    // =========================================================================

    $current_view = $_REQUEST["view"] ?? "inicio";
    $current_permalink = $_REQUEST['id'] ?? null;

    $seo_data = null;
    $api_url = $global_apiserver . "/public/website/metadatos/?pagina=" . urlencode($current_view);

    if($current_permalink && $current_permalink !== '') {
        $api_url .= "&permalink=" . urlencode($current_permalink);
    }

    $options = [
        "http" => [
            "method" => "GET",
            "header" => "token: " . $token . " \r\n"
        ]
    ];
    $context = stream_context_create($options);

    $api_response = @file_get_contents($api_url, false, $context);
    $response_data = json_decode($api_response, true);

    if ($response_data && isset($response_data['response']) && $response_data['response'] === 'success' && !empty($response_data['data'])) {
        $seo_data = $response_data['data'];
    }

    // =========================================================================
    // OBTENER DATOS DEL POPUP
    // =========================================================================

    $popup_data = null;
    $entidad = "public/website";

    $identificador_pagina = (!empty($current_permalink)) ? $current_permalink : $current_view;
    $popup_api_url = $global_apiserver . "/{$entidad}/popup-pagina/?identificador=" . urlencode($identificador_pagina);
    $popup_api_response = @file_get_contents($popup_api_url, false, $context);
    $popup_response_data = json_decode($popup_api_response, true);

    if ($popup_response_data && $popup_response_data['response'] === 'success' && !empty($popup_response_data['data'])) {
        $popup_data = $popup_response_data['data'];
    }

    $BASE_URL = 'https://' . $_SERVER['HTTP_HOST'];
    $default_title = 'Maurten México - Bebida en Gel para Deportistas';
    $default_description = 'Conoce la innovación que Maurten ha desarrollado para la hidratación de deportistas';
    $default_image = $BASE_URL . '/assets/images/maurten/logos/logo_maurten.png';

    $seo_title = $seo_data['META_TITULO'] ?? $default_title;
    $seo_description = $seo_data['META_DESCRIPCION'] ?? $default_description;
    $seo_robots = $seo_data['META_ROBOTS'] ?? 'index, follow';
    $seo_keywords = $seo_data['META_KEYWORDS'] ?? 'maurten, bebida en gel, deportistas, hidratación, nutrición deportiva';
    $seo_url_canonica = str_replace('{{BASE_URL}}', $BASE_URL, $seo_data['URL_CANONICA'] ?? $BASE_URL . '/' . ($current_view === 'inicio' ? '' : $current_view));
    $seo_og_title = $seo_data['OG_TITULO'] ?? $seo_title;
    $seo_og_description = $seo_data['OG_DESCRIPCION'] ?? $seo_description;
    $seo_og_image = str_replace('{{BASE_URL}}', $BASE_URL, $seo_data['OG_IMAGEN_URL'] ?? $default_image);

?>
<!DOCTYPE html>
<html lang="es-MX">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
    <link rel="profile" href="https://gmpg.org/xfn/11"> 

    <!-- SEO Dinámico -->
    <title><?= htmlspecialchars($seo_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($seo_description) ?>">
    <meta name="robots" content="<?= htmlspecialchars($seo_robots) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($seo_keywords) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($seo_url_canonica) ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars($seo_og_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($seo_og_description) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($seo_og_image) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($seo_url_canonica) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Maurten México">
    <meta property="og:locale" content="es_MX">
    <meta property="article:publisher" content="https://www.facebook.com/maurten/">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($seo_og_title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($seo_og_description) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($seo_og_image) ?>">
    <meta name="twitter:site" content="@maurtenofficial">

    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Maurten México",
        "url": "https://maurten.mx",
        "logo": "https://maurten.mx/assets/images/maurten/logos/logo_maurten.png",
        "description": "<?= htmlspecialchars($seo_description) ?>",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Atlatlahuacan, Morelos",
            "addressCountry": "MX"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "customer service",
            "availableLanguage": ["es", "en"]
        },
        "sameAs": [
            "https://www.facebook.com/maurten/",
            "https://x.com/maurtenofficial",
            "https://www.instagram.com/maurten_official/",
            "https://www.youtube.com/c/MaurtenOfficial"
        ]
    }
    </script>

    <!-- Google Tag Manager -->
    <?php if ($_SERVER['HTTP_HOST'] === 'maurten.mx' || $_SERVER['HTTP_HOST'] === 'www.maurten.mx') : ?>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-563JR9R8');</script>
    <?php endif; ?>
    <!-- End Google Tag Manager -->

    <link rel="dns-prefetch" href="//fonts.googleapis.com">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= $ref_rel; ?>assets/images/favicon-maurten.ico">
    <link rel="shortcut icon" href="<?= $ref_rel; ?>assets/images/favicon-maurten.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $ref_rel; ?>assets/images/favicon-maurten.ico">
    <meta name="msapplication-TileImage" content="<?= $ref_rel; ?>assets/images/favicon-maurten.ico">
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="theme-color" content="#cc9966">
    <meta name="apple-mobile-web-app-title" content="Maurten">
    <meta name="application-name" content="Maurten México">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css">

    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/plugins/magnific-popup/magnific-popup.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/plugins/jquery.countdown.css">

    <!-- Main CSS File -->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/maurten.css?version=<?= VERSION ?>">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/style.css?version=<?= VERSION ?>">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/skins/skin-demo-2.css?version=<?= VERSION ?>">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/demos/demo-2.css?version=<?= VERSION ?>">

    <!-- Bootstrap JS Bundle (incluye Popper) -->
    <script src="<?= $ref_rel; ?>assets/js/bootstrap.bundle.min.js"></script>

    <!--FIN DE LOS LINKS AGREGADOS -->
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Variables Clever -->

    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script>
        <?php echo 'let global_token = "' . $token . '";'; ?>
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/4.5.0/fabric.min.js"></script>
    <script type="text/javascript">
        const GLOBAL_TOKEN = '<?php echo isset($_SESSION["token"]) ? $_SESSION["token"] : ""; ?>';
        const GLOBAL_SESION = '<?php echo isset($_SESSION["sesion"]) ? $_SESSION["sesion"] : ""; ?>';
        const GLOBAL_ID = '<?php echo isset($_SESSION["id_usuario"]) ? $_SESSION["id_usuario"] : "0"; ?>';
        <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
    </script>

     <!--Otras librerías-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/nodum.js"></script>

    <!-- v-select -->
    <script src="https://unpkg.com/vue-select@latest"></script>
    <link rel="stylesheet" href="https://unpkg.com/vue-select@latest/dist/vue-select.css">

    <!-- ---------------- DATE PICKER ------------------   -->

    <?php
    $domain_to_track = '';
    $owa_site_id = '';
    $matomo_site_id = '';
    include "../../functions/clever-analytics-tags.php";
    ?>
    <script data-cfasync="false" src="<?php echo $ref_rel;?>cdn-cgi/scripts/jquery.blockUI.js"></script>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <?php if ($_SERVER['HTTP_HOST'] === 'maurten.mx' || $_SERVER['HTTP_HOST'] === 'www.maurten.mx') : ?>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-563JR9R8"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <?php endif; ?>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Meta Pixel Code -->
    <?php if ($_SERVER['HTTP_HOST'] === 'maurten.mx' || $_SERVER['HTTP_HOST'] === 'www.maurten.mx') : ?>
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1871386233258030');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1871386233258030&ev=PageView&noscript=1"
    /></noscript>
    <?php endif; ?>
    <!-- End Meta Pixel Code -->
    <?php

    // PERMITIR robots.txt Y sitemap.xml
    $request_uri = $_SERVER['REQUEST_URI'];

    if (preg_match('/robots\.txt$/i',$request_uri)){
        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        readfile("robots.txt");
        exit;
    }

    if (preg_match('/sitemap\.xml$/i',$request_uri)){
        header('Content-Type: application/xml; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        readfile("sitemap.xml");
        exit;
    }

    require_once("header.php");
    if ($_REQUEST["view"] == "")
        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
    else if (file_exists("modules/" . $_REQUEST["view"] . ".php"))
        include_once "modules/" . $_REQUEST["view"] . ".php";
    else
        echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
    if (file_exists("modules/" . $_REQUEST["view"] . ".js"))
        echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
    echo '<script type="text/javascript" src="' . $ref_rel . 'modules/' . $_REQUEST["view"] . '.js?version=' . VERSION . '"></script>';

    require_once("footer.php");
    ?>

    <!-- EXTERNAL SCRIPTS -->
    <!-- Plugins JS File -->
    <script src="<?= $ref_rel; ?>assets/js/jquery.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.hoverIntent.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.waypoints.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/superfish.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/owl.carousel.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.plugin.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.magnific-popup.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.countdown.min.js"></script>
    <script data-cfasync="false" src="<?php echo $ref_rel;?>cdn-cgi/scripts/jquery.blockUI.js"></script>

    <!-- Main JS File -->
    <script src="<?= $ref_rel; ?>assets/js/main.js?version=<?= VERSION ?>"></script>
    <script src="<?= $ref_rel; ?>assets/js/demos/demo-2.js?version=<?= VERSION ?>"></script>

    <!-- Jquery Appear JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <!-- ============================================= -->
    
    
    <a href="https://wa.me/525616201151?text=Hola%20Maurten,%20necesito%20ayuda.%20¿Me%20pueden%20asistir?" 
       class="whatsapp-float" 
       target="_blank" 
       rel="noopener noreferrer"
       title="¿Problemas con tu pago? Escríbenos por WhatsApp">
        <i class="fab fa-whatsapp whatsapp-icon"></i>
        <span class="whatsapp-text">¿Necesitas ayuda?</span>
    </a>
    
    <script>
        // Función para mostrar el botón en todo el sitio
        document.addEventListener('DOMContentLoaded', function() {
            const whatsappButton = document.querySelector('.whatsapp-float');
            
            // El botón ahora aparece en todo el sitio
            whatsappButton.style.display = 'flex';
            
            // Agregar evento para tracking
            whatsappButton.addEventListener('click', function() {
                // Aquí puedes agregar tracking de Google Analytics o similar
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'click', {
                        'event_category': 'WhatsApp',
                        'event_label': 'Soporte general',
                        'value': 1
                    });
                }
            });
        });
    </script>

</body>

</html>