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
                                    <th>Folio</th>
                                    <th>Proveedor</th>
                                    <th class="text-center" style="width:170px;">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                <template v-for="r in requisiciones_filtradas" :key="r.ID_REQUISICION">

                                    <!-- FILA PRINCIPAL -->
                                    <tr>
                                        <td>{{ r.FOLIO }}</td>
                                        <td>{{ r.PROVEEDOR }}</td>
                                        

                                        <td class="text-center">
                                            <div class="dropdown dropdown-inline">
                                                <button
                                                    class="btn btn-sm btn-light-primary dropdown-toggle"
                                                    type="button"
                                                    data-toggle="dropdown">
                                                    Opciones
                                                </button>

                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                    style="min-width:14rem;">
                                                    <a class="dropdown-item"
                                                        @click="abrir_modal_ver_requisicion(r)">
                                                        Ver requisición
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <!-- FILA INCIDENCIAS -->
                                    <tr v-if="incidencias[r.ID_REQUISICION]">
                                        <!-- Incidencias solo en Folio + Proveedor -->
                                        <td colspan="2">
                                            <table class="table table-bordered table-sm text-center tabla-incidencias mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Evaluación</th>
                                                        <th>Reactivos y consumibles correctos (presentación)</th>
                                                        <th>Cantidad entregada</th>
                                                        <th>Presentación Volumen / peso correcto</th>
                                                        <th>Transporte con temperatura adecuada</th>
                                                        <th>Estado del producto y envase</th>
                                                        <th>Entrega total sin faltantes</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <!-- EVALUACIÓN PRINCIPAL -->
                                                    <tr>
                                                        <td><strong>Evaluación 1</strong></td>

                                                        <td><span :class="incidencias[r.ID_REQUISICION].principal.INSUMO_CORRECTO === 'S' ? 'estado-si' : incidencias[r.ID_REQUISICION].principal.INSUMO_CORRECTO === 'N' ? 'estado-no' : 'estado-na'">
                                                            {{ incidencias[r.ID_REQUISICION].principal.INSUMO_CORRECTO === 'S' ? '✓' : incidencias[r.ID_REQUISICION].principal.INSUMO_CORRECTO === 'N' ? '✗' : '—' }}
                                                        </span></td>

                                                        <td><span :class="incidencias[r.ID_REQUISICION].principal.CANTIDAD_CORRECTA === 'S' ? 'estado-si' : incidencias[r.ID_REQUISICION].principal.CANTIDAD_CORRECTA === 'N' ? 'estado-no' : 'estado-na'">
                                                            {{ incidencias[r.ID_REQUISICION].principal.CANTIDAD_CORRECTA === 'S' ? '✓' : incidencias[r.ID_REQUISICION].principal.CANTIDAD_CORRECTA === 'N' ? '✗' : '—' }}
                                                        </span></td>

                                                        <td><span :class="incidencias[r.ID_REQUISICION].principal.PRESENTACION_ADECUADA === 'S' ? 'estado-si' : incidencias[r.ID_REQUISICION].principal.PRESENTACION_ADECUADA === 'N' ? 'estado-no' : 'estado-na'">
                                                            {{ incidencias[r.ID_REQUISICION].principal.PRESENTACION_ADECUADA === 'S' ? '✓' : incidencias[r.ID_REQUISICION].principal.PRESENTACION_ADECUADA === 'N' ? '✗' : '—' }}
                                                        </span></td>

                                                        <td><span :class="incidencias[r.ID_REQUISICION].principal.TRANSPORTE_TEMPERATURA === 'S' ? 'estado-si' : incidencias[r.ID_REQUISICION].principal.TRANSPORTE_TEMPERATURA === 'N' ? 'estado-no' : 'estado-na'">
                                                            {{ incidencias[r.ID_REQUISICION].principal.TRANSPORTE_TEMPERATURA === 'S' ? '✓' : incidencias[r.ID_REQUISICION].principal.TRANSPORTE_TEMPERATURA === 'N' ? '✗' : '—' }}
                                                        </span></td>

                                                        <td><span :class="incidencias[r.ID_REQUISICION].principal.CONDICIONES_FISICAS === 'S' ? 'estado-si' : incidencias[r.ID_REQUISICION].principal.CONDICIONES_FISICAS === 'N' ? 'estado-no' : 'estado-na'">
                                                            {{ incidencias[r.ID_REQUISICION].principal.CONDICIONES_FISICAS === 'S' ? '✓' : incidencias[r.ID_REQUISICION].principal.CONDICIONES_FISICAS === 'N' ? '✗' : '—' }}
                                                        </span></td>

                                                        <td><span :class="incidencias[r.ID_REQUISICION].principal.PEDIDO_COMPLETO === 'S' ? 'estado-si' : incidencias[r.ID_REQUISICION].principal.PEDIDO_COMPLETO === 'N' ? 'estado-no' : 'estado-na'">
                                                            {{ incidencias[r.ID_REQUISICION].principal.PEDIDO_COMPLETO === 'S' ? '✓' : incidencias[r.ID_REQUISICION].principal.PEDIDO_COMPLETO === 'N' ? '✗' : '—' }}
                                                        </span></td>
                                                    </tr>

                                                    <!-- PARCIALES -->
                                                    <tr v-for="p in incidencias[r.ID_REQUISICION].parciales" :key="p.ronda">
                                                        <td><strong>Evaluación {{ p.ronda + 1 }}</strong></td>
                                                        <td><span :class="p.INSUMO_CORRECTO === 'S' ? 'estado-si' : p.INSUMO_CORRECTO === 'N' ? 'estado-no' : 'estado-na'">{{ p.INSUMO_CORRECTO === 'S' ? '✓' : p.INSUMO_CORRECTO === 'N' ? '✗' : '—' }}</span></td>
                                                        <td><span :class="p.CANTIDAD_CORRECTA === 'S' ? 'estado-si' : p.CANTIDAD_CORRECTA === 'N' ? 'estado-no' : 'estado-na'">{{ p.CANTIDAD_CORRECTA === 'S' ? '✓' : p.CANTIDAD_CORRECTA === 'N' ? '✗' : '—' }}</span></td>
                                                        <td><span :class="p.PRESENTACION_ADECUADA === 'S' ? 'estado-si' : p.PRESENTACION_ADECUADA === 'N' ? 'estado-no' : 'estado-na'">{{ p.PRESENTACION_ADECUADA === 'S' ? '✓' : p.PRESENTACION_ADECUADA === 'N' ? '✗' : '—' }}</span></td>
                                                        <td><span :class="p.TRANSPORTE_TEMPERATURA === 'S' ? 'estado-si' : p.TRANSPORTE_TEMPERATURA === 'N' ? 'estado-no' : 'estado-na'">{{ p.TRANSPORTE_TEMPERATURA === 'S' ? '✓' : p.TRANSPORTE_TEMPERATURA === 'N' ? '✗' : '—' }}</span></td>
                                                        <td><span :class="p.CONDICIONES_FISICAS === 'S' ? 'estado-si' : p.CONDICIONES_FISICAS === 'N' ? 'estado-no' : 'estado-na'">{{ p.CONDICIONES_FISICAS === 'S' ? '✓' : p.CONDICIONES_FISICAS === 'N' ? '✗' : '—' }}</span></td>
                                                        <td><span :class="p.PEDIDO_COMPLETO === 'S' ? 'estado-si' : p.PEDIDO_COMPLETO === 'N' ? 'estado-no' : 'estado-na'">{{ p.PEDIDO_COMPLETO === 'S' ? '✓' : p.PEDIDO_COMPLETO === 'N' ? '✗' : '—' }}</span></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>

                                        <!-- Columna Acciones libre -->
                                        <td class="bg-white"></td>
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
<style>
    .tabla-incidencias {
        background: #ffffff;
        font-size: 15px;
    }

    .tabla-incidencias th {
        background: #f4f6f8;
        font-weight: 600;
    }

    .estado-si {
        color: #1f7a4f;
        font-weight: bold;
    }

    .estado-no {
        background-color: #fdeaea;
        color: #b42318;
        font-weight: bold;
    }

    .estado-na {
        color: #9aa0a6;
    }

    .tabla-incidencias td {
        vertical-align: middle;
    }
</style>




<!-- FIN: Cuerpo de la vista -->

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
                            <span class="d-block">Solicitante:</span>
                            <strong class="h5 text-dark">{{ requisicion.SOLICITANTE || '—' }}</strong>
                        </div>
                        <div class="col-md-4 mb-3">
                            <span class="d-block">Departamento:</span>
                            <strong class="h5 text-dark">{{ requisicion.DEPARTAMENTO || '—' }}</strong>
                        </div>
                        <div class="col-md-4 mb-3">
                            <span class="d-block">Estado:</span>
                            <strong class="h5 text-dark">{{ requisicion.ESTADO || '—' }}</strong>
                        </div>
                        <div class="col-md-4 mb-3" v-if="requisicion.TEMPERATURA">
                            <span class="d-block">Llegó temperatura:</span>
                            <strong class="h5 text-dark">{{ requisicion.TEMPERATURA }}°C</strong>
                        </div>
                    </div>
                </div>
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
                <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>




<script src="labsin-incidencias.js"></script>