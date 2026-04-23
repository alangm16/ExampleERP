<style>
    .idioma-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .idioma-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .idioma-card.selected {
        border-color: #1BC5BD;
        background-color: #F3FDFC;
    }

    .idiomas-container {
        max-height: 250px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .idiomas-container::-webkit-scrollbar {
        width: 6px;
    }

    .idiomas-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .idiomas-container::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    .idiomas-container::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .transition-icon {
        transition: transform 0.3s ease;
    }

    [data-toggle="collapse"][aria-expanded="false"] .transition-icon {
        transform: rotate(-90deg);
    }

    .idiomas-container .row {
        margin-right: 0;
        margin-left: 0;
    }

    .idiomas-container .col-md-4,
    .idiomas-container .col-lg-3 {
        padding-right: 10px;
        padding-left: 10px;
    }

    .nav-tabs-line .nav-link {
        border: none;
        border-bottom: 2px solid transparent;
        padding: 12px 20px;
        font-weight: 500;
        color: #6c757d;
        transition: all 0.3s ease;
    }

    .nav-tabs-line .nav-link:hover {
        color: #495057;
        background-color: transparent;
        border-bottom-color: #dee2e6;
    }

    .nav-tabs-line .nav-link.active {
        color: #1BC5BD;
        background-color: transparent;
        border-bottom-color: #1BC5BD;
    }

    /* Animación para el contenido de las tabs */
    .tab-content .tab-pane {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-label .text-danger {
        font-size: 0.875rem;
    }

    /* ===== ESTILOS MEJORADOS PARA MEDIA INPUT ===== */
    .media-input-container {
        position: relative;
        display: inline-block;
        margin: 0 auto;
    }

    .media-input {
        position: relative;
        width: 300px;
        height: 200px;
        border: 2px dashed #e1e5e9;
        border-radius: 8px;
        overflow: hidden;
        background-color: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
        display: block;
    }

    .media-input:hover {
        border-color: #1BC5BD;
        background-color: #f3fdfc;
    }

    .media-input.has-media {
        border-style: solid;
        border-color: #1BC5BD;
        cursor: default;
    }

    .media-input.has-video {
        cursor: default;
        padding: 0;
    }

    .media-input-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .media-input-wrapper.empty {
        background-image: url('assets/media/clever/no-image.png');
        background-size: 60px 60px;
        background-position: center;
        opacity: 0.3;
    }

    .media-input-wrapper.empty::before {
        content: 'Arrastra aquí tu imagen o video\n o haz clic para seleccionar';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: #6c757d;
        font-size: 13px;
        line-height: 1.4;
        white-space: pre-line;
        pointer-events: none;
        z-index: 1;
        margin-top: 20px;
    }

    .media-video-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 6px;
        display: block;
        cursor: pointer;
    }

    .media-video-preview:focus {
        outline: 2px solid #1BC5BD;
        outline-offset: 2px;
    }

    .media-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
        z-index: 2;
    }

    .media-input:not(.has-video):hover .media-overlay {
        opacity: 1;
    }

    .media-input.empty:hover .media-overlay {
        opacity: 1;
    }

    .media-file-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .media-input.has-video .media-file-input {
        display: none;
    }

    .media-type-indicator {
        position: absolute;
        top: 8px;
        left: 8px;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        z-index: 4;
        letter-spacing: 0.5px;
    }

    .media-type-indicator.video {
        background: rgba(220, 53, 69, 0.9);
    }

    .media-type-indicator.image {
        background: rgba(40, 167, 69, 0.9);
    }

    /* Controles externos */
    .media-external-controls {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 15px;
    }

    .media-external-controls .btn {
        min-width: 120px;
        font-weight: 500;
    }

    /* Loading state */
    .media-input.loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .media-input.loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 30px;
        height: 30px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid #1BC5BD;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        z-index: 10;
        background: white;
    }

    @keyframes spin {
        0% {
            transform: translate(-50%, -50%) rotate(0deg);
        }

        100% {
            transform: translate(-50%, -50%) rotate(360deg);
        }
    }

    /* Drag and drop states */
    .media-input.drag-over {
        border-color: #1BC5BD;
        background-color: #e8f8f7;
        transform: scale(1.02);
        border-style: solid;
    }

    .media-input.drag-over .media-overlay {
        opacity: 1;
        background: rgba(27, 197, 189, 0.1);
    }

    /* Error state */
    .media-input.error {
        border-color: #f64e60;
        background-color: #fff5f5;
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-5px);
        }

        75% {
            transform: translateX(5px);
        }
    }

    /* Success state */
    .media-input.success {
        border-color: #1BC5BD;
        background-color: #f3fdfc;
    }

    /* Play button overlay para videos */
    .video-play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        background: rgba(0, 0, 0, 0.7);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 5;
        opacity: 0;
    }

    .media-input.has-video:hover .video-play-overlay {
        opacity: 1;
    }

    .video-play-overlay:hover {
        background: rgba(0, 0, 0, 0.9);
        transform: translate(-50%, -50%) scale(1.1);
    }

    .video-play-overlay i {
        color: white;
        font-size: 24px;
        margin-left: 3px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .media-input {
            width: 100%;
            max-width: 300px;
            height: 180px;
        }

        .media-external-controls {
            flex-direction: column;
            align-items: center;
        }

        .media-external-controls .btn {
            width: 100%;
            max-width: 200px;
        }
    }

    @media (max-width: 480px) {
        .media-input {
            height: 150px;
        }
    }
