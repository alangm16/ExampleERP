<style>
    .seccion-row {
        background-color: #FAFBFC !important;
        border-left: 2px solid #E4E6EF !important;
        transition: all 0.15s ease;
    }

    .seccion-row:hover {
        background-color: #F5F8FA !important;
        border-left-color: #3699FF !important;
    }

    .rotate-90 {
        transform: rotate(90deg) !important;
    }

    .btn-clean {
        background: transparent !important;
        border: 1px solid transparent !important;
    }

    .btn-clean:hover {
        background-color: #F3F6F9 !important;
        border-color: #E4E6EF !important;
    }

    .w-6px {
        width: 6px !important;
    }

    .h-6px {
        height: 6px !important;
    }

    .w-8px {
        width: 8px !important;
    }

    .h-8px {
        height: 8px !important;
    }

    .rounded-circle {
        border-radius: 50% !important;
    }

    .transition-all {
        transition: all 0.2s ease !important;
    }

    .seccion-row td {
        padding-top: 1rem !important;
        padding-bottom: 1rem !important;
    }

    .table td {
        vertical-align: middle !important;
    }

    .proyecto-row td {
        vertical-align: middle !important;
    }

    .seccion-row td {
        vertical-align: middle !important;
    }

    .secciones-header {
        background-color: #F3F6F9 !important;
        border-left: 3px solid #3699FF !important;
    }

    .secciones-header td {
        padding: 0.75rem 1rem !important;
        border-top: 1px solid #E4E6EF !important;
    }

    .proyecto-draggable {
        transition: all 0.2s ease;
        border: 1px solid #e4e6ef;
    }

    .proyecto-draggable:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-color: #3699ff;
    }

    .ghost-item {
        opacity: 0.5;
        transform: rotate(2deg);
        background-color: #f8f9fa !important;
    }

    .chosen-item {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: scale(1.02);
        border-color: #3699ff !important;
    }

    .drag-handle {
        cursor: grab;
        padding: 8px;
        border-radius: 4px;
        transition: background-color 0.2s ease;
    }

    .drag-handle:hover {
        background-color: #f3f6f9;
    }

    .drag-handle:active {
        cursor: grabbing;
    }

    .fade-enter-active,
    .fade-leave-active {
        transition: opacity 0.3s;
    }

    .fade-enter,
    .fade-leave-to {
        opacity: 0;
    }

    .media-container {
        position: relative;
        width: 60px;
        height: 60px;
        overflow: hidden;
        border-radius: 6px;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .media-container img,
    .media-container video {
        transition: opacity 0.3s ease;
    }

    .media-container video:hover {
        transform: scale(1.05);
        transition: transform 0.2s ease;
    }

    /* Indicador de video */
    .media-container video::after {
        content: "▶";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: rgba(255, 255, 255, 0.8);
        font-size: 12px;
        pointer-events: none;
    }

    /* Etiqueta especial para "journal" / "diario" */
    .label-journal {
        color: #ed36c3 !important;
        background-color: #fde1f4 !important;
        border-color: #f7c4e7 !important;
    }
</style>

<div class="d-flex flex-column flex-column-fluid" id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <!-- begin: Header -->
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" id="vue-header">

            <!-- begin: Title and Search -->
            <div class="d-flex align-items-center flex-wrap flex-grow-1 mr-3">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-4">Proyectos</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

                <div class="d-flex align-items-center ml-auto ml-md-0">
                    <div class="input-group input-group-sm">
                        <input type="search" class="form-control" id="customSearch" placeholder="Buscar proyectos...">
                    </div>

                    <a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" id="btnBuscar" style="cursor: pointer;"> Buscar </a>
                </div>
            </div>
            <!-- end: Title and Search -->

            <!-- begin: Actions -->
            <div class="d-flex align-items-center">
                <button @click="toggle_modo_ordenar"
                    :class="modo_ordenar ? 'btn-success' : 'btn-light-primary'"
                    class="btn btn-sm mr-2"
                    data-toggle="tooltip"
                    :data-original-title="modo_ordenar ? 'Salir del modo ordenar' : 'Activar modo ordenar'">
                    <i :class="modo_ordenar ? 'fas fa-check' : 'fas fa-sort'"></i>
                    <span class="d-none d-sm-inline ml-1">
                        {{ modo_ordenar ? 'Guardar Orden' : 'Ordenar' }}
                    </span>
                </button>
                <button @click="crear_proyecto"
                    class="btn btn-primary btn-sm"
                    data-toggle="tooltip"
                    data-placement="top"
                    data-original-title="Crear nuevo proyecto">
                    <span class="d-none d-sm-inline ml-1">Nuevo proyecto</span>
                </button>
            </div>
            <!-- end: Actions -->

        </div>
        <!-- end: Header -->
    </div>

    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;" v-cloak>
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <div class="card-body">
                            <!--begin: Datatable-->
                            <div v-if="!modo_ordenar">
                                <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-proyectos">
                                    <thead>
                                        <tr>
                                            <th width="50px" class="text-center">Expandir</th>
                                            <th class="text-center">Imagen</th>
                                            <th>Título</th>
                                            <th>Autor</th>
                                            <!-- <th>Colección</th> -->
                                            <th>Etiquetas</th>
                                            <th>Idiomas</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="proyecto in proyectos">
                                            <tr class="proyecto-row" :key="proyecto.ID">
                                                <td class="text-center">
                                                    <button
                                                        @click="toggle_secciones(proyecto.ID)"
                                                        class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                        style="width: 30px; height: 30px; border-radius: 6px;">
                                                        <i class="fas fa-chevron-right text-muted transition-all"
                                                            :class="{ 'rotate-90': seccionesExpandidas[proyecto.ID] }"
                                                            style="font-size: 12px; transition: transform 0.2s ease;"></i>
                                                    </button>
                                                </td>
                                                <td class="text-center">
                                                    <div class="symbol symbol-60 symbol-sm flex-shrink-0 mx-auto">
                                                        <!-- Contenedor para imagen o video -->
                                                        <div v-if="!esVideo(proyecto.IMAGEN)" class="media-container">
                                                            <img
                                                                :ref="`img-${proyecto.ID}`"
                                                                style="display: none; width: 60px; height: 60px; object-fit: cover; border-radius: 6px;"
                                                                alt="Imagen del proyecto"
                                                                @load="$event.target.style.display = 'block'">
                                                        </div>
                                                        <div v-else class="media-container">
                                                            <video
                                                                :ref="`video-${proyecto.ID}`"
                                                                style="display: none; width: 60px; height: 60px; object-fit: cover; border-radius: 6px;"
                                                                muted
                                                                loop
                                                                @loadeddata="$event.target.style.display = 'block'"
                                                                @mouseenter="$event.target.play()"
                                                                @mouseleave="$event.target.pause()">
                                                                Tu navegador no soporta videos.
                                                            </video>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-dark-75 d-block font-size-lg">
                                                        {{ proyecto.TITULO }}
                                                    </span>
                                                </td>
                                                <td>{{ proyecto.AUTOR }}</td>
                                                <!-- <td>{{ proyecto.NOMBRE_COLECCION }}</td> -->
                                                 <!-- ToDo: Ajustar colores a los de Clever (render_etiquetas y render_idiomas) -->
                                                <td v-html="render_etiquetas(proyecto.ETIQUETAS)"></td>
                                                <td v-html="render_idiomas(proyecto.IDIOMAS)"></td>
                                                <td class="text-center">
                                                    <div class="btn-group dropdown">
                                                        <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                                                        <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                            <a @click="editar_proyecto(proyecto.ID)" class="dropdown-item">Editar</a>
                                                            <a @click="eliminar_proyecto(proyecto.ID)" class="dropdown-item">Eliminar</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a @click="agregar_seccion(proyecto.ID)" class="dropdown-item">Editar / Agregar secciones</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- begin::Secciones -->
                                            <template v-if="seccionesExpandidas[proyecto.ID] && proyecto.SECCIONES && proyecto.SECCIONES.length > 0">
                                                <!-- Header de secciones -->
                                                <tr class="secciones-header">
                                                    <td class="text-center">
                                                        <i class="fas fa-layer-group text-primary" style="font-size: 14px;"></i>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="text-primary font-size-sm font-weight-bold">Tipo</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-primary font-size-sm font-weight-bold">Contenido de la Sección</span>
                                                    </td>
                                                    <td colspan="3">
                                                        <span class="text-primary font-size-sm font-weight-bold">Detalles y Fecha</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="text-primary font-size-sm font-weight-bold">Estado</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="text-primary font-size-sm font-weight-bold">Acciones</span>
                                                    </td>
                                                </tr>

                                                <!-- Secciones -->
                                                <tr v-for="seccion in proyecto.SECCIONES"
                                                    :key="`seccion-${seccion.id}`"
                                                    class="seccion-row">
                                                    <td></td>
                                                    <td class="text-center">
                                                        <div class="d-flex align-items-center justify-content-center mx-auto"
                                                            style="width: 40px; height: 40px; background-color: #F8F9FA; border-radius: 8px; border: 1px solid #E4E6EF;">
                                                            <div class="w-6px h-6px rounded-circle bg-primary"></div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            <span class="text-dark-75 font-weight-600 font-size-base mb-1">
                                                                {{ getSeccionTitulo(seccion.TIPO) }}
                                                            </span>
                                                            <span class="text-muted font-weight-400 font-size-sm">
                                                                Orden: {{ seccion.ORDEN }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td colspan="3">
                                                        <div class="d-flex flex-column">
                                                            <div class="text-dark-50 font-weight-normal mb-2" style="line-height: 1.5;">
                                                                {{ truncate_text(seccion.CONTENIDO, 120) }}
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="text-muted font-size-sm">
                                                                    <i class="fas fa-clock mr-1" style="font-size: 11px;"></i>
                                                                    {{ formatearFecha(seccion.FECHA_CREACION) }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            <span class="w-8px h-8px rounded-circle mr-2"
                                                                :class="render_estado_seccion(seccion.ACTIVO) ? 'bg-success' : 'bg-danger'"></span>
                                                            <span class="text-muted font-size-sm font-weight-500">
                                                                {{ render_estado_seccion(seccion.ACTIVO) ? 'Activo' : 'Inactivo' }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="btn-group dropdown">
                                                            <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                                                            <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                                <a @click="eliminar_seccion(seccion.ID)" class="dropdown-item">Eliminar</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                            <!-- end::Secciones -->
                                        </template>
                                    </tbody>
                                </table>
                                <!--end: Datatable-->
                            </div>

                            <div v-else>
                                <div class="alert alert-info d-flex align-items-center">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    <span>Arrastra los elementos para cambiar su orden. Haz clic en "Guardar Orden" cuando termines.</span>
                                </div>
                                <draggable
                                    v-model="proyectos"
                                    @start="inicio_drag"
                                    @end="final_drag"
                                    :animation="200"
                                    ghost-class="ghost-item"
                                    chosen-class="chosen-item"
                                    handle=".drag-handle">

                                    <div v-for="(proyecto, index) in proyectos"
                                        :key="proyecto.ID"
                                        class="card card-custom mb-3 proyecto-draggable">
                                        <div class="card-body d-flex align-items-center p-4">
                                            <div class="drag-handle mr-4" style="cursor: grab;">
                                                <i class="fas fa-grip-vertical text-muted" style="font-size: 18px;"></i>
                                            </div>

                                            <div class="mr-4">
                                                <span class="label label-lg label-light-primary label-inline">
                                                    #{{ index + 1 }}
                                                </span>
                                            </div>

                                            <!-- Imagen/Video -->
                                            <div class="symbol symbol-60 mr-4">
                                                <div v-if="!esVideo(proyecto.IMAGEN)" class="media-container">
                                                    <img
                                                        :ref="`img-${proyecto.ID}`"
                                                        style="display: none; width: 60px; height: 60px; object-fit: cover; border-radius: 6px;"
                                                        alt="Imagen del proyecto"
                                                        @load="$event.target.style.display = 'block'">
                                                </div>
                                                <div v-else class="media-container">
                                                    <video
                                                        :ref="`video-${proyecto.ID}`"
                                                        style="display: none; width: 60px; height: 60px; object-fit: cover; border-radius: 6px;"
                                                        muted
                                                        loop
                                                        @loadeddata="$event.target.style.display = 'block'"
                                                        @mouseenter="$event.target.play()"
                                                        @mouseleave="$event.target.pause()">
                                                        Tu navegador no soporta videos.
                                                    </video>
                                                </div>
                                            </div>

                                            <!-- Información del proyecto -->
                                            <div class="flex-grow-1">
                                                <div class="d-flex flex-column">
                                                    <h6 class="text-dark-75 font-weight-bolder mb-2">
                                                        {{ proyecto.TITULO }}
                                                    </h6>
                                                    <div class="d-flex align-items-center">
                                                        <span class="text-muted mr-4">
                                                            <i class="fas fa-user mr-1"></i>
                                                            {{ proyecto.AUTOR }}
                                                        </span>
                                                        <span class="text-muted">
                                                            <i class="fas fa-layer-group mr-1"></i>
                                                            {{ proyecto.TOTAL_SECCIONES || 0 }} secciones
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Estado/Etiquetas -->
                                            <div class="d-flex align-items-center">
                                                <div v-html="render_etiquetas(proyecto.ETIQUETAS)" class="mr-3"></div>
                                                <div v-html="render_idiomas(proyecto.IDIOMAS)"></div>
                                            </div>
                                        </div>
                                    </div>
                                </draggable>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::Entry-->
        </div>
    </div>
</div>