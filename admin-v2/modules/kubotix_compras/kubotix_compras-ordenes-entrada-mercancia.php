<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">
				Órdenes de compra
				<span style="font-size: 1em; cursor: pointer"
					data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
					title="¿Qué es una orden de compra?" data-content="Es un pedido de mercancía que se le hace a alguno de tus proveedores para alguna bodega o sucursal">
					<sup>?</sup>
				</span>
			</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div>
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
                                        <label>Elige un proveedor</label> <br>
                                        <select @click="" class="form-control form-control-sm form-control-solid" data-var-name="proveedor_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor" v-select2-appsearch>
                                            <option :value="null">Todos los proveedores</option>
                                            <option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Elige un almacén</label> <br>
                                        <select @click="" class="form-control form-control-sm form-control-solid" data-var-name="almacen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" v-select2-appsearch>
                                            <option :value="null">Todos los almacenes</option>
                                            <option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="dropdown-divider col-12 mb-6"></div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>A partir de fecha ...</label> <br>
                                        <input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_inicial">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Hasta la fecha ...</label> <br>
                                        <input type="date" class="form-control form-control-sm form-control-solid"  v-model="fecha_final">
                                    </div>
                                </div>
                            </div>                      
                        </form>
                    </div>
                </div>
            </div>

			<div class="ml-2" style="width: 7%">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<!-- Terminan filtros de búsqueda -->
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
			<div class="card card-custom" style="height: 100%;">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-ordenes-entrada">
							<thead>
								<tr>
									<th>FOLIO</th>
									<th>PROVEEDOR</th>
									<th>ALMACÉN</th>
									<th>SOLICITADO</th>
									<th>
										PROGRAMADO 
										<span style="font-size: 1em; cursor: pointer"
											data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
											title="Campo: PROGRAMADO" data-content="Fecha estimada en la cuál llegará la mercancía">
											<sup>?</sup>
										</span>
									</th>
									<th>RECIBIDO</th>
									<th>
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
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_ordenes.length > 0">
									<tr v-for="orden in lista_ordenes" role="row" class="odd">
										<td>{{orden.CODIGO}}</td>
										<td>{{orden.PROVEEDOR}}</td>
										<td>{{orden.ALMACEN}}</td>
										<td>{{orden.SOLICITADO}}</td>
										<td v-if="orden.PROGRAMADO_RECIBIDO">{{ orden.PROGRAMADO_RECIBIDO }}</td>
										<td v-else class="text-muted">- Aun sin programar -</td>
										<td v-if="orden.RECIBIDO">{{ orden.RECIBIDO }}</td>
										<td v-else class="text-muted">- Aun no se ha recibido -</td>
										<td>
											<span class="label label-inline label-light-default font-weight-bold">
												{{orden.STATUS}}
											</span>
										</td>
										<td>
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" v-if="orden.DETALLE_CARGADO != 0" @click="revisar_detalle_orden(orden.ID)">Ver detalle</a>
													<a class="dropdown-item" v-if="orden.STATUS != 'RECHAZADA' && orden.STATUS != 'COMPLETADA' && orden.STATUS != 'CONFIRMADA' && orden.STATUS != 'TRANSPORTE' && orden.STATUS != 'PROCESANDO' && orden.DETALLE_CARGADO == 0" @click="opciones_cargar_detalle(orden.ID)">Cargar detalle</a>
													<a class="dropdown-item" v-if="orden.STATUS == 'COMPLETADA' && orden.EXIS_POR_COBRAR == '1' " @click="realizar_devolucion_orden(orden.ID)">Devolución</a>
													<!--a class="dropdown-item" v-if="orden.STATUS == 'COMPLETADA'" @click="">Crear cuenta por pagar</a-->
													<a class="dropdown-item" v-if="orden.STATUS == 'CREADA' && orden.DETALLE_CARGADO ==  '1'" @click="dar_entrada(orden.ID)">Unidades y costos</a>
													<a class="dropdown-item" @click="show_modal_editar(orden.ID, orden.CODIGO, orden.ID_PROVEEDOR, orden.ID_ALMACEN, orden.STATUS, orden.SOLICITADO, orden.PROGRAMADO_RECIBIDO, orden.RECIBIDO, orden.TIPO_INTENCION_PAGO, orden.COMENTARIOS);">Actualizar</a>
													<a class="dropdown-item" v-if="orden.STATUS == 'CREADA' && orden.PRECIO_UNIDAD_CARGADO == '1'" @click="confirmar_orden(orden.ID, orden.CODIGO, orden.ID_PROVEEDOR, orden.ID_ALMACEN, orden.STATUS, orden.SOLICITADO, orden.PROGRAMADO_RECIBIDO, orden.RECIBIDO, orden.TIPO_INTENCION_PAGO, orden.COMENTARIOS, orden.DETALLE_CARGADO);">Confirmar</a>
													<a class="dropdown-item" v-if="orden.STATUS == 'RECIBIDA' && flujo_orden == 'false'" @click="completar_orden(orden.ID, orden.CODIGO, orden.ID_PROVEEDOR, orden.ID_ALMACEN, orden.STATUS, orden.SOLICITADO, orden.PROGRAMADO_RECIBIDO, orden.RECIBIDO, orden.TIPO_INTENCION_PAGO, orden.COMENTARIOS);">Completada</a>
													<a class="dropdown-item" v-if="orden.STATUS == 'RECIBIDA' && flujo_orden == 'true'" @click="dar_entrada(orden.ID)">Confirmar precios</a>
											        <div class="dropdown-divider"  v-if="orden.STATUS != 'COMPLETADA' && orden.STATUS != 'PROCESANDO' && orden.STATUS != 'RECHAZADA' && orden.STATUS != 'TRANSPORTE'"></div>
													<a class="dropdown-item" v-if="orden.STATUS != 'COMPLETADA' && orden.STATUS != 'RECHAZADA' && orden.STATUS != 'CANCELADA'" @click="rechazar_orden(orden.ID, orden.CODIGO, orden.ID_PROVEEDOR, orden.ID_ALMACEN, orden.STATUS, orden.SOLICITADO, orden.PROGRAMADO_RECIBIDO, orden.RECIBIDO, orden.TIPO_INTENCION_PAGO, orden.COMENTARIOS);">Rechazar</a>
											        <a class="dropdown-item" v-if="orden.STATUS == 'CREADA'" @click="eliminar_orden(orden.ID, orden.CODIGO)">Eliminar</a>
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
						<!--end: Datatable-->
						<div v-if="lista_ordenes.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" >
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
	<form id="form-cargar-detalle" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_orden_entrada" name="id_orden_entrada" value="">
	</form>
	<!-- Fin form -->
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Nueva orden</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
				<div class="row">
					<div class="col-6">

						<div class="form-group">
							<label>
								Código interno de control<span class="text-danger">*</span>
							</label>
							<input type="text" v-model="codigo_interno" class="form-control" placeholder="p. e. EM-MX-0001" disabled>
							<span class="form-text text-muted">
								Este campo se genera en automático.
							</span>
						</div>
						
						<div class="form-group">
							<label class="d-block">
								Selecciona un almacén de la lista<span class="text-danger">*</span>
							</label>
							<select :disabled="deshabilitarInputModal" @click="" class="form-control" v-model="almacen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor">
								<option :value="null" v-if="operacion == 'insertar'">Elige un almacén</option>
								<option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }}  ({{ almacen.CLAVE }})</option>
							</select>
							<span class="form-text text-muted">
								Almacén al que llegará la mercancía.
							</span>
						</div>
						<div class="form-group">
							<label>
								Fecha de solicitud <span class="text-danger">*</span>
							</label>
							<input :disabled="deshabilitarInputModal" type="date" v-model="fecha_solicitud" class="form-control" placeholder="p. e. EM-MX-HGO-0001">
							<span class="form-text text-muted">
								Fecha en que se hará la solicitud (o que ya se ha hecho).
							</span>
						</div>
						<div class="form-group">
							<label>
								Fecha programada de recepción 
							</label>
							<input :disabled="deshabilitarInputModal" type="date" v-model="fecha_programada_recepcion" class="form-control" >
							<span class="form-text text-muted">
								Fecha en que se espera recibir la mercancía en el almacén elegido
							</span>
						</div>
						<div class="form-group">
							<label class="d-block">
								Forma de pago<span class="text-danger">*</span>
							</label>
							<select :disabled="operacion == 'editar'" class="form-control" v-model="cuenta_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una forma de intención de pago">
								<option :value="null" v-if="operacion == 'insertar'">Elige un tipo de cuenta</option>
								<option v-for="cuenta in lista_tipos_cuentas" :value="cuenta.ID">{{ cuenta.ID }} - {{ cuenta.NOMBRE }}</option>
							</select>
							<span class="form-text text-muted">
								Tipo de forma de pago, contado, crédito, plazos fijos, etc...
							</span>
						</div>
					</div>

					<div class="col-6">
						<div class="form-group">
							<label class="d-block">
								Selecciona un proveedor de la lista <span class="text-danger">*</span>
							</label>
							<select :disabled="deshabilitarInputModal" @click="" class="form-control" v-model="proveedor_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor">
								<option :value="null" v-if="operacion == 'insertar'">Elige un proveedor</option>
								<option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }}  ({{ proveedor.CLAVE }})</option>
							</select>
							<span class="form-text text-muted">
								Proveedor del que se espera la orden de entrada
							</span>
						</div>
						<div class="form-group">
							<label class="d-block">
								Status<span class="text-danger">*</span>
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
							</label>
							<input :disabled="deshabilitarInputModal" type="text" v-model="status_selected.NOMBRE" class="form-control" disabled>
							<span class="form-text text-muted">
								Status de la orden, se recomienda CREADA si es una orden nueva.
							</span>
						</div>
						<div class="form-group" v-if="operacion == 'editar'">
							<label>
								Fecha real de recepción
							</label>
							<input :disabled="deshabilitarInputModal" type="date" v-model="fecha_recepcion" class="form-control">
							<span class="form-text text-muted">
								Fecha en que realmente se ha recibido la mercancía
							</span>
						</div>
						<div class="form-group" v-if="operacion == 'editar'">
							<label>
								Hora de la recepción de la mercancía
							</label>
							<input :disabled="deshabilitarInputModal" type="time" v-model="hora_recepcion" class="form-control">
							<span class="form-text text-muted">
								Hora en que se ha recibido la mercancía
							</span>
						</div>
						<div class="form-group">
							<label>
								Comentarios
							</label>
							<textarea v-model="comentarios" rows="3" class="form-control"></textarea>
							<span class="form-text text-muted">
								Comentarios adicionales acerca de la orden de compra
							</span>
						</div>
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