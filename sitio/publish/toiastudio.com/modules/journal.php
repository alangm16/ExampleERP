<?php
$current_page = basename($_SERVER['REQUEST_URI'], '.php');
$current_lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'es');
?>

<!-- SEO específico para Journal -->
<meta name="description" content="Journal de Toia Studios - Reflexiones sobre diseño, arte, cultura y creatividad. Inspiración y pensamientos del equipo creativo.">
<meta name="keywords" content="journal diseño, blog creativo, reflexiones diseño, arte cultura, inspiración creativa, Toia Studios journal">
<meta property="og:title" content="Journal - Toia Studios | Reflexiones sobre Diseño y Creatividad">
<meta property="og:description" content="Explora nuestro journal con reflexiones sobre diseño, arte, cultura y creatividad. Pensamientos del equipo de Toia Studios.">
<meta property="og:url" content="https://toiastudio.com/journal">
<meta property="og:type" content="article">
<meta name="twitter:title" content="Journal - Toia Studios | Reflexiones sobre Diseño y Creatividad">
<meta name="twitter:description" content="Reflexiones sobre diseño, arte, cultura y creatividad en nuestro journal.">
<link rel="canonical" href="https://toiastudio.com/journal">

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Blog",
    "name": "Journal - Toia Studios",
    "description": "Journal con reflexiones sobre diseño, arte, cultura y creatividad",
    "url": "https://toiastudio.com/journal",
    "publisher": {
        "@type": "Organization",
        "name": "Toia Studios",
        "url": "https://toiastudio.com"
    },
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "https://toiastudio.com/journal"
    }
}
</script>

<style>
[v-cloak] {
    display: none !important;
}
</style>

<script src="<?= $ref_rel; ?>modules/journal.js"></script>

