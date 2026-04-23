<!-- INICIA: Subheader de la vista -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark my-2">Detalle de orden de venta</h6>
			<div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
			<div class="d-flex align-items-center">
				<span id="kt_subheader_total" class="text-dark-50 font-weight-bold">
					{{total_de_resultados}} {{total_de_resultados == 1 ? 'persona' : 'personas'}}
				</span>
			</div>
		</div>
		<div class="d-flex align-items-center">
			<a href="?view=dhonor_ventas-ordenes-ventas" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base">
				Volver a órdenes
			</a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-content" class="content flex-column-fluid pt-2" v-cloak>
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-3 pr-3">
				<div v-if="id_orden" class="card card-custom card-body" style="height: 74vh;">
					<div class="flex-grow-1">
						<h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{orden.FOLIO_ORDEN || 'Sin datos'}}</h1>
						<div class="d-flex align-self-center justify-content-center align-items-center">
							<div :class="'label label-lg font-weight-bold label-inline ' + obtener_clase_estado(orden.ESTADO_ORDEN)" style="width: 150px;">{{orden.ESTADO_ORDEN || 'PLANIFICADO'}}</div>
						</div>
						<hr>
						<p><b>Cliente: </b>{{orden.NOMBRE_CLIENTE || 'Sin datos'}}</p>
						<p class="small text-muted">Folio: {{orden.FOLIO_CLIENTE || 'Sin folio'}}</p>
						<p><b>Almacén: </b>{{orden.NOMBRE_ALMACEN || 'Sin datos'}}</p>
						<p><b>Fecha orden: </b>{{formatear_fecha_segura(orden.FECHA_ORDEN) || 'Sin datos'}}</p>
						<hr>
						<p v-if="orden.FECHA_EVENTO"><b>Fecha evento: </b><span class="text-info">{{formatear_fecha_segura(orden.FECHA_EVENTO)}}</span></p>
						<p v-else><b>Fecha evento: </b><span class="text-muted">Sin programar</span></p>
						<p v-if="orden.FECHA_PROMESA"><b>Fecha promesa: </b><span class="text-success">{{formatear_fecha_segura(orden.FECHA_PROMESA)}}</span></p>
						<p v-else><b>Fecha promesa: </b><span class="text-muted">No definida</span></p>
						<p v-if="orden.FECHA_BRINDIS"><b>Fecha brindis: </b><span class="text-primary">{{formatear_fecha_segura(orden.FECHA_BRINDIS)}}</span></p>
						<p v-else><b>Fecha brindis: </b><span class="text-muted">No definida</span></p>
						<hr>
						<h5 class="d-flex align-self-center justify-content-center align-items-center">Observaciones</h5>
						<br>
						<p v-if="orden.OBSERVACIONES" class="card p-2 mt-3" style="white-space: pre-line;">{{orden.OBSERVACIONES}}</p>
						<p v-else class="d-flex align-self-center justify-content-center align-items-center text-muted">Sin observaciones</p>
					</div>
					<div class="mt-2">
						<div class="text-gray font-weight-light mb-0">
							<p class="mb-0">Fecha de creación: {{orden.FECHA_CREACION || 'Sin datos'}}</p>
							<p class="mb-0">Ultima actualización: {{orden.FECHA_ACTUALIZACION || 'Sin datos'}}</p>
						</div>
					</div>
				</div>
				<div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 74vh;">
					<div>
						<h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrió un error al obtener la orden</h3>
						<h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
					</div>
				</div>
			</div>
			<div class="col-sm-9 pl-3 h-100">
				<div v-if="id_orden" class="card card-custom" style="height: 74vh;">
					<div class="card-header card-header-tabs-line" style="min-height: fit-content;">
						<div class="card-toolbar" style="height: fit-content;">
							<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
								<li class="nav-item mr-3">
									<button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab">
										<span class="nav-text font-size-lg">Todas las personas</span>
									</button>
								</li>
							</ul>
						</div>
					</div>
					<div class="table-responsive px-5 flex-grow-1">
						<table class="table table-head-custom">
							<thead>
								<tr class="align-middle text-center">
									<th class="align-middle" style="width: 30px;"></th>
									<th class="align-middle" style="width: 120px;">Folio persona</th>
									<th class="align-middle" style="width: 250px;">Nombre completo</th>
									<th>Teléfono</th>
									<th>Producto</th>
									<th>Cantidad</th>
									<th>Precio</th>
									<th>Subtotal</th>
									<th>Estado</th>
									<th>Entregas</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="detalles.length > 0">
									<template v-for="detalle in detalles">
										<tr :key="detalle.ID_DETALLE_ORDEN" @click="toggle_fila(detalle.ID_DETALLE_ORDEN)" style="cursor: pointer;" class="hover-primary">
											<td class="text-center">
												<i :class="esta_expandida(detalle.ID_DETALLE_ORDEN) ? 'fa fa-chevron-down' : 'fa fa-chevron-right'" class="text-primary"></i>
											</td>
											<td class="text-center">{{detalle.FOLIO_PERSONA || '-'}}</td>
											<td>
												<div class="font-weight-bold">{{detalle.NOMBRE_COMPLETO}}</div>
												<small v-if="detalle.RELACION_CLIENTE" class="text-muted">{{detalle.RELACION_CLIENTE}}</small>
											</td>
											<td>
												<span v-if="detalle.TELEFONO_PERSONA" class="badge badge-light-primary">{{detalle.TELEFONO_PERSONA}}</span>
												<span v-else class="text-muted">-</span>
											</td>
											<td>
												<div>{{detalle.NOMBRE_PRODUCTO}}</div>
												<small class="text-muted">{{detalle.SKU}}</small>
											</td>
											<td class="text-center">{{detalle.CANTIDAD}}</td>
											<td class="text-center">
												<div>
													<span class="d-block font-weight-bold">Unitario: ${{parseFloat(detalle.PRECIO_UNITARIO || 0).toFixed(2)}}</span>
													<span class="d-block text-muted">Adicional: ${{parseFloat(detalle.PRECIO_ADICIONAL || 0).toFixed(2)}}</span>
												</div>
											</td>
											<td class="text-center">${{parseFloat(detalle.SUBTOTAL).toFixed(2)}}</td>
											<td class="text-center">
												<span :class="'badge ' + obtener_estado_entrega(detalle).clase">
													{{obtener_estado_entrega(detalle).texto}}
												</span>
											</td>
											<td class="text-center">
												<div class="d-flex flex-column">
													<small class="text-success">
														<i class="fas fa-check-circle mr-1"></i>
														Entregado: {{formatear_cantidad(detalle.cantidad_entregada)}}
													</small>
													<small class="text-warning" v-if="detalle.cantidad_pendiente_entregar > 0">
														<i class="fas fa-clock mr-1"></i>
														Pendiente: {{formatear_cantidad(detalle.cantidad_pendiente_entregar)}}
													</small>
													<small class="text-info">
														<i class="fas fa-hammer mr-1"></i>
														Fabricado: {{formatear_cantidad(detalle.cantidad_fabricada)}}
													</small>
												</div>
											</td>
										</tr>
										<tr v-if="esta_expandida(detalle.ID_DETALLE_ORDEN)" :key="'detalle-' + detalle.ID_DETALLE_ORDEN" class="bg-light-primary">
											<td colspan="10" class="p-0">
												<div class="p-5">
													<div class="row">
														<div class="col-md-6">
															<h6 class="text-primary font-weight-bold mb-3">Información del producto</h6>
															<div class="d-flex justify-content-start mb-2">
																<span class="font-weight-bold">Talla:&nbsp;</span>
																<span>{{detalle.TALLA || '-'}}</span>
															</div>
															<div class="d-flex justify-content-start mb-3">
																<span class="font-weight-bold">Color:&nbsp;</span>
																<span>{{detalle.COLOR || '-'}}</span>
															</div>
															<h6 class="text-primary font-weight-bold mb-3 mt-4">Medidas</h6>
															<div class="d-flex justify-content-start mb-2">
																<span class="font-weight-bold">Busto:&nbsp;</span>
																<span>{{detalle.MEDIDA_BUSTO ? detalle.MEDIDA_BUSTO + ' cm' : '-'}}</span>
															</div>
															<div class="d-flex justify-content-start mb-2">
																<span class="font-weight-bold">Cintura:&nbsp;</span>
																<span>{{detalle.MEDIDA_CINTURA ? detalle.MEDIDA_CINTURA + ' cm' : '-'}}</span>
															</div>
															<div class="d-flex justify-content-start mb-2">
																<span class="font-weight-bold">Cadera:&nbsp;</span>
																<span>{{detalle.MEDIDA_CADERA ? detalle.MEDIDA_CADERA + ' cm' : '-'}}</span>
															</div>
															<div class="d-flex justify-content-start mb-2">
																<span class="font-weight-bold">Altura:&nbsp;</span>
																<span>{{detalle.MEDIDA_ALTURA ? detalle.MEDIDA_ALTURA + ' cm' : '-'}}</span>
															</div>
														</div>
														<div class="col-md-6">
															<h6 class="text-primary font-weight-bold mb-3">Detalles adicionales</h6>
															<div class="mb-3">
																<span class="font-weight-bold d-block mb-1">Especificaciones:</span>
																<p v-if="detalle.ESPECIFICACIONES" class="mb-0 text-muted">{{detalle.ESPECIFICACIONES}}</p>
																<span v-else class="text-muted">-</span>
															</div>
															<div class="mb-3">
																<span class="font-weight-bold d-block mb-1">Detalles especiales:</span>
																<p v-if="detalle.DETALLES_ESPECIALES" class="mb-0 text-muted">{{detalle.DETALLES_ESPECIALES}}</p>
																<span v-else class="text-muted">-</span>
															</div>
															<div>
																<span class="font-weight-bold d-block mb-1">Observaciones:</span>
																<p v-if="detalle.OBSERVACIONES" class="mb-0 text-muted">{{detalle.OBSERVACIONES}}</p>
																<span v-else class="text-muted">-</span>
															</div>
														</div>
													</div>
												</div>
											</td>
										</tr>
									</template>
								</template>
								<template v-else>
									<tr>
										<td colspan="10" class="text-center pt-20">
											<h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
					</div>
				</div>
				<div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 74vh;">
					<div>
						<h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrió un error al obtener los detalles de la orden</h3>
						<h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Cuerpo de la vista -->
<script>
	var global_id_orden = '<?= $_REQUEST['id_orden'] ?? '' ?>';
</script>

