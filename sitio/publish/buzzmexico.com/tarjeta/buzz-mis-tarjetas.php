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

$headerTitle = "Gestiona tus tarjetas BUZZ";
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
    <link rel="stylesheet" type="text/css" href="assets/css/jquery.ccpicker.css">

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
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
    var guardarTexto = "hola";
    console.log(guardarTexto);
    </script>
    <?php include "../../../functions/clever-analytics-tags.php"; ?>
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
    .custom-loader{
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .no-border-alert { box-shadow: none !important;}
    .loader {
      display: block;
      width: 50%;
      height: 6px;
      border-radius: 30px;
      background-color: rgba(236, 236, 238, 0.253);
      position: relative;
    }

    .loader::before {
      content: "";
      position: absolute;
      background: rgb(255, 255, 255);
      top: 0;
      left: 0;
      width: 0%;
      height: 100%;
      border-radius: 30px;
      animation: moving 1s ease-in-out infinite;
      ;
    }

    @keyframes moving {
      50% {
        width: 100%;
      }

      100% {
        width: 0;
        right: 0;
        left: unset;
      }
    }
</style>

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

                    <!-- Form row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mb-3"> {{text.ManegeCards}} </h4>
                                    <div class="table-responsive">
                                        <table class="table table-centered mb-0">
                                            <thead>
                                                <tr>
                                                    <th>URL</th>
                                                    <th>{{text.QR}}</th>
                                                    <th>{{text.Doings}}</th>
                                                </tr>
                                            </thead>
                                            <tbody >
                                                <tr v-for='t in tarjetas'>
                                                    <td> https://hola.buzz/r/{{t.CLAVE}} </td>
                                                    <td> 
                                                        <button class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" @click="showModalQR(t.CLAVE)">
                                                            <i class="fe-grid"></i>
                                                        </button>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" @click="modalDesconectarUsuario(t.CLAVE)">
                                                            <i class=" fe-unlock"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div> <!-- end .table-responsive-->
                                </div> <!-- end card-body -->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>
                    <!-- end row -->


                </div> <!-- container -->

            </div> <!-- content -->
            <div id="container-panel-btn-float">
                <button class="btn btn-success waves-effect waves-light" type="button" @click="guardarDatos()"  onclick="this.disabled = true">
                    <i class="mdi mdi-content-save"></i>
                </button>
            </div>
            <!-- Modal-->
            <div class="modal fade" id="modal-qr" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-qr-label" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-qr-label">Código QR para {{claveModal}}</h5>
                            <button type="button" class="btn btn-icon btn-icon-danger" @click="cerrarModal()" aria-label="Close">
                                <i aria-hidden="true" class="fe-x"></i>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div id="qr-buzz-url" class="d-flex justify-content-center"></div> 
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" @click="descargarQR()">
                                Descargar QR
                            </button>
                            <button type="button" class="btn btn-danger" @click="cerrarModal()">
                                Cerrar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal-->
            <div class="modal fade" id="modal-desconcetar-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-qr-label" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-qr-label">Desconectar Tarjeta</h5>
                            <button type="button" class="btn btn-icon btn-icon-danger" @click="cerrarModal()" aria-label="Close">
                                <i aria-hidden="true" class="fe-x"></i>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div class="d-flex justify-content-center"> ¿Estas seguro de querer desconectar la tarjeta? </div> 
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" @click="desconectarUsuario()">
                                Desconectar
                            </button>
                            <button type="button" class="btn btn-danger" @click="cerrarModal()">
                                Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Start -->
            <?php
            require("./footer.php");
            ?>
            <!-- end Footer -->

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
    <script type="text/javascript" src="assets/js/jquery/jquery.ccpicker.min.js"></script>

    <script src="assets/js/qrcode.min.js"></script>
    <script src="assets/js/easy.qrcode.min.js"></script>

    <script src="../tarjeta/assets-panel/libs/sortablejs/Sortable.min.js"></script>
    <script src="../tarjeta/assets-panel/libs/vue.draggable/vuedraggable.umd.min.js"></script>
    <script src="../tarjeta/assets/js/mode.js"></script>
    
    <script>
        const permalink = `<?= $_REQUEST['permalink'] ?>`;
    </script>
    <script src="../tarjeta/buzz-mis-tarjetas.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/left-sidebar.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>
    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js"></script>
    <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>

    <script>var HOST_URL = "https://preview.keenthemes.com/metronic/theme/html/tools/preview";</script>
    <script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#3699FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#E4E6EF", "dark": "#181C32" }, "light": { "white": "#ffffff", "primary": "#E1F0FF", "secondary": "#EBEDF3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#3F4254", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" } }, "font-family": "Poppins" };</script>
		

</body>

</html>

<script>
    console.log(guardarTexto);
</script>