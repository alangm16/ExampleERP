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
						<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre_proyecto}}</span>
					</div>
					<!--end::Search Form-->
				</div>
				<div class="d-flex align-items-center">
					<div class="dropdown dropdown-inline ml-2">
						<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="modal" data-target="#myModalCreate">
							Nuevo Formato
						</button>
					</div>
					<!--end::Dropdown-->

				</div>
				<!--end::Details-->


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
											<!--begin: Datatable-->
											<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-formatos">
												<thead>
													<tr>
														<th>Formatos</th>
														<th>Acciones</th>
													</tr>
												</thead>
											</table>
											<!--end: Datatable-->
										</div>
									</div>
									<!--end::Card-->
								</div>
								<!--end::Container-->
							</div>
							<!--end::Entry-->
						</div>

						<!--Si se utiliza para editar formato, boton clickboard en la datatable-->
						<div class="modal fade" id="myModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-carga-label" aria-hidden="true">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
									<div class="modal-body">
										<h5 class="p-2">Editar Formato</h5>
											<hr>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre del Formato</label>
											<div class="col-9">
												<input type="text" class="form-control" id="input-nombre">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Tipo</label>
											<div class="col-9 mb-3">
												<input type="text" class="form-control" id="input-tipo">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Orden</label>
											<div class="col-9 mb-3">
												<input type="text" class="form-control" id="input-orden">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Activo</label>
											<div class="col-9 mb-3">
												<input type="text" class="form-control" id="input-activo">
											</div>
										</div>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
										<button type="button" class="btn btn-primary" v-on:click="actualizarFormato()">Guardar</button>
									</div>
								</div>
							</div>
						</div>

						<!--Si se utiliza este modal para crear un nuevo foramto, click en el botón de Nuevo Formato-->
						<div class="modal fade" id="myModalCreate" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-carga-label" aria-hidden="true">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
									<div class="modal-body">
										<h5 class="p-3">Nuevo Formato</h5>
										<hr>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre del Formato</label>
											<div class="col-9">
												<input type="text" class="form-control" id="input-nuevo-nombre">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Tipo</label>
											<div class="col-9 mb-3">
											<select class="form-control" id="input-nuevo-tipo">
												<option value="Default">Normal</option>
												<option value="Multifuncional">Multifuncional</option>
											</select>
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Orden</label>
											<div class="col-9 mb-3">
												<select class="form-control" id="input-nuevo-orden">
													<option v-for="option in options" :value="option" :key="option">{{ option }}</option>
												</select>
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Activo</label>
											<div class="col-9 mb-3">
												<select class="form-control" id="input-nuevo-activo">
												<option value="1">Activo</option>
												<option value="0">Inactivo</option>
											</select>
											</div>
										</div>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
										<button type="button" class="btn btn-primary" v-on:click="crearFormato()">Guardar</button>
									</div>
								</div>
							</div>
						</div>

						<!--begin::Card body-->
					</div>
					<!--end::Card-->
				</div>
				<!--end::Container-->
			</div>
		</div>
		<!-- <div class="modal fade bd-example-modal-lg" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" style="width:1100px;">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title " id="modal-reportes-diarios-label">
							{{nombre_cuestionario}}
						</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body d-flex justify-content-center " style="background-color: none;">
						<div id="documento" v-html="documento"></div>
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
		<div class="modal fade bd-example-modal-lg" id="modal-imprimir-pdfs" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" style="width:1100px;">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title " id="modal-reportes-diarios-todos-label">
							CUESTIONARIOS
						</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body d-flex justify-content-center " style="background-color: none;">
						<div id="documentos" v-html="documentos"></div>
					</div>
					<div class="modal-footer">
						<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
							Cerrar
						</button>
						<button v-on:click="print_comprobante_pdfs" type="button" class="btn btn-primary">
							Imprimir
						</button>
					</div>
				</div>
			</div>
		</div> -->
	</div>
</div>