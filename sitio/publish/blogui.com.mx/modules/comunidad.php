<style>
    img[src*="perfil_cuadrado.svg"] {
        border-radius: 10px !important;
        height: auto;
    }

    .seguidoscom{
        display: flex;
        width: 100%;
        max-height: 92px;
    }

    .menu-lateral ul li #comunidadMenu .menu-icon * {
            stroke: #f57d76 !important;
            fill: #f57d76 !important;
    }

    @media screen and (max-width: 1023px) {
        .menu-lateral ul li #comunidadMenu .menu-icon * {
            stroke: #f57d76 !important;
            fill: #f57d76 !important;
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

    .menu-lateral ul li #comunidadMenu::after {
        animation: expandAfter 0.4s ease forwards;
    }

    .menu-lateral ul li #comunidadMenu::after {
        width: 55px;
    }

    div.resume-article {
        padding: 0;
    }
    .resume-article p {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 1; 
    overflow: hidden;
    text-overflow: ellipsis;
    max-height: 2em;
    line-height: 1.6em;
    }
    .botonfoll{
        -webkit-line-clamp: unset !important;
        overflow: visible !important;
        max-height: initial !important;
    }
    
    .resume-article {
        width: 96%;
        height: 100px;
    }       
    .content-article {
        height: auto !important;    
    }
    .body-article {
        max-height: auto !important;
        min-height: auto !important;
        margin-bottom: 16px;
    }
    .anclado{
        display: none;
    }
    .archivar-link{display: none;}
    .popup-container__buttons2{
        position: relative;
    }
    .link{
        display: flex;
        width: 100%;
        cursor: pointer;
    }
    #semi1{
        display: flex;
        height: 30px;
    }
    /* Style for the active category */
    .categories-comunidad li a.active-category,
    .categories-comunidad li a:active,
    .categories-comunidad li a[active] {
    background-color: #F1928D;
    color: white;
    box-shadow: inset 0 0 0 rgba(0, 0, 0, 0.1);
    padding: 1px 3px; 
    font-size: 16px !important; 
    } 

    /* Style for the active category */
    .dark .categories-comunidad li a.active-category,
    .dark .categories-comunidad li a:active,
    .dark .categories-comunidad li a[active] {
    background-color: #F1928D;
    color: white !important;
    border: 1px solid #F1928D;
    box-shadow: inset 0 0 0 rgba(0, 0, 0, 0.1);
    padding: 1px 3px;
    font-size: 16px !important;
    }

    .categories-comunidad li a {
    text-decoration: none !important; 
    font-size: 16px !important;
    }   
    .dark .categories-comunidad li a {
    text-decoration: none !important; 
    font-size: 16px !important;
    }

    .titulo-comunidad {
        display: flex;
        align-items: center;
        gap: 6px;
        padding-left: 20px;
    }

    .titulo-comunidad svg {
        width: 35px;
        height: 35px;
        margin: 0;
        padding: 0;
        display: block;
        transform: translateY(10px);
        fill: #363636;
        stroke: #363636;
    }

    .dark .titulo-comunidad svg {
        fill: #f2efe6;
        stroke: #f2efe6;
    }

    .titulo-comunidad h1 {
        margin: 0;
        padding: 0;
    }

    @media (max-width: 600px) {
        .titulo-comunidad svg {
            width: 22px !important;
            height: 22px !important;
            transform: translateY(14px)!important; 
        }
    }

    .nombre-insignia {
        display: flex;
        align-items: center;
        min-width: 0;
    }

    .nombre-recortada {
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 80px;
    }

    .insignia-img {
        height: 22px;
        margin-left: 4px;
        vertical-align: middle;
        flex-shrink: 0;
    }
</style>

<div id="contenido-loader" class="cargando-message">
    <div class="loader-content">
        <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
        <span>Cargando... <div class="loader"></div></span>
    </div>
