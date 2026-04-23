<!-- INICIA: Subheader de la vista -->
<div id="vue-search" class="subheader py-2 py-lg-4 subheader-solid">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">On-Boarding</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center w-20">
                <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold" v-cloak>
                    {{ total_de_resultados }} resultados
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin resultados
                </span>                
            </div>
            
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input 
                            type="text" 
                            v-model="busqueda" 
                            @keyup="buscar" 
                            id="kt_subheader_search_form" 
                            placeholder="Buscar aceptados" 
                            data-toggle="tooltip" 
                            data-placement="top" 
                            data-original-title="Buscar colaboradores por su nombre, telefono o correo" 
                            class="form-control"
                        >
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <span class="svg-icon" @click="buscar">
                                    <!-- SVG de búsqueda -->
                                </span>
                            </span>
                        </div>
                    </div>  
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <table id="datatable-productos" class="table table-separate table-head-custom table-checkable">
                            <thead>
                                <tr>
                                    <th style="width: 190px;">NOMBRE</th>
                                    <th style="width: 250px;">UNIVERSIDAD</th>
                                    <th class="align-middle text-center">FECHA DE INGRESO</th>
                                    <th class="align-middle text-center">FECHA DE SALIDA</th>
                                    <th class="align-middle text-center">ROL</th>
                                    <th class="align-middle text-center">AMBIENTE</th>
                                    <th class="align-middle text-center">ACCIONES</th>
                                </tr>
                                
                            </thead>
                            <tbody>
                                <template v-if="detalles && detalles.length > 0">
                                    <tr v-for="(index, clave) in detalles" :key="index.ID" role="row" class="odd">
                                        <td>
                                            <div class="card-label d-flex justify-content-between align-items-center">
                                                {{ index.NOMBRE || 'Sin nombre' }}
                                            </div>
                                            <div class="card-label d-flex justify-content-between align-items-center" style="color: #a5a5a5;">
                                                {{ index.EMAIL || 'N/A' }} <br>
                                                {{ index.CELULAR || 'N/A' }}
                                            </div>
                                        </td>
                                        <td>{{ index.UNIVERSIDAD || 'N/A' }}</td>
                                        <td class="text-center">
                                            {{ index.FECHA_INGRESO ? obtenerDiaSemana(index.FECHA_INGRESO) + ' - ' + index.FECHA_INGRESO : 'N/A' }}
                                        </td>
                                        <td class="text-center">
                                            {{ index.FECHA_SALIDA ? obtenerDiaSemana(index.FECHA_SALIDA) + ' - ' + index.FECHA_SALIDA : 'N/A' }}
                                        </td>
                                        <td class="text-center">{{ index.ROL || 'N/A' }}</td>
                                        <td class="text-center">{{ index.AMBIENTE || 'N/A' }}</td>
                                        <td class="text-center">
                                            <div class="btn-group dropdown">
                                                <button 
                                                    type="button" 
                                                    data-toggle="dropdown" 
                                                    aria-haspopup="true" 
                                                    aria-expanded="false" 
                                                    class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
                                                > 
                                                    Opciones 
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a @click="abrirModal(index.ID, index.NOMBRE)" class="dropdown-item">Proceso</a>
                                                    <div class="dropdown-divider"></div>
                                                    <a @click="abrirModalEditar(index)" class="dropdown-item">Editar</a>
                                                    <div class="dropdown-divider"></div>
                                                    <a @click="modal_motivoD(index.ID, index.NOMBRE)" class="dropdown-item">Dar de Baja</a> 
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <template v-else>
                                    <tr>
                                        <td colspan="14" class="text-center pt-20">
                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Paginación y selector de registros alineados a la derecha -->
                <div class="d-flex justify-content-end align-items-center flex-wrap px-5 py-3 border-top">
                    <div class="d-flex align-items-center flex-wrap py-2">
                        <div class="container mb-5" v-if="total_de_paginas > 0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2">
                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                    </a>
                                    <span class="text-muted ml-10 mr-10 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
                                    <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FIN: Cuerpo de la vista -->

