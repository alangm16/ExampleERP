<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Almacenes y sucursales
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar">
					<button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-download"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" id="export_pdf" class="navi-link">
									<span class="navi-icon">
										<i class="far fa-file-pdf"></i>
									</span>
									<span class="navi-text">PDF</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" id="export_excel" class="navi-link">
									<span class="navi-icon">
										<i class="far fa-file-excel"></i>
									</span>
									<span class="navi-text">Excel</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
				<button type="button" class="btn btn-primary font-weight-bold btn-sm" v-on:click="show_modal_ubicacion('insertar')">
					Nueva ubicación
				</button>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card body-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-ubicaciones">
									<thead>
										<tr>
											<th>Nombre</th>
											<th>Dirección</th>
											<th>Tipo</th>
											<th></th>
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
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-nueva-ubicacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nueva-ubicacion-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-ubicacion-label">Nueva ubicación</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre*</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.trim="ubicacion.NOMBRE" class="form-control" type="text">
							</div>		
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Dirección*</label>
						<div class="col-9">
							<div class="input-group">
								<textarea v-model.trim="ubicacion.DIRECCION" class="form-control" type="text" rows="5"> </textarea>
							</div>		
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Tipo*</label>
						<div class="col-9">
							<select class="form-control" v-model="ubicacion.TIPO" id="exampleSelect1">
								<option value="" disabled>Selecciona un tipo</option>
								<option value="punto de venta" v-bind:selected="!ubicacion.TIPO">Punto de venta</option>
								<option value="almacen">Almacén</option>
								<option value="tienda virtual">Tienda virtual</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_ubicacion">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
