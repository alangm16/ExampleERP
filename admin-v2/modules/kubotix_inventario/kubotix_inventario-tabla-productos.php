<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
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
								<div class="col-6">
									<div class="form-group">
										<label>Elige una categoria</label> <br>
										<select @click="" id="selectCategoria" class="form-control form-control-sm form-control-solid" data-var-name="categoria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categoria" v-select2-appsearch>
											<option :value="null">Todos las categorias</option>
											<option v-for="c in todas_categorias" :value="c.ID">{{ c.NOMBRE_CORTO_CATEGORIA }} ({{ c.CLAVE_INTERNA_CATEGORIA }})</option>
										</select>
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige un almacén</label> <br>
										<select @click="" id="selectAlmacen" class="form-control form-control-sm form-control-solid" data-var-name="almacen" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" v-select2-appsearch>
											<option :value="null">Todos los almacenes</option>
											<option v-for="a in todos_almacenes" :value="a.ID">{{ a.NOMBRE_ALMACEN }} ({{ a.CLAVE }})</option>
										</select>
									</div>
								</div>
								<div class="dropdown-divider col-12 mb-6"></div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige un proveedor</label> <br>
										<select @click="" id="selectProveedor" class="form-control form-control-sm form-control-solid" data-var-name="proveedor" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor" v-select2-appsearch>
											<option :value="null">Todos los proveedores</option>
											<option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option>
										</select>
									</div>
								</div>
								<div class="col-6" v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">
									<div class="form-group">
										<label>Elige un uso</label> <br>
										<select @click="" id="selectUso" class="form-control form-control-sm form-control-solid" data-var-name="uso" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un uso" v-select2-appsearch>
											<option :value="null">Todos los usos</option>
											<option v-for="uso in lista_usos" :value="uso">{{uso}}</option>
										</select>
									</div>
								</div>
								<div class="col-6" v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">
									<div class="form-group">
										<label>Convertible:</label> <br>
										<select @click="" id="selectConvertible" class="form-control form-control-sm form-control-solid" data-var-name="convertible" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una opción" v-select2-appsearch>
											<option :value="null">Sin filtro</option>
											<option :value="1">Sí</option>
											<option :value="0">No</option>
										</select>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
				<a class="btn btn-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
					Buscar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!-- <a @click="descargar_inventario()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Elige un almacén y da clic aquí para descargar su inventario"> <i class="fas fa-download icon-sm"></i> Inventario</a> -->
			
			<a @click="show_modal_insertar()" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto"> Nuevo producto </a>
			
			<div class="dropdown ml-2">
				<button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base dropdown-toggle" type="button" id="dropdownExistenciasBajas" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-original-title="Opciones para existencias bajas">
					Opciones
				</button>
				<div class="dropdown-menu " aria-labelledby="dropdownExistenciasBajas"> 
					<a @click="descargar_inventario()" class="dropdown-item" data-toggle="tooltip" data-placement="top" data-original-title="Elige un almacén y da clic aquí para descargar su inventario">
						Descargar inventario
					</a>
					<!-- Opción para descargar en Excel -->
					<a class="dropdown-item" @click="mostrarProductosBajoUmbral" v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">
						Existencias bajas
					</a>

					<a class="dropdown-item" @click="mostrarProductosAltoUmbral" v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">
						Existencias altas
					</a>

				</div>
			</div>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--
	<a @click="mostrarProductosBajoUmbral()" class="btn btn-warning font-weight-bold btn-sm px-4 font-size-base ml-2">
        Productos bajo umbral
    </a> -->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-productos">
							<thead>
								<tr>
									<!-- <th>ID</th> -->
									<th></th>
									<th>Producto</th>
									<th>Proveedor</th>
									<th>Almacén</th>
									<th>Existencias</th>
									<th style="text-align: center;">Precio</th>
									<th>Costo</th>
									<th>Margen</th>
									<th v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">Uso</th>
									<th>Categoría</th>
									<th v-if="CONFIG && CONFIG.FEATURE_LIBROTFS === true" style="text-align: center;">Estado</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="productos.length > 0" v-for="(p, index) in productos">
									<tr role="row" class="odd" :key="p.ID + index">
										<!-- <td class="dtr-control" tabindex="0" style="">
											{{p.ID}}
										</td> -->
										<td>
											<label class="icon-arrow" v-if="(p.CARACTERISTICAS && p.CARACTERISTICAS.length > 0) || (p.CONVERTIBLE == '1' && CONFIG.CNT_GRL_PERMISO_FABRICACION)">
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
														<div class="text-dark-75 font-size-lg mb-0">{{p.NOMBRE_PRODUCTO}}</div>
														<a href="#" class="text-muted font-weight-bold text-hover-primary">{{p.SKU}}</a>
													</div>
												</div>
											</span>
										</td>
										<td>
											<div class="font-weight-bold text-muted">
												{{p.PROVEEDOR}}
											</div>
										</td>
										<td>
											<div class="font-weight-bold text-muted">
												{{p.NOMBRE_ALMACEN}}
											</div>
										</td>
										<td style="text-align: center;">
											<div class="font-weight-bolder font-size-lg mb-0">
												{{p.EXISTENCIAS | checkEmpty}}
											</div>
										</td>
										<td class="font-weight-bolder font-size-lg" style="text-align: center;">
											{{p.PRECIO_VENTA | moneda}}
										</td>
										<td style="text-align: center;">
											{{p.COSTO_COMPRA | moneda}}
										</td>
										<td style="text-align: center;">
											{{calcular_margen(p.COSTO_COMPRA, p.PRECIO_VENTA) | porcentaje}}
										</td>
										<td v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">
											<span class="label label-inline label-light-primary font-weight-bold">
												{{p.USO}}
											</span>
										</td>
										<td>
											<span class="label label-inline label-light-success font-weight-bold">
												{{p.CLAVE_INTERNA_CATEGORIA}}
											</span>
										</td>
										<td v-if="CONFIG && CONFIG.FEATURE_LIBROTFS === true" style="text-align: center;">
											<span v-if="p.AGOTADO == 1 || p.AGOTADO === 1 || p.AGOTADO == '1' || p.AGOTADO === '1'" class="label label-inline label-light-warning font-weight-bold">
												Agotado
											</span>
											<span v-else class="label label-inline label-light-success font-weight-bold">
												Disponible
											</span>
										</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_detalles_producto(p.ID, 'view_tab_analisis')">Perfil</a>
													<a class="dropdown-item" @click="show_modal_entrada_mercancia(p.ID, p.SKU, p.NOMBRE_PRODUCTO)">Entrada</a>
													<a class="dropdown-item" @click="show_modal_merma(p.ID, p.ID_ALMACEN, p.SKU, p.NOMBRE_PRODUCTO)" v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION && p.ID_ALMACEN">Merma</a>
													<a class="dropdown-item" v-if="p.ID_ALMACEN && p.ID && parseInt(p.EXISTENCIAS) > 0" @click="show_modal_salida_mercancia(p.ID, p.SKU, p.NOMBRE_PRODUCTO, p.NOMBRE_ALMACEN, p.EXISTENCIAS, p.ID_ALMACEN)">Salida</a>
													<a class="dropdown-item" @click="show_modal_editar(p.ID)">Editar</a>
													<a v-if="p.CONVERTIBLE == 1 && CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION" class="dropdown-item" @click="show_modal_conversion(p.ID)">Convertir</a>
													<div class="dropdown-divider" v-if="CONFIG && CONFIG.FEATURE_LIBROTFS === true"></div>
													<a class="dropdown-item" @click="marcar_agotado_individual(p.ID)" v-if="CONFIG && CONFIG.FEATURE_LIBROTFS === true && p.AGOTADO != 1">Marcar como agotado</a>
													<a class="dropdown-item" @click="eliminar_registro(p.ID)">Eliminar</a>
												</div>
											</div>
										</td>
									</tr>
									<!-- Acordeón de características -->
									<tr v-if="p && p.mostrarCaracteristicas">
										<td :colspan="(CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION === true ? 1 : 0) + (CONFIG && CONFIG.FEATURE_LIBROTFS === true ? 1 : 0) + 10">
											<div class="bg-white p-3">
												<div class="d-flex flex-wrap">
													<div v-if="p.mostrarCaracteristicas" v-for="(carac, index) in p.CARACTERISTICAS" :key="carac && carac.CARACTERISTICA" class="mr-2 mb-1" :style="{ width: 'calc(20% - 1rem)' }">
														<strong class="text-muted" style="font-size-lg; color: #6c757d;">{{ carac && carac.CARACTERISTICA }}:</strong>
														<span class="text-dark-75" style="font-size-lg; font-weight-bold;">{{ carac && carac.DETALLE }}</span>
													</div>
													<div class="mr-2 mb-1" :style="{ width: 'calc(20% - 1rem)' }" v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">
														<strong class="text-muted" style="font-size-lg; color: #6c757d;">Convertible: </strong>
														<span v-if="p.CONVERTIBLE == 1" class="text-dark-75" style="font-size-lg; font-weight-bold;">Sí</span>
														<span v-else class="text-dark-75" style="font-size-lg; font-weight-bold;">No</span>
													</div>
													<div class="mr-2 mb-1" :style="{ width: 'calc(20% - 1rem)' }" v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">
														<strong class="text-muted" style="font-size-lg; color: #6c757d;">Unidad de medida: </strong>
														<span class="text-dark-75" style="font-size-lg; font-weight-bold;">{{p.UNIDAD_MEDIDA | checkEmpty}}</span>
													</div>
												</div>
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td :colspan="(CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION === true ? 1 : 0) + (CONFIG && CONFIG.FEATURE_LIBROTFS === true ? 1 : 0) + 10" class="text-center">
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
							<div v-if="productos.length > 0" class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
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
							<!--end:: Pagination-->
						</div>
					</div>

					<!-- Tabla oculta para generar el excel del inventario -->
					<div style="display: none!important;">
						<table class="table" id="tabla-inventario" :data-cols-width="anchoColumnas">
							<thead class="thead">
								<tr>
									<th :data-exclude="ocultarAlmacen ? 'true' : 'false'" class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ALMACEN</th>
									<th :data-exclude="ocultarProveedor ? 'true' : 'false'" class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">PROVEEDOR</th>
									<th :data-exclude="ocultarCategoria ? 'true' : 'false'" class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">CATEGORIA</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">SKU</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">PRODUCTO</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">PRECIO</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">EXISTENCIAS</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="producto in inventario">
									<td :data-exclude="ocultarAlmacen ? 'true' : 'false'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.ALMACEN ? producto.ALMACEN : '-Sin almacen-'}}
									</td>
									<td :data-exclude="ocultarProveedor ? 'true' : 'false'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.PROVEEDOR}}
									</td>
									<td :data-exclude="ocultarCategoria ? 'true' : 'false'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.CATEGORIA}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.SKU}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.NOMBRE_PRODUCTO}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{producto.PRECIO_VENTA}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n">
										{{producto.EXISTENCIAS}}
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<!-- Termina tabla oculta para generar el excel del inventario -->
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!-- Formulario para enviar por método más seguro que permalink el id de la orden de entrada a cargar -->
	<form id="form-operaciones-externas" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_producto" name="id_producto" value="">
	</form>
	<!-- Fin form -->
