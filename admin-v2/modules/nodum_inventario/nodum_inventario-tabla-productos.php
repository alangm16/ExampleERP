<style>
/* Oculta la barra del editor hasta que el campo reciba foco */
.ck.ck-editor.ck-rounded-corners:not(.ck-focused) .ck-editor__top {
	opacity: 0;
	max-height: 0;
	overflow: hidden;
}

.ck.ck-editor.ck-rounded-corners .ck-editor__top {
	transition: opacity 150ms ease, max-height 150ms ease;
}

.ck.ck-editor.ck-rounded-corners.ck-focused .ck-editor__top {
	opacity: 1;
	max-height: 120px;
}

.ck.ck-editor__editable {
	min-height: 110px;
	color: #2b2b2b;
}

.caracteristica-editor em,
.caracteristica-editor i {
	font-style: italic !important;
	color: inherit !important;
}

.caracteristica-editor strong,
.caracteristica-editor b {
	font-weight: 600 !important;
	color: inherit !important;
}

.general-editor em,
.general-editor i {
	font-style: italic !important;
	color: inherit !important;
}

.general-editor strong,
.general-editor b {
	font-weight: 600 !important;
	color: inherit !important;
}

.carac-wrapper {
	display: flex;
	flex-direction: column;
}

.carac-toolbar {
	display: none;
	gap: 4px;
	margin-bottom: 6px;
}

.carac-wrapper:focus-within .carac-toolbar,
.carac-wrapper:hover .carac-toolbar {
	display: inline-flex;
}

/* Estilos para campos contenteditable que se expanden */
.general-editor,
.caracteristica-editor {
	min-height: 38px;
	max-height: none;
	overflow-y: auto;
	white-space: pre-wrap;
	word-wrap: break-word;
	overflow-wrap: break-word;
}

.general-editor {
	overflow: hidden;
}

.caracteristica-editor {
	overflow: hidden;
}
</style>

