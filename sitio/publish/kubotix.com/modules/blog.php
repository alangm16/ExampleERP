
<style>
    .page-title-area {
        background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["Blog"]["imagen-banner"][0]; ?>);
        background-position-y: 89%;
    }
    .blog-area{
        padding-top: 4vh;
    }
    .sidebar-widget-area .widget.widget-adds {
        background: url(<?php echo $global_public_repo . '/' . $SECCIONES["Blog"]["banner-imagen"][0]; ?>) no-repeat;
    }
</style>

<div class="page-title-area">
    <div class="container">
        <div class="content text-center">
            <h1 class="montserrat-font text-white"><?php echo $SECCIONES["Blog"]["titulo-banner"][0]; ?></h1>
        </div>
    </div>
</div>
<!-- End Page Title area -->

<!-- Start Blog Area -->
<div id="vue-app-blog" class="blog-area blog-with-sidebar pb-90">
    <div class="container">
        <div class="row justify-content-center gx-xl-5">
            <div class="col-lg-8">
                <div  v-for="a in articulos">
                    <article class="item-single mb-30">
                        <div class="image">
                            <a :href="'articulos/' + a.PERMALINK" class="lazy-container aspect-ratio">
                                <img class="lazyload lazy-image" :src="'<?php echo $global_public_repo;?>/' + a.IMAGEN">
                            </a>
                        </div>
                        <div class="content">
                            <ul class="info-list">
                                <li><i class="far fa-calendar-alt"></i>{{a.FECHA_PUBLICACION}}</li>
                                <li><i class="fas fa-tag"></i>{{a.AUTOR_ARTICULO}}</li>
                            </ul>
                            <h3 class="title">
                                <a :href="'articulos/' + a.PERMALINK">
                                    {{a.TITULO_ARTICULO}}
                                </a>
                            </h3>
                            <p>
                                {{a.RESUMEN}}
                            </p>
                            <a :href="'articulos/' + a.PERMALINK"  class="btn primary-btn primary-btn-5">Leer más..</a>
                        </div>
                    </article>
                </div>
               <!--  <div class="pagination mb-30">
                    <a href="#" class="page-numbers"><i class="fas fa-angle-left"></i></a>
                    <span class="page-numbers current" aria-current="page">1</span>
                    <a href="#" class="page-numbers">2</a>
                    <a href="#" class="page-numbers"><i class="fas fa-angle-right"></i></a>
                </div> -->
            </div>
            <div class="col-lg-4">
                <aside class="sidebar-widget-area">
                    <div class="widget widget-search mb-30">
                        <h3 class="title"><?php echo $SECCIONES["Blog"]["titulo-busqueda"][0]; ?></h3>
                        <form class="search-form">
                            <input type="search" class="search-input" placeholder="Introduce tu busqueda..">
                            <button class="btn-search" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="widget widget-social-link mb-30">
                        <h3 class="title"><?php echo $SECCIONES["Blog"]["titulo-siguenos"][0]; ?></h3>
                        <ul class="list-unstyled m-0 d-flex justify-content-around">
                            <li class="d-inline">
                                <a href="<?php echo json_decode($SECCIONES["Blog"]["red-social-uno"][0], true)["link"]; ?>" target="_blank" class="<?php echo json_decode($SECCIONES["Blog"]["red-social-uno"][0], true)["texto"]; ?>"><i class="<?php echo $SECCIONES["Blog"]["red-social-uno-icono"][0]; ?>"></i></a>
                            </li>
                            <li class="d-inline ms-1">  
                                <a href="<?php echo json_decode($SECCIONES["Blog"]["red-social-dos"][0], true)["link"]; ?>" target="_blank" class="<?php echo json_decode($SECCIONES["Blog"]["red-social-dos"][0], true)["texto"]; ?>"><i class="<?php echo $SECCIONES["Blog"]["red-social-dos-icono"][0]; ?>"></i></a>
                            </li>
                            <li class="d-inline ms-1">
                                <a href="<?php echo json_decode($SECCIONES["Blog"]["red-social-tres"][0], true)["link"]; ?>" target="_blank" class="<?php echo json_decode($SECCIONES["Blog"]["red-social-tres"][0], true)["texto"]; ?>"><i class="<?php echo $SECCIONES["Blog"]["red-social-tres-icono"][0]; ?>"></i></a>
                            </li>
                        </ul>
                    </div>
                    <div class="widget widget-categories mb-30">
                        <h3 class="title"><?php echo $SECCIONES["Blog"]["titulo-categorias"][0]; ?></h3>
                        <ul class="list-unstyled m-0">

                        
                            <li v-for="c in todas_categorias" class="d-flex align-items-center justify-content-between">
                                <a href="#"><i class="fal fa-folder"></i>{{c.CATEGORIA}}</a>
                                <a href="#" class="tqy">                        
                                    <i class="fas fa-search"></i>
                                </a>
                            </li>
                    </div>
                    <div class="widget widget-adds mb-30">
                        <div class="content text-center">
                            <h3 class="montserrat-font"><?php echo $SECCIONES["Blog"]["banner-titulo"][0]; ?></h3>
                            <a href="<?php echo json_decode($SECCIONES["Blog"]["banner-boton"][0], true)["link"]; ?>" class="btn secondary-btn text-uppercase"><?php echo json_decode($SECCIONES["Blog"]["banner-boton"][0], true)["texto"]; ?></a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
<!-- End Blog Area -->
