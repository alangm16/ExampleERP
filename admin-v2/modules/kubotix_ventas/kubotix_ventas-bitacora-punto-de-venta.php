<!-- Styles del wizard -->
<link href="assets/css/pages/wizard/wizard-6.css" rel="stylesheet" type="text/css" />
<!-- End styles -->
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Reporte de ventas</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="ml-2 btn-group">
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
                                    <select class="form-control form-control-sm form-control-solid" id="selectCliente" data-var-name="cliente_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente" v-select2-appsearch>
                                        <option :value="null">Todos los clientes</option>
                                        <option v-for="cliente in lista_clientes" :value="cliente.ID">{{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
                                    </select>
                                </div>  
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Elige un almacén </label> <br>
                                    <select class="form-control form-control-sm form-control-solid" id="selectAlmacen" data-var-name="almacen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" v-select2-appsearch>
                                        <option :value="null">Todos los almacenes</option>
                                        <option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
                                    </select>
                                </div>  
                            </div>
							<div class="col-6">
                                <div class="form-group">
                                    <label>Elige un proveedor </label> <br>
                                    <select class="form-control form-control-sm form-control-solid" id="selectProveedor" data-var-name="proveedor_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor" v-select2-appsearch>
                                        <option :value="null">Todos los proveedores</option>
                                        <option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option>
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

			<div class="ml-2">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<div class="ml-2">
				<span>{{num_ventas}} ventas</span>
			</div>
			<!-- Terminan filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">
		<button type="button" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" v-if="CNT_GRL_PERMISO_FACTURACION && STATUS_EMISOR"onclick="window.location.href = '?view=kubotix_ventas-factura-general'">Facturación general</button>
			<div class="btn-group">
				<button type="button" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" @click="decargar_archivos()"><i class="fas fa-file-download icon-lg"></i> Descargar</button>
				<button type="button" class="btn btn-light-primary dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
					<span class="sr-only">Toggle Dropdown</span>
				</button>
				<div class="dropdown-menu" aria-labelledby="dropdownMenuReference">
					<a @click="descargar_archivo_reporte()" class="dropdown-item"> <i class="fas fas fa-file-excel icon-lg pr-3 text-primary"></i> Ventas generales</a>
					<a @click="descargar_archivo_detalle()" class="dropdown-item"> <i class="fas fas fa-file-excel icon-lg pr-3 text-primary"></i> Ventas detalladas</a>
					<a @click="descargar_archivo_detalle_categoria()" class="dropdown-item"> <i class="fas fas fa-file-excel icon-lg pr-3 text-primary"></i> Ventas categorizadas</a>
				</div>
			</div>
		</div>
	</div>
</div>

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
									<th>ID</th>
									<th>USUARIO</th>
									<th>SUCURSAL</th>
									<th>CLIENTE</th>
									<th>FECHA MOVIMIENTO</th>
									<th>MONTO</th>
									<th>PROPINA</th>
									<!-- <th>PRODUCTOS</th>
									<th>CON FISCALES</th>
									<th>CON IMPUESTOS</th> -->
									<th>TIPO DE PAGO</th>
									<th>FOLIO VOUCHER
									<span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Campo: FOLIO VOUCHER" data-content="
												Número de folio del ticket que imprime la terminal de cobro con tarjeta.<br><br>												
											">
											<sup>?</sup>
										</span>
									</th>
									<th>ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_ordenes.length > 0" >
									<tr v-for="(orden, index) in lista_ordenes" role="row" class="odd" :class="CNT_GRL_PERMISO_FACTURACION && (orden.CANTIDAD_PRODUCTOS != orden.PRODUCTOS_CON_DATOS_FISCALES || orden.PRODUCTOS_CON_DATOS_FISCALES != orden.PRODUCTOS_CON_IMPUESTOS || orden.PRODUCTOS_CON_IMPUESTOS != orden.CANTIDAD_PRODUCTOS) && orden.COLOR == '2'? 'bg-light-warning' : ''">
										<td>
											<span class="d-block">{{orden.ID}}</span>
											<span v-if="orden.UUID_SYNC" class="d-block text-muted">{{orden.UUID_SYNC}}</span>
										</td>										
										<td v-if="orden.USUARIO">{{ orden.USUARIO }}</td>
										<td v-else class="text-muted">- Sin Registro -</td>
										<td>{{orden.ALMACEN}}</td>										
										<td v-if="orden.CLIENTE">{{ orden.CLIENTE }}</td>
										<td v-else class="text-muted">- No aplica -</td>
										<td>{{orden.FECHA}} {{orden.HORA}}</td>
										<td>${{orden.MONTO}}</td>
										<td v-if="orden.MONTO_PROPINA">${{orden.MONTO_PROPINA}}</td>
										<td v-else>$0.0</td>
										<!-- <td>{{orden.CANTIDAD_PRODUCTOS}}</td>
										<td>{{orden.PRODUCTOS_CON_DATOS_FISCALES}}</td>
										<td>{{orden.PRODUCTOS_CON_IMPUESTOS}}</td> -->
										<td class="text-center">{{orden.TIPO_PAGO}}</td>										
										<td v-if="orden.FOLIO_VOUCHER">{{ orden.FOLIO_VOUCHER }}</td>
										<td v-else class="text-muted">- No aplica -</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="get_detalles(orden.ID)">Ver detalles</a>											        
											    	<a class="dropdown-item" @click="show_ticket(orden.ID)">Ticket</a>											        
													<a v-if="CNT_GRL_PERMISO_FACTURACION && !orden.ID_FACTURA && STATUS_EMISOR && ((orden.CANTIDAD_PRODUCTOS == orden.PRODUCTOS_CON_DATOS_FISCALES && orden.PRODUCTOS_CON_DATOS_FISCALES == orden.PRODUCTOS_CON_IMPUESTOS) || orden.COLOR == '1')" class="dropdown-item" @click="generar_factura(orden.ID , orden.CLIENTE)">Facturar</a>											        
													<a v-if="CNT_GRL_PERMISO_FACTURACION && (orden.CANTIDAD_PRODUCTOS != orden.PRODUCTOS_CON_DATOS_FISCALES || orden.PRODUCTOS_CON_DATOS_FISCALES != orden.PRODUCTOS_CON_IMPUESTOS || orden.PRODUCTOS_CON_IMPUESTOS != orden.CANTIDAD_PRODUCTOS)" class="dropdown-item" @click="datos_fiscales(orden.ID, index)">Datos fiscales</a>											        
											    	<a class="dropdown-item" @click="cancelar(orden.ID)">Cancelar</a>											        
												</div>												
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div v-if="lista_ordenes.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" >
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
							        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-back icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
							        </a>

							        <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>

							        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	Siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-next icon-xs"></i>
							        </a>
							    </div>
							</div>
							<!--end:: Pagination-->
						</div>
					</div>
					<!-- Tabla oculta para generar el excel del punto de venta -->
					<div style="display: none!important;">
						<table class="table" id="tabla-punto-venta" :data-cols-width="colum_excel" >
							<thead class="thead">
								<tr>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">TICKET</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">USUARIO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SUCURSAL</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">CLIENTE</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">FECHA MOVIMIENTO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">TOTAL VENTA</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">TIPO DE PAGO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">FOLIO VOUCHER</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SKU</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRODUCTO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PROVEEDOR</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">COSTO_COMPRA</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRECIO_UNITARIO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">CANTIDAD</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PORCENTAJE DESCUENTO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">MONTO DE DESCUENTO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRECIO TOTAL</th>
								</tr>
							</thead>
							<tbody>
									<tr v-for="venta in ventas_excel" role="row" class="odd">
										<td  data-a-h="center" >{{venta.TICKET}}</td>
										<td data-a-h="center">{{venta.USUARIO}}</td>
										<td data-a-h="center">{{venta.SUCURSAL}}</td>
										<td data-a-h="center">{{venta.CLIENTE}}</td>
										<td data-a-h="center">{{venta.FECHA_MOVIENTO}}</td>
										<td data-a-h="center" data-t="n" data-num-fmt="$#,##0.00" >{{venta.TOTAL_VENTA}}</td>
										<td data-a-h="center">{{venta.TIPO_PAGO}}</td>
										<td data-a-h="center">{{venta.FOLIO_VOUCHER}}</td>
										<td data-a-h="center">{{venta.SKU_PRODUCTO}}</td>
										<td data-a-h="center">{{venta.PRODUCTO}}</td>
										<td data-a-h="center">{{venta.PROVEEDOR}}</td>
										<td data-a-h="center" data-t="n" data-num-fmt="$#,##0.00">{{venta.COSTO_COMPRA}}</td>
										<td data-a-h="center" data-t="n" data-num-fmt="$#,##0.00">{{venta.PRECIO_UNITARIO}}</td>
										<td data-a-h="center" data-t="n" data-num-fmt="0">{{venta.CANTIDAD}}</td>
										<td data-a-h="center" data-t="n" data-num-fmt="0.0%">{{venta.PORCENTAJE_DESCUENTO}}</td>
										<td data-a-h="center" data-t="n" data-num-fmt="$#,##0.00">{{venta.MONTO_DESCUENTO}}</td>
										<td data-a-h="center" data-t="n" data-num-fmt="$#,##0.00">{{venta.PRECIO_TOTAL}}</td>
									</tr>
							</tbody>
						</table>
					</div>
					<!-- Termina tabla oculta para generar el excel del punto de venta -->
					<!-- Tabla oculta para generar el excel del punto de venta -->
					<div style="display: none!important;">
						<table class="table" id="tabla-reporte-punto-venta" :data-cols-width="colum_excel_reporte" >
							<thead class="thead">
							<tr>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >ID</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >USUARIO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >SUCURSAL</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >CLIENTE</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >FECHA MOVIMIENTO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >MONTO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >TIPO DE PAGO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >FOLIO VOUCHER</th>
								</tr>
							</thead>
							<tbody>
									<tr v-for="orden in reporte_ventas_excel" role="row" class="odd">
										<td data-a-h="center" >{{orden.ID}}</td>										
										<td data-a-h="center"  v-if="orden.USUARIO">{{ orden.USUARIO }}</td>
										<td data-a-h="center"  v-else class="text-muted">- Sin Registro -</td>
										<td data-a-h="center" >{{orden.ALMACEN}}</td>										
										<td data-a-h="center"  v-if="orden.CLIENTE">{{ orden.CLIENTE }}</td>
										<td data-a-h="center"  v-else class="text-muted">- No aplica -</td>
										<td data-a-h="center" >{{orden.FECHA}} {{orden.HORA}}</td>
										<td data-a-h="center" >${{orden.MONTO}}</td>
										<td data-a-h="center" >{{orden.TIPO_PAGO}}</td>										
										<td data-a-h="center"  v-if="orden.FOLIO_VOUCHER">{{ orden.FOLIO_VOUCHER }}</td>
										<td data-a-h="center"  v-else class="text-muted">- No aplica -</td>
									</tr>
							</tbody>
						</table>
					</div>
					<!-- Termina tabla oculta para generar el excel del punto de venta -->
					<!-- Tabla oculta para generar el excel del reporte de ventas por categoria :data-cols-width="colum_excel_reporte" -->
					<div style="display: none!important;">
						<table class="table" id="tabla-reporte-categoria-punto-venta" :data-cols-width="colum_excel_categoria" >
							<thead class="thead">
								<tr>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >TICKET</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >FECHA_TICKET</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >TIPO DE PAGO</th>
									<!-- agregar categorías encontradas -->
									<td v-for="categoria in categorias" :key="categoria.ID" data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true">{{categoria}}</td>
									<td v-for="categoria in categorias" :key="categoria.ID" data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true">Total {{categoria}}</td>
									<!-- agregar categorías encontradas-->
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" >TOTAL</th>
								</tr>
							</thead>
							<tbody>
									<tr v-for="info in reporte_ventas_categoria_excel" role="row" class="odd" :key="info.TICKET + info.PRODUCTO">
										<td data-a-h="center" >{{info.TICKET}}</td>										
										<td data-a-h="center" >{{info.FECHA}}</td>										
										<td data-a-h="center" >{{info.TIPO_PAGO}}</td>
										<td v-for="categoria in categorias" :key="categoria.ID" data-a-h="center" data-a-v="justify" >{{productos_por_categoria(info, categoria)}}</td>
										<td v-for="categoria in categorias" :key="categoria.ID" data-a-h="center" data-a-v="justify" >${{total_por_categoria(info, categoria)}}</td>
										<td data-a-h="center" >${{info.TOTAL_PRECIO.toFixed(2)}}</td>								
									</tr>
							</tbody>
						</table>
					</div>
					<!-- Termina tabla oculta para generar el excel del punto de venta -->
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

	<!--- Modal ticket --->
	<div class="modal fade" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel5" aria-hidden="true" id="modal-ticket">
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md" role="document" v-cloak>
			<div class="modal-content" >
				<div class="modal-header">
					<h5 class="modal-title" id="modal-titulo">Ticket de venta</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="modal-body " style="background-color: none;">
						<div id="ticket" v-html="ticket" class="mx-2" style="max-width: 400px;"></div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-light-primary font-weight-bold d-none" v-on:click="show_modal_email()">Email</button>
					<button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir_ticket()">Imprimir</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Fin form -->
	<div class="modal fade bd-example-modal-lg" id="modal-detalles" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-detalles-label">
						Productos del Ticket						
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body justify-content-center">
					<table class="table table-separate table-head-custom table-checkable" id="datatable-articulos">
						<thead>
							<tr>								
								<th>ID</th>
								<th style="min-width: 100px; max-width: 300px;">PRODUCTO</th>
								<th>COSTO COMPRA</th>
								<th>PRECIO UNITARIO</th>
								<th>CANTIDAD
								<span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Campo: CANTIDAD" data-content="
												Representa cuantos artículos de el producto fueron vendidos.<br><br>												
											">
											<sup>?</sup>
										</span>
								</th>
								<th>TOTAL IMPUESTOS</th>
								<th>TOTAL</th>
							</tr>
						</thead>
						<tbody>
							<template v-for="(t, index) in detalles">
								<tr role="row" class="odd">
									<td>{{t.ID}}</td>
									<td style="min-width: 100px; max-width: 300px;">{{t.NOMBRE_PRODUCTO}}</td>
									<td>{{global_numero_a_moneda_mxn(t.COSTO_UNITARIO)}}</td>
									<td>{{global_numero_a_moneda_mxn(t.PRECIO_UNITARIO)}}</td>
									<td>{{t.CANTIDAD}}</td>
									<td>{{global_numero_a_moneda_mxn(t.TOTAL_IMPUESTO_APLICADO)}}</td>
									<td>{{global_numero_a_moneda_mxn(t.PRECIO_TOTAL)}}</td>									
								</tr>
							</template>
						</tbody>
					</table>
				</div>
				<div class="modal-footer">
					<button type="button" v-on:Click="cerrarModal();" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
				</div>
			</div>			
		</div>
	</div>	
</div>


<div class="modal fade" id="vue-modal-wizard" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" data-app>
	<div class="modal-dialog  modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Facturación de venta</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body" id="contenido-wizard">
				<div class="d-flex flex-column-fluid">
					<!--begin::Container-->
					<div class="container">
						<div class="card card-custom">
							<div class="card-body p-0">
								<!--begin::Wizard 6-->
								<div class="wizard wizard-6 d-flex flex-column flex-lg-row flex-column-fluid" id="kt_wizard">
									<!--begin::Container-->
									<div class="wizard-content d-flex flex-column mx-auto w-100 w-md-900px">
										<!--begin::Nav-->
										<div class="d-flex flex-column-auto flex-column px-10">
											<!--begin: Wizard Nav-->
											<div class="wizard-nav  d-flex flex-column align-items-center align-items-md-start">
												<!--begin::Wizard Steps-->
												<div class="wizard-steps d-flex flex-column flex-md-row w-100">
													<!--begin::Wizard Step 1 Nav-->
													<div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step" data-wizard-state="current">
														<div class="wizard-wrapper pr-lg-7 pr-5">
															<div class="wizard-icon">
																<i class="wizard-check ki ki-check"></i>
																<span class="wizard-number">1</span>
															</div>
															<div class="wizard-label mr-3">
																<h3 class="wizard-title">Seleccionar cliente</h3>
																
															</div>
															<span class="svg-icon">
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<polygon points="0 0 24 0 24 24 0 24" />
																		<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
																		<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
																	</g>
																</svg>
															</span>
														</div>
													</div>
													<!--end::Wizard Step 1 Nav-->
													<!--begin::Wizard Step 2 Nav-->
													<div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step" data-wizard-state="current">
														<div class="wizard-wrapper pr-lg-7 pr-5">
															<div class="wizard-icon">
																<i class="wizard-check ki ki-check"></i>
																<span class="wizard-number">2</span>
															</div>
															<div class="wizard-label mr-3">
																<h3 class="wizard-title">Configuración</h3>
																
															</div>
															<span class="svg-icon">
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<polygon points="0 0 24 0 24 24 0 24" />
																		<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
																		<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
																	</g>
																</svg>
															</span>
														</div>
													</div>
													<!--end::Wizard Step 2 Nav-->
													<!--begin::Wizard Step 3 Nav-->
													<div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
														<div class="wizard-wrapper pr-lg-7 pr-5">
															<div class="wizard-icon">
																<i class="wizard-check ki ki-check"></i>
																<span class="wizard-number">3</span>
															</div>
															<div class="wizard-label mr-3">
																<h3 class="wizard-title">Visualización</h3>
																<!-- <div class="wizard-desc">Residential address</div> -->
															</div>
															<span class="svg-icon">
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<polygon points="0 0 24 0 24 24 0 24" />
																		<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
																		<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
																	</g>
																</svg>
															</span>
														</div>
													</div>
													<!--end::Wizard Step 3 Nav-->
													<!--begin::Wizard Step 4 Nav-->
													<div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
														<div class="wizard-wrapper">
															<div class="wizard-icon">
																<i class="wizard-check ki ki-check"></i>
																<span class="wizard-number">4</span>
															</div>
															<div class="wizard-label">
																<h3 class="wizard-title">Confirmación</h3>
																<!-- <div class="wizard-desc">Submit form</div> -->
															</div>													
														</div>
													</div>		
													<!--end::Wizard Step 5 Nav-->													
												</div>
												<!--end::Wizard Steps-->
											</div>
											<!--end: Wizard Nav-->
										</div>
										<!--end::Nav-->
										<!--begin::Form-->
										<form class="px-10" novalidate="novalidate" id="kt_wizard_form">
											<!--begin: Wizard Step 1-->
											<div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
												<!--begin::Title-->
												<div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">													
													<h3 class="font-weight-bolder text-dark font-size-h4">Cliente <span class="text-danger">*</span></h3>															
													<div class="form-group">
														<input type="text" v-model="nombre_cliente" placeholder="ej. Luis López" maxlength="50" class="form-control" v-show="status_cliente" disabled>
														<v-autocomplete	
															v-show="!status_cliente"													
															name="NOMBRE_CLIENTE"
															id="NOMBRE_CLIENTE"
															@change="validar_datos_cliente"
															class="v-autocomplete_modal_impuestos"
															v-model="cliente_seleccionado"
															:items="clientes"
															item-text="RAZON_SOCIAL_RFC"
															item-value="ID"
															outlined											
															dense
															clearable
															color="#53a0e4"
															no-data-text="No se encontraron resultados"
															hide-details
															label="Selecciona un cliente - RAZON SOCIAL (RFC)">											
														</v-autocomplete>													
													</div>													
												</div>												
											</div>
											<!--end: Wizard Step 1-->
											<!--begin: Wizard Step 2-->
											<div class="pb-5" data-wizard-type="step-content">
												<!--begin::Title-->
												<div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
												<h3 class="font-weight-bolder text-dark font-size-h4">Datos fiscales</h3>
													<div class="text-muted font-weight-bold font-size-h6">
														Estos son los datos fiscales que fueron registrados previamente. En caso de requerir otra opción, deberá ser seleccionada.
													</div>
												</div>																								
												<!--end::Title-->
												<!--begin::Content-->
												<div class="row">													
													<div class="form-group col-sm-12 col-md-6">
														<label>Regimen Fiscal <span class="text-danger">*</span></label>
														<v-autocomplete	
															name="REGIMEN_FISCAL"														
															id="REGIMEN_FISCAL"
															@change = "get_all_CFDI_by_regimen"
															class="v-autocomplete_modal"
															v-model="regimen_fiscal_elegido"
															:items="lista_regimen_fiscal"
															item-text="DESCRIPCION"
															item-value="CLAVE"
															outlined											
															dense
															clearable
															color="#53a0e4"
															no-data-text="No se encontraron resultados"
															hide-details
															label="Selecciona un regimen fiscal">											
														</v-autocomplete>									
													</div>
													<div class="form-group col-sm-12 col-md-6">
														<label>Uso de CFDI <span class="text-danger">*</span></label>
														<v-autocomplete
															name="CFDI"	
															id="CFDI"										
															class="v-autocomplete_modal"
															v-model="cfdi_elegido"
															:items="lista_uso_cfdi"
															item-text="DESCRIPCION"
															item-value="CLAVE"
															outlined												
															dense
															clearable
															color="#53a0e4"
															no-data-text="No se encontraron resultados"
															hide-details
															label="Selecciona un CFDI">											
														</v-autocomplete>
													</div>
													<div class="form-group col-sm-12 col-md-6">
														<label>Exportación <span class="text-danger">*</span></label>
														<v-autocomplete	
															name="EXPORTACION"										
															id="EXPORTACION"										
															class="v-autocomplete_modal"
															v-model="exportacion_elegido"
															:items="lista_exportacion"
															item-text="DESCRIPCION"
															item-value="CLAVE"
															outlined												
															dense
															clearable
															color="#53a0e4"
															no-data-text="No se encontraron resultados"
															hide-details
															label="Selecciona una exportación">											
														</v-autocomplete>
													</div>
													<div class="form-group col-sm-12 col-md-6">
														<label>Efecto de comprobante <span class="text-danger">*</span></label>
														<v-autocomplete	
															name="EFECTO_COMPROBANTE"
															id="EFECTO_COMPROBANTE"											
															class="v-autocomplete_modal"
															v-model="comprobante_elegido"
															:items="lista_comprobante"
															item-text="DESCRIPCION"
															item-value="CLAVE"
															outlined												
															dense
															clearable
															color="#53a0e4"
															no-data-text="No se encontraron resultados"
															hide-details
															label="Selecciona un efecto de comprobante">											
														</v-autocomplete>
													</div>	
													<div class="form-group col-sm-12 col-md-6">
														<label>Moneda <span class="text-danger">*</span></label>
														<v-autocomplete	
															name="MONEDA"
															id="MONEDA"										
															class="v-autocomplete_modal"
															v-model="moneda_elegida"
															:items="lista_monedas"
															item-text="DESCRIPCION"
															item-value="CLAVE"
															outlined												
															dense
															clearable
															color="#53a0e4"
															no-data-text="No se encontraron resultados"
															hide-details
															label="Selecciona un método de pago">											
														</v-autocomplete>
													</div>	
													<div class="form-group col-sm-12 col-md-6">
														<label>Forma de pago <span class="text-danger">*</span></label>														
														<v-autocomplete																
															name="TIPO_PAGO"
															id="TIPO_PAGO"										
															class="v-autocomplete_modal"
															v-model="tipo_pago_elegido"
															:items="lista_tipo_pago"
															item-text="DESCRIPCION"
															item-value="CLAVE"
															outlined												
															dense
															clearable
															color="#53a0e4"
															no-data-text="No se encontraron resultados"
															hide-details
															label="Selecciona un tipo de pago">											
														</v-autocomplete>
														
													</div>
													<div class="form-group col-sm-12 col-md-12">
														<label>Método de pago <span class="text-danger">*</span></label>
														<v-autocomplete	
															name="METODO_PAGO"
															id="METODO_PAGO"										
															class="v-autocomplete_modal_impuestos"
															v-model="metodo_pago_elegido"
															:items="lista_metodos_pago"
															item-text="DESCRIPCION"
															item-value="CLAVE"
															outlined												
															dense
															clearable
															color="#53a0e4"
															no-data-text="No se encontraron resultados"
															hide-details
															label="Selecciona un método de pago">											
														</v-autocomplete>
													</div>														
												</div>
												<!--end::Content-->																																																
											</div>
											<!--end: Wizard Step 2-->
											<!--begin: Wizard Step 3-->
											<div class="pb-5" data-wizard-type="step-content">
												<!--begin::Title-->
												<div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
													<h3 class="font-weight-bolder text-dark font-size-h4">Vista previa de la factura</h3>															
												</div>
												<!--end::Title-->												
												<div class="row">
													<div class="col-xl-12">
														<iframe id="iframePreviewPDF" width="100%" height="650" frameborder="0" ></iframe>														
													</div>
												</div>
											</div>
											<!--end: Wizard Step 3-->
											<!--begin: Wizard Step 4-->
											<div class="pb-5" data-wizard-type="step-content">
												<!--begin::Title-->
												<div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
													<h3 class="font-weight-bolder text-dark font-size-h4">¡Casi listo!</h3>
													<div class="text-muted font-weight-bold font-size-h5">Revisa que los datos sean correctos.</div>
												</div>
												<!--end::Title-->
												<!--begin::Section-->
												<h4 class="font-weight-bolder mb-3">
													<span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\User.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
														<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
															<polygon points="0 0 24 0 24 24 0 24"/>
															<path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
															<path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero"/>
														</g>
													</svg><!--end::Svg Icon--></span>
													Selección de cliente
												</h4>
												<div class="text-dark-50 font-weight-bold line-height-lg pl-10 mb-8">
													<div class="font-size-lg font-weight-bolder">Razón social y RFC del cliente: <span class="text-muted">{{nombre_cliente}}</span> </div>
													<!-- <div class="font-size-lg font-weight-bolder">Status: <span class="label label-lg label-inline label-light-primary font-weight-bold">{{file_name.status}}</span></div> -->
												</div>
												<!--end::Section-->
												<!--begin::Section-->
												<h4 class="font-weight-bolder mb-3">
													<span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Settings4.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
														<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
															<rect x="0" y="0" width="24" height="24"/>
															<path d="M18.6225,9.75 L18.75,9.75 C19.9926407,9.75 21,10.7573593 21,12 C21,13.2426407 19.9926407,14.25 18.75,14.25 L18.6854912,14.249994 C18.4911876,14.250769 18.3158978,14.366855 18.2393549,14.5454486 C18.1556809,14.7351461 18.1942911,14.948087 18.3278301,15.0846699 L18.372535,15.129375 C18.7950334,15.5514036 19.03243,16.1240792 19.03243,16.72125 C19.03243,17.3184208 18.7950334,17.8910964 18.373125,18.312535 C17.9510964,18.7350334 17.3784208,18.97243 16.78125,18.97243 C16.1840792,18.97243 15.6114036,18.7350334 15.1896699,18.3128301 L15.1505513,18.2736469 C15.008087,18.1342911 14.7951461,18.0956809 14.6054486,18.1793549 C14.426855,18.2558978 14.310769,18.4311876 14.31,18.6225 L14.31,18.75 C14.31,19.9926407 13.3026407,21 12.06,21 C10.8173593,21 9.81,19.9926407 9.81,18.75 C9.80552409,18.4999185 9.67898539,18.3229986 9.44717599,18.2361469 C9.26485393,18.1556809 9.05191298,18.1942911 8.91533009,18.3278301 L8.870625,18.372535 C8.44859642,18.7950334 7.87592081,19.03243 7.27875,19.03243 C6.68157919,19.03243 6.10890358,18.7950334 5.68746499,18.373125 C5.26496665,17.9510964 5.02757002,17.3784208 5.02757002,16.78125 C5.02757002,16.1840792 5.26496665,15.6114036 5.68716991,15.1896699 L5.72635306,15.1505513 C5.86570889,15.008087 5.90431906,14.7951461 5.82064513,14.6054486 C5.74410223,14.426855 5.56881236,14.310769 5.3775,14.31 L5.25,14.31 C4.00735931,14.31 3,13.3026407 3,12.06 C3,10.8173593 4.00735931,9.81 5.25,9.81 C5.50008154,9.80552409 5.67700139,9.67898539 5.76385306,9.44717599 C5.84431906,9.26485393 5.80570889,9.05191298 5.67216991,8.91533009 L5.62746499,8.870625 C5.20496665,8.44859642 4.96757002,7.87592081 4.96757002,7.27875 C4.96757002,6.68157919 5.20496665,6.10890358 5.626875,5.68746499 C6.04890358,5.26496665 6.62157919,5.02757002 7.21875,5.02757002 C7.81592081,5.02757002 8.38859642,5.26496665 8.81033009,5.68716991 L8.84944872,5.72635306 C8.99191298,5.86570889 9.20485393,5.90431906 9.38717599,5.82385306 L9.49484664,5.80114977 C9.65041313,5.71688974 9.7492905,5.55401473 9.75,5.3775 L9.75,5.25 C9.75,4.00735931 10.7573593,3 12,3 C13.2426407,3 14.25,4.00735931 14.25,5.25 L14.249994,5.31450877 C14.250769,5.50881236 14.366855,5.68410223 14.552824,5.76385306 C14.7351461,5.84431906 14.948087,5.80570889 15.0846699,5.67216991 L15.129375,5.62746499 C15.5514036,5.20496665 16.1240792,4.96757002 16.72125,4.96757002 C17.3184208,4.96757002 17.8910964,5.20496665 18.312535,5.626875 C18.7350334,6.04890358 18.97243,6.62157919 18.97243,7.21875 C18.97243,7.81592081 18.7350334,8.38859642 18.3128301,8.81033009 L18.2736469,8.84944872 C18.1342911,8.99191298 18.0956809,9.20485393 18.1761469,9.38717599 L18.1988502,9.49484664 C18.2831103,9.65041313 18.4459853,9.7492905 18.6225,9.75 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
															<path d="M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z" fill="#000000"/>
														</g>
														</svg><!--end::Svg Icon-->
													</span>
													Configuración de datos fiscales de:
												</h4>
												<div class="text-dark-50 font-weight-bold line-height-lg pl-10 mb-8">
													<div class="font-size-lg font-weight-bolder">Regimen fiscal: <span class="text-muted">{{nombre_regimen_fiscal}}</span> </div>
													<div class="font-size-lg font-weight-bolder">Uso de CFDI: <span class="text-muted">{{nombre_uso_cfdi}}</span> </div>
													<div class="font-size-lg font-weight-bolder">Exportación: <span class="text-muted">{{nombre_exportacion}}</span> </div>
													<div class="font-size-lg font-weight-bolder">Efecto de comprobante: <span class="text-muted">{{nombre_comprobante}}</span> </div>
													<div class="font-size-lg font-weight-bolder">Moneda: <span class="text-muted">{{nombre_moneda}}</span> </div>
													<div class="font-size-lg font-weight-bolder">Tipo de pago: <span class="text-muted">{{nombre_tipo_pago}}</span> </div>													
													<div class="font-size-lg font-weight-bolder">Método de pago: <span class="text-muted">{{nombre_metodo_pago}}</span> </div>													
												</div>													
												<!--end::Section-->	
											</div>
											<!--end: Wizard Step 4-->
											<!--begin: Wizard Actions-->
											<div class="d-flex justify-content-between pt-7">
												<div class="mr-2">
													<button type="button" class="btn btn-light-primary font-weight-bolder font-size-h6 pr-8 pl-6 py-4 my-3 mr-3" data-wizard-type="action-prev">
													<span class="svg-icon svg-icon-md mr-2">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Left-2.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<polygon points="0 0 24 0 24 24 0 24" />
																<rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000)" x="14" y="7" width="2" height="10" rx="1" />
																<path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997)" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>Regresar</button>
												</div>
												<div>
													<button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-submit" @click="generar_factura">Generar Factura 
													<span class="svg-icon svg-icon-md ml-2">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Right-2.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<polygon points="0 0 24 0 24 24 0 24" />
																<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
																<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span></button>
													<button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-next">Siguiente
													<span class="svg-icon svg-icon-md ml-2">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Right-2.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<polygon points="0 0 24 0 24 24 0 24" />
																<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
																<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span></button>
												</div>
											</div>
											<!--end: Wizard Actions-->
										</form>
										<!--end::Form-->
									</div>
									<!--end::Container-->
								</div>
								<!--end::Wizard 6-->
							</div>
							<!--end::Wizard-->
						</div>
					</div>
					<!--end::Container-->
				</div>
			</div>
		</div>
	</div>
