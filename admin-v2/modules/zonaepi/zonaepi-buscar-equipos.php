
<style>
	.sticky {
		position: sticky;
		top: 0;
		background-color: white;
		z-index: 10;
	}

	.table-container {
		max-height: 800px;
		height: 70vh; 
		overflow-y: auto;
	}

	.hidden {
		display: none;
	}

	.popover {
			display: none;
			margin-top: 25px;
			transform: translateX(-50%);
			background-color: #d0d7f7;
			color: #0048bc;
			padding: 5px;
			border-radius: 3px;
			font-size: 11px;
			white-space: nowrap;
			z-index: 2;
			max-width: max-content;
		}

	.estado_asignado_style {
		background-color: rgba(137, 199, 110, 0.7);
		color: rgb(43, 103, 41);
		padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		width: 100%;
		text-align: center;
	}

	.estado_asignado_style:hover .popover {
		display: block;
	}

	.estado_disponible_style{
		background-color: rgba(138, 215, 136, 0.49);
		color: rgb(43, 103, 41);
		padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		width: 100%;
		text-align: center;
	}

	.estado_disponible_style:hover .popover {
		display: block;
	}
	
	.estado_por_devolver_style{
        background-color: #6FA8DC;
        color: #133E65;
        padding: 2px 8px;
        letter-spacing: 0.5px;
        border-radius: 5px;
        position: relative;
        display: inline-block;
        width: 100%;
        text-align: center;
    }

	.estado_por_devolver_style:hover .popover {
		display: block;
	}

	.estado_mantenimiento_style {
		background-color: rgba(255, 149, 0, 0.25);
		padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		color: rgb(184, 86, 0);
		width: 100%;
		text-align: center;
	}
	
	.estado_mantenimiento_style:hover .popover {
		display: block;
	}

	.estado_necesita_revision{
		background-color: #f6b26b;
		padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		color: rgb(184, 86, 0);
		white-space: nowrap;
		width: 100%;
		text-align: center;
	}

	.estado_necesita_revision:hover .popover{
		display: block;
	}
	
	.estado_no_utilizable_style {
        background-color: rgba(220, 53, 69, 0.49);
		padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		color: rgb(114, 28, 36);
		width: 100%;
		text-align: center;
	}
	
	.estado_no_utilizable_style:hover .popover {
		display: block;
	}
	
	.estado_baja_style {
        background-color: #d9d9d9;
        padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		color: #3b3b3b;
		width: 100%;
		text-align: center;
	}
	
	.estado_baja_style:hover .popover {
		display: block;
	}

	/* estilos para modal con certificados */
	.utilizable {
        background-color: rgba(164, 233, 162, 0.5); /* Verde claro */
        padding: 8px 16px;
        border-radius: 10px;
		border: 1px solid #2b6729; /* Verde */
		color: #2b6729;
        display: inline-block;
        text-align: center;
        width: 100%;
    }
    .no-utilizable {
        background-color: rgba(242, 181, 181, 100); /* Rojo claro */
        padding: 8px 16px;
        border-radius: 10px;
        border: 1px solid #D63C3C; /* Rojo */
        color: #D63C3C;
        display: inline-block;
        text-align: center;
        width: 100%;
    }
	.table-container-modal{
        max-height: 50vh;
        overflow-y: auto;
    }
</style>

