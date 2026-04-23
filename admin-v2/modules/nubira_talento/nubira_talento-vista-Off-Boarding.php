<!-- INICIA: Subheader de la vista -->
<div id="vue-search" class="subheader py-2 py-lg-4 subheader-solid">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Off-Boarding</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center w-20">
                <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold" v-cloak>
                    {{total_de_resultados}} resultados
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin resultados
					</span>                
            </div>
			
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
				<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  @keyup ="buscar" id="kt_subheader_search_form" placeholder="Buscar activos" data-toggle="tooltip" data-placement="top" data-original-title="Buscar colaboradores por su nombre, telefono o correo" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon" @click="buscar">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"></rect>
											<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
											<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
										</g>
									</svg>
								</span>
							</span>
						</div>
					</div>	
				</div>
			
				<div class="ml-4" style="width: 175px;">
					<select v-model="equipoSeleccionado" @change="filtrarPorEquipo(equipoSeleccionado)" 
							class="custom-select"
							data-toggle="tooltip" data-placement="top" data-original-title="Filtrar por equipo">
						<option value="">Todos los equipos</option>
						<option v-for="equipo in listaEquipos" :value="equipo">{{ equipo }}</option>
					</select>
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
									<th class="align-middle text-center">EQUIPO</th>
									<th class="align-middle text-center">AMBIENTE</th>
									<th class="align-middle text-center">STATUS</th>
									<th class="align-middle text-center">ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="detalles.length > 0 || Object.keys(detalles).length > 0">
								<tr v-for="(index, clave) in detalles" role="row" class="odd" :key="index.ID">
									<td>
											<div class="card-label d-flex justify-content-between align-items-center">
                                                {{ index.NOMBRE }}
                                            </div>
                                            <div class="card-label d-flex justify-content-between align-items-center" style ="color: #a5a5a5;">
                                                {{ index.EMAIL }} <br>
                                                {{ index.CELULAR }}
                                            </div>
									</td>
									<td >
									{{ index.UNIVERSIDAD }}                                   
									</td>
									<td class="text-center">
									{{ index.FECHA_INGRESO }}                                   

									</td>
									<td class="text-center">
									{{ index.FECHA_SALIDA }}                                   										
									</td>						
									<td class="text-center">
									{{ index.EQUIPO }} 
									</td>
                                    <td class="text-center">
									{{ index.AMBIENTE }} 
									</td>
                                    <td ref="estatusOff"  class="text-center">

                                    <span v-if="contarRestringidos(index.RESTRINGIDO, index.STATUS_CANDIDATO)" class="label label-inline label-light-secondary font-weight-bold" style="background-color:rgb(171, 173, 174); color:rgb(13, 18, 23);">
                                        {{ index.STATUS_CANDIDATO }}

                                    </span>
									<span v-else class="label label-inline label-light-secondary font-weight-bold" style="background-color:rgb(207, 234, 248); color:rgb(54, 111, 167);">
                                        {{ index.STATUS_CANDIDATO }}
                                    </span>
									
									</td>
									<td class="text-center">
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<!--
											        <a  class="dropdown-item"  @click="revisar_detalles(index.ID)"  style="padding: 5px 15px; font-size: 14px;">
                                                        Ver detalles
                                                    </a>
													-->
													<div class="dropdown-divider"></div>
													<a @click="abrir_modalRestringidos(index.ID, index.NOMBRE, index.STATUS_CANDIDATO)" class="dropdown-item">Quitar Procesos</a>
													<div class="dropdown-divider"></div>
													<a @click="restaurar_candidato(index)" class="dropdown-item">Restaurar candidato </a>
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
					<!-- Formulario para enviar por método más seguro que permalink el id del candidato a cargar -->
					    <form id="form-cargar-detalle-candidato" method="POST" action="" style="display:none;">
							<input type="hidden" id="id_vacante_candidato" name="id_vacante_candidato" value="">
						</form>
						<!-- Fin form -->
				</div>

				<!--begin::Pagination-->
				<div class="container mb-5" v-if="total_de_paginas">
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
                <!--end:: Pagination-->
			</div>
		</div>
	</div>
</div>
<!-- FIN: Cuerpo de la vista -->

<!-- Modal -->
<div class="modal fade" id="vue-modal-restringidos" tabindex="-1" role="dialog" aria-labelledby="editarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-center">
                <h5 class="modal-title" id="">Procesos Restringidos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <div class="modal-body">
			<div class="row mt-2 g-2">
				<div v-for="(restringido, i) in restringidos" :key="i" class="form-group col-md-4">
					<div class="form-check">
					<input
						type="checkbox"
						class="form-check-input"
						:id="restringido"
						@change="restringir_proceso(restringido, $event.target.checked)"
						:checked="PROCESO_R.includes(restringido)"
					>
					<label class="form-check-label" :for="restringido">
						{{ restringido }}
					</label>
					</div>
				</div>
			</div> 
			          
        </div>
        <div class="modal-footer d-flex justify-content-center" style="gap: 50px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary" @click="guardar_restringidos()">Guardar</button>
        </div>
    </div>
    </div>
</div>
