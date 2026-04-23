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


 $headerTitle = "Gestiona tu Sitio Web";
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
                                    <h4 class="header-title mb-3">{{text.Website}}</h4>
                                    <form>
                                        <div class="row">
                                            <div class="col-xl-2"></div>
                                            <div class="col-xl-7">
                                                <div class="row mb-3">
                                                    <label class="col-sm-4 col-xl-3 col-form-label text-md-end" style="margin-top: -10px">{{text.Views}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <div type="text"><i class="fe-eye" style="font-size: 15px;"></i> {{this.user.VIEWS + " " + text.NumbersViews}}</div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-sm-4 col-xl-3"></div>
                                                    <div class="col-sm-8 col-xl-9 custom-user-permalink">
                                                        <span>{{text.UserPermalink}}</span>
                                                        <input v-model="user.PERMALINK_PROFILE" v-on:blur="crear_permalink_profile" type="text" class="form-control" id="usuario">
                                                        <span class="text-muted">{{text.TextIndication}}</span>
                                                    </div>
                                                </div>                                                
                                                <div class="row mb-3">
                                                    <div class="col-sm-4 col-xl-3"></div>
                                                    <div class="col-sm-8 col-xl-9 custom-user-permalink">
                                                        <span>{{text.TextPassword}}</span>
                                                        <input v-model="user.PASSWORD_PERFIL" class="form-control">
                                                        <span class="text-muted">{{text.PasswordIndication}}</span>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="filePhotoProfile" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.ProfilePicture}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <div class="dropify-wrapper has-preview" @click="activateFile('filePhotoProfile')">
                                                            <div class="dropify-message"><span class="file-icon">
                                                                    <p>Seleccionar archivo</p>
                                                                </span>
                                                            </div>
                                                            <div class="dropify-loader" style="display: none;"></div>
                                                            <input accept="image/*" type="file" @change="fileUpload" id="filePhotoProfile" style="display:none;" data-max-file-size="5M" v-bind:disabled="!user.FOTO_PUBLICO_ACTIVA">
                                                            <div class="dropify-preview" style="display: block;">
                                                                <span class="dropify-render">
                                                                    <img id="imgfilePhotoProfile" :src="getImagePreview('imgfilePhotoProfile', user.FOTO_PROFILE, '../tarjeta/assets/img/user_buzz.png')">
                                                                </span>
                                                                <div class="dropify-infos">
                                                                    <div class="dropify-infos-inner">
                                                                        <p class="dropify-infos-message">{{user.FOTO_PUBLICO_ACTIVA? text.FileDropIndication : 'La administración de tu empresa no permite este cambio'}}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="fileBackgroundProfile" class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.HeaderText}}</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <div class="dropify-wrapper has-preview" @click="activateFile('fileBackgroundProfile')">
                                                            <div class="dropify-message"><span class="file-icon">
                                                                    <p>Seleccionar archivo</p>
                                                                </span>
                                                            </div>
                                                            <div class="dropify-loader" style="display: none;"></div>
                                                            <input accept="image/*" type="file" @change="fileUpload" id="fileBackgroundProfile" style="display:none;" data-max-file-size="5M" v-bind:disabled="!user.PORTADA_PUBLICO_ACTIVA">
                                                            <div class="dropify-preview" style="display: block;">
                                                                <span class="dropify-render">
                                                                    <img id="imgfileBackgroundProfile" :src="getImagePreview('imgfileBackgroundProfile', user.FONDO_PROFILE, '../tarjeta/assets/img/sin-imagen.jpg')">
                                                                </span>
                                                                <div class="dropify-infos">
                                                                    <div class="dropify-infos-inner">
                                                                        <p class="dropify-infos-message">{{user.PORTADA_PUBLICO_ACTIVA? text.FileDropIndication : 'La administración de tu empresa no permite este cambio'}}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label class="col-sm-4 col-xl-3 col-form-label text-md-end">{{text.EnableCOntactForm}}</label>
                                                    <div class="col-sm" style="margin-top: 10px;">
                                                        <div v-if="user.BOTON_CONTACTAME === '0'">
                                                            <div class="form-check form-switch" style="font-size: 25px">
                                                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchBtnContactame">
                                                            
                                                            </div>
                                                        </div>
                                                        <div v-if="user.BOTON_CONTACTAME === '1'">
                                                        <div class="form-check form-switch" style="font-size: 25px">
                                                            <input class="form-check-input"  type="checkbox" role="switch" id="flexSwitchBtnContactame" checked>
                                                            </div>
                                                        </div> 
                                                    </div>
                                                </div>
                                            </div>
                                                <!-- MOSAICOS -->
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
    <script src="../tarjeta/buzz-public.js?version=<?= VERSION ?>" type="module"></script>
    <script src="../tarjeta/left-sidebar.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>
    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js"></script>
    <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>

</body>

</html>