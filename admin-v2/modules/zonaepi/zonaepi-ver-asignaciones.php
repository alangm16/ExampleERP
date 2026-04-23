<style>
		@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
		}
		.title{
			font-size: 11px;
		}
		.reporte{
			align-items: center;
			display: flex;
			flex-direction: column;
			background-color: none;
			margin-top: 40px;
		}
		.red{
			background-color: #ff0000;
		}
		#reporte{
			background-color: none;
		}
		h3 {
			text-align: center;
			}
		.reporte table, .reporte  th, .reporte td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
			font-family: 'Arial_Narrow';
        }
                
        .espacio  {
            height:26px;

           
		}
        .campo {
            width: 120px;
        }
        .left {
            text-align: left !important;
            height: 30px;
            background-color: #b6b5b5;
            width: 100px;
        }
        table {
             width: 90%; 
			 background-color: none;
        }
        .restrictions{
            font-size: 9px;
        }
        .background{
            background-color: #b6b5b5; 
        }
		.actividades{
			 min-width: 250px;
			 text-align: left;
		}
		.horas{
			min-width: 50px;
		}
		.wtg{
			min-width: 70px;
		}
		
			table {

			overflow-x:auto;
			}
			table td {
			word-wrap: break-word;
			max-width: 500px;
			}
			#datatable-actividades td {
			white-space:inherit;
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
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Asignaciones de EPPs/EPCs a colaborador</h5>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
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
				<div class="ml-3" style="width: 250px;">
					<div class="input-group date">
						<input id="datepicker" name="fecha" type="text" class="form-control" readonly  placeholder="Seleccione una fecha de asignacion"/>
						<div class="input-group-append">
							<span role="button" @click="limpiar_date()" data-toggle="tooltip" data-placement="top" data-original-title="Quitar fecha seleccionada" class="input-group-text">
							<i class="la la-calendar-check-o"></i>
							</span>
						</div>
					</div>
				</div>
				<div class="input-group ml-3" style="width: 200px;">
					<!-- <select @click="" class="form-control form-control-sm " style="width: 100%;" id="select-colaborador" data-var-name="id_tecnico" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un técnico" v-select2>
						<option :value="null">Todos los tecnicos</option>
						<option v-for="t in tecnicos" :value="t.ID">{{ t.NOMBRE }}</option>
					</select> -->
					<select name="tecnico" id="select_tecnico" data-show-subtext="false" v-model="id_tecnico" data-live-search="true" class="selectpicker form-control select2">										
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
			<a href="./?view=zonaepi-asignar-equipo" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Asignar EPP/EPC a colaborador"> Asignar EPP/EPC </a>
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
						<table class="table table-separate table-head-custom table-checkable" id="datatable-asignaciones">
							<thead>
								<tr>
									<th class="sticky">ID</th>
									<th class="sticky">Colaborador</th>
									<th class="sticky">Equipo</th>	
									<th class="sticky">Información</th>								
									<th class="sticky">Asignación</th>
									<th class="sticky">Estado</th>
									<th class="sticky">Comentarios</th>
									<th class="sticky">Documento</th>
									<th class="sticky">Campos de Control</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="a in asignaciones">
									<tr role="row" class="odd">
										<td class="dtr-control" tabindex="0" style="">{{a.ID}}</td>
										<td>
											<span>
												<div class="font-weight-bolder font-size-lg mb-0">{{a.NOMBRE_TEC}}</div>
												<div class="font-weight-bold text-muted">{{a.EMAIL}}</div>
											</span>
										</td>							
													
										<td v-if="a.NOMBRE">{{a.NOMBRE}}</td>
										<td v-else>{{a.NOMBRE_G}}</td>
										
										<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div class="font-size-sm" v-if="a.MARCA"><b>Marca:</b> {{a.MARCA}}</div>
												<div class="font-size-sm" v-else><b>Marca:</b> {{a.MARCA_G}}</div>
												<div class="font-size-sm" v-if="a.MODELO"><b>Modelo:</b> {{a.MODELO}}</div>
												<div class="font-size-sm" v-else><b>Modelo:</b> {{a.MODELO_G}}</div>
												<div class="font-size-sm" v-if="a.NUMERO_SERIE"><b>Número de Serie:</b> {{a.NUMERO_SERIE}}</div>
											</span>
										</td>	
										<td style="min-width: 150px; max-width: 150px;">
											<span>
												<div v-if="a.EPPEPC == 1" class="font-weight-bold text-muted">No Aplica</div>
												<div v-else-if="a.EPPEPC == 2">Inicio: {{a.FECHA_INICIO}}</div>			
												<div v-if="a.EPPEPC == 1" class="font-weight-bold text-muted"></div>									
												<div v-else-if="a.EPPEPC == 2">Fin: {{a.FECHA_FIN}}</div>
												<div v-else>Cantidad: {{a.CANTIDAD}}</div>
											</span>
										</td>	

										<td>
											<span>
												<div style="text-transform: capitalize;" class="font-weight-bolder font-size-lg mb-0">{{a.STATUS}}</div>
												<div v-if="a.STATUS == 'devuelta'" class="font-weight-bold text-muted">{{format_date(a.FECHA_DEVOLUCION)}}</div>
											</span>
										</td>
										<td>{{a.COMENTARIOS_DEVOLUCION}}</td>
										<td style=""><a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 validar" @click="mostrarAsignaciones(a)"><i class="icon fas fa-file	 text-dark-50"></i></a></td>  
										<td style="min-width: 250px; max-width: 250px;">
											<span>
												<div v-if="a.CREADOR != 'sys'"><b>Usuario:</b> {{a.NOMBRE_CREADOR}}</div>
												<div v-else><b>Usuario:</b> -- Sin Registro --</div>
												<div><b>Fecha Creación:</b> {{a.FECHA_CREACION}}</div>											
											</span>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						</div>
						
						<table class="table table-separate table-head-custom table-checkable" id="datatable-asignaciones-excel" style="display: none;" :data-cols-width="colum_excel">
							<thead>
								<tr>
									<th></th>								
									<th>Colaborador</th>
									<th>Equipo</th>	
									<th>Información</th>								
									<th>Asignación</th>
									<th>Estado</th>
									<th>Comentarios</th>									
									<th>Campos de Control</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="a in asignaciones_excel">
									<tr role="row" class="odd">	
										<td></td>									
										<td>
											<span>
												<div class="font-weight-bolder font-size-lg mb-0">{{a.NOMBRE_TEC}}</div>
												<div class="font-weight-bold text-muted">{{a.EMAIL}}</div>
											</span>
										</td>							
													
										<td>{{a.NOMBRE}}</td>
										
										<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div class="font-size-sm"><b>Marca:</b> {{a.MARCA}}</div>
												<div class="font-size-sm"><b>Modelo:</b> {{a.MODELO}}</div>
												<div class="font-size-sm"><b>Número de Serie:</b> {{a.NUMERO_SERIE}}</div>
											</span>
										</td>	
										<td style="min-width: 150px; max-width: 150px;">
											<span>
												<div v-if="a.EPPEPC == 1" class="font-weight-bold text-muted">No Aplica</div>
												<div v-else>Inicio: {{a.FECHA_INICIO}}</div>			
												<div v-if="a.EPPEPC == 1" class="font-weight-bold text-muted"></div>									
												<div v-else>Fin: {{a.FECHA_FIN}}</div>
											</span>
										</td>	

										<td>
											<span>
												<div style="text-transform: capitalize;" class="font-weight-bolder font-size-lg mb-0">{{a.STATUS}}</div>
												<div v-if="a.STATUS == 'devuelta'" class="font-weight-bold text-muted">{{format_date(a.FECHA_DEVOLUCION)}}</div>
											</span>
										</td>
										<td>{{a.COMENTARIOS_DEVOLUCION}}</td>										 
										<td style="min-width: 250px; max-width: 250px;">
											<span>
												<div v-if="a.CREADOR != 'sys'"><b>Usuario:</b> {{a.NOMBRE_CREADOR}}</div>
												<div v-else><b>Usuario:</b> -- Sin Registro --</div>
												<div><b>Fecha Creación:</b> {{a.FECHA_CREACION}}</div>											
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
	<div class="modal fade" id="modal-imprimir" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Documento de Asignación</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<iframe id="pdfFrame" style="width: 100%; height: 600px;" frameborder="0"></iframe>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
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
// Parámetro: técnico
	$_REQUEST['t'] ? '
	<script>var global_tecnico = "'.$_REQUEST['t'].'"</script>' : '
	<script>var global_tecnico = null; </script>'
?>

<?= 
// Parámetro: fecha
	$_REQUEST['f'] ? '
	<script>var global_fecha = "'.$_REQUEST['f'].'"</script>' : '
	<script>var global_fecha = ""; </script>'
?>

<?= 
// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>