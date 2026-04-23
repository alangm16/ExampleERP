<style>
    .img-container {
      width: 375px;
      height: 300px;
      overflow: hidden; /* Para asegurar de que la imagen no se salga del contenedor */
	  justify-content: center; /* Centra la imagen horizontalmente */
	  align-items: center; /* Centra la imagen verticalmente */
    }

    .img-container img {
      width: 100%;
      height: 100%;
      object-fit: cover; /* Ajusta la imagen para que cubra todo el contenedor sin distorsión */
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Galería de fotos</h5>
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Palabras de búsqueda..." class="form-control">						
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"></rect>
											<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
											<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
										</g>
									</svg>
								</span>
							</span>
						</div>
					</div>					
				</div>
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3 mr-3" @click="init()">
					Limpiar Busqueda
				</a> 
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Button-->
				<a href="./" class="btn btn-secondary btn-sm btn-icon font-weight-bold" data-toggle="tooltip" title="Regresar"><i class="flaticon2-back icon-nm"></i></a>
				<!--end::Button-->
				<!--begin::Dropdown-->
				<a class="btn btn-primary btn-hover-primary btn-sm btn-icon ml-2" data-toggle="tooltip" title="Agregar fotos" @click="btn_agregar_fotos()">
					<i class="far fa-plus-square"></i>
				</a>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--end::Subheader-->
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--Begin::Header-->
				<!-- <div class="card-header card-header-tabs-line">
				</div> -->
				<!--end::Header-->
				<!--Begin::Body-->
				<div class="card-body">
					<div class="tab-content pt-5">
						<!--begin::Tab Content-->
						<div class="tab-pane active" id="kt_apps_contacts_view_tab_2" role="tabpanel">
							<div class="row">

								<div class="col-md-4 col-xxl-4 col-lg-4 mb-5"  v-for="(foto, index) in ArraydataImage">
									<!--begin::Card-->
									<div class="card card-custom card-shadowless">
										<div class="card-body p-0">
											<!--begin::Image-->
											<div class="overlay">
												<div class="overlay-wrapper rounded bg-light text-center">
													<img :src="base + foto.IMAGEN"  srcset="base + foto.IMAGEN 2x, base + foto.IMAGEN 4x"  alt="" class="mw-100 img-container">
												</div>
												<div class="overlay-layer">
													<a v-on:click="listener_btn_remove(foto.ID)" href="#" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-trash"></i></a>
												</div>
											</div>
											<!--end::Image-->
											<!--begin::Details-->
											<div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">
												<div class="form-group mb-8">
													<label class="font-weight-bolder">Título</label>
													<input type="text" class="form-control form-control-solid form-control-lg" v-model="foto.TITULO" placeholder="" />
												</div>
												<div class="form-group mb-2">
												<button type="button" class="btn btn-primary"  v-on:click="editarFoto(foto.ID,foto.TITULO,foto.SUBTITULO)">
													Guardar
												</button>
												</div>
												<a href="#" class="font-size-h5 font-weight-bolder text-dark-75 text-hover-primary mb-1"></a>
												<span class="font-size-lg"></span>
											</div>
											<!--end::Details-->
										</div>
									</div>
									<!--end::Card-->
								</div>

								
							</div>
						</div>
						<!--end::Tab Content-->
					</div>
				</div>
				<!--end::Body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->

	<div class="modal fade text-left" id="modal-subir-fotos" tabindex="-1" role="dialog"  aria-modal="false">
		<div class="modal-dialog " role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" >Agregar fotos</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12">
							<button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
							<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
									<span class="dropzone-msg-desc">Sube hasta 100 archivos</span>
								</div>
							</div>
						</div>
					</div>

				</div>
				<div class="modal-footer">
					<button type="button" id="refresh" class="btn grey btn-secondary" data-dismiss="modal">Aceptar</button>
				</div>
			</div>
		</div>
	</div>
</div>