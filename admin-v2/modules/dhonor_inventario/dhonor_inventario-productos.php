<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Productos</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" class="form-control" v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()" placeholder="Buscar productos">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<div class="ml-2 btn-group">
					<button class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-filter icon-sm"></i>
						Filtros
					</button>
					<div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
						<form class="px-8 py-8">
							<div class="row">
								<div class="col-4">
									<div class="form-group">
										<label class="font-weight-bold text-dark">Categoría</label>
										<v-autocomplete
											v-model="categoria"
											:items="todas_categorias"
											item-text="NOMBRE_CATEGORIA"
											item-value="ID_CATEGORIA"
											placeholder="Todas las categorías"
											outlined
											dense
											clearable
											hide-details="auto"
											:attach="true"
										></v-autocomplete>
									</div>
								</div>
								<div class="col-4">
									<div class="form-group">
										<label class="font-weight-bold text-dark">Proveedor</label>
										<v-autocomplete
											v-model="proveedor"
											:items="lista_proveedores"
											item-text="NOMBRE_COMERCIAL"
											item-value="ID_PROVEEDOR"
											placeholder="Todos los proveedores"
											outlined
											dense
											clearable
											hide-details="auto"
											:attach="true"
										></v-autocomplete>
									</div>
								</div>
								<div class="col-4">
									<div class="form-group">
										<label class="font-weight-bold text-dark">Tipo</label>
										<v-autocomplete
											v-model="tipo"
											:items="[
												{text: 'Comercial', value: 'Comercial'},
												{text: 'Insumo', value: 'Insumo'}
											]"
											item-text="text"
											item-value="value"
											placeholder="Todos los tipos"
											outlined
											dense
											clearable
											hide-details="auto"
											:attach="true"
										></v-autocomplete>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
				<a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
					Buscar
				</a>
				<a class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-2" @click="limpiar_filtros()">
					Limpiar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
		</div>
		<div class="d-flex align-items-center">
			<div class="btn-group dropdown mr-3">
				<button type="button" class="btn btn-sm btn-success btn-hover-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fas fa-file-excel mr-2"></i>
					Reportes
				</button>
				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
					<a class="dropdown-item" data-toggle="modal" data-target="#vue-modal-reportes" @click="abrir_modal_reportes('SOBRANTES')">
						<i class="fas fa-arrow-up text-warning mr-2"></i>
						Productos Sobrantes
					</a>
					<a class="dropdown-item" data-toggle="modal" data-target="#vue-modal-reportes" @click="abrir_modal_reportes('FALTANTES')">
						<i class="fas fa-arrow-down text-danger mr-2"></i>
						Productos Faltantes
					</a>
				</div>
			</div>
			<a @click="show_modal_insertar()" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto"> Nuevo producto </a>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid" v-cloak>
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table class="table table-separate table-head-custom table-checkable" id="datatable-productos">
							<thead>
								<tr>
									<th></th>
									<th>Producto</th>
									<th>Proveedor</th>
									<th>Almacén</th>
									<th>Existencias</th>
									<th style="text-align: center;">Precio</th>
									<th>Categoría</th>
									<th>Tipo</th>
									<th> Estado Stock </th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="productos.length > 0">
									<template v-for="(p, index) in productos">
										<tr role="row" class="odd" :key="p.ID_PRODUCTO + index">
											<td>
												<label class="icon-arrow" v-if="p.CARACTERISTICAS && p.CARACTERISTICAS.length > 0">
													<input type="checkbox" class="acordeon-toggle" hidden @change="alternar_visibilidad(p, $event)">
													<i class="fas" :class="p.mostrarCaracteristicas == 0? 'fa-chevron-right' : 'fa-chevron-down'"></i>
												</label>
											</td>
											<td>
												<span style="width: 250px;">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
															<img v-if="p.IMAGEN" v-bind:src="ruta_a_imagen(p.IMAGEN)" :alt="p.IMAGEN">
															<img v-else src="assets/media/clever/no-image.png" :alt="p.IMAGEN">
														</div>
														<div class="ml-4">
															<div class="text-dark-75 font-size-lg mb-0">{{p.NOMBRE}}</div>
															<a href="#" class="text-muted font-weight-bold text-hover-primary">{{p.SKU}}</a>
														</div>
													</div>
												</span>
											</td>
											<td>
												<div class="font-weight-bold text-muted">
													{{p.PROVEEDOR_NOMBRE || 'Sin proveedor'}}
												</div>
											</td>
											<td>
												<div class="font-weight-bold text-muted">
													{{p.ALMACEN_NOMBRE || 'Sin almacén'}}
												</div>
											</td>
											<td>
												<div class="d-flex flex-column" style="min-width: 200px;">
													<div class="d-flex justify-content-between align-items-center mb-1">
														<span class="text-muted small font-weight-bold">Total:</span>
														<span class="font-weight-bolder text-primary">{{parseFloat(p.STOCK_ACTUAL || 0).toFixed(2)}}</span>
													</div>
													<div class="progress mb-2" style="height: 10px; background-color: #f3f6f9;">
														<div class="progress-bar bg-success" 
															:style="{width: p.STOCK_ACTUAL > 0 ? ((p.STOCK_DISPONIBLE || 0) / p.STOCK_ACTUAL * 100) + '%' : '0%'}"
															data-toggle="tooltip" 
															data-placement="top"
															:title="'Disponible: ' + parseFloat(p.STOCK_DISPONIBLE || 0).toFixed(2)">
														</div>
														<div class="progress-bar bg-warning" 
															:style="{width: p.STOCK_ACTUAL > 0 ? ((p.STOCK_RESERVADO || 0) / p.STOCK_ACTUAL * 100) + '%' : '0%'}"
															data-toggle="tooltip" 
															data-placement="top"
															:title="'Reservado: ' + parseFloat(p.STOCK_RESERVADO || 0).toFixed(2)">
														</div>
													</div>
													<div class="d-flex justify-content-between align-items-center">
														<small class="text-success font-weight-bold">
															<i class="fas fa-check-circle mr-1"></i>
															<span class="text-muted">Disp:</span> {{parseFloat(p.STOCK_DISPONIBLE || 0).toFixed(2)}}
														</small>
														<small class="text-warning font-weight-bold" v-if="p.STOCK_RESERVADO > 0">
															<i class="fas fa-lock mr-1"></i>
															<span class="text-muted">Res:</span> {{parseFloat(p.STOCK_RESERVADO || 0).toFixed(2)}}
														</small>
													</div>
												</div>
											</td>
											<td class="font-weight-bolder font-size-lg" style="text-align: center;">
												{{p.PRECIO_VENTA | moneda}}
											</td>
											<td>
												<div class="font-weight-bold text-muted">
													{{p.CATEGORIA_NOMBRE || 'Sin categoría'}}
												</div>
											</td>
											<td>
												<span class="label label-inline label-light-warning font-weight-bold">
													{{p.TIPO_PRODUCTO}}
												</span>
											</td>
											<td>
												<span v-if="p.ESTADO_STOCK === 'SOBRANTE'" class="label label-inline label-light-warning font-weight-bold">
													<i class="fas fa-arrow-up text-warning mr-2"></i>
													{{p.ESTADO_STOCK}}
												</span>
												<span v-else-if="p.ESTADO_STOCK === 'FALTANTE'" class="label label-inline label-light-danger font-weight-bold">
													<i class="fas fa-arrow-down text-danger mr-2"></i>
													{{p.ESTADO_STOCK}}
												</span>
												<span v-else class="label label-inline label-light-success font-weight-bold">
													<i class="fas fa-check text-success mr-2"></i>
													{{p.ESTADO_STOCK || 'Normal'}}
												</span>
											</td>
											<td>
												<div class="btn-group dropdown">
													<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
														Opciones
													</button>
													<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
														<a class="dropdown-item" @click="show_modal_editar(p.ID_PRODUCTO)"><i class="fas fa-edit mr-2 text-primary"></i>Editar</a>
														<a class="dropdown-item" @click="show_modal_entrada_stock(p.ID_PRODUCTO, p.SKU, p.NOMBRE)"><i class="fas fa-plus-circle mr-2 text-success"></i>Entrada de stock</a>
														<template v-if="p.ID_ALMACEN">
															<a class="dropdown-item" @click="show_modal_merma(p.ID_PRODUCTO, p.ID_ALMACEN, p.SKU, p.NOMBRE)"><i class="fas fa-exclamation-triangle mr-2 text-danger"></i>Merma</a>
															<div class="dropdown-divider"></div>
															<a class="dropdown-item" @click="show_modal_cambiar_precio_almacen(p.ID_PRODUCTO, p.SKU, p.NOMBRE, p.ID_ALMACEN, p.ALMACEN_NOMBRE, p.PRECIO_VENTA)"><i class="fas fa-dollar-sign mr-2 text-warning"></i>Cambiar precio del almacén</a>
														</template>
														<div class="dropdown-divider"></div>
														<a class="dropdown-item" @click="eliminar_registro(p.ID_PRODUCTO)"><i class="fas fa-trash mr-2 text-danger"></i>Eliminar</a>
													</div>
												</div>
											</td>
										</tr>
										<tr v-if="p && p.mostrarCaracteristicas">
											<td colspan="7">
												<div class="bg-white p-3">
													<div class="d-flex flex-wrap">
														<div v-if="p.mostrarCaracteristicas" v-for="(carac, index) in p.CARACTERISTICAS" :key="carac && carac.NOMBRE_CARACTERISTICA" class="mr-2 mb-1" :style="{ width: 'calc(20% - 1rem)' }">
															<strong class="text-muted" style="font-size: 1rem; color: #6c757d;">{{ carac && carac.NOMBRE_CARACTERISTICA }}:</strong>
															<span class="text-dark-75" style="font-size: 1rem; font-weight: bold;">{{ carac && carac.VALOR_CARACTERISTICA }}</span>
														</div>
													</div>
												</div>
											</td>
										</tr>
									</template>
								</template>
								<template v-else>
									<tr>
										<td colspan="9" class="text-center py-5">
											<div class="text-muted">
												<i class="fas fa-boxes fa-3x mb-3"></i>
												<h5 class="text-muted">No se encontraron productos</h5>
												<p class="text-muted">Intenta ajustar los filtros de búsqueda o crear un nuevo producto</p>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap">
								<div class="d-flex align-items-center">
									<span class="text-muted mr-3">Mostrar:</span>
									<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" style="width: 80px;">
										<option v-for="(cantidad, index) in cantidades_registros" :value="cantidad">{{ cantidad }}</option>
									</select>
									<span class="text-muted ml-2">registros</span>
								</div>
								<div v-if="productos.length > 0" class="d-flex flex-wrap py-2 mr-3">
									<a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
									</a>
									<span class="text-muted ml-20 mr-20 mt-5">Página {{pagina_actual}} de {{total_de_paginas}}</span>
									<a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-next icon-xs"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal para insertar/editar productos -->

