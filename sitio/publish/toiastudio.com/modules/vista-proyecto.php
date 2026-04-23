<?php
$usuario = $_SESSION['usuario'];
$current_page = basename($_SERVER['REQUEST_URI'], '.php');
$current_lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'es');
?>

<!-- SEO específico para Vista de Proyecto -->
<meta name="description" content="Detalles del proyecto de diseño creativo de Toia Studios. Explora el proceso creativo, conceptos y resultados de nuestros proyectos.">
<meta name="keywords" content="proyecto diseño, caso estudio, proceso creativo, branding proyecto, identidad visual, Toia Studios proyecto">
<meta property="og:title" content="Proyecto - Toia Studios | Caso de Estudio de Diseño">
<meta property="og:description" content="Explora los detalles de nuestro proyecto de diseño creativo. Proceso, conceptos y resultados.">
<meta property="og:url" content="https://toiastudio.com/vista-proyecto">
<meta property="og:type" content="article">
<meta name="twitter:title" content="Proyecto - Toia Studios | Caso de Estudio de Diseño">
<meta name="twitter:description" content="Detalles del proyecto de diseño creativo de Toia Studios.">
<link rel="canonical" href="https://toiastudio.com/vista-proyecto">

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "CreativeWork",
    "name": "Proyecto de Diseño - Toia Studios",
    "description": "Caso de estudio detallado de proyecto de diseño creativo",
    "url": "https://toiastudio.com/vista-proyecto",
    "creator": {
        "@type": "Organization",
        "name": "Toia Studios",
        "url": "https://toiastudio.com"
    },
    "publisher": {
        "@type": "Organization",
        "name": "Toia Studios",
        "url": "https://toiastudio.com"
    },
    "genre": "Diseño Creativo",
    "inLanguage": "es",
    "isPartOf": {
        "@type": "CollectionPage",
        "name": "Proyectos - Toia Studios",
        "url": "https://toiastudio.com/proyectos"
    }
}
</script>
<style>
[v-cloak] {
    display: none !important;
}
</style>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>
<script src="<?= $ref_rel; ?>modules/vista-proyecto.js"></script>
<div class="page-wrapper">
    <div class="vista__proyecto" id="vue-app-proyecto" v-cloak>
        <div class="vista_proyecto_header" v-if="proyecto">
        <div class="vista_proyecto_header_inner">
            <span class="proyecto_titulo">{{ proyecto.TITULO || proyecto.NOMBRE_IMAGEN }}</span>
            <span class="proyecto_resumen" v-if="proyecto.RESUMEN">{{ proyecto.RESUMEN }}</span>
        </div>
        </div>
        <div class="vista_proyecto_content" v-if="seccionesAgrupadas.length > 0">
            <div v-for="(grupo, index) in seccionesAgrupadas"
                 :key="'grupo-' + index"
                 class="vista_proyecto_block"
                 :data-element-count="grupo.elementCount">
                <!-- Posición Izquierda -->
                <div class="vista_proyecto_position vista_proyecto_position--left" v-if="grupo.izquierda">
                    <!-- Si es texto -->
                    <div class="vista_proyecto_text vista_proyecto_text--left" v-if="grupo.izquierda.TIPO === 'texto'">
                        <div v-html="grupo.izquierda.VALUE"></div>
                    </div>
                    <!-- Si es imagen -->
                    <div class="vista_proyecto_image" v-if="grupo.izquierda.TIPO === 'imagen'">
                        <img :src="'<?=$global_public_repo?>/proyectos/' + grupo.izquierda.VALUE"
                             :alt="'Imagen izquierda ' + (index + 1)">
                    </div>
                    <!-- Si es video -->
                    <div class="vista_proyecto_image" v-if="grupo.izquierda.TIPO === 'video' && isVideoLink(grupo.izquierda)">
                        <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(grupo.izquierda ? grupo.izquierda.ID : null) }"></div>
                        <template v-if="isDirectVideoUrl(grupo.izquierda)">
                            <video
                                :data-seccion-id="grupo.izquierda.ID"
                                :src="getVideoEmbedUrl(grupo.izquierda)"
                                autoplay
                                muted
                                loop
                                playsinline
                                style="width: 100%; height: 100%; object-fit: cover;"
                            ></video>
                        </template>
                        <template v-else>
                            <iframe
                                :data-seccion-id="grupo.izquierda.ID"
                                :src="getVideoEmbedUrl(grupo.izquierda)"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                style="width: 100%; height: 100%; object-fit: cover;"
                            ></iframe>
                        </template>
                    </div>
                    <!-- Texto móvil dentro del contenedor izquierdo -->
                    <div class="vista_proyecto_text--mobile" v-if="grupo.izquierda.TIPO === 'texto'">
                        <div v-html="grupo.izquierda.VALUE_MOBILE || grupo.izquierda.VALUE"></div>
                    </div>
                </div>
                <!-- Posición Centro -->
                <div class="vista_proyecto_position vista_proyecto_position--center" v-if="grupo.centro">
                    <!-- Si es texto -->
                    <div class="vista_proyecto_text vista_proyecto_text--center" v-if="grupo.centro.TIPO === 'texto'">
                        <div v-html="grupo.centro.VALUE"></div>
                    </div>
                    <!-- Si es imagen -->
                    <div class="vista_proyecto_image" v-if="grupo.centro.TIPO === 'imagen'">
                        <img :src="'<?=$global_public_repo?>/proyectos/' + grupo.centro.VALUE"
                             :alt="'Imagen centro ' + (index + 1)">
                    </div>
                    <!-- Si es video -->
                    <div class="vista_proyecto_image" v-if="grupo.centro.TIPO === 'video' && isVideoLink(grupo.centro)">
                        <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(grupo.centro ? grupo.centro.ID : null) }"></div>
                        <template v-if="isDirectVideoUrl(grupo.centro)">
                            <video
                                :data-seccion-id="grupo.centro.ID"
                                :src="getVideoEmbedUrl(grupo.centro)"
                                autoplay
                                muted
                                loop
                                playsinline
                                style="width: 100%; height: 100%; object-fit: cover;"
                            ></video>
                        </template>
                        <template v-else>
                            <iframe
                                :data-seccion-id="grupo.centro.ID"
                                :src="getVideoEmbedUrl(grupo.centro)"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                style="width: 100%; height: 100%; object-fit: cover;"
                            ></iframe>
                        </template>
                    </div>
                    <!-- Texto móvil dentro del contenedor centro -->
                    <div class="vista_proyecto_text--mobile" v-if="grupo.centro.TIPO === 'texto'">
                        <div v-html="grupo.centro.VALUE_MOBILE || grupo.centro.VALUE"></div>
                    </div>
                </div>
                <!-- Posición Derecha -->
                <div class="vista_proyecto_position vista_proyecto_position--right" v-if="grupo.derecha">
                    <!-- Si es texto -->
                    <div class="vista_proyecto_text vista_proyecto_text--right" v-if="grupo.derecha.TIPO === 'texto'">
                        <div v-html="grupo.derecha.VALUE"></div>
                    </div>
                    <!-- Si es imagen -->
                    <div class="vista_proyecto_image" v-if="grupo.derecha.TIPO === 'imagen'">
                        <img :src="'<?=$global_public_repo?>/proyectos/' + grupo.derecha.VALUE"
                             :alt="'Imagen derecha ' + (index + 1)">
                    </div>
                    <!-- Si es video -->
                    <div class="vista_proyecto_image" v-if="grupo.derecha.TIPO === 'video' && isVideoLink(grupo.derecha)">
                        <div class="proyecto-skeleton" :class="{ hidden: !isMediaLoading(grupo.derecha ? grupo.derecha.ID : null) }"></div>
                        <template v-if="isDirectVideoUrl(grupo.derecha)">
                            <video
                                :data-seccion-id="grupo.derecha.ID"
                                :src="getVideoEmbedUrl(grupo.derecha)"
                                autoplay
                                muted
                                loop
                                playsinline
                                style="width: 100%; height: 100%; object-fit: cover;"
                            ></video>
                        </template>
                        <template v-else>
                            <iframe
                                :data-seccion-id="grupo.derecha.ID"
                                :src="getVideoEmbedUrl(grupo.derecha)"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                style="width: 100%; height: 100%; object-fit: cover;"
                            ></iframe>
                        </template>
                    </div>
                    <!-- Texto móvil dentro del contenedor derecho -->
                    <div class="vista_proyecto_text--mobile" v-if="grupo.derecha.TIPO === 'texto'">
                        <div v-html="grupo.derecha.VALUE_MOBILE || grupo.derecha.VALUE"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>