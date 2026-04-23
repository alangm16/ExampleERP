<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
    <!--begin::Subheader-->
	
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Prepagos
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center">
                    <span class="text-dark-50 font-weight-bold">GolfHub</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details--> 
			<!--begin::Buttons-->
            <div class="d-flex">
                <button @click="crearPrepago()" class="btn btn-outline-success btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Crear">
                    Crear
                </button>
            </div>
            <!--end::Buttons-->
        </div>
    </div>
    <!--end::Subheader-->
	<!--begin::Modal -->
	<div class="modal fade" id="modal-nuevo-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-usuario-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-usuario-label">Usuarios</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtNombre" v-model="usuario_a_agregar.NOMBRE" class="form-control" type="text">
								</div>      
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Email</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtEmail" v-model="usuario_a_agregar.EMAIL" class="form-control" type="text">
								</div>      
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">WhatsApp</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtWhatsApp" v-model="usuario_a_agregar.WHATSAPP" class="form-control" type="text">
								</div>      
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de nacimiento</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtFecha" v-model="usuario_a_agregar.FECHA_NACIMIENTO" class="form-control" type="date" >
								</div>      
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Pais</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtPais" v-model="usuario_a_agregar.PAIS" class="form-control" type="text" >
								</div>      
							</div>
						</div>
						
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_usuario()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<!--end::Modal -->
	<!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid"> 
                <!--begin::Card-->
                <div class="card card-custom">
                    <div class="card-body">
                        <div class="row justify-content-center py-10 px-8 py-lg-12 px-lg-10">
							<div class="form">
								<!--begin::v-cloak Seccion 1 Formulario Prepago-->
								<div v-cloak>
									<!--begin::Paso 1-->
									<div class="col-12 mt-10 p-10 rounded border">
										<!--begin::Buttons-->	
										<div class="text-right">
											<button id="agregar_usuario" class="btn btn-outline-success btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Crear Usuario">
												Agregar Usuario
											</button>
										</div>
										<!--end::Buttons-->
										<h3 class="mb-10 font-weight-bold text-dark mb-10 text-center">
											Introduce los datos del cliente
										</h3>
										<hr class="w-100">
										<div class="form-group row">
											<div class="col-11">
												<label>Correo:</label>
												<div class="input-group">
													<input v-model="cliente.EMAIL" type="txt" class="form-control" placeholder="E-mail" disabled />
													<div class="input-group-append">
														<button class="btn btn-outline-primary" @click="buscarCliente(cliente)" data-toggle="tooltip" data-placement="top" title="Buscar cliente"><i class="fas fa-search"></i></button>
													</div>
												</div>
											</div>
											<div class="col-11">
												<label>Nombre:</label>
												<input v-model="cliente.NOMBRE" type="txt" class="form-control" placeholder="Nombre completo" disabled />
											</div>

											<div class="col-11">
												<label>Whatsapp:</label><br>
												<input v-model="cliente.WHATSAPP" type="tel" class="form-control" placeholder="WhatsApp" id="whatsapp" disabled>
											</div>
										</div>
									</div>
									<!--end::Paso 1-->
									<!--begin::Paso 2-->
									<div class="col-12 mt-10 p-10 rounded border">
										<h3 class="text-center font-weight-bold text-dark mb-10">Configuración del paquete</h3>
										<hr class="w-100">
										<div class="row mt-10 mb-5">
											<div class="col-4 col-sm-12 col-md-4">
												<label>Visitas</label>
												<select class="form-control" v-model="visitasSeleccionadas" @change="datosPaquete">
													<option placeholder="Visitas" v-for="visita in visitas" :value="visita">{{ visita }}</option>													
												</select>
											</div>
											<div class="col-4 col-sm-12 col-md-4">
												<label>Vigencia</label>
												<input v-model="paquete.VIGENCIA" type="txt" class="form-control" placeholder="Vigencia" disabled />
											</div>
											<div class="col-4 col-sm-12 col-md-4">
												<label>Precio</label>
												<input v-model="paquete.PRECIO" type="txt" class="form-control" placeholder="Precio" disabled />
											</div>
											<div class="col-4 col-sm-12 col-md-4">
												<label>VISITAS DE REGALO</label>
												<input v-model="paquete.DIAS_REGALO" type="txt" class="form-control" placeholder="Visitas Regalo" disabled />
											</div>
										</div>
									</div>
									<!--end::Paso 2-->
								</div>
								<!--end::v-cloak Seccion 1 Formulario Prepago-->
								<!--begin::v-cloak Seccion 2 Resumen Prepago-->
								<div class="col-12 mt-10 p-10 rounded border">
									<!--begin::Paso 3-->
									<h3 class="mb-10 font-weight-bold text-dark mb-10 text-center">Resumen Prepago</h3>
									<hr class="w-100">
									<div class="row justify-content-center">
										<div class="col-12">
											<table class="table table-bordered table-hover table-checkable mt-7 dataTable no-footer dtr-inline collapsed" style="width: 100%;">
												<thead class="bg-dark text-light text-center">
													<tr role="row">
														<th colspan="2">Información General</th>
													</tr>
												</thead>
												<tbody>
													<tr role="row">
														<td tabindex="0">Total de Visitas</td>
														<td>{{ paquete.TOTAL_VISITAS }}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Vigencia</td>
														<td>{{ paquete.VIGENCIA }}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Fecha de Vencimiento</td>
														<td>{{ paquete.fechaVencimiento }}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Precio</td>
														<td> {{ paquete.PRECIO }} </td>
													</tr>
													<tr role="row">
														<td tabindex="0">Método de pago</td>
														<td>
															<select name="tipo_pago" class="form-control form-control-lg form-control-solid" v-model="prepago.TIPO_PAGO">
																<option value="" disabled>Tipo de pago</option>
																<option value="efectivo">Efectivo</option>
																<option value="tarjeta">Tarjeta</option>														
															</select>
														</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Tipo de pago</td>
														<td>{{prepago.TIPO_PAGO}}</td>
													</tr>
													<tr role="row" v-if="prepago.TIPO_PAGO == 'efectivo'" >
														<td tabindex="0">Monto de pago:</td>
														<td>
														<input type="number" placeholder="Monto"  class="form-control" v-model="prepago.MONTO" @keyup="calcular_cambio()">
														</td>
													</tr>
													<tr role="row" v-if="prepago.TIPO_PAGO == 'efectivo'">
														<td tabindex="0">Cambio:</td>
														<td>
															<input type="number" placeholder="Monto"  class="form-control" v-model="prepago.CAMBIO" disabled>
														</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Correo del cliente:</td>
														<td>{{cliente.EMAIL}}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Nombre del cliente:</td>
														<td>{{cliente.NOMBRE}}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Telefono del cliente:</td>
														<td>{{cliente.WHATSAPP}}</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
									<!--end::Paso 3-->
								</div>
								<!--end::v-cloak Seccion 2 Resumen Prepago-->
							</div>
						</div>
                    </div>
                </div>
				<!--end::Card-->
            </div>
			<!--end::Container-->
			<!--begin::Modal buscar usuario-->
			<div class="modal fade" id="modal-buscar-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-reservar-bahia-label" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modal-reservar-bahia-label">Buscar Cliente</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-body">
							<form class="quick-search-form">
								<div class="form-group">
									<label>Nombre, correo o teléfono</label>
									<div class="input-icon input-icon-right">
										<input v-model="cliente_buscado.TERM" type="text" class="form-control" placeholder="Nombre, ID, correo o teléfono del cliente">
										<span>
											<i class="flaticon2-search-1 icon-md"></i>
										</span>
									</div>
								</div>
							</form>
							<div v-if="search_cliente_error" class="text-muted text-center">
								{{search_cliente_message}}
							</div>
							<div class="text-center" v-if="loading_cliente">
								<div class="spinner-border" role="status">
									<span class="sr-only">Loading...</span>
								</div>
							</div>
							<div v-show="clientes_encontrados.length > 0" class="font-size-sm text-primary font-weight-bolder text-uppercase mb-2">
								CLIENTES
							</div>
							<div v-show="clientes_encontrados.length > 0" id="clientes_items" class="quick-search-wrapper scroll ps ps--active-y" data-scroll="true" data-height="200" style="height: 200px; overflow: hidden;">
								<div class="quick-search-result">
									<div class="mb-10">
										<div v-for="cliente_encontrado in clientes_encontrados" class="d-flex align-items-center flex-grow-1 mb-2">
											<div class="symbol symbol-30 bg-transparent flex-shrink-0">
												<div class="symbol symbol-40 symbol-light-dark flex-shrink-0">
													<span class="symbol-label font-size-h4 font-weight-bold">
														{{cliente_encontrado.NOMBRE[0]}}
													</span>
												</div>
											</div>
											<div @click="elegirCliente(cliente_encontrado)" class="d-flex flex-column ml-3 mt-2 mb-2 c-pointer">
												<a class="font-weight-bold text-dark text-hover-primary">
													{{cliente_encontrado.NOMBRE}}
												</a>
												<span class="font-size-sm font-weight-bold text-muted">
													{{cliente_encontrado.EMAIL}}
												</span>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--end::Modal buscar usuario-->
        </div>
		<!--end::Entry-->
    </div>
    <!--end::Content-->
</div>

<script src="//code.jquery.com/jquery-1.11.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" integrity="sha512-T/tUfKSV1bihCnd+MxKD0Hm1uBBroVYBOYSk1knyvQ9VyZJpc/ALb4P0r6ubwVPSGB2GvjeoMAJJImBG12TiaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="assets/plugins/global/plugins.bundle.js"></script>
<script src="assets/plugins/custom/prismjs/prismjs.bundle.js"></script>
<script src="assets/js/scripts.bundle.js"></script>
