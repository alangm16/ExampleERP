<?php
require "../../../version.php";
require '../../functions/apicalls.php';
require "../../functions/apiserver.php";
$token = '98c29c20f90a9cf47f6717b31de9f05e';

$opts = [
    "http" => [
        "method" => "GET",
        "header" => "token: " . $token . " \r\n"
    ]
];
$context = stream_context_create($opts);

session_start(); // Iniciar la sesión

// Obtiene la URL completa
$url = $_SERVER['REQUEST_URI'];

// Divide la URL en partes usando el carácter '/'
$parts = explode('/', $url);

// Obtiene la última parte del arreglo
$permalinkUsuario = end($parts);

// Se consigue permalink de la empresa a través del permalink del usuario
$responseEmpresa = file_get_contents($global_apiserver . '/public/buzzmexico/empresa/?usuario=' . $permalinkUsuario, false, $context);
$responsePermalinkEmpresa = json_decode($responseEmpresa);

// Verificar si el usuario no está logueado
if (!isset($_SESSION['login_buzz']) || $_SESSION['login_buzz'] !== true) {
    // Redirigir al usuario a la página de login
    if ($responsePermalinkEmpresa->response === 'success') {
        $permalinkEmpresa = $responsePermalinkEmpresa->data->PERMALINK;
        header('Location: ../login/' . $permalinkEmpresa);
    } else {
        // Envia a login por default en caso que no encuentre el miembro en la empresa
        header('Location: ../login/' . 'vue-cloud');
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/favicon.png">
    <!-- Core Css -->
    <link rel="stylesheet" href="../assets/css/styles.css">
    <title>BUZZ</title>
    <!-- Owl Carousel  -->
    <link rel="stylesheet" href="../assets/libs/owl.carousel/assets/owl.carousel.min.css">
    <script src="../assets/js/vendor.min.js"></script>
    <!-- Import Js Files -->
    <script src="../assets/js/qrcode.min.js"></script>
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.min.js"></script>
    <script src="../assets/js/scripts.bundle.js"></script>
    <script src="../assets/js/theme/app.init.js"></script>
    <script src="../assets/js/theme/theme.js"></script>
    <script src="../assets/js/theme/sidebarmenu.js"></script>
    <!-- jQuery -->
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

    <!-- jQuery UI (si utilizas algún componente de jQuery UI como datepicker) -->
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="../assets/libs/jquery/jquery.ccpicker.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="../assets/css/jquery.ccpicker.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="../assets/css/style.datepicker.css">
    <!-- solar icons -->
    <link rel="stylesheet" href="../../../npm/iconify-icon%401.0.8/dist/iconify-icon.min.js">
    <link rel="stylesheet" href="../assets/libs/apexcharts/dist/apexcharts.min.js">
    <link rel="stylesheet" href="../assets/js/dashboards/dashboard.js">
    <!-- Vue js -->
    <!-- scripts -->
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/compressorjs@1.1.1/dist/compressor.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>



    <script>
        <?php echo 'var global_token = "' . $token . '";'; ?>
    </script>

    <!-- Variables Globales -->
    <script>
        var KTAppSettings = {
            "breakpoints": {
                "sm": 576,
                "md": 768,
                "lg": 992,
                "xl": 1200,
                "xxl": 1400
            },
            "colors": {
                "theme": {
                    "base": {
                        "white": "#ffffff",
                        "primary": "#3699FF",
                        "secondary": "#E5EAEE",
                        "success": "#1BC5BD",
                        "info": "#8950FC",
                        "warning": "#FFA800",
                        "danger": "#F64E60",
                        "light": "#E4E6EF",
                        "dark": "#181C32"
                    },
                    "light": {
                        "white": "#ffffff",
                        "primary": "#E1F0FF",
                        "secondary": "#EBEDF3",
                        "success": "#C9F7F5",
                        "info": "#EEE5FF",
                        "warning": "#FFF4DE",
                        "danger": "#FFE2E5",
                        "light": "#F3F6F9",
                        "dark": "#D6D6E0"
                    },
                    "inverse": {
                        "white": "#ffffff",
                        "primary": "#ffffff",
                        "secondary": "#3F4254",
                        "success": "#ffffff",
                        "info": "#ffffff",
                        "warning": "#ffffff",
                        "danger": "#ffffff",
                        "light": "#464E5F",
                        "dark": "#ffffff"
                    }
                },
                "gray": {
                    "gray-100": "#F3F6F9",
                    "gray-200": "#EBEDF3",
                    "gray-300": "#E4E6EF",
                    "gray-400": "#D1D3E0",
                    "gray-500": "#B5B5C3",
                    "gray-600": "#7E8299",
                    "gray-700": "#5E6278",
                    "gray-800": "#3F4254",
                    "gray-900": "#181C32"
                }
            },
            "font-family": "Poppins"
        };
    </script>
    <script>
        // Leer datos del localStorage y asignar a variables globales
        var colorSecundario = localStorage.getItem('colorSecundario') || '';
        var permalinkEmpresa = localStorage.getItem('permalinkEmpresa') || '';
        var colorEmpresa = localStorage.getItem('colorEmpresa') || '';
        var logoFormulario = localStorage.getItem('logoFormulario') || '';
        var idEmpresa = localStorage.getItem('idEmpresa') || '';
        var permalink = localStorage.getItem('permalink') || '';

        // Asignar a variables globales en JavaScript
        window.colorSecundario = colorSecundario;
        window.permalinkEmpresa = permalinkEmpresa;
        window.colorEmpresa = colorEmpresa;
        window.logoFormulario = logoFormulario;
        window.idEmpresa = idEmpresa;
        window.permalink = permalink;
    </script>
</head>
<!--end::Head-->

<body>
    <div id="main-wrapper">
        <!-- Sidebar Start -->
        <aside class="left-sidebar with-vertical">
            <?php include "leftnav.php"; ?>
        </aside>

        <div class="page-wrapper">
            <?php include "topnav.php"; ?>

            <div class="body-wrapper">
                <div class="container-fluid">
                    <?php
                    // Aquí verificamos si se ha pasado algún parámetro por GET para determinar qué archivo de la carpeta panel incluir
                    $pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 'inicio';

                    // Aquí validamos si el archivo existe en la carpeta panel y lo incluimos dinámicamente
                    if (file_exists("panel/{$pagina}.php")) {
                        include "panel/{$pagina}.php";
                    } else {
                        echo "Página no encontrada";
                    }
                    ?>
                </div>
            </div>

            <?php include "config.php"; ?>
        </div>
    </div>
</body>
<!--end::Body-->

</html>