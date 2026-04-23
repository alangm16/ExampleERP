<?php
	$selected_tab = $_REQUEST['operation'];
	if (!$selected_tab) {
		$selected_tab = "view_tab_usuarios";
	}
?>
<script>
    var global_selected_tab = '<?= $selected_tab ?? '' ?>';
</script>

<div class="d-flex flex-column-fluid py-0"  style="margin-top: -4vh;" >
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Profile 2-->
        <div class="d-flex flex-row">
            <!--begin::Aside-->
            <div class="flex-row-auto offcanvas-mobile w-300px w-xl-350px" style="max-height: 80vh!important;" id="vue-left-column"  id="kt_profile_aside" v-cloak>
                <!--begin::Card-->
                <div class="card card-custom" style="max-height: 35 vh!important;">
                    <!--begin::Body-->
                    <div class="card-body mt-2">
                        <!--begin::User-->
                        <div class="text-center" v-cloak>
                            <div class="symbol symbol-60 symbol-circle symbol-xl-90">
                                <div class="symbol-label" style="background-image:url('assets/media/clever/no-image.png'); background-position-y: -1px; border: 1px solid #EEF1F3;"></div>
                                <i class="symbol-badge symbol-badge-bottom bg-success" v-if="cliente.ARCHIVADO == '0'"></i>
								<i class="symbol-badge symbol-badge-bottom bg-danger" v-else></i>
                            </div>
                            <h4 class="font-weight-bold my-2">{{cliente.NOMBRE}}</h4>
							<div class="text-muted mb-2">
                            	<i class="la la-map-marker mr-2 font-size-lg"></i> 
                            	{{cliente.DIRECCION}}
                        	</div>
                            <div class="text-muted mb-2">
                            	<i class="flaticon2-new-email mr-2 font-size-lg"></i> 
                            	{{cliente.EMAIL}}
                        	</div>
                        	<div class="text-muted mb-2">
                            	<i class="flaticon2-phone mr-2 font-size-lg"></i> 
                            	{{cliente.TELEFONO_1}}
                        	</div>
                            <span class="label label-light-success label-inline font-weight-bold label-lg" v-if="cliente.ARCHIVADO == '0'">Activo</span>
							<span class="label label-light-danger label-inline font-weight-bold label-lg" v-else>Inactivo</span>
                        </div>
                        <!--end::User-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Card-->
                <div class="card card-custom mt-5" style="max-height: 45vh!important;">
				    <!--begin::Header-->
				    <div class="card-header h-auto py-4">
				        <div class="card-title">
				            <h3 class="card-label">
				            	Datos generales
				            </h3>
				        </div>
				    </div>
				    <!--end::Header-->
				    <!--begin::Body-->
				    <div class="card-body py-4" v-cloak style="">
						<div  data-scroll="true"  style="max-height: 32vh!important; overflow-x: hidden!important;">
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										RFC:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.RFC}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Razón social:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.RAZON_SOCIAL}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Banco:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.BANCO}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Número de cuenta:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.NO_CUENTA}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Clabe interbancaria:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{cliente.CLAVE_INTERBANCARIA}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
						</div>
					</div>
					<!--end::Body-->
				</div>
            </div>
            <!--end::Aside-->
            <!--begin::Content-->
            <div class="flex-row-fluid ml-lg-8">
				<div class="card card-custom gutter-b" >
					<!--begin::Header-->
					<div class="card-header card-header-tabs-line">
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
								<li class="nav-item mr-3">
									<a class="nav-link <?php if($selected_tab=='view_tab_usuarios'){echo'active';} ?>" data-toggle="tab" href="#view_tab_usuarios">
										<span class="nav-text">Usuarios</span>
									</a>
								</li>
								<li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_permiso_productos'){echo'active';} ?>" data-toggle="tab" href="#view_tab_permiso_productos">
				                        <span class="nav-text">Permiso productos</span>
				                    </a>
				                </li>
								<li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_cotizaciones'){echo'active';} ?>" data-toggle="tab" href="#view_tab_cotizaciones">
				                        <span class="nav-text">Cotizaciones</span>
				                    </a>
				                </li>
							</ul>
						</div>
					</div>
					<!--end::Header-->
					<!--begin::Body-->
					<div class="card-body px-0" >
						<div class="tab-content" style="max-height: 70vh!important;">
							<div class="tab-pane <?php if($selected_tab=='view_tab_usuarios'){echo'active';} ?>" id="view_tab_usuarios" role="tabpanel" v-cloak>
								<div class="container-fluid my-auto" v-cloak>
									<div id="vue-search-usuario" class="mb-6" >
										<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">											
											<div class="d-flex align-items-center flex-wrap mr-2">
												<div class="d-flex align-items-center">
													<div class="ml-5" style="width: 245px;">
														<div class="input-group input-group">
															<input id="busqueda" v-on:keyup.enter="buscar_usuarios()" v-model="busqueda" type="text" placeholder="Busca por nombre o puesto" class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Ingrese el nombre o puesto del usuario a buscar">
														</div>
													</div>
													<a class="btn btn-light-primary btn btn-hover-bg-default mx-3 font-weight-bold" @click="buscar_usuarios()" data-toggle="tooltip" data-placement="top" data-original-title="Filtra los resultados con los parámetros seleccionados"> Buscar </a>
													<span v-if="total_de_registros" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
														{{total_de_registros}} resultados
													</span>
													<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
														Sin resultados
													</span>
												</div>
											</div>																						
											<div class="d-flex align-items-center">
												<a @click="show_modal_insertar_usuarios()" class="btn btn-light-primary font-weight-bold btn px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar un nuevo usuario al cliente"> Agregar usuario</a>
											</div>
										</div>
									</div>
									<hr/>
									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead  class="bg-white" style="top: 95px;">
											<tr>
												<th style="width: 25%!important;">NOMBRE</th>
												<th style="width: 30%!important;">EMAIL</th>
												<th style="width: 25%!important;">TELÉFONO</th>
												<th style="width: 20%!important;">ACCIONES</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 46vh!important; max-height: 46vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
												<template v-if="usuarios.length > 0">
													<tr role="row" class="odd" v-for="usuario in usuarios">
														<td style="width: 25%!important;">
															<span style="width: 250px;">
															<div class="d-flex align-items-center">																
																<div class="ml-4">
																<div class="text-dark-75 font-weight-bold font-size-lg mb-0">{{usuario.NOMBRE}}</div>
																<a href="#" class="text-muted font-weight-bold text-hover-primary">{{usuario.PUESTO}}</a>
																</div>
															</div>
															</span>
														</td>
														<td style="width: 30%!important;">
															<div class="font-weight-bold font-size-lg"> {{usuario.EMAIL}} </div>
														</td>
														<td style="width: 25%!important;" v-if="usuario.TELEFONO_1">
															<div class="font-weight-bold font-size-lg mb-0"> {{usuario.TELEFONO_1}} </div>
														</td>
														<td style="width: 25%!important;" v-else>
															<div class="font-weight-bold font-size-lg mb-0"> {{usuario.TELEFONO_2}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
															<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
																<a class="dropdown-item" @click="show_modal_editar(usuario.ID, usuario.NOMBRE, usuario.PUESTO, usuario.EMAIL, usuario.TELEFONO_1, usuario.TELEFONO_2)">Editar</a>
																<div class="dropdown-divider"></div>
																<a class="dropdown-item" @click="restablecer_contraseña_usuario(usuario.EMAIL)">Restablecer Contraseña</a>
																<div class="dropdown-divider"></div>
																<a class="dropdown-item" @click="eliminar_usuario(usuario.ID, usuario.NOMBRE)">Eliminar</a>
															</div>
															</div>
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="4" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>									
									<div class="col-12" v-if="usuarios.length > 0">										
										<div class="d-flex justify-content-center align-items-center flex-wrap">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>												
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
									</div>
								</div>
							</div>
							<div class="tab-pane <?php if($selected_tab=='view_tab_permiso_productos'){echo'active';} ?>" id="view_tab_permiso_productos" role="tabpanel" v-cloak>
								<div class="container-fluid my-auto" v-cloak>
									<div id="vue-search-productos" class="mb-6" >
										<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">											
											<div class="d-flex align-items-center flex-wrap mr-2">
												<div class="d-flex align-items-center">
													<div class="ml-5" style="width: 245px;">
														<div class="input-group input-group">
															<input id="busqueda" v-on:keyup.enter="buscar_productos()" v-model="busqueda" type="text" placeholder="Busca por nombre o SKU" class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Ingrese el nombre o SKU del producto a buscar">
														</div>
													</div>
													<a class="btn btn-light-primary btn btn-hover-bg-default mx-3 font-weight-bold" @click="buscar_productos()" data-toggle="tooltip" data-placement="top" data-original-title="Filtra los resultados con los parámetros seleccionados"> Buscar </a>
													<span v-if="total_de_registros" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
														{{total_de_registros}} resultados
													</span>
													<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
														Sin resultados
													</span>
												</div>
											</div>																						
											<div class="d-flex align-items-center">
												<a @click="show_modal_permisos()" class="btn btn-light-primary font-weight-bold btn px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar permisos al cliente de productos"> Permisos</a>
											</div>
										</div>
									</div>
									<hr/>
									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead  class="bg-white" style="top: 100px;">
											<tr>
												<th style="width: 15%!important;">SKU</th>
												<th style="width: 20%!important;">PRODUCTO</th>
												<th style="width: 15%!important;">PROVEEDOR</th>
												<th style="width: 15%!important;">PRECIO</th>
												<th style="width: 15%!important;">COSTO</th>
												<th style="width: 20%!important;">ACCIONES</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 46vh!important; max-height: 46vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
												<template v-if="productos.length > 0">
													<tr role="row" class="odd" v-for="producto in productos" :key="producto.ID">
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg"> {{producto.SKU}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg"> {{producto.NOMBRE_PRODUCTO}} </div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{producto.ID_PROVEEDOR}} </div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{producto.PRECIO_REFERENCIA != producto.PRECIO_PERSONALIZADO && producto.PRECIO_PERSONALIZADO != null && producto.PRECIO_PERSONALIZADO != ''? producto.PRECIO_PERSONALIZADO : producto.PRECIO_REFERENCIA}} </div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{producto.COSTO_REFERENCIA}} </div>
														</td>
														<td style="width: 20%!important;">
															<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
															<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
																<a class="dropdown-item" @click="show_modal_editar_precio(producto.ID, producto.PRECIO_REFERENCIA)">Precio</a>
															</div>
															</div>
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="4" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>									
									<div class="col-12" v-if="productos.length > 0">										
										<div class="d-flex justify-content-center align-items-center flex-wrap">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>												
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
									</div>
				                </div>
				            </div>
							<div class="tab-pane <?php if($selected_tab=='view_tab_cotizaciones'){echo'active';} ?>" id="view_tab_cotizaciones" role="tabpanel" v-cloak>
								<div class="container-fluid my-auto" v-cloak>
									<div id="vue-search-cotizaciones" class="mb-6" >
										<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">											
											<div class="d-flex align-items-center flex-wrap mr-2">
												<div class="d-flex align-items-center">
													<div class="ml-5" style="width: 245px;">
														<div class="input-group input-group">
															<input id="busqueda" v-on:keyup.enter="buscar_cotizaciones()" v-model="busqueda" type="text" placeholder="Busca por folio" class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Ingrese folio de la cotización a buscar">
														</div>
													</div>
													<a class="btn btn-light-primary btn btn-hover-bg-default mx-3 font-weight-bold" @click="buscar_cotizaciones()" data-toggle="tooltip" data-placement="top" data-original-title="Filtra los resultados con los parámetros seleccionados"> Buscar </a>
													<span v-if="total_de_registros" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
														{{total_de_registros}} resultados
													</span>
													<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
														Sin resultados
													</span>
												</div>
											</div>																						
											<div class="d-flex align-items-center">
												<a @click="agregar_cotizacion()" class="btn btn-light-primary font-weight-bold btn px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agrega una nueva cotización al cliente"> Agregar cotización</a>
											</div>
										</div>
									</div>
									<hr/>
									<table id="datatable-cotizaciones" class="table table-separate  table-head-custom table-checkable">
										<thead  class="bg-white" style="top: 100px;">
											<tr>
												<th style="width: 20%!important;">FOLIO</th>
												<th style="width: 10%!important;">SUBTOTAL</th>
												<th style="width: 20%!important;">COMENTARIOS</th>
												<th style="width: 20%!important;">FECHA</th>
												<th style="width: 10%!important;">STATUS</th>
												<th style="width: 20%!important;">ACCIONES</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 46vh!important; max-height: 46vh!important;">
										<table id="datatable-cotizaciones" class="table table-separate  table-head-custom table-checkable">
												<template v-if="cotizaciones.length > 0">
													<tr role="row" class="odd" v-for="cotizacion in cotizaciones" :key="cotizacion.ID">
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg"> {{cotizacion.FOLIO_COTIZACION}} </div>
														</td>
														<td style="width: 10%!important;">
															<div class="font-weight-bold font-size-lg"> ${{cotizacion.SUBTOTAL}} </div>
														</td>
														<td style="width: 20%!important;">
															<div v-if="cotizacion.COMENTARIOS" class="font-weight-bold font-size-lg mb-0"> {{cotizacion.COMENTARIOS}} </div>
															<a v-else class="text-muted font-weight-bold text-hover-primary">- Sin comentarios -</a>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{cotizacion.FECHA_CREACION}}</div>
														</td>
														<td style="width: 10%!important;">
															<span class="label label-inline label-light-default font-weight-bold">
																{{cotizacion.STATUS}}
															</span>
														</td>
														<td style="width: 20%!important;">
															<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
															<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
																<a class="dropdown-item" @click="show_modal_ver_pdf(cotizacion.ID)">Ver cotización</a>
															</div>
															</div>
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="4" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>									
									<div class="col-12" v-if="cotizaciones.length > 0">										
										<div class="d-flex justify-content-center align-items-center flex-wrap">
											<div class="d-flex flex-wrap py-2 mr-3">
												<div class="ml-2 my-auto">
													Ver
												</div>												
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
									</div>
				                </div>
				            </div>
						</div>
					</div>
					<!--end::Body-->
				</div>

            </div>
            <!--end::Content-->
        </div>
        <!--end::Profile 2-->
    </div>
    <!--end::Container-->
	<!-- Formulario para enviar por método más seguro que permalink el id de la orden de salida a cargar -->
	<form id="form-cargar-id-cliente" method="POST" action="" style="display:none;">
	   <input type="hidden" id="id_cliente" name="id_cliente" value="">
    </form>
    <!-- Fin form -->
