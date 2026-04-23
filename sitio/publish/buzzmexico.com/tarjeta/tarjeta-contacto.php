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

$headerTitle = "Gestiona tu Tarjeta de Contacto";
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
    
    <!-- App css -->
    <link href="../tarjeta/assets-panel/css/config/default/bootstrap.min.css" rel="stylesheet" type="text/css" id="bs-default-stylesheet">
    <link href="../tarjeta/assets-panel/css/config/default/app.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet">
    <link href="../tarjeta/assets-panel/css/config/default/bootstrap-dark.min.css" rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled="disabled">
    <link href="../tarjeta/assets-panel/css/config/default/app-dark.min.css" rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled="disabled">
    <!-- icons -->
    <link href="../tarjeta/assets-panel/css/icons.min.css" rel="stylesheet" type="text/css">

    <!-- Datepicker -->
    <link href="../tarjeta/assets-panel/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">

    <!-- CSS media queries -->
    <link rel="stylesheet" href="../tarjeta/assets/css/medias.css" />

    <style>
        /* Botón de borrar fecha de nacimiento */
        .btn.btn-icon-danger i {
            color: #F64E60;
            font-size: 1.3rem;
        }

        /* Modificando el flex-basis del campo de 
           fecha de nacimiento */
        .col-xl-9--campo-fecha {
            flex: 0 0 60%;
        }
        @media (max-width: 1200px){
            .col-xl-9--campo-fecha {
                flex: 0 0 55.5%;
            }
        }
        @media (max-width: 576px){
            .col-xl-9--campo-fecha {
                flex: 0 0 80%;
            }
        }
    </style>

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

                    <!-- Form row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mb-3">{{text.PresentationCard}}</h4>
                                    <form>
                                        <div class="row">
                                            <div class="col-xl-2"></div>
                                            <div class="col-xl-7">
                                                <!-- Boton Personalizable de contacto -->
                                                <div class="row mb-3">
                                                    <label for="custom_button" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.TextCustomButton}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input v-model="user.CUSTOM_SAVE_CONTACT" type="text" class="form-control" id="custom_button" :placeholder="text.YourTextButton">
                                                    </div>
                                                </div>
                                                <!-- Teléfono -->
                                                <div class="row mb-3">
                                                    <label for="telefono" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.Telephone}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input v-model="user.TELEFONO" type="tel" class="form-control" id="telefono">
                                                    </div>
                                                </div>
                                                <!-- Correo -->
                                                <div class="row mb-3">
                                                    <label for="inputEmail1" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.Mail}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input v-model.trim="user.EMAIL_2" type="email" name="email" class="form-control" id="inputEmail1">
                                                    </div>
                                                </div>
                                                <!-- Empresa -->
                                                <div class="row mb-3">
                                                    <label for="empresa" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.Company}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input v-model.trim="user.EMPRESA" type="text" class="form-control" id="empresa">
                                                    </div>
                                                </div>
                                                <!-- Telefono 2 -->
                                                <div class="row mb-3">
                                                    <label for="telefono2" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.OtherTelephone}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input v-model="user.TELEFONO_2" type="tel" class="form-control" id="telefono2">
                                                    </div>
                                                </div>
                                                <!-- Cumpleaños -->
                                                <div class="row mb-3">
                                                    <label for="birthday" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.Birth}}</label>
                                                    <div class="col-sm-8 col-xl-9 col-xl-9--campo-fecha">
                                                        <input type="text" class="form-control" id="birthday" ref="birthdayInput" :placeholder="text.Birth">
                                                    </div>
                                                    <div class="col-1 d-flex align-items-center">
                                                        <button
                                                            type="button"
                                                            @click="limpiarFecha()"
                                                            class="btn btn-icon btn-icon-danger">
                                                            <i class="fe-trash-2"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <!-- Página web -->
                                                <div class="row mb-3">
                                                    <label for="pagina-web" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.Website}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input v-model.trim="user.PAGINA_WEB" v-on:blur="validar_prefijo_url(this.event.target.value, 'pagina_web')" type="text" class="form-control" id="pagina-web">
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </form>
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
    <!-- App js-->
    <script src="../tarjeta/assets-panel/js/app.min.js"></script>
    <!-- Vendor js -->

    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script src="https://hayageek.github.io/jQuery-Upload-File/4.0.11/jquery.uploadfile.min.js"></script>
    <script src="../tarjeta/assets/js/mode.js"></script>

    <!-- Datepicker -->
    <script src="../tarjeta/assets-panel/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>    

    <script>
        const permalink = `<?= $_REQUEST['permalink'] ?>`;
    </script>
    <script src="../tarjeta/tarjeta-contacto.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/left-sidebar.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
</body>

</html>