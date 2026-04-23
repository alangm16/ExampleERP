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
      	max-height: 600px; 
      	overflow-y: auto; 
   		}

		.completado-span {
		background-color: rgba(138, 215, 136, 0.49);
		padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		color: rgb(43, 103, 41);
		font-size: 0.55rem; 
    	white-space: nowrap;
		min-width: 230px;
		text-align: center;
		}

		.retorno-span {
		background-color: rgba(255, 149, 0, 0.25);
		padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		color: rgb(184, 86, 0);
		min-width: 230px;
		text-align: center;
		}

		.no-utilizable-span {
		background-color: rgba(220, 53, 69, 0.49);
		padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		color: rgb(114, 28, 36);
		min-width: 230px;
		text-align: center;
		}

		.default-span {
		background-color: rgba(108, 117, 125, 0.49);
		padding: 2px 8px;
		letter-spacing: 0.5px;
		border-radius: 5px;
		position: relative;
		display: inline-block;
		color: rgb(52, 58, 64);
		min-width: 230px;
		text-align: center;
		}
</style>
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Bitacora de Mantenimiento de EPPs/EPCs</h5>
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
						<input id="datepicker" name="fecha" type="text" class="form-control" readonly  placeholder="Seleccione una fecha inicio"/>
						<div class="input-group-append">
							<span role="button" @click="limpiar_date()" data-toggle="tooltip" data-placement="top" data-original-title="Quitar fecha seleccionada" class="input-group-text">
							<i class="la la-calendar-check-o"></i>
							</span>
						</div>
					</div>
				</div>
				<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
					Buscar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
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
						<table class="table table-separate table-head-custom table-checkable" id="datatable-pacientes">
							<thead>
								<tr>
									<th class="sticky">ID</th>
									<th class="sticky">Nombre</th>
									<th class="sticky">Información</th>
									<th class="sticky">Datos de Asignación</th>
									<th class="sticky">Proveedor</th>
									<th class="sticky">Comentarios</th>
									<th class="sticky">Fecha Movimiento</th>	
									<th class="sticky">Tipo de Movimiento</th>
									<th class="sticky">Archivo Adjunto</th>																	
								</tr>
							</thead>
							<tbody>
								<template v-for="a in asignaciones">
									<tr role="row" class="odd">
										<td class="dtr-control" tabindex="0" style="">{{a.ID}}</td>
										<!-- <td>
											<span>
												<div class="font-weight-bolder font-size-lg mb-0">{{a.NOMBRE_TEC}}</div>
												<div class="font-weight-bold text-muted">{{a.EMAIL}}</div>
											</span>
										</td>		-->					
													
										<td>{{a.NOMBRE}}</td>
									
										<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div><b>Marca:</b> {{a.MARCA}}</div>
												<div><b>Modelo:</b> {{a.MODELO}}</div>
												<div><b>Número de Serie:</b> {{a.NUMERO_SERIE}}</div>
											</span>
										</td>

										<td style="min-width: 250px; max-width: 250px;">
											<span>
												<div><b>Técnico:</b> {{a.NOMBRE_TECNICO ? a.NOMBRE_TECNICO : "No asignado"}}</div>
												<div><b>Parque:</b> {{a.NOMBRE_PARQUE ? a.NOMBRE_PARQUE : "No asignado"}}</div>										
												<div><b>Planta:</b> {{a.PLANTA_TECNICO ? a.PLANTA_TECNICO : "No asignado"}}</div>
											</span>
										</td>

										
										<td>
										<div v-if="a.TIPO_MOVIMIENTO == 'mantenimiento'">{{a.RAZON_SOCIAL}}</div>
										<div v-else class="font-weight-bold text-muted">No aplica</div>
										</td> 
										<td>{{a.COMENTARIOS}}</td> 
										<td>{{format_date(a.FECHA_MOVIMIENTO)}}</td>
										<td>
											<span :class="getTipoClass(a.TIPO_MOVIMIENTO)">
												<div style="text-transform: capitalize;" class="font-weight-bolder font-size-lg mb-0">
													{{a.TIPO_MOVIMIENTO}}
												</div>
											</span>
										</td>
										<td><a v-if="a.NOMBRE_ARCHIVO != null" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 validar" @click="download(a.ARCHIVO)"><i class="icon fas fa-file	 text-dark-50"></i></a></td> 
										
										
										<!-- <td>{{format_date(a.FECHA_FIN)}}</td>
										<td>
											<span>
												<div style="text-transform: capitalize;" class="font-weight-bolder font-size-lg mb-0">{{a.STATUS}}</div>
												<div v-if="a.STATUS == 'devuelta'" class="font-weight-bold text-muted">{{format_date(a.FECHA_DEVOLUCION)}}</div>
											</span>
										</td>
										<td>{{a.COMENTARIOS_DEVOLUCION}}</td>
										<td style=""><a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 validar" @click="mostrarAsignaciones(a)"><i class="icon fas fa-file	 text-dark-50"></i></a></td>   -->
									</tr>
								</template>
							</tbody>
						</table>
						</div>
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
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-reportes-diarios-label">
						Asignación de EPP/EPC
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center" style="background-color: none;">
					<div id="reporte" v-html="reporte" ></div>
				</div>
				<div class="modal-footer">
					<button type="button" onClick="window.location.reload();" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
					<button v-on:click="print_comprobante" type="button" class="btn btn-primary">
						Imprimir
					</button>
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