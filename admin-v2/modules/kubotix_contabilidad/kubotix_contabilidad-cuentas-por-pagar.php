<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Cuentas por pagar</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="d-flex align-items-center">
				<div class="ml-2 btn-group">
					<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						+ 
						<i class="fas fa-filter icon-sm"></i>
						Filtros
					</button>
					<div class="dropdown-menu dropdown-menu-lg"  @click.stop="" style="min-width: 35vw;">
						<form class="px-6 py-6">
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
								<div class="dropdown-divider col-12 mb-2"></div>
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
								<div class="dropdown-divider col-12 mb-2"></div>
								<div class="col-6">
									<div class="form-group">
										<label>Tipo de cuenta</label> <br>
										<select @click="" class="form-control form-control-sm form-control-solid" data-var-name="tipo_cuenta_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un tipo de cuenta"  v-select2-appsearch>
											<option :value="null">Todos los tipos</option>
											<option v-for="tipo_cuenta in lista_tipos_cuentas" :value="tipo_cuenta.ID">{{ tipo_cuenta.NOMBRE }}</option>
										</select>
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Status</label> <br>
										<select @click="" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" data-var-name="status_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un status" v-select2-appsearch>
											<option :value="null">Todos los status</option>
											<option v-for="status in lista_status" :value="status">{{status}}</option>
										</select>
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
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar órden de entrada"> Agregar cuenta </a>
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
											<span class="text-muted"> A la orden de: {{(!cuenta.PROVEEDOR || cuenta.PROVEEDOR == ""? cuenta.NOMBRE_PROVEEDOR:cuenta.PROVEEDOR)}}</span>
										</td>
										<td>{{cuenta.ALMACEN}}</td>
										<td>{{cuenta.TIPO}}</td>
										<td>
                                            Por pagar: {{cuenta.SALDO}} <br>
                                            De: {{cuenta.MONTO_PAGABLE}}<br>
                                            <div class="dropdown-divider"></div>
                                            <span class="text-muted"> Total inicial: {{cuenta.MONTO_TOTAL}} </span><br>
                                            <span class="text-muted" v-if="cuenta.MONTO_ESTIMADO"> Total estimado: {{cuenta.MONTO_ESTIMADO}} </span><br>
                                        </td>
										<td>
                                            <strong> {{cuenta.STATUS}} </strong> <br>
                                            <span class="text-muted"> Actualizado:  {{cuenta.FECHA_ACTUALIZACION}} </span> <br>
                                            <span class="text-muted"> Creado:  {{cuenta.FECHA_CREACION}} </span> <br>
                                        </td>
										<td class="text-center">
											<div class="btn-group dropdown" v-if="permiso_detalle">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="revisar_detalle_orden(cuenta.ID)" v-if="permiso_detalle">Revisar</a>
													<a class="dropdown-item" @click="show_modal_editar(cuenta.ID, cuenta.STATUS, cuenta.ID_PROVEEDOR, cuenta.ID_ALMACEN, cuenta.ID_TIPO_CUENTA, cuenta.MONTO_ESTIMADO, cuenta.MONTO_TOTAL, cuenta.MONTO_PAGABLE, cuenta.SALDO)"> {{ (cuenta.STATUS === 'PAGADO' || cuenta.STATUS === 'CANCELADO') ? 'Archivos' : 'Modificar' }} </a>
													<a class="dropdown-item" v-if="cuenta.STATUS != 'BORRADOR' && cuenta.STATUS != 'CANCELADO' && cuenta.STATUS != 'PAGADO'" @click="agregar_pago_cuenta(cuenta.ID, cuenta.DETALLABLE, cuenta.ORDEN)"> Agregar pago (egreso) </a>
													
													<div class="dropdown-divider" v-if="PERMISO_ELIMINACION && puedeModificar(cuenta.FECHA_CREACION) && FEATURE_NUBEESTANCIA"></div>
													<a class="dropdown-item text-danger" @click="eliminar_cuenta_por_pagar(cuenta.ID)" v-if="PERMISO_ELIMINACION && puedeModificar(cuenta.FECHA_CREACION) && FEATURE_NUBEESTANCIA"><strong>Eliminar</strong></a>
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
									<div class="mr-6 my-auto ml-3" >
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
							<select class="form-control" v-model="status_elegido" :disabled="status_elegido === 'CANCELADO' || status_elegido === 'PAGADO'" :data-toggle="operacion != 'editar'? 'tooltip' : ''" :data-placement="operacion != 'editar'? 'top' : ''" :data-original-title="operacion != 'editar'? 'Selecciona un status' : ''">								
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
							<select class="form-control" v-model="cuenta_elegida" :disabled="operacion=='editar'" :data-toggle="operacion != 'editar'? 'tooltip' : ''" :data-placement="operacion != 'editar'? 'top' : ''" :data-original-title="operacion != 'editar'? 'Selecciona la forma de pago de la cuenta' : ''">
								<option :value="null" v-if="operacion == 'insertar'">Elige un tipo de pago</option>
								<option v-for="cuenta in lista_tipos_cuentas" :value="cuenta.ID">{{ cuenta.NOMBRE }}</option>
							</select>
							<span class="form-text text-muted">
								Tipo de cuenta (contado, crédito, diferido o parcialidades, etc...)
							</span>
						</div>
						<div class="form-group">
							<label>
								Monto total <span class="text-danger">*</span>
							</label>
							<input type="number" v-model="monto_total" class="form-control" :disabled="operacion=='editar'">
							<span class="form-text text-muted">
								Total inicial de la cuenta {{monto_estimado? ('de un estimado de ' + monto_estimado) : '' }}
							</span>
						</div>
						<div class="form-group" v-if="operacion=='editar'">
							<label>
								Total pagable
							</label>
							<input type="number" v-model="monto_pagable" class="form-control" :disabled="operacion=='editar' && (status_elegido == 'PAGADO' || status_elegido == 'CANCELADO' || status_elegido == 'BORRADOR')">
							<span class="form-text text-muted">
								Monto que realmente se terminará pagando
							</span>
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

					<div class="col-6" style="max-height: 70vh; overflow-y: auto;">
						<div class="form-group">
							<label class="d-block">
								Selecciona un proveedor de la lista <span class="text-danger">*</span>
							</label>
							<select @click="" class="form-control" v-model="proveedor_elegido" :disabled="operacion=='editar'" :data-toggle="operacion != 'editar'? 'tooltip' : ''" :data-placement="operacion != 'editar'? 'top' : ''" :data-original-title="operacion != 'editar'? 'Selecciona un proveedor' : ''">
								<option :value="null" v-if="operacion == 'insertar'">Elige un proveedor</option>
								<option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option>
							</select>
							<span class="form-text text-muted">
								Proveedor al que se le pagará esta cuenta.
							</span>
						</div>
						<div class="form-group">
							<label class="d-block">
								Selecciona un almacén
							</label>
							<select @click="" class="form-control" v-model="almacen_elegido" :disabled="operacion=='editar'" :data-toggle="operacion != 'editar'? 'tooltip' : ''" :data-placement="operacion != 'editar'? 'top' : ''" :data-original-title="operacion != 'editar'? '¿De qué almacén es la cuenta?' : ''">
								<option :value="null" v-if="operacion == 'insertar'">Elige un almacen</option>
								<option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
							</select>
							<span class="form-text text-muted">
								Almacén al que pertenece/corresponde la cuenta <br> {{operacion=='insertar'? 'Si es una cuenta general (usualmente casa matriz), no elija almacén' : ''}}
							</span>
						</div>
						<div class="form-group">
							<div class="row">
								<div class="col-8">
									<label>
										Sube diferentes archivos relacionados a la cuenta
									</label>
								</div>
								<div class="col-4">
									<label>
										<a class="btn btn-light-primary" @click="agregar_archivo" > + Añadir</a>
									</label>
								</div>
							</div>
						</div>
						<div class="form-group" v-for="(archivo, index) in lista_archivos" :key="archivo.CONTROL">
							<div class="row">
								<div class="col-8">
									<input type="text" maxlength="100" v-model="archivo.IDENTIFICADOR" class="form-control" placeholder="Identificador/Nombre del archivo">
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-primary ml-4" @click="limpiar_dropzone(index)">
										<i class="fa fa-eraser icon-nm"></i>
									</a>
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-danger ml-4" @click="quitar_archivo(index)"> 
										<i class="far fa-trash-alt icon-nm"></i>
									</a>
								</div>
							</div>
							<div :id="'dropzone-archivo-' + archivo.CONTROL" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
								<div class="dropzone-msg dz-message needsclick" >
									<h3 class="dropzone-msg-title" v-if="archivo.ID == ''">
										1 Solo archivo: xml, txt, xlsx o PDF.
									</h3> 
									<div v-else>
										<i :class="archivo.FILETYPE_ICON" class="icon-3x"> </i> <br>
										<span class="text-muted">{{identificador_extension(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)}}</span>
									</div>
									
									<span class="dropzone-msg-desc" v-if="archivo.ID == ''">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
								</div>
							</div>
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

