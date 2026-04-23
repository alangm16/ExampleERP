<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?> 
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar proyecto
				</h5>
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{proyecto.NOMBRE_PROYECTO}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<a class="btn btn-primary btn-sm ml-2" v-bind:href="website_link_proyecto" target="_blank">
					<i class="flaticon2-website"></i>
					Ver en sitio
				</a>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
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
								<a class="nav-link" href="./?view=directorio-maiz-editar-proyecto&menu=directorio-maiz-editar-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="flaticon-edit-1"></i>
									</span>
									<span class="nav-text font-size-lg">Datos generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=directorio-maiz-fotos-proyecto&menu=directorio-maiz-fotos-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de Fotos</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=directorio-maiz-categorias-proyecto&menu=directorio-maiz-categorias-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-tags"></i>
									</span>
									<span class="nav-text font-size-lg">Categorias</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#ubicaciones-proyecto">
									<span class="nav-icon">
										<i class="fas fa-map-marked"></i>
									</span>
									<span class="nav-text font-size-lg">Ubicaciones</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<div class="tab-content">
					<!--begin::Tab-->
					<div class="tab-pane show active px-7" id="ubicaciones-proyecto" role="tabpanel">
						<div class="card-body">
							<!--begin::Row-->
							<div class="row">
								<div class="col-xl-1"></div>
								<div class="col-xl-10 my-2">
									<!--begin::Row-->
									<div class="row">
										<div class="col-12 mb-8">
											<h5 class="text-dark font-weight-bold">Ubicaciones del proyecto</h5>
										</div>
									</div>
									<!--end::Row-->
									<!--begin::Row-->
									<div class="form-group row" v-for="ubicacion_n1 in ubicaciones">
										<div class="col-auto">		
											<span class="switch switch-outline switch-icon switch-primary switch-sm">
												<label>
													<input type="checkbox" v-bind:checked="ubicacion_n1.CHECKED" v-on:click="switch_ubicacion_n1(ubicacion_n1.CHECKED, ubicacion_n1.ID_UBICACION_N1)"/>
													<span></span>
												</label>
											</span>
										</div>
										<div class="col row">
											<label class="col-12 form-group font-weight-bold font-size-h5 pt-1">
												{{ubicacion_n1.NOMBRE_UBICACION_N1}}
											</label>
											<div class="col-12 col-sm-6 col-md-4 form-group row" v-if="ubicacion_n1.CHECKED" v-for="ubicacion_n2 in ubicacion_n1.UBICACIONES_N2">
												<div class="col-auto">
													<span class="switch switch-outline switch-icon switch-primary switch-sm">
														<label>
															<input type="checkbox" v-bind:checked="ubicacion_n2.CHECKED"  v-on:click="switch_ubicacion_n2(ubicacion_n2.CHECKED, ubicacion_n1.ID_UBICACION_N1, ubicacion_n2.ID_UBICACION_N2)"/>
															<span></span>
														</label>
													</span>
												</div>
												<div class="col">
													<label class="col-form-label font-size-h6 pt-1">
														{{ubicacion_n2.NOMBRE_UBICACION_N2}}
													</label>
												</div>
											</div>
										</div>
									</div>
									<!--end::Row-->
								</div>
							</div>
							<!--end::Row-->
						</div>
					</div>
					<!--end::Tab-->			
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!--end::Entry-->
</div>