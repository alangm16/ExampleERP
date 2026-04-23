<!-- INICIA: Subheader de la vista -->
<div id="vue-search" class="subheader py-2 py-lg-4 subheader-solid">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Colaboradores</h6>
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
                            placeholder="Buscar colaboradores" 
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
            <div class="ml-2" style="width: 175px;">
                <select @change="filtrar_equipo()" class="form-control form-control-sm form-control-solid" v-model="nombre_equipo" id="equipos">
                    <option :value="null">Todos los equipos</option>
                    <option v-for="equipo in equipos_disponibles" :key="equipo.ID" :value="equipo.NOMBRE_EQUIPO">
                        {{ equipo.NOMBRE_EQUIPO }}
                    </option>
                </select>
            </div>
        </div>

        <div class="d-flex align-items-center">
            <button @click="modal_gestionar_equipos()" class="btn btn-primary btn-sm font-weight-bolder">
                <i class="flaticon2-plus"></i> Gestionar Equipos
            </button>
        </div>
    </div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-body table-responsive">
                    <table id="datatable-productos" class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th>NOMBRE</th>
                                <th>UNIVERSIDAD</th>
                                <th class="text-center">FECHA DE INGRESO</th>
                                <th class="text-center">FECHA DE SALIDA</th>
                                <th class="text-center">EQUIPO</th>
                                <th class="text-center">AMBIENTE</th>
                                <th class="text-center">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="detalles && detalles.length > 0">
                                <tr v-for="(index, clave) in detalles" :key="index.ID" role="row" class="odd">
                                    <td>
                                        <div>{{ index.NOMBRE || 'Sin nombre' }}</div>
                                        <div class="text-muted">{{ index.EMAIL || 'N/A' }} <br>{{ index.CELULAR || 'N/A' }}</div>
                                    </td>
                                    <td>{{ index.UNIVERSIDAD || 'N/A' }}</td>
                                    <td class="text-center">{{ index.FECHA_INGRESO ? obtenerDiaSemana(index.FECHA_INGRESO) + ' - ' + index.FECHA_INGRESO : 'N/A' }}</td>
                                    <td class="text-center">{{ index.FECHA_SALIDA ? obtenerDiaSemana(index.FECHA_SALIDA) + ' - ' + index.FECHA_SALIDA : 'N/A' }}</td>
                                    <td class="text-center">{{ index.EQUIPO || 'N/A' }}</td>
                                    <td class="text-center">{{ index.AMBIENTE || 'N/A' }}</td>
                                    <td class="text-center">
                                        <div class="btn-group dropdown">
                                            <button type="button" data-toggle="dropdown" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones</button>
                                            <div class="dropdown-menu">
                                                <a @click="modal_equipo(index.ID)" class="dropdown-item">Editar</a>
                                                <div class="dropdown-divider"></div>
                                                <a @click="modal_motivo(index.ID, index.NOMBRE)" class="dropdown-item">Dar de Baja</a>
                                                <div class="dropdown-divider"></div>
                                                <a @click="iniciar_offboarding(index.ID, index.NOMBRE)" class="dropdown-item">Off-boarding</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="7" class="text-center pt-20">
                                        <h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    <!-- Paginación y selector de registros -->
                    <div class="d-flex justify-content-end align-items-center flex-wrap px-5 py-3 border-top">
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
                    <!-- FIN Paginación y selector de registros -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FIN: Cuerpo de la vista -->
 
<!-- INICIA: Modal para editar colaborador -->
<div id="vue-asignar-equipo">
  <div class="modal fade" id="modal_asignar_equipo" data-backdrop="static" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-user-edit text-primary mr-2"></i>Editar Colaborador</h5>
          <button type="button" class="close" data-dismiss="modal"><i class="ki ki-close"></i></button>
        </div>
        <div class="modal-body">
          <!-- Nombre -->
          <div class="form-group">
            <label>Nombre:</label>
            <input type="text" v-model="colaborador.NOMBRE" class="form-control" required>
          </div>

          <!-- Correo -->
          <div class="form-group">
            <label>Correo:</label>
            <input type="email" v-model="colaborador.EMAIL" class="form-control" required>
          </div>

          <!-- Teléfono -->
          <div class="form-group">
            <label>Teléfono:</label>
            <input type="text" v-model="colaborador.CELULAR" class="form-control">
          </div>

          <!-- Universidad (ahora input libre) -->
          <div class="form-group">
            <label>Universidad:</label>
            <input type="text" v-model="colaborador.UNIVERSIDAD" class="form-control" placeholder="Escribe la universidad">
          </div>

          <!-- Fecha de ingreso -->
          <div class="form-group">
            <label>Fecha de ingreso:</label>
            <input type="date" v-model="colaborador.FECHA_INGRESO" class="form-control">
          </div>

          <!-- Fecha de salida -->
          <div class="form-group">
            <label>Fecha de salida:</label>
            <input type="date" v-model="colaborador.FECHA_SALIDA" class="form-control">
          </div>

          <!-- Equipo -->
        <div class="form-group">
		<label>Equipo:</label>
			<select v-model="colaborador.ID_EQUIPO" class="form-control">
				<option v-for="eq in equipos_disponibles" :key="eq.ID" :value="Number(eq.ID)">
					{{ eq.NOMBRE_EQUIPO }}
				</option>
			</select>
		</div>

          <!-- Ambiente -->
          <div class="form-group">
            <label>Ambiente:</label>
            <input type="text" v-model="colaborador.AMBIENTE" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light-primary" data-dismiss="modal">Cancelar</button>
          <button @click="guardar_edicion" class="btn btn-primary">Guardar Cambios</button>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- FIN: Modal para editar colaborador -->

<!-- INICIA: Modal para gestionar equipos -->
<div id="vue-equipos">
	<div class="modal fade" id="modal_gestionar_equipos" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Gestión de Equipos</h5>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
				<div class="modal-body">
					<ul class="nav nav-tabs mb-4">
						<li class="nav-item">
							<a class="nav-link active" data-toggle="tab" href="#crear-equipo-tab">Crear Equipo</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab" href="#lista-equipos-tab">Lista de Equipos</a>
						</li>
					</ul>

					<div class="tab-content">
						<div class="tab-pane fade show active" id="crear-equipo-tab">
							<div class="form-group">
								<label>Nombre del Equipo:</label>
								<input v-model="nuevo_equipo" class="form-control" placeholder="Ej: Equipo Verde">
								<button @click="crear_equipo" class="btn btn-primary mt-2" :disabled="!nuevo_equipo.trim()">Crear</button>
							</div>
						</div>

						<div class="tab-pane fade" id="lista-equipos-tab">
							<table class="table table-bordered">
								<thead><tr><th>Equipo</th><th>Acciones</th></tr></thead>
								<tbody>
									<tr v-for="equipo in equipos_lista" :key="equipo.ID">
										<td><input v-model="equipo.nombre" :disabled="!equipo.editando" class="form-control"></td>
										<td>
											<button v-if="!equipo.editando" @click="activar_edicion(equipo)" class="btn btn-light-primary mr-2">Editar</button>
											<button v-if="equipo.editando" @click="guardar_edicion_equipo(equipo)" class="btn btn-primary mr-2">Guardar</button>
											<button @click="confirmar_eliminar_equipo(equipo)" class="btn btn-danger btn-sm">Eliminar</button>
										</td>
									</tr>
									<tr v-if="equipos_lista.length === 0">
										<td colspan="2" class="text-center">No hay equipos registrados</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
		</div>
	</div>
</div>