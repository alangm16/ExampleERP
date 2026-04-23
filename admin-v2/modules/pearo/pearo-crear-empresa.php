<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 id="vistaNombre" v-if="vistaNuevaEmpresa" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
				</h5>
				<h5 id="vistaNombre" v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar Empresa
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
                <!-- <span class="switch switch-primary switch-sm ml-5"><label><input @change="empresa_activa()" v-model="activo" type="checkbox" dname="select"> <span></span></label></span> -->
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="vistaNuevaEmpresa" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save text-dark-50"></i> Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_empresa(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar </span>
								</a>
							</li>
							<!-- <li class="navi-item">
								<a href="#" @click="guardar_empresa(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Guardar y salir</span>
								</a>
							</li> -->
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save text-dark-50"></i> Actualizar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_empresa(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_empresa(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_empresa(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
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
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="empresa_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7 my-2">
										<!--begin::Row-->
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Generales:</h6>
											</div>
										</div>
										<!--end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
											<div class="col-9">
												<input v-model="empresa.NOMBRE" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
                                        <!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Razón Social</label>
											<div class="col-9">
												<input v-model="empresa.RAZON_SOCIAL" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
                                        <!--end::Group-->
                                        <!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre Comercial</label>
											<div class="col-9">
												<input v-model="empresa.NOMBRE_EMPRESA" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
                                        <!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Giro</label>
											<div class="col-9">
												<input v-model="empresa.GIRO_EMPRESA" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
                                         <!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Tamaño</label>
											<div class="col-9">
												<input v-model="empresa.TAMANO_EMPRESA" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
                                         <!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Dirección</label>
											<div class="col-9">
												<input v-model="empresa.DIRECCION_EMPRESA" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
                                         <!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Contacto</label>
											<div class="col-9">
												<input v-model="empresa.NOMBRE_CONTACTO" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
                                        <!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Puesto</label>
											<div class="col-9">
												<input v-model="empresa.PUESTO_CONTACTO" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
                                         <!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Email</label>
											<div class="col-9">
												<input v-model="empresa.EMAIL_CONTACTO" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
                                          <!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Telefono</label>
											<div class="col-9">
												<input v-model="empresa.TELEFONO_CONTACTO" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row" v-if="!vistaNuevaEmpresa">
										<label class="col-form-label col-3 text-lg-right text-left">Servicios</label>
											<div class="col-9 col-form-label" >
												<div  class="checkbox-list" v-for="servicio in servicios">
													<label class="checkbox">
														<input type="checkbox"  name="Checkboxes4" v-model="servicio.ACTIVO"/>
														<span></span>
														{{servicio.NOMBRE}}
													</label>
												</div>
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

<?= $_REQUEST['id_empresa'] ? '<script>var id_empresa = '.$_REQUEST['id_empresa'].'</script>' : '<script>var id_empresa = null </script>'?>; 