<style>
    .center{
        text-align: center;
    }
    
    .notas-preview {
        max-height: 2.6em;        
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .btn-paginacion {
        border: none;
        background-color: transparent;
        color: #7a869a;
        padding: 5px 10px;
        margin: 0 2px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 14px;
        transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
        min-width: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }


    .btn-paginacion:hover:not(.active):not(.disabled) {
        background-color: #e9eef5;
        color: #004ecc;
    }

    .btn-paginacion.active {
        background-color: #004ecc;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(0, 78, 204, 0.35);
    }

    .btn-paginacion.btn-texto {
        background-color: #f1f3f5;
        color: #8a94a6;
        padding: 5px 15px;
    }

    .btn-paginacion.btn-texto:hover:not(.disabled) {
        background-color: #dde3ea;
        color: #004ecc;
    }

    .btn-paginacion.disabled,
    .btn-paginacion:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .btn-paginacion.disabled:hover,
    .btn-paginacion:disabled:hover {
        background-color: inherit;
        color: inherit;
    }
    .btn-paginacion.active {
        animation: pop 0.15s ease-in-out;
    }

    @keyframes pop {
        0% { transform: scale(0.95); }
        100% { transform: scale(1); }
    }

    .text-muted.small {
        font-size: 0.9rem;
        font-weight: 400;
    }
</style>

<!-- INICIA: Subheader de la vista -->
<section class="subheader subheader-solid" id="caler-cursos-subheader" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center flex-wrap mr-10">
            <h3 class="text-dark font-weight-bold mt-2 mb-2 mr-2">Cursos</h3>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <!-- <span class="text-muted font-size-lg mt-2 mb-2">Gestiona cursos</span> -->
        </div>
        <div class="d-flex align-items-center flex-grow-1 justify-content-between" style="gap: 1rem;">
            <!-- Filtros -->
            <div class="d-flex align-items-center" style="gap: 1rem;">
                <div class="input-group input-group-md" style="width: 380px;">
                    <input v-model="filtroBusqueda" type="text" class="form-control form-control-md"
                        placeholder="Buscar por nombre de curso, palabra clave o id...">
                    <div class="input-group-append">
                        <span class="input-group-text"><i class="la la-search"></i></span>
                    </div>
                </div>
                <select v-model="filtroModalidad" class="form-control form-control-md" style="max-width: 200px;">
                    <option value="">Todas las modalidades</option>
                    <option v-for="modalidad in modalidades" :key="modalidad" :value="modalidad">{{ modalidad }}
                    </option>
                </select>
                <select v-model="filtroMes" class="form-control form-control-md" style="max-width: 180px;">
                    <option v-for="mes in meses" :key="mes.value" :value="mes.value">{{ mes.label }}</option>
                </select>
                <select v-model="filtroEstatus" class="form-control form-control-md" style="max-width: 150px;">
                    <option value="">Estatus general</option>
                    <option value="proximo">Próximo</option>
                    <option value="activo">Activo</option>
                    <option value="vencido">Vencido</option>
                </select>
                <span class="text-muted" style="white-space: nowrap;">{{ totalResultados }} resultados</span>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<section class="content d-flex flex-column flex-column-fluid" id="caler-cursos-app"
    style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="card card-custom">
                <div class="card-body table-responsive">
                    <table class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th>NO. CURSO</th>
                                <th>Nombre</th>
                                <th>Fecha</th>
                                <th>Duración (horas)</th>
                                <th>Costo</th>
                                <th>Modalidad</th> <!-- Regular, Sabatino, Corto -->
                                <th>Horario</th>
                                <th>Asistencia</th> <!-- Presencial o sincrono -->
                                <th>Estatus</th> <!-- Próximo o vencido -->
                                <th>Inscritos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="curso in cursos">
                                <tr>
                                    <td>{{ curso.ID_CURSO }}</td>
                                    <td>{{ curso.NOMBRE_CURSO }}</td>
                                    <td>
                                        <span class="badge font-weight-normal mr-1 mb-1"
                                            style="font-size:0.95em; background-color:#e1f0fa; color:#1976d2; padding:0.35em 0.7em; border-radius:0.7em;">
                                            {{ curso.PERIODO }}
                                        </span>
                                    </td>
                                    <td>{{ curso.DURACION_HORAS }}</td>
                                    <td>${{ curso.COSTO }}</td>
                                    <td>{{ curso.MODALIDAD }}</td>
                                    <td>{{ curso.HORARIO_DETALLE || 'Sin horario' }}</td>
                                    <td>{{ curso.ASISTENCIA }}</td>
                                    <td>
                                        <span :style="{
                                            backgroundColor: getColorFondoEstatus(curso.ESTATUS),
                                            color: getColorTextoEstatus(curso.ESTATUS),
                                            padding: '0.4em 0.7em',
                                            borderRadius: '0.7em',
                                            fontWeight: '500',
                                            fontSize: '0.9em'
                                        }">
                                            {{ curso.ESTATUS }}
                                        </span>
                                    </td>
                                    <td>
                                        <span :style="{
                                            backgroundColor: curso.CUMPLE_MINIMO ? '#e8f5e9' : '#ffebee',
                                            color: curso.CUMPLE_MINIMO ? '#2e7d32' : '#c62828',
                                            padding: '0.4em 0.7em',
                                            borderRadius: '0.7em',
                                            fontWeight: '500'
                                        }">
                                            {{ curso.INSCRITOS }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group dropdown">
                                            <button type="button"
                                                class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-1 dropdown-toggle"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Opciones
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a @click="verDetallesInscripciones(curso)"
                                                    class="dropdown-item">Detalles</a>
                                                <div class="dropdown-divider"></div>
                                                <a @click="curso.ESTATUS !== 'Vencido' && agregarParticipante(curso)"
                                                    :class="{'dropdown-item': true, 'disabled': curso.ESTATUS === 'Vencido'}"
                                                    :style="curso.ESTATUS === 'Vencido' ? 'opacity: 0.5; cursor: not-allowed; pointer-events: none;' : ''"
                                                    :title="curso.ESTATUS === 'Vencido' ? 'No se pueden agregar participantes a cursos vencidos' : ''">Agregar
                                                    participante</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-3 px-3">
                        <div class="text-muted small">
                            Mostrando {{ rangoMostrado.inicio }} a {{ rangoMostrado.fin }} de {{ total_registros }} registros
                        </div>

                        <div class="d-flex align-items-center">
                            <button
                                @click="paginaAnterior"
                                :disabled="pagina_actual === 1"
                                class="btn-paginacion btn-texto"
                                :class="{ disabled: pagina_actual === 1 }">
                                Anterior
                            </button>

                            <button
                                v-for="pagina in total_paginas"
                                :key="pagina"
                                @click="irAPagina(pagina)"
                                class="btn-paginacion"
                                :class="{ active: pagina === pagina_actual }">
                                {{ pagina }}
                            </button>

                            <button
                                @click="paginaSiguiente"
                                :disabled="pagina_actual === total_paginas"
                                class="btn-paginacion btn-texto"
                                :class="{ disabled: pagina_actual === total_paginas }">
                                Siguiente
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Cuerpo de la vista -->

<!-- Modal para agregar participante -->
<section id="caler-cursos-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalCursoLabel"
    aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFFFFF; border-bottom: 1px solid #E4E6EF;">
                <h5 class="modal-title text-dark" id="modalCursoLabel">
                    <i class="fas fa-graduation-cap text-primary mr-2"></i>
                    Agregar participante
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Selector de tipo de participante -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="text-primary font-weight-bold mb-3">Tipo de participante</h6>
                        <div class="form-group mb-0">
                            <div class="radio-inline">
                                <label class="radio radio-primary">
                                    <input type="radio" v-model="tipoParticipante" value="nuevo" checked>
                                    <span></span>
                                    Nuevo lead
                                </label>
                                <label class="radio radio-primary ml-4">
                                    <input type="radio" v-model="tipoParticipante" value="existente">
                                    <span></span>
                                    Lead existente
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Formulario para nuevo lead -->
                <div v-if="tipoParticipante === 'nuevo'">
                    <!-- Información personal del participante -->
                    <div class="card border-0 shadow-sm mb-2">
                        <div class="card-body pb-2">
                            <h6 class="text-primary font-weight-bold mb-3">
                                Información del participante
                            </h6>
                            <div class="form-group">
                                <label class="font-weight-semibold">Nombre completo *</label>
                                <input v-model="nuevoParticipante.NOMBRE" type="text" class="form-control"
                                    placeholder="Nombre del participante" required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-semibold">Email *</label>
                                <input v-model="nuevoParticipante.EMAIL" type="email" class="form-control"
                                    placeholder="usuario@ejemplo.com" required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-semibold">Teléfono *</label>
                                <input v-model="nuevoParticipante.TELEFONO" type="text" class="form-control"
                                    placeholder="+52 123 456 7890" required>
                            </div>
                        </div>
                    </div>
                    <!-- Información empresarial del participante -->
                    <div class="card border-0 shadow-sm mb-2">
                        <div class="card-body pt-2 pb-2">
                            <h6 class="text-primary font-weight-bold mb-3">
                                Información empresarial
                            </h6>
                            <div class="form-group">
                                <label class="font-weight-semibold">Organización/empresa *</label>
                                <input v-model="nuevoParticipante.EMPRESA" type="text" class="form-control"
                                    placeholder="Nombre de la organización/empresa" required>
                            </div>
                        </div>
                    </div>
                    <!-- Fechas de contacto -->
                    <div class="card border-0 shadow-sm mb-2" style="margin-top: -0.5rem;">
                        <div class="card-body pt-2 pb-2">
                            <h6 class="text-primary font-weight-bold mb-3">
                                Fechas de contacto
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-semibold">Fecha último contacto</label>
                                        <input v-model="nuevoParticipante.FECHA_ULTIMO_CONTACTO" type="date"
                                            class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-semibold">Fecha próximo contacto</label>
                                        <input v-model="nuevoParticipante.FECHA_PROXIMO_CONTACTO" type="date"
                                            class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Estado del lead
                    <div class="card border-0 shadow-sm mb-1" style="margin-top: -0.5rem;">
                        <div class="card-body pt-2 pb-2">
                            <div class="form-group mb-0">
                                <div class="checkbox-inline">
                                    <label class="checkbox checkbox-primary">
                                        <input v-model="nuevoParticipante.ES_LEAD" type="checkbox">
                                        <span></span>
                                        Registrar como lead
                                    </label>
                                    <span class="form-text text-muted">
                                        Si está marcado, el participante se registrará como lead, de lo contrario
                                        solamente
                                        como usuario regular.
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
                <!-- Buscar lead existente -->
                <div v-if="tipoParticipante === 'existente'">
                    <div class="card border-0 shadow-sm mb-2">
                        <div class="card-body">
                            <h6 class="text-primary font-weight-bold mb-3">Buscar y seleccionar leads existentes</h6>
                            <div class="form-group">
                                <label class="font-weight-semibold">Buscar por email o nombre</label>
                                <input v-model="busquedaLead" type="text" class="form-control"
                                    placeholder="Ingresa email o nombre del lead" @input="buscarLeads">
                                <small class="form-text text-muted">Puedes seleccionar múltiples leads para inscribirlos
                                    al curso</small>
                            </div>
                            <!-- Resultados de búsqueda -->
                            <div v-if="resultadosBusqueda.length > 0" class="mt-3">
                                <h6 class="text-primary font-weight-bold mb-2">Resultados de búsqueda:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Email</th>
                                                <th>Teléfono</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="lead in resultadosBusqueda" :key="lead.ID"
                                                :class="{ 'table-success': estaSeleccionado(lead.ID) }">
                                                <td class="align-middle">
                                                    <strong>{{ lead.NOMBRE }}</strong>
                                                </td>
                                                <td class="align-middle">
                                                    {{ lead.EMAIL }}
                                                </td>
                                                <td class="align-middle">
                                                    {{ lead.TELEFONO }}
                                                </td>
                                                <td class="align-middle">
                                                    <button @click="toggleSeleccionLead(lead)" class="btn btn-sm"
                                                        :class="estaSeleccionado(lead.ID) ? 'btn-danger' : 'btn-primary'">
                                                        <i class="fas"
                                                            :class="estaSeleccionado(lead.ID) ? 'fa-times' : 'fa-plus'"></i>
                                                        {{ estaSeleccionado(lead.ID) ? 'Quitar' : 'Agregar' }}
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div v-if="busquedaLead && resultadosBusqueda.length === 0"
                                class="mt-3 text-center text-muted">
                                <i class="fas fa-search fa-2x mb-2"></i><br>
                                No se encontraron leads con ese criterio
                            </div>
                            <!-- Leads seleccionados -->
                            <div v-if="leadsSeleccionados.length > 0" class="mb-3">
                                <h6 class="text-primary font-weight-bold mb-2">Leads seleccionados ({{
                                    leadsSeleccionados.length }}):</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Email</th>
                                                <th>Teléfono</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(lead, index) in leadsSeleccionados" :key="lead.ID">
                                                <td class="align-middle">
                                                    <strong>{{ lead.NOMBRE }}</strong>
                                                </td>
                                                <td class="align-middle">
                                                    {{ lead.EMAIL }}
                                                </td>
                                                <td class="align-middle">
                                                    {{ lead.TELEFONO }}
                                                </td>
                                                <td class="align-middle">
                                                    <button @click="removerLead(index)"
                                                        class="btn btn-icon btn-light btn-sm btn-text-danger btn-hover-danger"
                                                        title="Remover lead">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <button @click="limpiarSeleccion" class="btn btn-sm btn-outline-danger mt-2">
                                    <i class="fas fa-trash mr-1"></i> Limpiar todos
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light-primary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cerrar
                </button>
                <button type="button" class="btn btn-primary" @click="guardarParticipante()" :disabled="guardando">
                    <i class="fas fa-save mr-2"></i>
                    <span v-if="guardando">Guardando...</span>
                    <span v-else>Guardar</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Modal para ver detalles de inscripciones -->
<section id="caler-cursos-detalles-modal" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="modalDetallesLabel" aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFFFFF; border-bottom: 1px solid #E4E6EF;">
                <h5 class="modal-title text-dark" id="modalDetallesLabel">
                    <i class="fas fa-users text-primary mr-2"></i>
                    Participantes - {{ nombreCurso }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Resumen del curso -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary font-weight-bold mb-3">Información del curso</h6>
                                <p><strong>Nombre:</strong> {{ nombreCurso }}</p>
                                <p><strong>Modalidad:</strong> {{ modalidad }}</p>
                                <p><strong>Horario:</strong> {{ horario }}</p>
                                <p><strong>Período:</strong> {{ periodo }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary font-weight-bold mb-3">Estadísticas</h6>
                                <p><strong>Total de inscritos:</strong>
                                    <span :style="{
                                        backgroundColor: totalParticipantesReales >= 6 ? '#e8f5e9' : '#ffebee',
                                        color: totalParticipantesReales >= 6 ? '#2e7d32' : '#c62828',
                                        padding: '0.4em 0.7em',
                                        borderRadius: '0.7em',
                                        fontWeight: '500'
                                    }">
                                        {{ totalParticipantesReales }}
                                    </span>
                                </p>
                                <p><strong>Cupo mínimo:</strong>
                                    <span class="badge"
                                        :class="totalParticipantesReales >= 6 ? 'badge-success' : 'badge-warning'">
                                        {{ totalParticipantesReales }}/6
                                    </span>
                                </p>
                                <p><strong>Estatus:</strong>
                                    <span class="badge" :style="{
                                        backgroundColor: getColorFondoEstatus(estatus),
                                        color: getColorTextoEstatus(estatus)
                                    }">
                                        {{ estatus }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Lista de participantes -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="text-primary font-weight-bold mb-0">
                            <i class="fas fa-list mr-2"></i>
                            Lista de Participantes
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Contacto</th>
                                        <th>Cotización</th>
                                        <th>Inscrito</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="grupo in inscripcionesFiltradas">
                                        <!-- Fila principal -->
                                        <tr
                                            :key="grupo.tipo === 'individual' ? grupo.leadPrincipal.ID : grupo.seguimiento">
                                            <td class="align-middle">
                                                <strong>{{ grupo.leadPrincipal.NOMBRE }}</strong>
                                                <div v-if="(grupo.tipo === 'grupal' || grupo.tipo === 'grupal_sin_lead') && grupo.inscritos.length > 0"
                                                    class="mt-1">
                                                    <button @click="toggleExpand(grupo)"
                                                        class="btn btn-sm btn-outline-primary btn-icon">
                                                        <i
                                                            :class="expandedGrupos[grupo.seguimiento] ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                                                    </button>
                                                    <small class="text-muted ml-2">Inscritos: {{ grupo.inscritos.length
                                                        }}</small>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex flex-column">
                                                    <!-- Empresa (si existe) -->
                                                    <div v-if="grupo.leadPrincipal.EMPRESA" class="mb-1">
                                                        <span class="text-dark">
                                                            {{ grupo.leadPrincipal.EMPRESA }}
                                                        </span>
                                                    </div>
                                                    <!-- Email -->
                                                    <div v-if="grupo.leadPrincipal.EMAIL" class="mb-1">
                                                        <a :href="`mailto:${grupo.leadPrincipal.EMAIL}`"
                                                            class="text-primary">
                                                            {{ grupo.leadPrincipal.EMAIL }}
                                                        </a>
                                                    </div>
                                                    <div v-else class="mb-1 text-muted small">
                                                        <i class="fas fa-envelope fa-xs mr-1"></i>
                                                        Sin email
                                                    </div>
                                                    <!-- Teléfono -->
                                                    <div v-if="grupo.leadPrincipal.TELEFONO">
                                                        <a class="text-dark"
                                                            :href="`https://wa.me/${grupo.leadPrincipal.TELEFONO.replace(/\D/g, '')}`"
                                                            target="_blank">
                                                            {{ grupo.leadPrincipal.TELEFONO }}
                                                        </a>
                                                    </div>
                                                    <div v-else class="text-muted small">
                                                        <i class="fas fa-phone fa-xs mr-1"></i>
                                                        Sin teléfono
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <template v-if="grupo.leadPrincipal && grupo.leadPrincipal.ID">
                                                    <select :value="grupo.leadPrincipal.COTIZACION || 'En proceso'"
                                                        @change="cambiarEstadoCotizacion($event, grupo.leadPrincipal)"
                                                        class="form-control form-control-sm">
                                                        <option value="En proceso">En proceso</option>
                                                        <option value="Completa">Completa</option>
                                                    </select>
                                                </template>
                                                <template v-else>
                                                    <span class="text-muted small">
                                                        <!-- No es lead principal -->
                                                    </span>
                                                </template>
                                            </td>
                                            <td class="align-middle">
                                                <span
                                                    :class="grupo.leadInscrito ? 'badge badge-success' : 'badge badge-warning'">
                                                    {{ grupo.leadInscrito ? 'Sí' : 'No' }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <div class="btn-group dropdown">
                                                    <button type="button"
                                                        class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-1 dropdown-toggle"
                                                        data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false">
                                                        Opciones
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a @click="cotizarInscripcion(grupo.leadPrincipal)"
                                                            class="dropdown-item">
                                                            Cotizar
                                                        </a>
                                                        <a v-if="grupo.tipo === 'grupal' || grupo.tipo === 'grupal_sin_lead'"
                                                            @click="abrirAgregarParticipanteGrupo(grupo)"
                                                            class="dropdown-item">
                                                            Agregar
                                                        </a>
                                                        <div v-if="grupo.leadInscrito" class="dropdown-divider"></div>
                                                        <a v-if="grupo.leadInscrito"
                                                            @click="eliminarParticipante(grupo.leadPrincipal)"
                                                            class="dropdown-item text-danger">
                                                            Eliminar
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <template
                                            v-if="(grupo.tipo === 'grupal' || grupo.tipo === 'grupal_sin_lead') && expandedGrupos[grupo.seguimiento]">
                                            <tr v-for="inscrito in grupo.inscritos" :key="inscrito.ID">
                                                <td class="align-middle pl-5">
                                                    <i class="fas fa-user-friends text-muted mr-2"></i>
                                                    {{ inscrito.NOMBRE }}
                                                </td>
                                                <td class="align-middle">
                                                    <div class="d-flex flex-column">
                                                        <!-- Empresa (si existe) -->
                                                        <div v-if="inscrito.EMPRESA" class="mb-1">
                                                            <span class="text-dark">
                                                                {{ inscrito.EMPRESA }}
                                                            </span>
                                                        </div>
                                                        <!-- Email -->
                                                        <div v-if="inscrito.EMAIL" class="mb-1">
                                                            <a :href="`mailto:${inscrito.EMAIL}`" class="text-primary">
                                                                {{ inscrito.EMAIL }}
                                                            </a>
                                                        </div>
                                                        <div v-else class="mb-1 text-muted small">
                                                            <i class="fas fa-envelope fa-xs mr-1"></i>
                                                            Sin email
                                                        </div>
                                                        <!-- Teléfono -->
                                                        <div v-if="inscrito.TELEFONO">
                                                            <a class="text-dark"
                                                                :href="`https://wa.me/${inscrito.TELEFONO.replace(/\D/g, '')}`"
                                                                target="_blank">
                                                                {{ inscrito.TELEFONO }}
                                                            </a>
                                                        </div>
                                                        <div v-else class="text-muted small">
                                                            <i class="fas fa-phone fa-xs mr-1"></i>
                                                            Sin teléfono
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <span class="text-muted small">
                                                    </span>
                                                </td>
                                                <td class="align-middle">
                                                    <span class="badge badge-success">Sí</span>
                                                </td>
                                                <td class="align-middle">
                                                    <div class="btn-group dropdown">
                                                        <button type="button"
                                                            class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-1 dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            Opciones
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <a @click="abrirEditarInscrito(inscrito)"
                                                                class="dropdown-item">
                                                                Editar
                                                            </a>
                                                            <div class="dropdown-divider"></div>
                                                            <a @click="eliminarInscrito(inscrito)"
                                                                class="dropdown-item text-danger">
                                                                Eliminar
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </template>
                                    <tr v-if="inscripcionesFiltradas.length === 0">
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="fas fa-users fa-2x mb-2"></i><br>
                                            No hay participantes registrados
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light-primary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cerrar
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Modal para editar inscrito -->
<section id="modal-editar-inscrito" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFFFFF; border-bottom: 1px solid #E4E6EF;">
                <h5 class="modal-title text-dark">
                    <i class="fas fa-users text-primary mr-2"></i>
                    Editar participante
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-primary"
                    style="background-color: #0066AC; color: white; border-color: #0066AC;">
                    <i class="fas fa-info-circle mr-2"></i>
                    Editando a: <strong>{{ formulario.NOMBRE }}</strong><br>
                    <small style="color: rgba(255, 255, 255, 0.8);">Se mantiene la empresa asignada al grupo. Para
                        cambiarla, edite el lead principal.</small>
                </div>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-semibold">Nombre completo *</label>
                            <input v-model="formulario.NOMBRE" type="text" class="form-control"
                                placeholder="Nombre del participante" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-semibold">Email *</label>
                            <input v-model="formulario.EMAIL" type="email" class="form-control"
                                placeholder="usuario@ejemplo.com" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-semibold">Teléfono *</label>
                            <input v-model="formulario.TELEFONO" type="text" class="form-control"
                                placeholder="+52 123 456 7890" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-semibold">Fecha último contacto</label>
                                    <input v-model="formulario.FECHA_ULTIMO_CONTACTO" type="date" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-semibold">Fecha próximo contacto</label>
                                    <input v-model="formulario.FECHA_PROXIMO_CONTACTO" type="date" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cancelar
                </button>
                <button type="button" class="btn btn-primary" @click="guardarEdicion" :disabled="guardando">
                    <i class="fas fa-save mr-2"></i>
                    <span v-if="guardando">Guardando...</span>
                    <span v-else>Guardar</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Modal para agregar participante a grupo -->
<section id="modal-agregar-participante-grupo" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true"
    v-cloak>
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFFFFF; border-bottom: 1px solid #E4E6EF;">
                <h5 class="modal-title text-dark" id="modalDetallesLabel">
                    <i class="fas fa-users text-primary mr-2"></i>
                    Agregar participante al grupo
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-primary" style="background-color: #0066AC; color: white; border-color: #0066AC;"
                    v-if="grupo && grupo.leadPrincipal">
                    <i class="fas fa-info-circle mr-2"></i>
                    Este participante será agregado al grupo de
                    <strong>{{ grupo.leadPrincipal.NOMBRE }}</strong><br>
                    <small style="color: rgba(255, 255, 255, 0.8);">Se asignará automáticamente la empresa del lead
                        principal.</small>
                </div>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-semibold">Nombre completo *</label>
                            <input v-model="formulario.NOMBRE" type="text" class="form-control"
                                placeholder="Nombre del participante" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-semibold">Email *</label>
                            <input v-model="formulario.EMAIL" type="email" class="form-control"
                                placeholder="usuario@ejemplo.com" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-semibold">Teléfono *</label>
                            <input v-model="formulario.TELEFONO" type="text" class="form-control"
                                placeholder="+52 123 456 7890" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-semibold">Fecha último contacto</label>
                                    <input v-model="formulario.FECHA_ULTIMO_CONTACTO" type="date" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-semibold">Fecha próximo contacto</label>
                                    <input v-model="formulario.FECHA_PROXIMO_CONTACTO" type="date" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cancelar
                </button>
                <button type="button" class="btn btn-primary" @click="agregarParticipante" :disabled="guardando">
                    <i class="fas fa-plus mr-2"></i>
                    <span v-if="guardando">Agregando...</span>
                    <span v-else>Agregar</span>
                </button>
            </div>
        </div>
    </div>
</section>