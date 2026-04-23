<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-1">
            <h6 class="text-dark mt-2 mb-2 mr-5">Movimientos financieros</h6>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <!-- BEGIN: Filtros de búsqueda -->
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 275px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda"  v-on:keyup.enter="buscar" id="kt_subheader_search_form" placeholder="Buscar por detalle, descripción o ID" class="form-control">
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
                                        <label>Elige un tipo de movimiento</label> <br>
                                        <select ref="tipo_movimiento" @click="" class="form-control form-control-sm" data-var-name="tipo_movimiento" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un movimiento" v-select2-appsearch>
                                            <option :value="''">Todos los movimientos</option>
                                            <option :value="'INGRESOS'">INGRESOS</option>
                                            <option :value="'EGRESOS'">EGRESOS</option>
                                        </select>
                                    </div>
                                </div>
								<div class="col-6">
									<div class="form-group">
    									<label>Elige un tipo de pago</label> <br>
    									<select v-model="tipo_pago" ref="tipo_pago" class="form-control form-control-sm" data-var-name="tipo_pago" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un tipo de pago" v-select2-appsearch>
    									    <option value="">Todos los tipos de pago</option>
    									    <option value="EFECTIVO">EFECTIVO</option>
    									    <option value="DEPOSITO">DEPOSITO</option>
    									    <option value="TRANSFERENCIA">TRANSFERENCIA</option>
    									</select>
									</div>
                                </div>
								<div class="dropdown-divider col-12 mb-6"></div>
								<div class="col-6">
                                    <div class="form-group">
                                        <label>Elige un cliente</label> <br>
                                        <select ref="cliente_elegido" @click="" class="form-control form-control-sm form-control-solid" data-var-name="cliente_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente"  v-select2-appsearch>
											<option :value="null">Todos los clientes</option>
											<option v-for="cliente in lista_clientes" :value="cliente.ID">{{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
										</select>
                                    </div>
                                </div>
								<div class="col-6">
                                    <div class="form-group">
                                        <label>Elige un proveedor</label> <br>
                                        <select ref="proveedor_elegido" @click="" class="form-control form-control-sm form-control-solid" data-var-name="proveedor_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor" v-select2-appsearch>
											<option :value="null">Todos los proveedores</option>
											<option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option>
										</select>
                                    </div>
                                </div>
                                <div class="dropdown-divider col-12 mb-6"></div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>A partir de la fecha ...</label> <br>
                                        <input type="date" class="form-control form-control-sm" v-model="fecha_inicial">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Hasta la fecha ...</label> <br>
                                        <input type="date" class="form-control form-control-sm" v-model="fecha_final">
                                    </div>
                                </div>	
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="ml-2" style="width: 7%">
                <a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>				
			</div>
			<div class="ml-2" >
				<a @click="limpiar_filtros()" class="btn btn-secondary btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-original-title="Clic para borrar todos los filtros">
					<i class="fa fa-trash"></i>
						Limipiar filtros
				</a>
			</div>	
            <span class="text-dark-50 font-weight-bold ml-10" id="kt_subheader_total">
                {{total_de_resultados}} resultados
            </span>
            <!-- END: Filtros de búsqueda -->
        </div>
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="height: 100%;">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-categoria">
							<thead>
								<tr>
									<th width="12%">MOVIMIENTO</th>
									<th width="13%">SALDOS</th>
									<th width="18%">DETALLE</th>
									<th width="18%">DESCRIPCION</th>
									<th width="14%">CONTROL</th>
									<th width="14%">CONTROL MOVIMIENTO</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="bitacora_movimientos.length > 0">
									<tr v-for="bm in bitacora_movimientos" :key="`${bm.ID_INGRESO || bm.ID_EGRESO}-${bm.FECHA_CREACION}`" role="row" class="odd">
										<td>
											<div v-if="bm.ID_INGRESO !==null">
														INGRESO {{bm.ID_INGRESO}}
                                            </div>
                                            <div v-else-if="bm.ID_EGRESO !==null">
                                            			EGRESO {{bm.ID_EGRESO}}
											</div>
											<div v-else>
												<span class="text-muted">Sin información</span>
											</div>
                                        </td>
                                    	<td>
											<span v-if="bm.ID_INGRESO !== null">
												Monto total: 
    											<span v-if="bm.MONTO < 0" class="text-muted">${{ bm.MONTO }} (Reducción del monto para el ingreso)</span>
    											<span v-else class="text-muted">${{ bm.MONTO }}</span>
											</span>
    										<span v-else-if="bm.ID_EGRESO !== null">
												Monto total: 
    											<span v-if="bm.MONTO < 0" class="text-muted">${{ bm.MONTO }} (Reducción del monto para el egreso)</span>
    											<span v-else class="text-muted">${{ bm.MONTO }}</span>
											</span>
                                            <div>Nuevo: <span class="text-muted"> ${{bm.MONTO_NUEVO}} </span> </div>
                                            <div>Anterior: <span class="text-muted"> ${{bm.MONTO_ANTERIOR}} </span> </div>                                      
                                        </td>
										<td>	
											<div v-if="bm.ID_PROVEEDOR !== null || bm.ID_CLIENTE !== null">
    											<div v-if="bm.ID_PROVEEDOR !== null && bm.ID_CLIENTE !== null">
    										    	Proveedor: <br> <b> <span class="text-muted"> {{bm.PROVEEDOR || 'Sin información'}} </span> </b> <br>
    											</div>
    												Cliente: <br> <b> <span class="text-muted"> {{bm.CLIENTE || 'Sin información'}} </span> </b> <br>
    												Tipo de pago: <span class="text-muted"> {{bm.TIPO_PAGO}} </span> <br>
    												<div v-if="bm.REFERENCIAS !== null && bm.REFERENCIAS !== ''">
                										Referencia: <span class="text-muted"> {{bm.REFERENCIAS}} </span>
            										</div>
													Descripción: <span class="text-muted"> {{bm.DESCRIPCION}} </span>
												</div>
												<div v-else>
											    	<span class="text-muted">Sin información de proveedor o cliente</span>
											</div>
										</td>
										<!--begin: Columnas para la descripción (Comentarios y Resumen)-->
										<td class="text-center align-center">
        									<div class="card-toolbar">
        									    <nav class="nav flex-column">
        									        <a class="nav-link" style="display: block; margin-top: 20px;" :class="{ 'active': bm.mostrar_comentarios }" @click.prevent="activar_comentarios(bm.identificador_detalle)" href="">
        									            <span class="nav-icon"><i class="flaticon2-chat-1"></i></span>
        									            <span class="nav-text">Comentarios</span>
        									            <div v-if="bm.mostrar_comentarios">
															{{ bm.COMENTARIOS || 'Sin comentarios' }}
        									            </div>
        									        </a>
													<!--begin: Manejo de condiciones para mostrar el contenido de la columna "RESUMEN, según corresponda"-->
        									        <a class="nav-link" style="display: block; margin-top: 20px;" :class="{ 'active': bm.mostrar_resumen }" @click.prevent="activar_resumen(bm.identificador_detalle)" href="">
    													<span class="nav-icon"><i class="flaticon2-paper"></i></span>
    													<span class="nav-text">Resumen</span>
    													<div v-if="bm.mostrar_resumen">
															<!--Condición para evaluar si el resumen es de un ingreso nuevo-->
        													<div v-if="bm.ID_INGRESO !=null && bm.RESUMEN === ''" class="text-center">
        													    <span style="color: #333;" class="text-justify">
																	Creación del ingreso, sin información de proveedor o cliente (por ser un ingreso directo)<br>
																	Con un saldo de: ${{ bm.MONTO_NUEVO }}
																</span>
        													</div>
															<!--Condición para evaluar si el resumen es de un egreso nuevo-->
															<div v-else-if="bm.ID_EGRESO !=null && bm.RESUMEN === ''" class="text-center">
        													    <span style="color: #333;" class="text-justify">
																	Creación del egreso, sin información de proveedor o cliente (por ser un egreso directo)<br>
																	Con un saldo de: ${{ bm.MONTO_NUEVO }}
																</span>
        													</div>
															<!--Condición para evaluar si el resumen ya sea de un ingreso o egreso fue actualizado y mostrar su contenido
																O si fue creado directamente con un texto en la columna -->
        													<div v-else>
        													    <span class="text-muted">
																	{{ bm.RESUMEN ? bm.RESUMEN.trim() !== '' ? bm.RESUMEN.replace('FORMA', 'Tipo de pago') : 'Sin resumen' : 'Sin resumen' }}
																</span>
        													</div>
    													</div>
													</a>
													<!--end: Manejo de condiciones para mostrar el contenido de la columna "RESUMEN, según corresponda"-->
        									    </nav>
        									</div>
    									</td>
										<!--end: Columnas para la descripción (Comentarios y Resumen)-->
										<td>
                                            <div>Creado en: <span class="text-muted"> {{bm.FECHA_CREACION}} </span> </div>
                                            <div>Creado por: <span class="text-muted"> {{bm.USUARIO_CREACION}} </span></div> <br>

                                            <div>Actualizado en: <span class="text-muted"> {{bm.FECHA_ACTUALIZACION}} </span></div>
                                            <div>Actualizado por: <span class="text-muted">{{bm.USUARIO_ACTUALIZACION}}</span></div>
                                        </td>

										<td>
											<div>Fecha movimiento: <span class="text-muted"> {{bm.FECHA_MOVIMIENTO}} </span> </div>
                                            <div>Por: <span class="text-muted"> {{bm.USUARIO_MOVIMIENTO}} </span></div> <br>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
                        		</template>
							</tbody>
						</table>
						<!--end: Datatable-->

						<div v-if="bitacora_movimientos.length > 0" class="col-12">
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