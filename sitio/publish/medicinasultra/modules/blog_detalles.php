<main>
    <style>
/* BOTÓN DE REGRESO MEJORADO */
.back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #6c757d;
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    margin-bottom: 20px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.back-link:hover {
    background: #5a6268;
    color: white;
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.back-link i {
    font-size: 12px;
}

/* CATEGORÍA MEJORADA - IGUAL A LAS TARJETAS */
.category-tag {
    display: inline-block;
    background: #dc3545;
    color: white;
    padding: 10px 18px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: bold;
    margin: 15px 0;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
    border: none;
}

/* Título del artículo */
.article-title {
    font-size: 2.5rem;
    font-weight: bold;
    color: #333;
    margin: 20px 0;
    line-height: 1.2;
}

/* Meta información */
.article-meta {
    display: flex;
    gap: 20px;
    color: #666;
    font-size: 14px;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Contenedor principal del artículo */
.article-content {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px 0;
    min-height: 60vh; /* Asegurar altura mínima */
}

/* Espaciado entre secciones */
.article-section {
    margin-bottom: 30px;
}

/* Estilos para secciones de imagen */
.image-section {
    margin: 30px 0;
}

.image-container {
    text-align: center;
}

.responsive-image {
    width: 100%;
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.image-caption {
    margin-top: 10px;
    font-style: italic;
    color: #666;
    font-size: 14px;
    text-align: center;
}

.image-author {
    margin-top: 5px;
    font-size: 12px;
    color: #888;
    text-align: center;
}

/* Estilos para texto */
.article-text {
    font-size: 16px;
    line-height: 1.6;
    color: #333;
    margin: 20px 0;
}

.article-text p {
    margin-bottom: 16px;
}

/* Estilos para anuncios */
.ad-section {
    margin: 40px 0;
    text-align: center;
}

.ad-placeholder {
    background: #f5f5f5;
    border: 2px dashed #ddd;
    padding: 40px 20px;
    border-radius: 8px;
}

.ad-text {
    color: #999;
    font-size: 14px;
    margin: 0;
}

/* Estilos para YouTube */
.youtube-video-wrapper {
    display: flex;
    justify-content: center;
    margin: 30px 0;
}

.youtube-responsive {
    position: relative;
    width: 100%;
    max-width: 700px;
    aspect-ratio: 16/9;
    background: #000;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
}

.youtube-responsive iframe {
    position: absolute;
    width: 100%;
    height: 100%;
    left: 0; 
    top: 0;
    border: 0;
}

/* Estilos para HTML y Embed */
.article-html,
.article-embed {
    margin: 20px 0;
}

/* Asegurar que el footer se posicione correctamente */
#blog_detalles {
    margin-bottom: 50px;
}

/* Responsive design */
@media (max-width: 768px) {
    .article-content {
        padding: 10px;
    }
    
    .article-section {
        margin-bottom: 20px;
    }
    
    .youtube-responsive {
        max-width: 100%;
        margin: 0 10px;
    }
    
    .responsive-image {
        border-radius: 4px;
    }
    
    .article-title {
        font-size: 2rem;
    }
    
    .article-meta {
        flex-direction: column;
        gap: 10px;
    }
    
    .back-link {
        padding: 8px 16px;
        font-size: 13px;
    }
    
    .category-tag {
        font-size: 13px;
        padding: 8px 15px;
    }
}

/* Estados de carga */
.loading-state,
.error-state {
    text-align: center;
    padding: 40px 20px;
    color: #666;
}
</style>
    <div id="blog_detalles" class="container" v-show="animacionesListas" v-cloak>
        <!-- Enlace de regreso -->
        <a href="javascript:history.back()" class="back-link animated fadeInLeft wow" data-wow-delay="0.05s">
            Volver a Labor Social
        </a>
    
        <!-- Categoría (solo mostrar si existe) -->
        <div v-if="articulo && articulo.CATEGORIA" class="category-tag animated fadeInLeft wow" id="categoria" data-wow-delay="0.1s">{{ articulo.CATEGORIA }}</div>
    
        <!-- Título del artículo -->
        <h1 class="article-title animated fadeInDown wow" id="titulo">
            {{ articulo ? articulo.TITULO_ARTICULO : 'Cargando...' }}
        </h1>
    
        <!-- Meta información -->
        <div class="article-meta animated fadeInUp wow" v-if="articulo" data-wow-delay="0.2s">
            <div class="meta-item">
                <span id="fecha">{{ formatDate(articulo.FECHA_PUBLICACION) }}</span>
            </div>
            <div class="meta-item">
                <span>Por <span id="autor">{{ articulo.AUTOR_ARTICULO }}</span></span>
            </div>
        </div>
    
        <!-- TODAS LAS SECCIONES DEL ARTÍCULO -->
        <div v-if="secciones && secciones.length > 0" class="article-content">
            <div v-for="(seccion, idx) in secciones" :key="seccion.ID" class="article-section animated fadeInUp wow" :data-wow-delay="(0.3 + idx * 0.1) + 's'">
                
                <!-- SECCIÓN DE IMAGEN -->
                <div v-if="seccion.TIPO === 'imagen'" class="image-section">
                    <!-- Imagen grande (responsive) -->
                    <div v-if="seccion.VALUE.imagen" class="image-container">
                        <img :src="getImageUrl(seccion.VALUE.imagen)" :alt="seccion.VALUE.alt || articulo.TITULO_ARTICULO" class="article-image responsive-image">
                        
                        <!-- Caption si existe -->
                        <div v-if="seccion.VALUE.texto" class="image-caption">
                            {{ seccion.VALUE.texto }}
                        </div>
                        
                        <!-- Autor de la foto si existe -->
                        <div v-if="seccion.VALUE.autor" class="image-author">
                            Fotografía: {{ seccion.VALUE.autor }}
                        </div>
                    </div>
                </div>
    
                <!-- SECCIÓN DE TEXTO -->
                <div v-if="seccion.TIPO === 'texto'" class="article-text" v-html="seccion.VALUE"></div>
    
                <!-- SECCIÓN DE ANUNCIO -->
                <div v-if="seccion.TIPO === 'anuncio'" class="ad-section">
                    <div class="ad-placeholder">
                        <!-- Aquí iría tu código de anuncio publicitario -->
                        <p class="ad-text">Publicidad</p>
                    </div>
                </div>
    
                <!-- SECCIÓN DE VIDEO DE YOUTUBE -->
                <div v-if="seccion.TIPO === 'youtube'" class="youtube-video-wrapper">
                    <div class="youtube-responsive">
                        <iframe :src="getYoutubeEmbed(seccion.VALUE)" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                    </div>
                </div>
    
                <!-- SECCIÓN DE HTML -->
                <div v-if="seccion.TIPO === 'html'" class="article-html" v-html="seccion.VALUE"></div>
    
                <!-- SECCIÓN DE EMBED -->
                <div v-if="seccion.TIPO === 'embed'" class="article-embed" v-html="seccion.VALUE"></div>
    
            </div>
        </div>
        <!-- Mensaje si no hay secciones -->
        <div v-if="!loading && !error && secciones && secciones.length === 0" class="loading-state">
            <p>No hay contenido disponible para este artículo.</p>
        </div>
    
        <!-- Estados de carga y error -->
        <div v-if="loading" class="loading-state">
            <p>Cargando artículo...</p>
        </div>
    
        <div v-if="error" class="error-state">
            <p>{{ error }}</p>
        </div>
    </div>
</main>

<script>
    var global_id_blog = '<?= $_REQUEST["id"] ?? '' ?>';
    if (global_id_blog === undefined || global_id_blog === "") 
    {
        window.location.replace("./inicio");
    }
</script>

<!-- Asegúrate de que wow.min.js se cargue antes de inicializar WOW -->
<script src="assets/js/wow.min.js"></script>
<script>
  if (typeof WOW !== 'undefined') {
    new WOW().init();
  }
</script>
