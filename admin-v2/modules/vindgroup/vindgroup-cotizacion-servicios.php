<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Lista de servicios
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            <!--begin::Actions-->
            	<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<!-- <span>
						<button type="button" class="btn btn-primary font-weight-bold btn-sm agregar-servicio" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo servicio" >
							Nuevo servicio
						</button>
					</span> -->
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
				<div class="card-header flex-wrap border-0 pt-6 pb-0">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-servicios">
							<thead>
								<tr>
									<th>ID</th>
									<th>Nombre</th>
									<th>Categoria</th>
									<th>Tiempo estimado</th>
									<th>Costo</th>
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
	<!-- Modal-->
	<div class="modal fade" id="modal-nuevo-servicio" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-servicio-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-servicio-label">Agregar servicio</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtNombre" v-model="servicio_a_agregar.NOMBRE" class="form-control" type="text" disabled>
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Categoria</label>
							<div class="col-9">
								<select class="form-control" id="SelectCat" v-model="servicio_a_agregar.CATEGORIA" disabled>
									<option value="0"></option>
									<option>Mantenimiento</option>
									<option>Servicios de verticales</option>
									<option>Servicios de palas</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Tiempo estimado</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtTiempo" v-model="servicio_a_agregar.TIEMPO_ESTIMADO" class="form-control" type="text" disabled>
								</div>		
							</div>
						</div>
                        <div class="form-group row">
							<label class="col-3 col-form-label">Costo</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="servicio_a_agregar.COSTO_WTGS" class="form-control" type="text">
								</div>		
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_servicio()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>