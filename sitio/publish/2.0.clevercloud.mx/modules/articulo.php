<?php require_once("header-blog.php"); ?>

<style>

.subtitulos{
    justify-content: center;
    display: flex;
}
.subtitulos p {
    margin-bottom: 1px !important;
    font-size: 1rem !important;
}

.content-text-post p{
    color: #000000 !important;
    font-size: 1.3rem !important;
    margin-bottom: 1em !important;
}

.content-text-post li{
    font-size: 1.2rem;
    color: #000000 !important;
}

.content figure{
    margin-bottom: 0.5rem !important;
}

.twitter-tweet{
    margin: auto !important;
}

.instagram-media{
    margin: auto !important;
}

.embed-cat iframe{
    margin: auto !important;
    display: block;
}

</style>


<!-- Blog Single Centered -->
<div class="section blog-section" id="vue-content" style="padding-top: 40px;">
    <div class="container-fluid">
        <div class="columns">
            <div class="column is-10 is-offset-1">

                <!-- Single Post -->
                <div class="is-single-post" style="max-width: none;">    
                
                    <div class="featured-post-image">
                        <div class="post-date">
                            <div class="post-date-inner">
                                <span>{{datos_generales.MES}}</span>
                                <span>{{datos_generales.DIA}}</span>
                            </div>
                        </div>
                    </div>

                    <div class="featured-post-body">
                        <div class="featured-post-title" style="display: block; margin-bottom: 3em;">
                            <div class="title-meta" style="text-align: center;">
                                <h1 class="post-title" style="font-size: 2.5rem; color:#333 ;">{{datos_generales.TITULO_ARTICULO}}</h1>
                                <h4 class="post-subtitle">
                                <span>publicado en <a>{{datos_generales.CATEGORIA}}</a></span>                                        
                                <br>
                                <span>por <a class="author-name">{{datos_generales.AUTOR_ARTICULO}}</a></span>
                                </h4>
                            </div>
                        </div>

                        <div class="featured-post-image">
                            <img style="width: 30rem; margin-left: auto; margin-right: auto; margin-bottom: 3em;" :src="'<?php echo $global_public_repo;?>/' + datos_generales.IMAGEN" alt=""> 
                        </div>

                        <div class="content" v-for="s in secciones">
                            <!-- contenido tipo texto -->
                            <div v-if="s.TIPO === 'texto'">
                                <div v-html="s.VALUE" class="content-text-post">
                                </div>
                            </div>
                            <!-- url de youtube -->
                            <div v-if="s.TIPO === 'youtube'">
                                <iframe width="100%" height="400" style="max-height: 50vw" :src="s.VALUE" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                            <!-- imagenes solitas -->
                            
                            <div v-if="s.TIPO === 'imagen'">
                                <div>
                                    <a :href="s.VALUE.link" target="_blank">
                                        <figure>
                                            <img :src="'<?php echo $global_public_repo;?>/' + s.VALUE.imagen" :alt="s.VALUE.alt" style="width: 20rem;">
                                        </figure>                                            
                                    </a>
                                </div>
                            </div>
                            <div v-if="s.TIPO === 'html'">
                                <div v-html="s.VALUE">
                                </div>
                            </div>
                            <div class="embed-cat" v-if="s.TIPO === 'embed'" v-html="s.VALUE">

                            </div>
                        </div>

                        <div class="sharing-links">
                            <!--No borrar por que este elemnto pinta la linea final -->
                        </div>

                        <div class="post-tags">
                            <span>Etiquetas</span>
                            <div class="tags">
                                <template v-for="etiqueta in datos_generales.ETIQUETAS.split(',')">
                                    <a class="tag is-medium">{{ etiqueta }}</a>
                                </template>
                            </div>
                        </div>

                        <div class="related-posts">
                            <h3 class="related-posts-head">Artículos recomendados</h3>

                            <div class="columns">

                                <!--Related Post Card-->
                                <div class="column is-4" v-for="a in articulos_featured">
                                    <div class="card blog-grid-item is-related" >
                                        <div class="card-image">
                                            <img class="item-featured-image" :src="'<?php echo $global_public_repo;?>/' + a.IMAGEN">
                                            <div class="post-date">
                                                <div class="post-date-inner">
                                                    <span>{{a.MES}}</span>
                                                    <span>{{a.DIA}}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-content">
                                            <div class="featured-post-title">
                                                <div class="title-meta">
                                                    <h2 class="post-title">{{a.TITULO_ARTICULO}}</h2>
                                                    <h4 class="post-subtitle">
                                                        <span>Publicado en<a>{{a.CATEGORIA}}</a></span>
                                                    </h4>
                                                </div>
                                            </div>
                                            <a :href="'articulos/' + a.PERMALINK" class="read-more-link"> Leer mas.. <span>&#10230;</span> </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    <script src="<?php echo $ref_rel;?>modules/articulo.js"></script>