<div class="modal fade" id="vue-modal-insertar-editar" data-app data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-insertar-editar" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Nuevo producto</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body p-0">
				<div class="card">
					<div class="card-header card-header-tabs-line">
						<div class="card-title">
							<h3 class="card-label">Información del producto</h3>
						</div>
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-bold nav-tabs-line">
								<li class="nav-item">
									<a class="nav-link active" data-toggle="tab" href="#tab_datos_generales">
										<span class="nav-icon">
											<i class="fas fa-info-circle"></i>
										</span>
										<span class="nav-text">Datos generales</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#tab_tallas">
										<span class="nav-icon">
											<i class="fas fa-ruler"></i>
										</span>
										<span class="nav-text">Tallas</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#tab_insumos">
										<span class="nav-icon">
											<i class="fas fa-boxes"></i>
										</span>
										<span class="nav-text">Insumos</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#tab_caracteristicas">
										<span class="nav-icon">
											<i class="fas fa-list"></i>
										</span>
										<span class="nav-text">Características</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<div class="card-body">
						<div class="tab-content">
							<!-- TAB: Datos Generales -->
							<div class="tab-pane fade show active" id="tab_datos_generales" role="tabpanel">
								<div class="form-group row">
									<div class="col-lg-12 d-flex align-items-center justify-content-center flex-wrap">
										<div class="col-lg-4" style="text-align: center;">
											<div class="image-input" id="kt_imagen_producto">
												<div class="image-input-wrapper" id="image-wrapper-producto" style="background-image: url(assets/media/clever/no-image.png); margin: auto;"></div>
												<span class="form-text text-muted">Se permiten archivos: png, jpg, jpeg.</span>
												<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambia imagen">
													<i class="fa fa-pen icon-sm text-muted"></i>
													<input type="file" name="input_imagen_producto" accept=".png, .jpg, .jpeg" />
													<input type="hidden" name="input_imagen_producto_remove" />
												</label>
												<span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel imagen">
													<i class="ki ki-bold-close icon-xs text-muted"></i>
												</span>
											</div>
										</div>
										<div class="col-lg-4 mt-5">
											<label>Proveedor<span class="text-danger">*</span></label>
											<select v-model="PROVEEDOR" class="form-control">
												<option value="" selected disabled>Elige un proveedor</option>
												<option v-for="proveedor in lista_proveedores" :value="proveedor.ID_PROVEEDOR">
													{{proveedor.NOMBRE_COMERCIAL}}
												</option>
											</select>
										</div>
									</div>
									<div class="col-lg-12">
										<div class="row">
											<div class="col-lg-4 mt-5">
												<label>SKU<span class="text-danger">*</span></label>
												<input v-on:blur="valida_sku()" v-model="SKU" type="text" class="form-control" placeholder="">
												<span class="form-text text-muted">Identificador único interno del producto</span>
											</div>
											<div class="col-lg-4 mt-5">
												<label>Nombre del producto<span class="text-danger">*</span></label>
												<input v-model="NOMBRE" type="text" class="form-control" placeholder="">
											</div>
											<div class="col-lg-4 mt-5">
												<label>Categoría<span class="text-danger">*</span></label>
												<select v-model="CATEGORIA" class="form-control">
													<option value="" selected></option>
													<option v-for="c in todas_categorias" :value="c.ID_CATEGORIA">
														{{ c.NOMBRE_CATEGORIA }}
													</option>
												</select>
												<span class="form-text text-muted">Selecciona una categoría</span>
											</div>
										</div>
									</div>
									<div class="col-lg-12 mt-5">
										<div class="row">
											<div class="col-lg-4 mt-5">
												<label>Tipo de producto<span class="text-danger">*</span></label>
												<select v-model="TIPO_PRODUCTO" class="form-control">
													<option value="" selected disabled>Elige un tipo</option>
													<option value="Comercial">Comercial</option>
													<!-- <option value="Accesorio">Accesorio</option> -->
													<option value="Insumo">Insumo</option>
													<!-- <option value="Otro">Otro</option> -->
												</select>
											</div>
											<div class="col-lg-4 mt-5">
												<label>Precio de venta</label>
												<div class="input-group">
													<div class="input-group-prepend">
														<span class="input-group-text">$</span>
													</div>
													<input v-model="PRECIO_VENTA" type="number" step="0.01" min="0" class="form-control" placeholder="0.00">
												</div>
												<span class="form-text text-muted">Precio de venta del producto</span>
											</div>
										</div>
										<!-- Limitaciones de Stock -->
										<div class="row">
											<div class="col-lg-6 mt-5">
												<label>Stock mínimo</label>
												<input v-model="STOCK_MINIMO" type="number" class="form-control" placeholder="0">
											</div>
											<div class="col-lg-6 mt-5">
												<label>Stock máximo</label>
												<input v-model="STOCK_MAXIMO" type="number" class="form-control" placeholder="0">
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- TAB: Tallas -->
							<div class="tab-pane fade" id="tab_tallas" role="tabpanel">
								<!-- Sección de Tallas -->
								<div class="form-group">
									<div class="d-flex justify-content-between align-items-center mb-4">
										<h5 class="font-weight-bold text-dark mb-0">
											<i class="fas fa-ruler mr-2"></i>Tallas disponibles
										</h5>
										<button type="button" @click="agregar_talla()" class="btn btn-primary btn-sm">
											<i class="fas fa-plus mr-1"></i>Agregar talla
										</button>
									</div>

									<!-- Lista de tallas seleccionadas -->
									<div v-if="tallas_seleccionadas.length > 0" class="mb-4">
										<div v-for="(talla, index) in tallas_seleccionadas" :key="index" class="card mb-3">
											<div class="card-body p-3">
												<div class="row align-items-center">
													<div class="col-md-6">
														<label class="font-weight-bold text-dark">Talla</label>
														<v-autocomplete
															v-model="talla.id_talla"
															:items="tallas_disponibles"
															item-text="NOMBRE_TALLA"
															item-value="ID_TALLA"
															placeholder="Selecciona una talla..."
															outlined
															dense
															clearable
															:rules="[v => !!v || 'Selecciona una talla']"
															no-data-text="No se encontraron tallas"
															hide-details="auto"
															:attach="true"
														></v-autocomplete>
													</div>
													<div class="col-md-4">
														<label class="font-weight-bold text-dark">Precio adicional</label>
														<div class="input-group">
															<div class="input-group-prepend">
																<span class="input-group-text">$</span>
															</div>
															<input v-model="talla.precio_adicional" type="number" step="0.01" min="0" class="form-control form-control-sm" placeholder="0.00">
														</div>
													</div>
													<div class="col-md-2 text-right">
														<button type="button" @click="eliminar_talla(index)" class="btn btn-sm btn-light-danger" data-toggle="tooltip" title="Eliminar talla">
															<i class="fas fa-trash"></i>
														</button>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- Mensaje cuando no hay tallas -->
									<div v-else class="text-center py-4">
										<div class="text-muted">
											<i class="fas fa-ruler fa-2x mb-3"></i>
											<h6 class="text-muted">No hay tallas agregadas</h6>
											<p class="text-muted mb-0">Haz clic en "Agregar talla" para comenzar</p>
										</div>
									</div>
								</div>
							</div>

							<!-- TAB: Características -->
							<div class="tab-pane fade" id="tab_caracteristicas" role="tabpanel">
								<!-- Sección de Características Generales -->
								<div class="form-group">
									<div class="d-flex justify-content-between align-items-center mb-4">
										<h5 class="font-weight-bold text-dark mb-0">
											<i class="fas fa-list mr-2"></i>Características del producto
										</h5>
										<button type="button" @click="agregar_caracteristica()" class="btn btn-primary btn-sm">
											<i class="fas fa-plus mr-1"></i>Agregar característica
										</button>
									</div>

									<!-- Lista de características existentes -->
									<div v-if="caracteristicas.length > 0" class="mb-4">
										<div v-for="(caracteristica, index) in caracteristicas" :key="index" class="card mb-3">
											<div class="card-body p-3">
												<div class="row align-items-center">
													<div class="col-md-4">
														<label class="font-weight-bold text-dark">Nombre</label>
														<input v-model="caracteristica.nombre" type="text" class="form-control form-control-sm" placeholder="Ej: Color, Material, Estilo...">
													</div>
													<div class="col-md-6">
														<label class="font-weight-bold text-dark">Valor</label>
														<input v-model="caracteristica.valor" type="text" class="form-control form-control-sm" placeholder="Ej: Rojo, Seda, Clásico...">
													</div>
													<div class="col-md-2 text-right">
														<button type="button" @click="eliminar_caracteristica(index)" class="btn btn-sm btn-light-danger" data-toggle="tooltip" title="Eliminar característica">
															<i class="fas fa-trash"></i>
														</button>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- Mensaje cuando no hay características -->
									<div v-else class="text-center py-4">
										<div class="text-muted">
											<i class="fas fa-list fa-2x mb-3"></i>
											<h6 class="text-muted">No hay características agregadas</h6>
											<p class="text-muted mb-0">Haz clic en "Agregar característica" para comenzar</p>
										</div>
									</div>
								</div>
							</div>

							<!-- TAB: Insumos -->
							<div class="tab-pane fade" id="tab_insumos" role="tabpanel">
								<!-- Sección de Insumos -->
								<div class="form-group">
									<div class="d-flex justify-content-between align-items-center mb-4">
										<h5 class="font-weight-bold text-dark mb-0">
											<i class="fas fa-boxes mr-2"></i>Insumos necesarios
										</h5>
										<div class="d-flex align-items-center">
											<small class="text-muted mr-3" v-if="insumos_disponibles.length > 0">
												{{ insumos_disponibles.length - insumos.filter(i => i.id !== null).length }} insumos disponibles
											</small>
											<button 
												type="button" 
												@click="agregar_insumo()" 
												class="btn btn-primary btn-sm"
												:disabled="insumos.filter(i => i.id !== null).length >= insumos_disponibles.length"
											>
												<i class="fas fa-plus mr-1"></i>Agregar insumo
											</button>
										</div>
									</div>

									<!-- Lista de insumos -->
									<div v-if="insumos.length > 0" class="mb-4">
										<div v-for="(insumo, index) in insumos" :key="index" class="card mb-3">
											<div class="card-body p-3">
												<div class="row align-items-center">
													<div class="col-md-4">
														<label class="font-weight-bold text-dark">Nombre del insumo</label>
														<v-autocomplete
															v-model="insumo.id"
															:items="obtener_insumos_disponibles_para(insumo)"
															item-text="nombre"
															item-value="id"
															placeholder="Seleccionar insumo..."
															outlined
															dense
															clearable
															hide-details="auto"
															:attach="true"
															@change="seleccionar_insumo(insumo, $event)"
															:no-data-text="insumos_disponibles.length === 0 ? 'No hay insumos disponibles' : 'No hay más insumos disponibles'"
														>
															<template v-slot:item="{ item }">
																<div>
																	<div class="font-weight-bold">{{ item.nombre }}</div>
																	<div class="text-muted small">SKU: {{ item.sku }}</div>
																</div>
															</template>
														</v-autocomplete>
													</div>
													<div class="col-md-3">
														<label class="font-weight-bold text-dark">Cantidad</label>
														<input v-model="insumo.cantidad_necesaria" type="number" step="0.01" min="0" class="form-control form-control-sm" placeholder="0">
													</div>
													<div class="col-md-3">
														<label class="font-weight-bold text-dark">Unidad de medida</label>
														<v-autocomplete
															v-model="insumo.id_unidad_medida"
															:items="unidades_medida_disponibles"
															item-text="NOMBRE"
															item-value="ID_UNIDAD_MEDIDA"
															placeholder="Seleccionar unidad..."
															outlined
															dense
															clearable
															hide-details="auto"
															:attach="true"
															no-data-text="No hay unidades de medida disponibles"
														></v-autocomplete>
													</div>
													<div class="col-md-1">
														<label class="font-weight-bold text-dark">Opcional</label>
														<div class="checkbox-inline mt-2">
															<label class="checkbox checkbox-success">
																<input type="checkbox" v-model="insumo.es_opcional" true-value="1" false-value="0"/>
																<span></span>
																Opcional
															</label>
														</div>
													</div>
													<div class="col-md-1 text-right">
														<label class="font-weight-bold text-dark">&nbsp;</label>
														<div class="mt-2">
															<button type="button" @click="eliminar_insumo(index)" class="btn btn-sm btn-light-danger" data-toggle="tooltip" title="Eliminar insumo">
																<i class="fas fa-trash"></i>
															</button>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- Mensaje cuando no hay insumos -->
									<div v-else class="text-center py-4">
										<div class="text-muted">
											<i class="fas fa-boxes fa-2x mb-3"></i>
											<h6 class="text-muted">No hay insumos agregados</h6>
											<p class="text-muted mb-0">Haz clic en "Agregar insumo" para comenzar</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
				<button type="button" @click="guardar()" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>

