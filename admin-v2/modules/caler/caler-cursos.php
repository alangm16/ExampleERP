<style>
    .table-fila-fija tbody td {
        height: 72px;
        max-height: 72px;
        vertical-align: middle;
        overflow: hidden;
        padding-top: 10px;
        padding-bottom: 10px;
    }

    .table-fila-fija tbody td.td-acciones {
        overflow: visible;
        position: relative;
        z-index: 2;
    }

    .table-fila-fija .dropdown-menu {
        z-index: 1060 !important;
    }

    .dropdown-menu.caler-cursos-menu-opciones {
        position: fixed !important;
        z-index: 1060 !important;
        min-width: unset !important;
        display: block !important;
        padding: 0.3rem 0 !important;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
        background-color: #fff;
        border: 1px solid rgba(0,0,0,.15);
        border-radius: 0.25rem;
    }

    .dropdown-menu.caler-cursos-menu-opciones .dropdown-item {
        padding: 0.35rem 0.5rem !important;
        font-size: 12px;
        text-align: center;
    }

    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.5;
        max-height: 4.5em;
        padding-top: 2px;
        padding-bottom: 2px;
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
                <span class="text-muted" style="white-space: nowrap;">{{ totalResultados }} resultados</span>
            </div>
            <!-- Botones -->
            <div class="d-flex align-items-center" style="gap: 0.5rem;">
                <button @click="irACalendario()" class="btn btn-light-primary font-weight-bold btn-md">
                    <i class="fas fa-calendar-alt"></i> Calendario
                </button>
                <button class="btn btn-primary font-weight-bold btn-md" @click="agregarCurso">
                    <i class="fa fa-plus"></i> Agregar
                </button>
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
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-separate table-head-custom table-checkable table-fila-fija">
                        <thead>
                            <tr>
                                <th>NO. CURSO</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Duración (horas)</th>
                                <th>Costo</th>
                                <th>Modalidad</th>
                                <th>Periodo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="curso in cursos">
                                <tr>
                                    <td>{{ curso.ID }}</td>
                                    <td>
                                        <div class="font-weight-bold text-truncate-2">{{ curso.NOMBRE }}</div>
                                    </td>
                                    <td class="text-truncate-2">{{ curso.DESCRIPCION }}</td>
                                    <td>{{ curso.DURACION_HORAS }}</td>
                                    <td>${{ curso.COSTO }}</td>
                                    <td>{{ curso.MODALIDADES }}</td>
                                    <td class="periodos-cell">
                                        <span v-if="periodosProcesados[curso.ID] && periodosProcesados[curso.ID].primero">
                                            <span class="badge badge-info font-weight-normal mr-1 mb-1" style="font-size:0.95em; background-color:#e1f0fa; color:#1976d2; padding:0.35em 0.7em; border-radius:0.7em; white-space:nowrap;">
                                                {{ periodosProcesados[curso.ID].primero }}
                                            </span>
                                            <span v-if="periodosProcesados[curso.ID].total > 1" class="badge badge-light font-weight-normal mb-1" style="font-size:0.90em; background-color:#f3f6f9; color:#888; padding:0.35em 0.7em; border-radius:0.7em; cursor:pointer;" @click="alternarPeriodos(curso.ID)">
                                                +{{ periodosProcesados[curso.ID].total - 1 }}
                                            </span>
                                            <div v-if="periodosExpandido[curso.ID]" style="margin-top: 0.2em;">
                                                <span v-for="(restante, idx) in periodosProcesados[curso.ID].restantesArr" :key="idx" class="badge badge-secondary font-weight-normal mr-1 mb-1" style="font-size:0.90em; background-color:#f3f6f9; color:#888; padding:0.35em 0.7em; border-radius:0.7em;">
                                                    {{ restante }}
                                                </span>
                                            </div>
                                        </span>
                                    </td>
                                    <td class="td-acciones">
                                        <div class="btn-group">
                                            <button type="button"
                                                class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-1"
                                                @click="toggleDropdownOpciones($event, curso)">
                                                Opciones
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-3 px-3">
                        <div class="text-muted small">
                            Mostrando {{ rangoMostrado.inicio }} a {{ rangoMostrado.fin }} de {{ total_registros }} registros
                        </div>

                        <div class="d-flex align-items-center">
                            <button @click="paginaAnterior()" 
                                    :disabled="pagina_actual === 1" 
                                    class="btn-paginacion btn-texto"
                                    :class="{ 'disabled': pagina_actual === 1 }">
                                Anterior
                            </button>

                            <button v-for="pagina in total_paginas" 
                                    :key="pagina" 
                                    @click="irAPagina(pagina)"
                                    class="btn-paginacion"
                                    :class="{ 'active': pagina === pagina_actual }">
                                {{ pagina }}
                            </button>

                            <button @click="paginaSiguiente()" 
                                    :disabled="pagina_actual === total_paginas" 
                                    class="btn-paginacion btn-texto"
                                    :class="{ 'disabled': pagina_actual === total_paginas }">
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

