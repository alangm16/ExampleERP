<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Revisión de pedidos</h6>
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
<!--Apartir de aqui son cambios esto ya esta bien dejemoslo asi -->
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
                                    <th>Estado</th>
                                    <th class="text-center" style="width: 170px;">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                                <template v-for="r in requisiciones">

                                    <!-- NIVEL 1: REQUISICIÓN PRINCIPAL -->
                                    <tr>
                                        <td>{{ r.ID_REQUISICION }}</td>
                                        <td>{{ r.FOLIO }}</td>
                                        <td>{{ r.FechaCreacion }}</td>
                                        <td>{{ r.FechaComprometidaProveedor }}</td>
                                        <td>{{ r.Fecha }}</td>
                                        <td>{{ r.SOLICITANTE }}</td>
                                        <td>{{ r.PROVEEDOR }}</td>
                                        <td>{{ r.DEPARTAMENTO }}</td>

                                        <td>
                                            <span v-if="r.ESTADO == 'pendiente'" class="label label-lg label-light-warning label-inline">Pendiente</span>
                                            <span v-else-if="r.ESTADO == 'aprobada'" class="label label-lg label-light-success label-inline">Aprobada</span>
                                            <span v-else-if="r.ESTADO == 'revisada'" class="label label-lg label-light-danger label-inline">Revisada</span>
                                            <span v-else-if="r.ESTADO == 'entrega_parcial'" class="label label-lg label-light-info label-inline">
                                                Entrega parcial
                                            </span>
                                            <span v-else class="label label-lg label-light-info label-inline">Recibida</span>
                                        </td>

                                        <td class="text-center">

                                            <div class="dropdown dropdown-inline">

                                                <button class="btn btn-sm btn-light-primary font-weight-bold dropdown-toggle"
                                                    type="button" data-toggle="dropdown">
                                                    Opciones
                                                </button>

                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right dropdown-animado">

                                                    <!-- Revisión normal SOLO si está aprobada -->
                                                    <a class="dropdown-item"
                                                       v-if="r.ESTADO === 'aprobada'"
                                                       @click="abrir_modal_ver_requisicion(r)">
                                                        Dar Revisión
                                                    </a>

                                                    <!-- Revisión parcial SOLO si es parcial -->
                                                    <a class="dropdown-item"
                                                       v-if="r.ESTADO === 'entrega_parcial'"
                                                       @click="abrir_modal_requisicion_parcial(r)">
                                                        Revisar parcial {{ r.RONDA_ACTIVA }}
                                                    </a>

                                                </div>
                                            </div>

                                        </td>
                                    </tr>

                                    <!-- NIVEL 2: SUBNIVEL VISUAL PARA PARCIAL -->
                                    <tr v-if="r.ESTADO === 'entrega_parcial' && r.RONDA_ACTIVA">
                                        <td colspan="10" class="pl-5 bg-light">
                                            <div class="d-flex justify-content-between align-items-center">

                                                <div>
                                                    <strong>Entrega parcial activa:</strong>
                                                    <span class="badge badge-primary ml-2">
                                                        {{ r.RONDA_ACTIVA }}
                                                    </span>
                                                </div>

                                                <button class="btn btn-sm btn-primary"
                                                    @click="abrir_modal_requisicion_parcial(r)">
                                                    Revisar parcial {{ r.RONDA_ACTIVA }}
                                                </button>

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


