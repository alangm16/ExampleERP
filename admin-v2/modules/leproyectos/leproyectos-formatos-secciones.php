<style>
	.centro {
		text-align: center;
	}

	.orange {
		background-color: rgb(255, 128, 0);
	}

	.reportes-download:hover {
		cursor: pointer;
	}

	@media all {
		div.saltopagina {
			display: none;
		}
	}

	@media print {
		div.saltopagina {
			display: block;
			page-break-before: always;
		}
	}

	@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
	}

	.title {
		font-size: 12pt;
	}

	.documento {
		align-items: center;
		display: flex;
		flex-direction: column;
		background-color: none;
		margin-top: 10px;
	}

	.red {
		background-color: #ff0000;
	}

	#documento {
		background-color: none;
		width: 100%;
		color: black;
		font-family: 'Arial';
		font-size: 12pt;
		text-align: justify;
	}

	.tabla-firma * {
		border: hidden;
		border-bottom: 1px solid #000;
	}

	.documento table,
	.documento th,
	.documento td {
		border: 1px solid black;
		border-collapse: collapse;
		text-align: center;
	}

	.espacio {
		height: 26px;
	}

	.brigada {
		height: 2rem;
		border-style: solid;
		border-width: 0px 0px 1px 0px;
		margin: 0;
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

	.texto-f {
		width: 100%;
		text-align: justify;
		margin-bottom: 10px;
		line-height: 25px;
	}

	.titulo-cliente {
		width: 100%;
		font-size: 15px;
		margin-bottom: 20px;
		margin-top: 15px;
		text-align: left;
	}

	.header-logo {
		width: 100%;
	}

	.header-img {
		width: 30%;
		text-align: center;
		float: left;
	}

	.header-title {
		width: 66%;
		font-size: 20px;
		float: right;
	}

	.header-empresa {
		width: 100%;
		text-align: center;
		font-size: 17px;
	}

	.tabla-estilo {
		margin-top: 5px;
		margin-bottom: 20px;
	}

	.clearfix {
		clear: both;
	}

	/* Estilos de firmas de los formularios*/
	.d-flex1 {
		display: -webkit-box !important;
		display: -ms-flexbox !important;
		display: flex !important;
	}

	.justify-content-start1 {
		-webkit-box-pack: start !important;
		-ms-flex-pack: start !important;
		justify-content: flex-start !important;
	}

	.text-center1 {
		text-align: center;
	}

	.text-muted1 {
		color: #B5B5C3 !important;
	}

	.col-41 {
		-webkit-box-flex: 0;
		-ms-flex: 0 0 30%;
		flex: 0 0 30%;
		max-width: 30%;
		position: relative;
		width: 100%;
		padding-right: 12.5px;
		padding-left: 12.5px;
	}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div v-cloak>
		<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!--begin::Title-->
					<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a>
					<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Formatos
					</h5>
					<!--end::Title-->
					<!--begin::Separator-->
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
					<!--end::Separator-->
					<!--begin::Search Form-->
					<div class="d-flex align-items-center" id="kt_subheader_search">
						<!-- <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre_proyecto}}</span> -->
					</div>
					<!--end::Search Form-->
				</div>
				<div class="d-flex align-items-center">

					<div class="dropdown dropdown-inline ml-2">
						<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="modal" data-target="#crearSeccionModal">
							Crear Seccion
						</button>
					</div>
					<!--end::Dropdown-->

				</div>
				<!--end::Details-->


			</div>
		</div>
		<div class="modal fade" id="crearSeccionModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-carga-label" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-body">
						<h5 class="p-3">Nueva sección</h5>
						<hr>
						<div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">Nombre de Seccion</label>
							<div class="col-9">
								<input type="text" class="form-control" v-model="nueva_seccion.nombre">
							</div>
							<label class="col-form-label col-3 text-lg-right text-left">Orden</label>
							<div class="col-9 mb-3">
								<select class="form-control" v-model="nueva_seccion.orden">
									<option v-for="option in options" :value="option" :key="option">{{ option }}</option>
								</select>
							</div>
							<label class="col-form-label col-3 text-lg-right text-left">Tipo</label>
							<div class="col-9 mb-3">
								<select class="form-control" v-model="nueva_seccion.tipo">
									<option value="simple">Simple</option>
									<option value="multiple">Multiple</option>
								</select>
							</div>

						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
						<button type="button" class="btn btn-primary" v-on:click="crearSeccion()">Guardar</button>
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="editarSeccionModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-carga-label" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">Nombre de Seccion</label>
							<div class="col-9">
								<input type="text" class="form-control" v-model="select_seccion.NOMBRE_SECCION">
							</div>
							<label class="col-form-label col-3 text-lg-right text-left">Orden</label>
							<div class="col-9 mb-3">
								<input type="text" class="form-control" v-model="select_seccion.ORDEN">
							</div>
							<label class="col-form-label col-3 text-lg-right text-left">Tipo</label>
							<div class="col-9 mb-3">
								<select class="form-control" v-model="select_seccion.TIPO">
									<option value="simple">Simple</option>
									<option value="multiple">Multiple</option>
								</select>
							</div>

						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
						<button type="button" class="btn btn-primary" v-on:click="editarSeccion()">Actualizar</button>
					</div>
				</div>
			</div>
		</div>
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container-fluid">
				<!--begin::Card-->
				<div class="card card-custom">
					<!--begin::Card header-->
					<div class="card-header card-header-tabs-line nav-tabs-line-3x">
						<!--begin::Toolbar-->
						<p></p>
						<!--end::Toolbar-->
					</div>
					<!--end::Card header-->
					<!--begin::Card body-->
					<div class="card-body">

						<!--begin::Entry-->
						<div class="d-flex flex-column-fluid">
							<!--begin::Container-->
							<div class="container-fluid" v-cloak>
								<!--begin::Card-->
								<div class="card card-custom">
									<div class="card-header flex-wrap border-0 pt-6 pb-0">
										<div class="card-body">
											<template v-for="seccion in secciones">
												<div class="col-5 d-flex flex-row justify-content-start align-items-center">
													<h5>{{seccion.NOMBRE_SECCION}}</h5>
													<button class="btn btn-xs  ml-1" @click="showEditModal(seccion.ID)">
														<i class="icon-xl fas fa-pen text-primary" style="font-size: 1rem !important;"></i>
													</button>

												</div>
												<template v-for="pregunta in seccion.PREGUNTAS">
													<div class="form-group">
														<div class="row text-right mb-3">
															<div class="col-4"><label class="col-form-label" style="text-align: left; display: flex;">Concepto</label> <input type="text" v-model="pregunta.CONCEPTO" class="required form-control"></div>
															<div class="col-4"><label class="col-form-label" style="text-align: left; display: flex;">Pregunta</label> <input type="text" v-model="pregunta.PREGUNTAS" class="required form-control"></div>
															<div class="col-3">
																<label class="col-form-label" style="text-align: left; display: flex;">Seccion</label>
																<select class="form-control" v-model="pregunta.ID_KARDEX_SECCION">
																	<option v-for="seccion in secciones" :value="seccion.ID">{{seccion.NOMBRE_SECCION}}</option>
																</select>
															</div>
															<div class="col-1 d-flex justify-content-center align-items-center">
																<button class="btn btn-xs btn-light-danger btn-icon mt-12" @click="eliminarPregunta(pregunta.ID)">
																	<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
																</button>
															</div>
														</div>
														<br>
													</div>
												</template>
												<hr>
											</template>
											<div v-for="(item, index) in nueva_pregunta" :key="index" class="d-flex mb-3">
												<input type="text" class="form-control mr-7" v-model="nueva_pregunta[index].concepto" placeholder="Concepto">
												<input type="text" class="form-control mr-7" v-model="nueva_pregunta[index].pregunta" placeholder="Pregunta">
												<select class="form-control" v-model="nueva_pregunta[index].seccion">
													<option v-for="seccion in secciones" :value="seccion.ID">{{seccion.NOMBRE_SECCION}}</option>
												</select>
											</div>

											<div class="row">
												<div class="col-12 d-flex justify-content-center">
													<!-- boton agregar fila -->
													<div class="dropdown dropdown-inline" data-toggle="tooltip" title="Agregar fila" data-placement="top" data-original-title="Agregar fila">
														<a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="agregar_cargo()">
															<i class="ki ki-plus icon-xs"></i>
														</a>
													</div>
													<!-- boton eliminar fila -->
													<div class="dropdown dropdown-inline" data-toggle="tooltip" title="Eliminar fila" data-placement="top" data-original-title="Eliminar fila">
														<button class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="borrar_cargo()">
															<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
														</button>
													</div>
												</div>
											</div>
											<div class="card-footer d-flex justify-content-around mt-5">
												<a href="#" class="btn btn-success font-weight-bold" @click="guardarCuestionario()"><i class="la la-save"></i>Guardar</a>
											</div>
										</div>
									</div>
									<!--end::Card-->
								</div>
								<!--end::Container-->
							</div>
							<!--end::Entry-->
						</div>


						<!--begin::Card body-->
					</div>
					<!--end::Card-->
				</div>
				<!--end::Container-->
			</div>
		</div>


	</div>