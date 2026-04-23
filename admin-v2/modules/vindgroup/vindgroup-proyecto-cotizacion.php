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
		height: 30px;
		width: 100px;
	}
	table {
			width: 100%; 
			background-color: none;
	}
	.restrictions{
		font-size: 9px;
	}
	.background{
		background-color: #b6b5b5; 
	}
	.actividadesM{
			min-width: 350px;
			text-align: left;
	}
	.actividadesm{
			min-width: 150px;
			text-align: left;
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
	.total{
		border-top: 2px solid black !important;
	}
	.texto-f{
		width: 100%;
		text-align: justify;
		margin-bottom: 10px;
		line-height: 25px;
	}
	.titulo-cliente{
		width: 100%;
		font-size: 15px;
		margin-bottom: 20px;
		margin-top: 15px;
		text-align: left;
	}
	.header-logo{
		width: 100%;
	}
	.header-img{
		width: 30%;
		text-align: center;
	}
	.header-title{
		width: 60%;
		font-size: 20px;
		margin-left: 22px;
	}
	.header-empresa{
		width: 100%;
		text-align: center;
		font-size: 17px;
	}
	.tabla-estilo{
		margin-top: 5px;
		margin-bottom: 20px;
	}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Title-->
				<h5  class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Costos de proyecto
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}: $ {{costo_total}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" @click="abrir_modal_correo()" data-toggle="tooltip" data-placement="top" data-original-title="Enviar correo">
                    <i class="far fa-envelope"></i>
				<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
				</a>
				<div v-show="mostrarDescargaCostos">
					<a id="exportar_pdf" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a pdf" @click="modal_cotizacion_reporte()">
						<i class="far fa-file-pdf"></i>
					</a>
				</div>
				<a @click="abrir_modal_vacante('agregar')" class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo costo extra">
					<i class="far fa-plus-square"></i>
				</a>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->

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
								<a class="nav-link" href="./?view=vindgroup-editar-proyecto-cotizacion&menu=vindgroup-editar-proyecto-cotizacion&id=<?php echo $_REQUEST['id']; ?>"> 
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-proyecto-cotizacion-reporte&menu=vindgroup-proyecto-cotizacion-reporte&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Cotización</span>
								</a>
							</li>
							<li  class="nav-item mr-3">
								<a class="nav-link active"  href="#">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Costos extras</span>
								</a>
							</li>
						    <li class="nav-item mr-3">
						 	<a class="nav-link" href="./?view=vindgroup-proyecto-cotizacion-comentarios&menu=vindgroup-proyecto-cotizacion-comentarios&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Comentarios</span>
								</a>
								</li>
								<!--end::Item-->
							</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales123312423523" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-vacantes">
									<thead>
										<tr>
										<!-- 	<th>Empresa</th> -->
											<th>Concepto</th>
											<th>Descripción	</th>
											<th>Costo</th>
											<th>Acciones </th>
										</tr>
									</thead>
								</table>
								<!--end: Datatable-->
							</div>		
							<!--end::Row-->
						</div>
						<!--end::Tab-->
					</div>
				</form>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<div class="modal fade" id="modal-nuevo-cotizacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-cotizacion-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-cotizacion-label">Nuevo costo extra</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
						<div class="form-group row">
							<label class="col-3 col-form-label">Concepto</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model.trim="cotizacion.CONCEPTO" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Descripción</label>
							<div class="col-9">
								<div class="input-group">
									<!-- TEXT AREA -->
									<textarea v-model.trim="cotizacion.DESCRIPCION" class="form-control" rows="5"></textarea>

								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Costo</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model.trim="cotizacion.COSTO" class="form-control" type="number">
								</div>		
							</div>
						</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_cotizacion()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-correo-cotizacion" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-cotizacion-label">Enviar correo</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
						<div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">Fecha límite</label>
								<div class="col-9">
									<div class="input-group date">
										<input class="form-control" type="date" v-model="fecha_limite">
									<div class="input-group-append">
										<span class="input-group-text">
										<i class="la la-calendar-check-o"></i>
									</span>
									</div>
									</div>
								</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Mensaje</label>
							<div class="col-9">
								<div class="input-group">
									<!-- TEXT AREA -->
									<textarea v-model="mensaje" class="form-control" rows="5"></textarea>

								</div>		
							</div>
						</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="mandar_correo()">
					Envíar
					</button>
				</div>
			</div>
		</div>
	</div>	
	<!-- Modal descargar cotización PDF-->
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir-cotizacion" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-imprimir-cotizacion-label">
						Cotización pdf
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
	<!-- Modal descargar costos extras PDF 
	Formato almacenado para Requisiciones del departamento de Compras -->
	<!-- <div class="modal fade bd-example-modal-lg" id="modal-imprimir-cotizacion" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-imprimir-cotizacion-label">
						Cotización pdf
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
	</div> -->
</div>

<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>