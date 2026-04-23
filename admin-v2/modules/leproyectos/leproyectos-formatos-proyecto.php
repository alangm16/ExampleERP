<style>
	.centro {
		text-align: center;
	}

	.orange {
		background-color: #e97F04;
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
		height: 100vh;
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
		padding: 2px;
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

	.modal-content-this {
		min-width: 90vw !important;
		margin: auto;
	}

	.modal-dialog-this {
		padding: 0;
		margin: 5vw;
	}

	.modal-body {
		padding: 100px;
	}

	.nota {
		float: right;
		margin-top: 5px;
		margin-left: 750px;
		margin-bottom: 5px;
		background-color: #4CAF50;
		color: black;
		padding: 15px;
		text-align: left;
	}

	.peri-titulo {
		text-align: center;
		margin-top: auto;
		font-size: 16pt;
	}

    .prog {
		background-color: #1071C1; /* Cambia esto al color que desees para PROG */
	}
	.real {
		background-color: #AC0A63; /* Cambia esto al color que desees para REAL */
	}

	.observaciones {
		background-color: #B5B5C3; /* color de fondo para observaciones */
		color: #000000; /* color del texto para observaciones */
		/* otros estilos según tus necesidades */
	}


	.form3-2 {
		color: #FFFFFF;
		height: 26px;
	}

	.prog {
		background-color: #1071C1; /* Cambia esto al color que desees para PROG */
	}
	.real {
		background-color: #AC0A63; /* Cambia esto al color que desees para REAL */
	}

	.observaciones {
		background-color: #B5B5C3; /* color de fondo para observaciones */
		color: #000000; /* color del texto para observaciones */
		/* otros estilos según tus necesidades */
	}

	.naranja {
		background-color: orange;
	}

</style>
<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>

<head>
	<script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
</head>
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
						Cuestionarios del proyecto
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
						<button type="button" class="btn btn-primary font-weight-bold btn-sm" v-on:click="generar_pdf_combinado('todos_los_formatos.pdf')">
							Generar PDF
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
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
								<!--begin::Item-->
								<li class="nav-item mr-3">
									<a class="nav-link" href="?view=leproyectos-editar-proyecto&menu=leproyectos-proyectos&id=<?php echo $_REQUEST['id'] ?>">
										<span class="nav-icon">
											<i class="far fa-id-card"></i>
										</span>
										<span class="nav-text font-size-lg">Datos Generales</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link active" href="#">
										<span class="nav-icon">
											<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="nav-text font-size-lg">Formatos</span>
									</a>
								</li>
								<!--end::Item-->
							</ul>
						</div>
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
											<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-cuestionarios">
												<thead>
													<tr>
														<th>Cuestionarios</th>
														<th>Proyecto</th>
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
						<div class="modal fade" id="myModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-carga-label" aria-hidden="true">
							<div class="modal-dialog modal-dialog-this" role="document">
								<div class="modal-content modal-content-this">
									<div class="modal-header">
										<h3 class="modal-title" id="modal-carga-label">Cargar Organigrama</h3>
									</div>
									<div class="modal-body">
										<div>
											<div class="form-group row">
												<div class="col-12">
													<div id="dropzone-file" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
														<div class="dropzone-msg dz-message needsclick">
															<h3 class="dropzone-msg-title">
																Tu Archivo
															</h3>
															<span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
														</div>
													</div>
												</div>
												<div class="col-12 text-center py-5">
													<a @click="elimiar_archivo" id="remove_file_dropzone" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
												</div>
											</div>

										</div>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
										<button type="button" class="btn btn-primary" v-on:click="uploadFile()">Guardar</button>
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
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-this modal-lg">
			<div class="modal-content modal-content-this">
				<div class="modal-header">
					<h5 class="modal-title " id="modal-reportes-diarios-label">
						{{nombre_cuestionario}}
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center" style="background-color: none; max-height: 100vh; overflow-y: auto;">
					<div id="documento" v-html="documento" style="max-width: 100%;"></div>
				</div>
				<div class="modal-footer">
					<!-- <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button> -->
					<button v-on:click="print_comprobante" type="button" class="btn btn-primary" v-if="pdfMake == false">
						Imprimir
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir-pdfs" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-this modal-lg">
			<div class="modal-content modal-content-this">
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
	</div>
</div>
