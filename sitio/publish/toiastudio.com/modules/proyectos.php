<?php
$usuario = $_SESSION['usuario'];
$current_page = basename($_SERVER['REQUEST_URI'], '.php');
$current_lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'es');
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
    <?php echo "var current_language = '$current_lang';"; ?>
</script>

<!-- SEO específico para Proyectos -->
<meta name="description" content="Explora nuestro portafolio de proyectos de diseño creativo, branding e identidad visual. Proyectos únicos de Toia Studios en México.">
<meta name="keywords" content="proyectos diseño, portafolio creativo, branding proyectos, identidad visual, diseño gráfico México, proyectos Toia Studios">
<meta property="og:title" content="Proyectos - Toia Studios | Portafolio de Diseño Creativo">
<meta property="og:description" content="Descubre nuestros proyectos de diseño creativo, branding e identidad visual. Casos de éxito de Toia Studios.">
<meta property="og:url" content="https://toiastudio.com/proyectos">
<meta property="og:type" content="website">
<meta name="twitter:title" content="Proyectos - Toia Studios | Portafolio de Diseño Creativo">
<meta name="twitter:description" content="Descubre nuestros proyectos de diseño creativo, branding e identidad visual.">
<link rel="canonical" href="https://toiastudio.com/proyectos">

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "Proyectos - Toia Studios",
    "description": "Portafolio de proyectos de diseño creativo, branding e identidad visual",
    "url": "https://toiastudio.com/proyectos",
    "mainEntity": {
        "@type": "ItemList",
        "name": "Proyectos de Diseño",
        "description": "Colección de proyectos creativos de Toia Studios"
    },
    "publisher": {
        "@type": "Organization",
        "name": "Toia Studios",
        "url": "https://toiastudio.com"
    }
}
</script>
<style>
    [v-cloak] {
        display: none !important;
    }
