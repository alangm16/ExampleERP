<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                <i class="far fa-caret-square-left"></i>
            </a>
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Insignias de verificación</h5>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
            <div class="d-flex align-items-center flex-wrap">
                <div class="input-group input-group-sm mr-3 mb-2" style="width: 240px;">
                    <input type="search" class="form-control" placeholder="Buscar por usuario o correo">
                    <div class="input-group-append">
                        <span class="input-group-text"><i class="la la-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Info-->
    </div>
</div>

<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-insignias" style="padding: 0px; position: relative; top: 15px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="card card-custom">
                <div class="card-header card-header-tabs-line flex-wrap border-0 pt-6 pb-0">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-3x">
                            <li class="nav-item">
                                <a href="javascript:;" class="nav-link" :class="{'active': tab_activo === 'solicitudes'}" @click="cambiar_tab('solicitudes')">
                                    <span class="nav-text">Solicitudes</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="javascript:;" class="nav-link" :class="{'active': tab_activo === 'verificados'}" @click="cambiar_tab('verificados')">
                                    <span class="nav-text">Usuarios verificados</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-separate table-hover table-head-custom table-checkable" id="tabla-solicitudes-insignia">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Fecha de solicitud</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="cargando">
                                    <td colspan="4" class="text-center">
                                        <div class="spinner spinner-sm spinner-primary"></div>
                                    </td>
                                </tr>
                                <tr v-else-if="listado_actual.length === 0">
                                    <td colspan="4">
                                        <div class="alert alert-custom alert-notice alert-light-primary fade show mb-0" role="alert">
                                            <div class="alert-icon"><i class="flaticon-information"></i></div>
                                            <div class="alert-text">
                                                <template v-if="tab_activo === 'solicitudes'">
                                                    No hay solicitudes de verificación en este momento.<br>
                                                    Cuando existan solicitudes las verás listadas aquí con sus acciones correspondientes.
                                                </template>
                                                <template v-else>
                                                    No hay usuarios verificados en este momento.<br>
                                                    Cuando existan usuarios verificados aparecerán listados aquí para administrar su insignia.
                                                </template>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <template v-else>
                                    <tr v-for="item in listado_actual" :key="item.ID">
                                        <td>
                                            <div class="font-weight-bolder text-dark">{{item.NOMBRE}}</div>
                                            <div class="text-muted">@{{item.USUARIO}} · {{item.EMAIL}}</div>
                                        </td>
                                        <td class="text-muted">{{formatear_fecha(fecha_registro(item))}}</td>
                                        <td>
                                            <span v-if="tab_activo === 'solicitudes'" class="label label-lg label-light-warning label-inline font-weight-bold">Pendiente</span>
                                            <span v-else class="label label-lg label-light-success label-inline font-weight-bold">Verificado</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group dropdown" v-if="tab_activo === 'solicitudes'">
                                                <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle">Acciones</button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="javascript:;" @click="confirmar_aceptar(item.ID)">Aceptar</a>
                                                    <a class="dropdown-item" href="javascript:;" @click="confirmar_rechazar(item.ID)">Rechazar</a>
                                                </div>
                                            </div>
                                            <div class="btn-group dropdown" v-else>
                                                <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle">Acciones</button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="javascript:;" @click="confirmar_quitar(item.ID)">Quitar insignia</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-5" v-if="!cargando">
                        <div class="text-muted">Mostrando {{listado_actual.length}} de {{total_de_registros_tab}} {{tab_activo === 'solicitudes' ? 'solicitudes' : 'usuarios'}}</div>
                        <div class="d-flex flex-wrap py-2 mr-3">
                            <a class="btn btn-icon btn-sm btn-light mr-2 my-1" :class="{'disabled': pagina_actual_tab === 1}" href="javascript:;" @click="mover_pagina(pagina_actual_tab - 1)">
                                <i class="ki ki-bold-arrow-back icon-xs"></i>
                            </a>
                            <a class="btn btn-sm btn-primary mr-2 my-1" href="javascript:;">{{pagina_actual_tab}}</a>
                            <a class="btn btn-icon btn-sm btn-light mr-2 my-1" :class="{'disabled': pagina_actual_tab === total_de_paginas_tab || total_de_paginas_tab === 0}" href="javascript:;" @click="mover_pagina(pagina_actual_tab + 1)">
                                <i class="ki ki-bold-arrow-next icon-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
