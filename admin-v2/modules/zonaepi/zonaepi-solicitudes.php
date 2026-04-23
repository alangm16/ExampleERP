<!-- En el head de tu HTML -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<style>
	.form-check {
		margin: 5px;
	}
	.form-check-label {
		cursor: pointer;
	}
	.modal-body .row {
		max-height: 400px;
		overflow-y: auto;
	}
	#modal-detalles-sitio .modal-body {
    max-height: calc(100vh - 200px); /* Ajusta la altura máxima según sea necesario */
    overflow-y: auto;
	}

	#modal-detalles-sitio table {
		width: 100%;
		border-collapse: collapse;
	}

	#modal-detalles-sitio th,
	#modal-detalles-sitio td {
		border: 1px solid #ccc;
		padding: 8px;
	}

	#modal-detalles-sitio th {
		text-align: left;
	}

	#modal-detalles-sitio tbody th {
		width: 30px;
	}

	#modal-detalles-sitio tbody td {
		width: auto; /* Ajusta el ancho de las columnas según sea necesario */
	}
	.sticky {
		position: sticky;
		top: 0;
		background-color: white;
		z-index: 10;
		}

		.table-container {
			height: 70vh;
      	overflow-y: auto; 
   		}
</style>

<span id="vue-search">
    <div class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Solicitudes</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <div class="d-flex align-items-center">
					<!-- <div class="ml-5" style="width: 200px;">
						<div class="input-group input-group-sm input-group-solid">
							<input type="text" v-model="busqueda"  v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Palabras de bÃºsqueda..." class="form-control">						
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
					</div> -->
					<!-- <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
						Buscar
					</a> -->
				</div>
				<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} Solicitudes</span>
            </div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
                <a class="btn btn-secondary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Ver solicitudes" @click="mostrar_modal_lista_sitios()">Ver solicitudes por sitio</a>
                <a href="./?view=zonaepi-nueva-solicitud" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar solicitud"> Agregar solicitud</a>
                <!--end::Actions-->
            </div>
            <!--end::Toolbar-->
        </div>
    </div>

	<div class="modal fade" id="modal-lista-sitios" tabindex="-1" role="dialog" aria-labelledby="modal-lista-sitios-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-lista-sitios-label">Seleccione los sitios que desee</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-4" v-for="(s, index) in sitios" :key="s.ID">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" :id="s.ID" v-model="sitiosSeleccionados" :value="s.SITIO">
								<label class="form-check-label" :for="s.ID">
									{{s.SITIO}}
								</label>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-light-primary" @click="ver_solicitudes">Ver solicitudes</button>
					<button type="button" class="btn btn-primary font-weight-bold" @click="descargar">Descargar</button>
					<!--<span>{{sitiosSeleccionados}}</span>-->
				</div>
			</div>
		</div>
	</div>

	<div class="content d-flex flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
		<div class="modal fade bd-example-modal-lg" id="modal-detalles-sitio" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-detalle-solicitud-label" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modal-detalle-solicitud-label" v-if="seleccion == 'Selecciona un sitio'">Ningún sitio seleccionado</h5>
						<h5 class="modal-title" id="modal-detalle-solicitud-label" v-else>Solicitudes de: {{seleccion}}</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<table class="table table-bordered" id="datatable-sitio-excel" :data-cols-width="colum_excel">												
							<thead>	
								<tr></tr>
								<tr></tr>
								<tr></tr>
								<tr></tr>										
								<tr>												
									<th scope="col">No.</th>
									<th scope="col">Nombre</th>
									<th scope="col">Tecnología</th>
									<th scope="col" class="text-center">Sitio</th>
									<!-- <th scope="col">Razón Social</th> -->
									<th scope="col" class="text-center">Cantidad</th>
									<th scope="col">Talla</th>
									<th scope="col">Comentarios</th>
									<th scope="col">Solicitante</th>													
								</tr>
							</thead>
							<tbody v-if="info_sitio.length == 0">
								<th scope="col" colspan="9">Sin selecciones.</th>
							</tbody>
							<tbody v-else>
								<template v-for="(opcion, index) in info_sitio">
									<tr>													
										<th scope="row" style="width: 30px;">{{index + 1}}</th>
											<td style="width: 150px;">{{opcion.NOMBRE}}</td>
											<td style="width: 100px;" class="text-center">{{opcion.TECNOLOGIA}}</td>
											<td style="width: 150px;" class="text-center">{{opcion.SITIO}}</td>
											<!-- <td>{{opcion.RAZON_SOCIAL}}</td> -->
											<td style="width: 100px" class="text-center">{{opcion.CANTIDAD}}</td>
											<td v-if="opcion.TALLAS != ''" style="width: 150px;">{{opcion.TALLA}}</td>
											<td v-else></td>
											<td style="width: 400px;">{{opcion.COMENTARIOS}}</td>					
											<td style="width: 150px;" v-if="opcion.NOMBRE_CREADOR">{{opcion.NOMBRE_CREADOR}} {{opcion.FECHA_CREACION}}</td>
											<td style="width: 150px;" v-else>{{opcion.SOLICITANTE}} {{opcion.FECHA_CREACION}}</td>																							
									</tr>
								</template>																						
							</tbody>
						</table>
					</div>
					<div class="modal-footer">	
						<button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cerrar</button>	
						<button type="button" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-dismiss="modal" v-if="!info_sitio.length == 0" @click="descargar">Descargar</button>                                   
					</div>
				</div>
			</div>
		</div>
	</div>
