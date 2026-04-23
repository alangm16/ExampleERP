<?php require('validar_sesion.php'); ?>
<?= $logged_inversionista["ID"] ? '<script>var id = ' . $logged_inversionista["ID"] . '</script>' : '<script>var id = null </script>' ?>
<?= $_SESSION["proyecto_sesion"]->ID ? '<script>var id_proyecto = "' . $_SESSION["proyecto_sesion"]->ID . '";</script>' : '<script>var id_proyecto = null; </script>' ?>

<?php echo "<script> var barra_panel_inversionista = 'pills_tab_barra_panel_inversionista'; </script>";?>
<!--====== PAGE TITLE PART START ======-->
<style>
    .page-title-area .page-title-content::before {
        display: none;
    }

    .blog-author {
        margin-bottom: 20vh !important;
        margin-left: 10vh;
    }

    .blog-author .mx-0 {
        height: 25vh;
        background-color: #fff;
    }

    .blog-author__image img {
        height: 25vh !important;
        width: 50vh !important;
        border-radius: 15px !important;
    }

    /*.list{
        min-height: 25vh;
        position: absolute;
        display: grid;
        place-content: center;
    }*/
    
    .list-circle {
        position: relative;        
        width: 30px;
        /*height: 30px;*/
        top: -25%;
        -moz-border-radius: 50%;
        -webkit-border-radius: 50%;
        border-radius: 50%;
        background: #fff;
        border: solid 5px #b79f5b;
    }

    .noti .list-circle::after{
        content: '';
        width: 0.2vw;      
        height: 50vh;          
        top:0;
        left: 33%;       
        background-color: #b79f5b;
        position: absolute;   
        z-index: -2;     
    }
    
    .noti:last-of-type  .list-circle::after{
        content: '';
        width: 2vw;      
        height: 50vh;          
        top:0;
        left: -1vw;       
        background-color: #fff;
        position: absolute;   
        z-index: -1;         
    }       
    
    @media only screen and (min-width: 990px) {
        aside {
            margin-left: 2vw;
        }        
    }
    @media only screen and (min-width: 768px) {
        .list-circle {
            height: 30px!important;
            border: solid 0.5vw #b79f5b!important;
            top: 0;
        }
        .noti .list-circle::after{
            width: 0.5vw;
            left: 32.5%;
            height: 65vh!important;
        }
        
        .noti:last-of-type  .list-circle::after{
            width: 0.5vw;
            left: 32.5%;  
            height: 65vh!important;      
        }
        .descripcion-noticia-size{
            font-size: 1.5em!important;
        }
    }
    @media only screen and (max-width: 767px) {
        .descripcion-noticia-size{
            font-size: calc(1vh+1vw)!important;
        }
    }
</style>
<section class="page-title-area bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PROYECTOS"]["imagen-misproyectos-1"][0]; ?>);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-title-content">
                    <h3 class="title poppins-medium p-title-panel-inv">Noticias</h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb poppins-regular">
                            <li class="breadcrumb-item"><a style="display: none;" href="#">Noticias</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== PAGE TITLE PART ENDS ======-->

<!--====== EXPLORE PART START ======-->

