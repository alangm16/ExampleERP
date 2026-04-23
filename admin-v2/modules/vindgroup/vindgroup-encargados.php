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
                    Lista de encargados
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
						<button type="button" class="btn btn-primary font-weight-bold btn-sm agregar-cliente" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo cliente" >
							Nuevo cliente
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
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-clientes&menu=vindgroup-clientes">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Clientes</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active" href="./?view=vindgroup-encargados&menu=vindgroup-encargados">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Encargados</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<div class="card-body">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-encargados">
						<thead>
							<tr>
								<th>ID</th>
								<th>NOMBRE</th>
								<th>PUESTO</th>
								<th>TÉLEFONO</th>
								<th>EMAIL</th>
								<th>Acciones</th>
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
	<!-- Modal editar encargado -->
	<div class="modal fade" id="modal-editar-encargado" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-imprimir-cotizacion-label">
						Editar encargado
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">ID</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.trim="infoActualizar.ID" class="form-control" type="text" disabled>
							</div>		
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">NOMBRE</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.trim="infoActualizar.NOMBRE" class="form-control" type="text">

							</div>		
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">PUESTO</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.trim="infoActualizar.PUESTO" class="form-control" type="text">
							</div>		
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">TÉLEFONO</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.trim="infoActualizar.TELEFONO" class="form-control" type="text">
							</div>		
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">EMAIL</label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.trim="infoActualizar.EMAIL" class="form-control" type="email">
							</div>		
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">CLIENTE</label>
						<div class="col-9">
							<div class="input-group">
								<select id="select_cliente" class="form-control" v-model.trim="infoActualizar.ID_CLIENTE">
									<option v-for="cliente in clientes" v-bind:value="cliente.ID">{{cliente.NOMBRE_CONTACTO}}</option>
								</select>
							</div>		
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" @click="editarUsuario()">
						Guardar
					</button>
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>