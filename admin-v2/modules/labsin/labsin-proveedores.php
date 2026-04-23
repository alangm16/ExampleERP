<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Proveedores</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input v-model="busqueda" type="text" placeholder="Buscar proveedores" class="form-control" @keyup.enter="buscar_proveedores">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a @click="buscar_proveedores()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> Buscar </a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_de_resultados}} resultados</span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nuevo proveedor" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> Nuevo proveedor </a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table id="datatable-proveedores" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th>ID</th>
									<th>Clave</th>
									<th>Nombre</th>
									<th>Razón social</th>
									<th>RFC</th>
									<th>Contacto</th>
									<th>Teléfono</th>
									<th>Correo</th>
									<th>Estado</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="p in proveedores">
									<tr role="row" class="odd">
										<td>{{p.ID_PROVEEDOR}}</td>
										<td>{{p.CLAVE}}</td>
										<td>{{p.NOMBRE}}</td>
										<td>{{p.RAZON_SOCIAL}}</td>
										<td>{{p.RFC}}</td>
										<td>{{p.CONTACTO}}</td>
										<td>{{p.TELEFONO}}</td>
										<td>{{p.CORREO}}</td>
										<td>
											<span v-if="p.ARCHIVADO == 0" class="label label-lg label-light-success label-inline">Activo</span>
											<span v-else class="label label-lg label-light-danger label-inline">Inactivo</span>
										</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<a class="dropdown-item" @click="show_modal_editar(p.ID_PROVEEDOR);">Editar</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="ver_evaluaciones(p.ID_PROVEEDOR)">Evaluaciones</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_registro(p.ID_PROVEEDOR)">Eliminar</a>
												</div>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Cuerpo de la vista -->

<!-- INICIA: Modal para editar e insertar proveedores -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nuevo proveedor</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label> Clave <span class="text-danger">*</span></label>
							<input v-model="obj_proveedor.CLAVE" type="text" maxlength="4" placeholder="Clave única" class="form-control">
							<span class="form-text text-muted">Máximo 4 caracteres. Debe ser única.</span>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label> Razón social </label>
							<input v-model="obj_proveedor.RAZON_SOCIAL" type="text" placeholder="Razón social" class="form-control">
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label> RFC </label>
							<input v-model="obj_proveedor.RFC" type="text" maxlength="13" placeholder="RFC" class="form-control">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Nombre <span class="text-danger">*</span></label>
							<input v-model="obj_proveedor.NOMBRE" type="text" placeholder="Nombre del proveedor" class="form-control">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Contacto <span class="text-danger">*</span></label>
							<input v-model="obj_proveedor.CONTACTO" type="text" placeholder="Nombre del contacto" class="form-control">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Teléfono <span class="text-danger">*</span></label>
							<input v-model="obj_proveedor.TELEFONO" type="text" placeholder="Teléfono del proveedor" class="form-control">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Correo <span class="text-danger">*</span></label>
							<input v-model="obj_proveedor.CORREO" type="email" placeholder="Correo del proveedor" class="form-control">
						</div>
					</div>
				</div>
				<div class="form-group">
					<label class="checkbox">
						<input v-model="obj_proveedor.ACTIVO" type="checkbox">
						<span></span>
						Proveedor activo
					</label>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar proveedores -->

<script src="labsin-proveedores.js"></script> 