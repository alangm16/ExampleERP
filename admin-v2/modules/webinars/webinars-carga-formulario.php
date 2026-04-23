<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Carga masiva de usuarios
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
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" @click="inscribirUsuarios()" class="btn btn-primary font-weight-bold" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i> Guardar
					</button>
				</div>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab" href="#producto_datos_generales">
									<span class="nav-icon">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Selected-file.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<polygon points="0 0 24 0 24 24 0 24"/>
													<path d="M4.85714286,1 L11.7364114,1 C12.0910962,1 12.4343066,1.12568431 12.7051108,1.35473959 L17.4686994,5.3839416 C17.8056532,5.66894833 18,6.08787823 18,6.52920201 L18,19.0833333 C18,20.8738751 17.9795521,21 16.1428571,21 L4.85714286,21 C3.02044787,21 3,20.8738751 3,19.0833333 L3,2.91666667 C3,1.12612489 3.02044787,1 4.85714286,1 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
													<path d="M6.85714286,3 L14.7364114,3 C15.0910962,3 15.4343066,3.12568431 15.7051108,3.35473959 L20.4686994,7.3839416 C20.8056532,7.66894833 21,8.08787823 21,8.52920201 L21,21.0833333 C21,22.8738751 20.9795521,23 19.1428571,23 L6.85714286,23 C5.02044787,23 5,22.8738751 5,21.0833333 L5,4.91666667 C5,3.12612489 5.02044787,3 6.85714286,3 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero"/>
												</g>
											</svg><!--end::Svg Icon-->
										</span>
									</span>
									<span class="nav-text font-size-lg">Carga de Usuarios</span>
								</a>
							</li>
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-xl-0 px-7" id="producto_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-1"></div>
									<div class="col-xl-10 my-2 px-xl-0">

										<!--begin::Row-->
										<div class="form-group row align-items-center">
											<label class="col-form-label col-md-2 col-12 text-lg-right text-left">Webinar</label>
											<select  class=" col-md-10 col-12 form-control form-control-solid" v-model="webinar" name="webinar" >				
												<option v-for="cur in sel_webinar" :value=cur.ID >{{cur.NOMBRE}}</option>
											</select> 
										</div>
                                        <div class="form-group row align-items-center">
                                            <label class="col-form-label col-md-2 col-12 text-lg-right text-left">Fecha</label>
											<select :disabled="fechas.length === 0 && webinar" class="col-md-10 col-12 form-control form-control-solid" v-model="fecha" name="fecha" >				
												<option v-for="fec in fechas" :value=fec.ID >{{fec.FECHA_INICIO}}</option>
											</select>
                                            <span v-if="fechas.length === 0 && webinar" class="text-warning">Sin fechas disponibles</span>
                                        </div>
										<div class="form-group row align-items-center">
											<label class="col-form-label col-md-3 col-12 text-lg-right text-left">Número de usuarios</label>
											<input type="text" v-model="no_usuarios" @blur="resizeUsuarios()" class="form-control col-md-3 col-12">
											<label class="col-form-label col-md-3 col-12 text-lg-right text-left mt-lg-0 mt-7">Costo</label>
											<input type="text" :value="precio.COSTO | divisa" class="form-control col-md-3 col-12" disabled>
										</div>
										<!--end::Row-->

										<div v-for="(usuario, idx) in usuarios" class="border-bottom mt-3">
											<div class=" row mb-4 align-items-center">
												<label class="col-form-label col-xl-1 col-12 text-xl-right text-left">Usuario {{(idx+1)}}</label>
												<input type="text" class="form-control col-lg-2 col-6" v-model="usuario.datos.EMAIL" @change="evento => buscarUsuario(usuario, evento)" placeholder="Correo">
												<input type="text" class="form-control col-xl-2 col-lg-3 col-6" v-model="usuario.datos.NOMBRE" placeholder="Nombre completo">
												<input type="text" class="form-control col-lg-2 col-4" v-model="usuario.datos.TELEFONO" placeholder="Teléfono">
												<select name="tipo_pago" class="form-control col-lg-2 col-4 form-control-solid" v-model="usuario.datos_pago.pago" @change="obtenerTipo(usuario)" :disabled="fecha == ''">
													<option value="">Tipo de pago...</option>
													<option value="1" >Efectivo</option>
													<option value="2">Tarjeta de débito</option>
													<option value="3">Tarjeta de crédito</option>
													<option value="4">Transferencia</option>
													<option v-if="usuario.datos_pago.pago == '5'" value="5">Cupón</option>				
												</select>
												<input type="text" class="form-control col-lg-2 col-3" v-model="usuario.datos_pago.cupon.NOMBRE" placeholder="Cupón" @change="buscarCupon(usuario)" :disabled="fecha == ''">
												<div class="d-flex col-1 justify-content-center">
													<button
														:disabled="usuarios.length <= 1"
														@click="eliminarUsuario(idx)"
														class="btn btn-icon btn-icon-danger">
														<i class="fas fa-trash"></i>
													</button>
												</div>
											</div>
											<div >
												<div v-if="usuario.datos_pago.pago==='1'" class="row mb-4">
													<div class="col-xl-1"></div>
													<input type="text" class="form-control col-xl-2 col-lg-3 col-6" name="pago" v-model="usuario.datos_pago.paga_con" @change="evento => obtenerCambio(usuario, evento)" placeholder="Paga con" />
													<input type="text" class="form-control col-xl-2 col-lg-3 col-6" name="cambio" :value="usuario.datos_pago.precio.CAMBIO" placeholder="Cambio" disabled />
												</div>
												<div v-else-if="usuario.datos_pago.pago==='2' || usuario.datos_pago.pago==='3'" class="row mb-4">
													<div class="col-xl-1"></div>
													<input type="text" class="form-control col-xl-2 col-lg-3 col-12" name="folio" v-model="usuario.datos_pago.folio" placeholder="Folio" /> 
												</div>
												<div v-else-if="usuario.datos_pago.pago==='4'" class="row mb-4">
													<div class="col-xl-1"></div>
													<input type="text" class="form-control col-xl-2 col-lg-3 col-4" name="banco" v-model="usuario.datos_pago.banco" placeholder="Banco"/>
													<input type="text" class="form-control col-lg-2 col-4" name="cuenta" v-model="usuario.datos_pago.cuenta" placeholder="Cuenta" />
													<input type="text" class="form-control col-lg-2 col-4" name="referencia" v-model="usuario.datos_pago.referencia" placeholder="Referencia"/> 
													<input class="form-control col-lg-2 col-6" type="date"  v-model="usuario.datos_pago.date"/>
													<input class="form-control col-lg-2 col-6" type="time" v-model="usuario.datos_pago.hora"/>
												</div>
												
											</div>
											<label v-if="usuario.errores.length > 0" v-for="error in usuario.errores" class="col-12 text-danger">{{error}}</label>
										
										</div>

										<div class="row justify-content-center mt-3">
											<button class="btn btn-primary col-md-3 col-6" @click="nuevoUsuario()">Agregar fila</button>
										</div>
										
										

									</div>
								</div>
								<!--end::Row-->
							</div>
							<!--end::Tab-->
						</div>
					</form>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
</div>