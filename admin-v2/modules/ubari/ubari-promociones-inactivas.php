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
					Promociones inactivas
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
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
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
								<a class="nav-link" href="./?view=ubari-configuracion-variables&menu=ubari-configuracion-variables">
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
								<a class="nav-link active">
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
							<div class="tab-pane show active px-7" role="tabpanel">
								<!--begin::Row-->
								<div class="container">
									<!--begin::Timeline-->
									<div class="timeline timeline-1">
										<div class="timeline-items">
											<div class="timeline-item" v-for="(promocion, index) in promociones" style="border-bottom: 1px dashed #e2e2e2;">
												<div class="timeline-content">
													<div class="d-flex align-items-center justify-content-between mb-3">
														<div class="mr-2">
															<a href="#" class="text-dark-75 text-hover-primary font-weight-bold">{{promocion.TIPO_PROMOCION.replace(/\b\w/g, l => l.toUpperCase())}}</a>
															<!-- <span class="text-muted ml-2">{{promocion}}</span> -->
															<!-- <span class="label label-light-success font-weight-bolder label-inline ml-2">new</span> -->
														</div>
														<div class="dropdown ml-2" data-toggle="tooltip" title="" data-placement="left" data-original-title="Editar promocion">
															<button v-on:click="activar_promocion(promocion.ID);" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
																<i class="fas fa-plus-square"></i>
															</button>
														</div>
													</div>
													<p class="p-0">
														{{promocion.TIPO_PROMOCION === "valor" ? "$" : "%"}}
														{{formatear_numero(promocion.VALOR_PROMOCION)}}
													</p>
												</div>
												<div class="separator separator-dashed my-20"></div>
											</div>
										</div>
									</div>
									<div v-if="promociones.length === 0" class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
										<div class="alert-icon"><i class="flaticon-warning"></i></div>
										<div class="alert-text">No hay promociones inactivas</div>
										<div class="alert-close">
											<button type="button" class="close" data-dismiss="alert" aria-label="Close">
												<span aria-hidden="true"><i class="ki ki-close"></i></span>
											</button>
										</div>
									</div>
									<!--end::Timeline-->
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
