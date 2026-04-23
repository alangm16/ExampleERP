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

$headerTitle = "Gestiona tu Card y BUZZ Profile";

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
    <!-- Global site tag (gtag.js) - Google Analytics -->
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
                                    <h4 class="header-title mb-3">Sitio Web</h4>
                                    <form>
                                        <div class="row">
                                            <div class="col-xl-2"></div>
                                            <div class="col-xl-7">
                                                <div class="row mb-3">
                                                    <label class="col-sm-4 col-xl-3 col-form-label text-md-end" style="margin-top: -10px">Vistas</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <div type="text"><i class="fe-eye" style="font-size: 15px;"></i> {{this.user.VIEWS}} personas han visto tu perfil</div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-sm-4 col-xl-3"></div>
                                                    <div class="col-sm-8 col-xl-9 custom-user-permalink">
                                                        <span>hola.buzz/</span>
                                                        <input v-model="user.PERMALINK_PROFILE" v-on:blur="crear_permalink_profile" type="text" class="form-control" id="usuario">
                                                        <span class="text-muted">El usuario solo puede tener letras, números y guiones medios, sin caracteres especiales ni espacios</span>
                                                    </div>
                                                </div>                                                
                                                <div class="row mb-3">
                                                    <div class="col-sm-4 col-xl-3"></div>
                                                    <div class="col-sm-8 col-xl-9 custom-user-permalink">
                                                        <span>Contraseña</span>
                                                        <input v-model="user.PASSWORD_PERFIL" class="form-control">
                                                        <span class="text-muted">Puedes proteger tu perfil con contraseña, para que solo las personas con ella puedan entrar a tu perfil</span>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="filePhotoProfile" class="col-sm-4 col-xl-3 col-form-label text-md-end">Foto de Perfil</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input id="filePhotoProfile" accept="image/*" type="file" class="dropify" :data-default-file="user.FOTO_PROFILE ? `<?= $global_public_repo ?>/${user.FOTO_PROFILE}` : `../tarjeta/assets/img/user_buzz.png`" @change="upload_photo_profile" data-max-file-size="5M"/>
                                                        <img class="d-none" id="imgfilePhotoProfile" :src="`<?= $global_public_repo ?>/${user.FOTO_PROFILE}`" v-if="user.FOTO_PROFILE">
                                                        <img class="d-none" id="imgfilePhotoProfile" :src="`..tarjeta/tarjeta/assets-panel/img/main_photo.jpg`" v-if="!user.FOTO_PROFILE">
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="fileBackgroundProfile" class="col-sm-4 col-xl-3 col-form-label text-md-end">Header</label>
                                                    <div class="col-sm-8 col-xl-9">
                                                        <input id="fileBackgroundProfile" accept="image/*" type="file" class="dropify" :data-default-file="user.FONDO_PROFILE ? `<?= $global_public_repo ?>/${user.FONDO_PROFILE}` : `../tarjeta/assets/img/sin-imagen.jpg`" @change="upload_background_profile" data-max-file-size="5M"/>
                                                        <img id="imgfileBackgroundProfile" class="d-none" :src="`<?= $global_public_repo ?>/${user.FONDO_PROFILE}`" v-if="user.FONDO_PROFILE">
                                                        <img id="imgfileBackgroundProfile" class="d-none" :src="`../tarjeta/tarjeta/assets-panel/img/main_bg.png`" v-if="!user.FONDO_PROFILE">
                                                    </div>
                                                </div>
                                                <!-- MOSAICOS -->
                                                <div class="row mb-1">
                                                    <label class="col-4 col-xl-3 form-label text-end btn-small-element">Mosaicos</label>
                                                </div>
                                                <draggable v-model="mosaicos" :animation="200" :scroll-sensitivity="200" :force-fallback="true" handle=".mover-mosaicos" ghost-class="mosaico-ghost" @start="dragMosaico = true" @end="dragMosaico = false">
                                                    <transition-group type="transition" :name="!dragMosaico ? 'slide-mosaico' : null">
                                                        <div class="row py-3 row-custom-mosaicos" style="border-bottom: 2px dashed #ccc ;" v-for="(mosaico, idxMosaico) in mosaicos" :key="mosaico.ORDEN" :class="[{'mosaico-active': idxMosaico === mosaico_active, 'slide-top': idxMosaico === mosaico_animation_up, 'slide-bottom': idxMosaico === mosaico_animation_down, 'mosaico-oculto': mosaico.OCULTO !== '0' }, filtrarMosaicosPremium(mosaico) ]">
                                                            <label for="mosaico" class="col-sm-4 col-xl-3 col-form-label text-md-end">
                                                                Mosaico {{idxMosaico + 1}}
                                                            </label>
                                                            <div class="col-7 col-sm-6 col-xl-7 col-custom-mosaico">
                                                                <select class="form-select" v-model="mosaico.TIPO">
                                                                    <option v-for="tipo_mosaico in tipos_mosaicos" :value="tipo_mosaico.value" :disabled="tipo_mosaico.value === ''" v-if="isTheMosaicAvailableForCurrentUser(tipo_mosaico.value)">
                                                                        {{tipo_mosaico.text}}
                                                                    </option>
                                                                </select>
                                                            </div>
                                                            <div class="col-5 col-sm-2 col-custom-mosaico col-custom-mosaico-icons">
                                                                <!-- order-last order-sm-0 mt-2 mt-sm-0 -->
                                                                <i v-if="mosaicos.length > 1" @click="deleteMosaico(mosaico, idxMosaico)" class="fe-trash-2 text-danger c-pointer mr-1" style="font-size: 20px;"></i>
                                                                <i v-if="mosaicos.length > 1" @click="visibilityMosaico(idxMosaico)" v-bind:class="[mosaico.OCULTO === '0' ? 'fe-eye-off' : 'fe-eye', 'text-primary c-pointer mr-1']" style="font-size: 20px;"></i>
                                                                <i v-if="mosaico.TIPO !== 'redes'" @click="agendarMosaico(mosaico, idxMosaico)" class="fe-calendar text-primary c-pointer mr-1" style="font-size: 20px;"></i>
                                                                <i v-if="mosaicos.length > 1" class="fe-move text-primary c-pointer mr-1 mover-mosaicos" style="font-size: 20px;"></i>
                                                                <i v-if="mosaico.TIPO === 'titulo'" @click="colapsarGrupoTitulo(idxMosaico)" :class="[ mosaico.MOSTRAR === '1' ? 'fe-chevron-up' : 'fe-chevrons-down' , 'text-primary mr-1']" style="font-size: 20px;"></i>
                                                            </div>
                                                            <type-video v-if="mosaico.TIPO === 'video'" :mosaico="mosaico"></type-video>
                                                            <type-embeded v-if="mosaico.TIPO === 'embeded'" :mosaico="mosaico"></type-embeded>
                                                            <type-titulo v-if="mosaico.TIPO === 'titulo'" :mosaico="mosaico"></type-titulo>
                                                            <type-texto v-if="mosaico.TIPO === 'texto'" :mosaico="mosaico"></type-texto>
                                                            <type-link v-if="mosaico.TIPO === 'link'" :user="user" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos"></type-link>
                                                            <type-imagen v-if="mosaico.TIPO === 'imagen' && user.TIPO === 'premium'" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos"></type-imagen>
                                                            <type-carrusel v-if="mosaico.TIPO === 'carrusel'" :mosaico="mosaico" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :files_images_mosaicos="files_images_mosaicos"></type-carrusel>
                                                            <type-redes v-if="mosaico.TIPO === 'redes'" :mosaico="mosaico" :redes_sociales="redes_sociales"></type-redes>
                                                            <type-pdf v-if="mosaico.TIPO === 'pdf'" :user="user" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos" :files_pdfs_mosaicos="files_pdfs_mosaicos"></type-pdf>
                                                            <type-whats v-if="mosaico.TIPO === 'whats'" :user="user" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos"></type-whats>
                                                            <type-email v-if="mosaico.TIPO === 'email'" :user="user" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos"></type-email>
                                                        </div>
                                                    </transition-group>
                                                </draggable>
                                                <div class="row">
                                                    <label for="mosaico" class="col-sm-4 col-xl-3 col-form-label text-md-end">
                                                        <a @click="addMosaico()" class="btn btn-primary waves-effect waves-light">Agregar</a>
                                                    </label>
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
    <script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
    
    <script>
        const permalink = `<?= $_REQUEST['permalink'] ?>`;
    </script>
    <script src="../tarjeta/buzz-profile.js?version=<?= VERSION ?>" type="module"></script>
    <script src="../tarjeta/left-sidebar.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>
    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js"></script>
    <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>

</body>

</html>