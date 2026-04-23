<?php
session_start();

require "../../../functions/apiserver.php";
require "../../../../version.php";
$token = '98c29c20f90a9cf47f6717b31de9f05e';

$opts = [
    "http" => [
        "method" => "GET",
        "header" =>
        "token: " . $token . " \r\n"
    ]
];
$context = stream_context_create($opts);

require "session.php";

$headerTitle = "Gestiona tus reservaciones";
$headerBanner = "Obtén hola.buzz|Pro por $40.0 MXN mensuales";
$headerBannerMoviles = "Obtén hola.buzz|Pro";

?>

<!DOCTYPE html>
<html lang="es" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="BUZZ México">
    <meta name="keywords" content="Tarjetas de presentación">
    <meta name="author" content="BUZZ México">
    <title>BUZZ | Usuario</title>
    <link rel="stylesheet" href="../tarjeta/assets/css/buzz.css?version=<?= VERSION ?>" type="text/css">
    <link rel="stylesheet" href="../tarjeta/assets/css/panel.css?version=<?= VERSION ?>" type="text/css">
    <!-- App css -->
    <link href="../tarjeta/assets-panel/css/config/default/bootstrap.min.css" rel="stylesheet" type="text/css" id="bs-default-stylesheet">
    <link href="../tarjeta/assets-panel/css/config/default/app.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet">
    <link href="../tarjeta/assets-panel/css/config/default/bootstrap-dark.min.css" rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled="disabled">
    <link href="../tarjeta/assets-panel/css/config/default/app-dark.min.css" rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled="disabled">
    <!-- icons -->
    <link href="../tarjeta/assets-panel/css/icons.min.css" rel="stylesheet" type="text/css">
    <!-- Plugins css -->
    <link href="../tarjeta/assets-panel/libs/dropzone/min/dropzone.min.css" rel="stylesheet" type="text/css">
    <link href="../tarjeta/assets-panel/libs/dropify/css/dropify.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="../tarjeta/assets/css/mode.css" />
    <!-- CSS media queries -->
    <link rel="stylesheet" href="../tarjeta/assets/css/medias.css" />
    <script>
        var global_token = `<?= $token ?>`;
        var global_public_repo = `<?= $global_public_repo ?>`;
        console.log(global_public_repo);
    </script>
    <!-- Google tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-VWQJ5JWDDF">
    </script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-VWQJ5JWDDF');
    </script>
    <?php include "../../../functions/clever-analytics-tags.php"; ?>

    <link rel='stylesheet' type='text/css' href='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css' />
    <link rel="stylesheet" type="text/css" href="../tarjeta/assets/css/calendar-style.css">


</head>



<style>

    @import url("https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/fontawesome.min.css");

    .lock-select { 
        font-family: 'FontAwesome', Verdana 
    }
    .disabled-color{
        color: #BEBEBE !important;
    }
    .enabled-color{
        color: black !important;
    }
    .disabled-lock{
        display:none; 
    }
    .enabled-lock{
        
    }
    .grey-bg-as-borderform{
        background-color: #E5E5E5;
    }

    
   
</style>

