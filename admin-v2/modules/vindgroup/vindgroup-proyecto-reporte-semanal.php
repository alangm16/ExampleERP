<style>
	@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
	}

	.reporte-semanal {
		align-items: center;
		display: flex;
		flex-direction: column;
		writing-mode: rl;
	}

	.reporte-semanal table,
	.reporte-semanal th,
	.reporte-semanal td {
		border: 1px solid black;
		border-collapse: collapse;
		text-align: center;
		font-family: 'Arial_Narrow';
	}

	.title {
		font-size: 11px;
	}

	.reporte table,
	.reporte th,
	.reporte td {
		border: 1px solid black;
		border-collapse: collapse;
		text-align: center;
	}

	.espacio {
		height: 26px;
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
		width: 95%;
		background-color: none;
		/*font-family: 'Arial_Narrow';*/
		font-size: 12px;
	}

	.restrictions {
		font-size: 9px;
	}

	.background {
		background-color: #b6b5b5;
	}

	.fecha {
		font-size: 7px;
		width: 40px;

	}

	.datepicker table tr.week:hover {
		background: #eee;
	}

	.datepicker table tr.week-active,
	.datepicker table tr.week-active td,
	.datepicker table tr.week-active td:hover,
	.datepicker table tr.week-active.week td,
	.datepicker table tr.week-active.week td:hover,
	.datepicker table tr.week-active.week,
	.datepicker table tr.week-active:hover {
		background-color: #3699ff;
		border-color: #3699ff;
		border-color: #3699ff;
		color: #fff;
		text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.25);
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
				<div class="dropdown dropdown-inline ml-2">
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
			<div class="d-flex flex-row" style=" height: 100%;">
				<!--begin::Aside-->
				<div class="flex-row-auto offcanvas-mobile w-300px w-xxl-350px" id="kt_profile_aside">
					<!--begin::Profile Card-->
					<div class="card card-custom" style=" height: 100%;">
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
									<div class="mt-2"></div>
								</div>
							</div>
							<!--end::User-->
							<!--begin::Contact-->
							<div class="py-9">
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Servicio:</span>
									<span class="text-muted">{{proyecto.SERVICIO}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Inicio:</span>
									<span class="text-muted">{{proyecto.FECHA_INICIO}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Fin:</span>
									<span class="text-muted">{{fecha}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Número semana:</span>
									<span class="text-muted">{{weekNumber}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Categoría:</span>
									<span class="text-muted">{{proyecto.CATEGORIA}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Estado:</span>
									<span class="text-muted">{{proyecto.STATUS}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Parque eólico:</span>
									<span class="text-muted">{{proyecto.PARQUE}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Cliente:</span>
									<span class="text-muted">{{proyecto.CLIENTE}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">WTGS:</span>
									<span class="text-muted">{{proyecto.WTGS}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">WTGS trabajados:</span>
									<span class="text-muted">{{num_wtgs}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Supervisor:</span>
									<span class="text-muted">{{proyecto.SUPERVISOR_NOMBRE}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Líder de equipo Vind:</span>
									<span class="text-muted">{{t_lider.NOMBRE}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Encargado:</span>
									<span class="text-muted">{{proyecto.ENCARGADO_NOMBRE}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Puesto:</span>
									<span class="text-muted">{{proyecto.ENCARGADO_PUESTO}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Teléfono:</span>
									<span class="text-muted">{{proyecto.ENCARGADO_TELEFONO}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Correo:</span>
									<span class="text-muted">{{proyecto.ENCARGADO_CORREO}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Etapa del proyecto:</span>
									<span class="text-muted">{{proyecto.ETAPA}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Equipo:</span>
									<span class="text-muted">{{nombre_tecnicos}}</span>
								</div>
							</div>
							<!--end::Contact-->
							<!--begin::Nav-->
							<div class="navi navi-bold navi-hover navi-active navi-link-rounded">
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id=<?php echo ($_REQUEST["id"]) ?>" class="navi-link py-4" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<i class="far fa-id-card"></i>
										</span>
										<span class="navi-text font-size-lg">Datos Generales</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-wizard&menu=vindgroup-wizard&id=<?php echo ($_REQUEST["id"]) ?>" class="navi-link py-4" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="navi-text font-size-lg">Servicio a realizar</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-tecnicos&menu=vindgroup-proyectos&id=<?php echo ($_REQUEST["id"]) ?>" class="navi-link py-4" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<i class="fab fa-phabricator"></i>
										</span>
										<span class="navi-text font-size-lg">Técnicos</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-actividades&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<polygon points="0 0 24 0 24 24 0 24" />
													<path d="M23.3743557,18.8971143 C22.131715,21.0494311 18.4102262,21.2272253 15.0621778,19.2942286 C11.7141295,17.361232 10.0073593,14.0494311 11.25,11.8971143 C12.4926407,9.74479751 16.2141295,9.56700338 19.5621778,11.5 C22.9102262,13.4329966 24.6169963,16.7447975 23.3743557,18.8971143 Z" fill="#000000" opacity="0.3" />
													<ellipse fill="#000000" opacity="0.3" transform="translate(12.500000, 9.000000) rotate(-180.000000) translate(-12.500000, -9.000000) " cx="12.5" cy="9" rx="4.5" ry="7" />
													<path d="M1.25,18.8971143 C0.00735931295,16.7447975 1.71412946,13.4329966 5.06217783,11.5 C8.41022619,9.56700338 12.131715,9.74479751 13.3743557,11.8971143 C14.6169963,14.0494311 12.9102262,17.361232 9.56217783,19.2942286 C6.21412946,21.2272253 2.49264069,21.0494311 1.25,18.8971143 Z" fill="#000000" opacity="0.3" />
												</g>
											</svg>
										</span>
										<span class="navi-text font-size-lg">Aerogeneradores</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-reporte-diario&menu=vindgroup-proyectos&id=<?php echo ($_REQUEST["id"]) ?>" class="navi-link py-4" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<i class="fas fa-calendar-day"></i>
										</span>
										<span class="navi-text font-size-lg">Reporte diario</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="#" class="navi-link py-4 active" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<i class="fas fa-calendar-week"></i>
										</span>
										<span class="navi-text font-size-lg">Reporte semanal</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-actividad&menu=vindgroup-proyectos&id=<?php echo ($_REQUEST["id"]) ?>" class="navi-link py-4" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="navi-text font-size-lg">Actividad</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-materiales&menu=vindgroup-proyectos&id=<?php echo ($_REQUEST["id"]) ?>" class="navi-link py-4" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<i class="fas fa-shapes"></i>
										</span>
										<span class="navi-text font-size-lg">Materiales</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-dashboard&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4 " data-toggle="tooltip" data-placement="right">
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
					<div class="card card-custom" style=" height: 100%;" y>
						<!--begin::Header-->
						<div class="card-header py-3">
							<div>
								<div class="card-title align-items-start" v-if="bandFirma == false">
									<span class="card-label font-weight-bolder text-dark">Reporte semanal
									</span>
								</div>
								<div class="card-title align-items-start" v-if="bandFirma == false">
									<span class="label label-lg label-light-danger label-inline" data-placement="top">
										Pendiente por Firmar
									</span>
								</div>
								<div class="card-title align-items-start" v-if="bandFirma == true">
									<span class="card-label font-weight-bolder text-dark">Reporte semanal
									</span>
								</div>
								<div class="card-title align-items-start" v-if="bandFirma == true">
									<span class="label label-lg label-light-success label-inline" data-placement="top">
										Reporte Firmado
									</span>
								</div>
								<div>
									<span class="font-weight-bold mr-2">
										DEL: {{fecha_menos_semana}} AL: {{ fecha }}
									</span>
								</div>
							</div>
							<div class="card-toolbar">
								<div class="">
									<div class="input-group date">
										<input id="datepicker" name="fecha" type="text" class="form-control" readonly placeholder="Seleccione fecha" style="width: 200px;" />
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
								<!--<a class="btn btn-light-primary font-weight-bold" v-on:click="resta_semana()">
								<i class="fas fa-angle-left"></i>
								</a>
								<a class="btn btn-light-primary font-weight-bold" v-on:click="suma_semana()">
								<i class="fas fa-angle-right"></i>
								</a>-->
							</div>
						</div>
						<!--end::Header-->
						<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
							<!--begin::Entry-->
							<div class="d-flex flex-column-fluid">
								<!--begin::Container-->
								<div class="container" v-cloak>
									<div class="card" v-if="existActividades">
										<h5 class="card-title">Total de horas: {{ttotalhoras}}</h5>
										<!--Lunes-->
										<div class="accordion accordion-toggle-arrow" id="accordionExample1">
											<div class="card">
												<div class="card-header">
													<div class="card-title" data-toggle="collapse" data-target="#collapseOne1">
														{{dias[0]}}
													</div>
												</div>
												<div id="collapseOne1" class="collapse show" data-parent="#accordionExample1">
													<div class="card-body">
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">WTG:</span>
															<span class="text-muted">{{wtg_lunes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL TRABAJADAS(# técnicos x horas trabajadas):</span>
															<span class="text-muted">{{horast_lunes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [1](# técnicos x horas stand by 1):</span>
															<span class="text-muted">{{horasts1_lunes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [2](# técnicos x horas stand by 2):</span>
															<span class="text-muted">{{horasts2_lunes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL DE HORAS:</span>
															<span class="text-muted">{{horasttotales_lunes}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<!--Martes-->
										<div class="accordion accordion-toggle-arrow" id="accordionExample2">
											<div class="card">
												<div class="card-header">
													<div class="card-title" data-toggle="collapse" data-target="#collapseOne2">
														{{dias[1]}}
													</div>
												</div>
												<div id="collapseOne2" class="collapse show" data-parent="#accordionExample2">
													<div class="card-body">
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">WTG:</span>
															<span class="text-muted">{{wtg_martes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL TRABAJADAS(# técnicos x horas trabajadas):</span>
															<span class="text-muted">{{horast_martes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [1](# técnicos x horas stand by 1):</span>
															<span class="text-muted">{{horasts1_martes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [2](# técnicos x horas stand by 2):</span>
															<span class="text-muted">{{horasts2_martes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL DE HORAS:</span>
															<span class="text-muted">{{horasttotales_martes}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<!--Miercoles-->
										<div class="accordion accordion-toggle-arrow" id="accordionExample3">
											<div class="card">
												<div class="card-header">
													<div class="card-title" data-toggle="collapse" data-target="#collapseOne3">
														{{dias[2]}}
													</div>
												</div>
												<div id="collapseOne3" class="collapse show" data-parent="#accordionExample3">
													<div class="card-body">
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">WTG:</span>
															<span class="text-muted">{{wtg_miercoles}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL TRABAJADAS(# técnicos x horas trabajadas):</span>
															<span class="text-muted">{{horast_miercoles}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [1](# técnicos x horas stand by 1):</span>
															<span class="text-muted">{{horasts1_miercoles}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [2](# técnicos x horas stand by 2):</span>
															<span class="text-muted">{{horasts2_miercoles}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL DE HORAS:</span>
															<span class="text-muted">{{horasttotales_miercoles}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<!--Jueves-->
										<div class="accordion accordion-toggle-arrow" id="accordionExample4">
											<div class="card">
												<div class="card-header">
													<div class="card-title" data-toggle="collapse" data-target="#collapseOne4">
														{{dias[3]}}
													</div>
												</div>
												<div id="collapseOne4" class="collapse show" data-parent="#accordionExample4">
													<div class="card-body">
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">WTG:</span>
															<span class="text-muted">{{wtg_jueves}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL TRABAJADAS(# técnicos x horas trabajadas):</span>
															<span class="text-muted">{{horast_jueves}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [1](# técnicos x horas stand by 1):</span>
															<span class="text-muted">{{horasts1_jueves}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [2](# técnicos x horas stand by 2):</span>
															<span class="text-muted">{{horasts2_jueves}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL DE HORAS:</span>
															<span class="text-muted">{{horasttotales_jueves}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<!--Viernes-->
										<div class="accordion accordion-toggle-arrow" id="accordionExample5">
											<div class="card">
												<div class="card-header">
													<div class="card-title" data-toggle="collapse" data-target="#collapseOne5">
														{{dias[4]}}
													</div>
												</div>
												<div id="collapseOne5" class="collapse show" data-parent="#accordionExample5">
													<div class="card-body">
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">WTG:</span>
															<span class="text-muted">{{wtg_viernes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL TRABAJADAS(# técnicos x horas trabajadas):</span>
															<span class="text-muted">{{horast_viernes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [1](# técnicos x horas stand by 1):</span>
															<span class="text-muted">{{horasts1_viernes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [2](# técnicos x horas stand by 2):</span>
															<span class="text-muted">{{horasts2_viernes}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL DE HORAS:</span>
															<span class="text-muted">{{horasttotales_viernes}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<!--Sabado-->
										<div class="accordion accordion-toggle-arrow" id="accordionExample6">
											<div class="card">
												<div class="card-header">
													<div class="card-title" data-toggle="collapse" data-target="#collapseOne6">
														{{dias[5]}}
													</div>
												</div>
												<div id="collapseOne6" class="collapse show" data-parent="#accordionExample6">
													<div class="card-body">
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">WTG:</span>
															<span class="text-muted">{{wtg_sabado}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL TRABAJADAS(# técnicos x horas trabajadas):</span>
															<span class="text-muted">{{horast_sabado}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [1](# técnicos x horas stand by 1):</span>
															<span class="text-muted">{{horasts1_sabado}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [2](# técnicos x horas stand by 2):</span>
															<span class="text-muted">{{horasts2_sabado}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL DE HORAS:</span>
															<span class="text-muted">{{horasttotales_sabado}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<!--Domingo-->
										<div class="accordion accordion-toggle-arrow" id="accordionExample7">
											<div class="card">
												<div class="card-header">
													<div class="card-title" data-toggle="collapse" data-target="#collapseOne7">
														{{dias[6]}}
													</div>
												</div>
												<div id="collapseOne7" class="collapse show" data-parent="#accordionExample7">
													<div class="card-body">
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">WTG:</span>
															<span class="text-muted">{{wtg_domingo}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL TRABAJADAS(# técnicos x horas trabajadas):</span>
															<span class="text-muted">{{horast_domingo}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [1](# técnicos x horas stand by 1):</span>
															<span class="text-muted">{{horasts1_domingo}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL STAND BY [2](# técnicos x horas stand by 2):</span>
															<span class="text-muted">{{horasts2_domingo}}</span>
														</div>
														<div class="d-flex align-items-center mb-2">
															<span class="font-weight-bold mr-2">TOTAL DE HORAS:</span>
															<span class="text-muted">{{horasttotales_domingo}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="" v-else>
										<h5 class="card-title">No hay actividades en esta semana</h5>
									</div>
								</div>
								<!--end::Container-->
							</div>
							<!--end::Entry-->
						</div>
						<!--end::Card-->
					</div>
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile Personal Information-->
		</div>
		<!--end::Container-->
	</div>
	<div class="modal fade bd-example-modal-xl" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl">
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
					<div id="reporte" v-html="reporte"></div>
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

</div>
<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>;
<?= $_REQUEST['proyecto'] ? '<script>var id_proy = ' . $_REQUEST['proyecto'] . '</script>' : '<script>var id_proy = null </script>' ?>;