<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Almacén digital (EPP/EPC)</h5>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 200px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Palabras de búsqueda..." class="form-control">						
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon">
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
				<div class="ml-3" style="width: 150px;">
					<select v-model="parque" class="form-control form-control-sm form-control-solid">
						<option value="" selected>Todos los parques</option>
						<template v-for="p in parques">
							<option :value="p.ID">{{p.NOMBRE}}</option>
						</template>						
					</select>
				</div>
				<div class="ml-3" style="width: 150px;">
					<select v-model="estado" class="form-control form-control-sm form-control-solid">
						<option value="" selected>Todos los estados</option>											
						<template v-for="e in estados">
							<option :value="e.ESTADO" style="text-transform: capitalize;">{{e.ESTADO}}</option>
						</template>																											
					</select>
				</div>
				<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
					Buscar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<a @click="descargar_excel()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel"> <i class="fas fa-file-download icon-lg"></i></a>
			<a @click="corte_de_caja()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar corte de Caja"> <i class="fas fa-toolbox icon-lg"></i></a>
			<a href="./?view=zonaepi-editar-equipo" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar EPP/EPC"> Agregar equipo </a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<div class="table-container">
						<table class="table table-separate table-head-custom table-checkable" id="datatable-equipos"> <!--vista-->
							<thead>
								<tr>
								
									<th class="sticky"></th>	
									<th class="sticky">ID</th>																	
									<th class="sticky">EPPs/EPCs</th>
									<th class="sticky">Información</th>
									<th class="sticky">Parque</th>	
									<th class="sticky">Inspección</th>
									<th class="sticky">Disponibilidad</th>									
									<th class="sticky">Acciones</th>
									<th class="sticky">Campos de Control</th>
									
								</tr>
								
							</thead>
							<tbody>
								<template v-for="e in equipos_proteccion">
									<tr role="row" class="odd">
										<td v-if="e.IMAGEN == '' || e.IMAGEN == null"><div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div></td>	
										<td v-else><div class="symbol symbol-60 symbol-sm flex-shrink-0"><img v-bind:src="global_repo+'/'+e.IMAGEN"></div></td>											
										<td class="dtr-control" tabindex="0" >{{e.ID}}</td>										
										<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div class="font-weight-bolder font-size-lg mb-0">{{e.NOMBRE}}</div>
												<div class="font-size-sm"><b>Fabricación:</b> {{e.FECHA_FABRICACION}}</div>
												<div class="font-size-sm"><b>Caducidad:</b> {{e.FECHA_CADUCIDAD}}</div>											
											</span>
										</td>
										<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div><b>Marca:</b> {{e.MARCA}}</div>
												<div><b>Modelo:</b> {{e.MODELO}}</div>
												<div><b>Número de Serie:</b> {{e.NUMERO_SERIE}}</div>
											</span>
										</td>
										<td>{{e.PARQUE}}</td>
										<td>
											<span>
												<div class="font-weight-bolder font-size-lg mb-0">{{e.PROXIMA_INSPECCION}}</div>
												<div class="font-weight-bold text-muted">Cada {{e.PERIOCIDAD}}</div>
											</span>
										</td>
										<td>
											<span>													
												<div v-if="e.ESTADO == 'disponible'" class="estado_disponible_style" style="text-transform: capitalize;">
													<span>Disponible
														<div class="popover">Son equipos en buenas condiciones que no se han asignados y que se encuentran disponibles en los inventarios.</div>
													</span>
												</div>

												<div v-if="e.ESTADO == 'por devolver'" class="estado_por_devolver_style" style="text-transform: capitalize;">
                                                    <span>Por devolver
														<div class="popover">Equipos que se han configurado en el sistema que el técnico tiene que devolver a la oficina para su revisión</div>
													</span>
                                                </div>

												<div v-if="e.ESTADO == 'por devolver'" class="font-weight-bold text-muted">Asignado a: {{e.ENCARGADO.NOMBRE}}</div>

												<div v-if="e.ESTADO == 'asignado'" class="estado_asignado_style" style="text-transform: capitalize;">
													<span>Asignado
														<div class="popover">Son equipos que se encuentran asignados a técnicos pero que se encuentran en buenas condiciones.</div>
													</span>
												</div>

												<div v-if="e.ESTADO == 'asignado' && e.EPPEPC == 2" class="font-weight-bold text-muted">Devolución: {{format_date(e.FECHA_DEVOLUCION)}}</div>
									
												<div v-if="e.ESTADO == 'asignado'" class="font-weight-bold text-muted">Asignado a: {{e.ENCARGADO.NOMBRE}}</div>
												
												<div v-if="e.ESTADO == 'mantenimiento'" class="estado_mantenimiento_style" style="text-transform: capitalize;">
													<span>Mantenimiento
														<div class="popover">Equipos que han sufrido algún desperfecto durante su uso.</div>
													</span>
												</div>	

												<div v-if="e.ESTADO == 'necesita revision'" class="estado_necesita_revision" style="text-transform: capitalize;">
													<span>Necesita Revisión
														<div class="popover">La fecha de inspección ya pasó.</div>
													</span>
												</div>

												<div v-if="e.ESTADO == 'necesita revision' && e.ENCARGADO && e.ENCARGADO.NOMBRE" class="font-weight-bold text-muted"> Asignado a: {{e.ENCARGADO.NOMBRE}} </div>

												<div v-if="e.ESTADO == 'mantenimiento'" class="font-weight-bold text-muted">Enviado: {{format_date(e.FECHA_ACTUALIZACION)}}</div>

												<div v-if="e.ESTADO == 'no utilizable'" class="estado_no_utilizable_style" style="text-transform: capitalize;">
													<span>No utilizable
														<div class="popover">El proveedor ha determinado, posterior al mantenimiento, que no pueden volver a estar operativos.</div>
													</span>
												</div>

												<div v-if="e.ESTADO == 'baja de equipo' || e.ARCHIVADO == 1" class="estado_baja_style" style="text-transform: capitalize;">
													<span>Baja
														<div class="popover">El proveedor ha determinado, posterior al mantenimiento, que no pueden volver a estar operativos.</div>
													</span>
												</div>

												<div v-if="e.ESTADO == 'extraviado' " class="estado_baja_style" style="text-transform: capitalize;">
													<span>Extraviado
														<div class="popover">El equipo ha sido extraviado.</div>
													</span>
												</div>

											</span>
										</td>										
										<td>
											<div class="btn-group dropdown" 
												v-if="['baja de equipo', 'extraviado', 'no utilizable'].includes(e.ESTADO)">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" 
														data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_certificados_mantenimiento(e.ID)">Ver certificados</a>
												</div>
											</div>
											<div class="btn-group dropdown" v-else>
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">											    	
											        <a class="dropdown-item" v-bind:href="'./?view=zonaepi-editar-equipo&amp;zonaepi-editar-equipo&amp;id=' + e.ID" >Editar</a>
													<a class="dropdown-item" v-if="e.ESTADO === 'disponible'" v-bind:href="'./?view=zonaepi-asignar-equipo&amp;zonaepi-asignar-equipo&amp;equipo=' + 
													e.ID">Asignar</a>
													<a class="dropdown-item" v-if="e.ESTADO == 'asignado' || e.ESTADO == 'por devolver'" v-bind:href="'./?view=zonaepi-devolver-equipo&amp;zonaepi-devolver-equipo&amp;id=' + e.ENCARGADO.ID_TECNICO + '&id_equipo=' + e.ENCARGADO.ID" >Devolver</a>																									
													<a class="dropdown-item" @click="eliminar_equipo(e.ID)" >Archivar</a>
													<a class="dropdown-item" @click="modal_baja_equipo(e.ID)" >Dar de Baja</a>
													<a class="dropdown-item" @click="ver_certificados_mantenimiento(e.ID)" >Ver certificados</a>
											    </div>
											</div>
										</td>
										<td style="min-width: 250px; max-width: 250px;">
											<span>
												<div><b>Usuario:</b> {{e.CREADOR}}</div>
												<div><b>Fecha Creación:</b> {{e.FECHA_CREACION}}</div>											
											</span>
										</td>
									</tr>
								</template>
							</tbody>
						</table> 
						</div><!-- fin de vista// Revisar la siguiente table, se muestra en la vista y si se modifica no se puede bajar el excel --> 
						
						<table class="table table-separate table-head-custom table-checkable hidden" id="datatable-equipos-excel"  :data-cols-width="colum_excel">
							<thead>
								<tr>									
									<th></th>																	
									<th>EPPs</th>
									<th>Fecha de Fabricacion</th>
									<th>Fecha de Caducidad</th>
									<th>Marca</th>
									<th>Modelo</th>
									<th>Numero de Serie</th>
									<th>Parque</th>										
									<th> class="hidden"Inspección</th>
									<th>Periodo de Inspeccion</th>
									<th>Disponibilidad</th>	
									<th>Usuario de Creacion</th>
									<th>Fecha de Creacionn</th>																	
									<th></th>	
								</tr>
							</thead>
							<tbody>
								<template v-for="e in equipos_proteccion_excel">
									<tr role="row" class="odd">																													
										<td></td>										
										<td>{{e.NOMBRE}}</td>
										<td>{{e.FECHA_FABRICACION}}</td>
										<td>{{e.FECHA_CADUCIDAD}}</td>
										<td>{{e.MARCA}}</td>
										<td>{{e.MODELO}}</td>
										<td>{{e.NUMERO_SERIE}}</td>
										<td>{{e.PARQUE}}</td>										
										<td>{{e.PROXIMA_INSPECCION}}</td>
										<td> Cada {{e.PERIOCIDAD}}</td>
										<td>
											<span>												
												<div v-if="e.ESTADO == 'disponible'" class="font-weight-bolder font-size-lg mb-0" style="text-transform: capitalize;"><span class="label label-lg label-light-success label-inline">{{e.ESTADO}}</span></div>
												<div v-if="e.ESTADO == 'por devolver'" class="font-weight-bolder font-size-lg mb-0" style="text-transform: capitalize;"><span class="label label-lg label-light-default label-inline">{{e.ESTADO}}</span></div>												
												<div v-if="e.ESTADO == 'por devolver'" class="font-weight-bold text-muted">Asignado a: {{e.ENCARGADO.NOMBRE}}</div>
												<div v-if="e.ESTADO == 'asignado'" class="font-weight-bolder font-size-lg mb-0" style="text-transform: capitalize;"><span class="label label-lg label-light-warning label-inline">{{e.ESTADO}}</span></div>
												<div v-if="e.ESTADO == 'asignado' && e.EPPEPC == 2" class="font-weight-bold text-muted">Devolución: {{format_date(e.FECHA_DEVOLUCION)}}</div>
												<div v-if="e.ESTADO == 'asignado'" class="font-weight-bold text-muted">Asignado a: {{e.ENCARGADO.NOMBRE}}</div>
												<div v-if="e.ESTADO == 'mantenimiento'" class="font-weight-bolder font-size-lg mb-0" style="text-transform: capitalize;"><span class="label label-lg label-light-info label-inline">{{e.ESTADO}}</span></div>
												<div v-if="e.ESTADO == 'mantenimiento'" class="font-weight-bold text-muted">Retorno: {{format_date(e.FECHA_MANTENIMIENTO)}}</div>
											</span>
										</td>
										<td>{{e.CREADOR}}</td>
										<td>{{e.FECHA_CREACION}}</td>		
										<td></td>								
									</tr>
								</template>
							</tbody>
						</table>
					</span>
						<table class="table table-separate table-head-custom table-checkable" id="datatable-equipos-caducados-excel" style="display: none;" :data-cols-width="colum_excel">
							<thead>
								<tr>									
									<th></th>																	
									<th>EPPs/EPCs</th>
									<th>Fecha de Fabricacion</th>
									<th>Fecha de Caducidad</th>
									<th>Marca</th>
									<th>Modelo</th>
									<th>Numero de Serie</th>
									<th>Parque</th>										
									<th>Inspección</th>
									<th>Periodo de Inspeccion</th>
									<th>Disponibilidad</th>	
									<th>Encargado</th>																																					
								</tr>
							</thead>
							<tbody>
								<template v-for="e in equipos_proteccion">
									<tr role="row" class="odd">																													
										<td></td>										
										<td>{{e.NOMBRE}}</td>
										<td>{{e.FECHA_FABRICACION}}</td>
										<td>{{e.FECHA_CADUCIDAD}}</td>
										<td>{{e.MARCA}}</td>
										<td>{{e.MODELO}}</td>
										<td>{{e.NUMERO_SERIE}}</td>
										<td>{{e.PARQUE}}</td>										
										<td>{{e.PROXIMA_INSPECCION}}</td>
										<td> Cada {{e.PERIOCIDAD}}</td>
										<td>
											<span>												
												<div v-if="e.ESTADO == 'disponible'" class="font-weight-bolder font-size-lg mb-0" style="text-transform: capitalize;"><span class="label label-lg label-light-success label-inline">{{e.ESTADO}}</span></div>
												<div v-if="e.ESTADO == 'por devolver'" class="font-weight-bolder font-size-lg mb-0" style="text-transform: capitalize;"><span class="label label-lg label-light-default label-inline">{{e.ESTADO}}</span></div>																								
												<div v-if="e.ESTADO == 'asignado'" class="font-weight-bolder font-size-lg mb-0" style="text-transform: capitalize;"><span class="label label-lg label-light-warning label-inline">{{e.ESTADO}}</span></div>
												<div v-if="e.ESTADO == 'asignado' && e.EPPEPC == 2" class="font-weight-bold text-muted">Devolución: {{format_date(e.FECHA_DEVOLUCION)}}</div>												
												<div v-if="e.ESTADO == 'mantenimiento'" class="font-weight-bolder font-size-lg mb-0" style="text-transform: capitalize;"><span class="label label-lg label-light-info label-inline">{{e.ESTADO}}</span></div>
												<div v-if="e.ESTADO == 'mantenimiento'" class="font-weight-bold text-muted">Retorno: {{format_date(e.FECHA_MANTENIMIENTO)}}</div>
											</span>
										</td>
										<td>
											<span>
												<div v-if="e.ESTADO == 'asignado' || e.ESTADO == 'por devolver'"><span>{{e.ENCARGADO.NOMBRE}}</span></div>
												<div v-else><span>-- No Aplica --</span></div>
											</span>	
										</td>																			
									</tr>
								</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
							        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-back icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-arrow-back icon-xs"></i> anterior
							        </a>

							        <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>

							        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-next icon-xs"></i>
							        </a>
							    </div>
							</div>
							<!--end:: Pagination-->
						</div>
					</div>
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<div class="modal fade bd-example-modal" id="modal-baja-equipo" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-baja-equipo-mantenimiento">
						Baja de Equipo
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<div class="col-lg-12 mb-2">
							<label>Motivo de la Baja</label>								
							<div class="col-12 mb-5">
								<div class="input-group">											
									<textarea v-model="observaciones" class="form-control p-0" rows="3" placeholder="Escribe el motivo de la baja del equipo (obligatorio)"></textarea>
								</div>    
                            </div>						
						</div>
						<div class="col-lg-12">
							<div id="dropzone_archivos" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title">
										Archivos
									</h3> 
									<span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
								</div>
							</div>
						</div>
						<div class="col-12 text-center py-5">
                                    <a @click="eliminar_archivo" id="remove_file_dropzone" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
                                </div>
					</div>														
				</div>
				<div class="modal-footer">
					<button type="button" v-on:click="cerrarModal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
					<button type="button" v-on:click="baja_equipo_manteniemiento" class="btn btn-primary">
						Guardar
					</button>
				</div>
			</div>
			
		</div>
	</div>

	<!-- Modal para ver datos de mantenimiento de cada equipo (certificado, informe, checklist y estado) -->
	<div class="modal fade bd-example-modal-xl" id="modal-certificados-equipo" tabindex="-1" role="dialog" aria-labelledby="modalCertificadosPorEquipo" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Certificaciones de mantenimiento</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
					<div v-if="informacion_mantenimiento.length > 0">
						<div class="pb-4 border-bottom border-secondary">
							<div class="d-flex align-items-center pb-4">
								<label class="font-weight-bold pr-5 m-0" for="">Filtrar por fecha: </label>
								<select id="select-fecha-filtro" class="form-control" v-model="fecha_filtro" @change="filtrar_datos_mantenimiento" style="width: 180px;">
									<option value="">Todas las fechas</option>
									<option v-for="fecha in fechas_historial_mant" :value="fecha">{{fecha}}</option>
								</select>
							</div>
						</div>
						<div class="table-responsive pt-4">
							<div class="table-container-modal">
								<table class="table table-separate table-head-custom table-checkable" id="datatable-finalizado-mant">
									<thead>
										<tr>
											<td class="sticky">Fecha de mantenimiento</td>
											<td class="sticky">Comentarios</td>
											<td class="sticky">Checklist</td>
											<td class="sticky">Certificado</td>
											<td class="sticky">Informe</td>
											<td class="sticky">Estado del equipo</td>
										</tr>
									</thead>
									<tbody>
										<template v-for="(historial, index) in informacion_mantenimiento">
											<tr>
												<td>
													{{ historial.FECHA_RETORNO }}   
												</td>
												<td>{{ historial.COMENTARIOS }}</td>
												<td>
													<div v-if="historial.CHECKLIST !== null">
														<a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="descargar_archivo(historial.CHECKLIST, historial.NOMBRE_CHECKLIST)">
															<i class="fas fa-solid fa-file-download text-dark-50"></i>
														</a>
													</div>
													<div v-else><em>Ninguno</em></div>
												</td>
												<td>
													<div v-if="historial.CERTIFICADO !== null">
														<a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="descargar_archivo(historial.CERTIFICADO, historial.NOMBRE_CERTIFICADO)">
															<i class="fas fa-solid fa-file-download text-dark-50"></i>
														</a>
													</div> 
													<div v-else><em>Ninguno</em></div>
												</td>
												<td>
													<div v-if="historial.INFORME !== null">
														<a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="descargar_archivo(historial.INFORME, historial.NOMBRE_INFORME)">
															<i class="fas fa-solid fa-file-download text-dark-50"></i>
														</a>
													</div> 
													<div v-else><em>Ninguno</em></div>
												</td>
												<td >
													<span v-if="historial.ESTADO_EQUIPO == 'utilizable'" class="utilizable">Utilizable</span>
													<span v-else class="no-utilizable">No utilizable</span>
												</td>
											</tr>
										</template>
									</tbody>
								</table> 
							</div>
						</div> 
					</div>  
					<div v-else class="text-center p-4">
						<p class="text-muted">No hay historial de mantenimiento para el equipo seleccionado.</p>
					</div>                                        
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= 
// Búsqueda
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "'.$_REQUEST['b'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?= 
// Parámetro: Parque
	$_REQUEST['parq'] ? '
	<script>var global_parque = "'.$_REQUEST['parq'].'"</script>' : '
	<script>var global_parque = ""; </script>'
?>
<?= 
// Parámetro: equipo
	$_REQUEST['estado'] ? '
	<script>var global_estado = "'.$_REQUEST['estado'].'"</script>' : '
	<script>var global_estado = ""; </script>'
?>

<?= 
// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>


<script src="<?php echo $ref_rel; ?>modules/zonaepi/zonaepi-buscar-equipos.js"></script>