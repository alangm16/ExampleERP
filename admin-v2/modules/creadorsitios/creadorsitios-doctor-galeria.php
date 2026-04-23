<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Creador de sitios web > Doctor > Galería
                </h5>
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{doctor.NOMBRE}}</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <a v-if="!vistaNuevoDoctor" class="btn btn-primary btn-sm ml-2" v-bind:href="url" target="_blank">
					<i class="flaticon2-website"></i>
					Ver en sitio
				</a>
                <button type="button" class="btn btn-primary font-weight-bold btn-sm ml-2" v-on:click="agregar_fotos();">
                    <i class="fas fa-plus"></i>
                    Agregar imágenes
                </button>
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid flex-column">
        <div id="clevercloud-loanding">
            <img src="assets/images/clevercloud-loader.gif" alt="">
        </div>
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
                                <a class="nav-link" href="./?view=creadorsitios-doctor&creadorsitios-doctor&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="flaticon-edit-1"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Datos generales</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=creadorsitios-doctor-certificados&creadorsitios-doctor&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fas fa-medal"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Certificados</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=creadorsitios-doctor-horario-consultas&creadorsitios-doctor&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="flaticon2-calendar-2"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Horario de Consultas</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=creadorsitios-doctor-banner&creadorsitios-doctor&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="flaticon2-browser"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Banner</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link active" href="#galeria">
                                    <span class="nav-icon">
                                        <i class="far fa-images"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Galería de Imagenes</span>
                                </a>
                            </li>
                            <!--end::Item-->
                        </ul>
                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Card header-->
                <div class="tab-content">
                    <!--begin::Tab-->
                    <div class="tab-pane show active px-7" id="galeria" role="tabpanel">
                        <div class="card-body">
                            <!--begin::Container-->
                            <div class="container">
                                <div class="alert alert-primary" role="alert">
                                    Te recomendamos usar imágenes con el mismo tamaño para una mejor visualización de todos los imagenes en la galería
                                </div> 
                            </div>
                            <!--end::Container-->
                            <!--begin::Row-->
							<div class="row">
								<div class="col-xl-1"></div>
								<div class="col-xl-10 my-2">
									<!--begin::Row-->
									<div class="row">
										<div class="col-sm-6 col-md-4 d-flex flex-column form-group" v-for="(foto, key) in fotos_galeria">
											<div class="">
												<img alt="Foto proyecto" v-bind:src="repo + '/' + foto.IMAGEN" class="img-thumbnail img-fluid">
											</div>
											<div class="btn-group align-self-center" role="group" aria-label="Basic example">
												<a class="btn btn-outline-danger btn-icon" data-toggle="tooltip" title="Eliminar foto" v-on:click="eliminar_foto(foto.ID)">
													<i class="fas fa-trash"></i>
												</a>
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
    <!-- Modal-->
	<div class="modal fade" id="modal-galeria" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-galeria-label">Subir foto(s)</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<!--begin::Group-->
					<div class="form-group row">
						<div class="col-12">
							<div id="dropzone_galeria_doctores" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
								<div class="dropzone-msg dz-message needsclick">
									<div class="py-xl-15">
										<h1 class="dropzone-msg-title font-size-h1">
											Tus fotos aquí
										</h1> 
										<span class="dropzone-msg-desc font-size-lg font-size-h3">
											Arrastra aquí tus imagenes o da click para buscarlos <br>
											Máximo 10 imagens
										</span>
										<br>
										<i class="fas fa-cloud-upload-alt icon-4x text-success"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!--end::Group-->
				</div>
			</div>
		</div>
	</div>
</div>