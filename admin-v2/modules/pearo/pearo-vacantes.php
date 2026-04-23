<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Vacantes</h5>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
				</a>
				<a href="?view=pearo-vacante&menu=pearo-empresas" class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nueva vacante">
					<i class="far fa-plus-square"></i>
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container"> 
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Vacantes</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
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
											<th>Empresa</th>
											<th>Título</th>
											<th>Descripción</th>
											<th>Requisitos</th>
                                            <th>Ajustes</th>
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
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-nueva-vacante" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nueva-vacante-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-vacante-label">Agregar vacante</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Título: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vacante_a_agregar.TITULO" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripción: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vacante_a_agregar.DESCRIPCION" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Requisitos: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vacante_a_agregar.REQUISITOS" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Empresa: </label>
						<div class="col-9">
							<select class="form-control custom-select" id="select_empresa" v-model="op_empresa" style="width:100%">
								<option v-for="empresa in empresas" :value="empresa.ID">{{ empresa.ID + ". " + empresa.NOMBRE_EMPRESA}}</option>
							</select>						
						</div>
					</div>
					
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_vacante()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-editar-vacante" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-vacante-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-editar-vacante-label">Editar vacante</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Título: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vacante_a_editar.TITULO" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripción: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vacante_a_editar.DESCRIPCION" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Requisitos: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vacante_a_editar.REQUISITOS" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Empresa: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vacante_a_editar.NOMBRE_EMPRESA" class="form-control" type="text" readonly="readonly"> 
							</div>							
						</div>
					</div>					
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_vacante()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>