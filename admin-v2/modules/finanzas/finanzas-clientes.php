<style>
    span.dtr-data {
        display: block;
        width: 100%;
        white-space: normal;
    }
    .dataTables_wrapper .dataTable th, .dataTables_wrapper .dataTable td {
        vertical-align: top
    }
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                <!--begin::Details-->
                <div class="d-flex align-items-center flex-wrap mr-2">
                    <!--begin::Title-->
                    <a @click="cambiarTabPaginacion" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                        <i class="far fa-caret-square-left"></i>
                    </a>
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                        Clientes
                    </h5>
                    <!--end::Title-->
                    <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                    <span class="text-muted font-weight-bold mr-4">Busca y gestiona clientes</span>
                </div>
                <!--end::Details-->
                <!--begin::Toolbar-->
                <div class="d-flex align-items-center">
                    <!--begin::Dropdown-->
                    <a href="#" id="export_excel" class="btn btn-light-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Exportar a excel">
					<i class="fas fa-download pr-0"></i>
                    </a>
                    <!--end::Dropdown-->
                    <a href="./?view=finanzas-editar-cliente&menu=finanzas-clientes" class="btn btn-light-primary btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo cliente">
                    <i class="far fa-plus-square"></i>
                    </a>
                    <!--end::Actions-->
                </div>
                <!--end::Toolbar-->
            </div>
    </div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
        <div id="clevercloud-loading">
            <img src="assets/images/clevercloud-loader.gif" alt="Loading">
        </div>
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-10 px-md-15">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-clientes" width="100%">
						<thead>
							<tr>
								<th>ID</th>
								<th>Nombre</th>
                                <th>Editar</th>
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