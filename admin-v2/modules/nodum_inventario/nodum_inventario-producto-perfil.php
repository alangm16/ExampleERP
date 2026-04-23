<?php
	$selected_tab = $_REQUEST['operation'];
	if (!$selected_tab) {
		$selected_tab = "view_tab_precios_clientes";
	}
?>
<script>
    var global_selected_tab = '<?= $selected_tab ?? '' ?>';
</script>

<style>
	.menu-over-modal { z-index: 2000 !important; }
</style>


<div class="d-flex flex-column-fluid py-0"  style="margin-top: -4vh;" >
	<!--begin::Container-->
	<div class="container-fluid">
		<!--begin::Profile 2-->
		<div class="d-flex flex-row">
			<!--begin::Aside-->
			<div id="vue-left-column" class="card card-custom card-body offcanvas-mobile w-300px w-xl-350px flex-row-auto"  v-cloak id="kt_profile_aside" style="max-height: 80vh!important; height: 80vh!important; overflow-y:auto;">
				<!-- Start of Left Column -->
				<div class="flex-grow-1">
					<div class="symbol symbol-60 symbol-circle symbol-xl-90 d-flex justify-content-center">
						<img v-if="producto.IMAGEN" class="symbol-label"  style="background-position-y: -1px; border: 1px solid #EEF1F3;" v-bind:src="ruta_a_imagen(producto.IMAGEN)" alt="photo">
						<img v-else class="symbol-label" style="background-position-y: -1px; border: 1px solid #EEF1F3;" src="assets/media/clever/no-image.png" alt="photo">
					</div>

					<h1 class="text-dark text-center mt-3">{{ producto.NOMBRE_PRODUCTO }}</h1>

					<div class="d-flex align-self-center justify-content-center align-items-center flex-wrap" style="gap: 4px">
						<div v-for="categoria in producto.CATEGORIAS" class="label label-light-success label-inline font-weight-bold label-lg">
							{{categoria.CLAVE_INTERNA_CATEGORIA}}
						</div>
					</div>
						
					<hr/>

					<p>
						<b>SKU: </b>{{ producto.SKU }}
					</p>
					<p>
						<b>Proveedor: </b>{{ producto.ID_PROVEEDOR }}
					</p>
						
					<p v-if="producto.PRECIO_REFERENCIA === null || producto.PRECIO_REFERENCIA === ''" class="text-muted">
						No hay precio de referencia asignado
					</p>
					<p v-else>
						<b>Precio de referencia:</b> {{ producto.PRECIO_REFERENCIA | moneda }}
					</p>

					<p class="text-muted" v-if="producto.COSTO_REFERENCIA === null || producto.COSTO_REFERENCIA === ''">
						No hay precio de referencia asignado
					</p>
					<p v-else>
						<b>Costo de referencia:</b> {{ producto.COSTO_REFERENCIA | moneda }}
					</p>
					
					<hr v-if="producto.CARACTERISTICAS.length > 0" />
					
					<div v-for="c in producto.CARACTERISTICAS">
						<b v-if="c.VALOR_CARACTERISTICA != '' && c.VALOR_CARACTERISTICA != null">{{ c.CARACTERISTICA }}: </b>
						<span v-if="c.VALOR_CARACTERISTICA != '' && c.VALOR_CARACTERISTICA != null" v-html="c.VALOR_CARACTERISTICA"></span>
					</div>

					<hr/>

					<h5 v-if="producto.DESCRIPCION === null || producto.DESCRIPCION === ''" class="text-center">Descripción</h5>
					<p v-if="producto.DESCRIPCION === null || producto.DESCRIPCION === ''" class=" d-flex align-self-center justify-content-center align-items-center text-muted">Sin descripción</p>

					<div style="font-size: 1em; text-align: justify;" v-else>
						<div v-html="producto.DESCRIPCION"></div>
					</div>
					
					<hr>
				</div>

				<div class="mt-2">
					<div class="text-gray font-weight-light mb-0">
						<p class="mb-0">Fecha de creación: {{ producto.FECHA_CREACION }}</p>
						<p class="mb-0">Ultima actualización: {{ producto.FECHA_ACTUALIZACION }}</p>
					</div>
				</div>
				<div class="card-toolbar d-flex justify-content-center mt-3">
					<button @click="show_modal_editar(producto.ID)" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="right" data-original-title="Editar producto">Editar</button>
				</div>
				<!-- End of Left Column -->
			</div>
			<!--end::Aside-->

			<!--begin::Content-->
			<div class="flex-row-fluid ml-lg-8" >
				<div class="card card-custom gutter-b" >
					<!--begin::Header-->
					<div class="card-header card-header-tabs-line">
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
								<li class="nav-item mr-3">
									<a class="nav-link <?php if($selected_tab=='view_tab_precios_clientes'){echo'active';} ?>"  data-toggle="tab" href="#view_tab_precios_clientes">
										<span class="nav-text">Precios por Cliente</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<head>
						<link href="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.min.css" rel="stylesheet">
						<link href="https://cdn.jsdelivr.net/npm/@mdi/font@6.x/css/materialdesignicons.min.css" rel="stylesheet">
					</head>
					<!--end::Header-->
					<!--begin::Body-->
					<div class="card-body px-0" >
						<div class="tab-content" style="max-height: 70vh!important;">

							<div class="tab-pane <?php if($selected_tab=='view_tab_precios_clientes'){echo'active';} ?>" id="view_tab_precios_clientes" role="tabpanel">
								<div class="container-fluid my-auto" v-cloak>

									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead class="bg-white" style="top: 95px;">
											<tr>
												<th style="width: 25%!important;">NOMBRE</th>																							
												<th style="width: 30%!important;">EMAIL</th>
												<th style="width: 25%!important;">TELEFONO</th>
												<th style="width: 20%!important;">PRECIO</th>
											</tr>
										</thead>
									</table>

									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 45vh!important; max-height: 45vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
											<tbody  >	
												<template v-if="precios_cliente.length > 0">
													<tr role="row" class="odd" v-for="precio in precios_clientes_filtrados">
														<td style="width: 25%!important;">
															<p class="font-weight-bold font-size-lg">
																{{ precio.NOMBRE }}
															</p>
														</td>

														<td style="width: 30%!important;">
															{{ precio.EMAIL}}
														</td>

														<td style="width: 25%!important;">
															{{ precio.TELEFONO_1}}
														</td>
														
														<td style="width: 20%!important;">
															{{ precio.PRECIO_PERSONALIZADO}}
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>
									<!-- Start of Pagination -->
									<div class="col-12" v-if="precios_cliente.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center mt-3 flex-wrap w-100" v-show="precios_cliente.length > 0">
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
						</div>
					</div>
					<!--end::Body-->
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-insertar-editar" aria-hidden="true" data-app>
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content px-5">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Editar producto</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>

			<div class="modal-body">
				<div class="" style="min-height: fit-content;">
					<div class="card-toolbar" style="height: fit-content;">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<li class="nav-item mr-3">
								<a class="nav-link" id="tab-generales" data-toggle="tab" href="#view_tab_modal_generales">
									<span class="nav-text">Datos generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" id="tab-caracteristicas" data-toggle="tab" href="#view_tab_modal_caracteristicas">
									<span class="nav-text">Características</span>									
								</a>
							</li> 

							<li class="nav-item mr-3" v-if="CNT_GRL_PERMISO_FACTURACION">
								<a id="detalle_fiscal-tab" class="nav-link" data-toggle="tab" href="#detalle_fiscal">
									<span class="nav-text">Impuestos</span>
								</a>
							</li>
																													
						</ul>
					</div>
				</div>

				<div class="card-body px-0">
					<div class="tab-content" style="max-height: 70vh!important; overflow-y: auto;">
						<div class="tab-pane container" id="view_tab_modal_generales" role="tabpanel">
							<div class="w-100 mt-5">
								<div class="row">
									<div class="col-4" style="text-align: center;">
										<div class="image-input" id="kt_imagen_producto">
											<div class="image-input-wrapper" id="image-wrapper-producto" style="background-image: url(assets/media/clever/no-image.png); margin: auto;"></div>
											<span class="form-text text-muted">Se permiten archivos: png, jpg, jpeg.</span>
											<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambia imagen">
												<i class="fa fa-pen icon-sm text-muted"></i>
												<input type="file" name="input_imagen_producto" accept=".png, .jpg, .jpeg"/>
												<input type="hidden" name="input_imagen_producto_remove"/>
											</label>

											<span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel imagen">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
										</div>
										<div class="col-lg-12 mt-13">
											<label>Identificador externo</label>
											<input v-model="producto_datos_generales.ID_EXTERNO" type="text" class="form-control" placeholder="">
										</div>
									</div>
									<div class="col-8">
										<div class="row" id="contenedor-principal" >
											<div class="col-lg-6">
												<label>Nombre del producto<span class="text-danger">*</span></label>
												<input v-model="producto_datos_generales.NOMBRE_PRODUCTO" type="text" class="form-control" placeholder="">
											</div>
											<div class="col-lg-6">
												<label>SKU<span class="text-danger">*</span></label>
												<input @input="valida_sku()" v-model="producto_datos_generales.SKU" type="text" class="form-control" placeholder="">
												<span class="form-text text-muted">Identificador único interno del producto</span>
											</div>
											<div class="col-lg-6">
												<label>Precio de referencia</label>
												<input v-model="producto_datos_generales.PRECIO_REFERENCIA" type="text" class="form-control" placeholder="">
											</div>
											<div class="col-lg-6">
												<label>Costo de referencia</label>
												<input v-model="producto_datos_generales.COSTO_REFERENCIA" type="text" class="form-control" placeholder="">
											</div>
											<div class="col-lg-6 mt-5">
												<label>Proveedor</label>
												<input v-model="producto_datos_generales.ID_PROVEEDOR" type="text" class="form-control" placeholder="">
											</div>
											<div class="col-lg-6 mt-5">
												<label>Descripción</label>
												<textarea v-model="producto_datos_generales.DESCRIPCION" class="form-control" id="kt_autosize_1" rows="3" spellcheck="false" data-gramm="false"></textarea>
											</div>
																																
											
											
										</div>
									</div>																								                              
								</div>
								<div class="row mt-5">
									<div class="col-4" v-for="(item_categoria, index) in producto_categorias" :key="index" v-if="item_categoria.OPERACION != 'ELIMINAR'">
										<div class="row" > 
											<div class="col-2 d-flex"> <!-- Columna para el botón -->
												<a class="btn btn-danger mt-auto text-center" @click="quitar_categoria(index)"> <!-- Ajusta la clase de margen para que se vea bien -->
													<i class="far fa-trash-alt icon-nm"></i>
												</a>
											</div>
											<div class="col-10"> <!-- Columna para el select -->
												<label>Categoría<span class="text-danger">*</span></label>
												<select v-model="item_categoria.ID_CATEGORIA" class="form-control">
													<option value="" selected disabled>Elige una categoría</option>
													<option v-for="categoria in catalogo_categorias" :value="categoria.ID"  :disabled="producto_categorias.some(catego => catego.ID_CATEGORIA === categoria.ID && catego.OPERACION != 'ELIMINAR')">
														{{ categoria.NOMBRE_CORTO_CATEGORIA }}
													</option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-12 mt-5 text-center">
										<button type="button" class="btn btn-light-primary text-center" @click="agregar_categoria">+ Añadir categoría</button>
									</div>
								</div>  
							</div>          
						</div>

						<div class="tab-pane" id="view_tab_modal_caracteristicas" role="tabpanel">
							<div class="row container">
								<div class="col-lg-4 mt-5" v-for="caracteristica in producto_caracteristicas">
									<label>{{ caracteristica.CARACTERISTICA }}</label>
								<input v-model="caracteristica.VALOR_CARACTERISTICA" type="text" class="form-control" placeholder="">
							</div>
							</div>          
						</div>
						
						

						<div class="tab-pane" id="detalle_fiscal" role="tabpanel" v-show="CNT_GRL_PERMISO_FACTURACION">
							<div data-scroll="true" style="height: 55vh!important; max-height: 55vh!important;">
								<div class="row" v-cloak>
									<div class="modal-body">
										<div class="form-group row">
											<div class="col-lg-12">
												<div class="row">
													<div class="col-lg-6" id="ps-col">
														<label for="producto_servicio">Producto o servicio</label>
														<v-menu v-model="menu_abierto" :close-on-content-click="false" offset-y   attach="#ps-col"   content-class="menu-over-modal" >
															<template v-slot:activator="{ on, attrs }" class="form-control">
																<v-text-field class="v-autocomplete_modal" v-model="busqueda_producto_servicio" outlined dense clearable color="#53a0e4" hide-details @input="get_all_producto_servicio" @blur="() => setTimeout(this.producto_fue_seleccionado, 120)" placeholder="Escribe al menos 4 caracteres" v-bind="attrs" v-on="on"></v-text-field>
															</template>
															<v-list style="max-height: 200px; overflow-y: auto;">
																<v-list-item v-for="producto in todos_producto_servicio" :key="producto.CLAVE" @click="seleccionar_producto_servicio(producto)">
																	<v-list-item-title>{{ producto.DESCRIPCION }}</v-list-item-title>
																</v-list-item>
															</v-list>
														</v-menu>
													</div>

													<div class="col-lg-6" id="um-col">
														<label>
															Unidad de medida
														</label>
														<v-autocomplete   class="v-autocomplete_modal" v-model="unidad_medida" :items="todos_unidad_producto" item-text="NOMBRE" item-value="CLAVE" outlined no-data-text="Sin datos" dense clearable no-data-text="No se encontraron resultados" hide-details  :menu-props="{ attach: '#um-col', contentClass: 'menu-over-modal', offsetY: true ,nudgeBottom:40 ,nudgeRight:12}">
														</v-autocomplete>
													</div>

													<div class="col-lg-6" id ="oi-col"> 
														<label>
															Objeto de impuesto
														</label>
														<v-autocomplete class="v-autocomplete_modal" v-model="objeto_impuesto" :items="todos_objeto_impuesto" item-text="DESCRIPCION" item-value="CLAVE" outlined dense clearable no-data-text="No se encontraron resultados" hide-details     :menu-props="{attach: '#oi-col', contentClass: 'menu-over-modal', offsetY: true ,nudgeBottom:40 ,nudgeRight:12}">
														</v-autocomplete>
													</div>

													<transition name="transicion_fade" mode="out-in">
														<div class="col-lg-12" v-if="objeto_impuesto == '02'" v-cloak>
															<label for="seleccionar_almacen">Almacén para aplicar impuestos:</label>
															<div class="row">
																<div class="col-12">
																	<div class="row">
																		<div class="col-3">
																			<div class="d-flex align-items-center">
																				<div class="mr-2">
																					<span class="switch switch-outline switch-icon switch-primary switch-sm">
																						<label>
																							<input type="checkbox" v-model="select_todos_almacenes" name="select_todos_almacenes" id="select_todos_almacenes" @change="activar_todos_almacenes">
																							<span></span>
																						</label>
																					</span>
																				</div>
																				<div>
																					<label class="col-form-label">Todos los almacenes</label>
																				</div>
																			</div>
																		</div>
																		<div class="col-3" v-for="(almacen, index) in todos_almacenes" :key="almacen.NOMBRE_ALMACEN">
																			<div class="d-flex align-items-center">
																				<div class="mr-2">
																					<span class="switch switch-outline switch-icon switch-primary switch-sm">
																						<label>
																							<input type="checkbox" :disabled="select_todos_almacenes" :value="almacen.NOMBRE_ALMACEN" v-model="almacenes_impuestos_select" @change="actualizar_almacenes_seleccionados(almacen.NOMBRE_ALMACEN, almacen.ID)" class="switch-vista">
																							<span></span>
																						</label>
																					</span>
																				</div>
																				<div>
																					<label class="col-form-label">{{almacen.NOMBRE_ALMACEN}}</label>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</transition>
													<div class="col-lg-12 pb-0" v-if="objeto_impuesto == '02'">
														<transition-group name="transicion_desvanecer" tag="div">
															<div class="row" v-for="(almacen, index) in impuestos_aplicados" v-if="almacen.ARCHIVADO == '0'" :key="'ALMACEN_' + index">
																<div class="row d-flex align-items-center col-12 py-0">
																	<!--begin::Bullet-->
																	<span class="bullet bullet-bar bg-primary align-self-stretch"></span>
																	<!--end::Bullet-->
																	<!--begin::Text-->
																	<div class="d-flex flex-column flex-grow-1 ml-2">
																		<a href="#" class="text-dark-75 text-hover-primary font-weight-bold font-size-lg my-2" v-if="select_todos_almacenes">Impuestos del productos para todos los almacenes:</a>
																		<a href="#" class="text-dark-75 text-hover-primary font-weight-bold font-size-lg my-2" v-else>Impuestos del productos para el almacén {{ almacen.ALMACEN }}:</a>
																	</div>
																	<!--end::Text-->
																</div>
																<div class="row col-12 py-0" v-for="(impuesto, index2) in almacen.IMPUESTOS" :key="'ALMACEN_IMPUESTO_' + index2">
																	<div class="col-6 d-flex justify-content-center">
																		<div class="form-group m-1">
																			<label class="col-form-label px-2 font-weight-bold">{{impuesto.IMPUESTO}}</label>
																			<div class="">
																				<span class="switch switch-sm switch-outline switch-icon switch-primary">
																					<label>
																					<input type="checkbox" :checked="impuesto.SELECTED" @change="actualizar_impuesto(index, index2)" modulo="2" vista="5" name="select" class="switch-vista">
																					<span></span>
																					</label>
																				</span>
																			</div>
																		</div>
																	</div>
																	<div class="col-6" v-if="impuesto.SELECTED && impuesto.IMPUESTO == 'IVA'">
																		<div class="form-group">
																			<label class="text-center d-block font-weight-bold">Tipo factor</label>
																			<div class="checkbox-inline d-flex justify-content-center">
																				<label class="checkbox" v-for="(tipo, index3) in todos_tipo_factor" :key="'TIPO_FACTOR_' + index3">
																					<input type="radio" v-model="impuesto.TIPO_FACTOR" :value="tipo.CLAVE" :name="'TIPO_FACTOR_' + index + '_' + index2" @change="actualizar_tipo_factor(index, index2)">
																					<span></span>
																					{{tipo.CLAVE}}
																				</label>
																				
																			</div>
																		</div>
																		<div class="col-12 d-flex justify-content-center justify-items-center align-items-center py-0" v-if="impuesto.TIPO_FACTOR == 'Tasa'">
																			<div class="form-group col-8 py-0">
																				<v-autocomplete class="v-autocomplete_modal_impuestos" v-model="impuesto.TASA_CUOTA_SELECTED" :items="impuesto.TASAS_CUOTAS" item-text="VALOR_MAXIMO" item-value="VALOR_MAXIMO" outlined dense clearable no-data-text="No se encontraron resultados" hide-details label="Selecciona un valor" :disabled="!impuesto.SELECTED" @change="actualizar_id_por_tasa(index, index2)">
																				</v-autocomplete>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</transition-group>
													</div>
												</div>
											</div>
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




<script>
    var global_id_producto = '<?= $_REQUEST['id_producto'] ?? '' ?>';
</script>