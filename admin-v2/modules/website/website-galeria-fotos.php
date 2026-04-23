<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Galería de fotos</h5>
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
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--Begin::Header-->
				<div class="card-header card-header-tabs-line">
				</div>
				<!--end::Header-->
				<!--Begin::Body-->
				<div class="card-body">
					<div class="tab-content pt-5">
						<!--begin::Tab Content-->
						<div class="tab-pane active" id="kt_apps_contacts_view_tab_2" role="tabpanel">
							<div class="row">
<!--El problema empieza aquí-->
								<div class="col-md-4 col-xxl-4 col-lg-4 mb-4"  v-for="(foto, index) in ArraydataImage">
									<!--begin::Card-->
									<div class="card card-custom card-shadowless">
										<div class="card-body p-0">
											<!--begin::Image-->
											<div class="overlay">
												<div class="overlay-wrapper rounded bg-light text-center">
													<img :src="base + foto.IMAGEN" alt="" class="mw-100">
												</div>
												<div class="overlay-layer">
													<a v-if="index>0" v-on:click="MoveLeft(foto.ID)"class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-chevron-left"></i></a>
													<a v-on:click="listener_btn_remove(foto.ID)" href="#" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-trash"></i></a>
													<a v-if="(index+1)<ArraydataImage.length"  href="#" v-on:click="MoveRigth(foto.ID)" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-chevron-right"></i></a>
												</div>
											</div>
											<!--end::Image-->
											<!--begin::Details-->
											<!--div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">
												<div class="form-group mb-8">
													<label class="font-weight-bolder">Título</label>
													<input type="text" class="form-control form-control-solid form-control-lg" v-model="foto.TITULO" placeholder="" />
												</div>
												<div class="form-group mb-8">
													<label class="font-weight-bolder">Subtítulo</label>
													<input type="text" class="form-control form-control-solid form-control-lg" v-model="foto.SUBTITULO" placeholder=""/>
												</div>
												<div class="form-group mb-2">
												<button type="button" class="btn btn-primary"  v-on:click="editarFoto(foto.ID,foto.TITULO,foto.SUBTITULO)">
													Guardar
												</button>
												</div>
												<a href="#" class="font-size-h5 font-weight-bolder text-dark-75 text-hover-primary mb-1"></a>
												<span class="font-size-lg"></span>
											</div-->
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
						<!--span aria-hidden="true">x</span-->X
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12">
							<button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
							<div class="container">
								<div class="form-floating mb-3">
									<select v-model="categoriaSeleccionada" class="form-select w-100 mb-5" @change="imprimirSeleccion">>
										<option v-for="categoria in ArraydataCategorias" :key="categoria.ID" :value="categoria.ID">{{ categoria.CATEGORIA }}</option>
									</select>
									<label for="selectId">Categorias</label>
								</div>
							</div>
							<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
									<span class="dropzone-msg-desc">Sube hasta 10 archivos</span>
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