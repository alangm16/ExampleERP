<div class="content d-flex flex-column flex-column-fluid" id="app">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2"> 
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Finanzas > Paquetes
				</h6>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<!--begin::Actions-->
					<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a Excel">
						<i class="fas fa-download"></i>
					</a>
					<a href="./?view=finanzas-crear-paquete&menu=finanzas-crear-paquete" class="btn btn-success btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo paquete">
						<i class="far fa-plus-square"></i>
					</a>
					<!--end::Actions-->
				</div>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->
		</div>
    </div>
    <div class="d-flex flex-column-fluid">
        <div id="clevercloud-loading">
            <img src="assets/images/clevercloud-loader.gif" alt="Loading">
        </div>
        <!-- begin::Container -->
        <div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-10 px-md-15">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-finanzas-paquetes" width="100%">
						<thead>
							<tr>
								<th>Proyecto</th>
								<th>Monto</th>
								<th>Fecha</th>
								<th>Cobro</th>
								<th>Status</th>
                                <th>Concepto</th>
							</tr>
						</thead>
					</table>
					<!--end: Datatable-->
				</div>
			</div>
			<!--end::Card-->
        </div>
        <!-- end::Container -->
    </div>
</div>