</div>

<div class="modal fade" id="vue-modal-insertar-editar" data-app data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-insertar-editar" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Nuevo producto</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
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
								<option v-for="proveedor in lista_proveedores" :value="proveedor.ID">
									{{ proveedor.ID}} - {{proveedor.NOMBRE }}
								</option>
							</select>
						</div>
					</div>
					<div class="col-lg-12">
						<div class="row">
							<div v-if="TIENE_PERMISO_SKU" class="col-lg-3 mt-5">
								<label>Prefijo<span class="text-danger">*</span></label>
								<input v-model="PREFIJO" :disabled="opcion === 'editar'" type="text" class="form-control" placeholder="SKU">
								<span class="form-text text-muted">Prefijo del SKU ("SKU" por defecto)</span>
							</div>
							<div :class="TIENE_PERMISO_SKU ? 'col-lg-3' : 'col-lg-4'" class="mt-5">
								<label>SKU<span class="text-danger">*</span></label>
								<input v-on:blur="valida_sku()" v-model="SKU" type="text" class="form-control" placeholder="">
								<span class="form-text text-muted" v-if="TIENE_PERMISO_SKU">Resto del SKU (se genera automático si está vacío)</span>
								<span class="form-text text-muted" v-else>Identificador único del producto</span>
							</div>
							<div :class="TIENE_PERMISO_SKU ? 'col-lg-3' : 'col-lg-4'" class="mt-5">
								<label>Nombre del producto<span class="text-danger">*</span></label>
								<input v-model="NOMBRE" type="text" class="form-control" placeholder="">
							</div>
							<div :class="TIENE_PERMISO_SKU ? 'col-lg-3' : 'col-lg-4'" class="mt-5">
								<label>Categoría<span class="text-danger">*</span></label>
								<select v-model="CATEGORIA" class="form-control">
									<option value="" selected></option>
									<option v-for="c in todas_categorias" :value="c.ID">
										{{ c.NOMBRE_CORTO_CATEGORIA }}
									</option>
								</select>
								<span class="form-text text-muted">Selecciona una categoría</span>
							</div>
						</div>
					</div>
					<div class="col-lg-12 mt-5">
						<label>Descripción</label>
						<textarea v-model="DESCRIPCION" class="form-control" id="kt_autosize_1" rows="3" spellcheck="false" data-gramm="false">
						</textarea>
					</div>
					<div class="col-lg-12 mt-5 p-0" v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">
						<div class="row d-flex align-items-center m-0 p-0">
							<div class="col-lg-4 mt-5">
								<label>Uso<span class="text-danger"></label>
								<select v-model="uso_elegido" class="form-control">
									<option :value="null" selected>Elegir uso</option>
									<option v-for="uso in lista_usos" :value="uso">
										{{ uso }}
									</option>
								</select>
								<span class="form-text text-muted">Selecciona una categoría</span>
							</div>
							<div class="col-lg-4 mt-5">
								<label>Umbral minimo<span class="text-danger"></label>
								<input v-model.number="UMBRAL" type="number" min="0" class="form-control" placeholder="Ej. 10">
								<span class="form-text text-muted">Cantidad mínima en inventario</span>
							</div>
							<div class="col-lg-4 mt-5">
								<label>Umbral máximo<span class="text-danger"></label>
								<input v-model.number="UMBRAL_MAX" type="number" min="0" class="form-control" placeholder="Ej. 10">
								<span class="form-text text-muted">Cantidad mínima en inventario</span>
							</div>
							<div class="col-4 col-lg-2 mt-10">
								<span class="switch switch-outline switch-icon switch-primary switch-sm">
									<label class="d-flex align-items-center">
										Convertible
										<input type="checkbox" class="switch-convertible" v-model="isConvertible" />
										<span class="ml-1"></span>
									</label>
								</span>
							</div>
							<div class="col-12 col-lg-3 mt-5">
								<label>Unidad de medida</label>
								<input type="text" class="form-control" placeholder="Introduzca unidad de medida" v-model="UNIDAD_MEDIDA">
							</div>
							<div class="col-8 col-lg-2 mt-5" v-show="isConvertible">
								<label>Cantidad</label>
								<input type="text" class="form-control" placeholder="Introduzca cantidad" :disabled="!isConvertible" v-model="FACTOR_CONVERSION">
							</div>
							<div class="col-12 col-lg-5 mt-5" v-show="isConvertible">
								<label>Producto derivado</label>
								<v-autocomplete
                                    v-model="ID_PRODUCTO_HIJO"
                                    :items="lista_convertible"
                                    item-text="NOMBRE_PRODUCTO"
                                    item-value="ID"
                                    outlined
                                    dense
                                    clearable
                                    placeholder="Selecciona una opción"
                                    :rules="[v => !!v || 'Seleccione un producto derivado']"
                                    no-data-text="No se encontraron resultados"
                                ></v-autocomplete>
								<!-- <select class="form-control" v-model="ID_PRODUCTO_HIJO" :disabled="!isConvertible">
									<option value="" selected disabled>Elige un producto</option>
									<option v-for="producto in lista_convertible" :value="producto.ID">
										{{ producto.SKU}} - {{producto.NOMBRE_PRODUCTO}}
									</option>
								</select> -->
							</div>
							<div class="col-lg-8 mt-4">
								<div class="form-check">
									<input class="form-check-input" type="checkbox" id="boton-check-producto-compuesto" v-model="ES_COMPUESTO">
									<label class="form-check-label" for="boton-check-producto-compuesto">¿Es un Producto Compuesto?</label>
								</div>
							</div>
							<div id="menu-producto-compuesto" class="col-lg-12 mt-3" v-if="ES_COMPUESTO">
								<div class="card p-3 ">
									<h6 class="insumos-title mt-2" id="insumos-title">Insumos</h6>

									<v-form ref="formInsumos" v-model="formInsumosValido" lazy-validation>

										<div class="form-group row mt-4">
											<div class="col-lg-4 mt-3">
												<v-autocomplete
													v-model="insumo_Seleccionado"
													:items="lista_productos"
													:item-text="obtener_nombre_insumo_sku"
													item-value="ID"
													label="Insumo *" placeholder="Buscar o seleccionar insumo"
													clearable
													no-data-text="No se encontraron insumos"
													dense
													return-object
													:attach="true"
													hide-details="auto"
													:rules="reglas_insumo" required ></v-autocomplete>
											</div>

											<div class="col-lg-4 mt-3">
												<v-text-field
													v-model.number="insumo_cantidad"
													label="Cantidad necesaria *" type="number"
													min="0"
													placeholder="Ej. 10"
													dense
													hide-details="auto" :rules="reglas_cantidad" required ></v-text-field>
											</div>

											<div class="col-lg-4 mt-3">
												<v-text-field
													v-model="insumo_unidad"
													label="Unidad de Medida *" placeholder="Ej. gr, kg, ml, unidad"
													clearable
													dense
													hide-details="auto"
													:rules="reglas_unidad" required ></v-text-field>
											</div>
										</div>

										<div class="form-group row">
											<div class="col-lg-12 mt-3">
												<button class="btn btn-primary" type="button" @click="agregar_insumo()">
													<i class="fas fa-plus"></i> Agregar Insumo
												</button>
												</div>
										</div>

									</v-form> <div class="table-responsive mt-5">
										<table class="table table-bordered">
											<thead>
												<tr>
													<th class="text-center">No.</th>
													<!-- <th>Id</th> -->
													<th>Insumo</th>
													<th class="text-center">Cantidad</th>
													<th class="text-center">Unidad</th>
													<th class="text-center">Acciones</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="(insumo, index) in lista_insumos" :key="index" v-if="insumo.ARCHIVADO == '0'">
													<td class="text-center">{{ index + 1 }}</td>
													<!-- <td>{{ insumo.ID_PRODUCTO_INSUMO }}</td> -->
													<td>{{ insumo.NOMBRE_PRODUCTO }}  -  ({{ insumo.SKU }})</td>
													<td class="text-center">{{ insumo.CANTIDAD_NECESARIA }}</td>
													<td class="text-center">{{ insumo.UNIDAD_MEDIDA }}</td>
													<td class="text-center">
														<div class="btn-group dropdown">
															<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																Opciones
															</button>
															<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
																<a class="dropdown-item" @click="eliminar_insumo(index)">Eliminar</a>
															</div>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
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



