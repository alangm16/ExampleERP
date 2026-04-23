<!-- INICIA: Subheader de la vista -->
<div id="vue-app" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Nota de venta</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input v-model="busqueda" @keyup.enter="buscar_ordenes_venta" type="text" placeholder="Buscar ordenes de venta" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<div class="d-flex align-items-center ml-3">
					<input type="date" v-model="fecha_inicio" class="form-control form-control-sm" style="width:140px" placeholder="Inicio">
					<span class="mx-2">-</span>
					<input type="date" v-model="fecha_fin" class="form-control form-control-sm" style="width:140px" placeholder="Fin">
				</div>
				<a @click="buscar_ordenes_venta" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> 
					Buscar 
				</a>
				<a @click="limpiar_busqueda" v-if="busqueda || fecha_inicio || fecha_fin" class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-2" contenteditable="false" style="cursor: pointer;"> 
					Limpiar 
				</a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
				{{total_de_resultados}} resultados
			</span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="ver_reporte_insumos()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                <i class="fas fa-file-pdf mr-2"></i>Reporte de insumos
            </a>
			<a @click="reportes_notas_venta()" class="btn btn-light-success font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                <i class="fa fa-file-excel"></i> Reportes
            </a>
			<a @click="nueva_orden()" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                Nueva nota
            </a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;" v-cloak>
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table id="datatable-ordenes-venta" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
                                    <th>ID</th>
									<th>Folio Orden</th>
									<th>Almacén</th>
									<th>Cliente</th>
									<th>Fecha Orden</th>
									<th>Fecha Evento</th>
									<th>Fecha Promesa</th>
									<th>Fecha Brindis</th>
									<th>Estado</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="ordenes_venta.length > 0">
									<template v-for="o in ordenes_venta">
										<tr role="row" class="odd">
											<td>
												{{o.ID_ORDEN_VENTA}}
											</td>
											<td>
												<span class="font-weight-bold text-primary">{{o.FOLIO_ORDEN}}</span>
											</td>
											<td>
												{{o.NOMBRE_ALMACEN}}
											</td>
											<td>
												<div>
													<div class="font-weight-bold">{{o.NOMBRE_CLIENTE}}</div>
													<small class="text-muted">{{o.FOLIO_CLIENTE}}</small>
												</div>
											</td>
											<td>
												{{formatear_fecha_segura(o.FECHA_ORDEN)}}
											</td>
											<td>
												<span v-if="o.FECHA_EVENTO" class="text-info">{{formatear_fecha_segura(o.FECHA_EVENTO)}}</span>
												<span v-else class="text-muted">-</span>
											</td>
											<td>
												<span v-if="o.FECHA_PROMESA" class="text-success">{{formatear_fecha_segura(o.FECHA_PROMESA)}}</span>
												<span v-else class="text-muted">-</span>
											</td>
											<td>
												<span v-if="o.FECHA_BRINDIS" class="text-primary">{{formatear_fecha_segura(o.FECHA_BRINDIS)}}</span>
												<span v-else class="text-muted">-</span>
											</td>
											<td>
												<span></i>
													{{o.ESTADO_ORDEN}}
												</span>
											</td>
											<td>
												<div class="btn-group dropdown">
													<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-light-primary dropdown-toggle"> Opciones </button>
													<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
														<a class="dropdown-item" @click="ver_detalles(o.ID_ORDEN_VENTA);"><i class="fas fa-eye mr-2 text-primary"></i> Ver detalles</a>
														<a class="dropdown-item" @click="imprimir_orden(o.ID_ORDEN_VENTA, o.FOLIO_ORDEN);"><i class="fas fa-print mr-2 text-primary"></i> Imprimir nota</a>
														<a class="dropdown-item" @click="show_modal_editar(o.ID_ORDEN_VENTA);"><i class="fas fa-edit mr-2 text-warning"></i> Editar</a>
														<a class="dropdown-item" @click="ver_reporte_insumos_orden(o.ID_ORDEN_VENTA);"><i class="fas fa-file-pdf mr-2 text-danger"></i> Reporte de insumos</a>
														<div class="dropdown-divider"></div>
														<template v-if="o.ESTADO_ORDEN === 'PLANIFICADO'">
															<a class="dropdown-item" @click="mostrar_modal_confirmar_orden(o.ID_ORDEN_VENTA)"><i class="fas fa-check mr-2 text-info"></i> Confirmar orden</a>
															<a class="dropdown-item text-danger" @click="mostrar_modal_cancelar_orden(o.ID_ORDEN_VENTA)"><i class="fas fa-times mr-2"></i> Cancelar orden</a>
														</template>
														<template v-else-if="o.ESTADO_ORDEN === 'CONFIRMADO'">
															<a class="dropdown-item" @click="mostrar_modal_marcar_fabricada(o.ID_ORDEN_VENTA)"><i class="fas fa-hammer mr-2 text-primary"></i> Marcar como fabricada</a>
															<a class="dropdown-item text-danger" @click="mostrar_modal_cancelar_orden(o.ID_ORDEN_VENTA)"><i class="fas fa-times mr-2"></i> Cancelar orden</a>
														</template>
														<template v-else-if="o.ESTADO_ORDEN === 'FABRICADA'">
															<a class="dropdown-item" @click="gestionar_entregas(o.ID_ORDEN_VENTA)"><i class="fas fa-truck mr-2 text-primary"></i> Gestionar entregas</a>
															<!-- <a class="dropdown-item" @click="mostrar_modal_marcar_entregada(o.ID_ORDEN_VENTA)"><i class="fas fa-box-open mr-2 text-success"></i> Marcar como entregada</a> -->
															<a class="dropdown-item text-danger" @click="mostrar_modal_cancelar_orden(o.ID_ORDEN_VENTA)"><i class="fas fa-times mr-2"></i> Cancelar orden</a>
														</template>
														<template v-else-if="o.ESTADO_ORDEN === 'ENTREGADO'">
															<a class="dropdown-item disabled text-muted"><i class="fas fa-check-circle mr-2"></i> Orden completada</a>
														</template>
														<template v-else-if="o.ESTADO_ORDEN === 'CANCELADO'">
															<a class="dropdown-item disabled text-muted"><i class="fas fa-times-circle mr-2"></i> Orden cancelada</a>
														</template>
														<!-- <div class="dropdown-divider"></div>
														<a class="dropdown-item text-danger" @click="eliminar_registro(o.ID_ORDEN_VENTA)"><i class="fas fa-trash mr-2"></i> Eliminar</a> -->
													</div>
												</div>
											</td>
										</tr>
									</template>
								</template>
								<template v-else>
									<tr>
										<td colspan="10" class="text-center py-5">
											<div class="text-muted">
												<i class="fas fa-shopping-cart fa-3x mb-3"></i>
												<h5 class="text-muted">No hay órdenes de venta registradas</h5>
												<p class="text-muted">Haz clic en "Nueva orden" para crear tu primera orden de venta</p>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap">
								<div class="d-flex align-items-center">
									<span class="text-muted mr-3">Mostrar:</span>
									<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" style="width: 80px;">
										<option v-for="(cantidad, index) in cantidades_registros" :value="cantidad">{{ cantidad }}</option>
									</select>
									<span class="text-muted ml-2">registros</span>
								</div>
								<div class="d-flex flex-wrap py-2 mr-3">
									<a @click="ir_primera_pagina" :class="{'disabled': pagina_actual == 1}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="ir_pagina_anterior" :class="{'disabled': pagina_actual == 1}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior 
									</a>
									<span class="text-muted ml-20 mr-20 mt-5">Página {{pagina_actual}} de {{total_de_paginas}}</span>
									<a @click="ir_pagina_siguiente" :class="{'disabled': pagina_actual == total_de_paginas}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;"> 
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="ir_ultima_pagina" :class="{'disabled': pagina_actual == total_de_paginas}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-double-arrow-next icon-xs"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Cuerpo de la vista -->

