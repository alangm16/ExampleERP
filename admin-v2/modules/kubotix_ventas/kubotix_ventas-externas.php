<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Ventas externas</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 275px;">
					<!-- <form @submit.prevent="filtrar_ID_Codigo" class="input-group input-group-sm input-group-solid"> -->
					<div class="input-group input-group-sm input-group-solid">
						<!-- <input type="text" v-model="busqueda" placeholder="Busca por ID o Código" class="form-control"> -->
						<input type="text" v-model="busqueda" placeholder="Busca por codigo de venta" class="form-control" @keyup.enter="buscar()">
						<!-- <button type="submit" class="input-group-append"> -->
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
				<div class="ml-2">
					<select @click="" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" data-var-name="status_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un status" v-select2-appsearch>
						<option :value="null">Todos los status</option>
						<option v-for="status in lista_status" :value="status.STATUS">{{status.STATUS}}</option>
					</select>
				</div>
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
										<label>Elige un monto mínimo</label> <br>
										<input v-model="monto_minimo" type="text" placeholder="Busca por monto minimo" class="form-control">
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige un monto máximo</label> <br>
										<input v-model="monto_maximo" type="text" placeholder="Busca por monto maximo" class="form-control">
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige un cliente</label> <br>
										<select class="form-control form-control-sm form-control-solid" data-var-name="cliente_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente"  v-select2-appsearch>
											<option :value="null">Todos los clientes</option>
											<option v-for="cliente in lista_clientes" :value="cliente.ID">{{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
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
			<a href="./?view=kubotix_ventas-carga-ventas-externas&menu=kubotix_ventas-carga-ventas-externas" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Cargar archivo Excel para ventas"> Carga de ventas</a>
		</div>
	</div>
</div>

<!--begin: Test Table -->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;" v-cloak>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<!-- v-cloak -->
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em; height: 80vh!important; overflow-y: auto;">
					<div class="card-body table-responsive">
						<!--begin: Datatable id="datatable-movimientos"-->
						<!-- id="vue-tabla-ventas-externas" -->
						<table class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th style="width: 5%">ID</th>
									<th style="width: 5%">CÓDIGO DE VENTA</th>
									<th style="width: 10%">MONTO</th>
									<th style="width: 20%">DESCRIPCIÓN</th>
									<th style="width: 5%">STATUS</th>
									<th style="width: 10%">FECHA DE MOVIMIENTO</th>
									<th style="width: 10%">FECHA CREACIÓN</th>
									<th style="width: 10%">CLIENTE</th>
									<th style="width: 5%">ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template>
									<!-- <tr role="row" class="odd" :class="producto.INCIDENCIA_GENERAL" style="vertical-align: middle;" :key="index_producto" > -->
									<tr v-for="producto in lista_ventas_externas" :key="producto.ID" role="row" class="odd" style="vertical-align: middle;">
										<td>{{producto.ID}}</td>
										<td>{{producto.CODIGO_VENTA}}</td>
										<td>{{producto.MONTO}}</td>
										<td>{{producto.DESCRIPCION}}</td>
										<td>
											<span class="label label-inline label-light-default font-weight-bold">
												{{producto.STATUS}}
											</span>
										</td>
										<td>{{producto.FECHA_MOVIMIENTO}}</td>
										<td>{{producto.FECHA_CREACION}}</td>
										<td>{{producto.CLIENTE}}</td>
										<td class="text-center">
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<button @click="mostrar_detalles(producto.ID)" class="dropdown-item">Ver detalle</button>
												</div>
											</div>
										</td>
										
									</tr>
								</template>
								<template v-if="lista_ventas_externas.length === 0">
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber cargado un archivo</h5>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<!--end: Datatable-->
					</div>

				


					<!--begin::Pagination-->
						<div v-if="lista_ventas_externas.length > 0" class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-10" >
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid mr-6 my-auto ml-1" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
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
						</div>
					<!--end:: Pagination-->

				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	
</div>
	<!--end: Test table -->
<!--begin:: Modal (Detalles de venta) -->
<div class="modal fade bd-example-modal-lg" id="vue-modal-detalles" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-detalles-label">
					Detalles de venta externa
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body justify-content-center">
				<table class="table table-separate table-head-custom table-checkable" id="datatable-articulos">
					<thead>
						<tr>
							<th></th>
							<th>ID</th>
							<th>ID Venta</th>
							<th style="min-width: 100px; max-width: 300px;">PRODUCTO</th>
							<th>PRECIO UNITARIO
							</th>
							<th>CANTIDAD
							<!-- <span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Campo: CANTIDAD" data-content="
											Representa cuantos artículos de el producto fueron vendidos.<br><br>
										">
										<sup>?</sup>
									</span>
							</th> -->
							<th>TOTAL</th>
						</tr>
					</thead>
					<tbody  id="tabla_detalles">
						<!-- v-for="(t, index) in detalles" -->
						<template v-for="(t, index) in lista_ventas_detalladas">
							<tr role="row" class="odd" @click="alternar_contraer_expandir(index)">
								<td>
									<span class="icon-arrow" v-show="t.CARACTERISTICAS.length > 0">
										<i class="fas" :class="t.CARACTERISTICAS_VISIBILE == 0? 'fa-chevron-right' : 'fa-chevron-down'" ></i>
									</span>
								</td>
								<td>{{t.ID}}</td>
								<td>{{t.ID_VENTAS}}</td>
								<td style="min-width: 100px; max-width: 300px;">{{t.PRODUCTO}}</td>
								<td>${{t.PRECIO_UNITARIO}}</td>
								<td>{{t.CANTIDAD}}</td>
								<td>${{t.PRECIO_TOTAL}}</td>
							</tr>
							<tr role="row" class="odd" class="collapse" v-show="t.CARACTERISTICAS_VISIBILE == 1" v-if="t.CARACTERISTICAS.length > 0">
								<td colspan="7">
									<div class="container">
										<div class="row">
											<div class="col-3" v-for="(caracteristica, index) in t.CARACTERISTICAS">
												<div class="font-weight-bold">
													<p class="text-muted">{{caracteristica.CARACTERISTICA}}: <span class="text-dark-75">{{caracteristica.DETALLE}}</span></p>
												</div>
											</div>
										</div>
									</div>
								</td>
							</tr>
						</template>
					</tbody>
				</table>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					Cerrar
				</button>
			</div>
		</div>
	</div>
</div>
<!--end:: Modal (Detalles de venta) -->

<script src="assets/js/pages/features/miscellaneous/xlsx.js"></script>