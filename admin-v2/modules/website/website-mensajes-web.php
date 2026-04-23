
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
    
    <!-- BEGIN: Header con filtros - movido dentro de vue-content -->
    <div class="subheader py-2 py-lg-4 subheader-solid" style="background-color: #f7f8fa;">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <div class="d-flex align-items-center flex-wrap mr-1">
                    <h6 class="text-dark mt-2 mb-2 mr-5">Mensajes de contacto</h6>
                    <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                    <!-- BEGIN: Filtros de búsqueda -->
                    <div class="d-flex align-items-center">
                        <div class="ml-5" style="width: 275px;">
                            <div class="input-group input-group-sm input-group-solid">
                                <input type="text" v-model="filtro" @input="buscarConDelay" v-on:keyup.enter="buscar" id="kt_subheader_search_form" placeholder="Busca por nombre y email" class="form-control">
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <span class="svg-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"></rect>
                                                    <path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                    <path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
                                                </g>
                                            </svg>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="ml-2 btn-group">
                            <button class="btn btn-primary font-weight-bold btn-sm dropdown-toggle" type="button" id="dropdownFiltros" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-filter icon-sm"></i>
                                Filtros
                            </button>
                            <div class="dropdown-menu dropdown-menu-md" aria-labelledby="dropdownFiltros">
                                <div class="px-8 py-8" @click.stop>
                                    <div class="form-group mb-0">
                                        <label class="form-label">Filtrar por origen</label>
                                        <select class="form-control" v-model="filtro_origen" @change="aplicar_filtro_origen()" @click.stop>
                                            <option value="">Todos los orígenes</option>
                                            <option v-for="origen in origenes" :key="origen.ORIGEN" :value="origen.ORIGEN">
                                                {{ origen.ORIGEN }}
                                            </option>
                                        </select>
                                    </div>
                                    
                                    <div class="d-flex justify-content-end pt-4">
                                        <button type="button" @click="limpiar_filtros()" class="btn btn-light btn-sm mr-2">Limpiar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END: Filtros de búsqueda -->
                </div>
            </div>
        </div>
    </div>
    <!-- END: Header con filtros -->
    
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-productos">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Telefono</th>
                                    <th>Origen</th>
                                    <th>Fecha de creación</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="mensajes_filtrados.length > 0">
                                    <tr role="row" class="odd" v-for="mensaje in mensajes_filtrados">
                                        <td>
                                            {{ mensaje.ID }}
                                        </td>
                                        <td>
                                            {{ mensaje.NOMBRE }}
                                        </td>
                                        <td>
                                            {{ mensaje.EMAIL }}
                                        </td>
                                        <td>
                                            {{ mensaje.TELEFONO }}
                                        </td>
                                        <td>
                                            {{ mensaje.ORIGEN }}
                                        </td>
                                        <td>
                                            {{ mensaje.FECHA_CREACION }}
                                        </td>
                                        <td>
                                            <div class="btn-group dropdown">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item" @click="verMensaje(mensaje)">Ver mensaje</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                        <div v-if="mensajes_filtrados.length > 0" class="col-12">
                            <!--begin::Pagination-->
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">

                                    <div class="ml-2 my-auto">
                                        Ver
                                    </div>
                                    <div class="mr-6 my-auto ml-3">
                                        <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid mr-3" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
                                            <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                        </select>
                                    </div>

                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> anterior
                                    </a>

                                    <span class="text-muted ml-20 mr-20 mt-3">Pagina {{pagina_actual}} de {{total_de_paginas}}</span>

                                    <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
                                        siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
                                </div>
                            </div>
                            <!--end:: Pagination-->
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    
    <!-- Modal para ver mensaje -->
    <div class="modal fade" id="modalVerMensaje" tabindex="-1" role="dialog" aria-labelledby="modalVerMensajeLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalVerMensajeLabel">Mensaje de contacto</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div v-if="mensajeSeleccionado">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Nombre:</strong> {{ mensajeSeleccionado.NOMBRE }}
                            </div>
                            <div class="col-md-6">
                                <strong>Email:</strong> {{ mensajeSeleccionado.EMAIL }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Teléfono:</strong> {{ mensajeSeleccionado.TELEFONO }}
                            </div>
                            <div class="col-md-6">
                                <strong>Origen:</strong> {{ mensajeSeleccionado.ORIGEN }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <strong>Fecha:</strong> {{ mensajeSeleccionado.FECHA_CREACION }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <strong>Mensaje:</strong>
                                <div class="mt-2 p-3" style="background-color: #f8f9fa; border-radius: 5px; border-left: 4px solid #007bff;">
                                    <div v-html="mensajeSeleccionado.MENSAJE"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    
</div>