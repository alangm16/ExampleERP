<div class="content d-flex flex-column flex-column-fluid" id="app">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2"> 
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Finanzas > Paquetes > Nuevo paquete
				</h6>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Crear un paquete de cobros futuros</span>
                </div>
                <!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i> Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="createPackage(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="createPackage(3)" class="navi-link">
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
        <div id="clevercloud-loading">
            <img src="assets/images/clevercloud-loader.gif" alt="Loading">
        </div>
        <!-- begin::Container -->
        <div class="container" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom">
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="finanzas_paquetes_crear" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-1"></div>
									<div class="col-xl-8 my-2">
										<div class="mb-3">
											<label class="form-label">Nombre del proyecto</label>
											<select class="form-control" v-model="project_id">
												<option v-for="project in projects" :value="project.ID">{{project.NOMBRE_PROYECTO}}</option>
											</select>
										</div>
										<div class="mb-3">
											<label class="form-label">Monto a cobrar (cada mes)</label>
											<input type="number" min="0" class="form-control" v-model="amount">
										</div>
										<div class="mb-3">
											<label class="form-label">Fecha de inicio (primer cobro programado)</label>
											<input type="date" class="form-control" v-model="start_date">
										</div>
										<div class="mb-3">
											<label class="form-label">Concepto</label>
											<input type="text" placeholder="Opcional" class="form-control" v-model="concept">
										</div>
                                        <div class="mb-3">
                                            <label class="form-label">El pago es indefinido (no tiene fecha de fin)</label>
                                            <span class="switch switch-primary">
												<label>
													<input v-model="is_undefined" type="checkbox" />
													<span></span>
												</label>
											</span>
                                        </div>
                                        <div class="mb-3" v-if="!is_undefined">
											<label class="form-label">Número de meses (cobros que se harán)</label>
											<input type="number" min="0" class="form-control" v-model="months">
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
        <!-- end::Container -->
    </div>
</div>