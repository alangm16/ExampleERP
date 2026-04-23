<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content" class="d-flex flex-column flex-column-fluid">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!--begin::Title-->
					<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a>
					<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Lista de Proveedores
					</h5>
					<!--end::Title-->
				</div>
				<!--end::Details-->
				<!--begin::Toolbar-->
				<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<!--end::Actions-->
				</div>
				<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="agregarProveedor()">
					Agregar Proveedor
				</a>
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
						<div class="card-body">
							<!--begin: Datatable-->
							<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-proveedores">
								<thead>
									<tr>
										<th>ID</th>
										<th>Nombre</th>
										<th>RFC</th>
										<th>Telefono</th>
										<th>Email</th>
										<th>Contacto</th>
										<th>Desempeño</th>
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
	</div>
	<div class="modal fade" id="modal-agregar-proveedor" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-agregar-actividad-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-agregar-actividad-label">Agregar Proveedor</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<label class="col-3 col-form-label">RAZÓN SOCIAL</label>
							<div class="col-9">
								<div class="input-group">
									<input id="razonsocial" v-model="razonsocial" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">RFC</label>
							<div class="col-9">
								<div class="input-group">
									<input id="rfc" v-model="rfc" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">ORIGEN</label>
							<div class="col-9">
								<div class="input-group">
									<select id="origen" v-model="origen"class="form-control" type="text">
										<option value="NACIONAL">NACIONAL</option> 
										<option value="EXTRANJERO">EXTRANJERO</option>
									</select>
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">TIPO DE PROVEEDOR</label>
							<div class="col-9">
								<div class="input-group">
									<input id="tipo" v-model="tipo" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">TELÉFONO</label>
							<div class="col-9">
								<div class="input-group">
									<input id="telefono" v-model="telefono" class="form-control" type="number">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">EMAIL</label>
							<div class="col-9">
								<div class="input-group">
									<input id="email" v-model="email" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">CONTACTO</label>
							<div class="col-9">
								<div class="input-group">
									<input id="contacto" v-model="contacto" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">CRÉDITO</label>
							<div class="col-9">
								<div class="input-group">
									<select id="credito" v-model="credito" class="form-control" type="text">
										<option value="SI">SI</option> 
										<option value="NO">NO</option>
									</select>
								</div>		
							</div>
						</div>
						<div v-if="credito == 'SI'" class="form-group row">
							<label class="col-3 col-form-label">DÍAS DE CRÉDITO</label>
							<div class="col-9">
								<div class="input-group">
									<input id="credito" v-model="diascredito" class="form-control" type="number">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">CATEGORIZACIÓN DE COMPRA</label>
							<div class="col-9">
								<div class="input-group">
									<select id="categoria" v-model="categoria" class="form-control" type="text">
										<option value="PRODUCTO">PRODUCTO</option> 
										<option value="SERVICIO">SERVICIO</option>
									</select>
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">DESCRIPCIÓN DE COMPRA</label>
							<div class="col-9">
								<div class="input-group">
									<input id="descripcion" v-model="descripcion" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">MARCAS</label>
							<div class="col-9">
								<div class="input-group">
									<input id="marcas" v-model="marcas" class="form-control" type="text">
								</div>		
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button"  class="btn btn-primary" @click="guardarProveedor()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>