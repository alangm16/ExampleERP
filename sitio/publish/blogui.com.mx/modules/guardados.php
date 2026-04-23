<style>
    /* .container-fecha-editar {
     display: none !important;
    } */

    .perfil__bloguiteca {
        display: flex;
        align-items: flex-end;
    }

    .perfil__icono {
        width: 40px;
        margin-bottom: 10px;
    }

    .perfil-titulo h1 {
        margin-left: 10px;
    }

    /* .footer-article {
        display: none !important;
    } */

    .article-content-preview { 
        display: none !important; 
    }

    .dark .footer-section {
        margin-top: auto !important; 
    }

    .titulo-article h5 {
        margin-bottom: 0px !important;
    }

    .menu-lateral ul li #guardadosMenu .menu-icon path{
        fill: #f57d76 !important;
        stroke: #363636 !important;
    }

    .menu-lateral ul li #guardadosMenu .menu-icon polyline{
        fill: #f57d76 !important;
        stroke: #363636 !important;
    }

    .menu-lateral ul li #guardadosMenu .menu-icon svg {
        fill: none !important;
        stroke: #f57d76 !important;
        transform: scale(1.2);
    }


    .dark .menu-lateral ul li #guardadosMenu .menu-icon path{
        fill: #f57d76 !important;
        stroke: var(--bg-primary) !important;
    }

    .dark .menu-lateral ul li #guardadosMenu .menu-icon polyline{
        fill: #f57d76 !important;
        stroke: var(--bg-primary) !important;
    }


    @media screen and (max-width: 1023px) {
        .menu-lateral ul li #guardadosMenu .menu-icon * {
            stroke: #f57d76 !important;
            fill: none !important;
        }
    }

    @keyframes expandAfter {
        from {
            width: 0;
        }
        to {
            width: 55px;
        }
    }
    .menu-lateral ul li #guardadosMenu::after {
        animation: expandAfter 0.4s ease forwards;
    }
    .menu-lateral ul li #guardadosMenu::after {
        width: 55px;
    }
    div.resume-article {
        padding: 0;
    }

    .fecha-article {
        flex-direction: column;
        gap: 1px;
    }

    article.resume-article {
        width: 100%;
        padding-top: 0px;
    }
    .content-article {
        height: auto !important;
    }
    .body-article {
        max-height: auto !important;
        min-height: auto !important;
        margin-bottom: 16px;
        padding-top: 0px;
    }
    .anclado{
        display: none;
    }
    .archivar-link{display: none;}
    .categories-comunidad li {
    display: flex; 
    }
    .categories-comunidad li a {
    display: flex;
    align-items: center;     
    justify-content: center; 
    padding: 8px 16px;
    border-radius: 5px;
    text-decoration: none !important;
    color: #333;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid transparent;
    box-sizing: border-box;
    height: 25px; 
    width: 90px; 
    font-size: 16px !important;
    }

    .dark .categories-comunidad li a {
    text-decoration: none !important; 
    font-size: 16px !important;
    }

    /* Style for the active category */
    .categories-comunidad li a.active-category,
    .categories-comunidad li a:active,
    .categories-comunidad li a[active] {
    background-color: #F1928D;
    color: white;
    border: 1px solid #F1928D;
    box-shadow: inset 0 0 0 rgba(0, 0, 0, 0.1);
    padding: 12px 24px; 
    font-size: 16px; 
    }

    /* Style for the active category */
    .dark .categories-comunidad li a.active-category,
    .dark .categories-comunidad li a:active,
    .dark .categories-comunidad li a[active] {
    color: white !important;
    box-shadow: inset 0 0 0 rgba(0, 0, 0, 0.1);
    padding: 12px 24px; 
    font-size: 16px; 
    }

    /* Hover effect for non-active categories */
    .categories-comunidad li a:not(.active-category):hover {
    background-color: #f0f0f0;
    border: 1px solid #e0e0e0;
    }

    .card .author-name,
    .articles-container .author-name,
    .resume-article .author-name {
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
        display: block;
    }

    .card .author-container,
    .articles-container .author-container,
    .resume-article .author-container {
        max-width: 100%;
        overflow: hidden;
    }

    .card .author,
    .articles-container .author,
    .resume-article .author {
        max-width: 100%;
        overflow: hidden;
        flex-shrink: 1;
        min-width: 0;
    }

    .card .author-text,
    .articles-container .author-text,
    .resume-article .author-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
        flex: 1;
        min-width: 0;
    }

    .card,
    .articles-container,
    .resume-article {
        overflow: visible;
        word-wrap: break-word;
    }

    .card .content-article,
    .articles-container .content-article,
    .resume-article .content-article {
        overflow: hidden;
    }

    @media (max-width: 1200px) {
        .palabra-seguidor{
            display: none;
        }
    }

    @media screen and (max-width: 1023px) {
        .perfil__bloguiteca {
            margin-left: 10%;
        }

        .perfil__icono {
            width: 35px;
        }
    }

    @media screen and (max-width: 884px) {
        .perfil__icono {
            width: 30px;
        }

        .perfil-titulo h1 {
            margin-left: 5px;
        }
    }

    @media (max-width: 885px) and (min-width: 600px) {
    .card, .resume-article {
    width: 100%;
    margin: 0;
    padding: 4px;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-overflow: ellipsis;
    margin-bottom: 20px;
  }

  .dark .card, .resume-article {
    width: 100%;
    margin: 0;
    padding: 4px;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-overflow: ellipsis;
    margin-bottom: 20px;
    }
    }

    @media (max-width: 600px) {
    .card, .resume-article {
    width: 100%;
    margin: 0 auto;
    max-height: 300px;
    margin-bottom: 50px;
    }

    .dark .card, .resume-article {
    width: 100%;
    margin: 0 auto;
    max-height: 300px;
    margin-bottom: 50px;
    }

    .card .content-article {
    width: 96% !important;
    }  
    }
    .titulo-inicio {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-left: 20px;
    }

    .titulo-inicio svg {
        width: 36px;
        height: 36px;
        margin: 0;
        padding: 0;
        display: block;
        transform: translateY(10px);
    }

    .titulo-inicio svg path {
        stroke: #363636;
        fill: none;
    }

    .titulo-inicio svg polyline {
        stroke: #363636;
        fill: none;
    }

    .dark .titulo-inicio svg path {
        stroke: var(--bg-primary);
        fill: none;
    }

    .dark .titulo-inicio svg polyline {
        fill: none;
        stroke: var(--bg-primary);
    }

    .titulo-inicio h1 {
        margin: 0;
        padding: 0;
    }

    @media (max-width: 600px) {
        .titulo-inicio svg {
            width: 19px;
            height: 19px;
            transform: translateY(14px);
        }
    }
