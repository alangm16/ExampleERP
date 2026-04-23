<script src="https://unpkg.com/dexie@3.2.4/dist/dexie.min.js"></script>

<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-1">
            <h6 class="text-dark mt-2 mb-2 mr-5">Ventas por sincronizar</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center mr-3">
				<div class="input-group input-group-sm" style="width: 150px;">
					<input type="date" v-model="fecha_inicial" class="form-control" placeholder="Fecha inicial">
				</div>
				<span class="mx-2 text-muted">-</span>
				<div class="input-group input-group-sm" style="width: 150px;">
					<input type="date" v-model="fecha_final" class="form-control" placeholder="Fecha final">
				</div>
				<select v-model="tipo_pago" class="form-control form-control-sm ml-2" style="width: 150px;">
					<option value="">Todos los tipos</option>
					<option value="EFECTIVO">Efectivo</option>
					<option value="TARJETA">Tarjeta</option>
					<option value="TRANSFERENCIA">Transferencia</option>
				</select>
				<button @click="aplicar_filtros" class="btn btn-primary btn-sm ml-2" style="cursor: pointer;">
					Buscar
				</button>
				<button @click="limpiar_filtros" class="btn btn-light-primary btn-sm ml-2" style="cursor: pointer;">
					Limpiar
				</button>
			</div>
			<span v-if="total_ventas_filtradas > 0" id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
				{{ total_ventas_filtradas }} de {{ total_ventas_pendientes }} venta(s)
			</span>
			<span v-else-if="total_ventas_pendientes > 0" id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
				0 de {{ total_ventas_pendientes }} venta(s)
			</span>
			<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
				Sin ventas pendientes
			</span>
			<button @click="exportar_excel()" :disabled="total_ventas_filtradas === 0" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-5" contenteditable="false" style="cursor: pointer;">
				Exportar
			</button>
			<button @click="actualizar_ventas()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">
				Actualizar
			</button>
			<button @click="sincronizar_todas()" :disabled="sincronizando || total_ventas_pendientes === 0" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">
				{{ sincronizando ? 'Sincronizando...' : 'Sincronizar todas' }}
			</button>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid" v-cloak>
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
				</div>
				<div class="card-body table-responsive">
					<table class="table table-separate table-head-custom table-checkable" id="datatable-ventas-pendientes">
							<thead>
								<tr>
									<th>ID</th>
									<th>UUID SYNC</th>
									<th>ALMACÉN</th>
									<th>FECHA</th>
									<th>ENDPOINT</th>
									<th>PRODUCTOS</th>
									<th>TOTAL</th>
									<th>ESTADO CONEXIÓN</th>
									<th>ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="ventas_pendientes.length > 0">
									<tr v-for="venta in ventas_pendientes" :key="venta.id">
										<td>
											{{ venta.id }}
										</td>
										<td>
											<span class="text-muted font-size-sm">{{ venta.UUID_SYNC || 'N/A' }}</span>
										</td>
										<td>
											{{ venta.ID_ALMACEN }}
										</td>
										<td>
											{{ formatear_fecha(venta.FECHA) }}
										</td>
										<td>
											<span class="label label-inline label-light-info">{{ venta.ENDPOINT }}</span>
										</td>
										<td>
											<span class="text-dark-75">{{ obtener_cantidad_productos(venta.PAYLOAD) }} producto(s)</span>
										</td>
										<td>
											<span class="font-weight-bold">${{ obtener_total_venta(venta.PAYLOAD) }}</span>
										</td>
										<td>
											<span class="d-inline-block rounded-circle mr-2" :style="{ width: '10px', height: '10px', backgroundColor: estado_conexion ? '#28a745' : '#dc3545' }"></span>
											<span class="text-muted font-size-sm">{{ estado_conexion ? 'En línea' : 'Sin conexión' }}</span>
										</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_detalles(venta)">Ver detalles</a>
													<a class="dropdown-item" @click="sincronizar_venta(venta)" :class="{'disabled-link': !estado_conexion}">Sincronizar</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item text-danger" @click="eliminar_venta(venta)">Eliminar</a>
												</div>
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="9" class="text-center">
											<h2 class="text-dark-50 my-5"><i class="fa fa-info-circle"></i> No hay ventas pendientes de sincronización.</h2>
										</td>
									</tr>
								</template>
							</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="vue-modal-detalles" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Detalles de venta pendiente</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="card card-custom mb-5">
					<div class="card-header">
						<div class="card-title">
							<h4 class="card-label">Información general</h4>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group mb-4">
									<label class="font-weight-bold text-dark-75">ID venta:</label>
									<p class="mb-0">{{ venta_seleccionada.id }}</p>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group mb-4">
									<label class="font-weight-bold text-dark-75">Almacén:</label>
									<p class="mb-0">{{ venta_seleccionada.ID_ALMACEN }}</p>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group mb-4">
									<label class="font-weight-bold text-dark-75">Fecha:</label>
									<p class="mb-0">{{ formatear_fecha(venta_seleccionada.FECHA) }}</p>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group mb-4">
									<label class="font-weight-bold text-dark-75">Endpoint:</label>
									<p class="mb-0"><span class="label label-inline label-light-info">{{ venta_seleccionada.ENDPOINT }}</span></p>
								</div>
							</div>
						</div>
						<div class="form-group mb-0">
							<label class="font-weight-bold text-dark-75">UUID SYNC:</label>
							<p class="mb-0 text-muted font-size-sm">{{ venta_seleccionada.UUID_SYNC || 'N/A' }}</p>
						</div>
					</div>
				</div>

				<div class="card card-custom mb-5" v-if="venta_seleccionada.PAYLOAD && venta_seleccionada.PAYLOAD.PRODUCTOS && venta_seleccionada.PAYLOAD.PRODUCTOS.length > 0">
					<div class="card-header">
						<div class="card-title">
							<h4 class="card-label">Detalle del ticket</h4>
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-sm table-bordered">
								<thead class="thead-light">
									<tr>
										<th>Producto</th>
										<th>SKU</th>
										<th class="text-center">Cantidad</th>
										<th class="text-right">Precio unitario</th>
										<th class="text-right">Subtotal</th>
									</tr>
								</thead>
								<tbody>
									<tr v-for="(producto, index) in venta_seleccionada.PAYLOAD.PRODUCTOS" :key="index">
										<td>{{ producto.NOMBRE_PRODUCTO || 'N/A' }}</td>
										<td><span class="text-muted font-size-sm">{{ producto.SKU || 'N/A' }}</span></td>
										<td class="text-center">{{ producto.CANTIDAD || 0 }}</td>
										<td class="text-right">${{ parseFloat(producto.PRECIO_VENTA || 0).toFixed(2) }}</td>
										<td class="text-right">${{ (parseFloat(producto.PRECIO_VENTA || 0) * parseFloat(producto.CANTIDAD || 0)).toFixed(2) }}</td>
									</tr>
								</tbody>
								<tfoot class="thead-light">
									<tr>
										<td colspan="3" class="text-right font-weight-bold">Subtotal:</td>
										<td colspan="2" class="text-right font-weight-bold">${{ obtener_subtotal(venta_seleccionada.PAYLOAD) }}</td>
									</tr>
									<tr v-if="parseFloat(obtener_descuento(venta_seleccionada.PAYLOAD)) > 0">
										<td colspan="3" class="text-right font-weight-bold text-danger">Descuento:</td>
										<td colspan="2" class="text-right font-weight-bold text-danger">-${{ obtener_descuento(venta_seleccionada.PAYLOAD) }}</td>
									</tr>
									<tr>
										<td colspan="3" class="text-right font-weight-bold" style="font-size: 1.1em;">Total:</td>
										<td colspan="2" class="text-right font-weight-bold" style="font-size: 1.1em;">${{ obtener_total_venta(venta_seleccionada.PAYLOAD) }}</td>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
				<div class="card card-custom mb-5" v-else-if="venta_seleccionada.PAYLOAD">
					<div class="card-body">
						<p class="text-center text-muted py-5">No hay productos en esta venta</p>
					</div>
				</div>

				<div class="card card-custom mb-5" v-if="venta_seleccionada.PAYLOAD">
					<div class="card-header">
						<div class="card-title">
							<h4 class="card-label">Información de pago</h4>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group mb-4">
									<label class="font-weight-bold text-dark-75">Tipo de pago:</label>
									<p class="mb-0">
										<span class="label label-inline" :class="{'label-primary': venta_seleccionada.PAYLOAD.TIPO_PAGO === 'EFECTIVO', 'label-info': venta_seleccionada.PAYLOAD.TIPO_PAGO === 'TARJETA', 'label-success': venta_seleccionada.PAYLOAD.TIPO_PAGO === 'TRANSFERENCIA'}">
											{{ venta_seleccionada.PAYLOAD.TIPO_PAGO || 'N/A' }}
										</span>
									</p>
								</div>
							</div>
							<div class="col-md-6" v-if="venta_seleccionada.PAYLOAD.DESCRIPCION_TIPO_PAGO">
								<div class="form-group mb-4">
									<label class="font-weight-bold text-dark-75">Descripción:</label>
									<p class="mb-0">{{ venta_seleccionada.PAYLOAD.DESCRIPCION_TIPO_PAGO }}</p>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group mb-4">
									<label class="font-weight-bold text-dark-75">Monto recibido:</label>
									<p class="mb-0 font-weight-bold">${{ parseFloat(venta_seleccionada.PAYLOAD.RECIBIDO || 0).toFixed(2) }}</p>
								</div>
							</div>
							<div class="col-md-6" v-if="venta_seleccionada.PAYLOAD.TIPO_PAGO === 'EFECTIVO' && venta_seleccionada.PAYLOAD.RECIBIDO">
								<div class="form-group mb-4">
									<label class="font-weight-bold text-dark-75">Cambio:</label>
									<p class="mb-0 font-weight-bold text-success">${{ (parseFloat(venta_seleccionada.PAYLOAD.RECIBIDO || 0) - parseFloat(obtener_total_venta(venta_seleccionada.PAYLOAD))).toFixed(2) }}</p>
								</div>
							</div>
						</div>
						<div class="row" v-if="venta_seleccionada.PAYLOAD.FOLIO_VOUCHER">
							<div class="col-md-6">
								<div class="form-group mb-0">
									<label class="font-weight-bold text-dark-75">Folio voucher:</label>
									<p class="mb-0">{{ venta_seleccionada.PAYLOAD.FOLIO_VOUCHER }}</p>
								</div>
							</div>
						</div>
						<div class="row" v-if="venta_seleccionada.PAYLOAD.TRANSFERENCIA">
							<div class="col-12">
								<div class="separator separator-dashed my-4"></div>
								<h5 class="font-weight-bold mb-4">Datos de transferencia</h5>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group mb-3">
											<label class="font-weight-bold text-dark-75">Cuenta destino:</label>
											<p class="mb-0">{{ venta_seleccionada.PAYLOAD.TRANSFERENCIA.ID_CUENTA_DESTINO }}</p>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group mb-3">
											<label class="font-weight-bold text-dark-75">Nombre emisor:</label>
											<p class="mb-0">{{ venta_seleccionada.PAYLOAD.TRANSFERENCIA.NOMBRE_EMISOR }}</p>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group mb-3">
											<label class="font-weight-bold text-dark-75">CLABE emisor:</label>
											<p class="mb-0">{{ venta_seleccionada.PAYLOAD.TRANSFERENCIA.CLABE_EMISOR }}</p>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group mb-3">
											<label class="font-weight-bold text-dark-75">Clave de rastreo:</label>
											<p class="mb-0">{{ venta_seleccionada.PAYLOAD.TRANSFERENCIA.CLAVE_RASTREO }}</p>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group mb-3">
											<label class="font-weight-bold text-dark-75">Concepto:</label>
											<p class="mb-0">{{ venta_seleccionada.PAYLOAD.TRANSFERENCIA.CONCEPTO }}</p>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group mb-0">
											<label class="font-weight-bold text-dark-75">Referencia numérica:</label>
											<p class="mb-0">{{ venta_seleccionada.PAYLOAD.TRANSFERENCIA.REFERENCIA_NUMERICA }}</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="card card-custom">
					<div class="card-header">
						<div class="card-title">
							<h4 class="card-label">Payload completo (JSON)</h4>
						</div>
					</div>
					<div class="card-body">
						<pre class="bg-light p-4" style="max-height: 400px; overflow-y: auto; font-size: 12px; margin: 0;">{{ JSON.stringify(venta_seleccionada.PAYLOAD, null, 2) }}</pre>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>

