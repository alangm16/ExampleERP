<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Requisiciones</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" v-model="busqueda" v-on:keyup.enter="buscar()"
                            placeholder="Buscar requisiciones">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-search"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="ml-2 btn-group">
                    <button class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle" type="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-filter icon-sm"></i>
                        Filtros
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
                        <form class="px-8 py-8">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Estado</label>
                                        <select v-model="filtro_estado"
                                            class="form-control form-control-sm form-control-solid">
                                            <option value="">Todos</option>
                                            <option value="pendiente">Pendiente</option>
                                            <option value="aprobada">Aprobada</option>
                                            <option value="recibida">Recibida</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Proveedor</label>
                                        <select v-model="filtro_proveedor"
                                            class="form-control form-control-sm form-control-solid">
                                            <option value="">Todos</option>
                                            <option v-for="proveedor in proveedores" :value="proveedor.ID_PROVEEDOR">
                                                {{proveedor.NOMBRE}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Fecha desde</label>
                                        <input type="date" v-model="fecha_desde"
                                            class="form-control form-control-sm form-control-solid">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Fecha hasta</label>
                                        <input type="date" v-model="fecha_hasta"
                                            class="form-control form-control-sm form-control-solid">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3"
                    @click="buscar()">Buscar</a>
            </div>
            <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_de_resultados}}
                resultados</span>
        </div>
        <div class="d-flex align-items-center">
            <a @click="show_modal_insertar()" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2"
                data-toggle="tooltip" data-placement="top" data-original-title="Nueva requisición"> Nueva requisición
            </a>
        </div>
    </div>
</div>
<!-- FIN: Subheader de la vista -->
<!-- INICIA: Cuerpo de la vista -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid"
    style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <table id="datatable-requisiciones"
                            class="table table-separate table-head-custom table-checkable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Folio</th>
                                    <th>Fecha creación</th>
                                    <th>Fecha comprometida</th>
                                    <th>Fecha requerida</th>
                                    <th>Solicitante</th>
                                    <th>Proveedor</th>
                                    <th>Departamento</th>
                                    <th>Prioridad</th>
                                    <th>Estado</th>
                                    <th class="text-center" style="width: 170px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="r in requisiciones_filtradas">
                                    <tr>
                                        <td>{{r.ID_REQUISICION}}</td>
                                        <td>{{r.FOLIO}}</td>
                                        <td>{{r.FechaCreacion}}</td>
                                        <td>{{r.FechaComprometidaProveedor}}</td>
                                        <td>{{r.Fecha}}</td>
                                        <td>{{r.SOLICITANTE}}</td>
                                        <td>{{r.PROVEEDOR}}</td>
                                        <td>{{r.DEPARTAMENTO}}</td>
                                        <td>
                                            <span v-if="r.PRIORIDAD == 'Alta'"
                                                class="label label-lg label-light-danger label-inline">Alta</span>
                                            <span v-else-if="r.PRIORIDAD == 'Media'"
                                                class="label label-lg label-light-warning label-inline">Media</span>
                                            <span v-else
                                                class="label label-lg label-light-primary label-inline">Baja</span>
                                        </td>
                                        <td>
                                            <span v-if="r.ESTADO == 'pendiente'"
                                                class="label label-lg label-light-warning label-inline">Pendiente</span>
                                            <span v-else-if="r.ESTADO == 'aprobada'"
                                                class="label label-lg label-light-success label-inline">Aprobada</span>
                                            <span v-else-if="r.ESTADO == 'revisada'"
                                                 class="label label-lg label-light-danger label-inline">Revisada</span>
                                            <span v-else-if="r.ESTADO == 'entrega_parcial'" class="label label-lg label-light-info label-inline">
                                                Entrega parcial
                                            </span>
                                            <span v-else
                                                class="label label-lg label-light-info label-inline">Recibida</span>
                                        </td>
                                        <!-- ACCIONES -->
                                        <td class="text-center">
                                            <div class="dropdown dropdown-inline">
                                                <button
                                                    class="btn btn-sm btn-light-primary font-weight-bold dropdown-toggle"
                                                    type="button" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right dropdown-animado"
                                                    style="min-width: 14rem;">
                                                    <a class="dropdown-item" @click="abrir_modal_agregar(r)">
                                                        Agregar productos
                                                    </a>
                                                    <a class="dropdown-item" @click="abrir_modal_ver_requisicion(r)">
                                                        Ver requisición
                                                    </a>

                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item" @click="aprobar(r)"
                                                        v-if="r.ESTADO=='pendiente'">
                                                        Aprobar
                                                    </a>


                                                    <a class="dropdown-item text-danger"
                                                        v-if="r.ESTADO !== 'aprobada' && r.ESTADO !== 'recibida'"
                                                        @click="eliminar(r)">Eliminar</a>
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
<!-- INICIA: Modal para editar e insertar requisiciones -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    class="modal fade show" aria-modal="true">
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Nueva requisición</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label> Departamento </label>
                            <select v-model="obj_requisicion.DEPARTAMENTO" class="form-control">
                                <option value="">Seleccione departamento</option>
                                <option value="Laboratorio Químico">Laboratorio Químico</option>
                                <option value="Laboratorio Microbiológico">Laboratorio Microbiológico</option>
                                <option value="Control de Calidad">Control de Calidad</option>
                                <option value="Investigación">Investigación</option>
                                <option value="Mantenimiento">Mantenimiento</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label> Prioridad </label>
                            <select v-model="obj_requisicion.PRIORIDAD" class="form-control">
                                <option value="">Seleccione prioridad</option>
                                <option value="Alta">Alta</option>
                                <option value="Media">Media</option>
                                <option value="Baja">Baja</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-6" style="display:none;">
                        <label> Folio</label>
                        <input v-model="obj_requisicion.FOLIO_UNICO" type="text" class="form-control"
                            placeholder="Folio único de la requisición">
                    </div>
                    <div class="form-group col-6">
                        <label> Proveedor <span class="text-danger">*</span></label>
                        <select v-model="obj_requisicion.ID_PROVEEDOR" class="form-control">
                            <option value="">Seleccione proveedor</option>
                            <option v-for="proveedor in proveedores" :value="proveedor.ID_PROVEEDOR">
                                {{proveedor.NOMBRE}}</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label> Observaciones </label>
                    <textarea v-model="obj_requisicion.OBSERVACIONES" placeholder="Observaciones adicionales"
                        class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label> Fecha requerida </label>
                    <input v-model="obj_requisicion.FECHA_REQUERIDA" type="date" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal"
                    class="btn btn-light-primary font-weight-bold">Cerrar</button>
                <button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>