<!-- Modal para crear/editar curso -->
<section id="caler-cursos-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalCursoLabel" aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFFFFF; border-bottom: 1px solid #E4E6EF;">
                <h5 class="modal-title text-dark" id="modalCursoLabel">
                    <!--<i class="fas fa-graduation-cap text-primary mr-2"></i>-->
                    {{ modalModo === 'nuevo' ? 'Nuevo curso' : 'Editar curso' }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Información básica del curso -->
                <div class="card border-0 shadow-sm mb-2">
                    <div class="card-body pb-2">
                        <h6 class="text-primary font-weight-bold mb-3">
                            Información del curso
                        </h6>
                        <div class="form-group">
                            <label class="font-weight-semibold">Nombre<span class="text-red-500">*</span></label>
                            <input v-model="cursoSeleccionado.NOMBRE" type="text" class="form-control" placeholder="Nombre del curso" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-semibold">Descripción<span class="text-red-500">*</span></label>
                            <textarea v-model="cursoSeleccionado.DESCRIPCION" class="form-control" rows="3" style="resize: none;" placeholder="Describe el contenido y objetivos del curso" required></textarea>
                        </div>
                        
                        <!-- Duración y Costo en el mismo renglón -->
                        <div class="form-row mb-0">
                            <div class="form-group col-md-6 mb-0">
                                <label class="font-weight-semibold">
                                    Duración (horas)<span class="text-red-500">*</span>
                                </label>
                                <input v-model="cursoSeleccionado.DURACION_HORAS" type="text" class="form-control" placeholder="0.00" required @input="validarNumeroDecimal('DURACION_HORAS')">
                            </div>
                            <div class="form-group col-md-6 mb-0">
                                <label class="font-weight-semibold">
                                    Costo<span class="text-red-500">*</span>
                                </label>
                                <input v-model="cursoSeleccionado.COSTO" type="text" class="form-control" placeholder="0.00" required @input="validarNumeroDecimal('COSTO')">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección de Temario -->
                <div class="card border-0 shadow-sm mb-1" style="margin-top: -0.5rem;">
                    <div class="card-body pt-2 pb-2">
                        <h6 class="text-primary font-weight-bold mb-3">
                            Temario del curso
                        </h6>
                        <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded">
                            <span class="text-muted">
                                <i class="fas fa-paperclip mr-2"></i>
                                {{ cursoSeleccionado.TEMARIO || 'Sin temario adjunto' }}
                            </span>
                            <button type="button" class="btn btn-light-primary" @click="seleccionarArchivo()">
                                <i class="fas fa-upload mr-2"></i>Subir temario
                            </button>
                        </div>
                        <!-- Input file controlado por Vue -->
                        <input type="file" ref="fileInput" @change="actualizarTemario" accept=".pdf" style="display:none" />
                    </div>
                </div>

                <!-- SECCIÓN PARA AGREGAR FECHAS -->
                <div v-if="modalModo === 'editar'">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="text-primary font-weight-bold mb-3">
                                Agregar nueva fecha
                            </h6>
                            
                            <!-- Modalidad y Horario en el mismo renglón -->
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="font-weight-semibold">Modalidad</label>
                                    <select v-model="nuevaFecha.ID_MODALIDAD" class="form-control" @change="filtrarHorarios" required>
                                        <option value="">Seleccione modalidad</option>
                                        <option v-for="mod in modalidades" :key="mod.ID" :value="mod.ID">{{ mod.NOMBRE }}</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-semibold">Horario</label>
                                    <select v-model="nuevaFecha.ID_HORARIOS" class="form-control" required>
                                        <option value="">Seleccione horario</option>
                                        <option v-for="hor in horariosFiltrados" :key="hor.ID" :value="hor.ID">
                                            {{ hor.NOMBRE }}<span v-if="hor.DESCRIPCION"> ({{ hor.DESCRIPCION }})</span>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="font-weight-semibold">Fecha inicio</label>
                                    <input v-model="nuevaFecha.FECHA_INICIO" type="date" class="form-control" :min="minDate" 
                                            @change="validarFechaSabatina('inicio')" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-semibold">Fecha fin</label>
                                    <input v-model="nuevaFecha.FECHA_FIN" type="date" class="form-control" :min="nuevaFecha.FECHA_INICIO" 
                                            @change="validarFechaSabatina('fin')" required>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="button" class="btn btn-light-primary" @click="agregarFecha">
                                    <i class="fas fa-plus-circle mr-2"></i>Agregar fecha
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de fechas -->
                    <div v-if="fechasCurso && fechasCurso.length" class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-primary font-weight-bold mb-3">
                                Fechas programadas ({{ fechasCurso.length }})
                            </h6>
                            <ul class="list-group list-group-flush">
                                <li v-for="fecha in fechasCurso" :key="fecha.ID" class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <div class="mb-1">
                                            <i class="fas fa-calendar mr-2 text-primary"></i>
                                            <strong>{{ formatearRangoFechas(fecha.FECHA_INICIO, fecha.FECHA_FIN) }}</strong>
                                        </div>
                                        <small class="text-muted">
                                            <span v-if="fecha.ID_MODALIDAD" class="badge badge-info mr-2" style="background-color: #0048BC">
                                                {{ modalidades.find(m => m.ID == fecha.ID_MODALIDAD)?.NOMBRE || fecha.MODALIDAD || 'Sin modalidad' }}
                                            </span>
                                            <span v-if="fecha.ID_HORARIO" class="badge badge-secondary">
                                                Horario de: {{ horarios.find(h => h.ID == fecha.ID_HORARIO)?.HORARIO || fecha.HORARIO || 'Sin horario' }}
                                            </span>
                                        </small>
                                    </div>
                                    <button type="button" class="btn btn-outline-danger btn-sm" @click="eliminarFecha(fecha.ID)">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light-primary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cerrar
                </button>
                <button type="button" class="btn btn-primary" @click="guardarCurso()">
                    <i class="fas fa-save mr-2"></i>Guardar
                </button>
            </div>
        </div>
    </div>
</section>