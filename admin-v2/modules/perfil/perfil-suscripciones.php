<div class="d-flex flex-column-fluid" id="vue-content">
<div id="clevercloud-loading">
		<img src="assets/images/clevercloud-loader.gif">
	</div>
							<!--begin::Container-->
							<div class="container">
								<!--begin::Profile Change Password-->
								<div class="d-flex flex-row">
									<!--begin::Aside-->
									<div class="flex-row-auto offcanvas-mobile w-250px w-xxl-350px" id="kt_profile_aside">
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
														
						<span v-else class="symbol-label font-size-h1 font-weight-bold"><?php echo ucfirst($_SESSION["usuario"]->NOMBRE_USUARIO[0]);?></span>
														<i class="symbol-badge bg-success"></i>
													</div>
													<div style="margin-top: -30px;">
														<a href="#" class="font-weight-bolder font-size-h5 text-dark-75 text-hover-primary">{{usuario.NOMBRE}}</a>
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
														<a href="#" class="text-muted text-hover-primary">{{usuario.EMAIL}}</a>
													</div>
													<div class="d-flex align-items-center mb-2">
														<span class="font-weight-bold mr-2">Telefono:</span>
														<span class="text-muted">{{usuario.TELEFONO}}</span>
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
														<a href="?view=perfil-configuracion&menu=perfil-configuracion" class="navi-link py-4">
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
														<a href="#" class="navi-link py-4 active"  data-placement="right">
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
														<a href="#" class="navi-link py-4" data-toggle="tooltip" title="Próximamente" data-placement="right">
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
														<a href="?view=perfil-cambiar-password&menu=perfil-cambiar-password" class="navi-link py-4  ">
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
										<div class="card card-custom">
											
											<!--begin::Header-->
												<div class="card-header py-3">
													<div class="card-title align-items-start flex-column">
														<h3 class="card-label font-weight-bolder text-dark">Suscripciones</h3>
														<span class="text-muted font-weight-bold font-size-sm mt-1">Administra tus suscripciones</span>
													</div>
													<div class="card-toolbar">
														
													</div>
												</div>
											<!--end::Header-->
											<!--begin::Form-->
											
												<div class="card-body">
												<form class="form" id="kt_form">
											<div class="tab-content">
												<div class="tab-pane show active px-7" id="datos" role="tabpanel1">
									<!-- begin: Custom background-->
									<div v-show="alert_paymenth_method">
									<!-- <div class="d-block d-lg-none rounded-card-top bg-danger position-absolute w-100 h-25"></div> -->
									<!-- end: Custom background-->
									<!--begin::Card- body-->
									<div class="card-body position-relative p-0 rounded-card-top">
										<!--begin::Pricing title-->
										<h3 class="text-center pb-5">Suscripción mensual a Clever Cloud</h3>
										<div class="container pt-3 pb-2">
											<div class="row d-flex justify-content-center">
												<div class="col- text-right" v-html="vector">
											
												</div>
												<div class="col- pl-5">
													<h2 v-html="categoria"></h2>
													<div style="display:inline-block !important; ">
														<span style="font-size:25px; font-weight:600">$</span>
														<span style="font-size:35px; font-weight:600">
														{{precios.suma}}<small class="text-muted">/mes</small> </span>
													</div>
													
												</div>
											</div>
										</div>
										<p v-html="descripcion" class="pt-5 container"  style="width:95%; text-align: justify; text-justify: auto; font-size:17px; font-weight:400;"></p>

										<div class="d-flex justify-content-center pt-3 pb-3">
											<button type="button" class="btn btn-primary btn-sm" style="border-radius: 10px;" class="nav-link" data-toggle="tab" href="#suscripcion">
											<p class="" style=" margin: 0px 30px; font-size:18px; font-weight:600;">Subscribirse</p> 
											</button>
										</div>

										<p class="pt-5 container" style="width:95%; text-align: justify; text-justify: auto; font-size:17px; font-weight:400;">Al realizar tu pago garantizamos los siguientes servicios durante la vigencia de tu plan.</p>

										<div class="container pt-3" style="width: 55%; border: 2px solid; border-radius: 10px; border-color: #c2c2c2;">
											<!-- <div class="row d-flex justify-content-center pt-3">
												<div class="col- text-center pt-1">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
												<g id="Group_5" data-name="Group 5" transform="translate(-2851.5 -1116.5)">
													<circle id="Ellipse_1" data-name="Ellipse 1" cx="11.5" cy="11.5" r="11.5" transform="translate(2852 1117)" fill="#9dcdff"/>
													<g id="checkmark" transform="translate(2852 1117)">
													<g id="Group_4" data-name="Group 4">
														<rect id="Rectangle_5" data-name="Rectangle 5" width="23" height="23" fill="#0067d2" stroke="#0067d2" stroke-width="1" opacity="0"/>
													</g>
													<path id="Path_6" data-name="Path 6" d="M9.495,17a.948.948,0,0,1-.684-.293L4.253,11.966a.9.9,0,0,1,.042-1.3.954.954,0,0,1,1.327.041l3.863,4.026L17.371,6.3a.949.949,0,0,1,.91-.326A.93.93,0,0,1,19,6.609a.9.9,0,0,1-.241.918l-8.57,9.17A.947.947,0,0,1,9.5,17Z" fill="#0067d2" stroke="#0067d2" stroke-width="1"/>
													</g>
												</g>
												</svg>

												</div>	
												<div class="col-sm text-left">
													<p style="font-size:18px; font-weight:600;">Hosting Gratuito</p>
												</div>
												<div class="col- text-left" style="margin-right: 10px;">
													<p style="font-size:18px; font-weight:600;">Incluido</p>
												</div>
											</div> -->
											<div class="row d-flex justify-content-center">
												<div class="col- text-center pt-1">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
												<g id="Group_5" data-name="Group 5" transform="translate(-2851.5 -1116.5)">
													<circle id="Ellipse_1" data-name="Ellipse 1" cx="11.5" cy="11.5" r="11.5" transform="translate(2852 1117)" fill="#9dcdff"/>
													<g id="checkmark" transform="translate(2852 1117)">
													<g id="Group_4" data-name="Group 4">
														<rect id="Rectangle_5" data-name="Rectangle 5" width="23" height="23" fill="#0067d2" stroke="#0067d2" stroke-width="1" opacity="0"/>
													</g>
													<path id="Path_6" data-name="Path 6" d="M9.495,17a.948.948,0,0,1-.684-.293L4.253,11.966a.9.9,0,0,1,.042-1.3.954.954,0,0,1,1.327.041l3.863,4.026L17.371,6.3a.949.949,0,0,1,.91-.326A.93.93,0,0,1,19,6.609a.9.9,0,0,1-.241.918l-8.57,9.17A.947.947,0,0,1,9.5,17Z" fill="#0067d2" stroke="#0067d2" stroke-width="1"/>
													</g>
												</g>
												</svg>

												</div>	
												<div class="col-sm text-left">
													<p style="font-size:18px; font-weight:600;">Soporte Técnico</p>
												</div>
												<div class="col- text-left" style="margin-right: 10px;">
													<p style="font-size:18px; font-weight:600;">Incluido</p>
												</div>
											</div>
											<div class="row d-flex justify-content-center">
												<div class="col- text-center pt-1">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
												<g id="Group_5" data-name="Group 5" transform="translate(-2851.5 -1116.5)">
													<circle id="Ellipse_1" data-name="Ellipse 1" cx="11.5" cy="11.5" r="11.5" transform="translate(2852 1117)" fill="#9dcdff"/>
													<g id="checkmark" transform="translate(2852 1117)">
													<g id="Group_4" data-name="Group 4">
														<rect id="Rectangle_5" data-name="Rectangle 5" width="23" height="23" fill="#0067d2" stroke="#0067d2" stroke-width="1" opacity="0"/>
													</g>
													<path id="Path_6" data-name="Path 6" d="M9.495,17a.948.948,0,0,1-.684-.293L4.253,11.966a.9.9,0,0,1,.042-1.3.954.954,0,0,1,1.327.041l3.863,4.026L17.371,6.3a.949.949,0,0,1,.91-.326A.93.93,0,0,1,19,6.609a.9.9,0,0,1-.241.918l-8.57,9.17A.947.947,0,0,1,9.5,17Z" fill="#0067d2" stroke="#0067d2" stroke-width="1"/>
													</g>
												</g>
												</svg>

												</div>	
												<div class="col-sm text-left">
													<p style="font-size:18px; font-weight:600;">Almacenamiento</p>
												</div>
												<div class="col- text-left" style="margin-right: 10px;">
													<p style="font-size:18px; font-weight:600;">5 GB</p>
												</div>
											</div>
											<div class="row d-flex justify-content-center">
												<div class="col- text-center pt-4">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
												<g id="Group_5" data-name="Group 5" transform="translate(-2851.5 -1116.5)">
													<circle id="Ellipse_1" data-name="Ellipse 1" cx="11.5" cy="11.5" r="11.5" transform="translate(2852 1117)" fill="#9dcdff"/>
													<g id="checkmark" transform="translate(2852 1117)">
													<g id="Group_4" data-name="Group 4">
														<rect id="Rectangle_5" data-name="Rectangle 5" width="23" height="23" fill="#0067d2" stroke="#0067d2" stroke-width="1" opacity="0"/>
													</g>
													<path id="Path_6" data-name="Path 6" d="M9.495,17a.948.948,0,0,1-.684-.293L4.253,11.966a.9.9,0,0,1,.042-1.3.954.954,0,0,1,1.327.041l3.863,4.026L17.371,6.3a.949.949,0,0,1,.91-.326A.93.93,0,0,1,19,6.609a.9.9,0,0,1-.241.918l-8.57,9.17A.947.947,0,0,1,9.5,17Z" fill="#0067d2" stroke="#0067d2" stroke-width="1"/>
													</g>
												</g>
												</svg>

												</div>	
												<div class="col-sm text-left">
													<p style="font-size:18px; font-weight:600;">Actualizaciones <br> del Clever Panel</p>
												</div>
												<div class="col- text-left pt-4" style="margin-right: 10px;">
													<p style="font-size:18px; font-weight:600;">Incluido</p>
												</div>
											</div>
											<div class="row d-flex justify-content-center pb-3">
												<div class="col- text-center pt-4">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
													<g id="Group_5" data-name="Group 5" transform="translate(-2851.5 -1116.5)">
														<circle id="Ellipse_1" data-name="Ellipse 1" cx="11.5" cy="11.5" r="11.5" transform="translate(2852 1117)" fill="#9dcdff"/>
														<g id="checkmark" transform="translate(2852 1117)">
														<g id="Group_4" data-name="Group 4">
															<rect id="Rectangle_5" data-name="Rectangle 5" width="23" height="23" fill="#0067d2" stroke="#0067d2" stroke-width="1" opacity="0"/>
														</g>
														<path id="Path_6" data-name="Path 6" d="M9.495,17a.948.948,0,0,1-.684-.293L4.253,11.966a.9.9,0,0,1,.042-1.3.954.954,0,0,1,1.327.041l3.863,4.026L17.371,6.3a.949.949,0,0,1,.91-.326A.93.93,0,0,1,19,6.609a.9.9,0,0,1-.241.918l-8.57,9.17A.947.947,0,0,1,9.5,17Z" fill="#0067d2" stroke="#0067d2" stroke-width="1"/>
														</g>
													</g>
													</svg>

												</div>	
												<div class="col-sm text-left">
													<p style="font-size:18px; font-weight:600;">Certificado de <br> Seguridad SSL</p>
												</div>
												<div class="col- text-left pt-4" style="margin-right: 10px;">
													<p style="font-size:18px; font-weight:600;">Incluido</p>
												</div>
											</div>
										</div>

										<!--end::Pricings-->
									</div>
									<!--end::Card body-->
								
							</div>
							<div v-show="!alert_paymenth_method">
							<div v-for="c in control"><br>
															<div class="container" v-if="c.STATUS == 'pagado'">
																<div class="row">
																	<div class="col-2"></div>
																	<div class="col-2 text-left">
																		<i  v-if="tarjeta.payment_method_details.card.brand='visa'" class="fab fa-cc-visa text-success  icon-5x"></i>
																		</div>
																		
																		<div class="col-5">
																			Estado: {{c.STATUS}} <br>
																			{{tarjeta.payment_method_details.card.brand}} con terminación: {{tarjeta.payment_method_details.card.last4}} <br>
																			Costo: ${{tarjeta.amount}}
																			Fecha: {{c.FECHA}}
																		</div>
																</div>
															</div>
															<div class="container" v-if="c.STATUS == 'pendiente'">
																<div class="row">
																	<div class="col-2"></div>
																	<div class="col-2 text-left">
																		<i v-if="tarjeta.payment_method_details.card.brand='visa'" class="fab fa-cc-visa text-warning  icon-5x"></i>
																	</div>
																	
																	<div class="col-5">
																		Estado: {{c.STATUS}} <br>
																		{{tarjeta.payment_method_details.card.brand}} con terminación: {{tarjeta.payment_method_details.card.last4}} <br>
																		Costo: ${{tarjeta.amount}} Fecha: {{c.FECHA}}
																	</div>
																</div>
															</div>
														</div>
							</div>
												</div>
												<div class="tab-pane px-7" id="suscripcion" role="tabpanel">
													<div>
														<div class="dpf-title">
															Aceptamos
														</div>
														<div class="accepted-cards-logo"></div>
														<br>
														<div class="dpf-title">
															Información del pago
														</div>
														<br>
														<div  class="form-group row">
														<div class="col-2"></div>
														<div class="col-8">
																<label>Dirección:</label>
																<input class="form-control" type="text" placeholder="Calle y numero" placeholder="Calle y número" v-model="cliente.DIRECCION" />
															</div>
														</div>	
														<div class="form-group row">
															<div class="col-2"></div>
															<div class="col-4">
																<label>Ciudad:</label>
																<input type="text" class="form-control" v-model="cliente.CIUDAD"/>
															</div>
															<div class="col-4">
																<label>Estado:</label>
																<input type="text" class="form-control" v-model="cliente.ESTADO" />
															</div>
														</div>
														<div class="form-group row">
															<div class="col-2"></div>
															<div class="col-4">
																<label>Nombre:</label>
																<input type="text" class="form-control" v-model="cliente.NOMBRE"/>
															</div>
															<div class="col-4">
																<label>Apellidos:</label>
																<input type="text" class="form-control" v-model="cliente.APELLIDO" />
															</div>
														</div>
														<div>
															<br>
																<form id="payment-form">
																		<h5 style="text-align: center;">Datos de tarjeta</h5>
																		<br><br>
																		<div id="card-element"  style="margin-right:20%; text-align: center;margin-left: 17%;width: auto;"></div>
																	<!-- We'll put the error messages in this element -->
																	<div id="card-element-errors" role="alert" style="text-align: center;margin-left: 20%;"></div>
																	<br><br>
																	<button class="btn btn-success mt-6" type="submit" id="submit-payment-btn" style="margin-left: 70%;">Subscribirse</button>
																</form>
														</div>
													</div>
												</div>	
												
										</div>
											</form>	
												</div>
											
											
											<!--end::Form-->
					
										</div>
										
									</div>
									<!--end::Content-->
								</div>
								<!--end::Profile Change Password-->
							</div>
							<!--end::Container-->
						</div>