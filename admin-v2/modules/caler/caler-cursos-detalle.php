<?php
// Obtener ID del curso desde GET
$id_curso = $_GET['id'] ?? null;
?>

<!-- INICIA: Subheader de la vista -->
<section class="subheader subheader-solid" id="caler-cursos-detalle-subheader" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center flex-wrap mr-10">
            <h3 class="text-dark font-weight-bold mt-2 mb-2 mr-2">Vista del curso</h3>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <span class="text-muted font-size-lg mt-2 mb-2">Gestion y seguimiento del curso</span>
        </div>
        <div class="d-flex align-items-center flex-grow-1 justify-content-between" style="gap: 1rem;">
            <!-- Botones -->
            <div class="d-flex align-items-center flex-grow-1 justify-content-end">
                <button @click="editarCurso" class="btn btn-light-primary font-weight-bold btn-md">
                    <i class="fa fa-edit"></i> Editar curso
                </button>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Subheader de la vista -->

<section class="subheader subheader-solid" id="caler-cursos-detalle-subheader" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <h3 class="text-dark font-weight-bold mt-2 mb-2">Detalle del Curso</h3>
    </div>
</section>

<section class="content d-flex flex-column flex-column-fluid" id="caler-cursos-detalle-app" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="row">
                <!-- Columna izquierda - Información del curso -->
                <div class="col-lg-8 col-md-12">
                    <!-- Nombre del curso -->
                    <div class="card card-custom mb-5">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    <i class="fas fa-graduation-cap text-primary mr-2"></i>
                                    Nombre del curso
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <h4 class="text-dark font-weight-bold mb-0">{{ curso.NOMBRE }}</h4>
                        </div>
                    </div>

                    <!-- Descripción del curso -->
                    <div class="card card-custom mb-5">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    <i class="fas fa-book-open text-primary mr-2"></i>
                                    Descripción del curso
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-dark-50 mb-0">{{ curso.DESCRIPCION || 'Aprende a crear interfaces modernas y responsivas con las últimas tecnologías web.' }}</p>
                        </div>
                    </div>

                    <!-- Detalles del curso -->
                    <div class="card card-custom mb-5">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">Detalles del curso</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6 mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-clock text-primary mr-3" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <div class="font-weight-bold text-dark">Duración</div>
                                            <div class="text-muted">{{ curso.DURACION_HORAS }} horas</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-chalkboard-teacher text-primary mr-3" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <div class="font-weight-bold text-dark">Instructor</div>
                                            <div class="text-muted">María González</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-dollar-sign text-primary mr-3" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <div class="font-weight-bold text-dark">Costo</div>
                                            <div class="text-muted">${{ curso.COSTO }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-users text-primary mr-3" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <div class="font-weight-bold text-dark">Inscritos</div>
                                            <div class="text-muted">45 de 50</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-laptop text-primary mr-3" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <div class="font-weight-bold text-dark">Categoría</div>
                                            <div class="text-muted">Desarrollo de Software</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar text-primary mr-3" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <div class="font-weight-bold text-dark">Período</div>
                                            <div class="text-muted">2024-1</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fechas del curso -->
                    <div class="card card-custom">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">Fechas del curso</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div v-if="fechas.length > 0">
                                <div class="row mb-4">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-play text-success mr-3" style="font-size: 1.2rem;"></i>
                                            <div>
                                                <div class="font-weight-bold text-success">Fecha de inicio</div>
                                                <div class="text-dark">{{ fechas[0]?.FECHA_INICIO || '14/2/2024' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-stop text-danger mr-3" style="font-size: 1.2rem;"></i>
                                            <div>
                                                <div class="font-weight-bold text-danger">Fecha de finalización</div>
                                                <div class="text-dark">{{ fechas[0]?.FECHA_FIN || '14/5/2024' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <table class="table table-bordered table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Fecha inicio</th>
                                            <th>Fecha fin</th>
                                            <th>Modalidad</th>
                                            <th>Horario</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="fecha in fechas" :key="fecha.ID">
                                            <td>{{ fecha.FECHA_INICIO }}</td>
                                            <td>{{ fecha.FECHA_FIN }}</td>
                                            <td>{{ getModalidad(fecha.ID_MODALIDAD) }}</td>
                                            <td>{{ getHorario(fecha.ID_HORARIO) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                No hay fechas registradas para este curso.
                            </div>

                            <div class="mt-4">
                                <button class="btn btn-primary mr-3" @click="descargarTemario()">
                                    <i class="fas fa-download mr-2"></i>
                                    Descargar temario
                                </button>
                                <button class="btn btn-light-primary mr-3" @click="volver()">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Volver a cursos
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna derecha - Estadísticas -->
                <div class="col-lg-4 col-md-12">
                    <!-- Estadísticas del curso -->
                    <div class="card card-custom mb-5">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    <i class="fas fa-chart-bar text-primary mr-2"></i>
                                    Estadísticas del curso
                                </h3>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <!-- Total Inscritos -->
                            <div class="row mb-4">
                                <div class="col-6">
                                    <div class="bg-light-primary rounded p-4">
                                        <div class="font-size-h1 font-weight-boldest text-primary">45</div>
                                        <div class="font-weight-bold text-muted">Total Inscritos</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-light-success rounded p-4">
                                        <div class="font-size-h1 font-weight-boldest text-success">32</div>
                                        <div class="font-weight-bold text-muted">Completados</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Barras de progreso -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="font-weight-bold text-dark">
                                        <i class="fas fa-check-circle text-success mr-1"></i>
                                        Completados
                                    </span>
                                    <span class="font-weight-bold">71.1%</span>
                                </div>
                                <div class="progress mb-3" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 71.1%"></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="font-weight-bold text-dark">
                                        <i class="fas fa-clock text-warning mr-1"></i>
                                        En Progreso
                                    </span>
                                    <span class="font-weight-bold">22.2%</span>
                                </div>
                                <div class="progress mb-3" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: 22.2%"></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="font-weight-bold text-dark">
                                        <i class="fas fa-user-times text-danger mr-1"></i>
                                        Abandonos
                                    </span>
                                    <span class="font-weight-bold">6.7%</span>
                                </div>
                                <div class="progress mb-3" style="height: 8px;">
                                    <div class="progress-bar bg-danger" style="width: 6.7%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Satisfacción -->
                    <div class="card card-custom mb-5">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    <i class="fas fa-star text-warning mr-2"></i>
                                    Satisfacción
                                </h3>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <div class="font-size-h1 font-weight-boldest text-warning mb-2">4.7</div>
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <div class="text-muted font-weight-bold">de 5.0</div>
                        </div>
                    </div>

                    <!-- Fechas importantes -->
                    <div class="card card-custom">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    <i class="fas fa-calendar-alt text-primary mr-2"></i>
                                    Fechas importantes
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="timeline timeline-3">
                                <div class="timeline-item">
                                    <div class="timeline-media">
                                        <i class="fas fa-play text-success"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="font-weight-bold text-dark">Inicio del curso</div>
                                        <div class="text-muted">14/2/2024</div>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-media">
                                        <i class="fas fa-stop text-danger"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="font-weight-bold text-dark">Fin del curso</div>
                                        <div class="text-muted">14/5/2024</div>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-media">
                                        <i class="fas fa-calendar-day text-primary"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="font-weight-bold text-dark">Próxima clase</div>
                                        <div class="text-muted">27/1/2024</div>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-media">
                                        <i class="fas fa-clipboard-check text-warning"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="font-weight-bold text-dark">Entrega final</div>
                                        <div class="text-muted">9/5/2024</div>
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

<!-- Modal para crear/editar curso -->
<section id="caler-cursos-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalCursoLabel" aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header"  style="background-color: #FFFFFF; border-bottom: 1px solid #E4E6EF;">
                <h5 class="modal-title text-dark" id="modalCursoLabel">
                    <i class="fas fa-graduation-cap text-primary mr-2"></i>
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
                            <label class="font-weight-semibold">Nombre</label>
                            <input v-model="cursoSeleccionado.NOMBRE" type="text" class="form-control" placeholder="Nombre del curso" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-semibold">Descripción</label>
                            <textarea v-model="cursoSeleccionado.DESCRIPCION" class="form-control" rows="3" style="resize: none;" placeholder="Describe el contenido y objetivos del curso" required></textarea>
                        </div>
                        
                        <!-- Duración y Costo en el mismo renglón -->
                        <div class="form-row mb-0">
                            <div class="form-group col-md-6 mb-0">
                                <label class="font-weight-semibold">
                                    Duración (horas)
                                </label>
                                <input v-model="cursoSeleccionado.DURACION_HORAS" type="number" class="form-control" placeholder="0" required>
                            </div>
                            <div class="form-group col-md-6 mb-0">
                                <label class="font-weight-semibold">
                                    Costo
                                </label>
                                <input v-model="cursoSeleccionado.COSTO" type="number" class="form-control" placeholder="0.00" required>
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
                                <i class="fas fa-upload mr-2"></i>Subir Temario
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
                                    <select v-model="nuevaFecha.ID_MODALIDAD" class="form-control" required>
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
                                    <input v-model="nuevaFecha.FECHA_INICIO" type="date" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-semibold">Fecha fin</label>
                                    <input v-model="nuevaFecha.FECHA_FIN" type="date" class="form-control" required>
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
                                            <strong>{{ fecha.FECHA_INICIO }}</strong> 
                                            <i class="fas fa-arrow-right mx-2"></i>
                                            <strong>{{ fecha.FECHA_FIN }}</strong>
                                        </div>
                                        <small class="text-muted">
                                            <span v-if="fecha.ID_MODALIDAD" class="badge badge-info mr-2" style="background-color: #0048BC">
                                                {{ modalidades.find(m => m.ID == fecha.ID_MODALIDAD)?.NOMBRE || fecha.MODALIDAD || 'Sin modalidad' }}
                                            </span>
                                            <span v-if="fecha.ID_HORARIO" class="badge badge-secondary">
                                                {{ horarios.find(h => h.ID == fecha.ID_HORARIO)?.NOMBRE || fecha.HORARIO || 'Sin horario' }}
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
                    <i class="fas fa-save mr-2"></i>Guardar curso
                </button>
            </div>
        </div>
    </div>
</section>