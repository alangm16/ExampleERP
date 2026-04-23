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
<div id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Lista de puestos
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!--begin::Dropdown-->
                <div class="dropdown dropdown-inline ml-2">
                    <a class="btn btn-primary btn-hover-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo puesto" @click="nuevoPuesto">
                        Nuevo puesto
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
                    <div class="card-body pt-md-8 px-md-15">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-puestos">
                            <thead>
                                <tr>
                                    <th>PUESTO</th>
                                    <th>EMPRESA</th>
                                    <th></th>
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
    <!-- Modal editar puesto:start -->
	<div class="modal fade" id="modal-editar-puesto" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-editar-puesto-label">
						Editar puesto
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <div class="form-group row">
						<label class="col-3 col-form-label">PUESTO</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="infoPuesto.PUESTO" class="form-control" type="text">
							</div>		
						</div>
					</div>
                    <div class="form-group row">
						<label class="col-3 col-form-label">EMPRESA</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="infoPuesto.EMPRESA" class="form-control" type="text">
							</div>		
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" @click="actualizarPuesto">
						Actualizar
					</button>
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
				</div>
			</div>
		</div>
	</div>
    <!-- Modal editar puesto:end -->
    <!-- Modal nuevo puesto:start -->
	<div class="modal fade" id="modal-nuevo-puesto" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-puesto-label">
						Nuevo puesto
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <div class="form-group row">
						<label class="col-3 col-form-label">PUESTO</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="infoPuesto.PUESTO" class="form-control" type="text">
							</div>		
						</div>
					</div>
                    <div class="form-group row">
						<label class="col-3 col-form-label">EMPRESA</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="infoPuesto.EMPRESA" class="form-control" type="text">
							</div>		
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" @click="agregarPuesto">
						Guardar
					</button>
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
				</div>
			</div>
		</div>
	</div>
    <!-- Modal nuevo puesto:end -->
</div>