<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Productos</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Busca por sku, nombre, descripción" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"></rect>
											<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
											<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
										</g>
									</svg>
								</span>
							</span>
						</div>
					</div>					
				</div>
				<!--Filtro--> 
				<div class="ml-2 btn-group">
					<button class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-filter icon-sm"></i> Filtros
					</button>
					<div class="dropdown-menu dropdown-menu-lg" @click.stop @mousedown.stop style="min-width: 35vw;">
						<form class="px-8 py-8">
							<div class="row">

							<div class="col-6">
								<div class="form-group">
								<label>Elige un proveedor</label><br>
								<select v-model="filtro_proveedor" class="form-control form-control-sm form-control-solid" @click.stop>
									<option value="" selected>Todos los proveedores</option>
									<option v-for="proveedor in lista_proveedores" :key="proveedor.id" :value="proveedor.id">
									{{ proveedor.nombre }}
									</option>
								</select>
								</div>
							</div>

							<div class="col-6">
								<div class="form-group">
								<label>Elige un almacén</label><br>
								<select v-model="filtro_almacen" class="form-control form-control-sm form-control-solid" @click.stop>
									<option value="" selected>Todos los almacenes</option>
									<option v-for="almacen in lista_almacenes" :key="almacen.id" :value="almacen.id">
									{{ almacen.nombre }}
									</option>
								</select>
								</div>
							</div>

							<div class="dropdown-divider col-12 mb-6"></div>

							<!-- Estado -->
							<div class="col-6">
								<div class="form-group">
								<label>Elige un estado</label><br>
								<select v-model="filtro_estado" class="form-control form-control-sm form-control-solid" @click.stop>
									<option value="" selected>Todos los estados</option>
									<option value="1">Publicado</option>
									<option value="0">Oculto</option>
								</select>
								</div>
							</div>

							<!-- Checkbox -->
							<div class="col-6">
								<div class="form-group">
									<label class="d-block" style="visibility:hidden;">&nbsp;</label>

									<div class="form-control form-control-sm form-control-solid d-flex align-items-center justify-content-between"
										style="height: calc(1.5em + 1.3rem + 2px);"
										@click.stop @mousedown.stop>
									<span class="text-muted" style="font-size: .95rem;">
										Solo mostrar productos sin precio
									</span>

									<label class="cc-switch mb-0" @click.stop @mousedown.stop>
										<input type="checkbox"
											v-model="filtro_sin_precio"
											@click.stop @mousedown.stop>
										<span class="cc-slider"></span>
									</label>
									</div>
								</div>
							</div>

							</div>
						</form>
						</div>

				</div>
				<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
					Buscar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">	
			<a @click="descargar_inventario()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar todos los productos"> <i class="fas fa-download icon-sm"></i> Productos</a>	
		
			<a @click="show_modal_insertar()" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto"> Nuevo producto </a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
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
									<th>PRODUCTO</th>
									<th>PROVEEDOR</th>
									<th>ALMACÉN</th>
									<th>EXISTENCIAS</th>
									<th>PRECIO</th>
									<th>COSTO</th>
									<th>MARGEN</th>
									<th>ESTADO EN SITIO</th>
									<th>CATEGORÍAS</th>
									<th>ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="productos.length > 0">
									<tr role="row" class="odd" v-for="p in productos">										
										<td>
											<span style="width: 250px;">
												<div class="d-flex align-items-center">
													<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
														<img v-if="p.IMAGEN" v-bind:src="ruta_a_imagen(p.IMAGEN)" alt="photo">
														<img v-else src="assets/media/clever/no-image.png" alt="photo">														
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
										<td>
											<div class="font-weight-bolder font-size-lg mb-0">
												{{p.EXISTENCIAS | checkEmpty}}
											</div>
										</td>
										<td class="font-weight-bolder font-size-lg">
											{{(p.PRECIO_REFERENCIA) | global_numero_a_moneda_mxn}}
										</td>
										<td>
											{{(p.COSTO_REFERENCIA) | global_numero_a_moneda_mxn}}
										</td>
										<td>
											{{calcular_margen(p.COSTO_REFERENCIA, p.PRECIO_REFERENCIA) | porcentaje}}
										</td>
										<td>{{p.PUBLICAR == 1 ? "Publicado" :  "Oculto"}}</td>
										<td style="width:200px!important;">
											<span class="label label-inline label-light-success font-weight-bold mr-2 mt-1" v-for="categoria in p.CATEGORIAS">
												{{categoria.CLAVE_CATEGORIA}}
											</span> 
										</td>
										<td>
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_detalles_producto(p.ID, 'view_tab_precios_clientes')" >Perfil</a>
											        <a class="dropdown-item" @click="show_modal_editar(p.ID)" >Editar</a>
											        <a class="dropdown-item" @click="show_modal_asignar(p.ID, p.ID_ALMACEN)" >Precios</a>
											        <a class="dropdown-item" @click="show_modal_existencias(p.ID, p.ID_PRODUCTO_ALMACEN, 'ENTRADA')" v-if="permisos_usuario_rol && permisos_usuario_rol.CONTROL_INVENTARIO > 0">Entrada</a>
											        <div class="dropdown-divider"></div>
											        <a class="dropdown-item" @click="desactivar_registro(p.ID)">Desactivar</a>
											        <a class="dropdown-item" @click="show_modal_existencias(p.ID, p.ID_PRODUCTO_ALMACEN, 'SALIDA')" v-if="permisos_usuario_rol && permisos_usuario_rol.CONTROL_INVENTARIO > 0">Salida</a>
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
						<!--Tabla oculta para la exportacion en excel-->
						<div style="display: none!important;">
							<table class="table" id="tabla-productos" :data-cols-width="anchoColumnas"> 
								<thead>
									<tr>
										<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">NOMBRE</th>
										<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">SKU</th>
										<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">PROVEEDOR</th>
										<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ALMACÉN</th>
										<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">EXISTENCIAS</th>
										<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">PRECIO</th>
									</tr>
								</thead>
								<tbody>
									<tr role="row" class="odd" v-for="p in productos_excel">										
										<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
											{{p.NOMBRE_PRODUCTO}}
										</td>
										<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
											{{p.SKU}}
										</td>
										<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
											{{p.PROVEEDOR}}
										</td>
										<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
											{{p.NOMBRE_ALMACEN}}
										</td>
										<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n">
											{{p.EXISTENCIAS}}
										</td>
										<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
											{{p.PRECIO_REFERENCIA}}
										</td>
									</tr>
								</tbody>
							</table>
						</div>
						<!--end: Datatable-->
						<div class="col-12" v-if="productos.length > 0">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" style="width: 110px;">
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
									<a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
									</a>
									<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
									<a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
										Siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-next icon-xs"></i>
									</a>
								</div>
							</div>
							<!--end:: Pagination-->
						</div>
					</div>
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>

