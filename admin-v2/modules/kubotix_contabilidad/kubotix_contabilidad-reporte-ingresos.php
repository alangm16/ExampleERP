<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Reporte de Ingresos</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="ml-2 btn-group">
				<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
									<select v-model="cliente_elegido" ref="select_cliente" @change="actualizar_cliente_elegido" class="form-control form-control-sm form-control-solid" data-var-name="cliente_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente" v-select2-appsearch>
										<option :value="null">Todos los clientes</option>
										<option v-for="cliente in lista_clientes" :value="cliente.ID" :data-cliente-nombre="cliente.NOMBRE">{{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
									</select>
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label>Elige un almacen</label> <br>
									<select v-model="almacen_elegido" ref="select_almacen" @change="actualizar_almacen_elegido" class="form-control form-control-sm form-control-solid" data-var-name="almacen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacen" v-select2-appsearch>
										<option :value="null">Todos los almacenes</option>
										<option v-for="almacen in lista_almacenes" :value="almacen.ID" :data-almacen-nombre="almacen.NOMBRE_ALMACEN">{{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
									</select>
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label>Elige un proveedor</label> <br>
									<select v-model="proveedor_elegido" ref="select_proveedor" @change="actualizar_proveedor_elegido" class="form-control form-control-sm form-control-solid" data-var-name="proveedor_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor" v-select2-appsearch>
										<option :value="null">Todos los proveedores</option>
										<option v-for="proveedor in lista_proveedores" :value="proveedor.ID" :data-proveedor-nombre="proveedor.NOMBRE">{{ proveedor.NOMBRE }}</option>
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
				<a @click="aplicar_filtros()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<!-- Terminan filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">

			<div class="btn-group">
				<button type="button" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" @click="descargar_archivo()"><i class="fas fa-file-download icon-lg"></i> Descargar</button>
				<!--
				<button type="button" class="btn btn-light-primary dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
					<span class="sr-only">Toggle Dropdown</span>
				</button>
				<div class="dropdown-menu" aria-labelledby="dropdownMenuReference">
					<a @click="" class="dropdown-item"> <i class="fas fas fa-file-excel icon-lg pr-3 text-primary"></i> es</a>
				</div>
				-->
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
									<th>NO. CUENTA</th>
									<th>ALMACEN</th>
									<th>CÓDIGO REMISIÓN</th>
									<th>CLIENTE</th>
									<th>DESCRIPCION</th>
									<th>REFERENCIA</th>
									<th>PROVEEDOR</th>
									<th>SKU</th>
									<th>PRODUCTO</th>
									<th>UNIDADES</th>
									<th>COSTO UNITARIO</th>
									<th>SUBTOTAL</th>
									<th>MONTO</th>
									<th>FORMA DE PAGO</th>
									<th>FECHA</th>
									<th>USUARIO</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_registros && lista_registros.length > 0">
									<tr v-for="registro in lista_registros" role="row" class="odd">
										<td>{{registro.ID_INGRESO}}</td>
										<td>{{registro.NO_CUENTA}}</td>
										<td>{{registro.NOMBRE_ALMACEN}}</td> <!-- Mostrar el nombre del almacen -->
										<td>{{registro.CÓDIGO_REMISIÓN}}</td>
										<td>{{registro.NOMBRE_CLIENTE}}</td> <!-- Mostrar el nombre del cliente -->
										<td v-if="registro.DESCRIPCION">{{registro.DESCRIPCION}}</td>
										<td v-else class="text-muted">- Sin Descripcion -</td>
										<td v-if="registro.REFERENCIA">{{registro.REFERENCIA}}</td>
										<td v-else class="text-muted">- Ninguna -</td>
										<td>{{registro.NOMBRE_PROVEEDOR}}</td>
										<td>{{registro.ISBN}}</td>
										<td>{{registro.NOMBRE_PRODUCTO}}</td>
										<td>{{registro.UNIDADES_COBRADAS}}</td>
										<td>{{registro.COSTO_UNITARIO}}</td>
										<td>{{registro.SUBTOTAL}}</td>
										<td>{{registro.MONTO_DEL_INGRESO}}</td>
										<td>{{registro.FORMA_DE_PAGO}}</td>
										<td>{{registro.FECHA_DEL_INGRESO}}</td>
										<td>{{registro.USUARIO_CREADOR_DEL_INGRESO}}</td>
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

						<div v-if="lista_registros && lista_registros.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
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

					<!-- Tabla oculta para generar el excel -->
					<div style="display: none!important;">
						<table class="table" id="tabla-reporte-ingreso" :data-cols-width="colum_excel_reporte">
							<thead class="thead">
								<tr>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">ID</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">NO. CUENTA</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">ALMACEN</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">CLIENTE</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">DESCRIPCION</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">REFERENCIA</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">FORMA DE PAGO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">CÓDIGO REMISIÓN</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PROVEEDOR</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SKU</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRODUCTO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRECIO DE VENTA</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">UNIDADES</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">COBRADO POR UNIDAD</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SUBTOTAL</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">MONTO</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">FECHA</th>
									<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">USUARIO</th>

								</tr>
							</thead>
							<tbody>
								<template v-for="(info, infoIndex) in datos_excel_agrupados">
									<tr v-for="(item, itemIndex) in info" :key="item.ID_INGRESO + item.No_CUENTA + itemIndex" role="row" class="odd">
										<!-- <td data-a-h="center">{{item.ID_INGRESO}}</td> -->
										<!-- <td data-a-h="center">{{item.NO_CUENTA}}</td> -->
									    <template v-if="itemIndex === 0" >
											<td v-if="item.ID_INGRESO" data-a-h="center">{{item.ID_INGRESO}}</td>
											<td v-if="item.NO_CUENTA" data-a-h="center">{{item.NO_CUENTA}}</td>
											<td v-else data-a-h="center">Sin numero de cuenta</td>
											<td v-if="item.NOMBRE_ALMACEN" data-a-h="center">{{item.NOMBRE_ALMACEN}}</td>
											<td v-else data-a-h="center">Sin nombre de almacen</td>
											<td v-if="item.NOMBRE_CLIENTE" data-a-h="center">{{item.NOMBRE_CLIENTE}}</td>
											<td v-else data-a-h="center">Sin nombre de cliente</td>
											<td v-if="item.DESCRIPCION" data-a-h="center">{{item.DESCRIPCION}}</td>
											<td v-else data-a-h="center">Sin Descripcion</td>
											<td v-if="item.REFERENCIA" data-a-h="center">{{item.REFERENCIA}}</td>
											<td v-else data-a-h="center">Ninguna</td>
											<td data-a-h="center">{{item.FORMA_DE_PAGO}}</td>
										</template>
										<template v-else >
											<td data-a-h="center"></td>
											<td data-a-h="center"></td>
											<td data-a-h="center"></td>
											<td data-a-h="center"></td>
											<td data-a-h="center"></td>
											<td data-a-h="center"></td>
											<td data-a-h="center"></td>
										</template>
										<td data-a-h="center">{{item.CÓDIGO_REMISIÓN}}</td>
										<td data-a-h="center">{{item.NOMBRE_PROVEEDOR}}</td>
										<td data-a-h="center">{{item.ISBN}}</td>
										<td data-a-h="center">{{item.NOMBRE_PRODUCTO}}</td>
										<td data-a-h="center">{{item.PRECIO_VENTA_PUBLICO}}</td>
										<td data-a-h="center">{{item.UNIDADES_COBRADAS}}</td>
										<td data-a-h="center">{{item.COSTO_UNITARIO}}</td>
										<td data-a-h="center">{{item.SUBTOTAL}}</td>
										<template v-if="itemIndex === 0" >
											<td v-if="item.MONTO_DEL_INGRESO" data-a-h="center">{{item.MONTO_DEL_INGRESO}}</td>
										</template>
										<template v-else >
											<td data-a-h="center"></td>
										</template>
										<td data-a-h="center">{{item.FECHA_DEL_INGRESO}}</td>
										<td data-a-h="center">{{item.USUARIO_CREADOR_DEL_INGRESO}}</td>
									</tr>
								</template>
							</tbody>
						</table>
					</div>
					<!-- Termina tabla oculta para generar el excel -->

				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>