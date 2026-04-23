<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Artículos</h6>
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
			
			<a @click="show_modal_insertar()" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto"> Nuevo artículo</a>
			<a @click="descargar_inventario()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto">Descargar inventario</a>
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
									<th>Artículo</th>
									<th>Existencias</th>
									<th>Costo</th>
									<th>Categoría</th>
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
										<td style="text-align: center;">
											<div v-if="Number(p.UMBRAL_STOCK_MIN) == 0 && Number(p.UMBRAL_STOCK_MAX) == 0" class="font-weight-bolder font-size-lg mb-0">
												{{p.EXISTENCIAS | checkEmpty}}
											</div>
											<div v-else-if="Number(p.UMBRAL_STOCK_MAX) != 0 && (Number(p.EXISTENCIAS) < Number(p.UMBRAL_STOCK_MIN) || Number(p.EXISTENCIAS) > Number(p.UMBRAL_STOCK_MAX))" class="label label-inline label-light-danger font-weight-bolder font-size-lg mb-0">
												{{p.EXISTENCIAS | checkEmpty}}
											</div>
											<div v-else-if="Number(p.UMBRAL_STOCK_MAX) != 0 && Number(p.EXISTENCIAS) >= Number(p.UMBRAL_STOCK_MIN) && Number(p.EXISTENCIAS) <= Number(p.UMBRAL_STOCK_MAX)" class="label label-inline label-light-success font-weight-bolder font-size-lg mb-0">
												{{p.EXISTENCIAS | checkEmpty}}
											</div>
											<div v-else class="font-weight-bolder font-size-lg mb-0">
												{{p.EXISTENCIAS | checkEmpty}}
											</div>
										</td>
										<td style="text-align: center;">
											{{p.COSTO_COMPRA | moneda}}
										</td>
										<td>
											<span class="font-weight-bold">
												{{p.NOMBRE_CORTO_CATEGORIA | checkEmpty}}
											</span>
										</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_detalles_producto(p.ID, 'view_tab_almacenes')">Perfil</a>
													<a class="dropdown-item" @click="show_modal_entrada_mercancia(p.ID, p.SKU, p.NOMBRE_PRODUCTO)">Entrada</a>
													<a class="dropdown-item" v-if="p.ID_ALMACEN && p.ID && parseInt(p.EXISTENCIAS) > 0" @click="show_modal_salida_mercancia(p.ID, p.SKU, p.NOMBRE_PRODUCTO, p.NOMBRE_ALMACEN, p.EXISTENCIAS, p.ID_ALMACEN)">Consumo (Salida)</a>
													<a class="dropdown-item" @click="show_modal_editar(p.ID)">Editar</a>
												</div>
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="8" class="text-center">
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
									<th :data-exclude="ocultarCategoria ? 'true' : 'false'" class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">CATEGORIA</th>
									<th :data-exclude="ocultarAlmacen ? 'true' : 'false'" class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ALMACEN</th>
									<th :data-exclude="ocultarProveedor ? 'true' : 'false'" class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">PROVEEDOR</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">SKU</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">PRODUCTO</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">COSTO</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">EXISTENCIAS</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="producto in inventario">
									<td :data-exclude="ocultarCategoria ? 'true' : 'false'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.CATEGORIA}}
									</td>
									<td :data-exclude="ocultarAlmacen ? 'true' : 'false'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.ALMACEN ? producto.ALMACEN : '-Sin almacen-'}}
									</td>
									<td :data-exclude="ocultarProveedor ? 'true' : 'false'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.PROVEEDOR}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.SKU}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{producto.NOMBRE_PRODUCTO}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{producto.COSTO_COMPRA}}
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
						
					</div>
					<div class="col-lg-12">
						<div class="row">
							<div class="col-lg-4 mt-5">
								<label>SKU<span class="text-danger">*</span></label>
								<input v-on:blur="valida_sku()" v-model="SKU" type="text" class="form-control" placeholder="">
								<span class="form-text text-muted">Identificador único interno del producto</span>
							</div>
							<div class="col-lg-4 mt-5">
								<label>Nombre del artículo<span class="text-danger">*</span></label>
								<input v-model="NOMBRE" type="text" class="form-control" placeholder="">
								<!-- <span class="form-text text-muted">Please enter your full name</span> -->
							</div>
							<div class="col-lg-4 mt-5">
								<label>Categoría<span class="text-danger">*</span></label>
								<select v-model="CATEGORIA" class="form-control">
									<option value="" selected disabled>Elige una categoria</option>
									<option v-for="c in todas_categorias" :value="c.ID">
										{{ c.NOMBRE_CORTO_CATEGORIA }}
									</option>
								</select>
								<span class="form-text text-muted">Selecciona una categoría</span>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-4 mt-5">
								<label>Proveedor<span class="text-danger">*</span></label>
								<select v-model="PROVEEDOR" class="form-control">
									<option value="" selected disabled>Elige un proveedor</option>
									<option v-for="proveedor in lista_proveedores" :value="proveedor.ID">
										{{ proveedor.ID}} - {{proveedor.NOMBRE }}
									</option>
								</select>
								<span class="form-text text-muted">Selecciona un proveedor</span>
							</div>
						</div>
					</div>
					<div class="col-lg-12 mt-5">
						<label>Descripción</label>
						<textarea v-model="DESCRIPCION" class="form-control" id="kt_autosize_1" rows="3" spellcheck="false" data-gramm="false">
						</textarea>
					</div>
					<div class="col-lg-12 mt-5 p-0" v-if="CONFIG">
						<div class="row d-flex align-items-center m-0 p-0">
							<div class="col-lg-4 mt-5">
								<label>Umbral minimo<span class="text-danger">*</span></label>
								<input v-model.number="UMBRAL" type="number" min="0" class="form-control" placeholder="Ej. 10">
								<span class="form-text text-muted">Cantidad mínima en inventario</span>
							</div>
							<div class="col-lg-4 mt-5">
								<label>Umbral máximo<span class="text-danger">*</span></label>
								<input v-model.number="UMBRAL_MAX" type="number" min="0" class="form-control" placeholder="Ej. 10">
								<span class="form-text text-muted">Cantidad máxima en inventario</span>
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
				<h5 class="modal-title" id="modal-titulo">Entrada de artículo</h5>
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
								<label>Nombre de artículo</label>
								<input v-model="NOMBRE" type="text" class="form-control" placeholder="" disabled>
							</div>
						</div>
						<div class="row mt-10">
							<div class="col-lg-4">
								<label>Almacén<span class="text-danger">*</span></label>
								<select @change="get_existencias_actuales()" class="form-control" v-model="ALMACEN">
									<option value="" selected>Selecciona un almacen</option>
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
								<label>Costo de compra<span class="text-danger">*</span></label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">$</span>
									</div>
									<input v-model="COSTO_COMPRA" @input="formato_costo_compra" id="input-costo" type="text" class="form-control" placeholder="">
								</div>
								<span class="form-text text-muted">¿Cuánto costó el producto?</span>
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

<div class="modal fade" id="vue-modal-salida-mercancia" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-insertar-editar" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Salida de artículo</h5>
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
								<label>Nombre de artículo</label>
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
								<input v-model="CANTIDAD_SALIDA" type="number" class="form-control" placeholder="" min="1" :max="EXISTENCIAS_ACTUALES">
								<span class="form-text text-muted">¿Qué cantidad saldrá del inventario?</span>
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