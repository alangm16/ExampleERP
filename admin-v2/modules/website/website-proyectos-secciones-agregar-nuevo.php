<div class="d-flex flex-column flex-column-fluid" id="vue-app">
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" id="vue-header">
            <div class="d-flex align-items-center flex-wrap flex-grow-1 mr-3">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-4">Nueva Sección</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="text-dark font-size-sm font-weight-bold">{{ proyecto.TITULO }}</span>
                <span class="text-muted font-size-sm ml-2">
                    - 
                    <span class="badge badge-success ml-1">{{ total_secciones_activas }} activas</span>
                    <span class="badge badge-danger ml-1">{{ total_secciones_inactivas }} inactivas</span>
                    <span class="text-muted ml-1">({{ total_secciones }} total)</span>
                </span>
            </div>

            <div class="d-flex align-items-center">
                <button
                    @click="refrescar_secciones()"
                    class="btn btn-light-primary font-weight-bolder font-size-sm px-3 py-2 d-flex align-items-center justify-content-center mr-2"
                    data-toggle="tooltip"
                    data-placement="top"
                    title="Refrescar secciones"
                    :disabled="procesando">
                    <span v-if="procesando">
                        <i class="fa fa-spinner fa-spin"></i>
                    </span>
                    <span v-else>
                        <i class="fas fa-sync-alt mr-0"></i>
                    </span>
                </button>
                <button
                    @click="toggle_mostrar_inactivas()"
                    class="btn font-weight-bolder font-size-sm px-3 py-2 d-flex align-items-center justify-content-center mr-2"
                    :class="mostrar_inactivas ? 'btn-light-primary' : 'btn-primary'"
                    data-toggle="tooltip"
                    data-placement="top"
                    :title="mostrar_inactivas ? 'Ocultar secciones inactivas' : 'Mostrar secciones inactivas'">
                    <i :class="mostrar_inactivas ? 'fas fa-eye-slash' : 'fas fa-eye'" class="mr-1"></i>
                    <span v-if="mostrar_inactivas">Ocultar inactivas</span>
                    <span v-else>Mostrar inactivas</span>
                </button>
                <button
                    @click="guardar_todas_las_secciones()"
                    class="btn btn-success font-weight-bolder font-size-sm px-3 py-2 d-flex align-items-center justify-content-center mr-2"
                    data-toggle="tooltip"
                    data-placement="top"
                    title="Guardar todas las secciones"
                    :disabled="procesando || !proyecto.SECCIONES || proyecto.SECCIONES.length === 0">
                    <span v-if="procesando">
                        <i class="fa fa-spinner fa-spin"></i>
                    </span>
                    <span v-else>
                        <i class="fas fa-save mr-1"></i>
                        Guardar todo
                    </span>
                </button>
                <button
                    class="btn btn-primary font-weight-bolder font-size-sm px-3 py-2 d-flex align-items-center justify-content-center"
                    @click="mostrar_modal()"
                    title="Agregar nueva sección">
                    <i class="fas fa-plus mr-1"></i>
                    Agregar sección
                </button>
            </div>
        </div>
    </div>

    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;" id="vue-content" v-cloak>
        <div class="d-flex flex-column-fluid">
            <div class="container-fluid">
                <!-- ToDo: Descomentar esto si se quiere usar, y ajustar a colores de Clever -->
                <!-- <div
                    v-if="mostrar_alerta_info"
                    class="alert alert-custom alert-light-info alert-shadow-sm fade show mb-4"
                    role="alert">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="alert-icon mr-3">
                                <i class="flaticon-information text-info"></i>
                            </div>
                            <div class="alert-text">
                                <span class="font-weight-bold">Información:</span>
                                Agregando nueva sección a <span class="font-weight-bold">{{ proyecto.TITULO }}</span>
                                <span class="badge badge-light-primary ml-2">{{ proyecto.TOTAL_SECCIONES }} secciones</span>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="btn btn-icon btn-sm btn-light-info btn-hover-light-danger"
                            @click="mostrar_alerta_info = false"
                            title="Cerrar">
                            <i class="ki ki-close icon-sm"></i>
                        </button>
                    </div> 
                </div> -->

                <div class="card card-custom">
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <div class="card-body d-flex justify-content-between">
                            <h1>Contenido de la nueva sección</h1>
                        </div>
                    </div>

            <!-- begin::Contenido vacío -->
            <div v-if="!secciones_filtradas || secciones_filtradas.length === 0" class="card card-custom">
                        <div class="card-body text-center py-15">
                            <div class="mb-8">
                                <i class="flaticon2-plus text-muted opacity-50" style="font-size: 5rem;"></i>
                            </div>

                            <h3 class="text-dark font-weight-bold mb-4">Aún no hay secciones</h3>
                            <p class="text-muted font-size-lg mb-8 mx-auto" style="max-width: 400px;">
                                Este proyecto no tiene secciones creadas. Comienza agregando contenido para
                                <strong>{{ proyecto.TITULO }}</strong>
                            </p>

                            <button
                                class="btn btn-primary btn-lg"
                                @click="mostrar_modal()">
                                Crear primera sección
                            </button>

                            <div class="mt-8 pt-6 border-top">
                                <p class="text-muted font-size-sm mb-0">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Puedes crear secciones de texto, imagen, video, HTML o código embed
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- end::Contenido vacío -->

                    <div v-for="(seccion, index) in secciones_filtradas" :key="seccion.ID" class="mb-8" :data-section-id="seccion.ID">
                        <div class="card card-custom card-stretch">
                            <div class="card-header border-0 pt-5">
                                <div class="card-title">
                                    <span class="card-label text-dark font-weight-boldest" style="font-size: 1.5rem;">
                                        Sección {{ index + 1 }} - {{ getTipoLabel(seccion.TIPO) }}
                                    </span>
                                </div>
                                <div class="card-toolbar">
                                    <!-- Switch para estado activo -->
                                    <div class="form-group mb-0 mr-3">
                                        <label class="form-label mb-0 mr-2 font-weight-bold text-muted">Estado:</label>
                                        <label class="custom-switch">
                                            <input type="checkbox"
                                                :checked="seccion.ACTIVO == 1"
                                                @change="toggle_activo(seccion, $event)"
                                                :id="`switch-${seccion.ID}`">
                                            <span class="custom-slider"></span>
                                        </label>
                                        <span class="ml-2 text-sm font-weight-bold" :class="seccion.ACTIVO == 1 ? 'text-success' : 'text-danger'">
                                            {{ seccion.ACTIVO == 1 ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </div>
                                    <!-- Botones de acción -->
                                    <div class="btn-group" role="group" aria-label="Acciones de sección">
                                        <button @click="move('arriba', seccion.ID)"
                                            class="btn btn-icon btn-lg btn-light-primary"
                                            :disabled="index === 0"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Mover arriba">
                                            <i class="fa fa-arrow-up"></i>
                                        </button>
                                        <button @click="move('abajo', seccion.ID)"
                                            class="btn btn-icon btn-lg btn-light-primary"
                                            :disabled="index === secciones_filtradas.length - 1"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Mover abajo">
                                            <i class="fa fa-arrow-down"></i>
                                        </button>
                                        <button @click="save(seccion.ID)"
                                            class="btn btn-icon btn-lg btn-primary"
                                            :disabled="procesando"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Guardar sección">
                                            <i class="fa fa-save"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body pt-0">
                                <!-- Tabs de idiomas -->
                                <div v-if="idiomas_mapeados && idiomas_mapeados.length > 1" class="card card-custom mb-5">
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
                                            <li v-for="(idioma, idiomaIndex) in idiomas_mapeados" :key="idioma.ID" class="nav-item">
                                                <button class="nav-link"
                                                    :class="{ active: obtener_idioma_activo_seccion(seccion.ID) === idioma.ID }"
                                                    :id="'tab-' + idioma.ID + '-' + seccion.ID"
                                                    @click="cambiar_idioma(idioma.ID, seccion.ID)"
                                                    type="button"
                                                    role="tab">
                                                    <span class="mr-2">{{ obtener_bandera_idioma(idioma.ID) }}</span>
                                                    {{ idioma.NOMBRE }}
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Contenido según tipo de sección -->
                                <div v-if="seccion.TIPO === 'imagen'" class="mb-5">
                                    <div class="card card-custom">
                                        <div class="card-header border-0 pt-5">
                                            <h6 class="card-title font-weight-bolder">
                                                Imagen - {{ obtener_nombre_idioma(obtener_idioma_activo_seccion(seccion.ID)) }}
                                                {{ obtener_bandera_idioma(obtener_idioma_activo_seccion(seccion.ID)) }}
                                            </h6>
                                        </div>

                                        <div class="card-body text-center">
                                            <!-- Container de imagen -->
                                            <div class="image-input image-input-outline"
                                                style="background-image: url('assets/media/clever/no-image.png'); display: inline-block;">

                                                <!-- Wrapper de imagen -->
                                                <div class="image-input-wrapper"
                                                    style="width: 300px; height: 200px;"
                                                    :id="`img-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                                    :style="obtener_estilo_imagen(seccion, obtener_idioma_activo_seccion(seccion.ID))">
                                                </div>

                                                <!-- Botón para cambiar imagen -->
                                                <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                    :for="`input-file-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                                    data-action="change"
                                                    data-toggle="tooltip"
                                                    title="Cambiar imagen">
                                                    <i class="fas fa-pencil-alt text-dark-50"></i>
                                                    <input type="file"
                                                        :id="`input-file-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                                        accept=".png,.jpg,.jpeg,.gif,.webp,.bmp,.tiff,.heic,.heif,.svg"
                                                        style="display: none;"
                                                        @change="manejar_cambio_imagen_temporal($event, seccion, obtener_idioma_activo_seccion(seccion.ID))" />
                                                </label>

                                                <!-- Botón para remover imagen -->
                                                <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                    data-action="remove"
                                                    data-toggle="tooltip"
                                                    title="Remover imagen"
                                                    @click="remover_imagen_temporal(seccion, obtener_idioma_activo_seccion(seccion.ID))">
                                                    <i class="fas fa-times text-danger"></i>
                                                </label>
                                            </div>

                                            <!-- Indicador de archivo pendiente para el idioma actual -->
                                            <div v-if="archivo_pendiente_por_idioma(seccion.ID, obtener_idioma_activo_seccion(seccion.ID))"
                                                class="mt-3">
                                                <div class="alert alert-warning d-inline-flex align-items-center">
                                                    <i class="fas fa-clock mr-2"></i>
                                                    <span>Imagen pendiente de subir</span>
                                                </div>
                                            </div>

                                            <!-- Estados de todos los idiomas -->
                                            <div class="mt-4">
                                                <div class="card card-custom">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Estado por idioma</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-center flex-wrap">
                                                            <span v-for="idioma in idiomas_mapeados"
                                                                :key="idioma.ID"
                                                                class="badge mr-2 mb-2 badge-lg"
                                                                :class="obtener_clase_estado_imagen(seccion, idioma.ID)">
                                                                {{ obtener_bandera_idioma(idioma.ID) }} {{ idioma.NOMBRE }}
                                                                <i v-if="obtener_contenido_traducido(seccion, idioma.ID).contenido && !archivo_pendiente_por_idioma(seccion.ID, idioma.ID)"
                                                                    class="fas fa-check ml-1"></i>
                                                                <i v-else-if="archivo_pendiente_por_idioma(seccion.ID, idioma.ID)"
                                                                    class="fas fa-clock ml-1"></i>
                                                                <i v-else
                                                                    class="fas fa-times ml-1"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Barra de progreso -->
                                            <div v-if="procesando && progreso_subida > 0" class="mt-3">
                                                <div class="progress progress-lg">
                                                    <div class="progress-bar bg-success progress-bar-striped progress-bar-animated"
                                                        :style="`width: ${progreso_subida}%`">
                                                        {{ Math.round(progreso_subida) }}%
                                                    </div>
                                                </div>
                                                <small class="text-muted mt-2 d-block">{{ progreso_texto }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div v-if="seccion.TIPO === 'video'" class="mb-5">
                                    <div class="card card-custom video-professional-section">
                                        <div class="card-header video-professional-header">
                                            <div class="video-header-content">
                                                <div class="video-icon-wrapper">
                                                    <i class="fas fa-video"></i>
                                                </div>
                                                <div>
                                                    <h6 class="card-title font-weight-bolder mb-1">
                                                        Video - {{ obtener_nombre_idioma(obtener_idioma_activo_seccion(seccion.ID)) }}
                                                        {{ obtener_bandera_idioma(obtener_idioma_activo_seccion(seccion.ID)) }}
                                                    </h6>
                                                    <small class="text-muted">Formatos: MP4, WebM, MOV, AVI (máx. 800MB)</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card-body video-professional-body">
                                            <div class="video-upload-area">
                                                <!-- Contenedor del video dinámico -->
                                                <div :id="`video-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                                    class="video-container-dynamic">
                                                </div>

                                                <!-- Input file -->
                                                <input type="file"
                                                    :id="`input-video-pro-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                                    accept=".mp4,.avi,.mov,.wmv,.flv,.webm,.mkv"
                                                    style="display: none;"
                                                    @change="manejar_cambio_video($event, seccion, obtener_idioma_activo_seccion(seccion.ID))" />
                                            </div>

                                            <!-- Input nombre del video -->
                                            <div class="form-group mt-3">
                                                <label class="title-vid">Nombre del vídeo</label>
                                                <input type="text" 
                                                    class="form-control" 
                                                    :id="`video-name-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                                    :value="obtener_contenido_traducido(seccion, obtener_idioma_activo_seccion(seccion.ID)).titulo || ''"
                                                    @input="actualizar_contenido_traducido(seccion, obtener_idioma_activo_seccion(seccion.ID), 'titulo', $event.target.value)"
                                                    placeholder="Ingrese el nombre del vídeo">
                                            </div>

                                            <!-- Input enlace del video -->
                                            <div class="form-group mt-3">
                                                <label class="title-vid">Enlace del video</label>
                                                <input type="url" 
                                                    class="form-control" 
                                                    :id="`video-link-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                                    :value="obtener_contenido_traducido(seccion, obtener_idioma_activo_seccion(seccion.ID)).enlace || ''"
                                                    @blur="validar_y_actualizar_enlace($event, seccion, obtener_idioma_activo_seccion(seccion.ID))"
                                                    placeholder="https://ejemplo.com/enlace-del-video">
                                                <small class="form-text text-muted">Opcional: Enlace externo relacionado con el video (debe comenzar con https://)</small>
                                            </div>

                                            <!-- Sección de Preview -->
                                            <div class="preview-section-pro mt-4">
                                                <div class="preview-header-pro">
                                                    <div class="preview-icon-wrapper">
                                                        <i class="fas fa-link"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="preview-title-pro mb-1">
                                                            Preview del video - {{ obtener_nombre_idioma(obtener_idioma_activo_seccion(seccion.ID)) }}
                                                            {{ obtener_bandera_idioma(obtener_idioma_activo_seccion(seccion.ID)) }}
                                                        </h6>
                                                        <small class="text-muted">Enlace de video para mostrar antes del video principal</small>
                                                    </div>
                                                </div>

                                                <!-- Input para enlace de video de preview -->
                                                <div class="form-group mt-3">
                                                    <label class="title-vid">Enlace de video para preview</label>
                                                    <input type="url" 
                                                        class="form-control" 
                                                        :id="`preview-link-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                                        :value="obtener_contenido_traducido(seccion, obtener_idioma_activo_seccion(seccion.ID)).preview || ''"
                                                        @blur="validar_y_actualizar_preview_enlace($event, seccion, obtener_idioma_activo_seccion(seccion.ID))"
                                                        placeholder="https://www.youtube.com/watch?v=... o https://ejemplo.com/video.mp4">
                                                    <small class="form-text text-muted">Opcional: Enlace de video para preview (YouTube, MP4, etc.)</small>
                                                </div>
                                            </div>

                                            <!-- Sección de Video Móvil -->
                                            <div class="video-mobile-section-pro mt-4">
                                                <div class="video-mobile-header-pro">
                                                    <div class="video-mobile-icon-wrapper">
                                                        <i class="fas fa-mobile-alt"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="video-mobile-title-pro mb-1">
                                                            Video móvil - {{ obtener_nombre_idioma(obtener_idioma_activo_seccion(seccion.ID)) }}
                                                            {{ obtener_bandera_idioma(obtener_idioma_activo_seccion(seccion.ID)) }}
                                                        </h6>
                                                        <small class="text-muted">Enlace de video optimizado para dispositivos móviles</small>
                                                    </div>
                                                </div>

                                                <!-- Input para enlace de video móvil -->
                                                <div class="form-group mt-3">
                                                    <label class="title-vid">Enlace de video móvil</label>
                                                    <input type="url" 
                                                        class="form-control" 
                                                        :id="`video-mobile-link-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                                        :value="obtener_contenido_traducido(seccion, obtener_idioma_activo_seccion(seccion.ID)).video_mobile || ''"
                                                        @blur="validar_y_actualizar_video_mobile_enlace($event, seccion, obtener_idioma_activo_seccion(seccion.ID))"
                                                        placeholder="https://www.youtube.com/watch?v=... o https://ejemplo.com/video-mobile.mp4">
                                                    <small class="form-text text-muted">Opcional: Enlace de video optimizado para móviles (YouTube, MP4, etc.)</small>
                                                </div>
                                            </div>

                                            <!-- Indicador de procesamiento -->
                                            <div v-if="procesando" class="video-processing-pro">
                                                <div class="processing-content">
                                                    <div class="spinner-container">
                                                        <i class="fa fa-spinner fa-spin"></i>
                                                    </div>
                                                    <span class="processing-text">Procesando archivo...</span>
                                                </div>
                                                <div class="progress progress-sm mt-2">
                                                    <div class="progress-bar bg-primary" style="width: 100%"></div>
                                                </div>
                                            </div>

                                            <!-- Estado por idiomas -->
                                            <div class="video-languages-pro">
                                                <div class="languages-header">
                                                    <span class="languages-title">Estado por idioma:</span>
                                                </div>
                                                <div class="languages-grid">
                                                    <div v-for="idioma in idiomas_mapeados" :key="idioma.ID" class="language-item">
                                                        <div class="language-card"
                                                            :class="obtener_contenido_traducido(seccion, idioma.ID).contenido ? 'completed' : 'pending'">
                                                            <span class="language-flag">{{ obtener_bandera_idioma(idioma.ID) }}</span>
                                                            <span class="language-name">{{ idioma.NOMBRE }}</span>
                                                            <div class="language-status">
                                                                <i v-if="obtener_contenido_traducido(seccion, idioma.ID).contenido"
                                                                    class="fas fa-check-circle text-success"></i>
                                                                <i v-else class="fas fa-circle text-muted"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div v-if="seccion.TIPO === 'texto'" class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label mb-0">Contenido del texto</label>
                                        <!-- Selector de dispositivo -->
                                        <div class="btn-group btn-group-sm device-selector" role="group">
                                            <button type="button"
                                                    class="btn btn-outline-primary"
                                                    :class="{'active': obtener_dispositivo_activo_seccion(seccion.ID) === 'desktop'}"
                                                    @click="cambiar_dispositivo_seccion(seccion.ID, 'desktop')"
                                                    title="Vista PC">
                                                <i class="fas fa-desktop"></i> PC
                                            </button>
                                            <button type="button"
                                                    class="btn btn-outline-primary"
                                                    :class="{'active': obtener_dispositivo_activo_seccion(seccion.ID) === 'mobile'}"
                                                    @click="cambiar_dispositivo_seccion(seccion.ID, 'mobile')"
                                                    title="Vista Móvil">
                                                <i class="fas fa-mobile-alt"></i> Móvil
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Editor Quill -->
                                    <div class="editor-container">
                                        <div class="device-indicator"
                                            :class="{'desktop-mode': obtener_dispositivo_activo_seccion(seccion.ID) === 'desktop',
                                                    'mobile-mode': obtener_dispositivo_activo_seccion(seccion.ID) === 'mobile'}">
                                            <small class="text-muted">
                                                <i class="fas"
                                                :class="obtener_dispositivo_activo_seccion(seccion.ID) === 'desktop' ? 'fa-desktop' : 'fa-mobile-alt'"></i>
                                                Editando para {{ obtener_dispositivo_activo_seccion(seccion.ID) === 'desktop' ? 'PC' : 'Móvil' }}
                                            </small>
                                        </div>
                                        <div :id="`quill-editor-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                            class="quill-editor"
                                            :data-device="obtener_dispositivo_activo_seccion(seccion.ID)"
                                            style="min-height: 300px; background: white;"></div>
                                        <!-- Campos ocultos para almacenar contenido de ambos dispositivos -->
                                        <input type="hidden"
                                            :id="`txt-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}-desktop`"
                                            :value="obtener_contenido_traducido_por_dispositivo(seccion, obtener_idioma_activo_seccion(seccion.ID), 'desktop').contenido">
                                        <input type="hidden"
                                            :id="`txt-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}-mobile`"
                                            :value="obtener_contenido_traducido_por_dispositivo(seccion, obtener_idioma_activo_seccion(seccion.ID), 'mobile').contenido">
                                    </div>
                                </div>

                                <div v-if="seccion.TIPO === 'youtube'" class="mb-5">
                                    <div class="form-group">
                                        <label class="form-label">URL de YouTube</label>
                                        <input class="form-control form-control-lg"
                                            :id="`txt-${seccion.ID}-${obtener_idioma_activo_seccion(seccion.ID)}`"
                                            :value="obtener_contenido_traducido(seccion, obtener_idioma_activo_seccion(seccion.ID)).contenido"
                                            @input="actualizar_contenido_traducido(seccion, obtener_idioma_activo_seccion(seccion.ID), 'contenido', $event.target.value)"
                                            placeholder="https://www.youtube.com/watch?v=...">
                                    </div>
                                    <div class="alert alert-custom alert-light-info">
                                        <div class="alert-text">
                                            <strong>Tip:</strong> Si tu enlace contiene "&ab_channel=" seguido de texto, remuévelo para mejor compatibilidad.
                                        </div>
                                    </div>
                                </div>

                                <div v-if="seccion.TIPO === 'html'" class="mb-5">
                                    <div class="form-group">
                                        <label class="form-label font-weight-bolder">Código HTML</label>
                                        <textarea class="form-control"
                                            :id="`txt-${seccion.ID}-${idioma_activo}`"
                                            :value="obtener_contenido_traducido(seccion, idioma_activo).contenido"
                                            @input="actualizar_contenido_traducido(seccion, idioma_activo, 'contenido', $event.target.value)"
                                            rows="12"
                                            placeholder="<p>Inserta tu código HTML aquí...</p>"></textarea>
                                    </div>
                                </div>

                                <div v-if="seccion.TIPO === 'embed'" class="mb-5">
                                    <div class="form-group">
                                        <label class="form-label font-weight-bolder">Código Embed</label>
                                        <textarea class="form-control"
                                            :id="`txt-${seccion.ID}-${idioma_activo}`"
                                            :value="obtener_contenido_traducido(seccion, idioma_activo).contenido"
                                            @input="actualizar_contenido_traducido(seccion, idioma_activo, 'contenido', $event.target.value)"
                                            rows="12"
                                            placeholder="<iframe src='...' width='100%' height='400'></iframe>"></textarea>
                                    </div>
                                    <div class="alert alert-custom alert-light-info">
                                        <div class="alert-text">
                                            <strong>Importante:</strong> Pega el código embed sin modificar tal como lo proporciona el sitio web.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para agregar sección -->
    <div class="modal fade" id="modal-add-section" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bolder">Agregar nueva sección</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <i class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Selecciona el tipo de sección</label>
                        <div class="row mt-2">
                            <div class="col-md-6 mb-3">
                                <a @click="add_type='texto'" :class="add_type==='texto' ? 'btn btn-primary btn-block py-4' : 'btn btn-light-primary btn-block py-4'">
                                    <div class="d-flex flex-column">
                                        <span class="font-weight-bolder">Texto</span>
                                        <small class="text-muted">Contenido textual simple o enriquecido.</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a @click="add_type='imagen'" :class="add_type==='imagen' ? 'btn btn-primary btn-block py-4' : 'btn btn-light-primary btn-block py-4'">
                                    <div class="d-flex flex-column">
                                        <span class="font-weight-bolder">Imagen</span>
                                        <small class="text-muted">Carga y gestiona una imagen por idioma.</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a @click="add_type='video'" :class="add_type==='video' ? 'btn btn-primary btn-block py-4' : 'btn btn-light-primary btn-block py-4'">
                                    <div class="d-flex flex-column">
                                        <span class="font-weight-bolder">Video</span>
                                        <small class="text-muted">Sube un archivo de video por idioma.</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a @click="add_type='youtube'" :class="add_type==='youtube' ? 'btn btn-primary btn-block py-4' : 'btn btn-light-primary btn-block py-4'">
                                    <div class="d-flex flex-column">
                                        <span class="font-weight-bolder">Video de YouTube</span>
                                        <small class="text-muted">Pega una URL de YouTube válida.</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a @click="add_type='html'" :class="add_type==='html' ? 'btn btn-primary btn-block py-4' : 'btn btn-light-primary btn-block py-4'">
                                    <div class="d-flex flex-column">
                                        <span class="font-weight-bolder">Código HTML</span>
                                        <small class="text-muted">Inserta HTML personalizado.</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-0">
                                <a @click="add_type='embed'" :class="add_type==='embed' ? 'btn btn-primary btn-block py-4' : 'btn btn-light-primary btn-block py-4'">
                                    <div class="d-flex flex-column">
                                        <span class="font-weight-bolder">Código Embed</span>
                                        <small class="text-muted">Contenido de terceros (iframe).</small>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="button"
                        class="btn btn-primary font-weight-bold"
                        @click="agregar_nueva_seccion()"
                        :disabled="procesando">
                        <span v-if="procesando">
                            <i class="fa fa-spinner fa-spin"></i> Agregando...
                        </span>
                        <span
                            v-if="!procesando">
                            Agregar sección
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .badge {
        font-size: 0.8em;
        padding: 0.4em 0.8em;
    }

    .alert-custom {
        border-radius: 8px;
        border: none;
        padding: 12px 16px;
        margin-bottom: 1rem;
    }

    .alert-custom .alert-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
    }

    .alert-custom .alert-icon i {
        font-size: 18px;
    }

    .alert-custom .alert-text {
        font-size: 14px;
        line-height: 1.4;
        margin: 0;
    }

    .alert-light-info {
        background-color: #f8fcff;
        border-left: 4px solid #3699ff;
    }

    .badge-light-primary {
        background-color: rgba(54, 153, 255, 0.1);
        color: #3699ff;
        border: 1px solid rgba(54, 153, 255, 0.2);
        font-size: 0.75em;
        padding: 0.25em 0.5em;
        border-radius: 12px;
    }

    .btn-light-info {
        background-color: rgba(54, 153, 255, 0.1);
        border-color: rgba(54, 153, 255, 0.1);
        color: #3699ff;
    }

    .btn-light-info:hover,
    .btn-hover-light-danger:hover {
        background-color: rgba(244, 67, 54, 0.1);
        border-color: rgba(244, 67, 54, 0.1);
        color: #f44336;
    }

    .alert-shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .btn-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .icon-sm {
        font-size: 12px;
    }

    /* Estilos para las tabs estilo línea */
    .nav-tabs-line {
        border-bottom: 1px solid #e4e6ef;
    }

    .nav-tabs-line .nav-item {
        margin-bottom: -1px;
    }

    .nav-tabs-line .nav-link {
        border: none;
        border-radius: 0;
        padding: 12px 20px;
        color: #7e8299;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
        background: transparent;
    }

    .nav-tabs-line .nav-link:hover {
        color: #3699ff;
        background: transparent;
        border: none;
    }

    .nav-tabs-line .nav-link.active {
        color: #3699ff;
        background: transparent;
        border: none;
        border-bottom: 2px solid #3699ff;
    }

    .nav-tabs-bold .nav-link {
        font-weight: 600;
    }

    .nav-tabs-bold .nav-link.active {
        font-weight: 700;
    }

    .custom-switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 28px;
        margin: 0;
    }

    .custom-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .custom-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 28px;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .custom-slider:before {
        position: absolute;
        content: "";
        height: 22px;
        width: 22px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .custom-switch input:checked+.custom-slider {
        background-color: #4CD964;
    }

    .custom-switch input:checked+.custom-slider:before {
        transform: translateX(22px);
    }

    .custom-switch input:disabled+.custom-slider {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .nav-tabs-line .nav-link[type="button"] {
        background: none;
        border: none;
        cursor: pointer;
        text-decoration: none;
        outline: none;
    }

    .nav-tabs-line .nav-link[type="button"]:focus {
        box-shadow: none;
    }

    .video-professional-section {
        border: 1px solid #e4e6ef;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: box-shadow 0.2s ease;
    }

    .video-professional-section:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }

    .video-professional-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e4e6ef;
        padding: 1.25rem 1.5rem;
    }

    .video-header-content {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .video-icon-wrapper {
        width: 42px;
        height: 42px;
        background-color: #495057;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .video-professional-body {
        padding: 2rem;
        background-color: #ffffff;
    }

    .video-dropzone-pro {
        border: 2px dashed #adb5bd;
        border-radius: 8px;
        padding: 2.5rem 2rem;
        text-align: center;
        background-color: #f8f9fa;
        transition: all 0.2s ease;
        cursor: pointer;
        position: relative;
    }

    .video-dropzone-pro:hover {
        border-color: #6c757d;
        background-color: #f1f3f4;
    }

    .upload-icon-container {
        margin-bottom: 1rem;
    }

    .upload-icon {
        font-size: 2.5rem;
        color: #6c757d;
    }

    .upload-title {
        color: #495057;
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .upload-subtitle {
        color: #6c757d;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }

    .upload-formats {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .format-tag {
        background-color: #e9ecef;
        color: #495057;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 500;
        border: 1px solid #dee2e6;
    }

    .video-file-input-pro {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .video-preview-container-pro {
        text-align: center;
    }

    .video-wrapper {
        border-radius: 8px;
        overflow: hidden;
        background-color: #000;
        margin-bottom: 1rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .video-preview-pro {
        width: 100%;
        height: 280px;
        object-fit: contain;
        background-color: #000;
    }

    .video-actions-pro {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }

    /* Procesamiento */
    .video-processing-pro {
        margin-top: 1.5rem;
        padding: 1rem;
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 6px;
    }

    .processing-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .spinner-container i {
        color: #007bff;
        font-size: 1.1rem;
    }

    .processing-text {
        color: #495057;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .progress-sm {
        height: 4px;
    }

    .video-languages-pro {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e9ecef;
    }

    .languages-header {
        margin-bottom: 1rem;
    }

    .languages-title, .title-vid {
        color: #495057 !important;
        font-weight: 600 !important;
        font-size: 0.9rem !important;
    }

    .languages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem;
    }

    .language-item {
        width: 100%;
    }

    .language-card {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        background-color: #ffffff;
        transition: all 0.2s ease;
    }

    .language-card.completed {
        border-color: #28a745;
        background-color: #f8fff9;
    }

    .language-card.pending {
        border-color: #e9ecef;
        background-color: #f8f9fa;
    }

    .language-flag {
        font-size: 1.1rem;
    }

    .language-name {
        font-weight: 500;
        font-size: 0.9rem;
        color: #495057;
        flex-grow: 1;
    }

    .language-status {
        display: flex;
        align-items: center;
    }

    .language-status i {
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .video-professional-body {
            padding: 1.5rem 1rem;
        }

        .video-dropzone-pro {
            padding: 2rem 1rem;
        }

        .upload-icon {
            font-size: 2rem;
        }

        .languages-grid {
            grid-template-columns: 1fr;
        }

        .video-actions-pro {
            flex-direction: column;
            align-items: center;
        }

        .video-actions-pro .btn {
            width: 100px;
        }
    }

    /* Estilos para Preview de Video */
    .preview-section-pro {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 1.5rem;
        margin-top: 1.5rem;
    }

    .preview-header-pro {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .preview-icon-wrapper {
        width: 36px;
        height: 36px;
        background-color: #28a745;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    .preview-title-pro {
        color: #495057;
        font-weight: 600;
        margin: 0;
    }

    .preview-upload-area-pro {
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 1rem;
        min-height: 120px;
    }

    .preview-container-dynamic {
        width: 100%;
        min-height: 100px;
    }

    .preview-dropzone-pro {
        border: 2px dashed #adb5bd;
        border-radius: 6px;
        padding: 1.5rem;
        text-align: center;
        background-color: #f8f9fa;
        transition: all 0.2s ease;
        cursor: pointer;
        min-height: 100px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .preview-dropzone-pro:hover {
        border-color: #6c757d;
        background-color: #f1f3f4;
    }

    .preview-container-pro {
        text-align: center;
    }

    .preview-wrapper {
        border-radius: 6px;
        overflow: hidden;
        background-color: #000;
        margin-bottom: 0.75rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .preview-video-pro {
        width: 100%;
        height: 200px;
        object-fit: contain;
        background-color: #000;
    }

    .preview-image-pro {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .preview-actions-pro {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .preview-actions-pro .btn {
        font-size: 0.8rem;
        padding: 0.375rem 0.75rem;
    }

    @media (max-width: 768px) {
        .preview-section-pro {
            padding: 1rem;
        }

        .preview-upload-area-pro {
            padding: 0.75rem;
        }

        .preview-dropzone-pro {
            padding: 1rem;
        }

        .preview-video-pro,
        .preview-image-pro {
            height: 150px;
        }

        .preview-actions-pro {
            flex-direction: column;
            align-items: center;
        }

        .preview-actions-pro .btn {
            width: 100%;
            max-width: 150px;
        }
    }

    /* Estilos para Video Móvil */
    .video-mobile-section-pro {
        background-color: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 8px;
        padding: 1.5rem;
        margin-top: 1.5rem;
    }

    .video-mobile-header-pro {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .video-mobile-icon-wrapper {
        width: 36px;
        height: 36px;
        background-color: #fd79a8;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    .video-mobile-title-pro {
        color: #495057;
        font-weight: 600;
        margin: 0;
    }

    .video-mobile-upload-area-pro {
        background-color: #ffffff;
        border: 1px solid #ffeaa7;
        border-radius: 6px;
        padding: 1rem;
        min-height: 120px;
    }

    .video-mobile-container-dynamic {
        width: 100%;
        min-height: 100px;
    }

    .video-mobile-dropzone-pro {
        border: 2px dashed #fdcb6e;
        border-radius: 6px;
        padding: 1.5rem;
        text-align: center;
        background-color: #fff8e1;
        transition: all 0.2s ease;
        cursor: pointer;
        min-height: 100px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .video-mobile-dropzone-pro:hover {
        border-color: #e17055;
        background-color: #fef5e7;
    }

    .video-mobile-container-pro {
        text-align: center;
    }

    .video-mobile-wrapper {
        border-radius: 6px;
        overflow: hidden;
        background-color: #000;
        margin-bottom: 0.75rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .video-mobile-pro {
        width: 100%;
        height: 150px;
        object-fit: contain;
        background-color: #000;
    }

    .video-mobile-actions-pro {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .video-mobile-actions-pro .btn {
        font-size: 0.8rem;
        padding: 0.375rem 0.75rem;
    }

    @media (max-width: 768px) {
        .video-mobile-section-pro {
            padding: 1rem;
        }

        .video-mobile-upload-area-pro {
            padding: 0.75rem;
        }

        .video-mobile-dropzone-pro {
            padding: 1rem;
        }

        .video-mobile-pro {
            height: 120px;
        }

        .video-mobile-actions-pro {
            flex-direction: column;
            align-items: center;
        }

    .video-mobile-actions-pro .btn {
        width: 100%;
        max-width: 120px;
    }
}

/* Estilos básicos para el modal */
#modal-add-section .modal-dialog {
    margin: 1.75rem auto;
    max-height: calc(100vh - 3.5rem);
    overflow-y: auto;
}

/* ===== Estilos Quill Editor ===== */

.editor-container {
    background: #fff;
    border: 1px solid #e4e6ef;
    border-radius: 0.42rem;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
}

.ql-toolbar.ql-snow {
    background: #f3f6f9;
    border: none;
    border-bottom: 1px solid #e4e6ef;
    padding: 12px;
}

.ql-container.ql-snow {
    border: none;
    font-size: 14px;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.quill-editor {
    background: white;
}

.quill-editor .ql-editor {
    min-height: 300px;
    padding: 20px;
    line-height: 1.6;
}

.quill-editor .ql-editor.ql-blank::before {
    color: #b5b5c3;
    font-style: italic;
    left: 20px;
}

/* Botones de la toolbar */
.ql-toolbar.ql-snow .ql-picker-label,
.ql-toolbar.ql-snow button {
    transition: all 0.3s ease;
}

.ql-toolbar.ql-snow button:hover,
.ql-toolbar.ql-snow button:focus,
.ql-toolbar.ql-snow .ql-picker-label:hover,
.ql-toolbar.ql-snow .ql-picker-label.ql-active {
    color: #3699ff !important;
}

.ql-toolbar.ql-snow button.ql-active {
    color: #3699ff !important;
}

.ql-toolbar.ql-snow button.ql-active .ql-stroke {
    stroke: #3699ff !important;
}

.ql-toolbar.ql-snow button.ql-active .ql-fill {
    fill: #3699ff !important;
}

/* Selectores (size, color, etc.) */
.ql-snow .ql-picker {
    color: #3f4254;
}

.ql-snow .ql-picker-label {
    border: 1px solid transparent;
    padding: 5px 8px;
    border-radius: 4px;
}

.ql-snow .ql-picker-label:hover {
    background: rgba(54, 153, 255, 0.1);
    border-color: rgba(54, 153, 255, 0.2);
}

/* ===== Selector de colores ===== */

.ql-snow .ql-picker-options {
    background: #fff;
    border: 1px solid #e4e6ef;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    border-radius: 6px;
    padding: 8px;
    max-height: 400px;
    overflow-y: auto;
}

.ql-snow .ql-color-picker .ql-picker-options {
    width: 300px !important;
    padding: 12px;
}

.ql-snow .ql-color-picker .ql-picker-item {
    width: 28px !important;
    height: 28px !important;
    border: 2px solid transparent;
    border-radius: 4px;
    margin: 3px;
    transition: all 0.2s ease;
}

.ql-snow .ql-color-picker .ql-picker-item:hover {
    border-color: #3699ff;
    transform: scale(1.15);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.ql-snow .ql-color-picker .ql-picker-item.ql-selected {
    border-color: #3699ff;
    box-shadow: 0 0 0 3px rgba(54, 153, 255, 0.2);
}

.ql-snow .ql-color-picker .ql-picker-label {
    padding: 4px 8px;
}

/* Indicador de color actual en el botón */
.ql-snow .ql-color-picker .ql-picker-label svg {
    width: 18px;
    height: 18px;
}

.ql-snow .ql-picker-item:hover {
    background: #f3f6f9;
}

.ql-snow .ql-picker-item.ql-selected {
    background: rgba(54, 153, 255, 0.1);
    color: #3699ff;
}

/* ===== Picker Color ===== */
.ql-snow .ql-picker-options::-webkit-scrollbar {
    width: 6px;
}

.ql-snow .ql-picker-options::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.ql-snow .ql-picker-options::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.ql-snow .ql-picker-options::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* ===== Formato de texto ===== */

/* Negrita */
.ql-snow .ql-editor strong {
    font-weight: 700;
}

/* Itálica */
.ql-snow .ql-editor em {
    font-style: italic;
}

/* Subrayado */
.ql-snow .ql-editor u {
    text-decoration: underline;
}

/* Tamaños de texto */
.ql-snow .ql-editor .ql-size-small {
    font-size: 0.75em;
}

.ql-snow .ql-editor .ql-size-large {
    font-size: 1.5em;
}

.ql-snow .ql-editor .ql-size-huge {
    font-size: 2.5em;
}

/* Alineación */
.ql-snow .ql-editor .ql-align-center {
    text-align: center;
}

.ql-snow .ql-editor .ql-align-right {
    text-align: right;
}

.ql-snow .ql-editor .ql-align-justify {
    text-align: justify;
}
.device-selector .btn {
    display: flex;
    align-items: center;
    gap: 5px;
}

.device-indicator {
    padding: 8px 12px;
    border-radius: 4px 4px 0 0;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-bottom: none;
}

.device-indicator.desktop-mode {
    background: #e3f2fd;
    border-color: #2196f3;
}

.device-indicator.mobile-mode {
    background: #fff3e0;
    border-color: #ff9800;
}

.quill-editor[data-device="mobile"] .ql-editor {
    font-size: 12px;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .ql-toolbar.ql-snow {
        padding: 8px;
    }
   
    .quill-editor .ql-editor {
        min-height: 200px;
        padding: 15px;
    }
    
    .ql-snow .ql-color-picker .ql-picker-options {
        width: 250px !important;
    }
    
    .ql-snow .ql-color-picker .ql-picker-item {
        width: 24px !important;
        height: 24px !important;
        margin: 2px;
    }
}

</style>