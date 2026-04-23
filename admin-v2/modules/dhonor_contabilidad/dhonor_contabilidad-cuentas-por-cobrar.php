<div id="vue-content" v-cloak>
<!-- INICIA: Subheader de la vista -->
<div class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Cuentas por cobrar</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input v-model="busqueda" @keyup.enter="buscar_cuentas_por_cobrar" type="text" placeholder="Buscar por ID, folio o cliente" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a @click="buscar_cuentas_por_cobrar" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> 
                    Buscar 
                </a>
				<a @click="limpiar_busqueda" v-if="busqueda" class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-2" contenteditable="false" style="cursor: pointer;"> 
                    Limpiar 
                </a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
                {{total_de_resultados}} resultados
            </span>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table id="datatable-cuentas-por-cobrar" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
                                    <th>ID</th>
									<th>Folio orden</th>
									<th>Cliente</th>
									<th>Total orden</th>
									<th>Total pagado</th>
									<th>Saldo pendiente</th>
									<th>Estado</th>
									<th>Primer pago</th>
									<th>Ultimo pago</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="cuentas_por_cobrar.length > 0">
									<template v-for="c in cuentas_por_cobrar">
										<tr role="row" class="odd">
											<td>
												{{c.ID_CUENTA_COBRAR}}
											</td>
											<td>
												{{c.FOLIO_ORDEN}}
											</td>
											<td>
												{{c.NOMBRE_CLIENTE}}
											</td>
											<td>
												{{formatear_moneda(c.TOTAL_ORDEN)}}
											</td>
											<td>
												{{formatear_moneda(c.TOTAL_PAGADO)}}
											</td>
											<td>
												<span :class="c.SALDO_PENDIENTE > 0 ? 'text-danger font-weight-bold' : 'text-success font-weight-bold'">
													{{formatear_moneda(c.SALDO_PENDIENTE)}}
												</span>
											</td>
											<td>
												<span :class="'label label-inline font-weight-bold ' + obtener_clase_estado(c.ESTADO_PAGO)">
													{{c.ESTADO_PAGO}}
												</span>
											</td>
											<td>
												{{formatear_fecha(c.FECHA_PRIMER_PAGO)}}
											</td>
											<td>
												{{formatear_fecha(c.FECHA_ULTIMO_PAGO)}}
											</td>
											<td>
												<div class="btn-group dropdown">
													<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<a class="dropdown-item" @click="ver_detalle(c.ID_CUENTA_COBRAR)">Ver detalle</a>
													<div class="dropdown-divider" v-if="c.SALDO_PENDIENTE > 0"></div>
													<a class="dropdown-item" @click="show_modal_abono(c)" v-if="c.SALDO_PENDIENTE > 0">Registrar abono</a>
												</div>
												</div>
											</td>
										</tr>
									</template>
								</template>
								<template v-else>
									<tr>
										<td colspan="8" class="text-center py-5">
											<div class="text-muted">
												<i class="fas fa-money-bill-wave fa-3x mb-3"></i>
												<h5 class="text-muted">No hay cuentas por cobrar registradas</h5>
												<p class="text-muted">Las cuentas por cobrar se generan automáticamente desde las órdenes de venta</p>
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