<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-insertar-editar" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content px-5">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Nuevo producto</h5>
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
                            <li class="nav-item mr-3">
                                <a class="nav-link" id="tab-caracteristicas" data-toggle="tab" href="#view_tab_modal_almacenes">
                                    <span class="nav-text">Almacenes</span>									
                                </a>
                            </li>   
                           <li v-if="mostrarGaleria" class="nav-item mr-3">
								<a class="nav-link" id="tab-fotos" data-toggle="tab" href="#view_tab_modal_fotos">
									<span class="nav-text">Galeria</span>									
								</a>
							</li>  
							<li v-if="mostrarSeccionesPersonalizadas && opcion === 'editar'" class="nav-item mr-3">
								<a class="nav-link" id="tab-secciones-personalidas" data-toggle="tab" href="#view_tab_modal_secciones_personalizadas">
									<span class="nav-text">Secciones personalizadas</span>									
								</a>
							</li>                                                                         
                        </ul>
                    </div>
                </div>

                <div class="card-body px-0">
                    <div class="tab-content" style="max-height: 70vh!important; overflow-y: auto;">
                        <div class="tab-pane container" id="view_tab_modal_generales" role="tabpanel">
						<div class="row mt-5">
							<div class="col-md-4">
								<!-- Imagen -->
								<div class="text-center">
									<div class="image-input" id="kt_imagen_producto">
									<div class="image-input-wrapper" id="image-wrapper-producto"
										style="background-image: url(assets/media/clever/no-image.png); margin: auto;"></div>
									<span class="form-text text-muted">Se permiten archivos: png, jpg, jpeg.</span>

									<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change"
										data-toggle="tooltip" title="Cambiar imagen">
										<i class="fa fa-pen icon-sm text-muted"></i>
										<input type="file" name="input_imagen_producto" accept=".png, .jpg, .jpeg" />
										<input type="hidden" name="input_imagen_producto_remove" />
									</label>
									<span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel"
										data-toggle="tooltip" title="Cancelar imagen">
										<i class="ki ki-bold-close icon-xs text-muted"></i>
									</span>
									</div>
								</div>

								<!-- Identificador externo -->
								 
								<div class="tab-pane" id="view_tab_modal_producto_datos_generales" role="tabpanel">
									<div class="container mt-4">
										<div class="form-group"> <label>Identificador externo</label>
										  <div class="carac-wrapper" data-id="id_externo">
										     <div class="carac-toolbar" data-for="identificador-externo">
												<button type="button" class="btn btn-xs btn-light" data-cmd="bold" title="Bold(CTRL+B)"><strong>B</strong></button>
												<button type="button" class="btn btn-xs btn-light" data-cmd="italic" title="Italic(CTRL+I)"><em>I</em></button>
                                                <button type="button" class="btn btn-xs btn-light" data-cmd="uppercase" title="Uppercase"><strong>Aa</strong></button>
                                                <button type="button" class="btn btn-xs btn-light" data-cmd="link" title="Link(CTRL+K)">🔗</button>
                                                <button type="button" class="btn btn-xs btn-light" data-cmd="bulletedList" title="Bulleted List"> ⋮ </button>
                                                <button type="button" class="btn btn-xs btn-light" data-cmd="numberedList" title="Numbered List">1.-</button>  
                                                <button type="button" class="btn btn-xs btn-light" data-cmd="undo" title="Undo(CTRL+Z)">↺</button>
                                                <button type="button" class="btn btn-xs btn-light" data-cmd="redo" title="Redo(CTRL+Y)">↻</button>
                                           </div>
                                      <div
                                          class="form-control general-editor"
                                          contenteditable="true"
                                          id="identificador-externo"
                                          data-placeholder="Identificador externo"
                                        ></div>
                                    </div>
                               </div>
                             </div>
                         </div>

								<!-- Estado -->
								<div class="form-group mt-3">
									<label>Estado <span class="text-danger">*</span></label>
									<select class="form-control" v-model="producto_datos_generales.PUBLICAR">
										<option disabled value="">Seleccionar</option>
										<option value="1">Publicar en Sitio</option>
										<option value="0">Ocultar en Sitio</option>
									</select>
								</div>

								<!-- Categorías dentro de la misma columna -->
								<div class="mt-4">
									<label v-if="producto_categorias.length > 0">Categorías</label>
									<div v-for="(item_categoria, index) in producto_categorias" :key="index"
									v-if="item_categoria.OPERACION != 'ELIMINAR'" class="mb-2">
									<div class="input-group">
										<select v-model="item_categoria.ID_CATEGORIA" class="form-control">
										<option disabled selected>Elige una categoría</option>
										<option v-for="categoria in catalogo_categorias" :value="categoria.ID"
											:disabled="producto_categorias.some(catego => catego.ID_CATEGORIA === categoria.ID && catego.OPERACION != 'ELIMINAR')">
											{{ categoria.NOMBRE_CORTO_CATEGORIA }}
										</option>
										</select>
										<div class="input-group-append">
										<button class="btn btn-danger" @click="quitar_categoria(index)">
											<i class="far fa-trash-alt"></i>
										</button>
										</div>
									</div>
									</div>

									<div class="text-right mt-2">
									<button type="button" class="btn btn-light-primary btn-sm" @click="agregar_categoria">
										+ Añadir categoría
									</button>
									</div>
								</div>

								<!-- ¿Marcar como producto agotado? -->
								<div class="form-group mt-4">
									<label>¿Marcar como producto agotado?</label>
									<div class="col-12 p-0">
										<span class="switch switch-primary">
											<label>								
												<input	
													v-model="producto_datos_generales.PRODUCTO_AGOTADO"
													type="checkbox"
													name="producto_agotado_activo"
													:true-value="1"
													:false-value="0"
												>
												<span></span>
												{{ producto_datos_generales.PRODUCTO_AGOTADO == 1 ? 'Sí, agotado' : 'No, disponible' }}
											</label>
										</span>
									</div>
								</div>

								<!-- ¿Es tarjeta de regalo? -->
								<div class="form-group mt-4">
									<label>¿Es tarjeta de regalo?</label>
									<div class="col-12 p-0">
										<span class="switch switch-primary">
											<label>								
												<input	
													v-model="producto_datos_generales.ES_TARJETA_REGALO"
													type="checkbox"
													name="es_tarjeta_regalo"
													:true-value="1"
													:false-value="0"
												>
												<span></span>
												{{ producto_datos_generales.ES_TARJETA_REGALO == 1 ? 'Sí, es tarjeta de regalo' : 'No, es producto normal' }}
											</label>
										</span>
									</div>
									<span class="form-text text-muted">Si está marcado, este producto se tratará como tarjeta de regalo al momento de la compra</span>
								</div>
							</div>

							<!-- Columna principal derecha -->
							<div class="col-md-8">
								<div class="row">
									<div class="col-md-6 form-group">
                                      <label>Nombre del producto <span class="text-danger">*</span></label>
                                   <div class="carac-wrapper" data-id="nombre_producto">
                                     <div class="carac-toolbar" data-for="nombre-producto-editor">
											<button type="button" class="btn btn-xs btn-light" data-cmd="bold" title="Bold(CTRL+B)"><strong>B</strong></button>
											<button type="button" class="btn btn-xs btn-light" data-cmd="italic" title="Italic(CTRL+I)"><em>I</em></button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="uppercase" title="Uppercase"><strong>Aa</strong></button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="link" title="Link(CTRL+K)">🔗</button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="bulletedList" title="Bulleted List"> ⋮ </button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="numberedList" title="Numbered List">1.-</button>  
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="undo" title="Undo(CTRL+Z)">↺</button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="redo" title="Redo(CTRL+Y)">↻</button>
                                   </div>
                               <div
                                 class="form-control general-editor"
                                 contenteditable="true"
                                 id="nombre-producto-editor"
                                 data-placeholder="Nombre del producto"
                               ></div>
                         </div>
                    </div>
				
									<div class="col-md-6 form-group">
									<label>SKU <span class="text-danger">*</span></label>
									<input @input="valida_sku()" v-model="producto_datos_generales.SKU" type="text" class="form-control" />
									<span class="form-text text-muted">Identificador único interno del producto</span>
									</div>

									<div class="col-md-6 form-group">
									<label>Precio de referencia</label>
									<input v-model="producto_datos_generales.PRECIO_REFERENCIA" type="number" step="0.01" class="form-control" :disabled="producto_datos_generales.ES_TARJETA_REGALO == 1" />
									<span v-if="producto_datos_generales.ES_TARJETA_REGALO == 1" class="form-text text-primary">
										<i class="fas fa-info-circle"></i> Los precios de las tarjetas de regalo son dinámicos y tienen un rango mayor a $100. No es necesario ingresar un precio fijo.
									</span>
									<span v-else class="form-text text-muted">Precio recomendado de venta al público</span>
									</div>

									<div class="col-md-6 form-group">
									<label>Costo de referencia</label>
									<input v-model="producto_datos_generales.COSTO_REFERENCIA" type="number" step="0.01" class="form-control" :disabled="producto_datos_generales.ES_TARJETA_REGALO == 1" />
									<span v-if="producto_datos_generales.ES_TARJETA_REGALO == 1" class="form-text text-primary">
										<i class="fas fa-info-circle"></i> Los costos de las tarjetas de regalo son dinámicos. No es necesario ingresar un costo fijo.
									</span>
									<span v-else class="form-text text-muted">Costo de compra recomendado</span>
									</div>

									<div class="col-md-6 form-group">
									<label>Proveedor</label>
									<input v-model="producto_datos_generales.ID_PROVEEDOR" type="text" class="form-control" />
									</div>

                                    <div class="col-md-6 form-group">
                                    <label>Descripción</label>
                                         <div class="carac-wrapper" data-id="descripcion">
                                        <div class="carac-toolbar" data-for="descripcion-editor">
											<button type="button" class="btn btn-xs btn-light" data-cmd="bold" title="Bold(CTRL+B)"><strong>B</strong></button>
											<button type="button" class="btn btn-xs btn-light" data-cmd="italic" title="Italic(CTRL+I)"><em>I</em></button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="uppercase" title="Uppercase"><strong>Aa</strong></button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="link" title="Link(CTRL+K)">🔗</button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="bulletedList" title="Bulleted List"> ⋮ </button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="numberedList" title="Numbered List">1.-</button>  
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="undo" title="Undo(CTRL+Z)">↺</button>
                                            <button type="button" class="btn btn-xs btn-light" data-cmd="redo" title="Redo(CTRL+Y)">↻</button>
                               </div>
                            <div
                               class="form-control general-editor"
                               contenteditable="true"
                               id="descripcion-editor"
                               data-placeholder="Descripción del producto"
       
                            ></div>
                       </div>
                   </div>

										<div class="col-md-6 form-group">
									<label>¿Producto restringido para venta al público?</label>
									<select v-model="producto_datos_generales.RESTRINGIDO" @change="producto_datos_generales.ES_RESTRINGIDO = producto_datos_generales.RESTRINGIDO" class="form-control">
										<option disabled selected>Seleccione una opción</option>
										<option value="SI">Sí</option>
										<option value="NO">No</option>
									</select>
									</div>

									<!-- Dimensiones físicas -->
									<div class="col-md-6 form-group">
										<label>Peso (KG)</label>
										<input v-model="producto_datos_generales.PESO_KG" type="number" step="0.001" min="0" class="form-control" :disabled="producto_datos_generales.ES_TARJETA_REGALO == 1" />
									</div>
									<div class="col-md-4 form-group">
										<label>Alto (CM)</label>
										<input v-model="producto_datos_generales.ALTO_CM" type="number" step="0.01" min="0" class="form-control" :disabled="producto_datos_generales.ES_TARJETA_REGALO == 1" />
									</div>
									<div class="col-md-4 form-group">
										<label>Ancho (CM)</label>
										<input v-model="producto_datos_generales.ANCHO_CM" type="number" step="0.01" min="0" class="form-control" :disabled="producto_datos_generales.ES_TARJETA_REGALO == 1" />
									</div>
									<div class="col-md-4 form-group">
										<label>Largo (CM)</label>
										<input v-model="producto_datos_generales.LARGO_CM" type="number" step="0.01" min="0" class="form-control" :disabled="producto_datos_generales.ES_TARJETA_REGALO == 1" />
									</div>
								</div>
							</div>
						</div>
						</div>

                        <div class="tab-pane" id="view_tab_modal_caracteristicas" role="tabpanel">
                            <div class="row container">
				              <div class="col-lg-4 mt-5" v-for="caracteristica in producto_caracteristicas" :key="caracteristica.ID_CARACTERISTICA">
					            <label>{{ caracteristica.CARACTERISTICA }}</label>
					        <div class="carac-wrapper" :data-id="caracteristica.ID_CARACTERISTICA">
						<div class="carac-toolbar" :data-for="'caracteristica-' + caracteristica.ID_CARACTERISTICA">
								<button type="button" class="btn btn-xs btn-light" data-cmd="bold" title="Bold(CTRL+B)"><strong>B</strong></button>
								<button type="button" class="btn btn-xs btn-light" data-cmd="italic" title="Italic(CTRL+I)"><em>I</em></button>
                                <button type="button" class="btn btn-xs btn-light" data-cmd="uppercase" title="Uppercase"><strong>Aa</strong></button>
                                <button type="button" class="btn btn-xs btn-light" data-cmd="link" title="Link(CTRL+K)">🔗</button>
                                <button type="button" class="btn btn-xs btn-light" data-cmd="bulletedList" title="Bulleted List"> ⋮ </button>
                                <button type="button" class="btn btn-xs btn-light" data-cmd="numberedList" title="Numbered List">1.-</button>  
                                <button type="button" class="btn btn-xs btn-light" data-cmd="undo" title="Undo(CTRL+Z)">↺</button>
                                <button type="button" class="btn btn-xs btn-light" data-cmd="redo" title="Redo(CTRL+Y)">↻</button>
						</div>
						<div
							class="form-control caracteristica-editor"
							contenteditable="true"
							:id="'caracteristica-' + caracteristica.ID_CARACTERISTICA"
							:data-placeholder="caracteristica.CARACTERISTICA"
						></div>
					</div>
				</div>
                            </div>          
                        </div>

						<div class="tab-pane" id="view_tab_modal_almacenes" role="tabpanel" style="max-height: 70vh; overflow-y: auto;">
							<div class="container">
								<div class="row">
									<div class="col">
										<label class="font-weight-normal text-muted">*Selecciona los almacenes a los que pertenecerá el producto</label>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div v-for="(almacen, index) in almacenes" :key="index" v-if="index % 2 === 0" class="d-flex align-items-center mb-1" style="gap: 8px">
											<input v-model="almacen.AGREGADO" type="checkbox" :name="almacen.NOMBRE_ALMACEN" :id="almacen.NOMBRE_ALMACEN">
											<label :for="almacen.NOMBRE_ALMACEN" class="mb-0">{{ almacen.NOMBRE_ALMACEN }}</label>
										</div>
									</div>
									<div class="col-md-6">
										<div v-for="(almacen, index) in almacenes" :key="index" v-if="index % 2 !== 0" class="d-flex align-items-center mb-1" style="gap: 8px">
											<input v-model="almacen.AGREGADO" type="checkbox" :name="almacen.NOMBRE_ALMACEN" :id="almacen.NOMBRE_ALMACEN">
											<label :for="almacen.NOMBRE_ALMACEN" class="mb-0">{{ almacen.NOMBRE_ALMACEN }}</label>
										</div>
									</div>
								</div>
							</div>
                        </div>
						<!--*****Pestana de galeria de fotos de producto*****-->
						<div class="tab-pane position-relative" id="view_tab_modal_fotos" role="tabpanel">
							<div class="container mt-1">
								<div class="d-flex justify-content-between align-items-start mb-4">
									<div>
										<!-- Botón para agregar imágenes -->
										<button class="btn btn-primary font-weight-bold btn-sm mb-2" @click="trigger_file_input">
											<i class="fa fa-plus"></i> Agregar imágenes
										</button>
									</div>
									<!-- Input oculto para subir imágenes -->
									<input type="file" ref="inputImagenes" multiple accept="image/*" style="display:none" @change="handle_files_change">
									<!-- Checkbox para seleccionar todo y boton para eliminar -->
									<div class="d-flex flex-column align-items-end">
										<div class="d-flex align-items-center mb-2">
											<input type="checkbox" id="select-all" class="form-check-input mr-2 align-middle" v-model="selectAll" @change="toggle_seleccionar_todas" :disabled="galeria_imagenes.length === 0">
											<label for="select-all" class="mb-0 align-middle">Seleccionar todo</label>
										</div>
										<button id="btn-eliminar-seleccionadas" class="btn btn-danger font-weight-bold btn-sm" v-if="imagenes_seleccionadas.length > 0" @click="eliminar_seleccionadas">
											Eliminar seleccionadas
										</button>
									</div>
								</div>
								<!-- Descripciones de funciones-->
								<div class="info-box d-flex flex-column p-3 rounded mb-3 mx-auto">
									<div class="d-flex flex-row align-items-center mb-2">
										<strong>Ordenar imágenes:</strong>&nbsp;Arrastra las imágenes usando el ícono superior.
									</div>
									<div>
									<strong>Eliminar imágenes:</strong> Marca las casillas y presiona el botón de eliminar, o usa "Seleccionar todo".
									</div>
								</div>
								<input type="file" ref="inputEditarImagen" accept="image/*" style="display:none" @change="handle_editar_imagen">
								<div class="row" id="contenedor-fotos" v-if="galeria_imagenes.length > 0">
									<!--Cards para las imagenes imágenes seleccionadas-->
									<draggable v-model="galeria_imagenes" tag="div" class="row compact-gallery" handle=".drag-handle" ghost-class="drag-ghost" chosen-class="drag-chosen" :animation="300">
										<div class="col-4 mb-3" v-for="(imagen, index) in galeria_imagenes" :key="imagen.ID || 'TEMP-' + index">
											<div class="compact-card position-relative">
												<!-- Checkbox para seleccionar imagenes -->
												<input type="checkbox" class="select-checkbox position-absolute" style="top: 8px; left: 8px; padding-right: 6px; z-index: 10;" :value="imagen" v-model="imagenes_seleccionadas" />
												<div class="compact-grip drag-handle">
													<i class="fa fa-grip-horizontal"></i>
												</div>
												<div class="compact-img-container">
													<img :src="imagen.url_completa" class="compact-img" alt="Imagen producto" />
												</div>
												<div class="compact-body">
													<!-- Nombre y posicion de las imagenes -->
													<h6 class="compact-title">{{ imagen.NOMBRE_IMAGEN || 'Sin título' }}</h6>
													<span class="custom-position-label">Posición {{ index + 1 }}</span>
												</div>
												<div class="compact-actions">
													<!-- Boton para editar imagenes -->
													<button class="btn btn-light-primary btn-sm font-weight-bold" @click="editar_imagen(imagen)">Editar</button>
												</div>
											</div>
										</div>
									</draggable>
								</div>
							</div>
						</div>

						<!-- Secciones personalizadas -->
						<div class="tab-pane" id="view_tab_modal_secciones_personalizadas" role="tabpanel" style="max-height: 70vh; overflow-y: auto;">
							<div class="container py-3">
								<div class="d-flex justify-content-between align-items-center mb-3">
									<div>
										<h5 class="mb-0">Secciones del producto</h5>
										<p class="text-muted mb-0">Gestiona el contenido personalizado de tu producto</p>
									</div>
									<a @click="PrepararModalSeccion()" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2">
										<i class="fas fa-plus icon-sm mr-2"></i> Añadir sección
									</a>
								</div>
							
								<draggable v-model="producto_secciones" @end="actualizarOrdenSecciones" tag="div" :disabled="producto_secciones.length <= 1">
									<div class="card mb-2 shadow-sm" v-for="(seccion, index) in producto_secciones" :key="seccion.ID">
										<div class="card-body d-flex align-items-start">
										<!-- Icono de arrastrar -->
										<div v-if="producto_secciones.length > 1" class="mr-3 mt-4 cursor-move" style="font-size: 20px;">⋮⋮</div>

										<!-- Imagen (opcional) -->
										<img v-if="seccion.IMAGEN_URL" :src="seccion.IMAGEN_URL" class="mr-3"
											style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;" />

										<!-- Contenido -->
										<div class="flex-grow-1">
											<h6 class="mb-1 fw-bold">{{ seccion.TITULO }}</h6>
											<p class="mb-0" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; max-width: 500px;">
											{{ seccion.DESCRIPCION }}
											</p>
										</div>

										<!-- Acciones -->
										<div class="mt-4 d-flex flex-row align-items-center">
											<button @click="PrepararModalSeccion(seccion.ID)" class="mr-3 btn btn-link btn-primary text-primary p-0" title="Editar" style="height: 40px; width: 40px;">
												<i class="fas fa-edit"></i>
											</button>
											<button @click="EliminarSeccion(seccion.ID, seccion.TITULO)" class="btn btn-link btn-primary  text-danger p-0" title="Eliminar" style="height: 40px; width: 40px;">
												<i class="fas fa-trash-alt"></i>
											</button>
										</div>
										</div>
									</div>
								</draggable>

								<!-- Custom alerts -->
								<div v-if="producto_secciones.length > 1" style="background-color: #f0f6ff; color: #0056b3; border: 1px solid #DCEBFF;" class="mt-4 d-flex flex-column p-3 rounded">
									<div class="d-flex flex-row align-items-center mb-2">
										<i class="fas fa-lightbulb mr-2" style="color: #FFD43B;"></i>
										<strong>Consejo</strong>
									</div>
									<div>
										Arrastra las secciones usando el ícono de puntos para cambiar su orden. Las secciones aparecerán en la página del producto según este orden.
									</div>
								</div>

								<div  v-if="producto_secciones.length == 0" style="background-color: #f0f6ff; color: #0056b3; border: 1px solid #DCEBFF;" class="mt-4 d-flex flex-column p-3 rounded">
									<div class="d-flex flex-row align-items-center mb-2">
										<strong>Aún no tienes secciones</strong>
									</div>
									<div>
										Comienza agregando secciones personalizadas para mostrar información adicional sobre tu producto.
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

