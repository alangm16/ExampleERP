
<div class="d-flex flex-column-fluid" id="vue-content" v-cloak>
	<!--begin::Container-->
	<div id="clevercloud-loading">
		<img src="assets/images/clevercloud-loader.gif">
	</div>
	<div class="container" v-cloak>
		<!--begin::Profile Personal Information-->
		<div class="d-flex flex-row">
			<!--begin::Aside-->
			<div class="flex-row-auto offcanvas-mobile w-300px w-xxl-350px" id="kt_profile_aside">
				<!--begin::Profile Card-->
				<div class="card card-custom card-stretch">
					<!--begin::Body-->
					<div class="card-body pt-4">
						<!--begin::Toolbar-->
						<div class="d-flex justify-content-end">
							<div class="dropdown dropdown-inline">
								<div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
									<!--begin::Navigation-->
									<!-- <ul class="navi navi-hover py-5">
										<li class="navi-item">
											<a href="#" class="navi-link">
												<span class="navi-icon">
													<i class="flaticon2-drop"></i>
												</span>
												<span class="navi-text">New Group</span>
											</a>
										</li>
										<li class="navi-item">
											<a href="#" class="navi-link">
												<span class="navi-icon">
													<i class="flaticon2-list-3"></i>
												</span>
												<span class="navi-text">Contacts</span>
											</a>
										</li>
										<li class="navi-item">
											<a href="#" class="navi-link">
												<span class="navi-icon">
													<i class="flaticon2-rocket-1"></i>
												</span>
												<span class="navi-text">Groups</span>
												<span class="navi-link-badge">
													<span class="label label-light-primary label-inline font-weight-bold">new</span>
												</span>
											</a>
										</li>
										<li class="navi-item">
											<a href="#" class="navi-link">
												<span class="navi-icon">
													<i class="flaticon2-bell-2"></i>
												</span>
												<span class="navi-text">Calls</span>
											</a>
										</li>
										<li class="navi-item">
											<a href="#" class="navi-link">
												<span class="navi-icon">
													<i class="flaticon2-gear"></i>
												</span>
												<span class="navi-text">Settings</span>
											</a>
										</li>
										<li class="navi-separator my-3"></li>
										<li class="navi-item">
											<a href="#" class="navi-link">
												<span class="navi-icon">
													<i class="flaticon2-magnifier-tool"></i>
												</span>
												<span class="navi-text">Help</span>
											</a>
										</li>
										<li class="navi-item">
											<a href="#" class="navi-link">
												<span class="navi-icon">
													<i class="flaticon2-bell-2"></i>
												</span>
												<span class="navi-text">Privacy</span>
												<span class="navi-link-badge">
													<span class="label label-light-danger label-rounded font-weight-bold">5</span>
												</span>
											</a>
										</li>
									</ul> -->
									<!--end::Navigation-->
								</div>
							</div>
						</div>
						<!--end::Toolbar-->
						<!--begin::User-->
						<div class="d-flex align-items-center">
							<div class="symbol symbol-60 symbol-xxl-100 mr-5 align-self-start align-self-xxl-center symbol-light-primary">
								<div v-if="usuario.IMAGEN != null" class="symbol-label" :style="'background-image:url('+usuario.IMAGEN_M+')'"></div>
								
								<span  v-else class="symbol-label font-size-h1 font-weight-bold">
									<?php echo ucfirst($_SESSION["usuario"]->NOMBRE_USUARIO[0]);?>
								</span>

								<i class="symbol-badge bg-success"></i>
							</div>
							<div>
								<a href="#" class="font-weight-bolder font-size-h5 text-dark-75 text-hover-primary">{{estatico.NOMBRE}}</a>
								<div class="text-muted"><?php echo strtoupper($_SESSION["usuario"]->TITULO_INSTANCIA);?></div>
								<div class="mt-2">
									
								</div>
							</div>
						</div>
						<!--end::User-->
						<!--begin::Contact-->
						<div class="py-9">
							<div class="d-flex align-items-center mb-2">
								<span class="font-weight-bold mr-2">Email:</span>
								<a href="#" class="text-muted text-hover-primary">{{estatico.EMAIL}}</a>
							</div>
							<div class="d-flex align-items-center mb-2">
								<span class="font-weight-bold mr-2">Teléfono:</span>
								<span class="text-muted">{{estatico.TELEFONO}}</span>
							</div>
							<div class="d-flex align-items-center">
								<span class="font-weight-bold mr-2">Empresa:</span>
								<span class="text-muted"><?php echo strtoupper($_SESSION["usuario"]->TITULO_INSTANCIA) ?></span>
							</div>
						</div>
						<!--end::Contact-->
						<!--begin::Nav-->
						<div class="navi navi-bold navi-hover navi-active navi-link-rounded">
							
							<div class="navi-item mb-2">
								<a href="#" class="navi-link py-4 active">
									<span class="navi-icon mr-2">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<polygon points="0 0 24 0 24 24 0 24" />
													<path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
													<path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero" />
												</g>
											</svg>
											<!--end::Svg Icon-->
										</span>
									</span>
									<span class="navi-text font-size-lg">Mi perfil</span>
								</a>
							</div>
							<div class="navi-item mb-2">
								<a href="?view=perfil-suscripciones&menu=perfil-suscripciones" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
									<span class="navi-icon mr-2">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:assets/media/svg/icons/Code/Compiling.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24" />
													<path d="M2.56066017,10.6819805 L4.68198052,8.56066017 C5.26776695,7.97487373 6.21751442,7.97487373 6.80330086,8.56066017 L8.9246212,10.6819805 C9.51040764,11.267767 9.51040764,12.2175144 8.9246212,12.8033009 L6.80330086,14.9246212 C6.21751442,15.5104076 5.26776695,15.5104076 4.68198052,14.9246212 L2.56066017,12.8033009 C1.97487373,12.2175144 1.97487373,11.267767 2.56066017,10.6819805 Z M14.5606602,10.6819805 L16.6819805,8.56066017 C17.267767,7.97487373 18.2175144,7.97487373 18.8033009,8.56066017 L20.9246212,10.6819805 C21.5104076,11.267767 21.5104076,12.2175144 20.9246212,12.8033009 L18.8033009,14.9246212 C18.2175144,15.5104076 17.267767,15.5104076 16.6819805,14.9246212 L14.5606602,12.8033009 C13.9748737,12.2175144 13.9748737,11.267767 14.5606602,10.6819805 Z" fill="#000000" opacity="0.3" />
													<path d="M8.56066017,16.6819805 L10.6819805,14.5606602 C11.267767,13.9748737 12.2175144,13.9748737 12.8033009,14.5606602 L14.9246212,16.6819805 C15.5104076,17.267767 15.5104076,18.2175144 14.9246212,18.8033009 L12.8033009,20.9246212 C12.2175144,21.5104076 11.267767,21.5104076 10.6819805,20.9246212 L8.56066017,18.8033009 C7.97487373,18.2175144 7.97487373,17.267767 8.56066017,16.6819805 Z M8.56066017,4.68198052 L10.6819805,2.56066017 C11.267767,1.97487373 12.2175144,1.97487373 12.8033009,2.56066017 L14.9246212,4.68198052 C15.5104076,5.26776695 15.5104076,6.21751442 14.9246212,6.80330086 L12.8033009,8.9246212 C12.2175144,9.51040764 11.267767,9.51040764 10.6819805,8.9246212 L8.56066017,6.80330086 C7.97487373,6.21751442 7.97487373,5.26776695 8.56066017,4.68198052 Z" fill="#000000" />
												</g>
											</svg>
											<!--end::Svg Icon-->
										</span>
									</span>
									<span class="navi-text font-size-lg">Suscripciones</span>
								</a>
							</div>
                            <div class="navi-item mb-2">
							<a href="#" class="navi-link py-4" title="Próximamente" data-toggle="tooltip" data-placement="right">
									<span class="navi-icon mr-2">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:assets/media/svg/icons/Layout/Layout-top-panel-6.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24" />
													<rect fill="#000000" x="2" y="5" width="19" height="4" rx="1" />
													<rect fill="#000000" opacity="0.3" x="2" y="11" width="19" height="10" rx="1" />
												</g>
											</svg>
											<!--end::Svg Icon-->
										</span>
									</span>
									<span class="navi-text font-size-lg">Métodos de pago</span>
								</a>
							</div>
							<div class="navi-item mb-2">
								<a href="?view=perfil-cambiar-password&menu=perfil-cambiar-password" class="navi-link py-4">
									<span class="navi-icon mr-2">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Shield-user.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24" />
													<path d="M4,4 L11.6314229,2.5691082 C11.8750185,2.52343403 12.1249815,2.52343403 12.3685771,2.5691082 L20,4 L20,13.2830094 C20,16.2173861 18.4883464,18.9447835 16,20.5 L12.5299989,22.6687507 C12.2057287,22.8714196 11.7942713,22.8714196 11.4700011,22.6687507 L8,20.5 C5.51165358,18.9447835 4,16.2173861 4,13.2830094 L4,4 Z" fill="#000000" opacity="0.3" />
													<path d="M12,11 C10.8954305,11 10,10.1045695 10,9 C10,7.8954305 10.8954305,7 12,7 C13.1045695,7 14,7.8954305 14,9 C14,10.1045695 13.1045695,11 12,11 Z" fill="#000000" opacity="0.3" />
													<path d="M7.00036205,16.4995035 C7.21569918,13.5165724 9.36772908,12 11.9907452,12 C14.6506758,12 16.8360465,13.4332455 16.9988413,16.5 C17.0053266,16.6221713 16.9988413,17 16.5815,17 C14.5228466,17 11.463736,17 7.4041679,17 C7.26484009,17 6.98863236,16.6619875 7.00036205,16.4995035 Z" fill="#000000" opacity="0.3" />
												</g>
											</svg>
											<!--end::Svg Icon-->
										</span>
									</span>
									<span class="navi-text font-size-lg">Cambiar contraseña</span>
									
								</a>
							</div>
							
							
							
							
						</div>
						<!--end::Nav-->
					</div>
					<!--end::Body-->
				</div>
				<!--end::Profile Card-->
			</div>
			<!--end::Aside-->
			<!--begin::Content-->
			<div class="flex-row-fluid ml-lg-8">
				<!--begin::Card-->
				<div class="card card-custom card-stretch">
					<!--begin::Header-->
					<div class="card-header py-3">
						<div class="card-title align-items-start flex-column">
							<h3 class="card-label font-weight-bolder text-dark">Mi perfil</h3>
							<span class="text-muted font-weight-bold font-size-sm mt-1">Agrega tu informacón personal y la de tu negocios</span>
						</div>
						<div class="card-toolbar">
							<button @click="editar_usuario()" class="btn btn-primary mr-2">Guardar</button>
							<button onclick="window.history.back();" class="btn btn-secondary">Cancelar</button>
						</div>
					</div>
					<!--end::Header-->
					<!--begin::Form-->
					<form class="form">
						<!--begin::Body-->
						<div class="card-body">
							<div class="row">
								<label class="col-xl-3"></label>
								<div class="col-lg-9 col-xl-6">
									<h5 class="font-weight-bold mb-6">Mi información</h5>
								</div>
							</div>
							<div class="form-group row">
					<label class="col-form-label col-3 text-lg-right text-left">Imagen</label>
					<div class="col-9">
						<div class="image-input image-input-outline" v-bind:class="[ !usuario.IMAGEN ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
							<div class="image-input-wrapper" id="image-wrapper"></div>
							<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
								<i class="fa fa-pen icon-sm text-muted"></i>
								<input type="file" name="imagen" accept=".png, .jpg, .jpeg">
								<input type="hidden" name="imagen_remove">
							</label>
							<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
								<i class="ki ki-bold-close icon-xs text-muted"></i>
							</span>
							<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
								<i class="ki ki-bold-close icon-xs text-muted"></i>
							</span>
						</div>
						<span class="form-text text-muted">Tipos de archivo permitidos: png, jpg, jpeg.</span>
					</div>
				</div>
							<div class="form-group row">
								<label class="col-xl-3 col-lg-3 col-form-label">Nombre</label>
								<div class="col-lg-9 col-xl-6">
									<input class="form-control form-control-lg form-control-solid" type="text" v-model="usuario.NOMBRE" />
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-xl-3 col-lg-3 col-form-label">Télefono</label>
								<div class="col-lg-9 col-xl-6">
									<div class="input-group input-group-lg input-group-solid">
										<div class="input-group-prepend">
											<span class="input-group-text">
												<i class="la la-phone text-dark"></i>
											</span>
										</div>
										<input type="text" class="form-control form-control-lg form-control-solid" v-model="usuario.TELEFONO" />
									</div>
								</div>
							</div>
							<div class="form-group row">
								<label class="col-xl-3 col-lg-3 col-form-label">Email</label>
								<div class="col-lg-9 col-xl-6">
									<div class="input-group input-group-lg input-group-solid">
										<div class="input-group-prepend">
											<span class="input-group-text">
												<i class="la la-at text-dark"></i>
											</span>
										</div>
										<input type="text" class="form-control form-control-lg form-control-solid" v-model="usuario.EMAIL" placeholder="Email" />
									</div>
								</div>
							</div>
							<div class="form-group row">
								<label class="col-xl-3 col-lg-3 col-form-label">Vista de inicio</label>
								<div class="col-lg-9 col-xl-6">
									<select class="form-control form-control-lg form-control-solid" v-model.number="usuario.ID_VISTA_INICIO" @change="verVistaSeleccionada">
										<option :value="null">Sin vista personalizada</option>
										<option v-for="vista in vistas" :key="vista.ID" :value="vista.ID">{{vista.MODULO}} — {{vista.NOMBRE}}</option>
									</select>
									<span class="form-text text-muted">Esta será la primera vista que verás al iniciar sesión</span>
								</div>
							</div>
							<div class="row">
								<label class="col-xl-3"></label>
								<div class="col-lg-9 col-xl-6">
									<h5 class="font-weight-bold mb-6 mt-10">Mis negocios</h5>
								</div>
							</div>
							<div class="form-group row">
								<label class="col-xl-3 col-lg-3 col-form-label">Empresas asociadas</label>
								<div class="col-lg-9 col-xl-6">
									<div v-if="instancias && instancias.length > 0">
										<div v-for="(instancia, index) in instancias" :key="index" class="d-flex align-items-center mb-3 p-4 bg-light-primary rounded">
											<i class="la la-building text-primary font-size-h2 mr-4"></i>
											<span class="text-dark font-weight-bold font-size-lg">{{instancia.TITULO}}</span>
										</div>
									</div>
									<div v-else class="alert alert-custom alert-light-warning">
										<div class="alert-text">No tienes empresas asociadas</div>
									</div>
								</div>
							</div>
						</div>
						<!--end::Body-->
					</form>
					<!--end::Form-->
				</div>
			</div>
			<!--end::Content-->
		</div>
		<!--end::Profile Personal Information-->
	</div>
	<!--end::Container-->
</div>