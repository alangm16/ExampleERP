<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Title-->
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Duplicar Usuario
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<span v-if="datosUsuOrig" class="text-muted font-weight-bold mr-4">{{datosUsuOrig.nombre}}</span>
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="duplicarUsuario(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y duplicar de nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="duplicarUsuario(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Guardar y salir</span>
								</a>
							</li>
						</ul>
					</div>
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
								<a class="nav-link active" data-toggle="tab" href="#datos_del_usuario">
									<span class="nav-icon">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Clipboard-list.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24"/>
													<path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3"/>
													<path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000"/>
													<rect fill="#000000" opacity="0.3" x="10" y="9" width="7" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="7" y="9" width="2" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="7" y="13" width="2" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="10" y="13" width="7" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="7" y="17" width="2" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="10" y="17" width="7" height="2" rx="1"/>
												</g>
											</svg><!--end::Svg Icon-->
										</span>
									</span>
									<span class="nav-text font-size-lg">Duplicar Usuario</span>
								</a>
							</li>
							<!--end::Item-->							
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
							<div class="tab-pane show active px-7" id="datos_del_usuario" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7 my-2">
										<!--begin::Row-->
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Datos Generales:</h6>
											</div>
										</div>
										<!--end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Activo</label>
											<div class="col-3">
												<span class="switch switch-primary">
													<label>
														<input v-model="datosUsuNuevo.activo" type="checkbox" checked="checked" name="select" />
														<span></span>
													</label>
												</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
											<div class="col-9">
												<input v-model="datosUsuNuevo.nombre"class="form-control form-control-lg form-control-solid" type="text">
												<span v-if="datosUsuNuevo.nombre !== datosUsuOrig.nombre" class="form-text text-muted">Original: {{datosUsuOrig.nombre}}</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Permalink</label>
											<div class="col-9">
												<input v-model="datosUsuNuevo.permalink" class="form-control form-control-lg form-control-solid" type="text" autocomplete="off">
												<span v-if="datosUsuNuevo.permalink !== datosUsuOrig.permalink" class="form-text text-muted">Original: {{datosUsuOrig.permalink}}</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Permalink Público</label>
											<div class="col-9">
												<input v-model="datosUsuNuevo.permalinkPublic" class="form-control form-control-lg form-control-solid" type="text" autocomplete="off">
												<span v-if="datosUsuNuevo.permalinkPublic !== datosUsuOrig.permalinkPublic" class="form-text text-muted">Original: {{datosUsuOrig.permalinkPublic}}</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Correo electrónico</label>
											<div class="col-9">
												<input v-model="datosUsuNuevo.email" class="form-control form-control-lg form-control-solid" type="text" autocomplete="off">
												<span v-if="datosUsuNuevo.email !== datosUsuOrig.email" class="form-text text-muted">Original: {{datosUsuOrig.email}}</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Contraseña</label>
											<div class="col-9">
												<input v-model="datosUsuNuevo.pass" class="form-control form-control-lg form-control-solid" type="password" autocomplete="off">
												<span class="form-text text-muted">
													{{ 
														datosUsuNuevo.pass
														? 'Deja el espacio en blanco para asignar la contraseña por defecto.' 
														: 'Se usará la contraseña por defecto.' 
													}}
												</span>
											</div>
										</div>
										<!--end::Group-->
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

<?= $_REQUEST['permalink'] ? '<script>var permalink = "'.$_REQUEST['permalink'].'"</script>' : '<script>var permalink = null </script>'?>; 