<style>
	@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
	}

	.title {
		font-size: 11px;
	}

	.reporte {
		align-items: center;
		display: flex;
		flex-direction: column;
		background-color: none;
		margin-top: 40px;
	}

	.red {
		background-color: #ff0000;
	}

	#reporte {
		background-color: none;
	}

	.reporte table,
	.reporte th,
	.reporte td {
		border: 1px solid black;
		border-collapse: collapse;
		text-align: center;
		font-family: 'Arial_Narrow';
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
		width: 90%;
		background-color: none;
	}

	.restrictions {
		font-size: 9px;
	}

	.background {
		background-color: #b6b5b5;
	}

	.actividades {
		min-width: 250px;
		text-align: left;
	}

	.horas {
		min-width: 50px;
	}

	.wtg {
		min-width: 70px;
	}

	table {

		overflow-x: auto;
	}

	table td {
		word-wrap: break-word;
		max-width: 500px;
	}

	#datatable-actividades td {
		white-space: inherit;
	}
</style>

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
				<span class="text-dark font-weight-bold mt-2 mb-2 mr-5" id="kt_subheader_total">{{nombre}}&nbsp;&nbsp;&nbsp;&nbsp;</span>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Datos Generales</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoProyecto" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_proyecto(3)" class="navi-link">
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
								<a href="#" @click="editar_proyecto(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_proyecto(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_proyecto(3)" class="navi-link">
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
									<span class="font-weight-bolder font-size-h5 text-dark-75">{{nombre}}</span>
									<div class="text-muted">Código: {{proyect.CODIGO}}</div>
									<div class="mt-2">
									</div>
								</div>
							</div>
							<!--end::User-->
							<!--begin::Contact-->
							<div class="py-9">
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Servicio:</span>
									<a class="text-muted text-hover-primary">{{proyect.SERVICIO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Inicio:</span>
									<a class="text-muted text-hover-primary">{{proyect.FECHA_INICIO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Categoria:</span>
									<a class="text-muted text-hover-primary">{{proyect.CATEGORIA}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Estado:</span>
									<a class="text-muted text-hover-primary">{{proyect.STATUS}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Parque eólico:</span>
									<a class="text-muted text-hover-primary">{{proyect.PARQUE}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Cliente:</span>
									<span class="text-muted text-hover-primary">{{proyect.CLIENTE}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">WTGS:</span>
									<span class="text-muted text-hover-primary">{{proyect.WTGS}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Encargado:</span>
									<a class="text-muted text-hover-primary">{{proyect.ENCARGADO_NOMBRE}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Puesto:</span>
									<a class="text-muted text-hover-primary">{{proyect.ENCARGADO_PUESTO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Teléfono:</span>
									<a class="text-muted text-hover-primary">{{proyect.ENCARGADO_TELEFONO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Correo:</span>
									<a class="text-muted text-hover-primary">{{proyect.ENCARGADO_CORREO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Etapa del proyecto:</span>
									<a class="text-muted text-hover-primary">{{proyect.ETAPA}}</a>
								</div>
							</div>
							<!--end::Contact-->
							<!--begin::Nav-->
							<div class="navi navi-bold navi-hover navi-active navi-link-rounded">

								<div class="navi-item mb-2">
									<a href="#" class="navi-link py-4 active" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<i class="far fa-id-card"></i>
										</span>
										<span class="navi-text font-size-lg">Datos Generales</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="?view=vindgroup-wizard&menu=vindgroup-wizard&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
											<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="navi-text font-size-lg">Servicio a realizar</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-tecnicos&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4 " data-toggle="tooltip" data-placement="right">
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
									<a href="?view=vindgroup-proyecto-reporte-diario&menu=vindgroup-proyectos&id=<?php echo ($_REQUEST["id"]) ?>" class="navi-link py-4">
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
									<a href="?view=vindgroup-proyecto-reporte-semanal&menu=vindgroup-proyectos&id=<?php echo ($_REQUEST["id"]) ?>" class="navi-link py-4" data-toggle="tooltip" data-placement="right">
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
									<a href="?view=vindgroup-proyecto-materiales&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4 " data-toggle="tooltip" data-placement="right">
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
					<div class="card card-custom" style=" height: 100%;">
						<div class="card-header py-3">
							<div>
								<div class="card-title align-items-start flex-column">
									<h3 class="card-label font-weight-bolder text-dark">Datos Generales</h3>
								</div>
								<div>

								</div>
							</div>

						</div>
						<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
							<!--begin::Entry-->
							<div class="d-flex flex-column-fluid">
								<!--begin::Container-->
								<div class="container" v-cloak>
									<div class="card-body pt-md-10 px-md-15">
										<!--begin: Datatable-->
										<form class="form" id="kt_form">
											<div class="tab-content">
												<!--begin::Tab-->
												<div class="tab-pane show active px-7" id="proyecto_datos_generales" role="tabpanel">
													<!--begin::Row-->
													<div class="row">
														<div class="col-xl-1"></div>
														<div class="col-xl-8 my-2">
															<!--begin::Row-->
															<div class="row">
																<label class="col-3"></label>
																<div class="col-9">
																	<h6 class="text-dark font-weight-bold mb-10">Generales</h6>
																</div>

																<!--end::Group-->
																<!--begin::Group-->
															</div>
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Cliente </label>
																<div class="col-9">
																	<select id="select_cliente" class="form-control" v-model.trim="op_cliente_selected" :disabled="vistaNuevoProyecto==false">
																		<option v-for="cliente in clientes" v-bind:value="{selected: cliente.ID}">{{cliente.NOMBRE_CONTACTO}}</option>
																	</select>
																	<span class="form-text text-danger" v-show="errors_inputs.includes('CLIENTE')">Debe seleccionar un cliente</span>
																</div>
															</div>
															<!--end::Row-->
															<!--begin::Group-->
															<!-- <div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Activo</label>
											<div class="col-3">
												<span class="switch switch-primary">
													<label>
														<input v-model="activo" type="checkbox" checked="checked" name="select" />
														<span></span>
													</label>
												</span>
>>>>>>> origin/green/qa/v2.4.2.1_vindgroup
											</div>
										</div> -->
															<!--end::Group-->
															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Nombre del proyecto</label>
																<div class="col-9">
																	<input type="text" id="textNombre" v-model.trim="nombre" class="form-control">
																</div>
															</div>
															<!--end::Group-->
															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Cliente</label>
																<div class="col-9">
																	<select id="select_cliente" class="form-control" v-model.trim="op_cliente_selected" :disabled="vistaNuevoProyecto==false">
																		<option v-for="cliente in clientes" v-bind:value="{selected: cliente.ID}">{{cliente.NOMBRE_CONTACTO}}</option>
																	</select>
																	<span class="form-text text-danger" v-show="errors_inputs.includes('CLIENTE')">Debe seleccionar un cliente</span>
																</div>
															</div>
															<!--end::Group-->
															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Parque eólico</label>
																<div class="col-9" v-if="nombre_parque !='' && nombre_parque !=null">
																	<input type="text" id="textCodigo" class="form-control" v-model.trim="nombre_parque" disabled>
																</div>
																<div class="col-9" v-else>
																	<select id="select_parque" v-on:blur="crear_codigo()" class="form-control" v-model="op_parque_selected" disabled>
																		<option v-for="parque in parques" v-bind:value="{selected: parque.ID}" v-bind:acrom="parque.ACRONIMO" v-bind:estado="parque.ESTADO">{{parque.PARQUE}}</option>
																	</select>
																	<span class="form-text text-danger" v-show="errors_inputs.includes('PARQUE')">Debe seleccionar un parque eólico</span>
																	<span class="form-text text-muted" id="mensaje-label"></span>
																</div>
															</div>
															<!--end::Group-->
															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Codificación del proyecto</label>
																<div class="col-9">
																	<input type="text" id="textCodigo" v-model.trim="codigo" class="form-control" disabled>
																</div>
															</div>
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Fabricante</label>
																<div class="col-9">
																	<input placeholder="FABRICANTE WTGS" type="text" v-model.trim="fabricante" class="form-control" disabled>
																</div>
															</div>
															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Etapa del proyecto</label>
																<div class="col-9">
																	<select id="select_etapa" class="form-control" v-model="etapa" disabled>
																		<option v-for="etapas in etapas_opciones" v-bind:value="etapas">{{etapas}}</option>
																	</select>
																</div>
															</div>
															<!--end::Group-->
															<!--end::Group-->
															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Estado del proyecto</label>
																<div class="col-9">
																	<select id="select_status" class="form-control" v-model="estado">
																		<option v-for="statu in status_opciones" v-bind:value="statu">{{statu}}</option>
																	</select>
																</div>
															</div>
															<!--end::Group-->
															<!--begin::Group-->
															<div v-show="showListaEncargados">
																<div class="form-group row">
																	<label class="col-form-label col-3 text-lg-right text-left">Encargado del parque</label>
																	<div class="col-9">
																		<select id="selectEncargado" class="form-control custom-select" v-model="encargadoE">
																			<option v-for="encargado in encargadosExistentes" v-bind:value="encargado.ID">{{encargado.ID}} {{encargado.NOMBRE}}</option>
																		</select>
																	</div>
																	<button class="btn btn-sm btn-outline-primary" @click="nuevoEncargado()">Agregar encargado nuevo</button>
																</div>
															</div>
															<!--end::Group-->
															<!--begin::Group-->
															<div v-show="showEncargadoNuevo">
																<div class="form-group row">
																	<label class="col-form-label col-3 text-lg-right text-left">Encargado del parque</label>
																	<div class="col-9">
																		<input placeholder="Encargado del proyecto" type="text" id="textEncargado" v-model.trim="encargado" class="form-control">
																		<span class="form-text text-muted" id="mensaje-label">Principal contacto para referirnos</span>
																	</div>
																</div>
																<!--end::Group-->
																<!--begin::Group-->
																<div class="form-group row">
																	<label class="col-form-label col-3 text-lg-right text-left">Puesto</label>
																	<div class="col-9">
																		<input placeholder="Puesto del encargado" type="text" id="textPuesto" v-model.trim="puesto" class="form-control">
																	</div>
																</div>
																<!--end::Group-->
																<!--begin::Group-->
																<div class="form-group row">
																	<label class="col-form-label col-3 text-lg-right text-left">Teléfono</label>
																	<div class="col-9">
																		<input type="text" id="textTel" v-model.trim="en_telefono" class="form-control">
																	</div>
																</div>
																<!--end::Group-->
																<!--begin::Group-->
																<div class="form-group row">
																	<label class="col-form-label col-3 text-lg-right text-left">Correo</label>
																	<div class="col-9">
																		<input type="text" id="textEmail" v-model.trim="en_correo" class="form-control">
																	</div>
																</div>
															</div>
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Técnico del Parque</label>
																<div class="col-9">
																	<input placeholder="Técnico del cliente" type="text" v-model.trim="tecnico.NOMBRE" class="form-control">
																	<span class="form-text text-muted" id="mensaje-label">Técnico del cliente responsable </span>
																</div>
															</div>
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Correo Técnico</label>
																<div class="col-9">
																	<input placeholder="Correo del técnico" type="text" v-model.trim="tecnico.EMAIL" class="form-control">
																</div>
															</div>
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Teléfono Técnico</label>
																<div class="col-9">
																	<input placeholder="Teléfono del técnico" type="text" v-model.trim="tecnico.TEL" class="form-control">
																</div>
															</div>
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Supervisor</label>
																<div class="col-9">
																	<input placeholder="Supervisor" type="text" v-model.trim="supervisor" class="form-control">
																</div>
															</div>
															<!--end::Group-->
															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Contratista</label>
																<div class="col-9">
																	<select id="select_etapa" class="form-control" v-model="contratista">
																		<option v-for="empresa in empresas" v-bind:value="empresa">{{empresa}}</option>
																	</select>
																</div>
															</div>
															<!--end::Group-->
															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">WTGS asignados</label>
																<div class="col-6">
																	<input placeholder="No. de aerogeneradores" type="number" id="textWTG" v-model="wtg" class="form-control" :disabled="!vistaNuevoProyecto" min="0" pattern="^[0-9]+">
																</div>
																<div class="col-3 text-center" v-if="!vistaNuevoProyecto && validar_wgts">
																	<a href="#" @click="validar_agregar_wgts()" class="btn btn-primary font-weight-bold mr-2">
																		<i class="ki ki-plus icon-sm"></i> Agregar WTGS
																	</a>
																</div>
															</div>
															<!--end::Group-->

															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Fecha de inicio</label>
																<div class="col-9">
																	<div class="input-group date">
																		<input class="form-control" type="date" v-model="inicio">
																		<div class="input-group-append">
																			<span class="input-group-text">
																				<i class="la la-calendar-check-o"></i>
																			</span>
																		</div>
																	</div>
																</div>
															</div>
															<!--end::Group-->
															<!--begin::Group-->
															<div class="form-group row">
																<label class="col-form-label col-3 text-lg-right text-left">Fecha de fin</label>
																<div class="col-9">
																	<div class="input-group date">
																		<input class="form-control" type="date" v-model="fin">
																		<div class="input-group-append">
																			<span class="input-group-text">
																				<i class="la la-calendar-check-o"></i>
																			</span>
																		</div>
																	</div>
																</div>
															</div>
															<!--end::Group-->
														</div>
													</div>
													<!--end::Row-->
												</div>
												<!--end::Tab-->
											</div>
										</form>
										<!--end: Datatable-->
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

</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>