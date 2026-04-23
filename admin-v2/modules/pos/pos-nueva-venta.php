<?php
$HeaderTicket = '';
$FooterTicket = '';
$Rfc = '';
$RfcEmail = '';
$TitleTicket = $_SESSION['usuario']->TITULO_INSTANCIA;

foreach ($CONFIGS as $config) {
	if ($config->KEY == "HeaderTicket")
		$HeaderTicket = $config->VALUE;
	if ($config->KEY == "FooterTicket")
		$FooterTicket = $config->VALUE;
	if ($config->KEY == "RFC")
        $Rfc = $config->VALUE;
    if ($config->KEY == "RFCEmail")
        $RfcEmail = $config->VALUE;
}
$id_usuario = $_SESSION["usuario"]->ID_USUARIO;

echo "
	<script>
		let HeaderTicket = `$HeaderTicket`;
		let FooterTicket = `$FooterTicket`;
		let TitleTicket = `$TitleTicket`;
		let id_usuario = `$id_usuario`;
		let rfcemail = `$RfcEmail`;
		let rfc = `$Rfc`;
	</script>
	";

$reponse = file_get_contents(GLOBAL_APISERVER . '/private/inventario/ubicaciones_user/', false, $context);
$ubicaciones = json_decode($reponse)->data;

echo '<script>var id_instancia =' . $_SESSION["usuario"]->ID_INSTANCIA . '</script>';
?>

<style>
	input[type=number]::-webkit-inner-spin-button,
	input[type=number]::-webkit-outer-spin-button {
		-webkit-appearance: none;
		margin: 0;
	}

	input[type=number] {
		-moz-appearance: textfield;
	}

	.dividido {

		border: 1px solid #1BC5BD;

	}

	.dividido-btn {
		margin-left: 5px;
		margin-right: 5px;

	}

	.label-dividido {

		font-family: Poppins, Helvetica, "sans-serif";
		font-size: 14px;
		margin-left: 15px;
	}

	.swal2-select {
		display: block;
		width: 100%;
		padding: .375rem .75rem;
		font-size: 1rem;
		line-height: 1.5;
		color: #495057;
		background-color: #fff;
		background-clip: padding-box;
		border: 1px solid #ced4da;
		border-radius: .25rem;
		transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
		margin: 0;
	}

	.swal2-select:focus {
		border: 1px solid #ced4da;
		outline: 0;
	}
