<?= $_REQUEST['id_instancia'] ? '<script>var id_instancia = ' . $_REQUEST['id_instancia'] . '</script>' : '<script>var id_instancia = null </script>' ?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevoProyecto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo proyecto
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar proyecto
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoProyecto" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<!-- <div class="dropdown dropdown-inline ml-2">
					<span>
						<button type="button" class="btn btn-success font-weight-bold btn-sm agregar-actividad" data-toggle="tooltip" data-placement="top" data-original-title="Agregar actividad"> 
							<i class="far fa-plus-square"></i>
						</button>
					</span>
				</div> -->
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
									<span class="font-weight-bold mr-2">WTGS trabajados:</span>
									<span class="text-muted">{{count_wtgs_trabajados}}</span>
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
									<a href="#" class="navi-link py-4 active"  data-toggle="tooltip" data-placement="right">
									<span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Electric\Fan.svg-->
										<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									    	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
									        	<polygon points="0 0 24 0 24 24 0 24"/>
									        	<path d="M23.3743557,18.8971143 C22.131715,21.0494311 18.4102262,21.2272253 15.0621778,19.2942286 C11.7141295,17.361232 10.0073593,14.0494311 11.25,11.8971143 C12.4926407,9.74479751 16.2141295,9.56700338 19.5621778,11.5 C22.9102262,13.4329966 24.6169963,16.7447975 23.3743557,18.8971143 Z" fill="#000000" opacity="0.3"/>
									        	<ellipse fill="#000000" opacity="0.3" transform="translate(12.500000, 9.000000) rotate(-180.000000) translate(-12.500000, -9.000000) " cx="12.5" cy="9" rx="4.5" ry="7"/>
									        	<path d="M1.25,18.8971143 C0.00735931295,16.7447975 1.71412946,13.4329966 5.06217783,11.5 C8.41022619,9.56700338 12.131715,9.74479751 13.3743557,11.8971143 C14.6169963,14.0494311 12.9102262,17.361232 9.56217783,19.2942286 C6.21412946,21.2272253 2.49264069,21.0494311 1.25,18.8971143 Z" fill="#000000" opacity="0.3"/>
									    	</g>
										</svg>
										<span class="navi-text font-size-lg">Aerogeneradores</span>
									</a>
								</div>
								<div class="navi-item mb-2">
								<a href="?view=vindgroup-proyecto-reporte-diario&menu=vindgroup-proyectos&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
										 <i class="fas fa-calendar-day"></i>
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
				<div class="card card-custom" style=" height: 100%;">
 					<div class="card-header py-3">
  						<div>
							<div class="card-title align-items-start flex-column">
								<h3 class="card-label font-weight-bolder text-dark">Aerogeneradores</h3>
							</div>
							<div>
  						</div>
						</div>
  						<div class="card-toolbar">
  						</div>
					 </div>
					 <div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
					<!--begin::Entry-->
						<div class="d-flex flex-column-fluid">
						<!--begin::Container-->
							<div class="container" v-cloak> 
								<div class="card-body pt-md-10 px-md-15">
								<h6 class="text-dark font-weight-bold mb-10">
									<div v-if="informacion">
									Se han trabajado {{count_wtgs_trabajados}} aerogeneradores de {{count_wtgs_totales}}</div>
								</h6>
								<!--begin: Datatable-->
									<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-aerogeneradores" width="100%">
										<thead>
											<tr>
												<th>Aerogenerador</th>
												<th>Fabricante</th>
												<th>Contratista</th>
												<th>ACTIVIDADES</th>
												<th>Checklist</th>
												<th>Estado</th>
												<th></th>
											</tr>
										</thead>
									</table>
								</div>	
							</div>
						</div>
						<!--end::Entry-->
					</div>
					<!--end::Card-->
				</div>
 				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-nuevo-actividad" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-actividad-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-actividad-label">Agregar actividad</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Actividad</label>
						<div class="col-9">
							<div class="input-group">
								<input id="txtActividad" v-model="actividad_a_agregar.ACTIVIDAD" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row" id="form-tecnico">
						<label class="col-3 col-form-label">Técnico</label>
						<div class="col-9">
							<select class="form-control custom-select" id="select_tecnicos" v-model="op_tecnico" style="width:90%">
								<option v-for="tecnico in tecnicos" :value="tecnico.ID">{{ tecnico.NOMBRE + " - " + tecnico.ESPECIALIDAD}}</option>
							</select>
						</div>
					</div>
					<div class="form-group row" id="form-wtg">
						<label class="col-3 col-form-label">WTG</label>
						<div class="col-9">
							<select class="form-control custom-select" id="select_wtg" v-model="op_wtg" style="width:90%">
								<option v-for="wtg in wtgs" :value="wtg.ID">{{ wtg.NOMBRE }}</option>
							</select>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha</label>
						<div class="col-9">
							<div class="input-group date">
								<input type="text" class="form-control" id="txtFecha" readonly placeholder="Fecha de actividad" v-model="actividad_a_agregar.FECHA">
								<div class="input-group-append">
									<span class="input-group-text">
										<i class="la la-calendar-check-o"></i>
									</span>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Hora Inicio</label>
						<div class="col-9">
							<div class="input-group">
								<input placeholder="hh:mm" id="txtHoraInicio" class="form-control" type="time" value="00:00:00" v-model="actividad_a_agregar.HORA_INICIO">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Hora Fin</label>
						<div class="col-9">
							<div class="input-group">
								<input placeholder="hh:mm" id="txtHoraFin" class="form-control" type="time" value="00:00:00" v-model="actividad_a_agregar.HORA_FIN">
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
						Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="agregar_actividad()">
						Agregar
					</button>
				</div>
			</div>
		</div>
	</div>
<!-- 	<div class="modal fade" id="modal-editar-wtg" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-wtg-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-editar-wtg-label">Editar wtg</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre</label>
							<div class="col-9">
								<div class="input-group">
									<input  v-model="NOMBRE" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Num. Serie</label>
							<div class="col-9">
								<div class="input-group">
									<input  v-model="NUMERO_SERIE" class="form-control" type="text">
								</div>		
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="editar_wtg()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div> -->
</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . ';</script>' : '<script>var id = null; </script>' ?>
