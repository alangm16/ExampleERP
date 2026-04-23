<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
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
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="icon text-dark-50 fas fa-save"></i> Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" v-on:click="subir_archivo_excel(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" v-on:click="subir_archivo_excel(2)" class="navi-link">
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
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="empleado_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7 my-2">
										<!--begin::Row
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Customer Info:</h6>
											</div>
										</div>
										end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<div id="dropzone_empleados_excel" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
													<div class="dropzone-msg dz-message needsclick">
														<h3 class="dropzone-msg-title">
															Tu Archivo Excel
														</h3> 
														<span class="dropzone-msg-desc">Arrástralo o da click aquí</span>
													</div>
												</div>
											</div>
											<div class="col-12 text-center py-5">
												<a @click="elimiar_archivo" id="remove_file_dropzone" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
											</div>
										</div>
										<!--end::Group-->
                                        <div class="form-group row">
											<label class="col-form-label col-12 text-lg-center text-center">Empresa a la que se asignarán los empleados</label>
                                            <div class="col-2"></div>
											<div class="col-8">
												<select class="form-control custom-select" id="select_empresa" v-model="empresa">
													<option v-for="empresa in empresas" :value="empresa.ID">{{ empresa.ID + ". " + empresa.NOMBRE_EMPRESA}}</option>
												</select>
											</div>
										</div>
										<div class="form-group">
											<textarea disabled="disabled" id="textarea_errores_carga_empleados" class="form-control" rows="5" style="overflow-y: scroll; overflow-x: hidden; overflow-wrap: break-word; resize: none;">
											</textarea>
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