<!-- Modal-->
<div class="modal fade" id="vue-modal-agregar-pago" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" data-app>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo-agregar-pago">Nueva cuenta</h5>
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
							<select @click="" class="form-control" v-model="forma_pago_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona la forma en la que se pagará la cuenta">
								<option :value="null">Elige una forma de pago</option>
								<option v-for="forma_pago in lista_formas_pago" :value="forma_pago">{{forma_pago}}</option>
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

					<div class="col-6" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
						<div class="form-group">
							<label>
								Categoría primaria <span class="text-danger">*</span>
							</label>
							<!-- <select @click="" class="form-control" v-model="categoria_primaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categoría">
								<option :value="null">Elige una categoría</option>
								<option v-for="categoria in lista_categorias" :value="categoria.ID" v-if="categoria.TIPO == 'EGRESO' && categoria.ORDEN == 1">{{categoria.NOMBRE_CATEGORIA}}</option>
							</select> -->
							<v-autocomplete
											id="categoria_primaria"
											v-model="categoria_primaria"
											:items="filtar_categorias(1)"
											item-value="ID"
											item-text="NOMBRE_CATEGORIA"
											outlined
											dense
											clearable
											placeholder="Selecciona una categorización"
											:rules="[v => !!v || 'Seleccione una Categoría Primaria']"
							></v-autocomplete>
							<span class="form-text text-muted">
								Categoría principal del egreso
							</span>
						</div>
					</div>
					<div class="col-6" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
						<div class="form-group">
							<label>
								Categoría secundaria <span class="text-danger">*</span>
							</label>
							<!-- <select @click="" class="form-control" v-model="categoria_secundaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categoría">
								<option :value="null">Elige una categoría</option>
								<option v-for="categoria in lista_categorias" :value="categoria.ID" v-if="categoria.TIPO == 'EGRESO' && categoria.ORDEN == 2">{{categoria.NOMBRE_CATEGORIA}}</option>
							</select> -->
							<v-autocomplete
                                            id="categoria_secundaria"
                                            v-model="categoria_secundaria"
                                            :items="filtar_categorias(2)"
                                            item-value="ID"
                                            item-text="NOMBRE_CATEGORIA"
                                            outlined
                                            dense
                                            clearable
                                            placeholder="Selecciona una categorización"
                                            :rules="[v => !!v || 'Seleccione una Categoría Secundaria']"
                                ></v-autocomplete>
							<span class="form-text text-muted">
								Categoría secundaria del egreso
							</span>
						</div>
					</div>

					<div class="col-6" v-if="permiso_mov_historico">
						<div class="form-group">
							<label>
								Asigna la fecha histórica<span class="text-danger">*</span>
							</label>
							<label class="checkbox-list">
									<div class="checkbox" >
											<input type="checkbox" name="Checkboxes"  v-model="check_fecha_historica" />
											<span> </span>
											<label class="form-check-label">
													Fecha histórica
											</label>
									</div>
									<div class="input-group" v-if="check_fecha_historica" >
											<input
											type="datetime-local"
											placeholder="Ingrese Fecha"
											class="form-control"
											v-model="fecha_historica"
											:max="fecha_hoy"
											/>
									</div>
							</label>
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
						<div class="form-group">
							<label>
								Documento
							</label>
							<select class="form-control"
									v-model="documento_elegido"
									data-toggle="tooltip"
									data-placement="top"
									data-original-title="Selecciona el documento">
								<option :value="null">Selecciona el documento</option>
								<option v-for="doc in lista_documentos"
										:key="doc.ID_DOCUMENTO"
										:value="doc.ID_DOCUMENTO">
									{{ doc.NOMBRE }}
								</option>
							</select>
							<span class="form-text text-muted">
								Documento asociado al egreso (opcional)
							</span>
						</div>
						<div class="form-group">
							<label>
								Nombre del archivo
							</label>
							<input type="text" v-model="identificador_archivo" class="form-control">
							<span class="form-text text-muted">
								Dejar vacío este campo si no se piensa adjuntar un archivo
							</span>
						</div>
						<div id="dropzone-archivo-egreso" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4" v-show="identificador_archivo!=''">
							<div class="dropzone-msg dz-message needsclick" >
								<h3 class="dropzone-msg-title">
									1 Solo archivo: xml, txt, xlsx o PDF, jpg, jpeg, gif, png
								</h3> 
								<span class="dropzone-msg-desc">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
							</div>
						</div>
						<br>
						<div class="form-group" v-if="permiso_archivos && identificador_archivo!=''">
							<div class="row">
								<div class="col-8">
									<label>
										Sube diferentes archivos relacionados a la cuenta
									</label>
								</div>
								<div class="col-4">
									<label>
										<a class="btn btn-light-primary" @click="agregar_archivos" > + Añadir</a>
									</label>
								</div>
							</div>
						</div>
						<div class="form-group" v-for="(archivo, index) in lista_archivos" :key="archivo.CONTROL">
							<div class="row">
								<div class="col-8">
									<input type="text" maxlength="100" v-model="archivo.IDENTIFICADOR" class="form-control" placeholder="Identificador/Nombre del archivo">
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-primary ml-4" @click="limpiar_dropzones(index)">
										<i class="fa fa-eraser icon-nm"></i>
									</a>
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-danger ml-4" @click="quitar_archivos(index)"> 
										<i class="far fa-trash-alt icon-nm"></i>
									</a>
								</div>
							</div>
							<div :id="'dropzone-archivo-' + archivo.CONTROL" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
								<div class="dropzone-msg dz-message needsclick" >
									<h3 class="dropzone-msg-title" v-if="archivo.ID == ''">
										1 Solo archivo: xml, txt, xlsx o PDF.
									</h3> 
									<div v-else>
										<i class="icon-3x"> </i> <br>
										<span class="text-muted">{{identificador_extension(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)}}</span>
									</div>
									
									<span class="dropzone-msg-desc" v-if="archivo.ID == ''">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
								</div>
							</div>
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