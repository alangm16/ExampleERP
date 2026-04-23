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
                    Lista de aerogeneradores
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            <!--begin::Actions-->
            	<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<span>
						<button type="button" class="btn btn-success font-weight-bold btn-sm agregar-aerogenerador" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo aerogenerador" >
							<i class="far fa-plus-square"></i>
						</button>
					</span>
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
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-aerogeneradores">
							<thead>
								<tr>
									<th>ID</th>
									<th>Nombre</th>
									<th>Parque</th>
									<th>Fabricante</th>
									<th>Contratista</th>
									<th>Ubicación</th>
									<th>Usuarios elevador</th>
									<th>No. serie</th>
									<th>Última inspección</th>
									<th>Proxima inspección</th>
									<th>Acciones</th>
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
	<div class="modal fade" id="modal-nuevo-aerogenerador" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-aerogenerador-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-aerogenerador-label">Agregar aerogenerador</h5>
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
									<input id="txtNombre" v-model="aerogenerador_a_agregar.NOMBRE" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Parque eólico</label>
							<div class="col-9">
								<select id="select_parque" class="form-control" v-model="op_parque_selected">
									<option v-for="parque in parques" v-bind:value="{selected: parque.ID}">{{parque.PARQUE}}</option>
								</select>
								<span class="form-text text-danger" v-show="errors_inputs.includes('PARQUE')">Debe seleccionar un parque eólico</span>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fabricante</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtFab" v-model="aerogenerador_a_agregar.FABRICANTE" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Contratista</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtContratista" v-model="aerogenerador_a_agregar.CONTRATISTA" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Ubicación</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtUbicacion" v-model="aerogenerador_a_agregar.UBICACION" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Usuarios por elevador</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtElevador" v-model="aerogenerador_a_agregar.USUARIOS_ELEVADOR" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Número de serie</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtNoSerie" v-model="aerogenerador_a_agregar.NUMERO_SERIE" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Última inspección</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtUltIns" v-model="aerogenerador_a_agregar.ULTIMA_INSPECCION" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Próxima inspección</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtProxIns" v-model="aerogenerador_a_agregar.PROXIMA_INSPECCION" class="form-control" type="text">
								</div>		
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_aerogenerador()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>