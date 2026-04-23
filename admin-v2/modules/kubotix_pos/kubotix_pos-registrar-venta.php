<style>
	.modal-body-carrito{
    height: 50vh;
	position: relative;
	padding: 1.75rem;
    overflow-y: auto;	
	}
	.custom-button-container {
        display: flex;
        align-items: center;
        margin: 0 -5px; 
    }

    .custom-divider {
        width: 1px;
        background-color: #e5e5e5; 
        height: 30px; 
        margin: 0 10px; 
    }
	.border-red {
		border-color: red !important; 
	}
	.disabled-link {
		color: #999; 
		cursor: not-allowed; 
		pointer-events: none; 
		text-decoration: none;
	}
	.disabled-link:hover {
		color: #999;
	}
</style>
<link href="assets/css/pages/wizard/wizard-6.css" rel="stylesheet" type="text/css" />

<div class="content d-flex flex-column flex-column-fluid" id="vue-pos">
	<div class="d-flex flex-column-fluid" >
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<div class="row">
				<!--begin::Card-->
				<div class="col-md-9">
					<div class="card card-custom" style="padding: 0px; position: relative; top: -70px; min-height: 640px;">
						<div class="card-header d-flex flex-wrap py-4">
							<div class="col-9 d-flex">
								<div class="card-title">
									<div class="input-group input-group-sm align-items-center">
										<input type="text" id="input-busqueda" v-model="busqueda" @keyup.enter="buscar_productos" class="form-control" placeholder="Buscar por nombre o SKU..." style="width: 35rem;">
										<div class="input-group-append">
											<button class="btn btn-primary" type="button" @click="buscar_productos">Buscar</button>
										</div>

										<select v-model="filtro_categoria" id="filtroCategoria" @change="buscar_productos" class="mx-2 form-control form-control-sm h-25" data-toggle="tooltip" data-placement="top" data-original-title="Seleccione una categoria para filtrar los resultados" style="width: 170px;">
											<option value="" selected>Todas las categorias</option>
											<option v-for="c in categorias" :value="c.ID">{{ c.NOMBRE_CORTO_CATEGORIA }}</option>
										</select>

										<div data-toggle="tooltip" title="" data-placement="right" data-original-title="Limpiar filtros" class="dropdown dropdown-inline"><a @click="limpiar_filtros()" class="btn btn-sm btn-light-primary py-2 px-4"><span class="svg-icon svg-icon-primary svg-icon-md m-0">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
														<rect x="0" y="0" width="24" height="24" fill="none" stroke="none" />
														<path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.013 3H2l8 9.46V19l4 2v-8.54l.9-1.055M22 3l-5 5m0-5l5 5" />
													</svg>
												</span></a>
											
										</div>
									</div>
								</div>
							</div>
							<div class="col-3">
								<div class="dropdown dropdown-inline" style="float: right;">
									<a class="pr-3">{{sucursal_sesion_label}} ({{sucursal_sesion}})</a>
									<a href="#" class="btn btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<span class="svg-icon svg-icon-primary svg-icon-2x">
											<!--begin::Svg Icon | path:assets/media/svg/icons/Files/File-plus.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24"/>
													<path d="M14.0069431,7.00607258 C13.4546584,7.00607258 13.0069431,6.55855153 13.0069431,6.00650634 C13.0069431,5.45446114 13.4546584,5.00694009 14.0069431,5.00694009 L15.0069431,5.00694009 C17.2160821,5.00694009 19.0069431,6.7970243 19.0069431,9.00520507 L19.0069431,15.001735 C19.0069431,17.2099158 17.2160821,19 15.0069431,19 L3.00694311,19 C0.797804106,19 -0.993056895,17.2099158 -0.993056895,15.001735 L-0.993056895,8.99826498 C-0.993056895,6.7900842 0.797804106,5 3.00694311,5 L4.00694793,5 C4.55923268,5 5.00694793,5.44752105 5.00694793,5.99956624 C5.00694793,6.55161144 4.55923268,6.99913249 4.00694793,6.99913249 L3.00694311,6.99913249 C1.90237361,6.99913249 1.00694311,7.89417459 1.00694311,8.99826498 L1.00694311,15.001735 C1.00694311,16.1058254 1.90237361,17.0008675 3.00694311,17.0008675 L15.0069431,17.0008675 C16.1115126,17.0008675 17.0069431,16.1058254 17.0069431,15.001735 L17.0069431,9.00520507 C17.0069431,7.90111468 16.1115126,7.00607258 15.0069431,7.00607258 L14.0069431,7.00607258 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.006943, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-9.006943, -12.000000) "/>
													<rect fill="#000000" opacity="0.3" transform="translate(14.000000, 12.000000) rotate(-270.000000) translate(-14.000000, -12.000000) " x="13" y="6" width="2" height="12" rx="1"/>
													<path d="M21.7928932,9.79289322 C22.1834175,9.40236893 22.8165825,9.40236893 23.2071068,9.79289322 C23.5976311,10.1834175 23.5976311,10.8165825 23.2071068,11.2071068 L20.2071068,14.2071068 C19.8165825,14.5976311 19.1834175,14.5976311 18.7928932,14.2071068 L15.7928932,11.2071068 C15.4023689,10.8165825 15.4023689,10.1834175 15.7928932,9.79289322 C16.1834175,9.40236893 16.8165825,9.40236893 17.2071068,9.79289322 L19.5,12.0857864 L21.7928932,9.79289322 Z" fill="#000000" fill-rule="nonzero" transform="translate(19.500000, 12.000000) rotate(-90.000000) translate(-19.500000, -12.000000) "/>
												</g>
											</svg>
											<!--end::Svg Icon-->
										</span>
									</a>									
									<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
										<a class="dropdown-item" @click="cambiar_sucursal()" >Cambiar sucursal</a>
										<a class="dropdown-item" @click="cerrar_sesion()" >Cerrar sesión</a>
									</div>
								</div>
							</div>
							<!--<div id="4" class="d-flex align-items-center" style="font-size: 0.75rem;">
								<p v-if="filtroCategoria" class="ml-4 pt-1 text-dark-50 font-weight-bold align-middle my-auto"><b>Categoria seleccionada:</b> {{ nombreLargoCategoria }}</p>
								<p v-else="filtroCategoria" class="ml-4 pt-1 text-dark-50 font-weight-bold align-middle my-auto"><b>Categoria seleccionada:</b> Ninguna</p>
							</div>-->
						</div>


						<template v-if="productos.length > 0">
							<!--begin::Card body-->
							<div class="card-body">
								<!--begin::Products-->
								<div class="row">
									<!--begin::Product-->
									<div class="col-md-2 col-xxl-2 col-lg-2" v-for="p in productos">
										<!--begin::Card-->
										<div class="card card-custom mb-3 card-shadowless" style="border: 1px solid #e2e2e2; height: 14rem;">
											<div class="card-body p-0">
												<!--begin::Image-->
												<div class="overlay">
													<div class="overlay-wrapper text-center">
														<img v-if="p.IMAGEN" v-bind:src="ruta_a_imagen(p.IMAGEN)" class="mw-40 w-80px h-80px" style="object-fit: contain;">
														<img v-else src="assets/media/clever/no-image.png" class="mw-40 w-80px h-80px">
													</div>
													<div v-if="p.EXISTENCIAS != null && p.EXISTENCIAS > 0" class="overlay-layer">
														<a @click="agregar_a_carrito(p.ID_PRODUCTO, p.ID_ALMACEN)" class="btn font-weight-bolder btn-sm btn-light-primary">Agregar</a>
													</div>
												</div>
												<!--end::Image-->
												<!--begin::Details-->
												<div class="text-center mt-0 mb-md-0 mb-lg-0 mb-md-0 mb-lg-0 mb-lg-0 mb-0 d-flex flex-column" style="border-top: 1px solid #f3f1f1;">
													<span class="font-size-xs">{{limit_text(p.NOMBRE_PRODUCTO, 50)}}</span>

													<span v-if="p.EXISTENCIAS != null && p.EXISTENCIAS > 0" class="font-size-xs font-weight-bolder">${{p.PRECIO_VENTA}}</span>
													<span v-else class="font-size-xs font-weight-bolder">
														<span class="label label-danger label-sm label-outline-danger label-inline">Agotado</span>
													</span>

													<span class="font-size-xs text-muted" style="font-size: 0.65rem;">
														SKU: {{p.SKU}}
													</span>
													<span class="font-size-xs text-muted" style="font-size: 0.65rem;">
														{{p.NOMBRE_ALMACEN}}
													</span>
												</div>
												<!--end::Details-->
											</div>
										</div>
										<!--end::Card-->
									</div>
								</div>

								<!--end::Products-->

                                <!--begin::Pagination-->
								<div class="col-12">
									<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
									    <div class="d-flex flex-wrap py-2 mr-3">
			                                
			                                    <div class="mr-6 my-auto ml-3" style="width: 110px;">
				                                    
			                                    </div>
			                                    <a @click="mover_pagina(1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
				                                  <i class="ki ki-bold-double-arrow-back icon-xs"></i>
			                                    </a>
			                                    <a @click="mover_pagina(pagina_actual-1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
				                                  <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
			                                    </a>
			                                    <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
			                                    <a @click="mover_pagina(pagina_actual+1)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
				                                   Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
			                                    </a>
			                                    <a @click="mover_pagina(total_de_paginas)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
				                                   <i class="ki ki-bold-double-arrow-next icon-xs"></i>
			                                    </a>
		                                </div>
								    </div>	
								</div>
								<!--end::Pagination-->


							</div>
						</template>
						<template v-else>
							<div class="card-body d-flex mx-auto">
								<div class="d-flex align-items-center justify-content-center w-auto mx-30">
									<div>
										<h2 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">No se han encontrado resultados</h2>
										<h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Verifique sus parámetros de búsqueda o contacte a su administrador si cree que se trata de un error</h6>
									</div>
								</div>
							</div>
						</template>
						<!--begin::Card body-->
					</div>
				</div>
				<!--end::Card-->
				<!--begin::Card-->
				<div class="col-md-3">
					<div class="card card-custom" style="padding: 0px; position: relative; top: -70px;">
						<!--begin::Card body-->
						<div class="card-body pt-10" id="div-carrito" style="padding: 10px;">
							<div id="div-items-list" style="overflow-y: auto;">

								<!--begin::Item-->
								<div class="d-flex flex-row align-items-center rounded mb-2" style="border: 1px solid #e2e2e2; padding: 10px;" v-for="(n, index) in carrito">
									<!--begin::Symbol-->
									<div class="symbol symbol-50 symbol-1by1 flex-shrink-0 mr-2" style="height: 100%;">
										<img v-if="n.IMAGEN" v-bind:src="ruta_a_imagen(n.IMAGEN)" class="mw-80 w-80px h-80px" style="object-fit: contain; pointer-events: none;">
										<img v-else src="assets/media/clever/no-image.png" class="mw-80 w-80px h-80px">
									</div>
									<!--end::Symbol-->

									<!--begin::Product-Info-->
									<div class="d-flex flex-column" style="width: 100%;">
										<!--begin::Title-->
										<div class="dropdown dropdown-inline ml-auto" v-if="global_permitir_descuentos && permiso_vendedor_descuentos">
											<button type="button" class="btn btn-light-primary btn-icon btn-xs" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											<i class="ki ki-bold-more-ver"></i>
											</button>
											<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
												<a class="dropdown-item" @click="agregar_descuento_producto(index)" :class="{'disabled': n.DESCUENTO == 'agregar' || n.DESCUENTO == 'editar'}" v-if="n.DESCUENTO == null || n.DESCUENTO == 'agregar'">Agregar descuento</a>
												<a class="dropdown-item" @click="agregar_descuento_producto(index)" :class="{'disabled': n.DESCUENTO == 'agregar' || n.DESCUENTO == 'editar'}" v-else-if="n.DESCUENTO == 'descuento_aplicado' || n.DESCUENTO == 'editar'">Editar descuento</a>
												<!--div class="dropdown-divider"></div>
												<a class="dropdown-item disabled" href="#">Eliminar</a-->
											</div>
										</div>
										<div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 pr-3 ml-2" style="width: 100%;">
											<a href="#" class="text-dark-75 font-weight-bold font-size-lg">
												{{limit_text(n.NOMBRE_PRODUCTO, 40)}}
											</a>
											<span class="text-muted font-size-xs mb-2">
												SKU: {{n.SKU}}
											</span>
										</div>
										<!--end::Title-->
										<!--begin::Down-Info-->
										<div class="cont_selector d-flex align-items-center py-lg-0 py-2">
											<div class="d-flex flex-row justify-content-between" style="width: 100%;">
												<!--begin::Subtotal-->
												<div class="subtotal_venta mt-2 ml-2">
													<span class="text-dark-75 font-weight-bold font-size-lg" :class="{'text-muted font-size-xs': n.DESCUENTO == 'descuento_aplicado'}" :style="{'text-decoration': n.DESCUENTO == 'descuento_aplicado' ? 'line-through' : 'none'}"
													>${{n.PRECIO_VENTA}}</span>
												</div>
												<!--end::Subtotal-->
												<!--begin::Quantity-Control-btns-->
												<div class="selector_unidades" v-if="n.EXISTENCIAS != null && n.EXISTENCIAS > 0">
													<a @click="quitar_de_carrito(n.ID_PRODUCTO, n.ID_ALMACEN, index)" class="btn btn-primary btn-selector" style="color:white; user-select: none;">-</a>
													<span class="unidades_seleccionadas font-size-lg font-weight-bolder mr-2 mt-4 ml-2"> x {{n.CANTIDAD}}</span>
													<a @click="agregar_a_carrito(n.ID_PRODUCTO, n.ID_ALMACEN, index)" class="btn btn-primary btn-selector" style="color:white; user-select: none;">+</a>
												</div>
												<div class="selector_unidades" v-else>
													<a @click="quitar_de_carrito(n.ID_PRODUCTO, n.ID_ALMACEN, index)" class="btn btn-primary btn-selector" style="color:white; user-select: none;">-</a>
													<span class="unidades_seleccionadas font-size-lg font-weight-bolder mr-2 mt-4 ml-2"> x {{n.CANTIDAD}}</span>
													<!-- <a @click="agregar_a_carrito(n.ID_PRODUCTO, n.ID_ALMACEN, index)" class="btn btn-primary btn-selector" style="color:white; user-select: none;">+</a> -->													
													<a href="#" class="btn btn-primary btn-selector disabled-link">+</a>
												</div>
												<!--end::Quantity-Control-btns-->
											</div>
											<!--end::Product-Info-->
										</div>
										<!--begin::Down-Info-->
										<div class="cont_selector d-flex align-items-center py-lg-0 py-2" v-if="n.DESCUENTO != null && n.DESCUENTO != 'descuento_aplicado'">
											<div class="d-flex flex-row justify-content-between" style="width: 100%;">
												<!--begin::Subtotal-->
												<div class="form-group col-5 p-0 mb-0">
													<div class="input-group input-group-sm p-0">
													<div class="input-group-prepend">
														<button class="btn btn-light-primary" type="button" @click="cambiar_tipo_descuento_producto(index)">
															<span v-if="n.TIPO_DESCUENTO=='cantidad'" key="dollar">$</i></span>
															<span v-else-if="n.TIPO_DESCUENTO=='porcentaje'" key="percent">%</span>
														</button>
													</div>
													<input type="number" class="form-control" v-model="n.PORCENTAJE_DESCUENTO" @input="validar_descuento_porcentaje(index)" placeholder="Descuentos" v-if="n.TIPO_DESCUENTO=='porcentaje'" min="0" :max="maximo_descuento_vendedor">
													<input type="number" class="form-control" v-model="n.CANTIDAD_DESCUENTO" @input="validar_descuento_cantidad(index)" placeholder="Descuentos" v-else-if="n.TIPO_DESCUENTO=='cantidad'" min="0" :max="n.PRECIO_VENTA * maximo_descuento_vendedor / 100">
													</div>
												</div>
												<!--end::Subtotal-->
												<!--begin::Quantity-Control-btns-->
												<div v-if="n.EXISTENCIAS != null && n.EXISTENCIAS > 0" class="selector_unidades col-7 p-0 mx-2">
												<button class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px;" @click="quitar_descuento_producto(index)"><i class="la la-remove icon-xs"></i></button>
												<button class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px;" @click="aplicar_descuento_producto(index)"><i class="la la-check icon-xs"></i></button>
												</div>
												<div class="selector_unidades" v-else>
													<a @click="quitar_de_carrito(n.ID_PRODUCTO, n.ID_ALMACEN, index)" class="btn btn-primary btn-selector" style="color:white; user-select: none;">✔️</a>
													<span class="unidades_seleccionadas font-size-lg font-weight-bolder mr-2 mt-4 ml-2"> x {{n.CANTIDAD}}</span>
													<!-- <a @click="agregar_a_carrito(n.ID_PRODUCTO, n.ID_ALMACEN, index)" class="btn btn-primary btn-selector" style="color:white; user-select: none;">+</a> -->													
													<a href="#" class="btn btn-primary btn-selector disabled-link">+</a>
												</div>
												<!--end::Quantity-Control-btns-->
											</div>
											<!--end::Product-Info-->
										</div>
										<!--end::Down-Info-->


										<!--begin::Down-Info-->
										<div class="cont_selector d-flex align-items-center py-lg-0 py-2" v-if="n.DESCUENTO == 'descuento_aplicado'">
											<div class="d-flex flex-row justify-content-between" style="width: 100%;">
												<!--begin::Subtotal-->
												<div class="subtotal_venta mt-2 ml-2">
													<span class="text-dark-75 font-weight-bold font-size-lg">${{n.PRECIO_DESCUENTO.toFixed(2)}}</span>
													<span class="text-primary font-size-xs" v-if="n.TIPO_DESCUENTO=='cantidad'">${{ parseFloat(n.CANTIDAD_DESCUENTO).toFixed(2)}}</span>
													<span class="text-primary font-size-xs" v-else-if="n.TIPO_DESCUENTO=='porcentaje'">{{ parseFloat(n.PORCENTAJE_DESCUENTO).toFixed(2)}}%</span>
													
												</div>
												<!--end::Subtotal-->
												<!--end::Quantity-Control-btns-->
											</div>
											<!--end::Product-Info-->
										</div>
										<!--begin::Down-Info-->
									</div>
								</div>
								<!--end::Item-->

							</div>

							<div class="d-flex flex-wrap align-items-center mb-5 mt-5" style="padding: 5px;">
								<!--begin::Title-->
								<div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 mr-2">
									<a href="#" class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
										Subtotal
										<span class="font-size-sm text-muted">
											({{cantidad_productos}} productos)
										</span>
									</a>
								</div>
								<!--end::Title-->
								<!--begin::Section-->
								<div class="d-flex align-items-center mt-lg-0 mt-3">
									<!--begin::Label-->
									<div class="mr-10">
										<span class="text-dark-75 font-size-lg font-weight-bolder">
										${{ (Math.ceil(subtotal * 100) / 100).toLocaleString('en-US', {minimumFractionDigits: 2,maximumFractionDigits: 2,})}}
										</span>							
									</div>
									<!--end::Label-->
								</div>
								<!--end::Section-->
							</div>
							<button type="button" class="btn btn-primary btn-lg btn-block" :disabled="this.carrito.length === 0" data-toggle="modal" @click="abrir_modal_cobrar">Cobrar</button>
							<div class="row mt-3" style="display: none;">
								<div class="col-md-6">
									<button type="button" class="btn btn-primary btn-sm btn-block" :disabled="this.retomar_carritos === 0" data-toggle="modal" data-target="#modal-carritos-disponibles">Retomar carrito</button>
								</div>
								<div class="col-md-6">
									<button type="button" class="btn btn-primary btn-sm btn-block" :disabled="this.carrito.length === 0" data-toggle="modal" data-target="#modal-guardar-carrito" data-toggle="tooltip" title="" data-placement="top" data-original-title="Limpiar filtros">Guardar carrito</button>
								</div>
							</div>
						</div>
						<!--begin::Card body-->
					</div>
				</div>
				<!--end::Card-->
			</div>
		</div>
		<!--end::Container-->
	</div>

	<!-- begin modal pago-->
	<div class="modal fade" id="modal-solicitar-factura" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-show="CNT_GRL_PERMISO_FACTURACION">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Solicitud de factura</h5>
					<button type="button" class="close" data-dismiss="modal" @click="limpiarmodals" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<p>¿Necesita una factura?</p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" @click="show_modal_cobro_1(false)">No, gracias</button>
					<button type="button" class="btn btn-primary font-weight-bold" @click="show_modal_cobro_1(true)">Sí, necesito factura</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-cobro" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-app>
		<div class="modal-dialog modal-dialog-scrollable" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Registro de cliente</h5>
					<button type="button" class="close" data-dismiss="modal" @click="limpiarmodals" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-header" v-if="!solicitud_factura">
					<p>¿Está registrado con nosotros?</p>
					<button type="button" class="btn btn-sm btn-light font-weight-bold text-center" data-dismiss="modal" data-toggle="modal" :data-target="'#modal-cobro2'" @click="seleccionar_operacion_modal(VNT_POS_FLUJO_COBRO == 'SLIM'? 'metodo_pago' : null)">Omitir Cliente</button>
					
				</div>
				<div class="modal-body">
					<ul class="nav nav-tabs">
						<li class="nav-item">
							<a class="nav-link active" data-toggle="tab" href="#buscar-tab" @click="opcionClientes('Buscar')">Buscar</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab" href="#registrar-tab"@click="opcionClientes('Registrar')">Registrar</a>
						</li>
					</ul>
					<div class="tab-content">
						<div class="tab-pane fade show active" id="buscar-tab">
							<div class="input-group mb-3 mt-4">
								<div class="input-group-prepend">
									<button class="btn btn-light" @click="buscar_usuarios"><i class="fas fa-search"></i></button>
								</div>
								<input type="text" class="form-control" placeholder="Busca clientes por teléfono o email" v-model="info_usuario" @keyup.enter="buscar_usuarios">
							</div>
							<div v-if="!id_usuario">
								<p>Aún no se realizan búsquedas.</p>
							</div>
							<div v-else>								
								<div>
									<div class="form-group">																		
										<label>
											Nombre
										</label>
										<input type="text" v-model="info_usuario_resultados.NOMBRE" class="form-control" maxlength="5" placeholder="ej. Juan" disabled>											
									</div>
									<div class="form-group">																		
										<label>
											Teléfono
										</label>
										<input type="text" v-model="info_usuario_resultados.TELEFONO_1" class="form-control" maxlength="5" placeholder="ej. 54231" disabled>											
									</div>
									<div class="form-group">																		
										<label>
											Email
										</label>
										<input type="text" v-model="info_usuario_resultados.EMAIL" class="form-control" maxlength="5" placeholder="ej. juan@gmail.com" disabled>											
									</div>
								</div>
								<div v-if="solicitud_factura">
									<form>	
										<div class="form-group">																		
											<label>
												RFC<span class="text-danger">*</span>
											</label>
											<input type="text" v-model="info_usuario_resultados.RFC" class="form-control" maxlength="13" minlength="12" placeholder="ej. AERP101202123">											
										</div>									
										<div class="form-group">																		
											<label>
												Razón social<span class="text-danger">*</span>
											</label>
											<input type="text" v-model="info_usuario_resultados.RAZON_SOCIAL" class="form-control" minlength="5" placeholder="ej. SERVICIOS S.A de C.V">
										</div>
										<div class="form-group">																		
											<label>
												Código postal<span class="text-danger">*</span>
											</label>
											<input type="number" v-model="info_usuario_resultados.CLAVE_CODIGO_POSTAL" class="form-control" min="5" max="5" placeholder="ej. 54231">											
										</div>
										<div class="form-group">
											<label>
												Régimen fiscal<span class="text-danger">*</span>
											</label>
											<v-autocomplete
												@change="(CLAVE) => get_all_CFDI_by_regimen(CLAVE ?? null)"
												class="v-autocomplete_modal"
												v-model="info_usuario_resultados.CLAVE_REGIMEN_FISCAL"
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
										<div class="form-group">
											<label>
												Uso de CFDI<span class="text-danger">*</span>
											</label>
											<v-autocomplete											
												class="v-autocomplete_modal"
												v-model="info_usuario_resultados.CLAVE_USO_CFDI"
												:items="lista_uso_cfdi"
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
									</form>									
								</div>
							</div>
							<div v-else>
								<p>No se encontraron resultados.</p>
							</div>
						</div>
						<div class="tab-pane fade mt-4" id="registrar-tab">
							<form>
								<div class="form-group">
									<label for="nombre">Nombre completo<span class="text-danger">*</span></label>
									<input type="text" class="form-control" id="nombre" name="nombre" required v-model="usuario.nombre">
									<small class="form-text text-muted">Nombre completo del cliente.</small>
								</div>
								<div class="form-group">
									<label for="telefono1">Teléfono</label>
									<input type="text" class="form-control" id="telefono1" maxlength="20" @keydown="comprobar_telefono" name="telefono1" placeholder="ej. 5523242333" required v-model="usuario.telefono1">
									<small class="form-text text-muted">Teléfono del cliente.</small>
								</div>
								<div class="form-group">
									<label for="email">Email<span class="text-danger">*</span></label>
									<input type="email" class="form-control" id="email" @keydown="comprobar_correo" name="email" required v-model="usuario.email" placeholder="ej. jorge@gmail.com">
									<small class="form-text text-muted">Email del cliente.</small>
								</div>
								<!-- <button type="submit" id="btnRegistrarCliente" class="btn btn-sm btn-primary font-weight-bold" @click="registrarUsuario" style="float: right;">Registrar</button> -->
							
								<div v-if="solicitud_factura">
									<div class="form-group">																		
										<label>
											RFC<span class="text-danger">*</span>
										</label>
										<input type="text" v-model="usuario.RFC" class="form-control" maxlength="13" minlength="12" placeholder="ej. AERP101202123">											
									</div>																	
									<div class="form-group">																		
										<label>
											Razón social<span class="text-danger">*</span>
										</label>
										<input type="text" v-model="usuario.razon_social" class="form-control" minlength="5" placeholder="ej. SERVICIOS S.A de C.V">
									</div>
									<div class="form-group">																		
										<label>
											Código postal<span class="text-danger">*</span>
										</label>
										<input type="number" v-model="usuario.codigo_postal" class="form-control" min="5" max="5" placeholder="ej. 54231">											
									</div>
									<div class="form-group">
										<label>
											Régimen fiscal<span class="text-danger">*</span>
										</label>
										<v-autocomplete
											@change="get_all_CFDI_by_regimen"
											class="v-autocomplete_modal"
											v-model="usuario.regimen_fiscal"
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
									<div class="form-group">
										<label>
											Uso de CFDI<span class="text-danger">*</span>
										</label>
										<v-autocomplete											
											class="v-autocomplete_modal"
											v-model="usuario.uso_cfdi"
											:items="lista_uso_cfdi"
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
								</div>
							</form>									
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" @click="limpiarBusqueda(); limpiarRegistro();">Limpiar</button>
					<button type="button" class="btn btn-primary font-weight-bold" @click="showModalmodal_cobro2()">Continuar</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-cobro2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true" >
		<div class="modal-dialog" role="document">
			<div class="modal-content" style="max-height: 90vh;overflow-y: auto !important;">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-titulo"></h5>
					<button type="button" class="close" data-dismiss="modal" @click="limpiarmodals" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-header d-block">
					<h5 v-if="id_usuario">Cliente: {{info_usuario_resultados.NOMBRE}}</h5>
					<h1 class="text-primary" >Total: <strong>${{(Math.ceil(total_general * 100) / 100).toLocaleString('en-US', {minimumFractionDigits: 2,maximumFractionDigits: 2,})}}</strong></h1>
				</div>
				<div class="modal-body" >

					<div v-if="operacion_modal === 'descuento'">
						<div class="form-group mt-2">
							<label>Descuento: </label>
							<div class="input-group">
								<div class="input-group-prepend" @click="cambiar_tipo_descuento">
									<span v-if="tipo_descuento === 'porcentaje'" class="input-group-text">%</span>
									<span v-else-if="tipo_descuento === 'cantidad'" class="input-group-text">$</span>
								</div>
								<input type="number" class="form-control" v-model="porcentaje_descuento" @input="validar_descuento" @click="seleccionar_contenido" :class="permiso_vendedor_descuentos && global_permitir_descuentos? 'disabled' : ''"  v-if="tipo_descuento === 'porcentaje'" placeholder="0" />
								<input type="number" class="form-control" v-model="cantidad_descuento" @input="validar_cantidad_descuento" @click="seleccionar_contenido" :class="permiso_vendedor_descuentos && global_permitir_descuentos? 'disabled' : ''" v-else-if="tipo_descuento === 'cantidad'" placeholder="Descuento" />
							</div>
							<span class="form-text text-muted">Valor porcentual de 0 a 100% con hasta 2 decimales</span>
						</div>
						<div class="form-group text-center">
							<a class="btn btn-primary" @click="seleccionar_operacion_modal('propina')"> Aplicar </a>
						</div>
					</div>

					<div v-if="operacion_modal === 'propina'">
					    <label>Propina:</label>
						<div class="form-group mt-2">
							<div class="input-group">
								<div class="input-group-prepend" @click="alternar_tipo_valor_propina">
									<span v-if="!propina_es_porcentaje" class="input-group-text">$</span>
									<span v-else class="input-group-text">%</span>
								</div>
								<input v-if="!propina_es_porcentaje" type="number" class="form-control" placeholder="Propina" v-model="propina" @click="seleccionar_contenido"/>
								<input v-else type="number" class="form-control" placeholder="Propina %" v-model="cantidad_porcentaje" @click="seleccionar_contenido"/>
							</div>								
						</div>
						
						<div class="form-group text-center">
							<a class="btn btn-light-primary" @click="omitir_propina(); seleccionar_operacion_modal('metodo_pago');">Omitir</a>
							<a class="btn btn-primary" @click="seleccionar_operacion_modal('metodo_pago')">Agregar</a>
						</div>
					</div>

					<div v-if="operacion_modal === 'metodo_pago'">
						<div class="btn-group-vertical" role="group" aria-label="Vertical button group" style="width: 100%;">
							<button type="button" class="btn btn-outline-secondary btn-lg" @click="seleccionar_operacion_modal('efectivo')">
								Efectivo
							</button>
							<button type="button" class="btn btn-outline-secondary btn-lg" @click="seleccionar_operacion_modal('tarjeta')">
								Tarjeta
							</button>
							<button type="button" class="btn btn-outline-secondary btn-lg" @click="seleccionar_operacion_modal('transferencia')">
								Transferencia
							</button>
							<button type="button" class="btn btn-outline-secondary btn-lg" disabled>
								Pago dividido
							</button>
						</div>
					</div>

					<div v-if="operacion_modal === 'efectivo'">
						<button class="btn btn-sm btn-light float-right" @click="regresarSeleccionMetodoPago">
						Regresar
						</button>
						<p class="pb-4">Pago en efectivo:</p>
						<input type="text" @keydown="comprobar_numero" @click="seleccionar_contenido" class="form-control" v-model="recibido_efectivo">
						<div class = "m-0 mt-4 p-0" v-if="recibido_efectivo">
							<h4 class = "m-0 p-0 font-weight-bold">Cambio: ${{cambio.toLocaleString('en-US', {minimumFractionDigits: 2,maximumFractionDigits: 2,})}}</h4>
						</div>
					</div>

					<div v-if="operacion_modal === 'tarjeta'">
						<button class="btn btn-sm btn-light float-right" @click="regresarSeleccionMetodoPago">
						Regresar
						</button>
						<p class="pb-4">Folio del boucher:</p>
						<input type="text" class="form-control mb-3" v-model="recibido_tarjeta" placeholder="564654654564">
						<p class="pb-4">Tipo de tarjeta:</p>
						<select class="form-control" v-model="tipo_tarjeta">
							<option disabled value="">Selecciona un tipo de tarjeta</option>
							<option value="credito">Crédito</option>
							<option value="debito">Débito</option>
						</select>
					</div>

					<div v-if="operacion_modal === 'transferencia'">
						<div class="text-right">
							<button class="btn btn-sm btn-light" @click="regresarSeleccionMetodoPago">
								Regresar
							</button>
						</div>
						
						<div class="form-group mt-2">
							<p class="">Cuenta de destino:</p>
							<select type="text" class="form-control" v-model="cuenta_destino_transfer" placeholder="564654654564">
								<option :value="null"> Elige una cuenta... </option>
								<option v-for="cuenta in lista_cuentas" :value="cuenta.ID">  {{cuenta.BANCO}}  ({{cuenta.CLABE_INTERBANCARIA}} - {{cuenta.TITULAR_CUENTA}})  </option>
							</select>
						</div>
						<div class="form-group mt-2">
							<p class="">Nombre emisor:</p>
							<input type="text" class="form-control" v-model="nombre_emisor_transfer" placeholder="Juan Arturo Palafox Mera">
						</div>
						<div class="form-group mt-2">
							<p class="">CLABE interbancaria:</p>
							<input type="number" class="form-control" maxlength="18" v-model="clabe_interbancaria_transfer" @input="limitar_digitos('clabe_interbancaria_transfer', 18)" placeholder="123456789987654321">
						</div>
						<div class="form-group mt-2">
							<p class="">Clave de rastreo:</p>
							<input type="text" class="form-control" v-model="clave_rastreo_transfer" placeholder="74125896547410125">
						</div>
						<div class="form-group mt-2">
							<p class="">Concepto:</p>
							<input type="text" class="form-control" v-model="concepto_transfer" placeholder="Pago en caja 1 de...">
						</div>
						<div class="form-group mt-2">
							<p class="">Referencia numérica:</p>
							<input type="number" class="form-control" v-model="referencia_numerica_transfer" placeholder="1234567">
						</div>
				
					</div>

				</div>
				<div class="modal-footer" v-show="!(['descuento', 'propina', 'metodo_pago'].includes(this.operacion_modal))">
					<!-- <button type="button" class="btn btn-primary font-weight-bold" :disabled="this.carrito.length === 0 || !this.operacion_modal" @click="realizar_pago">Continuar</button> -->
					<span v-if="this.carrito.length === 0 || !this.operacion_modal" class="d-inline-block" data-toggle="tooltip" data-placement="top" data-original-title="Estará disponible una vez que seleccione un método de pago." style="cursor: not-allowed;">
						<button type="button" class="btn btn-primary font-weight-bold" style="pointer-events: none;" disabled>Continuar</button>
            		</span>
					
					<button v-else type="button" class="btn btn-primary font-weight-bold" v-else @click="realizar_pago_block_page">Continuar</button>
					
				</div>
			</div>
		</div>
	</div>

	<!-- <div class="modal fade" id="modal-cobro" tabindex="-1" role="dialog" aria-labelledby="modalDeCobro" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modalDecobro">Ventanilla de cobrosss</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form>
						<div class="form-group">
							<label class="col-form-label">Efectivo:</label>
							<input type="text" class="form-control" v-model="recibido_efectivo">
						</div>
						<div class="form-group">
							<label class="col-form-label">Tarjeta:</label>
							<input type="text" class="form-control" v-model="recibido_tarjeta">
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" :disabled="this.carrito.length === 0" @click="realizar_pago">Pagar</button>
				</div>
			</div>
		</div>
	</div> -->
	<!--end::modal pago-->

	<!-- begin modal inicio sesión-->
	<div class="modal fade" id="modal-inicio-sesion" tabindex="-1" role="dialog" aria-labelledby="modal-inicio-sesion" aria-hidden="true" data-backdrop="static" >
		<div class="modal-dialog modal-dialog-centered" role="document">

			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Inicia sesión en punto de venta</h5>
					</div>

					<div class="modal-body">
						<div class="form-group">
							<label> Vendedor
							</label>
							<input type="text" v-model="usuario_vendedor" class="form-control" disabled>
							<span class="form-text text-muted"> Es el usuario que inició sesión en el panel </span>
						</div>
						<div class="form-group">
							<label> Sucursal <span class="text-danger">*</span>
							</label>
							<select v-model="global_permisos_vendedor" class="form-control">
								<option value="{ID_ALMACEN: null, PERMITIR_DESCUENTOS: false, DESCUENTO_MAXIMO: 0 }" disabled selected>--selecciona una opción--</option>
								<option v-for="s in sucursales_vendedor" :value="{ID_ALMACEN: s.ID_ALMACEN, PERMITIR_DESCUENTOS: s.PERMITIR_DESCUENTOS == 1, DESCUENTO_MAXIMO: s.DESCUENTO_MAXIMO}" :key="s.ID_ALMACEN">
									{{ s.NOMBRE_ALMACEN }}
								</option>
							</select>
							<span class="form-text text-muted"> Selecciona la sucursal para registrar sus ventas </span>
						</div>
						<div class="alert alert-custom alert-outline-2x alert-outline-primary fade show mb-5" role="alert">
							<div class="alert-icon">
								<i class="flaticon-warning"></i>
							</div>
							<div class="alert-text">Al iniciar sesión en el punto de venta se guardarán todos los registros de movimientos de productos vinculados a tu cuenta.</div>
							<div class="alert-close">
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">
										<i class="ki ki-close"></i>
									</span>
								</button>
							</div>
						</div>
					</div>

					<div class="modal-footer">
						<a type="button" class="btn btn-light-primary font-weight-bold" href=".">Cancelar</a>
						<button type="button" class="btn btn-primary font-weight-bold" @click="inicia_sesion_pv()">Aceptar</button>
					</div>
				</div>
			</div>

		</div>
	</div>
	<!--end::modal inicio sesión-->

	<!-- begin modal continuar sesión-->
	<div class="modal fade" id="modal-continuar-sesion" tabindex="-1" role="dialog" aria-labelledby="modal-continuar-sesion" aria-hidden="true" data-backdrop="static" >
	    <div class="modal-dialog modal-dialog-centered" role="document">

	    	<div class="modal-dialog" role="document">
		        <div class="modal-content">
		            <div class="modal-header">
		                <h5 class="modal-title" id="exampleModalLabel">Ya cuentas con una sesión activa</h5>
		            </div>
		            
		            <div class="modal-body">
						<div class="form-group">
							<label> Vendedor Activo
							</label>
							<input type="text" v-model="usuario_vendedor" class="form-control" disabled>
						</div>
						<div class="form-group">
							<label> Sucursal Activa
							</label>
							<input type="text" v-model="sucursal_sesion_label" class="form-control" disabled>
						</div>
					</div>
		            <div class="modal-footer">
						<div>
							<label>¿Deseas continuar con la sesión?</label>
						</div>
						<div>
						<a type="button" class="btn btn-light-primary font-weight-bold" @click="cambiar_sucursal()">Cambiar sucural</a>
		                <button type="button" class="btn btn-primary font-weight-bold" @click="continuar_sesion_pv()">Continuar sesión</button>
						</div>
		            </div>
		        </div>
		    </div>

	    </div>
	</div>
	<!--end::modal continuar sesión-->
	<!-- begin modal guardar carrito-->
	<div class="modal fade" id="modal-guardar-carrito" tabindex="-1" role="dialog" aria-labelledby="modal-guardar-carrito" aria-hidden="true" data-backdrop="static" >
	    <div class="modal-dialog modal-dialog-centered" role="document">
	    	<div class="modal-dialog modal-lg" role="document">
		        <div class="modal-content">
		            <div class="modal-header">
		                <h5 class="modal-title" id="exampleModalLabel">¿Deseas guardar el carrito actual?</h5>
		            </div>		
					<div class="modal-body">
						<h5 class="modal-title mb-2" id="exampleModalLabel">Nombrar carrito</h5>
						<input type="text" v-model="nombre_carrito" class="form-control" :class="{ 'border-red': repetido }" placeholder="Nombrar carrito para futura referencia..." style="width: 35rem;" autofocus ref="nombreInput">
						<span v-if="repetido" class="text-muted font-size-xs mb-2">El nombre del carrito ya existe, escriba uno diferente o coloque algún dato extra.<span>
					</div>      						
		            <div class="modal-body-carrito">						
						<div class="form-group">										
							<div class="d-flex flex-row align-items-center rounded mb-2" style="border: 1px solid #e2e2e2; padding: 10px;" v-for="(n, index) in carrito">
										<div class="symbol symbol-50 symbol-1by1 flex-shrink-0 mr-2" style="height: 100%;">
											<img v-if="n.IMAGEN" v-bind:src="ruta_a_imagen(n.IMAGEN)" class="mw-80 w-80px h-80px" style="object-fit: contain; pointer-events: none;">
											<img v-else src="assets/media/clever/no-image.png" class="mw-80 w-80px h-80px">
										</div>
										<div class="d-flex flex-column" style="width: 100%;">
											<div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 pr-3 ml-2" style="width: 100%;">
												<a href="#" class="text-dark-75 font-weight-bold font-size-lg">
													{{limit_text(n.NOMBRE_PRODUCTO, 40)}}
												</a>
												<span class="text-muted font-size-xs mb-2">
													SKU: {{n.SKU}}
												</span>
											</div>
											<div class="cont_selector d-flex align-items-center py-lg-0 py-2">
												<div class="d-flex flex-row justify-content-between" style="width: 100%;">
													<div class="subtotal_venta mt-2 ml-2">
														<span class="text-dark-75 font-weight-bold font-size-lg">${{n.PRECIO_VENTA}}</span>
													</div>
													<div class="selector_unidades" v-if="n.EXISTENCIAS != null && n.EXISTENCIAS > 0">
														<span class="unidades_seleccionadas font-size-lg font-weight-bolder mr-2 mt-4 ml-2"> x {{n.CANTIDAD}}</span>
													</div>
												</div>
											</div>
										</div>
									</div>
							</div>							
					</div>
		            <div class="modal-footer">
						<div>
						<a type="button" class="btn btn-light-primary font-weight-bold" data-toggle="modal" data-target="#modal-guardar-carrito">Cancelar</a>
		                <button type="button" class="btn btn-primary font-weight-bold" @click="guardar_carrito()">Aceptar</button>
						</div>
		            </div>
		        </div>
		    </div>
	    </div>
	</div>
	<!--end::modal guardar carrito-->
	<!-- begin modal carritos disponibles-->
	<div class="modal fade" id="modal-carritos-disponibles" tabindex="-1" role="dialog" aria-labelledby="modal-guardar-carrito" aria-hidden="true" data-backdrop="static" >
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-dialog modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">¿Desea retomar un carrito previamente guardado?</h5>
					</div>		            
					<div class="modal-body-carrito">						
						<div class="form-group">	
							<div class="btn-group-vertical" role="group" aria-label="Vertical button group" style="width: 100%;" v-for="(n, index) in carritos_disponibles">
								<button type="button" class="btn btn-outline-secondary" @click="retomar_carrito(n)" style="text-align: left; display: flex; align-items: center;">
									<div style="flex: .9;">
										<div class="mb-2">
											<a href="#" class="text-dark-75 font-weight-bold font-size-lg mr-2">
												{{limit_text(n.NOMBRE, 40)}}
											</a>
										</div>
										<div>
											<span class="navi-icon">
												<i class="flaticon2-user"></i>
											</span>
											<span class="text-muted font-size-xs mr-2">
												{{n.NOMBRE_USUARIO.NOMBRE}}
											</span>
											<span class="navi-icon">
												<i class="flaticon2-calendar-9"></i>
											</span>
											<span class="text-muted font-size-xs">
												{{n.FECHA_CREACION}} 
											</span>
										</div>
									</div>							
									<div style="flex: .4;">							
										<h3 href="#" class="text-dark-75 font-weight-bold font-size-xl">
											${{n.SUBTOTAL.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2,})}}
										</h3>
										<span class="navi-icon">
											<i class="flaticon2-shopping-cart-1"></i>
										</span>													
										<span class="text-muted font-size-xs">
											{{n.NUMERO_ARTICULOS}} productos
										</span>								
										</div>
									<div>							
										<span class="navi-icon" @click.stop="eliminar_carrito(n)">
											<i class="flaticon2-trash"></i>
										</span>														
									</div>
								</button>
							</div>														
						</div>				
					</div>
					<div class="modal-footer">
						<div>
							<a type="button" class="btn btn-light-primary font-weight-bold" data-toggle="modal" data-target="#modal-carritos-disponibles">Cerrar</a>
						<!-- <button type="button" class="btn btn-primary font-weight-bold" @click="guardar_carrito()">Aceptar</button>
						</div> -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<!--end::modal guardar carrito-->
