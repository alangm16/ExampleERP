<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Cuentas por cobrar</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" class="form-control" v-model="busqueda" v-on:keyup.enter="buscar()" placeholder="Buscar por id, orden">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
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
										<label>Elige un cliente</label> <br>
										<select @click="" class="form-control form-control-sm form-control-solid" data-var-name="cliente_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente"  v-select2-appsearch>
											<option :value="null">Todos los clientes</option>
											<option v-for="cliente in lista_clientes" :value="cliente.ID">{{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
										</select>
									</div>
									<div class="form-group">
										<label>Elige un status</label> <br>
										<select @click="" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" data-var-name="status_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un status" v-select2-appsearch>
											<option :value="null">Todos los status</option>
											<option v-for="status in lista_status" :value="status">{{status}}</option>
										</select>
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige un almacén</label> <br>
										<select @click="" class="form-control form-control-sm form-control-solid" data-var-name="almacen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén"  v-select2-appsearch>
											<option :value="null">Todos los almacenes</option>
											<option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
										</select>
									</div>
                                    <div class="form-group">
										<label>Elige una forma de pago</label> <br>
										<select @click="" class="form-control form-control-sm form-control-solid" data-var-name="tipo_cobro_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén"  v-select2-appsearch>
											<option :value="null">Todas las formas de pago</option>
											<option v-for="cobro in lista_tipo_cobro" :value="cobro.ID">{{ cobro.NOMBRE }}</option>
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
			<!-- END: Filtros de búsqueda -->
		</div>
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar una cuenta de cobro"> Agregar cuenta </a>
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
						<table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas">
							<thead>
								<tr>
									<th>ID</th>
									<th>ORDEN</th>
									<th>ALMACEN</th>
									<th>TIPO</th>
									<th>RESUMEN $</th>
									<th>ESTADO</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_cuentas.length > 0">
									<tr v-for="cuenta in lista_cuentas" role="row" class="odd">
										<td>{{cuenta.ID}}</td>
										<td>
											{{cuenta.ORDEN??'Sin orden de compra'}} <br>
											<span class="text-muted"> A la orden de: {{cuenta.CLIENTE}}</span>
										</td>
										<td>{{cuenta.ALMACEN}}</td>
										<td>{{cuenta.TIPO}}</td>
										<td>
                                            Por cobrar: {{cuenta.SALDO}} <br>
                                            De: {{cuenta.MONTO_PAGABLE}}<br>
                                            <div class="dropdown-divider"></div>
                                            <span class="text-muted"> Total inicial: {{cuenta.MONTO_TOTAL}} </span><br>
                                        </td>
										<td>
                                            <strong> {{cuenta.STATUS}} </strong> <br>
                                            <span class="text-muted"> Actualizado:  {{cuenta.FECHA_ACTUALIZACION}} </span> <br>
                                            <span class="text-muted"> Creado:  {{cuenta.FECHA_CREACION}} </span> <br>
                                        </td>
										<td class="text-center">
											<div class="btn-group dropdown" v-if="cuenta.STATUS!= 'CANCELADO'">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="revisar_detalle_orden(cuenta.ID)">Revisar</a>
													<a class="dropdown-item" v-if="cuenta.STATUS!='CANCELADO' && cuenta.STATUS!='PAGADO'" @click="show_modal_editar(cuenta.ID, cuenta.STATUS, cuenta.ID_CLIENTE, cuenta.ID_ALMACEN, cuenta.ID_TIPO_CUENTA, cuenta.MONTO_TOTAL, cuenta.MONTO_PAGABLE, cuenta.SALDO, cuenta.ORDEN)">Modificar</a>
													<a class="dropdown-item" v-if="cuenta.STATUS!='BORRADOR' && cuenta.STATUS!= 'CANCELADO' && cuenta.STATUS!='PAGADO'" @click="agregar_pago_cuenta(cuenta.ID, cuenta.DETALLABLE, cuenta.ORDEN, cuenta.SALDO)">Agregar cobro (ingreso)</a>
                                                </div>
											</div>
											<div v-else class="font-weight-bolder font-size-lg text-center">
												-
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
						
						<!-- BEGIN::Form de control para operar acciones de una cuenta en otras vistas -->
						<form id="form-operar-cuenta" method="POST" action="" style="display:none;">
							<input type="hidden" id="id_cuenta" name="id_cuenta" value="">
						</form>
						<!-- END::Form de control para operar acciones de una cuenta en otras vistas -->

						<div v-if="lista_cuentas.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-10" >
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid mr-6 my-auto ml-1" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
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

<!-- Modal-->
<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Nueva cuenta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
				<div class="row">
					<div class="col-6">
						<div class="form-group">
							<label class="d-block">
								Status <span class="text-danger">*</span>
							</label>
							<select @click="" class="form-control" v-model="status_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un status">
								<option :value="null" v-if="operacion=='insertar'">Todos los status</option>
								<option v-for="status in lista_status" :value="status">{{status}}</option>
							</select>
							<span class="form-text text-muted">
								Status actual de la cuenta (si es nueva, se sugiere confirmado)
							</span>
						</div>
						<div class="form-group">
							<label class="d-block">
								Elige el tipo/forma de pago<span class="text-danger">*</span>
							</label>
							<select class="form-control" v-model="cuenta_elegida" :disabled="operacion == 'editar'" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una forma de pago de la cuenta">
								<option :value="null" v-if="operacion == 'insertar'">Elige un tipo de pago</option>
                                <option v-for="cuenta in lista_tipos_cuentas" :value="cuenta.ID">{{ cuenta.NOMBRE }}</option>
							</select>
                            
							<span class="form-text text-muted">
								Tipo de cuenta (contado, crédito, o parcialidades)
							</span>
						</div>
						<div class="form-group">
							<label>
								Monto total <span class="text-danger">*</span>
							</label>
							<input type="number" v-model="monto_total" class="form-control" :disabled="operacion=='editar'" min="0">
							<span class="form-text text-muted">
								Total inicial de la cuenta
							</span>
						</div>
						
						
					</div>

					<div class="col-6" style="max-height: 70vh; overflow-y: auto;">
						<div class="form-group">
							<label class="d-block">
								Selecciona un cliente de la lista <span class="text-danger">*</span>
							</label>
							<select @click="" class="form-control" v-model="cliente_elegido" :disabled="operacion=='editar'" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente">
								<option :value="null" v-if="operacion == 'insertar'">Elige un cliente</option>
								<option v-for="cliente in lista_clientes" :value="cliente.ID">{{ cliente.NOMBRE }} ({{ cliente.CLAVE }})</option>
							</select>
							<span class="form-text text-muted">
								Proveedor al que se le pagará esta cuenta.
							</span>
						</div>
						<div class="form-group">
							<label class="d-block">
								Selecciona un almacén
							</label>
							<select @click="" class="form-control" v-model="almacen_elegido" :disabled="operacion=='editar'" data-toggle="tooltip" data-placement="top" data-original-title="¿De qué almacén es la cuenta?">
								<option :value="null" v-if="operacion == 'insertar'">Elige un almacen</option>
								<option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
							</select>
							<span class="form-text text-muted">
								Almacén al que pertenece/corresponde la cuenta <br> {{operacion=='insertar'? 'Si es una cuenta general (usualmente casa matriz), no elija almacén' : ''}}
							</span>
						</div>
						<div class="form-group" v-if="operacion=='editar'">
							<label>
								Total pagable
							</label>
							<input type="number" v-model="monto_pagable" class="form-control" :disabled="operacion=='editar' && status_elegido == 'BORRADOR' && status_elegido != 'PAGADO'">
							<span class="form-text text-muted">
								Monto que realmente se terminará pagando
							</span>
						</div>						
					</div>
				</div>
				<div class="form-group" v-if="operacion=='editar'">
					<label>
						Saldo
					</label>
					<input type="number" v-model="saldo" class="form-control" disabled>
					<span class="form-text text-muted">
						Monto que aun falta por pagar
					</span>
				</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-agregar-pago" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar pago a cuenta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
				<div class="row">
					<div class="col-6">
						<div class="form-group">
							<label>
								Método/Forma de pago <span class="text-danger">*</span>
							</label>
							<select @click="" class="form-control" v-model="forma_pago_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona la forma en que se pagará la cuenta">
								<option :value="null">Elige una forma de pago</option>
								<option v-for="forma_pago in lista_formas_pago" :value="forma_pago.ID">{{forma_pago.NOMBRE}}</option>
							</select>
							<span class="form-text text-muted">
								Forma en que se realizó este pago
							</span>
						</div> 
					</div>
					<div class="col-6">
						<div class="form-group">
							<label>
								Monto del pago <span class="text-danger">*</span>
							</label>
							<input type="number" v-model="monto" class="form-control">
							<span class="form-text text-muted">
								Monto total del pago que se registrará
							</span>
						</div>
					</div>				
					<div class="col-12">
						<div class="form-group">
							<label>
								Referencia
							</label>
							<input type="text" v-model="referencia" class="form-control" placeholder="Agrega una referencia (del pago, voucher, CEP, etc...)">
							<span class="form-text text-muted">
								Agrega alguna descripción o comentarios del pago realizado
							</span>
						</div>
					</div>
					
					<div class="col-12">
						<div class="form-group">
							<label>
								Descripción
							</label>
							<input type="text" v-model="descripcion" class="form-control" placeholder="Agrega alguna descripción o comentarios del pago realizado">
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

<script>
    var global_id_orden_venta = '<?= $_REQUEST['id_orden_venta'] ?? null ?>';
</script>