</span>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header card-header-tabs-line" style="min-height: fit-content;">
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                            <li class="nav-item">
								<button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab" href="#Cont-Recibidos" >
									<span class="nav-text font-size-lg">Recibidos</span>
								</button>
							</li>
							<li class="nav-item">
								<button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="#Cont-Completados" >
									<span class="nav-text font-size-lg">Completados</span>
								</button>
							</li>
						</ul>
					</div>
				</div>
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<div class="table-container">
							<div class="tab-content">
								<div class="tab-pane fade show active" id="Cont-Recibidos">
								</div>
								<div class="tab-pane fade" id="Cont-Completados">
								</div>
						</div>

						<table class="table table-separate table-head-custom table-checkable" id="datatable-equipos">
							<thead>
								<tr>
									<th class="sticky">FOLIO</th>																	
									<th class="text-center sticky">Tipo solicitud</th>
									<th class="text-center sticky">Cantidad</th>								
									<th class="text-center sticky">Solicitante</th>
									<th class="text-center sticky">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="solicitudes.length > 0">
									<tr v-for="e in solicitudes" role="row" class="odd">										
										<td class="dtr-control" tabindex="0">{{e.FOLIO}}</td>										
										<td style="min-width: 150px; max-width: 150px;" v-if="e.TIPO_SOLICITUD == 0">Solicitud de EPIs</td>
										<td style="min-width: 150px; max-width: 150px;" v-else>Solicitud de Ropa de Trabajo</td>
										<td style="min-width: 100px; max-width: 100px; text-align: center;">{{e.CANTIDAD}}</td>
										<td style="min-width: 250px; max-width: 250px;" v-if="e.FORMULARIO">
											<span>
												<div><b>Nombre:</b> {{e.RESPUESTAS.NOMBRE}}</div>
												<div><b>Fecha solicitud:</b> {{e.FECHA_CREACION}}</div>											
											</span>
										</td>
										<td style="min-width: 250px; max-width: 250px;" v-else-if="e.NOMBRE_CREADOR">
											<span>
												<div><b>Nombre:</b> {{e.NOMBRE_CREADOR}}</div>
												<div><b>Fecha solicitud:</b> {{e.FECHA_CREACION}}</div>											
											</span>
										</td>
										<td style="min-width: 250px; max-width: 250px;" v-else>
											<span>
												<div><b>Nombre:</b> {{e.NOMBRE}}</div>
												<div><b>Fecha solicitud:</b> {{e.FECHA_CREACION}}</div>											
											</span>
										</td>
										<td style="text-align: center;">
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">											    	
													<a class="dropdown-item" @click="exportar_excel_solicitud(e.ID, e.TIPO_SOLICITUD)">Descargar</a>
													<a class="dropdown-item" @click="visualizar_detalle(e.ID, e.TIPO_SOLICITUD)">Visualizar</a>
													<a class="dropdown-item" v-if="e.FORMULARIO" @click="visualizar_formulario(e.RESPUESTAS)">Formulario</a>
													<a class="dropdown-item" v-if="e.ESTATUS == 'COMPLETADO'" @click="descargar_comprobante(e.ACUSE,e.FOLIO)">Comprobante</a>
													<a class="dropdown-item" v-else @click="abrir_modal_para_archivo('acuse', e.ID, e.FOLIO)">Completar</a>
												</div>
											</div>
                                        </td>
									</tr>
								</template>
								<template v-else>
									<tr>
                                    	<td class=" align-middle text-center text-muted" colspan="5">No hay solicitudes con estatus "{{ estatus_filtro }}" disponibles.</td>
                                	</tr>
								</template>
							</tbody>
						</table>
						<table class="table table-bordered" id="datatable-solicitud-excel" :data-cols-width="colum_excel" style="display: none;">												
							<thead>	
								<tr></tr>
								<tr></tr>
								<tr>
									<th></th>
									<th>Solicitado por:</th>
									<th>{{solicitante}}</th>
								</tr>
								<tr></tr>										
								<tr>												
									<th scope="col">No.</th>
									<th scope="col">Nombre</th>
									<th scope="col">Tecnologí­a</th>
									<th scope="col" class="text-center">Sitio</th>
									<!-- <th scope="col">Razón Social</th> -->
									<th scope="col" class="text-center">Cantidad</th>
									<th scope="col">Talla</th>
									<th scope="col">Comentarios</th>												
								</tr>
							</thead>
							<tbody v-if="articulos_solicitados.length == 0">
								<th scope="col" colspan="9">Sin selecciones.</th>
							</tbody>
							<tbody v-else>
								<template v-for="(articulo, index) in articulos_solicitados">
									<tr>													
										<th scope="row" style="width: 30px;">{{index + 1}}</th>
										<td style="width: 150px;">{{articulo.NOMBRE}}</td>
										<td style="width: 100px;" class="text-center">{{articulo.TECNOLOGIA}}</td>
										<td style="width: 150px;" class="text-center">{{articulo.SITIO}}</td>
										<!-- <td>{{articulo.RAZON_SOCIAL}}</td> -->
										<td style="width: 100px" class="text-center">{{articulo.CANTIDAD}}</td>
										<td v-if="articulo.TALLAS != ''" style="width: 150px;">{{articulo.TALLA}}</td>
										<td v-else></td>
										<td style="width: 400px;">{{articulo.COMENTARIOS}}</td>																							
									</tr>
								</template>																						
							</tbody>
						</table>
						<table class="table table-bordered" id="datatable-formulario-excel" style="display: none;">						
							<thead>	
								<tr>
									<th colspan="10"></th> <!-- Espacio para dejar las primeras dos columnas vacías -->
								</tr>
								<tr>
									<th colspan="10"></th> <!-- Espacio para dejar las primeras dos columnas vacías -->
								</tr>																
								<tr>												
									<th colspan="10" scope="col">1.- Escribe tu nombre completo:</th>
								</tr>
								<tr>
									<th colspan="10" scope="col" >{{ajeno.NOMBRE}}</th>	
								</tr>
								<tr>
									<th colspan="10" scope="col">2.- Escribe tu correo Enel (Si aún no tienes correo Enel, escribe NA)</th>	
								</tr>
								<tr>
									<th colspan="10" scope="col">{{ajeno.CORREO}}</th>										
								</tr>
								<tr>
									<th colspan="10" scope="col">3.- Selecciona tu área (en caso de no encontrarla, selecciona **Otra**)</th>	
								</tr>
								<tr>
									<th colspan="10" scope="col">{{ajeno.AREA}}</th>										
								</tr>
								<tr>
									<th colspan="10" scope="col">4.- Si seleccionaste **Otra**; por favor, indícanos cuál es tu área</th>	
								</tr>
								<tr>
									<th colspan="10" scope="col">{{ajeno.OTRO_AREA}}</th>										
								</tr>
								<tr>
									<th colspan="10" scope="col">8.- Selecciona tu lugar de Trabajo (Donde radicas)</th>	
								</tr>
								<tr>
									<th colspan="10" scope="col">{{ajeno.SITIO}}</th>										
								</tr>
								<tr>
									<th colspan="10" scope="col">6.- Escribe el nombre de tu jefe directo</th>	
								</tr>
								<tr>
									<th colspan="10" scope="col">{{ajeno.JEFE}}</th>										
								</tr>
								<tr>
									<th colspan="10" scope="col">7.- Selecciona la opción que corresponda según sea el caso</th>	
								</tr>
								<tr>
									<th colspan="10" scope="col">{{ajeno.SITUACION}}</th>										
								</tr>
								<tr>
									<th colspan="10" scope="col">8.- ¿Con que perioricidad vas a Sitio?</th>	
								</tr>
								<tr>
									<th colspan="10" scope="col">{{ajeno.PERIORICIDAD}}</th>										
								</tr>
								<tr v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
									<th colspan="10" scope="col">9.- Indica la fecha de tu primer visita</th>	
								</tr>
								<tr v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
									<th colspan="10" scope="col">{{ajeno.PRIMER_VISITA}}</th>										
								</tr>
								<tr v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
									<th colspan="10" scope="col">10.- Selecciona el Sitio al que irás de visita (Si vas a varios sitios o no vas a un sitio de Enel o Enel MX selecciona *Otro)</th>	
								</tr>
								<tr v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
									<th colspan="10" scope="col">{{ajeno.SITIO}}</th>										
								</tr>
								<tr v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
									<th colspan="10" scope="col">11.- Si seleccionaste *Otro Indica a que sitio irás</th>	
								</tr>
								<tr v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
									<th colspan="10" scope="col">{{ajeno.OTRO_VISITA}}</th>										
								</tr>
								<tr v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
									<th colspan="10" scope="col">12.- Indica la actividad o actividades que realizarás en tu visita a Sitio</th>	
								</tr>
								<tr v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
									<th colspan="10" scope="col">{{ajeno.ACTIVIDAD}}</th>									
								</tr>
								<tr v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
									<th colspan="10" scope="col">Fecha de Visita:</th>	
								</tr>
								<tr v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
									<th colspan="10" scope="col">9.- Selecciona el Sitio al que irás de visita (Si vas a varios sitios o no vas a un sitio de Enel o Enel MX selecciona *Otro)</th>	
								</tr>
								<tr v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
									<th colspan="10" scope="col">{{ajeno.VISITA}}</th>										
								</tr>
								<tr v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
									<th colspan="10" scope="col">10.- Indica en que fecha irás de visita a Sitio</th>	
								</tr>
								<tr v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
									<th colspan="10" scope="col">{{ajeno.PRIMER_VISITA}}</th>										
								</tr>
								<tr v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
									<th colspan="10" scope="col">11.- Si seleccionaste *Otro Indica a que sitio irás</th>	
								</tr>
								<tr v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
									<th colspan="10" scope="col">{{ajeno.OTRO_VISITA}}</th>										
								</tr>
								<tr v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
									<th colspan="10" scope="col">12.- Indica la actividad o actividades que realizarás en tu visita a Sitio</th>	
								</tr>
								<tr v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
									<th colspan="10" scope="col">{{ajeno.ACTIVIDAD}}</th>										
								</tr>
							</thead>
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
	<div class="modal fade bd-example-modal-lg" id="modal-formulario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-formulario" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">                    
					<h5 class="modal-title" id="modal-formulario">Gestión EPP</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body" >
					<div class="form-group row" style="height: 45vh; overflow-y: auto;">
							<div class="col-lg-12 mb-5">
								<h3>Datos Generales:</h3>
							</div>							
							<div class="col-lg-12">
								<label>1.- Escribe tu nombre completo:<span class="text-danger">*</span></label>
								<div>
									<input type="text" class="form-control" placeholder="Nombre completo" v-model="ajeno.NOMBRE" disabled>
								</div>								
							</div>
							<div class="col-lg-12 mt-3">
								<label>2.- Escribe tu correo Enel (Si aún no tienes correo Enel, escribe NA)<span class="text-danger">*</span></label>
								<input type="text" class="form-control" placeholder="Escribe tu correo" v-model="ajeno.CORREO" disabled>								
							</div>
							<div class="col-lg-12 mt-3">
								<label>3.- Selecciona tu área (en caso de no encontrarla, selecciona **Otra**)<span class="text-danger">*</span></label>				
								<select v-model="ajeno.AREA" class="form-control datatable-input" disabled >
									<option value="" disabled selected>Selecciona tu área</option>
									<template v-for="a in areas">
										<option :value="a.AREAS">{{a.AREAS}}</option>
									</template>
								</select>																
							</div>		
							<div class="col-lg-12 mt-3">
								<label>4.- Si seleccionaste **Otra**; por favor, indícanos cuál es tu área</label>
								<input type="text" class="form-control" placeholder="Si seleccionaste **Otra**; por favor, indícanos cuál es tu área" v-model="ajeno.OTRO_AREA" disabled>														
							</div>			
							<div class="col-lg-12 mt-3">
								<label>5.- Selecciona tu lugar de Trabajo (Donde radicas)<span class="text-danger">*</span></label>				
								<select v-model="ajeno.SITIO" class="form-control datatable-input" disabled>
									<option value="" disabled selected>Selecciona tu sitio</option>
									<template v-for="s in sitios">
										<option :value="s.SITIO">{{s.SITIO}}</option>
									</template>
								</select>																	
							</div>		
							<div class="col-lg-12 mt-3">
								<label>6.- Escribe el nombre de tu jefe directo<span class="text-danger">*</span></label>
								<input type="text" class="form-control" placeholder="Escribe el nombre de tu jefe directo" v-model="ajeno.JEFE" disabled>								
							</div>	
							<div class="col-lg-12 mt-3">
								<label>7.- Selecciona la opción que corresponda según sea el caso<span class="text-danger">*</span></label>
								<div class="ml-5">
									<input type="radio" id="nuevoIngreso" value="Nuevo Ingreso (Oficinas CDMX)" v-model="ajeno.SITUACION" disabled>
									<label for="nuevoIngreso">Nuevo Ingreso (Oficinas CDMX)</label>
								</div>
								<div class="ml-5">
									<input type="radio" id="visitaSitio" value="Voy de visita a Sitio" v-model="ajeno.SITUACION" disabled>
									<label for="visitaSitio">Voy de visita a Sitio</label>
								</div>								
							</div>		
							<div class="col-lg-12 mt-3">
								<label>8.- ¿Con que perioricidad vas a Sitio?<span class="text-danger">*</span></label>
								<div class="ml-5">
									<input type="radio" id="nuevoIngreso" value="Menos de 2 veces al mes" v-model="ajeno.PERIORICIDAD" disabled>
									<label for="2veces">Menos de 2 veces al mes</label>
								</div>
								<div class="ml-5">
									<input type="radio" id="visitaSitio" value="Más de 3 veces al mes" v-model="ajeno.PERIORICIDAD"disabled>
									<label for="3veces">Más de 3 veces al mes</label>
								</div>
								<div class="ml-5">
									<input type="radio" id="visitaSitio" value="Visitas constantes sitio en distintas fechas" v-model="ajeno.PERIORICIDAD" disabled>
									<label for="distintas">Visitas constantes sitio en distintas fechas</label>
								</div>								
							</div>
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
								<label>9.- Indica la fecha de tu primer visita<span class="text-danger">*</span></label>
								<input type="date" class="form-control" v-model="ajeno.PRIMER_VISITA" disabled>								
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
								<label>10.- Selecciona el Sitio al que irás de visita (Si vas a varios sitios o no vas a un sitio de Enel o Enel MX selecciona *Otro)<span class="text-danger">*</span></label>				
								<select v-model="ajeno.VISITA" class="form-control datatable-input" disabled>
									<option value="" disabled selected>Selecciona el sitio que visitas</option>
									<template v-for="s in sitios">
										<option :value="s.SITIO">{{s.SITIO}}</option>
									</template>
									<option value="*Otro">*Otro</option>
								</select>																
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
								<label>11.- Si seleccionaste *Otro Indica a que sitio irás</label>
								<input type="text" class="form-control" placeholder="Si seleccionaste *Otro Indica a que sitio irás" v-model="ajeno.OTRO_VISITA" disabled>								
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
								<label>12.- Indica la actividad o actividades que realizarás en tu visita a Sitio</label>
								<textarea class="form-control" placeholder="Indica la actividad o actividades que realizarás en tu visita a Sitio" v-model="ajeno.ACTIVIDAD" disabled></textarea>							
							</div>	
														
							<div class="col-lg-12 mt-5 mb-5" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<h3>Fecha de Visita:</h3>
							</div>		
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<label>9.- Selecciona el Sitio al que irás de visita (Si vas a varios sitios o no vas a un sitio de Enel o Enel MX selecciona *Otro)<span class="text-danger">*</span></label>				
								<select v-model="ajeno.VISITA" class="form-control datatable-input" disabled>
									<option value="" disabled selected>Selecciona el sitio que visitas</option>
									<template v-for="s in sitios">
										<option :value="s.SITIO">{{s.SITIO}}</option>
									</template>
									<option value="*Otro">*Otro</option>
								</select>																
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<label>10.- Indica en que fecha irás de visita a Sitio<span class="text-danger">*</span></label>
								<input type="date" class="form-control" v-model="ajeno.PRIMER_VISITA" disabled>								
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<label>11.- Si seleccionaste *Otro Indica a que sitio irás</label>
								<input type="text" class="form-control" placeholder="Si seleccionaste *Otro Indica a que sitio irás" v-model="ajeno.OTRO_VISITA" disabled>																
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<label>12.- Indica la actividad o actividades que realizarás en tu visita a Sitio</label>
								<textarea class="form-control" placeholder="Indica la actividad o actividades que realizarás en tu visita a Sitio" v-model="ajeno.ACTIVIDAD" disabled></textarea>								
							</div>	
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>  
					<button type="button" class="btn btn-primary font-weight-bold" @click="descargarFormulario()">Descargar</button>    
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade bd-example-modal-lg" id="modal-detalle-solicitud" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-detalle-solicitud-label" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-detalle-solicitud-label" v-if="vista_mostrar == 0">Solicitud de EPIs</h5>
					<h5 class="modal-title" id="modal-detalle-solicitud-label" v-else>Solicitud de Ropa de Trabajo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
					<table class="table table-bordered" >												
								<thead>	
									<tr></tr>
									<tr></tr>
									<tr></tr>
									<tr></tr>										
									<tr>												
										<th scope="col">No.</th>
										<th scope="col">Nombre</th>
										<th scope="col">Tecnología</th>
										<th scope="col" class="text-center">Sitio</th>
										<!-- <th scope="col">Razón Social</th> -->
										<th scope="col" class="text-center">Cantidad</th>
										<th scope="col">Talla</th>
										<th scope="col">Comentarios</th>											
									</tr>
								</thead>
								<tbody v-if="articulos_solicitados.length == 0">
									<th scope="col" colspan="9">Sin selecciones.</th>
								</tbody>
								<tbody v-else>
									<template v-for="(articulo, index) in articulos_solicitados">
										<tr>													
											<th scope="row" style="width: 30px;">{{index + 1}}</th>
											<td style="width: 150px;">{{articulo.NOMBRE}}</td>
											<td style="width: 100px;" class="text-center">{{articulo.TECNOLOGIA}}</td>
											<td style="width: 400px;" class="text-center">{{articulo.SITIO}}</td>
											<!-- <td>{{articulo.RAZON_SOCIAL}}</td> -->
											<td style="width: 100px" class="text-center">{{articulo.CANTIDAD}}</td>
											<td v-if="articulo.TALLAS != ''" style="width: 150px;">{{articulo.TALLA}}</td>
											<td v-else></td>
											<td style="width: 400px;">{{articulo.COMENTARIOS}}</td>																						
										</tr>
									</template>																						
								</tbody>
							</table>
					</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>                                           
                </div>
            </div>
        </div>
    </div>
	<!-- modal con dropzone para agregar checklist -->
    <div class="modal fade bd-example-modal-xl" id="modal-acuse-dz" tabindex="-1" role="dialog" aria-labelledby="modalAcuse" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
						Completar solicitud
						<span class="mx-3 border-left border-secondary text-folio-modal pl-3"> 
                            Folio: 
                            <span style="font-weight: 600;">{{ folio_solicitud }}</span>
                        </span>
					</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
					<p>Para completar el proceso de su solicitud, es requisito indispensable adjuntar el <strong>acuse firmado</strong> como evidencia de la entrega de los equipos asociados a esta solicitud para proceder a su estado final.</p>
                    <div class="text-center mb-4">
						<button class="btn btn-primary" @click="obtener_datos_y_generar_pdf">
							<i class="fas fa-download mr-2"></i>Descargar Formato de Acuse
						</button>
					</div>
					<p>Una vez descargado, complétalo, fírmalo y sube el archivo aquí:</p>
					<div id="dz-acuse-solicitud" class="dropzone dropzone-default dropzone-success dz-clickable py-5">
                        <div class="dropzone-msg dz-message needsclick">
                            <h3 class="dropzone-msg-title">
                                <i class="far fa-regular fa-file" style="font-size: 4rem;"></i>
                            </h3> 
                            <div class="dropzone-msg-desc" style="font-size: 1.5rem;">Elige un archivo o arrastralo directamente aquí</div>
                            <div class="dropzone-msg-desc">
                                <em>Solamente archivos PDF</em>
                            </div>
                        </div>
                    </div>  
					
					<div id="archivo-cargado" v-if="acuse_info.FILENAME" class="mt-3 p-3 bg-light border rounded">
						<div class="d-flex align-items-center justify-content-between">
							<div class="d-flex align-items-center">
								<!-- Icono PDF -->
								<div class="file-icon-container mr-3" style="width: 50px; height: 50px;">
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" style="width: 100%; height: 100%; fill: #dc3545;">
										<path d="M181.9 256.1c-5-16-4.9-46.9-2-46.9 8.4 0 7.6 36.9 2 46.9zm-1.7 47.2c-7.7 20.2-17.3 43.3-28.4 62.7 18.3-7 39-17.2 62.9-21.9-12.7-9.6-24.9-23.4-34.5-40.8zM86.1 428.1c0 .8 13.2-5.4 34.9-40.2-6.7 6.3-29.1 24.5-34.9 40.2zM248 160h136v328c0 13.3-10.7 24-24 24H24c-13.3 0-24-10.7-24-24V24C0 10.7 10.7 0 24 0h200v136c0 13.2 10.8 24 24 24zm-8 171.8c-20-12.2-33.3-29-42.7-53.8 4.5-18.5 11.6-46.6 6.2-64.2-4.7-29.4-42.4-26.5-47.8-6.8-5 18.3-.4 44.1 8.1 77-11.6 27.6-28.7 64.6-40.8 85.8-.1 0-.1.1-.2.1-27.1 13.9-73.6 44.5-54.5 68 5.6 6.9 16 10 21.5 10 17.9 0 35.7-18 61.1-61.8 25.8-8.5 54.1-19.1 79-23.2 21.7 11.8 47.1 19.5 64 19.5 29.2 0 31.2-32 19.7-43.4-13.9-13.6-54.3-9.7-73.6-7.2zM377 105L279 7c-4.5-4.5-10.6-7-17-7h-6v128h128v-6c0-6.4-2.5-12.5-7-17z"/>
									</svg>
								</div>
								
								<!-- Información del archivo -->
								<div>
									<div class="font-weight-bold">{{ acuse_info.NAME }}</div>
									<small class="text-muted">Archivo PDF</small>
								</div>
							</div>
							
							<!-- Botón para eliminar -->
							<div>
								<button class="btn btn-sm btn-outline-danger" @click="eliminar_archivo_cargado">
									<i class="fas fa-trash-alt"></i> Eliminar
								</button>
							</div>
						</div>
					</div>
                </div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary" @click="cambiar_estado_completado">Guardar</button>
				</div>
            </div>
        </div>
    </div>
</div>



<?= 
// BÃºsqueda
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "'.$_REQUEST['b'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?= 
// PaginaciÃ³n
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>