<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
</head>
<body class="page body_style_wide body_filled article_style_stretch scheme_dark top_panel_show top_panel_over sidebar_hide">
        <!-- Body Wrap -->
        <div class="body_wrap" id="galeria-vue">
            <!-- Page Wrap -->
            <div class="page_wrap">
            <?php require "./header.php"; ?>

            <!-- Breadcrumbs -->
            <div class="top_panel_title top_panel_style_8 title_present breadcrumbs_present scheme_original">
                <div class="top_panel_title_inner top_panel_inner_style_8">
                    <div class="content_wrap">
                        <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Galería</h1>
                        <div class="breadcrumbs">
                            <a class="breadcrumbs_item home" href="inicio">Inicio</a>
                            <span class="breadcrumbs_delimiter"></span>
                            <span class="breadcrumbs_item current">Galería</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Breadcrumbs -->
            <!-- Categorias -->
            <div class="container" style="margin-top: 2rem;">
                <div class="row">
                    <div class="col-4">
                        <select class="form-select fw-bold" v-model="categoriaSeleccionada" placeholder="Categorías">
                            <option disabled selected value="">Selecciona una categoría</option>
                            <option v-for="categoria in ArraydataCategorias" :key="categoria.ID" :value="categoria.ID">{{ categoria.CATEGORIA }}</option>
                        </select>
                    </div>
                    <div class="col">
                        <button class="btn btn-danger text-white fw-bold" @click="filtrarImagenes">Filtrar</button>
                        <button class="btn btn-secondary text-white fw-bold" @click="quitarFiltro" v-if="categoriaSeleccionada !== null">
                            <i class="fas fa-xmark"></i>
                        </button>
                    </div>
                </div>
            </div>
            <!-- /Categorias -->
            <!-- Galeria -->
            <div class="container" style="margin-top: 2rem;">
                <div class="row d-flex flex-wrap">
                    <div class="col-md-4 col-12" v-for="(imagen, index) in imagenesMostradasComputed" :key="index">
                        <div class="image-container" style="width: 100%; height: 350px; overflow: hidden; border-radius: 8px; margin-bottom: 10px;">
                            <img class="w-100 h-100 img-fluid" :src="global_public_repo + '/foto_producto/' + imagen.IMAGEN" :alt="imagen.IMAGEN" style="object-fit: fit;">
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Galeria -->
            

            <!-- Footer && Copyright -->
            <div id="footer">
                <?php require "./footer.php"; ?>
            </div>
            <!-- /Footer && /Copyright -->
            </div>
            <!-- /Page Wrap -->
        </div>
        <!-- /Body Wrap -->
</body>

<a href="#" class="scroll_to_top icon-up" title="Scroll to top"></a>

<script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="text/javascript" src="assets/js/jquery/jquery.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>

<script type="text/javascript" src="assets/js/_packed.js"></script>
<script type="text/javascript" src="assets/js/main.min.js"></script>

<script type="text/javascript" src="assets/js/vendor/revslider/jquery.themepunch.tools.min.js"></script>
<script type="text/javascript" src="assets/js/vendor/revslider/jquery.themepunch.revolution.min.js"></script>

<script type="text/javascript" src="assets/js/vendor/revslider/revolution.extension.slideanims.min.js"></script>
<script type="text/javascript" src="assets/js/vendor/revslider/revolution.extension.layeranimation.min.js"></script>
<script type="text/javascript" src="assets/js/vendor/revslider/revolution.extension.navigation.min.js"></script>

<script type="text/javascript" src="assets/js/rev-slider2.min.js"></script>

<script type="text/javascript" src="assets/js/core.utils.min.js"></script>
<script type="text/javascript" src="assets/js/core.init.min.js"></script>
<script type="text/javascript" src="assets/js/template.init.min.js"></script>

<script type="text/javascript" src="assets/js/shortcodes.min.js"></script>
<script type="text/javascript" src="assets/js/core.messages.min.js"></script>

<script type="text/javascript" src="assets/js/vendor/magnific/jquery.magnific-popup.min.js"></script>
<script type="text/javascript" src="assets/js/vendor/swiper/swiper.min.js"></script>

<script type="text/javascript" src="assets/js/vendor/isotope/dist/isotope.pkgd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

