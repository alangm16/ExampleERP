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
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre_proyecto}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<a class="btn btn-primary btn-sm" v-bind:href="website_link_proyecto" target="_blank">
					<i class="flaticon2-website"></i>
					Ver en sitio
				</a>
				<a class="btn btn-success btn-sm ml-2" v-on:click="agregar_fotos()">
					<i class="ki ki-plus icon-sm"></i>
					Agregar fotos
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
								<a class="nav-link" href="./?view=crowfounding-editar-proyecto&menu=crowfounding-editar-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="flaticon-edit-1"></i>
									</span>
									<span class="nav-text font-size-lg">Datos generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#fotos-proyecto">
									<span class="nav-icon">
										<i class="far fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de Fotos</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=crowfounding-inversionistas-proyecto&menu=crowfounding-categorias-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-tags"></i>
									</span>
									<span class="nav-text font-size-lg">Inversionistas</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-archivos-proyecto&menu=crowfounding-archivos-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="far fa-file-alt"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Archivos</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-noticias-proyecto&menu=crowfounding-noticias-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fas fa-newspaper"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Noticias</span>
                                </a>
                            </li>
                            <!--end::Item-->
							<!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-analisis-proyecto&menu=crowfounding-analisis-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Análisis</span>
                                </a>
                            </li>
                            <!--end::Item-->
							<!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-detalles-proyecto&menu=crowfounding-detalles-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Detalles</span>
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
					<div class="tab-pane show active px-7" id="fotos-proyecto" role="tabpanel">
						<div class="card-body">
							<!--begin::Row-->
							<div class="row">
								<div class="col-xl-1"></div>
								<div class="col-xl-10 my-2">
									<!--begin::Row-->
									<div class="row">
										<div class="col-12 mb-8">
											<h5 class="text-dark font-weight-bold">Fotos del proyecto</h5>
										</div>
										<div class="col-sm-6 col-md-4 d-flex flex-column form-group" v-for="(foto, key) in fotos">
											<div class="">
												<img alt="Foto proyecto" v-bind:src="repo + '/foto_proyecto/' + foto.IMAGEN"/ class="img-thumbnail img-fluid">
											</div>
											<div class="btn-group align-self-center" role="group" aria-label="Basic example">
												<a class="btn btn-outline-primary btn-icon" v-if="key > 0" v-on:click="mover_foto('izquierda', foto.ID)">
													<i class="fas fa-angle-left"></i>
												</a>
												<a class="btn btn-outline-primary btn-icon" v-on:click="eliminar_foto(foto.ID)">
													<i class="fas fa-trash"></i>
												</a>
												<a class="btn btn-outline-primary btn-icon" v-if="key + 1 < fotos.length" v-on:click="mover_foto('derecha', foto.ID);">
													<i class="fas fa-angle-right"></i>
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
	<div class="modal fade" id="modal-fotos-proyecto" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-fotos-proyecto-label">Subir foto(s)</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<!--begin::Group-->
					<div class="form-group row">
						<div class="col-12">
							<div id="dropzone_fotos_proyecto" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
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