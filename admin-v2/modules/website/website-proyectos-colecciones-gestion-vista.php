<style>
    .btn-pill {
        border-radius: 50px !important;
    }

    .language-selector .dropdown-menu {
        min-width: 200px;
    }

    .language-selector .dropdown-item:hover {
        background-color: #f8f9fa;
    }

    .language-selector .dropdown-item.active {
        background-color: #e3f2fd;
        color: #1976d2;
    }

    .fade-transition {
        transition: all 0.3s ease;
    }

    #datatable-colecciones td,
    #datatable-colecciones th {
        text-align: center;
        vertical-align: middle;
    }
</style>

<div class="d-flex flex-column flex-column-fluid">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="vue-header">
        <!-- begin: Header -->
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" id="vue-header">

            <!-- begin: Title and Search -->
            <div class="d-flex align-items-center flex-wrap flex-grow-1 mr-3">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-4">Colecciones</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

                <div class="d-flex align-items-center ml-auto ml-md-0" style="min-width: 280px;">
                    <div class="input-group input-group-sm">
                        <input type="search" class="form-control" id="customSearch" placeholder="Buscar colecciones...">
                    </div>
                    <a href="#" class="btn btn-primary btn-sm ml-2" id="btnBuscar" data-toggle="tooltip" data-placement="top" data-original-title="Buscar colecciones">Buscar</a>
                </div>
            </div>
            <!-- end: Title and Search -->

            <!-- begin: Actions -->
            <div class="d-flex align-items-center">
                <div class="dropdown mr-3" v-if="idiomasDisponibles.length > 1">
                    <button class="btn btn-light-primary btn-sm dropdown-toggle" type="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-globe mr-1"></i>
                        <span class="d-none d-sm-inline">{{ idiomaActual.toUpperCase() }}</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <h6 class="dropdown-header">
                            <i class="fas fa-language mr-1"></i>
                            Seleccionar idioma
                        </h6>
                        <div class="dropdown-divider"></div>
                        <button
                            v-for="idioma in idiomasDisponibles"
                            :key="idioma"
                            @click="cambiar_idioma(idioma)"
                            :class="['dropdown-item', 'd-flex', 'align-items-center', idiomaActual === idioma ? 'active' : '']"
                            type="button">
                            <i :class="['fas', 'fa-check', 'mr-2', idiomaActual === idioma ? 'text-primary' : 'invisible']"></i>
                            <span>{{ obtener_nombre_idioma(idioma) }}</span>
                            <span class="badge badge-light ml-auto">{{ idioma.toUpperCase() }}</span>
                        </button>
                    </div>
                </div>
                <button @click="crear_coleccion"
                    class="btn btn-primary btn-sm"
                    data-toggle="tooltip"
                    data-placement="top"
                    data-original-title="Crear nueva colección">
                    <span class="d-none d-sm-inline ml-1">Nueva colección</span>
                </button>
            </div>
            <!-- end: Actions -->

        </div>
        <!-- end: Header -->
    </div>

    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;" id="vue-content" v-cloak>
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <div class="card-body">
                            <!--begin: Datatable-->
                            <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-colecciones">
                                <thead>
                                    <tr>
                                        <th class="text-center">Imagen</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Idiomas</th>
                                        <th class="text-center">Estatus</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="coleccion in colecciones" class="text-center">
                                        <tr :key="coleccion.ID">
                                            <td class="text-center">
                                                <div class="symbol symbol-60 symbol-sm flex-shrink-0 mx-auto">
                                                    <img :src="ruta_a_imagen(coleccion.IMAGEN)" alt="Sin imágen">
                                                </div>
                                            </td>
                                            <td>
                                                <a :href="'/admin-v2/colecciones/' + coleccion.ID" class="text-dark">
                                                    {{ obtener_traduccion(coleccion, 'NOMBRE') }}
                                                </a>
                                            </td>
                                            <td v-html="truncar_texto(obtener_traduccion(coleccion, 'DESCRIPCION'), 100)"></td>
                                            <td v-html="render_idiomas(coleccion.IDIOMAS)"></td>
                                            <td class="text-center">
                                                <button @click="cambiar_estatus_coleccion(coleccion.ID, coleccion.ACTIVO != 1)"
                                                    :disabled="coleccion.cambiandoEstado"
                                                    :class="['btn', 'btn-sm', 'btn-pill', 'fade-transition', coleccion.ACTIVO == 1 ? 'btn-success' : 'btn-outline-danger']">
                                                    <i v-if="!coleccion.cambiandoEstado"
                                                        :class="['fas', coleccion.ACTIVO == 1 ? 'fa-check-circle' : 'fa-times-circle']"></i>
                                                    <div v-else class="spinner-border spinner-border-sm" role="status"></div>
                                                    <span class="ml-1">{{ coleccion.ACTIVO == 1 ? 'Activo' : 'Inactivo' }}</span>
                                                </button>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group dropdown">
                                                    <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                                                    <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                        <a @click="editar_coleccion(coleccion.ID)" class="dropdown-item">Editar</a>
                                                        <div class="dropdown-divider"></div>
                                                        <a @click="agregar_proyecto(coleccion.ID)" class="dropdown-item">Agregar Proyecto</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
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