<!-- INICIA: Modal para entrada de stock -->
<div class="modal fade" id="vue-modal-entrada-stock" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-entrada-stock" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title font-weight-bold" id="modal-titulo-stock">
					<i class="fas fa-boxes mr-2"></i>Entrada de stock
				</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body p-8" data-app>
				<!-- Información del producto -->
				<div class="card card-custom mb-6">
					<div class="card-header border-0 bg-light-primary">
						<h6 class="card-title text-primary font-weight-bold mb-0">
							<i class="fas fa-info-circle mr-2"></i>Información del producto
						</h6>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-4">
								<label class="font-weight-bold text-dark">SKU</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text bg-light">
											<i class="fas fa-barcode text-primary"></i>
										</span>
									</div>
									<input v-model="SKU_STOCK" type="text" class="form-control bg-light" readonly>
								</div>
							</div>
							<div class="col-md-8">
								<label class="font-weight-bold text-dark">Nombre del producto</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text bg-light">
											<i class="fas fa-tag text-primary"></i>
										</span>
									</div>
									<input v-model="NOMBRE_STOCK" type="text" class="form-control bg-light" readonly>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Configuración de entrada -->
				<div class="card card-custom">
					<div class="card-header border-0 bg-light-primary">
						<h6 class="card-title text-primary font-weight-bold mb-0">
							<i class="fas fa-warehouse mr-2"></i>Configuración de entrada
						</h6>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<label class="font-weight-bold text-dark">Almacén de destino <span class="text-danger">*</span></label>
								<v-autocomplete
									ref="autocomplete"
									v-model="ALMACEN_STOCK"
									:items="todos_almacenes"
									item-text="NOMBRE"
									item-value="ID_ALMACEN"
									placeholder="Buscar almacén..."
									outlined
									dense
									clearable
									@change="get_existencias_actuales()"
									:rules="[v => !!v || 'Selecciona un almacén']"
									no-data-text="No se encontraron almacenes"
									hide-details="auto"
									:attach="true"
								></v-autocomplete>
								<span class="form-text text-muted">
									<i class="fas fa-info-circle mr-1"></i>Selecciona el almacén donde se registrará el stock
								</span>
							</div>
							<div class="col-md-6">
								<label class="font-weight-bold text-dark">Stock actual</label>
								<div class="alert alert-light-info d-flex align-items-center p-4" v-if="EXISTENCIAS_ACTUALES !== null">
									<div class="alert-icon">
										<i class="fas fa-boxes text-info"></i>
									</div>
									<div class="alert-text ml-3">
										<span class="font-weight-bold text-info">{{parseFloat(EXISTENCIAS_ACTUALES || 0).toFixed(2)}}</span> unidades disponibles
									</div>
								</div>
								<div class="alert alert-light-warning d-flex align-items-center p-4" v-else-if="ALMACEN_STOCK">
									<div class="alert-icon">
										<i class="fas fa-exclamation-triangle text-warning"></i>
									</div>
									<div class="alert-text ml-3">
										<span class="font-weight-bold text-warning">Sin stock registrado</span>
									</div>
								</div>
								<div class="alert alert-light-secondary d-flex align-items-center p-4" v-else>
									<div class="alert-icon">
										<i class="fas fa-info-circle text-secondary"></i>
									</div>
									<div class="alert-text ml-3">
										<span class="font-weight-bold text-secondary">Selecciona un almacén</span>
									</div>
								</div>
							</div>
						</div>
						<div class="row mt-6">
							<div class="col-md-6">
								<label class="font-weight-bold text-dark">Cantidad a agregar <span class="text-danger">*</span></label>
								<div class="input-group">

									<input v-model="CANTIDAD_ENTRADA" id="input-cantidad-entrada" type="number" class="form-control" placeholder="0" min="1" step="1">

								</div>
								<span class="form-text text-muted">
									<i class="fas fa-info-circle mr-1"></i>Cantidad que se sumará al stock actual
								</span>
							</div>
							<div class="col-md-6" v-if="EXISTENCIAS_ACTUALES !== null && CANTIDAD_ENTRADA">
								<label class="font-weight-bold text-dark">Stock resultante</label>
								<div class="alert alert-light-success d-flex align-items-center p-4">
									<div class="alert-icon">
										<i class="fas fa-calculator text-success"></i>
									</div>
									<div class="alert-text ml-3">
										<span class="font-weight-bold text-success">{{(parseFloat(EXISTENCIAS_ACTUALES || 0) + parseFloat(CANTIDAD_ENTRADA || 0)).toFixed(2)}}</span> unidades totales
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer bg-light">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					<i class="fas fa-times mr-2"></i>Cancelar
				</button>
				<button type="button" @click="entrada_stock()" class="btn btn-primary font-weight-bold">
					<i class="fas fa-save mr-2"></i>Guardar entrada
				</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para entrada de stock -->

