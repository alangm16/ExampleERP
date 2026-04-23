<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">
				Cuentas por cobrar
			</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<p class="text-dark mt-2 mb-2 mr-5">
				<b>Cliente:</b> {{nombre_cliente}}
			</p>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div>
				<div class="ml-2" style="width: 200px; display: inline-block;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda" name="BUSQUEDA" v-on:keyup.enter="aplicar_filtros()" id="kt_subheader_search_form" placeholder="Busqueda" data-toggle="tooltip" data-placement="top" data-original-title="Buscar por nombre del producto" class="form-control">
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
					<div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
						<form class="px-8 py-8">
							<div class="row">
								<div class="col-6">
									<div class="form-group">
										<label>A partir de fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_inicial">
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Hasta la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_final">
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="ml-2" style="width: 7%">
				<a @click="aplicar_filtros()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<!-- Terminan filtros de búsqueda -->
			<div class=" ml-0 d-flex align-items-center">
				<a class="font-weight-bold btn-sm px-2 font-size-base ml-1" data-toggle="tooltip" data-placement="top" v-if="total_resultados">{{total_resultados? total_resultados + ' resultados': 'Sin resultados'}}</a>
			</div>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class=" ml-0 d-flex align-items-center">
				<a class=" font-weight-bold btn-sm px-2 font-size-base ml-1" data-container="body" data-toggle="popover" data-placement="right"  data-html="true" title="Total general" data-content="Total general de todas las cuentas de las que se pueden realizar los cobros" v-if="monto_total" style="cursor: help">Total<sup style="font-size: 0.85em;">?</sup>: {{monto_total?? '$ 0.00'}} </a>
			</div>
			<div class=" ml-0 d-flex align-items-center">
				<a class="font-weight-bold btn-sm px-2 font-size-base ml-1" data-container="body" data-toggle="popover" data-placement="right"  data-html="true" title="Total cobrable" data-content="Total general de todo lo que se puede cobrar en las cuentas y productos mostrados en la tabla" v-if="faltante" style="cursor: help">Faltante<sup style="font-size: 0.85em;">?</sup>: {{faltante?? '$0.00'}} </a>
			</div>
			
		</div>
		<div class="d-flex align-items-center">
			<button @click="abrir_modal_corte()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar corte masivo" :disabled="num_a_cobrar <= 0">{{num_a_cobrar > 0 ? num_a_cobrar: ""}} Terminar corte </button>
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
						<table class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th>ID CUENTA</th>
									<th>PRODUCTO</th>
									<th>REMISION</th>
									<th>ENVIADOS</th>
									<th>DETALLE</th>
									<th>A COBRAR</th>
									<th>TOTAL</th>
									<th>PAGO</th>
									<th>FECHA</th>
									<th>ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_items_por_cobrar.length > 0">
									<tr v-for="(info,i) in lista_items_por_cobrar" :key="i" role="row" class="odd">
										<td>{{info.ID_CUENTA_POR_COBRAR}}</td>
										<td>
											{{info.PRODUCTO}}<br>
											<span class="text-muted">({{info.SKU}})</span>
										</td>
										<td>{{info.REMISION}}</td>
										<td>{{info.CANTIDAD_ENVIADA}}</td>
										<td>
											<p class="">Por cobrar: 
												<span>{{info.POR_COBRAR}}</span>
											</p>
											<p class="">Costo:
												<span>{{info.COSTO_INDIVIDUAL}}</span>
											</p>
											
										</td>
										<td>
											<div class="form-group mb-0">
												<input type="number"  class="form-control"  placeholder="Cantidad" inputmode="numeric" min="0" :max="info.POR_COBRAR" v-model="info.CANTIDAD_PRODUCTOS_A_PAGAR" @input="limitar_maximo_entrada_teclado(info)">
												<span class="form-text text-muted">Agrega la cantidad a pagar</span>
											</div>
										</td>
										<td>{{calcular_nuevo_total_por_producto(info)}}</td>
										<td>{{info.PAGO}}</td>
										<td>{{info.FECHA}}</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="agregar_item_a_lista(info)">Agregar</a>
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
<div class="modal fade" id="modal_corte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
		<div class="modal-content">
			<!---Inicia detalle del corte-->
			<template v-if="!pedido_confirmado">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Resumen del Corte</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<table class="table table-separate table-head-custom table-checkable">
						<thead>
							<tr>
								<th>PRODUCTO</th>
								<th>REMISION</th>
								<th>CANTIDAD</th>
								<th>TOTAL</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							<template v-if="datos_transaccion.length > 0">
								<tr v-for="(datos, index) in datos_transaccion" role="row" class="odd">
									<td>{{datos.PRODUCTO}}</td>
									<td>{{datos.REMISION}}</td>
									<td>{{datos.CANTIDAD_POR_PAGAR}}</td>
									<td>{{datos.TOTAL_X_PRODUCTO}}</td>
									<td>
										<button type="button" class="close" @click="quitar_item_de_lista(index)">
											<i class="ki ki-close"></i>
										</button>
									</td>
								</tr>
							</template>
							<template v-else>
								<tr>
									<td colspan="14" class="text-center">
										<h3 class="text-dark-50 my-5"> Sin articulos</h3>
										<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de agregar los articulos para el cobro</h5>
									</td>
								</tr>
							</template>

						</tbody>
					</table>
				</div>
				<div class="modal-footer">
					<!---<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>-->
					<button type="button" class="btn btn-light-primary font-weight-bold" @click="avanzar_a_vista_siguiente()">Aceptar</button>
				</div>
			</template>
			<!---Termina detalle del corte-->

			<!---Inicia Formulario del corte-->
			<template v-else>
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Formulario del Corte</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="modal-body pb-0 col-6">
							<div class="form-group mb-0">
								<label>Comentarios</label>
								<textarea rows="3" v-model="descripcion" class="form-control" placeholder="Descripción"></textarea>
								<small class="form-text text-muted">Comentarios opcionales sobre el cobro.</small>
							</div>
						</div>
						<div class="modal-body pb-0 col-6">
							<div class="form-group mb-0">
								<label>Forma de pago<span class="text-danger">*</span></label>
								<select class="form-control" v-model="forma_de_pago" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona la forma de pago">
									<option disabled selected style="display:none;" value="">Selecciona la forma de pago</option>
									<option>EFECTIVO</option>
									<option>DEPOSITO</option>
									<option>TRANSFERENCIA</option>
								</select>
								<small class="form-text text-muted">Metodo en que se realizó el pago</small>
							</div>
						</div>
						<div class="modal-body pb-0 col-6">
							<div class="form-group mb-0">
								<label>Referencia</label>
								<input type="text" v-model="referencia_elegida" maxlength="100" class="form-control" placeholder="Agrega una referencia (del pago, voucher, CEP, etc...)">
								<small class="form-text text-muted">Referencia de pago</small>
							</div>
						</div>
						<div class="modal-body pb-0 col-6">
							<div class="form-group mb-0">
								<label>Monto total</label>
								<input type="number" class="form-control text-dark" :value="total_global" disabled>
								<small class="form-text text-muted">Total del cobro</small>
							</div>
						</div>
						<div class="modal-body pb-0 col-6" v-if="CNT_GRL_PERMISO_MOV_HISTORICOS">
							<div class="form-group mb-0" >
								<label>Asigna la fecha histórica<span class="text-danger">*</span></label>
								<label class="checkbox-list">
										<div class="checkbox" >
											<input type="checkbox" name="Checkboxes"  v-model="check_fecha_historica" />
											<span> </span>
												Fecha histórica
										</div>
										<div class="input-group" v-if="check_fecha_historica" >
												<input
												type="datetime-local"
												placeholder="Ingrese Fecha"
												class="form-control"
												v-model="fecha_historica"
												v-bind:max="fecha_hoy"
												/>
										</div>
								</label>
							</div>
						</div>
						<div class="modal-body pb-0 col-6" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
							<div class="form-group mb-0">
								<label class="d-block">Categorización Primaria<span class="text-danger">*</span></label>
								<select class="form-control" v-model="categoria_primaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categorización">
									<option disabled selected style="display:none;" value="">Seleccione una categorización</option>
									<option v-for="categoria in lista_categoria" :value="categoria.ID" v-if="categoria.TIPO == 'INGRESO' && categoria.ORDEN == 1">{{categoria.NOMBRE_CATEGORIA}}</option>
								</select>
								<small class="form-text text-muted">Categoría primaria a la que pertenece</small>
							</div>
						</div>
						<div class="modal-body pb-0 col-6" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
							<div class="form-group mb-0">
								<label class="d-block">Categorización Secundaria<span class="text-danger">*</span></label>
								<select class="form-control" v-model="categoria_secundaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categorización">
									<option disabled selected style="display:none;" value="">Seleccione una categorización</option>
									<option v-for="categoria in lista_categoria" :value="categoria.ID" v-if="categoria.TIPO == 'INGRESO' && categoria.ORDEN == 2">{{categoria.NOMBRE_CATEGORIA}}</option>
								</select>
								<small class="form-text text-muted">Categoría secundaria a la que pertenece</small>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-group modal-body pb-0 col-6 m-auto">
							<div class="row">
								<div class="col text-center">
									<label>
										Sube diferentes archivos relacionados al corte
									</label>
									<label>
										<a class="btn btn-light-primary" @click="agregar_archivo" > + Añadir</a>
									</label>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-group modal-body pb-0 col-6" v-for="(archivo, index) in lista_archivos" :key="archivo.CONTROL">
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
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" @click="regresar_a_vista_anterior()">Regresar</button>
					<button type="button" class="btn btn-light-primary font-weight-bold" @click="enviar_datos()">Confirmar</button>
				</div>
			</template>
			<!---Termina Formulario del corte-->
		</div>
	</div>
</div>
<!-- Modal-->

<script>
	var global_id_cliente = '<?= $_POST['id_cliente_salida'] ?? '' ?>';
</script>