</div>



<div class="modal fade bd-example-modal-lg" id="descargar_archivo_factura" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-detalles-label">
					Descargar Archivo Factura				
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body justify-content-center">
				<div class="form-group row">
					<div class="col-lg-12">
						<div class="row">
							<div class="col-lg-12">
								<div class="pt-lg-0 pt-6 pb-5 text-center">
									<h3 class="font-weight-bolder text-dark font-size-h4">¡Factura Generada Correctamente!</h3>													
								</div>
							</div>							
						</div>
						<div class="row">							
							<div class="col-lg-6">							
								<div class="pt-lg-0 pt-5 pb-5 text-center text-md-center">								
									<button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-submit" @click="descargar_xml"><i class="fas fa-file-download icon-lg"></i> Descargar XML</button>																	
								</div>
							</div>
							<div class="col-lg-6">
								<div class="pt-lg-0 pt-5 pb-5 text-center text-md-center">
									<button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-submit" @click="descargar_pdf"><i class="fas fa-file-download icon-lg"> </i>Descargar PDF </button>												
								</div>
							</div>
						</div>
					</div>					
				</div>					
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					Cerrar
				</button>
			</div>
		</div>			
	</div>
</div>	

<!--- Modal envío Email --->
<div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-envio-email" aria-hidden="true" id="modal-email">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Envío ticket</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form>
					<div class="form-group">
						<label for="email" class="col-form-label">Email</label>
						<div class="input-group">
							<span class="input-group-text"><i class="flaticon-multimedia"></i></span>
							<input type="text" class="form-control" v-model="email" placeholder="Ingrese su email">
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
				<button type="button" class="btn btn-primary" v-on:click="enviar_email()">Enviar</button>
			</div>
		</div>
	</div>
