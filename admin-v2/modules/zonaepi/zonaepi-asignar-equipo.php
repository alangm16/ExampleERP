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
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.js"></script>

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
					Asignación de EPPs/EPCs
				</h6>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button  type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" @click="guardar()" data-toggle="tooltip" data-placement="top" data-original-title="Guardar datos"> 
					Guardar datos	
				</button>
			</div>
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
						Asocia un colaborador con un equipo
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
							<div class="form-group row">
								<div class="col-lg-6">
										<label>Buscar EPP/EPC</label>
										<div class="input-group">
											<div class="input-group-prepend">
												<button class="btn btn-primary" type="button" @click="show_modal_buscar_eppepc()">Buscar</button>
											</div>
											<input type="text" class="form-control" placeholder="Selecciona EPP/EPC" disabled>
										</div>
								</div>
								
							</div>
							<div class="example-preview">
								<div class="table-responsive-lg">
									<h3>Asignaciones del Colaborador</h3>
									<table class="table">																			
										<thead>											
											<tr>
												<th scope="col">ID</th>
												<th scope="col">Nombre</th>
												<th scope="col">Marca</th>
												<th scope="col">Modelo</th>
												<th scope="col">Número de serie</th>
												<th scope="col">Fecha de fabricación</th>
												<th scope="col">Fecha de compra</th>
												<th scope="col">Caducidad</th>
												<th scope="col">Próxima inspección</th>
											</tr>
										</thead>
										<tbody v-if="asignaciones_encontrados.length == 0">
											<th scope="col" colspan="9">No se tienen asignaciones</th>
										</tbody>
										<tbody v-else>
											<template v-for="eppepec in asignaciones_encontrados">
												<tr>
													<th scope="row">{{eppepec.ID}}</th>
													<td>{{eppepec.NOMBRE}}</td>
													<td>{{eppepec.MARCA}}</td>
													<td>{{eppepec.MODELO}}</td>
													<td>{{eppepec.NUMERO_SERIE}}</td>
													<td>{{eppepec.FECHA_FABRICACION}}</td>
													<td>{{eppepec.FECHA_COMPRA}}</td>
													<td>{{eppepec.FECHA_CADUCIDAD}}</td>
													<td>{{eppepec.PROXIMA_INSPECCION}}</td>												
												</tr>
											</template>																						
										</tbody>
									</table>
								</div>
							</div>
							<div class="example-preview mb-5">
							<h3>EPP/EPC Encontrados</h3>
								<div class="table-responsive-lg">								
									<table class="table">											
										<thead>											
											<tr>
												<th scope="col">ID</th>
												<th scope="col">Nombre</th>
												<th scope="col">Marca</th>
												<th scope="col">Modelo</th>
												<th scope="col">Número de serie</th>
												<th scope="col">Fecha de fabricación</th>
												<th scope="col">Fecha de compra</th>
												<th scope="col">Caducidad</th>
												<th scope="col">Próxima inspección</th>
											</tr>
										</thead>
										<tbody v-if="eppepc_selected.length == 0">
											<th scope="col" colspan="9">Ningún EPP/EPC seleccionado</th>
										</tbody>
										<tbody v-else>
											<template v-for="eppepec in eppepc_selected">
												<tr>
													<th scope="row">{{eppepec.ID}}</th>
													<td>{{eppepec.NOMBRE}}</td>
													<td>{{eppepec.MARCA}}</td>
													<td>{{eppepec.MODELO}}</td>
													<td>{{eppepec.NUMERO_SERIE}}</td>
													<td>{{eppepec.FECHA_FABRICACION}}</td>
													<td>{{eppepec.FECHA_COMPRA}}</td>
													<td>{{eppepec.FECHA_CADUCIDAD}}</td>
													<td>{{eppepec.PROXIMA_INSPECCION}}</td>												
												</tr>
											</template>																						
										</tbody>
									</table>
								</div>
							</div>
							<div  v-if="eppepc_selected.length != 0" class="col-lg-12 mb-5 text-right">									
								<button type="button" class="btn btn-danger mr-2" @click="vaciar_encontrados()">Vaciar Encontrados</button>
							</div>

							<div class="form-group row">
								<div class="col-lg-12">
										<label>Nombre del proyecto</label>
										<div class="input-group">											
											<input v-model="nombre_proyecto" type="text" class="form-control" placeholder="Ingresa el nombre del proyecto">
										</div>
								</div>
								
							</div>

							<div class="form-group row" v-if="eppepc_asig == 2">
								<div class="col-lg-6">
										<label>Fecha inicio</label>
										<div class="input-group date">
										<input id="datepicker" name="fecha" type="text" class="form-control" readonly placeholder="Seleccione una fecha"/>
										<div class="input-group-append">
											<span class="input-group-text">
											<i class="la la-calendar-check-o"></i>
											</span>
										</div>
                                	</div>
								</div>
								<div class="col-lg-6">
										<label>Fecha fin</label>
										<div class="input-group date">
										<input id="datepicker2" name="fecha2" type="text" class="form-control" readonly placeholder="Seleccione una fecha"/>
										<div class="input-group-append">
											<span class="input-group-text">
											<i class="la la-calendar-check-o"></i>
											</span>
										</div>
                                	</div>
								</div>
							</div>

							
						</div>
						<div class="card-footer">
							<div class="row">
								<div class="col-lg-9"></div>
								<div class="col-lg-3">
									<button type="button" class="btn btn-secondary" @click="cancelar()">Cancel</button>
									<button type="button" class="btn btn-primary mr-2" @click="guardar()">Guardar datos</button>
								</div>
							</div>
						</div>
					</form>
				</div>
				<!--begin::Card body-->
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
    <div class="modal fade bd-example-modal-xl" id="modal-buscar-eppepc" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-buscar-eppepc-label" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-buscar-eppepc-label">Buscar EPP/EPC</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div>                                               
						<div class="card card-custom">
							<div class="card-body pt-md-8 px-md-15">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-colaboradores">
									<thead>
										<tr>
											<th></th>
											<th>Nombre</th>
											<th>EPP/EPC</th>
											<th>Marca</th>
											<th>Modelo</th>
											<th>Número de Serie</th>
										</tr>
									</thead>
								</table>
								<!--end: Datatable-->
							</div>
						</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>                                           
                </div>
            </div>
        </div>
    </div>
	<!-- Modal-->
	<div class="modal fade" id="modal-imprimir" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Entrega de EPPs/EPCs</h5>
					<button type="button" class="close" data-dismiss="modal">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center">
					<iframe id="pdfFrame" style="width: 100%; height: 600px;" frameborder="0"></iframe>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary" onclick="print_comprobante()">Imprimir</button>
				</div>
			</div>
		</div>
	</div>
</div> 

<?= $_REQUEST['id'] ? '
	<script>var id = '.$_REQUEST['id'].'</script>' : '
	<script>var id = null; </script>'
?>
<?= $_REQUEST['equipo'] ? '
	<script>var equipo = '.$_REQUEST['equipo'].'</script>' : '
	<script>var equipo = null; </script>'
?>