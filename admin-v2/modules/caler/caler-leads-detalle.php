<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>

<style> 
    [v-cloak] {
        display: none;
    }

    .footer{
        margin-top: 0 !important;
    }

    #caler-leads-detalle {
        padding: 0;
        margin-top: -60px;
    }

    #caler-leads-detalle-app {
        height: 100%;
    }

    #caler-leads-detalle-app .row {
        height: 100%;
    }

    #caler-leads-detalle-app .card {
        height: 100%;
    }

    .table-cotizaciones {
        table-layout: fixed;
        width: 100%;
    }

    .table-cotizaciones th,
    .table-cotizaciones td {
        vertical-align: middle;
    }

    .table-cotizaciones .col-curso {
        width: 20%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .table-cotizaciones .col-estado,
    .table-cotizaciones .col-responsable,
    .table-cotizaciones .col-modalidad,
    .table-cotizaciones .col-num,
    .table-cotizaciones .col-pago,
    .table-cotizaciones .col-validez,
    .table-cotizaciones .col-monto {
        white-space: nowrap;
    }
    .table-cotizaciones .col-num {
        width: 90px;
        text-align: center;
    }

    .table-cotizaciones .col-pago_anticipado {
        width: 110px;
        text-align: center;
    }

    .table-cotizaciones .col-validez {
        width: 100px;
        text-align: center;
    }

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

    .panel-izquierdo {
        height: auto;     
        overflow-y: auto;
        position: sticky;
        top: 5rem;  
        /*height: calc(100vh - 2rem);*/ /* ocupa toda la altura de la ventana */
        /*z-index: 100;*/ 
    }

    /* Para que no se desplace a la izquierda cuando se de click a 'ver mas...' */
    .table td {
        white-space: normal !important;  
        word-wrap: break-word;           
        max-width: 300px;              
    }

    /* El dropdown-menu se encima encima de la tabla de seguimientos
    para cuando solo hay uno o dos seguimientos permita editar o borrar */
    .table-responsive .dropdown-menu {
        position: absolute !important;
        z-index: 1050; /* encima de la tabla */
    }

    .translate-x-full {
        transform: translateX(800%); /* mueve todo el ancho hacia la derecha */
    }

    .hide-agenda {
    transform: translateX(100%);
    }

    .show-agenda {
    transform: translateX(0);
    }

    #agendaPanel.offcanvas {
    z-index: 2050 !important;          /* por encima del subheader */
    top: 64px !important;              /* empuja el offcanvas hacia abajo */
    height: calc(100% - 64px) !important; /* evita que se solape con el subheader */
    }

    .offcanvas-backdrop {
        z-index: 2040 !important;
    }

    #agendaPanel {
        top: 40px !important; /* desplaza el panel debajo del subheader */
        height: calc(100% - 64px) !important; /* que no lo cubra */
    }

    .custom-header {
        background-color: #ffffffff; /* azul fuerte */
        color: #000000ff;
        display: flex;
        justify-content: space-between; /* título a la izq, X a la der */
        align-items: center;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
    }

    .custom-header .offcanvas-title {
        font-size: 1.1rem;
        font-weight: 600;
    }

    .btn-close-custom {
        background: transparent;
        border: none;
        color: #000000ff;
        font-size: 1.3rem;
        font-weight: bold;
        line-height: 1;
        cursor: pointer;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .btn-close-custom:hover {
        transform: scale(1.2);
        color: #0a71d8ff; /* gris claro en hover */
    }

    .center{
        text-align: center;
    }

    .size-text-target-agenda{
        font-size: 12px;
    }

    .transition-angle {
        transition: transform 0.25s ease;
    }

    .fixed[inset-0] {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        z-index: 9999 !important; /* más alto que cualquier offcanvas */
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    /* Ajusta el fondo oscuro */
    .fixed[inset-0].bg-black {
        background-color: rgba(0, 0, 0, 0.6) !important;
    }

    /* Contenedor del modal */
    .fixed[inset-0] > .bg-white {
        background: #fff !important;
        border-radius: 12px !important;
        padding: 24px !important;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        max-width: 400px !important;
        width: 90% !important;
    }

    /* Botón Eliminar para que se vea rojo intenso */
    .fixed[inset-0] .bg-red-600 {
        background-color: #dc2626 !important;
        color: #fff !important;
    }

    .fixed[inset-0] .bg-red-600:hover {
        background-color: #b91c1c !important;
    }

</style>

<section class="content d-flex flex-column flex-column-fluid p-0" id="caler-leads-detalle" v-cloak style="padding: 0px; position: relative; top: 5px;">
    <div class="container-fluid h-100">
        <div id="caler-leads-detalle-app" class="h-100" v-cloak>
            <div v-if="cargando">Cargando...</div>
            <div v-else-if="error">{{ error }}</div>

            <!-- Contenedor principal -->
            <div v-else class="row g-3 align-items-start">
                
                <!-- PANEL IZQUIERDO -->
                <div class="col-lg-3 panel-izquierdo">
                    <div class="card shadow-sm border">
                        <div class="card-body d-flex flex-column justify-content-between" style="padding: 2rem;">
                            <!-- Sección superior -->
                            <div class="text-center d-flex flex-column align-items-center">
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 96px; height: 96px; font-size: 1.8rem; color: #9ca3af;">
                                    <i class="la la-user" style="font-size: 2.5rem; color: #98b9f3ff;"></i>
                                </div>
                                <h5 class="fw-bold mb-3">{{ lead.NOMBRE }}</h5>
                                <span class="fs-6 rounded-pill mb-4 d-inline-block" :class="'badge badge-' + getBadgeClass('Activo')">Activo</span>

                                <div class="text-start fs-6">
                                    <p class="mb-3"><i class="la la-envelope me-2 text-secondary"></i>{{ lead.EMAIL }}</p>
                                    <p class="mb-3"><i class="la la-phone me-2 text-secondary"></i>{{ lead.TELEFONO }}</p>
                                    <p class="mb-3"><i class="la la-building me-2 text-secondary"></i>{{ lead.EMPRESA }}</p>
                                </div>

                                <hr class="my-6 w-100">

                                <h6 class="fw-bold mb-3 fs-5 text-start">Información adicional</h6>
                                <div class="text-start mb-2">
                                    <p class="mb-3 text-dark"><i class="la la-calendar me-2 text-secondary"></i>Último contacto: {{ lead.FECHA_ULTIMO_CONTACTO || 'N/A' }}</p>
                                    <p class="text-dark"><i class="la la-calendar me-2 text-secondary"></i>Próximo contacto: {{ lead.FECHA_PROXIMO_CONTACTO || 'N/A' }}</p>
                                </div>
                            </div>

                            <!-- Sección inferior -->
                            <div class="text-center">
                                <button @click="editarLead(lead)" class="btn btn-light-primary font-weight-bold w-100 mb-1">
                                    <i class="la la-edit me-2"></i>Editar
                                </button>

                                <div class="d-flex" style="gap: 3px;">
                                    <button @click="enviarEmail(lead.EMAIL,  $event)" class="btn btn-outline-secondary w-50">
                                        <i class="la la-envelope me-1" style="color: #3699FF;"></i>Email
                                    </button>
                                    <button @click="llamarLead(lead.TELEFONO,  $event)" class="btn btn-outline-secondary w-50">
                                        <i class="lab la-whatsapp me-1" style="color: #25D366;"></i>WhatsApp
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PANEL DERECHO -->
                <div class="col-lg-9 mb-6">
                    <ul class="nav nav-tabs custom-tabs mb-3">
                        <li class="nav-item" v-for="tab in tabs">
                            <a href="#" 
                                class="nav-link"
                                :class="{ active: tab_activa === tab }"
                                @click.prevent="cambiarTab(tab)">
                                {{ tab.charAt(0).toUpperCase() + tab.slice(1) }}
                            </a>
                        </li>
                    </ul>
                    <div class="card border shadow-sm h-100">
                        <div class="card-body">
                            <!-- Tabs -->

                            <!-- Contenido -->
                            <div v-if="tab_activa === 'seguimientos'">

                                <div v-if="cargandoSeguimientos" class="text-center my-3">
                                    <div class="spinner-border text-primary" role="status"></div>
                                    <p class="mt-2 text-muted">Cargando seguimientos...</p>
                                </div>

                                <!-- VISTA CURSOS -->
                                <div v-if="vistaActual === 'cursos'">
                                    <div class="pb-0 mb-4">
                                        <button @click="mostrarModalAgregarCurso" class="btn btn-primary font-weight-bold">
                                            <i class="la la-plus me-2"></i>Agregar curso
                                        </button>
                                    </div>
                                    
                                    <div v-if="cursosSeguimiento.length > 0">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-white border-bottom-0">
                                                <h6 class="mb-0 text-dark font-weight-bold">
                                                    <i class="la la-graduation-cap me-2 text-primary"></i>
                                                    Cursos del Lead
                                                </h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <!-- Filtros -->
                                                <div class="p-3 border-bottom bg-light">
                                                    <div class="row g-2 align-items-center">
                                                        <!-- Buscar por nombre -->
                                                        <div class="col-md-6">
                                                            <input type="text"
                                                                v-model="filtroNombre"
                                                                class="form-control"
                                                                placeholder="Buscar curso por nombre...">
                                                        </div>
                                                        <!-- Filtro por Status -->
                                                        <div class="col-md-4">
                                                            <select v-model="filtroStatus" class="form-control">
                                                                <option value="">Todos los estados</option>
                                                                <option value="Nuevo">Nuevo</option>
                                                                <option value="Interesado">Interesado</option>
                                                                <option value="Contactado">Contactado</option>
                                                                <option value="Cotizado">Cotizado</option>
                                                                <option value="Propuesta">Propuesta</option>
                                                                <option value="Seguimiento">Seguimiento</option>
                                                                <option value="Aprobado">Aprobado</option>
                                                                <option value="Rechazado">Rechazado</option>
                                                            </select>
                                                        </div>
                                                        <!-- Limpiar filtros -->
                                                        <div class="col-md-2 text-end">
                                                            <button class="btn btn-outline-secondary w-100"
                                                                    @click="limpiarFiltroCursosLead" 
                                                                    @mouseup="$event.target.blur()">
                                                                    <i class="la la-undo me-1"></i> Limpiar filtros
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <!-- Header de la tabla (eliminar columna "Fecha del curso") -->
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th class="border-0 py-3 px-4 text-dark font-weight-bold">Nombre del curso</th>
                                                                <th class="border-0 py-3 px-4 text-dark font-weight-bold">Status</th>
                                                                <th class="border-0 py-3 px-4 text-dark font-weight-bold">Fecha de registro</th>
                                                                <th class="border-0 py-3 px-4 text-dark font-weight-bold">Próximo contacto</th>
                                                                <th class="border-0 py-3 px-4 text-dark font-weight-bold text-center">Acciones</th>
                                                            </tr>
                                                        </thead>

                                                        <!-- Filas de la tabla -->
                                                        <tbody>
                                                            <tr v-for="curso in cursosFiltrados" :key="curso.id" class="border-bottom">
                                                                <td class="py-3 px-4">
                                                                    <div class="fw-bold text-dark mb-1">
                                                                        {{ curso.nombre }}
                                                                    </div>
                                                                    <div class="text-primary font-weight-medium small">
                                                                        📅 {{ curso.fechaCurso }}
                                                                    </div>
                                                                </td>
                                                                <td class="py-3 px-4">
                                                                    <span class="badge rounded-pill" :class="'badge-' + getBadgeClass(curso.status)">
                                                                        {{ curso.status }}
                                                                    </span>
                                                                </td>
                                                                <td class="py-3 px-4">
                                                                    <span class="text-dark font-weight-bold">
                                                                        {{ formatearFecha(curso.fechaRegistro) }}
                                                                    </span>
                                                                </td>
                                                                <td class="py-3 px-4">
                                                                    <span class="text-dark font-weight-bold" v-if="curso.proximoContacto">
                                                                        {{ formatearFecha(curso.proximoContacto) }}
                                                                    </span>
                                                                    <span class="text-dark font-weight-bold" v-else>
                                                                        Sin fecha programada
                                                                    </span>
                                                                </td>
                                                                <td class="py-3 px-4 text-center">
                                                                    <button @click="abrirSeguimientos(curso)" class="btn btn-primary btn-sm font-weight-bold px-3">
                                                                        Ver seguimientos
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Estado vacío -->
                                    <div v-else>
                                        <div class="d-flex justify-content-center align-items-center" style="min-height:150px;">
                                            <div class="card border shadow-sm w-100 text-center" style="max-width:500px;">
                                                <div class="card-body text-muted py-5">
                                                    <i class="la la-file-alt mb-3" style="font-size:2rem;"></i>
                                                    <p class="mb-0">No hay cursos disponibles</p>
                                                    <p class="mb-0">Agregue un curso para su seguimiento</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <!-- VISTA SEGUIMIENTOS -->
                                <div v-if="vistaActual === 'seguimientos'" v-cloak>
                                    <!-- Botón volver -->
                                    <button @click="vistaActual = 'cursos'" class="btn btn-primary fw-bold mb-3">
                                        <i class="la la-arrow-left me-1"></i> Volver
                                    </button>
                                    <!-- Encabezado y botón agregar -->
                                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                                        <h5 class="fw-bold mb-0 text-truncate" style="max-width: 70%;">
                                            Seguimientos de "{{ cursoSeleccionado?.nombre || '' }}"
                                        </h5>
                                        <button @click="mostrarModalAgregarSeguimiento()" class="btn btn-primary btn-sm fw-bold ms-2">
                                            <i class="la la-plus me-1"></i> Agregar
                                        </button>
                                    </div>
                                    <!-- Filtros -->
                                    <div class="card p-3 mb-3">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md">
                                                <p>Buscar por notas</p>
                                                <input type="text" v-model="filtroBusqueda" class="form-control" placeholder="Buscar notas...">
                                            </div>
                                            <div class="col-md">
                                                <p>Fecha ultimo contacto</p>
                                                <input type="date" v-model="filtroFechaUltimoContacto" class="form-control">
                                            </div>
                                            <div class="col-md">
                                                <p>Fceha proximo contacto</p>
                                                <input type="date" v-model="filtroFechaProximoCotacto" class="form-control">
                                            </div>
                                            <div class="col-md">
                                                <label class="form-label">Responsable</label>
                                                <select v-model="filtroResponsable" class="form-control form-control-sm rounded">
                                                    <option value="">Todos los responsables</option>
                                                    <option v-for="r in responsables" :key="r" :value="r">
                                                        {{ r }}
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="col-auto">
                                                <button @click="limpiarFiltrosSeguimientos" @mouseup="$event.target.blur()" class="btn btn-outline-secondary">
                                                    <i class="la la-undo me-1"></i> Limpiar filtros
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Tabla -->
                                    <h6 class="fw-bold mb-3">Seguimientos ({{ seguimientosFiltrados.length }})</h6>
                                    <div v-if="!seguimientosFiltrados.length" class="text-muted">
                                        <div class="d-flex justify-content-center align-items-center" style="min-height:150px;">
                                            <div class="card border shadow-sm w-100 text-center" style="max-width:500px;">
                                                <div class="card-body text-muted py-5">
                                                    <i class="la la-file-alt mb-3" style="font-size:2rem; color: black;"></i>
                                                    <p class="mb-0">No hay seguimientos.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                        <table class="table align-middle mb-0 bg-white">
                                            <thead class="table-light sticky-top text-center">
                                                <tr>
                                                    <th>Fecha último contacto</th>
                                                    <th>Fecha próximo contacto</th>
                                                    <th>Responsable</th>
                                                    <th>Notas</th>
                                                    <th>Status</th>
                                                    <th class="text-center">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="s in seguimientosFiltrados" :key="s.id" class="border-bottom">
                                                    <!-- Último contacto -->
                                                    <td class="text-center">
                                                        <i class="bi bi-calendar-event"></i>
                                                        {{ s.ultimoContacto ? formatearFecha(s.ultimoContacto) : 'Sin contacto aún' }}
                                                    </td>
                                                    <!-- Próximo contacto -->
                                                    <td class="text-center">
                                                        <i class="bi bi-calendar-event"></i>
                                                        {{ s.proximoContacto ? formatearFecha(s.proximoContacto) : 'No programado' }}
                                                    </td>
                                                    <!-- Responsable -->
                                                    <td class="text-center fw-bold">
                                                        {{ s.responsable }}
                                                    </td>
                                                    <!-- Notas con ver más -->
                                                    <td>
                                                        <span v-if="!s.expandido">
                                                            {{ s.resumen && s.resumen.length > 50 ? s.resumen.slice(0, 50) + '...' : s.resumen }}
                                                            <a v-if="s.resumen && s.resumen.length > 50" href="javascript:void(0)" @click="s.expandido = true">Ver más</a>
                                                        </span>
                                                        <span v-else>
                                                            {{ s.resumen }}
                                                            <a href="javascript:void(0)" @click="s.expandido = false">Ver menos</a>
                                                        </span>
                                                    </td>
                                                    <!-- Estado -->
                                                    <td class="text-center">
                                                        <span class="badge px-3 py-2"
                                                            
                                                            :class="'badge-' + getBadgeClass(s.estado)">
                                                            {{ s.estado }}
                                                        </span>
                                                    </td>
                                                    <!-- Acciones -->
                                                    <td> 
                                                        <div class="btn-group dropdown"> 
                                                            <button type="button" 
                                                            class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-1 dropdown-toggle" 
                                                            data-toggle="dropdown" aria-haspopup="true" 
                                                            aria-expanded="false"> 
                                                                Opciones 
                                                            </button> 
                                                            <div class="dropdown-menu center"> 
                                                                <a @click="abrirModalEditar(s)" class="dropdown-item">
                                                                    Editar
                                                                </a> 
                                                                <div class="dropdown-divider">
                                                                </div> 
                                                                <a @click="eliminarSeguimiento(s)" class="dropdown-item" >
                                                                    Eliminar
                                                                </a> 
                                                            </div> 
                                                        </div> 
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Contenido del tab de Cotización -->
                            <div v-if="tab_activa === 'cotizaciones'">
                                <!-- Encabezado -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <h4 class="fw-bold mb-0">Cotizaciones de cursos</h4>
                                        <small class="text-muted">Gestiona las cotizaciones de tus cursos</small>
                                    </div>
                                    <button @click="verCotizaciones()" class="btn btn-primary">
                                        <i class="la la-plus me-2"></i> Nueva cotización
                                    </button>
                                </div>
                                <!-- Barra de búsqueda y filtros -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-5 d-flex flex-column">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light border-end-0">
                                                        <i class="la la-search text-muted"></i>
                                                    </span>
                                                    <input 
                                                        type="text" 
                                                        class="form-control border-start-0" 
                                                        placeholder="Buscar por cursos o responsables..." 
                                                        v-model="Busqueda">
                                                </div>
                                                <!--<small class="text-muted mt-1">{{ totalResultadosCotizaciones }} resultados</small>-->
                                            </div>
                                            <div class="col-md-2">
                                                <select v-model="FiltroEstatus" class="form-control form-control-sm rounded">
                                                    <option value="">Todos ({{ cotizacionesAgrupadas.length }})</option>
                                                    <!--<option value="En proceso">En proceso</option>-->
                                                    <option value="Aprobada">Aprobada</option>
                                                    <option value="Rechazada">Rechazada</option>
                                                    <option value="Enviada">Enviada</option>
                                                </select>
                                            </div>
                                            <!--
                                            <div class="col-md-2">
                                                <button class="btn btn-outline-secondary w-100">
                                                    <i class="la la-filter me-1"></i> Más filtros
                                                </button>
                                            </div>
                                            -->
                                            <div class="col-md-2">
                                                <button class="btn btn-outline-secondary w-100 text-nowrap" @click="limpiarFiltros" @mouseup="$event.target.blur()">
                                                    <i class="la la-undo me-1"></i> Limpiar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tabla -->
                                <div v-if="cotizacionesFiltradas.length > 0">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5 class="mb-0">Cursos</h5>
                                                <div>
                                                    <button class="btn btn-outline-secondary btn-sm me-1">Excel</button>
                                                    <button class="btn btn-outline-secondary btn-sm">PDF</button>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle table-cotizaciones">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="col-curso">Curso</th>
                                                            <th style="text-align: center;">Estado</th>
                                                            <th style="text-align: center;">Responsable</th>
                                                            <th style="text-align: center;">Modalidad</th>
                                                            <th class="col-num" style="text-align: center;">Participantes</th>
                                                            <th class="col-pago_anticipado" style="text-align: center;">Pago anticipado</th>
                                                            <th class="col-validez" style="text-align: center;">Validez</th>
                                                            <th style="text-align: center;">Monto estimado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-for="curso in cotizacionesFiltradas">
                                                            <!-- fila principal -->
                                                            <tr @click="curso.multiple && (curso.abierto = !curso.abierto)" style="cursor:pointer;">
                                                                <td>
                                                                    <i 
                                                                    v-if="curso.multiple" 
                                                                    class="la fw-bold me-2 transition-angle"
                                                                    :class="curso.abierto ? 'la-angle-down text-primary' : 'la-angle-right text-secondary'"
                                                                    style="font-size: 1.2rem; vertical-align: middle;"
                                                                    ></i>
                                                                    {{ curso.nombreCurso }}
                                                                    <span v-if="curso.multiple" class="badge badge-info ml-2" style="font-size: 0.75rem;">Comparativa ({{ curso.detalles.length }})</span>
                                                                    <span v-else class="badge badge-success ml-2" style="font-size: 0.75rem;">Individual</span>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <template v-if="!curso.multiple">
                                                                        <div class="position-relative d-inline-block" style="width:120px;">
                                                                        <select
                                                                            class="form-control form-control-sm rounded text-center fw-semibold text-secondary"
                                                                            :value="curso.detalles[0].estatus"
                                                                            @change="actualizarEstadoCotizacion($event, curso.detalles[0])"
                                                                            style="
                                                                            appearance: none;
                                                                            -webkit-appearance: none;
                                                                            -moz-appearance: none;
                                                                            cursor: pointer;
                                                                            padding-right: 25px;
                                                                            height: 35px;
                                                                            "
                                                                        >
                                                                            <option value="Enviada">Enviada</option>
                                                                            <option value="Aprobada">Aprobada</option>
                                                                            <option value="Rechazada">Rechazada</option>
                                                                        </select>
                                                                        </div>
                                                                    </template>
                                                                    <span v-else>---</span>
                                                                </td>
                                                                <td style="text-align: center;">{{ !curso.multiple ? (curso.detalles[0].responsable || 'Sin asignar') : '---' }}</td>
                                                                <td style="text-align: center;">{{ !curso.multiple ? curso.detalles[0].modalidad : '---' }}</td>
                                                                <td style="text-align: center;">{{ !curso.multiple ? curso.detalles[0].cantidadParticipantes : '---' }}</td>
                                                                <td style="text-align: center;">{{ !curso.multiple ? curso.detalles[0].pagoAnticipado : '---' }}</td>
                                                                <td style="text-align: center;">{{ !curso.multiple ? curso.detalles[0].validez : '---' }}</td>
                                                                <td style="text-align: center;">${{ !curso.multiple ? curso.detalles[0].total.toLocaleString() : '---' }}</td>
                                                            </tr>

                                                            <!-- filas detalle -->
                                                            <tr v-if="curso.multiple && curso.abierto"
                                                                v-for="det in curso.detalles"
                                                                :key="det.id"
                                                                class="table-active">
                                                                <td style="padding-left:30px;">---</td>
                                                                <td style="text-align: center;">
                                                                <select class="form-select border border-secondary text-secondary fw-bold"
                                                                    style="width:100px; height:40px; display:inline-block; cursor:pointer; border-radius: 5px; text-align-last: center;"
                                                                    :value="det.estatus"
                                                                    @change="actualizarEstadoCotizacion($event, det)"
                                                                    style="min-width:110px;">
                                                                    <option value="Enviada">Enviada</option>
                                                                    <option value="Aprobada">Aprobada</option>
                                                                    <option value="Rechazada">Rechazada</option>
                                                                </select>
                                                                </td>
                                                                <td style="text-align: center;">{{ det.responsable || 'Sin asignar' }}</td>
                                                                <td style="text-align: center;">{{ det.modalidad }}</td>
                                                                <td style="text-align: center;">{{ det.cantidadParticipantes }}</td>
                                                                <td style="text-align: center;">{{ det.pagoAnticipado }}</td>
                                                                <td style="text-align: center;">{{ det.validez }}</td>
                                                                <td style="text-align: center;">${{ det.total.toLocaleString() }}</td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-else class="col-12">
                                    <div class="d-flex justify-content-center align-items-center" style="min-height:150px;">
                                        <div class="card border shadow-sm w-100 text-center" style="max-width:500px;">
                                            <div class="card-body text-muted py-5">
                                                <i class="la la-file-alt mb-3" style="font-size:2rem; color: black;"></i>
                                                <p class="mb-0">No hay cotizaciones disponibles</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>    
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal para agregar curso -->
            <div class="modal fade" id="modalAgregarCurso" tabindex="-1" role="dialog" aria-labelledby="modalAgregarCursoLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalAgregarCursoLabel">Agregar curso al Lead</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="cursoSelect">Seleccionar curso <span class="text-danger">*</span></label>
                                <select v-model="cursoSeleccionadoModal" class="form-control" id="cursoSelect" @change="cargarFechasCurso">
                                    <option value="">Selecciona un curso...</option>
                                    <option v-for="c in cursosDisponibles" :key="c.id" :value="c.id">
                                        {{ c.nombre }}
                                    </option>
                                </select>
                            </div>
                            
                            <!-- Fecha del curso -->
                            <div v-if="cursoSeleccionadoModal" class="form-group">
                                <label>Seleccionar fecha *</label>
                                <select v-model="fechaSeleccionadaModal" class="form-control" :disabled="cargandoFechas">
                                    <option value="">Seleccionar fecha...</option>
                                    <option v-for="fecha in fechasDisponibles" :key="fecha.id" :value="fecha.id">
                                        {{ fecha.fecha_formateada }} ({{ fecha.modalidad_nombre }})
                                    </option>
                                </select>
                                
                                <!-- Mostrar estado de carga -->
                                <div v-if="cargandoFechas" class="alert alert-info mt-2">
                                    <i class="fas fa-spinner fa-spin"></i> Cargando fechas disponibles...
                                </div>
                                
                                <!-- Mostrar aviso solo si no está cargando Y no hay fechas -->
                                <div v-else-if="!cargandoFechas && fechasDisponibles.length === 0" class="alert alert-warning mt-2">
                                    <i class="fas fa-exclamation-triangle"></i> Este curso no tiene fechas disponibles actualmente.
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button @click="agregarCursoAlLead()" type="button" class="btn btn-primary font-weight-bold" :disabled="!cursoSeleccionadoModal || !fechaSeleccionadaModal || cargandoFechas">
                                Agregar curso
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal para agregar seguimiento -->
            <div class="modal fade" id="modalCrearSeguimiento" tabindex="-1" role="dialog" aria-labelledby="modalCrearSeguimientoLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalCrearSeguimientoLabel">
                                {{ modoEdicion ? 'Editar seguimiento' : 'Nuevo seguimiento' }}
                            </h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <div v-if="mensajeError" class="alert alert-danger">
                                {{ mensajeError }}
                            </div>

                            <div class="form-group">
                                <label>Fecha último contacto</label>
                                <input
                                    v-model="fechaUltimoContacto"
                                    type="date"
                                    class="form-control"
                                    :readonly="modoEdicion"
                                    :class="{ 'bg-light': modoEdicion }"
                                >
                            </div>

                            <div class="form-group">
                                <label>Fecha próximo contacto</label>
                                <input
                                    v-model="fechaProximoContacto"
                                    type="date"
                                    class="form-control"
                                    :min="fechaUltimoContacto">
                            </div>

                            <div class="form-group">
                                <label>Notas</label>
                                <textarea
                                    v-model="notasSeguimiento"
                                    class="form-control"
                                    rows="3"
                                ></textarea>
                            </div>

                            <!-- Campo STATUS actualizado -->
                            <div class="form-group">
                                <label>Status</label>
                                <select v-model="estadoSeguimiento" class="form-control">
                                    <option value="Nuevo">Nuevo</option>
                                    <option value="Interesado">Interesado</option>
                                    <option value="Contactado">Contactado</option>
                                    <option value="Cotizado">Cotizado</option>
                                    <option value="Propuesta">Propuesta</option>
                                    <option value="Seguimiento">Seguimiento</option>
                                    <option value="Aprobado">Aprobado</option>
                                    <option value="Rechazado">Rechazado</option>
                                </select>
                            </div>
                        </div>
                        <!-- Boton para agregar o editar seguimiento -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button
                                @click="guardarSeguimiento()"
                                type="button"
                                class="btn btn-primary">
                                {{ modoEdicion ? 'Actualizar seguimiento' : 'Guardar seguimiento' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <!-- INICIO de Offcanvas -->
            <button @click="toggleAgenda(true)"
                class="btn btn-primary rounded-pill shadow position-fixed bottom-0 right-0 m-4 z-3">
                Abrir agenda
            </button>

            <!-- PANEL agenda -->
            <div id="agendaPanel"
                class="position-fixed top-0 bottom-0 right-0 bg-white shadow-lg d-flex flex-column"
                style="width: 22rem; transition: transform .3s ease-in-out;"
                :class="agendaAbierta ? 'show-agenda' : 'hide-agenda'">

                
                <!-- Encabezado fijo -->
                <div class="offcanvas-header custom-header">
                    <h5 class="offcanvas-title mb-0">Mi agenda</h5>
                    <button @click="toggleAgenda(false)" type="button" class="btn-close-custom" aria-label="Cerrar">✕</button>
                </div>


                <!-- Input -->
                <div class="d-flex gap-2 p-3">
                    <textarea v-model="noteInput" rows="2" placeholder="Escribe tu nota..."
                        class="form-control flex-grow-1" style="height: 40px; resize: none;"></textarea>
                    <button @click="addNote"
                        class="btn btn-primary d-flex align-items-center justify-content-center fw-bold"
                        style="width: 40px; height: 40px; margin-top: 0px;">+</button>
                </div>

                <!-- Tabs azules -->
                <ul class="nav nav-pills nav-fill mx-3 mb-3 rounded-pill overflow-hidden small bg-light" style="font-size: 12px;">
                    <li class="nav-item">
                        <a href="#" @click.prevent="activeTab = 'todo'"
                            class="nav-link"
                            :class="{ 'active bg-primary text-white': activeTab === 'todo', 'text-primary': activeTab !== 'todo' }">
                            Por hacer
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" @click.prevent="activeTab = 'done'"
                            class="nav-link"
                            :class="{ 'active bg-primary text-white': activeTab === 'done', 'text-primary': activeTab !== 'done' }">
                            Hechos
                        </a>
                    </li>
                </ul>

                <!-- Lista de pendientes -->
                <div v-show="activeTab === 'todo'" class="flex-grow-1 overflow-auto px-3 pb-3">
                    <div v-for="(note, index) in notesTodo":key="note.id"class="bg-light p-3 rounded shadow-sm mb-2 d-flex flex-column">
                        <!-- Texto de la nota -->
                        <div class="small text-dark text-break mb-2" style="font-size: 12px;">
                            {{ note.content }}
                        </div>
                        <!-- Botones debajo -->
                        <div class="d-flex justify-content-between" style="font-zise: 12px;">
                            <button @click="marcarHecho(note, index)" class="btn btn-success btn-sm">
                                <i class="la la-check me-1"></i> Hecho
                            </button>
                            <button @click="openDeleteModal(note, index, 'todo')" class="btn btn-danger btn-sm">
                                <i class="la la-trash me-1"></i> Eliminar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Lista de hechos -->
                <div v-show="activeTab === 'done'" class="flex-grow-1 overflow-auto px-3 pb-3">
                    <div v-for="(note, index) in notesDone" :key="note.id"
                        class="bg-success-subtle p-3 rounded shadow-sm mb-2 d-flex flex-column">
                        
                        <!-- Texto de la nota -->
                        <div class="small text-dark text-break mb-2" style="font-size: 12px;">
                        {{ note.content }}
                        </div>

                        <!-- Botón debajo -->
                        <div class="d-flex justify-content-end" style="font-size: 12px;">
                        <button @click="openDeleteModal(note, index, 'done')" class="btn btn-danger btn-sm">
                            <i class="la la-trash me-1"></i> Eliminar
                        </button>
                        </div>
                    </div>
                </div>
            </div>
        <!-- FIN de offcanvas -->
        </div>
    </div>
</section>

<!-- INICIA: Modal para crear/editar lead -->
<section id="caler-leads-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalLeadLabel" aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLeadLabel">{{ modalModo === 'nuevo' ? 'Nuevo Lead' : 'Editar Lead' }}</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre</label>
                    <input v-model="leadSeleccionado.NOMBRE" type="text" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input v-model="leadSeleccionado.EMAIL" type="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input v-model="leadSeleccionado.TELEFONO" type="text" class="form-control">
                </div>
                <div class="form-group">
                    <label>Empresa</label>
                    <input v-model="leadSeleccionado.EMPRESA" type="text" class="form-control">
                </div>
                <div class="form-group">
                    <label>Último contacto</label>
                    <input v-model="leadSeleccionado.FECHA_ULTIMO_CONTACTO" type="date" class="form-control">
                </div>
                <div class="form-group">
                    <label>Próximo contacto</label>
                    <input v-model="leadSeleccionado.FECHA_PROXIMO_CONTACTO" type="date" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" @click="guardarLead()">Guardar</button>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Modal para crear/editar lead -->

<!-- INICIA: Modal para crear/editar Seguimiento -->
<section id="modalCrearSeguimiento" 
        class="modal fade" tabindex="-1" 
        role="dialog" aria-labelledby="modalSeguimientoLabel" 
        aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="modalSeguimientoLabel">
                    {{ modoEdicion ? 'Editar Seguimiento' : 'Nuevo Seguimiento' }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <!-- Fecha último contacto -->
                <div class="mb-3">
                    <label for="fechaUltimoContacto" class="form-label">Fecha último contacto</label>
                    <input id="fechaUltimoContacto" v-model="fechaUltimoContacto" type="date" class="form-control">
                </div>
                <!-- Fecha próximo contacto -->
                <div class="mb-3">
                    <label for="fechaProximoContacto" class="form-label">Fecha próximo contacto</label>
                    <input id="fechaProximoContacto" v-model="fechaProximoContacto" type="date" class="form-control">
                </div>
                <!-- Notas -->
                <div class="mb-3">
                    <label for="notasSeguimiento" class="form-label">Notas</label>
                    <textarea id="notasSeguimiento" v-model="notasSeguimiento" class="form-control" rows="3" required></textarea>
                </div>
                <!-- Estado -->
                <div class="mb-3">
                    <label for="estadoSeguimiento" class="form-label">Estado</label>
                    <select id="estadoSeguimiento" v-model="estadoSeguimiento" class="form-control" required>
                        <option value="Nuevo">Nuevo</option>
                        <option value="Interesado">Interesado</option>
                        <option value="Contactado">Contactado</option>
                        <option value="Cotizado">Cotizado</option>
                        <option value="Propuesta">Propuesta</option>
                        <option value="Seguimiento">Seguimiento</option>
                        <option value="Aprobado">Aprobado</option>
                        <option value="Rechazado">Rechazado</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" 
                        @click="crearSeguimientoCurso()">
                    {{ modoEdicion ? 'Actualizar' : 'Guardar Seguimiento' }}
                </button>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Modal para crear/editar Seguimiento -->