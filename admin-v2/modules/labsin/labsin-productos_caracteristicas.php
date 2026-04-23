<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Características de productos</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm">
                        <input v-model="busqueda" type="text" placeholder="Buscar características" class="form-control" @keyup.enter="buscar_caracteristicas">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-search"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <a @click="buscar_caracteristicas()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> Buscar </a>
            </div>
            <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_de_resultados}} resultados</span>
        </div>
        <div class="d-flex align-items-center">
            <a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nueva característica" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> Nueva característica </a>
        </div>
    </div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <table id="datatable-caracteristicas" class="table table-separate table-head-custom table-checkable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Característica</th>
                                    <th>Descripción</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="c in caracteristicas">
                                    <tr role="row" class="odd">
                                        <td>{{c.ID}}</td>
                                        <td>{{c.CARACTERISTICA}}</td>
                                        <td>{{c.DESCRIPCION}}</td>
                                        <td>
                                            <span v-if="c.ARCHIVADO == 0" class="label label-lg label-light-success label-inline">Activo</span>
                                            <span v-else class="label label-lg label-light-danger label-inline">Inactivo</span>
                                        </td>
                                        <td>
                                            <div class="btn-group dropdown">
                                                <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                                                <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                    <a class="dropdown-item" @click="show_modal_editar(c.ID);">Editar</a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item" @click="eliminar_registro(c.ID)">Eliminar</a>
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
        </div>
    </div>
</div>
<!-- FIN: Cuerpo de la vista -->

<!-- INICIA: Modal para editar e insertar características -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Nueva característica</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label> Característica <span class="text-danger">*</span></label>
                    <input v-model="obj_caracteristica.CARACTERISTICA" type="text" placeholder="Nombre de la característica" class="form-control">
                </div>
                <div class="form-group">
                    <label> Descripción </label>
                    <input v-model="obj_caracteristica.DESCRIPCION" type="text" placeholder="Descripción de la característica" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                <button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>
<!-- FIN: Modal para editar e insertar características -->

<script src="labsin-productos_caracteristicas.js"></script>
