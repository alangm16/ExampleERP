<?php
$selected_tab = $_REQUEST['operation'];
if (!$selected_tab) {
    $selected_tab = "view_tab_detalles";
}
?><script>
    var global_selected_tab = '<?= $selected_tab ?? '' ?>';
</script>


<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Detalles cuenta por cobrar</h6>
            <!-- <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold" v-cloak>
                    {{total_de_resultados}} resultados
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin resultados
                </span>
            </div> -->
        </div>
        <!-- End of Info -->
    </div>
</div>

<!-- Content -->
<div class="content flex-column-fluid pt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3" id="vue-left-column">
                <div class="card card-custom card-body " style="height: 80vh;" v-cloak>
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">
                        <h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{cuenta_por_cobrar.CODIGO_INTERNO}}</h1>
                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;">{{cuenta_por_cobrar.STATUS}}</div>
                        </div>
                        <hr>

                        <p><b>Cliente: </b>{{cuenta_por_cobrar.CLIENTE}}</p>
                        <p><b>Almacén: </b>{{cuenta_por_cobrar.ALMACEN}}</p>
                        <p><b>Tipo de pago: </b>{{cuenta_por_cobrar.TIPO_CUENTA}}</p>

                        <hr>

                        <!-- <p><b>Usuario creacion: </b>{{cuenta_por_cobrar.USUARIO_CREACION}}</p>
                        <p><b>Usuario actualizacion: </b>{{cuenta_por_cobrar.USUARIO_ACTUALIZACION}}</p>
                        

                        <hr> -->
                        <p><b>Total inicial: </b>{{parseFloat(cuenta_por_cobrar.MONTO_TOTAL) | formatCurrency}}</p>
                        <p><b>Por cobrar: </b>{{parseFloat(cuenta_por_cobrar.SALDO) | formatCurrency}}</p>
                        <p><b>De: </b>{{parseFloat(cuenta_por_cobrar.MONTO_PAGABLE) | formatCurrency}}</p>
                    </div>
                    <div class="mt-2">
                        <div class="text-gray font-weight-light mb-0">
                            <p class="mb-0">Fecha de creación: {{cuenta_por_cobrar.FECHA_CREACION}}</p>
                            <p class="mb-0">Usuario creacion: {{cuenta_por_cobrar.USUARIO_CREACION}}</p>
                            <p class="mb-0">Ultima actualización: {{cuenta_por_cobrar.FECHA_ACTUALIZACION}}</p>
                            <p class="mb-0">Usuario actualizacion: {{cuenta_por_cobrar.USUARIO_ACTUALIZACION}}</p>
                        </div>
                    </div>
                    <!-- End of Left Column -->
                </div>
            </div>
            <div class="col-sm-9 pl-3 h-100">
                <div class="card card-custom" style="height: 80vh;">
                    <!-- Start of Right Column -->
                    <div class="card-header card-header-tabs-line">
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
                                <li class="nav-item mr-3">
                                    <a class="nav-link <?php if ($selected_tab == 'view_tab_detalles') {echo 'active';} ?>" data-toggle="tab" href="#view_tab_detalles">
                                        <span class="nav-text">Ingresos</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3">
                                    <a class="nav-link <?php if ($selected_tab == 'view_tab_movimientos') {echo 'active';} ?>" data-toggle="tab" href="#view_tab_movimientos">
                                        <span class="nav-text">Movimientos</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3">
                                    <a class="nav-link <?php if ($selected_tab == 'view_tab_archivos') {echo 'active';} ?>" data-toggle="tab" href="#view_tab_archivos">
                                        <span class="nav-text">Archivos</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!--begin::Body-->
                    <div class="card-body px-0">
                        <div class="tab-content" style="max-height: 60vh!important;">
                            <div class="tab-pane <?php if ($selected_tab == 'view_tab_detalles') {echo 'active';} ?>" id="view_tab_detalles" role="tabpanel">
                                <div class="container-fluid" v-cloak>
									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead class="sticky-top bg-white" style="top: 25px;">
                                            <tr>
                                                <th style="width: 10%!important;">ID</th>
                                                <th style="width: 25%!important;">Descripción</th>
                                                <th style="width: 10%!important;">Tipo</th>
                                                <th style="width: 25%!important;">Detalles</th>
                                                <th style="width: 15%!important;">Pago</th>
                                                <th style="width: 15%!important;">Acciones</th>
                                            </tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 40vh!important; max-height: 50vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="ingresos.length > 0">
													<tr role="row" class="odd" v-for="ingreso in ingresos">
														<td style="width: 10%!important;">
                                                        <div class="font-weight-bold font-size-lg"> {{ingreso.ID}} </div>
														</td>
														<td style="width: 25%!important;">
                                                            <div class="font-weight-bold font-size-lg mb-0">{{ingreso.DESCRIPCION}}</div>
                                                            <div class="font-weight-bold font-size-lg mb-0">Referencia: <span class="mb-0 text-muted"> {{ingreso.REFERENCIA}} </span>
														</td>
														<td style="width: 10%!important;">
															<div class="font-weight-bold font-size-lg mb-0"> {{ingreso.FORMA}} </div>
														</td>
														<td style="width: 25%!important;">
                                                            <div class="font-weight-bold font-size-lg mb-0">Movimiento: <span class="mb-0 text-muted"> {{ingreso.FECHA_MOVIMIENTO}} </span></div>
                                                            <div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{ingreso.USUARIO_CREACION}} </span></div>
                                                            <div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{ingreso.FECHA_CREACION}} </span>
														</td>
                                                        <td style="width: 15%!important;">
                                                            <div class="font-weight-bold font-size-lg mb-0"> {{parseFloat(ingreso.MONTO) | formatCurrency}} </div>
                                                        </td>
                                                        <td style="width: 15%!important;">
                                                            <div class="btn-group dropdown">
                                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    Opciones
                                                                </button>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <a class="dropdown-item" @click="ver_detalles(ingreso.ID)">Revisar</a>
                                                                    
                                                                </div>
                                                            </div>
                                                        </td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>
                                    <table class="table table-separate  table-head-custom table-checkable" style="margin-top: 20px;" v-if="ingresos.length > 0">
                                        <tfoot>
                                            <tr>
                                                <!-- Agregar total -->
                                                <td style="width: 80%!important;" class="text-right">
                                                    <h5 class="text-dark-50"> Total:</h5>
                                                </td>

                                                <td style="width: 20%!important;" class="text-left">
                                                    <h5 class="text-dark-50 "> {{parseFloat(total_detalles) | formatCurrency}} </h5>
                                                </td>
                                            </tr>

                                        </tfoot>

                                    </table>
									<!-- Start of Pagination -->
									<div class="col-12" v-if="ingresos.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap">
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

				                </div>

                            </div>

                            <div class="tab-pane <?php if ($selected_tab == 'view_tab_movimientos') {echo 'active';} ?>" id="view_tab_movimientos" role="tabpanel">
                                <div class="container-fluid" v-cloak>
									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead class="sticky-top bg-white" style="top: 25px;">
                                            <tr>
                                                <th style="width: 14%!important;">Por pagar</th>
                                                <th style="width: 14%!important;">Saldos</th>
                                                <th style="width: 14%!important;">Estado</th>
                                                <th style="width: 16%!important;">Descripción</th>
                                                <th style="width: 14%!important;" class="text-center">Comentarios</th>
                                                <th style="width: 14%!important;" class="text-center">Resumen</th>
                                                <th style="width: 14%!important;" class="text-center">Control</th>
                                            </tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 50vh!important; max-height: 50vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="movimientos.length > 0">
													<tr role="row" class="odd" v-for="movimiento in movimientos">
														<td style="width: 14%!important;">
                                                            <div class="font-weight-bold">Anterior: {{movimiento.MONTO_PAGABLE_ANTERIOR}} </div>
                                                            <div class="font-weight-bold">Nuevo: {{movimiento.MONTO_PAGABLE_NUEVO}} </div>
														</td>
														<td style="width: 14%!important;">
                                                            <div class="font-weight-bold">Anterior: {{movimiento.SALDO_ANTERIOR}} </div>
                                                            <div class="font-weight-bold">Nuevo: {{movimiento.SALDO_NUEVO}} </div>
														</td>
														<td style="width: 14%!important;">
															<span class="svg-icon svg-icon-md ml-2" > 
                                                                <div v-if="movimiento.STATUS_ANTERIOR != null && movimiento.STATUS_NUEVO != null">
                                                                    {{movimiento.STATUS_ANTERIOR}}
                                                                    <i class="fas fa-arrow-right"></i>
                                                                        {{movimiento.STATUS_NUEVO}}
                                                                    </div>
                                                                    <div v-else>
                                                                        {{movimiento.STATUS_NUEVO}}
                                                                    </div>
                                                            </span> 
														</td>
														<td style="width: 16%!important;">
                                                            <div class="font-weight-bold mb-0">Movimientos: <span class="mb-0 text-muted"> {{movimiento.MOVIMIENTO}} </span></div>
                                                            <div class="font-weight-bold mb-0">Monto: <span class="mb-0 text-muted"> {{movimiento.MONTO_MOVIMIENTO}} </span>
														</td>

                                                        <td style="width: 14%!important;" v-if="movimiento.COMENTARIOS != null" class="text-center">
                                                            <label style="max-height: 60px;" class="overflow-hidden">{{ movimiento.COMENTARIOS }}</label>
                                                            <span style="font-size: 1em; cursor: pointer" data-container="body" data-trigger="hover" data-toggle="popover" data-placement="right" data-html="true" title="Comentarios" :data-content="movimiento.COMENTARIOS"> 
                                                                <sup>...</sup>
                                                            </span>	
                                                        </td>
                                                        <td v-else class="text-muted" style="width: 14%!important; text-align: center;">
                                                            - Sin comentarios -
                                                        </td>

                                                        <td style="width: 14%!important;" v-if="movimiento.RESUMEN != null" class="text-center">
                                                            <label style="max-height: 60px;" class="overflow-hidden">{{ movimiento.RESUMEN }}</label>
                                                            <span style="font-size: 1em; cursor: pointer" data-container="body" data-trigger="hover" data-toggle="popover" data-placement="right" data-html="true" title="Resumen" :data-content="movimiento.RESUMEN"> 
                                                                <sup>...</sup>
                                                            </span>	
                                                        </td>
                                                        <td v-else class="text-muted" style="width: 14%!important; text-align: center;">
                                                            - Sin resumen -
                                                        </td>

                                                        <td style="width: 14%!important;">
                                                        <div class="font-weight-bold mb-0">Creado: {{movimiento.FECHA_CREACION}} </div>
                                                        <div class="font-weight-bold mb-0">Responsable: {{movimiento.USUARIO_ACTUALIZACION}} </div>
                                                        </td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>
									<!-- Start of Pagination -->
									<div class="col-12" v-if="movimientos.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap">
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

				                </div>
                            </div>

                            <div class="tab-pane <?php if ($selected_tab == 'view_tab_archivos') {
                                                        echo 'active';
                                                    } ?>" id="view_tab_archivos" role="tabpanel">
                                <div class="container-fluid" v-cloak>
									<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
										<thead class="sticky-top bg-white" style="top: 25px;">
                                            <tr>
                                                <th style="width: 10%!important;">ID</th>
                                                <th style="width: 25%!important;">Nombre</th>
                                                <th style="width: 25%!important;">Usuario</th>
                                                <th style="width: 25%!important;">Fecha</th>
                                                <th style="width: 15%!important;">Acciones</th>
                                            </tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 50vh!important; max-height: 50vh!important;">
										<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="archivos_cuentas.length > 0">
													<tr role="row" class="odd" v-for="archivo in archivos_cuentas">
														<td style="width: 10%!important;">
															<div class="font-weight-bold font-size-lg"> {{archivo.ID}} </div>
														</td>
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg"> {{archivo.IDENTIFICADOR}} </div>
														</td>
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{archivo.USUARIO_CREACION}} </span></div>
                                                            <div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted"> {{archivo.USUARIO_ACTUALIZACION}} </span>
														</td>
                                                        <td style="width: 25%!important;">
                                                        <div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{archivo.FECHA_CREACION}} </span></div>
                                                            <div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted"> {{archivo.FECHA_ACTUALIZACION}} </span>
                                                        </td>
														<td style="width: 15%!important;">
                                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"  data-original-title="Ver pdf" title="Ver pdf" @click="ver_archivo(archivo.ID, archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)" v-if="archivo.NOMBRE_REPOSITORIO.endsWith('.pdf')">
                                                                <i class="fas fa-file-pdf fa-xl"></i>
                                                            </a>
                                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"  data-original-title="ver imagen" title="Ver imagen" @click="ver_archivo(archivo.ID, archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)" v-else-if="archivo.NOMBRE_REPOSITORIO.endsWith('.png') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpg') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpeg') || archivo.NOMBRE_REPOSITORIO.endsWith('.gif')">
                                                                <i class="fas fa-file-image fa-xl"></i>
                                                            </a>
                                                            <div class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" v-else>
                                                                -
                                                            </div>
                                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-original-title="Descargar archivo" download title="Descargar archivo" @click="descargar_archivo(archivo.ID, archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)">
                                                                <i class="fa fa-download fa-xl"></i>
                                                            </a>
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber agregado archivos a la cuenta por cobrar</h5>
														</td>
													</tr>
												</template>
											</tbody>
										</table>
									</div>
									<!-- Start of Pagination -->
									<div class="col-12" v-if="archivos_cuentas.length > 0">
										<!--begin::Pagination-->
										<div class="d-flex justify-content-center align-items-center flex-wrap">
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

				                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Body-->
                    <!-- End of Right Column -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal detalles ingreso -->
