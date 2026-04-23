<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    
    $token = 'e946560017badb12c67484685ad7b46b9aa';
    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];

    $ref_rel = "./";
    $view = isset($_REQUEST["view"]) ? $_REQUEST["view"] : "";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="mobile-web-app-capable" content="yes">


    <!-- SEO Meta Tags -->
    <title>Combustec - Eficiencia y Seguridad en Cada Llama</title>
    <meta name="description"
        content="Combustec es líder en soluciones de eficiencia industrial y seguridad. Ofrecemos productos, servicios y proyectos especializados en sistemas de combustión y control industrial.">
    <meta name="keywords"
        content="combustión, eficiencia industrial, seguridad industrial, control industrial, válvulas, sensores, proyectos industriales">

    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Combustec - Eficiencia y Seguridad en Cada Llama">
    <meta property="og:description"
        content="Soluciones de eficiencia industrial y seguridad. Productos, servicios y proyectos especializados.">
    <meta property="og:image" content="assets/images/og-image.jpg">
    <meta property="og:url" content="https://combustec.com.mx">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 384 512'%3E%3Cpath fill='%23f68c35' d='M216 24c0 40-24 68-24 112 0 30 24 64 24 112 0 56-24 96-56 128-24 24-40 64-40 112C120 485.3 171.7 512 216 512s96-26.7 96-96c0-48-16-88-40-112-32-32-56-72-56-128 0-48 24-82 24-112 0-30-24-56-24-112z'/%3E%3C/svg%3E" />

    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">


    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link href="assets/css/style.css?version=<?php echo VERSION ?>" rel="stylesheet" type="text/css">

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- <script src="../../functions/apiserver.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <title>Combustec - Eficiencia y Seguridad en Cada Llama</title>
    <?php 
            // Analytics deshabilitado temporalmente para evitar errores 404
            /*
            $domain_to_track = 'combustec.com.mx'; 
            $owa_site_id = ''; 
            $matomo_site_id = ''; 
            include "../../functions/clever-analytics-tags.php"; 
            */
        ?>
</head>

<body>
    <?php 
        // Cargar header
        require_once "header.php";
        
        // Cargar vista según parámetro
        if ($view == "") {
            // Vista por defecto (inicio)
            include_once "modules/inicio.php"; 
            
        } else if (file_exists("modules/".$_REQUEST["view"].".php")) {
            include_once "modules/".$_REQUEST["view"].".php";
        } else {
            // Vista no encontrada
            include_once "modules/404.php";
        }
        
        // Cargar footer
        require_once "footer.php";
        
        // Cargar JavaScript del módulo si existe
        if ($view == "") {
            // Cargar JavaScript de inicio por defecto
            if (file_exists("modules/inicio.js")) {
                echo '<script type="text/javascript" src="'.$ref_rel.'modules/inicio.js?version='.VERSION.'"></script>';
            }
        } else if (file_exists("modules/".$_REQUEST["view"].".js")) {
            echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js?version='.VERSION.'"></script>';
        }
        ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>

</html>