<!-- FIN: Modal para editar e insertar requisiciones -->
<!-- INICIA: Modal para ver detalles -->
<div id="vue-modal-detalles" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    class="modal fade show" aria-modal="true">
    <div role="document" class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles de la requisición</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Información general</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Número:</strong></td>
                                <td>{{detalle_seleccionado.NUMERO_REQUISICION}}</td>
                            </tr>
                            <tr>
                                <td><strong>Fecha:</strong></td>
                                <td>{{detalle_seleccionado.FECHA_SOLICITUD}}</td>
                            </tr>
                            <tr>
                                <td><strong>Solicitante:</strong></td>
                                <td>{{detalle_seleccionado.SOLICITANTE}}</td>
                            </tr>
                            <tr>
                                <td><strong>Departamento:</strong></td>
                                <td>{{detalle_seleccionado.DEPARTAMENTO}}</td>
                            </tr>
                            <tr>
                                <td><strong>Prioridad:</strong></td>
                                <td>{{detalle_seleccionado.PRIORIDAD}}</td>
                            </tr>
                            <tr>
                                <td><strong>Estado:</strong></td>
                                <td>{{detalle_seleccionado.ESTADO}}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Observaciones</h6>
                        <p>{{detalle_seleccionado.OBSERVACIONES || 'Sin observaciones'}}</p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Productos solicitados</h6>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Unidad</th>
                                    <th>Precio unitario</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="item in detalle_seleccionado.items">
                                    <tr>
                                        <td>{{item.PRODUCTO_NOMBRE}}</td>
                                        <td>{{item.CANTIDAD}}</td>
                                        <td>{{item.UNIDAD_MEDIDA}}</td>
                                        <td>${{item.PRECIO_UNITARIO}}</td>
                                        <td>${{item.TOTAL}}</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal"
                    class="btn btn-light-primary font-weight-bold">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<!-- FIN: Modal para ver detalles -->

<!-- MODAL: Agregar productos -->
<div class="modal fade" id="vue-modal-agregar-articulos" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog w-100 h-100 m-0" role="document" style="max-width:100%; height:100%; padding:20px;">
        <div id="app-agregar" data-app class="modal-content h-100 d-flex flex-column" style="border-radius:8px;">
            <!-- ENCABEZADO -->
            <div class="modal-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                <div class="w-100">
                    <br>
                    <h3 class="font-weight-bold mb-2">Agregar productos</h3>
                    <br><br>
                    <div class="d-flex flex-wrap align-items-center">
                        <div class="mr-4 mb-1">
                            <span class="text-muted">Requisición Folio:</span>
                            <strong class="text-dark h5 mb-0">{{ requisicion.FOLIO || '—' }}</strong>
                        </div>
                        <div class="mb-1">
                            <span class="text-muted">Proveedor:</span>
                            <strong class="text-dark h5 mb-0">{{ proveedor_texto || '—' }}</strong>
                            <span v-if="!requisicion.ID_PROVEEDOR" class="badge badge-warning ml-2">Sin ID de
                                proveedor</span>
                        </div>
                    </div>
                </div>
                <button type="button" class="close ml-md-3 mt-2 mt-md-0" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <!-- CUERPO -->
            <div class="modal-body pt-2 flex-grow-1 d-flex flex-column">
                <!-- BUSCADOR -->
                <div class="row align-items-center mb-2">
                    <div class="col-md-6">
                        <label class="font-weight-bold mb-1">Buscar producto</label>
                        <div class="input-group input-group-sm">
                            <input v-model.trim="q" @keyup.enter="buscar()" type="text" class="form-control"
                                placeholder="Ej: Reactivo XXX, 750-ABC, MED-123">
                            <div class="input-group-append">
                                <button class="btn btn-primary" @click="buscar()">Buscar</button>
                            </div>
                        </div>
                        <small class="text-muted">Mostrando productos del proveedor seleccionado.</small>
                    </div>
                    <div class="col-md-2">
                        <v-autocomplete id="categoria" v-model="categoria" :items="categorias" item-text="NOMBRE"
                            item-value="ID" outlined dense clearable placeholder="Filtro por categoria" hide-details
                            class="mt-0 pt-0 autocomplete-custom-small"></v-autocomplete>
                    </div>
                    <div class="col-md-4 text-md-right mt-2 mt-md-0">
                        <div>
                            <small class="text-muted">
                                Resultados: {{ total_de_resultados }} · Página {{ pagina_actual }} /
                                {{ total_de_paginas }}
                            </small>
                        </div>
                    </div>
                </div>
                <!-- CONTENIDO PRINCIPAL -->
                <div class="row flex-grow-1">
                    <!-- IZQUIERDA -->
                    <div class="col-md-7 mb-4 mb-md-0 d-flex flex-column">
                        <div class="card flex-grow-1">
                            <div class="card-header py-2">
                                <h6 class="mb-0">Productos del proveedor</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive" style="height:100%; max-height:100%; overflow:auto;">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th style="width: 30%">Nombre</th>
                                                <th style="width: 12%">Categoría</th>
                                                <th style="width: 10%">Unidad</th>
                                                <th style="width: 15%">Código catálogo</th>
                                                <th style="width: 18%">Existencias actuales</th>
                                                <th class="text-center" style="width: 15%">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="cargando">
                                                <td colspan="6" class="text-center py-4">Cargando productos…</td>
                                            </tr>
                                            <tr v-else-if="productos.length === 0">
                                                <td colspan="6" class="text-center py-4">Sin resultados</td>
                                            </tr>
                                            <tr v-for="p in productos" :key="p.ID_PRODUCTO">
                                                <td class="align-middle">
                                                    <div class="font-weight-600">{{ p.NOMBRE }}</div>
                                                    <small class="text-muted">SKU: {{ p.SKU || '—' }}</small>
                                                </td>
                                                <td class="align-middle">{{ p.CATEGORIA_NOMBRE || '—' }}</td>
                                                <td class="align-middle">{{ p.UNIDAD_MEDIDA || '—' }}</td>
                                                <td class="align-middle">{{ p.CODIGO_CATALOGO || '—' }}</td>
                                                <td class="align-middle">
                                                    <span v-if="p.ALMACENES && p.ALMACENES.length > 0">
                                                        <div class="font-weight-bold text-primary">
                                                            Total: {{ p.EXISTENCIAS_TOTALES || 0 }}
                                                            {{ p.UNIDAD_MEDIDA }}
                                                        </div>
                                                        <small class="text-muted" v-if="p.ALMACENES.length > 0">
                                                            <div v-for="alm in p.ALMACENES" :key="alm.ID" class="mb-1">
                                                                • {{ alm.NOMBRE }}: {{ alm.EXISTENCIAS }}
                                                                {{ p.UNIDAD_MEDIDA }}
                                                            </div>
                                                        </small>
                                                    </span>
                                                    <span v-else class="text-muted font-italic">Sin existencias</span>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <button class="btn btn-sm btn-light-primary"
                                                        @click="agregar(p)">Agregar</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-between align-items-center py-2">
                                <small class="text-muted">Total página: {{ productos.length }}</small>
                                <div>
                                    <button class="btn btn-light btn-sm mr-1" :disabled="pagina_actual<=1"
                                        @click="mover_pagina(pagina_actual-1)">Anterior</button>
                                    <button class="btn btn-light btn-sm" :disabled="pagina_actual>=total_de_paginas"
                                        @click="mover_pagina(pagina_actual+1)">Siguiente</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- DERECHA -->
                    <div class="col-md-5 d-flex flex-column">
                        <div class="card flex-grow-1">
                            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Resumen de agregados</h6>
                                <span class="badge badge-primary">{{ carrito.length }} ítem(s)</span>
                            </div>
                            <div class="card-body p-0">
                                <div v-if="carrito.length === 0" class="text-center py-5 text-muted">
                                    Aún no has agregado productos.
                                </div>
                                <ul v-else class="list-group list-group-flush">
                                    <li v-for="(item, idx) in carrito_paginado" :key="item.ID_PRODUCTO"
                                        class="list-group-item">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="font-weight-600">{{ item.NOMBRE }}</div>
                                                <small class="text-muted">Código: {{ item.CODIGO_CATALOGO || '—' }} ·
                                                    Unidad: {{ item.UNIDAD_MEDIDA || '—' }}</small>
                                                <div v-if="item.EXISTENCIAS_TOTALES !== undefined" class="mt-1">
                                                    <span class="badge badge-light-primary">
                                                        Existencia: {{ item.EXISTENCIAS_TOTALES || 0 }}
                                                        {{ item.UNIDAD_MEDIDA }}
                                                    </span>
                                                </div>
                                            </div>
                                            <button class="btn btn-icon btn-xs btn-light-danger"
                                                @click="quitar(idx + (pagina_carrito-1)*registros_carrito)"
                                                title="Quitar">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </div>
                                        <div class="mt-2 d-flex align-items-center">
                                            <label class="mb-0 mr-2">Cantidad</label>
                                            <input v-model.number="item.CANTIDAD"
                                                :step="step_por_unidad(item.UNIDAD_MEDIDA)" min="0" type="number"
                                                class="form-control form-control-sm" style="width: 120px;">
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <small class="text-muted">Total de líneas: {{ carrito.length }}</small>
                                <div v-if="total_paginas_carrito > 1">
                                    <button class="btn btn-light btn-sm mr-1" :disabled="pagina_carrito<=1"
                                        @click="pagina_carrito--">Anterior</button>
                                    <button class="btn btn-light btn-sm"
                                        :disabled="pagina_carrito>=total_paginas_carrito"
                                        @click="pagina_carrito++">Siguiente</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- row -->
            </div>
            <!-- FOOTER FIJO -->
            <div class="modal-footer border-top mt-auto bg-white" style="position: sticky; bottom: 0; z-index: 5;">
                <button class="btn btn-primary font-weight-bold" :disabled="carrito.length===0" @click="guardar()">
                    Guardar
                </button>
                <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>