<div class="modal fade" id="vue-modal-entrada-mercancia" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-insertar-editar" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Entrada de mercancía</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row" id="form-entrada-mercancia">
					<div class="col-lg-12">
						<div class="row">
							<div class="col-lg-4">
								<label>SKU</label>
								<input v-model="SKU" type="text" class="form-control" placeholder="" disabled>
							</div>
							<div class="col-lg-8">
								<label>Nombre de producto</label>
								<input v-model="NOMBRE" type="text" class="form-control" placeholder="" disabled>
							</div>
						</div>
						<div class="row mt-10">
							<div class="col-lg-4">
								<label>Almacén<span class="text-danger">*</span></label>
								<select @change="get_existencias_actuales()" class="form-control" v-model="ALMACEN">
									<option value="" selected></option>
									<option v-for="a in todos_almacenes" :value="a.ID">
										{{ a.NOMBRE_ALMACEN }}
									</option>
								</select>
								<span class="form-text text-muted">Selecciona un almacén para la entrada de mercancía</span>
							</div>
							<div class="col-lg-8">
								<h5 v-if="EXISTENCIAS_ACTUALES" class="display-5 mt-10">
									El inventario actual es de {{EXISTENCIAS_ACTUALES}} unidades
								</h5>
							</div>
						</div>
						<div class="row mt-5">
							<div class="col-lg-4">
								<label>Cantidad que entra <span class="text-danger">*</span></label>
								<input v-model="EXISTENCIAS" id="input-cantidad-entrada" type="text" class="form-control" placeholder="">
								<span class="form-text text-muted">¿Qué cantidad se sumará al inventario?</span>
							</div>
							<div class="col-lg-4">
								<label>Precio de venta<span class="text-danger">*</span></label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">$</span>
									</div>
									<input v-model="PRECIO_VENTA" id="input-precio" @input="formato_precio_venta" type="text" class="form-control" placeholder="">
								</div>
								<span class="form-text text-muted">¿En cuánto venderás el producto?</span>
							</div>
							<div class="col-lg-4">
								<label>Costo de compra<span class="text-danger">*</span></label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">$</span>
									</div>
									<input v-model="COSTO_COMPRA" @input="formato_costo_compra" id="input-costo" type="text" class="form-control" placeholder="">
								</div>
								<span class="form-text text-muted">¿Cuánto te costó el producto?</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
				<button type="button" @click="entrada_mercancia()" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal para Merma  -->  