</style>

<div id="contenido-loader" class="cargando-message">
    <div class="loader-content">
        <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
        <span>Cargando... <div class="loader"></div></span>
    </div>
</div>
<main id="vue-guardados" class="hidden-contenido">
    <?php include_once $ref_rel . "articulosVue.php"; ?>
    <div class="perfil-titulo" style="z-index: 100;">
        <div class="perfil__bloguiteca titulo-inicio" style="padding-left: 20px;">
            
            <svg class="perfil__icono" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 176.083 176.084" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"
                stroke="#FFFFFF"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> 
                    <path d="M34.197,142.311h28.599V33.647H34.197V142.311z M38.78,40.518h19.426v2.78H38.78V40.518z M38.78,47.19h19.426v2.78H38.78 V47.19z M38.78,132.669h19.426v2.781H38.78V132.669z"></path> <path d="M0,142.437h28.595V33.776H0V142.437z M4.578,40.646h19.434v2.78H4.578V40.646z M4.578,47.319h19.434v2.78H4.578V47.319z M4.578,132.8h19.434v2.78H4.578V132.8z"></path> <path d="M68.395,33.647v108.663h28.602V48.217V33.647H68.395z M92.405,135.45H72.972v-2.781h19.433V135.45z M92.405,49.971H72.972 v-2.78h19.433V49.971z M92.405,43.298H72.972v-2.78h19.433V43.298z"></path> <path d="M121.752,33.91L96.997,48.217l54.32,94.094l24.767-14.304L121.752,33.91z M104.389,51.858l16.826-9.716l1.396,2.427 l-16.831,9.71L104.389,51.858z M124.554,47.918l1.392,2.416l-16.823,9.71 M150.468,131.668l16.832-9.712l1.391,2.419 l-16.832,9.706L150.468,131.668z"></path> </g> </g> </g>
            </svg>
            
            <h1>Bloguiteca<span>.</span></h1>
        </div>
        
        <div class="perfil-separador"></div>
    </div>
    <?php include_once $ref_rel . "menu-lateral.php"; ?>
    <section id="guardados-app">
        <span v-if="showPopup">
            <?php include_once $ref_rel . "popup-usuario.php"; ?>
        </span>

        <div class="main-comunidad">
        <!-- SECCION DE Guardados -->
        <section class="seccion-comunidad">
         <div class="perfil-titulo-comunidad">
          <h1>Guardados<span>.</span></h1>
         <div class="perfil-separador-comunidad"></div>
        </div>
        <!-- fecha edicion cambio -->
          <div class="bookmarks-carousel">
          <div v-if="!articulos || articulos.length === 0" style="margin-top: 35px; padding-left: 10px;"><p>No hay artículos guardados.</p></div>
           <div v-else v-for="(articulo, indice) in articulos" :key="articulo.id" 
            :class="['card', 'articles-container', 
            { 'pink-card': articulo.destacado == 1 }]" 
            :style="{ backgroundColor: articulo.color_hex || '#ffffff' }" 
            @click="redirectToArticle(articulo)">
                <blogui-articulo 
                    @alerta="alertaPopup"
                    :fecha="articulo.fecha_publicacion"
                    :fecha-edicion="articulo.fecha_edicion"
                    :titulo="articulo.titulo"
                    :autor="articulo.author.nombre"
                    :ia="articulo.ia"
                    :contenido="articulo.contenido"
                    :contenido-completo="articulo.contenidoCompleto" 
                    :likes="articulo.likes"
                    :comentarios="articulo.comentarios"
                    :reads="articulo.vistas"
                    :url="'articulo?id=' + articulo.id + '&edit=false'"
                    :perfil="articulo.author.id"
                    :liked="articulo.isLike"
                    :indice="indice"
                    :id="articulo.id"
                    :usuario-id="articulo.author.id"
                    :status="articulo.estado"
                    :save="articulo.isSave"
                    :tiempo="articulo.time"
                    :mostrarFooter="false"
                    :foto-perfil="articulo.author.imagen"
                    :categoria="articulo.categoria"
                    :biografia-autor="articulo.author.biografia || '​'"
                    :seguidores="articulo.author.seguidores"
                    :username="articulo.author.username"
                    :nombre-completo="articulo.author.nombreCompleto"
                    :verificado="articulo.author.verificado">
             </blogui-articulo>
            </div>  
            </div>
        </section>

            <!-- SECCION DE Bookmarks -->
            <section class="seccion-comunidad">
             <div class="perfil-titulo-comunidad">
              <h1>Marcadores<span>.</span></h1>
             <div class="perfil-separador-comunidad"></div>
            </div>
            <!-- fecha edicion cambio -->
             <div class="bookmarks-carousel">
              <div v-if="bookmarks.length === 0" style="margin-top: 35px; padding-left: 10px;"><p>No tienes bookmarks guardados.</p></div>
              <div v-for="(bookmark, indice) in bookmarks" :key="bookmark.id" :id="'marca_' + bookmark.idArticulo" 
                :class="['card', 'articles-container', bookmark.color, 
                { 'red-card': bookmark.esEspecial }, { 'pink-card': bookmark.destacado == 1 }]" 
                :style="{ backgroundColor: bookmark.color_hex || '#ffffff' }">
                <blogui-articulo 
                    @alerta="alertaPopup"
                    :fecha="bookmark.fecha_publicacion_articulo"
                    :fecha-edicion="bookmark.fecha_edicion"
                    :titulo="bookmark.tituloArticulo"
                    :autor="bookmark.autorArticulo"
                    :ia="bookmark.ia"
                    :contenido="bookmark.parrafo??bookmark.textoBookmark"
                    :contenido-completo="bookmark.contenidoCompleto || bookmark.contenidoArticulo"
                    :parrafo="bookmark.parrafoCompleto"
                    :url="bookmark.url+'&book-mark=true'"
                    :id="bookmark.idArticulo"
                    :usuario-id="bookmark.idAutor"
                    :mostrarFooter="false"
                    :likes="bookmark.likes"
                    :comentarios="bookmark.comentarios"
                    :tiempo="bookmark.tiempoLectura"
                    :reads="bookmark.vistas"
                    :indice="indice"
                    :foto-perfil="bookmark.foto_perfil"
                    :perfil="bookmark.idAutor"
                    :categoria="bookmark.categoria || bookmark.nombreCategoria"
                    :biografia-autor="bookmark.biografia || '\u200B'"
                    :seguidores="bookmark.seguidores"
                    :username="bookmark.autorArticulo"
                    :nombre-completo="bookmark.nombreUsuario"
                    :verificado="bookmark.verificado">
               </blogui-articulo>
             </div>
            </div>
        </section>

        <section class="seccion-comunidad">

        <!-- Columna de Highlights -->
        <div class="article-column">
          <div class="perfil-titulo-comunidad">
             <h1>Subrayados<span>.</span></h1>
          <div class="perfil-separador-comunidad"></div>
          </div>
            <div v-if="highlights.length === 0" style="margin-top: 35px; padding-left: 10px;">
             <p>No hay highlights disponibles.</p>
            </div>
            <!-- fecha edicion cambio -->
            <div class="highlights-carousel">
            <div v-for="(highlight, indice) in highlights" :key="highlight.id" 
            :class="['card', 'articles-container', 
            { 'pink-card': highlight.destacado == 1 }]" 
            :style="{ backgroundColor: highlight.color_hex || '#ffffff' }">
            <blogui-articulo @alerta="alertaPopup"
                :parent-clickable="true"
                :class="{ 'red-card': highlight.esEspecial }"
                :fecha="highlight.fecha_publicacion"
                :fecha-edicion="highlight.fecha_edicion"
                :titulo="highlight.tituloArticulo"
                :autor="highlight.autor.nombre"
                :ia="highlight.ia"
                :contenido="highlight.textoHighlight"
                :contenido-completo="highlight.contenidoCompleto || highlight.contenido"
                :likes="highlight.likes"
                :comentarios="highlight.comentarios"
                :tiempo="highlight.tiempoLectura"
                :reads="highlight.vistas"
                :url="highlight.url"
                :id="highlight.idArticulo"
                :usuario-id="highlight.idAutor"
                :liked="highlight.isLike"
                :indice="indice"
                :foto-perfil="highlight.autor.imagen"
                :mostrarFooter="false"
                :perfil="highlight.idAutor"
                :categoria="highlight.categoria || highlight.nombreCategoria"
                :biografia-autor="highlight.biografia || '\u200B'"
                :seguidores="highlight.seguidores"
                :username="highlight.autorArticulo"
                :nombre-completo="highlight.nombreUsuario"
                :verificado="highlight.verificado">
            </blogui-articulo>
          </div>
        </div>
    </div>

    </div>
    <div class="main-comunidad-mobil" style="display:none;">
            <section id="categories-comunidad" style="z-index: 1;" style="display:none;" >
            <ul class="categories-comunidad">
            <li><a :id="-1" :class="{ 'active-category': categoriaSeleccionada === -1 }" v-on:click="articulosCategoria(-1)">Guardados</a></li>
            <li><a :id="-2" :class="{ 'active-category': categoriaSeleccionada === -2 }" v-on:click="articulosCategoria(-2)">Marcadores</a></li>
            <li><a :id="-3" :class="{ 'active-category': categoriaSeleccionada === -3 }" v-on:click="articulosCategoria(-3)">Subrayados</a></li>
            </ul>
            </section>
            <!-- SECCION DE SEGUIDOS -->
             <!-- fecha edicion cambio -->
            <section class="seccion-comunidad-mobil" v-show="categoriaSeleccionada === -1">
        <div v-if="articulos && articulos.length > 0" class="articles-container-mobil">
            <div v-for="(articulo, indice) in articulos" :key="articulo.id" :class="['card', 'articles-container', { 'pink-card': articulo.destacado == 1 }]" :style="{ backgroundColor: articulo.color_hex || '#ffffff' }">
                <blogui-articulo 
                    class="resume-article"
                    @alerta="alertaPopup"
                    :fecha="articulo.fecha_publicacion"
                    :fecha-edicion="articulo.fecha_edicion"
                    :titulo="articulo.titulo"
                    :autor="articulo.author.nombre"
                    :ia="articulo.ia"
                    :contenido="articulo.contenido"
                    :contenido-completo="articulo.contenidoCompleto" 
                    :likes="articulo.likes"
                    :comentarios="articulo.comentarios"
                    :reads="articulo.vistas"
                    :url="'articulo?id=' + articulo.id + '&edit=false'"
                    :perfil="articulo.author.id"
                    :liked="articulo.isLike"
                    :indice="indice"
                    :id="articulo.id"
                    :usuario-id="articulo.author.id"
                    :status="articulo.estado"
                    :save="articulo.isSave"
                    :tiempo="articulo.time"
                    :mostrarFooter="false"
                    :foto-perfil="articulo.author.imagen"
                    :categoria="articulo.categoria"
                    :biografia-autor="articulo.author.biografia || '​'"
                    :seguidores="articulo.author.seguidores"
                    :username="articulo.author.username"
                    :nombre-completo="articulo.author.nombreCompleto"
                    :verificado="articulo.author.verificado">
                </blogui-articulo>
            </div>
        </div>
        <div v-else style="margin-top: 35px; padding: 20px; display:flex; justify-content: center; align-items: center;">
            <p>No hay artículos disponibles.</p>
        </div>
    </section>

        <!-- SECCION DE SEGUIDORES -->
         <!-- fecha edicion cambio -->
        <section class="seccion-comunidad-mobil" v-show="categoriaSeleccionada === -2">
        <div v-if="bookmarks && bookmarks.length > 0" class="articles-container-mobil">
            <div v-for="(bookmark, indice) in bookmarks" :key="bookmark.id" :id="'marca_' + bookmark.idArticulo" :class="['card', 'articles-container', bookmark.color, { 'red-card': bookmark.esEspecial }]" :style="{ backgroundColor: bookmark.color_hex || '#ffffff' }">
                <blogui-articulo 
                    class="resume-article"
                    @alerta="alertaPopup"
                    :fecha="bookmark.fecha_publicacion_articulo"
                    :fecha-edicion="bookmark.fecha_edicion"
                    :titulo="bookmark.tituloArticulo"
                    :autor="bookmark.autorArticulo"
                    :ia="bookmark.ia"
                    :contenido="bookmark.parrafo??bookmark.textoBookmark"
                    :contenido-completo="bookmark.contenidoCompleto || bookmark.contenidoArticulo"
                    :parrafo="bookmark.parrafoCompleto"
                    :url="bookmark.url+'&book-mark=true'"
                    :id="bookmark.idArticulo"
                    :usuario-id="bookmark.idAutor"
                    :mostrarFooter="false"
                    :likes="bookmark.likes"
                    :comentarios="bookmark.comentarios"
                    :tiempo="bookmark.tiempoLectura"
                    :reads="bookmark.vistas"
                    :indice="indice"
                    :foto-perfil="bookmark.foto_perfil"
                    :perfil="bookmark.idAutor"
                    :categoria="bookmark.categoria || bookmark.nombreCategoria"
                    :biografia-autor="bookmark.biografia || '\u200B'"
                    :seguidores="bookmark.seguidores"
                    :username="bookmark.autorArticulo"
                    :nombre-completo="bookmark.nombreUsuario"
                    :verificado="bookmark.verificado">
                </blogui-articulo>
            </div>
        </div>
        <div v-else style="margin-top: 35px; padding: 20px; display:flex; justify-content: center; align-items: center;">
            <p>No hay artículos disponibles.</p>
        </div>
    </section>

        <!-- SECCION DE COMUNIDAD -->
         <!-- fecha edicion cambio -->
        <section class="seccion-comunidad-mobil" v-show="categoriaSeleccionada === -3">
        <div v-if="highlights && highlights.length > 0" class="articles-container-mobil">
            <div v-for="(highlight, indice) in highlights" :key="highlight.id" :class="['card', 'articles-container']" :style="{ backgroundColor: highlight.color_hex || '#ffffff' }">
                <blogui-articulo 
                    class="resume-article"
                    @alerta="alertaPopup"
                    :fecha="highlight.fecha_publicacion"
                    :fecha-edicion="highlight.fecha_edicion"
                    :titulo="highlight.tituloArticulo"
                    :autor="highlight.autor.nombre"
                    :ia="highlight.ia"
                    :contenido="highlight.textoHighlight"
                    :contenido-completo="highlight.contenidoCompleto || highlight.contenido"
                    :likes="highlight.likes"
                    :comentarios="highlight.comentarios"
                    :tiempo="highlight.tiempoLectura"
                    :reads="highlight.vistas"
                    :url="highlight.url"
                    :id="highlight.idArticulo"
                    :usuario-id="highlight.idAutor"
                    :liked="highlight.isLike"
                    :indice="indice"
                    :foto-perfil="highlight.autor.imagen"
                    :mostrarFooter="false"
                    :perfil="highlight.idAutor"
                    :categoria="highlight.categoria || highlight.nombreCategoria"
                    :biografia-autor="highlight.biografia || '\u200B'"
                    :seguidores="highlight.seguidores"
                    :username="highlight.autorArticulo"
                    :nombre-completo="highlight.nombreUsuario"
                    :verificado="highlight.verificado">
                </blogui-articulo>
            </div>
        </div>
        <div v-else style="margin-top: 35px; padding: 20px; display:flex; justify-content: center; align-items: center;">
            <p>No hay artículos disponibles.</p>
        </div>
    </section>
    </div>
    <!--Modal de compartir-->
