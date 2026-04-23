<?php require_once("header-blog.php"); ?>

<style>
    .banner-ad-blog {
        background: url(<?php echo $global_public_repo . '/' . $SECCIONES["BLOG"]["banner-imagen"][0]; ?>) no-repeat;
        border-radius: 5px;
        justify-items: center;
        display: grid;
        text-align: center;
    }

    @media (max-width: 500px) {
        .container-image-blog{
            display:none !important; 
        }
    }
    @media (max-width: 500px) {
        .blog-post-text{
            width: 100% !important;
        }
    }
    .categorias-container{
        width: 100% !important;
    }

</style>

<div id="vue-app-blog">
    <div id="main-hero" class="hero-body" style="background-color: #f5f6fa;">
        <div class="container-fluid has-text-centered">
            <div class="columns is-vcentered">
                <div class="column is-8 is-offset-2 has-text-centered is-subheader-caption has-search">
                        <h1 class="title is-2"><?php echo $SECCIONES["BLOG"]["titulo-prin-blog"][0]; ?></h1>
                        <h2 class="subtitle subtitle-blog"><?php echo $SECCIONES["BLOG"]["subtitulo-blog"][0]; ?></h2>
                    <div class="search-area is-rounded">
                        <div class="control has-icons-left">
                            <input v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()" 
                            class="input is-large" type="text" 
                            placeholder="<?php echo $SECCIONES["BLOG"]["barra-busq-placeholder"][0]; ?>">
                            <span class="icon is-small is-left">
                                <i class="sl sl-icon-magnifier"></i>
                            </span>
                            <div class="search-button" @click="ejecutar_busqueda()">
                                <button class="button primary-btn is-bold"><?php echo $SECCIONES["BLOG"]["boton-blog-busqueda"][0]; ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Blog post list section -->
    <div class="section blog-section">
        <div class="container-fluid">
            <div class="columns">
                <div class="column is-9">
                    <!-- Blog post -->
                    <div class="is-post light-bordered" v-for="a in articulos" style="max-width: none; margin: 0 10px 40px 10px;">
                        <div class="featured-post-image">
                            <!-- <img :src="'<?php echo $global_public_repo;?>/' + a.IMAGEN" alt=""> -->
                            <div class="post-date">
                                <div class="post-date-inner">
                                    <span>{{a.MES}}</span>
                                    <span>{{a.DIA}}</span>
                                </div>
                            </div>
                        </div>

                        <div class="featured-post-body" style="display:flex">
                            <div class="blog-post-text">
                                <div class="featured-post-title">
                                    <!--<div class="title-avatar">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["BLOG"]["icono-articulos"][0]; ?>">
                                    </div>-->
                                    <div class="title-meta" style="margin-left: 0px;">
                                        <h2 class="post-title">
                                            <a :href="'articulos/' + a.PERMALINK" style="color: #444f60 !important;">{{a.TITULO_ARTICULO}}</a>
                                        </h2>
                                        <h4 class="post-subtitle">
                                            <span>por <a class="author-name">{{a.AUTOR_ARTICULO}}</a></span>
                                            <i class="fa fa-circle"></i>
                                            <span>publicado en <a v-on:click="ejecutar_busqueda_categoria(a.CATEGORIA)">{{a.CATEGORIA}}</a></span>
                                        </h4>
                                    </div>
                                </div>
                                <p class="resumen-articulo" :href="'articulos/' + a.PERMALINK" style="color:#333;">
                                    {{a.RESUMEN}}
                                    <br>
                                    <a :href="'articulos/' + a.PERMALINK" class="read-more-link"> leer mas ... <span>&#10230;</span> </a>
                                </p>                                
                            </div>
                            <div class="container-image-blog" style="width: 30%;">
                                <a :href="'articulos/' + a.PERMALINK">
                                    <img  class="image-blog-post" :src="'<?php echo $global_public_repo;?>/' + a.IMAGEN" style="object-fit: fill;   width: auto;">
                                </a>
                            </div>
                        </div>
                        
                    </div>
                </div>

                <div class="column is-3">
                    <div class="blog-sidebar">
                        <div class="blog-sidebar-tags">
                            <h4 class="blog-sidetitles"><?php echo $SECCIONES["BLOG"]["titulo-blog-categorias"][0]; ?></h4>
                            <div class="tags">
                                <a class="tag is-medium categorias-container" style="color: #333;" v-for="c in todas_categorias" v-on:click="ejecutar_busqueda_categoria(c.CATEGORIA)">{{c.CATEGORIA}}</a>
                            </div>
                        </div>
                    </div>
                    <div class="blog-sidebar">
                        <div class="banner-ad-blog blog-sidebar-tags">
                            <h4 class="blog-sidetitles"><?php echo $SECCIONES["BLOG"]["banner-titulo"][0]; ?></h4>
                            <a class="button primary-btn raised action-button is-bold" href="<?php echo json_decode($SECCIONES["BLOG"]["banner-boton"][0], true)["link"]; ?>" class="btn secondary-btn"><?php echo json_decode($SECCIONES["BLOG"]["banner-boton"][0], true)["texto"]; ?></a>
                        </div>
                    </div>
                    <div class="blog-sidebar">
                        <div class="blog-sidebar-tags">
                            <h4 class="blog-sidetitles"><?php echo $SECCIONES["BLOG"]["titulo-siguenos"][0]; ?></h4>
                            <ul class="socials-banner-blog">
                                <li>
                                    <a class="icons-socials-blog" href="<?php echo json_decode($SECCIONES["BLOG"]["red-social-uno"][0], true)["link"]; ?>" target="_blank"><i class="<?php echo $SECCIONES["BLOG"]["red-social-uno-icono"][0]; ?>"></i></a>
                                </li>
                                <li>
                                    <a class="icons-socials-blog" href="<?php echo json_decode($SECCIONES["BLOG"]["red-social-dos"][0], true)["link"]; ?>" target="_blank"><i class="<?php echo $SECCIONES["BLOG"]["red-social-dos-icono"][0]; ?>"></i></a>
                                </li>
                                <li>
                                    <a class="icons-socials-blog" href="<?php echo json_decode($SECCIONES["BLOG"]["red-social-tres"][0], true)["link"]; ?>" target="_blank"><i class="<?php echo $SECCIONES["BLOG"]["red-social-tres-icono"][0]; ?>"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
               
            </div>
        </div>
    </div>
