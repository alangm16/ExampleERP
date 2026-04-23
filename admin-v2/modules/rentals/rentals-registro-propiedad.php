<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevaPropiedad" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nueva Propiedad
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar Propiedad
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevaPropiedad" class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="vistaNuevaPropiedad" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_propiedad(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_propiedad(3)" class="navi-link">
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
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_propiedad(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_propiedad(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_propiedad(3)" class="navi-link">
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
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#propiedad_datos_generales">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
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
							<div class="tab-pane show active px-7" id="propiedad_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-1"></div>
									<div class="col-xl-8 my-2">
										<!--begin::Row-->
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Generales</h6>
											</div>
										</div>
										<!--end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
											<div class="col-9">
												<input v-model="propiedad.NOMBRE_INQUILINO" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Email</label>
											<div class="col-9">
												<input v-model="propiedad.EMAIL" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Teléfono</label>
											<div class="col-9">
												<input v-model="propiedad.TELEFONO" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre Propiedad</label>
											<div class="col-9">
												<input v-model="propiedad.NOMBRE_PROPIEDAD" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Calle</label>
											<div class="col-9">
												<input v-model="propiedad.CALLE" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Número exterior</label>
											<div class="col-9">
												<input v-model="propiedad.NUMERO" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
                                        <div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Colonia</label>
											<div class="col-9">
												<input v-model="propiedad.COLONIA" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Estado</label>
											<div class="col-9">
												<input v-model="propiedad.ESTADO" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Código Postal</label>
											<div class="col-9">
												<input v-model="propiedad.CODIGO_POSTAL" class="form-control form-control-lg form-control-solid" type="number">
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

<?= $_REQUEST['id_propiedad'] ? '<script>var id_propiedad = '.$_REQUEST['id_propiedad'].'</script>' : '<script>var id_propiedad = null </script>'?>; 