<!-- INICIA: Modal para editar e insertar órdenes de venta -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nueva orden de venta</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label> Folio orden <span class="text-danger">*</span></label>
							<input v-model="FOLIO_ORDEN" type="text" placeholder="Se genera automáticamente" class="form-control" disabled>
							<span class="form-text text-muted">El folio se genera automáticamente con formato ORD-YYYY-NNNN</span>
							<span class="form-text text-muted">Máximo 20 caracteres alfanuméricos</span>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label> Almacén <span class="text-danger">*</span></label>
							<select v-model="ID_ALMACEN" class="form-control" disabled>
								<option value="">Seleccionar almacén</option>
								<option v-for="almacen in almacenes" :key="almacen.ID_ALMACEN" :value="almacen.ID_ALMACEN">
									{{almacen.NOMBRE}}
								</option>
							</select>
							<span class="form-text text-muted">No se puede editar el almacen</span>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label> Cliente <span class="text-danger">*</span></label>
							<select v-model="ID_CLIENTE" class="form-control">
								<option value="">Seleccionar cliente</option>
								<option v-for="cliente in clientes" :key="cliente.ID_CLIENTE" :value="cliente.ID_CLIENTE">
									{{cliente.FOLIO_CLIENTE}} - {{cliente.NOMBRE_CLIENTE}}
								</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Fecha orden <span class="text-danger">*</span></label>
							<input v-model="FECHA_ORDEN" type="date" class="form-control">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Fecha evento </label>
							<input v-model="FECHA_EVENTO" type="date" class="form-control">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Fecha promesa </label>
							<input v-model="FECHA_PROMESA" type="date" class="form-control">
							<span class="form-text text-muted">Fecha en que se promete entregar el pedido</span>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Fecha brindis </label>
							<input v-model="FECHA_BRINDIS" type="date" class="form-control">
							<span class="form-text text-muted">Fecha del brindis del evento</span>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Estado orden <span class="text-danger">*</span></label>
							<input v-model="estado_orden_texto" type="text" class="form-control" readonly>
							<span v-if="opcion == 'insertar'" class="form-text text-muted">Las nuevas órdenes siempre inician en estado PLANIFICADO</span>
							<span v-else class="form-text text-muted">El estado solo se puede cambiar desde las opciones de la orden</span>
						</div>
					</div>
				</div>
				<div class="form-group">
					<label> Observaciones </label>
					<textarea v-model="OBSERVACIONES" placeholder="Escribe alguna observación sobre la orden" class="form-control" rows="3"></textarea>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar órdenes de venta -->

