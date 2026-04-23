<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Title-->
				<h5 v-if="vista_nueva_configuracion" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nueva configuracion
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar configuración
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
				<!--begin::Button-->
				<!-- <a href="./?view=ubari-lotes&menu=ubari-lotes" class="btn btn-default font-weight-bold btn-sm px-3 font-size-base">Regresar</a> -->
				<!--end::Button-->
				<!--begin::Dropdown-->
				<div v-if="vista_nueva_configuracion" class="dropdown dropdown-inline ml-2">
					<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-success btn-hover-primary btn-sm btn-icon mr-2"><i class="fas fa-save"></i></button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_configuracion(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_configuracion(3)" class="navi-link">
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
					<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-success btn-hover-primary btn-sm btn-icon mr-2"><i class="fas fa-save"></i></button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_configuracion(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_configuracion(3)" class="navi-link">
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
								<a class="nav-link active" data-toggle="tab" href="#lote_datos">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=ubari-promociones-activas&menu=ubari-configuracion-variables">
									<span class="nav-icon">
										<i class="fas fa-tag"></i>
									</span>
									<span class="nav-text font-size-lg">Promociones activas</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=ubari-promociones-inactivas&menu=ubari-configuracion-variables">
									<span class="nav-icon">
										<i class="fas fa-tag"></i>
									</span>
									<span class="nav-text font-size-lg">Promociones inactivas</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=ubari-planos&menu=ubari-configuracion-variables">
									<span class="nav-icon">
										<i class="far fa-map"></i>
									</span>
									<span class="nav-text font-size-lg">Planos</span>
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
							<div class="tab-pane show active px-7" id="lote_datos" role="tabpanel">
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
											<div class="col-lg-6">
												<label>Precio por m<sup>2</sup></label>
												<div class="input-group input-group-lg">
													<div class="input-group-prepend">
														<span class="input-group-text">$</span>
													</div>
													<input v-model="precio_m2" @keyup="precio_m2 = this.event.target.value;" type="text" class="form-control form-control-lg form-control-solid txt-moneda" placeholder="Escribe el precio">
												</div>
												<span class="form-text text-muted">Porfavor escribe el precio por m<sup>2</sup></span>
											</div>
											<div class="col-lg-6">
												<label>Apartado</label>
												<div class="input-group input-group-lg">
													<div class="input-group-prepend">
														<span class="input-group-text">$</span>
													</div>
													<input v-model="apartado" @keyup="apartado = this.event.target.value;" type="text" class="form-control form-control-lg form-control-solid txt-moneda" placeholder="Escribe el apartado">
												</div>
												<span class="form-text text-muted">Porfavor escribe el apartado</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-6">
												<label>Enganche</label>
												<div class="input-group input-group-lg">
													<div class="input-group-prepend">
														<span class="input-group-text">%</span>
													</div>
													<input v-model="enganche" @keyup="enganche = this.event.target.value;" type="text" class="form-control form-control-lg form-control-solid txt-porcentaje" placeholder="Escribe el enganche">
												</div>
												<span class="form-text text-muted">Porfavor escribe el enganche (0% a 100%)</span>
											</div>
											<div class="col-lg-6">
												<label>Anualidad 1</label>
												<div class="input-group input-group-lg">
													<div class="input-group-prepend">
														<span class="input-group-text">%</span>
													</div>
													<input v-model="anualidad1" @keyup="anualidad1 = this.event.target.value;" type="text" class="form-control form-control-lg form-control-solid txt-porcentaje" placeholder="Escribe la anualidad 1">
												</div>
												<span class="form-text text-muted">Porfavor escribe la anualidad 1 (0% a 100%)</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-6">
												<label>Anualidad 2</label>
												<div class="input-group input-group-lg">
													<div class="input-group-prepend">
														<span class="input-group-text">%</span>
													</div>
													<input v-model="anualidad2"  @keyup="anualidad2 = this.event.target.value;" type="text" class="form-control form-control-lg form-control-solid txt-porcentaje" placeholder="Escribe la anualidad 2">
												</div>
												<span class="form-text text-muted">Porfavor escribe la anualidad 2 (0% a 100%)</span>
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