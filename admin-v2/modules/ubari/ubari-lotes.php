<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Mis lotes</h5>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
				<i class="fas fa-download"></i>
			</a>
			
			<a href="./?view=ubari-lote&menu=ubari-lote" class="btn btn-success btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo lote">
				<i class="far fa-plus-square"></i>
			</a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
					<div class="card-body pt-md-15 px-md-18">
						<!--begin: Filters-->
						<div class="mb-8">
							<div class="row align-items-center">
								<div class="col-lg-3 mb-lg-0 mb-6">
									<label>Estatus:</label>
									<select @change="filtrar_lotes" v-model="select_estatus" class="form-control datatable-input" data-col-index="2">
										<option v-bind:value="{selected: ''}">Todos</option>
										<option v-for="estatus in lotes_estatus" v-bind:value="{selected: estatus.ESTATUS}">{{estatus.ESTATUS}}</option>
									</select>
								</div>
							</div>
						</div>
						<!--end: Filters-->
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-lotes">
							<thead>
								<tr>
									<th>Nombre</th>
									<th>Manzana</th>
									<th>Lote</th>
									<th>Area m2</th>
									<th>Seccion</th>
									<th>Estatus</th>
									<th>Ajustes</th>
								</tr>
							</thead>
						</table>
						<!--end: Datatable-->
					</div>			
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>