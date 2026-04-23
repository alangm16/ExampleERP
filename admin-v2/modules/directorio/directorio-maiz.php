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
                    <a @click="cambiar_tab_paginacion" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                        <i class="far fa-caret-square-left"></i>
                    </a>
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                        Directorio del Maíz 
                    </h5>
                    <!--end::Title-->
                    <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                    <span class="text-muted font-weight-bold mr-4">Administra los proyectos de tu sitio</span>
                </div>
                <!--end::Details-->
                <!--begin::Toolbar-->
                <div class="d-flex align-items-center">
                    <!--begin::Dropdown-->
                    <button type="button" id="export_excel" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
                            <i class="fas fa-download"></i>
                    </button>
                    <!--end::Dropdown-->
                    <a href="./?view=directorio-maiz-editar-proyecto&menu=directorio-maiz-proyectos" class="btn btn-success btn-sm">
                        <i class="ki ki-plus icon-sm"></i> Crear proyecto
                    </a>
                    <!--end::Actions-->
                </div>
                <!--end::Toolbar-->
            </div>
    </div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-10 px-md-15">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-proyectos" width="100%">
						<thead>
							<tr>
								<th>Imágen</th>
								<th>Proyecto</th>
								<th>Permalink</th>
                                <th>Creado</th>
								<th>Activo</th>
								<th></th>
                                <th>Id</th>
                                <th>Descripción</th>
                                <th>Servicios</th>
                                <th>Dirección</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Fcebook</th>
                                <th>Instagram</th>
                                <th>Horarios</th>
                                <th>Tipo de Maíz</th>
                                <th>Entregas</th>
                                <th>Envíos</th>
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