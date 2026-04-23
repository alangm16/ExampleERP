	<script>
		let data_checkin = {
			tipo: '',
			ID: ''
		};
		if (`<?= $_REQUEST['id_checkin'] ?>`) {
			data_checkin = {
				tipo: 'checkin',
				ID: '<?= $_REQUEST['id_checkin'] ?>',
				inputDisabled: true
			};
		} else if (`<?= $_REQUEST['id_reserva'] ?>`) {
			data_checkin = {
				tipo: 'reservacion',
				ID: '<?= $_REQUEST['id_reserva'] ?>',
				inputDisabled: true
			};
		}
	</script>
	<?= $_REQUEST['id_bahia'] ? '<script>var id_bahia = ' . $_REQUEST['id_bahia'] . '</script>' : '<script>var id_bahia = null </script>' ?>
	<!--begin::Page Custom Styles(used by this page)-->
	<link href="assets/css/pages/wizard/wizard-3.css" rel="stylesheet" type="text/css" />
	<!--end::Page Custom Styles-->
	<!--begin::Global Theme Styles(used by all pages)-->
	<link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
	<link href="assets/plugins/custom/prismjs/prismjs.bundle.css" rel="stylesheet" type="text/css" />
	<link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
	<!--end::Global Theme Styles-->
	<link rel="stylesheet" href="https://intl-tel-input.com/node_modules/intl-tel-input/build/css/intlTelInput.css?40" />
	<!--begin::Content-->
	<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
		<!--begin::Subheader-->
		<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!--begin::Title-->
					<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a>
					<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Check-in
					</h5>
					<!--end::Title-->
					<!--begin::Separator-->
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
					<!--end::Separator-->
					<!--begin::Search Form-->
					<div class="d-flex align-items-center" id="kt_subheader_search">
						<span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
					</div>
					<!--end::Search Form-->

				</div>
				<!--end::Details-->
				<div class="d-flex">
					<button @click="modalScanearCodigo()" class="btn btn-outline-success btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Prepago" v-bind:disabled="fueraDeHorario">
						Escanear Prepago
					</button>
					<button @click="buscarCliente(cliente)" class="btn btn-outline-success btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Prepago" v-bind:disabled="fueraDeHorario" :hidden="hashbandera">
						Visitas Prepagadas
					</button>
					<button v-if="banderaPrepago != false" @click="guardarCheckin()" class="btn btn-outline-success btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Prepago" v-bind:disabled="fueraDeHorario">
						Confirmar Visita Prepagada
					</button>
					<button id="botonPagar" v-if="!data_checkin.inputDisabled" @click="guardarCheckin()" class="btn btn-outline-success btn-sm mr-2" :hidden="banderaPrepago != false" data-toggle="tooltip" data-placement="top" data-original-title="Guardar" v-bind:disabled="fueraDeHorario">
						Pagar
					</button>
					<button v-if="data_checkin.inputDisabled" @click="guardarDataCheckin()" class="btn btn-outline-success btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Guardar">
						Guardar
					</button>
				</div>
			</div>
		</div>
		<!--end::Subheader-->
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container">
				<div class="card card-custom">
					<div class="card-body p-0">
						<!--begin: Wizard-->
						<div class="row justify-content-center py-10 px-8 py-lg-12 px-lg-10">
							<div v-if="fueraDeHorario" v-html="alertaHorario" style="width:100%;">
							</div>
							<div class="form" id="kt_form">
								<!-- Start v-cloak - Zona - Check in - Seccion 1-->
								<div v-cloak>
									<div class="col-12 mt-10 p-10 rounded border">
										<!-- Paso 1 -->
										<h3 class="text-center font-weight-bold text-dark mb-10">Elige una zona para hacer checkin</h3>
										<hr class="w-100">
										<div class="row justify-content-center mb-5 mt-10">
											<div class="col-12 col-sm-12">
												<p>Elige una categoría</p>
											</div>
											<div class="radio-inline w-50 justify-content-between">
												<label class="radio radio-success">
													<input :disabled="data_checkin.inputDisabled" v-model="reservacion.ZONA" value="driving zone" type="radio" name="zona" checked v-bind:disabled="fueraDeHorario">
													<span></span>Driving zone
												</label>
												<label class="radio radio-success">
													<input v-bind:disabled="data_checkin.inputDisabled || banderaPrepago != false" v-model="reservacion.ZONA" value="simulador" type="radio" name="zona" v-bind:disabled="fueraDeHorario">
													<span></span>Simulador
												</label>
												<label class="radio radio-success">
													<input v-bind:disabled="data_checkin.inputDisabled || banderaPrepago != false" v-model="reservacion.ZONA" value="mini golf" type="radio" name="zona" v-bind:disabled="fueraDeHorario">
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
												<input v-model="reservacion.FECHA" type="date" class="form-control" disabled>
											</div>
											<div class="col-4 col-sm-12 col-md-4">
												<label>Hora de inicio</label>
												<input v-model="reservacion.HORA_ENTRADA" type="time" class="form-control" disabled>
												<!-- <span v-if="reservacion.ZONA == 'mini golf'" class="form-text text-danger">La hora de salida sera 15 minutos posterior a esta hora de inicio</span> -->
											</div>
											<div class="col-7 col-md-4" v-show="reservacion.ZONA != 'mini golf'">
												<label>Hora de salida</label>
												<select v-model="reservacion.HORA_SALIDA" class="form-control" v-if="!data_checkin.inputDisabled" v-bind:disabled="fueraDeHorario">
													<option v-for="(hour,hour_index) in horas_salida" :value="hour" v-if="hour_index != 2 ||reservacion.ZONA == 'simulador'">
														{{(hour_index + 1) * 60}} minutos
													</option>
												</select>
												<input v-model="reservacion.HORA_SALIDA" type="time" class="form-control" v-if="data_checkin.inputDisabled" disabled>
												<span v-if="!horas_error" class="form-text text-danger">Debe ser mayor a la hora de inicio</span>
											</div>
											<div class="col-7 col-md-4" v-show="reservacion.ZONA == 'mini golf'">
												<label>Hora a reservar</label>
												<select v-model="reservacion.HOYOS" class="form-control">
													<option disabled value="">Seleccione la hora</option>
													<option v-for="option in horas_entrada_miniGolf" v-bind:value="option.value">
														{{ option.hora }}
													</option>
												</select>
											</div>
										</div>
										<!-- End paso 1 -->
									</div>
									<div class="col-12 mt-10 p-10 rounded border">
										<!-- Paso 2 -->
										<h3 class="text-center font-weight-bold text-dark mb-10">Agrega las bahías que quieras utilizar</h3>
										<div class="container">
											<!-- Product item -->
											<div v-for="(bahia, index) in reservacion.BAHIAS" class="row mb-5 p-5 rounded" style="border: 1px solid #EBEDF3;">

												<div class="card-header w-100 d-flex justify-content-between align-items-center mb-10">
													<div class="card-title m-0">
														<h3 class="card-label">{{index + 1}} - Datos de la bahía</h3>
													</div>
													<div class="card-toolbar">
														<a class="btn btn-danger btn-icon" @click="eliminar_bahia(index)" v-bind:disabled="fueraDeHorario">
															<i class="fas fa-trash-alt"></i>
														</a>
													</div>
												</div>

												<div class="col-xs-4 col-sm-4 col-md-4">
													<label>Jugadores</label><br>
													<select @change="adminClientes(bahia)" v-model="bahia.JUGADORES" class="form-control" aria-label="Default select example">
														<option :value="1">1</option>
														<option :hidden="banderaPrepago != false" :value="2">2</option>
														<option :hidden="banderaPrepago != false" :value="3">3</option>
														<option :hidden="banderaPrepago != false" v-if="reservacion.ZONA != 'driving zone'" :value="4">4</option>
														<option :hidden="banderaPrepago != false" v-if="reservacion.ZONA != 'driving zone'" :value="5">5</option>
													</select>
													<span class="form-text text-muted">Número de jugadores</span>
												</div>

												<div class="col-xs-4 col-sm-4 col-md-4">
													<label>{{reservacion.ZONA === 'simulador' ? 'Simulador' : 'Bahía'}}</label><br>
													<select @change="cambiarPisoBahia(bahia)" v-model="bahia.ID" class="form-control" aria-label="Elije una bahía">
														<option :value="''" disabled>
															{{reservacion.ZONA === 'simulador' ? 'Elige un simulador' : 'Elije una bahía'}}
														</option>
														<!-- <option v-for="(bahiaByPiso, idx) in filtrarBahiasPorPiso(bahia.PISO)" :value="bahiaByPiso.ID" v-if="!estaAgregada(bahiaByPiso.ID, index)">
															{{bahiaByPiso.NOMBRE}}
														</option> -->
														<option v-for="(bahiaByZona, idx) in filtrarBahiasPorZona()" :value="bahiaByZona.ID" v-if="!estaAgregada(bahiaByZona.ID, index)">
															{{bahiaByZona.NOMBRE}}
														</option>
													</select>
												</div>

												<div class="col-xs-4 col-sm-4 col-md-4">
													<label>Piso</label><br>
													<!-- :disabled="(data_checkin.inputDisabled && data_checkin.tipo === 'reservacion')" -->
													<select disabled v-model="bahia.PISO" @change="bahia.ID = ''" class="form-control" aria-label="Elije un piso">
														<option :value="''" disabled>
															Piso de la bahía
														</option>
														<option v-for="(piso, idx) in pisos" :value="piso.NOMBRE">
															{{piso.NOMBRE}}
														</option>
													</select>
												</div>

												<div class="col-12" v-if="bahia.JUGADORES <= 1 && reservacion.ZONA !== 'simulador' && reservacion.ZONA !== 'mini golf'">
													<div class="radio-inline mt-5" style="width:60%;">
														<label class="mt-2 mr-5">Tipo de bahía:</label>
														<label class="radio radio-primary">
															<input :disabled="(data_checkin.inputDisabled && data_checkin.tipo === 'reservacion')" v-model="bahia.TIPO" value="Infantil" type="radio" checked="checked">
															<span></span>Infantil
														</label>
														<label class="radio radio-primary">
															<input :disabled="(data_checkin.inputDisabled && data_checkin.tipo === 'reservacion')" v-model="bahia.TIPO" value="Senior" type="radio">
															<span></span>Senior
														</label>
														<label class="radio radio-primary">
															<input :disabled="(data_checkin.inputDisabled && data_checkin.tipo === 'reservacion')" v-model="bahia.TIPO" value="General" type="radio">
															<span></span>General
														</label>
														<label class="radio radio-primary">
															<input :disabled="(data_checkin.inputDisabled && data_checkin.tipo === 'reservacion')" v-model="bahia.TIPO" value="Mujer" type="radio">
															<span></span>Mujer
														</label>
													</div>
												</div>

												<div v-if="servicios_adicionales.length > 0" class="mt-3">
													<label class="mt-2 mr-5">Servicios adicionales:</label>
													<div v-for="servicio in servicios_adicionales" :key="servicio.ID" class="checkbox-list">
														<label class="checkbox checkbox-primary">
															<input type="checkbox"
																:value="servicio"
																v-model="servicios_seleccionados">
															<span></span>
															{{ servicio.NOMBRE }}
														</label>
													</div>
												</div>
												<!-- <div class="col-12 mt-5" v-if="bahia.JUGADORES >= 1">
													<h4 class="text-center">Jugadores</h4>
													<div class="rounded card mt-5 p-5" v-for="(clienteBahia, idxCliente) in bahia.CLIENTES">
														<h5>Jugador {{idxCliente + 1}}</h5>
														<div class="input-group">
															<input v-model="clienteBahia.EMAIL" type="txt" class="form-control" placeholder="Email" disabled />
															<div class="input-group-append">
																<button @click="buscarCliente(clienteBahia)" class="btn btn-outline-primary" data-toggle="tooltip" data-placement="top" title="Buscar cliente"><i class="fas fa-search"></i></button> -->
												<!-- <button class="btn btn-outline-warning" @click="limpiarCliente(clienteBahia)" data-toggle="tooltip" data-placement="top" title="Limpiar cliente">
																			<i class="fas fa-eraser"></i>
																		</button> -->
												<!-- </div>
														</div>
														<input v-model="clienteBahia.NOMBRE" type="txt" class="form-control mt-4" placeholder="Nombre completo" disabled />
													</div>
												</div> -->
											</div>
											<div class="row mt-3" v-if="reservacion.ZONA == 'mini golf' ? reservacion.BAHIAS.length < 1 : reservacion.BAHIAS.length < 4">
												<button :disabled="(data_checkin.inputDisabled && data_checkin.tipo === 'reservacion')" class="btn btn-light" @click="agregar_bahia()" v-bind:disabled="fueraDeHorario" :hidden="banderaPrepago != false"><i class="fas fa-plus"></i> Agregar bahía </button>
											</div>
										</div>
										<!-- End paso 2 -->
									</div>
									<div class="col-12 mt-10 p-10 rounded border">
										<!-- Paso 3 -->
										<h3 class="mb-10 font-weight-bold text-dark mb-10 text-center">
											{{data_checkin.ID ? 'Datos del cliente': 'Introduce tus datos'}}
										</h3>
										<hr class="w-100">
										<div class="form-group row">
											<div class="col-11">
												<label>Correo:</label>
												<div class="input-group">
													<input v-model="cliente.EMAIL" type="txt" class="form-control" placeholder="E-mail" disabled />
													<div class="input-group-append">
														<button :disabled="data_checkin.inputDisabled" v-bind:disabled="fueraDeHorario || banderaPrepago" class="btn btn-outline-primary" @click="buscarCliente(cliente)" data-toggle="tooltip" data-placement="top" title="Buscar cliente"><i class="fas fa-search"></i></button>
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
										<!-- End paso 3 -->
									</div>
								</div>
								<!-- End of v-cloak - agregar Bahia Check in - Seccion 1-->

								<!-- Start v-cloak - Resumen Check in - Seccion 2 -->
								<div class="col-12 mt-10 p-10 rounded border" v-cloak>
									<!-- Paso 4 -->
									<h3 class="mb-10 font-weight-bold text-dark mb-10 text-center">Resumen de checkin</h3>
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
															<template v-if="bahiaT.SERVICIOS_SELECCIONADOS && bahiaT.SERVICIOS_SELECCIONADOS.length">
																Bahía con {{ bahiaT.SERVICIOS_SELECCIONADOS.map(s => s.NOMBRE).join(', ') }}: {{ bahiaT.NOMBRE.split(' ').pop() }}
															</template>
															<template v-else>
																Bahía: {{ bahiaT.NOMBRE.split(' ').pop() }}
															</template>
														</td>
														<td>{{bahiaT.JUGADORES}}</td>
														<td>$ {{ new Intl.NumberFormat("es-MX").format(bahiaT.SUBTOTAL) }}</td>
														<td>
															<span v-for="servicioSeleccionado in bahiaT.SERVICIOS_SELECCIONADOS">
																{{ servicioSeleccionado.NOMBRE }}
															</span>
														</td> 
														<td>$ {{new Intl.NumberFormat("es-MX").format(bahiaT.SUBTOTAL)}}</td>
													</tr>

													<tr style="text-align:end;">
														<td colspan="4">Total</td>
														<td class="text-danger">$ {{new Intl.NumberFormat("es-MX").format(precio_total)}}</td>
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
														<td>{{reservacion.ZONA}}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Horario</td>
														<td>
															{{format_date}}
														</td>
													</tr>

													<tr role="row">
														<td tabindex="0">Tipo de pago</td>
														<td>
															{{reservacion.TIPO_PAGO}}
														</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Método de pago</td>
														<td>
															<select :disabled="data_checkin.inputDisabled" :disabled="reservacion.TIPO_PAGO =='mercadopago'" v-bind:disabled="fueraDeHorario" name="tipo_pago" class="form-control form-control-lg form-control-solid" v-model="reservacion.TIPO_PAGO" @change='resetear()'>
																<option value="" disabled>Tipo de pago</option>
																<option value="efectivo">Efectivo</option>
																<option value="tarjeta">Tarjeta</option>
																<option value="cortesia">Cortesía</option>
																<option value="otro">Otro</option>
																<option v-if="reservacion.TIPO_PAGO =='mercadopago'" value="mercadopago">Mercado Pago</option>
															</select>
														</td>
													</tr>
													<tr role="row" v-if="reservacion.TIPO_PAGO == 'tarjeta'">
														<td tabindex="0">Tipo de Tarjeta</td>
														<td>
															<select :disabled="data_checkin.inputDisabled" name="tipo_pago" class="form-control form-control-lg form-control-solid" v-model="reservacion.TIPO_TARJETA">
																<option value="" disabled>Tipo de Tarjeta</option>
																<option value="Visa">Visa</option>
																<option value="American">American express</option>
																<option value="Master">Master card</option>
															</select>
														</td>
													</tr>
													<tr role="row" v-if="reservacion.TIPO_PAGO == 'tarjeta'">
														<td tabindex="0">Baucher de pago:</td>
														<td>
															<input v-model="reservacion.BAUCHER" type="txt" placeholder="Codigo de Baucher" class="form-control">
														</td>
													</tr>
													<tr role="row" v-if="reservacion.TIPO_PAGO == 'otro'">
														<td tabindex="0">Referencia:</td>
														<td>
															<input v-model="reservacion.OTRO" type="txt" placeholder="Referencia" class="form-control">
														</td>
													</tr>

													<tr role="row" v-if="reservacion.TIPO_PAGO == 'efectivo'">
														<td tabindex="0">Monto de pago:</td>
														<td>
															<input type="number" placeholder="Monto" class="form-control" v-model="reservacion.MONTO" @keyup="calcular_cambio()" v-bind:disabled="fueraDeHorario">
														</td>
													</tr>
													<tr role="row" v-if="reservacion.TIPO_PAGO == 'efectivo'">
														<td tabindex="0">Cambio:</td>
														<td>
															<input type="number" placeholder="Monto" class="form-control" v-model="reservacion.CAMBIO" disabled>

														</td>
													</tr>
													<tr role="row" v-if="reservacion.TIPO_PAGO == 'cortesia'">
														<td tabindex="0">Concepto:</td>
														<td>
															<input v-model="reservacion.CONCEPTO" type="txt" placeholder="Concepto" class="form-control">
														</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Correo del cliente:</td>
														<td>
															{{cliente.EMAIL}}
														</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Nombre del cliente:</td>
														<td>
															{{cliente.NOMBRE}}
														</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Telefono del cliente:</td>
														<td>
															{{cliente.WHATSAPP}}
														</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<!--
									<div class="form-group row w-75 mt-10">
										<label class="col-xl-3 col-lg-3 text-right col-form-label">Método de pago</label>
										<div class="col-lg-8 col-xl-9">
											<select :disabled="data_checkin.inputDisabled" name="tipo_pago" class="form-control form-control-lg form-control-solid" v-model="reservacion.TIPO_PAGO">
												<option value="" disabled>Tipo de pago</option>
												<option value="efectivo">Efectivo</option>
												<option value="tarjeta">Tarjeta</option>
											</select>
										</div>
									</div>
								-->
									<!-- End paso 4 -->
								</div>
								<!-- End of Vcloak - Informacion Gral - Seccion 2-->
							</div>
						</div>

						<!-- APWSASM -->

					</div>
				</div>

			</div>
			<!--end::Container-->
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
										<input v-model="cliente_buscado.TERM" type="text" class="form-control" placeholder="Nombre, ID, correo o teléfono del cliente" autofocus>
										<span>
											<i class="flaticon2-search-1 icon-md"></i>
										</span>
									</div>
								</div>
							</form>

							<!-- dropdown:beggin -->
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
										<!-- Cliente item -->
										<div v-for="cliente_encontrado in clientes_encontrados" class="d-flex align-items-center flex-grow-1 mb-2">
											<div class="symbol symbol-30 bg-transparent flex-shrink-0">
												<!-- <img src="https://preview.keenthemes.com/metronic/theme/html/demo1/dist/assets/media/svg/files/doc.svg" alt=""> -->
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
										<!-- End: Cliente item -->
									</div>
								</div>
							</div>
							<!-- dropdown:end -->

						</div>
					</div>
				</div>
			</div>
			<div class="modal fade" id="modal-hash-tarjeta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-reservar-bahia-label" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modal-reservar-bahia-label">Scanear Tarjeta</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-body">
							<form class="quick-search-form" @submit.prevent="submitForm">
								<div class="form-group">
									<label for="hashTarjeta">QR TARJETA</label>
									<div class="input-icon input-icon-right">
										<input type="text" class="form-control" id="hashTarjeta" v-model="hash" placeholder="QR Tarjeta" autofocus>
										<span>
											<i class="flaticon2-search-1 icon-md"></i>
										</span>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--end::Entry-->
	</div>
	<!--end::Content-->
	<!--end::Global Config-->
	<!--begin::Global Theme Bundle(used by all pages)-->
	<script src="assets/plugins/global/plugins.bundle.js"></script>
	<script src="assets/plugins/custom/prismjs/prismjs.bundle.js"></script>
	<script src="assets/js/scripts.bundle.js"></script>
	<!--end::Global Theme Bundle-->
	<!--begin::Page Scripts(used by this page)-->
	<!-- <script src="assets/js/pages/custom/wizard/wizard-3.js"></script> -->
	<!--end::Page Scripts-->
	<script src="https://intl-tel-input.com/node_modules/intl-tel-input/build/js/intlTelInput.js?71"></script>