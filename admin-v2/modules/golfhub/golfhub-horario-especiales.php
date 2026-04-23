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
	<div class="content d-flex flex-column flex-column-fluid" id="vue-horarios-especiales" >
		<!--begin::Subheader-->
		<div class="subheader py-2 py-lg-4 subheader-solid" >
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!--begin::Title-->
					<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a>
					<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Registrar Horario Especial
					</h5>
					<!--end::Title-->
					<!--begin::Separator-->
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
					<!--end::Separator-->
					<!--begin::Search Form-->
					<div class="d-flex align-items-center" >
						<span class="text-dark-50 font-weight-bold" ></span>
					</div>
					<!--end::Search Form-->

				</div>
				<!--end::Details-->
				<div class="d-flex">
                    <button class="btn btn-outline-success btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Guardar" @click="post_horarios()">
                        Guardar
                    </button>
                </div>
			</div>
		</div>
		<!--end::Subheader-->
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<div class="container">
				<div class="card card-custom">
					<div class="card-body p-0">
						<div class="row justify-content-center py-10 px-8 py-lg-12 px-lg-10">
						<div  style="width:100%;">
						</div>
							<div class="form">
								<div>
									<div class="col-12 mt-10 p-10 rounded border">
										<!-- Paso 1 -->
										<h3 class="text-center font-weight-bold text-dark mb-10">Elige un horario especial</h3>
										<hr class="w-100">
										<div class="row mt-10">
											<div class="col-12">
												<p>Elige el rango de horas para registrar un horario especial o cancelar el horario de reservación.</p>
											</div>

											<div class="col-md-3 col-sm-12">
												<label>Fecha de apertura</label>
												<input type="date" class="form-control" v-model="fechaApertura" @change="validaciones">
                                                <span class="form-text text-danger" v-if="!fechaApertura">Debe seleccionar una fecha</span>
<!--                                                <span class="form-text text-danger" v-if="fechaAperturaInvalida">No se puede seleccionar una fecha pasada</span>-->
											</div>

											<div class="col-md-3 col-sm-12">
												<label>Hora de apertura</label>
												<select class="form-control" v-bind:disabled="esDiaLaboral || !fechaApertura" v-model="horaApertura" @change="validaciones">
                                                    <option value="" disabled selected v-if="!esDiaLaboral">Selecciona una hora</option>
                                                    <option value="" disabled selected v-else>--:--</option>
													<option v-if="!esDiaLaboral" v-for="h in horasApertura" :key="h">
														{{ formatearHora(h) }}
													</option>
												</select>
                                                <span class="form-text text-danger" v-if="!fechaApertura && !esDiaLaboral">Debe seleccionar una fecha de apertura antes</span>
                                                <span class="form-text text-danger" v-if="!horaApertura && fechaApertura && !esDiaLaboral">Debe seleccionar una hora</span>

											</div>

											<div class="col-md-3 col-sm-12">
												<label>Hora de cierre</label>
												<select class="form-control" v-bind:disabled="esDiaLaboral || masDeUnDia || !horaApertura" v-model="horaCierre" @change="validaciones">
                                                    <option value="" disabled selected v-if="!esDiaLaboral">Selecciona una hora</option>
                                                    <option value="" disabled selected v-else>--:--</option>
													<option v-if="!esDiaLaboral" v-for="h in horasCierre" :key="h">
														{{ formatearHora(h) }}
													</option>
												</select>
                                                <span class="form-text text-danger" v-if="fechaApertura && !horaApertura && !esDiaLaboral && !masDeUnDia">Debe seleccionar una hora de apertura antes</span>
                                                <span class="form-text text-danger" v-if="!horaCierre && horaApertura && !esDiaLaboral && !masDeUnDia">Debe seleccionar una hora</span>
											</div>

											<div class="col-md-3 col-sm-12 align-self-center">
												<form>
													<label for="opcion1">
														<input type="checkbox" id="opcion1" name="opcion1" value="opcion1" v-model="esDiaLaboral" @change="validaciones">
														Día no laboral
													</label>
												</form>
											</div>
										</div>

                                        <div class="row mt-5 mb-5">
                                            <div class="col-6 col-sm-12 col-md-4">
                                                <form>
                                                    <label for="opcion2">
                                                        <input type="checkbox" id="opcion2" name="opcion2" value="opcion1" v-model="masDeUnDia" v-bind:disabled="fechaAperturaInvalida || !fechaApertura" @change="validaciones">
                                                        Más de un día
                                                    </label>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="row mt-5 mb-5" v-if="masDeUnDia">
                                            <div class="col-6 col-sm-12 col-md-4">
												<label>Fecha de cierre</label>
												<input type="date" class="form-control" v-model="fechaCierre" @change="validaciones">
                                                <span class="form-text text-danger" v-if="!fechaCierre">Debe seleccionar una fecha</span>
