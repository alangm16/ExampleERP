<?php
$selected_tab = $_REQUEST['operation'];
$selected_tab_modal_datos = $_REQUEST['operation'];
if (!$selected_tab && !$selected_tab_modal_datos) {
	$selected_tab = "view_tab_analisis";
	$selected_tab_modal_datos = "view_tab_modal_empresa";
}
if (!$selected_tab_modal_datos)
	$selected_tab_modal_datos = "view_tab_modal_empresa";
?>
<script>
	var global_selected_tab = '<?= $selected_tab ?? '' ?>';
	var global_selected_tab_modal_datos = '<?= $selected_tab_modal_datos ?? '' ?>';	
</script>

<style>
	.apexcharts-title-text {
		font-weight: 600 !important;
	}

	.textarea-disabled-white:disabled {
		background-color: #ffffff !important;
		color: #000000 !important;
		opacity: 1 !important;
		cursor: not-allowed;
	}
</style>

<div class="d-flex flex-column-fluid py-0" style="margin-top: -4vh;">
	<!--begin::Container-->
	<div class="container-fluid">
		<!--begin::Profile 2-->
		<div class="d-flex flex-row">
			<!--begin::Aside-->
			<div class="flex-row-auto offcanvas-mobile w-300px w-xl-350px" style="max-height: 80vh!important;"
				id="vue-left-column" id="kt_profile_aside" v-cloak>
				<!--begin::Card-->
				<div class="card card-custom" style="max-height: 35 vh!important;">
					<!--begin::Body-->
					<div class="card-body mt-2">
						<!--begin::User-->
						<div class="text-center" v-cloak>
							<div class="symbol symbol-60 symbol-circle symbol-xl-90">
								<div class="symbol-label"
									style="background-image:url('assets/media/clever/no-image.png'); background-position-y: -1px; border: 1px solid #EEF1F3;">
								</div>
								<i class="symbol-badge symbol-badge-bottom bg-success"
									v-if="cliente.ARCHIVADO == '0'"></i>
								<i class="symbol-badge symbol-badge-bottom bg-danger" v-else></i>
							</div>
							<h4 class="font-weight-bold my-2">{{cliente.NOMBRE}}</h4>
							<div class="text-muted mb-2">
								<i class="la la-map-marker mr-2 font-size-lg"></i>
								{{cliente.DIRECCION}}
							</div>
							<div class="text-muted mb-2">
								<i class="flaticon2-new-email mr-2 font-size-lg"></i>
								{{cliente.EMAIL}}
							</div>
							<div class="text-muted mb-2">
								<i class="flaticon2-phone mr-2 font-size-lg"></i>
								{{cliente.TELEFONO_1}}
							</div>
							<span class="label label-light-success label-inline font-weight-bold label-lg"
								v-if="cliente.ARCHIVADO == '0'">Activo</span>
							<span class="label label-light-danger label-inline font-weight-bold label-lg"
								v-else>Inactivo</span>
						</div>
						<!--end::User-->
					</div>
					<!--end::Body-->
				</div>
				<!--end::Card-->
				<div class="card card-custom mt-5" style="max-height: 45vh!important;">
					<!--begin::Header-->
					<div class="card-header h-auto py-4">
						<div class="card-title">
							<h3 class="card-label">
								Datos generales
							</h3>
						</div>
						<div class="card-toolbar" data-toggle="tooltip" data-placement="top"
							data-original-title="Actualizar datos del cliente">
							<button @click="show_modal_editar()"
								class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2">Editar</button>
						</div>
					</div>
					<!--end::Header-->
					<!--begin::Body-->
					<div class="card-body py-4" v-cloak>
						<div data-scroll="true" style="max-height: 32vh!important; overflow-x: hidden!important;">
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Titular
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.TITULAR}}
									</a>
									<!--end::Title-->
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										RFC:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.RFC ? cliente.RFC : '-Por definir'}}
									</a>
									<!--end::Title-->
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Razón social:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.RAZON_SOCIAL ? cliente.RAZON_SOCIAL : '-Por definir'}}
									</a>
									<!--end::Title-->
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Banco:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.BANCO ? cliente.BANCO : '-Por definir'}}
									</a>
									<!--end::Title-->
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Número de cuenta:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.NO_CUENTA ? cliente.NO_CUENTA : '-Por definir'}}
									</a>
									<!--end::Title-->
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Clabe interbancaria:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.CLABE_INTERBANCARIA ? cliente.CLABE_INTERBANCARIA : '-Por definir'}}
									</a>
									<!--end::Title-->
								</div>
							</div>
						</div>
					</div>
					<!--end::Body-->
				</div>
			</div>
			<!--end::Aside-->
			<!--begin::Content-->
			<div class="flex-row-fluid ml-lg-8">
				<div class="card card-custom gutter-b">
					<!--begin::Header-->
					<div class="card-header card-header-tabs-line" id="vue-tabs">
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x"
								role="tablist">
								<li class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab == 'view_tab_analisis') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_analisis">
										<span class="nav-text">Análisis</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab == 'view_tab_productos') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_productos">
										<span class="nav-text">Productos</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab == 'view_tab_cxc') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_cxc">
										<span class="nav-text">Cuentas</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab == 'view_tab_colocacion') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_colocacion">
										<span class="nav-text">Colocación</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab == 'view_tab_contactos') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_contactos">
										<span class="nav-text">Contactos</span>
									</a>
								</li>
								<li class="nav-item mr-3" v-if="VNT_GRL_PERMITIR_VENTAS_EXTERNAS">
									<a class="nav-link <?php if ($selected_tab == 'view_tab_ventas_externas') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_ventas_externas">
										<span class="nav-text">Ventas externas</span>
									</a>
								</li>
								<li v-if="FEATURE_NUBEESTANCIA" class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab == 'view_tab_notas') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_notas">
										<span class="nav-text">Notas y comentarios</span>
									</a>
								</li>
								<li v-if="FEATURE_NUBEESTANCIA" class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab == 'view_tab_crm') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_crm">
										<span class="nav-text">CRM</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<!--end::Header-->
					<!--begin::Body-->
					<div class="card-body px-0">
						<div class="tab-content" style="max-height: 70vh!important;">
							<div class="tab-pane <?php if ($selected_tab == 'view_tab_analisis') {
								echo 'active';
							} ?>"
								id="view_tab_analisis" role="tabpanel">
								<div data-scroll="true" style="height: 70vh!important; max-height: 70vh!important;">
									<div class="row" v-cloak>
										<div class="col-6 pl-11">
											<h6 style="font-weight:600; font-size: 1.1em">Compras unidad por mes</h6>
										</div>
										<div class="col-4">

										</div>
										<div class="col-2 pr-12">
											<select v-model="anio_seleccionado" @change="grafica_compras_tiempo"
												id="anio_filtro" class="form-control form-control-sm"
												data-toggle="tooltip" data-placement="top"
												data-original-title="Seleccione un año para filtrar los resultados">
												<option v-for="anio in lista_anios" :key="anio" :value="anio">{{ anio }}
												</option>
											</select>
										</div>
										<div class="col-12 px-10 mt-2">
											<div id="grafica_compras_tiempo"></div>
										</div>
									</div>
									<div class="row" v-cloak>
										<div class="col-6 px-8">
											<div id="grafica_proveedores_mas_ventas"></div>
										</div>
										<div class="col-6 px-8">
											<div id="grafica_productos_mas_compras"></div>
										</div>
									</div>
								</div>

							</div>
							<div class="tab-pane <?php if ($selected_tab == 'view_tab_productos') {
								echo 'active';
							} ?>"
								id="view_tab_productos" role="tabpanel">
								<div class="container-fluid my-auto" v-cloak>
									<div>
										<div
											class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
											<div class="w-75">
												<div class="input-group">
													<input v-on:keyup.enter="buscar()" v-model="busqueda" type="text"
														placeholder="Busca por sku o nombre del producto"
														class="form-control mr-3" data-toggle="tooltip"
														data-placement="top"
														data-original-title="Ingrese el nombre del producto">

													<select
														class="form-control form-control-sm form-control-solid ml-3 px-3"
														data-toggle="tooltip" data-placement="top"
														data-original-title="Selecciona un proveedor"
														data-var-name="proveedor_elegido"
														v-select2-app-productos-cliente>
														<option :value="null">Todos los proveedores</option>
														<option v-for="proveedor in lista_proveedores"
															:value="proveedor.ID"> {{ proveedor.NOMBRE }} ({{
															proveedor.CLAVE }})</option>
													</select>

													<a class="btn btn-light-primary font-weight-bold font-size-base  ml-3"
														@click="buscar">Buscar</a>
												</div>
											</div>
											<div class="container w-25 text-right">
												<div class="row">
													<div class="col-12 text-dark-50 font-weight-bold">
														{{total_de_registros?? 0}} productos
													</div>
												</div>
											</div>
										</div>
									</div>

									<hr />
									<table id="datatable-productos"
										class="table table-separate  table-head-custom table-checkable">
										<thead class="bg-white" style="top: 95px;">
											<tr>
												<th style="width: 13%!important;">SKU</th>
												<th style="width: 42%!important;">PRODUCTO</th>
												<th style="width: 15%!important;">PROVEEDOR</th>
												<th style="width: 15%!important;">UNIDADES</th>
												<th style="width: 15%!important;">SUBTOTAL</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true"
										style="height: 45vh!important; max-height: 45vh!important;">
										<table id="datatable-productos"
											class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="productos.length > 0">
													<tr role="row" class="odd" v-for="producto in productos">
														<td style="width: 13%!important;">
															{{producto.SKU}}
														</td>
														<td style="width: 42%!important;">
															<div class="font-weight-bold font-size-lg">
																{{producto.NOMBRE_PRODUCTO}} </div>
														</td style="width: 15%!important;">
														<td>
															<div class="font-weight-bold font-size-lg mb-0">
																{{producto.PROVEEDOR}} </div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0">
																{{producto.CANTIDAD_PRODUCTOS}} </div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0">
																{{producto.SUBTOTAL?
																producto.SUBTOTAL.toLocaleString('es-MX', { style:
																'currency', currency: 'MXN' }) : '$ 0.00'}} </div>
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado
																resultados.</h2>
															<h5 class="text-dark-50">
																<i class="fa fa-info-circle"></i>
																Asegurese de limpiar los filtros de busqueda
															</h5>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>
									<!-- Start of Pagination -->
									<div class="col-12" v-if="productos.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center mt-3 flex-wrap w-100"
											v-show="productos.length > 0">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>
												<!-- Select de registros visibles por página en tabla-->
												<div class="mr-6 my-auto ml-3">
													<select @change="cambiar_cantidad_registros"
														class="form-control form-control-sm form-control-solid px-6"
														v-model="registros_elegidos" data-toggle="tooltip"
														data-placement="top"
														data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidad_de_registros"
															:value="item">{{ item }} registros</option>
													</select>
												</div>
												<a @click="mover_pagina(1)"
													v-bind:class="(pagina_actual==1)?'disabled':''"
													class="btn btn-icon btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-double-arrow-back icon-xs"></i>
												</a>
												<a @click="mover_pagina(pagina_actual-1)"
													v-bind:class="(pagina_actual==1)?'disabled':''"
													class="btn btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
												</a>
												<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de
													{{total_de_paginas}}</span>
												<a @click="mover_pagina(pagina_actual+1)"
													v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
													class="btn btn-sm btn-light mr-2 my-1">
													Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
												</a>
												<a @click="mover_pagina(total_de_paginas)"
													v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
													class="btn btn-icon btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-double-arrow-next icon-xs"></i>
												</a>
											</div>
										</div>
										<!--end:: Pagination-->
									</div>
									<!-- End of Pagination -->
								</div>

							</div>
							<div class="tab-pane <?php if ($selected_tab == 'view_tab_cxc') {
								echo 'active';
							} ?>"
								id="view_tab_cxc" role="tabpanel">
								<div class="container-fluid my-auto" v-cloak>
									<div class="container">
										<div class="row mb-2">
											<div class="col-12 text-center">
												<h3>Resumen</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-4"> <b>Total general: </b> {{cuentas.TOTAL_GENERAL?
												(cuentas.TOTAL_GENERAL).toLocaleString('es-MX', { style: 'currency',
												currency: 'MXN' }) : '$ 0.00'}}</div>
											<div class="col-4"> <b>Por cobrar general: </b>{{cuentas.POR_COBRAR_GENERAL?
												(cuentas.POR_COBRAR_GENERAL).toLocaleString('es-MX', { style:
												'currency', currency: 'MXN' }) : '$ 0.00'}}</div>
											<div class="col-4"> <b>Cobrado general: </b> {{cuentas.COBRADO_GENERAL?
												(cuentas.COBRADO_GENERAL).toLocaleString('es-MX', { style: 'currency',
												currency: 'MXN' }) : '$ 0.00'}}</div>

											<div class="col-12"></div>

											<div class="col-4"> <b>Total confirmado: </b> {{cuentas.TOTAL_CONFIRMADO?
												(cuentas.TOTAL_CONFIRMADO).toLocaleString('es-MX', { style: 'currency',
												currency: 'MXN' }) : '$ 0.00'}}</div>
											<div class="col-4"> <b>Por cobrar confirmado: </b>
												{{cuentas.POR_COBRAR_CONFIRMADO?
												(cuentas.POR_COBRAR_CONFIRMADO).toLocaleString('es-MX', { style:
												'currency', currency: 'MXN' }) : '$ 0.00'}}</div>
											<div class="col-4"> <b>Cobrado confirmado: </b>
												{{cuentas.COBRADO_CONFIRMADO?
												(cuentas.COBRADO_CONFIRMADO).toLocaleString('es-MX', { style:
												'currency', currency: 'MXN' }) : '$ 0.00'}}</div>
											<div class="col-4"> <b>Notas de credito: </b> {{cuentas.MONTO_NOTA_CREDITO?
												cuentas.MONTO_NOTA_CREDITO.toLocaleString('es-MX', { style: 'currency',
												currency: 'MXN' }) : '$ 0.00'}}</div>
										</div>
									</div>
									<hr />
									<table id="datatable-cuentas pl-6"
										class="table table-separate  table-head-custom table-checkable">
										<thead class="bg-white" style="top: 24px;">
											<tr>
												<th style="width: 40%!important;">GENERALES</th>
												<th style="width: 20%!important;">MONTO</th>
												<th style="width: 20%!important;">A PAGAR</th>
												<th style="width: 20%!important;">PAGADO</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true"
										style="height: 45vh!important; max-height: 45vh!important;">
										<table id="datatable-cuentas pl-6"
											class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template
													v-if="cuentas.LISTA_CUENTAS && cuentas.LISTA_CUENTAS.length > 0">
													<tr role="row" class="odd" v-for="cuenta in cuentas.LISTA_CUENTAS">
														<td style="width: 40%!important;">
															<div class="d-flex align-items-center">
																<div class="ml-4">
																	<div
																		class="text-dark-75 font-weight-bold font-size-lg mb-0">
																		{{cuenta.TIPO_CUENTA}}
																	</div>
																	<a href="#"
																		class="text-muted font-weight-bold text-hover-primary"
																		v-if="cuenta.CODIGO_INTERNO">De la orden:
																		{{cuenta.CODIGO_INTERNO}}</a>
																	<br>
																	<SPAN href="#"
																		class="text-muted font-weight-bold text-hover-primary"
																		v-if="cuenta.CODIGO_INTERNO"><b>({{cuenta.STATUS}})</b></SPAN>
																	<span class="text-muted" v-else>

																	</span>
																</div>
															</div>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg">
																{{cuenta.MONTO_PAGABLE.toLocaleString('es-MX', { style:
																'currency', currency: 'MXN' })}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg mb-0">
																{{cuenta.SALDO.toLocaleString('es-MX', { style:
																'currency', currency: 'MXN' })}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg mb-0">
																{{cuenta.PAGADO.toLocaleString('es-MX', { style:
																'currency', currency: 'MXN' })}} </div>
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado
																resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i>
																Asegurese de limpiar los filtros de busqueda</h5>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>
									<!-- Start of Pagination -->
									<div class="col-12"
										v-if="cuentas.LISTA_CUENTAS && cuentas.LISTA_CUENTAS.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap w-100">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>
												<!-- Select de registros visibles por página en tabla-->
												<div class="mr-6 my-auto ml-3">
													<select @change="cambiar_cantidad_registros"
														class="form-control form-control-sm form-control-solid px-6"
														v-model="registros_elegidos" data-toggle="tooltip"
														data-placement="top"
														data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidad_de_registros"
															:value="item">{{ item }} registros</option>
													</select>
												</div>
												<a @click="mover_pagina(1)"
													v-bind:class="(pagina_actual==1)?'disabled':''"
													class="btn btn-icon btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-double-arrow-back icon-xs"></i>
												</a>
												<a @click="mover_pagina(pagina_actual-1)"
													v-bind:class="(pagina_actual==1)?'disabled':''"
													class="btn btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
												</a>
												<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de
													{{total_de_paginas}}</span>
												<a @click="mover_pagina(pagina_actual+1)"
													v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
													class="btn btn-sm btn-light mr-2 my-1">
													Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
												</a>
												<a @click="mover_pagina(total_de_paginas)"
													v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
													class="btn btn-icon btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-double-arrow-next icon-xs"></i>
												</a>
											</div>
										</div>
										<!--end:: Pagination-->
									</div>
									<!-- End of Pagination -->
								</div>
							</div>
							<div class="tab-pane <?php if ($selected_tab == 'view_tab_colocacion') {
								echo 'active';
							} ?>"
								id="view_tab_colocacion" role="tabpanel">
								<div class="container-fluid my-auto" v-cloak>
									<div class="">
										<div
											class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
											<div class="w-50">
												<div class="input-group">
													<input v-on:keyup.enter="buscar()" v-model="busqueda" type="text"
														placeholder="Busca por sku o nombre del producto"
														class="form-control mr-3" data-toggle="tooltip"
														data-placement="top"
														data-original-title="Ingrese el nombre del producto">

													<a class="btn btn-light-primary font-weight-bold font-size-base  ml-3"
														@click="buscar">Buscar</a>
													<a class="btn btn-light-primary font-weight-bold font-size-base  ml-3"
														@click="generar_excel">Descargar</a>
												</div>
											</div>
											<div class="container w-25 text-right">
												<div class="row">
													<div class="col-12 text-dark-50 font-weight-bold">
														{{total_de_registros?? 0}} productos
													</div>
												</div>
											</div>
										</div>
									</div>

									<hr />
									<table id="datatable-cuentas pl-6"
										class="table table-separate  table-head-custom table-checkable">
										<thead class="bg-white" style="top: 24px;">
											<tr>
												<th style="width: 35%!important;">PRODUCTO</th>
												<th style="width: 30%!important;">REMISION</th>
												<th style="width: 20%!important;">RESUMEN</th>
												<th style="width: 15%!important;">POR COBRAR</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true"
										style="height: 50vh!important; max-height: 50vh!important;">
										<table id="datatable-cuentas pl-6"
											class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="productos.length > 0">
													<tr role="row" class="odd" v-for="producto in productos">
														<td style="width: 35%!important;">
															<div class="d-flex align-items-center">
																<div class="ml-4">
																	<div
																		class="text-dark-75 font-weight-bold font-size-lg mb-0">
																		{{producto.NOMBRE_PRODUCTO}} <br>
																		<span class="text-muted">{{producto.SKU}}</span>
																	</div>
																	</span>
																</div>
															</div>
														</td>
														<td style="width: 30%!important;">
															<template v-if="producto.COBRABLES != 0">
																<a :href="'./?view=kubotix_contabilidad-cuentas-por-cobrar&id_orden_venta=' + producto.ID_ORDEN_VENTA"
																	target="_blank"
																	class="font-weight-bold text-hover-primary">
																	{{producto.CODIGO_ORDEN_VENTA}} </a> <br>
															</template>
															<template v-else>
																<span class="font-weight-bold ">
																	{{producto.CODIGO_ORDEN_VENTA}} </span> <br>
															</template>
															<span class="text-muted"> Creado: {{producto.FECHA_CREADA}}
															</span>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg mb-0">
																Enviados: {{producto.CANTIDAD_ENVIADA_ABSOLUTA}} <br>
																Devueltos: {{producto.CANTIDAD_DEVUELTA_ABSOLUTA}} <br>
																Cobrados: {{producto.COBRADOS}} <br>
															</div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0">
																{{producto.COBRABLES}} </div>
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado
																resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i>
																Asegurese de limpiar los filtros de busqueda</h5>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>
									<!-- Tabla oculta para generar el excel del inventario -->
									<div style="display: none!important;">
										<table class="table" id="tabla-productos-x-cliente"
											data-cols-width="30,35,40,30,15,15,15,25,15,25,30">
											<thead class="thead">
												<tr>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">SKU</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">PRODUCTO</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">PROVEEDOR</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">REMISIÓN</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">ENVIADOS</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">DEVOLUCIONES</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">COBRADOS</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">SUBTOTAL COBRADO</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">POR COBRAR</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">SUBTOTAL A COBRAR</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center"
														data-a-wrap="true">FECHA CREACION</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="producto in productos_excel">
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-a-wrap="true">
														{{producto.SKU}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-a-wrap="true">
														{{producto.NOMBRE_PRODUCTO}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-a-wrap="true"><!--data-num-fmt="#,##0.00;-#,##0.00"-->
														{{producto.NOMBRE_PROVEEDOR}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-a-wrap="true">
														{{producto.CODIGO_ORDEN_VENTA}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-t="n">
														{{producto.CANTIDAD_ENVIADA_ABSOLUTA}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-t="n">
														{{producto.CANTIDAD_DEVUELTA_ABSOLUTA}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-t="n">
														{{producto.COBRADOS}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-t="n">
														{{producto.SUBTOTAL_COBRADO?
														producto.SUBTOTAL_COBRADO.toLocaleString('es-MX', { style:
														'currency', currency: 'MXN' }) : '0.00'}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-t="n">
														{{producto.COBRABLES}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-t="n">
														{{producto.SUBTOTAL_POR_COBRAR?
														producto.SUBTOTAL_POR_COBRAR.toLocaleString('es-MX', { style:
														'currency', currency: 'MXN' }) : '0.00'}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"
														data-a-wrap="true">
														{{producto.FECHA_CREADA}}
													</td>
												</tr>
											</tbody>
										</table>
									</div>
									<!-- Termina tabla oculta para generar el excel del inventario -->
									<!-- Start of Pagination -->
									<div class="col-12" v-if="productos.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap w-100">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>
												<!-- Select de registros visibles por página en tabla-->
												<div class="mr-6 my-auto ml-3">
													<select @change="cambiar_cantidad_registros"
														class="form-control form-control-sm form-control-solid px-6"
														v-model="registros_elegidos" data-toggle="tooltip"
														data-placement="top"
														data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidad_de_registros"
															:value="item">{{ item }} registros</option>
													</select>
												</div>
												<a @click="mover_pagina(1)"
													v-bind:class="(pagina_actual==1)?'disabled':''"
													class="btn btn-icon btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-double-arrow-back icon-xs"></i>
												</a>
												<a @click="mover_pagina(pagina_actual-1)"
													v-bind:class="(pagina_actual==1)?'disabled':''"
													class="btn btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
												</a>
												<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de
													{{total_de_paginas}}</span>
												<a @click="mover_pagina(pagina_actual+1)"
													v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
													class="btn btn-sm btn-light mr-2 my-1">
													Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
												</a>
												<a @click="mover_pagina(total_de_paginas)"
													v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
													class="btn btn-icon btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-double-arrow-next icon-xs"></i>
												</a>
											</div>
										</div>
										<!--end:: Pagination-->
									</div>
									<!-- End of Pagination -->

								</div>
							</div>
							<div class="tab-pane <?php if ($selected_tab == 'view_tab_contactos') {
								echo 'active';
							} ?>"
								id="view_tab_contactos" role="tabpanel" v-cloak>
								<div class="container-fluid my-auto" v-cloak>
									<div id="vue-search-contactos" class="mb-6">
										<div
											class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
											<!-- Start of Info -->
											<div class="d-flex align-items-center flex-wrap mr-2">
												<div class="d-flex align-items-center">
													<div class="ml-5" style="width: 245px;">
														<div class="input-group input-group">
															<input id="busqueda" v-on:keyup.enter="buscar_contactos()"
																v-model="busqueda" type="text"
																placeholder="Busca por nombre o puesto"
																class="form-control" data-toggle="tooltip"
																data-placement="top"
																data-original-title="Ingrese el nombre o puesto del contacto a buscar">
														</div>
													</div>
													<a class="btn btn-light-primary btn btn-hover-bg-default mx-3 font-weight-bold"
														@click="buscar_contactos()" data-toggle="tooltip"
														data-placement="top"
														data-original-title="Filtra los resultados con los parámetros seleccionados">
														Buscar </a>
													<span v-if="total_de_registros" id="kt_subheader_total"
														class="text-dark-50 font-weight-bold">
														{{total_de_registros}} resultados
													</span>
													<span v-else id="kt_subheader_total"
														class="text-dark-50 font-weight-bold">
														Sin resultados
													</span>
												</div>
											</div>
											<!-- End of Info -->
											<!-- Start of Toolbar -->
											<div class="d-flex align-items-center">
												<a @click="show_modal_insertar_contacto()"
													class="btn btn-light-primary font-weight-bold btn px-4 font-size-base ml-2"
													data-toggle="tooltip" data-placement="top"
													data-original-title="Agregar un nuevo contacto al proveedor">
													Agregar contacto</a>
											</div>
										</div>
									</div>
									<hr />
									<table id="datatable-contactos"
										class="table table-separate  table-head-custom table-checkable">
										<thead class="bg-white" style="top: 95px;">
											<tr>
												<th style="width: 25%!important;">Nombre</th>
												<th style="width: 30%!important;">Email</th>
												<th style="width: 25%!important;">Telefono</th>
												<th style="width: 20%!important;">Acciones</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true"
										style="height: 46vh!important; max-height: 46vh!important;">
										<table id="datatable-productos"
											class="table table-separate  table-head-custom table-checkable">
											<template v-if="contactos.length > 0">
												<tr role="row" class="odd" v-for="contacto in contactos">
													<td style="width: 25%!important;">
														<span style="width: 250px;">
															<div class="d-flex align-items-center">
																<!-- <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
																<img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/20220705231939333d4d585a8acaa2e61a090f0e2509f0.jpg" alt="photo">
																</div> -->
																<div class="ml-4">
																	<div
																		class="text-dark-75 font-weight-bold font-size-lg mb-0">
																		{{contacto.NOMBRE}}</div>
																	<a href="#"
																		class="text-muted font-weight-bold text-hover-primary">{{contacto.PUESTO}}</a>
																</div>
															</div>
														</span>
													</td>
													<td style="width: 30%!important;">
														<div class="font-weight-bold font-size-lg"> {{contacto.EMAIL}}
														</div>
													</td>
													<td style="width: 25%!important;">
														<div class="font-weight-bold font-size-lg mb-0">
															{{contacto.TELEFONO}} </div>
													</td>
													<td style="width: 20%!important;">
														<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown"
																aria-haspopup="true" aria-expanded="false"
																class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">
																Opciones </button>
															<div aria-labelledby="dropdownMenuButton"
																class="dropdown-menu">
																<a class="dropdown-item"
																	@click="show_modal_editar_contacto(contacto.ID, contacto.NOMBRE, contacto.PUESTO, contacto.EMAIL, contacto.TELEFONO)">Editar</a>
																<div class="dropdown-divider"></div>
																<a class="dropdown-item"
																	@click="eliminar_contacto(contacto.ID, contacto.NOMBRE)">Eliminar</a>
															</div>
														</div>
													</td>
												</tr>
											</template>
											<template v-else>
												<tr>
													<td colspan="4" class="text-center">
														<h2 class="text-dark-50 my-5"> No se han encontrado resultados.
														</h2>
														<h5 class="text-dark-50"><i class="fa fa-info-circle"></i>
															Asegurese de limpiar los filtros de busqueda</h5>
													</td>
												</tr>
											</template>
											</tbody>
										</table>
									</div>
									<!-- Start of Pagination -->
									<div class="col-12" v-if="contactos.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>
												<!-- Select de registros visibles por página en tabla-->
												<div class="mr-6 my-auto ml-3">
													<select @change="cambiar_cantidad_registros"
														class="form-control form-control-sm form-control-solid px-6"
														v-model="cantidad_registros_elegida" data-toggle="tooltip"
														data-placement="top"
														data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidades_registros"
															:value="item">{{ item }} registros</option>
													</select>
												</div>
												<a @click="mover_pagina(1)"
													v-bind:class="(pagina_actual==1)?'disabled':''"
													class="btn btn-icon btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-double-arrow-back icon-xs"></i>
												</a>
												<a @click="mover_pagina(pagina_actual-1)"
													v-bind:class="(pagina_actual==1)?'disabled':''"
													class="btn btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
												</a>
												<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de
													{{total_de_paginas}}</span>
												<a @click="mover_pagina(pagina_actual+1)"
													v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
													class="btn btn-sm btn-light mr-2 my-1">
													Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
												</a>
												<a @click="mover_pagina(total_de_paginas)"
													v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
													class="btn btn-icon btn-sm btn-light mr-2 my-1">
													<i class="ki ki-bold-double-arrow-next icon-xs"></i>
												</a>
											</div>
										</div>
										<!--end:: Pagination-->
									</div>
								</div>
							</div>
							<!-- Pestaña ventas externas -->
							<div class="tab-pane <?php if ($selected_tab == 'view_tab_ventas_externas') {
								echo 'active';
							} ?>"
								id="view_tab_ventas_externas" role="tabpanel">
								<div data-scroll="true" style="height: 70vh!important; max-height: 70vh!important;">
									<div class="row">
										<div class="col-6 px-8 pb-4">
											<div class="dropdown ml-2">
												<button type="button" class="btn btn-secondary dropdown-toggle"
													data-toggle="dropdown" aria-expanded="false">
													Filtrar por productos.
												</button>
												<ul class="dropdown-menu">
													<li v-for="(option, index) in opciones_filtro_productos"
														:key="index">
														<label class="dropdown-item d-flex align-items-center"
															@click.stop>
															<input type="checkbox" class="me-2"
																v-model="filtro_productos" :value="option" />
															&nbsp;{{ option }}
														</label>
													</li>
												</ul>
											</div>
										</div>
										<div class="col-6 px-8 pb-4">
											<div class="dropdown ml-2">
												<button type="button" class="btn btn-secondary dropdown-toggle"
													data-toggle="dropdown" aria-expanded="false">
													Filtrar por meses.
												</button>
												<ul class="dropdown-menu">
													<li v-for="(option, index) in opciones_meses" :key="index">
														<label class="dropdown-item d-flex align-items-center"
															@click.stop>
															<input type="checkbox" class="me-2"
																v-model="meses_seleccionados" :value="option" />
															&nbsp;{{ option }}
														</label>
													</li>
												</ul>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-6 px-8">
											<div id="grafica_ventas_externas_productos_mas_comprados"></div>
										</div>
										<div class="col-6 px-8">
											<div id="grafica_ventas_externas_x_mes"></div>
										</div>
									</div>
								</div>
							</div>

							<!-- Pestaña notas y comentarios -->
							<div v-if="FEATURE_NUBEESTANCIA" class="tab-pane <?php if ($selected_tab == 'view_tab_notas') {
								echo 'active';
							} ?>"
								id="view_tab_notas" role="tabpanel">
								<div data-scroll="true" style="height: 70vh!important; max-height: 70vh!important;">
									<div class="container-fluid my-auto">

										<div id="vue_tab_notas">
											<div id="notas">

												<div class="position-relative mb-5">
													<h3 class="font-weight-bold text-center m-0">NOTAS</h3>
													<a @click="editar_nota()"
														class="btn font-weight-bold btn-sm px-4 font-size-base"
														:class="editar_state ? 'btn-primary' : 'btn-light-primary'"
														style="position:absolute; right:0; top:0;" data-toggle="tooltip"
														data-placement="top"
														:data-original-title="editar_state ? 'Guardar nota' : 'Editar nota'">
														{{ editar_state ? 'Guardar' : 'Editar' }}
													</a>
												</div>

												<div class="dropdown-divider"
													style="border-top-width: 3px !important; background:#a9abb2;"></div>

												<textarea v-model="TEXTO_NOTA" :disabled="!editar_state"
													class="form-control mb-4 textarea-disabled-white"
													rows="6"></textarea>
											</div>
										</div>

										<div class="dropdown-divider"
											style="border-top-width: 5px !important; background:#242424;"></div>


										<div id="vue_tab_comentarios">

											<div class="text-center mb-3 mt-5">
												<h3 class="font-weight-bold">COMENTARIOS</h3>
											</div>

											<div class="dropdown-divider"></div>

											<!-- LISTA DE COMENTARIOS -->
											<div class="mt-3">
												<div class="scrollable-card-perfil-view" data-scroll="true"
													style="max-height: 180px; overflow-y: auto; padding-right: 8px;">

													<div v-for="(com, index) in comentarios" :key="com.ID"
														class="d-flex align-items-center p-3 border-bottom">
														<div class="d-flex justify-content-center align-items-center"
															style="width:40px; height:40px; border-radius:50%; background:#eef2ff;
																color:#054abb; font-size:15px; min-width:40px;">
															{{ com.USUARIO_CREACION }}
														</div>

														<div class="ml-3" style="min-width:180px;">
															<div class="font-weight-bold" style="font-size: 14px;">
																{{ com.NOMBRE }}
															</div>
															<div class="ml-5 text-muted" style="font-size: 12px;">
																{{ com.FECHA_CREACION }}
															</div>
														</div>

														<div class="ml-5 pl-5 flex-grow-1" style="font-size: 14px;">
															{{ com.COMENTARIO }}
														</div>

														<div class="ml-3" v-if="com.DELETE == 1"
															style="font-size: 14px;">
															<a @click="eliminar_comentario(com.ID)"
																class="btn btn-light-danger font-weight-bold btn-sm px-4 font-size-base ml-2">
																<i class="flaticon-delete text-danger"></i>
															</a>
														</div>

													</div>
												</div>
											</div>
											<div class="dropdown-divider mt-4"></div>

											<div class="d-flex mt-3">
												<input type="text" v-model="TEXTO_COMENTARIO" class="form-control"
													placeholder="Escribe un comentario">
												<a @click="agregar_comentario()"
													class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2">
													Agregar
												</a>
											</div>

										</div>

									</div>
								</div>
							</div>
							<!-- End Pestaña notas y comentarios -->
							<div v-if="FEATURE_NUBEESTANCIA" class="tab-pane <?php if ($selected_tab == 'view_tab_crm') {
								echo 'active';
							} ?>"
								id="view_tab_crm" role="tabpanel">

								<div id="vue_tab_crm_app" v-cloak class="p-4">

									<div v-if="caracteristicas.length === 0" class="text-muted text-center my-5">
										No hay características configuradas
									</div>

									<div class="row" v-else>
										<div class="col-md-6 col-lg-4 mb-4" v-for="c in caracteristicas"
											:key="c.ID_CARACTERISTICA">

											<div class="card h-100 shadow-sm border-0">
												<div class="card-body">
													<small class="text-muted text-uppercase">
														{{ c.NOMBRE }}
													</small>

													<div class="font-weight-bold mt-2">
														{{ c.VALOR || '—' }}
													</div>
												</div>
											</div>

										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
					<!--end::Body-->
				</div>

			</div>
			<!--end::Content-->
		</div>
		<!--end::Profile 2-->
	</div>
	<!--end::Container-->
</div>

<!-- Start of Modal -->
<div class="modal fade" id="vue-modal-insertar-editar">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Agregar contacto</h5>
				<button type="button" class="close" data-dismiss="modal"><i aria-hidden="true"
						class="ki ki-close"></i></button>
			</div>
			<div class="container-fluid">
				<div class="row pb-5">
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Nombre<span class="text-danger">*</span></label>
							<input type="text" v-model="nombre_contacto" maxlength="100" class="form-control"
								placeholder="ej. Daniel Pérez H.">
							<small class="form-text text-muted">Nombre del contacto.</small>
						</div>
					</div>

					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Email<span class="text-danger">*</span></label>
							<input type="email" v-model="email_contacto" maxlength="100" class="form-control"
								placeholder="ej. daniel@gmail.com.com">
							<small class="form-text text-muted">Correo electrónico del contacto.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Puesto<span class="text-danger">*</span></label>
							<input type="text" v-model="puesto_contacto" maxlength="100" class="form-control"
								placeholder="ej. Gerente de ventas">
							<small class="form-text text-muted">Puesto del contacto</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Teléfono<span class="text-danger">*</span></label>
							<input type="text" v-model="telefono_contacto" maxlength="100" class="form-control"
								placeholder="ej. 55 1234 5678">
							<small class="form-text text-muted">Teléfono del contacto</small>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold"
						data-dismiss="modal">Cerrar</button>
					<button @click="guardar_contacto()" class="btn btn-primary font-weight-bold">Guardar</button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-editar-cliente" data-app data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-xl modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Editar Cliente</h5>
				<button type="button" class="close" data-dismiss="modal" @click="actualizar_cliente()"
					aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>

			<div class="modal-body">
				<div class="card card-custom">
					<div class="card-header card-header-tabs-line" style="min-height: fit-content;">
						<div class="card-toolbar" style="height: fit-content;">
							<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
								<li class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab_modal_datos == 'view_tab_analisis') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_modal_empresa">
										<span class="nav-text">Datos de la empresa</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab_modal_datos == 'view_tab_modal_contacto') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_modal_contacto">
										<span class="nav-text">Datos de contacto</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab_modal_datos == 'view_tab_modal_bancario') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_modal_bancario">
										<span class="nav-text">Datos bancarios</span>
									</a>
								</li>
								<li class="nav-item mr-3" v-show="CNT_GRL_PERMISO_FACTURACION">
									<a class="nav-link <?php if ($selected_tab_modal_datos == 'view_tab_modal_fiscales') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_modal_fiscales">
										<span class="nav-text">Datos fiscales</span>
									</a>
								</li>
								<li v-if="FEATURE_NUBEESTANCIA" class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab_modal_crm == 'view_tab_modal_crm') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_modal_crm">
										<span class="nav-text">CRM</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<div class="card-body px-0">
						<div class="tab-content">
							<div class="tab-pane <?php if ($selected_tab_modal_datos == 'view_tab_analisis') {
								echo 'active';
							} ?>"
								id="view_tab_modal_empresa" role="tabpanel">
								<div class="container row">
									<div class="form-group col-sm-12 col-md-6">
										<label>
											Nombre del cliente<span class="text-danger">*</span>
										</label>
										<input type="text" v-model="cliente.NOMBRE" class="form-control"
											placeholder="ej. Librería Veracruzana" maxlength="100">
										<span class="text-muted">Nombre para identificar un cliente.</span>
									</div>
									<div class="form-group col-sm-12 col-md-6">
										<label>
											Razón social<span class="text-danger">*</span>
										</label>
										<input type="text" v-model="cliente.RAZON_SOCIAL" class="form-control"
											placeholder="ej. Librería Veracruzana S.A. de C.V.">
									</div>
									<div class="form-group col-sm-12 col-md-6">
										<label>
											Clave del cliente<span class="text-danger">*</span>
										</label>
										<input type="text" v-model="cliente.CLAVE" @input="formato_clave"
											class="form-control" placeholder="ej. LIV" maxlength="100">
										<span class="text-muted">Clave del cliente. Máximo 3 caracteres.</span>
									</div>
									<div class="form-group col-sm-12 col-md-6">
										<label>
											Dirección
										</label>
										<input type="text" v-model="cliente.DIRECCION" class="form-control"
											placeholder="e.j. Av Nacional No. 3 Col. Vistalinda">
									</div>
								</div>
							</div>

							<div class="tab-pane <?php if ($selected_tab_modal_datos == 'view_tab_modal_contacto') {
								echo 'active';
							} ?>"
								id="view_tab_modal_contacto" role="tabpanel">
								<div class="container row">
									<div class="form-group col-sm-12 col-md-4">
										<label>
											Nombre del titular<span class="text-danger">*</span>
										</label>
										<input type="text" v-model="cliente.TITULAR" class="form-control"
											placeholder="ej. Juan Perez" maxlength="100">
									</div>
									<div class="form-group col-sm-12 col-md-2">
										<label>
											Teléfono 1
										</label>
										<input type="tel" v-model="cliente.TELEFONO_1" class="form-control"
											placeholder="ej. 5566245879" @keydown="formato_telefono" maxlength="20"
											data-toggle="tooltip" data-placement="top"
											data-original-title="El numero de telefono debe de tener una longitud de entre 10 a 20 digitos">
										<span class="text-muted"></span>
									</div>
									<div class="form-group col-sm-12 col-md-2">
										<label>
											Teléfono 2
										</label>
										<input type="tel" v-model="cliente.TELEFONO_2" class="form-control"
											placeholder="ej. 5566245872" @keydown="formato_telefono" maxlength="20"
											data-toggle="tooltip" data-placement="top"
											data-original-title="El numero de telefono debe de tener una longitud de entre 10 a 20 digitos">
									</div>
									<div class="form-group col-sm-12 col-md-4">
										<label>
											Correo electrónico
										</label>
										<input type="email" v-model="cliente.EMAIL" class="form-control"
											placeholder="ej. juan.perez@gmail.com" maxlength="320">
									</div>
								</div>
							</div>

							<div class="tab-pane <?php if ($selected_tab_modal_datos == 'view_tab_modal_bancario') {
								echo 'active';
							} ?>"
								id="view_tab_modal_bancario" role="tabpanel">
								<div class="container row">
									<div class="form-group col-sm-12 col-md-4">
										<label>
											Banco
										</label>
										<input type="text" v-model="cliente.BANCO" class="form-control"
											placeholder="ej. BBVA" maxlength="50">
									</div>
									<div class="form-group col-sm-12 col-md-4">
										<label>
											Número de cuenta
										</label>
										<input type="number" v-model="cliente.NO_CUENTA" class="form-control"
											maxlength="30" data-toggle="tooltip" @keydown="formato_cuenta"
											data-placement="top"
											data-original-title="El No. de cuenta no debe exceder los 30 digitos"
											placeholder="ej. 123456789">
										<span class="text-muted">Ingrese únicamente números</span>
									</div>
									<div class="form-group col-sm-12 col-md-4">
										<label>
											CLABE interbancaria
										</label>
										<input type="number" v-model="cliente.CLABE_INTERBANCARIA" class="form-control"
											maxlength="18" @keydown="formato_cuenta" data-toggle="tooltip"
											data-placement="top"
											data-original-title="El No. de cuenta no debe exceder los 18 digitos"
											placeholder="ej. 123456789">
										<span class="text-muted">Ingrese únicamente números</span>
									</div>
								</div>
							</div>

							<div class="tab-pane <?php if ($selected_tab_modal_datos == 'view_tab_modal_fiscales') {
								echo 'active';
							} ?>"
								id="view_tab_modal_fiscales" role="tabpanel">
								<div class="container row">
									<div class="form-group col-sm-12 col-md-4">
										<label>
											Régimen fiscal
										</label>
										<v-autocomplete @change="get_all_CFDI_by_regimen" class="v-autocomplete_modal"
											v-model="regimen_fiscal_elegido" :items="lista_regimen_fiscal"
											item-text="DESCRIPCION" item-value="CLAVE" outlined dense clearable
											color="#53a0e4" no-data-text="No se encontraron resultados" hide-details
											label="Selecciona un regimen fiscal">
										</v-autocomplete>
									</div>
									<div class="form-group col-sm-12 col-md-4">
										<label>
											Uso de CFDI
										</label>
										<v-autocomplete class="v-autocomplete_modal" v-model="cfdi_elegido"
											:items="lista_uso_cfdi" item-text="DESCRIPCION" item-value="CLAVE" outlined
											dense clearable color="#53a0e4" no-data-text="No se encontraron resultados"
											hide-details label="Selecciona un regimen fiscal">
										</v-autocomplete>
									</div>
									<div class="form-group col-sm-12 col-md-4">
										<label>
											RFC
										</label>
										<input type="text" v-model="cliente.RFC" class="form-control"
											placeholder="ej. LIBV2353542" minlength="12" maxlength="13"
											data-toggle="tooltip" data-placement="top"
											data-original-title="RFC debe de tener una longitud maxima de 13 caracteres">
										<span class="text-muted">Ingrese únicamente números y letras</span>
									</div>
									<div class="form-group col-sm-12 col-md-12">
										<h3 class="font-size-lg text-dark font-weight-bold">Domicilio Fiscal</h3>
									</div>
									<div class="form-group col-sm-12 col-md-5">
										<label>
											Vialidad
										</label>
										<input type="text" v-model="cliente.VIALIDAD" class="form-control"
											placeholder="ej. Miguel Hidalgo" maxlength="50">
										<span class="text-muted">Nombre de la calle</span>
									</div>
									<div class="form-group col-sm-6 col-md-2">
										<label>
											Numero ext.
										</label>
										<input type="number" v-model="cliente.NO_EXTERIOR" class="form-control" min="0"
											placeholder="ej. 32">
									</div>
									<div class="form-group col-sm-6 col-md-2">
										<label>
											Numero int.
										</label>
										<input type="number" v-model="cliente.NO_INTERIOR" class="form-control" min="0">
									</div>
									<div class="form-group col-sm-12 col-md-3">
										<label>
											Código postal
										</label>
										<input type="text" v-model="codigo_postal" class="form-control" maxlength="5"
											placeholder="ej. 54231">
									</div>
									<div class="form-group col-sm-12 col-md-3">
										<label>
											Colonia
										</label>
										<v-autocomplete v-if="lista_colonia.length > 1" class="v-autocomplete_modal"
											v-model="cliente.CLAVE_COLONIA" :items="lista_colonia"
											item-text="NOMBRE_ASENTAMIENTO" item-value="CLAVE" outlined dense clearable
											color="#53a0e4" no-data-text="No se encontraron resultados" hide-details
											label="Selecciona un colonia">
										</v-autocomplete>
										<input v-else type="text" v-model="nombre_colonia" class="form-control"
											disabled>
									</div>

									<div class="form-group col-sm-12 col-md-3">
										<label>
											Municipio/Alcaldía
										</label>
										<input type="text"
											:value="lista_direccion.length > 0 ? lista_direccion[0].DESCRIPCION : ''"
											class="form-control" disabled>
									</div>
									<div class="form-group col-sm-12 col-md-3">
										<label>
											Estado
										</label>
										<input type="text"
											:value="lista_direccion.length > 0 ? lista_direccion[0].NOMBRE_ESTADO : ''"
											class="form-control" disabled>
									</div>
									<div class="form-group col-sm-12 col-md-3">
										<label>
											País
										</label>
										<input type="text"
											:value="lista_direccion.length > 0 ? lista_direccion[0].CLAVE_PAIS : ''"
											class="form-control" disabled>
									</div>
									<div class="form-group col-sm-12 col-md-6">
										<label>
											Tipo de vialidad
										</label>
										<input type="text" v-model="cliente.TIPO_VIALIDAD" class="form-control"
											maxlength="50" placeholder="ej. Calle">

									</div>
									<div class="form-group col-sm-12 col-md-6">
										<label>
											Entre calles
										</label>
										<input type="text" v-model="cliente.ENTRE_CALLES" class="form-control"
											maxlength="50" placeholder="ej. Mariano Escobedo y Circuito">
									</div>
								</div>
							</div>

							<div v-if="FEATURE_NUBEESTANCIA" class="tab-pane <?php if ($selected_tab_modal_crm == 'view_tab_modal_crm') {
								echo 'active';
							} ?>"
								id="view_tab_modal_crm" role="tabpanel">
								<div class="container row">
									<div class="form-group col-sm-12 col-md-4">
										<label>Etiquetas para clientes</label>
										<v-autocomplete v-model="etiquetas_seleccionadas"
											:items="etiquetas_filtradas_con_seleccionadas" item-text="NOMBRE_ETIQUETA"
											item-value="ID" outlined dense clearable multiple chips color="#53a0e4"
											no-data-text="No se encontraron resultados" hide-details
											label="Selecciona una etiqueta">
											<template v-slot:prepend-item>
												<v-text-field v-model="etiquetas_busqueda"
													placeholder="Buscar etiquetas..." prepend-inner-icon="mdi-magnify"
													dense hide-details solo style="margin-bottom: 4px;"></v-text-field>
											</template>
										</v-autocomplete>
									</div>
								</div>
								<div class="container row">
									<div v-if="caracteristicas.length === 0" class="text-muted">
										No hay características configuradas
									</div>
									<div class="form-group col-sm-12 col-md-6"
										v-for="(caracteristica, index) in caracteristicas"
										:key="caracteristica.ID_CARACTERISTICA">
										<label class="font-weight-bold">
											{{ caracteristica.nombre }}
										</label>

										<input type="text" class="form-control" v-model="caracteristica.VALOR"
											:placeholder="'Ingrese ' + caracteristica.nombre">
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" @click="actualizar_cliente()"
					data-dismiss="modal">Cerrar</button>
				<button @click="comprobar_datos()" type="button"
					class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>

<script>
	var global_id_cliente = '<?= $_REQUEST['id_cliente'] ?? '' ?>';
</script>