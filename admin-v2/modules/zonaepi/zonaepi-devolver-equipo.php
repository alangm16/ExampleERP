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
      	max-height: 550px; 
      	overflow-y: auto; 
   		}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5"> 
					Devolución de EPPs/EPCs
				</h6>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="padding: 0px; position: relative; top: -15px;">
				<div class="card-header">
					<h6 class="card-title">
						Selecciona el equipo por devolver
					</h6>
				</div>
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form">
						<div class="card-body">
							<div class="form-group row">
								<div class="col-lg-6">
										<label>Buscar colaborador</label>
										<div class="input-group">
											<div class="input-group-prepend">
												<button class="btn btn-primary" type="button" @click="show_modal_buscar_tecnico()">Buscar</button>
											</div>
											<input v-model="tecnico_selected.NOMBRE" type="text" class="form-control" placeholder="Selecciona un colaborador" disabled>
										</div>
								</div>								
							</div>							
							
							<div class="table-container">
							<div class="example-preview">
								<div class="table-responsive-lg">
									<table class="table">
										<thead>
											<tr>
												<th class="sticky" scope="col"></th>
												<th class="sticky" scope="col">ID</th>
												<th class="sticky" scope="col">Nombre</th>
												<th class="sticky" scope="col">Marca</th>
												<th class="sticky" scope="col">Modelo</th>
												<th class="sticky" scope="col">Número de serie</th>
												<th class="sticky" scope="col">Proyecto</th>
												<th class="sticky" scope="col">Fecha de inicio</th>
												<th class="sticky" scope="col">Fecha de fin</th>											
											</tr>
										</thead>
										<tbody v-if="asignaciones_encontrados.length == 0">
											<tr>
												<th scope="col" colspan="9" class="text-center align-middle">
													<div class="text-muted mb-3">
														<i class="fas fa-info-circle fa-3x mb-3"></i>
														<h5>Seleccione un colaborador</h5>
														<p>Debe seleccionar un colaborador para poder visualizar los equipos.</p>
													</div>
												</th>
											</tr>
										</tbody>
										<tbody v-else>
											<template v-for="(asignaciones,index) in asignaciones_encontrados">
												<tr>
													<th>
													<!-- <label class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4"> -->
														<input class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4" type="checkbox" :id="'check'+index" @click="devolverenGrupo(asignaciones)">
														
													<!-- </label> -->
													</th>
													<th scope="row">{{asignaciones.ID}}</th>
													<td>{{asignaciones.NOMBRE}}</td>
													<td>{{asignaciones.MARCA}}</td>
													<td>{{asignaciones.MODELO}}</td>
													<td>{{asignaciones.NUMERO_SERIE}}</td>
													<td>{{asignaciones.NOMBRE_PROYECTO}}</td>
													<td>{{asignaciones.FECHA_INICIO}}</td>
													<td>{{asignaciones.FECHA_FIN}}</td>																									
												</tr>
											</template>																						
										</tbody>
									</table>
								</div>
							</div>							
							</div>
						</div>						
					</form>
				</div>
				<!--begin::Card body-->
				<div class="card-footer">
							<div class="row">
								<div class="col-lg-9"></div>
								<div class="col-lg-3">
									<button type="button" class="btn btn-secondary" @click="cancelar()">Cancelar</button>
									<button type="button" class="btn btn-primary mr-2" @click="devolver_equipo()">Devolver</button>
								</div>
							</div>
						</div>
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!-- Modal-->
    <div class="modal fade" id="modal-buscar-tecnico" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-buscar-tecnico-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-buscar-tecnico-label">Buscar colaborador</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div>      
						<div class="form-group row">
							<label class="col-3 col-form-label">Buscar</label>
							<div class="col-9">
								<div class="input-group">
									<select name="colaborador" id="select_colaborador" data-show-subtext="false" v-model="colaborador_selected" data-live-search="true" class="selectpicker form-control select2">										
									</select>
								</div>
							</div>
						</div>                                        
                        <!-- <div class="form-group row">
                            <label class="col-3 col-form-label">Buscar</label>
                            <div class="col-9">
								<div class="input-group">											
									<input v-model="termino_tecnico" type="text" class="form-control" placeholder="Buscar por nombre o email" v-on:keyup.enter="buscar_tecnico()">
								</div>    
                            </div>
                        </div>   -->
						<!-- <div v-show="band_tec" class="table-responsive-lg">
							<table class="table">
								<thead>
									<tr>
										<th scope="col">Nombre</th>
										<th scope="col">Email</th>
										<th scope="col">Teléfono</th>												
									</tr>
								</thead>
								<tbody>
									<template v-for="tecnico in tecnicos_encontrados">
										<tr>											
											<td role="button" @click="seleccionar_tecnico(tecnico)">{{tecnico.NOMBRE}}</td>
											<td>{{tecnico.EMAIL}}</td>
											<td>{{tecnico.TELEFONO}}</td>																								
										</tr>
									</template>																						
								</tbody>
							</table>
						</div>                       -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary font-weight-bold" @click="seleccionar_tecnico(colaborador_selected)">Aceptar</button>					                                           
                </div>
            </div>
        </div>
    </div>	
	<!-- Modal-->
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-reportes-diarios-label">
						Entrega de EPPs/EPCs
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center" style="background-color: none;">
					<div id="reporte" v-html="reporte" ></div>
				</div>
				<div class="modal-footer">
					<button type="button" v-on:Click="recargar_pagina();" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
					<button v-on:click="print_comprobante" type="button" class="btn btn-primary">
						Imprimir
					</button>
				</div>
			</div>
			
		</div>
	</div>
	<!-- Modal-->
    <div class="modal fade" id="modal-comentario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-comentario-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-comentario-label">Comentarios sobre la devolución</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div>                                               
                        <div class="form-group row" v-for="(devolucion, index) in devoluciones">
                            <label class="col-3 col-form-label">{{devolucion.NOMBRE}}</label>
                            <div class="col-9">
								<div class="input-group">											
									<textarea v-model="devoluciones[index].COMENTARIO" class="form-control p-0" rows="3" placeholder="Escribe un comentario sobre la devolución (opcional)"></textarea>
								</div>    
                            </div>
                        </div>  
						<div class="form-group row">
                            <label class="col-6 col-form-label">Comentarios Generales</label>
                            <div class="col-12">
								<div class="input-group">											
									<textarea v-model="comentario" class="form-control p-0" rows="3" placeholder="Escribe un comentario sobre la devolución (opcional)"></textarea>
								</div>    
                            </div>
                        </div>  						                     
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>    
					<button v-on:click="completar_devolucion" type="button" class="btn btn-primary">
						Devolver
					</button>                                       
                </div>
            </div>
        </div>
    </div>
</div> 

<?= $_REQUEST['id'] ? '
	<script>var id = '.$_REQUEST['id'].'</script>' : '
	<script>var id = null; </script>'
?>
<?= $_REQUEST['id_equipo'] ? '
	<script>var id_equipo = '.$_REQUEST['id_equipo'].'</script>' : '
	<script>var id_equipo = null; </script>'
?>