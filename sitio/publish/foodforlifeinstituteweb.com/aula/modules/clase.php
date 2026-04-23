<!--Inicio de la parte de la logica de inicio de la sesion con el curso -->
<?php
require "../../../functions/apiserver.php";
require "validar_sesion.php";

$token = "8878cbce19174eec416685e1fbb147cb";
//var_dump($_SESSION);
$email = $_SESSION["usuario"]->EMAIL;
if (isset($email)) {
    $mensaje_error = "";
    $_SESSION["token"] = $token;
    $opts = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: " . $_SESSION["token"] . " \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver . '/public/webinars/usuario_by_email/?email=' . $email, false, $context);
    $usuario = json_decode($response);
    $data = file_get_contents($global_apiserver . '/public/cursos/clases_all/?id_curso=' . $_REQUEST["permalink"] . '&id_usuario=' . $usuario->data->ID, false, $context);
    $clases = json_decode($data);
    //var_dump($clases);
    $clase = file_get_contents($global_apiserver . '/public/cursos/clase_by_id/?id_clase=' . $_REQUEST["permalink"], false, $context);
    $video_clase = json_decode($clase);
    //var_dump($video_clase);
    // var_dump($video_clase);
    //var_dump($curso->data -> DESCRIPCION);

    if ($usuario != null) {
        if ($usuario->response == "success") {
            $nombre = $usuario->data->NOMBRE;
            $id = $usuario->data->ID;
            //$email=$usuario->data->EMAIL;
        } else {
            $mensaje_error = $usuario->message;
            //  var_dump($mensaje_error);
        }
    } else {
        $mensaje_error = "Acceso incorrecto, error no controlado";
    }
}
?>
<!--Fin de la parte de la logica de inicio de la sesion con el curso -->


<script>
    (function(){
    const MAX = 320;

    document.addEventListener('click', function(e){
        const trigger = e.target.closest('.menu-desplegable__trigger');
        if(!trigger) return;

        const nav = trigger.closest('.menu-desplegable');
        if(!nav) return;

        const ctrlId = trigger.getAttribute('aria-controls');
        const panel = ctrlId ? nav.querySelector('#' + CSS.escape(ctrlId)) : nav.querySelector('.menu-desplegable__panel');
        if(!panel) return;

        const isOpen = nav.classList.contains('is-open');
        if(isOpen){
        cerrar(nav, trigger, panel);
        }else{
        abrir(nav, trigger, panel);
        }
    });

    document.addEventListener('keydown', function(e){
        const trigger = e.target.closest('.menu-desplegable__trigger');
        if(!trigger) return;
        if(e.key === 'Enter' || e.key === ' '){
        e.preventDefault();
        trigger.click();
        }
    });

    window.addEventListener('resize', function(){
        document.querySelectorAll('.menu-desplegable.is-open').forEach(function(nav){
        const trigger = nav.querySelector('.menu-desplegable__trigger');
        const ctrlId  = trigger && trigger.getAttribute('aria-controls');
        const panel   = ctrlId ? nav.querySelector('#' + CSS.escape(ctrlId)) : nav.querySelector('.menu-desplegable__panel');
        const scroll  = panel && panel.querySelector('.menu-desplegable__scroll');
        if(panel && scroll){
            const contenido = Math.min(scroll.scrollHeight, MAX);
            panel.style.height = contenido + 'px';
        }
        });
    });

    function abrir(nav, trigger, panel){
        const scroll = panel.querySelector('.menu-desplegable__scroll') || panel;

        panel.hidden = false;
        panel.style.height = '0px';
        panel.offsetHeight;
        const contenido = Math.min(scroll.scrollHeight, MAX);
        nav.classList.add('is-open');
        panel.style.height = contenido + 'px';

        trigger && trigger.setAttribute('aria-expanded','true');
    }

    function cerrar(nav, trigger, panel){
        const current = panel.getBoundingClientRect().height;
        panel.style.height = current + 'px';
        panel.offsetHeight;
        nav.classList.remove('is-open');
        panel.style.height = '0px';

        trigger && trigger.setAttribute('aria-expanded','false');

        panel.addEventListener('transitionend', function onEnd(ev){
        if(ev.propertyName !== 'height') return;
        panel.hidden = true;
        panel.removeEventListener('transitionend', onEnd);
        }, { once:true });
    }
    })();