<!-- MODAL: Revisión de pedidos -->
<!-- MODAL: Revisión de pedidos se-->
<div class="modal fade" id="abrir_modal_ver_requisicion" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog w-100 h-100 m-0" role="document" style="max-width:100%; height:100%; padding:20px;">
        <div class="modal-content h-100 d-flex flex-column overflow-auto" id="appVerRequisicion" style="border-radius:8px;">

            <!-- ENCABEZADO -->
            <div class="modal-header py-4 d-flex flex-column flex-md-row align-items-md-start justify-content-between">
                <div class="w-100">
                    <h2 class="font-weight-bold mb-3">Requisición</h2>
                    <!-- BOTÓN PARA ABRIR LA GUÍA -->
                    <button class="btn btn-sm btn-info mb-3" @click="mostrarGuia = true">
                        <i class="fa fa-question-circle"></i> Ver guía paso a paso
                    </button>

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
                    </div>

                    <!-- NUEVO BLOQUE: Fechas -->
                    <div class="row mt-2">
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

                            <template v-if="!modoEdicion">
                                <strong class="h5 text-dark">
                                    {{ requisicion.FechaComprometidaProveedor || '—' }}
                                </strong>
                            </template>

                            <template v-else>
                                <input
                                    type="date"
                                    class="form-control"
                                    v-model="requisicion.FechaComprometidaProveedor"
                                    @change="guardar_fecha_comprometida(requisicion)"
                                />
                                <small class="text-muted">
                                    Al seleccionar una fecha se guardará automáticamente
                                </small>
                            </template>
                        </div>
                    </div>

                   <div v-if="mostrarSwitchGlobal" class="col-md-4 mb-2">
                        <div class="switch-global-box">

                            <div class="d-flex align-items-center mb-2">
                                <i class="fa fa-exclamation-triangle text-warning mr-2" style="font-size: 1.2rem;"></i>
                                <span class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                    Forzar requisición sin parcialidad
                                </span>
                            </div>

                            <label class="switch mb-2">
                                <input type="checkbox" v-model="requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD">
                                <span class="slider round"></span>
                            </label>

                            <small class="text-muted d-block" style="font-size: 0.85rem;">
                                Si se activa, la requisición NO generará parcialidad aunque existan productos incompletos.
                            </small>

                        </div>
                    </div>


                </div>

                <!-- Botón cerrar -->
                <div class="d-flex flex-column align-items-end">
                    <button
                        type="button"
                        class="close mb-3"
                        data-dismiss="modal"
                        aria-label="Cerrar"
                        style="font-size:1.8rem;"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>


            <!-- CUERPO -->
            <div class="modal-body flex-grow-1 d-flex flex-column pt-2">

                <!-- Campo de temperatura -->
                <div class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="font-weight-bold mb-1">Temperatura de llegada (°C)</label>
                            <input v-model.number="temperatura_llegada" type="number" step="0.1" class="form-control"
                                placeholder="Ej: 25.5">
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

                <!-- TABS -->
                <ul class="nav nav-tabs mb-3" id="requisicionTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="productos-tab" data-toggle="tab" href="#productos"
                            role="tab">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="verificacion-tab" data-toggle="tab" href="#verificacion"
                            role="tab">Lista de verificación</a>
                    </li>
                </ul>

                <!-- CONTENIDO DE LOS TABS -->
                <div class="tab-content flex-grow-1">

                    <!-- TAB 1: Productos -->
                    <div class="tab-pane fade show active" id="productos" role="tabpanel">
                        <div v-if="cargando" class="text-center py-4">Cargando productos...</div>
                        <div v-else-if="items.length === 0" class="text-center py-4 text-muted">
                            No hay productos en esta requisición.
                        </div>
                        <div v-else class="d-flex flex-column flex-grow-1">

                            <!-- Tabla de productos -->
                            <div class="table-responsive flex-grow-1">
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
                                                    @input="it.CANTIDAD_RECIBIDA = parseInt($event.target.value || 0)"
                                                    class="form-control form-control-sm text-center" min="0" step="1">
                                            </td>

                                            <td class="align-middle" style="vertical-align: top;">
                                                <table class="w-100">
                                                    <tr>
                                                        <td>
                                                            <small class="d-block text-muted">Pedido completo</small>
                                                            <select v-model="it.PEDIDO_COMPLETO"
                                                                class="form-control form-control-sm" disabled>
                                                                <option value="">—</option>
                                                                <option value="S">SÍ</option>
                                                                <option value="N">NO</option>
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <small class="d-block text-muted">Empaque buen
                                                                estado</small>
                                                            <select v-model="it.EMPAQUE_ESTADO"
                                                                class="form-control form-control-sm">
                                                                <option value="">—</option>
                                                                <option value="S">SÍ</option>
                                                                <option value="N">NO</option>
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <small class="d-block text-muted">Fecha caducidad
                                                                adecuada</small>
                                                            <select v-model="it.FECHA_ADECUADA"
                                                                class="form-control form-control-sm">
                                                                <option value="">—</option>
                                                                <option value="S">SÍ</option>
                                                                <option value="N">NO</option>
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <small class="d-block text-muted">Temperatura
                                                                adecuada</small>
                                                            <select v-model="it.TEMPERATURA_ADECUADA"
                                                                class="form-control form-control-sm">
                                                                <option value="">—</option>
                                                                <option value="S">SÍ</option>
                                                                <option value="N">NO</option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                    <td colspan="4" class="pt-2" v-if="it.PEDIDO_COMPLETO === 'N'">
                                                        <div class="entrega-parcial-box d-flex align-items-center justify-content-between">
                                                            
                                                            <div class="d-flex align-items-center">
                                                                <i class="fa fa-info-circle text-primary mr-2" style="font-size: 1.1rem;"></i>
                                                                <span class="text-dark font-weight-bold" style="font-size: 0.9rem;">
                                                                    Entrega parcial detectada
                                                                </span>
                                                            </div>

                                                            <label class="switch mb-0">
                                                                <input type="checkbox" v-model="it.ENTREGA_PARCIAL">
                                                                <span class="slider round"></span>
                                                            </label>

                                                        </div>
                                                    </td>

                                                    </tr>
                                                <style>

                                                    /* Caja elegante para el switch global */
                                                    .switch-global-box {
                                                        background: #fff7e6;                   /* fondo cálido suave */
                                                        border: 1px solid #ffe2b3;             /* borde sutil */
                                                        padding: 12px 16px;
                                                        border-radius: 10px;
                                                        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
                                                        transition: all 0.25s ease-in-out;
                                                    }

                                                    .switch-global-box:hover {
                                                        background: #fff0d6;
                                                        border-color: #ffcf8a;
                                                    }

                                                    /* Switch global más robusto */
                                                    .switch {
                                                        position: relative;
                                                        display: inline-block;
                                                        width: 54px;
                                                        height: 28px;
                                                    }

                                                    .switch input {
                                                        opacity: 0;
                                                        width: 0;
                                                        height: 0;
                                                    }

                                                    .slider {
                                                        position: absolute;
                                                        cursor: pointer;
                                                        top: 0; left: 0; right: 0; bottom: 0;
                                                        background-color: #c0c0c0;
                                                        transition: .4s;
                                                        border-radius: 28px;
                                                    }

                                                    .slider:before {
                                                        position: absolute;
                                                        content: "";
                                                        height: 22px;
                                                        width: 22px;
                                                        left: 3px;
                                                        bottom: 3px;
                                                        background-color: white;
                                                        transition: .4s;
                                                        border-radius: 50%;
                                                        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
                                                    }

                                                    input:checked + .slider {
                                                        background-color: #ff9800;  /* tono naranja profesional */
                                                    }

                                                    input:checked + .slider:before {
                                                        transform: translateX(26px);
                                                    }

                                                </style>




                                                    <!-- Fila de observaciones -->
                                                    <tr v-if="it.EMPAQUE_ESTADO === 'N'">
                                                        <td colspan="4" class="pt-2">
                                                            <small class="text-muted d-block">Observaciones del
                                                                empaque</small>
                                                            <textarea v-model.trim="it.OBSERVACIONES_EMPAQUE"
                                                                class="form-control form-control-sm" rows="2"
                                                                placeholder="Describe el problema con el empaque..."></textarea>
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

                    <!-- TAB 2: Lista de Verificación -->
                    <div class="tab-pane fade" id="verificacion" role="tabpanel">
                        <h6 class="font-weight-bold mb-3 text-primary">
                            Sección C.1 - Lista de verificación para la recepción de insumos o reactivos
                        </h6>

                        <!-- Llenado automático -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted">Usa el menú para llenar automáticamente todos los campos de la
                                lista.</small>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button"
                                    id="dropdownLlenado" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    Llenado automático
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow-sm border-0 py-2"
                                    aria-labelledby="dropdownLlenado" style="min-width: 220px;">
                                    <button class="dropdown-item d-flex align-items-center" @click="marcar_todo('S')"
                                        style="font-size: 0.9rem;">
                                        <i class="fa fa-check-circle mr-2 text-muted"></i>
                                        <span>Marcar todo como <strong>SÍ</strong></span>
                                    </button>
                                    <button class="dropdown-item d-flex align-items-center" @click="marcar_todo('N')"
                                        style="font-size: 0.9rem;">
                                        <i class="fa fa-times-circle mr-2 text-muted"></i>
                                        <span>Marcar todo como <strong>NO</strong></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Lista de verificación -->
                        <div class="row">
                            <div class="col-md-6 mb-3" v-for="(campo, index) in lista_verificacion" :key="index">
                                <div class="border rounded p-3 shadow-sm h-100">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-dark font-weight-bold" style="font-size: 0.95rem;">
                                            {{ campo.texto }}
                                        </p>
                                        <select v-model="campo.valor" class="form-control form-control-sm text-center"
                                            style="width: 80px;">
                                            <option value="">—</option>
                                            <option value="S">SÍ</option>
                                            <option value="N">NO</option>
                                        </select>
                                    </div>
                                      <small class="text-muted" v-if="campo.descripcion">{{ campo.descripcion }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Campo de Observaciones Generales / Seguimiento -->
                        <div class="form-group mt-4">
                            <label class="font-weight-bold mb-1 text-dark">Seguimiento</label>
                            <textarea v-model.trim="observaciones_generales_seguimiento" class="form-control" rows="3"
                                placeholder="Agrega comentarios o notas generales sobre la revisión o seguimiento de los insumos..."></textarea>
                            <small class="text-muted">Este campo permite registrar observaciones generales adicionales
                                sobre la revisión o el seguimiento de la requisición.</small>
                        </div>
                    </div>



                </div>
            </div>

            <!-- GUIA DINÁMICA PASO A PASO -->
            <div v-if="mostrarGuia" class="guia-overlay">
                <div class="guia-contenedor mx-4 w-80">

                    
                    <!-- Barra de progreso -->
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar bg-info" 
                            role="progressbar"
                            :style="{ width: ((pasoGuia+1) / pasosGuia.length * 100) + '%' }">
                        </div>
                    </div>

                    <!-- Texto del paso -->
                    <h5 class="font-weight-bold text-primary">{{ pasosGuia[pasoGuia].titulo }}</h5>
                    <p class="mt-2">{{ pasosGuia[pasoGuia].texto }}</p>

                    <!-- Botones -->
                    <div class="d-flex justify-content-between mt-4">

                        <button class="btn btn-light"
                                :disabled="pasoGuia === 0"
                                @click="pasoGuia--">
                            Anterior
                        </button>

                        <button v-if="pasoGuia < pasosGuia.length - 1"
                                class="btn btn-primary"
                                @click="pasoGuia++">
                            Siguiente
                        </button>

                        <button v-else
                                class="btn btn-success"
                                @click="mostrarGuia = false">
                            Finalizar guía
                        </button>
                    </div>
                </div>
            </div>

            <style>
                .guia-overlay {
                    position: fixed; /* antes absolute */
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0,0,0,0.45);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    z-index: 2000; /* más alto para cubrir todo el modal */
                }

                .guia-contenedor {
                    background: white;
                    padding: 25px;
                    width: 90%;
                    max-width: 560px;
                    border-radius: 12px;
                    box-shadow: 0 5px 14px rgba(0,0,0,0.25);
                    border: 1px solid #e0e0e0; /* borde visible */
                }
            </style>



            <!-- FOOTER -->
            <div class="modal-footer border-top mt-auto bg-white" style="position: sticky; bottom: 0; z-index: 5;">
                <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" @click="guardar_todo">Guardar todo</button>
            </div>
        </div>
    </div>
