<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>

<style> 
    [v-cloak] {
        display: none !important;
    }

    .subheader {
        padding: 15px 0 !important;
        margin-bottom: 20px !important; 
        background: #fff !important;
    }

    #cotizador-cursos {
        padding: 0;
        margin-top: -60px;
    }

    #cotizador-cursos-app {
        height: 100%;
    }

    #cotizador-cursos-app .row {
        height: 100%;
    }

    #cotizador-cursos-app .card {
        height: 100%;
    }

    .config-label {
        display: block;
        font-weight: 600;
        margin-bottom: 4px;
        font-size: 0.9rem;
    }

    input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;

        width: 18px;
        height: 18px;
        border: 2px solid #007BFF;
        border-radius: 4px;  
        background-color: #fff;
        cursor: pointer;
        position: relative;
        transition: all 0.2s ease;
    }

    /* Cuando está marcado */
    input[type="checkbox"]:checked {
        background-color: #007BFF; 
        border-color: #007BFF;
    }

    /* La palomita */
    input[type="checkbox"]:checked::after {
        content: "✔";
        color: #fff;  
        font-size: 11px;
        position: absolute;
        top: 0;
        left: 4px;
    }

    /**- */
    .config-section {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 16px 20px;
        background: #fafafa;
        margin-bottom: 24px;
        transition: box-shadow 0.2s ease;
    }

    .config-section:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .config-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 12px;
        color: #333;
        border-bottom: 1px solid #eaeaea;
        padding-bottom: 6px;
    }

    .config-label {
        font-weight: 500;
        margin-bottom: 4px;
        font-size: 0.85rem;
        color: #555;
    }

    .config-help {
        font-size: 0.8rem;
        color: #888;
        margin-bottom: 8px;
        display: block;
    }

    .input-group-text {
        background: #f0f0f0;
        font-weight: 600;
    }

    .btn-guardar {
        padding: 10px 28px;
        font-weight: 600;
        border-radius: 6px;
    }

    .badge {
        padding: 0.4em 0.8em;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 50px; 
    }

    .badge-remota {
        background-color: #0069d9 !important; 
        color: #fff !important;              
    }

    /* Estilo de Tabs */
    .custom-tabs .nav-link {
        border: none;
        background: #f8f9fa;
        border-radius: 10px;
        margin: 0 5px;
        padding: 10px 20px;
        color: #6c757d;
        font-weight: 500;
        transition: all 0.2s ease-in-out;
    }

    .custom-tabs .nav-link:hover {
        background: #e9ecef;
        color: #007bff;
    }

    .custom-tabs .nav-link.active {
        background: #ffffff;
        border: 2px solid #007bff;
        color: #007bff;
        font-weight: 600;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    /* Porcentajes bonitos */
    .porcentaje-input .form-control {
        border-radius: 8px 0 0 8px;
        text-align: center;
        font-weight: 500;
    }

    .porcentaje-input .input-group-text {
        background: #f8f9fa;
        border-radius: 0 8px 8px 0;
        font-weight: bold;
    }

    .lead-badge {
        background-color: transparent;
        color: #0056d2;
        padding: 6px 14px;
        border-radius: 50px; 
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .lead-badge.muted {
        background-color: transparent;
        color: #6c757d;
    }

    .d-flex.align-items-center.gap-3 > * {
        margin-right: 10px; 
    }

</style>

<div id="cotizador-cursos-app" class="h-100" v-cloak>

    <section class="subheader subheader-solid" id="caler-cotizaciones-subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            
            <!-- Título y descripción -->
            <div class="d-flex align-items-center flex-wrap mr-10">
                <h3 class="text-dark font-weight-bold mt-2 mb-2 mr-2">Cotizaciones</h3>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>

                <div>
                    <div class="d-flex align-items-center gap-3">
                        <!-- Botón para seleccionar lead -->
                        <button class="btn btn-primary font-weight-bold btn-md" @click="abrirModalLeads" style="font-weight: 600;">
                            <i class="bi bi-person-lines-fill me-1"></i> Seleccionar Lead
                        </button>

                        <!-- Lead seleccionado -->
                        <span v-if="id_lead" class="lead-badge">
                            {{ nombreLeadSeleccionado }}
                        </span>

                        <!-- Ninguno seleccionado -->
                        <span v-else class="lead-badge muted">
                            Ninguno seleccionado
                        </span>
                    </div>
                </div>
            </div>

            <!-- Acciones -->
            <div class="d-flex align-items-center" style="gap: 0.75rem;">
                <button v-if="tieneIdLead" class="btn btn-success font-weight-bold btn-md" @click="guardarCotizacion">
                    <i class="fa fa-save"></i> Guardar cotización
                </button>
                <button v-if="tieneIdLead" class="btn btn-primary font-weight-bold btn-md" @click="generarPDFMultiple">
                    <i class="fa fa-file-pdf"></i> Generar PDF
                </button>
            </div>
        </div>
    </section>


    <section class="content d-flex flex-column flex-column-fluid p-0 mt-2" id="cotizador-cursos" style="padding: 0px; position: relative; top: 5px;" v-cloak>
        <div class="container-fluid h-100" v-cloak>
                <div v-if="cargando" class="text-center py-5">
                    <i class="fa fa-spinner fa-spin fa-2x"></i>
                    <p>Cargando cursos...</p>
                </div>
                <div v-else-if="error" class="alert alert-danger">
                    {{ error }}
                </div>

                <!-- Contenedor principal -->
                <div v-else class="row g-3 h-100">

                    <!-- PANEL PRINCIPAL -->
                    <div class="col-12">
                        <div class="card border shadow-sm h-100">
                            <div class="card-body">
                                
                                <!-- TAB: Cotizaciones Múltiples -->
                                <div>
                                    <h5 class="fw-bold mb-3">Configuración base para comparativa</h5>
                                    
                                    <div class="card border mb-4">
                                        <div class="card-body">
                                            <div class="row g-3 align-items-end">
                                                <label class="col-12 config-label" style="font-size:15px; margin-bottom: 0px;">Curso</label>
                                                <div class="col-12 mb-4 d-flex align-items-center justify-content-between">
                                                    <select class="form-control" v-model="multi.curso" v-if="cursos.length > 0" style="flex: 1; max-width: 85%; font-size:15px;">
                                                        <option value="">Seleccionar curso</option>
                                                        <option v-for="c in cursos" :key="c.id" :value="c.id">{{ c.nombre }}</option>
                                                    </select>
                                                    <div v-if="multiCursoSeleccionado" class="fw-bold text-success ms-4" style="white-space: nowrap; font-size:16px; font-weight: bold;">
                                                        Precio: ${{ multiCursoSeleccionado.precio }}
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="config-label text-center" style="font-size:15px;">Fecha del curso</label>
                                                    <select class="form-control text-center"v-model="multi.fecha">
                                                    <!-- Si hay fechas disponibles -->
                                                        <template v-if="(cursos.find(c => c.id === multi.curso)?.fechas || []).length > 0">
                                                            <option value="">Seleccionar fecha</option>
                                                            <option v-for="f in cursos.find(c => c.id === multi.curso)?.fechas" :key="f.id" :value="f.inicio">
                                                            {{ formatFechaLimite(f.inicio, 0) }}
                                                            </option>
                                                        </template>
                                                        <!-- Si NO hay fechas -->
                                                        <template v-else>
                                                            <option disabled selected value="">Seleccione una fecha</option>
                                                        </template>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Condiciones a comparar -->
                                    <div class="card border mb-4">
                                        <div class="card-body">
                                            <h6 class="fw-bold mb-3" style="font-size:16px;">Condiciones a comparar</h6>
                                            <div class="row g-4">
                                                <div class="col-md-4">
                                                    <label class="config-label" style="font-size:14px;">Número de participantes</label>
                                                    <div v-for="n in [1,2,3,4,5,6,7,8,9,10]" :key="n" class="form-check form-switch">
                                                        <input type="checkbox" class="form-check-input" :id="'part-' + n" 
                                                            v-model="multi.participantes" :value="n">
                                                        <label class="form-check-label" :for="'part-' + n">{{ n }} participante{{ n > 1 ? 's' : '' }}</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="config-label" style="font-size:14px;">Modalidad</label>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" id="modal-pres" v-model="multi.modalidad" value="Presencial">
                                                        <label class="form-check-label" for="modal-pres">Presencial</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="modal-rem" 
                                                            v-model="multi.modalidad" value="Remota">
                                                        <label class="form-check-label" for="modal-rem">Remota</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="config-label" style="font-size:14px;">Pago anticipado</label>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" v-model="multi.pagos" value="Sin anticipación">
                                                        <label class="form-check-label">Sin anticipación</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" v-model="multi.pagos" value="1 semana antes">
                                                        <label class="form-check-label">1 semana antes</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" v-model="multi.pagos" value="2 semanas antes">
                                                        <label class="form-check-label">2 semanas antes</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Resultado -->
                                    <div v-if="resultadosGenerados.length" class="card border mt-4">
                                        <div class="card-body">
                                            <div class="mb-3 d-flex justify-content-between alight-items-center">
                                                <h6 class="fw-bold mb-0">Tabla comparativa</h6>

                                                <div class="d-flex justify-content-between">
                                                  <button 
                                                    class="btn btn-outline-secondary me-2 d-flex align-items-center"
                                                    @click="toggleMoral">
                                                    <i :class="['fa-solid', mostrarMoral ? 'fa-eye' : 'fa-eye-slash', 'me-2']"></i>
                                                    Persona moral
                                                    </button>
                                                    <button 
                                                    class="btn btn-outline-secondary d-flex align-items-center"
                                                    @click="toggleFisica">
                                                    <i :class="['fa-solid', mostrarFisica ? 'fa-eye' : 'fa-eye-slash', 'me-2']"></i>
                                                    Persona física
                                                    </button>

                                                </div>

                                            </div>

                                            <table class="table table-sm table-bordered align-middle text-center">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Part.</th>
                                                        <th>Desc. part.</th>
                                                        <th>Anticipo sem.</th>
                                                        <th>Modalidad</th>
                                                        <th>Desc. total</th>
                                                        <th>Fecha límite</th>
                                                        <th v-if="mostrarMoral">Total moral</th>
                                                        <th v-if="mostrarFisica">Total física</th>
                                                        <th>Ahorro</th>
                                                    </tr>
                                                </thead>
                                                <tbody :key="resultadosGenerados.length">
                                                    <tr v-for="(r,i) in resultadosGenerados" :key="`${r.participantes}-${r.modalidad}-${r.pago}-${r.fecha}`">
                                                        <td>{{ r.participantes }}</td>
                                                        <td>{{ calcularCotizacionMulti(r).descPart }}%</td>
                                                        <td>
                                                            <span v-if="r.pago === '1 semana antes'">1</span>
                                                            <span v-else-if="r.pago === '2 semanas antes'">2</span>
                                                            <span v-else>No</span>
                                                        </td>
                                                        <td>
                                                            <span v-if="r.modalidad === 'Presencial'" class="badge bg-secondary">Presencial</span>
                                                            <span v-else class="badge badge-remota">Remota</span>
                                                        </td>
                                                        <td>{{ ((calcularCotizacionMulti(r).descuento / (calcularCotizacionMulti(r).base || 1)) * 100).toFixed(0) }}%</td>
                                                        <td>
                                                            <span v-if="r.pago === '1 semana antes'">{{ formatFechaLimite(r.fecha, 7) }}</span>
                                                            <span v-else-if="r.pago === '2 semanas antes'">{{ formatFechaLimite(r.fecha, 14) }}</span>
                                                            <span v-else>{{ formatFechaLimite(r.fecha, 0) }}</span>
                                                        </td>
                                                        <td v-if="mostrarMoral">${{ calcularCotizacionMulti(r).totalMoral.toFixed(2) }}</td>
                                                        <td v-if="mostrarFisica">${{ calcularCotizacionMulti(r).totalFisica.toFixed(2) }}</td>
                                                        <td class="text-success fw-bold">${{ calcularCotizacionMulti(r).ahorro.toFixed(2) }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="d-flex justify-content-end">
                                                <button class="btn btn-primary font-weight-bold btn-md d-flex align-items-center" @click="enviarCorreo">
                                                    <i class="fa-solid fa-envelope me-2"></i>Enviar a correo
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                             </div>
                        </div>
                    </div>
                </div> 
        </div>
    </section>

    <!-- Modal Seleccionar Lead -->
    <div class="modal fade" id="modalSeleccionarLead" tabindex="-1" aria-labelledby="modalSeleccionarLeadLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Seleccionar Lead</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <!-- Buscador de Leads -->
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" placeholder="Buscar lead por nombre, correo o empresa"
                            v-model="filtroLead">
                </div>
                <div v-if="leadsFiltrados.length" class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Empresa</th>
                                <th>Cursos</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="lead in leadsFiltrados" :key="lead.ID">
                                <td>{{ lead.NOMBRE }}</td>
                                <td>{{ lead.EMAIL }}</td>
                                <td>{{ lead.TELEFONO }}</td>
                                <td>{{ lead.EMPRESA }}</td> 
                                <td>{{ lead.TOTAL_CURSOS }}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary" @click="seleccionarLead(lead)" data-bs-dismiss="modal">
                                        Seleccionar
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="text-muted text-center my-4">
                No se encontraron leads.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
            </div>
        </div>
    </div>
</div>