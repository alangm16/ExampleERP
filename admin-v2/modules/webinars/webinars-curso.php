<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevoCurso" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo curso
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar curso
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoCurso" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<span class="switch switch-primary switch-sm ml-5"><label><input @change="webinar_activo()" v-model="activo" type="checkbox" dname="select"> <span></span></label></span>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<a :href="url" class="btn btn-icon btn-light-primary btn-sm mr-2" disabled data-toggle="tooltip" title="Ver curso en sitio web">
					<i class="flaticon2-website"></i>
				</a>
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoCurso" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_curso(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_curso(3)" class="navi-link">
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
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_curso(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_curso(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_curso(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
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
		<div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-body pt-md-15 px-md-18">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#curso_datos_generales">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li v-if="!vistaNuevoCurso" class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-icono&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Íconos</span>
								</a>
							</li>
							<li v-if="!vistaNuevoCurso" class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-profesor&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="fas fa-chalkboard-teacher"></i>
									</span>
									<span class="nav-text font-size-lg">Profesores</span>
								</a>
							</li>
							<li v-if="!vistaNuevoCurso" class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-temario&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id_curso']; ?>">
									<span class="nav-icon">
										<i class="far fa-list-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Temario</span>
								</a>
							</li>
							<li v-if="!vistaNuevoCurso" class="nav-item mr-3">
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
							<div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-1"></div>
									<div class="col-xl-8 my-2">
										<!--begin::Row-->
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Generales</h6>
											</div>
										</div>
										<!--end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Imagen</label>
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
										<!--end::Group-->
																				<div class="form-group row align-items-start">
											<label class="col-form-label col-lg-3 col-sm-12 text-lg-right visibility-hidden">Video principal</label>

											<!-- Dropzone (cuando aún no hay video subido) -->
											<div v-bind:class="[ link_video_p ? 'd-none':'' ]" class="col-9">
												<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_video_p">
													<div class="dropzone-msg dz-message needsclick">
														<h3 class="dropzone-msg-title">Arrastra tu video aquí o haz click para cargarlo.</h3>
														<span class="dropzone-msg-desc">Solo videos (.mp4, .webm, .ogg)</span>
													</div>
												</div>
											</div>

											<!-- Vista del video subido -->
											<div v-bind:class="[ !link_video_p ? 'd-none':'' ]" class="col-9">
												<div class="d-flex flex-column align-items-center">

													<!-- Botón Reemplazar -->
													<div class="dropdown dropdown-inline align-self-end">
														<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															<i class="ki ki-bold-more-hor"></i>
														</a>
														<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
															<ul class="navi navi-hover py-5">
																<li class="navi-item">
																	<a href="#" class="navi-link">
																		<span class="navi-icon"><i class="flaticon2-delete"></i></span>
																		<span class="navi-text" @click="limpiar_dropzone_video_p">Reemplazar</span>
																	</a>
																</li>
															</ul>
														</div>
													</div>

													<!-- Icono -->
													<img alt="" class="max-h-65px" src="assets/media/svg/files/mp4.svg">

													<!-- Link al video -->
													<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + link_video_p" target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">
														Ver video principal
													</a>
												</div>
											</div>
										</div>
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Privado</label>
											<div class="col-9">
												<span class="switch switch-primary">
													<label>
														<input @change="webinar_privado()" v-model="es_privado" type="checkbox" checked="checked" dname="select">
														<span></span>
													</label>
												</span>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Permitir comprar fechas vencidas</label>
											<div class="col-9">
												<span class="switch switch-primary">
													<label>
														<input @change="webinar_comprar_fecha_vencida()" v-model="comprar_fecha_vencida" type="checkbox" dname="select">
														<span></span>
													</label>
												</span>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
											<div class="col-9">
												<input  v-on:blur="crear_permalink()" v-model="nombre" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Permalink</label>
											<div class="col-9">
												<input v-model="permalink" class="form-control form-control-lg form-control-solid" type="text" disabled>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Link WhatsApp</label>
											<div class="col-9">
												<input v-model="link_whatsapp" v-on:input="generar_qr(link_whatsapp)" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Código Qr</label>
											<div class="col-9">
												<div id="qr" name="qr"></div>
												<span class="form-text">Link de qr: <strong>{{qrcode.link}}</strong></span>
												<span class="form-text text-muted">El código qr se genera a partir del link de WhatsApp</span>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Link Zoom</label>
											<div class="col-9">
												<input v-model="link_zoom" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Manual</label>
											<div v-bind:class="[ manual_pdf ? 'd-none':'' ]" class="col-9">
												<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="manual">
													<div class="dropzone-msg dz-message needsclick">
														<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.</h3>
														<span class="dropzone-msg-desc">Solo archivos pdf</span>
													</div>
												</div>
											</div>
											<div v-bind:class="[ !manual_pdf ? 'd-none':'' ]" class="col-9">
												<div class="d-flex flex-column align-items-center">
													<!--begin: botton change file-->
													<div class="dropdown dropdown-inline align-self-end">
														<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															<i class="ki ki-bold-more-hor"></i>
														</a>
														<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
															<!--begin::Navigation-->
															<ul class="navi navi-hover py-5">
																<li class="navi-item">
																	<a href="" class="navi-link">
																		<span class="navi-icon">
																			<i class="flaticon2-delete"></i>
																		</span>
																		<span class="navi-text" @click="manual_pdf = null">Reemplazar</span>
																	</a>
																</li>
															</ul>
															<!--end::Navigation-->
														</div>
													</div>
													<!--end: Tite-->
													<!--begin: Icon-->
													<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
													<!--end: Icon-->
													<!--begin: Tite-->
													<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + manual_pdf"  target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver manual.pdf</a>
													<!--end: Tite-->
												</div>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Presentación</label>
											<div v-bind:class="[ presentacion_pdf ? 'd-none':'' ]" class="col-9">
												<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="presentacion">
													<div class="dropzone-msg dz-message needsclick">
														<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.</h3>
														<span class="dropzone-msg-desc">Solo archivos pdf</span>
													</div>
												</div>
											</div>
											<div v-bind:class="[ !presentacion_pdf ? 'd-none':'' ]" class="col-9">
												<div class="d-flex flex-column align-items-center">
													<!--begin: botton change file-->
													<div class="dropdown dropdown-inline align-self-end">
														<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															<i class="ki ki-bold-more-hor"></i>
														</a>
														<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
															<!--begin::Navigation-->
															<ul class="navi navi-hover py-5">
																<li class="navi-item">
																	<a href="" class="navi-link">
																		<span class="navi-icon">
																			<i class="flaticon2-delete"></i>
																		</span>
																		<span class="navi-text" @click="presentacion_pdf = null">Reemplazar</span>
																	</a>
																</li>
															</ul>
															<!--end::Navigation-->
														</div>
													</div>
													<!--end: Tite-->
													<!--begin: Icon-->
													<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
													<!--end: Icon-->
													<!--begin: Tite-->
													<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + presentacion_pdf"  target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver presentacion.pdf</a>
													<!--end: Tite-->
												</div>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Descripción corta</label>
											<div class="col-9">
												<input v-model="descripcion_corta" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Descripción larga</label>
											<div class="col-9">
												<div class="form-control" id="textarea_descripcion"></div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Etiquetas</label>
											<div class="col-9">
												<input v-model="etiquetas" id="input_etiquetas" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Duración</label>
											<div class="col-9">
												<input v-model="duracion" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Docente</label>
											<div class="col-9">
												<input v-model="nombre_docente" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Horario</label>
											<div class="col-9">
												<input v-model="horario" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Modalidades de inscripción</label>
											<div class="col-9 radio-inline">
												<label class="radio">
													<input type="radio" v-model="modalidad_asistencia" value="zoom">
													<span></span>
													Zoom
												</label>
												<label class="radio">
													<input type="radio" v-model="modalidad_asistencia" value="presencial">
													<span></span>
													Presencial
												</label>
												<label class="radio">
													<input type="radio" v-model="modalidad_asistencia" value="ambos">
													<span></span>
													Ambos
												</label>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Categoria</label>
											<div class="col-9">
												<select class="form-control" v-model="op_categoria_selected">
													<option v-bind:value="{selected: null}">Ninguna</option>
													<option v-for="categoria in categorias" v-bind:value="{selected: categoria.ID}">{{categoria.NOMBRE}}</option>
												</select>
											</div>
										</div>
										<!-- <div v-if="op_categoria_selected.selected == '1' || op_categoria_selected.selected == '2'" class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Plazos</label>
											<div class="col-9">
												<span class="switch switch-primary">
													<label>
														<input @change="webinar_plazos()" v-model="plazos" type="checkbox" checked="checked" dname="select">
														<span></span>
													</label>
												</span>
											</div>
										</div> -->
										<div v-if="op_categoria_selected.selected == '1'" class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Formulario</label>
											<div class="col-9">
												<textarea rows="6" class="form-control" v-model="formulario">
												</textarea>
											</div>
										</div>

										<div class="form-group row align-items-start">
											<label class="col-form-label col-lg-3 col-sm-12 text-lg-right visibility-hidden">
												Video
											</label>
											<div v-bind:class="[ link_video ? 'd-none':'' ]" class="col-9">
												<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_video">
													<div class="dropzone-msg dz-message needsclick">
														<h3 class="dropzone-msg-title">Arrastra tu video aquí o de click para cargarlo.</h3>
														<span class="dropzone-msg-desc">Solo videos</span>
													</div>
												</div>
											</div>
											<div v-bind:class="[ !link_video ? 'd-none':'' ]" class="col-9">
												<div class="d-flex flex-column align-items-center">
													<!--begin: botton change file-->
													<div class="dropdown dropdown-inline align-self-end">
														<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															<i class="ki ki-bold-more-hor"></i>
														</a>
														<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
															<!--begin::Navigation-->
															<ul class="navi navi-hover py-5">
																<li class="navi-item">
																	<a href="" class="navi-link">
																		<span class="navi-icon">
																			<i class="flaticon2-delete"></i>
																		</span>
																		<span class="navi-text" @click="limpiar_dropzone_video">Reemplazar</span>
																	</a>
																</li>
															</ul>
															<!--end::Navigation-->
														</div>
													</div>
													<!--end: Tite-->
													<!--begin: Icon-->
													<img alt="" class="max-h-65px" src="assets/media/svg/files/mp4.svg">
													<!--end: Icon-->
													<!--begin: Tite-->
													<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + link_video"  target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver video</a>
													<!--end: Tite-->
												</div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Brochure</label>
											<div v-bind:class="[ brochure_pdf ? 'd-none':'' ]" class="col-9">
												<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="brochure">
													<div class="dropzone-msg dz-message needsclick">
														<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.</h3>
														<span class="dropzone-msg-desc">Solo archivos pdf</span>
													</div>
												</div>
											</div>
											<div v-bind:class="[ !brochure_pdf ? 'd-none':'' ]" class="col-9">
												<div class="d-flex flex-column align-items-center">
													<!--begin: botton change file-->
													<div class="dropdown dropdown-inline align-self-end">
														<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															<i class="ki ki-bold-more-hor"></i>
														</a>
														<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
															<!--begin::Navigation-->
															<ul class="navi navi-hover py-5">
																<li class="navi-item">
																	<a href="" class="navi-link">
																		<span class="navi-icon">
																			<i class="flaticon2-delete"></i>
																		</span>
																		<span class="navi-text" @click="brochure_pdf = null">Reemplazar</span>
																	</a>
																</li>
															</ul>
															<!--end::Navigation-->
														</div>
													</div>
													<!--end: Tite-->
													<!--begin: Icon-->
													<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
													<!--end: Icon-->
													<!--begin: Tite-->
													<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + brochure_pdf"  target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver brochure.pdf</a>
													<!--end: Tite-->
												</div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Para quién</label>
											<div class="col-9">
												<div class="form-control" id="textarea_para_quien"></div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">¿Por qué tomarlo?</label>
											<div class="col-9">
												<div class="form-control" id="textarea_porque_tomarlo"></div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">¿Qué aprenderas?</label>
											<div class="col-9">
												<div class="form-control" id="textarea_que_aprenderas"></div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Requisitos</label>
											<div class="col-9">
												<div class="form-control" id="textarea_requisitos"></div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Créditos</label>
											<div class="col-9">
												<input v-model="creditos" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Válido para certificación</label>
											<div class="col-9">
												<span class="switch switch-primary">
													<label>
														<input @change="webinar_valido_certificacion()" v-model="valido_certificacion" type="checkbox" checked="checked" dname="select">
														<span></span>
													</label>
												</span>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label text-right col-lg-3 col-sm-12">Fecha inicio de curso</label>
											<div class="col-9">
												<div class="input-group date">
													<input type="text" class="form-control" id="fecha-inicio" readonly  placeholder="Fecha de inicio de curso"/>
													<div class="input-group-append">
														<span class="input-group-text">
															<i class="la la-calendar-check-o"></i>
														</span>
													</div>
												</div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label text-right col-lg-3 col-sm-12">Hora de inicio de curso</label>
											<div class="col-9">
												<div class="input-group timepicker">
													<input class="form-control" id="hora-inicio" readonly placeholder="Hora de inicio de curso" type="text"/>
													<div class="input-group-append">
														<span class="input-group-text">
															<i class="la la-clock-o"></i>
														</span>
													</div>
												</div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label text-right col-lg-3 col-sm-12">Fecha fin de curso</label>
											<div class="col-9">
												<div class="input-group date">
													<input type="text" class="form-control" id="fecha-fin" readonly  placeholder="Fecha de terminación de curso"/>
													<div class="input-group-append">
														<span class="input-group-text">
															<i class="la la-calendar-check-o"></i>
														</span>
													</div>
												</div>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label text-right col-lg-3 col-sm-12">Hora fin de curso</label>
											<div class="col-9">
												<div class="input-group timepicker">
													<input class="form-control" id="hora-fin" readonly placeholder="Hora de finalización" type="text"/>
													<div class="input-group-append">
														<span class="input-group-text">
															<i class="la la-clock-o"></i>
														</span>
													</div>
												</div>
											</div>
										</div>
										<div class="row pt-5">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Costos</h6>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Único pago USD</label>
											<div class="col-9">
												<input v-model="pago_usd" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Único pago MXN</label>
											<div class="col-9">
												<input v-model="pago_mxn" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">2 Pagos USD</label>
											<div class="col-9">
												<input v-model="plazo_usd_uno" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">2 Pagos MXN</label>
											<div class="col-9">
												<input v-model="plazo_mxn_uno" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">3 pagos USD</label>
											<div class="col-9">
												<input v-model="plazo_usd_dos" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">3 pagos MXN</label>
											<div class="col-9">
												<input v-model="plazo_mxn_dos" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>						
										<!--end::Group-->
									</div>
								</div>
								<!--end::Row-->
							</div>
							<div class="row pt-5">
								<label class="col-3"></label>
								<div class="col-9">
									<h6 class="text-dark font-weight-bold mb-10">Inscripción automática</h6>
								</div>
							</div>
							<div style="display: grid;grid-template-columns: 1fr 1fr; gap: 12px; width: 80%; margin: auto; overflow: auto; height: 350px;" class="mb-4">
								<div v-for="(curso, index) in cursos_en_linea" class="d-flex p-4 rounded border border-secoundary align-items-center" style="gap: 12px">
									<input :id="'checkbox_' + index" type="checkbox" v-model="curso.AGREGADO" style="transform: scale(1.4);">
									<img :src="curso.IMAGEN ? `<?=GLOBAL_PUBLIC_REPO?>/${curso.IMAGEN}` : 'assets/media/clever/no-image.png'" 
										alt="imagen" style="width: 80px; aspect-ratio: 1; object-fit: cover;" class="rounded-sm">
									<div>
										<label :for="'checkbox_' + index" class="font-weight-bolder">{{ curso.NOMBRE }}</label>
										<p style="margin: 0;">{{curso.DURACION}}</p>
									</div>
								</div>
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

<?= $_REQUEST['id_curso'] ? '<script>var id_curso = '.$_REQUEST['id_curso'].'</script>' : '<script>var id_curso = null </script>'?>; 
