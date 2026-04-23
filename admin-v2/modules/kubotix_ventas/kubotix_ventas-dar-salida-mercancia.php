<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Dar salida</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<span>  
				Folio: <strong>{{codigo_orden}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  
				Cliente: <strong> {{nombre_cliente}} </strong>			
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  		
				Almacén: <strong>{{nombre_almacen}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  		
				Fecha: <strong>{{fecha_lectura}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<div v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA" class="btn-group dropdown">
				<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					Opciones
				</button>
				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
					<a @click="guardar_detalle()" class="dropdown-item" data-toggle="tooltip"> Finalizar envío </a>
					<a @click="envio_parcial()" class="dropdown-item" data-toggle="tooltip"> Envío parcial </a>
					
				</div>
			</div>
			<button v-else type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2" aria-haspopup="true" aria-expanded="false" @click="guardar_detalle()">Guardar</button>
		</div>
		<!--end::Toolbar-->
	</div>
		
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
            <div class="row">
                <!--begin::Card-->
                <div class="card card-custom pb-4 " style="height: 80vh; width:100%; overflow-y: auto;">
                    <div class="card-header flex-wrap border-0 my-4 mx-4" style="padding: 0.5em; ">
						<div class="pb-5">
							<table id="tabla-productos-entrada" class="table table-separate table-head-custom table-checkable">
								<thead>
								<tr>
										<th style="width: 20%!important;"> PRODUCTO </th>
										<th style="width: 12%;">
											SOLICITADOS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: SOLICITADOS" data-content="Cantidad que el cliente solicitó en el pedido">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 12%;">
											ENVIADOS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: ENVIADOS" data-content="-Cantidad que está enviándose. <br> -El tope máximo de envío es la cantidad solicitada.">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 14%;">
											INCIDENCIAS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: INCIDENCIAS" data-content="Las incidencias son situaciones que surgen cuando el producto no se envía, o se mandará incompleto, etc. <br><br>
													Si el procesamiento está correcto, no debe elegir ninguna incidencia y si desea agregar comentarios aun si la salida se enviará bien, elija la incidencia <strong> PROCESADO CORRECTAMENTE </strong>
												">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 17%;">
											COMENTARIOS
										</th>
										<th v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA" style="width: 17%;">
											MERCANCÍA ENVIADA
										</th>
										<th v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA" style="width: 17%;">
											Acciones											
										</th>
									</tr>
								</thead>
								<tbody>
									<template v-for="(producto, index) in lista_productos">
										<tr role="row" class="odd">
											<td> 
												{{producto.NOMBRE_PRODUCTO}} <br>
												<span class="text-muted">{{producto.SKU}}</span>
											</td>

											<td> 
												{{producto.CANTIDAD_SOLICITADA}} <br>
												<span>En almacen: {{producto.EXISTENCIAS}} </span>
											</td>

											<td>
												<input @click="general_click_inputs" @input="set_cantidad_salida(index, producto.CANTIDAD_ENVIADA, producto.CANTIDAD_PENDIENTE_ENVIO)" type="number" v-model="producto.CANTIDAD_ENVIADA"  min="0" :max="producto.CANTIDAD_PENDIENTE_ENVIO" class="form-control" :disabled="producto.CANTIDAD_PENDIENTE_ENVIO == 0">
											</td>
											<td>
												<select v-model="producto.ID_INCIDENCIA_CATALOGO" class="form-control" :disabled="producto.CANTIDAD_PENDIENTE_ENVIO == 0">
													<option :value="null"> Sin incidencias </option>
													<option v-for="incidencia in catalogo_incidencias" :value="incidencia.ID"> {{incidencia.ID}} - {{incidencia.NOMBRE}}</option>
												</select>
											</td>

											<td>
												<textarea type="text" v-model="producto.COMENTARIOS_INCIDENCIA" v-if="producto.ID_INCIDENCIA_CATALOGO" class="form-control" rows="2" cols="20"></textarea>
												<span v-else> Sin incidencias </span>
											</td>											
											<td v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA" style="text-align:center;">												
												{{producto.ENVIO_TOTAL_MERCANCIA}}
											</td>											
											<td v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA" style="text-align:center;">
												<div class="btn-group dropdown">
													<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
														Opciones
													</button>
													<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
														<a class="dropdown-item" @click="mostrar_modal_historial(producto)">Ver movimientos</a>
														<a class="dropdown-item" @click="show_productos_cobrados(producto.ID_PRODUCTO)">Productos cobrados</a>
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
                <!--end::Card-->
            </div>
		</div>
		<!--end::Container-->
	</div>
    <!--end::Entry-->
</div>

<!-- Modal de productos cobrados efectivamente -->
<div class="modal fade" id="vue-modal-detalles-cobrados" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-money-bill-wave text-primary mr-2"></i>
                    Productos Cobrados
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
			<div class="modal-body">
				<div class="container-fluid">
					<!-- Información del producto -->
					<div class="row mb-5">
						<div class="col-12">
							<div class="card card-custom card-stretch">
								<div class="card-body p-4">
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50 symbol-light-primary mr-4">
											<span class="symbol-label">
												<i class="fas fa-box text-primary font-size-h3"></i>
											</span>
										</div>
										<div class="d-flex flex-column">
											<h4 class="text-dark font-weight-bold mb-1">{{detalle_producto.NOMBRE_PRODUCTO}}</h4>
											<span class="text-muted font-size-sm">SKU: {{detalle_producto.SKU}}</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Detalles de cobro -->
					<div class="row">
						<div class="col-12">
							<div class="card card-custom">
								<div class="card-header">
									<h3 class="card-title">
										<i class="fas fa-chart-line text-primary mr-2"></i>
										Detalles de Cobro
									</h3>
									<div class="card-toolbar">
										<span class="badge badge-primary badge-pill">Información cobrada</span>
									</div>
								</div>
								<div class="card-body p-0">
									<div class="row p-6" v-if="detalle_producto.NOMBRE_PRODUCTO">
										<div class="col-md-6 mb-4">
											<div class="card card-custom card-stretch bg-light-primary">
												<div class="card-body p-4">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-40 symbol-light-primary mr-3">
															<span class="symbol-label">
																<i class="fas fa-user text-primary"></i>
															</span>
														</div>
														<div class="d-flex flex-column">
															<span class="text-dark-75 font-weight-bolder font-size-sm">Cliente</span>
															<span class="text-primary font-weight-bold font-size-h6">{{detalle_producto.NOMBRE_CLIENTE}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-6 mb-4">
											<div class="card card-custom card-stretch bg-light-primary">
												<div class="card-body p-4">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-40 symbol-light-primary mr-3">
															<span class="symbol-label">
																<i class="fas fa-dollar-sign text-primary"></i>
															</span>
														</div>
														<div class="d-flex flex-column">
															<span class="text-dark-75 font-weight-bolder font-size-sm">Monto Total</span>
															<span class="text-primary font-weight-bold font-size-h6">{{formatCurrency(parseFloat(detalle_producto.TOTAL_COBRADO_PRODUCTO))}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-6 mb-4">
											<div class="card card-custom card-stretch bg-light-primary">
												<div class="card-body p-4">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-40 symbol-light-primary mr-3">
															<span class="symbol-label">
																<i class="fas fa-cubes text-primary"></i>
															</span>
														</div>
														<div class="d-flex flex-column">
															<span class="text-dark-75 font-weight-bolder font-size-sm">Piezas Cobradas</span>
															<span class="text-primary font-weight-bold font-size-h6">{{detalle_producto.TOTAL_PIEZAS_COBRADAS}}</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-6 mb-4">
											<div class="card card-custom card-stretch bg-light-primary">
												<div class="card-body p-4">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-40 symbol-light-primary mr-3">
															<span class="symbol-label">
																<i class="fas fa-percentage text-primary"></i>
															</span>
														</div>
														<div class="d-flex flex-column">
															<span class="text-dark-75 font-weight-bolder font-size-sm">Estado</span>
															<span class="badge badge-primary badge-pill">Cobrado</span>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="text-center py-10" v-else>
										<div class="symbol symbol-100 symbol-light-primary mb-5">
											<span class="symbol-label">
												<i class="fas fa-search text-primary font-size-h2"></i>
											</span>
										</div>
										<h4 class="text-dark font-weight-bold mb-2">Sin información</h4>
										<p class="text-muted">No se encontró información de cobro para este producto</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					<i class="fas fa-times mr-2"></i>
					Cerrar
				</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal de historial de movimientos -->
<div class="modal fade" id="vue-modal-historial-movimientos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-history text-primary mr-2"></i>
                    Historial de Movimientos
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
			<div class="modal-body">
				<div class="container-fluid">
					<!-- Información del producto -->
					<div class="row mb-5">
						<div class="col-12">
							<div class="card card-custom card-stretch">
								<div class="card-body p-4">
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50 symbol-light-primary mr-4">
											<span class="symbol-label">
												<i class="fas fa-box text-primary font-size-h3"></i>
											</span>
										</div>
										<div class="d-flex flex-column">
											<h4 class="text-dark font-weight-bold mb-1">{{historial_producto.NOMBRE_PRODUCTO}}</h4>
											<span class="text-muted font-size-sm">SKU: {{historial_producto.SKU}}</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Lista de movimientos -->
					<div class="row">
						<div class="col-12">
							<div class="card card-custom">
								<div class="card-header">
									<h3 class="card-title">
										<i class="fas fa-list-ul text-primary mr-2"></i>
										Movimientos Registrados
									</h3>
									<div class="card-toolbar">
										<span class="badge badge-primary badge-pill">{{historial_movimientos.length}} movimientos</span>
									</div>
								</div>
								<div class="card-body p-0">
									<div class="timeline timeline-1 mt-3" v-if="historial_movimientos.length > 0" style="margin-left: 20px;">
										<div class="timeline-item align-items-start" v-for="(movimiento, index) in historial_movimientos" :key="index">
											<div class="timeline-label font-weight-bolder text-dark-75 font-size-lg" style="min-width: 120px; padding-right: 20px;">
												{{formatDate(movimiento.FECHA_MOVIMIENTO)}}
											</div>
											<div class="timeline-badge">
												<i class="fa fa-genderless text-primary icon-xl"></i>
											</div>
											<div class="timeline-content text-muted font-weight-normal font-size-lg">
												<div class="card card-custom card-stretch">
													<div class="card-body p-4">
														<div class="row">
															<div class="col-md-2">
																<div class="d-flex flex-column text-center">
																	<span class="text-dark-75 font-weight-bolder font-size-sm">Cantidad</span>
																	<span class="text-primary font-weight-bold font-size-h6">{{movimiento.MERCANCIA_ENVIADA}}</span>
																</div>
															</div>
															<div class="col-md-2">
																<div class="d-flex flex-column text-center">
																	<span class="text-dark-75 font-weight-bolder font-size-sm">Tipo</span>
																	<span class="badge badge-light-primary badge-pill">{{movimiento.TIPO_MOVIMIENTO}}</span>
																</div>
															</div>
															<div class="col-md-3">
																<div class="d-flex flex-column text-center">
																	<span class="text-dark-75 font-weight-bolder font-size-sm">Usuario</span>
																	<span class="text-primary font-weight-bold">{{movimiento.NOMBRE || 'N/A'}}</span>
																</div>
															</div>
															<div class="col-md-3">
																<div class="d-flex flex-column text-center">
																	<span class="text-dark-75 font-weight-bolder font-size-sm">Hora</span>
																	<span class="text-muted">{{formatTime(movimiento.FECHA_MOVIMIENTO)}}</span>
																</div>
															</div>
														</div>
														<div class="row mt-3" v-if="movimiento.COMENTARIOS">
															<div class="col-12">
																<div class="d-flex flex-column text-center">
																	<span class="text-dark-75 font-weight-bolder font-size-sm mb-1">Comentarios</span>
																	<div class="bg-light-primary rounded p-3">
																		<i class="fas fa-comment text-primary mr-2"></i>
																		<span class="text-dark-75">{{movimiento.COMENTARIOS}}</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="text-center py-10" v-else>
										<div class="symbol symbol-100 symbol-light-primary mb-5">
											<span class="symbol-label">
												<i class="fas fa-inbox text-primary font-size-h2"></i>
											</span>
										</div>
										<h4 class="text-dark font-weight-bold mb-2">Sin movimientos</h4>
										<p class="text-muted">Este producto no tiene movimientos registrados en la bitácora</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					<i class="fas fa-times mr-2"></i>
					Cerrar
				</button>
			</div>
		</div>
	</div>
</div>
<!-- Recibe por método POST la orden de entrada (medida de seguridad) -->
<script>
  var global_id_orden_salida = '<?= $_POST['id_orden_salida'] ?? '' ?>';
</script>