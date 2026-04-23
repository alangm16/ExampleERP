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
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Servicio a realizar</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="!vistaNuevoProyecto" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item"> 
								<a href="#" @click="guardar_servicio(4)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="validar_servicio(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="validar_servicio(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="validar_servicio(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
								</a>
							</li>
						</ul>
					</div>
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
									<a href="./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="far fa-id-card"></i>
										</span>
										<span class="navi-text font-size-lg">Datos Generales</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="#" class="navi-link py-4 active"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="navi-text font-size-lg">Servicio a realizar</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="./?view=vindgroup-proyecto-tecnicos&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fab fa-phabricator"></i>
										</span>
										<span class="navi-text font-size-lg">Técnicos</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="./?view=vindgroup-actividades&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="navi-text font-size-lg">Aerogeneradores</span>
									</a>
								</div>
								
								<div class="navi-item mb-2">
									<a href="./?view=vindgroup-proyecto-materiales&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-shapes"></i>
										</span>
										<span class="navi-text font-size-lg">Materiales</span>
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
								<h3 class="card-label font-weight-bolder text-dark">Servicio a realizar</h3>
							</div>
						</div>
					 </div>
					 <div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
					<!--begin::Entry-->
						<div class="d-flex flex-column-fluid">
						<!--begin::Container-->
							<div class="container" v-cloak> 
								<div class="card-body pt-md-10 px-md-15">
									<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="proyecto_servicio" role="tabpanel">
								<!--begin::Row-->
								<div class="row">						
									<div class="col-xl-12 my-2">
										<!--begin::Group-->
										<div class="form-group row">
											<h2 class="text-dark font-weight-bold col-3">Servicio a realizar:</h2>
											<div class="col-xl-9">
												<select id="select_serv" v-on:blur="" class="form-control custom-select" >
													<option v-for="servicio in servicios" v-bind:value="servicio.ID" v-bind:acrom="servicio.ACRONIMO">{{servicio.NOMBRE}}</option>
												</select>												
											</div>
										</div>
										<!--end::Group-->										
									</div>
								</div>
								<!--end::Row-->	
								<div class="accordion accordion-solid accordion-toggle-plus" id="accordionExample3">
								    <div class="card">
								        <div class="card-header" id="headingOne3">
								            <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseOne3">
								                ACTIVIDADES
								            </div>
								        </div>
								        <div id="collapseOne3" class="collapse" data-parent="#accordionExample3">
								            <div class="card-body">
								               <!--begin::Entry-->
											<div v-if="!vistaNoActividades" class="d-flex flex-column-fluid">
												<!--begin::Container-->
												<div class="container">
													<div class="card card-custom">
														<div class="card-body p-0">
															<!--begin: Wizard-->
															<div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
																<!--begin: Wizard Nav-->
																<div>
																	<!--begin::Wizard Step 1 Nav-->
																	<div class="checkbox-list" v-for="p in actividades">		
																		<label class="checkbox checkbox-lg" style="margin-bottom:15px;">
																		<input  v-model="p.ACTIVO" type="checkbox" checked="checked" name="CheckboxesActividad"/>
																		<span></span>
																		{{p.ORDEN}}.- {{p.ACTIVIDAD}}
																		</label>	
																	</div>
																	<!--end::Wizard Step 1 Nav-->
																</div>
																<!--end: Wizard Nav-->									
															</div>
															<!--end: Wizard-->
														</div>
													</div>
												</div>
												<!--end::Container-->
											</div>
											<div v-else style="text-align: center;padding-top: 70px;height: 200px;font-size: 20px;">
												No hay datos disponibles
											</div>
											<!--end::Entry-->
								            </div>
								        </div>
								    </div>
								    <div class="card">
								        <div class="card-header" id="headingTwo3">
								            <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseTwo3">
								                CHECKLIST
								            </div>
								        </div>
								        <div id="collapseTwo3" class="collapse" data-parent="#accordionExample3">
								            <div class="card-body">
								                <!--begin::Entry-->
												<div v-if="!vistaNoPreguntas" class="d-flex flex-column-fluid">
													<!--begin::Container-->
													<div class="container">
														<div class="card card-custom">
															<div class="card-body">
																<!--begin: Wizard-->
																<div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
																	<!--begin: Wizard Nav-->
																	<div >
																		<!--begin::Wizard Step 1 Nav-->
																	<div class="checkbox-list" v-for="p in preguntas">		
																		<label class="checkbox checkbox-lg" style="margin-bottom:15px;">
																		<input v-model="p.ACTIVO" type="checkbox" checked="checked" name="Checkboxes3_1"/>
																		<span></span>
																		{{p.ORDEN}}.- {{p.PREGUNTA}}
																		</label>	
																	</div>
																	<!--end::Wizard Step 1 Nav-->
																	</div>
																	<!--end: Wizard Nav-->
																</div>
																<!--end: Wizard-->
															</div>
														</div>
													</div>
													<!--end::Container-->
												</div>
												<div v-else style="text-align: center;padding-top: 70px;height: 200px;font-size: 20px;">
													No hay datos disponibles
												</div>
												<!--end::Entry-->
								            </div>
								        </div>
								    </div>
								</div>


							</div>
							<!--end::Tab-->
						</div>
					</form>
								
								</div>	
								<!--end::Card-->
							</div>
							<!--end::Container-->
						</div>
						<!--end::Entry-->
					</div>
					<!--end::Card-->
				</div>
 				</div>
			</div>
		</div>
	</div>
<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>; 
