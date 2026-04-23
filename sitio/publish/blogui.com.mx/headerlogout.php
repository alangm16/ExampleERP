<style>
    [v-cloak] {
        display: none !important;
    }

    .nav-main {
        background-color: #171717;
        color: #FEFFFA;
    }

    .search-container {
        position: relative;
        display: flex;
        justify-content: center;
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
    }

    .search-input {
        width: 80%;
        max-width: 450px;
        padding: 12px 16px;
        height: 48px;
        border-radius: 999px;
        background-color: #333;
        color: #fff;
        border: none;
        outline: none;
        font-size: 16px;
    }

    .search-results {
        position: absolute;
        top: 100%;
        width: 100%;
        background: #171717;
        z-index: 1000;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        overflow-y: auto;
        padding: 0;
        left: 0;
        transform: none;
        max-height: 70vh;
    }

    .search-results-section {
        padding: 10px;
        padding-bottom: 3px;
        color: #fff;
    }

    .search-results-section>h3 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #ffffff;
        border-bottom: 2px solid rgba(255, 255, 255, 0.52);
        padding-bottom: 3px;
        position: sticky;
        top: 0;
        background: #171717; 
        z-index: 10;
        padding-top: 10px;
    }
        .search-results::-webkit-scrollbar {
        width: 8px;
    }

    .search-results::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
    }

    .search-results::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 4px;
    }

    .search-results::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.5);
    }


    .search-results-section:last-child {
        border-bottom: none;
    }

    .search-result-item {
        padding: 5px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);

    }

    .search-result-item>a {
        text-decoration: none;
        color: var(--font-primary);
    }

    #read {
        width: 100%;
        padding: 14px 50px 14px 20px;
        border: none;
        border-radius: 40px;
        height: 45px;
        font-size: 16px;
        background-color: #333;
        color: white;
        box-shadow: inset 1px 1px 3px #1a1a1a, inset -1px -1px 3px #444;
        outline: none;
    }

    .search-results {
        width: 100%;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
        border-bottom-left-radius: 7px;
        border-bottom-right-radius: 7px;
        left: 50%;
        transform: translateX(-50%) !important;
        right: auto;
        max-width: 600px;
        margin-top: 0px;
        max-height: 70vh;
    }

    .search-bar-icon {
        position: absolute;
        display: block;
        right: 90px;
        top: 50%;
        transform: translateY(-50%);
        width: 20px !important;
        height: 20px !important;
        pointer-events: none;
        opacity: 0.7;
        fill: none !important;
    }

    .autor-info {
        display: flex;
        flex-direction: column;
        padding: 6px 0;
    }

    .autor-nombre {
        font-weight: 600;
        font-size: 16px;
        color: #ffffff;
        margin-bottom: 2px;
    }

    .autor-usuario {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.6);
    }

    .nombre-bloguis {
        font-size: 16px;
        color: #ffffff;
        margin-bottom: 2px;
    }

    .autor-foto {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .insignia-verificado {
        position: relative;
        margin-left: 4px;
    }

    .autor-usuario-container {
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 2px;
    }

    .autor-seguidores {
        color: #8e8e8e;
        font-size: 14px;
    }

    .no-perfiles-mensaje, .mensaje-info {
    z-index: 0 !important;
    }

    @media only screen and (min-width:360px) and (max-width: 884px) {
        .search-results {
            top: 166px !important;
            width: 215px !important;
            border-radius: 0 0 12px 12px !important;
            right: 0 !important;
            left: auto !important;
            transform: none !important;
        }

        .search-mobile-wrapper {
            background-color: #171717;
            padding: 10px;
            border-radius: 0;
            width: fit-content;
            position: absolute;
            right: 0;
            top: 101px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        #read {
            background-color: #333;
            color: #ccc;
            border: none;
            padding: 8px 16px;
            font-size: 15px;
            border-radius: 999px;
            box-shadow: inset 1px 1px 3px #1a1a1a, inset -1px -1px 3px #444;
            width: 100%;
            min-width: 180px;
        }

        .search-icon {
            fill: none !important;
            stroke: #ffffff !important;
            display: block;
        }

        .dark .search-icon {
            fill: none !important;
            stroke: #ffffff !important;
        }

        .autor-usuario-container {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .search-result-item {
            padding: 5px 0;
        }

        .autor-nombre {
            font-size: 14px;
        }

        .autor-usuario, .autor-seguidores {
            font-size: 12px;
        }

        .insignia-verificado {
            position: relative;
            margin-left: 4px;
        }
    }
</style>
<?php
$cambiarFondo = '';

// Verificar si estamos en inicio sin filtros (tag, categoría, explorar, busqueda)
$esInicioSinFiltros = strpos($_SERVER['REQUEST_URI'], '/inicio') !== false && 
                       !isset($_REQUEST['tag']) && 
                       !isset($_REQUEST['categoria']) && 
                       !isset($_REQUEST['explorar']) && 
                       !isset($_REQUEST['busqueda']);

// Verificar si los parámetros existen y si edit es "false"
if ((isset($_GET['id'], $_GET['edit']) && $_GET['edit'] === 'false') ||
    (strpos($_SERVER['REQUEST_URI'], '/inicio') !== false && !$esInicioSinFiltros) ||
    strpos($_SERVER['REQUEST_URI'], '/perfil') !== false) {


    $cambiarFondo = '<a class="h-icon" alt="Theme Icon" @click="changeTheme" title="Cambiar modo claro/oscuro">
                            <svg width="22" viewBox="0 0 11 11" fill="#FEFFFA">
                                <use :class="this.theme===\'dark\' ? \'\' : \'\'"
                                    :href="this.theme===\'dark\' ? \'#sun\' : \'#moon\'"></use>
                            </svg>
                        </a>';
} else {
    // Si no entra al if, forzar el tema oscuro
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            document.body.classList.add("dark");
            localStorage.setItem("theme", "dark");
        });
        </script>';
}
?>
<nav id="app-nav" v-cloak>
    <div class="nav-main">
        <div id="nav-left">
            <a class="h-icon" href="<?php echo $ref_rel ?>" title="Inicio"><img src='<?php echo $ref_rel ?>assets/images/logo.png' alt="Logo"></a>
                            <div v-if="mostrarBusqueda && esMovil" class="search-mobile-wrapper">
                    <input
                        ref="inputBusqueda"
                        v-model="busqueda"
                        @focus="mostrarResultados = true"
                        @keydown="handleKeydown"
                        id="read"
                        type="text"
                        name="read"
                        placeholder="Búsqueda" />
                </div>

                            <div
                    v-if="mostrarResultados && busqueda && (
                            (busquedaAutores && busquedaAutores.length) || 
                            (busquedaArticulos && busquedaArticulos.length) || 
                            (busquedaCategorias && busquedaCategorias.length) || 
                            (busquedaTags && busquedaTags.length)
                        )"
                    ref="resultadosBusqueda"
                    class="search-results"
                    v-cloak>

                    <div v-if="busquedaAutores && busquedaAutores.length" class="search-results-section autores">
                        <h3>Autores</h3>
                        <div v-for="res in busquedaAutores" :key="res.ID" class="search-result-item" style="padding: 12px 16px; border-bottom: 1px solid #f0f0f0;">
                            <a class="link" :href="'perfil?id=' + res.ID" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 12px;">
                                <img :src="res.FOTO_PERFIL ? (global_reposerver + '/public/' + res.FOTO_PERFIL) : './assets/images/perfil.svg'"
                                     :alt="res.NOMBRE"
                                     class="autor-foto"
                                     style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
                                        <span class="autor-nombre">{{ res.NOMBRE }}</span>
                                        <img v-if="Number(res.OFICIAL) === 1 || Number(res.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" class="insignia-verificado" alt="Insignia" style="width:16px; height:16px; vertical-align: middle;">
                                    </div>
                                    <div class="autor-usuario-container" style="display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                        <span class="autor-usuario" style="font-weight: 600; font-size: 14px; color: #666666;">{{ res.USUARIO }}</span>                                       
                                        <span v-if="res.SEGUIDORES && res.SEGUIDORES > 0" class="autor-seguidores" style="color: #8e8e8e; font-size: 14px;">
                                            • {{ res.SEGUIDORES >= 1000000 ? (res.SEGUIDORES/1000000).toFixed(1) + ' mill.' : res.SEGUIDORES >= 1000 ? (res.SEGUIDORES/1000).toFixed(1) + 'k' : res.SEGUIDORES }} seguidores
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div v-if="busquedaArticulos && busquedaArticulos.length" class="search-results-section">
                        <h3>Bloguis</h3>
                        <div v-for="res in busquedaArticulos" :key="res.ID" class="search-result-item">
                            <a class="link" :href="'articulo?id='+res.ID+ '&edit=false'">
                                <p class="nombre-bloguis">{{ res.TITULO }}</p>
                            </a>
                        </div>
                    </div>

                    <!-- <div v-if="busquedaCategorias && busquedaCategorias.length" class="search-results-section">
                        <h3>Temas</h3>
                        <div v-for="res in busquedaCategorias" :key="res.ID" class="search-result-item">
                            <p class="nombre-bloguis">{{ res.NOMBRE }}</p>
                        </div>
                    </div> -->

                    <div v-if="busquedaTags && busquedaTags.length" class="search-results-section">
                        <h3>Tags</h3>
                        <div v-for="res in busquedaTags" :key="res.ID" class="search-result-item">
                            <a href="#" @click.prevent="filtrarPorTag(res.NOMBRE)" class="link">
                                <p class="nombre-bloguis">{{ res.NOMBRE.startsWith('#') ? res.NOMBRE : '#' + res.NOMBRE }}</p>
                            </a>
                        </div>
                    </div>
                </div>
        </div>
                    <!-- <div v-if="!esMovil" class="search-container">
                <input
                    ref="inputBusqueda"
                    v-model="busqueda"
                    @keydown="handleKeydown"
                    id="read"
                    type="text"
                    name="read"
                    class="search-input">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search search-bar-icon">
                    <circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>
                </svg>
            </div> -->
        <div id="nav-right">
            <!-- <a v-if="esMovil" href=" #" @click.prevent="toggleSearch" title="Buscar"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search search-icon"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg></a> -->
            <?php 
                $uriSinQuery = strtok($_SERVER['REQUEST_URI'], '?');
                $uriSinQuery = rtrim($uriSinQuery, '/');
                
                $esLandingExacta = (
                    $uriSinQuery === '/inicio' || 
                    $uriSinQuery === '' || 
                    $uriSinQuery === '/' || 
                    $uriSinQuery === rtrim($ref_rel, '/') || 
                    $uriSinQuery === rtrim($ref_rel, '/') . '/inicio' ||
                    substr($uriSinQuery, -7) === '/inicio'
                );
                
                $tieneQueryBusqueda = isset($_GET['tag']) || isset($_GET['categoria']) || isset($_GET['buscar']) || isset($_GET['s']);
                
                if ($esLandingExacta && !$tieneQueryBusqueda): 
            ?>
            <a href="#" @click.prevent="abrirModalCompartirPagina" class="semi-round btn-share auto h-icon" title="Compartir página" style="margin-right: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0;">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17,8 12,3 7,8"></polyline><line x1="12" x2="12" y1="3" y2="15"></line>
                </svg>
            </a>
            <?php   endif; ?>
            <a href="<?php echo $ref_rel ?>login" style="margin-right: 0px;" class="semi-round btn-login auto h-icon" title="Iniciar sesión">
                <span class="icon-button" style="display: flex; align-items: center;">
                    Login
                </span>
            </a>
            <a href="<?php echo $ref_rel ?>registro" class="semi-round btn-register auto h-icon" title="Crear cuenta">
                <span class="icon-button" style="display: flex; align-items: center;">
                    Reg&iacute;strate
                </span>
            </a>
            <?= $cambiarFondo ?>
        </div>
        <!--Modal de compartir página (reutilizando modal-compartir-landing)-->
        <div v-if="mostrarModalCompartirPagina" id="modal-compartir-pagina" class="modal">
            <div class="modal-contenido">
                <h2>Compartir en Redes Sociales</h2>
                <div class="compartir-link" style="max-width:fit-content">
                    <input type="text" id="input-link-challenge" :value="enlaceCompartirPagina" readonly>
                    <button class="copy-btn" @click="copiarEnlacePagina">Copiar Enlace</button>
                </div>
            </div>
            <div class="redes-sociales">
                <button @click="compartirRedPagina('whatsapp')" class="btn-red" id="btn-whatsapp">
                    <img src="<?php echo $ref_rel; ?>assets/images/icono-whatsapp.png" alt="WhatsApp">
                </button>
                <button @click="compartirRedPagina('facebook')" class="btn-red" id="btn-facebook">
                    <img src="<?php echo $ref_rel; ?>assets/images/icono-facebook2.png" alt="Facebook">
                </button>
                <button @click="compartirRedPagina('instaStories')" class="btn-red" id="btn-instagram">
                    <img src="<?php echo $ref_rel; ?>assets/images/icono-instagram.png" alt="InstaStories">
                </button>
                <button @click="compartirRedPagina('twitter')" class="btn-red" id="btn-twitter">
                    <img src="<?php echo $ref_rel; ?>assets/images/icono-twitterx.png" alt="X (Twitter)">
                </button>
                <button @click="compartirRedPagina('telegram')" class="btn-red" id="btn-telegram">
                    <img src="<?php echo $ref_rel; ?>assets/images/icono-telegram.png" alt="Telegram">
                </button>
            </div>
            <button class="close-btn" @click="cerrarModalPagina">&times;</button>
        </div>
    </div>
</nav>