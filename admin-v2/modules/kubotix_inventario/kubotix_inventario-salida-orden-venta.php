<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Órdenes de venta
			<span style="font-size: 1em; cursor: pointer"
					data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
					title="¿Qué es una salida por orden de venta?" data-content=" Es cuando enviamos los productos que un cliente nos compró. Los preparamos, los empacamos y los entregamos según lo que pidieron.">
					<sup>?</sup>
				</span>
			</h6>
			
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
                                    <select @click="" class="form-control form-control-sm form-control-solid" data-var-name="cliente_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente" v-select2-appsearch>
                                        <option :value="null">Todos los clientes</option>
                                        <option v-for="cliente in lista_clientes" :value="cliente.ID">{{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
                                    </select>
                                </div>  
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Elige un almacén</label> <br>
                                    <select @click="" class="form-control form-control-sm form-control-solid" data-var-name="almacen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" v-select2-appsearch>
                                        <option :value="null">Todos los almacenes</option>
                                        <option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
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

			<div class="ml-2" style="width: 8%">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<!-- Terminan filtros de búsqueda -->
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
									<th>FOLIO</th>
									<th>CLIENTE</th>
									<th>ALMACÉN</th>
									<th>ENVIO</th>
									<th>LLEGADA</th>
									<th>RECIBIDO</th>
									<th v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA">Envío Parcial
										<span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Campo: ENVIO PARCIAL" data-content="
												SI: existe un envio parcial de mercancía en la orden<br><br>
												NO: ningún movimiento de mercancía realizado en la orden
											">
											<sup>?</sup>
										</span>
									</th>
									<th>
										STATUS
										<span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Campo: STATUS" data-content="
												CREADA: Estado inicial (borrador)<br><br>
												CONFIRMADA: Orden cofirmada por Almacén<br><br>
												COMPLETADA: Orden recibida por Cliente<br><br>
												ENVIADA: Se ha realizado el proceso de salida del inventario<br><br>
												RECHAZADA: Orden rechazada o cancelada<br>
											">
											<sup>?</sup>
										</span>
									</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_ordenes.length > 0" >
									<tr role="row" class="odd" v-for="orden in lista_ordenes">
										<td>{{orden.CODIGO}}</td>
										<td>{{orden.CLIENTE}}</td>
										<td>{{orden.ALMACEN}}</td>
										<td>{{orden.PROGRAMADO}}</td>
										<td v-if="orden.ESTIMADO_LLEGADA">{{ orden.ESTIMADO_LLEGADA }}</td>
										<td v-else class="text-muted">- Aun sin datos -</td>
										<td v-if="orden.RECIBIDO">{{ orden.RECIBIDO }}</td>
										<td v-else class="text-muted">- Aun no se ha recibido -</td>
										<td v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA">
											<span v-if="orden.ENVIO_PARCIAL">SI</span>
											<span v-else class="text-muted">NO</span>
										</td>
										<td>
											<span class="label label-inline label-light-default font-weight-bold">
												{{orden.STATUS}}
											</span>
										</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" v-if="orden.STATUS == 'CONFIRMADA'" @click="dar_salida(orden.ID)">Dar salida</a>
													<!-- <a class="dropdown-item" v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA && orden.STATUS == 'CONFIRMADA'" @click="finalizar_envio(orden.ID)">Finalizar envío</a> -->
												</div>
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="8" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
                        		</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div class="col-12">
							<!--begin::Pagination-->
							<div v-if="lista_ordenes.length > 0" class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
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
	<!-- Formulario para enviar por método más seguro que permalink el id de la orden de salida a cargar -->
	<form id="form-cargar-detalle-salida" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_orden_salida" name="id_orden_salida" value="">
	</form>
	<!-- Fin form -->
</div>