<div class="modal fade" id="vue-modal-detalles-ingresos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titulo-ingresos">Ingreso</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="modal-body ">
                <div class="container">
                
                    <div class="row">
                        <h2 class="h2 text-dark font-weight-bold col-12  mb-5">Detalles</h2>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-1">Descripción: <span class="text-muted">{{detalles_ingresos.DESCRIPCION}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Referencia: <span class="text-muted">{{detalles_ingresos.REFERENCIA}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Tipo: <span class="text-muted">{{detalles_ingresos.FORMA}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Monto: <span class="text-muted">{{parseFloat(detalles_ingresos.MONTO) | formatCurrency}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Usuario creación: <span class="text-muted">{{detalles_ingresos.USUARIO_CREACION}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Fecha creación: <span class="text-muted">{{detalles_ingresos.FECHA_CREACION}}</span></div>
                        <div class="col-xl-4 offset-xl-4 font-weight-bold font-size-lg mb-2">Fecha movimiento: <span class="text-muted">{{detalles_ingresos.FECHA_MOVIMIENTO}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2"> Documento: <span class="text-muted">{{ detalles_ingresos.NOMBRE_DOCUMENTO ? detalles_ingresos.NOMBRE_DOCUMENTO : 'Sin documento' }}</span></div>

                    </div>
                    
                    <div class=" mt-5 mb-5"></div>

                    <ul class="nav nav-tabs nav-tabs-line nav-bold">
                        <li class="nav-item" v-if="hay_detalles">
                            <a class="nav-link " ref="tabs" data-toggle="tab" id="tab1-tab" href="#tab_detalles" :class="{'active': hay_detalles}">Detalles</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab_archivos" :class="{'active': !hay_detalles}">Archivos</a>
                        </li>
                    </ul>

                    <div class="tab-content mt-5" id="myTabContent">
                        <div class="tab-pane fade" id="tab_detalles" role="tabpanel" aria-labelledby="tab_detalles" v-if="hay_detalles" :class="{'show active': hay_detalles}">
                            <div class="row" v-if="hay_detalles">
                                <div class="container-fluid" v-cloak>
                                    <table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
                                        <thead class="sticky-top bg-white" style="top: 25px;">
                                            <tr>
                                                <th style="width: 30%!important;">Producto</th>
                                                <th style="width: 20%!important;">Cliente</th>
                                                <th style="width: 17%!important;" class="text-center">Unidades cobradas</th>
                                                <th style="width: 18%!important;" class="text-center">Costo por unidad</th>
                                                <th style="width: 15%!important;" class="text-center">Total</th>
                                                
                                            </tr>
                                        </thead>
                                    </table>
                                    <div class="scrollable-card-perfil-view" data-scroll="true" style="height: 40vh!important; max-height: 50vh!important; overflow: auto;">
                                        <table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
                                            <tbody>
                                                <template>
                                                    <tr role="row" class="odd" v-for="ingreso in ingreso_detallado">
                                                        <td style="width: 30%!important;">
                                                            <div class="font-weight-bold font-size-lg"> {{ingreso.NOMBRE_PRODUCTO}} </div>
                                                            <div class="font-weight-bold font-size-lg mb-0">SKU: <span class="mb-0 text-muted"> {{ingreso.SKU}} </span>
                                                        </td>
                                                        <td style="width: 20%!important;">
                                                            <div class="font-weight-bold font-size-lg mb-0">{{ingreso.CLIENTE}}</div>
                                                        </td>
                                                        <td style="width: 17%!important;" >
                                                            <div class="font-weight-bold font-size-lg mb-0 text-center"> {{ingreso.PIEZAS_COBRADAS}} </div>
                                                        </td>
                                                        <td style="width: 18%!important;">
                                                            <div class="font-weight-bold font-size-lg mb-0 text-center"> {{parseFloat(ingreso.COSTO_PIEZA) | formatCurrency}} </div>
                                                        </td>
                                                        <td style="width: 15%!important;">
                                                            <div class="font-weight-bold font-size-lg mb-0 text-center"> {{parseFloat(ingreso.SUBTOTAL) | formatCurrency}} </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="tab-pane fade" id="tab_archivos" role="tabpanel" aria-labelledby="tab_archivos" :class="{'show active': !hay_detalles}">
                            <div class="row">
                                <div class="container-fluid" v-cloak>
                                    <table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
                                        <thead class="sticky-top bg-white" style="top: 25px;">
                                            <tr>
                                                <th style="width: 25%!important;">Nombre</th>
                                                <th style="width: 25%!important;">Usuario</th>
                                                <th style="width: 25%!important;">Fecha</th>
                                                <th style="width: 15%!important;" class="text-center">Acciones</th>
                                            </tr>
                                        </thead>
                                    </table>
                                    <div class="scrollable-card-perfil-view" data-scroll="true" style="height: 40vh!important; max-height: 50vh!important; overflow: auto;">
                                        <table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
                                            <tbody>
                                                <template v-if="ingreso_archivos.length > 0">
                                                    <tr role="row" class="odd" v-for="archivo in ingreso_archivos">
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg"> {{archivo.IDENTIFICADOR}} </div>
														</td>
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{archivo.USUARIO_CREACION}} </span></div>
                                                            <div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted"> {{archivo.USUARIO_ACTUALIZACION}} </span>
														</td>
                                                        <td style="width: 25%!important;">
                                                        <div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{archivo.FECHA_CREACION}} </span></div>
                                                            <div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted"> {{archivo.FECHA_ACTUALIZACION}} </span>
                                                        </td>
														<td style="width: 15%!important;" class="text-center">
                                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"  data-original-title="Ver pdf" title="Ver pdf" @click="ver_archivo(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)" v-if="archivo.NOMBRE_REPOSITORIO.endsWith('.pdf')">
                                                                <i class="fas fa-file-pdf fa-xl"></i>
                                                            </a>
                                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"  data-original-title="Ver imagen" title="Ver imagen" @click="ver_archivo(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)" v-else-if="archivo.NOMBRE_REPOSITORIO.endsWith('.png') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpg') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpeg') || archivo.NOMBRE_REPOSITORIO.endsWith('.gif')">
                                                                <i class="fas fa-file-image fa-xl"></i>
                                                            </a>
                                                            <div class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" v-else>
                                                                -
                                                            </div>
                                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-original-title="Descargar archivo" download title="Descargar archivo" @click="descargar_archivo(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)">
                                                                <i class="fa fa-download fa-xl"></i>
                                                            </a>
														</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber agregado archivos a este ingreso</h5>
														</td>
													</tr>
												</template>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end of tab content -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade " id="visor_archivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="min-height: 500px;">
    <div class="modal-content"  style="min-height: 500px;">
      <div class="modal-header">
        <h5 class="modal-title" id="archivo-title" style="color:rgb(55,0,0)">Archivo </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="bodyModal">
        <object id="pdfViewer" data="#" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">
			<p> <a href="#">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p>
		</object>
	 </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
    var global_id_cuenta = '<?= $_POST['id_cuenta'] ?? '' ?>';

</script>