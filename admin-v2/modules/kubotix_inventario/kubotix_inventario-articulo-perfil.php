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

<div class="d-flex flex-column-fluid py-0" style="margin-top: -4vh;">
	<!--begin::Container-->
	<div class="container-fluid">
		<!--begin::Profile 2-->
		<div class="d-flex flex-row">
			<!--begin::Aside-->
			<div id="vue-left-column"
				class="card card-custom card-body offcanvas-mobile w-300px w-xl-350px flex-row-auto" v-cloak
				id="kt_profile_aside">
				<!-- Start of Left Column -->
				<div class="flex-grow-1">
					<div class="symbol symbol-60 symbol-circle symbol-xl-90 d-flex justify-content-center">
						<img v-if="producto.IMAGEN" class="symbol-label"
							style="background-position-y: -1px; border: 1px solid #EEF1F3;"
							v-bind:src="ruta_a_imagen(producto.IMAGEN)" alt="photo">
						<img v-else class="symbol-label" style="background-position-y: -1px; border: 1px solid #EEF1F3;"
							src="assets/media/clever/no-image.png" alt="photo">
					</div>

					<h1 class="text-dark text-center mt-3">{{ producto.NOMBRE_PRODUCTO }}</h1>

					<div class="d-flex align-self-center justify-content-center align-items-center">
						<div class="font-weight-bold">{{ categoria.NOMBRE_LARGO_CATEGORIA }}</div>
					</div>

					<hr />

					<p>
						<b>SKU: </b>{{ producto.SKU }}
					</p>
					<p>
						<b>Proveedor: </b>{{ proveedor.NOMBRE }}
					</p>
					<p>
					<div class="text-center">
						<p class="font-weight-bold">
							<b>Existencias: {{ producto.EXISTENCIAS }}</b>
						</p>
						<div class="d-flex justify-content-center">
							<span class="mx-3">
								<b>Mínimo:{{ producto.UMBRAL_STOCK_MIN }}</b>
							</span>
							<span>
								<b>Máximo: {{ producto.UMBRAL_STOCK_MAX }}</b>
							</span>
						</div>
					</div>
					</p>

					<p class="text-muted" v-if="producto.COSTO_REFERENCIA === null || producto.COSTO_REFERENCIA === ''">
						No hay costo de referencia asignado
					</p>
					<p v-else>
						<b>Costo de referencia:</b> {{ producto.COSTO_REFERENCIA | moneda }}
					</p>

					<h5 class="text-center">Descripción</h5>
					<p v-if="producto.DESCRIPCION === null || producto.DESCRIPCION === ''"
						class=" d-flex align-self-center justify-content-center align-items-center text-muted">Sin
						descripción</p>

					<span style="font-size: 1em; cursor: pointer; text-align: justify;" data-container="body"
						data-toggle="popover" data-placement="right" data-html="true" title="Descripción"
						:data-content="producto.DESCRIPCION" v-else>
						<p class="overflow-hidden" style="max-height: 100px;">
							{{ producto.DESCRIPCION }}
						</p>
					</span>

					<hr>
				</div>

				<div class="mt-2">
					<div class="text-gray font-weight-light mb-0">
						<p class="mb-0">Fecha de creación: {{ producto.FECHA_CREACION }}</p>
						<p class="mb-0">Ultima actualización: {{ producto.FECHA_ACTUALIZACION }}</p>
					</div>
				</div>
				<div class="card-toolbar d-flex justify-content-center mt-3">
					<button @click="show_modal_editar()"
						class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2"
						data-toggle="tooltip" data-placement="right"
						data-original-title="Editar producto">Editar</button>
				</div>
				<!-- End of Left Column -->
			</div>
			<!--end::Aside-->

			<!--begin::Content-->
			<div class="flex-row-fluid ml-lg-8">
				<div class="card card-custom gutter-b">
					<!--begin::Header-->
					<div class="card-header card-header-tabs-line">
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x"
								role="tablist">

								<li class="nav-item mr-3">
									<a class="nav-link <?php if ($selected_tab == 'view_tab_almacenes') {
										echo 'active';
									} ?>"
										data-toggle="tab" href="#view_tab_almacenes">
										<span class="nav-text">Almacenes</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<!--end::Header-->
					<!--begin::Body-->
					<div class="card-body px-0">
						<div class="tab-content" style="max-height: 70vh!important;">

							<div class="tab-pane <?php if ($selected_tab == 'view_tab_almacenes') {
								echo 'active';
							} ?>"
								id="view_tab_almacenes" role="tabpanel">
								<div class="container-fluid my-auto" v-cloak>
									<div
										class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
										<div class="w-75">
											<div class="input-group">
												<select @click=""
													class="form-control form-control-sm form-control-solid ml-3 px-3"
													data-toggle="tooltip" data-placement="top"
													data-original-title="Selecciona un proveedor"
													data-var-name="almacen_elegido" v-select2-app-productos-almacen>
													<option :value="null">Todos los almacenes</option>
													<option v-for="almacen in lista_almacenes" :value="almacen.ID"> {{
														almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
												</select>

												<a class="btn btn-light-primary font-weight-bold font-size-base  ml-3"
													@click="buscar">Buscar</a>
											</div>
										</div>
										<div class="container w-25 text-right">
											<div class="row">
												<div class="col-12 text-dark-50 font-weight-bold">
													{{total_de_registros?? 0}} almacenes
												</div>
											</div>
										</div>
									</div>

									<hr />

									<table id="datatable-productos"
										class="table table-separate  table-head-custom table-checkable">
										<thead class="bg-white" style="top: 95px;">
											<tr>
												<th style="width: 17%!important;">NOMBRE DEL ALMACEN</th>
												<th style="width: 15%!important;">EXISTENCIAS</th>
												<th style="width: 15%!important;">COSTO</th>
											</tr>
										</thead>
									</table>

									<div class="scrollable-card-perfil-view" data-scroll="true"
										style="height: 45vh!important; max-height: 45vh!important;">
										<table id="datatable-productos"
											class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="almacenes_producto.length > 0">
													<tr role="row" class="odd" v-for="almacen in almacenes_producto">
														<td style="width: 17%!important;">
															<p class="font-weight-bold font-size-lg">
																{{ almacen.NOMBRE_ALMACEN }}
															</p>
														</td>

														<td style="width: 15%!important;">
															{{ almacen.EXISTENCIAS}}
														</td>

														<td style="width: 15%!important;">
															{{ almacen.COSTO_COMPRA | moneda }}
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
									<div class="col-12" v-if="almacenes_producto.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center mt-3 flex-wrap w-100"
											v-show="almacenes_producto.length > 0">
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
						</div>
					</div>
					<!--end::Body-->
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-editar-producto" data-backdrop="static" tabindex="-1" role="dialog"
	aria-labelledby="staticBackdrop" aria-hidden="true" data-app>
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Editar producto</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-4" style="text-align: center;">
						<div class="image-input" id="kt_imagen_producto">
							<div class="image-input-wrapper" id="image-wrapper-producto" v-if="imagen"
								:style="'background-image: url(' + ruta_a_imagen(imagen) + '); margin: auto;'"></div>
							<div class="image-input-wrapper" id="image-wrapper-producto" v-else
								style="background-image: url(assets/media/clever/no-image.png); margin: auto;"></div>
							<span class="form-text text-muted">Se permiten archivos: png, jpg, jpeg.</span>
							<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
								data-action="change" data-toggle="tooltip" title="" data-original-title="Cambia imagen">
								<i class="fa fa-pen icon-sm text-muted"></i>
								<input type="file" name="input_imagen_producto" accept=".png, .jpg, .jpeg" />
								<input type="hidden" name="input_imagen_producto_remove" />
							</label>
							<span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
								data-action="cancel" data-toggle="tooltip" title="Cancel imagen">
								<i class="ki ki-bold-close icon-xs text-muted"></i>
							</span>
						</div>
					</div>
					<div class="col-lg-8">
						<div class="row">
							<div class="col-lg-6">
								<label>Nombre del producto<span class="text-danger">*</span></label>
								<input v-model="nombre_producto" type="text" class="form-control" placeholder="">
								<span class="form-text text-muted">Nombre para identificar el producto</span>
							</div>
							<div class="col-lg-6 mt-5">
								<label>SKU<span class="text-danger">*</span></label>
								<input v-model="sku" type="text" class="form-control" placeholder="">
								<span class="form-text text-muted">Identificador único interno del producto</span>
							</div>
							<div class="col-lg-6 mt-5">
								<label>Costo referencia</label>
								<input v-model="costo_referencia" type="text" class="form-control" placeholder="">
							</div>
						</div>
					</div>
					<div class="col-lg-12 mt-5">
						<div class="row">
							<div class="col-lg-4 mt-5">
								<label>Editar Proveedor<span class="text-danger">*</span></label>
								<select @click=""
									class="form-control form-control-sm form-control-solid ml-3 px-3 bg-white"
									data-toggle="tooltip" data-placement="top"
									data-original-title="Selecciona un proveedor" v-model="proveedor">
									<option :value="null" disabled>Todos los proveedores</option>
									<option v-for="proveedor in todos_proveedores" :value="proveedor.ID"> {{
										proveedor.NOMBRE }}</option>
								</select>
							</div>
							<div class="col-lg-4 mt-5">
								<label>Editar categoria<span class="text-danger">*</span></label>
								<select @click=""
									class="form-control form-control-sm form-control-solid ml-3 px-3 bg-white"
									data-toggle="tooltip" data-placement="top"
									data-original-title="Selecciona una categoria" v-model="categoria">
									<option :value="null" disabled>Todos las categorias</option>
									<option v-for="categoria in todas_categorias" :value="categoria.ID"> {{
										categoria.NOMBRE_LARGO_CATEGORIA }}</option>
								</select>
							</div>
						</div>
					</div>
					<div class="col-lg-12 mt-5">
						<label>Descripción</label>
						<textarea v-model="descripcion" class="form-control" id="kt_autosize_1" rows="3"
							spellcheck="false" data-gramm="false">
													</textarea>
					</div>
				</div>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"
					@click="reiniciar_datos()">Cancelar</button>
				<button type="button" @click="editar()" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>

<script>
	var global_id_producto = '<?= $_POST['id_producto'] ?? '' ?>';
</script>