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
		z-index: 1000;
	}

	.table-container {
      max-height: 550px; 
	  height: 70vh; /* Define la altura máxima del contenedor de la tabla */
      overflow-y: auto; /* Permite el scroll solo en el eje Y */
    }
</style>
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Almacen digital (Consumibles)</h5>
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
						<table class="table table-separate table-head-custom table-checkable" id="datatable-equipos">
							<thead>
								<tr>
									<th class="sticky"></th>	
									<th class="sticky">ID</th>																	
									<th class="sticky">Equipo</th>
									<th class="sticky">Marca</th>
									<th class="sticky">Modelo</th>
									<th class="sticky">Parque</th>									
									<th class="sticky">Cantidad</th>									
									<th class="sticky">Usuario</th>
									<th class="sticky">Fecha de Creacion</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="e in equipos_proteccion">
									<tr role="row" class="odd">
										<td v-if="e.IMAGEN == '' || e.IMAGEN == null"><div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div></td>	
										<td v-else><div class="symbol symbol-60 symbol-sm flex-shrink-0"><img v-bind:src="global_repo+'/'+e.IMAGEN"></div></td>											
										<td class="dtr-control" tabindex="0" style="">{{e.ID}}</td>										
										<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div class="font-weight-bolder font-size-lg mb-0">{{e.NOMBRE}}</div>									
											</span>
										</td>
										<!--<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div><b>Marca:</b> {{e.MARCA}}</div>
												<div><b>Modelo:</b> {{e.MODELO}}</div>												
											</span>
										</td>-->
										<td>{{e.MARCA}}</td>
										<td>{{e.MODELO}}</td>
										<td>{{e.PARQUE}}</td>
										<td>{{e.CANTIDAD}}</td>										
										<td>
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">		
													<a class="dropdown-item" v-bind:href="'./?view=zonaepi-editar-equipo&amp;zonaepi-editar-equipo&amp;id=' + e.ID + '&consumible=true'">Editar</a>									    	
													<a class="dropdown-item" data-toggle="modal" data-target="#modal-ingresar" @click="id = e.ID">Ingresar</a>
													<a class="dropdown-item" @click="baja_equipo(e.ID)" >Archivar</a>
													<a class="dropdown-item" data-toggle="modal" data-target="#modal-asignar" @click="buscar_tecnicos(e, e.ID, e.ID_PARQUE, e.CANTIDAD)" >Asignar</a>
											    </div>
											</div>
										</td>
										<!--<td style="min-width: 250px; max-width: 250px;">
											<span>
												<div><b>Usuario:</b> {{e.NOMBRE_CREADOR}}</div>
												<div><b>Fecha Creación:</b> {{e.FECHA_CREACION}}</div>											
											</span>
										</td>-->
										<td>{{e.NOMBRE_CREADOR}}</td>
										<td>{{e.FECHA_CREACION}}</td>												
									</tr>
								</template>
							</tbody>
						</table>
						<table class="table table-separate table-head-custom table-checkable" id="datatable-equipos-excel" style="display: none;" :data-cols-width="colum_excel">
							<thead>
								<tr>									
								<th></th>	
									<th>ID</th>																	
									<th>Equipo</th>
									<th>Marca</th>
									<th>Modelo</th>
									<th>Parque</th>									
									<th>Cantidad</th>									
									<th>Usuario</th>
									<th>Fecha de Creacion</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="e in equipos_proteccion_excel">
									<tr role="row" class="odd">	
										<td></td>																												
										<td class="dtr-control" tabindex="0" style="">{{e.ID}}</td>										
										<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div class="font-weight-bolder font-size-lg mb-0">{{e.NOMBRE}}</div>									
											</span>
										</td>
										<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div>{{e.MARCA}}</div>										
											</span>
										<td style="min-width: 230px; max-width: 230px;">
											<span>
												<div>{{e.MODELO}}</div>												
											</span>
										</td>
										<td>{{e.PARQUE}}</td>
										<td>{{e.CANTIDAD}}</td>
										<td>{{e.NOMBRE_CREADOR}}</td>
										<td>{{e.FECHA_CREACION}}</td>	

										<!--<td style="min-width: 250px; max-width: 250px;">
											<span>
												<div>{{e.NOMBRE_CREADOR}}</div>										
											</span>
										</td>
										<td style="min-width: 250px; max-width: 250px;">
											<span>
												<div>{{e.FECHA_CREACION}}</div>											
											</span>
										</td>	-->												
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
	<div class="modal fade" id="modal-ingresar" tabindex="-1" role="dialog" aria-labelledby="modal-ingresar" aria-hidden="true" data-backdrop="static">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Dar entrada a inventario</h5>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label> Cantidad <span class="text-danger">*</span></label>
							<input type="number" v-model="cantidad" id="kt_subheader_search_form"class="form-control">						
							<span class="form-text text-muted"> Ingrese la cantidad que ingresará del equipo. </span>
						</div>
					</div>

					<div class="modal-footer">
						<a type="button" class="btn btn-light-primary font-weight-bold" data-toggle="modal" data-target="#modal-ingresar" >Cancelar</a>
						<button type="button" class="btn btn-primary font-weight-bold" @click="ingresar_equipo()">Aceptar</button>
					</div>
				</div>
			</div>

		</div>
	</div>
	<div class="modal fade" id="modal-asignar" tabindex="-1" role="dialog" aria-labelledby="modal-asignar" aria-hidden="true" data-backdrop="static">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Aisgnar equipo</h5>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label> Cantidad <span class="text-danger">*</span></label>
							<input type="number" v-model="cantidad" id="kt_subheader_search_form"class="form-control">						
							<span class="form-text text-muted"> Ingrese la cantidad que se asignará del equipo. </span>
						</div>
						<div class="form-group">
							<label>Técnico</label>
							<div class="col-15">
								<div class="input-group">
									<select name="colaborador" id="select_colaborador" data-show-subtext="false" v-model="colaborador_selected" data-live-search="true" class="selectpicker form-control select2">										
									</select>
								</div>
							</div>
						</div> 
					</div>

					<div class="modal-footer">
						<a type="button" class="btn btn-light-primary font-weight-bold" data-toggle="modal" data-target="#modal-asignar" >Cancelar</a>
						<button type="button" class="btn btn-primary font-weight-bold" @click="asignar_equipo()">Aceptar</button>
					</div>
				</div>
			</div>

		</div>
	</div>
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-reportes-diarios-label">
						Entrega de Equipo genérico
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center" style="background-color: none;">
					<div id="reporte" v-html="reporte" ></div>
				</div>
				<div class="modal-footer">
					<button type="button" v-on:click="recargar_pagina();" class="btn btn-light-primary font-weight-bold">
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