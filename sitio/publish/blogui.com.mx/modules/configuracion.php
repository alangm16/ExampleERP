<style>
    .main-articulos {
        padding: 20px;
        position: relative;
    }

    /* Estilos de menu lateral. */
    menu-lateral ul li #configuracionMenu .menu-icon use {
        fill: #f57d76;
    }

    .menu-lateral ul li #configuracionMenu .menu-icon path {
        fill: #f57d76;
    }

    .menu-lateral ul li #configuracionMenu .menu-icon svg {
        fill: #f1928d;
        transform: scale(1.2);
    }

    @keyframes expandAfter {
        from {
            width: 0;
        }

        to {
            width: 55px;
        }
    }

    .menu-lateral ul li #configuracionMenu::after {
        animation: expandAfter 0.4s ease forwards;
    }

    .menu-lateral ul li #configuracionMenu::after {
        width: 55px;
    }


    .round.edit svg {
        fill: #e2988f !important;
        width: 10px !important;
        height: 10px !important;
    }

    .main-articulos img {
        top: 101px;
        width: 350px;
        height: 250px;        
    }
    .imagenConf{
        top: 101px;
        width: 620px;
        height: 250px;
        background-image: url('./assets/images/blogui-claro.svg');
        background-size: cover;
        background-position: center;
    }
    .dark .imagenConf{
        top: 101px;
        width: 600px;
        height: 250px;
        background-image: url('./assets/images/blogui-obscuro.svg');
        background-size: cover;
        background-position: center;
    }

    .trabajando {
        color: black;
        font-family: 'Roboto', sans-serif;
        font-size: 36px;
        font-weight: bold;
        align-self: center;
        text-align: center;
    }

    .dark .trabajando {
        color: white;
        font-family: 'Roboto', sans-serif;
        font-size: 36px;
        font-weight: bold;
        align-self: center;
        text-align: center;
    }


    .main-articulos a {
        color: black;
        text-decoration: none;
        font-weight: bold;
        font-size: 16px;
        padding: 5px 10px;
        border-radius: 4px;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .main-articulos a:hover {
        background-color: #e2988f;
        color: white;
        text-decoration: underline;
        cursor: pointer;
    }

    .dark .main-articulos a {
        color: white;
        text-decoration: none;
        font-weight: bold;
        font-size: 16px;
        padding: 5px 10px;
        border-radius: 4px;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .dark .main-articulos a:hover {
        background-color: #e2988f;
        color: white;
        text-decoration: underline;
        cursor: pointer;
    }

    .modal {
        display: flex;
        justify-content: center;
        align-items: center;
        position: fixed;
        flex-direction: column;
        z-index: 999;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        overflow-y: auto;
        width: 80%;
        background: white;
        border-radius: 8px;
        padding: 20px 10px 20px 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .modal {
        display: flex;
        justify-content: center;
        align-items: center;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 80%;
        max-height: 90vh;
        background: white;
        border-radius: 8px;
        padding: 20px 10px 20px 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 999;
    }

    .modal-content {
        width: 100%;
        max-height: 100%;
        overflow-y: auto;
        text-align: justify;
    }

    .row.botonesModal {
        margin-top: 20px;
        text-align: center;
    }


    .modal h2 {
        color: black;
        font-size: 20px;
        position: relative;
        color: #7a7979;
        width: 100%;
        margin-bottom: 20px;
    }

    .modal h2::after {
        content: '';
        position: absolute;
        display: block;
        width: 100%;
        height: 1px;
        bottom: -10px;
        background-color: #D6D5D5;
    }

    .modal p {
        color: black;
        font-size: 14.38px;
    }
    
    /*ul {
        list-style-type: disc;
        padding-left: 20px;
        margin: 0;
    }

    li {
        color: black;
        font-size: 14.38px;
        ;
        line-height: 1.6;
        margin-bottom: 10px;
        padding-left: 20px;
        list-style-type: disc;
    }*/

    .main-articulos li strong {
        color: #e2988f;
    }

    .main-articulos strong {
        color: #e2988f;
        font-size: 14.38px;
    }
    .dark .texto-menuL{
        color: white;
    }
    .texto-menuL{
        color: black;
    }

    @media only screen and (min-width: 360px) and (max-width: 884px) {
        .main-articulos {
            width: 100%;
            top: 0px;
            margin-left: 0px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 150px;
            margin-bottom: 100px;
            padding: 20px;
        }

        .main-articulos img {
            width: 230px;
            height: 130px;
        }
        .imagenConf{
            top: 101px;
            width: 320px;
            height: 170px;
            background-image: url('./assets/images/blogui-claro.svg');
            background-size: 300px;
            background-position: center;
            background-repeat: no-repeat;
        }
        .dark .imagenConf{
            top: 101px;
            width: 300px;
            height: 170px;
            background-image: url('./assets/images/blogui-obscuro.svg');
            background-size: 300px;
            background-position: center;
            background-repeat: no-repeat;
        }
        .texto-menuL{
            color: white !important;
        }

        titulo-inicio svg {
            width: 22px !important;
            height: 22px !important;
            transform: translateY(15px)!important; 
        }
    }

    .titulo-inicio {
        display: flex;
        align-items: center;
        gap: 6px;
        padding-left: 20px;
        margin-top: 20px;
    }

    .titulo-inicio svg {
        width: 33px;
        height: 33px;
        margin: 0;
        padding: 0;
        display: block;
        transform: translateY(11px);
    }

    .titulo-inicio svg path {
        stroke: #363636;
        fill: #363636;
    }

    .titulo-inicio svg circle {
        stroke: var(--bg-primary);
        fill: #363636;
    }

    .dark .titulo-inicio svg path {
        fill: #f2efe6;
        stroke: #f2efe6;
    }
    .dark .titulo-inicio svg circle {
        stroke: var(--primary-bg);
        fill: #f2efe6;
    }

    .titulo-inicio h1 {
        margin: 0;
        padding: 0;
    }
</style>
<main>
    <div class="todo">
        <div class="perfil-titulo" style="z-index: 2;">
            <div class="titulo-inicio">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-settings">
                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle>
                </svg>
                <h1>Configuración<span>.</span></h1>
            </div>
            <div class="perfil-separador"></div>
        </div>
        <?php include_once $ref_rel . "menu-lateral.php"; ?>

        <section class="main-articulos" id="appConfiguracion">
            <!-- Menú de configuración -->
            <div class="menu-configuracion" v-if="seccionActiva === ''">
                <div class="opciones-menu">
                    <div class="fila">
                        <button @click="irAPerfil" class="opcion-menu">
                            <span class="icono perfil-icon"></span>
                            <span class="texto">Perfil</span>
                        </button>
                        <button @click="seccionActiva = 'idioma'" class="opcion-menu">
                            <span class="icono idioma-icon"></span>
                            <span class="texto">Idioma</span>
                        </button>
                    </div>
                    <div class="fila">
                        <button @click="Politicas" class="opcion-menu">
                            <span class="icono politicas-icon"></span>
                            <span class="texto">Políticas</span>
                        </button>
                        <button @click="irASoporte" class="opcion-menu">
                            <span class="icono contacto-icon"></span>
                            <span class="texto">Contacto</span>
                        </button>
                    </div>
                    <div class="fila">
                        <button @click="Eliminados" class="opcion-menu">
                            <span class="icono eliminados-icon"></span>
                            <span class="texto">Eliminados</span>
                        </button>
                        <button @click="irABloqueados" class="opcion-menu">
                            <span class="icono bloqueados-icon"></span>
                            <span class="texto">Bloqueados</span>
                        </button>
                    </div>
                    <div class="fila">
                        <button @click="seccionActiva = 'preferencias'" class="opcion-menu">
                            <span class="icono preferencias-icon"></span>
                            <span class="texto">Preferencias</span>
                        </button>
                        <button @click="seccionActiva = 'actividad'" class="opcion-menu">
                            <span class="icono actividad-icon"></span>
                            <span class="texto">Actividad</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Secciones específicas -->
            <!-- Perfil 
            <div v-if="seccionActiva === 'perfil'" class="seccion-vista">
                <div class="header-seccion">
                    <button @click="volverMenu" class="btn-volver">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back icono-volver">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg> 
                    </button>
                    <h2>Mi Perfil</h2>
                </div>
                <div class="contenido-seccion">
                    <div class="imagenConf"></div>
                    <p class="trabajando">Estamos trabajando en la sección de Perfil, espéralo próximamente</p>
                </div>
            </div>-->

            <!-- Idioma -->
            <div v-if="seccionActiva === 'idioma'" class="seccion-vista">
                <div class="header-seccion">
                    <button @click="volverMenu" class="btn-volver">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back icono-volver">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg> 
                    </button>
                    <h2>Selección de Idioma</h2>
                </div>
                <div class="contenido-seccion">
                    <div class="imagenConf"></div>
                    <p class="trabajando">Estamos trabajando en la sección de Idioma, espéralo próximamente</p>
                </div>
            </div>

            <!-- Políticas 
            <div v-if="seccionActiva === 'politicas'" class="seccion-vista">
                <div class="header-seccion">
                    <button @click="volverMenu" class="btn-volver">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back icono-volver">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg> 
                    </button>
                    <h2>Políticas y Términos</h2>
                </div>
                <div class="contenido-seccion">
                    <div class="imagenConf"></div>
                    <p class="trabajando">Revisa nuestros términos y condiciones.</p>
                    <a @click.prevent="abrirModal" title="Ver políticas y privacidad" class="link-terminos">
                        Términos y Condiciones
                    </a>
                </div>
            </div>-->

            <!-- Contacto 
            <div v-if="seccionActiva === 'contacto'" class="seccion-vista">
                <div class="header-seccion">
                    <button @click="volverMenu" class="btn-volver">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back icono-volver">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg> 
                    </button>
                    <h2>Información de Contacto</h2>
                </div>
                <div class="contenido-seccion">
                    <div class="imagenConf"></div>
                    <p class="trabajando">Estamos trabajando en la sección de Contacto, espéralo próximamente</p>
                </div>
            </div>-->
            <!-- Eliminados -->
            <div v-if="seccionActiva === 'eliminados'" class="seccion-vista">
                <div class="header-seccion">
                    <button @click="volverMenu" class="btn-volver">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back icono-volver">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg> 
                    </button>
                    <h2>Elementos Eliminados</h2>
                </div>
                <div class="contenido-seccion">
                    <div class="imagenConf"></div>
                    <p class="trabajando">Estamos trabajando en la sección de Elementos Eliminados, espéralo próximamente</p>
                </div>
            </div>

            <!-- Bloqueados -->
            <div v-if="seccionActiva === 'bloqueados'" class="seccion-vista">
                <div class="header-seccion">
                    <button @click="volverMenu" class="btn-volver">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back icono-volver">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg> 
                    </button>
                    <h2>Usuarios Bloqueados</h2>
                </div>
                <div class="contenido-seccion">
                    <div class="imagenConf"></div>
                    <p class="trabajando">Estamos trabajando en la sección de Usuarios Bloqueados, espéralo próximamente</p>
                </div>
            </div>

            <!-- Preferencias -->
            <div v-if="seccionActiva === 'preferencias'" class="seccion-vista">
                <div class="header-seccion">
                    <button @click="volverMenu" class="btn-volver">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back icono-volver">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg> 
                    </button>
                    <h2>Mis Preferencias</h2>
                </div>
                <div class="contenido-seccion">
                    <div class="imagenConf"></div>
                    <p class="trabajando">Estamos trabajando en la sección de Preferencias, espéralo próximamente</p>
                </div>
            </div>

            <!-- Actividad -->
            <div v-if="seccionActiva === 'actividad'" class="seccion-vista">
                <div class="header-seccion">
                    <button @click="volverMenu" class="btn-volver">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back icono-volver">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg> 
                    </button>
                    <h2>Mi Actividad</h2>
                </div>
                <div class="contenido-seccion">
                    <div class="imagenConf"></div>
                    <p class="trabajando">Estamos trabajando en la sección de Actividad, espéralo próximamente</p>
                </div>
            </div>

        </section> 
    </div>
</main>