<!-- INICIA: Modal para cambiar precio del almacén -->
<div class="modal fade" id="vue-modal-cambiar-precio-almacen" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-cambiar-precio-almacen" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-md" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title font-weight-bold">
					<i class="fas fa-dollar-sign mr-2 text-warning"></i>Cambiar precio del almacén
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body p-8">
				<div class="card card-custom mb-6">
					<div class="card-header border-0 bg-light-primary">
						<h6 class="card-title text-primary font-weight-bold mb-0">
							<i class="fas fa-info-circle mr-2"></i>Información del producto
						</h6>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<label class="font-weight-bold text-dark">SKU</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text bg-light">
											<i class="fas fa-barcode text-primary"></i>
										</span>
									</div>
									<input v-model="SKU_PRECIO" type="text" class="form-control bg-light" readonly>
								</div>
							</div>
							<div class="col-md-6">
								<label class="font-weight-bold text-dark">Almacén</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text bg-light">
											<i class="fas fa-warehouse text-primary"></i>
										</span>
									</div>
									<input v-model="NOMBRE_ALMACEN_PRECIO" type="text" class="form-control bg-light" readonly>
								</div>
							</div>
						</div>
						<div class="row mt-3">
							<div class="col-md-12">
								<label class="font-weight-bold text-dark">Nombre del producto</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text bg-light">
											<i class="fas fa-tag text-primary"></i>
										</span>
									</div>
									<input v-model="NOMBRE_PRECIO" type="text" class="form-control bg-light" readonly>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="card card-custom">
					<div class="card-header border-0 bg-light-warning">
						<h6 class="card-title text-warning font-weight-bold mb-0">
							<i class="fas fa-dollar-sign mr-2"></i>Precio de venta
						</h6>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<label class="font-weight-bold text-dark">Precio actual del almacén</label>
								<div class="alert alert-light-info d-flex align-items-center p-4">
									<div class="alert-icon">
										<i class="fas fa-dollar-sign text-info"></i>
									</div>
									<div class="alert-text ml-3">
										<span class="font-weight-bold text-info">${{parseFloat(PRECIO_VENTA_ALMACEN_ACTUAL || 0).toFixed(2)}}</span>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<label class="font-weight-bold text-dark">Nuevo precio de venta <span class="text-danger">*</span></label>
								<div class="input-group input-group-lg">
									<div class="input-group-prepend">
										<span class="input-group-text bg-warning text-white">
											<i class="fas fa-dollar-sign"></i>
										</span>
									</div>
									<input v-model="PRECIO_VENTA_ALMACEN_NUEVO" type="number" step="0.01" min="0" placeholder="0.00" class="form-control form-control-lg font-weight-bold">
								</div>
								<span class="form-text text-muted">
									<i class="fas fa-info-circle mr-1"></i>Este precio será usado para las ventas en este almacén
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer bg-light">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					<i class="fas fa-times mr-2"></i>Cancelar
				</button>
				<button type="button" @click="cambiar_precio_almacen()" class="btn btn-warning font-weight-bold">
					<i class="fas fa-save mr-2"></i>Guardar nuevo precio
				</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para cambiar precio del almacén -->

