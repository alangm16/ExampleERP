<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Usuarios BUZZ</h5>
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
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" id="export_excel" class="btn btn-light-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Exportar a excel">
					<i class="fas fa-download"></i>
					Exportar a excel
				</a>

				<a href="./?view=usuario-cu-buzz&menu=usuario-cu-buzz"  class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo usuario">
					<i class="fas fa-plus"></i>
					Nuevo usuario
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
	<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px; align-items: center;">
		<div class="d-flex flex-column-fluid" style="width: 95%;">
			<!--begin::Container-->
			<div v-cloak style="width: 100%;"> 
				<!--begin::Card-->
				<div class="card card-custom">
					<div class="card-header flex-wrap border-0 pt-6 pb-0">
						<div class="card-body">
							<!--begin: Datatable-->
							<table data-order='[[ 0, "desc" ]]' class="table table-separate table-hover table-head-custom table-checkable" id="datatable-productos">
								<thead>
									<tr>
										<th>ID</th>
										<th>Nombre</th>
										<th>Email</th>
										<th>Permalink</th>
										<th>Miembro desde...</th>
										<th>Opciones</th>
										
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
	</div>