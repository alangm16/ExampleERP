<script>
var id_curso = <?= isset($_REQUEST['id_curso']) && $_REQUEST['id_curso'] ? $_REQUEST['id_curso'] : 'null' ?>;
</script>
<style>
	.nav .nav-link .nav-text {
		color: #3F4254;
	}

	.nav.nav-pills.nav-light-primary .show>.nav-link,
	.nav.nav-pills.nav-light-primary .nav-link:hover:not(.active) {
		background-color: #F3F6F9;
	}

	.nav.nav-pills.nav-light-primary .nav-link.active {
		background-color: #F3F6F9;
	}

	.nav-icon .svg-icon svg {
		height: 22px;
		width: 22px;
	}
</style>
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<!--begin::Subheader-->
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();"
					class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
					data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Title-->
				<h5 v-if="vistaNuevoCurso" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo curso
				</h5>
				<h5 v-if="!vistaNuevoCurso" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar curso
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoCurso" class="text-dark-50 font-weight-bold"
						id="kt_subheader_total">{{curso.NOMBRE}}</span>
				</div>
				<!--end::Search Form-->

			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button type="button" class="btn btn-primary font-weight-bold" v-if="vistaNuevoCurso"
					@click="guardar_curso()">
					<i class="fas fa-save"></i>
					Guardar
				</button>
				<button type="button" class="btn btn-primary font-weight-bold" v-else @click="editar_curso('true')">
					<i class="fas fa-save"></i>
					Guardar
				</button>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--end::Subheader-->
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<div id="clevercloud-loading">
			<img src="assets/images/clevercloud-loader.gif">
		</div>
		<!--begin::Container-->
		<div class="container">
			<!--begin::Profile 4-->
			<div class="row" data-sticky-container>
				<!--begin::Aside-->
				<div class="col-md-5 col-xl-4" id="">
					<!--begin::Card-->
					<div class="card card-customsticky" data-sticky="true" data-margin-top="134"
						data-sticky-class="stickyjs" v-cloak>
						<div class="card-body">
							<!--begin::User-->
							<div class="d-flex align-items-center pb-9" v-cloak>
								<div
									class="symbol symbol-60 symbol-xxl-100 mr-5 align-self-start align-self-xxl-center">
									<div class="symbol-label"
										v-bind:style="[curso.IMAGEN ? {'background-image': 'url(<?= GLOBAL_PUBLIC_REPO ?>/' + curso.IMAGEN + ')' } : {'background-image': 'url(assets/media/clever/no-image.png)' }]">
									</div>
								</div>
								<div>
									<a href="#" class="font-weight-bolder font-size-h5 text-dark-75 text-hover-primary">
										{{curso.NOMBRE}}
									</a>
								</div>
							</div>
							<!--end::User-->
							<ul class="nav flex-column nav-light-primary nav-bold nav-pills">
								<li class="nav-item mb-2">
									<a @click="tab_datos_generales()" class="nav-link py-4 active" data-toggle="tab" href="#datos_generales">
										<span class="nav-icon mr-2">
											<i class="flaticon-clipboard icon-lg"></i>
										</span>
										<span class="nav-text font-size-lg">Datos del curso</span>
									</a>
								</li>
								<li v-if="!vistaNuevoCurso" class="nav-item mb-2">
									<a @click="tab_modulo()" class="nav-link py-4" data-toggle="tab" href="#modulos">
										<span class="nav-icon mr-2">
											<i class="fas fa-list icon-md"></i>
										</span>
										<span class="nav-text font-size-lg">Módulos</span>
									</a>
								</li>
								<li v-if="!vistaNuevoCurso" class="nav-item mb-2">
									<a @click="tab_alumnos_inscritos()" class="nav-link py-4" data-toggle="tab"
										href="#alumnos-inscritos">
										<span class="nav-icon mr-2">
											<i class="fas fa-users icon-md"></i>
										</span>
										<span class="nav-text font-size-lg">Alumnos inscritos</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-md-7 col-xl-8">
					<div class="tab-content">
						<div class="tab-pane fade show active" id="datos_del_curso" role="tabpanel"
							aria-labelledby="datos_del_curso">
							<div class="card card-custom" id="card_curso" v-cloak>
								<div class="card card-custom" id="datos_generales" v-cloak>
									<div class="card-header py-3 mb-5">
										<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
											<span class="card-label font-weight-bolder text-dark">Datos del curso</span>
										</h3>
									</div>
									<div class="row justify-content-center">
										<div class="col-10">
											<div class="form-group row">
												<div class="col-12">
													<label>Imagen</label>
												</div>
												<div class="col-12 d-flex justify-content-md-center">
													<div class="image-input image-input-outline"
														v-bind:class="[ vistaNuevoCurso || !curso.IMAGEN ? 'image-input-empty':'' ]"
														id="imagen"
														style="background-image: url(assets/media/clever/no-image.png)">
														<div class="image-input-wrapper" id="image-wrapper"></div>
														<label @click="button_quitar_imagen = false"
															class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
															data-action="change" data-toggle="tooltip" title=""
															data-original-title="Cambiar imagen">
															<i class="fa fa-pen icon-sm text-muted"></i>
															<input type="file" name="imagen" accept=".png, .jpg, .jpeg">
															<input type="hidden" name="imagen_remove">
														</label>
														<span @click="button_quitar_imagen = true"
															class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
															data-action="cancel" data-toggle="tooltip" title=""
															data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
														<span @click="button_quitar_imagen = true"
															class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
															data-action="remove" data-toggle="tooltip" title=""
															data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Nombre</label>
													<input v-on:blur="crear_permalink()" v-model.trim="curso.NOMBRE"
														type="text" class="form-control" />
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Permalink</label>
													<input v-model="curso.PERMALINK" class="form-control" type="text"
														disabled>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-md-6">
													<label>Costo</label>
													<div class="input-group">
														<div class="input-group-prepend">
															<span class="input-group-text">$</span>
														</div>
														<input type="text" class="form-control"
															aria-label="Amount (to the nearest dollar)"
															v-model="curso.COSTO" />
													</div>
												</div>
												<div class="col-md-6">
													<label>Descuento</label>
													<div class="input-group">
														<div class="input-group-prepend">
															<span class="input-group-text">%</span>
														</div>
														<input type="text" class="form-control"
															v-model="curso.PORCENTAJE_DESCUENTO" />
													</div>
												</div>
											</div>
											<div class="form-group row" v-if="porcentaje_descuento > 0 && curso.COSTO" v-cloak>
												<div class="col-12">
													<label class="font-weight-bold mb-3">Vista previa del precio en el sitio</label>
													<div class="card card-custom shadow-sm" v-cloak>
														<div class="card-body">
															<div class="text-center mb-4">
																<span class="text-dark-50 font-size-sm font-weight-normal">Precio con descuento</span>
															</div>
															<div class="text-center mb-6">
																<span class="text-primary font-weight-bolder font-size-h1">{{precio_con_descuento}} MXN</span>
															</div>
															<div class="separator separator-dashed separator-border-2 my-4"></div>
															<div class="row">
																<div class="col-6">
																	<div class="d-flex flex-column">
																		<span class="text-dark-50 font-size-sm mb-1">Precio original</span>
																		<span class="text-dark font-weight-bold font-size-h4" style="text-decoration: line-through;">{{precio_original}} MXN</span>
																	</div>
																</div>
																<div class="col-6 text-right">
																	<div class="d-flex flex-column align-items-end">
																		<span class="text-dark-50 font-size-sm mb-1">Descuento</span>
																		<span class="text-primary font-weight-bold font-size-h4">{{porcentaje_descuento}}%</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Costo alternativo (opcional)</label>
													<div class="input-group">
														<div class="input-group-prepend">
															<span class="input-group-text">$</span>
														</div>
														<input type="text" class="form-control"
															aria-label="Amount (to the nearest dollar)"
															v-model="curso.COSTO_ALTERNATIVO" />
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Valido para certificacion</label>
													<span class="switch switch-primary">
														<label>
															<input v-model="curso.VALIDO_CERTIFICACION" type="checkbox"
																checked="checked" name="select" />
															<span></span>
														</label>
													</span>

												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Resumen</label>
													<textarea v-model.trim="curso.RESUMEN" class="form-control"
														rows="3"></textarea>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Duración</label>
													<input v-model.trim="curso.DURACION" type="text"
														class="form-control" />
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Descripción</label>
													<div class="form-control" id="textarea_descripcion"></div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>¿Qué aprenderas?</label>
													<div class="form-control" id="textarea_que_aprenderas"></div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Para quién</label>
													<div class="form-control" id="textarea_para_quien"></div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>¿Por qué tomarlo?</label>
													<div class="form-control" id="textarea_porque_tomarlo"></div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Requisitos</label>
													<div class="form-control" id="textarea_requisitos"></div>
												</div>
											</div>
											<div class="form-group row">
												<label
													class="col-form-label col-3 text-lg-right text-left">Créditos</label>
												<div class="col-12">
													<input v-model="creditos" class="form-control" type="number" min="0"
														max="100">
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Etiquetas</label>
													<input v-model="curso.ETIQUETAS" id="input_etiquetas"
														class="form-control form-control-lg form-control-solid"
														type="text">
												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Permitir a los alumnos subir evidencias:</label>
													<span class="switch switch-primary">
														<label>
															<input v-model="curso.EVIDENCIAS" type="checkbox"
																checked="checked" name="select" />
															<span></span>
														</label>
													</span>

												</div>
											</div>
											<div class="form-group row">
												<div class="col-12">
													<label>Manual:</label>
													<br>
													<!--manual[0].MANUAL_PDF === null!-->
													<div v-if="manual[0].NAME_MANUAL_PDF === null" v-cloak>
														<button type="button"
															class="btn btn-transparent border-dark font-weight-bold "
															v-on:click="show_modal_nuevo_documento('manual');">
															<i class="far fa-plus-square"></i>
															Subir archivo
														</button>
													</div>
													<div v-if="manual[0].NAME_MANUAL_PDF !== null" v-cloak>
														{{ manual[0].NAME_MANUAL_PDF}}.pdf
														<button class="btn btn-icon btn-icon-danger pl-7"
															v-on:click="show_modal_nuevo_documento('editar-manual');">
															<i class="far fa-edit" style="color:blue"></i>
														</button>
														<button class="btn btn-icon btn-icon-danger"
															@click="show_modal_borrar_manual()">
															<i class="fas fa-trash"></i>
														</button>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="tab-pane fade" id="clases" role="tabpanel" aria-labelledby="archivos" v-cloak>
									<!--begin::Card Caracteristicas-->
									<div class="card card-custom" id="card_archivos" v-cloak>
										<!--begin::Header-->
										<div class="card-header py-3">
											<h3 class="card-title align-items-start flex-column">
												<span class="card-label font-weight-bolder text-dark">Clases</span>
											</h3>
										</div>
										<!--end::Header-->
										<!--begin::Body-->
										<div class="card-body">
											<div class="row justify-content-center">
												<div class="col-10">
													<div class="form-group row">
														<div class="col-12">
															<label>Nombre modulo</label>
															<input v-model.trim="modulo.NOMBRE" type="text"
																class="form-control" />
														</div>
													</div>
													<div class="row justify-content-center">
														<div class="col-12">
															<label>Descripción modulo</label>
															<input v-model.trim="modulo.DESCRIPCION" type="text"
																class="form-control" />
														</div>
													</div>
													<div>
														<br>
														<div v-for="(clase,index) in clases" v-cloak>
															<h3>Clase {{index+1}}</h3>
															<div class="row justify-content-left text-left">
																<div class="col-9">
																	<label>Nombre</label>
																	<input v-model.trim="clase.NOMBRE" type="text"
																		class="form-control text-left" />
																</div>
																<div class="col-1 d-flex align-items-center">
																	<button :disabled="clases.length === 1"
																		class="btn btn-icon btn-icon-danger"
																		@click="eliminarClase(clase,index)">
																		<i class="fas fa-trash"></i>
																	</button>
																</div>
																<div v-if="1 != clases.length && clases.length != index+1 "
																	class="col-1 d-flex align-items-center">
																	<button class="btn btn-icon btn-icon-primary"
																		@click="down_array(index)">
																		<i class="fas fa-arrow-down"></i>
																	</button>
																</div>
																<div v-if="index != 0"
																	class="col-1 d-flex align-items-center">
																	<button class="btn btn-icon btn-icon-primary"
																		@click="up_array(index)">
																		<i class="fas fa-arrow-up"></i>
																	</button>
																</div>
															</div>
															<div class="row justify-content-center">
																<div class="col-9">
																	<label>Instrucciones</label>
																	<input v-model.trim="clase.INSTRUCCIONES"
																		type="text" class="form-control text-left" />

																	<label>Descripcion de la tarea</label>
																	<input v-model.trim="clase.TAREA" type="text"
																		class="form-control text-left" />
																</div>
																<div class="col-3"></div>
															</div>
															<div class="row justify-content-center">
																<div class="col-9 mb-2">
																	<label>Categoría</label>
																	<select  class="form-control" v-model="clase.CATEGORIA">
																		<option value="">Selecciona una categoria</option>
																		<option value="1">Blog</option>
																		<option value="2">Entregable</option>
																		<option value="3">Quizz</option>
																		<option value="4">Documento</option>
																		<option value="5">Video</option>
																		<option value="6">Youtube</option>
																	</select>
																</div>
																<div class="col-3"></div>
															</div>
															<div class="row justify-content-center mt-3">
																<div class="col-12 mb-2">
																	<label>Tiempo mínimo de visualización</label>
																</div>
																<div class="col-4">
																	<label class="text-muted font-size-sm">Horas</label>
																	<input v-model.number="clase.TIEMPO_HORAS" type="number" min="0" max="23" class="form-control" placeholder="0" @input="if(clase.TIEMPO_HORAS < 0) clase.TIEMPO_HORAS = 0">
																</div>
																<div class="col-4">
																	<label class="text-muted font-size-sm">Minutos</label>
																	<input v-model.number="clase.TIEMPO_MINUTOS" type="number" min="0" max="59" class="form-control" placeholder="0" @input="if(clase.TIEMPO_MINUTOS < 0) clase.TIEMPO_MINUTOS = 0">
																</div>
																<div class="col-4">
																	<label class="text-muted font-size-sm">Segundos</label>
																	<input v-model.number="clase.TIEMPO_SEGUNDOS" type="number" min="0" max="59" class="form-control" placeholder="0" @input="if(clase.TIEMPO_SEGUNDOS < 0) clase.TIEMPO_SEGUNDOS = 0">
																</div>
															</div>
															<div class="row justify-content-center mt-3">
																<div class="col-9">
																	<label>Puntos</label>
																	<input v-model.number="clase.PUNTOS" type="number" min="0" class="form-control" placeholder="0" @input="if(clase.PUNTOS !== null && clase.PUNTOS !== undefined && clase.PUNTOS < 0) clase.PUNTOS = 0">
																</div>
																<div class="col-3"></div>
															</div>
															<div v-if="clase.ID_MODULO" v-cloak>
																<!-- <div class="row" v-if="clase.CATEGORIA == '1'">
																	<div class="col-9">
																		<a v-on:click="show_modal_upload_blog(clase.ID, index, clase.LINK, clase)"
																			class="btn btn-sm btn-light-primary btn-hover-light-primary font-weight-bold mt-2">
																			{{ clase.ID_BLOG == null ? 'Adjuntar Blog' : 'Editar Blog' }}
																		</a>
																	</div>
																</div> -->
																<!-- <div class="row" v-if="clase.CATEGORIA == '2'">
																	<div class="col-9">
																		<a v-on:click="show_modal_upload_video(clase.ID, index, clase.LINK)"
																			class="btn btn-sm btn-light-primary btn-hover-light-primary font-weight-bold mt-2">Crear Entregable</a>
																	</div>
																</div> -->
																<!-- <div class="row" v-if="clase.CATEGORIA == '3'">
																	<div class="col-9">
																		<a v-on:click="show_modal_upload_video(clase.ID, index, clase.LINK)"
																			class="btn btn-sm btn-light-primary btn-hover-light-primary font-weight-bold mt-2">Crear Quizz</a>
																	</div>
																</div> -->
																<div class="row" v-if="clase.CATEGORIA == '4'" v-cloak>
																	<div class="col-9">
																		<a v-on:click="show_modal_upload_documento(clase.ID, index, clase.LINK, clase)"
																		class="btn btn-sm btn-light-primary btn-hover-light-primary font-weight-bold mt-2">
																			{{ clase.DOCUMENTO == '' ? 'Adjuntar Documento' : 'Editar Documento' }}
																		</a>
																	</div>
																</div>
																<div class="row" v-if="clase.CATEGORIA == '5'" v-cloak>
																	<div class="col-9">
																		<a v-on:click="show_modal_upload_video(clase.ID, index, clase.LINK, clase)"
																			class="btn btn-sm btn-light-primary btn-hover-light-primary font-weight-bold mt-2">
																			{{ clase.LINK == '' ? 'Subir video' : 'Editar Video' }}
																		</a>
																	</div>
																</div>
																<div class="row" v-if="clase.CATEGORIA == '6'" v-cloak>
																	<div class="col-9">
																		<a v-on:click="show_modal_upload_youtube(clase.ID, index, clase.LINK, clase)"
																			class="btn btn-sm btn-light-primary btn-hover-light-primary font-weight-bold mt-2">
																			{{ clase.YOUTUBE == '' ? 'Adjuntar Enlace' : 'Editar Enlace' }}
																		</a>
																	</div>
																</div>
															</div>
															<br>
														</div>
														<a class="btn btn-primary mr-2" @click="agregarClase()">
															Agregar clase
														</a>
													</div>
												</div>
											</div>
											<br>
											<br>
											<a style="margin-left: 9%;" class="btn btn-light text-left  mr-2"
												data-toggle="modal" @click="tab_modulo()">
												Atras
											</a>
											<a style="margin-left: 40%;" class="btn btn-primary text-right  mr-2"
												data-toggle="modal" @click="guardar_modulo()">
												Guadar módulo
											</a>
										</div>
										<!--end::Body-->
									</div>
									<!--end::Card Caracteristicas-->
								</div>
								<div class="tab-pane fade" id="alumnos-inscritos" role="tabpanel"
									aria-labelledby="alumnos-inscritos" v-cloak>
									<!--begin::Card Caracteristicas-->
									<div class="card card-custom" id="card_alumnos_inscritos" v-cloak>
										<!--begin::Header-->
										<div class="card-header py-3">
											<h3 class="card-title align-items-start flex-column justify-content-center">
												<span class="card-label font-weight-bolder text-dark">Alumnos
													inscritos</span>
											</h3>
										</div>
										<!--end::Header-->
										<!--begin::Body-->
										<div class="card-body">
											<!--begin: Filtros-->
											<label for="">Filtros</label>
											<div class="row align-items-center mb-3">

												<div class="col-xl-2 col-lg-4 col-6 my-lg-0 my-2 px-2">
													<div class="d-flex align-items-center">
														<select class="form-control" v-model="sel_filtros_status"
															id="sel_filtros_status" style="width: 100%" v-cloak>
															<!--<option :value = "{selected: ''}">-- cualquier editorial --</option>-->
															<option v-for="filtro in filtros_status" :value="filtro" v-cloak>
																{{filtro}}</option>
														</select>
													</div>
												</div>
												<div v-if="sel_filtros_status !== ''" v-cloak>
													<button class="btn btn-secondary btn-secondary--icon mx-2"
														@click="sel_filtros_status = ''">
														<span>
															<i class="la la-close"></i>
															<span>Borrar filtros</span>
														</span>
													</button>
												</div>
												<div>
													<button class="btn btn-primary mx-2" id="export_excel">
														Descargar Excel
													</button>
												</div>
											</div>
											<!--end: Filtros-->

											<div class="overflow-auto mr-5">
												<table
													class="table table-separate table-hover table-head-custom table-checkable "
													id="datatable-alumnos-inscritos">
													<thead>
														<tr>
															<th>Nombre</th>
															<th>Telefono</th>
															<th>Correo</th>
															<th>Estatus</th>
															<th>Tipo de pago</th>
															<th>Cupón</th>
															<th>Descuento</th>
															<th>Monto de pago</th>
															<th>ID de Pago</th>
															<th>Lugar de inscripción</th>
															<th>Fecha y hora de pago</th>
															<th></th>
														</tr>
													</thead>
												</table><!--  -->
											</div>
										</div>
										<!--end::Body-->
									</div>
									<!--end::Card Caracteristicas-->
								</div>
								<div class="tab-pane fade" id="archivos" role="tabpanel" aria-labelledby="archivos" v-cloak>
									<!--begin::Card Caracteristicas-->
									<div class="card card-custom" id="card_archivos" v-cloak>
										<!--begin::Header-->
										<div class="card-header py-3">
											<h3 class="card-title align-items-start flex-column">
												<span class="card-label font-weight-bolder text-dark">Archivos</span>
											</h3>
											<div class="d-flex align-items-center">
												<button type="button" class="btn btn-primary font-weight-bold "
													v-on:click="show_modal_nuevo_documento('insertar');">
													<i class="far fa-plus-square"></i>
													Agregar
												</button>

											</div>
										</div>
										<!--end::Header-->
										<!--begin::Body-->
										<div class="card-body">
											<div>
												<table
													class="table table-separate table-hover table-head-custom table-checkable "
													id="datatable-archivos">
													<thead>
														<tr>

															<th>Nombre</th>
															<th>Descripción</th>
															<th>Link</th>
															<th></th>
														</tr>
													</thead>
												</table><!--  -->
											</div>


										</div>
										<!--end::Body-->
									</div>
									<!--end::Card Caracteristicas-->
								</div>
								<div class="tab-pane fade" id="modulos" role="tabpanel" aria-labelledby="modulos" v-cloak>
									<!--begin::Card modulos-->
									<div class="card card-custom" id="card_modulos" v-cloak>
										<!--begin::Header-->
										<div class="card-header py-3">
											<h3 class="card-title align-items-start flex-column">
												Modulos
											</h3>
											<div class="card-toolbar">
												<a class="btn btn-primary font-weight-bolder font-size-sm"
													@click="tab_clases('insertar')">
													<i class="ki ki-plus icon-sm"></i>
													Agregar modulo
												</a>
											</div>
										</div>

										<!--end::Header-->
										<!--begin::Body-->
										<div class="card-body">
											<!--begin: Datatable-->
											<div class="timeline-item" v-for="(tema, index) in modulos"
												style="border-bottom: 1px dashed #e2e2e2;" v-cloak>
												<br>
												<div class="timeline-content">
													<div style="position: absolute; margin-top: 0;margin-left: 70%;">
														<button v-on:click="tab_archivos(tema.ID);"
															class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
															<i class="fas fas fa-file-alt"></i>
														</button>
														<button v-on:click="tab_clases('editar', tema.ID);"
															class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
															<i class="fas fa-edit"></i>
														</button>
														<button :disabled="modulos.length === 1"
															v-on:click="eliminarModulo(tema,index);"
															class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2">
															<i class="fas fa-trash-alt"></i>
														</button>
														<a v-if="index != 0"
															class="btn btn-icon btn-icon-primary btn-sm btn-icon mr-1"
															@click="up(index)">
															<i class="fas fa-arrow-up"></i>
														</a>
														<a v-if="1 != modulos.length && modulos.length != index+1 "
															class="btn btn-icon btn-icon-primary btn-sm btn-icon mr-1"
															@click="down(index)">
															<i class="fas fa-arrow-down"></i>
														</a>
													</div>
													<div class="d-flex align-items-center justify-content-between mb-3">
														<div class="mr-2">
															<a href="#"
																class="text-dark-75 text-hover-primary font-weight-bold">{{tema.NOMBRE}}</a>
															<span class="text-muted ml-2">Módulo {{index+1}}</span>
															<!-- <span class="label label-light-success font-weight-bolder label-inline ml-2">new</span> -->
														</div>
													</div>

													<p v-html="tema.DESCRIPCION" class="p-0"></p>

													<div v-for="(clase, indice) in tema.CLASES" v-cloak>
														{{indice+1}}.- {{clase.NOMBRE}}
														<br><br>

													</div>


												</div>


											</div>
											<div v-if="modulos.length === 0"
												class="alert alert-custom alert-outline-primary fade show mb-5"
												role="alert" v-cloak>
												<div class="alert-icon"><i class="flaticon-warning"></i></div>
												<div class="alert-text">No hay modulos registrados con este curso!</div>
												<div class="alert-close">
													<button type="button" class="close" data-dismiss="alert"
														aria-label="Close">
														<span aria-hidden="true"><i class="ki ki-close"></i></span>
													</button>
												</div>
											</div>
											<!--end: Datatable-->
										</div>
										<!--end::Body-->
									</div>
									<!--end::Card modulos-->
								</div>
							</div>
						</div>
						<!--end::Content-->
					</div>
					<!--end::Profile 4-->
				</div>
				<!--end::Container-->
			</div>
			<div class="modal fade" id="modal-nuevo-documento" data-backdrop="static" tabindex="-1" role="dialog"
				aria-labelledby="modal-nuevo-documento-label" aria-hidden="true" v-cloak>
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modal-nuevo-documento-label">Agregar / Editar documento</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-body">
							<div class="form-group row">
								<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
								<div class="col-9" v-if="opcion_guardado !== 'editar-manual'" v-cloak>
									<input v-model="nombre" class="form-control form-control-lg form-control-solid"
										type="text">
								</div>
								<div class="col-9" v-if="opcion_guardado === 'editar-manual'" v-cloak>
									<input v-model="nombremanual"
										class="form-control form-control-lg form-control-solid" type="text">
								</div>
							</div>
							<div v-if="opcion_guardado !== 'manual' && opcion_guardado !== 'editar-manual'"
								class="form-group row" v-cloak>
								<label class="col-form-label col-3 text-lg-right text-left">Descripcion</label>
								<div class="col-9">
									<textarea v-model="descripcion"
										class="form-control form-control-lg form-control-solid" rows="3" type="text">
							</textarea>
								</div>
							</div>
							<div v-if="opcion_guardado !== 'manual' && opcion_guardado !== 'editar-manual'"
								class="form-group row" v-cloak>
								<label class="col-form-label col-3 text-lg-right text-left">Link</label>
								<div class="col-9">
									<input v-model="link" class="form-control form-control-lg form-control-solid"
										type="text">
								</div>
							</div>
							<div class="form-group row">
								<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Archivo</label>
								<div v-bind:class="[ archivo ? 'd-none':'' ]" class="col-9" v-cloak>
									<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="archivo">
										<div class="dropzone-msg dz-message needsclick">
											<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para
												cargarlo.</h3>
										</div>
									</div>
								</div>
								<div v-bind:class="[ !archivo ? 'd-none':'' ]" class="col-9" v-cloak>
									<div class="d-flex flex-column align-items-center">
										<!--begin: botton change file-->
										<div class="dropdown dropdown-inline align-self-end">
											<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
												data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
															<span class="navi-text"
																@click="archivo = null">Reemplazar</span>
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
										<div v-if="opcion_guardado !== 'editar-manual'" v-cloak>
											<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + archivo" target="_blank"
												class="text-dark-75 font-weight-bold mt-5 font-size-lg">Descargar
												recurso</a>
										</div>
										<div v-else v-cloak>
											<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + archivo" target="_blank"
												class="text-dark-75 font-weight-bold mt-5 font-size-lg">Descargar
												manual</a>
										</div>

										<!--end: Tite-->
									</div>
								</div>
							</div>
							<!--div v-if="opcion_guardado === 'manual' || opcion_guardado === 'editar-manual'"
								class="form-group row">
								<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Archivo</label>
								<div v-bind:class="[ archivomanual ? 'd-none':'' ]" class="col-9">
									<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="archivo">
										<div class="dropzone-msg dz-message needsclick">
											<h3 class="dropzone-msg-title">Arrastra tu archivo del manual aquí o de
												click para
												cargarlo.</h3>
										</div>
									</div>
								</div>
								<div v-bind:class="[ !archivomanual ? 'd-none':'' ]" class="col-9">
									<div class="d-flex flex-column align-items-center">

										<div class="dropdown dropdown-inline align-self-end">
											<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
												data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
												<i class="ki ki-bold-more-hor"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">

												<ul class="navi navi-hover py-5">
													<li class="navi-item">
														<a href="" class="navi-link">
															<span class="navi-icon">
																<i class="flaticon2-delete"></i>
															</span>
															<span class="navi-text"
																@click="archivomanual = null">Reemplazar Manual</span>
														</a>
													</li>
												</ul>

											</div>
										</div>

										<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">


										<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + archivomanual" target="_blank"
											class="text-dark-75 font-weight-bold mt-5 font-size-lg">Descargar
											manual</a>

									</div>
								</div>
							</div-->
						</div>
						<div v-if="opcion_guardado !== 'editar-manual'" class="modal-footer" v-cloak>
							<button type="button" class="btn grey btn-secondary" data-dismiss="modal"
								@click="limpiar_campos()">Cancelar</button>
							<button type="button" class="btn btn-primary" v-on:click="guardar_recurso()">
								Guardar
							</button>
						</div>
						<div v-else-if="opcion_guardado === 'editar-manual'" class="modal-footer" v-cloak>
							<button type="button" class="btn grey btn-secondary" data-dismiss="modal"
								@click="limpiar_campos()">Cancelar</button>
							<button type="button" class="btn btn-primary" v-on:click="guardar_manual()">
								Guardar
							</button>
						</div>
					</div>
				</div>
			</div>
			<div class="modal fade" id="modal-evidencias" tabindex="-1" role="dialog"
				aria-labelledby="exampleModalLabel" aria-hidden="true" v-cloak>
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Evidencias de los usuarios</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-body">
							<div id="evidencia">
								<p>Aun no se ha subido evidencia</p>
							</div>
							<div id="subido">
								<table class="table  " id="datatable-evidencias" style="width:100%">
									<thead>
										<tr>
											<th>Usuario</th>
											<th>Fecha de entrega</th>
											<th>Archivos</th>
										</tr>
									</thead>
								</table>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light-primary font-weight-bold"
								data-dismiss="modal">Aceptar</button>
						</div>
					</div>
				</div>
			</div>
			<div class="modal fade" id="modal-borrar-manual" tabindex="-1" role="dialog"
				aria-labelledby="exampleModalLabel" aria-hidden="true" v-cloak>
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">¿Está seguro que desea eliminar el manual?
							</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light-primary font-weight-bold"
								data-dismiss="modal">Cancelar</button>
							<button v-on:click="borrar_manual()" type="button"
								class="btn btn-primary font-weight-bold">Borrar</button>
						</div>
					</div>
				</div>
			</div>
			<div class="modal fade" id="modal-upload-documento-clase" data-backdrop="static" tabindex="-1" role="dialog"
				aria-labelledby="modal-upload-documento-clase" aria-hidden="true" v-cloak>
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modal-upload-documento-clase-label">Agregar / Editar documento</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-body">
							<div class="form-group row">
								<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
								<div class="col-9">
									<input v-model="nombre" class="form-control form-control-lg form-control-solid"
										type="text">
								</div>
							</div>
							<div class="form-group row">
								<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Archivo</label>
								<div v-bind:class="[ archivo ? 'd-none':'' ]" class="col-9" v-cloak>
									<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_archivo_clase">
										<div class="dropzone-msg dz-message needsclick">
											<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para
												cargarlo.</h3>
										</div>
									</div>
								</div>
								<div v-bind:class="[ !archivo ? 'd-none':'' ]" class="col-9" v-cloak>
									<div class="d-flex flex-column align-items-center">
										<!--begin: botton change file-->
										<div class="dropdown dropdown-inline align-self-end">
											<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
												data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
															<span class="navi-text"
																@click="archivo = null">Reemplazar</span>
														</a>
													</li>
												</ul>
												<!--end::Navigation-->
											</div>
										</div>
										<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
										<div>
											<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + archivo" target="_blank"
												class="text-dark-75 font-weight-bold mt-5 font-size-lg">Descargar
												recurso</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn grey btn-secondary" data-dismiss="modal"
								@click="limpiar_campos()">Cancelar</button>
							<button type="button" class="btn btn-primary" v-on:click="insertar_documento_clase()">
								Guardar
							</button>
						</div>
					</div>
				</div>
			</div>
			<div class="modal fade" id="modal-upload-youtube-clase" data-backdrop="static" tabindex="-1" role="dialog"
				aria-labelledby="modal-upload-youtube-clase" aria-hidden="true" v-cloak>
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modal-upload-youtube-clase-label">Agregar / Editar enlace</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-body">
							<div class="form-group row">
								<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
								<div class="col-9">
									<input v-model="nombre" class="form-control form-control-lg form-control-solid"
										type="text">
								</div>
							</div>
							<div class="form-group row">
								<label class="col-form-label col-3 text-lg-right text-left">Enlace</label>
								<div class="col-9">
									<input v-model="descripcion" class="form-control form-control-lg form-control-solid"
										type="text">
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn grey btn-secondary" data-dismiss="modal"
								@click="limpiar_campos()">Cancelar</button>
							<button type="button" class="btn btn-primary" v-on:click="insertar_youtube_clase()">
								Guardar
							</button>
						</div>
					</div>
				</div>
			</div>
			<div class="modal fade" id="modal-upload-video-clase" tabindex="-1" role="dialog"
				aria-labelledby="exampleModalLabel" aria-hidden="true" v-cloak>
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h3 class="modal-title" id="exampleModalLabel">Editar Clase</h3>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-body">
							<h6 class="mb-5" id="exampleModalLabel">Adjuntar Video</h6>
							<div v-bind:class="[ video_clase ? 'd-none':'' ]" class="col-12 mb-5" v-cloak>
								<div class="dropzone dropzone-default dropzone-primary dz-clickable"
									id="dropzone_video">
									<div class="dropzone-msg dz-message needsclick">
										<h3 class="dropzone-msg-title">Arrastra tu video aquí o de click para
											cargarlo.
										</h3>
										<span class="dropzone-msg-desc">Solo videos</span>
									</div>
								</div>
							</div>
							<div v-bind:class="[ !video_clase ? 'd-none':'' ]" class="col-12 mb-5" v-cloak>
								<div class="d-flex flex-column align-items-center">
									<!--begin: botton change file-->
									<div class="dropdown dropdown-inline align-self-end">
										<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
											data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
														<span class="navi-text"
															@click="limpiar_dropzone_video">Reemplazar</span>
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
									<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + video_clase" target="_blank"
										class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver video</a>
									<!--end: Tite-->
								</div>
							</div>
							<h6 class="mb-7" id="exampleModalLabel">Adjuntar Documento (Opcional)</h6>
							<div class="form-group row">
								<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
								<div class="col-9">
									<input v-model="nombre" class="form-control form-control-lg form-control-solid"
										type="text">
								</div>
							</div>
							<div class="form-group row">
								<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Archivo</label>
								<div v-bind:class="[ archivo ? 'd-none':'' ]" class="col-9" v-cloak>
									<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_archivo_clase_video">
										<div class="dropzone-msg dz-message needsclick">
											<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para
												cargarlo.</h3>
										</div>
									</div>
								</div>
								<div v-bind:class="[ !archivo ? 'd-none':'' ]" class="col-9" v-cloak>
									<div class="d-flex flex-column align-items-center">
										<!--begin: botton change file-->
										<div class="dropdown dropdown-inline align-self-end">
											<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
												data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
															<span class="navi-text"
																@click="archivo = null">Reemplazar</span>
														</a>
													</li>
												</ul>
												<!--end::Navigation-->
											</div>
										</div>
										<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
										<div>
											<a :href="'<?= GLOBAL_PUBLIC_REPO ?>/' + archivo" target="_blank"
												class="text-dark-75 font-weight-bold mt-5 font-size-lg">Descargar
												recurso</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light-primary font-weight-bold"
								data-dismiss="modal">Cancelar</button>
							<button v-on:click="subir_video" type="button"
								class="btn btn-primary font-weight-bold">Subir
								video</button>
						</div>
					</div>
				</div>
			</div>
			<!-- <div class="modal fade" id="modal-upload-blog-clase" data-backdrop="static" tabindex="-1" role="dialog"
				aria-labelledby="modal-upload-blog-clase" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modal-upload-blog-clase-label">Adjuntar / Editar blog</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						<div class="modal-body">
							<div class="form-group row">
								<label class="col-form-label col-3 text-lg-right text-left">Artículo</label>
								<div class="col-9">
									<select  class="form-control" v-model="descripcion">
										<option value="">Seleccione un artículo</option>
										<option v-for="b in blogs" v-bind:value="b.ID" >{{b.TITULO_ARTICULO}}</option>
									</select>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn grey btn-secondary" data-dismiss="modal"
								@click="limpiar_campos()">Cancelar</button>
							<button type="button" class="btn btn-primary" v-on:click="insertar_blog_clase()">
								Guardar
							</button>
						</div>
					</div>
				</div>
			</div>	 -->
		</div>
	</div>
</div>