<!-- INICIA: Modal para registrar abono -->
<div id="modal-abono" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade" aria-modal="true">
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Registrar abono</h5>
				<button type="button" @click="cerrar_modal_abono" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body" v-if="cuenta_seleccionada">
				<div class="alert alert-info">
					<h6><strong>Información de la cuenta:</strong></h6>
					<p class="mb-1"><strong>Cliente:</strong> {{cuenta_seleccionada.NOMBRE_CLIENTE}}</p>
					<p class="mb-1"><strong>Folio orden:</strong> {{cuenta_seleccionada.FOLIO_ORDEN}}</p>
					<p class="mb-1"><strong>Total orden:</strong> {{formatear_moneda(cuenta_seleccionada.TOTAL_ORDEN)}}</p>
					<p class="mb-1"><strong>Total pagado:</strong> {{formatear_moneda(cuenta_seleccionada.TOTAL_PAGADO)}}</p>
					<p class="mb-0"><strong>Saldo pendiente:</strong> <span class="text-danger font-weight-bold">{{formatear_moneda(cuenta_seleccionada.SALDO_PENDIENTE)}}</span></p>
				</div>

				<div class="alert alert-light-info border border-info border-3 mb-4">
					<div class="form-group mb-0">
						<label class="font-weight-bold d-block mb-3">
							<i class="fas fa-list-ul mr-2"></i>
							Tipo de abono
						</label>
						<div class="row">
							<div class="col-md-6">
								<div class="custom-control custom-radio mb-2">
									<input type="radio" id="pago_general" name="tipo_pago" class="custom-control-input" :value="0" v-model="tipo_pago_detallable">
									<label class="custom-control-label" for="pago_general">
										<strong>Pago General</strong>
										<small class="d-block text-muted">Un solo pago para toda la orden (más simple)</small>
									</label>
								</div>
							</div>
							<div class="col-md-6">
								<div class="custom-control custom-radio mb-2">
									<input type="radio" id="pago_persona" name="tipo_pago" class="custom-control-input" :value="1" v-model="tipo_pago_detallable">
									<label class="custom-control-label" for="pago_persona">
										<strong>Pago por Persona</strong>
										<small class="d-block text-muted">Pago de la cuenta de una persona</small>
									</label>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div v-if="tipo_pago_detallable == 1" class="row">
					<div class="col-12">
						<div class="form-group">
							<label>Persona que realiza el abono <span class="text-danger">*</span></label>
							<select v-model="persona_detalle" class="form-control">
								<option :value="null">Seleccione una persona</option>
								<option v-for="persona in personas_detalle" :value="persona.ID_DETALLE_ORDEN">
									{{persona.NOMBRE_COMPLETO}} - {{persona.RELACION_CLIENTE}}
									<span v-if="persona.SALDO_PENDIENTE > 0"> (Saldo: {{formatear_moneda(persona.SALDO_PENDIENTE)}})</span>
								</option>
							</select>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Monto del abono <span class="text-danger">*</span>
							</label>
							<input v-model="abono_data.MONTO_ABONO" type="number" step="0.01" min="0.01" :max="cuenta_seleccionada.SALDO_PENDIENTE" placeholder="0.00" class="form-control">
							<span class="form-text text-muted"> Máximo: {{formatear_moneda(cuenta_seleccionada.SALDO_PENDIENTE)}} </span>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Método de pago <span class="text-danger">*</span>
							</label>
							<select v-model="abono_data.METODO_PAGO" class="form-control">
								<option v-for="metodo in metodos_pago" :value="metodo">{{metodo.replace('_', ' ').toLowerCase()}}</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Referencia
							</label>
							<input v-model="abono_data.REFERENCIA" type="text" placeholder="Número de transferencia, cheque, etc." class="form-control">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Descripción
							</label>
							<input v-model="abono_data.DESCRIPCION" type="text" placeholder="Descripción del abono" class="form-control">
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" @click="cerrar_modal_abono" class="btn btn-light-primary font-weight-bold">Cancelar</button>
				<button @click="registrar_abono" type="button" class="btn btn-primary font-weight-bold">Registrar abono</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para registrar abono -->

<!-- INICIA: Modal para vista previa del ticket -->
<div id="modal-ticket-pago" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade" aria-modal="true">
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fas fa-receipt mr-2"></i>Vista previa del comprobante</h5>
				<button type="button" @click="cerrar_modal_ticket" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body" style="background: #f5f5f5;">
				<div id="ticket_imprimir" v-html="ticket_html" style="padding: 20px; background: white; margin: 0 auto; max-width: 550px;"></div>
			</div>
			<div class="modal-footer">
				<button type="button" @click="cerrar_modal_ticket" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="imprimir_ticket" type="button" class="btn btn-success font-weight-bold"><i class="fas fa-print mr-2"></i>Imprimir</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para vista previa del ticket -->
</div>