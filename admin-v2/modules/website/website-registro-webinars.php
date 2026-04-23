<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                Registro en Webinar
            </h5>
        </div>
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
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
                                    <th>Fecha de creación</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="mensajes.length > 0">
                                    <tr role="row" class="odd" v-for="mensaje in mensajes">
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
                                            {{ mensaje.FECHA_CREACION }}
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                        <div class="col-12">
                            <!--begin::Pagination-->
                            <div v-if="total_de_resultados > 0" class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual == 1) ? 'disabled' : ''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual - 1)" v-bind:class="(pagina_actual == 1) ? 'disabled' : ''" class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                    </a>
                                    <span class="text-muted ml-20 mr-20 mt-5">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>
                                    <a @click="mover_pagina(pagina_actual + 1)" v-bind:class="(pagina_actual == total_de_paginas) ? 'disabled' : ''" class="btn btn-sm btn-light mr-2 my-1">
                                        Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual == total_de_paginas) ? 'disabled' : ''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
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
</div>