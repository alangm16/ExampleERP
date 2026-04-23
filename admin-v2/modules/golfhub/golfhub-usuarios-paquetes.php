<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Paquetes de usuario</h5>
			<div class="subheader-separator subheader-separator-ver mr-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
			<div class="ml-5" style="width: 245px;">
				<div class="input-group input-group-sm">
					<input type="search" class="form-control" id="customSearch" placeholder="Bucar aquí">
					<div class="input-group-append">
						<span class="input-group-text">
							<i class="la la-search"></i>
						</span>
					</div>
				</div>
			</div>
		</div>
		<!--end::Info-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px; align-items: center;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-6 pb-0">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-usuarios">
							<thead>
								<tr>
									<th>ID</th>
									<th>Nombre</th>
									<th>Email</th>
									<th>Visitas Activas</th>
									<th>Visitas Gastadas</th>
									<th>Fecha Creación</th>
									<th>Días Restantes</th>
									<th>Fecha de Vencimiento</th>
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
	<div class="modal fade" id="modal-conectar-tarjeta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-conectar-tarjeta-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-conectar-tarjeta-label">Conectar Tarjeta</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<form class="quick-search-form">
						<div class="form-group" >
							<label for="email">E-MAIL</label>
							<div class="input-icon input-icon-right">
								<input type="text" class="form-control" id="email" placeholder="email" autofocus disabled>
							</div>
							<label for="hashTarjeta" style="margin-top: 15px;">QR TARJETA</label>
							<div class="input-icon input-icon-right">
								<input type="text" class="form-control" id="hash" placeholder="QR tarjeta" autofocus @input="HashInput" maxlength="8">
							</div>
						</div>
						<div class="col-lg-4 mb-lg-0 mb-6 align-self-end">
							<button type="button" class="btn btn-primary btn-primary--icon" @click="conectarTarjeta">
								<span>
									<i class="fa fa-check-square"></i>
									<span>Guardar</span>
								</span>
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-configuracion-tarjeta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-configuracion-tarjeta-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-configuracion-tarjeta-label">Configuración Tarjeta</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<h1 ref="modalTitle">Tarjetas de </h1>
					<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-tarjetas" style="justify-content: center; align-items: center; text-align: center;">
						<thead>
							<tr>
								<th>Tarjeta</th>
								<th>Desvincular</th>
							</tr>
						</thead>
						<tbody>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>