<div class="modal fade" id="vue-modal-merma" tabindex="-1" role="dialog" aria-labelledby="entradaMercanciaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="app-modal-merma">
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
                            <label class="font-weight-bold">SKU</label>
                            <input v-model="SKU" type="text" class="form-control bg-light" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Nombre de producto</label>
                            <input v-model="NOMBRE" type="text" class="form-control bg-light" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="font-weight-bold">Almacén*</label>
                            <small class="form-text text-muted mb-2">Selecciona un almacén para registrar la merma</small>
                            <select class="form-control" v-model="ID_ALMACEN" required>
                                <option value="" disabled selected>Seleccionar almacén</option>
                                <option v-for="almacen in todos_almacenes" :value="almacen.ID">
                                    {{ almacen.NOMBRE_ALMACEN }}
                                </option>
                            </select>
                        </div>              
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="font-weight-bold">Cantidad de merma*</label>
                            <small class="form-text text-muted mb-2">Unidades que se darán de baja</small>
                            <input type="number" class="form-control" v-model="cantidad" placeholder="Ej. 10" min="1" required>
                        </div>
                    </div>
                </div> 
                <div class="form-group">
                    <label class="font-weight-bold">Motivo de la merma*</label>
                    <small class="form-text text-muted mb-2">Describe brevemente la razón de esta merma</small>
                    <textarea 
                        class="form-control" 
                        v-model="comentarios" 
                        rows="3" 
                        placeholder="Ej: Producto dañado durante almacenamiento" 
                        required
                    ></textarea>
                </div>

                <div class="form-group">
					<div class="row">
						<div class="col-10">
							<label class="font-weight-bold">Evidencia fotográfica</label>
							<small class="form-text text-muted mb-2">Sube imágenes como evidencia (opcional)</small>
						</div>
						<div class="col-2">
							<label>
								<a class="btn btn-light-primary" @click="agregar_archivo" > + Añadir</a>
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
								<div class="dropzone-msg dz-message needsclick" >
									<h3 class="dropzone-msg-title" v-if="archivo.ID == ''">
										1 Solo archivo: xml, txt, xlsx o PDF.
									</h3> 
									<div v-else>
										<i :class="archivo.FILETYPE_ICON" class="icon-3x"> </i> <br>
										<span class="text-muted">{{identificador_extension(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)}}</span>
									</div>
									
									<span class="dropzone-msg-desc" v-if="archivo.ID == ''">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
								</div>
							</div>
						</div>
					</div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="registrar_merma" :disabled="!formValido">
                    Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para productos bajo umbral -->

