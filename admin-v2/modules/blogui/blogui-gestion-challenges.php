<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<link href="assets/plugins/custom/cropper/cropper.bundle.css" rel="stylesheet" type="text/css" />
<script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>
<script src="assets/plugins/custom/cropper/cropper.bundle.js"></script>

<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                <i class="far fa-caret-square-left"></i>
            </a>
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestión de challenges</h5>
            <div v-show="vistaActual != 'wizard-email-challenge'" class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
            <div v-show="vistaActual != 'wizard-email-challenge'" class="d-flex align-items-center flex-wrap">
                <div id="vue-subheader" v-cloak class="d-flex align-items-center flex-wrap">
                    <div class="ml-5" style="width: 245px;">
                        <div v-show="vistaActual != 'wizard-email-challenge'" class="input-group input-group-sm">
                            <input type="text" placeholder="Buscar" class="form-control" v-model="searchTerm" @keyup="filtrarTabla">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div v-if="vistaActual === 'challenges'" class="ml-3" style="width: 180px;">
                        <select class="form-control form-control-sm" v-model="filtroEstado" @change="aplicarFiltros">
                            <option value="">Todos los estados</option>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                            <option value="finalizado">Finalizado</option>
                        </select>
                    </div>
                    <div v-if="vistaActual === 'challenges' || vistaActual === 'solicitudes'" class="ml-3" style="width: 200px;">
                        <select class="form-control form-control-sm" v-model="filtroCategoria" @change="aplicarFiltros">
                            <option value="">Todas las categorías</option>
                            <option v-for="categoria in categorias" :key="categoria.ID" :value="categoria.NOMBRE">{{categoria.NOMBRE}}</option>
                        </select>
                    </div>
                    <button v-show="vistaActual != 'wizard-email-challenge'" class="btn btn-sm btn-primary mr-2 ml-3" @click.prevent="filtrarTabla">Buscar</button>
                    <button v-show="vistaActual != 'wizard-email-challenge'" class="btn btn-sm btn-secondary" @click.prevent="limpiarFiltros">Limpiar</button>
                    <span v-show="vistaActual != 'wizard-email-challenge'" id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
                        {{totalResultados}} resultados
                    </span>
                </div>
            </div>
        </div>
        
        <div class="d-flex align-items-center" id="vue-subheader-actions" v-cloak>
            <button v-if="vistaActual === 'challenges'" class="btn btn-primary btn-sm font-weight-bold" @click="mostrarModalNuevo">Nuevo challenge</button>
            <button v-if="vistaActual === 'wizard-email-challenge'" class="btn btn-primary btn-sm font-weight-bold" @click="exitWizard">Volver</button>
        </div>
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;" v-cloak>
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
            <div v-show="vistaActual != 'wizard-email-challenge'" class="card-header card-header-tabs-line">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-3x" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link" @click.prevent="cambiarVista('challenges')" :class="{ 'active': vistaActual === 'challenges' }" href="#">
                                    <span class="nav-text">Challenges</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" @click.prevent="cambiarVista('solicitudes')" :class="{ 'active': vistaActual === 'solicitudes' }" href="#">
                                    <span class="nav-text">Solicitudes</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card-body">
                    <div v-if="vistaActual === 'challenges'">
                        <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-challenges">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Tag</th>
                                    <th>Categoría</th>
                                    <th>Estado</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Fin</th>
                                    <th>Organizador</th>
                                    <th>Participantes</th>
                                    <th>Publicaciones</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div v-if="vistaActual === 'solicitudes'">
                        <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-solicitudes">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Tag</th>
                                    <th>Categoría</th>
                                    <th>Fecha Solicitud</th>
                                    <th>Organizador</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <!-- WIZARD DE ENVÍO DE CORREOS -->
                    <div v-if="vistaActual === 'wizard-email-challenge'" id="wizard-challenge-email" v-cloak class="mt-10">

                        <div id="wizard-challenge-email" v-cloak class="mt-10">

                        <!-- PASOS -->
                        <div class="wizard-steps d-flex justify-content-between mb-5 position-relative">
                            <div class="wizard-step active" data-step="2">
                                <div class="step-circle">1</div>
                                <div class="step-label">Pruebas de envío</div>
                            </div>
                            <div class="wizard-step" data-step="3">
                                <div class="step-circle">2</div>
                                <div class="step-label">Destinatarios</div>
                            </div>
                            <div class="wizard-step" data-step="4">
                                <div class="step-circle">3</div>
                                <div class="step-label">Confirmación</div>
                            </div>
                            <div class="wizard-step" data-step="5">
                                <div class="step-circle">4</div>
                                <div class="step-label">Resultado</div>
                            </div>
                        </div>

                        <!-- PASO 2 – PRUEBAS DE ENVÍO -->
                        <div class="wizard-content" id="challenge-step-2">
                            <h5 class="mb-3">Seleccionar usuarios de prueba</h5>
                            <p class="text-muted mb-4">
                                Aquí se seleccionan los usuarios que recibirán un correo de prueba.
                            </p>

                            <div class="alert alert-primary mb-4">
                                <i class="fas fa-info-circle mr-2"></i>
                                Los correos de prueba se enviarán solo a los usuarios seleccionados aquí.
                                Esto te permite verificar el formato y contenido antes del envío final.
                            </div>

                            <p class="text-muted mb-3" id="challenge-selected-count-test">0 seleccionados</p>

                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="datatable-challenge-test">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="50">
                                                <input type="checkbox" id="challenge-select-all-test">
                                            </th>
                                            <th>Nombre</th>
                                            <th>Email</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                        </div>

                        <!-- PASO 3 – DESTINATARIOS -->
                        <div class="wizard-content d-none" id="challenge-step-3">
                            <h5 class="mb-3">Seleccionar destinatarios</h5>
                            <p class="text-muted mb-4">Elige a quienes les llegará el correo final.</p>

                            <p class="text-muted mb-3" id="challenge-selected-count">0 seleccionados</p>

                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="datatable-challenge-final">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="50" class="no-sort">
                                                <input type="checkbox" id="select-all">
                                            </th>
                                            <th>Nombre</th>
                                            <th>Email</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- PASO 4 – CONFIRMACIÓN -->
                        <div class="wizard-content d-none" id="challenge-step-4">
                            <h5 class="mt-3">Confirmación de envío</h5>
                            <p class="text-muted mb-4">Revisa los datos antes de enviar.</p>

                            <div class="alert alert-primary mb-4">
                                <i class="fas fa-info-circle mr-2"></i>
                                Se enviarán los correos a todos los destinatarios. Esta acción no puede deshacerse.
                            </div>

                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <h6 class="text-primary">Asunto del correo</h6>
                                            <h5 class="font-weight-bold" id="subject">¡Nuevo challenge!</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="text-primary">Destinatarios</h6>
                                            <h4 class="font-weight-bold" id="total-destinatarios">0</h4>
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="text-primary">Fecha de envío</h6>
                                            <h5 class="font-weight-bold" id="fecha-envio">--</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PASO 5 – RESULTADO -->
                        <div class="wizard-content d-none" id="challenge-step-5">
                            <h5 class="mb-3 text-center" id="challenge-envio-text">Enviando correos...</h5>

                            <div class="mt-4 mx-4 mb-5" id="progress-envio-container">
                                <div class="progress" style="height: 30px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated"
                                        id="challenge-progress-bar" style="width: 0%">0%</div>
                                </div>
                                <p class="text-muted text-center mt-2" id="challenge-progress-text">Procesando...</p>

                                <div class="row mt-4">
                                    <div class="col-md-4 text-center">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h3 class="text-primary" id="challenge-stat-enviados">0</h3>
                                                <small>Enviados</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h3 class="text-primary" id="challenge-stat-errores">0</h3>
                                                <small>Errores</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h3 class="text-primary" id="challenge-stat-pendientes">0</h3>
                                                <small>Pendientes</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Final -->
                            <div class="mt-5 d-none mx-8 mb-5" id="challenge-resultado-final">
                                <div class="card border-primary bg-light">
                                    <div class="card-header text-white" style="background-color:#0048bc;">
                                        <h5 class="mb-0"><i class="fas fa-check-circle"></i> Proceso finalizado</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <h3 id="challenge-result-total">0</h3>
                                                <small>Total</small>
                                            </div>
                                            <div class="col-md-3">
                                                <h3 id="challenge-result-ok">0</h3>
                                                <small>Correctos</small>
                                            </div>
                                            <div class="col-md-3">
                                                <h3 id="challenge-result-error">0</h3>
                                                <small>Errores</small>
                                            </div>
                                            <div class="col-md-3">
                                                <h3 id="challenge-result-duracion">0s</h3>
                                                <small>Duración</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- BOTONES -->
                        <div class="d-flex justify-content-between mt-5">
                            <button v-show="wizardStep === 5" class="btn btn-primary d-none" id="challenge-btn-prev">
                                <i class="fas fa-arrow-left"></i> Anterior
                            </button>
                            <button v-if="wizardStep === 2" class="btn btn-primary ml-auto" id="challenge-btn-next">
                                <i class="fas fa-paper-plane"></i> Enviar pruebas
                            </button>
                            <button v-else-if="wizardStep === 4" class="btn btn-primary ml-auto" id="challenge-btn-next">
                                <i class="fas fa-paper-plane"></i> Confirmar envío
                            </button>
                            <button v-else class="btn btn-primary ml-auto" id="challenge-btn-next">
                                Siguiente <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalChallenge" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="vue-modal-title" v-cloak>{{modoEdicion ? 'Editar challenge: ' + challenge.TITULO : 'Nuevo challenge'}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div id="vue-modal" v-cloak>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <div class="form-group">
                    <label>Título <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" v-model="challenge.TITULO" placeholder="Escribe el título del challenge">
                </div>
                <div class="form-group">
                    <label>Descripción <span class="text-danger">*</span></label>
                    <textarea class="form-control" v-model="challenge.DESCRIPCION" rows="4" placeholder="Descripción del challenge"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tag <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" v-model="challenge.TAG" @input="normalizarTag" placeholder="Ej: #futurodigital2024" maxlength="31">
                            <span class="form-text text-muted">Incluye el símbolo #. Solo se permiten letras, números y puntos (.). No se permiten espacios.</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Estado <span class="text-danger">*</span></label>
                            <select class="form-control" v-model="challenge.ESTADO">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                                <option value="finalizado">Finalizado</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- Checkbox para enviar correo del nuevo challenge -->
                <div v-show="challenge.ESTADO==='activo'" class="row mt-3">
                    <div class="col-md-12">
                        <div class="form-check">
                            <input 
                                class="form-check-input" 
                                type="checkbox" 
                                id="enviarCorreoNuevoChallenge" 
                                v-model="challenge.ENVIAR_CORREO"
                            >
                            <label class="form-check-label" for="enviarCorreoNuevoChallenge">
                                Enviar correo de nuevo challenge
                            </label>
                            <span class="form-text text-muted">
                                Se enviará un correo masivo a los usuarios verificados anunciando este nuevo challenge.
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Categoría <span class="text-danger">*</span></label>
                            <select class="form-control" v-model="challenge.ID_CATEGORIA">
                                <option value="">Seleccione una categoría</option>
                                <option v-for="categoria in categorias" :key="categoria.ID" :value="categoria.ID">{{categoria.NOMBRE}}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Fecha de inicio <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" v-model="challenge.FECHA_INICIO">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Fecha de fin <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" v-model="challenge.FECHA_FIN">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Organizador</label>
                    <input type="text" class="form-control" v-model="challenge.ORGANIZADOR" placeholder="Nombre del organizador">
                </div>
                <div class="form-group">
                    <label>Tipo de challenge <span class="text-danger">*</span></label>
                    <select class="form-control" v-model.number="challenge.TIPO">
                        <option :value="0">Escritura</option>
                        <option :value="1">Lectura</option>
                    </select>
                    <span class="form-text text-muted">Escritura: Los participantes escriben artículos. Lectura: Los participantes leen, dan like, comentan y comparten artículos.</span>
                </div>
                
                <!-- Imagen -->
                <div class="form-group">
                    <label>Imagen</label>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="file-wrapper">
                            <label for="file-upload-admin" class="btn btn-light-primary btn-sm">
                                {{ croppedPreviewSrc ? 'Elegir otro archivo' : 'Seleccionar imagen' }}
                            </label>
                            <input id="file-upload-admin" type="file" @change="onFileChange" style="display: none;"/>
                            <span class="text-muted ml-2" v-show="archivoNombre">{{ archivoNombre }}</span>
                        </div>
                    </div>
                    <div v-if="croppedPreviewSrc" class="mt-3 text-center">
                        <div style="border: 2px solid #F1928D; border-radius: 12px; padding: 4px; display: inline-block;">
                            <img :src="croppedPreviewSrc" alt="Preview" style="max-width: 300px; width: 100%; height: auto; border-radius: 10px; display: block;"/>
                        </div>
                    </div>
                </div>
                
                <div class="separator separator-dashed my-5"></div>
                
                <!-- Reglas -->
                <div class="form-group">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label>Reglas</label>
                        <button type="button" class="btn btn-sm btn-light-primary" @click="agregarRegla">Agregar regla</button>
                    </div>
                    <div v-for="(regla, index) in challenge.REGLAS" :key="index" class="d-flex align-items-center mb-3">
                        <input v-model="challenge.REGLAS[index]" maxlength="100" class="form-control" placeholder="Escribe tu regla aquí"/>
                        <button type="button" class="btn btn-sm btn-danger ml-2" @click="eliminarRegla(index)">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Criterios de evaluación -->
                <div class="form-group">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label>Criterios de evaluación (Total: {{ totalPorcentaje }}%)</label>
                        <button type="button" class="btn btn-sm btn-light-primary" @click="agregarCriterio">Agregar criterio</button>
                    </div>
                    <div v-for="(crit, i) in challenge.CRITERIOS_EVALUACION" :key="i" class="d-flex align-items-center mb-3">
                        <input v-model="crit.texto" maxlength="100" class="form-control" placeholder="Texto del criterio"/>
                        <div class="d-flex align-items-center ml-2">
                            <input type="number" min="0" max="100" v-model.number="crit.porcentaje" @input="recalcularTotal" @blur="ajustarPorcentajes(i)" class="form-control" style="width: 80px;" placeholder="%"/>
                            <span class="ml-1">%</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger ml-2" @click="eliminarCriterio(i)">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Premios -->
                <div class="form-group">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label>Premios</label>
                        <button type="button" class="btn btn-sm btn-light-primary" @click="agregarPremio">Agregar premio</button>
                    </div>
                    <div v-for="(premio, i) in challenge.PREMIOS" :key="i" class="mb-3 p-3 border rounded">
                        <div class="row">
                            <div class="col-md-4">
                                <select v-model="premio.nombre" class="form-control">
                                    <option value="">Seleccionar lugar</option>
                                    <option>Primer Lugar</option>
                                    <option>Segundo Lugar</option>
                                    <option>Tercer Lugar</option>
                                    <option value="custom">Otro (escribir)</option>
                                </select>
                            </div>
                            <div v-show="premio.nombre==='custom'" class="col-md-4">
                                <input v-model="premio.custom_nombre" maxlength="30" class="form-control" placeholder="Nombre personalizado"/>
                            </div>
                            <div class="col-md-4">
                                <input v-model="premio.descripcion" maxlength="50" class="form-control" placeholder="Descripción / premio ($USD, etc.)"/>
                            </div>
                            <div class="col-md-12 mt-2">
                                <button type="button" class="btn btn-sm btn-danger" @click="eliminarPremio(i)">
                                    <i class="fa fa-trash"></i> Eliminar premio
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="separator separator-dashed my-5" v-if="modoEdicion && challenge.ESTADO === 'finalizado'"></div>

                <!-- Ganadores dentro de edición (solo para challenges finalizados) -->
                <div class="form-group" v-if="modoEdicion && challenge.ESTADO === 'finalizado'">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label class="font-weight-bold">{{ (ganadores && ganadores.length === 1) ? 'Ganador' : 'Ganadores' }}</label>
                        <div class="d-flex align-items-center">
                            <small class="text-muted mr-3">{{ (challenge.PREMIOS && challenge.PREMIOS.length > 0) ? 'El premio se toma de la sección de premios' : 'Define ganadores manualmente' }}</small>
                            <button type="button" class="btn btn-sm btn-light-primary" @click="agregarGanadorManual">
                                <i class="fa fa-plus"></i> Agregar ganador
                            </button>
                        </div>
                    </div>

                    <div v-if="ganadores && ganadores.length > 0">
                        <div v-for="(slot, idx) in ganadores" :key="idx" class="mb-3 p-3 border rounded bg-light">
                            <div class="row align-items-end">
                                <div class="col-md-3">
                                    <label class="font-weight-bold d-block mb-2">Lugar</label>
                                    <input v-if="slot.esManual" type="text" class="form-control form-control-sm" v-model="slot.PUESTO_NOMBRE" placeholder="Ej: Mención honorífica" maxlength="100">
                                    <span v-else class="label label-lg label-light-primary label-inline font-weight-bold">{{slot.PUESTO_NOMBRE}}</span>
                                </div>
                                <div class="col-md-4">
                                    <label class="font-weight-bold d-block mb-2">Usuario ganador</label>
                                    <select class="form-control form-control-sm" v-model="slot.ID_USUARIO" @change="cargarPublicacionesParaUsuario(idx)">
                                        <option value="">Seleccione un usuario</option>
                                        <option v-for="p in participantes" :key="p.ID" :value="String(p.ID)">{{p.NOMBRE}} (@{{p.USUARIO}})</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="font-weight-bold d-block mb-2">Artículo ganador (opcional)</label>
                                    <select class="form-control form-control-sm" v-model="slot.ID_BLOGUI">
                                        <option value="">Sin artículo específico</option>
                                        <option v-for="art in (publicacionesPorUsuario[slot.ID_USUARIO] || [])" :key="art.ID" :value="String(art.ID)">{{art.TITULO}}</option>
                                    </select>
                                </div>
                                <div class="col-md-1 text-right">
                                    <button v-if="slot.esManual" type="button" class="btn btn-sm btn-danger" @click="eliminarGanadorManual(idx)" title="Eliminar ganador">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <button v-else-if="slot.ID_USUARIO || slot.ID_BLOGUI" type="button" class="btn btn-sm btn-light-primary" @click="limpiarGanador(idx)" title="Quitar selección">
                                        <i class="fa fa-eraser"></i>
                                    </button>
                                </div>
                                <div class="col-md-12 mt-2">
                                    <div v-if="slot.esManual">
                                        <label class="font-weight-bold d-block mb-1" style="font-size: 0.85rem;">Premio (opcional)</label>
                                        <input type="text" class="form-control form-control-sm" v-model="slot.PREMIO" placeholder="Ej: $500 USD, Badge especial" maxlength="255">
                                    </div>
                                    <small v-else class="text-muted"><i class="fa fa-trophy text-primary"></i> Premio: <strong>{{slot.PREMIO || 'Sin especificar'}}</strong></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="alert alert-light-info text-center">
                        <i class="fa fa-info-circle text-primary"></i> No hay ganadores asignados. 
                        <button type="button" class="btn btn-sm btn-primary ml-2" @click="agregarGanadorManual">
                            <i class="fa fa-plus"></i> Agregar primer ganador
                        </button>
                    </div>
                    <div v-if="!participantes || participantes.length === 0" class="alert alert-light-warning mt-3">
                        <i class="fa fa-exclamation-triangle text-warning"></i> Este challenge aún no tiene participantes inscritos.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary font-weight-bold" @click="guardarChallenge">{{modoEdicion ? 'Actualizar' : 'Crear'}}</button>
            </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalVerDetalles" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles del Challenge</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div id="vue-modal-detalles" v-cloak>
                <div class="modal-body">
                    <!-- Primera sección: Información principal dividida en dos columnas -->
                    <div class="row">
                        <!-- Columna izquierda -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Título</label>
                                <p>{{challengeDetalles.TITULO}}</p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Descripción</label>
                                <p>{{challengeDetalles.DESCRIPCION}}</p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Organizador</label>
                                <p>{{challengeDetalles.ORGANIZADOR}}</p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Tag</label>
                                <p><span class="label label-lg label-light-primary label-inline">{{challengeDetalles.TAG}}</span></p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Estado</label>
                                <p><span class="label label-lg label-light-success label-inline font-weight-bold" v-if="challengeDetalles.ESTADO === 'activo'">Activo</span><span class="label label-lg label-light-warning label-inline font-weight-bold" v-if="challengeDetalles.ESTADO === 'inactivo'">Inactivo</span><span class="label label-lg label-light-danger label-inline font-weight-bold" v-if="challengeDetalles.ESTADO === 'finalizado'">Finalizado</span><span class="label label-lg label-light-info label-inline font-weight-bold" v-if="challengeDetalles.ESTADO === 'pendiente_aprobacion'">Pendiente Aprobación</span></p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Categoría</label>
                                <p>{{challengeDetalles.CATEGORIA_NOMBRE || 'Sin categoría'}}</p>
                            </div>
                        </div>
                        
                        <!-- Columna derecha -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Fecha de Creación</label>
                                <p>{{challengeDetalles.FECHA_CREACION}}</p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Fecha de Inicio</label>
                                <p>{{challengeDetalles.FECHA_INICIO}}</p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Fecha de Fin</label>
                                <p>{{challengeDetalles.FECHA_FIN}}</p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Imagen</label>
                                <div v-if="challengeDetalles.IMAGEN">
                                    <button type="button" class="btn btn-light-primary btn-sm mb-3" @click="descargarImagen">
                                        <i class="fa fa-download"></i> Descargar imagen
                                    </button>
                                    <div>
                                        <img :src="challengeDetalles.IMAGEN_URL" alt="Imagen del challenge" style="max-width: 100%; height: auto; border-radius: 8px; border: 1px solid #ddd;">
                                    </div>
                                </div>
                                <p v-else class="text-muted">Sin imagen</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Separador -->
                    <div class="separator separator-dashed my-5"></div>
                    
                    <!-- Sección de Estadísticas (solo para Challenges, no para Solicitudes) -->
                    <div v-if="challengeDetalles.ESTADO !== 'pendiente_aprobacion'" class="row">
                        <div class="col-12">
                            <h4 class="font-weight-bold mb-4">Estadísticas</h4>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card card-custom bg-light-primary">
                                        <div class="card-body text-center">
                                            <div class="text-primary font-weight-bold font-size-h2">{{challengeDetalles.PARTICIPANTES || 0}}</div>
                                            <div class="text-primary font-weight-bold">Participantes</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card card-custom bg-light-primary">
                                        <div class="card-body text-center">
                                            <div class="text-primary font-weight-bold font-size-h2">{{challengeDetalles.PUBLICACIONES || 0}}</div>
                                            <div class="text-primary font-weight-bold">Publicaciones</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card card-custom bg-light-primary">
                                        <div class="card-body text-center">
                                            <div class="text-primary font-weight-bold font-size-h2">{{challengeDetalles.LIKES_TOTALES || 0}}</div>
                                            <div class="text-primary font-weight-bold">Likes totales</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card card-custom bg-light-primary">
                                        <div class="card-body text-center">
                                            <div class="text-primary font-weight-bold font-size-h2">{{challengeDetalles.VISUALIZACIONES || 0}}</div>
                                            <div class="text-primary font-weight-bold">Visualizaciones</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Separador -->
                    <div class="separator separator-dashed my-5"></div>
                    
                    <!-- Segunda sección: Reglas, Criterios y Premios -->
                    <div class="row">
                        <!-- Columna izquierda: Reglas y Criterios -->
                        <div class="col-md-6">
                            <div class="form-group" v-if="challengeDetalles.REGLAS">
                                <label class="font-weight-bold">Reglas</label>
                                <div v-html="challengeDetalles.REGLAS"></div>
                            </div>
                            <div class="form-group" v-if="challengeDetalles.CRITERIOS_EVALUACION">
                                <label class="font-weight-bold">Criterios de Evaluación</label>
                                <div v-html="challengeDetalles.CRITERIOS_EVALUACION"></div>
                            </div>
                        </div>
                        
                        <!-- Columna derecha: Premios -->
                        <div class="col-md-6">
                            <div class="form-group" v-if="challengeDetalles.PREMIOS">
                                <label class="font-weight-bold">Premios</label>
                                <div v-html="challengeDetalles.PREMIOS"></div>
                            </div>
                        </div>
                    </div>

                    <div class="separator separator-dashed my-5" v-if="ganadores.length > 0"></div>

                    <div v-if="ganadores.length > 0">
                        <h4 class="font-weight-bold mb-4">Ganadores</h4>
                        <div class="table-responsive d-none d-md-block">
                            <table class="table table-separate table-head-custom">
                                <thead>
                                    <tr>
                                        <th>Lugar</th>
                                        <th>Usuario</th>
                                        <th>Artículo</th>
                                        <th>Premio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="ganador in ganadores" :key="ganador.ID">
                                        <td>
                                            <span class="label label-lg label-light-primary label-inline font-weight-bold">
                                                {{ganador.PUESTO_NOMBRE || ganador.LUGAR}}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{ganador.USUARIO_NOMBRE || 'Sin usuario'}}</span>
                                                <small class="text-muted" v-if="ganador.USUARIO_USERNAME">@{{ganador.USUARIO_USERNAME}}</small>
                                            </div>
                                        </td>
                                        <td>
                                            {{ganador.BLOGUI_TITULO || 'Sin artículo seleccionado'}}
                                        </td>
                                        <td>
                                            {{ganador.PREMIO || 'Sin premio registrado'}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-block d-md-none">
                            <div v-for="ganador in ganadores" :key="ganador.ID" class="border rounded p-4 mb-4 bg-light">
                                <div class="d-flex flex-column mb-3">
                                    <span class="text-muted font-weight-bold mb-1">Lugar</span>
                                    <span class="label label-lg label-light-primary label-inline font-weight-bold">
                                        {{ganador.PUESTO_NOMBRE || ganador.LUGAR}}
                                    </span>
                                </div>
                                <div class="d-flex flex-column mb-3">
                                    <span class="text-muted font-weight-bold mb-1">Usuario</span>
                                    <span>{{ganador.USUARIO_NOMBRE || 'Sin usuario'}}</span>
                                    <small class="text-muted" v-if="ganador.USUARIO_USERNAME">@{{ganador.USUARIO_USERNAME}}</small>
                                </div>
                                <div class="d-flex flex-column mb-3">
                                    <span class="text-muted font-weight-bold mb-1">Artículo</span>
                                    <span>{{ganador.BLOGUI_TITULO || 'Sin artículo seleccionado'}}</span>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="text-muted font-weight-bold mb-1">Premio</span>
                                    <span>{{ganador.PREMIO || 'Sin premio registrado'}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Participantes -->
<div class="modal fade" id="modalVerParticipantes" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Participantes del Challenge: {{challengeTitulo}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div id="vue-modal-participantes" v-cloak>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-separate table-head-custom" id="datatable-participantes">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Usuario</th>
                                    <th>Artículo</th>
                                    <th class="text-center">Likes</th>
                                    <th class="text-center">Comentarios</th>
                                    <th class="text-center">Visualizaciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cropper para Admin -->
<div class="modal fade" id="modalCropperAdmin" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Recortar imagen</h5>
                <button type="button" class="close" onclick="appModal.closeCropperAdmin()">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body text-center" style="overflow:hidden; display:flex; flex-direction:column; align-items:center; justify-content:center; max-height:80vh;">
                <div style="position:relative; width:min-content; max-height:min-content; display:flex; justify-content:center; align-items:center;">
                    <img id="cropperImageAdmin" style="min-width:100%; max-width:600px; max-height:50vh; display:block; border-radius:6px; object-fit:contain;"/>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" onclick="appModal.closeCropperAdmin()">Cancelar</button>
                <button type="button" class="btn btn-primary font-weight-bold" onclick="appModal.confirmCropAdmin()">Confirmar recorte</button>
            </div>
        </div>
    </div>
</div>

<!-- (Modal asignar ganador eliminado; gestión integrada en edición) -->
<style>
.card-body .dataTables_filter label {
    width: 60% !important;
}

.swal2-confirm {
    background-color: #0048bc !important;
    border-color: #0048bc !important;
}
/* Estilos para los pasos en el wizard */
.wizard-steps {
    padding: 0 20px;
}

.wizard-step {
    text-align: center;
    flex: 1;
    position: relative;
    z-index: 1;
}

.wizard-step::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 50%;
    width: 100%;
    height: 2px;
    background: #E4E6EF;
    z-index: -1;
}

.wizard-step:last-child::before {
    display: none;
}

.step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #E4E6EF;
    color: #7E8299;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin: 0 auto;
    transition: all 0.3s ease;
    position: relative;
    z-index: 2;
}

.wizard-step.active .step-circle {
    background: #0048bc;
    color: white;
    box-shadow: 0 0 0 4px rgba(0, 72, 188, 0.2);
}

.wizard-step.completed .step-circle {
    background: #cfe2ff;
    color: #0048bc;
    box-shadow: 0 0 0 3px rgba(0, 72, 188, 0.1);
}

.wizard-step.completed .step-circle::after {
    font-weight: bold;
}

.step-label {
    margin-top: 10px;
    font-size: 12px;
    color: #7E8299;
    font-weight: 500;
}

.wizard-step.active .step-label {
    color: #0048bc;
    font-weight: 600;
}

.wizard-step.completed .step-label {
    color: #0048bc;
}

.bg-light-success {
    background-color: #C9F7F5 !important;
}

.bg-light-danger {
    background-color: #FFE2E5 !important;
}

#btn-iniciar-generacion.completed {
    background-color: #9eb9e6 !important;
    border-color: #9eb9e6 !important;
}
th.no-sort::before,
th.no-sort::after,
th.sorting_disabled::before,
th.sorting_disabled::after {
    display: none !important;
    content: none !important;
}

/* Estilos checkbox */
#datatable-destinatarios th input[type="checkbox"],
#datatable-destinatarios td input[type="checkbox"],
#datatable-challenge-test th input[type="checkbox"],
#datatable-challenge-test td input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}
</style>