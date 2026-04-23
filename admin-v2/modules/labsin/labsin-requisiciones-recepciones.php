<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Recepciones</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input v-model="busqueda" type="text" placeholder="Buscar recepciones" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a @click="buscar_recepciones()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> Buscar </a>
			</div>
			<div class="d-flex align-items-center ml-5">
				<div style="width: 120px;">
					<select v-model="filtro_estado" class="form-control form-control-sm">
						<option value="">Todos los estados</option>
						<option value="PENDIENTE">Pendiente</option>
						<option value="EN_PROCESO">En proceso</option>
						<option value="COMPLETADA">Completada</option>
						<option value="RECHAZADA">Rechazada</option>
					</select>
				</div>
				<div class="ml-2" style="width: 120px;">
					<input v-model="fecha_desde" type="date" class="form-control form-control-sm" placeholder="Desde">
				</div>
				<div class="ml-2" style="width: 120px;">
					<input v-model="fecha_hasta" type="date" class="form-control form-control-sm" placeholder="Hasta">
				</div>
				<a @click="aplicar_filtros()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> Aplicar </a>
				<a @click="limpiar_filtros()" class="btn btn-light-primary btn-sm font-weight-bold ml-2" contenteditable="false" style="cursor: pointer;"> Limpiar </a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_de_resultados}} resultados</span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nueva recepción" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> Nueva recepción </a>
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
						<table id="datatable-recepciones" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th>ID</th>
									<th>Número</th>
									<th>Fecha</th>
									<th>Proveedor</th>
									<th>Requisición</th>
									<th>Receptor</th>
									<th>Estado</th>
									<th>Total</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="r in recepciones">
									<tr role="row" class="odd">
										<td>{{r.ID_RECEPCION}}</td>
										<td>{{r.NUMERO_RECEPCION}}</td>
										<td>{{r.FECHA_RECEPCION}}</td>
										<td>{{r.PROVEEDOR_NOMBRE}}</td>
										<td>{{r.NUMERO_REQUISICION}}</td>
										<td>{{r.RECEPTOR}}</td>
										<td>
											<span v-if="r.ESTADO == 'PENDIENTE'" class="label label-lg label-light-warning label-inline">Pendiente</span>
											<span v-else-if="r.ESTADO == 'EN_PROCESO'" class="label label-lg label-light-primary label-inline">En proceso</span>
											<span v-else-if="r.ESTADO == 'COMPLETADA'" class="label label-lg label-light-success label-inline">Completada</span>
											<span v-else class="label label-lg label-light-danger label-inline">Rechazada</span>
										</td>
										<td>${{r.TOTAL_RECIBIDO}}</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<a class="dropdown-item" @click="ver_detalles(r.ID_RECEPCION);">Ver detalles</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="show_modal_editar(r.ID_RECEPCION);">Editar</a>
													<div class="dropdown-divider"></div>
													<a v-if="r.ESTADO == 'PENDIENTE'" class="dropdown-item" @click="iniciar_recepcion(r.ID_RECEPCION)">Iniciar recepción</a>
													<a v-if="r.ESTADO == 'EN_PROCESO'" class="dropdown-item" @click="completar_recepcion(r.ID_RECEPCION)">Completar</a>
													<a v-if="r.ESTADO == 'PENDIENTE'" class="dropdown-item" @click="rechazar_recepcion(r.ID_RECEPCION)">Rechazar</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_registro(r.ID_RECEPCION)">Eliminar</a>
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

