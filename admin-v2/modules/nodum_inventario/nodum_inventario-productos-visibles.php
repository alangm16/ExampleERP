<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Productos sitio</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Busca por sku, nombre, desc.." class="form-control">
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
				<div class="ml-2 btn-group">
                    <button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        + 
                        <i class="fas fa-filter icon-sm"></i>
                            Filtros
                    </button>   
                    <div class="dropdown-menu dropdown-menu-lg"  @click.stop="" style="min-width: 35vw;">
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
                                <!-- <div class="col-6">
                                    <div class="form-group">
                                        <label>Elige un proveedor</label> <br>
                                        <select @click="" id="selectProveedor" class="form-control form-control-sm form-control-solid" data-var-name="proveedor" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor" v-select2-appsearch>
                                            <option :value="null">Todos los proveedores</option>
                                            <option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option>
                                        </select>
                                    </div>  
                                </div> -->
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Visualizar</label> <br>
                                        <select @click="" id="selectVisualizar" class="form-control form-control-sm form-control-solid" data-var-name="visualizar" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una opcion" v-select2-appsearch>
                                            <option :value="null">Todos los productos</option>
                                            <option :value="0">Productos ocultos</option>
                                            <option :value="1">Productos visibles</option>
                                            <!-- <option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option> -->
                                        </select>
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
			<a @click="seleccionar_todo()" class="btn btn-icon btn-light-success btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona todos los productos">
				<i class="la la-list-alt"></i>
			</a>
			<a @click="deseleccionar_todo()" class="btn btn-icon btn-light-success btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="De seleccionar todos los productos">
				<i class="la la-list-ul"></i>
			</a>
			<button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona productos para desactivar" disabled v-if="produc_seleccionado == 0">Seleccionados ({{produc_seleccionado}}) </button>
			<button @click="abrir_modal_visualizar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Desactivar productos" v-else>Seleccionados ({{produc_seleccionado}}) </button>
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
									<!-- <th>ID</th> -->									
									<th style="width: 50px;"></th>
									<th style="width: 500px;">Producto</th>
									<th class="text-center">visualizacion</th>
									<th class="text-center">Categoría</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="productos.length > 0">
									<tr role="row" class="odd" v-for="producto in productos">
										<td class="d-inline" style="width: 50px;">
											<div class="d-flex align-items-center">
												<span class="bullet bullet-bar bg-primary align-self-stretch mx-3"></span>
												<label class="checkbox checkbox-lg checkbox-light-primary checkbox-inline flex-shrink-0 m-0 ">
													<input type="checkbox" v-model="producto.SELECTED" :true-value="1" :false-value="0">
													<span></span>
												</label>
											</div>
										</td>
										<td>
											<span style="width: 250px;">

												<div>
													<div class="d-flex align-items-center">
													<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">

														<img v-if="producto.IMAGEN" v-bind:src="ruta_a_imagen(producto.IMAGEN)" alt="photo">

														<img v-else src="assets/media/clever/no-image.png" alt="photo">
														
													</div>
													<div class="ml-4">
														<div class="text-dark-75 font-size-lg mb-0">{{producto.NOMBRE_PRODUCTO}}</div>
														<a href="#" class="text-muted font-weight-bold text-hover-primary">{{producto.SKU}}</a>
													</div>
												</div>
												</div>
											</span>
										</td>
										<td class="text-center">
											<div class="font-weight-bold text-muted">
												{{producto.PUBLICAR}}
											</div>
										</td>
										<td class="text-center">
											<span class="label label-inline label-light-success font-weight-bold" v-for="categoria in producto.CATEGORIAS">
												{{categoria['CLAVE_CATEGORIA']}}
											</span>
										</td>
										<td class="text-center">
											-
											<!-- <div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_detalles_producto(producto.ID, 'view_tab_analisis')" >Perfil</a>
												</div>
											</div> -->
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
						<div v-if="productos.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" style="width: 110px;" >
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
	<!-- Formulario para enviar por método más seguro que permalink el id de la orden de entrada a cargar -->
	<form id="form-operaciones-externas" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_producto" name="id_producto" value="">
	</form>
	<!-- Fin form -->
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-visualizar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Productos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="container">
					<div class="row">
						<div class="col-12 py-0">
							<div class="alert alert-secondary" role="alert">
								 Al seleccionar la ocpcion de Todos los campos, se aplicara la accion a todos los productos con los filtros seleccionados.
							</div>
						</div>
						<div class="col-12 py-0">
							<div class="form-group">
								<label>Aplicar a</label>
								<div class="radio-inline">
									<label class="radio">
										<input type="radio" name="radios2" checked="checked"  v-model="aplicar_a" value="Campos seleccionados"/>
										<span></span>
										Campos seleccionados ({{produc_seleccionado}})
									</label>
									<label class="radio">
										<input type="radio" name="radios2" v-model="aplicar_a" value="Todos los productos"/>
										<span></span>
										Todos los producto ({{total_de_resultados}})
									</label>
								</div>
								<span class="form-text text-muted">Selecciona si deseas aplicar la acción a todos los campos o solo a los seleccionados</span>
							</div>
						</div>
						<div class="col-12 py-0">
							<div class="form-group">
								<label>Ocultar o mostrar productos</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="la la-exclamation-triangle icon-lg"></i></span></div>
									<select class="form-control" id="exampleSelect1" v-model="visualizar">
										<option value="" selected="selected" disabled="disabled">Selecciona una opción</option>
										<option value="0">Ocultar productos</option>
										<option value="1">Mostrar productos</option>
									</select>
								</div>
								<span class="form-text text-muted">Selecciona si deseas ocultar o mostrar los productos seleccionados</span>
							</div>
						</div>
					</div>
				</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" @click="guardar_cambio()">Aplicar cambios</button>
            </div>
        </div>
    </div>
</div>

<?= 
// Búsqueda
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "'.$_REQUEST['b'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>
