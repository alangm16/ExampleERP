<?= $_REQUEST['id_lote'] ? '<script>var id_lote = ' . $_REQUEST['id_lote'] . '</script>' : '<script>var id_lote = null </script>' ?>
<?= $_REQUEST['tab'] ? '<script>var tab = "' . $_REQUEST['tab'] . '"</script>' : '<script>var tab = null </script>' ?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div id="kt_subheader" class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" data-toggle="tooltip" data-placement="top" data-original-title="Regresar" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2"><i class="far fa-caret-square-left"></i></a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Expediente
				</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<div id="kt_subheader_search" class="d-flex align-items-center">
					<span id="kt_subheader_total" class="text-dark-50 font-weight-bold"></span>
				</div>
			</div>
			<div class="d-flex align-items-center">
				<div class="btn-group ml-2">
					<button v-if="vista_expediente_reservado" type="button" @click="actualizar_cambios" class="btn btn-success font-weight-bold btn-sm px-3 font-size-base">
						<span>Guardar cambios <span v-if="cambios" class="label label-xl label-dot label-white mr-2"></span>
					</button>
				</div>
				<div v-if="!vista_expediente_reservado" class="btn-group ml-2">
					<button type="button" data-toggle="modal" data-target="#pagos_modal" class="btn btn-primary font-weight-bold btn-sm px-3 font-size-base">
						Generar pagos
					</button>
				</div>
			</div>
		</div>
	</div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Dashboard-->
			<!--begin::Row-->
			<div class="row">
				<div class="col-xl-4">
					<!--begin::Card-->
					<div class="card card-custom">
						<!--begin::Header-->
						<div class="card-header h-auto py-4">
							<div class="card-title">
								<h3 class="card-label">Datos de expediente
									<span class="d-block text-muted pt-2 font-size-sm">Ubari Cloud</span>
								</h3>
							</div>
						</div>
						<!--end::Header-->
						<!--begin::Body-->
						<div class="card-body py-4">
							<div class="mb-4">
								<label class="font-size-h5 font-weight-bolder text-dark">Lote</label>
								<!--begin::Group list-->
								<div class=" row">
									<label class="col-4 col-form-label">Nombre:</label>
									<div class="col-8">
										<span class="form-control-plaintext font-weight-bolder">{{nombre}}</span>
									</div>
								</div>
								<div class=" row">
									<label class="col-4 col-form-label">Estatus:</label>
									<div class="col-8">
										<span v-bind:class="classEstatus" class="form-control-plaintext font-weight-bolder label label-lg label-inline">{{estatus_lote}}</span>
									</div>
								</div>
								<div class=" row">
									<label class="col-4 col-form-label">Area:</label>
									<div class="col-8">
										<span v-bind:class="classEstatus" class="form-control-plaintext font-weight-bolder">{{formatear_numero(area)}} m<sup>2</sup></span>
									</div>
								</div>
								<!--end::Group list-->
							</div>

							<div class="mb-4">
								<label class="font-size-h5 font-weight-bolder text-dark">Cliente</label>
								<!--begin::Group list-->
								<div class=" row">
									<label class="col-4 col-form-label">Nombre:</label>
									<div class="col-8">
										<span class="form-control-plaintext font-weight-bolder">{{nombre_cliente}}</span>
									</div>
								</div>
								<div class=" row">
									<label class="col-4 col-form-label">Email:</label>
									<div class="col-8">
										<span class="form-control-plaintext font-weight-bolder">{{email_cliente}}</span>
									</div>
								</div>
								<div class=" row">
									<label class="col-4 col-form-label">Telefono:</label>
									<div class="col-8">
										<span class="form-control-plaintext font-weight-bolder">{{telefono_cliente}}</span>
									</div>
								</div>
								<!--end::Group list-->
							</div>
							<div class="mb-4">
								<label class="font-size-h5 font-weight-bolder text-dark">Expediente</label>
								<!--begin::Group list-->
								<div class=" row">
									<label class="col-4 col-form-label">Estatus:</label>
									<div class="col-8">
										<span class="form-control-plaintext font-weight-bolder">{{estatus_expediente}}</span>
									</div>
								</div>
								<!--end::Group list-->
							</div>
							<div class="mt-3">
								<button :disabled="vista_expediente_reservado || !configuracion" type="button" @click="guardar_cambios" type="button" class="btn btn-primary btn-lg btn-block">
									Reservar
								</button>
								<button :disabled="estatus_expediente === 'completo' || !vista_expediente_reservado" @click="expediente_completado" type="button" class="btn btn-success btn-lg btn-block">Expediente completado</button>
							</div>
						</div>
						<!--end::Body-->
					</div>
					<!--end::Card-->
				</div>
				<div class="col-xl-8">
					<!--begin::Card-->
					<div class="card card-custom gutter-b">
						<!--begin::Header-->
						<div class="card-header card-header-tabs-line">
							<div class="card-toolbar">
								<ul class="nav nav-tabs nav-tabs-space-lg nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
									<!-- <li class="nav-item mr-3">
										<a class="nav-link active" data-toggle="tab" href="#lote">
											<span class="nav-icon mr-2">
												<span class="svg-icon mr-3"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24"/>
														<path d="M4.85714286,1 L11.7364114,1 C12.0910962,1 12.4343066,1.12568431 12.7051108,1.35473959 L17.4686994,5.3839416 C17.8056532,5.66894833 18,6.08787823 18,6.52920201 L18,19.0833333 C18,20.8738751 17.9795521,21 16.1428571,21 L4.85714286,21 C3.02044787,21 3,20.8738751 3,19.0833333 L3,2.91666667 C3,1.12612489 3.02044787,1 4.85714286,1 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
														<path d="M6.85714286,3 L14.7364114,3 C15.0910962,3 15.4343066,3.12568431 15.7051108,3.35473959 L20.4686994,7.3839416 C20.8056532,7.66894833 21,8.08787823 21,8.52920201 L21,21.0833333 C21,22.8738751 20.9795521,23 19.1428571,23 L6.85714286,23 C5.02044787,23 5,22.8738751 5,21.0833333 L5,4.91666667 C5,3.12612489 5.02044787,3 6.85714286,3 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero"/>
													</g>
												</svg></span>
											</span>
											<span class="nav-text">Lote</span>
										</a>
									</li> -->
									<li class="nav-item mr-3">
										<a class="nav-link active" data-toggle="tab" href="#datos_clientes">
											<span class="nav-icon">
												<i class="fas fa-user"></i>
											</span>
											<span class="nav-text font-size-lg">Cliente</span>
										</a>
									</li>
									<li class="nav-item mr-3">
										<a class="nav-link" data-toggle="tab" href="#expediente">
											<span class="nav-icon">
												<i class="far fa-file-archive"></i>
											</span>
											<span class="nav-text font-size-lg">Expediente</span>
										</a>
									</li>
									<li class="nav-item mr-3">
										<a class="nav-link" data-toggle="tab" href="#control_pagos">
											<span class="nav-icon">
												<i class="far fa-money-bill-alt"></i>
											</span>
											<span class="nav-text font-size-lg">Control de pagos</span>
										</a>
									</li>
								</ul>
							</div>
						</div>
						<!--end::Header-->
						<!--begin::Body-->
						<div class="card-body px-0">
							<div class="tab-content pt-5">
								<!--begin::Tab Content-->
								<!-- <div class="tab-pane" id="lote" role="tabpanel">
									<div>
										lote
									</div>
								</div> -->
								<!--end::Tab Content-->
								<!--begin::Tab Content-->
								<div class="tab-pane active" id="datos_clientes" role="tabpanel">
									<form class="form input_cambios">
										<div class="row">
											<div class="col-lg-9 col-xl-6 offset-xl-3">
												<h3 class="font-size-h6 mb-5">Datos de Contacto:</h3>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-xl-3 col-lg-3 col-form-label text-right">Nombre</label>
											<div class="col-lg-9 col-xl-6">
												<input class="form-control form-control-lg form-control-solid" type="text" v-model="nombre_cliente">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-xl-3 col-lg-3 col-form-label text-right">Email</label>
											<div class="col-lg-9 col-xl-6">
												<div class="input-group input-group-lg input-group-solid">
													<div class="input-group-prepend">
														<span class="input-group-text">
															<i class="la la-at"></i>
														</span>
													</div>
													<input type="text" class="form-control form-control-lg form-control-solid" v-model="email_cliente">
												</div>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-xl-3 col-lg-3 col-form-label text-right">Télefono</label>
											<div class="col-lg-9 col-xl-6">
												<div class="input-group input-group-lg input-group-solid">
													<div class="input-group-prepend">
														<span class="input-group-text">
															<i class="la la-phone"></i>
														</span>
													</div>
													<input type="text" class="form-control form-control-lg form-control-solid" v-model="telefono_cliente">
												</div>
											</div>
										</div>
									</form>
									<div class="container">
										<div class="row">
											<div class="col-md-4 mb-6">
												<div :class="ine_cliente ? 'd-none' : '' ">
													<div class="mx-auto mb-9">
														<h4 class="text-center">INE</h4>
													</div>
													<div class="dropzone dropzone-default dropzone-primary" id="dropzone_ine">
														<div class="dropzone-msg dz-message needsclick">
															<h3 class="dropzone-msg-title">
																Arrastra tu archivo aquí o da click aquí
															</h3>
															<span class="dropzone-msg-desc">
																Solo archivos pdf son permitidos
															</span>
														</div>
													</div>
												</div>
												<div :class="!ine_cliente ? 'd-none' : '' ">
													<div class="card card-custom gutter-b card-stretch">
														<div class="card-header border-0">
															<h3 class="card-title"></h3>
															<div class="card-toolbar">
																<div class="dropdown dropdown-inline">
																	<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																		<i class="ki ki-bold-more-hor"></i>
																	</a>
																	<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
																		<!--begin::Navigation-->
																		<ul class="navi navi-hover py-5">
																			<li class="navi-item" @click="ine_cliente = null">
																				<a href="" class="navi-link">
																					<span class="navi-icon">
																						<i class="flaticon2-delete"></i>
																					</span>
																					<span class="navi-text">Reemplazar</span>
																				</a>
																			</li>
																		</ul>
																		<!--end::Navigation-->
																	</div>
																</div>
															</div>
														</div>
														<a data-toggle="tooltip" data-theme="dark" title="Ver archivo" :href="repo + '/' + ine_cliente" target="_blank">
															<div class="card-body">
																<div class="d-flex flex-column align-items-center">
																	<!--begin: Icon-->
																	<img alt="PDF INE" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
																	<!--end: Icon-->
																	<!--begin: Tite-->
																	<p class="text-center text-dark-75 font-weight-bold mt-15 font-size-lg">INE.pdf</p>
																	<!--end: Tite-->
																</div>
															</div>
														</a>
													</div>
												</div>
											</div>
											<div class="col-md-4 mb-6">
												<div :class="rfc_cliente? 'd-none' : '' ">
													<div class="mx-auto mb-9">
														<h4 class="text-center">RFC</h4>
													</div>
													<div class="dropzone dropzone-default dropzone-primary" id="dropzone_rfc">
														<div class="dropzone-msg dz-message needsclick">
															<h3 class="dropzone-msg-title">
																Arrastra tu archivo aquí o da click aquí
															</h3>
															<span class="dropzone-msg-desc">
																Solo archivos pdf son permitidos
															</span>
														</div>
													</div>
												</div>
												<div :class="!rfc_cliente? 'd-none' : '' ">
													<div class="card card-custom gutter-b card-stretch">
														<div class="card-header border-0">
															<h3 class="card-title"></h3>
															<div class="card-toolbar">
																<div class="dropdown dropdown-inline">
																	<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																		<i class="ki ki-bold-more-hor"></i>
																	</a>
																	<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
																		<!--begin::Navigation-->
																		<ul class="navi navi-hover py-5">
																			<li class="navi-item" @click="rfc_cliente = null">
																				<a href="" class="navi-link">
																					<span class="navi-icon">
																						<i class="flaticon2-delete"></i>
																					</span>
																					<span class="navi-text">Reemplazar</span>
																				</a>
																			</li>
																		</ul>
																		<!--end::Navigation-->
																	</div>
																</div>
															</div>
														</div>
														<a data-toggle="tooltip" data-theme="dark" title="Ver archivo" :href="repo + '/' + rfc_cliente" target="_blank">
															<div class="card-body">
																<div class="d-flex flex-column align-items-center">
																	<!--begin: Icon-->
																	<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
																	<!--end: Icon-->
																	<!--begin: Tite-->
																	<p class="text-center text-dark-75 font-weight-bold mt-15 font-size-lg">RFC.pdf</p>
																	<!--end: Tite-->
																</div>
															</div>
														</a>
													</div>
												</div>
											</div>
											<div class="col-md-4 mb-6">
												<div :class="comprobante_cliente ? 'd-none' : '' ">
													<div class="mx-auto mb-3">
														<h4 class="text-center">Comprobante de domicilio</h4>
													</div>
													<div class="dropzone dropzone-default dropzone-primary" id="dropzone_comprobante">
														<div class="dropzone-msg dz-message needsclick">
															<h3 class="dropzone-msg-title">
																Arrastra tu archivo aquí o da click aquí
															</h3>
															<span class="dropzone-msg-desc">
																Solo archivos pdf son permitidos
															</span>
														</div>
													</div>
												</div>
												<div :class="!comprobante_cliente ? 'd-none' : '' ">
													<div class="card card-custom gutter-b card-stretch">
														<div class="card-header border-0">
															<h3 class="card-title"></h3>
															<div class="card-toolbar">
																<div class="dropdown dropdown-inline">
																	<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																		<i class="ki ki-bold-more-hor"></i>
																	</a>
																	<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
																		<!--begin::Navigation-->
																		<ul class="navi navi-hover py-5">
																			<li class="navi-item" @click="comprobante_cliente = null">
																				<a href="" class="navi-link">
																					<span class="navi-icon">
																						<i class="flaticon2-delete"></i>
																					</span>
																					<span class="navi-text">Reemplazar</span>
																				</a>
																			</li>
																		</ul>
																		<!--end::Navigation-->
																	</div>
																</div>
															</div>
														</div>
														<a data-toggle="tooltip" data-theme="dark" title="Ver archivo" :href="repo + '/' + comprobante_cliente" target="_blank">
															<div class="card-body">
																<div class="d-flex flex-column align-items-center">
																	<!--begin: Icon-->
																	<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
																	<!--end: Icon-->
																	<!--begin: Tite-->
																	<p class="text-center text-dark-75 font-weight-bold mt-15 font-size-lg">Comprobante de Domicilio.pdf</p>
																	<!--end: Tite-->
																</div>
															</div>
														</a>
													</div>
												</div>
											</div>
											<div class="col-md-4 mb-6">
												<div :class="acta_nacimiento ? 'd-none' : '' ">
													<div class="mx-auto mb-3">
														<h4 class="text-center">Acta de nacimiento</h4>
													</div>
													<div class="dropzone dropzone-default dropzone-primary" id="dropzone_acta_nacimiento">
														<div class="dropzone-msg dz-message needsclick">
															<h3 class="dropzone-msg-title">
																Arrastra tu archivo aquí o da click aquí
															</h3>
															<span class="dropzone-msg-desc">
																Solo archivos pdf son permitidos
															</span>
														</div>
													</div>
												</div>
												<div :class="!acta_nacimiento ? 'd-none' : '' ">
													<div class="card card-custom gutter-b card-stretch">
														<div class="card-header border-0">
															<h3 class="card-title"></h3>
															<div class="card-toolbar">
																<div class="dropdown dropdown-inline">
																	<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																		<i class="ki ki-bold-more-hor"></i>
																	</a>
																	<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
																		<!--begin::Navigation-->
																		<ul class="navi navi-hover py-5">
																			<li class="navi-item" @click="acta_nacimiento = null">
																				<a href="" class="navi-link">
																					<span class="navi-icon">
																						<i class="flaticon2-delete"></i>
																					</span>
																					<span class="navi-text">Reemplazar</span>
																				</a>
																			</li>
																		</ul>
																		<!--end::Navigation-->
																	</div>
																</div>
															</div>
														</div>
														<a data-toggle="tooltip" data-theme="dark" title="Ver archivo" :href="repo + '/' + acta_nacimiento" target="_blank">
															<div class="card-body">
																<div class="d-flex flex-column align-items-center">
																	<!--begin: Icon-->
																	<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
																	<!--end: Icon-->
																	<!--begin: Tite-->
																	<p class="text-center text-dark-75 font-weight-bold mt-15 font-size-lg">Acta de nacimiento.pdf</p>
																	<!--end: Tite-->
																</div>
															</div>
														</a>
													</div>
												</div>
											</div>
											<div class="col-md-4 mb-6">
												<div :class="acta_matrimonio ? 'd-none' : '' ">
													<div class="mx-auto mb-3">
														<h4 class="text-center">Acta de matrimonio</h4>
													</div>
													<div class="dropzone dropzone-default dropzone-primary" id="dropzone_acta_matrimonio">
														<div class="dropzone-msg dz-message needsclick">
															<h3 class="dropzone-msg-title">
																Arrastra tu archivo aquí o da click aquí
															</h3>
															<span class="dropzone-msg-desc">
																Solo archivos pdf son permitidos
															</span>
														</div>
													</div>
												</div>
												<div :class="!acta_matrimonio ? 'd-none' : '' ">
													<div class="card card-custom gutter-b card-stretch">
														<div class="card-header border-0">
															<h3 class="card-title"></h3>
															<div class="card-toolbar">
																<div class="dropdown dropdown-inline">
																	<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																		<i class="ki ki-bold-more-hor"></i>
																	</a>
																	<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
																		<!--begin::Navigation-->
																		<ul class="navi navi-hover py-5">
																			<li class="navi-item" @click="acta_matrimonio = null">
																				<a href="" class="navi-link">
																					<span class="navi-icon">
																						<i class="flaticon2-delete"></i>
																					</span>
																					<span class="navi-text">Reemplazar</span>
																				</a>
																			</li>
																		</ul>
																		<!--end::Navigation-->
																	</div>
																</div>
															</div>
														</div>
														<a data-toggle="tooltip" data-theme="dark" title="Ver archivo" :href="repo + '/' + acta_matrimonio" target="_blank">
															<div class="card-body">
																<div class="d-flex flex-column align-items-center">
																	<!--begin: Icon-->
																	<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
																	<!--end: Icon-->
																	<!--begin: Tite-->
																	<p class="text-center text-dark-75 font-weight-bold mt-15 font-size-lg">Acta de matrimonio.pdf</p>
																	<!--end: Tite-->
																</div>
															</div>
														</a>
													</div>
												</div>
											</div>
											<div class="col-md-4 mb-6">
												<div :class="solicitud_compra ? 'd-none' : '' ">
													<div class="mx-auto mb-3">
														<h4 class="text-center">Solicitud de compra</h4>
													</div>
													<div class="dropzone dropzone-default dropzone-primary" id="dropzone_solicitud_compra">
														<div class="dropzone-msg dz-message needsclick">
															<h3 class="dropzone-msg-title">
																Arrastra tu archivo aquí o da click aquí
															</h3>
															<span class="dropzone-msg-desc">
																Solo archivos pdf son permitidos
															</span>
														</div>
													</div>
												</div>
												<div :class="!solicitud_compra ? 'd-none' : '' ">
													<div class="card card-custom gutter-b card-stretch">
														<div class="card-header border-0">
															<h3 class="card-title"></h3>
															<div class="card-toolbar">
																<div class="dropdown dropdown-inline">
																	<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																		<i class="ki ki-bold-more-hor"></i>
																	</a>
																	<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
																		<!--begin::Navigation-->
																		<ul class="navi navi-hover py-5">
																			<li class="navi-item" @click="solicitud_compra = null">
																				<a href="" class="navi-link">
																					<span class="navi-icon">
																						<i class="flaticon2-delete"></i>
																					</span>
																					<span class="navi-text">Reemplazar</span>
																				</a>
																			</li>
																		</ul>
																		<!--end::Navigation-->
																	</div>
																</div>
															</div>
														</div>
														<a data-toggle="tooltip" data-theme="dark" title="Ver archivo" :href="repo + '/' + solicitud_compra" target="_blank">
															<div class="card-body">
																<div class="d-flex flex-column align-items-center">
																	<!--begin: Icon-->
																	<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
																	<!--end: Icon-->
																	<!--begin: Tite-->
																	<p class="text-center text-dark-75 font-weight-bold mt-15 font-size-lg">Solicitud de compra.pdf</p>
																	<!--end: Tite-->
																</div>
															</div>
														</a>
													</div>
												</div>
											</div>
											<div class="col-md-12 mb-6 mt-4">
												<h4>Referencia 1</h4>
												<hr>
												<div class="row">
													<div class="col-6">
														<div class="form-group">
															<label class="font-weight-bold">Número de teléfono</label>
															<input class="form-control form-control-lg form-control-solid" type="text" v-model="referencia_a.referencia">
														</div>
													</div>
													<div class="col-6">
														<div class="form-group">
															<label class="font-weight-bold">Parentesco</label>
															<input class="form-control form-control-lg form-control-solid" type="text" v-model="referencia_a.parentesco">
														</div>
													</div>
													<div class="col-12">
														<div class="form-group">
															<label class="font-weight-bold">Nombre</label>
															<input class="form-control form-control-lg form-control-solid" type="text" v-model="referencia_a.nombre">
														</div>
													</div>
													
												</div>
												
											</div>
											<div class="col-12 mb-6">
											<h4>Referencia 2</h4>
												<hr>
												<div class="row">
													<div class="col-6">
														<div class="form-group">
															<label class="font-weight-bold">Número de teléfono</label>
															<input class="form-control form-control-lg form-control-solid" type="text" v-model="referencia_b.referencia">
														</div>
													</div>
													<div class="col-6">
														<div class="form-group">
															<label class="font-weight-bold">Parentesco</label>
															<input class="form-control form-control-lg form-control-solid" type="text" v-model="referencia_b.parentesco">
														</div>
													</div>
													<div class="col-12">
														<div class="form-group">
															<label class="font-weight-bold">Nombre</label>
															<input class="form-control form-control-lg form-control-solid" type="text" v-model="referencia_b.nombre">
														</div>
													</div>
													
												</div>
											</div>
										</div>
									</div>
								</div>
								<!--end::Tab Content-->
								<!--begin::Tab Content-->
								<div class="tab-pane" id="expediente" role="tabpanel">
									<form class="form">
										<div class="form-group row">
											<label class="col-xl-3 col-lg-3 col-form-label text-right">Estatus</label>
											<div class="col-lg-9 col-xl-6">
												<label class="col-form-label text-right">{{estatus_expediente}}</label>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-xl-3 col-lg-3 col-form-label text-right">Notas</label>
											<div class="col-lg-9 col-xl-6">
												<textarea class="form-control form-control-lg form-control-solid" type="text" v-model="notas_expediente"></textarea>
											</div>
										</div>
									</form>
								</div>
								<!--end::Tab Content-->
								<!--begin::Tab Content-->
								<div class="tab-pane" id="control_pagos" role="tabpanel">
									<div class="card-body pt-0">
										<!--begin: Datatable-->
										<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-control-pagos">
											<thead>
												<tr>
													<th>Fecha Limite</th>
													<th>Pago</th>
													<th>Cantidad</th>
													<th>Estatus</th>
													<th></th>
												</tr>
											</thead>
										</table>
										<!--end: Datatable-->
									</div>
									<div v-if="!vista_pagos_generados" class="card-body p-0">
										<div class="px-8">
											<div class="alert alert-light" role="alert">
												Los pagos aún no han sido generados
											</div>
										</div>
									</div>
								</div>
								<!--end::Tab Content-->
							</div>
						</div>
						<!--end::Body-->
					</div>
					<!-- end::Card-->
				</div>
			</div>
			<!--end::Row-->
			<!--end::Dashboard-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
	<!-- Modal-->
	<div class="modal fade" id="pagos_modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 id="modal-pago-tarjeta-label" class="modal-title">Pagos</h5>
					<button type="button" data-dismiss="modal" aria-label="Close" class="close"><i aria-hidden="true" class="ki ki-close"></i></button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-4 col-form-label">Precio por m<sup>2</sup>: </label>
						<div class="col-8">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">$</span>
								</div>
								<input type="text" v-model="precio" disabled @keyup="precio = this.event.target.value;" class="form-control txt-cantidad">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Apartado: </label>
						<div class="col-8">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">$</span>
								</div>
								<input type="text" v-model="apartado" disabled @keyup="apartado = this.event.target.value;" class="form-control txt-cantidad">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Enganche: </label>
						<div class="col-8">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">%</span>
								</div>
								<input type="text" v-model="enganche" disabled @keyup="enganche = this.event.target.value;" class="form-control txt-cantidad">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Anualidad 1: </label>
						<div class="col-8">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">%</span>
								</div>
								<input type="text" v-model="anualidad1" disabled @keyup="anualidad1 = this.event.target.value;" class="form-control txt-cantidad">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Anualidad 2: </label>
						<div class="col-8">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">%</span>
								</div>
								<input type="text" v-model="anualidad2" disabled @keyup="anualidad2 = this.event.target.value;" class="form-control txt-cantidad">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Promociones</label>
						<div class="col-8">
							<select class="form-control" v-model="op_promocion">
								<option :value="{tipo: '', valor: '0'}"> Ninguna</option>
								<option v-for="promocion in promociones" :value="{tipo: promocion.TIPO_PROMOCION, valor: promocion.VALOR_PROMOCION}">
									{{promocion.TIPO_PROMOCION === "valor" ? "$" + formatear_numero(promocion.VALOR_PROMOCION) : formatear_numero(promocion.VALOR_PROMOCION) + "% "}} descuento
								</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cancelar</button>
					<button type="button" @click="generar_pagos" class="btn btn-success">
						Continuar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>