<div id="modal-compartir" class="modal" v-show="mostrarModalGlobal">
            <div class="modal-contenido">
                <h2>Compartir en Redes Sociales</h2>
                <input type="text" id="input-link" readonly>
                <button class="copy-btn" @click="copiarDesdeModal">Copiar Enlace</button>
            </div>

            <div class="redes-sociales">
                <button @click="compartirRed('whatsapp')" class="btn-red" id="btn-whatsapp">
                    <img src="./assets/images/icono-whatsapp.png" alt="WhatsApp">
                </button>
                <button @click="compartirRed('facebook')" class="btn-red" id="btn-facebook">
                    <img src="./assets/images/icono-facebook2.png" alt="Facebook">
                </button>
                <button @click="compartirRed('instaStories')" class="btn-red" id="btn-facebook">
                    <img src="./assets/images/icono-instagram.png" alt="InstaStories">
                </button>
                <button @click="compartirRed('twitter')" class="btn-red" id="btn-twitter">
                    <img src="./assets/images/icono-twitterx.png" alt="X (Twitter)">
                </button>
                <button @click="compartirRed('telegram')" class="btn-red" id="btn-telegram">
                    <img src="./assets/images/icono-telegram.png" alt="Telegram">
                </button>
                <!-- <button onclick="compartirRed('messenger')" class="btn-red" id="btn-messenger">
                    <img src="./assets/images/icono-messenger.png" alt="Messenger">
                </button>-->
            </div>
            <button class="close-btn" @click="cerrarModal">&times;</button>
        </div>
    </section>
