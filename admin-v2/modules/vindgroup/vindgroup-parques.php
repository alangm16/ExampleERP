<!--begin::Page Vendors Styles(used by this page)-->
<style>
    span.dtr-data {
        display: block;
        width: 100%;
        white-space: normal;
    },
    .dataTables_wrapper .dataTable th, .dataTables_wrapper .dataTable td {
        vertical-align: top
    }
</style>
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Lista de parques
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            	<!--begin::Dropdown-->
            	<div class="dropdown dropdown-inline ml-2">
					<a href="./?view=vindgroup-editar-parque&menu=vindgroup-parques" class="btn btn-primary btn-hover-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo parque">
						Nuevo parque
					</a>
				</div>
            	<!--end::Dropdown-->
            	<!--end::Actions-->
            </div>
			<!--end::Toolbar-->
        </div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-10 px-md-15">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-parques">
						<thead>
							<tr>
								<th>ID</th>
								<th>Parque</th>
								<th>Modalidad</th>
								<th>Ubicación</th>
								<th>Desarrollador/Inversionista</th>
								<th>Fabricante</th>
								<th></th>
								<th>Construcción</th>
								<th>COD</th>
								<th>Estado</th>
								<th>Capacidad</th>
								<th>Aerogeneradores</th>
								<th>Status</th>
								<th>Acrónimo</th>
								<th>Modelo de turbina</th>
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