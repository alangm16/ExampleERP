<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Detalle de orden de salida</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<span>  
				Folio: <strong>{{codigo_orden}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  
				Cliente: <strong> {{nombre_cliente}} </strong>			
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  		
				Almacén: <strong>{{nombre_almacen}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!-- <a v-show="CNT_GRL_PERMISO_FABRICACION" @click="ver_insumos_generales()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base" data-toggle="tooltip" data-placement="top" data-original-title="Ver insumos de la orden">Insumos</a> -->
			<span style="font-size: 1em; cursor: pointer" class="mx-2" v-show="CNT_GRL_PERMISO_FABRICACION"
				data-container="body" data-toggle="popover" data-placement="right" data-html="true"
				data-content="
					<p>Los <span class='font-weight-bolder'>insumos</span> son los productos que se utilizan para la fabricación de un producto terminado.</p>
					<p>Si el producto contiene insumos, se mostrará la opción de <span class='font-weight-bolder'>Insumos</span> en la parte superior derecha</p>">
				<i class="fa fa-question-circle text-primary icon-md" aria-hidden="true"></i>
			</span>
			<input type="number" min="0" v-model="value_general_inputs" id="kt_subheader_search_form" placeholder="Número para todos los campos" class="form-control form-control-sm form-control-solid">
			<a @click="llenar_inputs_tabla()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Coloca un número en el input de la izquierda y llena todos los productos de la lista con ese valor"> Llenar </a>
			<a @click="guardar_detalle()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Guardar el detalle"> Guardar </a>
		</div>
		<!--end::Toolbar-->
	</div>
		
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
            <div class="row">
                <!--begin::Card-->
                <div class="card card-custom pb-4 " style="height: 80vh; width:70%; margin-right:1%; overflow-y: auto;">
                    <div class="card-header flex-wrap border-0 my-4 mx-4" style="padding: 0.5em; ">
						<div class="pb-5">
							<table id="tabla-productos-cargar" class="display">
								<thead>
									<tr>
										<th> ID </th>
										<th> SKU </th>
										<th> NOMBRE PRODUCTO </th>
										<th> TIPO PRODUCTO </th>
										<th> EXISTENCIAS </th>
										<th> DISPONIBLES </th>
										<th> PRECIO VENTA </th>
										<th> CANTIDAD </th>
									</tr>
								</thead>
								<tbody>
								</tbody>
							</table>
						</div>
                    </div>
                </div>
                <!--end::Card-->

                <!--begin::Card Resumen de carga a la orden-->
                <div class=" card card-custom" style="height: 80vh!important; width:29%;" id="detalle-productos-en-carga">
                    <div class="card-header flex-wrap" style="padding: 0.5em;">
						<span class="my-auto w-100 text-center" style="vertical-align: middle; color: rgb(102,0,0); font-weight: 600; font-size: 1.5em;">Detalle de la orden:</span>
						<br>
                        <div class="my-auto w-100 text-center">
							<b>{{productos_en_carga.length}} </b> PRODUCTOS
                            <br>
                            <b>{{num_total_productos}} </b> UNIDADES
                        </div>
					</div>
					<div class="card-header flex-wrap" style="padding: 0.5em 0.5em; border: 0;  overflow-y: auto; display: block;">
						<div v-for="producto in productos_en_carga" class="card mb-3">
							<div class="card-body py-2 px-3">
								<div class="row align-items-center" :class="CNT_GRL_PERMISO_FABRICACION ? 'text-left' : 'text-center'">
									<div :class="CNT_GRL_PERMISO_FABRICACION ? 'col-10' : 'col-12'">
										<span>
											[ ID: <strong>{{producto.ID}}</strong> ] <strong>{{producto.SKU}}</strong> (SKU)
										</span>
										<br>
										<span>{{producto.NOMBRE_PRODUCTO}}</span>
										<span>
											<strong style="font-size: 1.3em;">&nbsp;&nbsp; x{{producto.CANTIDAD}}</strong>
										</span>
										<br>
										<div class="mt-2" v-if="CNT_GRL_PERMISO_FABRICACION">
											<div class="form-group mb-2">
												<label class="form-label font-weight-bold text-muted mb-1" style="font-size: 0.9em;">
													<i class="fas fa-comment text-primary mr-1"></i>Comentarios
												</label>
												<textarea 
													v-model="producto.COMENTARIOS" 
													:id="'comentarios_' + producto.ID"
													placeholder="Escribe comentarios adicionales sobre este producto..."
													class="form-control form-control-sm kt-autosize" 
													style="font-size: 0.95em; resize: none;" 
													rows="2">
												</textarea>
											</div>
											<div class="form-group mb-0">
												<label class="form-label font-weight-bold text-muted mb-1" style="font-size: 0.9em;">
													<i class="fas fa-exclamation-triangle text-warning mr-1"></i>Observaciones
												</label>
												<textarea 
													v-model="producto.OBSERVACION" 
													:id="'observaciones_' + producto.ID"
													placeholder="Escribe observaciones críticas sobre este producto..."
													class="form-control form-control-sm kt-autosize" 
													style="font-size: 0.95em; resize: none;" 
													rows="2">
												</textarea>
											</div>
										</div>
									</div>
									<div class="col-2 text-center" v-if="producto.CANTIDAD_A_SOLICITAR > 0" v-if="CNT_GRL_PERMISO_FABRICACION">
										<button href="#" class="btn btn-white btn-sm btn-icon" v-if="producto.INSUMOS_FALTANTES == '0'" @click="ver_insumos(producto.ID , producto.ID_ALMACEN, producto.CANTIDAD_A_SOLICITAR)">
											<span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Chat-check.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24"/>
													<path d="M4.875,20.75 C4.63541667,20.75 4.39583333,20.6541667 4.20416667,20.4625 L2.2875,18.5458333 C1.90416667,18.1625 1.90416667,17.5875 2.2875,17.2041667 C2.67083333,16.8208333 3.29375,16.8208333 3.62916667,17.2041667 L4.875,18.45 L8.0375,15.2875 C8.42083333,14.9041667 8.99583333,14.9041667 9.37916667,15.2875 C9.7625,15.6708333 9.7625,16.2458333 9.37916667,16.6291667 L5.54583333,20.4625 C5.35416667,20.6541667 5.11458333,20.75 4.875,20.75 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
													<path d="M2,11.8650466 L2,6 C2,4.34314575 3.34314575,3 5,3 L19,3 C20.6568542,3 22,4.34314575 22,6 L22,15 C22,15.0032706 21.9999948,15.0065399 21.9999843,15.009808 L22.0249378,15 L22.0249378,19.5857864 C22.0249378,20.1380712 21.5772226,20.5857864 21.0249378,20.5857864 C20.7597213,20.5857864 20.5053674,20.4804296 20.317831,20.2928932 L18.0249378,18 L12.9835977,18 C12.7263047,14.0909841 9.47412135,11 5.5,11 C4.23590829,11 3.04485894,11.3127315 2,11.8650466 Z M6,7 C5.44771525,7 5,7.44771525 5,8 C5,8.55228475 5.44771525,9 6,9 L15,9 C15.5522847,9 16,8.55228475 16,8 C16,7.44771525 15.5522847,7 15,7 L6,7 Z" fill="#000000"/>
												</g>
											</svg><!--end::Svg Icon--></span>
										</button>
										<button href="#" class="btn btn-white btn-sm btn-icon" v-if="producto.INSUMOS_FALTANTES == '1'" @click="ver_insumos(producto.ID , producto.ID_ALMACEN, producto.CANTIDAD_A_SOLICITAR)">
											<span class="svg-icon svg-icon-warning svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Chat-error.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24"/>
													<path d="M2,11.8650466 L2,6 C2,4.34314575 3.34314575,3 5,3 L19,3 C20.6568542,3 22,4.34314575 22,6 L22,15 C22,15.0032706 21.9999948,15.0065399 21.9999843,15.009808 L22.0249378,15 L22.0249378,19.5857864 C22.0249378,20.1380712 21.5772226,20.5857864 21.0249378,20.5857864 C20.7597213,20.5857864 20.5053674,20.4804296 20.317831,20.2928932 L18.0249378,18 L12.9835977,18 C12.7263047,14.0909841 9.47412135,11 5.5,11 C4.23590829,11 3.04485894,11.3127315 2,11.8650466 Z M6,7 C5.44771525,7 5,7.44771525 5,8 C5,8.55228475 5.44771525,9 6,9 L15,9 C15.5522847,9 16,8.55228475 16,8 C16,7.44771525 15.5522847,7 15,7 L6,7 Z" fill="#000000"/>
													<path d="M6,14 C6.55228475,14 7,14.4477153 7,15 L7,17 C7,17.5522847 6.55228475,18 6,18 C5.44771525,18 5,17.5522847 5,17 L5,15 C5,14.4477153 5.44771525,14 6,14 Z M6,21 C5.44771525,21 5,20.5522847 5,20 C5,19.4477153 5.44771525,19 6,19 C6.55228475,19 7,19.4477153 7,20 C7,20.5522847 6.55228475,21 6,21 Z" fill="#000000" opacity="0.3"/>
												</g>
											</svg><!--end::Svg Icon--></span>
										</button>
										<button href="#" class="btn btn-white btn-sm btn-icon" v-if="producto.INSUMOS_FALTANTES == '2'" @click="insumo_faltantes()">
											<span class="svg-icon svg-icon-danger svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Safe-chat.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24"/>
													<path d="M8,17 C8.55228475,17 9,17.4477153 9,18 L9,21 C9,21.5522847 8.55228475,22 8,22 L3,22 C2.44771525,22 2,21.5522847 2,21 L2,18 C2,17.4477153 2.44771525,17 3,17 L3,16.5 C3,15.1192881 4.11928813,14 5.5,14 C6.88071187,14 8,15.1192881 8,16.5 L8,17 Z M5.5,15 C4.67157288,15 4,15.6715729 4,16.5 L4,17 L7,17 L7,16.5 C7,15.6715729 6.32842712,15 5.5,15 Z" fill="#000000" opacity="0.3"/>
													<path d="M2,11.8650466 L2,6 C2,4.34314575 3.34314575,3 5,3 L19,3 C20.6568542,3 22,4.34314575 22,6 L22,15 C22,15.0032706 21.9999948,15.0065399 21.9999843,15.009808 L22.0249378,15 L22.0249378,19.5857864 C22.0249378,20.1380712 21.5772226,20.5857864 21.0249378,20.5857864 C20.7597213,20.5857864 20.5053674,20.4804296 20.317831,20.2928932 L18.0249378,18 L12.9835977,18 C12.7263047,14.0909841 9.47412135,11 5.5,11 C4.23590829,11 3.04485894,11.3127315 2,11.8650466 Z M6,7 C5.44771525,7 5,7.44771525 5,8 C5,8.55228475 5.44771525,9 6,9 L15,9 C15.5522847,9 16,8.55228475 16,8 C16,7.44771525 15.5522847,7 15,7 L6,7 Z" fill="#000000"/>
												</g>
											</svg><!--end::Svg Icon--></span>
										</button>
										
									</div>
								</div>
							</div>
						</div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
		</div>
		<!--end::Container-->
	</div>
    <!--end::Entry-->
</div>


<!-- Modal-->
<div class="modal fade" id="modal-ver-insumos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Insumos utilizados</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" v-cloak>
				<div class="" style="height: 100%;">
					<div class=" flex-wrap border-0 pt-1 pb-0">
						<div class="table-responsive">
							<table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas">
								<thead>
									<tr>
										<th>NOMBRE PRODUCTO</th>
										<th>CANTIDAD</th>
										<th class="text-center">EXISTENCIAS</th>
										<th class="text-center">FALTANTE</th>
										<!-- <th class="text-center">Acciones</th> -->
									</tr>
								</thead>
								<tbody>
									<template v-if="lista_insumos.length > 0">
										<tr v-for="insumo in lista_insumos">
											<td>
												<span class="font-weight-bolder font-size-lg text-dark-75">
													{{ insumo.NOMBRE_PRODUCTO }}
												</span> <br>
												<span class="text-muted">
													{{ insumo.SKU }}
												</span>
											</td>
											<td>
												<span class="text-dark-75">Por unidad: </span>
												<span class="">
													{{ insumo.CANTIDAD_POR_UNIDAD }}
												</span>
												<br>
												<span class="text-dark-75">Por solicitar: </span>
												<span class="">
													{{ insumo.CANTIDAD_POR_SOLICITAR }} 
												</span>
											</td>
											<td class="text-center">
												{{ insumo.EXISTENCIAS }}
											</td>
											<td class="text-center">
												{{ insumo.FALTANTE }} {{ insumo.UNIDAD_MEDIDA }}
											</td>
											<!-- <td class="text-center">
												<div class="btn-group dropdown" v-if="insumo.FALTANTE > 0">
													<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
														Opciones
													</button>
													<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
														<a class="dropdown-item" data-toggle="modal" data-target="#modal-transferir-insumo" >Trasladar</a>
														<a class="dropdown-item" @click="show_modal_editar(ingreso.ID, ingreso.DESCRIPCION, ingreso.FORMA, ingreso.REFERENCIA, ingreso.MONTO, ingreso.FECHA_MOVIMIENTO, ingreso.ID_CATEGORIA_PRIMARIA, ingreso.ID_CATEGORIA_SECUNDARIA, ingreso.ID_CUENTA_POR_COBRAR)" v-if="!ingreso.ID_CUENTA_POR_COBRAR || (ingreso.ID_CUENTA_POR_COBRAR && CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)">Editar</a>
														<div class="dropdown-divider" v-if="!ingreso.ID_CUENTA_POR_COBRAR"></div>
														<a class="dropdown-item" @click="eliminar_ingreso(ingreso.ID)" v-if="!ingreso.ID_CUENTA_POR_COBRAR">Eliminar</a>
													</div>
												</div>
												<div  v-else class="font-weight-bolder font-size-lg text-center" >
													-
												</div>
											</td> -->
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
					</div>
				</div>
				
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>                
            </div>
        </div>
    </div>
</div>

<!-- Modal-->
<div class="modal fade" id="modal-ver_insumos_generales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Productos que requieren fabricación</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Line Tabs -->
                <ul class="nav nav-tabs nav-tabs-line nav-bold nav-tabs-line-2x nav-tabs-line-primary mb-5" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab_producto" role="tab">
                            <span class="nav-text">Productos</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab_insumo" role="tab">
                            <span class="nav-text">Insumos</span>
                        </a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="myTabContent">
                    <!-- Tab Producto -->
                    <div class="tab-pane fade show active" id="tab_producto" role="tabpanel">
                        <div class="" style="height: 100%;">
                            <div class=" flex-wrap border-0 pt-1 pb-0">
                                <div class="table-responsive">
                                    <table class="table table-separate table-head-custom table-checkable" id="datatable-productos">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>NOMBRE PRODUCTO</th>
                                                <th>TIPO PRODUCTO</th>
                                                <th class="text-center">EXISTENCIAS</th>
                                                <th class="text-center">CANTIDAD SOLICITADA</th>
                                                <th class="text-center">CANTIDAD A FABRICAR</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="productos_en_carga.length > 0 && productos_en_carga.some(producto => producto.CANTIDAD_A_SOLICITAR > 0 && producto.ES_COMPUESTO == '1' && producto.USO == 'COMERCIAL')">
                                                <tr v-for="producto in productos_en_carga" v-if="producto.CANTIDAD_A_SOLICITAR > 0 && producto.ES_COMPUESTO == '1' && producto.USO == 'COMERCIAL'">
                                                    <td>
                                                        <span class="font-weight-bolder font-size-lg text-dark-75">
                                                            {{ producto.ID }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="d-flex flex-column">
                                                                <span class="font-weight-bolder font-size-lg text-dark-75">
                                                                    {{ producto.NOMBRE_PRODUCTO }}
                                                                </span>
                                                                <span class="text-muted font-size-sm">
                                                                    {{ producto.USO }}
                                                                </span>
																<span class="text-muted">
																	SKU: {{ producto.SKU }}
																</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="label label-lg label-light-primary label-inline" v-if="producto.ES_COMPUESTO == '1'">
                                                            Compuesto
                                                        </span>
                                                        <span class="label label-lg label-light-success label-inline" v-else>
                                                            Simple
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex flex-column align-items-center">
                                                            <span class="font-weight-bolder font-size-lg text-dark-75">
                                                                {{ producto.EXISTENCIAS }}
                                                            </span>                                                            
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
														<span class="font-weight-bolder font-size-lg text-success">
                                                            {{ producto.CANTIDAD }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
														<span class="font-weight-bolder font-size-lg text-primary">
                                                            {{ producto.CANTIDAD_A_SOLICITAR }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                    <td colspan="7" class="text-center">
                                                        <div class="text-center py-10">
                                                            <div class="symbol symbol-100 symbol-light-primary mb-5">
                                                                <div class="symbol-label">
                                                                    <i class="fa fa-box fa-3x text-primary"></i>
                                                                </div>
                                                            </div>
                                                            <h3 class="text-dark-50 mb-5">No se han encontrado productos</h3>
                                                            <p class="text-muted font-size-lg">No hay productos cargados en la orden actual.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>								
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Insumo -->
                    <div class="tab-pane fade" id="tab_insumo" role="tabpanel">
                        <div class="" style="height: 100%;">
                            <div class=" flex-wrap border-0 pt-1 pb-0">
                                <div class="table-responsive">
                                    <table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas">
                                        <thead>
                                            <tr>
                                                <th>NOMBRE PRODUCTO</th>
                                                <th class="text-center">EXISTENCIAS</th>
                                                <th class="text-center">POR SOLICITAR</th>
                                                <th class="text-center">FALTANTE</th>
                                                <!-- <th class="text-center">Acciones</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="lista_insumos_general.length > 0">
                                                <tr v-for="insumo in lista_insumos_general">
                                                    <td>
                                                        <span class="font-weight-bolder font-size-lg text-dark-75">
                                                            {{ insumo.NOMBRE_PRODUCTO }}
                                                        </span> <br>
                                                        <span class="text-muted">
                                                            {{ insumo.SKU }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        {{ insumo.EXISTENCIAS_TOTALES }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ insumo.CANTIDAD_TOTAL_SOLICITADA }} 
                                                    </td>
                                                    <td class="text-center">
                                                        {{ insumo.CANTIDAD_FALTANTE_TOTAL }} {{ insumo.UNIDAD_MEDIDA }}
                                                    </td>
                                                    <!-- <td class="text-center">
                                                        <div class="btn-group dropdown" v-if="insumo.CANTIDAD_FALTANTE_TOTAL > 0">
                                                            <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                Opciones
                                                            </button>
                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                <a class="dropdown-item" @click="ver_insumos_almacen(insumo.ID_PRODUCTO, insumo.CANTIDAD_FALTANTE_TOTAL, insumo.NOMBRE_PRODUCTO)">Trasladar</a>
                                                            </div>
                                                        </div>
                                                        <div  v-else class="font-weight-bolder font-size-lg text-center" >
                                                            -
                                                        </div>
                                                    </td> -->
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-light-primary font-weight-bold" @click="crear_orden_fabricacion()"> Crear orden de fabricación </button>
				<button type="button" class="btn btn-light-primary font-weight-bold" @click="continuar_sin_fabricar()">Continuar sin fabricar </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal-->
<div class="modal fade" id="modal-transferir-insumo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Transferir insumo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
				<div class="container">
					<div class="row">
						<div class="col-6">
							<span class="font-weight-bolder font-size-lg text-dark-75">
								{{nombre_producto}}
							</span> <br>
							<span class="font-weight-bolder font-size-lg text-dark-75">
								Cantidad faltante: {{cantidad_faltante}}
							</span> <br>
							<span class="text-muted">
								Cantidad a transferir: {{cantidad_transferir}}
							</span>
						</div>
					</div>
				</div>
                <div class="" style="height: 100%;">
					<div class=" flex-wrap border-0 pt-1 pb-0">
						<div class="table-responsive">
							<table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas">
								<thead>
									<tr>
										<th>NOMBRE PRODUCTO</th>
										<th class="text-center">AlMACEN</th>
										<th class="text-center">EXISTENCIAS</th>
										<th class="text-center">CANTIDAD</th>
										<!-- <th class="text-center">Acciones</th> -->
									</tr>
								</thead>
								<tbody>
									<template v-if="insumos_almacen.length > 0">
										<tr v-for="(insumo, index) in insumos_almacen">
											<td>
												<span class="font-weight-bolder font-size-lg text-dark-75">
													{{ insumo.NOMBRE_PRODUCTO }}
												</span> <br>
												<span class="text-muted">
													{{ insumo.SKU }}
												</span>
											</td>
											<td class="text-center">
												{{ insumo.NOMBRE_ALMACEN }}
											</td>
											<td class="text-center">
												{{ insumo.EXISTENCIAS }} 
											</td>
											<td class="text-center">
												<input type="number" min="0" v-model="insumo.CANTIDAD_TRANSFERIR" id="kt_subheader_search_form" placeholder="Número para Transferir" class="form-control form-control-sm form-control-solid" @change="validar_cantidad(insumo.CANTIDAD_TRANSFERIR, insumo.EXISTENCIAS, insumo.ID_PRODUCTO, index)" :disabled="cantidad_faltante == cantidad_transferir && insumo.CANTIDAD_TRANSFERIR <= 0">
											</td>
											<!-- <td class="text-center">
												<div class="btn-group dropdown" v-if="insumo.CANTIDAD_FALTANTE_TOTAL > 0">
													<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
														Opciones
													</button>
													<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
														<a class="dropdown-item">Trasladar</a>
														<a class="dropdown-item" @click="show_modal_editar(ingreso.ID, ingreso.DESCRIPCION, ingreso.FORMA, ingreso.REFERENCIA, ingreso.MONTO, ingreso.FECHA_MOVIMIENTO, ingreso.ID_CATEGORIA_PRIMARIA, ingreso.ID_CATEGORIA_SECUNDARIA, ingreso.ID_CUENTA_POR_COBRAR)" v-if="!ingreso.ID_CUENTA_POR_COBRAR || (ingreso.ID_CUENTA_POR_COBRAR && CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)">Editar</a>
														<div class="dropdown-divider" v-if="!ingreso.ID_CUENTA_POR_COBRAR"></div>
														<a class="dropdown-item" @click="eliminar_ingreso(ingreso.ID)" v-if="!ingreso.ID_CUENTA_POR_COBRAR">Eliminar</a>
													</div>
												</div>
												<div  v-else class="font-weight-bolder font-size-lg text-center" >
													-
												</div>
											</td> -->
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
					</div>
				</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" @click="transferir_insumos()" :disabled="cantidad_transferir <= 0">Transferir</button>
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

<?= 
// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>

<!-- Recibe por método POST la orden de salida (medida de seguridad) -->
<script>
  var global_id_orden_salida = '<?= $_POST['id_orden_salida'] ?? '' ?>';
</script>