</div> 

<!-- Modal Imprimir ticket de venta-->
<div class="modal fade" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel5" aria-hidden="true" id="vue-modal-imprimir-ticket">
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
				<button type="button" class="btn btn-light-primary font-weight-bold " v-on:click="show_modal_email()">Email</button>
				<button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
				<button type="button" class="btn btn-primary font-weight-bold" v-on:click="generar_factura()" v-if="solicitud_factura && STATUS_EMISOR">Generar Factura</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal apertura de caja -->
<div class="modal fade" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel5" aria-hidden="true" id="vue-modal-apertura">
	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
		<div class="modal-dialog" role="document">
			<div class="modal-content" style="overflow-y: scroll;">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Abre la caja del punto de venta</h5>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label> Vendedor</label>
								<input type="text" v-model="usuario_vendedor" class="form-control" disabled>
								<span class="form-text text-muted"> Es el usuario que inició sesión en el panel </span>
							</div>

							<div class="form-group">
								<label> Sucursal </label>
								<input type="text" v-model="sucursal" class="form-control" disabled>
								<span class="form-text text-muted"> Es la sucursal a la que tiene permiso </span>
							</div>
						</div>
						<div class="col-6">
							<div class="form-group">
								<label> Monto inicial <span class="text-danger">*</span></label>
								<input type="text" required v-model="monto_inicial" class="form-control">
								<span class="form-text text-muted"> Fondo inicial con el que se cuenta en caja </span>
							</div>
						</div>	
						<div class="col-6">
							<div class="form-group">
								<label> Fecha de apertura </label>
								<input type="text" class="form-control" :value="fecha_apertura" disabled/>
								<span class="form-text text-muted"> Fecha que tendrá la apertura de caja </span>
							</div>
						</div>
						<div class="col-12">
							<div class="form-group">
								<label>Comentarios</label>
								<textarea v-model="comentarios" rows="3" class="form-control"></textarea>
								<span class="form-text text-muted">
									Comentarios adicionales acerca del corte de caja
								</span>
							</div>
						</div>			
					</div>
				</div>		

				<div class="modal-footer">
					<a type="button" class="btn btn-light-primary font-weight-bold" href=".">Cancelar</a>
					<button type="button" class="btn btn-primary font-weight-bold" @click="guardar_apertura()">Guardar</button>
				</div>
			</div>
		</div>
	</div>
</div>	
<!--<end::modal apertura de caja -->

<!-- FACTURACION MODAL -->
<div class="modal fade" id="vue-modal-wizard" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" data-app>
	<div class="modal-dialog  modal-xl modal-dialog-scrollable" role="document">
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
																<h3 class="wizard-title">Cliente</h3>
																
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
															attach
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
															attach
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
															attach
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
															attach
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
															attach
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
															attach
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
															attach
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
															attach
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
<!-- END FACTURACION MODAL -->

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