</div>

<!-- Start of Modal -->
<div class="modal fade" id="vue-modal-insertar-editar-usuarios">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Agregar usuario</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
            <div class="container-fluid">
                <div class="row pb-5">
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Nombre<span class="text-danger">*</span></label>
							<input type="text" v-model="nombre_usuario" maxlength="100" class="form-control" placeholder="ej. Daniel Pérez H." >
							<small class="form-text text-muted">Nombre del usuario.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Puesto<span class="text-danger">*</span></label>
							<input type="text" v-model="puesto_usuario" maxlength="100" class="form-control" placeholder="ej. Gerente de ventas">
							<small class="form-text text-muted">Puesto del usuario</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Teléfono 1<span class="text-danger">*</span></label>
							<input type="text" v-model="telefono_usuario_1" maxlength="100" class="form-control" placeholder="ej. 55 1234 5678">
							<small class="form-text text-muted">Teléfono del usuario</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Teléfono 2<span class="text-danger">*</span></label>
							<input type="text" v-model="telefono_usuario_2" maxlength="100" class="form-control" placeholder="ej. 55 1234 5678">
							<small class="form-text text-muted">Teléfono alternativo del usuario</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Email<span class="text-danger">*</span></label>
							<input type="email" v-model="email_usuario" maxlength="100" class="form-control" placeholder="ej. daniel@gmail.com.com">
							<small class="form-text text-muted">Correo electrónico del usuario.</small>
						</div>
					</div>
                </div>				
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button @click="guardar_usuario()" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="vue-modal-permisos-generales">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Permisos generales</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
            <div class="container-fluid">
                <div class="row pb-5">
					<div class="alert alert-custom alert-default w-100 text-center" role="alert">
						<div class="alert-icon d-inline-block align-middle">
							<span class="svg-icon svg-icon-primary svg-icon-xl">
								<!--begin::Svg Icon | path:assets/media/svg/icons/Tools/Compass.svg-->
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
										<rect x="0" y="0" width="24" height="24" />
										<path d="M7.07744993,12.3040451 C7.72444571,13.0716094 8.54044565,13.6920474 9.46808594,14.1079953 L5,23 L4.5,18 L7.07744993,12.3040451 Z M14.5865511,14.2597864 C15.5319561,13.9019016 16.375416,13.3366121 17.0614026,12.6194459 L19.5,18 L19,23 L14.5865511,14.2597864 Z M12,3.55271368e-14 C12.8284271,3.53749572e-14 13.5,0.671572875 13.5,1.5 L13.5,4 L10.5,4 L10.5,1.5 C10.5,0.671572875 11.1715729,3.56793164e-14 12,3.55271368e-14 Z" fill="#000000" opacity="0.3" />
										<path d="M12,10 C13.1045695,10 14,9.1045695 14,8 C14,6.8954305 13.1045695,6 12,6 C10.8954305,6 10,6.8954305 10,8 C10,9.1045695 10.8954305,10 12,10 Z M12,13 C9.23857625,13 7,10.7614237 7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 C17,10.7614237 14.7614237,13 12,13 Z" fill="#000000" fill-rule="nonzero" />
									</g>
								</svg>
								<!--end::Svg Icon-->
							</span>
						</div>
						<div class="alert-text d-inline-block align-middle ml-3">Selecciona que apartados de los productos puede ver el cliente</div>
					</div>
					<div v-for="permiso in permisos" :key="permiso.NOMBRE" class="modal-body pb-0 col-6">
                        <div class="form-group mb-0">
                            <label>{{ permiso.NOMBRE }}</label>
                            <div class="radio-inline">
                                <label class="radio">
                                    <input type="radio" :name="'radios_' + permiso.NOMBRE" value="1" v-model="permisos_values[permiso.ID]" :checked="permiso.TIENE_PERMISO === 1"/>
                                    <span></span>
                                    Si
                                </label>
                                <label class="radio">
                                    <input type="radio" :name="'radios_' + permiso.NOMBRE" value="0" v-model="permisos_values[permiso.ID]" :checked="permiso.TIENE_PERMISO === 0"/>
                                    <span></span>
                                    No
                                </label>
                            </div>
                        </div>
                    </div>
                </div>				
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_campos()">Cerrar</button>
                    <button @click="guardar_permisos()" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal-personalizar-precio" v-cloak >
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-trasladar-instancia-proceso-0">Personalizar precio</h5>
            </div>
            <div class="modal-body">
				<div class="form-group text-center"> 
					<h6 class="mb-0" v-if="precio_referencia != 0 && precio_referencia != null"> Precio normal: {{precio_referencia}}</h6> 
					<h6 class="mb-0" v-else> Precio normal: Precio no asignado</h6> 
					<label class="mb-0" v-if="precio_anterior != 0 && precio_referencia != null"> Precio especial asignado: {{precio_anterior}}</label>
					<small class="mb-0" v-else> Sin asignar precio especial </small> 
				</div>
				<div class="form-group mb-0">
					<label>Precio especial<span class="text-danger">*</span></label>
					<input type="text" v-model="precio_especial" maxlength="100" class="form-control" placeholder="ej. 123.45" >
					<small class="form-text text-muted">Asigne un precio especial.</small>
				</div>
			</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary" @click="limpiar_campos" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="validar_precio">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="imprimir-cotizacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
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

<script>
    var global_id_cliente = '<?= $_REQUEST['id_cliente'] ?? '' ?>';
</script>
