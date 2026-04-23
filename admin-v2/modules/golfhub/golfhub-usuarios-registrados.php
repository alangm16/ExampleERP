<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Usuarios Registrados</h5>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar reporte en excel">
				<i class="fas fa-download"></i>
			</a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-6 pb-0">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-usuarios">
							<thead>
								<tr>
									<th>ID</th>
									<th>Nombre</th>
									<th>Email</th>
									<th>WhatsApp</th>
									<th>Fecha de nacimiento</th>
									<th>Genero</th>
									<th>País</th> 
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
    <!-- Modal -->
    <div class="modal fade" id="modal-nuevo-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-usuario-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-usuario-label">Usuarios</h5>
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
                                    <input id="txtNombre" v-model="usuario_a_agregar.NOMBRE" class="form-control" type="text">
                                </div>      
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Email</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <input id="txtEmail" v-model="usuario_a_agregar.EMAIL" class="form-control" type="text">
                                </div>      
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">WhatsApp</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <input id="txtWhatsApp" v-model="usuario_a_agregar.WHATSAPP" class="form-control" type="text">
                                </div>      
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Fecha de nacimiento</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <input id="txtFecha" v-model="usuario_a_agregar.FECHA_NACIMIENTO" class="form-control" type="date" >
                                </div>      
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                            <label class="col-3 col-form-label">Genero</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <input id="txtSexo" v-model="usuario_a_agregar.SEXO" class="form-control" type="text" disabled>
                                </div>      
                            </div>
                        </div> -->
						<div class="form-group row">
                            <label class="col-3 col-form-label">Pais</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <input id="txtPais" v-model="usuario_a_agregar.PAIS" class="form-control" type="text" >
                                </div>      
                            </div>
                        </div>
						
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="guardar_usuario()">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>