<!-- Modal -->
<div class="modal fade" id="vue-modal-procesos" tabindex="-1" role="dialog" aria-labelledby="editarModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header d-flex justify-content-center">
        <h5 class="modal-title">Procesos Pendientes</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row mt-2 g-2">
          <div v-for="(proceso, i) in procesos" :key="i" class="form-group col-md-6">
            <div class="form-check">
              <input
                type="checkbox"
                class="form-check-input"
                :id="proceso"
                v-model="PROCESO_OB"
                :value="proceso"
              >
              <label class="form-check-label" :for="proceso">
                {{ proceso }}
              </label>
            </div>
          </div>
        </div>

        <!-- Mostrar equipos solo si todos los procesos están seleccionados -->
        <div v-if="PROCESO_OB.length === procesos.length">
          <div class="form-group mt-3">
            <label for="equipos">Selecciona un equipo existente:</label>
            <select @change="status_select($event)" v-model="nombre_equipo" id="equipos" name="equipos" class="form-control">
              <option value="" disabled selected>Selecciona un equipo</option>
              <option v-if="cargandoEquipos" disabled>Cargando equipos...</option>
              <option v-for="equipo in equipos_disponibles" :key="equipo.ID" :value="equipo.NOMBRE_EQUIPO">
                {{ equipo.NOMBRE_EQUIPO }}
              </option>
              <option value="NUEVO_EQUIPO">NUEVO EQUIPO</option>
            </select>
          </div>

          <div class="form-group mt-2" v-if="nombre_equipo === 'NUEVO_EQUIPO'">
            <label for="nuevo_equipo">Nombre del nuevo equipo:</label>
            <input type="text" v-model="nuevo_equipo" id="nuevo_equipo" class="form-control" placeholder="Ingresa el nombre del nuevo equipo">
          </div>
        </div>
      </div>

      <div class="modal-footer d-flex justify-content-center" style="gap: 50px;">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" @click="guardar_proceso()">Guardar</button>
      </div>
    </div>
  </div>
</div>
<!-- FIN: Modal -->
 <!-- Modal de edición-->
  <div id="vue-editar-colaborador-onboarding">
  <div
    class="modal fade"
    id="modal_editar_colaborador_onboarding"
    data-backdrop="static"
    tabindex="-1"
    role="dialog"
  >
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="fas fa-user-edit text-primary mr-2"></i>
            Editar Colaborador
          </h5>
          <button type="button" class="close" data-dismiss="modal">
            <i class="ki ki-close"></i>
          </button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label class="font-weight-bold text-dark">Nombre:</label>
            <input
              type="text"
              v-model="colaborador.NOMBRE"
              class="form-control"
              required
            />
          </div>

          <div class="form-group">
            <label class="font-weight-bold text-dark">Teléfono:</label>
            <input
              type="text"
              v-model="colaborador.CELULAR"
              class="form-control"
            />
          </div>

          <div class="form-group">
            <label class="font-weight-bold text-dark">Fecha de ingreso:</label>
            <input
              type="date"
              v-model="colaborador.FECHA_INGRESO"
              class="form-control"
            />
          </div>

          <div class="form-group">
            <label class="font-weight-bold text-dark">Fecha de salida:</label>
            <input
              type="date"
              v-model="colaborador.FECHA_SALIDA"
              class="form-control"
              readonly
            />
          </div>

          <div class="form-group">
            <label class="font-weight-bold text-dark">Ambiente:</label>
            <div class="input-group">
              <input
                type="text"
                v-model="colaborador.AMBIENTE"
                class="form-control"
                id="edit_ambiente"
              />
              <div class="input-group-append">
                <button
                  class="btn btn-primary"
                  type="button"
                  @click="generar_ambiente_sugerido()"
                  :disabled="ambiente_loading"
                >
                  <span
                    v-if="ambiente_loading"
                    class="spinner-border spinner-border-sm"
                    role="status"
                    aria-hidden="true"
                  ></span>
                  <span v-else>Sugerir</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light-primary" data-dismiss="modal"  >
            Cancelar
          </button>
          <button @click="guardar_edicion" class="btn btn-primary">
            Guardar Cambios
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Fin modal-->