<body id="mode" class="loading" data-layout='{"mode": "light", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "light", "size": "default", "showuser": true}, "topbar": {"color": "light"}, "showRightSidebarOnPageLoad": true}'>
    <!-- Begin page -->
    <div id="wrapper">
        <!-- Topbar Start -->
        <?php require("./top-start.php"); ?>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <?php require("./left-sidebar.php"); ?>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page" id="vue-content">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="header-title mb-3">Sitio Web</h4>
                            <div id="calendario"></div>
                        </div>


                        <!-- Botón para activar el modal -->

                        <!-- Modal -->
                        <div class="modal fade" id="reservationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog h-100 d-flex align-items-center" role="document" style="margin-top:0;">
                                <div class="modal-content border-radius-15">
                                    <div class="modal-header">
                                        <h3 class="modal-title text-center w-100" id="exampleModalLabel" style="font-family: Montserrat!important;">Gestiona la reservación</h3>
                                    </div>
                                    <div class="modal-body" style="margin:0!important;">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-3 mt-2 text-span-form-reservacion">
                                                    <span class="w-100 text-montserrat">Nombre:</span>
                                                </div>
                                                <div class="col-9 mt-2 ">
                                                    <input class="w-100 input-form-reservacion text-montserrat" type="text" :value="infoReservacion.NOMBRE" id="nombre-reservacion">
                                                </div>

                                                <div class="col-3 mt-2 text-span-form-reservacion">
                                                    <span class="w-100 text-montserrat">Correo:</span>
                                                </div>
                                                <div class="col-9 mt-2 ">
                                                    <input class="w-100 input-form-reservacion text-montserrat" type="text" :value="infoReservacion.CORREO" id="correo-reservacion">
                                                </div>

                                                <div class="col-3 mt-2 text-span-form-reservacion">
                                                    <span class="w-100 text-montserrat">Teléfono:</span>
                                                </div>
                                                <div class="col-9 mt-2 ">
                                                    <input class="w-100 input-form-reservacion text-montserrat" type="text" :value="infoReservacion.TELEFONO" id="telefono-reservacion">
                                                </div>

                                                <div class="col-2 mt-2 text-span-form-reservacion">
                                                    <span class="w-100 text-montserrat">Día:</span>
                                                </div>
                                                <div class="col-4 mt-2">
                                                    <input class="w-100 input-form-reservacion text-montserrat" type="date" :value="infoReservacion.DIA" id="telefono-reservacion">
                                                </div>
                                                <div class="col-2 mt-2 text-span-form-reservacion">
                                                    <span class="w-100 text-montserrat">Hora:</span>
                                                </div>
                                                <div class="col-4 mt-2">
                                                    <input class="w-100 input-form-reservacion text-montserrat" type="time" :value="infoReservacion.HORA" id="telefono-reservacion">
                                                </div>

                                                <div class="col-6 mt-2 mb-2 text-span-form-reservacion">
                                                    <button type="button" class="w-100 bg-blue-light modal-buttons px-1 py-1 text-montserrat">Confirmar y enviar correo</button>
                                                </div>
                                                <div class="col-6 mt-2 mb-2">
                                                    <button type="button" class="w-100 bg-red-light modal-buttons  px-1 py-1 text-montserrat">Rechazar y enviar correo</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <!-- End Content-->
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
        <!-- Footer Start -->
        <?php require("./footer.php"); ?>
        <!-- end Footer -->

    </div>
    <!-- END wrapper -->
    <!-- Vendor js -->
    <script src="../tarjeta/assets-panel/js/vendor.min.js"></script>
    <!-- Plugins js -->
    <script src="../tarjeta/assets-panel/libs/dropzone/min/dropzone.min.js"></script>
    <script src="../tarjeta/assets-panel/libs/dropify/js/dropify.min.js"></script>
    <!-- Init js-->
    <script src="../tarjeta/assets-panel/js/pages/form-fileuploads.init.js"></script>
    <!-- App js-->
    <script src="../tarjeta/assets-panel/js/app.min.js"></script>
    <!-- Vendor js -->
    <!--Compressor js-->
    <script src="../tarjeta/assets-panel/js/compressor.min.js"></script>


    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script src="https://hayageek.github.io/jQuery-Upload-File/4.0.11/jquery.uploadfile.min.js"></script>

    <script src="../tarjeta/assets-panel/libs/sortablejs/Sortable.min.js"></script>
    <script src="../tarjeta/assets-panel/libs/vue.draggable/vuedraggable.umd.min.js"></script>
    <script src="../tarjeta/assets/js/mode.js"></script>
    
    <script>
        const permalink = `<?= $_REQUEST['permalink'] ?>`;
    </script>
    <script src="../tarjeta/buzz-reservaciones.js?version=<?= VERSION ?>" type="module"></script>
    <script src="../tarjeta/left-sidebar.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>
    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js"></script>
    <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>

    <script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js'></script>
    <script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js'></script>
    <script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/locale/es.min.js'></script>
</body>

</html>