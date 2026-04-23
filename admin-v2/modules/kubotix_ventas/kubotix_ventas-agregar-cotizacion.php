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
<div class="content d-flex flex-column flex-column-fluid" id="vue-pos">
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<div class="row">
				<!--begin::Card-->
				<div class="col-md-9">
					<div class="card card-custom" style="padding: 0px; position: relative; top: -70px; min-height: 640px;">
						<div class="card-header d-flex flex-wrap py-4">
							<div class="col-9 d-flex">
								<div class="card-title">
									<h3>Agregar Cotización</h3>
									<div class="input-group input-group-sm align-items-center">
										<input type="text" v-model="busqueda" @keyup.enter="buscar_productos" class="form-control" placeholder="Buscar por nombre o SKU..." style="width: 30rem;">
										<div class="input-group-append">
											<button class="btn btn-primary" type="button" @click="buscar_productos">Buscar</button>
										</div>

										<select v-model="filtroCategoria" id="filtroCategoria" @change="buscar_productos" class="mx-2 form-control form-control-sm h-25" data-toggle="tooltip" data-placement="top" data-original-title="Seleccione una categoria para filtrar los resultados" style="width: 170px;">
											<option value="" selected>Todas las categorias</option>
											<option v-for="c in categorias" :value="c.ID">{{ c.NOMBRE_CORTO_CATEGORIA }}</option>
										</select>

										<div data-toggle="tooltip" title="" data-placement="right" data-original-title="Limpiar filtros" class="dropdown dropdown-inline mr-3"><a @click="limpiar_filtros()" class="btn btn-sm btn-light-primary py-2 px-4"><span class="svg-icon svg-icon-primary svg-icon-md m-0">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
														<rect x="0" y="0" width="24" height="24" fill="none" stroke="none" />
														<path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.013 3H2l8 9.46V19l4 2v-8.54l.9-1.055M22 3l-5 5m0-5l5 5" />
													</svg>
												</span></a>
											
										</div>
										<div data-toggle="tooltip" title="" data-placement="right" data-original-title="Cambiar almacen" class="dropdown dropdown-inline"><a @click="seleccion_almacen()" class="btn btn-sm btn-light-primary py-2 px-4"><span class="svg-icon svg-icon-primary svg-icon-md m-0">
																	<svg xmlns="http://www.w3.org/2000/svg"  width="24px" height="24px" viewBox="0 0 24 24" >
																		<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																			<rect x="0" y="0" width="24" height="24"/>
																			<path d="M6,9 L6,15 C6,16.6568542 7.34314575,18 9,18 L15,18 L15,18.8181818 C15,20.2324881 14.2324881,21 12.8181818,21 L5.18181818,21 C3.76751186,21 3,20.2324881 3,18.8181818 L3,11.1818182 C3,9.76751186 3.76751186,9 5.18181818,9 L6,9 Z M17,16 L17,10 C17,8.34314575 15.6568542,7 14,7 L8,7 L8,6.18181818 C8,4.76751186 8.76751186,4 10.1818182,4 L17.8181818,4 C19.2324881,4 20,4.76751186 20,6.18181818 L20,13.8181818 C20,15.2324881 19.2324881,16 17.8181818,16 L17,16 Z" fill="#000000" fill-rule="nonzero"/>
																			<path d="M9.27272727,9 L13.7272727,9 C14.5522847,9 15,9.44771525 15,10.2727273 L15,14.7272727 C15,15.5522847 14.5522847,16 13.7272727,16 L9.27272727,16 C8.44771525,16 8,15.5522847 8,14.7272727 L8,10.2727273 C8,9.44771525 8.44771525,9 9.27272727,9 Z" fill="#000000" opacity="0.3"/>
																		</g>
																	</svg><!--end::Svg Icon--></span></a>
											
										</div>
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
													<div class="overlay-layer" v-if="p.PRECIO_VENTA > 0 || p.PRECIO_REFERENCIA > 0">
														<a @click="agregar_a_carrito(p.ID_PRODUCTO, p.ID_ALMACEN)" class="btn font-weight-bolder btn-sm btn-light-primary">Agregar</a>
													</div>
												</div>
												<!--end::Image-->
												<!--begin::Details-->
												<div class="text-center mt-0 mb-md-0 mb-lg-0 mb-md-0 mb-lg-0 mb-lg-0 mb-0 d-flex flex-column" style="border-top: 1px solid #f3f1f1;">
													<span class="font-size-xs">{{limit_text(p.NOMBRE_PRODUCTO, 50)}}</span>
													
														<span v-if="p.PRECIO_VENTA > 0" class="font-size-xs font-weight-bolder">${{p.PRECIO_VENTA}}</span>
														<span v-else-if="p.PRECIO_REFERENCIA > 0" class="font-size-xs font-weight-bolder">${{p.PRECIO_REFERENCIA}}</span>													
																											
														<span v-else class="font-size-xs font-weight-bolder">
															<span class="label label-danger label-sm label-outline-danger label-inline">Sin Precio</span>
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
					<div class="card card-custom scrollable-card-perfil-view" data-scroll="true" style="padding: 0px; position: relative; top: -70px;">					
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
													<span v-if="n.PRECIO_VENTA > 0" class="text-dark-75 font-weight-bold font-size-lg">${{n.PRECIO_VENTA}}</span>
													<span v-else class="text-dark-75 font-weight-bold font-size-lg">${{n.PRECIO_REFERENCIA}}</span>
												</div>
												<!--end::Subtotal-->
												<!--begin::Quantity-Control-btns-->
												<div class="selector_unidades">
													<a @click="quitar_de_carrito(n.ID_PRODUCTO, n.ID_ALMACEN, index)" class="btn btn-primary btn-selector" style="color:white; user-select: none;">-</a>
													<span class="unidades_seleccionadas font-size-lg font-weight-bolder mr-2 mt-4 ml-2"> x {{n.CANTIDAD}}</span>
													<a @click="agregar_a_carrito(n.ID_PRODUCTO, n.ID_ALMACEN, index)" class="btn btn-primary btn-selector" style="color:white; user-select: none;">+</a>
												</div>
												<!--end::Quantity-Control-btns-->
											</div>
											<!--end::Product-Info-->
										</div>
										<!--end::Down-Info-->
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
										<span class="text-dark-75 font-size-lg font-weight-bolder">${{subtotal.toLocaleString('en-US', {minimumFractionDigits: 2,maximumFractionDigits: 2,})}}</span>
									</div>
									<!--end::Label-->
								</div>								
								<textarea v-model="comentariosCotizacion" rows="1" class="form-control mt-3" placeholder="Agrega comentarios sobre la cotización	" ></textarea>
								<button type="button" class="btn btn-primary btn-lg btn-block mt-3" :disabled="this.carrito.length === 0" data-toggle="modal" data-target="#modal-cobro">Generar Cotización</button>
								<!--end::Section-->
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
	<div class="modal fade" id="modal-cobro" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Registro de cliente</h5>
					<button type="button" class="close" data-dismiss="modal" @click="limpiarmodals" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-header">
					<p>¿Está registrado con nosotros?</p>
					<button type="button" class="btn btn-sm btn-light font-weight-bold text-center" data-dismiss="modal" @click="generar_cotizacion()">Omitir Cliente</button>
					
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
							<div class="input-group mb-3 mt-4" style="width: 100%;">
								<select @click="" class="form-control form-control-sm " style="width: 100%;" id="select-cliente" data-var-name="id_usuario" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente" v-select2>
									<option :value="null">Todos los clientes</option>
									<option v-for="cliente in clientes" :value="cliente.ID">{{ cliente.NOMBRE }}</option>
								</select>
							</div>
						</div>
						<div class="tab-pane fade mt-4" id="registrar-tab">
							<form>
								<div class="form-group">
									<label for="nombre">Nombre completo</label>
									<input type="text" class="form-control" id="nombre" name="nombre" required v-model="usuario.nombre">
									<small class="form-text text-muted">Nombre completo del cliente.</small>
								</div>
								<div class="form-group">
									<label for="telefono1">Teléfono</label>
									<input type="text" class="form-control" id="telefono1" maxlength="20" @keydown="comprobar_telefono" name="telefono1" placeholder="ej. 5523242333" required v-model="usuario.telefono1">
									<small class="form-text text-muted">Teléfono del cliente.</small>
								</div>
								<div class="form-group">
									<label for="email">Email</label>
									<input type="email" class="form-control" id="email" @keydown="comprobar_correo" name="email" required v-model="usuario.email" placeholder="ej. jorge@gmail.com">
									<small class="form-text text-muted">Email del cliente.</small>
								</div>								
							</form>
						</div>
					</div>
				</div>
				<div class="modal-footer">					
					<button type="button" class="btn btn-primary font-weight-bold" @click="registro_cliente()">Continuar</button>
				</div>
			</div>
		</div>
	</div>

	<!-- begin modal inicio sesión-->
	<div class="modal fade" id="modal-inicio-sesion" tabindex="-1" role="dialog" aria-labelledby="modal-inicio-sesion" aria-hidden="true" data-backdrop="static">
		<div class="modal-dialog modal-dialog-centered" role="document">

			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Seleccione un almacen</h5>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label> Almacen <span class="text-danger">*</span>
							</label>
							<select v-model="sucursal_sesion" class="form-control">
								<option value="" disabled selected>--selecciona una opción--</option>
								<option v-for="s in almacenes" :value="s.ID" :key="s.ID">
									{{ s.NOMBRE_ALMACEN }}
								</option>
							</select>
							<span class="form-text text-muted"> Selecciona un almacén para obtener los productos disponibles. </span>
						</div>
					</div>

					<div class="modal-footer">
						<a type="button" class="btn btn-light-primary font-weight-bold" @click="cerrar_modal_almacen()">Cancelar</a>
						<button type="button" class="btn btn-primary font-weight-bold" @click="get_producto_categorias()">Aceptar</button>
					</div>
				</div>
			</div>

		</div>
	</div>
	<!--end::modal inicio sesión-->

</div> 

<div class="modal fade" id="vue-modal-imprimir-orden-venta" style="overflow-y: auto;" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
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
                                <div id="orden" v-html="orden" ></div>
                            </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
                </div>
            </div>
        </div>
</div>

<?=
	// Búsqueda
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "' . $_REQUEST['b'] . '"</script>' : '
	<script>var global_busqueda = null; </script>'
	?>

<?=
	// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = ' . $_REQUEST['p'] . '</script>' : '
	<script>var global_pagina = 1; </script>'
	?>