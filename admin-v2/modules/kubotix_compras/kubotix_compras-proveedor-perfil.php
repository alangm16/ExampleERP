<?php
	$selected_tab = $_REQUEST['operation'];
	if (!$selected_tab) {
		$selected_tab = "view_tab_analisis";
	}
?>
<script>
    var global_selected_tab = '<?= $selected_tab ?? '' ?>';
</script>

<style>
	.apexcharts-title-text {
		font-weight: 600 !important;
	}
</style>

<div class="d-flex flex-column-fluid py-0"  style="margin-top: -4vh;" >
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Profile 2-->
        <div class="d-flex flex-row">
            <!--begin::Aside-->
            <div class="flex-row-auto offcanvas-mobile w-300px w-xl-350px" style="max-height: 80vh!important;" id="vue-left-column"  id="kt_profile_aside" v-cloak>
                <!--begin::Card-->
                <div class="card card-custom" style="max-height: 35 vh!important;">
                    <!--begin::Body-->
                    <div class="card-body mt-2">
                        <!--begin::User-->
                        <div class="text-center" v-cloak>
                            <div class="symbol symbol-60 symbol-circle symbol-xl-90">
                                <div class="symbol-label" style="background-image:url('assets/media/clever/no-image.png'); background-position-y: -1px; border: 1px solid #EEF1F3;"></div>
                                <i class="symbol-badge symbol-badge-bottom bg-success" v-if="proveedor.ARCHIVADO == '0'"></i>
								<i class="symbol-badge symbol-badge-bottom bg-danger" v-else></i>
                            </div>
                            <h4 class="font-weight-bold my-2">{{proveedor.NOMBRE}}</h4>
							<div class="text-muted mb-2">
                            	<i class="la la-map-marker mr-2 font-size-lg"></i> 
                            	{{proveedor.DIRECCION}}
                        	</div>
                            <div class="text-muted mb-2">
                            	<i class="flaticon2-new-email mr-2 font-size-lg"></i> 
                            	{{proveedor.EMAIL}}
                        	</div>
                        	<div class="text-muted mb-2">
                            	<i class="flaticon2-phone mr-2 font-size-lg"></i> 
                            	{{proveedor.TELEFONO_1}}
                        	</div>
                            <span class="label label-light-success label-inline font-weight-bold label-lg" v-if="proveedor.ARCHIVADO == '0'">Activo</span>
							<span class="label label-light-danger label-inline font-weight-bold label-lg" v-else>Inactivo</span>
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
				        <div class="card-toolbar" data-toggle="tooltip" data-placement="top" data-original-title="Actualizar datos del proveedor">
						<button @click="show_modal_editar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar un nuevo contacto al proveedor">Editar</button>
				        </div>
				    </div>
				    <!--end::Header-->
				    <!--begin::Body-->
				    <div class="card-body py-4" v-cloak style="">
						<div  data-scroll="true"  style="max-height: 32vh!important; overflow-x: hidden!important;">
							<div class="form-group row my-1 ml-4" >
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Titular
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{proveedor.TITULAR}}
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
										{{proveedor.RFC}}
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
										{{proveedor.RAZON_SOCIAL}}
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
										{{proveedor.BANCO}}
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
										{{proveedor.NO_CUENTA}}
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
										{{proveedor.CLABE_INTERBANCARIA}}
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
            	<div class="card card-custom gutter-b" >
				    <!--begin::Header-->
				    <div class="card-header card-header-tabs-line">
				        <div class="card-toolbar">
				            <ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
				            	<li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_analisis'){echo'active';} ?>" data-toggle="tab" href="#view_tab_analisis">
				                        <span class="nav-text">Análisis</span>
				                    </a>
				                </li>
				            	<li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_existencias'){echo'active';} ?>"  data-toggle="tab" href="#view_tab_existencias">
				                        <span class="nav-text">Existencias</span>
				                    </a>
				                </li>
								<li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_movimientos'){echo'active';} ?>"  data-toggle="tab" href="#view_tab_movimientos">
				                        <span class="nav-text">Movimientos</span>
				                    </a>
				                </li>
				                <li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_ventas'){echo'active';} ?>" data-toggle="tab" href="#view_tab_ventas">
				                        <span class="nav-text">Ventas</span>
				                    </a>
				                </li>
				                <li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_cxp'){echo'active';} ?>" data-toggle="tab" href="#view_tab_cxp">
				                        <span class="nav-text">Cuentas por pagar</span>
				                    </a>
				                </li>
								<li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_productos_x_cliente'){echo'active';} ?>" data-toggle="tab" href="#view_tab_productos_x_cliente">
				                        <span class="nav-text">Distribución</span>
				                    </a>
				                </li>
				                <li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_contactos'){echo'active';} ?>" data-toggle="tab" href="#view_tab_contactos">
				                        <span class="nav-text">Contactos</span>
				                    </a>
				                </li>
				            </ul>
				        </div>
				    </div>
				    <!--end::Header-->
				    <!--begin::Body-->
				    <div class="card-body px-0" >
				        <div class="tab-content" style="max-height: 70vh!important;">
				        	<div class="tab-pane <?php if($selected_tab=='view_tab_analisis'){echo'active';} ?>" id="view_tab_analisis" role="tabpanel">
								<div data-scroll="true" style="height: 70vh!important; max-height: 70vh!important;">
									<div class="row" v-cloak>
										<div class="col-6 pl-11">
											<h6 style="font-weight:600; font-size: 1.1em">Colocación unidad por mes</h6>
										</div>
										<div class="col-4">

										</div>
										<div class="col-2 pr-12">
											<select v-model="anio_seleccionado" @change="grafica_ventas_tiempo" id="anio_filtro" class="form-control form-control-sm" data-toggle="tooltip" data-placement="top" data-original-title="Seleccione un año para filtrar los resultados">
												<option v-for="anio in lista_anios" :key="anio" :value="anio">{{ anio }}</option>
											</select> 
										</div>
										<div class="col-12 px-10 mt-2" >
											<div id="grafica_ventas_tiempo"></div> 
										</div> 
									</div>
									<div class="row" v-cloak>
										<div class="col-6 px-8">				                    
											<div id="grafica_clientes_mas_compras"></div>
										</div>	
										<div class="col-6 px-8">				                    
											<div id="grafica_productos_mas_ventas"></div>
										</div>
									</div>
								</div>
								
				        	</div>
				        	<div class="tab-pane <?php if($selected_tab=='view_tab_existencias'){echo'active';} ?>" id="view_tab_existencias" role="tabpanel">
				        		<div class="container-fluid" v-cloak>
									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead class="sticky-top bg-white" style="top: 25px;">
											<tr>
												<th style="width: 55%!important;">Producto</th>
												<th style="width: 15%!important;">Almacén</th>
												<th style="width: 10%!important;">Existencias</th>
												<th style="width: 10%!important;">Precio</th>
												<th style="width: 10%!important;">Costo</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 53vh!important; max-height: 53vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="productos.length > 0">
													<tr role="row" class="odd" v-for="producto in productos">
														<td style="width: 55%!important;">
															<span style="width: 250px;">
															<div class="d-flex align-items-center">
																<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
																	<img v-if="producto.IMAGEN_PRODUCTO" v-bind:src="ruta_a_imagen(producto.IMAGEN_PRODUCTO)" alt="photo">
																	<img v-else src="assets/media/clever/no-image.png" alt="photo">
																</div>
																<div class="ml-4">
																<div class="text-dark-75 font-weight-bold font-size-lg mb-0">{{producto.NOMBRE_PRODUCTO}}</div>
																<a href="#" class="text-muted font-weight-bold text-hover-primary">{{producto.SKU}}</a>
																</div>
															</div>
															</span>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg"> {{producto.NOMBRE_ALMACEN | checkEmpty}} </div>
														</td>
														<td style="width: 10%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{producto.EXISTENCIAS | checkEmpty}} </div>
														</td>
														<td style="width: 10%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{producto.PRECIO_VENTA | checkEmpty}} </div>
														</td>
														<td style="width: 10%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{producto.COSTO_COMPRA | checkEmpty}} </div>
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
									</div>
									<!-- Start of Pagination -->
									<div class="col-12" v-if="productos.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>
												<!-- Select de registros visibles por página en tabla-->
												<div class="mr-6 my-auto ml-3">
													<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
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
							<div class="tab-pane <?php if($selected_tab=='view_tab_movimientos'){echo'active';} ?>" id="view_tab_movimientos" role="tabpanel">
				        		<div class="container-fluid my-auto" v-cloak>
									<div class="container">
										<div class="row mb-2">
											<div class="col-12 text-center">
												<h3>Resumen</h3>
											</div>
										</div>
										<div class="row mb-3 mt-3">
											<div class="col-4 text-center"> <b>Total de productos: </b>{{total_productos}}</div>											
											<div class="col-4 text-center"> <b>Productos devueltos: </b>{{total_devoluciones.COMPRAS_DEVUELTAS}}</div>
											<div class="col-4 text-center"> <b>Devoluciones cliente: </b>{{total_devoluciones.VENTAS_DEVUELTAS}}</div>																						
															
										</div>
									</div>
									<hr/>
									<table id="datatable-productos pl-6" class="table table-separate  table-head-custom table-checkable">
										<thead class="bg-white" style="top: 24px;">
											<tr>
												<th style="width: 40%!important;">Producto</th>												
												<th style="width: 20%!important;">Entradas</th>
												<th style="width: 20%!important;">Salidas</th>												
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 40vh!important; max-height: 40vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="movimientos.length > 0">
													<tr role="row" class="odd" v-for="producto in movimientos">
														<td style="width: 40%!important;">
															<span style="width: 250px;">
															<div class="d-flex align-items-center">
																<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
																	<img v-if="producto.IMAGEN" v-bind:src="ruta_a_imagen(producto.IMAGEN)" alt="photo">
																	<img v-else src="assets/media/clever/no-image.png" alt="photo">
																</div>
																<div class="ml-4">
																<div class="text-dark-75 font-weight-bold font-size-lg mb-0">{{producto.NOMBRE_PRODUCTO}}</div>
																<a href="#" class="text-muted font-weight-bold text-hover-primary">{{producto.SKU}}</a>
																</div>
															</div>
															</span>
														</td>
														<td style="width: 20%!important;">
															<div class="font-size-lg mb-0"> Totales: {{producto.COMPRAS_NETAS}} </div>
															<div class="text-muted font-size-lg mb-0"> Compras: {{producto.COMPRAS}} </div>
															<div class="text-muted font-size-lg mb-0"> Devoluciones: {{producto.DEVOLUCIONES_COMPRAS}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="font-size-lg mb-0"> Totales: {{producto.VENTAS_NETAS}} </div>
															<div class="text-muted font-size-lg mb-0"> Ventas: {{producto.VENTAS}} </div>
															<div class="text-muted font-size-lg mb-0"> Devoluciones: {{producto.DEVOLUCIONES_VENTAS}} </div>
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
									</div>
									<!-- Start of Pagination -->
									<div class="col-12" v-if="movimientos.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>
												<!-- Select de registros visibles por página en tabla-->
												<div class="mr-6 my-auto ml-3">
													<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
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
				        	<div class="tab-pane <?php if($selected_tab=='view_tab_ventas'){echo'active';} ?>" id="view_tab_ventas" role="tabpanel" >
								<div class="container-fluid my-auto" v-cloak>
									<div class="mb-3">
										<div class="container-fluid d-flex align-items-top justify-content-between flex-wrap flex-sm-nowrap">
											<div class="w-100">
												<div class="row">
													<div class="col-md-3 col-sm-6 px-0">
														<input  v-on:keyup.enter="buscar()" v-model="busqueda" type="text" placeholder="Busca por nombre o puesto" class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Ingrese el nombre del producto">
													</div>
													<div class="col-md-2 col-sm-6 px-0 pl-2">
														<input v-model="fecha_inicial" type="date" class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Fecha inicial del producto">
													</div>
													<div class="col-md-2 col-sm-6 px-0 pl-2">
														<input v-model="fecha_final" type="date"  class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Fecha final de búsqueda">

													</div>
													<div class="col-md-1 col-sm-6 px-0 pl-2">
														<a class="btn btn-light-primary font-weight-bold font-size-base" @click="buscar">Buscar</a>
													</div>
													<div class="col-md-2 col-sm-6 px-0 pl-8">
														<div class="d-flex align-items-center">
															<!--begin::Symbol-->
															<div class="symbol symbol-35 symbol-light-primary mr-4 flex-shrink-0">
																<div class="symbol-label">
																	<span class="svg-icon svg-icon-lg svg-icon-primary">
																		<!--begin::Svg Icon | path:assets/media/svg/icons/Shopping/Cart3.svg-->
																		<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																			<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																				<rect x="0" y="0" width="24" height="24"/>
																				<path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z" fill="#000000" opacity="0.3" transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) "/>
																				<path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z" fill="#000000"/>
																			</g>
																		</svg>
																		<!--end::Svg Icon-->
																	</span>
																</div>
															</div>
															<!--end::Symbol-->
															<!--begin::Title-->
															<div>
																<div class="font-size-h6 text-dark-75 font-weight-bolder">{{monto_total? monto_total.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) : '$ 0.00'}}  </div>
																<div class="font-size-sm text-muted font-weight-bold">Monto total</div>
															</div>
															<!--end::Title-->
														</div>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="col-md-2 col-sm-6 px-0 pl-3">
														<div class="d-flex align-items-center mr-2">
															<!--begin::Symbol-->
															<div class="symbol symbol-35 symbol-light-primary mr-4 flex-shrink-0">
																<div class="symbol-label">
																	<span class="svg-icon svg-icon-lg svg-icon-primary">
																		<!--begin::Svg Icon | path:assets/media/svg/icons/Shopping/Barcode-read.svg-->
																		<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																			<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																				<rect x="0" y="0" width="24" height="24"/>
																				<path d="M5.94290508,4 L18.0570949,4 C18.5865712,4 19.0242774,4.41271535 19.0553693,4.94127798 L19.8754445,18.882556 C19.940307,19.9852194 19.0990032,20.9316862 17.9963398,20.9965487 C17.957234,20.9988491 17.9180691,21 17.8788957,21 L6.12110428,21 C5.01653478,21 4.12110428,20.1045695 4.12110428,19 C4.12110428,18.9608266 4.12225519,18.9216617 4.12455553,18.882556 L4.94463071,4.94127798 C4.97572263,4.41271535 5.41342877,4 5.94290508,4 Z" fill="#000000" opacity="0.3"/>
																				<path d="M7,7 L9,7 C9,8.65685425 10.3431458,10 12,10 C13.6568542,10 15,8.65685425 15,7 L17,7 C17,9.76142375 14.7614237,12 12,12 C9.23857625,12 7,9.76142375 7,7 Z" fill="#000000"/>
																			</g>
																		</svg>
																		<!--end::Svg Icon-->
																	</span>
																</div>
															</div>
															<!--end::Symbol-->
															<!--begin::Title-->
															<div>
																<div class="font-size-h7 text-dark-75 font-weight-bolder">{{ (unidades_totales? unidades_totales : '0')}} <span class="font-size-sm text-muted font-weight-bold" > unidades </span> </div>
																<div class="font-size-h7 text-dark-75 font-weight-bolder">{{total_de_registros}} <span class="font-size-sm text-muted font-weight-bold" > productos </span> </div>
															</div>
															<!--end::Title-->
														</div>
													</div>
													<!--end::Item-->
												</div>
											</div>
										</div>
									</div>
									<hr/>
									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead  class="bg-white" >
											<tr>
												<th style="width: 15%!important;">SKU</th>
												<th style="width: 45%!important;">PRODUCTO</th>
												<th style="width: 20%!important;">UNIDADES</th>
												<th style="width: 20%!important;">SUBTOTAL</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 45vh!important; max-height: 45vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
											<tbody  >	
												<template v-if="ventas.length > 0">
													<tr role="row" class="odd" v-for="venta in ventas">
														<td style="width: 15%!important;">
															{{venta.SKU}}
														</td>
														<td style="width: 45%!important;">
															<div class="font-weight-bold font-size-lg"> {{venta.NOMBRE_PRODUCTO}} </div>
														</td style="width: 20%!important;">
														<td>
															<div class="font-weight-bold font-size-lg mb-0"> {{venta.CANTIDAD}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{venta.SUBTOTAL.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}} </div>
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
									</div>

									<!-- Start of Pagination -->
									<div class="col-12" v-if="ventas.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap w-100">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>
												<!-- Select de registros visibles por página en tabla-->
												<div class="mr-6 my-auto ml-3">
													<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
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
									<!-- End of Pagination -->

				                </div>
				        	</div>
				        	<div class="tab-pane <?php if($selected_tab=='view_tab_cxp'){echo'active';} ?>" id="view_tab_cxp" role="tabpanel">
								<div class="container-fluid my-auto" v-cloak>
									<div class="container">
										<div class="row mb-2">
											<div class="col-12 text-center">
												<h3>Resumen</h3>
											</div>
										</div>
										<div class="row">
											<div class="col-4"> <b>Total general: </b>{{cuentas.MONTO_PAGABLE_GENERAL? cuentas.MONTO_PAGABLE_GENERAL.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) : '$ 0.00' }}</div>
											<div class="col-4"> <b>Por pagar general: </b>{{cuentas.MONTO_POR_PAGAR_GENERAL? cuentas.MONTO_POR_PAGAR_GENERAL.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) : '$ 0.00'}}</div>
											<div class="col-4"> <b>Pagado general: </b> {{cuentas.MONTO_PAGADO_GENERAL? cuentas.MONTO_PAGADO_GENERAL.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) : '$ 0.00'}}</div>

											<div class="col-12"></div>

											<div class="col-4"> <b>Total confirmado: </b> {{cuentas.MONTO_PAGABLE_CONFIRMADO? cuentas.MONTO_PAGABLE_CONFIRMADO.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) : '$ 0.00'}}</div>
											<div class="col-4"> <b>Por pagar confirmado: </b>{{cuentas.MONTO_POR_PAGAR_CONFIRMADO? cuentas.MONTO_POR_PAGAR_CONFIRMADO.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) : '$ 0.00'}}</div>
											<div class="col-4"> <b>Pagado confirmado: </b> {{cuentas.MONTO_PAGADO_CONFIRMADO? cuentas.MONTO_PAGADO_CONFIRMADO.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) : '$ 0.00'}}</div>
										</div>
									</div>
									<hr/>
									<table id="datatable-cuentas pl-6" class="table table-separate  table-head-custom table-checkable">
										<thead  class="bg-white" style="top: 24px;">
											<tr>
												<th style="width: 40%!important;">GENERALES</th>
												<th style="width: 20%!important;">MONTO</th>
												<th style="width: 20%!important;">A PAGAR</th>
												<th style="width: 20%!important;">PAGADO</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 40vh!important; max-height: 40vh!important;">
										<table id="datatable-cuentas pl-6"  class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="cuentas.LISTA_CUENTAS && cuentas.LISTA_CUENTAS.length > 0">
													<tr role="row" class="odd" v-for="cuenta in cuentas.LISTA_CUENTAS">
														<td style="width: 40%!important;">
															<div class="d-flex align-items-center">
																<div class="ml-4">
																	<div class="text-dark-75 font-weight-bold font-size-lg mb-0">
																		{{cuenta.TIPO_CUENTA}}
																	</div>
																	<a href="#" class="text-muted font-weight-bold text-hover-primary" v-if="cuenta.CODIGO_INTERNO">De la orden: {{cuenta.CODIGO_INTERNO}}</a>
																	<br>
																	<SPAN href="#" class="text-muted font-weight-bold text-hover-primary" v-if="cuenta.CODIGO_INTERNO"><b>({{cuenta.STATUS}})</b></SPAN>
																	<span class="text-muted" v-else>

																	</span>
																</div>
															</div>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg"> {{cuenta.MONTO_PAGABLE.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{cuenta.SALDO.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{cuenta.PAGADO.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}} </div>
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
									</div>
									<!-- Start of Pagination -->
									<div class="col-12" v-if="cuentas.LISTA_CUENTAS && cuentas.LISTA_CUENTAS.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap w-100">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>
												<!-- Select de registros visibles por página en tabla-->
												<div class="mr-6 my-auto ml-3">
													<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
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
									<!-- End of Pagination -->
								</div>
				        	</div>
				            <div class="tab-pane <?php if($selected_tab=='view_tab_productos_x_cliente'){echo'active';} ?>" id="view_tab_productos_x_cliente" role="tabpanel" >
								<div class="container-fluid my-auto" v-cloak>
									<div class="">
										<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
											<div class="w-75">
												<div class="input-group">
													<input  v-on:keyup.enter="buscar()" v-model="busqueda" type="text" placeholder="Busca por sku o nombre del producto" class="form-control mr-3" data-toggle="tooltip" data-placement="top" data-original-title="Ingrese el nombre del producto">
												
													<select @click="" class="form-control form-control-sm form-control-solid ml-3 px-3" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente" data-var-name="cliente_elegido" v-select2-app-productos-cliente >
														<option :value="null">Todos los clientes</option>
														<option v-for="cliente in lista_clientes" :value="cliente.ID"> {{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
													</select>
												
													<a class="btn btn-light-primary font-weight-bold font-size-base  ml-3" @click="buscar">Buscar</a>
												</div>
											</div>
											<div class="container w-25">
												<div class="row">
													<div  class="text-dark-50 font-weight-bold" >
														{{total_de_registros?? 0}} productos
													</div>
													<div class="dropdown dropdown-inline ml-auto">
														<button type="button" class="btn btn-light-primary btn-icon btn-xs" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"  v-if="check_distribucion">
															<i class="ki ki-bold-more-ver "></i>
														</button>
														<span v-else class="d-inline-block" data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
															title="Descarga desabilitada" data-content="
															La descarga de productos por cliente se encuentra deshabilitada debido a que no se encontraron resultados.
															">
															<button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base" style="pointer-events: none;" type="button" disabled><i class="ki ki-bold-more-ver "></i></button>
														</span>
														<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
															<a class="dropdown-item" href="#" @click="abrir_modal_reporte()">Exportar PDF</a>
															<div class="dropdown-divider"></div>
															<a class="dropdown-item " href="#" @click="generar_excel">Exportar excel</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									
									<hr/>
									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead  class="bg-white" style="top: 95px;">
											<tr>
												<th style="width: 15%!important;">SKU</th>
												<th style="width: 35%!important;">PRODUCTO</th>
												<th style="width: 15%!important;">CLIENTE</th>
												<th style="width: 20%!important;">U. DISTRIBUIDAS</th>
												<th style="width: 15%!important;">U. COBRADAS</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 45vh!important; max-height: 45vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
											<tbody  >	
												<template v-if="productos.length > 0">
													<tr role="row" class="odd" v-for="producto in productos">
														<td style="width: 15%!important;">
															{{producto.SKU}}
														</td>
														<td style="width: 35%!important;">
															<div class="font-weight-bold font-size-lg"> {{producto.NOMBRE_PRODUCTO}} </div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{producto.NOMBRE_CLIENTE}} </div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{producto.CANTIDAD_DISTRIBUIDA}} </div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{producto.CANTIDAD_COBRADA}} </div>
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
									</div>
									<!-- Tabla oculta para generar el excel del inventario -->
									<table class="table d-none" id="tabla-productos-excel" data-cols-width="30,35,40,40,20">
											<thead class="thead">
												<tr>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">SKU</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">PRODUCTO</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">CLIENTE</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">UNIDADES DISTRIBUIDAS</th>
													<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">UNIDADES COBRADAS</th>
																						
												</tr>
											</thead>
												<tbody>
													<tr v-for="producto in producto_excel">
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-a-wrap="true">
															{{producto.SKU}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-a-wrap="true">
															{{producto.NOMBRE_PRODUCTO}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-a-wrap="true"><!--data-num-fmt="#,##0.00;-#,##0.00"-->
															{{producto.NOMBRE_CLIENTE}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n">
															{{producto.CANTIDAD_DISTRIBUIDA}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n">
															{{producto.CANTIDAD_COBRADA}}
														</td>
																						
													</tr>
												</tbody>
										</table>
									<!-- Termina tabla oculta para generar el excel del inventario -->
									<!-- Start of Pagination -->
									<div class="col-12" v-if="productos.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center mt-3 flex-wrap w-100" v-show="productos.length > 0">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>
												<!-- Select de registros visibles por página en tabla-->
												<div class="mr-6 my-auto ml-3">
													<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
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
									<!-- End of Pagination -->
				                </div>
				        	</div>
							<div class="tab-pane <?php if($selected_tab=='view_tab_contactos'){echo'active';} ?>" id="view_tab_contactos" role="tabpanel" v-cloak>
								<div class="container-fluid my-auto" v-cloak>
									<div id="vue-search-contactos" class="mb-6" >
										<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
											<!-- Start of Info -->
											<div class="d-flex align-items-center flex-wrap mr-2">
												<div class="d-flex align-items-center">
													<div class="ml-5" style="width: 245px;">
														<div class="input-group input-group">
															<input id="busqueda" v-on:keyup.enter="buscar_contactos()" v-model="busqueda" type="text" placeholder="Busca por nombre o puesto" class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Ingrese el nombre o puesto del contacto a buscar">
														</div>
													</div>
													<a class="btn btn-light-primary btn btn-hover-bg-default mx-3 font-weight-bold" @click="buscar_contactos()" data-toggle="tooltip" data-placement="top" data-original-title="Filtra los resultados con los parámetros seleccionados"> Buscar </a>
													<span v-if="total_de_registros" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
														{{total_de_registros}} resultados
													</span>
													<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
														Sin resultados
													</span>
												</div>
											</div>
											<!-- End of Info -->
											<!-- Start of Toolbar -->
											<div class="d-flex align-items-center">
												<a @click="show_modal_insertar_contactos()" class="btn btn-light-primary font-weight-bold btn px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar un nuevo contacto al proveedor"> Agregar contacto</a>
											</div>
										</div>
									</div>
									<hr/>
									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead  class="bg-white" style="top: 95px;">
											<tr>
												<th style="width: 25%!important;">Nombre</th>
												<th style="width: 30%!important;">Email</th>
												<th style="width: 25%!important;">Telefono</th>
												<th style="width: 20%!important;">Acciones</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 46vh!important; max-height: 46vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
												<template v-if="contactos.length > 0">
													<tr role="row" class="odd" v-for="contacto in contactos">
														<td style="width: 25%!important;">
															<span style="width: 250px;">
															<div class="d-flex align-items-center">
																<!-- <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
																<img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/20220705231939333d4d585a8acaa2e61a090f0e2509f0.jpg" alt="photo">
																</div> -->
																<div class="ml-4">
																<div class="text-dark-75 font-weight-bold font-size-lg mb-0">{{contacto.NOMBRE}}</div>
																<a href="#" class="text-muted font-weight-bold text-hover-primary">{{contacto.PUESTO}}</a>
																</div>
															</div>
															</span>
														</td>
														<td style="width: 30%!important;">
															<div class="font-weight-bold font-size-lg"> {{contacto.EMAIL}} </div>
														</td>
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{contacto.TELEFONO}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
															<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
																<a class="dropdown-item" @click="show_modal_editar(contacto.ID, contacto.NOMBRE, contacto.PUESTO, contacto.EMAIL, contacto.TELEFONO)">Editar</a>
																<div class="dropdown-divider"></div>
																<a class="dropdown-item" @click="eliminar_contacto(contacto.ID, contacto.NOMBRE)">Eliminar</a>
															</div>
															</div>
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="4" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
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
													<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
														<option :value="null">Todos</option>
														<option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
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
<div class="modal fade" id="vue-modal-insertar-editar-contactos">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Agregar contacto</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
            <div class="container-fluid">
                <div class="row pb-5">
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Nombre<span class="text-danger">*</span></label>
							<input type="text" v-model="nombre_contacto" maxlength="100" class="form-control" placeholder="ej. Daniel Pérez H." >
							<small class="form-text text-muted">Nombre del contacto.</small>
						</div>
					</div>
					
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Email<span class="text-danger">*</span></label>
							<input type="email" v-model="email_contacto" maxlength="100" class="form-control" placeholder="ej. daniel@gmail.com.com">
							<small class="form-text text-muted">Correo electrónico del contacto.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Puesto<span class="text-danger">*</span></label>
							<input type="text" v-model="puesto_contacto" maxlength="100" class="form-control" placeholder="ej. Gerente de ventas">
							<small class="form-text text-muted">Puesto del contacto</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Teléfono<span class="text-danger">*</span></label>
							<input type="text" v-model="telefono_contacto" maxlength="100" class="form-control" placeholder="ej. 55 1234 5678">
							<small class="form-text text-muted">Teléfono del contacto</small>
						</div>
					</div>
                </div>
				
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button @click="guardar_contacto()" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Start of Modal -->
<div class="modal fade" id="vue-modal-editar-proveedor">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Actualizar proveedor</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm">
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Nombre del proveedor<span class="text-danger">*</span></label>
                                <input type="text" v-model="proveedor.NOMBRE" maxlength="100" class="form-control" placeholder="ej. Distribuidora Zaragoza">
                                <small class="form-text text-muted">Nombre con el qué se identifica al proveedor.</small>
                            </div>
                        </div> 
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Clave del proveedor<span class="text-danger">*</span></label>
                                <input v-model="proveedor.CLAVE" maxlength="20" class="form-control" placeholder="ej: CDL">
                                <small class="form-text text-muted">Clave corta interna. Máximo veinte caracteres.</small>
                            </div>
                        </div>                                               
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Razón social del proveedor<span class="text-danger">*</span></label>
                                <input type="text" v-model="proveedor.RAZON_SOCIAL" maxlength="250" class="form-control" placeholder="ej. Zarago Zar Distri S.A. de C.V.">
                                <small class="form-text text-muted">Razón social del proveedor.</small>
                            </div>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>RFC del proveedor<span class="text-danger">*</span></label>
                                <input type="text" v-model="proveedor.RFC" maxlength="15" class="form-control" placeholder="ej. ZARZ981205H34">
                                <small class="form-text text-muted">Ingrese únicamente números y letras.</small>
                            </div>
                        </div>                        
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Entidad federativa<span class="text-danger">*</span></label>
                                <select data-var-name="estado" id="estado" class="ml-2 form-control form-control-sm form-control-solid h-25" data-toggle="tooltip" data-placement="top" data-original-title="Seleccione un estado de origen" v-select2-appmodal>
                                    <option value="" selected>Entidad federativa</option>
                                    <option v-for="e in estados" :key="e.CLAVE" v-bind:value="e.CLAVE">{{ e.NOMBRE_ESTADO }}</option>
                                </select>
                                <small class="form-text text-muted">Seleccione la entidad federativa.</small>
                            </div>
                        </div>                        
                    </div>
                    <div class="col-sm">                   
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Nombre<span class="text-danger">*</span></label>
                                <input type="text" v-model="proveedor.TITULAR" maxlength="100" class="form-control" placeholder="ej. Juan Eduardo Pérez H.">
                                <small class="form-text text-muted">Persona responsable o punto de contacto.</small>
                            </div>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Correo electrónico<span class="text-danger">*</span></label>
                                <input type="email" v-model="proveedor.EMAIL" maxlength="320" class="form-control" placeholder="ej. juan.eduardo@outlook.com">
                                <small class="form-text text-muted">Correo electrónico del contacto.</small>
                            </div>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Teléfono 1<span class="text-danger">*</span></label>
                                <input v-model="proveedor.TELEFONO_1" maxlength="20" class="form-control" placeholder="ej. 55-2324-2333">
                                <small class="form-text text-muted">Teléfono principal de contacto.</small>
                            </div>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Teléfono 2</label>
                                <input v-model="proveedor.TELEFONO_2" maxlength="20" class="form-control" placeholder="ej. +52-777-345-3454">
                                <small class="form-text text-muted">Teléfono secundario (opcional)</small>
                            </div>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Descuento base<span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    v-model="proveedor.DESCUENTO_BASE" 
                                    @keydown="comprobar_descuento_keydown"
									@input="normalizar_descuento"
                                    @blur="validar_descuento_blur"
									@paste="handlePasteDescuento"
                                    class="form-control" 
                                    placeholder="ej. 50"
                                    inputmode="decimal"
                                >
                                <small class="form-text text-muted">Sólo porcentajes de 0 a 100</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm">
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Banco<span class="text-danger">*</span></label>
                                <input type="text" v-model="proveedor.BANCO" maxlength="50" class="form-control" placeholder="ej. BBVA">
                                <small class="form-text text-muted">Correo electrónico del contacto.</small>
                            </div>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Número de cuenta<span class="text-danger">*</span></label>
                                <input v-model="proveedor.NO_CUENTA" maxlength="30" class="form-control" placeholder="ej.0723034684">
                                <small class="form-text text-muted">Ingrese unicamente números.</small>
                            </div>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>CLABE interbancaria<span class="text-danger">*</span></label>
                                <input min="0" v-model="proveedor.CLABE_INTERBANCARIA" maxlength="18" class="form-control" placeholder="ej.00943450723034684">
                                <small class="form-text text-muted">Ingrese unicamente números.</small>
                            </div>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Dirección del proveedor<span class="text-danger">*</span></label>
                                <input type="text" v-model="proveedor.DIRECCION" class="form-control" placeholder="ej. Calzada Zaragoza #454">
                                <small class="form-text text-muted">Dirección principal del proveedor.</small>
                            </div>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="form-group mb-0">
                                <label>Días de consignación<span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    v-model="proveedor.DIAS_CONSIGNACION" 
                                    @keydown="comprobar_dias"
                                    @blur="validar_dias_blur"
                                    class="form-control" 
                                    placeholder="ej. 10"
                                    inputmode="numeric"
                                >
                                <small class="form-text text-muted">Ingrese únicamente números enteros.</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" @click="actualizar_proveedor()" data-dismiss="modal">Cerrar</button>
                    <button @click="editar_proveedor()" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal-->
<div class="modal fade" id="vue-modal-imprimir-reporte-distribucion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-titulo">Reporte de distribución</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body" style="height: 70vh!important; max-height: 70vh!important;">
							<div id="reporte" v-html="reporte" ></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
                </div>
            </div>
        </div>
</div>

<script>
    var global_id_proveedor = '<?= $_REQUEST['id_proveedor'] ?? '' ?>';
</script>