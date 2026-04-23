<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content">
	<div class="subheader py-2 py-lg-2 subheader-solid" id="kt_subheader">
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!--begin::Title-->
					<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a>
					<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Servicios
					</h5>
					<!--end::Title-->
				</div>
				<!--end::Details-->
				<!--begin::Toolbar-->
				<div class="d-flex align-items-center">
				<!--begin::Actions-->
					<!--begin::Dropdown-->
					<div class="dropdown dropdown-inline ml-2">
						<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
							<i class="fas fa-download"></i>
						</a>
						<a  class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" v-on:click="abrir_modal" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo servicio">
							<i class="far fa-plus-square"></i>
						</a>
					</div>
					<!--end::Dropdown-->
				<!--end::Actions-->
				</div>
				<!--end::Toolbar-->
			</div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container-fluid" v-cloak> 
				<!--begin::Card-->
				<div class="card card-custom">
						<div class="card-body">
							<!--begin: Datatable-->
							<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-servicios" width="100%">
								<thead class="text-center">
									<tr>
										<th class="text-center">ID</th>
										<th class="text-center">Nombre</th>
										<th class="text-center">Descripción</th>
										<th class="text-center">Acciones</th>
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





<!-- Modal-->
<div class="modal fade" id="nuevo-servicio" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{title}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <!--begin::Group-->
				<div class="form-group row">
					<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
					<div class="col-9">
						<input v-model="servicio.NOMBRE" class="form-control form-control-lg form-control-solid" type="text">
					</div>
				</div>
				<!--end::Group-->
				<!--begin::Group-->
				<div class="form-group row">
					<label class="col-form-label col-3 text-lg-right text-left">Descripción</label>
					<div class="col-9">
						<textarea v-model="servicio.DESCRIPCION" class="form-control form-control-lg form-control-solid" type="text"></textarea>
					</div>
				</div>
				<!--end::Group-->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" v-on:click="verifica_servicio">Guardar</button>
            </div>
        </div>
    </div>
</div>
</div>