<div id="vue-app-journal" v-cloak>
  <template v-if="loaded && journalEntries.length > 0">
    <div v-for="(entry, index) in journalEntries" :key="'entry-' + index" class="journal-entry">
      <!-- Estructura para Desktop -->
      <div class="journal mb-2">
        <!-- Columna izquierda -->
        <div class="journal__left">
          <div class="journal__left-main">
            <h1>{{ entry.proyecto.TITULO }}</h1>
            <!-- Posición 1 -->
            <template v-if="entry.secciones[0]">
              <div v-if="entry.secciones[0].TIPO === 'imagen'" class="journal__image-gif">
                <img :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[0].VALUE" 
                     :alt="entry.secciones[0].TITULO || entry.proyecto.TITULO" />
              </div>
              <div v-else-if="entry.secciones[0].TIPO === 'video' && isVideoLink(entry.secciones[0])" class="journal__image-gif">
                <template v-if="isDirectVideoUrl(entry.secciones[0])">
                  <video
                    :src="getVideoEmbedUrl(entry.secciones[0])"
                    autoplay
                    muted
                    loop
                    playsinline
                    style="width: 100%; height: 100%; object-fit: cover;"
                  ></video>
                </template>
                <template v-else>
                  <iframe
                    :src="getVideoEmbedUrl(entry.secciones[0])"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    style="width: 100%; height: 100%; object-fit: cover;"
                  ></iframe>
                </template>
              </div>
              <div v-else-if="entry.secciones[0].TIPO === 'texto'" 
                   class="journal__text-section" 
                   v-html="entry.secciones[0].VALUE"></div>
            </template>
          </div>
        </div>
        <!-- Columna centro -->
        <div class="journal__center">
          <!-- Posición 2 -->
          <template v-if="entry.secciones[1]">
            <div v-if="entry.secciones[1].TIPO === 'imagen'" class="journal__image-center">
              <img :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[1].VALUE" 
                   :alt="entry.secciones[1].TITULO || entry.proyecto.TITULO" 
                   class="journal__image">
            </div>
            <div v-else-if="entry.secciones[1].TIPO === 'video' && isVideoLink(entry.secciones[1])" class="journal__image-center">
              <template v-if="isDirectVideoUrl(entry.secciones[1])">
                <video
                  :src="getVideoEmbedUrl(entry.secciones[1])"
                  autoplay
                  muted
                  loop
                  playsinline
                  class="journal__image"
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></video>
              </template>
              <template v-else>
                <iframe
                  :src="getVideoEmbedUrl(entry.secciones[1])"
                  frameborder="0"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen
                  class="journal__image"
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></iframe>
              </template>
            </div>
            <div v-else-if="entry.secciones[1].TIPO === 'texto'" 
                 class="journal__text-center" 
                 v-html="entry.secciones[1].VALUE"></div>
          </template>

          <!-- Posición 3 -->
          <template v-if="entry.secciones[2]">
            <div v-if="entry.secciones[2].TIPO === 'imagen'" class="journal__image-center">
              <img :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[2].VALUE" 
                   :alt="entry.secciones[2].TITULO || entry.proyecto.TITULO" 
                   class="journal__image">
            </div>
            <div v-else-if="entry.secciones[2].TIPO === 'video' && isVideoLink(entry.secciones[2])" class="journal__image-center">
              <template v-if="isDirectVideoUrl(entry.secciones[2])">
                <video
                  :src="getVideoEmbedUrl(entry.secciones[2])"
                  autoplay
                  muted
                  loop
                  playsinline
                  class="journal__image"
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></video>
              </template>
              <template v-else>
                <iframe
                  :src="getVideoEmbedUrl(entry.secciones[2])"
                  frameborder="0"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen
                  class="journal__image"
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></iframe>
              </template>
            </div>
            <div v-else-if="entry.secciones[2].TIPO === 'texto'" 
                 class="journal__text-center" 
                 v-html="entry.secciones[2].VALUE"></div>
          </template>
        </div>
        <!-- Columna derecha -->
        <div class="journal__right">
          <!-- Posición 4 -->
          <div class="journal__right-first">
            <template v-if="entry.secciones[3]">
              <div v-if="entry.secciones[3].TIPO === 'imagen'" class="journal__image-section">
                <img :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[3].VALUE" 
                     :alt="entry.secciones[3].TITULO || entry.proyecto.TITULO" 
                     class="journal__image">
              </div>
              <div v-else-if="entry.secciones[3].TIPO === 'video' && isVideoLink(entry.secciones[3])" class="journal__image-section">
                <template v-if="isDirectVideoUrl(entry.secciones[3])">
                  <video
                    :src="getVideoEmbedUrl(entry.secciones[3])"
                    autoplay
                    muted
                    loop
                    playsinline
                    class="journal__image"
                    style="width: 100%; height: 100%; object-fit: cover;"
                  ></video>
                </template>
                <template v-else>
                  <iframe
                    :src="getVideoEmbedUrl(entry.secciones[3])"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    class="journal__image"
                    style="width: 100%; height: 100%; object-fit: cover;"
                  ></iframe>
                </template>
              </div>
              <div v-else-if="entry.secciones[3].TIPO === 'texto'" 
                   class="journal__text-section" 
                   v-html="entry.secciones[3].VALUE"></div>
              <div></div>
            </template>
          </div>
          <div class="journal__right-second">
          </div>
          <!-- Posición 5 y 6 -->
          <div class="journal__right-third">
            <div class="journal__right-third-images">
              <!-- Posición 5 -->
              <template v-if="entry.secciones[4]">
                <div class="journal__right-third-image">
                  <img v-if="entry.secciones[4].TIPO === 'imagen'" 
                       :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[4].VALUE" 
                       :alt="entry.secciones[4].TITULO || entry.proyecto.TITULO" 
                       class="journal__image">
                  <template v-else-if="entry.secciones[4].TIPO === 'video' && isVideoLink(entry.secciones[4])">
                    <template v-if="isDirectVideoUrl(entry.secciones[4])">
                      <video
                        :src="getVideoEmbedUrl(entry.secciones[4])"
                        autoplay
                        muted
                        loop
                        playsinline
                        class="journal__image"
                        style="width: 100%; height: 100%; object-fit: cover;"
                      ></video>
                    </template>
                    <template v-else>
                      <iframe
                        :src="getVideoEmbedUrl(entry.secciones[4])"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        class="journal__image"
                        style="width: 100%; height: 100%; object-fit: cover;"
                      ></iframe>
                    </template>
                  </template>
                  <div v-else-if="entry.secciones[4].TIPO === 'texto'" 
                       class="journal__text-section" 
                       v-html="entry.secciones[4].VALUE"></div>
                </div>
              </template>
              <!-- Posición 6-->
              <template v-if="entry.secciones[5]">
                <div class="journal__right-third-image">
                  <img v-if="entry.secciones[5].TIPO === 'imagen'" 
                       :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[5].VALUE" 
                       :alt="entry.secciones[5].TITULO || entry.proyecto.TITULO" 
                       class="journal__image">
                  <template v-else-if="entry.secciones[5].TIPO === 'video' && isVideoLink(entry.secciones[5])">
                    <template v-if="isDirectVideoUrl(entry.secciones[5])">
                      <video
                        :src="getVideoEmbedUrl(entry.secciones[5])"
                        autoplay
                        muted
                        loop
                        playsinline
                        class="journal__image"
                        style="width: 100%; height: 100%; object-fit: cover;"
                      ></video>
                    </template>
                    <template v-else>
                      <iframe
                        :src="getVideoEmbedUrl(entry.secciones[5])"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        class="journal__image"
                        style="width: 100%; height: 100%; object-fit: cover;"
                      ></iframe>
                    </template>
                  </template>
                  <div v-else-if="entry.secciones[5].TIPO === 'texto'" 
                       class="journal__text-section" 
                       v-html="entry.secciones[5].VALUE"></div>
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>

      <!-- Estructura para Mobile -->
      <div class="journal-mobile">
        <div class="journal-mobile__left">
          <h1>{{ entry.proyecto.TITULO }}</h1>
                    <template v-if="entry.secciones[0]">
            <div v-if="entry.secciones[0].TIPO === 'imagen'" class="journal-mobile__gif">
              <img :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[0].VALUE" 
                   :alt="entry.secciones[0].TITULO || entry.proyecto.TITULO" />
            </div>
            <div v-else-if="entry.secciones[0].TIPO === 'video' && isVideoLink(entry.secciones[0])" class="journal-mobile__gif">
              <template v-if="isDirectVideoUrl(entry.secciones[0])">
                <video
                  :src="getVideoEmbedUrl(entry.secciones[0])"
                  autoplay
                  muted
                  loop
                  playsinline
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></video>
              </template>
              <template v-else>
                <iframe
                  :src="getVideoEmbedUrl(entry.secciones[0])"
                  frameborder="0"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></iframe>
              </template>
            </div>
            <div v-else-if="entry.secciones[0].TIPO === 'texto'" 
                 class="journal-mobile__lorem" 
                 v-html="entry.secciones[0].VALUE_MOBILE || entry.secciones[0].VALUE"></div>
          </template>
          <template v-if="entry.secciones[2]">
            <div v-if="entry.secciones[2].TIPO === 'imagen'" class="journal-mobile__lorem">
              <img :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[2].VALUE" 
                   :alt="entry.secciones[2].TITULO || entry.proyecto.TITULO" 
                   style="width: 100%; height: auto; object-fit: cover;" />
            </div>
            <div v-else-if="entry.secciones[2].TIPO === 'video' && isVideoLink(entry.secciones[2])" class="journal-mobile__lorem">
              <template v-if="isDirectVideoUrl(entry.secciones[2])">
                <video
                  :src="getVideoEmbedUrl(entry.secciones[2])"
                  autoplay
                  muted
                  loop
                  playsinline
                  style="width: 100%; height: auto; object-fit: cover;"
                ></video>
              </template>
              <template v-else>
                <iframe
                  :src="getVideoEmbedUrl(entry.secciones[2])"
                  frameborder="0"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen
                  style="width: 100%; height: auto; object-fit: cover;"
                ></iframe>
              </template>
            </div>
            <div v-else-if="entry.secciones[2].TIPO === 'texto'" 
                 class="journal-mobile__lorem" 
                 v-html="entry.secciones[2].VALUE_MOBILE || entry.secciones[2].VALUE"></div>
          </template>
          <template v-if="entry.secciones[1]">
            <div v-if="entry.secciones[1].TIPO === 'imagen'" class="journal-mobile__image">
              <img :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[1].VALUE" 
                   :alt="entry.secciones[1].TITULO || entry.proyecto.TITULO" />
            </div>
            <div v-else-if="entry.secciones[1].TIPO === 'video' && isVideoLink(entry.secciones[1])" class="journal-mobile__image">
              <template v-if="isDirectVideoUrl(entry.secciones[1])">
                <video
                  :src="getVideoEmbedUrl(entry.secciones[1])"
                  autoplay
                  muted
                  loop
                  playsinline
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></video>
              </template>
              <template v-else>
                <iframe
                  :src="getVideoEmbedUrl(entry.secciones[1])"
                  frameborder="0"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></iframe>
              </template>
            </div>
            <div v-else-if="entry.secciones[1].TIPO === 'texto'" 
                 class="journal-mobile__image" 
                 v-html="entry.secciones[1].VALUE_MOBILE || entry.secciones[1].VALUE"></div>
          </template>
        </div>

        <div class="journal-mobile__right">
          <template v-if="entry.secciones[3]">
            <div v-if="entry.secciones[3].TIPO === 'texto'" 
                 class="journal-mobile__lorem-top" 
                 v-html="entry.secciones[3].VALUE_MOBILE || entry.secciones[3].VALUE"></div>
            <div v-else-if="entry.secciones[3].TIPO === 'imagen'" class="journal-mobile__image-item">
              <img :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[3].VALUE" 
                   :alt="entry.secciones[3].TITULO || entry.proyecto.TITULO" />
            </div>
            <div v-else-if="entry.secciones[3].TIPO === 'video' && isVideoLink(entry.secciones[3])" class="journal-mobile__image-item">
              <template v-if="isDirectVideoUrl(entry.secciones[3])">
                <video
                  :src="getVideoEmbedUrl(entry.secciones[3])"
                  autoplay
                  muted
                  loop
                  playsinline
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></video>
              </template>
              <template v-else>
                <iframe
                  :src="getVideoEmbedUrl(entry.secciones[3])"
                  frameborder="0"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen
                  style="width: 100%; height: 100%; object-fit: cover;"
                ></iframe>
              </template>
            </div>
          </template>
          <div class="journal-mobile__options">
          </div>
          <div class="journal-mobile__images">
            <template v-if="entry.secciones[4]">
              <div class="journal-mobile__image-item">
                <img v-if="entry.secciones[4].TIPO === 'imagen'" 
                     :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[4].VALUE" 
                     :alt="entry.secciones[4].TITULO || entry.proyecto.TITULO" />
                <template v-else-if="entry.secciones[4].TIPO === 'video' && isVideoLink(entry.secciones[4])">
                  <template v-if="isDirectVideoUrl(entry.secciones[4])">
                    <video
                      :src="getVideoEmbedUrl(entry.secciones[4])"
                      autoplay
                      muted
                      loop
                      playsinline
                      style="width: 100%; height: 100%; object-fit: cover;"
                    ></video>
                  </template>
                  <template v-else>
                    <iframe
                      :src="getVideoEmbedUrl(entry.secciones[4])"
                      frameborder="0"
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                      allowfullscreen
                      style="width: 100%; height: 100%; object-fit: cover;"
                    ></iframe>
                  </template>
                </template>
                <div v-else-if="entry.secciones[4].TIPO === 'texto'" 
                     class="journal-mobile__text-item" 
                     v-html="entry.secciones[4].VALUE_MOBILE || entry.secciones[4].VALUE"></div>
              </div>
            </template>
            <template v-if="entry.secciones[5]">
              <div class="journal-mobile__image-item">
                <img v-if="entry.secciones[5].TIPO === 'imagen'" 
                     :src="'<?=$global_public_repo?>/proyectos/' + entry.secciones[5].VALUE" 
                     :alt="entry.secciones[5].TITULO || entry.proyecto.TITULO" />
                <template v-else-if="entry.secciones[5].TIPO === 'video' && isVideoLink(entry.secciones[5])">
                  <template v-if="isDirectVideoUrl(entry.secciones[5])">
                    <video
                      :src="getVideoEmbedUrl(entry.secciones[5])"
                      autoplay
                      muted
                      loop
                      playsinline
                      style="width: 100%; height: 100%; object-fit: cover;"
                    ></video>
                  </template>
                  <template v-else>
                    <iframe
                      :src="getVideoEmbedUrl(entry.secciones[5])"
                      frameborder="0"
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                      allowfullscreen
                      style="width: 100%; height: 100%; object-fit: cover;"
                    ></iframe>
                  </template>
                </template>
                <div v-else-if="entry.secciones[5].TIPO === 'texto'" 
                     class="journal-mobile__text-item" 
                     v-html="entry.secciones[5].VALUE_MOBILE || entry.secciones[5].VALUE"></div>
              </div>
            </template>
          </div>
        </div>
      </div>
    </div>
  </template>
</div>