<!-- INICIA: Modal para Merma -->
<div class="modal fade" id="vue-modal-merma" tabindex="-1" role="dialog" aria-labelledby="entradaMercanciaLabel" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content" id="app-modal-merma" v-cloak>
			<div class="modal-header">
				<h5 class="modal-title" id="entradaMercanciaLabel">Merma de mercancía</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label class="font-weight-bold text-dark">SKU</label>
							<input v-model="SKU" type="text" class="form-control bg-light" readonly>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label class="font-weight-bold text-dark">Nombre de producto</label>
							<input v-model="NOMBRE" type="text" class="form-control bg-light" readonly>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-8">
						<div class="form-group">
							<label class="font-weight-bold text-dark">Almacén <span class="text-danger">*</span></label>
							<small class="form-text text-muted mb-2">Selecciona un almacén para registrar la merma</small>
							<select class="form-control" v-model="ID_ALMACEN" required>
								<option value="" disabled selected>Seleccionar almacén</option>
								<option v-for="almacen in todos_almacenes" :value="almacen.ID_ALMACEN">
									{{ almacen.NOMBRE }}
								</option>
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label class="font-weight-bold text-dark">Cantidad de merma <span class="text-danger">*</span></label>
							<small class="form-text text-muted mb-2">Unidades que se darán de baja</small>
							<input type="number" class="form-control" v-model="cantidad" placeholder="Ej. 10" min="1" required>
						</div>
					</div>
				</div>
				<div class="form-group">
					<label class="font-weight-bold text-dark">Motivo de la merma <span class="text-danger">*</span></label>
					<small class="form-text text-muted mb-2">Describe brevemente la razón de esta merma</small>
					<textarea class="form-control" v-model="comentarios" rows="3" placeholder="Ej: Producto dañado durante almacenamiento" required></textarea>
				</div>
				<div class="form-group">
					<div class="row">
						<div class="col-10">
							<label class="font-weight-bold text-dark">Evidencia documental</label>
							<small class="form-text text-muted mb-2">Sube imágenes o PDFs como evidencia (opcional)</small>
						</div>
						<div class="col-2">
							<label>
								<a class="btn btn-light-primary" @click="agregar_archivo"> + Añadir</a>
							</label>
						</div>
					</div>
					<div class="row">
						<div class="form-group pb-0 col-6" v-for="(archivo, index) in lista_archivos" :key="archivo.CONTROL">
							<div class="row">
								<div class="col-8">
									<input type="text" maxlength="100" v-model="archivo.IDENTIFICADOR" class="form-control" placeholder="Identificador/Nombre del archivo">
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-primary ml-4" @click="limpiar_dropzone(index)">
										<i class="fa fa-eraser icon-nm"></i>
									</a>
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-danger ml-4" @click="quitar_archivo(index)">
										<i class="far fa-trash-alt icon-nm"></i>
									</a>
								</div>
							</div>
							<div :id="'dropzone-archivo-' + archivo.CONTROL" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title" v-if="archivo.ID == ''">
										1 Solo archivo: jpg, jpeg, png, gif o pdf
									</h3>
									<div v-else>
										<i :class="archivo.FILETYPE_ICON" class="icon-3x"> </i> <br>
										<span class="text-muted">{{identificador_extension(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)}}</span>
									</div>
									<span class="dropzone-msg-desc" v-if="archivo.ID == ''">Arrastra tu archivo y suéltalo o haz clic aquí.</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
				<button type="button" class="btn btn-primary font-weight-bold" @click="registrar_merma" :disabled="!formValido">
					Guardar
				</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para Merma -->