</div>
<main id="vue-comunidad" class="hidden-contenido">
    <?php include_once $ref_rel . "articulosVue.php"; ?>
    <div class="perfil-titulo" style="z-index: 2;">
        <div class="titulo-comunidad">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="lucide lucide-community menu-icon"
            >
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <h1>Comunidad<span>.</span></h1>
        </div>
        <div class="perfil-separador"></div>
    </div>
    <?php include_once $ref_rel . "menu-lateral.php"; ?>
    <section id="SeguidosComunidad">
        <span v-if="showPopup">
            <?php include_once $ref_rel . "popup-usuario.php"; ?>
        </span>
    <div class="main-comunidad" >
        <!-- SECCION DE SEGUIDOS -->
        <section class="seccion-comunidad">
            <div class="perfil-titulo-comunidad">
                <div class="titulo-y-boton">
                    <h1>Seguidos<span>.</span></h1>
                    <button class="verTodos" @click.prevent="verMasSeguidos">Ver Todos</button>
                </div>
                <div class="perfil-separador-comunidad"></div>
            </div>
            <div class="modal-usuarios" v-if="seguidosModal">
                <div class="modal-usuarios-content">
                    <h2>Todos los seguidos.</h2>
                    <input  
                        v-model="busqueda" 
                        id="read" 
                        type="text" 
                        name="read" 
                        placeholder="Buscar seguido"
                        style="border: 1px solid #9f9f9f;">

                    <button class="close-buttonMCom" @click="seguidosModal = false" title="Cerrar">×</button>

                    <div v-if="filteredSeguidos.length > 0" class="todoslosusuarios">
                        <div v-for="(seguido, indice) in filteredSeguidos" class="usuario-item">
                            <div class="usuario-foto">
                                <img 
                                    :src="seguido.FOTO_PERFIL ? repo + '/public/' + seguido.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                    alt="Imagen del perfil del autor" 
                                    class="imagen-usuario">
                            </div>
                            <div class="usuario-info">
                                <div class="usuario-header">
                                    <a :href="`<?php echo $ref_rel?>perfil?id=${seguido.ID_FOLLOW}`">
                                        <p class="usuario-nombre">{{seguido.NOMBRE}}
                                            <img v-if="Number(seguido.OFICIAL) === 1 || Number(seguido.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                        </p>
                                        
                                    </a>
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="seguido.esSeguido===true" style="background-color:#ea806e;" v-on:click="unfollowUserSeguido(seguido.ID_FOLLOW)" id="semi1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="white" style="margin-top: -3px;">
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll" style="color: white;">Dejar de seguir</p>
                                        </button>
                                        <button class="semi-round2" v-if="seguido.esSeguido===false" style="background-color: #FFF;" v-on:click="followUserSeguido(seguido.ID_FOLLOW)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll">Seguir</p>
                                        </button>
                                    </div>
                                </div>
                                <a :href="`<?php echo $ref_rel?>perfil?id=${seguido.ID_FOLLOW}`">
                                    <p class="usuario-usuario">@{{seguido.USUARIO}}</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="articles-container2" v-if="seguidos_info && seguidos_info.length > 0">
                <div class="resume-article" v-for="(seguido, indice) in seguidos_info" @alerta="alertaPopup">
                    <article class="seguidoscom">
                        
                    <div class="foto_comunidad">
                        <a :href="`<?php echo $ref_rel?>perfil?id=${seguido.ID_FOLLOW}`" style="cursor: pointer;">
                            <img 
                                :src="seguido.FOTO_PERFIL ? repo + '/public/' + seguido.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                alt="Imagen del perfil del autor" 
                                class="imagen_perfil_header2">
                        </a>
                    </div>

                        
                        <div class="seguidoscomtxt">
                            
                                <div class="nomybutton">
                                    <a class="link"  :href="`<?php echo $ref_rel?>perfil?id=${seguido.ID_FOLLOW}`" style="text-decoration: none; color: inherit;">
                                        <p class="font-tinos2" >{{seguido.NOMBRE}}
                                            <img v-if="Number(seguido.OFICIAL) === 1 || Number(seguido.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                        </p>
                                    </a>
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="seguido.esSeguido===true" style="background-color:white ;"   v-on:click="unfollowUserSeguido(seguido.ID_FOLLOW)" id="semi1" >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                            <rect x="4" y="10" width="16" height="4" />
                                        </svg>
                                            <p class="botonfoll" style="color: #ea806e;">Dejar de seguir</p>
                                        </button>
                                                
                                        <button class="semi-round2" v-if="seguido.esSeguido===false"  style="background-color: #FFF;" v-on:click="followUserSeguido(seguido.ID_FOLLOW)"  >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll">Seguir</p>
                                        </button>          
                                    </div>
                                </div>      
                                
                            
                            
                                <a class="seguidoscomtxt2" :href="`<?php echo $ref_rel?>perfil?id=${seguido.ID_FOLLOW}`" style="text-decoration: none; color: inherit;">@{{seguido.USUARIO}}</a>
                                <p class="seguidoscomtxt3">{{seguido.BIOGRAFIA}}</p>
                        </div>
                    
                    </article>
                </div>
            </div>
            <div style="margin-top: 35px;" v-else>
                <p>No sigues a ningun escritor.</p>
            </div>
        </section>
        <!-- SECCION DE SEGUIDORES -->
        <section class="seccion-comunidad">
            <div class="perfil-titulo-comunidad">
                <div class="titulo-y-boton">
                    <h1>Seguidores<span>.</span></h1> 
                    <button class="verTodos" @click.prevent="verMasSeguidores">Ver Todos</button>
                </div>
                <div class="perfil-separador-comunidad"></div>
            </div>
            <div class="modal-usuarios" v-if="seguidoresModal">
                <div class="modal-usuarios-content">
                    <h2>Todos los seguidores</h2>
                    <input  
                        v-model="busqueda" 
                        id="read" 
                        type="text" 
                        name="read" 
                        placeholder="Buscar seguidor"
                        style="border: 1px solid #9f9f9f;">

                    <button class="close-buttonMCom" @click="seguidoresModal = false" title="Cerrar">×</button>

                    <div v-if="filteredSeguidores.length > 0" class="todoslosusuarios">
                        <div v-for="(seguidor, indice) in filteredSeguidores" class="usuario-item">
                            <div class="usuario-foto">
                                <img 
                                    :src="seguidor.FOTO_PERFIL ? repo + '/public/' + seguidor.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                    alt="Imagen del perfil del autor" 
                                    class="imagen-usuario">
                            </div>
                            <div class="usuario-info">
                                <div class="usuario-header">
                                    <a :href="`<?php echo $ref_rel?>perfil?id=${seguidor.ID_FOLLOWER}`">
                                        <p class="usuario-nombre">{{seguidor.NOMBRE}}
                                            <img v-if="Number(seguidor.OFICIAL) === 1 || Number(seguidor.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                        </p>
                                    </a>
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="seguidor.esSeguido===true" style="background-color:#ea806e;" v-on:click="unfollowUserSeguido(seguidor.ID_FOLLOWER)" id="semi1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="white" style="margin-top: -3px;">
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll" style="color: white;">Dejar de seguir</p>
                                        </button>
                                        <button class="semi-round2" v-if="seguidor.esSeguido===false" style="background-color: #FFF;" v-on:click="followUserSeguido(seguidor.ID_FOLLOWER)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll">Seguir</p>
                                        </button>
                                    </div>
                                </div>
                                <a :href="`<?php echo $ref_rel?>perfil?id=${seguidor.ID_FOLLOWER}`">
                                    <p class="usuario-usuario">@{{seguidor.USUARIO}}</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="articles-container2" v-if="seguidores_info && seguidores_info.length > 0">
                <div class="resume-article" v-for="(seguidor, indice) in seguidores_info" @alerta="alertaPopup">
                    <article class="seguidoscom">
                        <div class="">
                            <a :href="`<?php echo $ref_rel?>perfil?id=${seguidor.ID_FOLLOWER}`" style="cursor: pointer;">
                                <img 
                                    :src="seguidor.FOTO_PERFIL ? repo + '/public/' + seguidor.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                    alt="Imagen del perfil del autor" 
                                    class="imagen_perfil_header2">
                            </a>
                        </div>
                        <div class="seguidoscomtxt">
                            
                                <div class="nomybutton">
                                    <a class="link"  :href="`<?php echo $ref_rel?>perfil?id=${seguidor.ID_FOLLOWER}`" style="text-decoration: none; color: inherit;">
                                        <p class="font-tinos2" >{{seguidor.NOMBRE}}
                                            <img v-if="Number(seguidor.OFICIAL) === 1 || Number(seguidor.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                        </p>
                                    </a>
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="seguidor.esSeguido===true" style="background-color: white;"   v-on:click="unfollowUserSeguido(seguidor.ID_FOLLOWER)" id="semi1" >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                            <rect x="4" y="10" width="16" height="4" />
                                        </svg>
                                            <p class="botonfoll" style="color: #ea806e;">Dejar de seguir</p>
                                        </button>
                                                
                                        <button class="semi-round2" v-if="seguidor.esSeguido===false"  style="background-color: #FFF;" v-on:click="followUserSeguido(seguidor.ID_FOLLOWER)"  >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll">Seguir</p>
                                        </button>          
                                    </div>
                                </div>      
                                
                            
                            
                                <a class="seguidoscomtxt2" :href="`<?php echo $ref_rel?>perfil?id=${seguidor.ID_FOLLOWER}`" style="text-decoration: none; color: inherit;">@{{seguidor.USUARIO}}</a>
                                <p class="seguidoscomtxt3">{{seguidor.BIOGRAFIA}}</p>
                        </div>
                    </article>
                </div>
            </div>
            <div style="margin-top: 35px;" v-else>
                <p>No tienes seguidores.</p>
            </div>
        </section>
        <!-- SECCION DE COMUNIDAD -->
        <section class="seccion-comunidad">
            <div class="perfil-titulo-comunidad">
                <div class="titulo-y-boton">
                    <h1>Comunidad<span>.</span></h1> 
                    <button class="verTodos" @click.prevent="getRecomendados">Sugerir más</button>
                </div>
                <div class="perfil-separador-comunidad"></div>
            </div>
            <div class="articles-container2" v-if="recomendados && recomendados.length > 0">
                <div class="resume-article" v-for="(recomendado, indice) in recomendados" @alerta="alertaPopup">
                    <article class="seguidoscom">
                        <div class="">
                            <a :href="`<?php echo $ref_rel?>perfil?id=${recomendado.ID}`" style="cursor: pointer;">
                                <img 
                                    :src="recomendado.FOTO_PERFIL ? repo + '/public/' + recomendado.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                    alt="Imagen del perfil del autor" 
                                    class="imagen_perfil_header2">
                            </a>
                        </div>
                        <div class="seguidoscomtxt">
                            
                                <div class="nomybutton">
                                    <a class="link" :href="`<?php echo $ref_rel?>perfil?id=${recomendado.ID}`" style="text-decoration: none; color: inherit;">
                                        <p class="font-tinos2">{{recomendado.NOMBRE}}
                                            <img v-if="Number(recomendado.OFICIAL) === 1 || Number(recomendado.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                        </p>
                                    </a>
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="recomendado.esSeguido===true" style="background-color: white;"   v-on:click="unfollowUserSeguido(recomendado.ID)" id="semi1" >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                            <rect x="4" y="10" width="16" height="4" />
                                        </svg>
                                            <p class="botonfoll" style="color: #ea806e;">Dejar de seguir</p>
                                        </button>
                                                
                                        <button class="semi-round2" v-if="recomendado.esSeguido===false"  style="background-color: #FFF;" v-on:click="followUserSeguido(recomendado.ID)"  >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll">Seguir</p>
                                        </button>          
                                    </div>
                                </div>      
                                
                            
                            
                                <a class="seguidoscomtxt2" :href="`<?php echo $ref_rel?>perfil?id=${recomendado.ID}`" style="text-decoration: none; color: inherit;">@{{recomendado.USUARIO}}</a>
                                <p class="seguidoscomtxt3">{{recomendado.BIOGRAFIA}}</p>
                        </div>
                    </article>
                </div>
            </div>
            <div style="margin-top: 35px;" v-else>
                <p>No hay escritores recomendados.</p>
            </div>
        </section>

    </div>
    <div class="main-comunidad-mobil" style="display:none;">
        <section id="categories-comunidad" style="z-index: 1;" style="display:none;">
             <ul class="categories-comunidad">
                <li><a :id="-1" 
                 :class="{ 'active-category': categoriaSeleccionada === -1 }" 
                 v-on:click="articulosCategoria(-1)">Seguidos</a></li>
                <li><a :id="-2" 
                 :class="{ 'active-category': categoriaSeleccionada === -2 }" 
                 v-on:click="articulosCategoria(-2)">Seguidores</a></li>
                <li><a :id="-3" 
                 :class="{ 'active-category': categoriaSeleccionada === -3 }" 
                 v-on:click="articulosCategoria(-3)">Comunidad</a></li>
             </ul>
        </section>
            <!-- SECCION MOVIL -->
        <section class="seccion-comunidad-mobil" v-show="categoriaSeleccionada === -1">
        <button class="verTodos" @click.prevent="verMasSeguidos" style="margin-left: 50px ;">Ver Todos</button>
            <div class="modal-usuarios" v-if="seguidosModal">
                <div class="modal-usuarios-content">
                    <h2>Todos los seguidos.</h2>
                    <input  
                        v-model="busqueda" 
                        id="read1" 
                        type="text" 
                        name="read" 
                        placeholder="Buscar seguido"
                        style="border: 1px solid #9f9f9f;">

                    <button class="close-buttonMCom" @click="seguidosModal = false" title="Cerrar">×</button>

                    <div v-if="filteredSeguidos.length > 0" class="todoslosusuarios">
                        <div v-for="(seguido, indice) in filteredSeguidos" class="usuario-item">
                            <div class="usuario-foto">
                                <img 
                                    :src="seguido.FOTO_PERFIL ? repo + '/public/' + seguido.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                    alt="Imagen del perfil del autor" 
                                    class="imagen-usuario">
                            </div>
                            <div class="usuario-info">
                                <div class="usuario-header">
                                    <a :href="`<?php echo $ref_rel?>perfil?id=${seguido.ID_FOLLOW}`">
                                        <p class="usuario-nombre">{{seguido.NOMBRE}}
                                            <img v-if="Number(seguido.OFICIAL) === 1 || Number(seguido.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                        </p>
                                    </a>
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="seguido.esSeguido===true" style="background-color:#ea806e;" v-on:click="unfollowUserSeguido(seguido.ID_FOLLOW)" id="semi1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="white" style="margin-top: -3px;">
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll" style="color: white;">Dejar de seguir</p>
                                        </button>
                                        <button class="semi-round2" v-if="seguido.esSeguido===false" style="background-color: #FFF;" v-on:click="followUserSeguido(seguido.ID_FOLLOW)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll">Seguir</p>
                                        </button>
                                    </div>
                                </div>
                                <a :href="`<?php echo $ref_rel?>perfil?id=${seguido.ID_FOLLOW}`">
                                    <p class="usuario-usuario">@{{seguido.USUARIO}}</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="articles-container-mobil" v-if="seguidos_info && seguidos_info.length > 0">
                <div class="resume-article" v-for="(seguido, indice) in seguidos_info" @alerta="alertaPopup">
                    <article class="seguidoscom">
                        
                        <div class="">
                            <img 
                                :src="seguido.FOTO_PERFIL ? repo + '/public/' + seguido.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                alt="Imagen del perfil del autor" 
                                class="imagen_perfil_header2">
                        </div>
                        
                        <div class="seguidoscomtxt">
                            
                            <div class="nomybutton">
                                <a class="link"  @click.prevent="alertaPopup(seguido.ID_FOLLOW)">
                                    <span class="nombre-insignia">
                                        <p class="font-tinos2 nombre-recortada">{{seguido.NOMBRE}}</p>
                                        <img v-if="Number(seguido.OFICIAL) === 1 || Number(seguido.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                    </span>
                                </a>
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="seguido.esSeguido===true" style="background-color: white;"   v-on:click="unfollowUserSeguido(seguido.ID_FOLLOW)" id="semi1" >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll" style="color: #ea806e;">Dejar de seguir</p>
                                        </button>

                                        <button class="semi-round2" v-if="seguido.esSeguido===false"  style="background-color: white;" v-on:click="followUserSeguido(seguido.ID_FOLLOW)"  >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>    
                                            <p class="botonfoll">Seguir</p>
                                        </button>          
                                    </div>  
                            </div>         
                                <a class="seguidoscomtxt2" @click="popupAlert()">@{{seguido.USUARIO}}</a>
                                <p class="seguidoscomtxt3">{{seguido.BIOGRAFIA}}</p>
                            
                            
                        </div>
                    
                    </article>
                </div>
            </div>
            <div style="margin-top: 35px; padding: 20px; display:flex; justify-content: center; align-items: center;" v-else>
                <p>No sigues a ningun escritor.</p>
            </div>
        </section>

        <!-- SECCION DE SEGUIDORES -->
        <section class="seccion-comunidad-mobil" v-show="categoriaSeleccionada === -2">
            <button class="verTodos" @click.prevent="verMasSeguidores" style="margin-left: 50px;">Ver Todos</button>
            <div class="articles-container-mobil" v-if="seguidores_info && seguidores_info.length > 0">
            <div class="modal-usuarios" v-if="seguidoresModal">
                <div class="modal-usuarios-content">
                    <h2>Todos los seguidores</h2>
                    <input  
                        v-model="busqueda" 
                        id="read1" 
                        type="text" 
                        name="read" 
                        placeholder="Buscar seguidor"
                        style="border: 1px solid #9f9f9f;">

                    <button class="close-buttonMCom" @click="seguidoresModal = false" title="Cerrar">×</button>

                    <div v-if="filteredSeguidores.length > 0" class="todoslosusuarios">
                        <div v-for="(seguidor, indice) in filteredSeguidores" class="usuario-item">
                            <div class="usuario-foto">
                                <img 
                                    :src="seguidor.FOTO_PERFIL ? repo + '/public/' + seguidor.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                    alt="Imagen del perfil del autor" 
                                    class="imagen-usuario">
                            </div>
                            <div class="usuario-info">
                                <div class="usuario-header">
                                    <a :href="`<?php echo $ref_rel?>perfil?id=${seguidor.ID_FOLLOWER}`">
                                        <p class="usuario-nombre">{{seguidor.NOMBRE}}
                                            <img v-if="Number(seguidor.OFICIAL) === 1 || Number(seguidor.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                        </p>
                                    </a>
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="seguidor.esSeguido===true" style="background-color:#ea806e;" v-on:click="unfollowUserSeguido(seguidor.ID_FOLLOWER)" id="semi1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="white" style="margin-top: -3px;">
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll" style="color: white;">Dejar de seguir</p>
                                        </button>
                                        <button class="semi-round2" v-if="seguidor.esSeguido===false" style="background-color: #FFF;" v-on:click="followUserSeguido(seguidor.ID_FOLLOWER)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll">Seguir</p>
                                        </button>
                                    </div>
                                </div>
                                <a :href="`<?php echo $ref_rel?>perfil?id=${seguidor.ID_FOLLOWER}`">
                                    <p class="usuario-usuario">@{{seguidor.USUARIO}}</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                <div class="resume-article" v-for="(seguidor, indice) in seguidores_info" @alerta="alertaPopup">
                    <article class="seguidoscom">
                        <div class="">
                            <img 
                                :src="seguidor.FOTO_PERFIL ? repo + '/public/' + seguidor.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                alt="Imagen del perfil del autor" 
                                class="imagen_perfil_header2">
                        </div>
                        <div class="seguidoscomtxt">
                            <div class="nomybutton">
                                <a class="link"  @click.prevent="alertaPopup(seguidor.ID_FOLLOWER)">
                                    <span class="nombre-insignia">
                                        <p class="font-tinos2 nombre-recortada">{{seguidor.NOMBRE}}</p>
                                        <img v-if="Number(seguidor.OFICIAL) === 1 || Number(seguidor.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                    </span>
                                </a> 
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="seguidor.esSeguido===true" style="background-color: white;"   v-on:click="unfollowUserSeguido(seguidor.ID_FOLLOWER)" id="semi1" >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll" style="color: #ea806e;">Dejar de seguir</p>
                                        </button>

                                        <button class="semi-round2" v-if="seguidor.esSeguido===false"  style="background-color: white;" v-on:click="followUserSeguido(seguidor.ID_FOLLOWER)"  >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>    
                                            <p class="botonfoll">Seguir</p>
                                        </button>          
                                    </div>  
                            </div>         
                                <a class="seguidoscomtxt2" @click="popupAlert()">@{{seguidor.USUARIO}}</a>
                                <p class="seguidoscomtxt3">{{seguidor.BIOGRAFIA}}</p>
                        </div>
                    </article>
                </div>
            </div>
            <div style="margin-top: 35px; padding: 20px; display:flex; justify-content: center; align-items: center;" v-else>
                <p>No tienes seguidores.</p>
            </div>
        </section>

        <!-- SECCION DE COMUNIDAD -->
        <section class="seccion-comunidad-mobil" v-show="categoriaSeleccionada === -3">
            <button class="verTodos" @click.prevent="getRecomendados" style="margin-left: 50px;">Sugerir más</button>
        <div class="articles-container-mobil" v-if="recomendados && recomendados.length > 0">
                <div class="resume-article" v-for="(recomendado, indice) in recomendados" @alerta="alertaPopup">
                    <article class="seguidoscom">
                        <div class="">
                            <img 
                                :src="recomendado.FOTO_PERFIL ? repo + '/public/' + recomendado.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                alt="Imagen del perfil del autor" 
                                class="imagen_perfil_header2">
                        </div>
                        <div class="seguidoscomtxt">
                            <div class="nomybutton">
                                <a class="link"  @click.prevent="alertaPopup(recomendado.ID)">
                                    <span class="nombre-insignia">
                                        <p class="font-tinos2 nombre-recortada">{{recomendado.NOMBRE}}</p>
                                        <img v-if="Number(recomendado.OFICIAL) === 1 || Number(recomendado.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;">
                                    </span>
                                </a> 
                                    <div class="popup-container__buttons2">
                                        <button class="semi-round2" v-if="recomendado.esSeguido===true" style="background-color: white;"   v-on:click="unfollowUserSeguido(recomendado.ID)" id="semi1" >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>
                                            <p class="botonfoll" style="color: #ea806e;">Dejar de seguir</p>
                                        </button>

                                        <button class="semi-round2" v-if="recomendado.esSeguido===false"  style="background-color: white;" v-on:click="followUserSeguido(recomendado.ID)"  >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="#ea806e" style="margin-top: -3px;">
                                                <rect x="10" y="4" width="4" height="16" />
                                                <rect x="4" y="10" width="16" height="4" />
                                            </svg>    
                                            <p class="botonfoll">Seguir</p>
                                        </button>          
                                    </div>  
                            </div>         
                                <a class="seguidoscomtxt2" @click="popupAlert()">@{{recomendado.USUARIO}}</a>
                                <p class="seguidoscomtxt3">{{recomendado.BIOGRAFIA}}</p>
                        </div>
                    </article>
                </div>
            </div>
            <div style="margin-top: 35px; padding: 20px; display:flex; justify-content: center; align-items: center;" v-else>
                <p>No hay escritores recomendados.</p>
            </div>
        </section>
    </div>
    </section>
</main>