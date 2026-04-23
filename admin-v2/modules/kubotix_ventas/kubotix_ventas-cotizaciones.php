<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Cotizaciones</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- BEGIN: Filtros de búsqueda -->
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 275px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda" v-on:keyup.enter="buscar" id="kt_subheader_search_form"
							placeholder="Busca por folio completo o parcial" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
										width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"></rect>
											<path
												d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z"
												fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
											<path
												d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z"
												fill="#000000" fill-rule="nonzero"></path>
										</g>
									</svg>
								</span>
							</span>
						</div>
					</div>
				</div>
				<div class="ml-2" style="width: 175px;">
					<select @click="" class="form-control form-control-sm form-control-solid"
						data-var-name="status_elegido" data-toggle="tooltip" data-placement="top"
						data-original-title="Selecciona un status de las ordenes" v-select2-appsearch>
						<option :value="null">Todos los status</option>
						<option v-for="status in lista_status" :value="status">{{ status }}</option>
					</select>
				</div>

				<div class="ml-2 btn-group">
					<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button"
						data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						+
						<i class="fas fa-filter icon-sm"></i>
						Filtros
					</button>
					<div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
						<form class="px-8 py-8">
							<div class="row">
								<div class="col-6">
									<div class="form-group">
										<label>Elige un cliente</label> <br>
										<select @click="" class="form-control form-control-sm"
											data-var-name="cliente_elegido" data-toggle="tooltip" data-placement="top"
											data-original-title="Selecciona un cliente" v-select2-appsearch>
											<option :value="null">Todos los clientes</option>
											<option v-for="cliente in lista_clientes" :value="cliente.ID">{{
												cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
										</select>
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige el almacén</label> <br>
										<select @click="" class="form-control form-control-sm"
											data-var-name="almacen_elegido" data-toggle="tooltip" data-placement="top"
											data-original-title="Selecciona un almacén" v-select2-appsearch>
											<option :value="null">Todos los almacenes</option>
											<option v-for="almacen in lista_almacenes" :value="almacen.ID">{{
												almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
										</select>
									</div>
								</div>

								<div class="dropdown-divider col-12 mb-6"></div>

								<div class="col-6">
									<div class="form-group">
										<label>A partir de la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_inicial">
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Hasta la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_final">
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="ml-2" style="width: 7%">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<!-- END: Filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">
			<a @click="ir_agregar_cotizacion()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar nueva cotizacion"> Agregar Cotización </a>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content"
	style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="height: 100%;">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-ordenes-salida">
							<thead>
								<tr>
									<th>FOLIO</th>
									<th>CLIENTE</th>
									<th>ALMACÉN</th>
									<th>SUBTOTAL</th>
									<th>COMENTARIOS</th>
									<th>FECHA</th>
									<th>
										STATUS
										<span style="font-size: 1em; cursor: pointer" data-container="body"
											data-toggle="popover" data-placement="right" data-html="true"
											title="Campo: STATUS" data-content="
												CREADA: Estado inicial (borrador)<br><br>
												CONFIRMADA: Cotización confirmada por ventas<br><br>
												RECHAZADA: Cotización rechazada por ventas<br>
											">
											<sup>?</sup>
										</span>
									</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_ordenes.length > 0">
									<tr v-for="orden in lista_ordenes" role="row" class="odd">
										<td>{{orden.FOLIO_COTIZACION}}</td>
										<td v-if="orden.CLIENTE">{{orden.CLIENTE}}</td>
										<td v-else class="text-muted">- No Aplica -</td>
										<td>{{orden.ALMACEN}}</td>
										<td>${{orden.SUBTOTAL}}</td>
										<td v-if="orden.COMENTARIOS">{{ orden.COMENTARIOS }}</td>
										<td v-else class="text-muted">- Sin comentarios -</td>
										<td>{{ orden.FECHA_CREACION }}</td>
										<td>
											<span class="label label-inline label-light-default font-weight-bold">
												{{orden.STATUS}}
											</span>
										</td>
										<td v-if="orden.STATUS != 'RECHAZADA'" class="text-center">
											<div class="btn-group dropdown">
												<button type="button"
													class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
													data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_detalle_cotizacion(orden.ID)">Ver detalle</a>
													<a class="dropdown-item" @click="rechazar_cotizacion(orden.ID)" v-if="orden.STATUS=='CREADA'">Rechazar</a>
													<a class="dropdown-item" @click="cotizacion_orden_venta(orden.ID)" v-if="orden.STATUS=='CREADA'">Aprobar</a>
												</div>
											</div>
										</td>
										<td v-else class="text-center">
											-
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de
												limpiar los filtros de busqueda</h5>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div v-if="lista_ordenes.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap"
								style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">

									<div class="ml-2 my-auto">
										Ver
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3">
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página"> 
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
									<a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
									</a>

									<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de
										{{total_de_paginas}}</span>

									<a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1"> Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1"> <i class="ki ki-bold-double-arrow-next icon-xs"></i>
									</a>
								</div>
							</div>
							<!--end:: Pagination-->
						</div>
					</div>
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!-- Formulario para enviar por método más seguro que permalink el id de la orden de salida a cargar -->
	<form id="form-cargar-detalle-salida" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_orden_salida" name="id_orden_salida" value="">
	</form>
	<!-- Fin form -->
</div>

<div class="modal fade" id="vue-modal-imprimir-orden-venta" data-backdrop="static" tabindex="-1" role="dialog"
	aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Cotización</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="modal-body " style="background-color: none;">
					<div id="orden" v-html="orden"></div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold"
					data-dismiss="modal">Cerrar</button>
				<button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="vue-modal-cotizacion-orden-venta" data-backdrop="static" tabindex="-1" role="dialog"
	aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Transformar cotización a orden de venta</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-6">
						<div class="form-group">
							<label>
								Código interno de control<span class="text-danger">*</span>
							</label>
							<input type="text" v-model="codigo_interno" class="form-control"
								placeholder="p. e. MXL-HGO-000031" disabled>
							<span class="form-text text-muted">
								El código se genera en automático.
							</span>
						</div>

						<div class="form-group">
							<label>
								Almacén Seleccionado<span class="text-danger">*</span>
							</label>
							<input type="text" class="form-control" :placeholder="orden_venta.ALMACEN" disabled>
							<span class="form-text text-muted">
								Almacén del que sale la mercancía.
							</span>
						</div>
						<div class="form-group">
							<label>
								Fecha programada de envío <span class="text-danger">*</span>
							</label>
							<input type="date" v-model="fecha_programada_envio" class="form-control"
								placeholder="p. e. EM-MX-HGO-0001">
							<span class="form-text text-muted">
								Fecha en que se mandará la mercancía de la orden.
							</span>
						</div>
						<div class="form-group">
							<label>
								Fecha estimada de llegada
							</label>
							<input type="date" v-model="fecha_estimada_llegada" class="form-control">
							<span class="form-text text-muted">
								Fecha en que se espera la mercancía llegue al cliente
							</span>
						</div>
						<div class="form-group">
							<label class="d-block">
								Forma de pago<span class="text-danger">*</span>
							</label>
							<select :disabled="operacion == 'editar'" class="form-control" v-model="cuenta_elegida"
								data-toggle="tooltip" data-placement="top"
								data-original-title="Selecciona una forma de intención de pago">
								<option :value="null" v-if="operacion == 'insertar'">Elige un tipo de cuenta</option>
								<option v-for="cuenta in lista_tipos_cuentas" :value="cuenta.ID">{{ cuenta.ID }} - {{
									cuenta.NOMBRE }}</option>
							</select>
							<span class="form-text text-muted">
								Tipo de forma de pago, contado, crédito, plazos fijos, etc...
							</span>
						</div>
					</div>

					<div class="col-6">
						<div class="form-group">
							<label class="d-block">
								Selecciona un cliente de la lista <span class="text-danger">*</span>
							</label>
							
							<select  v-if="cliente_val == null" class="form-control" v-model="cliente_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente">
								<option :value="null">Elige un cliente</option>
								<option v-for="cliente in lista_clientes" :value="cliente.ID">{{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
							</select>
							<input v-else type="text" class="form-control" :placeholder="lista_clientes.NOMBRE" disabled>
							<span class="form-text text-muted">
								Cliente al que se envía o que pidió la mercancía
							</span>
						</div>
						<div class="form-group">
							<label class="d-block">
								Status<span class="text-danger">*</span>
								<span style="font-size: 1em; cursor: pointer" data-container="body"
									data-toggle="popover" data-placement="right" data-html="true" title="Campo: STATUS"
									data-content="
										CREADA: Estado inicial (borrador)<br><br>
										CONFIRMADA: Orden cofirmada por Almacén<br><br>
										ENVIADA: El proceso de salida del inventario se ha realizado<br><br>
										COMPLETADA: Orden recibida por Cliente<br><br>
										RECHAZADA: Orden rechazada o cancelada<br>
									">
									<sup>?</sup>
								</span>
							</label>
							<input type="text" v-model="status_selected.NOMBRE" class="form-control" disabled>
							<span class="form-text text-muted">
								Status de la orden, se recomienda CREADA si es una orden nueva.
							</span>
						</div>						
						<div class="form-group">
							<label>
								Comentarios
							</label>
							<textarea v-model="comentarios" rows="3" class="form-control"></textarea>
							<span class="form-text text-muted">
								Comentarios adicionales acerca de la orden de venta
							</span>
						</div>
					</div>
				</div>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold"
					data-dismiss="modal">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