<!-- Modal de Reportes -->
<div class="modal fade" id="vue-modal-reportes" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-reportes" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="fas fa-chart-bar text-primary mr-2"></i>
						Generar reporte de inventario
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="container-fluid">
					<div class="row">
						<div class="col-md-12 mb-3">
							<div class="alert alert-light-info py-2 px-3 d-flex align-items-center" role="alert">
								<i class="fas fa-info-circle text-info mr-2"></i>
								<small><strong>Información:</strong> Selecciona el tipo de reporte que deseas generar para descargar un archivo Excel.</small>
							</div>
						</div>
						
						<div class="col-12">
							<div class="form-group">
								<label class="font-weight-bold text-dark-75">
									<i class="fas fa-filter mr-2"></i>
									Tipo de Reporte <span class="text-danger">*</span>
								</label>
								<select 
									v-model="reporte_tipo" 
									class="form-control form-control-lg" 
									id="select-tipo-reporte">
									<option value="">Selecciona el tipo de reporte</option>
									<option 
										v-for="tipo in tipos_reporte" 
										:key="tipo.value" 
										:value="tipo.value">
										{{tipo.text}}
									</option>
								</select>
								<small class="form-text text-muted mt-2">
									<i class="fas fa-lightbulb mr-1 text-warning"></i>
									<strong>Sobrantes:</strong> Productos con stock por encima del máximo permitido<br>
									<i class="fas fa-lightbulb mr-1 text-warning"></i>
									<strong>Faltantes:</strong> Productos con stock por debajo del mínimo requerido
								</small>
							</div>
						</div>

						<!-- Vista previa compacta -->
						<div class="col-12 mt-3" v-if="reporte_tipo">
							<div class="alert alert-light-success py-3 px-3" role="alert">
								<div class="d-flex align-items-center justify-content-between">
									<div class="d-flex align-items-center">
										<i class="fas fa-check-circle text-success mr-2"></i>
										<span class="font-weight-bold text-dark mr-3">
											<template v-if="reporte_tipo === 'SOBRANTES'">Productos Sobrantes</template>
											<template v-else-if="reporte_tipo === 'FALTANTES'">Productos Faltantes</template>
										</span>
									</div>
									<div class="d-flex align-items-center">
										<i class="fas fa-file-excel text-success mr-2"></i>
										<span class="text-dark font-weight-bold">
											Reporte_{{reporte_tipo}}_{{obtener_fecha_actual()}}.xlsx
										</span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					<i class="fas fa-times mr-2"></i>
					Cancelar
				</button>
				<button type="button" 
						class="btn btn-light-warning font-weight-bold ml-2" 
						@click="resetear_modal()"
						v-if="reporte_tipo">
					<i class="fas fa-redo mr-2"></i>
					Limpiar Selección
				</button>
				<button type="button" 
						class="btn btn-success font-weight-bold" 
						@click="generar_reporte()" 
						:disabled="!reporte_tipo"
						:class="{'btn-light-success': !reporte_tipo}">
					<i class="fas fa-file-excel mr-2"></i>
					Generar Reporte Excel
				</button>
			</div>

			<!-- Tabla oculta para generar Excel - Reportes específicos -->
			<div style="display: none!important;">
				<table class="table" id="tabla-reporte-productos" data-cols-width="15,35,20,15,12,15,20,15,20">
					<thead>
						<tr>
							<th class="text-center" data-a-h="center" data-a-wrap="true">SKU</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">PRODUCTO</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">PROVEEDOR</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">ALMACÉN</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">EXISTENCIAS</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">PRECIO VENTA</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">CATEGORÍA</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">TIPO PRODUCTO</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">STOCK ACTUAL</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">STOCK MÍNIMO</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">STOCK MÁXIMO</th>
							<th class="text-center" data-a-h="center" data-a-wrap="true">ESTADO STOCK</th>
						</tr>
					</thead>
					<tbody>
						<template v-if="productos_excel && productos_excel.length > 0">
							<tr v-for="(producto, index) in productos_excel" :key="'excel-' + index">
								<td class="text-center" data-a-wrap="true">{{producto.SKU || 'N/A'}}</td>
								<td class="text-left" data-a-wrap="true">{{producto.NOMBRE || 'Sin nombre'}}</td>
								<td class="text-left" data-a-wrap="true">{{producto.PROVEEDOR_NOMBRE || 'Sin proveedor'}}</td>
								<td class="text-left" data-a-wrap="true">{{producto.ALMACEN_NOMBRE || 'Sin almacén'}}</td>
								<td class="text-center" data-t="n">{{parseFloat(producto.STOCK_ACTUAL || 0).toFixed(2)}}</td>
								<td class="text-right" data-t="n" data-num-fmt="$#,##0.00">{{parseFloat(producto.PRECIO_VENTA || 0).toFixed(2)}}</td>
								<td class="text-left" data-a-wrap="true">{{producto.CATEGORIA_NOMBRE || 'Sin categoría'}}</td>
								<td class="text-center" data-a-wrap="true">{{producto.TIPO_PRODUCTO || 'N/A'}}</td>
								<td class="text-center" data-a-wrap="true">{{producto.STOCK_ACTUAL || 0}}</td>
								<td class="text-center" data-a-wrap="true">{{producto.STOCK_MINIMO || 0}}</td>
								<td class="text-center" data-a-wrap="true">{{producto.STOCK_MAXIMO || 0}}</td>
								<td class="text-center" data-a-wrap="true">{{producto.ESTADO_STOCK || 'Normal'}}</td>
							</tr>
						</template>
					</tbody>
				</table>
			</div>


		</div>
	</div>
