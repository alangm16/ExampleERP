<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Almacenes</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input v-model="busqueda" type="text" placeholder="Buscar almacenes" class="form-control" @keyup.enter="buscar_almacenes">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a @click="buscar_almacenes()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> Buscar </a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_de_resultados}} resultados</span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nuevo almacén" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> Nuevo almacén </a>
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
						<table id="datatable-almacenes" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th>ID</th>
									<th>Código</th>
									<th>Nombre</th>
									<th>Ubicación</th>
									<th>Responsable</th>
									<th>Estado</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="a in almacenes">
									<tr role="row" class="odd">
										<td>{{a.ID}}</td>
										<td>{{a.CLAVE_CORTA}}</td>
										<td>{{a.NOMBRE}}</td>
										<td>{{a.UBICACION}}</td>
										<td>{{a.RESPONSABLE}}</td>
										<td>
											<span v-if="a.ARCHIVADO == 0" class="label label-lg label-light-success label-inline">Activo</span>
											<span v-else class="label label-lg label-light-danger label-inline">Inactivo</span>
										</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<a class="dropdown-item" @click="show_modal_editar(a.ID);">Editar</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_registro(a.ID)">Eliminar</a>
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

<!-- INICIA: Modal para editar e insertar almacenes -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nuevo almacén</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label> Código <span class="text-danger">*</span></label>
					<input v-model="obj_almacen.CLAVE_CORTA" type="text" placeholder="Código del almacén" class="form-control">
				</div>
				<div class="form-group">
					<label> Nombre <span class="text-danger">*</span></label>
					<input v-model="obj_almacen.NOMBRE" type="text" placeholder="Nombre del almacén" class="form-control">
				</div>
				<div class="form-group">
					<label> Ubicación <span class="text-danger">*</span></label>
					<input v-model="obj_almacen.UBICACION" type="text" placeholder="Ubicación del almacén" class="form-control">
				</div>
				<div class="form-group">
					<label> Responsable <span class="text-danger">*</span></label>
					<input v-model="obj_almacen.RESPONSABLE" type="text" placeholder="Nombre del responsable" class="form-control">
				</div>
				<div class="form-group">
					<label> Descripción </label>
					<textarea v-model="obj_almacen.DESCRIPCION" placeholder="Descripción del almacén" class="form-control" rows="3"></textarea>
				</div>
				<div class="form-group">
					<label class="checkbox">
						<input v-model="obj_almacen.ACTIVO" type="checkbox">
						<span></span>
						Almacén activo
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
<!-- FIN: Modal para editar e insertar almacenes -->

<script src="labsin-almacenes.js"></script> 