<!-- INICIA: Modal para reportes de ventas -->
<div id="vue-modal-reportes" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade">
    <div role="document" class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo-reportes" class="modal-title">Reportes de órdenes de venta</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form class="form">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Formato de salida <span class="text-danger">*</span></label>
                        <select v-model="formato_salida" class="form-control form-control-solid">
                            <option value="excel">Excel (.xlsx)</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Fecha inicio <span class="text-danger">*</span></label>
                                <input v-model="fecha_inicio" type="date" class="form-control form-control-solid" :class="{'is-invalid': mensaje_error && !fecha_inicio}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Fecha fin <span class="text-danger">*</span></label>
                                <input v-model="fecha_fin" type="date" class="form-control form-control-solid" :class="{'is-invalid': mensaje_error && !fecha_fin}">
                            </div>
                        </div>
                    </div>
                    
                    <div v-if="mensaje_error" class="alert alert-custom alert-danger" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text">{{ mensaje_error }}</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary mr-2" @click="limpiar_campos">
                        <i class="fa fa-eraser"></i> Limpiar campos
                    </button>
                    <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">
                        <i class="fa fa-times"></i> Cerrar
                    </button>
                    <button type="button" class="btn btn-primary font-weight-bold" @click="generar_reporte" :disabled="generando_reporte">
                        <span v-if="!generando_reporte">
                            <i class="fa fa-file-download"></i> Generar reporte
                        </span>
                        <span v-else>
                            <i class="fa fa-spinner fa-spin"></i> Generando...
                        </span>
                    </button>
                </div>
			</form>
			<!-- INICIA: Tabla oculta para exportar a Excel -->
			<div class="d-none">
				<table id="tabla-reporte-ventas">
					<thead>
						<tr>
							<th>FOLIO</th>
                            <th>CLIENTE</th>
                            <th>ALMACÉN</th>
                            <th>FECHA ORDEN</th>
                            <th>FECHA EVENTO</th>
                            <th>FECHA PROMESA</th>
							<th>FECHA BRINDIS</th>
							<th>ESTADO</th>
							<th>TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="venta in ventas_excel">
                            <td>{{venta.FOLIO_ORDEN}}</td>
                            <td>{{venta.NOMBRE_CLIENTE}}</td>
                            <td>{{venta.NOMBRE_ALMACEN || ''}}</td>
                            <td>{{venta.FECHA_ORDEN}}</td>
                            <td>{{venta.FECHA_EVENTO || ''}}</td>
                            <td>{{venta.FECHA_PROMESA || ''}}</td>
							<td>{{venta.FECHA_BRINDIS || ''}}</td>
                            <td>{{venta.ESTADO_ORDEN}}</td>
							<td>${{parseFloat(venta.TOTAL_ORDEN || 0).toFixed(2)}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- FIN: Tabla oculta para exportar a Excel -->
        </div>
    </div>
</div>
<!-- FIN: Modal para reportes de ventas -->

<!-- INICIA: Modal para imprimir orden de venta -->
<div id="vue-modal-imprimir-orden" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true" v-cloak>
	<div role="document" class="modal-dialog" style="max-width: 600px;">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Vista previa - Orden de venta</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="text-center mb-3">
					<div id="orden_imprimir" v-html="orden_imprimir || 'Cargando vista previa...'" class="mx-auto" style="max-width: 500px; background: white; padding: 20px; border: 1px solid #ddd; min-height: 200px;"></div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="ejecutar_impresion" type="button" class="btn btn-primary font-weight-bold">Imprimir</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para imprimir orden de venta -->
