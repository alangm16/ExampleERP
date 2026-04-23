<!-- Page Title Start -->

<body>
    <div class="main-wrapper class-blog-articulo" id="vue-content-articulo">
        <!-- Page banner Section Start -->
        <!-- <div class="section page-banner-section" style="background-image: url(<?= $ref_rel ?>assets/images/page-banner.jpg);">
            <div class="container"> -->
                <!-- Page banner Section Start -->
                <!-- <div class="page-banner-content">
                    <h2 class="page-title">Blog artículo</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?=$ref_rel?>inicio">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="<?=$ref_rel?>blog">Blog</a></li>
                        <li class="breadcrumb-item active">{{datos_generales.TITULO_ARTICULO}}</li>
                    </ul>
                </div> -->
                <!-- Page banner Section End -->
            <!-- </div>
        </div> -->
        <!-- Page banner Section End -->

        <!-- Blog Post Section Start -->
        <div class="section section-padding-02 bg-white">
            <div class="container">
                <!-- Blog Wrapper Start -->
                <div class="blog-wrapper-02">
                    <div class="row gx-xxl-5">
                        <div class="col-lg-8">
                            <!-- Blog Details Wrapper Start -->
                            <div class="blog-details-wrapper">
                                <div class="single-news-thumb">
                                    <img class="img-full"
                                        :src="'<?php echo $global_public_repo; ?>/' + datos_generales.IMAGEN" alt=""
                                        style="margin-bottom: 15px;">
                                </div>
                                <div class="blog-details-admin-meta">
                                    <div class="author">
                                        <div class="author-name">
                                            <p class="name">Autor: <a href="#">{{datos_generales.AUTOR_ARTICULO}}</a>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="blog-meta">
                                        <span> <i class="icofont-calendar"></i>
                                            {{datos_generales.FECHA_PUBLICACION}}</span>
                                        <span class="name">
                                            <a href="#"
                                                style="padding: 2px 6px; border: 1px solid #ccc; border-radius: 4px; display: inline-block;">
                                                {{ datos_generales.CATEGORIA }}
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                <h2 class="title2">
                                    <a href="#">{{datos_generales.TITULO_ARTICULO}}</a>
                                </h2>
                                <!-- Content sections -->
                                <div class="entry-content" v-for="s in secciones">
                                    <div v-if="s.TIPO === 'texto'">
                                        <div v-html="s.VALUE" class="content-text-post"></div>
                                    </div>
                                    <div v-if="s.TIPO === 'youtube'">
                                        <div class="ratio ratio-16x9 mb-4">
                                            <iframe :src="s.VALUE" frameborder="0" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                    <div v-if="s.TIPO === 'imagen'" class="text-center my-4">
                                        <a :href="s.VALUE.link" target="_blank">
                                            <figure>
                                                <img :src="'<?php echo $global_public_repo; ?>/' + s.VALUE.imagen"
                                                    :alt="s.VALUE.alt" style="width: 20rem;" class="img-fluid rounded">
                                            </figure>
                                        </a>
                                    </div>
                                    <div v-if="s.TIPO === 'html'">
                                        <div v-html="s.VALUE"></div>
                                    </div>
                                    <div class="embed-cat" v-if="s.TIPO === 'embed'" v-html="s.VALUE"></div>
                                </div>

                                <div class="blog-details-tags-social" style="position: relative; z-index: 1;">
                                    <div class="blog-details-label">
                                        <ul class="tag-list">
                                            <li><span>Etiquetas:</span></li>
                                            <li v-for="c in tags"><a href="#">{{c}}</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Blog Details Wrapper End -->
                        </div>
                        <div class="col-lg-4">

                            <!-- Blog Sidebar Start -->
                            <div class="sidebar">
                                <!-- Sidebar Widget Category Start -->
                                <div class="sidebar-widget">
                                    <h4 class="widget-title">Categorias</h4>
                                    <div class="widget-category">
                                        <ul class="category-list">
                                            <li v-for="c in todas_categorias"><a href="#">{{c.CATEGORIA}}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Sidebar Widget Category End -->

                                <!-- Sidebar Widget Post Start -->
                                <div class="sidebar-widget">
                                    <h4 class="widget-title">Publicaciones recientes</h4>
                                    <div class="widget-post">
                                        <ul class="post-items" v-for="(a, index) in getLimitedArticulos()">
                                            <li>
                                                <!-- Sidebar Widget Post Start -->
                                                <div class="single-post">
                                                    <img :src="'<?php echo $global_public_repo; ?>/' + a.IMAGEN"
                                                        alt="Miniatura"
                                                        style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; margin-bottom: 15px;">

                                                    <div class="post-content">
                                                        <h5 class="title">
                                                            <a :href="'<?= $ref_rel ?>articulos/'+a.PERMALINK">{{
                                                                a.TITULO_ARTICULO }}</a>
                                                        </h5>
                                                        <span class="post-date">
                                                            <i class="fa fa-clock-o mrr-5"></i> {{ a.FECHA_PUBLICACION
                                                            }}
                                                        </span>

                                                    </div>
                                                </div>
                                                <!-- Sidebar Widget Post End -->
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Sidebar Widget Post End -->

                                <!-- Sidebar Widget Tags Start -->
                                <div class="sidebar-widget">
                                    <h4 class="widget-title">Tags Populares</h4>

                                    <div class="widget-tags">
                                        <ul class="tags-list">
                                            <li v-for="tag in tags_total" :key="tag"><a href="#">{{ tag }}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Sidebar Widget Tags End -->
                            </div>
                            <!-- Blog Sidebar End -->
                        </div>
                    </div>
                </div>
                <!-- Blog Wrapper End -->
            </div>
        </div>
        <!-- Blog Post Section End -->

        <!-- Download Section Start -->
        <div class="section section-padding">
            <div class="container">
            </div>
        </div>
        <!-- Download Section End -->
        <!--Back To Start-->
        <a href="#" class="back-to-top">
            <i class="icofont-simple-up"></i>
        </a>
        <!--Back To End-->
    </div>
</body>