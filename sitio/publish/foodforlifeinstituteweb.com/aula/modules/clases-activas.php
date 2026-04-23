<?php
require "../../../functions/apiserver.php";
require "validar_sesion.php";

$token = "8878cbce19174eec416685e1fbb147cb";
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vue/2.6.14/vue.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.0.19/sweetalert2.min.js"></script>

<script>
    if (typeof axios !== 'undefined') {
        axios.defaults.headers.common['token'] = window.global_token;
        axios.defaults.headers.common['global_reposerver'] = window.global_reposerver;
        axios.defaults.headers.common['sesion'] = window.GLOBAL_SESION;
        console.log('Headers de axios configurados');
    }
    $(document).ready(function() {
        try {
            var sessionData = <?php echo json_encode($_SESSION); ?>;
            window.sessionData = sessionData;

            if (!window.sessionData || !window.sessionData.usuario) {
            }

        } catch (error) {
            console.error(' Error cargando sessionData:', error);
        }
    });
</script>

<div id="vue-clasesactivas" v-cloak>
    <div class="espacio"></div>
    <div class="espacio-grande espacio-mobile"></div>
    <div class="espacio-grande espacio-mobile"></div>
    <div class="wrapper-contenido">
        <div class="col-12 col-md-5 col-lg-4 mb-3 mb-md-0">
            <div class="titulo-container">
                <div class="btn-back-clase">
                    <button @click="go_back()" class="btn-back-icon" title="Regresar">
                        <i class="icon-circle-arrow-left"></i>
                    </button>
                </div>
                <div>
                    <span class="pill mb-2">{{ categoria_curso || 'Taller' }}</span>
                    <h1 class="titulo-curso gfs-didot-regular mb-2">{{ titulo_curso }}</h1>
                    <span class="libro-titulo">
                        <i class="icon-book-open icono-book" aria-hidden="true"></i>
                        <span class="titulo-clase">{{ titulo_clase }}</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="espacio"></div>
        <div class="row-full gx-4">
            <div class="col-12 col-md-5 col-lg-4 mb-3 mb-md-0">
                <div class="contenedor-general">
                    <h5 class="titulo-clase-activa gfs-didot-regular">Contenido de la clase</h5>

                    <!-- Barra de pestañas -->
                    <nav class="nav nav-pills flex-column flex-sm-row tabs-bar mb-4">
                        <a class="nav-link flex-sm-fill text-sm-center"
                           :class="{active: activeTab==='grabacion'}"
                           @click="activeTab='grabacion'; grabacionSeleccionado=''; vaciarInput()">
                            <i class="icon-video"></i> Grabaciones
                        </a>
                        <a class="nav-link flex-sm-fill text-sm-center"
                           :class="{active: activeTab==='documentos'}"
                           @click="activeTab='documentos'; documentoSeleccionado=''; vaciarInput()">
                            <i class="icon-file-text"></i> Documentos
                        </a>
                        <a class="nav-link flex-sm-fill text-sm-center"
                           :class="{active: activeTab==='tareas'}"
                           @click="activeTab='tareas'; tareaSeleccionado=''; vaciarInput()">
                            <i class="icon-clipboard-list"></i> Tareas
                        </a>
                        <a class="nav-link flex-sm-fill text-sm-center"
                           :class="{active: activeTab==='quizzes'}"
                           @click="activeTab='quizzes'; quizSeleccionado=''; vaciarInput()">
                            <i class="icon-circle-question-mark"></i> Quizzes
                        </a>
                    </nav>

                    <!-- Estado de carga -->
                    <div v-if="cargandoDatos" class="text-center">
                        <p>Cargando datos...</p>
                    </div>

                    <div v-if="errorCarga" class="text-center">
                        <p style="color: red;"> Error al cargar datos</p>
                        <button @click="location.reload()" class="btn btn-primary">Recargar</button>
                    </div>

                    <!-- Contenido GRABACIONES -->
                    <div v-show="activeTab === 'grabacion' && !cargandoDatos" class="doc-slider-wrapperr-container">
                        <template v-if="videos.length">
                            <div class="grabacion-sliderr">
                                <div v-for="(video, index) in videos" :key="index" class="grabacion-slider-item">
                                    <label class="grabacion-eleccion">
                                        <input type="radio" name="video-selector" class="grabacion-sr-only"
                                               @change="visualizar_grabaciones(index, video)" />
                                        <div class="grabacion-card">
                                            <span class="grabacion-icono me-2">
                                                <i class="icon-play"></i>
                                            </span>
                                            <div class="grabacion-contenido flex-grow-1">
                                                <p class="grabacion-titulo">{{ video.TITULO }}</p>
                                                <small class="grabacion-info text-muted">
                                                    {{ video.DURACION }} · {{ video.FECHA }}
                                                </small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </template>
                        <p v-else class="text-center text-muted">
                            ¡No hay grabaciones para esta clase!
                        </p>
                    </div>

                    <!-- Contenido DOCUMENTOS -->
                    <div v-show="activeTab === 'documentos' && !cargandoDatos" class="doc-slider-wrapperr-container">
                        <template v-if="documentos.length">
                            <div class="doc-slider-wrapperr">
                                <div v-for="(doc, index) in documentos" :key="index" class="doc-slider-item">
                                    <label class="item-documento-seleccionador d-block">
                                        <input type="radio" name="doc-selector" class="doc-sr-only"
                                               @change="visualizar_documento(index, doc.DOCUMENTO_ADJUNTO)" />
                                        <div class="doc-card d-flex align-items-start">
                                            <i class="icon-file-text doc-icono"></i>
                                            <div class="doc-contenido ms-2">
                                                <p class="doc-titulo mb-0">{{ doc.TITULO }}</p>
                                                <small class="doc-descripcion d-block">{{ doc.DESCRIPCION }}</small>
                                                <small class="doc-info text-muted">
                                                    {{ doc.PAGINAS }} páginas · {{ doc.PESO }}
                                                </small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </template>
                        <p v-else class="text-center text-muted">¡No hay documentos adjuntos para esta clase!</p>
                    </div>

                    <!-- Contenido TAREAS -->
                    <div v-show="activeTab === 'tareas' && !cargandoDatos" class="doc-slider-wrapperr-container">
                        <template v-if="tareas.length">
                            <div class="tarea-slider-wrapperr">
                                <div v-for="(tarea,index) in tareas" :key="index" class="tarea-slider-item">
                                    <div :class="['tarea-card-menu', tarea.ENTREGADA ? 'entregada' : 'no-entregada']" 
                                         @click="visualizar_tarea(index, tarea)">
                                        <span class="tarea-icono-menu">
                                            <i class="icon-circle-check-big" v-if="tarea.ENTREGADA"></i>
                                            <i class="icon-circle" v-else></i>
                                        </span>
                                        <div class="tarea-info-menu">
                                            <p class="tarea-titulo-menu">{{ tarea.TITULO }}</p>
                                            <p class="tarea-descripcion-menu">{{ tarea.DESCRIPCION }}</p>
                                            <p class="tarea-fecha-menu">Vence: {{ tarea.FECHA_ENTREGA }}, {{ tarea.HORA_ENTREGA }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <p v-else class="text-center text-muted">¡No hay tareas para esta clase!</p>
                    </div>

                    <!-- Contenido QUIZZES -->
                    <div v-show="activeTab === 'quizzes' && !cargandoDatos" class="doc-slider-wrapperr-container">
                        <template v-if="quizzes.length">
                            <div class="quiz-slider-wrapperr">
                                <div v-for="(quiz,index) in quizzes" :key="index" class="quiz-slider-item">
                                    <div :class="['quiz-card-menu', get_quiz_card_class(quiz)]" 
                                        @click="visualizar_quiz(index, quiz)">

                                        <div class="quiz-icono-contenedor" :class="get_quiz_icono_contenedor_class(quiz)">
                                            <i :class="get_quiz_status_icon(quiz)"></i>
                                        </div>

                                        <div class="quiz-info-contenedor">
                                            <p class="quiz-titulo-menu">{{ quiz.NOMBRE_QUIZ }}</p>
                                            <p class="quiz-descripcion-menu">{{ quiz.DESCRIPCION || 'Sin descripción' }}</p>

                                            <div class="quiz-info-inferior">
                                                <!-- Para completado: mostrar porcentaje -->
                                                <div v-if="quiz.ENTREGADO && quiz.CALIFICACION !== null" class="quiz-porcentaje-contenedor">
                                                    <span class="quiz-porcentaje-text">
                                                        Completado: {{ calcularPorcentaje(quiz.CALIFICACION, totalPreguntasQuiz) }}%
                                                    </span>
                                                </div>

                                                <div v-if="!quiz.ENTREGADO && quiz.FECHA_FIN_FORMATEADA" class="quiz-fecha-contenedor">
                                                    <span class="quiz-fecha-text">
                                                        Vence: {{ quiz.FECHA_FIN_FORMATEADA }}
                                                    </span>
                                                </div>

                                                <div class="quiz-estatus-badge" :class="get_quiz_status_class(quiz)">
                                                    {{ get_quiz_status_text(quiz) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <p v-else class="text-center text-muted">¡No hay quizzes para esta clase!</p>
                    </div>
                </div>
            </div>
            <!-- Contenido principal -->
            <div class="col-12 col-md-7 col-lg-8">
                <div class="contenedor-general-contenido">

                    <!-- DOCUMENTOS -->
                    <div v-show="activeTab === 'documentos'">
                        <div class="align-self-middle text-center">
                            <p class="video-contenido-clase">
                                <i class="icon-monitor video-contenido-clase__icono" aria-hidden="true"></i>
                                <span class="gfs-didot-regular">Visualizador de documentos</span>
                            </p>
                        </div>
                        <div class="espacio-chico"></div>

                        <div v-if="documentoSeleccionado || documentoSeleccionadoOffice">
                            <!-- Mostrar documento seleccionado -->
                            <div class="cargadoc-card">
                                <div class="cargadoc-card__fila-superior">
                                    <span class="cargadoc-card__icon-wrapper">
                                        <i class="icon-file-text cargadoc-card__icon" aria-hidden="true"></i>
                                    </span>
                                    <div class="cargadoc-card__body">
                                        <p class="cargadoc-card__title gfs-didot-regular">
                                            {{ documentoSeleccionadoTitulo }}
                                        </p>
                                        <small class="cargadoc-card__meta montserrat-general">
                                            {{ documentoSeleccionadoPaginas }} páginas · {{ documentoSeleccionadoPeso }}
                                        </small>
                                    </div>
                                    <a :href="documentoSeleccionadoUrl" class="btn-descargar" download>
                                        <i class="icon-download" aria-hidden="true"></i>
                                        <span class="btn-descargar__label">Descargar</span>
                                    </a>
                                </div>
                                <p v-if="documentoSeleccionadoDescripcion" class="cargadoc-card__descripcion">
                                    {{ documentoSeleccionadoDescripcion }}
                                </p>
                            </div>

                            <iframe :src="documentoSeleccionado || documentoSeleccionadoOffice"
                                    class="cargadoc-contenido-vista"
                                    style="width:100%; height:600px; border:1px solid #ddd;"
                                    frameborder="0"></iframe>
                        </div>
                        <div v-else>
                            <p class="claseactiva-warning">
                                <i class="icon-info" aria-hidden="true"></i>
                                Selecciona un documento para previsualizar.
                            </p>
                        </div>
                    </div>

                    <!-- TAREAS -->
                    <div v-show="activeTab === 'tareas'">
                        <div class="align-self-middle text-center">
                            <p class="video-contenido-clase">
                                <i class="icon-monitor video-contenido-clase__icono" aria-hidden="true"></i>
                                <span class="video-contenido-clase__texto gfs-didot-regular">Detalles de la tarea</span>
                            </p>
                        </div>
                        <div class="espacio-chico"></div>

                        <template v-if="tareaSeleccionada && Object.keys(tareaSeleccionada).length">
                            <div class="contenedor-tarea">
                                <div class="contenedor-tarea__header">
                                    <div class="contenedor-tarea__header-izq">
                                        <span class="contenedor-tarea__icono">
                                            <i class="icon-file-text" aria-hidden="true"></i>
                                        </span>
                                        <p class="contenedor-tarea__titulo gfs-didot-regular mb-0">
                                            {{ tareaSeleccionada.TITULO }}
                                        </p>
                                    </div>
                                    <span class="contenedor-tarea__estado"
                                          :class="tareaSeleccionada.ENTREGADA ? 'entregada' : 'vencida'">
                                        <i :class="tareaSeleccionada.ENTREGADA ? 'icon-circle-check-big' : 'icon-clock-3'"></i>
                                        {{ tareaSeleccionada.ENTREGADA ? 'Entregada' : 'Pendiente' }}
                                    </span>
                                </div>

                                <div class="contenedor-tarea__contenido">
                                    <p class= "subititulo-entregatarea-ca">Fecha de vencimiento:</p>
                                    <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                        {{ tareaSeleccionada.FECHA_ENTREGA }} · {{ tareaSeleccionada.HORA_ENTREGA }}
                                    </div>

                                    <p class= "subititulo-entregatarea-ca">Instrucciones:</p>
                                    <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                        {{ tareaSeleccionada.DESCRIPCION }}
                                    </div>

                                   <div class="align-self-start mb-3" v-if="tareaSeleccionada.DOCUMENTO_ADJUNTO">
                                        <p class="subititulo-entregatarea-ca">Material de Referencia</p>
                                        <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                            <div class="doc-ref-container">
                                                <a @click="abrir_documento(tareaSeleccionada.DOCUMENTO_ADJUNTO)">
                                                {{ tareaSeleccionada.NOMBRE_DOCUMENTO }}
                                                <i class="icon-external-link"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Archivo de la tarea -->
                                    <div v-if="!tareaSeleccionada.ENTREGADA" class="claseactiva-upload-tarea-contenedor">

                                    <p class="subititulo-entregatarea-ca">Subir archivo</p>

                                    <div class="claseactiva-upload-tarea-zona">
                                        <!-- input oculto -->
                                        <input id="inputTareaPDF" type="file" ref="fileInput" class="claseactiva-upload-tarea-input" @change="cargarDocumento" accept="application/pdf,.pdf" />

                                        <!-- mensaje + botón seleccionar -->
                                        <div class="claseactiva-upload-tarea-icono">
                                        <i class="icon-upload" aria-hidden="true"></i>
                                        </div>
                                        <div class="claseactiva-upload-tarea-texto" style="margin-top:.25rem;">
                                        Arrastra tu archivo aquí o haz clic para seleccionar
                                        </div>
                                        <label for="inputTareaPDF" class="claseactiva-upload-tarea-boton" style="margin-top:.75rem;">
                                        Seleccionar archivo
                                        </label>

                                        <!-- nombre del archivo -->
                                        <span v-if="nombre_documento_pdf" class="claseactiva-upload-tarea-nombre" style="display:block; margin-top:.75rem;" @click="mostrarPreview = true">
                                        {{ nombre_documento_pdf }}
                                        </span>
                                        <div v-if="mostrarPreview" style="margin-top:1rem;">
                                          <iframe
                                            :src="pdfPreviewUrl"
                                            width="100%"
                                            height="500"
                                            style="border:1px solid #ddd; border-radius:8px;"
                                          ></iframe>
                                        </div>
                                    </div>

                                    <button @click="entregar_tarea(tareaSeleccionada)" class="claseactiva-upload-tarea-cta">
                                        <i class="icon-circle-check-big" aria-hidden="true"></i>
                                        <span>Entregar tarea</span>
                                    </button>
                                    </div>
                                    <div v-else>
                                        <p class= "subititulo-entregatarea-ca">Mi trabajo:</p>
                                        <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                            <span v-if="tareaSeleccionada.DOCUMENTO_TAREA">
                                                {{ tareaSeleccionada.NOMBRE_DOCUMENTO_TAREA }}
                                            </span>
                                            <span v-else>No hay trabajo entregado.</span>
                                        </div>

                                        <p class= "subititulo-entregatarea-ca">Calificación:</p>
                                        <div style="background: #f8f9fa; padding: 10px; border-radius: 5px;">
                                            {{ tareaSeleccionada.CALIFICACION_ASIGNADA || 'Pendiente de calificar' }}
                                        </div>
                                        <div class="tarea-acciones-entregada">
                                            <button @click="remplazar_archivo_tarea(tareaSeleccionada)" class="btn-tarea-accion btn-remplazar">
                                                <i class="icon-refresh-cw"></i>
                                                <span>Remplazar archivo</span>
                                            </button>
                                            <button @click="ver_archivo_tarea(tareaSeleccionada)" class="btn-tarea-accion btn-ver">
                                                <i class="icon-eye"></i>
                                                <span>Ver archivo</span>
                                            </button>
                                            <button @click="eliminar_entrega_tarea"class="btn-tarea-accion btn-eliminar">
                                                <i class="icon-trash-2"></i>
                                                <span>Eliminar archivo</span>
                                            </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <div v-else class="text-center">
                           <p class="claseactiva-warning">
                                <i class="icon-info" aria-hidden="true"></i>
                                Selecciona un tarea para previsualizar.
                            </p>
                        </div>
                    </div>

                    <!-- GRABACIONES -->
                    <div v-show="activeTab === 'grabacion'">
                        <div class="align-self-middle text-center">
                            <p class="video-contenido-clase">
                                <i class="icon-monitor video-contenido-clase__icono" aria-hidden="true"></i>
                                <span class="video-contenido-clase__texto gfs-didot-regular">Reproductor de video</span>
                            </p>
                        </div>
                        <div class="espacio-chico"></div>

                        <div v-if="videoSeleccionadoUrl">
                            <div class="sesion-card">
                                <div class="sesion-card__fila-superior">
                                    <span class="sesion-card__icon-wrapper">
                                        <i class="icon-video sesion-card__icon"></i>
                                    </span>
                                    <div class="sesion-card__body">
                                        <p class="sesion-card__title gfs-didot-regular">{{ videoSeleccionadoTitulo }}</p>
                                        <small class="sesion-card__meta montserrat-general">
                                            video · {{ videoSeleccionadoDuracion }} · {{ videoSeleccionadoFecha }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="espacio"></div>
                            <div class="contenedor-video-grabaciones">
                                <iframe :src="videoSeleccionadoUrl" width="100%" height="450"
                                        allowfullscreen style="border: none;"></iframe>
                            </div>
                        </div>
                        <div v-else class="text-center">
                            <p class="claseactiva-warning">
                                <i class="icon-info" aria-hidden="true"></i>
                                Selecciona un grabación para previsualizar.
                            </p>
                        </div>
                    </div>

                    <!-- QUIZZES -->
                    <div v-show="activeTab === 'quizzes'">
                        <div class="align-self-middle text-center">
                            <p class="video-contenido-clase">
                                <i class="icon-circle-question-mark video-contenido-clase__icono" aria-hidden="true"></i>
                                <span class="video-contenido-clase__texto gfs-didot-regular">Detalles del quiz</span>
                            </p>
                        </div>
                        <div class="espacio-chico"></div>

                        <template v-if="quizSeleccionadoInfo && Object.keys(quizSeleccionadoInfo).length">
                            <div class="contenedor-tarea">
                            <div class="contenedor-tarea__header">
                                <div class="contenedor-tarea__header-izq">
                                    <span class="contenedor-tarea__icono" :class="get_quiz_icono_contenedor_class(quizSeleccionadoInfo)">
                                        <i :class="get_quiz_status_icon(quizSeleccionadoInfo)"></i>
                                    </span>
                                    <p class="contenedor-tarea__titulo gfs-didot-regular mb-0">
                                        {{ quizSeleccionadoInfo.NOMBRE_QUIZ }}
                                    </p>
                                </div>
                                <span class="contenedor-quiz-estado"
                                    :class="get_quiz_status_class(quizSeleccionadoInfo)">
                                    <i :class="get_quiz_status_icon(quizSeleccionadoInfo)"></i>
                                    {{ get_quiz_status_text(quizSeleccionadoInfo) }}
                                </span>
                            </div>

                                <div class="contenedor-tarea__contenido">
                                    <!-- Estado PENDIENTE -->
                                    <div v-if="!quizSeleccionadoInfo.ENTREGADO && !quizEnProgreso && !quizSeleccionadoInfo.VENCIDO">
                                        <p class="subititulo-entregatarea-ca" v-if="quizSeleccionadoInfo.DESCRIPCION">Descripción:</p>
                                        <div v-if="quizSeleccionadoInfo.DESCRIPCION" style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                            {{ quizSeleccionadoInfo.DESCRIPCION }}
                                        </div>

                                        <p class="subititulo-entregatarea-ca" v-if="quizSeleccionadoInfo.FECHA_FIN_FORMATEADA">Fecha límite:</p>
                                        <div v-if="quizSeleccionadoInfo.FECHA_FIN_FORMATEADA" style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                            {{ quizSeleccionadoInfo.FECHA_FIN_FORMATEADA }}
                                        </div>

                                        <div class="quiz-info-box">
                                            <div class="quiz-questions-count">{{ totalPreguntasQuiz }}</div>
                                            <div class="quiz-questions-label">Total de preguntas</div>
                                        </div>

                                        <div class="text-center mt-3">
                                            <button @click="iniciar_quiz()" class="btn-iniciar-quiz">
                                                <i class="icon-play"></i>
                                                Iniciar quiz
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Estado ATRASADA -->
                                    <div v-if="!quizSeleccionadoInfo.ENTREGADO && !quizEnProgreso && quizSeleccionadoInfo.VENCIDO">
                                        <p class="subititulo-entregatarea-ca" v-if="quizSeleccionadoInfo.DESCRIPCION">Descripción:</p>
                                        <div v-if="quizSeleccionadoInfo.DESCRIPCION" style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                            {{ quizSeleccionadoInfo.DESCRIPCION }}
                                        </div>

                                        <p class="subititulo-entregatarea-ca" v-if="quizSeleccionadoInfo.FECHA_FIN_FORMATEADA">Fecha límite:</p>
                                        <div v-if="quizSeleccionadoInfo.FECHA_FIN_FORMATEADA" style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                            {{ quizSeleccionadoInfo.FECHA_FIN_FORMATEADA }}
                                        </div>

                                        <div class="quiz-info-box">
                                            <div class="quiz-questions-count">{{ totalPreguntasQuiz }}</div>
                                            <div class="quiz-questions-label">Total de preguntas</div>
                                        </div>

                                        <div class="text-center mt-3">
                                            <button @click="iniciar_quiz()" class="btn-iniciar-quiz">
                                                <i class="icon-play"></i>
                                                Iniciar quiz
                                            </button>
                                        </div>

                                        <!-- Mensaje de retraso -->
                                        <div class="quiz-late-warning">
                                            <i class="icon-circle-alert"></i>
                                            Este quiz se contestará con retraso. La fecha límite ya ha pasado.
                                        </div>
                                    </div>

                                    <!-- Estado EN PROGRESO -->
                                    <div v-if="!quizSeleccionadoInfo.ENTREGADO && quizEnProgreso">
                                        <!-- Barra de progreso -->
                                        <div class="quiz-progress-section">
                                            <div class="quiz-progress-header">
                                                <span class="quiz-progress-text">Progreso: {{ progreso_quiz.completadas }} de {{ progreso_quiz.total }} preguntas respondidas</span>
                                                <span class="quiz-progress-percentage">{{ Math.round((progreso_quiz.completadas / progreso_quiz.total) * 100) }}%</span>
                                            </div>
                                            <div class="quiz-progress-bar">
                                                <div class="quiz-progress-fill" :style="{ width: (progreso_quiz.completadas / progreso_quiz.total) * 100 + '%' }"></div>
                                            </div>
                                        </div>

                                        <!-- Pregunta actual -->
                                        <div v-if="preguntaActual" class="quiz-question-section">
                                            <div class="quiz-question-header">
                                                <h5 class="quiz-question-title">
                                                    Pregunta {{ preguntaActualIndex + 1 }} de {{ preguntasQuiz.length }}
                                                </h5>
                                            </div>

                                            <div class="quiz-question-content">
                                                <p class="quiz-question-text">{{ preguntaActual.PREGUNTA }}</p>

                                                <!-- Preguntas de opción múltiple -->
                                                <div v-if="preguntaActual.TIPO === 'opcion_multiple'" class="quiz-answers-container">
                                                    <div v-for="respuesta in preguntaActual.RESPUESTAS" :key="respuesta.ID"
                                                        class="quiz-answer-option"
                                                        :class="{ 'selected': respuestasQuiz[preguntaActual.ID] && respuestasQuiz[preguntaActual.ID].id_respuesta === respuesta.ID }"
                                                        @click="seleccionar_respuesta(preguntaActual.ID, respuesta.ID, respuesta.RESPUESTA)">
                                                        <div class="quiz-answer-content">
                                                            <input type="radio"
                                                                :name="'pregunta_' + preguntaActual.ID"
                                                                :value="respuesta.ID"
                                                                :checked="respuestasQuiz[preguntaActual.ID] && respuestasQuiz[preguntaActual.ID].id_respuesta === respuesta.ID">
                                                            <span class="quiz-answer-text">{{ respuesta.RESPUESTA }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Preguntas abiertas -->
                                                <div v-else class="quiz-open-answer-container">
                                                    <textarea 
                                                        :name="'pregunta_abierta_' + preguntaActual.ID"
                                                        class="form-control quiz-open-input"
                                                        :placeholder="'Escribe tu respuesta aquí...'"
                                                        :value="respuestasQuiz[preguntaActual.ID] ? respuestasQuiz[preguntaActual.ID].respuesta : ''"
                                                        @input="actualizar_respuesta_abierta(preguntaActual.ID, $event.target.value)"
                                                        maxlength="500"
                                                        rows="4">
                                                    </textarea>
                                                    <small class="form-text quest-open-max">
                                                        Caracteres: {{ respuestasQuiz[preguntaActual.ID] ? respuestasQuiz[preguntaActual.ID].respuesta.length : 0 }}/500
                                                    </small>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Botones de navegación -->
                                        <div class="quiz-navigation">
                                            <button @click="pregunta_anterior()" 
                                                    class="btn btn-quiz-nav-anterior"
                                                    :disabled="preguntaActualIndex === 0">
                                                <i class="icon-chevron-left"></i>
                                                Anterior
                                            </button>
                                            
                                            <button @click="cancelar_quiz()" class="btn btn-quiz-nav-cancelar">
                                                Cancelar
                                            </button>
                                            
                                            <button v-if="preguntaActualIndex < preguntasQuiz.length - 1"
                                                    @click="pregunta_siguiente()" 
                                                    class="btn btn-quiz-nav-siguiente">
                                                Siguiente
                                                <i class="icon-chevron-right"></i>
                                            </button>
                                            
                                            <button v-else
                                                    @click="enviar_quiz()" 
                                                    class="btn btn-quiz-nav-enviar"
                                                    :disabled="!puedeEnviarQuiz()">
                                                <i class="icon-circle-check-big"></i>
                                                Enviar quiz
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Estado COMPLETADO - Normal -->
                                    <div v-if="quizSeleccionadoInfo.ENTREGADO && !revisandoRespuestas">
                                        <p class="subititulo-entregatarea-ca" v-if="quizSeleccionadoInfo.DESCRIPCION">Descripción:</p>
                                        <div v-if="quizSeleccionadoInfo.DESCRIPCION" style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                            {{ quizSeleccionadoInfo.DESCRIPCION }}
                                        </div>

                                        <p class="subititulo-entregatarea-ca">Fecha de entrega:</p>
                                        <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                            {{ quizSeleccionadoInfo.FECHA_ENTREGA_FORMATEADA || 'No disponible' }}
                                        </div>

                                        <div v-show="quizCompletado" class="quiz-congratulations my-4">
                                            <h4 class="title-success-quiz mb-2">¡Felicitaciones!</h4>
                                            <p class="msg-success-quiz mb-0">Has completado el quiz</p>
                                        </div>

                                        <div v-if="quizSeleccionadoInfo.CALIFICACION !== null" class="quiz-calification-card">
                                            <div class="quiz-calification-content">
                                                <div class="quiz-calification-left">
                                                    <span class="quiz-calification-label">Respuestas correctas</span>
                                                    <span class="quiz-calification-score">{{ obtenerCorrectas(quizSeleccionadoInfo.CALIFICACION) }}/{{ totalPreguntasQuiz }}</span>
                                                </div>
                                                <div class="quiz-calification-right">
                                                    <span class="quiz-calification-label">Calificación</span>
                                                    <span class="quiz-calification-percentage">{{ calcularPorcentaje(quizSeleccionadoInfo.CALIFICACION, totalPreguntasQuiz) }}%</span>
                                                </div>
                                            </div>
                                        </div>

                                        <p class="subititulo-entregatarea-ca" v-if="quizSeleccionadoInfo.COMENTARIOS">Comentarios del instructor:</p>
                                        <div v-if="quizSeleccionadoInfo.COMENTARIOS" style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                                            {{ quizSeleccionadoInfo.COMENTARIOS }}
                                        </div>

                                        <div class="text-center mt-3">
                                            <button @click="ver_mis_respuestas()" class="btn-ver-resultados-quiz">
                                                <i class="icon-square-arrow-out-up-right"></i>
                                                Ver resultados
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Estado COMPLETADO - Revisando respuestas -->
                                    <div v-if="quizSeleccionadoInfo.ENTREGADO && revisandoRespuestas">
                                        <!-- Navegación y puntuación -->
                                        <div class="quiz-review-navigation-header">
                                            <div class="quiz-review-nav-left">
                                                <h6 class="quiz-review-nav-title">Navegar preguntas:</h6>
                                                <div class="quiz-review-nav-buttons">
                                                <button v-for="(pregunta, index) in preguntasQuiz" 
                                                        :key="index"
                                                        @click="preguntaActualIndex = index"
                                                        class="quiz-nav-button"
                                                        :class="{ 
                                                            'active': preguntaActualIndex === index,
                                                            'incorrect': !esRespuestaCorrecta(pregunta.ID)
                                                        }">
                                                    {{ index + 1 }}
                                                </button>
                                                </div>
                                            </div>
                                            <div class="quiz-review-score-right">
                                                <div class="quiz-review-total-score">{{ quizSeleccionadoInfo.CALIFICACION }}/{{ totalPreguntasQuiz }}</div>
                                                <div class="quiz-review-total-label">Correctas</div>
                                            </div>
                                        </div>

                                        <!-- Pregunta actual en revisión -->
                                        <div v-if="preguntaActual" class="quiz-review-section quiz-question-section">
                                            <div class="quiz-question-header">
                                                <div class="quiz-question-title-left">
                                                    <h5 class="quiz-question-title">
                                                        Pregunta {{ preguntaActualIndex + 1 }} de {{ preguntasQuiz.length }}
                                                    </h5>
                                                </div>
                                                <div class="quiz-question-status">
                                                    <span class="quiz-status-badge" :class="esRespuestaCorrecta(preguntaActual.ID) ? 'correct-status' : 'incorrect-status'">
                                                        <i :class="esRespuestaCorrecta(preguntaActual.ID) ? 'icon-check' : 'icon-x'"></i>
                                                        {{ esRespuestaCorrecta(preguntaActual.ID) ? 'Respuesta correcta' : 'Respuesta incorrecta' }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="quiz-question-content">
                                                <p class="quiz-question-text">{{ preguntaActual.PREGUNTA }}</p>

                                                <!-- Preguntas de opción múltiple en revisión -->
                                                <div v-if="preguntaActual.TIPO === 'opcion_multiple'" class="quiz-review-answers-container">
                                                    <div>
                                                        <label class="quiz-review-label">Tu respuesta:</label>
                                                        <div class="quiz-review-answer-option" :class="getUserAnswerClass(preguntaActual.ID)">
                                                            <span class="quiz-review-answer-text">{{ obtenerRespuestaUsuario(preguntaActual.ID) || 'Sin respuesta' }}</span>
                                                        </div>
                                                    </div>

                                                    <!-- Si es incorrecta, mostrar todas las respuestas correctas -->
                                                    <div v-if="!esRespuestaCorrecta(preguntaActual.ID)" class="quiz-review-correct-answers">
                                                        <label class="quiz-review-label">Respuesta correcta:</label>
                                                        <div v-for="respuesta in obtenerRespuestasCorrectas(preguntaActual.ID)" :key="respuesta.ID" 
                                                            class="quiz-review-answer-option correct-answer mb-2">
                                                            <span class="quiz-review-answer-text">{{ respuesta.RESPUESTA }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Preguntas abiertas en revisión -->
                                                <div v-else class="quiz-review-open-container">
                                                    <div>
                                                        <label class="quiz-review-label">Tu respuesta:</label>
                                                        <div class="quiz-review-user-answer" :class="esRespuestaCorrecta(preguntaActual.ID) ? 'correct-answer' : 'incorrect-answer'">
                                                            <span class="quiz-review-user-text">{{ obtenerRespuestaUsuario(preguntaActual.ID) || 'Sin respuesta' }}</span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div v-if="!esRespuestaCorrecta(preguntaActual.ID)" class="quiz-review-correct-answers">
                                                        <label class="quiz-review-label">Respuesta correcta:</label>
                                                        <div class="quiz-review-answer-option correct-answer">
                                                            <span class="quiz-review-answer-text">{{ obtenerRespuestaCorrecta(preguntaActual.ID) || 'No disponible' }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Botones de navegación en revisión -->
                                        <div class="quiz-navigation">
                                            <button @click="pregunta_anterior()" 
                                                    class="btn btn-quiz-nav-anterior"
                                                    :disabled="preguntaActualIndex === 0">
                                                <i class="icon-chevron-left"></i>
                                                Anterior
                                            </button>
                                            
                                            <button @click="cerrar_revision()" class="btn btn-quiz-nav-cancelar">
                                                <i class="icon-x"></i>
                                                Cerrar
                                            </button>
                                            
                                            <button @click="pregunta_siguiente()" 
                                                    class="btn btn-quiz-nav-siguiente"
                                                    :disabled="preguntaActualIndex === preguntasQuiz.length - 1">
                                                <i class="icon-chevron-right"></i>
                                                Siguiente
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <div v-else class="text-center">
                            <p class="claseactiva-warning">
                                <i class="icon-info" aria-hidden="true"></i>
                                Selecciona un quiz para previsualizar.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="espacio-grande"></div>
    <div class="espacio-grande"></div>
    
</div>

<script src="clases-activas.js"></script>