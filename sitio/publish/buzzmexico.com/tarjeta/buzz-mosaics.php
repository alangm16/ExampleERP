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

$headerTitle = "Gestiona tus Mosaicos";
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
                                    <h4 class="header-title mb-3">{{text.TextProfile}}</h4>
                                    <form>
                                        <div class="row">
                                            <div class="col-xl-2"></div>
                                            <div class="col-xl-7">
                                                
                                                                                              
                                               
                                             
                                                <!-- MOSAICOS -->
                                                <div class="row mb-1">
                                                    <label class="col-4 col-xl-3 form-label text-end btn-small-element">{{text.Gadgets}}</label>
                                                </div>
                                                <draggable v-model="mosaicos" :animation="200" :scroll-sensitivity="200" :force-fallback="true" handle=".mover-mosaicos" ghost-class="mosaico-ghost" @start="dragMosaico = true" @end="dragMosaico = false">
                                                    <transition-group type="transition" :name="!dragMosaico ? 'slide-mosaico' : null">
                                                        <div class="row py-3 row-custom-mosaicos" style="border-bottom: 2px dashed #ccc ;" v-for="(mosaico, idxMosaico) in mosaicos" :key="mosaico.ORDEN" :class="[{'mosaico-active': idxMosaico === mosaico_active, 'slide-top': idxMosaico === mosaico_animation_up, 'slide-bottom': idxMosaico === mosaico_animation_down, 'mosaico-oculto': mosaico.OCULTO !== '0' }, filtrarMosaicosPremium(mosaico) ]">
                                                            <label for="mosaico" class="col-sm-4 col-xl-3 col-form-label text-md-end">
                                                                {{text.NumGadget}} {{idxMosaico + 1}}
                                                            </label>
                                                            <div class="col-7 col-sm-6 col-xl-7 col-custom-mosaico">
                                                                <select class="form-select" v-model="mosaico.TIPO">
                                                                    <option v-for="tipo_mosaico in tipos_mosaicos" :value="tipo_mosaico.value">
                                                                        {{tipo_mosaico.text}}
                                                                        <!-- <span class="lock-select"> &#xf023; </span> -->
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
                                                            <type-imagen v-if="mosaico.TIPO === 'imagen'" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos"></type-imagen>
                                                            <type-carrusel v-if="mosaico.TIPO === 'carrusel'" :mosaico="mosaico" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :files_images_mosaicos="files_images_mosaicos"></type-carrusel>
                                                            <type-redes v-if="mosaico.TIPO === 'redes'" :mosaico="mosaico" :redes_sociales="redes_sociales"></type-redes>
                                                            <type-pdf v-if="mosaico.TIPO === 'pdf'" :user="user" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos" :files_pdfs_mosaicos="files_pdfs_mosaicos"></type-pdf>
                                                            <type-whats v-if="mosaico.TIPO === 'whats'" :user="user" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos"></type-whats>
                                                            <type-email v-if="mosaico.TIPO === 'email'" :user="user" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos"></type-email>
                                                            <type-reservacion v-if="mosaico.TIPO === 'reservacion'" :user="user" :images_mosaicos="images_mosaicos" :file_active="file_active" :subir_archivos="subir_archivos" :mosaico="mosaico" :files_images_mosaicos="files_images_mosaicos"></type-reservacion>
                                                        </div>
                                                    </transition-group>
                                                </draggable>
                                                <div class="row">
                                                    <label for="mosaico" class="col-sm-4 col-xl-3 col-form-label text-md-end">
                                                        <a @click="addMosaico()" class="btn btn-primary waves-effect waves-light">{{text.Add}}</a>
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
    
    <script>
        const permalink = `<?= $_REQUEST['permalink'] ?>`;
    </script>
    <script src="../tarjeta/buzz-mosaics.js?version=<?= VERSION ?>" type="module"></script>
    <script src="../tarjeta/left-sidebar.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
    <script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>
    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js"></script>
    <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>

</body>

</html>

<script>
    console.log(guardarTexto);
</script>