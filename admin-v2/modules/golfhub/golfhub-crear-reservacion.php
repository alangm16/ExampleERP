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
                    Crear Reservación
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
                <button @click="crearReservacion()" class="btn btn-outline-success btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Crear">
                    Crear
                </button>
            </div>
            <!--end::Buttons-->
        </div>
    </div>
    <!--end::Subheader-->
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid"> 
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Card header-->
                    <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" href="#">
                                        <span class="nav-icon">
                                            <i class="far fa-clipboard"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Crear Reservación</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3">
                                    <a class="nav-link" href="./?view=golfhub-reservaciones-creadas&menu=golfhub-reservaciones-creadas">
                                        <span class="nav-icon">
                                            <i class="fas fa-clipboard-check"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Reservaciones Creadas</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card header-->
                    <div class="card-body">
                        <div class="row justify-content-center py-10 px-8 py-lg-12 px-lg-10">
							<div class="form">
								<!--begin::v-cloak Seccion 1 Formulario Reservacion-->
								<div v-cloak>
									<!--begin::Paso 1-->
									<div class="col-12 p-10 rounded border">
										<h3 class="text-center font-weight-bold text-dark mb-10">Elige una zona para reservar</h3>
										<hr class="w-100">
										<div class="row justify-content-center mb-5 mt-10">
											<div class="col-12 col-sm-12">
												<p>Elige una categoría</p>
											</div>
											<div class="radio-inline w-50 justify-content-between">
												<label class="radio radio-success">
													<input v-model="reservacion.ZONA" value="driving zone" type="radio" name="zona" checked>
													<span></span>Driving zone
												</label>
												<label class="radio radio-success">
													<input v-model="reservacion.ZONA" value="simulador" type="radio" name="zona">
													<span></span>Simulador
												</label>
												<label class="radio radio-success">
													<input v-model="reservacion.ZONA" value="mini golf" type="radio" name="zona">
													<span></span>Mini golf
												</label>
											</div>
										</div>
										<div class="row mt-10 mb-5">
											<div class="col-12 col-sm-12">
												<p>Elige el rango de horas para consultar las bahías disponibles.</p>
											</div>
											<div class="col-2 col-sm-12 col-md-4">
												<label>Fecha</label>
												<input type="text" class="form-control" id="fecha_reserva" :readonly="true"/>
											</div>
											<div class="col-4 col-sm-12 col-md-4">
												<label>Hora a reservar</label>
												<select v-model="reservacion.HORA_ENTRADA" class="form-control">
													<option v-for="hora_entrada in horas_entrada" :value="hora_entrada">{{hora_entrada}}</option>
												</select>
											</div>
											<!-- <div class="col-7 col-md-4" v-show="reservacion.ZONA !== 'mini golf' "> -->
											<div class="col-7 col-md-4">
												<label>Tiempo de reserva</label>
												<select v-model="reservacion.HORA_SALIDA" class="form-control" aria-label="Default select example">
													<option v-for="(hora_salida, idxHoraSalida) in horas_salida" :value="hora_salida">{{hora_salida}} ({{60* (idxHoraSalida + 1)}} min )</option>
												</select>
											</div>
											<!-- <div class="col-7 col-md-4" v-show="reservacion.ZONA == 'mini golf'">
												<label>Numero de hoyos</label>
                                                <select v-model="reservacion.HOYOS" class="form-control">
                                                    <option disabled value="">Seleccione los hoyos</option>
                                                    <option v-for="option in Hoyos" v-bind:value="option.value">
                                                      {{ option.text }}
                                                    </option>
                                                </select>
											</div> -->
										</div>
									</div>
									<!--end::Paso 1-->
									<!--begin::Paso 2-->
									<div class="col-12 mt-10 p-10 rounded border">
										<h3 class="text-center font-weight-bold text-dark mb-10">Agrega las bahías que quieras utilizar</h3>
										<div class="container">
											<div v-for="(bahiaReservacion, index) in reservacion.BAHIAS" class="row mb-5 p-5 rounded" style="border: 1px solid #EBEDF3;">
												<div class="card-header w-100 d-flex justify-content-between align-items-center mb-10">
													<div class="card-title m-0">
														<h3 class="card-label">{{index + 1}} - Datos de la bahía</h3>
													</div>
													<div class="card-toolbar">
														<a class="btn btn-danger btn-icon" @click="eliminarBahia(index)" :disabled="reservacion.BAHIAS.length === 1">
															<i class="fas fa-trash-alt"></i>
														</a>
													</div>
												</div>
												<div class="col-xs-4 col-sm-4 col-md-4">
													<label>Jugadores</label><br>
													<select v-model="bahiaReservacion.JUGADORES" class="form-control" aria-label="Default select example"><!-- @change="adminClientes(bahia)" -->
														<option :value="1">1</option>
														<option :value="2">2</option>
														<option :value="3">3</option>
														<option v-if="reservacion.ZONA != 'driving zone'" :value="4">4</option>
														<option v-if="reservacion.ZONA != 'driving zone'" :value="5">5</option>
													</select>
													<span class="form-text text-muted">Número de jugadores</span>
												</div>
												<div class="col-xs-4 col-sm-4 col-md-4">
													<label>Piso</label><br>
													<select @change="bahiaReservacion.ID= ''" v-model="bahiaReservacion.PISO" class="form-control" aria-label="Elije un piso">
														<option :value="''" disabled>
															Piso de la bahía
														</option>
														<option v-for="piso in filterPisos(index)" :value="piso.NOMBRE">
															{{piso.NOMBRE}}
														</option>
													</select>
												</div>
												<div class="col-xs-4 col-sm-4 col-md-4">
													<label>{{ reservacion.ZONA === 'simulador' ? 'Simulador' : 'Bahía' }}</label><br>
													<select v-model="reservacion.BAHIAS[index].ID" class="form-control" 
															aria-label="Elije una bahía" 
															:disabled="!reservacion.BAHIAS[index].PISO"
															@change="handleBahiaChange(index)">
														<option value="" disabled selected>
															{{ reservacion.ZONA === 'simulador' ? 'Elige un simulador' : 'Elige una bahía' }}
														</option>
														<option v-for="(bahiaSelect, idxBahiaSelect) in filterBahiasPorPiso(reservacion.BAHIAS[index].PISO)" 
																:value="bahiaSelect.ID" 
																v-show="!estaAgregada(bahiaSelect.ID, index)">
															{{ bahiaSelect.NOMBRE }}
														</option>
													</select>
												</div>
												<div class="col-12" v-if="bahiaReservacion.JUGADORES <= 1 && reservacion.ZONA!=='simulador' && reservacion.ZONA!=='mini golf'">
													<div class="radio-inline mt-5" style="width:60%;">
														<label class="mt-2 mr-5">Categoría:</label>
														<label class="radio radio-primary">
															<input v-model="bahiaReservacion.TIPO" value="Infantil" type="radio" checked="checked">
															<span></span>Infantil
														</label>
														<label class="radio radio-primary">
															<input v-model="bahiaReservacion.TIPO" value="Senior" type="radio">
															<span></span>Senior
														</label>
														<label class="radio radio-primary">
															<input v-model="bahiaReservacion.TIPO" value="General" type="radio">
															<span></span>General
														</label>
														<label class="radio radio-primary">
															<input v-model="bahiaReservacion.TIPO" value="Mujer" type="radio">
															<span></span>Mujer
														</label>
													</div>
												</div>
												<div class="col-12 mt-3" v-if="bahiaReservacion.SERVICIOS_DISPONIBLES && bahiaReservacion.SERVICIOS_DISPONIBLES.length">
													<label class="mt-2 mr-5">Servicios Adicionales:</label>
													<div class="checkbox-inline">
														<label v-for="servicio in bahiaReservacion.SERVICIOS_DISPONIBLES" 
															:key="servicio.ID" class="checkbox checkbox-primary mr-3">
															<input type="checkbox" 
																:checked="estaSeleccionado(bahiaReservacion, servicio)" 
																@change="toggleServicio(bahiaReservacion, servicio)">
															<span></span>{{ servicio.NOMBRE }}
														</label>
													</div>
												</div>
											</div>
											<div class="row mt-3" v-if="reservacion.BAHIAS.length < 2">
												<button class="btn btn-light" @click="agregarBahia()"><i class="fas fa-plus"></i> Agregar bahía </button>
											</div>
										</div>
									</div>
									<!--end::Paso 2-->
									<!--begin::Paso 3-->
									<div class="col-12 mt-10 p-10 rounded border">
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
												<input v-model="cliente.WHATSAPP" type="tel" class="form-control" id="whatsapp" disabled>
											</div>
										</div>
									</div>
									<!--end::Paso 3-->
								</div>
								<!--end::v-cloak Seccion 1 Formulario Reservacion-->
								<!--begin::v-cloak Seccion 2 Resumen Reservacion-->
								<div class="col-12 mt-10 p-10 rounded border" v-cloak>
									<h3 class="mb-10 font-weight-bold text-dark mb-10 text-center">Resumen de la reservación</h3>
									<hr class="w-100">
									<div class="row justify-content-center mb-10" v-if="reservacion.BAHIAS.length >= 1">
										<div class="col-12">
											<table class="table table-bordered mt-7 dataTable no-footer dtr-inline collapsed" style="width: 100%;">
												<thead class="bg-dark text-light text-center">
													<tr role="row">
														<th>Bahías</th>
														<th>Jugadores</th>
														<th>Precio</th>
														<th>Servicios Adicionales</th>
														<th>Subtotal</th>
													</tr>
												</thead>
												<tbody>
													<tr style="text-align:end;" role="row" v-for="bahiaT in dataBahias">
														<td tabindex="0">
															<template v-if="bahiaT.SERVICIOS && bahiaT.SERVICIOS.length">
																Bahía con {{ bahiaT.SERVICIOS.map(s => s.NOMBRE).join(', ') }}: {{ bahiaT.NOMBRE.split(' ').pop() }}
															</template>
															<template v-else>
																Bahía: {{ bahiaT.NOMBRE.split(' ').pop() }}
															</template>
														</td>
														<td>{{bahiaT.JUGADORES}}</td>
														<td>$ {{ new Intl.NumberFormat("es-MX").format(bahiaT.SUBTOTAL) }}</td>
														<td>
														<span v-for="(servicio, index) in bahiaT.SERVICIOS" :key="servicio.ID">
															{{ servicio.NOMBRE }}
															<span v-if="index < bahiaT.SERVICIOS.length - 1">, </span>
														</span>
														</td>
														<td>$ {{new Intl.NumberFormat("es-MX").format(bahiaT.SUBTOTAL)}}</td>
													</tr>
													<tr style="text-align:end;">
														<td colspan="4">Total</td>
														<td class="text-danger">$ {{new Intl.NumberFormat("es-MX").format(precioTotal)}}</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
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
														<td tabindex="0">Zona</td>
														<td>{{ reservacion.ZONA }}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Horario</td>
														<td>{{ format_date }}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Correo del cliente:</td>
														<td>{{ cliente.EMAIL }}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Nombre del cliente:</td>
														<td>{{ cliente.NOMBRE }}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Teléfono del cliente:</td>
														<td>{{ cliente.WHATSAPP }}</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
								<!--end::v-cloak Seccion 2 Resumen Reservacion-->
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
							<h5 class="modal-title" id="modal-reservar-bahia-label">Agregar Cliente</h5>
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