<!-- Modal para agregar enlace dentro del contenedor Vue -->
<div class="modal fade" id="modal-agregar-enlace" tabindex="-1" role="dialog" aria-labelledby="modal-agregar-enlace-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modal-agregar-enlace-title">
                    <i class="fas fa-link mr-2"></i>Agregar enlace
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-enlace-body">
                <div class="form-group">
                    <label for="input-url-enlace" class="font-weight-bold">URL del enlace <span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        class="form-control form-control-lg" 
                        id="input-url-enlace" 
                        placeholder="https://ejemplo.com"
                    >
                    <small class="form-text text-muted mt-2">
                        <i class="fas fa-info-circle"></i> Ingresa una URL válida (debe comenzar con http:// o https://)
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cancelar
                </button>
                <button type="button" class="btn btn-primary font-weight-bold" id="btn-guardar-enlace">
                    <i class="fas fa-check mr-2"></i>Agregar enlace
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="vue-modal-administracion-secciones" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-administracion_secciones" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content px-5">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo-seccion"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"  @click="limpiar_campos()">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="modal-body">
                <div class="card-body px-0">
                    <div class="tab-content" style="max-height: 70vh!important; overflow-y: auto;">
                        <div class="container" id="info_general" role="tabpanel">
                            <div class="w-100 mt-5">
                                
                                <!-- Campo Título -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <label class="font-weight-bold">Título <span class="text-danger">*</span></label>
                                        <input 
                                            v-model="seccion_info.TITULO" 
                                            type="text" 
                                            class="form-control" 
                                            placeholder="Ingresa el título de la sección"
                                            :class="{'is-invalid': errors.titulo}"
                                        >
                                        <div v-if="errors.titulo" class="invalid-feedback">
                                            {{ errors.titulo }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Campo Descripción -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <label class="font-weight-bold">Descripción <span class="text-danger">*</span></label>
                                        <textarea 
                                            v-model="seccion_info.DESCRIPCION" 
                                            class="form-control" 
                                            rows="4" 
                                            placeholder="Describe el contenido de esta sección"
                                            :class="{'is-invalid': errors.descripcion}"
                                        ></textarea>
                                        <div v-if="errors.descripcion" class="invalid-feedback">
                                            {{ errors.descripcion }}
                                        </div>
                                        <small class="form-text text-muted">
                                            Proporciona una descripción detallada de lo que representa esta sección.
                                        </small>
                                    </div>
                                </div>

                                <!-- Campo Imagen -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <label class="font-weight-bold">Imagen (Opcional)</label>
                                        
                                        <!-- Vista previa de imagen existente (solo en modo editar) -->
                                        <div v-if="seccion_info.IMAGEN_URL && opcion === 'editar'" class="mb-3">
                                            <div class="d-flex align-items-center">
                                                <img :src="seccion_info.IMAGEN_URL" 
                                                     class="img-thumbnail" 
                                                     style="max-width: 150px; max-height: 150px; object-fit: cover;">
                                                <div class="ml-3">
                                                    <p class="mb-1"><strong>Imagen actual:</strong></p>
                                                    <p class="text-muted mb-0">{{ seccion_info.NOMBRE_IMAGEN }}</p>
                                                    <button type="button" 
                                                            @click="eliminarImagenActual" 
                                                            class="btn btn-sm btn-light-danger mt-2">
                                                        <i class="ki ki-trash"></i> Eliminar imagen
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Input para nueva imagen -->
                                        <div class="custom-file">
                                            <input 
                                                type="file" 
                                                class="custom-file-input" 
                                                id="imagen-seccion"
                                                name="input_imagen_seccion"
                                                @change="manejarCambioImagen"
                                                accept="image/*"
                                                :class="{'is-invalid': errors.imagen}"
												ref="inputImagenSeccion"
                                            >
                                            <label class="custom-file-label" for="imagen-seccion">
                                                {{ nombreArchivoSeleccionado || 'Seleccionar imagen...' }}
                                            </label>
                                            <div v-if="errors.imagen" class="invalid-feedback">
                                                {{ errors.imagen }}
                                            </div>
                                        </div>
                                        
                                        <!-- Vista previa de nueva imagen -->
                                        <div v-if="previsualizacionImagen" class="mt-3">
                                            <p class="mb-2"><strong>Vista previa:</strong></p>
                                            <img :src="previsualizacionImagen" 
                                                 class="img-thumbnail" 
                                                 style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                            <button type="button" 
                                                    @click="eliminarNuevaImagen" 
                                                    class="btn btn-sm btn-light-danger ml-2">
                                                <i class="ki ki-close"></i> Quitar
                                            </button>
                                        </div>
                                        
                                        <small class="form-text text-muted">
                                            Formatos permitidos: JPG, JPEG, PNG. Tamaño máximo: 5MB.
                                        </small>
                                    </div>
                                </div>
                            </div>          
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_campos()">Cancelar</button>
                <button type="button" @click="asignar()" class="btn btn-primary font-weight-bold" :disabled="guardando">
                    <span v-if="guardando" class="spinner-border spinner-border-sm mr-2"></span>
                    {{ guardando ? 'Guardando...' : 'Guardar' }}
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="vue-modal-asignar-precios" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-asignar-precios" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content px-5">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Asignar precios</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="modal-body">
                <div class="card-body px-0">
                    <div class="tab-content" style="max-height: 70vh!important; overflow-y: auto;">
                        <div class="container" id="info_general" role="tabpanel">
                            <div class="w-100 mt-5">                            
								<div class="col-12">
									<div class="row" id="contenedor-principal" >
										<div class="col-lg-4">
											<label>SKU</label>
											<input v-model="producto_datos_generales.SKU" type="text" class="form-control" placeholder="" disabled>                                                
										</div>
										<div class="col-lg-8">
											<label>Nombre del producto</label>
											<input v-model="producto_datos_generales.NOMBRE_PRODUCTO" type="text" class="form-control" placeholder="" disabled>
										</div>											
									</div>
								</div> 
								<template v-if="almacenes.length !== 0">
									<div class="container mt-5">
										<label>Almacén<span class="text-danger">*</span></label>
										<div class="row">
											<div class="col-md-6">				
												<select @change="cambiar_campos_precios" v-model="almacen_seleccionado" class="form-control">
													<option value="" selected disabled>Elige una almacén</option>
													<option v-for="(almacen, index) in almacenes" :value="almacen.ID">
														{{ almacen.NOMBRE_ALMACEN }}
													</option>
												</select>
											</div> 
										</div>
										<div class="row">
											<div class="col">
												<p class="font-weight-normal text-muted">Selecciona un almacén para asignar precios.</p>
											</div>
										</div>
									</div>
									<div class="container mt-5">
										<div class="row">
											<div class="col-12 col-sm-6">
												<label>Precio de venta<span class="text-danger">*</span></label>
												<input v-model="precio_referencia" type="number" step="0.01" class="form-control" placeholder="5800.00">
												<label class="font-weight-normal text-muted">¿En cuánto venderás el producto?</label>
											</div>
											<div class="col-12 col-sm-6">
												<label>Costo de compra<span class="text-danger">*</span></label>
												<input v-model="costo_referencia" type="text" class="form-control" placeholder="">
												<label class="font-weight-normal text-muted">¿Cuánto te costó el producto?</label>
											</div>
										</div>
									</div>
								</template>
								<div v-else class="row mt-5">
									<div class="col">
										<p class="font-weight-normal text-muted">Este producto no tienen ningún almacén para asignar precios.</p>
									</div>
								</div>
                            </div>          
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                <button type="button" @click="asignar()" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="vue-modal-modificacion-existencias" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-modificacion-existencias" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content px-5">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">{{operacion=="ENTRADA"? 'Entrada': 'Salida'}} de mercancía</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="modal-body">
                <div class="card-body px-0">
                    <div class="tab-content" style="max-height: 70vh!important; overflow-y: auto;">
                        <div class="container" id="info_general" role="tabpanel">
                            <div class="w-100 mt-5">                            
								<div class="col-12">
									<div class="row" id="contenedor-principal" >
										<div class="col-lg-4">
											<label>SKU</label>
											<input v-model="producto_datos_generales.SKU" type="text" class="form-control" placeholder="" disabled>                                                
										</div>
										<div class="col-lg-8">
											<label>Nombre del producto</label>
											<input v-model="producto_datos_generales.NOMBRE_PRODUCTO" type="text" class="form-control" placeholder="" disabled>
										</div>											
									</div>
								</div> 
								<template v-if="almacenes.length !== 0">
									<div class="container mt-5">
										<div class="row">
											<div class="col-md-4">				
												<label>Almacén<span class="text-danger">*</span></label>
												<select v-model="almacen_seleccionado" class="form-control">
													<option value="" selected disabled>Elige un almacén</option>
													<option v-for="(almacen, index) in almacenes" :value="almacen.ID_ALMACEN_PRODUCTO">
														{{ almacen.NOMBRE_ALMACEN }}
													</option>
												</select>
												<p class="font-weight-normal text-muted">Selecciona un almacén para la {{operacion=="ENTRADA"? 'entrada': 'salida'}} de mercancía.</p>
											</div> 
											<div class="col-md-4">
												<label for="cantidad">Existencias<span class="text-danger">*</span></label>
												<input id="cantidad" v-model.number="almacenes.find(item => item.ID_ALMACEN_PRODUCTO === almacen_seleccionado).EXISTENCIAS || {}" min="0" type="number" class="form-control" placeholder="" disabled>
												<label class="font-weight-normal text-muted">¿Qué cantidad se {{operacion=="ENTRADA"? 'sumará': 'restará'}} al inventario?</label>
											</div>
											<div class="col-md-4">
												<label for="cantidad">Cantidad que {{operacion=="ENTRADA"? 'entra': 'sale'}}<span class="text-danger">*</span></label>
												<input id="cantidad" v-model.number="cantidad" min="0" type="number" class="form-control" placeholder="">
												<label class="font-weight-normal text-muted">¿Qué cantidad se {{operacion=="ENTRADA"? 'sumará': 'restará'}} al inventario?</label>
											</div>
										</div>
										<div class="row mt-3">
											<div class="col">
												<label for="comentario">Comentario (opcional)</label>
												<textarea v-model.trim="comentario" class="form-control" id="comentario" rows="3"></textarea>
											</div>
										</div>
									</div>
								</template>
								<div v-else class="row mt-5">
									<div class="col">
										<p class="font-weight-normal text-muted">Este producto no tienen ningún almacén para la {{operacion=="ENTRADA"? 'entrada': 'salida'}} de mercancía.</p>
									</div>
								</div>
                            </div>          
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                <button type="button" @click="asignar()" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>