</div>
<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->

<div class="modal fade" id="vue-modal-datos-fiscales-faltantes" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" data-app>
	<div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<!--begin::Info-->
				<div class="d-flex align-items-center flex-wrap mr-1">
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
					<h3>
						Ticket: <strong>{{id_ticket}} </strong>
					</h3>
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
				</div>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<!--begin: Wizard-->
				<div class="wizard wizard-3" id="kt_wizard_v3" data-wizard-state="step-first" data-wizard-clickable="true">
					<!--begin: Wizard Nav-->
					<div class="wizard-nav">
						<div class="wizard-steps px-8 py-8 px-lg-15 py-lg-3">
							<!--begin::Wizard Step 1 Nav-->
							<div class="wizard-step">
								<div class="wizard-label">
									<h3 class="wizard-title" :class="step_actual == 1 ? 'text-primary' : ''">
											<span>1.</span>Datos fiscales 
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Información de datos fiscales"
												data-content="
												<p>En esta sección podrás agregar los datos fiscales de los productos o servicios que no tienen datos fiscales.</p>
												<p>Puedes seleccionar el producto o servicio, unidad de medida y objeto impuesto que se aplicará a los productos o servicios.</p>
												<p>Si deseas llenar los datos fiscales de todos los productos o servicios que no tienen datos fiscales, puedes hacer clic en el botón <strong>Llenar</strong>.</p>">
												<i class="fa fa-question-circle icon-nm" :class="step_actual == 1 ? 'text-primary' : ''" aria-hidden="true"></i>
											</span>
									</h3>
									<div class="wizard-bar"></div>
								</div>
							</div>
							<!--end::Wizard Step 1 Nav-->
							<!--begin::Wizard Step 2 Nav-->
							<div class="wizard-step">
								<div class="wizard-label">
									<h3 class="wizard-title" :class="step_actual == 2 ? 'text-primary' : ''">
										<span>2.</span>Impuestos
										<span style="font-size: 1em; cursor: pointer"
											data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
											title="Información de impuestos"
											data-content="
											<p>En esta sección podrás agregar los impuestos que se aplicarán a los productos o servicios.</p>
											<p>Puedes seleccionar el impuesto que se aplicará a los productos o servicios.</p>
											<p>Si deseas llenar los impuestos de todos los productos o servicios que no tienen impuestos, puedes hacer clic en el botón <strong>Llenar</strong>.</p>">
											<i class="fa fa-question-circle icon-nm" :class="step_actual == 2 ? 'text-primary' : ''" aria-hidden="true"></i>
										</span>
									</h3>
									<div class="wizard-bar"></div>
								</div>
							</div>
							<!--end::Wizard Step 2 Nav-->
						</div>
					</div>
					<!--end: Wizard Nav-->
					<!--begin: Wizard Body-->
					<div class="row justify-content-center py-0 px-8 py-lg-0 px-lg-10">
						
						<div class="col-xl-12 col-xxl-12">
							<!--begin: Wizard Form-->
							<form class="form" id="kt_form">
								<!--begin: Wizard Step 1-->
								<div class="pb-5"  v-show="step_actual == 1">
									<div class="container">
										<div class="row">
											<div class="col-12" v-show="productos_sin_fiscales.length == 0">	
												<h3>¡Todos los productos tienen datos fiscales puedes continuar con el siguiente paso para agregar impuestos!</h3>
											</div>
											<div class="row" v-show="productos_sin_fiscales.length > 0">
												<div class="col-3 pb-0">
													<div class="form-group mb-0">
														<label>Producto o servicio</label>
														<v-autocomplete
															v-model="clave_producto_servicio_general"
															:items="list_claves_producto_servicio"
															item-text="DESCRIPCION"
															item-value="ID_PRODUCTO_SERVICIO"
															outlined
															dense
															clearable
															attach
															placeholder="Selecciona una opción"
															ref="clave_producto_servicio"
															no-data-text="No se encontraron resultados"
														></v-autocomplete>
													</div>
												</div>
												<div class="col-3 pb-0">
													<div class="form-group mb-0">
														<label>Unidad de medida</label>
														<v-autocomplete
															v-model="clave_unidad_producto_general"
															:items="todos_unidad_producto"
															item-text="NOMBRE"
															item-value="CLAVE"
															placeholder="Selecciona una opción"
															outlined
															dense
															clearable
															no-data-text="No se encontraron resultados"
															attach
														></v-autocomplete>
													</div>
												</div>
												<div class="col-3 pb-0">
													<div class="form-group mb-0">
														<label>Objeto impuesto</label>
														<v-autocomplete
															v-model="clave_objeto_impuesto_general"
															:items="todos_objeto_impuesto"
															item-text="DESCRIPCION"
															item-value="CLAVE"
															placeholder="Selecciona una opción"
															outlined
															dense
															clearable
															no-data-text="No se encontraron resultados"
															attach
														></v-autocomplete>
													</div>
												</div>
												<div class="col-3 pb-0 d-flex align-items-center">
													<button type="button" class="btn btn-light-primary" @click="llenar_todos_fiscales()">
														Llenar 
													</button>
												</div>
												<div class="col-12 py-0 pb-8">
													<div class="separator separator-solid separator-border-2"></div>
												</div>
											</div>
										</div>
									</div>
									<v-form ref="formfiscales" v-model="form_fiscales" lazy-validation v-show="productos_sin_fiscales.length > 0">
										<table id="tabla-productos-sin-datos-fiscales" class="table table-separate table-head-custom table-checkable">
											<thead>
												<tr>
													<th> SKU </th>
													<th> NOMBRE </th>
													<th> PRODUCTO O SERVICIO <span class="text-danger">*</span></th>
													<th> UNIDAD MEDIDA <span class="text-danger">*</span></th>
													<th> OBJETO IMPUESTO <span class="text-danger">*</span></th>
												</tr>
											</thead>
											<tbody>
												<template v-for="(producto, index) in productos_sin_fiscales">
													<tr>
														<td>{{producto.SKU}}</td>
														<td>{{producto.NOMBRE_PRODUCTO}}</td>
														<td>
															<div class="form-group mb-0">
																<v-autocomplete
																	v-model="producto.ID_PRODUCTO_SERVICIO"
																	:items="list_claves_producto_servicio"
																	item-text="DESCRIPCION"
																	item-value="ID_PRODUCTO_SERVICIO"
																	outlined
																	dense
																	clearable
																	attach
																	placeholder="Selecciona una opción"
																	:rules="[v => !!v || 'Seleccione un producto o servicio']"
																	ref="clave_producto_servicio"
																	no-data-text="No se encontraron resultados"
																	:disabled="producto.FISCALES == 'CATALOGO_MASTER'"
																></v-autocomplete>
															</div>
														</td>
														<td>
															<v-autocomplete v-model="producto.ID_UNIDAD_MEDIDA" :items="todos_unidad_producto" item-text="NOMBRE" item-value="CLAVE" outlined dense clearable no-data-text="No se encontraron resultados" attach :rules="[v => !!v || 'Seleccione una unidad de medida']" :disabled="producto.FISCALES == 'CATALOGO_MASTER'">
															</v-autocomplete>
														</td>
														<td>
															<v-autocomplete v-model="producto.ID_OBJETO_IMPUESTO" :items="todos_objeto_impuesto" item-text="DESCRIPCION" item-value="CLAVE" outlined dense clearable no-data-text="No se encontraron resultados" attach :rules="[v => !!v || 'Seleccione un objeto de impuesto']" :disabled="producto.FISCALES == 'CATALOGO_MASTER'">
															</v-autocomplete>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</v-form>
								</div>
								<!--end: Wizard Step 1-->

								<!--begin: Wizard Step 2-->
								<div class="pb-5"  v-show="step_actual == 2">
									<div class="row" v-show="productos_sin_impuestos.length > 0">
										<div class="col-3">
											<div class="form-group mb-0">
												<label>Impuesto</label>
												<v-autocomplete
													v-model="clave_impuesto_general"
													:items="todos_impuestos"
													item-text="IMPUESTO"
													item-value="ID_PRODUCTO_SERVICIO"
													outlined
													return-object
													dense
													clearable
													attach
													placeholder="Selecciona una opción"
													no-data-text="No se encontraron resultados"
												></v-autocomplete>
											</div>
										</div>
										<div class="col-3">
											<div class="form-group mb-0">
												<label>Tipo factor</label>
												<v-autocomplete
													v-model="clave_tipo_factor_general"
													:items="todos_tipo_factor"
													item-text="CLAVE"
													item-value="CLAVE"
													placeholder="Selecciona una opción"
													outlined
													dense
													clearable
													no-data-text="No se encontraron resultados"
													attach
												></v-autocomplete>
											</div>
										</div>
										<div class="col-3">
											<div class="form-group mb-0">
												<label>Valor impuesto</label>
												<v-autocomplete
													v-model="clave_valor_impuesto_general"
													:items="todos_valores_tasas"
													item-text="VALOR_MAXIMO"
													return-object
													placeholder="Selecciona una opción"
													outlined
													dense
													clearable
													no-data-text="No se encontraron resultados"
													attach
													:disabled="clave_tipo_factor_general != 'Tasa'"
												></v-autocomplete>
											</div>
										</div>
										<div class="col-3 d-flex align-items-center">
											<button type="button" class="btn btn-light-primary" @click="llenar_todos_impuestos()">
												Llenar 
											</button>
										</div>
									</div>
									<v-form ref="formimpuesto" v-model="form_impuestos" lazy-validation>
										<table id="tabla-productos-sin-impuestos" class="table table-separate table-head-custom table-checkable">
											<thead>
												<tr>
													<th> SKU </th>
													<th> NOMBRE </th>
													<th> IMPUESTOS </th>
													<th> TIPO FACTOR </th>
													<th> VALOR IMPUESTO </th>
												</tr>
											</thead>
											<tbody>
												<template v-for="(producto, index) in productos_sin_impuestos">
													<tr v-if="!producto.ID_FAC_IMP_ALMACEN">
														<td>{{producto.SKU}}</td>
														<td>{{producto.NOMBRE_PRODUCTO}}</td>
														<td>
															<v-autocomplete class="" 
															v-model="producto.CLAVE_IMPUESTO" 
															:items="todos_impuestos" 
															item-text="IMPUESTO" 
															return-object 
															outlined 
															dense 
															clearable 
															no-data-text="No se encontraron resultados" 
															attach 
															:rules="[v => !!v || 'Seleccione un impuesto']"
															:disabled="producto.FISCALES == 'CATALOGO_MASTER'"
															>
															</v-autocomplete>
														</td>
														<td>
															<v-autocomplete class="" v-model="producto.TIPO_FACTOR" :items="todos_tipo_factor" item-text="CLAVE" item-value="CLAVE" outlined dense clearable no-data-text="No se encontraron resultados" attach @change="() => actualizar_tipo_factor(index)" :rules="[v => !!v || 'Seleccione un tipo de factor']" :disabled="producto.FISCALES == 'CATALOGO_MASTER'">
															</v-autocomplete>
														</td>
														<td>
															<v-autocomplete class="" v-model="producto.VALOR_ASIGNADO_IMPUESTO" :items="todos_valores_tasas"  item-text="VALOR_MAXIMO" return-object outlined dense clearable no-data-text="No se encontraron resultados" attach :disabled="producto.TIPO_FACTOR != 'Tasa' || producto.FISCALES == 'CATALOGO_MASTER'" :rules="[v => !!v || 'Seleccione un valor de impuesto']">
															</v-autocomplete>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</v-form>
								</div>
								<!--end: Wizard Step 2-->

								<!--begin: Wizard Actions-->
								<div class="d-flex justify-content-between border-top mt-5 pt-10">
									<div class="mr-2">
										<button type="button" class="btn btn-light-primary font-weight-bolder text-uppercase px-9 py-4" @click="set_step_wizard(1);" v-show="step_actual == 2">Anterior</button>
									</div>
									<div>
										<button type="button" class="btn btn-primary font-weight-bolder text-uppercase px-9 py-4" @click="guardar()" v-show="step_actual == 2">Guardar</button>
										<button type="button" class="btn btn-primary font-weight-bolder text-uppercase px-9 py-4" @click="set_step_wizard(2);" v-show="step_actual == 1">Siguiente</button>
									</div>
								</div>
								<!--end: Wizard Actions-->
							</form>
							<!--end: Wizard Form-->
						</div>
					</div>
					<!--end: Wizard Body-->
				</div>
				<!--end: Wizard-->
			</div>
		</div>
	</div>
</div>