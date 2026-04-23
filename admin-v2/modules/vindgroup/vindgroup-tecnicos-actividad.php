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
                    Lista de técnicos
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
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-tecnicos">
							<thead>
								<tr>
									<th>ID</th>
									<th>Nombre</th>
                                    <th>Email</th>
                                    <th>version</th>
									<th>Ultima Actividad</th>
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
	<div class="modal fade" id="modal-nuevo-tecnico" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-tecnico-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-tecnico-label">Agregar tecnico</h5>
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
									<input id="txtNombre" v-model="tecnico_a_agregar.NOMBRE" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Especialidad</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtEsp" v-model="tecnico_a_agregar.ESPECIALIDAD" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Puesto</label>
							<div class="col-9">
								<select class="form-control" id="SelectPuesto">
									<option value="0"></option>
									<option>Auxiliar de reparación de palas</option>
									<option>Supervisor de Mantenimiento</option>
									<option>Supervisor de Palas</option>
									<option>Supervisor de Verticales</option>
									<option>Técnico en inspeccion de palas</option>
									<option>Técnico en mantenimiento</option>
									<option>Técnico en reparación de palas</option>
									<option>Técnico de verticales Nivel Of Basic</option>
									<option>Técnico de verticales Nivel II</option>
									<option>Tecnico  de verticales Nivel III</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Teléfono</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtTel" v-model="tecnico_a_agregar.TELEFONO" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Email</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtEmail" v-model="tecnico_a_agregar.EMAIL" class="form-control" type="text">
								</div>		
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_tecnico()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
 