<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Bitácora</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 120px;">
					<input v-model="fecha_desde" type="date" class="form-control form-control-sm" placeholder="Desde">
				</div>
				<div class="ml-2" style="width: 120px;">
					<input v-model="fecha_hasta" type="date" class="form-control form-control-sm" placeholder="Hasta">
				</div>
				<div class="ml-2" style="width: 140px;">
					<select v-model="tipo_accion" class="form-control form-control-sm">
						<option value="">Todos los tipos</option>
						<option value="INSERT">Creación</option>
						<option value="UPDATE">Actualización</option>
						<option value="DELETE">Eliminación</option>
					</select>
				</div>
				<a @click="aplicar_filtros()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> Aplicar </a>
				<a @click="limpiar_filtros()" class="btn btn-light-primary btn-sm font-weight-bold ml-2" contenteditable="false" style="cursor: pointer;"> Limpiar </a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_de_resultados}} resultados</span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="exportar_bitacora()" data-toggle="tooltip" data-placement="top" data-original-title="Exportar bitácora a Excel" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> Exportar </a>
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
						<table id="datatable-bitacora" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th>ID</th>
									<th>Fecha</th>
									<th>Usuario</th>
									<th>Acción</th>
									<th>Tabla</th>
									<th>Registro ID</th>
									<th>Detalles</th>
									<th>IP</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="b in bitacora">
									<tr role="row" class="odd">
										<td>{{b.ID_BITACORA}}</td>
										<td>{{b.FECHA_ACCION}}</td>
										<td>{{b.USUARIO}}</td>
										<td>
											<span v-if="b.TIPO_ACCION == 'INSERT'" class="label label-lg label-light-success label-inline">Creación</span>
											<span v-else-if="b.TIPO_ACCION == 'UPDATE'" class="label label-lg label-light-warning label-inline">Actualización</span>
											<span v-else-if="b.TIPO_ACCION == 'DELETE'" class="label label-lg label-light-danger label-inline">Eliminación</span>
											<span v-else class="label label-lg label-light-primary label-inline">{{b.TIPO_ACCION}}</span>
										</td>
										<td>{{b.TABLA}}</td>
										<td>{{b.ID_REGISTRO}}</td>
										<td>
											<a @click="ver_detalles(b.ID_BITACORA)" class="btn btn-sm btn-light-primary">Ver detalles</a>
										</td>
										<td>{{b.IP_ADDRESS}}</td>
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

<!-- INICIA: Modal para ver detalles -->
<div id="vue-modal-detalles" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Detalles de la acción</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<h6>Información general</h6>
						<table class="table table-sm">
							<tr><td><strong>ID:</strong></td><td>{{detalle_seleccionado.ID_BITACORA}}</td></tr>
							<tr><td><strong>Fecha:</strong></td><td>{{detalle_seleccionado.FECHA_ACCION}}</td></tr>
							<tr><td><strong>Usuario:</strong></td><td>{{detalle_seleccionado.USUARIO}}</td></tr>
							<tr><td><strong>Acción:</strong></td><td>{{detalle_seleccionado.TIPO_ACCION}}</td></tr>
							<tr><td><strong>Tabla:</strong></td><td>{{detalle_seleccionado.TABLA}}</td></tr>
							<tr><td><strong>IP:</strong></td><td>{{detalle_seleccionado.IP_ADDRESS}}</td></tr>
						</table>
					</div>
					<div class="col-md-6">
						<h6>Datos anteriores</h6>
						<pre class="bg-light p-2">{{detalle_seleccionado.DATOS_ANTERIORES}}</pre>
					</div>
				</div>
				<div class="row mt-3">
					<div class="col-12">
						<h6>Datos nuevos</h6>
						<pre class="bg-light p-2">{{detalle_seleccionado.DATOS_NUEVOS}}</pre>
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

<script src="labsin-bitacora.js"></script> 