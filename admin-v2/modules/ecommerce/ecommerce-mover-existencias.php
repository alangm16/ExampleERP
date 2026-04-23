<?php
	$reponse=file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones=json_decode($reponse)->data;
?>

<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Details-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<!--begin::Title-->
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				Mover existencias 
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
				<button class="btn btn-light-primary dropdown-toggle" type="button" <?php if($_SESSION["ubicacion"]->ID){echo "ubicacion=".$_SESSION["ubicacion"]->ID;} ?> id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<?php if($_SESSION["ubicacion"]->NOMBRE){ echo $_SESSION["ubicacion"]->NOMBRE; } else { echo 'Selecciona sucursal'; } ?>
				</button>
				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
				<?php
					foreach ($ubicaciones as $key => $value) {
						$params=http_build_query(array_merge($_GET,array('new_sucursal'=>$value->ID)));
						echo '<a class="dropdown-item" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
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
				<!--begin::Layout-->
				<div class="flex-row-fluid mt-12 mt-lg-0 ml-lg-8" style="padding-right: 20px;">
					<!--begin::Card-->
					<div class="card card-custom card-stretch gutter-b">
						<div class="card card-custom">
							<div class="card-body">
								<div class="tab-content">
									<!--begin:: Tab Buscar Productos-->
									<div class="tab-pane fade show active" id="productos_buscador" role="tabpanel" aria-labelledby="productos_buscador">
										<!--begin::Products Search-->
										<div v-cloak>
											<div class="row align-items-center" style="margin-bottom: 30px;">
												<div class="col-lg-10 col-xl-10">
													<div class="row align-items-center">
														<div class="col-md-6 my-2 my-md-0">
															<div class="input-icon">
																<input v-model="busqueda" @keyup.Enter="busca_productos" type="text" class="form-control form-control-solid" placeholder="Código de barras, nombre del producto, etc..." id="kt_datatable_search_query">
																<span>
																	<i class="flaticon2-search-1 text-muted"></i>
																</span>
															</div>
														</div>
														<div class="col-md-3 my-2 my-md-0">
															<select v-model="op_proveedor" @change="updateSelectorProv" class="form-control form-control-solid" id="op_proveedor" tabindex="null">
																<option :value="{selected: ''}">Proveedores</option>
																<option v-for="proveedor in proveedores" :value="{selected: proveedor.NOMBRE}">
																	{{proveedor.NOMBRE}}
																</option>
															</select>
														</div>
														<div class="col-md-3 my-2 my-md-0">
															<select v-model="op_editorial" @change="updateSelectorEdit" class="form-control form-control-solid" id="op_editorial" tabindex="null">
																<option :value="{selected: ''}">Editoriales</option>
																<option v-for="editorial in editoriales" :value="{selected: editorial.NOMBRE}">
																	{{editorial.NOMBRE}}
																</option>
															</select>
														</div>
														<!-- <div class="col-md-4 my-2 my-md-0">
															<select v-model="op_categoria" class="form-control form-control-solid" id="" tabindex="null">
																<option :value="{selected: ''}">Categorías</option>
																<option v-for="categoria in categorias" :value="{selected: categoria.CATEGORIA}">
																	{{categoria.CATEGORIA}}
																</option>
															</select>
														</div> -->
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
														<div class="col-md-3 col-xxl-3 col-lg-3"  v-for="(producto, index) of mostrar_productos_paginacion" :key="index">
															<!--begin::Card-->
															<div class="card card-custom card-shadowless">
																<div class="card-body p-0">
																	<!--begin::Image-->
																	<div class="overlay">
																		<div class="overlay-wrapper rounded bg-light text-center">
																			<img class="punto-de-venta-img" :src=" !producto.IMAGEN ? no_image : image + '/' + producto.IMAGEN">
																		</div>
																		<div class="overlay-layer">
																			<button v-on:click="agregar_a_carrito(producto.ID)" class="btn font-weight-bolder btn-sm btn-light-primary">
																				Añadir a canasta

																			</button>
																		</div>
																	</div>
																	<!--end::Image-->
																	<!--begin::Details-->
																	<div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">
																		<span class="font-size-lg">{{producto.NOMBRE}}</span>
																		<a class="font-size-h5 font-weight-bolder text-dark-75 text-hover-primary mb-1">${{producto.PRECIO}}</a>
																		<a v-if= "producto.EXISTENCIAS <= 0" class="label label-lg label-light-danger label-inline">Agotado</a>
																	</div>
																	<!--end::Details-->
																</div>
															</div>
															<!--end::Card-->
														</div>
														<!--end::Product-->
														<!--begin::pagination-->
														<div class="col-12 d-flex justify-content-end">
															<pagination class="d-flex justify-content-end" :records="productos.length" v-model="pagina_actual" :per-page="por_pagina"
															:options="{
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
				<!--begin::Aside-->
				<div class="flex-column offcanvas-mobile w-300px w-xl-325px align-self-start" id="kt_profile_aside">
					<!--begin::Forms Widget 13-->
					<div class="card card-custom gutter-b">
						<div class="card-header border-0 pt-5 d-flex">
							<h6 class="card-title align-items-start flex-column mb-3">
								<span class="card-label font-size-h6 font-weight-bolder text-dark">Elementos por mover</span>
								<span class="text-muted mt-1 font-weight-bolder font-size-sm">
									<?php echo strtoupper($_SESSION["usuario"]->TITULO_INSTANCIA);?>
								</span>
							</h6>
						</div>
						<!--begin::Body-->
						<div class="card-body pt-4 scroll-pull max-h-600px overflow-auto">
							<div v-if="showSelectAll" class="d-flex align-items-center mb-8">
								<button :disabled="isDisabled" v-on:click="seleccionar_todos" class="btn btn-light-primary px-6 font-weight-bold">Seleccionar todos</button>
							</div>
							<div class="d-flex align-items-center mb-8" v-for="c in carrito">
								<!--begin::Symbol-->
								<div class="symbol mr-5 pt-1">
									<div class="symbol-label min-w-65px min-h-100px" :style="[c.IMAGEN ? { backgroundImage: 'url(' + image + '/' + c.IMAGEN + ')' } : { backgroundImage: 'url(assets/media/clever/no-image.png)'}]"></div>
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
										<span class="font-weight-bold mr-1 text-dark-75 font-size-lg">{{c.PRECIO}}</span>
										<span class="text-muted mr-1">x</span>
										<span class="font-weight-bold mr-2 text-dark-75 font-size-lg">{{c.CANTIDAD_EN_CARRITO}}</span>
										<button v-on:click="decrementar_cantidad(c.ID)" class="btn btn-xs btn-light-success btn-icon" style="margin-right: 10px; margin-left: 10px;">
											<i class="ki ki-minus icon-xs"></i>
										</button>
										<button v-on:click="aumentar_cantidad(c.ID)" class="btn btn-xs btn-light-success btn-icon">
											<i class="ki ki-plus icon-xs"></i>
										</button>
										<button v-on:click="eliminar_producto(c.ID)" class="btn btn-xs btn-light-danger btn-icon" style="margin-left: 10px;">
											<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
										</button>
									</div>
									<!--end::Action-->
								</div>
								<!--end::Info-->
							</div>
						</div>
						<!--end::Body-->
						<div class="offcanvas-foote" kt-hidden-height="112" style="padding: 0px 25px 20px;">
							<select class="form-control mb-3" v-model="ubicacion_destino">
								<option selected disabled value="default">Elige una ubicación destino</option>
								<?php
									foreach ($ubicaciones as $key => $value) {
										if($_SESSION["ubicacion"]->ID != $value->ID || $_SESSION["ubicacion"]->ID = $value->ID)
											echo "<option value=$value->ID>$value->NOMBRE</option>";
									}
								?>
							</select>
							<button class="btn btn-block btn-primary text-weight-bold" @click="confirmar_movimiento()">Confirmar movimiento</button>
							<button v-on:click="deseleccionar_todos" class="btn btn-block btn-light-danger font-weight-bold">Descartar productos</button>
							<!--<button class="btn btn-block btn-primary text-weight-bold" @click="sincronizar_inventario()">Sincronizar inventario</button>-->
						</div>
					</div>
					<!--end::Forms Widget 13-->
				</div>
				<!--end::Aside-->
			</div>
			<!--end::Page Layout-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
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
									$params = http_build_query(array_merge($_GET, array('new_sucursal'=>$value->ID)));
									echo '<a class="btn btn-block btn-primary text-weight-bold" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
								} 
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script src="assets/js/vue-pagination-2.min.js"></script>