</style>

<div class="d-flex flex-column flex-column-fluid" id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <!-- begin::Header -->
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" id="vue-header">

            <!-- begin::Title -->
            <div class="d-flex align-items-center flex-wrap flex-grow-1 mr-3">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-4">{{ formulario_textos.titulo_principal }}</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
            </div>

            <div>
                <button
                    @click="guardar_proyecto()"
                    :disabled="loadings.proyecto"
                    class="btn btn-primary font-size-sm px-3 py-2 d-flex align-items-center justify-content-center"
                    data-toggle="tooltip"
                    data-placement="top"
                    :title="formulario_textos.texto_boton_guardar">
                    <span v-if="loadings.proyecto" class="spinner-border spinner-border-sm ml-2"></span>
                    <span v-else>Guardar proyecto</span>
                </button>
            </div>
            <!-- end::Title -->
        </div>
    </div>

    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;" id="vue-content" v-cloak>
        <!--begin::Entry -->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container -->
            <div class="container-fluid">
                <!--begin::Card -->
                <div class="card card-custom">
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <div class="card-body">
                            <!-- begin::Form -->
                            <form>
                                <!-- begin::Colecciones -->
                                <!-- <div class="form-group">
                                    <label for="colecciones">Colecciones</label>
                                    <select v-model="form.ID_COLECCION" class="form-control" placeholder="Seleccione una colección">
                                        <option value="" disabled selected>Seleccione una colección</option>
                                        <option v-for="coleccion in colecciones" :key="coleccion.ID" :value="coleccion.ID">{{ coleccion.TRADUCCIONES[0].NOMBRE }}</option>
                                    </select>
                                </div> -->
                                <!-- end::Colecciones -->

                                <!-- begin::Etiquetas -->
                                <div class="mb-3">
                                    <label class="form-label d-flex align-items-center">
                                        <i class="fas fa-tags text-primary mr-2"></i>
                                        Etiquetas
                                        <span class="badge badge-light-primary ml-2">recomendado</span>
                                    </label>
                                    <input v-model="form.ETIQUETAS" placeholder="Escribe y presiona Enter. Ejemplos: umbral, directors, journal/diario" id="etiquetas" class="form-control form-control-lg form-control-solid" type="text">
                                    <div class="mt-2">
                                        <span class="text-muted mr-2">Sugerencias:</span>
                                        <a @click="agregar_etiqueta_sugerida('umbral')" class="badge badge-light-primary mr-2" style="cursor: pointer;">umbral</a>
                                        <a @click="agregar_etiqueta_sugerida('directors')" class="badge badge-light-primary mr-2" style="cursor: pointer;">directors</a>
                                        <a @click="agregar_etiqueta_sugerida('journal')" class="badge badge-light-primary mr-2" style="cursor: pointer;">journal/diario</a>
                                    </div>
                                </div>
                                <!-- end::Etiquetas -->

                                <!-- begin::Imagenes o Videos -->
                                <div class="form-group row">
                                    <div class="col-12">
                                        <label class="form-label">Imagen o Video del Proyecto</label>
                                        <div class="text-center">
                                            <div class="media-input-container">
                                                <div class="media-input"
                                                    :class="{
                                                        'has-media': form.IMAGEN || archivo_temporal,
                                                        'has-video': mostrar_video,
                                                        'loading': loadings.media,
                                                        'error': errores.media,
                                                        'success': (form.IMAGEN || archivo_temporal) && !errores.media,
                                                        'empty': !form.IMAGEN && !archivo_temporal
                                                    }"
                                                    @dragover.prevent="onDragOver"
                                                    @dragleave.prevent="onDragLeave"
                                                    @drop.prevent="onDrop">

                                                    <div class="media-input-wrapper"
                                                        :class="{'empty': !form.IMAGEN && !archivo_temporal}"
                                                        :style="obtener_style_wrapper()">

                                                        <!-- Video preview -->
                                                        <video v-if="mostrar_video"
                                                            ref="videoPreview"
                                                            class="media-video-preview"
                                                            controls
                                                            preload="metadata"
                                                            :src="obtener_src_video()"
                                                            @loadedmetadata="onVideoLoaded"
                                                            @click.stop>
                                                            Tu navegador no soporta el elemento video.
                                                        </video>

                                                        <!-- Play button overlay para videos (solo cuando no están en reproducción) -->
                                                        <div v-if="mostrar_video && !video_playing"
                                                            class="video-play-overlay"
                                                            @click.stop="reproducir_video">
                                                            <i class="fas fa-play"></i>
                                                        </div>
                                                    </div>

                                                    <!-- Input file (oculto cuando hay video) -->
                                                    <input v-if="!mostrar_video"
                                                        type="file"
                                                        class="media-file-input"
                                                        accept=".png, .jpg, .jpeg, .webp, .mp4, .avi, .mov, .webm"
                                                        @change="handle_media_upload"
                                                        ref="mediaInput">

                                                    <!-- Indicador de tipo -->
                                                    <div v-if="form.IMAGEN || archivo_temporal"
                                                        class="media-type-indicator"
                                                        :class="{'video': es_video_actual, 'image': !es_video_actual}">
                                                        {{ es_video_actual ? 'VIDEO' : 'IMAGEN' }}
                                                    </div>

                                                    <!-- Overlay para hover (solo cuando no hay video o video no está reproduciéndose) -->
                                                    <div v-if="!mostrar_video || !video_playing" class="media-overlay">
                                                        <div class="text-center text-white">
                                                            <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i>
                                                            <p class="mb-0 font-weight-bold">
                                                                {{ form.IMAGEN || archivo_temporal ? 'Cambiar archivo' : 'Subir archivo' }}
                                                            </p>
                                                            <small class="text-light">Imagen o Video</small>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Controles externos -->
                                                <div v-if="form.IMAGEN || archivo_temporal" class="media-external-controls">
                                                    <button type="button"
                                                        @click="cambiar_archivo"
                                                        class="btn btn-light-primary">
                                                        <i class="fa fa-edit mr-2"></i>Cambiar {{ es_video_actual ? 'Video' : 'Imagen' }}
                                                    </button>
                                                    <button type="button"
                                                        @click="remove_media"
                                                        class="btn btn-light-danger">
                                                        <i class="fa fa-trash mr-2"></i>Eliminar
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="form-text text-muted mt-3">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <strong><i class="fas fa-image text-primary mr-1"></i>Imágenes:</strong>
                                                        PNG, JPG, JPEG, WEBP<br>
                                                        <small>Tamaño máximo: 15MB</small>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong><i class="fas fa-video text-primary mr-1"></i>Videos:</strong>
                                                        MP4, AVI, MOV, WEBM<br>
                                                        <small>Tamaño máximo: 500MB</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Información del archivo -->
                                            <div v-if="info_archivo" class="mt-3 p-3 bg-light rounded">
                                                <div class="row text-center">
                                                    <div class="col-md-4">
                                                        <small class="text-muted d-block">
                                                            <strong>Archivo:</strong><br>
                                                            <span class="text-dark">{{ info_archivo.nombre }}</span>
                                                        </small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-muted d-block">
                                                            <strong>Tamaño:</strong><br>
                                                            <span class="text-dark">{{ info_archivo.tamano }}</span>
                                                        </small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-muted d-block">
                                                            <strong>Tipo:</strong><br>
                                                            <span class="text-dark">{{ es_video_actual ? 'Video' : 'Imagen' }}</span>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end::Imagenes o Videos -->

                                <!-- begin::Enlace de Video -->
                                <div class="form-group row">
                                    <div class="col-12">
                                        <label class="form-label">
                                            <i class="fas fa-link text-primary mr-2"></i>
                                            Enlace de Video
                                            <span class="badge badge-light-primary ml-2">opcional</span>
                                        </label>
                                        <input type="url" 
                                            class="form-control form-control-lg" 
                                            placeholder="https://www.youtube.com/watch?v=..."
                                            v-model="form.ENLACE"
                                            @blur="validar_y_actualizar_enlace_proyecto($event)">
                                        <small class="form-text text-muted">
                                            Opcional: Enlace externo a video relacionado (debe comenzar con https://)
                                        </small>
                                    </div>
                                </div>
                                <!-- end::Enlace de Video -->

                                <!-- begin::Idiomas -->
                                <div class="card card-custom mb-8">
                                    <div class="card-header cursor-pointer" data-toggle="collapse" data-target="#idiomas-collapse" aria-expanded="true">
                                        <div class="card-title">
                                            <h3 class="card-label">
                                                <i class="fas fa-globe-americas text-primary mr-2"></i>
                                                Selección de Idiomas
                                                <span v-if="!loadings.idiomas" class="badge badge-light-success ml-2">
                                                    {{ form.IDIOMAS ? form.IDIOMAS.length : 0 }} seleccionados
                                                </span>
                                            </h3>
                                        </div>
                                        <div class="card-toolbar">
                                            <i class="fas fa-chevron-down transition-icon"></i>
                                        </div>
                                    </div>
                                    <div id="idiomas-collapse" class="collapse show">
                                        <div class="card-body">
                                            <!-- Loading -->
                                            <div v-if="loadings.idiomas" class="text-center py-8">
                                                <div class="spinner spinner-primary spinner-lg"></div>
                                                <div class="text-muted mt-3">Cargando idiomas disponibles...</div>
                                            </div>

                                            <!-- Error -->
                                            <div v-else-if="errores.idiomas" class="alert alert-custom alert-light-danger mb-4">
                                                <div class="alert-icon">
                                                    <i class="flaticon-warning"></i>
                                                </div>
                                                <div class="alert-text">
                                                    <strong>Error:</strong> No se pudieron cargar los idiomas disponibles.
                                                    <button @click="obtener_idiomas()" class="btn btn-sm btn-light-danger ml-2">
                                                        <i class="fas fa-redo mr-1"></i>Reintentar
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Contenido -->
                                            <div v-else>
                                                <!-- Información -->
                                                <!-- Todo: Descomentar esto si se quiere mostrar, pero ajustar colores a los de Clever -->
                                                <!-- <div class="alert alert-custom alert-light-primary mb-4">
                                                    <div class="alert-icon">
                                                        <i class="flaticon-information"></i>
                                                    </div>
                                                    <div class="alert-text">
                                                        <strong>Seleccione los idiomas disponibles para este proyecto.</strong><br>
                                                        El contenido se podrá gestionar en los idiomas seleccionados.
                                                    </div>
                                                </div> -->

                                                <!-- Validación -->
                                                <div v-if="mostrar_validacion_idiomas && (!form.IDIOMAS || form.IDIOMAS.length === 0)" class="alert alert-custom alert-light-danger mb-4">
                                                    <div class="alert-icon">
                                                        <i class="flaticon-warning"></i>
                                                    </div>
                                                    <div class="alert-text">
                                                        <strong>Atención:</strong> Debe seleccionar al menos un idioma para continuar.
                                                    </div>
                                                </div>

                                                <!-- Controles de selección -->
                                                <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-light rounded">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-tasks text-primary mr-2"></i>
                                                        <span class="font-weight-bold text-dark">Selección rápida:</span>
                                                    </div>
                                                    <div class="d-flex">
                                                        <button type="button"
                                                            @click="seleccionar_todos_idiomas()"
                                                            class="btn btn-sm btn-light-primary mr-2"
                                                            :disabled="!idiomas_disponibles.length">
                                                            <i class="fas fa-check-double mr-1"></i>
                                                            Seleccionar todos
                                                        </button>
                                                        <button type="button"
                                                            @click="limpiar_seleccion_idiomas()"
                                                            class="btn btn-sm btn-light-danger"
                                                            :disabled="!form.IDIOMAS || form.IDIOMAS.length === 0">
                                                            <i class="fas fa-times mr-1"></i>
                                                            Limpiar selección
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Idiomas Container -->
                                                <div class="idiomas-container">
                                                    <div class="row">
                                                        <div v-for="idioma in idiomas_disponibles" :key="idioma.ID" class="col-md-4 col-lg-3 mb-3">
                                                            <div class="card card-custom card-stretch gutter-b idioma-card"
                                                                :class="{'selected': form.IDIOMAS && form.IDIOMAS.includes(idioma.ID)}"
                                                                style="min-height: 100px; cursor: pointer;"
                                                                @click="toggle_idioma(idioma.ID)">
                                                                <div class="card-body text-center py-2">
                                                                    <div class="symbol symbol-30 symbol-circle mb-2 mx-auto">
                                                                        <span :class="'symbol-label bg-light-' + obtener_color_idioma(idioma.ID) + ' text-' + obtener_color_idioma(idioma.ID) + ' font-weight-boldest font-size-sm'">
                                                                            {{ obtener_bandera_idioma(idioma.ID) }}
                                                                        </span>
                                                                    </div>
                                                                    <h6 class="font-weight-bolder text-dark mb-2 font-size-sm">{{ idioma.NOMBRE }}</h6>
                                                                    <label :class="'checkbox checkbox-' + obtener_color_idioma(idioma.ID)" @click.stop>
                                                                        <input type="checkbox" :value="idioma.ID" v-model="form.IDIOMAS">
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Resumen -->
                                                <div v-if="form.IDIOMAS && form.IDIOMAS.length > 0" class="mt-4 p-3 bg-light-success rounded">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-check-circle text-success mr-2"></i>
                                                        <span class="text-dark font-weight-bold">
                                                            {{ form.IDIOMAS.length }} idioma{{ form.IDIOMAS.length > 1 ? 's' : '' }} seleccionado{{ form.IDIOMAS.length > 1 ? 's' : '' }}
                                                        </span>
                                                    </div>
                                                    <div class="mt-2">
                                                        <span v-for="idiomaId in form.IDIOMAS" :key="'selected-' + idiomaId"
                                                            class="badge badge-light-success mr-2 mb-1">
                                                            {{ obtener_bandera_idioma(idiomaId) }} {{ obtener_nombre_idioma(idiomaId) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end::Idiomas -->

                                <!-- begin::Traducciones Tabs -->
                                <div v-if="form.IDIOMAS && form.IDIOMAS.length > 0" class="card card-custom mb-8">
                                    <div class="card-header">
                                        <div class="card-title">
                                            <h3 class="card-label">
                                                <i class="fas fa-language text-primary mr-2"></i>
                                                Contenido por Idioma
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Tabs Navigation -->
                                        <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold" role="tablist">
                                            <li v-for="(idioma, index) in form.IDIOMAS" :key="'tab-' + idioma" class="nav-item">
                                                <a class="nav-link"
                                                    :class="{'active': index === 0}"
                                                    :id="'tab-' + idioma"
                                                    data-toggle="tab"
                                                    :href="'#content-' + idioma"
                                                    role="tab"
                                                    :aria-controls="'content-' + idioma"
                                                    :aria-selected="index === 0">
                                                    <span class="mr-2">{{ obtener_bandera_idioma(idioma) }}</span>
                                                    {{ obtener_nombre_idioma(idioma) }}
                                                </a>
                                            </li>
                                        </ul>

                                        <!-- Tabs Content -->
                                        <div class="tab-content mt-5">
                                            <div v-for="(idioma, index) in form.IDIOMAS"
                                                :key="'content-' + idioma"
                                                class="tab-pane fade"
                                                :class="{'show active': index === 0}"
                                                :id="'content-' + idioma"
                                                role="tabpanel"
                                                :aria-labelledby="'tab-' + idioma">

                                                <div v-if="idioma && obtener_nombre_idioma(idioma)" v-cloak>
                                                    <div class="form-group row">
                                                        <div class="col-lg-6">
                                                            <label class="form-label">Autor <span class="text-danger">*</span></label>
                                                            <input type="text"
                                                                class="form-control form-control-lg"
                                                                :placeholder="'Ingrese el autor en ' + obtener_nombre_idioma(idioma)"
                                                                v-model="form.TRADUCCIONES[idioma].AUTOR">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label class="form-label">Título <span class="text-danger">*</span></label>
                                                            <input type="text"
                                                                class="form-control form-control-lg"
                                                                :placeholder="'Ingrese el título en ' + obtener_nombre_idioma(idioma)"
                                                                v-model="form.TRADUCCIONES[idioma].TITULO">
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="form-label">Permalink</label>
                                                        <input type="text"
                                                            class="form-control form-control-lg"
                                                            :placeholder="'Generado automáticamente desde el título'"
                                                            readonly
                                                            :value="form.TRADUCCIONES[idioma].PERMALINK">
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="form-label">Resumen</label>
                                                        <textarea class="form-control"
                                                            rows="3"
                                                            :placeholder="'Ingrese el resumen en ' + obtener_nombre_idioma(idioma)"
                                                            v-model="form.TRADUCCIONES[idioma].RESUMEN"></textarea>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="form-label">Descripción</label>
                                                        <textarea class="form-control"
                                                            rows="6"
                                                            :placeholder="'Ingrese la descripción detallada en ' + obtener_nombre_idioma(idioma)"
                                                            v-model="form.TRADUCCIONES[idioma].DESCRIPCION"></textarea>
                                                    </div>

                                                    <!-- ToDo: Descomentar esto si se quiere mostrar, pero ajustar colores a los de Clever -->
                                                    <!-- <div class="alert alert-custom alert-light-primary">
                                                        <div class="alert-icon">
                                                            <i class="flaticon-information"></i>
                                                        </div>
                                                        <div class="alert-text">
                                                            <strong>Idioma actual:</strong> {{ obtener_bandera_idioma(idioma) }} {{ obtener_nombre_idioma(idioma) }}
                                                            <br>Complete todos los campos requeridos para este idioma.
                                                        </div>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end::Traducciones Tabs -->
                            </form>
                            <!-- end::Form -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>