<!--                                                <span class="form-text text-danger" v-if="fechaCierreInvalida">No se puede seleccionar una fecha igual o pasada a la hora de Apertura</span>-->
											</div>
                                            <div class="col-6 col-md-4">
												<label>Hora de cierre</label>
												<select class="form-control" v-bind:disabled="esDiaLaboral || !fechaCierre" v-model="horaCierre" @change="validaciones">
                                                    <option value="" disabled selected v-if="esDiaLaboral">--:--</option>
                                                    <option value="" disabled selected v-else>Selecciona una hora</option>
													<option v-if="!esDiaLaboral" v-for="h in horasCierre" :key="h" v-model="horaCierre">
														{{ formatearHora(h) }}
													</option>
												</select>
                                                <span class="form-text text-danger" v-if="!fechaCierre && !esDiaLaboral">Debe seleccionar una fecha de cierre antes</span>
                                                <span class="form-text text-danger" v-if="fechaCierre && !horaCierre && !esDiaLaboral">Debe seleccionar una hora</span>
											</div>
                                        </div>

										<div class="col-md-3 col-sm-12">
											<div class="col-12">
												<label for="mensaje">Mensaje</label>
												<textarea class="form-control" id="mensaje" rows="4" v-model="mensaje" placeholder="Escribe un mensaje..."></textarea>
											</div>
										</div>

									</div>
								</div>
								
								<div class="col-12 mt-10 p-4 rounded border shadow-sm" v-if="resumenHorario.length > 0">
									<h3 class="mb-4 font-weight-bold text-dark text-center">
										Vista Previa del Mensaje
									</h3>
									<hr class="w-100 mb-4">
									
									<!-- Modo Edición -->
									<div v-if="editingMessage" class="message-edit-container">
										<div class="form-group">
											<textarea 
												v-model="mensajeEditable"
												class="form-control"
												rows="5"
												style="resize: vertical; min-height: 120px;"
												placeholder="Edita el mensaje aquí..."
											></textarea>
										</div>
										<div class="d-flex justify-content-end mt-3 gap-2">
											<button 
												@click="cancelMessageEdit"
												class="btn btn-outline-secondary mr-2"
											>
												<i class="fas fa-times mr-1"></i>
												Cancelar
											</button>
											<button 
												@click="saveMessagePreview"
												class="btn btn-primary"
											>
												<i class="fas fa-save mr-1"></i>
												Guardar Cambios
											</button>
										</div>
									</div>

									<!-- Modo Visualización -->
									<div v-else class="message-preview-container">
										<div class="p-3 bg-light rounded">
											<p class="mb-0 white-space-pre-wrap">{{ mensajePreview }}</p>
										</div>
										<div class="d-flex justify-content-end mt-3">
											<button 
												@click="editMessage"
												class="btn btn-outline-primary"
											>
												<i class="fas fa-edit mr-1"></i>
												Personalizar Mensaje
											</button>
										</div>
									</div>
								</div>
								<div class="col-12 mt-10 p-10 rounded border"  >
									<h3 class="mb-10 font-weight-bold text-dark mb-10 text-center">Resumen del horario especial</h3>
									<hr class="w-100">
									<div class="row justify-content-center mb-10">
										<div class="col-12 d-flex justify-content-center">
											<table class="table table-bordered mt-7 dataTable no-footer dtr-inline collapsed" style="width: 80%;">
												<thead class="bg-dark text-light text-center">
													<tr role="row">
														<th>Día</th>
                                                        <th>Fecha</th>
														<th v-if="!esDiaLaboral">Hora de Apertura</th>
														<th v-if="!esDiaLaboral">Hora de Cierre</th>
                                                        <td v-else>Status</td>
														<th v-if="mensaje">Descripción</th>
													</tr>
												</thead>
												<tbody>
													<tr style="text-align:center;" role="row" v-for="(registro, index) in resumenHorario">
														<td>{{ registro.dia }}</td>
                                                        <td>{{ registro.fecha }}</td>
														<td v-if="!esDiaLaboral">{{ registro.horaInicio }}</td>
														<td v-if="!esDiaLaboral">{{ registro.horaFin }}</td>
                                                        <td v-else>{{ registro.laboral }}</td>
														<td v-if="mensaje">{{mensaje}}</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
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
	<script src=""></script>
	<script src="assets/plugins/global/plugins.bundle.js"></script>
	<script src="assets/plugins/custom/prismjs/prismjs.bundle.js"></script>
	<script src="assets/js/scripts.bundle.js"></script>
	<!--end::Global Theme Bundle-->
	<!--begin::Page Scripts(used by this page)-->
	<!-- <script src="assets/js/pages/custom/wizard/wizard-3.js"></script> -->
	<!--end::Page Scripts-->
	<script src="https://intl-tel-input.com/node_modules/intl-tel-input/build/js/intlTelInput.js?71"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" integrity="sha512-T/tUfKSV1bihCnd+MxKD0Hm1uBBroVYBOYSk1knyvQ9VyZJpc/ALb4P0r6ubwVPSGB2GvjeoMAJJImBG12TiaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>