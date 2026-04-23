<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Devoluciones de compras
			<!-- <span style="font-size: 1em; cursor: pointer"
					data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
					title="¿Qué es una entrada por orden de devolución?" data-content=" Es cuando regresamos los productos que un cliente nos compró pero al recibirlos decidio devolverlos.">
					<sup>?</sup>
				</span> -->
			</h6>
			
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="ml-2" style="width: 14%">
				<select @click="" class="form-control form-control-sm form-control-solid" v-model="proveedor_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor">
					<option :value="null">Todos los proveedores</option>
					<option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.ID }} - {{ proveedor.NOMBRE }}</option>
				</select>
			</div>

			<div class="ml-2" style="width: 14%">
				<select @click="" class="form-control form-control-sm form-control-solid" v-model="almacen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén">
					<option :value="null">Todos los almacenes</option>
					<option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.ID }} - {{ almacen.NOMBRE_ALMACEN }}</option>
				</select>
			</div>

			<div class="ml-2" style="width: 5%">
				<span class="px-3 font-size-base ml-2">Desde: </span>
			</div>
			<div class="ml-2" style="width: 12%">
				<input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_inicial">
			</div>

			<div class="ml-2" style="width: 5%">
				<span class="px-3 font-size-base ml-2">Hasta: </span>
			</div>
			<div class="ml-2" style="width: 12%">
				<input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_final">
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
									<th>PROVEEDOR</th>
									<th>ALMACÉN</th>
									<!-- <th>ENVIO</th>
									<th>LLEGADA</th> -->
									<th class="text-center">CANTIDAD POR DEVOLVER</th>
									<th>
										STATUS
										<span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Campo: STATUS" data-content="
												CREADA: Estado inicial (borrador)<br><br>
												INGRESADA: Devolución confirmada por inventario<br><br>
												DEVUELTA: Devolución recibida por almacén<br>
											">
											<sup>?</sup>
										</span>
									</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_ordenes.length > 0" >
									<tr role="row" class="odd" v-for="orden in lista_ordenes">
										<td>
											<a>{{orden.FOLIO_DEVOLUCION}}</a><br>
											<a class="text-muted">{{orden.CODIGO}}</a>
										</td>
										<td>{{orden.PROVEEDOR}}</td>
										<td>{{orden.ALMACEN}}</td>
										<td class="text-center" v-if="orden.POR_DEVOLVER">{{ orden.POR_DEVOLVER }} productos</td>			
										<td class="text-center" v-else> 0 productos</td>										
										<td>
											<span class="label label-inline label-light-default font-weight-bold">
												{{orden.STATUS_DEVOLUCION}}
											</span>
										</td>
										<td v-if="orden.STATUS_DEVOLUCION != 'DEVUELTA' && orden.STATUS_DEVOLUCION != 'CANCELADA'" class="text-center">
											<div class="btn-group dropdown" >
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" v-if="orden.STATUS_DEVOLUCION == 'CREADA'" @click="dar_salida(orden.FOLIO_DEVOLUCION, orden.ID_ORDEN_ENTRADA)">Dar salida</a>
													<a class="dropdown-item" v-if="orden.STATUS_DEVOLUCION == 'ENVIADA'" data-toggle="modal" data-target="#modal-forma-financiera" @click="variables_forma_financiera(orden.FOLIO_DEVOLUCION, orden.ID_ORDEN_ENTRADA)">Completar</a>
													<a class="dropdown-item" v-if="orden.STATUS_DEVOLUCION == 'CREADA'" @click="cancelar_devolucion(orden.FOLIO_DEVOLUCION, orden.ID_ORDEN_ENTRADA)">Cancelar</a>
												</div>
											</div>
										</td>
										<td v-else class="text-center"> - </td>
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
	<form id="form-cargar-detalle-entrada" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_orden_entrada" name="id_orden_entrada" value="">
		<input type="hidden" id="folio_devolucion" name="folio_devolucion" value="">
	</form>
	<!-- Fin form -->
	<div class="modal fade" id="modal-forma-financiera" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Seleccionar forma financiera de devolución</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
				<div class="btn-group-vertical" role="group" aria-label="Vertical button group" style="width: 100%;">
					<button v-for="forma in lista_formas" type="button" class="btn btn-outline-secondary btn-lg" @click="seleccionar_forma_financiera('NOTA DE CREDITO')">
						{{forma}}
					</button>
				</div>
            </div>
            <div class="modal-footer">
            	<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

</div>