</script>



<!--Inicio de la incrustacion de variables-->
<script type="text/javascript">
    <?php
    echo "var global_apiserver = '" . $global_apiserver . "'; ";
    echo "var global_public_repo = '" . $global_public_repo . "'; ";
    echo "var id_usuario = '" . $id . "'; ";
    echo "var email = '" . $email . "'; ";
    echo "var permalink = '" . $_REQUEST["permalink"] . "'; ";
    echo "var modulo = '" . $video_clase->ID_MODULO . "'; ";
    echo "var instrucciones = " . json_encode($video_clase->INSTRUCCIONES ?? '') . "; ";
    ?>
</script>


<script>
  (function () {
    var toggle = document.getElementById('mobileMenuToggle');
    var panel  = document.getElementById('mobileMenuPanel');
    if (!toggle || !panel) return;

    toggle.addEventListener('click', function () {
      var isHidden = (panel.style.display === 'none' || !panel.style.display);
      panel.style.display = isHidden ? 'block' : 'none';
    });
  })();
</script>
<script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
<link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
<!--Fin de la incrustacion de variables-->

<!--Inicio del diseño de la pagina-->
<div id="seccion-clase-ffl" class="section-content-top">
    <div id="vue-content" v-cloak>
        <div class="curso-wrapper">

                <!--Inicio del diseño de la division de pantallas-->
                <div class="vistapc">
                    <div class="espacio"></div>
                    <!-- TITULO PRINCIPAL -->
                    <div class="btn-back-clase" style="display: flex; gap: 0.5rem; align-items: center;">
                        <button @click="go_back()" class="btn-back-icon" title="Regresar">
                            <i class="icon-circle-arrow-left" style="font-size: 42px !important;"></i>
                        </button>
                        <button @click="go_home()" class="btn-back-icon" title="Ir al inicio" style="display: flex; align-items: center; gap: 0.3rem; width: auto !important; height: 45px !important; padding: 8px 14px; border-radius: 25px; border: 4px solid #748274;">
                            <i class="fas fa-home" style="color: #748274; font-size: 18px;"></i>
                            <span style="color: #748274; font-size: 13px; font-weight: 500;">Inicio</span>
                        </button>
                    </div>
                    <div class="col-12 col-lg-7 col-xl-8">
                        <p class="titulo-curso gfs-didot-regular vista-clase-color-letras-regular" v-cloak> {{nombre}} </p>
                        <p class="titulo-clase montserrat-general"> <?php echo $video_clase->NOMBRE ?> </p>
                        <div class="espacio"></div>
                    </div>
                    <div class="row gx-3 gx-lg-4 align-items-start">
                        <!--Inicio del diseño del contenido del curso-->
                        <div class="col-12 col-lg-8 col-xl-9 pe-lg-4">
                            <!--Apartado de codigo para los botones-->
                            <?php
                                /* Inizializador*/
                                $anterior  = null;
                                $siguiente = null;

                                $modActualNum     = null;
                                $modActualNombre  = null;
                                $claseActualNum   = null;
                                $claseActualNombre= null; 

                                foreach ($clases as $key => $modulo) {
                                    foreach ($modulo->MODULO->CLASES as $k => $clase) {
                                        if ($clase->ID == ($_REQUEST['permalink'] ?? null)) {

                                        /* datos del modulo y clase actuales */
                                        $modActualNum      = $key + 1;
                                        $modActualNombre   = $modulo->MODULO->NOMBRE;
                                        $claseActualNum    = $k + 1;
                                        $claseActualNombre = $clase->NOMBRE;

                                        /* ——— Siguiente ——— */
                                        if (isset($modulo->MODULO->CLASES[$k + 1])) {
                                            $siguiente = $modulo->MODULO->CLASES[$k + 1]->ID;
                                        } elseif (isset($clases[$key + 1]->MODULO->CLASES[0])) {
                                            $siguiente = $clases[$key + 1]->MODULO->CLASES[0]->ID;
                                        }

                                        /* ——— Anterior ——— */
                                        if (isset($modulo->MODULO->CLASES[$k - 1])) {
                                            $anterior = $modulo->MODULO->CLASES[$k - 1]->ID;
                                        } elseif ($key > 0) {
                                            $prevClases = $clases[$key - 1]->MODULO->CLASES;
                                            $anterior   = end($prevClases)->ID;
                                        }

                                        break 2;
                                        }
                                    }
                                }

                                /* --------- Fallbacks si algo falló --------- */
                                if ($modActualNum === null) {
                                    $modActualNum    = 'X';
                                    $modActualNombre = 'módulo X';
                                    $claseActualNum  = 'X';
                                    $claseActualNombre = 'clase X';
                                }
                                /* Texto final “bonito” que vas a imprimir */
                                $textoModulo = "Módulo $modActualNum";
                                $textoClase  = "Clase $claseActualNum";
                            ?>
                            <div class="video-con">
                                <?php if (!is_null($video_clase->LINK) && $video_clase->LINK !== ""): ?>
                                    <!-- Video -->
                                    <video class="mx-auto"
                                        controls
                                        controlsList="nodownload"
                                        playsinline
                                        disablePictureInPicture
                                        disableRemotePlayback
                                        preload="metadata"
                                        oncontextmenu="return false"
                                        draggable="false"
                                        style="-webkit-user-select:none;user-select:none;">
                                        <source src="<?= htmlspecialchars($global_public_repo . '/' . $video_clase->LINK, ENT_QUOTES) ?>" type="video/mp4">
                                        Tu navegador no soporta el video.
                                    </video>
                                <?php else: ?>
                                    <!-- Fallback cuando no hay video -->
                                    <div class="mensaje-error-video">
                                        No hay video disponible para esta clase
                                    </div>
                                <?php endif; ?>

                                <?php if ($video_clase->TIPO == "VIMEO"): ?>
                                    <iframe style="display:none;"
                                            src="https://player.vimeo.com/video/<?= htmlspecialchars($video_clase->ID_VIDEO, ENT_QUOTES) ?>"
                                            width="100%"
                                            height="100%"
                                            frameborder="0"
                                            allow="autoplay; fullscreen; picture-in-picture"
                                            allowfullscreen></iframe>
                                <?php else: ?>
                                    <iframe style="display:none;"
                                            src="https://www.youtube-nocookie.com/embed/<?= htmlspecialchars($video_clase->ID_VIDEO, ENT_QUOTES) ?>"
                                            frameborder="0"
                                            allow="autoplay; fullscreen; picture-in-picture"
                                            allowfullscreen></iframe>
                                <?php endif; ?>
                            </div>
                            <!--Inicio de la parte de los botones para navegar el curso-->
                            <div class="contenedor-botones-siguiente-anterior">
                                <div class="contenedor-botones-sig-ant">
                                    <?php if ($anterior): ?>
                                        <a href="./<?= $anterior ?>" class="btn-nav anterior">
                                            <i class="icon-chevron-left"></i>
                                            <span>Clase anterior</span>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($siguiente): ?>
                                        <a href="./<?= $siguiente ?>" class="btn-nav siguiente">
                                            <span>Siguiente clase</span>
                                            <i class="icon-chevron-right"></i>
                                        </a>
                                    <?php endif; ?>

                                </div>
                            </div>
                            <!--Fin de la parte de los botones para navegar el curso-->
                            <div class="espacio"></div>
                            <!--Inicio de las instrucciones-->
                            <div class="contenedor-general">
                                <div>
                                    <div>
                                        <div>
                                            <p class="titulo-container gfs-didot-regular">Instrucciones</p>
                                        </div>
                                    </div>
                                </div>
                                <p class="montserrat-general" v-if="instrucciones">{{ instrucciones }}</p>
                                <p class="documento-vacio" v-else>No hay instrucciones disponibles</p>
                            </div>
                            <!--Fin de las instrucciones-->
                            <div class="espacio"></div>
                            <!--Inicio de la parte de los documentos-->
                            <div class="contenedor-general">
                                <p class="titulo-container gfs-didot-regular" style="display:flex; align-items:center; gap:0.5rem;"><i class="icon-file-text documento-icono"></i> Documentos</p>
                                <div class="documentos mb-5">
                                    <div class="documento-item" v-for="documento in documentos">
                                        <div class="documento-info">
                                            <div class="documento-icono">
                                                <i class="icon-file-text"></i>
                                            </div>
                                            <div class="documento-texto">
                                                <p class="montserrat-general vista-clase-color-letras-regular">{{ documento.NOMBRE }}</p>
                                                <p class="montserrat-general ">{{ documento.DESCRIPCION }}</p> 
                                            </div>
                                        </div>
                                            <div class="documento-botones">
                                                <a :href="repo + '/' + documento.ARCHIVO" target="_blank" class="btn-ver">
                                                    <i class="icon-external-link"></i> Ver
                                                </a>
                                                <a :href="repo + '/' + documento.ARCHIVO" download class="btn-descargar">
                                                    <i class="icon-download"></i> Descargar
                                                </a>
                                            </div>
                                    </div>
                                    <div v-if="documentos.length === 0" class="documento-vacio">
                                        No hay documentos disponibles
                                    </div>
                                </div>
                            </div>
                            <!--Fin de la parte de los documentos-->
                            <div class="espacio"></div>
                            <!-- Adjuntar documentos el css estaba bien feo-->

                            <!----- Inicio de la parte de las tareas ----->
                            <div class="contenedor-general">
                                <!-- Descrip -->
                                <p class="titulo-container gfs-didot-regular">Descripción de la tarea</p>
                                <p class="parrafo-descripcion montserrat-general"><?php echo $video_clase->TAREA ?></p>
                                <div class="tarea-actual mb-4">

                                    <!-- Estas lineas se supone que seran el apaartado de la informacion de las tareas de manera mas especifica
                                    <h3 class="fw-semibold mb-1">
                                    Tarea actual: <span class="fw-normal">Acca deberia ir el titulo de la tarea actual</span>
                                    </h3>
                                    <p class="m-0">Aqui su descripcion</p>
                                    -->

                                    <!-- Evidencia -->
                                    <p class="titulo-container">Adjuntar evidencia</p>
                                      <div class="evidencia">
                                        <div class="input-div-documentos">
                                        <div class="upload-display">
                                            <i class="color-letras icon-upload" style="font-size:32px;"></i>
                                            <span class="texto-subir">Sube tu evidencia aquí</span>
                                        </div>

                                        <input class="cat-input" type="file" accept=".ppt,.pptx,.doc,.docx,.pdf,image/*" name="myfile" id="myfile" hidden @change="cargarDocumentoEvidencia($event)">
                                        <label for="myfile" class="btn-select-archivo">Seleccionar archivo</label>

                                        <span id="imageName" class="clase-nombre-archivo">
                                            {{ evidencia_nombre || 'No se ha seleccionado ningún archivo' }}
                                        </span>
                                        </div>

                                        <button class="btn-entregar mt-3" @click="guardar_evidencia" :disabled="isUploading || isSaving">
                                        {{ evidencia_subida ? 'Volver a entregar' : 'Entregar tarea' }}
                                        </button>

                                        <div v-if="evidencia_subida" class="alerta alerta-exito mt-3 d-flex align-items-center" v-cloak>
                                        <i class="fa fa-check-circle me-2 fs-5"></i>
                                        <span>Tu evidencia ha sido enviada correctamente.</span>
                                        </div>
                                        <div v-else class="alerta alerta-aviso mt-3 d-flex align-items-center" v-cloak>
                                        <i class="fa fa-exclamation-circle me-2 fs-5"></i>
                                        <span>Aún no has enviado ninguna evidencia. Por favor, súbela para completar la tarea.</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Entregadas -->
                                <p class="titulo-container mt-4">Estado de tareas entregadas</p>
                                <ul v-if="tareas_subidas.length" class="lista-tareas-entregadas" v-cloak>
                                    <li v-for="(tarea, index) in tareas_subidas" :key="index" class="tarea-item">
                                        <!-- Encabezado: check + texto fijo + módulo -->
                                        <div class="tarea-header check-icono">
                                            <i class="icon-circle-check-big"></i>
                                            <span class="etiqueta-estatica">Ejercicios&nbsp;</span>
                                            <span class="etiqueta-modulo">
                                                <?= htmlspecialchars($textoModulo . ' · ' . $textoClase, ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </div>

                                        <div class="tarea-body">
                                            <div class="archivo-info">
                                                <i :class="icono_tarea(tarea.ARCHIVO)"></i>
                                                <a :href="ruta_tarea(tarea.ARCHIVO)" target="_blank" class="nombre-archivo":title="tarea.ARCHIVO"> 
                                                    {{ tarea.NOMBRE_ARCHIVO || tarea.ARCHIVO.split('/').pop() }}
                                                </a>
                                            </div>
                                            <a :href="ruta_tarea(tarea.ARCHIVO)" :download="tarea.NOMBRE_ARCHIVO || tarea.ARCHIVO.split('/').pop()" class="btn-descarga" :title="'Descargar ' + (tarea.NOMBRE_ARCHIVO || tarea.ARCHIVO.split('/').pop())">
                                                <i class="icon-download" style="font-weight: bold;"></i>
                                            </a>
                                        </div>

                                        <!-- Badge entregada -->
                                        <span class="badge-entregada">Entregada</span>
                                    </li>
                                </ul>

                                <div v-else
                                    class="alerta alerta-info mt-2 d-flex align-items-center">
                                <i class="fa fa-info-circle me-2 fs-5"></i>
                                <span>No hay tareas entregadas hasta el momento.</span>
                                </div>

                            </div>
                            <!----- Fin de la parte de las tareas ----->
                            <div class="espacio"></div>
                        </div>
                        <!--Fin del diseño del contenido del curso-->

                        <!--Inicio de el apartado de menu de los contenidos-->
                        <div class="col-12 col-lg-4 col-xl-3 col-xxl-3 ms-lg-auto ps-lg-3 ps-xl-4">
                            <nav  class="menu-container">
                                <ul >
                                    <li>
                                        <p class="gfs-didot-regular vista-clase-color-letras-regular" style="font-weight:700;">Contenido general</p>
                                    </li>
                                        <?php foreach ($clases as $key => $value): ?>
                                            <li class="back_menu">
                                                <a href="#">
                                                    <i class="fas fa-angle-down icon-back"></i>
                                                    <span class="vista-clase-color-letras-regular font-bold">
                                                        <?= htmlspecialchars($value->MODULO->NOMBRE, ENT_QUOTES, 'UTF-8'); ?>
                                                    </span>
                                                </a>
                                                <ul class="lista-clases">
                                                    <?php foreach ($value->MODULO->CLASES as $k => $v): ?>
                                                        <?php $activa = ($v->ID == $_REQUEST["permalink"]); ?>
                                                            <li>
                                                                <a href="<?= $activa ? '#' : './'.$v->ID; ?>" class="<?= $activa ? 'is-active' : ''; ?>" <?= $activa ? 'aria-current="page"' : ''; ?>>
                                                                <!-- Ícono: visto o no visto -->
                                                                <i class="<?= ($v->VISTO || $activa) ? 'fas fa-check text-success icono-con-tab' : 'far fa-dot-circle icono-con-tab'; ?>"></i>
                                                                <span class="montserrat-general"><?= 'Clase ' . ($k+1) . ' - ' . $v->NOMBRE; ?></span>
                                                                </a>
                                                            </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </li>
                                        <?php endforeach; ?>
                                </ul>
                            </nav>
                        </div>

                    </div>
                </div>
        </div>

        
        <!--Esto es el apartado para los moviles-->
        <div id="vue-content2" class="vistamv" v-cloak>
            <div class="row" style="margin:0; display:flex; justify-content:center; align-items:flex-start; flex-wrap:wrap; max-width:500px;">

                <!-- Titulos -->
                <div class="btn-back-clase" style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                    <button @click="go_back()" class="btn-back-icon" title="Regresar">
                        <i class="icon-circle-arrow-left" style="font-size: 42px !important;"></i>
                    </button>
                    <button @click="go_home()" class="btn-back-icon" title="Ir al inicio" style="display: flex; align-items: center; gap: 0.3rem; width: auto !important; height: 45px !important; padding: 8px 14px; border-radius: 25px; border: 4px solid #748274;">
                        <i class="fas fa-home" style="color: #748274; font-size: 18px;"></i>
                        <span style="color: #748274; font-size: 13px; font-weight: 500;">Inicio</span>
                    </button>
                </div>
                <div class="col-12">
                    <p class="titulo-curso gfs-didot-regular vista-clase-color-letras-regular" v-cloak>{{ nombre }}</p>
                    <p class="titulo-clase montserrat-general"><?php echo $video_clase->NOMBRE ?></p>
                    <div class="espacio"></div>
                </div>

                <!-- Video (reusa .video-con) -->
                <div class="col-12">
                    <div class="video-con">
                        <?php if (!is_null($video_clase->LINK) && $video_clase->LINK !== ""): ?>
                            <!-- Video -->
                            <video class="mx-auto"
                            controls
                            controlsList="nodownload"
                            playsinline
                            webkit-playsinline
                            disablePictureInPicture
                            disableRemotePlayback
                            preload="metadata"
                            oncontextmenu="return false"
                            draggable="false"
                            style="-webkit-user-select:none;user-select:none;">
                            <source src="<?= htmlspecialchars($global_public_repo . '/' . $video_clase->LINK, ENT_QUOTES) ?>" type="video/mp4">
                            Tu navegador no soporta el video.
                            </video>

                        <?php elseif ($video_clase->TIPO == "VIMEO" && !empty($video_clase->ID_VIDEO)): ?>
                            <!-- Vimeo -->
                            <iframe
                            src="https://player.vimeo.com/video/<?= htmlspecialchars($video_clase->ID_VIDEO, ENT_QUOTES) ?>"
                            width="100%" height="100%" frameborder="0"
                            allow="autoplay; fullscreen; picture-in-picture"
                            allowfullscreen>
                            </iframe>

                        <?php elseif (!empty($video_clase->ID_VIDEO)): ?>
                            <!-- YouTube -->
                            <iframe
                            src="https://www.youtube-nocookie.com/embed/<?= htmlspecialchars($video_clase->ID_VIDEO, ENT_QUOTES) ?>"
                            width="100%" height="100%" frameborder="0"
                            allow="autoplay; fullscreen; picture-in-picture"
                            allowfullscreen>
                            </iframe>

                        <?php else: ?>
                            <!-- Fallback cuando no hay fuente disponible -->
                            <div class="mensaje-error-video">
                            No hay video disponible para esta clase
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Botones Anterior / Siguiente (reusa .contenedor-botones-* y .btn-nav) -->
                <div class="col-12">
                    <div class="contenedor-botones-siguiente-anterior">
                        <div class="contenedor-botones-sig-ant">
                        <?php if (!empty($anterior)): ?>
                            <a href="./<?= $anterior ?>" class="btn-nav anterior">
                            <i class="icon-chevron-left"></i>
                            <span>Clase anterior</span>
                            </a>
                        <?php else: ?>
                            <span style="visibility:hidden" class="btn-nav anterior"><i class="icon-chevron-left"></i><span>—</span></span>
                        <?php endif; ?>

                        <?php if (!empty($siguiente)): ?>
                            <a href="./<?= $siguiente ?>" class="btn-nav siguiente">
                            <span>Siguiente clase</span>
                            <i class="icon-chevron-right"></i>
                            </a>
                        <?php else: ?>
                            <span style="visibility:hidden" class="btn-nav siguiente"><span>—</span><i class="icon-chevron-right"></i></span>
                        <?php endif; ?>
                        </div>
                    </div>
                <div class="espacio"></div>


               <!-- Menú de contenido del curso -->
                <nav class="menu-container menu-desplegable" id="menuContenido">
                <!-- Disparador -->
                    <div role="button" tabindex="0" class="menu-desplegable__trigger" aria-controls="panelContenidoGeneral">
                        <span class="menu-desplegable__label gfs-didot-regular">Contenido general</span>
                        <i class="fas fa-chevron-down menu-desplegable__chevron" aria-hidden="true"></i>
                    </div>

                    <!-- Panel animado (altura) -->
                    <div class="menu-desplegable__panel" id="panelContenidoGeneral" hidden>
                        <!-- Contenido scrollable con límite de alto -->
                            <div class="menu-desplegable__clip">
                                <div class="menu-desplegable__scroll">
                                <ul class="menu-desplegable__lista">
                                    <?php foreach ($clases as $key => $value): ?>
                                    <li class="back_menu">
                                        <a href="#" class="menu-desplegable__modulo">
                                        <i class="fas fa-angle-down icon-back" aria-hidden="true"></i>
                                        <span class="vista-clase-color-letras-regular font-bold">
                                            <?= htmlspecialchars($value->MODULO->NOMBRE, ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                        </a>

                                        <ul class="lista-clases modulo-container">
                                        <?php foreach ($value->MODULO->CLASES as $k => $v): ?>
                                            <?php $activa = ($v->ID == $_REQUEST["permalink"]); ?>
                                            <li>
                                            <a
                                                href="<?= $activa ? '#' : './'.$v->ID; ?>"
                                                class="<?= $activa ? 'is-active' : ''; ?>"
                                                <?= $activa ? 'aria-current="page"' : ''; ?>
                                            >
                                                <i class="<?= ($v->VISTO || $activa) ? 'fas fa-check text-success icono-con-tab' : 'far fa-dot-circle icono-con-tab'; ?>"></i>
                                                <span class="montserrat-general"><?= 'Clase ' . ($k+1) . ' - ' . $v->NOMBRE; ?></span>
                                            </a>
                                            </li>
                                        <?php endforeach; ?>
                                        </ul>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                                </div>
                            </div>
                    </div>
                </nav>

                <div class="espacio"></div>
                </div>

                <!-- Instrucciones  -->
                <div class="col-12">
                    <div class="contenedor-general">
                        <div>
                        <div>
                            <p class="titulo-container gfs-didot-regular">Instrucciones</p>
                        </div>
                        </div>
                            <p class="montserrat-general" v-if="instrucciones">{{ instrucciones }}</p>
                            <p class="documento-vacio" v-else>No hay instrucciones disponibles</p>
                    </div>
                    <div class="espacio"></div>
                </div>

                <!-- Tabs Mobile -->
                <div class="col-12">
                    <div class="tabsmv" style="display:flex; gap:.5rem; justify-content:center;"> 
                        <button onclick="showTab('documentos')" class="mobile-boton active" id="tabDocumentos">Documentos</button>
                        <button onclick="showTab('tareas')" class="mobile-boton" id="tabTareas">Tareas</button>
                    </div>
                </div>

                <div class="espacio"></div>

                <!-- Documentos-->
                <div class="col-12 tab-contentmv" id="documentos" style="display:block;">
                    <div class="contenedor-general">
                        <p class="titulo-container gfs-didot-regular" style="display:flex; align-items:center; gap:0.5rem;"><i class="icon-file-text"></i> Documentos</p>

                        <div class="documentos mb-5">
                            <div class="documento-item" v-for="documento in documentos" :key="documento.ID">
                                <div class="documento-info">
                                <div class="documento-icono"><i class="icon-file-text"></i></div>
                                <div class="documento-texto">
                                    <p class="montserrat-general vista-clase-color-letras-regular">{{ documento.NOMBRE }}</p>
                                    <p class="montserrat-general">{{ documento.DESCRIPCION }}</p>
                                </div>
                                </div>
                                <div class="documento-botones">
                                    <a :href="repo + '/' + documento.ARCHIVO" target="_blank" class="btn-ver">
                                        <i class="icon-external-link"></i> Ver
                                    </a>
                                    <a :href="repo + '/' + documento.ARCHIVO" download class="btn-descargar">
                                        <i class="icon-download"></i> Descargar
                                    </a>
                                </div>
                            </div>

                            <div v-if="documentos.length === 0" class="documento-vacio">
                                No hay documentos disponibles
                            </div>
                        </div>
                    </div>
                    <div class="espacio"></div>
                </div>

                <!-- Tareas  -->
                <div class="col-12 tab-contentmv" id="tareas" style="display:none;">
                    <div class="contenedor-general">
                        <p class="titulo-container gfs-didot-regular">Descripción de la tarea</p>
                        <p class="parrafo-descripcion montserrat-general"><?php echo $video_clase->TAREA ?></p>

                        <div class="tarea-actual mb-4">
                        <p class="titulo-container">Adjuntar evidencia</p>

                        <div class="evidencia">
                            <!-- Dropzone + botón (reusa .input-div-documentos y .btn-select-archivo) -->
                            <div class="input-div-documentos">
                                <div class="upload-display">
                                    <i class="color-letras icon-upload" style="font-size:32px;"></i>
                                    <span class="texto-subir">Sube tu evidencia aquí</span>
                                </div>
                                <input class="cat-input" type="file" accept=".ppt,.pptx,.doc,.docx,.pdf,image/*" name="myfile" id="myfile" hidden @change="cargarDocumentoEvidencia($event)">
                                <label for="myfile" class="btn-select-archivo">Seleccionar archivo</label>
                                <span id="imageName" class="clase-nombre-archivo">{{ evidencia_nombre || 'No se ha seleccionado ningún archivo' }}</span>
                            </div>

                            <button class="btn-entregar mt-3" @click="guardar_evidencia()">
                            {{ evidencia_subida ? 'Volver a entregar' : 'Entregar tarea' }}
                            </button>

                            <!-- Mensajes (reusa .alerta-*) -->
                            <div v-if="evidencia_subida" class="alerta alerta-exito mt-3 d-flex align-items-center" v-cloak>
                                <i class="fa fa-check-circle me-2 fs-5"></i>
                                <span>Tu evidencia ha sido enviada correctamente.</span>
                            </div>
                            <div v-else class="alerta alerta-aviso mt-3 d-flex align-items-center" v-cloak>
                                <i class="fa fa-exclamation-circle me-2 fs-5"></i>
                                <span>Aún no has enviado ninguna evidencia. Por favor, súbela para completar la tarea.</span>
                            </div>
                        </div>
                    </div>

                        <p class="titulo-container mt-4">Estado de tareas entregadas</p>
                        <ul v-if="tareas_subidas.length" class="lista-tareas-entregadas" v-cloak>
                        <li v-for="(tarea, index) in tareas_subidas" :key="index" class="tarea-item">
                            <div class="tarea-header check-icono">
                            <i class="icon-circle-check-big"></i>
                            <span class="etiqueta-estatica">Ejercicios&nbsp;</span>
                            <span class="etiqueta-modulo">
                                <?= htmlspecialchars($textoModulo . ' · ' . $textoClase, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                            </div>

                            <div class="tarea-body">
                            <div class="archivo-info">
                                <i :class="icono_tarea(tarea.ARCHIVO)"></i>
                                <a :href="ruta_tarea(tarea.ARCHIVO)" target="_blank" class="nombre-archivo" :title="tarea.ARCHIVO">
                                {{ tarea.NOMBRE_ARCHIVO || tarea.ARCHIVO.split('/').pop() }}
                                </a>
                            </div>
                            <a :href="ruta_tarea(tarea.ARCHIVO)" :download="tarea.NOMBRE_ARCHIVO || tarea.ARCHIVO.split('/').pop()" class="btn-descarga" :title="'Descargar ' + (tarea.NOMBRE_ARCHIVO || tarea.ARCHIVO.split('/').pop())">
                                <i class="icon-download" style="font-weight:bold;"></i>
                            </a>
                            </div>

                            <span class="badge-entregada">Entregada</span>
                        </li>
                        </ul>

                        <div v-else class="alerta alerta-info mt-2 d-flex align-items-center">
                        <i class="fa fa-info-circle me-2 fs-5"></i>
                        <span>No hay tareas entregadas hasta el momento.</span>
                        </div>
                    </div>
                    <div class="espacio"></div>
                </div>

            </div>
        </div>


    </div>
</div>