<!-- INICIA: Modal para editar e insertar recepciones -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nueva recepción</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Requisición <span class="text-danger">*</span></label>
							<select v-model="obj_recepcion.ID_REQUISICION" class="form-control">
								<option value="">Seleccione una requisición</option>
								<option value="1">REQ-2024-001 - Laboratorio Químico</option>
								<option value="2">REQ-2024-002 - Control de Calidad</option>
								<option value="3">REQ-2024-003 - Investigación</option>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Proveedor <span class="text-danger">*</span></label>
							<select v-model="obj_recepcion.ID_PROVEEDOR" class="form-control">
								<option value="">Seleccione un proveedor</option>
								<option value="1">Química Avanzada S.A.</option>
								<option value="2">Equipos Científicos México</option>
								<option value="3">Consumibles Lab Express</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Número de factura </label>
							<input v-model="obj_recepcion.NUMERO_FACTURA" type="text" placeholder="Número de factura del proveedor" class="form-control">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Fecha de factura </label>
							<input v-model="obj_recepcion.FECHA_FACTURA" type="date" class="form-control">
						</div>
					</div>
				</div>
				<div class="form-group">
					<label> Observaciones </label>
					<textarea v-model="obj_recepcion.OBSERVACIONES" placeholder="Observaciones sobre la recepción" class="form-control" rows="3"></textarea>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar recepciones -->

<!-- INICIA: Modal para ver detalles -->
<div id="vue-modal-detalles" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Detalles de la recepción</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<h6>Información general</h6>
						<table class="table table-sm">
							<tr><td><strong>Número:</strong></td><td>{{detalle_seleccionado.NUMERO_RECEPCION}}</td></tr>
							<tr><td><strong>Fecha:</strong></td><td>{{detalle_seleccionado.FECHA_RECEPCION}}</td></tr>
							<tr><td><strong>Proveedor:</strong></td><td>{{detalle_seleccionado.PROVEEDOR_NOMBRE}}</td></tr>
							<tr><td><strong>Requisición:</strong></td><td>{{detalle_seleccionado.NUMERO_REQUISICION}}</td></tr>
							<tr><td><strong>Receptor:</strong></td><td>{{detalle_seleccionado.RECEPTOR}}</td></tr>
							<tr><td><strong>Estado:</strong></td><td>{{detalle_seleccionado.ESTADO}}</td></tr>
						</table>
					</div>
					<div class="col-md-6">
						<h6>Información de facturación</h6>
						<table class="table table-sm">
							<tr><td><strong>Número de factura:</strong></td><td>{{detalle_seleccionado.NUMERO_FACTURA || 'No especificado'}}</td></tr>
							<tr><td><strong>Fecha de factura:</strong></td><td>{{detalle_seleccionado.FECHA_FACTURA || 'No especificada'}}</td></tr>
							<tr><td><strong>Total recibido:</strong></td><td>${{detalle_seleccionado.TOTAL_RECIBIDO}}</td></tr>
						</table>
						<h6 class="mt-3">Observaciones</h6>
						<p>{{detalle_seleccionado.OBSERVACIONES || 'Sin observaciones'}}</p>
					</div>
				</div>
				<div class="row mt-3">
					<div class="col-12">
						<h6>Productos recibidos</h6>
						<table class="table table-sm">
							<thead>
								<tr>
									<th>Producto</th>
									<th>Cantidad solicitada</th>
									<th>Cantidad recibida</th>
									<th>Unidad</th>
									<th>Precio unitario</th>
									<th>Total</th>
									<th>Estado</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="item in detalle_seleccionado.items">
									<tr>
										<td>{{item.PRODUCTO_NOMBRE}}</td>
										<td>{{item.CANTIDAD_SOLICITADA}}</td>
										<td>{{item.CANTIDAD_RECIBIDA}}</td>
										<td>{{item.UNIDAD_MEDIDA}}</td>
										<td>${{item.PRECIO_UNITARIO}}</td>
										<td>${{item.TOTAL}}</td>
										<td>
											<span v-if="item.ESTADO == 'COMPLETO'" class="label label-lg label-light-success label-inline">Completo</span>
											<span v-else-if="item.ESTADO == 'PARCIAL'" class="label label-lg label-light-warning label-inline">Parcial</span>
											<span v-else class="label label-lg label-light-danger label-inline">Faltante</span>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para ver detalles -->

<script src="labsin-requisiciones-recepciones.js"></script> 