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
					Profesores en este curso
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoCurso" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{curso.nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Agregar profesor" v-on:click="show_modal_nuevo_profesor('insertar');">
						<i class="far fa-plus-square"></i>
					</button>
				</div>
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Guardar" v-on:click="gestion_de_guardado();">
						<i class="far fa-save"></i>
					</button>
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
				<div class="card-body pt-md-15 px-md-18">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-icono&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Íconos</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fas fa-chalkboard-teacher"></i>
									</span>
									<span class="nav-text font-size-lg">Profesores</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-temario&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="far fa-list-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Temario</span>
								</a>
							</li>
							<li  class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-cursos-fechas&menu=webinars-cursos-fechas&id=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="flaticon-calendar-with-a-clock-time-tools"></i>
									</span>
									<span class="nav-text font-size-lg">Fechas</span>
									<span v-if="fechas.length === 0"class="label label-lg label-light-warning label-inline">Añadir</span>
								</a>
							</li>
							<li v-if="!vistaNuevoCurso" class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-beneficios&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-thumbs-up"></i>
									</span>
									<span class="nav-text font-size-lg">Beneficios</span>
								</a>
							</li>
							<li v-if="!vistaNuevoCurso" class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-testimoniales&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-comment-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Testimoniales</span>
								</a>
							</li>
							<li v-if="!vistaNuevoCurso" class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-preguntas&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-question-circle"></i>
									</span>
									<span class="nav-text font-size-lg">Preguntas frecuentes</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-cursos-seguimiento&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-chart-line"></i>
									</span>
									<span class="nav-text font-size-lg">Seguimiento</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-cursos-seguimiento&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-chart-line"></i>
									</span>
									<span class="nav-text font-size-lg">Seguimiento</span>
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
											<div class="timeline-item" v-for="(profesor, index) in profesores" style="border-bottom: 1px dashed #e2e2e2;">
												<div class="timeline-media">
													<img alt="Imagen profesor" :src="[profesor.FOTO ? '<?=GLOBAL_PUBLIC_REPO?>/' + profesor.FOTO : 'assets/media/clever/no-image.png']" style="width: 48px; height: 48px; border-radius: 100%;">
												</div>
												<div class="timeline-content">
													<div class="d-flex align-items-center justify-content-between mb-3">
														<div class="mr-2">
															<a href="#" class="text-dark-75 text-hover-primary font-weight-bold">{{profesor.NOMBRE}}</a>
															<span class="text-muted ml-2">{{profesor.TITULO_PROFESIONAL}}</span>
															<!-- <span class="label label-light-success font-weight-bolder label-inline ml-2">new</span> -->
														</div>
													</div>
													<p v-html="profesor.DESCRIPCION"class="p-0"></p>
												</div>
												<div class="separator separator-dashed my-20"></div>
												<div class="col-1 d-flex flex-column justify-content-center mt-3 mb-3">
													<a v-on:click="show_modal_nuevo_profesor('editar', profesor.ID);" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
														<i class="fas fa-edit"></i>
													</a>
													<a class="btn btn-icon btn-icon-primary btn-sm btn-icon mr-2" @click="up(index)">
														<i class="fas fa-arrow-up"></i>
													</a>
													<a class="btn btn-icon btn-icon-primary btn-sm btn-icon mr-2" @click="down(index)">
														<i class="fas fa-arrow-down"></i>
													</a>
													</a>
		                                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2"@click="eliminar_profesor(profesor.ID)" 
		                                            data-original-title="Eliminar profesor">
		                                            <i class="fas fa-trash"></i>
		                                            </a>
												</div>
											</div>
										</div>
									</div>
									<div v-if="profesores === undefined" class="alert alert-custom alert-outline-primary fade show mb-5" role="alert">
										<div class="alert-icon"><i class="flaticon-warning"></i></div>
										<div class="alert-text">No hay profesores registrados con este curso!</div>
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
	<div class="modal fade" id="modal-nuevo-profesor" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-profesor-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-profesor-label">Agregar / Editar profesor</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-form-label col-3 text-left">Foto</label>
						<div class="col-9">
							<div class="image-input image-input-outline" v-bind:class="[ vistaNuevoCurso || !imagen ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
								<div class="image-input-wrapper" id="image-wrapper"></div>
								<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
									<i class="fa fa-pen icon-sm text-muted"></i>
									<input type="file" name="imagen" accept=".png, .jpg, .jpeg">
									<input type="hidden" name="imagen_remove">
								</label>
								<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
									<i class="ki ki-bold-close icon-xs text-muted"></i>
								</span>
								<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
									<i class="ki ki-bold-close icon-xs text-muted"></i>
								</span>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="profesor_a_editar.NOMBRE" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Titulo profesional: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="profesor_a_editar.TITULO_PROFESIONAL" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripción</label>
						<div class="col-9">
							<div class="input-group">
								<div class="form-control" id="textarea_descripcion"></div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_profesor()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
<?= $_REQUEST['id_curso'] ? '<script>var id_curso = '.$_REQUEST['id_curso'].'</script>' : '<script>var id_curso = null </script>'?>;