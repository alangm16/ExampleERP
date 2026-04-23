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
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div id="clevercloud-loading">
		<img src="assets/images/clevercloud-loader.gif">
	</div>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<span class="text-dark font-weight-bold mt-2 mb-2 mr-5" id="kt_subheader_total">{{proyecto.NOMBRE}}&nbsp;&nbsp;&nbsp;&nbsp;</span>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Reportes</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2" v-show="reporteFirmado">
					<button @click="modalActividad('agregar')" type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top">
						Agregar actividad
					</button>
					<button @click="modalActividad('agregar','standby')" type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top">
						Agregar horas Stand by
					</button>
				</div>
				<div class="dropdown dropdown-inline ml-2" v-show="reporteNoFirmado">
					<button @click="show_modal_descartar_firma" type="button" class="btn btn-danger font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top">
						Descartar Firma
					</button>
				</div>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Profile Personal Information-->
			<div class="d-flex flex-row"style=" height: 100%;">
				<!--begin::Aside-->
				<div class="flex-row-auto offcanvas-mobile w-300px w-xxl-350px" id="kt_profile_aside">
					<!--begin::Profile Card-->
					<div class="card card-custom"style=" height: 100%;">
						<!--begin::Body-->
						<div class="card-body pt-4">
							<!--begin::Toolbar-->
							<div class="d-flex justify-content-end">
								<div class="dropdown dropdown-inline">
									<div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
									</div>
								</div>
							</div>
							<!--end::Toolbar-->
							<!--begin::User-->
							<div class="d-flex align-items-center">
								<div>
									<span class="font-weight-bolder font-size-h5 text-dark-75">{{proyecto.NOMBRE}}</span>
									<div class="text-muted">Código: {{proyecto.CODIGO}}</div>
									<div class="mt-2">	
									</div>
								</div>
							</div>
							<!--end::User-->
							<!--begin::Contact-->
							<div class="py-9">
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Servicio:</span>
									<a class="text-muted text-hover-primary">{{proyecto.SERVICIO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Inicio:</span>
									<a class="text-muted text-hover-primary">{{proyecto.FECHA_INICIO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Fin:</span>
									<a class="text-muted text-hover-primary">{{proyecto.FECHA_FIN}}</a>
								</div>								
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Categoria:</span>
									<a class="text-muted text-hover-primary">{{proyecto.CATEGORIA}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Estado:</span>
									<a class="text-muted text-hover-primary">{{proyecto.STATUS}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Parque eólico:</span>
									<a class="text-muted text-hover-primary">{{proyecto.PARQUE}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Cliente:</span>
									<span class="text-muted text-hover-primary">{{proyecto.CLIENTE}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">WTGS:</span>
									<span class="text-muted text-hover-primary">{{proyecto.WTGS}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Encargado:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ENCARGADO_NOMBRE}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Puesto:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ENCARGADO_PUESTO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Teléfono:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ENCARGADO_TELEFONO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Correo:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ENCARGADO_CORREO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Etapa del proyecto:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ETAPA}}</a>
								</div>
							</div>
							<!--end::Contact-->
							<!--begin::Nav-->
							<div class="navi navi-bold navi-hover navi-active navi-link-rounded">
							<div class="navi-item mb-2">
									<a href="?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="far fa-id-card"></i>
										</span>
										<span class="navi-text font-size-lg">Datos Generales</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-wizard&menu=vindgroup-wizard&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="navi-text font-size-lg">Servicio a realizar</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-tecnicos&menu=vindgroup-proyectos&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fab fa-phabricator"></i>
										</span>
										<span class="navi-text font-size-lg">Técnicos</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-actividades&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
											<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
												<polygon points="0 0 24 0 24 24 0 24"/>
												<path d="M23.3743557,18.8971143 C22.131715,21.0494311 18.4102262,21.2272253 15.0621778,19.2942286 C11.7141295,17.361232 10.0073593,14.0494311 11.25,11.8971143 C12.4926407,9.74479751 16.2141295,9.56700338 19.5621778,11.5 C22.9102262,13.4329966 24.6169963,16.7447975 23.3743557,18.8971143 Z" fill="#000000" opacity="0.3"/>
												<ellipse fill="#000000" opacity="0.3" transform="translate(12.500000, 9.000000) rotate(-180.000000) translate(-12.500000, -9.000000) " cx="12.5" cy="9" rx="4.5" ry="7"/>
												<path d="M1.25,18.8971143 C0.00735931295,16.7447975 1.71412946,13.4329966 5.06217783,11.5 C8.41022619,9.56700338 12.131715,9.74479751 13.3743557,11.8971143 C14.6169963,14.0494311 12.9102262,17.361232 9.56217783,19.2942286 C6.21412946,21.2272253 2.49264069,21.0494311 1.25,18.8971143 Z" fill="#000000" opacity="0.3"/>
											</g>
										</svg>
										</span>
										<span class="navi-text font-size-lg">Aerogeneradores</span>
									</a>
								</div>								
								<div class="navi-item mb-2">
									<a href="#" class="navi-link py-4 active">
										<span class="navi-icon mr-2">
											<span class="svg-icon">
												<!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
												<i class="fas fa-calendar-day"></i>
												<!--end::Svg Icon-->
											</span>
										</span>
										<span class="navi-text font-size-lg">Reporte diario</span>
									</a>
								</div>							
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-reporte-semanal&menu=vindgroup-proyectos&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-calendar-week"></i>
										</span>
										<span class="navi-text font-size-lg">Reporte semanal</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-actividad&menu=vindgroup-proyectos&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="navi-text font-size-lg">Actividad</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-materiales&menu=vindgroup-proyectos&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-shapes"></i>
										</span>
										<span class="navi-text font-size-lg">Materiales</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-dashboard&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4 "  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-chart-pie"></i>
										</span>
										<span class="navi-text font-size-lg">Dashboard</span>
									</a>
								</div>
							</div>
							<!--end::Nav-->
						</div>
						<!--end::Body-->
					</div>
					<!--end::Profile Card-->
				</div>
				<!--end::Aside-->
				<!--begin::Content-->
				<div class="flex-row-fluid ml-lg-8">
				<!--begin::Card-->
				<!-- AQUI INICIA -->
				<div class="card card-custom" >
 					<div class="card-header py-3">
  						<div>
							<div class="card-title align-items-start flex-column">
								<h3 class="card-label font-weight-bolder text-dark">Reporte diario</h3>
							</div>
						</div>
  						<div class="card-toolbar">
							<div class="col-lg-8 col-md-8 col-sm-8">
							    <div class="input-group date">
							    	<input id="datepicker" name="fecha" type="text" class="form-control" readonly  placeholder="Seleccione fecha"/>
							    	<div class="input-group-append">
							    		<span class="input-group-text">
							    		<i class="la la-calendar-check-o"></i>
							    		</span>
							    	</div>
							     </div>
							</div>
                                <button class="btn btn-primary btn-primary--icon" @click="obtener_actividades_datepicker">
                                	<span>
                                    <i class="la la-search"></i>
                                     <span>Ir</span>
                                </span>
                                </button>
						  <button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon" v-on:click="modal_reporte()" aria-haspopup="true" aria-expanded="false">
							<i class="fas fa-download"></i>
						</button>  						 
  						</div>
					 </div>
					 <div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
						<div class="d-flex flex-column-fluid">
							<div class="container" v-cloak> 
								<div class="card-body pt-md-10 px-md-15">
									<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-actividades">
										<thead>
											<tr>
												<th>ACTIVIDAD</th>
												<th >HORA INICIO - HORA FIN</th>
												<th >WTG</th>
												<th>ESTADO</th>
												<th>ACCIONES</th>
											</tr>
										</thead>
									</table>
								</div>	
							</div>
						</div>
					</div>
				</div>
				<!--AQUI TERMINA-->
				<!--AQUI INICIA EL NUEVO-->
				<div class="card card-custom">
 					<div class="card-header py-3">
  						<div>
							<div class="card-title align-items-start flex-column">
								<h3 class="card-label font-weight-bolder text-dark">Técnicos del Día</h3>
							</div>
						</div>
					 </div>
					 <div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
						<div class="d-flex flex-column-fluid">
							<div class="container" v-cloak> 
								<div class="card-body pt-md-10 px-md-15">
									<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="tecnicos-día">
										<thead>
											<tr>
												<th>ID</th>
												<th>Téncicos en el proyecto</th>
												<th>Especialidad</th>
												<th>Télefono</th>
												<th></th>
											</tr>
										</thead>
									</table>
								</div>	
							</div>
						</div>
					</div>
				</div>
								<!--AQUI TERMINA EL NUEVO-->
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
					Reporte pdf
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body d-flex justify-content-center" style="background-color: none;">
				<div id="reporte" v-html="reporte" ></div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
					Cerrar
				</button>
				<button v-on:click="print_comprobante" type="button" class="btn btn-primary">
					Imprimir
				</button>
			</div>
		</div>
		
	</div>
</div>
<!-- Modal descartar firma-->
<div class="modal fade" id="modal-descartar-firma" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-descartar-firma-label" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-descartar-firma-label">Descartar Firma</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
				<button type="button" class="btn btn-primary" @click="insertarActividadNueva">
					Descartar
				</button>
			</div>
		</div>
	</div>
</div>
<!-- Modal agregar/editar actividad-->
<div class="modal fade" id="modal-agregar-editar-actividad" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-agregar-actividad-label" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-agregar-actividad-label">{{agregar_actividad ? 'Agregar' : 'Editar'}} {{es_hora_standby ? 'horas Stand by' : 'actividad'}}</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div>
					<div v-show="agregar_actividad" class="form-group row">
						<label class="col-3 col-form-label">CONCEPTO</label>
						<div v-show="!es_hora_standby" class="col-9">
							<select class="form-control custom-select" id="select_concepto" v-model="op_concepto" style="width:90%">
								<option v-for="concepto in actividadesProyectoSelect" :value="concepto.ACTIVIDAD">{{concepto.ACTIVIDAD}}</option>
							</select>	
						</div>
						<div v-show="es_hora_standby" class="col-9">
							<div class="input-group">
								<input v-model="conceptoStandN"  class="form-control" type="text">
							</div>
						</div>
					</div>
					<div v-show="!agregar_actividad" class="form-group row">
						<label class="col-3 col-form-label">CONCEPTO</label>
						<div  class="col-9">
							<div class="input-group">
								<input v-model="conceptoN"  class="form-control" type="text" :readonly="!es_hora_standby">
							</div>
						</div>
					</div>
					<div v-show="showSelectAero && !es_hora_standby" class="form-group row">
						<label class="col-3 col-form-label">AEROGENERADOR</label>
						<div class="col-9">
							<select class="form-control custom-select" id="select_aerogenerador" v-model="op_aerogenerador" style="width:90%">
								<option v-for="aero in aregeneradoresProject" :value="aero.ID">{{aero.NOMBRE}}</option>
							</select>	
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">HORA DE INICIO</label>
						<div class="col-9">
							<div class="input-group">
								<input placeholder="hh:mm:ss" id="txtHoraInicio" class="form-control" type="time" value="00:00:00" v-model="hora_inicioN">
							</div>		
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">HORA DE FIN</label>
						<div class="col-9">
							<div class="input-group">
								<input placeholder="hh:mm:ss" id="txtHoraFin" class="form-control" type="time" value="00:00:00" v-model="hora_finN">
							</div>		
						</div>
					</div>
					<div v-if="es_hora_standby" class="form-group row">
						<label class="col-3 col-form-label">MOTIVO</label>
						<div class="col-9">
							<div class="input-group">
								<select id="txtMotivo" v-model="motivoStandN"  class="form-control" type="text">
									<option value="1">1 - Clima</option> 
									<option value="2">2 - Falta de material</option>
								</select>
							</div>		
						</div>
					</div>
					<div v-else class="form-group row">
						<label class="col-3 col-form-label">COMENTARIOS</label>
						<div class="col-9">
							<div class="input-group">
								<textarea class="form-control" id="txtConcepto" v-model="comentarioN" rows="3"></textarea>
							</div>		
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
				<button v-if="agregar_actividad" @click="insertarActividad" type="button" class="btn btn-primary">
					Crear
				</button>
				<button v-else type="button" @click="editarActividad" class="btn btn-primary">
					Actualizar
				</button>
			</div>
		</div>
	</div>
</div>


</div>
<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>; 