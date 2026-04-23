<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                <i class="far fa-caret-square-left"></i>
            </a>
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestión de Reportes</h5>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
            <div v-if="vistaActual === 'reportes' || vistaActual === 'apelaciones'" class="d-flex align-items-center flex-wrap">
                <div class="mr-3" style="width: 200px;">
                    <select class="form-control form-control-sm" ref="selectTipoReporte">
                        <option value="">Todos los tipos</option>
                        <option value="comentario">Comentarios</option>
                        <option value="articulo">Artículos</option>
                        <option value="usuario">Usuarios</option>
                    </select>
                </div>
                <div class="mr-3">
                    <div class="input-daterange input-group input-group-sm">
                        <input type="date" class="form-control" v-model="filtroFechaDesde" placeholder="Desde" @change="aplicarFiltros">
                        <div class="input-group-append"><span class="input-group-text"><i class="la la-ellipsis-h"></i></span></div>
                        <input type="date" class="form-control" v-model="filtroFechaHasta" placeholder="Hasta" @change="aplicarFiltros">
                    </div>
                </div>
                <button class="btn btn-sm btn-primary mr-2" @click.prevent="aplicarFiltros">Filtrar</button>
                <button class="btn btn-sm btn-secondary" @click.prevent="limpiarFiltros">Limpiar</button>
            </div>
        </div>
        <div class="d-flex align-items-center"></div>
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header card-header-tabs-line">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-3x" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link" @click.prevent="cambiarVista('reportes')" :class="{ 'active': vistaActual === 'reportes' }" href="#">
                                    <span class="nav-text">Reportes</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" @click.prevent="cambiarVista('apelaciones')" :class="{ 'active': vistaActual === 'apelaciones' }" href="#">
                                    <span class="nav-text">Apelaciones</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card-body">
                    <div v-if="vistaActual === 'reportes'">
                        <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-reportes">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Fecha Reporte</th>
                                    <th>Motivo</th>
                                    <th>Contenido Reportado</th>
                                    <th>Usuario Reportado</th>
                                    <th>Usuario Reportante</th>
                                    <th>Artículo</th>
                                    <th>Nº Reportes</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div v-if="vistaActual === 'apelaciones'">
                        <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-apelaciones">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Fecha Apelación</th>
                                    <th>Contenido</th>
                                    <th>Usuario</th>
                                    <th>Artículo</th>
                                    <th>Nº Reportes</th>
                                    <th>Apelación</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>