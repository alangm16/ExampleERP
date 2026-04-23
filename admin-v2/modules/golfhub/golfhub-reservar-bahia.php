<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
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
					Bahías disponibles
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
			</div>
			<!--end::Toolbar-->

		</div>
	</div>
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
								<a class="nav-link active" href="#reservacion">
									<span class="nav-icon">
										<i class="far fa-calendar-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Reservación</span>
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
					<div class="row mb-8 align-middle row-cols-3">
						<div class="col-lg-4 mb-lg-0 mb-6">
						<label>Fecha</label>
						<div>
							<div class="input-group date">
								<input type="text" class="form-control" id="fecha" readonly  placeholder="Fecha de inicio de curso"/>
								<div class="input-group-append">
									<span class="input-group-text">
										<i class="la la-calendar-check-o"></i>
									</span>
								</div>
							</div>
						</div>
						</div>
						<div class="col-lg-4 mb-lg-0 mb-6 align-self-end">
							<button class="btn btn-primary btn-primary--icon" @click="obtener_bahias_disponibles(fecha)">
								<span>
									<i class="la la-search"></i>
								<span>Buscar</span>
								</span>
							</button>
						</div>
					</div> 
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-bahias-disponibles">
						<thead>
							<tr>
								<th>ID BAHIA</th>
								<th>IMAGEN</th>
								<th>NOMBRE</th>
								<th>HORA</th>
								<th>DIA</th>
								<th>Ajustes</th>
							</tr>
						</thead>
					</table>
					<!--end: Datatable-->
					<!-- <div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
					
					</div> -->
							
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<div class="modal fade" id="modal-reservar-bahia" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-reservar-bahia-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-reservar-bahia-label">Reservar Bahia</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<h5>Datos del cliente</h5>
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cliente.NOMBRE" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Apellidos: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cliente.APELLIDOS" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Email: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cliente.EMAIL" class="form-control" type="email">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Telefono: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cliente.TELEFONO" class="form-control" type="tel">
							</div>							
						</div>
					</div>
					<h5>Datos de reservacion</h5>
					<div class="form-group row">
						<label class="col-3 col-form-label">No. jugadores: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="reservacion.JUGADORES" class="form-control" type="number" min="1">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Bahia: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="bahia.nombre" disabled class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="reservacion.DIA" disabled class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Hora: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="reservacion.HORA_ENTRADA" disabled class="form-control" type="text">
							</div>							
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_cliente()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>