</div>

<div class="hero is-fullheight is-app-grey mapbox-hero" style="margin-top: 80px;" id="contacto">
        <?php echo $SECCIONES["CONTACTO"]["iframe-maps"][0]; ?>
        <div class="contact-page-form flex-card">
            <h3>
                <?php echo translate("Contáctanos###Contact Us"); ?>
            </h3>
            <p>
                <?php echo translate("Utilice el siguiente formulario para enviarnos un mensaje.###Use the following form to send us a message."); ?>
            </p>
            <div class="columns is-multiline">
                <div class="column is-12">
                    <div class="field">
                        <label>
                            <?php echo translate("Nombre completo###Full name"); ?>
                        </label>
                        <div class="control has-icons-left">
                            <input v-model="name" type="text" class="input is-medium" placeholder="<?php echo translate("Tu nombre###Your name"); ?>">
                            <span class="icon is-left is-small">
                                <i class="sl sl-icon-user"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label>
                            <?php echo translate("Correo###Email"); ?>
                        </label>
                        <div class="control has-icons-left">
                            <input v-model="email" type="email" class="input is-medium" placeholder="<?php echo translate("Tu correo###Your email"); ?>">
                            <span class="icon is-left is-small">
                                <i class="sl sl-icon-envelope-open"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label>
                            <?php echo translate("Teléfono###Phone"); ?>
                        </label>
                        <div class="control has-icons-left">
                            <input v-model="phone" type="tel" class="input is-medium" placeholder="<?php echo translate("Tu teléfono###Your phone"); ?>">
                            <span class="icon is-left is-small">
                                <i class="sl sl-icon-phone"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label>
                            <?php echo translate("Mensaje###Message"); ?>
                        </label>
                        <div class="control">
                            <textarea v-model="message" class="textarea" rows="4" placeholder="<?php echo translate("Escribe un mensaje###Write a message"); ?>"></textarea>
                        </div>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <div class="control">
                            <button type="button" @click="sendMessage"
                                class="button button-cta primary-btn no-lh is-bold raised is-fullwidth">
                                <?php echo translate("Enviar###Send"); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once("footer.php"); ?>

<script src="<?php echo $ref_rel;?>modules/blog.js"></script>