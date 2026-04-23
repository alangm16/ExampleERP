<script src="https://unpkg.com/tabletoexcel@1.0.0/dist/tabletoexcel.js"></script>
<script>
	var globalSearch = '<?= $_REQUEST["id_pedido"] ?? '' ?>';
</script>

<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Pedidos de venta</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- BEGIN: Filtros de búsqueda -->
			<div class="d-flex align-items-centGHer">
				<div class="ml-5" style="width: 275px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda" v-on:keyup.enter="buscar" id="kt_subheader_search_form" placeholder="Busca por pedido, carrito o cliente" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"></rect>
											<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
											<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
										</g>
									</svg>
								</span>
							</span>
						</div>
					</div>
				</div>

				<div class="ml-2 btn-group">
					<button class="btn btn-primary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-filter icon-sm"></i>
						Filtros
					</button>
					<div class="dropdown-menu dropdown-menu-md" @click.stop="">
						<form class="px-8 py-8">
							<div class="form-group">
								<label>Estatus del Pedido</label>
								<select class="form-control form-control-sm" v-model="filtro_estatus">
									<option :value="null">Todos los estatus</option>
									<option value="BORRADOR">Borrador</option>
									<option value="PENDIENTE">Pendiente</option>
									<option value="PREPARANDO">Preparando</option>
									<option value="ENVIADO">Enviado</option>
									<option value="ENTREGADO">Entregado</option>
									<option value="CANCELADO">Cancelado</option>
								</select>
							</div>

							<div class="form-group">
								<label>Almacén</label>
								<select class="form-control form-control-sm" v-model="filtro_almacen">
									<option :value="null">Todos los almacenes</option>
									<option v-for="almacen in lista_almacenes" :value="almacen.ID">
										{{ almacen.NOMBRE_ALMACEN }}
									</option>
								</select>
							</div>

							<div class="form-group">
								<label>Tipo de Pedido</label>
								<select class="form-control form-control-sm" v-model="filtro_tipo">
									<option :value="null">Todos los tipos</option>
									<option value="ENVÍO">Envío</option>
									<option value="PICKUP">Pickup</option>
								</select>
							</div>
							
							<div class="d-flex justify-content-end pt-4">
								<button type="button" @click="limpiar_filtros()" class="btn btn-light btn-sm mr-2">Limpiar</button>
								<button type="button" @click="buscar()" class="btn btn-primary btn-sm">Aplicar</button>
							</div>
						</form>
					</div>
				</div>

				<!-- <div class="ml-2 btn-group">
					<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						+ 
						<i class="fas fa-filter icon-sm"></i>
						Filtros
					</button>
					<div class="dropdown-menu dropdown-menu-lg"  @click.stop="" style="min-width: 35vw;">
						<form class="px-8 py-8">
							<div class="row">
								<div class="col-6">
									<div class="form-group">
										<label>Elige un cliente</label> <br>
										<select @click="" class="form-control form-control-sm" data-var-name="cliente_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente" v-select2-appsearch>
											<option :value="null">Todos los clientes</option>
											<option v-for="cliente in lista_clientes" :value="cliente.ID">{{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
										</select>
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige el almacén</label> <br>
										<select @click="" class="form-control form-control-sm" data-var-name="almacen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" v-select2-appsearch>
											<option :value="null">Todos los almacenes</option>
											<option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
										</select>
									</div>
								</div>
                                
								<div class="dropdown-divider col-12 mb-6"></div>

								<div class="col-6">
									<div class="form-group">
										<label>A partir de la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_desde">
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Hasta la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_hasta">
									</div>
								</div>
							</div>
						</form>
					</div>
				</div> -->
			</div>
			<div class="ml-2" style="width: 7%">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<!-- END: Filtros de búsqueda -->



		</div>
		<!--begin: botones de acción --->
		<div class="d-flex align-items-center">
			<a @click="habilitar_configuraciones()" v-if="configuracion_pickup" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2"> Configuraciones PICKUP y ENVÍO GRATIS </a>
			<a @click="exportar_datos()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para exportar datos" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">Exportar</a>
		</div>
		<!--end: botones de acción --->
	</div>
</div>

<!--Etilos de tabla-->
<style>
	.center-tbl {
		text-align: center;
	}
	.excel-header {
		background-color: #E9ECEF;
		color: #212529;
		font-weight: bold;
		padding: 10px;
		border: 1px solid #000000;
		text-align: left;
		text-transform: uppercase;
		white-space: nowrap;
	}
	.excel-cell {
		padding: 8px;
		border: 1px solid #CCCCCC;
		text-align: left;
		white-space: nowrap;
	}
	.excel-table {
		border-collapse: collapse;
		width: 100%;
	}
	.excel-table th,
	.excel-table td {
		min-width: 100px;
	}
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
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
									<th class="text-center">NO. PEDIDO</th>
									<th class="text-center">FOLIO INTERNO DE FACTURA</th>
									<th class="text-center">NO. CARRITO</th>
									<th class="text-center">ALMACEN</th>
									<th class="text-center">RECOGE EN</th>
									<th class="text-center">NO. RASTREO</th>
									<th>CLIENTE</th>
									<th>FECHA Y HORA</th>
									<th class="text-center">TIPO</th>
									<th class="text-center">
										STATUS
										<span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Campo: STATUS" data-content="
												PREPARANDO: Preparando orden en Almacén<br><br>
												ENTREGADO: Orden recibida por Cliente<br><br>
												ENVIADO: Se ha realizado el proceso de salida del inventario<br><br>
												CANCELADO: Orden cancelada<br>
											">
											<sup>?</sup>
										</span>
									</th>
									<th class="text-center center-tbl">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_pedidos.length > 0">
									<tr v-for="pedido in lista_pedidos" role="row" class="odd">
										<td class="text-center font-weight-bold">{{pedido.ID}}</td>
										<td class="text-center font-weight-bold">{{pedido.FOLIO_INTERNO_FACTURA || '-'}}</td>
										<td class="text-center font-weight-bold">{{pedido.ID_CARRITO}}</td>
										<td class="text-center font-weight-bold">{{pedido.NOMBRE_ALMACEN}}</td>
										<td class="text-center font-weight-bold">{{pedido.NOTAS}}</td>
										<td class="text-center font-weight-bold">{{pedido.NUMERO_RASTREO}}</td>
										<td>
											<p><a class="font-weight-bold">Nombre:</a> {{pedido.NOMBRE_CLIENTE}}</p>
											<p><a class="font-weight-bold">Email:</a> {{pedido.EMAIL}}</p>
											<p><a class="font-weight-bold">Telefono:</a> {{pedido.TELEFONO}}</p>
											
											<p v-if="pedido.CUPON"><a class="font-weight-bold">Cupón:</a> {{pedido.CUPON}}</p>
											<p v-if="pedido.TIPO === 'Porcentaje'"><a class="font-weight-bold">Tipo:</a> {{pedido.VALOR}}% de descuento</p>
										</td>
										<td>
											<p><a class="font-weight-bold">Creada:</a> {{pedido.FECHA_CREACION}}</p>
											<p><a class="font-weight-bold">Actualizada:</a> {{pedido.FECHA_ACTUALIZACION}}</p>
										</td>
										<td class="text-center font-weight-bold">{{ pedido.TIPO_PEDIDO }}</td>

										<td class="text-center">
											<span class="label label-inline font-weight-bold"
												:class="{
													'label-light-default': pedido.ESTATUS === 'PREPARANDO',
      												'label-light-primary': pedido.ESTATUS === 'ENTREGADO',
      												'label-light-default': pedido.ESTATUS === 'ENVIADO',
      												'label-light-danger': pedido.ESTATUS === 'CANCELADO'
												}">
												{{pedido.ESTATUS}}
											</span>
										</td>
										<td 
										class="text-center center-tbl"
										>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="procesar_pedido(pedido.ID);">{{pedido.ESTATUS == 'PREPARANDO' ? "Enviar pedido" : "Detalles"}}</a>
													<a class="dropdown-item" v-if="pedido.ESTATUS =='ENVIADO'" @click="pedido_entregado(pedido.ID);">Entregado</a>
													<a class="dropdown-item" v-if="pedido.ESTATUS =='PREPARANDO'" @click="pedido_cancelado(pedido.ID);">Cancelar</a>
													<!-- <a class="dropdown-item" v-if="orden.STATUS != 'COMPLETADA' && orden.STATUS != 'RECHAZADA' && orden.STATUS != 'CONFIRMADA'" @click="show_modal_editar(orden);">Editar orden</a>
                                                    <a class="dropdown-item" v-if="orden.STATUS == 'CREADA' && orden.DETALLE_CARGADO == 1" @click="editar_productos(orden.ID)">Editar productos</a>
													<a class="dropdown-item" v-if="orden.STATUS == 'CREADA' && orden.DETALLE_CARGADO == 1" @click="confirmar_orden(orden.ID, orden.CODIGO);">Confirmar</a> -->
												</div>
											</div>
										</td>
										<td v-else class="text-center">
											<p>-</p>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="11" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div v-if="lista_pedidos.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">

									<div class="ml-2 my-auto">
										Ver
									</div>
									<div class="mr-6 my-auto ml-3">
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid mr-3" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>

									<a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
									</a>

									<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>

									<a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-next icon-xs"></i>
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
	
	<!-- Tabla oculta para exportar a Excel -->
	<table id="tabla-pedidos-export" class="excel-table" style="display:none;">
		<thead>
			<tr>
				<th class="excel-header">NO. PEDIDO</th>
				<th class="excel-header">FOLIO INTERNO DE FACTURA</th>
				<th class="excel-header">NO. CARRITO</th>
				<th class="excel-header">ALMACEN</th>
				<th class="excel-header">NO. RASTREO</th>
				<th class="excel-header">CLIENTE</th>
				<th class="excel-header">TELÉFONO</th>
				<th class="excel-header">CORREO</th>
				<th class="excel-header">FECHA Y HORA</th>
				<th class="excel-header">TIPO</th>
				<th class="excel-header">STATUS</th>
			</tr>
		</thead>
		<tbody>
			<tr v-for="pedido in datos_exportar">
				<td class="excel-cell">{{ pedido.ID || '' }}</td>
				<td class="excel-cell">{{ pedido.FOLIO_INTERNO_FACTURA || '' }}</td>
				<td class="excel-cell">{{ pedido.ID_CARRITO || '' }}</td>
				<td class="excel-cell">{{ pedido.NOMBRE_ALMACEN || 'N/A' }}</td>
				<td class="excel-cell">{{ pedido.NUMERO_RASTREO || '' }}</td>
				<td class="excel-cell">{{ pedido.NOMBRE_CLIENTE || '' }}</td>
				<td class="excel-cell">{{ pedido.TELEFONO || '' }}</td>
				<td class="excel-cell">{{ pedido.EMAIL || '' }}</td>
				<td class="excel-cell">{{ pedido.FECHA_CREACION || '' }}</td>
				<td class="excel-cell">{{ pedido.TIPO_PEDIDO || pedido.TIPO || '' }}</td>
				<td class="excel-cell">{{ pedido.ESTATUS || '' }}</td>
			</tr>
		</tbody>
	</table>
	
	<!-- Formulario para enviar por método más seguro que permalink el id de la orden de salida a cargar -->
	<form id="form-cargar-detalle-salida" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_orden_venta" name="id_orden_venta" value="">
	</form>
	<!-- Fin form -->

	<div class="modal fade" id="modal-pickup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-cupon-label" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Configuraciones PICKUP y ENVIO GRATIS</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<ul class="nav nav-tabs" id="modalTabs" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" id="tab-1-tab" data-toggle="tab" href="#tab-1" role="tab" aria-controls="tab-1" aria-selected="true">
								Configuración Pickup
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" id="tab-2-tab" data-toggle="tab" href="#tab-2" role="tab" aria-controls="tab-2" aria-selected="false">
								Configuracion Envío gratis
							</a>
						</li>
					</ul>

					<div class="tab-content tab-content-border mt-3" id="modalTabsContent">
						<!-- Primer tab: contenido actual -->
						<div class="tab-pane fade show active" id="tab-1" role="tabpanel" aria-labelledby="tab-1-tab">

							<!-- Switch Activo -->
							<div class="form-group row">
								<div class="col-12">
									<span class="switch switch-primary">
										<label>
											<input v-model="pickup.PICKUP_ACTIVO" type="checkbox" name="activo">
											<span></span>
											Recoger en tienda
										</label>
									</span>
								</div>
							</div>

							


							<!-- Buscador de productos -->
							<div v-if="pickup.PICKUP_ACTIVO " class="form-group mt-3">

								<div class="row">
									<div class="col-md-6">
										<label class="form-label">Seleccionar productos para recoger en tienda <span class="text-danger">*</span></label>
									</div>
									<div class="col-md-6">
										<div class="form-check">
											<label class="form-check-label">
												<input v-model="pickup.PICKUP_TODOS" type="checkbox" class="form-check-input" @change="toggle_seleccionar_todos">
												<span class="form-check-sign"></span>
												Seleccionar todos los productos
											</label>
										</div>
									</div>
								</div>
								<div class="input-group input-group-sm mb-2">
									<input type="text" v-model="busquedaProductos" @input="filtrar_productos" class="form-control" placeholder="Buscar productos...">
									<div class="input-group-append">
										<span class="input-group-text"><i class="fa fa-search"></i></span>
									</div>
								</div>

								<!-- Lista de productos -->
								<div class="border rounded p-2" style="max-height: 250px; overflow-y: auto; background-color: #f8f9fa;">
									<div v-if="productosFiltrados.length > 0">
										<div v-for="producto in productosFiltrados" :key="producto.ID" class="form-check mb-2 d-flex justify-content-between align-items-center">
											<div>
												<input class="form-check-input" type="checkbox"
													:value="producto.ID"
													v-model="pickup.PRODUCTOS_ESPECIFICOS"
													:id="'pickup_prod_' + producto.ID">
												<label class="form-check-label" :for="'pickup_prod_' + producto.ID">
													{{ producto.NOMBRE_PRODUCTO }}
												</label>
											</div>
											<small class="text-muted">${{ producto.PRECIO_REFERENCIA }}</small>
										</div>
									</div>
									<div v-else class="text-center text-muted py-3">
										<i class="fa fa-search fa-2x mb-2"></i>
										<p>No se encontraron productos</p>
									</div>
								</div>


							</div>

						</div>

						<!-- Segundo tab: ENVIO_GRATIS -->
						<div class="tab-pane fade" id="tab-2" role="tabpanel" aria-labelledby="tab-2-tab">

							<!-- Switch Envío Gratis -->
							<div class="form-group row">
								<div class="col-12">
									<span class="switch switch-primary">
										<label>
											<input v-model="pickup.ENVIO_GRATIS_ACTIVO" type="checkbox" name="envio_gratis_activo">
											<span></span>
											Envío gratis
										</label>
									</span>
								</div>
							</div>

							<!-- Campo mínimo de compra para envío gratis -->
							<div v-if="pickup.ENVIO_GRATIS_ACTIVO" class="form-group mt-3">
								<label class="form-label">Monto mínimo para aplicar envío gratis <span class="text-danger">*</span></label>
								<input type="number" class="form-control" v-model.number="pickup.MINIMO_ENVIO" placeholder="Ingrese el monto mínimo para envío gratis">
							</div>

						</div>


						<div class="modal-footer">
							<button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
							<button type="button" class="btn btn-primary" @click="guardar_configuraciones">
								Guardar cambios
							</button>
						</div>
					</div>
				</div>


			</div>
		</div>
	</div>
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-procesar_pedido" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Editar orden de venta</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body" style="height: 65vh;">
				<div class="container">
					<div class="row">
						<div class="example-preview col-12 shadow-sm p-3 mb-2 bg-white rounded">
							<ul class="nav nav-tabs" id="myTab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="home-tab" data-toggle="tab" href="#home">
										<span class="nav-icon">
											<i class="flaticon2-chat-1"></i>
										</span>
										<span class="nav-text">Detalle de pedido</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" aria-controls="profile">
										<span class="nav-icon">
											<i class="flaticon2-layers-1"></i>
										</span>
										<span class="nav-text">Información de envío</span>
									</a>
								</li>
							</ul>
							<div class="tab-content mt-5" id="myTabContent">
								<div class="tab-pane fade active show" id="home" role="tabpanel" aria-labelledby="home-tab">
									<div class="row row-paddingless mt-5 mb-5" v-if="info_pedido.TIPO == 'ENVÍO'">
										<div class="col-6">
												<div class="d-flex align-items-center mr-2">
													<div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
														<div class="symbol-label">
															<span class="svg-icon svg-icon-primary svg-icon-2x">
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<rect x="0" y="0" width="24" height="24"></rect>
																		<path d="M4,9.67471899 L10.880262,13.6470401 C10.9543486,13.689814 11.0320333,13.7207107 11.1111111,13.740321 L11.1111111,21.4444444 L4.49070127,17.526473 C4.18655139,17.3464765 4,17.0193034 4,16.6658832 L4,9.67471899 Z M20,9.56911707 L20,16.6658832 C20,17.0193034 19.8134486,17.3464765 19.5092987,17.526473 L12.8888889,21.4444444 L12.8888889,13.6728275 C12.9050191,13.6647696 12.9210067,13.6561758 12.9368301,13.6470401 L20,9.56911707 Z" fill="#000000"></path>
																		<path d="M4.21611835,7.74669402 C4.30015839,7.64056877 4.40623188,7.55087574 4.5299008,7.48500698 L11.5299008,3.75665466 C11.8237589,3.60013944 12.1762411,3.60013944 12.4700992,3.75665466 L19.4700992,7.48500698 C19.5654307,7.53578262 19.6503066,7.60071528 19.7226939,7.67641889 L12.0479413,12.1074394 C11.9974761,12.1365754 11.9509488,12.1699127 11.9085461,12.2067543 C11.8661433,12.1699127 11.819616,12.1365754 11.7691509,12.1074394 L4.21611835,7.74669402 Z" fill="#000000" opacity="0.3"></path>
																	</g>
																</svg>
															</span>
														</div>
													</div>
													<div>
														<div class="font-size-sm text-muted font-weight-bold">Costo de envío</div>
														<div class="font-size-lg text-dark-75 font-weight-bolder">{{global_numero_a_moneda_mxn(info_pedido.COSTO_ENVIO)}}</div>
													</div>
												</div>
												<div class="d-flex align-items-center mr-2 mt-4" v-if="info_pedido.cupon && info_pedido.cupon.CUPON">
												<div style="width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="color: #0048bc;">
														<path d="M3,5 C3,4.44772 3.44772,4 4,4 L20,4 C20.5523,4 21,4.44772 21,5 L21,8 C20.4477,8 20,8.44772 20,9 L20,15 C20,15.5523 20.4477,16 21,16 L21,19 C21,19.5523 20.5523,20 20,20 L4,20 C3.44772,20 3,19.5523 3,19 L3,16 C3.55228,16 4,15.5523 4,15 L4,9 C4,8.44772 3.55228,8 3,8 L3,5 Z" fill="currentColor"/>
														<circle cx="12" cy="9" r="1.5" fill="#FFFFFF"/>
														<circle cx="12" cy="15" r="1.5" fill="#FFFFFF"/>
														<line x1="10" y1="12" x2="14" y2="12" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
													</svg>
												</div>
												<div>
													<div class="font-size-sm text-muted font-weight-bold">Cupón aplicado</div>
													<div class="font-size-lg text-dark-75 font-weight-bolder">{{info_pedido.cupon.CUPON}}</div>
													<div class="font-size-sm text-muted">
														<span v-if="info_pedido.cupon.TIPO === 'Porcentaje'">{{info_pedido.cupon.VALOR}}% de descuento</span>
														<span v-else>{{global_numero_a_moneda_mxn(info_pedido.cupon.VALOR)}} de descuento</span>
													</div>
												</div>
											</div>
										</div>
										<div v-if="info_pedido.ESTATUS == 'PREPARANDO'" class="col-lg-6 col-md-6 col-sm-12">
											<div class="row">
												<div class="col-lg-17 col-md-7 col-sm-12">
													<div class="form-group">
														<label>Número de rastreo <span class="text-danger">*</span></label>
														<div class="input-group">
															<div class="input-group-prepend"><span class="input-group-text"><i class="la flaticon2-box-1 icon-lg"></i></span></div>
															<input type="text" class="form-control" placeholder="Número de rastreo" v-model="numero_rastreo" />
														</div>
														<span class="form-text text-muted">Agrega el numero de rastreo de la paqueteria</span>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="container-fluid px-0" v-cloak>
											<!--begin::Card-->
											<div class="card card-custom" style="height: 100%;">
												<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
													<div class="card-body table-responsive">
														<!--begin: Datatable-->
														<table class="table table-separate table-head-custom table-checkable" id="datatable-ordenes-salida">
															<thead>
																<tr>
																	<th style="width: 30%">PRODUCTO</th>
																	<th class="text-center" style="width: 10%">SOLICITADA</th>
																	<th class="text-center" style="width: 10%">PRECIO</th>
																	<th class="text-center" style="width: 15%">EXISTENCIA</th>
																	<th class="text-center" style="width: 15%">A ENVIAR</th>
																	<th class="text-center" style="width: 20%">TOTAL</th>
																</tr>
															</thead>
															<tbody>
																<template v-if="detalles_pedido.length > 0">
																	<tr v-for="(producto, index) in detalles_pedido" role="row" class="odd">
																		<td style="width: 30%">
																			<p>
																				{{producto.NOMBRE_PRODUCTO}}
																			</p>
																			<p>SKU: {{producto.SKU}}</p>
																		</td>
																		<td class="text-center" style="width: 10%">{{producto.CANTIDAD_SOLICITADA}}</td>
																		<td v-if="!producto.ESTADO" class="text-center" style="width: 10%">{{global_numero_a_moneda_mxn(producto.PRECIO)}}</td>
																		<td v-if="!producto.ESTADO" class="text-center" style="width: 15%">{{ producto.EXISTENCIAS}} </td>
																		<td v-if="!producto.ESTADO" style="width: 15%">
																			<input :disabled="info_pedido.ESTATUS != 'PREPARANDO'" type="number" name="" id="" class="form-control" @blur="revisar_campos_vacios(index)" v-model="producto.CANTIDAD" :max="producto.CANTIDAD_A_ENVIAR" min="0">
																		</td>
																		<td v-if="!producto.ESTADO" class="text-center" style="width: 20%"> {{global_numero_a_moneda_mxn(producto.SUBTOTAL)}}</td>
																		<td colspan="5" class="text-center" v-if="producto.ESTADO">
																			<h2 class="text-dark-50 my-5"> {{producto.ESTADO}}</h2>
																			<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese que existen productos en el almacén</h5>
																		</td>

																	</tr>

																	<tr>
																		<td colspan="5" class="text-right">
																			<h4>Total a pagar:</h4>
																		</td>
																		<td class="text-center">
																			<h4>{{global_numero_a_moneda_mxn(total)}}</h4>
																		</td>
																	</tr>
																</template>
																<template v-else>
																	<tr>
																		<td colspan="14" class="text-center">
																			<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
																			<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese que existen productos en el pedido</h5>
																		</td>
																	</tr>
																</template>
															</tbody>
														</table>
														<!--end: Datatable-->
													</div>
												</div>
												<!--end::Card-->
											</div>
											<!--end::Container-->
										</div>
									</div>
								</div>
								<div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
									<div class="container">
										<div class="row">
											<div class="col-lg-6 col-md-6 col-sm-12">
												<div class="mb-10">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-45 symbol-light mr-5">
															<span class="svg-icon svg-icon-primary svg-icon-2x">
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<rect x="0" y="0" width="24" height="24" />
																		<path d="M8,13.1668961 L20.4470385,11.9999863 L8,10.8330764 L8,5.77181995 C8,5.70108058 8.01501031,5.63114635 8.04403925,5.56663761 C8.15735832,5.31481744 8.45336217,5.20254012 8.70518234,5.31585919 L22.545552,11.5440255 C22.6569791,11.5941677 22.7461882,11.6833768 22.7963304,11.794804 C22.9096495,12.0466241 22.7973722,12.342628 22.545552,12.455947 L8.70518234,18.6841134 C8.64067359,18.7131423 8.57073936,18.7281526 8.5,18.7281526 C8.22385763,18.7281526 8,18.504295 8,18.2281526 L8,13.1668961 Z" fill="#000000" />
																		<path d="M4,16 L5,16 C5.55228475,16 6,16.4477153 6,17 C6,17.5522847 5.55228475,18 5,18 L4,18 C3.44771525,18 3,17.5522847 3,17 C3,16.4477153 3.44771525,16 4,16 Z M1,11 L5,11 C5.55228475,11 6,11.4477153 6,12 C6,12.5522847 5.55228475,13 5,13 L1,13 C0.44771525,13 6.76353751e-17,12.5522847 0,12 C-6.76353751e-17,11.4477153 0.44771525,11 1,11 Z M4,6 L5,6 C5.55228475,6 6,6.44771525 6,7 C6,7.55228475 5.55228475,8 5,8 L4,8 C3.44771525,8 3,7.55228475 3,7 C3,6.44771525 3.44771525,6 4,6 Z" fill="#000000" opacity="0.3" />
																	</g>
																</svg>
															</span>
														</div>
														<div class="d-flex flex-column flex-grow-1">
															<p class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1" v-if="info_pedido.TIPO == 'ENVÍO'">Detalle de envio</p>
															<div v-else>
																<p class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Detalle de recepción</p>
																<span class="text-muted font-weight-bold">Recoger en sucursal</span>
															</div>
														</div>
													</div>
													<div class="text-dark-50 m-0 pt-5 font-weight-normal" v-if="info_pedido.TIPO == 'ENVÍO'">
														<p>Estado: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.ESTADO}}</span></p>
														<p>Municipio: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.MUNICIPIO}}</span></p>
														<p>Colonia: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.COLONIA}}</span></p>
														<P>Calle: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.CALLE}}</span></P>
														<P>Numero interno: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.NUMERO_INTERNO}}</span></P>
														<p>Numero externo: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.NUMERO_EXTERNO}}</span></p>
														<p>Codigo postal: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.CODIGO_POSTAL}}</span></p>
														<p>Referencias: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.REFERENCIAS}}</span></p>
														<p>Calle: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.CALLE_1}}</span></p>
														<p>Calle: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.CALLE_2}}</span></p>
														<p>Indicaciones: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.INDICACIONES}}</span></p>
														<P>Numero rastreo: <span class="font-weight-bold text-dark-75 text-hover-primary">{{numero_rastreo ? numero_rastreo : 'No asignado'}}</span></P>
													</div>
													<div class="text-dark-50 m-0 pt-5 font-weight-normal" v-else>
														<p>Comprado en: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.NOMBRE_ALMACEN}}</span></p>
														<p v-if="info_pedido.NOTAS">Recoge en: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.NOTAS}}</span></p>
													</div>
												</div>
											</div>
											<div class="col-lg-6 col-md-6 col-sm-12">
												<div class="mb-10">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-45 symbol-light mr-5">
															<span class="svg-icon svg-icon-primary svg-icon-2x">
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<rect x="0" y="0" width="24" height="24" />
																		<path d="M6,2 L18,2 C19.6568542,2 21,3.34314575 21,5 L21,19 C21,20.6568542 19.6568542,22 18,22 L6,22 C4.34314575,22 3,20.6568542 3,19 L3,5 C3,3.34314575 4.34314575,2 6,2 Z M12,11 C13.1045695,11 14,10.1045695 14,9 C14,7.8954305 13.1045695,7 12,7 C10.8954305,7 10,7.8954305 10,9 C10,10.1045695 10.8954305,11 12,11 Z M7.00036205,16.4995035 C6.98863236,16.6619875 7.26484009,17 7.4041679,17 C11.463736,17 14.5228466,17 16.5815,17 C16.9988413,17 17.0053266,16.6221713 16.9988413,16.5 C16.8360465,13.4332455 14.6506758,12 11.9907452,12 C9.36772908,12 7.21569918,13.5165724 7.00036205,16.4995035 Z" fill="#000000" />
																	</g>
																</svg>
															</span>
														</div>
														<div class="d-flex flex-column flex-grow-1">
															<p class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Detalle del cliente</p>
														</div>
													</div>
													<div class="text-dark-50 m-0 pt-5 font-weight-normal">
														<p>Cliente: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.NOMBRE_CLIENTE}}</span></p>
														<p>Email: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.EMAIL}}</span></p>
														<p>Telefono: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.TELEFONO}}</span></p>
														<P>Estatus: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.ESTATUS}}</span></P>
														<p>Tipo de envio: <span class="font-weight-bold text-dark-75 text-hover-primary">{{info_pedido.TIPO}}</span></p>
													</div>
												</div>
											</div>

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
				<button v-if="info_pedido.ESTATUS == 'PREPARANDO'" @click="pedido_a_enviar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>