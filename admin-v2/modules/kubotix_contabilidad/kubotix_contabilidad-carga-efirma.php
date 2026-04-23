<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Carga de eFirma</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">
				Espacio para subir los archivos .cer y .key
			</span>
		</div>
		<div class="d-flex align-items-center"><a data-toggle="tooltip" data-placement="top" data-original-title="Guardar" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" @click="subir_archivos()"> Guardar</a></div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid pt-5" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="height: 100%;">
				<div class="card-header flex-wrap border-0 pt-1 pb-0 mt-20" style="padding: 0.5em;">
					<div class="container-fluid">
						<div class="row">
							<div class="form-group pb-0 col-6">
								<div class="row">
									<div class="col-8">
										<div class="alert alert-custom alert-white alert-shadow gutter-b" role="alert">
											<div class="alert-icon">
												<span class="svg-icon svg-icon-primary svg-icon-xl">
													<!--begin::Svg Icon | path:assets/media/svg/icons/Tools/Compass.svg-->
													<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
														<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
															<rect x="0" y="0" width="24" height="24"></rect>
															<path d="M7.07744993,12.3040451 C7.72444571,13.0716094 8.54044565,13.6920474 9.46808594,14.1079953 L5,23 L4.5,18 L7.07744993,12.3040451 Z M14.5865511,14.2597864 C15.5319561,13.9019016 16.375416,13.3366121 17.0614026,12.6194459 L19.5,18 L19,23 L14.5865511,14.2597864 Z M12,3.55271368e-14 C12.8284271,3.53749572e-14 13.5,0.671572875 13.5,1.5 L13.5,4 L10.5,4 L10.5,1.5 C10.5,0.671572875 11.1715729,3.56793164e-14 12,3.55271368e-14 Z" fill="#000000" opacity="0.3"></path>
															<path d="M12,10 C13.1045695,10 14,9.1045695 14,8 C14,6.8954305 13.1045695,6 12,6 C10.8954305,6 10,6.8954305 10,8 C10,9.1045695 10.8954305,10 12,10 Z M12,13 C9.23857625,13 7,10.7614237 7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 C17,10.7614237 14.7614237,13 12,13 Z" fill="#000000" fill-rule="nonzero"></path>
														</g>
													</svg>
													<!--end::Svg Icon-->
												</span>
											</div>
											<div class="alert-text">Espacio para subir tu certificado (.cer)
											</div>
										</div>
									</div>
									<div class="col-2 px-2"><a class="btn btn-primary ml-4" @click="limpiar_dropzone('cer')"><i class="fa fa-eraser icon-nm"></i></a></div>
								</div>
								<div id="dropzone-archivo-cer" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
									<div class="dropzone-msg dz-message needsclick">
										<h3 class="dropzone-msg-title">
											1 Solo archivo: .cer.
										</h3> <span class="dropzone-msg-desc">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
									</div>
								</div>
							</div>
							<div class="form-group pb-0 col-6">
								<div class="row">
									<div class="col-8">
										<div class="alert alert-custom alert-white alert-shadow gutter-b" role="alert">
											<div class="alert-icon">
												<span class="svg-icon svg-icon-primary svg-icon-xl">
													<!--begin::Svg Icon | path:assets/media/svg/icons/Tools/Compass.svg-->
													<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
														<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
															<rect x="0" y="0" width="24" height="24"></rect>
															<path d="M7.07744993,12.3040451 C7.72444571,13.0716094 8.54044565,13.6920474 9.46808594,14.1079953 L5,23 L4.5,18 L7.07744993,12.3040451 Z M14.5865511,14.2597864 C15.5319561,13.9019016 16.375416,13.3366121 17.0614026,12.6194459 L19.5,18 L19,23 L14.5865511,14.2597864 Z M12,3.55271368e-14 C12.8284271,3.53749572e-14 13.5,0.671572875 13.5,1.5 L13.5,4 L10.5,4 L10.5,1.5 C10.5,0.671572875 11.1715729,3.56793164e-14 12,3.55271368e-14 Z" fill="#000000" opacity="0.3"></path>
															<path d="M12,10 C13.1045695,10 14,9.1045695 14,8 C14,6.8954305 13.1045695,6 12,6 C10.8954305,6 10,6.8954305 10,8 C10,9.1045695 10.8954305,10 12,10 Z M12,13 C9.23857625,13 7,10.7614237 7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 C17,10.7614237 14.7614237,13 12,13 Z" fill="#000000" fill-rule="nonzero"></path>
														</g>
													</svg>
													<!--end::Svg Icon-->
												</span>
											</div>
											<div class="alert-text">Espacio para subir tu clave privada (.key)
											</div>
										</div>
									</div>
									<div class="col-2 px-2"><a class="btn btn-primary ml-4" @click="limpiar_dropzone('key')"><i class="fa fa-eraser icon-nm"></i></a></div>
								</div>
								<div id="dropzone-archivo-key" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
									<div class="dropzone-msg dz-message needsclick">
										<h3 class="dropzone-msg-title">
											1 Solo archivo: .key.
										</h3> <span class="dropzone-msg-desc">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
									</div>
								</div>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="pb-0 col-6">
								<div class="form-group mb-0">
									<label>Contraseña<span class="text-danger">*</span></label>
									<input v-model="password" type="password" maxlength="100" class="form-control">
									<small class="form-text text-muted">Contraseña de los archivos.</small>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>