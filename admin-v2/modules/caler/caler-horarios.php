<style>
.btn-paginacion {
    border: none;
    background-color: transparent;
    color: #7a869a;
    padding: 5px 10px;
    margin: 0 2px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 14px;
    transition: background-color 0.2s ease,
        color 0.2s ease,
        box-shadow 0.2s ease;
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
    animation: pop 0.15s ease-in-out;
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

@keyframes pop {
    0% {
        transform: scale(0.95);
    }

    100% {
        transform: scale(1);
    }
}

/* Texto secundario */
.text-muted.small {
    font-size: 0.9rem;
    font-weight: 400;
}
</style>
<!-- INICIA: Subheader de la vista -->
<section class="subheader subheader-solid" id="caler-horarios-subheader" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center flex-wrap mr-10">
            <h3 class="text-dark font-weight-bold mt-2 mb-2 mr-2">Horarios</h3>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
        </div>
        <div class="d-flex align-items-center flex-grow-1 justify-content-between" style="gap: 1rem;">
            <!-- Filtros -->
            <div class="d-flex align-items-center" style="gap: 1rem;">
                <div class="input-group input-group-md" style="width: 380px;">
                    <input v-model="filtroBusqueda" type="text" class="form-control form-control-md"
                        placeholder="Buscar por nombre, descripción o ID...">
                    <div class="input-group-append">
                        <span class="input-group-text"><i class="la la-search"></i></span>
                    </div>
                </div>
                <select v-model="filtroModalidad" class="form-control form-control-md" style="max-width: 200px;">
                    <option value="">Todas las modalidades</option>
                    <option v-for="modalidad in modalidades" :key="modalidad.ID" :value="modalidad.ID">{{
                        modalidad.NOMBRE }}</option>
                </select>
                <span class="text-muted" style="white-space: nowrap;">{{ totalResultados }} resultados</span>
            </div>
            <!-- Botones -->
            <div class="d-flex align-items-center" style="gap: 0.5rem;">
                <button class="btn btn-primary font-weight-bold btn-md" @click="agregarHorario">
                    <i class="fa fa-plus"></i> Agregar
                </button>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<section class="content d-flex flex-column flex-column-fluid" id="caler-horarios-app"
    style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="card card-custom">
                <div class="card-body table-responsive">
                    <table class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th>NO. HORARIO</th>
                                <th>Modalidad</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Horas/Día</th>
                                <th>Días</th>
                                <th>Horario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="horario in horarios">
                                <tr :key="horario.ID">
                                    <td>{{ horario.ID }}</td>
                                    <td>
                                        <span class="badge badge-info font-weight-normal"
                                            :style="`background-color: ${getColorModalidad(horario.ID_MODALIDAD)}`">
                                            {{ horario.MODALIDAD }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ horario.NOMBRE }}</div>
                                    </td>
                                    <td>{{ horario.DESCRIPCION }}</td>
                                    <td>{{ horario.HORAS_POR_DIA }} h</td>
                                    <td>{{ horario.DIAS }} día(s)</td>
                                    <td>{{ horario.HORARIO }}</td>
                                    <td>
                                        <div class="btn-group dropdown">
                                            <button type="button"
                                                class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-1 dropdown-toggle"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Opciones
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a @click="editarHorario(horario)" class="dropdown-item">Editar</a>
                                                <!-- <div class="dropdown-divider"></div>
                                                <a @click="borrarHorario(horario.ID)" class="dropdown-item">Eliminar</a> -->
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-3 px-3">
                        <div class="text-muted small">
                            Mostrando {{ rangoMostrado.inicio }} a {{ rangoMostrado.fin }} de {{ total_registros }}
                            registros
                        </div>

                        <div class="d-flex align-items-center" style="gap: 5px;">
                            <button v-if="mostrarPaginacion" @click="paginaAnterior" :disabled="!puedeIrAnterior"
                                class="btn-paginacion btn-texto" :class="{ disabled: !puedeIrAnterior }">
                                Anterior
                            </button>

                            <div class="d-flex align-items-center mx-2">
                                <template v-for="(pagina, index) in paginasVisibles">
                                    <button v-if="pagina !== '...'" :key="'p-' + index" @click="cambiarPagina(pagina)"
                                        class="btn-paginacion" :class="{ active: pagina === pagina_actual }">
                                        {{ pagina }}
                                    </button>

                                    <span v-else :key="'s-' + index" class="px-2" style="color:#7a869a">
                                        ...
                                    </span>
                                </template>
                            </div>

                            <button v-if="mostrarPaginacion" @click="paginaSiguiente" :disabled="!puedeIrSiguiente"
                                class="btn-paginacion btn-texto" :class="{ disabled: !puedeIrSiguiente }">
                                Siguiente
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<!-- FIN: Cuerpo de la vista -->

<!-- Modal para crear/editar horario -->
<section id="caler-horarios-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalHorarioLabel"
    aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFFFFF; border-bottom: 1px solid #E4E6EF;">
                <h5 class="modal-title text-dark" id="modalHorarioLabel">
                    {{ modalModo === 'nuevo' ? 'Nuevo horario' : 'Editar horario' }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Información del horario -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="text-primary font-weight-bold mb-3">
                            Información del horario
                        </h6>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-semibold">Modalidad <span
                                        class="text-danger">*</span></span></label>
                                <select v-model="horarioSeleccionado.ID_MODALIDAD" class="form-control" required>
                                    <option value="">Seleccione modalidad</option>
                                    <option v-for="modalidad in modalidades" :key="modalidad.ID" :value="modalidad.ID">
                                        {{ modalidad.NOMBRE }}
                                    </option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-semibold">Nombre</label>
                                <input v-model="horarioSeleccionado.NOMBRE" type="text"
                                    class="form-control font-weight-bold text-primary" readonly
                                    style="background-color: #f0f8ff; border: 1px solid #b3d9ff;">
                                <small class="form-text text-muted">Nombre generado automáticamente</small>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold">Horas por día <span
                                        class="text-danger">*</span></label>
                                <input v-model="horarioSeleccionado.HORAS_POR_DIA" type="number" step="0.5"
                                    class="form-control" placeholder="Ej: 8, 5.5" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold">Días <span class="text-danger">*</span></label>
                                <input v-model="horarioSeleccionado.DIAS" type="number" class="form-control"
                                    placeholder="Ej: 1, 2, 3" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="font-weight-semibold">Horario <span class="text-danger">*</span></label>
                                <input v-model="horarioSeleccionado.HORARIO" type="text" class="form-control"
                                    placeholder="Ej: 09:00 a 18:00" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-semibold">Descripción del horario</label>
                            <textarea v-model="horarioSeleccionado.DESCRIPCION" class="form-control" rows="2" readonly
                                style="background-color: #f8f9fa; border: 1px solid #e9ecef; resize: none;"
                                placeholder="La descripción se generará automáticamente al completar los campos"></textarea>
                            <small class="form-text text-muted">Descripción generada automáticamente</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light-primary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cerrar
                </button>
                <button type="button" class="btn btn-primary" @click="guardarHorario()">
                    <i class="fas fa-save mr-2"></i>Guardar
                </button>
            </div>
        </div>
    </div>
</section>