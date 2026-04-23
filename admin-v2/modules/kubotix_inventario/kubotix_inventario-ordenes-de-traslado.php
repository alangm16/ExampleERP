<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak >
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" v-if="permiso_concedido">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">
				Órdenes de traslado
				<span style="font-size: 1em; cursor: pointer"
					data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
					title="¿Qué es una orden de compra?" data-content="Es un pedido de mercancía que se le hace a alguno de tus proveedores para alguna bodega o sucursal">
					<sup>?</sup>
				</span>
			</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- BEGIN: Filtros de búsqueda -->
            <div class="d-flex align-items-center">
				<div class="ml-5" style="width: 275px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="buscar" id="kt_subheader_search_form" placeholder="Busca por código completo o parcial" class="form-control">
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
				<div class="ml-2" style="width: 175px;">
					<select @click="" class="form-control form-control-sm form-control-solid" data-var-name="tipo_orden_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un tipo de órdenes" v-select2-appsearch>
						<option :value="null">Todas las ordenes</option>
						<option v-for="tipo_orden in tipo_ordenes" :value="tipo_orden.CODIGO">{{ tipo_orden.CODIGO }} - {{ tipo_orden.NOMBRE }}</option>
					</select>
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
										<label>Elige el almacén de origen</label> <br>
										<select class="select-2-filtros form-control form-control-sm form-control-solid" data-var-name="almacen_origen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona el almacén de origen" v-select2-appsearch>
											<option :value="null"> Todos los almacenes </option>
											<option v-for="almacen in lista_almacenes_origen" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{almacen.CLAVE}})</option>
										</select>
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige el almacén de destino</label> <br>
										<select class="select-2-filtros form-control form-control-sm form-control-solid" data-var-name="almacen_destino_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén de destino" v-select2-appsearch>
											<option :value="null"> Todos los almacenes </option>
											<option v-for="almacen in lista_almacenes_destino" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{almacen.CLAVE}})</option>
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
										<input type="date" class="form-control form-control-sm"  v-model="fecha_final">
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
			<!-- END: Filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar orden de entrada"> Agregar orden </a>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="height: 100%;" >
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;" v-if="permiso_concedido">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-ordenes-traslado">
							<thead>
								<tr >
									<th style="width: 15%!important;">FOLIO</th>
									<th style="width: 12%!important;">ALMACÉN ORIGEN</th>
									<th style="width: 12%!important;">ALMACÉN DESTINO</th>
									<th style="width: 12%!important;">
										ENVÍO 
										<span style="font-size: 1em; cursor: pointer"
											data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
											title="Campo: PROGRAMADO" data-content="Fecha estimada en la cuál llegará la mercancía">
											<sup>?</sup>
										</span>
									</th>
									<th style="width: 12%!important;">
										RECEPCIÓN 
										<span style="font-size: 1em; cursor: pointer"
											data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
											title="Campo: PROGRAMADO" data-content="Fecha estimada en la cuál llegará la mercancía">
											<sup>?</sup>
										</span>
									</th>
									<th style="width: 15%!important;">COMENTARIOS</th>
									<th style="width: 11%!important;">
										STATUS
										<span style="font-size: 1em; cursor: pointer"
											data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
											title="Campo: STATUS" data-content="
												CREADA: Estado inicial (borrador)<br><br>
												CONFIRMADA: Orden cofirmada por Proveedor<br><br>
												COMPLETADA: Orden recibida en Almacén<br><br>
												RECHAZADA: Orden rechazada o cancelada<br>
											">
											<sup>?</sup>
										</span>
									</th>
									<th style="width: 11%!important;">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_ordenes.length > 0" >
									<tr role="row" class="odd odd-vertical-top" v-for="orden in lista_ordenes">
										<td > <b> {{orden.CODIGO_INTERNO}} </b> </td>
										<td>
											{{orden.NOMBRE_ALMACEN_ORIGEN}} <br>
											<span class="text-muted">({{orden.CLAVE_ALMACEN_ORIGEN}})</span>
										</td>
										<td>
											{{orden.NOMBRE_ALMACEN_DESTINO}} <br>
											<span class="text-muted">({{orden.CLAVE_ALMACEN_DESTINO}})</span>
										</td>

										<td>
											<span v-if="orden.FECHA_ENVIADO">
												Enviado el: <br> <span class="text-muted">{{orden.FECHA_ENVIADO}}</span>
											</span>

											<span v-if="orden.NOMBRE_USUARIO_ENVIO">
												Por: <br> <span class="text-muted">{{orden.NOMBRE_USUARIO_ENVIO}}</span>
											</span>

											<template v-if="orden.FECHA_ENVIADO"></template>
											<template v-else>
												<span v-if="orden.FECHA_PROGRAMADA_ENVIO">
													Programado al: <br> <span class="text-muted">{{orden.FECHA_PROGRAMADA_ENVIO}}</span>
												</span>
												<span v-else >
													Sin fecha de programación
												</span>
											</template>
										</td>

										<td>

											<span v-if="orden.FECHA_RECIBIDO">
												Recibida el: <br> <span class="text-muted">{{orden.FECHA_RECIBIDO}}</span>
											</span>

											<span v-if="orden.NOMBRE_USUARIO_RECEPCION">
												Por: <br> <span class="text-muted">{{orden.NOMBRE_USUARIO_RECEPCION}}</span>
											</span>

											<template v-if="orden.FECHA_RECIBIDO"></template>
											<template v-else>
												<span v-if="orden.FECHA_ESTIMADA_RECEPCION && !orden.FECHA_RECIBIDO">
													Llegada estimada: <br> <span class="text-muted">{{orden.FECHA_ESTIMADA_RECEPCION}}</span>
												</span>
												<span v-else>
													Sin fecha estimada de llegada
												</span>
											</template>
										</td>

										<td>
											<span v-if="orden.COMENTARIOS">
												{{orden.COMENTARIOS}}
											</span>
											<span v-else class="text-muted">
												Sin comentarios
											</span>
										</td>

										<td>
											<span class="label label-inline label-light-default font-weight-bold">
												{{orden.NOMBRE_STATUS}}
											</span>
										</td>
										<td>
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="revisar_detalle_orden(orden.ID)">Revisar</a>
													<a class="dropdown-item" v-if="orden.NOMBRE_STATUS =='CREADA' && orden.DETALLE_CARGADO == 1" @click="confirmar_orden(orden.ID, orden.CODIGO_INTERNO)">Confirmar</a>
													<a class="dropdown-item" v-if="orden.NOMBRE_STATUS =='CREADA' && orden.DETALLE_CARGADO == 0" @click="cargar_detalle_productos(orden.ID)">Cargar productos</a>
													<a class="dropdown-item" v-if="orden.TIPO == 'RECIBIR' && orden.NOMBRE_STATUS =='ENVIADA'" @click="ir_dar_entrada(orden.ID)">Recibir</a>
													<a class="dropdown-item" v-if="orden.TIPO == 'ENVIAR' && orden.NOMBRE_STATUS =='CONFIRMADA'" @click="id_dar_salida(orden.ID)">Enviar</a>
													<a class="dropdown-item" v-if="orden.NOMBRE_STATUS != 'COMPLETADA' && orden.NOMBRE_STATUS !='CANCELADA'" @click="show_modal_editar(orden)">Editar</a>
											        <div class="dropdown-divider"  v-if="orden.NOMBRE_STATUS =='CREADA' || orden.NOMBRE_STATUS =='CONFIRMADA'" @click=""></div>
													<a class="dropdown-item" v-if="orden.NOMBRE_STATUS !='COMPLETADA' && orden.NOMBRE_STATUS !='CANCELADA'" @click="cancelar_orden(orden.ID, orden.CODIGO_INTERNO)">Cancelar</a>
											        <a class="dropdown-item" v-if="orden.NOMBRE_STATUS =='CREADA' || orden.NOMBRE_STATUS =='CONFIRMADA'" @click="eliminar_orden(orden.ID, orden.CODIGO_INTERNO)">Eliminar</a>
											    </div>
											</div>
										</td>
									</tr>
									<hr/>
								</template>
								<template v-else>
									<tr>
										<td colspan="8" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50">
												<i class="fa fa-info-circle"></i>
												Verifique los parámetros de búsqueda o contacte a su administrador o soporte si considera que se trata de un error
											</h5>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div class="col-12">
							<!--begin::Pagination-->
							<div v-if="lista_ordenes.length > 0" class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" >
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option :value="null">Todos</option>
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
		<input type="hidden" id="id_orden_traslado" name="id_orden_traslado" value="">
	</form>
	<!-- Fin form -->
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" v-if="permiso_concedido">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Nueva orden</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
				<div class="row">
					<div class="col-6 form-group">
						<label>
							Código interno de control<span class="text-danger">*</span>
						</label>
						<input type="text" v-model="codigo_interno" class="form-control" placeholder="p. e. EM-MX-0001" disabled>
						<span class="form-text text-muted">
							Este campo se genera en automático.
						</span>
					</div>
					
					<div class="col-6 form-group">
						<label>
							Selecciona el almacén de origen <span class="text-danger">*</span>
						</label>
						<select @click="" class="form-control" v-model="almacen_origen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" v-bind:disabled="status=='ENVIADA' || status=='COMPLETADA'  || detalle_cargado == 1" >
							<option :value="null" v-if="operacion == 'insertar'">Elige un almacén</option>
							<option v-for="almacen in lista_almacenes_origen" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }}  ({{ almacen.CLAVE }})</option>
						</select>
						<span class="form-text text-muted">
							Almacén desde donde se trasladará la mercancía
						</span>
					</div>
				</div>
				<div class="row">
					<div class="col-6 form-group">
						<label>
							Selecciona el almacén de destino <span class="text-danger">*</span>
						</label>
						<select @click="" class="form-control" v-model="almacen_destino_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" v-bind:disabled="status=='ENVIADA' || status=='COMPLETADA'">
							<option :value="null" v-if="operacion == 'insertar'">Elige un almacén</option>
							<option v-for="almacen in lista_almacenes_destino" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }}  ({{ almacen.CLAVE }})</option>
						</select>
						<span class="form-text text-muted">
							Almacén al que se trasladará la mercancía
						</span>
					</div>
					<div class="col-6 form-group">
						<label>
							Status
						</label>
						<input type="text" v-model="status" class="form-control" disabled>
						<span class="form-text text-muted">
							Estado actual en que se encuentra la orden
						</span>
					</div>
				</div>
				<div class="row">
					<div class="col-6 form-group">
						<label>
							Fecha planificada de envío
						</label>
						<input type="date" v-model="fecha_planificada_envio" class="form-control">
						<span class="form-text text-muted">
							Fecha en que se estima trasladar la mercancía desde el almacén de origen
						</span>
					</div>
					<div class="col-6 form-group">
						<label>
							Fecha estimada de recepción
						</label>
						<input type="date" v-model="fecha_programada_recepcion" class="form-control">
						<span class="form-text text-muted">
							Fecha en que se espera que la mercancía se reciba en el almaçen de destino
						</span>
					</div>
				</div>
				<div class="row">
					<div class="col-6 form-group">
						<label>
							Comentarios
						</label>
						<textarea v-model="comentarios" rows="4" cols="50" class="form-control"></textarea>
						<span class="form-text text-muted">
							Agrega algunos comentarios adicionales a tu orden
						</span>
					</div>
					<div class="col-6 form-group" v-if="operacion=='editar'">
						Creado por: <span class="text-muted">{{usuario_creacion}}</span> <br>
						El: <span class="text-muted">{{fecha_creacion}}</span> <br><br>

						<div v-if="fecha_enviado" class="dropdown-divider w-100"></div>
						<span v-if="fecha_enviado">
							Enviado el: <br> <span class="text-muted">{{fecha_enviado}}</span>
						</span>
						<span v-if="usuario_envio">
							Por: <br> <span class="text-muted">{{usuario_envio}}</span>
						</span>

						<div v-if="fecha_recibido" class="dropdown-divider w-100"></div>
						<span v-if="fecha_recibido">
							Recibida el: <br> <span class="text-muted">{{fecha_recibido}}</span>
						</span>
						<span v-if="usuario_recepcion">
							Por: <br> <span class="text-muted">{{usuario_recepcion}}</span>
						</span>
					</div>
				</div>
            </div>
            <div class="modal-footer">
            	<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>