<!-- MODAL: Ver requisición -->
<div class="modal fade" id="abrir_modal_ver_requisicion" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog w-100 h-100 m-0" role="document" style="max-width:100%; height:100%; padding:20px;">
        <div data-app class="modal-content h-100 d-flex flex-column overflow-auto" id="appVerRequisicion" style="border-radius:8px;">
            <!-- ENCABEZADO -->
            <div class="modal-header py-4 d-flex flex-column flex-md-row align-items-md-start justify-content-between">
                <div class="w-100">
                    <h2 class="font-weight-bold mb-3">Requisición</h2>
                    <div class="row text-muted">
                        <div class="col-md-4 mb-3">
                            <span class="d-block">Folio:</span>
                            <strong class="h5 text-dark">{{ requisicion.FOLIO || '—' }}</strong>
                        </div>
                        <div class="col-md-4 mb-3">
                            <span class="d-block">Proveedor:</span>
                            <strong class="h5 text-dark">{{ requisicion.PROVEEDOR || '—' }}</strong>
                        </div>
                        <div class="col-md-4 mb-3">
                            <span class="d-block">Solicitante:</span>
                            <strong class="h5 text-dark">{{ requisicion.SOLICITANTE || '—' }}</strong>
                        </div>
                        <div class="col-md-4 mb-3">
                            <span class="d-block">Departamento:</span>
                            <strong class="h5 text-dark">{{ requisicion.DEPARTAMENTO || '—' }}</strong>
                        </div>
                        <div class="col-md-4 mb-3">
                            <span class="d-block">Prioridad:</span>
                            <strong class="h5 text-dark">{{ requisicion.PRIORIDAD || '—' }}</strong>
                        </div>
                        <div class="col-md-4 mb-3">
                            <span class="d-block">Estado:</span>
                            <strong class="h5 text-dark">{{ requisicion.ESTADO || '—' }}</strong>
                        </div>
                        <!-- NUEVO BLOQUE: Fechas -->
                        <div class="col-md-12 mb-3">
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <span class="d-block">Fecha de creación:</span>
                                    <strong class="h5 text-dark">{{ requisicion.FechaCreacion || '—' }}</strong>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <span class="d-block">Fecha requerida:</span>
                                    <strong class="h5 text-dark">{{ requisicion.Fecha || '—' }}</strong>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <span class="d-block">Fecha comprometida proveedor:</span>

                                    <!-- Si no está en edición, muestra texto -->
                                    <strong v-if="!modoEdicion" class="h5 text-dark">
                                        {{ requisicion.FechaComprometidaProveedor || '—' }}
                                    </strong>

                                    <!-- Si está en modo edición, permite editar -->
                                    <input
                                        v-else
                                        type="date"
                                        class="form-control"
                                        v-model="requisicion.FechaComprometidaProveedor"
                                        @change="guardar_fecha_comprometida(requisicion)"
                                    />

                                    <small v-if="modoEdicion" class="text-muted">
                                        Al seleccionar una fecha se guardará automáticamente
                                    </small>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-4 mb-3" v-if="requisicion.TEMPERATURA">
                            <span class="d-block">Llegó temperatura:</span>
                            <strong class="h5 text-dark">{{ requisicion.TEMPERATURA }}°C</strong>
                        </div>
                    </div>
                </div>

                <!-- Botón cerrar y edición -->
                <div class="d-flex flex-column align-items-end">
                    <button type="button" class="close mb-3" data-dismiss="modal" aria-label="Cerrar"
                        style="font-size:1.8rem;">
                        <span aria-hidden="true">&times;</span>
                    </button>

                    <!--  Mostrar switch solo si la requisición NO está aprobada -->
                    <div class="d-flex align-items-center" 
                        v-if="!['aprobada', 'revisada', 'recibida', 'entrega_parcial'].includes(requisicion.ESTADO)"
                        >
                        <label class="switch mb-0">
                            <input type="checkbox" v-model="modoEdicion">
                            <span class="slider round"></span>
                        </label>
                        <span class="ml-3 font-weight-bold" style="font-size:1.1rem;">
                            {{ modoEdicion ? '✏️ Edición habilitada' : '🔒 Habilitar edición de productos' }}
                        </span>
                    </div>
                </div>


                <style>
                .switch {
                    position: relative;
                    display: inline-block;
                    width: 60px;
                    height: 34px;
                }

                .switch input {
                    opacity: 0;
                    width: 0;
                    height: 0;
                }

                .slider {
                    position: absolute;
                    cursor: pointer;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background-color: #ccc;
                    transition: .4s;
                    border-radius: 34px;
                }

                .slider:before {
                    position: absolute;
                    content: "";
                    height: 26px;
                    width: 26px;
                    left: 4px;
                    bottom: 4px;
                    background-color: white;
                    transition: .4s;
                    border-radius: 50%;
                }

                input:checked+.slider {
                    background-color: #007bff;
                }

                input:checked+.slider:before {
                    transform: translateX(26px);
                }
                </style>
            </div>

            <!-- CUERPO CON TABS -->
            <div class="modal-body flex-grow-1 d-flex flex-column pt-2">
                <!--  Tabs de navegación -->
                <ul class="nav nav-tabs mb-4" id="tabsRequisicion" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-general" data-toggle="tab" href="#vistaGeneral" role="tab"
                            aria-controls="vistaGeneral" aria-selected="true">
                            Vista general
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-revision" data-toggle="tab" href="#revisionPedidos" role="tab"
                            aria-controls="revisionPedidos" aria-selected="false">
                            Revisión de pedidos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-entrada" data-toggle="tab" href="#entradaPendiente" role="tab"
                            aria-controls="entradaPendiente" aria-selected="false">
                            Entrada 
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-seguimientos" data-toggle="tab" href="#seguimientos" role="tab"
                            aria-controls="seguimientos" aria-selected="false">
                            Seguimientos
                        </a>
                    </li>
                    <li class="nav-item" v-if="revisiones_parciales.length > 0">
                    <a class="nav-link" id="tab-revision-parcial" data-toggle="tab" href="#contenidoRevisionParcial" role="tab"
                        aria-controls="contenidoRevisionParcial" aria-selected="false">
                        Revisión parcial
                    </a>
                </li>

                <li class="nav-item" v-if="seguimientos_parciales.length > 0">
                    <a class="nav-link" id="tab-seguimientos-parcial" data-toggle="tab" href="#contenidoSeguimientosParcial"
                        role="tab" aria-controls="contenidoSeguimientosParcial" aria-selected="false">
                        Seguimientos parciales
                    </a>
                </li>       


                </ul>

                <!-- Contenido de los Tabs -->
                <div class="tab-content flex-grow-1" id="tabsRequisicionContent">
                    <!-- TAB 1: Vista general -->
                    <div class="tab-pane fade show active" id="vistaGeneral" role="tabpanel"
                        aria-labelledby="tab-general">
                        <h6 class="font-weight-bold mb-3 text-primary">Vista general</h6>

                        <!-- Barra de búsqueda -->
                        <label class="font-weight-bold mb-1">Buscar en productos</label>
                        <div class="row align-items-center mb-2">
                            <div class="col-md-12 d-flex align-items-center gap-2">
                                <div class="input-group input-group-sm" style="max-width:500px;">
                                    <input v-model.trim="busqueda" type="text" class="form-control"
                                        placeholder="Ej: reactivo, código, SKU...">
                                    <div class="input-group-append">
                                        <button class="btn btn-light" v-if="busqueda"
                                            @click="resetear_busqueda">✖</button>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <v-autocomplete ref="autocompleteCategoria" id="categoria" v-model="categoria"
                                        :items="categorias" item-text="NOMBRE" item-value="ID" outlined dense clearable
                                        placeholder="Filtro por categoria" hide-details
                                        class="mt-0 pt-0 autocomplete-custom-small"
                                        :menu-props="{ attach: true, offsetY: true, maxHeight: '260' }" return-object>
                                    </v-autocomplete>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">Escribe para filtrar automáticamente</small>

                        <!-- Tabla de productos -->
                        <div class="flex-grow-1 d-flex flex-column">
                            <div v-if="cargando" class="text-center py-4">Cargando productos...</div>
                            <div v-else-if="items.length === 0" class="text-center py-4 text-muted">
                                No hay productos en esta requisición.
                            </div>
                            <div v-else class="table-responsive flex-grow-1">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Producto</th>
                                            <th>SKU</th>
                                            <th>Categoría</th>
                                            <th>Código catálogo</th>
                                            <th>Existencias actuales</th>
                                            <th>Unidad</th>
                                            <th>Cantidad solicitada</th>
                                            <th>Cantidad recibida</th>
                                            <th v-if="modoEdicion" class="text-center">Opciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="it in items_paginados" :key="it.ID_ITEM">
                                            <td class="align-middle">{{ it.NOMBRE }}</td>
                                            <td class="align-middle">{{ it.SKU || '—' }}</td>
                                            <td class="align-middle">{{ it.CATEGORIA_NOMBRE || '—' }}</td>
                                            <td class="align-middle">{{ it.CODIGO_CATALOGO || '—' }}</td>
                                            <td class="align-middle">
                                                <span v-if="it.ALMACENES && it.ALMACENES.length > 0">
                                                    <div class="font-weight-bold text-primary">
                                                        Total: {{ it.EXISTENCIAS_TOTALES || 0 }} {{ it.UNIDAD_MEDIDA }}
                                                    </div>
                                                    <small class="text-muted" v-if="it.ALMACENES.length > 0">
                                                        <div v-for="alm in it.ALMACENES" :key="alm.ID" class="mb-1">
                                                            • {{ alm.NOMBRE }}: {{ alm.EXISTENCIAS }} {{ it.UNIDAD_MEDIDA }}
                                                        </div>
                                                    </small>
                                                </span>
                                                <span v-else class="text-muted font-italic">Sin existencias</span>
                                            </td>
                                            <td class="align-middle">{{ it.ABREVIATURA_UNIDAD || '—' }}</td>
                                            <td v-if="!modoEdicion" class="align-middle">{{ it.CANTIDAD_SOLICITADA }}
                                            </td>
                                            <td v-else class="align-middle">
                                                <input type="number" v-model.number="it.CANTIDAD_SOLICITADA"
                                                    class="form-control form-control-sm" min="0"
                                                    :step="step_por_unidad(it.ABREVIATURA_UNIDAD)">
                                            </td>
                                            <td class="align-middle">{{ it.CANTIDAD_RECIBIDA }}</td>
                                            <td v-if="modoEdicion" class="text-center align-middle">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                        data-toggle="dropdown">
                                                        Opciones
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="#"
                                                            @click.prevent="guardar_cantidad(it)">Guardar</a>
                                                        <a class="dropdown-item text-danger" href="#"
                                                            @click.prevent="pedir_confirmacion(it)">Eliminar</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- Paginación -->
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted">
                                        Página {{ pagina_actual }} de {{ total_paginas }} ({{ items_filtrados.length }}
                                        registros)
                                    </small>
                                    <div>
                                        <button class="btn btn-light btn-sm mr-1" :disabled="pagina_actual === 1"
                                            @click="cambiar_pagina(pagina_actual - 1)">« Anterior</button>
                                        <button class="btn btn-light btn-sm" :disabled="pagina_actual === total_paginas"
                                            @click="cambiar_pagina(pagina_actual + 1)">Siguiente »</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: Revisión de pedidos -->
                    <div class="tab-pane fade" id="revisionPedidos" role="tabpanel" aria-labelledby="tab-revision">
                        <h6 class="font-weight-bold mb-3 text-primary">Revisión de pedidos</h6>

                        <!-- Campo de temperatura -->
                        <div class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                            <label class="font-weight-bold mb-1">Temperatura de llegada (°C)</label>
                            <input v-model.number="temperatura_llegada"
                                    type="number"
                                    step="0.1"
                                    class="form-control bg-light"
                                    placeholder="Ej: 25.5"
                                    readonly>
                            <small class="text-muted">Temperatura registrada al momento de la recepción</small>
                            </div>
                        </div>
                        </div>


                        <!-- Barra de búsqueda -->
                        <div class="mb-3">
                            <label class="font-weight-bold mb-1">Buscar en productos</label>
                            <div class="input-group input-group-sm" style="max-width:500px;">
                                <input v-model.trim="busqueda" type="text" class="form-control"
                                    placeholder="Ej: reactivo, código, SKU...">
                                <div class="input-group-append">
                                    <button class="btn btn-light" v-if="busqueda" @click="resetear_busqueda">✖</button>
                                </div>
                            </div>
                            <small class="text-muted">Escribe para filtrar automáticamente</small>
                        </div>

                        <!-- TAB: Productos (solo lectura) -->
                        <div class="d-flex flex-column flex-grow-1">
                            <div v-if="cargando" class="text-center py-4">Cargando productos...</div>
                            <div v-else-if="items.length === 0" class="text-center py-4 text-muted">
                                No hay productos en esta requisición.
                            </div>
                            <div v-else class="table-responsive flex-grow-1">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>SKU</th>
                                            <th>Producto</th>
                                            <th>Cantidad solicitada</th>
                                            <th>Cantidad recibida</th>
                                            <th>Evaluación</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="it in items_paginados" :key="it.ID_ITEM">
                                            <td class="align-middle">{{ it.SKU || '—' }}</td>
                                            <td class="align-middle">{{ it.NOMBRE }}</td>
                                            <td class="align-middle text-center">{{ parseInt(it.CANTIDAD_SOLICITADA) }}
                                            </td>

                                            <td class="align-middle text-center">
                                                <input type="number" :value="parseInt(it.CANTIDAD_RECIBIDA)"
                                                    class="form-control form-control-sm text-center" readonly
                                                    style="background-color:#f9f9f9; cursor:not-allowed;">
                                            </td>

                                            <td class="align-middle" style="vertical-align: top;">
                                                <table class="w-100">
                                                    <tr>
                                                        <td>
                                                            <small class="d-block text-muted">Pedido completo</small>
                                                            <select v-model="it.PEDIDO_COMPLETO"
                                                                class="form-control form-control-sm" disabled
                                                                style="background-color:#f9f9f9; cursor:not-allowed;">
                                                                <option value="">—</option>
                                                                <option value="S">SÍ</option>
                                                                <option value="N">NO</option>
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <small class="d-block text-muted">Empaque buen
                                                                estado</small>
                                                            <select v-model="it.EMPAQUE_ESTADO"
                                                                class="form-control form-control-sm" disabled
                                                                style="background-color:#f9f9f9; cursor:not-allowed;">
                                                                <option value="">—</option>
                                                                <option value="S">SÍ</option>
                                                                <option value="N">NO</option>
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <small class="d-block text-muted">Fecha caducidad
                                                                adecuada</small>
                                                            <select v-model="it.FECHA_ADECUADA"
                                                                class="form-control form-control-sm" disabled
                                                                style="background-color:#f9f9f9; cursor:not-allowed;">
                                                                <option value="">—</option>
                                                                <option value="S">SÍ</option>
                                                                <option value="N">NO</option>
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <small class="d-block text-muted">Temperatura
                                                                adecuada</small>
                                                            <select v-model="it.TEMPERATURA_ADECUADA"
                                                                class="form-control form-control-sm" disabled
                                                                style="background-color:#f9f9f9; cursor:not-allowed;">
                                                                <option value="">—</option>
                                                                <option value="S">SÍ</option>
                                                                <option value="N">NO</option>
                                                            </select>
                                                        </td>
                                                    </tr>

                                                    <!-- Fila de observaciones (solo lectura) -->
                                                    <tr>
                                                        <td colspan="4" class="pt-2">
                                                            <small class="text-muted d-block">Observaciones del
                                                                producto</small>
                                                            <textarea v-model.trim="it.OBSERVACIONES"
                                                                class="form-control form-control-sm" rows="2" readonly
                                                                style="background-color:#f9f9f9; cursor:not-allowed; resize:none;"
                                                                placeholder="Sin observaciones registradas..."></textarea>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>



                    <!-- TAB 3: Entrada (pendiente) -->
                    <div class="tab-pane fade" id="entradaPendiente" role="tabpanel" aria-labelledby="tab-entrada">

                        <h6 class="font-weight-bold mb-3 text-primary">Entradas</h6>

                        <!-- SECCIÓN: ENTRADAS PRINCIPALES -->
                        <div class="card mb-4">
                            <div class="card-header font-weight-bold">Entradas principales</div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Producto</th>
                                                <th>SKU</th>
                                                <th>Cantidad recibida</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="it in entradas_principales" :key="it.ID_PRODUCTO">
                                                <td>{{ it.NOMBRE }}</td>
                                                <td>{{ it.SKU }}</td>
                                                <td class="text-center">{{ it.CANTIDAD_RECIBIDA }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                
                            </div>
                        </div>

                        <!-- SECCIÓN: ENTRADAS PARCIALES -->
                        <div class="card mb-4">
                            <div class="card-header font-weight-bold">Entradas parciales</div>
                            <div class="card-body p-0">

                                <div v-if="entradas_parciales.length === 0" class="p-3 text-muted">
                                    No hay entradas parciales registradas.
                                </div>

                                <div v-else>
                                    <div v-for="grupo in entradas_parciales" :key="grupo.grupo" class="mb-4">
                                        <div class="p-3 border-bottom font-weight-bold">
                                            Ronda parcial: {{ grupo.grupo }}
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-0">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Producto</th>
                                                        <th>SKU</th>
                                                        <th>Cantidad recibida</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="p in grupo.productos" :key="p.ID_PRODUCTO">
                                                        <td>{{ p.NOMBRE }}</td>
                                                        <td>{{ p.SKU }}</td>
                                                        <td class="text-center">{{ p.CANTIDAD_RECIBIDA }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    
                                    </div>

                                

                                </div>
                            </div>
                        </div>

                        <!-- SECCIÓN: SUMA POR PRODUCTO -->
                        <div class="card mb-4">
                            <div class="card-header font-weight-bold">Suma por producto</div>
                            <div class="card-body p-0">

                                <div v-if="suma_productos.length === 0" class="p-3 text-muted">
                                    No hay datos disponibles.
                                </div>

                                <div v-else class="table-responsive">
                                    <table class="table table-bordered mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Producto</th>
                                                <th>SKU</th>
                                                <th>Principal</th>
                                                <th>Parciales</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="p in suma_productos" :key="p.ID_PRODUCTO">
                                                <td>{{ p.NOMBRE }}</td>
                                                <td>{{ p.SKU }}</td>
                                                <td class="text-center">{{ p.principal }}</td>
                                                <td class="text-center">{{ p.parciales }}</td>
                                                <td class="text-center font-weight-bold">{{ p.total }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            

                            </div>
                        </div>

                    </div>



                    <!-- TAB 4: Seguimientos -->
                    <div class="tab-pane fade" id="seguimientos" role="tabpanel" aria-labelledby="tab-seguimientos">
                        <h6 class="font-weight-bold mb-3 text-primary">Sección C.1 - Lista de verificación para la recepción de Reactivos y consumibles </h6>

                        <div v-if="!datos_seguimiento || datos_seguimiento.length === 0" class="alert alert-secondary">
                            <i class="fas fa-info-circle mr-2"></i>
                            No hay datos de seguimiento registrados para esta requisición.
                        </div>

                        <div v-else>
                            <!-- Temperatura -->
                            <div class="mb-4" v-if="datos_seguimiento[0].TEMPERATURA">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6 class="font-weight-bold text-primary mb-2">
                                            <i class="fas fa-thermometer-half mr-2"></i>Temperatura de llegada
                                        </h6>
                                        <p class="h4 mb-0">{{ datos_seguimiento[0].TEMPERATURA }} °C</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Lista de verificación -->
                            <h6 class="font-weight-bold mb-3">Lista de verificación</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">¿Los Reactivos y consumibles son los solicitados?</p>
                                            <span class="badge" :class="datos_seguimiento[0].INSUMO_CORRECTO === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ datos_seguimiento[0].INSUMO_CORRECTO === 'S' ? 'SÍ' : datos_seguimiento[0].INSUMO_CORRECTO === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            Verifica que los productos recibidos coincidan con los especificados en la requisición, incluyendo marca, lote y presentación.
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Cantidad solicitada correcta</p>
                                            <span class="badge" :class="datos_seguimiento[0].CANTIDAD_CORRECTA === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ datos_seguimiento[0].CANTIDAD_CORRECTA === 'S' ? 'SÍ' : datos_seguimiento[0].CANTIDAD_CORRECTA === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            Confirma que la cantidad entregada sea igual a la cantidad solicitada, considerando unidades de medida y empaques.
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">¿Las presentaciones solicitadas son las correctas?</p>
                                            <span class="badge" :class="datos_seguimiento[0].PRESENTACION_ADECUADA === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ datos_seguimiento[0].PRESENTACION_ADECUADA === 'S' ? 'SÍ' : datos_seguimiento[0].PRESENTACION_ADECUADA === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            Asegura que los productos correspondan al volumen o peso indicado (por ejemplo, frascos de 500 mL o paquetes de 100 g).
                                        </small>
                                    </div>
                                </div>

                                <!-- <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Fecha de caducidad solicitada</p>
                                            <span class="badge" :class="datos_seguimiento[0].FECHA_CADUCIDAD_SOLICITADA === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ datos_seguimiento[0].FECHA_CADUCIDAD_SOLICITADA === 'S' ? 'SÍ' : datos_seguimiento[0].FECHA_CADUCIDAD_SOLICITADA === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                    </div>
                                </div> -->

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Transporte en condiciones de temperatura adecuada…</p>
                                            <span class="badge" :class="datos_seguimiento[0].TRANSPORTE_TEMPERATURA === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ datos_seguimiento[0].TRANSPORTE_TEMPERATURA === 'S' ? 'SÍ' : datos_seguimiento[0].TRANSPORTE_TEMPERATURA === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            Comprueba que el envío haya sido realizado bajo las condiciones térmicas requeridas (ambiente, refrigerado o congelado según el reactivo).
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Condiciones físicas en que se entrega el Reactivo y consumible son correctas</p>
                                            <span class="badge" :class="datos_seguimiento[0].CONDICIONES_FISICAS === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ datos_seguimiento[0].CONDICIONES_FISICAS === 'S' ? 'SÍ' : datos_seguimiento[0].CONDICIONES_FISICAS === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            Evalúa el estado físico del producto: sin fugas, rupturas, contaminación o deterioro visible del envase o material.
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Pedido completo</p>
                                            <span class="badge" :class="datos_seguimiento[0].PEDIDO_COMPLETO === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ datos_seguimiento[0].PEDIDO_COMPLETO === 'S' ? 'SÍ' : datos_seguimiento[0].PEDIDO_COMPLETO === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            Determina si todos los productos del pedido fueron entregados correctamente y sin faltantes.
                                        </small>
                                    </div>
                                </div>

                                <!-- <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Factura que corresponda a los Reactivos y consumibles recibidos</p>
                                            <span class="badge" :class="datos_seguimiento[0].FACTURA_CORRESPONDIENTE === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ datos_seguimiento[0].FACTURA_CORRESPONDIENTE === 'S' ? 'SÍ' : datos_seguimiento[0].FACTURA_CORRESPONDIENTE === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                    </div>
                                </div> -->
                            </div>


                            <!-- Observaciones generales / Seguimiento -->
                            <div class="mt-4" v-if="datos_seguimiento[0].OBSERVACIONES_GENERALES_SEGUIMIENTO">
                                <h6 class="font-weight-bold mb-2">Seguimiento</h6>
                                <div class="alert alert-primary">
                                    <p class="mb-0">{{ datos_seguimiento[0].OBSERVACIONES_GENERALES_SEGUIMIENTO }}</p>
                                </div>
                            </div>

                            <!-- Fecha y usuario de revisión -->
                            <div class="mt-4 text-muted">
                                <small>
                                    <i class="fas fa-calendar mr-1"></i>
                                    Fecha de revisión: {{ datos_seguimiento[0].FECHA_REVISION || '—' }}
                                </small>
                                <br>
                                <small v-if="datos_seguimiento[0].USUARIO_REVISION">
                                    <i class="fas fa-user mr-1"></i>
                                    Usuario: {{ datos_seguimiento[0].USUARIO_REVISION }}
                                </small>
                            </div>
                        </div>
                    </div>
                     
                     <!-- NUEVO TAB PRINCIPAL: Revisión parcial -->
                    <div class="tab-pane fade" id="contenidoRevisionParcial" role="tabpanel" aria-labelledby="tab-revision-parcial">

                        <h6 class="font-weight-bold mb-3 text-primary">Revisión de pedidos parciales</h6>

                        <div class="mb-4">
                            <label class="font-weight-bold">Seleccionar ronda parcial</label>
                            <select v-model="ronda_parcial_seleccionada" class="form-control" style="max-width:300px;">
                                <option disabled value="">Selecciona una ronda</option>
                                <option v-for="r in revisiones_parciales" :key="r.grupo" :value="r.grupo">
                                    Ronda {{ Number(r.ronda) + 1 }} (Grupo {{ r.grupo }})
                                </option>

                            </select>
                        </div>

                        <div v-if="revisiones_parciales.length === 0" class="alert alert-secondary">
                            No hay revisiones parciales registradas para esta requisición.
                        </div>

                        <div v-else-if="!ronda_parcial_seleccionada" class="alert alert-info">
                            Selecciona una ronda para ver su información.
                        </div>

                        <div v-else>
                            <h6 class="font-weight-bold mb-3 text-primary">Información de la ronda seleccionada</h6>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>SKU</th>
                                            <th>Producto</th>
                                            <th>Cantidad solicitada</th>
                                            <th>Cantidad recibida</th>
                                            <th>Evaluación</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="p in productos_ronda_filtrados" :key="p.ID_PRODUCTO">
                                            <td class="align-middle">{{ p.SKU || '—' }}</td>
                                            <td class="align-middle">{{ p.NOMBRE }}</td>
                                            <td class="align-middle text-center">{{ p.CANTIDAD_FALTANTE }}</td>
                                            <td class="align-middle text-center">{{ p.CANTIDAD_RECIBIDA }}</td>

                                            <td class="align-middle">
                                                <table class="w-100">
                                                    <tr>
                                                        <td>
                                                            <small class="d-block text-muted">Pedido completo</small>
                                                            <span>{{ p.PEDIDO_COMPLETO || '—' }}</span>
                                                        </td>
                                                        <td>
                                                            <small class="d-block text-muted">Empaque buen estado</small>
                                                            <span>{{ p.EMPAQUE_ESTADO || '—' }}</span>
                                                        </td>
                                                        <td>
                                                            <small class="d-block text-muted">Fecha adecuada</small>
                                                            <span>{{ p.FECHA_ADECUADA || '—' }}</span>
                                                        </td>
                                                        <td>
                                                            <small class="d-block text-muted">Temperatura adecuada</small>
                                                            <span>{{ p.TEMPERATURA_ADECUADA || '—' }}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4" class="pt-2">
                                                            <small class="text-muted d-block">Observaciones del producto</small>
                                                            <textarea class="form-control form-control-sm" rows="2" readonly
                                                                style="background-color:#f9f9f9; cursor:not-allowed; resize:none;">
                                                                {{ p.OBSERVACIONES || 'Sin observaciones registradas...' }}
                                                            </textarea>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                    <!-- NUEVO TAB PRINCIPAL: Seguimientos parciales -->
                    <div class="tab-pane fade" id="contenidoSeguimientosParcial" role="tabpanel"
                        aria-labelledby="tab-seguimientos-parcial">

                        <h6 class="font-weight-bold text-primary mb-4">Seguimientos parciales</h6>

                        <div class="mb-4">
                            <label class="font-weight-bold">Seleccionar ronda parcial</label>
                            <select v-model="ronda_seguimiento_seleccionada" class="form-control" style="max-width:300px;">
                                <option disabled value="">Selecciona una ronda</option>
                                <option v-for="r in seguimientos_parciales" :key="r.grupo" :value="r.grupo">
                                     Ronda {{ Number(r.ronda) + 1 }} (Grupo {{ r.grupo }})
                                </option>
                            </select>
                        </div>

                        <div v-if="seguimientos_parciales.length === 0" class="alert alert-secondary">
                            No hay seguimientos parciales registrados para esta requisición.
                        </div>

                        <div v-else-if="!ronda_seguimiento_seleccionada" class="alert alert-info">
                            Selecciona una ronda para ver su información.
                        </div>

                        <div v-else-if="seguimiento_ronda_actual">

                            <div class="mb-4" v-if="seguimiento_ronda_actual.TEMPERATURA">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6 class="font-weight-bold text-primary mb-2">Temperatura de llegada</h6>
                                        <p class="h4 mb-0">{{ seguimiento_ronda_actual.TEMPERATURA }} °C</p>
                                    </div>
                                </div>
                            </div>

                            <h6 class="font-weight-bold mb-3">Lista de verificación</h6>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">
                                                ¿Los Reactivos y consumibles son los solicitados?
                                            </p>
                                            <span class="badge"
                                                :class="seguimiento_ronda_actual.INSUMO_CORRECTO === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ seguimiento_ronda_actual.INSUMO_CORRECTO === 'S' ? 'SÍ' :
                                                seguimiento_ronda_actual.INSUMO_CORRECTO === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            Verifica que los productos recibidos coincidan con los especificados.
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Cantidad solicitada correcta</p>
                                            <span class="badge"
                                                :class="seguimiento_ronda_actual.CANTIDAD_CORRECTA === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ seguimiento_ronda_actual.CANTIDAD_CORRECTA === 'S' ? 'SÍ' :
                                                seguimiento_ronda_actual.CANTIDAD_CORRECTA === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            Confirma que la cantidad entregada sea la solicitada.
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Presentaciones correctas</p>
                                            <span class="badge"
                                                :class="seguimiento_ronda_actual.PRESENTACION_ADECUADA === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ seguimiento_ronda_actual.PRESENTACION_ADECUADA === 'S' ? 'SÍ' :
                                                seguimiento_ronda_actual.PRESENTACION_ADECUADA === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">
                                                Transporte en temperatura adecuada
                                            </p>
                                            <span class="badge"
                                                :class="seguimiento_ronda_actual.TRANSPORTE_TEMPERATURA === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ seguimiento_ronda_actual.TRANSPORTE_TEMPERATURA === 'S' ? 'SÍ' :
                                                seguimiento_ronda_actual.TRANSPORTE_TEMPERATURA === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Condiciones físicas adecuadas</p>
                                            <span class="badge"
                                                :class="seguimiento_ronda_actual.CONDICIONES_FISICAS === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ seguimiento_ronda_actual.CONDICIONES_FISICAS === 'S' ? 'SÍ' :
                                                seguimiento_ronda_actual.CONDICIONES_FISICAS === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 shadow-sm h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="mb-0 text-dark font-weight-bold">Pedido completo</p>
                                            <span class="badge"
                                                :class="seguimiento_ronda_actual.PEDIDO_COMPLETO === 'S' ? 'badge-success' : 'badge-danger'">
                                                {{ seguimiento_ronda_actual.PEDIDO_COMPLETO === 'S' ? 'SÍ' :
                                                seguimiento_ronda_actual.PEDIDO_COMPLETO === 'N' ? 'NO' : '—' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="mt-4" v-if="seguimiento_ronda_actual.OBSERVACIONES_GENERALES_SEGUIMIENTO">
                                <h6 class="font-weight-bold mb-2">Seguimiento</h6>
                                <div class="alert alert-primary">
                                    <p class="mb-0">{{ seguimiento_ronda_actual.OBSERVACIONES_GENERALES_SEGUIMIENTO }}</p>
                                </div>
                            </div>

                            <div class="mt-4 text-muted">
                                <small>Fecha de revisión: {{ seguimiento_ronda_actual.FECHA_REVISION || '—' }}</small>
                                <br>
                                <small v-if="seguimiento_ronda_actual.USUARIO_REVISION">
                                    Usuario: {{ seguimiento_ronda_actual.USUARIO_REVISION }}
                                </small>
                            </div>

                        </div>

                    </div>


                </div>
            </div>

            <!-- FOOTER FIJO -->
            <div class="modal-footer border-top mt-auto bg-white" style="position: sticky; bottom: 0; z-index: 5;">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    @click="mostrarImpresion()">Imprimir</button>
                <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
            </div>

            <!-- MODAL CONFIRMAR ELIMINAR -->
            <div class="modal fade" id="modal_confirmar_eliminar" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content text-center p-4">
                        <button type="button" class="close position-absolute" style="right:15px;top:10px;"
                            data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true" style="font-size: 2rem;">&times;</span>
                        </button>
                        <div class="mb-3">
                            <i class="fa fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="modal-title mb-2">
                            ¿Eliminar {{ item_a_eliminar?.NOMBRE || 'este producto' }}?
                        </h5>
                        <p>Estás a punto de eliminar este producto de la requisición. <br> Esta acción no se puede
                            deshacer.</p>
                        <div class="mt-4 d-flex justify-content-center gap-3">
                            <button type="button" class="btn btn-secondary mx-2" data-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-danger mx-2"
                                @click="confirmar_eliminacion">Eliminar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div aria-live="polite" aria-atomic="true" class="position-fixed" style="top: 20px; right: 20px; z-index: 9999;">
        <div id="toast_actualizado" class="toast" data-delay="2500">
            <div class="toast-body text-white" style="background-color:#004FD6;">
            Cantidad actualizada correctamente
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Impresión requisición -->
<div class="modal fade" id="visor_requisicion" tabindex="-1" role="dialog" aria-labelledby="modal-titulo"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 90%;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Vista previa de la requisición</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" style="background-color: none;">
                <iframe id="iframePreviewPDF" width="100%" height="500" frameborder="0"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    onclick="appModalRequisicion.descargar()">Descargar</button>
            </div>
        </div>
    </div>
</div>

<style>
.autocomplete-custom-small.v-text-field.v-text-field--outlined {
    font-size: 11px !important;
}

.autocomplete-custom-small .v-input__control {
    min-height: 32px !important;
    height: 32px !important;
}

.autocomplete-custom-small.v-text-field--outlined .v-input__slot {
    min-height: 32px !important;
    padding: 0 8px !important;
}

.autocomplete-custom-small .v-select__slot input {
    font-size: 11px !important;
    padding: 4px 0 !important;
}

.autocomplete-custom-small .v-select__selection {
    font-size: 11px !important;
    line-height: 24px !important;
}

.autocomplete-custom-small .v-label {
    font-size: 11px !important;
    top: 6px !important;
}

.autocomplete-custom-small .v-label--active {
    transform: translateY(-14px) scale(0.75) !important;
}

.autocomplete-custom-small .v-input__append-inner {
    margin-top: 4px !important;
    padding-left: 4px !important;
}

.autocomplete-custom-small .v-icon {
    font-size: 16px !important;
}

.v-menu__content .v-list-item {
    min-height: 32px !important;
    font-size: 11px !important;
}

.v-menu__content .v-list-item__title {
    font-size: 11px !important;
    line-height: 1.2 !important;
}

.v-menu__content .v-list-item__content {
    padding: 6px 0 !important;
}

.badge-light-primary {
    background-color: #e1f0ff;
    color: #3699ff;
    padding: 0.3rem 0.6rem;
    font-size: 0.85rem;
}
</style>

<style>
/* Ajustes de scroll interno para el modal de agregar productos */
#vue-modal-agregar-articulos .modal-dialog {
    max-width: 100% !important;
    height: 100% !important;
}

#vue-modal-agregar-articulos .modal-content {
    height: 100% !important;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    /* evita que desborde fuera del modal */
}

#vue-modal-agregar-articulos .modal-body {
    flex: 1 1 auto;
    overflow: auto;
    /* scroll interno del cuerpo */
}

#vue-modal-agregar-articulos .row.flex-grow-1 {
    min-height: 0;
    /* permite que los hijos con overflow funcionen */
}

#vue-modal-agregar-articulos .col-md-7 .card,
#vue-modal-agregar-articulos .col-md-5 .card {
    height: 100%;
    min-height: 0;
    display: flex;
    flex-direction: column;
}

#vue-modal-agregar-articulos .card-body {
    overflow: auto;
    /* scroll en tablas/listas largas dentro de las cards */
}
</style>


















<script src="labsin-requisiciones.js"></script>