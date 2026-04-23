<div class="d-flex flex-column flex-column-fluid" id="vue-app">
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" id="vue-header">
            <div class="d-flex align-items-center flex-wrap flex-grow-1 mr-3">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-4">Nueva Colección</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
            </div>

            <div v-if="modo_edicion" class="d-flex align-items-center">
                <span class="badge badge-light-warning font-weight-bold py-2 px-3 mr-3">
                    <i class="fas fa-edit mr-2"></i>
                    Modo Edición
                </span>
                <div v-if="form.NOMBRE" class="text-muted font-size-sm">
                    <i class="fas fa-folder mr-1"></i>
                    Editando: <strong class="text-dark">{{ form.NOMBRE }}</strong>
                </div>
            </div>

            <div>
                <button
                    @click="modo_edicion ? editar_coleccion() : guardar_coleccion()"
                    class="btn btn-primary font-size-sm px-3 py-2 d-flex align-items-center justify-content-center"
                    data-toggle="tooltip"
                    data-placement="top"
                    :title="modo_edicion ? 'Editar colección' : 'Guardar colección'">
                    <span class="d-none d-sm-inline">{{ modo_edicion ? 'Editar colección' : 'Guardar colección' }}</span>
                </button>
            </div>
        </div>
    </div>

    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;" id="vue-content" v-cloak>
        <div v-if="modo_edicion" class="container-fluid mb-4">
            <div class="alert alert-custom alert-light-primary fade show mb-0" role="alert">
                <div class="alert-icon">
                    <i class="flaticon-information"></i>
                </div>
                <div class="alert-text">
                    <strong>Modo Edición Activo:</strong>
                    Está modificando la colección
                    <div v-if="form.TRADUCCIONES && Object.keys(form.TRADUCCIONES).length > 0" class="font-weight-bold">
                        "{{ form.TRADUCCIONES[Object.keys(form.TRADUCCIONES)[0]].NOMBRE }}"
                    </div>
                    <span v-else class="font-weight-bold">seleccionada</span>.
                    Los cambios se aplicarán al guardar.
                </div>
            </div>
        </div>

        <div class="d-flex flex-column-fluid">
            <div class="container-fluid">
                <!--begin::Card -->
                <div class="card card-custom">
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <div class="card-body">
                            <!-- begin::Form -->
                            <form>
                                <!-- begin::Imagenes -->
                                <div class="form-group row">
                                    <div class="col-12">
                                        <label class="form-label">Imagen de la Colección</label>
                                        <div class="text-center">
                                            <div class="image-input image-input-outline" id="imagen"
                                                style="background-image: url(assets/media/clever/no-image.png)">
                                                <div class="image-input-wrapper imagen-preview" id="image-wrapper-principal"
                                                    :style="form.IMAGEN ? 'background-image: url(' + ruta_a_imagen(form.IMAGEN) + '); background-size: cover; background-position: center;' : ''"></div>
                                                <label @click="button_quitar_imagen = false"
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                    data-action="change" data-toggle="tooltip" title="Cambiar imagen">
                                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                                    <input type="file" name="imagen" accept=".png, .jpg, .jpeg, .webp" @change="handle_image_upload">
                                                    <input type="hidden" name="imagen_remove">
                                                </label>
                                                <span v-if="button_quitar_imagen || form.IMAGEN" @click="remove_image"
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                    data-action="cancel" data-toggle="tooltip" title="Eliminar imagen">
                                                    <i class="ki ki-bold-close icon-xs text-muted"></i>
                                                </span>
                                                <span v-if="button_quitar_imagen || form.IMAGEN" @click="remove_image"
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                    data-action="remove" data-toggle="tooltip" title="Eliminar imagen">
                                                    <i class="ki ki-bold-close icon-xs text-muted"></i>
                                                </span>
                                            </div>
                                            <div class="form-text text-muted mt-2">
                                                Formatos permitidos: PNG, JPG, JPEG, WEBP. Tamaño máximo: 5MB
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end::Imagenes -->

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
                                                <!-- ToDo: Descomentar esto si se quiere mostrar, pero ajustar colores a los de Clever -->
                                                <!-- <div class="alert alert-custom alert-light-info mb-4">
                                                    <div class="alert-icon">
                                                        <i class="flaticon-information"></i>
                                                    </div>
                                                    <div class="alert-text">
                                                        <strong>Seleccione los idiomas disponibles para esta colección.</strong><br>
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

                                                <div v-if="idioma && obtener_nombre_idioma(idioma) && form.TRADUCCIONES[idioma]" v-cloak>
                                                    <div class="form-group row">
                                                        <div class="col-lg-6">
                                                            <label class="form-label">Nombre <span class="text-danger">*</span></label>
                                                            <input type="text"
                                                                class="form-control form-control-lg"
                                                                :placeholder="'Ingrese el nombre de la colección en ' + obtener_nombre_idioma(idioma)"
                                                                v-model="form.TRADUCCIONES[idioma].NOMBRE"
                                                                @input="actualizar_permalink_especifico(idioma)"
                                                                v-if="form.TRADUCCIONES[idioma]">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label class="form-label">Permalink</label>
                                                            <input
                                                                type="text"
                                                                class="form-control form-control-lg"
                                                                :placeholder="'Generado automáticamente desde el título'"
                                                                readonly
                                                                :value="form.TRADUCCIONES[idioma].PERMALINK">
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="form-label">Descripción <span class="text-danger">*</span></label>
                                                        <textarea class="form-control"
                                                            rows="6"
                                                            :placeholder="'Ingrese la descripción detallada en ' + obtener_nombre_idioma(idioma)"
                                                            v-model="form.TRADUCCIONES[idioma].DESCRIPCION"></textarea>
                                                    </div>

                                                    <!-- ToDo: Descomentar esto si se quiere mostrar, pero ajustar colores a los de Clever -->
                                                    <!-- <div class="alert alert-custom alert-light-info">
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