<section class="explore-area" id="container-panel">
    <aside id="aside">
        <section class="faq-design-area pb-120">
            <div class="container-lg">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="faq-tab-btn">
                            <ul class="nav nav-pills justify-content-between flex-row flex-lg-column" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link nav-item-a nav-item-my-projects active-my-projects-top" href="./proyectos-user">
                                        <img class="" src="<?= $ref_rel; ?>assets/images/user-icons/briefing-white.png" />
                                        <span>Proyectos</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link nav-item-a nav-item-my-projects middle-element-selector" href="./tablero-inversiones">
                                        <img class="" src="<?= $ref_rel; ?>assets/images/user-icons/table-white.png" />
                                        <span>Tablero de Inversiones</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link nav-item-a nav-item-my-projects middle-element-selector" href="./gestor-archivos">
                                        <img class="" src="<?= $ref_rel; ?>assets/images/user-icons/paper-white.png" />
                                        <span>Gestor de Archivos</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link nav-item-a nav-item-my-projects active-my-projects middle-element-selector" href="./noticias">
                                        <img class="" src="<?= $ref_rel; ?>assets/images/user-icons/newspaper-black.png" />
                                        <span>Noticias</span>
                                    </a>
                                </li>
                                <li class="nav-item nav-item-my-projects-last">
                                    <a class="nav-link nav-item-a nav-item-my-projects" href="./panel-inversionista-propiedades-disponibles">
                                        <img class="" src="<?= $ref_rel; ?>assets/images/user-icons/build-white.png" />
                                        <span>Inversiones Disponibles</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </aside>
    <div class="container-fluid container-lg content-panel" id="content-tablero-noticias">
        <!--====== EXPLORE PART START ======-->
        <section class="explore-area">
            <div class="row align-items-stretch">
                <div style="display: none;" class="col-12">
                    <h3 class="poppins-medium" style="margin-bottom: 1em;">Noticias Generales:</h3>
                    <div class="row align-items-stretch" style="margin-top: 1em;">
                        <div v-if="notigen.length === 0" class="col-11">
                            <div class="alert alert-secondary poppins-regular" role="alert">
                                No se encontraron noticias
                            </div>
                        </div>
                        <div class="col-11" v-for="noticia in notigen">
                            <div class="blog-author">
                                <div class="w-100 row mx-0">
                                    <div class="col-md-3 align-self-center">
                                        <div class="blog-author__image">
                                            <a class="test-popup-link" :href="noticia.IMAGEN ? '<?= $global_public_repo ?>/' + noticia.IMAGEN : 'assets/images/sin-imagen.jpg'" alt="Imagen noticia"> <img :src="noticia.IMAGEN ? '<?= $global_public_repo ?>/' + noticia.IMAGEN : 'assets/images/sin-imagen.jpg'" alt="Imagen noticia" class="d-block mx-auto" style="max-height: 150px; object-fit: contain"></a>
                                        </div><!-- /.blog-author__image -->
                                    </div>
                                    <div class="col-md-9 bg-orange">
                                        <div class="blog-author__content py-4 pl-0">
                                            <h3 class="poppins-medium">
                                                <strong>
                                                    {{noticia.TITULO}}
                                                </strong>
                                            </h3>
                                            <p style="font-size: 15px; line-height: inherit;" class="text-dark poppins-regular">
                                                {{noticia.DESCRIPCION}}
                                            </p>
                                            <!-- <div class="separator"></div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-dark">
                                                    <strong>Autor: </strong> lorem
                                                </span>
                                                <a href="#" class="text-dark">Leer más</a>
                                            </div> -->
                                        </div><!-- /.blog-author__content -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 n-content-subtitle">
                    <h3 class="poppins-medium n-subtitle" style="margin-bottom: 20px;">Noticias por proyecto</h3>
                    <select v-if="proyectos.length > 0" v-model="proyecto" v-on:change="obtener_noticias" class="custom-select poppins-regular n-select-subtitle">
                        <option :value="'todos'">Todos los proyectos</option>
                        <option v-for="proyecto in proyectos" v-bind:value="proyecto.ID_PROYECTO">{{proyecto.NOMBRE}}</option>
                    </select>
                    <div v-if="proyectos.length === 0" class="alert alert-secondary poppins-regular" role="alert">
                        No se encontraron proyectos
                    </div>
                </div>
                <div v-show="loanding" class="col-12 text-center">
                    <div class="spinner-border text-warning mb-3" style="width: 3rem; height: 3rem;" role="status">
                        <span class="sr-only span-regular-num">Loading...</span>
                    </div>
                </div>
                <div v-if="noticias.length === 0" class="col-12">
                    <div class="alert alert-secondary poppins-regular" role="alert">
                        No se encontraron noticias
                    </div>
                </div>

                <div class="col-12 noti" v-for="noticia in noticias">
                    
                    <div class="row" style="padding-bottom: 8%;">
                            <div class="col-1 list d-flex justify-content-center align-items-center">
                                <div class="list-circle"></div>                 
                            </div>
                            <div class="col-11 d-flex">
                                <div class="col-4">
                                    <a class="test-popup-link" :href="noticia.IMAGEN ? '<?= $global_public_repo ?>/' + noticia.IMAGEN : 'assets/images/sin-imagen.jpg'">
                                        <img :src="noticia.IMAGEN ? '<?= $global_public_repo ?>/' + noticia.IMAGEN : 'assets/images/sin-imagen.jpg'" alt="Imagen noticia" class="d-block n-image-noticia">
                                    </a>
                                    <div class="row d-flex justify-content-between">
                                        <h4 class="col-sm-12 col-md-9 poppins-medium n-title-custom text-dark">
                                            <strong>
                                                {{noticia.TITULO}}
                                            </strong>
                                        </h4>
                                        <div style="line-height: inherit;" class="col-sm-12 col-md-3 poppins-regular n-title-custom text-muted text-center">
                                            <strong>
                                                {{new Date(noticia.FECHA_CREACION).toLocaleDateString('es-MX')}}
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-7">
                                    <div class="col-sm-4 col-md-12 col-md-12 descripcion-noticia-size" style="font-family: Poppins Medium !important; color: black;">
                                        {{noticia.DESCRIPCION}}
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
                <!--div class="col-12 noti" v-for="noticia in noticias">
                    <div class="col-1 list">
                        <span class="list-circle">                            
                        </span>                        
                    </div>                    
                    <div class="col-11">
                        <div class="blog-author n-content-noticia">
                            <div class="w-100 row mx-0">
                                <div class="col-md-4 h-100 align-self-center n-div-image-noticia d-block">
                                    <div class="blog-author__image mb-4">
                                        <a class="test-popup-link n-a-image-noticia" :href="noticia.IMAGEN ? '<?= $global_public_repo ?>/' + noticia.IMAGEN : 'assets/images/sin-imagen.jpg'">
                                            <img :src="noticia.IMAGEN ? '<?= $global_public_repo ?>/' + noticia.IMAGEN : 'assets/images/sin-imagen.jpg'" alt="Imagen noticia" class="d-block mx-auto n-image-noticia"></a>
                                    </div>< /.blog-author__image>
                                    <div class="d-flex justify-content-between">
                                        <h4 class="poppins-medium n-title-custom text-dark">
                                            <strong>
                                                {{noticia.TITULO}}
                                            </strong>
                                        </h4>
                                        <p style="line-height: inherit;" class="poppins-regular n-title-custom text-muted">
                                            <strong>
                                                {{new Date(noticia.FECHA_CREACION).toLocaleDateString('es-MX')}}
                                            </strong>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="blog-author__content py-4 pl-0 n-textarea-noticia">
                                        <div class="d-flex justify-content-between">
                                        </div>
                                        <h4 style="line-height: inherit;" class="text-dark poppins-medium">
                                            <strong>
                                                {{noticia.DESCRIPCION}}
                                            </strong>
                                        </h4>
                                        < <div class="separator"></div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-dark">
                                            <strong>Autor: </strong> lorem
                                        </span>
                                        <a href="#" class="text-dark">Leer más</a>
                                    </div>>
                                    </div>< /.blog-author__content>
                                </div>
                            </div>
                        </div>
                    </div>
                </div-->
            </div>
        </section>
    </div>
</section>

<!--====== EXPLORE PART ENDS ======-->