<?php /* Vista CRUD Lotes - TBL_LABSIN_LOTES */ ?>
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-app-subheader" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Lotes</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" v-model="busqueda" v-on:keyup.enter="buscar()" placeholder="Buscar código de lote o fecha">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-search"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="ml-2 btn-group">
                    <button class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-filter icon-sm"></i>
                        Filtros
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
                        <form class="px-8 py-8">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Fecha de caducidad desde</label>
                                        <input type="date" v-model="fecha_desde" class="form-control form-control-sm form-control-solid">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Fecha de caducidad hasta</label>
                                        <input type="date" v-model="fecha_hasta" class="form-control form-control-sm form-control-solid">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="buscar()">Buscar</a>
            </div>
            <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_de_resultados}} resultados</span>
        </div>
        <div class="d-flex align-items-center">
            <a @click="show_modal_insertar()" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo lote"> Nuevo lote </a>
        </div>
    </div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-app" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-lotes">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Código lote</th>
                                    <th>Fecha caducidad</th>
                                    <th>Temperatura recepción</th>
                                    <th>Fecha ingreso</th>
                                    <th>Requisición</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="l in lotes" :key="l.ID" role="row" class="odd">
                                    <td>{{l.ID}}</td>
                                    <td>{{l.CODIGO_LOTE}}</td>
                                    <td>{{l.FECHA_CADUCIDAD}}</td>
                                    <td>{{l.TEMPERATURA_RECEPCION}}</td>
                                    <td>{{l.FECHA_INGRESO}}</td>
                                    <td>{{l.FOLIO_REQUISICION}}</td>
                                    <td>
                                        <div class="btn-group dropdown">
                                            <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                                            <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                            <a class="dropdown-item" @click="ver_detalle(l.ID);">Ver detalles</a>
                                                <a class="dropdown-item" @click="show_modal_editar(l)">Editar</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" @click="eliminar_lote(l.ID)">Eliminar</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" @click="show_modal_entrada(l)">Entrada</a>
                                                <div class="dropdown-divider"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <a class="btn btn-icon btn-sm btn-light mr-2 my-1" @click="mover_pagina(1)" :class="(pagina_actual==1)?'disabled':''">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a class="btn btn-sm btn-light mr-2 my-1" @click="mover_pagina(pagina_actual-1)" :class="(pagina_actual==1)?'disabled':''">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior </a>
                                    <span class="text-muted ml-20 mr-20 mt-5">Página {{pagina_actual}} de {{total_de_paginas}}</span>
                                    <a class="btn btn-sm btn-light mr-2 my-1" @click="mover_pagina(pagina_actual+1)" :class="(pagina_actual==total_de_paginas)?'disabled':''"> Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a class="btn btn-icon btn-sm btn-light mr-2 my-1" @click="mover_pagina(total_de_paginas)" :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para alta/edición de lote (fuera de #vue-app) -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="modal-titulo" class="modal-title">Nuevo lote</h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-6">
                            <label>Código lote <span class="text-danger">*</span></label>
                            <input v-model="obj_lote.CODIGO_LOTE" type="text" class="form-control" placeholder="Código de lote">
                        </div>
                        <div class="form-group col-6">
                            <label>Fecha caducidad</label>
                            <input v-model="obj_lote.FECHA_CADUCIDAD" type="date" class="form-control">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6">
                            <label>Temperatura recepción</label>
                            <input v-model="obj_lote.TEMPERATURA_RECEPCION" type="number" step="0.01" class="form-control" placeholder="Ej. 4.5">
                        </div>
                        <div class="form-group col-6">
                            <label>Fecha ingreso</label>
                            <input v-model="obj_lote.FECHA_INGRESO" type="datetime-local" class="form-control">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-12">
                            <label>Requisición</label>
                            <select v-model="obj_lote.REQUISICION_ID" class="form-control">
                                <option value="">Sin requisición</option>
                                <option v-for="r in requisiciones" :value="r.ID_REQUISICION">{{r.FOLIO}}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                    <button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>
<!-- Modal para registrar entradas de productos a lote -->
<div id="vue-modal-entrada-lote" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar entrada de productos</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 30%">Producto</th>
                            <th style="width: 20%">Almacén</th>
                            <th style="width: 15%">Existencias</th>
                            <th style="width: 15%">Costo</th>
                            <th style="width: 10%"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(entrada, idx) in entradas_lote" :key="idx">
                            <td>
                                <input type="text" class="form-control" v-model="entrada.busqueda_producto" @input="buscar_producto(idx)" placeholder="Buscar por nombre o SKU">
                                <div v-if="entrada.productos_disponibles.length > 0" class="list-group position-absolute w-100" style="z-index: 10;">
                                    <button type="button" class="list-group-item list-group-item-action" v-for="prod in entrada.productos_disponibles" @click="seleccionar_producto(idx, prod)">
                                        {{prod.NOMBRE}} ({{prod.SKU}})
                                    </button>
                                </div>
                                <div v-if="entrada.producto_seleccionado">
                                    <span class="badge badge-primary">{{entrada.producto_seleccionado.NOMBRE}} ({{entrada.producto_seleccionado.SKU}})</span>
                                </div>
                            </td>
                            <td>
                                <select class="form-control" v-model="entrada.id_almacen">
                                    <option value="">Selecciona almacén</option>
                                    <option v-for="alm in almacenes_disponibles" :value="alm.ID">{{alm.NOMBRE}}</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" class="form-control" v-model="entrada.existencias" min="0" step="0.0001">
                            </td>
                            <td>
                                <input type="number" class="form-control" v-model="entrada.costo" min="0" step="0.0001">
                            </td>
                            <td>
                                <button class="btn btn-light-primary btn-sm" @click="eliminar_fila_entrada(idx)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <button class="btn btn-light-primary btn-sm" @click="agregar_fila_entrada()">Agregar producto</button>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                <button @click="guardar_entradas_lote()" type="button" class="btn btn-primary font-weight-bold">Guardar entradas</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para ver detalles del lote -->
<div id="vue-modal-detalle-lote" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del lote</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="font-weight-bold">Ficha técnica</h6>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item p-1"><strong>Código lote:</strong> {{detalle_lote.CODIGO_LOTE}}</li>
                            <li class="list-group-item p-1"><strong>Fecha caducidad:</strong> {{detalle_lote.FECHA_CADUCIDAD}}</li>
                            <li class="list-group-item p-1"><strong>Temperatura recepción:</strong> {{detalle_lote.TEMPERATURA_RECEPCION}}</li>
                            <li class="list-group-item p-1"><strong>Fecha ingreso:</strong> {{detalle_lote.FECHA_INGRESO}}</li>
                            <li class="list-group-item p-1"><strong>Requisición:</strong> {{detalle_lote.FOLIO_REQUISICION}}</li>
                        </ul>
                    </div>
                </div>
                <hr>
                <h6 class="font-weight-bold mb-2">Productos del lote</h6>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>SKU</th>
                            <th>Almacén</th>
                            <th>Existencias</th>
                            <th>Costo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="prod in productos_lote" :key="prod.ID">
                            <td>{{prod.NOMBRE_PRODUCTO}}</td>
                            <td>{{prod.SKU}}</td>
                            <td>{{prod.NOMBRE_ALMACEN}}</td>
                            <td>{{prod.EXISTENCIAS}}</td>
                            <td>{{prod.COSTO}}</td>
                        </tr>
                        <tr v-if="productos_lote.length === 0">
                            <td colspan="5" class="text-center">No hay productos registrados para este lote.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
            </div>
        </div>
    </div>
</div>