</main>

<!-- ========== DRIVER.JS PARA TUTORIAL INTERACTIVO ========== -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css"/>
<script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>

<style>
    /* Estilos generales del popover */
    .driver-popover {
        background-color: #212121 !important;
        color: #ffffff !important;
        border-radius: 24px !important;
        padding: 30px 25px 20px 25px !important;
        max-width: 400px !important;
        min-width: 320px !important;
        box-shadow: 0 0 0 2px #F1928D, 0 15px 50px rgba(0,0,0,0.5) !important;
        border: none !important;
        font-family: 'Roboto', sans-serif !important;
        z-index: 1000000 !important; 
        display: flex !important;
        flex-direction: column !important;
        overflow: visible !important;
        position: fixed !important;
        box-sizing: border-box !important;
        min-height: auto !important;
        height: auto !important;
    }
    
    .driver-popover-title {
        margin: 0 0 12px 0 !important;
        padding: 0 !important;
        font-size: 18px !important;
        line-height: 1.4 !important;
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        overflow: visible !important;
    }
    
    .driver-popover-description {
        margin: 0 0 0 0 !important;
        padding: 0 !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        overflow: visible !important;
    }
    
    @media (max-width: 480px) {
        .driver-popover {
            max-width: calc(100vw - 30px) !important;
            min-width: calc(100vw - 30px) !important;
            padding: 20px 18px 16px 18px !important;
            border-radius: 20px !important;
            width: auto !important;
        }
        
        .driver-popover-title {
            font-size: 16px !important;
        }
        
        .driver-popover-description {
            font-size: 13px !important;
        }
    }

    /* Wrapper del popover para asegurar pointer-events */
    .driver-popover-wrapper {
        position: fixed !important;
        z-index: 1000000 !important;
        pointer-events: auto !important;
    }

    /* Footer del popover */
    .driver-popover-footer {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        position: relative !important;
        margin-top: 0 !important;
        pointer-events: auto !important;
        flex-direction: row !important;
        width: 100% !important;
        max-width: 100% !important;
        gap: 8px !important;
        flex-wrap: nowrap !important;
        box-sizing: border-box !important;
        min-height: 40px !important;
        overflow: visible !important;
        padding: 0 !important;
    }
    
    @media (max-width: 480px) {
        .driver-popover-footer {
            gap: 6px !important;
            flex-wrap: nowrap !important;
            min-height: 36px !important;
        }
    }

    /* Contenedor de botones de navegación */
    .driver-popover-navigation-btns {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 8px !important;
        order: 0 !important;
        flex-shrink: 0 !important;
        box-sizing: border-box !important;
        flex: 0 0 auto !important;
        justify-content: flex-end !important;
        max-width: 100% !important;
        overflow: visible !important;
    }
    
    @media (max-width: 480px) {
        .driver-popover-navigation-btns {
            gap: 6px !important;
            flex: 0 0 auto !important;
            justify-content: flex-end !important;
            max-width: 100% !important;
        }
        
        .driver-popover-next-btn,
        .driver-popover-prev-btn,
        .driver-popover-done-btn {
            padding: 6px 12px !important;
            font-size: 11px !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
            max-width: none !important;
        }
    }

    /* Botón Siguiente */
    .driver-popover-next-btn {
        background-color: #F1928D !important;
        color: #ffffff !important;
        border-radius: 50px !important;
        padding: 8px 20px !important;
        font-weight: 700 !important;
        border: none !important;
        text-shadow: none !important;
        cursor: pointer !important;
        pointer-events: auto !important;
        position: relative !important;
        z-index: 1000001 !important;
        font-size: 14px !important;
        flex-shrink: 0 !important;
    }

    /* Botón Anterior */
    .driver-popover-prev-btn {
        background: transparent !important;
        color: #ffffff !important; 
        border: none !important;
        font-weight: 700 !important; 
        opacity: 1 !important;
        text-shadow: none !important;
        cursor: pointer !important;
        pointer-events: auto !important;
        position: relative !important;
        z-index: 1000001 !important;
        font-size: 14px !important;
        padding: 8px 12px !important;
        flex-shrink: 0 !important;
    }

    /* Botón Finalizar */
    .driver-popover-done-btn {
        background-color: #F1928D !important;
        color: #ffffff !important;
        border-radius: 50px !important;
        padding: 8px 20px !important;
        font-weight: 700 !important;
        border: none !important;
        text-shadow: none !important;
        cursor: pointer !important;
        pointer-events: auto !important;
        position: relative !important;
        z-index: 1000001 !important;
        font-size: 14px !important;
        flex-shrink: 0 !important;
    }

    /* Botón de cerrar */
    .driver-popover-close-btn {
        color: #aaaaaa !important;
        cursor: pointer !important;
        pointer-events: auto !important;
        position: absolute !important;
        top: 15px !important;
        right: 15px !important;
        z-index: 1000001 !important;
        width: auto !important;
        height: auto !important;
        padding: 0 !important;
        margin: 0 !important;
        background: none !important;
        border: none !important;
        font-size: 20px !important;
        line-height: 1 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    /* Sección para dots y progress text */
    .driver-popover-progress-section {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        padding: 15px 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        flex-shrink: 0 !important;
        overflow: visible !important;
    }
    
    @media (max-width: 480px) {
        .driver-popover-progress-section {
            padding: 12px 0 !important;
            gap: 6px !important;
        }
    }

    /* Contenedor de puntos rositas */
    .custom-driver-dots {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
    }

    .custom-driver-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.3);
        transition: background-color 0.3s ease;
    }

    .custom-driver-dot.active {
        background-color: #F1928D;
    }

    /* Progress text centrado */
    .driver-popover-progress-text {
        text-align: center !important;
        width: 100% !important;
        margin: 0 !important;
        position: relative !important;
    }
    
    /* Prevenir movimiento del elemento categories-comunidad durante el tutorial */
    section#categories-comunidad.driver-active-element,
    section#categories-comunidad.driver-js-active-element,
    section#categories-comunidad.driver-js-highlighted-element {
        position: static !important;
        transform: none !important;
        top: auto !important;
        left: auto !important;
        right: auto !important;
        bottom: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        width: auto !important;
        height: auto !important;
        inset: auto !important;
    }
    
    /* Forzar posición del popover debajo de los botones en móvil */
    @media (max-width: 1023px) {
        .driver-popover-wrapper[data-position="bottom"] .driver-popover {
            position: fixed !important;
            transform: none !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        
        .driver-popover-wrapper[data-position="bottom"] {
            position: fixed !important;
            transform: none !important;
            top: 0 !important;
            left: 0 !important;
            right: auto !important;
            bottom: auto !important;
        }
        
        /* Asegurar que el popover esté debajo del section de categorías */
        body.driver-js-show-overlay .driver-popover-wrapper[data-position="bottom"] {
            top: 0 !important;
            bottom: auto !important;
        }
        
        /* Considerar safe areas de iOS */
        @supports (padding: env(safe-area-inset-top)) {
            .driver-popover-wrapper[data-position="bottom"] .driver-popover {
                padding-left: env(safe-area-inset-left);
                padding-right: env(safe-area-inset-right);
            }
        }
    }
</style>