<div style="display: none;" id="tabla-excel-ventas-pendientes">
	<table id="tabla-exportar-excel">
		<thead>
			<tr>
				<th>ID</th>
				<th>UUID SYNC</th>
				<th>Almacén</th>
				<th>Fecha</th>
				<th>Endpoint</th>
				<th>Producto</th>
				<th>SKU</th>
				<th>Cantidad</th>
				<th>Precio unitario</th>
				<th>Subtotal producto</th>
				<th>Tipo de pago</th>
				<th>Monto recibido</th>
				<th>Total venta</th>
			</tr>
		</thead>
		<tbody>
			<template v-for="venta in ventas_pendientes">
				<template v-for="(producto, index) in obtener_productos_venta(venta)">
					<tr>
						<td v-if="index === 0" :rowspan="obtener_cantidad_productos(venta.PAYLOAD)">{{ venta.id }}</td>
						<td v-if="index === 0" :rowspan="obtener_cantidad_productos(venta.PAYLOAD)">{{ venta.UUID_SYNC || 'N/A' }}</td>
						<td v-if="index === 0" :rowspan="obtener_cantidad_productos(venta.PAYLOAD)">{{ venta.ID_ALMACEN }}</td>
						<td v-if="index === 0" :rowspan="obtener_cantidad_productos(venta.PAYLOAD)">{{ formatear_fecha(venta.FECHA) }}</td>
						<td v-if="index === 0" :rowspan="obtener_cantidad_productos(venta.PAYLOAD)">{{ venta.ENDPOINT }}</td>
						<td>{{ producto.NOMBRE_PRODUCTO || 'N/A' }}</td>
						<td>{{ producto.SKU || 'N/A' }}</td>
						<td>{{ producto.CANTIDAD || 0 }}</td>
						<td>${{ parseFloat(producto.PRECIO_VENTA || 0).toFixed(2) }}</td>
						<td>${{ (parseFloat(producto.PRECIO_VENTA || 0) * parseFloat(producto.CANTIDAD || 0)).toFixed(2) }}</td>
						<td v-if="index === 0" :rowspan="obtener_cantidad_productos(venta.PAYLOAD)">{{ obtener_tipo_pago(venta.PAYLOAD) }}</td>
						<td v-if="index === 0" :rowspan="obtener_cantidad_productos(venta.PAYLOAD)">${{ parseFloat(obtener_recibido(venta.PAYLOAD)).toFixed(2) }}</td>
						<td v-if="index === 0" :rowspan="obtener_cantidad_productos(venta.PAYLOAD)">${{ obtener_total_venta(venta.PAYLOAD) }}</td>
					</tr>
				</template>
			</template>
		</tbody>
	</table>
</div>

