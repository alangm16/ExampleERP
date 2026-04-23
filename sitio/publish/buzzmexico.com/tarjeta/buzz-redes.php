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

$headerTitle = "Gestiona tus Redes Sociales";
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
    <link rel="stylesheet" type="text/css" href="../tarjeta/assets/css/jquery.ccpicker.css">
    <link rel="stylesheet" href="../tarjeta/assets/css/mode.css" />
    <link rel="stylesheet" href="https://unpkg.com/tippy.js@6/animations/scale-extreme.css"/>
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
</head>

<style>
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

</style>

<body class="loading" data-layout='{"mode": "light", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "light", "size": "default", "showuser": true}, "topbar": {"color": "light"}, "showRightSidebarOnPageLoad": true}'>
    <!-- Begin page -->
    <div id="wrapper">
        <!-- Topbar Start -->
        <?php
        include("./top-start.php");
        ?>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <?php
        include("./left-sidebar.php");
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
                                                <div class="row">
                                                    <label class="col-md-4 col-xl-3 col-form-label text-md-end">{{text.SocialMedia}}</label>
                                                </div>
                                                <div class="row mt-3" v-for="(red_usuario,idx) in redes_usuario">
                                                    <center v-if="!red_usuario.PERMISO_EDICION"> <em> <span class="text-muted"> La administración de tu empresa ha prohibido la edición de esta red </span> </em> </center>
                                                    <div class="col-2 col-sm-3 d-flex justify-content-md-end mb-2 mb-sm-0">
                                                        <img v-if="red_usuario.ICONO" :src="`../tarjeta/assets/img/social_networks/${red_usuario.ICONO}`" width="32px" height="32px" alt="">
                                                    </div>
                                                    <div class="col-sm-6 col-xl-7 d-flex flex-column">
                                                        <div class="form-group">
                                                            <select id="redes-sociales" class="form-select" v-model="red_usuario.ID_RED_SOCIAL" value="redes_sociales[0].ID" v-bind:disabled="!red_usuario.PERMISO_EDICION || !redesDisponibles">
                                                                <option disabled :value="''">{{text.Media}}</option>
                                                                <option v-for="red in redes_sociales" :value="red.ID" >
                                                                    {{red.NOMBRE}}
                                                                </option>
                                                            </select>
                                                            <span class="text-muted"> {{text.Media}} </span>
                                                        </div>
                                                        <div class="form-group">
                                                            <input v-model="red_usuario.LINK" v-on:blur="validar_prefijo_url(this.event.target.value, idx, 'redes_usuario')" type="text" class="form-control" id="" :placeholder="text.Link" v-bind:disabled="!red_usuario.PERMISO_EDICION || !redesDisponibles">
                                                            <span class="text-muted">{{text.Link}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-2 mt-1 mt-md-0">
                                                        <i v-if="redes_usuario.length > 1 && red_usuario.PERMISO_EDICION && redesDisponibles" @click="eliminarRedUsuario(red_usuario, idx)" class="fe-trash-2 text-danger c-pointer mr-1" style="font-size: 23px;"></i>
                                                    </div>
                                                </div>
                                                <div class="row mt-2 mb-3">
                                                    <div class="col-4 col-xl-3 d-grid btn-small-element">
                                                        <a v-if="redes_usuario.length < 4 && redesDisponibles" @click="agregarRedUsuario()" class="btn btn-primary waves-effect waves-light ">{{text.Add}}</a>
                                                    </div>
                                                </div>
                                                
                                                <div class="row mb-3">
                                                    <label for="contacto" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.ContactMethod}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <select id="contacto" class="form-select" v-model="contactame.tipo" @change="updateContactType" v-bind:disabled="!redesDisponibles">
                                                            <option v-for="(contact, index) in text.Contacts" :value="contact" :key="index">{{contact}}</option>
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="texto-boton" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.ButtonText}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input v-model="contactame.texto" type="text" class="form-control" id="texto-boton" :placeholder="text.ContactMe" v-bind:disabled="!redesDisponibles">
                                                    </div>
                                                </div>

                                                <div class="row mb-3" v-show="contactame.tipo === text.Contacts[2]">
                                                    <label for="link-contacto" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.ContactLink}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input v-model="contactame.link" v-on:keypress="verificarCambio" v-on:keyup.delete="verificarCambio" v-on:blur="validar_prefijo_url(this.event.target.value, 0, 'link_contacto')" type="text" class="form-control" id="link-contacto" placeholder="Link de la url de tu botón" v-bind:disabled="!redesDisponibles">
                                                    </div>
                                                </div>
                                                <div class="row mb-3" v-show="contactame.tipo === text.Contacts[0]">
                                                    <label for="numero-telefono" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.PhoneNum}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <div style="display: grid; grid-template-columns: 100px calc(100% - 100px);">
                                                        <input id="txtWhatsapp"
                                                            v-model="contactame.numero" v-on:keypress="verificarCambio" v-on:keyup.delete="verificarCambio"
                                                            @blur="validar_codigo_banderas()"
                                                            class="form-control"
                                                            type="text" :placeholder="text.Example" v-bind:disabled="!redesDisponibles">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3" v-show="contactame.tipo === text.Contacts[1]">
                                                    <label for="dir-correo" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.Email}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input id="Email"
                                                            v-model="contactame.link" v-on:keypress="verificarCambio" v-on:keyup.delete="verificarCambio"
                                                            class="form-control"
                                                            type="email" 
                                                            placeholder="Ejemplo: correo12@correo.com" v-bind:disabled="!redesDisponibles">
                                                    </div>
                                                </div>
                                                <div class="row mb-3" v-show="contactame.tipo === text.Contacts[0]">
                                                    <label for="saludo-contacto" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.DefaultMessage}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input v-model="contactame.saludo_contacto" v-on:keypress="verificarCambio" v-on:keyup.delete="verificarCambio" type="text" class="form-control" id="saludo-contacto" :placeholder="text.InitialGreeting">
                                                    </div>
                                                </div>
                                                <!-- Link Personalizado -->
                                                <!-- <div class="row mb-3" Style="display:flex; align-items: center;">
                                                    <label for="url_redirecc" class="col-sm-4 col-xl-3 col-form-label text-md-end">Link Personalizado
                                                        <button id="linkinfo" class="button-question-mark">
                                                            <span class="iconify" data-icon="akar-icons:question" style="color: gray;"></span>
                                                        </button>
                                                    </label>
                                                    <div class="col-sm-7 col-xl-8 d-flex flex-column">
                                                        <input v-model="url_redireccion" v-on:blur="validar_prefijo_url(this.event.target.value, 0, 'url_redirecc')" type="text" class="form-control" id="url_redirecc" placeholder="https://">
                                                    </div>
                                                    <div class="col-1 mt-1 mt-md-0 d-flex">
                                                        <i @click="url_redireccion=''" class="fe-trash-2 text-danger c-pointer mr-1" style="font-size: 23px;"></i>
                                                    </div>
                                                
                                                </div>
                                                 -->
                                                <!-- Link Personalizado -->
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
                <button v-if="redesDisponibles && !guardando" class="btn btn-success waves-effect waves-light" type="button" @click="guardarDatos()">
                    <i class="mdi mdi-content-save"></i>
                </button>
                <button v-else class="btn btn-success waves-effect waves-light" type="button" disabled>
                    <i class="mdi mdi-content-save"></i>
                </button>
            </div>
            <!-- Footer Start -->
            <?php
            include("./footer.php");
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
    <script type="text/javascript" src="../tarjeta/assets/js/jquery.ccpicker.min.js"></script>
    <script>
        const permalink = `<?= $_REQUEST['permalink'] ?>`;
    </script>
    <script src="../tarjeta/buzz-redes.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/left-sidebar.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/assets/js/mode.js"></script>
    <script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
        <!-- Tippy -->
    <!-- Versión de Desarrollo -->
    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js"></script>
    <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>
    
    <!-- Versión de Producción -->
    <!-- <script src="https://unpkg.com/@popperjs/core@2"></script>
    <script src="https://unpkg.com/tippy.js@6"></script> -->
        <!-- End Tippy -->
    <script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>
    <script>
      tippy('#linkinfo', {
        content: 'Llena el siguiente campo con una URL a tu página personal si deseas que los visitantes sean redirigidos ahí al seguir el enlace de tu Tarjeta de Presentación.',
        animation: 'scale-extreme',
    });
    </script>
</body>
<style>
    .icono_banderas {
        display: grid;
        grid-template-columns: 100px calc(100% - 100px);
    }
</style>

</html>