</div>


<!-- MODAL: Revisión de Entrega Parcial -->
<div class="modal fade" id="abrir_modal_ver_requisicion_parcial" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog w-100 h-100 m-0" role="document" style="max-width:100%; height:100%; padding:20px;">
        <div class="modal-content h-100 d-flex flex-column overflow-auto" id="appVerRequisicionParcial" style="border-radius:8px;">

            <!-- ENCABEZADO -->
            <div class="modal-header py-4 d-flex flex-column flex-md-row align-items-md-start justify-content-between">
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-center mb-3 w-100">

                        <h2 class="font-weight-bold m-0">
                            Revisión de Entrega Parcial
                        </h2>

                        <h4 class="font-weight-bold m-0 pulsar-text" 
                            style="font-size: 1.7rem; color: #0048BC;">
                            Entrega parcial activa: {{ ronda_label }}
                        </h4>

                        <style>
                        .pulsar-text {
                            animation: parpadeo 1.2s infinite;
                        }

                        @keyframes parpadeo {
                            0%, 100% { opacity: 1; }
                            50% { opacity: 0.5; }
                        }
                        </style>



                    </div>


                    <button class="btn btn-sm btn-info mb-3" @click="mostrarGuia = true">
                        <i class="fa fa-question-circle"></i> Ver guía paso a paso
                    </button>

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
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-4 mb-2">
                            <span class="d-block">Fecha de creación:</span>
                            <strong class="h5 text-dark">{{ requisicion.FechaCreacion || '—' }}</strong>
                        </div>

                        <div class="col-md-4 mb-2">
                            <span class="d-block">Fecha requerida:</span>
                            <strong class="h5 text-dark">{{ requisicion.Fecha || '—' }}</strong>
                        </div>

                        <div class="col-md-4 mb-2">
                            <span class="d-block">Entrega parcial activa:</span>
                            <strong class="h5 text-dark">{{ ronda_label }}</strong>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column align-items-end">
                    <button type="button" class="close mb-3" data-dismiss="modal" aria-label="Cerrar" style="font-size:1.8rem;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>

            <!-- CUERPO -->
            <div class="modal-body flex-grow-1 d-flex flex-column pt-2">

                <!-- Temperatura llegada -->
                <div class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="font-weight-bold mb-1">Temperatura de llegada (°C)</label>
                            <input v-model.number="temperatura_llegada" type="number" step="0.1" class="form-control" placeholder="Ej: 25.5">
                            <small class="text-muted">Temperatura registrada al momento de la recepción</small>
                        </div>
                    </div>
                </div>

                <!-- Buscador -->
                <div class="mb-3">
                    <label class="font-weight-bold mb-1">Buscar en productos</label>
                    <div class="input-group input-group-sm" style="max-width:500px;">
                        <input v-model.trim="busqueda" type="text" class="form-control" placeholder="Ej: reactivo, código, SKU...">
                        <div class="input-group-append">
                            <button class="btn btn-light" v-if="busqueda" @click="busqueda=''">✖</button>
                        </div>
                    </div>
                    <small class="text-muted">Escribe para filtrar automáticamente</small>
                </div>

                <!-- TABS -->
                <ul class="nav nav-tabs mb-3" id="requisicionTabsParcial" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="productos-parcial-tab" data-toggle="tab" href="#productos-parcial" role="tab">
                            Productos parciales
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="verificacion-parcial-tab" data-toggle="tab" href="#verificacion-parcial" role="tab">
                            Lista de verificación
                        </a>
                    </li>
                </ul>

                <!-- CONTENIDO TABS -->
                <div class="tab-content flex-grow-1">

                    <!-- TAB: Productos parciales -->
                    <div class="tab-pane fade show active" id="productos-parcial" role="tabpanel">

                        <div v-if="cargando" class="text-center py-4">Cargando productos...</div>

                        <div v-else-if="items_filtrados.length === 0" class="text-center py-4 text-muted">
                            No hay productos registrados para esta entrega parcial.
                        </div>

                        <div v-else class="table-responsive flex-grow-1">
                            <table class="table table-bordered table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>SKU</th>
                                        <th>Producto</th>
                                        <th class="text-center">Cant. faltante</th>
                                        <th class="text-center">Cant. recibida</th>
                                        <th>Evaluación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="it in items_filtrados" :key="it.ID_PRODUCTO">
                                        <td class="align-middle">{{ it.SKU }}</td>
                                        <td class="align-middle">{{ it.NOMBRE }}</td>

                                        <td class="align-middle text-center">
                                            {{ parseInt(it.CANTIDAD_FALTANTE) }}
                                        </td>

                                        <td class="align-middle text-center">
                                            <input
                                                type="number"
                                                v-model.number="it.CANTIDAD_RECIBIDA"
                                                class="form-control form-control-sm text-center"
                                                min="0"
                                            >
                                        </td>

                                        <td class="align-middle" style="vertical-align: top;">
                                            <table class="w-100">
                                                <tr>
                                                    <td>
                                                        <small class="d-block text-muted">Pedido completo</small>
                                                        <select v-model="it.PEDIDO_COMPLETO"
                                                                class="form-control form-control-sm"
                                                                disabled>
                                                            <option value="">—</option>
                                                            <option value="S">SÍ</option>
                                                            <option value="N">NO</option>
                                                        </select>
                                                    </td>

                                                    <td>
                                                        <small class="d-block text-muted">Empaque buen estado</small>
                                                        <select v-model="it.EMPAQUE_ESTADO" class="form-control form-control-sm">
                                                            <option value="">—</option>
                                                            <option value="S">SÍ</option>
                                                            <option value="N">NO</option>
                                                        </select>
                                                    </td>

                                                    <td>
                                                        <small class="d-block text-muted">Fecha adecuada</small>
                                                        <select v-model="it.FECHA_ADECUADA" class="form-control form-control-sm">
                                                            <option value="">—</option>
                                                            <option value="S">SÍ</option>
                                                            <option value="N">NO</option>
                                                        </select>
                                                    </td>

                                                    <td>
                                                        <small class="d-block text-muted">Temperatura adecuada</small>
                                                        <select v-model="it.TEMPERATURA_ADECUADA" class="form-control form-control-sm">
                                                            <option value="">—</option>
                                                            <option value="S">SÍ</option>
                                                            <option value="N">NO</option>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <!-- Entrega parcial detectada -->
                                                <tr>
                                                    <td colspan="4" class="pt-2">
                                                        <div class="entrega-parcial-box d-flex align-items-center justify-content-between">
                                                            <div class="d-flex align-items-center">
                                                                <i class="fa fa-info-circle text-primary mr-2" style="font-size: 1.1rem;"></i>
                                                                <span class="text-dark font-weight-bold" style="font-size: 0.9rem;">
                                                                    Entrega parcial detectada
                                                                </span>
                                                            </div>

                                                            <label class="switch mb-0">
                                                                <input type="checkbox" v-model="it.ENTREGA_PARCIAL">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Observaciones de empaque -->
                                                <tr v-if="it.EMPAQUE_ESTADO === 'N'">
                                                    <td colspan="4" class="pt-2">
                                                        <small class="text-muted d-block">Observaciones del empaque</small>
                                                        <textarea
                                                            v-model="it.OBSERVACIONES_EMPAQUE"
                                                            class="form-control form-control-sm"
                                                            rows="2"
                                                            placeholder="Describe el problema con el empaque..."
                                                        ></textarea>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>

                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- TAB: Lista de verificación -->
                    <div class="tab-pane fade" id="verificacion-parcial" role="tabpanel">
                        <h6 class="font-weight-bold mb-3 text-primary">
                            Lista de verificación para la entrega parcial
                        </h6>

                        <!-- Llenado automático -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted">Usa el menú para llenar automáticamente todos los campos de la lista.</small>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button"
                                        id="dropdownLlenadoParcial" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                    Llenado automático
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow-sm border-0 py-2"
                                     aria-labelledby="dropdownLlenadoParcial" style="min-width: 220px;">
                                    <button class="dropdown-item d-flex align-items-center"
                                            @click="marcar_todo('S')" style="font-size: 0.9rem;">
                                        <i class="fa fa-check-circle mr-2 text-muted"></i>
                                        <span>Marcar todo como <strong>SÍ</strong></span>
                                    </button>
                                    <button class="dropdown-item d-flex align-items-center"
                                            @click="marcar_todo('N')" style="font-size: 0.9rem;">
                                        <i class="fa fa-times-circle mr-2 text-muted"></i>
                                        <span>Marcar todo como <strong>NO</strong></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Lista -->
                        <div class="row">
                            <div class="col-md-6 mb-3" v-for="(campo, index) in lista_verificacion" :key="index">
                                <div class="border rounded p-3 shadow-sm h-100">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-dark font-weight-bold">
                                            {{ campo.texto }}
                                        </p>
                                        <select v-model="campo.valor"
                                                class="form-control form-control-sm text-center"
                                                style="width: 80px;">
                                            <option value="">—</option>
                                            <option value="S">SÍ</option>
                                            <option value="N">NO</option>
                                        </select>
                                    </div>
                                    <small class="text-muted" v-if="campo.descripcion">{{ campo.descripcion }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <label class="font-weight-bold mb-1 text-dark">Seguimiento</label>
                            <textarea v-model="observaciones_generales_seguimiento"
                                      class="form-control" rows="3"
                                      placeholder="Agrega comentarios o notas generales sobre esta entrega parcial..."></textarea>
                        </div>

                    </div>

                </div>
            </div>

            <!-- GUIA DINÁMICA PASO A PASO -->
            <div v-if="mostrarGuia" class="guia-overlay">
                <div class="guia-contenedor mx-4 w-80">

                    
                    <!-- Barra de progreso -->
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar bg-info" 
                            role="progressbar"
                            :style="{ width: ((pasoGuia+1) / pasosGuia.length * 100) + '%' }">
                        </div>
                    </div>

                    <!-- Texto del paso -->
                    <h5 class="font-weight-bold text-primary">{{ pasosGuia[pasoGuia].titulo }}</h5>
                    <p class="mt-2">{{ pasosGuia[pasoGuia].texto }}</p>

                    <!-- Botones -->
                    <div class="d-flex justify-content-between mt-4">

                        <button class="btn btn-light"
                                :disabled="pasoGuia === 0"
                                @click="pasoGuia--">
                            Anterior
                        </button>

                        <button v-if="pasoGuia < pasosGuia.length - 1"
                                class="btn btn-primary"
                                @click="pasoGuia++">
                            Siguiente
                        </button>

                        <button v-else
                                class="btn btn-success"
                                @click="mostrarGuia = false">
                            Finalizar guía
                        </button>
                    </div>
                </div>
            </div>

            <style>
                .guia-overlay {
                    position: fixed; /* antes absolute */
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0,0,0,0.45);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    z-index: 2000; /* más alto para cubrir todo el modal */
                }

                .guia-contenedor {
                    background: white;
                    padding: 25px;
                    width: 90%;
                    max-width: 560px;
                    border-radius: 12px;
                    box-shadow: 0 5px 14px rgba(0,0,0,0.25);
                    border: 1px solid #e0e0e0; /* borde visible */
                }
            </style>

            <!-- FOOTER -->
            <div class="modal-footer border-top mt-auto bg-white" style="position: sticky; bottom: 0; z-index: 5;">
                <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" @click="guardar_revision_parcial">
                    Guardar revisión parcial
                </button>
            </div>

        </div>
    </div>
</div>


<style>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease, transform 0.2s ease;
}

.fade-enter,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-5px);
}
</style>








<div id="overlay-cargando" style="
  display:none;
  position:fixed;
  top:0; left:0;
  width:100%; height:100%;
  background:rgba(255,255,255,0.7);
  z-index:3000;
  align-items:center;
  justify-content:center;
  flex-direction:column;
  font-size:1.3rem;
  color:#333;">
    <div class="spinner-border text-primary mb-3" style="width:3rem; height:3rem;" role="status">
        <span class="sr-only">Cargando...</span>
    </div>
    <p>Cargando, por favor espere...</p>
</div>



<script src="labsin-revision-pedidos.js"></script>