</style>
<link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/estilos.css">
<div class="page-wrapper">
    <script src="<?= $ref_rel; ?>lang/idiomas.js"></script>
    <section class="proyectos-section">
        <div class="container-full" id="vue-app" v-cloak v-if="loaded">

            <!-- Bloque de 7 proyectos -->
            <div v-for="(bloque, bloqueIndex) in bloquesProyectos" :key="'bloque-desktop-' + bloqueIndex" class="bloque-proyectos desktop-only">
                
                <!-- Proyectos superiores -->
                <div class="proyectos-trio-completo">
                    
                    <!-- CASO 1: Mostrar en centro-->
                    <template v-if="bloque.length === 1">
                        <div class="proyecto-izquierda-completa"></div>
                        <div class="proyecto-centro-completo">
                            <div class="proyecto-imagen">
                                <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[0] ? bloque[0].ID : null) }"></div>
                                <template v-if="isVideoLink(bloque[0])">
                                    <template v-if="isVimeoVideo(bloque[0])">
                                        <a :href="getProyectoLink(bloque[0])" style="display: block; width: 100%; height: 100%; min-height: 400px; position: relative; cursor: pointer;">
                                            <template v-if="isDirectVideoUrl(bloque[0])">
                                                <video
                                                    :data-proyecto-id="bloque[0].ID"
                                                    :src="getVideoEmbedUrl(bloque[0])"
                                                    autoplay
                                                    muted
                                                    loop
                                                    playsinline
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; pointer-events: none;"
                                                ></video>
                                            </template>
                                            <template v-else>
                                                <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloque[0].ID"
                                                        :src="getVideoEmbedUrl(bloque[0])"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen
                                                        style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                    ></iframe>
                                                </div>
                                            </template>
                                        </a>
                                    </template>
                                    <template v-else>
                                        <template v-if="isDirectVideoUrl(bloque[0])">
                                            <video
                                                :src="getVideoEmbedUrl(bloque[0])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 400px; object-fit: cover;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                                <iframe
                                                    :src="getVideoEmbedUrl(bloque[0])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </template>
                                </template>
                                <template v-else>
                                    <a :href="getProyectoLink(bloque[0])">
                                        <img
                                            :data-proyecto-id="bloque[0].ID"
                                            :src="'<?=$global_public_repo?>/proyectos/' + bloque[0].IMAGEN"
                                            :alt="getImageName(bloque[0])"
                                            @mouseenter="reappearTags(0)"
                                            @mouseleave="onImageLeave"
                                        >
                                    </a>
                                </template>
                            </div>
                            <div class="proyecto-contenido">
                                <h3><a :href="getProyectoLink(bloque[0])">{{ getProyectoInfo(bloque[0]) }}</a></h3>
                            </div>
                        </div>
                        <div class="proyecto-derecha-completa"></div>
                    </template>

                    <!-- CASO 2: Mostrar centro y izquierda -->
                    <template v-else-if="bloque.length === 2">
                        <div class="proyecto-izquierda-completa">
                            <div class="proyecto-imagen">
                                <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[1] ? bloque[1].ID : null) }"></div>
                                <template v-if="isVideoLink(bloque[1])">
                                    <template v-if="isVimeoVideo(bloque[1])">
                                        <a :href="getProyectoLink(bloque[1])" style="display: block; width: 100%; height: 100%; min-height: 400px; position: relative; cursor: pointer;">
                                            <template v-if="isDirectVideoUrl(bloque[1])">
                                                <video
                                                    :data-proyecto-id="bloque[1].ID"
                                                    :src="getVideoEmbedUrl(bloque[1])"
                                                    autoplay
                                                    muted
                                                    loop
                                                    playsinline
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; pointer-events: none;"
                                                ></video>
                                            </template>
                                            <template v-else>
                                                <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloque[1].ID"
                                                        :src="getVideoEmbedUrl(bloque[1])"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen
                                                        style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                    ></iframe>
                                                </div>
                                            </template>
                                        </a>
                                    </template>
                                    <template v-else>
                                        <template v-if="isDirectVideoUrl(bloque[1])">
                                            <video
                                                :data-proyecto-id="bloque[1].ID"
                                                :src="getVideoEmbedUrl(bloque[1])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 400px; object-fit: cover;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[1].ID"
                                                :src="getVideoEmbedUrl(bloque[1])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </template>
                                </template>
                                <template v-else>
                                    <a :href="getProyectoLink(bloque[1])">
                                        <img :data-proyecto-id="bloque[1].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloque[1].IMAGEN" :alt="getImageName(bloque[1])">
                                    </a>
                                </template>
                            </div>
                            <div class="proyecto-contenido">
                                <h3><a :href="getProyectoLink(bloque[1])">{{ getProyectoInfo(bloque[1]) }}</a></h3>
                            </div>
                        </div>
                        
                        <div class="proyecto-centro-completo">
                            <div class="proyecto-imagen">
                                <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[0] ? bloque[0].ID : null) }"></div>
                                <template v-if="isVideoLink(bloque[0])">
                                    <template v-if="isVimeoVideo(bloque[0])">
                                        <a :href="getProyectoLink(bloque[0])" style="display: block; width: 100%; height: 100%; min-height: 400px; position: relative; cursor: pointer;">
                                            <template v-if="isDirectVideoUrl(bloque[0])">
                                                <video
                                                    :data-proyecto-id="bloque[0].ID"
                                                    :src="getVideoEmbedUrl(bloque[0])"
                                                    autoplay
                                                    muted
                                                    loop
                                                    playsinline
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; pointer-events: none;"
                                                ></video>
                                            </template>
                                            <template v-else>
                                                <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloque[0].ID"
                                                        :src="getVideoEmbedUrl(bloque[0])"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen
                                                        style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                    ></iframe>
                                                </div>
                                            </template>
                                        </a>
                                    </template>
                                    <template v-else>
                                        <template v-if="isDirectVideoUrl(bloque[0])">
                                            <video
                                                :src="getVideoEmbedUrl(bloque[0])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 400px; object-fit: cover;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                                <iframe
                                                    :src="getVideoEmbedUrl(bloque[0])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </template>
                                </template>
                                <template v-else>
                                    <a :href="getProyectoLink(bloque[0])">
                                        <img
                                            :data-proyecto-id="bloque[0].ID"
                                            :src="'<?=$global_public_repo?>/proyectos/' + bloque[0].IMAGEN"
                                            :alt="getImageName(bloque[0])"
                                            @mouseenter="reappearTags(0)"
                                            @mouseleave="onImageLeave"
                                        >
                                    </a>
                                </template>
                            </div>
                            <div class="proyecto-contenido">
                                <h3><a :href="getProyectoLink(bloque[0])">{{ getProyectoInfo(bloque[0]) }}</a></h3>
                            </div>
                        </div>
                        
                        <div class="proyecto-derecha-completa"></div>
                    </template>

                    <!-- CASO 3: Diseño normal -->
                    <template v-else>
                        <div class="proyecto-izquierda-completa">
                            <div class="proyecto-imagen">
                                <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[0] ? bloque[0].ID : null) }"></div>
                                <template v-if="isVideoLink(bloque[0])">
                                    <template v-if="isVimeoVideo(bloque[0])">
                                        <a :href="getProyectoLink(bloque[0])" style="display: block; width: 100%; height: 100%; min-height: 400px; position: relative; cursor: pointer;">
                                            <template v-if="isDirectVideoUrl(bloque[0])">
                                                <video
                                                    :data-proyecto-id="bloque[0].ID"
                                                    :src="getVideoEmbedUrl(bloque[0])"
                                                    autoplay
                                                    muted
                                                    loop
                                                    playsinline
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; pointer-events: none;"
                                                ></video>
                                            </template>
                                            <template v-else>
                                                <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloque[0].ID"
                                                        :src="getVideoEmbedUrl(bloque[0])"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen
                                                        style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                    ></iframe>
                                                </div>
                                            </template>
                                        </a>
                                    </template>
                                    <template v-else>
                                        <template v-if="isDirectVideoUrl(bloque[0])">
                                            <video
                                                :src="getVideoEmbedUrl(bloque[0])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 400px; object-fit: cover;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                                <iframe
                                                    :src="getVideoEmbedUrl(bloque[0])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </template>
                                </template>
                                <template v-else>
                                    <a :href="getProyectoLink(bloque[0])">
                                        <img :src="'<?=$global_public_repo?>/proyectos/' + bloque[0].IMAGEN" :alt="getImageName(bloque[0])">
                                    </a>
                                </template>
                            </div>
                            <div class="proyecto-contenido">
                                <h3><a :href="getProyectoLink(bloque[0])">{{ getProyectoInfo(bloque[0]) }}</a></h3>
                            </div>
                        </div>

                        <div class="proyecto-centro-completo">
                            <div class="proyecto-imagen">
                                <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[1] ? bloque[1].ID : null) }"></div>
                                <template v-if="isVideoLink(bloque[1])">
                                    <template v-if="isVimeoVideo(bloque[1])">
                                        <a :href="getProyectoLink(bloque[1])" style="display: block; width: 100%; height: 100%; min-height: 400px; position: relative; cursor: pointer;">
                                            <template v-if="isDirectVideoUrl(bloque[1])">
                                                <video
                                                    :data-proyecto-id="bloque[1].ID"
                                                    :src="getVideoEmbedUrl(bloque[1])"
                                                    autoplay
                                                    muted
                                                    loop
                                                    playsinline
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; pointer-events: none;"
                                                ></video>
                                            </template>
                                            <template v-else>
                                                <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloque[1].ID"
                                                        :src="getVideoEmbedUrl(bloque[1])"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen
                                                        style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                    ></iframe>
                                                </div>
                                            </template>
                                        </a>
                                    </template>
                                    <template v-else>
                                        <template v-if="isDirectVideoUrl(bloque[1])">
                                            <video
                                                :data-proyecto-id="bloque[1].ID"
                                                :src="getVideoEmbedUrl(bloque[1])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 400px; object-fit: cover;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[1].ID"
                                                :src="getVideoEmbedUrl(bloque[1])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </template>
                                </template>
                                <template v-else>
                                    <a :href="getProyectoLink(bloque[1])">
                                        <img
                                            :src="'<?=$global_public_repo?>/proyectos/' + bloque[1].IMAGEN"
                                            :alt="getImageName(bloque[1])"
                                            @mouseenter="reappearTags(0)"
                                            @mouseleave="onImageLeave"
                                        >
                                    </a>
                                </template>
                            </div>
                            <div class="proyecto-contenido">
                                <h3><a :href="getProyectoLink(bloque[1])">{{ getProyectoInfo(bloque[1]) }}</a></h3>
                            </div>
                        </div>

                        <div class="proyecto-derecha-completa">
                            <div class="proyecto-imagen">
                                <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[2] ? bloque[2].ID : null) }"></div>
                                <template v-if="isVideoLink(bloque[2])">
                                    <template v-if="isVimeoVideo(bloque[2])">
                                        <a :href="getProyectoLink(bloque[2])" style="display: block; width: 100%; height: 100%; min-height: 400px; position: relative; cursor: pointer;">
                                            <template v-if="isDirectVideoUrl(bloque[2])">
                                                <video
                                                    :data-proyecto-id="bloque[2].ID"
                                                    :src="getVideoEmbedUrl(bloque[2])"
                                                    autoplay
                                                    muted
                                                    loop
                                                    playsinline
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; pointer-events: none;"
                                                ></video>
                                            </template>
                                            <template v-else>
                                                <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloque[2].ID"
                                                        :src="getVideoEmbedUrl(bloque[2])"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen
                                                        style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                    ></iframe>
                                                </div>
                                            </template>
                                        </a>
                                    </template>
                                    <template v-else>
                                        <template v-if="isDirectVideoUrl(bloque[2])">
                                            <video
                                                :data-proyecto-id="bloque[2].ID"
                                                :src="getVideoEmbedUrl(bloque[2])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 400px; object-fit: cover;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 400px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[2].ID"
                                                :src="getVideoEmbedUrl(bloque[2])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </template>
                                </template>
                                <template v-else>
                                    <a :href="getProyectoLink(bloque[2])">
                                        <img :data-proyecto-id="bloque[2].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloque[2].IMAGEN" :alt="getImageName(bloque[2])">
                                    </a>
                                </template>
                            </div>
                            <div class="proyecto-contenido">
                                <h3><a :href="getProyectoLink(bloque[2])">{{ getProyectoInfo(bloque[2]) }}</a></h3>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Texto centrado -->
                <div class="texto-container">
                    <div class="texto-centrado-completo">
                        <p>{{ t.projects ? t.projects.description : 'Ofrecemos servicios de consultoría creativa y diseño de branding con un enfoque contemporáneo.TOIA es una lente a través de la cual creamos para y con arte, diseño y cultura.Convertimos ideas abstractas en conceptos tangibles con lenguajes visuales únicos. Contamos historias auténticas que evocan conexión, emoción y significado.' }}</p>
                    </div>
                </div>

                <!-- Cuatro tarjetas inferiores -->
                <div class="proyectos-cuadro-completo" v-if="bloque.length > 3">
                    <div class="proyecto-item" v-if="bloque[3]">
                        <div class="proyecto-imagen">
                            <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[3] ? bloque[3].ID : null) }"></div>
                            <template v-if="isVideoLink(bloque[3])">
                                <template v-if="isVimeoVideo(bloque[3])">
                                    <a :href="getProyectoLink(bloque[3])" style="display: block; width: 100%; height: 550px; min-height: 300px; position: relative; cursor: pointer;">
                                        <template v-if="isDirectVideoUrl(bloque[3])">
                                            <video
                                                :data-proyecto-id="bloque[3].ID"
                                                :src="getVideoEmbedUrl(bloque[3])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; pointer-events: none;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 300px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[3].ID"
                                                :src="getVideoEmbedUrl(bloque[3])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </a>
                                </template>
                                <template v-else>
                                    <template v-if="isDirectVideoUrl(bloque[3])">
                                        <video
                                            :data-proyecto-id="bloque[3].ID"
                                            :src="getVideoEmbedUrl(bloque[3])"
                                            autoplay
                                            muted
                                            loop
                                            playsinline
                                            style="width: 100%; height: 550px; min-height: 300px; object-fit: cover;"
                                        ></video>
                                    </template>
                                    <template v-else>
                                        <div style="width: 100%; height: 550px; min-height: 300px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[3].ID"
                                                :src="getVideoEmbedUrl(bloque[3])"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                            ></iframe>
                                        </div>
                                    </template>
                                </template>
                            </template>
                            <template v-else>
                                <a :href="getProyectoLink(bloque[3])">
                                    <img :data-proyecto-id="bloque[3].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloque[3].IMAGEN" :alt="getImageName(bloque[3])">
                                </a>
                            </template>
                        </div>
                        <div class="proyecto-contenido">
                            <h3><a :href="getProyectoLink(bloque[3])">{{ getProyectoInfo(bloque[3]) }}</a></h3>
                        </div>
                    </div>
                    <div class="proyecto-item proyecto-vacio" v-else></div>

                    <div class="proyecto-item" v-if="bloque[4]">
                        <div class="proyecto-imagen">
                            <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[4] ? bloque[4].ID : null) }"></div>
                            <template v-if="isVideoLink(bloque[4])">
                                <template v-if="isVimeoVideo(bloque[4])">
                                    <a :href="getProyectoLink(bloque[4])" style="display: block; width: 100%; height: 550px; min-height: 300px; position: relative; cursor: pointer;">
                                        <template v-if="isDirectVideoUrl(bloque[4])">
                                            <video
                                                :data-proyecto-id="bloque[4].ID"
                                                :src="getVideoEmbedUrl(bloque[4])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; pointer-events: none;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 300px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[4].ID"
                                                :src="getVideoEmbedUrl(bloque[4])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </a>
                                </template>
                                <template v-else>
                                    <template v-if="isDirectVideoUrl(bloque[4])">
                                        <video
                                            :data-proyecto-id="bloque[4].ID"
                                            :src="getVideoEmbedUrl(bloque[4])"
                                            autoplay
                                            muted
                                            loop
                                            playsinline
                                            style="width: 100%; height: 550px; min-height: 300px; object-fit: cover;"
                                        ></video>
                                    </template>
                                    <template v-else>
                                        <div style="width: 100%; height: 550px; min-height: 300px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[4].ID"
                                                :src="getVideoEmbedUrl(bloque[4])"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                            ></iframe>
                                        </div>
                                    </template>
                                </template>
                            </template>
                            <template v-else>
                                <a :href="getProyectoLink(bloque[4])">
                                    <img :data-proyecto-id="bloque[4].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloque[4].IMAGEN" :alt="getImageName(bloque[4])">
                                </a>
                            </template>
                        </div>
                        <div class="proyecto-contenido">
                            <h3><a :href="getProyectoLink(bloque[4])">{{ getProyectoInfo(bloque[4]) }}</a></h3>
                        </div>
                    </div>
                    <div class="proyecto-item proyecto-vacio" v-else></div>

                    <div class="proyecto-item" v-if="bloque[5]">
                        <div class="proyecto-imagen">
                            <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[5] ? bloque[5].ID : null) }"></div>
                            <template v-if="isVideoLink(bloque[5])">
                                <template v-if="isVimeoVideo(bloque[5])">
                                    <a :href="getProyectoLink(bloque[5])" style="display: block; width: 100%; height: 550px; min-height: 300px; position: relative; cursor: pointer;">
                                        <template v-if="isDirectVideoUrl(bloque[5])">
                                            <video
                                                :data-proyecto-id="bloque[5].ID"
                                                :src="getVideoEmbedUrl(bloque[5])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; pointer-events: none;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 300px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[5].ID"
                                                :src="getVideoEmbedUrl(bloque[5])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </a>
                                </template>
                                <template v-else>
                                    <template v-if="isDirectVideoUrl(bloque[5])">
                                        <video
                                            :data-proyecto-id="bloque[5].ID"
                                            :src="getVideoEmbedUrl(bloque[5])"
                                            autoplay
                                            muted
                                            loop
                                            playsinline
                                            style="width: 100%; height: 550px; min-height: 300px; object-fit: cover;"
                                        ></video>
                                    </template>
                                    <template v-else>
                                        <div style="width: 100%; height: 550px; min-height: 300px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[5].ID"
                                                :src="getVideoEmbedUrl(bloque[5])"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                            ></iframe>
                                        </div>
                                    </template>
                                </template>
                            </template>
                            <template v-else>
                                <a :href="getProyectoLink(bloque[5])">
                                    <img :data-proyecto-id="bloque[5].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloque[5].IMAGEN" :alt="getImageName(bloque[5])">
                                </a>
                            </template>
                        </div>
                        <div class="proyecto-contenido">
                            <h3><a :href="getProyectoLink(bloque[5])">{{ getProyectoInfo(bloque[5]) }}</a></h3>
                        </div>
                    </div>
                    <div class="proyecto-item proyecto-vacio" v-else></div>

                    <div class="proyecto-item" v-if="bloque[6]">
                        <div class="proyecto-imagen">
                            <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloque[6] ? bloque[6].ID : null) }"></div>
                            <template v-if="isVideoLink(bloque[6])">
                                <template v-if="isVimeoVideo(bloque[6])">
                                    <a :href="getProyectoLink(bloque[6])" style="display: block; width: 100%; height: 100%; min-height: 300px; position: relative; cursor: pointer;">
                                        <template v-if="isDirectVideoUrl(bloque[6])">
                                            <video
                                                :data-proyecto-id="bloque[6].ID"
                                                :src="getVideoEmbedUrl(bloque[6])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; pointer-events: none;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 300px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[6].ID"
                                                :src="getVideoEmbedUrl(bloque[6])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </a>
                                </template>
                                <template v-else>
                                    <template v-if="isDirectVideoUrl(bloque[6])">
                                        <video
                                            :data-proyecto-id="bloque[6].ID"
                                            :src="getVideoEmbedUrl(bloque[6])"
                                            autoplay
                                            muted
                                            loop
                                            playsinline
                                            style="width: 100%; height: 100%; min-height: 300px; object-fit: cover;"
                                        ></video>
                                    </template>
                                    <template v-else>
                                        <div style="width: 100%; height: 100%; min-height: 300px; overflow: hidden; position: relative;">
                                            <iframe
                                                :data-proyecto-id="bloque[6].ID"
                                                :src="getVideoEmbedUrl(bloque[6])"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                            ></iframe>
                                        </div>
                                    </template>
                                </template>
                            </template>
                            <template v-else>
                                <a :href="getProyectoLink(bloque[6])">
                                    <img :data-proyecto-id="bloque[6].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloque[6].IMAGEN" :alt="getImageName(bloque[6])">
                                </a>
                            </template>
                        </div>
                        <div class="proyecto-contenido">
                            <h3><a :href="getProyectoLink(bloque[6])">{{ getProyectoInfo(bloque[6]) }}</a></h3>
                        </div>
                    </div>
                    <div class="proyecto-item proyecto-vacio" v-else></div>
                </div>

            </div>

            <!-- Bloque mobile -->
            <div v-for="(bloqueMobile, bloqueIndex) in bloquesMobile" :key="'bloque-mobile-' + bloqueIndex" class="bloque-mobile mobile-tablet-only">
                
                <div class="fila-superior mobile-tablet-layout">
                    <div class="proyecto-item" v-if="bloqueMobile[0]">
                        <div class="proyecto-imagen">
                            <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloqueMobile[0] ? bloqueMobile[0].ID : null) }"></div>
                            <template v-if="isVideoLink(bloqueMobile[0])">
                                <template v-if="isVimeoVideo(bloqueMobile[0])">
                                    <a :href="getProyectoLink(bloqueMobile[0])" style="display: block; width: 100%; height: 100%; min-height: 250px; position: relative; cursor: pointer;">
                                        <template v-if="isDirectVideoUrl(bloqueMobile[0])">
                                            <video
                                                :src="getVideoEmbedUrl(bloqueMobile[0])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; pointer-events: none;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloqueMobile[0].ID"
                                                        :src="getVideoEmbedUrl(bloqueMobile[0])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </a>
                                </template>
                                <template v-else>
                                    <template v-if="isDirectVideoUrl(bloqueMobile[0])">
                                        <video
                                            :data-proyecto-id="bloqueMobile[0].ID"
                                            :src="getVideoEmbedUrl(bloqueMobile[0])"
                                            autoplay
                                            muted
                                            loop
                                            playsinline
                                            style="width: 100%; height: 100%; min-height: 250px; object-fit: cover;"
                                        ></video>
                                    </template>
                                    <template v-else>
                                        <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloqueMobile[0].ID"
                                                        :src="getVideoEmbedUrl(bloqueMobile[0])"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                            ></iframe>
                                        </div>
                                    </template>
                                </template>
                            </template>
                            <template v-else>
                                <a :href="getProyectoLink(bloqueMobile[0])">
                                    <img :data-proyecto-id="bloqueMobile[0].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloqueMobile[0].IMAGEN" :alt="getImageName(bloqueMobile[0])">
                                </a>
                            </template>
                        </div>
                        <div class="proyecto-contenido">
                            <h3><a :href="getProyectoLink(bloqueMobile[0])">{{ getProyectoInfo(bloqueMobile[0]) }}</a></h3>
                        </div>
                    </div>
                    <div class="proyecto-item proyecto-vacio" v-else></div>

                    <div class="proyecto-item" v-if="bloqueMobile[1]">
                        <div class="proyecto-imagen">
                            <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloqueMobile[1] ? bloqueMobile[1].ID : null) }"></div>
                            <template v-if="isVideoLink(bloqueMobile[1])">
                                <template v-if="isVimeoVideo(bloqueMobile[1])">
                                    <a :href="getProyectoLink(bloqueMobile[1])" style="display: block; width: 100%; height: 100%; min-height: 250px; position: relative; cursor: pointer;">
                                        <template v-if="isDirectVideoUrl(bloqueMobile[1])">
                                            <video
                                                :src="getVideoEmbedUrl(bloqueMobile[1])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; pointer-events: none;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloqueMobile[1].ID"
                                                        :src="getVideoEmbedUrl(bloqueMobile[1])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </a>
                                </template>
                                <template v-else>
                                    <template v-if="isDirectVideoUrl(bloqueMobile[1])">
                                        <video
                                            :data-proyecto-id="bloqueMobile[1].ID"
                                            :src="getVideoEmbedUrl(bloqueMobile[1])"
                                            autoplay
                                            muted
                                            loop
                                            playsinline
                                            style="width: 100%; height: 100%; min-height: 250px; object-fit: cover;"
                                        ></video>
                                    </template>
                                    <template v-else>
                                        <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloqueMobile[1].ID"
                                                        :src="getVideoEmbedUrl(bloqueMobile[1])"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                            ></iframe>
                                        </div>
                                    </template>
                                </template>
                            </template>
                            <template v-else>
                                <a :href="getProyectoLink(bloqueMobile[1])">
                                    <img :data-proyecto-id="bloqueMobile[1].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloqueMobile[1].IMAGEN" :alt="getImageName(bloqueMobile[1])">
                                </a>
                            </template>
                        </div>
                        <div class="proyecto-contenido">
                            <h3><a :href="getProyectoLink(bloqueMobile[1])">{{ getProyectoInfo(bloqueMobile[1]) }}</a></h3>
                        </div>
                    </div>
                    <div class="proyecto-item proyecto-vacio" v-else></div>
                </div>

                <div class="texto-centrado-mobile">
                    <p>{{ t.projects ? t.projects.description : 'Cada proyecto es una oportunidad de crear algo único. Exploramos la identidad de cada marca para desarrollar soluciones creativas que conecten emocionalmente con su audiencia.' }}</p>
                </div>

                <div class="fila-inferior mobile-tablet-layout" v-if="bloqueMobile.length >= 3">
                    <div class="proyecto-item" v-if="bloqueMobile[2]">
                        <div class="proyecto-imagen">
                            <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloqueMobile[2] ? bloqueMobile[2].ID : null) }"></div>
                            <template v-if="isVideoLink(bloqueMobile[2])">
                                <template v-if="isVimeoVideo(bloqueMobile[2])">
                                    <a :href="getProyectoLink(bloqueMobile[2])" style="display: block; width: 100%; height: 100%; min-height: 250px; position: relative; cursor: pointer;">
                                        <template v-if="isDirectVideoUrl(bloqueMobile[2])">
                                            <video
                                                :src="getVideoEmbedUrl(bloqueMobile[2])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; pointer-events: none;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloqueMobile[2].ID"
                                                        :src="getVideoEmbedUrl(bloqueMobile[2])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </a>
                                </template>
                                <template v-else>
                                    <template v-if="isDirectVideoUrl(bloqueMobile[2])">
                                        <video
                                            :data-proyecto-id="bloqueMobile[2].ID"
                                            :src="getVideoEmbedUrl(bloqueMobile[2])"
                                            autoplay
                                            muted
                                            loop
                                            playsinline
                                            style="width: 100%; height: 100%; min-height: 250px; object-fit: cover;"
                                        ></video>
                                    </template>
                                    <template v-else>
                                        <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloqueMobile[2].ID"
                                                        :src="getVideoEmbedUrl(bloqueMobile[2])"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                            ></iframe>
                                        </div>
                                    </template>
                                </template>
                            </template>
                            <template v-else>
                                <a :href="getProyectoLink(bloqueMobile[2])">
                                    <img :data-proyecto-id="bloqueMobile[2].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloqueMobile[2].IMAGEN" :alt="getImageName(bloqueMobile[2])">
                                </a>
                            </template>
                        </div>
                        <div class="proyecto-contenido">
                            <h3><a :href="getProyectoLink(bloqueMobile[2])">{{ getProyectoInfo(bloqueMobile[2]) }}</a></h3>
                        </div>
                    </div>
                    <div class="proyecto-item proyecto-vacio" v-else></div>

                    <div class="proyecto-item" v-if="bloqueMobile[3]">
                        <div class="proyecto-imagen">
                            <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloqueMobile[3] ? bloqueMobile[3].ID : null) }"></div>
                            <template v-if="isVideoLink(bloqueMobile[3])">
                                <template v-if="isVimeoVideo(bloqueMobile[3])">
                                    <a :href="getProyectoLink(bloqueMobile[3])" style="display: block; width: 100%; height: 100%; min-height: 250px; position: relative; cursor: pointer;">
                                        <template v-if="isDirectVideoUrl(bloqueMobile[3])">
                                            <video
                                                :src="getVideoEmbedUrl(bloqueMobile[3])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; pointer-events: none;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloqueMobile[3].ID"
                                                        :src="getVideoEmbedUrl(bloqueMobile[3])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </a>
                                </template>
                                <template v-else>
                                    <template v-if="isDirectVideoUrl(bloqueMobile[3])">
                                        <video
                                            :data-proyecto-id="bloqueMobile[3].ID"
                                            :src="getVideoEmbedUrl(bloqueMobile[3])"
                                            autoplay
                                            muted
                                            loop
                                            playsinline
                                            style="width: 100%; height: 100%; min-height: 250px; object-fit: cover;"
                                        ></video>
                                    </template>
                                    <template v-else>
                                        <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloqueMobile[3].ID"
                                                        :src="getVideoEmbedUrl(bloqueMobile[3])"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                            ></iframe>
                                        </div>
                                    </template>
                                </template>
                            </template>
                            <template v-else>
                                <a :href="getProyectoLink(bloqueMobile[3])">
                                    <img :data-proyecto-id="bloqueMobile[3].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloqueMobile[3].IMAGEN" :alt="getImageName(bloqueMobile[3])">
                                </a>
                            </template>
                        </div>
                        <div class="proyecto-contenido">
                            <h3><a :href="getProyectoLink(bloqueMobile[3])">{{ getProyectoInfo(bloqueMobile[3]) }}</a></h3>
                        </div>
                    </div>
                    <div class="proyecto-item proyecto-vacio" v-else></div>
                </div>

                <div class="trio-adicional" v-if="bloqueMobile.length === 5">
                    <div class="imagen-superior-centrada">
                        <div class="proyecto-item">
                            <div class="proyecto-imagen">
                                <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(bloqueMobile[4] ? bloqueMobile[4].ID : null) }"></div>
                                <template v-if="isVideoLink(bloqueMobile[4])">
                                    <template v-if="isVimeoVideo(bloqueMobile[4])">
                                        <a :href="getProyectoLink(bloqueMobile[4])" style="display: block; width: 100%; height: 100%; min-height: 250px; position: relative; cursor: pointer;">
                                            <template v-if="isDirectVideoUrl(bloqueMobile[4])">
                                                <video
                                                    :data-proyecto-id="bloqueMobile[4].ID"
                                                    :src="getVideoEmbedUrl(bloqueMobile[4])"
                                                    autoplay
                                                    muted
                                                    loop
                                                    playsinline
                                                    style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; pointer-events: none;"
                                                ></video>
                                            </template>
                                            <template v-else>
                                                <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                    <iframe
                                                        :data-proyecto-id="bloqueMobile[4].ID"
                                                        :src="getVideoEmbedUrl(bloqueMobile[4])"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen
                                                        style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0; pointer-events: none;"
                                                    ></iframe>
                                                </div>
                                            </template>
                                        </a>
                                    </template>
                                    <template v-else>
                                        <template v-if="isDirectVideoUrl(bloqueMobile[4])">
                                            <video
                                                :src="getVideoEmbedUrl(bloqueMobile[4])"
                                                autoplay
                                                muted
                                                loop
                                                playsinline
                                                style="width: 100%; height: 100%; min-height: 250px; object-fit: cover;"
                                            ></video>
                                        </template>
                                        <template v-else>
                                            <div style="width: 100%; height: 100%; min-height: 250px; overflow: hidden; position: relative;">
                                                <iframe
                                                    :src="getVideoEmbedUrl(bloqueMobile[4])"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="width: 100%; height: 100%; min-height: 250px; object-fit: cover; position: absolute; top: 0; left: 0;"
                                                ></iframe>
                                            </div>
                                        </template>
                                    </template>
                                </template>
                                <template v-else>
                                    <a :href="getProyectoLink(bloqueMobile[4])">
                                        <img :data-proyecto-id="bloqueMobile[4].ID" :src="'<?=$global_public_repo?>/proyectos/' + bloqueMobile[4].IMAGEN" :alt="getImageName(bloqueMobile[4])">
                                    </a>
                                </template>
                            </div>
                            <div class="proyecto-contenido">
                                <h3><a :href="getProyectoLink(bloqueMobile[4])">{{ getProyectoInfo(bloqueMobile[4]) }}</a></h3>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<script src="<?= $ref_rel; ?>assets/js/proyectos.js"></script>