<div id="vue-modal-productos-bajo-umbral" class="modal fade" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Productos con bajas existencias</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<table id="tabla-productos-bajo-umbral" class="table">
						<thead>
							<tr>
								<th>Producto</th>
								<th>Almacén</th>
								<th class="text-center">Existencias</th>
								<th class="text-center">Umbral minimo</th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="p in productos">
								<td>
									{{p.producto_nombre}}
								</td>
								<td>
									{{p.nombre_almacen}}
								</td>
								<td class="text-center">
									{{p.existencias_actuales}}
								</td>
								<td class="text-center">
									{{p.umbral_stock_min}}
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal" @click="exportar_excel">Descarga</button>
				</div>
			</div>
		</div>
	</div>



<div id="vue-modal-productos-alto-umbral" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Productos con altas existencias</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table id="tabla-productos-alto-umbral" class="table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Almacén</th>
                            <th class="text-center">Existencias</th>
                            <th class="text-center">Umbral Máximo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in productosPaginaActual">
                            <td>{{p.producto_nombre}}</td>
                            <td>{{p.nombre_almacen}}</td>
                            <td class="text-center">{{p.existencias_actuales}}</td>
                            <td class="text-center">{{p.umbral_stock_max}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <div class="mr-auto">
                    Mostrando {{inicioPagina + 1}}-{{finPagina}} de {{productos.length}} registros
                </div>
                <div id="controles-paginacion-alto-umbral">
                    <button class="btn btn-secondary mr-2" @click="paginaAnterior" :disabled="paginaActual === 1">
                        Anterior
                    </button>
                    <button class="btn btn-secondary" @click="paginaSiguiente" :disabled="paginaActual === totalPaginas">
                        Siguiente
                    </button>
                </div>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="exportar_excel_altas">Descarga</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="vue-modal-conversion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-conversion" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Conversion de producto</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row" id="form-conversion">
					<div class="col-lg-12">
						<div class="row">
							<div class="col">
								<label>Producto padre</label>
								<input v-model="NOMBRE_PRODUCTO_PADRE" type="text" class="form-control" disabled />
							</div>
							<div class="col">
								<h5 class="display-5 mt-lg-10">
									{{EXISTENCIAS ? ('El inventario actual es de ' + EXISTENCIAS + ' unidades') : 'Sin unidades por convertir'}}
								</h5>
							</div>
						</div>
						<div class="row mt-5">
							<div class="col-lg-5">
								<label>Cantidad a convertir <span class="text-danger">*</span></label>
								<input v-model="CANTIDAD" id="input-cantidad-conversion" type="number" class="form-control" min="0" :max="EXISTENCIAS" :disabled="!EXISTENCIAS || EXISTENCIAS == 0" />
								<span class="form-text text-muted">¿Qué cantidad del producto padre se convertirá?</span>
							</div>
							<div class="col d-flex align-items-center pb-1">
								<span class="form-text">Cada existencia de este producto equivale a {{parseFloat(FACTOR_CONVERSION)}} del producto hijo</span>
							</div>
						</div>
						<div class="row mt-5">
							<div class="col-6">
								<label>Producto hijo</label>
								<input type="text" class="form-control" v-model="NOMBRE_PRODUCTO_HIJO" disabled />
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
				<button type="button" @click="conversion()" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="vue-modal-salida-mercancia" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-insertar-editar" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Salida de mercancía</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row" id="form-entrada-mercancia">
					<div class="col-lg-12">
						<div class="row">
							<div class="col-lg-4">
								<label>SKU</label>
								<input v-model="SKU" type="text" class="form-control" placeholder="" disabled>
							</div>
							<div class="col-lg-8">
								<label>Nombre de producto</label>
								<input v-model="NOMBRE" type="text" class="form-control" placeholder="" disabled>
							</div>
						</div>
						<div class="row mt-10">
							<div class="col-lg-4">
								<label>Almacén</label>
								<input v-model="ALMACEN" type="text" class="form-control" placeholder="" disabled>
							</div>
							<div class="col-lg-4">
								<label>Existencias actuales</label>
								<input v-model="EXISTENCIAS_ACTUALES" type="text" class="form-control" placeholder="" disabled>
							</div>
							<div class="col-lg-4">
								<label>Cantidad que sale <span class="text-danger">*</span></label>
								<input v-model="CANTIDAD_SALIDA" type="number" class="form-control" placeholder="">
								<span class="form-text text-muted">¿Qué cantidad saldra del inventario?</span>
							</div>
						</div>
						<div class="row mt-5">
							<div class="col-12">
								<label>Comentarios</label>
								<input v-model="COMENTARIOS" type="text" class="form-control" placeholder="">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
				<button type="button" @click="guardar_salida_mercancia()" class="btn btn-primary font-weight-bold">Guardar</button>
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