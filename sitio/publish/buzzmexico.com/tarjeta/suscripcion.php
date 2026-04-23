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

$headerTitle = "Gestiona tu suscripción a BUZZ";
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
    <link rel="stylesheet" href="../tarjeta/assets/css/mode.css" />
    <link rel="stylesheet" href="../tarjeta/assets/css/toastr.css" type="text/css">
    <!-- App css -->
    <link href="../tarjeta/assets-panel/css/config/default/bootstrap.min.css" rel="stylesheet" type="text/css" id="bs-default-stylesheet">
    <link href="../tarjeta/assets-panel/css/config/default/app.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet">
    <link href="../tarjeta/assets-panel/css/config/default/bootstrap-dark.min.css" rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled="disabled">
    <link href="../tarjeta/assets-panel/css/config/default/app-dark.min.css" rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled="disabled">
    <!-- icons -->
    <link href="../tarjeta/assets-panel/css/icons.min.css" rel="stylesheet" type="text/css">
    <style>
        .swal2-modal .swal2-confirm {
            background-color: #8E949C !important;
        }
        .swal2-modal .swal2-confirm:hover {
            background-color: #75aaff !important;
        }
        .swal2-actions {
            flex-direction: column-reverse;
        }
    </style>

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

</head>

<body id="mode" class="loading" data-layout='{"mode": "light", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "light", "size": "default", "showuser": true}, "topbar": {"color": "light"}, "showRightSidebarOnPageLoad": true}'>
    <!-- Begin page -->
    <div id="wrapper">
        <!-- Topbar Start -->
        <?php
        require("./top-start.php");
        ?>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <?php
        require("./left-sidebar.php");
        ?>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page" id="vue-content">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">
                    <div class="d-flex flex-wrap justify-content-center" style="margin: auto">
                        <div v-for="plan in planes" class="card col-md-4 col-12 mx-md-2" :class="{'border border-3 border-primary': user.TIPO === plan.tipo}" >
                            <div class="card-body">
                                <h3 class="card-title text-center">{{plan.nombre}}</h3>
                                <h4 class="card-subtitle mb-2 text-center text-muted">{{plan.precio | divisa}}</h4>
                                <div><span v-html="plan.resumen"></span></div>
                                <ul v-html="plan.caracteristicas"></ul>
                            </div>

                            <div class="text-center p-3">
                                <button v-if="user.TIPO === plan.tipo" disabled class="btn btn-secondary" >{{text.TextSix}}</button>
                                <button v-else class="btn btn-info waves-effect waves-light" @click="botonSuscripcion(plan)" >{{text.TextFive}} {{plan.nombre}}</button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center" v-if="mesesGratis > 0" style="margin: auto">
                        <div class="card col-md-4 col-12 mx-md-2" >
                            <div class="card-body">
                                <h3 class="card-title text-center">{{text.TextSeven}}</h3>
                                <h4 class="card-subtitle mb-2 text-center text-muted">{{text.TextEight}}</h4>
                                <div><input id="linkReferidoInput" v-model.trim="linkReferido" class="form-control" type="text"></div>
                                <div class="text-center mt-2 mb-2">
                                    <button class="btn btn-info waves-effect waves-light" @click="copiarLink()">{{text.TextNine}}</button>
                                </div>
                            </div>
                        </div>
                        <div class="card col-md-4 col-12 mx-md-2" >
                            <div class="card-body">
                                <h3 class="card-title text-center">¡Felicidades!</h3>
                                <h4 class="card-subtitle mb-2 text-center text-muted">Tienes {{mesesGratis}} meses gratis gracias a tu link de referidos, da clic en el botón que aparece debajo para canjearlos.</h4>
                                <div class="text-center mt-2 mb-2">
                                    <button class="btn btn-info waves-effect waves-light" @click="canejarMesesGratis()">Canjear</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center" v-else style="margin: auto">
                        <div class="card col-md-4 col-12 mx-md-2" >
                            <div class="card-body">
                                <h3 class="card-title text-center">{{text.TextSeven}}</h3>
                                <h4 class="card-subtitle mb-2 text-center text-muted">{{text.TextEight}}</h4>
                                <div><input id="linkReferidoInput" v-model.trim="linkReferido" class="form-control" type="text"></div>
                                <div class="text-center mt-2 mb-2">
                                    <button class="btn btn-info waves-effect waves-light" @click="copiarLink()">{{text.TextNine}}</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer Start -->
            <?php
            require("./footer.php");
            ?>
            <?php if ($usuario->TIPO != "premium") : ?>
                <!-- end Footer -->
                <div id="modal-suscripcion" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Suscribirse a BUZZ Premium</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <h4>Información del pago</h4>
                                    <div class="col-md-12">
                                        <div class="mb-3 text-center">
                                            <label class="form-label">Tarjetas aceptadas</label>
                                            <div class="col-12 d-flex justify-content-center imagenes-form-contendedor">
                                                <img class="imagenes-form-suscripcion" src="./../tarjeta/assets/img/svg_credit_card/visa.svg" alt="Visa">
                                                <img class="imagenes-form-suscripcion" src="./../tarjeta/assets/img/svg_credit_card/mastercard.svg" alt="MasterCard">
                                                <img class="imagenes-form-suscripcion" src="./../tarjeta/assets/img/svg_credit_card/discover.svg" alt="Discover">
                                                <img class="imagenes-form-suscripcion" src="./../tarjeta/assets/img/svg_credit_card/amex.svg" alt="AmericanExpress">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="field-1" class="form-label">Nombre</label>
                                            <input v-model="cliente.NOMBRE" type="text" class="form-control" id="field-1">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="field-2" class="form-label">Apellidos</label>
                                            <input v-model="cliente.APELLIDO" type="text" class="form-control" id="field-2">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="field-3" class="form-label">Dirección</label>
                                            <input v-model="cliente.DIRECCION" type="text" class="form-control" id="field-3">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="field-4" class="form-label">Ciudad</label>
                                            <input v-model="cliente.CIUDAD" type="text" class="form-control" id="field-4">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="field-5" class="form-label">Estado</label>
                                            <input v-model="cliente.ESTADO" type="text" class="form-control" id="field-5">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-2">
                                            <form id="payment-form">
                                                <label for="card-element" class="form-label">Datos de tarjeta</label>
                                                <div style="margin-top: 3px;" id="card-element" class="form-control element ">
                                                </div>
                                                <div id="card-element-errors" role="alert"></div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-center imagenes-form-contendedor">
                                        <img class="imagenes-form-suscripcion" src="./../tarjeta/assets/img/svg_credit_card/shopify-ssl-secured.svg" alt="Pago seguro mediante SSL">
                                        <img class="imagenes-form-suscripcion" src="./../tarjeta/assets/img/svg_credit_card/powered-by-stripe.svg" alt="Desarrollado usando Stripe">
                                    </div>  
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Cancelar</button>
                                <!-- <button type="button" class="btn btn-info waves-effect waves-light" @click="generarSuscripcion($event)">Suscribirse</button> -->
                                <button type="button" class="btn btn-info waves-effect waves-light" @click="obtenerSuscricion()">Suscribirse</button>
                            </div>
                        </div>
                    </div>
                </div><!-- /.modal -->
                <!-- Info Alert Modal -->
                <div id="modal-block-ui" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-sm modal-dialog-centered">
                        <div class="modal-content" style="background-color: transparent;">
                            <div class="modal-body d-flex">
                                <div class="spinner-grow text-primary avatar-lg mx-auto" role="status"></div>
                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->
            <?php endif; ?>
        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->

    <!-- Right bar overlay-->
    <!-- <div class="rightbar-overlay"></div> -->

    </div>
    <!-- Vendor js -->
    <script src="../tarjeta/assets-panel/js/vendor.min.js"></script>
    <!-- App js -->
    <script src="../tarjeta/assets-panel/js/app.min.js"></script>
    <!-- Toastr -->
    <script src="../tarjeta/assets/js/toastr.min.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script src="../tarjeta/assets/js/mode.js"></script>
    <script>
        const permalink = `<?= $_REQUEST['permalink'] ?>`;
    </script>
    <script src="https://js.stripe.com/v3/"></script>
    <script src="../tarjeta/suscripcion.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
</body>

</html>