</div>
<!-- FIN: Modal de Reportes -->


<style>
	/* Estilos personalizados para el v-autocomplete del modal de entrada de stock */
	#vue-modal-entrada-stock .v-autocomplete {
		font-family: inherit !important;
	}

	#vue-modal-entrada-stock .v-input__control {
		min-height: 40px !important;
	}

	#vue-modal-entrada-stock .v-input__slot {
		background-color: #fff !important;
		border: 1px solid #d1d3e2 !important;
		border-radius: 0.42rem !important;
		box-shadow: none !important;
		min-height: 40px !important;
		padding: 0 12px !important;
	}

	#vue-modal-entrada-stock .v-input__slot:hover {
		border-color: #c1c3d1 !important;
	}

	#vue-modal-entrada-stock .v-input__slot:focus-within {
		border-color: #3699ff !important;
		box-shadow: none !important;
	}

	#vue-modal-entrada-stock .v-input__append-inner {
		margin-top: 0 !important;
		padding-top: 0 !important;
	}

	#vue-modal-entrada-stock .v-input__prepend-inner {
		margin-top: 0 !important;
		padding-top: 0 !important;
	}

	#vue-modal-entrada-stock .v-input__icon {
		color: #7e8299 !important;
	}

	#vue-modal-entrada-stock .v-select__selection {
		color: #3f4254 !important;
		font-size: 0.925rem !important;
		line-height: 1.5 !important;
	}

	#vue-modal-entrada-stock .v-label {
		color: #7e8299 !important;
		font-size: 0.925rem !important;
		font-weight: 500 !important;
	}

	#vue-modal-entrada-stock .v-label--active {
		color: #3699ff !important;
		font-size: 0.8rem !important;
		transform: translateY(-18px) scale(0.85) !important;
	}

	#vue-modal-entrada-stock .v-text-field__details {
		padding: 4px 0 0 0 !important;
		min-height: 20px !important;
	}

	#vue-modal-entrada-stock .v-messages {
		color: #f64e60 !important;
		font-size: 0.8rem !important;
	}

	/* Estilo del dropdown */
	#vue-modal-entrada-stock .v-menu__content {
		border: 1px solid #e1e5e9 !important;
		border-radius: 0.25rem !important;
		box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
		max-height: 200px !important;
		overflow-y: auto !important;
	}

	#vue-modal-entrada-stock .v-list-item {
		min-height: 32px !important;
		padding: 6px 12px !important;
		margin: 0 !important;
	}

	#vue-modal-entrada-stock .v-list-item:hover {
		background-color: #f8f9fa !important;
	}

	#vue-modal-entrada-stock .v-list-item--active {
		background-color: #e3f2fd !important;
		color: #3699ff !important;
	}

	#vue-modal-entrada-stock .v-list-item__content {
		color: #3f4254 !important;
		font-size: 0.875rem !important;
		line-height: 1.4 !important;
	}

	#vue-modal-entrada-stock .v-list {
		padding: 4px 0 !important;
	}

	#vue-modal-entrada-stock .v-list-item__title {
		font-size: 0.875rem !important;
		font-weight: 400 !important;
	}

	/* Ocultar el outline de Vuetify */
	#vue-modal-entrada-stock .v-autocomplete:focus {
		outline: none !important;
	}

	#vue-modal-entrada-stock .v-input:focus {
		outline: none !important;
	}

	/* Estilos para los v-autocomplete de filtros */
	#vue-search .v-autocomplete {
		font-family: inherit !important;
	}

	#vue-search .v-input__control {
		min-height: 40px !important;
	}

	#vue-search .v-input__slot {
		background-color: #fff !important;
		border: 1px solid #d1d3e2 !important;
		border-radius: 0.42rem !important;
		box-shadow: none !important;
		min-height: 40px !important;
		padding: 0 12px !important;
	}

	#vue-search .v-input__slot:hover {
		border-color: #c1c3d1 !important;
	}

	#vue-search .v-input__slot:focus-within {
		border-color: #3699ff !important;
		box-shadow: none !important;
	}

	#vue-search .v-input__append-inner {
		margin-top: 0 !important;
		padding-top: 0 !important;
	}

	#vue-search .v-input__prepend-inner {
		margin-top: 0 !important;
		padding-top: 0 !important;
	}

	#vue-search .v-input__icon {
		color: #7e8299 !important;
	}

	#vue-search .v-select__selection {
		color: #3f4254 !important;
		font-size: 0.925rem !important;
		line-height: 1.5 !important;
	}

	#vue-search .v-label {
		color: #7e8299 !important;
		font-size: 0.925rem !important;
		font-weight: 500 !important;
	}

	#vue-search .v-label--active {
		color: #3699ff !important;
		font-size: 0.8rem !important;
		transform: translateY(-18px) scale(0.85) !important;
	}

	#vue-search .v-text-field__details {
		padding: 4px 0 0 0 !important;
		min-height: 20px !important;
	}

	#vue-search .v-messages {
		color: #f64e60 !important;
		font-size: 0.8rem !important;
	}

	/* Estilo del dropdown de filtros */
	#vue-search .v-menu__content {
		border: 1px solid #e1e5e9 !important;
		border-radius: 0.25rem !important;
		box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
		max-height: 200px !important;
		overflow-y: auto !important;
	}

	#vue-search .v-list-item {
		min-height: 32px !important;
		padding: 6px 12px !important;
		margin: 0 !important;
	}

	#vue-search .v-list-item:hover {
		background-color: #f8f9fa !important;
	}

	#vue-search .v-list-item--active {
		background-color: #e3f2fd !important;
		color: #3699ff !important;
	}

	#vue-search .v-list-item__content {
		color: #3f4254 !important;
		font-size: 0.875rem !important;
		line-height: 1.4 !important;
	}

	#vue-search .v-list {
		padding: 4px 0 !important;
	}

	#vue-search .v-list-item__title {
		font-size: 0.875rem !important;
		font-weight: 400 !important;
	}

	/* Ocultar el outline de Vuetify */
	#vue-search .v-autocomplete:focus {
		outline: none !important;
	}

	#vue-search .v-input:focus {
		outline: none !important;
	}

	/* Estilos personalizados para el v-autocomplete de tallas en el modal de productos */
	#vue-modal-insertar-editar .v-autocomplete {
		font-family: inherit !important;
	}

	#vue-modal-insertar-editar .v-input__control {
		min-height: 40px !important;
	}

	#vue-modal-insertar-editar .v-input__slot {
		background-color: #fff !important;
		border: 1px solid #d1d3e2 !important;
		border-radius: 0.42rem !important;
		box-shadow: none !important;
		padding: 0 12px !important;
	}

	#vue-modal-insertar-editar .v-input__slot:hover {
		border-color: #bac8f3 !important;
	}

	#vue-modal-insertar-editar .v-input__slot:focus-within {
		border-color: #3699ff !important;
		box-shadow: 0 0 0 0.2rem rgba(54, 153, 255, 0.25) !important;
	}

	#vue-modal-insertar-editar .v-input__slot:focus-within:hover {
		border-color: #3699ff !important;
	}

	#vue-modal-insertar-editar .v-select__selection {
		color: #3f4254 !important;
		font-size: 0.95rem !important;
	}

	#vue-modal-insertar-editar .v-input__append-inner {
		margin-top: 8px !important;
	}

	#vue-modal-insertar-editar .v-menu__content {
		border-radius: 0.42rem !important;
		box-shadow: 0 0.5rem 1.5rem 0.5rem rgba(0, 0, 0, 0.075) !important;
		border: 1px solid #e4e6ef !important;
		max-height: 200px !important;
	}

	#vue-modal-insertar-editar .v-list-item {
		min-height: 40px !important;
		padding: 8px 16px !important;
	}

	#vue-modal-insertar-editar .v-list-item:hover {
		background-color: #f8f9fa !important;
	}

	#vue-modal-insertar-editar .v-list-item--active {
		background-color: #e1f0ff !important;
		color: #3699ff !important;
	}
</style>