</style>
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Details-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<!--begin::Title-->
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				Registro de nueva venta
			</h5>
			<!--begin::Separator-->
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<!--end::Separator-->
			<!--end::Title-->
		</div>
		<!--end::Details-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<div class="dropdown">
				<button class="btn btn-light-primary dropdown-toggle" type="button" <?php if ($_SESSION["ubicacion"]->ID) {
																						echo "ubicacion=" . $_SESSION["ubicacion"]->ID;
																					} ?> id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<?php if ($_SESSION["ubicacion"]->NOMBRE) {
						echo $_SESSION["ubicacion"]->NOMBRE;
					} else {
						echo 'Selecciona sucursal';
					} ?>
				</button>
				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
					<?php
					foreach ($ubicaciones as $key => $value) {
						$params = http_build_query(array_merge($_GET, array('new_sucursal' => $value->ID)));
						echo '<a class="dropdown-item" href="./?' . $params . '">' . $value->NOMBRE . '</a>';
					}
					?>
				</div>
			</div>
			&nbsp;
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<br>
<br>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: -25px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Page Layout-->
			<div class="d-flex flex-row">
				<!--begin::Aside-->
				<div class="flex-column offcanvas-mobile w-300px w-xl-325px align-self-start" id="kt_profile_aside">
					<!--begin::Forms Widget 13-->
					<div class="card card-custom gutter-b">
						<div class="card-header border-0 pt-5 d-flex">
							<h6 class="card-title align-items-start flex-column mb-3">
								<span class="card-label font-size-h6 font-weight-bolder text-dark">Canasta de venta</span>
								<span class="text-muted mt-1 font-weight-bolder font-size-sm">
									<?php echo strtoupper($_SESSION["usuario"]->TITULO_INSTANCIA); ?>
								</span>
								<span class="text-muted mt-1 font-weight-bolder font-size-sm">
									{{canasta_seleccionada}}
									<div v-if="canasta_seleccionada" style="display: contents;">
										<a class="btn btn-clean btn-sm btn-icon" v-on:click="cambiar_nombre" style="margin: -5px 0px;">
											<i class="fas fa-edit" style="font-size: 1rem;"></i>
										</a>
									</div>
								</span>

							</h6>
							<div class="card-toolbar">

								<div class="dropdown dropdown-inline" data-toggle="tooltip" title="" data-placement="top" data-original-title="Costo Extra">
									<a class="btn btn-clean btn-sm btn-icon" data-toggle="modal" data-target="#modal-nuevo-producto" aria-haspopup="true" aria-expanded="false">
										<i class="text-primary flaticon2-add"></i>
									</a>
								</div>
								<div class="dropdown dropdown-inline" data-toggle="tooltip" title="" data-placement="top" data-original-title="Canastas guardadas">
									<a href="#" class="btn btn-clean btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="text-primary flaticon-shopping-basket"></i>
									</a>
									<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
										<!--begin::Navigation-->
										<ul class="navi navi-hover py-5">
											<li class="navi-item" v-for="(canasta, index) of canastas">
												<a href="#" class="navi-link" v-on:click="mostrar_canasta(index)">
													<span class="navi-icon">
														<i class="flaticon2-supermarket"></i>
													</span>
													<span class="navi-text">{{canasta.nombre}}</span>
													<span class="navi-text label font-weight-bold label-light-info label-inline" style="font-size: 0.7rem;    flex-grow: 0;">{{canasta.NOMBRE_USUARIO}}</span>
												</a>
											</li>
										</ul>
										<!--end::Navigation-->
									</div>
								</div>
							</div>

							<div class="flex-row col-12 card-toolbar d-inline-flex p-2 bd-highlight">
								<div v-if="!canasta_seleccionada" class="dropdown dropdown-inline" data-toggle="tooltip" title="" data-placement="top" data-original-title="Crear canasta">
									<a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="nueva_canasta">
										<i class="ki ki-plus icon-xs"></i>
									</a>
								</div>
								<div v-if="canasta_seleccionada" class="dropdown dropdown-inline" data-toggle="tooltip" title="Eliminar canasta" data-placement="top" data-original-title="Eliminar canasta">
									<a class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="eliminar_canasta">
										<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
									</a>
								</div>
							</div>
						</div>
						<!--begin::Body-->
						<div class="card-body pt-4 scroll-pull">
							<div class="d-flex align-items-center mb-8" v-for="c in carrito">
								<!--begin::Symbol-->
								<div class="symbol mr-5 pt-1">
									<div class="symbol-label min-w-48px min-h-90px" :style="[c.IMAGEN ? { backgroundImage: 'url(' + image + '/' + c.IMAGEN + ')' } : { backgroundImage: 'url(assets/media/clever/no-image.png)'}]"></div>
								</div>
								<!--end::Symbol-->
								<!--begin::Info-->
								<div class="d-flex flex-column">
									<!--begin::Title-->
									<a class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">
										{{c.NOMBRE}}
									</a>
									<span class="text-muted">{{c.CATEGORIA}} ( {{c.SKU}} )</span>
									<!--end::Title-->
									<!--begin::Action-->
									<div class="d-flex align-items-center mt-2">
										<span v-if="c.PRECIO_DESCUENTO" class="font-weight-bold mr-1 text-muted font-size-lg" style="text-decoration:line-through;">
											{{c.PRECIO}}</span>
										<span v-else class="font-weight-bold mr-1 text-dark-75 font-size-lg">
											{{c.PRECIO}}</span>
										<span class="text-muted mr-1">x</span>
										<span class="font-weight-bold mr-2 text-dark-75 font-size-lg">{{c.CANTIDAD_EN_CARRITO}}</span>
										<button v-on:click="decrementar_cantidad(c.ID_PRODUCTO)" class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; margin-left: 5px;">
											<i class="ki ki-minus icon-xs"></i>
										</button>
										<button v-on:click="aumentar_cantidad(c.ID_PRODUCTO)" class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; ">
											<i class="ki ki-plus icon-xs"></i>
										</button>
										<div v-if='c.PRECIO_DESCUENTO == "" '>
											<button v-on:click="show_aplicar_descuento(c.ID_PRODUCTO)" class="btn btn-xs btn-light-success btn-icon">
												<i class="fas fa-percent icon-xs"></i>
											</button>
										</div>
										<button v-on:click="eliminar_producto(c.ID_PRODUCTO)" class="btn btn-xs btn-light-danger btn-icon" style="margin-left: 10px;">
											<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
										</button>
									</div>
									<span v-if="c.PRECIO_DESCUENTO !== '0'" class="font-weight-bold mr-1 text-dark-75 font-size-lg">
										{{c.PRECIO_DESCUENTO}}
										<span class="font-weight-bold mr-2  font-size-lg text-warning" style="margin-left: 21px;">{{c.DESCUENTO}}</span>
									</span>

									<!--end::Action-->
								</div>
								<!--end::Info-->
							</div>
						</div>
						<!--end::Body-->
						<div class="offcanvas-foote" kt-hidden-height="112" style="padding: 0px 25px 20px;">
							<!-- <div class="d-flex align-items-center justify-content-between mb-4">
								<span class="font-weight-bold text-muted font-size-sm mr-2">Total</span>
								<span class="font-weight-bolder text-dark-50 text-right">$1840.00</span>
							</div> -->
							<div class="d-flex align-items-center justify-content-between mb-7">
								<span class="font-weight-bold text-muted font-size-sm mr-2"></span>
								<span class="font-weight-bolder text-primary text-right" style="font-size: 16px;">Total: ${{total_carrito}}</span>
							</div>
							<div class="text-right">

								<button v-on:click="tipo_de_pago" type="button" class="btn btn-block btn-primary text-weight-bold">Confirmar venta</button>
								<button v-if="canasta_seleccionada" v-on:click="borrar_todo" class="btn btn-block btn-success mt-2 d">{{boton_borrar_todo}}</button>
								<button v-else v-on:click="borrar_todo" class="btn btn-block btn-light-danger font-weight-bold">{{boton_borrar_todo}}</button>
							</div>
						</div>
					</div>
					<!--end::Forms Widget 13-->
				</div>
				<!--end::Aside-->
				<!--begin::Layout-->
				<div class="flex-row-fluid mt-12 mt-lg-0 ml-lg-8">
					<!--begin::Card-->
					<div class="card card-custom card-stretch gutter-b">
						<div class="card card-custom">
							<div class="card-header">
								<div class="card-title">
									<!--<h3 class="card-label font-size-h3 font-weight-bolder text-dark">Productos</h3>-->
									<ul class="nav nav-light-primary nav-bold nav-pills">
										<li class="nav-item">
											<a v-if="accesos_directos != undefined" class="nav-link" data-toggle="tab" href="#productos_accesos_directos">
												<span class="nav-icon"><i class="flaticon-reply"></i></span>
												<span class="nav-text">Accesos Directos</span>
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link active" data-toggle="tab" href="#productos_buscador">
												<span class="nav-icon"><i class="flaticon2-search-1"></i></span>
												<span class="nav-text">Busqueda de Productos</span>
											</a>
										</li>
									</ul>
								</div>
								<div class="card-toolbar">
								</div>
							</div>
							<div class="card-body">
								<div class="tab-content">
									<!--begin:: Tab Accesos Directos-->
									<div class="tab-pane fade" id="productos_accesos_directos" role="tabpanel" aria-labelledby="productos_accesos_directos">
										<div class="mb-11">
											<div class="row" v-if="productos_ad.length === 0">
												<!--begin:: Direct Access-->
												<div class="col-md-3 col-xxl-3 col-lg-3" v-for="acceso_directo in accesos_directos">
													<!--begin::Card-->
													<div class="overlay">
														<div v-on:click="busca_productos_acceso_directo(acceso_directo.ID, acceso_directo.NOMBRE)" style="cursor:pointer;">
															<div class="card card-custom card-shadowless">
																<div class="card-body p-0">
																	<!--begin::Image-->

																	<div class="overlay-wrapper rounded bg-light text-center">
																		<img :src=" !acceso_directo.IMAGEN ? no_image : image + '/' + acceso_directo.IMAGEN " alt="" class="mw-100" style="width: 130px; height: 130px;">
																	</div>
																	<div class="overlay-layer">
																		<!-- <button v-on:click="busca_productos_acceso_directo(acceso_directo.ID, acceso_directo.NOMBRE)" class="btn font-weight-bolder btn-sm btn-light-primary">
																			Buscar
																		</button> -->
																	</div>

																	<!--end::Image-->
																	<!--begin::Details-->
																	<div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">
																		<span class="font-size-lg">{{acceso_directo.NOMBRE}}</span>
																	</div>
																	<!--end::Details-->
																</div>
															</div>
														</div>
													</div>
													<!--end::Card-->
												</div>
												<!--end:: Direct Access-->
											</div>
											<div class="row" v-else>
												<div class="col-12 d-flex justify-content-start align-items-center" style="margin-bottom: 30px;">
													<a v-on:click="mostrar_accesos_directos" href="#" class="btn btn-light btn-sm mr-2">
														<i class="flaticon2-back icon-nm"></i>
													</a>
													<div>
														<span class="text-muted font-weight-bolder font-size-lg">{{acceso_directo_seleccionado}}
														</span>
													</div>
												</div>
												<div class="col-md-3 col-xxl-3 col-lg-3" v-for="producto_ad in productos_ad">
													<!--begin::Card-->
													<div class="overlay">
														<div v-on:click="validar_compra(producto_ad.ID)" style="cursor:pointer;">
															<div class="card card-custom card-shadowless">
																<div class="card-body p-0">
																	<!--begin::Image-->

																	<div class="overlay-wrapper rounded bg-light text-center">
																		<img class="punto-de-venta-img" :src=" !producto_ad.IMAGEN ? no_image : image + '/' + producto_ad.IMAGEN " alt="" class="mw-100">
																	</div>
																	<div class="overlay-layer">
																		<!-- <button v-if="id_instancia == 45" v-on:click="agregar_a_carrito_huaraches(producto_ad.ID)" class="btn font-weight-bolder btn-sm btn-light-primary">
																			Añadir a canasta1
																		</button>
																		<button v-else v-on:click="agregar_a_carrito(producto_ad.ID)" class="btn font-weight-bolder btn-sm btn-light-primary">
																			Añadir a canasta2
																		</button> -->

																	</div>
																	<!--end::Image-->
																	<!--begin::Details-->
																	<div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">
																		<span class="font-size-lg">{{producto_ad.NOMBRE}}</span>
																		<a class="font-size-h5 font-weight-bolder text-dark-75 text-hover-primary mb-1">${{producto_ad.PRECIO}}</a>
																	</div>
																	<!--end::Details-->
																</div>
															</div>
														</div>
													</div>
													<!--end::Card-->
												</div>
											</div>
										</div>
									</div>
									<!--end:: Tab Accesos Directos-->
									<!--begin:: Tab Buscar Productos-->
									<div class="tab-pane fade show active" id="productos_buscador" role="tabpanel" aria-labelledby="productos_buscador">
										<!--begin::Products Search-->
										<div v-cloak>
											<div class="row align-items-center" style="margin-bottom: 30px;">
												<div class="col-lg-9 col-xl-10">
													<div class="row align-items-center">
														<div class="col-md-8 my-2 my-md-0">
															<div class="input-icon">
																<input v-model="busqueda" @keyup.Enter="busca_productos" type="text" class="form-control form-control-solid" placeholder="Código de barras, nombre del producto, etc..." id="kt_datatable_search_query">
																<span>
																	<i class="flaticon2-search-1 text-muted"></i>
																</span>
															</div>
														</div>
														<div class="col-md-4 my-2 my-md-0">
															<select v-model="op_categoria" class="form-control form-control-solid" id="" tabindex="null">
																<option :value="{selected: ''}">Categorías</option>
																<option v-for="categoria in categorias" :value="{selected: categoria.CATEGORIA}">
																	{{categoria.CATEGORIA}}
																</option>
															</select>
														</div>
													</div>
												</div>
												<div class="col-lg-2 col-xl-2 mt-5 mt-lg-0">
													<button v-on:click="busca_productos" class="btn btn-light-primary px-6 font-weight-bold">Buscar</button>
												</div>
											</div>
											<!--begin::Section-->
											<div class="mb-11">
												<!-- begin:: Loading -->
												<div class="row justify-content-center mt-5" v-show="loading">
													<div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
														<span class="sr-only">Loading...</span>
													</div>
												</div>
												<!-- begin:: Alert -->
												<div class="bg-light-secondary rounded p-5 text-secondary text-center" v-if="!loading && !productos.length">
													<p><i class="fas fa-exclamation-triangle fa-3x text-secondary"></i></p>
													<p>No se han encontrado productos</p>
												</div>
												<!--begin::Products-->
												<div class="row">
													<!--begin::Product-->
													<div class="col-md-3 col-xxl-3 col-lg-3" v-for="(producto, index) of mostar_productos_paginacion" :key="index">
														<!--begin::Card-->
														<div class="overlay">
															<div v-on:click="validar_compra(producto.ID_PRODUCTO)" style="cursor:pointer;">
																<div class="card card-custom card-shadowless">
																	<div class="card-body p-0">
																		<!--begin::Image-->

																		<div class="overlay-wrapper rounded bg-light text-center">
																			<img class="punto-de-venta-img" :src=" !producto.IMAGEN ? no_image : image + '/' + producto.IMAGEN">
																		</div>
																		<div class="overlay-layer">
																			<!-- <button v-if="id_instancia == 45" v-on:click="agregar_a_carrito_huaraches(producto.ID_PRODUCTO)" class="btn font-weight-bolder btn-sm btn-light-primary">
																					Añadir a canasta3
																				</button>
																				<button v-else v-on:click="agregar_a_carrito(producto.ID_PRODUCTO)" class="btn font-weight-bolder btn-sm btn-light-primary">
																					Añadir a canasta4
																				</button> -->
																		</div>

																		<!--end::Image-->
																		<!--begin::Details-->
																		<div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">
																			<span class="font-size-lg">{{producto.NOMBRE}}</span>
																			<a class="font-size-h5 font-weight-bolder text-dark-75 text-hover-primary mb-1">${{producto.PRECIO}}</a>
																			<a v-if="producto.CANTIDAD <= 0" class="label label-lg label-light-danger label-inline">Agotado</a>
																		</div>
																		<!--end::Details-->
																	</div>
																</div>
															</div>
														</div>
														<!--end::Card-->
													</div>
													<!--end::Product-->
													<!--begin::pagination-->
													<div class="col-12 d-flex justify-content-end">
														<pagination class="d-flex justify-content-end" :records="productos.length" v-model="pagina_actual" :per-page="por_pagina" :options="{
															theme: 'bootstrap4',
															texts: { 
															count: 'Mostrando del {from} al {to} de un total de {count} productos|{count} productos|Un producto'}}">
														</pagination>
													</div>
													<!--end::pagination-->
												</div>
												<!--end::Products Search-->
											</div>
										</div>
										<!--end:: Tab Buscar Productos-->
									</div>
								</div>
							</div>
						</div>
					</div>
					<!--end::Card-->
				</div>
				<!--end::Layout-->
			</div>
			<!--end::Page Layout-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->


	<!-- Modal-->
	<div class="modal fade" id="modal-tipo-pago" tabindex="-1" role="dialog" aria-labelledby="modal-tipo-pago-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-tipo-pago-label">Confirmar venta 1/2</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<h4>Total: ${{total_carrito}}</h4>
					<br>
					<button v-on:click="pago_en_efectivo" type="button" class="btn btn-primary btn-lg btn-block">
						Pago en efectivo
					</button>
					<button v-on:click="pago_con_tarjeta" type="button" class="btn btn-primary btn-lg btn-block">
						Pago con tarjeta (débito/crédito)
					</button>
					<button v-on:click="pago_por_transferencia" type="button" class="btn btn-primary btn-lg btn-block">
						Pago por transferencia bancaria
					</button>
					<!--Ana-->
					<button v-on:click="pago_con_clip" type="button" class="btn btn-primary btn-lg btn-block">
						Pago con clip
					</button>

					<!-- Cambio de mensaje especial para la instancia de Huaraches -->
					<?php if ($_SESSION['usuario']->ID_INSTANCIA == 45) { ?>
						<button v-on:click="pago_por_servicio_entrega_externo" type="button" class="btn btn-primary btn-lg btn-block">
							Mercado libre (mercado libre)
						</button>
					<?php } else { ?>
						<button v-on:click="pago_por_servicio_entrega_externo" type="button" class="btn btn-primary btn-lg btn-block">
							Pago por pedido a domicilio (uber, didi...)
						</button>
					<?php } ?>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-primary font-weight-bold" style="position: relative; left:-230px" v-on:click="pago_dividido">
						Pago dividido
					</button>
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
						Cancelar
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-pago-dividido" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-dividido-label" aria-hidden="true" style="overflow-y: auto;">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-pago-dividido-label">Confirmar venta 2/2: pago dividido</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<label class="label-dividido">Entre cuántas Personas</label>
					<button v-on:click="quitar_dividido" class="btn btn-nm btn-link-success btn-outline-success   btn-icon dividido-btn" style="margin-left: 40px; border: 1px solid #1BC5BD !important;"><i class="ki ki-minus icon-nm"></i>
					</button>
					<input class="form-control dividido" type="number" v-model="dividido" style="border-radius:3px; width: 50px;color:#1BC5BD; display:initial;text-align:center;" @keyup="convetir_numero()">
					<button v-on:click="agregar_dividido" class="btn btn-nm btn-link-success btn-outline-success  btn-icon dividido-btn" style="border: 1px solid #1BC5BD !important;">
						<i class="ki ki-plus icon-nm"></i>
					</button>
					<br><br>
					<div v-for="n in dividido">
						<div class="form-group row" style="margin-bottom: -10px;">
							<div class="col-lg-6 " style="margin-left: 40px;">
								<select v-model="select[n-1]" class=" form-control ">
									<option value="Efectivo">Efectivo</option>
									<option value="Tarjeta (débito/crédito)">Tarjeta (débito/crédito)</option>
									<option value="Transferencia">Transferencia</option>
									<option value="Clip">Pago con Clip</option><!--Ana-->
								</select>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">$</span>
										</div>
										<input v-model="pago[n-1]" type="number" value="0" class="form-control" placeholder="0.00" style="width: 20px;" @keyup="cambio_efectivo(n-1),obtener_pago()" />
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row" v-if="select[n-1]==='Efectivo'">
							<div class="col-lg-10">
								<div class="form-group">
									<div class="input-group">
										<label style="margin-right: 30px; margin-left:30px; padding-top: 6px;">Paga con:</label>
										<div class="input-group-prepend">
											<span class="input-group-text">$</span>
										</div>
										<input v-model="efectivo[n-1]" type="text" class="form-control" placeholder="0.00" style="width: 20px;" @keyup="cambio_efectivo(n-1)" />
									</div>
								</div>
							</div>
							<div class="col-lg-10">
								<div class="form-group">
									<div class="input-group">
										<label style="margin-right: 36px; margin-left:30px;  padding-top: 6px;">Cambio:</label>
										<div class="input-group-prepend">
											<span class="input-group-text">$</span>
										</div>
										<input type="text" class="form-control" placeholder="0.00" style="width: 20px;" disabled v-bind:value="cambio_d[n-1]" v-on:input="cambio_d= $event.target.value" />
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row" v-if="select[n-1]==='Tarjeta (débito/crédito)'">
							<div class="col-lg-10">
								<div class="form-group">
									<div class="input-group">
										<label style="margin-right: 30px; margin-left:30px; padding-top: 6px;">Tarjeta de:</label>
										<select v-model="pago_tarjeta[n-1]" class=" form-control ">
											<option>Credito Visa / Mastercard</option>
											<option>Débito Visa / Mastercard</option>
											<option>Amex</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-lg-10">
								<div class="form-group">
									<div class="input-group">
										<label style="margin-right: 36px; margin-left:30px;  padding-top: 6px;">Folio baucher:</label>
										<input style="margin-left: -26px;" v-model="baucher[n-1]" type="text" class="form-control" style="width: 20px;" />
									</div>
								</div>
							</div>
						</div>
						<!--Ana-->
						<div class="form-group row" v-if="select[n-1]==='Clip'">
							<div class="col-lg-10">
								<div class="form-group">
									<div class="input-group">
										<label style="margin-right: 36px; margin-left:30px;  padding-top: 6px;">Folio baucher:</label>
										<input style="margin-left: -26px;" v-model="baucher[n-1]" type="text" class="form-control" style="width: 20px;" />
									</div>
								</div>
							</div>
						</div>
						<div v-if="select[n-1]==='Transferencia'">
							<div class="form-group row" style=" margin-left:20px;">
								<label class="col-3 col-form-label">Banco: </label>
								<div class="col-7">
									<div class="input-group">
										<input v-model="banco_d[n-1]" class="form-control" type="text">
									</div>
								</div>

							</div>
							<div class="form-group row" style=" margin-left:20px;">
								<label class="col-3 col-form-label">Cuenta: </label>
								<div class="col-7">
									<div class="input-group">
										<input v-model="cuenta_d[n-1]" class="form-control" type="text">
									</div>
								</div>
							</div>
							<div class="form-group row" style=" margin-left:20px;">
								<label class="col-3 col-form-label">Referencia: </label>
								<div class="col-7">
									<div class="input-group">
										<input v-model="referencia_d[n-1]" class="form-control" type="text">
									</div>
								</div>
							</div>
							<div class="form-group row" style=" margin-left:20px;">
								<label class="col-3 col-form-label">Fecha:</label>
								<div class="col-7">
									<div class="input-group date">
										<input class="form-control" type="date" v-model="fecha_d[n-1]">
										<div class="input-group-append">
											<span class="input-group-text">
												<i class="la la-calendar-check-o"></i>
											</span>
										</div>
									</div>
								</div>
							</div>
							<div class="form-group row" style=" margin-left:20px;">
								<label class="col-3 col-form-label">Hora:</label>
								<div class="col-7">
									<div class="input-group timepicker">
										<input class="form-control" name="hora" v-model="hora_d[n-1]" placeholder="Elige la hora" type="time" step="2" />
										<div class="input-group-append">
											<span class="input-group-text">
												<i class="la la-clock-o"></i>
											</span>
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>

					<h4 style="text-align: end; margin-right:10px;">Total: ${{total_carrito}}</h4>
					<h4 style="text-align: end; margin-right:10px;">Cobrado: ${{suma_pago}}</h4>
				</div>
				<div class="modal-footer">
					<button v-on:click="tipo_de_pago" type="button" class="btn btn-light-primary font-weight-bold">
						Regresar
					</button>
					<button v-on:click="guardar_pago()" type="button" class="btn btn-primary" id="kt_blockui_modal_custom_text_1_btn">
						Guardar venta
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-pago-efectivo" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-efectivo-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-pago-efectivo-label">Confirmar venta 2/2: pago en efectivo</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<h4>Total: ${{total_carrito}}</h4>
					<br>
					<div class="form-group row">
						<label class="col-3 col-form-label">Paga con: </label>
						<div class="col-9">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">$</span>
								</div>
								<input v-model="paga_con" @keyup="paga_con = this.event.target.value;" class="form-control txt-moneda" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Cambio: </label>
						<div class="col-9">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">$</span>
								</div>
								<input v-bind:value="cambio" class="form-control txt-moneda" type="text" disabled>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button v-on:click="tipo_de_pago" type="button" class="btn btn-light-primary font-weight-bold">
						Regresar
					</button>
					<button v-on:click="guardar_venta('efectivo')" type="button" class="btn btn-primary" id="kt_blockui_modal_custom_text_2_btn">
						Guardar venta
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-pago-tarjeta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-tarjeta-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-pago-tarjeta-label">Confirmar venta 2/2: pago con tarjeta</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<h4>Total: ${{total_carrito}}</h4>
					<br>
					<div class="form-group row">
						<label class="col-3 col-form-label">Tarjeta de: </label>
						<div class="col-9">
							<select v-model="op_tarjeta" class="form-control form-control-solid" id="" tabindex="null">
								<option selected v-bind:value="{selected: ''}" disabled>
									-- cualquier categoría --
								</option>
								<option v-bind:value="{selected: 'debito'}">Debito Visa / Mastercard</option>
								<option v-bind:value="{selected: 'credito'}">Crédito Visa / Mastercard</option>
								<option v-bind:value="{selected: 'amex'}">AMEX</option>
							</select>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Folio de baucher: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="folio_baucher" class="form-control" type="text">
							</div>
						</div>
					</div>


				</div>
				<div class="modal-footer">
					<button v-on:click="tipo_de_pago" type="button" class="btn btn-light-primary font-weight-bold">
						Regresar
					</button>
					<button v-on:click="guardar_venta('tarjeta')" type="button" class="btn btn-primary" id="kt_blockui_modal_custom_text_3_btn">
						Guardar venta
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-comprobante" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-transferencia-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="pago-comprobante-label">Comprobante de compra</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center">
					<div id="ticket" v-html="ticket"></div>
				</div>
				<div class="modal-footer">
					<button v-on:click="convertir_a_captura" type="button" class="btn btn-light-primary font-weight-bold">
						Descargar
					</button>
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
					<button v-on:click="print_comprobante" type="button" class="btn btn-primary">
						Imprimir
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-pago-transferencia" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-transferencia-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-pago-transferencia-label">Confirmar venta 2/2: pago por transferencia</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<h4>Total: ${{total_carrito}}</h4>
					<br>
					<div class="form-group row">
						<label class="col-3 col-form-label">Banco: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="banco" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Cuenta: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cuenta" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Referencia: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="referencia" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha:</label>
						<div class="col-9">
							<div class="input-group date">
								<input type="text" class="form-control" name="fecha" id="fecha" readonly placeholder="Elige la fecha" />
								<div class="input-group-append">
									<span class="input-group-text">
										<i class="la la-calendar-check-o"></i>
									</span>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Hora:</label>
						<div class="col-9">
							<div class="input-group timepicker">
								<input class="form-control" name="hora" id="hora" placeholder="Elige la hora" type="time" step="2" />
								<div class="input-group-append">
									<span class="input-group-text">
										<i class="la la-clock-o"></i>
									</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button v-on:click="tipo_de_pago" type="button" class="btn btn-light-primary font-weight-bold">
						Regresar
					</button>
					<button v-on:click="guardar_venta('transferencia')" type="button" class="btn btn-primary" id="kt_blockui_modal_custom_text_4_btn">
						Guardar venta
					</button>
				</div>
			</div>
		</div>
	</div>
	<!--Ana-->
	<div class="modal fade" id="modal-pago-clip" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-clip-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-pago-clip-label">Confirmar venta 2/2: pago con Clip</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<h4>Total: ${{total_carrito}}</h4>
					<br>
					<div class="form-group row">
						<label class="col-3 col-form-label">Folio de baucher: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="folio_baucher" class="form-control" type="text">
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button v-on:click="tipo_de_pago" type="button" class="btn btn-light-primary font-weight-bold">
						Regresar
					</button>
					<button v-on:click="guardar_venta('clip')" type="button" class="btn btn-primary" id="kt_blockui_modal_custom_text_3_btn">
						Guardar venta
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-comprobante" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-transferencia-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="pago-comprobante-label">Comprobante de compra</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center">
					<div id="ticket" v-html="ticket"></div>
				</div>
				<div class="modal-footer">
					<!-- <button @click="convertir_a_captura" type="button" class="btn btn-light-primary font-weight-bold">
						Descargar
					</button> -->
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
					<button v-on:click="print_comprobante" type="button" class="btn btn-primary">
						Imprimir
					</button>
				</div>
			</div>
		</div>
	</div>


	<div class="modal fade" id="modal-pago-servicio-entrega" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-transferencia-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="pago-servicio-entrega-label">Confirmar venta 2/2: pago por servicio de entrega a domicilio</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<h4>Total: ${{total_carrito}}</h4>
					<br>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Servicio de entrega: </label>
						<div class="col-9">
							<select id="select_servicio_entrega" v-model="servicio_entrega" class="form-control">
								<option value="uber eats">Uber eats</option>
								<option value="didi">Didi</option>
								<option value="rappi">Rappi</option>
								<option v-show="id_instancia == 45" value="Mercado Libre">Mercado libre</option>
							</select>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Número de orden externo: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.trim="numero_orden_externo" class="form-control" type="text">
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button v-on:click="tipo_de_pago" type="button" class="btn btn-light-primary font-weight-bold">
						Regresar
					</button>
					<button v-on:click="guardar_venta('servicio de entrega')" type="button" class="btn btn-primary" id="kt_blockui_modal_custom_text_5_btn">
						Guardar venta
					</button>
				</div>
			</div>
		</div>
	</div>

	<!--begin::Modal Requiere factura-->
	<div class="modal fade" id="modal-requiere-factura" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-tarjeta-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-pago-tarjeta-label">Facturación</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<form>
					<div class="modal-body">
						<div class="form-group row">
						</div>
						<div class="form-group row">
							<label class="col-4 col-form-label">RFC*: </label>
							<div class="col-8">
								<div class="input-group">
									<input v-model="rfc_factura" class="form-control" type="text" id="rfc_factura">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-4 col-form-label">Nombre*: </label>
							<div class="col-8">
								<div class="input-group">
									<input v-model="nombre_factura" class="form-control" type="text" id="nombre_factura">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-4 col-form-label">Tipo factura*: </label>
							<div class="col-8">
								<div class="input-group">
									<select class="form-control form-control-sm" v-model="tipo_factura">
										<option value="">Seleciona tipo de Facturación</option>
										<option>G01 Adquisición de mercancías.</option>
										<option>G02 Devoluciones, descuentos o bonificaciones.</option>
										<option>G03 Gastos en general.</option>
									</select>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-4 col-form-label">Email*: </label>
							<div class="col-8">
								<div class="input-group">
									<input v-model="email_factura" class="form-control" type="text" id="email_factura">
								</div>
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">No facturar</button>
						<button v-on:click="facturar()" type="button" class="btn btn-success" id="btn_factura">
							Facturar
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--end::Modal Requiere factura-->

	<!--begin::Modal Nuevo Producto-->
	<div class="modal fade" id="modal-nuevo-producto" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-tarjeta-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-pago-tarjeta-label">Agregar producto a canasta de venta</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" v-on:click="limpiar_campos_modal_producto()">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-4 col-form-label">Nombre* </label>
						<div class="col-8">
							<div class="input-group">
								<input v-model="nombre_np" :disabled="!btn_producto" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Precio* </label>
						<div class="col-8">
							<div class="input-group">
								<input v-model="precio_np" :disabled="!btn_producto" class="form-control" type="number" step=".1">
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" v-on:click="limpiar_campos_modal_producto()">Cancelar</button>

					<div>
						<button v-on:click="agregar_a_carrito(producto_np); cerrar_modal_np(); " type="button" class="btn btn-primary">
							Agregar a carrito
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--end::Modal Nuevo Producto-->

	<!-- begin::Modal Crear canasta-->
	<div class="modal fade" id="modal-nueva-canasta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-tarjeta-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-pago-tarjeta-label">Crear canasta</h5>
					<button v-on:click="cerrar_modal_nc" type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="nombre_canasta" id="nombre_canasta" class="form-control" type="text">
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button v-on:click="cerrar_modal_nc" type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cancelar
					</button>
					<div v-if="canasta_seleccionada">
						<button v-on:click="actualizar_nombre()" type="button" class="btn btn-primary">
							Guardar
						</button>
					</div>
					<div v-else>
						<button v-on:click="nueva_canasta()" type="button" class="btn btn-primary">
							Guardar
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end::Modal Crear canasta-->

	<!-- Modal elegir sucursal -->
	<div class="modal fade" id="modal-permisos-a-ubicacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-permisos-a-ubicacion-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-permisos-a-ubicacion-label">Elige sucursal
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-5">
						<div class="col-12 row d-flex align-items-center mb-3">
							<?php
							foreach ($ubicaciones as $key => $value) {
								$params = http_build_query(array_merge($_GET, array('new_sucursal' => $value->ID)));
								echo '<a class="btn btn-block btn-primary text-weight-bold" href="./?' . $params . '">' . $value->NOMBRE . '</a>';
							}
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--begin::Modal APLICAR DESCUENTO-->
	<div class="modal fade" id="modal-aplicar-descuento" data-backdrop="static" role="dialog" aria-labelledby="modal-aplicar-descuento" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-aplicar-descuento">Aplicar descuento a producto</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" v-on:click="limpiar_campos_modal_producto()">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-4 col-form-label">Nombre</label>
						<div class="col-8">
							<div class="input-group">
								<textarea v-model="nombre_np" disabled class="form-control" type="text"></textarea>
								<!--<input >-->
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Precio</label>
						<div class="col-8">
							<div class="input-group">
								<input v-model="precio_np" disabled class="form-control" type="number" step=".1">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Tipo de descuento</label>
						<div class="col-8">
							<div class="input-group">
								<select v-model="tipo_descuento" class=" form-control ">
									<option selected disabled v-bind:value="{ selected: '' }">Elige un tipo</option>
									<option v-bind:value="{ selected: 'Cantidad' }">Cantidad</option>
									<option v-bind:value="{ selected: 'Porcentaje' }">Porcentaje</option>
								</select>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Descuento</label>
						<div class="col-8">
							<div class="input-group">
								<input v-model="descuento_aplicar" v-on:blur="generar_descuento" :disabled="tipo_descuento.selected==''" class="form-control" type="number">
							</div>
						</div>
					</div>
					<h4>Precio final: ${{descuento_aplicado}}</h4>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" v-on:click="cerrar_modal_descuento">Cancelar</button>
					<div>
						<button v-on:click="aplicar_descuento(); cerrar_modal_descuento(); " type="button" class="btn btn-primary">
							Aplicar descuento
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--end::Modal APLICAR DESCUENTO-->
	<!--end::MODAL BUSCAR CLIENTE-->
	<div class="modal fade" id="modal-buscar-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-buscar-usuario-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-buscar-usuario-label">Asignar cliente de mayoreo</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="h6 mb-4">Clientes de mayoreo registrados</label>
						<div class="col-12 pl-0">
							<select class="form-control" v-model="cliente_elegido" id="clientes" name="param" style="width: 100%">
								<option v-for="cliente in clientes" :value="cliente.ID">{{cliente.NOMBRE}}</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
						Cancelar
					</button>
					<button type="button" class="btn btn-primary font-weight-bold" v-on:click="tipo_de_pago">
						Siguiente
					</button>
				</div>
			</div>
		</div>
	</div><!--end::Modal APLICAR DESCUENTO-->

</div>
<script src="assets/js/vue-pagination-2.min.js"></script>