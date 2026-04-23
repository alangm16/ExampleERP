<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content">
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" >
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                  Proyectos de Técnico: {{tecnico.NOMBRE}}
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            <!--begin::Actions-->
            	<!--begin::Dropdown-->
				<!-- <div class="dropdown dropdown-inline ml-2">
					<span>
						<button type="button" class="btn btn-primary font-weight-bold btn-sm agregar-tecnico" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo tecnico" >
							Nuevo tecnico
						</button>
					</span>
				</div> -->
				<!--end::Dropdown-->
            <!--end::Actions-->
            </div>
			<!--end::Toolbar-->
        </div>
</div>
<div class="content d-flex flex-column flex-column-fluid"  style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-6 pb-0">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-proyectos">
							<thead>
								<tr>
									<th>Nombre</th>
                                    <th>Servicio</th>
									<th>Parque</th>
									<th>Fecha de Inicio</th>
									<th>Fecha de Fin</th>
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
	<!-- Modal-->
	
	
</div>
</div>
<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].';</script>' : '<script>var id = null; </script>'?>