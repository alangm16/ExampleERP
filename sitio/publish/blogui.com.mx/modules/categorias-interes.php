<?php
$to = $ref_rel . 'inicio';

function normalizeRedirectUrl($url) {
    if (empty($url)) {
        return './inicio';
    }
    
    $urlComponents = parse_url($url);
    
    if (isset($urlComponents['scheme']) && isset($urlComponents['host'])) {
        $path = isset($urlComponents['path']) ? $urlComponents['path'] : '/';
        $query = isset($urlComponents['query']) ? '?' . $urlComponents['query'] : '';
        
        $pathParts = explode('/', trim($path, '/'));
        $bloguiIndex = array_search('blogui.com.mx', $pathParts);
        
        if ($bloguiIndex !== false && isset($pathParts[$bloguiIndex + 1])) {
            $view = $pathParts[$bloguiIndex + 1];
            return './' . $view . $query;
        }
        
        return $path . $query;
    }
    
    if (substr($url, 0, 1) !== '.' && substr($url, 0, 1) !== '/') {
        return './' . $url;
    }
    
    return $url;
}

if (!empty($_REQUEST['redirect'])) {
    $to = normalizeRedirectUrl($_REQUEST['redirect']);
} elseif (!empty($_SESSION['referer_page'])) {
    $to = normalizeRedirectUrl($_SESSION['referer_page']);
} elseif (!empty($_SERVER["HTTP_REFERER"]) && strpos($_SERVER["HTTP_REFERER"], $_SERVER['HTTP_HOST']) !== false) {
    $urlComponents = parse_url($_SERVER["HTTP_REFERER"]);
    $pathArray = explode('/', $urlComponents['path']);
    if (!in_array('categorias-interes', $pathArray) && !in_array('login', $pathArray) && !in_array('registro', $pathArray)) {
        $to = normalizeRedirectUrl($_SERVER["HTTP_REFERER"]);
    }
}

echo '<script type="text/javascript"> globalThis.page_to = "' . htmlspecialchars($to, ENT_QUOTES, 'UTF-8') . '"</script>';
?>

<script type="text/javascript">
    if (window.location.search.includes('redirect=')) {
        const url = new URL(window.location);
        url.searchParams.delete('redirect');
        window.history.replaceState({}, '', url.pathname + (url.search ? url.search : ''));
    }
</script>

<style>
    /* Contenedor principal */
    .container.ajustes {
        max-width: 700px;
        width: 100%;
        text-align: center;
    }
</style>


<div class="category">
    <div id="vue-app" class="container ajustes">
        <div class="category-header">
            <h2 class="titulo-categoria">
                Bienvenido a <span class="brand-blogui">Blogui</span>
            </h2>
            <p
      class="subtitulo-categoria"
      v-html="
        step === 1
          ? 'Cuéntanos qué temas te interesan para crear una <br> experiencia única para ti.'
          : 'Prefiere artículos cortos o largos'
      "
    ></p>
        </div>

        <!-- Primera pregunta -->
        <div v-if="step === 1" class="categories-container">
            <button class="category-btn" v-for="category in categories" :key="category.NOMBRE"
                @click="toggleCategory(category.ID)"
                :class="{'dd': true, 'active': selectedCategories.includes(category.ID),'disabled': isDisabled(category)}">
                {{ category.NOMBRE}}
            </button>
        </div>

        <!-- Segunda pregunta -->
        <div v-if="step === 2" class="categories-container">
            <button class="category-btn" v-for="option in readingPreferences" :key="option.value"
                @click="selectReadingPreference(option.value)"
                :class="{'dd': true, 'active': readingPreference === option.value}">
                {{ option.label }}
            </button>
        </div>

        <div class="btn-container btn-ajustes">
            <button v-if="step === 2" class="category-btn-regresar" @click="prevStep">Regresar</button>
            <button class="category-btn-omitir" @click="omitir">Omitir</button>
            <button class="category-btn-siguiente" @click="nextStep">Siguiente</button>
        </div>
    </div>
</div>